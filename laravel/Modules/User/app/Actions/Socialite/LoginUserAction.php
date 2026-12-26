<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

// use DutchCodingCompany\FilamentSocialite\FilamentSocialite;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Modules\User\Datas\UserConfigData;
use Modules\User\Events\SocialiteUserConnected;
use Modules\User\Models\SocialiteUser;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Safe\Exceptions\UrlException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\parse_url;
use function Safe\preg_match;

/**
 * @see docs/contracts/login-user-action.md
 *
 * @contract docs/contracts/login-user-action.md
 */
class LoginUserAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    /**
     * @param  bool  $mfaSatisfiedByIdp  Decisione D1 #84: vero solo se
     *                                   `IsMfaSatisfiedByIdpAction` ha verificato esenzione del gestore
     *                                   (settings esplicita) e claim `amr=mfa`. Default falso: il login
     *                                   SSO non marca la sessione e il secondo fattore locale resta dovuto.
     */
    public function execute(SocialiteUser $socialiteUser, bool $mfaSatisfiedByIdp = false): RedirectResponse
    {
        // Relazione gia' caricata (callback OAuth, test) o letta ora dal database.
        $related = $socialiteUser->relationLoaded('user')
            ? $socialiteUser->getRelation('user')
            : $socialiteUser->user()->first();

        if ($related === null) {
            throw new \InvalidArgumentException('Socialite user has no related user.');
        }

        if (! $related instanceof Authenticatable || ! $related instanceof UserContract) {
            throw new \LogicException('User instance must implement Authenticatable and UserContract.');
        }

        // Un account eliminato dal titolare (Gdpr DeleteAccountAction, `deleted_at`) resta chiuso anche con Google:
        // l'informativa dice che l'account e' disattivato subito, come per il login con password (LoginWidget).
        // Letto dagli attributi grezzi: un modello appena creato non ha la colonna caricata e
        // Model::preventAccessingMissingAttributes() farebbe fallire getAttribute().
        $attributes = $related instanceof Model ? $related->getAttributes() : [];
        if (($attributes['deleted_at'] ?? null) !== null || in_array($attributes['is_active'] ?? true, [false, 0, '0'], true)) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        // Un utente che entra via SSO sta con un solo gestore (REQ-03, laraxot/module_quaeris_fila5#84): con la chiave
        // accesa chi ne ha zero o piu' di uno non entra. Spenta di default; il super-admin e' fuori (lo staff del fornitore).
        if ($this->violatesSingleTenant($related)) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        // Il divieto SSO vale anche per l'utente gia' collegato (#122):
        // ProcessCallbackAction lo controllava solo alla registrazione,
        // quindi un account collegato prima del divieto entrava comunque.
        // Qui e' il punto unico di login SSO.
        if (! $related->canAccessSocialite()) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }
        event(new SocialiteUserConnected($socialiteUser));

        Filament::auth()->login($related);
        // Session fixation (#122): l'id di sessione di prima del giro OAuth
        // (piantabile da un link) non deve diventare l'id autenticato.
        session()->regenerate();
        if ($mfaSatisfiedByIdp) {
            session()->put(
                EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY,
                Filament::getUserScopedAuthIdentifier($related),
            );
        }

        return redirect()->to($this->safeIntendedUrl());
    }

    /**
     * Open redirect (#122): `url.intended` arriva da link `?redirect=`,
     * Referer o middleware e non e' fidato al consumo. Vale solo un percorso
     * interno o un URL assoluto http(s) sullo stesso host della richiesta,
     * senza userinfo, backslash o caratteri di controllo; tutto il resto
     * torna alla home invece di seguire un host estraneo dopo il login SSO.
     */
    private function safeIntendedUrl(): string
    {
        $intended = session()->pull('url.intended');
        if (! is_string($intended) || $intended === ''
            || str_contains($intended, '\\')
            || preg_match('/[\x00-\x20\x7F]/', $intended) === 1) {
            return '/';
        }
        if (preg_match('#^/(?!/)#', $intended) === 1) {
            return $intended;
        }
        try {
            $parts = parse_url($intended);
        } catch (UrlException) {
            return '/';
        }
        if (! is_array($parts)
            || ! in_array($parts['scheme'] ?? null, ['http', 'https'], true)
            || ($parts['host'] ?? null) !== request()->getHost()
            || (isset($parts['port']) && $parts['port'] !== request()->getPort())
            || isset($parts['user']) || isset($parts['pass'])) {
            return '/';
        }

        return $intended;
    }

    private function violatesSingleTenant(UserContract $user): bool
    {
        if (! UserConfigData::make()->sso_require_single_tenant) {
            return false;
        }

        return app(IsOutsideSingleTenantAction::class)->execute($user);
    }
}
