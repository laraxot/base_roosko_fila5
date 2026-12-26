<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Config;
use Spatie\QueueableAction\QueueableAction;

/** Public self-registration only; admin provisioning and SSO have independent policies. */
final class IsPublicRegistrationEnabledAction
{
    use QueueableAction;

    public function execute(): bool
    {
        return Config::get('auth.registration_enabled') !== false;
    }
}
