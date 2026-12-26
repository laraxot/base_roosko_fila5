<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Safe\Exceptions\SafeExceptionInterface;
use Spatie\QueueableAction\QueueableAction;

use function Safe\fclose;
use function Safe\fread;
use function Safe\inflate_add;
use function Safe\inflate_init;

/**
 * Legge un dump di database da un archivio di spatie/laravel-backup e lo restituisce decompresso, a
 * pezzi, senza scrivere nulla su disco (module_quaeris_fila5#169).
 *
 * Il generatore e' anche la verifica d'integrita': se la password e' sbagliata, se lo zip o il gzip
 * sono corrotti o troncati, o se il dump contiene istruzioni che escono dal database scelto
 * (CheckBackupDumpStatementsAction: `USE`, oggetti qualificati con un altro schema, commenti
 * eseguibili compresi; un dump di spatie non le ha mai, perche' passa il nome del database come
 * argomento e non usa `--databases`), lancia un'eccezione. Chi lo consuma fino in fondo senza
 * eccezioni ha un dump integro; chi lo manda a `mysql` deve averlo consumato tutto prima
 * (la prova di ripristino lo fa in verifica, prima di --execute).
 */
final class GetBackupDumpChunksAction
{
    use QueueableAction;

    private const int CHUNK_BYTES = 65_536;

    /**
     * @return \Generator<int, string>
     *
     * @throws \RuntimeException
     */
    public function execute(string $archive, string $entry, ?string $password): \Generator
    {
        $zip = new \ZipArchive;
        $opened = $zip->open($archive, \ZipArchive::RDONLY);
        if ($opened !== true) {
            throw new \RuntimeException("Impossibile aprire l'archivio (codice zip {$opened}).");
        }

        if ($password !== null && $password !== '') {
            $zip->setPassword($password);
        }

        $stream = $zip->getStream($entry);
        if ($stream === false) {
            $zip->close();

            throw new \RuntimeException("Impossibile leggere {$entry}: password errata (BACKUP_ARCHIVE_PASSWORD) o voce corrotta.");
        }

        $inflate = inflate_init(ZLIB_ENCODING_GZIP);

        $guard = new CheckBackupDumpStatementsAction;
        while (! feof($stream)) {
            try {
                $raw = fread($stream, self::CHUNK_BYTES);
            } catch (\ErrorException|SafeExceptionInterface $e) {
                throw new \RuntimeException("Lettura di {$entry} interrotta: voce corrotta o password errata.", previous: $e);
            }
            if ($raw === '') {
                // Fine del flusso senza `feof`: se il gzip non e' completo lo dice il controllo qui sotto.
                break;
            }

            try {
                $plain = inflate_add($inflate, $raw, ZLIB_NO_FLUSH);
            } catch (\ErrorException|SafeExceptionInterface $e) {
                throw new \RuntimeException("Il gzip di {$entry} e' corrotto.", previous: $e);
            }
            if ($plain === '') {
                continue;
            }

            try {
                $guard->feed($plain);
            } catch (\RuntimeException $e) {
                throw new \RuntimeException("{$entry}: ".$e->getMessage(), previous: $e);
            }

            yield $plain;
        }
        fclose($stream);
        $zip->close();

        if (inflate_get_status($inflate) !== ZLIB_STREAM_END) {
            throw new \RuntimeException("Il dump {$entry} e' troncato: il gzip non arriva alla fine.");
        }
        try {
            $guard->finish();
        } catch (\RuntimeException $e) {
            throw new \RuntimeException("{$entry}: ".$e->getMessage(), previous: $e);
        }
    }
}
