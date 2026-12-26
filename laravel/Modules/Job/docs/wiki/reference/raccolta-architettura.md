---
title: "Job · Architettura"
type: reference
qmd: "Job Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [ARCHITECTURE](#architecture-8f6366fd8e) · `ARCHITECTURE.md`
- [Job Module: QueueableActions Architecture (Consolidated)](#actions-b8f50ab98d) · `actions.md`
- [architecture rules](#architecture-rules-0166b43811) · `architecture-rules.md`
- [Contracts Naming & Placement](#contracts-naming-8570a3aea6) · `contracts-naming.md`
- [data models](#data-models-597474d653) · `data-models.md`
- [migration patterns](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [migrations](#migrations-e1c370534d) · `migrations.md`
- [modelli factory seeder analisi](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md`
- [modelli factory seeder analisi](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md`
- [models factory seeder analysis](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [nestedset migration best practices](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [On-Demand Pattern: Module Job](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md`
- [Job Module Architectural Patterns](#patterns-e2a72c06ee) · `patterns.md`
- [queueable action](#queueable-action-d94ec82963) · `queueable-action.md`
- [Queueable Actions: Job Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [Proprietà tipizzate invece di $this- attributes ...](#typed-model-properties-over-raw-attributes-b0e7ceb9c8) · `typed-model-properties-over-raw-attributes.md`
- [architecture rules](#architecture-rules-4d0dbdfda3) · `wiki/architecture-rules.md`

<a id="architecture-8f6366fd8e"></a>

## ARCHITECTURE

Fonte `ARCHITECTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ARCHITECTURE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ARCHITECTURE"
issues: []
discussions: []
status: superseded
superseded_by: bmad/architecture.md
~~~

</details>

# Job Module Architecture

## Overview
The Job module handles background jobs, task scheduling, and queue management.

## Key Components
- **BaseModel:** Foundation for all Job entities
- **Task:** Core job/task entity
- **Frequency:** Schedule patterns (cron-like)
- **Result:** Execution results and logs

## Design Patterns
- **Event-driven:** Tasks trigger on schedule
- **Queue-based:** Support for async execution
- **Monitoring:** Result tracking and notifications

## Dependencies
- Laravel Queue
- Filament Admin
- Spatie Activity Log

See also:
- Filament integration: `docs/wiki/concepts/Job-filament-integration.md`
- Schedule/Cron: `docs/wiki/how-to/Job-schedule-cron.md`
- WebSocket support: `docs/wiki/how-to/Job-websocket-soketi.md`
- Storage servers: `docs/wiki/how-to/Job-storage-server.md`
- Optimization: `docs/wiki/tips/Job-optimization-tips.md`


<a id="actions-b8f50ab98d"></a>

## Job Module: QueueableActions Architecture (Consolidated)

Fonte `actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "actions"
issues: []
discussions: []
title: "Job Module: QueueableActions Architecture (Consolidated)"
type: guide
tags: [actions, architecture, queueable]
created: 2026-07-21
updated: 2026-07-21
status: draft
~~~

</details>

# Job Module: QueueableActions Architecture

## Status

✅ **Consolidation Complete (2026-07-21)**

- Removed duplicate `app/actions/` (minuscolo) directory
- Centralized all actions in `app/Actions/` (maiuscolo)
- Standardized namespace: `Modules\Job\Actions\*`
- Updated all imports and dependencies

## Overview

The Job module uses **QueueableActions** to manage schedule operations, command execution, and task orchestration with built-in caching support.

## Action Structure

```
app/Actions/
├── Schedule/                       # Schedule-related actions
│   ├── ClearScheduleCacheAction.php
│   └── GetActiveSchedulesAction.php
├── Command/                        # Command discovery & execution
│   ├── GetCommandsAction.php
│   ├── GetCommandArgumentsActions.php
│   └── GetCommandOptionsActions.php
├── Console/                        # Console/artisan operations
│   ├── AssertAllowedArtisanCommandAction.php
│   ├── GetJobStatusCommandsAction.php
│   ├── GetQueueSubcommandsAction.php
│   └── GetScheduleStatusCommandsAction.php
├── ExecuteTaskAction.php           # Task execution
├── GetTaskCommandsAction.php       # Task command lookup
├── GetTaskFrequenciesAction.php    # Frequency options
└── DummyAction.php                 # Placeholder
```

### Schedule Actions

**Location:** `app/Actions/Schedule/`

#### GetActiveSchedulesAction

Retrieve active schedules with optional cache support.

```php
use Modules\Job\Actions\Schedule\GetActiveSchedulesAction;

$schedules = app(GetActiveSchedulesAction::class)->execute();
// Returns: Collection<int, Schedule>
```

**Behavior:**
- If `config('job::cache.enabled')` is true, returns cached result (persists forever until cleared)
- If caching disabled, queries database directly
- Uses `config('job::cache.store')` and `config('job::cache.key')` for cache configuration

**Signature:**
```php
public function execute(): Collection<int, Schedule>
```

#### ClearScheduleCacheAction

Clear the schedules cache.

```php
use Modules\Job\Actions\Schedule\ClearScheduleCacheAction;

app(ClearScheduleCacheAction::class)->execute();
// Clears cache using config('job::cache.store') and config('job::cache.key')
```

**Usage context:**
- Called by `ScheduleObserver` when a schedule is created/updated/deleted/saved
- Called by `ScheduleClearCacheCommand` console command
- Ensures cache consistency after mutations

**Signature:**
```php
public function execute(): void
```

## Configuration

Actions use config from `config/job.php`:

```php
'model' => \App\Models\Schedule::class,  // For GetActiveSchedulesAction
'cache' => [
    'enabled' => true,
    'store' => 'default',
    'key' => 'schedules.active',
],
```

## Integration Points

### ScheduleObserver

Automatically clears cache when schedules change:

```php
// app/Observers/ScheduleObserver.php
protected function clearCache(): void
{
    if (config('job::cache.enabled')) {
        app(ClearScheduleCacheAction::class)->execute();
    }
}
```

### ScheduleClearCacheCommand

Console command to manually clear schedule cache:

```bash
php artisan schedule:clear-cache
```

## Design Principles

1. **Separation of concerns**: Cache logic isolated from Observer/Command
2. **Reusability**: Use same action across multiple call sites
3. **Testability**: Call `execute()` directly without mocking container
4. **Queueability**: Inherit `dispatch()` for free via QueueableAction trait
5. **Composition**: Actions call other actions without constructor DI bloat

## Adding New Actions

1. Create action file in appropriate subdirectory: `app/Actions/<GroupName>/<WhatAction>.php`
2. Implement:
   ```php
   <?php
   declare(strict_types=1);

   namespace Modules\Job\Actions\<GroupName>;

   use Spatie\LaravelQueueableAction\QueueableAction;

   class MyAction
   {
       use QueueableAction;

       public function execute(/* params */): /* return_type */
       {
           // Implementation
       }
   }
   ```
3. Update `docs/ACTIONS.md` with new action documentation

## Related Documentation

- **Pattern docs:** `docs/wiki/patterns/services-support-to-actions-migration-pattern.md`
- **Coordinamento operativo:** [story owner del refactoring Actions](raccolta-storie-e-requisiti-parte-d.md#job-services-to-actions-story-c9568ed8f0).
  La story contiene scope, decisioni, handoff e verifiche; `docs/chat/` resta archivio
  storico e non è una fonte operativa.
- **Spatie library:** https://github.com/spatie/laravel-queueable-action

---

**Consolidation Date:** 2026-07-21
**Status:** ✅ Complete
**Namespace Standard:** `Modules\Job\Actions\*` (unified)


<a id="architecture-rules-0166b43811"></a>

## architecture rules

Fonte `architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
module: theme
topic: architecture-rules
canonical: ../../../Themes/docs/shared-components/architecture-rules-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/architecture-rules-Modules.md


<a id="contracts-naming-8570a3aea6"></a>

## Contracts Naming & Placement

Fonte `contracts-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "contracts naming"
issues: []
discussions: []
title: "Contracts Naming & Placement"
type: concept
created: 2026-07-12
updated: 2026-07-12
tags: [contract, naming, architecture, laraxot, job]
related:
  - ../../../../docs/wiki/rules/module-contracts-naming-placement.md
status: draft
~~~

</details>

# Contracts Naming & Placement in Job

> A contract is an **agreement**, not a PHP keyword. We name it `*Contract` and place it under `app/Contracts/`.

## Rule

- ✅ `app/Contracts/ExampleContract.php`
- ❌ `app/Interfaces/ExampleInterface.php`

## Why

- `Contract` describes the domain concept (a pact between components).
- `interface` describes a PHP implementation detail.
- One folder (`app/Contracts/`) keeps the module language consistent and reduces cognitive noise.
- Aligned with Laravel `Illuminate\Contracts\*` convention.

## Verification

```bash
bash bashscripts/tools/check-module-contracts-naming.sh
```

See the project rule for full rationale: `docs/wiki/rules/module-contracts-naming-placement.md`.


<a id="data-models-597474d653"></a>

## data models

Fonte `data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data models"
issues: []
discussions: []
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migration-patterns-737c68f22d"></a>

## migration patterns

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migration patterns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migration patterns"
issues: []
discussions: []
module: theme
topic: migration-patterns
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migrations-e1c370534d"></a>

## migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrations"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module: Migrations Documentation

## Overview

This document describes the migration strategy for the Job module, which manages job scheduling, execution, monitoring, and result tracking.

**Module Path:** `laravel/Modules/Job/`

**Parity Status:** 15 concrete models, 14 migrations: full parity (as of 2026-07-24). The only remaining "gap", `JobsWaiting`, is an intentional subclass of `Job` that shares the `jobs` table.

---
## Philosophy

Each migration represents the schema lifecycle for one or more models. Migrations follow the **XotBaseMigration pattern**:

1. **Single model per migration**: Each migration declares its model via `protected ?string $model_class`
2. **Idempotent operations**: Use `$this->tableCreate()` and `$this->tableUpdate()` to prevent "already exists" errors
3. **Audit columns built-in**: `$this->updateTimestamps()` adds `created_by`, `updated_by`, `deleted_by` automatically
4. **No hardcoded table names or connections**: Both derive from model

---

## Models & Migrations Table

| # | Model | Status | Migration | Table | Notes |
|---|-------|--------|-----------|-------|-------|
| 1 | `Job` | ✓ Migrated | `2022_03_01_000004_create_jobs_table.php` | `jobs` | Core job queue model |
| 2 | `JobBatch` | ✓ Migrated | `2022_02_17_124030_create_job_batches_table.php` | `job_batches` | Job batch grouping |
| 3 | `Schedule` | ✓ Migrated | `2023_02_26_172600_create_schedule_table.php` | `schedules` | Scheduled job definitions |
| 4 | `ScheduleHistory` | ✓ Migrated | `2023_02_26_175242_create_schedule_histories_table.php` | `schedule_histories` | Audit trail for schedule runs |
| 5 | `Frequency` | ✓ Migrated | `2023_03_13_000000_create_frequencies_table.php` | `frequencies` | Job frequency/recurrence patterns |
| 6 | `Parameter` | ✓ Migrated | `2023_03_13_000000_create_parameters_table.php` | `parameters` | Job parameters/config |
| 7 | `Result` | ✓ Migrated | `2023_03_13_000000_create_results_table.php` | `results` | Job execution results |
| 8 | `Task` | ✓ Migrated | `2023_03_13_000000_create_tasks_table.php` | `tasks` | Task definitions |
| 9 | `JobManager` | ✓ Migrated | `2024_01_01_000000_create_job_manager_table.php` | `job_managers` | Job manager metadata |
| 10 | `FailedJob` | ✓ Migrated | `2024_01_01_000001_create_failed_jobs_table.php` | `failed_jobs` | Failed job logging |
| 11 | `Import` | ✓ Migrated | `2024_01_01_000002_create_imports_table.php` | `imports` | Bulk import records |
| 12 | `Export` | ✓ Migrated | `2024_03_12_082158_create_exports_table.php` | `exports` | Export tracking (Filament) |
| 13 | `FailedImportRow` | ✓ Migrated | `2024_03_12_082158_create_failed_import_rows_table.php` | `failed_import_rows` | Failed import rows audit |
|: | **Base Classes** |: |: |: |: |
|: | `BaseModel` (abstract) |: |: |: | Base for all Job models |
|: | `BaseMorphPivot` (abstract) |: |: |: | Polymorphic pivot base |
|: | **Aliases (no table)** |: |: |: |: |
| 14 | `JobsWaiting` | ⊂ Job | (same as Job) | `jobs` | Alias for `Job` model; uses `jobs` table |
|: | **Missing Migrations** | ✗ NO |: |: |: |
| 14 | `TaskComment` | ✓ Migrated | `2026_07_24_000000_create_task_comments_table.php` | `task_comments` | Created 2026-07-24 (was missing) |

---

## Parity Analysis

### Summary
- **Concrete models:** 15 (14 with own migration + 1 intentional table-sharing subclass)
- **Migrations:** 14
- **Mismatch:** 0 (parity reached: `JobsWaiting` shares `Job`'s table by design)

### Breakdown

#### ✓ Models with Migrations (14)
1. Job
2. JobBatch
3. Schedule
4. ScheduleHistory
5. Frequency
6. Parameter
7. Result
8. Task
9. JobManager
10. FailedJob
11. Import
12. Export
13. FailedImportRow
14. TaskComment

#### ⊂ Models sharing another model's table (1)

**1. JobsWaiting** (alias, expected)
- Parent: `Job`
- Table: Inherits `jobs` table from parent
- Status: ✓ EXPECTED (no separate table needed)
- Action: No migration required

**2. TaskComment** (standalone): RESOLVED
- Parent: `BaseModel`
- Table: `task_comments` (declared in model)
- Status: ✓ **RESOLVED (2026-07-24)**: migration created
- Migration: `2026_07_24_000000_create_task_comments_table.php`
- Columns: `id`, `task_id` (unsignedInteger, matches `tasks.increments`), `user_id` (unsignedBigInteger, nullable), `comment` (text) + audit/soft-delete columns via `updateTimestamps(hasSoftDeletes: true)`

---

## Key Models Explained

### Queue Management
- **Job** (`jobs`): Laravel queue job records (core)
- **JobBatch** (`job_batches`): Batch job grouping and coordination
- **FailedJob** (`failed_jobs`): Failed job archive
- **JobsWaiting** (alias): Query-focused view of waiting jobs (uses `jobs` table)

### Scheduling
- **Schedule** (`schedules`): Scheduled job definitions
- **ScheduleHistory** (`schedule_histories`): Audit trail of schedule runs
- **Frequency** (`frequencies`): Recurrence patterns (e.g., daily, weekly)

### Task & Result Tracking
- **Task** (`tasks`): Individual task definitions
- **TaskComment** (`task_comments`): Comments on tasks (⚠️ no migration)
- **Result** (`results`): Task execution results
- **Parameter** (`parameters`): Job/task parameters and config

### Import/Export
- **Import** (`imports`): Bulk import records
- **FailedImportRow** (`failed_import_rows`): Failed import row audit
- **Export** (`exports`): Export tracking (Filament export integration)

### Management
- **JobManager** (`job_managers`): Job manager status and metadata

---

## Connection Strategy

**Default:** All models use the default database connection (`mysql`).

**Custom connections:** None currently. If needed, add `protected $connection = 'custom_db';` to the model, and the migration will automatically derive it.

---

## XotBaseMigration Pattern

All Job module migrations MUST extend `XotBaseMigration`. Here is the template:

```php
<?php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Job\Models\YourModel;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    protected ?string $model_class = YourModel::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('column_name');
            // ... other columns
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
```

### Key Methods

| Method | Purpose |
|--------|---------|
| `$this->tableCreate($closure)` | Create table (idempotent) |
| `$this->tableUpdate($closure)` | Modify table (idempotent) |
| `$this->hasColumn($col)` | Check if column exists |
| `$this->updateTimestamps($table, $softDeletes = false)` | Add audit columns + soft delete column (if true) |
| `$this->getTable()` | Get table name (from model) |
| `$this->getConn()` | Get connection (from model) |

### Soft Deletes Example

```php
$this->tableUpdate(function (Blueprint $table): void {
    // Pass true to include deleted_at, deleted_by columns
    $this->updateTimestamps($table, $softDeletes = true);
});
```

---

## Known Issues

### 1. TaskComment: Missing Migration (RESOLVED 2026-07-24)
- **Status:** ✓ RESOLVED
- **Model Path:** `app/Models/TaskComment.php`
- **Resolution:** Created `2026_07_24_000000_create_task_comments_table.php` following the XotBaseMigration pattern (filename → model auto-resolution → `task_comments` table).
- **Columns created:**
  - `id` (increments primary key)
  - `task_id` (unsignedInteger, indexed)
  - `user_id` (unsignedBigInteger, nullable, indexed)
  - `comment` (text)
  - Audit + soft-delete columns via `updateTimestamps(hasSoftDeletes: true)`: `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_at`, `deleted_by`

### 2. Multiple Migrations with Same Timestamp
- Files `2023_03_13_000000_*` (4 files) and `2024_03_12_082158_*` (2 files) share timestamps
- **Status:** ⚠️ ADVISORY
- **Impact:** None if all migrations are idempotent (which they are via XotBaseMigration)
- **Best Practice:** Recommend staggering timestamps for clarity in `php artisan migrate:status`
- **Example:** Change to `2023_03_13_000001`, `2023_03_13_000002`, etc.

---

## Verification Checklist

Before shipping or modifying migrations:

- [ ] **Model count:** Verify all models have a corresponding migration (or are intentional aliases)
  ```bash
  php artisan tinker
  >>> count(collect(glob('app/Models/*.php'))->filter(fn($f) => !str_contains($f, 'Base')))
  => 15
  >>> count(glob('database/migrations/*.php'))
  => 13
  ```

- [ ] **XotBaseMigration compliance:** All migrations extend XotBaseMigration
  ```bash
  grep -r "extends Migration" laravel/Modules/Job/database/migrations/
  # Should return: (empty)
  grep -r "extends XotBaseMigration" laravel/Modules/Job/database/migrations/ | wc -l
  # Should return: 13
  ```

- [ ] **No hardcoded table names:** Migrations derive table from model
  ```bash
  grep -r "Schema::create\|Schema::table" laravel/Modules/Job/database/migrations/
  # Should return: (empty)
  ```

- [ ] **PHPStan L10 clean:** Migrations pass static analysis
  ```bash
  phpstan analyse laravel/Modules/Job/database/migrations/ --level=10
  # Should return: 0 errors
  ```

- [ ] **PHPMD clean:** Code quality standards
  ```bash
  tools/phpmd.sh laravel/Modules/Job/database/migrations/
  # Should return: 0 violations
  ```

- [ ] **Database tests pass:** Schema matches model expectations
  ```bash
  php artisan test Modules/Job/tests/ --filter="DatabaseConnection\|Migration"
  ```

---

## Migration Deployment

### Development
```bash
cd laravel
php artisan migrate --path=Modules/Job/database/migrations/
```

### Production
```bash
# Verify all migrations are XotBaseMigration compliant
phpstan analyse Modules/Job/database/migrations/ --level=10

# Run migrations with no-interaction for CI/CD
php artisan migrate --force --path=Modules/Job/database/migrations/
```

### Rollback
```bash
php artisan migrate:rollback --path=Modules/Job/database/migrations/
```

---

## Related Documentation

- **Pattern Reference:** See `Modules/Xot/docs/migrations.md` for XotBaseMigration detailed docs
- **Audit Trail:** See `docs/chat/migration-xot-base-standardization.md` for module migration audit status
- **Module Models:** See `app/Models/` for all 15 concrete models
- **Factories:** See `database/factories/` for model factories (used in tests and seeding)

---

## Session Notes

**Created:** 2026-07-15
**Updated:** 2026-07-24
**Analysis:** Full parity audit (15 models vs 14 migrations)
**Key Finding (resolved):** `TaskComment` migration created; `JobsWaiting` confirmed as intentional `Job` subclass sharing the `jobs` table
**XotBaseMigration Status:** 14/14 migrations conform

---


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## modelli factory seeder analisi

Fonte `modelli-factory-seeder-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "modelli factory seeder analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modelli factory seeder analisi"
issues: []
discussions: []
module: theme
topic: modelli-factory-seeder-analisi
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: superseded
superseded_by: filament-4x-compatibility.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## modelli factory seeder analisi

Fonte `modelli_factory_seeder_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "modelli factory seeder analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modelli factory seeder analisi"
issues: []
discussions: []
module: theme
topic: modelli_factory_seeder_analisi
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: filament_4x_compatibility.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## models factory seeder analysis

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models factory seeder analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder analysis"
issues: []
discussions: []
module: theme
topic: models-factory-seeder-analysis
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## nestedset migration best practices

Fonte `nestedset-migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "nestedset migration best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "nestedset migration best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# NestedSet Migration Best Practices - Job Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Job utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie Lavoro

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\JobCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria lavoro
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Metadati categoria
            $table->string('icon')->nullable();
            $table->string('color')->default('#6b7280');
            $table->json('skills')->nullable(); // Competenze richieste

            // Configurazioni
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }
};
```

## Pattern per Dipartimenti Aziendali

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\Department::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi dipartimento
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia dipartimenti
            NestedSet::columns($table);

            // Gestione
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->string('location')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Budget e risorse
            $table->decimal('budget', 15, 2)->nullable();
            $table->integer('employee_count')->default(0);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Foreign key
            $table->foreign('manager_id')->references('id')->on('employees')->onDelete('set null');
        });
    }
};
```

## Pattern per Posizioni Lavorative

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\Position::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi posizione
            $table->string('title');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia posizioni
            NestedSet::columns($table);

            // Livello e categoria
            $table->string('level'); // junior, senior, manager, director
            $table->string('category'); // technical, administrative, executive

            // Range salariale
            $table->decimal('min_salary', 10, 2)->nullable();
            $table->decimal('max_salary', 10, 2)->nullable();
            $table->string('currency', 3)->default('EUR');

            // Requisiti
            $table->json('requirements')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('benefits')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Organizzativa Job

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\OrganizationalUnit::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi unità
            $table->string('name');
            $table->string('type'); // department, division, team, section
            $table->string('code')->unique();

            // NestedSet per gerarchia organizzativa
            NestedSet::columns($table);

            // Gestione
            $table->unsignedBigInteger('head_id')->nullable();
            $table->unsignedBigInteger('deputy_head_id')->nullable();

            // Informazioni
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('cost_center')->nullable();

            // Configurazioni
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Workflow di Approvazione

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\ApprovalWorkflow::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi workflow
            $table->string('name');
            $table->string('type'); // job_approval, leave_request, expense_claim
            $table->text('description')->nullable();

            // NestedSet per gerarchia workflow
            NestedSet::columns($table);

            // Configurazioni
            $table->json('steps')->nullable(); // Sequenza passi approvazione
            $table->json('rules')->nullable(); // Regole condizionali
            $table->json('notifications')->nullable(); // Impostazioni notifiche

            // Limiti e soglie
            $table->decimal('amount_threshold', 10, 2)->nullable();
            $table->integer('days_limit')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Integrazione con AddressItemEnum per Sedi Lavoro

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Enums\AddressItemEnum;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\OfficeLocation::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi sede lavorativa
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type'); // headquarters, branch, remote

            // Campi indirizzo usando AddressItemEnum::columns()
            AddressItemEnum::columns($table, withLegacy: true);

            // Dettagli sede
            $table->integer('capacity')->nullable();
            $table->string('manager')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Orari
            $table->json('working_hours')->nullable();
            $table->string('timezone')->default('Europe/Rome');

            // Metadati
            $table->json('facilities')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Integrazione con Modelli Job

```php
<?php

namespace Modules\Job\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class JobCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'skills',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'skills' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relazioni
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }

    // Scopes specifici Job
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Metodi helper
    public function getAllJobPostingsCount(): int
    {
        return $this->descendants()
            ->withCount('jobPostings')
            ->get()
            ->sum('job_postings_count');
    }

    public function getRequiredSkills(): array
    {
        $skills = $this->skills ?? [];

        foreach ($this->descendants as $descendant) {
            $skills = array_merge($skills, $descendant->skills ?? []);
        }

        return array_unique($skills);
    }
}
```

## Best Practices Specifiche per Job

### 1. Nomenclatura Coerente

- `JobCategory`: Categorie gerarchiche di offerte lavoro
- `Department`: Struttura dipartimentale aziendale
- `Position`: Posizioni lavorative gerarchiche
- `OrganizationalUnit`: Unità organizzative flessibili
- `ApprovalWorkflow`: Workflow approvazione gerarchici

### 2. Validazioni Gerarchiche

```php
// Validazione manager appartiene al dipartimento
public function setManagerIdAttribute($value)
{
    if ($value && !Employee::where('id', $value)->where('department_id', $this->id)->exists()) {
        throw new \Exception('Manager must belong to this department');
    }
    $this->attributes['manager_id'] = $value;
}
```

### 3. Calcoli Automatici

```php
// Aggiornamento conteggio dipendenti
protected static function boot()
{
    parent::boot();

    static::saved(function ($department) {
        $department->updateEmployeeCount();
        $department->updateAncestorsEmployeeCount();
    });
}

public function updateEmployeeCount()
{
    $this->update(['employee_count' => $this->employees()->count()]);
}
```

### 4. Indici per Performance Job

```php
// Indici ottimizzati per query Job
$table->index(['parent_id', 'is_active']);
$table->index('manager_id');
$table->index('code');
$table->index('type');
$table->index(['level', 'category']);
```

## Pattern per Report Organizzativi

```php
// Query ottimizzate per report
public function getOrganizationChart()
{
    return $this->with(['manager', 'employees'])
        ->active()
        ->defaultOrder()
        ->get()
        ->toTree();
}

public function getDepartmentStatistics()
{
    return $this->withCount('employees')
        ->withSum('budget', 'budget')
        ->active()
        ->get();
}
```

## Pattern per Job Postings con Categorie

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Job\Models\JobPosting::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi offerta
            $table->string('title');
            $table->text('description');
            $table->string('employment_type'); // full-time, part-time, contract

            // Relazione categoria gerarchica
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('job_categories');

            // Location (con AddressItemEnum)
            AddressItemEnum::columns($table, withLegacy: true);

            // Dettagli
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();

            // Stato
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->date('published_at')->nullable();
            $table->date('expires_at')->nullable();

            $table->timestamps();
        });
    }
};
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [Job Module Architecture](/docs/architecture/job-module.md)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)
# NestedSet Migration Best Practices: DOCUMENTO LEGACY

> **ATTENZIONE**: Questo documento è **legacy**. Il progetto ha completato la migrazione
> da `kalnoy/nestedset` a `staudenmeir/laravel-adjacency-list` (marzo 2026).
>
> Il pacchetto `kalnoy/nestedset` è stato **rimosso** dal progetto.

## Documento Aggiornato

Per le best practices attuali sulle strutture ad albero, consultare:

- **[Adjacency List Migration: Filosofia Completa](../../Xot/docs/adjacency-list-migration.md)**
- **[Adjacency List Best Practices](../../Xot/docs/best-practices/adjacency-list-best-practices.md)**
- **[BaseTreeModel Documentation](../../Xot/docs/models/base-tree-model.md)**

## Regola Attuale

Per tutti i nuovi modelli ad albero:

```php
use Modules\Xot\Models\BaseTreeModel;

class MyTreeModel extends BaseTreeModel
{
    // Tutto il tree functionality è ereditato automaticamente
}
```

**NON usare** `NodeTrait`, `NestedSet::columns()`, o colonne `_lft`/`_rgt`.

## Cronologia

- **Pre-2025**: Progetto usava `kalnoy/nestedset`
- **2025**: Migrazione progressiva a `staudenmeir/laravel-adjacency-list`
- **2026-03**: Rimozione completa di `kalnoy/nestedset`

*Ultimo aggiornamento: marzo 2026*


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern: Module Job

Fonte `on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern"
issues: []
discussions: []
title: "On-Demand Pattern: Module Job"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern: Module **Job**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Job/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/INDEX.md      # Indice rules modulo-specifiche
    ├── skills/INDEX.md     # Indice skills modulo-specifiche
    ├── commands/INDEX.md   # Indici commands
    └── memories/INDEX.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c job` |
| Wiki locale | `Read ./laravel/Modules/Job/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Job/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="patterns-e2a72c06ee"></a>

## Job Module Architectural Patterns

Fonte `patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
qmd: "patterns"
issues: []
discussions: []
title: "Job Module Architectural Patterns"
category: "architecture"
owner: "Job"
status: "active"
updated: "2026-07-28"
~~~

</details>

# ⭐ Job Module Architectural Patterns

**Last updated:** 2026-07-28

---

## Overview

This document describes the core architectural patterns used in the Job module for building robust, scalable asynchronous processing systems.

---

## Pattern 1: QueueableAction

**Purpose:** Execute long-running operations asynchronously while keeping the request-response cycle fast.

### Structure

```php
<?php

namespace Modules\Job\Actions;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessLargeExportAction implements ShouldQueue
{
    use Dispatchable, SerializesModels;

    public function __construct(
        private int $datasetId,
        private string $format = 'csv'
    ) {}

    public function handle(): void
    {
        // Processing logic here
        $data = collect()->range(0, 10000)->map(fn($i) => $i * 2);
        // Write to storage, send notification, etc.
    }
}
```

### Implementation Checklist

- [ ] Implement `ShouldQueue` interface
- [ ] Use `Dispatchable` trait for `.dispatch()` method
- [ ] Serialize only essential data (IDs, not full models)
- [ ] Use `SerializesModels` for Eloquent models if needed
- [ ] Add timeout configuration in job's `$timeout` property
- [ ] Implement retry logic with `$maxExceptions`, `$tries`
- [ ] Add monitoring/logging for job start/completion

### Best Practices

1. **Serialize IDs, not objects:** Pass only identifiers; reload from database in `handle()`
2. **Set appropriate timeouts:** Long jobs should have explicit `$timeout` values
3. **Handle failures gracefully:** Use `failed()` method for exception handling
4. **Test synchronously first:** Test action logic without queue to isolate bugs

---

## Pattern 2: Retry Strategy

**Purpose:** Implement intelligent retry logic with exponential backoff and failure tracking.

### Basic Retry Configuration

```php
class SendNotificationAction implements ShouldQueue
{
    public $tries = 3;
    public $backoff = [10, 30, 60]; // 10s, 30s, 60s delays

    public function handle(): void
    {
        // Retry logic automatically applied by framework
    }

    public function failed(Throwable $exception): void
    {
        // Log failure, send alert, etc.
        \Log::error("Notification send failed: {$exception->getMessage()}");
    }
}
```

### Advanced Retry with Exponential Backoff

```php
class RetryableJobAction implements ShouldQueue
{
    public $tries = 5;

    public function backoff(): array
    {
        // Exponential backoff: 2, 4, 8, 16, 32 seconds
        return array_map(fn($i) => 2 ** $i, range(1, $this->tries));
    }

    public function retryUntil(): DateTime
    {
        return now()->addHours(4); // Stop retrying after 4 hours
    }
}
```

### Implementation Checklist

- [ ] Define `$tries` for maximum attempt count
- [ ] Set `$backoff` array or implement `backoff()` method
- [ ] Use `retryUntil()` to set absolute timeout
- [ ] Implement `failed()` for cleanup on exhaustion
- [ ] Log retry attempts with context
- [ ] Test retry behavior in test suite
- [ ] Monitor failed job dashboard in Horizon/Filament

### Best Practices

1. **Use exponential backoff:** Prevents overwhelming external services
2. **Set `retryUntil()`:** Prevents jobs stuck in retry loop indefinitely
3. **Idempotent operations:** Retries should be safe to repeat
4. **Graceful degradation:** Catch expected exceptions, let genuine errors bubble up

---

## Pattern 3: Batch Processing

**Purpose:** Process large datasets in chunks, tracking progress and handling partial failures.

### Batch Job Structure

```php
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;

class ProcessBatchDataAction
{
    public function execute(array $items): void
    {
        $jobs = collect($items)
            ->chunk(100) // Process 100 items per job
            ->map(fn($chunk) => new ProcessChunkAction($chunk->toArray()))
            ->toArray();

        $batch = Bus::batch($jobs)
            ->then(function (Batch $batch) {
                // Success: all jobs completed
                \Log::info("Batch {$batch->id} completed");
            })
            ->catch(function (Batch $batch, Throwable $e) {
                // Failure: at least one job failed
                \Log::error("Batch {$batch->id} failed: {$e->getMessage()}");
            })
            ->finally(function (Batch $batch) {
                // Cleanup: always runs
                \Log::info("Batch {$batch->id} cleanup");
            })
            ->dispatch();

        return $batch->id;
    }
}
```

### Implementation Checklist

- [ ] Split large datasets into chunks (~100-500 items per job)
- [ ] Create individual job classes for chunk processing
- [ ] Use `Bus::batch()` to group jobs
- [ ] Implement `->then()` for success callback
- [ ] Implement `->catch()` for failure handling
- [ ] Implement `->finally()` for cleanup
- [ ] Track batch progress in database
- [ ] Add progress indicator to UI

### Best Practices

1. **Chunk size:** Balance between DB queries and queue load (100-500 items typical)
2. **Progress tracking:** Store batch status in database for UI display
3. **Partial failures:** Use `catch()` to handle some jobs failing; don't fail entire batch
4. **Idempotency:** Chunk jobs must be safe to retry (use `firstOrCreate()` patterns)

---

## Pattern 4: Job Monitoring

**Purpose:** Track job execution status, performance metrics, and provide visibility via Filament UI.

### Monitoring Database Model

```php
namespace Modules\Job\Models;

use Illuminate\Database\Eloquent\Model;

class JobMonitor extends Model
{
    protected $fillable = ['job_id', 'class_name', 'status', 'attempts', 'started_at', 'completed_at'];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'failed' => 'Failed',
            default => 'Unknown'
        };
    }

    public function getDurationAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) return null;
        return $this->completed_at->diffInSeconds($this->started_at);
    }
}
```

### Filament Resource

```php
namespace Modules\Job\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobMonitorResource extends Resource
{
    protected static ?string $model = JobMonitor::class;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_id')->sortable(),
                Tables\Columns\TextColumn::make('class_name')->sortable(),
                Tables\Columns\BadgeColumn::make('status'),
                Tables\Columns\TextColumn::make('attempts'),
                Tables\Columns\TextColumn::make('duration')->label('Duration (s)'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed']),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
```

### Implementation Checklist

- [ ] Create `JobMonitor` model for tracking
- [ ] Log job start: record `job_id`, `class_name`, `started_at`
- [ ] Log job completion: update `status`, `completed_at`
- [ ] Log failures: increment `attempts`, record error message
- [ ] Create Filament Resource for dashboard visibility
- [ ] Add filters for status, date range, class name
- [ ] Implement bulk actions (retry, cancel)
- [ ] Add alerts for failed jobs

### Best Practices

1. **Automatic logging:** Hook into job lifecycle events (started, completed, failed)
2. **Dashboard visibility:** Make job status queryable and filterable
3. **Retention policy:** Archive old job records after 30-90 days
4. **Performance:** Index `status`, `class_name`, `created_at` columns

---

## Pattern 5: Failure Handling

**Purpose:** Implement comprehensive error handling with context, notifications, and recovery options.

### Failure Handler Action

```php
namespace Modules\Job\Actions;

use Exception;
use Illuminate\Queue\Events\JobFailed;

class HandleJobFailureAction
{
    public function handle(JobFailed $event): void
    {
        $job = $event->job;
        $payload = $job->payload();

        // 1. Log with full context
        \Log::error('Job failed', [
            'job_id' => $job->getJobId(),
            'queue' => $job->getQueue(),
            'attempt' => $job->attempts(),
            'exception' => $event->exception->getMessage(),
        ]);

        // 2. Update monitoring status
        JobMonitor::where('job_id', $job->getJobId())
            ->update(['status' => 'failed', 'error_message' => $event->exception->getMessage()]);

        // 3. Send notification if critical
        if ($this->isCritical($payload['displayName'])) {
            Notification::send(User::admins(), new JobFailedNotification($job, $event->exception));
        }

        // 4. Trigger recovery action
        if ($this->isRetryable($event->exception)) {
            $this->scheduleRetry($job);
        }
    }

    private function isRetryable(Exception $exception): bool
    {
        return !$exception instanceof UnretryableException;
    }

    private function scheduleRetry($job): void
    {
        // Implement custom retry logic
    }
}
```

### Implementation Checklist

- [ ] Implement `failed()` method in job class
- [ ] Log full context: job ID, queue, attempts, exception
- [ ] Update job monitoring with error state
- [ ] Send admin notifications for critical failures
- [ ] Implement retry decision logic (retryable vs. permanent failure)
- [ ] Store error messages for investigation
- [ ] Create recovery/manual retry workflows
- [ ] Test failure scenarios in test suite

### Best Practices

1. **Log comprehensively:** Include exception stack trace, input data, system state
2. **Distinguish failure types:** Transient (retry) vs. permanent (alert)
3. **Notify strategically:** Not every failure needs a notification; set severity levels
4. **Provide recovery options:** Allow manual retry from UI with new parameters if needed
5. **Clean up gracefully:** Finalize partial state even on failure (rollback, cleanup)

---

## Anti-Patterns to Avoid

### Anti-Pattern 1: Passing Large Objects to Queued Jobs

**WRONG:**
```php
// DON'T: Serializing entire user object
ProcessUserDataAction::dispatch(Auth::user());

// DO: Pass only the ID
ProcessUserDataAction::dispatch(Auth::id());
```

**Why:** Large object serialization wastes queue storage and deserialization is slow. IDs are cheap; reload from database.

---

### Anti-Pattern 2: No Timeout Configuration

**WRONG:**
```php
class LongRunningAction implements ShouldQueue
{
    // No $timeout set: job may timeout unpredictably
}
```

**DO:**
```php
class LongRunningAction implements ShouldQueue
{
    public $timeout = 3600; // 1 hour explicit timeout
}
```

**Why:** Without explicit timeout, jobs depend on queue worker configuration; explicit values prevent surprises.

---

### Anti-Pattern 3: Ignoring Idempotency

**WRONG:**
```php
class SendInvoiceEmailAction implements ShouldQueue
{
    public $tries = 3;

    public function handle(Invoice $invoice): void
    {
        // If retried, sends duplicate emails!
        Mail::send(new InvoiceEmail($invoice));
    }
}
```

**DO:**
```php
public function handle(Invoice $invoice): void
{
    // Only send if not already sent
    if ($invoice->email_sent_at) return;

    Mail::send(new InvoiceEmail($invoice));
    $invoice->update(['email_sent_at' => now()]);
}
```

**Why:** Retries can execute the same side effect multiple times. Use idempotency keys or state flags.

---

## Summary

| Pattern | Use When | Key Benefit |
|---------|----------|------------|
| **QueueableAction** | Any async task | Fast request-response |
| **Retry Strategy** | API calls, external services | Handles transient failures |
| **Batch Processing** | Large datasets (100+ items) | Prevents memory overload |
| **Job Monitoring** | Need operational visibility | Dashboard, debugging, SLA tracking |
| **Failure Handling** | Errors are expected | Robust recovery, alerting |

---

## References

- [Laravel Queues Documentation](https://laravel.com/docs/queues)
- [Queue Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Troubleshooting Guide](raccolta-diagnostica.md#job-module-troubleshooting-guide-6ad8bc9048)
- [Job Monitor Filament Resource](./COMPONENTS.md#filament-resources)

---

**Document:** PATTERNS.md
**Version:** 1.0
**Status:** Active (2026-07-28)


<a id="queueable-action-d94ec82963"></a>

## queueable action

Fonte `queueable-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "queueable action"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "queueable action"
issues: []
discussions: []
status: draft
~~~

</details>

# Standard <nome progetto>: spatie/laravel-queueable-action

In tutto il progetto <nome progetto>, **NON si utilizzano Service class custom**. La business logic asincrona e le azioni riutilizzabili sono gestite SEMPRE tramite [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action).

## Vantaggi rispetto ai Service

- Azioni invocabili sia sincrone che asincrone
- Testabilità e riuso
- Dispatch asincrono semplice
- Chiarezza architetturale

## Pattern di utilizzo

```php
use Spatie\QueueableAction\QueueableAction;

class SendWelcomeEmailAction
{
    use QueueableAction;
    public function execute(User $user): void
    {
        // logica
    }
}
// Sincrono
(new SendWelcomeEmailAction())->execute($user);
// Asincrono
(new SendWelcomeEmailAction())->dispatch($user);
```

## Collegamenti

- [Documentazione ufficiale](https://github.com/spatie/laravel-queueable-action)
- [README Notify](../../../../Notify/docs/README.md)


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions: Job Module

Fonte `queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "queueable actions"
issues: []
discussions: []
title: "Queueable Actions: Job Module"
type: concept
created: 2026-07-12
updated: 2026-07-12
confidence: high
tags: [queueable-action, spatie, architecture, laraxot, job]
related:
  - Modules/Xot/docs/queueable-actions.md
status: draft
~~~

</details>

# Queueable Actions: Job Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern: no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Job --no-progress
vendor/bin/pint Modules/Job/app/Actions
```


<a id="typed-model-properties-over-raw-attributes-b0e7ceb9c8"></a>

## Proprietà tipizzate invece di $this- attributes ...

Fonte `typed-model-properties-over-raw-attributes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Proprietà tipizzate invece di $this->attributes[...]"
module: "Job"
type: rule
status: approved
tags: [job, phpstan, eloquent, casts, mixed]
created: 2026-08-18
updated: 2026-08-18
qmd: "cast mixed to int JobBatch attributes casts proprieta tipizzate phpstan max eloquent"
related:
  - "../../Xot/docs/cast-actions.md"
  - "../../Xot/docs/safe-casting-actions.md"
~~~

</details>

# Proprietà tipizzate invece di `$this->attributes[...]`

> `(int) ($this->attributes['total_jobs'] ?? 0)` produce `cast.int: Cannot cast mixed to
> int` a livello max. Il cast non è la causa: la causa è aver bypassato il sistema di
> cast di Eloquent, che sul model era già configurato correttamente.

## Il caso `JobBatch`

`JobBatch` dichiarava già entrambe le cose necessarie:

```php
/** @property int $total_jobs */          // docblock del model
'total_jobs' => 'integer',                 // casts()
```

Il codice però leggeva `$this->attributes['total_jobs']`, cioè l'array grezzo degli
attributi: valore **non castato** e tipizzato `mixed`. Da lì il `(int)` diventava
obbligatorio, e a livello max `(int) mixed` è un errore.

| Prima | Dopo |
|---|---|
| `(int) ($this->attributes['total_jobs'] ?? 0)` | `$this->total_jobs` |
| `(int) ($this->attributes['pending_jobs'] ?? 0)` | `$this->pending_jobs` |
| `(int) ($this->attributes['failed_jobs'] ?? 0)` | `$this->failed_jobs` |

Il comportamento a runtime non cambia: su un model senza quell'attributo la proprietà
vale `null` e l'aritmetica PHP la tratta come `0`, esattamente come faceva `?? 0`.
L'operatore vede conteggi batch corretti: non è un esercizio PHPStan.

## Regola

1. Leggi il valore dalla **proprietà**, non da `$this->attributes[...]`. Il docblock
   `@property` e `casts()` esistono per questo.
2. `mixed` è l'ultima spiaggia. Prima di dichiararlo o di passarci attraverso, chiediti
   da dove nasce il valore: quasi sempre c'è un tipo più stretto già disponibile a monte.
3. Solo se il valore è davvero non tipizzabile alla fonte (stato di una colonna Filament,
   JSON esterno, argomenti arbitrari) usa le Action di cast del modulo Xot -
   `SafeStringCastAction`, `SafeIntCastAction`: invece di un cast inline.
4. Non aggiungere `@var` o `assert()` per zittire l'analizzatore: sposta il tipo dove il
   valore nasce.

In `ScheduleArguments::formatArrayTags()` convivono i due casi. La chiave è già
`int|string` e non va fatta passare da un'Action che accetta `mixed`; il valore arriva da
`TextColumn::getState()` ed è genuinamente non tipizzato:

```php
return (string) $key.'='.SafeStringCastAction::cast($value);
//     ^ tipo già noto        ^ mixed reale, ultima spiaggia
```

## Verifica

```bash
cd laravel && php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Job
```

## Riferimenti

- [Azioni di cast sicure (Xot)](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#cast-actions-52caf0fb58)
- [Story 5.7: PHPStan Modules green](../../Xot/docs/stories/5.7.phpstan-modules-green.story.md)


<a id="architecture-rules-4d0dbdfda3"></a>

## architecture rules

Fonte `wiki/architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: architecture-rules
canonical: ../../../Themes/docs/shared-components/architecture-rules-Modules.md
title: "architecture rules"
type: note
updated: 2026-10-08
tags: [docs, job, wiki]
qmd: "architecture rules job"
status: superseded
superseded_by: ../architecture-rules.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/architecture-rules-Modules.md
