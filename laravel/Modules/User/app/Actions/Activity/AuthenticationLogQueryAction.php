<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\AuthenticationLog;
use Spatie\QueueableAction\QueueableAction;

/**
 * La query del registro accessi di **un** autenticabile: i suoi login, nient'altro.
 *
 * E' l'unica Action che costruisce questa query. Fino al 2026-12-15 ne esistevano tre, con lo
 * stesso corpo in tre namespace diversi (`Auth\GetAuthenticationLogQueryAction`,
 * `Authentication\GetAuthenticationLogQueryForAuthenticatableAction`): nessuna leggeva piu' del
 * dovuto, ma la prossima restrizione ne avrebbe toccata una sola e le altre due sarebbero
 * rimaste indietro in silenzio — che e' come `ScopesToSurveyTenant` di Quaeris e' nato
 * (module_quaeris_fila5#178). Resta questa perche' sta accanto a
 * `ScopeAuthenticationLogsToViewerAction`, l'altra Action che interroga lo stesso registro.
 *
 * Non confonderle: qui il filtro e' «questo autenticabile», li' e' «cosa puo' vedere chi
 * guarda». Chi mostra il registro a un utente vuole la seconda.
 *
 * @see docs/contracts/registro-accessi.md
 *
 * @contract docs/contracts/registro-accessi.md
 */
final class AuthenticationLogQueryAction
{
    use QueueableAction;

    /** @phpstan-return Builder<AuthenticationLog> */
    public function execute(Model $authenticatable): Builder
    {
        $key = $authenticatable->getKey();

        // Un autenticabile mai salvato ha chiave nulla, e `where(col, null)`
        // diventa `whereNull(col)`: leggeva e aggiornava le righe orfane del
        // suo tipo. Stessa regola dello scope per gestore: identificativo
        // inutilizzabile (nullo, vuoto, zero, negativo) = nessuna riga
        // (module_quaeris_fila5#165).
        if (! is_int($key) && ! is_string($key)) {
            return AuthenticationLog::query()->whereRaw('1 = 0');
        }
        $key = is_string($key) ? trim($key) : $key;
        if ($key === '' || $key === 0 || $key === '0' || (is_numeric($key) && (int) $key <= 0)) {
            return AuthenticationLog::query()->whereRaw('1 = 0');
        }

        // Tutte le forme del tipo (alias e FQCN legacy, dodicesimo giro
        // #165): la stessa lista dello scope per chi guarda.
        return AuthenticationLog::query()
            ->whereIn('authenticatable_type', ScopeAuthenticationLogsToViewerAction::authenticatableTypes($authenticatable))
            ->where('authenticatable_id', $key);
    }
}
