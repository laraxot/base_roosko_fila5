<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\ProfileTeam;
use Modules\Xot\Contracts\UserContract;

/**
 * ProfileTeam: nessuna abilita' concessa fuori da super-admin e `user::admin`
 * (passano da `XotBasePolicy::before()`), laraxot/module_quaeris_fila5#104.
 *
 * Era una policy vuota: `viewAny` ereditata negava, ma i metodi CRUD
 * mancanti Filament li considera consentiti, quindi la pagina diretta
 * della risorsa non aveva nessuna guardia esplicita. I deny sono scritti
 * uno per uno, come in `TeamPermissionPolicy`: chi domani deve concedere
 * un'abilita' la dichiara qui, con la sua regola.
 */
class ProfileTeamPolicy extends UserBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, ProfileTeam $_profileTeam): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, ProfileTeam $_profileTeam): bool
    {
        return false;
    }

    public function delete(UserContract $_user, ProfileTeam $_profileTeam): bool
    {
        return false;
    }

    public function restore(UserContract $_user, ProfileTeam $_profileTeam): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, ProfileTeam $_profileTeam): bool
    {
        return false;
    }
}
