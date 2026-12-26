<?php

declare(strict_types=1);

namespace Modules\Activity\Models\Policies;

use Modules\User\Models\Policies\UserBasePolicy;
use Modules\Xot\Contracts\UserContract;

/**
 * Registro delle attivita' in sola aggiunta (REQ-27,
 * laraxot/module_quaeris_fila5#76): come il registro degli accessi, le
 * abilita' che lo modificano sono negate a tutti, super-admin e
 * `activity::admin` compresi. Prima `before()` li faceva superare e
 * `activity.update/delete/create` concedeva agli altri: dal pannello si
 * riscriveva la tracciabilita'. Le scritture di sistema (activity()) non
 * passano dalla policy; la potatura resta lo scheduler con la retention
 * dichiarata (`activitylog:clean`, #165), non un'azione da pannello.
 */
class ActivityPolicy extends UserBasePolicy
{
    /** @var list<string> abilita' che modificano il registro: negate a tutti */
    private const array MUTATING_ABILITIES = [
        'create',
        'update',
        'delete',
        'deleteAny',
        'restore',
        'restoreAny',
        'forceDelete',
        'forceDeleteAny',
        'replicate',
        'reorder',
    ];

    public function before(UserContract $user, string $ability): ?bool
    {
        if (\in_array($ability, self::MUTATING_ABILITIES, true)) {
            return false;
        }

        return parent::before($user, $ability);
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionTo('activity.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate('activity.view');
    }

    /*
     * I metodi mutanti restano dichiarati e negano: Filament, se il metodo
     * manca, considera l'abilita' consentita (stessa ragione di
     * AuthenticationLogPolicy).
     */
    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user): bool
    {
        return false;
    }

    public function delete(UserContract $_user): bool
    {
        return false;
    }

    public function restore(UserContract $_user): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user): bool
    {
        return false;
    }
}
