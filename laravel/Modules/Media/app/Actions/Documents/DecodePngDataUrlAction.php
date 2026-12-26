<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Documents;

use InvalidArgumentException;
use Safe\Exceptions\UrlException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\base64_decode;

/**
 * Decodifica e valida un data URL PNG da canvas (firma/schizzo):
 * prefisso, base64 stretto, magic bytes PNG e limite dimensione.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 la stessa
 * decodifica era duplicata in StoreSignatureForModelAction e
 * StoreSketchForModelAction, senza controllo magic/dimensione.
 */
final class DecodePngDataUrlAction
{
    use QueueableAction;

    private const string PREFIX = 'data:image/png;base64,';

    private const string PNG_MAGIC = "\x89PNG\r\n\x1a\n";

    public function execute(string $dataUrl, int $maxBytes = 2097152): string
    {
        if (! str_starts_with($dataUrl, self::PREFIX)) {
            throw new InvalidArgumentException('Immagine firma/schizzo non valida: atteso PNG.');
        }

        try {
            $binary = base64_decode(substr($dataUrl, strlen(self::PREFIX)), true);
        } catch (UrlException) {
            $binary = '';
        }
        if ($binary === '') {
            throw new InvalidArgumentException('Immagine firma/schizzo non valida: base64 errato.');
        }

        if (strlen($binary) > $maxBytes) {
            throw new InvalidArgumentException('Immagine firma/schizzo troppo grande.');
        }

        if (! str_starts_with($binary, self::PNG_MAGIC)) {
            throw new InvalidArgumentException('Immagine firma/schizzo non valida: non è un PNG.');
        }

        return $binary;
    }
}
