# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/README.md`

---
title: "Job - documentazione del modulo (docs)"
type: documentation
module: Job
tags: [module, documentation]
created: 2026-06-05
updated: 2026-10-07
qmd: "README"
issues: []
discussions: []
related:
  - "../README.md"
  - "./00-index.md"
  - "./stories/02.Job-merge-conflict-resolution.story.md"
  - "./stories/02.job-merge-conflict-resolution.story.md"
---

# Job docs

Cartella `docs/` del modulo Job: documentazione a livello modulo. Per la panoramica
del modulo vedi il [README del modulo](../README.md); per la navigazione vedi
l'[indice](00-index.md).

## Panoramica

Il modulo **Job** gestisce i job asincroni, le code di elaborazione e lo scheduler
di task persistiti su database (connessione dedicata `job`).

## Funzionalita'

- Gestione code e job (tabella `jobs`), job in attesa
- Retry e gestione dei job falliti (`failed_jobs`)
- Batch (`job_batches`) e monitoraggio esecuzioni (`JobManager`)
- Scheduler su DB (`Schedule`, `ScheduleHistory`, `Task`)
- Import/Export Filament (`Import`, `Export`, `FailedImportRow`)

## Modelli principali

Namespace `Modules\Job\Models`:

```php
Job::class          // tabella jobs
JobsWaiting::class  // vista sulla stessa tabella jobs (job in attesa)
FailedJob::class
JobBatch::class
JobManager::class   // tracciamento esecuzioni
Schedule::class     // + ScheduleHistory, Task, Result, Frequency
Import::class       // + Export, FailedImportRow
```

## Servizi e Actions

La logica di business nuova vive in Spatie Queueable Actions (`app/Actions/**`,
metodo `execute()`). Nessun `app/Services/` nel modulo dal 2026-12-23 (#1286:
`ScheduleService` e i duplicati flat rimossi; vedi story [job-services-to-actions](product-stories-01.md)).
Le classi `JobDispatcher` e `QueueManager`, citate in una versione precedente di
questo file, non esistono nel modulo.

## Collegamenti

