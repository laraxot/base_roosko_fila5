<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato di elaborazione (classificazione AI / proposta) di un messaggio.
 * Label/color/icon/description nelle traduzioni
 * channel_message_processing_status_enum.php (it/en/es), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
enum ChannelMessageProcessingStatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Pending = 'pending';
    case Processing = 'processing';
    case Processed = 'processed';
    case NeedsReview = 'needs_review';
    case Failed = 'failed';
}
