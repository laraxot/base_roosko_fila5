---
title: "Job · Storie e requisiti"
type: reference
qmd: "Job Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PRODUCT ROADMAP](#product-roadmap-fbc086303a) · `PRODUCT_ROADMAP.md`
- [SPRINT PLANNING](#sprint-planning-cdbcc9006c) · `SPRINT_PLANNING.md`
- [Indice BMAD — Job](#00-index-0e6117235f) · `bmad/00-index.md`
- [8.3: Seeder: `command` null (PHPStan `method.nonObject` / `return.type`)](#8-3-job-seeder-command-null-phpstan-0f9a3b7157) · `bmad/8.3-job-seeder-command-null-phpstan.md`
- [Job: BMAD dossier](#readme-5ed3023f34) · `bmad/README.md`
- [Architecture spine: Job (puntatore)](#job-module-d44d7450c0) · `bmad/architecture/job-module.md`
- [Job module architecture](#architecture-93fb08bfac) · `bmad/architecture.md`
- [Job: BMAD dossier](#bmad-dossier-155dd63c2b) · `bmad/bmad-dossier.md`
- [BMAD Planning: Job](#bmad-planning-355dbd317e) · `bmad/bmad-planning.md`
- [BMAD completion pack: Job](#completion-dc474e88b9) · `bmad/completion.md`
- [Job: indice BMAD](#index-8ccf085743) · `bmad/index.md`
- [Inventario Http/Livewire → Filament widget: Job](#livewire-inventory-2296922195) · `bmad/livewire-inventory.md`
- [Architecture: Job](#livewire-widget-architecture-e6c9bc4da1) · `bmad/livewire-widget-architecture.md`
- [Brainstorming: Job Artisan in widget](#livewire-widget-brainstorming-c8b308bfea) · `bmad/livewire-widget-brainstorming.md`
- [Conversione Livewire → widget: Job](#livewire-widget-conversion-0245a07aa2) · `bmad/livewire-widget-conversion.md`
- [Decision log: Job](#livewire-widget-decision-log-ffde0d1b90) · `bmad/livewire-widget-decision-log.md`
- [Epics: Job Livewire](#livewire-widget-epics-84ca95e082) · `bmad/livewire-widget-epics.md`
- [PRD: Job Livewire](#livewire-widget-prd-33d155a459) · `bmad/livewire-widget-prd.md`
- [Product brief: Job HTTP fuori](#livewire-widget-product-brief-c720f95d37) · `bmad/livewire-widget-product-brief.md`
- [Project context: Job Livewire](#livewire-widget-project-context-17f32edc3e) · `bmad/livewire-widget-project-context.md`
- [Tech spec: Job ritiro](#livewire-widget-tech-spec-ad798516f2) · `bmad/livewire-widget-tech-spec.md`
- [UX: Job](#livewire-widget-ux-66994ff207) · `bmad/livewire-widget-ux.md`
- [Piano di completamento — Job](#completion-plan-9f2d1a600b) · `bmad/plans/completion-plan.md`
- [Project context: Job](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [Riorganizzazione docs core Job](#docs-reorg-core-story-1bd6e99e38) · `bmad/stories/docs-reorg-core.story.md`
- [SettingPage di Job: le opzioni del worker avviato da worker:check](#setting-page-campi-reali-story-47a083e70a) · `bmad/stories/setting-page-campi-reali.story.md`
- [SettingPage di Job, pagina impostazioni senza campi](#setting-page-story-cf24d2eade) · `bmad/stories/setting-page.story.md`
- [BMAD Brainstorming: Job](#bmad-brainstorming-e796c49dcf) · `bmad-brainstorming.md`
- [Job Module: BMAD Stories & Remaining Work](#bmad-remaining-work-1595bb0913) · `bmad-remaining-work.md`
- [Job: completion backlog](#completion-backlog-ccc3d56ca6) · `completion-backlog.md`
- [Overflow history (ceiling 100)](#overflow-history-551bb2d4b6) · `digests/overflow-history.md`
- [Story condensate](#stories-log-3b3f08630c) · `digests/stories-log.md`
- [enterprise job system roadmap](#enterprise-job-system-roadmap-f3848e6ff7) · `enterprise-job-system-roadmap.md`

<a id="product-roadmap-fbc086303a"></a>

## PRODUCT ROADMAP

Fonte `PRODUCT_ROADMAP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRODUCT ROADMAP"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT ROADMAP"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Product Roadmap

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team
**Status:** In Development

---
## Vision Statement

To build a **comprehensive job queue and background processing system** that ensures reliable, scalable, and observable asynchronous task execution across the platform.

### Vision Pillars

1. **Reliability:** Guaranteed job execution
2. **Scalability:** Handle millions of jobs daily
3. **Observability:** Complete visibility into job status
4. **Flexibility:** Support diverse job types
5. **Efficiency:** Optimal resource utilization

---

## Quarterly Timeline (2026)

### Q1 2026 - Core Queue System
- Job queue infrastructure
- Basic job types
- Failure handling

### Q2 2026 - Advanced Features
- Job prioritization
- Scheduling
- Batch processing

### Q3 2026 - Observability
- Job monitoring dashboard
- Analytics
- Alerting

### Q4 2026 - Optimization
- Performance tuning
- Resource optimization
- Advanced patterns

---

## Now / Next / Later

### NOW
- [ ] Queue infrastructure setup
- [ ] Basic job processing
- [ ] Failure retry logic
- [ ] Job logging

### NEXT
- [ ] Job prioritization
- [ ] Scheduled jobs
- [ ] Batch operations
- [ ] Rate limiting

### LATER
- [ ] Advanced monitoring
- [ ] Predictive scaling
- [ ] Job dependencies
- [ ] Workflow orchestration

---

## Milestones

| Milestone | Target | Success Criteria |
|-----------|--------|------------------|
| **M1: Queue Live** | March 31, 2026 | Jobs processing reliably |
| **M2: Scheduling** | June 30, 2026 | Cron jobs working |
| **M3: Monitoring** | September 30, 2026 | Dashboard deployed |
| **M4: Scale** | December 31, 2026 | 1M+ jobs/day |

---

## Dependencies

| Module | Type |
|--------|------|
| **Activity** | Required |
| **Notify** | Optional |
| **Tenant** | Required |

---

## Success Metrics

| Metric | Q1 | Q2 | Q3 | Q4 |
|--------|-----|-----|-----|-----|
| **Jobs/Day** | 10K | 100K | 500K | 1M |
| **Success Rate** | 95% | 97% | 99% | 99.9% |
| **Processing Time** | 5s | 3s | 2s | 1s |
| **Failure Recovery** | 80% | 90% | 95% | 99% |

---

*Last Updated: March 12, 2026*


<a id="sprint-planning-cdbcc9006c"></a>

## SPRINT PLANNING

Fonte `SPRINT_PLANNING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SPRINT PLANNING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "SPRINT PLANNING"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Sprint Planning

**Module:** Job
**Sprint:** Sprint 1 (March 12-25, 2026)
**Version:** 1.0.0

---
## Sprint Goal

Implement core job queue infrastructure with basic processing and retry capabilities.

**Success Criteria:**
- ✅ Queue infrastructure deployed
- ✅ Jobs process successfully
- ✅ Retry logic working
- ✅ Basic logging in place
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| JOB-101 | Queue infrastructure | 8 |
| JOB-102 | Job processing | 5 |
| JOB-103 | Retry logic | 5 |
| JOB-104 | Job logging | 3 |
| JOB-105 | Basic monitoring | 5 |
| JOB-106 | Job tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| DevOps | 50% |
| QA | 50% |

**Capacity:** 28 story points

---

## Definition of Done

- Acceptance criteria met
- Code reviewed
- Tests passing
- Documentation updated

---

## Risks

| Risk | Mitigation |
|------|------------|
| **Queue failures** | Persistence, monitoring |
| **Performance** | Load testing, optimization |

---

*Last Updated: March 12, 2026*


<a id="00-index-0e6117235f"></a>

## Indice BMAD — Job

Fonte `bmad/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Indice BMAD — Job"
type: index
status: active
updated: 2026-11-16
module: Job
qmd: "indice BMAD Job audit purpose piano stories"
~~~

</details>

# Indice BMAD — Job

- [Purpose](./purpose.md)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/job-audit.md)
- [Architettura](raccolta-storie-e-requisiti.md#architecture-93fb08bfac)
- [Decision log](./decision-log.md)
- [Epics](./epics.md)
- [Brainstorming](./brainstorming.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [ECC audit](../../ecc/job-ecc-audit.md)
- [Story audit modulo](./stories/0031-module-bmad-audit.story.md)
- [ECC](../../ecc/00-index.md)
- [Purpose root](../purpose.md)


<a id="8-3-job-seeder-command-null-phpstan-0f9a3b7157"></a>

## 8.3: Seeder: `command` null (PHPStan `method.nonObject` / `return.type`)

Fonte `bmad/8.3-job-seeder-command-null-phpstan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 8.3-job-seeder-command-null-phpstan
slug: '8.3-job-seeder-command-null-phpstan'
epic: 'Job: seeder: command null (PHPStan method.nonObject)'
mod: 'Job, User, Xot'
status: 'todo'
date: '2026-10-21'
references:
  - 'laravel/Modules/Job/database/seeders/JobDatabaseSeeder.php'
  - 'laravel/Modules/User/database/seeders/UserSeeder.php'
  - 'laravel/Modules/User/database/seeders/UserMassSeeder.php'
  - 'laravel/Modules/User/database/seeders/RolesSeeder.php'
  - 'bashscripts/docs/prompts/11-phpstan.md'
~~~

</details>

# 8.3: Seeder: `command` null (PHPStan `method.nonObject` / `return.type`)

## Scopo (perché)
Nei seeder (Job, User, Roles) il valore di ritorno di `parent::command()` è `?Command`: quando la classe base non è eseguibile standalone (o quando `command` non è impostato) il valore è `null` e le chiamate successive (`->call()`, `->ask()`) falliscono a runtime. PHPStan lo segnala come `method.nonObject` / `return.type`: è un **bug di robustezza**, non un problema di stile: il seeder può crashare.

## Pattern di fix (DRY, riusabile)
- Estrarre un helper/trait condiviso in `Xot` (es. `XotBaseSeeder` o un'Action `ResolveSeedCommandAction`) che: (1) recupera il command con gestione del caso `null`; (2) se assente, esegue la logica del seeder in modo esplicito (loop su modelli) invece di fallire; (3) restituisce un tipo non-null.
- Applicare lo stesso pattern a `JobDatabaseSeeder`, `UserSeeder`, `UserMassSeeder`, `RolesSeeder`.

## Vincoli
- Nessun `mixed`; nessun silenziamento; nessun `migrate:fresh`; i seeder restano idempotenti.
- Verifica: `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Job --no-progress` e `Modules/User`.


<a id="readme-5ed3023f34"></a>

## Job: BMAD dossier

Fonte `bmad/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: BMAD dossier"
type: bmad-module-dossier
module: Job
status: baseline
updated: 2026-10-07
tags: [bmad, queues, scheduler, operations]
qmd: "Job module purpose architecture PRD epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
~~~

</details>

# Job BMAD dossier

## Kit BMAD owner (canonico)

- [BMAD Planning](../bmad-planning.md)
- [BMAD Brainstorming](raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- [Filament blueprint](../../bmad/filament-blueprint.md)
- [Project context](raccolta-storie-e-requisiti.md#project-context-ea3f0ed968)
- [Decision log](./decision-log.md)
**Purpose / product brief:** run and observe asynchronous work, imports, exports, retries and schedules without losing domain transactions.
**Architecture:** Laravel queues/jobs/actions with idempotency and after-commit dispatch; Job must not own Fixcity semantics.
**PRD:** queue health, retry/backoff, failed-job replay, scheduler visibility, import/export progress and safe cancellation.
**Epics:** worker reliability; operations dashboard; replay/retention.
**Discovered gaps:** candidate worker/failed_jobs/alerts are unverified; define idempotency keys, retention, replay ownership and RPO/RTO.
**Release gate:** injected failure, replay without duplication, queue-depth alert and runbook evidence.


<a id="job-module-d44d7450c0"></a>

## Architecture spine: Job (puntatore)

Fonte `bmad/architecture/job-module.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architecture spine: Job (puntatore)"
type: architecture
module: Job
status: pointer
related:
  - ../../ARCHITECTURE.md
  - ../livewire-widget-architecture.md
  - ../stories/12.3.root-hygiene-conflict-markers.story.md
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "architecture job job"
~~~

</details>

# Architecture Job

SSoT modulo: [../../architecture.md](raccolta-architettura.md#architecture-8f6366fd8e)

SSoT Livewire → Filament: [../livewire-widget-architecture.md](raccolta-storie-e-requisiti.md#livewire-widget-architecture-e6c9bc4da1)


<a id="architecture-93fb08bfac"></a>

## Job module architecture

Fonte `bmad/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job module architecture"
type: architecture
module: Job
status: approved
created: 2026-09-06
updated: 2026-09-22
qmd: "job module architecture queue schedule filament"
issues:
  - "https://github.com/laraxot/module_job_fila5/issues/54"
discussions:
  - "https://github.com/laraxot/module_job_fila5/discussions/55"
related:
  - "./bmad/livewire-widget-architecture.md"
  - "./bmad/livewire-inventory.md"
  - "../README.md"
tags: [docs, job]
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


<a id="bmad-dossier-155dd63c2b"></a>

## Job: BMAD dossier

Fonte `bmad/bmad-dossier.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: BMAD dossier"
type: bmad-dossier
module: Job
updated: 2026-10-07
tags: [bmad, job, queues, operations]
qmd: "Job module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
status: draft
~~~

</details>

# Job: BMAD dossier
## Product brief / PRD
Run imports, exports, notifications and scheduled work reliably without losing transactions.
## Architecture / UX / security
Laravel queue/jobs use after-commit dispatch, idempotency and safe replay; domain meaning stays with owner modules.
## Epics and stories
Worker reliability; failed-job operations; replay/retention.
## Gaps / release
Worker, failed_jobs, alerts, idempotency and RPO/RTO are not candidate-verified. Release requires failure injection and replay evidence.


<a id="bmad-planning-355dbd317e"></a>

## BMAD Planning: Job

Fonte `bmad/bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning: Job"
type: bmad-planning
status: active
module: Job
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, job]
qmd: "bmad planning job scopo onde filament"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Eseguire import/export, notifiche e lavori schedulati in modo affidabile senza perdere transazioni.

## Perché questo owner

- **Utenti:** operatore batch, developer, supervisor code
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- after-commit dispatch
- idempotency/replay
- Filament job managers

### Out
- significato di dominio Ticket/Blog
- business rules nei job

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Contratto after-commit + idempotency | Job |
| 2 | Failed job observability | Job |
| 3 | Import/export evidence | Job |

## Filament blueprint

Resource/widget di competenza:

- JobResource
- FailedJobResource
- ImportResource
- ExportResource

Dettaglio contratto: [filament-blueprint.md](./bmad/filament-blueprint.md).

## Second brain

- Costituzione sintetica: questo file + brainstorming gemello.
- Decisioni durature -> `docs/bmad/decision-log.md` (o dossier topic se gia esiste).
- QMD: indicizzare titoli/qmd; ownership resta nel modulo/tema.

## Definition of Done (planning)

- [ ] Scope in/out condiviso e non contraddetto dal codice owner
- [ ] Onde senza dipendenze circolari cross-owner
- [ ] Blueprint Filament aggiornato (o esplicitamente N/A)
- [ ] Link bidirezionali ai dossier/topic gia esistenti
- [ ] Nessun artefatto in `bmad-output/`


<a id="completion-dc474e88b9"></a>

## BMAD completion pack: Job

Fonte `bmad/completion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD completion pack: Job"
type: note
status: draft
updated: 2026-10-26
tags: [docs, job, bmad]
qmd: "bmad completion pack   job job"
~~~

</details>

# BMAD completion pack: Job

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: queues, schedules, retries and idempotency.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.


<a id="index-8ccf085743"></a>

## Job: indice BMAD

Fonte `bmad/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Job: indice BMAD
type: index
tags: [docs, bmad, job]
qmd: "Job indice BMAD documentazione"
status: draft
updated: 2026-10-09
~~~

</details>

# Job: indice BMAD

## Canonico

- [README BMAD](raccolta-storie-e-requisiti.md#readme-5ed3023f34)
- [Architettura](../../bmad/architecture)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](../../bmad/stories)
- [Wiki del modulo](..)

## Legacy da consultare, non da estendere

- [Integration storiche](../../_integration)
- [Chat](../chat/)
- [Raw/import](../../raw)
- [Roadmap storiche](../../roadmap)
- [Epiche duplicate](../epics/)

La documentazione nuova va in `docs/bmad/`; i documenti legacy restano referenziati finché una story dedicata non ne decide la migrazione.


<a id="livewire-inventory-2296922195"></a>

## Inventario Http/Livewire → Filament widget: Job

Fonte `bmad/livewire-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Inventario Http/Livewire → Filament widget: Job"
type: inventory
module: Job
status: verified
updated: 2026-09-22
track: campaign
related:
  - ./livewire-widget-conversion.md
  - ./livewire-widget-prd.md
  - ./livewire-widget-project-context.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-epics.md
  - ../stories/12.1.retire-job-http-livewire.story.md
  - ../../../Cms/docs/bmad/livewire-inventory.md
  - ../../Xot/docs/bmad/livewire-inventory.md
tags: [docs, job, bmad]
qmd: "inventario: livewire http → filament   modulo job job"
~~~

</details>

# Inventario: Livewire HTTP → Filament: modulo Job

**Solo documentazione. Nessun PHP toccato in questo audit.**

Questo file è la SSoT del modulo Job per la campagna di conversione Livewire → Filament widget. Formato e metodo sono ripresi da [Modules/Cms/docs/bmad/livewire-inventory.md](../../../../Cms/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195) e [Modules/Xot/docs/bmad/livewire-inventory.md](../../Xot/docs/bmad/livewire-inventory.md).

Differenza rispetto a Cms/Xot: in Job **esistono mount reali** (`<livewire:...>` in viste Blade), quindi la classificazione non è "tutto orfano": un componente è montato dentro una pagina del panel `job::admin`, gli altri solo in viste legacy `adm_theme` prive di renderer.

## Metodo (codice, non assunzione)

```bash
find Modules/Job/app/Http/Livewire -type f -name '*.php'
cat Modules/Job/app/Http/Livewire/_components.json
grep -rn "livewire:(job|schedule|broad)" laravel/ --include='*.blade.php'   # esclusi vendor/node_modules
grep -rn "@livewire" Modules/Job --include='*.blade.php' --include='*.php'
grep -rn "Modules\\\\Job\\\\Http\\\\Livewire" laravel/ --include='*.php'
grep -rn "registerRenderHook\|->renderHook(" Modules app --include='*.php'  # escluso vendor
find Modules/Job/app/Filament/Widgets -type f
find Modules/Job/app/Providers -type f -name '*.php'
ls Modules/Job/resources/views/pages                                       # Folio
cat Modules/Job/routes/web.php Modules/Job/routes/api.php
git status --short -- laravel/Modules/Job/app/Http/Livewire                # stato worktree vs HEAD
```

## Registro alias: piatto, globale, senza prefisso modulo

`Modules/Xot/app/Providers/XotBaseServiceProvider.php:140-145` chiama `registerLivewireComponents()` con `$prefix = ''` per ogni modulo. `RegisterLivewireComponentsAction.php:15-22` delega a `GetComponentsAction`, che calcola il nome con `Str::slug(Str::snake(...))` su path relativo + classe (`GetComponentsAction.php:83-95`) e lo registra via `Livewire::component($comp->name, $comp->ns)`: **registro globale piatto**, nessun namespace `job::`. La cache su disco è `Modules/Job/app/Http/Livewire/_components.json`.

Stato verificato di `_components.json` (2026-09-22): **3 alias**: `job.status` → `Modules\Job\Http\Livewire\Job\Status`, `schedule.crud` → `...\Schedule\Crud`, `schedule.status` → `...\Schedule\Status`. Nessun alias `broad`.

## Classi trovate (3 su disco; Broad ritirato)

### `Modules\Job\Http\Livewire\Broad`: ritirato

**Verificato 2026-09-22:** `app/Http/Livewire/Broad.php` assente; `resources/views/livewire/broad.blade.php` assente; `_components.json` elenca solo `job.status`, `schedule.crud`, `schedule.status`. `rg 'dd\\(' app/Http/Livewire` = zero. Story [12.1](raccolta-storie-e-requisiti-parte-b.md#12-1-retire-job-http-livewire-story-d488491363) resta `done`.

Un audit del 21/09 aveva visto i tre artefatti tornare sul disco (restore vs HEAD). Lo stato attuale **non** li contiene.

### `Modules\Job\Http\Livewire\Job\Status`

File: `app/Http/Livewire/Job/Status.php` (189 righe), vista `resources/views/livewire/job/status.blade.php` (60 righe).

- `mount()` (righe 34-56) esegue `Artisan::call('queue:monitor')` e `worker:check`, conta `Job`/`FailedJob`/`JobBatch`, legge `QUEUE_CONNECTION` (Exception se `false`, riga 46).
- `render()` (righe 58-143) → `job::livewire.job.status`, passa `$acts` = lista di comandi `queue:*` (righe 62-135).
- `saveEnv()` (righe 154-171) **riscrive fisicamente `.env`**: `File::get`/`Str::replace`/`File::put` su `QUEUE_CONNECTION` + `putenv`: side effect distruttivo da HTTP.
- `artisan(string $cmd)` (righe 173-179) esegue `queue:{cmd}` arbitrario da una chiamata Livewire.
- `dummyAction()` (righe 181-188) accoda 1000 `DummyAction`.
- La vista espone il selettore connessione `wire:model.lazy="form_data.conn"` (riga 41) e i bottoni acts (righe 53-58).

Alias `job.status`. **Montato in una pagina Filament reale**: `resources/views/filament/pages/job-monitor.blade.php:7` (`<livewire:job.status>` dentro `<x-filament::page>`), vista della page `Modules\Job\Filament\Pages\JobMonitor` (`app/Filament/Pages/JobMonitor.php:11`), auto-scoperta dal panel `job::admin` via `discoverPages` (`XotBasePanelProvider.php:130-133`). Secondo mount nella vista legacy `admin/home.blade.php:9` (vedi tabella sotto: non raggiungibile).

### `Modules\Job\Http\Livewire\Schedule\Status`

File: `app/Http/Livewire/Schedule/Status.php` (101 righe), vista `resources/views/livewire/schedule/status.blade.php` (21 righe, usa `<x-filament::section>`: markup pensato per contesto Filament).

- `render()` (righe 26-71) → `job::livewire.schedule.status`; acts = `job:schedule-list`, `schedule:clear-cache|list|run|test|work`, `schedule-monitor:sync|list` (righe 30-63).
- `artisan(string $cmd)` (righe 73-79) esegue **qualsiasi** comando Artisan da HTTP: nessun whitelist a runtime oltre la lista `$acts` renderizzata.
- `getScheduledJobs()` (righe 84-100) legge `Schedule::events()`.

Alias `schedule.status`. Montato solo in viste legacy `adm_theme`: `admin/home.blade.php:12`, `admin/acts/schedule_status.blade.php:9`, `admin/acts/schedule_manager.blade.php:9`. Test: `tests/Unit/JobExecuteCoverage50Test.php:400` istanzia la classe e chiama `getScheduledJobs()`.

### `Modules\Job\Http\Livewire\Schedule\Crud`

File: `app/Http/Livewire/Schedule/Crud.php` (118 righe), vista `resources/views/livewire/schedule/crud.blade.php` (89 righe).

- `getFrequencies()` (righe 30-46) legge `config('totem.frequencies')`.
- `render()` (righe 48-63) → `job::livewire.schedule.crud` con `Task::paginate(20)` (riga 51).
- `taskCreate()` (righe 65-68) dispatch `modal.open` verso l'alias `modal.schedule.create`: **alias inesistente**: nessuna classe `Modal\Schedule\Create` sotto `Http/Livewire`, le 4 entry di `_components.json` non la coprono. Il bottone "New Task" della vista (riga 75) fallirebbe a runtime.
- La vista contiene markup rotto: `wire:click="executeTask('{{ $task-> }}')"` (riga 55): espressione Blade incompleta.
- `executeTask()` (righe 112-117) via `ExecuteTaskAction`; `getCommands()` (righe 75-110) enumera tutti i comandi Artisan.

Alias `schedule.crud`. Montato solo in `admin/home/acts/task.blade.php:8`: raggiungibile solo tramite la riscrittura `::panels.actions.*-action` → `::admin.home.acts.*` di `GetViewAction.php:67-71`, che richiede una classe `*Action` sotto `app/Filament/Panels/Actions/`: **in Job questa directory non esiste** (`find Modules/Job -type d -iname '*panel*'` = vuoto). Unico riferimento "panels" nel modulo è la stringa vista `filament-panels::resources.pages.list-records` in `ScheduleResource/Pages/ViewSchedule.php:33`, non correlata. Referenza documentale (non codice): `docs/components/schedule-crud-component.md:50`.

## Verifica del montaggio: tabella repo-wide

| Meccanismo | Dove si cerca | Esito |
|---|---|---|
| `<livewire:job.status>` | grep `livewire:(job|schedule|broad)` su tutto `laravel/` | 2 hit: `resources/views/filament/pages/job-monitor.blade.php:7` (**vivo**: è il body della Filament Page `JobMonitor` nel panel `job::admin`, path `job/admin`) e `resources/views/admin/home.blade.php:9` (legacy, vedi sotto) |
| `<livewire:schedule.status>` | idem | 3 hit, tutte viste legacy `adm_theme`: `admin/home.blade.php:12`, `admin/acts/schedule_status.blade.php:9`, `admin/acts/schedule_manager.blade.php:9` |
| `<livewire:schedule.crud>` | idem | 1 hit: `admin/home/acts/task.blade.php:8` (legacy, rewrite-only, irraggiungibile: vedi sopra) |
| `broad` (tag o `@livewire`) | idem + grep `broad` | **zero mount** in tutto il repo (solo falsi positivi vendor). Alias registrato ma mai montato |
| `@livewire(...)` | `grep -rn "@livewire" Modules/Job` | zero hit nel modulo (i chiamanti usano solo tag `<livewire:...>`) |
| FQCN | `grep "Modules\\Job\\Http\\Livewire"` | solo self-namespace, il test `JobExecuteCoverage50Test.php` (righe 35, 303, 400), la doc `docs/components/schedule-crud-component.md:50` e `coverage.xml` autogenerato |
| Render hook nel chrome Filament | `grep registerRenderHook/->renderHook( Modules app` (vendor escluso) | Unico hook: `XotBasePanelProvider.php:110-122`: script JS anti-bfcache scoped alla pagina Login, non monta componenti. Nessun altro provider Filament di Job esiste: `app/Providers/Filament/AdminPanelProvider.php` è 12 righe (solo `$module = 'Job'`, riga 11) |
| Rotta esplicita | `Modules/Job/routes/web.php`, `api.php` | `web.php` vuota (solo `declare(strict_types=1)`); `api.php` solo commenti. Nessuna rotta verso componenti Livewire |
| Folio/Volt | `Modules/Job/resources/views/pages` | **directory inesistente**. `FolioVoltServiceProvider` (Cms, righe 141-169) registra `<module>/resources/views/pages` per ogni modulo che ce l'ha: Job non contribuisce rotte Folio |
| Viste `admin/**` legacy | grep renderer di `job::admin.home` / `job::admin.acts.*` | **Nessun controller/rotta/provider le renderizza**: il modulo non ha controller (`app/Http/Controllers/` vuoto), l'unico `home.acts` del repo è la regola di riscrittura di `GetViewAction.php:68` (che copre solo `admin.home.acts.*`, non `admin.acts.*`, e solo da classi `panels.actions.*-action` assenti in Job). Inoltre estendono `adm_theme::layouts.app` e `register_adm_theme` è `false` in `Modules/Tenant/config/xra.php:16` |

Conclusione: **un solo mount vivo in tutto il modulo**: `job.status` dentro `JobMonitor`. Tutti gli altri tag `<livewire:...>` vivono in viste `admin/**` prive di qualsiasi punto di ingresso (stessa situazione documentata per `admin/acts/` nell'inventario Xot).

## Widget/pagine Filament esistenti nel modulo Job

`find Modules/Job/app/Filament/Widgets -type f` → 2 file:

| Classe | File | Contenuto | Montaggio |
|---|---|---|---|
| `ClockWidget` | `app/Filament/Widgets/ClockWidget.php` (112 righe) | `XotBaseWidget`, vista `job::filament.widgets.clock-widget` (riga 25), `beginProcess()` lancia `php artisan queue:listen --timeout=0` via `Process` (riga 37) | Auto-scoperto: `discoverWidgets` su `app/Filament/Widgets` (`XotBasePanelProvider.php:134-137`); referenziato anche da `JobStatus::getHeaderWidgets()` (`app/Filament/Pages/JobStatus.php:17-22`) |
| `QueueListenWidget` | `app/Filament/Widgets/QueueListenWidget.php` (112 righe) | Gemello strutturale di ClockWidget: `Process::start('php artisan queue:listen')` (riga 37), streaming via `$this->stream` | Auto-scoperto idem |

**Gemello funzionale rilevante: `Filament\Pages\JobStatus`** (`app/Filament/Pages/JobStatus.php`, 126 righe). È una `XotBasePage` nativa che replica il contratto di `Job\Status` Livewire: stesso metodo `artisan($cmd)` (righe 24-29), stessa tabella acts `queue:*` (righe 41-125, specchio di `Status.php:62-135`), header widget `ClockWidget` (righe 17-22). Differenze: non copre il selettore `QUEUE_CONNECTION`/`saveEnv` (scrittura `.env`) né `dummyAction()`; aggiunge `worker:check` e `route:list` (righe 116-123). È quindi un **gemello parziale: pagina, non widget**.

`ScheduleResource` (`app/Filament/Resources/ScheduleResource.php:37`, model `Schedule`) copre il CRUD delle schedule lato Filament ma **non** è un gemello di `Schedule\Crud` (che pagina `Modules\Job\Models\Task`, modello diverso) né di `Schedule\Status` (che è un Artisan-runner, non un CRUD).

## Classificazione

| Classe | Alias | Mount vivi | Gemello Filament | Cluster | Nota |
|---|---|---|---|---|---|
| `Http\Livewire\Broad` | `broad` | nessuno | nessuno | **C** | Orfano registrato con `dd('fine')` (riga 39). Ritiro già prescritto da story 12.1 ma **regredito su disco**: riaprire/verificare |
| `Http\Livewire\Job\Status` | `job.status` | `job-monitor.blade.php:7` (panel `job::admin`) | `Filament\Pages\JobStatus` (pagina, gemello parziale) | **B** | Duplicato da una Filament Page nativa: il componente HTTP va ritirato insieme a `JobMonitor`/`job-monitor.blade.php`, che senza di esso diventano ridondanti. La forma full-page e il rischio Artisan/.env escludono comunque la conversione in widget |
| `Http\Livewire\Schedule\Status` | `schedule.status` | nessuno (3 tag in viste legacy irraggiungibili) | nessuno | **C** | Artisan-runner `schedule:*`; mount solo in `admin/**` morte. Coperto dal test coverage, non da UI |
| `Http\Livewire\Schedule\Crud` | `schedule.crud` | nessuno (1 tag in vista rewrite-only irraggiungibile) | `ScheduleResource` = overlap parziale, modello diverso | **C** | Vista con Blade rotto (riga 55) e dispatch verso alias modale inesistente: di fatto dead code |

**Cluster A: zero candidati.** Nessun componente Job è montato in posizione chrome-widget (render hook, dashboard, header/footer widget). L'unico mount vivo (`job.status` in `JobMonitor`) occupa il **body intero di una pagina**, non uno slot widget: e il PRD vieta esplicitamente un Artisan-runner con `queue:clear`/`saveEnv` in un widget auto-scoperto (FR-J003, FR-J004 in [livewire-widget-prd.md](raccolta-storie-e-requisiti.md#livewire-widget-prd-33d155a459)).

**Cluster B: 1 candidato al ritiro.** `Job\Status` è duplicato dalla pagina Filament `JobStatus` (gemello funzionale parziale: manca il selettore connessione e `dummyAction`, entrambi valutabili come feature da portare o da abbandonare consapevolmente). La conversione non è "verso widget" ma "verso la pagina nativa già esistente": ritirare `Job\Status` + `JobMonitor` + `job-monitor.blade.php` quando il gap residuo è stato deciso.

**Cluster C: 3 componenti, esclusi.** `Broad` (orfano, P0 `dd`), `Schedule\Status` e `Schedule\Crud` (mount solo in viste legacy `adm_theme` senza renderer; shape = admin tool a tutto schermo, non frammento di chrome). Nessuno è un widget candidato.

## Verdetto

- **Zero story di conversione** (nessun candidato Cluster A reale), coerente col verdetto di Cms.
- **Una story di ritiro da riaprire**: 12.1 è `done` su carta ma il worktree è tornato allo stato pre-ritiro: `Broad.php`, `broad.blade.php`, alias `broad` in `_components.json` e il test originale sono tutti presenti e git-clean (ripristino del 21/09 ore 16:15). Il `dd('fine')` è di nuovo un P0 latente: alias registrato globalmente, trigger via evento Echo pubblico.
- **Candidato Cluster B documentato**: `Job\Status`/`JobMonitor` → `JobStatus` (pagina nativa). Gate: decidere il destino di `saveEnv` (scrittura `.env` da UI: probabilmente da non portare) e `dummyAction`.
- Follow-up igienico (non bloccante): le 5 viste `admin/**` con tag `<livewire:...>` sono irraggiungibili; `Schedule\Crud` ha vista rotta e dispatch verso alias inesistente.

## Riferimenti correlati (non SSoT, coerenti col verdetto)

- [livewire-widget-conversion.md](raccolta-storie-e-requisiti.md#livewire-widget-conversion-0245a07aa2): puntatore al canone
- [livewire-widget-architecture.md](raccolta-storie-e-requisiti.md#livewire-widget-architecture-e6c9bc4da1)
- [livewire-widget-brainstorming.md](raccolta-storie-e-requisiti.md#livewire-widget-brainstorming-c8b308bfea)
- [livewire-widget-decision-log.md](raccolta-storie-e-requisiti.md#livewire-widget-decision-log-ffde0d1b90)
- [livewire-widget-epics.md](raccolta-storie-e-requisiti.md#livewire-widget-epics-84ca95e082)
- [livewire-widget-prd.md](raccolta-storie-e-requisiti.md#livewire-widget-prd-33d155a459)
- [livewire-widget-product-brief.md](raccolta-storie-e-requisiti.md#livewire-widget-product-brief-c720f95d37)
- [livewire-widget-project-context.md](raccolta-storie-e-requisiti.md#livewire-widget-project-context-17f32edc3e)
- [livewire-widget-tech-spec.md](raccolta-storie-e-requisiti.md#livewire-widget-tech-spec-ad798516f2)
- [livewire-widget-ux.md](raccolta-storie-e-requisiti.md#livewire-widget-ux-66994ff207)
- [12.1.retire-job-http-livewire.story.md](raccolta-storie-e-requisiti-parte-b.md#12-1-retire-job-http-livewire-story-d488491363): story di ritiro (stato da verificare, vedi regressione sopra)

## Successo

- [x] Inventario completo del modulo (4 classi, verificate riga per riga)
- [x] Verifica montaggio in tutto il repo: tag Blade, `@livewire`, FQCN, render hook, rotte, Folio/Volt
- [x] Alias derivati dal codice di registrazione reale (`_components.json` + `GetComponentsAction`), non assunti
- [x] Gemelli Filament verificati (`Widgets/` = `ClockWidget`, `QueueListenWidget`; pagina `JobStatus` = gemello parziale di `Job\Status`)
- [x] Nessuna story di conversione creata (zero candidati Cluster A); regressione story 12.1 segnalata invece di coperta


<a id="livewire-widget-architecture-e6c9bc4da1"></a>

## Architecture: Job

Fonte `bmad/livewire-widget-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architecture: Job"
type: architecture
module: Job
related:
  - ./livewire-widget-prd.md
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "architecture job job"
~~~

</details>

# Architecture Job

```
QueueListenWidget / ClockWidget → restano (XotBaseWidget, discoverWidgets)
JobStatus (Filament Page)      → gemello nativo di Job\Status (Cluster B)
Http/Livewire/*                → ritiro: Broad (dd), Schedule\*, Job\Status via 12.x
Futuro monitor Artisan         → Filament Page + policy, non discoverWidgets
```

Zero candidati Cluster A: vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).


<a id="livewire-widget-brainstorming-c8b308bfea"></a>

## Brainstorming: Job Artisan in widget

Fonte `bmad/livewire-widget-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorming: Job Artisan in widget"
type: brainstorming
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "brainstorming job"
~~~

</details>

# Brainstorming

Scartato: dashboard card `queue:clear`. Scelto: ritiro orfani; tool pericolosi = Page + policy. Audit 2026-09-21: `JobStatus` Page già replica gli acts di `Job\Status` → Cluster B (ritiro, non conversione). Zero Cluster A.


<a id="livewire-widget-conversion-0245a07aa2"></a>

## Conversione Livewire → widget: Job

Fonte `bmad/livewire-widget-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conversione Livewire → widget: Job"
type: pointer
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "job   canone job"
~~~

</details>

# Job: canone

SSoT: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195). Verdetto audit 2026-09-21: **zero candidati Cluster A**: nessun componente Job è montato in uno slot widget del chrome Filament. `Job\Status` è Cluster B (gemello parziale: Filament Page `JobStatus`, non widget). `Broad` è di nuovo presente su disco con `dd('fine')` (regressione story 12.1). Non montare Artisan `queue:clear` in un widget scoperto.


<a id="livewire-widget-decision-log-ffde0d1b90"></a>

## Decision log: Job

Fonte `bmad/livewire-widget-decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision log: Job"
type: decision-log
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "decision log job"
~~~

</details>

# Decision log

## [2026-09-21] Ritiro Broad per `dd`

Docs only.

## [2026-09-21] Audit inventario: zero Cluster A, Broad regredito

Verifica repo-wide ([livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)): `Job\Status` montato solo nel body di `JobMonitor` (gemello pagina `JobStatus` → Cluster B); `Schedule\Status`/`Schedule\Crud` solo in viste `admin/**` irraggiungibili (Cluster C); `Broad` presente su disco nonostante story 12.1 `done`. Nessuna conversione in widget: Artisan-runner + scrittura `.env` non sono materiale da `XotBaseWidget`.


<a id="livewire-widget-epics-84ca95e082"></a>

## Epics: Job Livewire

Fonte `bmad/livewire-widget-epics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epics: Job Livewire"
type: epics
module: Job
related:
  - ../stories/12.1.retire-job-http-livewire.story.md
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "epic 12 job"
~~~

</details>

# Epic 12

Nessuna story di conversione: zero candidati Cluster A (vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)).

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro Broad + gate orfani Status/Crud | **done (ri-verificato 2026-09-22):** `Broad.php` assente, `_components.json` senza `broad`, `dd(` zero in Livewire |
| 12.2 (proposta, docs only) | Ritiro Cluster B: `Job\Status` + `JobMonitor`/`job-monitor.blade.php` → pagina nativa `JobStatus` (decidere gap `saveEnv`/`dummyAction`) | candidate |
| 12.3 | Marker conflitto README + igiene root | **done**: [story](../../bmad/stories/12.3.root-hygiene-conflict-markers.story.md) |


<a id="livewire-widget-prd-33d155a459"></a>

## PRD: Job Livewire

Fonte `bmad/livewire-widget-prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRD: Job Livewire"
type: prd
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "prd job job"
~~~

</details>

# PRD Job

### FR-J001 [MUST] `Broad.php` assente (contiene `dd`). **Verificato 2026-09-22:** file assente, alias `broad` assente da `_components.json`, `dd(` zero in `Http/Livewire`.
### FR-J002 [MUST] `Schedule\Status`/`Schedule\Crud` assenti: grep chiamanti vivi = zero (solo viste `admin/**` irraggiungibili). `Job\Status` ha un chiamante vivo (`job-monitor.blade.php:7`): ritiro subordinato al gemello `JobStatus` (Cluster B, FR-J005).
### FR-J003 [SHOULD] Se il prodotto vuole di nuovo queue monitor: pagina Filament, non widget KPI, auth super-admin.
### FR-J004 [MUST] Non copiare `putenv` / `queue:clear` in un widget scoperto in dashboard.
### FR-J005 [SHOULD] Cluster B: ritirare `Job\Status`+`JobMonitor` a favore della pagina nativa `JobStatus`, dopo decisione su `saveEnv`/`dummyAction`.


<a id="livewire-widget-product-brief-c720f95d37"></a>

## Product brief: Job HTTP fuori

Fonte `bmad/livewire-widget-product-brief.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product brief: Job HTTP fuori"
type: product-brief
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "brief job"
~~~

</details>

# Brief

Togliere `Broad` (di nuovo presente con `dd`) e gli HTTP orfani `Schedule\Status`/`Schedule\Crud`. `Job\Status` va ritirato verso la pagina Filament `JobStatus` già esistente (Cluster B), non convertito in widget. Queue live resta `QueueListenWidget`. Metrica: `Http/Livewire` vuoto; zero `dd(` nei componenti UI; zero tag `<livewire:*>` residui in viste `admin/**` morte.


<a id="livewire-widget-project-context-17f32edc3e"></a>

## Project context: Job Livewire

Fonte `bmad/livewire-widget-project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: Job Livewire"
type: constitution
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "context job job"
~~~

</details>

# Context Job

Job è code asincrono. L’UI admin è Filament (code, schedule). HTTP che lancia Artisan è un admin tool, non un fragment menu. `dd()` in Broad è un incidente in attesa: ed è di nuovo su disco (regressione 12.1, vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)). Registro alias Livewire piatto e globale (`XotBaseServiceProvider::registerLivewireComponents`, prefix `''`): un file in `Http/Livewire` è sempre esposto anche senza mount.


<a id="livewire-widget-tech-spec-ad798516f2"></a>

## Tech spec: Job ritiro

Fonte `bmad/livewire-widget-tech-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Tech spec: Job ritiro"
type: tech-spec
module: Job
related:
  - ./livewire-widget-prd.md
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "tech spec job job"
~~~

</details>

# Tech spec Job

Stato verificato (audit [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)):

1. `Broad.php` + `livewire/broad.blade.php` + entry `broad` in `_components.json`: **presenti di nuovo**: ritiro 12.1 da rieseguire e committare.
2. Alias reali (registro piatto, prefix `''`): `broad`, `job.status`, `schedule.crud`, `schedule.status`. Grep temi/base su questi nomi, non su `job.broad`.
3. Chiamanti vivi: solo `job.status` in `filament/pages/job-monitor.blade.php:7` → Cluster B, ritiro condizionato a `JobStatus` Page. `Schedule\*`: solo viste `admin/**` irraggiungibili → rimozione viste + classi.
4. Aggiornare `tests/Unit/JobExecuteCoverage50Test.php` (righe 35, 303, 400 referenziano le classi).
5. PHPStan sui file toccati. Non toccare neon.


<a id="livewire-widget-ux-66994ff207"></a>

## UX: Job

Fonte `bmad/livewire-widget-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UX: Job"
type: ux-design
module: Job
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, job, bmad]
qmd: "ux job"
~~~

</details>

# UX

Unico impatto visivo possibile: `job.status` è il body della pagina `JobMonitor` (`job::admin`). Il ritiro Cluster B sostituisce quel contenuto con la pagina nativa `JobStatus` (stessa tabella acts `queue:*`, stesso chrome Filament) → nessuna regressione percepita. `Schedule\*` e `Broad` non sono montati in nessuna UI raggiungibile: rimozione invisibile. Queue UI resta `QueueListenWidget`/`ClockWidget`.


<a id="completion-plan-9f2d1a600b"></a>

## Piano di completamento — Job

Fonte `bmad/plans/completion-plan.md`

# Piano di completamento — Job

## Scopo
Eseguire lavoro asincrono e operazioni pesanti senza bloccare l'utente, con osservabilità e retry controllati.

## Piano BMAD

1. Mappare comandi, job, scheduler, code, retry, failure e superfici Filament.
2. Verificare idempotenza, payload tipizzati, timeout, locking e comportamento in caso di errore.
3. Eliminare API deprecate e rendere le configurazioni leggibili dal pannello senza inventare opzioni.
4. Verificare `SettingPage`, test di scheduler e integrazione con queue Laravel.
5. Chiudere PHPStan, PHPMD, PHP Insights, Pest e documentazione operativa.

## Criteri di accettazione
Un job fallito è diagnosticabile e ritentabile senza duplicare effetti; lo scheduler è testabile e la UI riflette lo stato reale.


<a id="project-context-ea3f0ed968"></a>

## Project context: Job

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: Job"
type: constitution
module: Job
track: quick-flow
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, job]
qmd: "project context job costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione: Job

Eseguire import/export, notifiche e lavori schedulati in modo affidabile senza perdere transazioni.

## Utenti

operatore batch, developer, supervisor code

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](../../bmad/filament-blueprint.md)


<a id="docs-reorg-core-story-1bd6e99e38"></a>

## Riorganizzazione docs core Job

Fonte `bmad/stories/docs-reorg-core.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Riorganizzazione docs core Job"
type: story
tags: [docs, bmad, job, reorganization]
qmd: "riorganizzazione docs core Job"
status: draft
updated: 2026-10-09
~~~

</details>

# Story: riorganizzazione docs core: Job

- **ID:** `2026-10-09-docs-reorg-core-job`
- **Status:** done
- **Scope:** sola documentazione del modulo Job.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](raccolta-storie-e-requisiti.md#index-8ccf085743).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../../bmad/architecture), [`brainstorming`](../brainstorming/), [`epics`](../epics/), [`stories`](../../bmad/stories), [`docs/wiki`](..).

Legacy: [`docs/_integration`](../../_integration), [`docs/chat`](../../chat/), [`docs/raw`](../../raw), [`docs/roadmap`](../../roadmap). `docs/bmad/epics` è canonica ma contiene anche materiale storico da riesaminare.

## Esito

Le varianti esistenti non sono state fuse automaticamente: manca una prova sufficiente per stabilire quale contenuto prevalga.


<a id="setting-page-campi-reali-story-47a083e70a"></a>

## SettingPage di Job: le opzioni del worker avviato da worker:check

Fonte `bmad/stories/setting-page-campi-reali.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SettingPage di Job: le opzioni del worker avviato da worker:check"
status: done
module: Job
type: story
qmd: "Job SettingPage worker:check queue:work tries timeout sleep JobConfigData BuildQueueWorkerCommandAction"
related:
  - ../../../../Xot/docs/bmad/stories/setting-page-campi-reali.story.md
  - ./setting-page.story.md
~~~

</details>

# SettingPage di Job: le opzioni del worker avviato da worker:check

## Fase BMAD

Build, dentro la story madre di Xot [setting-page-campi-reali](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#setting-page-campi-reali-story-47a083e70a).
Richiesta dell'utente (testuale): "nei SettingPage il metodo getFormSchema non puo restituire [] in ogni modulo c'e'
qualcosa da settare". Sostituisce la bozza [setting-page](raccolta-storie-e-requisiti.md#setting-page-story-cf24d2eade) (marcata superseded).

## Cosa si configura davvero

L'unico punto di Job che gira in produzione con parametri scelti dal codice e' `worker:check`: se non trova un worker
vivo avvia `queue:work`. Lo chiama `JobStatusWidget::mount()` (riga 52) a ogni apertura del monitor. I tre flag erano
scritti nel comando (`--timeout=60 --sleep=5 --tries=3`) e ora vengono da `JobConfigData`.

| Campo | Default | Chi lo legge | Note |
|-------|---------|--------------|------|
| `max_attempts` | `3` | `BuildQueueWorkerCommandAction` (`--tries`), chiamata da `WorkerCheck::startQueueListener()` | 1..20 |
| `timeout_seconds` | `60` | idem (`--timeout`) | 1..3600; deve restare sotto `retry_after` della connessione |
| `sleep_seconds` | `5` | idem (`--sleep`) | 1..60 |

Prova che il default e' il comportamento di oggi: il test confronta la riga di shell, byte per byte, con quella
vecchia. Un worker gia' in esecuzione tiene i suoi flag finche' non viene riavviato (detto nell'helper del campo).

## Lasciato fuori, e perche'

- `enabled` (bozza di Codex): nessuno lo legge. Inventare un interruttore che spenga `worker:check` e' una funzione nuova,
  non un'impostazione.
- `timeout_seconds` della bozza valeva `90`: il comando usa `60`. Il default e' stato riportato a `60`.
- `cache.enabled|store|key`: `GetActiveSchedulesAction`, `ClearScheduleCacheAction` e `ScheduleObserver` leggono
  `config('job::cache.*')`. La chiave con `::` non corrisponde a nessun file, quindi vale `NULL`. Ma il livello di cache
  e' codice morto: `GetActiveSchedulesAction` non ha chiamanti, `ScheduleObserver` non e' registrato, nessuno scrive la
  chiave in cache. Non e' una impostazione e non diventa un campo. L'unico effetto vivo e' un guasto: `schedule:clear-cache`
  (comando e pulsante di `ScheduleStatusWidget`) esegue `Assert::string(null)` e lancia sempre. Segnalato, non corretto
  qui: la correzione giusta e' togliere il livello di cache o collegarlo, scelta del proprietario del modulo.
- `jobs.pruning.activate|retention_days` (`JobManager::prunable()`): il modello non usa `Prunable`/`MassPrunable` e nessun
  comando lo richiama; dato morto. Nota: se qualcuno lo collegasse, con `activate` spento `prunable()` ritorna TUTTE le
  righe (cancellerebbe tutto).
- `job::model`, `job::history_collapsed`: stesso problema delle chiavi `job::`, nessun valore e nessun effetto.

## Verifica

- Pest `Modules/Job/tests/Unit/Datas/JobConfigDataTest.php`: 7 test, 13 asserzioni (senza override di `DB_DATABASE`: la
  `TestCase` di Job apre le connessioni sqlite del modulo).
- PHPStan livello max sui file toccati: 0 errori. Pint: passed.
- Non verificato: l'avvio reale di `queue:work` (`exec` non si prova in test; il test controlla la riga di shell e che
  `WorkerCheck` la chiami).


<a id="setting-page-story-cf24d2eade"></a>

## SettingPage di Job, pagina impostazioni senza campi

Fonte `bmad/stories/setting-page.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: SettingPage di Job, pagina impostazioni senza campi
qmd: "Job SettingPage configurazione tenant BaseSettingPage Filament"
status: superseded
superseded_by: ./setting-page-campi-reali.story.md
module: Job (owner)
created: 2026-11-04
related:
  - ./setting-page-campi-reali.story.md
  - ../../../Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md
~~~

</details>

# SettingPage di Job

## Fase BMAD

Build. Decisione dell'utente (2026-11-04): la pagina Impostazioni va in tutti i moduli. Storia
di decisione in Xot: `Modules/Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md`.

## Intento

Il super-admin trova la voce Impostazioni in `Job`, su `/job/admin/setting`. Il form e' vuoto:
il modulo non ha ancora valori da cambiare senza deploy.

## File

- `app/Datas/JobConfigData.php`: Data di configurazione, senza proprieta', legge `config/{tenant}/job.php`.
- `app/Filament/Pages/SettingPage.php`: estende `BaseSettingPage`, `getFormSchema()` vuoto.
- `lang/it/setting.php`, `lang/en/setting.php`: navigazione, titolo, azioni.
- `tests/Unit/Datas/JobConfigDataTest.php`: convenzione nome e file tenant.

## Verifica

- Test: vedi il riepilogo di Xot (`setting-page-tutti-i-moduli.story.md`).


<a id="bmad-brainstorming-e796c49dcf"></a>

## BMAD Brainstorming: Job

Fonte `bmad-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Brainstorming: Job"
type: bmad-brainstorming
status: synthesized
module: Job
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, job]
qmd: "bmad brainstorming job perche insight rischi"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Domanda guida

Come garantire replay sicuro senza che i job conoscano la business logic owner?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **Job**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** operatore batch, developer, supervisor code
- **Cosa:** Eseguire import/export, notifiche e lavori schedulati in modo affidabile senza perdere transazioni.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/Job/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `quick-flow` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in Job | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming: come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **Job** e: Eseguire import/export, notifiche e lavori schedulati in modo affidabile senza perdere transazioni.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](./bmad-planning.md): eseguire la Wave 1 e aggiornare il decision-log owner.


<a id="bmad-remaining-work-1595bb0913"></a>

## Job Module: BMAD Stories & Remaining Work

Fonte `bmad-remaining-work.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job Module: BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md", "laravel/Modules/Job/docs/"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, job, module, stories, remaining-work]
related:
  - ../../docs/second-brain/project/bmad-architecture.md
status: draft
qmd: "job module   bmad stories & remaining work job"
~~~

</details>

# Job Module: BMAD Stories & Remaining Work

## Module Overview
The Job module provides job listings, application management, and career-related functionality.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Module Documentation 📋
3. Test Coverage 📋
4. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files for completed work


<a id="completion-backlog-ccc3d56ca6"></a>

## Job: completion backlog

Fonte `completion-backlog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, job]
qmd: "job   completion backlog job"
~~~

</details>

# Job: completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers queueable actions, scheduling, retries, idempotency, failed jobs and operational visibility.

## Remaining work

- [ ] Inventory public, admin, queued and integration entry points; link each to a caller and test.
- [ ] Verify source purpose and domain invariant before editing any diagnostic or duplication.
- [ ] Audit authorization, privacy, nullable relations, localization and failure paths.
- [ ] Run focused syntax/PHPStan/tests from the documented Laravel root; mark bootstrap failures UNVERIFIED.
- [ ] Review Filament resources against XotBase and shared components against the data-driven reuse rule.
- [ ] Consolidate contradictory status documents by linking them here; do not delete historical evidence.
- [ ] Add or update a BMAD story in plans/stories and record durable decisions in this docs directory.

## Quality gates

- PHPStan uses laravel/phpstan.neon and mixed is last resort only at a real trust boundary.
- New business logic uses Queueable Actions/models/Data/events; no new Service or Controller without an ADR.
- Tests and fixtures are scoped to an isolated environment and never use destructive production commands.
- Any front-office change is checked at 375px, 768px and 1440px where applicable.
- After code changes run graphify update .; after durable findings update Second Brain/Hindsight.

## Evidence ledger

| Area | State | Evidence to add |
|---|---|---|
| Runtime behavior | unknown | focused command and output |
| Tests | partial | test path, bootstrap and result |
| PHPStan | verified at project gate | current command output |
| Security/privacy | partial | policy/allow-list and negative test |
| Localization | partial | locale matrix and missing-key audit |
| Documentation | partial | this file and linked decision/story |

## Open questions

- Which behavior is contractual for users and which is legacy compatibility?
- Which connection, filesystem disk or external provider is authoritative?
- Which failure must be retried, surfaced, redacted or skipped?

## Handoff

Work is ready for implementation only when the relevant story has explicit Acceptance Criteria, Testing strategy and Owned File/Module Scope.


<a id="overflow-history-551bb2d4b6"></a>

## Overflow history (ceiling 100)

Fonte `digests/overflow-history.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
~~~

</details>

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


<a id="stories-log-3b3f08630c"></a>

## Story condensate

Fonte `digests/stories-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
~~~

</details>

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show 2f2f57ed29ce:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Audit indice documentazione modulo Job

`stories/0018-docs-index-audit.story.md` · done · 2026-09-26

Audit di `docs/` (517 file `.md`) e ricostruzione di `docs/index.md` come indice
organizzato per argomento, senza cancellare/rinominare/spostare alcun file.
Individuati ~15 cluster di duplicati storici (dump da conflitti git in
`raw/root-import/`, `root-md-files/`, `root-txt-files/`, `_integration/`,
`archived/`, `llm-wiki/`, coppie case/underscore, serie di report PHPStan
datati) raggruppati nella sezione "Storico / da consolidare" del nuovo indice,
in attesa di una story dedicata di consolidamento/dedup.

## Convertire app/Services in QueueableAction sotto app/Actions (modulo Job)

`stories/0020-job-services-to-actions.story.md` · done · 2026-09-26

**Context and Problem Statement**

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()` — non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Regola "RELIGION" (`bashscripts/ai/wiki/rules/actions-business-logic.md`): nessuna classe
`app/Services/*Service` per business logic, tutto deve essere una […]

## [STORY] PHPStan cleanup — Job

`stories/0022-phpstan-cleanup-job.story.md` · done · 2026-10-06

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**User Request**

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Job. Errori di partenza: 3 `constantTypeCoverage` (`Schedule::STATUS_*`), 1 `variable.unused` (JobBasePolicy), 1 `variable.unused` (test provider), 2 `missingType.generics` (test con classe anonima).

**Analysis**

**Scopo del codice.** `Schedule` e' una voce di scheduler (comando + espressione cron) gestita da Filament; `GetActiveSchedulesAction`/`ScheduleService` […]

## PHPStan merge bootstrap — Job

`stories/0023-phpstan-merge-bootstrap.story.md` · done · 2026-12-16

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Scopo**

Chiudere i residui di marker merge nei PHP Job che bloccavano il bootstrap qualità
(PHPStan / lint) dopo collisioni forward-only. Story canonica per questo batch;
storico ampio già in 02.job-merge-conflict-resolution.story.md.

**Perimetro risolto**

| File | Decisione |
|------|-----------|
| `app/Http/Livewire/Schedule/Status.php` | **theirs-short**: `@return Collection<int, Event>` — `Event` già importato; FQCN ridondante |

**Acceptance**

- [x] Zero marker `<<<<<<<` nel PHP Job toccato
- [x] `php -l` verde su `Status.php` […]

## Via le traduzioni segnaposto dai file di lingua

`stories/0024-placeholder-translations-cleanup.story.md` · done · 2026-11-10

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.

## [STORY] Services -> Actions nel modulo Job (ScheduleService)

`stories/0025-services-to-actions-job.story.md` · done · 2026-10-08

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Richiesta**

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action con
tutti i chiamanti aggiornati.

**Analisi (lo scopo, non il messaggio)**

`Services/ScheduleService` (commit `431b5e66`, 2026-10-07) risolve il model da `config('job::model')` e offre due use
case: elenco dei `Schedule` attivi (con cache opzionale `job::cache.*`) e svuotamento di quella cache. La story di
settembre `job-services-to-actions` li aveva gia' spostati sulle Action; il
file e' ricomparso. […]

## Follow-up — Table class dead code + $model bug (JobBatchResource, JobsWaitingResource)

`stories/0028-xotbaseresourcetable-dead-code-followup-job.story.md` · done · 2026-09-26

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Task assegnato dall'orchestratore per risolvere, nel modulo Job, i 2 item
segnalati (non ancora agiti) dalla story root
`xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`, che a
sua volta deriva dall'epic `xotbaseresourcetable-model-property-and-column-audit`.
La story di modulo `0029-xotbaseresourcetable-model-audit-job-batch-a.story.md`
(status `done`, stessa data) aveva già documentato entrambi i casi come dead code
ma esplicitamente **non** li aveva risolti ("non è un errore da correggere in
questo batch, la Resource è la fonte autorevole, per istruzioni task" — task […]

## Audit $model + colonne + UX — XotBaseResourceTable del modulo Job

`stories/0029-xotbaseresourcetable-model-audit-job-batch-a.story.md` · done · 2026-09-26

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Batch di audit coordinato su tutte le classi `*Table extends XotBaseResourceTable`
del modulo Job (11 file), come da task orchestratore
`xotbaseresourcetable-model-audit`. Nessuna issue/discussion GitHub dedicata è stata
richiesta per questo batch: il coordinamento è avvenuto solo via lock file
(`bashscripts/lock/lock.sh`) sul singolo file toccato, coerente con la convenzione
locale "story a mano, niente skill bmad-*" già in memoria di progetto.

**Task 1 — `protected static string $model`**

Alla presa in carico di questo batch, **tutti gli 11 file avevano già** la property […]

## Failed jobs e job batches leggibili: che job, per chi, che errore, dove, cosa fare

`stories/0030-failed-jobs-e-batch-leggibili.story.md` · done · 2026-12-14

**Richiesta (Marco, 14/12/2026)**

«Controlla e migliora /job/admin/failed-jobs per capire meglio l'errore; capisci che errore fosse e come correggerlo.»
Poi: «migliora anche /job/admin/job-batches».

**L'errore (unico failed job, #194)**

- Job: `Filament\Notifications\DatabaseNotification` «Importazione completata — 691 rows imported», destinata all'utente
  che aveva lanciato l'**import clienti** (batch `9ddf78aa…`, 7 job, 0 falliti: l'import era riuscito, si è persa solo la
  notifica nella campanella). Server di allora: vecchio hosting.
- Causa: `SQLSTATE 1265 Data truncated for column 'notifiable_id'`: gli utenti hanno ID UUID, la colonna allora non lo era.
- Oggi: `user.notifications.notifiable_id` è `char(36)` (migrazione User `2026_06_10_134000_create_notifications_table`). […]


<a id="enterprise-job-system-roadmap-f3848e6ff7"></a>

## enterprise job system roadmap

Fonte `enterprise-job-system-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "enterprise job system roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "enterprise job system roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Comprehensive Job Management System

## Overview

The Job module provides enterprise-grade job management, scheduling, and execution capabilities with advanced workflow automation, tracking, and reporting features for modern web applications.

## Current Implementation Status

### 🔴 **State**: Basic/Placeholder
**Completion**: 10%
**Priority**: High
**Estimated Development Time**: 6-8 weeks

### Existing Structure
```
Modules/Job/
├── app/
│   ├── Models/
│   │   ├── Job.php             (Basic)
│   │   └── JobApplication.php   (Planned)
│   ├── Services/
│   │   ├── JobService.php      (Basic)
│   │   ├── QueueService.php     (Planned)
│   │   └── SchedulerService.php (Planned)
│   └── Jobs/
│       ├── ProcessJobApplication.php (Planned)
│       └── SendJobNotification.php (Planned)
├── database/
│   ├── migrations/               (Basic)
│   └── seeders/
└── tests/
    ├── Feature/
    └── Unit/
```

## Required Enterprise Features

### 1. **Core Job Management**
```php
// Enhanced Job Model (Missing)
class Job extends BaseModel
{
    protected $fillable = [
        'title', 'slug', 'description', 'requirements',
        'responsibilities', 'benefits', 'location', 'remote_work',
        'job_type', 'experience_level', 'salary_min', 'salary_max',
        'currency', 'department_id', 'status', 'published_at',
        'expires_at', 'featured_until', 'application_limit'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'featured_until' => 'datetime',
        'is_remote' => 'boolean',
        'meta' => 'array'
    ];

    // Relationships (Needed)
    public function department() { return $this->belongsTo(Department::class); }
    public function applications() { return $this->hasMany(JobApplication::class); }
    public function skills() { return $this->belongsToMany(Skill::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }
    public function savedSearches() { return $this->hasMany(SavedJobSearch::class); }
}
```

### 2. **Advanced Application System**
```php
// Job Application (Missing)
class JobApplication extends BaseModel
{
    protected $fillable = [
        'job_id', 'user_id', 'cover_letter', 'resume_file_id',
        'portfolio_urls', 'expected_salary', 'available_start_date',
        'status', 'stage', 'interview_scheduled_at',
        'interview_feedback', 'rejection_reason', 'notes'
    ];

    protected $casts = [
        'interview_scheduled_at' => 'datetime',
        'portfolio_urls' => 'array',
        'status_history' => 'array'
    ];

    // Application Workflow (Needed)
    public function advanceStage(string $newStage): bool
    public function scheduleInterview(Carbon $datetime, string $type = 'video'): void
    public function reject(string $reason): void
    public function accept(): void
}
```

### 3. **Job Publishing Workflow**
```php
// Publishing System (Missing)
class JobWorkflow
{
    const STATUSES = [
        'draft', 'review', 'approved', 'published',
        'expired', 'closed', 'archived'
    ];

    const TRANSITIONS = [
        'draft' => ['review', 'archived'],
        'review' => ['approved', 'draft', 'archived'],
        'approved' => ['published', 'archived'],
        'published' => ['expired', 'closed', 'archived']
    ];

    public function publish(Job $job, User $publisher): bool
    public function autoPublish(): void
    public function schedulePublish(Job $job, Carbon $when): void
    public function unpublish(Job $job): void
}
```

## Missing Core Features

### 1. **Job Search & Filtering**
**Status**: ❌ Missing
**Priority**: Critical

```php
// Advanced Search Engine (Needed)
class JobSearchService
{
    public function search(JobSearchFilters $filters): JobSearchResults
    {
        return Job::with(['department', 'skills', 'tags'])
            ->whereActive()
            ->applyFilters($filters)
            ->applyLocationFilter($filters->location, $filters->remote)
            ->applySalaryFilter($filters->salary_min, $filters->salary_max)
            ->applySkillFilter($filters->skills)
            ->applyKeywordFilter($filters->keywords)
            ->orderByRelevance($filters->keywords)
            ->paginate($filters->per_page);
    }

    public function getSimilarJobs(Job $job, int $limit = 5): Collection
    public function getJobAlerts(User $user): Collection
    public function saveSearch(JobSearchFilters $filters, User $user): SavedJobSearch
}
```

### 2. **Company & Department Management**
**Status**: ❌ Missing
**Priority**: High

```php
// Company Management (Missing)
class Company extends BaseModel
{
    protected $fillable = [
        'name', 'slug', 'description', 'industry', 'size',
        'website', 'logo_file_id', 'cover_image_id',
        'headquarters', 'founded_year', 'employee_count',
        'social_links', 'benefits', 'culture', 'values'
    ];

    protected $casts = [
        'founded_year' => 'integer',
        'employee_count' => 'integer',
        'social_links' => 'array',
        'benefits' => 'array'
    ];

    // Relationships
    public function departments() { return $this->hasMany(Department::class); }
    public function jobs() { return $this->hasManyThrough(Job::class, Department::class); }
    public function locations() { return $this->hasMany(Location::class); }
}

// Department Management (Missing)
class Department extends BaseModel
{
    protected $fillable = [
        'company_id', 'name', 'slug', 'description',
        'parent_id', 'manager_id', 'employee_count', 'budget'
    ];

    public function company() { return $this->belongsTo(Company::class); }
    public function parent() { return $this->belongsTo(Department::class, 'parent_id'); }
    public function children() { return $this->hasMany(Department::class, 'parent_id'); }
    public function jobs() { return $this->hasMany(Job::class); }
    public function manager() { return $this->belongsTo(User::class, 'manager_id'); }
}
```

### 3. **Skill & Assessment System**
**Status**: ❌ Missing
**Priority**: High

```php
// Skills Management (Missing)
class Skill extends BaseModel
{
    protected $fillable = [
        'name', 'slug', 'category', 'description', 'level_required',
        'importance', 'years_experience_required'
    ];

    protected $casts = [
        'level_required' => 'integer',
        'importance' => 'integer'
    ];

    // Skill Categories
    const CATEGORIES = [
        'technical', 'soft_skills', 'languages', 'certifications',
        'tools', 'methodologies', 'industry_specific'
    ];

    public function jobs() { return $this->belongsToMany(Job::class); }
    public function userSkills() { return $this->hasMany(UserSkill::class); }
}

// Skill Assessment (Missing)
class SkillAssessment
{
    public function assessCandidateSkills(User $candidate, array $requiredSkills): AssessmentResult
    public function calculateSkillMatch(array $candidateSkills, array $jobSkills): float
    public function generateSkillGap(array $candidateSkills, array $jobSkills): SkillGap
}
```

### 4. **Interview Management**
**Status**: ❌ Missing
**Priority**: Medium

```php
// Interview System (Missing)
class Interview extends BaseModel
{
    protected $fillable = [
        'job_application_id', 'interviewer_id', 'type',
        'scheduled_at', 'duration_minutes', 'location',
        'meeting_link', 'notes', 'feedback_score',
        'feedback_notes', 'status', 'rescheduled_count'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'feedback_score' => 'decimal:2',
        'rescheduled_count' => 'integer'
    ];

    // Interview Types
    const TYPES = [
        'phone', 'video', 'onsite', 'technical', 'behavioral',
        'panel', 'take_home_assignment', 'presentation'
    ];

    public function application() { return $this->belongsTo(JobApplication::class); }
    public function interviewer() { return $this->belongsTo(User::class); }
    public function schedule(): InterviewSchedule
}
```

## Advanced Features Needed

### 1. **Analytics & Reporting**
```php
// Job Analytics (Missing)
class JobAnalyticsService
{
    public function getJobStats(Carbon $dateFrom, Carbon $dateTo): array
    public function getApplicationFunnel(Job $job): array
    public function getSourceAnalytics(): array
    public function getTimeToHire(): array
    public function getCostPerHire(): array
    public function getTopPerformingJobs(): Collection
    public function getDepartmentMetrics(): Collection
}
```

### 2. **Job Alerts & Notifications**
```php
// Alert System (Missing)
class JobAlertService
{
    public function createAlert(User $user, JobAlertCriteria $criteria): JobAlert
    public function processAlerts(): void
    public function sendNewJobNotifications(Collection $newJobs): void
    public function sendApplicationUpdates(JobApplication $application): void
    public function unsubscribeAlert(string $token): bool
}
```

### 3. **Resume & Profile Management**
```php
// Resume Integration (Missing)
class ResumeService
{
    public function parseResume(UploadedFile $file): array
    public function extractSkills(string $resumeText): array
    public function extractExperience(string $resumeText): array
    public function generateProfileFromResume(array $parsedData): User
    public function optimizeResumeForJob(User $user, Job $job): array
}
```

## Integration Requirements

### With Existing Modules
- **User Module**: Applicant profiles, HR managers, interviewers
- **Notify Module**: Job alerts, application updates, interview reminders
- **Media Module**: Company logos, job images, resume uploads
- **Tenant Module**: Multi-company job posting
- **Activity Module**: Job application audit trail
- **Lang Module**: Multi-language job descriptions

### External Integrations
```php
// Job Board APIs (Missing)
class JobBoardIntegration
{
    // LinkedIn Jobs API
    public function postToLinkedIn(Job $job): string

    // Indeed API
    public function postToIndeed(Job $job): string

    // Glassdoor API
    public function postToGlassdoor(Job $job): string

    // General XML feed
    public function generateXmlFeed(): string
}
```

## Database Schema Design

### Optimized Job Tables
```sql
-- Jobs table with proper indexing
CREATE TABLE jobs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    company_id BIGINT REFERENCES companies(id),
    department_id BIGINT REFERENCES departments(id),
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description LONGTEXT,
    requirements LONGTEXT,
    responsibilities LONGTEXT,
    benefits JSON,
    location VARCHAR(255),
    coordinates POINT,  -- For geo-based search
    remote_work BOOLEAN DEFAULT FALSE,
    job_type ENUM('full_time', 'part_time', 'contract', 'temporary', 'internship'),
    experience_level ENUM('entry', 'junior', 'mid', 'senior', 'lead', 'executive'),
    salary_min DECIMAL(10,2),
    salary_max DECIMAL(10,2),
    currency CHAR(3) DEFAULT 'USD',
    status ENUM('draft', 'review', 'approved', 'published', 'expired', 'closed') DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    featured_until TIMESTAMP NULL,
    application_count INT DEFAULT 0,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Performance indexes
    INDEX idx_status_published (status, published_at),
    INDEX idx_location (location),
    INDEX idx_coordinates (coordinates),
    INDEX idx_salary (salary_min, salary_max),
    INDEX idx_type_experience (job_type, experience_level),
    FULLTEXT idx_search (title, description, requirements)
);
```

## Development Roadmap

### Phase 1: Core Foundation (4 weeks)
1. **Enhanced Models**
   - Complete Job, Company, Department models
   - Implement relationships and validations
   - Add proper casting and mutators

2. **Application System**
   - JobApplication model with workflow
   - File upload integration
   - Status management system

3. **Basic Filament Resources**
   - Job management interface
   - Application management
   - Company/department management

### Phase 2: Search & Matching (6 weeks)
1. **Advanced Search**
   - Full-text search with Elasticsearch
   - Location-based search with geocoding
   - Skill matching algorithm
   - Saved search functionality

2. **Candidate Assessment**
   - Skill assessment system
   - Resume parsing integration
   - Matching score calculation

3. **Notifications**
   - Job alert system
   - Application status updates
   - Interview scheduling

### Phase 3: Enterprise Features (6 weeks)
1. **Analytics & Reporting**
   - Application funnel analytics
   - Time-to-hire metrics
   - Cost-per-hire tracking
   - Performance dashboards

2. **Interview Management**
   - Interview scheduling system
   - Video interview integration
   - Feedback and scoring

3. **Integrations**
   - Job board posting APIs
   - LinkedIn integration
   - Resume database API

## API Design

### RESTful Job API
```php
Route::apiResource('jobs', JobApiController::class);
Route::apiResource('companies', CompanyApiController::class);
Route::apiResource('applications', JobApplicationApiController::class);

// Advanced endpoints
Route::get('/jobs/search', [JobSearchController::class, 'index']);
Route::get('/jobs/{job}/similar', [JobController::class, 'similar']);
Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store']);
Route::get('/jobs/alerts/subscribe', [JobAlertController::class, 'subscribe']);
Route::post('/jobs/upload-resume', [ResumeController::class, 'parse']);
```

### GraphQL Schema
```graphql
type Job {
    id: ID!
    title: String!
    description: String!
    company: Company!
    department: Department
    location: String!
    remoteWork: Boolean!
    jobType: JobType!
    experienceLevel: ExperienceLevel!
    salaryMin: Decimal
    salaryMax: Decimal
    currency: String!
    status: JobStatus!
    publishedAt: DateTime
    applications: [JobApplication!]!
    skills: [Skill!]!
}

type Query {
    jobs(filters: JobFilters): [Job!]!
    job(id: ID!): Job
    searchJobs(query: String!, filters: JobFilters): [Job!]!
    myApplications(userId: ID!): [JobApplication!]!
}

type Mutation {
    createJob(input: CreateJobInput!): Job!
    updateJob(id: ID!, input: UpdateJobInput!): Job!
    applyToJob(jobId: ID!, input: ApplicationInput!): JobApplication!
    saveJobAlert(input: JobAlertInput!): JobAlert!
}
```

## Security Considerations

### Job Application Security
```php
class JobApplicationSecurity
{
    public function sanitizeApplicationData(array $data): array
    public function validateResume(UploadedFile $file): bool
    public function detectFraudulentApplications(): Collection
    public function preventDuplicateApplications(User $user, Job $job): bool
}
```

### Access Control
```php
// Role-based permissions needed
class JobPermission
{
    const CREATE_JOB = 'job.create';
    const EDIT_JOB = 'job.edit';
    const DELETE_JOB = 'job.delete';
    const PUBLISH_JOB = 'job.publish';
    const VIEW_APPLICATIONS = 'job.applications.view';
    const MANAGE_COMPANY = 'job.company.manage';
    const MANAGE_DEPARTMENT = 'job.department.manage';
}
```

---


title: "enterprise job system roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "enterprise job system roadmap"
issues: []
discussions: []
**Priority**: Critical Development Need
**Estimated Completion**: 16-18 weeks with full team
