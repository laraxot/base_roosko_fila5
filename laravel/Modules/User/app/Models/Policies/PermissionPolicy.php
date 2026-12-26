<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\Permission;
use Modules\Xot\Contracts\UserContract;

/**
 * Permessi: gestione riservata a super-admin e `user::admin` (passano da
 * `XotBasePolicy::before()`), come i ruoli in {@see RolePolicy}.
 *
 * Il catalogo e' dichiarato nel `PermissionSeeder` e vigilato dalla guardia drift
 * (laraxot/module_quaeris_fila5#104): concedere create/update/delete a ogni utente
 * autenticato, come faceva questa policy, riapriva fuori matrice la creazione dei
 * permessi e permetteva di rinominare o cancellare voci del catalogo, concedendo o
 * togliendo accessi a tutti i ruoli che le usano.
 */
class PermissionPolicy extends UserBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, Permission $_permission): bool
    {
        return true;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }

    public function delete(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }

    public function restore(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }
}
