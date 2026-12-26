<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Log;

use Modules\Activity\Datas\LogEntryData;
use Modules\Xot\Actions\Log\MaskLogPiiAction as XotMaskLogPiiAction;

/**
 * Mascheramento PII dei log per la pagina LogViewer e il download (#49).
 *
 * La primitiva (pattern, configurazione fail-closed) vive in Xot
 * ({@see XotMaskLogPiiAction}) perche' anche la risorsa condivisa
 * Xot\LogResource mostra contenuto di log e deve mascherare con le stesse
 * regole: due implementazioni divergerebbero e la piu' debole diventerebbe
 * la scorciatoia col grezzo. Qui resta solo il mascheramento della voce
 * parse-ata, che e' un tipo di Activity.
 *
 * Il mascheramento avviene PRIMA di ricerca e filtro (vedi
 * BuildLogViewerStateAction): cercare un'email esatta non deve diventare un
 * oracolo che conferma la sua presenza nel file.
 *
 * @see docs/contracts/mask-log-pii-action.md
 *
 * @contract docs/contracts/mask-log-pii-action.md
 */
class MaskLogPiiAction extends XotMaskLogPiiAction
{
    public function maskEntry(LogEntryData $entry): LogEntryData
    {
        if (! $this->isEnabled()) {
            return $entry;
        }

        return new LogEntryData(
            timestamp: $entry->timestamp,
            environment: $entry->environment,
            level: $entry->level,
            message: $this->execute($entry->message),
            body: $this->execute($entry->body),
        );
    }
}
