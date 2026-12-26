<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Panel;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Xot\Actions\Auth\IsPrivilegedAccountAction;
use Modules\Xot\Contracts\UserContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chi ha attivato il secondo fattore entra nei pannelli solo dopo aver inserito il codice.
 *
 * Filament chiede il codice solo nella sua pagina di login: una sessione aperta da un altro ingresso
 * (login del sito, widget, SSO, «ricordami») arrivava nei pannelli senza codice (festionali/base_restaurant_fila5#106).
 * Il login dei pannelli (`XotBaseLogin`) segna la sessione con {@see self::markSessionAsVerifiedAfterLogin()}
 * solo se la challenge e' stata davvero superata (o se il dominio non richiede MFA); qui una sessione
 * non segnata di un utente con MFA attiva viene chiusa e rimandata al login del pannello, che chiede il codice.
 * Ogni nuovo login (evento `Login`, anche SSO) cancella il segno precedente: un ingresso nuovo non
 * eredita la verifica di una sessione precedente sullo stesso browser.
 *
 * MFA obbligatoria (art. 6/8.1 Norme Tecniche, laraxot/module_quaeris_fila5#84/#191): chi non ha ancora
 * un fattore NON viene segnato come verificato. Sulle rotte del pannello lo intercetta il middleware
 * `EnsureMultiFactorAuthenticationIsEnabled` di Filament, che lo manda alla pagina di set-up (dove il
 * codice di enrollment viene verificato prima di salvare il segreto, e il «continua» segna la sessione).
 * Fuori dal pannello quel middleware non esiste: una rotta applicativa protetta da questo middleware
 * (export e PDF di Quaeris) rimanda al set-up invece di servire dati a una sessione senza secondo fattore.
 * Con MFA facoltativa o disattivata il comportamento resta quello storico: chi non l'ha attiva passa segnato.
 *
 * Account privilegiati in `optional` (onda ZL #331, verificato sul
 * vendor Filament 5): la rotta di set-up esiste solo se il pannello e'
 * `required` (`routes/web.php` di Filament la registra solo allora),
 * quindi rimandare li' un privilegiato in optional chiuderebbe fuori
 * gli admin su una rotta inesistente. L'enrollment in optional vive
 * nella sezione MFA della pagina profilo: il privilegiato senza
 * fattore viene rimandato li' (profilo, logout e aggiornamenti
 * Livewire restano raggiungibili), la sessione non viene mai segnata
 * e le altre rotte, pannello ed export compresi, non servono dati
 * finche' il fattore non esiste. In `disabled` non c'e' provider ne'
 * dove arruolarsi: resta la decisione dichiarata del dominio.
 *
 * @see Modules/Xot/docs/adr/0080-mfa-challenge-on-every-panel-entry.md
 */
class EnsureMultiFactorChallengePassedMiddleware
{
    public const string SESSION_KEY = 'xot.multi_factor_verified_user';

    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Filament::auth()->user();

        if (! $user instanceof Authenticatable) {
            return $next($request);
        }

        $enrolled = $this->hasMultiFactorEnabled($user);
        $panel = Filament::getCurrentOrDefaultPanel();
        $required = self::isMultiFactorRequired($panel);
        $privilegedDue = ! $required && ! $enrolled && self::isPrivilegedWithoutFactor($user, $panel);

        // Privilegiato senza fattore in optional (#331): enrollment
        // dalla pagina profilo, mai segno di sessione, niente dati
        // dalle altre rotte finche' il fattore non esiste.
        if ($privilegedDue) {
            if ($this->isEnrollmentRoute($request)) {
                return $next($request);
            }
            $profileUrl = $panel?->getProfileUrl();
            if ($profileUrl !== null) {
                return new RedirectResponse($profileUrl);
            }

            throw new AuthenticationException(redirectTo: $this->loginUrl());
        }

        // Enrollment dovuto e rotta fuori dal pannello: nessun middleware di Filament rimanda al
        // set-up, quindi lo fa questo. La sessione resta aperta (serve per registrarsi), ma i
        // dati non escono finche' il fattore non esiste.
        if ($required && ! $enrolled && ! $this->isPanelOrLivewireRoute($request)) {
            $setUpUrl = $panel?->getSetUpRequiredMultiFactorAuthenticationUrl();
            if ($setUpUrl !== null) {
                return new RedirectResponse($setUpUrl);
            }

            throw new AuthenticationException(redirectTo: $this->loginUrl());
        }

        if ($this->isVerified($request, $user)) {
            return $next($request);
        }

        if (! $enrolled) {
            // Segnato solo se il dominio non richiede MFA: con `required` il segno arriva dal
            // «continua» della pagina di set-up, dopo il codice di enrollment.
            if (! $required) {
                self::markSessionAsVerified($user);
            }

            return $next($request);
        }

        Filament::auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Notification::make()
            ->title(__('xot::auth.multi_factor.challenge_required'))
            ->warning()
            ->send();

        throw new AuthenticationException(redirectTo: $this->loginUrl());
    }

    public static function markSessionAsVerified(Authenticatable $user): void
    {
        session()->put(self::SESSION_KEY, Filament::getUserScopedAuthIdentifier($user));
    }

    /**
     * Segno dopo il login del pannello: solo se la challenge e' stata superata, cioe' l'utente
     * ha un fattore attivo (Filament restituisce il `LoginResponse` solo dopo il codice) oppure
     * il dominio non richiede MFA. Con MFA obbligatoria e nessun fattore, il segno lo mette il
     * «continua» del set-up dopo il codice di enrollment: prima di allora la sessione non e'
     * verificata e le rotte fuori dal pannello restano chiuse.
     */
    public static function markSessionAsVerifiedAfterLogin(Authenticatable $user): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();
        $required = self::isMultiFactorRequired($panel);
        if (! (new self)->hasMultiFactorEnabled($user)
            && ($required || self::isPrivilegedWithoutFactor($user, $panel))) {
            return;
        }

        self::markSessionAsVerified($user);
    }

    /** Un login nuovo non eredita la verifica MFA di una sessione precedente. */
    public static function forgetSessionVerification(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Privilegiato (#331) in un pannello con provider MFA attivo ma
     * non `required`: l'enrollment e' dovuto anche in optional. In
     * `disabled` il pannello non ha provider e non c'e' dove
     * arruolarsi. L'utente non UserContract non e' privilegiato qui.
     */
    private static function isPrivilegedWithoutFactor(Authenticatable $user, ?Panel $panel): bool
    {
        return $user instanceof UserContract
            && $panel !== null
            && $panel->hasMultiFactorAuthentication()
            && app(IsPrivilegedAccountAction::class)->execute($user);
    }

    /** Rotte che servono a completare l'enrollment o a uscire: profilo (sezione MFA), set-up, logout, Livewire. */
    private function isEnrollmentRoute(Request $request): bool
    {
        $name = $request->route()?->getName() ?? '';

        return str_contains($name, 'livewire')
            || str_ends_with($name, 'auth.profile')
            || str_ends_with($name, 'auth.multi-factor-authentication.set-up-required')
            || str_ends_with($name, 'auth.logout');
    }

    /** Senza pannello non c'e' dove fare enrollment ne' challenge: si tratta come obbligatoria. */
    private static function isMultiFactorRequired(?Panel $panel): bool
    {
        return $panel?->isMultiFactorAuthenticationRequired() ?? true;
    }

    private function isVerified(Request $request, Authenticatable $user): bool
    {
        $verified = $request->session()->get(self::SESSION_KEY);

        return \is_string($verified) && hash_equals($verified, Filament::getUserScopedAuthIdentifier($user));
    }

    private function hasMultiFactorEnabled(Authenticatable $user): bool
    {
        foreach (Filament::getMultiFactorAuthenticationProviders() as $provider) {
            if ($provider->isEnabled($user)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Rotte dove l'enrollment dovuto lo gestisce gia' Filament (pagine e risorse del pannello,
     * pagina di set-up) o che servono a completarlo (aggiornamenti Livewire del set-up).
     */
    private function isPanelOrLivewireRoute(Request $request): bool
    {
        $name = $request->route()?->getName() ?? '';

        return str_starts_with($name, 'filament.') || str_contains($name, 'livewire');
    }

    /** Il pannello principale senza login proprio (c'e' il Cms) rimanda al login del pannello predefinito. */
    private function loginUrl(): ?string
    {
        return Filament::getLoginUrl() ?? Filament::getDefaultPanel()->getLoginUrl();
    }
}
