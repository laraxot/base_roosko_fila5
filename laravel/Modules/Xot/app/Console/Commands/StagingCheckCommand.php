<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction;

use function Safe\preg_match;
use function Safe\realpath as safeRealpath;

/**
 * Controlla che l'installazione con APP_ENV=staging sia isolata dalla produzione (REQ-37/38,
 * module_quaeris_fila5#75). Esce 1 se c'e' anche una sola violazione: va lanciato prima di aprire lo staging e a
 * ogni promozione (promozione senza questo exit 0 non e' una promozione collaudata).
 * Fuori da staging non fa niente (exit 0), ma un APP_ENV che sembra staging (stage,
 * preprod) esce 1: dire «niente da controllare» li' e' un via libera falso.
 * Non apre connessioni: legge solo la configurazione, DB_URL e username inclusi
 * (scartarli lasciava invisibile il puntamento vero a produzione).
 *
 * Quinto giro #75: alias APP_ENV (Staging, staging_eu), transport del mailer
 * risolto (log con transport smtp consegna), APP_URL, unix_socket, varianti
 * read/write e presenza password (mai il valore) passano all'Action; l'exit 0
 * dichiara che prova la configurazione, non host/GRANT/dati reali.
 */
final class StagingCheckCommand extends Command
{
    protected $signature = 'xot:staging:check';

    protected $description = 'Verifica che lo staging non punti a database di produzione, non abbia debug, non spedisca mail vere e abbia cookie di sessione sicuri';

    public function handle(GetStagingViolationsByEnvironmentAction $violationsOf): int
    {
        if (! app()->environment('staging')) {
            $env = strtolower(trim((string) app()->environment()));
            // Cluster BZ #75: anche la forma incollata (prestaging,
            // stagingprod) e l'alias italiano collaudo sono staging
            // dichiarato male, non un ambiente da ignorare.
            if (preg_match('/(staging|preprod|pre-production|collaudo)/', $env) === 1
                || preg_match('/(^|[-_.])(stage|stg|pre-prod|preproduction|qa|uat)([-_.]|\d|$)/', $env) === 1) {
                $this->error('APP_ENV='.$env.' sembra staging ma non e\' staging: isolamento non verificato, correggere APP_ENV in staging.');

                return self::FAILURE;
            }
            $this->info('APP_ENV non e\' staging: niente da controllare.');

            return self::SUCCESS;
        }

        $violations = $violationsOf->execute(
            config('app.debug') === true,
            \is_string(config('mail.default')) ? config('mail.default') : '',
            $this->connections(),
            \is_string(config('staging.database_suffix')) ? config('staging.database_suffix') : '_staging',
            $this->strings(config('staging.production_databases')),
            $this->strings(config('staging.production_hosts')),
            $this->strings(config('staging.allowed_mailers')),
            [
                'secure' => config('session.secure') === true,
                'encrypt' => config('session.encrypt') === true,
                'http_only' => config('session.http_only') === true,
                'same_site' => \is_string(config('session.same_site')) ? config('session.same_site') : null,
            ],
            \is_string(config('app.key')) ? config('app.key') : null,
            \is_string(config('app.url')) ? config('app.url') : '',
            $this->mailerTransport(),
            $this->runtime(),
            // #396: cookie di sessione e URL dedicato ai gestori.
            \is_string(config('session.domain')) ? config('session.domain') : null,
            $this->strings(config('staging.production_app_hosts')),
        );

        foreach ($violations as $violation) {
            $this->error($violation);
        }

        if ($violations !== []) {
            return self::FAILURE;
        }

        $this->info('Configurazione staging isolata dalla produzione (non prova host, GRANT o assenza di dati reali: staging reale da dimostrare sull\'ambiente).');

        return self::SUCCESS;
    }

