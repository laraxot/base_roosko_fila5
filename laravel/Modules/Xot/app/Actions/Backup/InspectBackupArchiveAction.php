<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Modules\Xot\Datas\BackupArchiveData;
use Safe\Exceptions\SafeExceptionInterface;
use Spatie\QueueableAction\QueueableAction;
use ZipArchive;

use function Safe\fclose;
use function Safe\filesize;
use function Safe\fread;
use function Safe\preg_match;

/**
 * Guarda dentro un archivio di `backup:run` senza estrarlo e senza toccare il database
 * (REQ-34, module_quaeris_fila5#169).
 *
 * Apre lo zip in sola lettura, elenca le voci sotto `db-dumps/` e per ciascuna riconosce la
 * firma (gzip `1f 8b` o SQL in chiaro) e il nome `<driver>-<database>.sql[.gz]`. Conta i file
 * che non sono dump e se una voce e' cifrata. Non decomprime i dump per intero: l'integrita'
 * completa si verifica sul file estratto con VerifyBackupDumpAction.
 *
 * Un archivio che non c'e', vuoto o che non e' uno zip non viene interpretato: i motivi stanno
 * in `problems` (codice zip compreso), e `isRestorable()` e' falso.
 */
final class InspectBackupArchiveAction
{
    use QueueableAction;

    /** La cartella in cui spatie/laravel-backup mette un dump per connessione. */
    public const string DUMP_DIRECTORY = 'db-dumps/';

    public const string PREFIX = self::DUMP_DIRECTORY;

    /** Byte letti in testa a ogni dump per riconoscerne la firma. */
    private const int HEAD_BYTES = 512;

    public function execute(string $path, ?string $password = null): BackupArchiveData
    {
        if (! is_file($path)) {
            return $this->make($path, 0, false, [], 0, [
                'Archivio non trovato: '.$path,
                "Impossibile aprire l'archivio: non e' uno zip o e' corrotto.",
            ]);
        }

        $size = filesize($path);
        if ($size === 0) {
            return $this->make($path, 0, false, [], 0, ['Archivio vuoto (0 byte): '.$path]);
        }

        $zip = new ZipArchive;
        $opened = $zip->open($path, ZipArchive::RDONLY);
        if ($opened !== true) {
            return $this->make($path, $size, false, [], 0, [
                sprintf('Lo zip non si apre (codice %d): archivio troncato o non e\' uno zip.', (int) $opened),
                sprintf("Impossibile aprire l'archivio (codice zip %d): non e' uno zip o e' corrotto.", (int) $opened),
            ]);
        }

        if ($password !== null && $password !== '') {
            $zip->setPassword($password);
        }

        /** @var array<string, int> $databaseDumps */
        $databaseDumps = [];
        /** @var list<string> $problems */
        $problems = [];
        /** @var array<string, true> $identities */
        $identities = [];
        /** @var array<string, true> $ambiguous */
        $ambiguous = [];
        $fileCount = 0;
        $encrypted = false;

        try {
            for ($index = 0; $index < $zip->numFiles; $index++) {
                $stat = $zip->statIndex($index);
                if ($stat === false) {
                    $problems[] = sprintf('Voce %d illeggibile nell\'indice dello zip.', $index);

                    continue;
                }

                $name = (string) $stat['name'];
                if (str_ends_with($name, '/')) {
                    continue;
                }

                if (($stat['encryption_method'] ?? ZipArchive::EM_NONE) !== ZipArchive::EM_NONE) {
                    $encrypted = true;
                }

                if (! str_starts_with($name, self::DUMP_DIRECTORY)) {
                    $fileCount++;

                    continue;
                }

                $entrySize = (int) $stat['size'];
                if (isset($databaseDumps[$name])) {
                    $problems[] = "Voce duplicata nell'archivio: {$name}, archivio ambiguo, non si ripristina.";
                }
                $databaseDumps[$name] = $entrySize;
                $parsed = $this->parseDumpName($name);
                if ($parsed === null) {
                    $problems[] = "Il dump {$name} non ha il formato atteso (<driver>-<database>.sql[.gz]).";

                    continue;
                }

                if (isset($identities[$parsed['id']])) {
                    $ambiguous[$parsed['id']] = true;
                }
                $identities[$parsed['id']] = true;

                if ($entrySize === 0) {
                    $problems[] = sprintf('Il dump `%s` e\' vuoto.', $name);

                    continue;
                }

                $head = $this->readHead($zip, $name);
                if ($head === null) {
                    $problems[] = "Impossibile leggere {$name}: password errata (BACKUP_ARCHIVE_PASSWORD) o voce corrotta. Il dump non si apre: password dell'archivio assente o sbagliata.";

                    continue;
                }

                $detected = $this->detectFormat($head);
                if ($detected === 'unknown') {
                    $problems[] = sprintf('Il dump `%s` non comincia ne\' come gzip ne\' come SQL.', $name);
                } elseif ($detected !== $parsed['expected']) {
                    $problems[] = "Il dump {$name} ha firma {$detected} ma estensione {$parsed['expected']}: non si sa verificarlo.";
                }
            }
        } finally {
            $zip->close();
        }

        foreach (array_keys($ambiguous) as $id) {
            $problems[] = "Piu' dump per il database «{$id}»: archivio ambiguo, non si ripristina.";
        }

        if ($databaseDumps === []) {
            $problems[] = 'Nessun dump in `'.self::DUMP_DIRECTORY.'`: l\'archivio non contiene nessun dump di database ('.self::DUMP_DIRECTORY.').';
        }

        return $this->make($path, $size, $encrypted, $databaseDumps, $fileCount, $problems);
    }

