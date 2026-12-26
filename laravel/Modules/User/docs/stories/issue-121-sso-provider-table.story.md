---
document_type: story
title: "Issue #121 — sso_providers letto nel flusso di accesso: precedenza tabella, semantica provider e migrazioni duplicate"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/121
status: in-progress
updated: 2026-12-16
date: 2026-12-11
owner: User
---

# Story — Un solo punto che legge `sso_providers` (REQ-03)

## Contesto

REQ-03: SSO con domini e mappa gruppi→ruoli configurabili per gestore. Stato verificato il
2026-12-11 nel modulo User:

- `GetDomainAllowListAction` unisce `config('socialite.domain_allowlist')` e le
  `domain_whitelist` dei provider attivi in tabella (lookup per `name` **o** `type`).
  `IsUserAllowedAction` ammette tutti quando la lista risultante è vuota.
- `SetDefaultRolesBySocialiteUserAction` prova prima la configurazione legacy
  `services.<provider>.email_domains.*` (chiave assente nel progetto: sempre vuota), poi la
  tabella (`role_mapping` per dominio email, chiavi `*`/`default`, oppure elenco semplice),
  infine il ruolo minimo documentato `user` (`user.default_sso_role`, chiave assente →
  default nel codice). Confronto esatto sui nomi ruolo, mai `LIKE`.
- `SsoProvider::mapRoles()` (gruppi SAML/OIDC → ruoli) esiste ma **non ha chiamanti**:
  i claim `groups`/`roles` dell'IdP non vengono ancora consumati.
- Esistono **due** migrazioni `create_sso_providers_table`
  (`2025_10_15_153835` e `2026_12_03_000001`) e due Resource Filament duplicate per lo
  stesso modello (`SsoProviderResource` in `Resources/` e in
  `Clusters/Socialite/Resources/`).

## Decisione

Proposta da approvare (nessun comportamento modificato in questa ondata):

1. **Tabella prima, config dopo**: invertire le due prove in
   `SetDefaultRolesBySocialiteUserAction`; la chiave `email_domains` resta fallback legacy
   finché non si decide di rimuoverla (richiede SiteReliability: verificare che nessun
   ambiente la popoli davvero).
2. **Lookup per `name` soltanto**: `type` (`oauth|oidc|saml`) è una categoria, non
   un'identità; agganciare un provider per categoria può legare l'utente al provider
   sbagliato. Il provider con cui l'utente è arrivato deve essere risolto per nome.
3. **Claim**: cablare `mapRoles()` leggendo i gruppi dal claim standard del provider
   (`groups` OIDC / `roles` SAML) prima della mappa per dominio; semantica per tipo da
   confermare con un IdP reale (runtime non verificabile in repo).
4. **Model:** se la `domain_whitelist` è presente e il dominio non è ammesso, nessun ruolo
   (nemmeno il minimo): il rifiuto deve avvenire in `IsUserAllowedAction`, e il fallback
   `user` non deve scavallare una whitelist esplicita.

Risoluzione duplicati (passo git, centrale): tenere
`2025_10_15_153835_create_sso_providers_table.php`, rimuovere la
`2026_12_03_000001` solo dopo aver verificato quale delle due è effettivamente migrata
negli ambienti; eliminare una delle due `SsoProviderResource` dopo verifica di quale
albero è registrato nel pannello.

## Implementazione

- Nessuna modifica applicativa in questa ondata (precedenza e claim sono decisioni).
- Test aggiunti:
  `laravel/Modules/User/tests/Feature/Actions/Socialite/Issue121SsoProviderTableTest.php`
  — allowlist = config ∪ whitelist di tabella del provider; dominio fuori whitelist
  respinto; dominio dentro ammesso; ruolo da `role_mapping` per dominio email; ruolo
  minimo `user` quando la mappa non copre il gruppo.
- Il cambio di precedenza esatto da applicare in centrale è riportato in
  «Verifica», passo 2.

## Verifica (integrazione centrale)

1. Eseguire il test nuovo e quello esistente con DB di test usa-e-getta (da `laravel/`):
   `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Feature/Actions/Socialite/`
2. Applicare l'inversione di precedenza (tabella prima della config legacy) in
   `SetDefaultRolesBySocialiteUserAction::execute()` e restringere il lookup al solo
   `name`; rigirare i test al passo 1.
3. Verificare in git quale migrazione `sso_providers` è migrata negli ambienti reali;
   rimuovere l'altra e una delle due `SsoProviderResource` duplicate.
4. Prova runtime con un IdP di prova (OAuth/OIDC): gruppo mappato → ruolo atteso;
   gruppo non mappato → ruolo minimo; dominio fuori whitelist → login rifiutato.
   Senza questa prova l'issue resta parziale.

## Esito swarm 2026-12-16 (worktree swarm-121, base `laraxot/dev`)

Applicati i passi 1, 2 e 4 della Decisione, che erano descritti e mai eseguiti:

