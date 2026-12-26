<?php

declare(strict_types=1);

namespace Modules\Job\Models\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredFilamentAbilities;

/**
 * Base delle policy Job: dichiara le abilita' di massa e di export che
 * Filament interroga, negate come in `XotBasePolicy`
 * (laraxot/module_quaeris_fila5#104). Senza il metodo Filament le
 * considera consentite. Super-admin e `job::admin` passano da `before()`.
 */
abstract class JobBasePolicy
{
    use DeniesUndeclaredFilamentAbilities;
    use HandlesAuthorization;

    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function xlsExport(UserContract $_user): bool
    {
        return false;
    }

    public function graduatoriaPdf(UserContract $_user): bool
    {
        return false;
    }

    public function before(UserContract $user, string $_ability): ?bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Il ruolo che apre il pannello del modulo gestisce tutto il modulo (ADR Xot module-admin-role-policy-bypass).
        if ($user->hasRole('job::admin')) {
            return true;
        }

        return null;
    }
}
