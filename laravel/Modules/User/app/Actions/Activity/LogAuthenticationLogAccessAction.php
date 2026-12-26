<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Traccia chi legge il registro degli accessi con visibilita' globale.
 *
 * Il super-admin vede i log di tutti i gestori (REQ-27,
 * module_quaeris_fila5#165): "tutti i log" e "minimo privilegio" convivono
 * solo se la lettura e' a sua volta registrata. Si scrive una riga in
 * `activity_log` con causer e contesto, senza contenuti del registro
 * (niente IP, user agent o utenti consultati). Le letture ristrette al
 * proprio gestore non si tracciano: sono l'uso ordinario dichiarato.
 */
final class LogAuthenticationLogAccessAction
{
    use QueueableAction;

    public function executeCurrentUser(string $context): void
    {
        $viewer = Auth::user();

        $this->execute($viewer instanceof UserContract ? $viewer : null, $context);
    }

    public function execute(?UserContract $viewer, string $context): void
    {
        if ($viewer === null || ! $viewer->hasRole('super-admin')) {
            return;
        }

        activity()
            ->causedBy($viewer instanceof Model ? $viewer : null)
            ->withProperties([
                'context' => $context,
                'scope' => 'global',
            ])
            ->log('authentication-log.viewed');
    }
}
