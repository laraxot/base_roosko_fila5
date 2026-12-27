# domain-05

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti.md`

---
title: "Gdpr · Storie e requisiti"
type: reference
qmd: "Gdpr Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PRODUCT ROADMAP](#product-roadmap-fbc086303a) · `PRODUCT_ROADMAP.md`
- [SPRINT PLANNING](#sprint-planning-cdbcc9006c) · `SPRINT_PLANNING.md`
- [Project context — Gdpr](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [BMAD Brainstorming — Gdpr](#bmad-brainstorming-e796c49dcf) · `bmad-brainstorming.md`
- [BMAD Planning — Gdpr](#bmad-planning-225477bf64) · `bmad-planning.md`
- [Gdpr Module — BMAD Stories & Remaining Work](#bmad-remaining-work-1595bb0913) · `bmad-remaining-work.md`
- [Gdpr — completion backlog](#completion-backlog-ccc3d56ca6) · `completion-backlog.md`
- [log attivita](#log-attivita-e7df5052c8) · `development/roadmap/log-attivita.md`
- [Overflow history (ceiling 100)](#overflow-history-551bb2d4b6) · `digests/overflow-history.md`
- [gdpr compliance roadmap](#gdpr-compliance-roadmap-2b31e54baf) · `gdpr-compliance-roadmap.md`
- [phpstan merge conflicts roadmap](#phpstan-merge-conflicts-roadmap-97917fe895) · `phpstan-merge-conflicts-roadmap.md`
- [phpstan phpdoc migration errors roadmap](#phpstan-phpdoc-migration-errors-roadmap-401af65451) · `phpstan-phpdoc-migration-errors-roadmap.md`
- [phpstan roadmap](#phpstan-roadmap-e804b07b50) · `phpstan-roadmap.md`
- [product roadmap](#product-roadmap-9f2205f37a) · `product-roadmap.md`
- [q4 roadmap](#q4-roadmap-5d4c8f8f21) · `roadmap/-q4-roadmap.md`
- [00 Index](#00-index-a264386d1e) · `roadmap/00-index.md`
- [00 overview](#00-overview-dcc3613ee3) · `roadmap/00-overview.md`
- [01 current state](#01-current-state-811aadb00c) · `roadmap/01-current-state.md`
- [01 now](#01-now-dee90f209c) · `roadmap/01-now.md`
- [02 goals](#02-goals-7e5101f2fd) · `roadmap/02-goals.md`
- [02 next](#02-next-634f0127ec) · `roadmap/02-next.md`
- [03 later](#03-later-7b00a20828) · `roadmap/03-later.md`
- [03 workstreams](#03-workstreams-054ff2df00) · `roadmap/03-workstreams.md`
- [04 milestones](#04-milestones-43de9a6aa3) · `roadmap/04-milestones.md`
- [04 risks](#04-risks-c98ea1e40c) · `roadmap/04-risks.md`
- [README](#readme-c274e4859c) · `roadmap/README.md`
- [index](#index-acff0ed550) · `roadmap/index.md`
- [GDPR Module Roadmap (2025 Q4)](#roadmap-gdpr-module-q4-b3c1660f59) · `roadmap/roadmap-gdpr-module-q4.md`
- [2025 q4 roadmap](#roadmap-gdpr-module-0f0eb871c8) · `roadmap/roadmap-gdpr-module.md`
- [roadmap](#roadmap-51abe96bc4) · `roadmap.md`
- [sprint planning meeting](#sprint-planning-meeting-44941cb7d2) · `sprint-planning-meeting.md`
- [sprint planning](#sprint-planning-cea677b2e9) · `sprint-planning.md`
- [bmad method](#bmad-method-58f06866a8) · `wiki/bmad-method.md`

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

# Gdpr Module - Product Roadmap

**Module:** Gdpr
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team
**Status:** In Development

---
## Vision Statement

To ensure **complete GDPR compliance** across the platform, protecting user privacy rights while maintaining operational efficiency and building user trust through transparent data practices.

### Vision Pillars

1. **Compliance:** Meet all GDPR requirements
2. **Transparency:** Clear data practices communication
3. **User Control:** Easy exercise of data rights
4. **Security:** Protect personal data
5. **Accountability:** Documented compliance processes

---

## Quarterly Timeline (2026)

### Q1 2026 - Foundation
- Consent management
- Privacy policy system
- Data inventory

### Q2 2026 - User Rights
- Data access requests
- Data portability
- Right to erasure

### Q3 2026 - Advanced Compliance
- Data processing records
- Privacy impact assessments
- Breach notification

### Q4 2026 - Automation
- Automated compliance checks
- Privacy dashboard
- Audit reporting

---

## Now / Next / Later

### NOW
- [ ] Consent capture and storage
- [ ] Privacy policy management
- [ ] Data subject request workflow
- [ ] Cookie consent banner

### NEXT
- [ ] Data export functionality
- [ ] Account deletion workflow
- [ ] Data processing registry
- [ ] Vendor management

### LATER
- [ ] Automated compliance monitoring
- [ ] Privacy impact assessment tool
- [ ] Breach detection system
- [ ] AI-powered data mapping

---

## Milestones

| Milestone | Target | Success Criteria |
|-----------|--------|------------------|
| **M1: Consent Management** | March 31, 2026 | All consents tracked |
| **M2: Data Rights** | June 30, 2026 | DSAR workflow operational |
| **M3: Documentation** | September 30, 2026 | RoPA complete |
| **M4: Audit Ready** | December 31, 2026 | External audit passed |

---

## Dependencies

| Module | Type |
|--------|------|
| **User** | Required |
| **Activity** | Required |
| **Tenant** | Required |
| **Notify** | Optional |

---

## Success Metrics

| Metric | Q1 | Q2 | Q3 | Q4 |
|--------|-----|-----|-----|-----|
| **Consent Coverage** | 80% | 95% | 100% | 100% |
| **DSAR Response Time** | 30 days | 21 days | 14 days | 7 days |
| **Compliance Score** | 70% | 85% | 95% | 100% |
| **Privacy Complaints** | <10 | <5 | <2 | 0 |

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

# Gdpr Module - Sprint Planning

**Module:** Gdpr
**Sprint:** Sprint 1 (March 12-25, 2026)
**Version:** 1.0.0

---
## Sprint Goal

Implement core GDPR consent management and data subject request workflows.

**Success Criteria:**
- ✅ Consent capture and storage working
- ✅ Cookie banner deployed
- ✅ DSAR submission workflow functional
- ✅ Privacy policy system in place
- ✅ Legal review passed

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| GDPR-101 | Consent management | 8 |
| GDPR-102 | Cookie banner | 5 |
| GDPR-103 | DSAR submission | 5 |
| GDPR-104 | Privacy policy display | 3 |
| GDPR-105 | Consent preferences | 5 |
| GDPR-106 | GDPR tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| Frontend | 50% |
| Legal | 25% |
| QA | 50% |

**Capacity:** 28 story points

---

## Definition of Done

- Acceptance criteria met
- Legal review passed
- Code reviewed
- Tests passing

---

## Risks

| Risk | Mitigation |
|------|------------|
| **Legal non-compliance** | Early legal review |
| **Complex requirements** | Phased implementation |

---

*Last Updated: March 12, 2026*


<a id="project-context-ea3f0ed968"></a>

## Project context — Gdpr

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context — Gdpr"
type: constitution
module: Gdpr
track: bmad-method
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, gdpr]
qmd: "project context gdpr costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione — Gdpr

Rendere consenso, trattamenti, revoca, export e cancellazione evidenze comprensibili e tenant-owned.

## Utenti

cittadino interessato, DPO/tenant admin, operatore

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](domain-05.md#bmad-planning-225477bf64)
- [bmad-brainstorming.md](domain-05.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](product-stories-01.md)


<a id="bmad-brainstorming-e796c49dcf"></a>

## BMAD Brainstorming — Gdpr

Fonte `bmad-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Brainstorming — Gdpr"
type: bmad-brainstorming
status: synthesized
module: Gdpr
track: bmad-method
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, gdpr]
qmd: "bmad brainstorming gdpr perche insight rischi"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Domanda guida

Come separare evidenza tecnica e significato legale senza hardcodare testi giuridici nel codice?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **Gdpr**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** cittadino interessato, DPO/tenant admin, operatore
- **Cosa:** Rendere consenso, trattamenti, revoca, export e cancellazione evidenze comprensibili e tenant-owned.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/Gdpr/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `bmad-method` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in Gdpr | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming — come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **Gdpr** e: Rendere consenso, trattamenti, revoca, export e cancellazione evidenze comprensibili e tenant-owned.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](domain-05.md#bmad-planning-225477bf64) — eseguire la Wave 1 e aggiornare il decision-log owner.


<a id="bmad-planning-225477bf64"></a>

## BMAD Planning — Gdpr

Fonte `bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning — Gdpr"
type: bmad-planning
status: active
module: Gdpr
track: bmad-method
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, gdpr]
qmd: "bmad planning gdpr scopo onde filament"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Rendere consenso, trattamenti, revoca, export e cancellazione evidenze comprensibili e tenant-owned.

## Perché questo owner

- **Utenti:** cittadino interessato, DPO/tenant admin, operatore
- **Track BMAD:** `bmad-method`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- Consent/Treatment resources
- evidence Actions
- subject rights flows

### Out
- interpretazione legale inventata dall'agente
- mix con policy Ticket

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Semantica acknowledgement tenant | Gdpr |
| 2 | Diritti interessato export/delete | Gdpr + User |
| 3 | Retention evidence | Gdpr |

## Filament blueprint

Resource/widget di competenza:

- ConsentResource
- TreatmentResource

Dettaglio contratto: [filament-blueprint.md](product-stories-01.md).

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


<a id="bmad-remaining-work-1595bb0913"></a>

## Gdpr Module — BMAD Stories & Remaining Work

Fonte `bmad-remaining-work.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Gdpr Module — BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, gdpr, module, stories, remaining-work]
related:
  - ../../docs/second-brain/project/bmad-architecture.md
status: draft
qmd: "gdpr module   bmad stories & remaining work gdpr"
~~~

</details>

# Gdpr Module — BMAD Stories & Remaining Work

## Module Overview
The GDPR module handles cookie consent, privacy policies, and data protection compliance.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Cookie Consent — Verify implementation and cookiebar integration
3. Module Documentation 📋
4. Test Coverage 📋
5. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files
- Verify cookiebar integration with Sixteen theme


<a id="completion-backlog-ccc3d56ca6"></a>

## Gdpr — completion backlog

Fonte `completion-backlog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Gdpr — completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, gdpr]
qmd: "gdpr   completion backlog gdpr"
~~~

</details>

# Gdpr — completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers consent, cookie state, legal pages, data export, account deletion, retention and accountability evidence.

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


<a id="log-attivita-e7df5052c8"></a>

## log attivita

Fonte `development/roadmap/log-attivita.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "log attivita"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log attivita"
issues: []
discussions: []
module: theme
topic: log-attivita
canonical: ../../../../../Themes/docs/shared-components/.gitkeep
status: superseded
superseded_by: backup-dati.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep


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

Overflow force-cap: 2 file oltre target 100.

### `note-codice/Console/Commands/fix.md` — fix



### `testing.md` — Testing Documentation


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


<a id="gdpr-compliance-roadmap-2b31e54baf"></a>

## gdpr compliance roadmap

