<?php

declare(strict_types=1);

namespace Modules\Job\Models\Policies;

use Modules\Job\Models\Parameter;
use Modules\Xot\Contracts\UserContract;

/**
 * Parameter: nessuna abilita' concessa fuori da super-admin e admin del modulo
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * Era una policy vuota: i metodi CRUD mancanti Filament li considera
 * consentiti, quindi la pagina diretta della risorsa non aveva nessuna
 * guardia esplicita. I deny sono scritti uno per uno: chi domani deve
 * concedere un'abilita' la dichiara qui, con la sua regola.
 */
class ParameterPolicy extends JobBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, Parameter $_parameter): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, Parameter $_parameter): bool
    {
        return false;
    }

    public function delete(UserContract $_user, Parameter $_parameter): bool
    {
        return false;
    }

    public function restore(UserContract $_user, Parameter $_parameter): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, Parameter $_parameter): bool
    {
        return false;
    }
}
