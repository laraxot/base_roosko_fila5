<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Xot\Actions\Backup\CheckRestoreTargetAction;
use Modules\Xot\Actions\Backup\GetBackupDumpChunksAction;
use Modules\Xot\Actions\Backup\GetBackupDumpsAction;
use Modules\Xot\Actions\Backup\GetBackupDumpTableNamesAction;
use Modules\Xot\Actions\Backup\RestoreBackupDumpAction;

/**
 * Prova di ripristino di un archivio di spatie/laravel-backup (module_quaeris_fila5#169).
 *
 * Prudente per costruzione, perche' qui si sbaglia una volta sola e sul dato:
 * - dry-run di default: verifica password e integrita' di ogni dump e controlla i bersagli, non
 *   scrive nulla; serve `--execute` per ripristinare;
 * - rifiuta di girare con APP_ENV=production, anche in dry-run;
 * - la password dell'archivio viene solo da `backup.backup.password` (BACKUP_ARCHIVE_PASSWORD),
 *   mai da un argomento: finirebbe nella cronologia della shell e in `ps`;
 * - ripristina solo in database con nome esplicito terminante in `_restore_test`, gia' esistenti e
 *   vuoti (CheckRestoreTargetAction): mai sopra dati;
 * - non dichiara successo senza verifica (#170): un dump senza CREATE TABLE e' rifiutato prima
 *   di scrivere, e dopo il ripristino ogni tabella attesa dal dump deve esistere nel bersaglio,
 *   altrimenti il comando esce con errore anche se `mysql` e' uscito bene.
 * Il ripristino reale in produzione non passa da qui: e' una decisione del responsabile, passi in
 * `docs/audit/runbook-dr.md`.
 */
