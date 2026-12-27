<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Str;
use Modules\User\Models\OauthRefreshToken;
use Modules\User\Models\OauthToken;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Chiude ogni accesso gia' concesso a un utente (SEC-05): token Passport, refresh token e cookie "ricordami".
 *
 * Si chiama quando l'account viene cancellato dal titolare, dopo un reset della password (`PasswordResetListener`)
 * e dopo un cambio password dal profilo. Accetta il contratto `UserContract` (non `BaseUser`): confine tra moduli.
 * Il provider di {@see BuildActiveUserProviderAction} blocca gia' l'utente
 * con `deleted_at` valorizzato; qui si revocano anche i token, cosi' restano inutilizzabili anche se `deleted_at` venisse azzerato
 * (ripristino da back office) e il registro dei token dice il vero. Le sessioni web aperte su altri dispositivi cadono alla richiesta
 * successiva, perche' il provider non trova piu' l'utente.
 *
 * @see docs/contracts/oauth-client-e-token.md
 * @see Modules/User/docs/auth-security.md
 *
 * @contract docs/contracts/oauth-client-e-token.md
 */
final class RevokeUserAccessAction
{
    use QueueableAction;

    /**
     * @see Modules/User/docs/auth-security.md
     *
     * @return int numero di token di accesso revocati
     */
    public function execute(UserContract $user): int
    {
        $tokenIds = OauthToken::query()
            ->where('user_id', $user->getKey())
            ->where('revoked', false)
            ->pluck('id')
            ->all();

        // Refresh token di TUTTI i token dell'utente (anche quelli gia' revocati: un refresh token valido rigenera l'accesso),
        // con una sottoquery sulla stessa connessione invece dell'elenco di id letto prima.
        OauthRefreshToken::query()
            ->whereIn('access_token_id', OauthToken::query()->select('id')->where('user_id', $user->getKey()))
            ->where('revoked', false)
            ->update(['revoked' => true]);

        if ($tokenIds !== []) {
            OauthToken::query()
                ->whereIn('id', $tokenIds)
                ->update(['revoked' => true]);
        }

        // getRememberToken() casts a NULL column to '', never null. Come SessionGuard::cycleRememberToken (logout) si ruota il token
        // invece di azzerarlo: setRememberToken() accetta solo stringhe e il vecchio cookie "ricordami" smette di valere allo stesso modo.
        // Si scrive SOLO la colonna del token, senza save(): questa Action gira anche dentro l'evento `updated` di BaseUser
        // (disattivazione), dove l'originale non e' ancora sincronizzato; un save() annidato ri-salverebbe `is_active` come
        // cambiato, rilancerebbe `updated` e quindi questa Action, all'infinito (memoria esaurita). Evita anche di salvare per
        // sbaglio altre modifiche non ancora salvate sul modello.
        if ($user->getRememberToken() !== '') {
            $column = $user->getRememberTokenName();
            $user->setRememberToken(Str::random(60));
            $user->newQueryWithoutScopes()->whereKey($user->getKey())->update([$column => $user->getRememberToken()]);
            $user->syncOriginalAttribute($column);
        }

        return \count($tokenIds);
    }
}
