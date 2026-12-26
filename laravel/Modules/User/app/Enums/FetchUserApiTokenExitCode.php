<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Codici di uscita (diversi da Command::SUCCESS) di `passport:fetch-user-token`.
 *
 * Distinti tra loro cosi' gli script che invocano il comando possono
 * distinguere "ambiente vietato" da "utente inesistente".
 */
enum FetchUserApiTokenExitCode: int implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case InvalidEnvironment = 1;
    case UserNotFound = 2;
}
