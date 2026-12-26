<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\Role;
use Modules\User\Models\SocialiteUser;
use Modules\Xot\Contracts\UserContract;

/**
 * SocialiteUser: nessuna abilita' concessa fuori da super-admin e `user::admin`
 * (passano da `XotBasePolicy::before()`), laraxot/module_quaeris_fila5#104.
 * `create` e `update` sono del solo super-admin.
 *
 * Era una policy vuota: `viewAny` ereditata negava, ma i metodi CRUD
 * mancanti Filament li considera consentiti, quindi la pagina diretta
 * della risorsa non aveva nessuna guardia esplicita. I deny sono scritti
 * uno per uno, come in `TeamPermissionPolicy`: chi domani deve concedere
 * un'abilita' la dichiara qui, con la sua regola.
 */
class SocialiteUserPolicy extends UserBasePolicy
{
    /**
     * Il legame identita'-account decide su quale account entra chi accede via SSO: riscriverlo equivale a
     * entrare come quell'utente, super-admin compreso (#84). `user::admin` continua a vedere e scollegare.
     */
    public function before(UserContract $user, string $ability): ?bool
    {
        if (\in_array($ability, ['create', 'update'], true)) {
            return $user->hasRole(Role::SUPER_ADMIN);
        }

        return parent::before($user, $ability);
    }

    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, SocialiteUser $_socialiteUser): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, SocialiteUser $_socialiteUser): bool
    {
        return false;
    }

    public function delete(UserContract $_user, SocialiteUser $_socialiteUser): bool
    {
        return false;
    }

    public function restore(UserContract $_user, SocialiteUser $_socialiteUser): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, SocialiteUser $_socialiteUser): bool
    {
        return false;
    }
}