Fonte `gdpr-compliance-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gdpr compliance roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gdpr compliance roadmap"
issues: []
discussions: []
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): La sezione 'Existing Structure' elenca come esistenti ConsentRecord, DataProcessing, DataSubject, GdprService, ConsentService e job di anonimizzazione; nel modulo esistono invece Consent, Treatment, Event, Profile e nessun Service (verificato 2026-10-14). E' una proposta, non lo stato. Contenuto non riscritto, verificare prima di usarlo.

# GDPR Module - Comprehensive Data Protection & Compliance System

## Overview

The GDPR module provides enterprise-grade General Data Protection Regulation (GDPR) compliance features including consent management, data processing records, rights management, and automated compliance workflows for Laravel applications.

## Current Implementation Status

### 🔴 **State**: Basic/Placeholder
**Completion**: 5%
**Priority**: Critical
**Estimated Development Time**: 10-12 weeks

### Existing Structure
```
Modules/Gdpr/
├── app/
│   ├── Models/
│   │   ├── ConsentRecord.php     (Basic)
│   │   ├── DataProcessing.php   (Planned)
│   │   ├── DataSubject.php     (Planned)
│   │   └── ComplianceAudit.php (Planned)
│   ├── Services/
│   │   ├── GdprService.php       (Basic)
│   │   ├── ConsentService.php    (Planned)
│   │   └── ComplianceService.php (Planned)
│   └── Jobs/
│       ├── AnonymizeData.php   (Planned)
│       ├── DeleteExpiredData.php (Planned)
│       └── GenerateReport.php   (Planned)
├── database/
│   ├── migrations/                   (Basic)
│   └── seeders/
└── tests/
    ├── Feature/
    └── Unit/
```

## Required Enterprise GDPR Features

### 1. **Consent Management System**
```php
// Enhanced Consent Management (Missing)
class ConsentRecord extends BaseModel
{
    protected $fillable = [
        'data_subject_id', 'user_id', 'consent_type', 'consent_given',
        'consent_date', 'withdrawal_date', 'ip_address',
        'user_agent', 'consent_text', 'version', 'purpose',
        'legal_basis', 'retention_period', 'data_categories'
    ];

    protected $casts = [
        'consent_given' => 'boolean',
        'consent_date' => 'datetime',
        'withdrawal_date' => 'datetime',
        'legal_basis' => ConsentLegalBasis::class,
        'data_categories' => 'array'
    ];

    // Relationships
    public function dataSubject() { return $this->belongsTo(DataSubject::class); }
    public function user() { return $this->belongsTo(User::class); }

    // Consent Operations
    public function recordWithdrawal(string $reason): void
    public function updateConsent(array $newData): ConsentRecord
    public function isConsentActive(): bool
    public function getRetentionExpiryDate(): ?Carbon
}

// Consent Types (Needed)
class ConsentType extends BaseModel
{
    const MARKETING = 'marketing';
    const ANALYTICS = 'analytics';
    const PERSONALIZATION = 'personalization';
    const COOKIES = 'cookies';
    const TRACKING = 'tracking';
    const PROFILING = 'profiling';
    const LOCATION = 'location';
    const HEALTH = 'health';
    const RESEARCH = 'research';
}
```

### 2. **Data Subject Rights Management**
```php
// Data Subject Rights Implementation (Missing)
class DataSubjectRights
{
    public function exerciseRightToAccess(DataSubject $subject): DataAccessRequest
    public function exerciseRightToRectification(DataSubject $subject, array $corrections): DataRectificationRequest
    public function exerciseRightToErasure(DataSubject $subject, string $reason): DataErasureRequest
    public function exerciseRightToPortability(DataSubject $subject): DataPortabilityRequest
    public function exerciseRightToRestrict(DataSubject $subject, array $restrictions): DataRestrictionRequest
    public function exerciseRightToObject(DataSubject $subject, string $objection): DataObjectionRequest

    // Right Exercise Workflow
    public function processRequest(DataRightsRequest $request): RightsProcessResult
    public function verifyIdentity(DataSubject $subject): bool
    public function generateDataPackage(DataSubject $subject): DataPackage
}
```

### 3. **Data Processing Records**
```php
// Processing Activities Registry (Missing)
class DataProcessingActivity extends BaseModel
{
    protected $fillable = [
        'data_controller', 'data_processor', 'purpose', 'legal_basis',
        'data_categories', 'recipients', 'retention_period',
        'security_measures', 'international_transfers', 'automated_decision_making',
        'profiling_activities', 'start_date', 'end_date', 'description'
    ];

    protected $casts = [
        'data_categories' => 'array',
        'recipients' => 'array',
        'security_measures' => 'array',
        'international_transfers' => 'array',
        'automated_decision_making' => 'boolean',
        'profiling_activities' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];

    // Processing Categories
    const LEGAL_BASESES = [
        'consent', 'contract', 'legal_obligation', 'vital_interests',
        'public_task', 'legitimate_interests'
    ];

    const DATA_CATEGORIES = [
        'personal_identifiers', 'special_categories', 'criminal_convictions',
        'health_data', 'racial_ethnic_data', 'political_opinions',
        'religious_beliefs', 'trade_union_membership', 'genetic_biometric',
        'sexual_orientation'
    ];
}
```

## Missing Critical GDPR Features

### 1. **Data Breach Management**
**Status**: ❌ Missing
**Priority**: Critical

```php
// Data Breach Response System (Needed)
class DataBreachManager
{
    public function detectBreach(array $indicators): ?DataBreach
    public function assessBreachRisk(DataBreach $breach): BreachRiskLevel
    public function notifySupervisoryAuthority(DataBreach $breach): void
    public function notifyDataSubjects(DataBreach $breach): void
    public function generateBreachReport(DataBreach $breach): BreachReport
    public function implementContainmentMeasures(DataBreach $breach): ContainmentPlan

    // Breach Timeline (72-hour rule)
    public function start72HourClock(DataBreach $breach): void
    public function getTimeToNotification(): int
    public function isWithinLegalTimeframe(): bool
}
```

### 2. **Data Minimization & Purpose Limitation**
```php
// Data Minimization Engine (Needed)
class DataMinimizationEngine
{
    public function analyzeDataCollection(Collection $dataPoints): MinimizationAnalysis
    public function suggestMinimizedDataset(Collection $requiredData): Collection
    public function validatePurposeLimitation(string $purpose, array $collectedData): ComplianceResult
    public function implementPurposeBasedFiltering(string $purpose): Collection
    public function auditDataRetention(array $dataItems): RetentionAudit
}
```

### 3. **Privacy by Design & Default**
**Status**: ❌ Missing
**Priority**: High

```php
// Privacy Engineering Framework (Needed)
class PrivacyByDesignFramework
{
    public function assessSystemPrivacy(SystemDesign $design): PrivacyAssessment
    public function implementPrivacyControls(array $controls): void
    public function validateDefaultPrivacySettings(): ComplianceResult
    public function generatePrivacyImpactAssessment(DataProcessingActivity $activity): ImpactAssessment
    public function designPrivacyArchitecture(SystemRequirements $requirements): PrivacyArchitecture
}
```

### 4. **Cross-Border Data Transfers**
**Status**: ❌ Missing
**Priority**: High

```php
// International Data Transfer Controller (Needed)
class DataTransferController
{
    public function validateAdequacy(string $destinationCountry): AdequacyResult
    public function implementStandardContractualClauses(string $destination): TransferAgreement
    public function assessThirdPartyCompliance(ThirdParty $processor): ComplianceStatus
    public function manageTransferMechanisms(array $data, string $destination): TransferMechanism
    public function maintainTransferRecords(DataTransfer $transfer): void
}
```

### 5. **Automated Decision Making & Profiling**
**Status**: ❌ Missing
**Priority**: Medium

```php
// Automated Decision Management (Needed)
class AutomatedDecisionManager
{
    public function assessDecisionRisk(DataProcessingActivity $activity): RiskAssessment
    public function provideHumanOversight(DataProcessingActivity $activity): OversightMechanism
    public function enableDecisionAppeal(DataSubject $subject, AutomatedDecision $decision): AppealProcess
    public function generateTransparencyReport(AutomatedDecision $decision): TransparencyReport
    public function testDecisionFairness(array $decisions, array $criteria): FairnessAnalysis
}
```

## Database Schema Design

### Optimized GDPR Tables
```sql
-- Data Subjects Table
CREATE TABLE data_subjects (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    identifier VARCHAR(255) NOT NULL,
    identifier_type ENUM('email', 'phone', 'account_id', 'national_id', 'custom') DEFAULT 'email',
    user_id BIGINT REFERENCES users(id),
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(255),
    phone VARCHAR(50),
    address TEXT,
    nationality VARCHAR(100),
    date_of_birth DATE,
    verification_status ENUM('verified', 'unverified', 'pending') DEFAULT 'unverified',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE INDEX idx_identifier (identifier_type, identifier)
);

-- Consent Records Table
CREATE TABLE consent_records (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    data_subject_id BIGINT REFERENCES data_subjects(id),
    user_id BIGINT REFERENCES users(id),
    consent_type ENUM('marketing', 'analytics', 'personalization', 'cookies', 'tracking', 'profiling', 'location', 'health', 'research'),
    consent_given BOOLEAN NOT NULL,
    consent_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    withdrawal_date TIMESTAMP NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    consent_text TEXT,
    version VARCHAR(50),
    purpose TEXT,
    legal_basis ENUM('consent', 'contract', 'legal_obligation', 'vital_interests', 'public_task', 'legitimate_interests'),
    retention_period VARCHAR(50),
    data_categories JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_subject_consent (data_subject_id, consent_type),
    INDEX idx_consent_status (consent_given, withdrawal_date),
    INDEX idx_user_consent (user_id, consent_type)
);

-- Data Processing Activities Table
CREATE TABLE data_processing_activities (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    data_controller VARCHAR(255) NOT NULL,
    data_processor VARCHAR(255) NOT NULL,
    purpose TEXT NOT NULL,
    legal_basis ENUM('consent', 'contract', 'legal_obligation', 'vital_interests', 'public_task', 'legitimate_interests') NOT NULL,
    data_categories JSON,
    recipients JSON,
    retention_period VARCHAR(100),
    security_measures JSON,
    international_transfers JSON,
    automated_decision_making BOOLEAN DEFAULT FALSE,
    profiling_activities BOOLEAN DEFAULT FALSE,
    start_date DATE,
    end_date DATE NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_controller_processor (data_controller, data_processor),
    INDEX idx_legal_basis (legal_basis),
    INDEX idx_dates (start_date, end_date)
);
```

## Development Roadmap

### Phase 1: Core GDPR Foundation (4 weeks)
1. **Consent Management**
   - Complete ConsentRecord model
   - Consent collection interfaces
   - Withdrawal and update mechanisms
   - Granular consent types

2. **Data Subject Management**
   - DataSubject model with verification
   - Rights exercise workflows
   - Identity verification system

3. **Processing Records**
   - DataProcessingActivity model
   - Automated logging system
   - Legal basis tracking

### Phase 2: Compliance Automation (4 weeks)
1. **Data Breach Response**
   - Breach detection system
   - 72-hour notification workflow
   - Supervisor authority reporting
   - Subject notification system

2. **Minimization Engine**
   - Data minimization algorithms
   - Purpose limitation validation
   - Retention policy enforcement

3. **Privacy by Design**
   - Privacy impact assessments
   - Default privacy settings
   - Privacy control implementations

### Phase 3: Advanced Features (4 weeks)
1. **International Transfers**
   - Adequacy assessment tools
   - Standard contractual clauses
   - Transfer mechanism management

2. **Profiling & AI Decisions**
   - Automated decision risk assessment
   - Human oversight mechanisms
   - Transparency and appeal processes

3. **Compliance Reporting**
   - Automated compliance reports
   - Privacy dashboard
   - Audit trail system

## API Design

### GDPR REST API
```php
Route::apiResource('data-subjects', DataSubjectController::class);
Route::apiResource('consent-records', ConsentRecordController::class);
Route::apiResource('data-processing-activities', DataProcessingController::class);

