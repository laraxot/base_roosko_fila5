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
