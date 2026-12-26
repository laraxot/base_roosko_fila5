---
title: "Job · Funzionalita"
type: reference
qmd: "Job Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [METODI DUPLICATI ANALISI](#metodi-duplicati-analisi-fe6bcfcc00) · `METODI_DUPLICATI_ANALISI.md`
- [PRODUCT LAUNCH PLAN](#product-launch-plan-6cdedae209) · `PRODUCT_LAUNCH_PLAN.md`
- [PRODUCT STRATEGY](#product-strategy-a97632f58f) · `PRODUCT_STRATEGY.md`
- [USER RESEARCH](#user-research-dd82419ae9) · `USER_RESEARCH.md`
- [Schedule 1](#schedule-b622a41dc2) · `_integration/archive/schedule.md`
- [Storage Server](#storage-server-2416f17fcf) · `_integration/archive/storage-server.md`
- [Storage Server](#storage-server-ddf761b4c3) · `_integration/archive/storage_server.md`
- [ai methodologies](#ai-methodologies-10cbe47840) · `ai-methodologies.md`
- [analysis](#analysis-431b190096) · `analysis.md`
- [api integration](#api-integration-65a7e64e8a) · `api-integration.md`
- [artisan](#artisan-744ed6209e) · `artisan.md`
- [binary assets](#binary-assets-b297a01945) · `binary-assets.md`
- [boost skill fix summary](#boost-skill-fix-summary-66640d4bba) · `boost_skill_fix_summary.md`
- [bottlenecks detailed](#bottlenecks-detailed-16cc60eed6) · `bottlenecks-detailed.md`
- [case conflicts](#case-conflicts-77a9201d7e) · `case-conflicts.md`
- [changelog](#changelog-3bd14d0781) · `changelog.md`
- [Job: cosa manca per completare](#completion-status-0650aa3402) · `completion-status.md`
- [conflicts](#conflicts-28e786b733) · `conflicts.md`
- [core functionality](#core-functionality-8818d7d702) · `core-functionality.md`
- [Cosa migliorare: modulo Job](#cosa-migliorare-ba0501b14d) · `cosa-migliorare.md`
- [cyclomatic complexity report](#cyclomatic-complexity-report-021c74e22e) · `cyclomatic-complexity-report.md`
- [dependencies](#dependencies-1bdc56ae5b) · `dependencies.md`
- [dependency intelligence](#dependency-intelligence-535a24e29f) · `dependency-intelligence.md`
- [Alias/superseded rimossi](#aliases-removed-0e2821cd70) · `digests/aliases-removed.md`
- [Digest archived](#archive-archived-281745ba60) · `digests/archive-archived.md`
- [Digest parcheggio](#archive-parcheggio-2c628b6062) · `digests/archive-parcheggio.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Digest root-md-files](#archive-root-md-files-0f89cbf4ec) · `digests/archive-root-md-files.md`
- [Digest root-txt-files](#archive-root-txt-files-0d913cd58f) · `digests/archive-root-txt-files.md`
- [directory structure rules](#directory-structure-rules-fbd6a6785b) · `directory-structure-rules.md`
- [docs health](#docs-health-886fe905e7) · `docs-health.md`
- [dry kiss analysis conflict](#dry-kiss-analysis-conflict-3d3f1baab1) · `dry-kiss-analysis-conflict.md`
- [dry kiss analysis](#dry-kiss-analysis-job-module-07c5030aa8) · `dry-kiss-analysis-job-module.md`
- [DRY & KISS Analysis - Modulo Job (punteggi)](#dry-kiss-analysis-modulo-job-scores-68a8057e1b) · `dry-kiss-analysis-modulo-job-scores.md`
- [dry kiss analysis 2025 10 15](#dry-kiss-analysis-modulo-job-7fed7eb016) · `dry-kiss-analysis-modulo-job.md`
- [dry kiss analysis](#dry-kiss-analysis-91afb28b93) · `dry-kiss-analysis.md`
- [dry kiss](#dry-kiss-ed9fed8ff9) · `dry-kiss.md`
- [duplicate methods analysis](#duplicate-methods-analysis-2ce5b65c3c) · `duplicate-methods-analysis.md`

<a id="metodi-duplicati-analisi-fe6bcfcc00"></a>

## METODI DUPLICATI ANALISI

Fonte `METODI_DUPLICATI_ANALISI.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "METODI DUPLICATI ANALISI"
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "METODI DUPLICATI ANALISI"
issues: []
discussions: []
module: Job
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: superseded
superseded_by: metodi-duplicati-analisi-job.md
~~~

</details>

# Metodi Duplicati: Analisi Job

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Job**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `via` (14 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/JobBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getWidgets` (13 occorrenze)

**Moduli coinvolti:** IndennitaCondizioniLavoro, Job, Ptv, Sigma, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getHeaderWidgets` (13 occorrenze)

**Moduli coinvolti:** Job, Media, Notify, Ptv, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `user` (10 occorrenze)

**Moduli coinvolti:** Activity, Job, Rating, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `toMail` (10 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `validate` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Pdnd, Progressioni, UI, User

**File in Job:**

- `./laravel/Modules/Job/app/Rules/Corn.php`

[Riflessione: Presente in 6 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getActions` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Progressioni, Rating

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ActionGroup.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ActionGroup.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `failed` (8 occorrenze)

**Moduli coinvolti:** DbForge, Job, Notify, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/JobBatch.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `status` (7 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`
- `./laravel/Modules/Job/app/Models/JobManager.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `rules` (6 occorrenze)

**Moduli coinvolti:** Job, Media, Performance, Progressioni, Sigma

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `removeTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `destroy` (6 occorrenze)

**Moduli coinvolti:** Job, Performance, Progressioni, Sigma, User

**File in Job:**

- `./laravel/Modules/Job/app/Contracts/TaskInterface.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `broadcastOn` (6 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Events/BroadcastingEvent.php`
- `./laravel/Modules/Job/app/Events/PrivateEvent.php`
- `./laravel/Modules/Job/app/Events/PublicEvent.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `addTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `updateTeamMember` (5 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `messages` (5 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Media, Progressioni

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getCards` (5 occorrenze)

**Moduli coinvolti:** Job, Ptv, UI

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Widgets/JobsWaitingOverview.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `withValue` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `updated` (4 occorrenze)

**Moduli coinvolti:** Activity, Job, Performance, Ptv

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `task` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Models/Frequency.php`
- `./laravel/Modules/Job/app/Models/Parameter.php`
- `./laravel/Modules/Job/app/Models/Result.php`
- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `scopeActive` (4 occorrenze)

**Moduli coinvolti:** Job, Notify, Sigma, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getTags` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getTable` (4 occorrenze)

**Moduli coinvolti:** Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `begin` (4 occorrenze)

**Moduli coinvolti:** Job, Media, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `created` (3 occorrenze)

**Moduli coinvolti:** Activity, Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `clearCache` (3 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`
- `./laravel/Modules/Job/app/Services/ScheduleService.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `artisan` (3 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Http/Livewire/Job/Status.php`
- `./laravel/Modules/Job/app/Http/Livewire/Schedule/Status.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `try` (2 occorrenze)

**Moduli coinvolti:** Job, Notify

**File in Job:**

- `./laravel/Modules/Job/app/Http/Livewire/Broad.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `scopeInactive` (2 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `onValidationError` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php`
- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `formatArrayTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `filterEmptyTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `deleted` (2 occorrenze)

**Moduli coinvolti:** Activity, Job

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `beginStream` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `beginProcess` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Riflessioni per Job

- **Totale metodi duplicati che coinvolgono Job:** 36
- **Di cui cross-modulo:** 27
- **Di cui interni al modulo:** 9

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 28 metodi
- **altro:** 8 metodi

### Moduli con maggiori duplicazioni incrociate

- **User:** 27 metodi in comune
- **Notify:** 21 metodi in comune
- **Xot:** 20 metodi in comune
- **Progressioni:** 8 metodi in comune
- **Ptv:** 7 metodi in comune
- **Performance:** 7 metodi in comune
- **IndennitaResponsabilita:** 7 metodi in comune
- **Media:** 6 metodi in comune
- **Activity:** 5 metodi in comune
- **Sigma:** 5 metodi in comune

---
_Report generato automaticamente: fonte: `/tmp/metodi_duplicati_domain_report.md`_


<a id="product-launch-plan-6cdedae209"></a>

## PRODUCT LAUNCH PLAN

Fonte `PRODUCT_LAUNCH_PLAN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRODUCT LAUNCH PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT LAUNCH PLAN"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Product Launch Plan

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Launch Objectives

1. **Product:** Deploy queue infrastructure
2. **Reliability:** 99%+ job success rate
3. **Capacity:** Handle 10K jobs/day
4. **Observability:** Basic monitoring in place

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Queue backend selected
- [ ] Architecture designed
- [ ] Requirements documented

### T-6 Weeks
- [ ] Queue infrastructure deployed
- [ ] Basic job processing working
- [ ] Retry logic implemented

### T-4 Weeks
- [ ] Load testing complete
- [ ] Monitoring configured
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Runbook prepared
- [ ] Team trained

### T-1 Week
- [ ] Production deployment verified
- [ ] Smoke tests passed

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable queue processing |
| 10:00 AM | Verify job execution |
| 2:00 PM | Monitor metrics |
| 4:00 PM | Review and adjust |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review success rates
- [ ] Analyze performance
- [ ] Address issues

### T+4 Weeks
- [ ] Month 1 metrics review
- [ ] Capacity planning
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Job Success Rate** | 95%+ |
| **Daily Capacity** | 10K+ jobs |
| **Queue Latency** | <5s |
| **Critical Issues** | 0 |

---

*Last Updated: March 12, 2026*


<a id="product-strategy-a97632f58f"></a>

## PRODUCT STRATEGY

Fonte `PRODUCT_STRATEGY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRODUCT STRATEGY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT STRATEGY"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Product Strategy

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Executive Summary

The Job module provides essential background processing capabilities, enabling reliable asynchronous task execution for all platform operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Queue Systems** | $5B | $500M | $25M |
| **Workflow Orchestration** | $10B | $1B | $50M |
| **Total** | $15B | $1.5B | $75M |

---

## Strategic Pillars

### Pillar 1: Reliability
Never lose a job.

### Pillar 2: Scale
Handle any volume.

### Pillar 3: Visibility
Complete observability.

### Pillar 4: Simplicity
Easy to use and operate.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Core queue system
- Essential job types

### Phase 2: Enhanced (Q3 2026)
- Monitoring dashboard
- Advanced features

### Phase 3: Platform (Q4 2026)
- API exposure
- External integrations

---

## Financial Projections

| Year | Efficiency Gain | Infrastructure Savings | Total |
|------|-----------------|----------------------|-------|
| 2026 | $300K | $100K | $400K |
| 2027 | $800K | $300K | $1.1M |
| 2028 | $2M | $500K | $2.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Job loss** | Persistence, redundancy |
| **Backlog buildup** | Auto-scaling, monitoring |
| **Complexity** | Simple abstractions |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Job Success Rate** | 99.9% |
| **Daily Capacity** | 1M+ jobs |
| **Mean Time to Recovery** | <5 minutes |
| **Operator Satisfaction** | 4.5/5.0 |

---

*Last Updated: March 12, 2026*


<a id="user-research-dd82419ae9"></a>

## USER RESEARCH

Fonte `USER_RESEARCH.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "USER RESEARCH"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "USER RESEARCH"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - User Research

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---
## Research Goals

1. Understand job processing pain points
2. Identify monitoring needs
3. Validate reliability requirements
4. Determine operational workflows

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What are current queue pain points? | P0 |
| RQ2 | What monitoring is needed? | P0 |
| RQ3 | What reliability level is required? | P1 |
| RQ4 | How should failures be handled? | P1 |

---

## Methodology

- **Interviews:** 10 developers/operators
- **System Analysis:** Current job patterns
- **Surveys:** 50+ engineering team members
- **Observation:** Operations workflows

---

## Participant Profiles

### Developer
- **Needs:** Simple job creation
- **Concerns:** Debugging, testing
- **Frequency:** Daily

### Operator
- **Needs:** Visibility, control
- **Concerns:** Failures, backlogs
- **Frequency:** Daily

### Business User
- **Needs:** Reliable processing
- **Concerns:** Delays, data loss
- **Frequency:** As needed

---

## Key Findings

### Finding 1: Visibility Critical
Operators need real-time job status.

### Finding 2: Retry Logic Important
Automatic retry reduces manual work.

### Finding 3: Debugging Challenging
Developers need better job debugging tools.

### Finding 4: Alerts Valued
Proactive failure notification appreciated.

---

## Recommendations

### Immediate
- Build monitoring dashboard
- Implement smart retry logic
- Add job logging

### Long-Term
- Create job debugging tools
- Develop predictive alerting
- Build workflow visualization

---

*Last Updated: March 12, 2026*


<a id="schedule-b622a41dc2"></a>

## Schedule 1

Fonte `_integration/archive/schedule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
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




<a id="storage-server-2416f17fcf"></a>

## Storage Server

Fonte `_integration/archive/storage-server.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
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




<a id="storage-server-ddf761b4c3"></a>

## Storage Server

Fonte `_integration/archive/storage_server.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Storage Server"
type: alias
status: superseded
canonical: "_integration/archive/storage-server.md"
qmd: "storage_server alias superseded"
~~~

</details>

# Storage Server

Documento identico al canonico: [storage-server.md](raccolta-funzionalita.md#storage-server-2416f17fcf).

Canonico: `laravel/Modules/Job/docs/_integration/archive/storage-server.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="ai-methodologies-10cbe47840"></a>

## ai methodologies

Fonte `ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ai methodologies"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ai methodologies"
issues: []
discussions: []
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="analysis-431b190096"></a>

## analysis

Fonte `analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Analysis

## Overview
The Job module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/Job/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### Models
- Must extend BaseModel from the module's namespace
- Follow Laravel Model Array Properties Rules
- PHPStan Level 7 compliance required

### Features
1. Core Job Management
2. Integration with Related Modules
3. Data Processing and Validation

## Dependencies
- Laravel Framework
- Xot Module: Core functionality
- User Module: Authentication and authorization

## Integration Points
- Xot Module: Base functionality and core services
- User Module: User management and permissions
- Activity Module: Action logging
- Media Module: File handling (if applicable)

## Security Considerations
- Access control via policies
- Input validation and sanitization
- CSRF protection
- XSS prevention
- SQL injection prevention

## Performance Considerations
- Database query optimization
- Eager loading relationships
- Caching implementation
- Resource optimization

## Testing Strategy
- Unit tests for models and services
- Feature tests for controllers
- Integration tests with dependent modules
- Security testing
- Performance testing
### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di analysis.md
* [analysis.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../notify/docs/phpstan/analysis.md)
* [analysis.md](../../../xot/docs/analysis.md)
* [analysis.md](../../../xot/docs/phpstan/analysis.md)
* [analysis.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../user/docs/phpstan/analysis.md)
* [analysis.md](../../../ui/docs/analysis.md)
* [analysis.md](../../../ui/docs/phpstan/analysis.md)
* [analysis.md](../../../job/docs/analysis.md)
* [analysis.md](../../../job/docs/phpstan/analysis.md)
* [analysis.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../media/docs/phpstan/analysis.md)
* [analysis.md](../../../../themes/one/docs/analysis.md)

### Versione Incoming

---
### Versione Incoming

---


<a id="api-integration-65a7e64e8a"></a>

## api integration

Fonte `api-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "api integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "api integration"
issues: []
discussions: []
module: theme
topic: api-integration
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="artisan-744ed6209e"></a>

## artisan

Fonte `artisan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "artisan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "artisan"
issues: []
discussions: []
status: draft
~~~

</details>

https://fly.io/laravel-bytes/streaming-to-the-browser-with-livewire/

https://philo.dev/laravel-batches-and-real-time-progress-with-livewire/

https://dev.to/novu/the-ultimate-guide-to-laravel-reverb-275o

https://fly.io/laravel-bytes/streaming-fly-machines/


<a id="binary-assets-b297a01945"></a>

## binary assets

Fonte `binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "binary assets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "binary assets"
issues: []
discussions: []
status: draft
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="boost-skill-fix-summary-66640d4bba"></a>

## boost skill fix summary

Fonte `boost_skill_fix_summary.md`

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
module: theme
topic: boost_skill_fix_summary
canonical: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md


<a id="bottlenecks-detailed-16cc60eed6"></a>

## bottlenecks detailed

Fonte `bottlenecks-detailed.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks detailed"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks detailed"
issues: []
discussions: []
module: theme
topic: bottlenecks-detailed
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="case-conflicts-77a9201d7e"></a>

## case conflicts

Fonte `case-conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case conflicts"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case conflicts"
issues: []
discussions: []
status: draft
~~~

</details>

# Case-Insensitive File Conflicts

File duplicati nel modulo `Job` che differiscono solo per la capitalizzazione:

- `Modules/Job/.github`: `CONTRIBUTING.md`, `contributing.md`
- `Modules/Job/.github`: `SECURITY.md`, `security.md`

Uniformare i nomi (preferibilmente tutto maiuscolo come nello standard GitHub) e aggiornare eventuali riferimenti.


<a id="changelog-3bd14d0781"></a>

## changelog

Fonte `changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: CHANGELOG
canonical: ../../../Themes/docs/shared-components/CHANGELOG.md
title: "changelog"
type: note
status: stub
updated: 2026-10-08
tags: [docs, job]
qmd: "changelog job"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/CHANGELOG.md


<a id="completion-status-0650aa3402"></a>

## Job: cosa manca per completare

Fonte `completion-status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: cosa manca per completare"
type: status
module: Job
updated: 2026-10-28
repository: "https://github.com/provtv/base_ptv_fila5_mono"
github_issue: "https://github.com/provtv/base_ptv_fila5_mono/issues"
github_discussion: "https://github.com/provtv/base_ptv_fila5_mono/discussions"
related:
  - ../../Xot/docs/project-completion-status.md
~~~

</details>

# Job: cosa manca per completare

Fotografia misurata il 2026-10-28 (sola lettura). Si rigenera con gli stessi controlli: story nel frontmatter,
PHPStan livello 10, blade troncate, traduzioni, test. Riepilogo di progetto: `Modules/Xot/docs/project-completion-status.md`.

## Indicatori

| Indicatore | Valore |
|---|---|
| File PHP in `app/` | 156 |
| Errori PHPStan livello 10 | 0 |
| Blade (troncate in testa) | 25 (0) |
| File di test (`*Test.php`) | 44 |
| TODO/FIXME nel codice | 1 |
| Traduzioni it / en (solo in it) | 51 / 31 (22) |
| Story/epic BMAD (aperte) | 32 (15) |

## Problemi noti e prossimi passi

Nessun problema bloccante emerso dai controlli del 2026-10-28 oltre agli indicatori sopra e alle story aperte.

Problemi trasversali (valgono per tutto il progetto): vedi `project-completion-status.md` in Xot.

## Story aperte (per stato)

| Stato | Story |
|---|---|
| review | [Story 4.26: PHPStan regression remediation: Job](docs/stories/4.26.phpstan-regression-remediation.story.md) |
| ready-for-dev | [JOB-4.27: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)](docs/stories/4.27.phpstan-paramtype-coverage.story.md) |
| ready-for-dev | [PHPStan L10: residui 4 errori (mixed, instanceof ridondante, RelationX not generic)](docs/stories/4.28.phpstan-mixed-cleanup.story.md) |
| ready-for-dev | [Job: config cache assente, azioni distruttive senza guardia, SQL su date](docs/stories/job-config-cache-assente-e-azioni-distruttive.story.md) |
| ready-for-dev | [Job: ritiro dei 4 componenti Livewire con i widget gemelli](docs/stories/job-livewire-ritiro-con-widget-gemelli.story.md) |
| ready-for-dev | [Job Module BMAD Setup](docs/stories/job-module-bmad-setup.story.md) |
| ready-for-dev | [Job: widget ClockWidget e QueueListenWidget, doppione con processo bloccante](docs/stories/job-widget-clock-queuelisten-e-processo-bloccante.story.md) |
| draft | [Riorganizzazione docs core Job](docs/bmad/stories/docs-reorg-core.story.md) |
| draft | [STORY-504: PHPInsights crash su charset iso-8859-1 in lang it](docs/stories/STORY-504-phpinsights-charset-fix.story.md) |
| pointer | [12.4 git hygiene residua (puntatore)](docs/stories/12.4.git-hygiene-queue-pid-graphify-out-aaa.story.md) |
| investigated | [Regressione: Modules/Job/Config (maiuscolo) ricomparso nella root del modulo](docs/stories/uppercase-root-dir-config-regression.story.md) |
| senza-status | [1.1.profile cast fix.story](docs/stories/1.1.profile-cast-fix.story.md) |
| senza-status | [1.2.job complete.story](docs/stories/1.2.job-complete.story.md) |
| senza-status | [Job Module: Table Audit and $model Property](docs/stories/continuation.story.md) |
| senza-status | [lang files pipe corruption job.story](docs/stories/lang-files-pipe-corruption-job.story.md) |

4 story non hanno `status:` nel frontmatter: vanno classificate (done / backlog / superseded).


<a id="conflicts-28e786b733"></a>

## conflicts

Fonte `conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflicts"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflicts"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti - Job

## File modificati

## Decisioni adottate


<a id="core-functionality-8818d7d702"></a>

## core functionality

Fonte `core-functionality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "core functionality"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "core functionality"
issues: []
discussions: []
module: theme
topic: core-functionality
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="cosa-migliorare-ba0501b14d"></a>

## Cosa migliorare: modulo Job

Fonte `cosa-migliorare.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Cosa migliorare: modulo Job"
type: report
module: Job
updated: 2026-09-01
qmd: "cosa migliorare job phpstan phpmd phpinsights coverage debito priorita"
status: draft
~~~

</details>

# Cosa migliorare: modulo Job

Ogni affermazione qui sotto viene da un comando eseguito il 1 settembre 2026, dopo il
ripristino di `vendor/` a 330 pacchetti. Le misure precedenti a quella data giravano su
un autoloader dimezzato e non valgono.

## I numeri

| | |
|---|---:|
| Errori PHPStan (modulo isolato) | 0 |
| Rilievi PHPMD su `app/` | 116 |
| PHPInsights: Code | 88.2 % |
| PHPInsights: Architecture | 71.4 % |
| PHPInsights: Style | 90.1 % |
| File PHP | 475 |
| Casi di test | 347 |
| Casi di test per file | 0.73 |
| Coverage di riga | **mai misurata** |
| `@phpstan-ignore` | 0 |
| `TODO`/`FIXME`/`HACK` | 1 |
| File `.md` sotto `docs/` | 481 |

## Cosa fare, in ordine di resa

1. **Misurare la coverage e scriverla in `docs/coverage.md`.** Non è mai stata misurata: senza, "quanto è testato" è un'opinione.

2. **`Architecture 71.4 %`.** È il segnale che la struttura, non il codice, è il problema: file troppo grandi, troppe dipendenze per classe, o responsabilità mescolate.

## Come rifare ogni numero

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Job
./tools/phpmd.sh Modules/Job/app     # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Job
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Job/tests -c Modules/Job/phpunit.xml --coverage --min=0
```

Prima di fidarsi di qualunque numero: il tree deve essere fermo e `vendor/` completo.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
php -r 'echo count(require "vendor/composer/autoload_classmap.php");'   # ~25358, non 13041
```

Quadro comparativo di tutte le unità: [`docs/quality-audit.md`](raccolta-verifiche.md#quality-audit-4f847766f7).


<a id="cyclomatic-complexity-report-021c74e22e"></a>

## cyclomatic complexity report

Fonte `cyclomatic-complexity-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cyclomatic complexity report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cyclomatic complexity report"
issues: []
discussions: []
status: draft
~~~

</details>

# Cyclomatic Complexity Report - Module: Job

**Analyzer:** Super Mucca 🐮

---
## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 250 |
| Total Lines of Code | 19350 |
| Total Classes/Traits/Interfaces | 161 |
| Total Methods | 516 |
| High Complexity Methods (>10) | 0 |

---

## 🎯 Cyclomatic Complexity Overview

### What is Cyclomatic Complexity?

La complessità ciclomatica è una metrica del software che misura la complessità di un programma.
Viene calcolata contando il numero di percorsi di esecuzione indipendenti attraverso il codice sorgente.

### Interpretation Guidelines

| Complexity | Risk Level | Recommendation |
|------------|------------|----------------|
| 1-10 | ✅ Low | Simple method, low risk |
| 11-20 | ⚠️ Moderate | Consider refactoring |
| 21-50 | 🔴 High | Should refactor |
| >50 | 💀 Very High | Must refactor immediately |

---

## ✅ Excellent!

No methods with high complexity found. All methods have complexity ≤ 10.

---

## 📈 Complexity Distribution

| Risk Level | Count | Percentage |
|------------|-------|------------|
| ✅ Low (1-10) | 421 | 100.0% |
| ⚠️ Moderate (11-20) | 0 | 0.0% |
| 🔴 High (21-50) | 0 | 0.0% |
| 💀 Very High (>50) | 0 | 0.0% |

---

## 📐 Statistical Analysis

| Metric | Value |
|--------|-------|
| Average Complexity | 1.19 |
| Median Complexity | 1 |
| Maximum Complexity | 5 |

---

## 💡 Recommendations

✅ **Great job!** This module has excellent code quality with no high-complexity methods.

Continue following best practices:
- Keep methods focused on a single responsibility
- Extract complex logic into separate methods
- Use early returns to reduce nesting

---

## 📚 References

- [Cyclomatic Complexity - Wikipedia](https://en.wikipedia.org/wiki/Cyclomatic_complexity)
- [Refactoring Guru - Code Smells](https://refactoring.guru/refactoring/smells)
- [Martin Fowler - Refactoring](https://refactoring.com/)

---

*Report generated by Super Mucca Analyzer 🐮*


<a id="dependencies-1bdc56ae5b"></a>

## dependencies

Fonte `dependencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dependencies"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dependencies"
issues: []
discussions: []
status: draft
~~~

</details>

# Dependencies (Module Job)

Canonical dependency map:

- [../../../../docs/dependencies.md](../../../../docs/dependencies.md)

Module/theme specific notes:

- (add notes here when a dependency is directly used by this module/theme)

Installed packages index:

- [../../../../docs/packages/index.md](../../../../docs/packages/index.md)


<a id="dependency-intelligence-535a24e29f"></a>

## dependency intelligence

Fonte `dependency-intelligence.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dependency intelligence"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dependency intelligence"
issues: []
discussions: []
status: draft
~~~

</details>

# Dependency Intelligence - Module Job

Aggiornato da `composer show` il 2026-03-02.

## Runtime dependencies (`require`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| _(none)_ | - | - | - |

## Dev dependencies (`require-dev`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| _(none)_ | - | - | - |

## Declared but missing from installed set

- Nessun pacchetto mancante nel lock corrente.

## Workspace critical runtime versions

- `laravel/framework`: `v12.52.0`
- `laravel/folio`: `v1.1.12`
- `livewire/livewire`: `v4.1.4`
- `livewire/volt`: `v1.10.2`
- `filament/filament`: `v5.2.1`
- `nwidart/laravel-modules`: `v12.0.4`
- `calebporzio/sushi`: `v2.5.3`
- `mcamara/laravel-localization`: `v2.3.0`
- `spatie/laravel-data`: `4.19.1`
- `spatie/laravel-queueable-action`: `2.16.2`

## Chaos monkey focus points

- Verificare breaking changes su dipendenze `admin-ui` (Filament/Livewire) prima di toccare pagine o widget.
- Verificare coerenza tra package lock e vincoli modulo dopo merge di `Modules/*/composer.json`.
- Se un modulo ha `require` vuoto, i rischi runtime arrivano soprattutto da dipendenze transitivamente fornite da Xot/app root.

## Deep Study References

- [Composer packages study](../../../../docs/architecture/composer-packages-study.md)
- [Composer packages full inventory](../../../../docs/architecture/composer-packages-full-inventory.md)


<a id="aliases-removed-0e2821cd70"></a>

## Alias/superseded rimossi

Fonte `digests/aliases-removed.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
~~~

</details>

# Alias/superseded rimossi

Rimossi 1 stub alias/superseded:

- `metodi-duplicati-analisi.md`


<a id="archive-archived-281745ba60"></a>

## Digest archived

Fonte `digests/archive-archived.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest archived"
type: digest
status: active
qmd: "digest ceiling 100 archive-archived"
~~~

</details>

# Digest archived

Sorgenti fuse da `archived/` (12 file):

- `archived/optimization.md` — optimization
- `archived/soketi.md` — soketi
- `archived/schedule.md` — schedule
- `archived/repo.md` — repo
- `archived/storage-server.md` — storage-server
- `archived/tips.md` — tips
- `archived/progress.md` — progress
- `archived/test3.md` — test3
- `archived/schedule-1.md` — schedule-1
- `archived/phpstan-roadmap.md` — PHPStan Level 10 Roadmap - Job Module
- `archived/links.md` — links
- `archived/test.md` — test


<a id="archive-parcheggio-2c628b6062"></a>

## Digest parcheggio

Fonte `digests/archive-parcheggio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
~~~

</details>

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (1 file):

- `parcheggio/README.md` — File parcheggiati — Job


<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (26 file):

- `raw/index.md` — Raw Sources — Job
- `raw/notes/repo-dup.md` — Repo dup: risorse esterne
- `raw/notes/progress-dup.md` — Progress dup: risorse esterne
- `raw/notes/artisan-dup.md` — Artisan dup: risorse esterne
- `raw/notes/schedule-1-dup.md` — Schedule 1 dup: risorse esterne
- `raw/notes/links-dup.md` — Links dup: risorse esterne
- `raw/notes/optimization-dup.md` — Optimization dup: risorse esterne
- `raw/notes/storage-server-dup.md` — storage-server-dup
- `raw/notes/schedule-dup.md` — schedule-dup
- `raw/notes/tips-dup.md` — Tips dup: risorse esterne
- `raw/notes/soketi-dup.md` — Soketi dup: risorse esterne
- `raw/notes/filament-dup.md` — Filament dup: risorse esterne
- `raw/root-import/test3-1.md` — test3-1
- `raw/root-import/test-1.md` — test-1
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/repo-1.md` — repo-1
- `raw/root-import/filament-1.md` — filament-1
- `raw/root-import/artisan-1.md` — artisan-1
- `raw/root-import/optimization-1.md` — optimization-1
- `raw/root-import/progress-1.md` — progress-1
- `raw/root-import/storage-server-1.md` — storage-server-1
- `raw/root-import/schedule-2.md` — schedule-2
- `raw/root-import/schedule-1.md` — schedule-1
- `raw/root-import/tips-1.md` — tips-1
- `raw/root-import/links-1.md` — links-1
- `raw/root-import/soketi-1.md` — soketi-1


<a id="archive-root-md-files-0f89cbf4ec"></a>

## Digest root-md-files

Fonte `digests/archive-root-md-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-md-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-md-files"
~~~

</details>

# Digest root-md-files

Sorgenti fuse da `root-md-files/` (11 file):

- `root-md-files/optimization.md` — optimization
- `root-md-files/soketi.md` — soketi
- `root-md-files/schedule.md` — schedule
- `root-md-files/repo.md` — repo
- `root-md-files/storage-server.md` — storage-server
- `root-md-files/testing.md` — Job Module Testing
- `root-md-files/filament.md` — filament
- `root-md-files/tips.md` — tips
- `root-md-files/progress.md` — progress
- `root-md-files/test3.md` — test3
- `root-md-files/links.md` — links


<a id="archive-root-txt-files-0d913cd58f"></a>

## Digest root-txt-files

Fonte `digests/archive-root-txt-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-txt-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-txt-files"
~~~

</details>

# Digest root-txt-files

Sorgenti fuse da `root-txt-files/` (21 file):

- `root-txt-files/artisan-risorse-esterne.md` — Artisan 1 — risorse esterne
- `root-txt-files/optimization.md` — Optimization — risorse esterne
- `root-txt-files/soketi.md` — Soketi — risorse esterne
- `root-txt-files/optimization-risorse-esterne.md` — Optimization 1 — risorse esterne
- `root-txt-files/repo-risorse-esterne.md` — Repo 1 — risorse esterne
- `root-txt-files/filament-risorse-esterne.md` — Filament 1 — risorse esterne
- `root-txt-files/artisan.md` — Artisan — risorse esterne
- `root-txt-files/schedule.md` — schedule
- `root-txt-files/repo.md` — Repo — risorse esterne
- `root-txt-files/storage-server.md` — storage-server
- `root-txt-files/filament.md` — Filament — risorse esterne
- `root-txt-files/tips.md` — Tips — risorse esterne
- `root-txt-files/progress-risorse-esterne.md` — Progress 1 — risorse esterne
- `root-txt-files/storage-server-2.md` — storage-server-2
- `root-txt-files/progress.md` — Progress — risorse esterne
- `root-txt-files/test3.md` — test3
- `root-txt-files/schedule-1.md` — Schedule 1 — risorse esterne
- `root-txt-files/links-risorse-esterne.md` — Links 1 — risorse esterne
- `root-txt-files/soketi-risorse-esterne.md` — Soketi 1 — risorse esterne
- `root-txt-files/tips-risorse-esterne.md` — Tips 1 — risorse esterne
- `root-txt-files/links.md` — Links — risorse esterne


<a id="directory-structure-rules-fbd6a6785b"></a>

## directory structure rules

Fonte `directory-structure-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "directory structure rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "directory structure rules"
issues: []
discussions: []
status: draft
~~~

</details>

# Directory Structure Rules

Per il modulo Job valgono queste regole:

- `lang/lang/` non deve esistere;
- `_docs/` non deve esistere;
- le traduzioni ufficiali stanno in `lang/<locale>/`;
- la documentazione ufficiale sta in `docs/`.

Le vecchie cartelle duplicate individuate erano `Job/lang/lang` e `Job/_docs`.

Regola canonica: [no-lang-lang-and-no-underscore-docs-rule](../../../../docs/wiki/concepts/no-lang-lang-and-no-underscore-docs-rule.md).


<a id="docs-health-886fe905e7"></a>

## docs health

Fonte `docs-health.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "docs health"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs health"
issues: []
discussions: []
status: draft
~~~

</details>

# Docs Health - Job

## Snapshot

- Scope directory: laravel/Modules/Job/docs
- Markdown files (top-level in this docs folder): 137
- Has canonical index 00-index.md: yes
- Has README.md: yes

## Confidence Checklist

- [ ] 00-index links only canonical docs (no obsolete duplicates)
- [ ] README and 00-index are coherent and do not diverge
- [ ] New docs use stable names (no dates in filename)
- [ ] Deprecated docs are explicitly marked and linked to canonical replacements
- [ ] Every technical decision has one canonical reference doc

## Canonical Rules

1. Read order: 00-index.md -> README.md -> focused docs.
2. New documentation must be added to 00-index.md in the same change.
3. If multiple variants exist, keep one canonical file and mark others as deprecated.
4. Prefer short, task-oriented docs over fragmented partial notes.

## Next Maintenance Action

- Run duplicate-name audit and collapse non-canonical variants.
- Update this file when major cleanup is executed.

---
Generated during docs confidence hardening batch (2026-03-07).


<a id="dry-kiss-analysis-conflict-3d3f1baab1"></a>

## dry kiss analysis conflict

Fonte `dry-kiss-analysis-conflict.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis conflict"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis conflict"
issues: []
discussions: []
status: superseded
superseded_by: dry-kiss.md
~~~

</details>

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni
- ✅ Prefix feature: Giustificato, mantenere
- ✅ BaseModel: Buono
- 🔄 ServiceProvider: Auto-detect nome

---
title: "dry kiss analysis conflict"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis conflict"
issues: []
discussions: []
[DRY/KISS Global](../../../docs/dry_kiss_analysis_[date].md)


<a id="dry-kiss-analysis-job-module-07c5030aa8"></a>

## dry kiss analysis

Fonte `dry-kiss-analysis-job-module.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis "
issues: []
discussions: []
status: draft
~~~

</details>

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni
- ✅ Prefix feature: Giustificato, mantenere
- ✅ BaseModel: Buono
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../../docs/dry_kiss_analysis_2025-10-15.md)


<a id="dry-kiss-analysis-modulo-job-scores-68a8057e1b"></a>

## DRY & KISS Analysis - Modulo Job (punteggi)

Fonte `dry-kiss-analysis-modulo-job-scores.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DRY & KISS Analysis - Modulo Job (punteggi)"
type: note
tags: [dry, kiss, job]
created: 2025-10-15
updated: 2026-10-28
status: draft
~~~

</details>

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni
- ✅ Prefix feature: Giustificato, mantenere
- ✅ BaseModel: Buono
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)


<a id="dry-kiss-analysis-modulo-job-7fed7eb016"></a>

## dry kiss analysis 2025 10 15

Fonte `dry-kiss-analysis-modulo-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis 2025 10 15"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis 2025 10 15"
issues: []
discussions: []
status: draft
~~~

</details>

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni
- ✅ Prefix feature: Giustificato, mantenere
- ✅ BaseModel: Buono
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)


<a id="dry-kiss-analysis-91afb28b93"></a>

## dry kiss analysis

Fonte `dry-kiss-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis"
issues: []
discussions: []
module: theme
topic: dry-kiss-analysis
canonical: ../../../Themes/docs/shared-components/dry-kiss-analysis-.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-.md


<a id="dry-kiss-ed9fed8ff9"></a>

## dry kiss

Fonte `dry-kiss.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss"
issues: []
discussions: []
status: draft
~~~

</details>

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni
- ✅ Prefix feature: Giustificato, mantenere
- ✅ BaseModel: Buono
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../../docs/dry_kiss_analysis_[date].md)


<a id="duplicate-methods-analysis-2ce5b65c3c"></a>

## duplicate methods analysis

Fonte `duplicate-methods-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Metodi Duplicati - Modulo Job

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Job** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 2 |
| **Interface** | 6 |
| **Altro** | 2 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `scopeActive`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ✅ 75%

**Trovato in  file4 file**:

- `Category::scopeActive` - [Modules/Fixcity/app/Models/Category.php:155](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `FaqCategory::scopeActive` - [Modules/Fixcity/app/Models/FaqCategory.php:94](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `Schedule::scopeActive` - [Modules/Job/app/Models/Schedule.php:254](Modules/Job/app/Models/Schedule.php)
- `NotificationTemplate::scopeActive` - [Modules/Notify/app/Models/NotificationTemplate.php:239](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)

**Signature**:
```php
public function scopeActive($query): void
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (4 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Procedere con refactoring** - Alta confidenza e bassa complessità rendono questa ottimizzazione sicura.

---
### 2. Metodo: `task`

**Tipo Refactoring**: `BaseClass` | **Complessità**: 🟡 Medium | **Confidenza**: ✅ 75%

**Trovato in  file4 file**:

- `Frequency::task` - [Modules/Job/app/Models/Frequency.php:88](Modules/Job/app/Models/Frequency.php)
- `Parameter::task` - [Modules/Job/app/Models/Parameter.php:79](Modules/Job/app/Models/Parameter.php)
- `Result::task` - [Modules/Job/app/Models/Result.php:86](Modules/Job/app/Models/Result.php)
- `TaskComment::task` - [Modules/Job/app/Models/TaskComment.php:65](Modules/Job/app/Models/TaskComment.php)

**Signature**:
```php
public function task(): BelongsTo
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (4 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Struttura gerarchica chiara
- Possibilità di override controllato

##### ⚠️ Rischi e Considerazioni

- Richiede testing approfondito
- Possibili dipendenze nascoste
- Accoppiamento gerarchico tra moduli
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 3. Metodo: `user`

**Tipo Refactoring**: `BaseClass` | **Complessità**: 🟡 Medium | **Confidenza**: ⚠️ 63%

**Trovato in  file22 file**:

- `extends::user` - [Modules/Activity/app/Models/Activity.php:97](Modules/Activity/app/Models/Activity.php) (Modulo: Activity)
- `Article::user` - [Modules/Blog/app/Models/Article.php:393](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Comment::user` - [Modules/Blog/app/Models/Comment.php:102](Modules/Blog/app/Models/Comment.php) (Modulo: Blog)
- `Activity::user` - [Modules/Fixcity/app/Models/Activity.php:58](Modules/Fixcity/app/Models/Activity.php) (Modulo: Fixcity)
- `PushSubscription::user` - [Modules/Fixcity/app/Models/PushSubscription.php:64](Modules/Fixcity/app/Models/PushSubscription.php) (Modulo: Fixcity)
- `Ticket::user` - [Modules/Fixcity/app/Models/Ticket.php:572](Modules/Fixcity/app/Models/Ticket.php) (Modulo: Fixcity)
- `TicketActivity::user` - [Modules/Fixcity/app/Models/TicketActivity.php:78](Modules/Fixcity/app/Models/TicketActivity.php) (Modulo: Fixcity)
- `TicketComment::user` - [Modules/Fixcity/app/Models/TicketComment.php:68](Modules/Fixcity/app/Models/TicketComment.php) (Modulo: Fixcity)
- `TicketHour::user` - [Modules/Fixcity/app/Models/TicketHour.php:62](Modules/Fixcity/app/Models/TicketHour.php) (Modulo: Fixcity)
- `TicketSubscriber::user` - [Modules/Fixcity/app/Models/TicketSubscriber.php:51](Modules/Fixcity/app/Models/TicketSubscriber.php) (Modulo: Fixcity)
- `TaskComment::user` - [Modules/Job/app/Models/TaskComment.php:70](Modules/Job/app/Models/TaskComment.php)
- `RatingMorph::user` - [Modules/Rating/app/Models/RatingMorph.php:104](Modules/Rating/app/Models/RatingMorph.php) (Modulo: Rating)
- `AuthenticationLog::user` - [Modules/User/app/Models/AuthenticationLog.php:74](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `Device::user` - [Modules/User/app/Models/Device.php:50](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::user` - [Modules/User/app/Models/DeviceUser.php:79](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `Membership::user` - [Modules/User/app/Models/Membership.php:57](Modules/User/app/Models/Membership.php) (Modulo: User)
- `OauthAccessToken::user` - [Modules/User/app/Models/OauthAccessToken.php:69](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::user` - [Modules/User/app/Models/OauthClient.php:76](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `SocialiteUser::user` - [Modules/User/app/Models/SocialiteUser.php:52](Modules/User/app/Models/SocialiteUser.php) (Modulo: User)
- `TeamPermission::user` - [Modules/User/app/Models/TeamPermission.php:62](Modules/User/app/Models/TeamPermission.php) (Modulo: User)
- `TeamUser::user` - [Modules/User/app/Models/TeamUser.php:46](Modules/User/app/Models/TeamUser.php) (Modulo: User)
- `TenantUser::user` - [Modules/User/app/Models/TenantUser.php:47](Modules/User/app/Models/TenantUser.php) (Modulo: User)

**Signature**:
```php
public function user(): BelongsTo
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (22 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Struttura gerarchica chiara
- Possibilità di override controllato

##### ⚠️ Rischi e Considerazioni

- Richiede testing approfondito
- Possibili dipendenze nascoste
- Confidenza non ottimale - verificare manualmente
- Accoppiamento gerarchico tra moduli
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 4. Metodo: `getTable`

**Tipo Refactoring**: `Pattern` | **Complessità**: 🔴 High | **Confidenza**: ⚠️ 50%

**Trovato in  file2 file**:

- `Job::getTable` - [Modules/Job/app/Models/Job.php:97](Modules/Job/app/Models/Job.php)
- `PermissionRole::getTable` - [Modules/User/app/Models/PermissionRole.php:43](Modules/User/app/Models/PermissionRole.php) (Modulo: User)

**Signature**:
```php
public function getTable(): string
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (2 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli

##### ⚠️ Rischi e Considerazioni

- Complessità elevata del refactoring
- Possibili breaking changes
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 5. Metodo: `status`

**Tipo Refactoring**: `Pattern` | **Complessità**: 🔴 High | **Confidenza**: ⚠️ 50%

**Trovato in  file2 file**:

- `Job::status` - [Modules/Job/app/Models/Job.php:107](Modules/Job/app/Models/Job.php)
- `JobManager::status` - [Modules/Job/app/Models/JobManager.php:110](Modules/Job/app/Models/JobManager.php)

**Signature**:
```php
public function status(): Attribute
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (2 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli

##### ⚠️ Rischi e Considerazioni

- Complessità elevata del refactoring
- Possibili breaking changes
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 6. Metodo: `casts`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file105 file**:

- `BaseModel::casts` - [Modules/Activity/app/Models/BaseModel.php:56](Modules/Activity/app/Models/BaseModel.php) (Modulo: Activity)
- `Article::casts` - [Modules/Blog/app/Models/Article.php:273](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Banner::casts` - [Modules/Blog/app/Models/Banner.php:196](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `BaseModel::casts` - [Modules/Blog/app/Models/BaseModel.php:65](Modules/Blog/app/Models/BaseModel.php) (Modulo: Blog)
- `BaseMorphPivot::casts` - [Modules/Blog/app/Models/BaseMorphPivot.php:57](Modules/Blog/app/Models/BaseMorphPivot.php) (Modulo: Blog)
- `BasePivot::casts` - [Modules/Blog/app/Models/BasePivot.php:51](Modules/Blog/app/Models/BasePivot.php) (Modulo: Blog)
- `BaseTreeModel::casts` - [Modules/Blog/app/Models/BaseTreeModel.php:55](Modules/Blog/app/Models/BaseTreeModel.php) (Modulo: Blog)
- `Category::casts` - [Modules/Blog/app/Models/Category.php:200](Modules/Blog/app/Models/Category.php) (Modulo: Blog)
- `Menu::casts` - [Modules/Blog/app/Models/Menu.php:148](Modules/Blog/app/Models/Menu.php) (Modulo: Blog)
- `Taggable::casts` - [Modules/Blog/app/Models/Taggable.php:135](Modules/Blog/app/Models/Taggable.php) (Modulo: Blog)
- `Attachment::casts` - [Modules/Cms/app/Models/Attachment.php:144](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Cms/app/Models/BaseModel.php:60](Modules/Cms/app/Models/BaseModel.php) (Modulo: Cms)
- `BaseModelLang::casts` - [Modules/Cms/app/Models/BaseModelLang.php:58](Modules/Cms/app/Models/BaseModelLang.php) (Modulo: Cms)
- `BaseMorphPivot::casts` - [Modules/Cms/app/Models/BaseMorphPivot.php:56](Modules/Cms/app/Models/BaseMorphPivot.php) (Modulo: Cms)
- `BasePivot::casts` - [Modules/Cms/app/Models/BasePivot.php:52](Modules/Cms/app/Models/BasePivot.php) (Modulo: Cms)
- `BaseTreeModel::casts` - [Modules/Cms/app/Models/BaseTreeModel.php:163](Modules/Cms/app/Models/BaseTreeModel.php) (Modulo: Cms)
- `Menu::casts` - [Modules/Cms/app/Models/Menu.php:190](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Page::casts` - [Modules/Cms/app/Models/Page.php:123](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::casts` - [Modules/Cms/app/Models/PageContent.php:104](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::casts` - [Modules/Cms/app/Models/Section.php:84](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Comment/app/Models/BaseModel.php:44](Modules/Comment/app/Models/BaseModel.php) (Modulo: Comment)
- `BaseMorphPivot::casts` - [Modules/Comment/app/Models/BaseMorphPivot.php:54](Modules/Comment/app/Models/BaseMorphPivot.php) (Modulo: Comment)
- `BasePivot::casts` - [Modules/Comment/app/Models/BasePivot.php:41](Modules/Comment/app/Models/BasePivot.php) (Modulo: Comment)
- `Activity::casts` - [Modules/Fixcity/app/Models/Activity.php:50](Modules/Fixcity/app/Models/Activity.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Fixcity/app/Models/BaseModel.php:47](Modules/Fixcity/app/Models/BaseModel.php) (Modulo: Fixcity)
- `BasePivot::casts` - [Modules/Fixcity/app/Models/BasePivot.php:49](Modules/Fixcity/app/Models/BasePivot.php) (Modulo: Fixcity)
- `Category::casts` - [Modules/Fixcity/app/Models/Category.php:117](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `Faq::casts` - [Modules/Fixcity/app/Models/Faq.php:63](Modules/Fixcity/app/Models/Faq.php) (Modulo: Fixcity)
- `FaqCategory::casts` - [Modules/Fixcity/app/Models/FaqCategory.php:67](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `PushSubscription::casts` - [Modules/Fixcity/app/Models/PushSubscription.php:58](Modules/Fixcity/app/Models/PushSubscription.php) (Modulo: Fixcity)
- `Ticket::casts` - [Modules/Fixcity/app/Models/Ticket.php:188](Modules/Fixcity/app/Models/Ticket.php) (Modulo: Fixcity)
- `TicketCategory::casts` - [Modules/Fixcity/app/Models/TicketCategory.php:51](Modules/Fixcity/app/Models/TicketCategory.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Gdpr/app/Models/BaseModel.php:58](Modules/Gdpr/app/Models/BaseModel.php) (Modulo: Gdpr)
- `BaseMorphPivot::casts` - [Modules/Gdpr/app/Models/BaseMorphPivot.php:67](Modules/Gdpr/app/Models/BaseMorphPivot.php) (Modulo: Gdpr)
- `BasePivot::casts` - [Modules/Gdpr/app/Models/BasePivot.php:47](Modules/Gdpr/app/Models/BasePivot.php) (Modulo: Gdpr)
- `Address::casts` - [Modules/Geo/app/Models/Address.php:190](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Geo/app/Models/BaseModel.php:59](Modules/Geo/app/Models/BaseModel.php) (Modulo: Geo)
- `BaseMorphPivot::casts` - [Modules/Geo/app/Models/BaseMorphPivot.php:59](Modules/Geo/app/Models/BaseMorphPivot.php) (Modulo: Geo)
- `BasePivot::casts` - [Modules/Geo/app/Models/BasePivot.php:45](Modules/Geo/app/Models/BasePivot.php) (Modulo: Geo)
- `Comune::casts` - [Modules/Geo/app/Models/Comune.php:131](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::casts` - [Modules/Geo/app/Models/Locality.php:53](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Location::casts` - [Modules/Geo/app/Models/Location.php:89](Modules/Geo/app/Models/Location.php) (Modulo: Geo)
- `Place::casts` - [Modules/Geo/app/Models/Place.php:117](Modules/Geo/app/Models/Place.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Job/app/Models/BaseModel.php:74](Modules/Job/app/Models/BaseModel.php)
- `BaseMorphPivot::casts` - [Modules/Job/app/Models/BaseMorphPivot.php:56](Modules/Job/app/Models/BaseMorphPivot.php)
- `Export::casts` - [Modules/Job/app/Models/Export.php:77](Modules/Job/app/Models/Export.php)
- `FailedImportRow::casts` - [Modules/Job/app/Models/FailedImportRow.php:81](Modules/Job/app/Models/FailedImportRow.php)
- `FailedJob::casts` - [Modules/Job/app/Models/FailedJob.php:81](Modules/Job/app/Models/FailedJob.php)
- `Import::casts` - [Modules/Job/app/Models/Import.php:120](Modules/Job/app/Models/Import.php)
- `Job::casts` - [Modules/Job/app/Models/Job.php:134](Modules/Job/app/Models/Job.php)
- `JobBatch::casts` - [Modules/Job/app/Models/JobBatch.php:182](Modules/Job/app/Models/JobBatch.php)
- `JobManager::casts` - [Modules/Job/app/Models/JobManager.php:163](Modules/Job/app/Models/JobManager.php)
- `Result::casts` - [Modules/Job/app/Models/Result.php:111](Modules/Job/app/Models/Result.php)
- `Schedule::casts` - [Modules/Job/app/Models/Schedule.php:209](Modules/Job/app/Models/Schedule.php)
- `ScheduleHistory::casts` - [Modules/Job/app/Models/ScheduleHistory.php:129](Modules/Job/app/Models/ScheduleHistory.php)
- `Task::casts` - [Modules/Job/app/Models/Task.php:355](Modules/Job/app/Models/Task.php)
- `TaskComment::casts` - [Modules/Job/app/Models/TaskComment.php:57](Modules/Job/app/Models/TaskComment.php)
- `BaseModel::casts` - [Modules/Lang/app/Models/BaseModel.php:63](Modules/Lang/app/Models/BaseModel.php) (Modulo: Lang)
- `BaseModelLang::casts` - [Modules/Lang/app/Models/BaseModelLang.php:71](Modules/Lang/app/Models/BaseModelLang.php) (Modulo: Lang)
- `BaseMorphPivot::casts` - [Modules/Lang/app/Models/BaseMorphPivot.php:55](Modules/Lang/app/Models/BaseMorphPivot.php) (Modulo: Lang)
- `Post::casts` - [Modules/Lang/app/Models/Post.php:292](Modules/Lang/app/Models/Post.php) (Modulo: Lang)
- `TranslationFile::casts` - [Modules/Lang/app/Models/TranslationFile.php:90](Modules/Lang/app/Models/TranslationFile.php) (Modulo: Lang)
- `BaseModel::casts` - [Modules/Media/app/Models/BaseModel.php:61](Modules/Media/app/Models/BaseModel.php) (Modulo: Media)
- `Media::casts` - [Modules/Media/app/Models/Media.php:340](Modules/Media/app/Models/Media.php) (Modulo: Media)
- `BaseModel::casts` - [Modules/Notify/app/Models/BaseModel.php:60](Modules/Notify/app/Models/BaseModel.php) (Modulo: Notify)
- `BaseMorphPivot::casts` - [Modules/Notify/app/Models/BaseMorphPivot.php:56](Modules/Notify/app/Models/BaseMorphPivot.php) (Modulo: Notify)
- `BasePivot::casts` - [Modules/Notify/app/Models/BasePivot.php:52](Modules/Notify/app/Models/BasePivot.php) (Modulo: Notify)
- `Contact::casts` - [Modules/Notify/app/Models/Contact.php:179](Modules/Notify/app/Models/Contact.php) (Modulo: Notify)
- `MailTemplate::casts` - [Modules/Notify/app/Models/MailTemplate.php:100](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `MailTemplateLog::casts` - [Modules/Notify/app/Models/MailTemplateLog.php:68](Modules/Notify/app/Models/MailTemplateLog.php) (Modulo: Notify)
- `MailTemplateVersion::casts` - [Modules/Notify/app/Models/MailTemplateVersion.php:132](Modules/Notify/app/Models/MailTemplateVersion.php) (Modulo: Notify)
- `Notification::casts` - [Modules/Notify/app/Models/Notification.php:114](Modules/Notify/app/Models/Notification.php) (Modulo: Notify)
- `NotificationLog::casts` - [Modules/Notify/app/Models/NotificationLog.php:83](Modules/Notify/app/Models/NotificationLog.php) (Modulo: Notify)
- `NotificationTemplate::casts` - [Modules/Notify/app/Models/NotificationTemplate.php:120](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)
- `NotificationTemplateVersion::casts` - [Modules/Notify/app/Models/NotificationTemplateVersion.php:67](Modules/Notify/app/Models/NotificationTemplateVersion.php) (Modulo: Notify)
- `NotifyTheme::casts` - [Modules/Notify/app/Models/NotifyTheme.php:186](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)
- `BaseModel::casts` - [Modules/Rating/app/Models/BaseModel.php:55](Modules/Rating/app/Models/BaseModel.php) (Modulo: Rating)
- `BaseMorphPivot::casts` - [Modules/Rating/app/Models/BaseMorphPivot.php:59](Modules/Rating/app/Models/BaseMorphPivot.php) (Modulo: Rating)
- `Rating::casts` - [Modules/Rating/app/Models/Rating.php:132](Modules/Rating/app/Models/Rating.php) (Modulo: Rating)
- `BaseModel::casts` - [Modules/Tenant/app/Models/BaseModel.php:61](Modules/Tenant/app/Models/BaseModel.php) (Modulo: Tenant)
- `Tenant::casts` - [Modules/Tenant/app/Models/Tenant.php:93](Modules/Tenant/app/Models/Tenant.php) (Modulo: Tenant)
- `TestSushiModel::casts` - [Modules/Tenant/app/Models/TestSushiModel.php:127](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `name::casts` - [Modules/User/app/Models/Authentication.php:74](Modules/User/app/Models/Authentication.php) (Modulo: User)
- `AuthenticationLog::casts` - [Modules/User/app/Models/AuthenticationLog.php:62](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `BaseModel::casts` - [Modules/User/app/Models/BaseModel.php:58](Modules/User/app/Models/BaseModel.php) (Modulo: User)
- `BaseMorphPivot::casts` - [Modules/User/app/Models/BaseMorphPivot.php:65](Modules/User/app/Models/BaseMorphPivot.php) (Modulo: User)
- `BasePivot::casts` - [Modules/User/app/Models/BasePivot.php:49](Modules/User/app/Models/BasePivot.php) (Modulo: User)
- `BaseProfile::casts` - [Modules/User/app/Models/BaseProfile.php:169](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::casts` - [Modules/User/app/Models/BaseUser.php:85](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `BaseUuidModel::casts` - [Modules/User/app/Models/BaseUuidModel.php:59](Modules/User/app/Models/BaseUuidModel.php) (Modulo: User)
- `Device::casts` - [Modules/User/app/Models/Device.php:60](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::casts` - [Modules/User/app/Models/DeviceUser.php:100](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `ModelHasRole::casts` - [Modules/User/app/Models/ModelHasRole.php:75](Modules/User/app/Models/ModelHasRole.php) (Modulo: User)
- `Notification::casts` - [Modules/User/app/Models/Notification.php:80](Modules/User/app/Models/Notification.php) (Modulo: User)
- `OauthAccessToken::casts` - [Modules/User/app/Models/OauthAccessToken.php:57](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::casts` - [Modules/User/app/Models/OauthClient.php:62](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `PermissionRole::casts` - [Modules/User/app/Models/PermissionRole.php:53](Modules/User/app/Models/PermissionRole.php) (Modulo: User)
- `SocialProvider::casts` - [Modules/User/app/Models/SocialProvider.php:105](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `Team::casts` - [Modules/User/app/Models/Team.php:34](Modules/User/app/Models/Team.php) (Modulo: User)
- `Tenant::casts` - [Modules/User/app/Models/Tenant.php:45](Modules/User/app/Models/Tenant.php) (Modulo: User)
- `BaseExtra::casts` - [Modules/Xot/app/Models/BaseExtra.php:80](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)
- `BaseModel::casts` - [Modules/Xot/app/Models/BaseModel.php:55](Modules/Xot/app/Models/BaseModel.php) (Modulo: Xot)
- `BaseMorphPivot::casts` - [Modules/Xot/app/Models/BaseMorphPivot.php:99](Modules/Xot/app/Models/BaseMorphPivot.php) (Modulo: Xot)
- `Log::casts` - [Modules/Xot/app/Models/Log.php:91](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::casts` - [Modules/Xot/app/Models/Module.php:81](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
protected function casts(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (105 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 7. Metodo: `clearCache`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `ComuneJson::clearCache` - [Modules/Geo/app/Models/ComuneJson.php:296](Modules/Geo/app/Models/ComuneJson.php) (Modulo: Geo)
- `GeoDataService::clearCache` - [Modules/Geo/app/Services/GeoDataService.php:218](Modules/Geo/app/Services/GeoDataService.php) (Modulo: Geo)
- `ScheduleService::clearCache` - [Modules/Job/app/Services/ScheduleService.php:42](Modules/Job/app/Services/ScheduleService.php)

**Signature**:
```php
public static function clearCache(bool $verbose = false): ?array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 8. Metodo: `getDisplayNameAttribute`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `Job::getDisplayNameAttribute` - [Modules/Job/app/Models/Job.php:119](Modules/Job/app/Models/Job.php)
- `BaseProfile::getDisplayNameAttribute` - [Modules/User/app/Models/BaseProfile.php:188](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::getDisplayNameAttribute` - [Modules/User/app/Models/BaseUser.php:263](Modules/User/app/Models/BaseUser.php) (Modulo: User)

**Signature**:
```php
public function getDisplayNameAttribute(): ?string
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 9. Metodo: `getOptions`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 25%

**Trovato in  file4 file**:

- `Locality::getOptions` - [Modules/Geo/app/Models/Locality.php:87](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Province::getOptions` - [Modules/Geo/app/Models/Province.php:71](Modules/Geo/app/Models/Province.php) (Modulo: Geo)
- `Region::getOptions` - [Modules/Geo/app/Models/Region.php:78](Modules/Geo/app/Models/Region.php) (Modulo: Geo)
- `Schedule::getOptions` - [Modules/Job/app/Models/Schedule.php:293](Modules/Job/app/Models/Schedule.php)

**Signature**:
```php
public static function getOptions(Get $get): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (4 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 10. Metodo: `execute`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 9%

**Trovato in  file62 file**:

- `CompletionAction::execute` - [Modules/AI/app/Actions/CompletionAction.php:18](Modules/AI/app/Actions/CompletionAction.php) (Modulo: AI)
- `BasicSentimentAnalyzer::execute` - [Modules/AI/app/Actions/SentimentAction.php:91](Modules/AI/app/Actions/SentimentAction.php) (Modulo: AI)
- `LogActivityAction::execute` - [Modules/Activity/app/Actions/LogActivityAction.php:31](Modules/Activity/app/Actions/LogActivityAction.php) (Modulo: Activity)
- `LogModelCreatedAction::execute` - [Modules/Activity/app/Actions/LogModelCreatedAction.php:28](Modules/Activity/app/Actions/LogModelCreatedAction.php) (Modulo: Activity)
- `LogModelDeletedAction::execute` - [Modules/Activity/app/Actions/LogModelDeletedAction.php:28](Modules/Activity/app/Actions/LogModelDeletedAction.php) (Modulo: Activity)
- `LogModelUpdatedAction::execute` - [Modules/Activity/app/Actions/LogModelUpdatedAction.php:28](Modules/Activity/app/Actions/LogModelUpdatedAction.php) (Modulo: Activity)
- `LogUserLoginAction::execute` - [Modules/Activity/app/Actions/LogUserLoginAction.php:26](Modules/Activity/app/Actions/LogUserLoginAction.php) (Modulo: Activity)
- `LogUserLogoutAction::execute` - [Modules/Activity/app/Actions/LogUserLogoutAction.php:26](Modules/Activity/app/Actions/LogUserLogoutAction.php) (Modulo: Activity)
- `ImportFromNewsApi::execute` - [Modules/Blog/app/Actions/ImportFromNewsApi.php:20](Modules/Blog/app/Actions/ImportFromNewsApi.php) (Modulo: Blog)
- `GetStyleClassAction::execute` - [Modules/Cms/app/Actions/GetStyleClassAction.php:15](Modules/Cms/app/Actions/GetStyleClassAction.php) (Modulo: Cms)
- `GetViewThemeByViewAction::execute` - [Modules/Cms/app/Actions/GetViewThemeByViewAction.php:13](Modules/Cms/app/Actions/GetViewThemeByViewAction.php) (Modulo: Cms)
- `SaveFooterConfigAction::execute` - [Modules/Cms/app/Actions/SaveFooterConfigAction.php:14](Modules/Cms/app/Actions/SaveFooterConfigAction.php) (Modulo: Cms)
- `SaveHeadernavConfigAction::execute` - [Modules/Cms/app/Actions/SaveHeadernavConfigAction.php:12](Modules/Cms/app/Actions/SaveHeadernavConfigAction.php) (Modulo: Cms)
- `ChangeStatus::execute` - [Modules/Fixcity/app/Actions/ChangeStatus.php:12](Modules/Fixcity/app/Actions/ChangeStatus.php) (Modulo: Fixcity)
- `GenerateTicketsAction::execute` - [Modules/Fixcity/app/Actions/GenerateTicketsAction.php:24](Modules/Fixcity/app/Actions/GenerateTicketsAction.php) (Modulo: Fixcity)
- `CalculateDistanceAction::execute` - [Modules/Geo/app/Actions/CalculateDistanceAction.php:47](Modules/Geo/app/Actions/CalculateDistanceAction.php) (Modulo: Geo)
- `ClusterLocationsAction::execute` - [Modules/Geo/app/Actions/ClusterLocationsAction.php:25](Modules/Geo/app/Actions/ClusterLocationsAction.php) (Modulo: Geo)
- `FilterCoordinatesAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesAction.php:29](Modules/Geo/app/Actions/FilterCoordinatesAction.php) (Modulo: Geo)
- `FilterCoordinatesInRadius::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadius.php:15](Modules/Geo/app/Actions/FilterCoordinatesInRadius.php) (Modulo: Geo)
- `FilterCoordinatesInRadiusAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php:31](Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php) (Modulo: Geo)
- `FormatCoordinatesAction::execute` - [Modules/Geo/app/Actions/FormatCoordinatesAction.php:11](Modules/Geo/app/Actions/FormatCoordinatesAction.php) (Modulo: Geo)
- `GetAddressDataFromFullAddressAction::execute` - [Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php:36](Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php) (Modulo: Geo)
- `GetBoundingBoxAction::execute` - [Modules/Geo/app/Actions/GetBoundingBoxAction.php:12](Modules/Geo/app/Actions/GetBoundingBoxAction.php) (Modulo: Geo)
- `GetCoordinatesAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesAction.php:23](Modules/Geo/app/Actions/GetCoordinatesAction.php) (Modulo: Geo)
- `GetCoordinatesByAddressAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php:13](Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php) (Modulo: Geo)
- `OptimizeRouteAction::execute` - [Modules/Geo/app/Actions/OptimizeRouteAction.php:25](Modules/Geo/app/Actions/OptimizeRouteAction.php) (Modulo: Geo)
- `UpdateCoordinatesAction::execute` - [Modules/Geo/app/Actions/UpdateCoordinatesAction.php:24](Modules/Geo/app/Actions/UpdateCoordinatesAction.php) (Modulo: Geo)
- `ValidateCoordinatesAction::execute` - [Modules/Geo/app/Actions/ValidateCoordinatesAction.php:9](Modules/Geo/app/Actions/ValidateCoordinatesAction.php) (Modulo: Geo)
- `DummyAction::execute` - [Modules/Job/app/Actions/DummyAction.php:16](Modules/Job/app/Actions/DummyAction.php)
- `ExecuteTaskAction::execute` - [Modules/Job/app/Actions/ExecuteTaskAction.php:12](Modules/Job/app/Actions/ExecuteTaskAction.php)
- `GetTaskCommandsAction::execute` - [Modules/Job/app/Actions/GetTaskCommandsAction.php:16](Modules/Job/app/Actions/GetTaskCommandsAction.php)
- `GetTaskFrequenciesAction::execute` - [Modules/Job/app/Actions/GetTaskFrequenciesAction.php:17](Modules/Job/app/Actions/GetTaskFrequenciesAction.php)
- `GetAllModuleTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllModuleTranslationAction.php:20](Modules/Lang/app/Actions/GetAllModuleTranslationAction.php) (Modulo: Lang)
- `GetAllTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllTranslationAction.php:20](Modules/Lang/app/Actions/GetAllTranslationAction.php) (Modulo: Lang)
- `GetTransPathAction::execute` - [Modules/Lang/app/Actions/GetTransPathAction.php:20](Modules/Lang/app/Actions/GetTransPathAction.php) (Modulo: Lang)
- `PublishTranslationAction::execute` - [Modules/Lang/app/Actions/PublishTranslationAction.php:21](Modules/Lang/app/Actions/PublishTranslationAction.php) (Modulo: Lang)
- `ReadTranslationFileAction::execute` - [Modules/Lang/app/Actions/ReadTranslationFileAction.php:22](Modules/Lang/app/Actions/ReadTranslationFileAction.php) (Modulo: Lang)
- `SaveTransAction::execute` - [Modules/Lang/app/Actions/SaveTransAction.php:21](Modules/Lang/app/Actions/SaveTransAction.php) (Modulo: Lang)
- `SyncTranslationsAction::execute` - [Modules/Lang/app/Actions/SyncTranslationsAction.php:23](Modules/Lang/app/Actions/SyncTranslationsAction.php) (Modulo: Lang)
- `TransArrayAction::execute` - [Modules/Lang/app/Actions/TransArrayAction.php:25](Modules/Lang/app/Actions/TransArrayAction.php) (Modulo: Lang)
- `TransCollectionAction::execute` - [Modules/Lang/app/Actions/TransCollectionAction.php:26](Modules/Lang/app/Actions/TransCollectionAction.php) (Modulo: Lang)
- `WriteTranslationFileAction::execute` - [Modules/Lang/app/Actions/WriteTranslationFileAction.php:29](Modules/Lang/app/Actions/WriteTranslationFileAction.php) (Modulo: Lang)
- `GetAttachmentsSchemaAction::execute` - [Modules/Media/app/Actions/GetAttachmentsSchemaAction.php:36](Modules/Media/app/Actions/GetAttachmentsSchemaAction.php) (Modulo: Media)
- `SaveAttachmentsAction::execute` - [Modules/Media/app/Actions/SaveAttachmentsAction.php:17](Modules/Media/app/Actions/SaveAttachmentsAction.php) (Modulo: Media)
- `BuildMailMessageAction::execute` - [Modules/Notify/app/Actions/BuildMailMessageAction.php:21](Modules/Notify/app/Actions/BuildMailMessageAction.php) (Modulo: Notify)
- `EsendexSendAction::execute` - [Modules/Notify/app/Actions/EsendexSendAction.php:31](Modules/Notify/app/Actions/EsendexSendAction.php) (Modulo: Notify)
- `NetfunSendAction::execute` - [Modules/Notify/app/Actions/NetfunSendAction.php:40](Modules/Notify/app/Actions/NetfunSendAction.php) (Modulo: Notify)
- `SendAppointmentNotificationAction::execute` - [Modules/Notify/app/Actions/SendAppointmentNotificationAction.php:31](Modules/Notify/app/Actions/SendAppointmentNotificationAction.php) (Modulo: Notify)
- `SendNotificationAction::execute` - [Modules/Notify/app/Actions/SendNotificationAction.php:34](Modules/Notify/app/Actions/SendNotificationAction.php) (Modulo: Notify)
- `SmtpMailSendAction::execute` - [Modules/Notify/app/Actions/SmtpMailSendAction.php:16](Modules/Notify/app/Actions/SmtpMailSendAction.php) (Modulo: Notify)
- `GetTenantNameAction::execute` - [Modules/Tenant/app/Actions/GetTenantNameAction.php:23](Modules/Tenant/app/Actions/GetTenantNameAction.php) (Modulo: Tenant)
- `GetUserDataAction::execute` - [Modules/UI/app/Actions/GetUserDataAction.php:14](Modules/UI/app/Actions/GetUserDataAction.php) (Modulo: UI)
- `GetCurrentDeviceAction::execute` - [Modules/User/app/Actions/GetCurrentDeviceAction.php:25](Modules/User/app/Actions/GetCurrentDeviceAction.php) (Modulo: User)
- `ExecuteArtisanCommandAction::execute` - [Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php:50](Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php) (Modulo: Xot)
- `GeneratePdfAction::execute` - [Modules/Xot/app/Actions/GeneratePdfAction.php:14](Modules/Xot/app/Actions/GeneratePdfAction.php) (Modulo: Xot)
- `GetModelByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelByModelTypeAction.php:23](Modules/Xot/app/Actions/GetModelByModelTypeAction.php) (Modulo: Xot)
- `GetModelClassByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php:22](Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php) (Modulo: Xot)
- `GetModelTypeByModelAction::execute` - [Modules/Xot/app/Actions/GetModelTypeByModelAction.php:22](Modules/Xot/app/Actions/GetModelTypeByModelAction.php) (Modulo: Xot)
- `GetTransKeyAction::execute` - [Modules/Xot/app/Actions/GetTransKeyAction.php:20](Modules/Xot/app/Actions/GetTransKeyAction.php) (Modulo: Xot)
- `GetViewAction::execute` - [Modules/Xot/app/Actions/GetViewAction.php:25](Modules/Xot/app/Actions/GetViewAction.php) (Modulo: Xot)
- `GetViewByClassAction::execute` - [Modules/Xot/app/Actions/GetViewByClassAction.php:27](Modules/Xot/app/Actions/GetViewByClassAction.php) (Modulo: Xot)
- `ParsePrintPageStringAction::execute` - [Modules/Xot/app/Actions/ParsePrintPageStringAction.php:28](Modules/Xot/app/Actions/ParsePrintPageStringAction.php) (Modulo: Xot)

**Signature**:
```php
public function execute(string $prompt): CompletionData
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (62 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata
