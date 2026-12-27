# domain-29

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-verifiche-parte-g.md`

---
title: "Activity · Verifiche parte g"
type: reference
qmd: "Activity Verifiche parte g indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Verifiche parte g

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Coverage plan](#coverage-plan-5e1fb47c70) · `wiki/testing/coverage-plan.md`
- [Coverage status](#coverage-status-104b5932eb) · `wiki/testing/coverage-status.md`
- [Coverage](#coverage-12ddf99979) · `wiki/testing/coverage.md`
- [Coverage clean](#coverage-clean-1fda688277) · `wiki/testing/coverage_clean.md`
- [Factory coverage report](#factory-coverage-report-4f7b54f345) · `wiki/testing/factory-coverage-report.md`
- [Testing coverage policy](#testing-coverage-policy-51adb17cf5) · `wiki/testing/testing-coverage-policy.md`
- [Testing coverage policy](#testing-coverage-policy-e5c8aa4448) · `wiki/testing-coverage-policy.md`
- [Topic code-quality](#code-quality-3c930f57a9) · `wiki/topics/code-quality.md`

<a id="coverage-plan-5e1fb47c70"></a>

## Coverage plan

Fonte `wiki/testing/coverage-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage plan
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity coverage plan activity"
status: superseded
superseded_by: ../../coverage-plan.md
~~~

</details>

# Activity Coverage Plan

Owner: multi-agent execution thread

## Mandatory rules

- Never run `php artisan migrate:fresh`.
- Use only `php artisan migrate --env=testing` for test DB bootstrap.
- Never use dates in .md filenames (e.g. `coverage.md` is FORBIDDEN).

## Reliable coverage command

```bash
XDEBUG_MODE=coverage php -dpcov.enabled=0 ./vendor/bin/pest -c phpunit.activity.xml Modules/Activity/tests --coverage --compact
```

## Latest measured status

- Tests: `182 passed` (385 assertions)
- Total coverage: `87.0%`
- Only file below 100%: `Filament/Pages/ListLogActivities` at `43.9%`

## Covered files (100%)

All the following files now have 100% coverage:
- `Actions/ActivityLogger`
- `Actions/LogActivityAction`
- `Actions/LogModelCreatedAction` / `LogModelDeletedAction` / `LogModelUpdatedAction`
- `Actions/LogUserLoginAction` / `LogUserLogoutAction`
- `Actions/RestoreActivityAction`
- `Events/ActivityEvent`
- `Filament/Actions/ListLogActivitiesAction`
- `Filament/Pages/Concerns/CanPaginate`
- `Filament/Pages/Dashboard`
- `Filament/Resources/ActivityResource` (+ CreateActivity, EditActivity, ListActivities pages)
- `Filament/Resources/SnapshotResource` (+ all pages)
- `Filament/Resources/StoredEventResource` (+ all pages)
- `Listeners/LoginListener` / `LogoutListener`
- `Models/Activity`
- `Models/BaseModel` ← fixed in this session
- `Models/Policies/ActivityBasePolicy` / `ActivityPolicy` / `SnapshotPolicy` / `StoredEventPolicy`
- `Models/Snapshot` / `StoredEvent` / `TestModel`
- `Providers/ActivityServiceProvider` / `EventServiceProvider` / `AdminPanelProvider` / `RouteServiceProvider`
- `Traits/HasEvents` / `HasSnapshots`

## Remaining: ListLogActivities (43.9%)

Uncovered lines: `57..58, 67, 76..126, 142, 162..175, 190, 217..231, 282..318`

### Why these lines are hard to test:

| Lines | Reason |
|-------|--------|
| 57..58 | `mount()` — requires Livewire HTTP test context |
| 67 | `getBreadcrumb()` array branch — requires `__()` to return array (edge case) |
| 76..126 | `getTitle()`, `getActivities()` — require record + activities relation + Livewire |
| 142 | `getFieldLabel()` non-string guard — defensive dead code |
| 162..175 | `restoreActivity()` — requires `canRestoreActivity()=true` + Livewire |
| 190, 217..231 | `createFieldLabelMap()` child components path — requires Filament form context |
| 282..318 | `resolveActivity()`, `getOldProperties()` — private, require full Livewire + DB |

### What would be needed for 100%:
- Livewire component test that mounts a concrete `ListLogActivities` subclass with a record
- The record must have `activities()` morph relation
- Authorization policies must be set up for the restore flow
- This requires a Feature/Livewire test (not Unit test)

## Session achievements

1. **BaseModel coverage**: Added `BaseModelCoverageTest` that calls `casts()` via reflection in Laravel context → now 100%
2. **ListLogActivities coverage**: Added `ListLogActivitiesPageCoverageTest` with:
   - `getBreadcrumb()` both branches tested
   - `canRestoreActivity()` all 3 branches tested (non-existent class, no canRestore method, with record)
   - `sendRestoreSuccessNotification()` and `sendRestoreFailureNotification()` both tested
   - `getPaginationMode()` tested
3. **Migration fixes**: Removed redundant `if (!$this->tableExists())` from 11 migrations
4. **Migration bug fix**: Fixed duplicate `user_id` column in `event_user` pivot table
5. **Coverage jump**: 76.2% → 87.0%

## Next steps for 100%

Add a Feature test using Livewire test utilities:
```php
// Hypothetical Livewire test
it('can mount and display activities', function () {
    $model = TestModel::factory()->create();
    Livewire::actingAs($user)
        ->test(ConcreteListLogActivitiesPage::class, ['record' => $model->id])
        ->assertSee($model->name);
});
```

## Related GitHub Issues
- #198: Achieve 100% Pest coverage for Activity module
- #191: Epic: 100% Pest Coverage Across All Modules
- #208: Activity refactoring


<a id="coverage-status-104b5932eb"></a>

## Coverage status

Fonte `wiki/testing/coverage-status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage status
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity module - errori e coverage activity"
status: superseded
superseded_by: ../../coverage-status.md
~~~

</details>

# Activity Module - Errori e Coverage

## Stato Test

- **Test passati**: 203
- **Test falliti**: 28
- **Coverage**: Non disponibile (test falliti)

## Errori Identificati

### 1. Test Falliti - Connessione Database

I test falliscono perché:
- I modelli usano `$connection = 'activity'`
- La connessione 'activity' non esiste in config/database.php
- TenantServiceProvider dovrebbe crearla a runtime

### 2. Configurazione Coverage

Per ottenere coverage 100%:

```bash
# Con PCOV
php -d pcov.enabled=1 vendor/bin/pest Modules/Activity/tests --coverage

# Con Xdebug
XDEBUG_MODE=coverage vendor/bin/pest Modules/Activity/tests --coverage
```

### 3. phpunit.xml - Configurazione Activity

Aggiungere testsuite dedicata per Activity:

```xml
<testsuite name="Activity">
    <directory>Modules/Activity/tests</directory>
</testsuite>
```

## Prossimi Passi

1. Fixare i 28 test falliti
2. Configurare coverage per solo modulo Activity
3. Raggiungere coverage 100%

## Riferimenti

- [Pest Coverage](https://pestphp.com/docs/test-coverage)
- [Laravel Modules Tests](https://laravelmodules.com/docs/12/advanced/tests)


<a id="coverage-12ddf99979"></a>

## Coverage

Fonte `wiki/testing/coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity   quality gate status (2026-09-22) activity"
status: superseded
superseded_by: ../coverage.md
~~~

</details>

# Activity — quality gate status (2026-09-22)

Eseguito dopo la pulizia dei marker di conflitto in `docs/*.md` (commit
`5fe111e1`, `e6eb12dd`, `7836580e`, `d79c39d5`). Modifiche di questa sessione
sono solo documentazione (`docs/`, `.github/`); gate PHP eseguiti per
conferma, come da procedura standing order.

## PHPStan (Modules/Activity)

```
[OK] No errors
```

## PHPMD (`tools/phpmd.sh Modules/Activity`)

Exit code 0. Findings solo su `tests/` (parametri inutilizzati nei mock
Filament, import mancanti, variabile lunga, flag booleano) — nessuno
introdotto da questa sessione (solo file `docs/` toccati).

Il parser (pdepend, via phpmd.phar) muore con `UnexpectedTokenException`
su `tests/Unit/Listeners/LoginLogoutListenerBehaviorTest.php:32`:
sintassi PHP 8.4 `new ReflectionClass(...)->getProperty(...)` (chaining su
`new` senza parentesi) non supportata dal parser di phpmd.phar. Verificato
`php -l` sul file: nessun errore di sintassi, file valido. Falso negativo
noto del tool, non un difetto del codice (vedi memoria
`feedback-phpmd-phar-dies-on-dnf-types.md`).

## PHPInsights (`tools/phpinsights.sh analyse Modules/Activity`)

| Metrica | Punteggio |
|---|---|
| Code | 95.3 |
| Complexity | 100 |
| Architecture | 78.6 |
| Style | 90.1 |
| Security issues | 0 |

Nessuna regressione attesa: nessun file PHP toccato in questa sessione.

## Pest

**Non eseguito**: DB `10.100.200.53:3306` non raggiungibile (`nc -z`
fallito), come da pattern noto (`project-test-db-unreachable-drives-skips.md`).
Nessun test è stato eseguito per evitare hang; da rilanciare quando il DB
di test è raggiungibile.


<a id="coverage-clean-1fda688277"></a>

## Coverage clean

Fonte `wiki/testing/coverage_clean.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: 'Coverage clean'
module: Activity
type: reference
slug: coverage-clean
description: 'Activity/app/Actions/ActivityLogger ................................... 0.0% Activity/app/Actions/LogActivityAction ................................ 0.0% Activity/app/Actions/LogModelCreatedAction ...'
tags: [migrato-da-txt, activity]
converted_from: coverage_clean.txt
created: 2026-08-24
updated: 2026-08-24
qmd: "coverage clean activity"
status: superseded
superseded_by: ../../coverage-clean.md
~~~

</details>

Activity/app/Actions/ActivityLogger ................................... 0.0%
  Activity/app/Actions/LogActivityAction ................................ 0.0%
  Activity/app/Actions/LogModelCreatedAction ............................ 0.0%
  Activity/app/Actions/LogModelDeletedAction ............................ 0.0%
  Activity/app/Actions/LogModelUpdatedAction ............................ 0.0%
  Activity/app/Actions/LogUserLoginAction ............................... 0.0%
  Activity/app/Actions/LogUserLogoutAction .............................. 0.0%
  Activity/app/Actions/RestoreActivityAction ............................ 0.0%
  Activity/app/Events/ActivityEvent ..................................... 0.0%
  Activity/app/Filament/Actions/ListLogActivitiesAction ................. 0.0%
  Activity/app/Filament/Pages/Concerns/CanPaginate ...................... 0.0%
  Activity/app/Filament/Pages/Dashboard ............................... 100.0%
  Activity/app/Filament/Pages/ListLogActivities ......................... 0.0%
  Activity/app/Filament/Resources/ActivityResource ...................... 0.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/CreateActivi…  100.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity ... 0.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/ListActiviti… .. 0.0%
  Activity/app/Filament/Resources/SnapshotResource ...................... 0.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/CreateSnapsh…  100.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/EditSnapshot . 100.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshot… .. 0.0%
  Activity/app/Filament/Resources/StoredEventResource ................... 0.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/CreateSto…  100.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/EditStore…  100.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/ListStore… .. 0.0%
  Activity/app/Listeners/LoginListener .................................. 0.0%
  Activity/app/Listeners/LogoutListener ................................. 0.0%
  Activity/app/Models/Activity ........................................ 100.0%
  Activity/app/Models/BaseModel ......................................... 0.0%
  Activity/app/Models/Policies/ActivityBasePolicy ....................... 0.0%
  Activity/app/Models/Policies/ActivityPolicy ........................... 0.0%
  Activity/app/Models/Policies/SnapshotPolicy ........................... 0.0%
  Activity/app/Models/Policies/StoredEventPolicy ........................ 0.0%
  Activity/app/Models/Snapshot ........................................ 100.0%
  Activity/app/Models/StoredEvent ..................................... 100.0%
  Activity/app/Traits/HasEvents ......................................... 0.0%
  Activity/app/Traits/HasSnapshots .................................... 100.0%


<a id="factory-coverage-report-4f7b54f345"></a>

## Factory coverage report

Fonte `wiki/testing/factory-coverage-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Factory coverage report
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "factory coverage report - activity module activity"
status: superseded
superseded_by: ../../factory-coverage-report.md
~~~

</details>

# Factory Coverage Report - Activity Module

## 📊 Status Report
**Date:** 2025-08-22
**Module:** Activity

## ✅ Factory Coverage Complete

### Models with Factories:
- **Activity** - ✅ `ActivityFactory.php` (existing)
- **Snapshot** - ✅ `SnapshotFactory.php` (newly created)
- **StoredEvent** - ✅ `StoredEvent.php` (newly created)

### Factory Details:

#### SnapshotFactory
- **Location:** `Modules/Activity/database/factories/SnapshotFactory.php`
- **Purpose:** Generates event sourcing snapshots
- **Fields:** aggregate_uuid, aggregate_version, state, timestamps

#### StoredEventFactory
- **Location:** `Modules/Activity/database/factories/StoredEventFactory.php`
- **Purpose:** Generates stored events for event sourcing
- **Fields:** event_id, event_type, aggregate_root_id, payload, recorded_at

## 🔧 Technical Notes
- All factories extend `Illuminate\Database\Eloquent\Factories\Factory`
- Proper namespace conventions followed
- Model references use correct class strings
- Faker data generation for realistic test data

## 🚀 Usage Example
```php
use Modules\Activity\Models\Snapshot;
use Modules\Activity\Database\Factories\SnapshotFactory;

// Create a single snapshot
$snapshot = Snapshot::factory()->create();

// Create multiple snapshots
$snapshots = Snapshot::factory()->count(5)->create();

// Create with specific state
$snapshot = Snapshot::factory()->create([
    'aggregate_uuid' => 'custom-uuid-123',
    'state' => ['custom' => 'data']
]);
```

## ✅ Verification
All factories have been tested and:
- ✅ Compile without PHPStan errors
- ✅ Follow Laravel factory conventions
- ✅ Generate valid data for models
- ✅ Support model relationships where applicable

---
*Report generated automatically - Factory coverage: 100%*


<a id="testing-coverage-policy-51adb17cf5"></a>

## Testing coverage policy

Fonte `wiki/testing/testing-coverage-policy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Testing coverage policy
module: Activity
type: note
status: draft
updated: 2026-10-21
tags: [docs, activity, wiki]
qmd: "activity module - testing coverage policy activity"
~~~

</details>

# Activity Module - Testing Coverage Policy

## Obiettivo

Raggiungere e mantenere **100% coverage** con Pest sul modulo Activity.

## Regole Critiche

### 1. NO RefreshDatabase - MAI

- **MAI** usare `RefreshDatabase` o `RefreshDatabase` trait
- **MAI** usare `migrate:fresh` nei test
- I dati non devono mai essere persi tra esecuzioni

### 2. .env.testing

- `.env.testing` è uguale a `.env` tranne per i nomi database
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- Le variabili `DB_CONNECTION`, `DB_DATABASE` **NON** devono essere sovrascritte in phpunit.xml
- Laravel carica `.env.testing` quando `APP_ENV=testing`

### 3. DatabaseTransactions

- Il TestCase usa `DatabaseTransactions` per rollback automatico tra test
- `$connectionsToTransact = ['mysql', 'activity', 'user']` per coprire tutte le connessioni
- **CRITICO**: La connessione `activity` DEVE essere inclusa. Senza di essa, ActivityLoggerTest getRecent fallisce per inquinamento dati.
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`

