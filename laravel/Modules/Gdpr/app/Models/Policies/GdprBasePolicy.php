<?php

declare(strict_types=1);

namespace Modules\Gdpr\Models\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredFilamentAbilities;

abstract class GdprBasePolicy
{
    // Abilita' di massa/relazioni negate come in XotBasePolicy
    // (laraxot/module_quaeris_fila5#104, quarto giro): senza il metodo
    // Filament le considera consentite a chi ha viewAny. Il bypass di
    // before() (super-admin e, dove dichiarato, admin del modulo) resta.
    use DeniesUndeclaredFilamentAbilities;
    use HandlesAuthorization;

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
        if (XotData::make()->super_admin === $user->email) {
            return true;
        }

        // Il ruolo che apre il pannello del modulo gestisce tutto il modulo (ADR Xot module-admin-role-policy-bypass).
        if ($user->hasRole(['super-admin', 'gdpr::admin'])) {
            return true;
        }

        return null;
    }
}
