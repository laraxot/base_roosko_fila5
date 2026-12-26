<?php

declare(strict_types=1);

namespace Modules\User\Support;

use Illuminate\Support\Facades\Auth;
use Modules\User\Models\Scopes\TenantScope;
use Modules\User\Models\Traits\InteractsWithTenant;
use Modules\Xot\Contracts\UserContract;

/**
 * Risolve la chiave del tenant dell'utente autenticato.
 *
 * Usata da {@see TenantScope} e
 * {@see InteractsWithTenant} come fallback quando
 * non c'e' un tenant Filament corrente: i pannelli operativi senza tenancy
 * vedono comunque solo il proprio tenant.
 *
 * Il risultato e' memoizzato in Context (per richiesta, sicuro sotto Octane)
 * per non ripetere la query su `tenant_user` a ogni apply() dello scope.
 *
 * @deprecated Il duplicato canonico e' {@see \Modules\User\Infrastructure\Tenant\AuthenticatedTenantKey}.
 */
final class AuthenticatedTenantKey
{
    /**
     * Chiave (id) del tenant dell'utente autenticato.
     *
     * @return int|string|null `null` se non c'e' utente autenticato, se
     *                         l'utente non ha tenant o se la chiave non e'
     *                         uno scalare (uuid/stringa o intero).
     */
    public static function resolve(): int|string|null
    {
        $user = Auth::user();

        if (! $user instanceof UserContract) {
            return null;
        }

        $tenant = $user->tenants()->first();
        $key = $tenant?->getKey();

        return is_int($key) || is_string($key) ? $key : null;
    }
}
