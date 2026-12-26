<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Modules\Tenant\Actions\GetTenantNameAction;
use Monolog\Formatter\FormatterInterface;
use Monolog\Handler\HandlerInterface;
use Monolog\Level;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\base64_decode;
use function Safe\class_uses;
use function Safe\inet_ntop;
use function Safe\inet_pton;
use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\realpath as safeRealpath;
use function Safe\scandir;

/**
 * Controllo di salute: il backup e' configurato in modo che serva davvero (REQ-31/32,
 * module_quaeris_fila5#73).
 *
 * Senza questo, la configurazione sbagliata sembra a posto: `backup:run` riesce e `backup:monitor`
 * dice «sano» anche se l'archivio sta sullo stesso server che deve proteggere, non e' cifrato, o se
 * gli allarmi vanno a un indirizzo segnaposto. Legge solo la configurazione (nessun accesso al disco
 * ne' al database), e vale solo in produzione: in sviluppo il disco locale e' la scelta giusta.
 *
 * Il controllo gira dove gira il backup, cioe' nello scheduler da console, dove il tenant si risolve da
 * `APP_URL` (non c'e' una richiesta con un host). Le connessioni `user` e `limesurvey` le definisce il
 * tenant (`config/<tld>/<tenant>/database.php`); se non lo fa, `TenantServiceProvider` ne crea una
 * copia della default, e il backup salverebbe due volte lo stesso database. Se `APP_URL` non
 * corrisponde a nessun tenant vale quello di fallback, `localhost`: e' l'errore che questo
 * controllo porta fuori prima della mattina in cui serve ripristinare.
 *
 * Secondo giro #73 (QA avversaria: backup che sembra vero ma non ripristina o non
 * conserva): il controllo ora rifiuta anche retention sotto i 24 mesi o con tetto di
 * spazio che cancella prima, strategia di pulizia ignota, monitor assente/di altro
 * nome/su altri dischi o con eta' massima oltre l'RPO di 24 ore, destinazione o
 * sorgenti vuote, database richiesti (`mysql`, `user`, `limesurvey`) fuori dal
 * backup, archivio non verificato o non cifrato, backup parziale tollerato
 * (`continue_on_failure`), disco S3 fuori UE o senza bucket/credenziali, endpoint
 * in chiaro, disco pubblico e allarmi che non recapita nessuno. Resta un controllo
 * di configurazione: non prova che un backup esista o si ripristini — primo backup
 * di produzione e restore provato sono evidenze operative (#73/#170), non codice.
 *
 * Terzo giro #73 (QA avversaria): chiusi i via libera falsi rimasti — cifratura ignota o
 * debole (`banana`, `aes128`) e AES-256 non disponibile in libzip, password/bucket/
 * credenziali placeholder, endpoint che contraddice la regione UE dichiarata, sorgenti
 * escluse dalle stesse `exclude` o directory illeggibili ignorate in silenzio, tre
 * connessioni sullo stesso database fisico (anche via `DB_URL`, che scavalca host e
 * database dichiarati), allarmi su mailer `log`/`array` o mittente di esempio, un secondo
 * monitor con eta' larga nascosto dietro il primo. La conservazione si misura sul totale
 * consecutivo `keep_all + keep_daily` (i periodi DefaultStrategy sono consecutivi) e i
 * messaggi riportano il valore misurato. I test del secondo giro che aspettavano questi
 * messaggi non erano mai stati visti verdi da un runner: ora girano.
 *
 * Quarto giro #73 (QA avversaria): endpoint locale/privato/IP o globale AWS con regione
 * UE dichiarata, visibility pubblica con maiuscole, `throw=false` che ingoia gli errori
 * di scrittura, password corta o uguale al segreto S3 (custodita fuori dal bucket solo
 * a parole), mailer ignoto o con transport `log` travestito da smtp e failover che
 * ripiega su log, alias loopback dello stesso database, username vuoto, exclude dentro
 * le sorgenti (tranne la temporary_directory), `.env` tra le sorgenti, follow_links,
 * destinazione duplicata o stesso bucket due volte, tenant fallback con maiuscole e
 * APP_ENV=prod (non e' production per Laravel: il check diceva ok senza guardare).
 * Percentuale invariata: bucket, password fuori dal bucket, primo backup e restore
 * restano evidenze esterne.
 *
 * Quinto giro #73 (QA avversaria): alias di ambiente/tenant (Production, prod-eu,
 * live, 127.0.0.2), sorgenti root/base/public/traversal/symlink che includono .env,
 * disco locale ammesso ma con root pubblica o dentro le sorgenti, endpoint
 * loopback travestito (localhost., IP ottale/decimale/esadecimale) o con query,
 * visibility ignota, ACL pubblica, throw non vero, password ripetuta o uguale a
 * quella del database, credenziali DB assenti, unix_socket e varianti read/write
 * che scavalcano host/database dichiarati, DB_URL con porta di default o query
 * socket/SSL, monitor con eta' NAN e notifiche senza notifiable. Percentuale
 * invariata: le evidenze esterne restano quelle del quarto giro.
 *
 * Sesto giro #73 (QA avversaria): temporary_directory che copre una sorgente
 * ed e' esclusa svuotava il backup dei file in silenzio; una sorgente
 * relativa (`.`, `..`) non dichiara dove sta e puo' essere la base; DB_URL
 * senza username/password o con schema di un altro driver scavalca le
 * credenziali dichiarate a fianco; la password dell'archivio uguale a quella
 * della variante read/write non e' custodita fuori; regione UE inventata
 * (`eu-west-99`), endpoint su dominio locale e stesso bucket con regione
 * dichiarata diversa non provano una seconda copia in UE. Percentuale
 * invariata: bucket, primo backup e restore restano evidenze esterne.
 *
 * D41 (#73, QA avversaria): retention reale sotto i pavimenti decisi
 * (keep_all/settimanali/annuali), nome backup traversal e monitor senza
 * MaximumStorageInMegabytes passavano: il dichiarato (continuity) non e'
 * il reale. Bucket UE, password fuori dal bucket, primo backup e restore
 * provato restano evidenze esterne.
 */
final class BackupConfigurationCheck extends Check
{
    /** Database con dati che il backup deve contenere (REQ-31/32). */
    /** @var list<string> */
    private const array REQUIRED_DATABASES = ['mysql', 'user', 'limesurvey'];

    /**
     * D273: regioni AWS vere per SES; una forma plausibile ma
     * inventata (eu-west-99) non risolve nessun endpoint SES.
     *
     * @var list<string>
     */
    private const array AWS_REGIONS = [
        'af-south-1', 'ap-east-1', 'ap-east-2', 'ap-northeast-1',
        'ap-northeast-2', 'ap-northeast-3', 'ap-south-1', 'ap-south-2',
        'ap-southeast-1', 'ap-southeast-2', 'ap-southeast-3',
        'ap-southeast-4', 'ap-southeast-5', 'ap-southeast-6',
        'ap-southeast-7', 'ca-central-1', 'ca-west-1', 'eu-central-1',
        'eu-central-2', 'eu-north-1', 'eu-south-1', 'eu-south-2',
        'eu-west-1', 'eu-west-2', 'eu-west-3', 'il-central-1',
        'me-central-1', 'me-south-1', 'mx-central-1', 'sa-east-1',
        'us-east-1', 'us-east-2', 'us-gov-east-1', 'us-gov-west-1',
        'us-west-1', 'us-west-2',
    ];

    private const string DEFAULT_STRATEGY = 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy';

    private const string MAXIMUM_AGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays';

    private const string MAXIMUM_STORAGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumStorageInMegabytes';

    /** @var list<string> */
    private const array FAILURE_NOTIFICATIONS = [
        'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification',
        'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification',
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification',
    ];

    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            // APP_ENV=prod/preprod sembra produzione e non lo e' per Laravel: dire ok
            // senza controllare niente e' il via libera falso peggiore.
            $env = mb_strtolower(trim((string) app()->environment()));
            if (preg_match('/(^|[-_.])(prod|production|live|prd)([-_.]|\d|$)|^preprod/', $env) === 1) {
                return $result->shortSummary('APP_ENV non produzione')
                    ->failed('Backup mal configurato: APP_ENV='.$env.' non e\' production, quindi questo controllo non gira: correggere APP_ENV in production.');
            }

