<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Modules\Xot\Datas\BackupDumpCheckData;
use Spatie\QueueableAction\QueueableAction;

use function Safe\fclose;
use function Safe\file_get_contents;
use function Safe\filesize;
use function Safe\fopen;
use function Safe\fread;

/**
 * Legge un dump per intero e dice se e' integro, senza toccare il database.
 *
 * REQ-34 della gara Viveracqua (module_quaeris_fila5#169). Serve prima di `database:restore`:
 * un archivio scaricato a meta' si riconosce qui, non a tabelle gia' sovrascritte.
 *
 * Come si riconosce un dump gzip troncato o corrotto: gli ultimi otto byte di un file gzip sono
 * il CRC32 e la dimensione (modulo 2^32) del contenuto decompresso. Si decomprime tutto il
 * flusso calcolando il CRC strada facendo e si confrontano i due numeri. Il flusso
 * `compress.zlib://` da solo NON basta: su un file troncato restituisce i byte che e' riuscito a
 * decomprimere e finisce senza errore (misurato: 70.977 byte su 130.000 attesi, nessun errore).
 *
 * Un dump in chiaro non porta con se' niente da confrontare: di quello si verifica solo che
 * abbia byte. Dirlo e' piu' utile che fingere un controllo che non c'e'.
 */
class VerifyBackupDumpAction
{
    use QueueableAction;

    /** Testa di un file gzip: 0x1f 0x8b. */
    public const string GZIP_MAGIC = "\x1f\x8b";

    /** Un gzip vuoto e' gia' 20 byte: sotto i 18 non c'e' nemmeno l'intestazione col trailer. */
    private const int GZIP_MINIMUM_BYTES = 18;

    private const int CHUNK_BYTES = 1_048_576;

    public function execute(string $path): BackupDumpCheckData
    {
        if (! is_file($path)) {
            return new BackupDumpCheckData(0, 'Dump non trovato: '.$path);
        }

        $size = filesize($path);
        if ($size === 0) {
            return new BackupDumpCheckData(0, 'Dump vuoto (0 byte): '.$path);
        }

        if (! self::isGzip($path)) {
            return new BackupDumpCheckData($size);
        }

        if ($size < self::GZIP_MINIMUM_BYTES) {
            return new BackupDumpCheckData(0, sprintf('Dump gzip troncato: %d byte, troppo pochi per contenere un archivio.', $size));
        }

        return $this->checkGzip($path, $size);
    }

    /** Un dump compresso o uno in chiaro: lo dicono i primi due byte, non l'estensione. */
    public static function isGzip(string $path): bool
    {
        return is_file($path) && file_get_contents($path, false, null, 0, 2) === self::GZIP_MAGIC;
    }

    private function checkGzip(string $path, int $size): BackupDumpCheckData
    {
        $trailer = file_get_contents($path, false, null, $size - 8, 8);
        if (strlen($trailer) !== 8) {
            return new BackupDumpCheckData(0, 'Dump gzip senza trailer: file troncato.');
        }

        $expectedCrc = $this->littleEndian($trailer, 0);
        $expectedBytes = $this->littleEndian($trailer, 4);

        $stream = fopen('compress.zlib://'.$path, 'rb');
        $context = hash_init('crc32b');
        $bytes = 0;

        try {
            while (! feof($stream)) {
                $chunk = fread($stream, self::CHUNK_BYTES);
                $bytes += strlen($chunk);
                hash_update($context, $chunk);
            }
        } catch (\Throwable $throwable) {
            // zlib si ferma a meta' quando i dati compressi non tornano: e' un dump corrotto.
            return new BackupDumpCheckData(0, 'Dump gzip illeggibile, la decompressione si e\' fermata: '.$throwable->getMessage());
        } finally {
            fclose($stream);
        }

        if (($bytes % 4_294_967_296) !== $expectedBytes) {
            return new BackupDumpCheckData(0, sprintf(
                'Dump gzip incompleto: letti %d byte, l\'archivio ne dichiara %d.',
                $bytes,
                $expectedBytes,
            ));
        }

        if ((int) hexdec(hash_final($context)) !== $expectedCrc) {
            return new BackupDumpCheckData(0, 'Dump gzip corrotto: il CRC32 non corrisponde a quello scritto nell\'archivio.');
        }

        return new BackupDumpCheckData($bytes);
    }

    /** I quattro byte che gzip scrive in coda, dal meno significativo. */
    private function littleEndian(string $bytes, int $offset): int
    {
        return ord($bytes[$offset])
            | (ord($bytes[$offset + 1]) << 8)
            | (ord($bytes[$offset + 2]) << 16)
            | (ord($bytes[$offset + 3]) << 24);
    }
}
