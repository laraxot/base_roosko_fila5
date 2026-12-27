# domain-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-conoscenza.md`

---
title: "Job · Conoscenza"
type: reference
qmd: "Job Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [best practices](#best-practices-85c42c903f) · `best-practices.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-610b14ddfd) · `confidence-guidelines.md`
- [confidence guidelines](#confidence-guidelines-84640a1bd6) · `confidence_guidelines.md`
- [Decision Log: Job](#decision-log-bb8b5a454e) · `decision-log.md`
- [guida migrazione step by step](#guida-migrazione-step-by-step-43b16640f8) · `guida-migrazione-step-by-step.md`
- [Job Module Philosophy](#job-module-philosophy-d9a6523bf9) · `job-module-philosophy.md`
- [index](#index-f8a87b09f0) · `llm-wiki/index.md`
- [log](#log-83653df804) · `llm-wiki/log.md`
- [philosophy](#philosophy-7b0270b522) · `philosophy.md`
- [Schedule 1](#schedule-96040c2bc3) · `wiki/_integration/archive/schedule.md`
- [Storage Server](#storage-server-539f93b89e) · `wiki/_integration/archive/storage-server.md`
- [Storage Server](#storage-server-17264ac93e) · `wiki/_integration/archive/storage_server.md`
- [concept](#concept-edb7cbf03a) · `wiki/_templates/concept.md`
- [entity](#entity-922e32c903) · `wiki/_templates/entity.md`
- [source](#source-5f481e8442) · `wiki/_templates/source.md`
- [ai methodologies](#ai-methodologies-12cad6adbb) · `wiki/ai-methodologies.md`
- [Artisan](#artisan-10a6a4f35d) · `wiki/artisan.md`
- [Asset binari](#binary-assets-5d5abc8340) · `wiki/binary-assets.md`
- [boost skill fix summary](#boost-skill-fix-summary-5b92659efe) · `wiki/boost_skill_fix_summary.md`
- [Case-Insensitive File Conflicts](#case-conflicts-d2a49b2b7f) · `wiki/case-conflicts.md`
- [Job Module - commands Index](#index-a9e785de64) · `wiki/commands/index.md`
- [api integration](#api-integration-f2162809f5) · `wiki/integrations/api-integration.md`
- [Job Module - memories Index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [job: product](#index-2e6579d7e6) · `wiki/product/_da-riconciliare/index.md`
- [Job Module - rules Index](#index-fb08723a83) · `wiki/rules/index.md`
- [Job Module - skills Index](#index-2816e1273d) · `wiki/skills/index.md`

<a id="best-practices-85c42c903f"></a>

## best practices

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
module: theme
topic: best-practices
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="confidence-guidelines-610b14ddfd"></a>

## Massimizzare il livello di confidenza

Fonte `confidence-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Massimizzare il livello di confidenza"
module: "Job"
type: how-to
tags: [confidence, guidelines]
created: 2026-07-14
updated: 2026-07-14
qmd: "confidence guidelines"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-84640a1bd6"></a>

## confidence guidelines

Fonte `confidence_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "confidence guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "confidence guidelines"
issues: []
discussions: []
status: superseded
superseded_by: confidence-guidelines.md
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="decision-log-bb8b5a454e"></a>

## Decision Log: Job

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision Log: Job"
type: note
status: draft
updated: 2026-10-08
tags: [docs, job]
qmd: "decision log   job job"
~~~

</details>

# Decision Log: Job

A threaded, append-only record of decisions made across BMAD planning workflows.
Every later skill (brief, PRD, architecture, stories) appends here so the reasoning
behind the plan stays visible and consistent.

**How to use:** add a new entry at the top of the log (newest first). Never rewrite
or delete past entries: supersede them with a new entry that references the old one.

### 2026-10-08: Schedule all'enum Status (ultima versione buona)
- **Choose**: Ripristinare `Models/Schedule.php` dal blob `788ff149`, la versione del commit `97fe8f09` (07/10 06:37) che sostituisce le costanti `STATUS_*` con l'enum `Status`.
- **Over**: La versione del 06/10 (costanti), o quella attuale.
- **Because**: Il commit delle 13:01 del 07/10 (re-import `431b5e66` e successivi) aveva rimesso la versione vecchia; la storia completa mostra che `97fe8f09` era lavoro nuovo da conservare, più recente del 06/10. `Status::activeCases()` esiste.
- **Verifica**: `php -l`; PHPStan su `Modules` senza errori in Job; test prima/dopo identici.

### YYYY-MM-DD: Initial commit
- **Decision:** Initial BMAD documentation setup for Job module
- **Rationale:** Establish decision trail for module development
- **Made by:** bmad-init
- **Supersedes:** none


<a id="guida-migrazione-step-by-step-43b16640f8"></a>

## guida migrazione step by step

Fonte `guida-migrazione-step-by-step.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guida migrazione step by step"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guida migrazione step by step"
issues: []
discussions: []
module: theme
topic: guida-migrazione-step-by-step
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="job-module-philosophy-d9a6523bf9"></a>

## Job Module Philosophy

Fonte `job-module-philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
title: Job Module Philosophy
category: foundation
owner: Job
status: active
updated: 2026-09-06
~~~

</details>

# Job Module Philosophy

**Last updated:** 2026-09-06

---

## RELIGIONE

Why does the Job module have 19 model files (Task, Schedule, Job, JobBatch, Frequency, Parameter, Result, ScheduleHistory, FailedJob, Import, Export, FailedImportRow, TaskComment, JobManager, JobsWaiting, and others)?

### The Religion: Async Task Processing is Sacred

The Job module exists for one sacred reason: **keep the user interface fast by moving heavy work outside the request-response cycle.**

A user clicks "export 100,000 geocoded locations" or "send notifications to 50,000 residents". The request must return immediately. The work happens later, in background processes. The UI shows progress. Failures are tracked. Retries are automatic. Everything is observable.

### Model Rationale

The models exist in layers:

**Domain Layer (Task, Schedule, Frequency, Parameter, TaskComment):**
- Task: The abstract unit of work ("send emails", "generate PDF", "process geocoding")
- Schedule: When and how often Task runs (cron expression)
- Frequency: Temporal patterns (every Monday, every 5 minutes, monthly on 15th)
- Parameter: Arguments passed to tasks
- TaskComment: Collaboration on task configuration

**Execution Layer (Job, JobBatch, FailedJob, JobsWaiting):**
- Job: Single queued job (Laravel queue native)
- JobBatch: Atomic group of related jobs with progress tracking
- FailedJob: Dead letter queue-jobs that exhausted retries
- JobsWaiting: Advisory queue state for monitoring

**History & Results Layer (Result, ScheduleHistory, ScheduleHistory):**
- Result: Outcome of each Task execution (success, failure, duration)
- ScheduleHistory: Audit trail of Schedule executions
- ScheduleHistory: Step-by-step execution log

**Data Movement Layer (Import, Export, FailedImportRow):**
- Import: Bulk data ingestion with progress tracking
- Export: Filament-native export queue handling
- FailedImportRow: Rows that failed parsing (error recovery)

**Orchestration (JobManager):**
- JobManager: Manages cross-job dependencies, sequencing, and lifecycle

This is not bloat. This is **precision modeling** of async concerns.

---

## FILOSOFIA

### The Architecture: Layered Async Dispatch

```
┌─────────────────────────────────────────────────────┐
│  User Request (HTTP, Form, Admin Action)            │
└────────────────┬────────────────────────────────────┘
                 │
        Dispatch (synchronous decision)
                 │
                 ▼
        ┌─────────────────────┐
        │  Task (domain)      │  ← What to do?
        │  Schedule (timing)  │  ← When to do it?
        │  Frequency (pattern)│  ← How often?
        └────────┬────────────┘
                 │
         Enqueue (write to queue)
                 │
                 ▼
    ┌──────────────────────────┐
    │ Queue Storage            │
    │ - Database (default)     │
    │ - Redis (production)     │
    │ - SQS (enterprise)       │
    └────────┬─────────────────┘
             │
    Queue Worker (dequeue, execute)
             │
             ▼
    ┌──────────────────────────┐
    │ JobBatch Coordinator     │  ← Multiple related jobs?
    │ or Single Job            │
    └────────┬─────────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Execute Action           │
    │ (process, notify, upload)│
    └────────┬─────────────────┘
             │
    ┌────────┴────────┐
    │ Success         │
    ├─────────────────┤
    │ Failure/Retry   │
    │ Exhausted (DLQ) │
    └─────────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Result Record            │  ← History for audit
    │ + Notification           │  ← Slack/Email/Webhook
    └──────────────────────────┘
```

### Relationships (Simplified)

```
Task (schedulable unit of work)
  ├─ belongs to Schedule (cron timing)
  ├─ has many Frequencies (temporal patterns)
  ├─ has many Results (execution history)
  └─ has many Parameters (arguments)

Schedule (cron-based timing)
  ├─ has many ScheduleHistories (execution logs)
  └─ executes as background Job

Job/JobBatch (queued work unit)
  ├─ belongs to Task (domain context)
  ├─ may batch with other Jobs
  └─ on failure, becomes FailedJob

Result (execution outcome)
  ├─ belongs to Task
  ├─ stores duration, status, output
  └─ auto-cleanup policy (retain last N)

Import/Export (data movement)
  ├─ tracks rows processed
  ├─ stores failed rows separately
  └─ marks completion
```

---

## POLITICA

### Job Lifecycle: From Dispatch to Resolution

```
1. DISPATCH (User initiates)
   └─ Action::dispatch(params)
   └─ Stored as Job (queued)

2. RESERVED (Worker claims)
   └─ reserved_at timestamp set
   └─ Job locked to worker

3. EXECUTING (Work in progress)
   └─ handle() method runs
   └─ May retry internally
   └─ May dispatch sub-jobs (batch)

4. SUCCESS
   └─ Job removed from queue
   └─ Result record created
   └─ Notifications sent (on_success flag)
   └─ Auto-cleanup policy may delete old Results

5. FAILURE (Transient)
   └─ Exception caught
   └─ Retry logic applies (backoff: exponential)
   └─ Job re-queued with incremented attempts

6. DEAD LETTER (Permanent failure)
   └─ attempts >= $tries
   └─ Moves to failed_jobs table
   └─ Admin notified
   └─ Manual intervention available

7. ABANDONED (Timeout)
   └─ Duration > $timeout
   └─ Moved to failed_jobs
   └─ Treated as permanent failure
```

### Retry Strategy

```php
// Conservative: critical operations
public $tries = 3;
public $backoff = [10, 60, 300]; // 10s, 60s, 5m

// Aggressive: transient network calls
public $tries = 5;
public function backoff(): array {
    return [2, 4, 8, 16, 32]; // Exponential
}

// Custom: deadline-aware
public function retryUntil(): DateTime {
    return now()->addHours(2); // Give up after 2 hours
}
```

### Failure Handling Politics

1. **Distinguish failure types:**
   - Transient (network timeout, rate limit) → Retry
   - Permanent (validation error, missing resource) → Dead letter
   - Unrecoverable (code bug, memory exhausted) → Alert ops

2. **Notifications:**
   - First attempt: silent
   - Exhausted retries: alert admin
   - Critical jobs: real-time (Slack, SMS)

3. **Recovery:**
   - Manual retry from Filament dashboard
   - Bulk retry of failed batch
   - Dead letter inspection tool

---

## SCOPO

### Purpose in FixCity

The Job module enables FixCity to scale beyond single-threaded HTTP requests.

**Use cases:**

1. **Geocoding at scale** (250+ address standardization)
   - Dispatch batch of addresses
   - Third-party API calls (async, rate-limited)
   - Result callback updates locations
   - UI shows progress in real-time

2. **Notifications** (100K+ resident alerts)
   - Dispatch per-user notification job
   - Group into batches (prevent queue saturation)
   - Retry on delivery failure
   - Track delivery metrics

3. **Reporting** (aggregate 1M+ records)
   - Chunk-based processing (1000 records per job)
   - Parallel execution across multiple workers
   - Progress tracked in database
   - Download link sent on completion

4. **Data import** (CSV with validation)
   - Validate rows asynchronously
   - Track successful vs. failed rows
   - Allow retry of failed subset
   - Audit trail in database

5. **Scheduled maintenance** (nightly cleanup)
   - Delete old logs
   - Archive cold data
   - Recalculate metrics
   - Runs off-hours via cron

---

## ZEN

### The Core Essence

- **Dispatch synchronously, execute asynchronously.** User gets response immediately.
- **Batch for scale.** Process 10K items in 10 jobs, not 10K jobs.
- **Retry with intelligence.** Exponential backoff, deadline awareness.
- **Idempotency is non-negotiable.** Every job must be safe to retry.
- **Observe everything.** Results, history, metrics. No silent failures.
- **Fail fast in app code, retry smart in jobs.** Validation early, retries late.

---

## LIBRERIE DA INSTALLARE

### Queue Backend (Choose One)

**Development (Default):**
```bash
# Database driver: no external service
php artisan queue:table
php artisan migrate
# Jobs stored in jobs table
```

**Production (Redis):**
```bash
# High throughput, atomic operations, pub/sub
composer require predis/predis
# Config: QUEUE_CONNECTION=redis
# Requires Redis 5.0+
```

**Async (No Worker):**
```bash
# For testing or simple apps
# Set QUEUE_CONNECTION=sync
# Jobs execute immediately (no background)
```

### Monitoring (Optional)

**Laravel Horizon** (Dashboard for queues):
```bash
composer require laravel/horizon
php artisan horizon:install
# Web UI at /horizon
# Real-time job monitoring, metrics, alerts
```

**Laravel Pulse** (Application metrics):
```bash
composer require laravel/pulse
php artisan pulse:install
# Low-overhead observability
# Includes queue slowdown detection
```

**Custom Filament Integration** (This module):
```bash
# Built-in: Filament resources for Job, Task, Result
# No extra install needed: configure in Job module
```

### Supporting Services

- **Spatie Activity Log**: Audit trail for Task changes
- **Filament Notifications**: Real-time alerts in admin
- **Laravel Sanctum**: Rate limiting on API endpoints
- **Laravel Pulse** (optional): Queue depth metrics

---

## FUTURE IMPLEMENTAZIONI

### Near-term (Q4 2026)

1. **WebSocket Progress Updates**
   - Replace polling with Soketi/Pusher
   - Real-time batch progress bar
   - See `/docs/wiki/how-to/Job-websocket-soketi.md`

2. **Webhook Callbacks**
   - Job completion triggers external POST
   - third-party integrations (Zapier, IFTTT)
   - Stored in job_webhooks table

3. **Dead Letter Analysis**
   - Dashboard showing failure patterns
   - Suggest fixes (missing config, quota exceeded)
   - Auto-escalate critical failures

4. **Job Dependencies**
   - Task A must finish before Task B starts
   - DAG (directed acyclic graph) support
   - `dependsOn()` method

### Medium-term (2027)

1. **Distributed Workers**
   - Kubernetes pod coordination
   - Sticky sessions for stateful jobs
   - Worker health checks via K8s probes

2. **Cost Optimization**
   - Auto-scaling workers based on queue depth
   - AWS SQS integration
   - Spot instance support

3. **Advanced Scheduling**
   - Timezone-aware cron (user's timezone, not server)
   - Holiday/blackout dates
   - Business hours only (M-F 9-5)

### Long-term (2028+)

1. **ML-powered Retry Strategy**
   - Learn optimal backoff per job type
   - Predict failure likelihood
   - Suggest resource increases

2. **Cost Attribution**
   - Track CPU/memory per job
   - Charge back departments
   - Show ROI of optimization

---

## COMPETITORS & INSPIRATIONS

### Laravel Ecosystem

| Feature | Job Module | Laravel Horizon | Laravel Pulse | Laravel Queue |
|---------|-----------|-----------------|---------------|---------------|
| Queue management | Yes | Yes | No | Foundation |
| Task scheduling | Yes (cron) | No | No | Basic |
| Monitoring UI | Filament | Web | Minimal | CLI only |
| Batch support | Yes | Yes | No | Yes |
| Database backend | Yes | Yes | Yes | Yes |
| Redis backend | Yes | Yes | No | Yes |
| Failure handling | Rich | Basic | No | Basic |
| Historical audit | Yes | Limited | No | No |
| Cost tracking | No | No | No | No |

**Inspiration from Horizon:** Batch progress tracking, failure insights, real-time metrics.

**Better than Pulse:** Pulse is observability; this module is orchestration. We complement.

### External World

- **Bull.js** (Node.js job queue): Rate limiting, prioritized queues
- **Celery** (Python): Chains, chords, workflows
- **Apache Kafka**: Event streaming (different use case)
- **AWS SQS/Lambda**: Serverless execution

**Philosophy difference:** We focus on *reliability* and *observability* over raw throughput. Celery-style workflows planned.

---

## BEST PRACTICES

### 1. Serialize Light, Reload Heavy

```php
// WRONG: Serialize entire model
ProcessAction::dispatch(Auth::user());

// RIGHT: Serialize ID, reload in handle()
ProcessAction::dispatch(Auth::id());
// In handle(): $user = User::find($this->userId);
```

**Why:** Serialized data bloats queue storage. IDs are cheap; database reload is fast.

---

### 2. Set Explicit Timeouts

```php
class GeocodeAction implements ShouldQueue {
    public $timeout = 300; // 5 minutes for geocoding
    // External API: expect slowdown under load
}
```

**Why:** Without explicit timeout, default (60s) may be exceeded unpredictably.

---

### 3. Make Every Job Idempotent

```php
// WRONG: Sends duplicate email on retry
public function handle(Invoice $invoice) {
    Mail::send(new InvoiceEmail($invoice));
}

// RIGHT: Only send if not already sent
public function handle(Invoice $invoice) {
    if ($invoice->email_sent_at) return;
    Mail::send(new InvoiceEmail($invoice));
    $invoice->update(['email_sent_at' => now()]);
}
```

**Why:** Retries re-execute the entire job. Idempotency prevents duplicate side effects.

---

### 4. Batch Large Datasets

```php
// WRONG: 1000 individual jobs
foreach ($locations as $location) {
    ProcessLocation::dispatch($location->id);
}

// RIGHT: Batch into chunks
Bus::batch(
    collect($locations)
        ->chunk(100)
        ->map(fn($chunk) => new ProcessChunkAction($chunk->pluck('id')->toArray()))
        ->toArray()
)->dispatch();
```

**Why:** 1000 jobs = 1000 queue operations + deserialization overhead. 10 batch jobs = 10x faster.

---

### 5. Use Exponential Backoff

```php
public function backoff(): array {
    // 2s, 4s, 8s, 16s, 32s: reduces API strain
    return array_map(fn($i) => 2 ** $i, range(1, $this->tries));
}
```

**Why:** Prevents hammering external APIs during outages. Self-heals faster.

---

### 6. Log with Context

```php
public function failed(Throwable $exception): void {
    Log::error('Job failed', [
        'job_id' => $this->job->uuid(),
        'queue' => $this->job->getQueue(),
        'attempt' => $this->job->attempts(),
        'payload' => $this->payload, // Helps debug
        'exception' => $exception->getMessage(),
    ]);
}
```

**Why:** Empty error logs are useless. Context is everything.

---

### 7. Separate Concerns

```php
// WRONG: Validation + Processing in one job
public function handle() {
    validate($data); // Might fail
    process($data);  // Might fail
}

// RIGHT: Validate in request, process in job
// In controller:
if ($validator->fails()) return error();
ProcessAction::dispatch($data->id); // Data already validated
```

**Why:** Validation failures are permanent (code issue). Processing failures are transient (rate limit). Different retry logic.

---

### 8. Monitor Progress

```php
// In controller:
$batch = Bus::batch([...])->dispatch();
// Return batch ID to frontend

// In frontend (polling or WebSocket):
GET /api/batches/{id}
// Returns: { total: 1000, pending: 300, failed: 5, progress: 70 }
```

**Why:** Users want visibility. Progress bars beat silent waiting.

---

## BAD PRACTICES

### 1. Fire and Forget Without Monitoring

```php
// WRONG: No way to know if it completed
ProcessAction::dispatch($id);
return response()->json(['ok' => true]);
```

**Why:** If the job fails, the user never knows. Data might be stale. User frustration.

---

### 2. No Timeout Configuration

```php
// WRONG: Uses default (60s), external API takes 90s
public function handle() {
    $response = Http::get('https://slow-api.example.com/data');
}
```

**Why:** Timeout exceptions are silent failures. User thinks it worked.

---

### 3. Retry Forever

```php
// WRONG: Infinite retry loop
public $tries = -1; // Or missing $tries

// WRONG: Retry until heat death of universe
public function retryUntil() {
    return now()->addYears(100);
}
```

**Why:** Failed jobs poison queue. Memory leaks. Queue never drains.

---

### 4. Ignore Idempotency

```php
// WRONG: Can decrement balance multiple times
public function handle(Account $account) {
    $account->decrement('balance', 100);
    // If retried: balance decremented again!
}
```

**Why:** Corrupts data. Financial disaster.

---

### 5. Serialize Everything

```php
// WRONG: Serialize 10MB model with relationships
public function __construct(public Post $post) {
    // $post includes: user, comments, likes, attachments...
}
```

**Why:** Bloats queue table. Slow deserialization. Memory spikes on workers.

---

### 6. No Error Handling

```php
// WRONG: Unhandled exception crashes job
public function handle() {
    $api->call(); // May throw
    $this->process(); // May throw
}
```

**Why:** No `failed()` method to cleanup. Orphaned data. Cascading failures.

---

### 7. Block on External Services

```php
// WRONG: Waits synchronously
public function handle() {
    $result = Http::timeout(30)->get($url); // 30s blocking
    $this->process($result);
}
```

**Why:** Ties up queue worker. Other jobs starved. Bottleneck.

---

### 8. Assume Execution Order

```php
// WRONG: Job B depends on Job A
ProcessJobA::dispatch();
ProcessJobB::dispatch(); // May run before A!
```

**Why:** Queue order is not guaranteed. Use explicit dependencies or chains.

---

## FALSE FRIENDS

### 1. Job Timing Is Not Guaranteed

```php
ProcessAction::dispatch()->delay(minutes: 5);
// Executed "approximately" after 5 minutes
// Could be 5m01s or 5m30s depending on queue load
```

**Risk:** Don't use for "send email exactly at 3pm". Use Schedule model instead.

---

### 2. Idempotency Key Must Be Unique

```php
// WRONG: Same key for different data
$key = 'send_notification';
$this->idempotent($key, fn() => ..);

// RIGHT: Include relevant context
$key = "send_notification_{$user->id}_{$event->id}";
```

**Risk:** Accidentally deduplicate different work.

---

### 3. Memory Leaks in Loop

```php
// WRONG: Loop processes 100K items
foreach ($items as $item) {
    $model = Model::find($item->id);
    $model->process(); // Accumulates in memory
    // Never unloaded
}

// RIGHT: Chunk and clear
$items->chunk(100)->each(function($chunk) {
    foreach ($chunk as $item) {
        $model = Model::find($item->id);
        $model->process();
    }
    Model::whereNull('processed_at')->update(['processed_at' => now()]);
});
```

**Risk:** Worker crashes with OutOfMemory. Orphaned processing.

---

### 4. Assumption: Job Runs Once

```php
// WRONG: No idempotent check
$user->increment('notification_count');

// Runs twice due to retry: count = 2 (wrong!)
```

**Risk:** Metrics, reporting, financial transactions corrupted.

---

### 5. Exception Type Matters for Retry

```php
// WRONG: All exceptions retry
try {
    $this->process();
} catch (Throwable $e) {
    throw $e; // Retry even validation errors
}

// RIGHT: Distinguish
try {
    $this->process();
} catch (ValidationException) {
    // Log and fail permanently
    Log::warning('Invalid data: ' . $e->getMessage());
    return;
} catch (TimeoutException) {
    // Let it retry
    throw $e;
}
```

**Risk:** Retry permanent failures forever. Waste resources.

---

### 6. Backoff Isn't Magic

```php
// WRONG: Assumes exponential backoff solves everything
public $backoff = [10, 60, 300]; // 10s, 60s, 5m
// But API is down for 30 minutes

// RIGHT: Add retryUntil() deadline
public function retryUntil(): DateTime {
    return now()->addHours(1); // Stop trying after 1 hour
}
```

**Risk:** Hammer failing service for hours. Increase severity of outage.

---

### 7. Job Batch != Database Transaction

```php
// WRONG: Assumes atomic all-or-nothing
Bus::batch([job1, job2, job3])->dispatch();
// Job 1 succeeds, Job 2 fails, Job 3 succeeds
// Partial state: not transactional!
```

**Risk:** Inconsistent data. Use `->catch()` to handle failures.

---

### 8. Monitor ≠ Fix

```php
// WRONG: Dashboard shows 1000 failed jobs; does nothing
// Assumes someone notices and manually retries

// RIGHT: Automated recovery or escalation
if (Job::where('status', 'failed')->count() > 100) {
    Notification::send(admins(), new JobQueueAlert());
}
```

**Risk:** Silent accumulation. System degrades invisibly.

---

## COME USARLO

### Dispatching Jobs

**Simple:**
```php
ProcessAction::dispatch($id);
// Queued immediately, executed ASAP by worker
```

**With Delay:**
```php
ProcessAction::dispatch($id)->delay(minutes: 5);
// Executed ~5 minutes from now
```

**On Specific Queue:**
```php
ProcessAction::dispatch($id)->onQueue('critical');
// Processes by 'critical' queue workers (higher priority)
```

**With Batch:**
```php
use Illuminate\Bus\Batch;

$batch = Bus::batch([
    new ProcessAction(1),
    new ProcessAction(2),
    new ProcessAction(3),
])->then(function(Batch $batch) {
    Log::info("Batch {$batch->id} completed");
})->catch(function(Batch $batch, Throwable $e) {
    Log::error("Batch {$batch->id} failed: {$e->getMessage()}");
})->finally(function(Batch $batch) {
    Log::info("Batch {$batch->id} cleanup");
})->dispatch();

// Return $batch->id to track progress
```

### Monitoring

**Filament Admin:**
- Navigate to `/admin/jobs/jobs`
- Filter by status (waiting, running, failed)
- View job details, exception traces
- Manual retry of failed jobs

**CLI:**
```bash
# Start worker
php artisan queue:work

# Monitor live
php artisan queue:monitor redis:default --max=1000

# Inspect failed jobs
php artisan queue:failed
php artisan queue:retry

# Flush queue
php artisan queue:flush
```

**Programmatically:**
```php
// Check job status
$job = Job::where('id', $jobId)->first();
echo $job->status; // 'waiting' or 'running'
echo $job->attempts;

// Get results
$results = Result::where('task_id', $taskId)
    ->orderBy('ran_at', 'desc')
    ->limit(10)
    ->get();

// Batch progress
$batch = JobBatch::find($batchId);
echo $batch->progress(); // 0-100
echo $batch->hasPendingJobs(); // bool
```

---

## COME INSTALLARLO

### 1. Publish Migrations

```bash
php artisan vendor:publish --tag=job-migrations
php artisan migrate
```

Creates tables: jobs, job_batches, failed_jobs, tasks, results, schedules, schedule_histories, etc.

### 2. Set Queue Connection

**Development (Database):**
```env
QUEUE_CONNECTION=database
```

**Production (Redis):**
```env
QUEUE_CONNECTION=redis
REDIS_HOST=localhost
REDIS_PORT=6379
REDIS_DB=1 # Use separate DB for queues
```

### 3. Register Service Provider

Usually automatic via module discovery, but verify in `config/app.php`:
```php
'providers' => [
    // ...
    Modules\Job\Providers\JobServiceProvider::class,
],
```

### 4. Start Queue Worker

```bash
php artisan queue:work --sleep=3 --tries=3
```

Options:
- `--sleep=3`: Check queue every 3 seconds (prevent CPU spinning)
- `--tries=3`: Max 3 attempts before moving to failed_jobs
- `--timeout=120`: Kill job if exceeds 120s
- `--max-jobs=1000`: Restart worker after 1000 jobs (memory leak prevention)
- `--max-time=3600`: Restart worker after 1 hour (memory leak prevention)

### 5. (Optional) Redis Setup

```bash
# macOS
brew install redis
brew services start redis

# Linux
sudo apt-get install redis-server
systemctl start redis-server

# Docker
docker run -d -p 6379:6379 redis:7-alpine
```

### 6. (Optional) Horizon Setup

```bash
composer require laravel/horizon
php artisan horizon:install
php artisan migrate # Creates horizon_* tables
```

Start Horizon:
```bash
php artisan horizon
# Web UI at http://localhost/horizon
```

### 7. (Optional) Pulse Setup

```bash
composer require laravel/pulse
php artisan pulse:install
```

### 8. Configure Schedule (Cron)

For scheduled tasks (via Schedule model), add to `routes/console.php`:
```php
use Modules\Job\Models\Schedule;

$this->call('schedule:work'); // Or: Kernel->schedule()
```

In crontab:
```bash
* * * * * cd /app && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Verify Installation

```bash
# Check database tables
php artisan tinker
>>> DB::table('jobs')->count();
>>> DB::table('tasks')->count();

# Check module is loaded
>>> Module::find('Job')
```

---

## COVERAGE ANALYSIS

### Current State (2026-09-06)

**Models:** 19 files
- BaseModel, Task, Schedule, Job, JobBatch, FailedJob, Result, ScheduleHistory, Frequency, Parameter, Import, Export, FailedImportRow, TaskComment, JobManager, JobsWaiting, etc.

**Relationships:** Well-defined
- Task → Frequencies → Parameters
- Task → Results (execution history)
- Schedule → ScheduleHistory (audit trail)
- Job/JobBatch → FailedJob (DLQ)

**Tests:** 38 passing, 26 failing (2026-07-14)
- Issues: EventSourcing binding, config resolution in tests
- Need: More feature tests (batch progress, retry logic, failure handlers)

### Coverage Gaps

1. **Batch workflows:**
   - progress() calculation
   - partial failure handling
   - progress callbacks/WebSocket

2. **Failure scenarios:**
   - Timeout handling
   - Idempotency enforcement
   - Cascading job dependencies

3. **Import/Export:**
   - Row-by-row validation
   - Failed row recovery
   - Streaming large datasets

4. **Monitoring:**
   - Result auto-cleanup policy
   - Dead letter inspection
   - Performance metrics

### Future Test Plan

- [ ] Integration tests for batch processing (100+ jobs)
- [ ] Failure recovery workflows (retry, manual fix, resume)
- [ ] Import validation and error handling
- [ ] Schedule execution history accuracy
- [ ] Worker lifecycle (startup, shutdown, graceful)
- [ ] Memory/resource limits under load
- [ ] WebSocket progress updates
- [ ] Cost attribution per job type

---

## LAST WORDS

The Job module is not a generic queue abstraction. It is an **opinionated system for reliable, observable async work in FixCity.**

Its religion: **Move work off the request, bring results back home.**
Its philosophy: **Reliable > fast; observable > hidden; simple > magical.**
Its politics: **Fail gracefully; retry intelligently; monitor everything.**

Use it when you need: background processing, scheduling, batch operations, progress tracking, failure recovery.

Do not use it for: real-time messaging (use WebSocket), event streaming (use Kafka), simple logging (use Log facade).

---

**Document:** job-module-philosophy.md
**Version:** 1.0
**Status:** Active (2026-09-06)
**Owner:** Job Module
**Visionary Intent:** Async mastery for sustainable scale


<a id="index-f8a87b09f0"></a>

## index

Fonte `llm-wiki/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Wiki Index

> **Module**: Job
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---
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

See project wiki for cross-module integration.


<a id="log-83653df804"></a>

## log

Fonte `llm-wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
~~~

</details>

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


<a id="philosophy-7b0270b522"></a>

## philosophy

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "philosophy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "philosophy"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module: Philosophy, Purpose, and Design Principles


## 🎯 Purpose and Core Responsibilities

The `Job` module is fundamentally concerned with the management, execution, and monitoring of **background processes, queueable jobs, and scheduled tasks** within the application. Its core purpose is to ensure the reliable, efficient, and observable execution of asynchronous operations, which are crucial for application performance, scalability, and an optimal user experience. Key responsibilities include:

1.  **Background Job Orchestration:** Providing the infrastructure to define, dispatch, and track the lifecycle of queueable jobs that handle long-running or resource-intensive operations.
2.  **Scheduled Task Management:** (As indicated by commented-out code) Implementing a system for dynamically managing scheduled tasks (cron jobs) directly from the application's database, allowing for flexible and centralized control over recurring operations.
3.  **Queue Event Monitoring:** Integrating listeners for various Laravel queue events (e.g., `JobProcessing`, `JobProcessed`, `JobFailed`, `JobExceptionOccurred`) to enable detailed logging, monitoring, and reaction to job statuses.
4.  **Filament Export/Import Integration:** Facilitating the integration of job processing with Filament's data import and export functionalities, ensuring that large data operations can be handled asynchronously.

## 💡 Philosophy & Zen (Guiding Principles)

The `Job` module is built upon principles that emphasize efficiency, reliability, and control over asynchronous operations:

*   **Reliability and Resilience of Background Processes:** A core philosophy is to ensure that background tasks execute reliably, even in the face of temporary failures. Mechanisms for monitoring and error handling are crucial to this resilience.
*   **Observability and Accountability:** The module places a strong emphasis on providing visibility into the state and outcome of all background operations. Knowing when a job starts, its current status, and if it fails, along with the reason, is paramount for debugging, auditing, and maintaining accountability.
*   **Dynamic and Centralized Task Management:** The vision for managing scheduled tasks dynamically through the application itself (rather than external server configurations) reflects a push towards greater operational control and flexibility, allowing for business-driven adjustments to recurring processes.
*   **Scalability and Performance Optimization:** By externalizing long-running operations from web requests to queues, the module is a critical component for achieving application scalability and maintaining responsive user interfaces.
*   **Architectural Conformity (via `Xot`):** By extending `XotBaseServiceProvider`, the `Job` module adheres to the consistent service provider patterns and modular structure enforced by the `Xot` module, ensuring its seamless integration into the overall application ecosystem.
*   **"Politics" (Automation of Business Processes):** The "politics" of this module revolve around the application's ability to automate and control its internal processes. It dictates how non-immediate, resource-intensive business operations are handled, thereby empowering the application to manage its workload efficiently and strategically.
*   **"Religion" (The Necessity of Asynchronous Efficiency):** The "religion" here is a deep-seated belief in the critical importance of asynchronous processing for modern, high-performance web applications. It's about efficiently utilizing resources, offloading work, and ensuring that the user experience is never degraded by operations that can occur in the background.
*   **"Zen" (Calm and Controlled Asynchronous Workflow):** The "zen" of the `Job` module is to bring calm, order, and control to the often-chaotic world of background tasks. It strives to create an environment where asynchronous operations run <nome progetto>ably, their progress is transparent, and any failures are gracefully managed, allowing the application to function smoothly and efficiently without constant manual intervention or user-facing delays.

## 🤝 Business Logic (Core for Automation & Scale)

The `Job` module implements core business logic essential for **process automation, application scalability, and operational reliability**. It directly supports:

*   **Automated Workflows:** Facilitating the execution of various business processes in the background, such as sending notifications, generating reports, processing large datasets, or integrating with external APIs.
*   **System Maintenance and Housekeeping:** Managing scheduled tasks like data cleanups, backups, or periodic synchronizations that maintain the health and performance of the application.
*   **Enhanced User Experience:** Ensuring that user-facing actions that trigger long-running operations (e.g., generating a complex report, uploading a large file) are handled asynchronously, preventing UI freezes and providing immediate feedback.
*   **Resource Optimization:** Optimizing the use of server resources by distributing and parallelizing workloads across queues.

In essence, the `Job` module acts as the application's operational manager, orchestrating the unseen work that keeps the system running smoothly and efficiently.

## 🤖 Integration with Model Context Protocol (MCP)

The `Job` module, as the orchestrator of background processes, can significantly benefit from integration with Model Context Protocol (MCP) servers. MCPs offer enhanced capabilities for inspecting, managing, and debugging queueable jobs and scheduled tasks, aligning perfectly with `Job`'s philosophy of reliability, observability, and controlled asynchronous workflows.

### Alignment with `Job`'s Philosophy:

*   **Reliability & Resilience:** MCPs provide tools to monitor job queues and scheduled task execution, helping to verify reliability and resilience. Laravel Boost can inspect the status of running jobs, scheduled events, and their outcomes.
*   **Observability & Accountability:** MCPs directly enhance observability by providing intelligent access to job logs, event streams, and task schedules. Filesystem MCP can inspect job payload files, while Laravel Boost can trigger events or commands.
*   **Dynamic Task Management:** MCPs can assist in managing dynamic task configurations stored in the database, allowing for verification and debugging of custom schedules.
*   **Developer Experience (DX) Enhancement:** For developers working with background jobs, quickly inspecting job queues, re-dispatching failed jobs, or analyzing task execution logs via Laravel Boost can significantly accelerate development and debugging cycles.
*   **"Zen" (Calm and Controlled Asynchronous Workflow):** MCPs contribute to this zen by making the complex world of background operations more transparent, verifiable, and manageable, leading to a calmer and more confident operational environment.

### Key MCPs for `Job`'s Operations:

1.  **Laravel Boost (MCP)**: Essential for inspecting queue status, individual job details, scheduled tasks, and triggering Artisan commands or events related to job processing. It can help debug job failures and verify task execution.
2.  **Filesystem (MCP)**: Useful for inspecting job payload files, log files generated by jobs, or configuration files related to queues and schedules.
3.  **Memory (MCP)**: Can store and retrieve best practices for job design, common queue-related pitfalls, and architectural decisions related to asynchronous processing, enhancing knowledge transfer and consistency.
4.  **Git (MCP)**: Aids in reviewing changes to job classes, queue configurations, or scheduled task definitions, ensuring robust and reliable background operations.
5.  **Sequential Thinking (MCP)**: Crucial for analyzing complex job chains or scheduled workflows, helping to break down and understand intricate asynchronous processes.

By leveraging these MCPs, the `Job` module can ensure its critical role in orchestrating background operations is more efficient, verifiable, and transparent, ultimately contributing to a stable, scalable, and responsive application.


<a id="schedule-96040c2bc3"></a>

## Schedule 1

Fonte `wiki/_integration/archive/schedule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Schedule 1"
module: "Job"
type: concept
tags: [schedule, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "schedule 1"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>




<a id="storage-server-539f93b89e"></a>

## Storage Server

Fonte `wiki/_integration/archive/storage-server.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Storage Server"
module: "Job"
type: concept
tags: [storage, server]
created: 2026-07-14
updated: 2026-07-14
qmd: "storage server"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>




<a id="storage-server-17264ac93e"></a>

## Storage Server

Fonte `wiki/_integration/archive/storage_server.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Storage Server"
type: alias
status: superseded
canonical: "wiki/_integration/archive/storage-server.md"
qmd: "storage_server alias superseded"
~~~

</details>

# Storage Server

Documento identico al canonico: [storage-server.md](domain-02.md#storage-server-539f93b89e).

Canonico: `laravel/Modules/Job/docs/wiki/_integration/archive/storage-server.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="concept-edb7cbf03a"></a>

## concept

Fonte `wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "concept"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "concept"
issues: []
discussions: []
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
status: superseded
superseded_by: ../../llm-wiki/_templates/concept.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


<a id="entity-922e32c903"></a>

## entity

Fonte `wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "entity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "entity"
issues: []
discussions: []
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
status: superseded
superseded_by: ../../llm-wiki/_templates/entity.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


<a id="source-5f481e8442"></a>

## source

Fonte `wiki/_templates/source.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "source"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "source"
issues: []
discussions: []
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
status: superseded
superseded_by: ../../llm-wiki/_templates/source.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


<a id="ai-methodologies-12cad6adbb"></a>

## ai methodologies

Fonte `wiki/ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
title: "ai methodologies"
type: note
updated: 2026-10-08
tags: [docs, job, wiki]
qmd: "ai methodologies job"
status: superseded
superseded_by: ../ai-methodologies.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="artisan-10a6a4f35d"></a>

## Artisan

Fonte `wiki/artisan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Artisan"
module: "Job"
type: concept
tags: [artisan]
created: 2026-07-14
updated: 2026-07-14
qmd: "artisan"
related:
  - "./phpstan-fixes-archive-2.md"
status: superseded
superseded_by: ../artisan.md
~~~

</details>

https://fly.io/laravel-bytes/streaming-to-the-browser-with-livewire/

https://philo.dev/laravel-batches-and-real-time-progress-with-livewire/

https://dev.to/novu/the-ultimate-guide-to-laravel-reverb-275o

https://fly.io/laravel-bytes/streaming-fly-machines/


<a id="binary-assets-5d5abc8340"></a>

## Asset binari

Fonte `wiki/binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Asset binari"
type: note
updated: 2026-10-08
tags: [docs, job, wiki]
qmd: "asset binari job"
status: superseded
superseded_by: ../binary-assets.md
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="boost-skill-fix-summary-5b92659efe"></a>

## boost skill fix summary

Fonte `wiki/boost_skill_fix_summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: boost_skill_fix_summary
canonical: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md
title: "boost skill fix summary"
type: note
updated: 2026-10-08
tags: [docs, job, wiki]
qmd: "boost skill fix summary job"
status: superseded
superseded_by: ../boost_skill_fix_summary.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md


<a id="case-conflicts-d2a49b2b7f"></a>

## Case-Insensitive File Conflicts

Fonte `wiki/case-conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case-Insensitive File Conflicts"
module: "Job"
type: concept
tags: [case, conflicts]
created: 2026-07-14
updated: 2026-07-14
qmd: "case conflicts"
related:
  - "./phpstan-fixes-archive-2.md"
status: superseded
superseded_by: ../case-conflicts.md
~~~

</details>

# Case-Insensitive File Conflicts

File duplicati nel modulo `Job` che differiscono solo per la capitalizzazione:

- `Modules/Job/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/Job/.github`: `SECURITY.md`, `SECURITY.md`

Uniformare i nomi (preferibilmente tutto maiuscolo come nello standard GitHub) e aggiornare eventuali riferimenti.


<a id="index-a9e785de64"></a>

## Job Module - commands Index

Fonte `wiki/commands/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job Module - commands Index"
type: index
status: draft
updated: 2026-10-15
tags: [docs, job, wiki]
qmd: "job module - commands index job"
~~~

</details>

# Job Module - commands Index

## Purpose
Index for Job module commands.

## On-Demand Loading

```bash
qmd search "Job commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


<a id="api-integration-f2162809f5"></a>

## api integration

Fonte `wiki/integrations/api-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "api integration"
type: alias
status: superseded
canonical: "api-integration.md"
qmd: "api-integration alias superseded"
~~~

</details>

# api integration

Documento identico al canonico: [api-integration.md](domain-04.md#api-integration-65a7e64e8a).

Canonico: `laravel/Modules/Job/docs/api-integration.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="index-ea9abe25cb"></a>

## Job Module - memories Index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job Module - memories Index"
type: index
status: draft
updated: 2026-10-15
tags: [docs, job, wiki]
qmd: "job module - memories index job"
~~~

</details>

# Job Module - memories Index

## Purpose
Index for Job module memories.

## On-Demand Loading

```bash
qmd search "Job memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


<a id="index-2e6579d7e6"></a>

## job: product

Fonte `wiki/product/_da-riconciliare/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "job: product"
module: job
type: product
tags: [product, modules, job]
created: 2026-08-24
updated: 2026-08-24
status: draft
qmd: "job   product job"
~~~

</details>

# job: product

Documentation for `job` module categorized as **product**.

## Files

- [`INDEX.md`](domain-02.md#index-2e6579d7e6)
- [`configuration.md`](domain-07.md#configuration-ab78ec9b49)

---
*Generated by Phase 2e wiki consolidation*


<a id="index-fb08723a83"></a>

## Job Module - rules Index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job Module - rules Index"
type: index
status: draft
updated: 2026-10-15
tags: [docs, job, wiki]
qmd: "job module - rules index job"
~~~

</details>

# Job Module - rules Index

## Purpose
Index for Job module rules.

## On-Demand Loading

```bash
qmd search "Job rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../../docs/wiki/rules/context-overflow-prevention.md): prevenzione 262K token overflow; file vietati; tool output compression


<a id="index-2816e1273d"></a>

## Job Module - skills Index

Fonte `wiki/skills/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job Module - skills Index"
type: index
status: draft
updated: 2026-10-14
tags: [docs, job, wiki]
qmd: "job module - skills index job"
~~~

</details>

# Job Module - skills Index

## Purpose
Index for Job module skills.

## On-Demand Loading

```bash
qmd search "Job skills" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/reference/raccolta-diagnostica.md`

---
title: "Job · Diagnostica"
type: reference
qmd: "Job Diagnostica indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Diagnostica

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [boost skill fix summary](#boost-skill-fix-summary-7b3ff449f5) · `boost-skill-fix-summary.md`
- [codex error fix](#codex-error-fix-f27ee691d0) · `codex-error-fix.md`
- [conflict resolution](#conflict-resolution-a4141ba3a2) · `conflict-resolution.md`
- [Job Module Troubleshooting Guide](#job-module-troubleshooting-guide-6ad8bc9048) · `job-module-troubleshooting-guide.md`
- [solutions](#solutions-7578726ada) · `solutions.md`

<a id="boost-skill-fix-summary-7b3ff449f5"></a>

## boost skill fix summary

Fonte `boost-skill-fix-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "boost skill fix summary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "boost skill fix summary"
issues: []
discussions: []
status: draft
~~~

</details>

# Boost Skill Fix Summary - Job Module

**Date**: 2026-03-02
**Module**: Job (Job Queue & Processing)

## Issue Overview

The Job module was unable to process jobs due to missing Laravel framework dependencies.

## Root Cause

Missing Laravel framework dependencies prevented queue services.

## Impact on Job Module

The Job module couldn't:
- Queue jobs
- Process jobs
- Monitor job status
- Schedule tasks

## Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

## Job Module Status

✅ **Restored functionality**:
- Job queuing
- Job processing
- Status monitoring
- Task scheduling


<a id="codex-error-fix-f27ee691d0"></a>

## codex error fix

Fonte `codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "codex error fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "codex error fix"
issues: []
discussions: []
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="conflict-resolution-a4141ba3a2"></a>

## conflict resolution

Fonte `conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution"
issues: []
discussions: []
module: theme
topic: conflict-resolution
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="job-module-troubleshooting-guide-6ad8bc9048"></a>

## Job Module Troubleshooting Guide

Fonte `job-module-troubleshooting-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
qmd: "TROUBLESHOOTING"
issues: []
discussions: []
title: "Job Module Troubleshooting Guide"
category: "operations"
owner: "Job"
status: "active"
updated: "2026-07-28"
~~~

</details>

# ⚠️ Job Module Troubleshooting Guide

**Last updated:** 2026-07-28

---

## Overview

This guide covers common errors, root causes, solutions, and prevention strategies for the Job module's async processing system.

---

## Error Category 1: Dispatch Failures

**Symptoms:** Job never appears in queue, immediate error when calling `.dispatch()`

### Error Pattern

```
BadMethodCallException: Call to undefined method dispatch()
Queue driver error: Connection refused
Serialization failed: Object could not be serialized
```

### Root Causes

1. Action doesn't implement `ShouldQueue` interface
2. Queue driver misconfigured (Redis/Database not accessible)
3. Object contains non-serializable properties (closures, streams)
4. Job payload exceeds queue driver size limit (~64KB)

### Solution (Step-by-Step)

**Step 1: Verify ShouldQueue Implementation**
```php
// WRONG
class ProcessDataAction
{
    public function handle() { }
}

// CORRECT
class ProcessDataAction implements ShouldQueue
{
    use Dispatchable, SerializesModels;
    public function handle() { }
}
```

**Step 2: Check Queue Driver Configuration**
```bash
# Verify .env
grep QUEUE_CONNECTION .env

# Test Redis connection
redis-cli ping
# Expected: PONG

# Test Database tables exist
php artisan migrate --path="database/migrations/queue"
```

**Step 3: Remove Non-Serializable Properties**
```php
// WRONG: Contains closure (non-serializable)
class ProcessDataAction implements ShouldQueue
{
    public function __construct(
        private int $id,
        private Closure $callback  // ❌ NOT serializable
    ) {}
}

// CORRECT: Pass only serializable data
class ProcessDataAction implements ShouldQueue
{
    public function __construct(
        private int $id,
        private string $callbackKey  // ✅ Reference to callback
    ) {}

    public function handle()
    {
        $callback = $this->getCallback($this->callbackKey);
    }
}
```

**Step 4: Check Payload Size**
```php
// Monitor payload size
$action = new ProcessDataAction(123);
$size = strlen(serialize($action)); // Check bytes

if ($size > 60000) { // Leave 4KB buffer
    // Split into smaller chunks or pass IDs only
    ProcessDataAction::dispatch($id); // Pass ID instead of full object
}
```

### Prevention

- [ ] Always implement `ShouldQueue` on async actions
- [ ] Use dependency injection; pass IDs, not full objects
- [ ] Test job dispatch in test suite: `Queue::fake(); Action::dispatch(...); Queue::assertPushed(...);`
- [ ] Monitor queue driver health (Redis connection, Database table growth)
- [ ] Set up alerts for queue driver errors

### Reference

- [Queue Serialization Issues](domain-02.md#best-practices-85c42c903f)
- [Queue Driver Configuration](domain-07.md#configuration-ab78ec9b49)

---

## Error Category 2: Queue Timeouts

**Symptoms:** Job killed mid-execution, "Maximum execution time exceeded", incomplete data processing

### Error Pattern

```
Maximum execution time exceeded
SIGTERM received: worker terminating
Job timeout after 3600 seconds
PHP Fatal error: Maximum execution time of 30 seconds exceeded
```

### Root Causes

1. Job's `$timeout` value too low for actual work
2. Worker's `--timeout` value too low
3. Infinite loop or deadlock in job code
4. Database/API calls hanging without timeout

### Solution (Step-by-Step)

**Step 1: Verify Job Timeout Configuration**
```php
class LongRunningAction implements ShouldQueue
{
    // ❌ DEFAULT: 60 seconds (may be too short)
    // Set explicitly for long operations
    public $timeout = 3600; // ✅ 1 hour
}
```

**Step 2: Check Worker Timeout**
```bash
# Current worker configuration
ps aux | grep "queue:work"

# Example: worker with 1-hour timeout
php artisan queue:work --timeout=3600

# Verify in config
grep -A 5 "queue:" config/queue.php
```

**Step 3: Add Timeout to External Calls**
```php
// WRONG: No timeout on API call
$response = Http::get('https://api.example.com/data');

// CORRECT: Explicit timeout
$response = Http::timeout(30)->get('https://api.example.com/data');

// CORRECT: Database query timeout
$data = DB::timeout(120)->select('SELECT * FROM large_table WHERE ...');
```

**Step 4: Detect Infinite Loops/Deadlocks**
```php
class ProcessDataAction implements ShouldQueue
{
    public $timeout = 300;

    public function handle()
    {
        $maxIterations = 10000;
        $iteration = 0;

        while ($condition) {
            if (++$iteration > $maxIterations) {
                throw new Exception('Possible infinite loop detected');
            }
            // Process data
        }
    }
}
```

**Step 5: Monitor with Dashboard**
```php
// Filament widget to check long-running jobs
JobMonitor::where('status', 'processing')
    ->where('started_at', '<', now()->subHours(1))
    ->each(fn($job) => \Log::warning("Long job: {$job->job_id}"));
```

### Prevention

- [ ] Set explicit `$timeout` for every job based on typical runtime + 50% buffer
- [ ] Test with realistic data volume to measure actual duration
- [ ] Add timeouts to HTTP, database, and file operations
- [ ] Implement progress checkpoints for long jobs
- [ ] Monitor job duration dashboard; alert if jobs exceed expected duration
- [ ] Use `--max-time` flag to restart workers periodically

### Reference

- [Timeout Configuration](domain-07.md#configuration-ab78ec9b49)
- [Performance Optimization](domain-05.md#performance-optimization-8c37e64ed5)

---

## Error Category 3: Retry Exhaustion

**Symptoms:** Job marked failed after all retries, no more attempts, data left in inconsistent state

### Error Pattern

```
Job failed and no longer retrying
Exhausted 3 retry attempts
Maximum retries exceeded
Job marked as dead-lettered
```

### Root Causes

1. External service down (API, database, payment processor)
2. Insufficient permissions/credentials
3. Data validation fails repeatedly (not a transient error)
4. Retry strategy too aggressive or too passive

### Solution (Step-by-Step)

**Step 1: Distinguish Transient vs. Permanent Errors**
```php
class SendPaymentAction implements ShouldQueue
{
    public $tries = 5;

    public function handle(Payment $payment)
    {
        try {
            $this->processPayment($payment);
        } catch (TemporaryNetworkError $e) {
            // Transient: will retry automatically
            throw $e;
        } catch (InvalidPaymentDataException $e) {
            // Permanent: don't retry
            $payment->update(['status' => 'failed', 'error' => $e->getMessage()]);
            return;
        }
    }

    public function failed(Throwable $e)
    {
        // Called when all retries exhausted
        \Log::error("Payment failed permanently: {$e->getMessage()}");
        Notification::send(User::admins(), new PaymentFailedNotification($payment));
    }
}
```

**Step 2: Implement Smart Backoff**
```php
public function backoff(): array
{
    // Progressive backoff: 10s, 30s, 2min, 5min, 15min
    return [10, 30, 120, 300, 900];
}

public function retryUntil(): DateTime
{
    // Stop retrying after 24 hours
    return now()->addHours(24);
}
```

**Step 3: Check External Service Health**
```bash
# Test API connectivity
curl -v https://payment-api.example.com/health

# Check database status
php artisan tinker
> DB::connection()->getPdo()  # Verify connection
> DB::table('users')->count() # Quick query

# Verify credentials
# .env: Check API_KEY, API_SECRET, etc.
```

**Step 4: Enable Manual Retry Option**
```php
// Filament Action on JobMonitor resource
Tables\Actions\Action::make('retry')
    ->requiresConfirmation()
    ->action(function (JobMonitor $record) {
        // Re-dispatch original job with same payload
        $originalClass = $record->class_name;
        $originalClass::dispatch(...$record->original_payload);
        $record->update(['status' => 'retrying', 'attempts' => 0]);
    }),
```

**Step 5: Create Alerting System**
```php
// Monitor failed jobs
class CheckFailedJobsAction
{
    public function handle()
    {
        JobMonitor::where('status', 'failed')
            ->where('created_at', '>', now()->subHours(1))
            ->each(function ($job) {
                Notification::send(
                    User::admins(),
                    new JobPermanentlyFailedNotification($job)
                );
            });
    }
}

// Schedule in kernel.php
$schedule->call(new CheckFailedJobsAction())->everyMinute();
```

### Prevention

- [ ] Classify errors as transient vs. permanent in catch blocks
- [ ] Use `retryUntil()` to prevent indefinite retries
- [ ] Implement circuit breaker pattern for external services
- [ ] Log full error context for each retry attempt
- [ ] Create monitoring dashboard for failed jobs
- [ ] Test failure scenarios in unit/integration tests
- [ ] Document expected failures in code comments

### Reference

- [Retry Strategies](domain-01.md#patterns-e2a72c06ee)
- [Failure Handling](domain-01.md#patterns-e2a72c06ee)

---

## Error Category 4: Batch Processing Errors

**Symptoms:** Some jobs in batch succeed, others fail; inconsistent data; partial updates

### Error Pattern

```
Batch failure detected
Job failed but batch continues
Partial batch completion
Orphaned records from failed chunk
```

### Root Causes

1. No transaction boundaries; some writes succeed before error
2. Chunk jobs not idempotent (fail if re-run)
3. Batch failure callback not handling cleanup
4. Inter-chunk dependencies broken on partial failure

### Solution (Step-by-Step)

**Step 1: Wrap Chunk Processing in Transaction**
```php
class ProcessChunkAction implements ShouldQueue
{
    public function handle(array $chunk)
    {
        DB::transaction(function () use ($chunk) {
            foreach ($chunk as $item) {
                Item::findOrFail($item['id'])->update(['processed' => true]);
            }
        });
    }
}
```

**Step 2: Make Chunk Jobs Idempotent**
```php
// WRONG: Re-running creates duplicate entries
public function handle(array $chunk)
{
    foreach ($chunk as $data) {
        DB::table('results')->insert($data); // Duplicate on retry!
    }
}

// CORRECT: Use firstOrCreate pattern
public function handle(array $chunk)
{
    foreach ($chunk as $data) {
        Result::firstOrCreate(
            ['source_id' => $data['id']],
            $data
        );
    }
}
```

**Step 3: Implement Batch Failure Handling**
```php
$batch = Bus::batch($jobs)
    ->then(function (Batch $batch) {
        // Success
        BatchMonitor::create(['id' => $batch->id, 'status' => 'completed']);
    })
    ->catch(function (Batch $batch, Throwable $e) {
        // At least one job failed
        BatchMonitor::create(['id' => $batch->id, 'status' => 'failed', 'error' => $e->getMessage()]);

        // Optionally: retry failed jobs only
        $batch->failedJobs->each(fn($job) => $originalJobClass::dispatch(...$job->payload));
    })
    ->finally(function (Batch $batch) {
        // Always runs: cleanup, notifications
        Notification::send(User::admins(), new BatchCompletionNotification($batch));
    })
    ->dispatch();
```

**Step 4: Track Progress Independently**
```php
// In each chunk job
class ProcessChunkAction implements ShouldQueue
{
    public function handle(array $chunk)
    {
        DB::table('batch_progress')->updateOrCreate(
            ['batch_id' => $this->batchId, 'chunk_index' => $this->chunkIndex],
            ['status' => 'processing', 'started_at' => now()]
        );

        try {
            // Process chunk
            DB::table('batch_progress')->where('chunk_index', $this->chunkIndex)
                ->update(['status' => 'completed', 'completed_at' => now()]);
        } catch (Exception $e) {
            DB::table('batch_progress')->where('chunk_index', $this->chunkIndex)
                ->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
```

### Prevention

- [ ] Wrap all database operations in transactions
- [ ] Test chunk jobs with same data twice (idempotency test)
- [ ] Implement progress tracking independent of job completion
- [ ] Use `->catch()` and `->finally()` callbacks comprehensively
- [ ] Monitor batch progress dashboard in real-time
- [ ] Test batch failure scenarios (kill one job, verify recovery)

### Reference

- [Batch Processing Pattern](domain-01.md#patterns-e2a72c06ee)
- [Database Transactions](domain-02.md#best-practices-85c42c903f)

---

## Error Category 5: Memory Issues

**Symptoms:** Worker runs out of memory, jobs killed, "Allowed memory size exhausted"

### Error Pattern

```
PHP Fatal error: Allowed memory size of 134217728 bytes exhausted
Out of memory: Kill process
Memory leak detected in long-running process
```

### Root Causes

1. Loading too many records into memory at once
2. Unbounded loops accumulating data
3. Memory leak in third-party library
4. Worker not recycling between jobs (memory not released)

### Solution (Step-by-Step)

**Step 1: Process Data in Chunks, Not All at Once**
```php
// WRONG: Loads all records into memory
$users = User::all(); // ❌ Could be millions!
foreach ($users as $user) {
    // Process
}

// CORRECT: Chunk to limit memory usage
User::chunk(1000, function ($users) {
    foreach ($users as $user) {
        // Process
    }
});

// CORRECT: Use lazy cursor for even lower memory
User::lazy()->each(function ($user) {
    // Process one at a time
});
```

**Step 2: Unset/Clear Large Collections**
```php
class ProcessLargeDatasetAction implements ShouldQueue
{
    public function handle()
    {
        $dataset = $this->fetchData(); // 100MB dataset
        $results = [];

        foreach ($dataset as $item) {
            $results[] = $this->process($item);

            // Prevent memory accumulation
            if (count($results) > 10000) {
                $this->persistResults($results);
                $results = [];
            }
        }

        unset($dataset); // Explicitly free memory
        $this->persistResults($results);
    }
}
```

**Step 3: Configure Worker Memory Limit**
```bash
# Run worker with higher memory limit
php -d memory_limit=512M artisan queue:work

# Or in queue worker configuration
php artisan queue:work \
    --memory=512 \
    --timeout=3600 \
    --max-jobs=100 \
    --max-time=3600
```

**Step 4: Monitor Memory Usage**
```php
// Add to job for visibility
class ProcessDataAction implements ShouldQueue
{
    public function handle()
    {
        $initialMemory = memory_get_usage(true);
        \Log::info("Job started: " . ($initialMemory / 1024 / 1024) . "MB");

        // Process...

        $finalMemory = memory_get_usage(true);
        \Log::info("Job ended: " . ($finalMemory / 1024 / 1024) . "MB");
    }
}
```

**Step 5: Set Worker Recycling Options**
```bash
# Restart worker after processing 100 jobs (prevent memory creep)
php artisan queue:work --max-jobs=100

# Restart worker after 1 hour of running
php artisan queue:work --max-time=3600
```

### Prevention

- [ ] Always use `chunk()` or `lazy()` for large collections
- [ ] Test with realistic data volume (10K+, 100K+ records)
- [ ] Monitor worker memory usage in dashboard
- [ ] Set `--max-jobs` and `--max-time` flags to restart workers periodically
- [ ] Use profiling tools (Xdebug, Blackfire) to detect memory leaks
- [ ] Document expected memory consumption for each job

### Reference

- [Memory Management](domain-02.md#best-practices-85c42c903f)
- [Performance Optimization](domain-05.md#performance-optimization-8c37e64ed5)

---

## Error Category 6: Missed/Lost Jobs

**Symptoms:** Job dispatch called but never executed, orphaned jobs, silent failures

### Error Pattern

```
Job never appears in queue
No error, job just disappears
Worker crashed but recovery not automated
Dead-letter queue filling up
```

### Root Causes

1. Queue driver misconfigured (Redis key expiration, DB cleanup)
2. Worker crashed without error handling
3. Job payload corruption
4. Queue pruning deleting unprocessed jobs

### Solution (Step-by-Step)

**Step 1: Verify Queue Driver Health**
```bash
# Redis: check for key expiration
redis-cli MONITOR | grep "job" # Watch in real-time

# Database: verify jobs table exists and grows
php artisan tinker
> DB::table('jobs')->count()
> DB::table('failed_jobs')->count()

# Check for Redis TTL issues
> redis-cli TTL "queues:default"  # Should be -1 (no expiration)
```

**Step 2: Implement Dispatch Acknowledgment**
```php
// Log dispatch with tracking ID
class ProcessDataAction implements ShouldQueue
{
    public function __construct(private string $trackingId) {}

    public function handle()
    {
        // Log start with tracking ID for audit trail
        \Log::info("Job started", ['tracking_id' => $this->trackingId]);
    }
}

// On dispatch:
$trackingId = (string) Str::uuid();
ProcessDataAction::dispatch($trackingId);

// Store dispatch record
JobDispatch::create([
    'tracking_id' => $trackingId,
    'job_class' => 'ProcessDataAction',
    'dispatched_at' => now(),
]);
```

**Step 3: Monitor Queue Depth**
```php
// Alert if queue grows too large
$queueDepth = DB::table('jobs')->count();

if ($queueDepth > 10000) {
    Notification::send(User::admins(), new QueueBacklogAlert($queueDepth));
}
```

**Step 4: Implement Dead-Letter Handling**
```php
// Catch jobs stuck in failed state
class MonitorFailedJobsAction
{
    public function handle()
    {
        $oldFailed = DB::table('failed_jobs')
            ->where('failed_at', '<', now()->subDays(7))
            ->get();

        foreach ($oldFailed as $job) {
            // Archive to permanent storage for audit
            FailedJobArchive::create([
                'job_payload' => $job->payload,
                'exception' => $job->exception,
            ]);

            // Delete from queue
            DB::table('failed_jobs')->where('id', $job->id)->delete();
        }
    }
}

// Schedule: $schedule->call(new MonitorFailedJobsAction())->daily();
```

**Step 5: Ensure Worker Resilience**
```bash
# Use supervisor to auto-restart crashed workers
# /etc/supervisor/conf.d/laravel-worker.conf
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/laravel-worker.log
```

### Prevention

- [ ] Store dispatch events in database for audit trail
- [ ] Monitor queue depth with alerts for backlog
- [ ] Implement dead-letter handling to prevent permanent loss
- [ ] Use supervisor or systemd to auto-restart workers
- [ ] Test worker crash scenarios with graceful recovery
- [ ] Archive failed jobs for later investigation
- [ ] Set up alerting for queue driver errors

### Reference

- [Queue Driver Configuration](domain-07.md#configuration-ab78ec9b49)
- [Job Monitoring](domain-01.md#patterns-e2a72c06ee)
- [Failure Handling](domain-01.md#patterns-e2a72c06ee)

---

## Summary Table

| Error Category | Common Cause | Quick Fix |
|---|---|---|
| **Dispatch Failures** | Missing `ShouldQueue` or serialization | Implement interface, pass IDs |
| **Timeouts** | Too-low `$timeout` value | Increase timeout or optimize code |
| **Retry Exhaustion** | External service down | Check service health, distinguish transient vs. permanent |
| **Batch Errors** | No transaction wrapping | Wrap in `DB::transaction()` |
| **Memory Issues** | Loading all data at once | Use `chunk()` or `lazy()` |
| **Missed Jobs** | Queue driver misconfiguration | Monitor queue depth, implement dispatch tracking |

---

## Emergency Checklist

When a critical job failure occurs:

- [ ] Check worker is running: `ps aux | grep queue:work`
- [ ] Verify queue driver health (Redis/DB connectivity)
- [ ] Review failed_jobs table: `php artisan queue:failed`
- [ ] Check worker logs: `tail -f /var/log/laravel-worker.log`
- [ ] Verify job timeout: `$timeout` in job class + worker `--timeout` flag
- [ ] Review recent deployments for code changes
- [ ] Test job dispatch: `php artisan tinker; Action::dispatch(...)`
- [ ] Notify stakeholders of impact
- [ ] Restore queue if corrupted: `php artisan queue:restart`

---

## References

- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- [Patterns & Best Practices](domain-01.md#patterns-e2a72c06ee)
- [Configuration Guide](domain-07.md#configuration-ab78ec9b49)
- [Performance Optimization](domain-05.md#performance-optimization-8c37e64ed5)

---

**Document:** job-module-troubleshooting-guide.md
**Version:** 1.0
**Status:** Active (2026-07-28)


<a id="solutions-7578726ada"></a>

## solutions

Fonte `solutions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "solutions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "solutions"
issues: []
discussions: []
status: draft
~~~

</details>

# Soluzioni Tecniche - Modulo Job

## Problemi Identificati e Soluzioni

### 1. Gestione Code di Lavoro (`Modules/Job/Actions/ProcessJobAction.php`)
```php
// Problema: Gestione inefficiente delle code di lavoro
public function execute(Job $job) {
    // Processamento sincrono dei job
}

// Soluzione proposta:
class ProcessJobAction {
    public function execute(Job $job): void {
        $this->validateJob($job);

        match ($job->priority) {
            'critical' => $this->processCriticalJob($job),
            'high' => $this->processHighPriorityJob($job),
            'normal' => $this->processNormalJob($job),
            'low' => $this->processLowPriorityJob($job)
        };
    }

    private function processCriticalJob(Job $job): void {
        dispatch(new ProcessCriticalJob($job))
            ->onQueue('critical')
            ->allOnConnection('redis');
    }

    private function processHighPriorityJob(Job $job): void {
        dispatch(new ProcessHighPriorityJob($job))
            ->onQueue('high')
            ->delay(now()->addSeconds(5));
    }

    private function processNormalJob(Job $job): void {
        dispatch(new ProcessNormalJob($job))
            ->onQueue('default')
            ->delay(now()->addSeconds(30));
    }

    private function processLowPriorityJob(Job $job): void {
        dispatch(new ProcessLowPriorityJob($job))
            ->onQueue('low')
            ->delay(now()->addMinutes(5));
    }
}
```

### 2. Monitoraggio Job (`Modules/Job/Services/JobMonitoringService.php`)
```php
// Problema: Monitoraggio job non ottimizzato
public function monitor($job) {
    // Monitoraggio base dei job
}

// Soluzione proposta:
class JobMonitoringService {
    private $metrics;
    private $logger;

    public function trackJob(Job $job): void {
        $this->metrics->increment("jobs.processed", 1, [
            'type' => $job->type,
            'queue' => $job->queue,
            'status' => $job->status
        ]);

        $duration = $job->finished_at->diffInSeconds($job->started_at);
        $this->metrics->timing("jobs.duration", $duration, [
            'type' => $job->type
        ]);

        if ($duration > config('job.thresholds.duration')) {
            $this->logger->warning('Long running job detected', [
                'job_id' => $job->id,
                'duration' => $duration,
                'type' => $job->type
            ]);
        }
    }

    public function trackFailure(Job $job, Exception $e): void {
        $this->metrics->increment("jobs.failed", 1, [
            'type' => $job->type,
            'error' => get_class($e)
        ]);

        $this->logger->error('Job failed', [
            'job_id' => $job->id,
            'error' => $e->getMessage(),
            'stack_trace' => $e->getTraceAsString()
        ]);
    }
}
```

### 3. Gestione Retry (`Modules/Job/Services/RetryManager.php`)
```php
// Problema: Gestione retry non efficiente
public function retry($job) {
    // Retry immediato dei job falliti
}

// Soluzione proposta:
class RetryManager {
    public function handleRetry(Job $job, Exception $e): void {
        $retryStrategy = $this->determineRetryStrategy($job, $e);

        if ($retryStrategy->shouldRetry()) {
            $delay = $retryStrategy->getNextRetryDelay();

            dispatch(new RetryJob($job))
                ->onQueue($job->queue)
                ->delay($delay);

            $this->logRetryAttempt($job, $delay);
        } else {
            $this->handleFinalFailure($job);
        }
    }

    private function determineRetryStrategy(Job $job, Exception $e): RetryStrategy {
        return match (true) {
            $e instanceof TemporaryException => new ExponentialBackoffStrategy(),
            $e instanceof ResourceException => new LinearBackoffStrategy(),
            default => new NoRetryStrategy()
        };
    }

    private function logRetryAttempt(Job $job, int $delay): void {
        Log::info('Job scheduled for retry', [
            'job_id' => $job->id,
            'attempt' => $job->attempts,
            'delay' => $delay
        ]);
    }
}
```

## Ottimizzazioni Database

### 1. Indici e Struttura
```sql
-- In: database/migrations/optimize_job_tables.php
CREATE INDEX jobs_status_type_idx ON jobs (status, type, created_at);
CREATE INDEX job_logs_job_id_idx ON job_logs (job_id, created_at);
CREATE INDEX failed_jobs_queue_idx ON failed_jobs (queue) WHERE queue = 'default';
```

### 2. Query Optimization
```php
// In: Modules/Job/Models/Job.php
class Job extends Model {
    public function scopeActive($query) {
        return $query->where('status', 'active')
                    ->where('created_at', '>=', now()->subDays(7))
                    ->orderBy('priority', 'desc')
                    ->orderBy('created_at', 'asc');
    }

    public function scopeFailedJobs($query) {
        return $query->where('status', 'failed')
                    ->with('failureLog')
                    ->orderBy('failed_at', 'desc');
    }
}
```

## Cache Strategy

### 1. Cache Configuration
```php
// In: Modules/Job/Config/cache.php
return [
    'ttl' => [
        'job_status' => 300,      // 5 minutes
        'job_stats' => 1800,      // 30 minutes
        'job_config' => 3600      // 1 hour
    ],
    'tags' => [
        'jobs',
        'stats',
        'config'
    ]
];
```

### 2. Cache Implementation
```php
// In: Modules/Job/Services/JobCacheService.php
class JobCacheService {
    public function getJobStatus(string $jobId): ?array {
        return Cache::tags(['jobs'])
            ->remember("job_status_{$jobId}",
                config('job.cache.ttl.job_status'),
                fn() => $this->fetchJobStatus($jobId)
            );
    }

    public function getJobStats(): array {
        return Cache::tags(['stats'])
            ->remember('job_stats',
                config('job.cache.ttl.job_stats'),
                fn() => $this->calculateJobStats()
            );
    }
}
```

## Rate Limiting

### 1. Queue Rate Limits
```php
// In: Modules/Job/Services/QueueRateLimitService.php
class QueueRateLimitService {
    public function canProcessJob(string $queue): bool {
        $key = "queue:{$queue}:rate";

        return Redis::throttle($key)
            ->allow(config("job.limits.{$queue}.jobs_per_minute"))
            ->every(60)
            ->then(
                fn() => true,
                fn() => false
            );
    }

    public function trackJobProcessing(string $queue): void {
        Redis::incr("queue:{$queue}:processed");
        Redis::expire("queue:{$queue}:processed", 3600);
    }
}
```

## Monitoring

### 1. Queue Monitoring
```php
// In: Modules/Job/Monitoring/QueueMonitor.php
class QueueMonitor {
    public function trackQueueMetrics(): void {
        collect(config('job.queues'))->each(function($queue) {
            $size = Queue::size($queue);
            $processed = Redis::get("queue:{$queue}:processed") ?? 0;

            Metrics::gauge("queue.size", $size, ['queue' => $queue]);
            Metrics::counter("queue.processed", $processed, ['queue' => $queue]);

            if ($size > config("job.thresholds.{$queue}.size")) {
                Log::warning("Queue size threshold exceeded", [
                    'queue' => $queue,
                    'size' => $size
                ]);
            }
        });
    }
}
```

### 2. Job Health Check
```php
// In: Modules/Job/Health/JobHealthCheck.php
class JobHealthCheck extends Check {
    public function run(): Result {
        $failedJobs = Job::where('status', 'failed')
            ->where('failed_at', '>=', now()->subHour())
            ->count();

        $stuckJobs = Job::where('status', 'processing')
            ->where('started_at', '<=', now()->subHours(2))
            ->count();

        if ($failedJobs > config('job.thresholds.failed_jobs')) {
            return Result::failed("High number of failed jobs: {$failedJobs}");
        }

        if ($stuckJobs > 0) {
            return Result::failed("Found {$stuckJobs} stuck jobs");
        }

        return Result::ok();
    }
}
```

## Testing

### 1. Job Processing Tests
```php
// In: Modules/Job/Tests/Unit/ProcessJobTest.php
class ProcessJobTest extends TestCase {
    public function test_job_processing() {
        Queue::fake();

        $job = Job::factory()->create([
            'type' => 'test',
            'priority' => 'high'
        ]);

        app(ProcessJobAction::class)->execute($job);

        Queue::assertPushedOn('high', ProcessHighPriorityJob::class);
    }
}
```

### 2. Retry Tests
```php
// In: Modules/Job/Tests/Feature/RetryTest.php
class RetryTest extends TestCase {
    public function test_retry_strategy() {
        $job = Job::factory()->create();
        $exception = new TemporaryException('Test error');

        $manager = app(RetryManager::class);
        $manager->handleRetry($job, $exception);

        $this->assertDatabaseHas('jobs', [
            'id' => $job->id,
            'attempts' => 1
        ]);
    }
}
```

## Note di Implementazione

1. Priorità di Intervento:
   - Ottimizzazione gestione code
   - Implementazione monitoraggio avanzato
   - Miglioramento gestione retry
   - Implementazione rate limiting

2. Monitoraggio:
   - Tracciamento metriche code
   - Monitoraggio job falliti
   - Analisi performance
   - Alerting automatico

3. Manutenzione:
   - Pulizia job vecchi
   - Ottimizzazione indici
   - Review configurazioni
### Versione HEAD

### Versione HEAD

   - Aggiornamento strategie retry
## Collegamenti tra versioni di solutions.md
* [solutions.md](../../../../Gdpr/docs/wiki/reference/raccolta-diagnostica.md#solutions-7578726ada)
* [solutions.md](../../../xot/docs/solutions.md)
* [solutions.md](../../../job/docs/solutions.md)

### Versione Incoming

   - Aggiornamento strategie retry

---
### Versione Incoming

   - Aggiornamento strategie retry

---
