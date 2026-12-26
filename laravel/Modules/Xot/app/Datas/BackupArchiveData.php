<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use function Safe\preg_match;

/**
 * Che cosa contiene un archivio di backup, misurato PRIMA di scrivere sul database.
 *
 * REQ-34 della gara Viveracqua (module_quaeris_fila5#169): un ripristino sbagliato fa piu' danno
 * del guasto che doveva riparare, quindi l'archivio si guarda prima e, se non e' leggibile, il
 * ripristino non parte. `problems` elenca i motivi per cui non e' ripristinabile: e' vuoto solo
 * quando ogni dump e' stato aperto e riconosciuto.
 */
final readonly class BackupArchiveData
{
    /**
     * @param  string  $path  percorso dell'archivio sul disco locale
     * @param  int  $size  byte dell'archivio
     * @param  bool  $encrypted  almeno una voce e' cifrata (BACKUP_ARCHIVE_PASSWORD)
     * @param  array<string, int>  $databaseDumps  nome della voce => byte non compressi del dump
     * @param  int  $fileCount  voci che non sono dump (i file di storage)
     * @param  list<string>  $problems  perche' l'archivio non e' ripristinabile
     */
    public function __construct(
        public string $path,
        public int $size,
        public bool $encrypted,
        public array $databaseDumps,
        public int $fileCount,
        public array $problems,
    ) {}

    public function isRestorable(): bool
    {
        return $this->databaseDumps !== [] && $this->problems === [];
    }

    /**
     * La voce del dump di un database di origine, per nome esatto.
     *
     * spatie/laravel-backup scrive `db-dumps/<tipo>-<database>.sql.gz`
     * (database_dump_filename_base=database): il nome nel file e' il database,
     * non la connessione. La scelta per sottostringa della connessione
     * (terzo giro #169) con tre dump `mysql-<database>` non sceglieva nulla
     * per la connessione `mysql` e sceglieva per caso per `user`/`limesurvey`
     * solo perche' i database si chiamano quaeris_user/quaeris_limesurvey:
     * un database rinominato avrebbe fatto ripristinare il dump sbagliato.
     */
    public function dumpForDatabase(string $database): ?string
    {
        $matches = [];
        foreach (array_keys($this->databaseDumps) as $entry) {
            if (self::databaseOfEntry($entry) === $database) {
                $matches[] = $entry;
            }
        }

        return \count($matches) === 1 ? $matches[0] : null;
    }

    /**
     * Risolve --dump: voce esatta dello zip oppure nome esatto del database
     * nell'archivio, come promette il runbook. Null se assente o ambiguo.
     */
    public function resolveDump(string $dump): ?string
    {
        if (isset($this->databaseDumps[$dump])) {
            return $dump;
        }

        return $this->dumpForDatabase($dump);
    }

    /** Database di origine dichiarato dal nome della voce, o null se il formato non e' quello atteso. */
    public static function databaseOfEntry(string $entry): ?string
    {
        if (preg_match('#^db-dumps/[A-Za-z0-9_]+-([A-Za-z0-9_$]+)\\.sql(\\.gz)?$#', $entry, $match) !== 1 || ! isset($match[1])) {
            return null;
        }

        return $match[1];
    }
}
