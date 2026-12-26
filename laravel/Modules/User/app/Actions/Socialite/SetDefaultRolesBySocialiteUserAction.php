<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Database\Eloquent\Collection;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\Role;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\Permission\Guard;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_split;

/**
 * @see docs/contracts/set-default-roles-by-socialite-user-action.md
 *
 * @contract docs/contracts/set-default-roles-by-socialite-user-action.md
 */
class SetDefaultRolesBySocialiteUserAction
{
    use QueueableAction;

    public function execute(string $provider, UserContract $userModel, SocialiteUserContract $oauthUser): void
    {
        /** @var Guard $permissionGuard */
        $permissionGuard = app(Guard::class);
        $xotData = XotData::make();

        $defaultUserGuard = $permissionGuard->getDefaultName($xotData->getUserClass());

        // Identita' malformata: nessun ruolo, nemmeno il minimo. Il cancello
        // (IsUserAllowedAction) la rifiuta gia', ma questa Action e' chiamata
        // anche da Register/Create: il ripiego non deve assegnare accesso a
        // un indirizzo che non e' un'email (#121).
        $email = $oauthUser->getEmail();
        if (! is_string($email) || SsoProvider::emailDomain($email) === null) {
            return;
        }

        // Fail-closed coerente col cancello: allowlist richiesta e assente
        // (opt-in), oppure scritta ma senza domini validi/attivi, =
        // nessun ruolo invece del minimo (#121, quarto giro).
        $allowList = app(GetDomainAllowListAction::class);
        if ($allowList->execute($provider) === []
            && (SsoProvider::booleanConfigValue(config('socialite.require_domain_allowlist'), false, true)
                || $allowList->hasConfiguredAllowList($provider))) {
            return;
        }

        // Do nothing if users already have some roles
        if ($userModel->roles()->count() > 0) {
            return;
        }

        // Decisione D18 (module_quaeris_fila5#121, delega Marco): la tabella
        // sso_providers e' l'UNICA fonte per-gestore (REQ-03); la chiave
        // legacy dei domini email in config/services e' rimossa dal flusso
        // ruoli, non riempita: due fonti per la stessa mappa divergono.
        // Chi la popolava migra whitelist/mappa in tabella; senza riga vale
        // il ruolo minimo sotto, mai ruoli da config. `null` = provider in
        // tabella con whitelist esplicita che esclude il dominio: nessun
        // ruolo, nemmeno il minimo.
        $defaultRoleNames = $this->roleNamesFromSsoProviderTable($provider, $oauthUser);
        if ($defaultRoleNames === null) {
            return;
        }

        // Ruolo minimo documentato invece di zero ruoli (senza ruoli `canAccessPanel()` rifiuta).
        // La chiave e' `socialite.default_role` (config/socialite.php), dove stanno gia'
        // `registration` e `domain_allowlist` che questo stesso flusso legge. Le due chiavi
        // precedenti — `user.default_sso_role` e `permission.default_sso_role` — non potevano
        // esistere: il namespace `user.` di Xot e' `user.<file>.<chiave>`, e `permission.php`
        // e' quello di spatie. Il ripiego era la stringa nel terzo argomento, non configurabile.
        $fallback = config('socialite.default_role');
        // Bordi Unicode da copia/incolla in config: ` user ` con NBSP
        // non e' un nome ruolo e l'utente restava con zero ruoli
        // (#121, dodicesimo giro), come gia' per role_mapping.
        $fallback = is_string($fallback) ? SsoProvider::canonicalConfigText($fallback) : $fallback;
        $fallbackRoleNames = is_string($fallback) && $fallback !== '' ? [$fallback] : [];

        if ($defaultRoleNames === []) {
            $defaultRoleNames = $fallbackRoleNames;
        }

        if ($defaultRoleNames === []) {
            return;
        }

        $rolesToSet = $this->existingRoles($defaultRoleNames, $defaultUserGuard);

        if ($rolesToSet->isEmpty() && $defaultRoleNames !== $fallbackRoleNames) {
            // Nomi mappati che non sono ruoli esistenti (es. un wildcard `quaeris::op%` in
            // `role_mapping`): il confronto resta esatto, quindi nessun ruolo simile viene
            // assegnato, ma l'utente ammesso non resta con zero ruoli: vale il ruolo minimo
            // (laraxot/module_quaeris_fila5#84, #121).
            $rolesToSet = $this->existingRoles($fallbackRoleNames, $defaultUserGuard);
        }

        if ($rolesToSet->isEmpty()) {
            // Nomi mappati ma nessun ruolo esistente (es. wildcard o refuso in tabella):
            // resta il ruolo minimo, non zero ruoli. La whitelist esplicita che esclude
            // il dominio e' gia' uscita sopra, quindi qui il ripiego non scavalca niente.
            $fallback = config('socialite.default_role');
            $fallback = is_string($fallback) ? SsoProvider::canonicalConfigText($fallback) : $fallback;
            if (! is_string($fallback) || $fallback === '' || in_array($fallback, $defaultRoleNames, true)) {
                return;
            }
            $rolesToSet = $this->existingRoles([$fallback], $defaultUserGuard);
            if ($rolesToSet->isEmpty()) {
                return;
            }
        }

        $userModel->assignRole($rolesToSet);
    }

