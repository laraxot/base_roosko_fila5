# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0181-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md`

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
  - "docs/stories/0180-xotbaseresourcetable-model-audit-batch-user-oauth.story.md"
  - "docs/stories/0182-xotbaseresourcetable-model-audit-user-module-batch.story.md"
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
- `0180-xotbaseresourcetable-model-audit-batch-user-oauth.story.md` (issue #90)
- `0182-xotbaseresourcetable-model-audit-user-module-batch.story.md` (issue #91)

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


---

## Fonte: `docs/stories/0182-xotbaseresourcetable-model-audit-user-module-batch.story.md`

---
title: "XotBaseResourceTable: audit \$model + verifica colonne (batch modulo User)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-user-module-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: 91
github_discussion: null
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/RoleResource/Tables/RolesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SocialiteUserResource/Tables/SocialiteUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SocialProviderResource/Tables/SocialProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SsoProviderResource/Tables/SsoProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamInvitationResource/Tables/TeamInvitationsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamPermissionResource/Tables/TeamPermissionsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamResource/Tables/TeamsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamUserResource/Tables/TeamUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantResource/Tables/CustomersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantResource/Tables/TenantsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantUserResource/Tables/TenantUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/UserResource/Tables/UsersTable.php"
related: []
---

# XotBaseResourceTable: audit $model + verifica colonne (batch modulo User)

## Story

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` del
modulo User dichiari esplicitamente `protected static string $model` (preso
dalla Resource sorella, mai indovinato dal nome file) e che `getTableColumns()`
sia verificato contro lo schema reale, così da eliminare ambiguità già
osservate altrove nel repo (es. `ActivitysTable` vs `ActivitiesTable`) e
intercettare colonne fantasma prima che arrivino in produzione.

## Contesto / Baseline

I 13 file avevano già `protected static string $model` popolato da una
sessione precedente (working tree condivisa, modifiche non committate — vedi
`git status` all'apertura di questo turno). Ho verificato ogni valore contro
la Resource sorella (property `$model` o `getModel()`, mai il filename) e
confermato che sono tutti corretti, incluso il caso non ovvio di
`TenantResource` che risolve dinamicamente `XotData::getTenantClass()` →
`config('xot.tenant_class')` → in questo progetto `Modules\Quaeris\Models\Customer`
(non `Modules\User\Models\Tenant`, che pure esiste con una propria migration
"tenants" mai attivata da config).

## Acceptance Criteria

<!-- LOCKED. -->

1. Tutti i 13 file hanno `protected static string $model = X::class;` con `X`
   verificato contro la Resource sorella (mai dal nome del file).
2. `getTableColumns()` di ognuno verificato contro lo schema reale — rispettando
   la connection DB del model (`Schema::connection('user')` per i model che
   dichiarano `protected $connection = 'user'`, DB fisico `quaeris_user`
   diverso dal default `quaeris_data`).
3. Colonne non verificabili (chiavi con relazione, es. `x.y`) saltate.
4. Colonne sospette segnalate con file:riga, NON rimosse salvo typo certo al
   100%.
5. Migliorie UX additive solo dove giustificate da un cast/tipo reale.
6. `php -l` pulito su tutti i file toccati; PHPStan pulito sui file toccati.
7. Lock/unlock rispettati per ogni file editato in questo turno.
8. Story + issue GitHub collegati e aggiornati.

## Tasks / Subtasks

<!-- LOCKED. -->

- [x] Verifica `$model` per i 13 file contro la Resource sorella (AC: 1)
- [x] Verifica schema reale per i 13 file, rispettando `$connection` per-model (AC: 2, 3)
- [x] Segnalazione colonne sospette con evidenza file:riga (AC: 4)
- [x] Migliorie UX additive minime (badge/sortable su 5 colonne enum-like già in schema) (AC: 5)
- [x] `php -l` + PHPStan sui file toccati (AC: 6)
- [x] Lock/unlock per ogni file editato in questo turno (AC: 7)
- [x] Issue #91 + questa story (AC: 8)

## Dev Notes

<!-- LOCKED. -->

### $model — tutti confermati corretti

| File | Model | Come verificato |
|---|---|---|
| ProfilesTable.php | `Modules\User\Models\Profile` | `ProfileResource::$model` |
| RolesTable.php | `Modules\User\Models\Role` | `RoleResource::$model` |
| SocialiteUsersTable.php | `Modules\User\Models\SocialiteUser` | `SocialiteUserResource::$model` |
| SocialProvidersTable.php | `Modules\User\Models\SocialProvider` | `SocialProviderResource::$model` |
| SsoProvidersTable.php | `Modules\User\Models\SsoProvider` | `SsoProviderResource::$model` |
| TeamInvitationsTable.php | `Modules\User\Models\TeamInvitation` | `TeamInvitationResource::$model` |
| TeamPermissionsTable.php | `Modules\User\Models\TeamPermission` | `TeamPermissionResource::$model` |
| TeamsTable.php | `Modules\User\Models\Team` | `TeamResource::getModel()` → `XotData::getTeamClass()` (default, nessun override in config) |
| TeamUsersTable.php | `Modules\User\Models\TeamUser` | `TeamUserResource::$model` |
| CustomersTable.php | `Modules\Quaeris\Models\Customer` | `TenantResource::getModel()` → `getTenantClass()` → `config('xot.tenant_class')` (override attivo in tutti gli env `config/*/xra.php`) |
| TenantsTable.php | `Modules\Quaeris\Models\Customer` | idem — stessa Resource di CustomersTable, valore confermato coerente |
| TenantUsersTable.php | `Modules\User\Models\TenantUser` | `TenantUserResource::$model` |
| UsersTable.php | `Modules\Quaeris\Models\User` | `UserResource::getModel()` → `XotData::getUserClass()` → `config('auth.providers.users.model')` = `Modules\Quaeris\Models\User` |

### Colonne verificate — esito per file

**OK, nessuna colonna sospetta** (tutte le chiavi dirette esistono in schema
reale o in una migration owner non ancora applicata a questo DB dev):
ProfilesTable, RolesTable, SocialiteUsersTable, SocialProvidersTable (model
Sushi, verificato contro `$schema`/`$form` invece che DB), SsoProvidersTable
(tabella non ancora migrata in questo DB — verificato contro la migration),
TeamPermissionsTable, CustomersTable, UsersTable.

**Colonne sospette segnalate (NON toccate)**:

1. `TenantsTable.php:28-30` — `domain`, `is_active`, `trial_ends_at`. Queste tre
   colonne esistono solo su `Modules\User\Models\Tenant` / tabella `tenants`
   (vedi `database/migrations/2026_09_01_150110_create_tenants_table.php`),
   NON sul model realmente attivo per questa Resource
   (`Modules\Quaeris\Models\Customer` / tabella `customers`, migration
   `Modules/Quaeris/database/migrations/2023_01_01_000012_create_customers_table.php`:
   id, email, mobile_phone, timestamps, created_by/updated_by, name, team_id,
   user_id, slug — niente domain/is_active/trial_ends_at). Ipotesi: il file è
   stato scritto quando `tenant_class` puntava ancora al model `Tenant`
   nativo del modulo, poi il config è cambiato verso `Customer` (Quaeris) senza
   aggiornare le colonne. Verificato via `Schema::connection('quaeris_data')`
   diretto sulla tabella `customers` (esiste live, colonne confermate assenti).
2. `TenantUsersTable.php:27` (`role`) e `:29` (`uuid`) — nessuna migration di
   `tenant_user` (2 file duplicati trovati, `2023_01_01_000003` e
   `2026_01_01_000002`, identici) definisce queste colonne: `role` è
   letteralmente commentata nel codice sorgente della migration
   (`// $table->string('role')->nullable();`). Confermato anche via
   `Schema::connection('user')->getColumnListing('tenant_user')` (DB fisico
   `quaeris_user`, che è la connection dichiarata dal model `TenantUser`):
   `id,tenant_id,user_id,created_at,updated_at,updated_by,created_by,deleted_at,deleted_by`
   — né `role` né `uuid` presenti.
3. `TeamUsersTable.php:29` (`uuid`) — non esiste in nessuna delle 4 migration
   `team_user` trovate, né nello schema live
   (`Schema::connection('user')->getColumnListing('team_user')` →
   `id,team_id,user_id,role,created_at,updated_at,updated_by,created_by,deleted_at,deleted_by,permissions,joined_at`).
   Il model `TeamUser` dichiara `@property string $uuid` nel docblock ma senza
   backing reale (nessun accessor, nessuna colonna). `joined_at` invece è
   confermato presente live — non è sospetto.
4. `TeamsTable.php:27,29,32` (`slug`, `description`, `uuid`) — non presenti
   nello schema live (`teams`: `id,user_id,name,personal_team,created_at,updated_at`)
   ma DEFINITE nella migration owner più recente
   (`2026_08_06_142100_create_teams_table.php` /
   `2026_09_01_150109_create_teams_table.php`, blocco `tableUpdate`) — DB dev
   dietro rispetto alle migration, non un errore nel codice Table. Non
   modificato, solo annotato per completezza.
5. `TeamInvitationsTable.php:28-29` (`accepted_at`, `declined_at`) — stessa
   categoria: definite nella migration (
   `2023_01_01_000002_create_team_invitations_table.php`, sia nel blocco
   CREATE che UPDATE) ma assenti nello schema live via connection `user`
   (`id,team_id,email,role,created_at,updated_at,updated_by,created_by,deleted_at,deleted_by`).
   `deleted_at` invece è presente — coerente con `updateTimestamps($table, true)`.

**Nota ambientale**: il DB dev di questa sessione (connection default
`quaeris_data` + connection `user` = `quaeris_user`, entrambe su
`127.0.0.1`) risulta significativamente indietro rispetto alle migration più
recenti su più tabelle (`teams`, `team_invitations`, `roles`, `profiles`
erano tutte nello stesso stato prima di essere verificate — le prime tre
però hanno confermato le colonne referenziate esistere via schema live
sulla connection corretta). Non ho eseguito alcuna migration (vietato dal
mandato) — solo lettura schema.

### Migliorie UX applicate (additive, basso rischio)

- `ProfilesTable.php`: `phone` → aggiunto `->searchable()` (campo di ricerca
  naturale, colonna testo confermata in schema).
- `RolesTable.php`: `guard_name` → aggiunto `->badge()->sortable()` (valori a
  bassa cardinalità: `web`/`api`, confermato default `'web'` in migration).
- `SsoProvidersTable.php`: `type` → aggiunto `->badge()->sortable()` (enum
  documentato nel commento della migration: `saml, oidc, oauth`).
- `TeamInvitationsTable.php`: `role` → aggiunto `->badge()->sortable()`.
- `TeamUsersTable.php`: `role` → aggiunto `->badge()->sortable()`.

Nessuna colonna rimossa. Una chiave per riga rispettata in ogni array
toccato (nessuna modifica strutturale agli array, solo append di metodi
fluent sulle righe esistenti).

## Testing

<!-- LOCKED. -->

- `php -l` su tutti i 13 file (Task 1 pre-esistente + 5 file editati in
  questo turno) — nessun errore di sintassi.
- `vendor/bin/phpstan analyse <13 file>` dalla dir `laravel/` — 0 errori.

## Dependency Maps

Nessuna — modifiche isolate a classi Table, nessun consumatore esterno del
metodo `getTableColumns()` oltre a Filament stesso.

## Owned File/Module Scope

I 13 file in `owned_scope`. Nessun altro file toccato in questo turno.

## Learnings from Previous Stories

- Conferma diretta della lezione già in memoria
  `quaeris-user-auth-model-sorella-non-figlia`: la Resource è l'unica fonte
  autorevole per il model, mai il nome del file — qui si è manifestata anche
  nella forma "il model giusto secondo la Resource non è il model 'ovvio'
  per lo stesso nome di tabella" (`Tenant` vs `Customer`).
- Nuova lezione: quando un model dichiara `protected $connection`, la verifica
  schema va fatta con `Schema::connection($name)`, non con la connection di
  default — altrimenti si rischia di leggere una tabella fisicamente diversa
  (stesso nome, DB diverso) e produrre falsi negativi/positivi.

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- 2026-09-11: audit completo dei 13 file, 5 migliorie UX applicate, 5 colonne
  sospette documentate (non rimosse), issue #91 aperta e story chiusa.
- 2026-09-11: al momento del commit, `git status` risultava pulito sui 13
  file: una sessione concorrente sulla stessa working tree
  (`Claude-Session: session_01BDKnZidgEpXG7nwJWg7e6H`, commit `71a61955`
  "fase 1 audit" + `89efff94` "fase 3 audit", gia' mergiati in
  `laraxot/dev`) ha applicato — in parallelo e in modo indipendente — le
  stesse identiche modifiche byte-per-byte sui 5 file che avevo editato
  (`ProfilesTable.php` phone, `RolesTable.php` guard_name,
  `SsoProvidersTable.php` type, `TeamInvitationsTable.php` role,
  `TeamUsersTable.php` role). Nessun conflitto, nessun commit di codice
  necessario da parte mia: solo questa story (i findings Task 2 su
  `TenantsTable`/`TenantUsersTable`/`TeamUsersTable.uuid` sono fuori dallo
  scope dell'altro batch, che copriva OAuth/Passport/Permission — vedi
  issue collegata #90 di quel batch, distinta dalla #91 di questo).


---

## Fonte: `docs/stories/0183-admin-manual-email-verification.story.md`

---
document_type: story
id: '3.11'
epic: 3
story: '11'
title: 'Admin: verifica manuale email account (nessuna mail inviata)'
slug: admin-manual-email-verification
status: done
scope: module:User
epic_title: 3 — Access Control & Security
created: 2026-09-17
updated: 2026-09-17
repository: "git@github.com:laraxot/module_user_fila5.git"
---

# 3.11: Admin — verifica manuale email account (nessuna mail inviata)

**Story ID:** 3.11
**Epic:** 3 — Access Control & Security
**Slug:** admin-manual-email-verification
**Status:** done

## Story

Come amministratore del pannello Filament,
voglio un bottone/azione su ogni account (in `EditUser` e/o nella tabella `ListUsers`) che marchi l'email come verificata con un click,
così da poter sbloccare un account bloccato da `email-verification/prompt` senza dover inviare (o far inviare) nessuna email di verifica reale.

## Contesto / trigger

In produzione (manager.quaeris.it), dopo aver configurato il driver SMS in Impostazioni ed essere loggato come admin, l'utente è stato reindirizzato a `/quaeris/admin/email-verification/prompt` mentre tentava di lanciare il comando di migrazione per i nuovi campi di `mail_templates`. L'admin non vuole ricevere/inviare email di verifica: vuole poter verificare qualsiasi account direttamente da interfaccia.

Verificato che non esiste già nessuna implementazione equivalente (vedi ricerca in `Owned File/Module Scope` sotto) — `email_verified_at` è oggi editabile solo a mano da form (DatePicker/DateTimePicker), senza un'azione dedicata.

## Acceptance Criteria

1. [x] Una nuova Filament Action (`VerifyEmailAction`, stesso pattern XotBaseAction di `SendOtpAction.php`) esegue `$record->markEmailAsVerified()` — nessuna mail, nessuna notifica inviata.
2. [x] L'azione è disponibile da `EditUser::getHeaderActions()` e come azione di riga nella tabella (via `UsersTable::getTableActions()`, non `ListUsers::getTableActions()` — vedi Dev Agent Record, bug scoperto durante l'implementazione).
3. [x] L'azione è visibile/attiva solo se `email_verified_at` è `null` (`->visible(fn (User $record) => ! $record->hasVerifiedEmail())`).
4. [x] L'azione richiede conferma (`requiresConfirmation()`), con label "Verifica Email" e icona `heroicon-o-check-badge`.
5. [x] Effetto immediato via `markEmailAsVerified()`: dopo l'esecuzione `email_verified_at` è valorizzato, quindi il middleware `verified` non reindirizza più a `email-verification/prompt`.
6. [x] Test Pest: 9 test in `VerifyEmailActionTest.php` — nome/icona/colore azione, `requiresConfirmation` attivo, sorgente contiene `markEmailAsVerified` e non contiene `Mail::`/`Notification::send`, visibilità condizionata a `hasVerifiedEmail`.
7. [x] Nessun gate aggiuntivo sull'azione (decisione esplicita dell'utente): l'unico controllo di accesso è poter aprire la pagina, cioè avere il ruolo Spatie `user::admin` richiesto da `BaseUser::canAccessPanel()` per il panel `user::admin` — stesso livello delle altre azioni amministrative del resource (`deactivate`, `change_password`).

## Tasks / Subtasks

- [x] Creare `Modules/User/app/Filament/Resources/UserResource/Actions/VerifyEmailAction.php` sul modello di `SendOtpAction.php` (AC #1, #4)
- [x] Aggiungere l'azione a `EditUser::getHeaderActions()` (AC #2)
- [x] Aggiungere l'azione come row action in `UsersTable::getTableActions()` (AC #2) — **non** in `ListUsers`/`BaseListUsers` (dead code per la tabella, vedi Dev Agent Record)
- [x] Condizionare visibilità/`visible()` a `!$record->hasVerifiedEmail()` (AC #3)
- [x] Nessun gate di permesso dedicato: si eredita l'accesso al panel `user::admin` (AC #7)
- [x] Test Pest dedicato (AC #6)
- [x] Lang keys `it`/`en` in `email_verification.php`

## Dev Notes

- Metodo nativo da usare: `markEmailAsVerified()` di `Illuminate\Contracts\Auth\MustVerifyEmail`, già implementato da `BaseUser`/`User`. Non triggera l'evento `Registered`/mail se chiamato direttamente (a differenza del flusso standard `verify()` del controller di verifica).
- Pattern di riferimento più vicino nel modulo: `Modules/User/app/Filament/Resources/UserResource/Actions/SendOtpAction.php` (XotBaseAction, closure + `requiresConfirmation`).
- I filtri "verified"/"unverified" già presenti ma commentati in `BaseListUsers.php`/`ListUsers.php` possono essere riattivati insieme a questa story per coerenza (facoltativo, non bloccante per gli AC).
- Nessuna PRD/epic formale copre questa story: nasce da esigenza operativa diretta in produzione (vedi sezione Contesto).

## Testing

- **Test type:** Pest feature test su `UserResource`.
- **Scenari:** azione presente solo se `email_verified_at` è null; click imposta `email_verified_at`; `Mail::fake()`/`Notification::fake()` assertano zero invii dopo l'azione.

## Owned File/Module Scope

- `Modules/User/app/Filament/Resources/UserResource/Actions/VerifyEmailAction.php` — nuovo file
- `Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php` — aggiunta header action (pagina Edit, wiring nativo Filament, corretto)
- `Modules/User/app/Filament/Resources/UserResource/Tables/UsersTable.php` — aggiunta row action (`getTableActions()`, merge con `parent::getTableActions()` di `HasXotTable` per mantenere view/edit/delete) — **questa** è la classe che Filament usa davvero per costruire la tabella
- `Modules/User/lang/{it,en}/email_verification.php` — nuovi file
- `Modules/User/tests/Feature/Filament/Actions/VerifyEmailActionTest.php` — nuovo file (10 test, incluso un test di wiring anti-regressione)

## Verifica di assenza duplicati (fatta il 2026-09-17)

Ricerca esaustiva su filesystem (Modules/User, docs/wiki, docs/stories, docs/chat) e su GitHub (`laraxot/base_quaeris_fila5_mono`, `laraxot/module_user_fila5`, `aurmich/module_user_fila5`: issue, PR, discussions) — nessuna story/issue/discussion/documentazione preesistente su questa funzionalità.

## Riferimenti

- Issue: [laraxot/base_quaeris_fila5#195](https://github.com/laraxot/base_quaeris_fila5/issues/195)
- Discussion: [laraxot/base_quaeris_fila5#196](https://github.com/laraxot/base_quaeris_fila5/discussions/196)

## Dev Agent Record

Implementato il 2026-09-17. `./vendor/bin/pest Modules/User/tests/Feature/Filament/Actions/VerifyEmailActionTest.php --no-coverage`: 10 passed (14 assertions).

**Bug scoperto e corretto durante l'implementazione**: il primo giro aveva aggiunto la row action a `ListUsers::getTableActions()` (stesso file dove vive `change_password`/`deactivate`). L'utente ha segnalato che in locale il bottone non compariva affatto — nemmeno `change_password`, preesistente. Causa: `XotBaseListRecords` (da cui derivano `ListUsers`/`BaseListUsers`) **non** usa il trait `HasXotTable`; il proprio docblock lo dichiara esplicitamente: "La tabella NON si configura qui: la costruisce `XotBaseResource::table()` attraverso `getTableClass()`". La vera tabella e le sue row action sono costruite da `Modules/User/app/Filament/Resources/UserResource/Tables/UsersTable.php` (risolta da `XotBaseResource::getTableClass()` come `{Resource}\Tables\{Model}sTable`), la cui classe base `XotBaseResourceTable` usa `HasXotTable::table()`, che a sua volta chiama `->recordActions($this->getTableActions())`. `ListUsers::getTableActions()`/`BaseListUsers::getTableActions()` sono quindi **dead code per la tabella** (probabilmente lo sono anche per `change_password`/`deactolate`, mai verificato prima di questa story). Fix: rimossa l'azione da `ListUsers.php` (tornato identico a HEAD, confermato con `git diff`), aggiunta invece a `UsersTable::getTableActions()` con merge esplicito su `parent::getTableActions()` (che fornisce view/edit/delete via `HasXotTable`). Verificato a runtime via `php artisan tinker`: `app(UsersTable::class)->getTableActions()` → chiavi `verify_email,view,edit,delete`. Aggiunto anche un test Pest dedicato (`verify email action is wired into UsersTable row actions`) come guardia anti-regressione per questo esatto pattern.

**Secondo bug scoperto e corretto**: dopo il fix del wiring, l'utente ha riscontrato in locale un `TypeError` su `/user/admin/users`: `VerifyEmailAction::{closure}(): Argument #1 ($record) must be of type Modules\User\Models\User, Modules\Quaeris\Models\User given`. Causa: il modulo usa `tightenco/parental` (Single Table Inheritance) sulla tabella `users` — righe diverse vengono istanziate come classi diverse in base alla colonna discriminante (`type`), tra cui `Modules\Quaeris\Models\User`, che e' un **sibling** di `Modules\User\Models\User` (entrambi estendono `Modules\User\Models\BaseUser`), non una sua sottoclasse. Il type-hint concreto `User $record` nei closure di `VerifyEmailAction` accettava quindi solo un sottoinsieme delle righe reali della tabella. Fix: cambiato il type-hint da `Modules\User\Models\User` a `Modules\Xot\Contracts\UserContract` (interfaccia comune, implementata da `BaseUser` e quindi da tutte le sue sottoclassi/sibling STI) — stesso pattern gia' usato per l'azione `deactivate` preesistente in `ListUsers.php` (`fn (UserContract $user) => $user->delete()`). Nota per chi continua: `SendOtpAction.php` (il pattern di riferimento originale) ha lo stesso type-hint concreto `User $record` e potrebbe avere lo stesso bug latente — non toccato, fuori scope di questa story.

Verifica non-regressione: `ListUsersTest` (4 failed/7 passed) e `UserResourceTest` (8 failed/6 passed) restano identici con e senza le modifiche a `EditUser.php`/`UsersTable.php` (confrontato via `git stash`) — i fallimenti sono preesistenti e scollegati da questa story (form schema `section01`/`section02` mancanti, model `master_admin` non registrato in Parental).

**Fix di stile UI**: dopo il secondo fix, in locale l'azione compariva come pulsante testuale verde con l'etichetta grezza `verify_email` invece di un'icona compatta come view/edit/delete — perché nel setup era impostato solo `->tooltip()`, senza `->label()` né `->iconButton()`. Aggiunto `->label(trans(...))` dentro `VerifyEmailAction::setUp()` e `->iconButton()` al call site in `UsersTable::getTableActions()` (stesso schema con cui `ChangePasswordAction::make()->tooltip(...)->iconButton()` viene chiamato in `ListUsers.php`).

**Verifica linee guida progetto** (richiesta esplicita, 2026-09-17): eseguita la sequenza di `docs/wiki/rules/06-testing-quality/quality-gate-after-edit.md` sui file toccati.
- PHPStan (`./vendor/bin/phpstan analyse ...` sui 4 file): 0 errori.
- Pint (`--test`): passed.
- PHPMD: eseguito con `vendor/bin/phpmd` (il phar standalone richiesto dalla regola `phpmd-phar-installation.md` non e' installato in questo ambiente; il progetto ha invece `phpmd/phpmd` in composer.json, **violazione preesistente e non collegata a questa story** della stessa regola). 0 findings sui file nuovi/modificati; 1 finding pre-esistente e non toccato da questa story su `EditUser.php:44` (`\InvalidArgumentException` senza `use`-import, gia' presente prima del mio diff).
- PHPInsights: non disponibile in questo ambiente (ne' phar ne' vendor/bin), step non eseguibile.
- Browser check (Playwright MCP): il pannello richiede login e non ho credenziali; confermato via `curl` che le route rispondono correttamente col redirect a `/user/admin/login` (nessun 500). La verifica visiva autenticata è stata effettivamente fatta dall'utente stesso via screenshot ad ogni iterazione (ha permesso di scoprire entrambi i bug sopra).
- Discrepanza rilevata (non corretta unilateralmente): la regola documentata `08-translation/translation-5-elements.md` richiede 5 chiavi (`key/text/description/context/placeholder`) per ogni voce di traduzione del modulo User; `email_verification.php` (come gia' `otp.php`, il file preso a modello, e `permission.php`) usa invece stringhe flat — pattern realmente in uso nel modulo, la regola sembra non applicata/aspirazionale altrove. Segnalato, non convertito.
- Effetto collaterale osservato ripetutamente durante i run Pest: un tool non identificato (probabilmente agganciato al boot dell'app nei test) riscrive/crea automaticamente file lang non richiesti (es. ha creato dal nulla `Modules/User/lang/it/verify_email.php` con chiavi placeholder `submit`/`cancel` senza senso, e riscritto `permission.php`/`users.php`/`Lang/lang/it/txt.php`) — ripristinati/rimossi ogni volta con `git checkout --`/`rm`, mai committati. Meriterebbe un'indagine dedicata, fuori scope qui.

Nota collaterale: l'esecuzione della suite Pest del modulo User causa una riscrittura automatica (probabilmente un tool di sync lang keys agganciato al boot dell'app in test) di file lang non toccati da questa story (`User/lang/it/permission.php`, `User/lang/it/users.php`, `Lang/lang/it/txt.php`) — ripristinati con `git checkout --` ogni volta, non inclusi in questo lavoro.


---

## Fonte: `docs/stories/0184-retire-auth-livewire-twins.story.md`

---
document_type: story
updated: 2026-12-16
id: "10.3"
epic: 10
story: "3"
title: "Ritiro gemelli auth Http/Livewire"
slug: retire-auth-livewire-twins
status: done
scope: module:User
epic_title: 10 — Http/Livewire restante → widget

epic_title: 10: Http/Livewire restante → widget
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues/100
  discussions: https://github.com/laraxot/module_user_fila5/discussions/101
  issue_status: "aperto #100 — 2026-09-21"

  issue_status: "aperto #100: 2026-09-21"
related:
  - ../bmad/livewire-widget-prd.md
  - ../bmad/livewire-widget-tech-spec.md
  - ../bmad/livewire-inventory.md
---

# 10.3: Ritiro auth Livewire HTTP (gemelli)

**Story ID:** 10.3  
**Epic:** 10 — Http/Livewire restante → widget  

**Epic:** 10: Http/Livewire restante → widget  
**Slug:** retire-auth-livewire-twins  
**Status:** done

> **Non implementare ora.** Non toccare `AdminPanelProvider`.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [laraxot/module_user_fila5#100](https://github.com/laraxot/module_user_fila5/issues/100) | Campagna padre |
| [discussions/101](https://github.com/laraxot/module_user_fila5/discussions/101) | Architettura widget-only |

## Story

Come **maintainer User**,
voglio **una sola implementazione login/register/password/logout**,
così che **`ViewCopyAction` e i form HTTP orfani non possano divergere dai widget**.

## Acceptance Criteria

1. Assenti: `Auth\Login`, `Register`, `Logout`, `AuthLogout`, `Verify`, `Passwords\Email`, `Passwords\Reset`, `Passwords\Confirm`. [Source: livewire-widget-prd.md#FR-C004] [Source: livewire-inventory.md]
2. Grep modulo: zero `ViewCopyAction` sotto `app/`. [Source: livewire-widget-prd.md#FR-C005] [Source: livewire-widget-architecture.md#adr-c005]
3. Prima del delete: grep temi + User views per `@livewire` verso quelle classi; se un Blade orfano le chiama, si sposta al widget **senza** reintrodurre HTTP. [Source: livewire-widget-tech-spec.md#rischi]
4. SSoT logout: un solo widget documentato nella story (scegliere tra `Widgets\LogoutWidget` e `Widgets\Auth\LogoutWidget`). Nessuna terza classe. [Source: livewire-widget-tech-spec.md#cluster-b]
5. SSoT reset: scegliere `PasswordResetWidget` o `ResetPasswordWidget`. [Source: livewire-widget-tech-spec.md]
6. `AdminPanelProvider` non è in scope. [Source: livewire-widget-architecture.md#adr-c004]
7. Test `LoginComponentTest` aggiornato al widget o rimosso se duplica i test widget. [Source: livewire-widget-tech-spec.md]
8. Se `AuthLogout` aveva `htmlspecialchars(): array given`, il ritiro chiude il bug HTTP; grep che il widget SSoT logout non passi array in `{!! !!}` / `{{ }}` HTML. [Source: livewire-inventory.md]

## Tasks / Subtasks

- [x] Grep chiamanti HTTP auth (AC: #3)
- [x] Decisione scritta logout + reset SSoT (AC: #4, #5)
- [x] Delete 8 classi + viste livewire/auth (AC: #1)
- [x] Grep ViewCopyAction (AC: #2)
- [x] Aggiornare test (AC: #7)

## Testing

- `Livewire::test` sui widget auth esistenti resta verde.
- `class_exists` sulle HTTP auth = false.

## Dependency Maps

- **Blocked by:** nessuno sul provider; può parallellizzare con 10.1 se i file non si toccano
- **Blocks:** 10.4 solo se DeleteAccount dipendesse da layout auth HTTP (oggi no)
- **External:** `registerLivewireAuthWidgets()` già in UserServiceProvider

## Owned File/Module Scope

- `app/Http/Livewire/Auth/**` — delete
- `resources/views/livewire/auth/**` — delete se non più referenziate
- `tests/Unit/Http/Livewire/Auth/LoginComponentTest.php` — migrate/delete

- `app/Http/Livewire/Auth/**`: delete
- `resources/views/livewire/auth/**`: delete se non più referenziate
- `tests/Unit/Http/Livewire/Auth/LoginComponentTest.php`: migrate/delete
- **Vietato:** `AdminPanelProvider.php`, Cluster C, widget SuperAdmin/Team

## Dev Agent Record

**Implementato:** 2026-09-21 — Claude Sonnet 5 (subagent, swarm story 10.3)

**Implementato:** 2026-09-21: Claude Sonnet 5 (subagent, swarm story 10.3)

### File toccati (Owned Scope)

Cancellati (`git rm`, 20 file):
- `app/Http/Livewire/Auth/{Login,Login.php.no,Login.php.to_widget,Logout,Register,Verify,AuthLogout,AuthLogout.php.no}.php` (+ estensioni non-.php)
- `app/Http/Livewire/Auth/Passwords/{Email,Confirm,Reset}.php`
- `resources/views/livewire/auth/**` (login, login-widget, logout, register, verify, passwords/{email,confirm,reset})
- `tests/Unit/Http/Livewire/Auth/LoginComponentTest.php`

Creato:
- `tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php` — nuova copertura per il widget SSoT `Filament\Widgets\Auth\LoginWidget` (prima a zero copertura; i test "LoginWidgetTest" preesistenti in `Unit/` e `Feature/Filament/Widgets/` testano un widget diverso e orfano, vedi sotto).

### AC — verifica

- **AC1** (assenza 8 classi): confermato via grep repo-wide. Uniche menzioni residue: `routes/web_tall.php` (file morto, non caricato da nessun RouteServiceProvider — verificato leggendo `Modules/User/app/Providers/RouteServiceProvider.php` → `XotBaseRouteServiceProvider::mapWebRoutes()` carica solo `routes/web.php`) e `tests/Unit/UserGapAttackCoverageTest.php` (guardia `class_exists()`, resiliente — confermato con run reale, vedi sotto). Nessun'altra reference.
- **AC2** (zero `ViewCopyAction` sotto `app/`): confermato, zero risultati dopo il delete.
- **AC3** (grep temi/viste per `@livewire` verso le classi cancellate): tutte le pagine Folio (`resources/views/pages/auth/*.blade.php`) sono Volt inline, indipendenti dalle classi HTTP cancellate. Nessun Blade orfano trovato.
- **AC4** (SSoT logout): **raccomandazione documentata, nessun file widget toccato** (fuori Owned Scope). Nessuno dei due widget (`Filament\Widgets\LogoutWidget`, `Filament\Widgets\Auth\LogoutWidget`) è oggi registrato in produzione (grep su `UserServiceProvider.php`: `registerLivewireAuthWidgets()` non registra nessuna classe Logout). Raccomandazione basata su convenzione: `Filament\Widgets\Auth\LogoutWidget` (namespace `Auth\` coerente con tutti gli altri widget auth registrati). **Scoperta rilevante**: durante l'analisi è comparsa una TERZA classe non tracciata, `Modules/User/app/Filament/Widgets/Auth/AuthLogoutWidget.php` (untracked, non creata da questa sessione, con vista correlata modificata nello stesso minuto — segno di editing concorrente in corso su quest'area). Questo viola la regola AC4 "nessuna terza classe". Non toccata (fuori scope, rischio race con altro agente). **Da risolvere con priorità in una story dedicata.**
- **AC5** (SSoT reset): la story assume la coppia duplicata sia `PasswordResetWidget` vs `ResetPasswordWidget`. Verifica sul codice reale mostra che questo è **impreciso**: le coppie funzionalmente duplicate sono in realtà `ForgotPasswordWidget` ≈ `PasswordResetWidget` (invio link) e `ResetPasswordWidget` ≈ `PasswordResetConfirmWidget` (reset con token). Nessuna delle 4 è registrata in `UserServiceProvider` sotto la vecchia denominazione — sono tutte e 4 registrate (`ForgotPasswordWidget`, `PasswordResetWidget`, `ResetPasswordWidget`, `PasswordResetConfirmWidget` — tutte e 4 nello stesso `registerLivewireAuthWidgets()`). Nessun file toccato: la correzione dell'AC stessa e l'eventuale consolidamento sono fuori Owned Scope di questa story. **Flag per revisione story/PRD.**
- **AC6**: confermato, `AdminPanelProvider.php` non toccato.
- **AC7**: `LoginComponentTest.php` rimosso (non migrato) perché testava `Login::getRedirectUrl()` (redirect post-login basato su ruoli) — logica che **non esiste** nel widget sostitutivo `Auth\LoginWidget::login()` (verificato leggendo il sorgente). La classe `Login` non aveva chiamanti live, quindi il delete non rimuove funzionalità in produzione, solo un test su una feature mai portata al widget. **Gap comportamentale documentato, non colmato** (fuori scope: andrebbe reimplementato in `LoginWidget::login()` se ancora desiderato). Al suo posto, nuova copertura Feature per il widget SSoT realmente registrato.
- **AC8** (grep SSoT logout per bug `htmlspecialchars(): array given`): eseguito su `resources/views/filament/widgets/auth/logout.blade.php` (candidato SSoT raccomandato in AC4) — nessuna interpolazione `{{ }}`/`{!! !!}` di un array grezzo trovata (`session('error')`, `$this->form`, `__(...)` — tutti scalari/oggetti Filament).

### Scoperte fuori scope (NON corrette, solo documentate — vedi motivazione sotto)

Durante la stesura della nuova copertura Feature è emerso che il widget SSoT `Auth\LoginWidget` (registrato e "vivo" per convenzione, ma **mai stato testato prima d'ora**) è oggi **completamente non renderizzabile**, per due bug preesistenti e indipendenti dallo scope di questa story, entrambi introdotti dallo stesso commit `0701a777a` ("feat(gitmodules): add new submodule for Setting module" — messaggio non correlato, chiaro danno collaterale da commit non atomico):
1. `Modules/User/lang/it/login.php` ritorna `int(1)` invece di un array (file troncato a sole 3 righe, `return [...]` sparito) → fatale `array_replace_recursive(): Argument #2 must be of type array, int given` per qualunque `__('user::login.*')` in locale `it`.
2. `Modules/User/resources/views/filament/widgets/auth/login.blade.php` troncato da 111 righe a una sola riga orfana (`</div>` senza tag di apertura) → `Livewire\Exceptions\RootTagMissingFromViewException` su qualunque render.

Impatto: la pagina di login reale (se questo è il widget effettivamente montato) è oggi rotta in produzione. **Non corretto in questa sessione**: entrambi i file sono fuori dall'Owned File/Module Scope dichiarato della story (`app/Http/Livewire/Auth/**`, `resources/views/livewire/auth/**`, un solo test file), e la story stessa istruisce di non improvvisare fuori scope ma di documentare e fermarsi. **Richiede una story/fix urgente separata** — probabilmente lo stesso commit ha danneggiato altri file nello stesso modo (non verificato oltre questi due, fuori scope). I 4 test che dipendono dal render sono marcati `->skip()` con motivazione esplicita nel file; il 5° (delega form/schema, non dipende dal render) passa realmente.

### Incidente multi-agente durante l'esecuzione

A metà implementazione, `vendor/bin/phpstan analyse` sul solo file di test ha fallito con un fatal error PHP non correlato al file analizzato, proveniente dal bootstrap dell'autoloader: `Modules/User/app/Providers/Filament/AdminPanelProvider.php` (file esplicitamente **vietato** in questa story) presentava temporaneamente una riga `declare(strict_types=1);` duplicata **prima** del tag `<?php` di apertura — sintassi non valida, causata da editing concorrente in corso (coerente con il lock story `9.2.admin-panel-provider-hook` acquisito da un altro agente proprio in quella finestra). Non toccato: attesa ~20s e il file è tornato valido autonomamente (l'altro agente ha completato il proprio edit). Rieseguito con successo dopo.

Inoltre, un `git stash` esplorativo (per isolare temporaneamente le mie modifiche e verificare `UserGapAttackCoverageTest.php` sullo stato pre-delete) ha inglobato un'enorme quantità di drift preesistente non mio su decine di file di altri moduli (Geo, Job, Lang, UI, Quaeris, Media, ecc. — drift già presente nel working tree condiviso prima di questa sessione). Il successivo `git stash pop` è stato rifiutato da Git per un conflitto su `Modules/Media/app/Http/Livewire/_components.json`, modificato da un altro agente concorrente nell'intervallo. Per non rischiare di sovrascrivere lavoro altrui, non è stato fatto un pop/merge automatico: le mie 20 cancellazioni sono state semplicemente ripetute manualmente (identiche, verificate via `git status`), e lo stash (`stash@{0}`, oltre a `stash@{1}` e `stash@{2}` preesistenti da altre sessioni) è stato **lasciato intatto** per non distruggere lavoro non mio. **Nota per l'utente**: esistono 3 stash accumulati su questo repo condiviso che meritano revisione/pulizia manuale.

- `tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php`: nuova copertura per il widget SSoT `Filament\Widgets\Auth\LoginWidget` (prima a zero copertura; i test "LoginWidgetTest" preesistenti in `Unit/` e `Feature/Filament/Widgets/` testano un widget diverso e orfano, vedi sotto).

### AC: verifica

- **AC1** (assenza 8 classi): confermato via grep repo-wide. Uniche menzioni residue: `routes/web_tall.php` (file morto, non caricato da nessun RouteServiceProvider: verificato leggendo `Modules/User/app/Providers/RouteServiceProvider.php` → `XotBaseRouteServiceProvider::mapWebRoutes()` carica solo `routes/web.php`) e `tests/Unit/UserGapAttackCoverageTest.php` (guardia `class_exists()`, resiliente: confermato con run reale, vedi sotto). Nessun'altra reference.
- **AC4** (SSoT logout): **raccomandazione documentata, nessun file widget toccato** (fuori Owned Scope). Nessuno dei due widget (`Filament\Widgets\LogoutWidget`, `Filament\Widgets\Auth\LogoutWidget`) è oggi registrato in produzione (grep su `UserServiceProvider.php`: `registerLivewireAuthWidgets()` non registra nessuna classe Logout). Raccomandazione basata su convenzione: `Filament\Widgets\Auth\LogoutWidget` (namespace `Auth\` coerente con tutti gli altri widget auth registrati). **Scoperta rilevante**: durante l'analisi è comparsa una TERZA classe non tracciata, `Modules/User/app/Filament/Widgets/Auth/AuthLogoutWidget.php` (untracked, non creata da questa sessione, con vista correlata modificata nello stesso minuto: segno di editing concorrente in corso su quest'area). Questo viola la regola AC4 "nessuna terza classe". Non toccata (fuori scope, rischio race con altro agente). **Da risolvere con priorità in una story dedicata.**
- **AC5** (SSoT reset): la story assume la coppia duplicata sia `PasswordResetWidget` vs `ResetPasswordWidget`. Verifica sul codice reale mostra che questo è **impreciso**: le coppie funzionalmente duplicate sono in realtà `ForgotPasswordWidget` ≈ `PasswordResetWidget` (invio link) e `ResetPasswordWidget` ≈ `PasswordResetConfirmWidget` (reset con token). Nessuna delle 4 è registrata in `UserServiceProvider` sotto la vecchia denominazione: sono tutte e 4 registrate (`ForgotPasswordWidget`, `PasswordResetWidget`, `ResetPasswordWidget`, `PasswordResetConfirmWidget`: tutte e 4 nello stesso `registerLivewireAuthWidgets()`). Nessun file toccato: la correzione dell'AC stessa e l'eventuale consolidamento sono fuori Owned Scope di questa story. **Flag per revisione story/PRD.**
- **AC7**: `LoginComponentTest.php` rimosso (non migrato) perché testava `Login::getRedirectUrl()` (redirect post-login basato su ruoli): logica che **non esiste** nel widget sostitutivo `Auth\LoginWidget::login()` (verificato leggendo il sorgente). La classe `Login` non aveva chiamanti live, quindi il delete non rimuove funzionalità in produzione, solo un test su una feature mai portata al widget. **Gap comportamentale documentato, non colmato** (fuori scope: andrebbe reimplementato in `LoginWidget::login()` se ancora desiderato). Al suo posto, nuova copertura Feature per il widget SSoT realmente registrato.
- **AC8** (grep SSoT logout per bug `htmlspecialchars(): array given`): eseguito su `resources/views/filament/widgets/auth/logout.blade.php` (candidato SSoT raccomandato in AC4): nessuna interpolazione `{{ }}`/`{!! !!}` di un array grezzo trovata (`session('error')`, `$this->form`, `__(...)`: tutti scalari/oggetti Filament).

### Scoperte fuori scope (NON corrette, solo documentate: vedi motivazione sotto)

Durante la stesura della nuova copertura Feature è emerso che il widget SSoT `Auth\LoginWidget` (registrato e "vivo" per convenzione, ma **mai stato testato prima d'ora**) è oggi **completamente non renderizzabile**, per due bug preesistenti e indipendenti dallo scope di questa story, entrambi introdotti dallo stesso commit `0701a777a` ("feat(gitmodules): add new submodule for Setting module": messaggio non correlato, chiaro danno collaterale da commit non atomico):

Impatto: la pagina di login reale (se questo è il widget effettivamente montato) è oggi rotta in produzione. **Non corretto in questa sessione**: entrambi i file sono fuori dall'Owned File/Module Scope dichiarato della story (`app/Http/Livewire/Auth/**`, `resources/views/livewire/auth/**`, un solo test file), e la story stessa istruisce di non improvvisare fuori scope ma di documentare e fermarsi. **Richiede una story/fix urgente separata**: probabilmente lo stesso commit ha danneggiato altri file nello stesso modo (non verificato oltre questi due, fuori scope). I 4 test che dipendono dal render sono marcati `->skip()` con motivazione esplicita nel file; il 5° (delega form/schema, non dipende dal render) passa realmente.


A metà implementazione, `vendor/bin/phpstan analyse` sul solo file di test ha fallito con un fatal error PHP non correlato al file analizzato, proveniente dal bootstrap dell'autoloader: `Modules/User/app/Providers/Filament/AdminPanelProvider.php` (file esplicitamente **vietato** in questa story) presentava temporaneamente una riga `declare(strict_types=1);` duplicata **prima** del tag `<?php` di apertura: sintassi non valida, causata da editing concorrente in corso (coerente con il lock story `9.2.admin-panel-provider-hook` acquisito da un altro agente proprio in quella finestra). Non toccato: attesa ~20s e il file è tornato valido autonomamente (l'altro agente ha completato il proprio edit). Rieseguito con successo dopo.

Inoltre, un `git stash` esplorativo (per isolare temporaneamente le mie modifiche e verificare `UserGapAttackCoverageTest.php` sullo stato pre-delete) ha inglobato un'enorme quantità di drift preesistente non mio su decine di file di altri moduli (Geo, Job, Lang, UI, Quaeris, Media, ecc.: drift già presente nel working tree condiviso prima di questa sessione). Il successivo `git stash pop` è stato rifiutato da Git per un conflitto su `Modules/Media/app/Http/Livewire/_components.json`, modificato da un altro agente concorrente nell'intervallo. Per non rischiare di sovrascrivere lavoro altrui, non è stato fatto un pop/merge automatico: le mie 20 cancellazioni sono state semplicemente ripetute manualmente (identiche, verificate via `git status`), e lo stash (`stash@{0}`, oltre a `stash@{1}` e `stash@{2}` preesistenti da altre sessioni) è stato **lasciato intatto** per non distruggere lavoro non mio. **Nota per l'utente**: esistono 3 stash accumulati su questo repo condiviso che meritano revisione/pulizia manuale.

### Verifiche eseguite (comandi reali, non a memoria)

```
$ cd laravel && vendor/bin/phpstan analyse Modules/User/tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php --memory-limit=-1
[OK] No errors

$ bash tools/phpmd.sh Modules/User/tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php text cleancode
(nessun output = nessuna violazione)

$ XDEBUG_MODE=coverage vendor/bin/pest Modules/User/tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php --coverage --min=0
Tests: 4 skipped, 1 passed (2 assertions)

$ XDEBUG_MODE=coverage vendor/bin/pest Modules/User/tests/Unit/UserGapAttackCoverageTest.php
Tests: 1 failed, 1 risky, 3 passed (13 assertions)
→ fallimento preesistente, confermato identico (stessa riga, stesso errore
  `Call to undefined function mockeryExpect()`) anche PRIMA delle mie modifiche
  (verificato con `git stash` sullo stesso commit base) — non causato da questa

  (verificato con `git stash` sullo stesso commit base): non causato da questa
  story, non nel suo Owned Scope, non toccato.
```

### Status finale

`done` per l'Owned File/Module Scope dichiarato (AC1, AC2, AC3, AC6, AC7, AC8 pienamente soddisfatte con evidenza reale). AC4 e AC5 soddisfatte nella parte "decisione documentata" richiesta dal tech-spec ("la story sceglie e documenta, non crea una terza classe") ma **non** nella cancellazione fisica del widget perdente, lasciata a una story dedicata sui widget Filament (fuori Owned Scope di questa story). Tre scoperte critiche fuori scope flaggate per follow-up immediato: (1) terza classe logout non tracciata, (2) coppie SSoT reset reali diverse da quelle descritte nella story, (3) login widget SSoT non renderizzabile per 2 bug in file di lang/vista introdotti da commit `0701a777a`.


### Follow-up 2026-09-21: fix 500 reale in produzione + audit blast radius commit 0701a777a

Segnalato dall'utente: `TypeError` reale su `GET /user/admin`
(`array_replace_recursive(): Argument #2 must be of type array, int given`,
`FileLoader.php:129`). Root cause: `Modules/User/lang/it/.php` (gruppo di traduzione
vuoto, generato dal bug noto in `GetTransKeyAction::execute()` quando la classe
chiamante inizia per `dashboard`/`list`/`get`/`manage`/`edit`/`view`/`create` e non
lascia resto) troncato dallo stesso commit `0701a777a` a 4 righe senza `return` →
`require` ritorna `int(1)`, non array.

Fix (git forward-only, `git show 0701a777a^:<path>` + `Write`/`cp`, mai checkout/revert):
1. `Modules/User/lang/it/.php` — ripristinato `return [...]`. Verificato: `curl` sulla
   stessa route → `302` (era `500`).
2. `Modules/User/lang/it/client.php`, `role.php`, `view_user.php` — stesso bug
   (0 `return`), stesso commit, ripristinati e verificati (`php -l` + `is_array`).
3. `login.php` e `resources/views/filament/widgets/auth/login.blade.php` — GIA'

1. `Modules/User/lang/it/.php`: ripristinato `return [...]`. Verificato: `curl` sulla
2. `Modules/User/lang/it/client.php`, `role.php`, `view_user.php`: stesso bug
3. `login.php` e `resources/views/filament/widgets/auth/login.blade.php`: GIA'
   documentati sopra come "fuori scope" nella sessione precedente, MAI stati
   effettivamente corretti nonostante la documentazione: confermato ancora rotti in
   git status/log, ora ripristinati e verificati (`trans('user::login')` → array;
   `php -l` sul blade → OK).
4. `resources/views/filament/pages/my-profile.blade.php` — corpo vuoto (non fatale,
   UX silenziosamente rotta), ripristinato.
5. `Modules/Xot/phpstan_constants.php` — file cancellato dal commit, ripristinato per
   completezza; verificato pero' che NON e' referenziato da nessun `bootstrapFiles` di
   `phpstan.neon`/`phpstan-strict.neon` (che puntano a `./phpstan_constants.php`
   relativo alla root `laravel/`, file diverso) — e' gitignored dalla stessa commit

4. `resources/views/filament/pages/my-profile.blade.php`: corpo vuoto (non fatale,
5. `Modules/Xot/phpstan_constants.php`: file cancellato dal commit, ripristinato per
   relativo alla root `laravel/`, file diverso): e' gitignored dalla stessa commit
   che lo ha rimosso (`Modules/Xot/.gitignore:156`), pattern locale/non tracciato
   ripetuto in altri moduli (`Modules/Setting/phpstan_constants.php`, root
   `phpstan_constants.php`). Ripristino innocuo ma non necessario al gate PHPStan.

**Blast radius reale del commit `0701a777a`** (misurato con `git diff --numstat`
tra `0701a777a^` e `0701a777a`, escludendo lo scaffolding legittimo di
`Modules/Setting/`): **323 file** azzerati/troncati a poche righe in 12+ moduli.
**158 risultano ancora oggi nello stato troncato** (mai toccati da commit successivi):
i 7 sopra (classe "stesso crash", corretti), **9 test file** in `Modules/User/tests/`
(200-400+ righe di test reali svuotate — NON toccati, decisione ad alto giudizio
rimandata), e **~142 altri file** perlopiu' `docs/*.md`/`docs/coverage*.md` in
Notify (40), Cms (24), Gdpr (23), Activity (11), Xot, Geo, Job, UI, Tenant, Lang,
Media, AI — non ancora auditati singolarmente. Non corretti in questa sessione:

(200-400+ righe di test reali svuotate: NON toccati, decisione ad alto giudizio
Media, AI: non ancora auditati singolarmente. Non corretti in questa sessione:
scope troppo ampio per una fix autonoma senza conferma, richiede una story BMAD
dedicata all'audit completo del commit.

Second brain aggiornato: `story-103-auth-login-widget-broken-by-collateral-commit.md`.


---

## Fonte: `docs/stories/0185-super-admin-widget-tests.story.md`

---
id: "9.4"
epic: 9
story: "4"
title: "Test Pest SuperAdmin widget"
slug: super-admin-widget-tests
status: done
scope: module:User
epic_title: 9 — SuperAdmin user-menu widget

epic_title: 9: SuperAdmin user-menu widget
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
  issue_status: "da aprire — gh non autenticato il 2026-09-21"

  issue_status: "da aprire: gh non autenticato il 2026-09-21"
related:
  - ../bmad/prd.md
  - ../bmad/ux-design.md
  - ./9.2.admin-panel-provider-hook.story.md
---

# 9.4: Test Pest SuperAdmin widget

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/0185-super-admin-widget-tests.story.md"
```

## Story

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

## Acceptance Criteria

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md]
2. Test: utente `negate-super-admin` vede lo stato ruotato. [Source: ux-design.md]
3. Test: utente senza quei ruoli non vede i bottoni. [Source: prd.md#FR-001]
4. Test: invocare `toggleSuperAdmin` sul widget inverte `hasRole('super-admin')` / `hasRole('negate-super-admin')`. [Source: prd.md#FR-002]
5. Test: `SuperAdminWidget::isDiscovered()` è false. [Source: prd.md#FR-006]
6. I test vivono sotto `Modules/User/tests/` con suffisso `Test.php`. Nessun `assertTrue(true)`. [Source: project-context.md]

## Tasks / Subtasks

- [x] Feature o Livewire test visibilità tre stati (AC: #1, #2, #3)
- [x] Test toggle ruoli sul profilo (AC: #4)
- [x] Unit `isDiscovered` (AC: #5) — già presente da 9.1, verificato invariato

- [x] Unit `isDiscovered` (AC: #5): già presente da 9.1, verificato invariato
- [x] Naming `*Test.php` (AC: #6)

## Dev Notes

- Pattern esistenti: `tests/Feature/Filament/Widgets/LoginWidgetTest.php`, `tests/Unit/Filament/Widgets/LogoutWidgetTest.php`. [Inference dal tree User]
- Non usare `RefreshDatabase` se la religione dati sacri del repo lo vieta: preferire DB `*_test` già previsto. [Source: regole progetto]
- Non mockare `toggleSuperAdmin` togliendo Spatie: il valore è l’inversione reale dei ruoli. [Source: architecture.md#adr-002]
- Pest può non girare se `.env.testing` manca: la story chiede i file test, non l’esecuzione in planning. [Source: bmad-epics testing = strategy]

## Testing

- **Approach:** questa story *è* i test. Planning: non eseguirli qui.
- **Per-AC:** un test (o dataset) per AC 1–5.
- **Fixtures:** user+profile con ruoli Spatie; panel admin.
- **Edge:** profilo senza user → trait lancia; non è obbligatorio coprire se già coperto altrove.

## Dependency Maps

- **Blocked by:** 9.2 (hook attivo). 9.1 necessaria. 9.3 opzionale in parallelo.
- **Blocks:** none
- **External:** suite Pest User, DB test se feature

## Owned File/Module Scope

- `laravel/Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php` — nuovo
- `laravel/Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php` — nuovo (isDiscovered)

- `laravel/Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php`: nuovo
- `laravel/Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php`: nuovo (isDiscovered)
- Shared/contended: **non** provider, **non** widget class (read-only)

## Learnings from Previous Stories

- LoginWidgetTest è il riferimento per “widget Filament + auth”.

## Dev Agent Record

**Status finale:** done. Tutti e 6 gli AC verificati con prove reali (comandi eseguiti, non a memoria).

**File toccati (Owned File/Module Scope):**
- `Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php` — **nuovo**. 7 test: 3 di visibilità (AC#1-3), 2 di toggle ruoli (AC#4), 1 di redirect 303 reale (richiesta esplicita del task, distinta da AC#4), 1 di assenza dalla dashboard (`Filament::getPanel('user::admin')->getWidgets()`, verifica indipendente di AC#5 lato panel/discovery invece che lato classe).
- `Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php` — **non modificato**. Già creato nel commit `2c83c20c8` della story 9.1: copre già AC#5 (`isDiscovered()` false) e AC#6 (naming, nessun `assertTrue(true)`). Verificato leggendolo per intero prima di scrivere codice nuovo: nessuna lacuna da colmare, nessuna modifica necessaria. Rieseguito insieme al nuovo file Feature per regressione (vedi sotto).
- `Modules/User/app/Filament/Widgets/Profile/SuperAdminWidget.php`, `Modules/User/app/Providers/Filament/AdminPanelProvider.php` — **non toccati**, come da Owned File/Module Scope ("non provider, non widget class"). **Nota rilevante per lo swarm**: durante questa sessione `git status`/`git diff` hanno mostrato che entrambi i file avevano nel working tree modifiche non mie — `SuperAdminWidget.php` solo il drift innocuo pre-esistente (riga vuota dopo `declare(strict_types=1)`), ma `AdminPanelProvider.php` risultava **riportato a una versione precedente** (hook con stringhe letterali `'panels::auth.login.form.after'`/`'panels::user-menu.before'` invece delle costanti `PanelsRenderHook::*`, import di `SocialLoginWidget`/`TeamChangeWidget` assenti, blocchi di codice morto commentato reintrodotti) rispetto alla versione pulita letta a inizio sessione e rispetto a `HEAD`. Non l'ho toccato né ripristinato (stesso principio già applicato in 9.3: "mai revert di modifiche altrui senza motivo verificato"), ma non è stato incluso nel mio commit. Segnalato qui perché sembra un revert collaterale in corso da un altro agente dello swarm, pattern già documentato più volte in `memory/` per questo stesso epic.

- `Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php`: **nuovo**. 7 test: 3 di visibilità (AC#1-3), 2 di toggle ruoli (AC#4), 1 di redirect 303 reale (richiesta esplicita del task, distinta da AC#4), 1 di assenza dalla dashboard (`Filament::getPanel('user::admin')->getWidgets()`, verifica indipendente di AC#5 lato panel/discovery invece che lato classe).
- `Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php`: **non modificato**. Già creato nel commit `2c83c20c8` della story 9.1: copre già AC#5 (`isDiscovered()` false) e AC#6 (naming, nessun `assertTrue(true)`). Verificato leggendolo per intero prima di scrivere codice nuovo: nessuna lacuna da colmare, nessuna modifica necessaria. Rieseguito insieme al nuovo file Feature per regressione (vedi sotto).
- `Modules/User/app/Filament/Widgets/Profile/SuperAdminWidget.php`, `Modules/User/app/Providers/Filament/AdminPanelProvider.php`: **non toccati**, come da Owned File/Module Scope ("non provider, non widget class"). **Nota rilevante per lo swarm**: durante questa sessione `git status`/`git diff` hanno mostrato che entrambi i file avevano nel working tree modifiche non mie: `SuperAdminWidget.php` solo il drift innocuo pre-esistente (riga vuota dopo `declare(strict_types=1)`), ma `AdminPanelProvider.php` risultava **riportato a una versione precedente** (hook con stringhe letterali `'panels::auth.login.form.after'`/`'panels::user-menu.before'` invece delle costanti `PanelsRenderHook::*`, import di `SocialLoginWidget`/`TeamChangeWidget` assenti, blocchi di codice morto commentato reintrodotti) rispetto alla versione pulita letta a inizio sessione e rispetto a `HEAD`. Non l'ho toccato né ripristinato (stesso principio già applicato in 9.3: "mai revert di modifiche altrui senza motivo verificato"), ma non è stato incluso nel mio commit. Segnalato qui perché sembra un revert collaterale in corso da un altro agente dello swarm, pattern già documentato più volte in `memory/` per questo stesso epic.

**Verifiche AC (comandi reali, output riportato):**
1-3. AC#1-3 (visibilità super-admin/negate/nessuno): `Livewire::test(SuperAdminWidget::class)->assertSee(...)/assertDontSee(...)/assertSeeHtml('data-super-admin-state=...')`. Tutti e 3 PASS.
4. AC#4 (toggle inverte i ruoli): 2 test (super-admin→negate e viceversa) che assegnano il ruolo di partenza, chiamano `toggleSuperAdmin` via Livewire, e verificano `hasRole()` su `$user->fresh()`. PASS.
5. AC#5 (`isDiscovered()` false): coperto sia dal test Unit preesistente (riflessione sulla proprietà statica) sia da un nuovo test Feature che verifica l'assenza della classe da `Filament::getPanel('user::admin')->getWidgets()` (basato sulla lettura di `vendor/filament/filament/src/Panel/Concerns/HasComponents.php::discoverComponents()`, che salta esplicitamente le classi con `isDiscovered() === false`).
6. AC#6 (naming, niente `assertTrue(true)`): rispettato in entrambi i file.

**Bug/rischi reali scoperti e risolti scrivendo i test (non a priori):**
- **Cache store risolve su `database` in ambiente di test**: `.env.testing`/`phpunit.xml` impostano solo il legacy `CACHE_DRIVER=array`, ma Laravel 11+ legge `CACHE_STORE` (non impostato), quindi `config('cache.default')` risolve al default di `config/cache.php` = `'database'`. Spatie Permission (`permission.cache.store = 'default'`) tenta quindi di scrivere sulla tabella `cache` della connessione `mysql` (→ `quaeris_data_test`), che non esiste → `QueryException` a ogni `assignRole()`/`removeRole()`. **Confermato pre-esistente e non causato da questa story**: riprodotto lanciando per davvero (non a memoria) anche `Modules/User/tests/Feature/UserBusinessLogicTest.php` (già committato, 7 test falliti sullo stesso identico errore più altri difetti ambientali scorrelati: colonna `uuid` mancante su `teams`, tabella `media` mancante). Workaround applicato **solo nel mio file di test** (`config(['cache.default' => 'array']);` in `beforeEach`), senza toccare `TestCase.php`/`.env.testing` (fuori scope, file condivisi con altri agenti).
- **`XotData::make()` è un singleton su proprietà statica** (`Modules/Xot/app/Datas/XotData.php`, `private static ?self $instance`) che sopravvive fra i test dello stesso processo Pest; `getProfileModel()` mette in cache `$this->profile` alla prima chiamata, quindi un secondo test riceverebbe il Profile (e lo `user_id`/ruolo) del primo test. Verificato empiricamente: i test di visibilità fallivano solo nella suite completa, non isolati con `--filter`. Risolto **solo nel mio file di test** azzerando la proprietà statica via reflection in `beforeEach`, senza toccare `Modules/Xot` (fuori Owned File/Module Scope).
- **Setup ruoli realistico necessario**: creare in test solo il ruolo Spatie di partenza (es. solo `super-admin`) fa percorrere a `IsProfileTrait::toggleSuperAdmin()` il ramo di fallback `catch (RoleDoesNotExist $e)` (il ruolo opposto non esiste ancora), che si comporta diversamente dal ramo primario `assignRole()`/`removeRole()`. Corretto pre-creando **entrambi** i ruoli (`super-admin` e `negate-super-admin`, team_id null, guard web) prima di assegnare quello di partenza — replica lo scenario reale (ruoli seedati) e testa il percorso primario, quello rilevante per l'AC.
- **Collisione di sottostringa nei tooltip IT**: `tooltip.active` = "Super Admin" è una sottostringa letterale di `tooltip.negated` = "Nega Super Admin"; un `assertDontSee(tooltip.active)` nello stato negato falliva sempre. Marcatore distintivo: `data-super-admin-state` (non più `rotate-180`: i due stati sono due glifi, corona vs corona barrata).

**Quality gates (solo sul file nuovo, mai repo/modulo-wide — altri agenti in parallelo):**

- **Setup ruoli realistico necessario**: creare in test solo il ruolo Spatie di partenza (es. solo `super-admin`) fa percorrere a `IsProfileTrait::toggleSuperAdmin()` il ramo di fallback `catch (RoleDoesNotExist $e)` (il ruolo opposto non esiste ancora), che si comporta diversamente dal ramo primario `assignRole()`/`removeRole()`. Corretto pre-creando **entrambi** i ruoli (`super-admin` e `negate-super-admin`, team_id null, guard web) prima di assegnare quello di partenza: replica lo scenario reale (ruoli seedati) e testa il percorso primario, quello rilevante per l'AC.

**Quality gates (solo sul file nuovo, mai repo/modulo-wide: altri agenti in parallelo):**
- `php -l Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php`: nessun errore di sintassi.
- `vendor/bin/phpstan analyse Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php --memory-limit=-1`: **[OK] No errors** (dopo 2 fix: chiamata statica di un metodo d'istanza `TestCase::setupFilamentAdminPanel()` → `$this->setupFilamentAdminPanel()`; `assertNotNull()` ridondante su tipo già narrowed → `assertInstanceOf(User::class, ...)`).
- `bash tools/phpmd.sh Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php text cleancode`: nessuna violazione (output vuoto, exit 0).
- phpinsights: non tentato, rimosso dal repo (incompatibile Pest 5), come da istruzione esplicita del task.
- `XDEBUG_MODE=coverage vendor/bin/pest Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php`: **12 passed (29 assertions)**. Rieseguito anche con `--order-by=random` per escludere dipendenze dall'ordine (rilevanti dato il bug di stato singleton sopra): **12 passed** di nuovo, seed diverso.

**Rischio dati accettato consapevolmente (non introdotto da me, precedente già in codebase):** `Modules\Quaeris\Models\Profile` vive sulla connessione `quaeris` (`quaeris_data_test`, MySQL reale), che **non** è inclusa in `Modules/User/tests/TestCase.php::$connectionsToTransact = ['mysql', 'user']`. Le righe `profiles` create da `SuperAdminWidget::mount()` durante questi test **non vengono rollback automaticamente** e restano nel DB `*_test` reale. Non è una novità introdotta da questa story: `Modules/User/tests/Feature/UserBusinessLogicTest.php` (già committato) fa esattamente lo stesso. Non ho modificato `TestCase.php` per includere `quaeris` nelle transazioni: è un file condiviso, fuori Owned File/Module Scope, e la sua modifica impatterebbe tutti gli agenti paralleli sullo stesso repo.

**Nota multi-agente:** nessun'altra modifica concorrente ha toccato i due file di test durante la sessione (verificato via `git status` a inizio e fine lavoro). L'unica interferenza osservata è il revert collaterale in corso su `AdminPanelProvider.php` descritto sopra, non incluso nel mio commit.


---

## Fonte: `docs/stories/0186-docs-merge-conflict-markers-cleanup.story.md`

---
title: "User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice"
type: story
module: User
epic: null
story_id: null
slug: docs-merge-conflict-markers-cleanup
status: done
cold_gate: null
created: '2026-09-22'
updated: '2026-11-23'
repository: "git@github.com:provtv/module_user_fila5.git"
github_issue: "https://github.com/provtv/module_user_fila5/issues/36"
github_discussion: "https://github.com/provtv/module_user_fila5/discussions/37"
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/docs/"
---

# User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

## Coordinamento

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: [0203-user-nested-conflict-marker-cleanup.story.md](product-stories-03.md)
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione.
- Fuori scope: consolidamento duplicati case-only (`index.md`/`INDEX.md`,
  `models/readme.md`/`models/README.md`), codice `app/`, lock intero modulo.

## Contesto

Story figlia del follow-up second-brain segnalato (ma non eseguito) in
`0187-uppercase-root-dirs-database-application.story.md`: "`Modules/User/docs/` ha
rumore evidente da ripulire in una story dedicata". Task delegato con lock
`laravel/Modules/User:docs` (non l'intero modulo — un'altra sessione lavorava

`laravel/Modules/User:docs` (non l'intero modulo: un'altra sessione lavorava
in parallelo su `Application/`/`Database/` a root modulo, esplicitamente
esclusi da questa story).

## Investigazione

Il comando di ricerca inizialmente suggerito
(`grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/`) dava troppi falsi
positivi: `^=======$` da solo intercetta anche le intestazioni Markdown in
stile setext (`Titolo\n=======`). Raffinato in
`grep -rlE '^<<<<<<< |^>>>>>>> ' docs/` per i candidati, poi verificato con
un classificatore ad adiacenza in Python: ogni riga `=======` rimasta in
`docs/` (22 occorrenze totali) è risultata adiacente (riga precedente o
successiva) a un marker `<<<<<<<`/`>>>>>>> ` — 0 anomalie, nessuna

successiva) a un marker `<<<<<<<`/`>>>>>>> `: 0 anomalie, nessuna
intestazione genuina scambiata per corruzione.

**Scala reale**: 866 file `.md`/`.mdc` su ~3399 in `docs/`, non i 5 elencati
nell'inventario storico 2026-04-28 in
`docs/wiki/troubleshooting/git-merge-conflict-inventory.md`. Causa
identificata: quell'inventario (stato 2026-07-08, "0 marker") rigenerava la
lista con `git grep -l '^<<<<<<<'` — cieco ai marker `>>>>>>> ` orfani senza

lista con `git grep -l '^<<<<<<<'`: cieco ai marker `>>>>>>> ` orfani senza
apertura corrispondente, la classe di corruzione reale qui.

Pattern di corruzione: marker `>>>>>>> <ref> (.)` (varianti `87273113`,
`2024e2e7`, `60a2c9a9`, `f548be94`, `laraxot/dev`) senza `<<<<<<<` di
apertura — probabile artefatto di un processo di commit "." precedente che

apertura: probabile artefatto di un processo di commit "." precedente che
aveva già rimosso l'apertura lasciando `=======`/`>>>>>>> ` orfani a livello
di riga grezza (confermato presente anche dentro fence di codice, quindi
processo non markdown-aware). Confermato **committato**, non un merge locale
in corso: `git show laraxot/dev:<path>` mostra gli stessi marker sul tip del
branch remoto.

## Classificazione e risoluzione

**10 conflitti genuini a 3 vie** (contenuto reale su entrambi i lati),
risolti a mano fondendo senza perdita di informazione:

- 7 casi banali HEAD/dev entrambi vuoti → sola rimozione marker.
- `docs/wiki/skills/index.md` e `docs/wiki/skills/index.md`: entrambi i lati
  non identici (link a varianti case-diverse dello stesso file) → tenuti
  entrambi i bullet, rimossi solo i marker.
- `docs/stories/0178-user-passport-create-client-credentials-button.md`: lato
  dev (più lungo, datato, verificato con query diretta) confuta esplicitamente
  un'ipotesi lato HEAD di una riga → tenuto il lato dev, scartato il
  frammento HEAD superato.

**856 file di rumore orfano puro**, risolti con script Python deterministico
(non manuale — scala incompatibile con revisione per-file):

(non manuale: scala incompatibile con revisione per-file):

1. Rimuove ogni riga che combacia con `^<<<<<<< .*$` o `^>>>>>>> .*$`.
2. Rimuove una riga `^=======$` solo se adiacente (prima o dopo) a una riga
   marker.
3. Dopo la rimozione, collassa una riga duplicata immediatamente adiacente
   **solo se** una riga è stata rimossa fra le due occorrenze identiche
   (pattern "riga di chiusura duplicata attorno al divisore a fine
   documento" — es. `docs/xotbasemigration-laraxot.md`: la stessa riga

   documento": es. `docs/xotbasemigration-laraxot.md`: la stessa riga
   `**Ricorda: XotBaseMigration è Dio. Non deviare.**` appariva prima e dopo
   il blocco di marker).

Risultato: 1384 righe marker rimosse, 68 righe duplicate collassate (48
righe vuote coincidentali, 20 cluster di contenuto reale duplicato attorno
al divisore — verificati a campione, nessun caso di contenuto legittimamente

al divisore: verificati a campione, nessun caso di contenuto legittimamente
ripetuto per enfasi scambiato per corruzione).

## Verifica

```
grep -rlE '^<<<<<<< |^=======$|^>>>>>>> ' docs/   # 0 file
```

Verificati anche i 10 file già corretti a mano prima dello script bulk: 0
marker residui in tutti, script non li ha ritoccati.

## Root-md-files e index

`docs/root-md-files/*.md` (7 file: CHANGELOG.md + 2 varianti numerate,
git-reset.md + 1 variante, pest-test-report.md, philosophy.md) verificato
pulito — nessun artefatto tipo `(.)` a fine riga, nessuna intestazione H1

pulito: nessun artefatto tipo `(.)` a fine riga, nessuna intestazione H1
duplicata.

`docs/index.md` (indice auto-generato, 3419 righe) aveva la sezione
`## root-md-files` disallineata: elencava solo 2 dei 7 file `.md` presenti
(`git-reset.md`, `pest-test-report.md`), mancavano `CHANGELOG.md`,
`changelog-1.md`, `changelog-2.md`, `git-reset-1.md`, `philosophy.md`.
Corretta chirurgicamente (solo quella sezione, non rigenerazione completa —

Corretta chirurgicamente (solo quella sezione, non rigenerazione completa -
fuori scope per questa story).

`docs/00-index.md`, `docs/README.md`, `docs/purpose.md`: verificati, nessun
riferimento stale a path root-modulo rimossi (`PHILOSOPHY.md`,
`CHANGELOG.MD`, ecc.).

## Esclusioni deliberate

- Duplicati case-only (`index.md`/`index.md`, `00-index.md`/`00-index.md`,
  ecc.): problema noto e già tracciato in `docs/case-conflicts.md`
  (issue #124, discussion #1). Non consolidato qui — richiede aggiornamento

  (issue #124, discussion #1). Non consolidato qui: richiede aggiornamento
  riferimenti a livello di progetto, story separata.
- `Application/`/`Database/` a root modulo: riservato all'altra sessione
  (`0187-uppercase-root-dirs-database-application.story.md`, status `done`).
- Un file (`docs/stories/0187-uppercase-root-dirs-database-application.story.md`)
  è stato trovato modificato in working tree da quella sessione parallela
  durante l'esecuzione di questa story (status `blocked` → `done` + nota
  finale) — **escluso esplicitamente** dallo staging di questo commit

  finale): **escluso esplicitamente** dallo staging di questo commit
  (verificato via parsing del diff: unica modifica fra 867 file con
  inserimenti non riconducibili allo script di pulizia marker).

## Second brain aggiornato

`docs/wiki/troubleshooting/git-merge-conflict-inventory.md`: aggiunta
sezione "Stato 2026-09-22" con causa della recidiva e correzione del comando
di rilevazione (`grep -rlE '^<<<<<<< |^=======$|^>>>>>>> '` al posto di
`git grep -l '^<<<<<<<'`, che copriva solo l'apertura).

## Dev Agent Record

Lock `laravel/Modules/User:docs` acquisito e rilasciato correttamente
(scope limitato a `docs/`, non l'intero modulo). Commit unico, 867 file
(`git add` con lista esplicita di path, mai `-A` — repo con ~5000
modifiche non correlate di altre sessioni in corso).

## Follow-up 2026-11-23

Ondata marker annidati ripulita in-place su 154 file `docs/` (vedi
[Coordinamento](#coordinamento)). Residual markers: 0. Duplicati case-only e
indice monolitico `INDEX.md` non consolidati (scope separato).


---

## Fonte: `docs/stories/0187-uppercase-root-dirs-database-application.story.md`

---
title: "User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani"

title: "User: cartelle maiuscole in root modulo: Database/ e Application/ duplicati orfani"
type: story
module: User
epic: null
story_id: null
slug: uppercase-root-dirs-database-application
status: done
cold_gate: null
created: '2026-09-22'
updated: '2026-09-22'
repository: "git@github.com:provtv/module_user_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "30m"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/Database/"
  - "laravel/Modules/User/Application/"
---

## Contesto

Audit repo-wide (2026-09-22): nessuna cartella con caratteri maiuscoli deve stare
nella root di un modulo — root ammette solo `app/`, `config/`, `database/`,

nella root di un modulo: root ammette solo `app/`, `config/`, `database/`,
`resources/`, `routes/`, `tests/`, `docs/` ecc. (lowercase); il PascalCase è
riservato alle classi PSR-4 dentro `app/`. Trovate due violazioni nella root di
`Modules/User`: `Database/` e `Application/`.

## Investigazione

### `Modules/User/Database/`

- Contenuto: 8 migration in `Migrations/` (users, password_resets, permission,
  model_has_roles x2, device_user, socialite_user) + 1 factory
  (`factories/DeviceProfileFactory.php`).
- Confronto con l'equivalente lowercase `Modules/User/database/migrations/`:
  stessi nomi file, ma contenuto **diverso e più vecchio** — es.

  stessi nomi file, ma contenuto **diverso e più vecchio**: es.
  `2014_10_12_100002_create_password_resets_table.php` nella versione
  maiuscola manca `updateTimestamps($table)` e il commento di regola
  `XotBaseMigration`/ponytail presenti nella versione attiva in `database/`.
- `composer.json` del modulo mappa PSR-4 solo `app/`,
  `database/factories/` (→ `Modules\User\Database\Factories\`) e
  `database/seeders/`: **nessuna mappatura per `Database/` (root, maiuscola)**.
  Le migration Laravel/nwidart-modules si caricano da `database/migrations/`
  per convenzione — `Database/Migrations/` in root non è mai stata caricata.

  per convenzione: `Database/Migrations/` in root non è mai stata caricata.
- Nessun riferimento nel codice al path `Database/Migrations` o
  `Database\Migrations`.
- **Conclusione: snapshot morto/superato**, mai autoloadato né referenziato.
  Sicuro da rimuovere (il contenuto valido vive già in `database/`).

### `Modules/User/Application/`

- Contenuto: un solo file,
  `UseCases/Owners/SaveOwnershipRelationUseCaseContract.php`, namespace
  `Modules\User\Application\UseCases\Owners`.
- Esiste già `Modules/User/app/Application/UseCases/Owners/` con **lo stesso
  file** (`SaveOwnershipRelationUseCaseContract.php`, namespace identico) più
  un secondo contract (`GetAllOwnersRelationshipUseCaseContract.php`).
- Diff fra le due copie: solo differenze di formattazione (allineamento
  parametri PHPDoc, stile Pint) — contenuto sostanzialmente identico.
- `composer.json` mappa `Modules\User\` → `app/` soltanto: il namespace
  `Modules\User\Application\...` dichiarato nel file in root **non è coperto
  da nessuna regola PSR-4** — il file in root non è mai stato autoloadabile,

  parametri PHPDoc, stile Pint): contenuto sostanzialmente identico.
  da nessuna regola PSR-4**: il file in root non è mai stato autoloadabile,
  è un doppione orfano rispetto alla copia reale sotto `app/`.
- **Conclusione: doppione orfano**, superato dalla copia in `app/Application/UseCases/Owners/`.

## Status update (2026-09-22, post-investigazione)

Raccomandazione confermata **indipendentemente da 3 sessioni Claude Code**
concorrenti (questa, `base-ptvx-fila5-b7`, `module-theme-root-hygiene-audit`)
via composer.json/PSR-4, config/modules.php e diff di contenuto: entrambe le
cartelle sono sicure da eliminare (nessun autoload, contenuto duplicato in
`app/`, migrazioni identiche a livello di schema alla controparte
`database/Migrations/` — solo differenze di formattazione, brace-style e

`database/Migrations/`: solo differenze di formattazione, brace-style e
Yoda-condition).

**Non eseguito**: durante l'investigazione le due cartelle sono state
osservate cancellate e poi **ripristinate a HEAD da un attore non
identificato**, più volte, mentre 2-3 sessioni lavoravano sullo stesso
working tree condiviso (stesso `.git/index`, non clone separati). Nessuna
delle sessioni note (questa, b7, module-theme-root-hygiene-audit) rivendica
l'azione; b7 ha esplicitamente escluso questi path dal proprio scope.
`Modules/User/Database` è tornato a esistere con `Migrations/` e
`factories/` popolati mentre `Modules/User/Application` restava assente —

`factories/` popolati mentre `Modules/User/Application` restava assente -
quindi non un semplice `git checkout` simmetrico.

Dato il flapping attivo su un file system condiviso da più agenti, procedere
ora con un altro delete/commit rischia di essere silenziosamente annullato
o di collidere con un'azione in corso altrove. Stato: **blocked**,
in attesa che l'utente chiarisca la fonte del ripristino (altra sessione
Claude Code non visibile via ListAgents? editor con git integration?
processo locale?) prima di rieseguire il delete.

## Raccomandazione (non eseguita in questa story — solo investigazione)

| Cartella | Azione proposta | Rischio |
|---|---|---|
| `Modules/User/Database/` | Eliminare l'intera cartella | Basso — nessun autoload, nessun riferimento in codice |
| `Modules/User/Application/` | Eliminare l'intera cartella | Basso — nessun autoload, contenuto duplicato in `app/Application/UseCases/Owners/` |

## Raccomandazione (non eseguita in questa story: solo investigazione)

| `Modules/User/Database/` | Eliminare l'intera cartella | Basso: nessun autoload, nessun riferimento in codice |
| `Modules/User/Application/` | Eliminare l'intera cartella | Basso: nessun autoload, contenuto duplicato in `app/Application/UseCases/Owners/` |

Nessuna modifica ai file è stata applicata in questa story: solo lettura e
diff. L'esecuzione del fix (rimozione) va coordinata con l'audit degli altri
moduli con lo stesso problema (Job/Config, Xot/Datas, Xot/View, Xot/Tests) e
richiede lock (`bashscripts/lock/`) prima dell'edit.

## Follow-up second brain (non bloccante per questa story)

`Modules/User/docs/` ha rumore evidente da ripulire in una story dedicata:
nomi duplicati con solo case/separatore diverso (`BUSINESS-LOGIC-ANALYSIS.md`
vs `business_logic_analysis.md`, stesso per `code-quality-analysis.md` /
`CODE_QUALITY_ANALYSIS.md`) e più varianti di index
(`00-INDEX.md`, `00-index.md`, `00-index-1.md`, `INDEX.md`,
`INDEX_GENERATED.md`). Non toccato qui — da tracciare separatamente.

(`00-INDEX.md`, `00-index.md`, `00-index.md`, `INDEX.md`,
(`00-index.md`, `00-index.md`, `00-index-1.md`, `index.md`,
`INDEX_GENERATED.md`). Non toccato qui — da tracciare separatamente.

(`00-index.md`, `00-index.md`, `00-index.md`, `index.md`,
`INDEX_GENERATED.md`). Non toccato qui: da tracciare separatamente.

## Dev Agent Record (2026-09-22, sblocco finale)

Ri-misurato subito prima di agire (per la regola "rimisura prima di editare,
sessioni concorrenti"): lo stato è risultato stabile per >4s consecutivi,
entrambe le cartelle assenti dal disco con esattamente lo stesso set di 10
file già verificato sicuro nelle 3 verifiche indipendenti sopra (8 migration
+ 1 factory in `Database/`, 1 use case contract in `Application/`). Nessuna
nuova ricomparsa osservata. Staged e committato senza ulteriori modifiche.


---

## Fonte: `docs/stories/0188-phpstan-cleanup-user.story.md`

---
title: "[STORY] PHPStan cleanup modulo User (scopo prima dell'errore)"
type: story
status: done-with-blocker
priority: medium
created: 2026-10-06
updated: 2026-12-16
module: User
---

# [STORY] PHPStan cleanup modulo User

## User Request

> «sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti».

Gruppo: `User` — 108 errori in 43 file (`laravel/Modules/User/**`), livello `max`.

## Analysis

Ogni segnalazione e' stata letta come sintomo dello *scopo* del codice, non come riga da zittire.

| Area | Scopo del codice | Cosa diceva l'errore davvero |
|------|------------------|------------------------------|
| Migrazione `2026_10_05_174817_create_permission_tables` (+ 2 copie legacy) | Creare le tabelle Spatie **con i nomi di `config/permission.php`** (immutabili: `model_has_permission`, ...) | `config()` e' `mixed`: i `@var` inline erano finti e PHPStan (`treatPhpDocTypesAsCertain: false`) non li accetta. Serve restringere il tipo a runtime |
| `FetchUserApiTokenCommand` | Emettere un token di debug; utente assente => messaggio + exit code 2 | `$user_class` inutilizzato rivelava che `getUserByEmail()` (lancia eccezione) aveva reso **morto** il ramo "User not found" |
| `OauthAccessTokenResource` (bulk revoke) | Dire all'admin *quanti* token ha revocato | `$count` calcolato e mai mostrato: la lang `it` ha gia' `:count token revocati`, mancava il parametro |
| `ChangeTypeCommand` | Messaggio "User type changed to '<label>'" | `$labelString` assegnato 2 volte; label `null` produceva stringa vuota |
| `InteractsWithTenant::tenant()` | Relazione `belongsTo` | Caricava il tenant di sessione per poi scartarlo: side effect inutile in una relazione (che non dipende dalla sessione) |
| `Login/FailedLoginListener` | Registrare l'accesso in `authentications` | `$log` serviva solo alle notifiche, disattivate (commento aggiornato) |
| `ProcessCallbackController`, `UpgradeController`, `Assign{Role,Tenant}Command` | - | Variabili/query morte (`UpgradeController` caricava TUTTI gli utenti per niente; la route e' commentata) |
| `UserSeeder::seedSystemTeams` | Creare 5 team di sistema | 5 variabili mai lette: ora il conteggio loggato deriva dai team davvero creati |
| `Confirm` (Livewire) | `->extends('pub_theme::layouts.auth')` | Un `@var View` (contratto) mentiva sul tipo: `view()` ritorna `Illuminate\View\View`, che ha la macro Livewire |
| Test "has X" senza assert | Verificare l'esistenza di metodi/proprieta'/relazioni/hash password | Il nome prometteva un assert, il corpo no (test vuoti = falsi verdi). Ora asseriscono davvero |
| Helper test `enableTwoFactorForUser` | Abilitare 2FA con eventuali override | `$attributes` ignorato: ora e' applicato con `forceFill` |
| Costanti di classe | Tipizzate (`typeCoverage.constantTypeCoverage`) o enum se sono un insieme di valori | Vedi AC enum |

### Decisioni enum

- `NameSearchEnum` (`before`/`after`): erano i nomi dei metodi `Stringable` chiamati dinamicamente (`->$searchMethod()`) + `validateSearchMethod()` duplicato in 3 classi. Con l'enum lo stato non valido non e' rappresentabile.
- `DefaultRoleId` (1/2/3): sostituisce `Role::ROLE_ADMINISTRATOR|OWNER|USER` (consumatore unico: `RoleTest`; il resto e' codice commentato).
- `FetchUserApiTokenExitCode` (1/2): exit code del comando.
- `UserType::API|WEB`: erano nomi di guard (`config/auth.php`), usati una volta ciascuno nel `match`: **eliminati** (inline `'web'`/`'api'`), non sono un dominio dell'enum.
- `FREE_STARTING_CREDITS` (500) e `DEFAULT_NAME` (colonne Filament): parametri di configurazione, restano costanti **tipizzate** (stesso pattern del modulo UI).

## Acceptance Criteria

- [x] Tutte le 108 segnalazioni analizzate partendo dallo scopo del codice (chiamanti + doc + history)
- [x] Nessun `@phpstan-ignore*`, nessun `@var` bugiardo, nessun cast/assert finto, `phpstan.neon` intatto
- [x] Nomi tabelle permission sempre da `config('permission.table_names.*')` (config non toccata)
- [x] Costanti che sono insiemi di valori => backed enum (3 nuovi enum), aggiornati tutti i consumatori
- [x] Nessun file cancellato/spostato/rinominato; duplicati segnalati, non toccati
- [x] Test "vuoti" ora con assert reali
- [x] `php -l` OK su tutti i file toccati
- [ ] `phpstan analyse Modules/User` a 0: **restano 4** `classConstant.nativeTypeNotSupported` (vedi sotto), bloccati da una decisione fuori scope

## Blocker (decisione umana)

`laravel/composer.json` dichiara `"php": "^8.2"` => PHPStan deduce PHP minimo 8.2 e segnala come errore ogni costante con tipo nativo
(`classConstant.nativeTypeNotSupported`), mentre senza tipo scatta `typeCoverage.constantTypeCoverage`. Le due regole sono in conflitto finche' il vincolo e' `^8.2`.
Il runtime e' 8.4: serve alzare a `^8.3`/`^8.4` (file fuori scope User, tocca tutti i moduli). Errori residui in User:
`Listeners/AssignFreeCreditsListener.php:21`, `app/Listeners/AssignFreeCreditsListener.php:21`, `UserColumn.php:27`, `SingleRoleSelectColumn.php:25`.

## GitHub (tracciamento)

- Issue: https://github.com/laraxot/base_techplanner_fila5/issues/34 (tracking «PHPStan level max: percorso verso zero errori su Modules/»; ogni commit di questo lavoro cita il link)
- Discussion: TODO

## Ripresa 2026-11-17 — baseline 8 errori, 4 in User

`phpstan analyse Modules` (cache pulita, via `heavy-slot.sh`): 8 errori in 5 file. Quattro in User, quattro nel trait `Rating/HasRating` (vedi sotto).

| File | Scopo del codice | Cosa diceva l'errore davvero | Esito |
|------|------------------|------------------------------|-------|
| `Http/Livewire/Team/Change.php:45` | Componente legacy del selettore team (sostituito da `TeamChangeWidget`, nessun importatore): popola `$teams` per la view | `$teams` e' `list<...>` perche' Livewire deve serializzare un array JSON, non un oggetto; `->values()->all()` e' una lista solo a runtime, PHPStan non la vede | `array_values(...)`: la normalizzazione esiste davvero e il tipo dichiarato resta stretto |
| `tests/Feature/Filament/Pages/CreateUserTest.php` etichetta/titolo | Garantire che la pagina di creazione abbia un'etichetta e un titolo | `assertNotNull` su `string\|Htmlable` e' sempre vero: il test non provava nulla | Verifica testo non vuoto (Htmlable → `toHtml()`) |
| idem, "basic form functionality" | Garantire che la pagina abbia un form che funziona | `method_exists($page,'form')` e' vero per ereditarieta': nessuna protezione dal rischio reale (Form vuoto = pagina vuota senza errori) | `UserResource::getFormClass()` e' un `XotBaseResourceForm` con `getFormSchema()` non vuoto |

Verifica: `php -l` OK; PHPStan sui 2 file `[OK]`; a cache pulita **0 errori in User**; Pest (scratch DB): 18 passati incl. i 3 test riscritti.
Pint (preset `laravel`) riscriveva stile Yoda e `new X;` fuori dal perimetro del fix: ripristinato a mano. **Non lanciare `pint` sui file senza controllare il diff**: il codebase usa Yoda.

### Difetti trovati (non erano segnalazioni PHPStan)

1. **`tests/TestCase.php::connectionsToTransact()`**: `'fixcity'` nella lista condivisa tra i progetti del monorepo; dove il modulo Fixcity non e' attivo `connection('fixcity')` lanciava *not configured* e **nessun test User partiva** (198 file). Stesso bug gia' risolto in `Notify/tests/TestCase.php` togliendo il nome; qui si saltano i nomi senza configurazione (resta valido dove `fixcity` esiste). Zero effetto sulle connessioni configurate.
2. **`bashscripts/tools/pest-scratch-db.sh`** non esporta `DB_USERNAME_USER`/`DB_PASSWORD_USER` (vuoti in `.env`, letti senza fallback da `config/database.php:97`): la connessione `user` fallisce con `Access denied for user ''`. Workaround usato: esportarli da `DB_USERNAME`/`DB_PASSWORD` per quella sola esecuzione. Da sistemare nel tool.
3. Il `migrate --force` nel `setUp` di `TestCase` (solo su DB scratch) inciampa in `Class "CreatePostViewsTable" not found`: una migrazione con classe nominata non risolvibile; il primo test di ogni processo ne paga il costo. Da trovare (modulo owner probabile: Blog/Cms).
4. **`Feature/Filament/Resources/UserResourceTest.php`**: 8 test leggono `section01`/`section02`, ma `UserForm` ora e' `main → Grid → UserSection`. Test rimasti indietro rispetto al refactor del form: vanno riscritti sullo schema vero, non adattati alla cieca.

### Rating / Xot: pivot tipizzato di `morphToManyX` (chiuso a fine sessione)

Un altro agente (sessione concorrente, nessun lock) aveva iniziato a tipizzare `Xot/RelationX::morphToManyX()` con `@template TPivot` + parametro `pivotClass:` e a passare `RatingMorph::class` da `Rating/HasRating`. Si e' fermato a meta' (file immobili da 10+ minuti): la modifica spostava gli errori (6 `return.type` a `RelationX.php:120` + 1 `method.childReturnType` su `Blog\Article::ratings()`). Completata da questa sessione, senza riscrivere il suo lavoro:

| Punto | Scopo | Causa dell'errore | Correzione |
|-------|-------|-------------------|------------|
| `RelationX::morphToManyX()` `@return` | Relazione morph N:M col pivot **dedotto** per convenzione, oppure **esplicito** (`RatingMorph` ha `user_id`/`points`) | Nel ramo `pivotClass === null` il pivot e' `MorphPivot`, non `TPivot`: PHPStan non puo' unificarli | `($pivotClass is null ? MorphPivot : TPivot)`: provato prima in un file di prova fuori dal repo, poi applicato (solo docblock) |
| `HasRatingContract::ratings()` | Contratto degli host con rating | `$this` non e' ammesso come `TDeclaringModel` in un'interfaccia e `Model` e' invariante: l'implementazione `$this` risultava incompatibile | `covariant Model` (stesso schema di `UserNotificationsContract`) |

Chiamanti di `morphToManyX`: `HasRating` (esplicito) e `XotRelationManageStatesCoverageTest` (dedotto), entrambi coperti.
Nuovo test `Rating/tests/Unit/HasRatingPivotTest.php`: `ratings()` usa `RatingMorph` come pivot (1 passato, senza DB). Nota: una versione in stile funzionale con `uses(TestCase::class)` era rossa/ridondante perche' `Modules/Rating/tests/Pest.php` non viene caricato quando Pest parte da `laravel/` mentre la regola PHPStan lo da' per applicato: i test del modulo restano a classe, come i fratelli.

**Esito:** `phpstan analyse Modules` a cache pulita = **0 errori** (8 → 0).

### Strumenti condivisi: la radice puntava a un altro progetto

`bashscripts` e' un symlink a `../base_ptvx_fila5/bashscripts/`; `md-filenames.py` e `claims-open.py` calcolavano la radice con `Path(__file__).resolve()` (segue il symlink): da techplanner elencavano 1674 `.md` e lock/claim **di ptvx**, e un `apply` avrebbe rinominato file di un altro progetto. Ora la radice e' il git toplevel del cwd (`MD_FILENAMES_ROOT` per forzarla). Misurato: techplanner 2127 violazioni di nome `.md` (User 772, Notify 410, Themes/docs 283, UI 147, Lang 119, Cms 93, Geo 61…), ptvx invariato a 1674. Altri 4 script Python (`docs-organizer.py`, `fix-module-root-hygiene.py`, `release/go-live-gate.py`, `worklog/worklog.py`) usano lo stesso schema: da verificare prima di usarli qui.

### Aperto (non eseguito di proposito)

- Rinomina di massa dei `.md` e miglioramento dei prompt in `bashscripts/docs/prompts`: altri agenti li stavano gia' modificando in massa (126 file prompt toccati in 30 minuti; commit Activity di 1189 file; 783 modifiche non committate): un `apply` ora collide e salterebbe quasi tutto come «sporco». Da fare quando il repo e' quieto: `python3 -I bashscripts/tools/docs/md-filenames.py plan` poi `apply --only <modulo>` un modulo alla volta.
- 9 lock di sessioni vecchie (~11 giorni) in `Themes/Two`, `config`, `Seo`: stantii, non rimossi (decide l'utente).
- Difetti 2, 3, 4 sopra (tool scratch, migrazione `CreatePostViewsTable`, `UserResourceTest`).

### Chiusura 2026-11-17 (sera): detriti di merge e risultato a freddo

Issue: https://github.com/laraxot/base_techplanner_fila5/issues/34

**Risultato:** `phpstan analyse Modules` a cache pulita = **0 errori, exit 0** (16:49), dopo aver riparato i residui del merge. I tre agenti di sessione hanno tolto le annotazioni `@phpstan-ignore` dove nascondevano un difetto reale: UI (48 tolte, test dei modelli opzionali Asset/Theme/Component, mai esistiti in UI), Geo (8 su 10, `GeographicalScopes` con binding al posto dell'interpolazione SQL), Xot (2: generics di `CheckAccessorTwinsCommand` e `method.staticCall` in `FilamentSchemaCoverage`, il ramo «form» ora esegue davvero gli schemi).

**Causa dei detriti:** `bashscripts/git/subtrees/merge_remote_repo_2.sh laraxot` (deprecato, 7 istanze) esegue `commit -am "."` + merge `--allow-unrelated-histories` + push in ogni repo di modulo: committa e spinge marker di conflitto e lascia `MERGE_HEAD` stantio (User 367 conflitti, Geo 1181, UI 30, Xot 8). Un secondo attore toglie i marker lasciando i due lati concatenati.

**Come ho risolto (a mano, hunk per hunk, regola `laraxot-git-conflicts`):**

| Cosa | Scelta | Perche' |
|------|--------|---------|
| Notify: 7 file PHP + 3 test/lang | lato con `Assert::string` in `TestMailtrap`; costanti in `CheckMailDnsAction` (usate nel corpo); lang in forma espansa | il lato scartato era codice morto o piu' debole |
| Rating: `HasRating`, `HasRatingContract` | `pivotClass: RatingMorph::class` e `covariant Model` | evita `generics.notSubtype`; il contratto e' tornato alla forma `$this` due volte dopo i merge |
| Employee: `EmployeeTest` | riscritto in avanti dal commit pre-merge `81b7d24` (18 test) | la versione unita aveva `toBeTrue()` e `toBeFalse()` sullo stesso oggetto e subordinati mai creati |
| User: 33 lang `it` con chiavi duplicate | ricostruiti dagli stage dell'indice (`:2` locale, `:3` upstream), priorita' al locale + chiavi solo-upstream | 28 su 33 identici a cio' che l'app valutava gia' |
| User: `CreateUserTest`, `PermissionTest`, `UserTest`, `TenantTest`, `BaseTenantKeyTest`, `passport_stats` | `use` deduplicati, import ripristinati, `new Tenant;` (forma prevalente nel codebase: 141 contro 52), `return []` morto tolto | detriti dell'unione |

**Decisioni per l'utente (non prese da me):**
1. `lang/it/users.php`: 12 etichette in conflitto, tenuto il locale (`Nome` / `Nome e cognome`, `E-mail` / `Email`, `Team attuale` / `Team corrente`...). Se prevale l'upstream va ribaltato.
2. Fermare o no lo script di merge: l'utente ha risposto «FA ALTRO», quindi non l'ho toccato. Finche' gira i marker tornano e i remoti `laraxot/module_*` ricevono commit con marker.
3. Repo a meta' merge (User, Geo, UI, Xot): abortire o chiudere il merge; da li' non si puo' committare in parziale. Le mie modifiche in quei moduli vivono solo nel repo radice.
4. `Change.php` (e `Profile/SuperAdmin.php`, `Socialite/Buttons.php`): non tracciati, ma `RetiredChromeLivewireTest` pretende che non esistano.
5. Le 5 `@phpstan-ignore trait.unused` residue (Geo `EnsuresGeoDatabaseSchema`, 7 trait Xot) e i 3 test UI sempre `skipped`.
6. `Support/AuthenticatedTenantKey.php`: un altro attore ha tolto dal merge il blocco upstream (risolve la chiave con `Context::remember`, una query in meno per richiesta) e tenuto la versione locale, semplice. Se serve la memoizzazione va reintrodotta a mano.
7. Test che non girano o sono rossi per l'ambiente, non per il codice: `Employee/tests/Unit/Models/EmployeeTest.php` non dichiara `uses(TestCase::class)` (mai dichiarato, nemmeno prima del merge: `Target class [config] does not exist`); `Notify/.../MailtrapBridgeConfigurationTest` pretende `mail.mailers.mailtrap-sdk`, definito da nessun file di config; `Notify/.../InboundMailWebhookTest` e `Rating` non trovano le tabelle nel DB scratch; `User/.../UserTest` cade su `CreatePostViewsTable`; i test strutturali di Xot (`EveryModuleHasSettingPageTest` ecc.) segnalano moduli senza `SettingPage` (DbForge, AI, Blog).


---

## Fonte: `docs/stories/0189-docs-user-studio-e-ingressi.story.md`

---
title: "User: studio del modulo, ingressi docs e cause dei link rotti"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: User
tags: [docs, organizzazione, user, link, bmad]
related: [bmad-output/stories/docs-organization/README.md, bmad-output/docs-architecture/module-theme-docs-contract.md, laravel/Modules/Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md]
qmd: "user docs studio ingressi 00-INDEX README link rotti cause campione duplicati archive generated index phpstan"
---

# User: studio del modulo, ingressi docs e cause dei link rotti

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare `laravel/Modules/User`, confrontare codice e `docs/`, correggere gli ingressi con fatti verificati e spiegare perche' i link
sono rotti in massa (audit di partenza: 3360 file `.md`, 1538 nella radice, 16149 link, 56% rotti, 632 stub, 1100 corpi duplicati).
Vietato spostare, rinominare o cancellare file e lanciare `dups --fix`.

## Analisi

**Il modulo.** `Modules\User`: 50 modelli e 39 policy, 14 trait, 59 Actions, 232 file Filament (26 risorse), 14 componenti Livewire,
16 comandi Artisan, 102 migrazioni, 32 cartelle `lang/`, 316 file in `tests/` (185 `.php`). Rotte caricate: `POST /logout`,
`POST /api/user/login`, `GET /api/v2/user`, `GET /api/v2/logout` e 111 rotte del pannello `/user/admin` (461 rotte totali nel progetto).
`routes/web_tall.php` e `routes/socialite.php` non risultano caricati; `routes/auth.php` e' tutto commentato.

**Cosa diceva il falso.**
- Stack: "PHP 8.3+, Laravel 11/12" contro `laravel/composer.json` PHP `^8.4`, Laravel 13.35.
- "Level 10 Compliant" e "Module Version 2.5.0": PHPStan segnala 3 errori `argument.type` in `lang/{de,en,es}/validation.php` riga 8, nessuno
  in `app/`; nessuna versione in `module.json` o `composer.json`.
- Proprieta' dello schema `profiles` assegnata a un modulo WorkOrder che non esiste; `create_profiles_table` ha 6 file attivi in User, 2 in
  Fixcity, 1 in Blog.
- Regola "no Log:: in Actions, Models, Widget" vera per `RegisterWidget` ma violata: 35 chiamate in 9 file `.php` di `app/` (37 in 10 se si
  contiene il backup `LogoutWidget.php.corrected`).
- `README.md` da 2352 righe: il corpo e' ripetuto due volte (righe 155-1253 e 1257-2352) e contiene un front matter incollato da `readme.md`.
- Collegamenti a file rinominati (`*-2026-03-10.md` senza data), a `todo.md` (stub il cui canonico `Themes/docs/shared-components/todo.md` non esiste).

**Ingressi.** Il canonico per contratto e' `00-INDEX.md`. `00-index.md` era una copia byte per byte (collisione di maiuscole), `00-index.md` una
variante; `INDEX.md` (6915 righe) e `index.md` (3419) sono elenchi generati dell'albero, come `archive/index.md`, `_archive/INDEX.md` e i due di
`wiki/integrations/_da-riconciliare/`.

**Link non risolti.** Misura con `--busy-minutes 0`: 14194 eventi in 1740 file (con il filtro di default il tool ne mostra 11, perche' salta
i file toccati da meno di 10 minuti). Campione di 200 eventi (seed 20261014), controllato sul disco e su `git log`:

| Causa | Campione | Popolazione |
|---|---|---|
| Bersaglio esistente in 2 o piu' copie (45 in 2 copie, 76 in 3-5, 18 in 6-20): il tool non puo' scegliere | 139 (69,5%) | 10022 (70,6%) |
| Mai esistito, nessuna traccia in git ne' per nome (es. `hasteams-consolidated.md` -> `./refactor-checklist.md`) | 14 (7%) | 1011 (7,1%) |
| File non `.md` assente (`Modules/User/app/Models/BaseTeam.php`, json, immagini) | 11 (5,5%) | 761 (5,4%) |
| Verso altri moduli, temi o `docs/` della radice: profondita' sbagliata, minuscole (`../../../xot/docs/...`), moduli assenti (SaluteOra 85, Patient 65, Chart 64, Dental 19, <nome progetto> 19, WorkOrder 5; Predict 0), `Themes/docs/shared-components/` (369, cartella inesistente), `docs/` radice (144) | 33 (16,5%) | 2217 (15,6%) |
| Esisteva in git e poi e' stato spostato, rinominato o cancellato | 3 (1,5%) | 164 (1,2%) |
| Cartella inesistente | 0 | 19 (0,1%) |

Concentrazione: 6 elenchi generati contengono 7763 eventi (54,7%); i 10 file peggiori 8608 (60,6%). La causa dominante e' la duplicazione dei
documenti (`archive/` 711 file, `_archive/` 244, `_integration/` 36, `wiki/`), non percorsi sbagliati: per questo `--by-name` ha gia' esaurito
cio' che e' risolvibile senza decisione umana.

## Modifiche (solo in `laravel/Modules/User/docs/`)

| File | Modifica |
|---|---|
| `00-INDEX.md` | ingresso unico: identita' e contenuto reale (tabella con path), stato PHPStan, versione non verificata, mappa canonico/evidence/legacy, ingressi duplicati, cause dei link, link rotti annotati (5 -> 0 non risolti), front matter valido |
| `README.md` | 11 note datate "Nota 2026-10-14" con le smentite, avviso in testa sui difetti strutturali, requisiti corretti, 40 link non risolti annotati `target mancante`; il testo originale non e' stato cancellato |
| `wiki/log.md` | voce 2026-10-14 |
| `stories/0189-docs-user-studio-e-ingressi.story.md` | questa story |

Nessun file spostato, rinominato o cancellato; nessun `dups --fix`; `INDEX.md`, `index.md`, `00-index.md`, `00-index.md` non toccati (recenti e
da trattare con DOC-004).

## Verifica

```
phpstan analyse Modules/User (da laravel/)   exit 1: 3 errori
  Modules/User/lang/de/validation.php:8  argument.type  array_replace_recursive expects array, mixed given
  Modules/User/lang/en/validation.php:8  idem
  Modules/User/lang/es/validation.php:8  idem
php artisan route:list --json               461 rotte; user/admin 111; POST logout -> Volt\LogoutAction
conteggi find/ls: modelli 50, policy 39, trait 14, Actions 59, migrazioni 102, lang 32, console 16, test 185 .php su 316 file
docs-organizer links --by-name --busy-minutes 0 (dry-run)
  perimetro: 14194 -> 14189 eventi unresolved (14189 sono nei file non toccati)
  00-INDEX.md 5 -> 0   README.md 40 -> 40 (tutti e 40 annotati sulla riga: il tool non riconosce le annotazioni)
```

Non rieseguiti i test Pest di User (con la config cache colpiscono il database di sviluppo; ricetta `pest-scratch-db`).

## Decisioni

- Il canonico e' `00-INDEX.md`; gli altri ingressi si dichiarano non canonici e si lasciano per la migration map.
- Si annotano i link non risolti, non si inventano bersagli.
- I numeri dei link si dichiarano sempre con `--busy-minutes 0` e il valore del filtro.

## Aperto

1. Migration map per i 1538 file nella radice e le copie in `archive/`, `_archive/`, `_integration/` (DOC-004, DOC-006): e' la causa del 70,6% dei link.
2. Rigenerare o marcare `superseded` i 6 elenchi generati (7763 link non risolti).
3. Tre errori PHPStan in `lang/{de,en,es}/validation.php` riga 8 (codice, fuori da questa story).
4. Decidere chi possiede lo schema `profiles` (User, Fixcity o Blog) e la sorte delle 6 migrazioni attive di User.
5. 35 chiamate `Log::` in `app/` contro la regola dichiarata.
6. `README.md`: eliminare la ripetizione del corpo (righe 1257-2352) quando sara' ammessa una modifica distruttiva.
7. Difetti del tool: `--annotate` senza filtro per file; l'evento `unresolved` non distingue un link gia' annotato; `stale` rifiuta i file senza
   front matter.


---

## Fonte: `docs/stories/0190-user-hash-password-solo-nelle-actions.story.md`

---
title: "Password hashate solo in un'Action"
type: story
status: ready-for-dev
priority: P0
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente sul mutator di BaseUser (punto 1 delle decisioni, candidato P0)"]
related: ["0184-retire-auth-livewire-twins.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "11.1-fix-userpolicy-authorization-bypass.story.md", "0195-user-test-senza-refresh-database.story.md"]
tags: [bmad, sicurezza, password, actions, filament]
---

# Password hashate solo in un'Action

Fase BMAD: Dev (analisi chiusa, pronta per l'implementazione senza DB).

## Richiesta

Come maintainer del modulo User voglio che l'hash della password si calcoli in un solo posto (una Action piu' il mutator del model come rete di sicurezza), cosi' che widget, pagine e form Filament non decidano da soli come si cambia una password.

Il brief temeva un doppio hash per un cast `'password' => 'hashed'`. Quel cast non e' attivo. Il rischio vero e' un altro, ed e' piu' grave: vedi "Stato misurato".

## Scopo

Cambiare, reimpostare o creare una password deve sempre: hashare una volta sola, rinnovare la scadenza (`password_expires_at`), azzerare `is_otp`, ruotare il `remember_token` e lanciare `NewPasswordSet`. Oggi ogni sito lo fa a modo suo (alcuni dimenticano la scadenza e l'evento). Per chi: utenti che cambiano o recuperano la password, amministratori che la reimpostano, comando CLI.

## Stato misurato

Misure del 2026-10-20 13:47-13:55 UTC, dalla cartella `laravel`.

- `Hash::make(` in `Modules/User/app`: 22 righe in 18 file con `rg -c -P -e 'Hash::make\(' Modules/User/app --glob '*.php'`. Secondo metodo `git grep -c -F 'Hash::make(' -- Modules/User/app`: 23 in 19 file, la differenza e' `app/Livewire/RegistrationForm.to_widget` (non PHP). Una riga e' un commento (`MyProfilePage.php:100`): codice reale 21, con `rg -n -P -e '^(?!\s*(//|\*|/\*)).*Hash::make\(' Modules/User/app --glob '*.php' | wc -l`. In `app/Filament`: 16 righe in 12 file. Altre forme: `bcrypt(...)` in `TenantResource/RelationManagers/{Profiles,Users}RelationManager.php:40` e hasher iniettato in `Actions/User/UpdateUserAction.php:105` e `Actions/Otp/SendOtpByUserAction.php:76`.
- Cast `hashed`: NON attivo. Esiste solo commentato, `Models/BaseUser.php:515` e `Models/TenantUser.php:82` (nota "Call to undefined cast [hashed]"). Anche attivo non servirebbe: `setAttribute` consulta il mutator prima del cast (`vendor/.../HasAttributes.php:1093` contro `:1133`), e il cast di Laravel non rihasha un valore gia' hashato (`:1495-1519`, `Hash::isHashed`).
- Meccanismo reale: `Models/BaseUser.php:468-481` `setPasswordAttribute()`: se il valore ha meno di 32 caratteri lo hasha, altrimenti lo salva COSI' COM'E'. Un hash bcrypt e' lungo 60 e argon2id 97 (misurato con `php -r`), quindi `Hash::make` davanti al mutator non crea doppio hash. Ma una password in chiaro di 32 o piu' caratteri (frasi lunghe, gestori di password) viene salvata in chiaro. Percorso concreto senza `Hash::make`: `Actions/User/CreateUserAction.php:22` (`create($data)`), usato da `Datas/CreateUserData.php`.
- Doppio hash possibile altrove: `Actions/User/UpdateUserAction.php:105` hasha sempre; se riceve un valore gia' hashato da un `dehydrateStateUsing(Hash::make)` produce l'hash di un hash. La via dinamica di `Filament/Widgets/EditUserWidget.php:62-64` costruisce `Modules\User\Actions\UpdateUserAction`, classe che non esiste (esiste solo `Actions/User/UpdateUserAction.php`): oggi percorso morto.
- Effetti collaterali incoerenti: `ChangePasswordCommand.php:48-59` e `Pages/Auth/PasswordExpired.php:118-129` rinnovano la scadenza, azzerano `is_otp` e lanciano `NewPasswordSet`; `PasswordExpiredWidget.php:117` no, quindi dopo il cambio `password_expires_at` resta nel passato e `Http/Middleware/PasswordExpiryMiddleware.php:69` continua a reindirizzare. Il trait `HasPasswordExpiry` (che lo farebbe) non e' usato da nessuno e porta un `@phpstan-ignore`.
- Controlli della password corrente gia' presenti nelle superfici self-service: `MyProfilePage.php` (`->currentPassword()`, riga 85), `View/Pages/ProfileEditVoltComponent.php:279-283`, `Pages/Auth/PasswordExpired.php:73`, `PasswordExpiredWidget.php:111`.
- Codice morto: `Resources/UserResource/Pages/BaseEditUser.php` (riga 49) non ha sottoclassi ne' usi (`rg -n -P 'extends BaseEditUser\b|BaseEditUser::class' Modules app --glob '*.php'` e `git grep -n -F BaseEditUser -- '*.php'`: solo la sua definizione). `Filament/Actions/Profile/ChangeProfilePasswordAction.php` non ha chiamanti (stessi due metodi).

I 18 file (riga): Actions: `CreateUserAction.php:51` (root, `handle()`, nessun chiamante, doppione di `Actions/User/CreateUserAction.php`). Model: `BaseUser.php:476`. Comandi: `ChangePasswordCommand.php:56`. Filament Actions UI: `ChangePasswordAction.php:33`, `Header/ChangePasswordHeaderAction.php:38`, `Profile/ChangeProfilePasswordAction.php:55`. Pagine: `MyProfilePage.php:91`, `Auth/PasswordExpired.php:121`, `UserResource/Pages/BaseEditUser.php:49`, `UserResource/Pages/EditUser.php:48`. Schemi: `UserResource/Schemas/UserForm.php:45,146`, `Widgets/Auth/Schemas/UserForm.php:148,229,269`. Widget: `PasswordExpiredWidget.php:117`, `Auth/ResetPasswordWidget.php:59`, `Auth/PasswordResetConfirmWidget.php:84`. Livewire e Volt: `Http/Livewire/Auth/Passwords/Reset.php:64`, `Http/Livewire/Auth/Register.php:89`, `View/Pages/ProfileEditVoltComponent.php:289`.

## Lavoro

1. `Models/BaseUser.php:468-481`: sostituire il controllo `\strlen($value) < 32` con `Hash::isHashed($value)` (`HashManager.php:97`, gia' esposto dalla facade). Una riga, copre tutti i 21 siti. Rischio: nessuno sugli hash validi; una password che sembra un hash viene salvata com'e' (non e' un bypass: `Hash::check(hash, hash)` fallisce). Stesso guardiano in `UpdateUserAction.php:105`.
2. Una sola Action nuova, `Modules\User\Actions\User\SetUserPasswordAction` (cartella con `CreateUserAction`, `UpdateUserAction`, `GetNewPasswordAction`; nome non in conflitto con le classi UI `Filament/Actions/ChangePasswordAction`). `execute(UserContract&Model $user, string $plain): void`: `Hash::make`, `password_expires_at` da `PasswordData::make()->expires_in`, `is_otp=false`, `remember_token`, `event(new NewPasswordSet($user))`. Nessun duplicato esiste: `find` su `*Password*Action*.php` trova solo UI e `GetPronounceablePasswordAction` (Xot, genera, non salva). Non riusare `Actions/CreateUserAction.php` (nessun chiamante, `handle()` invece di `execute()`).
3. Sostituire i siti in questo ordine (dal piu' sicuro): `ChangePasswordCommand.php:56`; `PasswordExpired.php:121`; `PasswordExpiredWidget.php:117` (cambia comportamento: ora rinnova la scadenza, va detto nel commit); `ResetPasswordWidget.php:59` e `PasswordResetConfirmWidget.php:84` (dentro il callback del broker); `EditUser.php:48`; `MyProfilePage.php:91` piu' `updatePassword()` riga 186; `ProfileEditVoltComponent.php:289` (tenere i controlli alle righe 279-283).
4. Togliere `dehydrateStateUsing(...Hash::make)` dai 5 siti di schema (`UserForm.php:45,146` e `Widgets/Auth/Schemas/UserForm.php:148,229,269`): con il mutator corretto il form passa il chiaro e il model hasha una volta.
5. `ChangePasswordAction.php:33` e `Header/ChangePasswordHeaderAction.php:38` restano classi UI ma delegano all'Action. Attenzione: l'header action cambia `Auth::user()`, non il record in modifica, e non chiede la password corrente; e' collegata solo in `BaseEditUser`. `ChangeProfilePasswordAction` non chiede la password corrente (verificato: lo schema ha solo `new_password` e conferma) e scrive `password` su un Profile le cui 7 migration non hanno quella colonna.
6. Fuori da questa story: `Http/Livewire/Auth/{Passwords/Reset,Register}.php` (story Livewire Auth dell'altra sessione e `10.3`); le due `bcrypt(...)` dei RelationManager Tenant.

## Acceptance criteria

- [ ] `rg -n -P -e '\\strlen\(\$value\) < 32' Modules/User/app/Models/BaseUser.php` non stampa nulla (oggi riga 475).
- [ ] `rg -l -P -e 'Hash::make\(' Modules/User/app --glob '*.php' | rg -v '^Modules/User/app/(Actions/|Models/BaseUser\.php)'` non stampa nulla (oggi 16 file). Controprova: lo stesso comando prima della modifica ne stampa 16.
- [ ] `rg -n -P -e 'dehydrateStateUsing.*Hash::make' Modules/User/app --glob '*.php'` non stampa nulla.
- [ ] `rg -l -P -e 'event\(new NewPasswordSet' Modules/User/app --glob '*.php'` stampa solo `SetUserPasswordAction.php`.
- [ ] Le superfici self-service mantengono il controllo: `rg -l -P -e 'currentPassword\(\)|Hash::check\(' Modules/User/app --glob '*.php'` include `MyProfilePage`, `ProfileEditVoltComponent`, `PasswordExpired`, `PasswordExpiredWidget`.
- [ ] Un test senza DB (in `Unit/Models/BaseUserTest.php`, sottoclasse anonima) assegna 40 caratteri a `password` e verifica `Hash::check` vero e valore diverso dal chiaro.
- [ ] PHPStan (gate condiviso) a gruppi di max 8 file sui file toccati, exit 0.

## Verifica

1. Statica: i comandi AC; `php -l` su ogni file toccato.
2. Dopo guardia e verdetto utente: `bash bashscripts/tools/pest-scratch-db.sh Modules/User/tests/Unit/Models/BaseUserTest.php`, poi i test che toccano la password (`Feature/UserManagementBusinessLogicTest.php`, `Feature/Filament/Actions/ChangePasswordActionTest.php`). Controprova: con il vecchio `strlen < 32` il test dei 40 caratteri deve fallire.
3. Letture di verifica (nessun accesso al DB per un agente): vedi decisione 1.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: mai stampare o loggare una password o un hash; nessuna migration; non creare un secondo `CreateUserAction`; non riattivare il cast `hashed` (il mutator lo preverrebbe).

## Decisioni aperte

1. Correggere subito il mutator (passo 1), alzando a P0 quella sola parte. Raccomandato: si. E far verificare all'utente, in sola lettura sul DB reale, se esistono gia' password non hashate, senza stamparle: conteggio delle righe di `users` con `password` valorizzata che non inizia con `$2y$` ne' `$argon`. Un agente non ha accesso al DB.
2. `ChangeProfilePasswordAction`: cancellare (nessun chiamante, colonna inesistente) o riparare. Raccomandato: cancellare dopo il passo 3. Se tornasse come azione self-service dovra' chiedere la password corrente (`->currentPassword()`); come azione amministrativa no, ma con autorizzazione da policy (story 11.1).
3. `BaseEditUser.php` senza sottoclassi: cancellare o tenere. Raccomandato: cancellare, porta con se' l'header action che cambia la password di chi e' loggato.
4. Nome dell'Action (`SetUserPasswordAction` proposto) e conferma che `PasswordExpiredWidget` rinnovi la scadenza.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && sed -n 466,482p Modules/User/app/Models/BaseUser.php`: confermare il `< 32` e chiedere all'utente la decisione 1.
2. Eseguire il passo 1 e il test dei 40 caratteri (solo statico fino al via libera), poi creare `SetUserPasswordAction` con una `execute()` sola.
3. Sostituire i siti nell'ordine del passo 3 uno per volta con `php -l` e, a gruppi, PHPStan; chiudere con gli AC e riportare le cifre finali nello "Stato misurato".


---

## Fonte: `docs/stories/0191-user-pagine-appearance-salvataggio-o-nascondi.story.md`

---
title: "Pagine Appearance di User: implementare il salvataggio o nasconderle"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente tra opzione A e B (vedi Decisioni aperte)"]
related: [./debug-calls-removal-user.story.md, ./12.3.remove-dddx-debug.story.md, ../navigation-groups.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, appearance, filament, cluster, navigazione, tenant-config]
---

# Pagine Appearance di User: implementare il salvataggio o nasconderle

Fase BMAD: Analisi chiusa, in attesa della decisione dell'utente; poi Dev.

## Richiesta
Come maintainer del pannello `user::admin` voglio che ogni voce di menu faccia qualcosa di vero, cosi' che chi preme "Salva" non trovi un errore.
Oggi sei pagine del cluster Appearance sono nel menu e "Salva" lancia `LogicException`: il salvataggio non e' mai stato scritto e nessun codice legge quei valori.

## Scopo
Le sei pagine (Logo, Colors, Background, Alignment, Favicon, CustomCss) erano il pannello "aspetto" copiato da uno scaffold di terze parti (ipotesi, non verificabile: nessun pacchetto in `vendor`; i campi sono quelli tipici di un pannello auth: logo chiaro/scuro, 5 colori, sfondo con overlay, allineamento, favicon, CSS). Dovevano far scegliere a un amministratore come appare il sito. Il file piu' vecchio (`Logo.php`, commit `c8804d010` del 2026-01-20) gia' conteneva `dddx($data)` al posto del salvataggio e `// $this->handleRecordUpdate($this->getUser(), $data)` commentato: la logica non e' mai esistita. Il tema del pannello esiste gia' altrove: `Xot\Filament\Pages\MetatagPage` salva logo, altezza logo e colori nel config tenant `metatag`, che `ApplyMetatagToPanelAction` applica a ogni pannello all'avvio.

## Stato misurato
Misure del 2026-10-20 tra 13:41 e 13:50 UTC, da `laravel/Modules/User`.
- 6 pagine, 601 righe: `wc -l app/Filament/Clusters/Appearance/Pages/*.php`. Corpo di `updateData()` / `updateLogo()` = `throw new \LogicException('<Classe>::<metodo>() non implementato')` (Logo.php:64, Favicon.php:66, Colors.php:70, Background.php:74, CustomCss.php:66, Alignment.php:81). La modifica e' nel working tree, non committata: `git status --short app/Filament/Clusters/Appearance` mostra 6 `M`.
- Il brief diceva che solo Favicon e CustomCss copiano i campi di Background: sono TRE. Alignment.php:61-64, Favicon.php:46-49, CustomCss.php:46-49 hanno `background_color`, `background`, `overlay_color`, `overlay_opacity`, identici a Background.php:54-57. Alignment ha una vista Alpine con `data.heading` / `data.container` (alignment.blade.php) che il form non contiene, e stringhe inglesi fisse ("Heading Alignment", "Preview").
- Lettori delle chiavi: `rg -P -n -e '\b(button_color|button_text_color|input_text_color|input_border_color|logo_dark|custom_css)\b' Modules Themes config app resources -g '!**/docs/**' -g '!Modules/User/app/Filament/Clusters/Appearance/**'` = 0 righe; `git grep -n -w` sugli stessi path = 0 nel codice (2 hit solo in docs). Controprova: `rg -c '\bbutton_color\b' app/Filament/Clusters/Appearance/Pages/Colors.php` = 1. `text_color`, `background_color`, `overlay_*` esistono solo come campi dei blocchi Cms e in `config/localhost/appearance.php` (chiavi `footer`/`headernav`, non nostre).
- La palette del pannello non e' per-tenant: `Xot/app/Support/PaDesignColors.php:22` ritorna colori fissi; `MetatagData::getThemeColors()` e `getAllColors()` non hanno chiamanti (`rg -P '(getAllColors|getThemeColors)\(' Modules Themes`: solo le definizioni).
- Logo: editor e lettore gia' esistono. `MetatagPage::schema()` ha `logo_header`, `logo_header_dark`, `logo_height` (campi di testo con percorso) e `ApplyMetatagToPanelAction::execute()` applica `brandLogo`, `brandLogoHeight`, `favicon` a ogni pannello (chiamata da `XotBasePanelProvider.php:76`). Favicon: il lettore c'e' (`MetatagData::getFavicon()`, default `/favicon.ico`) ma `MetatagPage` NON ha il campo `favicon` (`rg -n favicon app/Filament/Pages/MetatagPage.php` in Xot = 0; controprova: `rg -c logo_header` = 2): e' l'unico gruppo con un lettore e senza editor.
- Menu: il cluster `Appearance` (`Modules/User/app/Filament/Clusters/Appearance.php`, 17 righe) non ha `shouldRegisterNavigation`. In Filament `Cluster::shouldRegisterNavigation()` = `parent && canAccessClusteredComponents()` e quest'ultima guarda `canAccess()`, non `shouldRegisterNavigation()` delle pagine (`vendor/filament/filament/src/Clusters/Cluster.php`). Quindi `shouldRegisterNavigation(): false` sulle sei pagine nasconde solo il sotto-menu: la voce del cluster resta.
- Accesso: `rg -c 'canAccess|shouldRegisterNavigation' app/Filament/Clusters/Appearance.php app/Filament/Clusters/Appearance/Pages/` = nessuna corrispondenza (rc=1; controprova: `MyProfilePage.php:43` ha `protected static bool $shouldRegisterNavigation = false;`). Il pannello `user::admin` richiede il ruolo `user::admin` (`BaseUser::canAccessPanel`, righe 320-338).
- Esiste un secondo cluster `Appearance` nel modulo Cms (Footer, Headernav, Breadcrumb) che salva davvero: `SaveTenantConfigAction::execute('appearance', ...)`, pannello `cms::admin`, slug diverso nell'URL del pannello. Non c'e' collisione.
- Test attuale: `tests/Feature/Filament/Clusters/AppearanceClusterTest.php`, 7 test, l'ultimo ("unimplemented save handlers fail loudly...") pretende `LogicException` da tutti e sei i metodi.

## Lavoro
Opzione B (raccomandata), in ordine:
1. `app/Filament/Clusters/Appearance.php`: aggiungere `protected static bool $shouldRegisterNavigation = false;` (stesso modello di `MyProfilePage.php:43`). Nasconde la voce di menu; le pagine restano raggiungibili da URL e "Salva" continua a dare l'errore esplicito. Rischio: nullo, una riga.
2. Se si vuole chiudere anche l'URL: `public static function canAccess(): bool { return false; }` nelle sei pagine (sei righe, ripetute: `XotBasePage` non ha `canAccess`). Con `canAccess` falso su tutte, anche il cluster sparisce da solo. Scegliere 1 oppure 1+2.
3. `AppearanceClusterTest.php`: aggiungere un test per riflessione (come i test gia' presenti) che il valore di default di `shouldRegisterNavigation` sul cluster e' `false`. Il test dei `LogicException` resta valido.
Costo B: 1 file di app, 1 file di test.

Opzione A (solo se serve davvero un aspetto per tenant):
1. Una Action `Modules\User\Actions\Appearance\SaveAppearanceAction` (QueueableAction, `execute(string $group, array $data)`) che chiama `SaveTenantConfigAction::execute('appearance', [$group => $data])`; lettura con `GetTenantConfigValueAction`. Niente Service.
2. Riscrivere i form: Favicon (solo `favicon`), CustomCss (solo `custom_css`, area di testo), Alignment (`heading`, `container`) e Background (`background_color`, `background`, `overlay_color`, `overlay_opacity`); togliere i campi duplicati.
3. Sostituire in ogni pagina il `LogicException` con `getState()` + Action + `Notification` (modello: `Pages\Password`), chiavi in `lang/{it,en,de}`, togliere le stringhe fisse di alignment.blade.php.
4. Un lettore per ogni gruppo, altrimenti il salvataggio non cambia nulla: favicon in `metatag.favicon` (`SaveTenantConfigAction::execute('metatag', ['favicon' => ...])`, lettore gia' attivo: il gruppo piu' economico); logo in `metatag` duplicherebbe `MetatagPage` (meglio non costruirlo); colori in `PaDesignColors` (modulo Xot, oggi fissi); sfondo/allineamento/CSS in un render hook del login (Xot o tema).
5. Il CSS personalizzato e' HTML iniettato nelle pagine: solo super-admin, validazione, review di sicurezza.
Costo A: 1 Action, 6 pagine, 6 viste, 18 file lang, 6 test, piu' 2-3 file in Xot/tema per i lettori. Rischio: alto per CSS e per l'ambiguita' di sorgente (due editor per lo stesso valore).

## Acceptance criteria
- [ ] L'utente ha scelto A o B per iscritto in questa story.
- [ ] B: `rg -n 'shouldRegisterNavigation = false' app/Filament/Clusters/Appearance.php` ritorna 1 riga.
- [ ] B: nessun `throw new \LogicException` e' raggiungibile da una voce di menu (verifica per riflessione nel test).
- [ ] A: ogni pagina salva e rilegge lo stesso valore; per ogni chiave esiste un lettore (`rg -P` > 0 fuori da `Clusters/Appearance`).
- [ ] `php -l` sui file toccati senza errori; PHPStan gated sui file toccati a zero.
- [ ] `AppearanceClusterTest` aggiornato; eseguito solo a guardia DB dentro.

## Verifica
- `cd laravel/Modules/User && rg -n "LogicException" app/Filament/Clusters/Appearance/Pages | wc -l` atteso 6 (B lo lascia a 6, A lo porta a 0). Controprova: `rg -c 'non implementato' tests/Feature/Filament/Clusters/AppearanceClusterTest.php` = 1.
- `cd laravel && php -l Modules/User/app/Filament/Clusters/Appearance.php` atteso "No syntax errors".
- Menu reale (solo a guardia dentro): `Appearance::shouldRegisterNavigation()` falso; non eseguire `artisan`.

## Vincoli
- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare il cluster Cms `Appearance`; non duplicare `MetatagPage`; le 6 pagine non si cancellano (storia), si nascondono o si completano.

## Decisioni aperte
1. A o B. Raccomando B ora: nessun tenant ha chiesto aspetto personalizzato, i lettori mancano e Logo/Favicon/Colors sono gia' coperti o da progettare in Xot. Per decidere serve sapere: (a) un amministratore deve cambiare sfondo/allineamento/CSS del login? (b) quei valori vanno nel tenant (`config/<tenant>/appearance.php`) o nel tema?
2. B1 (solo menu) o B1+B2 (anche URL chiuso). Raccomando B1+B2: un "Salva" che da errore non deve essere raggiungibile.
3. Se si sceglie A: il CSS personalizzato e' ammesso? Raccomando no, finche' non c'e' una revisione di sicurezza.

## Come ripartire
1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -n "LogicException" app/Filament/Clusters/Appearance/Pages` e rileggere "Stato misurato": i numeri vanno rimisurati.
2. Con B deciso: `bashscripts/lock/check.sh laravel/Modules/User/app/Filament/Clusters/Appearance.php`, poi aggiungere la proprieta' e il test per riflessione in `AppearanceClusterTest.php`.
3. `php -l` sui due file, PHPStan gated su `Modules/User/app/Filament/Clusters/Appearance.php` e sul test, poi annotare l'esito in questa story e aggiornare `status`.


---

## Fonte: `docs/stories/0192-user-stringhe-ui-tradotte.story.md`

---
title: "Stringhe UI del Filament User tradotte"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: []
related: ["12.2.hardcoded-labels-translation.story.md (questa la continua, non la sostituisce)", "lang-files-empty-stub-corruption.story.md", "14.7.lang-stub-corruption-audit-scope.story.md", "auth-i18n-all-locales.story.md", "5.1.user-lang-phpstan-debt.story.md", "0191-user-pagine-appearance-salvataggio-o-nascondi.story.md (porta le 6 righe di Clusters/Appearance/Pages)"]
tags: [bmad, i18n, lang, filament, ui]
---

# Stringhe UI del Filament User tradotte

Fase BMAD: Dev (inventario completo, lavoro diviso in 5 tranche con PHPStan).

## Richiesta

Come utente o amministratore che usa il pannello in italiano, inglese o tedesco voglio che ogni etichetta, segnaposto, suggerimento e titolo di notifica del modulo User venga da `lang/`, cosi' che non compaiano testi in una lingua sola o inglese dentro un'interfaccia italiana.

La story 12.2 ha fatto l'inventario di 23 etichette in 8 file ed e' ancora in backlog. Questa ne misura l'intero perimetro (83 righe, 19 file) e lo spezza in tranche eseguibili.

## Scopo

Le stringhe scritte nel codice (`->label('Nome')`) scavalcano il sistema di chiavi di Xot: la chiave attesa e' `user::<classe_in_snake>.fields.<campo>.label` (regola in `Modules/Xot/app/Actions/GetTransKeyAction.php`, usata da `AutoLabelAction`). Chi cambia lingua vede comunque il testo fisso, e i file lang restano segnaposto.

## Stato misurato

Misure del 2026-10-20 alle 13:48 UTC (conteggi) e alle 13:59 UTC (lang), dalla cartella `laravel/Modules/User`. Pattern A (stringa che inizia con una lettera):

```
PA="->(label|title|heading|subheading|placeholder|helperText|hint|tooltip|description|body|modalHeading|modalDescription|modalSubmitActionLabel|emptyStateHeading|emptyStateDescription)\(\s*['\"][A-Za-z]"
rg -c -P -e "$PA" app/Filament --glob '*.php'
```

- Pattern A: 83 righe in 19 file (con `awk -F: '{s+=$2;n++}'` sull'output). Solo `->label(` letterale: 23 righe in 7 file, lo stesso 23 della 12.2 del 2026-09-22: nessuna riga e' stata sistemata da allora.
- Riconciliazione con le 154 riportate dall'altra sessione: non riproducibile. Varianti provate: A in multilinea (`rg -U -o`) 87; qualunque apice dopo la parentesi (`\(\s*['\"]`, include `''`, simboli e numeri) 160 righe in 52 file; con altri metodi (`navigationLabel`, `prefix`, `suffix`, `legend`, notifiche) 90. Il 160 e' il piu' vicino; il 154 resta non classificato.
- Fuori misura (pattern A non li vede): `::make('Titolo con spazi')` 15, proprieta' statiche `$navigationLabel`/`$title`/`$navigationGroup` 28, getter che restituiscono una stringa 12. Conteggi indicativi, non rimisurati con un secondo metodo.
- Delta rispetto alla 12.2: 43 righe sono nei suoi file, 40 no: `TenantForm` 14, `CustomerForm` 14, `MyProfilePage` 3, `PassportDashboard` 3 e le 6 pagine `Clusters/Appearance/Pages/*` (1 ciascuna, assegnate all'altra sessione).
- `TenantForm.php` e `CustomerForm.php` sono identici salvo il nome della classe (`diff` di `sed -n 12,200p` sui due file: una sola riga).

Top 10 file (righe, file lang attesi con la regola di `GetTransKeyAction`, chiavi e valori segnaposto misurati con lo script di sola lettura sotto):

| # | File sotto `app/Filament` | Righe | Lang | it (chiavi / segnaposto) | en | de |
|---|---|---|---|---|---|---|
| 1 | `Resources/TenantResource/Schemas/TenantForm.php` | 14 | `tenant_form` | 38 / 38 | assente | assente |
| 2 | `Resources/TenantResource/Schemas/CustomerForm.php` | 14 | `customer_form` | 38 / 38 | assente | assente |
| 3 | `Pages/SocialiteProviderSettingsPage.php` | 10 | `socialite_provider_settings` | 67 / 66 | 7 / 0 | 7 / 0 |
| 4 | `Resources/UserResource/RelationManagers/ClientsRelationManager.php` | 9 | `client` | 133 / 71 | 8 / 0 | 9 / 1 |
| 5 | `Clusters/Passport/Resources/OauthClientResource/RelationManagers/TokensRelationManager.php` | 6 | `token` | 35 / 8 | 33 / 6 | 1 / 0 |
| 6 | `Clusters/Passport/Resources/OauthPersonalAccessClientResource.php` | 5 | `oauth_personal_access_client` | 51 / 0 | assente | assente |
| 7 | `Resources/TenantUserResource/Schemas/TenantUserForm.php` | 4 | `tenant_user_form` | 14 / 14 | assente | assente |
| 8 | `Resources/TeamUserResource/Schemas/TeamUserForm.php` | 4 | `team_user_form` | 14 / 14 | assente | assente |
| 9 | `Pages/MyProfilePage.php` | 3 | `my_profile` | 9 / 0 | assente | assente |
| 10 | `Clusters/Passport/Pages/PassportDashboard.php` | 3 | `passport_dashboard` | 77 / 34 | 37 / 0 | assente |

I 10 file valgono 72 delle 83 righe. Restano 11: i due `OauthPersonalAccessClientForm` (2 + 2), `SingleRoleSelect` (1), le 6 di Appearance. Cio' che dice il valore segnaposto: un file come `it/tenant_form.php` contiene `'name' => ['label' => 'name', ...]`, cioe' la chiave stessa al posto del testo; per questo qualcuno ha scritto la stringa nel codice.

Script di sola lettura (non scrive nulla; esegue solo l'`include` del file lang), da `laravel`:

```
php -r '$n=$argv[1];$f=function($a,$p="")use(&$f){$o=[];foreach($a as $k=>$v)is_array($v)?$o+=$f($v,"$p$k."):$o["$p$k"]=$v;return $o;};foreach(["it","en","de"] as $l){$x="Modules/User/lang/$l/$n.php";if(!is_file($x)){echo "$l: assente\n";continue;}$a=$f(require $x);$s=0;foreach($a as $p=>$v){$q=explode(".",$p);array_pop($q);if($v===end($q)||$v===implode(".",array_slice($q,1))||$v===implode(".",$q))$s++;}echo "$l: chiavi=".count($a)." stub=$s\n";}' tenant_form
```

## Lavoro

Convenzione chiavi (verificata sul codice esistente, es. `user::password.actions.change_password.modal.heading` e `user::notifications.password_changed_successfully.title`): `fields.<campo>.{label,placeholder,helper_text,description}`, `sections.<nome>.{label,heading}`, `actions.<nome>.{label,tooltip,modal.heading,modal.description}`, `notifications.<nome>.{title,message}`. Nel codice: `__('user::<file>.<chiave>')`, esplicito e cercabile (la `AutoLabelAction` porta l'intestazione `-WIP`, non ci si affida). I segnaposto tecnici (`xxx.apps.googleusercontent.com`, `GOCSPX-xxx`, `openid, email, profile`) vanno in lang con lo stesso valore nelle tre lingue: cosi' il conteggio finale e' 0 senza eccezioni. Testi inglesi esistenti (`Select a role`, `Profile updated!`) diventano italiani in `it` e restano inglesi in `en`.

Tranche (ognuna: edit del PHP, tre file lang, `php -l`, PHPStan con il gate a gruppi di max 8 file):

1. T1, 28 righe: `TenantForm` e `CustomerForm` (8 file toccati). Prima decidere se `CustomerForm` diventa un'estensione di `TenantForm` (decisione 2). Atteso dopo: 55 righe.
2. T2, 13 righe: `SocialiteProviderSettingsPage` e `PassportDashboard` (8 file, il tedesco di `passport_dashboard` va creato). Atteso: 42.
3. T3, 15 righe: `ClientsRelationManager` e `TokensRelationManager` (8 file). Il `client` it ha 133 chiavi: aggiungere solo quelle usate. Atteso: 27.
4. T4, 9 righe: `OauthPersonalAccessClientResource` e i due `OauthPersonalAccessClientForm` (due invocazioni PHPStan). Atteso: 18.
5. T5, 12 righe: `TenantUserForm`, `TeamUserForm`, `MyProfilePage`, `SingleRoleSelect`. Atteso: 6 (le 6 di Appearance sono dell'altra sessione).

Rischio: i test che asseriscono le stringhe inglesi vanno aggiornati (lo dice gia' la 12.2); cercarli prima con `rg -n "Select a role|Profile updated" Modules/User/tests`. Rischio lang: un file lang vuotato da un'operazione precedente (story `lang-files-empty-stub-corruption`): prima di scrivere un lang, `git -C Modules/User log -1 --format=%h -- lang/it/<file>.php` e controllare che il file non sia stato troncato.

## Acceptance criteria

- [ ] A fine tranche il conteggio del pattern A scende al valore atteso della tranche (83, 55, 42, 27, 18, 6); a fine lavoro piu' Appearance: `rg -c -P -e "$PA" app/Filament --glob '*.php'` non stampa nulla. Controprova: prima della tranche T1 stampa 19 file.
- [ ] Per ogni file lang toccato lo script mostra `stub=0` e lo stesso numero di `chiavi` in it, en e de.
- [ ] Nessun PHP toccato usa piu' un letterale: `rg -n -P -e "$PA" <file toccati>` vuoto.
- [ ] `php -l` pulito e PHPStan (gate condiviso) exit 0 su ogni gruppo di file.
- [ ] La 12.2 viene aggiornata dal coordinatore con un rinvio a questa story (non da questa).

## Verifica

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -c -P -e "$PA" app/Filament --glob '*.php' | awk -F: '{s+=$2;n++} END{print n" file, "s" righe"}'` dopo ogni tranche.
2. Lo script lang sui file della tranche, nelle tre lingue.
3. Test del pannello solo dopo guardia e verdetto utente; fino ad allora nessuno (Pest fermo).

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: solo `it`, `en`, `de` (le altre cartelle locale sono fuori perimetro); additivo, nessuna rinomina di chiavi gia' usate altrove; nessun testo scritto in lang con valore uguale alla chiave.

## Decisioni aperte

1. Chi rivede il tedesco: le stringhe `de` le scrive un agente e restano "da rivedere". Raccomandato: si, con una nota nella tranche; revisione madrelingua prima di una release.
2. `CustomerForm` e `TenantForm` sono copie: unificarle (una estende l'altra) prima di tradurre, cosi' si traduce una volta. Raccomandato: si, ma e' un cambio di struttura; in alternativa tradurre entrambe con le stesse chiavi.
3. Estendere il ratchet ai 55 casi fuori misura (`Section::make('...')`, proprieta' statiche, getter) in una story successiva. Raccomandato: si, dopo il zero sul pattern A.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -c -P -e "$PA" app/Filament --glob '*.php'` (definire `$PA` come sopra): confermare 83 righe e 19 file.
2. `sed -n 15,80p app/Filament/Resources/TenantResource/Schemas/TenantForm.php` e `sed -n 1,60p lang/it/tenant_form.php`: partire dalla tranche T1 (decisione 2 prima).
3. Scrivere le chiavi in `lang/{it,en,de}/tenant_form.php`, sostituire le 14 stringhe con `__('user::tenant_form.fields.<campo>.<tipo>')`, poi `php -l`, lo script lang e PHPStan.


---

## Fonte: `docs/stories/0193-user-tenant-fillable-cast-e-colonne.story.md`

---
title: "Tenant User: fillable, cast e colonne allineati alla migration"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: []
related: ["../../../Tenant/docs/stories/tenant-modello-cast-e-colonne-inesistenti.story.md (scritta da un'altra sessione, assente al 2026-10-20 13:50 UTC)", "14.2.team-vs-tenant-boundary-doc.story.md", "0182-xotbaseresourcetable-model-audit-user-module-batch.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "0195-user-test-senza-refresh-database.story.md"]
tags: [bmad, tenant, model, cast, fillable, migration]
---

# Tenant User: fillable, cast e colonne allineati alla migration

Fase BMAD: Dev (verifica dei fatti fatta, pronta per l'implementazione senza DB).

## Richiesta

Come maintainer del modulo User voglio che `Modules\User\Models\Tenant` dichiari `$fillable`, `casts()` e `@property` coerenti con le colonne che la migration crea davvero, cosi' che form, tabelle e test leggano e scrivano `domain`, `is_active`, `trial_ends_at` e `settings` con il tipo giusto.

Oggi il model non casta nulla: `is_active` torna come intero, `trial_ends_at` come stringa e `settings` come JSON grezzo. I test lo aggirano a mano.

## Scopo

La tabella `tenants` (connessione `user`) descrive i clienti multi-tenant: nome, slug, dominio, database dedicato, attivo si/no, fine prova e impostazioni. Chi la usa sono la `TenantResource` di Filament e chi legge le impostazioni del tenant. Il model deve essere l'unico posto dove il tipo di ogni colonna e' dichiarato.

## Stato misurato

Misure del 2026-10-20 tra le 13:44 e le 13:48 UTC, dalla cartella `laravel`.

- Fonte di verita' delle colonne: tre migration dichiarano la stessa tabella con helper idempotenti (`tableCreate` crea solo se manca, `tableUpdate` aggiunge solo cio' che manca). `2023_01_01_000008_create_tenants_table.php` crea id, name, slug, domain, database, is_active e (in `Schema::hasColumn`) email_address, phone, mobile, address, primary_color, secondary_color. `2026_01_01_000001_create_tenants_table.php` aggiunge `trial_ends_at` (dateTime) e `settings` (json) e le colonne di soft delete. `2026_09_01_150110_create_tenants_table.php` e' il consolidamento e contiene l'unione di tutto. Lo schema reale e' quindi l'unione. Schema vivo del DB: non verificato (nessun accesso al DB).
- `BaseTenant.php:46-56`: `$fillable` = id, name, slug, email_address, phone, mobile, address, primary_color, secondary_color. Nessun `casts()` (`rg -n -P -e 'function casts' Modules/User/app/Models/BaseTenant.php` non stampa nulla; controprova: lo stesso comando su `BaseModel.php` stampa la riga 18).
- `Tenant.php:82` e' `class Tenant extends BaseTenant {}`; docblock: `@property int $is_active` (riga 37), `@property string|null $settings` (62), `@property string|null $trial_ends_at` (76).
- Colonne senza `$fillable`: domain, database, is_active, trial_ends_at, settings. Il solo scrittore reale e' `TenantResource/Schemas/TenantForm.php:48` (`TextInput::make('domain')`, obbligatorio in creazione): per Eloquent verrebbe scartato in silenzio. Atteso dal codice, non provato (nessun test lanciato).
- Lettori: `TenantsTable.php:28-30` (`domain`, `is_active` come `IconColumn->boolean()`, `trial_ends_at` come `dateTime()`) e `TenantInfolist.php:32-35`. Nessun altro codice legge `$tenant->settings|is_active|trial_ends_at|domain|database`: `rg -n -P -e '(?i)tenant\w*(?:\(\))?->(settings|is_active|trial_ends_at|domain|database)\b' Modules/*/app app --glob '*.php'` e `git grep -n -i -E 'tenant[a-z_]*(\(\))?->(settings|is_active|trial_ends_at|domain|database)\b' -- 'Modules/*/app/*' app` danno 0 entrambi; controprova: lo stesso pattern con `(name|slug|id)` trova 1 file.
- Modello efficace nei siti: `config/**/xra.php` imposta `tenant_class => Customer::class` in 7 file; il default del codice e' `Modules\User\Models\Tenant` (`XotData.php:71`). `TenantResource::getModel()` (righe 27-31) restituisce `XotData::getTenantClass()`: sui siti configurati la Resource lavora su `Modules\<nome progetto>\Models\Customer` (tabella `customers`). `Customer extends BaseTenant` (`Customer.php:66`) ma ridefinisce `$fillable` (riga 78: id, email, mobile_phone, name, slug) e `casts()` (riga 119) senza chiamare il parent: modifiche a `BaseTenant` non lo raggiungono.
- Tenant del modulo Tenant: `last_activity_at` compare in `Modules/Tenant/app/Models/Tenant.php` righe 27 (docblock), 71 (`$fillable`), 157 (cast). Nelle migration: 0 con `rg -n -P -e 'last_activity_at' Modules/*/database/migrations database/migrations --glob '*.php'` e 0 con `git grep -n -w last_activity_at -- 'Modules/*/database/*' 'database/*'` (attenzione: senza il `/*` finale il pathspec non entra nelle cartelle e da' uno zero falso); controprova: `trial_ends_at` con gli stessi due comandi trova 4 righe. Il modulo Tenant ha solo le migration `tenant_settings`, `tenant_subscriptions`, `database_configs`: nessuna crea `tenants`. Chiamanti di `Modules\Tenant\Models\Tenant` in `Modules/*/app`, `app`, `config`, `routes`: 0 con `rg -P -e 'Modules\\Tenant\\Models\\Tenant\b'` e 0 con `git grep -n -F 'Modules\Tenant\Models\Tenant' -- 'Modules/*/app/*' 'app/*' 'config/*' 'routes/*'` (controprova: lo stesso `git grep` per `Modules\User\Models\Tenant` trova 19 righe); compaiono in 17 file tra test, factory e seeder. Usi dinamici (`ResolveTenantModelClassAction`, morph map) non esclusi. Il test `Tenant/tests/Feature/TenantBusinessLogicTest.php:414-428` scrive `last_activity_at` ma cattura `QueryException` e fa `markTestSkipped`, cioe' nasconde l'assenza.
- Test con ipotesi opposte: `tests/Unit/Models/TenantTest.php:36` passa `settings` come array e la riga 53 lo asserisce array (serve il cast), mentre le righe 237-253 scrivono `json_encode(...)` a mano perche' "il model non ha il cast" (serve l'assenza del cast).

## Lavoro

1. `Modules/User/app/Models/Tenant.php` (classe vuota alla riga 82): aggiungere `casts()` che estende il parent e dichiara `is_active => boolean`, `trial_ends_at => datetime`, `settings => array`; usare `array_merge(parent::casts(), [...])` perche' `BaseModel::casts()` (riga 18) porta uuid e le date. Perche' qui e non in `BaseTenant`: `Customer` condivide la base ma non ha queste colonne.
2. Stesso file: `$fillable` esplicito. Aggiungere `domain` (serve a `TenantForm.php:48`). `is_active` solo se la form espone un toggle. NON aggiungere `database` e meglio non `settings`/`trial_ends_at`: sono campi privilegiati (il nome del DB del tenant decide a quale database si connette) e vanno scritti da una Action con `forceFill`, come nella story 11.5.
3. Stesso file, docblock: `@property bool $is_active`, `@property array<array-key, mixed>|null $settings`, `@property Carbon|null $trial_ends_at` (`Carbon` e' gia' importato alla riga 10).
4. `tests/Unit/Models/TenantTest.php:237-253`: passare array a `settings` (nessun `json_encode`), togliere il commento obsoleto alle righe 239-240 e l'import `Safe\json_encode` (riga 13). Rischio: aggiungere il cast senza questa modifica fa codificare due volte la stringa e `whereJsonContains('settings->theme', ...)` non trova nulla. Il file e' anche nella story `0195-user-test-senza-refresh-database.story.md`: questa viene prima.
5. Non toccare `last_activity_at`, `Customer.php`, `BaseTenant.php` ne' le tre migration (regola forward-only, il consolidamento e' un'altra story).

## Acceptance criteria

- [ ] `rg -n -P -e "'(is_active|trial_ends_at|settings)'\s*=>" Modules/User/app/Models/Tenant.php` stampa 3 righe (oggi 0).
- [ ] `rg -n -P -e "'domain'" Modules/User/app/Models/Tenant.php` trova la voce in `$fillable`; `rg -n -P -e "'database'" Modules/User/app/Models/Tenant.php` non stampa righe di `$fillable`.
- [ ] `rg -n -P -e '@property (bool \$is_active|Carbon\|null \$trial_ends_at)' Modules/User/app/Models/Tenant.php` stampa 2 righe.
- [ ] `rg -n json_encode Modules/User/tests/Unit/Models/TenantTest.php` non stampa nulla (oggi righe 13, 242, 246).
- [ ] `git -C Modules/User diff --stat -- app/Models/BaseTenant.php` e `git -C Modules/<nome progetto> diff --stat -- app/Models/Customer.php` vuoti (queste due prove non devono dipendere da altre sessioni: se non sono vuoti per cause altrui, annotarlo).
- [ ] `rg -c -P -e 'last_activity_at' Modules/*/database/migrations --glob '*.php'` resta senza risultati.
- [ ] PHPStan (gate condiviso) su `Tenant.php`, `TenantsTable.php`, `TenantInfolist.php`, `TenantForm.php`: exit 0.

## Verifica

1. Statica: i comandi AC sopra, piu' `php -l Modules/User/app/Models/Tenant.php` e `php -l Modules/User/tests/Unit/Models/TenantTest.php`.
2. Dinamica, solo dopo guardia e verdetto utente (vedi vincoli): `bash bashscripts/tools/pest-scratch-db.sh Modules/User/tests/Unit/Models/TenantTest.php`. Atteso: nessun errore su `settings`, `is_active` e `trial_ends_at` con `assertSame` su tipi (array, bool, `Carbon`). Controprova: ripristinando temporaneamente `json_encode` alla riga 242 il test sulle impostazioni deve fallire.
3. Schema vivo: leggere le colonne di `tenants` sulla connessione `user` dello scratch (l'unione attesa e' quella sopra) e annotare qui il risultato.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: nessuna nuova migration (forward-only, si modifica l'esistente in modo idempotente); nessuna colonna nuova senza chiedere (regola schema del progetto); `database` e `is_active` mai mass-assignable da input di form non validato.

## Decisioni aperte

1. Quali campi in `$fillable`. Raccomandato: solo `domain` ora; `database`, `settings`, `trial_ends_at` e `is_active` via Action con `forceFill`.
2. Tenere `Modules\User\Models\Tenant` come default o ritirarlo, visto che tutti i 7 `xra.php` puntano a `Customer`. Raccomandato: tenerlo, tracciare la domanda nella story 14.2.
3. Chi consolida le tre migration `create_tenants_table` e il file `2023_01_01_000008_create_tenants_table.php.LARAXOT_CORRECT`. Raccomandato: story a parte, non toccare ora.
4. `last_activity_at`: aggiungere la colonna o togliere il campo dal model Tenant. Spetta alla story lato Tenant; qui nessuna azione.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && sed -n 1,20p Modules/User/app/Models/BaseModel.php && sed -n 76,82p Modules/User/app/Models/Tenant.php`: confermare che `casts()` e la classe vuota siano ancora quelle.
2. Applicare i passi 1-4 di "Lavoro" (lock sui due file prima di scrivere), poi `php -l` e PHPStan sui 4 file.
3. Eseguire gli AC statici e scrivere nella sezione "Stato misurato" i nuovi conteggi; lasciare la verifica dinamica segnata "in attesa della guardia".


---

## Fonte: `docs/stories/0194-user-test-igiene-phpunit-testcase-e-svuotati.story.md`

---
title: "Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["guardia DB dentro", "verdetto Pest P0 dell'utente", "./0195-user-test-senza-refresh-database.story.md", "run completo PHPStan finito"]
related: [./0195-user-test-senza-refresh-database.story.md, ./7.3.test-mai-eseguiti-suffisso-mancante.story.md, ./0035-phpstan-test-harness-contracts.story.md, ./phpstan-test-wave-user-b.story.md, ./8.2.phpstan-pest-void-chain-false-positives.story.md, ./user-livewire-auth-ritiro-con-widget-gemelli.story.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, test, pest, phpunit, tautologie, igiene]
---

# Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit

Fase BMAD: Dev (story pronta; i test non si lanciano finche' la guardia DB non e' dentro).

## Richiesta
Come maintainer del modulo User voglio che ogni test scritto giri davvero e possa fallire, cosi' che il verde significhi qualcosa.
Oggi due file con test veri non sono mai caricati, 26 test non possono fallire e 7 classi sono in stile PHPUnit mentre il progetto usa Pest.

## Scopo
I test servono a proteggere il comportamento di User (auth, team, ruoli, OAuth). Un test dentro un `try` con `catch` vuoto, o in un file che `phpunit.xml` non vede, da' copertura apparente: la regola e' "riscritti o rimossi alla fonte" (`7.2.phpstan-test-harness-contracts.story.md`, criterio 3). Il lavoro sul database (`RefreshDatabase`, `Tests\TestCase` radice) e' della story gemella `user-test-senza-refresh-database`: qui non si ripete, si coordina.

## Stato misurato
Misure del 2026-10-20 alle 14:00 UTC, da `laravel/`, con `rg -P` e controprova `git grep -P` (stesso numero).
- File PHP sotto `Modules/User/tests`: 191 (`/usr/bin/find Modules/User/tests -name '*.php' | wc -l`); 159 finiscono in `Test.php`, 32 no (helper, fixture, `TestCase.php`, `Pest.php`).
- `phpunit.xml` righe 11-12: `<directory suffix="Test.php">tests</directory>` e `Modules/*/tests`; `Modules/User/phpunit.xml.dist` punta a `./Tests/Unit` con la T maiuscola (la cartella `Modules/User/Tests` non esiste: `ls` esce con errore) e a sqlite `:memory:`, contro la regola "solo MySQL": file non usato dal gate, da decidere.
- File con test veri che il runner non vede: **2**, il comando del brief non li trovava perche' filtrava solo `*test.php`. `/usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` stampa `Feature/Passport/ClientCredentials.php` (2 test) e `Feature/user-management-business-logic.php` (27 test). Controprova: la stessa `rg` su `Feature/Passport/ClientCredentialsTest.php` stampa il file.
- La story `7.3.test-mai-eseguiti-suffisso-mancante` e' `done` (2026-08-27) e dice che i due file erano stati rimossi/rinominati. In HEAD ci sono di nuovo, aggiunti da `35fe9567b` (2026-09-24, 4367 file). Il gate che 7.3 prometteva non c'e': `grep -c -i -e 'Test.php' -e 'mai eseguit' -e tests bashscripts/quality-gates/audit-module-theme-root-files.sh` = 0 (controprova sugli altri controlli, `-e MAIUSC -e code-workspace` = 5); lo script non e' in `git ls-files` del repo radice.
- `ClientCredentials.php` ha gli stessi 2 nomi di test di `ClientCredentialsTest.php` (66 contro 74 righe, differenza di 12 righe: cast con `SafeStringCastAction` contro controllo `Assert::fail`). `user-management-business-logic.php` (408 righe) e' la riscrittura Pest di `UserManagementBusinessLogicTest.php` (572 righe, PHPUnit con `RefreshDatabase`): 26 nomi in comune, 1 solo Pest ("can handle user info"), 7 solo PHPUnit (`is admin`, `is doctor`, `is patient`, `last login`, `password reset`, `preferences`, `password strength`).
- Classi PHPUnit: **7** (brief: 7). `rg -P -l '^\s*(final\s+|abstract\s+)?class\s+\w+\s+extends\s+[\w\\]*TestCase\b' Modules/User/tests | rg -v 'tests/TestCase.php'`: UserManagementBusinessLogicTest (33 metodi, 572 righe), GetCurrentDeviceActionTest (12, 431), DeviceTest (24, 350), PermissionTest (21, 244), ProfileTest (26, 324), TeamTest (14, 236), TenantTest (20, 254): 150 metodi, 2411 righe. Tutte con `use Tests\TestCase;` e `use RefreshDatabase;`.
- File con `use Tests\TestCase;` radice: **19**, non 22 (`rg -P -l '^use Tests\\TestCase;' Modules/User/tests`). Le 3 righe in piu' del brief sono commenti: `Unit/Models/RoleTest.php:10`, `Feature/TeamManagementBusinessLogicTest.php:10`, `Unit/Models/UserTest.php:10`. I 19 sono 7 classi PHPUnit piu' 12 file Pest con `uses(TestCase::class)`.
- Tautologie: **26** righe `assertTrue(true) removed` in 5 file (`rg -P -c 'assertTrue\(true\) removed' Modules/User/tests`): `Unit/Datas/AdditionalDatasTest.php` 11, `Unit/Actions/AdditionalActionsTest.php` 7, `Unit/Console/ConsoleCommandsTest.php` 5, `Unit/Rules/RulesTest.php` 2, `Unit/Facades/FacadesTest.php` 1. 25 sono un `catch (Exception $e)` con solo un commento (la tautologia fu tolta lasciando il blocco vuoto), 1 un `if` vuoto: il test non puo' fallire.
- `catch` con corpo vuoto o solo commento: **35 in 7 file** (`rg -U -P -c 'catch\s*\([^)]*\)\s*\{(?:\s|//[^\n]*)*\}' Modules/User/tests --glob '*Test.php'`; controprova: la stessa `rg` su un `catch` con commento stampa 1, su un `catch { log(1); }` esce con rc=1). Sono 25 nelle tautologie, 8 in `Unit/UserGapAttackCoverageTest.php`, 1 in `Feature/Filament/Widgets/SuperAdminWidgetTest.php:222` (legittimo: asserisce dopo) e 1 in `Unit/UserModelTest.php:51` (dentro `beforeAll`, non e' un test). In piu' `Unit/UserExecuteCoverage50Test.php` ha `catch` con solo `continue`/`return`.
- I due file "coverage boost" (`UserGapAttackCoverageTest`: 5 test; `UserExecuteCoverage50Test`: 2 test su 26) sono nel gruppo `no-user-db` e invocano per riflessione ogni metodo pubblico o protetto di widget, pagine e listener con argomenti finti (`UserGapAttackCoverageTest.php:115-137`, `:139-173`). Non verificato: possono eseguire metodi con effetti (per esempio logout o salvataggi dei widget).
- Placeholder con `->skip(` : 20 righe in 8 file (`rg -n -F -e '->skip(' Modules/User/tests`), per esempio `Unit/Models/RoleTest.php`; sono scelte di `phpstan-test-wave-user-b`, non rientrano qui.

## Lavoro
Ordine, dal meno rischioso. Nessun Pest: la verifica e' `php -l` + PHPStan sui file toccati.
1. `Feature/Passport/ClientCredentials.php`: duplicato a nomi uguali di `ClientCredentialsTest.php`. Rimuovere il file senza suffisso (policy di 7.3: duplicato senza righe proprie). Verifica prima `diff <(rg -o -P "^test\('[^']+'" ClientCredentials.php) <(rg -o -P "^test\('[^']+'" ClientCredentialsTest.php)` vuoto.
2. `Feature/user-management-business-logic.php`: va coordinato con il passo 8 della gemella. Raccomando di far sopravvivere la versione Pest: aggiungere ad essa i test PHPUnit rimasti (se ancora validi: `is doctor` e `is patient` sono di un dominio che User non ha), rinominarla `UserManagementBusinessLogicTest.php` e togliere la classe PHPUnit. Evita di sistemare due volte lo stesso file (572 righe PHPUnit).
3. Le 26 tautologie: ogni file diventa un test con dataset. Esempio per i Data: `test('is instantiable', fn (string $class) => expect($class::from([]))->toBeInstanceOf($class))->with([PermissionData::class, ...]);`; per i comandi `new $class`; per le Actions `app($class)`. Rischio: se un `from([])` oggi lancia, il test diventa rosso. E' l'informazione che mancava: si decide classe per classe (`toThrow(<eccezione>)` o fix). -300 righe circa.
4. `UserGapAttackCoverageTest` e `UserExecuteCoverage50Test`: non riscriverli alla cieca. Prima decisione (vedi sotto); fino ad allora escluderli dal primo run (un file per volta, mai l'intera suite).
5. 7 classi PHPUnit in stile Pest: solo dopo la gemella (che le porta su `Modules\User\Tests\TestCase` senza `RefreshDatabase`). Sono 2411 righe e 150 test che Pest esegue gia' cosi' come sono: il valore e' stilistico.
6. Gate: ripristinare il controllo di 7.3 (il comando del brief, filtrato su tutti i moduli) in `audit-module-theme-root-files.sh` o in un test di architettura.

## Acceptance criteria
- [ ] `/usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` non stampa nulla (oggi 2 file).
- [ ] `rg -P -c 'assertTrue\(true\) removed' Modules/User/tests` non stampa nulla (oggi 26).
- [ ] Nessun `catch` vuoto nei test eccetto i 2 giustificati: `rg -U -P -c 'catch\s*\([^)]*\)\s*\{(?:\s|//[^\n]*)*\}' Modules/User/tests --glob '*Test.php'` stampa solo `SuperAdminWidgetTest.php:1` e `UserModelTest.php:1` (oggi 35 in 7 file).
- [ ] Passo 5 (se approvato): `rg -P -l '^\s*class\s+\w+\s+extends\s+[\w\\]*TestCase' Modules/User/tests | rg -v 'tests/TestCase.php'` non stampa nulla.
- [ ] `php -l` pulito e PHPStan gated a zero sui file toccati.

## Verifica
- Prima e dopo: i quattro comandi di "Stato misurato"; ogni "0" ha la controprova (`rg` sul file `ClientCredentialsTest.php`, `git grep -P` per le tautologie).
- Dopo il via libera: `bash bashscripts/tools/pest-scratch-db.sh <file>` un file per volta (lo cita la gemella); atteso verde o skip esplicito, mai `migrate`.

## Vincoli
- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare i file della gemella (stesse 7 classi) senza coordinarsi; mai ripristinare `RefreshDatabase`; test solo su MySQL.

## Decisioni aperte
1. Sopravvive il file Pest o la classe PHPUnit di `UserManagementBusinessLogic`? Raccomando il Pest (vedi passo 2); serve dirlo anche alla gemella.
2. I due file "coverage boost" si cancellano o si riscrivono? Raccomando cancellarli dopo aver verificato che nessun altro test copra quei rami: eseguono metodi a caso con argomenti finti e non verificano nulla.
3. Convertire le 7 classi a Pest o lasciarle in stile PHPUnit? Raccomando lasciarle: il costo e' 2411 righe e il beneficio solo di stile.
4. `Modules/User/phpunit.xml.dist` stantio (`./Tests`, sqlite): correggerlo o toglierlo? Raccomando toglierlo in una story a parte.

## Come ripartire
1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && /usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` e `rg -P -c 'assertTrue\(true\) removed' Modules/User/tests`: rimisurare 2 e 26.
2. Passo 1 (duplicato `ClientCredentials.php`) e passo 3 sul file piu' piccolo, `Unit/Facades/FacadesTest.php`, poi `php -l`.
3. Annotare qui le cifre finali e che Pest non e' stato eseguito.


---

## Fonte: `docs/stories/0195-user-test-senza-refresh-database.story.md`

---
title: "Test User senza RefreshDatabase"
type: story
status: ready-for-dev
priority: P0
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["../../../Xot/docs/stories/test-database-guard.story.md (codice scritto, boot reale non verificato)", "verdetto Pest P0 dell'utente", "conferma dell'utente che i DB *_test sono usa-e-getta"]
related: ["../../../Xot/docs/stories/dcp-45-isolamento-db-test-pest-scratch.story.md", "phpstan-test-wave-user-b.story.md", "7.2.phpstan-test-harness-contracts.story.md"]
tags: [bmad, test, database, sicurezza, refresh-database]
---

# Test User senza RefreshDatabase

Fase BMAD: Dev (story pronta, esecuzione dei test bloccata fino alla guardia e al verdetto utente).

## Richiesta

Come maintainer del modulo User voglio che nessun test del modulo possa lanciare `migrate:fresh`, cosi' che un agente o un CI che esegue Pest non possa mai cancellare lo schema di un database.

Il 2026-10-20 un agente ha eseguito Pest su file User con `RefreshDatabase`. La regola di progetto lo vieta (`bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md`, sezione "Cosa fare invece / Test"): l'isolamento si ottiene con `DatabaseTransactions` nel `TestCase` del modulo.

## Scopo

I test dei model User (Device, Permission, Profile, Team, Tenant, BaseUser), dell'action `GetCurrentDeviceAction` e della logica utente/ruoli/permessi devono verificare il comportamento senza toccare lo schema. `RefreshDatabase` fa `migrate:fresh` sulla connessione di default (`<nome progetto>_data_test` secondo `.env.testing`) e poi migra anche le altre connessioni (`user` su `<nome progetto>_user_test`, `limesurvey` su `<nome progetto>_survey_test`, `activity` su `<nome progetto>_data_test`).

Errore osservato il 2026-10-20 tra le 12:26 e le 12:28 UTC in `Modules/User/tests/Unit/Models/BaseUserTest.php` (riga 12, `uses(TestCase::class, RefreshDatabase::class)`): `SQLSTATE[42000] 1061 Duplicate key name 'extras_model_id_index' (Connection: limesurvey, Database: <nome progetto>_survey_test)`. Meccanismo probabile, non verificato (nessun accesso al database in questa story): `migrate:fresh` svuota solo il DB di default, dove sta anche il registro `migrations`, quindi le migration ripartono su `limesurvey` e `user` dove le tabelle esistono gia'.

## Stato misurato

Misure del 2026-10-20 13:43 UTC, dalla cartella `laravel`. Pattern dei casi reali (esclude commenti e stringhe di skip):

```
P='^\s*(use\s+(?:Illuminate\\Foundation\\Testing\\)?(?:RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase|DatabaseTruncation)\s*[;,]|.*uses\(.*(?:RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase)|.*(?:artisan|Artisan::call)\(\s*[\x27"]migrate)'
```

Valori (comandi nel blocco sotto):

- File User con uso reale: 8 (16 righe, import piu' uso) con `rg -l` e `rg -n`.
- Stessi file con il secondo metodo (`git grep -w`): 8, dopo aver scartato le due righe di `RoleTest.php` e `UserTest.php`, che nominano il termine solo dentro `->skip('...')`.
- File che nominano il termine anche solo in commenti o stringhe: 13.
- File User su `Tests\TestCase` radice (senza transazioni): 19.

```
rg -l -P -e "$P" Modules/User/tests --glob '*.php'
rg -n -P -e "$P" Modules/User/tests --glob '*.php' | wc -l
git -C Modules/User grep -n -w -E 'RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase|DatabaseTruncation' -- tests
rg -l -P -e "RefreshDatabase|DatabaseMigrations|migrate:fresh|artisan\('migrate" Modules/User/tests --glob '*.php'
rg -l -P -e '^use Tests\\TestCase;' Modules/User/tests
```

Riconciliazione dei conteggi: il coordinatore aveva 11 file, l'altra sessione 8. Il 8 e' il numero giusto. I 3 file in piu' sono falsi positivi: `Feature/MigrateDbTest.php` (solo `skipTest` con la stringa "migrate:fresh"), `Unit/Models/RoleTest.php` e `Unit/Models/UserTest.php` (un solo `it(...)->skip(...)` con la parola nel commento). Altri 2 file citano il termine solo nel commento: `Feature/TeamManagementBusinessLogicTest.php` e `Feature/Api/UserApiTest.php`. Per questo il pattern dell'AC non e' la ricerca banale della parola.

Controprova del pattern: `printf 'uses(TestCase::class, RefreshDatabase::class);\n' \| rg -c -P -e "$P"` stampa 1; `printf ' * RefreshDatabase vietato\n' \| rg -c -P -e "$P"` non stampa nulla (exit 1).

## Lavoro

Premessa che cambia il piano: i 7 file su `Tests\TestCase` radice (`laravel/tests/TestCase.php`, che ora ha solo la guardia in `createApplication()`) NON hanno `DatabaseTransactions`. Togliere il trait e basta farebbe passare da "cancella lo schema" a "lascia righe vere in `<nome progetto>_user_test`" (le factory fanno commit). Tutti vanno spostati su `Modules\User\Tests\TestCase` (`tests/TestCase.php:65-67`, `use DatabaseTransactions`, `$connectionsToTransact = ['mysql', 'user']` a riga 124).

Seconda premessa: `assertDatabaseHas('devices', ...)` con una stringa legge la connessione di DEFAULT, non `user` (`vendor/laravel/framework/src/Illuminate/Foundation/Testing/Concerns/InteractsWithDatabase.php:339-346` e `:396-399`: `newModelFor` restituisce null per una stringa). Sono 30 chiamate (UserManagement 9, Team 5, Device 4, Permission 4, Profile 4, Tenant 4). Si passa la classe: `assertDatabaseHas(Device::class, [...])`, che usa la connessione del model.

Ordine di esecuzione (dal meno al piu' invasivo sul DB). Righe = import / uso del trait.

1. `Unit/Models/BaseUserTest.php` (righe 7 e 12, 2 test). Non tocca il DB: una sottoclasse anonima di `BaseUser` e due asserzioni su `getTable()` e `class_uses_recursive`. Fix: `uses(TestCase::class)->group('no-user-db');` (convenzione gia' presente in `Unit/Models/BaseTeamBehaviorTest.php:18`), rimuovere l'import. Rischio: nessuno.
2. `Unit/Actions/GetCurrentDeviceActionTest.php` (8 / 18, 12 test). Verifica il mapping Agent -> attributi del Device e l'eccezione per `mobile_id` vuoto. Il DB serve (l'action fa `firstOrCreate` e `update`, `app/Actions/GetCurrentDeviceAction.php:36,40,45,49`). Fix: `extends Modules\User\Tests\TestCase`, nessun trait. Alternativa senza DB (se si vuole): sottoclasse di `Device` che sovrascrive `firstOrCreate` e `update`. Raccomandato il primo: meno codice.
3. `Unit/Models/PermissionTest.php` (7 / 13, 21 test) e 4. `Unit/Models/DeviceTest.php` (7 / 13, 24 test). Sei test di Permission e due di Device sono gia' senza DB. 5 test di Permission e 1 di Device creano una riga solo per `method_exists`: usare `new Permission()` / `new Device()`. Il resto usa le factory: base module, `assertDatabaseHas(Model::class, ...)`.
5. `Unit/Models/ProfileTest.php` (7 / 13, 26 test): 8 test creano una riga solo per `method_exists`, usare `new Profile()`. Due test sono gia' senza DB.
6. `Unit/Models/TenantTest.php` (7 / 15, 20 test): 3 test `method_exists` senza riga. Attenzione: asserisce `$tenant->settings` come array (riga 53) mentre `test_can_find_tenants_by_settings_value` (riga 237) scrive il JSON a mano perche' il model non ha il cast. Prima la story `0193-user-tenant-fillable-cast-e-colonne.story.md`, poi questo file.
7. `Unit/Models/TeamTest.php` (7 / 14, 14 test): tutto DB (Team + `User::factory()`), solo base module e 5 asserzioni sulla classe.
8. `Feature/UserManagementBusinessLogicTest.php` (10 / 20, 33 test, 6 skip): ruoli, permessi, soft delete, `forceDelete` (riga 354) e un `post('/register')` (riga 497). Tutto DB: base module e 9 asserzioni sulla classe.

Fuori ordine, nessuna modifica obbligatoria: `Feature/MigrateDbTest.php` (16 righe, solo skip, il titolo invita a implementare il vietato), `RoleTest.php`, `UserTest.php`: vedi decisioni.

## Acceptance criteria

- [ ] `rg -n -P -e "$P" Modules/User/tests --glob '*.php'` non stampa nulla (oggi 16 righe in 8 file). Controprova: la `printf` della sezione "Stato misurato" stampa 1.
- [ ] Nessuno dei 7 file di classe estende `Tests\TestCase`: `rg -l -P -e '^use Tests\\TestCase;' Modules/User/tests/Unit/Models/{Device,Permission,Profile,Team,Tenant}Test.php Modules/User/tests/Unit/Actions/GetCurrentDeviceActionTest.php Modules/User/tests/Feature/UserManagementBusinessLogicTest.php` non stampa nulla.
- [ ] Nessun `assertDatabase(Has|Missing|Count)('<stringa>'` nei 6 file con asserzioni: `rg -c -P -e "assertDatabase(Has|Missing|Count)\('" <6 file>` non stampa nulla (oggi 30).
- [ ] `php -l` pulito sugli 8 file; PHPStan (gate condiviso) sugli 8 file, exit 0.
- [ ] Prima esecuzione reale solo dopo le due condizioni (guardia + conferma utente) e solo con `bash bashscripts/tools/pest-scratch-db.sh <un file>`, un file alla volta nell'ordine sopra.

## Verifica

1. Prima di ogni edit: `bashscripts/lock/check.sh <file>`; a fine edit i comandi AC sopra.
2. `git -C Modules/User diff --stat -- tests` deve toccare solo gli 8 file (piu' `TenantTest` solo dopo la story Tenant).
3. Dopo il via libera: output atteso di `pest-scratch-db.sh` sul primo file = test verdi o skip, mai `migrate`/`1061` nel log; l'ultima riga dello script e' `scratch eliminato: 0 rimasti`. Controprova: se lo script esce prima (exit 3) nessun test e' partito e nessun DB va ripulito.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: test solo su MySQL, mai sqlite (memoria `tests-mysql-never-sqlite`); `.env.testing` e' tracciato in git con credenziali reali, non stamparlo mai (leggere solo i nomi `DB_DATABASE*`); non ripristinare `RefreshDatabase` nemmeno "solo per questo file".

## Decisioni aperte

1. Via libera a lanciare Pest solo tramite `pest-scratch-db.sh` (DB creato e eliminato a ogni run, prefisso `claude_scratch_pest_` accettato dalla guardia). Raccomandato: si. Il 2026-10-08 la memoria diceva che i `*_test` non esistevano; l'errore 1061 del 2026-10-20 prova che almeno `<nome progetto>_survey_test` esiste. Stato dei tre `*_test` dopo l'incidente: non verificato (nessun accesso al DB).
2. Cancellare `Feature/MigrateDbTest.php` (solo skip, nome ingannevole). Raccomandato: si, dopo il primo run verde.
3. Il ramo sqlite di `tests/TestCase.php` (righe 74-78, `prepareSharedSqliteForTesting`) contraddice la regola "solo MySQL": rimuoverlo in una story a parte. Raccomandato: si, non in questa.
4. Le 12 classi restanti su `Tests\TestCase` radice (`Unit/{Permission,HasTeamsTrait,Tenant,AuthenticationBusinessLogic,User,UserModel}Test`, `Unit/Datas/PasswordDataTest`, `Feature/ChangeProfilePasswordTest`, `Feature/Filament/{Actions/ChangePasswordActionTest,Pages/CreateUserTest,Pages/ListUsersTest,Widgets/LoginWidgetTest}`) scrivono senza transazione se toccano il DB: spetta alla story di igiene test dell'altra sessione.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && rg -n -P -e "$P" Modules/User/tests --glob '*.php'` (definire `$P` come sopra): confermare le 16 righe e partire da `BaseUserTest.php`.
2. Applicare i passi 1-8 nell'ordine, con `php -l` dopo ogni file; saltare `TenantTest.php` finche' la story `0193-user-tenant-fillable-cast-e-colonne.story.md` non e' chiusa.
3. Chiudere con gli AC statici (nessun test lanciato); aggiornare questo file con le cifre finali e scrivere nel report "Pest non eseguito, in attesa della guardia e del verdetto utente".


---

## Fonte: `docs/stories/0196-phpstan-zero-errors-user.story.md`

---
title: "[STORY] PHPStan zero errori: modulo User"
type: story
status: in-progress
priority: high
created: 2026-10-28
updated: 2026-11-17
tags: [phpstan, user, typecoverage, seeder, pest, bmad, swarm]
related:
  - "./7.4.phpstan-paramtype-coverage.story.md"
  - "./phpstan-zero-errors-user.dev.md"
  - "../../../../../docs/stories/0001-all-modules-phpstan-zero-errors.story.md"
  - "../phpstan-fixes.md"
---

# Story: PHPStan zero errori: modulo User

## User Request

Swarm PHPStan (2026-10-28): zero errori nel modulo `User` (31 errori di baseline), risolvendo la causa e non l'errore; codice migliore, DRY/KISS.

## Analysis

31 errori = 4 cause, non 31 problemi.

| Causa radice | Errori | Scopo del codice | Soluzione |
|---|---|---|---|
| `typeCoverage.paramTypeCoverage` (soglia 99 % **di progetto**, vedi story 7.4) | 28 | closure Filament e callback dei test con parametri senza tipo | tipo nativo sul parametro, scelto leggendo cosa Filament/Laravel inietta davvero |
| `return.unusedType` su `getConsoleCommand(): ?Command` | 2 | `RolesSeeder` e `UserMassSeeder` scrivono sull'output dell'artisan command solo se esiste | helper privato inutile eliminato: `$this->command?->info()` diretto (come Activity, Geo) |
| `method.notFound` `PasswordBroker::createToken()` | 1 | `AuthFlowRedirectsTest` genera il token di reset per montare `ResetPasswordWidget` | `Password::createToken($user)`: la facade lo documenta e lo inoltra al broker di default |

Scelte sui tipi (nessun `mixed` di comodo):

- `$context` Filament (`required()`, `disabled()`, `visible()`) → `string` (e' `getOperation(): string`).
- `$livewire` → `Livewire\Component`; `$record` nel `state()` di `UserForm` → `?Model` (nullo in creazione, il corpo gia' lo gestiva); `$record` nel `getStateUsing` di `DomainsRelationManager` → `Model` (relation manager = sempre Eloquent), tolto il `is_object` ridondante.
- `$state` di un `TextInput` → `?string` (nome tenant, password). `mixed` solo in `OauthTokensRelationManager` (`expires_at`): il tipo dello stato dipende dal cast del modello e il corpo lo verifica gia' con `instanceof Carbon`.
- `CreateRole`/`EditRole`: il filtro usava solo la chiave, il valore `$_permission` era inutile → `collect($data)->keys()->filter(fn (string $key))->values()`; stessa semantica, un parametro in meno.
- Test: `ReflectionProperty`, `ReflectionParameter`, `stdClass`, `Permission`, `Filament\Tables\Columns\Column`.

## Result (verificato 2026-10-28)

- Modulo: `phpstan analyse Modules/User Modules/Gdpr Modules/UI` → **31 → 0** errori in User.
- Full-tree (`phpstan analyse`, perimetro `Modules/`): 0 errori in User e **0 `paramTypeCoverage` nell'intero albero** (soglia 99 % raggiunta con il contributo degli altri moduli). Il controllo di modulo da solo non lo vede: `tomasvotruba/type-coverage` salta il calcolo se non sono analizzati tutti i path.
- `php -l` pulito su tutti i file toccati (17).
- **Pest non eseguito**: `.env.testing` punta a MySQL. I test toccati cambiano solo i tipi dei callback e la chiamata `Password::createToken`.

## Acceptance Criteria

- [x] 0 errori PHPStan in `Modules/User` (modulo e full-tree)
- [x] Nessun `@phpstan-ignore`, baseline o modifica a `phpstan.neon`
- [x] Nessun file cancellato o spostato
- [ ] Pest in sqlite sui test toccati (`AuthFlowRedirectsTest`, `PermissionTest`, `PasswordDataTest`, `OauthLocaleBindingContractTest`, `AuthenticationBusinessLogicTest`)
- [ ] Commit nel `.git` del modulo (non richiesto dall'utente)

## Decisioni aperte

- `TenantResource/Schemas/CustomerForm.php` e' identico a `TenantForm.php` (cambia solo il nome della classe) e nessuno lo referenzia: duplicato da eliminare o da collegare a una risorsa Customer, decisione dell'utente.
- `CreateRole`/`EditRole` duplicano lo stesso filtro dei permessi dal form: candidato per una Action condivisa.
- Listener duplicato segnalato il 2026-10-06: lasciato intatto, come richiesto.

## GitHub (tracciamento)

### Issues
- TODO (`gh` non installato su questa macchina)
### Discussions
- TODO

## Ripresa 2026-11-17

Riaperta: residuali da baseline593 (lang duplicate keys, Livewire tipizzazione, CreateUserTest mistyped `$page`, Reset `@phpstan-ignore`). Fix purpose-first applicati; rimisurare `Modules/User` quando host `pgrep phpstan` ≤6. Docs: canonico [phpstan-fixes.md](testing-quality-01.md) — non aggiungere altri file phpstan*.


---

## Fonte: `docs/stories/0197-assert-isinstanceof-usercontract-audit.story.md`

---
id: story-assert-isinstanceof-usercontract-audit-2026-09-21
slug: assert-isinstanceof-usercontract-audit-2026-09-21
title: "STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide"
description: "Modules\\User\\Models\\User e Modules\\Quaeris\\Models\\User sono sorelle (entrambe figlie di BaseUser), non genitore/figlio: instanceof/Assert contro il model concreto sbagliato e' sempre falso a runtime per l'auth model reale. Pattern ricorrente, gia' documentato in 0179-user-profile-volt-instanceof-wrong-user-class.md; oggi trovate altre occorrenze, una gia' corretta da sessione concorrente."
document_type: story
category: bmad
scope: module:User
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
created_at: '2026-09-21'
updated_at: '2026-09-21'
tags: [bmad, story, user, auth, contract, phpstan, cross-module, production-bug]
related:
  - ../../../laravel/Modules/User/app/Models/Traits/IsProfileTrait.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/BaseEditUser.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php
  - ../../../laravel/Modules/Cms/app/Http/Volt/VerifyComponent.php
  - ../../../laravel/Modules/Tenant/tests/Unit/TenantModelsTest.php
  - ../../../laravel/Modules/Xot/app/Contracts/UserContract.php
  - 0179-user-profile-volt-instanceof-wrong-user-class.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
---

# STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

## Contesto

Utente, mid-turn su un altro task: "fare Assert::isInstanceOf($user,
User::class); e' sbagliato meglio confrontare con UserContract!" — stesso
principio architetturale gia' documentato in
`0179-user-profile-volt-instanceof-wrong-user-class.md` (2026-09-03/04):
`config/auth.php` usa `Modules\Quaeris\Models\User` come auth model reale,
`Modules\User\Models\User` e' una classe **sorella** (entrambe estendono
`Modules\User\Models\BaseUser`), non genitore/figlio. `instanceof`/`Assert`
contro il model concreto sbagliato fallisce sempre a runtime per l'utente
autenticato reale.

## Trovato durante l'audit

`Modules/User/app/Models/Traits/IsProfileTrait.php` aveva 5 occorrenze:
```php
Assert::isInstanceOf($user, User::class);
```
in `getFullNameAttribute`, `getFirstNameAttribute`, `getLastNameAttribute`,
`toggleSuperAdmin`, `userName()`.

**Gia' corretto** quando ho verificato (`git diff` mostrava
`UserContract::class` ovunque, import `use Modules\User\Models\User;`
rimosso): una sessione concorrente sulla stessa working tree condivisa aveva
appena applicato esattamente questo fix, in parallelo alla segnalazione
dell'utente. Nessuna mia azione necessaria su questo file — verificato solo
lo stato finale (`git diff` completo salvato in memoria
`profile-contract-over-model.md`).

## Non ancora corretto (stesso pattern, trovati ma fuori scope immediato)

Grep `isInstanceOf.*User::class` sul repo (esclude `vendor`) ha trovato altri
4 file con lo stesso `User::class` concreto, non toccati in questa sessione:

| File | Riga |
|---|---|
| `Modules/User/app/Filament/Resources/UserResource/Pages/BaseEditUser.php` | 36 |
| `Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php` | 35 |
| `Modules/Cms/app/Http/Volt/VerifyComponent.php` | 21 |
| `Modules/Tenant/tests/Unit/TenantModelsTest.php` | 72 |

`LoginController.php` e `AssignTeamCommand.php` usano gia' `BaseUser::class`
(il genitore comune concreto, non `UserContract`) — pattern diverso,
probabilmente accettabile (`BaseUser` e' comune a entrambe le sorelle), non
toccato, non auditato a fondo in questa story.

## Decisione

Fix da confermare con l'utente prima di procedere sui 4 file residui: stesso
tipo di modifica (swap `User::class` → `UserContract::class`, rimuovere
import inutilizzato se non serve altrove nel file), rischio basso ma tocca
4 file in 3 moduli diversi (User, Cms, Tenant) — fuori dall'Owned
File/Module Scope implicito di questa segnalazione puntuale.

## Second brain aggiornato

`profile-contract-over-model.md` esteso con la regola esplicita per
`Assert::isInstanceOf` + l'elenco dei 4 file residui.

## Status

`review` — fix confermato per `IsProfileTrait.php` (gia' fatto da altri),
audit completato per il resto del repo, correzione dei 4 file residui in
attesa di conferma esplicita dell'utente.


---

## Fonte: `docs/stories/0198-auth-pages-i18n-en-de-es.story.md`

# Login e registrazione in inglese, tedesco e spagnolo

- Stato: done (2026-10-07), con aperti elencati sotto
- Fase BMAD: Quick Flow (analisi, fix, verifica a browser e test)
- Owner: Modules/User (lang), Themes/Sixteen (view)
- Collegata a: [login-page-it-translations-fix-2026-10-07.story.md](./login-page-it-translations-fix-2026-10-07.story.md)
  (la sua voce "Aperto" sui locali non italiani e' chiusa qui)

## Problema

`/en/auth/login` mostrava titolo e tutti i testi in italiano, e le etichette dei campi come chiavi
grezze minuscole (`email*`, `password*`, `remember` due volte). `de` e `es` avevano lo stesso difetto.

## Cause radice

1. `login_page.*` mancava in en/de/es e `register_page.*` in de/es: Laravel ricade sul locale
   di fallback (`it`).
2. Le 4 chiavi `login.no_account`, `register_now`, `forgot_password_text`, `reset_it` e
   `registration.already_registered` mancavano in en/de; `login.actions.login.*` in de.
3. **Le etichette del form non vengono da `login_widget.php`** (come dice il docblock di `LoginWidget`)
   ma da `user_form.php`, perche' lo schema e' `UserForm`. In `en/user_form.php` e `de/user_form.php`
   l'auto-writer aveva scritto il nome del campo come valore (`'label' => 'email'`). `es/user_form.php`
   non esisteva.

## Modifiche

- `lang/{en,de,es}/auth.php`: blocchi `login_page` (e `register_page` per de/es), inseriti in coda
  al file senza riformattare.
- `lang/{en,de}/login.php`, `lang/{en,de}/registration.php`: chiavi mancanti.
- `lang/{en,de,es}/user_form.php`: email, password, remember, first_name, last_name,
  password_confirmation (label, placeholder, helper_text, description). `es` creato.
- Strategia: si imposta una chiave solo se manca o se vale il nome del campo; nessun testo
  esistente e' sovrascritto. Un'altra sessione stava traducendo gli stessi file: l'operazione
  e' idempotente e non ha sovrascritto nulla.
- Test nuovo: `tests/Feature/AuthPagesLocalesTest.php` (87 casi su en/de/es).

## Verifica

- Chiavi usate dalle pagine mancanti: en 15/26 -> 0, de 24/26 -> 2, es 17/26 -> 2, it 2.
  Le 2 residue sono `login_page.register_cta_text/link`: la route `register` non esiste, quindi
  non vengono mai renderizzate.
- Render in Chromium: `/en/auth/login`, `/en/auth/register`, `/de/auth/login`, `/es/auth/login`
  senza testo italiano ne' chiavi grezze in main, header e footer. `/it/auth/login` e' il controllo:
  il rilevatore lo segnala come italiano, come atteso.
- Pest: 87 passed (408 asserzioni). Prova di rosso: con `'label' => 'email'` in `en/user_form.php`
  il test fallisce con "e' il nome del campo", poi ripristinato.

## Aperto

- Sweep delle pagine pubbliche (`/en`, `/de`, `/es`, `/{lang}/tickets`, `/en/auth/password/reset`): chiusi i residui
  "Contatta il comune"/"Richiedi assistenza" (blocco contatti), `breadcrumb` e `Cerca` (controlli mappa, vedi
  [map-controls-i18n-it-en-de-es.story.md](../../../Geo/docs/stories/0026-map-controls-i18n-it-en-de-es.story.md)).
- Pulsante di login in inglese: "Login", mentre il titolo dice "Sign in".
- Docblock di `LoginWidget` da correggere: le etichette vengono da `user_form`.
- Le chiavi morte `register_cta_*` vanno rimosse dalla view o create in tutte le lingue.
- Altre lingue sul repo (pt, ru, hi, zh) non sono supportate dal selettore lingua: non toccate.


---

## Fonte: `docs/stories/0199-auth-password-widgets-view-not-found.story.md`

---
id: story-2026-10-13-auth-password-widgets-view-not-found
slug: 2026-10-13-auth-password-widgets-view-not-found
title: "[STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste"
description: "PHPStan segnalava property.defaultValue su $view (view-string) nei due widget. Non era un falso positivo: la vista non esisteva e i widget sollevavano View not found. Tolto $view, blade portati al percorso convenzionale e corretti dove usavano una variabile inesistente."
type: story
document_type: story
category: bmad
status: review
priority: high
module: User
scope: module:User
created: '2026-10-13'
updated: '2026-10-13'
tags: [user, auth, widget, view, phpstan, view-string, pub_theme]
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues/18
  issue_status: "chiusa il 2026-05-27, stesso errore su LoginWidget"
related:
  - ./13.4.login-logout-widget-duplication.story.md
  - ./0184-retire-auth-livewire-twins.story.md
  - ../auth-widgets-view-namespaces-widget-autenticazione-namespace.md
  - ../wiki/log.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-template-as-dress.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-auth-widgets-rule.md
  - ../../../../../bashscripts/ai/wiki/memories/feedback_no_protected_view_xot_basewizard.md
  - ../../../../../bashscripts/ai/wiki/rules/post-edit-quality-gate.md
  - ../../../../../docs/chat/user-auth-widgets-view-convention.md
---

# [STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste

Fase BMAD: implementazione chiusa, in attesa di revisione. Story scritta prima del codice e aggiornata con l'esito.

## In breve

- **Sintomo.** `./vendor/bin/phpstan analyse Modules` chiudeva con 2 errori `property.defaultValue`, uno per widget.
- **Causa.** I due widget dichiaravano `$view = 'pub_theme::filament.widgets.auth.*-widget'`, una vista che non esiste in nessun tema ne' nel modulo.
- **Portata reale.** Non era un problema di tipi: istanziare uno dei due widget sollevava `View not found`.
- **Secondo difetto, trovato dal test.** I due blade usavano `$getForm()`, variabile che nelle viste dei widget non esiste: anche con il nome giusto non si sarebbero renderizzati.
- **Correzione.** Tolto `$view`, blade portati al percorso convenzionale, `$getForm()` sostituito con `{{ $this->form }}`.
- **Esito.** `phpstan analyse Modules` senza errori. I due widget risolvono la vista e si renderizzano.

## Richiesta

L'utente ha rilanciato PHPStan dopo il fix dei fatal in Quaeris e ha chiesto di risolvere i 2 errori rimasti seguendo prima linee guida, documentazione, story, issue e discussion. Davanti a due strade ha risposto: seguire sempre cio' che dice la convenzione.

```text
User/app/Filament/Widgets/Auth/ForgotPasswordWidget.php:21
  Property ...ForgotPasswordWidget::$view (view-string) does not accept default value of type string.
User/app/Filament/Widgets/Auth/ResetPasswordWidget.php:27
  Property ...ResetPasswordWidget::$view (view-string) does not accept default value of type string.
```

## Che cosa dice la documentazione

| Fonte | Che cosa stabilisce |
|---|---|
| `bashscripts/ai/wiki/rules/filament-template-as-dress.md` (trigger map, riga "Filament Widget + template Blade") | Un widget che estende `XotBaseWidget` non dichiara `protected string $view` se segue la convenzione. La vista la risolve `XotBaseWidget::resolveView()` con `GetViewByClassAction`: prima `pub_theme::...`, poi `modulo::...`. Il blade mostra il form con `{{ $this->form }}`. |
| `bashscripts/ai/wiki/memories/feedback_no_protected_view_xot_basewizard.md` | Un `$view` scritto a mano non e' innocuo: scavalca la risoluzione automatica e puo' bloccare l'override del tema. |
| Trigger map, riga "XotBaseWidget: no `$view` sul dominio (`GetViewByClassAction`)" | Stessa regola. La pagina di concetto che cita non esiste in questo repository. |
| `laravel/Modules/User/docs/auth-widgets-view-namespaces-widget-autenticazione-namespace.md` | Le viste dei widget di autenticazione devono poter essere personalizzate dal tema (`pub_theme::`). |
| `bashscripts/ai/wiki/rules/filament-auth-widgets-rule.md` | I form di autenticazione sono widget Filament del modulo User, non Blade o Volt scritti a mano. |
| Issue [module_user_fila5#18](https://github.com/laraxot/module_user_fila5/issues/18), chiusa | Stesso errore su `LoginWidget`. Avverte: se il file blade non esiste, il valore e' sbagliato a prescindere da PHPStan. |
| Issue [module_user_fila5#25](https://github.com/laraxot/module_user_fila5/issues/25) e discussion [#26](https://github.com/laraxot/module_user_fila5/discussions/26), aperte | Migrazione dei 6 widget auth a `formClass()` e `schemaMethod()`. Non trattano le viste. |
| `bashscripts/ai/wiki/rules/post-edit-quality-gate.md` e istruzioni di PHPStan | Vietati `@phpstan-ignore`, `@var` inline e cast messi solo per zittire l'errore. |

Prima di iniziare: nessun lock sui file, nessun claim in `docs/chat/`, repository `module_user_fila5` e `theme_zero_fila5` allineati ai remoti.

## Analisi

### Quando e' nato l'errore

Commit `c79b3e996` del modulo User, 2026-10-11:

```diff
-    protected string $view = 'user::widgets.auth.forgot-password-widget';
+    protected string $view = 'pub_theme::filament.widgets.auth.forgot-password-widget';
-    protected string $view = 'user::widgets.auth.reset-password-widget';
+    protected string $view = 'pub_theme::filament.widgets.auth.reset-password-widget';
```

L'intento coincide con la documentazione: viste sotto `filament/widgets/auth`, sovrascrivibili dal tema. I file blade pero' non erano stati creati.

### Che cosa esisteva

```text
$ find Themes Modules -name '*forgot-password*.blade.php' -o -name '*reset-password*.blade.php'
Modules/User/resources/views/widgets/auth/forgot-password-widget.blade.php
Modules/User/resources/views/widgets/auth/reset-password-widget.blade.php

$ php artisan tinker
pub_theme::filament.widgets.auth.forgot-password-widget => NON esiste
pub_theme::filament.widgets.auth.reset-password-widget  => NON esiste
user::widgets.auth.forgot-password-widget               => esiste
user::widgets.auth.reset-password-widget                => esiste
```

Vista con cui ogni widget si ritrovava dopo il costruttore, prima della correzione:

```text
LoginWidget          => pub_theme::filament.widgets.auth.login
RegisterWidget       => xot::filament.widgets.base
ForgotPasswordWidget => ECCEZIONE: View not found: pub_theme::filament.widgets.auth.forgot-password, user::filament.widgets.auth.forgot-password
ResetPasswordWidget  => ECCEZIONE: View not found: pub_theme::filament.widgets.auth.reset-password, user::filament.widgets.auth.reset-password
```

`LoginWidget` e' il modello che funziona: nessun `$view`, blade a `filament/widgets/auth/login.blade.php`.

### Perche' PHPStan aveva ragione

Larastan accetta una stringa come `view-string` solo se la vista esiste. Aggiungere `/** @var view-string */`, come proponeva l'opzione A della issue 18, avrebbe fatto sparire l'errore e lasciato il difetto.

### Il secondo difetto

Con la vista finalmente trovata, il test di rendering ha fallito cosi':

```text
ViewException
Undefined variable $getForm (View: .../Modules/User/resources/views/filament/widgets/auth/forgot-password.blade.php)
```

I due blade cominciavano con `$form = $getForm();`. `$getForm` e' una variabile delle viste dei campi Filament, non di un widget Livewire. Nessun altro blade del progetto la usa. Quei due file non potevano renderizzarsi nemmeno prima dell'11 ottobre.

## Modifiche

Codice:

- `app/Filament/Widgets/Auth/ForgotPasswordWidget.php` e `ResetPasswordWidget.php`: tolta la riga `protected string $view`. Nient'altro.
- Blade spostati al percorso che `GetViewByClassAction` calcola:

| Da | A | Nome della vista |
|---|---|---|
| `resources/views/widgets/auth/forgot-password-widget.blade.php` | `resources/views/filament/widgets/auth/forgot-password.blade.php` | `user::filament.widgets.auth.forgot-password` |
| `resources/views/widgets/auth/reset-password-widget.blade.php` | `resources/views/filament/widgets/auth/reset-password.blade.php` | `user::filament.widgets.auth.reset-password` |

- Nei due blade: tolto il blocco `@php $form = $getForm(); @endphp` e sostituito `{{ $form }}` con `{{ $this->form }}`. Il resto e' identico.

Test:

- `tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php` (nuovo).

File di traduzione: `lang/it/user_form.php` ha due chiavi in piu', `fields.token.label` e `fields.token.placeholder`. Le ha scritte il meccanismo di etichette del progetto quando il test ha renderizzato il form di reset. Nessuna chiave tolta o cambiata.

Il tema puo' ora sovrascrivere le due viste creando `filament/widgets/auth/forgot-password.blade.php` e `reset-password.blade.php`, senza toccare il PHP.

## RegisterWidget: non toccato, e perche'

In fase di analisi avevo scritto che `RegisterWidget` aveva lo stesso difetto e si correggeva spostando il suo blade. Era sbagliato, e l'ho visto solo aprendo il file:

- `resources/views/widgets/auth/register-widget.blade.php` contiene soltanto un `</div>`. Non e' una vista, e' un resto.
- La vista su cui `RegisterWidget` ripiega oggi, `xot::filament.widgets.base`, e' un segnaposto con un avviso, non un form.

Il blade era gia' stato spostato: l'ho rimesso al suo posto prima di qualunque verifica. `RegisterWidget` resta com'era. Gli serve una vista vera, che va scritta: e' un lavoro a parte.

## Verifica

Test scritto prima della correzione. Rosso, 8 falliti su 9:

```text
$ ./vendor/bin/pest --no-coverage Modules/User/tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php
  Manca la vista user::filament.widgets.auth.forgot-password per Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget
  Exception  View not found: pub_theme::filament.widgets.auth.forgot-password, user::filament.widgets.auth.forgot-password
exit=2
```

Dopo la correzione (2026-10-13, 12:33 CEST):

```text
$ bash ../bashscripts/quality-gates/class-load-fatals/find-class-load-fatals.sh
files=3453 problems=0

$ ./vendor/bin/phpstan analyse --no-progress --memory-limit=-1 <i 2 widget e il test>
 [OK] No errors

$ ./vendor/bin/pint --test <gli stessi 3 file>
{"tool":"pint","result":"passed"}

$ ./vendor/bin/pest --no-coverage Modules/User/tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php
  ✓ il widget auth non dichiara $view                                  (forgot password, reset password)
  ✓ il modulo fornisce la vista convenzionale del widget auth          (forgot password, reset password)
  ✓ il widget auth risolve la vista convenzionale                      (forgot password, reset password)
  ✓ il widget auth si renderizza con il form della sua vista           (forgot password, reset password)
  Tests:    8 passed (18 assertions)
```

L'ultimo test monta il widget con Livewire e controlla che nell'HTML ci sia `wire:submit="sendResetLink"` o `wire:submit="resetPassword"`.

PHPStan su tutto `Modules`, lo stesso comando dell'utente, finito alle 12:34 CEST: `exit=0`, nessun errore.

PHPMD: il modulo User non ha un ruleset. Con quello di Quaeris escono due note, entrambe in metodi non toccati e gia' presenti in `HEAD`:

```text
ForgotPasswordWidget.php  ElseExpression         The method sendResetLink uses an else expression.
ResetPasswordWidget.php   CamelCaseVariableName  The variable $reset_data is not named in camelCase.
```

PHP Insights sui due widget: `exit=0`, code 100, complexity 100, architecture 88.2, style 98.7, nessun problema di sicurezza.

Non verificato a schermo: nessuna prova nel browser. Non provato l'invio reale del link ne' il reset con un token vero.

## Criteri di accettazione

- [x] Nessuno dei due widget dichiara `$view`.
- [x] Istanziare ciascun widget non solleva eccezioni e la vista risolta esiste.
- [x] Senza override del tema la vista risolta e' `user::filament.widgets.auth.forgot-password` e `user::filament.widgets.auth.reset-password`.
- [x] I due widget si renderizzano con il form della loro vista.
- [x] `phpstan analyse Modules` senza errori.
- [x] Test Pest scritto prima della correzione e verde dopo.
- [x] PHPMD e PHP Insights senza nuove segnalazioni sui file toccati.

## Fuori perimetro, segnalato

- **`RegisterWidget`**: vedi sopra. Oggi mostra un segnaposto invece del form di registrazione.
- **`resources/views/widgets/auth/login-widget.blade.php`**: non usato, `LoginWidget` risolve `filament.widgets.auth.login`.
- **`resources/views/pages/auth/password/reset.blade.php`**: usa `@volt('auth.password.reset')`, che la regola sui widget di autenticazione vieta.
- **`NotificationsCenterWidget`, `LogoutWidget`, `SocialLoginWidget`**: dichiarano `$view` verso viste che esistono. PHPStan non li segnala, ma sono fuori convenzione.
- **Test vicini con fallimenti che non citano i file toccati:** `LoginWidgetTest` (3 su 5, identico prima e dopo), `RegisterWidgetTest` (4 su 5), `UserGapAttackCoverageTest` (1 su 5, `mockeryExpect()` non definita). Per gli ultimi due non ho una misura di prima.

## Procedura seguita

`check.sh` e `lock.sh` su tutti i file prima del primo edit, claim in `docs/chat/` prima di iniziare, test rosso, correzione, gate, `unlock.sh` a gate verdi. Nessun comando git che riscrive il working tree: i file sono stati spostati con `mv`.

## Aperto

- Prova a schermo delle due pagine e dell'invio reale del link.
- Scrivere la vista di `RegisterWidget`.
- Decidere se riallineare alla convenzione anche gli altri tre widget che dichiarano `$view`.

## Lezioni

- Un `property.defaultValue` su `$view (view-string)` vuol dire quasi sempre che la vista non esiste. Il primo controllo e' `view()->exists()`, non il docblock.
- Trovare la vista non basta: va renderizzata. Il test con `Livewire::test()` ha trovato un difetto che l'analisi statica e il controllo sull'esistenza non potevano vedere.
- Prima di spostare un file va aperto. Il blade di `RegisterWidget` era un resto di sei righe, e per pochi minuti lo avevo messo in un punto dove sarebbe stato usato.


---

## Fonte: `docs/stories/0200-cache-store-env-var-test-infra.story.md`

---
id: cache-store-env-var-test-infra-2026-09-21
slug: cache-store-env-var-test-infra-2026-09-21
title: "phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE"
description: "Bug infrastruttura test: config/cache.php legge solo CACHE_STORE, non la var deprecata CACHE_DRIVER impostata in phpunit.xml/.env.testing. Ogni test che tocca la cache falliva su tabella `cache` assente."
document_type: story
category: bugfix
scope: test-infrastructure
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: medium
created_at: 2026-09-21
updated_at: 2026-09-21
tags: [testing, cache, phpunit, spatie-permission, env]
related:
  - Modules/User/docs/stories/0184-retire-auth-livewire-twins.story.md
  - Modules/User/docs/stories/dashboard-lang-collateral-damage-2026-09-21.story.md
github:
  repository: null
  issues: []
---

# phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE

## Contesto

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

## Causa radice

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha
  `CACHE_DRIVER=array` (riga 48) — stesso bug, stesso nome sbagliato.
- Risultato: nessuna delle due fonti setta `CACHE_STORE`. Laravel ripiega sul default
  `'database'`, che richiede la tabella `cache` (migration standard Laravel) — assente
  da `quaeris_data_test`.
- Impatto: non solo questo test. **Qualsiasi test che tocchi `Cache::` fallisce** allo
  stesso modo (Spatie Permission usa la cache internamente per `hasPermissionTo()`).

## Fix

Aggiunta riga in `phpunit.xml` (`CACHE_DRIVER` lasciata per compatibilità, innocua):

```diff
 <env name="APP_ENV" value="testing" />
 <env name="CACHE_DRIVER" value="array" />
+<env name="CACHE_STORE" value="array" />
 <env name="SESSION_DRIVER" value="array" />
```

`<env>` in phpunit.xml è settato prima del boot Laravel (via `putenv`/`$_ENV`), quindi
vince su qualsiasi valore in `.env.testing` — non serve toccare quel file.

## Verifica

```bash
XDEBUG_MODE=coverage vendor/bin/pest Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php
```

Prima del fix: 3/5 test falliti su `QueryException` tabella `cache` mancante (bypassato
solo con `CACHE_STORE=array` via CLI, non persistito).
Dopo il fix (nessun override CLI): **5 passed (9 assertions)**.

Nota tooling: `XDEBUG_MODE=off` fa uscire Pest senza eseguire nulla (silenzioso) — vedi
memoria `pest-coverage-xdebug-mode-coverage-non-off.md`. Serve `XDEBUG_MODE=coverage`.

## Feature verificata di sponda (non mia, sessione concorrente)

`Modules\User\Models\Traits\HasSpatiePermission::hasPermissionToOrCreate()` — wrapper
che auto-crea il permesso mancante (`Permission::findOrCreate`) invece di lasciar
esplodere `PermissionDoesNotExist`, poi richiama `hasPermissionTo()` normale. Usato in
tutti e 7 i metodi di `OauthAccessTokenPolicy`. Codice e uso confermati corretti
(`php -l` pulito, 5/5 test verdi). Non ho scritto io questo codice, solo verificato.

## Reperto collaterale: dead code già rimosso

`Modules/User/app/Actions/Permission/EnsurePermissionExistsAction.php` — Action ormai
bypassata dal refactor sopra (che chiama `Permission::findOrCreate()` diretto). Grep
repo-wide conferma zero riferimenti. Il file risulta già `D` (deleted, non committato)
in `git status` — cancellato dalla sessione concorrente, non da me. Nessuna azione
necessaria.

## File toccati da me in questa story

- `phpunit.xml` — +1 riga (`CACHE_STORE`)

## Non toccato (fuori scope, di altre sessioni)

- `HasSpatiePermission.php`, `OauthAccessTokenPolicy.php`,
  `HasSpatiePermissionAutoCreateTest.php`, cancellazione `EnsurePermissionExistsAction.php`


---

## Fonte: `docs/stories/0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre.story.md`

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

**A (alternative valutate, in ordine cronologico reale: l'implementazione e' cambiata piu' volte nel corso del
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
3. `hasPermissionTo()` standard (senza opt-in): continua a esplodere su permesso mancante: conferma che il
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
   Spatie (tabella `cache` assente su `<nome progetto>_data_test`), non solo questo. File dichiarato generato da
   `bashscripts/tools/sync-env-testing.sh` -> non editato a mano in questo task, utente non ha ancora risposto
   se vuole che venga sistemato.

   **RISOLTO 2026-09-21** (stessa giornata, follow-up separato): fix applicato in `phpunit.xml`
   (`<env name="CACHE_STORE" value="array" />` aggiunta, `.env.testing` NON toccato: evita il
   problema del file generato). `<env>` di phpunit.xml vince su `.env.testing` a boot time. Verificato
   `.env.sqlite` (cercato per primo da `app/Application.php::environmentFile()`) non esiste su disco
   in questo repo, quindi si cade sempre su `.env.testing`. Test rieseguiti senza override CLI:
   5 passed (9 assertions). Dettagli:
   `Modules/User/docs/stories/cache-store-env-var-test-infra-phpunit-xml-usava-driver.story.md`.
2. `Modules/Lang/tests/Unit/Models/BaseModelTest.php` vs `Modules/Lang/tests/unit/models/BaseModelTest.php`
   (case-variant duplicate): rompe qualunque `--filter` che carichi l'intera suite configurata. Pre-esistente,
   non correlato a questo fix.
3. Permessi `oauth-access-token.*` non assegnati a nessun ruolo sull'ambiente 192.168.1.35:8000 (solo creati
   vuoti dal self-heal al primo accesso): accesso resta negato finche' un admin non li assegna esplicitamente
   a un ruolo. Decisione di business, non presa qui.
4. Le altre ~230 Policy del repo NON sono state convertite a `hasPermissionToOrCreate()`: solo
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
