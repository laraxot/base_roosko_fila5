<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Illuminate\Contracts\Auth\Authenticatable;
use Modules\User\Enums\TwoFactorStatus;
use Spatie\QueueableAction\QueueableAction;

/**
 * Stato 2FA di un utente secondo Filament: abilitata quando il segreto dell'app di autenticazione
 * e' presente ({@see AppAuthentication::isEnabled()}).
 */
final class GetTwoFactorStatusAction
{
    use QueueableAction;

    public function execute(HasAppAuthentication&Authenticatable $user): TwoFactorStatus
    {
        return AppAuthentication::make()->isEnabled($user)
            ? TwoFactorStatus::Enabled
            : TwoFactorStatus::Disabled;
    }
}
