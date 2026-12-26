<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Log;

use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Xot\Contracts\UserContract;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\QueueableAction\QueueableAction;

/**
 * Chi puo' consultare i file di log (decisione D12, #49): di default solo
 * il super-admin nominativo, perche' i log contengono contatti di tutti i
 * gestori. Il permesso `log.viewAny` basta solo con il modo esplicito
 * `activity.log_viewer.access = super_admin_or_permission`; un valore
 * ignoto resta sul default stretto.
 *
 * Se il permesso non esiste ancora nel database, l'accesso e' negato senza errore.
 * La usano sia la pagina Log sia il download, cosi' la regola e' una sola.
 *
 * @see docs/contracts/authorize-log-access-action.md
 *
 * @contract docs/contracts/authorize-log-access-action.md
 */
class AuthorizeLogAccessAction
{
    use QueueableAction;

    public function execute(?Authenticatable $user): bool
    {
        if (! $user instanceof UserContract) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return true;
        }

        if (config('activity.log_viewer.access') !== 'super_admin_or_permission') {
            return false;
        }

        try {
            return $user->hasPermissionTo('log.viewAny');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }
}
