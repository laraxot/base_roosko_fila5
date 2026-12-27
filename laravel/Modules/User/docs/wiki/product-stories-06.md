# product-stories-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/issue-121-sso-provider-table.story.md`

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


---

## Fonte: `docs/stories/issue-122-sso-callback-tema-attivo.story.md`

---
document_type: story
updated: 2026-12-16
title: "Issue #122 — Ritorno da SSO: pagina Folio nel tema attivo"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "in-progress"
date: 2026-12-11
---

# Story — Ritorno da SSO nel tema attivo (REQ-03)

## Contesto

REQ-03 chiede la capacità SSO concordata col gestore, dimostrabile almeno su un tenant di
prova. Misurato il 2026-12-02: partenza presente (`oauth.redirect`), ritorno assente —
nessuna pagina callback nel tema attivo (`Zero`), `ProcessCallbackAction` senza porta
d'ingresso, controller sostituito rientrato nel repo, provider `auth0` offerto in config
ma non ammesso dalla rotta.

## Decisione

- Il ritorno è una **pagina Folio+Volt** del tema attivo
  (`pages/auth/login/[provider]/callback.blade.php`), non una rotta a controller: la
  policy e la logica restano nel modulo User (`ProcessCallbackAction`), il tema fornisce
  solo l'ingresso HTTP (DCP-360; nessun `ProcessCallbackController`).
- Provider ammessi: `google|microsoft|github|auth0`, allineati in rotta, config
  socialite e whitelist della pagina (auth0 lasciato in offerta perché il driver
  `socialiteproviders/auth0` è nel `composer.json` del modulo).
- **SAML: nessuna integrazione** (nessun pacchetto nel lock). Resta adeguabilità su
  richiesta del gestore, dichiarato così in offerta — non raccontato come presente.

## Implementazione

Verifica puntuale 2026-12-11:

- La pagina esiste: `laravel/Themes/Zero/resources/views/pages/auth/login/[provider]/callback.blade.php`
  (componente Volt anonimo, `name('oauth.callback')`, whitelist provider con auth0,
  `mount()` → `ProcessCallbackAction()->execute($lang, $provider)` → redirect).
  `php -l` OK.
- `Modules/User/app/Http/Controllers/Socialite/` contiene solo
  `RedirectToProviderController.php`: nessun controller di callback.
- Rotta partenza: `Modules/User/routes/socialite.php` vincola `{provider}` a
  `google|microsoft|github|auth0`; config `Modules/User/config/socialite.php:31` elenca
  `auth0`. Provider allineati su tre punti.
