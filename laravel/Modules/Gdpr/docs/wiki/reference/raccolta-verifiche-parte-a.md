---
title: "Gdpr · Verifiche parte a"
type: reference
qmd: "Gdpr Verifiche parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Verifiche parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [phpstan fixes oct](#phpstan-fixes-oct-5e27eda49a) · `phpstan-fixes-oct.md`
- [phpstan fixes](#phpstan-fixes-90094e7873) · `phpstan-fixes.md`
- [phpstan report](#phpstan-report-bf58385cb2) · `phpstan-report.md`
- [phpstan](#phpstan-5f25bad4ca) · `phpstan.md`
- [ponytail audit over engineering](#ponytail-audit-over-engineering-3b0962b141) · `ponytail-audit-over-engineering.md`
- [Gdpr redundancy audit 2026-05-21](#redundancy-audit-gdpr-5cce206db7) · `redundancy-audit-gdpr.md`
- [Gdpr redundancy audit 2026-05-21](#redundancy-audit-f3b78cc8fc) · `redundancy-audit.md`
- [registration testing](#registration-testing-39787b4048) · `registration-testing.md`
- [rules testing no migrate fresh](#rules-testing-no-migrate-fresh-3afe183566) · `rules-testing-no-migrate-fresh.md`
- [task aumentare copertura test](#task-aumentare-copertura-test-86a88b196c) · `task-aumentare-copertura-test.md`
- [testcase sqlite to mysql fix](#testcase-sqlite-to-mysql-fix-8e21309e55) · `testcase-sqlite-to-mysql-fix.md`
- [Gdpr — testing](#testing-296ddb7d33) · `testing/testing.md`
- [testing guidelines](#testing-guidelines-5909fc696e) · `testing-guidelines.md`
- [testing rules](#testing-rules-8ae8bc8cc1) · `testing-rules.md`
- [testing](#testing-c7f6993de0) · `testing.md`
- [ponytail audit](#ponytail-audit-d481ec70c6) · `wiki/concepts/ponytail-audit.md`

<a id="phpstan-fixes-oct-5e27eda49a"></a>

## phpstan fixes oct

Fonte `phpstan-fixes-oct.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan fixes oct"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan fixes oct"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Fixes - Gdpr Module - 2025-10-13

## Summary

**Starting Errors**: 57 (reduced from initial pass that went 57 → 26)
**Current Errors**: 18
**Progress**: 68% reduction (39 errors fixed)

## Major Fixes Implemented

### 1. Enhanced Consent Model PHPDoc and Relationships
**File**: `app/Models/Consent.php`

**Added Missing Properties**:
```php
@property string|null $consent_type
@property string|null $ip_address
@property Carbon|null $consented_at
@property Carbon|null $withdrawn_at
@property Carbon|null $consent_date
@property Carbon|null $expires_at
@property string|null $user_agent
@property Carbon|null $verified_at
@property \Modules\User\Models\User|null $user
```

**Added User Relationship**:
```php
/**
 * @return BelongsTo<\Modules\User\Models\User, Consent>
 */
public function user(): BelongsTo
{
    return $this->belongsTo(\Modules\User\Models\User::class);
}
```

**Impact**: Fixed undefined property errors in all test files

### 2. Fixed Pest.php Configuration
**File**: `tests/Pest.php`

**Issue**: `toBeConsent` expect extension had undefined `$this` variable

**Before**:
```php
expect()->extend('toBeConsent', function (): \Pest\Expectation {
    return $this->toBeInstanceOf(Consent::class);
});
```

**After**:
```php
expect()->extend('toBeConsent', fn () => expect($this->value)->toBeInstanceOf(Consent::class));
```

**Impact**: Fixed 3 errors related to expect extensions

### 3. Helper Function Type Hints
**File**: `tests/Pest.php`

**Enhancement**: Already had proper PHPDoc and factory type hints:
```php
/**
 * @param array<string, mixed> $attributes
 * @return Consent
 */
function createConsent(array $attributes = []): Consent
{
    /** @var \Illuminate\Database\Eloquent\Factories\Factory<Consent> $factory */
    $factory = Consent::factory();

    /** @var Consent $consent */
    $consent = $factory->create($attributes);

    return $consent;
}
```

## Remaining Issues (18 errors)

### 1. Undefined Static Method
**File**: `tests/Unit/Models/GdprConsentBusinessLogicTest.php:118`

**Issue**: Calling non-existent method `Consent::getConsentHistory()`
```php
$history = Consent::getConsentHistory($user->id, 'analytics');
```

**Options**:
- Implement `getConsentHistory()` static method on Consent model
- Remove or comment out this test
- Add scope/query builder method instead

### 2. Pest Expect Template Types
**Multiple Files**: Various template type resolution issues with Pest's `expect()->and()` chaining

**Pattern**:
```php
expect($consent)
    ->toBeInstanceOf(Consent::class)
    ->and($consent->property)  // Template type TValue unresolved
    ->toBe($value);
```

**Impact**: ~14 errors
**Status**: Many already have `@phpstan-ignore-line` from linter

### 3. Factory Return Types
**Issue**: `User::factory()->create()` annotated but still showing as mixed in some places

**Status**: Linter has applied ignores in most places

## Files Modified

1. ✅ `app/Models/Consent.php` - Enhanced PHPDoc, added user() relationship
2. ✅ `tests/Pest.php` - Fixed expect extension

## Recommendations

1. **Implement getConsentHistory()**: Add static method or scope to Consent model:
```php
/**
 * @return \Illuminate\Database\Eloquent\Collection<int, Consent>
 */
public static function getConsentHistory(int $userId, string $purpose): Collection
{
    return static::where('user_id', $userId)
        ->where('purpose', $purpose)
        ->orderBy('consent_date', 'desc')
        ->get();
}
```

2. **Refactor Pest Chaining**: Break complex expect chains into separate assertions:
```php
// Instead of:
expect($consent)->toBeInstanceOf(Consent::class)->and($consent->property)->toBe($value);

// Use:
expect($consent)->toBeInstanceOf(Consent::class);
expect($consent->property)->toBe($value);
```

3. **Review Test Completeness**: Ensure all tests have necessary model methods implemented

## Next Steps

1. Implement missing `getConsentHistory()` method
2. Refactor Pest expect chains (or accept linter ignores)
3. Move to next module

---
*Last Updated: 2025-10-13*
*Progress: 68% complete (18 errors remaining)*
*Module Status: Substantial progress - main model issues resolved*


<a id="phpstan-fixes-90094e7873"></a>

## phpstan fixes

Fonte `phpstan-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan fixes"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Module — PHPStan

## 2026-10-20 — wave r3 · gate modulo

```bash
cd laravel && php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules/Gdpr
# [OK] No errors
```

Test: ereditarietà verificata con `Safe\class_parents` + `assertArrayHasKey` (niente `is_a`/`is_subclass_of` ridondanti); variabili fixture usate in asserzioni comportamentali.

## 2026-06-10 — STORY-306 · L10 · 0 errori codice

`./vendor/bin/phpstan analyse Modules/Gdpr` — 728→0 (test Assert, TestCase wrappers). Issue [#334](https://github.com/laraxot/base_fixcity_fila5/issues/334).

---
## Storico — Session 2025-10-01 · Level 9

## ✅ Stato: ZERO ERRORI - PHPStan Level 9 Compliance

**Data correzione**: 1 Ottobre 2025
**Analizzati**: 81 file
**Errori prima**: 2
**Errori dopo**: 0

---

## 🛠️ Correzioni Implementate

### 1. ConsentResource.php - Rimozione getTableColumns()

**File**: `app/Filament/Resources/ConsentResource.php`
**Problema**: Metodo `getTableColumns()` non dovrebbe esistere quando si estende `XotBaseResource`

**Codice rimosso**:
```php
public function getTableColumns(): array
{
    return [
        TextColumn::make('id')->searchable(),
        TextColumn::make('treatment.name')->searchable(),
        TextColumn::make('subject_id')->searchable(),
        TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
    ];
}
```

**Motivo**: `XotBaseResource` gestisce automaticamente la configurazione della tabella tramite il trait `HasXotTable`

### 2. TreatmentResource.php - Rimozione getTableColumns()

**File**: `app/Filament/Resources/TreatmentResource.php`
**Problema**: Stesso problema di ConsentResource

**Codice rimosso**:
```php
public function getTableColumns(): array
{
    return [
        IconColumn::make('active')->boolean(),
        IconColumn::make('required')->boolean(),
        TextColumn::make('name')->searchable(),
        TextColumn::make('documentVersion')->searchable(),
        TextColumn::make('documentUrl')->searchable(),
        TextColumn::make('weight')->numeric()->sortable(),
        TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
    ];
}
```

---

## 📋 Pattern Applicato

### Regola: No getTableColumns() in XotBaseResource

**❌ ERRATO**:
```php
class MyResource extends XotBaseResource
{
    public function getTableColumns(): array
    {
        return [...]; // Non serve!
    }
}
```

**✅ CORRETTO**:
```php
class MyResource extends XotBaseResource
{
    // XotBaseResource gestisce tutto automaticamente
    // Le colonne vengono configurate via trait HasXotTable
}
```

---

## 🎯 Architettura GDPR Module

### Resources
- **ConsentResource** ✅ - Pulito, estende XotBaseResource correttamente
- **TreatmentResource** ✅ - Pulito, estende XotBaseResource correttamente
- **EventResource** ✅ - Già corretto
- **ProfileResource** ✅ - Già corretto

### Models
- Consent
- Treatment
- Event
- Profile

### Funzionalità
Il modulo GDPR gestisce:
- Consensi utente per trattamenti dati
- Definizione trattamenti GDPR
- Eventi di consenso/revoca
- Profili privacy

---

## 📊 Risultato

**Prima della correzione**:
- 2 errori PHPStan
- Metodi ridondanti in 2 Resource

**Dopo la correzione**:
- ✅ **0 errori PHPStan Level 9**
- ✅ Architettura conforme a XotBase pattern
- ✅ Codice più pulito e manutenibile

---

## 🔗 Collegamenti

- [← GDPR Module README](../../README.md)
- [← PHPStan Session Report](../../../../docs/phpstan/filament-v4-fixes-session.md)
- [← Root Documentation](../../../../../../docs/index.md)

---

**Status**: ✅ COMPLETATO
**PHPStan Level**: 9
**Maintenance**: Nessuna azione richiesta


<a id="phpstan-report-bf58385cb2"></a>

## phpstan report

Fonte `phpstan-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan report"
issues: []
discussions: []
status: draft
~~~

</details>

# Phpstan Report

Note: Using configuration file ./laravel/phpstan.neon.
  0/79 [░░░░░░░░░░░░░░░░░░░░░░░░░░░░]   0%[1G[2K 20/79 [▓▓▓▓▓▓▓░░░░░░░░░░░░░░░░░░░░░]  25%[1G[2K 40/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓░░░░░░░░░░░░░░]  50%[1G[2K 59/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓░░░░░░░░]  74%[1G[2K 79/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%


 [OK] No errors


<a id="phpstan-5f25bad4ca"></a>

## phpstan

Fonte `phpstan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan"
issues: []
discussions: []
module: theme
topic: phpstan
canonical: ../../../Themes/docs/shared-components/phpstan-report.txt
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/phpstan-report.txt


<a id="ponytail-audit-over-engineering-3b0962b141"></a>

## ponytail audit over engineering

Fonte `ponytail-audit-over-engineering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ponytail audit over engineering"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit over engineering"
issues: []
discussions: []
status: draft
~~~

</details>

# Ponytail audit — Gdpr (over-engineering)

**Ultimo run:** 2026-06-30
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](raccolta-verifiche-parte-a.md#ponytail-audit-d481ec70c6)


<a id="redundancy-audit-gdpr-5cce206db7"></a>

## Gdpr redundancy audit 2026-05-21

Fonte `redundancy-audit-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit 2026 05 21"
issues: []
discussions: []
title: "Gdpr redundancy audit 2026-05-21"
type: audit
module: Gdpr
tags: [redundancy, duplicate-code, docs]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
status: superseded
superseded_by: redundancy-audit.md
~~~

</details>

# Gdpr redundancy audit 2026-05-21

Static metrics: 626 files scanned, 8 case-only groups, 26 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Case-only docs: `INDEX.md`/`index.md`, `SCHEMA.md`/`schema.md`, `METODI_DUPLICATI_ANALISI.md` variants.
- Case-only test file: `ConflictResolutionTest.php`/`conflictresolutiontest.php`.
- `cloudflare.md` exists both at module root and under `docs/`.
- Large docs cluster has many byte-identical placeholders or duplicate pages across architecture, roadmap, packages, privacy, backup, analytics, and integration topics.

Risk:
- QMD/search may surface placeholder duplicates instead of maintained GDPR policy docs.
- Case-only tests are cross-platform fragile.

Suggested cleanup order:
1. Normalize docs to lowercase-kebab-case and one active path.
2. Consolidate placeholder duplicate docs into an index with links to active pages.
3. Normalize test casing in a code cleanup with Pest/PHPUnit check.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


<a id="redundancy-audit-f3b78cc8fc"></a>

## Gdpr redundancy audit 2026-05-21

Fonte `redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit"
issues: []
discussions: []
title: "Gdpr redundancy audit 2026-05-21"
type: audit
module: Gdpr
tags: [redundancy, duplicate-code, docs]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
status: draft
~~~

</details>

# Gdpr redundancy audit 2026-05-21

Static metrics: 626 files scanned, 8 case-only groups, 26 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Case-only docs: `INDEX.md`/`index.md`, `SCHEMA.md`/`schema.md`, `METODI_DUPLICATI_ANALISI.md` variants.
- Case-only test file: `ConflictResolutionTest.php`/`conflictresolutiontest.php`.
- `cloudflare.md` exists both at module root and under `docs/`.
- Large docs cluster has many byte-identical placeholders or duplicate pages across architecture, roadmap, packages, privacy, backup, analytics, and integration topics.

Risk:
- QMD/search may surface placeholder duplicates instead of maintained GDPR policy docs.
- Case-only tests are cross-platform fragile.

Suggested cleanup order:
1. Normalize docs to lowercase-kebab-case and one active path.
2. Consolidate placeholder duplicate docs into an index with links to active pages.
3. Normalize test casing in a code cleanup with Pest/PHPUnit check.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


<a id="registration-testing-39787b4048"></a>

## registration testing

Fonte `registration-testing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "registration testing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "registration testing"
issues: []
discussions: []
status: draft
~~~

</details>

# Feature Testing: User Registration

This document outlines the approach and rationale behind the feature tests implemented for the user registration process within the `Gdpr` module. These tests ensure the robustness and correctness of the registration flow, especially concerning user data validation, password security, and GDPR consent handling.

## Objective

To thoroughly test the user registration functionality, ensuring that:
1.  Users can successfully register with valid data and required consents.
2.  Registration fails gracefully with appropriate error messages for invalid data (e.g., incorrect email format, weak passwords, mismatched passwords).
3.  Registration strictly enforces the acceptance of privacy policy and terms & conditions.
4.  User data, including first name, last name, email, and user type, is correctly stored in the database.
5.  GDPR consent preferences (privacy policy, terms & conditions, marketing consent) are accurately recorded.
6.  The system handles attempts to register with existing email addresses.

## Test Implementation (`RegistrationTest.php`)

A new Pest feature test file, `laravel/Modules/Gdpr/tests/Feature/RegistrationTest.php`, has been created to cover the various scenarios of user registration. Key aspects of the implementation include:

*   **Successful Registration:** A test case verifies the complete successful flow, including database assertions for user creation and consent recording. It also checks for the `Registered` event dispatch.
*   **Validation Scenarios:** Multiple test cases are dedicated to ensuring that validation rules are correctly applied and that registration attempts with invalid data (e.g., invalid email, weak password, mismatched passwords) fail as expected, redirecting back with session errors.
*   **GDPR Consent Enforcement:** Specific tests confirm that users cannot register if they do not accept the privacy policy or terms & conditions.
*   **Unique Email Check:** A test ensures that attempts to register with an email that already exists in the system are rejected.
*   **Redirection and Session State:** Tests assert the correct HTTP status codes (e.g., 302 for redirects) and session error messages on failure.

## Database Testing Strategy (Referencing `TestCase.php`)

As detailed in `laravel/Modules/Gdpr/tests/TestCase.php`, our testing environment adheres to the following principles:

*   **MySQL Usage:** We utilize MySQL for tests, consistent with the production environment, to avoid discrepancies and ensure accurate replication of database behavior. SQLite is explicitly avoided due to its limitations with multi-connection topologies and differences in engine characteristics.
*   **`DatabaseTransactions` Trait:** Each test case is wrapped in a database transaction, which is rolled back at the end of the test. This provides perfect test isolation and significantly improves test execution speed compared to `RefreshDatabase`. This approach eliminates the need to drop and recreate tables, preserving seed data and module dependencies.
*   **Generic `php artisan migrate`:** The application's migrations are run only once for the entire test suite using a generic `php artisan migrate` command, which auto-discovers migrations from all enabled modules via their Service Providers. This ensures that the database schema is correctly set up for all modules in the proper dependency order without requiring `--force` or `--database` flags.
*   **`.env.testing` Configuration:** All tests are executed using the configuration defined in the `.env.testing` file, ensuring a consistent and isolated test environment.

## Verification

Upon execution, these tests provide a comprehensive check of the registration feature's integrity. Any failures indicate potential issues in the registration logic, validation rules, or consent handling, requiring immediate attention.

## Location of Tests

`laravel/Modules/Gdpr/tests/Feature/RegistrationTest.php`


<a id="rules-testing-no-migrate-fresh-3afe183566"></a>

## rules testing no migrate fresh

Fonte `rules-testing-no-migrate-fresh.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rules testing no migrate fresh"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rules testing no migrate fresh"
issues: []
discussions: []
module: theme
topic: rules-testing-no-migrate-fresh
canonical: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md


<a id="task-aumentare-copertura-test-86a88b196c"></a>

## task aumentare copertura test

Fonte `task-aumentare-copertura-test.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "task aumentare copertura test"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task aumentare copertura test"
issues: []
discussions: []
status: draft
~~~

</details>

# Task: Aumentare Copertura Test - Gdpr

**Modulo**: Gdpr
**Priorita'**: Media
**Completamento**: 20%

---
## Test da Implementare

- [ ] Cookie consent: salvataggio, revoca, expiry
- [ ] Data export: generazione zip con dati utente
- [ ] Right to be forgotten: cancellazione completa
- [ ] Tracking consenso: audit trail

## Criteri di Completamento

- [ ] 8+ nuovi test
- [ ] Copertura al 50%


<a id="testcase-sqlite-to-mysql-fix-8e21309e55"></a>

## testcase sqlite to mysql fix

Fonte `testcase-sqlite-to-mysql-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testcase sqlite to mysql fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testcase sqlite to mysql fix"
issues: []
discussions: []
status: draft
~~~

</details>

# TestCase SQLite to MySQL Fix - Gdpr Module

## Problema Identificato

Il TestCase del modulo Gdpr (100 righe) commette lo STESSO errore degli altri moduli.

### ❌ Cosa Fa di Sbagliato

```php
protected function setUp(): void
{
    parent::setUp();

    // ❌ SBAGLIATO: Forza SQLite
    $this->app['config']->set('database.default', 'testing');
    $this->app['config']->set('database.connections.testing', [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ]);

    // ❌ SBAGLIATO: Sovrascrive connessioni
    $this->app['config']->set('database.connections.user', [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ]);
    $this->app['config']->set('database.connections.gdpr', [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ]);

    // ❌ SBAGLIATO: Crea tabelle manualmente
    if (!Schema::connection('user')->hasTable('users')) {
        Schema::connection('user')->create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // ... 15 righe di definizione manuale
        });
    }
}
```

### Perché È Sbagliato

1. **Ignora .env.testing** - MySQL configurato dall'utente viene sovrascritto con SQLite
2. **Problemi di dialetto SQL** - SQLite ≠ MySQL, test falsi positivi
3. **Viola DRY** - Duplica le migration con Schema::create()
4. **Viola KISS** - 100 righe quando bastano ~35
5. **Viola indicazioni utente** - Opposto di ciò che richiesto

---
## Soluzione

### Pattern Corretto

```php
<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Modules\Gdpr\Providers\GdprServiceProvider;
use Modules\User\Providers\UserServiceProvider;
use Modules\Xot\Providers\XotServiceProvider;
use Modules\Xot\Tests\CreatesApplication;

/**
 * Base test case for Gdpr module.
 *
 * Uses MySQL from .env.testing (NOT SQLite).
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--database' => 'gdpr']);
        $this->artisan('migrate', ['--database' => 'user']);
        $this->artisan('migrate', ['--database' => 'xot']);
    }

    /**
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            GdprServiceProvider::class,
            UserServiceProvider::class,
            XotServiceProvider::class,
        ];
    }
}
```

### Cosa Cambia

- ✅ Da 100 righe a ~40 righe (-60%)
- ✅ Usa MySQL da .env.testing
- ✅ Usa migration reali (no Schema::create)
- ✅ DatabaseTransactions per isolation
- ✅ Nessun override di configurazione
- ✅ Nessun commento ovvio
- ✅ Rispetta DRY + KISS

---

## Dipendenze Migration

Il modulo Gdpr dipende da:

1. **gdpr database** - Tabelle GDPR (consent, data requests, etc.)
2. **user database** - Tabella users (per relazioni)
3. **xot database** - Tabelle base

Tutte queste devono essere migrate prima dei test nel setUp() come fatto sopra.

---

## Riferimenti

- Pattern: `Modules/Job/tests/TestCase.php`
- Pattern: `Modules/Activity/tests/TestCase.php`
- Pattern: `Modules/User/tests/TestCase.php`
- Filosofia: `Modules/Job/docs/testcase-philosophy-analysis.md`

---

**Data:** [DATE]
**Stato:** Pronto per implementazione
**Righe:** 100 → ~40 (-60%)
**Filosofia:** MySQL Production = MySQL Tests ✅


<a id="testing-296ddb7d33"></a>

## Gdpr — testing

Fonte `testing/testing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "testing"
issues: []
discussions: []
tags: [gdpr, module]
created: 2026-10-06
title: "Gdpr — testing"
type: guide
module: Gdpr
updated: 2026-09-24
status: draft
~~~

</details>

# Testing Documentation

## Overview

This document provides testing guidelines and examples for the GDPR module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/Gdpr/tests/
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
- **Feature/** - Feature tests for GDPR functionality
- **Unit/** - Unit tests for GDPR components

## Testing Configuration

### TestCase Configuration

The GDPR TestCase extends the base testing configuration and provides:
- Database connection setup
- Module-specific configuration
- Test environment setup

### Database Configuration

GDPR module uses the following database connections:
- `gdpr` - Main GDPR module connection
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

Configure GDPR-specific settings:

```php
protected function setUp(): void
{
    parent::setUp();

    // Configure GDPR module
    config(['gdpr.default_retention_days' => 30]);
    config(['gdpr.anonymization_enabled' => true]);
}
```

## Test Examples

### Basic GDPR Test

```php
test('gdpr request can be created', function () {
    $request = \Modules\Gdpr\Models\GdprRequest::create([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
        'data' => ['key' => 'value'],
    ]);

    expect($request)->toBeInstanceOf(\Modules\Gdpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
});
```

### Configuration Test

```php
test('gdpr configuration is loaded', function () {
    $gdprConfig = config('gdpr');

    expect($gdprConfig['default_retention_days'])->toBe(30);
    expect($gdprConfig['anonymization_enabled'])->toBe(true);
});
```

### Service Provider Test

```php
test('gdpr service provider is registered', function () {
    $app = app();

    expect($app->bound(\Modules\Gdpr\Providers\GdprServiceProvider::class))->toBeTrue();
});
```

## Testing Commands

### Running Tests

```bash
# Run all GDPR module tests
./vendor/bin/pest Modules/Gdpr/tests

# Run tests with coverage
./vendor/bin/pest Modules/Gdpr/tests --coverage

# Run tests with verbose output
./vendor/bin/pest Modules/Gdpr/tests --verbose
```

### Quality Checks

```bash
# Run PHPStan on GDPR module
./vendor/bin/phpstan analyze Modules/Gdpr

# Run PHPMD on GDPR module
./vendor/bin/phpmd Modules/Gdpr/src

# Run PHPInsights on GDPR module
./vendor/bin/phpinsights analyse Modules/Gdpr
```

## Testing Issues and Solutions

### 1. Configuration Issues

**Problem**: GDPR configuration not loaded

**Solution**: Ensure proper configuration in TestCase:

```php
protected function setUp(): void
{
    parent::setUp();

    config(['gdpr.default_retention_days' => 30]);
    config(['gdpr.anonymization_enabled' => true]);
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
'database.connections.gdpr.database' => 'Quaeris_data_test',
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

- [Laravel 12.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../../docs/testing-setup.md)
- [Testing Best Practices](../../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../../../../../docs/troubleshooting.md)

## Testing Examples

### Model Tests

```php
test('gdpr request can be created', function () {
    $request = \Modules\Gdpr\Models\GdprRequest::create([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
        'data' => ['key' => 'value', 'request_id' => 'test123'],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'created_at' => now(),
    ]);

    expect($request)->toBeInstanceOf(\Modules\Gdpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
    expect($request->email)->toBe('test@example.com');
    expect($request->status)->toBe('pending');
    expect($request->data)->toBe(['key' => 'value', 'request_id' => 'test123']);
    expect($request->ip_address)->toBe('127.0.0.1');
    expect($request->user_agent)->toBe('Test Agent');
});
```

### Service Tests

```php
test('gdpr service can process data deletion request', function () {
    $service = new \Modules\Gdpr\Services\GdprService();

    $request = $service->processDataDeletion([
        'email' => 'test@example.com',
        'data' => ['key' => 'value'],
    ]);

    expect($request)->toBeInstanceOf(\Modules\dpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
    expect($request->status)->toBe('processed');
});
```

### API Tests

```php
test('gdpr api can create data deletion request', function () {
    $requestData = [
        'email' => 'test@example.com',
        'data' => ['key' => 'value'],
    ];

    $response = $this->post('/api/gdpr/data-deletion', $requestData);
    $response->assertStatus(201);
    $response->assertJson([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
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

Following these guidelines will ensure your GDPR module tests are:
- Fast and reliable
- Maintainable and scalable
- Comprehensive and thorough
- Consistent and robust

Remember: Good tests are the foundation of reliable software development.

---

*

## Quick reference (migrato da `TESTING.md` in root, 2026-09-24)

```bash
./vendor/bin/pest Modules/Gdpr/tests --filter="TestName"
```

- Coverage report: [coverage.md](./coverage.md) (auto-generated). Target: >= 85% coverage.
- Base test patterns: Xot module docs (`Modules/Xot/docs/testing.md`).


<a id="testing-guidelines-5909fc696e"></a>

## testing guidelines

Fonte `testing-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testing guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing guidelines"
issues: []
discussions: []
module: theme
topic: testing-guidelines
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="testing-rules-8ae8bc8cc1"></a>

## testing rules

Fonte `testing-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testing rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing rules"
issues: []
discussions: []
module: theme
topic: testing-rules
canonical: ../../../Themes/docs/shared-components/testing-rules-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/testing-rules-Modules.md


<a id="testing-c7f6993de0"></a>

## testing

Fonte `testing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing"
issues: []
discussions: []
status: draft
~~~

</details>

# Testing Documentation

## Overview

This document provides testing guidelines and examples for the GDPR module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/Gdpr/tests/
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
- **Feature/** - Feature tests for GDPR functionality
- **Unit/** - Unit tests for GDPR components

## Testing Configuration

### TestCase Configuration

The GDPR TestCase extends the base testing configuration and provides:
- Database connection setup
- Module-specific configuration
- Test environment setup

### Database Configuration

GDPR module uses the following database connections:
- `gdpr` - Main GDPR module connection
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

Configure GDPR-specific settings:

```php
protected function setUp(): void
{
    parent::setUp();

    // Configure GDPR module
    config(['gdpr.default_retention_days' => 30]);
    config(['gdpr.anonymization_enabled' => true]);
}
```

## Test Examples

### Basic GDPR Test

```php
test('gdpr request can be created', function () {
    $request = \Modules\Gdpr\Models\GdprRequest::create([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
        'data' => ['key' => 'value'],
    ]);

    expect($request)->toBeInstanceOf(\Modules\Gdpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
});
```

### Configuration Test

```php
test('gdpr configuration is loaded', function () {
    $gdprConfig = config('gdpr');

    expect($gdprConfig['default_retention_days'])->toBe(30);
    expect($gdprConfig['anonymization_enabled'])->toBe(true);
});
```

### Service Provider Test

```php
test('gdpr service provider is registered', function () {
    $app = app();

    expect($app->bound(\Modules\Gdpr\Providers\GdprServiceProvider::class))->toBeTrue();
});
```

## Testing Commands

### Running Tests

```bash
# Run all GDPR module tests
./vendor/bin/pest Modules/Gdpr/tests

# Run tests with coverage
./vendor/bin/pest Modules/Gdpr/tests --coverage

# Run tests with verbose output
./vendor/bin/pest Modules/Gdpr/tests --verbose
```

### Quality Checks

```bash
# Run PHPStan on GDPR module
./vendor/bin/phpstan analyze Modules/Gdpr

# Run PHPMD on GDPR module
./vendor/bin/phpmd Modules/Gdpr/src

# Run PHPInsights on GDPR module
./vendor/bin/phpinsights analyse Modules/Gdpr
```

## Testing Issues and Solutions

### 1. Configuration Issues

**Problem**: GDPR configuration not loaded

**Solution**: Ensure proper configuration in TestCase:

```php
protected function setUp(): void
{
    parent::setUp();

    config(['gdpr.default_retention_days' => 30]);
    config(['gdpr.anonymization_enabled' => true]);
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
'database.connections.gdpr.database' => 'Quaeris_data_test',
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

- [Laravel 12.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../../docs/testing-setup.md)
- [Testing Best Practices](../../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../../../../../docs/troubleshooting.md)

## Testing Examples

### Model Tests

```php
test('gdpr request can be created', function () {
    $request = \Modules\Gdpr\Models\GdprRequest::create([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
        'data' => ['key' => 'value', 'request_id' => 'test123'],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Agent',
        'created_at' => now(),
    ]);

    expect($request)->toBeInstanceOf(\Modules\Gdpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
    expect($request->email)->toBe('test@example.com');
    expect($request->status)->toBe('pending');
    expect($request->data)->toBe(['key' => 'value', 'request_id' => 'test123']);
    expect($request->ip_address)->toBe('127.0.0.1');
    expect($request->user_agent)->toBe('Test Agent');
});
```

### Service Tests

```php
test('gdpr service can process data deletion request', function () {
    $service = new \Modules\Gdpr\Services\GdprService();

    $request = $service->processDataDeletion([
        'email' => 'test@example.com',
        'data' => ['key' => 'value'],
    ]);

    expect($request)->toBeInstanceOf(\Modules\dpr\Models\GdprRequest::class);
    expect($request->type)->toBe('data_deletion');
    expect($request->status)->toBe('processed');
});
```

### API Tests

```php
test('gdpr api can create data deletion request', function () {
    $requestData = [
        'email' => 'test@example.com',
        'data' => ['key' => 'value'],
    ];

    $response = $this->post('/api/gdpr/data-deletion', $requestData);
    $response->assertStatus(201);
    $response->assertJson([
        'type' => 'data_deletion',
        'email' => 'test@example.com',
        'status' => 'pending',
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

Following these guidelines will ensure your GDPR module tests are:
- Fast and reliable
- Maintainable and scalable
- Comprehensive and thorough
- Consistent and robust

Remember: Good tests are the foundation of reliable software development.

---
*

## consent business logic test (2026-10)

`GdprConsentBusinessLogicTest` verifica il model reale `Consent` (non la classe fantasma `GdprConsent`) con asserzioni PHPUnit pure e factory tipizzate (`createOne`).


<a id="ponytail-audit-d481ec70c6"></a>

## ponytail audit

Fonte `wiki/concepts/ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ponytail audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit"
issues: []
discussions: []
status: draft
~~~

</details>

# Ponytail audit — Gdpr

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Gdpr](raccolta-verifiche-parte-a.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.
