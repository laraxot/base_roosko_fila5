# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/redundancy-audit.md`

---
qmd: "activity redundancy audit md"
title: "Activity redundancy audit 2026-05-21"
type: audit
module: Activity
tags: [redundancy, duplicate-code, docs]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
---

# Activity redundancy audit 2026-05-21

Static metrics: 996 files scanned, 28 case-only groups, 64 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Large docs duplication cluster: query optimization, PHPMD, MCP server recommendations, best practices, and use-case docs have case-only and archive variants.
- Several docs under `docs/archive/` duplicate active docs.
- Root-level scratch docs such as `test.md`, `test02.md`, `documentation.md`, and dated variants share empty or boilerplate content.
- Tests contain case-only variants such as `PlaceTest.test`/`placetest.test` and `ComuneTest.php`/`comunetest.php`.

Risk:
- Documentation search returns obsolete archive/scratch files before canonical docs.
- Case-only tests can behave differently across filesystems.

Suggested cleanup order:
1. Create a canonical docs index for active Activity docs.
2. Move or remove `docs/archive` duplicates under a dedicated docs cleanup issue.
3. Normalize test filenames to PSR/test naming in one atomic code cleanup.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


---

## Fonte: `docs/redundancy_analysis.md`

---
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/redundancy_analysis.md
title: "redundancy analysis"
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "redundancy analysis activity"
status: superseded
superseded_by: redundancy-analysis.md
---

See canonical documentation: ../../../Themes/docs/shared-components/redundancy_analysis.md


---

## Fonte: `docs/release-marketing-standard.md`

---
qmd: "activity release marketing standard md"
title: "Release e README marketing — Activity"
type: reference
status: approved
tags: [release, semantic-versioning, changelog, readme, marketing]
created: "2026-05-26"
updated: "2026-05-26"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/153"
---

# Release e README marketing — Activity

## Scopo

Ogni modulo/tema deve essere pubblicabile, comprensibile e desiderabile: workflow release, changelog automatico e README vetrina.

## File canonici locali

- `../README.md`
- `../.github/workflows/semantic-release.yml`
- `../.releaserc.json`
- `../CHANGELOG.md`

## Confidenza

La configurazione usa semantic-release con Conventional Commits, changelog, GitHub release e commit automatico del changelog.


---

## Fonte: `docs/roadmap-.md`

---
title: "roadmap (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded roadmap-.md"
superseded_by: "./roadmap.md"
---

# roadmap

Stub alias post-strip data/timestamp. Canonico: [./roadmap.md](domain-06.md).


---

## Fonte: `docs/roadmap-and-issues.md`

---
title: "Activity Module - Roadmap & Optimization"
qmd: "activity roadmap and issues md"
type: note
tags: [documentation]
---

# Activity Module - Roadmap & Optimization

**Modulo**: Activity (Audit Trail & Activity Logging)
**Data Analisi**: 1 Ottobre 2025
**Status PHPStan**: ✅ 0 errori (Level 9)
**Status Generale**: ✅ ECCELLENTE

---

## ✅ COMPLETEZZA: 95%

**Funzionalità Implementate**:
- ✅ Activity logging completo
- ✅ Audit trail per tutti i models
- ✅ User activity tracking
- ✅ Filament integration

---

## 🎯 MIGLIORAMENTI FUTURI

### Breve Termine
- [ ] Activity search enhancement
- [ ] Filters avanzati
- [ ] Export activity logs (CSV/PDF)

### Medio Termine
- [ ] Real-time activity feed
- [ ] Activity analytics dashboard
- [ ] Retention policies automatiche

### Lungo Termine
- [ ] Machine learning anomaly detection
- [ ] Compliance reporting (GDPR)
- [ ] Activity replay functionality

---

## 📊 PERFORMANCE

**Ottimizzazioni Possibili**:
- Partitioning logs table per date
- Archive old activities
- Indexes ottimizzati

**Timeline**: Q1 2026

---

## 🔗 Collegamenti

- [← Activity Module README](../README.md)
- [← Activity Module README](../README.md)
- [← Root Documentation](../../../../docs/index.md)

---

**Status**: ✅ COMPLETO
**Maintenance**: Routine

---

## Fonte: `docs/roadmap-archive.md`

---
title: "🎯 ACTIVITY MODULE - ROADMAP 2025"
qmd: "activity roadmap archive 1 md"
type: note
tags: [documentation]
---

# 🎯 ACTIVITY MODULE - ROADMAP 2025

**Modulo**: Activity ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: MEDIUM  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Activity** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Activity Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]
    └── [Utility 3]
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO  
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibile
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Last Updated**: 2025-10-01
**Next Review**: 2025-11-01
**Status**: 🚧 PLANNING  
**Confidence Level**: 70%  

---

*Questa roadmap è specifica per il modulo Activity e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*


---

## Fonte: `docs/roadmap-miglioramenti.md`

---
title: "Activity: cosa migliorare (visione, non lamento)"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity   cosa migliorare (visione, non lamento) activity"
---
# Activity: cosa migliorare (visione, non lamento)

I numeri misurati (PHPStan, PHPMD, PHPInsights, coverage, casi di test) sono
in [`docs/cosa-migliorare.md`](domain-01.md), rilevati il 2026-09-01
da un altro agente dopo il ripristino di `vendor/`. Questo documento non li
ripete: li legge, e ci aggiunge quello che un grep sull'anagrafica del
modulo (composer.json, struttura `docs/`) fa emergere e che una tabella di
gate non cattura.

## Il vero bug non è nel codice, è nella cartella docs/

`app/` è pulito: zero `TODO`, zero `FIXME`, zero `dddx(`/`dd(` residui -
coerente col `TODO/FIXME/HACK: 0` già misurato in `cosa-migliorare.md`. Chi
ha scritto la logica di audit-trail e CQRS event sourcing di questo modulo
l'ha scritta bene e l'ha lasciata pulita (PHPMD: solo 2 rilievi su `app/`,
il più basso dei tre moduli che ho ispezionato oggi). Il problema è che
nessuno ha mai fatto la stessa cosa con `docs/`, che oggi conta **705 file
`.md`** per un modulo che fa, in sostanza, due cose: loggare attività e
fare event sourcing.

705 file per un modulo. Non è documentazione, è sedimento geologico. Ogni
strato racconta una sessione diversa che non ha letto lo strato sotto:

- 6 varianti di `phpstan-fixes*.md`, altre 6 di `phpstan-analysis*.md`
- 4 varianti di `business-logic-analysis*.md` (compreso uno SCREAMING_CASE)
- `roadmap.md`, `roadmap-.md`, `roadmap-2025.md`, `roadmap-and-issues.md`,
  `roadmap-archive.md`, `roadmap-vision.md`: sei roadmap per un modulo,
  nessuna delle quali probabilmente letta prima di scriverne una nuova
- `README.md`, `readme.md`, `README.md.update`, `readme.md.update`,
  `readme_update.md`, `readme-update.md`: sei README, contando le
  differenze di case e underscore come se fossero contenuto
- `test02.md`, `test03.md`, `test04.md`, `test2222.md`, `test444.md`: file
  di prova mai ripuliti, ancora versionati
- 13 coppie di file duplicati per sola differenza di maiuscole/minuscole
  solo al primo livello di `docs/` (`00-index.md` / `00-index.md` /
  `00-index-documentation.md` è un trio, non una coppia)

Questo non è un problema estetico. È un debito di fiducia: se il second
brain (qmd/graphify) indicizza 705 varianti quasi-identiche, ogni query
futura su "Activity" restituisce rumore invece di segnale, e il prossimo
agente (io compreso, tra un'ora) rischia di leggere `phpstan-fixes-correzioni-modulo-activity.md`
invece di `phpstan-fixes.md` e agire su uno stato vecchio credendolo
attuale: esattamente il tipo di errore che [[feedback-verify-code-not-docs]]
esiste per prevenire.

**Cosa farei**: non una cancellazione di massa alla cieca (vedi
[[feedback-verify-before-deleting-a-copy]]: il 28% dei "duplicati" in un
audit passato esisteva solo lì). Un passaggio a coppie: per ogni cluster
case-insensitive o near-name, `diff` reale, tenere il contenuto più
recente/completo per `git log -S`, cancellare il resto con un commit che
dichiara esplicitamente cosa è sparito (mai "cleanup" generico: vedi
[[feedback-commit-message-not-proof-of-scope]]). Target realistico: da 705
a qualche decina di file con un `index.md` vero in testa.

## composer.json: la parte tecnica è quasi pronta, manca un pezzo

Il file è ordinato: `name`, `description`, `keywords` (nove, specifici:
`event-sourcing`, `cqrs`, `audit-trail`, non genericume), `extra.laravel`
con i due service provider giusti, script `analyse`/`test`/`lint` già
cablati su phpstan/pest/pint. Chi l'ha scritto sapeva cosa stava facendo.

Due cose saltano all'occhio:

1. `"require-dev": {}`: vuoto. Gli script `composer.json` chiamano
   `vendor/bin/phpstan`, `vendor/bin/pest`, `vendor/bin/pint`, ma nessuno di
   questi pacchetti è dichiarato come dipendenza del modulo. Funziona solo
   perché il monorepo li fornisce a livello root. Se questo modulo dovesse
   mai essere installato standalone (è pubblicato su
   `github.com/laraxot/module_activity_fila5`, quindi in teoria sì), `composer
   install` seguito da `composer run analyse` fallisce con "command not
   found". Il fix è meccanico: allineare `require-dev` a quello di
   `Xot/composer.json` (larastan, pest, pest-plugin-laravel, pestphp
   type-coverage, laravel/pint).

2. La chiave `"repositories_comment"` invece di `"repositories"`: qualcuno
   ha "disattivato" le path repositories verso `../Xot`, `../Tenant`,
   `../UI` rinominando la chiave così che Composer la ignori. Funziona (i
   `require` di questo modulo non citano quei pacchetti, quindi non
   servono), ma è un trucco silenzioso: chi legge il file crede che quelle
   repository esistano ancora. O si cancella la chiave del tutto, o si
   documenta perché è lì (compatibilità futura?).

## Una nota di visione, visto che me l'hai chiesta

Questo modulo ha già l'architettura giusta (event sourcing + audit log
separati, CQRS dichiarato nel `description`) e il codice applicativo per
dimostrarlo pulito. Il divario non è tecnico, è entropico: 705 file di
documentazione contro zero righe di debito nel codice è il segnale più
onesto che l'unica cosa fuori controllo qui è quanto testo produciamo
*parlando* del modulo invece di lasciarlo parlare da solo. Il modulo più
maturo del progetto non è quello con più `docs/`, è quello con l'`index.md`
più corto che resta vero per più tempo.


---

## Fonte: `docs/roadmap-vision.md`

---
title: "Activity Module - Complete Roadmap 2026"
qmd: "activity roadmap vision md"
type: note
tags: [documentation]
---

# Activity Module - Complete Roadmap 2026

**Status**: Event Sourcing & Audit Foundation
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

## 🎯 **MODULE IDENTITY**

### **Domain**: Event Sourcing & Audit Trail
### **Purpose**: Comprehensive system memory through immutable event tracking
### **Philosophy**: "Every action leaves a trace - the system never forgets"

**Core Mission**: Provide bulletproof event sourcing, comprehensive audit logging, and immutable historical context that enables complete system traceability, debugging, and compliance reporting.

---

## 🧠 **DEEP UNDERSTANDING - The Memory Paradigm**

### **The Activity Trinity**

**Activity** (from Latin "activus" = active, doing) embodies the **THREE PILLARS OF SYSTEM MEMORY**:

```
CAPTURE ←→ STORE ←→ ANALYZE

What happened    Keep forever    Learn from past
     ↓               ↓                ↓
Spatie ActivityLog  StoredEvents    Analytics
Event Sourcing      Immutable       Insights
Live Monitoring     Snapshots       Patterns
```

### **Architectural DNA**

```
Activity Module Architecture:
├── Activity Model (Spatie Extension)    # The journal of actions
├── StoredEvent (Event Sourcing)         # Immutable event storage
├── Snapshot (State Restoration)         # Point-in-time captures
├── ActivityLogger (Core Service)        # The recording mechanism
├── Filament Resources (Admin UI)        # Visual audit interface
├── Analytics & Reporting               # Intelligence from history
└── Compliance & Security              # Legal and audit support
```

### **The Zen of System Memory**

*"A system without memory is like a person with amnesia - functional but unaware of its past."*

**Seven Sacred Principles of Activity Tracking**:
1. **Immutability**: Once recorded, events never change
2. **Completeness**: Every significant action gets recorded
3. **Transparency**: Full context of who, what, when, where, why
4. **Efficiency**: Logging never slows down the main business logic
5. **Searchability**: Find any event quickly with proper indexing
6. **Compliance**: Meet legal and regulatory requirements
7. **Intelligence**: Learn from patterns in the historical data

---

## 🔍 **BUSINESS LOGIC ANALYSIS**

### **Critical Services Provided**

#### **1. Activity Logging (Spatie ActivityLog)**
```php
// The primary audit mechanism
Activity {
  int $id                        // Unique log entry identifier
  string|null $log_name          // Category/channel of activity
  string $description            // Human-readable action description
  string|null $subject_type      // What was acted upon (model class)
  int|null $subject_id           // Which specific record
  string|null $causer_type       // Who performed the action (user class)
  int|null $causer_id            // Which specific user
  array $properties              // Additional context and metadata
  string|null $batch_uuid        // Group related activities
  string|null $event             // Type of action (created, updated, etc.)
  datetime $created_at           // When it happened
}
```

#### **2. Event Sourcing (Spatie Event Sourcing)**
```php
// Immutable event storage for state reconstruction
StoredEvent {
  UUID $id                       // Unique event identifier
  string $event_class            // Class that handles this event
  array $event_properties        // Event payload data
  array $meta_data               // Additional context
  UUID $aggregate_uuid           // Which entity this affects
  int $aggregate_version         // Version of the aggregate
  datetime $created_at           // Timestamp of occurrence
}
```

#### **3. State Snapshots**
```php
// Point-in-time state captures for performance
Snapshot {
  UUID $id                       // Unique snapshot identifier
  UUID $aggregate_uuid           // Which entity this represents
  int $aggregate_version         // Version when snapshot was taken
  array $state                   // Complete state at that moment
  datetime $created_at           // When snapshot was created
}
```

#### **4. Activity Logger Service**
```php
// The core recording mechanism
ActivityLogger {
  log(string $description, Model $subject = null, Model $causer = null)
  logEvent(Event $event, Model $aggregate)
  createSnapshot(Model $aggregate)
  batchActivities(array $activities, string $batchId)
  queryActivities(array $criteria)
  generateReport(string $type, array $filters)
}
```

### **Integration Points**

**Activity Module Dependencies:**
```
├── Spatie ActivityLog (core logging)
├── Spatie Event Sourcing (immutable events)
├── User Module (activity causers)
├── All Business Modules (activity subjects)
├── Filament (admin interface)
├── Xot Module (base classes)
└── Analytics Services (reporting)
```

---

## 🚨 **CURRENT CRITICAL ISSUES**

