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
- [testing-errors-fixes](raccolta-verifiche-parte-d.md#testing-errors-fixes-ada1cb5193) - Errori risolti e correzioni
- [testing-rules](raccolta-verifiche-parte-d.md#testing-rules-8ae8bc8cc1)
- [testing-strategy-implementation](raccolta-verifiche-parte-d.md#testing-strategy-implementation-ccb60761db)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)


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
- [testing-errors-fixes](raccolta-verifiche-parte-d.md#testing-errors-fixes-ada1cb5193) - Errori risolti e correzioni
- [testing-rules](raccolta-verifiche-parte-d.md#testing-rules-8ae8bc8cc1)
- [testing-strategy-implementation](raccolta-verifiche-parte-d.md#testing-strategy-implementation-ccb60761db)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a)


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
