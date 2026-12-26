<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\TeamPermission;
use Modules\Xot\Contracts\UserContract;

/**
 * Permessi di team: riservati a super-admin e `user::admin` (passano da
 * `XotBasePolicy::before()`), come ruoli e catalogo permessi
 * (laraxot/module_quaeris_fila5#104).
 *
 * Era una policy vuota: i metodi mancanti Filament li considera consentiti, quindi
 * assegnare un permesso a un utente nel team non aveva nessuna guardia esplicita.
 */
class TeamPermissionPolicy extends UserBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, TeamPermission $_teamPermission): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, TeamPermission $_teamPermission): bool
    {
        return false;
    }

    public function delete(UserContract $_user, TeamPermission $_teamPermission): bool
    {
        return false;
    }

    public function restore(UserContract $_user, TeamPermission $_teamPermission): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, TeamPermission $_teamPermission): bool
    {
        return false;
    }
}