    /**
     * @param  array<string, int>  $databaseDumps
     * @param  list<string>  $problems
     */
    private function make(
        string $path,
        int $size,
        bool $encrypted,
        array $databaseDumps,
        int $fileCount,
        array $problems,
    ): BackupArchiveData {
        return new BackupArchiveData(
            path: $path,
            problems: $problems,
            size: $size,
            encrypted: $encrypted,
            databaseDumps: $databaseDumps,
            fileCount: $fileCount,
        );
    }

    /**
     * @return array{driver: string, database: string, id: string, expected: 'gzip'|'plain'}|null
     */
    private function parseDumpName(string $name): ?array
    {
        $prefix = preg_quote(self::DUMP_DIRECTORY, '#');
        if (preg_match('#^'.$prefix.'([A-Za-z0-9_]+)-([A-Za-z0-9_$]+)\.sql(\.gz)?$#', $name, $match) !== 1
            || ! isset($match[1], $match[2])
        ) {
            return null;
        }

        $expected = str_ends_with($name, '.sql.gz') ? 'gzip' : 'plain';

        return [
            'driver' => $match[1],
            'database' => $match[2],
            // L'identita' e' il database di origine: mysql-<db> e mariadb-<db>
            // sono due dump dello stesso database, non due scelte legittime.
            'id' => strtolower($match[2]),
            'expected' => $expected,
        ];
    }

    /**
     * @return 'gzip'|'plain'|'unknown'
     */
    private function detectFormat(string $head): string
    {
        if (str_starts_with($head, "\x1f\x8b")) {
            return 'gzip';
        }

        return $this->isKnownDumpSignature($head) ? 'plain' : 'unknown';
    }

    /** Gzip (come lo scrive GzipCompressor) oppure l'inizio di un dump SQL in chiaro. */
    private function isKnownDumpSignature(string $head): bool
    {
        if (str_starts_with($head, "\x1f\x8b")) {
            return true;
        }

        $start = ltrim($head);
        foreach (['--', '/*', 'SET', 'CREATE', 'DROP', 'INSERT', 'USE', 'LOCK'] as $prefix) {
            if (stripos($start, $prefix) === 0) {
                return true;
            }
        }

        return false;
    }

    /** Null se la voce non si apre (password errata o corrotta) o non restituisce byte. */
    private function readHead(ZipArchive $zip, string $entry): ?string
    {
        $stream = $zip->getStream($entry);
        if ($stream === false) {
            return null;
        }

        try {
            $head = fread($stream, self::HEAD_BYTES);
        } catch (\ErrorException|SafeExceptionInterface) {
            fclose($stream);

            return null;
        }
        fclose($stream);

        return $head === '' ? null : $head;
    }
}