    /**
     * @return array<string, array{driver?: string|null, database?: string|null, host?: list<string>, url?: string|null, urls?: list<string>, username?: string|null, port?: int|string|null, unix_socket?: string|null, password_declared?: bool, variants?: list<array{database?: string|null, host?: list<mixed>, username?: string|null, unix_socket?: string|null, url?: string|null, password_declared?: bool, port?: int|string|null}>}>
     */
    private function connections(): array
    {
        $configured = config('database.connections');
        if (! \is_array($configured)) {
            return [];
        }

        $narrowed = [];
        foreach ($configured as $name => $connection) {
            if (! \is_string($name) || ! \is_array($connection)) {
                continue;
            }

            $database = \is_string($connection['database'] ?? null) ? $connection['database'] : null;
            // Sqlite symlink a un file di produzione con nome staging: conta il
            // percorso reale, non il nome del link.
            if (\is_string($connection['driver'] ?? null) && mb_strtolower(trim($connection['driver'])) === 'sqlite'
                && $database !== null && $database !== ':memory:' && is_file($database)) {
                try {
                    $database = safeRealpath($database);
                } catch (\Throwable) {
                    // Percorso non risolvibile: resta quello dichiarato, lo giudica l'Action.
                }
            }
            $narrowed[$name] = [
                'driver' => \is_string($connection['driver'] ?? null) ? $connection['driver'] : null,
                'database' => $database,
                'host' => self::hosts($connection),
                // DB_URL scavalca host/database: scartarlo rendeva il check cieco.
                'url' => \is_string($connection['url'] ?? null) ? $connection['url'] : null,
                'urls' => self::urls($connection),
                'username' => \is_string($connection['username'] ?? null) ? $connection['username'] : null,
                'port' => \is_int($connection['port'] ?? null) || \is_string($connection['port'] ?? null) ? $connection['port'] : null,
                'unix_socket' => \is_string($connection['unix_socket'] ?? null) ? $connection['unix_socket'] : null,
                // Solo presenza: il valore della password non lascia la config.
                'password_declared' => self::passwordDeclared($connection['password'] ?? null),
                'variants' => self::variants($connection),
            ];
        }

        return $narrowed;
    }

    /**
     * Password dichiarata davvero: un placeholder di `.env.staging.example`
     * (`__DB_PASSWORD__`, `changeme`) non prova credenziali separate
     * (cluster BZ #75). Solo presenza, mai il valore fuori dalla config.
     */
    private static function passwordDeclared(mixed $password): bool
    {
        if (! \is_string($password) || trim($password) === '') {
            return false;
        }
        $normalized = strtolower(trim($password));

        return preg_match('/\A__[a-z0-9_]+__\z/', $normalized) !== 1
            && ! \in_array($normalized, ['changeme', 'change-me', 'placeholder', 'todo', 'tbd', 'xxx', 'n/a', 'null', 'none', 'undefined'], true)
            && ! str_contains($normalized, 'placeholder')
            && ! str_starts_with($normalized, 'your-')
            && ! str_starts_with($normalized, 'your_')
            && ! str_starts_with($normalized, '${')
            && ! (str_starts_with($normalized, '<') && str_ends_with($normalized, '>'));
    }

    /**
     * Tutti gli host dichiarati da una connessione: `host` stringa o lista, piu' le
     * varianti read/write di Laravel. Ridurli a null quando sono una lista lasciava
     * la connessione senza controllo sull'host (module_quaeris_fila5#75).
     *
     * @param  array<mixed>  $connection
     * @return list<string>
     */
    private static function hosts(array $connection): array
    {
        $hosts = [];
        foreach ([$connection, ...self::variantParts($connection)] as $part) {
            if (! \is_array($part)) {
                continue;
            }

            $host = $part['host'] ?? null;
            foreach (\is_array($host) ? $host : [$host] as $candidate) {
                if (\is_string($candidate) && trim($candidate) !== '') {
                    $hosts[] = $candidate;
                }
            }
        }

        return array_values(array_unique($hosts));
    }

    /**
     * URL read/write: anche loro scavalcano host e database dichiarati.
     *
     * @param  array<mixed>  $connection
     * @return list<string>
     */
    private static function urls(array $connection): array
    {
        $urls = [];
        foreach (self::variantParts($connection) as $part) {
            if (\is_array($part) && \is_string($part['url'] ?? null) && trim($part['url']) !== '') {
                $urls[] = $part['url'];
            }
        }

        return array_values(array_unique($urls));
    }

    /**
     * Varianti read/write dichiarate: database, username, socket e URL propri
     * scavalcano la base e vanno controllati come la base.
     *
     * @param  array<mixed>  $connection
     * @return list<array{database?: string|null, host?: list<mixed>, username?: string|null, unix_socket?: string|null, url?: string|null, password_declared?: bool, port?: int|string|null}>
     */
    private static function variants(array $connection): array
    {
        $variants = [];
        foreach (self::variantParts($connection) as $part) {
            // Solo le chiavi dichiarate nella variante: le altre le eredita
            // dalla base (merge Laravel) e sono gia' controllate li'.
            // Cluster BD: host dichiarato (anche vuoto) va passato grezzo,
            // filtrarlo lo faceva sembrare ereditato dalla base.
            $variant = [];
            if (\array_key_exists('host', $part)) {
                $host = $part['host'];
                $variant['host'] = \is_array($host) ? array_values($host) : [$host];
            }
            foreach (['database', 'username', 'unix_socket', 'url'] as $key) {
                if (\array_key_exists($key, $part)) {
                    $variant[$key] = \is_string($part[$key]) ? $part[$key] : null;
                }
            }
            if (\array_key_exists('port', $part)) {
                $variant['port'] = \is_int($part['port']) || \is_string($part['port']) ? $part['port'] : null;
            }
            if (\array_key_exists('password', $part)) {
                $variant['password_declared'] = self::passwordDeclared($part['password']);
            }
            $variants[] = $variant;
        }

        return $variants;
    }

