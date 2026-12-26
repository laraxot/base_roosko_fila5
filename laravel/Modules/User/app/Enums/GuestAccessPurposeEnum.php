<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Scopo del link cliente senza account (ex pannello customer iTER7,
 * sostituito dal link semplice). Etichette/colori/icone/descrizioni da
 * traduzioni user::guest_access_purpose_enum.values.* (prototipo
 * Laraxot EnumTrait).
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
enum GuestAccessPurposeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case QuoteAcceptance = 'quote_acceptance';
    case WorkStatus = 'work_status';
    case ReportView = 'report_view';
    case ReportSignature = 'report_signature';
    case InvoiceView = 'invoice_view';

    /** Accettazione e firma valgono una volta sola. */
    public function isSingleUse(): bool
    {
        return $this === self::QuoteAcceptance || $this === self::ReportSignature;
    }
}
