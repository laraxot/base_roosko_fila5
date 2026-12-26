<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Modules\User\Actions\Socialite\GetMissingProviderSettingsAction;
use Modules\User\Actions\Socialite\GetProviderRedirectUriAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

/**
 * Pre-controllo dell'SSO prima della prova end-to-end con un tenant di prova (REQ-03, module_quaeris_fila5#122).
 *
 * Non fa login e non scrive niente: dice se il provider ha le tre impostazioni (client_id, client_secret,
 * redirect), qual e' l'URI di callback da registrare presso l'IdP e se il tema attivo ha la pagina del
 * ritorno (il difetto del 2026-12-02). Il valore delle credenziali non viene mai stampato.
 * Esce con 1 se qualcosa manca: serve a chi opera il server, non al codice.
 *
 * @see docs/sso-callback-evidenza.md
 */
class SsoPreflightCommand extends Command
{
    protected $signature = 'user:sso-preflight {provider=microsoft : uno dei provider ammessi da oauth.redirect}';

    protected $description = 'Pre-controllo SSO in sola lettura: impostazioni del provider, URI di callback, pagina di ritorno';

    public function handle(): int
    {
        $provider = SafeStringCastAction::cast($this->argument('provider'));

        $allowed = $this->allowedProviders();
        if (! in_array($provider, $allowed, true)) {
            $this->error('Provider "'.$provider.'" non ammesso da oauth.redirect. Ammessi: '.($allowed === [] ? 'nessuno (rotta assente)' : implode(', ', $allowed)));

            return self::FAILURE;
        }

        $missing = app(GetMissingProviderSettingsAction::class)->execute($provider);
        $callback = $this->callbackUri($provider);

        $this->line('provider: '.$provider);
        $this->line('impostazioni: '.($missing === [] ? 'complete' : 'mancano '.implode(', ', $missing)));
        $this->line('uri di callback da registrare presso il provider: '.($callback ?? 'NESSUNA PAGINA oauth.callback nel tema attivo'));
        $this->line('riga per la tabella di sso-callback-evidenza.md (esito da compilare dopo il login vero): | '.now()->toDateString().' | '.$provider.' | '.SafeStringCastAction::cast(config('app.url')).' | da compilare | pre-controllo '.($missing === [] && $callback !== null ? 'ok' : 'incompleto').' |');

        return $missing === [] && $callback !== null ? self::SUCCESS : self::FAILURE;
    }

    /**
     * I provider li decide la rotta di partenza: una sola fonte, nessun elenco copiato qui.
     *
     * @return list<string>
     */
    private function allowedProviders(): array
    {
        $route = Route::getRoutes()->getByName('oauth.redirect');
        if ($route === null) {
            return [];
        }

        $constraint = $route->wheres['provider'] ?? '';

        return array_values(array_filter(explode('|', SafeStringCastAction::cast($constraint)), static fn (string $name): bool => $name !== ''));
    }

    private function callbackUri(string $provider): ?string
    {
        try {
            return app(GetProviderRedirectUriAction::class)->execute($provider);
        } catch (RouteNotFoundException) {
            return null;
        }
    }
}
