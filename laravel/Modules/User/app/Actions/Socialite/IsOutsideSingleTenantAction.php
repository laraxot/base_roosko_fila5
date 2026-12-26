<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Modules\Xot\Contracts\UserContract;

/**
 * La regola «un utente SSO sta con un solo gestore» (REQ-03, laraxot/module_quaeris_fila5#84), in un posto solo.
 *
 * Vero quando l'utente ha zero gestori o piu' di uno. Il super-admin (lo staff del fornitore) e' fuori dalla regola.
 * Non legge la configurazione: se la regola e' accesa lo decide chi chiama.
 * La usano il login SSO (`LoginUserAction`, che blocca) e il censimento `user:sso-single-tenant-census`
 * (che conta, prima di accendere `sso_require_single_tenant` in produzione).
 */
final class IsOutsideSingleTenantAction
{
    public function execute(UserContract $user): bool
    {
        if ($user->hasRole('super-admin')) {
            return false;
        }

        return $user->tenants()->count() !== 1;
    }
}