- [Architettura](./architecture.md)
- [Inventario Livewire e widget Filament](domain-07.md#livewire-inventory-2296922195)
- [Xot base](../../Xot/docs/README.md)
- [Notify](../../Notify/docs/readme.md) per le notifiche di fallimento job
- [Activity](../../Activity/docs/README.md) per il log di esecuzione

## Stories

- [02 Job - risoluzione marker di merge (2026-10)](stories/0002-job-merge-conflict-resolution.story.md)
- [2026-10-06 PHPStan cleanup - Job](./stories/2026-10-06-phpstan-cleanup-job.story.md) | [dev](./stories/2026-10-06-phpstan-cleanup-job.dev.md)

## Stato dell'organizzazione della cartella

Upstream (`laraxot/dev`) dichiara che `docs/wiki/` e `build_local/` sono stati
rimossi e che il contenuto di `_archive` e' in `docs-archive-2026/` alla radice del
modulo. Verificato il 2026-10-07: `docs/wiki/` e `docs/build_local/` esistono ancora,
`docs-archive-2026/` non esiste nel modulo. La pulizia non e' stata applicata in
questo repo e non e' oggetto della story di merge.


---

## Fonte: `docs/digests/overflow-history.md`

---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 10 file oltre target 100.

### `stories/0017-continuation.story.md` — Job Module — Continuation Task

# Job Module — Continuation Task

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0018-docs-index-audit.story.md` — Docs index audit — modulo Job

# Docs index audit — modulo Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0019-job-module-bmad-setup.story.md` — Job Module BMAD Setup

# Job Module BMAD Setup

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0020-job-services-to-actions.story.md` — JOB — Services → Actions

# JOB — Services → Actions

## Context and Problem Statement

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()` — non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome


### `stories/0021-lang-files-pipe-corruption-job.story.md` — Story: file di lingua Job corrotti da una pipe prima di ogni carattere

# Story: file di lingua Job corrotti da una pipe prima di ogni carattere

## Context and Problem Statement

Stesso motivo di Activity: senza `<?php` contiguo, PHP tratta il file come testo
inline, non come codice — `php -l` dice "No syntax errors" a vuoto, non perche' il file
sia un array valido.

### File e conteggio chiavi verificato

| file | chiavi top-level |
|---|---:|
| `jobs_waiting.php` | 1 |
| `job_manager.php` | 2 |
| `edit_failed_import_row.php` | 1 |
| `import.php` | 2 |
| `failed_job.php` | 1 |
| `job_batch.php` | 2 |
| `job.php` | 10 |
| `failed_import_row.php` | 1 |

### `stories/0022-phpstan-cleanup-job.story.md` — [STORY] PHPStan cleanup — Job

# [STORY] PHPStan cleanup — Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0023-phpstan-merge-bootstrap.story.md` — PHPStan merge bootstrap — Job

# PHPStan merge bootstrap — Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0024-placeholder-translations-cleanup.story.md` — Via le traduzioni segnaposto dai file di lingua

# Via le traduzioni segnaposto dai file di lingua

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0025-services-to-actions-job.story.md` — Services -> Actions nel modulo Job

# Services -> Actions nel modulo Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0026-story-504-phpinsights-charset-fix.story.md` — STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

# STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


---

## Fonte: `docs/ecc/00-index.md`

---
title: "ECC — indice operativo Job"
type: index
status: in-progress
updated: 2026-11-16
module: Job
qmd: "ECC indice Job stato controlli verification gates PHPStan Pest security"
---

# ECC — modulo Job

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato | ../bmad/audits/job-audit.md |
| PHPStan | 0 su tree Modules (2026-11-16) | comando in audit |
| Pest | pending | ambiente testing |
| Security review | pending | story figlie P0/P1 |
| Docs pack | aggiornato | questo indice + audit ECC |
| Inventario statico | verificato (2026-11-16) | [audit profondo](../bmad/audits/job-audit.md) |
| PHPStan `Modules/Job` | **0 errori**; 0 anche sul tree `Modules` (2026-11-16) | comando in audit |
| Pest | parziale: 17 pass (`JobStatusAuthorizationTest`), suite completa non eseguita | [audit § Gate](../bmad/audits/job-audit.md#gate) |
| Security review | **aperta** — 2 P0, 2 P1 alla baseline; P0-1 (policy create) chiuso da E1 ([story](product-stories-01.md), in review) | [finding](../bmad/audits/job-audit.md#finding) |
| Docs pack | aggiornato (gap-fill) | [audit](../bmad/audit.md), [epics](../bmad/epics.md), [architecture](domain-07.md#architecture-93fb08bfac) |

Dettaglio: [job-ecc-audit.md](domain-01.md)


---

## Fonte: `docs/ecc/job-ecc-audit.md`

---
title: "ECC audit operativo — Job"
type: ecc-audit
status: review
updated: 2026-11-16
module: Job
qmd: "ECC audit Job verification security testing laravel checklist security-review clean-code verification-loop inventario misurato finding scheduler policy"
related:
  - ./00-index.md
  - ../bmad/audits/job-audit.md
  - ../bmad/audit.md
---

# ECC audit operativo — Job

## Contratto PTVX

ECC non sostituisce AGENTS.md/BMAD. Ogni finding: story BMAD, lock, fix causa,
PHPStan + Pest, aggiornamento docs/QMD.

## Checklist

- [ ] `clean-code`: DRY/KISS, Actions su Services, niente wrapper inutili
- [ ] `security-review`: policy, mass assignment, export, log, privacy, tenant
- [ ] `laravel-verification`: route, config, migration additive, container
- [ ] `verification-loop`: PHPStan level max + Pest mirato
- [ ] `tdd-workflow`: regressione sui finding P0
- [ ] `documentation-sync`: story + indici + qmd
- [ ] `context-engineering`: QMD/graphify prima; registrare il perché dopo

## Input misurato (2026-11-16)
ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa,
PHPStan + Pest, aggiornamento docs/QMD. Dettaglio: [audit profondo](../bmad/audits/job-audit.md).

## Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **aperto** | Service morto e duplicati flat rimossi il 2026-12-23 (#1286); restano junk `.aaa`/`.pid`/`.backup`, `Config/` vs `config/` |
| `security-review` | **P0-1 chiuso; resta P0-2 + P1** | E1: deny-default + JobResource senza create; Livewire Status allowlist; scheduler D-2 e widget guard aperti |
| `laravel-verification` | **aperto** | scheduler non cablato (`JobServiceProvider.php:38,48-66`); `ExecuteTaskAction.php:18` stub |
| `verification-loop` | PHPStan: 0 errori — Pest: parziale (17 pass su `JobStatusAuthorizationTest`) | |
| `tdd-workflow` | **aperto** | 0 `Livewire::test`; `migrate:fresh` non mockato in `ScheduleStatusWidgetTest.php:14` |
| `documentation-sync` | **fatto in questo giro** | gap-fill purpose/architecture/decision-log/epics/brainstorming; 101/625 `.md` senza frontmatter |
| `context-engineering` | ok | story 12.1 riaperta dal decision-log (D-4) |

## Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 176 |
| test | 84 |
| resources | 9 |
| actions | 16 |
| services | 1 |
| policies (files approx) | 32 |

## Gate osservati

- PHPStan `Modules` (2026-11-16): 0 errori
- Pest: pending (ambiente testing)

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- migrate:fresh / RefreshDatabase / --force
- docs con date nel nome file
- comportamento o screenshot inventati
| test PHP / `*Test.php` / casi Pest | 55 / 49 / 369 |
| Models / Policy / Resource | 17 / 16 / 9 |
| Pagine standalone / pagine Resource / Widget | 4 / 26 / 8 |
| Actions / Services | 16 / 1 |
| Migration | 14 |
| Lang IT | 57 |
| `return true` in Policy | 5 (2 `before()`, 3 `create()`) |
| Marker conflitto | 0 |

## Gate osservati

- PHPStan `Modules/Job` (`--no-progress`): **0 errori**.
- Pest `Modules/Job/tests` su scratch DB: **parziale** — `JobStatusAuthorizationTest` 17 pass; suite completa non eseguita per carico macchina.

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- `migrate:fresh` / `RefreshDatabase` / `--force`
- docs con date nel nome file
- comportamento o screenshot inventati

### Stato misurato

`migrate:fresh` in produzione/CI: 0; in test: 6 occorrenze, 5 negative con mock, **1 non mockata** (P1-3). `RefreshDatabase`: 0. Baseline/`@phpstan-ignore`: 0. `dd()`: 1 (legacy).

## Riferimenti

- [00-index](domain-01.md)
- [BMAD audit](../bmad/audit.md)


---

## Fonte: `docs/headroom/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Job

[![Module](https://img.shields.io/badge/Module-Job-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Modulo** `Job` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Job Module Documentation

## Overview
The Job module provides comprehensive job queue management and background processing capabilities for the Laraxot system. It extends Laravel's queue system with enhanced features for job monitoring, scheduling, and distributed processing.

## Key Features
- **Job Management**: Create, schedule, and monitor background jobs
- **Queue Monitoring**: Real-time queue status and performance metrics
- **Job Scheduling**: Advanced job scheduling with cron-like expressions
- **Distributed Processing**: Scale job processing across multiple servers
- **Failure Handling**: Automatic retry mechanisms and failure notifications
- **Priority Queues**: Job prioritization and resource allocation

## Architecture
The module follows the Laraxot architecture principles:
- Extends Xot base classes
- Uses Filament for admin interface
- Implements proper service providers
- Follows DRY/KISS principles

## Core Components

### Models
- `Job` - Job queue representation
- `JobBatch` - Batch job processing
- `FailedJob` - Failed job tracking and management
- `JobSchedule` - Scheduled job definitions

### Resources
- `JobResource` - Job management interface
- `FailedJobResource` - Failed job management resource
- `JobBatchResource` - Batch job management
- `JobScheduleResource` - Scheduled job management

### Services
- `JobService` - Core job management operations
- `JobScheduler` - Job scheduling functionality
- `JobMonitor` - Job monitoring and metrics
- `JobDispatcher` - Job dispatching and routing
- `FailureHandler` - Job failure handling and recovery

## Implementation Guide

### Creating Jobs
```php
// Create a basic job
class ProcessUserData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function handle()
    {
        // Process user data
        $user = User::find($this->userId);
        // Perform operations
    }
}

// Dispatch the job
ProcessUserData::dispatch($userId);

// Dispatch with delay
ProcessUserData::dispatch($userId)->delay(now()->addMinutes(10));

// Dispatch on specific queue
ProcessUserData::dispatch($userId)->onQueue('processing');
```

### Job Batching
```php
// Create a batch job
$batch = Bus::batch([
    new ImportCsv(1),
    new ImportCsv(2),
    new ImportCsv(3),
])->then(function (Batch $batch) {
    // All jobs completed successfully
    event(new ImportCompleted($batch));
})->catch(function (Batch $batch, Throwable $e) {
    // First batch job failure detected
    event(new ImportFailed($batch, $e));
})->finally(function (Batch $batch) {
    // The batch has finished executing
    event(new ImportFinished($batch));
})->dispatch();

// Add jobs to existing batch
$batch->add([
    new ImportCsv(4),
    new ImportCsv(5),
]);
```

### Job Scheduling
```php
// Schedule jobs using cron expressions
$scheduler = app(JobScheduler::class);

// Schedule daily at midnight
$scheduler->schedule('App\Jobs\DailyReport', '0 0 * * *');

// Schedule weekly on Mondays at 2 AM
$scheduler->schedule('App\Jobs\WeeklyCleanup', '0 2 * * 1');

// Schedule with parameters
$scheduler->schedule('App\Jobs\ProcessData', '0 */6 * * *', [
    'priority' => 'high',
    'timeout' => 3600
]);
```

## Queue Management

### Queue Configuration
```php
// config/queue.php
return [
    'default' => env('QUEUE_CONNECTION', 'redis'),

    'connections' => [
        'sync' => [
            'driver' => 'sync',
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => 90,
            'block_for' => null,
        ],

        'database' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
        ],
    ],

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
```

### Queue Monitoring
```php
// Monitor queue status
$jobMonitor = app(JobMonitor::class);

// Get queue statistics
$stats = $jobMonitor->getQueueStats();

// Get failed jobs count
$failedCount = $jobMonitor->getFailedJobsCount();

// Get pending jobs count
$pendingCount = $jobMonitor->getPendingJobsCount();

// Get average processing time
$avgTime = $jobMonitor->getAverageProcessingTime();
```

## Advanced Features

### Job Prioritization
1. **Queue Priority**: Different queues for different priorities
2. **Job Weight**: Assign weights to jobs for processing order
3. **Resource Allocation**: Allocate resources based on job priority
4. **Deadline Management**: Jobs with deadlines get priority

### Failure Handling
- **Automatic Retry**: Configurable retry attempts with exponential backoff
- **Failure Notifications**: Alert administrators of job failures
- **Dead Letter Queues**: Move repeatedly failing jobs to separate queues
- **Root Cause Analysis**: Analyze failure patterns and causes

### Distributed Processing
- **Horizontal Scaling**: Scale job workers across multiple servers
- **Load Balancing**: Distribute jobs evenly across workers
- **Worker Health Monitoring**: Monitor worker status and performance
- **Graceful Shutdown**: Handle worker shutdown gracefully

## Performance Optimization
1. **Batch Processing**: Process multiple items in single jobs
2. **Memory Management**: Efficient memory usage in long-running jobs
3. **Database Connections**: Manage database connections properly
4. **Caching**: Cache frequently accessed data
5. **Concurrency Control**: Control concurrent job execution

## Best Practices
1. **Job Size**: Keep jobs small and focused
2. **Idempotency**: Make jobs idempotent when possible
3. **Error Handling**: Implement proper error handling and logging
4. **Timeout Management**: Set appropriate timeout values
5. **Resource Cleanup**: Clean up resources after job completion
6. **Monitoring**: Monitor job performance and failure rates

## Related Modules
- [Xot Module](../../Xot/docs/README.md) - Core base classes
- [Activity Module](../../Activity/docs/index.md) - Activity logging
- [Notify Module](../../Notify/docs/index.md) - Notification system
- [User Module](../../User/docs/README.md) - User authentication and management

## Troubleshooting
Common issues and solutions:
- Jobs stuck in queue
- Memory exhaustion in long-running jobs
- Database connection issues
- Retry loop problems
- Worker process crashes

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`analysis/`](analysis/) | 2 |
| [`bmad/`](product-stories-01.md) | 33 |
| `components/` | 1 |
| `concepts/` | 1 |
| [`ecc/`](ecc/) | 2 |
| `epics/` | 1 |
| `investigation/` | 1 |
| `legacy/` | 10 |
| [`llm-wiki/`](domain-01.md) | 4 |
| `packages/` | 4 |
| `performance/` | 1 |
| `providers/` | 1 |
| [`roadmap/`](product-stories-01.md) | 27 |
| [`stories/`](stories/) | 29 |
| `tasks/` | 4 |
| [`wiki/`](domain-01.md) | 54 |
Elenco aggiornato al cleanup docs (issue #65): ogni cartella di `docs/` con il numero di file `.md` (2026-11-26: 99 file totali, tetto 100).

| Cartella | File .md |
|---|---|
| radice | 2 |
| [`adr/`](adr/) | 6 |
| [`bmad/`](bmad/) | 2 (+3 in `stories/`) |
| [`contracts/`](contracts/) | 20 |
| [`digests/`](digests/) | 6 |
| [`ecc/`](ecc/) | 2 |
| [`graphify/`](graphify/), [`headroom/`](headroom/) | 1 + 1 |
| [`manuals/`](manuals/) | 1 |
| [`roadmap/`](roadmap/) | 2 |
| [`stories/`](stories/) | 13 |
| [`wiki/`](wiki/) | 12 (+28 nelle sotto-cartelle) |


---

## Fonte: `docs/llm-wiki/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Job Module Wiki Index

> **Module**: Job
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

_No troubleshooting pages created yet_

---

## Statistics

- **Total Pages**: 0
- **Last Ingestion**: None yet
- **Last Lint**: None yet

## Project Wiki Cross-References

### Related Project Concepts

- [Laraxot Architecture](../../docs/wiki/concepts/laraxot-architecture.md)
- [Actions Over Services](../../docs/wiki/concepts/0017-actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_Job provides specific functionality for the Laraxot ecosystem._

See [project wiki](../../docs/wiki/index.md) for cross-module integration.


---

## Fonte: `docs/llm-wiki/log.md`

---
title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
---

# Job Activity Log

> **Module**: Job
> **Purpose**: Append-only chronological record of wiki activity
> **Created**: 2026-04-15

---

title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
## [2026-04-15] maintenance | Initial wiki setup
- Created: llm-wiki/ directory structure
- Created: agents.md (agent instructions)
- Created: index.md (content catalog)
- Created: log.md (this file)
- Directories initialized:
  - raw/{decisions,patterns,troubleshooting,articles}
  - concepts/, entities/, sources/, comparisons/
  - decisions/, troubleshooting/, _archive/, _templates/
- Commit: docs: initialize Job module wiki

---

_Log entries appended chronologically below_


---

## Fonte: `docs/wiki/README.md`

---
title: "LLM Wiki (module)"
type: note
qmd: "wiki"
---
# LLM Wiki (module)

[![Module](https://img.shields.io/badge/Module-LLM Wiki (module)-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

**Modulo** `Job` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/actions.md`

---
title: "Job Module — QueueableActions Architecture (Consolidated)"
type: guide
tags: [actions, architecture, queueable]
created: 2026-07-21
updated: 2026-07-21
qmd: "actions queueableactions architecture consolidated"
---

# Job Module — QueueableActions Architecture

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
- Ensures cache consistency after mutations

**Signature:**
```php
public function execute(): void
```

## Configuration

**Oggi queste chiavi non esistono**: `config/config.php` e' vuoto, `job::model` e `job::cache.*` valgono `null` e le due Action falliscono.
Nessuno le chiama (`ScheduleObserver` non e' registrato). Valori che servirebbero:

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

### `schedule:clear-cache` e' di Laravel

Il modulo aveva un comando con lo stesso nome che copriva quello di Laravel (sblocca i task fermi in `withoutOverlapping()`) e andava
sempre in errore. E' stato tolto. Gate: `tests/Unit/Console/ScheduleClearCacheIsLaravelTest.php`.

## Design Principles

1. **Separation of concerns** — Cache logic isolated from Observer/Command
2. **Reusability** — Use same action across multiple call sites
3. **Testability** — Call `execute()` directly without mocking container
4. **Queueability** — Inherit `dispatch()` for free via QueueableAction trait
5. **Composition** — Actions call other actions without constructor DI bloat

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
3. Update `docs/actions.md` with new action documentation

## Related Documentation

- **Pattern docs:** `bashscripts/ai/wiki/patterns/patterns.md#services-support-to-actions-migration-pattern`
- **Coordination hub:** `docs/chat/services-support-to-actions-refactoring-coordination.md`
- **Spatie library:** https://github.com/spatie/laravel-queueable-action

---

**Consolidation Date:** 2026-07-21  
**Status:** ✅ Complete  
**Namespace Standard:** `Modules\Job\Actions\*` (unified)


---

## Fonte: `docs/wiki/agent-confidence-discipline.md`

---
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "152"
qmd: "agent confidence discipline disciplina agenti massimizzare"
---

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.

---

## Fonte: `docs/wiki/concepts/claude-audit-static.md`

---
title: "claude-audit static — modulo Job"
type: concept
module: Job
tags: [job, quality, claude-audit, testing]
created: 2026-07-09
updated: 2026-07-09
qmd: "Job claude-audit static 80 score lang split job_meta"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../../bashscripts/tools/run-claude-audit-module-static.sh
  - ../../../../../../bashscripts/tools/claude-audit-module-static-boost.sh
---

# claude-audit static (Job)

## Comandi

```bash
bash bashscripts/tools/claude-audit-module-static-boost.sh Job
cd laravel && npx claude-audit --static Modules/Job/ --output json --output-dir Modules/Job/.claude-audit --max-files 8000 --quiet
```

## Fix applicati (2026-07-09)

| Area | Intervento |
|------|------------|
| `lang/it/job.php` | Merge sottofile: `job_core.php`, `job_fields.php`, `job_actions.php` |
| `lang/it/job_meta.php` | Solo pages/widgets/navigation; rimosso duplicato corrotto |
| Livewire | Rimosso codice commentato con nesting profondo in `GetTaskCommandsAction` / `Schedule/Crud` |
| Boost | bridge `audit-coverage/tests/` + comment ratio su lang |

## Target

**80/100**, **0 finding**. Report: `Modules/Job/.claude-audit/audit-report.html`.


---

## Fonte: `docs/wiki/concepts/composer-root-minimal-nwidart.md`

---
title: "Composer root minimale — modulo Job"
type: concept
tags: [composer, job, nwidart, merge-plugin]
created: 2026-06-29
updated: 2026-06-29
qmd: "Job composer dependencies root minimal nwidart merge-plugin"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/214"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/215"
related:
  - ../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
  - ../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md
  - ../../composer.json
---

# Job e composer root minimale

## Regola

Dipendenze del dominio **Job** in `Modules/Job/composer.json`. Il root `laravel/composer.json` resta skeleton come [base_fixcity_fila5](https://github.com/laraxot/base_fixcity_fila5/blob/dev/laravel/composer.json).




## Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)


---

## Fonte: `docs/wiki/concepts/duplicate-method-bodies.md`

---
issues: []
discussions: []
title: "corpi metodo duplicati — Job"
type: analysis
module: Job
tags: [dry, duplication, census, refactoring, job]
created: 2026-07-22
updated: 2026-07-22
qmd: "duplicate method bodies Job identical hash DRY"

related:
  - ../../../../../../docs/wiki/duplicate-method-bodies-census.md
  - ./method-name-homonyms.md
---

# Corpi metodo duplicati — Job

> **37** gruppi con corpo identico coinvolgono Job (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](domain-01.md); qui solo corpi **identici**.

## Riepilogo (solo Job)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 17 | 1092 |
| `B_business_duplicate` | 8 | 104 |
| `C_cross_name` | 5 | 94 |
| `S_trivial_stub` | 7 | 19835 |

## Dettaglio

### B — Business logic con corpo identico (consolidare: 1 owner)

#### `beginStream` — 2 classi · 56 righe · ~56 righe duplicate

- `Job` · `ClockWidget::beginStream` · `Modules/Job/app/Filament/Widgets/ClockWidget.php:55`
- `Job` · `QueueListenWidget::beginStream` · `Modules/Job/app/Filament/Widgets/QueueListenWidget.php:55`

#### `doWrite` — 2 classi · 13 righe · ~13 righe duplicate

- `Job` · `ClockWidget::doWrite` · `Modules/Job/app/Filament/Widgets/ClockWidget.php:66`
- `Job` · `QueueListenWidget::doWrite` · `Modules/Job/app/Filament/Widgets/QueueListenWidget.php:66`

#### `getFromCache` — 2 classi · 10 righe · ~10 righe duplicate

- `Job` · `GetActiveSchedulesAction::getFromCache` · `Modules/Job/app/Actions/GetActiveSchedulesAction.php:43`
- `Job` · `ScheduleService::getFromCache` · `Modules/Job/app/Services/ScheduleService.php:48`

#### `task` — 3 classi · 3 righe · ~6 righe duplicate

- `Job` · `Frequency::task` · `Modules/Job/app/Models/Frequency.php:62`
- `Job` · `Result::task` · `Modules/Job/app/Models/Result.php:57`
- `Job` · `TaskComment::task` · `Modules/Job/app/Models/TaskComment.php:43`

#### `onValidationError` — 2 classi · 6 righe · ~6 righe duplicate

- `Job` · `CreateSchedule::onValidationError` · `Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php:48`
- `Job` · `EditSchedule::onValidationError` · `Modules/Job/app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php:37`

#### `withValue` — 2 classi · 5 righe · ~5 righe duplicate

- `Job` · `ScheduleArguments::withValue` · `Modules/Job/app/Filament/Columns/ScheduleArguments.php:19`
- `Job` · `ScheduleOptions::withValue` · `Modules/Job/app/Filament/Columns/ScheduleOptions.php:13`
- `Job` · `ScheduleArguments::withValue` · `Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php:19`
- `Job` · `ScheduleOptions::withValue` · `Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php:14`

#### `getWidgets` — 2 classi · 5 righe · ~5 righe duplicate

- `Job` · `JobManagerResource::getWidgets` · `Modules/Job/app/Filament/Resources/JobManagerResource.php:58`
- `Job` · `JobResource::getWidgets` · `Modules/Job/app/Filament/Resources/JobResource.php:45`

#### `user` — 2 classi · 3 righe · ~3 righe duplicate

- `Job` · `TaskComment::user` · `Modules/Job/app/Models/TaskComment.php:51`
- `User` · `TeamPermission::user` · `Modules/User/app/Models/TeamPermission.php:82`

### C — Corpo identico, nomi diversi (copy-paste con rename)

#### `getHeaderActions` / `getTableActions` — 9 classi · 6 righe · ~48 righe duplicate

- `Job` · `ListJobs::getTableActions` · `Modules/Job/app/Filament/Resources/JobResource/Pages/ListJobs.php:70`
- `Job` · `JobsTable::getTableActions` · `Modules/Job/app/Filament/Resources/JobResource/Tables/JobsTable.php:43`
- `Incentivi` · `EditEmployee::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/EmployeeResource/Pages/EditEmployee.php:16`
- `IndennitaCondizioniLavoro` · `EditUpload::getHeaderActions` · `Modules/IndennitaCondizioniLavoro/app/Filament/Resources/UploadResource/Pages/EditUpload.php:16`
- `User` · `EditSocialProvider::getHeaderActions` · `Modules/User/app/Filament/Clusters/Socialite/Resources/SocialProviderResource/Pages/EditSocialProvider.php:16`
- `User` · `EditRole::getHeaderActions` · `Modules/User/app/Filament/Resources/RoleResource/Pages/EditRole.php:43`
- … +4 occorrenze

#### `getHeaderActions` / `getTableHeaderActions` — 2 classi · 23 righe · ~23 righe duplicate

- `Job` · `ListFailedJobs::getHeaderActions` · `Modules/Job/app/Filament/Resources/FailedJobResource/Pages/ListFailedJobs.php:51`
- `Job` · `FailedJobsTable::getTableHeaderActions` · `Modules/Job/app/Filament/Resources/FailedJobResource/Tables/FailedJobsTable.php:33`

#### `getHeaderWidgets` / `getWidgets` — 3 classi · 5 righe · ~10 righe duplicate

- `Job` · `JobsWaitingResource::getWidgets` · `Modules/Job/app/Filament/Resources/JobsWaitingResource.php:41`
- `Job` · `ListJobsWaiting::getHeaderWidgets` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php:21`
- `Job` · `ListJobsWaitings::getHeaderWidgets` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php:25`

#### `execute` / `getActives` — 2 classi · 7 righe · ~7 righe duplicate

- `Job` · `GetActiveSchedulesAction::execute` · `Modules/Job/app/Actions/GetActiveSchedulesAction.php:31`
- `Job` · `ScheduleService::getActives` · `Modules/Job/app/Services/ScheduleService.php:28`

#### `clearCache` / `execute` — 2 classi · 6 righe · ~6 righe duplicate

- `Job` · `ClearScheduleCacheAction::execute` · `Modules/Job/app/Actions/ClearScheduleCacheAction.php:15`
- `Job` · `ClearScheduleCacheAction::execute` · `Modules/Job/app/Actions/Schedule/ClearScheduleCacheAction.php:15`
- `Job` · `ScheduleService::clearCache` · `Modules/Job/app/Services/ScheduleService.php:37`

### A — Hook framework con corpo identico (override ridondante / candidato default XotBase)

#### `getHeaderActions` — 50 classi · 5 righe · ~245 righe duplicate

- `Job` · `EditJob::getHeaderActions` · `Modules/Job/app/Filament/Resources/JobResource/Pages/EditJob.php:15`
- `Job` · `EditJobsWaiting::getHeaderActions` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/EditJobsWaiting.php:15`
- `Activity` · `EditActivity::getHeaderActions` · `Modules/Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity.php:15`
- `Incentivi` · `EditCapitalPercentage::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/CapitalPercentageResource/Pages/EditCapitalPercentage.php:15`
- `Incentivi` · `EditDefaultActivity::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/DefaultActivityResource/Pages/EditDefaultActivity.php:15`
- `Incentivi` · `EditPhase::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/PhaseResource/Pages/EditPhase.php:16`
- … +46 occorrenze

#### `getTableColumns` — 20 classi · 10 righe · ~190 righe duplicate

- `Job` · `ExportsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ExportResource/Tables/ExportsTable.php:16`
- `Job` · `ImportsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ImportResource/Tables/ImportsTable.php:18`
- `Job` · `JobBatchsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobBatchResource/Tables/JobBatchsTable.php:16`
- `Job` · `JobManagersTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobManagerResource/Tables/JobManagersTable.php:17`
- `Job` · `JobsWaitingsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Tables/JobsWaitingsTable.php:16`
- `Lang` · `TranslationFilesTable::getTableColumns` · `Modules/Lang/app/Filament/Resources/TranslationFileResource/Tables/TranslationFilesTable.php:40`
- … +14 occorrenze

#### `getTableBulkActions` — 31 classi · 5 righe · ~150 righe duplicate

- `Job` · `ListImports::getTableBulkActions` · `Modules/Job/app/Filament/Resources/ImportResource/Pages/ListImports.php:76`
- `Job` · `ImportsTable::getTableBulkActions` · `Modules/Job/app/Filament/Resources/ImportResource/Tables/ImportsTable.php:34`
- `Job` · `ListJobBatches::getTableBulkActions` · `Modules/Job/app/Filament/Resources/JobBatchResource/Pages/ListJobBatches.php:94`
- `Job` · `JobBatchesTable::getTableBulkActions` · `Modules/Job/app/Filament/Resources/JobBatchResource/Tables/JobBatchesTable.php:54`
- `Job` · `ListJobManagers::getTableBulkActions` · `Modules/Job/app/Filament/Resources/JobManagerResource/Pages/ListJobManagers.php:50`
- `Job` · `JobManagersTable::getTableBulkActions` · `Modules/Job/app/Filament/Resources/JobManagerResource/Tables/JobManagersTable.php:26`
- … +25 occorrenze

#### `getFormSchema` — 19 classi · 7 righe · ~126 righe duplicate

- `Job` · `ExportForm::getFormSchema` · `Modules/Job/app/Filament/Resources/ExportResource/Schemas/ExportForm.php:17`
- `Job` · `ImportForm::getFormSchema` · `Modules/Job/app/Filament/Resources/ImportResource/Schemas/ImportForm.php:17`
- `Job` · `JobBatchForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobBatchResource/Schemas/JobBatchForm.php:17`
- `Job` · `JobManagerForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobManagerResource/Schemas/JobManagerForm.php:17`
- `Job` · `JobsWaitingForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Schemas/JobsWaitingForm.php:17`
- `Media` · `HasMediaForm::getFormSchema` · `Modules/Media/app/Filament/Resources/HasMediaResource/Schemas/HasMediaForm.php:17`
- … +13 occorrenze

#### `casts` — 7 classi · 18 righe · ~108 righe duplicate

- `Job` · `BaseMorphPivot::casts` · `Modules/Job/app/Models/BaseMorphPivot.php:49`
- `Notify` · `BaseMorphPivot::casts` · `Modules/Notify/app/Models/BaseMorphPivot.php:49`
- `Notify` · `BasePivot::casts` · `Modules/Notify/app/Models/BasePivot.php:45`
- `User` · `TenantUser::casts` · `Modules/User/app/Models/TenantUser.php:70`
- `Xot` · `BaseMorphPivot::casts` · `Modules/Xot/app/Models/BaseMorphPivot.php:55`
- `Xot` · `XotBaseMorphPivot::casts` · `Modules/Xot/app/Models/XotBaseMorphPivot.php:117`
- … +1 occorrenze

#### `getTableColumns` — 8 classi · 10 righe · ~70 righe duplicate

- `Job` · `FailedImportRowsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/FailedImportRowResource/Tables/FailedImportRowsTable.php:15`
- `Job` · `SchedulesTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php:22`
- `Media` · `MediaConvertsTable::getTableColumns` · `Modules/Media/app/Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php:15`
- `Media` · `TemporaryUploadsTable::getTableColumns` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Tables/TemporaryUploadsTable.php:15`
- `Xot` · `CacheLocksTable::getTableColumns` · `Modules/Xot/app/Filament/Resources/CacheLockResource/Tables/CacheLocksTable.php:12`
- `Xot` · `CachesTable::getTableColumns` · `Modules/Xot/app/Filament/Resources/CacheResource/Tables/CachesTable.php:12`
- … +2 occorrenze

#### `getTableActions` — 11 classi · 6 righe · ~60 righe duplicate

- `Job` · `ListImports::getTableActions` · `Modules/Job/app/Filament/Resources/ImportResource/Pages/ListImports.php:65`
- `Job` · `ImportsTable::getTableActions` · `Modules/Job/app/Filament/Resources/ImportResource/Tables/ImportsTable.php:27`
- `Incentivi` · `ListProjects::getTableActions` · `Modules/Incentivi/app/Filament/Resources/ProjectResource/Pages/ListProjects.php:90`
- `Incentivi` · `ProjectsTable::getTableActions` · `Modules/Incentivi/app/Filament/Resources/ProjectResource/Tables/ProjectsTable.php:81`
- `Performance` · `CriteriMaggiorazioneResource::getTableActions` · `Modules/Performance/app/Filament/Resources/CriteriMaggiorazioneResource.php:121`
- `Performance` · `CriteriOptionsTable::getTableActions` · `Modules/Performance/app/Filament/Resources/CriteriOptionResource/Tables/CriteriOptionsTable.php:72`
- … +5 occorrenze

#### `getFormSchema` — 3 classi · 12 righe · ~24 righe duplicate

- `Job` · `JobManagerResource::getFormSchema` · `Modules/Job/app/Filament/Resources/JobManagerResource.php:28`
- `Job` · `JobsWaitingResource::getFormSchema` · `Modules/Job/app/Filament/Resources/JobsWaitingResource.php:27`
- `Job` · `JobForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Schemas/JobForm.php:19`

#### `getTableColumns` — 2 classi · 24 righe · ~24 righe duplicate

- `Job` · `ListJobsWaiting::getTableColumns` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php:32`
- `Job` · `ListJobsWaitings::getTableColumns` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php:36`

#### `casts` — 2 classi · 18 righe · ~18 righe duplicate

- `Job` · `FailedImportRow::casts` · `Modules/Job/app/Models/FailedImportRow.php:53`
- `Job` · `Import::casts` · `Modules/Job/app/Models/Import.php:74`

_… +7 gruppi in questa categoria (vedi JSON)_

### S — Stub banali (≤30 char) — rumore, non debito

7 gruppi — elenco omesso.


## Rigenerazione

```bash
python3 bashscripts/tools/census-duplicate-method-bodies.py
```


---

## Fonte: `docs/wiki/concepts/index.md`

---
title: "Job Module - concepts Index"
type: concept
qmd: "concepts"
---
# Job Module - concepts Index

## Purpose

Indice concetti Job per LLM Wiki e agenti.

## Concetti canonici

| Concetto | File |
|----------|------|
| Policy modello Laravel | [model-policy-laravel-contract.md](domain-01.md) |
| Ponytail audit (delta) | [ponytail-audit.md](domain-01.md) |
| PHPStan modulo | [phpstan-compliance.md](testing-quality-01.md) |
| XotBase table columns | [xotbase-table-columns-enforcement.md](domain-01.md) |

## Incidenti

| Argomento | File |
|-----------|------|
| Ripristino policy ponytail | [policy-restoration-incident.md](domain-01.md) |

## Hub progetto

- [docs/wiki/concepts/model-policy-laravel-contract.md](../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md)

## On-Demand Loading

```bash
qmd search "Job policy Laravel" --limit 5
```

---
*Updated: 2026-06-30*


---

## Fonte: `docs/wiki/concepts/method-name-homonyms.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "method name homonyms"
issues: []
discussions: []
title: "censimento omonimi metodi — modulo Job"
type: analysis
module: Job
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
---

# Censimento omonimi metodi — Job

> **61** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Job)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 26 |
| `E_scheda_stack` | 8 |
| `G_module_local` | 7 |
| `H_cross_module_homonym` | 20 |

## Dettaglio

### `A_filament_framework` (26 metodi)

Hook Filament/Laravel ripetuti — **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before` — 14 classi

- `Job` · `JobBasePolicy` · `Modules/Job/app/Models/Policies/JobBasePolicy.php`

#### `via` — 14 classi

- `Job` · `TaskCompleted` · `Modules/Job/app/Notifications/TaskCompleted.php`

#### `getHeaderWidgets` — 13 classi

- `Job` · `JobStatus` · `Modules/Job/app/Filament/Pages/JobStatus.php`
- `Job` · `ListJobsWaiting` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php`
- `Job` · `ListJobsWaitings` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php`

#### `toMail` — 10 classi

- `Job` · `TaskCompleted` · `Modules/Job/app/Notifications/TaskCompleted.php`

#### `validate` — 8 classi

- `Job` · `Corn` · `Modules/Job/app/Rules/Corn.php`

#### `getActions` — 6 classi

- `Job` · `ActionGroup` · `Modules/Job/app/Filament/Columns/ActionGroup.php`
- `Job` · `ActionGroup` · `Modules/Job/app/Filament/Tables/Columns/ActionGroup.php`

#### `rules` — 6 classi

- `Job` · `ScheduleRequest` · `Modules/Job/app/Http/Requests/ScheduleRequest.php`

#### `updated` — 4 classi

- `Job` · `ScheduleObserver` · `Modules/Job/app/Observers/ScheduleObserver.php`

### `G_module_local`

#### `task` — 4 classi

- `Job` · `Frequency` · `Modules/Job/app/Models/Frequency.php`
- `Job` · `Parameter` · `Modules/Job/app/Models/Parameter.php`
- `Job` · `Result` · `Modules/Job/app/Models/Result.php`
- `Job` · `TaskComment` · `Modules/Job/app/Models/TaskComment.php`

#### `artisan` — 2 classi

- `Job` · `JobStatus` · `Modules/Job/app/Filament/Pages/JobStatus.php`
- `Job` · `Status` · `Modules/Job/app/Http/Livewire/Job/Status.php`
- `Job` · `Status` · `Modules/Job/app/Http/Livewire/Schedule/Status.php`

#### `beginProcess` — 2 classi

- `Job` · `ClockWidget` · `Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `Job` · `QueueListenWidget` · `Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

#### `beginStream` — 2 classi

- `Job` · `ClockWidget` · `Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `Job` · `QueueListenWidget` · `Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

#### `getTags` — 2 classi

- `Job` · `ScheduleArguments` · `Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `Job` · `ScheduleOptions` · `Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `Job` · `ScheduleArguments` · `Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `Job` · `ScheduleOptions` · `Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

#### `onValidationError` — 2 classi

- `Job` · `CreateSchedule` · `Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php`
- `Job` · `EditSchedule` · `Modules/Job/app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php`

#### `withValue` — 2 classi

- `Job` · `ScheduleArguments` · `Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `Job` · `ScheduleOptions` · `Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `Job` · `ScheduleArguments` · `Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `Job` · `ScheduleOptions` · `Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

### `H_cross_module_homonym`

#### `getWidgets` — 10 classi

- `Job` · `JobManagerResource` · `Modules/Job/app/Filament/Resources/JobManagerResource.php`
- `Job` · `JobResource` · `Modules/Job/app/Filament/Resources/JobResource.php`
- `Job` · `JobsWaitingResource` · `Modules/Job/app/Filament/Resources/JobsWaitingResource.php`

#### `user` — 9 classi

- `Job` · `TaskComment` · `Modules/Job/app/Models/TaskComment.php`

#### `failed` — 8 classi

- `Job` · `JobBatch` · `Modules/Job/app/Models/JobBatch.php`

#### `addTeamMember` — 6 classi

- `Job` · `FailedJobPolicy` · `Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `Job` · `JobBatchPolicy` · `Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `Job` · `JobPolicy` · `Modules/Job/app/Models/Policies/JobPolicy.php`

#### `broadcastOn` — 6 classi

- `Job` · `BroadcastingEvent` · `Modules/Job/app/Events/BroadcastingEvent.php`
- `Job` · `PrivateEvent` · `Modules/Job/app/Events/PrivateEvent.php`
- `Job` · `PublicEvent` · `Modules/Job/app/Events/PublicEvent.php`

#### `removeTeamMember` — 6 classi

- `Job` · `FailedJobPolicy` · `Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `Job` · `JobBatchPolicy` · `Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `Job` · `JobPolicy` · `Modules/Job/app/Models/Policies/JobPolicy.php`

#### `messages` — 5 classi

- `Job` · `ScheduleRequest` · `Modules/Job/app/Http/Requests/ScheduleRequest.php`

#### `status` — 5 classi

- `Job` · `Job` · `Modules/Job/app/Models/Job.php`
- `Job` · `JobManager` · `Modules/Job/app/Models/JobManager.php`

#### `updateTeamMember` — 5 classi

- `Job` · `FailedJobPolicy` · `Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `Job` · `JobBatchPolicy` · `Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `Job` · `JobPolicy` · `Modules/Job/app/Models/Policies/JobPolicy.php`

#### `begin` — 4 classi

- `Job` · `ClockWidget` · `Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `Job` · `QueueListenWidget` · `Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

#### `getCards` — 4 classi

- `Job` · `JobStatsOverview` · `Modules/Job/app/Filament/Resources/JobManagerResource/Widgets/JobStatsOverview.php`
- `Job` · `JobStatsOverview` · `Modules/Job/app/Filament/Resources/JobResource/Widgets/JobStatsOverview.php`
- `Job` · `JobsWaitingOverview` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Widgets/JobsWaitingOverview.php`

#### `getOptions` — 4 classi

- `Job` · `Schedule` · `Modules/Job/app/Models/Schedule.php`

_… +8 metodi in questa categoria_




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


---

## Fonte: `docs/wiki/concepts/model-policy-laravel-contract.md`

---
created: 2026-09-26
qmd: "model policy laravel contract"
issues: []
discussions: []
title: Policy modello — contratto Laravel (Job)
type: concept
module: Job
confidence: high
updated: 2026-06-30
tags: [job, policy, laravel, filament]
related:
  - ../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md
  - ../../../Xot/docs/wiki/concepts/policy-inheritance-strategy.md
  - ../../ponytail-audit-over-engineering.md
  - ./policy-restoration-incident.md
---

# Policy modello — contratto Laravel (Job)

Delta modulo. Hub progetto: [docs/wiki/concepts/model-policy-laravel-contract.md](../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md).

## Scopo

Ogni modello Eloquent/Filament con autorizzazione deve avere la propria classe `Modules\Job\Models\Policies\{Model}Policy`.

## Perché non sono «vuote» o eliminabili

Laravel risolve la policy per **convenzione di naming** (`Export` → `ExportPolicy`) quando si chiama:

- `$this->authorize()` / `Gate::authorize()`
- Filament `->authorize()` su Resource e azioni
- `$user->can('update', $export)`

Un file che estende solo `JobBasePolicy` senza metodi propri **non è codice morto**: è il **binding** tra modello e gerarchia policy del modulo.

## Inventario Job (2026-06-30)

15 policy modello + `JobBasePolicy`: `Export`, `Import`, `FailedImportRow`, `Frequency`, `JobManager`, `JobsWaiting`, `Parameter`, `Result`, `Schedule`, `ScheduleHistory`, `Task`, `TaskComment`, `Job`, `JobBatch`, `FailedJob`.

## Pattern canonico

```php
abstract class JobBasePolicy
{
    public function before(UserContract $user, string $_ability): ?bool { /* … */ }
}

// OBBLIGATORIO per Laravel — forma minima valida
class ExportPolicy extends JobBasePolicy {}
```

Variante con permessi espliciti: metodi `viewAny`, `create`, … con `hasPermissionTo()`.

## Anti-pattern (vietato)

- ❌ Cancellare `ExportPolicy` perché «sembra stub»
- ❌ Unificare tutte le policy in un solo file
- ❌ Rinominare in `.bak` senza sostituire il mapping Gate

## Collegamenti

- [policy-inheritance-strategy.md](../../../Xot/docs/wiki/concepts/policy-inheritance-strategy.md)
- [policy-restoration-incident.md](domain-01.md)


---

## Fonte: `docs/wiki/concepts/no-app-support-queueable-actions.md`

---
title: "no app/Support — Job QueueableAction"
type: concept
tags: [job, actions, queueable-action, support, artisan, console]
created: 2026-07-12
updated: 2026-07-12
qmd: "Job module no Support AllowedArtisanCommands queue schedule whitelist"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-app-support-monorepo-migration
---

# Job — `app/Support/` eliminato

| Legacy | Action |
|--------|--------|
| `AllowedArtisanCommands::assertAllowed` | `Actions/Console/AssertAllowedArtisanCommandAction` |
| `AllowedArtisanCommands::queueSubcommands` | `Actions/Console/GetQueueSubcommandsAction` |
| `AllowedArtisanCommands::jobStatusCommands` | `Actions/Console/GetJobStatusCommandsAction` |
| `AllowedArtisanCommands::scheduleStatusCommands` | `Actions/Console/GetScheduleStatusCommandsAction` |

## Perché

Livewire/Filament Job status espone bottoni che chiamano Artisan: la **whitelist** è policy di sicurezza, non helper statico. Actions permettono test unitari e audit uniforme.

Consumer: `Job/Status`, `Schedule/Status`, `Filament/Pages/JobStatus`.

## Collegamenti

- [no-app-support-monorepo-migration](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-app-support-monorepo-migration)


---

## Fonte: `docs/wiki/concepts/no-services-no-support-queueable-actions.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-23
qmd: "no services no support queueable actions"
issues: []
discussions: []
title: No Services/No Support — QueueableAction
---

# Regola

`app/Services/` e `app/Support/` non esistono in questo modulo. Ogni logica di dominio vive in `app/Actions/{Contesto}/FooAction.php`, con `use Spatie\QueueableAction\QueueableAction;` e unico metodo pubblico `execute()`.

## Conversione 2026-07-20

- `app/Services/ScheduleService.php` (2 responsabilità) → due Action distinte in `app/Actions/Schedule/`:
  - `GetActiveSchedulesAction` (era `getActives()` + `getFromCache()` privato)
  - `ClearScheduleCacheAction` (era `clearCache()`)
- Caller aggiornati: `ScheduleObserver::clearCache()`, `ScheduleClearCacheCommand::handle()` → `app(Modules\Job\Actions\Schedule\ClearScheduleCacheAction::class)->execute()`.
- Test `tests/Unit/Services/ScheduleServiceTest.php` (reflection sul vecchio Service) archiviato in `.bak`; sostituito da `tests/Unit/Actions/Schedule/ScheduleActionsTest.php` che verifica trait `QueueableAction` + metodo `execute()` su entrambe le Action in `app/Actions/Schedule/`.

## Duplicati orfani rimossi (2026-12-23, #1286)

Le due classi omonime a livello root di `app/Actions/` (`GetActiveSchedulesAction`,
`ClearScheduleCacheAction`, zero caller applicativi) e il risorto
`app/Services/ScheduleService.php` sono stati rimossi dopo verifica dei caller:
solo le classi in `Actions/Schedule/` sono agganciate a Observer e Command.
`tests/Arch/debt.php`: chiave `services` vuota.

## Perché

Un Service con due responsabilità indipendenti (lettura cache vs invalidazione cache) diventa due Action mono-responsabilità: più facile testare, più facile capire chi chiama cosa, nessuno stato condiviso tra le due operazioni.


---

## Fonte: `docs/wiki/concepts/policy-restoration-incident.md`

---
created: 2026-09-26
qmd: "policy restoration incident"
issues: []
discussions: []
title: ripristino policy dopo errore ponytail
type: troubleshooting
confidence: high
updated: 2026-06-30
tags: [job, policy, ponytail-audit, incident]
related:
  - ./model-policy-laravel-contract.md
  - ../../ponytail-audit-over-engineering.md
  - ../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md
  - ../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#sacred-artifacts-never-delete
---

# Ripristino policy Job: incidente ponytail

## Cosa è successo

Finding ponytail J1 classificava le policy `extends JobBasePolicy {}` come YAGNI eliminabili. **Errore grave**: sono contratto Laravel.

## File ripristinati (da git `abd3e2d7f`)

| Policy | Modello |
|--------|---------|
| `ExportPolicy` | `Export` |
| `ImportPolicy` | `Import` |
| `FailedImportRowPolicy` | `FailedImportRow` |
| `FrequencyPolicy` | `Frequency` |
| `JobManagerPolicy` | `JobManager` |
| `JobsWaitingPolicy` | `JobsWaiting` |
| `ParameterPolicy` | `Parameter` |
| `ResultPolicy` | `Result` |

Stato attuale: **16** file in `app/Models/Policies/` (15 modello + `JobBasePolicy`).

## Forma canonica accettata

`ExportPolicy` può restare minima (`class ExportPolicy extends JobBasePolicy {}`): confermato dal team.

## Prevenzione

- Hub progetto: [modules-structure-rules.md#sacred-artifacts-never-delete](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#sacred-artifacts-never-delete)
- Guard: `bash bashscripts/tools/guard-model-policy-delete.sh`
- Finding J1 rimosso da [ponytail-audit-over-engineering.md](domain-08.md#ponytail-audit-over-engineering-3b0962b141)


---

## Fonte: `docs/wiki/concepts/ponytail-audit.md`

---
title: "ponytail audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit"
issues: []
discussions: []
---

# Ponytail audit — Job

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Job](domain-08.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/concepts/schedule-service-to-actions.md`

---
issues: []
discussions: []
title: "Job — ScheduleService → Actions"
type: concept
tags: [job, actions, queueable-action, schedule, migration]
created: 2026-07-13
updated: 2026-12-23
qmd: "Job module ScheduleService to QueueableAction schedule cache active schedules"
related:
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
  - ../../../User/docs/wiki/concepts/no-app-support-queueable-actions.md
---

# Job — `ScheduleService` → Actions

## Mapping

| Legacy `app/Services/ScheduleService.php` | Action | Pattern |
|---|---|---|
| `getActives()` (+ private `getFromCache()`) | `Modules\Job\Actions\Schedule\GetActiveSchedulesAction::execute()` | `QueueableAction`, cache read via `Cache::store()->rememberForever()` |
| `clearCache()` | `Modules\Job\Actions\Schedule\ClearScheduleCacheAction::execute()` | `QueueableAction`, `Cache::store()->forget()` |

Both actions use `Spatie\QueueableAction\QueueableAction` and expose a single public `execute()`.

## Callers updated

- `Modules\Job\Observers\ScheduleObserver::clearCache()` → `app(ClearScheduleCacheAction::class)->execute()`
- Il comando `schedule:clear-cache` del modulo e' stato tolto: copriva quello di Laravel e falliva sempre.

No caller of `getActives()` existed outside the service itself; `GetActiveSchedulesAction` is available for future use (e.g. schedule listing/dashboard widgets).

## Tests

- `Modules/Job/tests/Unit/Actions/ClearScheduleCacheActionTest.php`
- `Modules/Job/tests/Unit/Actions/GetActiveSchedulesActionTest.php`

Legacy `app/Services/ScheduleService.php`, its reflection test and the flat duplicate Actions in `app/Actions/` were removed on 2026-12-23 (#1286) once verified zero callers; canonical Actions live in `app/Actions/Schedule/`.


---

## Fonte: `docs/wiki/concepts/second-brain-local-discipline.md`

---
title: "Second Brain Local Discipline (stub Job)"
type: concept
module: Job
tags: [second-brain, stub, hackernoon, harness]
created: 2026-06-05
updated: 2026-06-05
qmd: "job second brain stub canonical xot harness hackernoon llm-wiki"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md
  - ../../../../docs/wiki/concepts/ai-harness-module-discipline.md
  - ../../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map
  - ../../../../../../bashscripts/tools/prompts/llm-wiki.txt
---

# Contratto wiki locale: stub Job

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Job** in `docs/wiki/`; contratto generico in Xot.


---

## Fonte: `docs/wiki/concepts/testing.md`

---
title: "testing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing"
issues: []
discussions: []
---

# Testing in Job

Questo componente segue lo standard globale di progetto per il testing.

## Pest PHP

Tutti i test devono essere scritti utilizzando **Pest PHP**. L'uso di classi PHPUnit è vietato.

### Convenzioni locali

- Ogni test deve dichiarare `uses()` con la classe TestCase appropriata.
- I test risiedono in `tests/Unit/` e `tests/Feature/`.

### Quality Gate

Prima di ogni commit, i test devono passare i seguenti controlli:
1. Pest: `cd laravel && ./vendor/bin/pest laravel/Modules/Job/tests`
2. PHPStan: `cd laravel && ./vendor/bin/phpstan analyse laravel/Modules/Job/tests --level=5`
3. PHPMD: `phpmd laravel/Modules/Job/tests text phpmd.xml`


---

## Fonte: `docs/wiki/concepts/visual-testing-playwright-puppeteer.md`

---
qmd: "visual testing playwright puppeteer"
issues: []
discussions: []
title: Visual Testing con Playwright e Puppeteer: Modulo Job
type: concept
sources:
  - https://playwright.dev/docs/test-snapshots
  - https://playwright-php.dev/
  - https://www.browserstack.com/guide/playwright-vs-puppeteer
confidence: high
created: 2026-05-04
updated: 2026-05-04
tags: [visual-testing, playwright, puppeteer, e2e, screenshot, laravel, Job]
related:
  - playwright-testing-policy
status: draft
---

# Visual Testing con Playwright e Puppeteer: Modulo Job

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#playwright-testing-policy).

## Collocazione Test

I test Playwright del modulo Job appartengono a:

```
laravel/Modules/Job/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

## Esempio Base

```javascript
// laravel/Modules/Job/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Job UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Job-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

## Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

## Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#visual-control-mastery)
- [Playwright Testing Policy](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#playwright-testing-policy)


---

## Fonte: `docs/wiki/concepts/xotbase-table-columns-enforcement.md`

---
qmd: "xotbase table columns enforcement"
issues: []
discussions: []
title: "XotBaseResourceTable Columns Enforcement — Job Module"
type: concept
sources: []
confidence: high
created: 2026-05-07
updated: 2026-05-07
tags: [xotbase, filament, tables, enforcement]
related:
  - phpstan-schedule-schema-return-type.md
  - ../../../../../../docs/wiki/concepts/xotbase-table-columns-enforcement.md
---

# Job Module: XotBaseResourceTable Columns

9 Table files populated with columns from job/queue models.

Resources: Export, FailedImportRow, FailedJob, Import, JobBatch, JobManager, Job, JobsWaiting, Schedule

Reference implementation: `FailedJobsTable.php` with `id`, `connection`, `queue`, `failed_at` — all Job Table files follow this pattern.


---

## Fonte: `docs/wiki/coverage.md`

---
id: module-job-coverage
title: "Job — Stato qualità e coverage"
type: coverage-report
module: Job
status: active
updated: 2026-09-22
related:
  - ./bmad/stories/12.3.root-hygiene-conflict-markers.story.md
  - ./bmad/stories/12.4.git-hygiene-queue-pid-graphify-out-aaa.story.md
qmd: "coverage stato qualità"
---

# Job — Stato qualità (2026-09-22)

Nessun baseline di coverage precedente trovato nel modulo (`docs/coverage.md` non
esisteva). Questo documento registra lo stato **onesto** osservato in questa sessione,
non un target dichiarato.

## PHPStan

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Job --no-progress --error-format=table
```

Esito: `[OK] No errors` (config `phpstan.neon`, livello del progetto — nessun
`--level` passato, come da regola). Verificato dopo la rimozione dei due file
`.aaa` morti (nessun impatto: erano fuori dall'autoload, mai referenziati).

## Pest

```
cd laravel && ./vendor/bin/pest Modules/Job --no-coverage
```

Esito: **hang**, terminato dopo 90s da timeout esterno (`nc -z -w3 10.100.200.53 3306`
→ DB **non raggiungibile** prima ancora di lanciare la suite). Coerente con la memoria
second-brain `project-test-db-unreachable-drives-skips.md`: il DB di test
(`10.100.200.53:3306`) non risponde da questa macchina in questa sessione. Nessun
numero di coverage prodotto — non è un regressione introdotta qui, è un blocco
infrastrutturale preesistente e documentato.

**Non è stato possibile alzare il coverage in questa sessione** per il motivo sopra:
non c'è un baseline eseguibile da cui partire. Chi riprende con DB raggiungibile deve
lanciare la suite e creare qui il primo baseline reale.

## PHPMD

```
cd laravel && bash tools/phpmd.sh Modules/Job
```

Esito: **124 righe di findings** (non zero). Debito pre-esistente, non introdotto in
questa sessione (le uniche modifiche PHP di questa sessione sono state la *rimozione*
di due classi stub mai referenziate — non può aver generato questi finding, tutti su
file diversi: `Policies/*`, `Schedule.php`, `Task.php`, `Observers/ScheduleObserver.php`,
`Rules/Corn.php`, `Traits/FormatSeconds.php`, `tests/*`). Categorie principali:
`UnusedFormalParameter`/`CamelCaseParameterName` sui parametri Policy prefissati `_`
(convenzione "parametro non usato" del progetto, probabile falso positivo PHPMD da non
"correggere" senza verificare la regola), `CyclomaticComplexity` su
`Schedule::getArguments()` (13/10) e `FormatSeconds::formatSeconds()` (11/10),
`MissingImport` in alcuni test. Non toccato: fuori scope per questo task (git hygiene),
righe non mie, rischio di collisione con l'agente concorrente che tiene il lock a
livello modulo (`Job.lock`, task `fix-rebase-conflict-job-module`).

## PHPInsights

```
cd laravel && bash tools/phpinsights.sh analyse Modules/Job --no-interaction
```

Esito (4164 righe, 266 file):

| Metrica | Punteggio |
|---|---:|
| CODE | 90.6 |
| COMPLEXITY | 100 |
| ARCHITECTURE | 71.4 |
| MISC (style) | 87.7 |

Stesso discorso di PHPMD: debito pre-esistente (ordered imports, ordered class
elements, brace style su classi vuote), non toccato in questa sessione per restare
nel perimetro del task e non collidere con l'agente concorrente.


---

## Fonte: `docs/wiki/how-to/gitmodules-sync-session.md`

---
title: "Gitmodules sync session: note modulo/tema"
type: how-to
tags: [git, gitmodules, sync, quality-gates, merge-conflict]
created: 2026-07-21
updated: 2026-07-21
qmd: "gitmodules sync session module theme note story-003"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/201"
discussions: []
related:
  - "../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md"
  - "../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync"
---

# Gitmodules sync session

Sessione orchestrata dal prompt `bashscripts/tools/prompts/02-gitmodules-sync.md` (v5.1) e da **STORY-003**.

## Cosa fare su questo owner

1. `git remote -v`: sync **tutte** le organizzazioni (`fetch` + `pull --ff-only` + `push`, mai `--force`).
2. Quality gates da `laravel/`: phpstan → phpmd → phpinsights (`--composer=composer.lock`).
3. Marker Git: risoluzione manuale forward-only (no `git restore`).

## Canon

- Story: [../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md](../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md)
- Report: [../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync](../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync)
- Issue base: https://github.com/provtv/base_ptv_fila5/issues/201


---

## Fonte: `docs/wiki/index.md`

---
title: "Job Module Wiki Index"
type: index
module: Job
tags: [job, wiki, index, queue]
created: 2026-04-15
updated: 2026-06-05
qmd: "job module wiki index queue second brain"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
---

# Job Module Wiki
## AI / second brain

- [hackernoon-ai-coding-tips-fixcity-map](../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](domain-01.md) → canon Xot


## Indices
- [Rules](domain-08.md)
- [Skills](domain-02.md#index-2816e1273d)
- [Commands](domain-02.md#index-a9e785de64)
- [Memories](domain-01.md)
- [Concepts](domain-01.md)

## On-Demand Workflow

```bash
qmd search "Job <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Shared Second Brain Discipline

- [second-brain-local-discipline](domain-01.md) — local docs/wiki operating contract aligned with root LLM Wiki discipline.

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-01.md) — root skeleton nwidart (modello fixcity)

## Guardrail policy

- [model-policy-laravel-contract](domain-01.md)
- [policy-restoration-incident](domain-01.md)


---

## Fonte: `docs/wiki/log.md`

---
title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
---

## [2026-06-30] docs | Second brain — policy incident consolidato

- Memoria datata rimossa; canon in [policy-restoration-incident.md](domain-01.md)
- Hub progetto: [modules-structure-rules.md#sacred-artifacts-never-delete](../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#sacred-artifacts-never-delete)
- Inventario repo-wide: [modules-structure-rules.md#policy-module-inventory](../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#policy-module-inventory) + `bashscripts/tools/audit-policy-inventory.sh`
- Job 15/15 policy — gold standard (`ExportPolicy extends JobBasePolicy {}`)
- Merge conflict risolto in [index.md](domain-01.md)

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map), [llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt)
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
title: "Job Wiki Activity Log"
module: "Job"
---

# Job - Wiki Activity Log

## [2026-05-11] Wiki Structure Created

- Created wiki structure: rules/, skills/, commands/, memories/, concepts/
- Created index.md for each section
- Created module index.md
- Ready for on-demand loading via QMD


---

## [2026-09-25] phpstan | TaskBusinessLogicTest staticMethod.alreadyNarrowedType fix
- `tests/Feature/TaskBusinessLogicTest.php`: replaced `Assert::assertSame(1, $task->is_active)` after `update(['is_active' => 1])` with `$reactivatedTask = $task->fresh()` + `Assert::assertNotNull()` + `Assert::assertSame(1, $reactivatedTask->is_active)` to avoid the "already narrowed type" false positive.
- Cleared `staticMethod.alreadyNarrowedType` error.


---

## Fonte: `docs/wiki/memories/index.md`

---
title: "Job Module - memories Index"
type: note
qmd: "memories"
---
# Job Module - memories Index

## Purpose
Index for Job module memories.

## On-Demand Loading

```bash
qmd search "Job memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/memories/lang-split-job-claude-audit.md`

---
title: "lang split job — claude-audit large file"
type: memory
module: Job
tags: [job, i18n, claude-audit, lang-split]
created: 2026-07-09
updated: 2026-07-09
qmd: "Job lang it split job_core job_fields claude-audit 500 righe"
issues:
  - "https://github.com/laraxot/module_job_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/304"
related:
  - ../../Xot/docs/wiki/concepts/claude-audit-static-all-modules.md
---

# Split `lang/it/job.php` (claude-audit)

## Problema

`lang/it/job.php` >500 righe → finding «Large File» (score quality 65).

## Soluzione

```text
lang/it/job.php          → array_merge loader (~11 righe)
lang/it/job_meta.php     → pages, widgets, navigation
lang/it/job_fields.php   → fields
lang/it/job_actions.php  → actions, messages, validation, …
```

Chiavi invariate: `job::` namespace Laravel invariato via merge.

## Altri fix Job 80/0

- Rimosso codice commentato con nesting in `GetTaskCommandsAction`, `Schedule/Crud`
- Doc-ratio su lang split + blade `create.blade.php`


---

## Fonte: `docs/wiki/memories/session-confidence-checkpoint.md`

---
created: 2026-09-26
qmd: "session confidence checkpoint"
issues: []
discussions: []
title: checkpoint confidenza sessione Job
type: memory
module: Job
tags: [confidence, phpstan, merge, handoff]
updated: 2026-05-26
related:
  - ../log.md
  - ../../merge-conflicts-list.md
  - ../../code-redundancy-audit.md
  - ../../../../../../docs/chat/handoff-job-lang-merge-phpstan-confidence.md
---

# Checkpoint confidenza — modulo Job

Memoria operativa per ripartire domani senza perdere contesto.

## Stato codice (verificato)

- Marcatori merge in `app/**/*.php`: **assenti** (sweep HEAD 2026-05-26).
- PHPStan `Modules/Job` da mono `laravel/`: **0 errori** dopo fix elencati sotto.
- Pattern policy: `class XxxPolicy extends JobBasePolicy {}` — autorizzazione in `JobBasePolicy::before()`.

## File toccati (riferimento rapido)

| Path | Nota |
|------|------|
| `app/Models/Policies/*.php` (16) | Una policy per modello; logica in policy file o `JobBasePolicy::before()` — **non eliminare** |
| `app/Providers/JobServiceProvider.php` | Parse fix; queue hooks commentati |
| `app/Filament/Resources/.../Tables/JobsTable.php` | HEAD, colonne keyed static |
| `app/Filament/Resources/.../Tables/FailedJobsTable.php` | idem |
| `app/Filament/Resources/.../Tables/JobBatchesTable.php` | HEAD, instance `getTableColumns` |
| `app/Filament/Resources/.../Schemas/JobBatchForm.php`, `ScheduleForm.php` | HEAD |
| `app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php` | `@return array<string, Column>` |
| `app/Filament/Resources/FailedImportRowResource/Tables/FailedImportRowsTable.php` | idem |

## Issue modulo

Numeri noti dalla sessione: **#12** (PHPStan), **#13** (ridondanza/discussione).

Per URL e owner: dalla cartella del modulo eseguire `git remote -v` — **non** usare link fissi a organizzazioni nel wiki locale.

## Debito / dubbi dichiarati

- `JobBatchsTable.php` vs `JobBatchesTable.php` — quale è wired nella Resource?
- `registerQueue()` disabilitato: design metriche job non definito.
- Template `merge-conflicts-list.md` elenca ancora path altri moduli — filtrare solo Job o rigenerare lista locale.

## Prossimo passo minimo

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Job --memory-limit=2G
```

Se OK → Lang duplicate keys o sync verso repo da `git remote -v`.

## Collegamenti

- [code-redundancy-audit.md](domain-08.md#code-redundancy-audit-a490640bbe)
- [xotbase-table-columns-enforcement.md](domain-01.md)
- Handoff root: [docs/chat/handoff-job-lang-merge-phpstan-confidence.md](../../../../../../docs/chat/handoff-job-lang-merge-phpstan-confidence.md)


---

## Fonte: `docs/wiki/overview.md`

---
title: "Wiki Overview"
module: "Job"
type: overview
created: "2026-04-15T08:28:44Z"
updated: "2026-04-15T08:28:44Z"
qmd: "overview wiki"
---

# Job Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern  
> **Created:** 2026-04-15T08:28:44Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the Job module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest  
**Maintained By:** All AI agents working on Job


---

## Fonte: `docs/wiki/product/_da-riconciliare/index.md`

---
title: "job — product"
module: job
type: product
tags: [product, modules, job]
created: 2026-08-24
updated: 2026-08-24
qmd: "product"
---

# job — product

Documentation for `job` module categorized as **product**.

## Files

- [`INDEX.md`](domain-01.md)
- [`index.md`](domain-01.md)
- [`configuration.md`](./configuration.md)

---
*Generated by Phase 2e wiki consolidation*


---

## Fonte: `docs/wiki/readme-en.md`

---
title: "⚙️ Job — English presentation"
module: "Job"
type: concept
tags: [readme, en]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme en"
related:
  - "./phpstan-fixes-archive-gennaio.md"
---
# ⚙️ Job — English presentation

[![Domain-Queue](https://img.shields.io/badge/Domain-Queues%20%26%20Jobs-5D4037.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Heavy work off the request.** Queues, batches, retries — fast UX under load.

---

## Why it exists

Geocoding, exports, bulk notifications must not block users.

## Superpowers

- Laravel jobs and queues
- Horizon-ready integration
- Filament monitoring
- Idempotent patterns

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Scale **without fear** — async done right.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](domain-01.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `job` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/reference/raccolta-architettura.md`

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
- **Coordinamento operativo:** [story owner del refactoring Actions](domain-06.md#job-services-to-actions-story-c9568ed8f0).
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
- [Module Wiki Index](domain-01.md)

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
- [Queue Best Practices](domain-02.md#best-practices-85c42c903f)
- [Troubleshooting Guide](domain-02.md#job-module-troubleshooting-guide-6ad8bc9048)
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
