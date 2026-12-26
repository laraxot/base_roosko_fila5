<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Policies;

use Modules\Notify\Models\Contact;
use Modules\Xot\Contracts\UserContract;

/**
 * Contact: nessuna abilita' concessa fuori da super-admin e admin del modulo
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * Era una policy vuota: i metodi CRUD mancanti Filament li considera
 * consentiti, quindi la pagina diretta della risorsa non aveva nessuna
 * guardia esplicita. I deny sono scritti uno per uno: chi domani deve
 * concedere un'abilita' la dichiara qui, con la sua regola.
 */
class ContactPolicy extends NotifyBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, Contact $_contact): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, Contact $_contact): bool
    {
        return false;
    }

    public function delete(UserContract $_user, Contact $_contact): bool
    {
        return false;
    }

    public function restore(UserContract $_user, Contact $_contact): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, Contact $_contact): bool
    {
        return false;
    }
}
