<?php

declare(strict_types=1);

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\Xot\Contracts\UserContract;

/**
 * Il reset della password chiude gli accessi gia' concessi
 * (laraxot/module_quaeris_fila5#84, #76, sesto giro).
 *
 * Il reset MFA lo faceva dal quinto giro, il reset password no: chi
 * recuperava l'account perche' la password era compromessa la cambiava,
 * ma un token Passport gia' emesso e le sessioni su database degli altri
 * dispositivi restavano ingressi validi, senza secondo fattore su
 * `auth:api`. La recovery non chiudeva l'attaccante fuori.
 *
 * L'evento `PasswordReset` e' emesso da tutti i flussi (pannello
 * Filament, widget, Volt, cambio password dal profilo): qui si revocano
 * token Passport, refresh e cookie "ricordami" (`RevokeUserAccessAction`,
 * la stessa di disattivazione/cancellazione/reset MFA) e si cancellano
 * le sessioni database dell'utente tranne quella corrente, che e' di chi
 * ha appena dimostrato il controllo dell'account.
 *
 * Controlla il contratto `UserContract`, non `BaseUser` (guardia `tests/Unit/Contracts/UserContractBoundaryTest.php`).
 *
 * @see Modules/User/docs/auth-security.md
 */
class PasswordResetListener
{
    /** @see Modules/User/docs/auth-security.md */
    public function handle(PasswordReset $event): void
    {
        $user = $event->user;
        if (! $user instanceof UserContract) {
            return;
        }

        app(RevokeUserAccessAction::class)->execute($user);
        $this->deleteOtherDatabaseSessions($user);
    }

    private function deleteOtherDatabaseSessions(UserContract $user): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        $table = config('session.table', 'sessions');
        if (! is_string($table) || $table === '' || ! Schema::hasTable($table) || ! Schema::hasColumn($table, 'user_id')) {
            return;
        }

        $connection = config('session.connection');
        $query = DB::connection(is_string($connection) ? $connection : null)->table($table)
            ->where('user_id', $user->getKey());

        $currentSessionId = session()->getId();
        if ($currentSessionId !== '') {
            $query->where('id', '!=', $currentSessionId);
        }

        $query->delete();
    }
}
