<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Policies\Concerns;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;

/**
 * Nega ripristino ed eliminazione definitiva dei record a chi non e' super-admin.
 *
 * Filament considera consentita un'abilita' quando la policy non ha il metodo, e non passa nemmeno da
 * `before()`: su un modello con SoftDeletes chiunque veda la risorsa poteva ripristinare o cancellare
 * per sempre un record cestinato. `DeniesUndeclaredFilamentAbilities` non puo' coprire `restore` e
 * `forceDelete`, perche' le policy concrete le ridefiniscono con il modello tipizzato
 * (`restore(UserContract $user, Area $area)`) e una firma `Model $record` nella base le renderebbe
 * incompatibili. Questo trait si usa quindi direttamente nella policy concreta che non le concede.
 * Il super-admin passa comunque da `XotBasePolicy::before()`.
 */
trait DeniesRestoreAndForceDelete
{
    public function restore(UserContract $user, Model $record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $user, Model $record): bool
    {
        return false;
    }
}
