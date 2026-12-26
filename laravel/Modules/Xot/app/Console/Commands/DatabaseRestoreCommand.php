<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Backup\CheckBackupDumpStatementsAction;
use Modules\Xot\Actions\Backup\GetMysqlConnectionSettingsAction;
use Modules\Xot\Actions\Backup\InspectBackupArchiveAction;
use Modules\Xot\Actions\Backup\VerifyBackupDumpAction;
use Modules\Xot\Datas\BackupArchiveData;
use Symfony\Component\Process\Process;
use ZipArchive;

use function Safe\chmod;
use function Safe\fclose;
use function Safe\file_put_contents;
use function Safe\fopen;
use function Safe\fread;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\unlink;

/**
 * Ripristina una connessione MySQL da un archivio di `backup:run`.
 *
 * REQ-34 e REQ-35 della gara Viveracqua (module_quaeris_fila5#169, #73). Il backup era
 * schedulato e il runbook lo sapeva ripristinare solo a mano: scaricare l'archivio, aprirlo con
 * 7-Zip, `gunzip`, `mysql < dump`. Quattro passi battuti a mano sotto pressione, su un database
 * vivo, senza che nessuno abbia guardato prima se il dump si legge.
 *
 * Qui i passi sono gli stessi, nell'ordine che li rende reversibili:
 * 1. l'archivio si guarda (InspectBackupArchiveAction): si apre, contiene dump, i dump si decifrano;
 * 2. il dump scelto si estrae in una cartella temporanea e si legge TUTTO prima di scrivere
 *    (anche in --dry-run, terzo giro #169: prima il dry-run guardava solo la testa del dump e
 *    un gzip troncato passava): CRC32 e dimensione per un gzip (VerifyBackupDumpAction),
 *    istruzioni che non escano dal database scelto (CheckBackupDumpStatementsAction) e almeno
 *    una CREATE TABLE, perche' un ripristino vuoto non e' un ripristino;
 * 3. la scelta implicita del dump e' per nome esatto del database della connessione
 *    (il file si chiama <tipo>-<database>): un unico dump di un altro database non finisce
 *    sulla connessione sbagliata, serve --dump esplicito (voce o nome del database);
 * 4. in produzione serve `--force` e il nome del database scritto a mano: senza, il comando esce
 *    senza aver scritto niente, e questo vale anche quando gira senza terminale;
 * 5. solo allora il dump entra in `mysql`, e alla fine il comando stampa quanto e' durato.
 *
 * Quarto giro QA avversaria (#169): la connessione si legge come la legge
 * Laravel — `url` (DB_URL) vince su host/database/username, il socket Unix
 * e il CA SSL della configurazione non si ignorano in silenzio (prima il
 * ripristino andava in TCP sul default, potenzialmente un altro server, o
 * senza SSL), la conferma di produzione e' fail-closed su ogni ambiente
 * non dichiarato non-produttivo (`Production`, `prod-1`, nomi sconosciuti
 * prima passavano), e il dry-run conta le CREATE TABLE vere della guardia
 * sulle istruzioni, non quelle citate in commento/stringa o nel corpo di
 * una procedura.
 *
 * Il comando NON sceglie l'archivio al posto di chi lo esegue e non scarica niente dal disco di
 * backup: `php artisan backup:list` dice cosa c'e', l'archivio si porta in locale e si passa qui.
 */
class DatabaseRestoreCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'database:restore
                            {archive : Percorso locale dell\'archivio .zip prodotto da backup:run}
                            {--connection= : Connessione da ripristinare (default: quella di default)}
                            {--dump= : Voce dello zip o nome esatto del database contenuto, se la scelta implicita non basta}
                            {--password : Chiede la password dell\'archivio in modo interattivo, se diversa da quella configurata (mai in argv: ps la leggerebbe)}
                            {--dry-run : Verifica l\'archivio e dice cosa farebbe, senza scrivere}
                            {--force : Necessaria in produzione, insieme alla conferma scritta}';

    /**
     * @var string
     */
    protected $description = 'Ripristina una connessione da un archivio di backup, dopo averne verificato l\'integrita\'';

    public function handle(): int
    {
        $archive = $this->argument('archive');
        if (! is_string($archive) || trim($archive) === '') {
            $this->error('Indicare il percorso di un archivio di backup.');

            return self::FAILURE;
        }

        $password = $this->archivePassword();
        if ($password === false) {
            return self::FAILURE;
        }

        $data = app(InspectBackupArchiveAction::class)->execute($archive, $password);
        $this->report($data);

        if (! $data->isRestorable()) {
            foreach ($data->problems as $problem) {
                $this->error($problem);
            }

            return self::FAILURE;
        }

        $connection = $this->connectionName();
        $credentials = $this->credentials($connection);
        if ($credentials === null) {
            return self::FAILURE;
        }

        $entry = $this->dumpEntry($data, $credentials['database']);
        if ($entry === null) {
            return self::FAILURE;
        }

        $this->line(sprintf('Dump scelto: `%s` -> connessione `%s`, database `%s`.', $entry, $connection, $credentials['database']));

        return $this->verifyAndRestore($archive, $entry, $password, $connection, $credentials);
    }

    /**
     * Password dell'archivio: da configurazione, o chiesta in modo segreto
     * con --password (archivio piu' vecchio della password corrente). Mai da
     * argv, dove `ps` la legge (module_quaeris_fila5#169). false = rifiuto
     * gia' stampato: senza terminale il prompt non arriva e non si scrive.
     */
    private function archivePassword(): string|null|false
    {
        if ($this->option('password') !== true) {
            return is_string($configured = config('backup.backup.password')) ? $configured : null;
        }
        if (! $this->input->isInteractive()) {
            $this->error('--password richiede un terminale interattivo: la password non si passa negli argomenti.');

            return false;
        }
        $typed = $this->secret("Password dell'archivio");
        if (! is_string($typed) || $typed === '') {
            $this->error('Password non inserita: ripristino annullato.');

            return false;
        }

        return $typed;
    }

    private function report(BackupArchiveData $data): void
    {
        $this->line(sprintf(
            'Archivio %s: %d byte, %s, %d dump, %d file.',
            $data->path,
            $data->size,
            $data->encrypted ? 'cifrato' : 'in chiaro',
            count($data->databaseDumps),
            $data->fileCount,
        ));

        foreach ($data->databaseDumps as $name => $bytes) {
            $this->line(sprintf('  - %s (%d byte)', $name, $bytes));
        }
    }

    private function connectionName(): string
    {
        $option = $this->option('connection');
        if (is_string($option) && $option !== '') {
            return $option;
        }

        $default = config('database.default');

        return is_string($default) ? $default : 'mysql';
    }

    /**
     * I parametri della connessione, o null (con il motivo gia' stampato) se non e' ripristinabile.
     *
     * La lettura e' quella di Laravel (GetMysqlConnectionSettingsAction,
     * quinto giro #169): DB_URL e la sua query vincono sui campi singoli,
     * read/write ripristina sulla write, socket e SSL fanno parte della
     * destinazione, ambiguita' (host multiplo, driver non MySQL) chiudono.
     *
     * @return array{database: string, host: string, port: string, username: string, password: string, socket: string, ssl_ca: string, ssl_cert: string, ssl_key: string, ssl_mode: string, charset: string}|null
     */
    private function credentials(string $connection): ?array
    {
        $resolved = app(GetMysqlConnectionSettingsAction::class)->execute($connection);
        if ($resolved['settings'] === null) {
            $this->error($resolved['error'] ?? 'Connessione non ripristinabile.');

            return null;
        }

        return $resolved['settings'];
    }

    /**
     * La voce dello zip da ripristinare, o null (con il motivo gia' stampato).
     *
     * Senza --dump la scelta e' implicita solo se un dump dichiara nel nome
     * esattamente il database della connessione: niente sottostringhe della
     * connessione e niente ripiego sull'unico dump presente, che con un
     * archivio di un altro database sovrascriverebbe quello sbagliato.
     * Con --dump esplicito (voce o nome del database nell'archivio) la scelta
     * e' dell'operatore, anche con database rinominato.
     */
    private function dumpEntry(BackupArchiveData $data, string $database): ?string
    {
        $option = $this->option('dump');
        if (is_string($option) && $option !== '') {
            $entry = $data->resolveDump($option);
            if ($entry === null) {
                $this->error(sprintf(
                    'Nell\'archivio non c\'e\' un dump `%s` (voce o database): scegliere con --dump fra %s.',
                    $option,
                    implode(', ', array_keys($data->databaseDumps)),
                ));

                return null;
            }

            return $entry;
        }

        $entry = $data->dumpForDatabase($database);
        if ($entry !== null) {
            return $entry;
        }

        $this->error(sprintf(
            'Nessun dump dichiara il database `%s` della connessione: non si sceglie a indovinare. Indicare con --dump la voce o il database fra %s.',
            $database,
            implode(', ', array_keys($data->databaseDumps)),
        ));

        return null;
    }

    /**
     * In produzione il ripristino sovrascrive dati vivi: servono `--force` e il nome del database
     * scritto per esteso. Senza terminale la domanda non ha risposta e il comando si ferma: e' il
     * caso del cron, dove un ripristino non deve mai partire da solo.
     */
    private function confirmedForEnvironment(string $database): bool
    {
        // Fail-closed (quarto giro #169): prima bastava APP_ENV=Production o
        // prod-1 per saltare la conferma. Solo gli ambienti dichiarati
        // non-produttivi la saltano; ogni altro nome e' produzione finche'
        // non si dichiara il contrario.
        $env = strtolower(trim((string) app()->environment()));
        if (\in_array($env, ['local', 'testing', 'test', 'dev', 'development', 'staging', 'stage', 'qa', 'ci', 'demo', 'sandbox'], true)) {
            return true;
        }

        if ($this->option('force') !== true) {
            $this->error('Ambiente di produzione: serve --force, e comunque la conferma scritta.');

            return false;
        }

        $answer = $this->ask(sprintf('Scrivere il nome del database da sovrascrivere (`%s`) per confermare', $database));
        if ($answer !== $database) {
            $this->error('Conferma non corrispondente: niente e\' stato scritto.');

            return false;
        }

        return true;
    }

    /**
     * Estrae, verifica per intero e solo dopo — dry-run escluso, conferma di
     * produzione ottenuta — manda il dump a `mysql`. La verifica e' la stessa
     * in dry-run e in ripristino vero: un dry-run che non legge tutto il dump
     * dichiara integro cio' che non ha guardato (terzo giro #169).
     *
     * @param  array{database: string, host: string, port: string, username: string, password: string, socket: string, ssl_ca: string, ssl_cert: string, ssl_key: string, ssl_mode: string, charset: string}  $credentials
     */
    private function verifyAndRestore(string $archive, string $entry, ?string $password, string $connection, array $credentials): int
    {
        $workDir = $this->makeWorkDir();
        $startedAt = microtime(true);

        try {
            $dumpPath = $this->extract($archive, $entry, $password, $workDir);
            if ($dumpPath === null) {
                return self::FAILURE;
            }

            $check = app(VerifyBackupDumpAction::class)->execute($dumpPath);
            if (! $check->isValid()) {
                $this->error(($check->problem ?? 'Dump illeggibile.').' Niente e\' stato scritto.');

                return self::FAILURE;
            }

            $tables = $this->scanDump($dumpPath);
            if ($tables === null) {
                return self::FAILURE;
            }

            $this->info(sprintf(
                'Dump verificato per intero: %d byte di SQL leggibili, %d tabelle attese, nessuna istruzione fuori dal database scelto.',
                $check->bytes,
                \count($tables),
            ));

            if ($this->option('dry-run') === true) {
                $this->info('Prova a vuoto: niente e\' stato scritto.');

                return self::SUCCESS;
            }

            if (! $this->confirmedForEnvironment($credentials['database'])) {
                return self::FAILURE;
            }

            $exitCode = $this->runMysql($dumpPath, $credentials, $workDir);
            if ($exitCode === self::SUCCESS && ! $this->verifyRestoredTables($connection, $credentials['database'], $tables)) {
                $exitCode = self::FAILURE;
            }
        } finally {
            $this->cleanUp($workDir);
        }

        $seconds = round(microtime(true) - $startedAt, 1);
        if ($exitCode !== self::SUCCESS) {
            $this->error(sprintf('Ripristino fallito dopo %s secondi.', $seconds));

            return $exitCode;
        }

        $this->info(sprintf(
            'Ripristino di `%s` completato in %s secondi: verifica post-ripristino superata.',
            $credentials['database'],
            $seconds,
        ));

        return self::SUCCESS;
    }

    /**
     * Legge il dump estratto per intero, in un solo passaggio: guardia sulle
     * istruzioni, conteggio delle CREATE TABLE vere e nomi delle tabelle
     * attese. Null (motivo gia' stampato) se un'istruzione esce dal database
     * o non c'e' nessuna CREATE TABLE vera: quelle citate in commento, in
     * una stringa o nel corpo di una procedura non creano tabelle e non
     * devono far dichiarare integro un ripristino vuoto (quarto giro #169).
     * I nomi attesi servono poi all'evidenza post-ripristino: senza nomi
     * verificabili il successo non sarebbe dimostrato, quindi anche un dump
     * di sole tabelle temporanee o con nomi non leggibili si ferma qui.
     *
     * @return list<string>|null
     */
    private function scanDump(string $dumpPath): ?array
    {
        $stream = $this->openDump($dumpPath);
        if ($stream === null) {
            return null;
        }

        $guard = new CheckBackupDumpStatementsAction;
        try {
            while (! feof($stream)) {
                $chunk = fread($stream, 65_536);
                if ($chunk === '') {
                    break;
                }
                $guard->feed($chunk);
            }
            $guard->finish();
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage().' Niente e\' stato scritto.');

            return null;
        } finally {
            fclose($stream);
        }

        // Nomi e conteggio dallo stesso passaggio confinato: le CREATE
        // citate in commento/stringa o temporanee non sono evidenza.
        $tables = $guard->tableNames();
        if ($guard->createTableCount() === 0 || $tables === []) {
            $this->error('Dump senza CREATE TABLE: un ripristino vuoto non e\' un ripristino. Niente e\' stato scritto.');

            return null;
        }

        return $tables;
    }

    /**
     * Evidenza, non fiducia nell'uscita di mysql (#170): dopo il ripristino
     * ogni tabella attesa dal dump deve esistere nel database. Un dump che
     * crea e poi cancella, o che non crea niente, esce bene da mysql ma non
     * e' un ripristino dimostrato.
     *
     * @param  list<string>  $expectedTables
     */
    private function verifyRestoredTables(string $connection, string $database, array $expectedTables): bool
    {
        try {
            $restored = [];
            // Cluster AO (#170): sul PDO write, dove mysql ha scritto; la
            // replica read puo' mostrare tabelle vecchie e dichiarare
            // dimostrato un ripristino non arrivato.
            $rows = DB::connection($connection)->usingWritePdo(
                static fn ($conn): mixed => $conn->select(
                    'select table_name as name from information_schema.tables where table_schema = ?',
                    [$database],
                )
            );
            foreach ($rows as $row) {
                $name = data_get($row, 'name');
                if (is_string($name) && $name !== '') {
                    $restored[] = strtolower($name);
                }
            }
        } catch (\Throwable $throwable) {
            $this->error('Verifica post-ripristino fallita: impossibile elencare le tabelle di `'
                .$database.'` ('.$throwable->getMessage().'). Il ripristino non e\' dimostrato (#170).');

            return false;
        }

        $missing = array_values(array_filter(
            $expectedTables,
            static fn (string $table): bool => ! \in_array(strtolower($table), $restored, true),
        ));
        if ($missing !== []) {
            $this->error(sprintf(
                'Verifica post-ripristino fallita per `%s`: mancano le tabelle attese %s. Il ripristino non e\' dimostrato (#170).',
                $database,
                implode(', ', $missing),
            ));

            return false;
        }

        return true;
    }

    private function makeWorkDir(): string
    {
        $base = config('backup.backup.temporary_directory');
        $parent = is_string($base) && $base !== '' ? $base : storage_path('app/backup-temp');
        $dir = rtrim($parent, \DIRECTORY_SEPARATOR).\DIRECTORY_SEPARATOR.'restore-'.Str::random(12);
        mkdir($dir, 0700, true);

        return $dir;
    }

    /** Il percorso del dump estratto, o null se l'estrazione non riesce. */
    private function extract(string $archive, string $entry, ?string $password, string $workDir): ?string
    {
        $zip = new ZipArchive;
        if ($zip->open($archive, ZipArchive::RDONLY) !== true) {
            $this->error('Lo zip non si riapre per l\'estrazione: '.$archive);

            return null;
        }

        if ($password !== null && $password !== '') {
            $zip->setPassword($password);
        }

        $extracted = $zip->extractTo($workDir, [$entry]);
        $zip->close();

        if ($extracted !== true) {
            $this->error(sprintf('La voce `%s` non si estrae: password sbagliata o archivio corrotto.', $entry));

            return null;
        }

        $path = $workDir.\DIRECTORY_SEPARATOR.$entry;

        return is_file($path) ? $path : null;
    }

    /**
     * Il dump come flusso di SQL in chiaro: dietro `compress.zlib://` se e' gzip, altrimenti il file.
     *
     * @return resource|null
     */
    private function openDump(string $path)
    {
        try {
            return VerifyBackupDumpAction::isGzip($path)
                ? fopen('compress.zlib://'.$path, 'rb')
                : fopen($path, 'rb');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getMessage());

            return null;
        }
    }

    /**
     * @param  array{database: string, host: string, port: string, username: string, password: string, socket: string, ssl_ca: string, ssl_cert: string, ssl_key: string, ssl_mode: string, charset: string}  $credentials
     */
    private function runMysql(string $dumpPath, array $credentials, string $workDir): int
    {
        // Le credenziali in un file, non in argv: su `ps` la riga di comando la legge chiunque.
        $optionsFile = $workDir.\DIRECTORY_SEPARATOR.'client.cnf';
        file_put_contents($optionsFile, $this->optionsFileContent($credentials));
        chmod($optionsFile, 0600);

        $stream = $this->openDump($dumpPath);
        if ($stream === null) {
            return self::FAILURE;
        }

        $process = new Process([
            'mysql',
            '--defaults-file='.$optionsFile,
            $credentials['database'],
        ]);
        $process->setTimeout(null);
        $process->setInput($stream);
        $process->run(function (string $type, string $buffer): void {
            if ($type === Process::ERR) {
                $this->error(rtrim($buffer));
            }
        });

        fclose($stream);

        return $process->isSuccessful() ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @param  array{database: string, host: string, port: string, username: string, password: string, socket: string, ssl_ca: string, ssl_cert: string, ssl_key: string, ssl_mode: string, charset: string}  $credentials
     */
    private function optionsFileContent(array $credentials): string
    {
        // In un file di opzioni MySQL la barra rovesciata e' un carattere di escape: va raddoppiata,
        // altrimenti una password che la contiene arriva storta e l'accesso fallisce senza spiegazioni.
        $escape = static fn (string $value): string => str_replace(['\\', '"'], ['\\\\', '\\"'], $value);

        $content = "[client]\n";
        if ($credentials['socket'] !== '') {
            // Socket dichiarato in configurazione: TCP sul default sarebbe
            // potenzialmente un altro server (quarto giro #169).
            $content .= "protocol=SOCKET\n"
                .'socket="'.$escape($credentials['socket']).'"'."\n";
        } else {
            $content .= 'host="'.$escape($credentials['host']).'"'."\n"
                .'port='.$credentials['port']."\n";
        }
        $content .= 'user="'.$escape($credentials['username']).'"'."\n"
            .'password="'.$escape($credentials['password']).'"'."\n"
            .'default-character-set='.$credentials['charset']."\n";
        if ($credentials['ssl_ca'] !== '') {
            $content .= 'ssl-ca="'.$escape($credentials['ssl_ca']).'"'."\n";
        }
        $sslMode = $credentials['ssl_mode'] !== ''
            ? $credentials['ssl_mode']
            : ($credentials['ssl_ca'] !== '' ? 'VERIFY_CA' : '');
        if ($sslMode !== '') {
            $content .= 'ssl-mode='.$sslMode."\n";
        }
        if ($credentials['ssl_cert'] !== '') {
            $content .= 'ssl-cert="'.$escape($credentials['ssl_cert']).'"'."\n";
        }
        if ($credentials['ssl_key'] !== '') {
            $content .= 'ssl-key="'.$escape($credentials['ssl_key']).'"'."\n";
        }

        return $content;
    }

    private function cleanUp(string $workDir): void
    {
        if (! is_dir($workDir)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($workDir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($items as $item) {
            if (! $item instanceof \SplFileInfo) {
                continue;
            }

            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($workDir);
    }
}