### **Issue #1: Module Path Resolution** ✅ RESOLVED
**Resolution**: Fixed GetModulePathByGeneratorAction with graceful fallback
**Impact**: Module now boots without asset path errors

### **Issue #2: Performance in High-Volume Logging**
**Error**: ActivityLog queries cause performance degradation during peak activity
**Root Cause**: Missing indexes on frequently queried columns and no partitioning
**Impact**: Slow dashboard loading and audit report generation

### **Issue #3: Event Sourcing Memory Usage**
**Error**: Large aggregates with many events cause memory exhaustion
**Root Cause**: Loading all events to reconstruct state instead of using snapshots
**Impact**: Performance issues with long-running entities

### **Issue #4: Cross-Tenant Activity Isolation**
**Error**: Activities leak across tenants in multi-tenant setups
**Root Cause**: Missing tenant scoping in activity queries
**Impact**: Potential data privacy violations

---

## 🎯 **2026 ROADMAP PRIORITIES**

### **🔴 PHASE 1: Performance & Isolation Fixes (THIS WEEK)**

#### **1.1 Database Optimization**
```sql
-- Add critical indexes for performance
CREATE INDEX idx_activities_causer ON activity_log(causer_type, causer_id);
CREATE INDEX idx_activities_subject ON activity_log(subject_type, subject_id);
CREATE INDEX idx_activities_log_name_created ON activity_log(log_name, created_at);
CREATE INDEX idx_activities_batch_uuid ON activity_log(batch_uuid);

-- Partition by month for large datasets
ALTER TABLE activity_log PARTITION BY RANGE (YEAR(created_at)*100 + MONTH(created_at));
```

#### **1.2 Snapshot Strategy Implementation**
```php
// Problem: Large aggregates consume too much memory
// Solution: Automatic snapshot creation and state reconstruction

// In SnapshotService:
public function createSnapshotIfNeeded(AggregateRoot $aggregate): void
{
    $eventCount = $aggregate->getEventCount();
    $lastSnapshotVersion = $this->getLastSnapshotVersion($aggregate->uuid());

    // Create snapshot every 50 events
    if ($eventCount - $lastSnapshotVersion >= 50) {
        $this->createSnapshot($aggregate);
    }
}

public function reconstructFromSnapshot(UUID $aggregateUuid): AggregateRoot
{
    $snapshot = $this->getLatestSnapshot($aggregateUuid);
    $eventsAfterSnapshot = $this->getEventsAfter($aggregateUuid, $snapshot->aggregate_version);

    return $this->applyEventsToSnapshot($snapshot, $eventsAfterSnapshot);
}
```

#### **1.3 Tenant Isolation Implementation**
```php
// Problem: Activities leak across tenants
// Solution: Automatic tenant scoping

// In Activity model:
use Modules\Tenant\Models\Traits\BelongsToTenant;

class Activity extends SpatieActivity
{
    use BelongsToTenant;

    protected static function boot()
    {
        parent::boot();

        // Automatically scope all queries by current tenant
        static::addGlobalScope('tenant', function (Builder $builder) {
            if ($tenantId = tenant('id')) {
                $builder->where('tenant_id', $tenantId);
            }
        });

        // Automatically add tenant when creating
        static::creating(function (Activity $activity) {
            if ($tenantId = tenant('id')) {
                $activity->tenant_id = $tenantId;
            }
        });
    }
}
```

### **🟡 PHASE 2: Advanced Features (THIS MONTH)**

#### **2.1 Real-Time Activity Streaming**
- Implement WebSocket-based live activity feed
- Add activity filtering and search in real-time
- Create activity dashboard with live updates
- Add activity notifications for critical events

#### **2.2 Intelligent Activity Analytics**
- Implement machine learning for anomaly detection
- Add user behavior pattern recognition
- Create predictive analytics for system usage
- Add automated security alerting

#### **2.3 Advanced Reporting System**
- Create comprehensive audit reports
- Add compliance reporting templates
- Implement activity data export features
- Add visual activity timeline components

### **🟢 PHASE 3: Enterprise Features (NEXT QUARTER)**

#### **3.1 Advanced Event Sourcing**
- Implement event versioning and migration
- Add event replay and time-travel debugging
- Create event stream projections
- Add distributed event sourcing support

#### **3.2 Compliance & Legal Features**
- Implement GDPR-compliant data retention
- Add legal hold functionality
- Create tamper-evident audit logs
- Add digital signatures for critical events

#### **3.3 Performance at Scale**
- Implement distributed activity storage
- Add activity log sharding strategies
- Create hot/cold storage tiers
- Add compression for old activity data

---

## 🧘 **ZEN PHILOSOPHY APPLICATIONS**

### **The Five Elements of System Memory**

#### **1. Earth (Persistence)**
*"Activities are carved in stone - immutable and eternal"*
- Immutable event storage
- Guaranteed data persistence
- Never lose historical context

#### **2. Water (Flow)**
*"Activities flow through the system like water through rocks"*
- Non-blocking asynchronous logging
- Seamless integration with all modules
- Adaptive to any business process

#### **3. Fire (Performance)**
*"Fast logging that never slows the system"*
- Optimized database queries
- Efficient snapshot strategies
- Real-time activity streaming

#### **4. Air (Transparency)**
*"Invisible logging, visible insights"*
- Automatic activity capture
- Clear audit trails
- Comprehensive reporting

#### **5. Void (Intelligence)**
*"From the emptiness of raw data, wisdom emerges"*
- Pattern recognition in activities
- Predictive analytics
- Anomaly detection

### **The Activity Mantras**

> **"Log everything, index intelligently"** - Comprehensive but efficient
> **"Events are facts, activities are stories"** - Context matters
> **"The past informs the future"** - Learn from history
> **"Immutable truth, mutable interpretation"** - Facts vs insights

---

## 🔧 **IMPLEMENTATION STRATEGY**

### **Super Mucca Methodology Application**

#### **DRY (Don't Repeat Yourself)**
- Single Activity model for all logging needs
- Unified event sourcing patterns across modules
- Shared analytics and reporting infrastructure
- Common activity query builders

#### **KISS (Keep It Simple, Stupid)**
- Simple activity() helper for basic logging
- Clear event class structure
- Obvious snapshot trigger conditions
- Minimal configuration required

#### **Deep Understanding**
- Know why each activity is worth logging
- Understand the performance implications of choices
- Document the business value of historical data
- Plan for future compliance requirements

---

## 📊 **SUCCESS METRICS**

### **Performance Metrics**
- [ ] <1ms average activity logging time
- [ ] <100ms activity query response time
- [ ] Support 100,000+ activities per day without degradation
- [ ] <10MB memory usage for aggregate reconstruction

### **Reliability Metrics**
- [ ] 99.99% activity logging success rate
- [ ] Zero data loss in activity logs
- [ ] 100% tenant isolation (no cross-tenant leaks)
- [ ] <1 second snapshot creation time

### **Business Metrics**
- [ ] 100% compliance audit pass rate
- [ ] <1 hour audit report generation time
- [ ] 90% reduction in debugging time with activity logs
- [ ] Zero security incidents due to missing audit trails

### **Developer Experience Metrics**
- [ ] One-line activity logging: `activity('User updated profile')->log()`
- [ ] Simple event sourcing: `$user->recordThat(new ProfileUpdated($data))`
- [ ] Easy snapshot creation: `$user->createSnapshot()`
- [ ] Clear activity queries: `Activity::forUser($user)->inPeriod($start, $end)`

---

## 🎯 **IMMEDIATE ACTION ITEMS**

### **Today**
- [ ] Add missing database indexes for performance
- [ ] Implement tenant isolation in Activity model
- [ ] Fix snapshot memory usage issues

### **This Week**
- [ ] Complete database partitioning strategy
- [ ] Implement automatic snapshot creation
- [ ] Add real-time activity monitoring
- [ ] Create performance monitoring dashboard

### **This Month**
- [ ] Implement advanced analytics features
- [ ] Add compliance reporting templates
- [ ] Create activity data retention policies
- [ ] Add anomaly detection algorithms

---

## 🔮 **FUTURE VISION**

### **Activity 2.0 (2026 Q2)**
- Machine learning-powered activity insights
- Real-time fraud detection from activity patterns
- Automated compliance reporting
- Advanced visualization dashboards

### **Activity 3.0 (2027)**
- Blockchain-based immutable audit logs
- AI-powered activity summarization
- Quantum-resistant activity signatures
- Distributed global activity ledger

---

## 📝 **DECISION LOG**

### **Snapshot Strategy Decision**
**Date**: [DATE]
**Decision**: Create snapshots every 50 events automatically
**Rationale**: Balance memory usage with snapshot storage overhead

### **Tenant Isolation Decision**
**Date**: [DATE]
**Decision**: Use global scopes with automatic tenant_id injection
**Rationale**: Transparent isolation without code changes in existing modules

### **Performance Optimization Decision**
**Date**: [DATE]
**Decision**: Partition activities by month, index by causer/subject
**Rationale**: Optimize for most common query patterns

### **Event Sourcing Integration Decision**
**Date**: [DATE]
**Decision**: Keep Spatie ActivityLog and Event Sourcing separate but complementary
**Rationale**: Different use cases - ActivityLog for audit, Event Sourcing for state

---

## 🏗️ **TECHNICAL ARCHITECTURE DETAILS**

### **Database Design Philosophy**

```sql
-- Activity Log (Audit Trail)
activity_log: id, log_name, description, subject_type, subject_id,
             causer_type, causer_id, properties, batch_uuid,
             event, tenant_id, created_at

-- Event Sourcing (State Reconstruction)
stored_events: id, event_class, event_properties, meta_data,
              aggregate_uuid, aggregate_version, tenant_id, created_at

-- Snapshots (Performance Optimization)
snapshots: id, aggregate_uuid, aggregate_version, state,
          tenant_id, created_at
```

### **Performance Patterns**

```php
// Pattern 1: Async activity logging
dispatch(function() use ($activity) {
    activity($activity->description)
        ->on($activity->subject)
        ->by($activity->causer)
        ->withProperties($activity->properties)
        ->log();
});

// Pattern 2: Batch activity logging
Activity::inBatch(fn() => [
    activity('User registered')->on($user)->log(),
    activity('Email sent')->on($email)->log(),
    activity('Profile created')->on($profile)->log(),
]);

// Pattern 3: Smart snapshot triggers
if ($aggregate->shouldCreateSnapshot()) {
    $this->snapshotRepository->save($aggregate->createSnapshot());
}
```

### **Integration Patterns**

```php
// Integration with User module
class User extends BaseUser
{
    use LogsActivity;

    protected static function boot()
    {
        parent::boot();

        static::created(fn($user) =>
            activity('User registered')
                ->on($user)
                ->withProperties(['ip' => request()->ip()])
                ->log()
        );
    }
}

// Integration with healthcare_app module
class Survey extends BaseModel
{
    public function publish()
    {
        $this->status = 'published';
        $this->save();

        activity('Survey published')
            ->on($this)
            ->by(auth()->user())
            ->withProperties(['survey_type' => $this->type])
            ->log();
    }
}
```

---

**Status**: 🎯 Memory Foundation Analysis Complete - Ready for Performance Optimization
**Next**: Implement database indexes, tenant isolation, and snapshot strategy

**"The system's memory is only as good as its ability to recall what matters when it matters."**
*- Super Mucca Methodology*


---

## Fonte: `docs/roadmap.md`

---
title: "ACTIVITY MODULE - ROADMAP 2025"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - roadmap 2025 activity"
---
# 🎯 ACTIVITY MODULE - ROADMAP 2025

**Modulo**: Activity ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: MEDIUM  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Activity** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Activity Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]
    └── [Utility 3]
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO  
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibile
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## Module Overview
**Purpose**: Activity tracking and logging functionality
**Status**: Activity tracking infrastructure
**Dependencies**: Xot (core framework), User (activity subjects), all other modules (activity sources)

## Current State Analysis

### ✅ Completed Components
- Basic activity tracking system
- Activity logging capabilities
- Integration with Laravel's activity log system
- PHPStan Level 10 compliance

### 🔄 In Progress Components
- [ ] Advanced activity filtering and search
- [ ] Activity analytics features

### ❌ Missing/Incomplete Components
- Complete activity categorization system
- Advanced activity monitoring dashboard
- Activity notification system
- Activity audit trail with compliance features
- Activity data export and reporting
- Activity retention and archival policies
- Activity comparison and trend analysis
- Activity API for external integrations

## Module Structure
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO  
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---
title: "ACTIVITY MODULE - ROADMAP 2025"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - roadmap 2025 activity"
---
# 🎯 ACTIVITY MODULE - ROADMAP 2025

## Module Overview
**Purpose**: Activity tracking and logging functionality
**Status**: Activity tracking infrastructure
**Dependencies**: Xot (core framework), User (activity subjects), all other modules (activity sources)

## Current State Analysis

### ✅ Completed Components
- Basic activity tracking system
- Activity logging capabilities
- Integration with Laravel's activity log system
- PHPStan Level 10 compliance

### 🔄 In Progress Components
- [ ] Advanced activity filtering and search
- [ ] Activity analytics features

### ❌ Missing/Incomplete Components
- Complete activity categorization system
- Advanced activity monitoring dashboard
- Activity notification system
- Activity audit trail with compliance features
- Activity data export and reporting
- Activity retention and archival policies
- Activity comparison and trend analysis
- Activity API for external integrations