// GDPR-specific endpoints
Route::post('/gdpr/data-subjects/access', [DataRightsController::class, 'access']);
Route::post('/gdpr/data-subjects/rectify', [DataRightsController::class, 'rectify']);
Route::post('/gdpr/data-subjects/erase', [DataRightsController::class, 'erase']);
Route::post('/gdpr/data-subjects/port', [DataRightsController::class, 'port']);
Route::post('/gdpr/data-subjects/restrict', [DataRightsController::class, 'restrict']);
Route::post('/gdpr/data-subjects/object', [DataRightsController::class, 'object']);
Route::get('/gdpr/consents', [ConsentController::class, 'index']);
Route::post('/gdpr/consents/withdraw', [ConsentController::class, 'withdraw']);
Route::get('/gdpr/data-processing-records', [DataProcessingController::class, 'index']);
```

### Consent Management Events
```php
// GDPR Event System
Event::listen('consent.given', function (ConsentRecord $consent) {
    // Update processing activities
    // Send confirmation notification
    // Update consent dashboard
});

Event::listen('consent.withdrawn', function (ConsentRecord $consent) {
    // Process data deletion if required
    // Update processing records
    // Send withdrawal confirmation
});

Event::listen('data.breach.detected', function (DataBreach $breach) {
    // Start 72-hour clock
    // Notify security team
    // Begin containment procedures
});
```

## Security & Compliance

### Data Protection Measures
```php
class GdprSecurityService
{
    public function implementEncryptionRest(): EncryptionConfiguration
    public function implementPseudonymization(): PseudonymizationStrategy
    public function implementAccessControls(): AccessControlMatrix
    public function implementAuditLogging(): AuditTrailConfiguration
    public function conductDataProtectionImpactAssessment(DpiaRequest $request): DpiaResult
}
```

### Compliance Validation
```php
class GdprComplianceValidator
{
    public function validateConsentManagement(): ComplianceResult
    public function validateDataProcessingRecords(): ComplianceResult
    public function validateDataSubjectRights(): ComplianceResult
    public function validateBreachProcedures(): ComplianceResult
    public function validateInternationalTransfers(): ComplianceResult
    public function generateComplianceReport(): ComplianceReport
}
```

---


title: "gdpr compliance roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gdpr compliance roadmap"
issues: []
discussions: []
**Priority**: Critical Legal Requirement
**Estimated Completion**: 18-22 weeks with full team


<a id="phpstan-merge-conflicts-roadmap-97917fe895"></a>

## phpstan merge conflicts roadmap

Fonte `phpstan-merge-conflicts-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan merge conflicts roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan merge conflicts roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Roadmap: Risoluzione Merge Conflicts e PHPStan Errors - Modulo GDPR

**Status**: 🔴 Bloccante - Merge Conflicts da Risolvere
**Priorità**: CRITICA - Blocca esecuzione PHPStan
**Metodologia**: Super Mucca - La Litigata Interna

---
## 🔴 Problema Critico Identificato


<a id="phpstan-phpdoc-migration-errors-roadmap-401af65451"></a>

## phpstan phpdoc migration errors roadmap

Fonte `phpstan-phpdoc-migration-errors-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan phpdoc migration errors roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan phpdoc migration errors roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - PHPStan PHPDoc & Migration Errors Resolution Roadmap

**Stato**: 🟡 In Attesa di Implementazione
**Priorità**: ALTA (16 errori PHPDoc + 3 errori Migration)
**Metodologia**: Super Mucca - Analisi Profonda della Causa Radice
**Errori Totali**: 19 errori in 4 file

---
## 🎯 Obiettivo

Risolvere 19 errori PHPStan Level 10 nel modulo Gdpr, correggendo:
1. Sintassi PHPDoc errata (`@SuppressWarnings` con doppia parentesi)
2. Type hints mancanti nelle migrations (mixed types)

## 📊 Analisi degli Errori

### Comando Eseguito
```bash
./vendor/bin/phpstan analyse Modules --memory-limit=2G
```

### Categoria 1: PHPDoc Syntax Errors (16 errori)

#### Errore Pattern: @SuppressWarnings Syntax

**Sintassi Errata**:
```php
/**
 * @SuppressWarnings((PHPMD.UnusedFormalParameter))
 *                  ^^
 *                  Doppia parentesi - ERRORE!
 */
```

**Errore PHPStan**:
```
PHPDoc tag @SuppressWarnings has invalid value ((PHPMD.UnusedFormalParameter)):
Unexpected token ".UnusedFormalParameter)", expected ')' at offset X
```

#### File Affetti:

**1. ConsentPolicy.php (5 errori)**
- Linea 23: metodo `view()`
- Linea 41: metodo `create()`
- Linea 51: metodo `update()`
- Linea 61: metodo `delete()`
- Linea 71: metodo `deleteAny()`

**2. EventPolicy.php (5 errori)**
- Linea 23: metodo `view()`
- Linea 41: metodo `create()`
- Linea 51: metodo `update()`
- Linea 61: metodo `delete()`
- Linea 71: metodo `deleteAny()`

**3. GdprBasePolicy.php (1 errore)**
- Linea 16: Suppression generale

**4. ProfilePolicy.php (3 errori)** (Nota: file ha solo 3 errori invece di 5)
- Linea 23: metodo `view()`
- Linea 41: metodo `create()`
- Linea 51: metodo `update()`

### Categoria 2: Migration Mixed Type Errors (3 errori)

**File**: `Modules/Gdpr/database/migrations/2024_01_01_000005_create_consents_table.php`

#### Errore 1 (Linea 22):
```
Cannot call method primary() on mixed.
Cannot call method uuid() on mixed.
```

#### Errore 2 (Linea 23):
```
Cannot call method uuid() on mixed.
```

#### Errore 3 (Linea 25):
```
Cannot call method string() on mixed.
```

---

## 🔍 Analisi Approfondita - "La Litigata Interna"

### Parte 1: PHPDoc Errors

#### Pensiero 1: "È solo un typo, basta rimuovere una parentesi"
Sembra banale: `((PHPMD.UnusedFormalParameter))` → `(PHPMD.UnusedFormalParameter)`

#### Controargomento 1: "Ma perché ci sono doppi parentesi ovunque?"
Non è un singolo typo. È presente in 16 linee su 4 file. Questo suggerisce:
- Copy-paste error sistematico
- Possibile refactoring automatico mal riuscito
- Pattern inconsistente con altri moduli

#### Pensiero 2: "PHPMD syntax è `@SuppressWarnings(PHPMD.RuleName)`"
La sintassi corretta è documentata ufficialmente da PHPMD. Una sola parentesi.

#### Controargomento 2: "Ma questi SuppressWarnings sono legittimi?"
**DOMANDA CRITICA**: Stiamo nascondendo problemi reali o sono suppressions necessarie?

**ANALISI**:
- `UnusedFormalParameter` su Policy methods
- Laravel Policies hanno signature fisse: `public function action(User $user, ?Model $model)`
- Non tutti i parametri sono sempre usati (es. alcuni policy methods ignorano `$user`)
- **CONCLUSIONE**: I SuppressWarnings sono LEGITTIMI

#### Pensiero 3: "Dovrei rimuovere i SuppressWarnings e usare i parametri?"
Potrei aggiungere controlli sui parametri solo per evitare il warning.

#### Controargomento 3: "NO! Anti-pattern 'Make Work'"
Aggiungere codice solo per far passare gli analyzer è un anti-pattern. Se un parametro non serve per la logica business, non va usato. Il SuppressWarnings è la soluzione corretta.

**DECISIONE**: Correggere solo la sintassi, mantenere i SuppressWarnings.

### Parte 2: Migration Mixed Type Errors

#### Pensiero 1: "Il problema è che $table è di tipo mixed"
PHPStan non capisce che `$table` è un `Blueprint`.

#### Controargomento 1: "Ma perché è mixed? XotBaseMigration dovrebbe passare Blueprint!"
Verifichiamo il pattern usato:

```php
public function up(): void
{
    $this->tableCreate(function (Blueprint $table) {
        // ...
    });
}
```

**DOMANDA**: Il type hint `Blueprint $table` c'è?

#### Pensiero 2: "Forse manca il type hint nel callback"
Se il callback è definito come `function ($table)` senza type hint, PHPStan inferisce `mixed`.

#### Controargomento 2: "CLAUDE.md dice di estendere XotBaseMigration!"
Controlliamo se gli esempi mostrano il type hint.

**VERIFICA CLAUDE.md**:
```php
use Modules\Xot\Database\Migrations\XotBaseMigration;

