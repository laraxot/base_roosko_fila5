<?php

declare(strict_types=1);

namespace Modules\Activity\Models\Policies;

use Modules\User\Models\Policies\UserBasePolicy;
use Modules\Xot\Contracts\UserContract;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class SnapshotPolicy extends UserBasePolicy
{
    /**
     * Elenco degli snapshot: chi ha il permesso `snapshot.viewAny`.
     *
     * Se il permesso non esiste ancora nel database l'accesso e' negato senza errore,
     * come in AuthorizeLogAccessAction. `super-admin` e `activity::admin` non arrivano
     * qui: passano prima da XotBasePolicy::before().
     */
    #[\Override]
    public function viewAny(UserContract $user): bool
    {
        try {
            return $user->hasPermissionTo('snapshot.viewAny');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.restore');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('snapshot.forceDelete');
    }
}
