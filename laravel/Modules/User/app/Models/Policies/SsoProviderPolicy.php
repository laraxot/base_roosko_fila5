<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;

/**
 * Provider SSO: nessuna abilita' fuori da super-admin e `user::admin`
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * Senza policy la risorsa consentiva tutto all'operatore del pannello
 * User, lettura e modifica comprese, su righe che portano `client_secret`
 * e `role_mapping`: chi poteva modificare la mappatura dei ruoli SSO
 * poteva farsi assegnare ruoli al prossimo accesso.
 */
class SsoProviderPolicy extends UserBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, SsoProvider $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, SsoProvider $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, SsoProvider $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, SsoProvider $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, SsoProvider $_record): bool
    {
        return false;
    }
}
