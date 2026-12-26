<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Elenca i dump di database dentro un archivio di spatie/laravel-backup (module_quaeris_fila5#169).
 *
 * L'archivio e' uno zip (cifrato AES se `backup.backup.password` e' impostata) con un file per
 * database in `db-dumps/<driver>-<database>.sql.gz`, piu' i file di storage. I nomi delle voci
 * non sono cifrati: per elencarli non serve la password. Non legge ne' decomprime nulla.
 */
final class GetBackupDumpsAction
{
    use QueueableAction;

    public const string PREFIX = 'db-dumps/';

    /**
     * @return array<string, string> voce dello zip => nome del database di origine
     *
     * @throws \RuntimeException se l'archivio non si apre, non ha dump o ne ha in un formato che non si sa verificare
     */
    public function execute(string $archive): array
    {
        $zip = new \ZipArchive;
        $opened = $zip->open($archive, \ZipArchive::RDONLY);
        if ($opened !== true) {
            throw new \RuntimeException("Impossibile aprire l'archivio (codice zip {$opened}): non e' uno zip o e' corrotto.");
        }

        $dumps = [];
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if ($name === false || ! str_starts_with($name, self::PREFIX) || str_ends_with($name, '/')) {
                continue;
            }

            if (preg_match('#^'.preg_quote(self::PREFIX, '#').'[a-z0-9]+-([A-Za-z0-9_$]+)\.sql\.gz$#', $name, $match) !== 1 || ! isset($match[1])) {
                $zip->close();

                throw new \RuntimeException("Il dump {$name} non ha il formato atteso (<driver>-<database>.sql.gz): non si sa verificarlo.");
            }

            if (isset($dumps[$name]) || \in_array(strtolower($match[1]), array_map('strtolower', $dumps), true)) {
                $zip->close();

                throw new \RuntimeException("Piu' dump per il database «{$match[1]}»: archivio ambiguo, non si ripristina.");
            }
            $dumps[$name] = $match[1];
        }
        $zip->close();

        if ($dumps === []) {
            throw new \RuntimeException('L\'archivio non contiene nessun dump di database ('.self::PREFIX.').');
        }

        return $dumps;
    }
}
