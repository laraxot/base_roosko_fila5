<?php

declare(strict_types=1);

namespace Modules\Media\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Firma leggera documenti in Media (AF-8.10): nome, data/ora e
 * hash del documento firmato. NON e FEA/FEQ e non promette valore
 * legale: quello lo decide un provider qualificato, fuori lotto.
 * Modello firma NON censito nel modulo: gateway fail-closed.
 * Prototipo Laraxot: contratti Filament + EnumTrait, presentazione
 * solo in lang/{it,en}/signature_status_enum.php.
 */
enum SignatureStatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Pending = 'pending';
    case Signed = 'signed';
    case Declined = 'declined';
    case Expired = 'expired';
    case Revoked = 'revoked';

    /** @return list<self> */
    public function allowedNext(): array
    {
        return match ($this) {
            self::Pending => [self::Signed, self::Declined, self::Expired, self::Revoked],
            self::Signed => [self::Revoked],
            self::Declined, self::Expired, self::Revoked => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return $next === $this || in_array($next, $this->allowedNext(), true);
    }
}