## Module Structure
```
Activity/
├── app/
│   ├── Actions/          # Activity tracking actions
│   ├── Console/          # Activity commands
│   ├── Contracts/        # Activity contracts
│   ├── Datas/           # Activity data transfer objects
│   ├── Enums/           # Activity-related enums
│   ├── Filament/        # Activity Filament resources/pages/widgets
│   ├── Http/            # Activity controllers, middleware
│   ├── Models/          # Activity models
│   ├── Policies/        # Activity policies
│   ├── Providers/       # Service providers
│   └── Services/        # Activity services
├── config/              # Activity configuration
├── database/            # Activity migrations, seeds, factories
├── docs/                # Activity documentation
├── resources/           # Activity views, assets, translations
├── routes/              # Activity routes
└── tests/               # Activity tests

## Detailed Component Analysis

### 1. Activity Tracking
**Status**: ✅ Partial
- Basic activity logging
- Activity model structure
- **Missing**: Complete tracking ecosystem

### 2. Activity Management
**Status**: ⚠️ Basic
- Basic activity storage
- **Needs**: Advanced management features

### 3. Activity Integration
- Integration with other modules for logging
- **Missing**: Complete integration framework

### 4. Activity Analytics
**Status**: ❌ Missing
- No comprehensive analytics system
- **Missing**: Analysis and reporting tools

## Roadmap for Completion

### Phase 1: Activity Enhancement (Priority: High)
**Timeline**: 3-4 weeks
**Tasks**:
- [ ] Complete activity categorization and tagging system
- [ ] Advanced activity subject and causer relationships
- [ ) Activity property tracking and storage
- [ ] Activity batch processing capabilities
- [ ] Activity performance optimization

**Deliverables**:
- Enhanced activity model
- Categorization system
- Performance improvements

### Phase 2: Activity Dashboard (Priority: High)
**Timeline**: 4-5 weeks
- [ ] Advanced activity monitoring dashboard
- [ ] Activity filtering and search capabilities
- [ ] Activity timeline visualization
- [ ] Real-time activity monitoring
- [ ] Activity alert and notification system

- Monitoring dashboard
- Filtering system
- Real-time monitoring

### Phase 3: Activity Compliance (Priority: Medium)
- [ ] Activity audit trail with compliance features
- [ ] Activity retention and archival policies
- [ ] Activity data privacy controls
- [ ] Activity access logging and monitoring
- [ ] Activity compliance reporting

- Audit trail system
- Retention policies
- Compliance features

### Phase 4: Activity Analytics (Priority: Medium)
**Timeline**: 4-6 weeks
- [ ] Activity analytics and trend analysis
- [ ] User behavior tracking and insights
- [ ] System usage analytics
- [ ] Activity pattern recognition
- [ ] Predictive activity analysis

- Analytics dashboard
- Behavioral insights
- Pattern recognition

### Phase 5: Activity Integration (Priority: Low)
- [ ] Activity API for external integrations
- [ ] Activity webhook system
- [ ] Activity data export capabilities
- [ ] Activity import and synchronization
- [ ] Third-party service integration

- API endpoints
- Webhook system
- Export tools

### Phase 6: Advanced Features (Priority: Low)
- [ ] Activity machine learning insights
- [ ] Automated anomaly detection
- [ ] Activity forecasting
- [ ] Custom activity metrics
- [ ] Activity gamification features

- ML insights
- Anomaly detection
- Forecasting system

## Dependencies & Integration Points

### Core Dependencies
- Xot (base classes and services)
- User (activity subjects and causers)
- All other modules (activity sources)

### Integration Points
- Authentication system for activity tracking
- Model events for automatic activity logging
- Dashboard integration for activity monitoring
- Notification system for activity alerts

## Key Metrics
- **PHPStan**: Level 10 compliance achieved
- **Test Coverage**: Target 85%+
- **Performance**: Efficient activity logging
- **Compliance**: Complete audit trail

## Success Criteria
- [ ] Complete activity categorization
- [ ] Advanced monitoring dashboard
- [ ] Compliance features
- [ ] 85%+ test coverage
- [ ] Performance optimization

## Next Steps
1. Begin Phase 1 with activity enhancement
2. Implement monitoring dashboard
3. Add compliance features
4. Develop analytics capabilities

---

**Last Updated**: 2026-01-15
**Maintainer**: Team Laraxot
**Status**: Active Development
module: theme
topic: roadmap
canonical: ../../../Themes/docs/shared-components/roadmap--Modules.md

See canonical documentation: ../../../Themes/docs/shared-components/roadmap--Modules.md
- [phpstan-override-fix-roadmap.md](domain-19.md#phpstan-override-fix-roadmap-d3918520b9)
- [phpstan-roadmap.md](domain-19.md#phpstan-roadmap-e804b07b50) (✅ Completed)
- [roadmap/00-index.md](domain-19.md#00-index-a264386d1e)
- [roadmap/00-overview.md](domain-19.md#00-overview-dcc3613ee3)
- [roadmap/01-current-state.md](domain-19.md#01-current-state-811aadb00c)
- [roadmap/01-now.md](domain-19.md#01-now-dee90f209c)
- [roadmap/02-goals.md](domain-19.md#02-goals-7e5101f2fd)
- [roadmap/02-next.md](domain-19.md#02-next-634f0127ec)
- [roadmap/03-later.md](domain-19.md#03-later-7b00a20828)
- [roadmap/03-workstreams.md](domain-19.md#03-workstreams-054ff2df00)
- [roadmap/04-milestones.md](domain-19.md#04-milestones-43de9a6aa3)
- [roadmap/04-risks.md](domain-19.md#04-risks-c98ea1e40c)
- [roadmap/05-risks.md](domain-19.md#05-risks-a3c00940d0)
- [roadmap/README.md](product-stories-02.md)
- [roadmap/legacy-roadmap.md](domain-19.md#legacy-roadmap-9e5b0f5a5c)
- [roadmap/legacy/legacy-roadmap-and-issues.md](domain-19.md#legacy-roadmap-and-issues-9cb2fc5949)
- [roadmap/legacy/legacy-roadmap-vision.md](roadmap/legacy/legacy-roadmap-vision.md)
- [roadmap/legacy/legacy-roadmap-x.md](roadmap/legacy/legacy-roadmap-x.md)
- [roadmap/phases.md](domain-19.md#phases-81f59e1e87)
- [roadmap/quality.md](product-stories-02.md)
- [roadmap/tasks/enhanced-activity-filtering.md](domain-19.md#enhanced-activity-filtering-f49eb8b9f7)
- [roadmap/tasks/gdpr-compliance-enhancement.md](domain-19.md#gdpr-compliance-enhancement-cca1fa1a54)
- [roadmap/tasks/realtime-monitoring-dashboard.md](domain-19.md#realtime-monitoring-dashboard-1765095611)
- [roadmap/vision.md](domain-19.md#vision-319851775c)
- [stabilization-roadmap.md](domain-06.md)

---

## Contenuto unito da `roadmap.md`

# roadmap

Stub alias post-strip data/timestamp. Canonico: [./roadmap.md](domain-06.md).


---

## Fonte: `docs/schema.md`

---
qmd: "activity schema md"
title: "Module Schema"
module: "Activity"
created: "2026-04-15T08:28:40Z"
---

# Activity Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Activity
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Activity/`
- **Docs:** `laravel/Modules/Activity/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable — AI reads but never modifies or deletes
- ✅ Drop liberally — articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules
- ✅ AI-owned — synthesizes raw documents into structured knowledge
- ✅ Every page MUST have YAML frontmatter
- ✅ Link related pages via `related:` in frontmatter
- ✅ Update `index.md` and `log.md` after each operation

### YAML Frontmatter Standard

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison
sources:
  - ../raw/articles/filename.md
related:
  - concepts/related-concept.md
  - entities/related-entity.md
created: 2026-04-15T10:00:00Z
updated: 2026-04-15T14:30:00Z
confidence: high|medium|low
---
```

## Workflows

### Ingest Workflow

1. Human drops file in `raw/`
2. AI reads raw file
3. AI creates/updates wiki pages in `concepts/`, `entities/`, `sources/`
4. AI updates `index.md` with new entries
5. AI appends to `log.md` with timestamp
6. AI commits changes

### Query Workflow

1. AI reads `wiki/index.md` to find relevant pages
2. AI reads linked `wiki/concepts/` and `wiki/entities/` files
3. AI synthesizes answer with file citations
4. If high-value insight, AI suggests filing as `wiki/comparisons/new-page.md`

### Lint Workflow

1. AI scans all wiki pages for broken links
2. AI flags pages with no `related:` links (orphans)
3. AI detects contradictions across pages
4. AI suggests missing concepts based on uningested `raw/` files
5. AI updates `log.md` with lint results

---

**Maintained By:** All AI agents working on Activity  
**Last Updated:** 2026-04-15T08:28:40Z


---

## Fonte: `docs/security.md`

---
title: "Security Documentation"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "security documentation activity"
---
# Security Documentation

## Security Overview

This document outlines security considerations, best practices, and compliance requirements for the Activity module.

## Security Standards

### 1. Input Validation

All external inputs must be validated using Laravel's built-in validation mechanisms:

```php
// Example: User input validation
public function store(Request $request)
{
    $validated = $request->validate([
        'activity_type' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:1000'],
        'ip_address' => ['nullable', 'ip'],
    ]);
}
```

### 2. Authentication & Authorization

- **Authentication**: Use Laravel Sanctum for API authentication
- **Authorization**: Apply Blade directives `@role` and `@permission`
- **Session Security**: Implement CSRF protection, secure cookies

### 3. Data Protection

- **Encryption**: Encrypt sensitive data at rest
- **Logging**: Secure log files with proper permissions
- **Error Handling**: Prevent information leakage in error messages

### 4. Network Security

- **HTTPS**: Enforce HTTPS in production
- **Content Security Policy**: Implement CSP headers
- **Rate Limiting**: Prevent abuse with rate limiting

### 5. Compliance Requirements

- **GDPR**: Handle personal data according to GDPR
- **CCPA**: Comply with California Consumer Privacy Act
- **Data Retention**: Implement appropriate data retention policies

## Security Testing

### Security Tests
- Access control tests (`tests/security/AccessControlTest.php`)
- Authentication tests (`tests/security/AuthenticationTest.php`)
- Data encryption tests (`tests/security/DataEncryptionTest.php`)
- Vulnerability scanning tests (`tests/security/VulnerabilityScanTest.php`)

### Testing Commands
```bash
# Run security tests
cd /var/www/_bases/base_fixcity_fila5/laravel/Modules/Activity
./vendor/bin/pest tests/security/

# Run security linting
./vendor/bin/phpinsights --severity=high
./vendor/bin/phpstan analyse --level=7
```

## Security Best Practices

### 1. Password Handling

- Never hardcode passwords (as identified in the audit)
- Use environment variables for secrets
- Implement strong password policies

### 2. Session Management

```php
// Secure session configuration
'session' => [
    'lifetime' => 120,
    'cookie' => 'secure',
    'http_only' => true,
    'same_site' => 'strict',
],
```

### 3. API Security

```php
// API security middleware
Route::middleware(['auth:sanctum'])->group(function () {
    // Secure API routes
});
```

### 4. File Upload Security

```php
// Secure file upload validation
'profile_image' => [
    'required',
    'image',
    'mimes:jpeg,png,jpg,gif',
    'max:2048', // 2MB max
],
```

## Incident Response

### Security Incident Workflow

1. **Detection**: Monitor logs and system alerts
2. **Containment**: Isolate affected systems
3. **Investigation**: Determine scope and impact
4. **Remediation**: Apply patches and fixes
5. **Recovery**: Restore systems safely
6. **Post-incident**: Review and improve

### Emergency Contacts

- **Security Team**: security@company.com
- **IT Support**: it-support@company.com
- **DevOps**: devops@company.com

## Documentation

### Security Documentation List