- Prove esistenti (da confermare in centrale, non eseguite qui):
  `OauthCallbackFolioPageTest` (pagina Folio non controller; `route('oauth.callback')`
  risolve in it/en/de/es; redirect 302 reale; lingua consumata dall'Action),
  `OauthLocalizedLoginFlowTest`, `OauthProviderNotConfiguredTest`.
- Runbook di prova end-to-end (tenant Microsoft Entra ID) e decisione SAML:
  `Modules/User/docs/sso-callback-evidenza.md` (deliverable di questo batch).

## Verifica

- `php -l` sulla pagina callback (OK, eseguito).
- Integrazione centrale: lanciare i test Socialite del modulo User e registrare la prova
  end-to-end con un tenant Entra ID di prova secondo il runbook nel deliverable.
  Fino a quella prova l'issue non è chiudibile: REQ-03 resta «parziale, adeguabilità»,
  con base solida (partenza + ritorno + logica) ma senza dimostrazione su IdP reale.

## Aggiornamento 2026-12-16 — ritorno fail-safe, senza esporre dati

Rimisurato su `dev` (`fc1e1aee6a`): la pagina Folio nel tema attivo `Zero` c'e',
ma la baseline era rossa (1 failed, 3 passed in `OauthCallbackFolioPageTest`):
`ProcessCallbackController` era rientrato nel repo, duplicando la logica del
callback in una versione piu' debole — in particolare chiamava
`IsUserAllowedAction` **senza provider**, cioe' con l'unione delle whitelist di
tutti i provider, aggirando il vincolo per-provider di #121. Inoltre il ritorno
non era fail-safe: `RetrieveOauthUserAction` assorbiva solo
`InvalidStateException`, quindi consenso negato con stato valido, `code`
scaduto o token endpoint che rifiuta diventavano un 500; un'email assente
faceva scattare un `Assert` (altro 500); in fondo a `RetrieveOauthUserAction`
c'era un dump di esempio con email, `sub` e frammenti di token reali.

Fatto in questo giro:

- Controller legacy rimosso: una sola porta, la pagina Folio del tema attivo,
  una sola logica (`ProcessCallbackAction`, con provider: #121 rispettato).
- `RetrieveOauthUserAction`: ogni fallimento dello scambio OAuth torna `null`
  (login generico `auth.login-failed`); nei log solo provider e classe
  dell'eccezione, mai messaggio/`error_description`/`code`/token. Dump con
  dati reali rimosso dal file.
- `ProcessCallbackAction`: email assente, o `email_verified` esplicitamente
  `false` dal provider, = stesso esito generico (niente enumerazione, niente
  aggancio all'account locale per email non verificata). Claim assente non
  blocca: con Entra ID la fiducia e' nel tenant concordato (#84).
- `IsUserAllowedAction`: email assente = `false` (fail-closed), confronto
  domini stretto.
- Pagina callback del tema `Zero`: un guasto inatteso a valle torna al login
  generico invece di un 500 con dettagli; `ProviderNotConfigured` mantiene la
  sua resa (guida in debug, gentile in produzione). Nessuna sessione
  autenticata a meta'; il login SSO riuscito continua a non marcare la
  sessione MFA-verificata (#84).
- Test nuovi `OauthCallbackFailSafeTest` (6): dettaglio IdP mai riflesso,
  scambio token fallito senza leak in pagina/sessione/log, guasto a valle
  senza 500, email assente, email dichiarata non verificata, `null` + log
  pulito su fallimento provider.

Verifiche eseguite davvero su PC zorin (vendor `cp -al`, `.env` gitignored):
`php -l` pulito sui 5 file PHP/blade toccati; Pest mirato **34 passed (89
assertions)** — fail-safe nuovi, pagina callback, MFA #84
(`SsoLoginDoesNotMarkMfaVerifiedTest`), tabella provider #121 e domini/ruoli;
cartella Socialite allargata 114 passed, 5 failed **preesistenti** (stessi 5
su baseline pulita via stash: `OauthLocalizedLoginFlowTest`, pulsante Google
in pagina login e callback de/es non montate), 8 skipped, 3 risky, 1 todo;
PHPStan `[OK] No errors` sui 4 file PHP; Pint PASS sui 5 file.
Resta esterno: prova end-to-end con tenant Microsoft Entra ID reale
(credenziali/tenant fuori repo) e decisione SAML (adeguabilita' su richiesta
scritta del gestore, come da #84). Completamento stimato: **85%** (codice del
ritorno completo e provato con IdP simulato; manca la prova su IdP reale).

## Aggiornamento 2026-12-16 sera — QA avversaria e verifica proposta 100%

Verifica della proposta di chiusura al 100% (giro 5): pagina Folio nel tema
`Zero`, nessun controller, provider allineati e fail-safe confermati sul
codice. Il criterio che mancava — eseguire `OauthCallbackFolioPageTest`
(risoluzione `route('oauth.callback')` nelle lingue del tenant e 302 senza
`code`) — e' stato eseguito davvero: verde. La decisione SAML su richiesta
scritta e' nell'ADR 0020 del modulo User. La prova end-to-end con tenant
Entra reale resta fuori dal codice: la proposta la diceva tracciata su #106,
ma nel repo modulo #106 non esiste; il tracciamento reale e' #84 (aperto,
"provarlo con un tenant di prova"). Quindi: criteri di pagina/codice di
questa issue al 100%, issue nel complesso **90%** finche' la prova su IdP
reale non e' evidenza; chiudibile solo se il coordinatore accetta che quel
residuo viva su #84.

QA avversaria (open redirect / session fixation), rosso poi verde:

- `LoginUserAction` seguiva `url.intended` di sessione senza validarlo al
  consumo: un valore avvelenato (`https://evil.example`, `//evil.example`,
  `/\evil.example`, userinfo, tab) diventava open redirect dopo il login
  SSO. Ora vale solo percorso interno o stesso host http(s) senza userinfo,
  backslash o controlli; il resto torna a `/`.
- Id di sessione rigenerato esplicitamente al login SSO (fixation): test
  che lo blocca, anche se il guard gia' migrava la sessione.
- Test nuovi `OauthCallbackAdversarialTest` (7): 5 intended avvelenati
  rifiutati, intended interno ancora seguito, id sessione cambiato.
  Rosso iniziale del giro (con #193): 10 failed, 2 passed. Verde mirato
  complessivo 33 passed; PHPStan e Pint puliti sui file toccati. Cartella
  Socialite + AuthFlowRedirects: 79 passed, 7 failed identici in baseline
  pulita via stash (de/es e alert login preesistenti, 4 AuthFlow da DB di
  test locale incompleto), 8 skipped.


---

## Fonte: `docs/stories/issue-165-registro-accessi-qa-avversaria-terzo-giro.story.md`

# Issue #165 — registro accessi, QA avversaria terzo giro

REQ-27 (laraxot/module_quaeris_fila5#165). Stato di partenza 90%: retention
invalida non diventa un giorno, prune schedulato, letture per gestore.
Residui esterni invariati: retention da concordare con Viveracqua (oggi 365
giorni dichiarati), dichiarazione in offerta sulla visibilita' del
super-admin, prova del prune in produzione, censimento super-admin.

## Buchi trovati sul codice (test negativi prima del fix, rosso → verde)

- **Retention stringa/float/bool**: `AuthenticationLog::prunable()` leggeva
  con `config()->integer()`, che lancia su tipi non interi: da una cache
  config vecchia o da un override il prune schedulato crashava invece di
  non cancellare, e `config/retention.php` con lo stesso pattern impediva
  il boot. Ora valore grezzo validato: solo intero in [1, 36500] cancella,
  altrimenti `prunable()` seleziona zero righe e la config ricade sui 365.
  Il tetto tecnico (100 anni) vale anche per `LOG_RETENTION_DAYS`: un intero
  enorme produceva una soglia con anno negativo che il database non
  confronta, cioe' retention infinita in silenzio.
- **Data misurata**: il prune guardava `created_at`. Una riga con accesso
  vecchio ma scritta/importata oggi, o con `created_at` nullo, restava per
  sempre oltre la retention dichiarata. Ora `COALESCE(login_at, created_at)`:
  il logout senza `login_at` usa `created_at`; senza nessuna data la riga
  resta (eta' ignota, la cancellazione non si annulla).
- **Identificativo inutilizzabile**: un visualizzatore con id vuoto/zero
  finiva in `whereIn([''])` e su MySQL la stringa vuota si confronta come 0,
  leggendo le righe orfane `authenticatable_id = 0`. Stessa forma in
  `AuthenticationLogQueryAction`: chiave nulla diventava `whereNull(...)`.
  Ora id vuoto/zero/negativo/soli spazi = nessuna riga, in entrambe.
- **PII nei log applicativi**: `LogoutListener` loggava
  `$e->getMessage()` e il trace; il messaggio di una QueryException contiene
  i bindings interpolati (IP, user agent), copiandoli fuori dal registro
  ristretto per gestore e fuori dalla sua retention, vanificando il
  mascheramento #49 a valle. Ora nei log va solo la classe dell'eccezione,
  con guardia statica sui listener del registro.

IP e user agent restano colonne del registro (e' la tracciabilita' REQ-27),
leggibili solo nello scope per gestore e cancellati dalla retention: non
vengono scritti in chiaro in nessun log applicativo.

## Verifiche

Pest mirati eseguiti nel worktree: feature #165 (statistiche/prune/audit +
visibilita' per gestore), guardia lettori, knob retention, contratto scope.
php -l sui file toccati.

## Percentuale proposta

90% → 92%: lato codice i criteri sono soddisfatti e i buchi avversari sopra
sono chiusi con test; il resto non e' codice (retention concordata,
dichiarazione offerta, prova produzione). Non chiudibile da qui.


---

## Fonte: `docs/stories/issue-84-sso-role-mapping-domain.story.md`

---
document_type: story
updated: 2026-12-15
title: "Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
status: decision-needed
date: 2026-12-11
owner_module: User
classification: decision-needed
---

## Contesto

REQ-03: SSO «ove tecnicamente previsto» dai sistemi del gestore — clausola condizionata,
serve la capacita'. Lo stato in issue diceva `role_mapping`/`domain_whitelist` mai letti;
oggi (verificato 2026-12-11) **sono consumati** in `SetDefaultRolesBySocialiteUserAction`
(#121), con confronto esatto e ruolo minimo di ripiego.

## Decisione

Nessun nuovo pacchetto SAML e nessuna lettura di claim IdP inventata: nome claim gruppi,
issuer/audience e composizione con MFA sono decisioni col gestore (discussione #106).
Si fissa con test il contratto puro del modello e si documenta il perimetro aperto.

## Implementazione

- `Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php` (nuovo): whitelist lista/
  KeyValue/vuota, email senza `@`, mapRoles esatta — puri, senza DB.
- `Modules/User/docs/sso/decision-84-sso.md` (nuovo): stato verificato, cinque punti
  aperti (claim gruppi, protocollo per gestore, iss/aud, binding singolo gestore, MFA),
  condizione di completamento per-gestore.

## Verifica (integrazione centrale)

1. `php -l` sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php`
3. Suite Socialite esistente senza regressioni.
4. Runtime IdP: solo con tenant di prova di un gestore (esterno).

## Aggiornamento 2026-12-15 (riapertura post audit chiusure 2026-12-14)

Il commento di riapertura diceva: il codice dei rami `claude/quaeris-*` non era su `dev`.
Verificato: il commit `721587b3f9` (`claude/quaeris-issues-random`, «whitelist SSO per
provider e vincolo di un solo gestore a richiesta, SAML bloccato») esiste nel repo locale
ma non e' mergiato. Portato su `dev` il minimo di quel design, adattato allo stato HEAD:

- **Whitelist per provider**: gia' presente su `dev` in forma equivalente (#121:
  `GetDomainAllowListAction::execute($provider)` filtra per `name`/`type` e
  `ProcessCallbackAction` passa il provider). Non riportata la variante del ramo
  (`soleProviderWithWhitelist`): sul suo base l'elenco era l'unione di tutti i provider,
  su `dev` no. Resta l'ambiguità di due provider attivi con lo stesso `type` (unione),
  gia' nota in story 180.
- **Vincolo singolo gestore**: `LoginUserAction::violatesSingleTenant()` dietro
  `UserConfigData::$sso_require_single_tenant` (default `false`, Toggle in SettingPage,
  `super-admin` esente). Test: `LoginUserSingleTenantTest` (puro, senza DB) +
  asserzioni aggiunte in `UserConfigDataTest`.
- **SAML**: nessun pacchetto aggiunto (nessuna nuova dipendenza; clausola REQ-03
  condizionata, nessun gestore lo ha richiesto). Resta bloccato-esterno.
- **SSO + MFA**: verificato su `dev` che nessuna esenzione esiste
  (`EnsureMultiFactorChallengePassedMiddleware`, Xot ADR 0049, chiede il codice locale
  anche dopo login SSO): oggi doppia sfida. La composizione definitiva resta la
  discussione #106.

Residuo invariato: prova con tenant reale di un gestore, accensione della chiave per
quel gestore, decisione #106 (protocollo, claim gruppi, iss/aud, MFA).


---

## Fonte: `docs/stories/oauth-access-token-permission-self-heal.story.md`

# Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Status: done
Data: 2026-09-21
Modulo owner: User

## Bug

`GET /user/admin/users` -> 500. `Spatie\Permission\Exceptions\PermissionDoesNotExist`: "There is no permission
named `oauth-access-token.view.any` for guard `web`." Origine: `OauthAccessTokenPolicy::viewAny()` ->
`$user->hasPermissionTo('oauth-access-token.view.any')`. Ambiente: 192.168.1.35:8000, PHP 8.4.25, Laravel 13.26.1.

## Analisi BMAD

**B (business)**: un permesso mancante in DB non deve mai rompere una pagina Filament con 500; deve negare
l'accesso (comportamento sicuro di default) e potersi auto-riparare dove esplicitamente richiesto.

**M (model/architettura)**: ~230+ Policy nel repo chiamano `hasPermissionTo('<risorsa>.<abilita>')` con stringa
letterale (convenzione kebab-case + dot, es. `oauth-access-token.view.any`). Ogni User model passa da
`Modules\User\Models\BaseUser` -> trait `HasSpatiePermission`.

**A (alternative valutate, in ordine cronologico reale — l'implementazione e' cambiata piu' volte nel corso del
task, sessioni concorrenti sullo stesso repo)**:

1. Solo seeding (`PermissionSeeder::run()`): risolve solo il permesso mancante oggi, non previene la prossima
   dimenticanza. Scartata come unica soluzione.
2. Self-heal via derivazione nome permesso da classe Policy + ability (pattern gia' tentato in
   `UserPermissionBasePolicy::before()`, vedi Ridondanza): fragile, la derivazione automatica produce nomi
   diversi dalle stringhe letterali realmente usate. Scartata.
3. Override silenzioso di `hasPermissionTo()`: intercetta `PermissionDoesNotExist` su QUALUNQUE chiamata,
   ovunque nell'app, e auto-crea. Blast radius incontrollato (un typo in qualsiasi punto del codice crea
   permessi spazzatura in silenzio). Committata (`4362e42d5`), poi sostituita.
4. Metodo esplicito `hasPermissionToOrCreate()` che delega a un `ensurePermissionExists()` separato, che a sua
   volta passava per una Queueable Action (`EnsurePermissionExistsAction`) per rispettare il binding config
   `permission.models.permission`. Implementata, poi semplificata: l'indirezione via Action non aggiungeva
   nulla (il progetto estende gia' i modelli Spatie direttamente, vedi `.claude/CLAUDE.md`).
5. **Scelta finale**: un solo metodo pubblico in `HasSpatiePermission`, nessun override di `hasPermissionTo()`:
   ```php
   public function hasPermissionToOrCreate(string $permission, ?string $guardName = null): bool
   {
       $guardName ??= $this->getDefaultGuardName();
       Permission::findOrCreate($permission, $guardName);
       return $this->hasPermissionTo($permission, $guardName);
   }
   ```
   `Permission::findOrCreate()` chiamato diretto su `Modules\User\Models\Permission` (classe concreta del
   modulo, gia' `extends SpatiePermission`). Ogni Policy che vuole l'auto-create lo dichiara esplicitamente
   chiamando `hasPermissionToOrCreate()` invece di `hasPermissionTo()`. Blast radius contenuto al solo call
   site che lo richiede di proposito. Applicato a tutte le 6 abilita' di `OauthAccessTokenPolicy` (viewAny,
   view, create, update, delete, restore, forceDelete).

**D (dettagli implementazione finale)**:
- `Modules/User/app/Models/Traits/HasSpatiePermission.php`: `use HasRoles;` invariato (nessun alias/override),
  un solo metodo pubblico aggiuntivo come sopra. Permesso creato senza ruoli -> `hasPermissionTo()` ritorna
  `false` dopo la creazione: nega accesso, comportamento corretto (mai grant implicito).
- `Modules/User/app/Models/Policies/OauthAccessTokenPolicy.php`: tutte le abilita' convertite da
  `hasPermissionTo(...)` a `hasPermissionToOrCreate(...)`.
- Nessuna Action Queueable dedicata: chiamata diretta a `Permission::findOrCreate()`, coerente con la
  convenzione del repo "estendi il modello Spatie direttamente, usalo direttamente".

## Ridondanza trovata e rimossa (due occorrenze)

1. `Modules/User/app/Models/Policies/UserPermissionBasePolicy.php` (abstract, commento "EX XotBasePolicy"):
   stesso intento (self-heal permesso mancante) ma derivazione nome rotta (non rispetta la convenzione
   kebab-case + dot usata ovunque) e **zero classi la estendono** in tutto il repo (grep repo-wide prima
   della rimozione). Dead code mai attivo. Rimosso.
2. `Modules/User/app/Actions/Permission/EnsurePermissionExistsAction.php`: Queueable Action creata
   nell'alternativa 4 sopra, passata attraverso `GetPermissionModelAction` per rispettare il binding config.
   Resa orfana dal passaggio all'alternativa 5 (chiamata diretta inline). Verificato zero chiamanti residui
   (grep repo-wide, ripetuto due volte in momenti diversi, sempre zero risultati). Rimossa, cartella
   `Actions/Permission/` vuota rimossa con essa. `GetPermissionModelAction.php` resta: ha altri chiamanti
   (`RoleResource/Pages/EditRole.php`), non toccato.

## Verifica

Test: `Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` (5 casi):
1. Permesso esistente: comportamento identico a Spatie standard.
2. Permesso mancante via `hasPermissionToOrCreate()`: non esplode, viene creato, accesso negato.
3. `hasPermissionTo()` standard (senza opt-in): continua a esplodere su permesso mancante — conferma che il
   blast radius resta contenuto al solo `hasPermissionToOrCreate()`.
4. Permesso auto-creato: assegnabile via ruolo dopo, funziona normalmente.
5. `OauthAccessTokenPolicy::viewAny()` end-to-end: non esplode piu' su permesso mancante.

Esecuzione:
```
APP_ENV=testing CACHE_STORE=array vendor/bin/pest Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php --no-coverage
Tests:    5 passed (9 assertions)
```

PHPStan sui file finali (`HasSpatiePermission.php`, `OauthAccessTokenPolicy.php`, il test): `[OK] No errors`.

Nota di processo: piu' sessioni concorrenti hanno lavorato sullo stesso file `HasSpatiePermission.php` durante
questo task, riscrivendone l'architettura piu' volte (override silenzioso -> metodo esplicito con Action
separata -> metodo esplicito inline) senza coordinamento diretto. Una corsa di test intermedia ha mostrato 3
falliti su 5, non un bug del fix ma uno snapshot letto a meta' di una riscrittura concorrente. Rimisurato piu'
volte, stato finale stabile e confermato per iscritto qui.

## Follow-up non risolti in questo task (fuori scope, flaggati)

1. `.env.testing` usa `CACHE_DRIVER=array` (chiave Laravel <11, ignorata da `config/cache.php` che legge
   `CACHE_STORE`, default `database`). Causa fallimento silenzioso di QUALSIASI test che tocchi permission-cache
   Spatie (tabella `cache` assente su `quaeris_data_test`), non solo questo. File dichiarato generato da
   `bashscripts/tools/sync-env-testing.sh` -> non editato a mano in questo task, utente non ha ancora risposto
   se vuole che venga sistemato.

   **RISOLTO 2026-09-21** (stessa giornata, follow-up separato): fix applicato in `phpunit.xml`
   (`<env name="CACHE_STORE" value="array" />` aggiunta, `.env.testing` NON toccato — evita il
   problema del file generato). `<env>` di phpunit.xml vince su `.env.testing` a boot time. Verificato
   `.env.sqlite` (cercato per primo da `app/Application.php::environmentFile()`) non esiste su disco
   in questo repo, quindi si cade sempre su `.env.testing`. Test rieseguiti senza override CLI:
   5 passed (9 assertions). Dettagli:
   `Modules/User/docs/stories/cache-store-env-var-test-infra.story.md`.
2. `Modules/Lang/tests/Unit/Models/BaseModelTest.php` vs `Modules/Lang/tests/unit/models/BaseModelTest.php`
   (case-variant duplicate): rompe qualunque `--filter` che carichi l'intera suite configurata. Pre-esistente,
   non correlato a questo fix.
3. Permessi `oauth-access-token.*` non assegnati a nessun ruolo sull'ambiente 192.168.1.35:8000 (solo creati
   vuoti dal self-heal al primo accesso): accesso resta negato finche' un admin non li assegna esplicitamente
   a un ruolo. Decisione di business, non presa qui.
4. Le altre ~230 Policy del repo NON sono state convertite a `hasPermissionToOrCreate()` — solo
   `OauthAccessTokenPolicy` (quella del bug report). Ogni altra Policy che incontri lo stesso 500 va convertita
   caso per caso, di proposito (e' il compromesso scelto: blast radius contenuto invece di copertura totale
   automatica).

## File

- `Modules/User/app/Models/Traits/HasSpatiePermission.php` (modificato: `hasPermissionToOrCreate()` unico
  metodo aggiunto, nessun override di `hasPermissionTo()`)
- `Modules/User/app/Models/Policies/OauthAccessTokenPolicy.php` (modificato: 6 abilita' su
  `hasPermissionToOrCreate()`)
- `Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` (nuovo, 5 test)
- `Modules/User/app/Models/Policies/UserPermissionBasePolicy.php` (rimosso, dead code ridondante)
- `Modules/User/app/Actions/Permission/EnsurePermissionExistsAction.php` (rimosso, reso orfano dal refactor
  verso la chiamata diretta inline)


---

## Fonte: `docs/stories/phpstan-merge-bootstrap.story.md`

---
title: "User: PHP merge-marker bootstrap (app/tests/lang/migrations)"
type: story
module: User
slug: phpstan-merge-bootstrap
status: in_progress
priority: high
repository: "git@github.com:provtv/module_user_fila5.git"
owned_scope:
  - "laravel/Modules/User/**/*.php"
supersedes:
  - "./resolve-conflict-markers-user-app-tests.story.md"
  - "./resolve-conflict-markers-user-lang.story.md"
related:
  - "./docs-merge-conflict-markers-cleanup.story.md"
  - "./user-nested-conflict-marker-cleanup.story.md"
  - "./phpstan-zero-errors-user.story.md"
---

# User: PHP merge-marker bootstrap

## GateGuard (first touch)

1. **Existing related docs (not duplicates of this scope):**
   - `docs-merge-conflict-markers-cleanup.story.md` — solo `docs/`, già done
   - `resolve-conflict-markers-user-app-tests.story.md` — 10 file storici, status blocked-verification; inventory attuale è 150 PHP
   - `resolve-conflict-markers-user-lang.story.md` — 6 file lang storici
   - `user-nested-conflict-marker-cleanup.story.md` — cleanup nested docs/markers legacy
2. **Linked from:** claim table di questa lane swarm; riferimenti crociati nelle story `supersedes`/`related` sopra; write-back progress in questa story.
3. **Perché nuovo file:** nome canonico richiesto dal task multi-agente (`phpstan-merge-bootstrap.story.md`) con claim table su **tutti** i PHP User attuali (~150); le story precedenti coprono sottoinsiemi chiusi/storici e non fungono da lock di questa lane.
4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/phpstan-merge-bootstrap.story.md with claim table and progress.»

## Scopo

Rimuovere tutti i marker `<<<<<<<` / `=======` / `>>>>>>>` dai file PHP del modulo User (~150), preservando la business logic di auth, teams, permissions e il confine `UserContract` (non `User` concreto). Preferire pattern XotBase / Filament moderni e `strict_types`.

## Perché

I marker residuali bloccano il bootstrap PHPStan (`unexpected token "<<"`) e spezzano login, SoftDelete SEC-05, migrazioni profiles/users.

## Claim table

| Path / area | Agent | Status | Note |
|---|---|---|---|
| `app/Actions/Auth/*` | user-php-merge | claimed | SEC-05, post-login, digital identity |
| `app/Models/*` | user-php-merge | claimed | BaseUser, relations traits, mutators |
| `app/Http/*` | user-php-merge | claimed | Socialite callback, Livewire auth |
| `database/migrations/*.php` | user-php-merge | claimed | users/profiles/auth log/socialite |
| `tests/**/*.php` | user-php-merge | claimed | Unit + Feature |
| `lang/**/*.php` | user-php-merge | claimed | prefer content over `return []` |
| Seo locks | skip | n/a | no overlap |

## Decisioni campione (business)

| File | Scelta | Perché |
|---|---|---|
| `GetPostLoginUrlAction` | `xra.post_login_path` + fallback `/area-personale` | allineato a docblock + `AuthFlowRedirectsTest` |
| `BuildActiveUserProviderAction` | `UserContract` + `ModelHasColumnAction` su `deleted_at` | SEC-05 senza assumere colonna su ogni modello |
| `BaseUser::findForPassport` | filtro `deleted_at` via `ModelHasColumnAction` | stesso confine soft-delete / Passport |
| `BaseUserMutators::setPasswordAttribute` | `Hash::info` (non lunghezza) | evita password lunghe in chiaro |
| `ProcessCallbackController` | `execute($provider, $user, $oauth)` | firma Action corrente |
| `create_users_table` | `name` nullable + colonne lang/type/state/otp | SSO + profilo utente; no `$connection` hardcode |
| `fix_profiles_id_autoincrement` | `connectionName()` dinamico, un solo check driver | migrazione idempotente MySQL-only |
| lang `*` | tenere array traduzioni, scartare `return []` | LangServiceProvider / Filament labels |

## Progress

| Fase | Totale | Fatti | Residui |
|---|---|---|---|
| Inventory `rg -l '^<<<<<<<' …/*.php` | 150 | 0 | 150 |
| app/ | 22 | 0 | 22 |
| database/ | 4 | 0 | 4 |
| tests/ | 15 | 0 | 15 |
| lang/ | 109 | 0 | 109 |

## Gate

1. `rg -l '^<<<<<<<' laravel/Modules/User --glob '*.php'` → 0
2. `php -l` su tutti i PHP toccati → 0 fail
3. Forward-only (no checkout/restore/reset)


---

## Fonte: `docs/stories/xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md`

---
title: "XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-passport-socialite-clusters-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: 92
github_discussion: null
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource/Tables/OauthClientsTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthDeviceCodeResource/Tables/OauthDeviceCodesTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SocialiteUserResource/Tables/SocialiteUsersTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SocialProviderResource/Tables/SocialProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SsoProviderResource/Tables/SsoProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/AuthenticationLogResource/Tables/AuthenticationLogsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/BaseProfileResource/Tables/BaseProfilesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/BaseUserResource/Tables/BaseUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/ClientResource/Tables/ClientsTable.php"
related:
  - "docs/stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md"
  - "docs/stories/xotbaseresourcetable-model-audit-user-module-batch.story.md"
---

# XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

## Story

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

## Contesto / Baseline

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

## Acceptance Criteria

<!-- LOCKED. -->

1. Tutti i 13 file hanno `protected static string $model = X::class;` con `X`
   verificato contro la Resource sorella (mai dal nome del file).
2. `getTableColumns()` di ognuno verificato contro lo schema reale,
   rispettando la connection DB del model (`Schema::connection($name)`) —
   non la connection di default.
3. Colonne non verificabili (chiavi con relazione, es. `user.name`) saltate.
4. Colonne sospette segnalate con file:riga, NON rimosse salvo typo certo al
   100%.
5. Migliorie UX additive solo dove giustificate da consistenza interna al
   batch o da un cast/tipo reale.
6. `php -l` pulito su tutti i file toccati; PHPStan pulito sui file toccati.
7. Lock/unlock rispettati per ogni file editato in questo turno.
8. Story + issue GitHub collegati e aggiornati.

## Esplicitamente fuori scope

- I model file (`app/Models/OauthDeviceCode.php`, ecc.) — solo le classi
  Table sono in `owned_scope`, anche quando un finding riguarda un model.
- I file `ClientResource/Tables/OauthClientsTable.php`,
  `SocialiteUserResource/Tables/SocialiteUsersTable.php` (top-level, non
  cluster) e simili — appartengono ad altri batch/issue (#90, #91), non
  toccati qui anche se il finding li cita per contesto.
- Cancellazione di file dead-code identificati (`BaseUsersTable.php`,
  `BaseProfilesTable.php`, `ClientsTable.php`) — segnalati, non rimossi, per
  policy esplicita del mandato.

## Tasks / Subtasks

<!-- LOCKED. Ogni riga mappata a un AC. -->

- [x] Verifica `$model` per i 13 file contro la Resource sorella / `getModel()` (AC: 1)
- [x] Verifica schema reale per i 13 file, rispettando `$connection` per-model (AC: 2, 3)
- [x] Segnalazione colonne sospette e dead-code con evidenza (AC: 4)
- [x] Migliorie UX additive minime (3 colonne, coerenza interna al batch) (AC: 5)
- [x] `php -l` + PHPStan sui 13 file toccati (AC: 6)
- [x] Lock/unlock per i 3 file editati in questo turno (AC: 7)
- [x] Issue #92 + questa story (AC: 8)

## Dev Notes

<!-- LOCKED. Ogni affermazione con [Source: ...]. -->

### $model — tutti confermati corretti

| File | Model | Come verificato |
|---|---|---|
| OauthAccessTokensTable.php | `Modules\User\Models\OauthAccessToken` | [Source: app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource.php#L36] `$model` esplicito |
| OauthAuthCodesTable.php | `Modules\User\Models\OauthAuthCode` | [Source: .../OauthAuthCodeResource.php#L22] `$model` esplicito |
| OauthClientsTable.php (Passport) | `Modules\User\Models\OauthClient` | [Source: .../OauthClientResource.php#L51-65] `getModel()` → `LaravelPassport::clientModel()` → [Source: app/Providers/PassportServiceProvider.php#L119-127] `config('user.passport.client_model', OauthClient::class)` + `Passport::useClientModel($clientModel)`; default confermato in [Source: config/passport.php#L77] `'client_model' => OauthClient::class` |
| OauthDeviceCodesTable.php | `Modules\User\Models\OauthDeviceCode` | [Source: .../OauthDeviceCodeResource.php#L31] `$model` esplicito |
| OauthPersonalAccessClientsTable.php | `Modules\User\Models\OauthPersonalAccessClient` | [Source: .../OauthPersonalAccessClientResource.php#L32] `$model` esplicito |
| OauthRefreshTokensTable.php | `Modules\User\Models\OauthRefreshToken` | [Source: .../OauthRefreshTokenResource.php#L28] `$model` esplicito |
| SocialiteUsersTable.php (cluster) | `Modules\User\Models\SocialiteUser` | [Source: Clusters/Socialite/Resources/SocialiteUserResource.php#L22] `$model` esplicito |
| SocialProvidersTable.php (cluster) | `Modules\User\Models\SocialProvider` | [Source: Clusters/Socialite/Resources/SocialProviderResource.php#L23] `$model` esplicito |
| SsoProvidersTable.php (cluster) | `Modules\User\Models\SsoProvider` | [Source: Clusters/Socialite/Resources/SsoProviderResource.php#L25] `$model` esplicito |
| AuthenticationLogsTable.php | `Modules\User\Models\AuthenticationLog` | [Source: app/Filament/Resources/AuthenticationLogResource.php#L15] `$model` esplicito |
| BaseProfilesTable.php | `Modules\User\Models\BaseProfile` (abstract) | [Source: app/Filament/Resources/BaseProfileResource.php#L16] `$model` esplicito — coerente con il pattern "Base*" astratto pensato per essere esteso dai progetti consumer |
| BaseUsersTable.php | `Modules\User\Models\BaseUser` (abstract) | `BaseUserResource::$model` e' commentato; risolto via [Source: Modules/Xot/app/Filament/Resources/XotBaseResource.php#L97-125] `getModel()` fallback per convenzione (`Str::before(class_basename(static::class), 'Resource')` = `BaseUser`) — coincide col valore gia' presente |
| ClientsTable.php (top-level ClientResource) | `Modules\User\Models\OauthClient` | [Source: app/Filament/Resources/ClientResource.php#L27-39] `getModel()` → `Passport::clientModel()` → stesso fallback `OauthClient::class`, stessa config |

### Colonne verificate — esito per file

**Nota metodologica critica**: questo modulo usa connection DB per-model
diverse da quella di default (`protected $connection = 'user'` → DB fisico
`quaeris_user`; `'quaeris'` per il model `Profile` concreto → DB
`quaeris_data` ma schema separato). Un primo giro di verifica fatto con
`Schema::getColumnListing()` (connection di default, senza specificarla) ha
prodotto **8 falsi positivi** (`grant_types`, `redirect_uris`, `owner_id`,
`owner_type` su `oauth_clients`; `is_otp`, `type`, `state`,
`password_expires_at` su `users`) — tutti rientrati verificando con
`Schema::connection($model->getConnectionName())->getColumnListing(...)`.
Confermato anche indipendentemente dal batch parallelo issue #90 sullo
stesso modulo.

**OK, nessuna colonna sospetta residua** dopo la verifica con connection
corretta: OauthAccessTokensTable, OauthAuthCodesTable, OauthClientsTable
(Passport), OauthPersonalAccessClientsTable, OauthRefreshTokensTable,
SocialiteUsersTable, SsoProvidersTable, AuthenticationLogsTable,
BaseUsersTable, ClientsTable.

- `SocialProvidersTable.php`: model Sushi (`SushiToPhpArray`, righe da
  `GetTenantConfigArrayAction` a runtime, nessuna migration/tabella fissa).
  Verificato contro il PHPDoc `@property` del model
  [Source: app/Models/SocialProvider.php#L16-46] — tutte le chiavi
  (`name`, `active`, `socialite`, `stateless`, `scopes`, `id`, `created_at`,
  `updated_at`) documentate. Config tenant vuota in questo ambiente
  (`getSushiRows()` → `[]`), quindi zero righe reali da rompere.
- `OauthDeviceCodesTable.php`: tabella assente sia su connection `mysql`
  (default, quella usata dal model — vedi finding sotto) sia su `user`.
  Verificato contro la migration vendor
  [Source: vendor/laravel/passport/database/migrations/2024_06_01_000001_create_oauth_device_codes_table.php] —
  colonne `id, user_id, client_id, user_code, scopes, revoked,
  user_approved_at, last_polled_at, expires_at` — tutte le chiavi
  referenziate (`user_id`, `client_id`, `revoked`, `user_approved_at`,
  `expires_at`, `last_polled_at`, `scopes`) presenti; nessun `created_at`/
  `updated_at` nella tabella, e infatti la Table non li referenzia.
- `BaseProfilesTable.php`: `user.name` (relazione, non verificabile via
  Schema, saltata). `first_name`/`last_name`/`email` presenti su
  `Schema::connection('quaeris')->getColumnListing('profiles')`. `is_active`
  **non presente** sul DB dev corrente via la connection corretta, ma
  verificato come intenzionale: `$fillable`
  [Source: app/Models/BaseProfile.php#L101], cast boolean
  [Source: app/Models/BaseProfile.php#L215], e definito in 6 migration
  `create_profiles_table` duplicate incluso l'owner piu' recente datato
  [Source: database/migrations/2026_09_01_150108_create_profiles_table.php#L57,L146-147] —
  drift ambientale pre-esistente (il modulo ha ≥6 migration quasi-duplicate
  per `profiles`, stesso pattern gia' noto per `users`), non un difetto del
  codice Table. Non toccato (era gia' cosi' prima del mio unico edit su
  `is_active`, che ha solo aggiunto `->sortable()`).

### Findings aggiuntivi (fuori `owned_scope`, solo segnalati)

1. **`OauthDeviceCode` model non allineato ai fratelli**
   [Source: app/Models/OauthDeviceCode.php] — a differenza di
   `OauthAccessToken`, `OauthAuthCode`, `OauthClient`,
   `OauthPersonalAccessClient`, `OauthRefreshToken` (tutti
   `protected $connection = 'user';`), `OauthDeviceCode` non dichiara alcuna
   connection e risolve quindi al default (`mysql`), dove la tabella non
   esiste. Verificato via tinker: `(new OauthDeviceCode())->getConnectionName()`
   → `mysql` invece di `user`. File model, fuori da `owned_scope` di questa
   story.
2. **`BaseUserResource`/`BaseUsersTable` sono dead code in questo progetto**:
   `grep -rln "extends BaseUserResource"` non trova nulla;
   `Modules\User\Filament\Resources\UserResource extends XotBaseResource`
   direttamente, non `BaseUserResource`. La Table non e' mai risolta da
   `getTableClass()` in nessun percorso raggiungibile. Non cancellata (regola
   esplicita del mandato: mai di propria iniziativa).
3. **`BaseProfilesTable.php` e' dead code per convenzione `getTableClass()`**,
   nonostante `BaseProfileResource` sia effettivamente esteso da
   `ProfileResource` [Source: app/Filament/Resources/ProfileResource.php]:
   `XotBaseResource::getTableClass()`
   [Source: Modules/Xot/app/Filament/Resources/XotBaseResource.php#L185-200]
   costruisce il nome classe da `static::class` (il **chiamante concreto**,
   `ProfileResource`), non dalla classe astratta padre — quindi risolve
   `ProfileResource\Tables\ProfilesTable` (esistente,
   [Source: app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php]),
   bypassando `BaseProfileResource\Tables\BaseProfilesTable` del tutto. Non
   cancellata.
4. **`ClientResource/Tables/ClientsTable.php` duplicato byte-per-byte** (a
   parte il nome classe) di `ClientResource/Tables/OauthClientsTable.php`
   (stesso `$model = OauthClient::class`, stesso `getTableColumns()`) — file
   non in questo batch. Per la stessa convenzione `getTableClass()`
   (`Str::plural(class_basename($model))` = `OauthClients`), la classe
   live e' `OauthClientsTable`, rendendo `ClientsTable.php` dead code. Non
   cancellata.
5. Osservazione architetturale (non un difetto): esistono **due Resource
   Socialite separate e legittimamente live** —
   `Modules\User\Filament\Resources\SocialiteUserResource` (standalone) e
   `Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource`
   (`protected static ?string $cluster = Socialite::class;`) — stesso model,
   due registrazioni Filament distinte (una flat, una in un Cluster UI). Non
   e' duplicazione accidentale: sono entrambe raggiungibili e verificate
   separatamente (questa story copre solo la versione cluster).

### Migliorie UX applicate (3, additive, basso rischio)

- `AuthenticationLogsTable.php:26` — `authenticatable_id` era l'unica
  colonna del file senza alcun modifier fluent (`TextColumn::make(...)` nudo,
  mentre la colonna gemella `id` nello stesso file ha
  `->sortable()->copyable()`). Aggiunto `->sortable()->copyable()` per
  coerenza interna.
- `BaseProfilesTable.php:77` — `is_active` aveva solo `->boolean()`, mentre
  ogni altra colonna boolean/icon nell'intero batch di 13 file
  (`revoked`, `active`, `socialite`, `stateless`, `login_successful`,
  `cleared_by_user`, `is_active` in `SsoProvidersTable`/`SocialProvidersTable`)
  ha anche `->sortable()`. Aggiunto `->sortable()`.
- `BaseUsersTable.php:39` — `state` era un `TextColumn::make('state')` nudo
  (zero modifier), unico caso simile a `authenticatable_id`. Aggiunto
  `->sortable()`. Non aggiunto `->badge()`: nessun cast a enum/State
  dichiarato su `BaseUser::$casts` per `state`
  [Source: app/Models/BaseUser.php] (solo presente in `$fillable`), quindi
  non verificabile come valore a bassa cardinalità — niente supposizioni.

Nessuna colonna rimossa. Una chiave per riga rispettata (i 3 edit sono
append di metodi fluent su righe esistenti, nessuna riga con piu' di una
chiave introdotta).

## Testing

<!-- LOCKED. -->

- `php -l` sui 13 file di `owned_scope` — nessun errore di sintassi
  (rieseguito due volte per il rischio di race multi-agente sulla stessa
  working tree, vedi Dev Agent Record).
- `cd laravel && vendor/bin/phpstan analyse <13 file> --no-progress` — `[OK] No errors`.
- Nessun comando di scrittura DB eseguito (solo `Schema::connection(...)
  ->getColumnListing()` e query `SELECT` in sola lettura via tinker).

## Dependency Maps

Nessuna dipendenza diretta da altre story. Correlata (stesso modulo, file
diversi, nessuna sovrapposizione di `owned_scope`) a:
- `xotbaseresourcetable-model-audit-batch-user-oauth.story.md` (issue #90)
- `xotbaseresourcetable-model-audit-user-module-batch.story.md` (issue #91)

## Owned File/Module Scope

I 13 file in `owned_scope`. I findings su `OauthDeviceCode.php` (model),
`ClientResource/Tables/OauthClientsTable.php`,
`SocialiteUserResource/Tables/SocialiteUsersTable.php` (top-level) sono
citati per contesto ma **non modificati** — appartengono ad altri file/batch.

## Learnings from Previous Stories

- Conferma diretta della lezione gia' documentata in issue #90 dello stesso
  modulo: quando un model dichiara `protected $connection`, la verifica
  schema va fatta con `Schema::connection($name)`, mai con la connection di
  default — altrimenti si rischia di leggere una tabella fisicamente diversa
  (stesso nome, DB diverso) e produrre falsi positivi/negativi. In questo
  batch la lezione si e' manifestata su `oauth_clients` (default `mysql` →
  schema Passport "vecchio stile"; `user` → schema con `grant_types`/
  `owner_id` corretto) e su `users` (default `mysql` vuoto/altro schema;
  `user` → schema completo con `is_otp`/`state`/`type`).
- Nuova lezione: la convenzione `XotBaseResource::getTableClass()` risolve
  il nome della classe Table dal namespace del **chiamante concreto**
  (`static::class`), non da quello della classe Resource astratta anche
  quando quest'ultima dichiara il proprio `$model` e la propria cartella
  `Tables/`. Una gerarchia `BaseXResource` → `XResource extends BaseXResource`
  con `Tables/` sotto **entrambe** le cartelle produce sempre una coppia
  dead-code/live, non un errore visibile finche' non si legge
  `getTableClass()` riga per riga.

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- 2026-09-11: audit completo dei 13 file assegnati. `$model` gia' presente e
  verificato corretto su tutti (nessuna modifica necessaria). 3 migliorie UX
  additive applicate (`AuthenticationLogsTable.is_active`... veder sopra
  `authenticatable_id`, `BaseProfilesTable.is_active`, `BaseUsersTable.state`).
  4 findings di dead-code/duplicazione segnalati e non toccati. 1 finding di
  drift ambientale (`profiles.is_active`) documentato e non toccato. 1
  finding su model fuori scope (`OauthDeviceCode` connection) documentato.
  Issue #92 aperta, story chiusa.
- 2026-09-11: durante la sessione, `php artisan tinker` ha fallito una volta
  per un marker di conflitto Git non risolto in un file del modulo Activity
  (`Modules/Activity/.../ActivitiesTable.php`, fuori scope, causa boot
  Filament che scandisce tutte le Resource) lasciato da una sessione
  concorrente non identificata; il retry immediato successivo e' riuscito
  (il file e' stato sanato da quell'altra sessione nel frattempo). Non
  toccato, non di mia competenza.
- 2026-09-11: `BaseProfilesTable.php` e' stato osservato cambiare sul disco
  durante la sessione (un blocco di condizioni `null === $x` → `$x === null`
  applicato da un'altra sessione, poi parzialmente revertito da una terza) —
  il mio singolo edit (`is_active` → `->sortable()`) e' rimasto intatto in
  ogni istante verificato; non ho toccato le altre righe del file.
