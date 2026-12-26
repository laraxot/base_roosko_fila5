<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Activity\Actions\LogActivityAction;
use Modules\User\Models\BaseUser;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

/**
 * Lascia la riga `user.mfa.enabled` in `activity_log` quando un utente attiva l'autenticazione a due
 * fattori (REQ-NT-098, riga VIV-NT-A08-06): utente come soggetto, chi lo ha fatto come causer (se in
 * sessione), canale e se l'attivazione e' sua. Mai email, segreto, codici di recupero o URI di
 * enrollment. Gemella di `user.mfa.reset` ({@see ResetAppAuthenticationAction}).
 *
 * La chiama `BaseUser::booted()` quando `app_authentication_secret` passa da vuoto a valorizzato, cioe'
 * da qualunque strada che salva il segreto: sezione MFA del profilo Filament e
 * {@see EnableAppAuthenticationAction}.
 *
 * Il fattore e' gia' salvato: un registro non scrivibile non deve far credere che l'attivazione non sia
 * avvenuta (stessa scelta del reset). L'errore si segnala.
 */
final class LogAppAuthenticationActivationAction
{
    use QueueableAction;

    public const string LOG_EVENT = 'user.mfa.enabled';

    public function execute(BaseUser $user): void
    {
        try {
            $actor = Auth::user();
            $causer = $actor instanceof Model && $actor instanceof UserContract ? $actor : null;
            (new LogActivityAction(
                self::LOG_EVENT,
                $causer,
                $user,
                [
                    'method' => 'app',
                    'channel' => app()->runningInConsole() ? 'cli' : 'web',
                    'self_enrolled' => $causer?->is($user) ?? false,
                ],
                'User MFA enabled',
            ))->execute();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
