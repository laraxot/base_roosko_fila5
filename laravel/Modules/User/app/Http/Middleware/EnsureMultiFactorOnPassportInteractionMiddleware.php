<?php

declare(strict_types=1);

namespace Modules\User\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Symfony\Component\HttpFoundation\Response;

/**
 * Challenge MFA sulle rotte di interazione Passport (laraxot/module_quaeris_fila5#84).
 *
 * `oauth/authorize`, il device flow e il token transiente
 * (`oauth/token/refresh`) stanno nel gruppo `web` con `auth`, fuori dai
 * pannelli Filament: senza questo controllo una sessione aperta con la
 * sola password o solo SSO approvava un client OAuth (o si faceva
 * emettere il token transiente) senza secondo fattore, e il token
 * risultante apriva le rotte `auth:api`.
 *
 * Registrato in append al gruppo `web` (dopo sessione e CSRF, dove il
 * segno MFA e' leggibile) ma agisce solo sulle rotte Passport di
 * interazione utente, delegando a
 * {@see EnsureMultiFactorChallengePassedMiddleware}: ospite passa (lo
 * rimanda al login Passport stesso), verificato passa, con fattore
 * attivo e segno assente la sessione viene chiusa e rimandata al login
 * del pannello che chiede il codice, con MFA required e nessun fattore
 * rimanda al set-up. L'endpoint token macchina-a-macchina
 * (`oauth/token`, client_credentials/password) non e' nel gruppo `web`
 * e non passa di qui: il password grant e' chiuso per utente in
 * `BaseUser::validateForPassportPasswordGrant()`.
 */
class EnsureMultiFactorOnPassportInteractionMiddleware
{
    /** @var list<string> prefissi di nome rotta Passport con interazione utente */
    private const array INTERACTION_ROUTE_PREFIXES = [
        'passport.authorizations.',
        'passport.device',
        'passport.token.refresh',
        // Rotte JSON di gestione token/client, se un domani vengono accese
        // (Passport::$registersJsonApiRoutes): stessa superficie.
        'passport.tokens.',
        'passport.clients.',
        'passport.scopes.',
        'passport.personal.tokens.',
    ];

    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $name = $request->route()?->getName() ?? '';
        foreach (self::INTERACTION_ROUTE_PREFIXES as $prefix) {
            if (str_starts_with($name, $prefix)) {
                return app(EnsureMultiFactorChallengePassedMiddleware::class)->handle($request, $next);
            }
        }

        return $next($request);
    }
}
