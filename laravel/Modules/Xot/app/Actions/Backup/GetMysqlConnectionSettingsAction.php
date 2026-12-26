<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\ConfigurationUrlParser;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Parametri MySQL di una connessione come li aprirebbe Laravel, per i comandi
 * di ripristino (module_quaeris_fila5#169/#170).
 *
 * Quinto giro QA avversaria: ogni comando rileggeva la configurazione a modo
 * suo e sbagliare server o database era facile. `database:restore` ignorava
 * la query di DB_URL (`?database=`, `?host=`, `?driver=` vincono in Laravel),
 * decodificava la password con urldecode (`+` letterale diventava spazio),
 * non conosceva l'alias `mysql2` ne' read/write e con host multiplo
 * ripiegava su 127.0.0.1; `backup:restore-test` ignorava url, socket e SSL
 * del tutto. Qui la configurazione passa da ConfigurationUrlParser di
 * Laravel (stessa precedenza: campi, componenti url, query), poi dalla
 * configurazione write se read/write e' dichiarata, e cio' che resta
 * ambiguo (host multiplo, write multipla, driver non MySQL, valori con
 * a-capo) e' un errore nominato, non un default inventato.
 */
final class GetMysqlConnectionSettingsAction
{
    use QueueableAction;

    /**
     * @return array{settings: array{database: string, host: string, port: string, username: string, password: string, socket: string, ssl_ca: string, ssl_cert: string, ssl_key: string, ssl_mode: string, charset: string}|null, error: string|null}
     */
    public function execute(string $connection): array
    {
        $config = config('database.connections.'.$connection);
        if (! \is_array($config)) {
            return $this->failure(sprintf('La connessione `%s` non esiste in config/database.php.', $connection));
        }

        $parsed = $this->parse($config);
        if ($parsed === null) {
            return $this->failure(sprintf('La connessione `%s` ha un DB_URL non interpretabile: non si ripristina a indovinare.', $connection));
        }
        $config = $parsed;

        if (isset($config['read']) || isset($config['write'])) {
            $write = $config['write'] ?? null;
            if (! \is_array($write) || isset($write[0])) {
                // Write assente o multipla: Laravel sceglierebbe a caso o
                // non partirebbe; il ripristino non indovina il server.
                return $this->failure(sprintf('La connessione `%s` dichiara read/write senza una write univoca: non si ripristina a indovinare.', $connection));
            }
            $config = array_merge($config, $write);
            unset($config['read'], $config['write']);
            $parsed = $this->parse($config);
            if ($parsed === null) {
                return $this->failure(sprintf('La connessione `%s` ha un DB_URL write non interpretabile: non si ripristina a indovinare.', $connection));
            }
            $config = $parsed;
        }

        if (! \in_array($config['driver'] ?? null, ['mysql', 'mariadb'], true)) {
            return $this->failure(sprintf('`%s` non e\' una connessione MySQL: questo comando ripristina solo dump MySQL.', $connection));
        }

        if (\is_array($config['host'] ?? null)) {
            return $this->failure(sprintf('La connessione `%s` dichiara piu\' host: non si ripristina su un server scelto a caso.', $connection));
        }

        // Sesto giro #169/#170: un valore non scalare non e' un valore
        // assente. Prima unix_socket/ssl_*/charset/porta/password come
        // array o bool venivano ignorati e il ripristino ripiegava su
        // TCP senza SSL, charset e porta di default, password vuota:
        // server e garanzie diverse da quelle dichiarate, in silenzio.
        foreach (['database', 'host', 'port', 'username', 'password', 'unix_socket', 'charset', 'sslmode', 'ssl_mode', 'ssl_ca', 'ssl-ca', 'ssl_cert', 'ssl-cert', 'ssl_key', 'ssl-key'] as $key) {
            if (isset($config[$key]) && ! \is_string($config[$key]) && ! \is_int($config[$key])) {
                return $this->failure(sprintf('La connessione `%s` ha `%s` non scalare: non si ripristina a indovinare.', $connection, $key));
            }
        }
        if (isset($config['options']) && ! \is_array($config['options'])) {
            return $this->failure(sprintf('La connessione `%s` ha `options` non interpretabile: non si ripristina.', $connection));
        }
        $options = \is_array($config['options'] ?? null) ? $config['options'] : [];
        $initCommandKey = \defined('Pdo\\Mysql::ATTR_INIT_COMMAND') ? \constant('Pdo\\Mysql::ATTR_INIT_COMMAND') : 1002;
        if (isset($options[$initCommandKey]) && $options[$initCommandKey] !== '') {
            // Un init-command puo' cambiare database e sessione in Laravel:
            // il client mysql non lo replica, quindi la prova non sarebbe
            // sulla connessione dichiarata.
            return $this->failure(sprintf('La connessione `%s` dichiara un init-command PDO: il ripristino non lo replica e non indovina.', $connection));
        }
        // Nono giro #169: opzioni PDO MySQL attive che il client mysql
        // del ripristino non traduce (ssl capath/cipher, chiave pubblica
        // RSA, local infile e sua directory, compressione, multi-
        // statement e simili) sparivano in silenzio: Laravel aprirebbe
        // la connessione con quelle garanzie, il ripristino senza.
        // Chiavi opzione non intere idem: PDO le ignorerebbe o
        // esploderebbe, qui chiudono. Tradotte restano solo CA/cert/key
        // SSL e la verifica certificato, controllate sotto; le opzioni
        // generiche PDO (< 1000) non cambiano destinazione ne' sessione.
        foreach ($options as $optionKey => $optionValue) {
            if (! \is_int($optionKey)) {
                return $this->failure(sprintf('La connessione `%s` ha una chiave opzione PDO non intera: non si ripristina a indovinare.', $connection));
            }
            $translated = [1002, 1007, 1008, 1009, 1014];
            $active = $optionValue !== null && $optionValue !== false && $optionValue !== '' && $optionValue !== 0;
            if ($optionKey >= 1000 && ! \in_array($optionKey, $translated, true) && $active) {
                return $this->failure(sprintf('La connessione `%s` dichiara un opzione PDO MySQL (%d) che il ripristino non traduce: non si ripristina senza.', $connection, $optionKey));
            }
        }
        $verifyCertKey = \defined('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? \constant('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') : 1014;
        $sslOptionKeys = [1009, 1008, 1007];
        foreach ($sslOptionKeys as $sslOptionKey) {
            if (isset($options[$sslOptionKey]) && (! \is_string($options[$sslOptionKey]) || $options[$sslOptionKey] === '')) {
                return $this->failure(sprintf('La connessione `%s` ha un percorso SSL PDO non valido: non si ripristina senza la verifica dichiarata.', $connection));
            }
        }

        $database = $this->scalar($config['database'] ?? null);
        $host = $this->scalar($config['host'] ?? null) ?? '127.0.0.1';
        $port = $this->scalar($config['port'] ?? null) ?? '3306';
        $username = $this->scalar($config['username'] ?? null) ?? '';
        $password = $this->scalar($config['password'] ?? null) ?? '';
        $socket = $this->scalar($config['unix_socket'] ?? null) ?? '';
        $charset = $this->scalar($config['charset'] ?? null) ?? 'utf8mb4';
        $sslMode = strtoupper($this->scalar($config['sslmode'] ?? $config['ssl_mode'] ?? null) ?? '');

        [$sslCa, $sslCert, $sslKey] = $this->sslPaths($config);

        if ($database === null || $database === '' || $username === '' || ($socket === '' && $host === '')) {
            return $this->failure(sprintf('La connessione `%s` non dichiara database, utente e destinazione completi.', $connection));
        }
        foreach ([$database, $host, $username, $password, $socket, $sslCa, $sslCert, $sslKey] as $value) {
            if (str_contains($value, "\n") || str_contains($value, "\r") || str_contains($value, "\0")) {
                return $this->failure(sprintf('La connessione `%s` ha un valore con a-capo: non si ripristina.', $connection));
            }
        }
        // Il nome finisce come argomento posizionale di mysql: un valore che
        // sembra un'opzione (--init-command=...) non e' un database.
        if (preg_match('/^[A-Za-z0-9_$]{1,64}$/', $database) !== 1) {
            return $this->failure(sprintf('La connessione `%s` ha un nome di database non valido: `%s`.', $connection, $database));
        }
        if ($socket === '' && preg_match('/^[A-Za-z0-9._:\[\]-]+$/', $host) !== 1) {
            return $this->failure(sprintf('La connessione `%s` ha un host non valido per il client mysql.', $connection));
        }
        if ($socket !== '' && ! str_starts_with($socket, '/')) {
            return $this->failure(sprintf('La connessione `%s` ha un socket non assoluto: non si ripristina a indovinare.', $connection));
        }
        if (preg_match('/^[A-Za-z0-9_]+$/', $charset) !== 1) {
            return $this->failure(sprintf('La connessione `%s` ha un charset non valido per il client mysql.', $connection));
        }
        if (! ctype_digit($port) || (int) $port < 1 || (int) $port > 65_535) {
            return $this->failure(sprintf('La connessione `%s` ha una porta non valida.', $connection));
        }
        if ($sslMode !== '' && ! \in_array($sslMode, ['DISABLED', 'PREFERRED', 'REQUIRED', 'VERIFY_CA', 'VERIFY_IDENTITY'], true)) {
            return $this->failure(sprintf('La connessione `%s` ha uno sslmode non valido per il client mysql.', $connection));
        }
        if (isset($options[$verifyCertKey])) {
            $verifyCert = $options[$verifyCertKey];
            if (! \is_bool($verifyCert)) {
                return $this->failure(sprintf('La connessione `%s` ha la verifica certificato PDO non booleana: non si ripristina.', $connection));
            }
            if ($verifyCert && $sslCa === '' && ! \in_array($sslMode, ['VERIFY_CA', 'VERIFY_IDENTITY'], true)) {
                return $this->failure(sprintf('La connessione `%s` chiede la verifica del certificato senza CA ne sslmode di verifica: non si ripristina senza.', $connection));
            }
            if (! $verifyCert && \in_array($sslMode, ['VERIFY_CA', 'VERIFY_IDENTITY'], true)) {
                return $this->failure(sprintf('La connessione `%s` dichiara sslmode di verifica ma disattiva la verifica PDO: configurazione contraddittoria.', $connection));
            }
        }

        return [
            'settings' => [
                'database' => $database,
                'host' => $host,
                'port' => $port,
                'username' => $username,
                'password' => $password,
                'socket' => $socket,
                'ssl_ca' => $sslCa,
                'ssl_cert' => $sslCert,
                'ssl_key' => $sslKey,
                'ssl_mode' => $sslMode,
                'charset' => $charset,
            ],
            'error' => null,
        ];
    }

    /**
     * Database dichiarati da ogni connessione (base, read, write, DB_URL e
     * sua query): un bersaglio di prova non puo' essere nessuno di questi.
     * Null se una configurazione non si interpreta: non verificabile = chiuso.
     *
     * @return list<string>|null
     */
    public function configuredDatabases(): ?array
    {
        $connections = config('database.connections');
        if (! \is_array($connections)) {
            // Sesto giro: non interpretabile = chiuso anche qui. Prima
            // tornava lista vuota e ogni bersaglio risultava libero.
            return null;
        }

        $names = [];
        foreach ($connections as $settings) {
            if (! \is_array($settings)) {
                return null;
            }
            $variants = [$settings];
            foreach (['read', 'write'] as $type) {
                $sub = $settings[$type] ?? null;
                if (isset($settings[$type]) && ! \is_array($sub)) {
                    return null;
                }
                if (\is_array($sub)) {
                    // Singola o lista di alternative: tutti i database
                    // dichiarati sono dell'applicazione.
                    foreach (isset($sub[0]) ? $sub : [$sub] as $alternative) {
                        if (! \is_array($alternative)) {
                            return null;
                        }
                        $variants[] = array_merge($settings, $alternative);
                    }
                }
            }
            foreach ($variants as $variant) {
                unset($variant['read'], $variant['write']);
                $parsed = $this->parse($variant);
                if ($parsed === null) {
                    return null;
                }
                if (isset($parsed['database']) && ! \is_string($parsed['database']) && ! \is_int($parsed['database'])) {
                    return null;
                }
                $database = $this->scalar($parsed['database'] ?? null);
                if ($database !== null && $database !== '') {
                    $names[] = $database;
                }
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * @param  array<mixed, mixed>  $config
     * @return array<string, mixed>|null
     */
    private function parse(array $config): ?array
    {
        $stringKeyed = [];
        foreach ($config as $key => $value) {
            if (\is_string($key)) {
                $stringKeyed[$key] = $value;
            }
        }
        try {
            return (new ConfigurationUrlParser)->parseConfiguration($stringKeyed);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array{0: string, 1: string, 2: string}
     */
    private function sslPaths(array $config): array
    {
        $ca = $this->scalar($config['ssl_ca'] ?? $config['ssl-ca'] ?? null) ?? '';
        $cert = $this->scalar($config['ssl_cert'] ?? $config['ssl-cert'] ?? null) ?? '';
        $key = $this->scalar($config['ssl_key'] ?? $config['ssl-key'] ?? null) ?? '';

        $options = \is_array($config['options'] ?? null) ? $config['options'] : [];
        foreach ($options as $option => $value) {
            if (! \is_string($value) || $value === '') {
                continue;
            }
            // Le chiavi PDO MySQL SSL sono costanti intere: si riconoscono
            // per valore, senza dipendere da quale costante espone PHP.
            $caKey = \defined('Pdo\\Mysql::ATTR_SSL_CA') ? \constant('Pdo\\Mysql::ATTR_SSL_CA') : (\defined('PDO::MYSQL_ATTR_SSL_CA') ? \constant('PDO::MYSQL_ATTR_SSL_CA') : null);
            $certKey = \defined('Pdo\\Mysql::ATTR_SSL_CERT') ? \constant('Pdo\\Mysql::ATTR_SSL_CERT') : (\defined('PDO::MYSQL_ATTR_SSL_CERT') ? \constant('PDO::MYSQL_ATTR_SSL_CERT') : null);
            $keyKey = \defined('Pdo\\Mysql::ATTR_SSL_KEY') ? \constant('Pdo\\Mysql::ATTR_SSL_KEY') : (\defined('PDO::MYSQL_ATTR_SSL_KEY') ? \constant('PDO::MYSQL_ATTR_SSL_KEY') : null);
            if ($option === $caKey) {
                $ca = $value;
            } elseif ($option === $certKey) {
                $cert = $value;
            } elseif ($option === $keyKey) {
                $key = $value;
            }
        }

        return [$ca, $cert, $key];
    }

    private function scalar(mixed $value): ?string
    {
        return \is_string($value) || \is_int($value) ? (string) $value : null;
    }

    /**
     * @return array{settings: null, error: string}
     */
    private function failure(string $error): array
    {
        return ['settings' => null, 'error' => $error];
    }
}
