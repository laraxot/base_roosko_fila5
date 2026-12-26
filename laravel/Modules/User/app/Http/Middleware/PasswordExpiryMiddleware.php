<?php

declare(strict_types=1);

namespace Modules\User\Http\Middleware;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\UrlGenerationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Modules\User\Filament\Pages\Auth\PasswordExpired;
use Symfony\Component\HttpFoundation\Response;

/**
 * Una password scaduta, o un OTP ancora da sostituire, obbliga al cambio password.
 *
 * Registrato come `authMiddleware` su tutti i pannelli da `XotBasePanelProvider`, insieme
 * alla pagina `PasswordExpired`: l'utente entra nel pannello e ogni pagina lo porta al
 * cambio password finche' non lo fa. Prima `BaseUser::canAccessPanel()` rifiutava l'accesso
 * e basta, e il middleware non era registrato da nessuna parte: l'utente restava fuori senza
 * una pagina dove arrivare (module_quaeris_fila5#119, REQ-01 della gara Viveracqua).
 */
class PasswordExpiryMiddleware
{
    /**
     * Rotte su cui l'utente deve poter arrivare anche con la password scaduta: il cambio
     * password stesso e le rotte di autenticazione del pannello (logout, sfida MFA).
     *
     * @var list<string>
     */
    private const array EXEMPT_ROUTES = [
        'password.change',
        'password.update',
        'errors.password-expired',
        '*.auth.*',
    ];

    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, \Closure $next): Response
    {
        if (! $this->passwordHasExpired() || $this->isExempt($request)) {
            return $next($request);
        }

        $url = $this->getPasswordExpiryUrl($request);
        if ($url === null) {
            return $next($request);
        }

        return redirect()->to($url);
    }

    /**
     * Dove si cambia la password: la pagina `PasswordExpired` del pannello corrente, se il
     * pannello la registra; altrimenti la rotta storica `errors.password-expired`, se esiste.
     *
     * Nei pannelli con tenancy (Quaeris) l'URL della pagina contiene `{tenant}`: si prende dalla
     * rotta della richiesta. Una richiesta senza tenant (la radice del pannello) non ha un URL
     * possibile e passa: Filament la rimanda alla pagina del tenant, e li' il middleware scatta.
     * Null quando non c'e' nessuna destinazione: meglio lasciar passare che un 500 su ogni pagina.
     */
    public function getPasswordExpiryUrl(?Request $request = null): ?string
    {
        $panel = Filament::getCurrentPanel();
        if ($panel instanceof Panel && $this->panelHasPasswordExpiredPage($panel)) {
            $parameters = [];
            $tenant = $request?->route('tenant');
            if ($panel->hasTenancy()) {
                if (! is_string($tenant) && ! is_int($tenant) && ! $tenant instanceof Model) {
                    return null;
                }
                $parameters['tenant'] = $tenant;
            }

            try {
                return PasswordExpired::getUrl($parameters, panel: $panel->getId());
            } catch (UrlGenerationException) {
                return null;
            }
        }

        if (Route::has('errors.password-expired')) {
            return route('errors.password-expired');
        }

        return null;
    }

    protected function passwordHasExpired(): bool
    {
        $user = Auth::user();
        if ($user === null) {
            return false;
        }

        if ((bool) $user->getAttribute('is_otp')) {
            return true;
        }

        if (blank($user->getAttribute('password'))) {
            return false;
        }

        $expiresAt = $user->getAttribute('password_expires_at');

        return $expiresAt instanceof \DateTimeInterface && now()->greaterThanOrEqualTo($expiresAt);
    }

    private function isExempt(Request $request): bool
    {
        if ($request->routeIs(...self::EXEMPT_ROUTES)) {
            return true;
        }

        $panel = Filament::getCurrentPanel();
        if (! $panel instanceof Panel || ! $this->panelHasPasswordExpiredPage($panel)) {
            return false;
        }

        return $request->routeIs(PasswordExpired::getRouteName($panel));
    }

    private function panelHasPasswordExpiredPage(Panel $panel): bool
    {
        return in_array(PasswordExpired::class, $panel->getPages(), true);
    }
}
