<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages\Auth;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Module\GetModuleLabelAction;
use Modules\Xot\Filament\Traits\GetViewByClass;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

/**
 * Login dei pannelli Filament.
 *
 * Filament limita i tentativi a 5 al minuto **per indirizzo IP**, contando anche gli accessi riusciti.
 * In un locale tutto il personale esce dallo stesso IP (wifi del ristorante): al cambio turno il
 * sesto cameriere che entra nello stesso minuto si vedeva "Troppi tentativi di accesso".
 * La chiave qui unisce IP ed email, come fa Laravel Fortify: ogni account ha i suoi 5 tentativi al
 * minuto da quell'IP, e chi prova password a caso su un account resta bloccato lo stesso.
 */
abstract class XotBaseLogin extends Login
{
    use GetViewByClass;

    /**
     * Accesso completato qui = codice MFA gia' chiesto da Filament a chi l'ha attivo: la sessione viene segnata
     * e i pannelli la lasciano passare (festionali/base_restaurant_fila5#106, ADR Xot 0049). Con MFA obbligatoria
     * e nessun fattore attivo il segno non viene messo: lo mette il set-up dopo il codice di enrollment
     * (laraxot/module_quaeris_fila5#84/#191).
     */
    public function authenticate(): ?LoginResponse
    {
        $response = parent::authenticate();

        $user = Filament::auth()->user();
        if ($response instanceof LoginResponse && $user instanceof Authenticatable) {
            EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerifiedAfterLogin($user);
        }

        return $response;
    }

    /**
     * Sotto «Accedi», il nome dell'area in cui si sta entrando, quando il modulo del pannello lo traduce:
     * `<modulo>::module.panels.<tipo>` (es. «Area clienti» per `roosko::customer`), altrimenti `<modulo>::module.name`.
     * Senza traduzioni resta il sottotitolo di Filament (nessuno, o il link di registrazione); idem durante il codice MFA.
     */
    public function getSubheading(): string|Htmlable|null
    {
        $default = parent::getSubheading();
        if ($default !== null || filled($this->userUndertakingMultiFactorAuthentication)) {
            return $default;
        }

        $panelId = Filament::getCurrentPanel()?->getId() ?? '';
        if (! Str::contains($panelId, '::')) {
            return null;
        }

        $module = Str::before($panelId, '::');
        $labels = app(GetModuleLabelAction::class);

        return $labels->translation($module, 'panels.'.Str::after($panelId, '::'))
            ?? $labels->translation($module, GetModuleLabelAction::NAME);
    }

    /**
     * @param  string|null  $method
     * @param  string|null  $component
     */
    protected function getRateLimitKey($method, $component = null): string
    {
        $method ??= 'authenticate';
        $component ??= static::class;
        $email = is_array($this->data) ? ($this->data['email'] ?? '') : '';
        $email = is_string($email) ? Str::lower(trim($email)) : '';

        return 'livewire-rate-limiter:'.sha1($component.'|'.$method.'|'.request()->ip().'|'.$email);
    }
}
