<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato di una conversazione di canale (WhatsApp/Email) nell'inbox Notify.
 * Label/color/icon/description nelle traduzioni
 * channel_conversation_status_enum.php (it/en/es), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
enum ChannelConversationStatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Open = 'open';
    case NeedsReview = 'needs_review';
    case Processed = 'processed';
    case Closed = 'closed';
}
