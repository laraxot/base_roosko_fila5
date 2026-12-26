<?php

declare(strict_types=1);
/**
 * @see https://github.com/paulvl/backup/blob/master/src/Console/Commands/MysqlDump.php
 */

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

use function Safe\chmod;
use function Safe\fclose;
use function Safe\file_put_contents;
use function Safe\fileperms;
use function Safe\filesize;
use function Safe\fopen;
use function Safe\gzclose;
use function Safe\gzopen;
use function Safe\gzwrite;
use function Safe\mkdir;
use function Safe\preg_match;
use function Safe\realpath as safeRealpath;
use function Safe\tempnam;
use function Safe\unlink;

class DatabaseBackUpCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dump your Mysql database to a file';

    /**
     * Execute the console command.
     *
     * Process esegue mysqldump senza shell. Solo stdout alimenta gzip, a blocchi.
     * Un errore di mysqldump o di compressione invalida l'intero backup.
     *
     * Terzo giro #73: la password non sta piu' in argv (visibile in `ps` a chiunque
     * sul server) ne' nei log. Viaggia in un file `--defaults-extra-file` creato
     * 0600 e cancellato a fine corsa; utente, host, database e percorso sono
     * argomenti separati, la porta configurata viene usata davvero, la cartella
     * nasce 0750 e il file 0600 con timestamp al secondo (niente sovrascrittura
     * dello stesso giorno). Resta il percorso legacy manuale, un solo database e
     * non cifrato: il backup REQ-31/32 e' spatie/laravel-backup schedulato.
     *
     * Quinto giro #73: DB_URL, unix_socket e varianti read/write scavalcano
     * host/database dichiarati e questo comando li ignorava, dumpando un altro
     * database o fallendo in silenzio: ora rifiuta nominato prima di eseguire.
     * Password con newline iniettava opzioni nel file credenziali, un database
     * che sembra un'opzione mysqldump e directory/file symlink verso public
     * (dump servito dal web) vengono rifiutati; il file nasce 0600 prima del
     * dump e un dump fallito non lascia un .gz parziale che sembra un backup.
     * La CA SSL configurata viaggia nel file defaults 0600, mai in argv.
     */
    public function handle(): int
    {
        $connection = config('database.connections.mysql');
        $connection = \is_array($connection) ? $connection : [];
        $user = $connection['username'] ?? null;
        $password = $connection['password'] ?? null;
        $host = $connection['host'] ?? null;
        $database = $connection['database'] ?? null;
        $port = $connection['port'] ?? null;
        $port = is_numeric($port) ? (int) $port : 3306;

        // Cio' che scavalca la dichiarazione e questo comando non sa onorare:
        // meglio un rifiuto nominato che un dump del database sbagliato.
        if (\is_string($connection['url'] ?? null) && trim($connection['url']) !== '') {
            $this->error('database:backup fallito: DB_URL presente, il dump legacy userebbe host/database dichiarati e non quelli dell\'URL. Usare backup:run o rimuovere DB_URL.');

            return self::FAILURE;
        }
        if (\is_string($connection['unix_socket'] ?? null) && trim($connection['unix_socket']) !== '') {
            $this->error('database:backup fallito: unix_socket presente, il dump legacy via TCP puo\' venire da un altro server. Usare backup:run o rimuovere DB_SOCKET.');

            return self::FAILURE;
        }
        if (\is_array($connection['read'] ?? null) || \is_array($connection['write'] ?? null)) {
            $this->error('database:backup fallito: varianti read/write presenti, il dump legacy non sa quale istanza salvare. Usare backup:run.');

            return self::FAILURE;
        }

        if (! \is_string($user) || trim($user) === '' || ! \is_string($host) || trim($host) === ''
            || ! \is_string($database) || trim($database) === '' || $port < 1 || $port > 65535) {
            $this->error('database:backup fallito: connessione mysql incompleta (utente, host, database o porta).');

            return self::FAILURE;
        }
        $password = \is_string($password) ? $password : '';
        if (preg_match('/[\x00-\x1F\x7F]/', $password) === 1) {
            $this->error('database:backup fallito: password con caratteri di controllo, non scrivibile nel file credenziali senza iniettare opzioni.');

            return self::FAILURE;
        }
        if (preg_match('/^[A-Za-z0-9_$]+$/', trim($database)) !== 1) {
            $this->error('database:backup fallito: nome database non valido (identificatore MySQL atteso, niente opzioni mysqldump).');

            return self::FAILURE;
        }
        if (preg_match('/^[A-Za-z0-9._:\[\]-]+$/', trim($host)) !== 1 || str_starts_with(trim($user), '-')
            || preg_match('/[\x00-\x1F\x7F]/', $user) === 1) {
            $this->error('database:backup fallito: utente o host con caratteri non validi.');

            return self::FAILURE;
        }

        $filename = 'backup-'.Carbon::now()->format('Y-m-d-His').'.gz';
        $backupPath = storage_path('app/backup/'.$filename);
        $backupPath = Str::replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $backupPath);
        $directory = \dirname($backupPath);
        $problem = $this->ensureBackupDirectory($directory);
        if ($problem !== null) {
            $this->error('database:backup fallito: '.$problem);

            return self::FAILURE;
        }
        $problem = $this->prepareBackupFile($backupPath);
        if ($problem !== null) {
            $this->error('database:backup fallito: '.$problem);

            return self::FAILURE;
        }

        $sslCa = $this->sslCaPath($connection);
        $defaultsFile = $password !== '' || $sslCa !== null ? $this->writeDefaultsFile($password, $sslCa) : null;

        try {
            $command = $this->dumpCommand(trim($user), trim($host), $port, trim($database), $defaultsFile);
            $returnVar = $this->compressDump($command, $backupPath);
        } catch (\Throwable) {
            if (is_file($backupPath)) {
                unlink($backupPath);
            }
            $this->error('database:backup fallito durante la scrittura del dump compresso.');

            return self::FAILURE;
        } finally {
            if ($defaultsFile !== null && is_file($defaultsFile)) {
                unlink($defaultsFile);
            }
        }

        if ($returnVar !== 0) {
            if (is_file($backupPath)) {
                unlink($backupPath);
            }
            $this->error(sprintf('database:backup fallito: mysqldump/gzip ha restituito %d.', $returnVar));

            return self::FAILURE;
        }

        // Anche con exit 0, un file vuoto o senza firma gzip non e' un backup.
        clearstatcache(true, $backupPath);
        if (! is_file($backupPath) || filesize($backupPath) < 20) {
            if (is_file($backupPath)) {
                unlink($backupPath);
            }
            $this->error('database:backup fallito: file di dump assente o vuoto ('.$backupPath.').');

            return self::FAILURE;
        }
        chmod($backupPath, 0o600);

        $this->info('Backup scritto in '.$backupPath);

        return self::SUCCESS;
    }

    /**
     * Directory del dump: niente symlink (verso public il dump sarebbe servito
     * dal web), niente permessi di gruppo/altri in scrittura.
     */
    protected function ensureBackupDirectory(string $directory): ?string
    {
        if (is_link($directory)) {
            return 'la directory di backup e\' un symlink: il dump potrebbe finire in public, dichiarare il percorso reale.';
        }
        if (! is_dir($directory)) {
            mkdir($directory, 0o750, true);
            chmod($directory, 0o750);
        }
        try {
            $real = safeRealpath($directory);
        } catch (\Throwable) {
            $real = null;
        }
        try {
            $public = safeRealpath(public_path());
        } catch (\Throwable) {
            $public = null;
        }
        if ($real !== null && $public !== null && ($real === $public || str_starts_with($real, $public.'/'))) {
            return 'la directory di backup sta in public: il dump sarebbe servito dal web.';
        }
        if ((fileperms($directory) & 0o022) !== 0) {
            return 'la directory di backup e\' scrivibile da gruppo o altri: permessi 0750 richiesti.';
        }

        return null;
    }

    /**
     * File del dump: nasce 0600 prima della shell (niente finestra leggibile),
     * mai sopra un file o symlink preesistente (la redirezione lo seguirebbe).
     */
    protected function prepareBackupFile(string $backupPath): ?string
    {
        if (is_link($backupPath)) {
            return 'il file di backup e\' un symlink preesistente: la redirezione lo seguirebbe fuori dalla directory.';
        }
        if (file_exists($backupPath)) {
            return 'il file di backup esiste gia\' (stesso secondo): non si sovrascrive un dump precedente.';
        }
        $handle = fopen($backupPath, 'x');
        fclose($handle);
        chmod($backupPath, 0o600);

        return null;
    }

    /**
     * CA SSL dalla configurazione PDO, se dichiarata: viaggia nel file
     * defaults 0600 con ssl-mode=VERIFY_CA, mai in argv.
     *
     * @param  array<mixed>  $connection
     */
    protected function sslCaPath(array $connection): ?string
    {
        $options = \is_array($connection['options'] ?? null) ? $connection['options'] : [];
        foreach ($options as $value) {
            if (\is_string($value) && trim($value) !== '' && preg_match('/\.(pem|crt|cer)$/i', trim($value)) === 1
                && preg_match('/[\x00-\x1F\x7F]/', $value) !== 1) {
                return trim($value);
            }
        }

        return null;
    }

    /** @return non-empty-list<string> */
    protected function dumpCommand(string $user, string $host, int $port, string $database, ?string $defaultsFile): array
    {
        $command = ['mysqldump'];
        if ($defaultsFile !== null) {
            $command[] = '--defaults-extra-file='.$defaultsFile;
        }
        $command[] = '--user='.$user;
        $command[] = '--host='.$host;
        $command[] = '--single-transaction';
        $command[] = '--port='.$port;
        $command[] = $database;

        return $command;
    }

    /** @param non-empty-list<string> $command */
    protected function compressDump(array $command, string $backupPath): int
    {
        $process = new Process($command);
        $process->setTimeout(null);
        $process->disableOutput();
        $stream = gzopen($backupPath, 'wb');
        $written = false;
        try {
            $status = $process->run(static function (string $type, string $chunk) use ($stream, &$written): void {
                if ($type !== Process::OUT || $chunk === '') {
                    return;
                }
                if (gzwrite($stream, $chunk) !== strlen($chunk)) {
                    throw new \RuntimeException('Scrittura incompleta del dump.');
                }
                $written = true;
            });
        } finally {
            gzclose($stream);
        }

        return $status === 0 && ! $written ? self::FAILURE : $status;
    }

    /**
     * File credenziali per mysqldump: nasce 0600 (tempnam), il chiamante lo cancella.
     * La password e' quotata per il formato my.cnf, mai stampata.
     */
    protected function writeDefaultsFile(string $password, ?string $sslCa = null): string
    {
        if (preg_match('/[\x00-\x1F\x7F]/', $password) === 1
            || ($sslCa !== null && preg_match('/[\x00-\x1F\x7F]/', $sslCa) === 1)) {
            throw new \InvalidArgumentException('Credenziali con caratteri di controllo: non scrivibili nel file defaults senza iniettare opzioni.');
        }
        $path = tempnam(sys_get_temp_dir(), 'quaeris-backup-');
        chmod($path, 0o600);
        $escaped = str_replace(['\\', '"'], ['\\\\', '\\"'], $password);
        $contents = "[client]\npassword=\"".$escaped."\"\n";
        if ($sslCa !== null) {
            $escapedCa = str_replace(['\\', '"'], ['\\\\', '\\"'], $sslCa);
            $contents .= 'ssl-ca="'.$escapedCa."\"\nssl-mode=VERIFY_CA\n";
        }
        file_put_contents($path, $contents);

        return $path;
    }
}