class CreateUsersTable extends XotBaseMigration
{
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table) {
            // ✅ Type hint presente!
        });
    }
}
```

#### Pensiero 3: "Allora il file migration è scritto male"
Il file `create_consents_table.php` probabilmente ha:
```php
$this->tableCreate(function ($table) {  // ❌ No type hint!
```

Invece di:
```php
$this->tableCreate(function (Blueprint $table) {  // ✅ Con type hint!
```

**DECISIONE**: Aggiungere `Blueprint $table` type hint nella migration.

---

## 🛠️ Soluzioni Proposte

### Soluzione 1: Correzione PHPDoc Syntax

**❌ ERRATO (Codice Attuale)**:
```php
/**
 * @SuppressWarnings((PHPMD.UnusedFormalParameter))
 */
public function view(User $user, Consent $consent): bool
{
    return $user->can('view_consent');
}
```

**✅ CORRETTO (Con Sintassi Valida)**:
```php
/**
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
public function view(User $user, Consent $consent): bool
{
    return $user->can('view_consent');
}
```

**Razionale**:
- Sintassi PHPMD standard
- PHPStan parse correttamente l'annotation
- SuppressWarnings mantiene la sua funzione legittima

### Soluzione 2: Type Hint Migration

**❌ ERRATO (Codice Attuale - Ipotetico)**:
```php
public function up(): void
{
    $this->tableCreate(function ($table) {
        $table->uuid('id')->primary();  // ❌ $table è mixed!
        $table->uuid('profile_id');
        $table->string('consent_type');
    });
}
```

**✅ CORRETTO (Con Type Hint)**:
```php
use Illuminate\Database\Schema\Blueprint;

public function up(): void
{
    $this->tableCreate(function (Blueprint $table) {
        $table->uuid('id')->primary();  // ✅ $table è Blueprint!
        $table->uuid('profile_id');
        $table->string('consent_type');
    });
}
```

**Razionale**:
- PHPStan comprende il tipo del parametro
- IntelliSense/IDE autocompletion funziona
- Conformità ai pattern di esempio CLAUDE.md
- Nessuna modifica funzionale, solo type safety

---

## 📝 Piano di Implementazione

### Fase 1: Fix PHPDoc Syntax (16 errori)

**Task 1.1**: Preparazione
- [ ] Creare regex pattern per search & replace: `@SuppressWarnings\(\(PHPMD\.` → `@SuppressWarnings(PHPMD.`
- [ ] Creare regex pattern per chiusura: `\)\)` → `)`

**Task 1.2**: Correzione ConsentPolicy.php (5 errori)
- [ ] Aprire `Modules/Gdpr/app/Models/Policies/ConsentPolicy.php`
- [ ] Linea 23: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 41: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 51: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 61: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 71: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`

**Task 1.3**: Correzione EventPolicy.php (5 errori)
- [ ] Aprire `Modules/Gdpr/app/Models/Policies/EventPolicy.php`
- [ ] Linea 23: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 41: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 51: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 61: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 71: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`

**Task 1.4**: Correzione GdprBasePolicy.php (1 errore)
- [ ] Aprire `Modules/Gdpr/app/Models/Policies/GdprBasePolicy.php`
- [ ] Linea 16: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`

**Task 1.5**: Correzione ProfilePolicy.php (3 errori)
- [ ] Aprire `Modules/Gdpr/app/Models/Policies/ProfilePolicy.php`
- [ ] Linea 23: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 41: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`
- [ ] Linea 51: Correggere `@SuppressWarnings((` → `@SuppressWarnings(`

**Alternative - Automazione**:
```bash
# Search & Replace con sed (TESTARE PRIMA!)
find Modules/Gdpr/app/Models/Policies -name "*.php" -exec sed -i 's/@SuppressWarnings((PHPMD/@SuppressWarnings(PHPMD/g' {} \;
find Modules/Gdpr/app/Models/Policies -name "*.php" -exec sed -i 's/Parameter))/Parameter)/g' {} \;
```

### Fase 2: Fix Migration Type Hints (3 errori)

**Task 2.1**: Analisi file migration
- [ ] Aprire `Modules/Gdpr/database/migrations/2024_01_01_000005_create_consents_table.php`
- [ ] Verificare se `use Illuminate\Database\Schema\Blueprint;` è presente
- [ ] Verificare signature callback in `tableCreate()`

**Task 2.2**: Aggiunta Type Hint
- [ ] Assicurare import: `use Illuminate\Database\Schema\Blueprint;`
- [ ] Modificare: `function ($table)` → `function (Blueprint $table)`
- [ ] Salvare file

**Task 2.3**: Verifica pattern altre migrations
```bash
grep -r "tableCreate" Modules/Gdpr/database/migrations --include="*.php"
```
- [ ] Verificare che tutte le migrations abbiano il type hint
- [ ] Correggere eventuali altri casi

### Fase 3: Validazione Completa

**Task 3.1**: PHPStan modulo Gdpr
```bash
./vendor/bin/phpstan analyse Modules/Gdpr --level=10
```
**Risultato Atteso**: 0 errori

**Task 3.2**: PHPMD (Policy files)
```bash
./vendor/bin/phpmd Modules/Gdpr/app/Models/Policies text cleancode,unusedcode
```
**Verifica**: `UnusedFormalParameter` deve essere correttamente suppresso

**Task 3.3**: PHPInsights
```bash
./vendor/bin/phpinsights analyse Modules/Gdpr --min-quality=90
```

### Fase 4: Testing Funzionale

**Task 4.1**: Test Policy Authorization
- [ ] Testare ConsentPolicy: verificare che le autorizzazioni funzionino
- [ ] Testare EventPolicy: verificare che le autorizzazioni funzionino
- [ ] Testare ProfilePolicy: verificare che le autorizzazioni funzionino

**Task 4.2**: Test Migration
- [ ] Eseguire migration in ambiente test: `php artisan migrate --env=testing`
- [ ] Verificare che la tabella `consents` sia creata correttamente
- [ ] Verificare schema con `php artisan db:show --table=consents`

---

## 📈 Impatto Previsto

### Metriche Attese

**Prima**:
- ❌ 16 errori PHPDoc syntax
- ❌ 3 errori migration mixed type
- ❌ PHPStan Level 10 non passa
- ⚠️ SuppressWarnings non funzionanti (syntax error)

**Dopo**:
- ✅ 0 errori PHPStan Level 10
- ✅ SuppressWarnings funzionanti correttamente
- ✅ Type safety completo nelle migrations
- ✅ IntelliSense/IDE support per Blueprint

### Benefici

1. **Type Safety**: Migrations con type hints chiari
2. **Code Quality**: PHPDoc syntax corretta per PHPMD
3. **Developer Experience**: Autocompletion IDE per $table
4. **Conformità**: Allineamento a pattern Laraxot documentati
5. **Manutenibilità**: Codice più chiaro e auto-documentato

---

## 🏗️ Principi Architetturali Applicati

### Filosofia Laraxot

**Perché SuppressWarnings sono necessari?**

Nel framework Laraxot, seguiamo il principio **"Truthfulness over Perfection"**:

- Laravel Policy methods hanno signature fisse imposte dal framework
- Non sempre tutti i parametri sono necessari per la logica business
- Aggiungere codice "finto" solo per usare i parametri è un **anti-pattern**
- `@SuppressWarnings` è il modo corretto di documentare "questo parametro non serve qui, ed è OK"

**KISS (Keep It Simple, Stupid)**: Non complicare il codice per far piacere agli analyzer.

### Business Logic - GDPR Module

Il modulo GDPR gestisce:
- **Consensi**: Tracciamento consensi privacy utenti
- **Eventi**: Log eventi privacy-related
- **Profili**: Gestione profili privacy utenti

Le Policy garantiscono che solo utenti autorizzati possano:
- Visualizzare dati privacy (`view`)
- Creare nuovi consensi (`create`)
- Modificare consensi esistenti (`update`)
- Eliminare dati (`delete`, `deleteAny`)

La migration `create_consents_table` è il **Single Source of Truth** per lo schema della tabella consensi.

---

## ✅ Checklist Pre-Commit

Prima di committare le modifiche, verificare:

- [ ] PHPStan Level 10 passa senza errori: `./vendor/bin/phpstan analyse Modules/Gdpr --level=10`
- [ ] PHPMD non segnala `UnusedFormalParameter` (è suppresso): `./vendor/bin/phpmd Modules/Gdpr text unusedcode`
- [ ] PHPInsights score ≥ 90: `./vendor/bin/phpinsights analyse Modules/Gdpr`
- [ ] Migration funziona: `php artisan migrate:fresh --path=Modules/Gdpr/database/migrations`
- [ ] Policy authorization funziona (test manuale o automated)
- [ ] Codice formattato: `./vendor/bin/pint Modules/Gdpr --dirty`
- [ ] Documentazione aggiornata (questa roadmap)

---

## 📚 Riferimenti

- **CLAUDE.md**: Sezione 7 "Migrations" (XotBaseMigration pattern)
- **CLAUDE.md**: Sezione 5 "Type Safety Rules"
- **PHPMD Docs**: [SuppressWarnings Syntax](https://phpmd.org/rules/index.html)
- **Laravel Policies**: [Authorization Documentation](https://laravel.com/docs/authorization)
- **Blueprint Class**: [Laravel API](https://laravel.com/api/master/Illuminate/Database/Schema/Blueprint.html)

---

## 🔄 Storia Modifiche

| Data | Autore | Modifiche |
|------|--------|-----------|
| [DATE] | Claude Sonnet 4.5 | Creazione roadmap iniziale con analisi approfondita |

---

## ✅ Risultati Ottenuti

_Questa sezione sarà aggiornata dopo l'implementazione dei fix._

**Stato**: ⏳ In attesa di implementazione

### Metriche Post-Fix

- **PHPStan Errors**: 19 → ?
- **PHPMD Warnings (legittimi)**: Correttamente soppressi
- **Type Safety Score**: ?
- **Tempo di Implementazione**: ? minuti

---

*Roadmap creata seguendo la metodologia "Super Mucca" - Dubbio, Litiga, Ragiona, Agisci*


<a id="phpstan-roadmap-e804b07b50"></a>

## phpstan roadmap

Fonte `phpstan-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Roadmap - Gdpr Module

> **Date**: [DATE]
> **Status**: ✅ Fully Compliant (Level 10)
> **Errors**: 0

## Current Status
The **Gdpr** module is fully compliant with PHPStan Level 10. No errors were reported in the latest analysis.

## Maintenance Strategy
1.  **Strict Typing**: Ensure all new code uses strict types (`declare(strict_types=1);`).
2.  **Regular Checks**: Run PHPStan before every commit.
3.  **Documentation**: Keep PHPDocs up-to-date for complex types.

## Future Goals
- Maintain 0 errors.
- Periodic review of ignored errors (if any exist in `phpstan.neon`, though none should).


<a id="product-roadmap-9f2205f37a"></a>

## product roadmap

Fonte `product-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 66% implementato, 34% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Gdpr**, che nel progetto copre: consensi, privacy e conformita' normativa.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](domain-02.md#prd-6e41214146)
- riallineare codice, test e documentazione
- rimuovere le ambiguita' tra stato reale e stato percepito

## Orizzonte 30-90 giorni

- consolidare test, osservabilita' e metriche
- completare le superfici utente o admin critiche
- ridurre le dipendenze manuali o i fallback fragili

## Orizzonte 90-180 giorni

- estendere le capacita' avanzate solo dopo convergenza del core
- migliorare UX, automazioni e operativita'

## Milestone

### M1 - Convergenza Core
- focus: contratto funzionale minimo affidabile
- target completamento: 80%

### M2 - Superfici Vere
- focus: UI, API e processi allineati al backend reale
- target completamento: 90%

### M3 - Eccellenza Operativa
- focus: qualita', osservabilita', performance e governance
- target completamento: 95%+

## Dipendenze

- [PRD](domain-02.md#prd-6e41214146)
- [Product Strategy](domain-02.md#product-strategy-cf7b020e8f)
- [Sprint Planning Meeting](domain-05.md#sprint-planning-meeting-44941cb7d2)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="q4-roadmap-5d4c8f8f21"></a>

## q4 roadmap

Fonte `roadmap/-q4-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: " q4 roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: " q4 roadmap"
issues: []
discussions: []
status: superseded
superseded_by: roadmap-q4.md
~~~

</details>

# GDPR Module Roadmap (2025 Q4)

## Vision & Scope
- Consent, privacy preferences, and auditability across modules.

## Key Outcomes
- Resolve enum path conflicts (single source of truth)
- 0 PHPStan errors

## Milestones
- [ ] Consolidate `Enums/ConsentType.php` vs `app/Enums/ConsentType.php`
- [ ] Filament v4 resources for consents with translations
- [ ] Tests for consent flows

## Acceptance Criteria
- Static analysis clean; consistent enum usage


<a id="00-index-a264386d1e"></a>

## 00 Index

Fonte `roadmap/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "00 Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 Index"
issues: []
discussions: []
status: superseded
superseded_by: index.md
~~~

</details>

# Roadmap Index - Gdpr

## Scope

Questo piano copre il module **Gdpr** e le sue integrazioni principali.

## Files

- [Current State](domain-05.md#01-current-state-811aadb00c)
- [Goals](domain-05.md#02-goals-7e5101f2fd)
- [Workstreams](domain-05.md#03-workstreams-054ff2df00)
- [Milestones](domain-05.md#04-milestones-43de9a6aa3)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.


<a id="00-overview-dcc3613ee3"></a>

## 00 overview

Fonte `roadmap/00-overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "00 overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 overview"
issues: []
discussions: []
status: superseded
superseded_by: overview.md
~~~

</details>

# Roadmap overview (Module Gdpr)

## Scope

## Goals

## Non-goals


<a id="01-current-state-811aadb00c"></a>

## 01 current state

Fonte `roadmap/01-current-state.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01 current state"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01 current state"
issues: []
discussions: []
status: superseded
superseded_by: current-state.md
~~~

</details>

# Current State - Gdpr

## Baseline

- Stato attuale documentato nei file `docs/` del Modulo.
- Presenza di roadmap strutturata in sotto-file.
- Necessita verifica periodica di coerenza tra codice e documentazione.

## Immediate checks

1. Coerenza tra regole architetturali e implementazione runtime.
2. Coerenza tra naming, namespace e percorsi view/traduzioni.
3. Copertura test minima per i flussi critici.


<a id="01-now-dee90f209c"></a>

## 01 now

Fonte `roadmap/01-now.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01 now"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01 now"
issues: []
discussions: []
status: superseded
superseded_by: now.md
~~~

</details>

# Now (Module Gdpr)

## Stabilization

## Bugfixes

## Quality gates


<a id="02-goals-7e5101f2fd"></a>

## 02 goals

Fonte `roadmap/02-goals.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02 goals"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "02 goals"
issues: []
discussions: []
status: superseded
superseded_by: goals.md
~~~

</details>

# Goals - Gdpr

## Short Term

1. Allineare documentazione e stato reale del codice.
2. Ridurre i punti di fragilita piu frequenti.
3. Consolidare checklist operative per incident response.

## Medium Term

1. Aumentare test di regressione sui flussi critici.
2. Migliorare osservabilita e diagnosi errori.
3. Ridurre duplicazioni tra documenti e tra componenti.

## Long Term

1. Stabilita sotto fault randomizzati (chaos testing).
2. Manutenibilita alta con onboarding rapido.


<a id="02-next-634f0127ec"></a>

## 02 next

Fonte `roadmap/02-next.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02 next"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "02 next"
issues: []
discussions: []
status: superseded
superseded_by: next.md
~~~

</details>

# Next (Module Gdpr)

## Features

## Refactors


<a id="03-later-7b00a20828"></a>

## 03 later

Fonte `roadmap/03-later.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "03 later"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "03 later"
issues: []
discussions: []
status: superseded
superseded_by: later.md
~~~

</details>

# Later (Module Gdpr)

## Longer-term ideas


<a id="03-workstreams-054ff2df00"></a>

## 03 workstreams

Fonte `roadmap/03-workstreams.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "03 workstreams"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "03 workstreams"
issues: []
discussions: []
status: superseded
superseded_by: workstreams.md
~~~

</details>

# Workstreams - Gdpr

## WS1 Architecture

- Verifica confini e responsabilita dei componenti.
- Aggiornamento pattern e guardrail.

## WS2 Reliability

- Hardening dei flussi principali.
- Miglioramento fallback e recovery path.

## WS3 Documentation

- Consolidamento documenti canonici.
- Eliminazione drift documentale.

## WS4 Testing

- Test funzionali mirati sui percorsi ad alto rischio.
- Checklist di validazione post-fix.


<a id="04-milestones-43de9a6aa3"></a>

## 04 milestones

Fonte `roadmap/04-milestones.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 milestones"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 milestones"
issues: []
discussions: []
status: superseded
superseded_by: milestones.md
~~~

</details>

# Milestones - Gdpr

## M1 Documentation Baseline

- `roadmap.md` allineato e `docs/roadmap/` completo.
- Link relativi verificati.

## M2 Operational Readiness

- Checklist incident response disponibile.
- Procedure di recovery validate sui casi principali.

## M3 Regression Safety

- Test minimi sui flussi critici in esecuzione regolare.
- Riduzione regressioni ricorrenti.


<a id="04-risks-c98ea1e40c"></a>

## 04 risks

Fonte `roadmap/04-risks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 risks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 risks"
issues: []
discussions: []
status: superseded
superseded_by: risks.md
~~~

</details>

# Risks and dependencies (Module Gdpr)

## Risks

## Dependencies


<a id="readme-c274e4859c"></a>

## README

Fonte `roadmap/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
~~~

</details>

# Gdpr Module Roadmap

> "GDPR compliance system for the Laraxot ecosystem with data protection, consent management, and privacy features."

## 🎯 Vision

Provide a **complete GDPR compliance** toolkit that includes:

- ✅ Data protection measures
- ✅ Consent management
- ✅ Right to be forgotten
- ✅ Data export tools
- ✅ Privacy policies
- ✅ Cookie management

## 📊 Current Status

### Overall Progress: 65% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Data Protection | ✅ Complete | 100% |
| Consent Management | 🔄 In Progress | 70% |
| Right to be Forgotten | ✅ Complete | 100% |
| Data Export | 🔄 In Progress | 60% |
| Privacy Policies | 🔄 In Progress | 50% |
| Cookie Management | 🔄 In Progress | 40% |

## 🏗️ Key Features

### 1. Data Protection
- Data encryption
- Data masking
- Access controls
- Audit logging
- Data retention

### 2. Consent Management
- Consent collection
- Consent tracking
- Consent withdrawal
- Consent preferences
- Consent analytics

### 3. Right to be Forgotten
- Data deletion
- Account deletion
- Data anonymization
- Confirmation process
- Deletion logging

### 4. Data Export
- User data export
- Data portability
- Multiple formats
- Export scheduling
- Export analytics

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []


<a id="index-acff0ed550"></a>

## index

Fonte `roadmap/index.md`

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
~~~

</details>

# Roadmap Index - Gdpr

## Scope

Questo piano copre il module **Gdpr** e le sue integrazioni principali.

## Files

- [Current State](current-state.md)
- [Goals](goals.md)
- [Workstreams](workstreams.md)
- [Milestones](milestones.md)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.


<a id="roadmap-gdpr-module-q4-b3c1660f59"></a>

## GDPR Module Roadmap (2025 Q4)

Fonte `roadmap/roadmap-gdpr-module-q4.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GDPR Module Roadmap (2025 Q4)"
type: note
status: draft
updated: 2026-10-22
tags: [docs, gdpr, roadmap]
qmd: "gdpr module roadmap (2025 q4) gdpr"
~~~

</details>

# GDPR Module Roadmap (2025 Q4)

## Vision & Scope
- Consent, privacy preferences, and auditability across modules.

## Key Outcomes
- Resolve enum path conflicts (single source of truth)
- 0 PHPStan errors

## Milestones
- [ ] Consolidate `Enums/ConsentType.php` vs `app/Enums/ConsentType.php`
- [ ] Filament v4 resources for consents with translations
- [ ] Tests for consent flows

## Acceptance Criteria
- Static analysis clean; consistent enum usage


<a id="roadmap-gdpr-module-0f0eb871c8"></a>

## 2025 q4 roadmap

Fonte `roadmap/roadmap-gdpr-module.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "2025 q4 roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "2025 q4 roadmap"
issues: []
discussions: []
status: superseded
superseded_by: roadmap-q4.md
~~~

</details>

# GDPR Module Roadmap (2025 Q4)

## Vision & Scope
- Consent, privacy preferences, and auditability across modules.

## Key Outcomes
- Resolve enum path conflicts (single source of truth)
- 0 PHPStan errors

## Milestones
- [ ] Consolidate `Enums/ConsentType.php` vs `app/Enums/ConsentType.php`
- [ ] Filament v4 resources for consents with translations
- [ ] Tests for consent flows

## Acceptance Criteria
- Static analysis clean; consistent enum usage


<a id="roadmap-51abe96bc4"></a>

## roadmap

Fonte `roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Roadmap - Gdpr Module

## 🎯 Vision & Strategy
Develop the Gdpr Module as a high-performance, specialized component of the Laraxot ecosystem.

## 🗓️ Timeline
### Q1 2026: Foundation
- Standardize Gdpr Module Documentation - *Status: Shipped*
- PHPStan Level 10 Audit - *Status: In Progress*


<a id="sprint-planning-meeting-44941cb7d2"></a>

## sprint planning meeting

Fonte `sprint-planning-meeting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sprint planning meeting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning meeting"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 66%.

## Obiettivo sprint

Spostare **Gdpr** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](domain-02.md#prd-6e41214146)
- [Product Roadmap](domain-05.md#product-roadmap-9f2205f37a)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali
2. Gap bloccanti
3. Decisioni di scope
4. Task candidati per sprint
5. Rischi e dipendenze
6. Definizione di done

## Candidate stories

- chiusura gap P0
- aggiornamento test e smoke test
- riallineamento docs e backlog

## Definizione di done

- codice aderente al requisito
- test pertinenti verdi
- documentazione aggiornata
- issue/discussion allineate

## Retro da pianificare

- cosa ha creato attrito nello sprint precedente
- quali documenti erano fuori sync
- quali automatismi conviene aggiungere

## Collegamenti

- [Product Strategy](domain-02.md#product-strategy-cf7b020e8f)
- [Product Launch Plan](domain-02.md#product-launch-plan-bcc5aa03ad)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="sprint-planning-cea677b2e9"></a>

## sprint planning

Fonte `sprint-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sprint planning"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning"
issues: []
discussions: []
status: draft
~~~

</details>

# Sprint Planning: Gdpr Module

## 🏁 Sprint Goal
Finalize documentation and validation for Gdpr.


<a id="bmad-method-58f06866a8"></a>

## bmad method

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bmad method"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bmad method"
issues: []
discussions: []
module: theme
topic: bmad-method
canonical: ../../../../Themes/docs/shared-components/bmad-method.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/bmad-method.md


---

## Fonte: `docs/wiki/reference/raccolta-strumenti.md`

---
title: "Gdpr · Strumenti"
type: reference
qmd: "Gdpr Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [QMD Setup — Module Gdpr](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [agent edit discipline — puntatore](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-a940d1b8c5) · `agents/agent-confidence-discipline.md`
- [configuration](#configuration-ab78ec9b49) · `configuration.md`
- [Agenti: wiki Gdpr](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [mcp configuration](#mcp-configuration-c715fd125d) · `mcp-configuration.md`
- [MCP Server Consigliati per il Modulo Gdpr](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [mcp server recommended](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [fix](#fix-c7c111792a) · `prompts/fix.md`
- [Agenti: wiki Gdpr](#agents-254792b8f5) · `wiki/AGENTS.md`

<a id="qmd-setup-b64aa36846"></a>

## QMD Setup — Module Gdpr

Fonte `QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "QMD SETUP"
issues: []
discussions: []
title: "QMD Setup — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Gdpr**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in  che include:

```yaml
collection:
  name: fixcity
  source: docs/wiki  # Include tutti i moduli

paths:
  include:
    - docs/wiki/rules/**/*.md
    - docs/wiki/skills/**/*.md
    - docs/wiki/commands/**/*.md
    - docs/wiki/memories/**/*.md
    - ./laravel/Modules/Gdpr/docs/wiki/**/*.md  # ← Questo modulo
```

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
```bash
qmd search "<topic>" -c Gdpr
# Cerca solo in ./laravel/Modules/Gdpr/docs/wiki/
```

**Ricerca globale** (tutto il progetto):
```bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
```

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK — non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
```bash
qmd index rebuild --force
```

2. **Usa -c per limitare scope**:
```bash
qmd search "form" -c Gdpr   # Solo questo modulo
```

3. **Evita query troppo generiche** — più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

```mermaid
graph TD
    A[Task Trigger] --> B{Consult<br/>Trigger Map}
    B -->|Match| C[Load Specific File]
    B -->|No Match| D[qmd Search]
    D --> E[BM25 Retrieval]
    E --> C
    C --> F[Apply Rule/Skill]
```

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c Gdpr` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](domain-01.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline — puntatore

Fonte `agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "agent edit discipline"
issues: []
discussions: []
title: agent edit discipline — puntatore
type: reference
updated: 2026-05-19
status: draft
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussione e ragionamenti in GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124).

## Link operativi (relativi al repo)

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) §3 (FLVP)

## Perché questo file

Chi lavora solo nel subtree del modulo/tema trova subito la policy globale senza copiare contenuti lunghi.


<a id="agent-confidence-discipline-a940d1b8c5"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agents/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence discipline"
issues: []
discussions: []
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
status: superseded
superseded_by: ../agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="configuration-ab78ec9b49"></a>

## configuration

Fonte `configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "configuration"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr]
qmd: "configuration gdpr"
~~~

</details>




<a id="agents-5697e42d78"></a>

## Agenti: wiki Gdpr

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md).


<a id="mcp-configuration-c715fd125d"></a>

## mcp configuration

Fonte `mcp-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
status: draft
~~~

</details>

# MCP Server Configuration - Gdpr Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---
## 📋 Overview

The Gdpr module's MCP configuration enables AI assistants to interact with:
- **Asana Work Graph** - Task and project management
- **ClickUp Workspace** - Advanced task workflows and time tracking
- **Redmine** - Project management (planned, requires self-hosted instance)
- **Filesystem** - Direct file access
- **Database** - SQLite queries for data inspection

---

## 🔧 Configuration

### Active MCP Servers

```json
{
  "mcpServers": {
    "asana": {
      "command": "npx",
      "args": ["mcp-remote", "https://mcp.asana.com/sse"],
      "description": "Asana Work Graph integration"
    },
    "clickup": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.clickup.com/mcp"],
      "description": "ClickUp workspace integration"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", ". progetto>/laravel"],
      "description": "Access to Gdpr module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite://. progetto>/laravel/database/database.sqlite"
      },
      "description": "SQLite database queries"
    }
  }
}
```

---

## 🚀 Usage Examples

### Asana Integration
```bash
# Create task
"Create task in '<nome progetto> - Gdpr Module' project: 'Implement user data export feature'"