- **Tabella prima, legacy dopo** in `SetDefaultRolesBySocialiteUserAction`: la mappa del
  gestore vince su `services.<provider>.email_domains.*`, che resta solo ripiego per gli
  host che la popolano (rimuovere le classi pubbliche resta decisione del proprietario,
  story 180).
- **Lookup per solo `name`** in `SetDefaultRolesBySocialiteUserAction` e
  `GetDomainAllowListAction`: `type` (saml/oidc/oauth) non aggancia piu' il provider di
  un altro gestore. Il form della Resource dice ora che `name` deve essere la chiave del
  provider Socialite.
- **Whitelist esplicita che esclude il dominio = nessun ruolo**, nemmeno il minimo
  `socialite.default_role` e nemmeno dal legacy.
- Test nuovi `ISSUE-121-SSO-TABLE-6/7/8` in `Issue121SsoProviderTableTest`.

Non fatto, con motivo: cancellazione della `SsoProviderResource` in radice (ritirata con
`canAccess()` falso; cancellazione dopo grazia, ADR superficie condivisa); rimozione di
`email_domains` e delle sue classi (decisione proprietario modulo User); migrazioni
duplicate `sso_providers` (serve sapere quale e' migrata negli ambienti); claim
gruppi IdP `mapRoles()` e prova runtime con IdP reale (#84, esterno).

## Esito secondo giro swarm 2026-12-16 (worktree swarm-121b, base `laraxot/dev`)

Gap chiudibili senza IdP reale e senza rompere contratti documentati:

- **Email malformata fail-closed ovunque**: un'email senza `@` uguale a una
  voce di allowlist passava `IsUserAllowedAction` (`afterLast('@')` la
  restituiva intera) e `SsoProvider::isAllowedDomain()` con whitelist vuota
  ammetteva qualsiasi stringa. Ora `SsoProvider::emailDomain()` e' l'unica
  normalizzazione (trim, minuscolo, punto finale, `@` iniziale nelle voci):
  cancello, whitelist di tabella e config decidono uguale; malformata =
  rifiuto e nessun ruolo, nemmeno il minimo.
- **Allowlist vuota fail-closed opt-in**: il contratto storico del modulo
  condiviso (vuota = filtro spento) resta il default; con
  `socialite.require_domain_allowlist` (env
  `SOCIALITE_REQUIRE_DOMAIN_ALLOWLIST` nel progetto) la lista vuota rifiuta
  login e ruoli, anche se la tabella e' irraggiungibile. Da accendere quando
  il gestore ha concordato i domini e la riga `sso_providers` e' valorizzata:
  accenderlo di default chiuderebbe un SSO in uso senza whitelist.
- **Claim gruppi IdP cablati**: `SetDefaultRolesBySocialiteUserAction` legge
  `groups`/`roles` dai claim grezzi (anche namespace Auth0
  `https://host/groups`) e applica `SsoProvider::mapRoles()` con confronto
  esatto prima della mappa per dominio; gruppi assenti/non mappati ricadono
  su dominio e poi ruolo minimo (#84 fail-to-minimum). Chiavi di
  `role_mapping`: nomi di gruppo oppure domini/`*`/`default`, mai un dominio
  riusato come nome di gruppo. Resta la prova con IdP reale (#84).
- **Migrazioni duplicate armonizzate, non cancellate**: nuova migrazione
  additiva `2026_12_16_000001_harmonize_sso_providers_table` allarga a `text`
  `client_secret`/`metadata_url`/`scopes` se creati `string` dalla
  2025_10_15 (il segreto cifrato supera 255) e aggiunge colonne mancanti.
  Nel DB di test entrambe le create risultano `Ran` e le colonne sono `text`
  dopo l'armonizzazione. Cancellare una create resta vietato finche' non si
  sa quale e' migrata in produzione.
- **Form canonico**: `name` con validazione `unique` (e' unico globale,
  nessun `tenant_id`: due gestori sullo stesso provider Socialite condividono
  una riga e whitelist/mappa devono coprirli entrambi) e `client_secret`
  `maxLength(4096)` invece di 255.
- **Whitelist `*` esplicita** = tutti i domini, in cancello e modello;
  nessun wildcard di sottodominio.

Non fatto, con motivo: rimozione `services.<provider>.email_domains` e delle
classi legacy (superficie pubblica del modulo condiviso, decisione
proprietario, story 180; nel progetto la chiave e' assente e il ramo e' solo
ripiego dopo la tabella); cancellazione Resource duplicata in radice
(ritirata `canAccess()` falso, grazia ADR superficie condivisa); `tenant_id`
sul provider (il callback non ha contesto tenant da cui scopare il lookup:
aggiungere la colonna senza semantica sarebbe schema morto, la collisione
resta mitigata da unique globale + validazione form); accensione
`require_domain_allowlist` in produzione e prova IdP reale (esterni, #84).
