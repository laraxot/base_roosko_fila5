<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Ruoli nella ditta (ex Auth iTER7: admin/operator/customer/supplier
 * su 14 pannelli). Qui tre ruoli semplici, una superficie: titolare,
 * capo, operaio. Il cliente non ha account: link semplice
 * (GuestAccessLink). Etichette/colori/icone/descrizioni da traduzioni
 * user::company_role_enum.values.* (prototipo Laraxot EnumTrait).
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
enum CompanyRoleEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Owner = 'owner';
    case Foreman = 'foreman';
    case Worker = 'worker';

    /** Prezzi e margini: mai all'operaio. */
    public function canViewPrices(): bool
    {
        return $this !== self::Worker;
    }

    public function canViewMargins(): bool
    {
        return $this === self::Owner;
    }

    /** Convalida ore e assegnazioni: titolare e capo. */
    public function canApproveHours(): bool
    {
        return $this !== self::Worker;
    }

    public function canManageUsers(): bool
    {
        return $this === self::Owner;
    }

    /** Perimetro assegnato: l'operaio vede solo il suo lavoro. */
    public function seesOnlyAssignedWork(): bool
    {
        return $this === self::Worker;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