# Update status
"Update task 'Increase test coverage to 90%' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Gdpr Development' space: 'Implement user data export feature'"

# Update status
"Update task 'Increase test coverage to 90%' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Gdpr Module': task 'Implement user data export feature' (Priority: High)"
```

---

## 📊 MCP Servers Comparison

| Server | Status | Auth | Best For |
|--------|--------|------|----------|
| **Asana** | ✅ Active | OAuth | Established workflows |
| **ClickUp** | ✅ Active | OAuth | Time tracking, reports |
| **Redmine** | 🔄 Planned | API Key | Self-hosted, custom workflows |
| **Filesystem** | ✅ Active | N/A | Direct file access |
| **Database** | ✅ Active | N/A | Schema inspection |

---

## 📝 Best Practices

1. **Task Naming Convention**: Include module prefix `[Gdpr]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Gdpr Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Gdpr (Data Privacy & Compliance)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-recommended-f8a928a871"></a>

## MCP Server Consigliati per il Modulo Gdpr

Fonte `mcp-server-recommended.md`

# MCP Server Consigliati per il Modulo Gdpr

## Scopo del Modulo
Gestione privacy, consensi e compliance GDPR.

## Server MCP Consigliati
- `filesystem`: Per archiviazione consensi e log privacy.
- `memory`: Per gestione temporanea delle sessioni di consenso.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Adatta la configurazione a seconda dei requisiti di compliance e audit.
# MCP Server Consigliati per il Modulo Gdpr