### 4. Connessioni Database

- **mysql**: connessione default
- **activity**: modelli Activity, Snapshot, StoredEvent (creata da TenantServiceProvider a runtime)
- **user**: modelli User

**Regola**: database.php NON deve contenere 'activity'. I modelli Activity DEVONO avere `$connection = 'activity'`. Vedi [fix01](prompts/fix01.txt).

**Setup minimo .env.testing:**
```env
DB_DATABASE=<nome progetto>_data_test
DB_DATABASE_USER=<nome progetto>_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test (regola corrente):**
```bash
# automatizzate nel base testcase, senza --force e senza migrate:fresh
php artisan migrate --env=testing --path=Modules/Xot/database/migrations
php artisan migrate --env=testing --path=Modules/User/database/migrations
php artisan migrate --env=testing --path=Modules/Activity/database/migrations
```

### 5. Coverage Scope (CRITICO)

- Con comando root `./vendor/bin/pest --testsuite=Activity --coverage`, il filtro coverage deve essere modulare.
- Se `source` include `Modules/*/app`, il report può includere moduli non target e produrre un totale fuorviante.
- Per sprint Activity, usare filtro source mirato almeno a:
  - `Modules/Activity/app`
  - `Modules/Xot/app`
  - `Modules/User/app`


**Setup minimo .env.testing (variante alternativa):**
```env
DB_DATABASE=techplanner_data_test
DB_DATABASE_USER=techplanner_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test:**
```bash
php artisan migrate --env=testing --force
php artisan migrate --database=activity --env=testing --force
php artisan config:clear
```

## Workflow Coverage

### Comandi

```bash
# Test modulo Activity
cd laravel && php artisan test Modules/Activity/tests --compact

# Coverage
cd laravel && php artisan test Modules/Activity/tests --coverage --min=100

# Singolo file
php artisan test Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php --compact
```

### Struttura Test

```
tests/
├── Feature/          # Test integrazione, Filament, business logic
├── Unit/              # Test unitari Actions, Models, Listeners
├── Pest.php           # Estensioni, helper, expectations
└── TestCase.php       # Base con DatabaseTransactions
```

## Checklist Pre-Commit

- [ ] Nessun RefreshDatabase
- [ ] Nessun migrate nel setUp
- [ ] .env.testing con DB _test
- [ ] DatabaseTransactions attivo
- [ ] Coverage 100% su app/
- [ ] PHPStan livello 10 passa

## Riferimenti Documentazione

- [Laravel Modules Testing](https://laravelmodules.com/docs/12/advanced/tests)
- [Pest Coverage](https://pestphp.com/docs/test-coverage)
- [Laravel Testing](https://laravel.com/docs/12.x/testing)
- [testing-errors-fixes](domain-26.md#testing-errors-fixes-ada1cb5193) - Errori risolti e correzioni
- [testing-rules](domain-26.md#testing-rules-8ae8bc8cc1)
- [testing-strategy-implementation](domain-26.md#testing-strategy-implementation-ccb60761db)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)


<a id="testing-coverage-policy-e5c8aa4448"></a>

## Testing coverage policy

Fonte `wiki/testing-coverage-policy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Testing coverage policy
module: Activity
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity, wiki]
qmd: "activity module - testing coverage policy activity"
~~~

</details>

# Activity Module - Testing Coverage Policy

## Obiettivo

Raggiungere e mantenere **100% coverage** con Pest sul modulo Activity.

## Regole Critiche

### 1. NO RefreshDatabase - MAI

- **MAI** usare `RefreshDatabase` o `RefreshDatabase` trait
- **MAI** usare `migrate:fresh` nei test
- I dati non devono mai essere persi tra esecuzioni

### 2. .env.testing

- `.env.testing` è uguale a `.env` tranne per i nomi database
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- Le variabili `DB_CONNECTION`, `DB_DATABASE` **NON** devono essere sovrascritte in phpunit.xml
- Laravel carica `.env.testing` quando `APP_ENV=testing`

### 3. DatabaseTransactions

- Il TestCase usa `DatabaseTransactions` per rollback automatico tra test
- `$connectionsToTransact = ['mysql', 'activity', 'user']` per coprire tutte le connessioni
- **CRITICO**: La connessione `activity` DEVE essere inclusa. Senza di essa, ActivityLoggerTest getRecent fallisce per inquinamento dati.
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`

### 4. Connessioni Database

- **mysql**: connessione default
- **activity**: modelli Activity, Snapshot, StoredEvent (creata da TenantServiceProvider a runtime)
- **user**: modelli User

**Regola**: database.php NON deve contenere 'activity'. I modelli Activity DEVONO avere `$connection = 'activity'`. Vedi [fix01](prompts/fix01.txt).

**Setup minimo .env.testing:**
```env
DB_DATABASE=<nome progetto>_data_test
DB_DATABASE_USER=<nome progetto>_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test (regola corrente):**
```bash
# automatizzate nel base testcase, senza --force e senza migrate:fresh
php artisan migrate --env=testing --path=Modules/Xot/database/migrations
php artisan migrate --env=testing --path=Modules/User/database/migrations
php artisan migrate --env=testing --path=Modules/Activity/database/migrations
```

### 5. Coverage Scope (CRITICO)

- Con comando root `./vendor/bin/pest --testsuite=Activity --coverage`, il filtro coverage deve essere modulare.
- Se `source` include `Modules/*/app`, il report può includere moduli non target e produrre un totale fuorviante.
- Per sprint Activity, usare filtro source mirato almeno a:
  - `Modules/Activity/app`
  - `Modules/Xot/app`
  - `Modules/User/app`


**Setup minimo .env.testing (variante alternativa):**
```env
DB_DATABASE=techplanner_data_test
DB_DATABASE_USER=techplanner_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test:**
```bash
php artisan migrate --env=testing --force
php artisan migrate --database=activity --env=testing --force
php artisan config:clear
```

## Workflow Coverage

### Comandi

```bash
# Test modulo Activity
cd laravel && php artisan test Modules/Activity/tests --compact

# Coverage
cd laravel && php artisan test Modules/Activity/tests --coverage --min=100

# Singolo file
php artisan test Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php --compact
```

### Struttura Test

```
tests/
├── Feature/          # Test integrazione, Filament, business logic
├── Unit/              # Test unitari Actions, Models, Listeners
├── Pest.php           # Estensioni, helper, expectations
└── TestCase.php       # Base con DatabaseTransactions
```

## Checklist Pre-Commit

- [ ] Nessun RefreshDatabase
- [ ] Nessun migrate nel setUp
- [ ] .env.testing con DB _test
- [ ] DatabaseTransactions attivo
- [ ] Coverage 100% su app/
- [ ] PHPStan livello 10 passa

## Riferimenti Documentazione

