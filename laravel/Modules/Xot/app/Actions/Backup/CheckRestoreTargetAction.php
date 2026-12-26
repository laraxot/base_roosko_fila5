<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\DB;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Decide se un database puo' ricevere il ripristino di un dump (module_quaeris_fila5#169).
 *
 * Il ripristino non distrugge mai dati: il dump di spatie porta `DROP TABLE IF EXISTS`, quindi
 * sopra un database vivo cancellerebbe le tabelle. Per questo il bersaglio deve essere un database
 * di prova col nome che lo dice (`..._restore_test`), diverso da quello di origine e da ogni
 * database che l'applicazione ha in configurazione, che esiste gia' (non lo crea questo comando) ed
 * e' vuoto.
 */
final class CheckRestoreTargetAction
{
    use QueueableAction;

    public const string SUFFIX = '_restore_test';

    /**
     * @throws \InvalidArgumentException con il motivo del rifiuto
     */
    public function execute(string $connection, string $sourceDatabase, string $target): void
    {
        // Solo caratteri sicuri in un identificatore (niente apici, punti, trattini) e al massimo 64
        // caratteri in tutto, il limite di MySQL.
        if (preg_match('/^[A-Za-z0-9_]{1,50}'.preg_quote(self::SUFFIX, '/').'$/', $target) !== 1) {
            throw new \InvalidArgumentException("Il database «{$target}» non e' un bersaglio ammesso: il nome deve terminare in ".self::SUFFIX.'.');
        }

        if (strtolower($target) === strtolower($sourceDatabase)) {
            throw new \InvalidArgumentException("Il bersaglio «{$target}» e' lo stesso database del dump.");
        }

        // I nomi di schema MySQL non distinguono le maiuscole su ogni
        // piattaforma: un bersaglio che differisce da un database
        // dell'applicazione per sole maiuscole e' quel database.
        if (\in_array(strtolower($target), array_map('strtolower', $this->configuredDatabases()), true)) {
            throw new \InvalidArgumentException("Il bersaglio «{$target}» e' un database dell'applicazione: il ripristino non lo tocca.");
        }

        if ($this->count($connection, 'schemata', 'schema_name', $target) === 0) {
            throw new \InvalidArgumentException("Il database «{$target}» non esiste sul server della connessione «{$connection}»: va creato vuoto prima (questo comando non crea database).");
        }

        // Vuoto vuol dire vuoto: tabelle e viste (information_schema.tables
        // le conta entrambe), ma anche routine, eventi e trigger, che un
        // dump puo' ridefinire senza toccare una tabella (quarto giro #170).
        foreach ([
            ['tables', 'table_schema'],
            ['routines', 'routine_schema'],
            ['events', 'event_schema'],
            ['triggers', 'trigger_schema'],
        ] as [$table, $column]) {
            if ($this->count($connection, $table, $column, $target) > 0) {
                throw new \InvalidArgumentException("Il database «{$target}» non e' vuoto: il ripristino non sovrascrive tabelle esistenti.");
            }
        }
    }

    /**
     * Database dell'applicazione da ogni connessione, DB_URL e query
     * compresi (quinto giro #170: prima si leggeva solo il campo database e
     * un bersaglio dichiarato via url passava). Non interpretabile = chiuso.
     *
     * @return list<string>
     */
    private function configuredDatabases(): array
    {
        $databases = (new GetMysqlConnectionSettingsAction)->configuredDatabases();
        if ($databases === null) {
            throw new \InvalidArgumentException('Configurazione database non interpretabile: non si puo\' verificare che il bersaglio non sia un database dell\'applicazione.');
        }

        return $databases;
    }

    private function count(string $connection, string $table, string $column, string $schema): int
    {
        // `$table` e `$column` sono costanti di questa classe, mai input: il nome del database passa come parametro.
        // Cluster AO (#169/#170): sul PDO write, non sulla replica read. Il
        // ripristino scrive sulla write; un bersaglio vuoto sulla replica
        // puo' essere vivo sulla write e il DROP del dump lo cancellerebbe.
        $row = DB::connection($connection)->usingWritePdo(
            static fn ($conn): mixed => $conn->selectOne("select count(*) as n from information_schema.{$table} where {$column} = ?", [$schema])
        );
        $n = data_get($row, 'n');

        // Nono giro #169: un conteggio non interpretabile non e' zero.
        // Prima tornava 0 e il bersaglio risultava vuoto/libero
        // (fail-open proprio sulla guardia che protegge i dati vivi).
        if (! \is_numeric($n) || (float) $n < 0 || floor((float) $n) !== (float) $n) {
            throw new \InvalidArgumentException('Conteggio information_schema non interpretabile: non si puo\' verificare che il bersaglio sia vuoto, ripristino chiuso.');
        }

        return (int) $n;
    }
}
