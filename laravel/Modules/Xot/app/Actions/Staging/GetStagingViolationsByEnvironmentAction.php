<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Staging;

use Spatie\QueueableAction\QueueableAction;

use function Safe\base64_decode;
use function Safe\inet_ntop;
use function Safe\inet_pton;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Le ragioni per cui un'installazione con APP_ENV=staging non e' isolata dalla produzione (REQ-37/38,
 * module_quaeris_fila5#75). Vuota = isolata. Pura: riceve la configurazione, non legge database ne' rete.
 *
 * Fail-closed: l'elenco dei database di produzione vuoto e' una violazione, non un via libera.
 * Stesso criterio per i cookie di sessione (REQ-33, module_quaeris_fila5#76): staging gira su
 * HTTPS come produzione, quindi `SESSION_SECURE_COOKIE` assente o spento, sessione non cifrata,
 * cookie leggibile da JavaScript o `SameSite=none` sono violazioni, non default accettabili.
 *
 * Fail-closed anche su cio' che prima passava in silenzio: nessuna connessione verificabile
 * (config vuota, o solo sqlite/memoria/senza database) non prova nessun isolamento; i
 * placeholder `__...__` di `.env.staging.example` non sostituiti (elenco produzione, host,
 * database, APP_KEY) sono violazioni, non configurazione; un suffisso database vuoto non
 * lascia passare ogni nome (`str_ends_with($db, '')` e' sempre vero); l'host di produzione
 * si riconosce anche con porta o punto finale, e gli host read/write in lista si controllano
 * tutti. Resta fuori portata cio' che la configurazione non dichiara: un host/DB separato
 * davvero, i GRANT e l'assenza di dati reali si provano sull'ambiente, non qui.
 *
 * Terzo giro #75 (QA avversaria): anche l'elenco degli host di produzione vuoto e' una
 * violazione (prima era facoltativo: senza, staging sullo stesso server di produzione
 * passava); una connessione senza host non prova nessuna separazione; host di esempio
 * (`*.example.com`, `*.invalid`) e placeholder in minuscolo non sono host; APP_KEY
 * malformata non e' una chiave; un mailer reale nella lista degli ammessi, un driver
 * ignoto e due connessioni sullo stesso database sono violazioni. Staging reale
 * dimostrato resta 0%: qui si chiudono solo i via libera falsi.
 *
 * Quarto giro #75 (QA avversaria): DB_URL (e le varianti read/write in `urls`) scavalca
 * host e database dichiarati e ora si controlla quello, credenziali mai stampate;
 * account root/admin o vuoto non ha GRANT separati; alias loopback e host di produzione
 * con schema/porta sono lo stesso server; APP_KEY a byte ripetuto non e' una chiave;
 * suffisso generico (`g`, `_prod`) non dichiara un ambiente non-prod; un file sqlite
 * che non dichiara staging/test a fianco di mysql non e' isolamento; mailer in
 * maiuscolo ammesso, lista degli ammessi vuota no. Staging reale resta 0%.
 *
 * Quinto giro #75 (QA avversaria): mailer log con transport smtp travestito,
 * APP_URL http/riservato/placeholder, unix_socket che scavalca l'host staging,
 * varianti read/write con database di produzione/root/socket, password assente,
 * account onnipotenti con suffisso (root@%, mysql.sys), elenchi di produzione
 * wildcard che non escludono niente, alias loopback 127.0.0.0/8, porta di
 * default nell'identita' e host Unicode pieno, query DB_URL socket/SSL
 * codificata, connessione senza database a fianco di una valida. Staging reale
 * dimostrato resta 0%: host, GRANT e dati reali si provano sull'ambiente.
 *
 * Ottavo giro #75 (QA avversaria): un suffisso che contiene «test»/«dev»
 * dentro un'altra parola (`_latest`, `_contest`, `_devotion`,
 * `_stagingprod`) non dichiara staging; loopback e host di produzione in
 * forma IP alternativa (decimale, esadecimale, ottale, `127.1`,
 * IPv4-mapped, IPv6 espanso) o IDN punycode sono lo stesso host; una
 * APP_KEY sequenziale o periodica e' nota a chi la indovina. APP_URL o
 * transport mailer non dichiarati (null) non sono un via libera.
 *
 * Sesto giro #75 (QA avversaria): APP_URL su un host di produzione dichiarato
 * passava (si guardava solo che fosse https con host vero); una connessione
 * sqlite o `:memory:` con DB_URL verso produzione veniva saltata prima di
 * guardare l'URL; DB_URL senza username/password o con schema di un altro
 * driver scavalca le credenziali dichiarate; un suffisso che dichiara anche
 * produzione (`_staging_prod`) e un host su dominio locale (`.local`) non
 * isolano. Staging reale dimostrato resta 0%.
 *
 * Cluster BZ #75 (tredicesimo giro): host e database finiscono grezzi nel
 * DSN PDO (`mysql:host=...;port=...;dbname=...`), quindi un `;` in host o
 * database inietta parametri (`;unix_socket=`, `;host=`, `;dbname=`) che
 * scavalcano la dichiarazione staging controllata qui. Host con caratteri
 * fuori da nome/IP e database con separatori DSN o controlli sono
 * violazioni, in base, in variante read/write e nel DB_URL decodificato.
 */
final class GetStagingViolationsByEnvironmentAction
{
    use QueueableAction;

    /**
     * @param  array<string, array{driver?: string|null, database?: string|null, host?: string|list<string>|null, url?: string|null, urls?: list<string>, username?: string|null, port?: int|string|null, unix_socket?: string|null, password_declared?: bool, variants?: list<array{database?: string|null, host?: string|list<mixed>|null, username?: string|null, unix_socket?: string|null, url?: string|null, password_declared?: bool, port?: int|string|null}>}>  $connections
     * @param  list<string>  $productionDatabases
     * @param  list<string>  $productionHosts
     * @param  list<string>  $allowedMailers
     * @param  array{secure?: bool|null, encrypt?: bool|null, http_only?: bool|null, same_site?: string|null}|null  $session
     * @param  array<string, string|null>|null  $runtime  coda/cache/disco dichiarati (D21 #75)
     * @param  list<string>|null  $productionAppHosts  host applicativi di produzione (#396); null = non passato
     * @return list<string>
     */
    public function execute(
        bool $debug,
        string $defaultMailer,
        array $connections,
        string $databaseSuffix,
        array $productionDatabases,
        array $productionHosts,
        array $allowedMailers,
        ?array $session = null,
        ?string $appKey = null,
        ?string $appUrl = null,
        ?string $mailerTransport = null,
        ?array $runtime = null,
        ?string $sessionDomain = null,
        ?array $productionAppHosts = null,
    ): array {
        $violations = [];

        if ($debug) {
            $violations[] = 'APP_DEBUG e\' acceso: in staging deve essere false.';
        }

        if ($appKey === null || trim($appKey) === '' || self::isPlaceholder($appKey) || ! self::isWellFormedAppKey($appKey)) {
            $violations[] = 'APP_KEY assente, placeholder o malformata: va generata sullo staging (base64 di 16/32 byte), distinta da produzione.';
        }

        $suffix = trim($databaseSuffix);
        if ($suffix === '') {
            $violations[] = 'Il suffisso dei database di staging e\' vuoto: senza suffisso ogni nome di database passerebbe il controllo.';
        } elseif (preg_match('/(^|[_\-.])(staging|stage|test|testing|dev|sandbox)([_\-.]|\d|$)/i', $suffix) !== 1
            || preg_match('/(^|[_\-.])(prod|production|live|prd)([_\-.]|\d|$)/i', $suffix) === 1) {
            $violations[] = 'Il suffisso dei database di staging «'.$suffix.'» non dichiara un ambiente non di produzione (serve staging/test/dev nel suffisso).';
        }

        $productionDatabases = array_values(array_filter(array_map('trim', $productionDatabases), static fn (string $item): bool => $item !== ''));
        if ($productionDatabases === []) {
            $violations[] = 'STAGING_PRODUCTION_DATABASES e\' vuoto: senza l\'elenco dei database di produzione non si puo\' escludere che staging li usi.';
        }

        foreach ($productionDatabases as $productionDatabase) {
            if (self::isPlaceholder($productionDatabase)) {
                $violations[] = 'STAGING_PRODUCTION_DATABASES contiene un placeholder non sostituito: l\'elenco dei database di produzione va compilato con i nomi veri.';
                break;
            }
        }

        $productionHosts = array_values(array_filter(array_map('trim', $productionHosts), static fn (string $item): bool => $item !== ''));
        if ($productionHosts === []) {
            $violations[] = 'STAGING_PRODUCTION_HOSTS e\' vuoto: senza l\'elenco degli host di produzione non si puo\' escludere che staging giri sullo stesso server.';
        }
        foreach ($productionHosts as $productionHost) {
            if (self::isPlaceholder($productionHost)) {
                $violations[] = 'STAGING_PRODUCTION_HOSTS contiene un placeholder non sostituito: l\'elenco degli host di produzione va compilato con gli host veri.';
                break;
            }
        }

        if (($session['secure'] ?? null) !== true) {
            $violations[] = 'SESSION_SECURE_COOKIE non e\' true: in staging (HTTPS) il cookie di sessione deve viaggiare solo su TLS.';
        }

        // Con la sessione del tutto assente (null) basta la violazione sopra: le altre
        // chiavi non sono state dichiarate e segnalarle tutte sarebbe rumore.
        if ($session !== null) {
            if (($session['encrypt'] ?? null) !== true) {
                $violations[] = 'SESSION_ENCRYPT non e\' true: il payload di sessione in staging va cifrato come in produzione.';
            }

            if (($session['http_only'] ?? null) !== true) {
                $violations[] = 'SESSION_HTTP_ONLY non e\' true: il cookie di sessione non deve essere leggibile da JavaScript.';
            }

            $sameSite = strtolower(trim($session['same_site'] ?? ''));
            if (! \in_array($sameSite, ['lax', 'strict'], true)) {
                $violations[] = 'SESSION_SAME_SITE deve essere lax o strict in staging, non «'.($session['same_site'] ?? '').'».';
            }
        }

        $allowedNormalized = array_map(static fn (string $item): string => strtolower(trim($item)), $allowedMailers);
        if ($allowedMailers === []) {
            $violations[] = 'La lista dei mailer ammessi in staging e\' vuota: senza elenco non si prova che il mailer non consegni a destinatari veri.';
        } elseif (! \in_array(strtolower(trim($defaultMailer)), $allowedNormalized, true)) {
            $violations[] = \sprintf('Il mailer «%s» consegna a destinatari veri: in staging solo %s.', $defaultMailer, implode(', ', $allowedMailers));
        }

        foreach ($allowedMailers as $allowedMailer) {
            if (! \in_array(strtolower(trim($allowedMailer)), ['log', 'array', 'null'], true)) {
                $violations[] = \sprintf('La lista dei mailer ammessi in staging contiene «%s», che consegna a destinatari veri: ammessi solo log, array, null.', $allowedMailer);
                break;
            }
        }

        if ($appUrl === null) {
            $violations[] = 'APP_URL non dichiarato: senza host di staging dichiarato tenant e cookie possono risolvere la produzione.';
        }
        if ($appUrl !== null) {
            $appUrlParts = self::parseUrl(trim($appUrl));
            $appHost = $appUrlParts['host'];
            $scheme = str_starts_with(strtolower(trim($appUrl)), 'https://') ? 'https' : '';
            // Cluster AN: APP_URL loopback (anche travestito) non e' un host
            // di staging: tenant e cookie risolvono questa macchina.
            if ($scheme !== 'https' || $appHost === '' || self::isPlaceholder($appHost) || self::isReservedHost($appHost)
                || self::normalizeHost($appHost) === 'localhost') {
                $violations[] = 'APP_URL non e\' un URL https con host vero di staging: tenant e cookie possono risolvere la produzione.';
            }
        }

        if ($mailerTransport === null) {
            $violations[] = 'Transport del mailer di staging non dichiarato: non si prova che non consegni a destinatari veri (MAIL_MAILER).';
        }
        if ($mailerTransport !== null && ! \in_array(strtolower(trim($mailerTransport)), ['log', 'array', 'null'], true)) {
            $violations[] = 'Il transport del mailer di staging consegna a destinatari veri: un mailer log con transport smtp non e\' isolato (MAIL_MAILER).';
        }

        // D21 (#75): isolamento anche fuori dal database. Una coda redis
        // condivisa esegue i job di produzione (inviti compresi), una cache
        // condivisa serve dati di produzione, un disco s3 di produzione
        // riceve gli upload di collaudo. Runtime non dichiarato = non
        // provato, quindi violazione: il comando lo passa sempre.
        $violations = [...$violations, ...self::runtimeViolations($runtime)];

        foreach ([...$productionDatabases, ...$productionHosts] as $productionEntry) {
            if (str_contains($productionEntry, '*') || str_contains($productionEntry, '%')) {
                $violations[] = 'Gli elenchi di produzione contengono un wildcard: un elenco wildcard non esclude nessun host o database vero.';
                break;
            }
        }

        $production = array_map(static fn (string $db): string => self::normalizeName($db), $productionDatabases);
        $productionHostsNormalized = array_map(self::normalizeHost(...), $productionHosts);

        if ($appUrl !== null) {
            $appHostNormalized = self::normalizeHost(self::parseUrl(trim($appUrl))['host']);
            if ($appHostNormalized !== '' && \in_array($appHostNormalized, $productionHostsNormalized, true)) {
                $violations[] = 'APP_URL punta a un host di produzione dichiarato: tenant e cookie risolvono la produzione, non lo staging.';
            }
        }

        // #396: URL dedicato ai gestori e cookie di sessione non condiviso.
        $violations = [...$violations, ...self::accessBoundaryViolations($appUrl, $sessionDomain, $productionAppHosts)];

        $checked = 0;
        $identities = [];
        foreach ($connections as $name => $connection) {
            $database = isset($connection['database']) ? trim($connection['database']) : null;
            $driver = strtolower(trim((string) ($connection['driver'] ?? '')));

            // Una connessione saltata (sqlite/memoria) con DB_URL dichiarato
            // non e' saltata davvero: l'URL scavalca il file/memoria e puo'
            // puntare a produzione (sesto giro).
            $skippedUrls = [];
            if (\is_string($connection['url'] ?? null) && trim($connection['url']) !== '') {
                $skippedUrls[] = trim($connection['url']);
            }
            foreach (\is_array($connection['urls'] ?? null) ? $connection['urls'] : [] as $candidateUrl) {
                if (\is_string($candidateUrl) && trim($candidateUrl) !== '') {
                    $skippedUrls[] = trim($candidateUrl);
                }
            }
            if (($driver === 'sqlite' || $database === ':memory:') && $skippedUrls !== []) {
                $violations[] = \sprintf('La connessione «%s» dichiara un DB_URL pur essendo sqlite/memoria: l\'URL scavalca la dichiarazione e non si puo\' verificare dove punta.', $name);
            }

            if ($driver === 'sqlite') {
                // Un file sqlite a fianco di mysql staging puo' essere la copia di
                // produzione: conta solo se dichiara staging/test nel nome, o memoria.
                if ($database === null || $database === '') {
                    $violations[] = \sprintf('La connessione sqlite «%s» non dichiara un database: non si puo\' verificare dove punta.', $name);
                } elseif ($database !== ':memory:'
                    && (preg_match('/(^|[_\-.])(staging|stage|test|testing|dev|sandbox)([_\-.]|\d|$)/i', basename($database)) !== 1
                        || preg_match('/(^|[_\-.])(prod|production|live|prd)([_\-.]|\d|$)/i', basename($database)) === 1)) {
                    $violations[] = \sprintf('La connessione sqlite «%s» punta a un file che non dichiara staging/test: puo\' essere una copia di produzione (REQ-38).', $name);
                }

                continue;
            }
            if ($database === ':memory:') {
                continue;
            }
            if ($database === null || $database === '') {
                $violations[] = \sprintf('La connessione «%s» non dichiara un database: a fianco di una valida non passa in silenzio.', $name);

                continue;
            }

            $checked++;

            if (! \in_array($driver, ['mysql', 'mariadb', 'pgsql', 'sqlsrv'], true)) {
                $violations[] = \sprintf('La connessione «%s» usa un driver ignoto o assente: non si puo\' verificare dove punta.', $name);
            }

            // Username dichiarato ma vuoto/placeholder/onnipotente: GRANT non separati.
            // Chiave assente = non dichiarato a questa Action (il comando la passa sempre).
            if (\array_key_exists('username', $connection)) {
                $username = \is_string($connection['username']) ? trim($connection['username']) : '';
                if ($username === '' || self::isPlaceholder($username) || self::isPrivilegedUsername($username)) {
                    $violations[] = \sprintf('La connessione «%s» usa un account vuoto, placeholder o onnipotente: i GRANT di staging devono stare solo sugli schemi di staging.', $name);
                }
            }
            if (\array_key_exists('password_declared', $connection) && $connection['password_declared'] !== true) {
                $violations[] = \sprintf('La connessione «%s» non dichiara una password: credenziali di staging assenti o placeholder non provano GRANT separati.', $name);
            }
            if (\is_string($connection['unix_socket'] ?? null) && trim($connection['unix_socket']) !== '') {
                $violations[] = \sprintf('La connessione «%s» dichiara unix_socket: il socket scavalca l\'host di staging dichiarato e punta al server locale.', $name);
            }
            foreach (\is_array($connection['variants'] ?? null) ? $connection['variants'] : [] as $variant) {
                if (! \is_array($variant)) {
                    continue;
                }
                $variantDatabase = \is_string($variant['database'] ?? null) ? trim($variant['database']) : null;
                // Cluster BD: database dichiarato vuoto in variante scavalca
                // la base (merge Laravel) e non eredita quello di staging.
                if (\array_key_exists('database', $variant) && ($variantDatabase === null || $variantDatabase === '')) {
                    $violations[] = \sprintf('La connessione «%s» svuota il database in read/write: non si puo\' verificare dove punta.', $name);
                }
                if ($variantDatabase !== null && $variantDatabase !== '' && self::hasDsnSeparator($variantDatabase)) {
                    $violations[] = \sprintf('La connessione «%s» dichiara in read/write un database con separatore DSN: inietterebbe parametri PDO oltre la dichiarazione.', $name);
                }
                if ($variantDatabase !== null && $variantDatabase !== '') {
                    if (self::isPlaceholder($variantDatabase) || ($suffix !== '' && ! str_ends_with(strtolower($variantDatabase), strtolower($suffix)))) {
                        $violations[] = \sprintf('La connessione «%s» usa in read/write un database senza suffisso di staging o placeholder.', $name);
                    }
                    if (\in_array(self::normalizeName($variantDatabase), $production, true)) {
                        $violations[] = \sprintf('La connessione «%s» usa in read/write il database di produzione «%s».', $name, $variantDatabase);
                    }
                }
                $variantHosts = $variant['host'] ?? null;
                // Cluster BD: host dichiarato vuoto in variante scavalca la
                // base e PDO ricade su localhost.
                if (\array_key_exists('host', $variant)
                    && (! \is_array($variantHosts) || $variantHosts === []
                        || array_filter($variantHosts, static fn (mixed $h): bool => ! \is_string($h) || trim($h) === '') !== [])) {
                    $violations[] = \sprintf('La connessione «%s» dichiara un host vuoto o non valido in read/write: PDO ricadrebbe su localhost.', $name);
                }
                foreach (\is_array($variantHosts) ? $variantHosts : [$variantHosts] as $variantHost) {
                    if (\is_string($variantHost) && trim($variantHost) !== '' && ! self::isPlainHost($variantHost)) {
                        $violations[] = \sprintf('La connessione «%s» dichiara in read/write un host con separatori DSN o percorso: inietterebbe parametri PDO oltre la dichiarazione.', $name);
                    }
                    if (\is_string($variantHost) && trim($variantHost) !== ''
                        && \in_array(self::normalizeHost($variantHost), $productionHostsNormalized, true)) {
                        $violations[] = \sprintf('La connessione «%s» punta in read/write all\'host di produzione «%s».', $name, trim($variantHost));
                    }
                }
                if (\array_key_exists('username', $variant)) {
                    $variantUsername = \is_string($variant['username']) ? trim($variant['username']) : '';
                    if ($variantUsername === '' || self::isPlaceholder($variantUsername) || self::isPrivilegedUsername($variantUsername)) {
                        $violations[] = \sprintf('La connessione «%s» usa in read/write un account vuoto, placeholder o onnipotente: i GRANT di staging devono stare solo sugli schemi di staging.', $name);
                    }
                }
                if (\array_key_exists('password_declared', $variant) && $variant['password_declared'] !== true) {
                    $violations[] = \sprintf('La connessione «%s» non dichiara una password in read/write: credenziali di staging assenti non provano GRANT separati.', $name);
                }
                if (\is_string($variant['unix_socket'] ?? null) && trim($variant['unix_socket']) !== '') {
                    $violations[] = \sprintf('La connessione «%s» dichiara unix_socket in read/write: il socket scavalca l\'host di staging dichiarato.', $name);
                }
                if (\is_string($variant['url'] ?? null) && trim($variant['url']) !== '') {
                    $variantParts = self::parseUrl(trim($variant['url']));
                    if ($variantParts['host'] === '' || $variantParts['database'] === '' || self::urlQueryOverrides($variantParts['query'])
                        || ($variantParts['port'] !== '' && ! self::isValidPort($variantParts['port']))) {
                        $violations[] = \sprintf('La connessione «%s» ha in read/write un DB_URL non verificabile (host/database assenti o query che li scavalca).', $name);
                    } else {
                        // Cluster AN: il DB_URL di variante scavalca la base
                        // come quello principale, quindi stessi controlli:
                        // schema, credenziali complete non onnipotenti,
                        // suffisso di staging e host non di esempio.
                        $expectedSchemes = match ($driver) {
                            'mysql', 'mariadb' => ['mysql', 'mariadb'],
                            'pgsql' => ['pgsql', 'postgres', 'postgresql'],
                            'sqlsrv' => ['sqlsrv'],
                            default => [],
                        };
                        if (! \in_array($variantParts['scheme'], $expectedSchemes, true)
                            || trim($variantParts['username']) === '' || self::isPlaceholder($variantParts['username'])
                            || self::isPrivilegedUsername($variantParts['username'])
                            || trim($variantParts['password']) === '' || self::isPlaceholder($variantParts['password'])) {
                            $violations[] = \sprintf('La connessione «%s» ha in read/write un DB_URL senza credenziali complete, con account onnipotente o schema di un altro driver.', $name);
                        }
                        if (self::hasDsnSeparator($variantParts['database']) || ! self::isPlainHost($variantParts['host'])) {
                            $violations[] = \sprintf('La connessione «%s» ha in read/write un DB_URL con separatore DSN in host o database.', $name);
                        }
                        if (self::isPlaceholder($variantParts['database'])
                            || ($suffix !== '' && ! str_ends_with(strtolower($variantParts['database']), strtolower($suffix)))) {
                            $violations[] = \sprintf('La connessione «%s» punta in read/write via DB_URL a un database senza suffisso di staging o placeholder.', $name);
                        }
                        if (\in_array(self::normalizeName($variantParts['database']), $production, true)
                            || \in_array(self::normalizeHost($variantParts['host']), $productionHostsNormalized, true)) {
                            $violations[] = \sprintf('La connessione «%s» punta in read/write via DB_URL a produzione.', $name);
                        } elseif (self::isPlaceholder($variantParts['host']) || self::isReservedHost($variantParts['host'])) {
                            $violations[] = \sprintf('La connessione «%s» punta in read/write via DB_URL a un host placeholder o di esempio.', $name);
                        }
                    }
                }
                if (\array_key_exists('port', $variant) && $variant['port'] !== null
                    && ! self::isValidPort($variant['port'])) {
                    $violations[] = \sprintf('La connessione «%s» dichiara in read/write una porta non valida.', $name);
                }
            }

            if (self::hasDsnSeparator($database)) {
                $violations[] = \sprintf('La connessione «%s» dichiara un database con separatore DSN: inietterebbe parametri PDO oltre la dichiarazione.', $name);
            }
            if (self::isPlaceholder($database)) {
                $violations[] = \sprintf('La connessione «%s» usa un database placeholder non sostituito.', $name);
            } elseif (strtolower($database) === strtolower($suffix)) {
                $violations[] = \sprintf('La connessione «%s» usa il database «%s», che e\' il solo suffisso senza nome.', $name, $database);
            } elseif ($suffix !== '' && ! str_ends_with(strtolower($database), strtolower($suffix))) {
                $violations[] = \sprintf('La connessione «%s» usa il database «%s», che non finisce per «%s».', $name, $database, $suffix);
            }

            if (\in_array(self::normalizeName($database), $production, true)) {
                $violations[] = \sprintf('La connessione «%s» usa il database di produzione «%s».', $name, $database);
            }

            $hosts = $connection['host'] ?? null;
            $declaredHosts = array_values(array_filter(
                \is_array($hosts) ? $hosts : [$hosts],
                static fn (mixed $host): bool => \is_string($host) && trim($host) !== '',
            ));
            if ($declaredHosts === []) {
                $violations[] = \sprintf('La connessione «%s» non dichiara un host: senza host non si prova nessuna separazione da produzione.', $name);
            }
            // Cluster BD: un host vuoto in lista viene scelto a caso da
            // Laravel e PDO ricade su localhost, anche a fianco di uno vero.
            if (\is_array($hosts) && array_filter($hosts, static fn (mixed $h): bool => ! \is_string($h) || trim($h) === '') !== []) {
                $violations[] = \sprintf('La connessione «%s» dichiara un host vuoto o non valido in lista: PDO ricadrebbe su localhost.', $name);
            }
            foreach ($declaredHosts as $host) {
                if (! self::isPlainHost($host)) {
                    $violations[] = \sprintf('La connessione «%s» dichiara un host con separatori DSN o percorso: inietterebbe parametri PDO oltre la dichiarazione.', $name);
                }
                // Prima produzione: un host elencato come produzione e' quello il
                // problema, anche se il nome sembra di esempio.
                if (\in_array(self::normalizeHost($host), $productionHostsNormalized, true)) {
                    $violations[] = \sprintf('La connessione «%s» punta all\'host di produzione «%s».', $name, trim($host));

                    continue;
                }

                if (self::isPlaceholder($host) || self::isReservedHost($host)) {
                    $violations[] = \sprintf('La connessione «%s» punta a un host placeholder o di esempio non sostituito.', $name);
                }
            }

            // DB_URL scavalca host/database/username dichiarati: si controlla l'URL
            // (mai stampato: contiene credenziali), anche le varianti read/write.
            $urls = [];
            if (\is_string($connection['url'] ?? null) && trim($connection['url']) !== '') {
                $urls[] = trim($connection['url']);
            }
            foreach (\is_array($connection['urls'] ?? null) ? $connection['urls'] : [] as $candidate) {
                if (\is_string($candidate) && trim($candidate) !== '') {
                    $urls[] = trim($candidate);
                }
            }
            $effectiveHost = $declaredHosts[0] ?? '';
            $effectiveDatabase = $database;
            // Cluster AN: porta 0/invalida non rende distinto lo stesso
            // database (PDO la tratta come default o la rifiuta).
            $connectionPort = $connection['port'] ?? null;
            if ($connectionPort !== null && ! self::isValidPort($connectionPort)) {
                $violations[] = \sprintf('La connessione «%s» dichiara una porta non valida: non si puo\' verificare dove punta.', $name);
            }
            $effectivePort = self::isValidPort($connectionPort) ? (string) (int) $connectionPort : '';
            foreach ($urls as $url) {
                $parts = self::parseUrl($url);
                $urlHost = $parts['host'];
                $urlDatabase = $parts['database'];
                if ($urlHost === '' || $urlDatabase === ''
                    || self::urlQueryOverrides($parts['query'])
                    || ($parts['port'] !== '' && ! self::isValidPort($parts['port']))) {
                    $violations[] = \sprintf('La connessione «%s» ha un DB_URL non verificabile (host/database assenti o query che li scavalca).', $name);

                    continue;
                }
                $effectiveHost = $urlHost;
                $effectiveDatabase = $urlDatabase;
                $effectivePort = $parts['port'];
                if (self::isPrivilegedUsername($parts['username'])) {
                    $violations[] = \sprintf('La connessione «%s» usa in DB_URL un account onnipotente: i GRANT di staging devono stare solo sugli schemi di staging.', $name);
                }
                // DB_URL scavalca username/password dichiarati a fianco:
                // senza credenziali nell'URL, o con schema di un altro
                // driver, la dichiarazione valida non conta (sesto giro).
                $expectedSchemes = match ($driver) {
                    'mysql', 'mariadb' => ['mysql', 'mariadb'],
                    'pgsql' => ['pgsql', 'postgres', 'postgresql'],
                    'sqlsrv' => ['sqlsrv'],
                    default => [],
                };
                if (! \in_array($parts['scheme'], $expectedSchemes, true)
                    || trim($parts['username']) === '' || self::isPlaceholder($parts['username'])
                    || trim($parts['password']) === '' || self::isPlaceholder($parts['password'])) {
                    $violations[] = \sprintf('La connessione «%s» ha un DB_URL senza credenziali complete o con schema di un altro driver: scavalca le credenziali dichiarate.', $name);
                }
                if (self::hasDsnSeparator($urlDatabase) || ! self::isPlainHost($urlHost)) {
                    $violations[] = \sprintf('La connessione «%s» ha un DB_URL con separatore DSN in host o database.', $name);
                }
                if (self::isPlaceholder($urlDatabase) || ($suffix !== '' && ! str_ends_with(strtolower($urlDatabase), strtolower($suffix)))) {
                    $violations[] = \sprintf('La connessione «%s» punta via DB_URL a un database senza suffisso di staging o placeholder.', $name);
                }
                if (\in_array(self::normalizeName($urlDatabase), $production, true)) {
                    $violations[] = \sprintf('La connessione «%s» usa via DB_URL il database di produzione «%s».', $name, $urlDatabase);
                }
                if (\in_array(self::normalizeHost($urlHost), $productionHostsNormalized, true)) {
                    $violations[] = \sprintf('La connessione «%s» punta via DB_URL all\'host di produzione «%s».', $name, $urlHost);
                } elseif (self::isPlaceholder($urlHost) || self::isReservedHost($urlHost)) {
                    $violations[] = \sprintf('La connessione «%s» punta via DB_URL a un host placeholder o di esempio.', $name);
                }
            }

            if ($effectivePort === '') {
                $effectivePort = match ($driver) {
                    'pgsql' => '5432',
                    'sqlsrv' => '1433',
                    default => '3306',
                };
            }
            $identity = self::normalizeHost($effectiveHost).':'.$effectivePort.'/'.self::normalizeName($effectiveDatabase);
            if (\in_array($identity, $identities, true)) {
                $violations[] = \sprintf('La connessione «%s» usa lo stesso database di un\'altra connessione: gli schemi di staging devono restare distinti.', $name);
            }
            $identities[] = $identity;
        }

        if ($checked === 0) {
            $violations[] = 'Nessuna connessione database verificabile (configurazione vuota, o solo sqlite/memoria/senza database): non si puo\' dichiarare lo staging isolato.';
        }

        return $violations;
    }

    /** Separatore DSN PDO o controllo in un valore che finisce grezzo nel DSN. */
    private static function hasDsnSeparator(string $value): bool
    {
        return preg_match('/[;\x00-\x1F\x7F]/', $value) === 1;
    }

    /**
     * Host piano: nome, IPv4 o IPv6 (anche fra quadre, con porta o zona).
     * Schema, credenziali, percorso, query e separatori DSN non sono un
     * host: nel DSN PDO inietterebbero parametri oltre la dichiarazione.
     */
    private static function isPlainHost(string $host): bool
    {
        $host = trim($host);

        return $host !== ''
            && preg_match('/\A[\p{L}\p{N}._:%\[\]-]+\z/u', $host) === 1;
    }

    private static function isValidPort(mixed $port): bool
    {
        if (\is_int($port)) {
            return $port >= 1 && $port <= 65535;
        }

        return \is_string($port) && preg_match('/^\d+$/', trim($port)) === 1
            && (int) trim($port) >= 1 && (int) trim($port) <= 65535;
    }

    /** Chiave indovinabile: pochi byte distinti, sequenza +1/-1 o periodo corto ripetuto. */
    private static function isPredictableKey(string $bytes): bool
    {
        if (\count(array_unique(str_split($bytes))) <= 4) {
            return true;
        }
        $length = \strlen($bytes);
        // Sequenza di byte o alfanumerica (0123...9abc...): indovinabile.
        $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $positions = [];
        foreach (str_split($bytes) as $char) {
            $position = strpos($alphabet, $char);
            $positions[] = $position === false ? \ord($char) : $position;
        }
        $ascending = true;
        $descending = true;
        for ($i = 1; $i < $length; $i++) {
            $diff = $positions[$i] - $positions[$i - 1];
            $ascending = $ascending && $diff === 1;
            $descending = $descending && $diff === -1;
        }
        if ($ascending || $descending) {
            return true;
        }
        for ($period = 1; $period <= 16 && $period < $length; $period++) {
            $repeated = substr(str_repeat(substr($bytes, 0, $period), (int) ceil($length / $period)), 0, $length);
            if ($repeated === $bytes) {
                return true;
            }
        }

        return false;
    }

    /** IPv4 inet_aton (1-4 parti dec/oct/hex) in forma puntata canonica, null se non e' un IPv4. */
    private static function canonicalIpv4(string $host): ?string
    {
        $parts = explode('.', $host);
        if (\count($parts) > 4) {
            return null;
        }
        $values = [];
        foreach ($parts as $part) {
            if (preg_match('/^0[xX][0-9a-fA-F]+$/', $part) === 1) {
                $values[] = (int) hexdec($part);
            } elseif (preg_match('/^0[0-7]+$/', $part) === 1) {
                $values[] = (int) octdec($part);
            } elseif (preg_match('/^(0|[1-9]\d*)$/', $part) === 1) {
                $values[] = (int) $part;
            } else {
                return null;
            }
        }
        $count = \count($values);
        foreach (array_slice($values, 0, -1) as $value) {
            if ($value > 255) {
                return null;
            }
        }
        $last = $values[$count - 1];
        if ($last >= 256 ** (5 - $count)) {
            return null;
        }
        $address = $last;
        for ($i = 0; $i < $count - 1; $i++) {
            $address += $values[$i] << (24 - 8 * $i);
        }

        return implode('.', [($address >> 24) & 255, ($address >> 16) & 255, ($address >> 8) & 255, $address & 255]);
    }

    /** I placeholder di `.env.staging.example`: `__QUALCOSA__` (anche in minuscolo), mai un valore vero. */
    private static function isPlaceholder(string $value): bool
    {
        $normalized = strtolower(trim($value));

        return preg_match('/\A__[a-z0-9_]+__\z/', $normalized) === 1
            || \in_array($normalized, ['changeme', 'change-me', 'placeholder', 'xxx', '*', 'todo', 'tbd', 'n/a', 'null', 'none', 'undefined'], true)
            || str_contains($normalized, 'placeholder')
            || str_contains($normalized, 'example')
            || str_starts_with($normalized, 'your-')
            || str_starts_with($normalized, 'your_')
            || str_starts_with($normalized, '${')
            || (str_starts_with($normalized, '<') && str_ends_with($normalized, '>'));
    }

    /** Host riservati agli esempi (RFC 2606/6761): non sono un server di staging. */
    private static function isReservedHost(string $host): bool
    {
        $normalized = self::normalizeHost($host);

        return preg_match('/(^|\.)example\.(com|org|net)$/', $normalized) === 1
            || preg_match('/\.(invalid|test|example|local|lan|internal|home|corp|intranet)$/', $normalized) === 1;
    }

    /** APP_KEY Laravel: `base64:` di 16/32 byte, o 16/32 caratteri grezzi. */
    private static function isWellFormedAppKey(string $appKey): bool
    {
        $key = trim($appKey);
        if (str_starts_with($key, 'base64:')) {
            try {
                $decoded = base64_decode(substr($key, 7), true);
            } catch (\Throwable) {
                return false;
            }

            // Byte ripetuto (base64 di zeri e simili): forma giusta, chiave nota a tutti.
            return \in_array(\strlen($decoded), [16, 32], true)
                && ! self::isPredictableKey($decoded);
        }

        return \in_array(\strlen($key), [16, 32], true)
            && ! self::isPredictableKey($key);
    }

    /** `DB-PROD.example.:3306`, `https://db-prod.example:3306` e `db-prod.example` sono lo stesso host. */
    private static function normalizeHost(string $host): string
    {
        $normalized = trim($host);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) && $unicode !== '' ? $unicode : $normalized;
        }
        $normalized = strtolower(trim($normalized));
        if (str_contains($normalized, '://')) {
            $normalized = substr($normalized, (int) strpos($normalized, '://') + 3);
            $normalized = explode('/', $normalized)[0];
            if (str_contains($normalized, '@')) {
                $normalized = substr($normalized, (int) strrpos($normalized, '@') + 1);
            }
        }
        if (preg_match('/^\[([^\]]+)\](:\d+)?$/', $normalized, $bracketed) === 1) {
            $normalized = $bracketed[1] ?? $normalized;
        }
        $normalized = rtrim(trim($normalized, '[]'), '.');

        // Porta finale solo su hostname/IPv4 (un solo `:`): un IPv6 nudo non si tocca.
        if (substr_count($normalized, ':') === 1) {
            $normalized = rtrim(substr($normalized, 0, (int) strpos($normalized, ':')), '.');
            $normalized = trim($normalized, '[]');
        }

        // IDN: punycode e Unicode sono lo stesso host.
        if (\function_exists('idn_to_ascii') && preg_match('/\\P{ASCII}/u', $normalized) === 1) {
            $ascii = idn_to_ascii($normalized, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            $normalized = \is_string($ascii) && $ascii !== '' ? strtolower($ascii) : $normalized;
        }

        // IPv6 espanso/compresso e IPv4-mapped: forma canonica, loopback incluso.
        try {
            $packed = inet_pton($normalized);
        } catch (\Throwable) {
            $packed = '';
        }
        if (\strlen($packed) === 16) {
            if (str_starts_with($packed, "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff")) {
                $normalized = inet_ntop(substr($packed, 12)) ?: $normalized;
            } else {
                $normalized = inet_ntop($packed) ?: $normalized;
            }
        } else {
            // IPv4 in forma inet_aton (decimale, 0x.., ottale, 127.1): stesso indirizzo.
            $ipv4 = self::canonicalIpv4($normalized);
            $normalized = $ipv4 ?? $normalized;
        }
        if (preg_match('/^127\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $normalized) === 1) {
            return 'localhost';
        }

        // Alias loopback: localhost, 127.0.0.0/8, ::1 e ip6-localhost sono lo stesso server.
        if (\in_array($normalized, ['localhost', 'ip6-localhost', 'localhost.localdomain', '::1', '0:0:0:0:0:0:0:1', '::', '0.0.0.0'], true)
            || str_ends_with($normalized, '.localhost')) {
            return 'localhost';
        }

        return $normalized;
    }

    /** Identita' di un nome (database): forma Unicode piena e maiuscole non lo cambiano. */
    private static function normalizeName(string $name): string
    {
        $normalized = trim($name);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) && $unicode !== '' ? $unicode : $normalized;
        }

        return strtolower(trim($normalized));
    }

    /** Account onnipotenti anche con suffisso host o di sistema: root@%, mysql.sys. */
    private static function isPrivilegedUsername(string $username): bool
    {
        $normalized = self::normalizeName($username);
        $base = explode('@', $normalized)[0];

        return \in_array($base, ['root', 'admin', 'administrator', 'postgres', 'sa', 'sysdba', 'mysql.sys', 'mysql.session', 'mysql.infoschema', 'debian-sys-maint', 'rdsadmin', 'cloudsqladmin', 'superuser', 'dba', 'sys', 'system'], true);
    }

    /** Chiavi di query DB_URL che scavalcano la dichiarazione, anche codificate. */
    private static function urlQueryOverrides(string $query): bool
    {
        if ($query === '') {
            return false;
        }
        $decoded = strtolower(urldecode(str_replace(';', '&', $query)));
        foreach (explode('&', $decoded) as $pair) {
            $key = trim(explode('=', $pair, 2)[0]);
            if (\in_array($key, ['host', 'database', 'username', 'password', 'port', 'unix_socket', 'socket', 'ssl', 'ssl-mode', 'sslmode', 'ssl-ca', 'sslca', 'options', 'url', 'read', 'write'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Parti di DB_URL senza credenziali da stampare: host, database, username, porta, query.
     *
     * @return array{host: string, database: string, username: string, password: string, scheme: string, port: string, query: string}
     */
    private static function parseUrl(string $url): array
    {
        try {
            $parts = \Safe\parse_url($url);
        } catch (\Throwable) {
            $parts = [];
        }
        $parts = \is_array($parts) ? $parts : [];

        return [
            'host' => \is_string($parts['host'] ?? null) ? $parts['host'] : '',
            'database' => \is_string($parts['path'] ?? null) ? trim(urldecode($parts['path']), '/') : '',
            'username' => \is_string($parts['user'] ?? null) ? urldecode($parts['user']) : '',
            'password' => \is_string($parts['pass'] ?? null) ? urldecode($parts['pass']) : '',
            'scheme' => \is_string($parts['scheme'] ?? null) ? strtolower($parts['scheme']) : '',
            'port' => \is_int($parts['port'] ?? null) ? (string) $parts['port'] : '',
            'query' => \is_string($parts['query'] ?? null) ? $parts['query'] : '',
        ];
    }

    /**
     * URL dedicato ai gestori e controlli di accesso distinti
     * (quaeris-tv/base_quaeris_fila5#396). APP_URL confrontato con gli host
     * applicativi di produzione (non solo con gli host database), e
     * SESSION_DOMAIN che non deve condividere il cookie di sessione con la
     * produzione: un dominio padre lo manda anche ai sottodomini fratelli.
     * `$productionAppHosts` null = chiamante diretto che non lo passa (il
     * comando lo passa sempre); lista vuota = violazione, fail-closed.
     *
     * @param  list<string>|null  $productionAppHosts
     * @return list<string>
     */
    private static function accessBoundaryViolations(?string $appUrl, ?string $sessionDomain, ?array $productionAppHosts): array
    {
        $violations = [];
        $appHost = $appUrl !== null ? self::normalizeHost(self::parseUrl(trim($appUrl))['host']) : '';

        $productionApp = [];
        if ($productionAppHosts !== null) {
            $declared = array_values(array_filter(array_map('trim', $productionAppHosts), static fn (string $item): bool => $item !== ''));
            if ($declared === []) {
                $violations[] = 'STAGING_PRODUCTION_APP_HOSTS e\' vuoto: senza gli host applicativi di produzione non si prova che l\'URL dei gestori in staging sia dedicato.';
            }
            foreach ($declared as $entry) {
                if (self::isPlaceholder($entry) || str_contains($entry, '*') || str_contains($entry, '%')) {
                    $violations[] = 'STAGING_PRODUCTION_APP_HOSTS contiene un placeholder o un wildcard: va compilato con gli host applicativi veri di produzione.';
                    $productionApp = [];
                    break;
                }
                // Si accetta anche l'URL intero (https://host/): conta l'host.
                // Onda ZJ #396 (candidato W35 non integrato): host
                // malformato non si assorbe in silenzio svuotando la
                // lista o normalizzandolo a un altro host: senza un
                // host sintatticamente valido per ogni voce, il
                // confronto con APP_URL non prova niente.
                $normalized = self::declaredProductionAppHost($entry);
                if ($normalized === null) {
                    $violations[] = 'STAGING_PRODUCTION_APP_HOSTS contiene un host applicativo malformato: ogni voce deve essere un host valido o un URL http(s) con host valido.';
                    $productionApp = [];
                    break;
                }
                $productionApp[] = $normalized;
            }
            if ($appHost !== '' && $appHost !== 'localhost') {
                foreach ($productionApp as $production) {
                    if ($production === $appHost) {
                        $violations[] = 'APP_URL coincide con l\'URL applicativo di produzione: lo staging non ha un URL dedicato ai gestori.';
                        break;
                    }
                    if (str_ends_with($production, '.'.$appHost)) {
                        $violations[] = 'APP_URL e\' un dominio padre di un host applicativo di produzione: i cookie dello staging raggiungono la produzione.';
                        break;
                    }
                    // claude-swarm-F #396: verso opposto. Un sottodominio puo'
                    // impostare cookie sul dominio padre (cookie tossing):
                    // lo staging pianterebbe sessioni sulla produzione.
                    if (str_ends_with($appHost, '.'.$production)) {
                        $violations[] = 'APP_URL e\' un sottodominio di un host applicativo di produzione: lo staging puo\' impostare cookie di sessione sulla produzione (cookie tossing). Serve un nome fratello o un dominio separato.';
                        break;
                    }
                }
            }
        }

        $domain = $sessionDomain !== null ? trim($sessionDomain) : '';
        if ($domain === '') {
            // Default Laravel: cookie legato al solo host di staging.
            return $violations;
        }
        if (self::isPlaceholder($domain)) {
            $violations[] = 'SESSION_DOMAIN e\' un placeholder non sostituito: lasciarlo vuoto lega il cookie al solo host di staging.';

            return $violations;
        }
        // Onda ZJ #396: SESSION_DOMAIN e' un dominio letterale
        // (punto iniziale singolo opzionale), non un URL: schema,
        // porta, percorso, doppio punto o punto finale non si
        // normalizzano in silenzio sull'host di staging.
        $literal = str_starts_with($domain, '.') ? substr($domain, 1) : $domain;
        if (! self::isSyntacticHost($literal) || str_ends_with($literal, '.')) {
            $violations[] = 'SESSION_DOMAIN non e\' un dominio letterale valido: lasciarlo vuoto lega il cookie al solo host di staging.';

            return $violations;
        }
        $cookieDomain = self::normalizeHost($literal);
        if ($appHost === '' || $cookieDomain !== $appHost) {
            $violations[] = 'SESSION_DOMAIN non e\' l\'host di APP_URL: un dominio padre condivide il cookie di sessione con altri sottodomini, produzione compresa (accessi non distinti).';
        }
        foreach ($productionApp as $production) {
            if ($production === $cookieDomain || str_ends_with($production, '.'.$cookieDomain)) {
                $violations[] = 'SESSION_DOMAIN copre un host applicativo di produzione: il cookie di sessione dello staging arriva alla produzione.';
                break;
            }
        }

        return $violations;
    }

    /**
     * Host applicativo di produzione dichiarato (#396): host nudo
     * con porta valida opzionale, oppure URL http(s) con host
     * valido. Null = malformato (schema non applicativo, percorso
     * su host nudo, porta fuori range, localhost, etichette vuote
     * o con trattino ai bordi): mai assorbito in silenzio.
     */
    private static function declaredProductionAppHost(string $entry): ?string
    {
        $entry = trim($entry);
        if (str_contains($entry, '://')) {
            $parts = self::parseUrl($entry);
            if (! \in_array($parts['scheme'], ['http', 'https'], true)
                || $parts['username'] !== '' || $parts['password'] !== ''
                || ($parts['port'] !== '' && ((int) $parts['port'] < 1 || (int) $parts['port'] > 65535))
                || ! self::isSyntacticHost($parts['host'])) {
                return null;
            }

            return self::normalizeHost($parts['host']);
        }
        $host = $entry;
        if (preg_match('/^\[([^\]]+)\](?::(\d+))?$/', $entry, $m) === 1) {
            $host = $m[1] ?? '';
            $port = $m[2] ?? '';
        } elseif (substr_count($entry, ':') === 1) {
            [$host, $port] = explode(':', $entry, 2);
            if (preg_match('/^\d+$/', $port) !== 1) {
                return null;
            }
        } elseif (str_contains($entry, ':')) {
            return null;
        } else {
            $port = '';
        }
        if ($port !== '' && ((int) $port < 1 || (int) $port > 65535)) {
            return null;
        }
        $host = rtrim($host, '.');
        if (! self::isSyntacticHost($host)) {
            return null;
        }

        return self::normalizeHost($host);
    }

    /** Host sintattico: etichette DNS valide o IP, mai localhost. */
    private static function isSyntacticHost(string $host): bool
    {
        $host = trim($host);
        if ($host === '' || preg_match('/\s/', $host) === 1
            || str_contains($host, '/') || str_contains($host, '@')
            || str_contains($host, '_') || str_contains($host, '..')) {
            return false;
        }
        try {
            inet_pton(trim($host, '[]'));

            return true;
        } catch (\Throwable) {
        }
        if (preg_match('/^[0-9.]+$/', $host) === 1) {
            return false;
        }
        $labels = explode('.', $host);
        if (\count($labels) < 2 || strtolower($host) === 'localhost') {
            return false;
        }
        foreach ($labels as $label) {
            if (preg_match('/^[a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?$/', $label) !== 1
                || \strlen($label) > 63) {
                return false;
            }
        }

        return preg_match('/^[a-zA-Z]{2,}$/', (string) end($labels)) === 1;
    }

    /**
     * @param  array<string, string|null>|null  $runtime
     * @return list<string>
     */
    private static function runtimeViolations(?array $runtime): array
    {
        if ($runtime === null) {
            return ['Runtime di staging non dichiarato (coda, cache, disco): non si prova che non siano quelli di produzione.'];
        }
        // D29 (#75): staging si dichiara a parola intera. «latest»,
        // «contest», «testament» contengono test ma non dichiarano niente,
        // come gia' per il suffisso database (ottavo giro).
        $declaresStaging = static function (?string $value): bool {
            if (! is_string($value)) {
                return false;
            }
            $tokens = explode(' ', preg_replace('/[^a-z0-9]+/', ' ', strtolower($value)));

            return array_intersect($tokens, ['staging', 'stage', 'test', 'testing', 'sandbox']) !== []
                && array_intersect($tokens, ['prod', 'production', 'live', 'prd']) === [];
        };
        $violations = [];

        // D29 (#75): chiave runtime ignota (broadcast per refuso) e driver
        // sessione condiviso: sessioni redis/memcached/dynamodb senza
        // connessione che dichiara staging possono essere quelle di
        // produzione. Il comando dichiara sempre il driver: null blocca.
        if (array_diff(array_keys($runtime), ['queue_connection', 'queue_prefix', 'cache_store', 'cache_prefix', 'default_disk', 'disk_bucket', 'session_driver', 'session_connection']) !== []) {
            $violations[] = 'Runtime di staging con chiavi ignote: non si prova che non puntino a produzione.';
        }
        if (array_key_exists('session_driver', $runtime)) {
            $sessionDriver = strtolower(trim((string) ($runtime['session_driver'] ?? '')));
            if (! in_array($sessionDriver, ['file', 'array', 'database', 'cookie'], true)
                && ! (in_array($sessionDriver, ['redis', 'memcached', 'dynamodb'], true)
                    && $declaresStaging($runtime['session_connection'] ?? null))) {
                $violations[] = 'La sessione di staging non e\' isolata: file/array/database di staging, oppure connessione che dichiara staging (SESSION_DRIVER/SESSION_CONNECTION).';
            }
        }

        $queue = strtolower(trim((string) ($runtime['queue_connection'] ?? '')));
        if (! in_array($queue, ['sync', 'database'], true)
            && ! ($declaresStaging($runtime['queue_prefix'] ?? null) && in_array($queue, ['redis', 'sqs', 'beanstalkd'], true))) {
            $violations[] = 'La coda di staging non e\' isolata: sync/database sul database di staging, oppure prefisso che dichiara staging (QUEUE_CONNECTION).';
        }
        $cache = strtolower(trim((string) ($runtime['cache_store'] ?? '')));
        if (! in_array($cache, ['array', 'file', 'database'], true)
            && ! ($declaresStaging($runtime['cache_prefix'] ?? null) && in_array($cache, ['redis', 'memcached', 'dynamodb'], true))) {
            $violations[] = 'La cache di staging non e\' isolata: array/file/database di staging, oppure prefisso che dichiara staging (CACHE_STORE).';
        }
        $disk = strtolower(trim((string) ($runtime['default_disk'] ?? '')));
        if (! in_array($disk, ['local', 'public'], true)
            && ! ($disk === 's3' && $declaresStaging($runtime['disk_bucket'] ?? null))) {
            $violations[] = 'Il disco di default di staging non e\' isolato: locale, oppure bucket che dichiara staging (FILESYSTEM_DISK).';
        }

        return $violations;
    }
}
