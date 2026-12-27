# contracts-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/set-default-roles-by-socialite-user-action.md`

---
title: "Contratto — SetDefaultRolesBySocialiteUserAction"
type: contract
action: "Modules\\User\\Actions\\Socialite\\SetDefaultRolesBySocialiteUserAction"
module: User
status: accepted
updated: 2026-12-16
qmd: "SetDefaultRolesBySocialiteUserAction ruoli di default socialite dominio email role_names_search first_party client tld sso_providers roleNamesForEmail"
---

# SetDefaultRolesBySocialiteUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/SetDefaultRolesBySocialiteUserAction.php`.
**Assegna ruoli (permessi) a un utente** in base al dominio della sua email: è un punto di autorizzazione. Chiamanti: `CreateUserAction.php:56` (nuovo utente OAuth),
`RegisterSocialiteUserAction.php:42` (collegamento di un utente esistente) e `Http/Controllers/Socialite/ProcessCallbackController.php:64`. Il riconoscimento del dominio è di `Actions/Socialite/Utils/EmailDomainAnalyzer.php`.

## Percorso tabella `sso_providers` (SSoT sul modello)

**Precedenza (#121, 2026-12-16): tabella prima, legacy dopo.** L'Action legge il provider attivo per solo `name` (`type` e' la categoria saml/oidc/oauth, non l'identita' del gestore) e delega a **`SsoProvider::roleNamesForEmail(string $email): list<string>`** (mapping case-insensitive: dominio, `*`, `default`; oppure elenco semplice; mappa per dominio non si allarga). Solo se la tabella non produce nomi si prova la config legacy `services.<provider>.email_domains.*`, poi il ripiego `socialite.default_role`. Eccezione di sicurezza: se il provider in tabella ha una whitelist esplicita che esclude il dominio, **nessun ruolo** viene assegnato, nemmeno il minimo e nemmeno dal legacy. Test: `Issue121SsoProviderTableTest` (gruppi `ISSUE-121-SSO-TABLE-6/7/8`), `SsoProviderDomainAndRolesTest`, `SsoDefaultRoleConfigTest`.

## Input

- `string $provider`: nome del provider, usato nelle chiavi di configurazione.
- `Modules\Xot\Contracts\UserContract $userModel`: l'utente a cui assegnare i ruoli.
- `Laravel\Socialite\Contracts\User $oauthUser`: fornisce l'email.

Configurazione letta: `services.<provider>.email_domains.first_party.tld` e `.client.tld` (dominio riconosciuto), `.first_party.role_names_search` e `.client.role_names_search` (nomi di ruolo).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-DEFAULT-ROLES-INV-1 | Se l'utente ha già almeno un ruolo non cambia nulla: nessun ruolo aggiunto o tolto (righe 42-44). | `SOCIALITE-DEFAULT-ROLES-INV-1` |
| SOCIALITE-DEFAULT-ROLES-INV-2 | Con un dominio che non è né `first_party` né `client` nessun ruolo è assegnato: i permessi si danno a mano (righe 49-51, `EmailDomainAnalyzer::hasUnrecognizedDomain()`). Senza configurazione ogni dominio è non riconosciuto. | `SOCIALITE-DEFAULT-ROLES-INV-2` |
| SOCIALITE-DEFAULT-ROLES-INV-3 | Con dominio riconosciuto i ruoli assegnati sono solo quelli il cui `name` corrisponde con `LIKE` a una voce di `role_names_search` del gruppo (first-party o client) **e** con `guard_name` pari alla guard di default del modello utente (righe 53-64). | — (non dimostrato: il test first-party asserisce `>= 0`, sempre vero) |

Test: `tests/Feature/Actions/Socialite/SetDefaultRolesBySocialiteUserActionTest.php` («assigns no roles when user already has roles» per INV-1; «does nothing for unrecognized domain» per INV-2),
con database di test. «assigns default roles for first party domain» (riga 50) chiude con `assertGreaterThanOrEqual(0, ...)`: non prova INV-3.

## Effetti collaterali

In quest'ordine:

1. Lettura della configurazione `services.<provider>.email_domains.*` e della guard di default (`Spatie\Permission\Guard`).
2. `SELECT COUNT(*)` sui ruoli dell'utente (`roles()->count()`).
3. `SELECT` dei `Role` per `LIKE` + `guard_name` (solo con dominio riconosciuto).
4. `assignRole($rolesToSet)`: inserimenti nella tabella pivot ruoli-utenti (riga 67).

Nessun evento, nessuna notifica, nessuna coda, nessuna transazione.

## Errori

- `InvalidArgumentException` se `$provider` è vuoto (`EmailDomainAnalyzer.php:18`).
- Errori del database risalgono al chiamante.

## Non fa

- Non crea né rimuove ruoli e non toglie ruoli già assegnati.
- Non controlla che l'email sia verificata dal provider: il dominio è dedotto da una stringa non verificata.
- Non distingue maiuscole/minuscole nel dominio (confronto esatto `===` in `EmailDomainAnalyzer.php:57,79`; il dominio non è abbassato).

## Limiti noti

- Limite noto (rischio di privilegi): se un dominio è riconosciuto (`tld` configurato) ma `role_names_search` manca o è vuoto, il `where` annidato non ha condizioni
  (Laravel scarta un gruppo senza clausole: `Illuminate\Database\Query\Builder::addNestedWhereQuery`, `if (count($query->wheres))`), quindi la query seleziona **tutti i ruoli della guard**
  e `assignRole` li dà tutti (compresi i ruoli amministrativi). Con la configurazione assente oggi (nessun `email_domains` in `services`) non si verifica, perché il dominio è non riconosciuto (INV-2).
  Nessun test copre la configurazione vuota. Difetto da decidere con un umano.
- Il pattern `LIKE` non è escapato: `%` e `_` nella configurazione fanno da jolly.
- Il commento alla riga 66 riporta un errore PHPStan aperto su `assignRole()` (si passa una `Collection` dove la firma attende un array).
- Un utente senza ruoli perché li ha persi (non perché nuovo) li riceve di nuovo al prossimo login con provider (INV-1 vale solo se ne ha già).


---

## Fonte: `docs/contracts/shield-configurazione.md`

---
title: "Configurazione Shield e permessi — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "shield configurazione permessi super admin esclusioni contratto"
---

# Configurazione Shield e permessi

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## GetExclusionsConfigurationAction

`Modules\User\Actions\Shield\GetExclusionsConfigurationAction`

Nome file storico: la classe si chiamava `ResolveExclusionsConfigurationAction` e il docblock di `GetExclusionsConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Legge da `config/filament-shield.php` la configurazione delle esclusioni (generale, risorse, pagine, widget) e la normalizza. Codice: `app/Actions/Shield/GetExclusionsConfigurationAction.php`.

### Input

- Nessuno in `execute()`. I metodi pubblici `enableGeneralExclude()` e `disableGeneralExclude()` non hanno parametri.

### Output

- `execute()`: array con `general_exclude_enabled` (bool), `excluded_resources`, `excluded_pages`, `excluded_widgets` (`list<string>`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-EXCL-INV-1 | Un valore non booleano di `exclude.enabled` diventa `true`. Prova nel codice: `isGeneralExcludeEnabled()`. | — (non dimostrato) |
| SHIELD-EXCL-INV-2 | Liste non-array diventano `[]`; gli elementi non stringa sono scartati; le chiavi sono rinumerate. Prova nel codice: `getExcluded*()`. | — (non dimostrato) |

### Effetti collaterali

- `execute()`: nessuno.
- `enableGeneralExclude()` / `disableGeneralExclude()`: modificano in memoria `config('filament-shield.exclude.enabled')` per la durata della richiesta. Non scrivono su file.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non persiste le modifiche su disco.
- Nessun chiamante in produzione trovato nel perimetro cercato (Modules, app, Themes, routes, config).

## GetFilamentUserConfigurationAction

`Modules\User\Actions\Shield\GetFilamentUserConfigurationAction`

Nome file storico: la classe si chiamava `ResolveFilamentUserConfigurationAction` e il docblock di `GetFilamentUserConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Riassume la configurazione del ruolo "filament user" di Shield, leggendola da `FilamentShieldData`. Codice: `app/Actions/Shield/GetFilamentUserConfigurationAction.php`.

### Input

- Nessuno.

### Output

- `array{enabled: bool, name: string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-FILAMENT-USER-INV-1 | `enabled` è `false` se la proprietà manca o è null. Prova nel codice: `execute()`, `?? false`. | — (non dimostrato) |
| SHIELD-FILAMENT-USER-INV-2 | `name` vale `'Filament User'` se la proprietà manca. Prova nel codice: `execute()`, `?? 'Filament User'`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: sola lettura del Data.

### Errori

- Nessuna eccezione propria.

### Non fa

- I metodi `toBoolean()` e `toString()` sono identità con tipo: non aggiungono controllo.
- Non è stato riletto `FilamentShieldData` (sorgente dei valori): fuori da questo contract.
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetPermissionsConfigurationAction

`Modules\User\Actions\Shield\GetPermissionsConfigurationAction`

Nome file storico: la classe si chiamava `ResolvePermissionsConfigurationAction` e il docblock di `GetPermissionsConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Raccoglie in un array la configurazione di permessi ed entità di Filament Shield (prefissi, flag di entità, modelli Role/Permission) e fornisce due helper per i permessi delle singole risorse. Codice: `app/Actions/Shield/GetPermissionsConfigurationAction.php`.

### Input

- `execute()`: nessuno.
- `doesResourceHaveCustomPermissions(string $resourceClass)`, `getResourcePermissionPrefixes(string $resourceFQCN)`: FQCN di una risorsa Filament.

### Output

- `execute()`: array con 13 chiavi (prefissi `list<string>`, prefissi page/widget `string`, flag entità `bool`, `generator_option`, `role_policy_registered`, `role_model`, `permission_model`, `role_resource_exists`).
- `doesResourceHaveCustomPermissions()`: `bool`; `false` se la classe non esiste.
- `getResourcePermissionPrefixes()`: `list<string>`: prefissi della risorsa se implementa `HasShieldPermissions`, altrimenti quelli generali.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-PERM-CFG-INV-1 | Ogni flag di entità non booleano ricade sul default (`true`, tranne `custom_permissions` che vale `false`). Prova nel codice: metodi `is*EntityEnabled()`. | — (non dimostrato) |
| SHIELD-PERM-CFG-INV-2 | Una risorsa senza `HasShieldPermissions` usa i prefissi generali. Prova nel codice: `getResourcePermissionPrefixes()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: letture di configurazione e un controllo di esistenza file (`role_resource_exists`).

### Errori

- Nessuna eccezione propria. Le classi in `class_implements` sono protette da `class_exists`.

### Non fa

- `role_resource_exists` cerca il file in `base_path('Modules/User/app/Filament/Resources/RoleResource.php')`: percorso diverso da quello usato in `GetShieldResourceConfigurationAction` (`app_path(...)`). Da verificare quale sia quello reale.
- `doesResourceHaveCustomPermissions()` duplica la logica di `ShieldUtilsAction`.
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetShieldAuthenticationConfigurationAction

`Modules\User\Actions\Shield\GetShieldAuthenticationConfigurationAction`

Nome file storico: la classe si chiamava `ResolveShieldAuthenticationConfigurationAction` e il docblock di `GetShieldAuthenticationConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Riassume guard e modello di autenticazione usati da Filament Shield. Codice: `app/Actions/Shield/GetShieldAuthenticationConfigurationAction.php`.

### Input

- Nessuno.

### Output

- `array{auth_guard: string, auth_provider_fqcn: string, auth_provider_configured: bool}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-AUTH-CFG-INV-1 | `auth_guard` è sempre `'web'`. Prova nel codice: `getFilamentAuthGuard()`. | — (non dimostrato) |
| SHIELD-AUTH-CFG-INV-2 | `auth_provider_configured` è `true` solo se la classe esiste e usa direttamente il trait `HasRoles`. Prova nel codice: `isAuthProviderConfigured()`. | — (non dimostrato) |
| SHIELD-AUTH-CFG-INV-3 | Se `fqcn` non è stringa, vale `Illuminate\Foundation\Auth\User`. Prova nel codice: `getAuthProviderFQCN()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Il guard è hardcoded a `'web'` e non legge `filament.auth.guard` (che invece usa `GetGuardAction`): possibile incoerenza da verificare.
- `class_uses()` non vede i trait ereditati dal parent: un modello che eredita `HasRoles` da una classe base risulta "non configurato".
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetShieldResourceConfigurationAction

`Modules\User\Actions\Shield\GetShieldResourceConfigurationAction`

Nome file storico: la classe si chiamava `ResolveShieldResourceConfigurationAction` e il docblock di `GetShieldResourceConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Riassume la configurazione della risorsa Shield (slug, navigazione, ricerca globale) e verifica se la RoleResource è pubblicata. Codice: `app/Actions/Shield/GetShieldResourceConfigurationAction.php`.

### Input

- Nessuno.

### Output

- `array{slug: string, published: bool, navigation_registered: bool, navigation_sort: int, navigation_badge: bool, navigation_group: bool, globally_searchable: bool}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-RES-CFG-INV-1 | `slug` vale `'shield'` se la configurazione non è stringa. Prova nel codice: `execute()`. | — (non dimostrato) |
| SHIELD-RES-CFG-INV-2 | `published` è vero se il file `app/Filament/Resources/Shield/RoleResource.php` esiste. Prova nel codice: `isResourcePublished()`. | — (non dimostrato) |
| SHIELD-RES-CFG-INV-3 | `navigation_registered` non booleano vale `true`. Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: letture e controllo di esistenza file.

### Errori

- Nessuna eccezione propria.

### Non fa

- Il controllo di pubblicazione usa `app_path` e non `base_path` (confronta `GetPermissionsConfigurationAction`): da verificare il percorso reale.
- `isResourcePublished()` è duplicato in `ShieldUtilsAction`.
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetSuperAdminConfigurationAction

`Modules\User\Actions\Shield\GetSuperAdminConfigurationAction`

Nome file storico: la classe si chiamava `ResolveSuperAdminConfigurationAction` e il docblock di `GetSuperAdminConfigurationAction` cita ancora `docs/contracts/shield-configurazione.md`.

Riassume la configurazione del super admin di Filament Shield (abilitazione, nome, definizione via gate, stato di intercettazione del gate). Codice: `app/Actions/Shield/GetSuperAdminConfigurationAction.php`.

### Input

- Nessuno.

### Output

- `array{enabled: bool, name: string, defined_via_gate: bool, gate_interception_status: string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-SUPER-ADMIN-INV-1 | I valori mancanti valgono: `enabled` e `defined_via_gate` `false`, `name` `'Super Admin'`, `gate_interception_status` `'block'`. Prova nel codice: `execute()`, operatori `??`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- `gate_interception_status` è una stringa libera: non è validata contro un insieme di valori ammessi.
- I metodi `toBoolean()` e `toString()` sono identità con tipo.
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetPermissionModelAction

`Modules\User\Actions\Shield\GetPermissionModelAction`

Restituisce il FQCN del modello Permission da usare, letto da `config('permission.models.permission')` con default `Spatie\Permission\Models\Permission`. Codice: `app/Actions/Shield/GetPermissionModelAction.php`. Esiste anche una `GetPermissionModelAction` in `app/Actions/` radice: il nome è duplicato, questo contract copre solo la versione Shield.

### Input

- Nessuno.

### Output

- `string`: FQCN del modello Permission.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-PERM-MODEL-INV-1 | Il valore restituito è sempre una stringa. Prova nel codice: `Assert::string()`. Test esistente senza group: nessuno (0 riferimenti per nome classe nei test). | — (non dimostrato) |
| SHIELD-PERM-MODEL-INV-2 | Se la chiave è assente, vale il default Spatie. Prova nel codice: `config(..., Permission::class)`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: sola lettura di configurazione.

### Errori

- `InvalidArgumentException` (webmozart) se la configurazione è presente ma non stringa, incluso `null` esplicito (in quel caso il default di `config()` non interviene).

### Non fa

- Non verifica che la classe esista.
- Chiamante in produzione: `app/Filament/Resources/RoleResource/Pages/EditRole.php:34`.

## ShieldUtilsAction

`Modules\User\Actions\Shield\ShieldUtilsAction`

Contenitore legacy di una cinquantina di metodi statici che leggono la configurazione di Filament Shield. Il `execute()` d'istanza non fa nulla. Il docblock annuncia la suddivisione in Action granulari (quelle `Resolve*` del modulo). Codice: `app/Actions/Shield/ShieldUtilsAction.php`.

### Input

- Metodi statici con parametri solo per: `doesResourceHaveCustomPermissions(string)`, `getResourcePermissionPrefixes(string)`, `showModelPath(string)`.

### Output

- Valori scalari, array `list<string>` o `void` (gli `enable*`/`disable*`), secondo il metodo.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-UTILS-INV-1 | Gli accessi a configurazione usano `Assert::*`: un tipo errato solleva eccezione. Prova nel codice: metodi `get*`/`is*` con `Assert`. Test esistente senza group: `tests/Unit/UserExecuteCoverage50Test.php:404-406` (solo alcuni metodi). | — (non dimostrato) |
| SHIELD-UTILS-INV-2 | `showModelPath()` ritorna `''` se `show_model_path` è disattivo, altrimenti il modello verificato con `classExists`. Prova nel codice: `showModelPath()`. | — (non dimostrato) |
| SHIELD-UTILS-INV-3 | `getResourcePermissionPrefixes()` usa i prefissi della risorsa se implementa `HasShieldPermissions`. Prova nel codice: `getResourcePermissionPrefixes()`. | — (non dimostrato) |

### Effetti collaterali

- `enableGeneralExclude()` / `disableGeneralExclude()`: modificano in memoria la configurazione per la richiesta.
- Nessuna scrittura su disco o database.

### Errori

- `Assert` solleva `InvalidArgumentException` su tipi errati nei metodi che lo usano.

### Non fa

- Non ha logica propria oltre ai metodi statici: è un wrapper di transizione.
- `getExcludedResouces()` contiene un refuso nel nome: è pubblico, usato solo dal test `UserExecuteCoverage50Test.php:419`. Rinominarlo è una modifica da fare a parte.
- `isResourcePublished()` e `roleResourceExists()` duplicano logica delle `Resolve*`.
- Nessun chiamante in produzione trovato nel perimetro cercato.

## GetPermissionModelAction

`Modules\User\Actions\GetPermissionModelAction`

Restituisce il nome della classe modello dei permessi, da config, con default Spatie. Codice: `app/Actions/GetPermissionModelAction.php:11-24`.

### Input

- Nessuno: legge `permission.models.permission`.

### Output

- `class-string`: il valore configurato o `Spatie\Permission\Models\Permission` (righe 20-23).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PERM-MODEL-INV-1 | Senza config il risultato è `Spatie\Permission\Models\Permission`. Prova nel codice: riga 20. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PERM-MODEL-INV-2 | Il valore deve essere una stringa e una classe esistente, altrimenti eccezione Webmozart. Prova nel codice: righe 20-21. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `InvalidArgumentException` (Webmozart Assert) se il valore non è stringa o la classe non esiste.

### Non fa

- Non verifica che la classe estenda `Permission`.


---

## Fonte: `docs/contracts/shield-get-permission-model-action.md`

---
title: "GetPermissionModelAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetPermissionModelAction"
qmd: "GetPermissionModelAction modello permission Filament Shield config permission.models.permission Spatie"
---

# GetPermissionModelAction

Restituisce il FQCN del modello Permission da usare, letto da `config('permission.models.permission')` con default `Spatie\Permission\Models\Permission`. Codice: `app/Actions/Shield/GetPermissionModelAction.php`. Esiste anche una `GetPermissionModelAction` in `app/Actions/` radice: il nome è duplicato, questo contract copre solo la versione Shield.

## Input

- Nessuno.

## Output

- `string`: FQCN del modello Permission.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-PERM-MODEL-INV-1 | Il valore restituito è sempre una stringa. Prova nel codice: `Assert::string()`. Test esistente senza group: nessuno (0 riferimenti per nome classe nei test). | — (non dimostrato) |
| SHIELD-PERM-MODEL-INV-2 | Se la chiave è assente, vale il default Spatie. Prova nel codice: `config(..., Permission::class)`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: sola lettura di configurazione.

## Errori

- `InvalidArgumentException` (webmozart) se la configurazione è presente ma non stringa, incluso `null` esplicito (in quel caso il default di `config()` non interviene).

## Non fa

- Non verifica che la classe esista.
- Chiamante in produzione: `app/Filament/Resources/RoleResource/Pages/EditRole.php:34`.


---

## Fonte: `docs/contracts/shield-utils-action.md`

---
title: "ShieldUtilsAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\ShieldUtilsAction"
qmd: "ShieldUtilsAction utility legacy Filament Shield metodi statici config permessi exclude super admin"
---

# ShieldUtilsAction

Contenitore legacy di una cinquantina di metodi statici che leggono la configurazione di Filament Shield. Il `execute()` d'istanza non fa nulla. Il docblock annuncia la suddivisione in Action granulari (quelle `Resolve*` del modulo). Codice: `app/Actions/Shield/ShieldUtilsAction.php`.

## Input

- Metodi statici con parametri solo per: `doesResourceHaveCustomPermissions(string)`, `getResourcePermissionPrefixes(string)`, `showModelPath(string)`.

## Output

- Valori scalari, array `list<string>` o `void` (gli `enable*`/`disable*`), secondo il metodo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-UTILS-INV-1 | Gli accessi a configurazione usano `Assert::*`: un tipo errato solleva eccezione. Prova nel codice: metodi `get*`/`is*` con `Assert`. Test esistente senza group: `tests/Unit/UserExecuteCoverage50Test.php:404-406` (solo alcuni metodi). | — (non dimostrato) |
| SHIELD-UTILS-INV-2 | `showModelPath()` ritorna `''` se `show_model_path` è disattivo, altrimenti il modello verificato con `classExists`. Prova nel codice: `showModelPath()`. | — (non dimostrato) |
| SHIELD-UTILS-INV-3 | `getResourcePermissionPrefixes()` usa i prefissi della risorsa se implementa `HasShieldPermissions`. Prova nel codice: `getResourcePermissionPrefixes()`. | — (non dimostrato) |

## Effetti collaterali

- `enableGeneralExclude()` / `disableGeneralExclude()`: modificano in memoria la configurazione per la richiesta.
- Nessuna scrittura su disco o database.

## Errori

- `Assert` solleva `InvalidArgumentException` su tipi errati nei metodi che lo usano.

## Non fa

- Non ha logica propria oltre ai metodi statici: è un wrapper di transizione.
- `getExcludedResouces()` contiene un refuso nel nome: è pubblico, usato solo dal test `UserExecuteCoverage50Test.php:419`. Rinominarlo è una modifica da fare a parte.
- `isResourcePublished()` e `roleResourceExists()` duplicano logica delle `Resolve*`.
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/socialite-create-user-action.md`

---
title: "CreateUserAction (Socialite) — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\CreateUserAction"
qmd: "CreateUserAction Socialite crea utente locale da identità OAuth nome cognome email ruoli default"
---

# CreateUserAction (Socialite)

Crea un utente locale a partire dagli attributi dell'identità OAuth, gli assegna i ruoli di default e restituisce l'istanza aggiornata. Codice: `app/Actions/Socialite/CreateUserAction.php`. Il basename `CreateUserAction` esiste anche in `app/Actions/` e in `app/Actions/User/`: questo contract copre solo la versione Socialite.

## Input

- `string $provider`, `SocialiteUserContract $oauthUser`.

## Output

- `UserContract`: l'utente ricaricato con `refresh()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-CREATE-USER-INV-1 | `first_name` riceve il nome completo risolto, non il solo primo nome. Prova nel codice: `execute()`, array di `create()`. Test esistente senza group: nessuno sul valore. | — (non dimostrato) |
| SOCIALITE-CREATE-USER-INV-2 | Il modello creato deve essere `Model` e `UserContract`, altrimenti asserzione fallita. Prova nel codice: `Assert::isInstanceOf`. | — (non dimostrato) |
| SOCIALITE-CREATE-USER-INV-3 | Ruoli assegnati da `SetDefaultRolesBySocialiteUserAction` prima del `refresh()`. Prova nel codice: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Ordine: risoluzione attributi (`GetUserModelAttributesFromSocialiteAction`), INSERT utente, assegnazione ruoli (eventuali INSERT sulla tabella pivot), `refresh()` (SELECT). Nessuna transazione propria: il chiamante `RegisterOauthUserAction` la apre. Nessun evento dell'Action (restano quelli Eloquent).

## Errori

- `AssertionFailedException` (webmozart) se la classe utente non è né `Model` né `UserContract`.
- Errori di database propagati.

## Non fa

- Non cerca utenti esistenti con la stessa email: il controllo è in `ProcessCallbackAction`.
- Il valore di `name`, `last_name` e `email` dipende da `UserNameFieldsResolver` (vedi il suo contract, se presente).
- Test: solo istanziazione in `tests/Unit/Actions/AdditionalActionsTest.php:35-38`.


---

## Fonte: `docs/contracts/socialite-provider.md`

---
title: "Provider Socialite — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "socialite provider pulsanti scope redirect attributi utente contratto"
---

# Provider Socialite

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## GetProviderButtonsAction

`Modules\User\Actions\Socialite\GetProviderButtonsAction`

Dovrebbe restituire i pulsanti di login per i provider. Oggi restituisce sempre una lista vuota. Codice: `app/Actions/Socialite/GetProviderButtonsAction.php`.

### Input

- Nessuno.

### Output

- `array<int, never>`: sempre `[]`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-BUTTONS-INV-1 | Il risultato è sempre vuoto. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:114`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Non genera pulsanti: è un segnaposto. Nessun chiamante in produzione nel perimetro cercato.

## GetProviderRedirectUriAction

`Modules\User\Actions\Socialite\GetProviderRedirectUriAction`

Restituisce l'URI di callback da registrare presso il provider, costruito nella lingua predefinita e non in quella della pagina. Codice: `app/Actions/Socialite/GetProviderRedirectUriAction.php`.

### Input

- `string $provider`.

### Output

- `string`: URL assoluto della rotta `oauth.callback` con il provider.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REDIRECT-URI-INV-1 | L'URI è generato con la lingua predefinita di `LaravelLocalization`. Prova nel codice: `execute()`, `setLocale`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:86-87`. | — (non dimostrato) |
| SOCIALITE-REDIRECT-URI-INV-2 | La lingua corrente è ripristinata anche se `route()` lancia eccezione (`finally`). Prova nel codice: `execute()`, `try/finally`. | — (non dimostrato) |

### Effetti collaterali

Modifica temporanea della locale globale dell'applicazione durante la generazione dell'URL; ripristinata in `finally`.

### Errori

- `RouteNotFoundException` (da `route()`) se `oauth.callback` non esiste: si propaga.

### Non fa

- Non verifica che l'URI sia accettato dal provider.
- Il test `ProviderSettingsActionsTest.php:95` controlla il sorgente della classe con una stringa: copertura fragile.

## GetProviderScopesAction

`Modules\User\Actions\Socialite\GetProviderScopesAction`

Restituisce gli scope OAuth configurati per un provider in `config('services.<provider>.scopes')`. Codice: `app/Actions/Socialite/GetProviderScopesAction.php`.

### Input

- `string $provider`.

### Output

- `array<int, string>`: lista indicizzata; vuota se mancante o non array.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SCOPES-INV-1 | Scalari e `Stringable` sono convertiti in stringa; `null` e altri tipi sono scartati. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:71,79`. | — (non dimostrato) |
| SOCIALITE-SCOPES-INV-2 | Scope mancanti: `[]`. Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Non applica scope di default per provider.
- Nessun chiamante in produzione nel perimetro cercato.

## GetProviderSetupGuideAction

`Modules\User\Actions\Socialite\GetProviderSetupGuideAction`

Prepara i segnaposto del testo di guida `user::auth.provider-setup-guide`: nome del provider, variabili mancanti, console per creare le credenziali, URI da registrare, pagina del back office. Codice: `app/Actions/Socialite/GetProviderSetupGuideAction.php`.

### Input

- `string $provider`, `list<string> $missing` (output di `GetMissingProviderSettingsAction`).

### Output

- `array<string, string>` con le chiavi `provider`, `missing`, `console`, `redirect`, `admin`, `hint`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SETUP-GUIDE-INV-1 | Per Google un redirect con IP, senza dominio o non https è sostituito con `http://localhost[:porta]` e `hint` contiene il testo LAN. Prova nel codice: `execute()`, `isAcceptedByGoogle()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-2 | `provider` è l'etichetta nota o `ucfirst`; `console` è vuota per i provider sconosciuti. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-3 | `admin` è vuoto se la rotta del back office non esiste (`Route::has`). Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno sullo stato. Chiama `GetProviderRedirectUriAction`, che cambia temporaneamente la locale.

### Errori

- `InvalidArgumentException`/`AssertionFailedException` se la traduzione non è stringa.

### Non fa

- Non scrive i file di lingua: il testo vive in `Lang`.
- Il dato sul caso LAN di Google è una regola di dominio: se Google cambia la policy, va aggiornata qui.

## GetMissingProviderSettingsAction

`Modules\User\Actions\Socialite\GetMissingProviderSettingsAction`

Elenca le variabili d'ambiente che mancano, o sono segnaposto, perché un provider OAuth sia utilizzabile. Codice: `app/Actions/Socialite/GetMissingProviderSettingsAction.php`.

### Input

- `string $provider`: chiave di `config/services.php`.

### Output

- `list<string>`: nomi delle variabili da impostare, nell'ordine `CLIENT_ID`, `CLIENT_SECRET`, `REDIRECT_URI` con prefisso del provider in maiuscolo (es. `GOOGLE_CLIENT_ID`). Vuota se il provider è configurato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-MISSING-ENV-INV-1 | Una chiave è "reale" solo se è stringa, non vuota dopo `trim` e non corrisponde al pattern segnaposto. Prova nel codice: `isRealValue()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:27,34,47`. | — (non dimostrato) |
| SOCIALITE-MISSING-ENV-INV-2 | Lista vuota se e solo se tutte e tre le chiavi sono reali. Prova nel codice: `execute()`. Test esistente senza group: `ProviderSettingsActionsTest.php:47`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: sola lettura di config.

### Errori

- Nessuna eccezione. Config assente: tutte le variabili risultano mancanti.

### Non fa

- Non verifica le credenziali presso il provider.
- Il pattern segnaposto (`your-`, `xxx`, `changeme`, ...) è una lista chiusa nel codice.
- Chiamanti in produzione: `ValidateProviderAction`, `IsProviderConfiguredAction`.

## IsProviderConfiguredAction

`Modules\User\Actions\Socialite\IsProviderConfiguredAction`

Dice se un provider OAuth ha tutte le impostazioni reali. Codice: `app/Actions/Socialite/IsProviderConfiguredAction.php`.

### Input

- `string $provider`.

### Output

- `bool`: `true` se `GetMissingProviderSettingsAction` non ritorna variabili mancanti.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-IS-CONFIGURED-INV-1 | `true` se e solo se la lista delle mancanti è vuota. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:65,68`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non verifica le credenziali presso il provider.
- Nessun chiamante in produzione nel perimetro cercato: `ValidateProviderAction` chiama direttamente `GetMissingProviderSettingsAction`.

## GetUserModelAttributesFromSocialiteAction

`Modules\User\Actions\Socialite\GetUserModelAttributesFromSocialiteAction`

Traduce l'identità OAuth in un DTO di attributi per il modello utente, con validazioni esplicite. Codice: `app/Actions/Socialite/GetUserModelAttributesFromSocialiteAction.php`.

### Input

- `string $provider`, `SocialiteUserContract $oauthUser`.

### Output

- `SocialiteUserAttributesData`: `name`, `firstName`, `lastName`, `email`, `provider`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-USER-ATTR-INV-1 | `provider` vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:44`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-2 | Nome o cognome non stringa: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-3 | Email non stringa o vuota: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-4 | `firstName` coincide con `name` (nome completo), non con il primo nome. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:28` (riferimento). | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `InvalidArgumentException` e `RuntimeException` come indicato sopra.

### Non fa

- Il controllo `if ($nameFieldsResolver === null)` non può essere vero: `app()` non restituisce null. È codice morto.
- Risolve i nomi con `Utils/UserNameFieldsResolver`, che duplica la logica di `GetUserNameFieldsFromSocialiteAction`.

## GetUserNameFieldsFromSocialiteAction

`Modules\User\Actions\Socialite\GetUserNameFieldsFromSocialiteAction`

Nome file storico: la classe si chiamava `ResolveUserNameFieldsFromSocialiteAction` e il docblock di `GetUserNameFieldsFromSocialiteAction` cita ancora `docs/contracts/socialite-provider.md`.

Ricava nome e cognome da un'identità OAuth, con tre fonti in ordine: attributo `name`, campo `name` dei dati grezzi, parte locale dell'email. Codice: `app/Actions/Socialite/GetUserNameFieldsFromSocialiteAction.php`.

### Input

- `Laravel\Socialite\Contracts\User $oauthUser`.

### Output

- `SocialiteNameFieldsData`: `name`, `firstName` (uguale a `name`), `lastName`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-NAME-FIELDS-INV-1 | Il nome viene dall'attributo `name` se produce un risultato non vuoto. Prova nel codice: `determineNameField()`. Test esistente senza group: `tests/Unit/Actions/Socialite/GetUserNameFieldsFromSocialiteActionTest.php:24,32,40`. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-2 | Il campo grezzo `name` è scartato se sembra un'email. Prova nel codice: `determineNameField()`, `FILTER_VALIDATE_EMAIL`. Test esistente senza group: stesso file. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-3 | Senza altre fonti, si usa la parte locale dell'email in formato titolo. Prova nel codice: `analyzeEmailForNameSection()`. Test esistente senza group: stesso file. | — (non dimostrato) |

### Effetti collaterali

Nessuno. Legge i dati grezzi con reflection (`getRaw()` o proprietà `user`).

### Errori

- Nessuna eccezione propria. Gli errori di reflection non sono catturati in questa classe.

### Non fa

- Nessun chiamante in produzione nel perimetro cercato: il flusso reale usa `Utils/UserNameFieldsResolver`, che contiene la stessa logica.
- Due implementazioni della stessa regola: candidata alla rimozione in una story dedicata.


---

## Fonte: `docs/contracts/store-intended-url-action.md`

---
title: "StoreIntendedUrlAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\StoreIntendedUrlAction"
qmd: "StoreIntendedUrlAction url.intended redirect login CMT-022 percorso interno open redirect commento accedi"
---

# StoreIntendedUrlAction

Ricorda la pagina a cui tornare dopo il login, per gli ospiti che non passano dal middleware `auth` (CMT-022). Codice: `app/Actions/Auth/StoreIntendedUrlAction.php:19-41`.

## Input

- `mixed $target`: atteso un percorso interno, per esempio `/it/blog/...` (`execute`, riga 23).

## Output

- `bool`: `true` se `url.intended` è stato scritto, `false` altrimenti (righe 25-31).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STORE-INTENDED-INV-1 | Sono accettati solo stringhe che iniziano con un singolo `/`, senza `\` e senza spazi o caratteri di controllo. Prova nel codice: righe 25, 34-40. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| STORE-INTENDED-INV-2 | Un input rifiutato non tocca la sessione. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| STORE-INTENDED-INV-3 | Il valore salvato è `url($target)`, cioè assoluto sull'host della richiesta. Prova nel codice: riga 29. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Solo scrittura di sessione (`url.intended`). Nessun database, nessun evento.

## Errori

- Nessuna eccezione: l'input non valido produce `false`.

## Non fa

- Non verifica che il percorso esista come rotta.
- Usa `url()`, che prende l'host dalla richiesta: è la stessa fonte che `BuildPasswordResetUrlAction` evita per SEC-007. Il rischio qui è basso perché il valore resta nella sessione dello stesso utente, ma la scelta è incoerente con quella motivazione (dubbio aperto).


---

## Fonte: `docs/contracts/teamcontract.md`

---
title: "TeamContract"
type: concept
tags: [teamcontract]
created: 2026-07-14
updated: 2026-07-14
qmd: "teamcontract teamcontract"
issues: []
discussions: []
related:
  - "./hasteamsandusercontract.md"
---

# TeamContract

L'interfaccia `TeamContract` definisce il contratto per i team nel sistema.

## Metodi

### Gestione Utenti

- `users(): BelongsToMany<Model&UserContract>` - Ottiene tutti gli utenti che appartengono al team
- `owner(): BelongsTo` - Ottiene il proprietario del team
- `hasUser(UserContract $user): bool` - Verifica se un utente appartiene al team
- `addUser(UserContract $user, ?string $role = null): void` - Aggiunge un utente al team
- `removeUser(UserContract $user): void` - Rimuove un utente dal team
- `allUsers(): Collection<int, Model&UserContract>` - Ottiene tutti gli utenti del team, incluso il proprietario
- `members(): Collection<int, Model&UserContract>` - Ottiene tutti i membri del team
- `hasUserWithEmail(string $email): bool` - Verifica se il team ha un utente con l'email specificata

### Gestione Permessi

- `getPermissionsFor(UserContract $user): array<string, bool>` - Ottiene i permessi per un utente specifico
- `userHasPermission(UserContract $user, string $permission): bool` - Verifica se un utente ha un permesso specifico

### Gestione Inviti

- `teamInvitations(): HasMany<TeamInvitation>` - Ottiene gli inviti pendenti per il team

### Altre Operazioni

- `purge(): void` - Elimina tutte le risorse del team
- `fresh($with = []): ?static` - Ricarica un'istanza fresca del modello dal database

## Note Importanti

- L'interfaccia estende `ModelContract`
- Richiede che la classe che la implementa estenda `Model` (`@phpstan-require-extends Model`)
- Gestisce sia gli utenti che i permessi del team
- Supporta il concetto di ruoli e permessi granulari

## Collegamenti Correlati

- [[ModelContract]]
- [[UserContract]]
- [[TeamInvitation]]
- [[Team]]
- [[User]]


---

## Fonte: `docs/contracts/update-user-action.md`

---
title: "UpdateUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\UpdateUserAction"
qmd: "UpdateUserAction aggiornamento utente transazione email univoca password hash campi esclusi rollback log"
---

# UpdateUserAction

Aggiorna un utente dentro una transazione: esclude i campi di sistema, gestisce password ed email, valida l'unicità dell'email e rilegge il modello. Codice: `app/Actions/User/UpdateUserAction.php:15-161`.

## Input

- `Model $user`: utente da aggiornare (`execute`, riga 28).
- `array<string, mixed> $data`: campi da aggiornare.

## Output

- `Model`: l'utente riletto con `fresh()` dopo il commit (righe 59-64).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPDATE-USER-INV-1 | Non si aggiornano `id`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`. Prova nel codice: righe 87-95. Test esistente senza group: `tests/Unit/Actions/User/UpdateUserActionTest.php`, `tests/Unit/Actions/AdditionalActionsTest.php` (riferimenti alla classe). | — (non dimostrato) |
| UPDATE-USER-INV-2 | Una password vuota non cambia la password; una non vuota è salvata come hash. Prova nel codice: righe 98-107. Test esistente senza group: come sopra. | — (non dimostrato) |
| UPDATE-USER-INV-3 | L'email è salvata in minuscolo e non può coincidere con quella di un altro utente; altrimenti `ValidationException` sulla chiave `email`. Prova nel codice: righe 110-113, 127-138. Test esistente senza group: come sopra. | — (non dimostrato) |
| UPDATE-USER-INV-4 | Un'eccezione dopo l'avvio della transazione fa rollback e viene rilanciata. Prova nel codice: righe 36-75. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Nell'ordine: `beginTransaction`, `fill` + `save()` (eventi Eloquent), hook `afterUpdate` (vuoto di default), `commit`, log info con i nomi dei campi aggiornati, `fresh()`. In caso di errore: `rollBack`, log di errore, rilancio.

## Errori

- `ValidationException` se l'email è già usata da un altro utente (anche questa finisce nel log di errore, vedi Non fa).
- `\Exception` rilanciata dopo il rollback.

## Non fa

- Il log di errore (righe 68-72) include `$updateData`, che contiene la password già hashata e l'email in chiaro: dato sensibile in log. Da correggere (dubbio di sicurezza ad alta priorità).
- Il controllo di unicità email è applicativo: senza un vincolo UNIQUE a database due richieste concorrenti possono passare entrambe.
- Non intercetta `\Error`, solo `\Exception`.


---

## Fonte: `docs/contracts/upsert-user-from-digital-identity-action.md`

---
title: "Contratto — UpsertUserFromDigitalIdentityAction"
type: contract
action: "Modules\User\Actions\Auth\UpsertUserFromDigitalIdentityAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, spid, cie, identita-digitale, dati-personali]
---

# UpsertUserFromDigitalIdentityAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0005](decisions-01.md).
Sorgente: `app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php`. I chiamanti
sono i controller di identità digitale del tema o dell'applicazione host, per
esempio un controller SPID o CIE. Dati personali: codice fiscale, nome,
cognome, email.

## Input

- `string $authMethod`: solo `spid` o `cie` (`HasVerifiedIdentityAction::TRUSTED_IDENTITY_METHODS`).
- `array $attributes`: chiavi usate `fiscal_code` (obbligatoria), `name`, `surname`, `email`; le altre si ignorano.
- `bool $emailVerified`: l'IdP garantisce l'email.
- `?string $identityProvider`: nome dell'IdP; se assente vale `$authMethod`.

## Output

- Il modello utente di progetto (`XotData::make()->getUserClass()`, `UserContract&Model`), creato o aggiornato e salvato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-SPID-UPSERT-INV-1 | Un metodo diverso da `spid`/`cie` è rifiutato prima di ogni lettura o scrittura (riga 37). | `USER-SPID-UPSERT-INV-1` |
| USER-SPID-UPSERT-INV-2 | Il codice fiscale è normalizzato (trim, maiuscolo, prefisso `TINIT-` tolto) e deve rispettare `^[A-Z0-9]{11,16}$`; altrimenti eccezione prima di ogni scrittura (righe 39, 92-104). | `USER-SPID-UPSERT-INV-2` |
| USER-SPID-UPSERT-INV-3 | Lo stesso codice fiscale ritrova sempre lo stesso utente: mai un secondo record (ricerca per `fiscal_code`, riga 48; la colonna è `unique`, migrazione `2026_11_11_000001`). | `USER-SPID-UPSERT-INV-3` |
| USER-SPID-UPSERT-INV-4 | Senza utente per codice fiscale, un account esistente si collega per email quando l'IdP dichiara quell'email verificata (righe 49-51); l'email diventa verificata (righe 72-76). | `USER-SPID-UPSERT-INV-4` |
| USER-SPID-UPSERT-INV-5 | Un'email non verificata non viene mai salvata: il nuovo utente riceve `<metodo>.<cf minuscolo>@noemail.local` con `email_verified_at` null (righe 80-81). | `USER-SPID-UPSERT-INV-5` |
| USER-SPID-UPSERT-INV-6 | Un'email non verificata non collega mai un account esistente (la ricerca per email avviene solo se `$verifiedEmail !== null`, riga 49). | — (non dimostrato: nessun test copre il ramo negativo) |

I casi che scrivono su `users` (INV-3, INV-4, INV-5) stanno in `tests/Feature/Auth/DigitalIdentityUserUpsertTest.php` e richiedono un database di
test migrato con le colonne `fiscal_code`, `auth_method`, `identity_provider`; INV-1 e INV-2 non scrivono e girano senza colonne.

## Effetti collaterali

1. Letture su `users`: per `fiscal_code`, poi (solo con email verificata) per `email`.
2. Una sola scrittura: `forceFill($data)->save()` (riga 77 se l'utente esiste, 83 se è nuovo) con `fiscal_code`, `auth_method`, `identity_provider`,
   `last_login_at = now()` e, se presenti, `first_name`, `last_name`, `name`; `email`/`email_verified_at` solo come da INV-4/INV-5.
3. Nessuna transazione esplicita, nessuna coda, nessuna email. Gli eventi Eloquent e gli observer del modello utente scattano come per ogni `save()`.

## Errori

- `Webmozart\Assert\InvalidArgumentException`: metodo non ammesso (INV-1), codice fiscale assente o malformato (INV-2).
- Errori del database (vincolo `unique` su `fiscal_code` o `email`, colonne mancanti) risalgono al chiamante.

## Non fa

- Non autentica l'utente né apre la sessione: lo fa il controller del tema che la chiama.
- Non assegna ruoli né team.
- Non salva altri attributi SAML/OIDC (data di nascita, indirizzo, telefono): minimizzazione dei dati personali.
- Non verifica la firma della risposta dell'IdP: i dati arrivano già validati dal controller.
- Non rende «verificata» l'email segnaposto: l'identità è garantita da [HasVerifiedIdentityAction](contracts-01.md), non da `email_verified_at`.

## Limiti noti

- Limite noto: se l'utente è trovato per email verificata (INV-4) e ha già un `fiscal_code` diverso, `forceFill` (riga 77) lo sovrascrive col nuovo
  codice fiscale: un secondo cittadino che l'IdP dichiara con la stessa email verificata prende l'account del primo. Nessun test copre il caso.
  Difetto da decidere con un umano (rifiutare il collegamento se `fiscal_code` è già valorizzato e diverso).
- Il legacy non è modello per codice nuovo (ADR 0012 di Xot).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/user-create-user-action.md`

---
title: "User/CreateUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\CreateUserAction"
qmd: "User CreateUserAction creazione utente nome fallback first_name last_name email localpart users name NOT NULL"
---

# User/CreateUserAction

Crea un utente dal form di registrazione, riempiendo il campo `name` quando manca (NOT NULL senza default). Codice: `app/Actions/User/CreateUserAction.php:10-36`.

Nota: esiste anche una `CreateUserAction` nella radice di `Actions/` con altro contratto. Questo file prende il prefisso `user-` per evitare la collisione di nome.

## Input

- `array<string, mixed> $data` (`execute`, riga 19). Chiavi lette per il fallback: `name`, `first_name`, `last_name`, `email`.

## Output

- `User` creato con `User::create` (righe 33-35).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-CREATE-INV-1 | Se `name` manca o è vuoto: nome = `first_name last_name` (trim); se vuoto, la parte prima di `@` dell'email; se anche quella manca, l'email intera. Prova nel codice: righe 23-30. Test esistente senza group: `tests/Unit/Actions/User/CreateUserActionTest.php` (riferimento per nome, non verificato per singolo caso). | — (non dimostrato) |
| USER-CREATE-INV-2 | Un `name` non vuoto fornito è mantenuto invariato. Prova nel codice: riga 23. Test esistente senza group: come sopra. | — (non dimostrato) |
| USER-CREATE-INV-3 | L'Action non cifra la password né valida l'email: sono responsabilità del chiamante. Prova nel codice: righe 33-35. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Un INSERT in `users` tramite `User::create`. Nessuna transazione, nessuna mail, nessun evento esplicito.

## Errori

- Nessuna gestione esplicita: errori di validazione del database si propagano.

## Non fa

- Non hash della password: se il modello non ha un cast o un mutator che la cifra, la password resta in chiaro (non verificato nel modello `User`).
- Se l'email non contiene `@` il nome diventa l'email intera (riga 29).


---

## Fonte: `docs/contracts/validate-provider-action.md`

---
title: "ValidateProviderAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\ValidateProviderAction"
qmd: "ValidateProviderAction valida provider OAuth configurato eccezione ProviderNotConfigured client_id secret redirect"
---

# ValidateProviderAction

Si assicura che il provider OAuth sia configurato, altrimenti lancia `ProviderNotConfigured`. Codice: `app/Actions/Socialite/ValidateProviderAction.php`.

## Input

- `string $provider`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-VALIDATE-PROVIDER-INV-1 | Con variabili mancanti o segnaposto: `ProviderNotConfigured` con provider e elenco. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:93`. | — (non dimostrato) |
| SOCIALITE-VALIDATE-PROVIDER-INV-2 | Provider configurato: nessuna eccezione. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteUtilityActionsTest.php:88`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- `Modules\User\Exceptions\ProviderNotConfigured`.

## Non fa

- Non verifica le credenziali presso il provider: solo la presenza e la forma dei valori.
- Chiamanti in produzione: `ProcessCallbackAction` e `app/Http/Controllers/Socialite/RedirectToProviderController.php`.


---

## Fonte: `docs/contracts/verify-otp-hash-action.md`

---
title: "VerifyOtpHashAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Otp\\VerifyOtpHashAction"
qmd: "VerifyOtpHashAction verifica OTP confronto hash check Illuminate"
---

# VerifyOtpHashAction

Verifica che un valore OTP in chiaro corrisponda all'hash salvato. Codice: `app/Actions/Otp/VerifyOtpHashAction.php:10-21`.

## Input

- `string $value`: valore inserito dall'utente.
- `string $hashedValue`: hash salvato (`execute`, riga 18).

## Output

- `bool`: esito di `check()` dell'hasher iniettato (riga 20).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| VERIFY-OTP-INV-1 | Il risultato è esattamente `check()` dell'hasher Illuminate. Prova nel codice: riga 20. Test esistente senza group: `tests/Unit/Actions/Otp/OtpHashActionsTest.php` (riferimento alla classe). | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna gestione esplicita.

## Non fa

- Non gestisce la scadenza (`password_expires_at`) né i tentativi errati.
