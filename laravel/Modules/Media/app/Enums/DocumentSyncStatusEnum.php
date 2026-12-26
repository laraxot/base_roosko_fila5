<?php

declare(strict_types=1);

namespace Modules\Media\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato di sincronizzazione di un documento catturato in cantiere
 * (foto/schizzo/firma anche offline, con coda visibile).
 * Label/color/icon/description nelle traduzioni
 * document_sync_status_enum.php (it/en/es), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
enum DocumentSyncStatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Synced = 'synced';
    case PendingSync = 'pending_sync';
    case SyncFailed = 'sync_failed';
}
