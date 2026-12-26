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
 * Registro del ciclo di vita MFA oltre l'attivazione
 * (VIV-NT-A08-06, #1279, REQ-NT-098): disattivazione da parte
 * dell'utente o di un amministrativo, rigenerazione dei codici di
 * recupero e uso di un codice di recupero lasciano una riga
 * `user.mfa.*` in `activity_log`, come gia' fanno attivazione
 * (`user.mfa.enabled`) e reset amministrativo (`user.mfa.reset`).
 *
 * La chiama `BaseUser::booted()` a ogni salvataggio che cambia
 * segreto o codici, qualunque sia la strada (profilo Filament,
 * azioni amministrative, consumo del codice al login): nessun
 * percorso puo' spegnere o consumare il fattore in silenzio.
 * Mai email, segreto o codici: solo evento, canale, chi lo ha
 * fatto e quanti codici restano.
 */
final class LogAppAuthenticationLifecycleAction
{
    use QueueableAction;

    public const string EVENT_DISABLED = 'user.mfa.disabled';

    public const string EVENT_RECOVERY_REGENERATED = 'user.mfa.recovery_codes_regenerated';

    public const string EVENT_RECOVERY_USED = 'user.mfa.recovery_code_used';

    /** @var list<string> */
    public const array EVENTS = [
        self::EVENT_DISABLED,
        self::EVENT_RECOVERY_REGENERATED,
        self::EVENT_RECOVERY_USED,
    ];

    public function execute(BaseUser $user, string $event, ?int $recoveryCodesRemaining = null): void
    {
        if (! in_array($event, self::EVENTS, true)) {
            return;
        }

        try {
            $actor = Auth::user();
            $causer = $actor instanceof Model && $actor instanceof UserContract ? $actor : null;
            (new LogActivityAction(
                $event,
                $causer,
                $user,
                [
                    'method' => 'app',
                    'channel' => app()->runningInConsole() ? 'cli' : 'web',
                    'self_service' => $causer?->is($user) ?? false,
                    'recovery_codes_remaining' => $recoveryCodesRemaining,
                ],
                'User MFA lifecycle: '.$event,
            ))->execute();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