final class BackupRestoreTestCommand extends Command
{
    protected $signature = 'backup:restore-test
                            {archive : Archivio .zip del backup, gia\' scaricato}
                            {--map=* : database_nell_archivio:database_di_prova (il secondo termina in _restore_test)}
                            {--connection=mysql : Connessione da cui prendere server e credenziali}
                            {--execute : Ripristina davvero (senza, solo controlli)}';

    protected $description = 'Verifica un archivio di backup e lo ripristina in database _restore_test (dry-run di default, mai in produzione)';

    public function handle(
        GetBackupDumpsAction $listDumps,
        GetBackupDumpChunksAction $readDump,
        CheckRestoreTargetAction $checkTarget,
        RestoreBackupDumpAction $restoreDump,
        GetBackupDumpTableNamesAction $dumpTables,
    ): int {
        // Fail-closed come database:restore (quinto giro #170): prima
        // APP_ENV=Production, prod-1 o un nome sconosciuto saltavano il
        // rifiuto. Solo gli ambienti dichiarati non-produttivi girano.
        $env = strtolower(trim((string) app()->environment()));
        if (! \in_array($env, ['local', 'testing', 'test', 'dev', 'development', 'staging', 'stage', 'qa', 'ci', 'demo', 'sandbox'], true)) {
            $this->error('Rifiutato: APP_ENV='.app()->environment().' (ambiente di produzione o non dichiarato). La prova di ripristino si fa in staging o su una macchina di prova.');

            return self::FAILURE;
        }

        $archive = $this->argument('archive');
        if (! \is_string($archive) || ! is_file($archive)) {
            $this->error('Archivio non trovato.');

            return self::FAILURE;
        }

        $password = config('backup.backup.password');
        $password = \is_string($password) && $password !== '' ? $password : null;
        $connection = $this->option('connection');
        $connection = \is_string($connection) ? $connection : 'mysql';
        $driver = config("database.connections.{$connection}.driver");
        if (! \in_array($driver, ['mysql', 'mariadb'], true)) {
            $this->error("La connessione «{$connection}» non e' MySQL: la prova di ripristino usa il client mysql e information_schema.");

            return self::FAILURE;
        }
        $execute = $this->option('execute') === true;

        try {
            $dumps = $listDumps->execute($archive);
            /** @var array<string, list<string>> $expectedTables voce dello zip => tabelle attese */
            $expectedTables = [];
            foreach ($dumps as $entry => $database) {
                $dump = $dumpTables->execute($readDump->execute($archive, $entry, $password));
                if ($dump['tables'] === []) {
                    throw new \RuntimeException("Dump di «{$database}» senza CREATE TABLE: un ripristino vuoto non e' una prova (#170), nulla e' stato scritto.");
                }
                $expectedTables[$entry] = $dump['tables'];
                $this->info(sprintf(
                    'Dump di «%s»: integro, %d byte decompressi, %d tabelle attese.',
                    $database,
                    $dump['bytes'],
                    \count($dump['tables']),
                ));
            }

            $map = $this->parseMap($dumps);
            foreach ($map as $source => $target) {
                $checkTarget->execute($connection, $source, $target);
                $this->info("Bersaglio «{$target}» ammesso: esiste ed e' vuoto.");
            }

            if (! $execute) {
                $this->line($map === []
                    ? 'Dry-run: nessun --map, solo verifica dell\'archivio. Nulla e\' stato scritto.'
                    : 'Dry-run: nulla e\' stato scritto. Aggiungi --execute per ripristinare nei bersagli indicati.');

                return self::SUCCESS;
            }

            if ($map === []) {
                $this->error('--execute richiede almeno un --map database_nell_archivio:database_di_prova_restore_test.');

                return self::FAILURE;
            }

            foreach ($map as $source => $target) {
                // Ricontrollo subito prima di scrivere: fra il controllo
                // iniziale e ora il bersaglio puo' essersi riempito (o un
                // --map precedente averlo usato con altre maiuscole).
                $checkTarget->execute($connection, $source, $target);
                $entry = (string) array_search($source, $dumps, true);
                $started = microtime(true);
                $restoreDump->execute($connection, $target, $readDump->execute($archive, $entry, $password));
                $restored = $this->restoredTableNames($connection, $target);
                $missing = array_values(array_filter(
                    $expectedTables[$entry] ?? [],
                    static fn (string $table): bool => ! \in_array(strtolower($table), array_map('strtolower', $restored), true),
                ));
                if ($restored === [] || $missing !== []) {
                    throw new \RuntimeException(sprintf(
                        'Verifica post-ripristino fallita per «%s» in «%s»: %d tabelle trovate, mancano %s. Il ripristino non e\' dimostrato (#170).',
                        $source,
                        $target,
                        \count($restored),
                        $missing === [] ? '(nessuna attesa, bersaglio vuoto)' : implode(', ', $missing),
                    ));
                }
                $this->info(sprintf('«%s» ripristinato in «%s» in %.1f s: %d tabelle, verifica post-ripristino superata.', $source, $target, microtime(true) - $started, \count($restored)));
            }
        } catch (\Exception $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * Tabelle (e viste) davvero presenti nel bersaglio dopo il ripristino (#170):
     * l'uscita pulita di `mysql` da sola non dimostra che qualcosa sia stato creato.
     *
     * @return list<string>
     */
    private function restoredTableNames(string $connection, string $target): array
    {
        $names = [];
        // Cluster AO (#170): sul PDO write, dove il ripristino ha scritto;
        // la replica read puo' mostrare tabelle vecchie o non ancora le nuove.
        $rows = DB::connection($connection)->usingWritePdo(
            static fn ($conn): mixed => $conn->select('select table_name as name from information_schema.tables where table_schema = ?', [$target])
        );
        foreach ($rows as $row) {
            $name = data_get($row, 'name');
            if (\is_string($name) && $name !== '') {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * @param  array<string, string>  $dumps  voce => database di origine
     * @return array<string, string> database di origine => bersaglio
     *
     * @throws \InvalidArgumentException
     */
    private function parseMap(array $dumps): array
    {
        $map = [];
        $options = $this->option('map');
        foreach (\is_array($options) ? $options : [] as $pair) {
            $parts = \is_string($pair) ? explode(':', $pair) : [];
            if (\count($parts) !== 2 || ! \in_array($parts[0], $dumps, true)) {
                throw new \InvalidArgumentException('--map non valido: serve database_nell_archivio:database_di_prova, con il primo tra i dump dell\'archivio ('.implode(', ', $dumps).').');
            }
            if (isset($map[$parts[0]])
                || \in_array(strtolower($parts[1]), array_map('strtolower', $map), true)) {
                throw new \InvalidArgumentException("--map ripetuto: ogni dump e ogni bersaglio compare una sola volta ({$parts[0]}:{$parts[1]}).");
            }
            $map[$parts[0]] = $parts[1];
        }

        return $map;
    }
}
