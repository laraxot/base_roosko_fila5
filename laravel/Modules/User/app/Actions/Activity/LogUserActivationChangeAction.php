<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Support\Facades\Auth;
use Modules\User\Models\BaseUser;
use Spatie\QueueableAction\QueueableAction;

/**
 * Traccia nell'audit chi ha attivato o disattivato un account, quando e su chi (module_quaeris_fila5#110, REQ-01 gara Viveracqua).
 *
 * Il soggetto e' l'utente toccato, l'autore e' chi e' autenticato in quel momento (nullo da console o da job: resta tracciato
 * il fatto, non l'autore). Nelle proprieta' va solo lo stato nuovo: niente email o altri dati personali dell'utente.
 */
class LogUserActivationChangeAction
{
    use QueueableAction;

    public function execute(BaseUser $user, bool $isActive): void
    {
        activity()
            ->performedOn($user)
            ->causedBy(Auth::user())
            ->event($isActive ? 'activated' : 'deactivated')
            ->withProperties(['is_active' => $isActive])
            ->log($isActive ? 'User account activated' : 'User account deactivated');
    }
}