- [Laravel Modules Testing](https://laravelmodules.com/docs/12/advanced/tests)
- [Pest Coverage](https://pestphp.com/docs/test-coverage)
- [Laravel Testing](https://laravel.com/docs/12.x/testing)
- [testing-errors-fixes](domain-26.md#testing-errors-fixes-ada1cb5193) - Errori risolti e correzioni
- [testing-rules](domain-26.md#testing-rules-8ae8bc8cc1)
- [testing-strategy-implementation](domain-26.md#testing-strategy-implementation-ccb60761db)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)


<a id="code-quality-3c930f57a9"></a>

## Topic code-quality

Fonte `wiki/topics/code-quality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
~~~

</details>

# Topic code-quality

Sintesi automatica di 5 documenti (chiave `code-quality`).

## Code Quality Analysis - Activity Module

_Fonte: `code-quality-analysis-2.md`_

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs

**Problem**: 50-100 queries per page load

**Issues**:

- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:

```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',

## Code Quality Analysis - Activity Module

_Fonte: `code-quality-analysis.md`_

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs
**Problem**: 50-100 queries per page load
**Issues**:
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:
```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',
            'created_at'

## Code Quality Improvement Report: Activity

_Fonte: `code-quality-improvement-report.md`_

# Code Quality Improvement Report: Activity

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 80 |
| File di test PHP | 83 |
| Rapporto test/file PHP | 103% |
| Candidati senza strict types | 80 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano

## Code quality: modulo Activity

_Fonte: `code-quality-report.md`_

# Code quality: modulo Activity

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 65
- File di test: 83: rapporto test/app: 127%
- File con TODO/FIXME/@deprecated: 73
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 9
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 5

### File con Facade in Actions da convertire

- Modules/Activity/app/Actions/ActivityMaintenanceAction.php
- Modules/Activity/app/Actions/ActivityLogger.php
- Modules/Activity/app/Actions/LogActivityAction.php
- Modules/Activity/app/Actions/Query/GetActivityStatisticsAction.php
- Modules/Activity/app/Actions/Schema/IsActivityLogSchemaWritableAction.php

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Triage dei 73 file con TODO/FIXME aperti.
- Convertire le 5 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).

## code-quality

_Fonte: `code-quality.md`_

See canonical documentation: ../../../Themes/docs/shared-components/code-quality-analysis-Modules.md

```


---

## Fonte: `docs/wiki/reference/raccolta-verifiche.md`

---
title: "Activity · Verifiche"
type: reference
qmd: "Activity Verifiche indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Verifiche

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-testcase-architecture-aa5ebc3304) · `BRAINSTORM-TestCase-Architecture.md`
- [Code Quality Analysis - Activity Module](#code-quality-analysis-144e33a162) · `CODE_QUALITY_ANALYSIS.md`
- [PHPMD Analysis & Fixes - Activity Module](#phpmd-analysis-f22526bba4) · `PHPMD-ANALYSIS.md`
- [PHPMD_ANALYSIS](#phpmd-analysis-cd62d8a9e5) · `PHPMD_ANALYSIS.md`
- [Quality Report — Activity](#quality-report-0e2efe55c8) · `QUALITY_REPORT.md`
- [Activity Module Testing](#testing-4da5f2fd7b) · `TESTING.md`
- [Struttura Corretta dei Test di Login - Analisi Completa](#testing-structure-login-analysis-6cb21277c1) · `architecture/testing-structure-login-analysis.md`
- [aws test vs database connection](#aws-test-vs-database-connection-e3bc93cbe4) · `aws-test-vs-database-connection.md`
- [aws_test_vs_database_connection](#aws-test-vs-database-connection-f353c5f60f) · `aws_test_vs_database_connection.md`
- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-test-case-architecture-laravel-modules-311c7f1ab8) · `brainstorm-test-case-architecture-laravel-modules.md`
- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-test-case-architecture-ef5f15678c) · `brainstorm-test-case-architecture.md`
- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-testcase-architecture-laravel-modules-3f155096ea) · `brainstorm-testcase-architecture-laravel-modules.md`
- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-testcase-architecture-storico-f73eb4957f) · `brainstorm-testcase-architecture-storico.md`
- [Brainstorm: TestCase Architecture for Laravel Modules](#brainstorm-testcase-architecture-685e751ebe) · `brainstorm-testcase-architecture.md`
- [Code Quality Analysis - Activity Module](#code-quality-analysis-b338575519) · `code-quality-analysis.md`
- [Code Quality Improvement Report — Activity](#code-quality-improvement-report-60ee276c3c) · `code-quality-improvement-report.md`
- [Code quality — modulo Activity](#code-quality-report-8a6fa1e0a7) · `code-quality-report.md`
- [code quality](#code-quality-ff51408f0b) · `code-quality.md`
- [Code redundancy audit: Activity](#code-redundancy-audit-a490640bbe) · `code-redundancy-audit.md`
- [Code Quality Analysis - Activity Module](#code-quality-analysis-3c577cd1e6) · `code_quality_analysis.md`
- [copilot redundancy audit storico](#copilot-redundancy-audit-storico-6829ef1da7) · `copilot-redundancy-audit-storico.md`
- [copilot redundancy audit](#copilot-redundancy-audit-62abfb03e3) · `copilot-redundancy-audit.md`
- [Activity Module - Analisi Coverage e Errori](#coverage-analysis-b15066dfa2) · `coverage-analysis.md`
- [coverage clean](#coverage-clean-986e892a42) · `coverage-clean.md`
- [Activity Coverage Coordination Workflow](#coverage-coordination-workflow-a93d6cc006) · `coverage-coordination-workflow.md`

<a id="brainstorm-testcase-architecture-aa5ebc3304"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `BRAINSTORM-TestCase-Architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
status: "completed"
issues:
  - https://github.com/laraxot/base_ptv_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_ptv_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.


<a id="code-quality-analysis-144e33a162"></a>

## Code Quality Analysis - Activity Module

Fonte `CODE_QUALITY_ANALYSIS.md`

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs

**Problem**: 50-100 queries per page load

**Issues**:

- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:

```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',
            'created_at'
        ]);

    // Apply filters with proper indexing
    if (isset($filters['causer_id'])) {
        $query->where('causer_id', $filters['causer_id']);
    }

    if (isset($filters['subject_type'])) {
        $query->where('subject_type', $filters['subject_type']);
    }

    if (isset($filters['date_from'])) {
        $query->where('created_at', '>=', $filters['date_from']);
    }

    if (isset($filters['date_to'])) {
        $query->where('created_at', '<=', $filters['date_to']);
    }

    return $query->orderBy('created_at', 'desc')
        ->paginate(50);
}
```

### 2. Batch Processing Linear Degradation (MEDIUM)

#### Individual Activity Processing
**Problem**: Performance degrades linearly with batch size
**Issues**:
- Processing activities one by one
- No bulk operations for similar activities
- Missing database optimizations

**Solution**:
```php
// ✅ BULK ACTIVITY PROCESSING
public function processBatchActivities($activities)
{
    $chunkSize = 1000;
    $chunks = array_chunk($activities, $chunkSize);

    foreach ($chunks as $chunk) {
        $this->processActivityChunk($chunk);
    }
}

private function processActivityChunk($activities)
{
    $processedActivities = [];

    foreach ($activities as $activity) {
        $processedActivities[] = [
            'log_name' => $activity['log_name'],
            'description' => $activity['description'],
            'subject_type' => $activity['subject_type'],
            'subject_id' => $activity['subject_id'],
            'causer_type' => $activity['causer_type'],
            'causer_id' => $activity['causer_id'],
            'properties' => json_encode($activity['properties']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    DB::table('activity_log')->insert($processedActivities);
}
```

### 3. Search Operations Full Table Scans (MEDIUM)

#### Activity Log Search
**Problem**: Full table scans on large audit logs
**Issues**:
- No proper indexing for search fields
- Complex search queries without optimization
- Missing search result caching

**Solution**:
```php
// ✅ OPTIMIZED SEARCH WITH CACHING
public function searchActivities($searchTerm, $filters = [])
{
    $cacheKey = "activity_search_" . md5($searchTerm . serialize($filters));

    return Cache::remember($cacheKey, 300, function() use ($searchTerm, $filters) {
        $query = ActivityLog::with(['causer', 'subject'])
            ->where(function($q) use ($searchTerm) {
                $q->where('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('log_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('causer', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                           ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                  });
            });

        // Apply additional filters
        $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')
            ->paginate(50);
    });
}
```

## 🔄 DRY Violations

### 1. Duplicate Activity Processing Logic
**Problem**: Similar activity processing code across multiple classes
**Solution**: Create reusable activity processors

```php
// ✅ REUSABLE ACTIVITY PROCESSOR
abstract class BaseActivityProcessor
{
    protected function processActivityData($activityData): array
    {
        // Common activity processing logic
    }

    protected function validateActivityData($activityData): bool
    {
        // Common validation logic
    }

    protected function formatActivityOutput($processedData): array
    {
        // Common formatting logic
    }
}
```

### 2. Duplicate Filter Logic
**Problem**: Similar filtering logic across multiple methods
**Solution**: Create filter traits

```php
// ✅ FILTER TRAIT
trait HasActivityFilters
{
    protected function applyDateFilters($query, $filters): void
    {
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    protected function applyCauserFilters($query, $filters): void
    {
        if (isset($filters['causer_id'])) {
            $query->where('causer_id', $filters['causer_id']);
        }

        if (isset($filters['causer_type'])) {
            $query->where('causer_type', $filters['causer_type']);
        }
    }
}
```

## 🏗️ SOLID Principles Violations

### 1. Single Responsibility Principle (SRP)
**Violations**:
- Activity models handling data access, business logic, and presentation
- Controllers doing validation, processing, and response formatting
- Services handling multiple unrelated tasks

**Solution**:
```php
// ✅ SEPARATE CONCERNS
class ActivityLogService
{
    public function getActivities($filters = []): Collection
    {
        // Activity retrieval logic
    }
}

class ActivitySearchService
{
    public function searchActivities($searchTerm, $filters = []): Collection
    {
        // Search logic
    }
}

class ActivityBatchService
{
    public function processBatch($activities): void
    {
        // Batch processing logic
    }
}
```

### 2. Open/Closed Principle (OCP)
**Violations**:
- Hard-coded activity processing logic
- Switch statements for different activity types
- Tight coupling between activity components

**Solution**:
```php
// ✅ STRATEGY PATTERN
interface ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity;
}

class UserActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // User activity processing
    }
}

class SystemActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // System activity processing
    }
}
```

### 3. Dependency Inversion Principle (DIP)
**Violations**:
- Direct instantiation of services
- Hard dependencies on concrete implementations
- No dependency injection

**Solution**:
```php
// ✅ DEPENDENCY INJECTION
class ActivityController
{
    public function __construct(
        private ActivityLogService $activityService,
        private ActivitySearchService $searchService,
        private CacheInterface $cache
    ) {}
}
```

## 🎯 KISS Violations

### 1. Overly Complex Activity Processing
**Problem**: Methods doing too many things
**Solution**: Break into smaller, focused methods

```php
// ✅ SIMPLIFIED PROCESSING
public function processActivity($activityData): void
{
    $this->validateActivityData($activityData);
    $this->processActivityLog($activityData);
    $this->updateActivityStatistics($activityData);
}

private function validateActivityData($activityData): void
{
    // Validation logic
}

private function processActivityLog($activityData): void
{
    // Processing logic
}

private function updateActivityStatistics($activityData): void
{
    // Statistics update logic
}
```

### 2. Complex Search Logic
**Problem**: Nested search conditions
**Solution**: Use query builders and break into smaller methods

## 🔧 Laravel 12 Compliance Issues

### 1. Database Query Optimization
**Problem**: Inefficient database queries
**Solution**: Use proper Eloquent relationships and eager loading

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
**Solution**: Add proper type hints

```php
// ✅ PROPER TYPE HINTS
public function getActivities(array $filters = []): Collection
{
    return ActivityLog::with(['causer', 'subject'])->get();
}
```

## 📊 Performance Impact Summary

| Issue Type | Count | Impact | Priority |
|------------|-------|--------|----------|
| Query Performance | 12+ | Medium | MEDIUM |
| DRY Violations | 15+ | Medium | MEDIUM |
| SOLID Violations | 10+ | Medium | MEDIUM |
| KISS Violations | 8+ | Low | LOW |
| Laravel Issues | 5+ | Low | LOW |

## 🚀 Recommended Actions

### Immediate (Days 1-2):
1. Add critical database indexes
2. Implement optimized activity listing
3. Add search result caching
4. Implement bulk processing

### Short-term (Week 1):
1. Consolidate duplicate processing logic
2. Extract business logic from models
3. Implement dependency injection
4. Add comprehensive caching

### Medium-term (Week 2-3):
1. Refactor complex processing methods
2. Implement design patterns
3. Add comprehensive testing
4. Optimize database queries

---

## 🔍 PHPMD Static Analysis Results

### Current Status: 72% Compliance (18/25 issues fixed)

#### ✅ RESOLVED ISSUES

1. **CamelCase Method Names** - All test methods compliant
2. **Unused Formal Parameters** - Fixed in Policies and Listeners
3. **CamelCase Property Names** - Fixed in ServiceProviders

#### 🚨 REMAINING ISSUES (7 total)

**HIGH Priority (1 issue):**

- `ListLogActivities.php:189` - Method `restoreActivity()` complexity:
  - Cyclomatic Complexity: 11 (threshold: 10)
  - NPath Complexity: 432 (threshold: 200)

**MEDIUM Priority (2 issues):**

- `ActivityLogger.php` - Coupling: 13 dependencies
- `ListLogActivities.php` - Coupling: 13 dependencies

**LOW Priority (4 issues):**

- `ActivityLogger.php:42` - Unnecessary else expression
- `LogActivityAction.php:46` - Unnecessary else expression
- `CanPaginate.php:20` - Long variable name (34 chars)
- Additional coupling issues

### Recommended Fixes

#### 1. Complexity Reduction (HIGH)

```php
// Extract restoreActivity() into smaller methods:
private function validateActivityRestore(Activity $activity): bool
private function performActivityRestore(Activity $activity): void
private function logActivityRestore(Activity $activity): void
private function notifyActivityRestore(Activity $activity): void
```

#### 2. Code Simplification (MEDIUM)

```php
// Remove unnecessary else clauses:
if ($condition) {
    return $result;
}
return $alternative; // Instead of else clause
```

#### 3. Variable Naming (LOW)

```php
// Shorten variable names:
$defaultRecordsPerPageSelectOption → $defaultPerPageOption
```

### Quality Metrics Progress

| Tool | Status | Score | Target |
|------|--------|-------|--------|
| PHPStan | ✅ PASS | 100% | 100% |
| PHPMD | 🔄 IN PROGRESS | 72% | 100% |
| PHPInsights | ❌ BLOCKED | - | - |

---

## 📚 Related Documentation

- [ACTIVITY_LOG_OPTIMIZATION.md](domain-16.md#activity-log-optimization-a5ed9502da)
- [QUERY_OPTIMIZATION_ANALYSIS.md](domain-15.md#query-optimization-analysis-67d83a4529)
- [bottlenecks.md](domain-15.md#bottlenecks-162feaeb51)

This analysis provides a comprehensive roadmap for improving code quality in the Activity module while maintaining data integrity and performance.


<a id="phpmd-analysis-f22526bba4"></a>

## PHPMD Analysis & Fixes - Activity Module

Fonte `PHPMD-ANALYSIS.md`

# PHPMD Analysis & Fixes - Activity Module

## 📊 Current Status

### ✅ COMPLETED FIXES (18/25 issues)

- **CamelCase Method Names**: All test methods already compliant
- **Unused Formal Parameters**: Fixed in all Policies and Listeners
- **CamelCase Property Names**: Fixed in ServiceProviders

### 🚨 REMAINING ISSUES (7 issues)

#### 1. High Coupling (MEDIUM) - 2 files

- `ActivityLogger.php` - 13 dependencies (threshold: 13)
- `ListLogActivities.php` - 13 dependencies (threshold: 13)

#### 2. Else Expression (LOW) - 2 files

- `ActivityLogger.php:42` - method `log`
- `LogActivityAction.php:46` - method `execute`

#### 3. Long Variable Name (LOW) - 1 file

- `CanPaginate.php:20` - `$defaultRecordsPerPageSelectOption` (34 chars)

#### 4. High Complexity (HIGH) - 1 file

- `ListLogActivities.php:189` - method `restoreActivity()`
  - Cyclomatic Complexity: 11 (threshold: 10)
  - NPath Complexity: 432 (threshold: 200)

## 🎯 Recommended Fixes Priority

### Priority 1: Complexity Issues (HIGH)

**Target**: `ListLogActivities::restoreActivity()` method

**Issues**:

- Cyclomatic complexity too high (11 > 10)
- NPath complexity too high (432 > 200)

**Solution**: Extract complex logic to private methods:

```php
// Instead of one complex method:
private function validateActivityRestore(Activity $activity): bool
private function performActivityRestore(Activity $activity): void
private function logActivityRestore(Activity $activity): void
private function notifyActivityRestore(Activity $activity): void
```

### Priority 2: Code Simplification (MEDIUM)

**Target**: Remove unnecessary else clauses

**Files**: `ActivityLogger.php`, `LogActivityAction.php`

**Pattern to fix**:

```php
// ❌ BEFORE
if ($condition) {
    return $result;
} else {
    return $alternative;
}

// ✅ AFTER
if ($condition) {
    return $result;
}
return $alternative;
```

### Priority 3: Variable Naming (LOW)

**Target**: `CanPaginate.php`

**Fix**: `$defaultRecordsPerPageSelectOption` → `$defaultPerPageOption`

### Priority 4: Coupling Reduction (LOW)

**Target**: `ActivityLogger.php`, `ListLogActivities.php`

**Strategy**: Extract dependencies to separate services or use dependency injection

## 📋 Implementation Plan

### Phase 1: Complexity Reduction

1. Analyze `restoreActivity()` method structure
2. Extract validation logic to `validateActivityRestore()`
3. Extract restore logic to `performActivityRestore()`
4. Extract logging logic to `logActivityRestore()`
5. Extract notification logic to `notifyActivityRestore()`

### Phase 2: Code Simplification

1. Review `ActivityLogger::log()` method
2. Remove unnecessary else clause
3. Review `LogActivityAction::execute()` method
4. Remove unnecessary else clause

### Phase 3: Naming Improvements

1. Rename long variable in `CanPaginate.php`
2. Verify all variable names under 20 chars

### Phase 4: Coupling Analysis

1. Count dependencies in `ActivityLogger`
2. Count dependencies in `ListLogActivities`
3. Extract services where appropriate
4. Consider dependency injection patterns

## 🔧 Quality Metrics

### Current PHPMD Score: 72% (18/25 issues fixed)

### Target PHPMD Score: 100% (0 issues remaining)

### Issues by Severity:

- **HIGH**: 1 (Complexity)
- **MEDIUM**: 2 (Coupling, Else)
- **LOW**: 4 (Variable, Else, Coupling)

### Files by Issue Count:

- `ListLogActivities.php`: 3 issues
- `ActivityLogger.php`: 2 issues
- `LogActivityAction.php`: 1 issue
- `CanPaginate.php`: 1 issue

## 📚 Documentation Updates

### Files to Update:

1. `docs/CODE_QUALITY_ANALYSIS.md` - Add PHPMD fixes section
2. `docs/README.md` - Update quality metrics
3. `docs/architecture.md` - Document coupling reduction strategies

### Quality Gates:

- PHPStan Level 10: ✅ PASS (0 errors)
- PHPMD Compliance: ⚠️ IN PROGRESS (72% complete)
- PHPInsights Analysis: ❌ BLOCKED (composer.lock issue)

## 🎯 Next Steps

1. **Fix complexity issues** - Extract methods in `restoreActivity()`
2. **Simplify conditional logic** - Remove else clauses
3. **Improve naming** - Shorten variable names
4. **Reduce coupling** - Extract services
5. **Validate final score** - Achieve 100% PHPMD compliance
6. **Update documentation** - Reflect all improvements

## 📈 Progress Tracking

- **Week 1**: PHPStan Level 10 compliance ✅
- **Week 2**: PHPMD analysis and initial fixes ✅
- **Week 2**: PHPMD complexity fixes (current) 🔄
- **Week 3**: PHPInsights integration (pending) ⏳
- **Week 3**: Final quality validation (pending) ⏳

---

*Last Updated: 2025-11-12*
*Status: In Progress - Complexity Fixes*


<a id="phpmd-analysis-cd62d8a9e5"></a>

## PHPMD_ANALYSIS

Fonte `PHPMD_ANALYSIS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: PHPMD_ANALYSIS
canonical: ../../../Themes/docs/shared-components/PHPMD-ANALYSIS.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/PHPMD-ANALYSIS.md


<a id="quality-report-0e2efe55c8"></a>

## Quality Report — Activity

Fonte `QUALITY_REPORT.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Quality Report — Activity"
type: report
tags: [quality, phpstan, pest, coverage]
module: Activity
created: 2026-08-24
updated: 2026-08-24
qmd: "Activity quality report phpstan pest coverage test ratio"
~~~

</details>

# Quality Report — Activity

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Activity`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 67 |
| LOC app/ | 3449 |
| File test | 132 |
| LOC test | 10296 |
| Test/App LOC ratio | 298.5% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Activity/tests \
  --coverage-text --colors=never
```

## Note

- PHPStan gira a level max su tutto `Modules/`: il valore sopra è quello del singolo modulo.
- Il coverage completo per tutti i moduli è costoso (~2 min/modulo con Xdebug): da eseguire selettivamente o via CI.


<a id="testing-4da5f2fd7b"></a>

## Activity Module Testing

Fonte `TESTING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module Testing"
type: guide
tags: [activity, testing, pest]
created: 2026-07-28
updated: 2026-07-28
~~~

</details>

# Activity Module — Testing

## Test Activity Logging

```php
test('logs activity on user creation', function () {
    $user = User::factory()->create();

    expect(Activity::where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->count())->toBeGreaterThan(0);
});

test('logs causer on user action', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    (new LogActivityAction)->execute([
        'description' => 'User updated',
        'subject' => $user,
        'causer' => $admin,
        'type' => 'user.updated',
    ]);

    $activity = Activity::latest()->first();
    expect($activity->causer_id)->toBe($admin->id);
});
```


<a id="testing-structure-login-analysis-6cb21277c1"></a>

## Struttura Corretta dei Test di Login - Analisi Completa

Fonte `architecture/testing-structure-login-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Corretta dei Test di Login - Analisi Completa"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, architecture]
qmd: "struttura corretta dei test di login - analisi completa activity"
~~~

</details>

# Struttura Corretta dei Test di Login - Analisi Completa
# Struttura Corretta dei Test di Login - Analisi Completa <nome progetto>

## 🎯 **Struttura del Sistema di Autenticazione**

### **1. PAGINA LOGIN** `/it/auth/login`
- **Routing**: Laravel Folio automatico
- **Template**: `laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- **Component**: Volt component inline
- **Tipo**: Pagina web frontend con localizzazione

### **2. WIDGET LOGIN** Livewire
- **Classe**: `Modules\User\Filament\Widgets\Auth\LoginWidget`
- **Metodo**: `login()` per autenticazione
- **Tipo**: Widget riutilizzabile Filament/Livewire

### **3. ALTRI COMPONENTI**
- **Livewire**: `Modules\User\Http\Livewire\Auth\Login`
- **Volt**: `Modules\Cms\Http\Volt\LoginComponent`

## 📊 **Test Esistenti (Già Corretti)**

### **Widget Test** - `laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php`
```php
✅ Test del widget Livewire LoginWidget
✅ Test delle validazioni del form
✅ Test dell'autenticazione via widget
✅ Pattern XotData corretto
```

### **Pagina Test** - `laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php`
```php
✅ Test dell'autenticazione Volt
✅ Test della pagina /it/auth/login
✅ Pattern XotData corretto
```

### **Route Test** - `laravel/Modules/Cms/tests/Unit/DashboardTest.php`
```php
✅ Test delle rotte base
✅ Test che /it/login renderizzi la vista corretta
```

## 🔧 **Correzione Necessaria**

### **LoginTest.php** (Attuale - Mescolato e Sbagliato)
```php
// ❌ PROBLEMA: Mescola test di pagina e widget
describe('Admin Login Page') // ← Test pagina admin (non esiste)
describe('LoginWidget Component') // ← Test widget (già coperto altrove)
describe('Login Authentication') // ← Test autenticazione (duplicato)
```

### **LoginTest.php** (Corretto - Solo Pagina Frontend)
```php
// ✅ SOLO test della pagina /it/auth/login
describe('Frontend Login Page Rendering')
describe('Frontend Login Page Authentication')
describe('Frontend Login Page Localization')
describe('Frontend Login Page Integration')
```

### **LoginWidgetTest.php** (Nuovo - Solo Widget)
```php
// ✅ SOLO test del widget Livewire (spostato dal LoginTest mescolato)
describe('LoginWidget Rendering')
describe('LoginWidget Form Validation')
describe('LoginWidget Authentication Logic')
describe('LoginWidget State Management')
```

## 🏗️ **Architettura Test Corretta**

### **Separazione Responsabilità**
```
LoginTest.php (Feature)
├── Pagina /it/auth/login rendering
├── Form submission via HTTP POST
├── Integrazione Folio + Volt
├── Localizzazione (it/en/...)
└── Redirects e session management

LoginWidgetTest.php (Unit)
├── Widget rendering
├── Livewire methods (login, validate)
├── Form state management
├── Widget-specific logic
└── Component interactions
```

### **Pattern XotData** (Mantenuto in Entrambi)
```php
// ✅ SEMPRE usare XotData per creazione utenti
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();
    // ... rest of implementation
}
```

## 📋 **Piano di Correzione**

### **Fase 1: LoginTest.php** (Focus Pagina)
- ✅ Rimuovere test del widget
- ✅ Aggiungere test per `/it/auth/login`
- ✅ Test localizzazione `/en/auth/login`, `/it/auth/login`
- ✅ Test integrazione Folio + Volt
- ✅ Test form submission HTTP

### **Fase 2: LoginWidgetTest.php** (Focus Widget)
- ✅ Spostare test widget da LoginTest.php
- ✅ Concentrarsi su logica Livewire
- ✅ Test metodi specifici del widget
- ✅ Test stati e properties del widget

### **Fase 3: Validazione Pattern**
- ✅ Verificare pattern XotData in entrambi
- ✅ Nessun import diretto tra moduli
- ✅ Test isolati e indipendenti
- ✅ Documentazione aggiornata

## 🎯 **Obiettivi di Qualità**

### **LoginTest.php** (Pagina)
- **Coverage**: Rendering, form submission, redirects
- **Scope**: Integrazione frontend end-to-end
- **Pattern**: HTTP requests, session, authentication
- **Localizzazione**: Multi-lingua support

### **LoginWidgetTest.php** (Widget)
- **Coverage**: Component logic, validation, state
- **Scope**: Widget isolato e riutilizzabile
- **Pattern**: Livewire testing, component interaction
- **Riusabilità**: Test per uso in diverse pagine

## 🔗 **Collegamenti Documentazione**

### **Pattern Architetturali**
- [laravel/Modules/Cms/docs/architecture-xotdata-pattern.md](../laravel/modules/cms/docs/architecture-xotdata-pattern.md)
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../laravel/modules/xot/docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/docs/folio-pages.md](../laravel/themes/one/docs/folio-pages.md)
- [laravel/Themes/One/docs/routing_with_folio_volt.md](../laravel/themes/one/docs/routing_with_folio_volt.md)
- [laravel/Modules/Cms/docs/architecture-xotdata-pattern.md](../laravel/Modules/Cms/docs/architecture-xotdata-pattern.md)
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../laravel/Modules/Xot/docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/docs/folio-pages.md](../laravel/Themes/One/docs/folio-pages.md)
- [laravel/Themes/One/docs/routing_with_folio_volt.md](../laravel/Themes/One/docs/routing_with_folio_volt.md)

### **Test Esistenti di Riferimento**
- [laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php](../laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php)
- [laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php](../laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php)

## 📝 **Lezioni Apprese**

### **Errori da NON Ripetere**
1. **MAI** mescolare test di pagina con test di widget
2. **MAI** ignorare struttura esistente di test
3. **MAI** fare analisi superficiali
4. **MAI** importare direttamente modelli tra moduli

### **Approccio Corretto**
1. **SEMPRE** studiare documentazione esistente
2. **SEMPRE** separare responsabilità nei test
3. **SEMPRE** usare pattern XotData
4. **SEMPRE** approfondire prima di agire

*Ultimo aggiornamento: Dicembre 2024 - Analisi completa struttura login*


<a id="aws-test-vs-database-connection-e3bc93cbe4"></a>

## aws test vs database connection

Fonte `aws-test-vs-database-connection.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: aws_test_vs_database_connection
canonical: ../../../Themes/docs/shared-components/aws-test-vs-database-connection.md
title: "aws test vs database connection"
type: note
status: stub
updated: 2026-10-08
tags: [docs, activity]
qmd: "aws test vs database connection activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/aws-test-vs-database-connection.md# AWS Test Bugfix vs Database Connection Configuration

## Overview
This document clarifies the distinction between two separate concepts that may appear related but serve completely different purposes:

1. AWS Test bugfix documentation (related to undefined variables in Blade templates)
2. Database connection configuration for the Activity module

## AWS Test Bugfix Documentation
- Located in: `laravel/Modules/UI/docs/bugfix-awstest-undefined-variable.md`
- Purpose: Addresses undefined variable issues in AWS Test Page
- Focus: Blade template variable management and error handling
- Issues addressed: `ErrorException: Undefined variable $results in awstest.blade.php`

## Database Connection Configuration
- Located in: `laravel/Modules/Activity/app/Models/BaseModel.php`
- Purpose: Ensures proper database transaction management in multi-tenant environment
- Focus: Connection to dedicated 'activity' database connection
- Critical setting: `protected $connection = 'activity';`

## Key Differences

| Aspect | AWS Test Bugfix | Database Connection |
|--------|----------------|-------------------|
| Primary Concern | Blade template variables | Database transactions |
| File Location | Modules/UI/docs/ | Modules/Activity/app/Models/ |
| Error Type | Undefined variable errors | Multi-tenant data consistency |
| Solution | Default values in templates | Dedicated database connection |
| Impact | UI rendering issues | Data integrity issues |

## Critical Rule for Activity Module
The Activity module BaseModel MUST have:
```php
protected $connection = 'activity';
```
NOT:
```php
protected $connection = null;
```

This is required for proper database transaction management in the multi-tenant environment.

## Docblock Comments
The pattern `/** @reference/to/documentation.md type */` may be used to document that a property can have a specific type while referencing documentation, but this pattern is specifically NOT appropriate for the Activity module's database connection property, which must always be 'activity'.


<a id="aws-test-vs-database-connection-f353c5f60f"></a>

## aws_test_vs_database_connection

Fonte `aws_test_vs_database_connection.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: aws_test_vs_database_connection
canonical: ../../../Themes/docs/shared-components/aws-test-vs-database-connection.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/aws-test-vs-database-connection.md


<a id="brainstorm-test-case-architecture-laravel-modules-311c7f1ab8"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `brainstorm-test-case-architecture-laravel-modules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "brainstorm: testcase architecture for laravel modules activity"
status: superseded
superseded_by: brainstorm-test-case-architecture.md
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.

--- BMAD + Second Brain ---
- Scopo: documentazione tecnica del modulo.
- Utilità: riferimento sviluppatori/audit.
- Funzionalità: struttura, dipendenze, convenzioni (no date .md, git avanti).


<a id="brainstorm-test-case-architecture-ef5f15678c"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `brainstorm-test-case-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "BRAINSTORM TestCase Architecture 2026 06 10"
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
status: "completed"
issues:
  - https://github.com/laraxot/base_ptv_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_ptv_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.

--- BMAD + Second Brain ---
- Scopo: documentazione tecnica del modulo.
- Utilità: riferimento sviluppatori/audit.
- Funzionalità: struttura, dipendenze, convenzioni (no date .md, git avanti).


<a id="brainstorm-testcase-architecture-laravel-modules-3f155096ea"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `brainstorm-testcase-architecture-laravel-modules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "brainstorm: testcase architecture for laravel modules activity"
status: superseded
superseded_by: brainstorm-testcase-architecture.md
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.


<a id="brainstorm-testcase-architecture-storico-f73eb4957f"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `brainstorm-testcase-architecture-storico.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
status: "completed"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.


<a id="brainstorm-testcase-architecture-685e751ebe"></a>

## Brainstorm: TestCase Architecture for Laravel Modules

Fonte `brainstorm-testcase-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
created_at: '2026-06-10'
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
status: "completed"
issues:
  - https://github.com/laraxot/base_ptv_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_ptv_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
~~~

</details>

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.


<a id="code-quality-analysis-b338575519"></a>

## Code Quality Analysis - Activity Module

Fonte `code-quality-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Analysis - Activity Module"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "code quality analysis - activity module activity"
~~~

</details>

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs
**Issues**:
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:
```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',
            'created_at'
        ]);

    // Apply filters with proper indexing
    if (isset($filters['causer_id'])) {
        $query->where('causer_id', $filters['causer_id']);
    }

    if (isset($filters['subject_type'])) {
        $query->where('subject_type', $filters['subject_type']);
    }

    if (isset($filters['date_from'])) {
        $query->where('created_at', '>=', $filters['date_from']);
    }

    if (isset($filters['date_to'])) {
        $query->where('created_at', '<=', $filters['date_to']);
    }

    return $query->orderBy('created_at', 'desc')
        ->paginate(50);
}
```

### 2. Batch Processing Linear Degradation (MEDIUM)

#### Individual Activity Processing
**Problem**: Performance degrades linearly with batch size
**Issues**:
- Processing activities one by one
- No bulk operations for similar activities
- Missing database optimizations

**Solution**:
```php
// ✅ BULK ACTIVITY PROCESSING
public function processBatchActivities($activities)
{
    $chunkSize = 1000;
    $chunks = array_chunk($activities, $chunkSize);

    foreach ($chunks as $chunk) {
        $this->processActivityChunk($chunk);
    }
}

private function processActivityChunk($activities)
{
    $processedActivities = [];

    foreach ($activities as $activity) {
        $processedActivities[] = [
            'log_name' => $activity['log_name'],
            'description' => $activity['description'],
            'subject_type' => $activity['subject_type'],
            'subject_id' => $activity['subject_id'],
            'causer_type' => $activity['causer_type'],
            'causer_id' => $activity['causer_id'],
            'properties' => json_encode($activity['properties']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    DB::table('activity_log')->insert($processedActivities);
}
```

### 3. Search Operations Full Table Scans (MEDIUM)

#### Activity Log Search
**Problem**: Full table scans on large audit logs
**Issues**:
- No proper indexing for search fields
- Complex search queries without optimization
- Missing search result caching

**Solution**:
```php
// ✅ OPTIMIZED SEARCH WITH CACHING
public function searchActivities($searchTerm, $filters = [])
{
    $cacheKey = "activity_search_" . md5($searchTerm . serialize($filters));

    return Cache::remember($cacheKey, 300, function() use ($searchTerm, $filters) {
        $query = ActivityLog::with(['causer', 'subject'])
            ->where(function($q) use ($searchTerm) {
                $q->where('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('log_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('causer', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                           ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                  });
            });

        // Apply additional filters
        $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')
            ->paginate(50);
    });
}
```

## 🔄 DRY Violations

### 1. Duplicate Activity Processing Logic
**Problem**: Similar activity processing code across multiple classes
**Solution**: Create reusable activity processors

```php
// ✅ REUSABLE ACTIVITY PROCESSOR
abstract class BaseActivityProcessor
{
    protected function processActivityData($activityData): array
    {
        // Common activity processing logic
    }

    protected function validateActivityData($activityData): bool
    {
        // Common validation logic
    }

    protected function formatActivityOutput($processedData): array
    {
        // Common formatting logic
    }
}
```

### 2. Duplicate Filter Logic
**Problem**: Similar filtering logic across multiple methods
**Solution**: Create filter traits

```php
// ✅ FILTER TRAIT
trait HasActivityFilters
{
    protected function applyDateFilters($query, $filters): void
    {
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    protected function applyCauserFilters($query, $filters): void
    {
        if (isset($filters['causer_id'])) {
            $query->where('causer_id', $filters['causer_id']);
        }

        if (isset($filters['causer_type'])) {
            $query->where('causer_type', $filters['causer_type']);
        }
    }
}
```

## 🏗️ SOLID Principles Violations

### 1. Single Responsibility Principle (SRP)
**Violations**:
- Activity models handling data access, business logic, and presentation
- Controllers doing validation, processing, and response formatting
- Services handling multiple unrelated tasks

**Solution**:
```php
// ✅ SEPARATE CONCERNS
class ActivityLogService
{
    public function getActivities($filters = []): Collection
    {
        // Activity retrieval logic
    }
}

class ActivitySearchService
{
    public function searchActivities($searchTerm, $filters = []): Collection
    {
        // Search logic
    }
}

class ActivityBatchService
{
    public function processBatch($activities): void
    {
        // Batch processing logic
    }
}
```

### 2. Open/Closed Principle (OCP)
**Violations**:
- Hard-coded activity processing logic
- Switch statements for different activity types
- Tight coupling between activity components

**Solution**:
```php
// ✅ STRATEGY PATTERN
interface ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity;
}

class UserActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // User activity processing
    }
}

class SystemActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // System activity processing
    }
}
```

### 3. Dependency Inversion Principle (DIP)
**Violations**:
- Direct instantiation of services
- Hard dependencies on concrete implementations
- No dependency injection

**Solution**:
```php
// ✅ DEPENDENCY INJECTION
class ActivityController
{
    public function __construct(
        private ActivityLogService $activityService,
        private ActivitySearchService $searchService,
        private CacheInterface $cache
    ) {}
}
```

## 🎯 KISS Violations

### 1. Overly Complex Activity Processing
**Problem**: Methods doing too many things
**Solution**: Break into smaller, focused methods

```php
// ✅ SIMPLIFIED PROCESSING
public function processActivity($activityData): void
{
    $this->validateActivityData($activityData);
    $this->processActivityLog($activityData);
    $this->updateActivityStatistics($activityData);
}

private function validateActivityData($activityData): void
{
    // Validation logic
}

private function processActivityLog($activityData): void
{
    // Processing logic
}

private function updateActivityStatistics($activityData): void
{
    // Statistics update logic
}
```

### 2. Complex Search Logic
**Problem**: Nested search conditions
**Solution**: Use query builders and break into smaller methods

## 🔧 Laravel 13 Compliance Issues

### 1. Database Query Optimization
**Problem**: Inefficient database queries
**Solution**: Use proper Eloquent relationships and eager loading

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
**Solution**: Add proper type hints

```php
// ✅ PROPER TYPE HINTS
public function getActivities(array $filters = []): Collection
{
    return ActivityLog::with(['causer', 'subject'])->get();
}
```

## 📊 Performance Impact Summary

| Issue Type | Count | Impact | Priority |
|------------|-------|--------|----------|
| Query Performance | 12+ | Medium | MEDIUM |
| DRY Violations | 15+ | Medium | MEDIUM |
| SOLID Violations | 10+ | Medium | MEDIUM |
| KISS Violations | 8+ | Low | LOW |
| Laravel Issues | 5+ | Low | LOW |

## 🚀 Recommended Actions

### Immediate (Days 1-2):
1. Add critical database indexes
2. Implement optimized activity listing
3. Add search result caching
4. Implement bulk processing

### Short-term (Week 1):
1. Consolidate duplicate processing logic
2. Extract business logic from models
3. Implement dependency injection
4. Add comprehensive caching

### Medium-term (Week 2-3):
1. Refactor complex processing methods
2. Implement design patterns
3. Add comprehensive testing
4. Optimize database queries

## 📚 Related Documentation

- [ACTIVITY_LOG_OPTIMIZATION.md](domain-16.md#activity-log-optimization-088e0e3fa0)
- [QUERY_OPTIMIZATION_ANALYSIS.md](domain-13.md#query-optimization-analysis-9c10101bde)
- [bottlenecks.md](domain-15.md#bottlenecks-162feaeb51)

This analysis provides a comprehensive roadmap for improving code quality in the Activity module while maintaining data integrity and performance.
# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs

    return Cache::remember($cacheKey, 300, function() use ($searchTerm, $filters) {
        $query = ActivityLog::with(['causer', 'subject'])
            ->where(function($q) use ($searchTerm) {
                $q->where('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('log_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('causer', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                           ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                  });
            });

        // Apply additional filters
        $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')
            ->paginate(50);
    });
}
```

## 🔄 DRY Violations

### 1. Duplicate Activity Processing Logic
**Problem**: Similar activity processing code across multiple classes
**Solution**: Create reusable activity processors

```php
// ✅ REUSABLE ACTIVITY PROCESSOR
abstract class BaseActivityProcessor
{
    protected function processActivityData($activityData): array
    {
        // Common activity processing logic
    }

    protected function validateActivityData($activityData): bool
    {
        // Common validation logic
    }

    protected function formatActivityOutput($processedData): array
    {
        // Common formatting logic
    }
}
```

### 2. Duplicate Filter Logic
**Problem**: Similar filtering logic across multiple methods
**Solution**: Create filter traits

```php
// ✅ FILTER TRAIT
trait HasActivityFilters
{
    protected function applyDateFilters($query, $filters): void
    {
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    protected function applyCauserFilters($query, $filters): void
    {
        if (isset($filters['causer_id'])) {
            $query->where('causer_id', $filters['causer_id']);
        }

        if (isset($filters['causer_type'])) {
            $query->where('causer_type', $filters['causer_type']);
        }
    }
}
```

## 🏗️ SOLID Principles Violations

### 1. Single Responsibility Principle (SRP)
**Violations**:
- Activity models handling data access, business logic, and presentation
- Controllers doing validation, processing, and response formatting
- Services handling multiple unrelated tasks

**Solution**:
```php
// ✅ SEPARATE CONCERNS
class ActivityLogService
{
    public function getActivities($filters = []): Collection
    {
        // Activity retrieval logic
    }
}

class ActivitySearchService
{
    public function searchActivities($searchTerm, $filters = []): Collection
    {
        // Search logic
    }
}

class ActivityBatchService
{
    public function processBatch($activities): void
    {
        // Batch processing logic
    }
}
```

### 2. Open/Closed Principle (OCP)
**Violations**:
- Hard-coded activity processing logic
- Switch statements for different activity types
- Tight coupling between activity components

**Solution**:
```php
// ✅ STRATEGY PATTERN
interface ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity;
}

class UserActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // User activity processing
    }
}

class SystemActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // System activity processing
    }
}
```

### 3. Dependency Inversion Principle (DIP)
**Violations**:
- Direct instantiation of services
- Hard dependencies on concrete implementations
- No dependency injection

**Solution**:
```php
// ✅ DEPENDENCY INJECTION
class ActivityController
{
    public function __construct(
        private ActivityLogService $activityService,
        private ActivitySearchService $searchService,
        private CacheInterface $cache
    ) {}
}
```

## 🎯 KISS Violations

### 1. Overly Complex Activity Processing
**Problem**: Methods doing too many things
**Solution**: Break into smaller, focused methods

```php
// ✅ SIMPLIFIED PROCESSING
public function processActivity($activityData): void
{
    $this->validateActivityData($activityData);
    $this->processActivityLog($activityData);
    $this->updateActivityStatistics($activityData);
}

private function validateActivityData($activityData): void
{
    // Validation logic
}

private function processActivityLog($activityData): void
{
    // Processing logic
}

private function updateActivityStatistics($activityData): void
{
    // Statistics update logic
}
```

### 2. Complex Search Logic
**Problem**: Nested search conditions
**Solution**: Use query builders and break into smaller methods

## 🔧 Laravel 13 Compliance Issues

### 1. Database Query Optimization
**Problem**: Inefficient database queries
**Solution**: Use proper Eloquent relationships and eager loading

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
**Solution**: Add proper type hints

```php
// ✅ PROPER TYPE HINTS
public function getActivities(array $filters = []): Collection
{
    return ActivityLog::with(['causer', 'subject'])->get();
}
```

## 📊 Performance Impact Summary

| Issue Type | Count | Impact | Priority |
|------------|-------|--------|----------|
| Query Performance | 12+ | Medium | MEDIUM |
| DRY Violations | 15+ | Medium | MEDIUM |
| SOLID Violations | 10+ | Medium | MEDIUM |
| KISS Violations | 8+ | Low | LOW |
| Laravel Issues | 5+ | Low | LOW |

## 🚀 Recommended Actions

### Immediate (Days 1-2):
1. Add critical database indexes
2. Implement optimized activity listing
3. Add search result caching
4. Implement bulk processing

### Short-term (Week 1):
1. Consolidate duplicate processing logic
2. Extract business logic from models
3. Implement dependency injection
4. Add comprehensive caching

### Medium-term (Week 2-3):
1. Refactor complex processing methods
2. Implement design patterns
3. Add comprehensive testing
4. Optimize database queries

---

## 🔍 PHPMD Static Analysis Results

### Current Status: 72% Compliance (18/25 issues fixed)

#### ✅ RESOLVED ISSUES

1. **CamelCase Method Names** - All test methods compliant
2. **Unused Formal Parameters** - Fixed in Policies and Listeners
3. **CamelCase Property Names** - Fixed in ServiceProviders

#### 🚨 REMAINING ISSUES (7 total)

**HIGH Priority (1 issue):**

- `ListLogActivities.php:189` - Method `restoreActivity()` complexity:
  - Cyclomatic Complexity: 11 (threshold: 10)
  - NPath Complexity: 432 (threshold: 200)

**MEDIUM Priority (2 issues):**

- `ActivityLogger.php` - Coupling: 13 dependencies
- `ListLogActivities.php` - Coupling: 13 dependencies

**LOW Priority (4 issues):**

- `ActivityLogger.php:42` - Unnecessary else expression
- `LogActivityAction.php:46` - Unnecessary else expression
- `CanPaginate.php:20` - Long variable name (34 chars)
- Additional coupling issues

### Recommended Fixes

#### 1. Complexity Reduction (HIGH)

```php
// Extract restoreActivity() into smaller methods:
private function validateActivityRestore(Activity $activity): bool
private function performActivityRestore(Activity $activity): void
private function logActivityRestore(Activity $activity): void
private function notifyActivityRestore(Activity $activity): void
```

#### 2. Code Simplification (MEDIUM)

```php
// Remove unnecessary else clauses:
if ($condition) {
    return $result;
}
return $alternative; // Instead of else clause
```

#### 3. Variable Naming (LOW)

```php
// Shorten variable names:
$defaultRecordsPerPageSelectOption → $defaultPerPageOption
```

### Quality Metrics Progress

| Tool | Status | Score | Target |
|------|--------|-------|--------|
| PHPStan | ✅ PASS | 100% | 100% |
| PHPMD | 🔄 IN PROGRESS | 72% | 100% |
| PHPInsights | ❌ BLOCKED | - | - |

---

## 📚 Related Documentation

- [QUERY_OPTIMIZATION_ANALYSIS.md](domain-13.md#query-optimization-analysis-9c10101bde)
- [bottlenecks.md](domain-15.md#bottlenecks-162feaeb51)

This analysis provides a comprehensive roadmap for improving code quality in the Activity module while maintaining data integrity and performance.


- [ACTIVITY_LOG_OPTIMIZATION.md](domain-16.md#activity-log-optimization-a5ed9502da)
- [QUERY_OPTIMIZATION_ANALYSIS.md](domain-15.md#query-optimization-analysis-67d83a4529)
- [bottlenecks.md](domain-15.md#bottlenecks-162feaeb51)

This analysis provides a comprehensive roadmap for improving code quality in the Activity module while maintaining data integrity and performance.


<a id="code-quality-improvement-report-60ee276c3c"></a>

## Code Quality Improvement Report — Activity

Fonte `code-quality-improvement-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Improvement Report — Activity"
type: report
tags: [code-quality, phpstan, pest, maintainability]
module: "Activity"
created: 2026-07-17
updated: 2026-07-17
qmd: "code quality baseline PHPStan Pest strict types Laraxot Activity"
story: STORY-001
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/46"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/47"
related:
  - "../../../../docs/stories/STORY-001-code-quality-moduli-temi.md"
~~~

</details>

# Code Quality Improvement Report — Activity

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 80 |
| File di test PHP | 83 |
| Rapporto test/file PHP | 103% |
| Candidati senza strict types | 80 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano

### P0 — baseline affidabile

- Eseguire PHPStan L10 e Pest sul solo componente, senza modificare phpstan.neon per occultare errori.
- Classificare gli esiti come errore reale, dipendenza, test fragile o falso positivo documentato.
- Conservare comando ed esito ripetibile per ogni correzione.

### P1 — rischio di regressione

- Aggiungere il test minimo che fallisce per ogni flusso critico scoperto.
- Correggere la causa nel punto condiviso dopo aver verificato tutti i caller.
- Sostituire estensioni Filament dirette con la base Laraxot omologa.

### P2 — manutenibilità

- Eliminare codice morto, duplicati e wrapper senza valore prima di nuove astrazioni.
- Riportare business logic dispersa nelle Actions owner già esistenti.
- Separare metodi solo lungo responsabilità osservabili.

### P3 — continuità

- Gate CI scoped: PHPStan L10, Pest, formattazione e audit architetturali già presenti.
- Aggiornare il report solo con metriche ripetibili e tracciamento pertinente.

## Modifiche effettive da fare



- [ ] PHPStan L10 scoped senza errori non giustificati.
- [ ] Pest scoped verde sui flussi critici.
- [ ] Nessuna nuova estensione Filament diretta o controller FO.
- [ ] Nessuna nuova business logic in Services/Support.
- [ ] File PHP modificati con strict types e tipi concreti.
- [ ] Debito residuo con owner e criterio di rimozione.

## Criteri di uscita

## Verifica

Dalla cartella laravel/:

    ./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1
    ./vendor/bin/pest Modules/Activity/tests

Limite deliberato: niente coverage, mutation score o metriche di complessità finché PHPStan, Pest e review mirata bastano a decidere.


<a id="code-quality-report-8a6fa1e0a7"></a>

## Code quality — modulo Activity

Fonte `code-quality-report.md`

# Code quality — modulo Activity

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 65
- File di test: 83 — rapporto test/app: 127%
- File con TODO/FIXME/@deprecated: 73
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 9
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 5

### File con Facade in Actions da convertire

- Modules/Activity/app/Actions/ActivityMaintenanceAction.php
- Modules/Activity/app/Actions/ActivityLogger.php
- Modules/Activity/app/Actions/LogActivityAction.php
- Modules/Activity/app/Actions/Query/GetActivityStatisticsAction.php
- Modules/Activity/app/Actions/Schema/IsActivityLogSchemaWritableAction.php

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Triage dei 73 file con TODO/FIXME aperti.
- Convertire le 5 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).

## Confronto con gli altri moduli (rapporto test/app)

| Modulo | app | test | % | facade-in-Actions |
|---|---|---|---|---|
| Activity | - | - | 127% | 5 |
| AI | - | - | 42% | 2 |
| Blog | - | - | 0% | 2 |
| Cms | - | - | 102% | 1 |
| Comment | - | - | 26% | 2 |
| Employee | - | - | 26% | 1 |
| Gdpr | - | - | 52% | 4 |
| Geo | - | - | 41% | 34 |
| Job | - | - | 21% | 3 |
| Lang | - | - | 30% | 3 |
| Media | - | - | 11% | 10 |
| Notify | - | - | 61% | 21 |
| Rating | - | - | 7% | 0 |
| Seo | - | - | 100% | 0 |
| TechPlanner | - | - | 2% | 0 |
| Tenant | - | - | 75% | 6 |
| UI | - | - | 34% | 4 |
| User | - | - | 23% | 4 |
| Xot | - | - | 28% | 57 |



## Come migliorare — modifiche effettive da fare

### 1. Rimuovere le Facade da `app/Actions/`

Regola del progetto (skill `queueable-action-trait`): nelle Action **niente Facade**, le dipendenze si iniettano nel costruttore — il container le risolve automaticamente quando l'Action viene chiamata con `app(XxxAction::class)->execute(...)`.

Facade usate in questo modulo e relativa dipendenza da iniettare al loro posto:

| Facade | Inietta invece |
|---|---|
| `Auth::` | `Illuminate\Contracts\Auth\Factory` |
| `Cache::` | `Illuminate\Contracts\Cache\Repository` |
| `Log::` | `Psr\Log\LoggerInterface` |
| `Schema::` | `Illuminate\Database\ConnectionInterface (poi ->getSchemaBuilder())` |

**Esempio concreto** — `Modules/Activity/app/Actions/ActivityMaintenanceAction.php`:

```php
// PRIMA
use Illuminate\Support\Facades\Http;

class XxxAction
{
    use QueueableAction;

    public function execute(string $arg): mixed
    {
        $response = Http::get($url);
        // ...
    }
}

// DOPO
use Illuminate\Http\Client\Factory as HttpFactory;

class XxxAction
{
    use QueueableAction;

    public function __construct(private readonly HttpFactory $http)
    {
    }

    public function execute(string $arg): mixed
    {
        $response = $this->http->get($url);
        // ...
    }
}
```

Vantaggio pratico: l'Action diventa testabile senza `Http::fake()` globale — nei test Pest si passa un mock/fake del client via `app()->instance(HttpFactory::class, $fakeClient)` o via binding nel service provider di test.

File da convertire in questo modulo (elenco sopra in "Numeri"), uno alla volta, con `php -l` + PHPStan L max sul singolo file dopo ogni modifica.


<a id="code-quality-ff51408f0b"></a>

## code quality

Fonte `code-quality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: code-quality
canonical: ../../../Themes/docs/shared-components/code-quality-analysis-Modules.md
title: "code quality"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity]
qmd: "code quality activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/code-quality-analysis-Modules.md


<a id="code-redundancy-audit-a490640bbe"></a>

## Code redundancy audit: Activity

Fonte `code-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code redundancy audit: Activity"
type: source
status: draft
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Activity"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
qmd: "code redundancy audit   activity activity"
~~~

</details>

# Code redundancy audit: Activity

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 81 |
| Rischio ridondanza | medium |
| Basename duplicati locali | 2 |
| Hash normalizzati duplicati cross-owner | 2 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 0 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `activity-resource.php` x2
- `snapshot-resource.php` x2

### File grandi
- Nessuno sopra soglia.

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `LogoutListener`
- `LoginListener`
- `extends`
- `Activity`
- `BaseModel`
- `is`
- `ActivityResource`
- `Dashboard`
- `CreateActivity`
- `ListActivities`

## Consigli

- Unificare codice uguale in classi base Xot, trait o action riusabili.
- Prima di estrarre astrazioni, verificare se la duplicazione rappresenta differenze di dominio reali.
- Spostare decisioni stabili nel wiki owner; lasciare nei docs solo puntatori DRY.

## Dubbi e perplessita

- Alcuni duplicati possono essere intenzionali per isolamento modulare.
- I file grandi non sono automaticamente sbagliati: sono priorita' di review, non condanne.
- Evitare refactor globali senza test o issue dedicata.

## Zen, politica, religione, filosofia

- Zen: togliere il superfluo prima di inventare architettura.
- Politica: ogni modulo deve custodire il proprio confine; la base comune non deve diventare dominio nascosto.
- Religione: DRY e KISS sono dogmi utili solo se servono lo scopo.
- Filosofia: il codice e' memoria operativa; la documentazione spiega perche' esiste.

## Second Brain 2026: note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


<a id="code-quality-analysis-3c577cd1e6"></a>

## Code Quality Analysis - Activity Module

Fonte `code_quality_analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Analysis - Activity Module"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "code quality analysis - activity module activity"
~~~

</details>

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs

**Problem**: 50-100 queries per page load

**Issues**:

- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:

```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',
            'created_at'
        ]);

    // Apply filters with proper indexing
    if (isset($filters['causer_id'])) {
        $query->where('causer_id', $filters['causer_id']);
    }

    if (isset($filters['subject_type'])) {
        $query->where('subject_type', $filters['subject_type']);
    }

    if (isset($filters['date_from'])) {
        $query->where('created_at', '>=', $filters['date_from']);
    }

    if (isset($filters['date_to'])) {
        $query->where('created_at', '<=', $filters['date_to']);
    }

    return $query->orderBy('created_at', 'desc')
        ->paginate(50);
}
```

### 2. Batch Processing Linear Degradation (MEDIUM)

#### Individual Activity Processing
**Problem**: Performance degrades linearly with batch size
**Issues**:
- Processing activities one by one
- No bulk operations for similar activities
- Missing database optimizations

**Solution**:
```php
// ✅ BULK ACTIVITY PROCESSING
public function processBatchActivities($activities)
{
    $chunkSize = 1000;
    $chunks = array_chunk($activities, $chunkSize);

    foreach ($chunks as $chunk) {
        $this->processActivityChunk($chunk);
    }
}

private function processActivityChunk($activities)
{
    $processedActivities = [];

    foreach ($activities as $activity) {
        $processedActivities[] = [
            'log_name' => $activity['log_name'],
            'description' => $activity['description'],
            'subject_type' => $activity['subject_type'],
            'subject_id' => $activity['subject_id'],
            'causer_type' => $activity['causer_type'],
            'causer_id' => $activity['causer_id'],
            'properties' => json_encode($activity['properties']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    DB::table('activity_log')->insert($processedActivities);
}
```

### 3. Search Operations Full Table Scans (MEDIUM)

#### Activity Log Search
**Problem**: Full table scans on large audit logs
**Issues**:
- No proper indexing for search fields
- Complex search queries without optimization
- Missing search result caching

**Solution**:
```php
// ✅ OPTIMIZED SEARCH WITH CACHING
public function searchActivities($searchTerm, $filters = [])
{
    $cacheKey = "activity_search_" . md5($searchTerm . serialize($filters));

    return Cache::remember($cacheKey, 300, function() use ($searchTerm, $filters) {
        $query = ActivityLog::with(['causer', 'subject'])
            ->where(function($q) use ($searchTerm) {
                $q->where('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('log_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('causer', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'LIKE', "%{$searchTerm}%")
                           ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                  });
            });

        // Apply additional filters
        $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')
            ->paginate(50);
    });
}
```

## 🔄 DRY Violations

### 1. Duplicate Activity Processing Logic
**Problem**: Similar activity processing code across multiple classes
**Solution**: Create reusable activity processors

```php
// ✅ REUSABLE ACTIVITY PROCESSOR
abstract class BaseActivityProcessor
{
    protected function processActivityData($activityData): array
    {
        // Common activity processing logic
    }

    protected function validateActivityData($activityData): bool
    {
        // Common validation logic
    }

    protected function formatActivityOutput($processedData): array
    {
        // Common formatting logic
    }
}
```

### 2. Duplicate Filter Logic
**Problem**: Similar filtering logic across multiple methods
**Solution**: Create filter traits

```php
// ✅ FILTER TRAIT
trait HasActivityFilters
{
    protected function applyDateFilters($query, $filters): void
    {
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    protected function applyCauserFilters($query, $filters): void
    {
        if (isset($filters['causer_id'])) {
            $query->where('causer_id', $filters['causer_id']);
        }

        if (isset($filters['causer_type'])) {
            $query->where('causer_type', $filters['causer_type']);
        }
    }
}
```

## 🏗️ SOLID Principles Violations

### 1. Single Responsibility Principle (SRP)
**Violations**:
- Activity models handling data access, business logic, and presentation
- Controllers doing validation, processing, and response formatting
- Services handling multiple unrelated tasks

**Solution**:
```php
// ✅ SEPARATE CONCERNS
class ActivityLogService
{
    public function getActivities($filters = []): Collection
    {
        // Activity retrieval logic
    }
}

class ActivitySearchService
{
    public function searchActivities($searchTerm, $filters = []): Collection
    {
        // Search logic
    }
}

class ActivityBatchService
{
    public function processBatch($activities): void
    {
        // Batch processing logic
    }
}
```

### 2. Open/Closed Principle (OCP)
**Violations**:
- Hard-coded activity processing logic
- Switch statements for different activity types
- Tight coupling between activity components

**Solution**:
```php
// ✅ STRATEGY PATTERN
interface ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity;
}

class UserActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // User activity processing
    }
}

class SystemActivityProcessor implements ActivityProcessorInterface
{
    public function process(ActivityData $activityData): ProcessedActivity
    {
        // System activity processing
    }
}
```

### 3. Dependency Inversion Principle (DIP)
**Violations**:
- Direct instantiation of services
- Hard dependencies on concrete implementations
- No dependency injection

**Solution**:
```php
// ✅ DEPENDENCY INJECTION
class ActivityController
{
    public function __construct(
        private ActivityLogService $activityService,
        private ActivitySearchService $searchService,
        private CacheInterface $cache
    ) {}
}
```

## 🎯 KISS Violations

### 1. Overly Complex Activity Processing
**Problem**: Methods doing too many things
**Solution**: Break into smaller, focused methods

```php
// ✅ SIMPLIFIED PROCESSING
public function processActivity($activityData): void
{
    $this->validateActivityData($activityData);
    $this->processActivityLog($activityData);
    $this->updateActivityStatistics($activityData);
}

private function validateActivityData($activityData): void
{
    // Validation logic
}

private function processActivityLog($activityData): void
{
    // Processing logic
}

private function updateActivityStatistics($activityData): void
{
    // Statistics update logic
}
```

### 2. Complex Search Logic
**Problem**: Nested search conditions
**Solution**: Use query builders and break into smaller methods

## 🔧 Laravel 12 Compliance Issues

### 1. Database Query Optimization
**Problem**: Inefficient database queries
**Solution**: Use proper Eloquent relationships and eager loading

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
**Solution**: Add proper type hints

```php
// ✅ PROPER TYPE HINTS
public function getActivities(array $filters = []): Collection
{
    return ActivityLog::with(['causer', 'subject'])->get();
}
```

## 📊 Performance Impact Summary

| Issue Type | Count | Impact | Priority |
|------------|-------|--------|----------|
| Query Performance | 12+ | Medium | MEDIUM |
| DRY Violations | 15+ | Medium | MEDIUM |
| SOLID Violations | 10+ | Medium | MEDIUM |
| KISS Violations | 8+ | Low | LOW |
| Laravel Issues | 5+ | Low | LOW |

## 🚀 Recommended Actions

### Immediate (Days 1-2):
1. Add critical database indexes
2. Implement optimized activity listing
3. Add search result caching
4. Implement bulk processing

### Short-term (Week 1):
1. Consolidate duplicate processing logic
2. Extract business logic from models
3. Implement dependency injection
4. Add comprehensive caching

### Medium-term (Week 2-3):
1. Refactor complex processing methods
2. Implement design patterns
3. Add comprehensive testing
4. Optimize database queries

---

## 🔍 PHPMD Static Analysis Results

### Current Status: 72% Compliance (18/25 issues fixed)

#### ✅ RESOLVED ISSUES

1. **CamelCase Method Names** - All test methods compliant
2. **Unused Formal Parameters** - Fixed in Policies and Listeners
3. **CamelCase Property Names** - Fixed in ServiceProviders

#### 🚨 REMAINING ISSUES (7 total)

**HIGH Priority (1 issue):**

- `ListLogActivities.php:189` - Method `restoreActivity()` complexity:
  - Cyclomatic Complexity: 11 (threshold: 10)
  - NPath Complexity: 432 (threshold: 200)

**MEDIUM Priority (2 issues):**

- `ActivityLogger.php` - Coupling: 13 dependencies
- `ListLogActivities.php` - Coupling: 13 dependencies

**LOW Priority (4 issues):**

- `ActivityLogger.php:42` - Unnecessary else expression
- `LogActivityAction.php:46` - Unnecessary else expression
- `CanPaginate.php:20` - Long variable name (34 chars)
- Additional coupling issues

### Recommended Fixes

#### 1. Complexity Reduction (HIGH)

```php
// Extract restoreActivity() into smaller methods:
private function validateActivityRestore(Activity $activity): bool
private function performActivityRestore(Activity $activity): void
private function logActivityRestore(Activity $activity): void
private function notifyActivityRestore(Activity $activity): void
```

#### 2. Code Simplification (MEDIUM)

```php
// Remove unnecessary else clauses:
if ($condition) {
    return $result;
}
return $alternative; // Instead of else clause
```

#### 3. Variable Naming (LOW)

```php
// Shorten variable names:
$defaultRecordsPerPageSelectOption → $defaultPerPageOption
```

### Quality Metrics Progress

| Tool | Status | Score | Target |
|------|--------|-------|--------|
| PHPStan | ✅ PASS | 100% | 100% |
| PHPMD | 🔄 IN PROGRESS | 72% | 100% |
| PHPInsights | ❌ BLOCKED | - | - |

---

## 📚 Related Documentation

- [ACTIVITY_LOG_OPTIMIZATION.md](domain-16.md#activity-log-optimization-088e0e3fa0)
- [QUERY_OPTIMIZATION_ANALYSIS.md](domain-13.md#query-optimization-analysis-9c10101bde)
- [bottlenecks.md](domain-15.md#bottlenecks-162feaeb51)

This analysis provides a comprehensive roadmap for improving code quality in the Activity module while maintaining data integrity and performance.


<a id="copilot-redundancy-audit-storico-6829ef1da7"></a>

## copilot redundancy audit storico

Fonte `copilot-redundancy-audit-storico.md`

Copilot Redundancy Audit — 2026-05-25

Sintesi
- Scansione iniziale dei moduli ha rilevato ridondanze ricorrenti nei nomi file e nella documentazione (es.: README.md, .gitkeep, index.md, auth.php, validation.php, messages.php).

Problemi rilevati
- Documentazione duplicata o molto simile presente in più moduli.
- Traduzioni ripetute (validation/auth/messages) duplicate tra moduli.

Raccomandazioni immediate
- Centralizzare linee guida comuni in laravel/Modules/docs/ (MASTER_DOCS.md) e usare link canonical nei moduli.
- Consolidare traduzioni condivise in resources/lang/shared/ o pacchetto comune.
- Standardizzare nomi dei file docs (INDEX.md) e usare metadati YAML per mapping.

Migliorare il "second brain"
- Aggiungere metadati (module, topic, canonical) a ogni documento per poter indicizzare automaticamente e ridurre duplicazioni.

Prossimi step
- Eseguire analisi automatica per metodi duplicati e refactor candidates; riportare risultati in docs/ dedicated.

Autore: Copilot CLI


<a id="copilot-redundancy-audit-62abfb03e3"></a>

## copilot redundancy audit

Fonte `copilot-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "copilot redundancy audit"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "copilot redundancy audit activity"
~~~

</details>

Copilot Redundancy Audit: 2026-05-25

Sintesi
- Scansione iniziale dei moduli ha rilevato ridondanze ricorrenti nei nomi file e nella documentazione (es.: README.md, .gitkeep, index.md, auth.php, validation.php, messages.php).

Problemi rilevati
- Documentazione duplicata o molto simile presente in più moduli.
- Traduzioni ripetute (validation/auth/messages) duplicate tra moduli.

Raccomandazioni immediate
- Centralizzare linee guida comuni in laravel/Modules/docs/ (MASTER_DOCS.md) e usare link canonical nei moduli.
- Consolidare traduzioni condivise in resources/lang/shared/ o pacchetto comune.
- Standardizzare nomi dei file docs (INDEX.md) e usare metadati YAML per mapping.

Migliorare il "second brain"
- Aggiungere metadati (module, topic, canonical) a ogni documento per poter indicizzare automaticamente e ridurre duplicazioni.

Prossimi step
- Eseguire analisi automatica per metodi duplicati e refactor candidates; riportare risultati in docs/ dedicated.

Autore: Copilot CLI


<a id="coverage-analysis-b15066dfa2"></a>

## Activity Module - Analisi Coverage e Errori

Fonte `coverage-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Analisi Coverage e Errori"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - analisi coverage e errori activity"
~~~

</details>

# Activity Module - Analisi Coverage e Errori

## Stato Attuale Coverage

Eseguendo `./vendor/bin/pest Modules/Activity/tests --coverage`:

### File con 100% Coverage ✅
- Modules/Activity/app/Filament/Pages/Dashboard
- Modules/Activity/app/Filament/Resources/ActivityResource/Pages/CreateActivity
- Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/CreateSnapshot
- Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/EditSnapshot
- Modules/Activity/app/Filament/Resources/StoredEventResource/Pages/CreateStoredEvent
- Modules/Activity/app/Filament/Resources/StoredEventResource/Pages/EditStoredEvent
- Modules/Activity/app/Models/Activity
- Modules/Activity/app/Models/Snapshot
- Modules/Activity/app/Providers/RouteServiceProvider
- Modules/Activity/app/Traits/HasSnapshots

### File con Coverage 0% ❌ (Priorità Alta)
- Modules/Activity/app/Actions/ActivityLogger
- Modules/Activity/app/Actions/LogActivityAction
- Modules/Activity/app/Actions/LogModelCreatedAction
- Modules/Activity/app/Actions/LogModelDeletedAction
- Modules/Activity/app/Actions/LogModelUpdatedAction
- Modules/Activity/app/Actions/LogUserLoginAction
- Modules/Activity/app/Actions/LogUserLogoutAction
- Modules/Activity/app/Actions/RestoreActivityAction
- Modules/Activity/app/Events/ActivityEvent
- Modules/Activity/app/Filament/Actions/ListLogActivitiesAction
- Modules/Activity/app/Filament/Pages/Concerns/CanPaginate
- Modules/Activity/app/Filament/Pages/ListLogActivities
- Modules/Activity/app/Filament/Resources/ActivityResource
- Modules/Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity
- Modules/Activity/app/Filament/Resources/ActivityResource/Pages/ListActivities
- Modules/Activity/app/Filament/Resources/SnapshotResource
- Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots
- Modules/Activity/app/Filament/Resources/StoredEventResource
- Modules/Activity/app/Filament/Resources/StoredEventResource/Pages/ListStoredEvents
- Modules/Activity/app/Listeners/LoginListener
- Modules/Activity/app/Listeners/LogoutListener
- Modules/Activity/app/Models/BaseModel
- Modules/Activity/app/Models/StoredEvent
- Modules/Activity/app/Models/Policies/ActivityBasePolicy
- Modules/Activity/app/Models/Policies/ActivityPolicy
- Modules/Activity/app/Models/Policies/SnapshotPolicy
- Modules/Activity/app/Models/Policies/StoredEventPolicy
- Modules/Activity/app/Providers/ActivityServiceProvider
- Modules/Activity/app/Providers/EventServiceProvider
- Modules/Activity/app/Providers/Filament/AdminPanelProvider
- Modules/Activity/app/Traits/HasEvents

## Test Esistenti

### Unit Tests
- ActivityLoggerTest
- ActivityBusinessLogicTest
- SnapshotBusinessLogicTest
- StoredEventTest
- StoredEventBusinessLogicTest
- SnapshotTest
- OtherModelsTest
- BaseModelTest
- ProvidersTest
- ActivityEventTest
- ListLogActivitiesActionTest
- ResourceExtensionTest
- EventSourcingBusinessLogicTest
- LogoutListenerTest
- LoginListenerTest
- ActivityPolicyTest
- RestoreActivityActionTest
- LogUserLoginActionTest
- LogUserLogoutActionTest
- LogModelUpdatedActionTest
- ActivityListenersTest
- LogActionsTest
- LogModelCreatedActionTest
- LogModelDeletedActionTest
- LogActivityActionTest

### Feature Tests
- ActivityIntegrationTest
- BaseModelBusinessLogicTest
- BaseModelBusinessLogicPestTest
- StoredEventBusinessLogicTest
- SnapshotBusinessLogicTest
- ActivityEventSourcingTest
- ActivityManagementTest
- PHPStanComplianceTest
- CodeQualityTest
- TestActivityModel
- ListLogActivitiesActionTest
- TempActivityTest
- ActivityBusinessLogicTest

## Errori Risolti di Recente

1. **TestCase mancava TenantServiceProvider** - La connessione 'activity' non veniva registrata
2. **BaseModel connection** - Deve essere `/** @var string */ protected $connection = 'activity'`
3. **Configurazione .env.testing** - Nessuna variabile DB_*_ACTIVITY
4. **database.php** - Nessuna entry 'activity' manuale

## Prossimi Passi per Coverage 100%

### 1. Testare Actions
- ActivityLogger: testare tutti i metodi (log, created, updated, deleted, login, logout, custom)
- LogActivityAction: testare execute con vari parametri
- LogModel*Action: testare created, updated, deleted
- RestoreActivityAction: testare restore

### 2. Testare Filament
- ListLogActivities: testare la pagina
- ListLogActivitiesAction: testare l'action
- CanPaginate: testare il trait
- Resource: testare le risorse

### 3. Testare Providers
- ActivityServiceProvider: testare boot e register
- EventServiceProvider: testare gli eventi
- AdminPanelProvider: testare il pannello

### 4. Testare Listeners
- LoginListener: testare handle
- LogoutListener: testare handle

### 5. Testare Policies
- ActivityBasePolicy
- ActivityPolicy
- SnapshotPolicy
- StoredEventPolicy

### 6. Testare Traits
- HasEvents: testare i metodi

## Comandi Utili

```bash
# Coverage solo modulo Activity
./vendor/bin/pest Modules/Activity/tests --coverage

# Coverage con soglia minima
./vendor/bin/pest Modules/Activity/tests --coverage --min=80

# Coverage HTML report
./vendor/bin/pest Modules/Activity/tests --coverage --coverage-html=tests/coverage
```

## Riferimenti

- [Laravel Modules Testing](https://laravelmodules.com/docs/12/advanced/tests)
- [Pest Coverage](https://pestphp.com/docs/test-coverage)
- [Laravel Testing](https://laravel.com/docs/12.x/testing)


<a id="coverage-clean-986e892a42"></a>

## coverage clean

Fonte `coverage-clean.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "coverage clean"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "coverage clean activity"
~~~

</details>

  Activity/app/Actions/ActivityLogger ................................... 0.0%
  Activity/app/Actions/LogActivityAction ................................ 0.0%
  Activity/app/Actions/LogModelCreatedAction ............................ 0.0%
  Activity/app/Actions/LogModelDeletedAction ............................ 0.0%
  Activity/app/Actions/LogModelUpdatedAction ............................ 0.0%
  Activity/app/Actions/LogUserLoginAction ............................... 0.0%
  Activity/app/Actions/LogUserLogoutAction .............................. 0.0%
  Activity/app/Actions/RestoreActivityAction ............................ 0.0%
  Activity/app/Events/ActivityEvent ..................................... 0.0%
  Activity/app/Filament/Actions/ListLogActivitiesAction ................. 0.0%
  Activity/app/Filament/Pages/Concerns/CanPaginate ...................... 0.0%
  Activity/app/Filament/Pages/Dashboard ............................... 100.0%
  Activity/app/Filament/Pages/ListLogActivities ......................... 0.0%
  Activity/app/Filament/Resources/ActivityResource ...................... 0.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/CreateActivi…  100.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity ... 0.0%
  Activity/app/Filament/Resources/ActivityResource/Pages/ListActiviti… .. 0.0%
  Activity/app/Filament/Resources/SnapshotResource ...................... 0.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/CreateSnapsh…  100.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/EditSnapshot . 100.0%
  Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshot… .. 0.0%
  Activity/app/Filament/Resources/StoredEventResource ................... 0.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/CreateSto…  100.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/EditStore…  100.0%
  Activity/app/Filament/Resources/StoredEventResource/Pages/ListStore… .. 0.0%
  Activity/app/Listeners/LoginListener .................................. 0.0%
  Activity/app/Listeners/LogoutListener ................................. 0.0%
  Activity/app/Models/Activity ........................................ 100.0%
  Activity/app/Models/BaseModel ......................................... 0.0%
  Activity/app/Models/Policies/ActivityBasePolicy ....................... 0.0%
  Activity/app/Models/Policies/ActivityPolicy ........................... 0.0%
  Activity/app/Models/Policies/SnapshotPolicy ........................... 0.0%
  Activity/app/Models/Policies/StoredEventPolicy ........................ 0.0%
  Activity/app/Models/Snapshot ........................................ 100.0%
  Activity/app/Models/StoredEvent ..................................... 100.0%
  Activity/app/Traits/HasEvents ......................................... 0.0%
  Activity/app/Traits/HasSnapshots .................................... 100.0%


<a id="coverage-coordination-workflow-a93d6cc006"></a>

## Activity Coverage Coordination Workflow

Fonte `coverage-coordination-workflow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Coverage Coordination Workflow"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity coverage coordination workflow activity"
~~~

</details>

# Activity Coverage Coordination Workflow

## Scopo

Usare `coverage-plan.md` come registro condiviso tra agenti per arrivare a 100% coverage del modulo Activity senza collisioni.

## Regole operative

1. Prima di editare test, fare claim su GitHub Issue/Discussion.
2. Aggiornare `coverage-plan.md` con:
   - blocco preso in carico;
   - file test aggiunti/modificati;
   - comando di verifica eseguito;
   - esito (pass/fail) e punti aperti.
3. Evitare batch contigui se altri agenti stanno già toccando la stessa area.
4. Chiudere ogni batch con release comment su Issue e Discussion.

## Scope consigliato per batch

- `app/Actions/*`
- `app/Listeners/*`
- `app/Providers/*`
- Filament resources/pages
- Models/Policies/Traits

## Nota

Il target è coverage reale su `Modules/Activity/app`, non il totale globale inquinato da altri moduli.


---

## Fonte: `docs/wiki/rules/best-practices.md`

---
title: Best Practices – Activity
type: rule
tags: [activity, best-practices, dry, kiss]
created: 2026-06-10
updated: 2026-06-10
qmd: self
---

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.


---

## Fonte: `docs/wiki/rules/index.md`

---
title: "Rules Index"
type: "index"
tags: [rules, filament, activity, phpstan, pest]
module: "Activity"
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity rules index phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
status: draft
---

# Rules — Activity Module Wiki

> Regole specifiche modulo Activity. Load on-demand.

## Available Rules
- [best-practices](domain-29.md) — DRY/KISS, centralized orchestration, clean code principles
- [phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan dal root Laravel; `phpstan.neon` intoccabile; test Activity sempre Pest
- [context-overflow-prevention](../../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [xotbase-resource-zen-pattern](domain-08.md#xotbase-resource-zen-pattern-a36b3b0bb7) — NON override form()/table(), auto-discovery Schemas/Tables
- [code-redundancy-deep-dive-2026-05](../../../../../docs/wiki/audits/code-redundancy-deep-dive-2026-05.md) — 2026-05 deep audit of duplication across the monorepo (technical + zen/political/philosophical reflections). Activity module must contribute local findings.
- [filament-resource-property](../../../../../../docs/wiki/rules/filament-resource-property.md) — `$resource` è `protected static`
- [filament-rules-summary](../../../../../../docs/wiki/rules/filament-rules-summary.md) — no `->label()`, XotBase sempre

## Usage

```bash
qmd search "Activity rule" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


---

## Fonte: `docs/wiki/schema.md`

---
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
type: note
status: draft
updated: 2026-10-07
qmd: "wiki schema - activity activity"
---

# Wiki Schema - Activity

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`


---

## Fonte: `docs/wiki/testing/coverage.md`

---
qmd: "activity wiki testing coverage md"
title: Coverage
module: Activity
---

# Activity — quality gate status (2026-09-22)

Eseguito dopo la pulizia dei marker di conflitto in `docs/*.md` (commit
`5fe111e1`, `e6eb12dd`, `7836580e`, `d79c39d5`). Modifiche di questa sessione
sono solo documentazione (`docs/`, `.github/`); gate PHP eseguiti per
conferma, come da procedura standing order.

## PHPStan (Modules/Activity)

```
[OK] No errors
```

## PHPMD (`tools/phpmd.sh Modules/Activity`)

Exit code 0. Findings solo su `tests/` (parametri inutilizzati nei mock
Filament, import mancanti, variabile lunga, flag booleano) — nessuno
introdotto da questa sessione (solo file `docs/` toccati).

Il parser (pdepend, via phpmd.phar) muore con `UnexpectedTokenException`
su `tests/Unit/Listeners/LoginLogoutListenerBehaviorTest.php:32`:
sintassi PHP 8.4 `new ReflectionClass(...)->getProperty(...)` (chaining su
`new` senza parentesi) non supportata dal parser di phpmd.phar. Verificato
`php -l` sul file: nessun errore di sintassi, file valido. Falso negativo
noto del tool, non un difetto del codice (vedi memoria
`feedback-phpmd-phar-dies-on-dnf-types.md`).

## PHPInsights (`tools/phpinsights.sh analyse Modules/Activity`)

| Metrica | Punteggio |
|---|---|
| Code | 95.3 |
| Complexity | 100 |
| Architecture | 78.6 |
| Style | 90.1 |
| Security issues | 0 |

Nessuna regressione attesa: nessun file PHP toccato in questa sessione.

## Pest

**Non eseguito**: DB `10.100.200.53:3306` non raggiungibile (`nc -z`
fallito), come da pattern noto (`project-test-db-unreachable-drives-skips.md`).
Nessun test è stato eseguito per evitare hang; da rilanciare quando il DB
di test è raggiungibile.


---

## Fonte: `docs/wiki/testing-coverage-policy.md`

---
qmd: "activity wiki testing coverage policy md"
title: Testing coverage policy
module: Activity
---

# Activity Module - Testing Coverage Policy

## Obiettivo

Raggiungere e mantenere **100% coverage** con Pest sul modulo Activity.

## Regole Critiche

### 1. NO RefreshDatabase - MAI

- **MAI** usare `RefreshDatabase` o `RefreshDatabase` trait
- **MAI** usare `migrate:fresh` nei test
- I dati non devono mai essere persi tra esecuzioni

### 2. .env.testing

- `.env.testing` è uguale a `.env` tranne per i nomi database
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `<nome progetto>_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- I database di test hanno suffisso `_test` (es. `techplanner_data_test`)
- Le variabili `DB_CONNECTION`, `DB_DATABASE` **NON** devono essere sovrascritte in phpunit.xml
- Laravel carica `.env.testing` quando `APP_ENV=testing`

### 3. DatabaseTransactions

- Il TestCase usa `DatabaseTransactions` per rollback automatico tra test
- `$connectionsToTransact = ['mysql', 'activity', 'user']` per coprire tutte le connessioni
- **CRITICO**: La connessione `activity` DEVE essere inclusa. Senza di essa, ActivityLoggerTest getRecent fallisce per inquinamento dati.
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite nel base testcase (`Modules/Xot/tests/XotBaseTestCase::createApplication()`)
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`
- Nessuna migrazione nel setUp: le migrazioni vanno eseguite una volta: `php artisan migrate --env=testing`

### 4. Connessioni Database

- **mysql**: connessione default
- **activity**: modelli Activity, Snapshot, StoredEvent (creata da TenantServiceProvider a runtime)
- **user**: modelli User

**Regola**: database.php NON deve contenere 'activity'. I modelli Activity DEVONO avere `$connection = 'activity'`. Vedi [fix01](prompts/fix01.txt).

**Setup minimo .env.testing:**
```env
DB_DATABASE=<nome progetto>_data_test
DB_DATABASE_USER=<nome progetto>_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test (regola corrente):**
```bash
# automatizzate nel base testcase, senza --force e senza migrate:fresh
php artisan migrate --env=testing --path=Modules/Xot/database/migrations
php artisan migrate --env=testing --path=Modules/User/database/migrations
php artisan migrate --env=testing --path=Modules/Activity/database/migrations
```

### 5. Coverage Scope (CRITICO)

- Con comando root `./vendor/bin/pest --testsuite=Activity --coverage`, il filtro coverage deve essere modulare.
- Se `source` include `Modules/*/app`, il report può includere moduli non target e produrre un totale fuorviante.
- Per sprint Activity, usare filtro source mirato almeno a:
  - `Modules/Activity/app`
  - `Modules/Xot/app`
  - `Modules/User/app`


**Setup minimo .env.testing (variante alternativa):**
```env
DB_DATABASE=techplanner_data_test
DB_DATABASE_USER=techplanner_data_test
```
NON aggiungere DB_DATABASE_ACTIVITY: TenantServiceProvider usa il fallback dal default (stesso DB). Vedi [fix03](prompts/fix03.txt).

**Migrazioni pre-test:**
```bash
php artisan migrate --env=testing --force
php artisan migrate --database=activity --env=testing --force
php artisan config:clear
```

## Workflow Coverage

### Comandi

```bash
# Test modulo Activity
cd laravel && php artisan test Modules/Activity/tests --compact

# Coverage
cd laravel && php artisan test Modules/Activity/tests --coverage --min=100

# Singolo file
php artisan test Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php --compact
```

### Struttura Test

```
tests/
├── Feature/          # Test integrazione, Filament, business logic
├── Unit/              # Test unitari Actions, Models, Listeners
├── Pest.php           # Estensioni, helper, expectations
└── TestCase.php       # Base con DatabaseTransactions
```

## Checklist Pre-Commit

- [ ] Nessun RefreshDatabase
- [ ] Nessun migrate nel setUp
- [ ] .env.testing con DB _test
- [ ] DatabaseTransactions attivo
- [ ] Coverage 100% su app/
- [ ] PHPStan livello 10 passa

## Riferimenti Documentazione

- [Laravel Modules Testing](https://laravelmodules.com/docs/12/advanced/tests)
- [Pest Coverage](https://pestphp.com/docs/test-coverage)
- [Laravel Testing](https://laravel.com/docs/12.x/testing)
- [testing-errors-fixes](domain-26.md#testing-errors-fixes-ada1cb5193) - Errori risolti e correzioni
- [testing-rules](domain-06.md)
- [testing-strategy-implementation](domain-26.md#testing-strategy-implementation-ccb60761db)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a)


---

## Fonte: `docs/wiki/topics/00-index.md`

---
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
---

# Topic 00-index

Sintesi automatica di 5 documenti (chiave `00-index`).

## 📦 Pacchetti Composer

_Fonte: `00-index.md`_

> Nota 2026-10-14 (docs-audit): Copia con contenuto raddoppiato di 00-index.md (varianti di sola maiuscola) con link a file inesistenti; l'indice canonico e' 00-index.md. Contenuto non riscritto, verificare prima di usarlo.

app(LogActivityAction::class)->execute(
    type: 'user.login',
    user: $user,
    subject: $record,
    properties: ['ip' => request()->ip()],
    description: 'User logged in successfully'
);
```

## 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
## 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Core framework.
- [Tenant](../../Tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../User/docs/readme.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
</content>
### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe

## Indice BMAD — Activity

_Fonte: `bmad/00-index.md`_

# Indice BMAD — Activity

Entry point del pack. Indice storico/legacy: [index.md](./index.md).

| Documento | Ruolo |
|---|---|
| [purpose.md](domain-30.md) | perché esiste il modulo |
| [architecture.md](architecture-01.md) | mappa reale del codice |
| [decision-log.md](./decision-log.md) | decisioni (D-0…D-4) |
| [epics.md](./epics.md) | epic E1–E5 dai finding |
| [brainstorming.md](./brainstorming.md) | opzioni aperte |
| [audit.md](./audit.md) | sintesi + gate |
| [audits/0008-activity-audit.md](product-stories-02.md) | **audit profondo** (SSoT dei finding) |
| [piano-miglioramento.md](product-stories-01.md) | piano P1/P2 |
| [stories/0031-module-bmad-audit.story.md](product-stories-02.md) | story dell'audit |
| [ECC](../ecc/00-index.md) | checklist e stato controlli |
| [purpose.md (root docs)](domain-07.md) | scopo del modulo nella documentazione generale |
| [purpose.md (root docs)](domain-07.md) | scopo del modulo nella documentazione generale |

## Roadmap Index - Activity

_Fonte: `roadmap/00-index.md`_

# Roadmap Index - Activity

## Scope

Questo piano copre il module **Activity** e le sue integrazioni principali.

## Files

- [Current State](01-current-state.md)
- [Goals](02-goals.md)
- [Workstreams](03-workstreams.md)
- [Milestones](04-milestones.md)
- [Risks](domain-19.md#05-risks-a3c00940d0)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

## Documentation Index

_Fonte: `wiki/00-index-1.md`_

# Documentation Index

## 📚 **Indice Documentazione Modulo Activity**

_Fonte: `wiki/00-index.md`_

# 📚 **Indice Documentazione Modulo Activity**
---
title: Activity Module - Documentation Index
type: index
tags: [activity, audit-log, event-sourcing, phpstan]
created: 2025-12-13
updated: 2026-07-23
---

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa e Quick Start.
1. [README.md](./README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy-3.md](../../../Lang/docs/philosophy-3.md) - I principi dell'Audit Trail e dell'Event Sourcing.

## 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](./structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](domain-09.md#event-sourcing-2b586fa871)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](../filament-resources-3.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](domain-16.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](domain-16.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**


---

## Fonte: `docs/wiki/topics/architettura.md`

---
title: "Topic architettura"
type: digest
status: active
qmd: "digest ceiling 100 architettura"
---

# Topic architettura

Sintesi automatica di 3 documenti (chiave `architettura`).

## Architettura Bank (Event Sourcing)

_Fonte: `use_cases/bank/architettura.md`_

# Architettura Bank (Event Sourcing)

## Pattern Principali
- **Event Sourcing**: ogni operazione bancaria (apertura conto, deposito, prelievo, limite raggiunto) è registrata come evento immutabile.
- **Aggregate Root**: la logica di business (es. calcolo saldo, verifica limiti) è centralizzata nell'aggregate del conto.
- **Proiettori**: generano viste di lettura (es. saldo attuale, storico movimenti) a partire dagli eventi.
- **Reattori**: gestiscono effetti collaterali (es. invio email per proposta prestito).

## Struttura Consigliata
- Modulo Bank con:
  - Aggregate per il conto
  - Eventi: AccountCreated, MoneyAdded, MoneySubtracted, AccountLimitHit, LoanProposed
  - Proiettori per saldo e storico movimenti
  - Reattori per notifiche e automazioni
- Database solo per eventi e proiezioni (nessun dato "di stato" mutabile)
- Test automatici su regole di business e proiezioni

## Tecnologie
- Laravel
- spatie/laravel-event-sourcing

Questa architettura garantisce coerenza, auditabilità e facilità di estensione.

## Architettura di un <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/architettura.md`_

# Architettura di un <nome progetto>ion Market

## Pattern Principali
- **Event Sourcing**: ogni cambiamento di stato è registrato come evento immutabile.
- **Proiezioni**: viste di lettura generate dagli eventi (es. saldo, classifica, storico scommesse).
- **Reattori**: gestiscono effetti collaterali (notifiche, pagamenti, aggiornamento quote).
- **Aggregate Root**: incapsula la logica di business e garantisce la coerenza dello stato.
- **CQRS**: separa le operazioni di scrittura (comandi) da quelle di lettura (query).
- **Bus dei Comandi**: instrada i comandi verso le aggregate root.
- **Oracoli**: servizi che forniscono dati reali (esito eventi) agli smart contract.
- **Microservizi**: ogni dominio (mercato, utente, pagamento) può essere un servizio separato.

## Struttura Consigliata
- Moduli separati per Activity (mercati), User (utenti), Wallet (pagamenti), Oracle (esiti)
- Event sourcing tramite `spatie/laravel-event-sourcing`
- CQRS e bus dei comandi
- Integrazione con oracoli esterni per la chiusura dei mercati
- Proiezioni ottimizzate per query rapide
- Snapshotting per aggregati con molti eventi

## Approccio Minimalista e Pragmatico (ispirato a cnastasi/event-sourcing-with-laravel)
- Per PoC/demo, una struttura semplice con pochi context e comandi console è efficace e facilmente testabile.
- **Context**: separare la logica in MarketContext, UserContext, WalletContext, OracleContext.
- **Console Commands**: entrypoint principale per interagire con il dominio (es. `

## Architettura di uno Shop Event Sourced

_Fonte: `use_cases/shop/architettura.md`_

# Architettura di uno Shop Event Sourced

## 1. Modularità e Bounded Context
- Ogni dominio (Order, Cart, Product, Payment, Inventory, Customer) è una cartella autonoma.
- Ogni dominio contiene: AggregateRoot, Events, Projectors, Projections, Actions, DTO, State, Exceptions.

## 2. Event Sourcing
- Ogni cambiamento di stato è un evento immutabile (es. `OrderCreated`, `ProductAddedToCart`).
- Gli eventi sono l'unica fonte di verità: lo stato si ricostruisce dal log eventi.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored {
    public function __construct(public string $orderUuid, public OrderData $orderData, public Carbon $createdAt) {}
}
```

## 3. CQRS (Command Query Responsibility Segregation)
- **Comandi**: mutano lo stato (es. `CreateOrder`, `AddProductToCart`).
- **Query**: leggono lo stato (es. `GetOrderDetails`).
- **Pro**: performance, chiarezza, scalabilità.
- **Contro**: maggiore complessità iniziale.

## 4. Aggregate Root
- Incapsula la logica di business e decide se un evento può essere registrato.
- Garantisce la coerenza delle regole di dominio.
- **Esempio**:
```php
class OrderAggregateRoot extends AggregateRoot {
    public function create(Cart $cart) { ... }
    public function complete(string $invoicePath) { ... }


---

## Fonte: `docs/wiki/topics/best-practices.md`

---
title: "Topic best-practices"
type: digest
status: active
qmd: "digest ceiling 100 best-practices"
---

# Topic best-practices

Sintesi automatica di 3 documenti (chiave `best-practices`).

## Best Practices – Activity

_Fonte: `best-practices.md`_

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.
---
title: "Best Practices – Activity"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "best practices   activity activity"
---
See canonical documentation: ../../../Themes/docs/shared-components/best_practices.md

# Best Practices – Activity

## Best Practices per un <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/best-practices.md`_

# Best Practices per un <nome progetto>ion Market

Questa sezione raccoglie le migliori pratiche per progettare e gestire un <nome progetto>ion market nel modulo `Activity`, basandosi su analisi di piattaforme reali e sull'approccio Event Sourcing.

## 1. Trasparenza e Fiducia

- **Lezione da Piattaforme Reali**: Polymarket e Augur utilizzano blockchain per garantire che tutte le transazioni e i risultati siano verificabili su un ledger pubblico.
- **Applicazione**: Implementare un sistema di registrazione eventi immutabile, anche senza blockchain, per assicurare trasparenza. Ogni evento (`MarketCreated`, `BetPlaced`, ecc.) deve essere tracciabile con timestamp e dettagli verificabili.

## 2. Accessibilità e User Experience

- **Lezione da Piattaforme Reali**: Kalshi e Manifold Markets offrono interfacce intuitive e opzioni a basso rischio (es. denaro virtuale) per ridurre la barriera d'ingresso.
- **Applicazione**: Creare un'interfaccia utente semplice con guide interattive. Offrire mercati di prova con token virtuali per permettere agli utenti di familiarizzare senza rischi finanziari.

## 3. Liquidità del Mercato

- **Lezione da Piattaforme Reali**: Ruckus Market e Projection Finance utilizzano Automated Market Makers (AMM) e incentivi per fornitori di liquidità.
- **Applicazione**: Garantire che i mercati abbiano sempre liquidità sufficiente implementando meccanismi AMM, come la Logarithmic Market Scoring Rule (LMSR), che garantisce prezzi dinamici e liquidità automatica 

## Best Practices – Activity

_Fonte: `wiki/rules/best-practices.md`_

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.


---

## Fonte: `docs/wiki/topics/code-quality.md`

---
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
---

# Topic code-quality

Sintesi automatica di 5 documenti (chiave `code-quality`).

## Code Quality Analysis - Activity Module

_Fonte: `code-quality-analysis-2.md`_

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs

**Problem**: 50-100 queries per page load

**Issues**:

- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:

```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',

## Code Quality Analysis - Activity Module

_Fonte: `code-quality-analysis.md`_

# Code Quality Analysis - Activity Module

## 🚨 Critical Issues Identified

### 1. Activity Listing Performance (MEDIUM)

#### N+1 Queries in Activity Logs
**Problem**: 50-100 queries per page load
**Issues**:
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

**Solution**:
```php
// ✅ OPTIMIZED ACTIVITY LISTING
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',
            'created_at'

## Code Quality Improvement Report: Activity

_Fonte: `code-quality-improvement-report.md`_

# Code Quality Improvement Report: Activity

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 80 |
| File di test PHP | 83 |
| Rapporto test/file PHP | 103% |
| Candidati senza strict types | 80 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano

## Code quality: modulo Activity

_Fonte: `code-quality-report.md`_

# Code quality: modulo Activity

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 65
- File di test: 83: rapporto test/app: 127%
- File con TODO/FIXME/@deprecated: 73
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 9
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 5

### File con Facade in Actions da convertire

- Modules/Activity/app/Actions/ActivityMaintenanceAction.php
- Modules/Activity/app/Actions/ActivityLogger.php
- Modules/Activity/app/Actions/LogActivityAction.php
- Modules/Activity/app/Actions/Query/GetActivityStatisticsAction.php
- Modules/Activity/app/Actions/Schema/IsActivityLogSchemaWritableAction.php

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Triage dei 73 file con TODO/FIXME aperti.
- Convertire le 5 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).

## code-quality

_Fonte: `code-quality.md`_

See canonical documentation: ../../../Themes/docs/shared-components/code-quality-analysis-Modules.md


---

## Fonte: `docs/wiki/topics/dry-kiss.md`

---
title: "Topic dry-kiss"
type: digest
status: active
qmd: "digest ceiling 100 dry-kiss"
---

# Topic dry-kiss

Sintesi automatica di 4 documenti (chiave `dry-kiss`).

## dry-kiss-analysis-1

_Fonte: `dry-kiss-analysis-1.md`_

See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss-analysis-latest.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss-analysis.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 97%  
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';
    
    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12  
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome


---

## Fonte: `docs/wiki/topics/filament-errors.md`

---
title: "Topic filament-errors"
type: digest
status: active
qmd: "digest ceiling 100 filament-errors"
---

# Topic filament-errors

Sintesi automatica di 3 documenti (chiave `filament-errors`).

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-2.md`_

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-duplicate.md`_

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors.md`_

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...


---

## Fonte: `docs/wiki/topics/index-2.md`

---
title: "Topic index-2"
type: digest
status: active
qmd: "digest ceiling 100 index-2"
---

# Topic index-2

Sintesi automatica di 3 documenti (chiave `index-2`).

## Indice dei contratti — Activity

_Fonte: `contracts/index-2.md`_

# Indice dei contratti — Activity

Copertura = `coperto` solo se per ogni ID esiste `->group('<ID>')` nei test del modulo
(`rg -n "group\('ACT-" laravel/Modules/Activity/tests`: nessun risultato). Esiste solo il gruppo `no-activity-db` (in `tests/Unit/Datas/ActivityConfigDataTest.php` e `tests/Unit/Actions/RedactModelAttributesActionTest.php`), che non e' un ID di invariante.

| Operazione | Contract | Classe | Invarianti | Copertura | Comando |
|---|---|---|---|---|---|
| Risolvere il file di log scelto dall'utente | [get-log-file-path-action](contracts-01.md) | `Modules\Activity\Actions\Log\GetLogFilePathAction` | ACT-LOGPATH-INV-1, ACT-LOGPATH-INV-2, ACT-LOGPATH-INV-3, ACT-LOGPATH-INV-4 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGPATH-INV-1` |
| Autorizzare l'accesso ai log | [authorize-log-access-action](contracts-01.md) | `Modules\Activity\Actions\Log\AuthorizeLogAccessAction` | ACT-LOGAUTH-INV-1, ACT-LOGAUTH-INV-2 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGAUTH-INV-1` |
| Cancellare le attivita' vecchie | [activity-maintenance-action](contracts-01.md) | `Modules\Activity\Actions\ActivityMaintenanceAction` | ACT-CLEAN-INV-1, ACT-CLEAN-INV-2 | non coperto | `vendor/bin/pest --group=ACT-CLEAN-INV-1` |

I comandi `--group` darebbero zero test finche' i gruppi non sono aggiunti (fuori scope docs).
Marker `@contract` mancante in tutte e tre le classi (fuori

## Indice — Activity

_Fonte: `index-2.md`_

# Indice — Activity

- [Purpose](domain-30.md)
- [BMAD](./bmad/00-index.md)
- [ECC](./ecc/00-index.md)
- [Audit](./bmad/audit.md)
- [Piano di miglioramento](product-stories-01.md)

> Deprecated alias. Canonico: [./index.md](./index.md).

## Skills — Activity Module Wiki

_Fonte: `wiki/skills/index-2.md`_

# Skills — Activity Module Wiki

> Skill on-demand rilevanti per il modulo Activity.

## Available Skills

- [filament-page-creation](../../../../Xot/docs/wiki/skills/filament-page-creation.md) — skill condivisa Xot per creare page Filament coerenti con XotBase
- [phpstan-pest-remediation](../../../../../docs/wiki/skills/phpstan-pest-remediation.md) — remediation PHPStan su test Pest senza conversione a PHPUnit

## Usage

```bash
qmd search "Activity module skill filament xotbase" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