## Scopo del Modulo
Gestione privacy, consensi e compliance GDPR.

## Server MCP Consigliati
- `filesystem`: Per archiviazione consensi e log privacy.
- `memory`: Per gestione temporanea delle sessioni di consenso.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Adatta la configurazione a seconda dei requisiti di compliance e audit.


<a id="mcp-server-recommended-1a40b1adf4"></a>

## mcp server recommended

Fonte `mcp_server_recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp server recommended"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp server recommended"
issues: []
discussions: []
module: theme
topic: mcp_server_recommended
canonical: ../../../Themes/docs/shared-components/mcp-server-recommended-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended-Modules.md


<a id="fix-c7c111792a"></a>

## fix

Fonte `prompts/fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "fix"
issues: []
discussions: []
status: draft
~~~

</details>

aggiungere

        'gdpr' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE_GDPR', 'laravel_gdpr'),
            'username' => env('DB_USERNAME_GDPR', env('DB_USERNAME', 'marco')),
            'password' => env('DB_PASSWORD_GDPR', env('DB_PASSWORD')),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],

a laravel/config/*/*/database.php  o a laravel/config/*/database.php
e' sbagliato e' un errore GRAVE ! devi capire il perche' aggiornare le tue rules e memories e cartelle docs e anche quelle degli altri agenti ai, questo errore non deve mai piu' accadere, poi correggi e controlla
poi git commit e git push


<a id="agents-254792b8f5"></a>

## Agenti: wiki Gdpr

Fonte `wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md). Indice di questa wiki: [index.md](domain-01.md).


---

## Fonte: `docs/wiki/reference/raccolta-verifiche-parte-a.md`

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

- [← GDPR Module README](domain-01.md)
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

- [wiki/concepts/ponytail-audit.md](domain-05.md#ponytail-audit-d481ec70c6)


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
- [Findings Gdpr](domain-05.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/reference/raccolta-verifiche.md`

---
title: "Gdpr · Verifiche"
type: reference
qmd: "Gdpr Verifiche indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Verifiche

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Code Quality Improvement Report — Gdpr](#code-quality-improvement-report-3fb7c8d630) · `analysis/code-quality-improvement-report.md`
- [code quality report](#code-quality-report-d2c57066cf) · `analysis/code-quality-report.md`
- [Code redundancy audit — Gdpr](#code-redundancy-audit-ee1d00429a) · `analysis/code-redundancy-audit.md`
- [Code Quality Improvement Report — Gdpr](#code-quality-improvement-report-60ee276c3c) · `code-quality-improvement-report.md`
- [code quality report](#code-quality-report-8a6fa1e0a7) · `code-quality-report.md`
- [Rimozione probe model PHPStan (GdprPhpstanTraitProbe)](#phpstan-probe-model-removal-31b116d1b0) · `concepts/phpstan-probe-model-removal.md`
- [coverage](#coverage-24dc28a0db) · `coverage.md`
- [database testing configuration](#database-testing-configuration-3f595828cd) · `database-testing-configuration.md`
- [model factory seeder audit](#model-factory-seeder-audit-4aea3aa282) · `model-factory-seeder-audit.md`
- [phpmd report](#phpmd-report-b9a8e18816) · `phpmd-report.md`
- [phpmd](#phpmd-dc0316b07a) · `phpmd.md`
- [phpstan analysis gdpr](#phpstan-analysis-gdpr-ed5311ebcb) · `phpstan-analysis-gdpr.md`
- [phpstan complete fixes](#phpstan-complete-fixes-40316695a3) · `phpstan-complete-fixes.md`
- [phpstan compliance status](#phpstan-compliance-status-b169b42b5a) · `phpstan-compliance-status.md`
- [phpstan compliance](#phpstan-compliance-75fe8cc31c) · `phpstan-compliance.md`
- [phpstan fixes](#phpstan-fixes-9c9c7e8451) · `phpstan-fixes-.md`

<a id="code-quality-improvement-report-3fb7c8d630"></a>

## Code Quality Improvement Report — Gdpr

Fonte `analysis/code-quality-improvement-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Improvement Report — Gdpr"
type: report
tags: [code-quality, phpstan, pest, maintainability]
module: "Gdpr"
created: 2026-07-17
updated: 2026-07-17
qmd: "code quality baseline PHPStan Pest strict types Laraxot Gdpr"
story: STORY-001
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/46"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/47"
related:
  - "../../../../docs/stories/STORY-001-code-quality-moduli-temi.md"
status: superseded
superseded_by: ../code-quality-improvement-report.md
~~~

</details>

# Code Quality Improvement Report — Gdpr

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 94 |
| File di test PHP | 39 |
| Rapporto test/file PHP | 41% |
| Candidati senza strict types | 94 |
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

    ./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1
    ./vendor/bin/pest Modules/Gdpr/tests

Limite deliberato: niente coverage, mutation score o metriche di complessità finché PHPStan, Pest e review mirata bastano a decidere.


<a id="code-quality-report-d2c57066cf"></a>

## code quality report

Fonte `analysis/code-quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "code quality report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "code quality report"
issues: []
discussions: []
status: superseded
superseded_by: ../code-quality-report.md
~~~

</details>

# Code quality — modulo Gdpr

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 74
- File di test: 39 — rapporto test/app: 52%
- File con TODO/FIXME/@deprecated: 0
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 22
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 4

### File con Facade in Actions da convertire

- Modules/Gdpr/app/Actions/SaveGdprConsentsAction.php
- Modules/Gdpr/app/Actions/Registration/HandleSuccessfulRegistrationAction.php
- Modules/Gdpr/app/Actions/Validation/ValidateUserDataAction.php
- Modules/Gdpr/app/Actions/Registration/HandleRegistrationErrorAction.php

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Convertire le 4 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).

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
| `Hash::` | `Illuminate\Contracts\Hashing\Hasher` |
| `Log::` | `Psr\Log\LoggerInterface` |

**Esempio concreto** — `Modules/Gdpr/app/Actions/Registration/HandleRegistrationErrorAction.php`:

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


<a id="code-redundancy-audit-ee1d00429a"></a>

## Code redundancy audit — Gdpr

Fonte `analysis/code-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "code redundancy audit"
issues: []
discussions: []
title: "Code redundancy audit — Gdpr"
type: source
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Gdpr"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
status: superseded
superseded_by: ../code-redundancy-audit.md
~~~

</details>

# Code redundancy audit — Gdpr

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 97 |
| Rischio ridondanza | medium |
| Basename duplicati locali | 12 |
| Hash normalizzati duplicati cross-owner | 1 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 0 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `Profile.php` x2
- `ConsentResource.php` x2
- `ProfileResource.php` x2
- `EditProfile.php` x3
- `ConsentsTable.php` x2
- `ConsentForm.php` x2
- `ConsentInfolist.php` x2
- `CreateConsent.php` x2
- `ListConsents.php` x2
- `EditConsent.php` x2
- `ProfilesTable.php` x2
- `ProfileForm.php` x2

### File grandi
- Nessuno sopra soglia.

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `extends`
- `BaseModel`
- `Dashboard`
- `AdminPanelProvider`
- `Profile`
- `BaseMorphPivot`
- `BasePivot`
- `Event`
- `ConsentResource`
- `ProfileResource`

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

## Second Brain 2026 — note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


<a id="code-quality-improvement-report-60ee276c3c"></a>

## Code Quality Improvement Report — Gdpr

Fonte `code-quality-improvement-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Improvement Report — Gdpr"
type: report
tags: [code-quality, phpstan, pest, maintainability]
module: "Gdpr"
created: 2026-07-17
updated: 2026-07-17
qmd: "code quality baseline PHPStan Pest strict types Laraxot Gdpr"
story: STORY-001
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/46"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/47"
related:
  - "../../../../docs/stories/STORY-001-code-quality-moduli-temi.md"
status: draft
~~~

</details>

# Code Quality Improvement Report — Gdpr

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 94 |
| File di test PHP | 39 |
| Rapporto test/file PHP | 41% |
| Candidati senza strict types | 94 |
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

    ./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1
    ./vendor/bin/pest Modules/Gdpr/tests

Limite deliberato: niente coverage, mutation score o metriche di complessità finché PHPStan, Pest e review mirata bastano a decidere.


<a id="code-quality-report-8a6fa1e0a7"></a>

## code quality report

Fonte `code-quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "code quality report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "code quality report"
issues: []
discussions: []
status: draft
~~~

</details>

# Code quality — modulo Gdpr

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 74
- File di test: 39 — rapporto test/app: 52%
- File con TODO/FIXME/@deprecated: 0
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 22
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 4

### File con Facade in Actions da convertire

- Modules/Gdpr/app/Actions/SaveGdprConsentsAction.php
- Modules/Gdpr/app/Actions/Registration/HandleSuccessfulRegistrationAction.php
- Modules/Gdpr/app/Actions/Validation/ValidateUserDataAction.php
- Modules/Gdpr/app/Actions/Registration/HandleRegistrationErrorAction.php

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Convertire le 4 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).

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
| `Hash::` | `Illuminate\Contracts\Hashing\Hasher` |
| `Log::` | `Psr\Log\LoggerInterface` |

**Esempio concreto** — `Modules/Gdpr/app/Actions/Registration/HandleRegistrationErrorAction.php`:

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


<a id="phpstan-probe-model-removal-31b116d1b0"></a>

## Rimozione probe model PHPStan (GdprPhpstanTraitProbe)

Fonte `concepts/phpstan-probe-model-removal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "phpstan probe model removal"
issues: []
discussions: []
title: "Rimozione probe model PHPStan (GdprPhpstanTraitProbe)"
type: concept
module: Gdpr
tags: [phpstan, trait, probe, no-phpstan-probe-models, quality]
created: 2026-07-16
updated: 2026-07-16
related:
  - ../../../../../docs/wiki/rules/no-phpstan-probe-models.md
  - ../../Xot/docs/wiki/concepts/phpstan-partial-scope-false-positives.md
  - ../roadmap/quality-fixes-log.md
status: draft
~~~

</details>

# Rimozione probe model PHPStan — GdprPhpstanTraitProbe

## Cosa

Eliminato `app/Models/GdprPhpstanTraitProbe.php`, un modello Eloquent finto il
cui unico scopo era ospitare il trait `HasGdpr` affinché PHPStan lo analizzasse
in contesto app (`/** Probe host so PHPStan analyses HasGdpr trait ... */`).

## Perché (root cause, non solo il sintomo)

1. **Viola una regola esplicita del progetto.** I file `*PhpstanTraitProbe.php`
   sono vietati dalla regola
   [no-phpstan-probe-models](../../../../../docs/wiki/rules/no-phpstan-probe-models.md):
   non si creano classi finte solo per far passare PHPStan.
2. **Era ridondante.** Il trait `HasGdpr` è realmente consumato da
   `Modules/Employee/app/Models/User.php` (`use HasGdpr;`) ed è già esercitato
   in test dalla fixture `tests/Fixtures/HasGdprDummy.php`. Il probe non copriva
   nulla che non fosse già coperto.
3. **Nessuna regressione.** Dopo la rimozione, `phpstan analyse Modules/Gdpr`
   NON segnala `trait.unused` su `HasGdpr`, perché la fixture di test lo tiene
   in scope. Il probe era quindi puro peso morto in `app/`.

## L'errore residuo del report NON è un bug di codice

Il report `build/phpstan/Gdpr.txt` mostra 1 "errore":

```
Ignored error pattern #PHPDoc tag @mixin contains unknown class # was not
matched in reported errors.
```

È un **falso positivo da scope parziale**: il pattern in `ignoreErrors` di
`laravel/phpstan.neon` è pensato per l'albero completo `Modules/`, dove matcha
`@mixin` non risolti; analizzando il solo `Modules/Gdpr` (dove `\Eloquent` è
risolvibile via ide-helper) non matcha nulla e PHPStan lo segnala come inutile.
La `phpstan.neon` è immutabile (una sola config per l'intero repo) e non si
tocca. La baseline affidabile è `phpstan analyse Modules` sull'intero albero.
Vedi `Modules/Xot/docs/wiki/concepts/phpstan-partial-scope-false-positives.md`.

## Nota collaterale

Il test del trait `tests/Unit/Traits/HasGdprTraitTest.php` usava assert statici
`PHPUnit\Framework\Assert::` dentro funzioni Pest: convertito allo stile Pest
idiomatico (`expect()->toBeTrue()` / `->toContain()`). Altri file di test del
modulo usano ancora la facade `Assert::` (convenzione diffusa): candidato a
un refactor separato, non incluso qui per non allargare lo scope.

## Aggiornamento del 2026-10-20

`app/Models/GdprPhpstanTraitProbe.php` era ricomparso: il commit `7cedc3b` lo aveva aggiunto, `6b72891` (2026-09-24) lo aveva cancellato e `a02dd4c` (2026-10-08, re-import) lo ha riportato. Nessun file del modulo, ne' di altri moduli o temi, lo cita (`rg` su `Modules`, `Themes`, `app`, `config`, `database`). E' stato cancellato di nuovo, con la stessa motivazione. Il trait `HasGdpr` resta in scope tramite `tests/Fixtures/HasGdprDummy.php`. Se un merge futuro lo riporta, e' un'altra riapparizione del file, non una scelta del modulo.


<a id="coverage-24dc28a0db"></a>

## coverage

Fonte `coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
status: draft
~~~

