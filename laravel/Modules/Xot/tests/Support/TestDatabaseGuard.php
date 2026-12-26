<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ConfigurationUrlParser;
use RuntimeException;

/**
 * Guardia di bootstrap dei test: si ferma prima del primo test se una
 * connessione puo' raggiungere un database che non e' usa-e-getta.
 *
 * Il DB reale e quello di test vivono sullo stesso server con lo stesso
 * account (che ha DROP): li separa solo il nome. Vedi
 * `Modules/Xot/docs/testing/difese-database-nei-test.md`.
 *
 * Due controlli per ogni connessione non sqlite (driver, database e host effettivi: l'URL vince):
 * 1. il database finisce per `_test` (o e' un DB usa-e-getta di pest-scratch-db.sh);
 * 2. l'host e' locale: un .env.testing copiato che punta a un server remoto (staging, produzione)
 *    si ferma qui anche se il nome finisce per `_test`. Altri host ammessi: `TEST_DB_ALLOWED_HOSTS`
 *    (separati da virgola), per esempio un servizio CI.
 */
final class TestDatabaseGuard
{
    /**
     * Connessioni che leggono una variabile DB_* non definita in `.env.testing`
     * e quindi ricadono su un nome reale (config/localhost/database.php).
     */
    private const array ALLOWED_CONNECTIONS = ['liveuser_general'];

    /** Prefisso dei database temporanei creati da `bashscripts/tools/pest-scratch-db.sh`. */
    private const array ALLOWED_PREFIXES = ['claude_scratch_pest_'];

    /**
     * Host considerati locali: la macchina stessa e i nomi di servizio di docker compose, che
     * esistono solo dentro la rete dei container.
     */
    private const array LOCAL_HOSTS = ['', 'localhost', '127.0.0.1', '::1', '[::1]', 'mysql', 'mariadb', 'db', 'database', 'pgsql', 'postgres'];

    /**
     * @param  array<string, array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null, read?: array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null}, write?: array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null}}>  $connections
     * @param  list<string>  $allowedHosts  host remoti ammessi in piu' (TEST_DB_ALLOWED_HOSTS)
     */
    public static function assert(string $env, array $connections, array $allowedHosts = []): void
    {
        if ($env !== 'testing') {
            throw new RuntimeException(
                \sprintf('Test bootstrap refused: APP_ENV is "%s", expected "testing".', $env),
            );
        }

        foreach ($connections as $name => $connection) {
            if (\in_array($name, self::ALLOWED_CONNECTIONS, true)) {
                continue;
            }

            [$driver, $database, $host] = self::resolve($connection);

            // #399 swarm10-n: sqlite su file reale non e' usa-e-getta
            // solo perche' il driver e' sqlite: percorso senza _test
            // nel nome file si ferma come gli altri database.
            if ($driver === 'sqlite' && $database !== null && $database !== '' && $database !== ':memory:'
                && ! self::isThrowawaySqliteFile($database)) {
                throw new RuntimeException(\sprintf(
                    'Test bootstrap refused: connection "%s" (sqlite) -> database file "%s", which does not end with "_test".',
                    $name,
                    $database,
                ));
            }
            if ($driver === null || $driver === 'sqlite' || $database === null || $database === '' || $database === ':memory:') {
                continue;
            }

            if (! self::isThrowaway($database)) {
                throw new RuntimeException(\sprintf(
                    'Test bootstrap refused: connection "%s" (%s) -> database "%s", which does not end with "_test".',
                    $name,
                    $driver,
                    $database,
                ));
            }

            // Ogni host effettivo conta: principale, lista host Laravel e
            // host read/write separati (quaeris-tv/base_quaeris_fila5#399:
            // un read remoto con database _test non deve passare).
            self::assertHosts($name, $driver, self::hosts($connection, \is_string($host) ? $host : null), $allowedHosts);

            // Onda AH (#399): Laravel fonde read/write sopra la
            // connessione principale, database e url compresi. Guardare
            // solo l'host del lato lasciava passare un read/write verso
            // il database reale con la principale _test dichiarata.
            foreach (['read', 'write'] as $sideName) {
                $side = $connection[$sideName] ?? null;
                if (! \is_array($side) || $side === []) {
                    continue;
                }
                $merged = \array_merge($connection, $side);
                unset($merged['read'], $merged['write']);
                [$sideDriver, $sideDatabase, $sideHost] = self::resolve($merged);
                if ($sideDriver === 'sqlite' && $sideDatabase !== null && $sideDatabase !== ''
                    && $sideDatabase !== ':memory:' && ! self::isThrowawaySqliteFile($sideDatabase)) {
                    throw new RuntimeException(\sprintf(
                        'Test bootstrap refused: connection "%s" (sqlite, %s) -> database file "%s", which does not end with "_test".',
                        $name,
                        $sideName,
                        $sideDatabase,
                    ));
                }
                if ($sideDriver === null || $sideDriver === 'sqlite' || $sideDatabase === null || $sideDatabase === '' || $sideDatabase === ':memory:') {
                    continue;
                }
                if (! self::isThrowaway($sideDatabase)) {
                    throw new RuntimeException(\sprintf(
                        'Test bootstrap refused: connection "%s" (%s, %s) -> database "%s", which does not end with "_test".',
                        $name,
                        $sideDriver,
                        $sideName,
                        $sideDatabase,
                    ));
                }
                self::assertHosts($name.' ('.$sideName.')', $sideDriver, self::hosts($merged, \is_string($sideHost) ? $sideHost : null), $allowedHosts);
            }
        }
    }

