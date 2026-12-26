<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/is-user-allowed-action.md
 *
 * @contract docs/contracts/is-user-allowed-action.md
 */
class IsUserAllowedAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    public function execute(SocialiteUserContract $user, ?string $provider = null): bool
    {
        // Senza email non c'e' identita' da ammettere (GitHub con email privata,
        // claim assente): fail-closed con un `false`, non un'eccezione che
        // diventa un 500 sulla pagina di ritorno SSO (#122).
        $email = $user->getEmail();
        // Malformata (niente @, parte locale o dominio vuoti, spazi) =
        // rifiuto sempre: prima un'email senza @ uguale a una voce di
        // allowlist passava, perche' afterLast('@') la restituiva intera.
        $emailDomain = is_string($email) ? SsoProvider::emailDomain($email) : null;
        if ($emailDomain === null) {
            return false;
        }

        $allowList = app(GetDomainAllowListAction::class);
        $domains = $allowList->execute($provider);

        if (\count($domains) < 1) {
            // Allowlist scritta ma senza un dominio valido/attivo
            // (whitelist tutta disattivata, voci illeggibili): e' un
            // filtro, non l'assenza di filtro. Chiude sempre, anche
            // col fail-closed opt-in spento, come isAllowedDomain()
            // sullo stesso provider (#121, quarto giro).
            if ($allowList->hasConfiguredAllowList($provider)) {
                return false;
            }

            // Contratto storico del modulo condiviso: lista vuota = filtro
            // spento. L'host che ha concordato i domini col gestore (REQ-03)
            // accende `socialite.require_domain_allowlist` e la stessa lista
            // vuota diventa fail-closed, anche se la tabella e' irraggiungibile
            // (GetDomainAllowListAction ingoia l'errore e torna []).
            return ! SsoProvider::booleanConfigValue(config('socialite.require_domain_allowlist'), false, true);
        }

        return \in_array('*', $domains, true) || \in_array($emailDomain, $domains, true);
    }
}