</details>

# Code Coverage: Gdpr

**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
──────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Gdpr\tests\Unit\Models\GdprConsentTest…   BindingResolutionException
  Target class [config] does not exist.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1122
    1118▕             }
    1119▕         }
    1120▕
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {
    1124▕             throw new BindingResolutionException("Target class [$concrete] does not exist.", 0, $e);
    1125▕         }
    1126▕

      [2m+18 vendor frames [22m
  19  Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:9

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Gdpr\tests\Unit\Models\GdprConsentTest…   BindingResolutionException
  Target class [config] does not exist.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1122
    1118▕             }
    1119▕         }
    1120▕
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {
    1124▕             throw new BindingResolutionException("Target class [$concrete] does not exist.", 0, $e);
    1125▕         }
    1126▕

      [2m+18 vendor frames [22m
  19  Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:29

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Gdpr\tests\Unit\Models\GdprConsentTest > gdpr consent can be…  Error
  Call to undefined function createGdprConsent()

  at Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:36
     32▕     expect($consent->user)->toBeInstanceOf(User::class)->and($consent->user->id)->toBe($user->id);
     33▕ });
     34▕
     35▕ test('gdpr consent can be withdrawn', function () {
  ➜  36▕     $consent = createGdprConsent(['withdrawn_at' => null]);
     37▕
     38▕     $consent->withdraw();
     39▕
     40▕     expect($consent->fresh()->withdrawn_at)->not->toBeNull();

  1   Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:36

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Gdpr\tests\Unit\Models\GdprConsentTest > gdpr consent scope…   Error
  Call to undefined function createGdprConsent()

  at Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:44
     40▕     expect($consent->fresh()->withdrawn_at)->not->toBeNull();
     41▕ });
     42▕
     43▕ test('gdpr consent scope active works', function () {
  ➜  44▕     createGdprConsent(['withdrawn_at' => null]); // Active
     45▕     createGdprConsent(['withdrawn_at' => now()]); // Withdrawn
     46▕
     47▕     $activeCount = GdprConsent::active()->count();
     48▕

  1   Modules/Gdpr/tests/Unit/Models/GdprConsentTest.php:44


  Tests:    24 failed, 4 warnings, 2 passed (10 assertions)
  Duration: 4.04s


```


<a id="database-testing-configuration-3f595828cd"></a>

## database testing configuration

Fonte `database-testing-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "database testing configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "database testing configuration"
issues: []
discussions: []
status: draft
~~~

</details>

# Database Testing Configuration for GDPR Module

## CRITICAL: Database Configuration Rules

**⚠️ LEGGI QUESTO PRIMA DI QUALSIASI MODIFICA ALLE CONFIGURAZIONI DATABASE:**

1. **MAI forzare le connessioni** con `config()` in CreatesApplication
2. **MAI inventare variabili environment** come `NOTIFY_DB_DATABASE`, `GDPR_DB_DATABASE`
3. **MAI aggiungere connessioni hardcode** in `config/database.php`
4. **MAI eseguire migrate in TestCase setUp()** - Vedi [TestCase Setup Rules](../xot/docs/testcase-setup-critical-rules.md)

Vedi [Critical Rules](../xot/docs/database-configuration-critical-rules.md) per dettagli completi.

## .env.testing Configuration (CRITICAL)

### ❌ WRONG APPROACH (NEVER DO THIS)

```bash
# WRONG - Do NOT invent new environment variables
NOTIFY_DB_DATABASE=<nome progetto>_data_test
GEO_DB_DATABASE=<nome progetto>_data_test
MEDIA_DB_DATABASE=<nome progetto>_data_test
GDPR_DB_DATABASE=<nome progetto>_data_test
# ... etc
```

**Why this is wrong:**
1. These variables do NOT exist in the main `.env` file
2. Inventing new variables creates confusion and maintenance problems
3. Violates the "copy carbon" principle
4. TenantServiceProvider does NOT use these variables

### ✅ CORRECT APPROACH

The `.env.testing` file must be a **COPY CARBON** of `.env` where the `DB_DATABASE` value has **ONLY "_test" appended** to the main database name:

```bash
# If .env has:
DB_DATABASE=your_main_db_name

# Then .env.testing must have:
DB_DATABASE=your_main_db_name_test

# For example, if your main database is `<nome progetto>_data`:
DB_DATABASE=<nome progetto>_data_test

# EVERYTHING ELSE IS IDENTICAL (excluding other DB_ values if they are related to the main DB,
# e.g., DB_USERNAME=root, DB_PASSWORD=your_password should be the same as in .env)
```

## How It Works

1. **Environment Variable Reading**: TenantServiceProvider reads `DB_DATABASE` from `.env.testing`
2. **Dynamic Connection Management**: Creates connections for each module automatically
3. **All modules use same test database**: No need for separate databases per module in testing
4. **Automatic migration**: `php artisan migrate` works on the test database

## CreatesApplication Pattern

### ❌ WRONG PATTERN (NEVER DO THIS)

```php
// WRONG - Forces all connections to mysql
// This completely destroys the dynamic connection management
config(['database.connections.notify' => config('database.connections.mysql')]);
config(['database.connections.geo' => config('database.connections.mysql')]);
config(['database.connections.media' => config('database.connections.mysql')]);
config(['database.connections.job' => config('database.connections.mysql')]);
config(['database.connections.activity' => config('database.connections.mysql')]);
config(['database.connections.cms' => config('database.connections.mysql')]);
config(['database.connections.lang' => config('database.connections.mysql')]);
config(['database.connections.meetup' => config('database.connections.mysql')]);
config(['database.connections.seo' => config('database.connections.mysql')]);
config(['database.connections.tenant' => config('database.connections.mysql')]);
```


**Why this is wrong:**
1. Destroys dynamic configuration system
2. Is REDUNDANT - env variables already configure everything
3. Violates Laraxot architecture
4. Creates technical debt

### ✅ CORRECT PATTERN

```php
// CORRECT - Let env variables handle everything
// NO config() calls needed!
// TenantServiceProvider reads DB_DATABASE from .env.testing
// and automatically configures all module connections
```

## Testing Workflow

```bash
# 1. Ensure .env.testing is correct (copy of .env with _test)
cd laravel
cp .env .env.testing
# Edit .env.testing: change <nome progetto>_data -> <nome progetto>_data_test

# 2. Run migrations (only if needed, use DatabaseTransactions in tests)
php artisan migrate --env=testing

# 3. Run tests
php artisan test --env=testing
```

## Database Connections in Tests

```php
// ✅ CORRECT - Just use Pest helpers
it('renders registration page', function () {
    get('/en/auth/register')
        ->assertStatus(200);
});

// ✅ CORRECT - Database operations work automatically
it('creates user', function () {
    $user = User::factory()->create();
    expect($user->email)->not->toBeEmpty();
});
```

## Key Principles

1.  **Copy Carbon Principle**: `.env.testing` = `.env` + `"_test"` on main `DB_DATABASE`
2.  **No Invented Variables**: Never create environment variables that don't exist in `.env` (like `MODULE_DB_DATABASE`)
3.  **No Forced Connections**: Never use `config()` to override database connections in tests (e.g., `config(['database.connections.notify' => ...])`)
4.  **Automatic Configuration**: Let TenantServiceProvider handle connection management dynamically based on `DB_DATABASE`
5.  **Single Test Database**: All modules share the same test database (suffixed with `_test`)
6.  **No Migrations in setUp()**: NEVER run migrations in `TestCase::setUp()` or use static `$migrated` flag. Migrations are run ONCE externally: `php artisan migrate --env=testing`. DatabaseTransactions trait handles rollback automatically.

## TestCase Setup Rules

**CRITICAL**: See [TestCase Setup Critical Rules](../xot/docs/testcase-setup-critical-rules.md) for complete details on test setup patterns.

❌ **WRONG Pattern in TestCase.php:**
```php
protected static bool $migrated = false;

protected function setUp(): void
{
    parent::setUp();
    // ... config ...
    if (! self::$migrated) {
        $this->artisan('module:migrate');  // WRONG!
        self::$migrated = true;             // WRONG!
    }
}
```

✅ **CORRECT Pattern in TestCase.php:**
```php
protected function setUp(): void
{
    parent::setUp();
    // ... config ...
    // NOTE: Migrations are NOT run in setUp()
    // They are run ONCE externally: php artisan migrate --env=testing
    // DatabaseTransactions trait handles rollback automatically
}
```


## Related Documentation

- [Testing Guidelines](domain-05.md#testing-guidelines-5909fc696e)
- [Multi-Language Translation Guidelines](domain-01.md#multi-language-translation-guidelines-94e5759b4a)
- [TenantServiceProvider Architecture](../../../../Tenant/app/Providers/TenantServiceProvider.php)

## Troubleshooting

### Problem: Tests can't find database tables

**Solution**: Ensure `.env.testing` has correct `DB_DATABASE` value with `_test` suffix.

### Problem: Connection "module_name" not configured

**Solution**: This is normal in testing. TenantServiceProvider will create it automatically using `DB_DATABASE` from `.env.testing`.

### Problem: Migrations running on wrong database

**Solution**: Check that `.env.testing` is not pointing to production database. Verify `APP_ENV=testing`.


<a id="model-factory-seeder-audit-4aea3aa282"></a>

## model factory seeder audit

Fonte `model-factory-seeder-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "model factory seeder audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "model factory seeder audit"
issues: []
discussions: []
module: theme
topic: model-factory-seeder-audit
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="phpmd-report-b9a8e18816"></a>

## phpmd report

Fonte `phpmd-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpmd report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpmd report"
issues: []
discussions: []
status: draft
~~~

</details>

# Phpmd Report

./laravel/Modules/Gdpr/tests/TestCase.php:37  UnusedFormalParameter  Avoid unused parameters such as '$app'.


<a id="phpmd-dc0316b07a"></a>

## phpmd

Fonte `phpmd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpmd"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpmd"
issues: []
discussions: []
module: theme
topic: phpmd
canonical: ../../../Themes/docs/shared-components/phpmd-report.txt
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/phpmd-report.txt


<a id="phpstan-analysis-gdpr-ed5311ebcb"></a>

## phpstan analysis gdpr

Fonte `phpstan-analysis-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan analysis gdpr"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan analysis gdpr"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Analysis - Gdpr Module

## 📊 Status

**PHPStan Level 10**: ✅ **PASSED** - No errors found

**Last Analysis**: [DATE]

## 🎯 Module Overview

- **Module**: Gdpr
- **Purpose**: GDPR compliance, consent management, and data protection
- **PHPStan Status**: ✅ Fully Compliant (57 initial errors resolved)

## 📈 Progress History

### Historical Status (from documentation)
- **Initial Errors**: 57
- **Progress ([DATE])**: 68% reduction (39 errors fixed)
- **Remaining Errors ([DATE])**: 18
- **Completion Percentage ([DATE])**: 68%

### Current Status ([DATE])
- **Current Errors**: 0
- **Completion Percentage**: 100%
- **Status**: ✅ Fully PHPStan Level 10 Compliant

## 🔍 Key PHPStan Issues Resolved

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

### 3. Helper Function Type Hints
**File**: `tests/Pest.php`

**Enhanced with proper PHPDoc and factory type hints**:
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

## 📁 Code Structure Analysis

### Models
- GDPR entities (consents, profiles, treatments, events)
- **PHPStan Status**: ✅ Compliant

### Tests
- Unit tests for GDPR business logic
- **PHPStan Status**: ✅ Compliant

### Service Providers
- GDPR service integration
- **PHPStan Status**: ✅ Compliant

## 🎯 Success Factors

### Comprehensive Model Documentation
- Enhanced PHPDoc for Consent model properties
- Added proper relationship type hints
- Fixed undefined property errors in tests

### Test Infrastructure Improvements
- Fixed Pest expect extension syntax
- Added proper type hints for test helper functions
- Resolved template type issues in test chains

### Systematic Approach
- Documented progress and remaining issues
- Applied consistent patterns across files
- Maintained test functionality while improving type safety

## 📝 Documentation Status

### Current Documentation
- ✅ `phpstan-fixes-[DATE].md` - Historical progress documentation
- ✅ `phpstan-fixes.md` - General fixes documentation
- ✅ `phpstan-compliance.md` - Compliance status
- ✅ `phpstan-analysis-gdpr.md` - Current status (this file)

### Documentation Quality
- **Excellent**: Well-documented progress and fixes
- **Detailed**: Specific examples and patterns
- **Comprehensive**: Multiple documentation files

## 🛠️ Recommendations

1. **Maintain Current Standards**: Continue using established type safety patterns
2. **Testing**: Add comprehensive unit tests for GDPR functionality
3. **Documentation**: Update historical documentation to reflect current 100% compliance
4. **Integration**: Ensure GDPR compliance across all modules

## 📈 Next Steps

- [ ] Update historical documentation to reflect current 100% compliance
- [ ] Add comprehensive unit tests for GDPR operations
- [ ] Consider adding integration tests for consent management
- [ ] Document GDPR best practices for other modules

---
**Analysis Date**: [DATE]
**PHPStan Version**: 2.1.2
**Laravel Version**: 12.31.1
**Status**: ✅ Fully PHPStan Level 10 Compliant
**Documentation Quality**: ⭐⭐⭐⭐⭐ Excellent


<a id="phpstan-complete-fixes-40316695a3"></a>

## phpstan complete fixes

Fonte `phpstan-complete-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan complete fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan complete fixes"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Complete Fixes 2025 - Gdpr Module

**Status**: ✅ **COMPLETATO CON SUCCESSO**
**Livello PHPStan**: 10
**Errori**: 0

## 🎯 Obiettivo
Questo documento descrive la correzione completa di tutti gli errori PHPStan nel modulo Gdpr raggiungendo la conformità al livello 10.

## 📋 Riepilogo Interventi

### Conflitti Git Risolti
- Risolti conflitti di merge in 3 file del modulo Gdpr:
  - `app/Filament/Resources/ConsentResource.php`
  - `database/migrations/2024_01_01_000005_create_consents_table.php`
  - `tests/Unit/Models/BaseModelTest.php`

### Moduli Dipendenti Ripristinati
- Ripristinato modulo Notify da commit pulito (a330268e7) per risolvere conflitti
- Ripristinato modulo Lang da commit pulito (a330268e7) per risolvere errori di sintassi

## 🔧 Dettagli Tecnici

### Ambiente di Lavoro
- **PHPStan**: Livello 10 con configurazione completa
- **PHP**: 8.3
- **Laravel**: 12
- **Filament**: 4

### Procedure Applicate
1. Risoluzione conflitti Git tramite script automatici
2. Ripristino moduli dipendenti da commit puliti
3. Verifica conformità PHPStan livello 10

## ✅ Risultato Finale
```
Note: Using configuration file phpstan.neon.

[OK] No errors
```

## 📊 Metriche Qualità
- **PHPStan Errors**: 0 ✅
- **Type Safety**: 100% ✅
- **Conformità Livello 10**: 100% ✅

## 🔄 Processo di Verifica
1. Analisi statica con PHPStan livello 10
2. Risoluzione conflitti di merge
3. Pulizia e ripristino moduli dipendenti
4. Verifica finale con 0 errori

## 📝 Note Aggiuntive
- Il modulo Gdpr è ora completamente conforme a PHPStan livello 10
- Tutti i tipi sono correttamente definiti e verificati
- Nessun warning o errore di tipo rimanente

---
**Documento creato**: [DATE]
**Stato**: ✅ COMPLETATO
**Prossima revisione**: Con necessità


<a id="phpstan-compliance-status-b169b42b5a"></a>

## phpstan compliance status

Fonte `phpstan-compliance-status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan compliance status"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan compliance status"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Level 10 Compliance Status


**Status**: ✅ FULLY COMPLIANT (0 errors)

## Summary
The Gdpr module was already compliant with PHPStan Level 10 analysis. No errors were found during the verification process, demonstrating excellent type safety and code quality standards.

## Compliance Verification
```bash
./vendor/bin/phpstan analyse Modules/Gdpr --level=10 --memory-limit=-1
# Result: [OK] No errors
```

## Module Overview

The Gdpr module provides:
- GDPR compliance management
- Personal data handling
- Privacy policy management
- Data export/import functionality
- Consent management
- Data retention policies

## Best Practices Already Implemented

1. **Type Safety**: All methods have proper type hints
2. **PHPDoc Compliance**: Accurate documentation for complex types
3. **Eloquent Patterns**: Correct usage of model relationships
4. **Data Validation**: Proper validation of user data
5. **Privacy Compliance**: GDPR-compliant data handling

## Data Processing Patterns

The module follows strict patterns for GDPR compliance:
- Data minimization
- Purpose limitation
- Storage limitation
- Accuracy
- Security
- Accountability

## Ongoing Maintenance

To maintain PHPStan compliance:
1. Continue following established type safety patterns
2. Test all data export/import functionality
3. Verify privacy features work correctly
4. Run PHPStan before committing changes
5. Ensure all new features maintain GDPR compliance

## Related Documentation
- [GDPR Compliance Guide](gdpr-compliance-guide.md)
- [Privacy Policy Management](privacy-policy-management.md)
- [Data Export Patterns](data-export-patterns.md)
- [Consent Management](consent-management.md)


<a id="phpstan-compliance-75fe8cc31c"></a>

## phpstan compliance

Fonte `phpstan-compliance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan compliance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan compliance"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Compliance - GDPR Module

## Status: ✅ FULLY COMPLIANT

**PHPStan Level:** 9 (Maximum)
**Files Analyzed:** 82
**Errors Found:** 0

## Compliance Summary

The GDPR module is fully compliant with PHPStan level 9 analysis, demonstrating:

- ✅ Rigorous type hints implementation
- ✅ Proper null handling
- ✅ Correct array structure definitions
- ✅ Filament 4.x compatibility
- ✅ Safe function usage
- ✅ Strict types declaration

## Module Features

This module provides GDPR compliance functionality including:
- Data privacy management
- Consent tracking
- Data export/deletion capabilities
- Privacy policy management

## Filament 4.x Compatibility

All components verified for Filament 4.x:
- Service provider properly structured
- Resource implementations follow new patterns
- Form and table components use correct methods
- Enum handling follows updated conventions

## Code Quality Standards

The module adheres to:
- PSR-12 coding standard
- Strict type declarations
- Comprehensive type hints
- GDPR compliance best practices
- Modern PHP 8.2+ features


<a id="phpstan-fixes-9c9c7e8451"></a>

## phpstan fixes

Fonte `phpstan-fixes-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan fixes "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan fixes "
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
# GDPR Module - PHPStan Fixes Session 2025-10-01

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

- [← GDPR Module README](domain-01.md)
- [← PHPStan Session Report](../../../../docs/phpstan/filament-v4-fixes-session.md)
- [← Root Documentation](../../../../../../docs/index.md)

---

**Status**: ✅ COMPLETATO
**PHPStan Level**: 9
**Maintenance**: Nessuna azione richiesta