    /**
     * @param  list<string>  $hosts
     * @param  list<string>  $allowedHosts
     */
    private static function assertHosts(string $name, string $driver, array $hosts, array $allowedHosts): void
    {
        foreach ($hosts as $candidate) {
            $candidate = \strtolower(\trim($candidate));
            // #399 swarm10-n: loopback 127.0.0.0/8 e localhost. sono
            // locali; 0.0.0.0 e' ambiguo (bind, non destinazione) e
            // non passa come host locale dichiarato.
            $isLoopback = \Safe\preg_match('/^127\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $candidate) === 1
                || $candidate === 'localhost.';
            if ($candidate === '0.0.0.0'
                || (! $isLoopback && ! \in_array($candidate, self::LOCAL_HOSTS, true)
                    && ! \in_array($candidate, \array_map('strtolower', $allowedHosts), true))) {
                throw new RuntimeException(\sprintf(
                    'Test bootstrap refused: connection "%s" (%s) -> host "%s" is not local. Tests never touch remote databases; add the host to TEST_DB_ALLOWED_HOSTS only for a disposable CI server.',
                    $name,
                    $driver,
                    $candidate,
                ));
            }
        }
    }

    /** File sqlite usa-e-getta: segmento test nel nome (test_data.sqlite, quaeris_test.sqlite). */
    private static function isThrowawaySqliteFile(string $database): bool
    {
        $stem = \Safe\preg_replace('/\.(sqlite3?|db)$/i', '', basename($database));

        return \is_string($stem) && $stem !== '_test' && $stem !== 'test'
            && \Safe\preg_match('/(^|_)test(_|$)/', $stem) === 1;
    }

    private static function isThrowaway(string $database): bool
    {
        // "_test" nudo o con estensione sqlite: nessun nome proprio,
        // non identifica un database usa-e-getta dichiarato.
        $stem = \Safe\preg_replace('/\.(sqlite3?|db)$/i', '', $database);
        if (\is_string($stem) && \str_ends_with($stem, '_test') && $stem !== '_test') {
            return true;
        }

        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (\str_starts_with($database, $prefix)) {
                return true;
            }
        }

        return false;
    }

