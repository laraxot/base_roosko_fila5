<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\User;

use Illuminate\Support\Facades\Auth;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Chi puo' vedere chi, in un posto solo (module_quaeris_fila5#163, #72, REQ-17):
 * se stesso e i colleghi dei suoi gestori. Il super-admin vede tutti.
 *
 * La regola viveva dentro `ScopeAuthenticationLogsToViewerAction`; il pannello
 * Gdpr (consensi, eventi, anagrafiche, senza tenancy) e i widget Trend sugli
 * utenti hanno bisogno della stessa risposta: due copie di un filtro di
 * sicurezza sono il punto esatto in cui una restrizione aggiunta a una sola
 * diventa una fuga.
 *
 * Convenzione di `GetScopedCustomerIdsAction`: `null` nessuna restrizione
 * (super-admin), `[]` nessuna riga (nessun principale riconosciuto, o
 * identificativo inutilizzabile: in mancanza di prove non si concede).
 */
final class GetUserIdsVisibleToViewerAction
{
    use QueueableAction;

    /**
     * @return list<string>|null
     */
    public function execute(?UserContract $viewer = null, bool $superAdminSeesAll = true): ?array
    {
        $viewer = self::resolveViewer($viewer);

        if (! $viewer instanceof UserContract) {
            return [];
        }

        // D17 (#165): il chiamante puo' restringere anche il super-admin a
        // se stesso e ai colleghi (minimo privilegio da configurazione);
        // il default storico degli altri chiamanti non cambia.
        if ($superAdminSeesAll && $viewer->hasRole('super-admin')) {
            return null;
        }

        $viewerIdentifier = self::usableIdentifier($viewer->getAuthIdentifier());
        if ($viewerIdentifier === null) {
            return [];
        }

        $userIds = [$viewerIdentifier];

        foreach ($viewer->tenants()->with('users')->get() as $tenant) {
            $tenantUsers = $tenant->getRelationValue('users');
            if (! is_iterable($tenantUsers)) {
                continue;
            }

            foreach ($tenantUsers as $tenantUser) {
                if (! $tenantUser instanceof UserContract) {
                    continue;
                }

                $userId = self::usableIdentifier($tenantUser->getAuthIdentifier());
                if ($userId !== null) {
                    $userIds[] = $userId;
                }
            }
        }

        return array_values(array_unique($userIds));
    }

    /**
     * I gestori di chi guarda, con la stessa convenzione di `execute()`:
     * `null` super-admin senza filtro, `[]` nessun principale riconosciuto,
     * altrimenti le chiavi dei suoi gestori. Serve alle righe che portano
     * la colonna del gestore invece di quella dell'utente (log di notifica,
     * contatti raggiunti dalla rilevazione): la risposta su chi vede chi
     * resta una sola, qui.
     *
     * @return list<string>|null
     */
    public function tenantIds(?UserContract $viewer = null): ?array
    {
        $viewer = self::resolveViewer($viewer);

        if (! $viewer instanceof UserContract) {
            return [];
        }

        if ($viewer->hasRole('super-admin')) {
            return null;
        }

        $tenantIds = [];

        foreach ($viewer->tenants()->get() as $tenant) {
            $tenantId = self::usableIdentifier($tenant->getKey());
            if ($tenantId !== null) {
                $tenantIds[] = $tenantId;
            }
        }

        return array_values(array_unique($tenantIds));
    }

    private static function resolveViewer(?UserContract $viewer): ?UserContract
    {
        if ($viewer instanceof UserContract) {
            return $viewer;
        }

        $current = Auth::user();

        return $current instanceof UserContract ? $current : null;
    }

    /**
     * Un identificativo che puo' stare in una `whereIn`, o null se non puo'.
     *
     * Vuoto, zero, negativo o soli spazi non identificano nessuno, ma in
     * `whereIn([''])` su MySQL la stringa vuota si confronta come 0: un
     * visualizzatore senza id leggeva le righe orfane con id 0
     * (module_quaeris_fila5#165). Gli id stringa non numerici restano validi.
     */
    private static function usableIdentifier(mixed $identifier): ?string
    {
        if (is_int($identifier)) {
            return $identifier > 0 ? (string) $identifier : null;
        }

        if (! is_string($identifier)) {
            return null;
        }

        $identifier = trim($identifier);
        if ($identifier === '' || $identifier === '0' || (is_numeric($identifier) && (int) $identifier <= 0)) {
            return null;
        }

        return $identifier;
    }
}
