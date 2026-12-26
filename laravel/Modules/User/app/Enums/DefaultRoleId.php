<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Id storici dei ruoli di base (tabella roles, config permission.table_names.roles).
 *
 * Sostituisce le costanti Role::ROLE_ADMINISTRATOR / ROLE_OWNER / ROLE_USER.
 */
enum DefaultRoleId: int implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Administrator = 1;
    case Owner = 2;
    case User = 3;
}