            return $result->shortSummary('non produzione')->ok();
        }

        $problems = [
            ...$this->unknownKeyProblems(),
            ...$this->scalarValueProblems(),
            ...$this->tenantProblems(),
            ...$this->sourceProblems(),
            ...$this->connectionProblems(),
            ...$this->diskProblems(),
            ...$this->archiveProblems(),
            ...$this->retentionProblems(),
            ...$this->monitorProblems(),
            ...$this->alertProblems(),
        ];
        if ($problems === []) {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary(\count($problems).' problemi')->failed('Backup mal configurato: '.implode('; ', $problems).'.');
    }

    /**
     * D208: una chiave config ignota accanto a quella buona
     * (encription, disk/database al singolare, includes, too) non
     * la legge ne' il runtime ne' questo controllo: la
     * configurazione dichiarata sembrava quella verificata, come
     * una voce morta dentro una lista. Le sezioni sono quelle
     * chiuse di spatie/laravel-backup v10 e di questo controllo;
     * le mappe aperte (notifiche per classe, health check per
     * classe) restano aperte.
     *
     * @return list<string>
     */
    private function unknownKeyProblems(): array
    {
        $config = config('backup');
        if (! \is_array($config)) {
            return [];
        }
        $sections = [
            '' => ['allow_local_disk', 'backup', 'notifications', 'log_channel', 'monitor_backups', 'cleanup'],
            'backup' => ['name', 'source', 'database_dump_compressor', 'database_dump_file_timestamp_format', 'database_dump_filename_base', 'database_dump_file_extension', 'destination', 'temporary_directory', 'password', 'encryption', 'verify_backup', 'tries', 'retry_delay'],
            'backup.source' => ['files', 'databases'],
            'backup.source.files' => ['include', 'exclude', 'follow_links', 'ignore_unreadable_directories', 'relative_path'],
            'backup.destination' => ['compression_method', 'compression_level', 'filename_prefix', 'disks', 'continue_on_failure'],
            'notifications' => ['notifications', 'notifiable', 'mail', 'slack', 'discord', 'webhook'],
            'notifications.mail' => ['to', 'from'],
            'notifications.mail.from' => ['address', 'name'],
            'notifications.slack' => ['webhook_url', 'channel', 'username', 'icon'],
            'notifications.discord' => ['webhook_url', 'username', 'avatar_url'],
            'notifications.webhook' => ['url'],
            'cleanup' => ['strategy', 'default_strategy', 'tries', 'retry_delay'],
            'cleanup.default_strategy' => ['keep_all_backups_for_days', 'keep_daily_backups_for_days', 'keep_weekly_backups_for_weeks', 'keep_monthly_backups_for_months', 'keep_yearly_backups_for_years', 'delete_oldest_backups_when_using_more_megabytes_than'],
        ];
        $unknown = [];
        foreach ($sections as $path => $allowed) {
            $section = $config;
            foreach ($path === '' ? [] : explode('.', $path) as $key) {
                $section = \is_array($section) ? ($section[$key] ?? null) : null;
            }
            if (! \is_array($section)) {
                continue;
            }
            foreach (array_keys($section) as $key) {
                if (! \in_array($key, $allowed, true)) {
                    $unknown[] = 'backup'.($path === '' ? '' : '.'.$path).'.'.$key;
                }
            }
        }
        $monitors = $config['monitor_backups'] ?? null;
        if (\is_array($monitors)) {
            foreach ($monitors as $monitor) {
                if (! \is_array($monitor)) {
                    return ['voci del monitor del backup malformate (backup.monitor_backups): una voce non leggibile accanto a quella buona non viene guardata da nessuno'];
                }
                foreach (array_keys($monitor) as $key) {
                    if (! \in_array($key, ['name', 'disks', 'health_checks'], true)) {
                        $unknown[] = 'backup.monitor_backups.'.$key;
                    }
                }
            }
        }
        if ($unknown === []) {
            return [];
        }

        return ['chiavi di configurazione del backup non riconosciute ('.implode(', ', $unknown).'): una chiave scritta male accanto a quella buona non viene letta da nessuno, la configurazione dichiarata non e\' quella verificata'];
    }

    /**
     * D212: chiavi note (D208 le riconosce) con valori mai
     * verificati: tries 0 o stringa, retry_delay negativo,
     * compressione ignota o fuori scala, prefissi e nomi dump con
     * traversal o separatori, timestamp_format con separatori o
     * senza token di data, compressore che non e' una classe,
     * relative_path che non e' una directory assoluta esistente,
     * log_channel ignoto o nullo. Dichiarati e mai letti da
     * questo controllo: la configurazione sembrava verificata.
     *
     * @return list<string>
     */
    private function scalarValueProblems(): array
    {
        $config = config('backup');
        if (! \is_array($config)) {
            return [];
        }
        $invalid = [];
        $present = static function (array $section, string $key): bool {
            return \array_key_exists($key, $section);
        };
        $section = static function (mixed $value): array {
            return \is_array($value) ? $value : [];
        };
        $backup = $section($config['backup'] ?? null);
        $cleanup = $section($config['cleanup'] ?? null);
        $destination = $section($backup['destination'] ?? null);
        $files = $section($section($backup['source'] ?? null)['files'] ?? null);

        if ($present($config, 'allow_local_disk') && ! \is_bool($config['allow_local_disk'])) {
            $invalid[] = 'backup.allow_local_disk';
        }
        foreach (['backup' => $backup, 'cleanup' => $cleanup] as $name => $part) {
            if ($present($part, 'tries') && (! \is_int($part['tries']) || $part['tries'] < 1)) {
                $invalid[] = "backup.{$name}.tries";
            }
            if ($present($part, 'retry_delay') && (! \is_int($part['retry_delay']) || $part['retry_delay'] < 0)) {
                $invalid[] = "backup.{$name}.retry_delay";
            }
        }
        if ($present($destination, 'compression_method')
            && ! \in_array($destination['compression_method'], [-1, 8, 12, 14, 93, 95], true)) {
            $invalid[] = 'backup.backup.destination.compression_method';
        }
        if ($present($destination, 'compression_level')
            && (! \is_int($destination['compression_level'])
                || $destination['compression_level'] < -1 || $destination['compression_level'] > 9)) {
            $invalid[] = 'backup.backup.destination.compression_level';
        }
        $filenamePart = static function (mixed $value, bool $allowEmpty): bool {
            return \is_string($value)
                && ($allowEmpty || $value !== '')
                && trim($value) === $value
                && ! \in_array($value, ['.', '..'], true)
                && ! str_contains($value, '/') && ! str_contains($value, '\\')
                && preg_match('/[\p{Cc}\p{Cf}]/u', $value) !== 1;
        };
        if ($present($destination, 'filename_prefix')
            && ! $filenamePart($destination['filename_prefix'], true)) {
            $invalid[] = 'backup.backup.destination.filename_prefix';
        }
        if ($present($backup, 'database_dump_filename_base')
            && ! $filenamePart($backup['database_dump_filename_base'], false)) {
            $invalid[] = 'backup.backup.database_dump_filename_base';
        }
        if ($present($backup, 'database_dump_file_extension')
            && ! $filenamePart($backup['database_dump_file_extension'], true)) {
            $invalid[] = 'backup.backup.database_dump_file_extension';
        }
        $timestampFormat = $backup['database_dump_file_timestamp_format'] ?? null;
        if ($present($backup, 'database_dump_file_timestamp_format')
            && $timestampFormat !== null
            && (! $filenamePart($timestampFormat, false)
                || ! \is_string($timestampFormat)
                || preg_match('/[YymdHis]/', $timestampFormat) !== 1)) {
            $invalid[] = 'backup.backup.database_dump_file_timestamp_format';
        }
        if ($present($backup, 'database_dump_compressor')
            && $backup['database_dump_compressor'] !== null
            && (! \is_string($backup['database_dump_compressor'])
                || preg_match('/\A\\\\?[A-Z][A-Za-z0-9_]*(\\\\[A-Z][A-Za-z0-9_]*)+\z/', $backup['database_dump_compressor']) !== 1
                // D216: forma di classe ma classe inesistente:
                // il dump morirebbe al primo giro, non qui.
                // D221: esistente ma non un Compressor, idem.
                || ! $this->declaredClassIs($backup['database_dump_compressor'], 'Spatie\\DbDumper\\Compressors\\Compressor', ['Spatie\\DbDumper\\Compressors\\GzipCompressor']))) {
            $invalid[] = 'backup.backup.database_dump_compressor';
        }
        if ($present($files, 'relative_path')
            && (! \is_string($files['relative_path'])
                || ! str_starts_with($files['relative_path'], '/')
                || $this->normalizePath($files['relative_path']) === '/'
                || ! is_dir($files['relative_path']))) {
            $invalid[] = 'backup.backup.source.files.relative_path';
        }
        if ($present($config, 'log_channel') && $config['log_channel'] !== null) {
            $channels = config('logging.channels');
            if (! \is_string($config['log_channel'])
                || $config['log_channel'] === 'null'
                || ! \is_array($channels)
                || ! \array_key_exists($config['log_channel'], $channels)
                // D221: canale dichiarato ma che scarta (driver
                // null): esiste, i log del backup non si scrivono
                // da nessuna parte. D224: anche in forma composta,
                // stack di soli canali che scartano/vuoto/ignoto/in
                // tondo e single/daily su /dev/null.
                || $this->logChannelDiscards($config['log_channel'], $channels, [])) {
                $invalid[] = 'backup.log_channel';
            }
        }
        if ($invalid === []) {
            return [];
        }

        return ['valori di configurazione del backup non validi ('.implode(', ', $invalid).'): chiavi note con valori mai verificati, la configurazione dichiarata non e\' quella che gira'];
    }

    /**
     * @return list<string>
     */
    private function tenantProblems(): array
    {
        if (! class_exists(GetTenantNameAction::class)) {
            return [];
        }

        $tenant = mb_strtolower(trim((string) app(GetTenantNameAction::class)->execute()));
        $tenantHost = $this->normalizeHost(explode('/', $tenant)[0]);

        return $tenantHost === 'localhost' || $tenant === '' || $this->isPlaceholder($tenant)
            ? ['il tenant risolto da APP_URL in console e\' quello di fallback «localhost»: il backup salverebbe i database sbagliati (APP_URL)']
            : [];
    }

    /** Un file .env (anche annidato, mai seguendo symlink) dentro la sorgente. */
    private function sourceContainsEnvFile(string $directory): bool
    {
        $stack = [$directory];
        while ($stack !== []) {
            $current = array_pop($stack);
            try {
                $entries = scandir($current);
            } catch (\Throwable) {
                continue;
            }
            foreach ($entries as $entry) {
                if (! \is_string($entry) || $entry === '.' || $entry === '..') {
                    continue;
                }
                $path = $current.'/'.$entry;
                if (is_dir($path) && ! is_link($path)) {
                    $stack[] = $path;
                } elseif (is_file($path)
                    && preg_match('/^(\.env(\..*)?|[^.]+\.env(\..*)?|env\.(production|prod|local|staging|stage|testing|test|dev|live)(\..*)?)$/i', $entry) === 1
                    && preg_match('/\.example$/i', $entry) !== 1) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Sorgenti: un backup di niente, o senza le risposte dei questionari, sembra sano.
     *
     * @return list<string>
     */
    private function sourceProblems(): array
    {
        $problems = [];
        // D192: come le destinazioni (D185), una voce malformata
        // nelle liste sorgenti non si filtra via in silenzio: la
        // lista dichiarata non e' quella verificata.
        // D200: strings() ripuliva gli spazi ai bordi e il
        // controllo vedeva «mysql» dove il runtime cerca
        // « mysql »; anche il doppione esatto e' dichiarazione
        // ambigua, non una seconda voce.
        foreach ([
            config('backup.backup.source.databases'),
            config('backup.backup.source.files.include'),
            config('backup.backup.source.files.exclude'),
        ] as $rawList) {
            if ($rawList !== null && $this->malformedStringList($rawList)) {
                $problems[] = 'liste sorgenti del backup non valide (backup.source): ogni voce deve essere una stringa non vuota, senza spazi ai bordi o doppioni';
                break;
            }
        }
        $databases = $this->strings(config('backup.backup.source.databases'));
        if ($databases === []) {
            $problems[] = 'nessun database nel backup (backup.source.databases vuota)';
        }
        $missing = array_values(array_diff(self::REQUIRED_DATABASES, $databases));
        if ($missing !== []) {
            $problems[] = 'database richiesti fuori dal backup: '.implode(', ', $missing).' (le risposte e gli utenti devono stare nel backup)';
        }
        if (\count($databases) !== \count(array_unique($databases))) {
            $problems[] = 'database duplicati nel backup (backup.source.databases)';
        }
        $include = $this->strings(config('backup.backup.source.files.include'));
        if ($include === []) {
            $problems[] = 'nessun file nel backup (backup.source.files.include vuota)';
        }
        $normalizedIncludes = array_map(fn (string $path): string => $this->normalizePath($path), $include);
        if (\count($normalizedIncludes) !== \count(array_unique($normalizedIncludes))) {
            $problems[] = 'sorgenti del backup duplicate con alias di percorso (backup.source.files.include): la stessa sorgente due volte non e\' una seconda sorgente';
        }
        foreach ($include as $index => $included) {
            $normalized = $normalizedIncludes[$index];
            if (! str_starts_with(trim($included), '/')) {
                // Relativa alla cwd dello scheduler: `.` o `..` possono essere
                // la base dell'applicazione senza dichiararlo (sesto giro).
                $problems[] = 'una sorgente del backup e\' un percorso relativo (backup.source.files.include): va dichiarata assoluta, altrimenti non si sa cosa entra nell\'archivio';
                break;
            }
            // Root, base dell'applicazione e public includono .env, codice e file
            // serviti dal web: una sorgente cosi' non e' «solo i dati».
            if ($normalized === '/' || $this->isPathWithin($this->normalizePath(base_path()), $normalized)
                || $normalized === $this->normalizePath(public_path())
                || ($this->isPathWithin($normalized, $this->normalizePath(public_path()))
                    && ! $this->isPathWithin($normalized, $this->normalizePath(public_path('uploads'))))) {
                $problems[] = 'una sorgente del backup e\' la root, la base dell\'applicazione o la cartella public (backup.source.files.include): includerebbe .env e file serviti dal web';
                break;
            }
            if (is_link($included)) {
                $problems[] = 'una sorgente del backup e\' un symlink (backup.source.files.include): con follow_links=false puo\' restare fuori o puntare altrove, dichiarare il percorso reale';
                break;
            }
            // Cluster BD: una sorgente inesistente e' un backup di niente
            // dichiarato sano; un file env con nome rovesciato dentro la
            // sorgente (production.env, env.production) e' un .env.
            if (! file_exists($normalized)) {
                $problems[] = 'una sorgente del backup e\' inesistente (backup.source.files.include): il backup dei file sarebbe vuoto o fallirebbe in silenzio';
                break;
            }
            // Quindicesimo giro cluster EB #73: anche un .env in una
            // sottocartella della sorgente entra nell'archivio; la
            // scansione del solo primo livello lo lasciava passare.
            if (is_dir($normalized) && $this->sourceContainsEnvFile($normalized)) {
                $problems[] = 'una sorgente del backup contiene un file .env (backup.source.files.include): i segreti non vanno nell\'archivio';
                break;
            }
        }
        $temporaryRaw = config('backup.backup.temporary_directory');
        if (\is_string($temporaryRaw) && trim($temporaryRaw) !== '' && ! str_starts_with(trim($temporaryRaw), '/')) {
            // Quindicesimo giro cluster EB #73: relativa alla cwd dello
            // scheduler, "public/backup-temp" serve i dump dal web
            // senza dichiararlo, come le sorgenti relative.
            $problems[] = 'la temporary_directory e\' un percorso relativo (backup.temporary_directory): va dichiarata assoluta, altrimenti i dump in lavorazione possono finire in public';
        }
        $temporary = \is_string($temporaryRaw) ? $this->normalizePath($temporaryRaw) : '';
        $excludes = $this->strings(config('backup.backup.source.files.exclude'));
        foreach ($excludes as $excluded) {
            $excludedPath = $this->normalizePath($excluded);
            // L'unica exclude dentro una sorgente ammessa e' la temporary_directory:
            // li' stanno i dump in lavorazione, non i dati. Ogni altra sottocartella
            // esclusa e' un backup parziale in silenzio.
            if ($temporary !== '' && ($excludedPath === $temporary || str_starts_with($excludedPath, $temporary.'/'))) {
                continue;
            }
            foreach ($include as $included) {
                $includedPath = $this->normalizePath($included);
                if ($excludedPath !== '' && ($includedPath === $excludedPath
                    || str_starts_with($includedPath, $excludedPath.'/')
                    || str_starts_with($excludedPath, $includedPath.'/'))) {
                    $problems[] = 'una sorgente del backup e\' esclusa dalle stesse exclude (backup.source.files): i file non entrano nell\'archivio';
                    break 2;
                }
            }
        }
        foreach ($include as $included) {
            if (preg_match('/(^|\/)(\.env(\.[^\/]*)?|[^\/]+\.env(\.[^\/]*)?|env\.(production|prod|local|staging|stage|testing|test|dev|live)(\.[^\/]*)?)$/i', rtrim(trim($included), '/')) === 1
                && preg_match('/\.example$/i', rtrim(trim($included), '/')) !== 1) {
                $problems[] = 'il file .env e\' tra le sorgenti del backup (backup.source.files.include): i segreti non vanno nell\'archivio';
                break;
            }
        }
        // D90 (#169): solo false vero dichiara la forma sicura, come
        // verify_backup. 1/'true'/'false'/0/assente sono forme
        // equivalenti o ignote che il controllo ===true lasciava
        // passare in silenzio.
        if (config('backup.backup.source.files.follow_links') !== false) {
            $problems[] = 'follow_links deve essere false: seguire i symlink fuori dalle sorgenti dichiarate (backup.source.files) puo\' includere altro o girare in tondo';
        }
        if ($temporary !== '' && ($temporary === '/'
            || $this->isPathWithin($temporary, $this->normalizePath(public_path())))) {
            $problems[] = 'la temporary_directory sta nella cartella public o nella root: i dump in lavorazione sarebbero serviti dal web (backup.temporary_directory)';
        }
        if ($temporary !== '') {
            foreach ($include as $included) {
                $includedPath = $this->normalizePath($included);
                $tempInside = $temporary === $includedPath || str_starts_with($temporary, $includedPath.'/');
                $tempExcluded = false;
                foreach ($excludes as $excluded) {
                    $excludedPath = $this->normalizePath($excluded);
                    if ($temporary === $excludedPath || str_starts_with($temporary, $excludedPath.'/')) {
                        $tempExcluded = true;
                    }
                }
                if ($tempInside && ! $tempExcluded) {
                    $problems[] = 'la temporary_directory sta dentro una sorgente e non e\' esclusa: i dump in lavorazione finiscono nell\'archivio (backup.temporary_directory)';
                    break;
                }
                if ($tempExcluded && $this->isPathWithin($includedPath, $temporary)) {
                    // L'exclude della temporary e' ammessa solo per la
                    // sottocartella dei dump: se la temporary copre la
                    // sorgente, escluderla svuota il backup dei file.
                    $problems[] = 'la temporary_directory copre una sorgente del backup ed e\' esclusa: i file non entrano nell\'archivio (backup.temporary_directory)';
                    break;
                }
            }
        }
        if (config('backup.backup.source.files.ignore_unreadable_directories') !== false) {
            $problems[] = 'ignore_unreadable_directories deve essere false: le directory illeggibili ignorate in silenzio sono un backup parziale senza sintomo';
        }
        $name = config('backup.backup.name');
        if (! \is_string($name) || trim($name) === '') {
            $problems[] = 'nome del backup vuoto (backup.name): il monitor non sa cosa guardare';
        } elseif ($this->isPlaceholder($name)) {
            $problems[] = 'nome del backup placeholder non sostituito (backup.name/APP_NAME): il monitor guarda un nome che non esiste';
        } elseif (trim($name) !== $name || \in_array(trim($name), ['.', '..'], true)
            || str_contains($name, '/') || str_contains($name, '\\')
            || preg_match('/[\p{Cc}\p{Cf}]/u', $name) === 1 || \strlen($name) > 100) {
            // D41 (#73): il nome e' la cartella sul disco di destinazione.
            // `../fuori`, separatori o controlli non sono un nome anche se
            // il monitor li ripete uguali: l'archivio finirebbe fuori dal
            // perimetro che il monitor guarda.
            $problems[] = 'nome del backup non valido (backup.name/APP_NAME): separatori, traversal o controlli non sono un nome di cartella sul disco';
        }

        return $problems;
    }

    /**
     * Connessioni richieste: credenziali presenti, niente socket o varianti
     * read/write che scavalcano host/database dichiarati, identita' fisica
     * distinta (alias loopback, porta di default e DB_URL inclusi).
     *
     * @return list<string>
     */
    private function connectionProblems(): array
    {
        $problems = [];
        $identities = [];
        foreach ($this->strings(config('backup.backup.source.databases')) as $connection) {
            $config = config("database.connections.{$connection}");
            if (! \is_array($config)) {
                $problems[] = "la connessione «{$connection}» del backup non e' configurata";

                continue;
            }
            $driver = \is_string($config['driver'] ?? null) ? mb_strtolower(trim($config['driver'])) : '';
            if (! \in_array($driver, ['mysql', 'mariadb'], true)) {
                $problems[] = "la connessione «{$connection}» del backup usa il driver «{$driver}», non verificato per il dump dei database richiesti";

                continue;
            }

            // Base + varianti read/write: Laravel le fonde sopra la base, quindi
            // un database/username/socket dichiarato li' scavalca la dichiarazione.
            $variants = $this->connectionVariants($config);

            $usernames = [];
            $passwords = [];
            foreach ($variants as $variant) {
                if (\array_key_exists('username', $variant)) {
                    $usernames[] = $variant['username'];
                }
                if (\array_key_exists('password', $variant)) {
                    $passwords[] = $variant['password'];
                }
                if ($this->present($variant['unix_socket'] ?? null)) {
                    $problems[] = "la connessione «{$connection}» del backup dichiara unix_socket: il socket scavalca l'host dichiarato e il dump puo' venire da un altro server";
                    break;
                }
            }
            if ($usernames === [] || array_filter($usernames, fn (mixed $u): bool => ! $this->present($u) || $this->isPlaceholder($u)) !== []) {
                $problems[] = "la connessione «{$connection}» del backup non dichiara uno username valido: il dump non puo' autenticarsi";
            }
            if ($passwords === [] || array_filter($passwords, fn (mixed $pw): bool => ! $this->present($pw) || $this->isPlaceholder($pw)) !== []) {
                // Mai il valore nel messaggio: e' una password, anche se segnaposto.
                $problems[] = "la connessione «{$connection}» del backup non dichiara una password valida: il dump non puo' autenticarsi";
            }

            // Cluster BD: un host vuoto/non stringa in lista viene scelto a
            // caso da Laravel e punta a localhost; scartarlo in silenzio
            // (strings()) dichiarava sano un dump dall'host sbagliato.
            foreach ($variants as $rawVariant) {
                $rawHost = $rawVariant['host'] ?? null;
                if (\is_array($rawHost)) {
                    // D244: lista host associativa/sparsa o con
                    // doppioni, come le liste di D242/D200: le
                    // chiavi e la seconda copia sono dichiarazione
                    // morta che nessuno nominava.
                    $canonicalHosts = array_map(
                        static fn (mixed $candidate): string => \is_string($candidate) ? mb_strtolower(trim($candidate)) : '',
                        $rawHost,
                    );
                    if (! array_is_list($rawHost)
                        || \count($canonicalHosts) !== \count(array_unique($canonicalHosts))) {
                        $problems[] = "la connessione «{$connection}» del backup dichiara un host in lista non valido (chiavi associative o doppioni): Laravel lo sceglierebbe a caso e il dump verrebbe da localhost";
                        break;
                    }
                    foreach ($rawHost as $candidate) {
                        if (! \is_string($candidate) || trim($candidate) === '') {
                            $problems[] = "la connessione «{$connection}» del backup dichiara un host in lista non valido (vuoto o non stringa): Laravel lo sceglierebbe a caso e il dump verrebbe da localhost";
                            break 2;
                        }
                    }
                }
            }

            $ownIdentities = [];
            foreach ($variants as $variantIndex => $variant) {
                $effective = $variantIndex === 0 ? $config : array_merge($config, $variant);
                unset($effective['read'], $effective['write']);

                $port = $effective['port'] ?? null;
                if ($port !== null && (! is_numeric($port) || (int) $port < 1 || (int) $port > 65535
                    || (string) (int) $port !== trim((string) $port))) {
                    $problems[] = "la connessione «{$connection}» del backup dichiara una porta non valida";

                    continue;
                }
                $effectivePort = $port === null ? '3306' : (string) (int) $port;

                $url = $effective['url'] ?? null;
                if (\is_string($url) && trim($url) !== '') {
                    try {
                        $parts = parse_url(trim($url));
                    } catch (\Throwable) {
                        $parts = [];
                    }
                    $host = \is_array($parts) && \is_string($parts['host'] ?? null) ? $parts['host'] : '';
                    $database = \is_array($parts) && \is_string($parts['path'] ?? null) ? trim(urldecode($parts['path']), '/') : '';
                    $query = \is_array($parts) && \is_string($parts['query'] ?? null) ? $parts['query'] : '';
                    if ($this->urlQueryOverrides($query)) {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL con query che scavalca host/database/socket/SSL: non verificabile";

                        continue;
                    }
                    if ($host === '' || $database === '') {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL non verificabile (host o database assenti)";

                        continue;
                    }
                    // DB_URL scavalca anche username/password dichiarati a
                    // fianco: senza credenziali nell'URL il dump non si
                    // autentica, e uno schema di un altro driver non e'
                    // questo database (sesto giro). Mai i valori nel messaggio.
                    $scheme = \is_array($parts) && \is_string($parts['scheme'] ?? null) ? mb_strtolower($parts['scheme']) : '';
                    $urlUser = \is_array($parts) && \is_string($parts['user'] ?? null) ? urldecode($parts['user']) : '';
                    $urlPass = \is_array($parts) && \is_string($parts['pass'] ?? null) ? urldecode($parts['pass']) : '';
                    if (! \in_array($scheme, ['mysql', 'mariadb'], true)
                        || ! $this->present($urlUser) || $this->isPlaceholder($urlUser)
                        || ! $this->present($urlPass) || $this->isPlaceholder($urlPass)) {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL senza credenziali complete o con schema di un altro driver: scavalca le credenziali dichiarate e il dump non si autentica";
                    }
                    // Cluster BD: porta 0 in DB_URL non rende distinto lo
                    // stesso database (PDO usa la default o rifiuta).
                    if (\is_array($parts) && \is_int($parts['port'] ?? null) && ($parts['port'] < 1 || $parts['port'] > 65535)) {
                        $problems[] = "la connessione «{$connection}» del backup dichiara una porta non valida in DB_URL";

                        continue;
                    }
                    $hosts = [$host];
                    // Senza porta nell'URL vale quella di default del driver, non
                    // quella dichiarata a fianco: e' l'identita' fisica.
                    $effectivePort = \is_array($parts) && \is_int($parts['port'] ?? null) ? (string) $parts['port'] : '3306';
                } else {
                    $hosts = $this->strings(\is_array($effective['host'] ?? null) ? $effective['host'] : [$effective['host'] ?? null]);
                    $database = \is_string($effective['database'] ?? null) ? trim($effective['database']) : '';
                    if ($hosts === [] && ! $this->present($effective['unix_socket'] ?? null)) {
                        $problems[] = "la connessione «{$connection}» del backup non dichiara un host: non si sa quale server si sta salvando";
                    }
                    if ($database === '') {
                        $problems[] = "la connessione «{$connection}» del backup non dichiara un database";
                    }
                }

                if ($database !== '' && $this->isPlaceholder($database)) {
                    $problems[] = "la connessione «{$connection}» del backup usa un database placeholder non sostituito";
                }
                foreach ($hosts as $host) {
                    if (preg_match('/(^|\.)example\.(com|org|net)$/', mb_strtolower(rtrim(trim($host), '.'))) === 1
                        || preg_match('/\.(invalid|test|example)$/', mb_strtolower(rtrim(trim($host), '.'))) === 1
                        || $this->isPlaceholder($host)) {
                        $problems[] = "la connessione «{$connection}» del backup punta a un host di esempio o placeholder, non a un server vero";
                        break;
                    }
                }
                if ($database !== '') {
                    foreach ($hosts as $host) {
                        $ownIdentities[] = $this->normalizeHost($host).':'.$effectivePort.'/'.mb_strtolower($database);
                    }
                }
            }

            foreach (array_unique($ownIdentities) as $identity) {
                if (\in_array($identity, $identities, true)) {
                    $problems[] = 'due connessioni del backup puntano allo stesso database fisico: uno dei database richiesti resta fuori dall\'archivio';
                    break;
                }
            }
            $identities = [...$identities, ...array_unique($ownIdentities)];
        }

        return $problems;
    }

    /** Chiavi di query DB_URL che scavalcano la dichiarazione, anche codificate. */
    private function urlQueryOverrides(string $query): bool
    {
        if ($query === '') {
            return false;
        }
        $decoded = mb_strtolower(urldecode(str_replace(';', '&', $query)));
        foreach (explode('&', $decoded) as $pair) {
            $key = trim(explode('=', $pair, 2)[0]);
            if (\in_array($key, ['host', 'database', 'username', 'password', 'port', 'unix_socket', 'socket', 'ssl', 'ssl-mode', 'sslmode', 'ssl-ca', 'sslca', 'options', 'url', 'read', 'write'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Destinazione: fuori dal server, in UE, privata, con bucket e credenziali presenti
     * (solo presenza: i valori non entrano mai nel messaggio).
     *
     * @return list<string>
     */
    private function diskProblems(): array
    {
        $rawDisks = config('backup.backup.destination.disks');
        $disks = $this->strings($rawDisks);
        $problems = [];
        // D185: una destinazione non stringa o vuota nella lista
        // non si ignora in silenzio: la lista dichiarata non e'
        // quella verificata.
        // D200: « backup » con spazi ai bordi veniva letto
        // ripulito qui e cercato esatto dal runtime.
        if ($rawDisks !== null && $this->malformedStringList($rawDisks)) {
            $problems[] = 'destinazioni del backup non valide (backup.destination.disks): ogni destinazione deve essere il nome di un disco, senza spazi ai bordi o doppioni';
        }
        if ($disks === []) {
            return [...$problems, 'nessuna destinazione per il backup (backup.destination.disks vuota)'];
        }
        if (\count($disks) !== \count(array_unique($disks))) {
            $problems[] = 'destinazioni del backup duplicate (backup.destination.disks): la stessa copia due volte non e\' una seconda copia';
        }
        $buckets = [];
        $localRoots = [];
        foreach ($disks as $disk) {
            $config = config("filesystems.disks.{$disk}");
            if (! \is_array($config) || ! \is_string($config['driver'] ?? null)) {
                $problems[] = "il disco «{$disk}» non e' configurato";

                continue;
            }
            $driver = $config['driver'];
            if ($driver === 'local') {
                if (config('backup.allow_local_disk') !== true) {
                    $problems[] = "il disco «{$disk}» e' locale: un backup sullo stesso server non sopravvive al guasto che deve coprire (BACKUP_DISK_DRIVER=s3, o BACKUP_ALLOW_LOCAL_DISK=true se e' un montaggio fuori dal server)";
                }
                // Anche ammesso come montaggio fuori dal server, la root non puo'
                // essere public, la root del filesystem o dentro le sorgenti:
                // li' l'archivio sarebbe servito dal web o conterrebbe se stesso.
                $rootPath = \is_string($config['root'] ?? null) ? trim($config['root']) : '';
                if ($rootPath === '' || ! str_starts_with($rootPath, '/')) {
                    $problems[] = "il disco «{$disk}» non dichiara una root assoluta (filesystems.disks.{$disk}.root)";
                } else {
                    $normalizedRoot = $this->normalizePath($rootPath);
                    $insideSource = false;
                    foreach ($this->strings(config('backup.backup.source.files.include')) as $included) {
                        if ($this->isPathWithin($normalizedRoot, $this->normalizePath($included))) {
                            $insideSource = true;
                        }
                    }
                    if ($normalizedRoot === '/' || $this->isPathWithin($normalizedRoot, $this->normalizePath(public_path())) || $insideSource) {
                        $problems[] = "la root del disco «{$disk}» sta in public, nella root o dentro le sorgenti del backup: l'archivio sarebbe servito dal web o conterrebbe se stesso";
                    }
                }
                // D95: come sul disco S3, visibility private esplicita.
                // Assente o non stringa (false/0/array) passava in
                // silenzio ed e' una forma ignota, non una garanzia.
                // D204: forma esatta, non ripulita: « PRIVATE » si
                // leggeva private qui e il runtime lo usa esatto,
                // come le voci di lista con spazi di D200.
                if (($config['visibility'] ?? null) !== 'private') {
                    $problems[] = "il disco «{$disk}» e' pubblico o non privato (visibility deve essere private): il backup contiene dati personali";
                }
                // D134: directory_visibility e' la chiave che
                // Laravel/Flysystem onorano per le cartelle del
                // disco locale: public con visibility private
                // dichiarata esponeva le cartelle dell'archivio.
                if (\array_key_exists('directory_visibility', $config)
                    && $config['directory_visibility'] !== 'private') {
                    $problems[] = "il disco «{$disk}» dichiara directory_visibility non private: le cartelle del backup sarebbero esposte, il backup contiene dati personali";
                }
                // D95: `serve` vero (in qualunque forma) registra la
                // rotta che serve i file del disco dal web, e un
                // `url` dichiara l'archivio raggiungibile: entrambi
                // fuori dal perimetro di un disco di backup.
                if (\array_key_exists('serve', $config) && $config['serve'] !== false) {
                    $problems[] = "il disco «{$disk}» ha serve attivo (serve deve essere false): i file del backup sarebbero serviti dal web";
                }
                if (\array_key_exists('url', $config) && $config['url'] !== null && $config['url'] !== '') {
                    $problems[] = "il disco «{$disk}» dichiara un url (url deve essere assente): l'archivio non deve essere raggiungibile dal web";
                }
                if (($config['throw'] ?? null) !== true) {
                    $problems[] = "il disco «{$disk}» non ha throw=true: gli errori di scrittura vengono ingoiati e il backup sembra riuscito";
                }
                // D189: come lo stesso bucket (D185), due dischi
                // locali sulla stessa root o con root annidata
                // sono una copia sola, anche in altra grafia
                // (slash finale, ./, risalita): la root
                // normalizzata e' l'identita' della destinazione.
                if ($rootPath !== '' && str_starts_with($rootPath, '/')) {
                    $normalizedRoot = $this->normalizePath($rootPath);
                    foreach ($localRoots as $seenRoot) {
                        if ($this->isPathWithin($normalizedRoot, $seenRoot)
                            || $this->isPathWithin($seenRoot, $normalizedRoot)) {
                            $problems[] = 'due destinazioni del backup puntano alla stessa root locale: una copia sola, non due';
                            break;
                        }
                    }
                    $localRoots[] = $normalizedRoot;
                }
                // D105 (#169): visibility private con permissions
                // private leggibili da gruppo/altri (0644/0755) e'
                // un archivio esposto sul filesystem condiviso.
                if (isset($config['permissions'])
                    && ! $this->privatePermissionsArePrivate($config['permissions'])) {
                    $problems[] = "il disco «{$disk}» dichiara permissions private leggibili da gruppo o altri (permissions.file.private/dir.private): l'archivio contiene dati personali";
                }

                continue;
            }
            if ($driver !== 's3') {
                $problems[] = "il disco «{$disk}» usa il driver «{$driver}», non verificato per il backup fuori dal server in UE";

                continue;
            }
            if (! $this->present($config['bucket'] ?? null)) {
                $problems[] = "il disco «{$disk}» non ha un bucket (BACKUP_S3_BUCKET)";
            } elseif ($this->isPlaceholder($config['bucket'])) {
                $problems[] = "il bucket del disco «{$disk}» e' un placeholder non sostituito (BACKUP_S3_BUCKET)";
            }
            if (! $this->present($config['key'] ?? null) || ! $this->present($config['secret'] ?? null)) {
                $problems[] = "il disco «{$disk}» non ha credenziali complete (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            } elseif ($this->isPlaceholder($config['key']) || $this->isPlaceholder($config['secret'])) {
                $problems[] = "le credenziali del disco «{$disk}» sono un placeholder non sostituito (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            } elseif (\is_string($config['key']) && \is_string($config['secret']) && hash_equals(trim($config['key']), trim($config['secret']))) {
                $problems[] = "le credenziali del disco «{$disk}» hanno chiave e segreto uguali: non sono credenziali vere (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            }
            // D204: regione in forma esatta, non ripulita.
            $region = $config['region'] ?? null;
            // Regioni UE reali: `eu-west-99` non esiste; eu-west-2 (Londra) ed
            // eu-central-2 (Zurigo) esistono ma non sono UE (cluster BD).
            if (! \in_array($region, ['eu-central-1', 'eu-west-1', 'eu-west-3', 'eu-north-1', 'eu-south-1', 'eu-south-2'], true)) {
                $problems[] = "il disco «{$disk}» non dichiara una regione UE (BACKUP_S3_REGION): il backup deve stare in UE";
            }
            $endpoint = $config['endpoint'] ?? null;
            if ($this->present($endpoint)) {
                $problems = [...$problems, ...$this->endpointProblems($disk, \is_string($endpoint) ? trim($endpoint) : '')];
            }
            // D204: visibility in forma esatta, non ripulita.
            if (($config['visibility'] ?? null) !== 'private') {
                $problems[] = "il disco «{$disk}» non dichiara visibility=private: un bucket pubblico o con visibility ignota espone dati personali";
            }
            // D134: come sul locale, directory_visibility passa
            // nella config Flysystem anche per S3: non privata
            // dichiara cartelle esposte con visibility private.
            if (\array_key_exists('directory_visibility', $config)
                && $config['directory_visibility'] !== 'private') {
                $problems[] = "il disco «{$disk}» dichiara directory_visibility non private: le cartelle del backup sarebbero esposte, il backup contiene dati personali";
            }
            // Quattordicesimo giro cluster DI #73: come il canale outbound
            // #161, non solo public-*: authenticated-read/aws-exec-read/
            // log-delivery-write aprono a terzi, un Grant nelle options
            // finisce nel PutObject anche con visibility private, e una
            // visibility pubblica nelle options scavalca quella dichiarata.
            // Allowlist dei soli ACL privati; options non array = chiuso.
            if (isset($config['options']) && ! \is_array($config['options'])) {
                $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options non leggibili): il backup contiene dati personali";
            }
            $options = \is_array($config['options'] ?? null) ? $config['options'] : [];
            foreach ([$config['acl'] ?? null, $options['ACL'] ?? null, $options['acl'] ?? null] as $acl) {
                if ($acl !== null && ! \in_array($acl, ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true)) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.ACL): il backup contiene dati personali";
                    break;
                }
            }
            foreach (['GrantFullControl', 'GrantRead', 'GrantReadACP', 'GrantWriteACP'] as $grant) {
                if (($options[$grant] ?? null) !== null) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$grant}): il backup contiene dati personali";
                    break;
                }
            }
            // D118: stessa chiave Grant/ACL/visibility in altra
            // grafia (grantRead, Acl, Visibility) e' la stessa
            // dichiarazione verso terzi, nominata come la canonica.
            foreach ($options as $optionKey => $optionValue) {
                if (! \is_string($optionKey) || $optionValue === null
                    || \in_array($optionKey, ['GrantFullControl', 'GrantRead', 'GrantReadACP', 'GrantWriteACP', 'ACL', 'acl', 'visibility'], true)) {
                    continue;
                }
                $normalizedKey = preg_replace('/[^a-z0-9]/', '', mb_strtolower($optionKey)) ?? '';
                if (\in_array($normalizedKey, ['grantfullcontrol', 'grantread', 'grantreadacp', 'grantwriteacp'], true)) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
                if ($normalizedKey === 'acl'
                    && ! \in_array($optionValue, ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true)) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
                if ($normalizedKey === 'visibility' && $optionValue !== 'private') {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
            }
            $optionsVisibility = $options['visibility'] ?? null;
            if ($optionsVisibility !== null && $optionsVisibility !== 'private') {
                $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.visibility): il backup contiene dati personali";
            }
            if (($config['throw'] ?? null) !== true) {
                $problems[] = "il disco «{$disk}» non ha throw=true: gli errori di scrittura sul bucket vengono ingoiati e il backup sembra riuscito";
            }
            // D105 (#169): come sul locale (D95), url/serve su S3
            // dichiarano l'archivio raggiungibile dal web.
            if (\array_key_exists('serve', $config) && $config['serve'] !== false) {
                $problems[] = "il disco «{$disk}» ha serve attivo (serve deve essere false): i file del backup sarebbero serviti dal web";
            }
            if (\array_key_exists('url', $config) && $config['url'] !== null && $config['url'] !== '') {
                $problems[] = "il disco «{$disk}» dichiara un url (url deve essere assente): l'archivio non deve essere raggiungibile dal web";
            }
            if ($this->present($config['bucket'] ?? null)) {
                // Il nome del bucket e' unico: dichiarare un'altra
                // regione non crea una seconda copia, e nemmeno
                // scrivere l'endpoint in altra grafia (D185:
                // assente contro esplicito AWS, slash finale,
                // virtual-host): stesso bucket, una copia sola.
                $bucketIdentity = rtrim(mb_strtolower(trim(\is_string($config['bucket']) ? $config['bucket'] : '')), '.');
                if (\in_array($bucketIdentity, $buckets, true)) {
                    $problems[] = 'due destinazioni del backup puntano allo stesso bucket: una copia sola, non due';
                }
                $buckets[] = $bucketIdentity;
            }
        }

        return $problems;
    }

    /**
     * Archivio: cifrato, verificato dopo la scrittura, mai parziale in silenzio.
     *
     * @return list<string>
     */
    private function archiveProblems(): array
    {
        $problems = [];
        $password = config('backup.backup.password');
        if (! \is_string($password) || trim($password) === '') {
            $problems[] = 'l\'archivio non e\' cifrato (BACKUP_ARCHIVE_PASSWORD vuota)';
        } elseif ($this->isPlaceholder($password)) {
            // Mai il valore nel messaggio: e' una password, anche se segnaposto.
            $problems[] = 'la password dell\'archivio e\' un placeholder non sostituito (BACKUP_ARCHIVE_PASSWORD)';
        } elseif (\strlen(trim($password)) < 16) {
            $problems[] = 'la password dell\'archivio e\' troppo corta (BACKUP_ARCHIVE_PASSWORD, almeno 16 caratteri): AES-256 con password debole si apre a forza bruta';
        } elseif (\count(array_unique(str_split(trim($password)))) <= 4) {
            $problems[] = 'la password dell\'archivio e\' ripetuta o prevedibile (BACKUP_ARCHIVE_PASSWORD): AES-256 con password debole si apre a forza bruta';
        } else {
            // Custodita fuori dal bucket: se e' il segreto/chiave/nome del bucket,
            // chi ha le credenziali del bucket apre anche l'archivio.
            $backupName = config('backup.backup.name');
            if (\is_string($backupName) && $backupName !== '' && hash_equals(trim($password), trim($backupName))) {
                $problems[] = 'la password dell\'archivio coincide con il nome del backup: va custodita fuori dal bucket, distinta da ogni valore noto';
            }
            foreach ($this->strings(config('backup.backup.source.databases')) as $connectionName) {
                $connectionConfig = config("database.connections.{$connectionName}");
                if (! \is_array($connectionConfig)) {
                    continue;
                }
                // Base e varianti read/write: la credenziale che conta e'
                // anche quella dichiarata nella variante (sesto giro) e
                // quella dentro DB_URL, che scavalca i campi a fianco
                // (cluster AN). Mai i valori nel messaggio.
                foreach ($this->connectionVariants($connectionConfig) as $credentialSet) {
                    $credentials = [];
                    foreach (['password', 'username'] as $field) {
                        if (\is_string($credentialSet[$field] ?? null) && $credentialSet[$field] !== '') {
                            $credentials[] = $credentialSet[$field];
                        }
                    }
                    if (\is_string($credentialSet['url'] ?? null) && trim($credentialSet['url']) !== '') {
                        try {
                            $urlParts = parse_url(trim($credentialSet['url']));
                        } catch (\Throwable) {
                            $urlParts = [];
                        }
                        foreach (['user', 'pass'] as $field) {
                            if (\is_array($urlParts) && \is_string($urlParts[$field] ?? null) && $urlParts[$field] !== '') {
                                $credentials[] = urldecode($urlParts[$field]);
                            }
                        }
                    }
                    foreach ($credentials as $credential) {
                        if (hash_equals(trim($password), trim($credential))) {
                            $problems[] = 'la password dell\'archivio coincide con una credenziale del database: va custodita fuori dal bucket, distinta dalle credenziali DB';
                            break 3;
                        }
                    }
                }
            }
            foreach ($this->strings(config('backup.backup.destination.disks')) as $disk) {
                $diskConfig = config("filesystems.disks.{$disk}");
                if (! \is_array($diskConfig)) {
                    continue;
                }
                foreach (['secret', 'key', 'bucket'] as $field) {
                    if (\is_string($diskConfig[$field] ?? null) && $diskConfig[$field] !== ''
                        && hash_equals(trim($password), trim($diskConfig[$field]))) {
                        $problems[] = 'la password dell\'archivio coincide con una credenziale del bucket: va custodita fuori dal bucket, distinta da chiave, segreto e nome';
                        break 2;
                    }
                }
            }
            // D118: password uguale ad APP_KEY (anche decodificata
            // dal prefisso base64:): chi legge .env apre l'archivio.
            // Mai il valore nel messaggio.
            $appKey = config('app.key');
            if (\is_string($appKey) && trim($appKey) !== '') {
                $appKeyCandidates = [trim($appKey)];
                $stripped = str_starts_with(trim($appKey), 'base64:')
                    ? substr(trim($appKey), 7) : trim($appKey);
                $appKeyCandidates[] = $stripped;
                try {
                    $decoded = base64_decode($stripped, true);
                } catch (\Throwable) {
                    $decoded = '';
                }
                if ($decoded !== '') {
                    $appKeyCandidates[] = $decoded;
                }
                foreach ($appKeyCandidates as $candidate) {
                    if (hash_equals(trim($password), $candidate)) {
                        $problems[] = 'la password dell\'archivio coincide con APP_KEY: va custodita fuori dal bucket e distinta da ogni segreto dell\'applicazione';
                        break;
                    }
                }
            }
        }
        // D204: encryption in forma esatta, non ripulita:
        // « AES256 » si leggeva aes256 qui e il runtime lo usa
        // esatto, come le voci di lista con spazi di D200.
        $encryption = config('backup.backup.encryption');
        if (! \in_array($encryption, ['default', 'aes256'], true)) {
            $problems[] = 'l\'archivio non e\' cifrato in AES-256 (backup.encryption deve essere default o aes256, non none/aes128/valori ignoti)';
        } elseif (! \defined('ZipArchive::EM_AES_256')) {
            // Senza EM_AES_256 libzip non cifra: spatie scrive l'archivio in chiaro
            // anche con password e encryption=default, senza dirlo.
            $problems[] = 'AES-256 non e\' disponibile in questa libzip (ZipArchive::EM_AES_256 assente): l\'archivio uscirebbe in chiaro';
        }
        if (config('backup.backup.verify_backup') !== true) {
            $problems[] = 'l\'archivio non viene verificato dopo la scrittura (verify_backup spento)';
        }
        if (config('backup.backup.destination.continue_on_failure') !== false) {
            $problems[] = 'continue_on_failure deve essere false: un backup parziale non viene tollerato';
        }

        return $problems;
    }

    /**
     * Conservazione REQ-32: giornalieri per 730 giorni e mensili per 24 mesi,
     * nessun tetto di spazio che cancelli prima (null, mai 0 o un tetto).
     *
     * @return list<string>
     */
    private function retentionProblems(): array
    {
        $problems = [];
        if (! \is_string(config('backup.cleanup.strategy')) || ltrim(config('backup.cleanup.strategy'), '\\') !== self::DEFAULT_STRATEGY) {
            $problems[] = 'strategia di pulizia del backup ignota (backup.cleanup.strategy): la conservazione di 24 mesi non e\' garantita';
        }
        $strategy = config('backup.cleanup.default_strategy');
        $strategy = \is_array($strategy) ? $strategy : [];
        $periods = [];
        foreach (['keep_all_backups_for_days', 'keep_daily_backups_for_days', 'keep_weekly_backups_for_weeks', 'keep_monthly_backups_for_months', 'keep_yearly_backups_for_years'] as $key) {
            $value = $strategy[$key] ?? null;
            if (! \is_int($value) || $value < 0) {
                $problems[] = "periodo di conservazione non valido ({$key} deve essere un intero >= 0)";
                $value = null;
            }
            $periods[$key] = $value;
        }
        // I periodi DefaultStrategy sono consecutivi: la copertura giornaliera e'
        // keep_all + keep_daily, non il solo keep_daily.
        $all = $periods['keep_all_backups_for_days'];
        $daily = $periods['keep_daily_backups_for_days'];
        if ($all !== null && $daily !== null && $all + $daily < 730) {
            $problems[] = 'conservazione giornaliera di '.($all + $daily).' giorni, sotto i 730 giorni (keep_all_backups_for_days + keep_daily_backups_for_days): REQ-32 chiede 24 mesi';
        }
        $monthly = $periods['keep_monthly_backups_for_months'];
        if ($monthly !== null && $monthly < 24) {
            $problems[] = 'conservazione mensile sotto 24 mesi (keep_monthly_backups_for_months)';
        }
        // D41 (#73): i pavimenti decisi (continuity D10) valgono sulla
        // retention REALE, non solo sulla copia dichiarata: keep_all 0,
        // settimanali 1 o annuali 0 passavano purche' giornalieri e
        // mensili bastassero sulla carta.
        if ($all !== null && $all < 7) {
            $problems[] = 'conservazione keep_all_backups_for_days sotto i 7 giorni decisi: la pulizia puo cancellare i backup recenti';
        }
        $weekly = $periods['keep_weekly_backups_for_weeks'];
        if ($weekly !== null && $weekly < 104) {
            $problems[] = 'conservazione keep_weekly_backups_for_weeks sotto le 104 settimane decise (REQ-32, 24 mesi)';
        }
        $yearly = $periods['keep_yearly_backups_for_years'];
        if ($yearly !== null && $yearly < 2) {
            $problems[] = 'conservazione keep_yearly_backups_for_years sotto i 2 anni decisi (REQ-32, 24 mesi)';
        }
        if (! \array_key_exists('delete_oldest_backups_when_using_more_megabytes_than', $strategy)
            || $strategy['delete_oldest_backups_when_using_more_megabytes_than'] !== null) {
            $cap = $strategy['delete_oldest_backups_when_using_more_megabytes_than'] ?? null;
            $shown = \is_numeric($cap) ? $cap.' MB' : 'valore non numerico';
            $problems[] = "tetto di spazio sulla conservazione ({$shown}): delete_oldest_backups_when_using_more_megabytes_than deve essere null, mai 0 o un tetto che cancella prima dei 24 mesi";
        }

        return $problems;
    }

    /**
     * Monitor REQ-31: deve guardare questo backup, su questi dischi, con eta'
     * massima di un giorno (RPO 24 ore).
     *
     * @return list<string>
     */
    private function monitorProblems(): array
    {
        $monitors = config('backup.monitor_backups');
        if (! \is_array($monitors) || $monitors === []) {
            return ['monitor del backup assente (backup.monitor_backups vuota): un backup che smette di girare non avvisa nessuno'];
        }
        // D242: monitor_backups e' una lista: con chiavi
        // associative o sparse le chiavi sono dichiarazione morta
        // accanto alla voce buona (D208).
        if (! array_is_list($monitors)) {
            return ['il monitor del backup ha una voce malformata (backup.monitor_backups): nome, dischi e health check di ogni monitor dichiarato vanno verificati'];
        }

        $name = config('backup.backup.name');
        $destinationDisks = $this->strings(config('backup.backup.destination.disks'));
        $problems = [];
        $found = false;
        $seenMonitors = [];
        foreach ($monitors as $monitor) {
            // D244: monitor identico due volte nella lista: la
            // stessa voce non e' un secondo monitor, come il
            // disco duplicato di D200.
            if (\is_array($monitor)) {
                $canonicalMonitor = $monitor;
                ksort($canonicalMonitor);
                if (\is_array($canonicalMonitor['health_checks'] ?? null)) {
                    ksort($canonicalMonitor['health_checks']);
                }
                // D249: serialize, non json: un health check INF/NAN
                // faceva esplodere il controllo invece di nominare
                // il monitor malformato.
                $fingerprint = serialize($canonicalMonitor);
                if (\in_array($fingerprint, $seenMonitors, true)) {
                    $problems[] = 'il monitor del backup ha una voce malformata (backup.monitor_backups): nome, dischi e health check di ogni monitor dichiarato vanno verificati';
                }
                $seenMonitors[] = $fingerprint;
            }
            // D212: la mappa intera si verifica, come le notifiche
            // extra D208: un monitor di un altro backup malformato
            // accanto a quello buono (nome non valido, dischi non
            // lista, health check assenti o malformati, voce extra
            // che non e' una classe con valore positivo) non lo
            // guardava nessuno.
            if (\is_array($monitor)) {
                $monitorName = $monitor['name'] ?? null;
                $checks = $monitor['health_checks'] ?? null;
                $checksArray = \is_array($checks) ? $checks : [];
                $malformedChecks = ! \is_array($checks)
                    || ! \array_key_exists(self::MAXIMUM_AGE_CHECK, $checksArray)
                    || ! \array_key_exists(self::MAXIMUM_STORAGE_CHECK, $checksArray);
                if (\is_array($checks)) {
                    $seenChecks = [];
                    foreach ($checks as $checkClass => $checkValue) {
                        // D224: stessa classe con e senza backslash
                        // iniziale (o altro caso) e' una seconda
                        // dichiarazione della stessa classe.
                        if (\is_string($checkClass)) {
                            $canonicalCheck = mb_strtolower(ltrim($checkClass, '\\'));
                            if (\in_array($canonicalCheck, $seenChecks, true)) {
                                $malformedChecks = true;
                            }
                            $seenChecks[] = $canonicalCheck;
                        }
                        if (! \is_string($checkClass)
                            || preg_match('/\A\\\\?[A-Z][A-Za-z0-9_]*(\\\\[A-Z][A-Za-z0-9_]*)+\z/', $checkClass) !== 1
                            // D216: health check in forma di classe
                            // ma inesistente non guarda niente.
                            // D221: esistente ma non un HealthCheck,
                            // idem.
                            || ! $this->declaredClassIs($checkClass, 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\HealthCheck', [self::MAXIMUM_AGE_CHECK, self::MAXIMUM_STORAGE_CHECK])
                            || (! \is_int($checkValue) && ! \is_float($checkValue))
                            || ! is_finite((float) $checkValue) || $checkValue <= 0) {
                            $malformedChecks = true;
                            break;
                        }
                    }
                }
                if (! \is_string($monitorName) || trim($monitorName) === ''
                    || trim($monitorName) !== $monitorName
                    || str_contains($monitorName, '/') || str_contains($monitorName, '\\')
                    || $this->malformedStringList($monitor['disks'] ?? null)
                    // D216: monitor senza dischi non guarda
                    // nessun disco, anche di un altro backup.
                    || ($monitor['disks'] ?? null) === []
                    // D221: monitor su un disco che filesystems
                    // non dichiara guarda un disco che non esiste,
                    // anche se e' il monitor di un altro backup.
                    || array_diff($this->strings($monitor['disks'] ?? null), array_keys(\is_array(config('filesystems.disks')) ? config('filesystems.disks') : [])) !== []
                    || $malformedChecks) {
                    $problems[] = 'il monitor del backup ha una voce malformata (backup.monitor_backups): nome, dischi e health check di ogni monitor dichiarato vanno verificati';
                }
            }
            if (! \is_array($monitor) || ($monitor['name'] ?? null) !== $name) {
                continue;
            }
            // Tutti i monitor di questo backup, non il primo: un secondo con eta'
            // larga non si nasconde dietro il primo corretto.
            $found = true;
            $rawMonitorDisks = $monitor['disks'] ?? null;
            $monitorDisks = $this->strings($rawMonitorDisks);
            // D200: dischi monitor con spazi ai bordi, doppioni o
            // dischi in piu' rispetto alla destinazione venivano
            // letti ripuliti o ignorati: il monitor dichiarato non
            // e' quello che gira.
            if ($this->malformedStringList($rawMonitorDisks)
                || array_diff($destinationDisks, $monitorDisks) !== []
                || array_diff($monitorDisks, $destinationDisks) !== []) {
                $problems[] = 'il monitor del backup guarda dischi diversi dalla destinazione (backup.monitor_backups)';
            }
            $checks = \is_array($monitor['health_checks'] ?? null) ? $monitor['health_checks'] : [];
            $maxAge = $checks[self::MAXIMUM_AGE_CHECK] ?? null;
            if ((! \is_int($maxAge) && ! \is_float($maxAge)) || ! is_finite((float) $maxAge) || $maxAge <= 0) {
                $problems[] = 'eta\' massima del backup non dichiarata (MaximumAgeInDays deve essere <= 1, RPO 24 ore)';
            } elseif ($maxAge > 1) {
                $shown = rtrim(rtrim(number_format((float) $maxAge, 2, '.', ''), '0'), '.');
                $problems[] = "eta' massima del backup di {$shown} giorni, oltre l'RPO di 24 ore (MaximumAgeInDays deve essere <= 1)";
            }
            // D41 (#73): senza osservare lo spazio il disco si riempie in
            // silenzio finche' il backup fallisce; il tetto che cancella
            // resta vietato (retention), questo e' solo l'allarme.
            $maxStorage = $checks[self::MAXIMUM_STORAGE_CHECK] ?? null;
            if ((! \is_int($maxStorage) && ! \is_float($maxStorage)) || ! is_finite((float) $maxStorage) || $maxStorage <= 0) {
                $problems[] = 'spazio backup non osservato dal monitor (MaximumStorageInMegabytes deve essere positivo): il disco si riempie in silenzio';
            }
        }
        if (! $found) {
            return ['il monitor del backup non guarda questo backup (backup.monitor_backups con altro nome)'];
        }

        return $problems;
    }

    /**
     * Allarmi: destinatario reale e canale mail sulle notifiche di fallimento.
     *
     * @return list<string>
     */
    private function alertProblems(): array
    {
        // La regola su «questo indirizzo recapita?» ha un proprietario solo:
        // `GetContinuityAlertingProblemsAction::problemiIndirizzi()`. Qui c'era una regex propria
        // (`/(^|\.)example\.(com|org|net)$/`) che giudicava **lo stesso valore** di
        // `backup.notifications.mail.to` con un criterio diverso: su `ops@ente.invalid`,
        // `root@localhost` e `ops@sub.example.com` i due check davano verdetti **opposti**, e la
        // fixture «configurazione sana» dei test usava un indirizzo che non recapita per dire che
        // andava tutto bene. Due regole sullo stesso dato sono una regola sbagliata (#73).
        $problems = app(GetContinuityAlertingProblemsAction::class)->problemiIndirizzi(
            config('backup.notifications.mail.to'),
            'BACKUP_ALERT_EMAIL',
            'gli allarmi di backup fallito (REQ-31, REQ-32)',
        );

        // D253: mail.driver legacy presente, MailManager::getConfig
        // usa l'intera config mail e mail.default/mailers dichiarati
        // non contano: il controllo verificava una dichiarazione che
        // il runtime non legge.
        $legacyDriver = config('mail.driver');
        if ($legacyDriver !== null && $legacyDriver !== '') {
            $problems[] = 'il mailer di produzione non consegna (mail.driver legacy presente, mail.default e mail.mailers ignorati dal runtime): gli allarmi di backup restano sul server';
        }
        $mailer = config('mail.default');
        if (! \is_string($mailer) || trim($mailer) === '') {
            $problems[] = 'il mailer di produzione non consegna (mail.default vuoto): gli allarmi di backup restano sul server';
        } elseif (trim($mailer) !== $mailer) {
            // D256: MailManager cerca il nome grezzo con gli spazi e
            // il mailer non esiste a runtime: fare trim qui taceva
            // su allarmi che muoiono al primo invio.
            $problems[] = 'il mailer di produzione non consegna (mail.default con spazi ai bordi, il runtime cerca il nome grezzo): gli allarmi di backup restano sul server';
        } else {
            $problems = [...$problems, ...$this->mailerProblems($mailer, [])];
        }
        $problems = [...$problems, ...app(GetContinuityAlertingProblemsAction::class)->problemiIndirizzi(
            config('backup.notifications.mail.from.address'),
            'MAIL_FROM_ADDRESS',
            'il mittente degli allarmi di backup',
        )];

        $notifiable = config('backup.notifications.notifiable');
        // La classe di default si accetta come stringa anche con vendor
        // disallineato dal lock: la sua assenza da vendor e' un problema di
        // installazione, non di configurazione degli allarmi.
        if (! \is_string($notifiable) || trim($notifiable) === ''
            || (ltrim(trim($notifiable), '\\') !== 'Spatie\\Backup\\Notifications\\Notifiable'
                // D221: esistente ma senza rotta di notifica
                // (ne' sottoclasse del notifiable spatie ne' trait
                // Notifiable): gli allarmi non hanno chi li riceve.
                && ! $this->notifiableIsValid(ltrim(trim($notifiable), '\\')))) {
            $problems[] = 'notifiche di fallimento del backup senza notifiable valido (backup.notifications.notifiable): gli allarmi non hanno chi li riceve';
        }

        $notifications = config('backup.notifications.notifications');
        $notifications = \is_array($notifications) ? $notifications : [];
        // D208: anche una notifica extra con canali malformati
        // accanto alle tre richieste buone e' una dichiarazione
        // mai letta per intero, non solo le tre di fallimento.
        $usedChannels = [];
        $seenNotifications = [];
        foreach ($notifications as $notification => $channels) {
            // D224: stessa notifica con e senza backslash iniziale
            // (o altro caso) dichiarata due volte.
            if (\is_string($notification)) {
                $canonicalNotification = mb_strtolower(ltrim($notification, '\\'));
                if (\in_array($canonicalNotification, $seenNotifications, true)) {
                    $problems[] = 'canali di notifica del backup non validi (backup.notifications): ogni canale deve essere una stringa non vuota, senza spazi ai bordi o doppioni, e la notifica deve esistere con almeno un canale';
                    break;
                }
                $seenNotifications[] = $canonicalNotification;
            }
            // D216: notifica senza canali o con classe inesistente
            // e' dichiarata e non parte mai, come il canale senza
            // endpoint di D212. D221: esistente ma non una
            // Notification, idem.
            if (! \is_string($notification) || trim($notification) === ''
                || trim($notification) !== $notification
                || preg_match('/\A\\\\?[A-Z][A-Za-z0-9_]*(\\\\[A-Z][A-Za-z0-9_]*)+\z/', $notification) !== 1
                || ! $this->declaredClassIs($notification, 'Illuminate\\Notifications\\Notification', [
                    'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification',
                    'Spatie\\Backup\\Notifications\\Notifications\\BackupWasSuccessfulNotification',
                    'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification',
                    'Spatie\\Backup\\Notifications\\Notifications\\CleanupWasSuccessfulNotification',
                    'Spatie\\Backup\\Notifications\\Notifications\\HealthyBackupWasFoundNotification',
                    'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification',
                ])
                || $this->malformedStringList($channels)
                || $channels === []) {
                $problems[] = 'canali di notifica del backup non validi (backup.notifications): ogni canale deve essere una stringa non vuota, senza spazi ai bordi o doppioni, e la notifica deve esistere con almeno un canale';
                break;
            }
            $usedChannels = [...$usedChannels, ...$this->strings($channels)];
            // D212: canale fuori dal vocabolario del notifiable o
            // slack/discord/webhook senza endpoint https vero:
            // l'allarme dichiarato non parte mai.
            foreach ($this->strings($channels) as $channel) {
                $endpoint = match ($channel) {
                    'mail' => null,
                    'slack' => config('backup.notifications.slack.webhook_url'),
                    'discord' => config('backup.notifications.discord.webhook_url'),
                    'webhook' => config('backup.notifications.webhook.url'),
                    default => false,
                };
                if ($endpoint === false
                    || ($channel !== 'mail'
                        && (! \is_string($endpoint) || trim($endpoint) === ''
                            || ! str_starts_with(trim($endpoint), 'https://')
                            || $this->isPlaceholder(trim($endpoint))
                            || preg_match('/(^|\.)example\.(com|org|net)(\/|$)/', trim($endpoint)) === 1))) {
                    $problems[] = 'canali di notifica del backup non validi (backup.notifications): canale fuori vocabolario o slack/discord/webhook senza endpoint https, l\'allarme dichiarato non parte';
                    break 2;
                }
            }
        }
        // D216: endpoint slack/discord/webhook dichiarato ma
        // nessun canale lo usa: allarme dichiarato morto, il
        // rovescio del canale senza endpoint di D212.
        foreach ([
            'slack' => config('backup.notifications.slack.webhook_url'),
            'discord' => config('backup.notifications.discord.webhook_url'),
            'webhook' => config('backup.notifications.webhook.url'),
        ] as $channel => $endpoint) {
            if (\is_string($endpoint) && trim($endpoint) !== ''
                && ! \in_array($channel, $usedChannels, true)) {
                $problems[] = 'canali di notifica del backup non validi (backup.notifications): endpoint '.$channel.' dichiarato ma nessun canale lo usa, l\'allarme dichiarato non parte';
                break;
            }
        }
        // D244: identita' slack/discord dichiarata senza canale
        // che la usi (username, icon, channel, avatar), come
        // l'endpoint morto di D216, e nome mittente mail
        // segnaposto o malformato accanto all'indirizzo verificato.
        $deadIdentity = false;
        foreach ([
            'slack' => ['username', 'icon', 'channel'],
            'discord' => ['username', 'avatar_url'],
        ] as $channel => $fields) {
            if (\in_array($channel, $usedChannels, true)) {
                continue;
            }
            foreach ($fields as $field) {
                $value = config("backup.notifications.{$channel}.{$field}");
                if ($value !== null && $value !== '') {
                    $deadIdentity = true;
                }
            }
        }
        // D249: identita' usata dal canale ma malformata o
        // segnaposto (username non stringa o TODO, avatar non
        // https o di esempio): D244 nominava quella morta, non
        // quella che l'allarme dichiara di usare.
        $usedIdentityMalformed = false;
        foreach ([
            'slack' => ['username', 'icon', 'channel'],
            'discord' => ['username', 'avatar_url'],
        ] as $channel => $fields) {
            if (! \in_array($channel, $usedChannels, true)) {
                continue;
            }
            foreach ($fields as $field) {
                $value = config("backup.notifications.{$channel}.{$field}");
                if ($value === null || $value === '') {
                    continue;
                }
                if (! \is_string($value) || trim($value) !== $value
                    || $this->isPlaceholder($value)
                    || ($field === 'avatar_url'
                        && (! str_starts_with($value, 'https://')
                            || preg_match('/(^|\.)example\.(com|org|net)(\/|$)/', $value) === 1))) {
                    $usedIdentityMalformed = true;
                }
            }
        }
        $fromName = config('backup.notifications.mail.from.name');
        if ($deadIdentity || $usedIdentityMalformed
            || (config('backup.notifications.mail.from') !== null
                && (! \is_string($fromName) || trim($fromName) === '' || $this->isPlaceholder($fromName)))) {
            $problems[] = 'canali di notifica del backup non validi (backup.notifications): identita slack/discord dichiarata senza canale che la usi o nome mittente mail non valido, l\'allarme dichiarato non parte come dichiarato';
        }
        foreach (self::FAILURE_NOTIFICATIONS as $notification) {
            $rawChannels = $notifications[$notification] ?? null;
            $channels = $this->strings($rawChannels);
            // D200: « mail » con spazi, doppioni o voci non
            // stringa venivano letti ripuliti qui: il canale
            // dichiarato non e' quello che Laravel risolve.
            if ($this->malformedStringList($rawChannels)) {
                $problems[] = 'canali di notifica del backup non validi (backup.notifications): ogni canale deve essere una stringa non vuota, senza spazi ai bordi o doppioni';
                break;
            }
            if (! \in_array('mail', $channels, true)) {
                $problems[] = 'notifiche di fallimento del backup senza canale mail (backup.notifications)';
                break;
            }
        }

        return $problems;
    }

    /**
     * L'endpoint non deve contraddire la regione UE dichiarata: un host che dichiara
     * una regione extra-UE, un dominio riservato o credenziali nell'URL e' un errore,
     * anche con `region=eu-central-1`. Mai l'URL intero nel messaggio (puo' avere segreti).
     *
     * @return list<string>
     */
    private function endpointProblems(string $disk, string $endpoint): array
    {
        try {
            $parts = parse_url($endpoint);
        } catch (\Throwable) {
            $parts = [];
        }
        $host = \is_array($parts) && \is_string($parts['host'] ?? null) ? mb_strtolower($parts['host']) : '';
        if (! \is_array($parts) || ($parts['scheme'] ?? null) !== 'https' || $host === '') {
            return ["l'endpoint del disco «{$disk}» non e' un URL https valido: credenziali e backup in chiaro"];
        }
        if (isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])) {
            return ["l'endpoint del disco «{$disk}» contiene credenziali o query nell'URL: vanno in BACKUP_S3_KEY/BACKUP_S3_SECRET, non nell'endpoint"];
        }
        // D118: endpoint di website hosting dichiara un bucket
        // servito dal web, anche con visibility private dichiarata.
        if (preg_match('/(^|[.-])s3-website([.-]|$)/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» e' un endpoint website S3: dichiara un bucket servito dal web, non un archivio privato"];
        }
        if ($this->isPlaceholder($host) || preg_match('/(^|\.)example\.(com|org|net)$/', $host) === 1
            || preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home|corp|intranet)$/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» e' un host di esempio o placeholder, non un bucket reale in UE"];
        }
        // Quindicesimo giro cluster EB #73: anche le partizioni
        // iso/isob/isof (us-iso-east-1 e sorelle) dichiarano fuori UE.
        // Cluster DI #73: cn-north-1 (e us-gov/eu-isoe) mancavano dalla
        // lista delle regioni fuori UE dichiarate nell'host.
        if (preg_match('/(^|[.-])((us|ap|sa|ca|me|af|il|mx|cn)-(central|east|west|north|south|southeast|northeast|northwest)-\d|eu-(west-2|central-2)|us-gov-(east|west)-\d|(us|ap|eu)-iso[bfe]?-(central|east|west|north|south)-\d)/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» dichiara una regione fuori UE, in contraddizione con BACKUP_S3_REGION: il backup deve stare in UE"];
        }
        // Endpoint locale/privato/IP: con region=eu-central-1 dichiarata sembra UE
        // fuori dal server, ma e' questo server o la LAN. Un IP letterale non prova
        // ne' UE ne' fuori dal server. s3.amazonaws.com e' l'endpoint globale legacy
        // (us-east-1), non UE.
        $bareHost = rtrim(trim($host, '[]'), '.');
        // IP travestito: ottale (0177.0.0.1), decimale (2130706433) o
        // esadecimale (0x7f000001) risolvono loopback senza essere un IP letterale.
        $numericHost = preg_match('/^(0x[0-9a-f]+|\d+)$/', $bareHost) === 1
            || preg_match('/^0\d+(\.\d+){1,3}$/', $bareHost) === 1;
        if ($this->normalizeHost($bareHost) === 'localhost' || str_ends_with($bareHost, '.localhost')
            || $bareHost === 's3.amazonaws.com' || $bareHost === 's3-external-1.amazonaws.com'
            || $numericHost
            || filter_var($bareHost, FILTER_VALIDATE_IP) !== false) {
            return ["l'endpoint del disco «{$disk}» e' locale, un IP o l'endpoint globale AWS: non prova un bucket in UE fuori dal server"];
        }

        return [];
    }

    /**
     * Il mailer deve esistere e consegnare davvero: nome ignoto, transport log/array
     * travestito, host smtp di esempio o failover che ripiega su log lasciano gli
     * allarmi sul server pur sembrando configurati.
     *
     * @param  list<string>  $seen
     * @return list<string>
     */
    private function mailerProblems(string $mailer, array $seen): array
    {
        if (\in_array($mailer, $seen, true)) {
            return ['il mailer di produzione si richiama in tondo (mail.mailers): gli allarmi di backup non partono'];
        }
        $config = config("mail.mailers.{$mailer}");
        if (! \is_array($config)) {
            return ["il mailer di produzione «{$mailer}» non e' definito (mail.mailers): gli allarmi di backup non partono"];
        }
        $transportGrezzo = $config['transport'] ?? null;
        $transport = \is_string($transportGrezzo) ? mb_strtolower(trim($transportGrezzo)) : '';
        // D302: mailjet e' un custom creator registrato con
        // chiave esatta 'mailjet' (Mail::extend) e MailManager
        // non ha createMailjetTransport: maiuscole o spazi ai
        // bordi, che qui sopra si abbassano/tagliano, al runtime
        // lanciano Unsupported mail transport al primo allarme.
        // Gli altri transport sono metodi, insensibili al caso.
        if ($transport === 'mailjet' && $transportGrezzo !== 'mailjet') {
            return ['il mailer di produzione non consegna (transport mailjet con maiuscole o spazi non e il creator esatto registrato): gli allarmi di backup restano sul server'];
        }
        if (\in_array($transport, ['', 'log', 'array', 'null'], true)) {
            return ['il mailer di produzione non consegna (transport log/array/null): gli allarmi di backup restano sul server'];
        }
        // D294: indirizzi globali del mailer di testa:
        // MailManager::resolve applica to/from/reply_to/
        // return_path del mailer, o il ripiego mail.* se la
        // chiave manca, con alwaysTo/alwaysFrom sopra
        // destinatario e mittente dichiarati delle notifiche
        // backup. Diverso dal dichiarato, l'allarme va altrove
        // pur con transport e host verificati. Nei figli
        // failover il runtime non li applica: solo la testa.
        if ($seen === []) {
            $dichiaratiTo = [];
            $toGrezzo = config('backup.notifications.mail.to');
            foreach (\is_array($toGrezzo) ? $toGrezzo : [$toGrezzo] as $voceTo) {
                if (\is_string($voceTo) && str_contains($voceTo, '@')) {
                    $dichiaratiTo[] = mb_strtolower(trim($voceTo));
                }
            }
            $dichiaratoFrom = config('backup.notifications.mail.from.address');
            $dichiaratoFrom = \is_string($dichiaratoFrom)
                ? mb_strtolower(trim($dichiaratoFrom)) : '';
            foreach (['to', 'from', 'reply_to', 'return_path'] as $tipoGlobale) {
                $globale = \array_key_exists($tipoGlobale, $config)
                    ? $config[$tipoGlobale] : config('mail.'.$tipoGlobale);
                if (! \is_array($globale) || ! isset($globale['address'])) {
                    continue;
                }
                $indirizzo = \is_string($globale['address'])
                    ? mb_strtolower(trim($globale['address'])) : '';
                $ammessi = match ($tipoGlobale) {
                    'to' => $dichiaratiTo,
                    'from' => [$dichiaratoFrom],
                    default => [...$dichiaratiTo, $dichiaratoFrom],
                };
                // Uguale al dichiarato resta sano qui: se il
                // dichiarato e' segnaposto lo segnala gia' il
                // controllo su backup.notifications.mail.
                if ($indirizzo === ''
                    || ! \in_array($indirizzo, $ammessi, true)) {
                    return ['il mailer di produzione non consegna (indirizzo globale del mailer scavalca destinatario o mittente dichiarato degli allarmi): gli allarmi di backup restano sul server'];
                }
            }
            // D298: NotifyServiceProvider applica al boot
            // Mail::alwaysTo(mail.fallback_to) del tenant sopra
            // il destinatario dichiarato degli allarmi, come
            // gli indirizzi globali qui sopra: diverso dal
            // dichiarato (o vuoto) l'allarme va altrove o muore.
            $fallbackTo = config('mail.fallback_to');
            if (\is_string($fallbackTo)
                && ! \in_array(mb_strtolower(trim($fallbackTo)), $dichiaratiTo, true)) {
                return ['il mailer di produzione non consegna (mail.fallback_to alwaysTo scavalca il destinatario dichiarato degli allarmi): gli allarmi di backup restano sul server'];
            }
        }
        if (\in_array($transport, ['failover', 'roundrobin'], true)) {
            // D285: getConfig fonde l'url DSN sopra la config e
            // il transport effettivo diventa quello dell'url
            // (log, smtp locale): i figli dichiarati guardati
            // qui sotto non sono la consegna effettiva.
            if (\array_key_exists('url', $config) && $config['url'] !== null) {
                return ['il mailer di produzione non consegna (url DSN su failover/roundrobin scavalca i mailer dichiarati): gli allarmi di backup restano sul server'];
            }
            // D244: lista mailer associativa/sparsa, duplicata o
            // con voce morta filtrata da strings(): dichiarazione
            // mai letta per intero, come le liste di D242.
            if (! \is_array($config['mailers'] ?? null)
                || $this->malformedStringList($config['mailers'])) {
                return ['il mailer di produzione non consegna (failover/roundrobin con lista mailer non valida): gli allarmi di backup restano sul server'];
            }
            // D280: retry_after non numerico o non positivo: il
            // costruttore Symfony vuole int e lancia TypeError
            // (o riprova subito un transport morto) al primo invio.
            if (\array_key_exists('retry_after', $config) && $config['retry_after'] !== null
                && (! (\is_int($config['retry_after'])
                    || (\is_string($config['retry_after'])
                        && preg_match('/\\A\\d+\\z/', $config['retry_after']) === 1))
                    || (int) $config['retry_after'] < 1)) {
                return ['il mailer di produzione non consegna (failover/roundrobin con retry_after non valido): gli allarmi di backup restano sul server'];
            }
            $nested = $this->strings($config['mailers']);
            if ($nested === []) {
                return ['il mailer di produzione non consegna (failover/roundrobin senza mailer): gli allarmi di backup restano sul server'];
            }
            $problems = [];
            foreach ($nested as $child) {
                $problems = [...$problems, ...$this->mailerProblems($child, [...$seen, $mailer])];
            }

            return $problems;
        }
        // D277: mandrill non ha un creator in Laravel (ne' un
        // Mail::extend in questo repo): permetterlo lasciava
        // lanciare il primo allarme, e' un transport ignoto.
        // D294: cloudflare ha un creator nel vendor Laravel
        // (createCloudflareTransport): dichiararlo ignoto
        // rifiutava una consegna vera, ora e' guardato sotto
        // come gli altri transport API.
        // D298: mailjet e' registrato nel repo da
        // NotifyServiceProvider con Mail::extend (bridge
        // symfony/mailjet-mailer): dichiararlo ignoto rifiutava
        // una consegna vera, ora e' guardato sotto.
        if (! \in_array($transport, ['smtp', 'ses', 'ses-v2', 'postmark', 'resend', 'sendmail', 'mailgun', 'cloudflare', 'mailjet'], true)) {
            return ["il mailer di produzione usa un transport ignoto «{$transport}» (mail.mailers): gli allarmi di backup non partono"];
        }
        if ($transport === 'smtp') {
            $host = $config['host'] ?? null;
            // D259: host con spazi ai bordi o interni, scheme, porta
            // o underscore passava (trim e placeholder non lo
            // vedevano) ma il runtime lo usa grezzo nel Dsn e la
            // connessione muore al primo allarme. D262: anche host
            // locale, IP letterale, forma numerica inet_aton
            // (127.1, 2130706433, 0x7f000001) o etichetta singola:
            // il ramo url DSN li rifiutava gia', questo no, e gli
            // allarmi restavano sul server o in rete interna.
            if (! $this->present($host) || $this->isPlaceholder($host)
                || ! $this->isExactHostname($host)
                || $this->isLocalOrNumericHost(\is_string($host) ? $host : '')
                || preg_match('/(^|\.)example\.(com|org|net)$/', mb_strtolower(rtrim(trim(\is_string($host) ? $host : ''), '.'))) === 1
                || preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home)$/', mb_strtolower(rtrim(trim(\is_string($host) ? $host : ''), '.'))) === 1) {
                return ['il mailer di produzione non consegna (host smtp vuoto, placeholder o di esempio): gli allarmi di backup restano sul server'];
            }
        }

        // D277: la config che il runtime legge davvero, ripieghi
        // compresi: services.ses si fonde sotto il mailer SES,
        // senza secret il mailer Mailgun viene sostituito da
        // services.mailgun intero, token Postmark/Resend e path
        // Sendmail ripiegano su services/mail.sendmail. Guardare
        // solo il mailer lasciava passare il ripiego cattivo.
        if ($transport === 'ses' || $transport === 'ses-v2') {
            $servizi = config('services.ses');
            $credentialsDichiarate = array_key_exists('credentials', $config);
            $config = array_merge(\is_array($servizi) ? $servizi : [], $config);
            if (! $credentialsDichiarate && ! empty($config['key']) && ! empty($config['secret'])) {
                // Il runtime sovrascrive da key/secret le credentials
                // ereditate da services.ses; quelle dichiarate nel
                // mailer restano guardate come in D273.
                unset($config['credentials']);
            }
        } elseif ($transport === 'mailgun' && ! isset($config['secret'])) {
            $servizi = config('services.mailgun');
            // D280: getHttpClient legge il client dal mailer
            // prima del ripiego services: il client effettivo e'
            // quello del mailer, non quello di services.mailgun.
            $clientMailer = $config['client'] ?? null;
            $config = \is_array($servizi) ? $servizi : [];
            if ($clientMailer !== null) {
                $config['client'] = $clientMailer;
            } else {
                unset($config['client']);
            }
        } elseif ($transport === 'postmark' && ! isset($config['token']) && ! isset($config['key'])) {
            $config['token'] = config('services.postmark.token') ?? config('services.postmark.key');
        } elseif ($transport === 'resend' && ! isset($config['key'])) {
            $config['key'] = config('services.resend.key');
        } elseif ($transport === 'sendmail' && ! isset($config['path'])) {
            $config['path'] = config('mail.sendmail') ?? '/usr/sbin/sendmail -bs';
        } elseif ($transport === 'cloudflare') {
            // D294: account_id e token/key ripiegano su
            // services.cloudflare come li legge il runtime
            // (token del mailer, poi key, poi services).
            if (! isset($config['account_id'])) {
                $config['account_id'] = config('services.cloudflare.account_id');
            }
            if (! isset($config['token']) && ! isset($config['key'])) {
                $config['token'] = config('services.cloudflare.token')
                    ?? config('services.cloudflare.key');
            }
        } elseif ($transport === 'mailjet') {
            // D298: il provider legge key/secret/scheme/sandbox
            // dal mailer o, se nulli/assenti, da services.mailjet
            // (pick con ??): guardare solo il mailer lasciava
            // passare il ripiego cattivo o rifiutava quello vero.
            foreach (['key', 'secret', 'scheme', 'sandbox'] as $chiaveMailjet) {
                if (! isset($config[$chiaveMailjet])) {
                    $config[$chiaveMailjet] = config('services.mailjet.'.$chiaveMailjet);
                }
            }
        }

        // D249: valori presenti che il transport non puo' usare
        // (porta non numerica o fuori scala, cifratura ignota,
        // timeout non positivo, credenziali segnaposto, dominio
        // di esempio, sendmail su /dev/null): il mailer sembrava
        // configurato e l'allarme moriva al primo invio. Assenti
        // o nulli restano sani: li dichiara l'ambiente, non qui.
        $presentValue = static fn (string $key): bool => \array_key_exists($key, $config) && $config[$key] !== null;
        $badCredential = function (string $key) use ($config, $presentValue): bool {
            return $presentValue($key)
                && (! \is_string($config[$key]) || trim($config[$key]) === ''
                    || $this->isPlaceholder($config[$key]));
        };
        // D314: credenziale API (mailjet, resend, postmark,
        // mailgun, cloudflare, ses) con spazi, spazi Unicode,
        // zero-width, segni combinanti, variation selector,
        // filler Hangul, Braille blank o byte non UTF-8: i
        // provider la usano grezza in header/firma e non e' la
        // credenziale dichiarata. La password smtp resta fuori:
        // gli spazi li' sono legittimi.
        // D323: stessa cosa per latin-extended B/C/D/E,
        // cherokee minuscolo, mtavruli, glagolitico,
        // deseret/osage, enclosed CJK/ideografico, cifre
        // segmentate e forme verticali: usate grezze, non
        // sono la credenziale dichiarata.
        // D326: stessa cosa per simboli/emoji (frecce,
        // matematica, geometrici, dingbat, pittogrammi),
        // presentation form arabe, latin-extended
        // additional/F/G, cirillico extended-D, georgiano
        // supplementare, punteggiatura generale e valuta.
        // D328: stessa cosa per script ebraico/arabo/indic/
        // thai/tibetano/myanmar/etiopico/khmer/mongolo, CJK/
        // kana/hangul/yi/vai/bamum, punteggiatura
        // supplementare, musicali e scritture antiche/astrali.
        // D333: stessa cosa per jamo, balinese/sundanese/
        // batak/lepcha/ol chiki, radicali Kangxi, descrizioni
        // ideografiche, myanmar/meetei/etiopico extended,
        // simbolo latino-1, cuneiforme numerico, cipro-
        // minoico, egizio extended, tangut, glagolitico
        // supplementare, nyiakeng/wancho/nag mundari/
        // etiopico B/mende/adlam/siyaq/ottomano/matematica
        // araba e CJK extended G; accento latin extended-A
        // precomposto resta buono come quello latino-1.
        // D336: stessa cosa per etiopico supplementare/
        // extended, punteggiatura sundanese, vedico, som,
        // cifra girata, esagrammi, devanagari extended,
        // jamo hangul extended-B, fullwidth/halfwidth,
        // object replacement e legacy computing.
        // D340: stessa cosa per escape letterali ASCII
        // (nome Unicode, escape u, entity numerica o
        // nominata, percent-u): grezzi per i provider,
        // non sono la credenziale dichiarata.
        // D344: stessa cosa per escape x/o, u senza
        // graffe, U+XXXX e percent %XX.
        // D348: stessa cosa per escape U8cifre, ottale,
        // CSS, entity senza punto e virgola, u+XXXX
        // minuscolo, backslash-lettera e oNN.
        // D349: stessa cosa per backslash-punteggiatura,
        // entity legacy senza punto e virgola,
        // quoted-printable =XX, \0, \cX e UTF-7.
        // D353: stessa cosa per backslash-lettera
        // qualsiasi, backreference a una cifra, 0x/0o/0b,
        // %u+XXXX, punycode xn--, encoded-word MIME,
        // caret-notation, shell $'...' ed entity
        // NewLine/Tab senza punto e virgola.
        // D356: stessa cosa per forme template/
        // interpolazione e radix corti (backslash
        // minore/maggiore, shell $"..."/${...}/$(...),
        // backtick, #{...}, radix #x/#o/#b, printf
        // %s/%1$s/%(nome)s, %{...}, %NOME%, {{...}}/{0}/
        // @{...}/@(...), U+ corto, 0x/0o/0b a una cifra,
        // caret-punteggiatura).
        // D357: stessa cosa per forme template/env/
        // printf/quote/radix/secret-ref (Jinja {%/{#,
        // ERB/PHP <%/<?, [[...]]/<<...>>, env $NOME/
        // $env:/!NOME!/%~/%1, printf %x/%o/%c/%e/%g/%p/
        // %n/%u/%i/%a/%%, quote %w[ %q{ q{ qq{ qw(,
        // formato {:?}, lisp #'/#(/#", radix 16#FF#,
        // secret-ref vault:// op:// env://, {SSHA},
        // hash $apr1$/$2y$/$6$, PEM -----BEGIN, shell
        // $@/$$/$?/$#/$!/$-/$[/$*).
        // D361: stessa cosa per forme template/printf/
        // operatori (Blade {!!, Pug !{, FreeMarker <#/[#,
        // Smarty {$, Svelte {@/{/, Smarty {*, Razor
        // chiocciola-asterisco/@@, ##, posizionale $1,
        // printf %q/%T/%b/%-10s/%+d/%#x/%05d/%.2f/%10s/
        // %ld/%zu, MessageFormat {0,number}, formato
        // {nome:>10}/{nome!r}, shell $=/$~/$&/$;/$</$>,
        // operatori ::/->/=>/!=/&&/||/??/?., commenti
        // barra-asterisco/<!--/<![, @#/#[ /%<).
        // D365: stessa cosa per Freemarker <#/[#/[=,
        // Thymeleaf [()/ *{/ ~{, Smarty {* /{$,
        // Pug !{, CloudFormation !Sub/!Ref, Terraform
        // var./local./module., formato .NET {0:C}/
        // {0,10}/{nome:format}, placeholder Postgres
        // $1, CMake @NOME@, CSS var(--, sigilli Elixir
        // ~s{/~w[, ARM/Bicep parameters(, Ansible
        // lookup(, hash $7$/$y$/$gy$, schemi LDAP
        // {PBKDF2}/{ARGON2}/{BCRYPT}/{SCRYPT}, PEM
        // -----END, Velocity #set(, secret-ref senza
        // // env:/ssm:/secret:/vault:/kms:.
        // D369: stessa cosa per forme segnaposto/printf/
        // operatori (formato posizionale {0:?}/{0:x}/{0:>10}/
        // {0!r}/{0:C}, debug {nome=}, intervallo {1..10}/
        // {a..z}, strftime/printf %C/%S/%Y/%H/%M/%F/%R/%D/%U/
        // %W/%V/%B/%I/%Z/%P/%j/%w/%h/%z/%k/%l, %'d/%Id/%L1,
        // scanset %[a-z], segnaposto <nome>/[nome]/__NOME__,
        // banana [(nome)], gruppi regex (?P</(?:/(?=/(?!/(?#,
        // extglob/processo ?( / *( / +( / !( / <( / >(,
        // direttive @if(/@foreach(/#set(/#if(/#foreach(/[@,
        // @Microsoft.KeyVault(, ENC[, var(--/attr(data-,
        // th:text=/v-if=/@click=, operatori |> / <| / <*> /
        // <|> / =~ / !~ / <= / >= / ** / := / <- / .. / (( ).
        // D373: stessa cosa per forme go/strftime/razor/
        // json/powershell/css/helm/terraform/arm/bind (Go
        // %v, strftime %_d, lista [a,b], Razor @Model.Nome,
        // #nome#, !nome! minuscolo, query ?nome=, JSON
        // {"nome":/{"$oid":, PowerShell $script:/@'/@", CSS
        // env(--/attr(nome), Helm .Values., terraform
        // output./resource., ARM resourceId(/listKeys(,
        // arn:aws:, ansible lookup(", bind :nome, commenti
        // {- -}/(* *), sqlite ?1, mongo $oid).
        // D379: stessa cosa per segnaposto accoppiati
        // |nome|/;nome;/?nome?/*nome*/+nome+, secret-ref
        // google-secret-manager/bitwarden/1password/lastpass/
        // keeper/cyberark/conjur/openbao/hashicorp/chamber/
        // credstash/git-crypt/gopass/keyring/keychain/
        // sealed-secrets/external-secrets/secretsmanager/
        // parameterstore/kv, configMapKeyRef/envFrom/fieldRef,
        // puntati GitHub Actions inputs/github/matrix/needs/
        // steps/runner, funzioni hashFiles/format/toJson,
        // accessori env/getenv/os.environ/process.env/$_ENV,
        // indici quotati/slice nome["key"]/nome[-1]/nome[:].
        // D393: stessa cosa per puntati user/org/workspace/
        // project/service/api/mail/smtp/backup/database/db/
        // cache/queue/storage/disk/connection/secret/key/
        // password/credential/server/host/domain/site,
        // funzioni getKey/fetchToken/keyValue/apiKey/reveal/
        // unwrap e accoppiati interi _nome_/-nome-/.nome.//
        // nome/ (ancorati: chiave/nome/vera resta buona).
        // D388: stessa cosa per puntati credentials/auth/
        // token/keys/store/registry/container/provider/
        // client/tenant/profile/values/vault, funzioni
        // secretValue/decryptValue/unseal/lookup/getEnv/
        // envValue.
        // D384: stessa cosa per segnaposto accoppiati
        // ,nome,/&nome&/'nome'/"nome"/=nome=, puntati
        // config/settings/options/app/this/self/props/
        // state/context/request/session/cookie/header/
        // query/body/global/window/document/location/
        // navigator, funzioni secret/vault/decrypt/
        // config/setting/option/readFile/
        // file_get_contents/getSecret/fetchSecret/
        // loadSecret/resolveSecret/credential/password,
        // superglobali $_GET/$_POST/$_COOKIE/$_REQUEST/
        // $_FILES/$_SESSION/$_GLOBALS e indice nudo
        // nome[key].
        // D376: stessa cosa per segnaposto accoppiati
        // (@nome@, !nome!, #nome#, $nome$, __nome__ incorporato,
        // ~nome~, ^nome^), secret-ref doppler:/infisical:/
        // consul:/sops:/aws-secretsmanager:/secretmanager:/
        // parameter-store:/ssm-parameter:, kv/data/,
        // /run/secrets/, file:/, secretKeyRef/secretRef/
        // valueFrom, puntati secrets./vars./params./env./
        // output., AGE-SECRET-KEY-, $script:/$global:,
        // chiamata nome() e indice vuoto nome[].
        // D320: stessa cosa per forme equivalenti residue
        // (modifier/small-caps/IPA, Braille, tifinagh, canadese,
        // enclosed supplement/regional, letterlike, ligature,
        // greco esteso, cirillico supplementare, cifre di altri
        // alfabeti oltre D317, numeri cinesi/Suzhou/romani/
        // frazioni): usate grezze, non sono la credenziale.
        // D317: stessa cosa per lettere equivalenti (fullwidth,
        // matematiche, cerchiate, omoglifi cirillici/greci/
        // armeni/georgiani/copti/cherokee/lisu/runici), cifre
        // superscript/subscript o di altro alfabeto e filler
        // Hangul Jungseong: stessa sostanza, altra forma, usata
        // grezza. Accento precomposto e segni ASCII +/= restano
        // buoni.
        $badApiCredential = function (string $key) use ($config, $presentValue, $badCredential): bool {
            return $badCredential($key)
                || ($presentValue($key) && \is_string($config[$key])
                    && (! mb_check_encoding($config[$key], 'UTF-8')
                        // La prima preg_match (charclass) e' identica in ogni riga gigante della catena:
                        // sta solo qui, ripeterla nelle righe seguenti sarebbe codice morto.
                        || preg_match('/[\s\p{Z}\p{C}\p{M}\x{115F}\x{1160}\x{FFA0}\x{3164}\x{2800}\x{00B2}\x{00B3}\x{00B9}\x{2070}-\x{209C}\x{2460}-\x{24FF}\x{0370}-\x{03FF}\x{0400}-\x{04FF}\x{0530}-\x{058F}\x{10A0}-\x{10FF}\x{2C80}-\x{2CFF}\x{13A0}-\x{13FF}\x{A4D0}-\x{A4FF}\x{16A0}-\x{16FF}\x{FF01}-\x{FF5E}\x{0660}-\x{0669}\x{06F0}-\x{06F9}\x{0966}-\x{096F}\x{09E6}-\x{09EF}\x{0BE6}-\x{0BEF}\x{0C66}-\x{0C6F}\x{0CE6}-\x{0CEF}\x{0D66}-\x{0D6F}\x{0E50}-\x{0E59}\x{0ED0}-\x{0ED9}\x{0F20}-\x{0F29}\x{1040}-\x{1049}\x{17E0}-\x{17E9}\x{1810}-\x{1819}\x{1D400}-\x{1D7FF}\x{0250}-\x{02FF}\x{1D00}-\x{1DBF}\x{2801}-\x{28FF}\x{2D30}-\x{2D7F}\x{1400}-\x{167F}\x{1F100}-\x{1F1FF}\x{2100}-\x{214F}\x{FB00}-\x{FB4F}\x{1F00}-\x{1FFF}\x{0500}-\x{052F}\x{1C80}-\x{1C8F}\x{A640}-\x{A69F}\x{A700}-\x{A71F}\x{FF61}-\x{FFDC}\x{FE50}-\x{FE6F}\x{00BC}-\x{00BE}\x{2150}-\x{215F}\x{2189}\x{2160}-\x{2188}\x{3021}-\x{3029}\x{3038}\x{3251}-\x{325F}\x{32B1}-\x{32BF}\x{1369}-\x{1371}\x{102E1}-\x{102E9}\x{10E60}-\x{10E68}\x{111E1}-\x{111E9}\x{1D360}-\x{1D368}\x{1E8C7}-\x{1E8CF}\x{1B50}-\x{1B59}\x{1BB0}-\x{1BB9}\x{1C40}-\x{1C49}\x{1C50}-\x{1C59}\x{A620}-\x{A629}\x{A8D0}-\x{A8D9}\x{A900}-\x{A909}\x{A9D0}-\x{A9D9}\x{AA50}-\x{AA59}\x{ABF0}-\x{ABF9}\x{104A0}-\x{104A9}\x{11066}-\x{1106F}\x{11136}-\x{1113F}\x{111D0}-\x{111D9}\x{116C0}-\x{116C9}\x{16A60}-\x{16A69}\x{1E950}-\x{1E959}\x{1946}-\x{194F}\x{19D0}-\x{19D9}\x{1A80}-\x{1A89}\x{1A90}-\x{1A99}\x{A9F0}-\x{A9F9}\x{110F0}-\x{110F9}\x{118E0}-\x{118E9}\x{11950}-\x{11959}\x{11DA0}-\x{11DA9}\x{11F50}-\x{11F59}\x{16AC0}-\x{16AC9}\x{1E4F0}-\x{1E4F9}\x{10D30}-\x{10D39}\x{1E2F0}-\x{1E2F9}\x{07C0}-\x{07C9}\x{0A66}-\x{0A6F}\x{0AE6}-\x{0AEF}\x{0B66}-\x{0B6F}\x{0DE6}-\x{0DEF}\x{1090}-\x{1099}\x{11450}-\x{11459}\x{114D0}-\x{114D9}\x{11650}-\x{11659}\x{11730}-\x{11739}\x{11C50}-\x{11C59}\x{112F0}-\x{112F9}\x{11D50}-\x{11D59}\x{1E140}-\x{1E149}\x{16B50}-\x{16B59}\x{16E80}-\x{16E89}\x{1D2C0}-\x{1D2C9}\x{0180}-\x{024F}\x{2C60}-\x{2C7F}\x{A720}-\x{A7FF}\x{AB30}-\x{ABBF}\x{1C90}-\x{1CBF}\x{1FBF0}-\x{1FBF9}\x{2C00}-\x{2C5F}\x{10400}-\x{104FF}\x{3200}-\x{33FF}\x{1F200}-\x{1F2FF}\x{FE10}-\x{FE1F}\x{FE30}-\x{FE4F}\x{2190}-\x{2BFF}\x{1F000}-\x{1FAFF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}\x{1E00}-\x{1EFF}\x{10780}-\x{107FF}\x{1DF00}-\x{1DFFF}\x{1E030}-\x{1E08F}\x{2D00}-\x{2D2F}\x{2010}-\x{2027}\x{2030}-\x{205F}\x{20A0}-\x{20BF}\x{0590}-\x{08FF}\x{0900}-\x{0FFF}\x{1000}-\x{109F}\x{1200}-\x{137F}\x{1680}-\x{169F}\x{1700}-\x{1AFF}\x{2E00}-\x{2FFF}\x{3000}-\x{31FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{A000}-\x{A4CF}\x{A500}-\x{A63F}\x{A6A0}-\x{A6FF}\x{A800}-\x{A8DF}\x{A900}-\x{A97F}\x{A980}-\x{A9FF}\x{AA00}-\x{AA5F}\x{AA80}-\x{AADF}\x{ABC0}-\x{ABFF}\x{AC00}-\x{D7AF}\x{F900}-\x{FAFF}\x{10000}-\x{1077F}\x{10800}-\x{10FFF}\x{11000}-\x{11FFF}\x{12000}-\x{1247F}\x{13000}-\x{1342F}\x{14400}-\x{1467F}\x{16800}-\x{16FFF}\x{16FE0}-\x{16FFF}\x{18800}-\x{18DFF}\x{1AFF0}-\x{1BFFF}\x{1D000}-\x{1D3FF}\x{1D800}-\x{1DAAF}\x{20000}-\x{2FA1F}\x{00A1}-\x{00BF}\x{1100}-\x{11FF}\x{1B00}-\x{1C7F}\x{2F00}-\x{2FFF}\x{AA60}-\x{AA7F}\x{AAE0}-\x{AB2F}\x{12480}-\x{12FFF}\x{13430}-\x{143FF}\x{14680}-\x{167FF}\x{17000}-\x{187FF}\x{18E00}-\x{1AFFF}\x{1C000}-\x{1CFFF}\x{1DB00}-\x{1DCFF}\x{1E000}-\x{1E02F}\x{1E100}-\x{1EFFF}\x{1FC00}-\x{1FFFF}\x{2FA20}-\x{323AF}\x{1380}-\x{139F}\x{1CC0}-\x{1CFF}\x{20C0}-\x{20CF}\x{218A}-\x{218B}\x{2D80}-\x{2DDF}\x{4DC0}-\x{4DFF}\x{A8E0}-\x{A8FF}\x{D7B0}-\x{D7FF}\x{FF5F}-\x{FF60}\x{FFE0}-\x{FFEE}\x{FFFC}-\x{FFFD}\x{1FB00}-\x{1FBFF}零〇一二三四五六七八九十壹貳贰叁肆伍陸陆柒捌玖拾]/u', $config[$key]) === 1 || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|locals|parameters|variables|workspace|globals|input|attributes|properties|storage|database|cache|queue|backup|service|account|customer|vendor|partner|integration|webhook)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|retrievesecret|loadcredential|readsecret|fetchcredential|resolvecredential|getcredential|credentialvalue|tokenvalue|apikey|authtoken|bearertoken|privatekey|signingkey|encryptionkey|masterkey|accesskey|clientsecret|appsecret|sharedsecret|sessionsecret|jwtsecret|oauthtoken|smtppassword|mailpassword|backupkey|storagekey|serviceaccount|keyvault|secretmanager|parameterstore|decryptsecret|revealsecret)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site|globalThis|args|opts|cfg|conf|creds|customer|team|group|role|policy|region|cluster|namespace|model|record|field|table|schema|index|view|filter|search|page)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|retrievekey|obtaintoken|secretstring|tokenstring|keystring|passwordstring|authstring|bearervalue|sessiontoken|csrftoken|idtoken|accesskey|secretkey|clientid|appkey|consumerkey|privatetoken|publictoken|authtoken|authkey|apitoken|sessionkey|cookievalue|headervalue)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A(?:[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]|--[A-Za-z0-9_.]+--|\/\/[A-Za-z0-9_.]+\/\/)\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        // D489: funzioni denim/canvas/cotton/wool/silk/rayon/nylon/polyester/acrylic/viscose e caratteri garay/rumi/yezidi/sogdian grezzi.
                        // D497: funzioni mohair/cashmere/angora/qiviut/guanaco/muskrat/opossum/nutria/chinchilla/possum fattorizzate e caratteri chorasmian/nandinagari/nag-mundari grezzi.
                        || preg_match('/[\x{10D40}-\x{10D8F}\x{10E69}-\x{10EAD}\x{10F00}-\x{10F59}]|(?:denimtoken|denimkey|denimpassword|denimcredential|denimauth|denimsession|denimcookie|denimenv|denimconfig|denimvault|canvastoken|canvaskey|canvaspassword|canvascredential|canvasauth|canvassession|canvascookie|canvasenv|canvasconfig|canvasvault|cottontoken|cottonkey|cottonpassword|cottoncredential|cottonauth|cottonsession|cottoncookie|cottonenv|cottonconfig|cottonvault|wooltoken|woolkey|woolpassword|woolcredential|woolauth|woolsession|woolcookie|woolenv|woolconfig|woolvault|silktoken|silkkey|silkpassword|silkcredential|silkauth|silksession|silkcookie|silkenv|silkconfig|silkvault|rayontoken|rayonkey|rayonpassword|rayoncredential|rayonauth|rayonsession|rayoncookie|rayonenv|rayonconfig|rayonvault|nylontoken|nylonkey|nylonpassword|nyloncredential|nylonauth|nylonsession|nyloncookie|nylonenv|nylonconfig|nylonvault|polyestertoken|polyesterkey|polyesterpassword|polyestercredential|polyesterauth|polyestersession|polyestercookie|polyesterenv|polyesterconfig|polyestervault|acrylictoken|acrylickey|acrylicpassword|acryliccredential|acrylicauth|acrylicsession|acryliccookie|acrylicenv|acrylicconfig|acrylicvault|viscosetoken|viscosekey|viscosepassword|viscosecredential|viscoseauth|viscosesession|viscosecookie|viscoseenv|viscoseconfig|viscosevault)\(/iu', $config[$key]) === 1
                        || preg_match('/[\x{10FB0}-\x{10FCB}\x{119A0}-\x{119DF}\x{1E4D0}-\x{1E4F9}]|(?:mohair|cashmere|angora|qiviut|guanaco|muskrat|opossum|nutria|chinchilla|possum)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|jerseytoken|jerseykey|jerseypassword|jerseycredential|jerseyauth|jerseysession|jerseycookie|jerseyenv|jerseyconfig|jerseyvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|crepetoken|crepekey|crepepassword|crepecredential|crepeauth|crepesession|crepecookie|crepeenv|crepeconfig|crepevault|georgettetoken|georgettekey|georgettepassword|georgettecredential|georgetteauth|georgettesession|georgettecookie|georgetteenv|georgetteconfig|georgettevault|jacquardtoken|jacquardkey|jacquardpassword|jacquardcredential|jacquardauth|jacquardsession|jacquardcookie|jacquardenv|jacquardconfig|jacquardvault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|taffetatoken|taffetakey|taffetapassword|taffetacredential|taffetaauth|taffetasession|taffetacookie|taffetaenv|taffetaconfig|taffetavault|shantungtoken|shantungkey|shantungpassword|shantungcredential|shantungauth|shantungsession|shantungcookie|shantungenv|shantungconfig|shantungvault|dupionitoken|dupionikey|dupionipassword|dupionicredential|dupioniauth|dupionisession|dupionicookie|dupionienv|dupioniconfig|dupionivault|habotaitoken|habotaikey|habotaipassword|habotaicredential|habotaiauth|habotaisession|habotaicookie|habotaienv|habotaiconfig|habotaivault|charmeusetoken|charmeusekey|charmeusepassword|charmeusecredential|charmeuseauth|charmeusesession|charmeusecookie|charmeuseenv|charmeuseconfig|charmeusevault|failletoken|faillekey|faillepassword|faillecredential|failleauth|faillesession|faillecookie|failleenv|failleconfig|faillevault|bengalinetoken|bengalinekey|bengalinepassword|bengalinecredential|bengalineauth|bengalinesession|bengalinecookie|bengalineenv|bengalineconfig|bengalinevault|grosgraintoken|grosgrainkey|grosgrainpassword|grosgraincredential|grosgrainauth|grosgrainsession|grosgraincookie|grosgrainenv|grosgrainconfig|grosgrainvault|moiretoken|moirekey|moirepassword|moirecredential|moireauth|moiresession|moirecookie|moireenv|moireconfig|moirevault|sateentoken|sateenkey|sateenpassword|sateencredential|sateenauth|sateensession|sateencookie|sateenenv|sateenconfig|sateenvault|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|(?:denim|velour|chenille|boucle|tartan|herringbone|houndstooth|pinstripe|chambray|voile)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:taffeta|shantung|dupioni|habotai|charmeuse|faille|bengaline|grosgrain|moire|sateen)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        // D533: funzioni lawrencium/rutherfordium/dubnium/seaborgium/bohrium/hassium/meitnerium/darmstadtium/roentgenium/copernicium fattorizzate, regex separata per il limite PCRE.
                        || preg_match('/(?:rutherfordium|darmstadtium|roentgenium|copernicium|lawrencium|seaborgium|meitnerium|dubnium|bohrium|hassium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $config[$key]) === 1
                        // D537: funzioni nihonium/flerovium/moscovium/livermorium/tennessine/oganesson fattorizzate, regex separata per il limite PCRE.
                        || preg_match('/(?:livermorium|tennessine|flerovium|moscovium|oganesson|nihonium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $config[$key]) === 1
                        // D544: funzioni feldspar/pyrite/galena/hematite/magnetite/fluorite fattorizzate, regex separata per il limite PCRE.
                        || preg_match('/(?:magnetite|hematite|fluorite|feldspar|pyrite|galena)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $config[$key]) === 1
                        // D547: funzioni azurite/malachite/sodalite/lazurite/apatite/titanite fattorizzate, regex separata per il limite PCRE.
                        // D550: funzioni topaz/garnet/jasper/onyx/agate/opal fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:malachite|sodalite|lazurite|titanite|azurite|apatite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        || preg_match('/(?:jasper|garnet|topaz|agate|onyx|opal)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D555: funzioni calcite/dolomite/gypsum/barite/celestine/spinel fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:celestine|dolomite|calcite|barite|gypsum|spinel)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D558: funzioni siderite/rhodochrosite/smithsonite/witherite/strontianite/aragonite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:rhodochrosite|strontianite|smithsonite|witherite|aragonite|siderite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D562: funzioni chalcopyrite/bornite/covellite/chalcocite/cuprite/tenorite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:chalcopyrite|chalcocite|covellite|tenorite|cuprite|bornite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D564: funzioni sphalerite/cassiterite/wolframite/scheelite/limonite/goethite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:cassiterite|sphalerite|wolframite|scheelite|limonite|goethite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D567: funzioni arsenopyrite/pyrrhotite/marcasite/cryolite/sylvite/halite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:arsenopyrite|pyrrhotite|marcasite|cryolite|sylvite|halite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D570: funzioni pyrolusite/manganite/braunite/hausmannite/rhodonite/tephroite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:hausmannite|pyrolusite|manganite|rhodonite|tephroite|braunite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D572: funzioni cryptomelane/hollandite/coronadite/romanechite/todorokite/birnessite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:cryptomelane|romanechite|coronadite|todorokite|birnessite|hollandite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D575: funzioni groutite/feitknechtite/jacobsite/galaxite/crednerite/bixbyite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:feitknechtite|crednerite|jacobsite|galaxite|bixbyite|groutite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $config[$key]) === 1
                        // D578: funzioni ramsdellite/nsutite/lithiophorite/manganosite/chalcophanite/aurorite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:lithiophorite|chalcophanite|ramsdellite|manganosite|aurorite|nsutite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\\(/iu', $config[$key]) === 1
                        // D581: funzioni brookite/anatase/rutile/monazite/xenotime/bastnasite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                        || preg_match('/(?:bastnasite|brookite|xenotime|monazite|anatase|rutile)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\\(/iu', $config[$key]) === 1
                        // D541: funzioni beryl/citrine/peridot/turquoise/amethyst/emerald fattorizzate, regex separata per il limite PCRE.
                        || preg_match('/(?:turquoise|amethyst|peridot|citrine|emerald|beryl)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|(?:denim|velour|chenille|boucle|tartan|herringbone|houndstooth|pinstripe|chambray|voile)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:ottoman|linen|hemp|jute|ramie|alpaca|mohair|angora|cashmere|merino)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:sapphire|garnet|jasper|quartz|topaz|coral|pearl|opal|onyx|ruby)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:obsidian|granite|basalt|marble|ivory|lapis|slate|flint|pumice|jade)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:palladium|iridium|osmium|rhodium|ruthenium|hafnium|tantalum|niobium|vanadium|molybdenum)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:tungsten|zirconium|titanium|chromium|manganese|cobalt|nickel|copper|zinc|cadmium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:californium|einsteinium|mendelevium|neptunium|plutonium|americium|berkelium|nobelium|fermium|curium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:protactinium|polonium|astatine|francium|actinium|bismuth|thorium|uranium|radium|radon)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:taffeta|shantung|dupioni|habotai|charmeuse|faille|bengaline|grosgrain|moire|sateen)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|(?:denim|velour|chenille|boucle|tartan|herringbone|houndstooth|pinstripe|chambray|voile)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:ottoman|linen|hemp|jute|ramie|alpaca|mohair|angora|cashmere|merino)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:sapphire|garnet|jasper|quartz|topaz|coral|pearl|opal|onyx|ruby)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:obsidian|granite|basalt|marble|ivory|lapis|slate|flint|pumice|jade)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:palladium|iridium|osmium|rhodium|ruthenium|hafnium|tantalum|niobium|vanadium|molybdenum)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:tungsten|zirconium|titanium|chromium|manganese|cobalt|nickel|copper|zinc|cadmium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:protactinium|polonium|astatine|francium|actinium|bismuth|thorium|uranium|radium|radon)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:taffeta|shantung|dupioni|habotai|charmeuse|faille|bengaline|grosgrain|moire|sateen)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1
                        || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|locals|parameters|variables|workspace|globals|input|attributes|properties|storage|database|cache|queue|backup|service|account|customer|vendor|partner|integration|webhook|environ|environment|os|process|system|runtime|bootstrap|kernel|application|framework|preferences|prefs|defaults|constants|bindings|dependencies|deps|services|providers|factories|handlers|controllers|middleware|routes|router|worker|task|command|events|event|notifications|mailer|transport|sender|inbox|outbox|mailbox|platform|deployment|infra|infrastructure|module|package|plugin|extension|feature|flag|channel|campaign|template|theme|locale|endpoint|certificate|oauth|sso|ldap|proxy|gateway|dns|bucket|volume|network|instance|node|pod|zone|datacenter|release|build|pipeline|team|group|role|policy|region|cluster|namespace|model|record|field|table|schema|index|view|filter|search|page|billing|payment|invoice|order|product|price|country|language|currency|timezone|branch|version|repository|organization|company|department)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|retrievesecret|loadcredential|readsecret|fetchcredential|resolvecredential|getcredential|credentialvalue|tokenvalue|apikey|authtoken|bearertoken|privatekey|signingkey|encryptionkey|masterkey|accesskey|clientsecret|appsecret|sharedsecret|sessionsecret|jwtsecret|oauthtoken|smtppassword|mailpassword|backupkey|storagekey|serviceaccount|keyvault|secretmanager|parameterstore|decryptsecret|revealsecret)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\[[a-z_][a-z0-9_]*\]/', $config[$key]) === 1));
        };
        $malformed = false;
        if ($transport === 'smtp') {
            $port = $config['port'] ?? null;
            // Porta tipizzata una volta: intero o stringa di sole cifre,
            // altrimenti null (malformata). Niente cast da mixed a valle.
            $portNumber = \is_int($port) ? $port
                : (\is_string($port) && preg_match('/\A\d+\z/', $port) === 1 ? (int) $port : null);
            // D270: scheme smtp ignoto o http/log: MailManager lo
            // passa a EsmtpTransportFactory, che lancia al primo
            // invio pur con host dichiarato buono.
            $malformed = ($presentValue('scheme')
                    && $config['scheme'] !== '' && $config['scheme'] !== null
                    && ! \in_array($config['scheme'], ['smtp', 'smtps'], true))
                || ($presentValue('port')
                    && ($portNumber === null || $portNumber < 1 || $portNumber > 65535))
                // D285: scheme e porta sono entrambi effettivi:
                // smtps fuori dalla 465 e smtp in chiaro sulla
                // 465 implicita muoiono al primo allarme.
                || (($config['scheme'] ?? null) === 'smtps'
                    && $presentValue('port') && $portNumber !== 465)
                || (($config['scheme'] ?? null) === 'smtp'
                    && $presentValue('port') && $portNumber === 465)
                || ($presentValue('encryption')
                    && ! \in_array(mb_strtolower(trim(\is_string($config['encryption']) ? $config['encryption'] : '?')), ['', 'tls', 'ssl'], true))
                // D280: encryption e' ignorata dal runtime, vale
                // scheme o, senza scheme, la porta 465: ssl
                // dichiarato senza scheme su 587 o tls su 465 e'
                // un'altra consegna effettiva. Con scheme esplicito
                // la dichiarazione effettiva e' gia' quella (D270).
                // D288: scheme vuoto vale come assente (il
                // runtime lo deriva dalla porta): la coerenza
                // encryption non salta per la chiave vuota.
                || ((($config['scheme'] ?? null) === null
                    || $config['scheme'] === '')
                    && $presentValue('encryption') && \is_string($config['encryption'])
                    && \in_array(mb_strtolower(trim($config['encryption'])), ['tls', 'ssl'], true)
                    && mb_strtolower(trim($config['encryption']))
                        !== ($portNumber === 465 ? 'ssl' : 'tls'))
                // D280: credenziali smtp a mezza coppia.
                || ($presentValue('username') !== $presentValue('password'))
                || ($presentValue('timeout')
                    && (! (\is_int($config['timeout']) || \is_float($config['timeout'])) || $config['timeout'] <= 0))
                || $badCredential('username') || $badCredential('password')
                // D266: local_domain dichiarato in config non era
                // guardato (in query DSN si'): localhost, esempio,
                // etichetta singola o suffisso riservato come nome
                // EHLO non prova un relay esterno.
                || ($presentValue('local_domain')
                    && (! \is_string($config['local_domain'])
                        || $this->isPlaceholder($config['local_domain'])
                        || ! $this->isExactHostname($config['local_domain'])
                        || $this->isLocalOrNumericHost($config['local_domain'])))
                // D273: opzioni smtp in config passano a
                // EsmtpTransportFactory come opzioni DSN: verifica
                // TLS o auto-TLS spente, source_ip o fingerprint
                // illeggibili e soglie non positive scavalcavano
                // la query DSN gia' guardata.
                || ($presentValue('verify_peer')
                    && filter_var($config['verify_peer'], FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) !== true)
                || ($presentValue('auto_tls') && $config['auto_tls'] !== ''
                    && filter_var($config['auto_tls'], FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) !== true)
                // D292: require_tls in config passa a
                // EsmtpTransportFactory come le altre opzioni
                // DSN guardate qui sopra: spento (o vuoto, che
                // il factory legge falso) la consegna puo'
                // restare in chiaro pur con auto_tls acceso.
                || ($presentValue('require_tls')
                    && filter_var($config['require_tls'], FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) !== true)
                || ($presentValue('source_ip')
                    && (! \is_string($config['source_ip'])
                        || filter_var($config['source_ip'], FILTER_VALIDATE_IP) === false))
                || ($presentValue('peer_fingerprint')
                    && ! $this->isPeerFingerprint($config['peer_fingerprint']))
                || ($presentValue('max_per_second')
                    && (! \is_numeric($config['max_per_second']) || $config['max_per_second'] <= 0))
                || ($presentValue('restart_threshold')
                    && (! \is_numeric($config['restart_threshold']) || $config['restart_threshold'] <= 0))
                || ($presentValue('ping_threshold')
                    && (! \is_numeric($config['ping_threshold']) || $config['ping_threshold'] <= 0))
                || ($presentValue('restart_threshold_sleep')
                    && (! \is_numeric($config['restart_threshold_sleep']) || $config['restart_threshold_sleep'] < 0));
        } elseif ($transport === 'ses' || $transport === 'ses-v2') {
            // D270: endpoint ses locale, di esempio o in chiaro
            // scavalca quello AWS della regione dichiarata.
            // D273: regione inventata (eu-west-99), endpoint
            // pubblico ma non AWS e version/service/credentials/
            // http nel client AWS scavalcano key/secret/region.
            // D280: mezza coppia key/secret (o key null che
            // sovrascrive services) e version/service null che
            // sovrascrivono i default latest/email: il client AWS
            // nasce senza le credenziali dichiarate o non nasce.
            // Nessuna delle due resta la catena di default (IAM).
            $malformed = $badApiCredential('key') || $badApiCredential('secret') || $badApiCredential('token')
                || (\array_key_exists('key', $config) && $config['key'] === null
                    && ! empty($config['secret']))
                || (\array_key_exists('secret', $config) && $config['secret'] === null
                    && ! empty($config['key']))
                || ($presentValue('key') !== $presentValue('secret'))
                || (\array_key_exists('version', $config) && $config['version'] === null)
                || (\array_key_exists('service', $config) && $config['service'] === null)
                // D288: endpoint SES vero della regione
                // dichiarata (email.<regione>.amazonaws.com, non
                // un qualunque sottodominio amazonaws.com ne'
                // un'altra regione o porta) e chiavi client AWS
                // in lista chiusa: signature_version anonymous,
                // use_fips/use_dualstack_endpoint, validate false
                // e sorelle scavalcano la consegna dichiarata.
                || array_diff(array_keys($config), ['transport', 'key',
                    'secret', 'token', 'region', 'version', 'service',
                    'credentials', 'endpoint', 'options', 'http',
                    'url']) !== []
                || ($presentValue('endpoint') && ! $this->isSesEndpoint($config['endpoint'], $config['region'] ?? null))
                || (! $presentValue('region')
                    || ! \is_string($config['region'])
                    || ! \in_array($config['region'], self::AWS_REGIONS, true))
                // D277: profile/handler/endpoint_provider e options
                // di trasmissione SES scavalcano o rompono la
                // consegna dichiarata e non sono verificabili qui.
                || ($presentValue('profile') || $presentValue('handler')
                    || $presentValue('http_handler') || $presentValue('endpoint_provider'))
                || ($presentValue('options') && $this->badSesOptions($config['options'], $transport))
                || ($presentValue('version')
                    && ! \in_array($config['version'], ['latest', '2010-12-01', '2019-09-27'], true))
                || ($presentValue('service')
                    && ! \in_array($config['service'], ['email', 'ses', 'ses-v2', 'sesv2'], true))
                || ($presentValue('credentials')
                    && (! \is_array($config['credentials'])
                        // D285: expiration (scaduta o futura, e'
                        // una bomba a tempo) e chiavi extra nelle
                        // credentials non sono la coppia dichiarata.
                        || array_diff(array_keys($config['credentials']), ['key', 'secret', 'token']) !== []
                        || $this->badApiCredentialValue($config['credentials']['key'] ?? null)
                        || $this->badApiCredentialValue($config['credentials']['secret'] ?? null)
                        || (\array_key_exists('token', $config['credentials'])
                            && $config['credentials']['token'] !== null
                            && $this->badApiCredentialValue($config['credentials']['token']))))
                || ($presentValue('http') && $this->badSesHttpOptions($config['http']));
        } elseif ($transport === 'postmark') {
            // D273: message_stream_id segnaposto o vuoto e client
            // http con verifica spenta/proxy locale non consegnano
            // all'API pubblica dichiarata.
            $malformed = ! $presentValue('token') && ! $presentValue('key')
                || $badApiCredential('token') || $badApiCredential('key')
                || ($presentValue('message_stream_id')
                    && (! \is_string($config['message_stream_id'])
                        || trim($config['message_stream_id']) === ''
                        || $this->isPlaceholder($config['message_stream_id'])
                        || preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', $config['message_stream_id']) !== 1))
                || ($presentValue('client') && $this->badHttpClientOptions($config['client']));
        } elseif ($transport === 'resend') {
            $malformed = ! $presentValue('key') || $badApiCredential('key');
        } elseif ($transport === 'mailgun') {
            $domain = $config['domain'] ?? null;
            // D270: endpoint mailgun locale/di esempio (o con scheme
            // incollato, che il factory usa come host) e scheme http
            // o ignoto non consegnano all'API pubblica.
            $endpoint = $config['endpoint'] ?? null;
            // D273: endpoint pubblico ma non Mailgun
            // (api.mailgun.net.evil.test) riceve il segreto e non
            // consegna; client http come in Postmark.
            $malformed = ! $presentValue('secret') || $badApiCredential('secret')
                || ($presentValue('scheme') && $config['scheme'] !== 'https')
                || ($presentValue('client') && $this->badHttpClientOptions($config['client']))
                || ($presentValue('endpoint')
                    && $endpoint !== 'default'
                    && ! \in_array($endpoint, ['api.mailgun.net', 'api.eu.mailgun.net'], true))
                || (! $presentValue('domain')
                    || (! \is_string($domain) || trim($domain) === '' || $this->isPlaceholder($domain)
                        // D267: dominio mailgun locale, riservato,
                        // etichetta singola o TLD non delegato non
                        // consegna in pubblico, come l'host smtp.
                        || ! $this->isExactHostname($domain)
                        || $this->isLocalOrNumericHost($domain)
                        || preg_match('/(^|\.)example\.(com|org|net)$/', mb_strtolower(rtrim(trim($domain), '.'))) === 1));
        } elseif ($transport === 'sendmail') {
            // path e' sempre settata: sopra, se mancava, e' stato messo il default.
            $path = $config['path'];
            // D267: sendmail su /bin/true, /bin/false, cat o echo
            // scarta l'allarme nel nulla: il binario deve essere
            // sendmail, non un qualunque eseguibile assoluto.
            // D270: senza -bs/-t Symfony lancia, in /tmp o /home e'
            // un binario qualunque con quel nome, metacaratteri
            // shell e modi -bv/-bp/-bq/-bi/-bd non consegnano.
            $sendmailParts = \is_string($path) ? explode(' ', trim($path)) : [];
            $sendmailBin = basename($sendmailParts[0] ?? '');
            $sendmailDir = \is_string($path) ? dirname($sendmailParts[0] ?? '') : '';
            $sendmailFlags = array_values(array_filter(\array_slice($sendmailParts, 1), static fn (string $flag): bool => $flag !== ''));
            $malformed = ! $presentValue('path')
                || (! \is_string($path) || ! str_starts_with(trim($path), '/')
                    || str_starts_with(trim($path), '/dev/null')
                    || $sendmailBin !== 'sendmail'
                    || ! \in_array($sendmailDir, ['/usr/sbin', '/sbin', '/usr/lib', '/usr/bin', '/bin', '/usr/local/sbin', '/usr/local/bin'], true)
                    || preg_match('/[;&|`$()<>\n\r]/', $path) === 1
                    || (! \in_array('-bs', $sendmailFlags, true) && ! \in_array('-t', $sendmailFlags, true))
                    // D273: flag oltre -bs/-t/-i (e modi sicuri
                    // -oi/-oem/-odb) ridirigono config, coda, log
                    // o modo (-C, -oQ, -X, -bm, --, -F): lista
                    // chiusa, il resto non consegna come dichiarato.
                    || array_diff($sendmailFlags, ['-bs', '-t', '-i', '-oi', '-oem', '-odb']) !== []);
        } elseif ($transport === 'cloudflare') {
            // D294: account_id Cloudflare (32 esadecimali),
            // token/key vero e client http guardato come in
            // Postmark/Mailgun; chiavi fuori lista chiusa non
            // sono la consegna dichiarata.
            $malformed = array_diff(array_keys($config), ['transport',
                'account_id', 'token', 'key', 'client', 'url',
                'from', 'to', 'reply_to', 'return_path']) !== []
                || ! $presentValue('account_id')
                || ! \is_string($config['account_id'])
                || preg_match('/\A[0-9a-fA-F]{32}\z/', $config['account_id']) !== 1
                || (! $presentValue('token') && ! $presentValue('key'))
                || $badApiCredential('token') || $badApiCredential('key')
                || ($presentValue('client') && $this->badHttpClientOptions($config['client']));
        } elseif ($transport === 'mailjet') {
            // D298: senza bridge il provider non registra il
            // transport e il primo allarme lancia; key/secret
            // veri, scheme api/smtp (fuori lista l'azione
            // lancia), sandbox su api valida ma non consegna
            // (su smtp l'azione lo ignora), chiavi in lista
            // chiusa come cloudflare.
            // D310: scheme non stringa il provider lo legge
            // api e consegna: rifiutarlo era un falso positivo,
            // scheme stringa fuori lista resta rifiutato.
            $schemeMailjet = $presentValue('scheme') && \is_string($config['scheme'])
                ? $config['scheme'] : 'api';
            $malformed = array_diff(array_keys($config), ['transport',
                'key', 'secret', 'scheme', 'sandbox', 'url',
                'from', 'to', 'reply_to', 'return_path']) !== []
                || ! class_exists('Symfony\\Component\\Mailer\\Bridge\\Mailjet\\Transport\\MailjetTransportFactory')
                || ! $presentValue('key') || ! $presentValue('secret')
                // D308/D310/D314: key/secret con spazi, spazi
                // Unicode, zero-width, segni combinanti o byte
                // non UTF-8 il creator li usa grezzi nel Dsn:
                // non sono la credenziale dichiarata.
                || $badApiCredential('key') || $badApiCredential('secret')
                || ! \in_array($schemeMailjet, ['api', 'smtp'], true)
                || ($schemeMailjet === 'api'
                    && filter_var($config['sandbox'] ?? false, FILTER_VALIDATE_BOOLEAN));
        }
        if ($malformed) {
            return ['il mailer di produzione non consegna (valori del transport presenti ma non validi): gli allarmi di backup restano sul server'];
        }

        // D253: url DSN presente, MailManager lo parse e il driver
        // dell'url sostituisce transport/host dichiarati qui sopra:
        // log/array/localhost/esempio o forma illeggibile lasciano
        // gli allarmi sul server pur con smtp dichiarato buono.
        // Assente o nullo resta sano (MAIL_URL non impostata).
        if ($presentValue('url')) {
            $url = $config['url'];
            $parts = \is_string($url) && trim($url) === $url ? parse_url($url) : false;
            $scheme = \is_array($parts) && \is_string($parts['scheme'] ?? null)
                ? mb_strtolower($parts['scheme']) : '';
            $host = \is_array($parts) && \is_string($parts['host'] ?? null)
                ? mb_strtolower(rtrim($parts['host'], '.')) : '';
            // D292: lo scheme dell'url diventa il transport
            // effettivo (getConfig fonde l'url sopra la config
            // e pulla driver in transport): smtps:// nomina un
            // transport che MailManager non ha e muore al primo
            // allarme, la forma vera e' scheme smtps in config
            // con url smtp sulla 465. D288 la dichiarava buona
            // giudicando scheme e porta dell'url da soli.
            $schemeOk = $transport === 'smtp'
                ? $scheme === 'smtp'
                : $scheme === $transport;
            // D256: credenziali segnaposto o vuote dentro l'url
            // scavalcano username/password dichiarati verificati
            // sopra: l'autenticazione muore al primo invio. La
            // forma percent-encoded e' la stessa credenziale.
            $urlUser = \is_array($parts) && \is_string($parts['user'] ?? null) ? urldecode($parts['user']) : null;
            $urlPass = \is_array($parts) && \is_string($parts['pass'] ?? null) ? urldecode($parts['pass']) : null;
            $badUrlCredential = ($urlUser !== null && (trim($urlUser) === '' || $this->isPlaceholder($urlUser)))
                || ($urlPass !== null && (trim($urlPass) === '' || $this->isPlaceholder($urlPass)))
                // D288: mezza coppia nell'url smtp (username
                // senza password, o con la password dichiarata a
                // fianco che non e' la sua) come in config D280.
                || ($transport === 'smtp' && (($urlUser !== null) !== ($urlPass !== null)));
            // D259: la query dell'url DSN viene fusa sopra la config
            // dichiarata (ConfigurationUrlParser): ?host=localhost,
            // ?transport=log o credenziali segnaposto scavalcavano
            // tutto cio' che era stato verificato qui sopra. Solo
            // opzioni che non scavalcano niente di verificato
            // restano sane; porta zero, path e fragment non sono la
            // forma DSN del mailer.
            $urlPort = \is_array($parts) && \is_int($parts['port'] ?? null) ? $parts['port'] : null;
            // D292: scheme/encryption in config e porta
            // nell'url si fondono come li legge il runtime
            // (la porta url scavalca quella in config, lo
            // scheme in config resta): giudicati separati
            // smtps in config su 465 con url smtp:587 e ssl
            // dichiarato su 465 con url smtp:587 sembravano
            // coerenti, fusi sono smtps sulla 587 e STARTTLS
            // dove era dichiarato ssl. La coerenza di
            // D285/D288 vale sui valori fusi.
            $effectivePort = $urlPort ?? ($transport === 'smtp' && \is_numeric($config['port'] ?? null)
                ? (int) $config['port'] : null);
            $configScheme = \is_string($config['scheme'] ?? null) ? $config['scheme'] : null;
            $effectiveScheme = \in_array($configScheme, ['smtp', 'smtps'], true)
                ? $configScheme : ($effectivePort === 465 ? 'smtps' : 'smtp');
            $badEffectiveSmtp = $transport === 'smtp' && (
                ($effectiveScheme === 'smtps' && $effectivePort !== null && $effectivePort !== 465)
                || ($effectiveScheme === 'smtp' && $effectivePort === 465)
                || (($configScheme === null || $configScheme === '')
                    && $presentValue('encryption') && \is_string($config['encryption'])
                    && \in_array(mb_strtolower(trim($config['encryption'])), ['tls', 'ssl'], true)
                    && mb_strtolower(trim($config['encryption']))
                        !== ($effectiveScheme === 'smtps' ? 'ssl' : 'tls')));
            // D292: l'url SES fonde host/username/password/port
            // nel client AWS fuori dalla lista chiusa di D288:
            // credenziali o porta nell'url, o un host che non
            // e' l'endpoint della regione dichiarata, non sono
            // la consegna dichiarata e verificata qui sopra.
            $sesRegion = \is_string($config['region'] ?? null) ? $config['region'] : '';
            $badSesUrl = ($transport === 'ses' || $transport === 'ses-v2') && (
                isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
                || ! \in_array($host, [
                    'email.'.$sesRegion.'.amazonaws.com',
                    'email-fips.'.$sesRegion.'.amazonaws.com',
                    'email.'.$sesRegion.'.api.aws',
                ], true));
            // D294: l'url cloudflare fonde host/credenziali/
            // porta fuori dalla lista chiusa: solo l'host API
            // vero, senza credenziali ne' porta, come SES.
            $badCloudflareUrl = $transport === 'cloudflare' && (
                isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
                || $host !== 'api.cloudflare.com');
            // D298: l'url mailjet fonde host/credenziali/porta
            // fuori dalla lista chiusa: solo gli host Mailjet
            // veri (api/in-v3), senza credenziali ne' porta.
            // D305: lo scheme url diventa il transport grezzo
            // (getConfig pulla driver in transport): MAILJET://
            // con maiuscole salta il creator esatto registrato
            // da Mail::extend e il primo allarme lancia, come il
            // transport non esatto di D302.
            // D308: scheme e host url fusi devono dire lo
            // stesso canale: il creator ignora l'host dell'url
            // e consegna con lo scheme (api su api.mailjet.com,
            // smtp su in-v3.mailjet.com), l'altro host dichiara
            // una consegna diversa da quella effettiva.
            // scheme e' sempre settata per mailjet: il branch sopra la riempie se manca.
            $badMailjetUrl = $transport === 'mailjet' && (
                ($parts['scheme'] ?? null) !== 'mailjet'
                || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
                || $host !== ($config['scheme'] === 'smtp'
                    ? 'in-v3.mailjet.com' : 'api.mailjet.com'));
            $badUrlShape = ($urlPort !== null && ($urlPort < 1 || $urlPort > 65535))
                || $badEffectiveSmtp || $badSesUrl || $badCloudflareUrl || $badMailjetUrl
                || (\is_array($parts) && \is_string($parts['path'] ?? null) && $parts['path'] !== '' && $parts['path'] !== '/')
                || (\is_array($parts) && \is_string($parts['fragment'] ?? null) && $parts['fragment'] !== '')
                || $this->urlQueryOverridesMailer(\is_array($parts) && \is_string($parts['query'] ?? null) ? $parts['query'] : '');
            if (! $schemeOk || $badUrlCredential || $badUrlShape || $host === '' || $this->isPlaceholder($host)
                || ! $this->isExactHostname($host)
                || $this->isLocalOrNumericHost($host)
                || $this->normalizeHost($host) === 'localhost'
                || preg_match('/(^|\.)example\.(com|org|net)$/', $host) === 1
                || preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home)$/', $host) === 1
                || filter_var(trim($host, '[]'), FILTER_VALIDATE_IP) !== false) {
                return ['il mailer di produzione non consegna (url DSN del mailer scavalca transport e host dichiarati): gli allarmi di backup restano sul server'];
            }
        }

        return [];
    }

    /**
     * D270: endpoint https pubblico dichiarato (ses): scheme
     * https, host pubblico esatto, niente credenziali, query o
     * fragment che scavalcano la regione dichiarata.
     * D288: l'host deve essere l'endpoint SES della regione
     * dichiarata (email/email-fips.<regione>.amazonaws.com o
     * email.<regione>.api.aws) sulla porta 443: un altro servizio
     * amazonaws.com, un'altra regione o la 8443 non consegnano
     * all'API dichiarata.
     */
    private function isSesEndpoint(mixed $endpoint, mixed $region): bool
    {
        if (! \is_string($endpoint) || trim($endpoint) !== $endpoint
            || ! \is_string($region) || $region === '') {
            return false;
        }
        $parts = parse_url($endpoint);
        $host = \is_array($parts) && \is_string($parts['host'] ?? null)
            ? mb_strtolower(rtrim($parts['host'], '.')) : '';

        return \is_array($parts) && ($parts['scheme'] ?? null) === 'https'
            && \in_array($host, [
                'email.'.$region.'.amazonaws.com',
                'email-fips.'.$region.'.amazonaws.com',
                'email.'.$region.'.api.aws',
            ], true)
            && (! isset($parts['port']) || $parts['port'] === 443)
            && (! isset($parts['path']) || $parts['path'] === '' || $parts['path'] === '/')
            && ! isset($parts['user']) && ! isset($parts['pass'])
            && ! isset($parts['query']) && ! isset($parts['fragment']);
    }

    /** D273: fingerprint TLS smtp in forma hex sha1/sha256. */
    private function isPeerFingerprint(mixed $fingerprint): bool
    {
        if (\is_array($fingerprint)) {
            return $fingerprint !== []
                && array_filter($fingerprint, fn (mixed $voce): bool => ! $this->isPeerFingerprint($voce)) === [];
        }

        return \is_string($fingerprint)
            && preg_match('/\A(?:[0-9a-f]{40}|[0-9a-f]{64}|(?:[0-9a-f]{2}:){19}[0-9a-f]{2}|(?:[0-9a-f]{2}:){31}[0-9a-f]{2})\z/i', trim($fingerprint)) === 1;
    }

    /**
     * D277: options di trasmissione SES (SesTransport le fonde in
     * sendRawEmail): solo chiavi note con valori veri; Destinations
     * o segnaposto ridirigono o rompono l'allarme.
     */
    private function badSesOptions(mixed $options, string $transport = 'ses'): bool
    {
        if (! \is_array($options)) {
            return true;
        }
        // D280: le options si fondono nella chiamata dell'API del
        // transport: sendRawEmail (ses) e sendEmail (ses-v2) hanno
        // chiavi diverse, quelle dell'altra API AWS le valida e
        // l'allarme muore. Lista chiusa per API.
        $ammesse = $transport === 'ses-v2'
            ? ['ConfigurationSetName', 'FromEmailAddressIdentityArn',
                'FeedbackForwardingEmailAddress', 'FeedbackForwardingEmailAddressIdentityArn',
                'EmailTags', 'ListManagementOptions', 'TenantName']
            : ['ConfigurationSetName', 'FromArn', 'ReturnPathArn',
                'SourceArn', 'Tags', 'ListManagementOptions'];
        foreach ($options as $key => $value) {
            if (! \in_array($key, $ammesse, true)) {
                return true;
            }
            if ($key === 'Tags' || $key === 'EmailTags') {
                if (! \is_array($value) || $value === []) {
                    return true;
                }
                foreach ($value as $tag) {
                    if (! \is_array($tag) || $this->badCredentialValue($tag['Name'] ?? null)
                        || $this->badCredentialValue($tag['Value'] ?? null)) {
                        return true;
                    }
                }
            } elseif ($key === 'ListManagementOptions') {
                if (! \is_array($value)) {
                    return true;
                }
                $contactListName = $value['ContactListName'] ?? null;
                $topicName = $value['TopicName'] ?? null;
                if ($this->badCredentialValue($contactListName)
                    || preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', $contactListName) !== 1
                    || ($topicName !== null && ($this->badCredentialValue($topicName)
                        || preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', $topicName) !== 1))) {
                    return true;
                }
            } elseif ($this->badCredentialValue($value)) {
                return true;
            } elseif (str_ends_with((string) $key, 'Arn')
                // D285: ARN di un altro servizio o inventato:
                // AWS valida e l'allarme muore alla chiamata.
                && preg_match('/\Aarn:aws(?:-[a-z]+)?:ses:[a-z0-9-]+:[0-9]{12}:[^\s]+\z/', $value) !== 1) {
                return true;
            } elseif ($key === 'FeedbackForwardingEmailAddress'
                && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                return true;
            } elseif (\in_array($key, ['ConfigurationSetName', 'TenantName'], true)
                && preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', $value) !== 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * D273: credenziale presente ma segnaposto o non stringa.
     *
     * @phpstan-assert-if-false non-empty-string $value
     */
    private function badCredentialValue(mixed $value): bool
    {
        return ! \is_string($value) || trim($value) === '' || $this->isPlaceholder($value);
    }

    /** D314/D317/D320/D323/D326/D328/D333/D336/D340/D344/D348/D349/D353/D356/D357/D361/D365/D369/D373/D376/D379/D384: valore credenziale API, come $badApiCredential. */
    private function badApiCredentialValue(mixed $value): bool
    {
        // badCredentialValue() falsa => $value e' una stringa non vuota.
        return $this->badCredentialValue($value)
            || (! mb_check_encoding($value, 'UTF-8')
                    // La prima preg_match (charclass) e' identica in ogni riga gigante della catena:
                    // sta solo qui, ripeterla nelle righe seguenti sarebbe codice morto.
                    || preg_match('/[\s\p{Z}\p{C}\p{M}\x{115F}\x{1160}\x{FFA0}\x{3164}\x{2800}\x{00B2}\x{00B3}\x{00B9}\x{2070}-\x{209C}\x{2460}-\x{24FF}\x{0370}-\x{03FF}\x{0400}-\x{04FF}\x{0530}-\x{058F}\x{10A0}-\x{10FF}\x{2C80}-\x{2CFF}\x{13A0}-\x{13FF}\x{A4D0}-\x{A4FF}\x{16A0}-\x{16FF}\x{FF01}-\x{FF5E}\x{0660}-\x{0669}\x{06F0}-\x{06F9}\x{0966}-\x{096F}\x{09E6}-\x{09EF}\x{0BE6}-\x{0BEF}\x{0C66}-\x{0C6F}\x{0CE6}-\x{0CEF}\x{0D66}-\x{0D6F}\x{0E50}-\x{0E59}\x{0ED0}-\x{0ED9}\x{0F20}-\x{0F29}\x{1040}-\x{1049}\x{17E0}-\x{17E9}\x{1810}-\x{1819}\x{1D400}-\x{1D7FF}\x{0250}-\x{02FF}\x{1D00}-\x{1DBF}\x{2801}-\x{28FF}\x{2D30}-\x{2D7F}\x{1400}-\x{167F}\x{1F100}-\x{1F1FF}\x{2100}-\x{214F}\x{FB00}-\x{FB4F}\x{1F00}-\x{1FFF}\x{0500}-\x{052F}\x{1C80}-\x{1C8F}\x{A640}-\x{A69F}\x{A700}-\x{A71F}\x{FF61}-\x{FFDC}\x{FE50}-\x{FE6F}\x{00BC}-\x{00BE}\x{2150}-\x{215F}\x{2189}\x{2160}-\x{2188}\x{3021}-\x{3029}\x{3038}\x{3251}-\x{325F}\x{32B1}-\x{32BF}\x{1369}-\x{1371}\x{102E1}-\x{102E9}\x{10E60}-\x{10E68}\x{111E1}-\x{111E9}\x{1D360}-\x{1D368}\x{1E8C7}-\x{1E8CF}\x{1B50}-\x{1B59}\x{1BB0}-\x{1BB9}\x{1C40}-\x{1C49}\x{1C50}-\x{1C59}\x{A620}-\x{A629}\x{A8D0}-\x{A8D9}\x{A900}-\x{A909}\x{A9D0}-\x{A9D9}\x{AA50}-\x{AA59}\x{ABF0}-\x{ABF9}\x{104A0}-\x{104A9}\x{11066}-\x{1106F}\x{11136}-\x{1113F}\x{111D0}-\x{111D9}\x{116C0}-\x{116C9}\x{16A60}-\x{16A69}\x{1E950}-\x{1E959}\x{1946}-\x{194F}\x{19D0}-\x{19D9}\x{1A80}-\x{1A89}\x{1A90}-\x{1A99}\x{A9F0}-\x{A9F9}\x{110F0}-\x{110F9}\x{118E0}-\x{118E9}\x{11950}-\x{11959}\x{11DA0}-\x{11DA9}\x{11F50}-\x{11F59}\x{16AC0}-\x{16AC9}\x{1E4F0}-\x{1E4F9}\x{10D30}-\x{10D39}\x{1E2F0}-\x{1E2F9}\x{07C0}-\x{07C9}\x{0A66}-\x{0A6F}\x{0AE6}-\x{0AEF}\x{0B66}-\x{0B6F}\x{0DE6}-\x{0DEF}\x{1090}-\x{1099}\x{11450}-\x{11459}\x{114D0}-\x{114D9}\x{11650}-\x{11659}\x{11730}-\x{11739}\x{11C50}-\x{11C59}\x{112F0}-\x{112F9}\x{11D50}-\x{11D59}\x{1E140}-\x{1E149}\x{16B50}-\x{16B59}\x{16E80}-\x{16E89}\x{1D2C0}-\x{1D2C9}\x{0180}-\x{024F}\x{2C60}-\x{2C7F}\x{A720}-\x{A7FF}\x{AB30}-\x{ABBF}\x{1C90}-\x{1CBF}\x{1FBF0}-\x{1FBF9}\x{2C00}-\x{2C5F}\x{10400}-\x{104FF}\x{3200}-\x{33FF}\x{1F200}-\x{1F2FF}\x{FE10}-\x{FE1F}\x{FE30}-\x{FE4F}\x{2190}-\x{2BFF}\x{1F000}-\x{1FAFF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}\x{1E00}-\x{1EFF}\x{10780}-\x{107FF}\x{1DF00}-\x{1DFFF}\x{1E030}-\x{1E08F}\x{2D00}-\x{2D2F}\x{2010}-\x{2027}\x{2030}-\x{205F}\x{20A0}-\x{20BF}\x{0590}-\x{08FF}\x{0900}-\x{0FFF}\x{1000}-\x{109F}\x{1200}-\x{137F}\x{1680}-\x{169F}\x{1700}-\x{1AFF}\x{2E00}-\x{2FFF}\x{3000}-\x{31FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{A000}-\x{A4CF}\x{A500}-\x{A63F}\x{A6A0}-\x{A6FF}\x{A800}-\x{A8DF}\x{A900}-\x{A97F}\x{A980}-\x{A9FF}\x{AA00}-\x{AA5F}\x{AA80}-\x{AADF}\x{ABC0}-\x{ABFF}\x{AC00}-\x{D7AF}\x{F900}-\x{FAFF}\x{10000}-\x{1077F}\x{10800}-\x{10FFF}\x{11000}-\x{11FFF}\x{12000}-\x{1247F}\x{13000}-\x{1342F}\x{14400}-\x{1467F}\x{16800}-\x{16FFF}\x{16FE0}-\x{16FFF}\x{18800}-\x{18DFF}\x{1AFF0}-\x{1BFFF}\x{1D000}-\x{1D3FF}\x{1D800}-\x{1DAAF}\x{20000}-\x{2FA1F}\x{00A1}-\x{00BF}\x{1100}-\x{11FF}\x{1B00}-\x{1C7F}\x{2F00}-\x{2FFF}\x{AA60}-\x{AA7F}\x{AAE0}-\x{AB2F}\x{12480}-\x{12FFF}\x{13430}-\x{143FF}\x{14680}-\x{167FF}\x{17000}-\x{187FF}\x{18E00}-\x{1AFFF}\x{1C000}-\x{1CFFF}\x{1DB00}-\x{1DCFF}\x{1E000}-\x{1E02F}\x{1E100}-\x{1EFFF}\x{1FC00}-\x{1FFFF}\x{2FA20}-\x{323AF}\x{1380}-\x{139F}\x{1CC0}-\x{1CFF}\x{20C0}-\x{20CF}\x{218A}-\x{218B}\x{2D80}-\x{2DDF}\x{4DC0}-\x{4DFF}\x{A8E0}-\x{A8FF}\x{D7B0}-\x{D7FF}\x{FF5F}-\x{FF60}\x{FFE0}-\x{FFEE}\x{FFFC}-\x{FFFD}\x{1FB00}-\x{1FBFF}零〇一二三四五六七八九十壹貳贰叁肆伍陸陆柒捌玖拾]/u', $value) === 1 || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|locals|parameters|variables|workspace|globals|input|attributes|properties|storage|database|cache|queue|backup|service|account|customer|vendor|partner|integration|webhook)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|retrievesecret|loadcredential|readsecret|fetchcredential|resolvecredential|getcredential|credentialvalue|tokenvalue|apikey|authtoken|bearertoken|privatekey|signingkey|encryptionkey|masterkey|accesskey|clientsecret|appsecret|sharedsecret|sessionsecret|jwtsecret|oauthtoken|smtppassword|mailpassword|backupkey|storagekey|serviceaccount|keyvault|secretmanager|parameterstore|decryptsecret|revealsecret)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site|globalThis|args|opts|cfg|conf|creds|customer|team|group|role|policy|region|cluster|namespace|model|record|field|table|schema|index|view|filter|search|page)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|retrievekey|obtaintoken|secretstring|tokenstring|keystring|passwordstring|authstring|bearervalue|sessiontoken|csrftoken|idtoken|accesskey|secretkey|clientid|appkey|consumerkey|privatetoken|publictoken|authtoken|authkey|apitoken|sessionkey|cookievalue|headervalue)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A(?:[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]|--[A-Za-z0-9_.]+--|\/\/[A-Za-z0-9_.]+\/\/)\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|jerseytoken|jerseykey|jerseypassword|jerseycredential|jerseyauth|jerseysession|jerseycookie|jerseyenv|jerseyconfig|jerseyvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|crepetoken|crepekey|crepepassword|crepecredential|crepeauth|crepesession|crepecookie|crepeenv|crepeconfig|crepevault|georgettetoken|georgettekey|georgettepassword|georgettecredential|georgetteauth|georgettesession|georgettecookie|georgetteenv|georgetteconfig|georgettevault|jacquardtoken|jacquardkey|jacquardpassword|jacquardcredential|jacquardauth|jacquardsession|jacquardcookie|jacquardenv|jacquardconfig|jacquardvault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    // D533: funzioni lawrencium/rutherfordium/dubnium/seaborgium/bohrium/hassium/meitnerium/darmstadtium/roentgenium/copernicium fattorizzate, regex separata per il limite PCRE.
                    || preg_match('/(?:rutherfordium|darmstadtium|roentgenium|copernicium|lawrencium|seaborgium|meitnerium|dubnium|bohrium|hassium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $value) === 1
                    // D537: funzioni nihonium/flerovium/moscovium/livermorium/tennessine/oganesson fattorizzate, regex separata per il limite PCRE.
                    || preg_match('/(?:livermorium|tennessine|flerovium|moscovium|oganesson|nihonium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $value) === 1
                    // D544: funzioni feldspar/pyrite/galena/hematite/magnetite/fluorite fattorizzate, regex separata per il limite PCRE.
                    || preg_match('/(?:magnetite|hematite|fluorite|feldspar|pyrite|galena)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $value) === 1
                    // D547: funzioni azurite/malachite/sodalite/lazurite/apatite/titanite fattorizzate, regex separata per il limite PCRE.
                    // D550: funzioni topaz/garnet/jasper/onyx/agate/opal fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:malachite|sodalite|lazurite|titanite|azurite|apatite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    || preg_match('/(?:jasper|garnet|topaz|agate|onyx|opal)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D555: funzioni calcite/dolomite/gypsum/barite/celestine/spinel fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:celestine|dolomite|calcite|barite|gypsum|spinel)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D558: funzioni siderite/rhodochrosite/smithsonite/witherite/strontianite/aragonite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:rhodochrosite|strontianite|smithsonite|witherite|aragonite|siderite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D562: funzioni chalcopyrite/bornite/covellite/chalcocite/cuprite/tenorite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:chalcopyrite|chalcocite|covellite|tenorite|cuprite|bornite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D564: funzioni sphalerite/cassiterite/wolframite/scheelite/limonite/goethite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:cassiterite|sphalerite|wolframite|scheelite|limonite|goethite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D567: funzioni arsenopyrite/pyrrhotite/marcasite/cryolite/sylvite/halite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:arsenopyrite|pyrrhotite|marcasite|cryolite|sylvite|halite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D570: funzioni pyrolusite/manganite/braunite/hausmannite/rhodonite/tephroite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:hausmannite|pyrolusite|manganite|rhodonite|tephroite|braunite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D572: funzioni cryptomelane/hollandite/coronadite/romanechite/todorokite/birnessite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:cryptomelane|romanechite|coronadite|todorokite|birnessite|hollandite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D575: funzioni groutite/feitknechtite/jacobsite/galaxite/crednerite/bixbyite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:feitknechtite|crednerite|jacobsite|galaxite|bixbyite|groutite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\(/iu', $value) === 1
                    // D578: funzioni ramsdellite/nsutite/lithiophorite/manganosite/chalcophanite/aurorite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:lithiophorite|chalcophanite|ramsdellite|manganosite|aurorite|nsutite)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\\(/iu', $value) === 1
                    // D581: funzioni brookite/anatase/rutile/monazite/xenotime/bastnasite fattorizzate, regex separata per il limite PCRE, lunghe prime.
                    || preg_match('/(?:bastnasite|brookite|xenotime|monazite|anatase|rutile)(?:credential|password|session|cookie|config|token|vault|auth|env|key)\\(/iu', $value) === 1
                    // D541: funzioni beryl/citrine/peridot/turquoise/amethyst/emerald fattorizzate, regex separata per il limite PCRE.
                    || preg_match('/(?:turquoise|amethyst|peridot|citrine|emerald|beryl)(?:token|key|password|credential|auth|session|cookie|env|config|vault)\(/iu', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|(?:denim|velour|chenille|boucle|tartan|herringbone|houndstooth|pinstripe|chambray|voile)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:ottoman|linen|hemp|jute|ramie|alpaca|mohair|angora|cashmere|merino)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:sapphire|garnet|jasper|quartz|topaz|coral|pearl|opal|onyx|ruby)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:obsidian|granite|basalt|marble|ivory|lapis|slate|flint|pumice|jade)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:palladium|iridium|osmium|rhodium|ruthenium|hafnium|tantalum|niobium|vanadium|molybdenum)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:tungsten|zirconium|titanium|chromium|manganese|cobalt|nickel|copper|zinc|cadmium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:californium|einsteinium|mendelevium|neptunium|plutonium|americium|berkelium|nobelium|fermium|curium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:protactinium|polonium|astatine|francium|actinium|bismuth|thorium|uranium|radium|radon)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:taffeta|shantung|dupioni|habotai|charmeuse|faille|bengaline|grosgrain|moire|sateen)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|user|org|workspace|project|service|api|mail|smtp|backup|database|db|cache|queue|storage|disk|connection|secret|key|password|credential|server|host|domain|site)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|getkey|fetchkey|loadkey|resolvekey|readkey|secretfor|tokenfor|keyfor|credentialfor|configvalue|settingvalue|optionvalue|decryptstring|reveal|unwrap|envor|gettoken|fetchtoken|loadtoken|resolvetoken|readtoken|apikey|getapikey|keyvalue|tokenvalue|passwordvalue|credentialvalue|authvalue|accesstoken|bearertoken|refreshtoken|signingkey|encryptionkey|masterkey|privatekey|publickey|obtainkey|retrievetoken|readenv|loadenv|fetchenv|vaultvalue|keyref|tokenref|credentialref|passwordref|apptoken|clienttoken|serverkey|privatetoken|sharedkey|sessionkey|jwtkey|smtpkey|mailkey|servicekey|accountkey|tenantkey|customerkey|vendorkey|partnerkey|envvar|envget|processenv|osenviron|configget|settingsget|vaultget|secretstore|keystore|credentialstore|tokenstore|passwordstore|authstore|sessionstore|cookiestore|envlookup|secretlookup|keylookup|tokenlookup|credentiallookup|passwordlookup|vaultlookup|configlookup|envfetch|envread|envload|secretget|tokenget|keyget|passwordget|credentialget|authget|sessionget|cookieget|envstore|configstore|settingsstore|vaultstore|secretfetch|tokenfetch|keyfetch|credentialfetch|passwordfetch|vaultfetch|configfetch|secretread|tokenread|keyread|credentialread|passwordread|vaultread|configread|secretload|tokenload|keyload|credentialload|passwordload|vaultload|configload|secretresolve|tokenresolve|keyresolve|passwordresolve|credentialresolve|authresolve|sessionresolve|cookieresolve|envresolve|configresolve|settingsresolve|vaultresolve|secretretrieve|tokenretrieve|keyretrieve|passwordretrieve|credentialretrieve|vaultretrieve|configretrieve|secretobtain|tokenobtain|keyobtain|passwordobtain|credentialobtain|getpassword|getauth|getsession|getcookie|getsettings|getvault|fetchpassword|fetchauth|fetchsession|fetchcookie|fetchconfig|fetchvault|readpassword|readcredential|readauth|readsession|readcookie|readconfig|readvault|loadpassword|loadauth|loadsession|loadcookie|loadconfig|loadvault|storetoken|storekey|storepassword|storecredential|storeauth|storesession|storecookie|storeenv|storeconfig|storevault|lookuptoken|lookupkey|lookuppassword|lookupcredential|lookupauth|lookupsession|lookupcookie|lookupenv|lookupconfig|lookupvault|resolvepassword|resolveauth|resolvesession|resolvecookie|resolveenv|resolveconfig|resolvevault|retrievepassword|retrievecredential|retrieveauth|retrievesession|retrievecookie|retrieveenv|retrieveconfig|retrievevault|obtainpassword|obtaincredential|obtainauth|obtainsession|obtaincookie|obtainenv|obtainconfig|obtainvault|providetoken|providekey|providepassword|providecredential|provideauth|providesession|providecookie|provideenv|provideconfig|providevault|issuetoken|issuekey|issuepassword|issuecredential|issueauth|issuesession|issuecookie|issueenv|issueconfig|issuevault|generatetoken|generatekey|generatepassword|generatecredential|generateauth|generatesession|generatecookie|generateenv|generateconfig|generatevault|createtoken|createkey|createpassword|createcredential|createauth|createsession|createcookie|createenv|createconfig|createvault|findtoken|findkey|findpassword|findcredential|findauth|findsession|findcookie|findenv|findconfig|findvault|searchtoken|searchkey|searchpassword|searchcredential|searchauth|searchsession|searchcookie|searchenv|searchconfig|searchvault|pulltoken|pullkey|pullpassword|pullcredential|pullauth|pullsession|pullcookie|pullenv|pullconfig|pullvault|importtoken|importkey|importpassword|importcredential|importauth|importsession|importcookie|importenv|importconfig|importvault|exporttoken|exportkey|exportpassword|exportcredential|exportauth|exportsession|exportcookie|exportenv|exportconfig|exportvault|picktoken|pickkey|pickpassword|pickcredential|pickauth|picksession|pickcookie|pickenv|pickconfig|pickvault|choosetoken|choosekey|choosepassword|choosecredential|chooseauth|choosesession|choosecookie|chooseenv|chooseconfig|choosevault|selecttoken|selectkey|selectpassword|selectcredential|selectauth|selectsession|selectcookie|selectenv|selectconfig|selectvault|taketoken|takekey|takepassword|takecredential|takeauth|takesession|takecookie|takeenv|takeconfig|takevault|grabtoken|grabkey|grabpassword|grabcredential|grabauth|grabsession|grabcookie|grabenv|grabconfig|grabvault|collecttoken|collectkey|collectpassword|collectcredential|collectauth|collectsession|collectcookie|collectenv|collectconfig|collectvault|hunttoken|huntkey|huntpassword|huntcredential|huntauth|huntsession|huntcookie|huntenv|huntconfig|huntvault|seektoken|seekkey|seekpassword|seekcredential|seekauth|seeksession|seekcookie|seekenv|seekconfig|seekvault|scantoken|scankey|scanpassword|scancredential|scanauth|scansession|scancookie|scanenv|scanconfig|scanvault|gathertoken|gatherkey|gatherpassword|gathercredential|gatherauth|gathersession|gathercookie|gatherenv|gatherconfig|gathervault|harvesttoken|harvestkey|harvestpassword|harvestcredential|harvestauth|harvestsession|harvestcookie|harvestenv|harvestconfig|harvestvault|minetoken|minekey|minepassword|minecredential|mineauth|minesession|minecookie|mineenv|mineconfig|minevault|assembletoken|assemblekey|assemblepassword|assemblecredential|assembleauth|assemblesession|assemblecookie|assembleenv|assembleconfig|assemblevault|compiletoken|compilekey|compilepassword|compilecredential|compileauth|compilesession|compilecookie|compileenv|compileconfig|compilevault|composetoken|composekey|composepassword|composecredential|composeauth|composesession|composecookie|composeenv|composeconfig|composevault|buildtoken|buildkey|buildpassword|buildcredential|buildauth|buildsession|buildcookie|buildenv|buildconfig|buildvault|acquiretoken|acquirekey|acquirepassword|acquirecredential|acquireauth|acquiresession|acquirecookie|acquireenv|acquireconfig|acquirevault|procuretoken|procurekey|procurepassword|procurecredential|procureauth|procuresession|procurecookie|procureenv|procureconfig|procurevault|derivetoken|derivekey|derivepassword|derivecredential|deriveauth|derivesession|derivecookie|deriveenv|deriveconfig|derivevault|tracetoken|tracekey|tracepassword|tracecredential|traceauth|tracesession|tracecookie|traceenv|traceconfig|tracevault|tracktoken|trackkey|trackpassword|trackcredential|trackauth|tracksession|trackcookie|trackenv|trackconfig|trackvault|chasetoken|chasekey|chasepassword|chasecredential|chaseauth|chasesession|chasecookie|chaseenv|chaseconfig|chasevault|capturetoken|capturekey|capturepassword|capturecredential|captureauth|capturesession|capturecookie|captureenv|captureconfig|capturevault|seizetoken|seizekey|seizepassword|seizecredential|seizeauth|seizesession|seizecookie|seizeenv|seizeconfig|seizevault|demandtoken|demandkey|demandpassword|demandcredential|demandauth|demandsession|demandcookie|demandenv|demandconfig|demandvault|invoketoken|invokekey|invokepassword|invokecredential|invokeauth|invokesession|invokecookie|invokeenv|invokeconfig|invokevault|summontoken|summonkey|summonpassword|summoncredential|summonauth|summonsession|summoncookie|summonenv|summonconfig|summonvault|extracttoken|extractkey|extractpassword|extractcredential|extractauth|extractsession|extractcookie|extractenv|extractconfig|extractvault|requesttoken|requestkey|requestpassword|requestcredential|requestauth|requestsession|requestcookie|requestenv|requestconfig|requestvault|borrowtoken|borrowkey|borrowpassword|borrowcredential|borrowauth|borrowsession|borrowcookie|borrowenv|borrowconfig|borrowvault|lifttoken|liftkey|liftpassword|liftcredential|liftauth|liftsession|liftcookie|liftenv|liftconfig|liftvault|stealtoken|stealkey|stealpassword|stealcredential|stealauth|stealsession|stealcookie|stealenv|stealconfig|stealvault|maketoken|makekey|makepassword|makecredential|makeauth|makesession|makecookie|makeenv|makeconfig|makevault|producetoken|producekey|producepassword|producecredential|produceauth|producesession|producecookie|produceenv|produceconfig|producevault|supplytoken|supplykey|supplypassword|supplycredential|supplyauth|supplysession|supplycookie|supplyenv|supplyconfig|supplyvault|delivertoken|deliverkey|deliverpassword|delivercredential|deliverauth|deliversession|delivercookie|deliverenv|deliverconfig|delivervault|conjuretoken|conjurekey|conjurepassword|conjurecredential|conjureauth|conjuresession|conjurecookie|conjureenv|conjureconfig|conjurevault|forgetoken|forgekey|forgepassword|forgecredential|forgeauth|forgesession|forgecookie|forgeenv|forgeconfig|forgevault|minttoken|mintkey|mintpassword|mintcredential|mintauth|mintsession|mintcookie|mintenv|mintconfig|mintvault|crafttoken|craftkey|craftpassword|craftcredential|craftauth|craftsession|craftcookie|craftenv|craftconfig|craftvault|fashiontoken|fashionkey|fashionpassword|fashioncredential|fashionauth|fashionsession|fashioncookie|fashionenv|fashionconfig|fashionvault|devisetoken|devisekey|devisepassword|devisecredential|deviseauth|devisesession|devisecookie|deviseenv|deviseconfig|devisevault|inventtoken|inventkey|inventpassword|inventcredential|inventauth|inventsession|inventcookie|inventenv|inventconfig|inventvault|concocttoken|concoctkey|concoctpassword|concoctcredential|concoctauth|concoctsession|concoctcookie|concoctenv|concoctconfig|concoctvault|fabricatetoken|fabricatekey|fabricatepassword|fabricatecredential|fabricateauth|fabricatesession|fabricatecookie|fabricateenv|fabricateconfig|fabricatevault|brewtoken|brewkey|brewpassword|brewcredential|brewauth|brewsession|brewcookie|brewenv|brewconfig|brewvault|evoketoken|evokekey|evokepassword|evokecredential|evokeauth|evokesession|evokecookie|evokeenv|evokeconfig|evokevault|manifesttoken|manifestkey|manifestpassword|manifestcredential|manifestauth|manifestsession|manifestcookie|manifestenv|manifestconfig|manifestvault|materializetoken|materializekey|materializepassword|materializecredential|materializeauth|materializesession|materializecookie|materializeenv|materializeconfig|materializevault|spawntoken|spawnkey|spawnpassword|spawncredential|spawnauth|spawnsession|spawncookie|spawnenv|spawnconfig|spawnvault|cointoken|coinkey|coinpassword|coincredential|coinauth|coinsession|coincookie|coinenv|coinconfig|coinvault|weavetoken|weavekey|weavepassword|weavecredential|weaveauth|weavesession|weavecookie|weaveenv|weaveconfig|weavevault|sculpttoken|sculptkey|sculptpassword|sculptcredential|sculptauth|sculptsession|sculptcookie|sculptenv|sculptconfig|sculptvault|mouldtoken|mouldkey|mouldpassword|mouldcredential|mouldauth|mouldsession|mouldcookie|mouldenv|mouldconfig|mouldvault|distilltoken|distillkey|distillpassword|distillcredential|distillauth|distillsession|distillcookie|distillenv|distillconfig|distillvault|hatchtoken|hatchkey|hatchpassword|hatchcredential|hatchauth|hatchsession|hatchcookie|hatchenv|hatchconfig|hatchvault|channeltoken|channelkey|channelpassword|channelcredential|channelauth|channelsession|channelcookie|channelenv|channelconfig|channelvault|constructtoken|constructkey|constructpassword|constructcredential|constructauth|constructsession|constructcookie|constructenv|constructconfig|constructvault|designtoken|designkey|designpassword|designcredential|designauth|designsession|designcookie|designenv|designconfig|designvault|engineertoken|engineerkey|engineerpassword|engineercredential|engineerauth|engineersession|engineercookie|engineerenv|engineerconfig|engineervault|formulatetoken|formulatekey|formulatepassword|formulatecredential|formulateauth|formulatesession|formulatecookie|formulateenv|formulateconfig|formulatevault|synthesizetoken|synthesizekey|synthesizepassword|synthesizecredential|synthesizeauth|synthesizesession|synthesizecookie|synthesizeenv|synthesizeconfig|synthesizevault|casttoken|castkey|castpassword|castcredential|castauth|castsession|castcookie|castenv|castconfig|castvault|stamptoken|stampkey|stamppassword|stampcredential|stampauth|stampsession|stampcookie|stampenv|stampconfig|stampvault|rendertoken|renderkey|renderpassword|rendercredential|renderauth|rendersession|rendercookie|renderenv|renderconfig|rendervault|yieldtoken|yieldkey|yieldpassword|yieldcredential|yieldauth|yieldsession|yieldcookie|yieldenv|yieldconfig|yieldvault|developtoken|developkey|developpassword|developcredential|developauth|developsession|developcookie|developenv|developconfig|developvault|originatetoken|originatekey|originatepassword|originatecredential|originateauth|originatesession|originatecookie|originateenv|originateconfig|originatevault|envisiontoken|envisionkey|envisionpassword|envisioncredential|envisionauth|envisionsession|envisioncookie|envisionenv|envisionconfig|envisionvault|imaginetoken|imaginekey|imaginepassword|imaginecredential|imagineauth|imaginesession|imaginecookie|imagineenv|imagineconfig|imaginevault|dreamtoken|dreamkey|dreampassword|dreamcredential|dreamauth|dreamsession|dreamcookie|dreamenv|dreamconfig|dreamvault|calltoken|callkey|callpassword|callcredential|callauth|callsession|callcookie|callenv|callconfig|callvault|raisetoken|raisekey|raisepassword|raisecredential|raiseauth|raisesession|raisecookie|raiseenv|raiseconfig|raisevault|drawtoken|drawkey|drawpassword|drawcredential|drawauth|drawsession|drawcookie|drawenv|drawconfig|drawvault|appointtoken|appointkey|appointpassword|appointcredential|appointauth|appointsession|appointcookie|appointenv|appointconfig|appointvault|nominatetoken|nominatekey|nominatepassword|nominatecredential|nominateauth|nominatesession|nominatecookie|nominateenv|nominateconfig|nominatevault|shapetoken|shapekey|shapepassword|shapecredential|shapeauth|shapesession|shapecookie|shapeenv|shapeconfig|shapevault|moldtoken|moldkey|moldpassword|moldcredential|moldauth|moldsession|moldcookie|moldenv|moldconfig|moldvault|frametoken|framekey|framepassword|framecredential|frameauth|framesession|framecookie|frameenv|frameconfig|framevault|conceivetoken|conceivekey|conceivepassword|conceivecredential|conceiveauth|conceivesession|conceivecookie|conceiveenv|conceiveconfig|conceivevault|contrivetoken|contrivekey|contrivepassword|contrivecredential|contriveauth|contrivesession|contrivecookie|contriveenv|contriveconfig|contrivevault|manufacturetoken|manufacturekey|manufacturepassword|manufacturecredential|manufactureauth|manufacturesession|manufacturecookie|manufactureenv|manufactureconfig|manufacturevault|erecttoken|erectkey|erectpassword|erectcredential|erectauth|erectsession|erectcookie|erectenv|erectconfig|erectvault|carvetoken|carvekey|carvepassword|carvecredential|carveauth|carvesession|carvecookie|carveenv|carveconfig|carvevault|chiseltoken|chiselkey|chiselpassword|chiselcredential|chiselauth|chiselsession|chiselcookie|chiselenv|chiselconfig|chiselvault|modeltoken|modelkey|modelpassword|modelcredential|modelauth|modelsession|modelcookie|modelenv|modelconfig|modelvault|printtoken|printkey|printpassword|printcredential|printauth|printsession|printcookie|printenv|printconfig|printvault|knittoken|knitkey|knitpassword|knitcredential|knitauth|knitsession|knitcookie|knitenv|knitconfig|knitvault|sewtoken|sewkey|sewpassword|sewcredential|sewauth|sewsession|sewcookie|sewenv|sewconfig|sewvault|stitchtoken|stitchkey|stitchpassword|stitchcredential|stitchauth|stitchsession|stitchcookie|stitchenv|stitchconfig|stitchvault|drafttoken|draftkey|draftpassword|draftcredential|draftauth|draftsession|draftcookie|draftenv|draftconfig|draftvault|sketchtoken|sketchkey|sketchpassword|sketchcredential|sketchauth|sketchsession|sketchcookie|sketchenv|sketchconfig|sketchvault|painttoken|paintkey|paintpassword|paintcredential|paintauth|paintsession|paintcookie|paintenv|paintconfig|paintvault|writetoken|writekey|writepassword|writecredential|writeauth|writesession|writecookie|writeenv|writeconfig|writevault|authortoken|authorkey|authorpassword|authorcredential|authorauth|authorsession|authorcookie|authorenv|authorconfig|authorvault|formtoken|formkey|formpassword|formcredential|formauth|formsession|formcookie|formenv|formconfig|formvault|whittletoken|whittlekey|whittlepassword|whittlecredential|whittleauth|whittlesession|whittlecookie|whittleenv|whittleconfig|whittlevault|engravetoken|engravekey|engravepassword|engravecredential|engraveauth|engravesession|engravecookie|engraveenv|engraveconfig|engravevault|embosstoken|embosskey|embosspassword|embosscredential|embossauth|embosssession|embosscookie|embossenv|embossconfig|embossvault|imprinttoken|imprintkey|imprintpassword|imprintcredential|imprintauth|imprintsession|imprintcookie|imprintenv|imprintconfig|imprintvault|inscribetoken|inscribekey|inscribepassword|inscribecredential|inscribeauth|inscribesession|inscribecookie|inscribeenv|inscribeconfig|inscribevault|embroidertoken|embroiderkey|embroiderpassword|embroidercredential|embroiderauth|embroidersession|embroidercookie|embroiderenv|embroiderconfig|embroidervault|crochettoken|crochetkey|crochetpassword|crochetcredential|crochetauth|crochetsession|crochetcookie|crochetenv|crochetconfig|crochetvault|quilttoken|quiltkey|quiltpassword|quiltcredential|quiltauth|quiltsession|quiltcookie|quiltenv|quiltconfig|quiltvault|spintoken|spinkey|spinpassword|spincredential|spinauth|spinsession|spincookie|spinenv|spinconfig|spinvault|braidtoken|braidkey|braidpassword|braidcredential|braidauth|braidsession|braidcookie|braidenv|braidconfig|braidvault|plaittoken|plaitkey|plaitpassword|plaitcredential|plaitauth|plaitsession|plaitcookie|plaitenv|plaitconfig|plaitvault|twisttoken|twistkey|twistpassword|twistcredential|twistauth|twistsession|twistcookie|twistenv|twistconfig|twistvault|coiltoken|coilkey|coilpassword|coilcredential|coilauth|coilsession|coilcookie|coilenv|coilconfig|coilvault|looptoken|loopkey|looppassword|loopcredential|loopauth|loopsession|loopcookie|loopenv|loopconfig|loopvault|knottoken|knotkey|knotpassword|knotcredential|knotauth|knotsession|knotcookie|knotenv|knotconfig|knotvault|bindtoken|bindkey|bindpassword|bindcredential|bindauth|bindsession|bindcookie|bindenv|bindconfig|bindvault|wraptoken|wrapkey|wrappassword|wrapcredential|wrapauth|wrapsession|wrapcookie|wrapenv|wrapconfig|wrapvault|foldtoken|foldkey|foldpassword|foldcredential|foldauth|foldsession|foldcookie|foldenv|foldconfig|foldvault|pleattoken|pleatkey|pleatpassword|pleatcredential|pleatauth|pleatsession|pleatcookie|pleatenv|pleatconfig|pleatvault|tucktoken|tuckkey|tuckpassword|tuckcredential|tuckauth|tucksession|tuckcookie|tuckenv|tuckconfig|tuckvault|seamtoken|seamkey|seampassword|seamcredential|seamauth|seamsession|seamcookie|seamenv|seamconfig|seamvault|ruffletoken|rufflekey|rufflepassword|rufflecredential|ruffleauth|rufflesession|rufflecookie|ruffleenv|ruffleconfig|rufflevault|shirrtoken|shirrkey|shirrpassword|shirrcredential|shirrauth|shirrsession|shirrcookie|shirrenv|shirrconfig|shirrvault|smocktoken|smockkey|smockpassword|smockcredential|smockauth|smocksession|smockcookie|smockenv|smockconfig|smockvault|appliquetoken|appliquekey|appliquepassword|appliquecredential|appliqueauth|appliquesession|appliquecookie|appliqueenv|appliqueconfig|appliquevault|sequintoken|sequinkey|sequinpassword|sequincredential|sequinauth|sequinsession|sequincookie|sequinenv|sequinconfig|sequinvault|fringetoken|fringekey|fringepassword|fringecredential|fringeauth|fringesession|fringecookie|fringeenv|fringeconfig|fringevault|tasseltoken|tasselkey|tasselpassword|tasselcredential|tasselauth|tasselsession|tasselcookie|tasselenv|tasselconfig|tasselvault|loomtoken|loomkey|loompassword|loomcredential|loomauth|loomsession|loomcookie|loomenv|loomconfig|loomvault|shuttletoken|shuttlekey|shuttlepassword|shuttlecredential|shuttleauth|shuttlesession|shuttlecookie|shuttleenv|shuttleconfig|shuttlevault|bastetoken|bastekey|bastepassword|bastecredential|basteauth|bastesession|bastecookie|basteenv|basteconfig|bastevault|sergetoken|sergekey|sergepassword|sergecredential|sergeauth|sergesession|sergecookie|sergeenv|sergeconfig|sergevault|twilltoken|twillkey|twillpassword|twillcredential|twillauth|twillsession|twillcookie|twillenv|twillconfig|twillvault|chiffontoken|chiffonkey|chiffonpassword|chiffoncredential|chiffonauth|chiffonsession|chiffoncookie|chiffonenv|chiffonconfig|chiffonvault|organzatoken|organzakey|organzapassword|organzacredential|organzaauth|organzasession|organzacookie|organzaenv|organzaconfig|organzavault|tulletoken|tullekey|tullepassword|tullecredential|tulleauth|tullesession|tullecookie|tulleenv|tulleconfig|tullevault|satintoken|satinkey|satinpassword|satincredential|satinauth|satinsession|satincookie|satinenv|satinconfig|satinvault|velvettoken|velvetkey|velvetpassword|velvetcredential|velvetauth|velvetsession|velvetcookie|velvetenv|velvetconfig|velvetvault|brocadetoken|brocadekey|brocadepassword|brocadecredential|brocadeauth|brocadesession|brocadecookie|brocadeenv|brocadeconfig|brocadevault|damasktoken|damaskkey|damaskpassword|damaskcredential|damaskauth|damasksession|damaskcookie|damaskenv|damaskconfig|damaskvault|(?:denim|velour|chenille|boucle|tartan|herringbone|houndstooth|pinstripe|chambray|voile)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:ottoman|linen|hemp|jute|ramie|alpaca|mohair|angora|cashmere|merino)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:sapphire|garnet|jasper|quartz|topaz|coral|pearl|opal|onyx|ruby)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:obsidian|granite|basalt|marble|ivory|lapis|slate|flint|pumice|jade)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:palladium|iridium|osmium|rhodium|ruthenium|hafnium|tantalum|niobium|vanadium|molybdenum)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:tungsten|zirconium|titanium|chromium|manganese|cobalt|nickel|copper|zinc|cadmium)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:protactinium|polonium|astatine|francium|actinium|bismuth|thorium|uranium|radium|radon)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|(?:taffeta|shantung|dupioni|habotai|charmeuse|faille|bengaline|grosgrain|moire|sateen)(?:token|key|password|credential|auth|session|cookie|env|config|vault)|cambrictoken|cambrickey|cambricpassword|cambriccredential|cambricauth|cambricsession|cambriccookie|cambricenv|cambricconfig|cambricvault|muslintoken|muslinkey|muslinpassword|muslincredential|muslinauth|muslinsession|muslincookie|muslinenv|muslinconfig|muslinvault|poplintoken|poplinkey|poplinpassword|poplincredential|poplinauth|poplinsession|poplincookie|poplinenv|poplinconfig|poplinvault|ginghamtoken|ginghamkey|ginghampassword|ginghamcredential|ginghamauth|ginghamsession|ginghamcookie|ginghamenv|ginghamconfig|ginghamvault|madrastoken|madraskey|madraspassword|madrascredential|madrasauth|madrassession|madrascookie|madrasenv|madrasconfig|madrasvault|flanneltoken|flannelkey|flannelpassword|flannelcredential|flannelauth|flannelsession|flannelcookie|flannelenv|flannelconfig|flannelvault|tweedtoken|tweedkey|tweedpassword|tweedcredential|tweedauth|tweedsession|tweedcookie|tweedenv|tweedconfig|tweedvault|corduroytoken|corduroykey|corduroypassword|corduroycredential|corduroyauth|corduroysession|corduroycookie|corduroyenv|corduroyconfig|corduroyvault|seersuckertoken|seersuckerkey|seersuckerpassword|seersuckercredential|seersuckerauth|seersuckersession|seersuckercookie|seersuckerenv|seersuckerconfig|seersuckervault|gabardinetoken|gabardinekey|gabardinepassword|gabardinecredential|gabardineauth|gabardinesession|gabardinecookie|gabardineenv|gabardineconfig|gabardinevault|patchtoken|patchkey|patchpassword|patchcredential|patchauth|patchsession|patchcookie|patchenv|patchconfig|patchvault|mendtoken|mendkey|mendpassword|mendcredential|mendauth|mendsession|mendcookie|mendenv|mendconfig|mendvault|darntoken|darnkey|darnpassword|darncredential|darnauth|darnsession|darncookie|darnenv|darnconfig|darnvault|lacetoken|lacekey|lacepassword|lacecredential|laceauth|lacesession|lacecookie|laceenv|laceconfig|lacevault|beadtoken|beadkey|beadpassword|beadcredential|beadauth|beadsession|beadcookie|beadenv|beadconfig|beadvault|glazetoken|glazekey|glazepassword|glazecredential|glazeauth|glazesession|glazecookie|glazeenv|glazeconfig|glazevault|hammertoken|hammerkey|hammerpassword|hammercredential|hammerauth|hammersession|hammercookie|hammerenv|hammerconfig|hammervault|weldtoken|weldkey|weldpassword|weldcredential|weldauth|weldsession|weldcookie|weldenv|weldconfig|weldvault|soldertoken|solderkey|solderpassword|soldercredential|solderauth|soldersession|soldercookie|solderenv|solderconfig|soldervault|rivettoken|rivetkey|rivetpassword|rivetcredential|rivetauth|rivetsession|rivetcookie|rivetenv|rivetconfig|rivetvault)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\A[_.\/-][A-Za-z_][A-Za-z0-9_.-]*[_.\/-]\z|\[[a-z_][a-z0-9_]*\]/', $value) === 1
                    || preg_match('/\\\\[nNuUxX]\{|\\\\[xX][0-9a-fA-F]{2}|\\\\o\{|\\\\u[0-9a-fA-F]{4}|&#[xX]?[0-9a-fA-F]+;|&[A-Za-z][A-Za-z0-9]+;|%u[0-9a-fA-F]{4}|%[0-9a-fA-F]{2}|[uU]\+[0-9a-fA-F]{4,6}|\\\\U[0-9a-fA-F]{8}|\\\\[0-7]{3}|\\\\o[0-7]{2,3}|\\\\[0-9a-fA-F]{2,6}|&#[xX]?[0-9a-fA-F]+|&(?:minus|hyphen|ndash|mdash|dash|lowbar|underscore|sol|bsol|period|comma|colon|semi|plus|equals|quest|excl|num|percnt|ast|lpar|rpar|lsqb|rsqb|lcub|rcub|verbar|tilde|circ|grave|apos|quot|amp|lt|gt|commat|dollar|copy|reg|trade|hellip)|\\\\[nrtbfvea\/]|\\\\[-_.,:;+*=?!#%@$&()\[\]{}|~^`\'"\\\\]|&(?:AMP|COPY|GT|LT|QUOT|REG|Aacute|aacute|Acirc|acirc|acute|AElig|aelig|Agrave|agrave|Aring|aring|Atilde|atilde|Auml|auml|brvbar|Ccedil|ccedil|cedil|cent|curren|deg|divide|Eacute|eacute|Ecirc|ecirc|Egrave|egrave|ETH|eth|Euml|euml|frac12|frac14|frac34|Iacute|iacute|Icirc|icirc|Igrave|igrave|iexcl|Iuml|iuml|laquo|macr|micro|middot|nbsp|not|Ntilde|ntilde|Oacute|oacute|Ocirc|ocirc|Ograve|ograve|ordf|ordm|Oslash|oslash|Otilde|otilde|Ouml|ouml|para|plusmn|pound|raquo|sect|shy|sup1|sup2|sup3|szlig|THORN|thorn|times|Uacute|uacute|Ucirc|ucirc|Ugrave|ugrave|uml|Uuml|uuml|Yacute|yacute|yen|yuml)|=[0-9a-fA-F]{2}|\\\\0(?![0-9])|\\\\c[A-Za-z]|\+[A-Za-z0-9+\/]{2,}-|\\\\[A-Za-z]|\\\\[1-9](?![0-9])|0[xX][0-9a-fA-F]{2}|0[oO][0-7]{2}|0[bB][01]{2,}|%[uU]\+[0-9a-fA-F]{4}|[xX][nN]--|=\?[^?]+\?[BbQq]\?[^?]*\?=|\^[A-Z@?_]|\^\[|\^\]|\^\^|\$\'|&(?:NewLine|Tab)|\\\\[<>]|\\$["{(]|`[^`]+`|`[A-Za-z]|#\\{|#[xX][0-9a-fA-F]|#[oO][0-7]|#[bB][01]|%[sdf]|%\\d+\\$|%\\([^)]+\\)[sdf]|%\\{|%[A-Z][A-Z0-9_]*%|\\{\\{|\\{\\d+\\}|@\\{|@\\(|[uU]\\+[0-9a-fA-F]{1,3}(?![0-9a-fA-F])|0[xX][0-9a-fA-F](?![0-9a-fA-F])|0[oO][0-7](?![0-7])|0[bB][01](?![01])|\\^[-.\\/:;,]|\\{%|\\{#|<%|<\\?|\\[\\[|\\]\\]|<<|>>|\\$[A-Z][A-Z0-9_]{2,}|\\$env:|\\$ENV\\{|![A-Z][A-Z0-9_]{2,}!|%~|%[0-9](?![0-9])|%\\*|%[xXocceEgGpnaAui]|%%|%[wWiIqQrRs]\\[|%[qQrRs]\\{|%[qQrRs]\\(|q\\{|qq\\{|qw\\(|qr\\{|qx\\(|\\{[:.][^}]*\\}|#\'|#\\(|#\\"|#;|#\\.|[0-9]+#[0-9a-fA-F]+#|[a-z][a-z0-9+.-]*:\\/\\/|\\{(?:SSHA|SHA|CRYPT|MD5|SMD5|SSHA256|SSHA512)\\}|\\$(?:apr1|1|5|6|2a|2b|2y|argon2i|argon2id|argon2d)\\$|-----BEGIN|\\$[@$?#!\\-*]|\\$\\[|\\{!!|!\\{|<#|\\[#|\\{\\$|\\{@|\\{\/|\\{\\*|@\\*|\\*@|@@|##|\\$[0-9]|%[qTb]|%[-+#][0-9]*(?:\\.[0-9]+)?[a-zA-Z]|%[0-9]+(?:\\.[0-9]+)?[a-zA-Z]|%\\.[0-9]+[a-zA-Z]|%(?:ll|l|hh|h|z|j|t|L)[a-zA-Z]|\\{[0-9]+,|\\{[A-Za-z_][A-Za-z0-9_]*[:!,]|\\$[=~&;,<>)\]}:.\\/]|::|->|=>|!=|&&|\\|\\||\\?\\?|\\?\\.|\\/\\*|\\*\\/|<!--|<!\\[|@#|#\\[|%<|\{(?:PBKDF2|ARGON2|BCRYPT|SCRYPT)\}|\$(?:7|y|gy)\$|-----END|\\$[@$?#!\\-*]|\\$\\[|<#|\\[#|\\[=|\\[\\(|\\*\\{|~\\{|\\{\\*|\\{\\$|!\\{|!(?:Sub|Ref|ImportValue|GetAtt|Join|Select|Split|FindInMap|GetAZs|If|Equals|And|Or|Not|Condition|Base64|Cidr|Transform)|(?:var|local|module|data|each|count|path|terraform)\\.[a-z_]|\\{\\d+[:,]|\\{[A-Za-z_][A-Za-z0-9_]*:[^}]+\\}|\\$[0-9](?![0-9])|@[A-Z][A-Z0-9_]*@|var\\(--|~[a-z][\\{\\[\\(\\/]|(?:parameters|variables|lookup)\\(\'|#(?:set|parse|include)\\(|(?:env|ssm|secret|vault|kms):(?!\/\/)|\\{[0-9]+[:!]|\\{[A-Za-z_][A-Za-z0-9_]*=|\\{[0-9]+\\.\\.|\\{[a-z]\\.\\.[a-z]\\}|%[CSYHMFRDUWVBIZPjwhzkl]|%\'[diouxX]|%I[diouxX]|%L[0-9]|%\\[[^\\]]+\\]|<[A-Za-z_][A-Za-z0-9_.-]*>|\\[[A-Za-z_][A-Za-z0-9_.-]*\\]|__[A-Z][A-Z0-9_]*__|\\[\\(|\\(\\?[A-Za-z<:=!#]|[?*+!<>]\\(|@[a-z]+\\(|#[a-z]+\\(|\\[@|@Microsoft\\.KeyVault\\(|ENC\\[|var\\(--|attr\\(data-|[a-z]+:[a-z]+=|v-[a-z]+=|@[a-z]+=|\\|>|<\\||<\\*>|<\\|>|=~|!~|<=|>=|\\*\\*|:=|<\\-|\\.\\.|\\(\\(|%v(?![a-z])|%_[a-zA-Z]|\[[A-Za-z0-9_]+(?:,[A-Za-z0-9_]+)+\]|@[A-Z][A-Za-z0-9]*\.[A-Z]|#[A-Za-z_][A-Za-z0-9_]*#|![a-z_][a-z0-9_]*!|\?[A-Za-z_][A-Za-z0-9_]*=|\{\"[^\"]+\":|\$[a-z]+:|@[\'\"]|env\(--|attr\([a-z]|\.Values\.|(?:output|resource)\.[a-z_]|(?:resourceId|listKeys)\(|arn:aws:|lookup\([\"\']|:[a-z_]{3,}|\{-|\(\*|\?[0-9]|\$(?:oid|date|numberLong|numberInt|numberDecimal|regularExpression|timestamp|binary|undefined|minKey|maxKey|dbPointer|code|symbol)|@[A-Za-z_][A-Za-z0-9_.-]*@|![A-Za-z_][A-Za-z0-9_.-]*!|#[A-Za-z_][A-Za-z0-9_.-]*#|\$[A-Za-z_][A-Za-z0-9_.-]*\$|__[A-Za-z][A-Za-z0-9_]*__|~[A-Za-z_][A-Za-z0-9_.-]*~|\^[A-Za-z_][A-Za-z0-9_.-]*\^|(?:doppler|infisical|consul|sops|aws-secretsmanager|secretmanager|parameter-store|ssm-parameter):|secretKeyRef|secretRef|valueFrom|(?:secrets|vars|params|env|output)\.[a-z_]|AGE-SECRET-KEY-|kv\/data\/|\/run\/secrets\/|file:\/|\$script:|\$global:|[a-z_][a-z0-9_]*\(\)|[a-z_][a-z0-9_]*\[\]|\|[A-Za-z_][A-Za-z0-9_.-]*\||;[A-Za-z_][A-Za-z0-9_.-]*;|\?[A-Za-z_][A-Za-z0-9_.-]*\?|\*[A-Za-z_][A-Za-z0-9_.-]*\*|\+[A-Za-z_][A-Za-z0-9_.-]*\+|(?:google-secret-manager|bitwarden|1password|lastpass|keeper|cyberark|conjur|thycotic|delinea|hashicorp|openbao|chamber|credstash|git-crypt|blackbox|transcrypt|gopass|secret-tool|keyring|keychain|credential-manager|kwallet|gnome-keyring|sealed-secrets|external-secrets|configmap|secretsmanager|parameterstore|systems-manager|secrets-manager|kv):|configMapKeyRef|envFrom|fieldRef|resourceFieldRef|(?:inputs|github|matrix|needs|steps|job|runner|strategy)\.[a-z_]|(?:hashFiles|format|toJson|fromJson|contains|startsWith)\(|(?:env|getenv)\(|os\.environ|process\.env|\$_ENV|\$_SERVER|System\.getenv|os\.getenv|environ\.get|\[(?:"[^"]+"|\x27[^\x27]+\x27|-\d+|\d*:\d*)\]|,[A-Za-z_][A-Za-z0-9_.-]*,|&[A-Za-z_][A-Za-z0-9_.-]*&|\x27[A-Za-z_][A-Za-z0-9_.-]*\x27|"[A-Za-z_][A-Za-z0-9_.-]*"|=[A-Za-z_][A-Za-z0-9_.-]*=|(?:config|settings|options|app|this|self|props|state|context|request|session|cookie|header|headers|query|body|global|window|document|location|navigator|credentials|auth|token|keys|store|registry|container|provider|client|tenant|profile|values|vault|locals|parameters|variables|workspace|globals|input|attributes|properties|storage|database|cache|queue|backup|service|account|customer|vendor|partner|integration|webhook|environ|environment|os|process|system|runtime|bootstrap|kernel|application|framework|preferences|prefs|defaults|constants|bindings|dependencies|deps|services|providers|factories|handlers|controllers|middleware|routes|router|worker|task|command|events|event|notifications|mailer|transport|sender|inbox|outbox|mailbox|platform|deployment|infra|infrastructure|module|package|plugin|extension|feature|flag|channel|campaign|template|theme|locale|endpoint|certificate|oauth|sso|ldap|proxy|gateway|dns|bucket|volume|network|instance|node|pod|zone|datacenter|release|build|pipeline|team|group|role|policy|region|cluster|namespace|model|record|field|table|schema|index|view|filter|search|page|billing|payment|invoice|order|product|price|country|language|currency|timezone|branch|version|repository|organization|company|department)\.[a-z_]|(?i:secret|vault|decrypt|config|setting|option|readfile|file_get_contents|getsecret|fetchsecret|loadsecret|resolvesecret|credential|credentials|password|passwd|secretvalue|decryptvalue|unseal|lookup|getenv|envvalue|retrievesecret|loadcredential|readsecret|fetchcredential|resolvecredential|getcredential|credentialvalue|tokenvalue|apikey|authtoken|bearertoken|privatekey|signingkey|encryptionkey|masterkey|accesskey|clientsecret|appsecret|sharedsecret|sessionsecret|jwtsecret|oauthtoken|smtppassword|mailpassword|backupkey|storagekey|serviceaccount|keyvault|secretmanager|parameterstore|decryptsecret|revealsecret)\(|\$_(?:GET|POST|COOKIE|REQUEST|FILES|SESSION|GLOBALS)(?![A-Z])|\[[a-z_][a-z0-9_]*\]/', $value) === 1);
    }

    /**
     * D273: opzioni http del client SES che spengono la verifica
     * TLS, passano da un proxy locale o hanno timeout non positivo.
     */
    private function badSesHttpOptions(mixed $http): bool
    {
        if (! \is_array($http)) {
            return true;
        }
        // D285: lista chiusa come il client http di D280: verify
        // come percorso CA non e' verificabile qui, curl/headers/
        // auth/cert ridirigono o sostituiscono la verifica
        // dell'API dichiarata. Solo chiavi guardate qui sotto.
        foreach (array_keys($http) as $key) {
            if (! \in_array($key, ['verify', 'proxy', 'timeout',
                'connect_timeout', 'read_timeout'], true)) {
                return true;
            }
        }
        if (\array_key_exists('verify', $http) && $http['verify'] !== true) {
            return true;
        }
        if (\array_key_exists('proxy', $http) && $http['proxy'] !== null
            && $this->badProxyValue($http['proxy'])) {
            return true;
        }
        foreach (['timeout', 'connect_timeout', 'read_timeout'] as $key) {
            if (\array_key_exists($key, $http)
                && (! \is_numeric($http[$key]) || $http[$key] <= 0)) {
                return true;
            }
        }

        return false;
    }

    /**
     * D273: opzioni client http Symfony (Mailgun/Postmark) che
     * spengono la verifica TLS, passano da un proxy locale o
     * hanno timeout/limiti non positivi.
     */
    private function badHttpClientOptions(mixed $client): bool
    {
        if (! \is_array($client)) {
            return true;
        }
        // D280: lista chiusa: resolve ridirige l'API su un altro
        // host, cafile/capath/peer_fingerprint rompono o
        // sostituiscono la verifica TLS, headers puo' dichiarare
        // un'altra Authorization. Solo chiavi guardate qui sotto.
        foreach (array_keys($client) as $key) {
            if (! \in_array($key, ['verify_peer', 'verify_host', 'proxy',
                'timeout', 'max_duration', 'max_host_connections',
                'max_pending_pushes'], true)) {
                return true;
            }
        }
        foreach (['verify_peer', 'verify_host'] as $key) {
            if (\array_key_exists($key, $client)
                && filter_var($client[$key], FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) !== true) {
                return true;
            }
        }
        if (\array_key_exists('proxy', $client) && $client['proxy'] !== null
            && $this->badProxyValue($client['proxy'])) {
            return true;
        }
        foreach (['timeout', 'max_duration', 'max_host_connections', 'max_pending_pushes'] as $key) {
            if (\array_key_exists($key, $client)
                && (! \is_numeric($client[$key]) || $client[$key] <= 0)) {
                return true;
            }
        }

        return false;
    }

    /** D273: proxy locale, di esempio o non http/https/socks. */
    private function badProxyValue(mixed $proxy): bool
    {
        if (! \is_string($proxy) || trim($proxy) !== $proxy || $this->isPlaceholder($proxy)) {
            return true;
        }
        $parts = parse_url($proxy);
        $host = \is_array($parts) && \is_string($parts['host'] ?? null)
            ? mb_strtolower(rtrim($parts['host'], '.')) : '';

        return ! \is_array($parts)
            || ! \in_array($parts['scheme'] ?? null, ['http', 'https', 'socks5', 'socks5h'], true)
            || $host === '' || $this->isPlaceholder($host)
            || ! $this->isExactHostname($host)
            || $this->isLocalOrNumericHost($host);
    }

    /**
     * D259: host nella forma esatta che il runtime usa nel Dsn:
     * etichette alfanumeriche col trattino separate da punti (punto
     * finale tollerato), IPv4 o IPv6 fra parentesi. Spazi, scheme,
     * porta, underscore e percorso non sono un host.
     */
    private function isExactHostname(mixed $host): bool
    {
        if (! \is_string($host) || $host === '' || trim($host) !== $host
            || preg_match('/\p{Z}|\s/u', $host) === 1) {
            return false;
        }
        if (str_starts_with($host, '[') && str_ends_with($host, ']')) {
            return filter_var(trim($host, '[]'), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
            return true;
        }
        // D267: nome oltre 253 caratteri non e' un hostname DNS.
        if (\strlen(rtrim($host, '.')) > 253) {
            return false;
        }

        return preg_match('/\A[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*\.?\z/', $host) === 1;
    }

    /**
     * D262: host mailer locale o non nominato in pubblico: localhost
     * in ogni grafia, IP letterale (v4/v6), forma numerica inet_aton
     * (127.1, decimale, esadecimale, ottale, anche privata) ed
     * etichetta singola senza punto non provano un relay esterno.
     * D266: anche TLD numerico o esadecimale (smtp.123, smtp.0x7f),
     * etichette tutte numeriche oltre le quattro IPv4 (1.2.3.4.5),
     * suffissi riservati o interni (.onion, .alt, .home.arpa,
     * .corp, .intranet, .private, .localdomain) e dominio di
     * esempio: non sono nomi pubblici risolvibili di un relay.
     * D267: anche TLD di una lettera o misto cifra-lettera
     * (smtp.x, smtp.1t, smtp.t1: nessun TLD delegato cosi', il
     * punycode xn-- resta sano) e suffissi .arpa (infrastruttura)
     * e .mail (collisione di nomi).
     * D270: anche punycode invalido (xn--a, xn--zzzz: idn_to_utf8
     * lo rifiuta) e TLD di radici alternative (.i2p, .bit, .exit,
     * .gnu, .zkey e sorelle OpenNIC), che il DNS pubblico non
     * risolve.
     */
    private function isLocalOrNumericHost(string $host): bool
    {
        $bare = mb_strtolower(rtrim(trim($host, '[]'), '.'));
        if ($bare === '' || ! str_contains($bare, '.')) {
            return true;
        }
        $labels = explode('.', $bare);
        $last = $labels[\count($labels) - 1];
        if (preg_match('/\A(\d+|0x[0-9a-f]+)\z/', $last) === 1
            || (preg_match('/\A[a-z]{2,}\z/', $last) !== 1
                && ! str_starts_with($last, 'xn--'))) {
            return true;
        }
        foreach ($labels as $label) {
            if (str_starts_with($label, 'xn--')
                && (! \function_exists('idn_to_utf8')
                    || idn_to_utf8($label, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) === false)) {
                return true;
            }
        }
        if (preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home|onion|alt|corp|intranet|private|localdomain|arpa|mail|i2p|bit|exit|gnu|zkey|bazar|dyn|geek|glue|indy|micro|null|oss|parody|root)\z/', $bare) === 1
            || $bare === 'home.arpa' || str_ends_with($bare, '.home.arpa')
            || preg_match('/(^|\.)example\.(com|org|net)\z/', $bare) === 1) {
            return true;
        }

        return $this->normalizeHost($host) === 'localhost'
            || filter_var($bare, FILTER_VALIDATE_IP) !== false
            || $this->canonicalIpv4($bare) !== null;
    }

    /**
     * D259: query dell'url DSN del mailer che scavalca la config
     * verificata. Restano sane solo local_domain vero, verify_peer
     * acceso e soglie numeriche positive, che non cambiano
     * transport, host, porta ne' credenziali.
     */
    private function urlQueryOverridesMailer(string $query): bool
    {
        if ($query === '') {
            return false;
        }
        parse_str(str_replace(';', '&', $query), $params);
        foreach ($params as $key => $value) {
            $key = mb_strtolower((string) $key);
            $ok = match ($key) {
                // D266: forma esatta non basta: localhost, esempio,
                // etichetta singola e suffissi riservati sono lo
                // stesso nome locale rifiutato come host.
                'local_domain' => \is_string($value) && $this->isExactHostname($value)
                    && ! $this->isPlaceholder($value)
                    && ! $this->isLocalOrNumericHost($value),
                'verify_peer' => \is_string($value) && \in_array(mb_strtolower($value), ['1', 'true'], true),
                // D292: require_tls acceso in query e' la stessa
                // opzione guardata in config, non un override.
                'require_tls' => \is_string($value) && \in_array(mb_strtolower($value), ['1', 'true'], true),
                'ping_threshold', 'restart_threshold' => \is_string($value)
                    && preg_match('/\A\d+\z/', $value) === 1 && (int) $value > 0,
                default => false,
            };
            if (! $ok) {
                return true;
            }
        }

        return false;
    }

    /**
     * localhost, 127.0.0.0/8, ::1 (anche espanso), ip6-localhost e
     * localhost.localdomain sono lo stesso server; punto finale, porta,
     * schema e forma Unicode piena non cambiano l'host.
     */
    private function normalizeHost(string $host): string
    {
        $normalized = trim($host);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) && $unicode !== '' ? $unicode : $normalized;
        }
        $normalized = mb_strtolower(trim($normalized));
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
        if (substr_count($normalized, ':') === 1) {
            $normalized = rtrim(substr($normalized, 0, (int) strpos($normalized, ':')), '.');
            $normalized = trim($normalized, '[]');
        }
        // Cluster AN: forma inet_aton (127.1, decimale, esadecimale, ottale),
        // IPv4-mapped e IDN punycode sono lo stesso host della forma canonica,
        // anche per l'identita' fisica del database e il tenant fallback.
        if (\function_exists('idn_to_ascii') && preg_match('/\\P{ASCII}/u', $normalized) === 1) {
            $ascii = idn_to_ascii($normalized, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            $normalized = \is_string($ascii) && $ascii !== '' ? mb_strtolower($ascii) : $normalized;
        }
        try {
            $packed = inet_pton($normalized);
        } catch (\Throwable) {
            $packed = '';
        }
        if (\strlen($packed) === 16) {
            $normalized = str_starts_with($packed, "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff")
                ? (inet_ntop(substr($packed, 12)) ?: $normalized)
                : (inet_ntop($packed) ?: $normalized);
        } else {
            $normalized = $this->canonicalIpv4($normalized) ?? $normalized;
        }
        if (\in_array($normalized, ['localhost', 'ip6-localhost', 'localhost.localdomain', '::1', '0:0:0:0:0:0:0:1', '::', '0.0.0.0'], true)
            || str_ends_with($normalized, '.localhost')
            || preg_match('/^127\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $normalized) === 1) {
            return 'localhost';
        }

        return $normalized;
    }

    /**
     * Base + varianti read/write appiattite: Laravel ammette read/write come
     * lista di configurazioni e ne sceglie una a caso (cluster AN).
     *
     * @param  array<mixed>  $config
     * @return list<array<mixed>>
     */
    private function connectionVariants(array $config): array
    {
        $variants = [$config];
        foreach (['read', 'write'] as $variantName) {
            $part = $config[$variantName] ?? null;
            if (! \is_array($part)) {
                continue;
            }
            if (array_is_list($part)) {
                foreach ($part as $item) {
                    if (\is_array($item)) {
                        $variants[] = $item;
                    }
                }
            } else {
                $variants[] = $part;
            }
        }

        return $variants;
    }

    /** IPv4 inet_aton (1-4 parti dec/oct/hex) in forma puntata canonica. */
    private function canonicalIpv4(string $host): ?string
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

    /** Percorso canonico: symlink risolto se esiste, altrimenti . e .. risolti a mano. */
    private function normalizePath(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path));
        if ($path === '') {
            return '';
        }
        $real = $this->safeRealpath($path);
        if ($real !== null) {
            return rtrim(str_replace('\\', '/', $real), '/') ?: '/';
        }
        // Antenato esistente (magari symlink) + resto: link/backups dove link
        // punta a public e' public/backups anche se backups non esiste ancora.
        $ancestor = $path;
        $suffix = '';
        while ($ancestor !== '' && $ancestor !== '/' && $this->safeRealpath($ancestor) === null) {
            $suffix = '/'.basename($ancestor).$suffix;
            $ancestor = \dirname($ancestor);
        }
        $ancestorReal = $ancestor !== '' ? $this->safeRealpath($ancestor) : null;
        if ($ancestorReal !== null && $suffix !== '') {
            $path = $ancestorReal.$suffix;
        }
        $absolute = str_starts_with($path, '/');
        $segments = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                array_pop($segments);

                continue;
            }
            $segments[] = $segment;
        }

        return ($absolute ? '/' : '').implode('/', $segments) ?: ($absolute ? '/' : '.');
    }

    private function safeRealpath(string $path): ?string
    {
        try {
            return safeRealpath($path);
        } catch (\Throwable) {
            return null;
        }
    }

    /** Vero se $path e' $ancestor o sta sotto $ancestor (percorsi gia' normalizzati). */
    private function isPathWithin(string $path, string $ancestor): bool
    {
        return $path === $ancestor || str_starts_with($path, rtrim($ancestor, '/').'/');
    }

    /**
     * D105 (#169): i modi `private` dichiarati per il disco locale
     * non devono dare lettura/scrittura/esecuzione a gruppo o altri.
     * Forma ignota o malformata = non privato (fail-closed).
     */
    private function privatePermissionsArePrivate(mixed $permissions): bool
    {
        if (! \is_array($permissions)) {
            return false;
        }
        foreach (['file', 'dir'] as $kind) {
            $modes = $permissions[$kind] ?? null;
            if ($modes === null) {
                continue;
            }
            if (! \is_array($modes) || ! \array_key_exists('private', $modes)) {
                return false;
            }
            $mode = $modes['private'];
            if (\is_string($mode) && preg_match('/\A0?[0-7]{3,4}\z/', trim($mode)) === 1) {
                $mode = octdec(trim($mode));
            }
            if (! \is_int($mode) || $mode < 0 || ($mode & 0o077) !== 0) {
                return false;
            }
        }

        return true;
    }

    /** Placeholder da esempio non sostituito: mai un valore vero. Non si stampa mai. */
    private function isPlaceholder(mixed $value): bool
    {
        if (! \is_string($value)) {
            return false;
        }
        // D310: byte non UTF-8 non sono un valore dichiarabile:
        // segnaposto, senza far lanciare la normalizzazione.
        if (! mb_check_encoding($value, 'UTF-8')) {
            return true;
        }
        // D180: la stessa grafia equivalente degli scope (#200):
        // fullwidth si piega (NFKC), zero-width e segni combinanti
        // si tolgono, omoglifi cirillici/greci sono quelle lettere.
        // `backup-test` scritto in qualunque modo e' un segnaposto.
        $normalized = trim($value);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) ? $unicode : $normalized;
        }
        $normalized = strtr($normalized, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o',
            "\u{0440}" => 'p', "\u{0441}" => 'c', "\u{0445}" => 'x',
            "\u{0443}" => 'y', "\u{0456}" => 'i', "\u{0458}" => 'j',
            "\u{0455}" => 's', "\u{04BB}" => 'h',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E',
            "\u{041A}" => 'K', "\u{041C}" => 'M', "\u{041D}" => 'H',
            "\u{041E}" => 'O', "\u{0420}" => 'P', "\u{0421}" => 'C',
            "\u{0422}" => 'T', "\u{0425}" => 'X',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o',
            "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C5}" => 'u',
            "\u{03C7}" => 'x', "\u{03BA}" => 'k', "\u{03BD}" => 'v',
            "\u{03B9}" => 'i',
        ]);
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($normalized, \Normalizer::FORM_KD);
            $normalized = \is_string($decomposed) ? $decomposed : $normalized;
        }
        $normalized = preg_replace('/[\p{Cf}\p{Mn}\p{Me}\p{Mc}]+/u', '', $normalized) ?? $normalized;
        $normalized = mb_strtolower(trim($normalized));

        return preg_match('/\A__[a-z0-9_]+__\z/', $normalized) === 1
            // D118: segnaposto sinonimi come nel multicanale
            // (D105): demo/fake/sample/mock/dummy/test come token.
            // D150: anche ambienti non-prod (staging/collaudo/
            // sandbox/preview/preprod), separatore punto (i bucket
            // S3 lo ammettono: backup.test) e cifra attaccata al
            // token (backup-test01, test01-backup).
            || preg_match('/\A(demo|fake|sample|mock|dummy|tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova|qa|uat|dev)\d*([-_.]|\z)/', $normalized) === 1
            // D134: token test anche in mezzo o in coda
            // (backup-test, backup-test-01), non solo in testa.
            // D166: anche bozza/draft/beta/qa/uat/dev e il
            // plurale tests/testing (backup-tests passava), e la
            // forma attaccata senza separatore (backuptest,
            // testbackup-01).
            || preg_match('/[-_.](demo|fake|sample|mock|dummy|tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova|qa|uat|dev)\d*([-_.]|\z)/', $normalized) === 1
            || preg_match('/\A(backup|bucket)(tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova)\d*([-_.]|\z)/', $normalized) === 1
            || preg_match('/\A(tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova)(backup|bucket)\d*([-_.]|\z)/', $normalized) === 1
            || \in_array($normalized, ['changeme', 'change-me', 'placeholder', 'xxx', '*', 'todo', 'tbd', 'n/a', 'null', 'none', 'undefined'], true)
            || str_contains($normalized, 'placeholder')
            // D376: sinonimi segnaposto replace-me/
            // insert-key-here/redacted/not-a-real/secret-here/
            // default-key e composti.
            || preg_match('/replace[-_ ]?me|insert[-_](key|your|secret|token)|redacted|not[-_ ]a[-_ ]real|secret[-_ ]here|default[-_ ](key|secret|password|token)|fill[-_ ]in|to[-_ ]be[-_ ]replaced/', $normalized) === 1
            // D379: sinonimi insert-here/put-your/add-your/
            // enter-your/api-key-here/key-here/token-here/
            // not-set/not-configured/configure-me/set-me/
            // missing-key/invalid-key/lorem-ipsum/foobar e
            // ripetuti xxxx/000000/111111/------.
            || preg_match('/(?:insert|put|add|enter)[-_ ](?:here|your)|provide[-_ ](key|secret|token)|set[-_ ]your|fill[-_ ](me|this)|todo[-_ ]|(api[-_ ]?key|key|secret|token)[-_ ]here|secret[-_ ]goes[-_ ]here|not[-_ ](set|configured)|to[-_ ]be[-_ ]configured|configure[-_ ]me|set[-_ ]me|override[-_ ]me|customize[-_ ]me|(missing|invalid|expired|revoked|disabled|unknown|empty|blank|unset)[-_ ](key|secret|token)|lorem[-_ ]ipsum|foo[-_ ]?bar|hello[-_ ]world|development[-_ ](key|secret|token)/', $normalized) === 1
            // D384: sinonimi paste-here/write-here/
            // password-here/replace-with/substitute-me/
            // do-not-use/not-real, etichette temp/real/
            // master-key e api/access/client-secret
            // esatte, deboli esatti password123/qwerty/
            // 123456 e carattere ripetuto.
            || preg_match('/(?:paste|write|type|fill)[-_ ](?:here|your)|(?:password|credential|credentials)[-_ ]here|replace[-_ ]with|substitute[-_ ]me|swap[-_ ]me|update[-_ ]me|edit[-_ ]me|complete[-_ ]me|fix[-_ ]me|do[-_ ]not[-_ ]use|not[-_ ]real\b|(unknown|empty|blank|unset|missing|invalid|expired|revoked|disabled)[-_ ]value/', $normalized) === 1
            || preg_match('/\A(?:temp|temporary|random|some|any|actual|real|valid|working|master|super|top|generic|new|old|live|prod|production)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || preg_match('/\Amy[-_ ](?:key|secret|token|password)(?:[-_ ](?:key|secret|token|password))?\z/', $normalized) === 1
            || preg_match('/\A(?:api|access|auth|bearer|client|private|public|secret)[-_ ](?:key|secret|token)\z/', $normalized) === 1
            // D388: sinonimi place-here/drop-here/change-this/
            // key-goes-here/not-a-key/to-be-filled/pending-key,
            // etichette esatte primary/app/server/shared/
            // session/jwt/oauth/smtp e deboli esatti
            // 123456789/qwerty123/abc123/passw0rd.
            || preg_match('/(?:place|drop|copy)[-_ ](?:here|your)|(?:change|replace|edit|update)[-_ ]this|(?:auth|bearer)[-_ ]here|(?:key|token|password|credential)[-_ ]goes[-_ ]here|not[-_ ]an?[-_ ](?:api[-_ ])?(?:key|secret|token|credential)|to[-_ ]be[-_ ](?:filled|set|provided|added|entered|updated|changed)|(?:pending|awaiting|required|needed|masked|hidden)[-_ ](?:key|secret|token|password)/', $normalized) === 1
            || preg_match('/\A(?:primary|secondary|main|app|server|service|account|user|signing|encryption|shared|session|jwt|oauth|smtp|backup|database|mail|email|webhook|admin|root|system|internal|external|refresh|id|csrf)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            // D393: sinonimi set-here/key-please/complete-this/
            // pending-value/not-provided/to-be-supplied/
            // coming-soon/tbd-key, etichette backup/database/
            // mail/email/webhook/admin/root/system/internal/
            // external/refresh/id/csrf e deboli 1234567/
            // qwertyui/asdfghjkl/1q2w3e4r/welcome1/monkey/
            // dragon/football/sunshine/superman/trustno1.
            || preg_match('/(?:set|add)[-_ ]here|(?:key|secret|token|password)[-_ ]please|(?:complete|finish)[-_ ]this|replace[-_ ]all|(?:awaiting|pending|required|needed)[-_ ]value|not[-_ ](?:provided|entered|filled|supplied)|to[-_ ]be[-_ ](?:supplied|completed)|coming[-_ ]soon|(?:tbd|todo)[-_ ](?:key|secret|token|password)/', $normalized) === 1
            // D400: sinonimi enter-key/key-needed/
            // value-required/not-available, etichette
            // customer/vendor/partner/provider/platform/
            // frontend/backend/mobile/personal/business/
            // enterprise/local, stati e deboli esatti
            // tba/wip/unset/missing/masked/123321/guest/
            // batman/pokemon.
            || preg_match('/(?:enter|type|add|set|supply)[-_ ](?:key|secret|token|password|value)|(?:insert|enter)[-_ ]value|(?:key|value)[-_ ](?:needed|required|missing|absent)|not[-_ ]available|unavailable/', $normalized) === 1
            || preg_match('/\A(?:customer|vendor|partner|supplier|provider|platform|frontend|backend|mobile|web|ios|android|desktop|personal|business|enterprise|trial|free|premium|local)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['tba', 'tbc', 'wip', 'unset', 'missing', 'blank', 'empty', 'unknown', 'invalid', 'expired', 'revoked', 'disabled', 'masked', 'hidden', 'obscured', 'na', 'n-a', '123321', '654321', 'abcabc', 'qwerty1', 'password2', 'pass123', 'guest', 'guest123', 'user123', '1qaz2wsx', 'zxcvbn', 'qazwsxedc', 'football1', 'baseball', 'basketball', 'hockey', 'soccer', 'killer', 'george', 'charlie', 'thomas', 'jordan', 'michael', 'hunter', 'ranger', 'buster', 'andrew', 'joshua', 'daniel', 'matthew', 'jessica', 'pepper', '1234qwer', 'qwer1234', 'zxcv1234', 'asdf1234', '1q2w3e', 'q1w2e3', 'abc1234', 'abcd123', 'a123456', 'aa123123', '123abc', '123qwe', 'qwe123', 'qweasd', '159357', '456789', '789456', '147258', '258369', '963852', '741852', '123654', '654123', 'iloveyou1', 'sunshine1', 'princess1', 'dragon1', 'monkey1', 'shadow1', 'master1', 'superman1', 'batman', 'batman1', 'spiderman', 'pokemon', 'naruto', 'lol123', 'password123456', '123456789a', 'qwerty12345', 'zxcvbnm123'], true)
            || \in_array($normalized, ['password123', 'password1', 'letmein', 'qwerty', 'asdfgh', '123456', '12345678', 'abcdef', 'admin123', 'changeme123', '123456789', '1234567890', 'qwerty123', 'qwertyuiop', 'abc123', 'abcd1234', 'password1234', 'passw0rd', 'iloveyou', 'letmein123', 'secret123', 'default123', '1234567', 'qwertyui', 'asdfghjkl', 'zxcvbnm', '1q2w3e4r', 'qazwsx', 'welcome1', 'monkey', 'dragon', 'football', 'sunshine', 'master123', 'shadow', 'superman', 'trustno1', 'aa123456', 'login123', 'princess', 'password12345', 'admin1234', 'root1234', 'secret1234', 'default1234', 'changeme1234'], true)
            || preg_match('/\A(?:primary|secondary|main|app|server|service|account|user|signing|encryption|shared|session|jwt|oauth|smtp)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['password123', 'password1', 'letmein', 'qwerty', 'asdfgh', '123456', '12345678', 'abcdef', 'admin123', 'changeme123', '123456789', '1234567890', 'qwerty123', 'qwertyuiop', 'abc123', 'abcd1234', 'password1234', 'passw0rd', 'iloveyou', 'letmein123', 'secret123', 'default123'], true)
            // D397: sinonimi provide-your/supply-here/not-yet-set,
            // etichette esatte backup/storage/mail/tenant e
            // deboli/singole welcome123/unset/blank.
            || preg_match('/(?:provide|supply|give|use|configure)[-_ ](?:here|your)|not[-_ ]yet[-_ ](?:set|configured)|will[-_ ]be[-_ ]provided|coming[-_ ]soon|awaiting[-_ ]configuration|(?:key|secret|token)[-_ ]to[-_ ]be[-_ ]added/', $normalized) === 1
            || preg_match('/\A(?:backup|storage|mail|email|tenant|customer|vendor|partner|integration|webhook|database|redis|cache|queue|aws|azure|google|s3|ses)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['welcome123', 'qwerty1234', '1234567', 'abcdefg', 'pass123', 'admin1234', 'guest123', 'qazwsx', '1q2w3e4r', '654321', '987654321', 'football', 'monkey', 'dragon', 'sunshine', 'computer', 'unset', 'blank', 'empty', 'missing', 'unknown', 'invalid', 'masked', 'hidden', 'pending', 'required'], true)
            // D404: sinonimi token-required/no-key/not-defined/
            // give-key/will-be-set/unconfigured/masked-value,
            // etichetta esatta custom e singole nil/fixme/stub/
            // default/replace/substitute/starred/asterisks.
            || preg_match('/(?:token|secret|password|credential)[-_ ]required|no[-_ ](?:value|key|token|secret)|not[-_ ]defined|(?:give|use|configure)[-_ ](?:key|secret|token)|will[-_ ]be[-_ ]set|must[-_ ]be[-_ ]set|needs[-_ ](?:key|configuration)|unconfigured|(?:masked|hidden)[-_ ]value/', $normalized) === 1
            || preg_match('/\Acustom[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['nil', 'fixme', 'stub', 'default', 'replace', 'substitute', 'starred', 'asterisks'], true)
            // D407: sinonimi secret-missing/awaiting-key/
            // paste-key/masked-key, etichette esatte
            // deployment/infra/module e sorelle, singole
            // pending/awaiting/unspecified e sorelle.
            || preg_match('/(?:secret|token|password|credential)[-_ ](?:missing|absent)|(?:awaiting|pending)[-_ ](?:key|secret|token)|(?:key|secret|token)[-_ ]pending|(?:paste|write|type)[-_ ](?:key|secret|token|password)|(?:masked|hidden)[-_ ](?:key|secret|token|password)/', $normalized) === 1
            || preg_match('/\A(?:deployment|infra|infrastructure|module|package|plugin|extension|feature|flag|channel|campaign|template|theme|locale|endpoint|certificate|oauth|sso|ldap|proxy|gateway|dns|bucket|volume|network|instance|node|pod|zone|datacenter|release|build|pipeline)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['pending', 'awaiting', 'unspecified', 'unassigned', 'unfilled', 'vacant', 'censored', 'concealed', 'veiled', 'dotted', 'bullets', 'underscores', 'dashes', 'dots', 'hashes'], true)
            // D412: sinonimi secret-needed/awaiting-
            // password/provide-password, etichette esatte
            // team/billing/repository e sorelle, singole
            // waiting/expected/requested/wanted/needed/
            // omitted/removed/deleted/erased/wiped/
            // scrubbed/blanked/zeroed/nulled/void/absent.
            || preg_match('/(?:secret|token|password|credential|key)[-_ ](?:needed|wanted|requested|expected|awaited)|(?:awaiting|pending)[-_ ]password|(?:provide|supply|give|insert|enter)[-_ ](?:password|credential)/', $normalized) === 1
            || preg_match('/\A(?:team|group|role|policy|region|cluster|namespace|model|record|field|table|schema|index|view|filter|search|page|billing|payment|invoice|order|product|price|country|language|currency|timezone|branch|version|repository|organization|company|department)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['waiting', 'expected', 'requested', 'wanted', 'needed', 'omitted', 'removed', 'deleted', 'erased', 'wiped', 'scrubbed', 'blanked', 'zeroed', 'nulled', 'void', 'absent'], true)
            // D415: sinonimi missing-password/no-password/
            // awaiting-credential/waiting-key/key-waiting/
            // not-yet-provided/will-be-added/must-be-
            // provided/needs-password e sorelle, etichette
            // esatte workspace/project/environment/env/
            // stage/domain/host/db/folder/file/document/
            // workflow/job/task/audience/segment/message/
            // sms/phone/contact/address/city/owner/member,
            // singole awaited/unprovided/unentered/
            // unsupplied.
            || preg_match('/(?:missing|no)[-_ ](?:password|credential)|(?:awaiting|pending)[-_ ]credential|(?:waiting|expected|requested|wanted|needed|omitted|removed|deleted|erased|wiped|scrubbed|blanked|zeroed|nulled|void|absent|awaited)[-_ ](?:key|secret|token|password|credential|value)|(?:key|secret|token|password|credential)[-_ ](?:waiting|omitted|removed|deleted|erased|wiped|scrubbed|blanked|zeroed|nulled|void|absent|awaited)|not[-_ ]yet[-_ ](?:provided|entered|filled|supplied)|will[-_ ]be[-_ ](?:added|entered|filled)|must[-_ ]be[-_ ]provided|needs[-_ ](?:password|secret|token|credential)/', $normalized) === 1
            || preg_match('/\A(?:workspace|project|environment|env|stage|domain|host|db|folder|file|document|workflow|job|task|audience|segment|message|sms|phone|contact|address|city|owner|member)[-_ ](?:key|secret|token|password)\z/', $normalized) === 1
            || \in_array($normalized, ['awaited', 'unprovided', 'unentered', 'unsupplied'], true)
            // D420: sinonimi unpopulated/uninitialized/
            // never-set/to-provide/provide/supply/insert/
            // enter/fill/mandatory/stub-value/secret-unset/
            // value-awaited/required-credential/needs-value/
            // need-password/must-provide/will-enter/
            // yet-to-provide e sorelle, esatti ancorati.
            || preg_match('/\A(?:unpopulated|uninitialized|uninitialised|never[-_ ](?:set|provided)|to[-_ ](?:provide|enter|fill)|provide|supply|insert|enter|fill|mandatory|obligatory|compulsory|(?:stub|default|generic|standard|normal)[-_ ]value|(?:secret|password)[-_ ]unset|value[-_ ]awaited|(?:unprovided|unentered|unsupplied|unfilled)[-_ ]value|(?:provide|fill)[-_ ]value|required[-_ ]credential|needs[-_ ]value|need[-_ ](?:value|secret|password|token|key|credential)|must[-_ ](?:provide|enter|fill|supply)|will[-_ ](?:provide|enter|fill|supply)|yet[-_ ]to[-_ ](?:provide|enter))\z/', $normalized) === 1
            // D422: sinonimi not-populated/not-initialized/
            // never-configured/to-supply/configure/setup/
            // need-auth/must-configure/yet-to-supply/
            // null-value/temporary-value/unseeded/
            // preconfigured/auto-generated/my-value/
            // value-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:populated|initialized|initialised|started|begun)|never[-_ ](?:configured|entered|filled|supplied|added)|to[-_ ](?:supply|insert|configure|set)|configure|setup|set[-_ ]up|need[-_ ](?:auth|session|cookie)|must[-_ ]configure|will[-_ ]configure|yet[-_ ]to[-_ ](?:supply|insert|configure|set)|(?:null|temporary|temp|initial|starting|seed|random|generated)[-_ ]value|unseeded|unstarted|unbegun|pre[-_ ]?configured|(?:auto|system|machine)[-_ ]generated|autogenerated|(?:my|the|a|some|any)[-_ ]value|value[-_ ]here)\z/', $normalized) === 1
            // D425: sinonimi not-added/never-populated/
            // to-populate/populate/initialize/need-config/
            // must-set/will-set/yet-to-populate/our-value/
            // future-value/zero-value/config-value/
            // secret-value/value-pending/session-here/
            // setup-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ]added|never[-_ ](?:populated|initialized|initialised)|to[-_ ](?:populate|initialize|initialise)|populate|initialize|initialise|needs?[-_ ](?:config|setup)|must[-_ ](?:set|setup)|will[-_ ](?:set|setup)|yet[-_ ]to[-_ ](?:populate|initialize|initialise)|(?:our|this|that|future|zero|none|nil|auth|session|cookie|env|config|vault|secret|token|key|password|credential)[-_ ]value|value[-_ ](?:pending|expected|wanted|requested)|(?:session|cookie|env|config|vault|setup)[-_ ]here)\z/', $normalized) === 1
            // D428: sinonimi not-entered/never-entered/
            // to-enter/enter/not-filled/to-fill/fill/
            // not-inserted/to-insert/insert/fill-in/not-given/
            // to-give/not-shared/to-share/awaiting-value/
            // missing-value/absent-value/blank-value/
            // empty-value/dummy-value/fake-value/sample-value/
            // example-value/test-value/demo-value/default-value/
            // generic-value e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:entered|filled|inserted|given|shared)|never[-_ ](?:entered|filled|inserted|given|shared)|to[-_ ](?:enter|fill|insert|give|share)|enter|fill|insert|give|share|fill[-_ ]in|(?:awaiting|missing|absent|blank|empty|dummy|fake|sample|example|test|demo|default|generic|standard|normal|regular|simple|basic|plain|raw|real|true|actual|final|main|primary)[-_ ]value)\z/', $normalized) === 1
            // D431: sinonimi not-typed/never-typed/
            // to-type/type/not-written/to-write/write/
            // not-pasted/to-paste/paste/not-copied/to-copy/
            // copy/not-noted/to-note/note/not-recorded/
            // to-record/record/not-logged/to-log/log/
            // wanted-value/needed-value/required-value/
            // insert-value/enter-value/type-value/write-value/
            // paste-value/copy-value/credential-here/auth-here
            // e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:typed|written|pasted|copied|noted|recorded|logged)|never[-_ ](?:typed|written|pasted|copied|noted|recorded|logged)|to[-_ ](?:type|write|paste|copy|note|record|log)|type|write|paste|copy|note|record|log|(?:wanted|needed|required|insert|enter|type|write|paste|copy)[-_ ]value|(?:credential|auth)[-_ ]here)\z/', $normalized) === 1
            // D434: sinonimi not-registered/never-registered/
            // to-register/register/not-saved/to-save/save/
            // not-stored/to-store/store/not-kept/to-keep/keep/
            // not-listed/to-list/list/not-shown/to-show/show/
            // not-displayed/to-display/display/register-value/
            // save-value/store-value/keep-value/list-value/
            // show-value/display-value/cookie-here/env-here/
            // config-here/vault-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:registered|saved|stored|kept|listed|shown|displayed)|never[-_ ](?:registered|saved|stored|kept|listed|shown|displayed)|to[-_ ](?:register|save|store|keep|list|show|display)|register|save|store|keep|list|show|display|(?:register|save|store|keep|list|show|display)[-_ ]value|(?:cookie|env|config|vault)[-_ ]here)\z/', $normalized) === 1
            // D440: sinonimi not-attached/never-attached/
            // to-attach/attach/not-appended/to-append/append/
            // not-submitted/to-submit/submit/not-uploaded/
            // to-upload/upload/not-imported/to-import/import/
            // not-assigned/to-assign/assign/not-specified/
            // to-specify/specify/not-declared/to-declare/
            // declare/attach-value/append-value/submit-value/
            // upload-value/import-value/assign-value/
            // specify-value/declare-value/bearer-here/jwt-here/
            // oauth-here/smtp-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:attached|appended|submitted|uploaded|imported|assigned|specified|declared)|never[-_ ](?:attached|appended|submitted|uploaded|imported|assigned|specified|declared)|to[-_ ](?:attach|append|submit|upload|import|assign|specify|declare)|attach|append|submit|upload|import|assign|specify|declare|(?:attach|append|submit|upload|import|assign|specify|declare)[-_ ]value|(?:bearer|jwt|oauth|smtp)[-_ ]here)\z/', $normalized) === 1
            // D445: sinonimi not-delivered/never-delivered/
            // to-deliver/deliver/not-completed/to-complete/
            // complete/not-included/to-include/include/
            // not-prepared/to-prepare/prepare/not-created/
            // to-create/create/not-generated/to-generate/
            // generate/not-issued/to-issue/issue/not-granted/
            // to-grant/grant/deliver-value/complete-value/
            // include-value/prepare-value/create-value/
            // generate-value/issue-value/grant-value/api-here/
            // account-here/user-here/mail-here e sorelle,
            // esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:delivered|completed|included|prepared|created|generated|issued|granted)|never[-_ ](?:delivered|completed|included|prepared|created|generated|issued|granted)|to[-_ ](?:deliver|complete|include|prepare|create|generate|issue|grant)|deliver|complete|include|prepare|create|generate|issue|grant|(?:deliver|complete|include|prepare|create|generate|issue|grant)[-_ ]value|(?:api|account|user|mail)[-_ ]here)\z/', $normalized) === 1
            // D448: sinonimi not-supplied/never-supplied/
            // to-supply/supply/not-furnished/to-furnish/furnish/
            // not-presented/to-present/present/not-offered/
            // to-offer/offer/not-handed/to-hand/hand/not-passed/
            // to-pass/pass/not-sent/to-send/send/not-shipped/
            // to-ship/ship/supply-value/furnish-value/
            // present-value/offer-value/hand-value/pass-value/
            // send-value/ship-value/login-here/host-here/
            // domain-here/region-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:supplied|furnished|presented|offered|handed|passed|sent|shipped)|never[-_ ](?:supplied|furnished|presented|offered|handed|passed|sent|shipped)|to[-_ ](?:supply|furnish|present|offer|hand|pass|send|ship)|supply|furnish|present|offer|hand|pass|send|ship|(?:supply|furnish|present|offer|hand|pass|send|ship)[-_ ]value|(?:login|host|domain|region)[-_ ]here)\z/', $normalized) === 1
            // D453: sinonimi not-allocated/never-allocated/
            // to-allocate/allocate/not-distributed/to-distribute/
            // distribute/not-transferred/to-transfer/transfer/
            // not-forwarded/to-forward/forward/not-relayed/
            // to-relay/relay/not-dispatched/to-dispatch/dispatch/
            // not-mailed/to-mail/mail/not-emailed/to-email/email/
            // allocate-value/distribute-value/transfer-value/
            // forward-value/relay-value/dispatch-value/mail-value/
            // email-value/site-here/url-here/endpoint-here/
            // server-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:allocated|distributed|transferred|forwarded|relayed|dispatched|mailed|emailed)|never[-_ ](?:allocated|distributed|transferred|forwarded|relayed|dispatched|mailed|emailed)|to[-_ ](?:allocate|distribute|transfer|forward|relay|dispatch|mail|email)|allocate|distribute|transfer|forward|relay|dispatch|mail|email|(?:allocate|distribute|transfer|forward|relay|dispatch|mail|email)[-_ ]value|(?:site|url|endpoint|server)[-_ ]here)\z/', $normalized) === 1
            // D457: sinonimi not-broadcast/never-broadcast/
            // to-broadcast/broadcast/not-circulated/to-circulate/
            // circulate/not-disseminated/to-disseminate/
            // disseminate/not-propagated/to-propagate/propagate/
            // not-transmitted/to-transmit/transmit/not-conveyed/
            // to-convey/convey/not-communicated/to-communicate/
            // communicate/not-announced/to-announce/announce/
            // broadcast-value/circulate-value/disseminate-value/
            // propagate-value/transmit-value/convey-value/
            // communicate-value/announce-value/bucket-here/
            // cluster-here/namespace-here/instance-here e
            // sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:broadcast|circulated|disseminated|propagated|transmitted|conveyed|communicated|announced)|never[-_ ](?:broadcast|circulated|disseminated|propagated|transmitted|conveyed|communicated|announced)|to[-_ ](?:broadcast|circulate|disseminate|propagate|transmit|convey|communicate|announce)|broadcast|circulate|disseminate|propagate|transmit|convey|communicate|announce|(?:broadcast|circulate|disseminate|propagate|transmit|convey|communicate|announce)[-_ ]value|(?:bucket|cluster|namespace|instance)[-_ ]here)\z/', $normalized) === 1
            // D462: sinonimi not-published/never-published/
            // to-publish/publish/not-proclaimed/to-proclaim/
            // proclaim/not-notified/to-notify/notify/
            // not-informed/to-inform/inform/not-advised/
            // to-advise/advise/not-heralded/to-herald/herald/
            // not-publicized/to-publicize/publicize/
            // not-advertised/to-advertise/advertise/
            // publish-value/proclaim-value/notify-value/
            // inform-value/advise-value/herald-value/
            // publicize-value/advertise-value/tenant-here/
            // project-here/workspace-here/environment-here e
            // sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:published|proclaimed|notified|informed|advised|heralded|publicized|advertised)|never[-_ ](?:published|proclaimed|notified|informed|advised|heralded|publicized|advertised)|to[-_ ](?:publish|proclaim|notify|inform|advise|herald|publicize|advertise)|publish|proclaim|notify|inform|advise|herald|publicize|advertise|(?:publish|proclaim|notify|inform|advise|herald|publicize|advertise)[-_ ]value|(?:tenant|project|workspace|environment)[-_ ]here)\z/', $normalized) === 1
            // D466: sinonimi not-revealed/never-revealed/
            // to-reveal/reveal/not-disclosed/to-disclose/
            // disclose/not-unveiled/to-unveil/unveil/
            // not-exposed/to-expose/expose/not-divulged/
            // to-divulge/divulge/not-reported/to-report/report/
            // not-mentioned/to-mention/mention/not-described/
            // to-describe/describe/reveal-value/disclose-value/
            // unveil-value/expose-value/divulge-value/
            // report-value/mention-value/describe-value/
            // database-here/storage-here/cache-here/queue-here e
            // sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:revealed|disclosed|unveiled|exposed|divulged|reported|mentioned|described)|never[-_ ](?:revealed|disclosed|unveiled|exposed|divulged|reported|mentioned|described)|to[-_ ](?:reveal|disclose|unveil|expose|divulge|report|mention|describe)|reveal|disclose|unveil|expose|divulge|report|mention|describe|(?:reveal|disclose|unveil|expose|divulge|report|mention|describe)[-_ ]value|(?:database|storage|cache|queue)[-_ ]here)\z/', $normalized) === 1
            // D471: sinonimi not-exhibited/never-exhibited/
            // to-exhibit/exhibit/not-uncovered/to-uncover/uncover/
            // not-unmasked/to-unmask/unmask/not-catalogued/
            // to-catalog/catalog/not-enumerated/to-enumerate/
            // enumerate/not-itemized/to-itemize/itemize/
            // not-detailed/to-detail/detail/not-printed/to-print/
            // print/exhibit-value/uncover-value/unmask-value/
            // catalog-value/enumerate-value/itemize-value/
            // detail-value/print-value/client-here/page-here/
            // screen-here/window-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:exhibited|uncovered|unmasked|catalogued|enumerated|itemized|detailed|printed)|never[-_ ](?:exhibited|uncovered|unmasked|catalogued|enumerated|itemized|detailed|printed)|to[-_ ](?:exhibit|uncover|unmask|catalog|enumerate|itemize|detail|print)|exhibit|uncover|unmask|catalog|enumerate|itemize|detail|print|(?:exhibit|uncover|unmask|catalog|enumerate|itemize|detail|print)[-_ ]value|(?:client|page|screen|window)[-_ ]here)\z/', $normalized) === 1
            // D475: sinonimi not-showcased/never-showcased/
            // to-showcase/showcase/not-featured/to-feature/
            // feature/not-spotlighted/to-spotlight/spotlight/
            // not-highlighted/to-highlight/highlight/
            // not-introduced/to-introduce/introduce/
            // not-demonstrated/to-demonstrate/demonstrate/
            // not-illustrated/to-illustrate/illustrate/
            // not-debuted/to-debut/debut/showcase-value/
            // feature-value/spotlight-value/highlight-value/
            // introduce-value/demonstrate-value/
            // illustrate-value/debut-value/browser-here/
            // portal-here/console-here/dashboard-here e
            // sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:showcased|featured|spotlighted|highlighted|introduced|demonstrated|illustrated|debuted)|never[-_ ](?:showcased|featured|spotlighted|highlighted|introduced|demonstrated|illustrated|debuted)|to[-_ ](?:showcase|feature|spotlight|highlight|introduce|demonstrate|illustrate|debut)|showcase|feature|spotlight|highlight|introduce|demonstrate|illustrate|debut|(?:showcase|feature|spotlight|highlight|introduce|demonstrate|illustrate|debut)[-_ ]value|(?:browser|portal|console|dashboard)[-_ ]here)\z/', $normalized) === 1
            // D478: sinonimi not-premiered/never-premiered/
            // to-premiere/premiere/not-launched/to-launch/
            // launch/not-released/to-release/release/
            // not-staged/to-stage/stage/not-screened/
            // to-screen/screen/not-aired/to-air/air/
            // not-previewed/to-preview/preview/not-streamed/
            // to-stream/stream/premiere-value/launch-value/
            // release-value/stage-value/screen-value/air-value/
            // preview-value/stream-value/app-here/web-here/
            // mobile-here/desktop-here e sorelle, esatti
            // ancorati.
            || preg_match('/\A(?:not[-_ ](?:premiered|launched|released|staged|screened|aired|previewed|streamed)|never[-_ ](?:premiered|launched|released|staged|screened|aired|previewed|streamed)|to[-_ ](?:premiere|launch|release|stage|screen|air|preview|stream)|premiere|launch|release|stage|screen|air|preview|stream|(?:premiere|launch|release|stage|screen|air|preview|stream)[-_ ]value|(?:app|web|mobile|desktop)[-_ ]here)\z/', $normalized) === 1
            // D482: sinonimi not-premiered/never-premiered/
            // to-premiere/premiere/not-launched/to-launch/
            // launch/not-released/to-release/release/
            // not-screened/to-screen/screen/not-staged/
            // to-stage/stage/not-streamed/to-stream/stream/
            // not-aired/to-air/air/not-previewed/to-preview/
            // preview/not-teased/to-tease/tease/premiere-value/
            // launch-value/release-value/screen-value/
            // stage-value/stream-value/air-value/preview-value/
            // tease-value/widget-here/panel-here/sidebar-here/
            // header-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:premiered|launched|released|screened|staged|streamed|aired|previewed|teased)|never[-_ ](?:premiered|launched|released|screened|staged|streamed|aired|previewed|teased)|to[-_ ](?:premiere|launch|release|screen|stage|stream|air|preview|tease)|premiere|launch|release|screen|stage|stream|air|preview|tease|(?:premiere|launch|release|screen|stage|stream|air|preview|tease)[-_ ]value|(?:widget|panel|sidebar|header)[-_ ]here)\z/', $normalized) === 1
            // D485: sinonimi not-televised/never-televised/
            // to-televise/televise/not-simulcast/
            // to-simulcast/simulcast/not-podcasted/
            // to-podcast/podcast/not-webcast/to-webcast/
            // webcast/televise-value/simulcast-value/
            // podcast-value/webcast-value/tab-here/
            // tablet-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:televised|simulcast|podcasted|webcast)|never[-_ ](?:televised|simulcast|podcasted|webcast)|to[-_ ](?:televise|simulcast|podcast|webcast)|televise|simulcast|podcast|webcast|(?:televise|simulcast|podcast|webcast)[-_ ]value|(?:tab|tablet)[-_ ]here)\z/', $normalized) === 1
            // D489: sinonimi not-performed/never-performed/
            // to-perform/perform/not-sung/to-sing/sing/
            // not-danced/to-dance/dance/not-recited/
            // to-recite/recite/not-lectured/to-lecture/
            // lecture/not-preached/to-preach/preach/
            // not-rehearsed/to-rehearse/rehearse/
            // not-auditioned/to-audition/audition/
            // not-improvised/to-improvise/improvise/
            // not-narrated/to-narrate/narrate/perform-value/
            // sing-value/dance-value/recite-value/
            // lecture-value/preach-value/rehearse-value/
            // audition-value/improvise-value/narrate-value/
            // footer-here/menu-here/toolbar-here/
            // breadcrumb-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:performed|sung|danced|recited|lectured|preached|rehearsed|auditioned|improvised|narrated)|never[-_ ](?:performed|sung|danced|recited|lectured|preached|rehearsed|auditioned|improvised|narrated)|to[-_ ](?:perform|sing|dance|recite|lecture|preach|rehearse|audition|improvise|narrate)|perform|sing|dance|recite|lecture|preach|rehearse|audition|improvise|narrate|(?:perform|sing|dance|recite|lecture|preach|rehearse|audition|improvise|narrate)[-_ ]value|(?:footer|menu|toolbar|breadcrumb)[-_ ]here)\z/', $normalized) === 1
            // D493: sinonimi not-performed/never-performed/
            // to-perform/perform/not-rehearsed/
            // to-rehearse/rehearse/not-recited/to-recite/
            // recite/not-enacted/to-enact/enact/
            // perform-value/rehearse-value/recite-value/
            // enact-value/aisle-here/foyer-here e sorelle,
            // esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:performed|rehearsed|recited|enacted)|never[-_ ](?:performed|rehearsed|recited|enacted)|to[-_ ](?:perform|rehearse|recite|enact)|perform|rehearse|recite|enact|(?:perform|rehearse|recite|enact)[-_ ]value|(?:aisle|foyer)[-_ ]here)\z/', $normalized) === 1
            // D497: sinonimi not-applauded/never-applauded/
            // to-applaud/applaud e sorelle (cheer/bow/
            // encore/whistle/hum/chant/drum/strum/pluck),
            // applaud-value e sorelle/balcony-here/
            // gallery-here/mezzanine-here/loggia-here,
            // esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:applauded|cheered|bowed|encored|whistled|hummed|chanted|drummed|strummed|plucked)|never[-_ ](?:applauded|cheered|bowed|encored|whistled|hummed|chanted|drummed|strummed|plucked)|to[-_ ](?:applaud|cheer|bow|encore|whistle|hum|chant|drum|strum|pluck)|applaud|cheer|bow|encore|whistle|hum|chant|drum|strum|pluck|(?:applaud|cheer|bow|encore|whistle|hum|chant|drum|strum|pluck)[-_ ]value|(?:balcony|gallery|mezzanine|loggia)[-_ ]here)\z/', $normalized) === 1
            // D499: sinonimi not-acted/never-acted/to-act/act/
            // not-played/never-played/to-play/play/not-directed/
            // never-directed/to-direct/direct/not-choreographed/
            // never-choreographed/to-choreograph/choreograph/
            // act-value/play-value/direct-value/
            // choreograph-value/lobby-here/atrium-here e sorelle,
            // esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:acted|played|directed|choreographed)|never[-_ ](?:acted|played|directed|choreographed)|to[-_ ](?:act|play|direct|choreograph)|act|play|direct|choreograph|(?:act|play|direct|choreograph)[-_ ]value|(?:lobby|atrium)[-_ ]here)\z/', $normalized) === 1
            // D504: sinonimi not-painted/never-painted/to-paint/paint/
            // not-drawn/never-drawn/to-draw/draw/not-sculpted/
            // never-sculpted/to-sculpt/sculpt/not-etched/
            // never-etched/to-etch/etch/paint-value/draw-value/
            // sculpt-value/etch-value/vestibule-here/porch-here e
            // sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:painted|drawn|sculpted|etched)|never[-_ ](?:painted|drawn|sculpted|etched)|to[-_ ](?:paint|draw|sculpt|etch)|paint|draw|sculpt|etch|(?:paint|draw|sculpt|etch)[-_ ]value|(?:vestibule|porch)[-_ ]here)\z/', $normalized) === 1
            // D508: sinonimi not-woven/never-woven/to-weave/weave/
            // not-knitted/never-knitted/to-knit/knit/not-carved/
            // never-carved/to-carve/carve/not-cast/never-cast/
            // to-cast/cast/weave-value/knit-value/carve-value/
            // cast-value/terrace-here/patio-here e sorelle,
            // esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:woven|knitted|carved|cast)|never[-_ ](?:woven|knitted|carved|cast)|to[-_ ](?:weave|knit|carve|cast)|weave|knit|carve|cast|(?:weave|knit|carve|cast)[-_ ]value|(?:terrace|patio)[-_ ]here)\z/', $normalized) === 1
            // D512: sinonimi not-hammered/never-hammered/to-hammer/
            // hammer/not-welded/never-welded/to-weld/weld/
            // not-riveted/never-riveted/to-rivet/rivet/not-glued/
            // never-glued/to-glue/glue/hammer-value/weld-value/
            // rivet-value/glue-value/deck-here/veranda-here e
            // sorelle, esatti ancorati.
            // D516: sinonimi not-soldered/never-soldered/
            // to-solder/solder/not-brazed/never-brazed/
            // to-braze/braze/not-nailed/never-nailed/
            // to-nail/nail/not-screwed/never-screwed/
            // to-screw/screw/solder-value/braze-value/
            // nail-value/screw-value/gazebo-here/
            // pergola-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:soldered|brazed|nailed|screwed)|never[-_ ](?:soldered|brazed|nailed|screwed)|to[-_ ](?:solder|braze|nail|screw)|solder|braze|nail|screw|(?:solder|braze|nail|screw)[-_ ]value|(?:gazebo|pergola)[-_ ]here)\z/', $normalized) === 1
            // D537: sinonimi not-tied/never-tied/to-tie/
            // tie/not-fastened/never-fastened/to-fasten/
            // fasten/not-knotted/never-knotted/to-knot/
            // knot/not-chained/never-chained/to-chain/
            // chain/tie-value/fasten-value/knot-value/
            // chain-value/glasshouse-here/summerhouse-here
            // e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:fastened|knotted|chained|tied)|never[-_ ](?:fastened|knotted|chained|tied)|to[-_ ](?:fasten|knot|chain|tie)|fasten|knot|chain|tie|(?:fasten|knot|chain|tie)[-_ ]value|(?:glasshouse|summerhouse)[-_ ]here)\z/', $normalized) === 1
            // D544: sinonimi not-trussed/never-trussed/
            // to-truss/truss/not-cinched/never-cinched/
            // to-cinch/cinch/not-girded/never-girded/
            // to-gird/gird/not-leashed/never-leashed/
            // to-leash/leash/truss-value/cinch-value/
            // gird-value/leash-value/pavilion-here/
            // portico-here e sorelle, esatti ancorati,
            // forme lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:trussed|cinched|leashed|girded)|never[-_ ](?:trussed|cinched|leashed|girded)|to[-_ ](?:truss|cinch|leash|gird)|truss|cinch|leash|gird|(?:truss|cinch|leash|gird)[-_ ]value|(?:pavilion|portico)[-_ ]here)\z/', $normalized) === 1
            // D547: sinonimi not-harnessed/never-harnessed/
            // to-harness/harness/not-yoked/never-yoked/
            // to-yoke/yoke/not-bridled/never-bridled/
            // to-bridle/bridle/not-saddled/never-saddled/
            // to-saddle/saddle/harness-value/yoke-value/
            // bridle-value/saddle-value/belvedere-here/
            // rotunda-here e sorelle, esatti ancorati,
            // forme lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:harnessed|bridled|saddled|yoked)|never[-_ ](?:harnessed|bridled|saddled|yoked)|to[-_ ](?:harness|bridle|saddle|yoke)|harness|bridle|saddle|yoke|(?:harness|bridle|saddle|yoke)[-_ ]value|(?:belvedere|rotunda)[-_ ]here)\z/', $normalized) === 1
            // D550: sinonimi not-reined/never-reined/
            // to-rein/rein/not-haltered/never-haltered/
            // to-halter/halter/not-collared/never-
            // collared/to-collar/collar/not-muzzled/
            // never-muzzled/to-muzzle/muzzle/rein-value/
            // halter-value/collar-value/muzzle-value/
            // cloister-here/colonnade-here e sorelle,
            // esatti ancorati, lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:muzzled|collared|haltered|reined)|never[-_ ](?:muzzled|collared|haltered|reined)|to[-_ ](?:muzzle|collar|halter|rein)|muzzle|collar|halter|rein|(?:muzzle|collar|halter|rein)[-_ ]value|(?:colonnade|cloister)[-_ ]here)\z/', $normalized) === 1
            // D555: sinonimi not-fettered/never-fettered/
            // to-fetter/fetter/not-shackled/never-
            // shackled/to-shackle/shackle/not-manacled/
            // never-manacled/to-manacle/manacle/not-
            // hobbled/never-hobbled/to-hobble/hobble/
            // fetter-value/shackle-value/manacle-value/
            // hobble-value/arcade-here/narthex-here e
            // sorelle, esatti ancorati, lunghe prime.
            || preg_match('/\A(?:not[-_ ](?:manacled|shackled|fettered|hobbled)|never[-_ ](?:manacled|shackled|fettered|hobbled)|to[-_ ](?:manacle|shackle|fetter|hobble)|manacle|shackle|fetter|hobble|(?:manacle|shackle|fetter|hobble)[-_ ]value|(?:narthex|arcade)[-_ ]here)\z/', $normalized) === 1
            // D558: sinonimi not-pinioned/never-pinioned/
            // to-pinion/pinion/not-trammelled/never-
            // trammelled/to-trammel/trammel/not-roped/
            // never-roped/to-rope/rope/not-docked/never-
            // docked/to-dock/dock/pinion-value/trammel-
            // value/rope-value/dock-value/peristyle-here/
            // pronaos-here e sorelle, esatti ancorati,
            // lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:trammelled|pinioned|docked|roped)|never[-_ ](?:trammelled|pinioned|docked|roped)|to[-_ ](?:trammel|pinion|dock|rope)|trammel|pinion|dock|rope|(?:trammel|pinion|dock|rope)[-_ ]value|(?:peristyle|pronaos)[-_ ]here)\z/', $normalized) === 1
            // D562: sinonimi not-handcuffed/never-
            // handcuffed/to-handcuff/handcuff/not-
            // padlocked/never-padlocked/to-padlock/
            // padlock/not-cuffed/never-cuffed/to-cuff/
            // cuff/not-clasped/never-clasped/to-clasp/
            // clasp/handcuff-value/padlock-value/
            // cuff-value/clasp-value/exedra-here/
            // triforium-here e sorelle, esatti
            // ancorati, lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:handcuffed|padlocked|clasped|cuffed)|never[-_ ](?:handcuffed|padlocked|clasped|cuffed)|to[-_ ](?:handcuff|padlock|clasp|cuff)|handcuff|padlock|clasp|cuff|(?:handcuff|padlock|clasp|cuff)[-_ ]value|(?:triforium|exedra)[-_ ]here)\z/', $normalized) === 1
            // D564: sinonimi not-gagged/never-
            // gagged/to-gag/gag/not-staked/
            // never-staked/to-stake/stake/not-
            // berthed/never-berthed/to-berth/
            // berth/not-girthed/never-girthed/
            // to-girth/girth/gag-value/
            // stake-value/berth-value/girth-
            // value/apse-here/transept-here e
            // sorelle, esatti ancorati, lunghe
            // prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:berthed|girthed|gagged|staked)|never[-_ ](?:berthed|girthed|gagged|staked)|to[-_ ](?:berth|girth|stake|gag)|berth|girth|stake|gag|(?:berth|girth|stake|gag)[-_ ]value|(?:transept|apse)[-_ ]here)\z/', $normalized) === 1
            // D567: sinonimi not-stitched/never-
            // stitched/to-stitch/stitch/not-
            // quilted/never-quilted/to-quilt/
            // quilt/not-embroidered/never-
            // embroidered/to-embroider/embroider/
            // not-crocheted/never-crocheted/to-
            // crochet/crochet/stitch-value/
            // quilt-value/embroider-value/
            // crochet-value/clerestory-here/
            // ambulatory-here e sorelle, esatti
            // ancorati, lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:embroidered|crocheted|stitched|quilted)|never[-_ ](?:embroidered|crocheted|stitched|quilted)|to[-_ ](?:embroider|crochet|stitch|quilt)|embroider|crochet|stitch|quilt|(?:embroider|crochet|stitch|quilt)[-_ ]value|(?:clerestory|ambulatory)[-_ ]here)\z/', $normalized) === 1
            // D570: sinonimi not-darned/never-
            // darned/to-darn/darn/not-mended/
            // never-mended/to-mend/mend/not-
            // hemmed/never-hemmed/to-hem/hem/
            // not-sewn/never-sewn/to-sew/sew/
            // darn-value/mend-value/hem-value/
            // sew-value/gallery-here/loggia-here
            // e sorelle, esatti ancorati, lunghe
            // prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:darned|mended|hemmed|sewn)|never[-_ ](?:darned|mended|hemmed|sewn)|to[-_ ](?:darn|mend|hem|sew)|darn|mend|hem|sew|(?:darn|mend|hem|sew)[-_ ]value|(?:gallery|loggia)[-_ ]here)\z/', $normalized) === 1
            // D572: sinonimi not-spun/never-spun/
            // to-spin/spin/not-felted/never-felted/
            // to-felt/felt/not-dyed/never-dyed/
            // to-dye/dye/not-bleached/never-
            // bleached/to-bleach/bleach/spin-value/
            // felt-value/dye-value/bleach-value/
            // fernery-here/palmhouse-here e sorelle,
            // esatti ancorati, lunghe prime.
            || preg_match('/\A(?:not[-_ ](?:bleached|felted|spun|dyed)|never[-_ ](?:bleached|felted|spun|dyed)|to[-_ ](?:bleach|felt|spin|dye)|bleach|felt|spin|dye|(?:bleach|felt|spin|dye)[-_ ]value|(?:palmhouse|fernery)[-_ ]here)\z/', $normalized) === 1
            // D575: sinonimi not-washed/never-washed/
            // to-wash/wash/not-rinsed/never-rinsed/
            // to-rinse/rinse/not-soaked/never-soaked/
            // to-soak/soak/not-laundered/never-
            // laundered/to-launder/launder/wash-value/
            // rinse-value/soak-value/launder-value/
            // arbor-here/coldhouse-here e sorelle,
            // esatti ancorati, lunghe prime.
            || preg_match('/\A(?:not[-_ ](?:laundered|washed|rinsed|soaked)|never[-_ ](?:laundered|washed|rinsed|soaked)|to[-_ ](?:launder|rinse|wash|soak)|launder|rinse|wash|soak|(?:launder|rinse|wash|soak)[-_ ]value|(?:coldhouse|arbor)[-_ ]here)\z/', $normalized) === 1
            // D578: sinonimi not-ironed/never-ironed/
            // to-iron/iron/not-pressed/never-pressed/
            // to-press/press/not-steamed/never-
            // steamed/to-steam/steam/not-starched/
            // never-starched/to-starch/starch/iron-
            // value/press-value/steam-value/starch-
            // value/bothy-here/kiosk-here e sorelle,
            // esatti ancorati, lunghe prime.
            || preg_match('/\A(?:not[-_ ](?:starched|pressed|steamed|ironed)|never[-_ ](?:starched|pressed|steamed|ironed)|to[-_ ](?:starch|press|steam|iron)|starch|press|steam|iron|(?:starch|press|steam|iron)[-_ ]value|(?:bothy|kiosk)[-_ ]here)\z/', $normalized) === 1
            // D581: sinonimi not-folded/never-folded/
            // to-fold/fold/not-hung/never-hung/
            // to-hang/hang/not-dried/never-dried/
            // to-dry/dry/not-creased/never-creased/
            // to-crease/crease/fold-value/hang-
            // value/dry-value/crease-value/cabin-
            // here/lodge-here e sorelle, esatti
            // ancorati, lunghe prime.
            || preg_match('/\A(?:not[-_ ](?:creased|folded|dried|hung)|never[-_ ](?:creased|folded|dried|hung)|to[-_ ](?:crease|fold|hang|dry)|crease|fold|hang|dry|(?:crease|fold|hang|dry)[-_ ]value|(?:cabin|lodge)[-_ ]here)\z/', $normalized) === 1
            // D541: sinonimi not-bound/never-bound/to-bind/
            // bind/not-lashed/never-lashed/to-lash/lash/
            // not-hitched/never-hitched/to-hitch/hitch/
            // not-tethered/never-tethered/to-tether/tether/
            // bind-value/lash-value/hitch-value/tether-value/
            // sunroom-here/wintergarden-here e sorelle, esatti
            // ancorati, forme lunghe prime delle corte.
            || preg_match('/\A(?:not[-_ ](?:tethered|hitched|lashed|bound)|never[-_ ](?:tethered|hitched|lashed|bound)|to[-_ ](?:tether|hitch|bind|lash)|tether|hitch|bind|lash|(?:tether|hitch|bind|lash)[-_ ]value|(?:wintergarden|sunroom)[-_ ]here)\z/', $normalized) === 1
            // D533: sinonimi not-strapped/never-strapped/
            // to-strap/strap/not-buckled/never-buckled/
            // to-buckle/buckle/not-anchored/never-anchored/
            // to-anchor/anchor/not-moored/never-moored/
            // to-moor/moor/strap-value/buckle-value/
            // anchor-value/moor-value/greenhouse-here/
            // hothouse-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:strapped|buckled|anchored|moored)|never[-_ ](?:strapped|buckled|anchored|moored)|to[-_ ](?:strap|buckle|anchor|moor)|strap|buckle|anchor|moor|(?:strap|buckle|anchor|moor)[-_ ]value|(?:greenhouse|hothouse)[-_ ]here)\z/', $normalized) === 1
            // D527: sinonimi not-clamped/never-clamped/
            // to-clamp/clamp/not-pinned/never-pinned/
            // to-pin/pin/not-pegged/never-pegged/to-peg/
            // peg/not-latched/never-latched/to-latch/
            // latch/clamp-value/pin-value/peg-value/
            // latch-value/conservatory-here/orangery-here
            // e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:clamped|pinned|pegged|latched)|never[-_ ](?:clamped|pinned|pegged|latched)|to[-_ ](?:clamp|pin|peg|latch)|clamp|pin|peg|latch|(?:clamp|pin|peg|latch)[-_ ]value|(?:conservatory|orangery)[-_ ]here)\z/', $normalized) === 1
            // D519: sinonimi not-taped/never-taped/to-tape/
            // tape/not-stapled/never-stapled/to-staple/staple/
            // not-bolted/never-bolted/to-bolt/bolt/not-dowelled/
            // never-dowelled/to-dowel/dowel/tape-value/
            // staple-value/bolt-value/dowel-value/solarium-here/
            // courtyard-here e sorelle, esatti ancorati.
            || preg_match('/\A(?:not[-_ ](?:taped|stapled|bolted|dowelled)|never[-_ ](?:taped|stapled|bolted|dowelled)|to[-_ ](?:tape|staple|bolt|dowel)|tape|staple|bolt|dowel|(?:tape|staple|bolt|dowel)[-_ ]value|(?:solarium|courtyard)[-_ ]here)\z/', $normalized) === 1
            || preg_match('/\A(?:not[-_ ](?:hammered|welded|riveted|glued)|never[-_ ](?:hammered|welded|riveted|glued)|to[-_ ](?:hammer|weld|rivet|glue)|hammer|weld|rivet|glue|(?:hammer|weld|rivet|glue)[-_ ]value|(?:deck|veranda)[-_ ]here)\z/', $normalized) === 1
            || preg_match('/\A(.)\1{5,}\z/', $normalized) === 1
            || preg_match('/\A(x{4,}|0{6,}|1{6,}|-{6,})\z/', $normalized) === 1
            || str_contains($normalized, 'example')
            || str_starts_with($normalized, 'your-')
            || str_starts_with($normalized, 'your_')
            || str_starts_with($normalized, '${')
            || (str_starts_with($normalized, '<') && str_ends_with($normalized, '>'));
    }

    /**
     * D224: canale log che non scrive da nessuna parte, anche in
     * forma composta: driver null/ignoto, stack senza nessun
     * canale vero (vuoto, ignoto, in tondo, di soli null) e
     * single/daily su /dev/null. Uno stack con almeno un canale
     * vero accanto a null scrive.
     * D226: anche lo stack misto con un figlio ignoto, non stringa
     * o in tondo accanto a quello vero (la risoluzione muore
     * prima di scrivere) e il canale senza destinazione (single/
     * daily senza path, path cartella o /dev/null in altra
     * grafia, slack senza url, monolog/custom senza handler/via o
     * con handler inesistente o NullHandler con spazi ai bordi).
     * D230: anche handler esistente ma non HandlerInterface, via
     * custom non invocabile, formatter di tipo sbagliato, level
     * invalido o sopra error (il fallimento del backup e' error:
     * critical/emergency lo scartano), action_level invalido o
     * sopra error (il fingers-crossed non scatta mai) e url
     * slack non https vero.
     * D232: anche handler/formatter/via astratti o interfacce del
     * tipo giusto (is_a vero, istanziazione morta), tap e
     * processors di tipo sbagliato, astratti o non lista e
     * handler_with/formatter_with non array.
     * D235: anche `with` non array, level sopra error o invalido
     * e stream/filename su /dev/null in with/handler_with, e
     * chiavi ignote in with/handler_with/formatter_with che il
     * container ignora in silenzio.
     * D238: anche chiavi di canale che LogManager non legge per
     * quel driver (levels accanto a level, path su slack,
     * level/formatter su stack, bubble sul canale monolog,
     * formatter/action_level su errorlog): dichiarazione morta
     * accanto a quella buona.
     * D242: anche liste del canale (channels dello stack, tap,
     * processors) con chiavi associative o sparse.
     *
     * @param  array<mixed, mixed>  $channels
     * @param  list<string>  $seen
     */
    private function logChannelDiscards(string $name, array $channels, array $seen): bool
    {
        if (\in_array($name, $seen, true) || ! \is_array($channels[$name] ?? null)) {
            return true;
        }
        $channel = $channels[$name];
        $driver = \is_string($channel['driver'] ?? null)
            ? mb_strtolower(trim($channel['driver'])) : '';
        if ($driver === 'stack') {
            $nested = $channel['channels'] ?? null;
            // D242: channels dello stack e' una lista, chiavi
            // associative o sparse sono dichiarazione morta.
            // D244: canale stack duplicato nella lista annidata.
            if (! \is_array($nested) || $nested === [] || ! array_is_list($nested)
                || \count($nested) !== \count(array_unique($nested, SORT_REGULAR))) {
                return true;
            }
            // D232: tap/processors malformati dello stack stesso
            // muoiono alla risoluzione prima di scrivere.
            if ($this->logTapProcessorsMalformed($channel)) {
                return true;
            }
            $writes = false;
            foreach ($nested as $child) {
                // D226: figlio ignoto, non stringa o in tondo: lo
                // stack dichiarato non si risolve, anche con un
                // canale vero accanto.
                if (! \is_string($child) || ! \array_key_exists($child, $channels)
                    || \in_array($child, [...$seen, $name], true)
                    || $this->logChannelMalformed($child, $channels, [...$seen, $name])) {
                    return true;
                }
                if (! $this->logChannelDiscards($child, $channels, [...$seen, $name])) {
                    $writes = true;
                }
            }

            return ! $writes;
        }
        // D230: canale non risolvibile (handler/via/formatter di
        // tipo sbagliato, level/action_level invalido, url slack
        // non https) o con level/action_level sopra error: muore
        // alla risoluzione o scarta il fallimento del backup.
        if ($this->logChannelMalformed($name, $channels, $seen)
            || $this->logLevelDiscards($channel)) {
            return true;
        }
        if (\in_array($driver, ['single', 'daily'], true)) {
            $path = $channel['path'] ?? null;

            return ! \is_string($path) || trim($path) === ''
                || $this->normalizePath(trim($path)) === '/dev/null'
                || is_dir(trim($path));
        }
        if ($driver === 'slack') {
            $url = $channel['url'] ?? null;

            return ! \is_string($url) || trim($url) === '';
        }

        // D224: il canale null di Laravel e' driver monolog con
        // NullHandler, non driver null: scarta allo stesso modo.
        if ($driver === 'monolog' || $driver === 'custom') {
            $handler = $channel['handler'] ?? $channel['via'] ?? null;
            if ($handler instanceof \Closure || \is_object($handler)) {
                return false;
            }
            if (! \is_string($handler) || trim($handler) === '') {
                return true;
            }
            $handler = ltrim(trim($handler), '\\');

            return mb_strtolower($handler) === 'monolog\\handler\\nullhandler'
                || ! class_exists($handler);
        }

        return ! \in_array($driver, ['syslog', 'errorlog'], true);
    }

    /**
     * D226: canale log dichiarato ma non risolvibile dal runtime
     * (figlio stack ignoto/non stringa/in tondo, single/daily
     * senza path vero, slack senza url, monolog/custom senza
     * handler vero, driver ignoto): dentro uno stack muore alla
     * risoluzione anche accanto a un canale vero, a differenza
     * del canale null che si risolve e scarta in silenzio.
     *
     * @param  array<mixed, mixed>  $channels
     * @param  list<string>  $seen
     */
    private function logChannelMalformed(string $name, array $channels, array $seen): bool
    {
        if (\in_array($name, $seen, true) || ! \is_array($channels[$name] ?? null)) {
            return true;
        }
        $channel = $channels[$name];
        $driver = \is_string($channel['driver'] ?? null)
            ? mb_strtolower(trim($channel['driver'])) : '';
        if ($driver === 'stack') {
            $nested = $channel['channels'] ?? null;
            if (! \is_array($nested) || ! array_is_list($nested)
                || \count($nested) !== \count(array_unique($nested, SORT_REGULAR))) {
                return true;
            }
            // D232: tap/processors dello stack stesso si
            // applicano alla risoluzione come quelli dei figli.
            if ($this->logTapProcessorsMalformed($channel)) {
                return true;
            }
            foreach ($nested as $child) {
                if (! \is_string($child) || ! \array_key_exists($child, $channels)
                    || $this->logChannelMalformed($child, $channels, [...$seen, $name])) {
                    return true;
                }
            }

            return false;
        }
        // D232: tap/processors e *_with non array muoiono alla
        // risoluzione, come level e formatter di D230.
        if ($this->logTapProcessorsMalformed($channel)) {
            return true;
        }
        // D230: level/action_level fuori vocabolario Laravel
        // (nome esatto o assente) muore alla risoluzione, come
        // un formatter che non e' FormatterInterface.
        if ($this->logLevelMalformed($channel) || $this->logFormatterMalformed($channel)) {
            return true;
        }
        if (\in_array($driver, ['single', 'daily'], true)) {
            $path = $channel['path'] ?? null;

            return ! \is_string($path) || trim($path) === ''
                || is_dir(trim($path));
        }
        if ($driver === 'slack') {
            $url = $channel['url'] ?? null;

            // D230: url non https vero non e' un webhook slack.
            return ! \is_string($url) || trim($url) === ''
                || filter_var(trim($url), FILTER_VALIDATE_URL) === false
                || ! str_starts_with(mb_strtolower(trim($url)), 'https://');
        }
        if ($driver === 'monolog' || $driver === 'custom') {
            $handler = $channel['handler'] ?? $channel['via'] ?? null;
            if ($handler instanceof \Closure) {
                return false;
            }
            if (\is_object($handler)) {
                // D230: oggetto handler vero o via invocabile,
                // non un oggetto qualunque.
                return $driver === 'monolog'
                    ? ! $handler instanceof HandlerInterface
                    : ! \is_callable($handler);
            }
            if (! \is_string($handler) || trim($handler) === '') {
                return true;
            }
            $handler = ltrim(trim($handler), '\\');
            if (! class_exists($handler)) {
                return true;
            }

            // D230: handler esistente ma non HandlerInterface
            // muore in createMonologDriver; via custom esistente
            // ma non invocabile muore in createCustomDriver.
            // D232: astratta o interfaccia del tipo giusto
            // (AbstractHandler, Seeder) supera is_a/method_exists
            // e muore all'istanziazione nel container.
            if ((new \ReflectionClass($handler))->isAbstract()) {
                return true;
            }

            return $driver === 'monolog'
                ? ! is_a($handler, 'Monolog\\Handler\\HandlerInterface', true)
                : ! method_exists($handler, '__invoke');
        }

        return ! \in_array($driver, ['syslog', 'errorlog'], true);
    }

    /**
     * D230: level/action_level dichiarati fuori dal vocabolario
     * esatto di Laravel (debug..emergency): la risoluzione muore
     * con InvalidArgumentException, anche dentro uno stack.
     *
     * @param  array<mixed, mixed>  $channel
     */
    private function logLevelMalformed(array $channel): bool
    {
        foreach (['level', 'action_level'] as $key) {
            if (\array_key_exists($key, $channel)
                && ! \in_array($channel[$key], ['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * D230: level o action_level sopra error scartano il
     * fallimento del backup (error) o non fanno mai scattare il
     * fingers-crossed: il canale si risolve e non scrive cio'
     * che conta, come il canale null.
     *
     * @param  array<mixed, mixed>  $channel
     */
    private function logLevelDiscards(array $channel): bool
    {
        foreach (['level', 'action_level'] as $key) {
            if (\in_array($channel[$key] ?? null, ['critical', 'alert', 'emergency'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * D230: formatter dichiarato che non e' FormatterInterface
     * (o 'default') muore in prepareHandler alla risoluzione.
     *
     * @param  array<mixed, mixed>  $channel
     */
    private function logFormatterMalformed(array $channel): bool
    {
        if (! \array_key_exists('formatter', $channel) || $channel['formatter'] === 'default') {
            return false;
        }
        $formatter = $channel['formatter'];
        if (\is_object($formatter)) {
            return ! $formatter instanceof FormatterInterface;
        }

        if (! \is_string($formatter)
            || ! is_a(ltrim(trim($formatter), '\\'), 'Monolog\\Formatter\\FormatterInterface', true)) {
            return true;
        }

        // D232: FormatterInterface stessa o un formatter
        // astratto supera is_a e muore all'istanziazione.
        return (new \ReflectionClass(ltrim(trim($formatter), '\\')))->isAbstract();
    }

    /**
     * D232: tap e processors dichiarati che il runtime non puo'
     * applicare: non lista, voce non stringa/oggetto, classe
     * inesistente, astratta o non invocabile (tap) / non
     * ProcessorInterface ne' invocabile (processors), e
     * handler_with/formatter_with non array. Muoiono alla
     * risoluzione anche dentro uno stack (D226).
     *
     * @param  array<mixed, mixed>  $channel
     */
    private function logTapProcessorsMalformed(array $channel): bool
    {
        // D238: chiave di canale che LogManager non legge per quel
        // driver, ignorata in silenzio come quella ignota in
        // with/handler_with di D235.
        if ($this->logChannelUnknownKeys($channel)) {
            return true;
        }
        // D235: anche `with`, il fratello che LogManager fonde in
        // handler_with (createMonologDriver): non array muore in
        // array_merge come handler_with non array di D232.
        foreach (['handler_with', 'formatter_with', 'with'] as $key) {
            if (\array_key_exists($key, $channel) && ! \is_array($channel[$key])) {
                return true;
            }
        }
        $driver = \is_string($channel['driver'] ?? null)
            ? mb_strtolower(trim($channel['driver'])) : '';
        if ($driver === 'monolog') {
            // D235: level sopra error o invalido in with/
            // handler_with scarta il fallimento del backup (o
            // muore in toMonologLevel) anche con level del canale
            // buono, stream/filename su /dev/null non scrive, e
            // una chiave che il costruttore dell'handler non ha il
            // container la ignora in silenzio: dichiarazione
            // morta accanto a quella buona (D208).
            foreach (['with', 'handler_with'] as $key) {
                $with = $channel[$key] ?? null;
                if (! \is_array($with)) {
                    continue;
                }
                if (\array_key_exists('level', $with)
                    && $this->logWithLevelDiscards($with['level'])) {
                    return true;
                }
                foreach (['stream', 'filename'] as $destination) {
                    $value = $with[$destination] ?? null;
                    if (\is_string($value)
                        && (trim($value) === ''
                            || $this->normalizePath(trim($value)) === '/dev/null')) {
                        return true;
                    }
                }
                if ($this->logWithUnknownKeys($with, $channel['handler'] ?? null)) {
                    return true;
                }
            }
        }
        // D235: chiave ignota anche in formatter_with, ignorata
        // dal container come quella di handler_with.
        $formatterWith = $channel['formatter_with'] ?? null;
        if (\is_array($formatterWith)
            && $this->logWithUnknownKeys($formatterWith, $channel['formatter'] ?? null)) {
            return true;
        }
        if (\array_key_exists('tap', $channel)) {
            // D242: tap e processors sono liste, chiavi
            // associative o sparse sono dichiarazione morta.
            if (! \is_array($channel['tap']) || ! array_is_list($channel['tap'])) {
                return true;
            }
            // D244: tap/processors duplicati nella lista annidata,
            // anche con backslash iniziale diverso.
            $seenTap = [];
            foreach ($channel['tap'] as $tap) {
                $fingerprint = \is_string($tap) ? mb_strtolower(ltrim(trim($tap), '\\')) : (\is_object($tap) ? 'obj:'.spl_object_id($tap) : 'altro');
                if (\in_array($fingerprint, $seenTap, true)) {
                    return true;
                }
                $seenTap[] = $fingerprint;
                if ($tap instanceof \Closure) {
                    continue;
                }
                if (\is_object($tap)) {
                    if (! \is_callable($tap)) {
                        return true;
                    }

                    continue;
                }
                if (! \is_string($tap) || trim($tap) === ''
                    || ! class_exists(ltrim(trim($tap), '\\'))
                    || (new \ReflectionClass(ltrim(trim($tap), '\\')))->isAbstract()
                    || ! method_exists(ltrim(trim($tap), '\\'), '__invoke')) {
                    return true;
                }
            }
        }
        if (\array_key_exists('processors', $channel)) {
            if (! \is_array($channel['processors']) || ! array_is_list($channel['processors'])) {
                return true;
            }
            $seenProcessors = [];
            foreach ($channel['processors'] as $processor) {
                $fingerprint = \is_string($processor) ? mb_strtolower(ltrim(trim($processor), '\\')) : (\is_object($processor) ? 'obj:'.spl_object_id($processor) : 'altro');
                if (\in_array($fingerprint, $seenProcessors, true)) {
                    return true;
                }
                $seenProcessors[] = $fingerprint;
                if ($processor instanceof \Closure) {
                    continue;
                }
                if (\is_object($processor)) {
                    if (! \is_callable($processor)) {
                        return true;
                    }

                    continue;
                }
                if (! \is_string($processor) || trim($processor) === ''
                    || ! class_exists(ltrim(trim($processor), '\\'))
                    || (new \ReflectionClass(ltrim(trim($processor), '\\')))->isAbstract()
                    || (! is_a(ltrim(trim($processor), '\\'), 'Monolog\\Processor\\ProcessorInterface', true)
                        && ! method_exists(ltrim(trim($processor), '\\'), '__invoke'))) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * D238: chiavi che LogManager legge davvero per ogni driver
     * (create*Driver, prepareHandler, tap, parseChannel): una
     * chiave fuori elenco (levels accanto a level, path su slack,
     * level/formatter/processors su stack, bubble e
     * replace_placeholders sul canale monolog, formatter e
     * action_level su errorlog dove prepareHandler non riceve la
     * config) nessuno la legge e la dichiarazione sembra
     * verificata senza esserlo (D208). Il driver custom passa
     * tutta la config alla factory via: non si giudica da qui.
     *
     * @param  array<mixed, mixed>  $channel
     */
    private function logChannelUnknownKeys(array $channel): bool
    {
        $driver = \is_string($channel['driver'] ?? null)
            ? mb_strtolower(trim($channel['driver'])) : '';
        // processors resta comune a ogni driver come in D232,
        // che lo verifica di tipo ovunque.
        $common = ['driver', 'name', 'tap', 'processors'];
        $prepared = ['action_level', 'stop_buffering', 'formatter', 'formatter_with'];
        $allowed = match ($driver) {
            'stack' => [...$common, 'channels', 'ignore_exceptions'],
            'single' => [...$common, ...$prepared, 'path', 'level', 'bubble', 'permission', 'locking', 'replace_placeholders'],
            'daily' => [...$common, ...$prepared, 'path', 'level', 'bubble', 'permission', 'locking', 'replace_placeholders', 'days', 'max_files'],
            'monthly' => [...$common, ...$prepared, 'path', 'level', 'bubble', 'permission', 'locking', 'replace_placeholders', 'max_files'],
            'slack' => [...$common, ...$prepared, 'url', 'channel', 'username', 'attachment', 'emoji', 'short', 'context', 'level', 'bubble', 'exclude_fields', 'replace_placeholders'],
            'syslog' => [...$common, ...$prepared, 'facility', 'level', 'replace_placeholders'],
            'errorlog' => [...$common, 'type', 'level', 'replace_placeholders'],
            'monolog' => [...$common, ...$prepared, 'handler', 'with', 'handler_with', 'level'],
            default => null,
        };
        if ($allowed === null) {
            return false;
        }
        foreach (array_keys($channel) as $key) {
            if (! \is_string($key) || ! \in_array($key, $allowed, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * D235: level dichiarato in with/handler_with che scarta il
     * fallimento del backup (error) o che toMonologLevel rifiuta:
     * nome sopra error o fuori vocabolario, intero Monolog sopra
     * error o fuori mappa, enum Level sopra error, altro tipo.
     */
    private function logWithLevelDiscards(mixed $level): bool
    {
        if ($level instanceof Level) {
            return $level->value >= 500;
        }
        if (\is_string($level)) {
            return ! \in_array(mb_strtolower(trim($level)), ['debug', 'info', 'notice', 'warning', 'error'], true);
        }
        if (\is_int($level)) {
            return ! \in_array($level, [100, 200, 250, 300, 400], true);
        }

        return true;
    }

    /**
     * D235: chiave di with/handler_with/formatter_with che il
     * costruttore della classe dichiarata non ha: il container la
     * ignora in silenzio e la dichiarazione sembra verificata
     * senza esserlo (D208). Oggetto/closure e costruttore
     * variadico non si giudicano da qui.
     *
     * @param  array<mixed, mixed>  $with
     */
    private function logWithUnknownKeys(array $with, mixed $class): bool
    {
        if ($with === [] || ! \is_string($class) || trim($class) === '') {
            return false;
        }
        $class = ltrim(trim($class), '\\');
        if (! class_exists($class)) {
            return false;
        }
        $constructor = (new \ReflectionClass($class))->getConstructor();
        if ($constructor === null) {
            return true;
        }
        $parameters = [];
        foreach ($constructor->getParameters() as $parameter) {
            if ($parameter->isVariadic()) {
                return false;
            }
            $parameters[] = $parameter->getName();
        }
        foreach (array_keys($with) as $key) {
            if (! \is_string($key) || ! \in_array($key, $parameters, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * D221: classe dichiarata del tipo che il runtime chiama.
     * Esistente ma di un altro tipo (una data come notifica, health
     * check o compressore) muore al primo giro come l'inesistente
     * di D216. Il vocabolario spatie noto resta accettato anche con
     * vendor disallineato dal lock, come il notifiable di
     * default (D216).
     *
     * @param  list<string>  $vocabulary
     */
    private function declaredClassIs(string $class, string $base, array $vocabulary): bool
    {
        $class = ltrim($class, '\\');

        return \in_array($class, $vocabulary, true)
            || (class_exists($class) && is_subclass_of($class, $base));
    }

    /** D221: notifiable con una rotta vera per gli allarmi. */
    private function notifiableIsValid(string $class): bool
    {
        if (! class_exists($class)) {
            return false;
        }
        if (is_subclass_of($class, 'Spatie\\Backup\\Notifications\\Notifiable')) {
            return true;
        }
        $current = $class;
        while ($current !== false) {
            if (\in_array('Illuminate\\Notifications\\Notifiable', class_uses($current) ?: [], true)) {
                return true;
            }
            $current = get_parent_class($current);
        }

        return false;
    }

    private function present(mixed $value): bool
    {
        return \is_string($value) && trim($value) !== '';
    }

    /**
     * D200: una lista config e' valida solo se ogni voce e' gia'
     * nella forma esatta che il runtime usa: stringa non vuota,
     * senza spazi ai bordi (strings() li ripuliva solo qui) e
     * senza doppioni.
     */
    private function malformedStringList(mixed $value): bool
    {
        // D242: lista con chiavi associative o sparse
        // (['primary' => 'backup'], [4 => 'backup']): i valori si
        // leggevano e le chiavi, dichiarazione morta accanto a
        // quella buona (D208), nessuno le nominava.
        if (! \is_array($value) || ! array_is_list($value)) {
            return true;
        }
        foreach ($value as $item) {
            if (! \is_string($item) || trim($item) === '' || trim($item) !== $item) {
                return true;
            }
        }

        return \count($value) !== \count(array_unique($value));
    }

    /**
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        if (! \is_array($value)) {
            return [];
        }

        return array_values(array_filter(
            array_map(static fn (mixed $item): string => \is_string($item) ? trim($item) : '', $value),
            static fn (string $item): bool => $item !== '',
        ));
    }
}
