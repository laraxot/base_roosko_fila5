<?php

declare(strict_types=1);
/**
 * @see https://github.com/rappasoft/laravel-authentication-log/blob/main/src/Listeners/LogoutListener.php
 */

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\User\Actions\Activity\AuthenticationLogQueryAction;
use Modules\User\Actions\GetCurrentDeviceAction;
use Modules\User\Contracts\HasAuthentications;
use Modules\User\Contracts\UserContract;
use Modules\User\Models\DeviceUser;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

class LogoutListener
{
    protected Request $request;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Handle the event.
     */
    public function handle(Logout $event): void
    {
        EnsureMultiFactorChallengePassedMiddleware::forgetSessionVerification();

        try {
            // Verifica se l'utente esiste prima di procedere
            if (! $event->user) {
                Log::warning('Tentativo di logout per un utente non autenticato');

                return;
            }

            $device = app(GetCurrentDeviceAction::class)->execute();

            // Aggiorna il pivot solo se abbiamo sia l'utente che il device
            if ($device) {
                try {
                    $pivot = DeviceUser::firstOrCreate([
                        'user_id' => $event->user->getAuthIdentifier(),
                        'device_id' => $device->id,
                    ]);
                    $pivot->update(['logout_at' => now()]);
                } catch (\Exception $e) {
                    // Nei log va la classe, mai il messaggio: quello di una
                    // QueryException contiene i bindings interpolati (IP, user
                    // agent) e li copierebbe fuori dal registro ristretto per
                    // gestore e fuori dalla sua retention (#165, #49).
                    Log::error('Errore durante l\'aggiornamento del pivot device-user', [
                        'exception' => $e::class,
                        'user_id' => $event->user->getAuthIdentifier(),
                        'device_id' => $device->id,
                    ]);
                }
            }

            // Gestione delle autenticazioni
            if ($event->user instanceof UserContract && $event->user instanceof HasAuthentications) {
                try {
                    $event
                        ->user
                        ->authentications()
                        ->create([
                            'type' => 'logout',
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                        ]);
                } catch (\Exception $e) {
                    Log::error('Errore durante la creazione del log di autenticazione', [
                        'exception' => $e::class,
                        'user_id' => $event->user->getAuthIdentifier(),
                    ]);
                }
            }

            // Log dell'evento
            Log::debug('Logout effettuato', [
                'user_id' => $event->user->getAuthIdentifier(),
                'device_id' => $device->id,
                'timestamp' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Errore durante il logout', [
                'exception' => $e::class,
                'user_id' => $event->user->getAuthIdentifier(),
            ]);
        }
    }

    /**
     * Rimuove i remember tokens.
     */
    public function forgetRememberTokens(Logout $event): void
    {
        if ($event->user instanceof UserContract && $event->user instanceof Model) {
            try {
                app(AuthenticationLogQueryAction::class)->execute($event->user)
                    ->whereNotNull('remember_token')
                    ->update([
                        'remember_token' => null,
                    ]);
            } catch (\Exception $e) {
                Log::error('Errore durante la rimozione dei remember tokens', [
                    'exception' => $e::class,
                    'user_id' => $event->user->getAuthIdentifier(),
                ]);
            }
        }
    }
}