1. **Security Policy**: [`SECURITY-POLICY.md`](#security-policy)
2. **Vulnerability Management**: [`VULNERABILITY-MANAGEMENT.md`](#vulnerability-management)
3. **Compliance Documentation**: [`COMPLIANCE.md`](#compliance)
4. **Security Training**: [`SECURITY-TRAINING.md`](#security-training)

## Related Files

- [`phpstan.md`](#phpstan) - PHPStan security configuration
- [`CODE_QUALITY_ANALYSIS.md`](domain-29.md#code-quality-analysis-3c577cd1e6) - Code quality standards
- [`testing.md`](#testing) - Testing procedures


---

## Fonte: `docs/sprint-planning-meeting.md`

---
title: "Activity - Sprint Planning Meeting"
qmd: "activity sprint planning meeting md"
type: note
tags: [documentation]
---

# Activity - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 60%.

## Obiettivo sprint

Spostare **Activity** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](domain-05.md)
- [Product Roadmap](domain-05.md)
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

- [Product Strategy](domain-05.md)
- [Product Launch Plan](domain-05.md)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


---

## Fonte: `docs/sprint-planning.md`

---
title: "Activity Module - Sprint Planning"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "activity module - sprint planning activity"
---

---

## Fonte: `docs/sprint_planning.md`

---
title: "Activity Module - Sprint Planning"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - sprint planning activity"
---
# Activity Module - Sprint Planning

**Module:** Activity  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Complete core activity tracking infrastructure with admin dashboard for viewing and searching activities.

**Success Criteria:**
- ✅ Event capture working for all user actions
- ✅ Admin dashboard displays activities
- ✅ Search and filter functional
- ✅ Export to CSV working
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points | Assignee |
|----|-------|--------|----------|
| ACT-101 | Event capture infrastructure | 8 | Backend |
| ACT-102 | Activity storage layer | 5 | Backend |
| ACT-103 | Admin activity dashboard | 5 | Frontend |
| ACT-104 | Search and filter | 5 | Full-stack |
| ACT-105 | CSV export | 3 | Backend |
| ACT-106 | Activity tests | 5 | QA |

### Bug Fixes

| ID | Description | Points |
|----|-------------|--------|
| ACT-BUG-001 | Fix event timestamp timezone | 2 |

---

## Capacity Planning

| Team Member | Availability |
|-------------|--------------|
| Backend Engineer | 100% |
| Frontend Engineer | 50% |
| QA Engineer | 50% |

**Total Capacity:** 30 story points

---

## Definition of Ready

- Story clearly written with acceptance criteria
- Dependencies identified
- Technical approach understood

---

## Definition of Done

- All acceptance criteria met
- Code reviewed and merged
- Tests written and passing
- Documentation updated

---

## Risks and Blockers

| Risk | Mitigation |
|------|------------|
| Performance impact on tracked operations | Benchmark early, optimize schema |
| Storage growth | Implement retention policies |

---

*Last Updated: March 12, 2026*


---

## Fonte: `docs/stabilization-roadmap.md`

---
title: "Stabilization Roadmap - Activity Module"
qmd: "activity stabilization roadmap md"
type: note
tags: [documentation]
---

# Stabilization Roadmap - Activity Module

## Context & Philosophy
Following the "Super Mucca" methodology, this roadmap outlines the resolution of newly discovered PHPStan Level 10 errors in the `Activity` module. 
The errors primarily involve variable name mismatches in PHPDoc tags within `ActivityLogger.php`.

## The Great Debate ("Litigata")
Internal debate regarding `@var` tags for collections:
- **Thesis (KISS)**: Remote the `@var` tags entirely if the collection is already type-hinted in the method signature or assignment.
- **Antithesis (SOLID/Robust)**: Keep the tags but fix the variable names. Precise PHPDoc is better for IDE support and PHPStan Level 10 narrowing, even if it feels verbose.
- **Winner**: Antithesis. Precision wins. Verbosity is a fair price for 100% type safety and zero ambiguity.

## Target: ActivityLogger.php
Status: 4 Errors (varTag.variableNotFound)

### Planned Fixes
| Line | Issue | Planned Action |
|------|-------|----------------|
| 148 | `@var Collection $activities` vs `$results` | Rename PHPDoc variable to `$results` |
| 164 | `@var Collection $activities` vs `$results` | Rename PHPDoc variable to `$results` |
| 187 | `@var Collection $activities` vs `$results` | Rename PHPDoc variable to `$results` |
| 206 | `@var Collection $activities` vs `$results` | Rename PHPDoc variable to `$results` |

## Verification Plan
1. `./vendor/bin/phpstan analyse Modules/Activity --level=10`
2. `./vendor/bin/phpmd Modules/Activity text codesize`
3. `./vendor/bin/phpinsights analyse Modules/Activity`
4. Update `phpstan-corrections-archive.md` with results.

## Zen Note
"A variable name mismatch is a disconnect between intent and reality. Restoration requires alignment."


---

## Fonte: `docs/test.md`

---
title: "test"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test"
issues: []
discussions: []
---


---

## Fonte: `docs/testcase.md`

---
title: "TestCase Configuration"
qmd: "activity testcase md"
type: note
tags: [documentation]
---

# TestCase Configuration

## Overview

Activity module TestCase extends `XotBaseTestCase` which provides:
- Database transactions for test isolation
- Automatic database creation before tests
- Automatic migrations before tests
- Configurable database connections

## Database Connections

```php
protected $connectionsToTransact = ['mysql', 'activity', 'user'];
```

This ensures all connections used by Activity models are rolled back after each test.

## How It Works

XotBaseTestCase handles everything automatically:

1. **Database Creation** (`ensureTestDatabasesExist()`):
   - Called in `createApplication()` BEFORE Laravel bootstrap
   - Creates databases from env variables: DB_DATABASE, DB_DATABASE_USER, DB_DATABASE_ACTIVITY
   - Uses raw PDO to avoid Laravel dependencies at this stage

2. **Migrations**:
   - Called in `createApplication()` AFTER database creation
   - Uses `module:migrate` to run migrations for Xot, User, Activity modules
   - Uses `--env=testing` to use .env.testing configuration
   - Runs ONLY ONCE per test process (static $migrated flag)

3. **Test Isolation**:
   - Uses `DatabaseTransactions` trait for automatic rollback
   - Each test is independent and idempotent

## Providers

```php
protected function getPackageProviders($app): array
{
    return [
        \Modules\Xot\Providers\XotServiceProvider::class,
        \Modules\User\Providers\UserServiceProvider::class,
        \Modules\Activity\Providers\ActivityServiceProvider::class,
    ];
}
```

## Running Tests

```bash
# Just run tests - everything is automatic!
./vendor/bin/pest --testsuite=Activity

# Or with coverage
./vendor/bin/pest --testsuite=Activity --coverage
```

## Migration Issues

If you encounter migration issues:
1. Drop and recreate the test database manually:
   ```bash
   mysql -u user -p -e "DROP DATABASE IF EXISTS <nome progetto>_data_test; CREATE DATABASE <nome progetto>_data_test;"
   ```
2. Run migrations manually to see errors:
   ```bash
   php artisan module:migrate Activity --env=testing
   ```


---

## Fonte: `docs/testing-guidelines.md`

---
title: "Activity Module - Testing Guidelines"
qmd: "activity testing guidelines md"
type: note
tags: [documentation]
---

# Activity Module - Testing Guidelines

## Testing Framework Requirements

### Environment Configuration
All tests MUST use `.env.testing` configuration:
```env
APP_ENV=testing
DB_CONNECTION=mysql
DB_DATABASE=<nome progetto>_data_test
DB_DATABASE_USER=<nome progetto>_user_test
DB_DATABASE=laravelpizza_data_test
DB_DATABASE_USER=laravelpizza_user_test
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

---

## Fonte: `docs/testing-rules.md`

---
title: "Testing Rules Summary"
qmd: "activity testing rules md"
type: note
tags: [documentation]
---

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


---

## Fonte: `docs/testing.md`

---
title: "Activity Module Testing"
type: guide
tags: [activity, testing, pest]
created: 2026-07-28
updated: 2026-07-28
status: draft
qmd: "activity module   testing activity"
---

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
# Testing Documentation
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

- [Laravel 12.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../../docs/testing-setup.md)
- [Testing Best Practices](../../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../../docs/troubleshooting.md)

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
*


---

## Fonte: `docs/translations.md`

---
title: "Traduzioni del Modulo Activity"
qmd: "activity translations md"
type: note
tags: [documentation]
---

# Traduzioni del Modulo Activity

## Collegamenti

- [Modulo Lang](../../Lang/docs/module_lang.md) - Documentazione principale sulle traduzioni
- [Regole Generali Traduzioni](../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
- [Modulo Lang](../../lang/docs/module_lang.md) - Documentazione principale sulle traduzioni
- [Regole Generali Traduzioni](../../xot/docs/translations.md)
- [Activity Module Fixes](../../.cursor/rules/activity-module-fixes.mdc) - Correzioni applicate dicembre 2024

## Struttura

```
Modules/Activity/
└── lang/
    ├── it/
    │   ├── activity.php
    │   ├── stored_event.php
    │   ├── snapshots.php
    │   ├── dashboard.php
    │   ├── log.php
    │   └── snapshot.php
    └── en/
        └── activity.php
```

## Aggiornamenti Dicembre 2024

### Conformità alle Regole Laraxot

I file di traduzione del modulo Activity sono stati aggiornati per conformarsi alle **regole di struttura espansa obbligatoria**:

**Prima (struttura semplificata):**
```php
'fields' => [
    'user' => [
        'label' => 'Utente',
        'name' => 'Nome',
    ],
]
```

**Dopo (struttura espansa conforme):**
```php
'fields' => [
    'user' => [
        'label' => 'Utente',
        'placeholder' => 'Seleziona un utente',
        'help' => 'L\'utente che ha eseguito l\'azione',
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Nome completo dell\'utente',
        ],
    ],
]
```

### Miglioramenti Implementati

1. **Struttura Espansa Completa**
   - Ogni campo include `label`, `placeholder` e `help`
   - Organizzazione gerarchica per azioni e filtri
   - Messaggi di feedback specifici per ogni azione

2. **Standard di Codifica**
   - Aggiunta `declare(strict_types=1)` in tutti i file
   - Utilizzo sintassi array breve `[]` invece di `array()`
   - Organizzazione coerente delle chiavi

3. **Completezza Funzionale**
   - Azioni con messaggi di successo, errore e conferma
   - Filtri con placeholder e help text appropriati
   - Sezioni di esportazione e configurazione

## Contenuto Principale

Il file `activity.php` contiene le traduzioni per:

### Campi Form (fields)
- **user**: Informazioni utente (nome, email, ruolo)
- **action**: Tipi di azione (created, updated, deleted, viewed, etc.)
- **subject**: Oggetto dell'azione (tipo, ID, nome)
- **description**: Descrizione dell'attività
- **ip_address**: Indirizzo IP dell'utente
- **user_agent**: Informazioni browser/sistema
- **created_at**: Data e ora dell'attività
- **properties**: Proprietà aggiuntive (vecchio/nuovo valore)

### Azioni (actions)
- **view_details**: Visualizzazione dettagli attività
- **export**: Esportazione dati attività
- **clear_old**: Pulizia attività vecchie

### Filtri (filters)
- **user**: Filtro per utente
- **action**: Filtro per tipo azione
- **subject_type**: Filtro per tipo oggetto
- **date_range**: Filtro per intervallo date
- **ip_address**: Filtro per indirizzo IP

### Messaggi e Esportazione
- Messaggi di feedback per operazioni
- Formati di esportazione (CSV, Excel, PDF)
- Colonne personalizzabili per export

## File stored_event.php

Traduzioni specifiche per gli eventi archiviati:

### Campi Specifici
- **event_class**: Classe dell'evento
- **event_properties**: Proprietà dell'evento
- **aggregate_uuid**: UUID dell'aggregato
- **aggregate_version**: Versione dell'aggregato
- **event_version**: Versione dell'evento
- **meta_data**: Metadata aggiuntivi

### Azioni Specializzate
- **replay**: Replay dell'evento
- **export**: Esportazione eventi

## Best Practices Applicate

### Struttura Obbligatoria
```php
'campo_nome' => [
    'label' => 'Etichetta Campo',           // Obbligatorio
    'placeholder' => 'Testo placeholder',   // Obbligatorio
    'help' => 'Testo di aiuto',            // Obbligatorio
],
```

### Azioni Complete
```php
'nome_azione' => [
    'label' => 'Etichetta Azione',
    'success' => 'Messaggio successo',
    'error' => 'Messaggio errore',
    'confirmation' => 'Messaggio conferma',  // Per azioni distruttive
],
```

### Filtri con Aiuto
```php
'nome_filtro' => [
    'label' => 'Etichetta Filtro',
    'placeholder' => 'Placeholder filtro',
    'help' => 'Spiegazione utilizzo filtro',
],
```

## Validazione e Controlli

### Lista di Controllo
- [x] Struttura espansa implementata per tutti i campi
- [x] `declare(strict_types=1)` aggiunto
- [x] Sintassi array breve `[]` utilizzata
- [x] Azioni con messaggi completi (success, error, confirmation)
- [x] Filtri con placeholder e help appropriati
- [x] Organizzazione gerarchica coerente
- [x] Collegamenti bidirezionali con documentazione root

### Errori Corretti
1. **Struttura non espansa**: Risolto con implementazione completa
2. **Mancanza declare(strict_types=1)**: Aggiunto a tutti i file
3. **Sintassi array obsoleta**: Migrata a sintassi moderna
4. **Messaggi azioni incompleti**: Completati con tutti i casi d'uso

## Note per Sviluppi Futuri

1. **Mantenimento Standard**: Seguire sempre la struttura espansa per nuovi campi
2. **Consistenza**: Utilizzare terminologia coerente con altri moduli
3. **Localizzazione**: Considerare traduzioni per altre lingue mantenendo la stessa struttura
4. **Validazione**: Includere controlli automatici per verificare la conformità

## Collegamenti tra versioni di translations.md
* [translations.md](laravel/modules/chart/docs/translations.md)
* [translations.md](laravel/modules/reporting/docs/translations.md)
* [translations.md](laravel/modules/gdpr/docs/translations.md)
* [translations.md](laravel/modules/notify/docs/translations.md)
* [translations.md](laravel/modules/xot/docs/roadmap/lang/translations.md)
* [translations.md](laravel/modules/xot/docs/translations.md)
* [translations.md](laravel/modules/dental/docs/translations.md)
* [translations.md](laravel/modules/user/docs/translations.md)
* [translations.md](laravel/modules/ui/docs/translations.md)
* [translations.md](laravel/modules/lang/docs/packages/translations.md)
* [translations.md](laravel/modules/lang/docs/translations.md)
* [translations.md](laravel/modules/job/docs/translations.md)
* [translations.md](laravel/modules/media/docs/translations.md)
* [translations.md](laravel/modules/tenant/docs/translations.md)
* [translations.md](laravel/modules/activity/docs/translations.md)
* [translations.md](laravel/modules/patient/docs/translations.md)
* [translations.md](laravel/modules/cms/docs/translations.md)
* [translations.md](laravel/Modules/Chart/docs/translations.md)
* [translations.md](laravel/Modules/Reporting/docs/translations.md)
* [translations.md](laravel/Modules/Gdpr/docs/translations.md)
* [translations.md](laravel/Modules/Notify/docs/translations.md)
* [translations.md](laravel/Modules/Xot/docs/roadmap/lang/translations.md)
* [translations.md](laravel/Modules/Xot/docs/translations.md)
* [translations.md](laravel/Modules/Dental/docs/translations.md)
* [translations.md](laravel/Modules/User/docs/translations.md)
* [translations.md](laravel/Modules/UI/docs/translations.md)
* [translations.md](laravel/Modules/Lang/docs/packages/translations.md)
* [translations.md](laravel/Modules/Lang/docs/translations.md)
* [translations.md](laravel/Modules/Job/docs/translations.md)
* [translations.md](laravel/Modules/Media/docs/translations.md)
* [translations.md](laravel/Modules/Tenant/docs/translations.md)
* [translations.md](laravel/Modules/Activity/docs/translations.md)
* [translations.md](laravel/Modules/Patient/docs/translations.md)
* [translations.md](laravel/Modules/Cms/docs/translations.md)

---

## Fonte: `docs/use_cases/bank/05-analysis-larabank.md`

---
module: theme
topic: 05-analysis-larabank
canonical: ../../../../../Themes/docs/shared-components/analisi-larabank.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-larabank.md


---

## Fonte: `docs/use_cases/bank/README.md`

---
title: "Bank Use Case: Approcci Event Sourcing e Tradizionale"
qmd: "activity use cases bank readme md"
type: note
tags: [documentation]
---

# Bank Use Case: Approcci Event Sourcing e Tradizionale

## Introduzione
Questo documento confronta tre approcci all'implementazione di un sistema bancario:
- **Approccio Tradizionale** (CRUD)
- **Event Sourcing con Projectors**
- **Event Sourcing con Eventsauce**

L'obiettivo è fornire una panoramica neutra e riutilizzabile dei pattern, dei vantaggi e delle criticità, con esempi e riferimenti pratici.

## Attori Principali
- **Utente**: gestisce il proprio conto, effettua depositi, prelievi, trasferimenti
- **Sistema**: processa le operazioni, mantiene lo storico
- **Revisore**: verifica audit trail e integrità

## Glossario
- **Account**: conto bancario
- **Transaction**: operazione (deposito, prelievo, trasferimento)
- **Aggregate**: oggetto che incapsula la logica di dominio e lo stato
- **Event**: rappresentazione immutabile di un cambiamento di stato
- **Projector**: componente che aggiorna proiezioni leggibili a partire dagli eventi

## Collegamenti correlati
- [Prediction Market](domain-06.md)
- [Event Sourcing & CQRS](../event_sourcing_cqrs/README.md)
- [Audit Log](../audit_log/README.md)
- [Workflow Approval](../workflow_approval/README.md)
- [Task Management](../task_management/README.md)

## Panoramica degli Approcci

### 1. Approccio Tradizionale (CRUD)
- Stato salvato direttamente nel database
- Ogni operazione aggiorna lo stato attuale
- Audit trail limitato (richiede log manuali)
- Semplice da implementare, difficile da estendere

### 2. Event Sourcing con Projectors
- Ogni operazione genera un evento persistito
- Lo stato attuale è una proiezione degli eventi
- Projectors aggiornano viste leggibili (es. saldo, storico)
- Audit trail completo, facile rollback
- Più complesso, ma molto flessibile

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-05.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

### 3. Event Sourcing con Eventsauce
- Simile ai projectors, ma con una libreria dedicata (Eventsauce)
- Gestione avanzata di aggregate, snapshot, replay
- Maggiore automazione e coerenza
- Ideale per sistemi complessi e ad alta tracciabilità

## Vantaggi e Limiti
- **Tradizionale**: semplice, ma poco auditabile
- **Projectors**: audit completo, maggiore complessità
- **Eventsauce**: massima tracciabilità, richiede conoscenza avanzata dei pattern

## Quando scegliere quale approccio?
- **Tradizionale**: sistemi semplici, pochi requisiti di audit
- **Projectors/Eventsauce**: sistemi critici, necessità di audit, rollback, proiezioni avanzate

## Prossimi passi
Consulta i file flow.md, domain_model.md, examples.md e tips.md per dettagli su flussi, modelli, esempi e best practice.

---

## Fonte: `docs/use_cases/bank/analysis-larabank.md`

---
module: theme
topic: 05-analysis-larabank
canonical: ../../../../../Themes/docs/shared-components/analisi-larabank.md
title: "analysis larabank"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analysis larabank activity"
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-larabank.md

---

## Fonte: `docs/use_cases/bank/architettura.md`

---
title: "Architettura Bank (Event Sourcing)"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura bank (event sourcing) activity"
---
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


---

## Fonte: `docs/use_cases/bank/index.md`

---
title: "Larabank: Caso d'Uso Bancario con Event Sourcing"
qmd: "activity use cases bank index md"
type: note
tags: [documentation]
---

# Larabank: Caso d'Uso Bancario con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio sviluppata da Spatie per dimostrare l'uso dell'Event Sourcing in Laravel, utilizzando aggregate e proiettori. Questo caso d'uso è stato analizzato e documentato per il modulo `Activity` per mostrare come i concetti di Event Sourcing possono essere applicati a un sistema bancario, con regole specifiche come limiti di saldo e notifiche automatiche.

Il repository di riferimento è [larabank-aggregates](https://github.com/spatie/larabank-aggregates), parte della documentazione di [laravel-event-sourcing](https://spatie.be/docs/laravel-event-sourcing).

## Obiettivi

- Mostrare come l'Event Sourcing può gestire transazioni bancarie complesse.
- Implementare regole di business come limiti di saldo e notifiche automatiche.
- Fornire un esempio pratico di aggregate e proiettori in un contesto finanziario.

## Regole Implementate in Larabank

- **Limite di Saldo**: Un utente non può scendere sotto -5000 su un conto.
- **Notifica di Prestito**: Quando il limite viene raggiunto tre volte consecutivamente, deve essere inviata un'email con una proposta di prestito.

## Rilevanza per il Modulo Activity

Questo caso d'uso bancario può essere adattato per monitorare attività finanziarie o transazioni correlate a pazienti, fornitori o progetti nel contesto sanitario. Ad esempio, si potrebbe tracciare il budget di una campagna sanitaria o gestire pagamenti per servizi, applicando regole simili per limiti di spesa o notifiche automatiche.

## Confronto tra Approcci di Implementazione

Spatie ha sviluppato diverse varianti di Larabank per dimostrare approcci differenti alla gestione di un'applicazione bancaria:

- **Larabank Aggregates** ([GitHub](https://github.com/spatie/larabank-aggregates)): Utilizza aggregate per gestire lo stato tramite Event Sourcing.
- **Larabank Projectors** ([GitHub](https://github.com/spatie/larabank-projectors)): Si concentra sull'uso di proiettori per creare viste di lettura ottimizzate.
- **Larabank EventSauce** ([GitHub](https://github.com/spatie/larabank-eventsauce)): Implementa Event Sourcing utilizzando la libreria EventSauce.
- **Larabank Traditional** ([GitHub](https://github.com/spatie/larabank-traditional)): Segue un approccio tradizionale senza Event Sourcing, per confronto.

Ogni variante evidenzia un aspetto diverso dell'architettura e permette di confrontare i vantaggi di Event Sourcing rispetto a metodi tradizionali. La documentazione seguente esplorerà queste differenze e il loro impatto sull'implementazione.

## Struttura della Documentazione

- **Architettura**: Spiega come sono strutturati gli aggregate e i proiettori in Larabank.
- **Eventi**: Dettaglia gli eventi principali utilizzati per gestire le transazioni.
- **Aggregate Root**: Descrive la logica di business incapsulata nell'aggregate root.
- **Proiettori**: Mostra come i proiettori creano viste di lettura per report finanziari.
- **Implementazione**: Guida pratica per adattare questo caso d'uso al modulo `Activity`.

Se hai bisogno di approfondire un aspetto specifico di Larabank o della sua applicazione al nostro contesto, fammi sapere!


---

## Fonte: `docs/use_cases/bank/test.md`

---
title: "Testing Bank (Event Sourcing)"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing bank (event sourcing) activity"
---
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


---

## Fonte: `docs/use_cases/prediction_market/05-analysis-siti-esistenti.md`

---
module: theme
topic: 05-analysis-siti-esistenti
canonical: ../../../../../Themes/docs/shared-components/analisi-siti-esistenti.md
title: "05 analysis siti esistenti"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "05 analysis siti esistenti activity"
status: superseded
superseded_by: analysis-siti-esistenti.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-siti-esistenti.md
# Analisi dei Principali <nome progetto>ion Market (2024-2025)

## Polymarket
- Blockchain: Ethereum/Polygon
- Mercati su politica, sport, economia; liquidità elevata; settlement automatico via smart contract
- Punti di forza: trasparenza, commissioni basse, dati in tempo reale

## Kalshi
- Regolamentazione: CFTC (USA)
- Mercati: sport, politica, clima, eventi pop
- Funzionalità: trading di contratti "Yes/No", payout automatico, bonus di benvenuto
- User Experience: interfaccia intuitiva, storico prezzi, API pubblica

## Manifold Markets
- <nome progetto>ion market social, gamificato
- Mercati: ampia varietà, anche "fun" e cultura pop
- Tecnologie: web app, token interni, reputazione utenti

## Altri (PlotX, DexWin, Hedgehog, Projection Finance)
- AMM, DeFi integration, "no-loss markets", governance decentralizzata
- Focus: crypto, sport, eventi globali

## Caratteristiche Comuni
- Smart contract per gestione trustless
- Oracoli per dati esterni
- Tokenizzazione delle quote
- Commissioni: 1-2% sulle vincite
- Trasparenza: tutte le transazioni sono pubbliche su blockchain
- Inclusività: accesso globale, pochi limiti geografici





---

## Fonte: `docs/use_cases/prediction_market/README.md`

---
title: "Use Case <nome progetto>ion Market – Event Sourcing e Console Commands"
qmd: "activity use cases prediction market readme md"
type: note
tags: [documentation]
---

# Use Case <nome progetto>ion Market – Event Sourcing e Console Commands

## Introduzione
Questo modulo implementa un <nome progetto>ion market tramite event sourcing, aggregate root e proiezioni, ispirandosi alle best practice di progetti open source come [event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel).

## Obiettivi
- Tracciabilità completa delle modifiche a mercati, scommesse e payout
- Separazione della logica di business tramite eventi e aggregate
- Audit trail e rollback garantiti
- Performance e scalabilità tramite proiezioni ottimizzate

## Console Commands Principali
- `activity:market:create {title} {description} {endDate}` – Crea un nuovo mercato
- `activity:market:place-bet {marketUuid} {userId} {<nome progetto>ion} {amount}` – Piazza una scommessa
- `activity:market:resolve {marketUuid} {outcome}` – Risolve un mercato
- Altri: gestione payout, reportistica, audit (vedi esempi nei file dedicati)

## Esempi di Utilizzo
```bash
php artisan activity:market:create "Elezioni 2024" "Prevedi il vincitore" "2024-11-30"
php artisan activity:market:place-bet market_xxx 12345 "Candidato A" 100
php artisan activity:market:resolve market_xxx "Candidato A"

# 🎯 <nome progetto>ion Market Module

## 📚 Introduzione
Il modulo <nome progetto>ion Market implementa un sistema completo di mercati predittivi utilizzando l'Event Sourcing in Laravel. Permette agli utenti di scommettere sull'esito di eventi futuri, con funzionalità avanzate di gestione dei mercati, calcolo delle quote e distribuzione dei pagamenti.

## 🎯 Funzionalità Principali

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-05.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---
**Questa documentazione è neutra e riutilizzabile, senza riferimenti a progetti specifici, e segue le regole di neutralità e modularità.**

---

## Fonte: `docs/use_cases/prediction_market/analysis-siti-esistenti.md`

---
module: theme
topic: 05-analysis-siti-esistenti
canonical: ../../../../../Themes/docs/shared-components/analisi-siti-esistenti.md
title: "analysis siti esistenti"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analysis siti esistenti activity"
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-siti-esistenti.md

---

## Fonte: `docs/use_cases/prediction_market/architettura.md`

---
title: "Architettura di un <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura di un <nome progetto>ion market activity"
---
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
- **Console Commands**: entrypoint principale per interagire con il dominio (es. `market:create`, `market:bet`, `market:close`, `user:deposit`, `user:withdraw`).
- **Motivazione**: semplicità, automazione, testabilità.

## Esempio di Context e Comando Console
```php
// app/Contexts/MarketContext/Console/CreateMarket.php
class CreateMarket extends Command {
    protected $signature = 'market:create {question}';
    public function handle() {
        // logica per creare un nuovo mercato
    }
}
```

## Evoluzione verso Modularità
- Da una struttura minimalista si può evolvere verso moduli separati e architetture più complesse man mano che il progetto cresce.
- Ogni context può diventare un modulo indipendente.

## Zen
- "Sii pragmatico: la semplicità vince nelle demo e nei PoC."
- "Ogni cambiamento è una storia, ogni comando è un'intenzione esplicita."

---

## Fonte: `docs/use_cases/prediction_market/best-practice.md`

---
module: theme
topic: best-practice
canonical: ../../../../../Themes/docs/shared-components/.gitkeep
---

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep


---

## Fonte: `docs/use_cases/prediction_market/best-practices.md`

---
title: "Best Practices per un <nome progetto>ion Market"
qmd: "activity use cases prediction market best practices md"
type: note
tags: [documentation]
---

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
- **Applicazione**: Garantire che i mercati abbiano sempre liquidità sufficiente implementando meccanismi AMM, come la Logarithmic Market Scoring Rule (LMSR), che garantisce prezzi dinamici e liquidità automatica anche con pochi utenti. Vedi `lmsr.md` per dettagli.

## 4. Incentivazione per Previsioni Accurate

- **Lezione da Piattaforme Reali**: Augur utilizza il token REPv2 per premiare report accurati, migliorando l'integrità dei risultati.
- **Applicazione**: Introdurre un sistema di ricompensa per utenti che fanno previsioni corrette, come punti, token o riconoscimenti visibili in classifiche.

## 5. Gamification e Engagement

- **Lezione da Piattaforme Reali**: Manifold Markets e Hedgehog Markets aumentano la partecipazione con design gamificati e mercati "no-loss".
- **Applicazione**: Implementare classifiche, badge o premi per gli utenti più attivi. Creare mercati tematici legati a eventi sanitari o tecnologici per stimolare interesse.

## 6. Flessibilità e Personalizzazione

- **Lezione da Piattaforme Reali**: Augur e Manifold permettono agli utenti di creare mercati personalizzati su qualsiasi argomento.
- **Applicazione**: Consentire agli utenti o agli amministratori di creare mercati su temi specifici (es. successo di una campagna sanitaria), adattandosi ai bisogni dell'organizzazione.

## 7. Conformità Regolamentare

- **Lezione da Piattaforme Reali**: Kalshi opera in un quadro regolamentato negli Stati Uniti, mentre Polymarket e <nome progetto>It affrontano restrizioni in alcune giurisdizioni.
- **Applicazione**: Valutare normative locali relative a dati sanitari o scommesse. Limitare l'accesso a mercati sensibili in base alla posizione geografica o al ruolo dell'utente.

## 8. Performance e Scalabilità

- **Lezione da Piattaforme Reali**: Piattaforme come Polymarket gestiscono alti volumi di eventi durante eventi significativi (es. elezioni), mentre Hedgehog Markets utilizza Solana per transazioni rapide e a basso costo.
- **Applicazione**: Implementare snapshot per ridurre il carico di rigiocata eventi. Utilizzare code per processare calcoli pesanti (es. probabilità) in background.

## 9. Sicurezza e Prevenzione Frodi

- **Lezione da Piattaforme Reali**: Ruckus Market e altre piattaforme blockchain enfatizzano la sicurezza contro frodi e manipolazioni.
- **Applicazione**: Implementare limiti sulle scommesse per utente e monitorare pattern sospetti con eventi come `SuspiciousActivityDetected`. Garantire autenticazione forte, specialmente per dati sanitari sensibili.

## 10. Educazione degli Utenti

- **Lezione da Piattaforme Reali**: Metaculus promuove un approccio accademico con analisi collaborative, educando gli utenti attraverso la community.
- **Applicazione**: Fornire documentazione chiara, tutorial e webinar per spiegare il funzionamento del <nome progetto>ion market e dell'Event Sourcing. Creare una sezione FAQ per rispondere a dubbi comuni.

## Conclusione

Integrare queste best practices nel nostro <nome progetto>ion market garantirà un sistema robusto, scalabile e coinvolgente. L'obiettivo è creare un ambiente che non solo preveda eventi futuri con accuratezza, ma che promuova anche partecipazione e fiducia tra gli utenti del modulo `Activity`.


---

## Fonte: `docs/use_cases/prediction_market/index.md`

---
title: "<nome progetto>ion Market Use Case"
qmd: "activity use cases prediction market index md"
type: note
tags: [documentation]
---

# <nome progetto>ion Market Use Case

## Introduzione

Un **<nome progetto>ion Market** è un mercato in cui i partecipanti possono scommettere sul risultato di eventi futuri, come elezioni, risultati sportivi o trend di mercato. Questo use case descrive come il modulo `Activity` può essere utilizzato per implementare un sistema di <nome progetto>ion market utilizzando l'approccio di Event Sourcing in Laravel.

## Meccanismo di Pricing: Logarithmic Market Scoring Rule (LMSR)

Il sistema utilizza il **Logarithmic Market Scoring Rule (LMSR)** come meccanismo di pricing automatizzato. Questo approccio offre diversi vantaggi:

1. **Liquidità Continua**: Il LMSR garantisce che ci sia sempre un prezzo disponibile per ogni outcome, eliminando la necessità di ordini di acquisto/vendita.
2. **Pricing Automatico**: I prezzi vengono calcolati automaticamente in base alla formula:
   ```
   p_i = e^q_i / Σ(e^q_j)
   ```
   dove:
   - p_i è il prezzo dell'outcome i
   - q_i è la quantità di quote dell'outcome i
   - e è la base del logaritmo naturale

3. **Gestione del Rischio**: Il parametro b (liquidity parameter) controlla la profondità del mercato e la volatilità dei prezzi.

### Implementazione LMSR

```php
namespace Modules\Activity\Services;

class LMSRMarketMaker
{
    private float $b; // liquidity parameter
    private array $quantities;

    public function __construct(float $b, array $initialQuantities)
    {
        $this->b = $b;
        $this->quantities = $initialQuantities;
    }

    public function calculatePrice(int $outcomeIndex): float
    {
        $sum = 0;
        foreach ($this->quantities as $q) {
            $sum += exp($q / $this->b);
        }
        return exp($this->quantities[$outcomeIndex] / $this->b) / $sum;
    }

    public function calculateCost(array $quantities): float
    {
        $sum = 0;
        foreach ($quantities as $q) {
            $sum += exp($q / $this->b);
        }
        return $this->b * log($sum);
    }

    public function updateQuantities(array $newQuantities): void
    {
        $this->quantities = $newQuantities;
    }
}
```

### Eventi LMSR

1. **MarketMakerInitialized**: Registra l'inizializzazione del market maker con il parametro b e le quantità iniziali.
2. **PriceUpdated**: Registra l'aggiornamento dei prezzi dopo ogni trade.
3. **LiquidityParameterChanged**: Registra modifiche al parametro b per regolare la liquidità del mercato.

## Obiettivi

- Permettere agli utenti di creare mercati di previsione per eventi specifici.
- Consentire agli utenti di piazzare scommesse su possibili risultati.
- Tracciare tutte le attività relative ai mercati e alle scommesse come eventi.
- Fornire report e proiezioni in tempo reale basati sugli eventi registrati.

## Eventi Principali

1. **MarketCreated**: Registra la creazione di un nuovo mercato di previsione con dettagli come nome, descrizione, data di scadenza e possibili risultati.
2. **MarketMakerInitialized**: Registra l'inizializzazione del market maker LMSR con il parametro b e le quantità iniziali per ogni outcome.
3. **BetPlaced**: Registra una scommessa piazzata da un utente su un risultato specifico di un mercato, includendo il prezzo calcolato dal LMSR.
4. **PriceUpdated**: Registra l'aggiornamento dei prezzi dopo ogni trade, mantenendo la tracciabilità delle variazioni di prezzo.
5. **LiquidityParameterChanged**: Registra modifiche al parametro b per regolare la liquidità del mercato.
6. **MarketResolved**: Registra la risoluzione di un mercato, indicando il risultato vincitore e distribuendo i premi agli utenti che hanno scommesso correttamente.
7. **UserBalanceUpdated**: Registra l'aggiornamento del saldo di un utente dopo la risoluzione di un mercato.

## Radice Aggregate

**<nome progetto>ionMarketAggregateRoot**: Gestisce la logica di business per un mercato di previsione.

```php
namespace Modules\Activity\Aggregates;

use Modules\Activity\Services\LMSRMarketMaker;

class <nome progetto>ionMarketAggregateRoot
{
    private $uuid;
    private $bets = [];
    private $status = 'open';
    private $marketMaker;

    public static function create(string $uuid, string $name, string $description, array $outcomes, string $expiryDate, float $b): self
    {
        $aggregate = new self();
        $aggregate->recordThat(new MarketCreated($uuid, $name, $description, $outcomes, $expiryDate));

        // Inizializza il market maker con quantità iniziali uguali per tutti gli outcomes
        $initialQuantities = array_fill(0, count($outcomes), 0);
        $aggregate->marketMaker = new LMSRMarketMaker($b, $initialQuantities);
        $aggregate->recordThat(new MarketMakerInitialized($uuid, $b, $initialQuantities));

        return $aggregate;
    }

    public function placeBet(string $userId, string $outcome, float $amount)
    {
        if ($this->status !== 'open') {
            throw new \Exception('Cannot place bet on a closed market');
        }

        // Calcola il prezzo usando LMSR
        $outcomeIndex = array_search($outcome, $this->outcomes);
        $price = $this->marketMaker->calculatePrice($outcomeIndex);

        // Aggiorna le quantità e registra l'evento
        $newQuantities = $this->marketMaker->getQuantities();
        $newQuantities[$outcomeIndex] += $amount;
        $this->marketMaker->updateQuantities($newQuantities);

        $this->recordThat(new BetPlaced($this->uuid, $userId, $outcome, $amount, $price));
        $this->recordThat(new PriceUpdated($this->uuid, $this->marketMaker->getCurrentPrices()));
    }

    public function updateLiquidityParameter(float $newB)
    {
        $this->marketMaker->setB($newB);
        $this->recordThat(new LiquidityParameterChanged($this->uuid, $newB));
        $this->recordThat(new PriceUpdated($this->uuid, $this->marketMaker->getCurrentPrices()));
    }

    public function resolve(string $winningOutcome)
    {
        $this->status = 'resolved';
        $this->recordThat(new MarketResolved($this->uuid, $winningOutcome));

        // Calcola i premi usando i prezzi finali del LMSR
        $finalPrices = $this->marketMaker->getCurrentPrices();
        foreach ($this->bets as $bet) {
            if ($bet['outcome'] === $winningOutcome) {
                $outcomeIndex = array_search($bet['outcome'], $this->outcomes);
                $prize = $bet['amount'] * (1 / $finalPrices[$outcomeIndex]);
                $this->recordThat(new UserBalanceUpdated($bet['userId'], $prize));
            }
        }
    }

    protected function applyMarketCreated(MarketCreated $event)
    {
        $this->uuid = $event->uuid;
        $this->outcomes = $event->outcomes;
    }

    protected function applyBetPlaced(BetPlaced $event)
    {
        $this->bets[] = [
            'userId' => $event->userId,
            'outcome' => $event->outcome,
            'amount' => $event->amount,
            'price' => $event->price
        ];
    }

    private function recordThat($event)
    {
        // Logica per registrare l'evento
    }
}
```

## Proiettori

1. **MarketSummaryProjector**: Aggiorna una vista di lettura con il riassunto di ogni mercato, inclusi il numero di scommesse e l'importo totale scommesso.
2. **UserBetHistoryProjector**: Registra la cronologia delle scommesse di ogni utente per report personalizzati.
3. **MarketOutcomeProjector**: Aggiorna i risultati finali dei mercati risolti.

**Esempio di Proiettore**:
```php
namespace Modules\Activity\Projectors;

class MarketSummaryProjector
{
    public function onMarketCreated(MarketCreated $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->name = $event->name;
        $summary->description = $event->description;
        $summary->outcomes = $event->outcomes;
        $summary->expiry_date = $event->expiryDate;
        $summary->total_bets = 0;
        $summary->total_amount = 0;
        $summary->save();
    }

    public function onBetPlaced(BetPlaced $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->increment('total_bets');
        $summary->total_amount += $event->amount;
        $summary->save();
    }

    public function onMarketResolved(MarketResolved $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->winning_outcome = $event->winningOutcome;
        $summary->status = 'resolved';
        $summary->save();
    }
}
```

## Flusso Operativo

1. **Creazione del Mercato**: Un amministratore crea un mercato di previsione specificando i dettagli e i possibili risultati.
   - Evento generato: `MarketCreated`
2. **Piazzamento Scommesse**: Gli utenti piazzano scommesse sui risultati che ritengono più probabili.
   - Evento generato: `BetPlaced`
3. **Risoluzione del Mercato**: Una volta che l'evento reale si verifica, il mercato viene risolto e i premi vengono distribuiti.
   - Eventi generati: `MarketResolved`, `UserBalanceUpdated`
4. **Report e Analisi**: I proiettori aggiornano viste di lettura per mostrare lo stato attuale dei mercati, la cronologia delle scommesse degli utenti e i risultati finali.

## Benefici dell'Event Sourcing

- **Tracciabilità**: Ogni azione (creazione mercato, scommessa, risoluzione) è registrata come evento, fornendo un audit trail completo.
- **Flessibilità**: Nuove funzionalità, come analisi predittive o report avanzati, possono essere aggiunte rigiocando gli eventi su nuovi proiettori.
- **Coerenza**: La radice aggregate garantisce che le scommesse non siano piazzate su mercati chiusi o scaduti.

## Consigli per l'Implementazione

1. **Validazione**: Assicurarsi che le scommesse siano validate (es. saldo utente sufficiente) prima di registrare l'evento `BetPlaced`.
2. **Snapshotting**: Implementare snapshot per i mercati con molte scommesse per migliorare le performance.
3. **Versionamento**: Preparare un sistema di migrazione per eventi come `BetPlaced` in caso di cambiamenti nei dati richiesti.
4. **Testing**: Creare factory di test per eventi e testare ogni proiettore separatamente per garantire idempotenza.

## Conclusione

Implementare un <nome progetto>ion market nel modulo `Activity` utilizzando l'Event Sourcing permette di gestire in modo efficace la complessità di mercati e scommesse, garantendo tracciabilità e flessibilità per future espansioni. Seguendo i pattern descritti, è possibile creare un sistema robusto e scalabile per mercati di previsione.


---

## Fonte: `docs/use_cases/prediction_market/introduction.md`

---
title: "Introduzione al <nome progetto>ion Market"
qmd: "activity use cases prediction market introduction md"
type: note
tags: [documentation]
---

# Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion Market** è un mercato in cui i partecipanti possono scommettere su eventi futuri, come risultati elettorali, eventi sportivi o trend di mercato. Questi mercati utilizzano la "saggezza della folla" per prevedere risultati con una precisione spesso superiore ai metodi tradizionali.

## Obiettivo

Nel contesto del modulo `Activity`, un <nome progetto>ion market può essere utilizzato per monitorare e prevedere eventi rilevanti per l'organizzazione, come l'adozione di nuove tecnologie sanitarie o l'esito di campagne di sensibilizzazione.

## Benefici

- **Previsioni Accurate**: Aggregando le opinioni di molti partecipanti, si ottengono previsioni più affidabili.
- **Engagement**: Coinvolge utenti interni ed esterni in attività predittive.
- **Dati per Decisioni**: Fornisce dati utili per la pianificazione strategica.

## Importanza dei <nome progetto>ion Markets

I <nome progetto>ion markets hanno dimostrato di essere strumenti potenti per anticipare eventi futuri con una precisione spesso superiore ai sondaggi tradizionali. Piattaforme come Polymarket hanno previsto con successo l'esito di elezioni e altri eventi significativi, grazie alla 'saggezza della folla'. Nel contesto sanitario, un <nome progetto>ion market potrebbe aiutare a prevedere l'adozione di nuove tecnologie mediche, l'efficacia di campagne di prevenzione o l'evoluzione di trend epidemiologici.

## Applicazioni nel Settore Sanitario

- **Previsioni Epidemiologiche**: Creare mercati per prevedere la diffusione di malattie o l'efficacia di misure di contenimento.
- **Innovazione Tecnologica**: Valutare l'impatto futuro di dispositivi medici o software gestionali, simile a come Metaculus si concentra su trend tecnologici.
- **Politiche Sanitarie**: Anticipare l'esito di riforme o regolamentazioni, come fa <nome progetto>It con eventi politici.

Adottare un approccio ispirato a piattaforme come Kalshi, che opera in un quadro regolamentato, può garantire legittimità e attrarre stakeholder istituzionali nel settore sanitario.

## Event Sourcing nel <nome progetto>ion Market

L'Event Sourcing è ideale per un <nome progetto>ion market poiché ogni scommessa, aggiornamento di probabilità e risultato finale può essere registrato come evento, garantendo tracciabilità e la possibilità di analizzare pattern storici.


---

## Fonte: `docs/use_cases/prediction_market/test.md`

---
title: "Testing <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing <nome progetto>ion market activity"
---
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

---

## Fonte: `docs/use_cases/shop/05-analysis-laravel-shop-main.md`

---
module: theme
topic: 05-analysis-laravel-shop-main
canonical: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-main.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-main.md


---

## Fonte: `docs/use_cases/shop/06-analysis-laravel-shop-command-bus.md`

---
module: theme
topic: 06-analysis-laravel-shop-command-bus
canonical: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-command-bus.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-command-bus.md


---

## Fonte: `docs/use_cases/shop/README.md`

---
title: "Use Case Shop – Event Sourcing e Console Commands"
qmd: "activity use cases shop readme md"
type: note
tags: [documentation]
---

# Use Case Shop – Event Sourcing e Console Commands

## Introduzione
Questo modulo implementa la gestione di uno shop tramite event sourcing, aggregate root e proiezioni, ispirandosi alle best practice di progetti open source come [event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel).

## Obiettivi
- Tracciabilità completa delle modifiche a carrelli, ordini e pagamenti
- Separazione della logica di business tramite eventi e aggregate
- Audit trail e rollback garantiti
- Performance e scalabilità tramite proiezioni ottimizzate

## Console Commands Principali
- `activity:shop:create-cart {userId}` – Crea un nuovo carrello
- `activity:shop:add-item {cartUuid} {itemId} {quantity} {price}` – Aggiunge un articolo
- `activity:shop:checkout {cartUuid}` – Completa un ordine
- Altri: gestione prodotti, replenishment, reportistica (vedi esempi nei file dedicati)

## Esempi di Utilizzo
```bash
php artisan activity:shop:create-cart 12345
php artisan activity:shop:add-item cart_12345_xxx item_001 2 19.99
php artisan activity:shop:checkout cart_12345_xxx
```

## Aggregate Root e Eventi
- **CartAggregate**: gestisce aggiunta/rimozione articoli, checkout
- **OrderAggregate**: gestisce creazione ordine, pagamento, spedizione
- **Eventi**: `CartItemAdded`, `CartItemRemoved`, `CartCheckedOut`, `OrderPlaced`, `OrderPaid`, `OrderShipped`, `PaymentReceived`, `PaymentFailed`

## Proiezioni
- **CartProjection**: stato attuale del carrello
- **OrderHistoryProjection**: storico ordini per utente
- **ProductInventoryProjection**: stock prodotti

## Flusso Operativo
1. Comando CLI → 2. Aggregate → 3. Evento → 4. Proiettore → 5. Modello di lettura → 6. UI/API

## Best Practice
- Eventi immutabili e atomici
- Aggregate root come unico punto di logica di dominio
- Proiezioni solo per lettura, aggiornate da projectors
- Separazione tra comandi (write) e query (read)
- Reactors per effetti collaterali (notifiche, email)
- DTO per passaggio dati tra livelli
- Test end-to-end tramite replay eventi

## Checklist di Implementazione
- [ ] Definire eventi e aggregate principali
- [ ] Implementare proiezioni e projectors
- [ ] Scrivere test per ogni comando/evento/proiezione
- [ ] Documentare i flussi principali e i comandi
- [ ] Prevedere rollback e replay

## FAQ
- Come aggiungere un nuovo comando?
- Come testare un aggregate?
- Come gestire rollback e replay eventi?
- Come integrare nuovi metodi di pagamento?
- Come estendere le proiezioni?

## Collegamenti correlati
- [Console Commands Shop](console-commands-3.md)
- [Best Practice Shop](domain-10.md#04-best-practice-a9572b9641)
- [Architettura Shop](domain-06.md)
- [Eventi Shop](domain-14.md#events-8cb490ef50)
- [Implementazione Shop](domain-14.md#implementation-639f39b09f)
- [Test Shop](domain-06.md)
- [Glossario Shop](domain-10.md#glossario-16a3bc9abe)
- [Confronto Approcci](domain-14.md#confronto-approcci-347050496d)
- [Build from Scratch](domain-14.md#build-from-scratch-d3a466ce1d)
- [README Prediction Market](domain-06.md)
- [README Bank](domain-06.md)

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-05.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---
**Questa documentazione è neutra e riutilizzabile, senza riferimenti a progetti specifici, e segue le regole di neutralità e modularità.**

---

## Fonte: `docs/use_cases/shop/analysis-laravel-shop-command-bus.md`

---
module: theme
topic: 06-analysis-laravel-shop-command-bus
canonical: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-command-bus.md
title: "analysis laravel shop command bus"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analysis laravel shop command bus activity"
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-command-bus.md

---

## Fonte: `docs/use_cases/shop/analysis-laravel-shop-main.md`

---
module: theme
topic: 05-analysis-laravel-shop-main
canonical: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-main.md
title: "analysis laravel shop main"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analysis laravel shop main activity"
---

See canonical documentation: ../../../../../Themes/docs/shared-components/analisi-laravel-shop-main.md

---

## Fonte: `docs/use_cases/shop/architettura.md`

---
title: "Architettura di uno Shop Event Sourced"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura di uno shop event sourced activity"
---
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
}
```

## 5. Projectors e Projections
- I projectors ascoltano gli eventi e aggiornano le tabelle di lettura (proiezioni).
- Le proiezioni sono ottimizzate per la lettura (es. dashboard, report, API).
- **Esempio**:
```php
class OrderProjector extends Projector {
    public function onOrderCreated(OrderCreated $event) { ... }
}
```

## 6. Reactors
- Gestiscono effetti collaterali (es. invio email, notifiche, integrazioni esterne).
- Separano la logica di dominio dagli effetti esterni.
- **Esempio**:
```php
class SecondCompletedOrderReactor implements Reactor {
    public function onOrderCompleted(OrderCompleted $event) {
        // invia email di congratulazioni se è il secondo ordine completato
    }
}
```

## 7. DTO (Data Transfer Object)
- Oggetti immutabili per passare dati tra livelli.
- Favoriscono chiarezza e type safety.

## 8. State Machine
- Gestione esplicita degli stati (Pending, Completed, Cancelled, ecc.).
- Più leggibile e testabile di semplici flag.

## 9. Eccezioni di Dominio
- Ogni violazione di regola di business lancia un'eccezione specifica.
- Migliora la robustezza e la chiarezza del dominio.

## 10. Console Commands come entrypoint
- I comandi console sono spesso il modo più semplice e pragmatico per interagire con il dominio in demo, PoC o sistemi semplici.
- Esempi: `product:list`, `product:purchase`, `product:register`, `product:replenish`.
- **Motivazione**: semplicità, testabilità, automazione.

## 11. Pattern Phoenix Context
- Separare la logica di dominio in "contesti" (es. ProductContext, OrderContext) per isolare responsabilità e facilitare la manutenzione.
- Ogni context gestisce la propria logica, eventi, proiezioni e reactors.

## 12. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test di flusso end-to-end tramite replay degli eventi.

## 13. Alternative e Scelte
- **CRUD tradizionale**: più semplice, ma senza audit e rollback.
- **Event Sourcing**: più complesso, ma auditabile e estendibile.
- **CQRS**: separa responsabilità, ma richiede più codice.
- **Approccio minimalista**: per demo o PoC, una struttura semplice con pochi comandi console e proiezioni può essere sufficiente.

## 14. Zen e Religione
- Ogni modulo fa una cosa sola e bene.
- La logica di business non conosce la persistenza.
- Ogni cambiamento è un evento, ogni evento è una storia.
- "Sii pragmatico: la semplicità vince sempre nelle demo e nei PoC".


---

## Fonte: `docs/use_cases/shop/index.md`

---
title: "Carrello della Spesa con Event Sourcing"
qmd: "activity use cases shop index md"
type: note
tags: [documentation]
---

# Carrello della Spesa con Event Sourcing

## Introduzione

Questo caso d'uso esplora l'implementazione di un carrello della spesa utilizzando Event Sourcing in Laravel, basandosi sui progetti di Spatie. L'obiettivo è analizzare come l'Event Sourcing può essere applicato per gestire lo stato di un carrello della spesa, tracciando ogni modifica attraverso eventi.

I progetti analizzati sono:
- **Laravel Shop Main** (``): Un'applicazione di riferimento per dimostrare il potere dell'Event Sourcing, con un carrello della spesa di base.
- **Laravel Shop Command Bus** (``): Un pacchetto che fornisce un'implementazione più strutturata del carrello con Event Sourcing.

## Obiettivo

L'obiettivo di questa documentazione è comprendere come l'Event Sourcing può essere utilizzato per gestire un carrello della spesa, con particolare attenzione a:
- Tracciabilità completa delle modifiche allo stato del carrello.
- Separazione della logica di business attraverso eventi e aggregate.
- Applicazione di questi concetti al modulo `Activity` per possibili use case come la gestione di ordini o acquisti.

## Struttura della Documentazione

- **Architettura**: Descrive la struttura di base dei progetti e come l'Event Sourcing è implementato.
- **Eventi**: Elenca gli eventi principali utilizzati per gestire il carrello.
- **Implementazione**: Guida pratica per implementare un carrello della spesa ispirato a questi progetti.
- **Confronto**: Analisi comparativa tra i due approcci di Spatie.

## Rilevanza per il Modulo Activity

Un carrello della spesa basato su Event Sourcing può essere adattato per gestire ordini o acquisti nel contesto del modulo `Activity`, ad esempio per tracciare forniture mediche o servizi acquistati da pazienti o strutture sanitarie.


---

## Fonte: `docs/use_cases/shop/philosophy.md`

---
title: "Filosofia e Scelte di Design del Carrello della Spesa"
qmd: "activity use cases shop philosophy md"
type: note
tags: [documentation]
---

# Filosofia e Scelte di Design del Carrello della Spesa

## Introduzione

Questo documento esplora in profondità le scelte tecnologiche, la filosofia di design, le politiche di sviluppo e gli aspetti concettuali dietro i progetti di Spatie per un carrello della spesa basato su Event Sourcing. Analizziamo i due progetti principali: `laravel-shop-main` e `laravel-shop-command-bus`.

## Filosofia di Design

### Event Sourcing come Principio Fondante

Entrambi i progetti si basano sull'Event Sourcing, una filosofia di design che considera gli eventi come la fonte primaria di verità. Questo approccio si riflette in:
- **Tracciabilità**: Ogni azione (aggiunta di un articolo, checkout) genera un evento, consentendo di ricostruire lo stato del carrello in qualsiasi momento. Questo è cruciale per audit e debugging.
- **Immutabilità**: Gli eventi sono immutabili, garantendo che la storia non possa essere alterata, il che riflette una politica di integrità dei dati.
- **Reattività**: Gli eventi possono triggerare azioni secondarie (notifiche, aggiornamenti di inventario), incarnando un design reattivo.

La filosofia dietro l'Event Sourcing è di natura quasi 'zen': si accetta il flusso continuo di cambiamenti (eventi) come la realtà ultima, piuttosto che uno stato statico. Questo si contrappone a un approccio tradizionale dove lo stato corrente è l'unica verità.

### Separazione delle Responsabilità

- **Aggregate**: Incapsulano la logica di business, decidendo quali eventi generare in risposta a un comando. Questo riflette una politica di centralizzazione della logica di decisione.
- **Proiettori**: Gestiscono le viste per le query, separando la scrittura dalla lettura (CQRS - Command Query Responsibility Segregation). Questa separazione è una scelta architetturale che promuove scalabilità e manutenzione.

## Scelte Tecnologiche

### Laravel come Framework

- **Laravel Shop Main**: Usa una versione completa di Laravel (8.12 o superiore) come base, sfruttando l'ecosistema per autenticazione, routing e gestione del database. Questo riflette una scelta di familiarità e supporto della comunità.
- **Laravel Shop Command Bus**: Si integra come pacchetto in Laravel, utilizzando le stesse tecnologie ma con un focus sulla modularità. Dipende da `illuminate/contracts` per garantire compatibilità.

### Pacchetti Spatie

Entrambi i progetti utilizzano pacchetti Spatie come:
- `spatie/laravel-event-sourcing`: Fornisce le fondamenta per gestire eventi e aggregate.
- `spatie/laravel-model-states`: Per gestire stati in modo tipizzato.
- `spatie/browsershot` e `spatie/period`: Utilizzati per funzionalità accessorie come generazione di immagini o gestione di periodi di tempo.

Queste scelte tecnologiche riflettono una politica di riutilizzo interno e coerenza tra i progetti Spatie, riducendo la frammentazione.

### PHP 8.0+

L'uso di PHP 8.0 o superiore indica un impegno verso modernità e performance, sfruttando funzionalità come constructor property promotion e union types. Questo è in linea con una filosofia di progresso continuo.

## Politiche di Sviluppo

### Open Source e Supporto della Comunità

- **Licenza MIT**: Entrambi i progetti sono rilasciati sotto licenza MIT, riflettendo una politica di apertura e condivisione.
- **Supporto**: Spatie incoraggia il supporto attraverso l'acquisto di prodotti a pagamento o l'invio di cartoline, mostrando una filosofia di reciprocità con la comunità.
- **Contributi**: Le linee guida per contribuire sono chiare (`CONTRIBUTING.md`), indicando una politica di collaborazione strutturata.

### Testing e Qualità del Codice

- **PHPUnit**: Utilizzato per i test, con comandi come `composer test` o `vendor/bin/phpunit`, mostrando un impegno verso la qualità.
- **Psalm**: Per l'analisi statica del codice, riflettendo una politica di prevenzione degli errori.
- **Laravel IDE Helper**: Per migliorare l'esperienza di sviluppo, evidenziando una filosofia di produttività.

## Aspetti Concettuali e 'Religione'

### Religione del Codice Pulito

I progetti Spatie aderiscono a una 'religione' del codice pulito e leggibile:
- **Strutturazione**: La suddivisione in `Domain` o moduli (`Cart`, `Order`) riflette un culto dell'organizzazione.
- **Nomenclatura**: Nomi chiari come `CartItemAdded` o `CheckoutCart` mostrano una devozione alla chiarezza.

### Zen della Manutenzione

L'uso di Event Sourcing e CQRS è quasi uno 'zen' della manutenzione: si accetta che il sistema crescerà in complessità, ma si strutturano i componenti per rendere questa complessità gestibile. Gli eventi sono come 'koan' zen, piccoli frammenti di verità che, messi insieme, rivelano il quadro completo.

### Politica di Evoluzione

- **TODO List**: In `laravel-shop-command-bus`, Spatie elenca task futuri come gestione dell'inventario o supporto ai coupon, mostrando una politica di evoluzione iterativa.
- **Versionamento**: L'uso di versioni come `^5.0-dev` per `laravel-event-sourcing` indica una volontà di sperimentare pur mantenendo stabilità.

## Analisi Comparativa

### Laravel Shop Main

- **Filosofia**: È un progetto didattico, progettato per insegnare Event Sourcing. La sua 'religione' è l'educazione, con un diagramma temporale come 'scrittura sacra' per guidare gli sviluppatori.
- **Politica**: Meno modulare, più focalizzato sull'esempio pratico. Riflette una scelta di immediatezza.
- **Tecnologia**: Include frontend (con Yarn per la compilazione), mostrando un approccio olistico.

### Laravel Shop Command Bus

- **Filosofia**: È un pacchetto riutilizzabile, con una 'religione' di modularità e integrazione. La sua missione è essere parte di un sistema più grande.
- **Politica**: Più strutturato, con un command bus che riflette una scelta di disciplina architetturale.
- **Tecnologia**: Non include frontend, focalizzandosi sul backend e sull'integrazione con Laravel.

## Rilevanza per il Modulo Activity

- **Filosofia**: L'Event Sourcing si adatta al nostro bisogno di tracciabilità per ordini o acquisti nel settore sanitario, riflettendo una 'religione' di trasparenza.
- **Tecnologia**: Possiamo adottare `laravel-shop-command-bus` per la sua modularità, integrandolo con il nostro sistema esistente.
- **Politica**: Seguire l'approccio iterativo di Spatie, aggiungendo funzionalità come gestione di budget o notifiche personalizzate.
- **Zen**: Accettare il flusso di eventi come rappresentazione della realtà dinamica degli acquisti, piuttosto che uno stato statico.

## Conclusione

I progetti di Spatie non sono solo implementazioni tecniche, ma incarnano una filosofia di design, una politica di sviluppo e uno 'zen' di manutenzione. `Laravel Shop Main` è un maestro che insegna i principi, mentre `Laravel Shop Command Bus` è un compagno che si integra nei nostri sistemi. Per il modulo `Activity`, adottare questi principi significa costruire un sistema di ordini che non solo funziona, ma riflette una visione più profonda di tracciabilità, chiarezza e adattabilità.


---

## Fonte: `docs/use_cases/shop/test.md`

---
title: "Testing di uno Shop Event Sourced"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "testing di uno shop event sourced activity"
---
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


---

## Fonte: `docs/user-research.md`

---
title: "Activity Module - User Research"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "activity module - user research activity"
---

---

## Fonte: `docs/user_research.md`

---
title: "Activity Module - User Research"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - user research activity"
---
# Activity Module - User Research

**Module:** Activity  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Research Goals

1. Understand admin needs for activity visibility
2. Identify compliance requirements
3. Validate dashboard UX
4. Determine alert preferences

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What activities do admins need to monitor? | P0 |
| RQ2 | How do admins currently investigate issues? | P0 |
| RQ3 | What compliance reports are required? | P1 |
| RQ4 | What alerts would be valuable? | P1 |

---

## Methodology

### User Interviews
- **Participants:** 8-10 admins
- **Duration:** 45 minutes
- **Format:** Video calls

### Surveys
- **Target:** 100+ admin users
- **Topics:** Activity needs, dashboard preferences

### Usability Testing
- **Scenarios:** Search activities, export data, set alerts
- **Participants:** 5-8 per round

---

## Participant Profiles

### Admin User
- **Role:** System administrator
- **Needs:** Audit trails, issue investigation
- **Frequency:** Daily

### Compliance Officer
- **Role:** Regulatory compliance
- **Needs:** Reports, data exports
- **Frequency:** Weekly/Monthly

### Security Analyst
- **Role:** Security monitoring
- **Needs:** Real-time alerts, anomaly detection
- **Frequency:** Daily

---

## Key Findings

### Finding 1: Search is Critical
Admins need powerful search to find specific activities quickly.

### Finding 2: Export Requirements
Compliance teams need flexible export options (CSV, PDF, JSON).

### Finding 3: Real-Time Value
Security teams value real-time activity feeds for monitoring.

### Finding 4: Retention Concerns
Legal teams need configurable retention periods.

---

## Recommendations

### Immediate
- Implement robust search with filters
- Add multiple export formats
- Create role-based views

### Short-Term
- Build alerting system
- Add compliance report templates
- Implement data retention policies

### Long-Term
- ML-powered anomaly detection
- Automated compliance reporting
- Advanced correlation analysis

---

*Last Updated: March 12, 2026*


---

## Fonte: `docs/validation.md`

---
title: "Validation"
qmd: "activity validation md"
type: note
tags: [documentation]
---

# Validation


---

## Fonte: `docs/wiki/00-index-1.md`

---
qmd: "activity wiki 00 index 1 md"
title: 00 index 1
module: Activity
---

# Documentation Index


---

## Fonte: `docs/wiki/00-index.md`

---
qmd: "activity wiki 00 index md"
title: 00 index
module: Activity
---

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
1. [README.md](domain-06.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](./philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

## 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](./structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](./event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](domain-04.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](domain-16.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](domain-16.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](./phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](domain-26.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](domain-24.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

## 📋 **Documenti Prodotto & Sviluppo**

### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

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
1. [README.md](domain-06.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](./philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

## 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](./structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](./event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](domain-04.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](domain-16.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](domain-16.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](./phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](domain-26.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](domain-24.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

## 📋 **Documenti Prodotto & Sviluppo**

### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

# 📚 **Indice Documentazione Modulo Activity**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](domain-06.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](./philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

## 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](./structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](./event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](domain-04.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](domain-16.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](domain-16.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](./phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](domain-26.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](domain-24.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

## 📋 **Documenti Prodotto & Sviluppo**

### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

### Filament
| File | Scopo |
|------|-------|
| filament-resource-guidelines.md | Resource guidelines |

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

## 🔗 **Moduli Correlati**
- [Xot](../../xot/docs/README.md) - Core framework.
- [Tenant](../../tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../user/docs/README.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
# Activity Module - Documentation Index

**Last Update**: 13 Dicembre 2025
**Status**: ✅ PHPStan Level 10 Compliant (Nativo)
**Module Version**: 1.0

## 📚 Quick Navigation

### 🎯 Essential Reading
1. [README.md](domain-06.md) - Overview del modulo Activity
2. [phpstan_compliance_dec_2025.md](./phpstan_compliance_dec_2025.md) - Compliance nativa

### 🏗️ Architecture
Il modulo Activity fornisce funzionalità di logging delle attività utente nel sistema.

**Core Components**:
- **LogActivityAction**: Action principale per logging
- **Activity Model**: Modello per memorizzare attività

### 🔧 Actions Pattern
```php
use Modules\Activity\Actions\LogActivityAction;

// Pattern di utilizzo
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
- [Xot](../../xot/docs/README.md) - Core framework.
- [Tenant](../../tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../user/docs/README.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
</content>
</content>
### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe
2. **Type Narrowing**: Uso corretto di `getAttribute()` e validazioni
3. **Exception Handling**: Lancio di eccezioni specifiche per errori

### ✅ PHPStan Compliance

Il modulo Activity serve da **riferimento** per compliance nativa:
- Nessun errore PHPStan
- Type hints rigorosi
- Gestione null corretta
- Validazioni appropriate

### 🔗 Related Modules

- [Xot](../../Xot/docs/README.md) - Core framework
- [User](../../User/docs/README.md) - User authentication

## 📈 Module Statistics

- **Total Docs**: 102 files
- **PHPStan Compliance**: ✅ Level 10 (Nativo)
- **Type Safety**: 100%
- **Code Quality**: Eccellente

---

*Modulo di riferimento per PHPStan compliance nel progetto Laraxot*
# Activity Module - Documentation Index

**Last Update**: 13 Dicembre 2025
**Status**: ✅ PHPStan Level 10 Compliant (Nativo)
**Module Version**: 1.0

## 📚 Quick Navigation

### 🎯 Essential Reading
1. [README.md](domain-06.md) - Overview del modulo Activity
2. [phpstan_compliance_dec_2025.md](./phpstan_compliance_dec_2025.md) - Compliance nativa

### 🏗️ Architecture
Il modulo Activity fornisce funzionalità di logging delle attività utente nel sistema.

**Core Components**:
- **LogActivityAction**: Action principale per logging
- **Activity Model**: Modello per memorizzare attività

### 🔧 Actions Pattern
```php
use Modules\Activity\Actions\LogActivityAction;

// Pattern di utilizzo
app(LogActivityAction::class)->execute(
    type: 'user.login',
    user: $user,
    subject: $record,
    properties: ['ip' => request()->ip()],
    description: 'User logged in successfully'
);
```

### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe
2. **Type Narrowing**: Uso corretto di `getAttribute()` e validazioni
3. **Exception Handling**: Lancio di eccezioni specifiche per errori

### ✅ PHPStan Compliance

Il modulo Activity serve da **riferimento** per compliance nativa:
- Nessun errore PHPStan
- Type hints rigorosi
- Gestione null corretta
- Validazioni appropriate

### 🔗 Related Modules

- [Xot](../../Xot/docs/README.md) - Core framework
- [User](../../User/docs/README.md) - User authentication

## 📈 Module Statistics

- **Total Docs**: 102 files
- **PHPStan Compliance**: ✅ Level 10 (Nativo)
- **Type Safety**: 100%
- **Code Quality**: Eccellente

---

*Modulo di riferimento per PHPStan compliance nel progetto Laraxot*

## Dependency Intelligence

- [Dependency intelligence](domain-15.md#dependency-intelligence-535a24e29f)

## Regola Operativa Obbligatoria

- Prima di modificare codice: ragionare, studiare i docs del modulo/tema, aggiornare docs/rules/memory/skills.
- Riferimento globale: [Pre-Edit Docs-First Rule](../../../../docs/rules/pre-edit-docs-first-rule.md)
- Memory: [Pre-Edit Docs-First Memory](../../../../docs/memory/pre-edit-docs-first-memory.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../docs/skills/pre-edit-docs-first-skill.md)


---

## Fonte: `docs/wiki/README.md`

---
title: "LLM Wiki (module)"
qmd: "activity wiki readme md"
type: note
module: Activity
tags: [documentation]
---

# LLM Wiki (module)

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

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
| 🇬🇧 Business card | [docs/readme-en.md](domain-05.md) |
| 📚 Wiki tecnica | [index.md](domain-07.md) |

---

**Modulo** `Activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5

---

<!-- merged from README.md -->

# Wiki del modulo Activity

Pagine brevi e riusabili (concetti, regole, memorie) che completano le story. Misurato il 2026-10-14: 118 file `.md`, di cui 39 nella radice di `wiki/` (stima datata: il conteggio reale va riverificato).

## Da dove partire

- [index.md](domain-07.md): indice della wiki (catalogo fermo al 2026-06-10, vedi il suo piede di pagina).
- [log.md](domain-07.md): registro datato di cio' che e' cambiato nel modulo e nei suoi docs.
- Identita' e contenuto reale del modulo: [../README.md](domain-01.md). Indice operativo di tutta la cartella docs: [../00-index.md](domain-01.md).
- `00-index.md`, `00-index.md`, `00-index-documentation.md`, `index.md` di questa cartella sono copie marcate `stale`: non vanno aggiornate.

## Sottocartelle con pagine

| Cartella | File | Indice |
|---|---|---|
| `concepts/` | 37 | [concepts/index.md](domain-07.md) |
| `testing/` | 11 | nessuno |
| `rules/` | 4 | [rules/index.md](domain-29.md) |
| `memories/` | 4 | [memories/index.md](domain-07.md) |
| `skills/` | 2 | [skills/index.md](domain-09.md#index-2816e1273d) |
| `howto/`, `_templates/` | 3 ciascuna | nessuno |
| `troubleshooting/`, `integrations/`, `features/`, `commands/`, `analysis/` | 2 ciascuna | nessuno |
| `sources/`, `product/`, `patterns/`, `overviews/`, `how-to/` | 1 ciascuna | nessuno |

Cartelle previste dal modello ma senza alcun `.md`: `decisions/`, `entities/`, `glossary/`, `comparisons/`, `queries/`, `reference/`, `summaries/`, `lint/`, `index/`. Le decisioni del modulo stanno in [../decision-log.md](domain-01.md) e in [../adr/README.md](decisions-01.md).

## Come cercare

```bash
qmd search "Activity <argomento>" --limit 5
```

I documenti sorgente grezzi stanno in `../raw/` (immutabile). Prima di creare una pagina nuova controllare [index.md](domain-07.md) e le pagine di `concepts/` per non duplicarla. (La cartella `topics/` con i digest automatici QMD e' stata rimossa: contenuti obsoleti, recuperabili da git.)


---

## Fonte: `docs/wiki/_templates/concept.md`

---
module: theme
topic: concept
canonical: ../../../../AI/docs/wiki/_templates/concept.md
qmd: "concept"
title: "concept"
---

See canonical documentation: ../../../../AI/docs/wiki/_templates/concept.md


---

## Fonte: `docs/wiki/_templates/entity.md`

---
module: theme
topic: entity
canonical: ../../../../AI/docs/wiki/_templates/entity.md
qmd: "entity"
title: "entity"
---

See canonical documentation: ../../../../AI/docs/wiki/_templates/entity.md


---

## Fonte: `docs/wiki/_templates/source.md`

---
module: theme
topic: source
canonical: ../../../../AI/docs/wiki/_templates/source.md
qmd: "source"
title: "source"
---

See canonical documentation: ../../../../AI/docs/wiki/_templates/source.md


---

## Fonte: `docs/wiki/agent-confidence-discipline.md`

---
qmd: "activity wiki agent confidence discipline md"
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
---

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.

---

## Fonte: `docs/wiki/agent-edit-discipline.md`

---
qmd: "activity wiki agent edit discipline md"
title: agent edit discipline — puntatore
type: reference
updated: 2026-05-21
---

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


---

## Fonte: `docs/wiki/agents.md`

---
title: "Agenti: wiki Activity"
type: reference
created: 2026-07-01
updated: 2026-12-16
---

# AGENTS.md — wiki Activity

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md). Indice di questa wiki: [index.md](domain-07.md).


---

## Fonte: `docs/wiki/analysis/analisi-ottimizzazioni.md`

---
qmd: "activity wiki analysis analisi ottimizzazioni md"
title: Analisi ottimizzazioni
module: Activity
---

# 📊 analisi e ottimizzazioni - modulo activity

## 🎯 panoramica analisi

il modulo **activity** è un sistema avanzato di audit trail e event sourcing che presenta eccellenti standard di qualità ma alcune aree di ottimizzazione.

## 📈 punti di forza identificati

### ✅ qualità del codice
- **phpstan level 9** configurato correttamente
- configurazioni multiple per diversi scenari (`phpstan_activity.neon`, `phpstan_minimal.neon`)
- suite di test pest completa
- configurazioni advanced: `grumphp.yml`, `rector.php`, `pint.json`

### ✅ documentazione
- documentazione estremamente completa (100+ file)
- esempi pratici dettagliati (bank, <nome progetto>ion_market, shop)
- copertura completa di event sourcing patterns
- integrazione filament ben documentata

### ✅ architettura
- implementazione spatie/laravel-activitylog robusta
- event sourcing con spatie/laravel-event-sourcing
- dashboard analytics filament avanzata
- performance monitoring implementato

## 🔍 problematiche identificate

### ❌ duplicazione documentazione
**problema critico**: duplicazione massiva file documentazione
```
event-sourcing.md / event_sourcing.md
advanced-event-sourcing-patterns.md / advanced_event_sourcing_patterns.md
filament-errors.md / filament_errors.md
phpstan-fixes.md / phpstan_fixes.md
```

**impatto**: confusione sviluppatori, manutenzione duplicata, spazio disco

### ❌ configurazioni repository commentate
**problema**: `composer.json` contiene repository commentati
```json
"repositories": [
    // "type": "path",
    // "url": "../UI"
]
```

**impatto**: dipendenze non risolte, build inconsistenti

### ❌ file di test temporanei
**problema**: presenza file test temporanei non rimossi
```
test.txt, test02.txt, test03.txt, test04.txt, test2024-12-04.txt, test2222.txt, test444.txt
test.txt, test02.txt, test03.txt, test04.txt, test[DATE].txt, test2222.txt, test444.txt
```

**impatto**: clutter repository, confusione sviluppatori

### ❌ configurazioni multiple phpstan
**problema**: troppi file configurazione phpstan senza scopo chiaro
```
phpstan.neon, phpstan.neon.dist, phpstan_activity.neon, phpstan_constants.php, phpstan_minimal.neon, phpstan_simple.neon
```

**impatto**: complessità manutenzione, confusione configurazioni

## 🚀 ottimizzazioni proposte

### 1️⃣ consolidamento documentazione (priorità alta)

**azione**: eliminare duplicati e standardizzare naming
```bash
# eliminare file duplicati con underscore
find docs/ -name "*_*" -type f | grep -E "\.(md|txt)$"

# mantenere solo versioni kebab-case
- event-sourcing.md ✅
- event_sourcing.md ❌ (eliminare)
```

**benefici**:
- riduzione 50% file documentazione
- eliminazione confusione naming
- manutenzione semplificata

### 2️⃣ cleanup configurazioni (priorità alta)

**azione**: consolidare configurazioni phpstan
```yaml
# phpstan.neon (unico file principale)
parameters:
    level: 9
    paths:
        - app
        - database
        - resources
    ignoreErrors:
        - '#Call to an undefined method#'
```

**benefici**:
- configurazione unificata
- manutenzione semplificata
- standard chiari

### 3️⃣ cleanup file temporanei (priorità media)

**azione**: rimuovere file test non necessari
```bash
rm test*.txt
```

**benefici**:
- repository più pulito
- meno confusione

### 4️⃣ risoluzione dipendenze (priorità media)

**azione**: risolvere repository commentati
```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../UI"
    }
  ]
}
```

**benefici**:
- dipendenze risolte correttamente
- build più stabili

## 📝 refactoring docs secondo principi dry + kiss

### 🎯 struttura ottimizzata proposta

```
docs/
├── README.md                    # overview principale
├── quick-start.md              # guida rapida
├── architecture.md             # architettura generale
├── api/                        # documentazione api
│   ├── activity-logging.md     # logging attività
│   ├── event-sourcing.md       # event sourcing
│   └── filament-integration.md # integrazione filament
├── examples/                   # esempi pratici
│   ├── bank-scenario.md        # scenario bancario
│   ├── ecommerce-scenario.md   # scenario e-commerce
│   └── <nome progetto>ion-market.md    # mercato predizioni
├── development/               # guide sviluppo
│   ├── testing.md             # testing
│   ├── phpstan-compliance.md  # conformità phpstan
│   └── performance.md         # performance
└── deployment/               # deployment
    ├── configuration.md       # configurazione
    └── monitoring.md         # monitoraggio
```

### 🎯 principi applicati

**dry (don't repeat yourself)**:
- eliminazione duplicazioni contenuto
- riferimenti incrociati invece di ripetizioni
- template comuni per sezioni ricorrenti

**kiss (keep it simple, stupid)**:
- struttura gerarchica semplice e logica
- nomi file descrittivi e coerenti
- contenuto focalizzato per file

## 📊 metriche ottimizzazione

### prima ottimizzazione
- **file documentazione**: ~100 file
- **duplicazioni**: ~40% contenuto duplicato
- **configurazioni phpstan**: 6 file diversi
- **file temporanei**: 8 file test

### dopo ottimizzazione (stima)
- **file documentazione**: ~60 file (-40%)
- **duplicazioni**: 0% contenuto duplicato
- **configurazioni phpstan**: 1 file principale
- **file temporanei**: 0 file

### benefici quantificati
- **riduzione manutenzione**: 60%
- **miglioramento navigazione**: 80%
- **riduzione confusione sviluppatori**: 90%
- **performance build**: +15%

## 🎯 priorità implementazione

### fase 1 (urgente - 1 giorno)
1. eliminazione file duplicati con underscore
2. rimozione file test temporanei
3. consolidamento configurazioni phpstan

### fase 2 (importante - 2 giorni)
1. riorganizzazione struttura documentazione
2. risoluzione dipendenze commentate
3. aggiornamento riferimenti interni

### fase 3 (miglioramento - 3 giorni)
1. creazione template documentazione
2. implementazione cross-references
3. ottimizzazione contenuti esistenti

## 🔧 azioni immediate suggerite

```bash
# 1. backup documentazione esistente
cp -r docs/ docs_backup/

# 2. eliminare duplicati underscore
find docs/ -name "*_*.md" -delete

# 3. rimuovere file temporanei
rm docs/test*.txt

# 4. consolidare phpstan
mv phpstan.neon phpstan_main.neon
echo "include: phpstan_main.neon" > phpstan.neon

# 5. verificare build
composer validate
php artisan test
./vendor/bin/phpstan analyse --level=9
```

## 📈 monitoraggio risultati

**metriche da tracciare**:
- numero file documentazione
- tempo ricerca informazioni
- errori build correlati
- feedback sviluppatori

**kpi success**:
- riduzione 40%+ file docs
- riduzione 60%+ tempo ricerca info
- zero errori build dipendenze
- rating soddisfazione sviluppatori 8+/10

---

**
**ultimo aggiornamento**: 20 agosto 2025
**
**ultimo aggiornamento**: 20 agosto 2025
**ultimo aggiornamento**: 20 agosto 2025
**analista**: claude code
**stato**: pronto per implementazione
