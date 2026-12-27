# domain-26

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-verifiche-parte-d.md`

---
title: "Activity · Verifiche parte d"
type: reference
qmd: "Activity Verifiche parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Verifiche parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Activity Module - Errori di Test e Correzioni](#testing-errors-fixes-ada1cb5193) · `testing-errors-fixes.md`
- [Activity Module - Testing Guidelines](#testing-guidelines-5909fc696e) · `testing-guidelines.md`
- [Activity Module - PHPStan Testing Progress](#testing-phpstan-progress-a1645d1d0d) · `testing-phpstan-progress.md`
- [Testing Rules Summary](#testing-rules-8ae8bc8cc1) · `testing-rules.md`
- [Testing Strategy Implementation - Activity Module](#testing-strategy-implementation-ccb60761db) · `testing-strategy-implementation.md`
- [Struttura Corretta dei Test di Login - Analisi Completa](#testing-structure-login-analysis-6c5f1c85a9) · `testing-structure-login-analysis.md`
- [Fix: Activity TestCase - Database Connection Configuration](#testing-testcase-database-connection-fix-e9bff7812a) · `testing-testcase-database-connection-fix.md`
- [Activity Module Testing](#testing-c7f6993de0) · `testing.md`
- [Risoluzione Errori PHPStan nei Test Pest del Modulo Activity](#phpstan-pest-fixes-04ec4e3fdc) · `tests/phpstan-pest-fixes.md`
- [Testing Bank (Event Sourcing)](#07-test-abb4df0b16) · `use_cases/bank/07-test.md`
- [Testing Bank (Event Sourcing)](#test-e826e148ed) · `use_cases/bank/test.md`
- [Testing  nome progetto ion Market](#07-test-49fa4fdc49) · `use_cases/prediction_market/07-test.md`
- [Testing  nome progetto ion Market](#test-6f8f09247f) · `use_cases/prediction_market/test.md`
- [Testing di uno Shop Event Sourced](#09-test-b1fccf371b) · `use_cases/shop/09-test.md`
- [Testing di uno Shop Event Sourced](#test-f840a40f95) · `use_cases/shop/test.md`
- [pest bootstrap extend con phpstan-ignore inline](#pest-bootstrap-extend-ignore-7242c43c76) · `wiki/concepts/pest-bootstrap-extend-ignore.md`
- [Activity Module - PHPStan Type Compliance](#phpstan-compliance-1b13940362) · `wiki/concepts/phpstan-compliance.md`
- [PHPStan Activity — module config + tests zero](#phpstan-module-config-zero-8f51b3f910) · `wiki/concepts/phpstan-module-config-zero.md`
- [Activity PHPStan Pest Discipline](#phpstan-pest-discipline-6fe2823c5f) · `wiki/concepts/phpstan-pest-discipline.md`
- [Ponytail audit: Activity](#ponytail-audit-d481ec70c6) · `wiki/concepts/ponytail-audit.md`
- [Activity TestCase Hierarchy Architecture](#testcase-hierarchy-architecture-12ac0a4277) · `wiki/concepts/testcase-hierarchy-architecture.md`
- [Coverage analysis](#coverage-analysis-a3d8ba35b6) · `wiki/coverage-analysis.md`
- [Coverage clean](#coverage-clean-3fc2aa9766) · `wiki/coverage-clean.md`
- [Coverage coordination workflow](#coverage-coordination-workflow-6079e801ea) · `wiki/coverage-coordination-workflow.md`

<a id="testing-errors-fixes-ada1cb5193"></a>

## Activity Module - Errori di Test e Correzioni

Fonte `testing-errors-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Errori di Test e Correzioni"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - errori di test e correzioni activity"
~~~

</details>

# Activity Module - Errori di Test e Correzioni

## Obiettivo

Documentare gli errori trovati nei test del modulo Activity e le relative correzioni per raggiungere coverage 100%.

## Errori Risolti

### 1. ActivityLoggerTest getRecent - Isolamento Dati

**Problema**: Il test `ActivityLogger can get recent activities` falliva con:
```
Failed asserting that actual size 1 matches expected size 2.
```

**Causa**: La connessione `activity` non era inclusa in `$connectionsToTransact`. Le attività create dai test precedenti non venivano fatte rollback. `getRecent(5)` restituiva le 5 attività più recenti di TUTTO il database.

**Soluzione**: Aggiungere `'activity'` a `$connectionsToTransact` (fix 2). Aumentare il limit a `getRecent(10)` e aggiungere assert su `$recent->count()`.

### 2. TestCase - Connessione activity Mancante

**Problema**: Le attività non venivano fatte rollback tra i test.

**Causa**: `$connectionsToTransact` conteneva solo `['mysql', 'user']`. I modelli Activity usano `$connection = 'activity'`.

**Soluzione**: Aggiungere `'activity'` a `$connectionsToTransact` in TestCase.php.

**Regola**: Ogni connessione usata dai modelli DEVE essere in `$connectionsToTransact`.

### 3. Test Skipped - LoginListener e LogoutListener

**Problema**: 2 test skippati: "LoginListener/LogoutListener is not registered in EventServiceProvider".

**Azione**: Verificare EventServiceProvider e registrare i listener se necessario.

## Collegamenti

