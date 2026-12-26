<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\User\Models\BaseUser;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

/**
 * Azzera il secondo fattore (app di autenticazione e codici di recupero) di un utente che ha
 * perso il telefono e non ha piu' i codici. Al login successivo l'MFA obbligatoria gli chiede di
 * configurarlo di nuovo prima di entrare.
 *
 * Procedura, con la verifica dell'identita' che deve precederla:
 * `Modules/Quaeris/docs/gara/gestione-account.md` (module_quaeris_fila5#118, REQ-02).
 *
 * Il reset chiude anche gli accessi gia' concessi (token Passport e
 * refresh, cookie "ricordami", sessioni su database): senza, il telefono
 * perso o una sessione rubata restavano un ingresso `auth:api` senza
 * secondo fattore anche dopo la recovery (quinto giro #84). Revoca prima
 * dell'azzeramento: se la revoca fallisce il fattore resta e si riprova.
 *
 * Ogni reset lascia la riga `user.mfa.reset` in `activity_log`: utente come
 * soggetto, chi lo ha fatto come causer (se in sessione), canale e
 * riferimento della richiesta. Mai email, segreto o codici
 * (quaeris-tv/base_quaeris_fila5#371).
 */
class ResetAppAuthenticationAction
{
    use QueueableAction;

    public const string LOG_EVENT = 'user.mfa.reset';

    /**
     * @param  string  $channel  da dove arriva il reset: `cli`, `panel`, ...
     * @param  string|null  $ticket  riferimento della richiesta con la verifica dell'identita'
     */
    public function execute(HasAppAuthentication&HasAppAuthenticationRecovery $user, string $channel = 'unknown', ?string $ticket = null): void
    {
        if ($user instanceof BaseUser) {
            app(RevokeUserAccessAction::class)->execute($user);
            $this->deleteDatabaseSessions($user);
        }

        $user->saveAppAuthenticationSecret(null);
        $user->saveAppAuthenticationRecoveryCodes(null);

        $this->logReset($user, $channel, $ticket);
    }

    /**
     * Il fattore e' gia' azzerato: un registro non scrivibile non deve far
     * credere che il reset non sia avvenuto. L'errore si segnala.
     */
    private function logReset(HasAppAuthentication&HasAppAuthenticationRecovery $user, string $channel, ?string $ticket): void
    {
        try {
            $this->writeLog($user, $channel, $ticket);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function writeLog(HasAppAuthentication&HasAppAuthenticationRecovery $user, string $channel, ?string $ticket): void
    {
        $actor = Auth::user();
        $logger = activity()
            ->causedBy($actor instanceof Model ? $actor : null)
            ->withProperties(array_filter([
                'channel' => $channel,
                'ticket' => $ticket,
            ], static fn (?string $value): bool => $value !== null));
        if ($user instanceof Model) {
            $logger->performedOn($user);
        }
        $logger->log(self::LOG_EVENT);
    }

    /**
     * Sessioni web aperte su altri dispositivi: con driver `database` si
     * cancellano le righe dell'utente; con altri driver non c'e' un
     * indice per utente e restano revoca token e rotazione "ricordami".
     */
    private function deleteDatabaseSessions(BaseUser $user): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        $table = config('session.table', 'sessions');
        if (! is_string($table) || $table === '' || ! Schema::hasTable($table) || ! Schema::hasColumn($table, 'user_id')) {
            return;
        }

        $connection = config('session.connection');
        DB::connection(is_string($connection) ? $connection : null)->table($table)
            ->where('user_id', $user->getKey())
            ->delete();
    }
}
