<?php

declare(strict_types=1);

namespace Modules\Media\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato di una firma leggera su telefono/dispositivo.
 * Firma grafometrica semplice, dichiarata per quello che è:
 * non è FEA/QES e non va venduta come firma vincolante.
 * Label/color/icon/description nelle traduzioni
 * signature_status_enum.php (it/en/es), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
enum SignatureStatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Captured = 'captured';
    case Revoked = 'revoked';
}