    /**
     * Le varianti read/write dichiarate, appiattite: Laravel ammette anche
     * una lista di configurazioni e ne sceglie una a caso (cluster AN), quindi
     * ogni voce va controllata, non solo la forma singola.
     *
     * @param  array<mixed>  $connection
     * @return list<array<mixed>>
     */
    private static function variantParts(array $connection): array
    {
        $parts = [];
        foreach (['read', 'write'] as $name) {
            $part = $connection[$name] ?? null;
            if (! \is_array($part)) {
                continue;
            }
            if (array_is_list($part)) {
                foreach ($part as $item) {
                    if (\is_array($item)) {
                        $parts[] = $item;
                    }
                }
            } else {
                $parts[] = $part;
            }
        }

        return $parts;
    }

    /**
     * Transport effettivo del mailer di default, risolto ricorsivamente su
     * failover/roundrobin: un mailer chiamato log con transport smtp consegna.
     *
     * @param  list<string>  $seen
     */
    private function mailerTransport(?string $mailer = null, array $seen = []): string
    {
        $mailer ??= \is_string(config('mail.default')) ? trim(config('mail.default')) : '';
        if ($mailer === '' || \in_array($mailer, $seen, true)) {
            return '';
        }
        $config = config("mail.mailers.{$mailer}");
        if (! \is_array($config)) {
            return '';
        }
        $transport = \is_string($config['transport'] ?? null) ? mb_strtolower(trim($config['transport'])) : '';
        if (\in_array($transport, ['failover', 'roundrobin'], true)) {
            // Cluster BD: failover senza mailer non consegna a nessuno,
            // non e' un mailer log.
            $children = array_filter(\is_array($config['mailers'] ?? null) ? $config['mailers'] : [], \is_string(...));
            if ($children === []) {
                return '';
            }
            foreach ($children as $child) {
                if (! \is_string($child)) {
                    continue;
                }
                $childTransport = $this->mailerTransport($child, [...$seen, $mailer]);
                if (! \in_array($childTransport, ['log', 'array', 'null'], true)) {
                    return $childTransport;
                }
            }

            return 'log';
        }

        return $transport;
    }

    /**
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        if (! \is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, \is_string(...)));
    }

    /**
     * D21 (#75): coda, cache e disco di default dichiarati alla Action:
     * senza, uno staging con database isolato poteva eseguire i job di
     * produzione o scrivere sul bucket di produzione. Solo nomi/prefissi,
     * mai credenziali.
     *
     * @return array{queue_connection: string|null, queue_prefix: string|null, cache_store: string|null, cache_prefix: string|null, default_disk: string|null, disk_bucket: string|null, session_driver: string|null, session_connection: string|null}
     */
    private function runtime(): array
    {
        $queue = \is_string(config('queue.default')) ? config('queue.default') : null;
        $disk = \is_string(config('filesystems.default')) ? config('filesystems.default') : null;
        $prefix = config('database.redis.options.prefix');
        $bucket = $disk !== null ? config('filesystems.disks.'.$disk.'.bucket') : null;

        return [
            'queue_connection' => $queue,
            'queue_prefix' => \is_string($prefix) ? $prefix : null,
            'cache_store' => \is_string(config('cache.default')) ? config('cache.default') : null,
            'cache_prefix' => \is_string(config('cache.prefix')) ? config('cache.prefix') : null,
            'default_disk' => $disk,
            'disk_bucket' => \is_string($bucket) ? $bucket : null,
            // D29 (#75): anche il driver sessione si dichiara, sempre.
            'session_driver' => \is_string(config('session.driver')) ? config('session.driver') : null,
            'session_connection' => \is_string(config('session.connection')) ? config('session.connection')
                : (\is_string(config('session.store')) ? config('session.store') : null),
        ];
    }
}