    public static function assertApplication(Application $app): void
    {
        $env = $app->environment();
        if (! \is_string($env)) {
            throw new RuntimeException('Test bootstrap refused: the application environment is not a string.');
        }

        $config = $app->make('config');
        if (! $config instanceof Repository) {
            throw new RuntimeException('Test bootstrap refused: the config repository is not bound.');
        }

        $allowed = \getenv('TEST_DB_ALLOWED_HOSTS');
        $allowedHosts = \is_string($allowed) && $allowed !== ''
            ? \array_values(\array_filter(\array_map('trim', \explode(',', $allowed)), static fn (string $h): bool => $h !== ''))
            : [];

        self::assert($env, self::narrowConnections($config->get('database.connections')), $allowedHosts);
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return array{string|null, string|null, string|null} driver, database e host effettivi (l'URL vince, come a runtime)
     */
    private static function resolve(array $connection): array
    {
        $driver = is_string($connection['driver'] ?? null) ? $connection['driver'] : null;
        $database = is_string($connection['database'] ?? null) ? $connection['database'] : null;
        $host = is_string($connection['host'] ?? null) ? $connection['host'] : null;
        $url = is_string($connection['url'] ?? null) ? $connection['url'] : null;

        if ($url === null || $url === '') {
            return [$driver, $database, $host];
        }

        $parsed = (new ConfigurationUrlParser)->parseConfiguration(['url' => $url]);

        $urlDriver = $parsed['driver'] ?? null;
        $urlDatabase = $parsed['database'] ?? null;
        $urlHost = $parsed['host'] ?? null;

        return [
            \is_string($urlDriver) ? $urlDriver : $driver,
            \is_string($urlDatabase) ? $urlDatabase : $database,
            \is_string($urlHost) ? $urlHost : $host,
        ];
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return list<string>
     */
    private static function hosts(array $connection, ?string $resolvedHost): array
    {
        $hosts = [$resolvedHost ?? ''];
        foreach (['host', 'read', 'write'] as $key) {
            $side = $connection[$key] ?? null;
            $value = $key === 'host' ? $side : (is_array($side) ? ($side['host'] ?? null) : null);
            if (\is_string($value)) {
                $hosts[] = $value;
            } elseif (\is_array($value)) {
                foreach ($value as $host) {
                    if (\is_string($host)) {
                        $hosts[] = $host;
                    }
                }
            }
        }

        return $hosts;
    }

    /**
     * @return array<string, array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null, read?: array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null}, write?: array{driver?: string|null, database?: string|null, url?: string|null, host?: string|list<string>|null}}>
     */
    private static function narrowConnections(mixed $connections): array
    {
        if (! \is_array($connections)) {
            return [];
        }

        $narrowed = [];
        foreach ($connections as $name => $connection) {
            if (! \is_string($name) || ! \is_array($connection)) {
                continue;
            }

            $host = static fn (mixed $value): string|array|null => \is_string($value)
                ? $value
                : (\is_array($value) ? \array_values(\array_filter($value, 'is_string')) : null);
            // Onda AH (#399): database/url del lato read/write vanno
            // conservati, altrimenti la guardia non li vede mai.
            $side = static fn (mixed $value): array => [
                'driver' => \is_array($value) && \is_string($value['driver'] ?? null) ? $value['driver'] : null,
                'database' => \is_array($value) && \is_string($value['database'] ?? null) ? $value['database'] : null,
                'url' => \is_array($value) && \is_string($value['url'] ?? null) ? $value['url'] : null,
                'host' => $host(\is_array($value) ? ($value['host'] ?? null) : null),
            ];
            $narrowed[$name] = [
                'driver' => \is_string($connection['driver'] ?? null) ? $connection['driver'] : null,
                'database' => \is_string($connection['database'] ?? null) ? $connection['database'] : null,
                'url' => \is_string($connection['url'] ?? null) ? $connection['url'] : null,
                'host' => $host($connection['host'] ?? null),
                'read' => $side($connection['read'] ?? null),
                'write' => $side($connection['write'] ?? null),
            ];
        }

        return $narrowed;
    }
}