    /**
     * I nomi di claim che portano gruppi o ruoli dell'IdP, confrontati
     * sull'ultimo segmento della chiave e in minuscolo, cosi' valgono sia la
     * forma nuda (`groups`, OIDC) sia quella con namespace
     * (`https://host/groups` di Auth0, `http://schemas.microsoft.com/...` di
     * Entra ID e ADFS).
     *
     * `role` al singolare non e' un sinonimo di comodo: e' il claim SAML di
     * Microsoft Entra ID,
     * `http://schemas.microsoft.com/ws/2008/06/identity/claims/role`
     * (SAML token claims reference), ed e' **dove finiscono i gruppi** quando
     * il gestore spunta «Emit groups as role claims» nella configurazione SSO
     * dell'applicazione. Senza questa voce i gruppi di un tenant Entra
     * configurato cosi' non venivano letti affatto: `role_mapping` non veniva
     * mai interrogato sui gruppi e ogni utente del dominio ricadeva sulla
     * mappa per dominio o sul ruolo minimo, cioe' lo stesso esito che #121
     * aveva chiuso per la tabella (#84, #121).
     *
     * @var list<string>
     */
    private const array GROUP_CLAIM_NAMES = ['groups', 'roles', 'role'];

    /**
     * Gruppi dai claim grezzi dell'IdP: le chiavi di `GROUP_CLAIM_NAMES`
     * (OIDC/SAML via Socialite), nude o con namespace. Valore lista oppure
     * stringa separata da virgola/spazio. Claim assente o di tipo inatteso =
     * nessun gruppo, senza eccezioni nel callback.
     *
     * Nota sul tetto dei gruppi di Entra ID: oltre il limite il claim `groups`
     * non viene emesso e al suo posto arriva l'indicatore di overage
     * `http://schemas.microsoft.com/claims/groups.link`, il cui ultimo segmento
     * (`groups.link`) **non** e' fra i nomi sopra, quindi un URL non diventa mai
     * un nome di gruppo. In quel caso i gruppi qui risultano assenti e si
     * ricade sulla mappa per dominio: il tetto va evitato in configurazione
     * (gruppi assegnati all'applicazione), non indovinato qui.

     * Claim gruppi in forma URI che l'ultimo segmento non copre: Entra ID
     * con «Emit groups as role claims» emette i gruppi nel claim SAML
     * `.../identity/claims/role` (singolare), e il claim gruppi WS-Fed e'
     * `http://schemas.xmlsoap.org/claims/Group`. Senza, role_mapping non
     * veniva mai interrogato sui gruppi di quel gestore (#121).
     *
     * @var list<string>
     */
    private const array GROUP_CLAIM_URIS = [
        'http://schemas.microsoft.com/ws/2008/06/identity/claims/role',
        'http://schemas.xmlsoap.org/claims/group',
    ];

    /**
     * Gruppi dai claim grezzi dell'IdP: `groups`/`roles` (OIDC/SAML via
     * Socialite), varianti con namespace Auth0 (`https://host/groups`) e
     * gli URI Entra/WS-Fed sopra. Valore lista oppure stringa separata da
     * virgola/punto e virgola: lo spazio no, un nome di gruppo puo'
     * contenerlo e spezzarlo potrebbe far combaciare un gruppo mappato
     * dentro un nome piu' lungo. Claim assente o di tipo inatteso (array
     * annidati, numeri, booleani) = nessun gruppo, senza eccezioni.
     *
     * @return list<string>
     */
    private function groupClaims(SocialiteUserContract $oauthUser): array
    {
        if (! method_exists($oauthUser, 'getRaw')) {
            return [];
        }
        $raw = $oauthUser->getRaw();
        if (! is_array($raw)) {
            return [];
        }

        $groups = [];
        foreach ($raw as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            // Chiave spaziata o con slash finale: stesso claim, come per
            // `email_verified` (#121/#122, sesto giro). Bordi Unicode e
            // forma fullwidth compresi (undicesimo giro).
            $claim = mb_strtolower(SsoProvider::canonicalConfigText(
                (string) substr(strrchr('/'.trim(SsoProvider::canonicalConfigText($key), '/'), '/') ?: '', 1)
            ));
            // Tre vie, e servono tutte e tre. L'ultimo segmento prende `groups`/`roles` nudi e con
            // qualunque prefisso (Auth0, `https://host/groups`). Il singolare `role` sta li' accanto
            // perche' Entra ID emette `.../identity/claims/role` con «Emit groups as role claims» e
            // ogni IdP usa il proprio prefisso: un elenco di URI copre solo quelli gia' visti. Gli
            // URI espliciti restano per le forme che l'ultimo segmento non prende, come
            // `http://schemas.xmlsoap.org/claims/group`, singolare e senza plurale corrispondente.
            // URI con slash finale (`.../claims/group/`): stesso claim
            // WS-Fed, l'ultimo segmento da solo non lo copre e i gruppi
            // non interrogavano role_mapping (#121, tredicesimo giro).
            $claimUri = rtrim(mb_strtolower(SsoProvider::canonicalConfigText($key)), '/');
            if (! in_array($claim, self::GROUP_CLAIM_NAMES, true)
                && ! in_array($claimUri, self::GROUP_CLAIM_URIS, true)) {
                continue;
            }
            $items = is_array($value) ? $value : (is_string($value) ? preg_split('/[,;]+/', $value) : []);
            foreach ($items ?: [] as $item) {
                if (is_string($item) && SsoProvider::canonicalConfigText($item) !== '') {
                    $groups[] = SsoProvider::canonicalConfigText($item);
                }
            }
        }

        return array_values(array_unique($groups));
    }

