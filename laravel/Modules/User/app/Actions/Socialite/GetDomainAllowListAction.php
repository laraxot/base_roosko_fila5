<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Illuminate\Support\Arr;
use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/get-domain-allow-list-action.md
 *
 * @contract docs/contracts/get-domain-allow-list-action.md
 */
class GetDomainAllowListAction
{
    use QueueableAction;

    public function __construct(
        private readonly Arr $arrHelper,
    ) {}

    /**
     * Domini ammessi: config `socialite.domain_allowlist` **più** la whitelist
     * del provider SSO richiesto, quando presente.
     *
     * Prima del 2026-12-02 la colonna DB non veniva mai letta (module_quaeris_fila5#121).
     * Lista vuota da entrambe le fonti = nessun vincolo, salvo
     * `socialite.require_domain_allowlist` (fail-closed opt-in, #121).
     *
     * @return array<int, string>
     */
    public function execute(?string $provider = null): array
    {
        if ($this->hasAmbiguousProvider($provider)) {
            // Undicesimo giro #84: due righe attive con lo stesso nome
            // canonico univano le whitelist e l'utente entrava col
            // dominio di una riga ricevendo i ruoli dell'altra (prima
            // riga in ordine indefinito). Provider ambiguo = elenco
            // vuoto e hasConfiguredAllowList() vero: cancello chiuso
            // finche' la configurazione non torna una sola riga.
            return [];
        }
        $fromConfig = $this->normalizeList(config('socialite.domain_allowlist', []));
        $fromProviders = $this->domainsFromActiveSsoProviders($provider);

        return array_values(array_unique([...$fromConfig, ...$fromProviders]));
    }

    /**
     * C'e' una allowlist configurata, anche se nessuna voce e' valida o
     * attiva? Distingue "filtro spento" (nessuna voce da nessuna parte)
     * da "filtro scritto ma illeggibile/tutto spento": il secondo non
     * deve riaprire il cancello a ogni dominio (#121, quarto giro).
     * Tabella irraggiungibile = non configurata qui; il fail-closed in
     * quel caso resta `socialite.require_domain_allowlist`.
     */
    public function hasConfiguredAllowList(?string $provider = null): bool
    {
        if ($this->hasAmbiguousProvider($provider)) {
            return true;
        }
        $rawConfig = config('socialite.domain_allowlist', []);
        // Solo assente/vuota e' "filtro spento": un valore malformato
        // (true, 123, soli spazi) e' una allowlist scritta e illeggibile
        // e chiude, come la whitelist tutta spenta (#121, quinto giro).
        if ($rawConfig !== null && $rawConfig !== '' && $rawConfig !== []) {
            return true;
        }

        try {
            foreach (SsoProvider::activeForProvider($provider, ['name', 'domain_whitelist']) as $row) {
                if ($row->hasConfiguredWhitelist()) {
                    return true;
                }
            }
        } catch (\Throwable) {
            return false;
        }

        return false;
    }

    /** Piu' di una riga attiva con lo stesso nome canonico per questo provider. */
    private function hasAmbiguousProvider(?string $provider): bool
    {
        if ($provider === null || $provider === '') {
            return false;
        }
        if (SsoProvider::normalizeProviderName($provider) === '') {
            // Provider di soli invisibili: non e' un provider vero e
            // non ricade sul contratto "filtro spento".
            return true;
        }
        try {
            return SsoProvider::activeForProvider($provider, ['name'])->count() > 1;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array<int, string>
     */
    private function domainsFromActiveSsoProviders(?string $provider): array
    {
        try {
            // Solo `name` (module_quaeris_fila5#121): `type` e' la categoria
            // (saml/oidc/oauth), agganciare per categoria unirebbe le whitelist di
            // tutti i gestori attivi di quel tipo e autorizzerebbe domini altrui.
            // Confronto canonico in PHP (ottavo giro #84): il lookup SQL
            // perdeva le righe legacy con NBSP/fullwidth nel nome.
            $providers = SsoProvider::activeForProvider($provider, ['name', 'domain_whitelist']);
        } catch (\Throwable) {
            // Tabella assente in ambienti senza migrazioni User: non bloccare il login.
            return [];
        }

        $domains = [];
        foreach ($providers as $provider) {
            // Lettura unica col modello (SsoProvider::whitelistDomains):
            // forma KeyValue dominio => valore, valore mai letto come
            // dominio, voce con valore falso spenta (#121).
            $domains = [...$domains, ...SsoProvider::whitelistDomains(
                is_array($provider->domain_whitelist) ? $provider->domain_whitelist : null
            )];
        }

        return array_values(array_unique($domains));
    }

    /**
     * @return array<int, string>
     */
    private function normalizeList(mixed $res): array
    {
        if (\is_string($res)) {
            $normalized = SsoProvider::normalizeDomain($res);

            return $normalized === null ? [] : $this->arrHelper->wrap($normalized);
        }

        if (! \is_array($res)) {
            return [];
        }

        // Stessa lettura della tabella (whitelistDomains): elenco di
        // domini oppure associativa dominio => valore, con voce spenta
        // (`false`/`off`/`no`/`disabled`) che non ammette. Prima la forma
        // associativa in config chiudeva tutto e il valore poteva essere
        // letto come dominio (#121, quinto giro).
        return SsoProvider::whitelistDomains($res);
    }
}
