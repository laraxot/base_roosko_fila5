<?php

declare(strict_types=1);

namespace Modules\Activity\Models\Policies;

use Modules\User\Models\Policies\UserBasePolicy;
use Modules\Xot\Contracts\UserContract;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class StoredEventPolicy extends UserBasePolicy
{
    /**
     * Elenco degli eventi: chi ha il permesso `stored_event.viewAny`.
     *
     * Se il permesso non esiste ancora nel database l'accesso e' negato senza errore,
     * come in AuthorizeLogAccessAction. `super-admin` e `activity::admin` non arrivano
     * qui: passano prima da XotBasePolicy::before().
     */
    #[\Override]
    public function viewAny(UserContract $user): bool
    {
        try {
            return $user->hasPermissionTo('stored_event.viewAny');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.restore');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('stored_event.forceDelete');
    }
}
