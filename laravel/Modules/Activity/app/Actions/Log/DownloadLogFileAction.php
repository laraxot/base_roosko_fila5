<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Log;

use Modules\Activity\Exceptions\InvalidLogFileException;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

use function Safe\fclose;
use function Safe\fopen;
use function Safe\preg_match;

/**
 * Risposta di download per un file di log scelto dall'utente.
 *
 * Il percorso passa da {@see GetLogFilePathAction}, quindi non si puo' uscire da storage/logs.
 *
 * Mascheramento PII (#49): con `activity.log_viewer.mask_pii` attivo (difetto
 * fail-closed, {@see MaskLogPiiAction}) il download NON restituisce il file
 * grezzo — sarebbe la scorciatoia che vanifica il mascheramento in pagina.
 * Il contenuto esce mascherato riga per riga in streaming (StreamedResponse):
 * memoria limitata, non legata alla dimensione del file ne' alla riga piu'
 * lunga — una riga oltre il tetto esce come segnaposto, mai grezza e mai
 * intera in memoria. Anche il nome del file scaricato e' mascherato: un
 * percorso con email o token non deve finire nell'header Content-Disposition
 * ne' sul disco di chi scarica. Solo con
 * mascheramento esplicitamente disattivato si torna a BinaryFileResponse
 * (lettura a blocchi dal disco, niente file intero in memoria né base64).
 *
 * @see docs/contracts/download-log-file-action.md
 *
 * @contract docs/contracts/download-log-file-action.md
 */
class DownloadLogFileAction
{
    use QueueableAction;

    /** Tetto di una riga nel download mascherato (256 KiB, come la coda Xot). */
    private const int MAX_LINE_BYTES = 262144;

    /**
     * @throws InvalidLogFileException se il file non e' valido
     */
    public function execute(string $file): BinaryFileResponse|StreamedResponse
    {
        $resolved = app(GetLogFilePathAction::class)->execute($file);
        $downloadName = str_replace('/', '_', $resolved->relativePath);
        $headers = ['Content-Type' => 'text/plain; charset=UTF-8'];

        $mask = app(MaskLogPiiAction::class);
        if (! $mask->isEnabled()) {
            return response()->download($resolved->absolutePath, $downloadName, $headers);
        }

        // Il nome puo' contenere PII (surveys/<email>.log, token=<valore>.log):
        // mascherato come il contenuto, e senza caratteri da header.
        $downloadName = str_replace(
            ['"', '\\', "\r", "\n"],
            '_',
            $mask->execute($downloadName),
        );

        $absolutePath = $resolved->absolutePath;

        return response()->streamDownload(
            static function () use ($absolutePath, $mask): void {
                // Safe\fopen lancia se il file sparisce tra risoluzione e invio:
                // meglio un errore che un download vuoto scambiato per completo.
                $handle = fopen($absolutePath, 'rb');

                try {
                    $inPrivateKey = false;
                    $discardingLongLine = false;
                    // Tetto per riga: oltre, la riga esce come segnaposto e il
                    // resto viene scartato fino al newline (fail-closed, niente
                    // riga intera in memoria con memory_limit basso).
                    while (($chunk = fgets($handle, self::MAX_LINE_BYTES + 1)) !== false) {
                        $endsLine = str_ends_with($chunk, "\n") || feof($handle);

                        if ($discardingLongLine) {
                            $discardingLongLine = ! $endsLine;

                            continue;
                        }

                        if (! $endsLine) {
                            echo "[masked-long-line]\n";
                            $discardingLongLine = true;

                            continue;
                        }

                        if ($inPrivateKey) {
                            echo MaskLogPiiAction::PLACEHOLDER."\n";
                            // Tredicesimo giro (#49): PEM minuscola o con spazi doppi
                            // non armava/disarmava lo stato riga per riga.
                            $inPrivateKey = preg_match('/END\\s+(?:[A-Z]+\\s+)*PRIVATE\\s+KEY/i', $chunk) !== 1;

                            continue;
                        }

                        if (preg_match('/BEGIN\\s+(?:[A-Z]+\\s+)*PRIVATE\\s+KEY/i', $chunk) === 1) {
                            $inPrivateKey = true;
                        }

                        echo $mask->execute($chunk);
                    }
                } finally {
                    fclose($handle);
                }
            },
            $downloadName,
            $headers,
        );
    }
}
