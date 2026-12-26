<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Spatie\QueueableAction\QueueableAction;

/**
 * Nomi delle tabelle che un dump dichiara di creare, letti dai suoi pezzi
 * decompressi senza scrivere nulla (module_quaeris_fila5#170).
 *
 * Serve a non dichiarare riuscita una prova di ripristino che non ha creato
 * niente: un dump di soli commenti e' integro come gzip e `mysql` lo esegue
 * senza errore, ma il bersaglio resta vuoto. L'elenco atteso si confronta,
 * dopo il ripristino, con le tabelle davvero presenti nel bersaglio.
 *
 * Quinto giro QA avversaria: i nomi vengono dallo stesso scanner che confina
 * il dump (CheckBackupDumpStatementsAction in modo estrazione), non da una
 * regex. La regex contava CREATE TABLE citate in commenti e stringhe come
 * tabelle attese e perdeva quelle vere con commenti fra CREATE e TABLE, nomi
 * con backtick escapati o unicode; le temporanee entravano o uscivano a
 * seconda della forma. Qui contano solo le CREATE TABLE vere e persistenti
 * fuori dai corpi di routine. Il confinamento resta del chiamante: chi manda
 * il dump a `mysql` lo ha gia' fatto passare dalla guardia in modo confine
 * (GetBackupDumpChunksAction), questa estrazione non lo sostituisce.
 */
final class GetBackupDumpTableNamesAction
{
    use QueueableAction;

    /**
     * @param  iterable<int, string>  $chunks  pezzi decompressi del dump, in ordine
     * @return array{bytes: int, tables: list<string>}
     */
    public function execute(iterable $chunks): array
    {
        $bytes = 0;
        $guard = new CheckBackupDumpStatementsAction(confine: false);
        foreach ($chunks as $chunk) {
            $bytes += \strlen($chunk);
            $guard->feed($chunk);
        }
        $guard->finish();

        return ['bytes' => $bytes, 'tables' => $guard->tableNames()];
    }
}