    /**
     * L'unica porta dei ruoli assegnati al login. Mai `super-admin`, acceso o spento: la mappa la scrive
     * anche chi amministra gli utenti, e il super-admin lo assegna solo un super-admin (#104).
     *
     * @param  list<string>  $roleNames
     * @return Collection<int, Role>
     */
    private function existingRoles(array $roleNames, string $guard): Collection
    {
        return Role::restrictAssignableBy(Role::query(), null)
            // Role names are identifiers, not LIKE patterns: configuration must not broaden access.
            ->whereIn('name', array_values(array_filter(
                $roleNames,
                static fn (mixed $roleName): bool => is_string($roleName) && $roleName !== ''
            )))
            ->where('guard_name', '=', $guard)
            ->get();
    }

    /**
     * Ruoli dalla tabella, `[]` se nessun provider attivo porta questo nome, `null` se il
     * provider c'e' ma la sua whitelist esplicita esclude il dominio (nessun ripiego).
     *
     * Lookup per solo `name`: `type` e' la categoria (saml/oidc/oauth, vedi il form della
     * Resource), non l'identita' del gestore. Agganciare per categoria legherebbe l'utente
     * al primo provider attivo di quel tipo, con la whitelist e la mappa di un altro gestore.
     *
     * @return list<string>|null
     */
    private function roleNamesFromSsoProviderTable(string $provider, SocialiteUserContract $oauthUser): ?array
    {
        try {
            // Lookup canonico in PHP come il cancello (ottavo giro #84):
            // la stessa riga legacy deve dare whitelist e ruoli insieme.
            $providers = SsoProvider::activeForProvider($provider);
            if ($providers->count() > 1) {
                // Provider ambiguo (undicesimo giro #84): mai i ruoli
                // della prima riga in ordine indefinito, nemmeno il
                // minimo. Stesso fail-closed del cancello.
                return null;
            }
        } catch (\Throwable) {
            return [];
        }

        if ($providers->isEmpty()) {
            return [];
        }

        $email = $oauthUser->getEmail();
        if (! is_string($email) || $email === '') {
            return [];
        }

        // Righe duplicate a meno di forma canonica del nome (legacy con
        // NBSP/fullwidth, unique DB non le vede uguali): il cancello unisce
        // le whitelist, i ruoli devono venire dalla riga che ammette il
        // dominio, non dalla prima in ordine di tabella, altrimenti un
        // utente ammesso restava senza ruoli (#121, undicesimo giro).
        $sso = $providers->first(
            static fn (SsoProvider $row): bool => $row->isAllowedDomain($email)
        );
        if (! $sso instanceof SsoProvider) {
            return null;
        }

        // Gruppi IdP prima del dominio (#84/#121): se il claim porta gruppi
        // e la mappa li copre, vincono loro (confronto esatto in mapRoles()).
        // Gruppi assenti o non mappati ricadono sulla mappa per dominio e
        // poi sul ruolo minimo: mai zero ruoli per un utente ammesso, mai
        // ruoli di un gruppo simile. Le chiavi di role_mapping sono quindi
        // nomi di gruppo OPPURE domini/`*`/`default`: non riusare un dominio
        // come nome di gruppo.
        $groupRoles = $sso->mapRoles($this->groupClaims($oauthUser));
        if ($groupRoles !== []) {
            return $groupRoles;
        }

        // Mapping per dominio, `*`, `default` o elenco: vedi SsoProvider::roleNamesForEmail().
        // Senza ruoli mappati (o con nomi che non sono ruoli) resta il ruolo minimo
        // (`socialite.default_role`) deciso in execute().
        return $sso->roleNamesForEmail($email);
    }
}
