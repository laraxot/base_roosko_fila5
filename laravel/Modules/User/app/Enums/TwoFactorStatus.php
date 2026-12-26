<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato del secondo fattore (app di autenticazione) di un utente, come lo vede l'amministrazione.
 */
enum TwoFactorStatus: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Enabled = 'enabled';
    case Disabled = 'disabled';
}