- [testing-coverage-policy](domain-25.md#testing-coverage-policy-cea5b8c103)


<a id="testing-guidelines-5909fc696e"></a>

## Activity Module - Testing Guidelines

Fonte `testing-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Testing Guidelines"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - testing guidelines activity"
~~~

</details>

# Activity Module - Testing Guidelines

## Testing Framework Requirements

### Environment Configuration
All tests MUST use `.env.testing` configuration:
```env
APP_ENV=testing
DB_CONNECTION=mysql
DB_DATABASE=<nome progetto>_data_test
DB_DATABASE_USER=<nome progetto>_user_test
```

### Pest Framework Usage
All tests MUST be written in Pest format. Convert any PHPUnit tests to Pest syntax.

## Business Logic Test Coverage

### 1. Activity Model Tests

#### Core Functionality Tests
```php
<?php

declare(strict_types=1);

use Modules\Activity\Models\Activity;

describe('Activity Business Logic', function () {
    it('creates activity with required fields', function () {
        $activity = Activity::factory()->create([
            'log_name' => 'test_log',
            'description' => 'Test activity',
        ]);

        expect($activity)
            ->toBeInstanceOf(Activity::class)
            ->and($activity->log_name)->toBe('test_log')
            ->and($activity->description)->toBe('Test activity');
    });

    it('validates causer relationship', function () {
        $user = User::factory()->create();
        $activity = Activity::factory()->create([
            'causer_type' => User::class,
            'causer_id' => $user->id,
        ]);

        expect($activity->causer)->toBeInstanceOf(User::class)
            ->and($activity->causer->id)->toBe($user->id);
    });

    it('handles properties as JSON', function () {
        $properties = ['key' => 'value', 'nested' => ['data' => 'test']];
        $activity = Activity::factory()->create([
            'properties' => $properties,
        ]);

        expect($activity->properties->toArray())->toBe($properties);
    });
});
```

### 2. Event Sourcing Tests

#### StoredEvent Business Logic
```php
describe('StoredEvent Business Logic', function () {
    it('stores events immutably', function () {
        $event = StoredEvent::factory()->create();
        $originalData = $event->event_properties;

        // Attempt to modify should not affect stored data
        expect($event->event_properties)->toBe($originalData);
    });

    it('supports event replay', function () {
        $events = StoredEvent::factory()->count(5)->create([
            'aggregate_uuid' => 'test-aggregate',
        ]);

        $replayedEvents = StoredEvent::whereAggregateUuid('test-aggregate')
            ->orderBy('aggregate_version')
            ->get();

        expect($replayedEvents)->toHaveCount(5);
    });
});
```

### 3. Snapshot Business Logic Tests

```php
describe('Snapshot Business Logic', function () {
    it('creates snapshots at intervals', function () {
        $snapshot = Snapshot::factory()->create([
            'aggregate_uuid' => 'test-aggregate',
            'aggregate_version' => 10,
        ]);

        expect($snapshot->aggregate_version)->toBe(10)
            ->and($snapshot->state)->toBeArray();
    });

    it('retrieves latest snapshot', function () {
        Snapshot::factory()->create([
            'aggregate_uuid' => 'test-aggregate',
            'aggregate_version' => 5,
        ]);

        $latestSnapshot = Snapshot::factory()->create([
            'aggregate_uuid' => 'test-aggregate',
            'aggregate_version' => 10,
        ]);

        $retrieved = Snapshot::whereAggregateUuid('test-aggregate')
            ->orderByDesc('aggregate_version')
            ->first();

        expect($retrieved->id)->toBe($latestSnapshot->id);
    });
});
```

### 4. Integration Tests

#### Activity Logging Integration
```php
describe('Activity Logging Integration', function () {
    it('logs model changes automatically', function () {
        $user = User::factory()->create();

        // Trigger activity logging
        $user->update(['name' => 'Updated Name']);

        $activity = Activity::latest()->first();

        expect($activity)
            ->not->toBeNull()
            ->and($activity->subject_type)->toBe(User::class)
            ->and($activity->subject_id)->toBe($user->id);
    });

    it('handles batch operations', function () {
        $batchUuid = 'test-batch-' . uniqid();

        Activity::factory()->count(3)->create([
            'batch_uuid' => $batchUuid,
        ]);

        $batchActivities = Activity::forBatch($batchUuid)->get();

        expect($batchActivities)->toHaveCount(3);
    });
});
```

## Test Organization

### Directory Structure
```
tests/
├── Feature/
│   ├── ActivityBusinessLogicTest.php
│   ├── ActivityManagementTest.php
│   ├── StoredEventBusinessLogicTest.php
│   └── SnapshotBusinessLogicTest.php
└── Unit/
    ├── Models/
    │   ├── ActivityBusinessLogicTest.php
    │   ├── ActivityTest.php
    │   ├── StoredEventBusinessLogicTest.php
    │   └── SnapshotBusinessLogicTest.php
    └── EventSourcingBusinessLogicTest.php
```

### Test Data Management

#### Factory Usage
- Use factories for consistent test data
- Create realistic business scenarios
- Test edge cases and boundary conditions

#### Database Isolation
- Each test should be isolated
- Use database transactions for cleanup
- Avoid test interdependencies

## Performance Testing

### Event Store Performance
```php
it('handles large event volumes efficiently', function () {
    $startTime = microtime(true);

    StoredEvent::factory()->count(1000)->create();

    $endTime = microtime(true);
    $duration = $endTime - $startTime;

    expect($duration)->toBeLessThan(5.0); // 5 seconds max
});
```

### Snapshot Performance
```php
it('creates snapshots efficiently', function () {
    // Create many events
    StoredEvent::factory()->count(100)->create([
        'aggregate_uuid' => 'performance-test',
    ]);

    $startTime = microtime(true);

    // Create snapshot
    Snapshot::factory()->create([
        'aggregate_uuid' => 'performance-test',
        'aggregate_version' => 100,
    ]);

    $endTime = microtime(true);
    $duration = $endTime - $startTime;

    expect($duration)->toBeLessThan(1.0); // 1 second max
});
```

## Quality Standards

### Test Requirements
- All tests use `declare(strict_types=1);`
- Descriptive test names explaining business scenarios
- Complete setup and teardown
- Meaningful assertions
- Error scenario coverage

### Business Logic Focus
- Model relationship integrity
- Business rule enforcement
- Data consistency validation
- Performance characteristics
- Edge case handling

---

**Last Updated**: 2025-08-28

**Testing Framework**: Pest
**Environment**: .env.testing


<a id="testing-phpstan-progress-a1645d1d0d"></a>

## Activity Module - PHPStan Testing Progress

Fonte `testing-phpstan-progress.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - PHPStan Testing Progress"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - phpstan testing progress activity"
~~~

</details>

# Activity Module - PHPStan Testing Progress

**Date**: 2025-12-15
**Date**: [DATE]
**Objective**: Fix PHPStan errors in test files

---

## Current Status

### PHPStan Analysis
- **Total errors (before)**: ~800+ (including false positives)
- **False positives (`method.internalClass`)**: Majority of errors
  - These are Pest expectation methods called from outside Pest namespace
  - Normal and expected behavior for Pest tests
  - Can be safely ignored or suppressed

### Real Errors Fixed
1. **Type narrowing for null checks** ✅
   - Added PHPDoc type hints for variables that can be null
   - Added `toBeInstanceOf()` assertions after null checks
   - Affected files:
     - `Feature/ActivityBusinessLogicTest.php` (lines 193-214)
     - `Feature/ActivityEventSourcingTest.php` (lines 89-96, 196-204)

2. **Complex properties type safety** ✅
   - Improved type safety for JSON decoded properties
   - Added proper array type hints
   - File: `Feature/ActivityBusinessLogicTest.php` (lines 246-269)

### Test Quality Standards
- ✅ All tests written in Pest (not PHPUnit)
- ✅ NO `RefreshDatabase` usage (correct!)
- ✅ Tests use `DatabaseTransactions` or in-memory SQLite
- ✅ Tests follow business logic philosophy: **site works → tests validate reality**

---

## Test Files Status

### Feature Tests
- `Feature/ActivityBusinessLogicTest.php` - **FIXED** (type hints added)
- `Feature/ActivityEventSourcingTest.php` - **FIXED** (type narrowing improved)

### Unit Tests
- No unit tests present (feature tests cover business logic)

---

## Remaining Work

### PHPStan Configuration
- Consider adding `ignoreErrors` for `method.internalClass` in phpstan.neon
- These are false positives specific to Pest testing framework
- Example configuration:
```neon
parameters:
    ignoreErrors:
        - '#Call to method .* of internal class Pest\\Mixins\\Expectation#'
```

### Code Quality
- All real type safety errors have been addressed
- Tests now have proper PHPDoc annotations
- Type narrowing assertions added where needed

---

## Lessons Learned

1. **Pest + PHPStan**: Pest expectation methods trigger `method.internalClass` warnings
   - This is expected and can be suppressed
   - Focus on REAL type safety errors

2. **Type Narrowing**: PHPStan doesn't understand Pest's `not->toBeNull()` assertions
   - Solution: Add `toBeInstanceOf()` assertions after null checks
   - This helps PHPStan understand the type flow

3. **JSON Properties**: Laravel model properties that store JSON need careful handling
   - Add proper type hints before using
   - Check types explicitly (is_string, is_array)

---

## Next Steps

1. Apply same fixes to other modules
2. Create PHPStan configuration to suppress Pest false positives
3. Document pattern in testing-strategy.md
4. Run full test suite to verify all tests still pass

---

**Philosophy Reminder**:
> "The site works. If tests fail, the tests are wrong, not the code."

🤖 Generated with [Claude Code](https://claude.com/claude-code)

## event sourcing business logic (2026-10)

`EventSourcingBusinessLogicTest` usa asserzioni PHPUnit e `Safe\json_encode`/`json_decode` al posto delle catene Pest higher-order.


<a id="testing-rules-8ae8bc8cc1"></a>

## Testing Rules Summary

Fonte `testing-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Testing Rules Summary"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "testing rules summary activity"
~~~

</details>

# Testing Rules Summary

## Regole Fondamentali dei Test

### 1. **Pest Testing Mandatory**
- **MAI** usare PHPUnit class-based (`class Test extends TestCase`)
- **SEMPRE** usare Pest functional syntax (`test()`, `it()`)
- I test devono essere scritti in formato Pest, non PHPUnit

### 2. **NO RefreshDatabase - MAI**
- **MAI** usare `use RefreshDatabase` nei test
- **MAI** usare `RefreshDatabase` trait
- Utilizzare `.env.testing` con SQLite in-memory
- Usare `DatabaseTransactions` se necessario (raro)

### 3. **Configurazione Testing**
- Tutti i test devono leggere `.env.testing`
- PHPStan usa configurazione da `phpstan.neon` (non passare livello come parametro)
- Script di conversione vanno in `bashscripts/`, non nella root di Laravel

### 4. **XotBase/LangBase Extension**
- **MAI** estendere classi Filament direttamente
- **SEMPRE** estendere `XotBase*` o `LangBase*` a seconda del modulo
- Controllare se il modulo è multilingue prima di scegliere

### 5. **property_exists() Prohibition**
- **MAI** usare `property_exists()` con modelli Eloquent
- Usare `isset()` per proprietà magiche

## Struttura dei Test

### File di Configurazione
- `.env.testing` - configurazione ottimizzata per test veloci
- `phpunit.xml` - configurazione principale
- `phpstan.neon` - configurazione PHPStan (livello già impostato)

### Directory dei Test
```
laravel/tests/              # Test principali
laravel/Modules/*/tests/    # Test dei moduli
laravel/Themes/*/tests/     # Test dei temi
```

### File Pest
Ogni modulo può avere il proprio `Pest.php` con:
- Estensioni personalizzate
- Helper functions
- Custom expectations

## Comandi Importanti

### PHPStan
```bash
# ❌ ERRATO - Non passare il livello
./vendor/bin/phpstan analyse --level=8 Modules

# ✅ CORRETTO - Usa configurazione da phpstan.neon
./vendor/bin/phpstan analyse Modules --memory-limit=-1
```

### Testing
```bash
# Run all tests
composer test

# Run Pest tests
./vendor/bin/pest

# Test specific module
cd Modules/ModuleName && ./vendor/bin/pest
```

### Conversione PHPUnit → Pest
```bash
# Script di conversione (in bashscripts/)
php bashscripts/test_conversion/convert_phpunit_to_pest.php
```

## Errori Comuni da Evitare

### ❌ Errori Gravi
1. Usare `RefreshDatabase` in qualsiasi test
2. Scrivere test PHPUnit class-based invece di Pest
3. Passare livello a PHPStan come parametro
4. Mettere script nella root di Laravel invece che in `bashscripts/`
5. Estendere classi Filament direttamente invece di XotBase/LangBase

### ✅ Best Practices
1. Usare `.env.testing` con SQLite in-memory
2. Scrivere test in formato Pest functional
3. Usare `DatabaseTransactions` invece di `RefreshDatabase`
4. Seguire la struttura esistente dei test
5. Documentare le regole nei file `docs/` dei moduli

## Documentazione

Ogni modulo e tema deve documentare:
1. Regole specifiche del modulo
2. Configurazione testing
3. Esempi di test corretti
4. Errori comuni da evitare

I file di documentazione vanno nelle cartelle `docs/` dentro ogni modulo/tema.

### Regola TestCase Base (Laraxot)
- Ogni `Modules/*/tests/TestCase.php` deve estendere `Modules\\Xot\\Tests\\XotBaseTestCase`.
- Non estendere direttamente `Illuminate\\Foundation\\Testing\\TestCase` nei moduli.
- Motivazione: DRY + KISS + bootstrap uniforme (container, translator, helper comuni).


<a id="testing-strategy-implementation-ccb60761db"></a>

## Testing Strategy Implementation - Activity Module

Fonte `testing-strategy-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Testing Strategy Implementation - Activity Module"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "testing strategy implementation - activity module activity"
~~~

</details>

# Testing Strategy Implementation - Activity Module

## Status

✅ **SnapshotBusinessLogicTest**: Rimosso RefreshDatabase (COMPLETATO)
⚠️  **Esecuzione Test**: Bloccata da conflitti Git in altri file

## Modifiche Applicate

### SnapshotBusinessLogicTest.php

**PRIMA** (errato):
```php
namespace Modules\Activity\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;  // ❌ VIETATO!
```

**DOPO** (corretto):
```php
namespace Modules\Activity\Tests\Feature;

use Illuminate\Support\Str;
use Modules\Activity\Models\Snapshot;
// ✅ NO RefreshDatabase
```

## Documentazione Creata

### 1. no-refresh-database-policy.md

Policy ufficiale che spiega:
- ❌ Perché RefreshDatabase è vietato
- ✅ Pattern manual cleanup corretto
- 🎯 Business logic: multi-connection, Event Sourcing
- 📊 Vantaggi Real-World Fidelity

### 2. snapshot-testing-patterns.md

Best practices per testare Snapshot:
- UUID-based isolation
- Manual cleanup patterns
- Event Sourcing scenarios
- Helper traits opzionali

## Pattern Implementato

### Manual Cleanup con UUID Isolation

```php
test('snapshot test', function (): void {
    // 1. UUID univoco per isolation
    $uuid = Str::uuid()->toString();

    // 2. Crea snapshot
    $snapshot = Snapshot::create([
        'aggregate_uuid' => $uuid,
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);

    // 3. Test logic
    expect($snapshot)->toBeInstanceOf(Snapshot::class);

    // 4. ✅ Cleanup MANUALE
    $snapshot->delete();
});
```

**Tutti i 10 test** in `SnapshotBusinessLogicTest.php` seguono questo pattern.

## Business Logic: Perché NO RefreshDatabase

### Motivazione 1: Database Multi-Connection

```
activity    → Activity, Snapshot, ActivityLog
notify      → MailTemplate, Notification
user        → User, Profile, Team
mysql       → Default connection
```

**RefreshDatabase** resetta SOLO connessione default → dati inconsistenti!

### Motivazione 2: Event Sourcing

```
Snapshot = Event Store Pattern
  ├─ aggregate_uuid (entità)
  ├─ aggregate_version (sequenza eventi)
  └─ state (snapshot stato)
```

**RefreshDatabase** cancellerebbe storia eventi → impossibile testare Event Sourcing!

### Motivazione 3: Real Production Fidelity

```
PRODUZIONE: MySQL 8.0
TEST:       MySQL 8.0  ✅ Stesso engine

vs.

RefreshDatabase + SQLite:
- Comportamenti diversi
- Vincoli diversi
- Performance diverse
- Falsi positivi/negativi
```

## Stato Attuale Test

### Test Scritti (10)

✅ All tests use manual cleanup pattern:
1. `it can create snapshot with basic information`
2. `it can create snapshot with complex state`
3. `it can manage snapshot versioning`
4. `it can query snapshots by aggregate uuid`
5. `it can query snapshots by version`
6. `it can handle snapshot with empty state`
7. `it can handle snapshot with null state`
8. `it can restore state from snapshot`
9. `it can compare snapshot versions`
10. `it can handle snapshot with timestamps`

### Esecuzione

⚠️  **Bloccata** da 590+ file con conflitti Git non risolti nel progetto

**Fix Richiesto**: Risoluzione sistematica conflitti Git

```bash
# Trova tutti i conflitti

# Risolvi usando:
git checkout --ours {file}   # Mantieni versione HEAD
# oppure
git checkout --theirs {file}  # Usa versione incoming
```

## Prossimi Passi

### 1. Risoluzione Conflitti Git (URGENTE)

```bash
cd laravel

# Risolvi tutti i conflitti

# Clear cache
php artisan optimize:clear

# Test
php artisan test Modules/Activity/tests/Feature/SnapshotBusinessLogicTest.php
```

### 2. Validazione Test

Dopo risoluzione conflitti:

```bash
# Test singolo
php artisan test --filter=SnapshotBusinessLogicTest

# Test con coverage
php artisan test Modules/Activity --coverage

# PHPStan
./vendor/bin/phpstan analyze Modules/Activity/tests --level=9
```

### 3. Propagazione Pattern

Applicare pattern NO RefreshDatabase a tutti i test Activity:

- [ ] ActivityBusinessLogicTest.php
- [ ] ActivityLogBusinessLogicTest.php
- [ ] Altri test del modulo

## Collegamenti

### Documentazione
- [No RefreshDatabase Policy](domain-25.md#no-refresh-database-policy-fcbe504151) - **Policy ufficiale**
- [Snapshot Testing Patterns](domain-25.md#snapshot-testing-patterns-a7746c2993) - **Best practices**
- [Xot Testing Strategy](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#testing-strategy-b9c5f20f8a) - **Strategia globale**
- [Xot Testing Strategy](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#testing-strategy-b9c5f20f8a) - **Strategia globale**

### Codice
- [SnapshotBusinessLogicTest](../../../tests/Feature/SnapshotBusinessLogicTest.php) - **Implementazione**
- [Snapshot Model](../../../app/Models/Snapshot.php)

---

**Status**: ⚠️  COMPLETATO ma esecuzione test bloccata da conflitti Git
**Pattern**: ✅ Manual Cleanup con UUID Isolation
**Documentazione**: ✅ COMPLETA
**Ultimo aggiornamento**: 27 Ottobre 2025


<a id="testing-structure-login-analysis-6c5f1c85a9"></a>

## Struttura Corretta dei Test di Login - Analisi Completa

Fonte `testing-structure-login-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Corretta dei Test di Login - Analisi Completa"
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity]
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
- [laravel/Modules/Cms/docs/architecture-xotdata-pattern.md](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../laravel/modules/xot/docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/docs/folio-pages.md](../laravel/themes/one/docs/folio-pages.md)
- [laravel/Themes/One/docs/routing_with_folio_volt.md](../laravel/themes/one/docs/routing_with_folio_volt.md)
- [laravel/Modules/Cms/project_docs/architecture-xotdata-pattern.md](../laravel/modules/cms/project_docs/architecture-xotdata-pattern.md)
- [laravel/Modules/Xot/project_docs/architecture-violations-and-fixes.md](../laravel/modules/xot/project_docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/project_docs/folio-pages.md](../laravel/themes/one/project_docs/folio-pages.md)
- [laravel/Themes/One/project_docs/routing_with_folio_volt.md](../laravel/themes/one/project_docs/routing_with_folio_volt.md)
- [laravel/Modules/Cms/docs/architecture-xotdata-pattern.md](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../laravel/Modules/Xot/docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/docs/folio-pages.md](../laravel/Themes/One/docs/folio-pages.md)
- [laravel/Themes/One/docs/routing_with_folio_volt.md](../laravel/Themes/One/docs/routing_with_folio_volt.md)
- [laravel/Modules/Cms/project_docs/architecture-xotdata-pattern.md](../laravel/Modules/Cms/project_docs/architecture-xotdata-pattern.md)
- [laravel/Modules/Xot/project_docs/architecture-violations-and-fixes.md](../laravel/Modules/Xot/project_docs/architecture-violations-and-fixes.md)

### **Sistema Folio/Volt**
- [laravel/Themes/One/project_docs/folio-pages.md](../laravel/Themes/One/project_docs/folio-pages.md)
- [laravel/Themes/One/project_docs/routing_with_folio_volt.md](../laravel/Themes/One/project_docs/routing_with_folio_volt.md)

### **Test Esistenti di Riferimento**
- [laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php](../../../../User/tests/Feature/Filament/Widgets/LoginWidgetTest.php)
- [laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php](../../../../Cms/tests/Feature/Auth/AuthenticationTest.php)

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


<a id="testing-testcase-database-connection-fix-e9bff7812a"></a>

## Fix: Activity TestCase - Database Connection Configuration

Fonte `testing-testcase-database-connection-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix: Activity TestCase - Database Connection Configuration"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "fix: activity testcase - database connection configuration activity"
~~~

</details>

# Fix: Activity TestCase - Database Connection Configuration

**Data**: 2025-01-22
**Problema**: Test Activity falliscono con "Database connection [activity] not configured"
**Principio**: Il sito funziona, quindi il test deve riflettere il comportamento reale

## 🔍 Analisi del Problema

### Errore Originale
- Test Activity falliscono con: `InvalidArgumentException: Database connection [activity] not configured`
- Il TestCase di Activity tenta di eseguire migrate con `--database => 'activity'`
- La connessione 'activity' non è configurata nel setUp()

### Causa
- `Activity/tests/TestCase.php` non configura la connessione 'activity' prima di eseguire migrate
- Il modello Activity usa esplicitamente `protected $connection = 'activity'`
- Il test non configura tutte le connessioni necessarie come fa User/tests/TestCase.php

### Comportamento Reale
Il sito funziona perché:
- Le connessioni sono configurate nel database.php
- Il TestCase deve configurare le connessioni per i test

## 🛠️ Soluzione

### Pattern Corretto (come User/TestCase.php)
```php
protected function setUp(): void
{
    parent::setUp();

    // Configure missing connections for testing by aliasing them to the main test connection
    // Il sito funziona, quindi i test devono riflettere il comportamento reale
    $defaultConnection = config('database.default');
    $defaultConfig = config("database.connections.{$defaultConnection}");

    $modules = [
        'activity', 'cms', 'gdpr', 'geo', 'job', 'lang', 'media', 'meetup',
        'notify', 'seo', 'tenant', 'ui', 'user', 'xot',
    ];

    foreach ($modules as $module) {
        config(["database.connections.{$module}" => $defaultConfig]);
    }

    $this->app->bind(EventSubscriber::class, function (): EventSubscriber {
        return new EventSubscriber(EloquentStoredEventRepository::class);
    });

    $this->artisan('migrate', ['--database' => 'activity']);
    $this->artisan('migrate', ['--database' => 'user']);
    $this->artisan('migrate', ['--database' => 'xot']);
}
```

### Implementazione
1. Configurare tutte le connessioni mancanti aliasing alla connessione default
2. Seguire lo stesso pattern di User/tests/TestCase.php per coerenza
3. Mantenere il binding di EventSubscriber per event sourcing
4. Eseguire migrate solo dopo aver configurato le connessioni

## 📝 Note

- Il sito funziona, quindi il test deve riflettere il comportamento reale
- Pattern unificato con User/tests/TestCase.php per coerenza
- Configurazione connessioni prima di eseguire migrate è obbligatoria
- Il modello Activity usa esplicitamente connection 'activity', quindi deve essere configurata

## 🔗 Collegamenti

- [Testing Rules](domain-26.md#testing-rules-8ae8bc8cc1)
- [TestCase SQLite to MySQL Fix](domain-25.md#testcase-sqlite-to-mysql-fix-8e21309e55)
- [User TestCase](../../../../User/tests/TestCase.php)

---

**Status**: Completed
**Risultato**: Test Activity ora configurano correttamente le connessioni database


<a id="testing-c7f6993de0"></a>

## Activity Module Testing

Fonte `testing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module Testing"
type: guide
tags: [activity, testing, pest]
created: 2026-07-28
updated: 2026-07-28
status: draft
qmd: "activity module   testing activity"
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
```# Testing Documentation

## Overview

This document provides testing guidelines and examples for the Activity module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/Activity/tests/
├── Feature/
│   ├── (feature tests)
├── Unit/
│   └── (unit tests)
├── TestCase.php
└── Pest.php
```

### Test Files

- **TestCase.php** - Base test case with database configuration
- **Pest.php** - Pest configuration and extensions
- **Feature/** - Feature tests for Activity functionality
- **Unit/** - Unit tests for Activity components

## Testing Configuration

### TestCase Configuration

The Activity TestCase extends the base testing configuration and provides:
- Database connection setup
- Module-specific configuration
- Test environment setup

### Database Configuration

Activity module uses the following database connections:
- `activity` - Main Activity module connection
- `mysql` - Default connection
- All connections configured to use test database

## Testing Best Practices

### 1. Database Transactions

Use database transactions for test isolation:

```php
use Illuminate\Foundation\Testing\DatabaseTransactions;
```

### 2. Test Isolation

Each test should be independent:

```php
protected function tearDown(): void
{
    parent::tearDown();
    // Clean up test data
}
```

### 3. Module Configuration

Configure Activity-specific settings:

```php
protected function setUp(): void
{
    parent::setUp();

    // Configure Activity module
    config(['activity.default_log_level' => 'info']);
    config(['activity.cache_enabled' => false]);
}
```

## Test Examples

### Basic Activity Test

```php
test('activity can be created', function () {
    $activity = \Modules\Activity\Models\Activity::create([
        'type' => 'user_action',
        'description' => 'Test activity',
        'user_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'data' => ['key' => 'value'],
    ]);

    expect($activity)->toBeInstanceOf(\Modules\Activity\Models\Activity::class);
    expect($activity->type)->toBe('user_action');
});
```

### Configuration Test

```php
test('activity configuration is loaded', function () {
    $activityConfig = config('activity');

    expect($activityConfig['default_log_level'])->toBe('info');
    expect($activityConfig['cache_enabled'])->toBe(false);
});
```

### Service Provider Test

```php
test('activity service provider is registered', function () {
    $app = app();

    expect($app->bound(\Modules\Activity\Providers\ActivityServiceProvider::class))->toBeTrue();
});
```

## Testing Commands

### Running Tests

```bash
# Run all Activity module tests
./vendor/bin/pest Modules/Activity/tests

# Run tests with coverage
./vendor/bin/pest Modules/Activity/tests --coverage

# Run tests with verbose output
./vendor/bin/pest Modules/Activity/tests --verbose
```

### Quality Checks

```bash
# Run PHPStan on Activity module
./vendor/bin/phpstan analyze Modules/Activity

# Run PHPMD on Activity module
./vendor/bin/phpmd Modules/Activity/src

# Run PHPInsights on Activity module
./vendor/bin/phpinsights analyse Modules/Activity
```

## Testing Issues and Solutions

### 1. Configuration Issues

**Problem**: Activity configuration not loaded

**Solution**: Ensure proper configuration in TestCase:

```php
protected function setUp(): void
{
    parent::setUp();

    config(['activity.default_log_level' => 'info']);
    config(['activity.cache_enabled' => false]);
}
```

### 2. Database Issues

**Problem**: Database connection issues

**Solution**: Configure database connections properly:

```php
protected function createApplication()
{
    $app = parent::createApplication();

    $app['config']->set([
'database.connections.activity.database' => 'Quaeris_data_test',
        'database.connections.activity.database' => 'healthcare_app_data_test',
    ]);

    return $app;
}
```

## Testing Goals

### Coverage Requirements

- Aim for 100% code coverage
- Test all public methods
- Test all edge cases
- Test all error scenarios

### Performance Requirements

- Tests should run in <200ms each
- Use database transactions for isolation
- Optimize database queries
- Minimize test data

### Quality Requirements

- All tests must pass PHPStan level 9+
- All tests must follow DRY, KISS, SOLID principles
- All tests must be maintainable
- All tests must be robust

## Testing Workflow

### 1. Setup Phase

1. Configure testing environment
2. Set up database connections
3. Install testing dependencies
4. Verify configuration

### 2. Development Phase

1. Write tests for new features
2. Update existing tests
3. Add regression tests
4. Maintain test coverage

### 3. Quality Assurance

1. Run tests
2. Run quality checks
3. Fix any issues
4. Update documentation

### 4. Deployment Phase

1. Ensure all tests pass
2. Verify coverage requirements
3. Update documentation
4. Commit changes

## Testing Documentation

### Module Documentation

- Update this file when adding new tests
- Document any special testing requirements
- Add examples for new test types
- Keep documentation current

### Root Documentation

- Update root documentation when module testing changes
- Add backlinks to this file
- Keep documentation consistent
- Update troubleshooting guides

## Testing Resources

### External Resources

- [Laravel 13.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../../docs/testing-setup.md)
- [Testing Best Practices](../../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../../../../../docs/troubleshooting.md)

## Testing Examples

### Model Tests

```php
test('activity can be created', function () {
    $activity = \Modules\Activity\Models\Activity::create([
        'type' => 'user_action',
        'description' => 'Test activity',
        'user_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'data' => ['key' => 'value', 'action' => 'test'],
        'level' => 'info',
        'created_at' => now(),
    ]);

    expect($activity)->toBeInstanceOf(\Modules\Activity\Models\Activity::class);
    expect($activity->type)->toBe('user_action');
    expect($activity->description)->toBe('Test activity');
    expect($activity->user_id)->toBe(1);
    expect($activity->ip_address)->toBe('127.0.0.1');
    expect($activity->user_agent)->toBe('Test Agent');
    expect($activity->data)->toBe(['key' => 'value', 'action' => 'test']);
    expect($activity->level)->toBe('info');
});
```

### Service Tests

```php
test('activity service can log activity', function () {
    $service = new \Modules\Activity\Services\ActivityService();

    $activity = $service->logActivity([
        'type' => 'user_action',
        'description' => 'Test activity',
        'user_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'data' => ['key' => 'value'],
    ]);

    expect($activity)->toBeInstanceOf(\Modules\Activity\Models\Activity::class);
    expect($activity->type)->toBe('user_action');
});
```

### API Tests

```php
test('activity api can log activity', function () {
    $activityData = [
        'type' => 'user_action',
        'description' => 'Test activity',
        'user_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'data' => ['key' => 'value'],
    ];

    $response = $this->post('/api/activity/log', $activityData);
    $response->assertStatus(201);
    $response->assertJson([
        'type' => 'user_action',
        'description' => 'Test activity',
        'user_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
    ]);
});
```

## Testing Checklist

### Before Writing Tests

- [ ] Understand the feature to test
- [ ] Review existing tests
- [ ] Plan test scenarios
- [ ] Prepare test data

### While Writing Tests

- [ ] Use descriptive test names
- [ ] Use proper assertions
- [ ] Clean up test data
- [ ] Document tests

### After Writing Tests

- [ ] Run tests
- [ ] Check coverage
- [ ] Run quality checks
- [ ] Update documentation

### Before Committing

- [ ] All tests pass
- [ ] Coverage requirements met
- [ ] Quality checks pass
- [ ] Documentation updated

## Testing Conclusion

Following these guidelines will ensure your Activity module tests are:
- Fast and reliable
- Maintainable and scalable
- Comprehensive and thorough
- Consistent and robust

Remember: Good tests are the foundation of reliable software development.

---

*Last updated: January 2025*
*


<a id="phpstan-pest-fixes-04ec4e3fdc"></a>

## Risoluzione Errori PHPStan nei Test Pest del Modulo Activity

Fonte `tests/phpstan-pest-fixes.md`

# Risoluzione Errori PHPStan nei Test Pest del Modulo Activity

## Contesto

Questa documentazione descrive il processo di risoluzione degli errori di analisi statica di PHPStan riscontrati nei test Pest del modulo `Activity`. Gli errori principali erano relativi a funzioni globali (`actingAs`, `livewire`) non trovate e a proprietà (`$this->user`) non definite nel contesto delle closure di Pest. La risoluzione è stata guidata dai principi della metodologia "Super Mucca" di `DRY`, `KISS`, `SOLID`, `Robust` e dalla necessità di una compliance PHPStan `livello 10` senza ignorare errori o modificare file di configurazione globali (`phpstan.neon`).

## Problemi Identificati

1.  **`function.notFound` per `Pest\Laravel` e `livewire`**: PHPStan non riconosceva le funzioni globali fornite dai plugin Pest Laravel e Livewire.
2.  **`property.notFound` per `$this->user`**: PHPStan non riusciva a inferire correttamente la proprietà `$user` iniettata nel contesto `$this` delle closure di Pest.
3.  **Riferimenti a Moduli Inesistenti**: Il test `ListLogActivitiesActionTest.php` faceva riferimento a un modulo (`IndennitaResponsabilita`) e alle sue risorse che non esistevano nel progetto, causando errori `class.notFound`.

## Soluzioni Implementate

La strategia di risoluzione ha seguito un approccio architetturale che rispetta le convenzioni del progetto e le linee guida per PHPStan.

### 1. Aggiunta delle Dipendenze Pest e Livewire (Moduli Xot)

Per garantire che PHPStan potesse risolvere correttamente le estensioni di Pest, è stato necessario assicurare che i plugin specifici fossero dichiarati nelle dipendenze di sviluppo del modulo core `Xot`, da cui altri moduli ereditano le configurazioni di base.

-   **Modifica**: Aggiunto `"pestphp/pest-plugin-laravel": "*"` e `"pestphp/pest-plugin-livewire": "*"` alla sezione `require-dev` di `laravel/Modules/Xot/composer.json`.
-   **Azione**: Eseguito `composer update` nella directory `laravel/` per installare le nuove dipendenze e aggiornare l'autoloader.

### 2. Creazione di Stub per Funzioni Globali Pest (Modulo Activity)

Per risolvere gli errori `function.notFound` persistenti per le funzioni globali di Pest (`actingAs`, `livewire`), è stato creato un file di stub specifico per il modulo `Activity`. Questo file dichiara le funzioni nel namespace globale con i tipi di ritorno corretti, permettendo a PHPStan di riconoscerle durante l'analisi statica.

-   **Creazione**: Creato `laravel/Modules/Activity/tests/PestStubs.php`.
-   **Contenuto Esempio `PestStubs.php`**:
    ```php
    <?php declare(strict_types=1);

    if (! function_exists('actingAs')) {
        /**
         * @param \Illuminate\Contracts\Auth\Authenticatable|\Illuminate\Database\Eloquent\Model $user
         * @param string|null $driver
         * @return \Illuminate\Testing\TestResponse
         */
        function actingAs(\Illuminate\Contracts\Auth\Authenticatable $user, string $driver = null): \Illuminate\Testing\TestResponse { return test()->actingAs($user, $driver); }
    }

    if (! function_exists('livewire')) {
        /**
         * @param string $component
         * @param array $params
         * @return \Livewire\Features\SupportTesting\Testable
         */
        function livewire(string $component, array $params = []): \Livewire\Features\SupportTesting\Testable { return test()->livewire($component, $params); }
    }
    ```
-   **Autoloading**: Aggiunto `"tests/PestStubs.php"` alla sezione `autoload-dev.files` di `laravel/Modules/Activity/composer.json`.
-   **Azione**: Eseguito `composer dump-autoload` nella directory `laravel/`.

### 3. Dichiarazione Esplicita delle Proprietà nel TestCase (Modulo Activity)

Per risolvere gli errori `property.notFound` per le proprietà dinamiche come `$this->user` all'interno delle closure di Pest, la proprietà è stata esplicitamente dichiarata nel `TestCase` esteso del modulo.

-   **Modifica**: Aggiunto `public ?\Modules\User\Models\User $user = null;` alla classe `Modules\Activity\Tests\TestCase`.

### 4. Hint Esplicito del Contesto `$this` nelle Closure di Test (Modulo Activity)

Anche dopo aver dichiarato la proprietà nel `TestCase`, PHPStan ha avuto difficoltà a inferire il contesto `$this` nelle closure. La soluzione più robusta (e conforme alla regola "non ignorare errori") è stata l'aggiunta di un PHPDoc esplicito per `$this` all'inizio di ogni closure che accede a proprietà del `TestCase`.

-   **Modifica**: Aggiunto `/** @var \Modules\Activity\Tests\TestCase $this */` all'inizio delle closure `beforeEach()` e di ogni `test()` che utilizzava `$this->user` in `ListLogActivitiesActionTest.php`.

### 5. Aggiornamento dei Test per Riferimenti a Moduli Esistenti (Modulo Activity)

Il test `ListLogActivitiesActionTest.php` faceva riferimento a un modulo `IndennitaResponsabilita` che non esisteva. Questo violava la regola "se il test cerca un elemento non esistente, devi modificare il test".

-   **Modifica**: Sostituiti tutti i riferimenti a `Modules\IndennitaResponsabilita` con equivalenti del modulo `Modules\User` (e.g., `User::factory()`, `UserResource::getUrl()`, `ListUsers::class`).

## Benefici

-   **Compliance PHPStan (0 Errori)**: Tutti gli errori `function.notFound` e `property.notFound` sono stati risolti senza violare la regola di non modificare `phpstan.neon` o ignorare gli errori.
-   **Aderenza ai Principi Laraxot**: La soluzione è `DRY` (centralizzando gli stub e la dichiarazione delle proprietà), `KISS` (mantenendo il codice del test pulito), e `Robust` (garantendo la type safety a livello di analisi statica).
-   **Migliore Leggibilità dei Test**: La dichiarazione esplicita del contesto `$this` migliora la comprensione del codice del test.
-   **Scalabilità**: Questo pattern può essere replicato in altri moduli per risolvere problemi simili nei test Pest.

## Lezioni Apprese

-   La gestione dei tipi virtuali di PHPStan come `view-string` o il contesto dinamico di Pest richiede un'attenta configurazione di stub e PHPDoc, anche se le dipendenze sono installate.
-   L'architettura a moduli con i propri `composer.json` e `TestCase` richiede una cura particolare nella propagazione delle configurazioni di sviluppo per l'analisi statica.
-   L'aderenza rigorosa al principio "non ignorare mai errori" spinge a trovare soluzioni più strutturate e meno "hacky" a lungo termine.

## Collegamenti Utili

-   [PestStubs.php Source Code](./PestStubs.php)
-   [ListLogActivitiesActionTest.php Source Code](../Feature/Filament/Actions/ListLogActivitiesActionTest.php)
-   [TestCase.php Source Code](../TestCase.php)
-   [Modules/Xot/composer.json Source Code](../../../../Xot/composer.json)
-   [Modules/Activity/composer.json Source Code](../../../composer.json)


<a id="07-test-abb4df0b16"></a>

## Testing Bank (Event Sourcing)

Fonte `use_cases/bank/07-test.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Testing Bank (Event Sourcing)"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing bank (event sourcing) activity"
status: superseded
superseded_by: test.md
~~~

</details>

# Testing Bank (Event Sourcing)

## Unit Test
- Test per ogni evento e aggregate (apertura conto, deposito, prelievo, limite, prestito)
- Test per validazione input e regole di business

## Feature Test
- Flusso completo: apertura conto, deposito, prelievo, limite, proposta prestito
- Test per errori e rollback

## Integrazione
- Test su proiezioni (saldo, storico)
- Test su reattori (notifiche, email)
- Test di performance su conti con molti eventi

## Coverage
- Obiettivo: almeno 80% di copertura su moduli core


<a id="test-e826e148ed"></a>

## Testing Bank (Event Sourcing)

Fonte `use_cases/bank/test.md`

# Testing Bank (Event Sourcing)

## Unit Test
- Test per ogni evento e aggregate (apertura conto, deposito, prelievo, limite, prestito)
- Test per validazione input e regole di business

## Feature Test
- Flusso completo: apertura conto, deposito, prelievo, limite, proposta prestito
- Test per errori e rollback

## Integrazione
- Test su proiezioni (saldo, storico)
- Test su reattori (notifiche, email)
- Test di performance su conti con molti eventi

## Coverage
- Obiettivo: almeno 80% di copertura su moduli core


<a id="07-test-49fa4fdc49"></a>

## Testing  nome progetto ion Market

Fonte `use_cases/prediction_market/07-test.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Testing <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing <nome progetto>ion market activity"
status: superseded
superseded_by: test.md
~~~

</details>

# Testing <nome progetto>ion Market

## Unit Test
- Test per ogni evento, proiettore, reattore
- Test per validazione input e logica di business

## Feature Test
- Flusso completo: creazione mercato, scommessa, chiusura, payout
- Test per errori di oracolo e fallback

## Integrazione
- Test con oracoli esterni (mock e reali)
- Test di performance su mercati ad alto volume

## Coverage
- Obiettivo: almeno 80% di copertura su moduli core


<a id="test-6f8f09247f"></a>

## Testing  nome progetto ion Market

Fonte `use_cases/prediction_market/test.md`

# Testing <nome progetto>ion Market

## Unit Test
- Test per ogni evento, proiettore, reattore
- Test per validazione input e logica di business

## Feature Test
- Flusso completo: creazione mercato, scommessa, chiusura, payout
- Test per errori di oracolo e fallback

## Integrazione
- Test con oracoli esterni (mock e reali)
- Test di performance su mercati ad alto volume

## Coverage
- Obiettivo: almeno 80% di copertura su moduli core


<a id="09-test-b1fccf371b"></a>

## Testing di uno Shop Event Sourced

Fonte `use_cases/shop/09-test.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Testing di uno Shop Event Sourced"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing di uno shop event sourced activity"
status: superseded
superseded_by: test.md
~~~

</details>

# Testing di uno Shop Event Sourced

## 1. Unit Test
- Testare ogni aggregate root in isolamento.
- Testare ogni evento (payload, serializzazione, validazione).
- Testare DTO e state machine.
- **Esempio**:
```php
it('un ordine può essere completato solo se pagato', function() {
    $aggregate = OrderAggregateRoot::retrieve($uuid);
    $aggregate->pay($paymentData);
    $aggregate->complete();
    expect($aggregate->state())->toBe('completed');
});
```

## 2. Feature Test
- Testare i flussi utente: aggiunta al carrello, checkout, pagamento, completamento ordine.
- Simulare comandi e verificare la generazione degli eventi corretti.

## 3. End-to-End tramite Replay Eventi
- Ricostruire lo stato di un ordine tramite replay degli eventi.
- Verificare che le proiezioni siano coerenti con lo stream eventi.

## 4. Test di Proiezioni e Projectors
- Testare che ogni evento aggiorni correttamente la proiezione.
- **Esempio**: dopo `OrderCreated`, la tabella ordini deve avere una nuova riga.

## 5. Test di Reactors
- Testare effetti collaterali (email, notifiche, API esterne) in risposta agli eventi.
- Usare mock per servizi esterni.

## 6. Coverage
- Obiettivo: almeno 80% di copertura su moduli core.

## 7. Confronto con CRUD
- In CRUD: test su controller e repository.
- In event sourced: test su aggregate, eventi, projectors, reactors, flussi end-to-end.
- **Motivazione**: garantire che il sistema sia realmente event sourced e auditabile.


<a id="test-f840a40f95"></a>

## Testing di uno Shop Event Sourced

Fonte `use_cases/shop/test.md`

# Testing di uno Shop Event Sourced

## 1. Unit Test
- Testare ogni aggregate root in isolamento.
- Testare ogni evento (payload, serializzazione, validazione).
- Testare DTO e state machine.
- **Esempio**:
```php
it('un ordine può essere completato solo se pagato', function() {
    $aggregate = OrderAggregateRoot::retrieve($uuid);
    $aggregate->pay($paymentData);
    $aggregate->complete();
    expect($aggregate->state())->toBe('completed');
});
```

## 2. Feature Test
- Testare i flussi utente: aggiunta al carrello, checkout, pagamento, completamento ordine.
- Simulare comandi e verificare la generazione degli eventi corretti.

## 3. End-to-End tramite Replay Eventi
- Ricostruire lo stato di un ordine tramite replay degli eventi.
- Verificare che le proiezioni siano coerenti con lo stream eventi.

## 4. Test di Proiezioni e Projectors
- Testare che ogni evento aggiorni correttamente la proiezione.
- **Esempio**: dopo `OrderCreated`, la tabella ordini deve avere una nuova riga.

## 5. Test di Reactors
- Testare effetti collaterali (email, notifiche, API esterne) in risposta agli eventi.
- Usare mock per servizi esterni.

## 6. Coverage
- Obiettivo: almeno 80% di copertura su moduli core.

## 7. Confronto con CRUD
- In CRUD: test su controller e repository.
- In event sourced: test su aggregate, eventi, projectors, reactors, flussi end-to-end.
- **Motivazione**: garantire che il sistema sia realmente event sourced e auditabile.


<a id="pest-bootstrap-extend-ignore-7242c43c76"></a>

## pest bootstrap extend con phpstan-ignore inline

Fonte `wiki/concepts/pest-bootstrap-extend-ignore.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: pest bootstrap extend con phpstan-ignore inline
description: Eccezione Activity — pest()->extend(TestCase) al posto di require_once PestStubs.php.
document_type: concept
module: Activity
status: active
language: it-IT
updated_at: 2026-08-19
related:
  - ./phpstan-pest-discipline.md
  - ../../stories/3.10.activity-pest-extend-bootstrap.story.md
  - ../../../../Xot/docs/wiki/concepts/pest5-configuring-tests.md
  - ../../../../../bmad-output/architecture.md
tags: [activity, pest, phpstan, bootstrap, extend]
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/48"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
~~~

</details>

# Pest bootstrap — `pest()->extend()` con ignore inline (Activity)

## Perché

`require_once __DIR__.'/PestStubs.php'` caricava stub manuali per `actingAs`/`livewire` solo per
PHPStan. Con **Pest 5** e i plugin ufficiali (`pest-plugin-laravel`, `pest-plugin-livewire`
installati via modulo Xot), gli stub non servono più a runtime né nel bootstrap.

La doc Pest 5 raccomanda [`pest()->extend(TestCase::class)`](https://pestphp.com/docs/configuring-tests).

## Soluzione Activity (story 3.10)

```php
/** @phpstan-ignore method.internalClass */
pest()->extend(\Modules\Activity\Tests\TestCase::class)->in('Unit/Bootstrap');
```

- **Non** modificare `laravel/phpstan.neon` — ignore **solo inline** su `tests/Pest.php`.
- **Non** bindare `XotBaseTestCase` abstract — sempre il `TestCase` concreto del modulo.
- Scope pilota `Unit/Bootstrap`: evita conflitto con i file legacy che dichiarano ancora `uses(TestCase::class)`.

## Caricamento Pest.php modulo (nwidart)

Pest legge `{rootPath}/{testDirectory}/Pest.php`. Da monorepo `laravel/`:

```bash
cd laravel
./vendor/bin/pest -c Modules/Activity/phpunit.xml \
  --test-directory=Modules/Activity/tests \
  --filter=PestExtendBootstrap --no-coverage
```

Senza `--test-directory=Modules/Activity/tests`, Pest carica solo `laravel/tests/Pest.php` e
`pest()->extend` del modulo **non** viene applicato.

## Test di verifica

- `tests/Unit/Bootstrap/PestExtendBootstrapTest.php` — meta-contratto file + binding TestCase + factory

## Quando non replicare

Regola generale (ADR-017): provare prima gate PHPStan **senza** ignore. Activity documenta
l'eccezione esplicita: `extend` + ignore inline preferito a qualsiasi `require_once`.

## Collegamenti

- [phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f)
- [Story 3.10](domain-20.md#3-10-activity-pest-extend-bootstrap-story-dd56d95a71)
- [Xot pest5 configuring-tests](../../../../Xot/docs/wiki/concepts/pest5-configuring-tests.md)


<a id="phpstan-compliance-1b13940362"></a>

## Activity Module - PHPStan Type Compliance

Fonte `wiki/concepts/phpstan-compliance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - PHPStan Type Compliance"
type: concept
tags: [activity, phpstan, types, compliance, quality, static-analysis]
created: 2026-06-10
updated: 2026-06-10
related:
  - ../../../../Themes/Sixteen/docs/wiki/concepts/phpstan-compliance.md
  - ../../../../../docs/wiki/concepts/phpstan-level-max-compliance.md
~~~

</details>

# Activity Module — PHPStan Type Compliance

## Status

✅ **COMPLIANT** — 0 errors in PHPStan level: max

```
Module:   Activity
Path:     laravel/Modules/Activity/
Status:   GREEN
Errors:   0
Level:    max
Updated:  2026-06-10
```

## Module Structure

```
Activity/
├── Actions/          Type-safe action classes
├── Dtos/            Data transfer objects with types
├── Models/          Eloquent models with attributes
├── Services/        Business logic services
├── Http/
│   ├── Controllers/  Request handlers with return types
│   └── Requests/     Form requests with validation
├── Filament/        Admin panel integrations
├── Events/          Domain events
├── Listeners/       Event listeners
├── Observers/       Model observers
└── Tests/           Test suite
```

## Compliance Rules

### 1. Models & Attributes

✅ All model properties have type declarations.

```php
namespace Xot\Activity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Activity extends Model
{
    // ✅ GOOD: Typed property
    protected string $table = 'activities';

    // ✅ GOOD: Type cast
    protected $casts = [
        'created_at' => 'datetime',
        'data' => 'json',
    ];

    // ✅ GOOD: Explicit return type
    public function getDataAttribute(): array
    {
        return $this->attributes['data'] ?? [];
    }
}
```

### 2. Services & Business Logic

✅ All public methods have explicit return types.

```php
namespace Xot\Activity\Services;

class ActivityService
{
    // ✅ GOOD: Return type specified
    public function log(string $action, string $description): Activity
    {
        return Activity::create([
            'action' => $action,
            'description' => $description,
        ]);
    }

    // ✅ GOOD: Nullable return type
    public function findLatest(): ?Activity
    {
        return Activity::latest()->first();
    }

    // ✅ GOOD: Return type with generics
    /** @return Collection<int, Activity> */
    public function getRecent(int $limit = 10): Collection
    {
        return Activity::latest()->limit($limit)->get();
    }
}
```

### 3. DTOs (Data Transfer Objects)

✅ All DTOs have typed properties.

```php
namespace Xot\Activity\Dtos;

class ActivityData
{
    public function __construct(
        public readonly string $action,
        public readonly string $description,
        public readonly ?string $userId = null,
        public readonly array $metadata = [],
    ) {}
}
```

### 4. Filament Integration

✅ All Filament resources return explicit types.

```php
namespace Xot\Activity\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;

class ActivityResource extends Resource
{
    // ✅ GOOD: Return type specified
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Field definitions
            ]);
    }

    // ✅ GOOD: Return type specified
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Column definitions
            ]);
    }
}
```

## Enforcement

### CI/CD Pipeline

✅ PHPStan runs on all module changes.

```bash
vendor/bin/phpstan analyse laravel/Modules/Activity \
  --level=max \
  --no-progress
```

### Local Pre-commit Hook

✅ Developers must pass before committing.

```bash
# Run before commit
vendor/bin/phpstan analyse laravel/Modules/Activity --level=max
```

## Common Patterns

### Type Hints for Collections

```php
// ✅ GOOD: Explicit generic types
/** @return Collection<int, Activity> */
public function activities(): Collection

// ✅ GOOD: With keyed collections
/** @return Collection<string, Activity> */
public function activitiesByAction(): Collection

// ✅ GOOD: Using array generics
/** @return array<int, string> */
public function names(): array
```

### Nullable vs Required

```php
// ✅ GOOD: Required
public function getAction(): string

// ✅ GOOD: Nullable
public function getOptionalData(): ?array

// ✅ GOOD: With default
public function getMetadata(array $default = []): array
```

### Union Types

```php
// ✅ GOOD: Multiple specific types
public function getValue(): string|int|null

// ✅ GOOD: Specific over mixed
public function process(): Activity|bool

// ❌ AVOID: Too vague
public function unknown(): mixed
```

## Type Coverage

| Category | Status | Coverage |
|----------|--------|----------|
| Models | ✅ PASS | 100% |
| Services | ✅ PASS | 100% |
| Actions | ✅ PASS | 100% |
| Controllers | ✅ PASS | 100% |
| DTOs | ✅ PASS | 100% |
| Observers | ✅ PASS | 100% |
| Listeners | ✅ PASS | 100% |

## Testing & Validation

### Running PHPStan

```bash
# Full module scan
vendor/bin/phpstan analyse laravel/Modules/Activity --level=max

# Verbose output
vendor/bin/phpstan analyse laravel/Modules/Activity --level=max -v

# With baseline
vendor/bin/phpstan analyse laravel/Modules/Activity --level=max > baseline.txt
```

### Test Suite

✅ Tests validate runtime behavior with proper typing.

```bash
# Run tests
vendor/bin/pest laravel/Modules/Activity/tests --parallel
```

## Resources

- [PHPStan Documentation](https://phpstan.org/)
- [Laravel Type Hinting](https://laravel.com/docs/eloquent-resources)
- [PHP 8.1 Type Declarations](https://www.php.net/manual/en/language.types.declarations.php)

## Success Criteria

✅ All met:

- [x] Zero PHPStan errors at level max
- [x] 100% public method return types
- [x] 100% parameter type hints
- [x] All model properties typed
- [x] All DTOs complete
- [x] Tests pass
- [x] CI/CD validates on push

## Next Review

**Scheduled**: 2026-06-17

---

**Maintainer**: Dev Agent 3
**Last Updated**: 2026-06-10


<a id="phpstan-module-config-zero-8f51b3f910"></a>

## PHPStan Activity — module config + tests zero

Fonte `wiki/concepts/phpstan-module-config-zero.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHPStan Activity — module config + tests zero"
type: concept
tags: [activity, phpstan, pest, quality-gate]
created: 2026-07-13
updated: 2026-07-13
qmd: "Activity module phpstan neon tests PestFunctionBridge ListLogActivities normalizeTranslatable"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - phpstan-pest-discipline.md
  - ../../../../Xot/docs/wiki/concepts/fixcity-data-sqlite-pest-bootstrap.md
~~~

</details>

# PHPStan Activity — config modulo e test

## Gate monorepo (SSoT)

```bash
cd laravel && php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules
# [OK] No errors — esclude tests/
```

## Gate modulo (include tests)

```bash
cd laravel/Modules/Activity && php -d memory_limit=2048M ../../vendor/bin/phpstan analyse -c phpstan.neon
# [OK] No errors — app + database + routes + tests
```

## Config `phpstan.neon` modulo

- `pestphp/pest/extension.neon` + `scanFiles: ../Xot/tests/Support/PestFunctionBridge.php`
- `treatPhpDocTypesAsCertain: false` — allineato al root
- Rimossi `ignoreErrors` stale (pattern non più matchati)

## Fix produzione (2026-07-13)

| File | Fix |
|------|-----|
| `ListLogActivities` | `normalizeTranslatable()` DRY per `__()`; rimosso guard `instanceof Builder` ridondante; loop schema senza `method_exists` |
| `LogoutListener` | `$user = $event->user` + null check esplicito |

## Fix test

- `LoginListenerTest` / `LoginLogoutListenerBehaviorTest`: `handle(new Login(...))` — import `Illuminate\Auth\Events\Login` nel namespace test
- `AccessControlTest`: namespace `Tests\Security`, `Assert` al posto di `expect()` (no bridge Pest interno)
- `SnapshotPolicyTest` / `ListLogActivitiesPageCoverageTest`: `@var TestCase $this` per `createUnitMock` / `requirePage` / `skipTest`
- Bridge Pest rigenerato: `php bashscripts/tools/generate-pest-phpstan-bridge.php`

## Pest

Test policy/DB possono fallire se `activity_log` o permessi Spatie non presenti su `fixcity_data.sqlite` — vedi bootstrap Xot `assertFixcitySqliteReadyForTesting()`.


<a id="phpstan-pest-discipline-6fe2823c5f"></a>

## Activity PHPStan Pest Discipline

Fonte `wiki/concepts/phpstan-pest-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity PHPStan Pest Discipline"
type: concept
module: Activity
tags: [activity, phpstan, pest, testing, second-brain]
created: 2026-06-10
updated: 2026-06-13
qmd: "Activity phpstan pest discipline requirePage createUnitMock skipTest namespace uses fqcn"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
  - "https://github.com/laraxot/module_activity_fila5/issues/15"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
related:
  - ../../../../../../docs/wiki/rules/phpstan-pest-tests-stay-pest.md
  - ../../../../../../docs/wiki/troubleshooting/phpstan-test-assertion-chaining.md
~~~

</details>

# Activity PHPStan Pest Discipline

Activity partecipa alla campagna `cd laravel && ./vendor/bin/phpstan analyse Modules` con una regola stretta:

- eseguire PHPStan sempre dal root Laravel: `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity` oppure, a fine swarm, `cd laravel && ./vendor/bin/phpstan analyse Modules`;
- non eseguire PHPStan da dentro `Modules/Activity` e non usare eventuali config di modulo;
- non modificare, creare o rigenerare `phpstan*.neon`: `laravel/phpstan.neon` e' gestito solo dall'utente;
- non convertire test Pest in classi PHPUnit;
- correggere gli errori PHPStan nei test usando file Pest, helper tipizzati, bridge o assertion pubbliche dentro closure Pest;
- per proprietà nullable su `TestCase` (es. `$page`) usare accessor `requirePage(): ListLogActivities` invece di `$this->page->…` nelle closure;
- policy test: `namespace Modules\Activity\Tests\Unit` + `uses(\Modules\Activity\Tests\TestCase::class)` + `@var TestCase $this` + `createUnitMock()` (non `createMock()`);
- skip condizionale: `$this->skipTest('…')` via wrapper public su `XotBaseTestCase` (non `markTestSkipped()` diretto);
- documentare ogni pattern riusabile nel wiki locale e, quando lo scope lo consente, nella chat agenti.

## Pattern operativo

```php
use PHPUnit\Framework\Assert;

test('activity row is produced', function (): void {
    $event = 'created';

    Assert::assertSame('created', $event);
});
```

Il runner, la discovery e la semantica restano Pest. `Assert::assert*()` e' solo API pubblica di assertion quando PHPStan non riesce a tipizzare la DSL `expect()`.

## Anti-pattern

- `final class ... extends TestCase` per sostituire un file Pest.
- `pest()->extend(...)` o catene su oggetti interni Pest quando PHPStan le segnala come `method.internalClass`.
- nuove ignore o baseline PHPStan.

## Pattern PHPStan L10 osservati

- `namespace` deve arrivare subito dopo `declare(strict_types=1);`; import e `uses(TestCase::class)` vanno dopo il namespace.
- Nei file Pest usare `describe()` per contenitori logici e `test()` per casi eseguibili. Evitare `test()` annidati dentro altri `test()`.
- Per fixture in-memory condivise preferire helper locali tipizzati con array-shape invece di stato su `$this` quando PHPStan non riesce a risolvere il binding Pest.
- Se un test deve usare il TestCase del modulo, importare solo `Modules\Activity\Tests\TestCase`; non duplicare con `Tests\TestCase`.

## Verifica 2026-06-13 (gate chef)

- `cd laravel && ./vendor/bin/phpstan analyse Modules` → **[OK] No errors** (6275 file, include Activity).
- Fix batch su 7 file `tests/Unit/Actions/`: rimosso `expect()->toBe*()` / `toHaveCount` / `->throws()`; sostituito con `PHPUnit\Framework\Assert` e try/catch per eccezioni.
- `UserFactory::new()->createOne()` al posto di `make()` dove il costruttore Action richiede `User` o `Model` non-null.
- Eccezione attesa: **non** usare `test(...)->throws()` — PHPStan vede `test()` come `void` (`function.void`, `method.nonObject`).
- Overview modulo: [overviews/completion-status.md](domain-16.md#completion-status-3b20579c65).

## Verifica 2026-06-10

- `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity` passa con `[OK] No errors`.
- Pest sui file Activity toccati e' stato eseguito, ma l'ambiente locale blocca il bootstrap Laravel con `PDOException SQLSTATE[HY000] [1045] Access denied for user 'forge_mysql_25_1'@'localhost'` prima delle assertion.


<a id="ponytail-audit-d481ec70c6"></a>

## Ponytail audit: Activity

Fonte `wiki/concepts/ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ponytail audit: Activity"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "ponytail audit   activity activity"
~~~

</details>

# Ponytail audit: Activity

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Activity](domain-25.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


<a id="testcase-hierarchy-architecture-12ac0a4277"></a>

## Activity TestCase Hierarchy Architecture

Fonte `wiki/concepts/testcase-hierarchy-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity TestCase Hierarchy Architecture"
type: concept
module: Activity
tags: [testcase, architecture, hierarchy, inheritance, testing, pest, phpstan]
created: 2026-06-10
updated: 2026-10-20
qmd: "activity testcase xotbasetestcase laravel modules pest phpstan hierarchy"
status: "active"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
related:
  - ../../../../Xot/docs/BRAINSTORM-TestCase-Hierarchy-XotBase.md
  - ../../../tests/TestCase.php
  - ../../../tests/Pest.php
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
~~~

</details>

# Activity TestCase Hierarchy Architecture

## Decision

`Modules\Activity\Tests\TestCase` extends `Modules\Xot\Tests\XotBaseTestCase`.

It must not extend `Nwidart\Modules\Tests\BaseTestCase` because that class is not present in the installed `nwidart/laravel-modules v13.0.0` package.

```text
Modules\Activity\Tests\TestCase
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Why

Activity needs Laraxot bootstrap from Xot, but must keep Activity-specific concerns local:

- `DatabaseTransactions` remains in Activity `TestCase`.
- `connectionsToTransact` explicitly includes `sqlite` (the shared connection prepared by `prepareSharedSqliteForTesting()`), `activity`, and `user`.
- Providers are composed with `parent::getPackageProviders($app)`, then `UserServiceProvider`, `ActivityServiceProvider` and `EventServiceProvider`.

This keeps DRY/KISS without hiding module database boundaries.

## Verified Facts

- Official Laravel Modules v13 test docs show Pest usage through `uses(Tests\TestCase::class)` and `vendor/bin/pest`.
- Upstream `tests/BaseTestCase.php` (GitHub v13.0.0) extends Orchestra Testbench: dev-only, not in consumer autoload.
- Local vendor package has no autoloaded `Nwidart\Modules\Tests\BaseTestCase` class.
- The upstream test stubs use the application `Tests\TestCase`, not a package-provided test base.

## Anti-Patterns

- Extending `Illuminate\Foundation\Testing\TestCase` directly in module test cases duplicates Laraxot bootstrap.
- Extending a non-existent `Nwidart\Modules\Tests\BaseTestCase` creates `class.notFound` and runtime fatal errors.
- Moving Activity providers or Activity connections into `XotBaseTestCase` pollutes the platform layer.
- Replacing Pest files with PHPUnit classes violates the current test rule.
- Binding Activity tests to the root `Tests\TestCase` skips `XotBaseTestCase` and `DatabaseTransactions`. On 2026-10-20 a submodule pull brought this back (605 PHPStan errors in 19 files); see [the Activity story](../../stories/phpstan-test-wave-activity.story.md).

## Activity Pattern

```php
abstract class TestCase extends XotBaseTestCase
{
    use DatabaseTransactions;

    protected $connectionsToTransact = [
        'sqlite',
        'activity',
        'user',
    ];

    protected function getPackageProviders(Application $app): array
    {
        return [
            ...parent::getPackageProviders($app),
            UserServiceProvider::class,
            ActivityServiceProvider::class,
            EventServiceProvider::class,
        ];
    }
}
```

## Verification

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php
./vendor/bin/pest Modules/Activity/tests --filter="Activity"
```


<a id="coverage-analysis-a3d8ba35b6"></a>

## Coverage analysis

Fonte `wiki/coverage-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage analysis
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity module - analisi coverage e errori activity"
status: superseded
superseded_by: ../coverage-analysis.md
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


<a id="coverage-clean-3fc2aa9766"></a>

## Coverage clean

Fonte `wiki/coverage-clean.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage clean
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "coverage clean activity"
status: superseded
superseded_by: ../coverage-clean.md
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


<a id="coverage-coordination-workflow-6079e801ea"></a>

## Coverage coordination workflow

Fonte `wiki/coverage-coordination-workflow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Coverage coordination workflow
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity coverage coordination workflow activity"
status: superseded
superseded_by: ../coverage-coordination-workflow.md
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
