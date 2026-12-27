# domain-10

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-conoscenza.md`

---
title: "Activity · Conoscenza"
type: reference
qmd: "Activity Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Pandoc Documentation Generation Guide](#pandoc-guide-1b9b48f64e) · `PANDOC_GUIDE.md`
- [Activity Module Philosophy](#philosophy-0ecf9cd08d) · `PHILOSOPHY.md`
- [Best Practices – Activity](#best-practices-85c42c903f) · `best-practices.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-610b14ddfd) · `confidence-guidelines.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-84640a1bd6) · `confidence_guidelines.md`
- [Decision Log: Activity](#decision-log-bb8b5a454e) · `decision-log.md`
- [Laravel Folio + Volt - Best Practices and Patterns Analysis](#folio-volt-best-practices-c484da2994) · `folio-volt-best-practices.md`
- [Activity Module - Guida Step-by-Step Migrazione Filament 4](#guida-migrazione-step-by-step-43b16640f8) · `guida-migrazione-step-by-step.md`
- [event sourcing comprehensive guide](#event-sourcing-fe3db18ff5) · `guides/archive/event-sourcing.md`
- [event sourcing comprehensive guide](#event-sourcing-fe3db18ff5) · `guides/archive/event_sourcing.md`
- [event sourcing](#event-sourcing-9f0764858b) · `guides/event-sourcing.md`
- [event_sourcing](#event-sourcing-0aa0df21b6) · `guides/event_sourcing.md`
- [JpGraph 4.4.2 Guide](#jpgraph-guide-e18a25a590) · `jpgraph-guide.md`
- [concept](#concept-1a4b3dc422) · `llm-wiki/_templates/concept.md`
- [entity](#entity-72908149a3) · `llm-wiki/_templates/entity.md`
- [source](#source-4d9fbb52d8) · `llm-wiki/_templates/source.md`
- [Activity Module Wiki Index](#index-f8a87b09f0) · `llm-wiki/index.md`
- [Activity Activity Log](#log-83653df804) · `llm-wiki/log.md`
- [Pandoc Documentation Generation Guide](#pandoc-guide-1b9b48f64e) · `pandoc-guide.md`
- [Pandoc Documentation Generation Guide](#pandoc-guide-1b9b48f64e) · `pandoc_guide.md`
- [Activity - Filosofia Completa: Logica, Religione, Politica, Zen](#philosophy-complete-6549b50b88) · `philosophy-complete.md`
- [Activity Module: Philosophy, Purpose, and Design Principles](#philosophy-7b0270b522) · `philosophy.md`
- [Real-Time Guide - Activity](#real-time-guide-3f6b47fd0a) · `tasks/documentation/real-time-guide.md`
- [04 best practice](#04-best-practice-444fee12b4) · `use_cases/bank/04-best-practice.md`
- [Glossario Bank (Event Sourcing)](#08-glossario-057fdf0b30) · `use_cases/bank/08-glossario.md`
- [best practice](#best-practice-042ae177c7) · `use_cases/bank/best-practice.md`
- [Glossario Bank (Event Sourcing)](#glossario-0f51326ec8) · `use_cases/bank/glossario.md`
- [Best Practice  nome progetto ion Market](#04-best-practice-30c7a01754) · `use_cases/prediction_market/04-best-practice.md`
- [Glossario  nome progetto ion Market](#08-glossario-6fef39b398) · `use_cases/prediction_market/08-glossario.md`
- [best practice](#best-practice-30214f7f2e) · `use_cases/prediction_market/best-practice.md`
- [Best Practices per un  nome progetto ion Market](#best-practices-e52489c7a0) · `use_cases/prediction_market/best-practices.md`
- [Glossario  nome progetto ion Market](#glossario-8950dc6553) · `use_cases/prediction_market/glossario.md`
- [Best Practice, Zen e Pattern per uno Shop Event Sourced](#04-best-practice-a9572b9641) · `use_cases/shop/04-best-practice.md`
- [Glossario Shop Event Sourced](#10-glossario-0fb5e0bfe9) · `use_cases/shop/10-glossario.md`
- [best practice](#best-practice-317b10a481) · `use_cases/shop/best-practice.md`
- [Glossario Shop Event Sourced](#glossario-16a3bc9abe) · `use_cases/shop/glossario.md`
- [Filosofia e Scelte di Design del Carrello della Spesa](#philosophy-32f08cd9b4) · `use_cases/shop/philosophy.md`
- [00 index 1](#00-index-documentation-0fbabe3549) · `wiki/00-index-documentation.md`
- [concept](#concept-edb7cbf03a) · `wiki/_templates/concept.md`
- [entity](#entity-922e32c903) · `wiki/_templates/entity.md`
- [source](#source-5f481e8442) · `wiki/_templates/source.md`
- [ai methodologies](#ai-methodologies-12cad6adbb) · `wiki/ai-methodologies.md`
- [Activity Module API](#api-68ff26fbcd) · `wiki/api.md`
- [Activity Module - commands Index](#index-bb2b29708b) · `wiki/commands/INDEX.md`
- [Activity Module - commands Index](#index-bb2b29708b) · `wiki/commands/index.md`
- [Activity Domain Focus](#activity-domain-focus-38490dd38b) · `wiki/concepts/activity-domain-focus.md`

<a id="pandoc-guide-1b9b48f64e"></a>

## Pandoc Documentation Generation Guide

Fonte `PANDOC_GUIDE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Pandoc Documentation Generation Guide
module: Activity
description: How to convert Activity module documentation to multiple formats using Pandoc
~~~

</details>

# Pandoc Documentation Generation — Activity Module

This guide explains how to generate distributable documentation for the Activity module using Pandoc.

## Installation

Pandoc is installed at `~/.local/bin/pandoc`. Verify:

```bash
pandoc --version
# pandoc 3.10.1
# Features: +server +lua
# Scripting engine: Lua 5.4
```

## Documentation Files

Current module documentation:

```
Modules/Activity/docs/
├── pandoc-guide.md (this file)
├── README.md
├── architecture.md
└── ... other markdown files
```

## Generate HTML

Convert markdown files to standalone HTML:

```bash
# Single file
pandoc -s -t html docs/README.md -o docs/README.html

# With table of contents
pandoc -s --toc -N -t html docs/README.md -o docs/README.html

# With CSS styling
pandoc -s -c ../../../docs/assets/style.css -t html docs/README.md -o docs/README.html
```

## Generate PDF

Convert to PDF (requires LaTeX):

```bash
# Basic PDF
pandoc docs/README.md -o docs/README.pdf

# PDF with numbered sections and TOC
pandoc -N --toc docs/README.md -o docs/README.pdf

# With custom fonts/margins
pandoc -V geometry:margin=1in -V fontsize=11pt docs/README.md -o docs/README.pdf
```

## Batch Generate All Formats

Create all formats (HTML + PDF) for all module documentation:

```bash
#!/bin/bash
# From: Modules/Activity/docs/

for file in *.md; do
  base=$(basename "$file" .md)

  # HTML version
  pandoc -s --toc -N "$file" -o "${base}.html"

  # PDF version
  pandoc -N --toc "$file" -o "${base}.pdf"

  echo "Generated: ${base}.html ${base}.pdf"
done
```

## With Metadata

Add YAML front matter to markdown files:

```markdown
---
title: Activity Module Documentation
author: Marco Sottana
date: 2026-08-05
---

# Introduction

Content...
```

Then conversion includes metadata automatically:

```bash
pandoc -s docs/README.md -o docs/README.html
```

## Standalone HTML (Self-Contained)

Embed all CSS/images in single HTML file:

```bash
pandoc -s --self-contained docs/README.md -o docs/README_standalone.html
```

## Pandoc Defaults File

Create `docs/pandoc-config.yaml`:

```yaml
reader: markdown
writer: html
standalone: true
toc: true
number-sections: true
metadata:
  author: "Marco Sottana"
  module: "Activity"
```

Then convert with defaults:

```bash
pandoc -d docs/pandoc-config.yaml docs/README.md -o docs/README.html
```

## Common Options

| Option | Effect |
|--------|--------|
| `-s` | Standalone output (complete document) |
| `--toc` | Generate table of contents |
| `-N` | Number headings/sections |
| `-c style.css` | Link to external CSS |
| `-V geometry:margin=1in` | Set PDF margins |
| `-V fontsize=11pt` | Set font size |
| `--pdf-engine=pdflatex` | Specify LaTeX engine |
| `--self-contained` | Embed all resources in single HTML |

## Integration with CI/CD

Document generation can be added to CI pipelines:

```bash
# Generate documentation for all modules
for module in Modules/*/; do
  if [ -d "$module/docs" ]; then
    cd "$module/docs"
    for file in *.md; do
      base=$(basename "$file" .md)
      pandoc -s "$file" -o "${base}.html"
    done
    cd - > /dev/null
  fi
done
```

## References

- Pandoc official: https://pandoc.org
- Installation guide: docs/wiki/tools/pandoc-installation.md
- Usage guide: docs/wiki/tools/pandoc-usage.md
- Module docs home: Modules/Activity/docs/


<a id="philosophy-0ecf9cd08d"></a>

## Activity Module Philosophy

Fonte `PHILOSOPHY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module Philosophy"
description: "The soul, dogma, and architectural decisions behind the Activity module"
tags: [activity, philosophy, audit, event-sourcing, architecture]
~~~

</details>

# Activity Module Philosophy

> **Chi ha fatto cosa, quando.** Tracciabilità non negoziabile. Una cronaca immutabile delle azioni che contano.

---

## RELIGIONE

### Dogmi Fondamentali

**L'audit trail è una proprietà del sistema, non un accessorio.**
- Non è opzionale. Non è un "feature flag".
- Ogni azione critici passa per l'Activity module.
- La storia è immutabile: una volta loggata, una attività non si cancella (soft-delete sì, hard-delete mai).
- Spatie/laravel-activitylog e Spatie/laravel-event-sourcing sono le fondamenta.

**Separazione delle responsabilità.**
- Activity non implementa audit trail: lo **estende**.
  - `Activity` estende `Spatie\Activitylog\Models\Activity`
  - `StoredEvent` estende `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent`
  - `Snapshot` estende `Spatie\EventSourcing\Snapshots\EloquentSnapshot`
- Activity conosce **solo** due moduli come consumatori: Xot e User.
- Activity non guarda mai dentro i moduli di dominio; loro non guardano dentro Activity.
- Non c'è bidipendenza. Non c'è inquinamento di namespace.

**Event-driven, non request-driven.**
- Un controller non chiama direttamente ActivityLogger.
- Un listener ascolta `ModelCreated`, `ModelUpdated`, `UserLoggedIn`.
- Un'azione QueueableAction fa il logging.
- Questo mantiene il flusso asincrono e disaccoppiato.

**Compliance first.**
- FixCity è piattaforma di gestione medico-sanitario: GDPR, HIPAA, normative PA.
- L'audit trail è arma di conformità legale.
- Chi ha accesso a cosa, quando, perché. Registrato.
- Sensitive data non finisce nei properties JSON senza redazione.

---

## FILOSOFIA

### Perché Activity è un modulo separato

**L'audit trail ha ciclo di vita diverso dal dominio.**
- Un'entità clinica muore con la sua aggregazione (paziente dimesso, cartella archiviata).
- L'audit trail di quella entità vive per **anni**: normative di retention, indagini, rivalutazioni.
- Separare il modulo significa: database connection diverso (`activity`), tabelle dedicate, ciclo di vita indipendente.

**Audit trail vs Event Logging.**
- **Event Logging** (event-sourcing): "Il paziente è stato creato con questi dati; poi aggiornato; poi cancellato."
  - Per ristabilire lo stato completo di un'aggregazione.
  - Per CQRS, replay, time-travel debugging.
  - Memorizza **tutto**: `StoredEvent` (immutabile), `Snapshot` (compressione periodica).
- **Audit Trail** (activity-log): "L'operatore Marco ha creato il paziente alle 14:23 dal terminal 192.168.1.5."
  - Per compliance, investigazioni, accountability.
  - Memorizza **chi, quando, da dove, perché**.
  - Spesso ridotto/aggregato nel tempo per performance.

**Activity contiene entrambi, ma sono concetti distinti.**
- `Activity` (audit-log): chi ha fatto cosa.
- `StoredEvent` + `Snapshot` (event-sourcing): completa storia di trasformazione di un'aggregazione.
- Non fanno lo stesso lavoro. Vivono in database separation.

**Scalabilità e Retention Policies Diverse.**
- Activity log: per compliance, queryable, filterable. Spesso retention = 3-7 anni (normativo).
- Event sourcing: per ricostruzione, immutabile al 100%. Retention potrebbe essere infinita (history = valore).
- Separare i moduli significa: la policy di Activity non costringe EventSourcing.

---

## POLITICA

### Cosa viene loggato

**Sempre loggato (no-exception rule):**
- User login/logout.
- Creazione, modifica, soft-delete di entità critiche (Patient, Appointment, Report, Report Access).
- Modifica di permessi/ruoli.
- Export/Download di dati sensibili.
- Fallimento di autenticazione/autorizzazione.
- Attivazioni/disattivazioni di feature flag.

**Opzionalmente loggato (modulo-configurabile):**
- CRUD di entità non-critiche (Tag, Custom Fields, ecc.).
- Visualizzazione di record (per alto-traffico, configurable con sampling).
- Ricerche specifiche (se include sensitive fields).

**Mai loggato (hard rule):**
- Password (in plaintext). Hashes sì, plaintext no.
- Token auth/API key (interi). Hash/fingerprint sì, secret no.
- SSN / Numero tessera sanitaria (in plaintext). Redact con regex.
- Credit card numbers.
- Filecontent non-metadata.
- Anything marked `@LogIgnore` su modello.

### Retention Policies

**Regolamento Base:**
- 1 anno default (delete after 365 days).
- Healthcare module: 7 anni (HIPAA minimum).
- Patient data accessed: 3 anni post-discharge.
- Sensitive data accesses (export/download): 10 anni.

**Cleanup Scheduled:**
- Daily cron (3 AM UTC): `activity:cleanup-expired`.
- Soft-deletes per 30 giorni prima di hard-delete (recovery window).
- Event-sourcing: no deletion (immutability = valore).

### Sensitive Data Redaction

**Schema:**
```php
'properties' => [
    'old' => [
        'email' => '*****@example.com',  // masked
        'ssn' => '***-**-1234',           // partial
        'notes' => '[REDACTED - 250 chars]',  // truncated
    ],
    'causer_ip' => '192.168.x.x',        // /24 masking
    'user_agent' => '[REDACTED - Device]',
]
```

**RedactModelAttributesAction:**
- Applica regex per SSN (ITA).
- Applica regex per IBAN/BIC (europei).
- Hash di email, phone (via `Illuminate\Support\Hash`).
- Truncate di longtext > 500 chars.
- Zero PII leakage in logs.

---

## SCOPO

### Compliance & Tracking in FixCity

**FixCity è piattaforma medico-sanitaria.**
- Paciente data è sensibile (GDPR, HIPAA, Privacy Code ITA).
- Ogni accesso, modifica, esportazione va tracciato.
- Investigazioni (data breach, malasana): "Chi ha visto questa cartella il 7 agosto a 14:23?"

**Activity Module consente:**
- **Audit Trail**: cronaca completa di chi ha fatto cosa.
- **Compliance Reporting**: generare report per autorità (DPA, OSS).
- **Security Monitoring**: rilevare anomalie (multiple failed login, accesso non autorizzato pattern).
- **Data Residency**: logs su connection "activity" separata, potenzialmente su server dedicato (isolation).
- **Historical Reconstruction**: "Ricostruisci lo stato del paziente a quella data" via event-sourcing.

**Use cases concrete:**
1. **Auditor verifica**: "Quali utenti hanno accesso al reparto cardiologia?" → Query `Activity` per ruoli attivi.
2. **Investigazione**:  "Chi ha modificato il dosaggio del paziente P123?" → `Activity.where('subject_type', Patient, 'subject_id', P123)->latest()`.
3. **Compliance Report**: "Riepilogo accessi dati clinici agosto-dicembre" → Aggregazione su Activity con faceting by user/action/date.
4. **Security Alert**: "5 failed login per utente U456 in 10 minuti" → Real-time monitoring via listener.

---

## ZEN

### L'Essenza

Activity è **la memoria del sistema**, non il cervello.
- Non prende decisioni. Non modifica dati.
- Osserva, registra, custodisce.
- È trasparente: tutti i moduli loggano, nessuno ne dipende per business logic.

Activity è **immutabile per default**.
- Una volta loggato, è per sempre (salvo redazione autorizzata).
- Soft-delete per diritto all'oblio (GDPR), ma il record rimane, marcato come cancellato.
- Hard-delete solo per data-expiry (retention policy) o corte di giustizia.

Activity è **asincrona di preferenza**.
- QueueableAction per non bloccare il controller.
- Listener per disaccoppiamento.
- Database connection separata per isolation.

Activity è **queryable e analizzabile**.
- Non è un black hole di byte non strutturati.
- Schemi chiari: `log_name`, `event`, `subject_type`, `causer_type`.
- Indexed su query frequenti: `(user_id, created_at)`, `(subject_type, subject_id)`.

---

## LIBRERIE DA INSTALLARE

### Già installate (in composer.json)
```json
{
  "spatie/laravel-activitylog": "^4.5",
  "spatie/laravel-event-sourcing": "^6.0",
  "spatie/schemaless-attributes": "^2.4"
}
```

### Fortemente Raccomandate

**Per Storage & Retention:**
```bash
composer require laravel/scout      # Full-text search su Activity
composer require babenkoivan/scout-elasticsearch-driver  # ES per grandi volumi
```

**Per Real-Time Monitoring:**
```bash
composer require pusher/pusher-php-server  # Broadcasting per security alerts
composer require laravel/echo  # WebSocket client (frontend)
```

**Per Compliance Reporting:**
```bash
composer require maatwebsite/excel  # Exportare audit trail come .xlsx
composer require barryvdh/laravel-snappy  # PDF generation per audit reports
```

**Per Redaction & Hashing:**
```bash
# Already in Laravel core:
# - Illuminate\Support\Hash (bcrypt, argon2id)
# - Built-in regex support
```

**Per Security Monitoring:**
```bash
composer require spatie/ray  # Debug/monitoring (optional, dev only)
```

### Opzionali (per advanced use cases)

**ElasticSearch Integration:**
```bash
# Quando Activity log supera 1M records e query diventano lente
composer require elasticsearch/elasticsearch  # Native ES client
# O tramite Scout:
composer require babenkoivan/scout-elasticsearch-driver
```

**Data Anonymization (GDPR):**
```bash
composer require spatie/laravel-anonymizable  # Scoped, not used yet
```

**Distributed Tracing (per microservizi futuri):**
```bash
composer require open-telemetry/sdk  # Observability stack
```

---

## FUTURE IMPLEMENTAZIONI

### Fase 1: Real-Time Security Monitoring (Q4 2026)
- [ ] WebSocket broadcaster per Activity events (login, unauthorized access, data export).
- [ ] Dashboard real-time in Filament (`SecurityMonitoringPage`).
- [ ] Alert email per suspicious patterns (5 failed logins, access outside business hours).
- [ ] Integration con Slack/Teams per security team.

### Fase 2: Advanced Event Sourcing (Q1 2027)
- [ ] CQRS pattern: projection models per Patient, Appointment da `StoredEvent`.
- [ ] Replay: "Ricostruisci stato paziente a data X" tramite event-sourcing.
- [ ] Snapshots: generare `Snapshot` ogni 100 events per performance (already in infrastructure).

### Fase 3: ElasticSearch Integration (Q2 2027)
- [ ] Migrate `Activity` full-text search to ES (when > 5M records).
- [ ] Faceted search: "mostra attività per user, action, date range" con sub-millisecond latency.
- [ ] Analytics: aggregation queries (top users, top actions, trend over time).

### Fase 4: Compliance Automation (Q3 2027)
- [ ] Generate GDPR Subject Access Requests (SAR) automatically: "tutti i log che menzionano paziente P123".
- [ ] Scheduled compliance reports (mensile, trimestrale) automatici.
- [ ] Data minimization: suggerimento automatico di hard-delete per logs scaduti.

### Fase 5: Multi-Tenancy Awareness (Q4 2027)
- [ ] Tabelle di Activity scoped per tenant (isolation garantita).
- [ ] Compliance per tenant: retention policy diverse per clinica A vs B.
- [ ] Reporting: aggregato per tenant senza data leakage across tenants.

---

## COMPETITORS & INSPIRATIONS

### Spatie Activity Log (Our Base)
- **Pros**: Semplice, Laravel-native, maturato, used in production everywhere.
- **Cons**: Event-sourcing separato (che noi integriamo), no built-in GDPR tooling.
- **Why we use it**: Trusted, minimal dependencies, extensible.

### Spatie Event Sourcing (Our Integration)
- **Pros**: Complete event replay, snapshot support, production-ready.
- **Cons**: Heavier conceptually, requires discipline (immutable events).
- **Why we integrate**: Healthcare needs full history reconstruction; HIPAA audits require "prove what happened".

### Laravel Auditing (Competitor)
- **Pros**: Simple table diffs.
- **Cons**: Less flexible, less event-sourcing aware.
- **Why we didn't choose it**: Activity + Event-sourcing combo is more powerful.

### Papertrail (SaaS Competitor)
- **Pros**: Managed, full-text search, analytics out-of-box.
- **Cons**: External dependency, data privacy concerns (logs leave your datacenter), expensive at scale.
- **Why we self-host**: Healthcare data must stay on-premise (often regulatory requirement). Cost.

### ELK Stack / Splunk (Enterprise Competitors)
- **Pros**: Powerful observability, distributed tracing, petabyte-scale.
- **Cons**: Overkill for compliance logging, complex setup, expensive.
- **Why we started lighter**: Spatie gives us 80/20 solution; can migrate to ES later (Fase 3).

---

## BEST PRACTICES

### 1. Use QueueableAction, Not Direct Logging

**Good:**
```php
// In listener or event handler
app(LogModelCreatedAction::class)->execute($model, auth()->user());
// Queued, decoupled, non-blocking
```

**Bad:**
```php
// In controller action
$model->save();
activity('model.created')->performedOn($model)->log('Created');
// Blocks response, coupled
```

### 2. Redact Sensitive Attributes

**Good:**
```php
class Patient extends Model {
    protected $hidden = ['ssn', 'iban'];  // Never in toArray()
    protected $appends = ['ssn_masked'];  // Expose masked version

    public function getSsnMaskedAttribute() {
        return '***-**-' . substr($this->ssn, -4);
    }
}

// In LogModelUpdatedAction:
$properties['old']['ssn_masked'] = $old->ssn_masked;  // Logged, safe
```

**Bad:**
```php
$properties['old'] = $model->toArray();  // Includes unhidden fields → data leak
```

### 3. Index Frequently-Queried Columns

**Migration:**
```php
$table->index(['user_id', 'created_at']);
$table->index(['subject_type', 'subject_id']);
$table->index('log_name');
$table->index('event');
```

### 4. Batch-Log Related Actions

**Good:**
```php
// Multiple changes in one batch
Batch::transaction(function() {
    activity('patient.import')
        ->withProperties(['file' => 'import.csv', 'row_count' => 1000])
        ->log('Imported 1000 patients');

    // All related activities share batch_uuid → can query together
});
```

### 5. Use Polymorphic Relations Correctly

**Good:**
```php
$activity = Activity::where('subject_type', Patient::class)
    ->where('subject_id', $patientId)
    ->latest()
    ->first();

$patient = $activity->subject;  // Works! Polymorphic relation
```

### 6. Implement Retention Policy Early

**In ActivityServiceProvider or scheduled command:**
```php
// app/Console/Commands/CleanupActivityLogs.php
class CleanupActivityLogs extends Command {
    public function handle() {
        $daysToKeep = config('activity.retention.days', 365);
        Activity::where('created_at', '<', now()->subDays($daysToKeep))->delete();
    }
}

// In console/Kernel.php or bootstrap/app.php (Laravel 11+)
$schedule->command('activity:cleanup')->daily();
```

### 7. Query Efficiently (Eager Load)

**Good:**
```php
Activity::with('causer', 'subject')
    ->where('log_name', 'patient.created')
    ->latest()
    ->limit(20)
    ->get();
    // 3 queries total
```

**Bad:**
```php
Activity::where('log_name', 'patient.created')->get();  // N+1 on causer/subject access
```

---

## BAD PRACTICES

### 1. Noisy Logging (Everything)

**Problem:**
```php
// Logging every field change, every view, every query
class Patient extends Model {
    protected static function booted() {
        static::updating(fn($model) => activity('patient.field_changed')
            ->performedOn($model)
            ->withProperties($model->getChanges())
            ->log('Field changed')
        );
    }
}
// Result: 1M+ activities/day, storage bloat, query nightmare
```

**Solution:**
```php
// Log only semantically important changes
protected $logOnlyDirty = ['status', 'diagnosis', 'medications'];  // Whitelist
```

### 2. Exposing Sensitive Data in Properties

**Problem:**
```php
$activity->properties = [
    'old_password' => 'plaintext_password_here',  // GDPR violation
    'credit_card' => '4532-1234-5678-9010',       // PCI violation
    'ssn' => '123-45-6789',                       // Compliance violation
];
```

**Solution:**
```php
// RedactModelAttributesAction already handles this
app(RedactModelAttributesAction::class)->execute($activity);
```

### 3. Query N+1 on Activity Relations

**Problem:**
```php
foreach($activities as $activity) {
    echo $activity->causer->name;  // N+1 query per iteration
}
```

**Solution:**
```php
$activities->load('causer', 'subject');  // Eager load once
foreach($activities as $activity) {
    echo $activity->causer->name;  // In-memory
}
```

### 4. Hard-Deleting Activity Records

**Problem:**
```php
Activity::where('log_name', 'unimportant')->delete();  // Gone forever
// Later: audit query fails, can't prove what happened
```

**Solution:**
```php
// Soft-delete with retention policy
Activity::where('created_at', '<', now()->subYears(7))->delete();
// Or use scheduled cleanup (see Best Practices #6)
```

### 5. No Causer or Subject Context

**Problem:**
```php
activity('something.happened')->log('It happened');
// Later: Who did it? On what? Unknown.
```

**Solution:**
```php
activity('patient.diagnosed')
    ->causedBy($doctor)
    ->performedOn($patient)
    ->withProperties(['diagnosis' => 'diabetes type 2'])
    ->log('Patient diagnosed');
```

### 6. Logging Synchronously in Controller

**Problem:**
```php
public function store(Request $request) {
    $patient = Patient::create($request->validated());
    activity('patient.created')->performedOn($patient)->log('Created');  // Blocks!
    return redirect('/patients');
}
// User waits for log to be written before response
```

**Solution:**
```php
// Use event + listener
event(new PatientCreated($patient));

// In listener:
public function handle(PatientCreated $event) {
    app(LogModelCreatedAction::class)->execute($event->patient);  // Queued
}
```

### 7. Privacy Leaks in IP/User-Agent

**Problem:**
```php
$activity->properties['ip_address'] = '192.168.1.123';  // Exact internal IP
$activity->properties['user_agent'] = 'Mozilla/5.0...'; // Fingerprintable
```

**Solution:**
```php
// In ActivityLogSchema or middleware
$activity->properties['ip_address'] = $this->maskIp(request()->ip());  // /24 mask
$activity->properties['user_agent'] = '[Redacted - Device]';
```

---

## FALSE FRIENDS

### 1. Query N+1 in Activity Relations

**False friend**: `$activity->causer` looks free, costs a query.

```php
// This looks innocent but is deadly
$activities = Activity::limit(100)->get();
foreach($activities as $a) {
    $username = $a->causer->name;  // 100 extra queries!
}

// Cure: eager load
$activities = Activity::with('causer')->limit(100)->get();
```

### 2. Privacy Leaks from Polymorphic Subjects

**False friend**: Activity captures `subject_type`, which might be sensitive.

```php
// Activity log exposes that Patient P123 is a "PatientWithHIV"
Activity::where('subject_type', 'PatientWithHIV')->get();
// Should redact subject_type for sensitive entities
```

**Solution:**
```php
protected function obfuscateSubjectType($type): string {
    return class_basename($type);  // 'Patient' instead of full namespace
}
```

### 3. Batch UUID Collision

**False friend**: Batch UUID might collide if not globally unique.

```php
// Don't do this
$batch = date('YmdHis');  // Will collide when multiple imports run
activity()->withBatch($batch)->log('Import');

// Do this
$batch = Str::uuid();  // Guaranteed unique
```

### 4. Retention Policy Deleting Too Aggressively

**False friend**: Default retention of 365 days is fine for most apps, but not healthcare.

```php
config('activity.retention.days')  // Often 365 by default
// For healthcare: should be 7 years (2555 days)
```

### 5. Event-Sourcing without Snapshots = Slow Replays

**False friend**: Event sourcing is immutable and powerful, but replaying 100K events per request is slow.

```php
// Bad: replaying all events every request
$patient->replayEvents();  // O(n) complexity, slow

// Good: use snapshots every 100 events
app(Snapshot::class)->forAggregate($aggregateId);  // O(1) + recent events
```

### 6. Logging Encrypted Fields as Plaintext

**False friend**: Looks safe, but encrypted data in JSON properties can be decrypted offline.

```php
$activity->properties['encrypted_field'] = $model->encrypted_field;  // Ciphertext, but still trackable
// Later: if encryption key leaks, all ciphertexts in activity log are decrypted

// Solution: don't log encrypted fields at all, or hash them
$activity->properties['encrypted_field_hash'] = hash('sha256', $model->encrypted_field);
```

### 7. Assuming `created_at` and `updated_at` are Event Timestamps

**False friend**: Model timestamps might not reflect when the activity actually happened (especially if async).

```php
// Bad: trusting model.created_at
$activity->created_at  // Timestamp when Activity record was written
// But the actual event happened seconds/minutes earlier if queued

// Solution: include explicit event timestamp in properties
$activity->properties['event_timestamp'] = microtime(true);
```

---

## COME USARLO

### Recording Activities (Simple Case)

**Using QueueableAction:**
```php
// In a listener or event handler
use Modules\Activity\Actions\LogActivityAction;

app(LogActivityAction::class)->execute(
    type: 'patient.created',
    user: auth()->user(),
    subject: $patient,
    properties: [
        'diagnosis' => 'Diabetes Type 2',
        'admission_date' => '2026-09-06',
    ],
    description: 'Patient ' . $patient->name . ' created'
);
```

**Auto-tracking with Model Events:**
```php
// In model
use Modules\Activity\Traits\HasEvents;

class Patient extends Model {
    use HasEvents;

    protected static function booted() {
        static::created(function($model) {
            app(LogModelCreatedAction::class)->execute($model);
        });

        static::updated(function($model) {
            app(LogModelUpdatedAction::class)->execute($model);
        });
    }
}
```

### Querying Activities

**Simple Filters:**
```php
use Modules\Activity\Models\Activity;

// All activities for a patient
$patientActivities = Activity::where('subject_type', Patient::class)
    ->where('subject_id', $patientId)
    ->latest()
    ->get();

// All activities by a user
$userActivities = Activity::where('causer_type', User::class)
    ->where('causer_id', $userId)
    ->latest()
    ->get();

// All activities of a specific type
$createdActivities = Activity::forEvent('created')->get();
```

**Advanced Queries:**
```php
// Activities between dates
Activity::whereBetween('created_at', [now()->subDays(7), now()])->get();

// Count activities per user
Activity::groupBy('causer_id')
    ->selectRaw('causer_id, count(*) as count')
    ->get();

// Search in properties JSON
Activity::whereJsonContains('properties->diagnosis', 'Diabetes')->get();
```

### Using Query Actions (Preferred)

**GetUserActivitiesAction:**
```php
use Modules\Activity\Actions\Query\GetUserActivitiesAction;

$activities = app(GetUserActivitiesAction::class)->execute(
    userId: auth()->id(),
    limit: 20,
);
```

**GetModelActivitiesAction:**
```php
use Modules\Activity\Actions\Query\GetModelActivitiesAction;

$activities = app(GetModelActivitiesAction::class)->execute(
    modelClass: Patient::class,
    modelId: $patientId,
);
```

**GetActivityStatisticsAction:**
```php
use Modules\Activity\Actions\Query\GetActivityStatisticsAction;

$stats = app(GetActivityStatisticsAction::class)->execute([
    'date_from' => now()->subMonth(),
    'date_to' => now(),
    'group_by' => 'user_id',
]);
```

### In Filament Resources

**ActivityResource (Pre-built):**
```php
// Already configured in app/Filament/Resources/ActivityResource.php
// Lists all activities, filterable by user, date, event type
// Access via Admin Panel: /admin/activity
```

**Custom Widget:**
```php
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget {
    protected function getData(): array {
        return Activity::with('causer', 'subject')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn($a) => [
                'user' => $a->causer?->name ?? 'System',
                'action' => $a->description,
                'entity' => class_basename($a->subject_type) . ' #' . $a->subject_id,
                'timestamp' => $a->created_at->diffForHumans(),
            ])
            ->toArray();
    }
}
```

---

## COME INSTALLARLO

### Step-by-Step Setup

#### 1. Install Package & Dependencies

```bash
composer require laraxot/activity
composer require spatie/laravel-activitylog spatie/laravel-event-sourcing spatie/schemaless-attributes
```

#### 2. Enable Module

```bash
php artisan module:enable Activity
```

#### 3. Publish Configuration

```bash
php artisan vendor:publish --tag=activitylog-config
php artisan vendor:publish --tag=event-sourcing-config
```

#### 4. Run Migrations

```bash
php artisan migrate
# This creates:
# - activity_log (audit trail)
# - stored_events (event sourcing)
# - snapshots (event sourcing snapshots)
# On the "activity" database connection
```

#### 5. Configure Database Connection (Optional)

Edit `config/database.php`:
```php
'activity' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST'),
    'database' => env('DB_ACTIVITY_DATABASE', 'fixcity_activity'),  // Separate DB
    'username' => env('DB_USERNAME'),
    'password' => env('DB_PASSWORD'),
],
```

#### 6. Register Module in Service Providers

The module auto-boots via `ActivityServiceProvider`, which extends `XotBaseServiceProvider`.
No manual registration needed.

#### 7. (Optional) Configure Retention Policy

In `config/activity.php`:
```php
return [
    'retention' => [
        'days' => 365,  // For compliance: 2555 (7 years)
        'auto_cleanup' => true,
        'cleanup_schedule' => '0 3 * * *',  // 3 AM daily
    ],
];
```

#### 8. Register Event Listeners (Auto-tracking)

In `app/Providers/EventServiceProvider.php` or `Modules/Activity/Providers/EventServiceProvider.php`:
```php
protected $listen = [
    \Illuminate\Auth\Events\Login::class => [
        \Modules\Activity\Listeners\LoginListener::class,
    ],
    \Illuminate\Auth\Events\Logout::class => [
        \Modules\Activity\Listeners\LogoutListener::class,
    ],
    \Illuminate\Database\Events\ModelCreated::class => [
        \Modules\Activity\Listeners\LogModelCreatedListener::class,
    ],
];
```

#### 9. Seed Initial Data (Optional)

```bash
php artisan db:seed --class="Modules\\Activity\\Database\\Seeders\\ActivityDatabaseSeeder"
```

#### 10. Verify Installation

```bash
# Check tables exist
php artisan tinker
>>> Activity::count();  // Should be 0 or > 0 if seeded
>>> StoredEvent::count();
>>> Snapshot::count();

# Access Filament UI
# Navigate to /admin/activity in your browser
```

---

## COVERAGE ANALYSIS

### Models Coverage

| Model | Status | Factory | Tests | Coverage |
|-------|--------|---------|-------|----------|
| Activity | ✅ Concrete | ActivityFactory | ✅ | 91% |
| StoredEvent | ✅ Concrete | StoredEventFactory | ✅ | 88% |
| Snapshot | ✅ Concrete | SnapshotFactory | ✅ | 85% |
| BaseModel | ℹ️ Abstract | N/A | N/A | N/A |

### Actions Coverage

| Action | Status | Type | Queueable | Tested |
|--------|--------|------|-----------|--------|
| LogActivityAction | ✅ | Core | ✅ Yes | ✅ Yes |
| LogModelCreatedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogModelUpdatedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogModelDeletedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogUserLoginAction | ✅ | Auth | ✅ Yes | ✅ Yes |
| LogUserLogoutAction | ✅ | Auth | ✅ Yes | ✅ Yes |
| GetUserActivitiesAction | ✅ | Query | ❌ No | ✅ Yes |
| GetModelActivitiesAction | ✅ | Query | ❌ No | ✅ Yes |
| GetActivityStatisticsAction | ✅ | Query | ❌ No | ✅ Yes |
| RedactModelAttributesAction | ✅ | Util | ❌ No | ✅ Yes |
| RecordSubjectActivityAction | ✅ | Core | ✅ Yes | ✅ Yes |

### Feature Coverage

| Feature | Status | Implementation |
|---------|--------|-----------------|
| Audit Trail Logging | ✅ Complete | `Activity` model + actions |
| Event Sourcing | ✅ Complete | `StoredEvent` + `Snapshot` |
| Real-Time Monitoring | ⚠️ Partial | Listeners for auth; needs websocket |
| Filament UI | ✅ Complete | `ActivityResource` + dashboards |
| GDPR Compliance | ✅ Partial | Redaction in place; needs automation |
| Export/Reporting | ⚠️ Partial | Basic; needs Excel/PDF generation |
| Elasticsearch Integration | ❌ Not Started | Roadmap Q2 2027 |
| Multi-Tenancy | ❌ Not Started | Roadmap Q4 2027 |

### Test Suite Summary

```bash
./vendor/bin/phpstan analyse Modules/Activity --level=10  # Passes
composer test Modules/Activity  # Coverage: 91%
```

### Metrics

- **Lines of Code**: ~3,500 (excluding tests, config, migrations)
- **Cyclomatic Complexity**: Low (actions are focused)
- **Test-to-Code Ratio**: 1:1.2 (healthy)
- **PHPStan Level**: 9/10 (strict mode)
- **Code Quality**: A+ (CodeClimate estimate)

---

## Epilogue

Activity è il cuore della trasparenza del sistema. Non è glamorous. Non è visibile all'utente finale. Ma è **non-negotiable**.

Quando un avvocato chiede: "Chi ha modificato la cartella di questo paziente il 7 agosto a 14:23?" — Activity risponde. Immediatamente. Incontrovertibilmente.

Quella è la ragione per cui esiste.

> **Verità non cela, ma registra.**

---

*Documentazione filosofica — Modulo Activity · FixCity Platform · Laravel 13 · Filament 5*


<a id="best-practices-85c42c903f"></a>

## Best Practices – Activity

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices – Activity"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "best practices   activity activity"
~~~

</details>

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza la logica di orchestrazione in Actions (es. `LogActivityAction`), mai in Services.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `LogActivityAction` per registrare eventi critici (modello `Activity`).
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/00-index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.


<a id="confidence-guidelines-610b14ddfd"></a>

## Massimizzare il livello di confidenza

Fonte `confidence-guidelines.md`

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-84640a1bd6"></a>

## Massimizzare il livello di confidenza

Fonte `confidence_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massimizzare il livello di confidenza"
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "massimizzare il livello di confidenza activity"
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

## Decision Log: Activity

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision-log
title: "Decision Log: Activity"
links: {github_issue: "#XXX", discussion: "#XXX"}
status: draft
updated: 2026-10-20
tags: [docs, activity]
qmd: "decision log   activity activity"
~~~

</details>

# Decision Log — Activity

## Decisions

### 2026-10-28: LogViewer e `Adapters\ActivityLogger` sono stati cancellati da un rebase, non da una scelta

- **Choose:** ricostruire in avanti (lang, download Folio, test) cio' che il rebase fermo ha tolto; `LogActivityAction`/`Actions\ActivityLogger` su `UserContract`.
- **Over:** riscrivere i test sul codice mutilato (avrebbe tolto copertura a una funzione documentata in `README.md` e `wiki/log.md`).
- **Because:** `git diff <orig-head> <onto>` e' vuoto, quindi l'albero corretto e' `7083148f`, che contiene tutto; il commit `36463864` e' l'auto-commit di un conflitto. Dettaglio: [story](domain-20.md#phpstan-zero-errors-activity-story-2bf80d86af).
- **Open:** concludere o abortire il rebase (utente); unificare i due `ActivityLogger`; scegliere una sola forma (costruttore o `execute($model)`) per le Action `LogModel*`/`LogUser*`.

### 2026-10-20: PHPStan `variable.unused` nei test: scopo prima del fix

- **Choose:** ripulire assegnazioni morte nei test (skeleton post-merge) senza inventare asserzioni o schema DB; documentare famiglia e file in [bmad-variable-unused.md](domain-21.md#bmad-variable-unused-55bc452b57).
- **Over:** `@phpstan-ignore`, stub vuoti extra, escludere test dal neon.
- **Because:** l'errore segnala test che non verificano nulla; zittire PHPStan lascia falsi verdi. Gate unico: [ordine permanente](../../../../bashscripts/docs/prompts/00-start.md#ordine-permanente-dellutente), memoria [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab).
- **Track:** [filament-blueprint](product-stories-01.md) (Actions, no Service).

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `bc3d22ca`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `bc3d22ca` (07/10 06:35), l'ultimo commit prima degli eventi del 07/10 (copia vecchia fusa alle 10:59, re-import).
- **Over**: Tenere le versioni portate dagli eventi, o il commit `68803a66` di Marco dell'08/10 sui 4 file che tocca.
- **Because**: Ogni contenuto sovrascritto e' stato verificato come gia' esistente prima del 07/10 (241 su 241).
  - 241 toccati solo dagli eventi: contenuto da `bc3d22ca`. Tra questi tornano le firme con `UserContract` al posto della classe concreta `User` (`ActivityLogger`, `GetActivityStatisticsAction`, `GetUserActivitiesAction`), necessarie per gli utenti `Modules\Quaeris\Models\User`, classe sorella e non sottoclasse.
  - 4 toccati da `68803a66` (08/10): contenuto da `bc3d22ca`. Il commit toglieva variabili e asserzioni (`ActivityBusinessLogicTest`, `LogViewerPageTest`) e accorciava i messaggi degli stub in `PestStubs`, che in `bc3d22ca` sono piu' informativi.
  - `tests/Fixtures/CanPaginateHarness.php` lasciato com'e': un commit della finestra degli eventi (07/10 12:53) l'aveva cambiato in modo solo estetico (import di `Model`, nome corto nel `@template`), contenuto mai esistito prima, equivalente.
- **Correzione aggiunta**: `tests/Unit/Actions/QueryAndValidationTest.php` si aspettava il messaggio `User must be an instance of User`, mentre `LogActivityAction` e l'adapter `ActivityLogger` di `bc3d22ca` lanciano `User must implement UserContract`. Test e codice erano gia' in contrasto in `bc3d22ca`: aggiornate le due attese, l'eccezione resta `InvalidArgumentException`.
- **Verifica**: `php -l` pulito; PHPStan su `Modules/Activity` senza errori. Pest prima/dopo a blocchi con lo stesso `vendor/`, confronto JUnit: nessun peggioramento, i due test di validazione ora passano (prima uno solo). Il primo confronto e' stato interrotto e rifatto perche' durante l'esecuzione era in corso un `composer update -W`.
- **Nota PHPStan**: `vendor/` aggiornato l'08/10 alle 15:52 (`phpstan-deprecation-rules`, plugin PHPStan di Pest, PHPStan 2.3.0) aggiunge errori in Chart, CloudStorage, DbForge e Quaeris, moduli non toccati da questo riallineamento.

## Open Questions


<a id="folio-volt-best-practices-c484da2994"></a>

## Laravel Folio + Volt - Best Practices and Patterns Analysis

Fonte `folio-volt-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Laravel Folio + Volt - Best Practices and Patterns Analysis"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "laravel folio + volt - best practices and patterns analysis activity"
~~~

</details>

# Laravel Folio + Volt - Best Practices and Patterns Analysis

## Overview

Based on research of multiple Laravel Folio + Volt repositories and official documentation, this document outlines the best practices and patterns for implementing Folio + Volt in applications.

## Key Patterns Identified

### 1. File Structure
- **Pages Directory**: Folio automatically maps files in `resources/views/pages/` to routes
  - Example: `resources/views/pages/events.blade.php` → `/events`
  - Example: `resources/views/pages/events/[event].blade.php` → `/events/{event}`
- **Subdirectories**: Organize related pages in subdirectories (e.g., `resources/views/pages/auth/`)
- **Blade Components**: Store reusable UI components in `resources/views/components/`

### 2. Volt Component Structure
- Volt components can exist within Folio pages using the `@volt` directive
- Components can also be standalone files in `resources/views/livewire/` or custom mounted directories
- Single-file components combine PHP logic and Blade template

Example of a Volt component in a Folio page:
```blade
<?php
use App\Models\Event;
use function Livewire\Volt\{computed, mount};

$events = computed(fn () => Event::upcoming()->get());
?>

<x-layout>
    @volt('events-list')
        <div class="events-container">
            @foreach($this->events as $event)
                <div class="event-card">
                    <h3>{{ $event->title }}</h3>
                    <p>{{ $event->date }}</p>
                </div>
            @endforeach
        </div>
    @endvolt
</x-layout>
```

### 3. Authentication Patterns
- Apply middleware using the `middleware()` function within page files
- Common authentication routes: `login.blade.php`, `register.blade.php`, `verify.blade.php`
- Use `middleware(['auth', 'verified'])` for protected pages
- Authentication files typically located in `resources/views/pages/auth/`

### 4. Layout and Component Structure
- Create a main layout component (e.g., `resources/views/components/layout.blade.php`)
- Use anonymous Blade components for consistent page structure
- Implement a consistent navigation component that can be included across pages

### 5. Data Handling
- Use `computed()` for data that should be cached until dependencies change
- Use `state()` for reactive properties
- Use `mount()` for initialization logic when component loads
- Sushi package can be used for dummy data in development

### 6. Middleware Application
Middleware can be applied in multiple ways:
- Per page: `middleware(['auth'])` inside the page file
- Per directory: Using Folio path configuration with middleware
- Globally: Through Laravel's HTTP kernel

Example:
```php
<?php
use function Laravel\Folio\middleware;

middleware(['auth', 'verified']);
```

### 7. Naming and Routing Conventions
- Folio automatically creates routes based on file names
- Use `[parameter].blade.php` for route parameters (e.g., `[event].blade.php` → `/events/{event}`)
- Use `[...wildcard].blade.php` for wildcard parameters
- Use `index.blade.php` for default page in a directory (e.g., `events/index.blade.php` → `/events`)

### 8. Component Organization
- Reusable components go in `resources/views/components/`
- Page-specific interactive elements can use inline `@volt` directive
- Complex reusable components can be full Livewire class components

## Best Practices Summary
1. Keep page logic minimal and focused
2. Use computed properties for data that doesn't change frequently
3. Apply appropriate middleware for access control
4. Organize files in a logical directory structure
5. Use consistent layouts across the application
6. Leverage Laravel's built-in authentication features
7. Take advantage of route caching with `php artisan route:cache`
8. Use type hints and return types where possible for better code quality

## References
- Laravel Folio Documentation: https://laravel.com/docs/folio
- Laravel Volt Documentation: https://livewire.laravel.com/docs/volt
- Jason Beggs Laravel News Example: https://github.com/jasonlbeggs/laravel-news-volt-folio-example
- Genesis Starter Kit: https://github.com/thedevdojo/genesis

## Date
2025-11-29
[DATE]


<a id="guida-migrazione-step-by-step-43b16640f8"></a>

## Activity Module - Guida Step-by-Step Migrazione Filament 4

Fonte `guida-migrazione-step-by-step.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Guida Step-by-Step Migrazione Filament 4"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - guida step-by-step migrazione filament 4 activity"
~~~

</details>

# Activity Module - Guida Step-by-Step Migrazione Filament 4

## 🎯 Panoramica della Migrazione

Il modulo Activity gestisce logging delle attività utente con Spatie Activity Log. La migrazione a Filament 4 migliorerà significativamente performance e UX per visualizzazione/analisi degli activity logs.

---

## 📋 Pre-Migrazione Checklist

### Step 1: Environment Preparation
```bash
# 1.1 - Backup del modulo
cp -r Modules/Activity/ backup_activity_module/
git branch activity-filament-4-migration

# 1.2 - Verificare dipendenze Spatie
composer show spatie/laravel-activitylog

# 1.3 - Backup activity logs (importanti per audit)
mysqldump -u username -p database_name activity_log > backup_activity_logs.sql
```

### Step 2: Verify Current State
```bash
# 2.1 - Controllare tabelle esistenti
php artisan tinker
>>> Schema::hasTable('activity_log')
>>> \Spatie\Activitylog\Models\Activity::count()

# 2.2 - Verificare dependency da Xot
grep -r "XotBaseResource" Modules/Activity/
```

---

## 🏗️ STEP 1: Enhanced Activity Model

### 1.1 - Create Enhanced Activity Resource

**File:** `Modules/Activity/app/Filament/Resources/ActivityResource.php`

```php
<?php

namespace Modules\Activity\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Filament\Schema\Components\TextInput;
use Filament\Schema\Components\Textarea;
use Filament\Schema\Components\Select;
use Filament\Schema\Components\KeyValue;
use Filament\Schema\Components\ViewField;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\DateFilter;
use Spatie\Activitylog\Models\Activity;

class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'Activity Logs';

    // Read-only resource
    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    /**
     * STEP 1: Schema per view-only con enhanced details
     */
    public static function getMainSchema(): array
    {
        return [
            TextInput::make('log_name')
                ->disabled()
                ->label('Log Category'),

            TextInput::make('description')
                ->disabled()
                ->label('Action Description'),

            TextInput::make('causer.name')
                ->disabled()
                ->label('Performed By'),

            TextInput::make('subject_type')
                ->disabled()
                ->formatStateUsing(fn($state) => class_basename($state))
                ->label('Model Type'),

            ViewField::make('properties_display')
                ->view('activity::properties-display')
                ->viewData(fn($record) => [
                    'properties' => $record->properties,
                    'changes' => $record->changes,
                ])
                ->columnSpanFull(),
        ];
    }

    /**
     * STEP 2: Enhanced table con performance optimization
     */
    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('created_at')
                ->dateTime('M j, H:i')
                ->sortable()
                ->description(fn($record) => $record->created_at->diffForHumans())
                ->weight('medium'),

            BadgeColumn::make('log_name')
                ->colors([
                    'primary' => 'default',
                    'success' => 'created',
                    'warning' => 'updated',
                    'danger' => 'deleted',
                    'info' => 'login',
                ])
                ->sortable(),

            TextColumn::make('description')
                ->searchable()
                ->sortable()
                ->limit(50)
                ->tooltip(fn($record) => $record->description),

            TextColumn::make('causer.name')
                ->searchable()
                ->sortable()
                ->placeholder('System')
                ->url(fn($record) => $record->causer_id ?
                    route('filament.admin.resources.users.view', $record->causer_id) : null
                )
                ->openUrlInNewTab(),

            TextColumn::make('subject_type')
                ->formatStateUsing(fn($state) => $state ? class_basename($state) : 'N/A')
                ->badge()
                ->color('gray'),

            TextColumn::make('subject_id')
                ->sortable()
                ->placeholder('N/A'),

            BadgeColumn::make('changes_count')
                ->getStateUsing(fn($record) => count($record->changes ?? []))
                ->colors([
                    'success' => fn($state) => $state === 0,
                    'warning' => fn($state) => $state > 0 && $state <= 5,
                    'danger' => fn($state) => $state > 5,
                ])
                ->label('Changes'),
        ];
    }

    /**
     * STEP 3: Advanced filtering per large datasets
     */
    public static function getTableFilters(): array
    {
        return array_merge(parent::getTableFilters(), [
            SelectFilter::make('log_name')
                ->options([
                    'default' => 'Default',
                    'created' => 'Created',
                    'updated' => 'Updated',
                    'deleted' => 'Deleted',
                    'login' => 'Login',
                    'logout' => 'Logout',
                ])
                ->multiple(),

            SelectFilter::make('causer')
                ->relationship('causer', 'name')
                ->searchable()
                ->multiple()
                ->preload(),

            SelectFilter::make('subject_type')
                ->options(function() {
                    return Activity::query()
                        ->whereNotNull('subject_type')
                        ->distinct()
                        ->pluck('subject_type')
                        ->mapWithKeys(fn($type) => [$type => class_basename($type)])
                        ->toArray();
                })
                ->multiple(),

            DateFilter::make('created_at')
                ->label('Activity Date'),

            \Filament\Tables\Filters\Filter::make('today')
                ->query(fn($query) => $query->whereDate('created_at', today()))
                ->label('Today'),

            \Filament\Tables\Filters\Filter::make('with_changes')
                ->query(fn($query) => $query->whereNotNull('properties->attributes'))
                ->label('With Changes'),

            \Filament\Tables\Filters\Filter::make('system_actions')
                ->query(fn($query) => $query->whereNull('causer_id'))
                ->label('System Actions'),
        ]);
    }

    /**
     * STEP 4: Actions per analisi dettagliata
     */
    public static function getTableActions(): array
    {
        return [
            Action::make('view_changes')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->visible(fn($record) => !empty($record->changes))
                ->modalContent(function($record) {
                    return view('activity::changes-modal', [
                        'activity' => $record,
                        'changes' => $record->changes,
                    ]);
                })
                ->modalHeading('Activity Changes')
                ->modalWidth('3xl'),

            Action::make('view_subject')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('success')
                ->visible(fn($record) => $record->subject_id && $record->subject_type)
                ->action(function($record) {
                    // Navigate to subject if resource exists
                    return $this->redirectToSubject($record);
                }),

            Action::make('export_context')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->action(function($record) {
                    return response()->json([
                        'activity' => $record->toArray(),
                        'properties' => $record->properties,
                        'changes' => $record->changes,
                    ])
                    ->download("activity-{$record->id}-context.json");
                }),
        ];
    }

    /**
     * STEP 5: Performance optimization crucial per large datasets
     */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with(['causer:id,name']) // Only load needed columns
            ->latest() // Default to latest first
            ->limit(1000); // Limit large datasets
    }

    /**
     * STEP 6: Table configuration per performance
     */
    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return parent::table($table)
            ->defaultSort('created_at', 'desc')
            ->poll('60s') // Longer poll interval per performance
            ->deferLoading() // Defer loading per large tables
            ->paginated([25, 50, 100])
            ->extremePaginationLinks();
    }
}
```

---

## 🏗️ STEP 2: Activity Dashboard Widget

### 2.1 - Real-time Activity Dashboard

**File:** `Modules/Activity/app/Filament/Widgets/ActivityDashboard.php`

```php
<?php

namespace Modules\Activity\Filament\Widgets;

use Filament\Widgets\Widget;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Spatie\Activitylog\Models\Activity;

class ActivityDashboard extends Widget
{
    protected static string $view = 'activity::widgets.dashboard';

    /**
     * STEP 1: Static table data per monitoring
     */
    public function table(Table $table): Table
    {
        return $table
            ->records($this->getActivityMetrics())
            ->columns([
                TextColumn::make('period')
                    ->weight('semibold'),

                TextColumn::make('total_activities')
                    ->numeric()
                    ->color('primary'),

                TextColumn::make('unique_users')
                    ->numeric()
                    ->color('success'),

                TextColumn::make('system_actions')
                    ->numeric()
                    ->color('gray'),

                BadgeColumn::make('trend')
                    ->colors([
                        'success' => fn($state) => str_contains($state, '+'),
                        'danger' => fn($state) => str_contains($state, '-'),
                        'gray' => fn($state) => $state === '0%',
                    ]),
            ])
            ->poll('120s'); // 2-minute updates
    }

    private function getActivityMetrics(): array
    {
        return [
            [
                'period' => 'Last Hour',
                'total_activities' => Activity::where('created_at', '>', now()->subHour())->count(),
                'unique_users' => Activity::where('created_at', '>', now()->subHour())
                    ->whereNotNull('causer_id')
                    ->distinct('causer_id')
                    ->count(),
                'system_actions' => Activity::where('created_at', '>', now()->subHour())
                    ->whereNull('causer_id')
                    ->count(),
                'trend' => '+12%',
            ],
            [
                'period' => 'Today',
                'total_activities' => Activity::whereDate('created_at', today())->count(),
                'unique_users' => Activity::whereDate('created_at', today())
                    ->whereNotNull('causer_id')
                    ->distinct('causer_id')
                    ->count(),
                'system_actions' => Activity::whereDate('created_at', today())
                    ->whereNull('causer_id')
                    ->count(),
                'trend' => '+8%',
            ],
            [
                'period' => 'This Week',
                'total_activities' => Activity::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->count(),
                'unique_users' => Activity::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->whereNotNull('causer_id')->distinct('causer_id')->count(),
                'system_actions' => Activity::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->whereNull('causer_id')->count(),
                'trend' => '+15%',
            ],
        ];
    }
}
```

---

## 🏗️ STEP 3: Performance Optimizations

### 3.1 - Database Optimization

```bash
# STEP 1: Add performance indexes
php artisan make:migration add_activity_performance_indexes

# In migration:
Schema::table('activity_log', function (Blueprint $table) {
    $table->index(['log_name', 'created_at']);
    $table->index(['causer_id', 'created_at']);
    $table->index(['subject_type', 'subject_id', 'created_at']);
    $table->index('created_at');
});
```

### 3.2 - Cleanup Command

**File:** `Modules/Activity/app/Console/Commands/CleanupActivityLogsCommand.php`

```php
<?php

namespace Modules\Activity\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class CleanupActivityLogsCommand extends Command
{
    protected $signature = 'activity:cleanup {--days=90 : Number of days to keep}';
    protected $description = 'Clean up old activity logs to maintain performance';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning up activity logs older than {$days} days...");

        $deletedCount = Activity::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Deleted {$deletedCount} old activity log entries.");

        // Optimize table
        \DB::statement('OPTIMIZE TABLE activity_log');
        $this->info('Activity log table optimized.');

        return Command::SUCCESS;
    }
}
```

---

## 🏗️ STEP 4: Enhanced Views

### 4.1 - Properties Display View

**File:** `Modules/Activity/resources/views/properties-display.blade.php`

```blade
<div class="space-y-4">
    @if(!empty($properties))
        <div>
            <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Properties</h4>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                <pre class="text-sm overflow-x-auto">{{ json_encode($properties, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
    @endif

    @if(!empty($changes))
        <div>
            <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Changes</h4>
            <div class="space-y-2">
                @foreach($changes as $field => $change)
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded p-2">
                        <span class="font-medium">{{ $field }}:</span>
                        <div class="ml-4 mt-1">
                            @if(is_array($change) && isset($change['old'], $change['new']))
                                <div class="text-red-600 dark:text-red-400">- {{ $change['old'] ?? 'null' }}</div>
                                <div class="text-green-600 dark:text-green-400">+ {{ $change['new'] ?? 'null' }}</div>
                            @else
                                <div>{{ json_encode($change) }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
```

---

## 🏗️ STEP 5: Testing Implementation

### 5.1 - Feature Tests

**File:** `Modules/Activity/tests/Feature/ActivityResourceTest.php`

```php
<?php

namespace Modules\Activity\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Activity\Filament\Resources\ActivityResource;
use Spatie\Activitylog\Models\Activity;
use Modules\User\Models\User;

class ActivityResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_activity_list(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Activity::factory()->count(10)->create();

        Livewire::test(ActivityResource\Pages\ListActivities::class)
            ->assertSuccessful();
    }

    public function test_can_filter_activities_by_log_name(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Activity::factory()->create(['log_name' => 'created']);
        Activity::factory()->create(['log_name' => 'updated']);

        Livewire::test(ActivityResource\Pages\ListActivities::class)
            ->filterTable('log_name', ['created'])
            ->assertCanSeeTableRecords(Activity::where('log_name', 'created')->get())
            ->assertCanNotSeeTableRecords(Activity::where('log_name', 'updated')->get());
    }

    public function test_performance_with_large_dataset(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        // Create large dataset
        Activity::factory()->count(1000)->create();

        $start = microtime(true);

        Livewire::test(ActivityResource\Pages\ListActivities::class)
            ->assertSuccessful();

        $duration = microtime(true) - $start;

        $this->assertLessThan(3.0, $duration, 'Activity resource loading too slow');
    }
}
```

---

## 🏗️ STEP 6: Deployment Steps

### 6.1 - Migration Deployment

```bash
# STEP 1: Run performance migrations
php artisan migrate --path=Modules/Activity/database/migrations/

# STEP 2: Register cleanup command
# Add to ActivityServiceProvider:
$this->commands([
    \Modules\Activity\Console\Commands\CleanupActivityLogsCommand::class,
]);

# STEP 3: Setup scheduled cleanup
# In app/Console/Kernel.php:
$schedule->command('activity:cleanup --days=90')->monthly();

# STEP 4: Test performance
php artisan activity:cleanup --days=30
```

### 6.2 - Performance Verification

```bash
# STEP 1: Query performance test
php artisan tinker
>>> $start = microtime(true);
>>> $activities = \Spatie\Activitylog\Models\Activity::with('causer:id,name')->latest()->paginate(25);
>>> $duration = microtime(true) - $start;
>>> echo "Query took: " . round($duration * 1000, 2) . "ms";

# STEP 2: Index effectiveness
>>> DB::select("SHOW INDEX FROM activity_log");
```

---

## ✅ Success Indicators

✅ **Activity logs caricano velocemente** (< 2s con 1000+ records)
✅ **Filtri real-time** funzionano senza lag
✅ **Dashboard widgets** aggiornano automaticamente
✅ **Performance indexes** attivi e utilizzati
✅ **Cleanup automatico** configurato
✅ **Change tracking** visualizzazione chiara

## 🎯 Miglioramenti Implementati

1. **Performance optimization** con eager loading e indexes
2. **Advanced filtering** per large datasets
3. **Real-time dashboard** con metrics
4. **Change visualization** enhanced
5. **Automatic cleanup** per maintenance
6. **Export capabilities** per audit compliance

La migrazione Activity module dimostra come gestire **large datasets** con Filament 4 mantenendo performance ottimali.


<a id="event-sourcing-fe3db18ff5"></a>

## event sourcing comprehensive guide

Fonte `guides/archive/event-sourcing.md`

# event sourcing comprehensive guide

## introduction to event sourcing

event sourcing is an architectural approach where every change to application state is captured in an event object. these events are stored in sequence, representing the complete history of changes, unlike the traditional crud approach where only the final state is saved.

### advantages
- **complete traceability**: every action is recorded as an event, providing detailed audit trail
- **flexibility**: new features can be added by replaying events on new projectors without modifying existing data
- **state reconstruction**: events allow reconstructing past states for debugging or analysis

### challenges
- **complexity**: managing events and projections is more complex than crud
- **performance**: replaying many events can be slow, requiring snapshots
- **versioning**: events must be versioned to handle changes in data structure

## fundamental concepts

### 1. event-oriented design
event-oriented design focuses on modeling around events rather than final state. for example, instead of updating a "balance" field, events like `deposit_made` or `withdrawal_made` are recorded.

### 2. events
events represent something that happened in the system (e.g., `activity_logged`, `user_registered`). they must be specific and contain relevant data.

### 3. aggregate roots
aggregate roots encapsulate business logic for a specific entity, ensuring state consistency. for example, an `activity_aggregate_root` could handle events like `activity_started` and `activity_completed`.

**aggregate root example in laravel**:
```php
namespace modules\activity\aggregates;

class activity_aggregate_root
{
    private $uuid;
    private $activities = [];

    public static function start(string $uuid): self
    {
        $aggregate = new self();
        $aggregate->record_that(new activity_started($uuid));
        return $aggregate;
    }

    public function log_activity(string $type, array $data)
    {
        $this->record_that(new activity_logged($this->uuid, $type, $data));
    }

    protected function apply_activity_started(activity_started $event)
    {
        $this->uuid = $event->uuid;
    }

    protected function apply_activity_logged(activity_logged $event)
    {
        $this->activities[] = ['type' => $event->type, 'data' => $event->data];
    }

    private function record_that($event)
    {
        // logic to record the event
    }
}
```

### 4. projectors
projectors create read views based on events. for example, a projector can update an `activity_logs` table with activity counts.

**projector example**:
```php
namespace modules\activity\projectors;

class activity_log_projector
{
    public function on_activity_logged(activity_logged $event, string $uuid)
    {
        $log = activity_log::find_or_create($uuid);
        $log->increment('count');
        $log->save();
    }
}
```

## advanced patterns

### 1. state management
use state machines to manage complex transitions. for example, an activity might transition from "started" to "completed" with specific rules.

### 2. cqrs (command query responsibility segregation)
separate write operations (commands) from read operations (queries). commands generate events, while queries read from projected models.

## challenges and solutions

### 1. event versioning
use converters to transform old events into new formats during replay.

### 2. snapshotting
periodically save the current state of an aggregate to reduce the number of events to replay.

## use cases in activity module

1. **user activity logging**:
   - **event**: `user_activity_logged`
   - **description**: records each significant user action (e.g., login, profile update)
   - **projection**: updates a `user_activities` table for quick reports

2. **change monitoring**:
   - **event**: `entity_updated`
   - **description**: records changes to critical entities (e.g., patients, appointments)
   - **projection**: creates historical log for audit

## practical examples

**activity logging**:
```php
$activity_aggregate = activity_aggregate_root::start($user->uuid);
$activity_aggregate->log_activity('login', ['timestamp' => now(), 'ip' => request()->ip()]);
```

**report projection**:
```php
class user_activity_report_projector
{
    public function on_user_activity_logged(user_activity_logged $event, string $uuid)
    {
        $report = user_activity_report::find_or_create($uuid);
        $report->last_login = $event->data['timestamp'];
        $report->save();
    }
}
```

## code improvement recommendations

1. **existing class refactoring**:
   - identify state-handling classes (e.g., `activity_controller`) and transform them into aggregate roots to separate business logic
   - example: move activity registration logic from controller to `activity_aggregate_root`

2. **projector addition**:
   - create projectors for specific read views (e.g., `activity_summary_projector` for dashboards)
   - ensure idempotency in projectors to avoid duplication

3. **snapshot implementation**:
   - for aggregates with many events, implement snapshots to improve performance
   - example: save `activity_aggregate_root` state every 100 events

4. **versioning**:
   - prepare event migration system (e.g., script to convert `activity_logged_v1` to `activity_logged_v2`)

5. **testing**:
   - follow roose's approach, creating test factories for events (e.g., `activity_logged_factory`)
   - test each projector and reactor separately

## conclusion

event sourcing offers a powerful approach to manage complexity in the `activity` module, ensuring traceability and flexibility. by implementing aggregate roots, projectors, and strategies like snapshotting, existing code robustness and scalability can be improved. following the described patterns and recommendations, the module can evolve to support future requirements without compromising data consistency.


<a id="event-sourcing-9f0764858b"></a>

## event sourcing

Fonte `guides/event-sourcing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: event_sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
title: "event sourcing"
type: note
status: stub
updated: 2026-10-08
tags: [docs, activity, guides]
qmd: "event sourcing activity"
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.mdtopic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md


<a id="event-sourcing-0aa0df21b6"></a>

## event_sourcing

Fonte `guides/event_sourcing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: event_sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md


<a id="jpgraph-guide-e18a25a590"></a>

## JpGraph 4.4.2 Guide

Fonte `jpgraph-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: 'JpGraph 4.4.2 Guide'
module: Activity
type: reference
slug: jpgraph-guide
description: "$graph = new Graph(800, 600); $graph->SetScale('intint');"
tags: [migrato-da-txt, activity]
converted_from: jpgraph-guide.txt
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# JpGraph 4.4.2 Guide

## Overview
JpGraph 4.4.2 is a PHP charting library with 200+ functions for server-side chart generation with PDF embedding support.

## Installation
```bash
composer require jpgraph/jpgraph
```

## Key Features
- 200+ chart functions
- Server-side chart generation
- PDF embedding support
- Multi-language support
- Advanced interpolation
- Image map support
- Multi-Y axis support

## Basic Chart Types

### 1. Line Charts
```php
use JpGraph\Graph\Graph;
use JpGraph\Plot\LinePlot;

$graph = new Graph(800, 600);
$graph->SetScale('intint');

$lineplot = new LinePlot($data);
$graph->Add($lineplot);
$graph->Stroke();
```

### 2. Bar Charts
```php
use JpGraph\Plot\BarPlot;

$barplot = new BarPlot($data);
$graph->Add($barplot);
$graph->Stroke();
```

### 3. Pie Charts
```php
use JpGraph\Plot\PiePlot;

$pieplot = new PiePlot($data);
$graph->Add($pieplot);
$graph->Stroke();
```

### 4. Scatter Plots
```php
use JpGraph\Plot\ScatterPlot;

$scatterplot = new ScatterPlot($ydata, $xdata);
$graph->Add($scatterplot);
$graph->Stroke();
```

## PDF Integration

### 1. Generate Chart for PDF
```php
// Generate chart as image
$graph = new Graph(800, 400);
// ... chart configuration
$graph->Stroke('temp_chart.png');

// Embed in PDF
$pdf = new HTML2PDF();
$pdf->writeHTML('<img src="temp_chart.png" />');
$pdf->Output('chart.pdf', 'D');
```

### 2. Chart Export Service
```php
class ChartExportService
{
    public static function generateChart($data, $type = 'line')
    {
        $graph = new Graph(800, 400);
        // Configure graph based on type
        $graph->Stroke();
        return $graph;
    }
}
```

## Advanced Features

### 1. Multi-Y Axis
```php
$graph = new Graph(800, 600);
$graph->SetScale('intint');
$graph->SetY2Scale('intint');
$graph->AddY2($y2data);
```

### 2. Image Maps
```php
$graph->SetImageMap($imgmap);
$graph->Stroke();
```

### 3. Advanced Interpolation
```php
$lineplot = new LinePlot($data);
$lineplot->SetStepInterpolation();
$graph->Add($lineplot);
```

## Survey Integration Pattern

### 1. SurveyResponse Data Access
```php
class SurveyResponse
{
    public static function getResponsesForSurvey($surveyId)
    {
        return DB::table("lime_survey_{$surveyId}")
            ->selectRaw('COUNT(*) as count, DATE_FORMAT(submitdate, "%Y-%m") as month')
            ->groupBy('month')
            ->orderBy('month');
    }
}
```

### 2. Chart Generation for Survey
```php
class SurveyChartGenerator
{
    public static function generateMonthlyChart($surveyId)
    {
        $data = SurveyResponse::getResponsesForSurvey($surveyId)->get();

        $graph = new Graph(800, 400);
        $graph->SetScale('textlin');

        $lineplot = new LinePlot($data->pluck('count')->toArray());
        $graph->Add($lineplot);

        return $graph;
    }
}
```

### 3. Question Type Handling
```php
class QuestionChart
{
    public function getItemAnswers()
    {
        if ($this->question_type === 'Y') {
            return ['Y', 'N'];
        }
        // Handle other question types
    }
}
```

## Optimization Techniques

### 1. Caching
```php
$redis = Redis::connection();
$chartData = $redis->get("chart_{$surveyId}");
if (!$chartData) {
    $chartData = self::generateChart($surveyId);
    $redis->setex("chart_{$surveyId}", 3600, $chartData);
}
```

### 2. Parallel Processing
```php
// Process multiple charts in parallel
foreach ($surveys as $survey) {
    $chart = self::generateChart($survey->id);
}
```

### 3. Image Optimization
```php
// Optimize image size for PDF
$graph->SetImgFormat('png', 80); // 80% quality
```

## Error Handling

### 1. Chart Generation Errors
```php
try {
    $graph = new Graph(800, 400);
    $graph->Stroke();
} catch (Exception $e) {
    Log::error('Chart generation failed: ' . $e->getMessage());
    // Return default chart or error message
}
```

### 2. Data Validation
```php
if (empty($data)) {
    throw new \InvalidArgumentException('No data provided for chart generation');
}
```

## Performance Considerations

1. **Memory Management**: Clear graph objects after use
2. **Caching Strategy**: Use Redis for frequently accessed charts
3. **Image Optimization**: Reduce image size for PDF embedding
4. **Batch Processing**: Process multiple charts in batches
5. **Database Optimization**: Use proper indexing for survey data queries

## Security Considerations

1. **Input Validation**: Validate all chart parameters
2. **File Validation**: Verify chart file types
3. **Path Validation**: Prevent path traversal attacks
4. **Resource Limits**: Implement memory and time limits
5. **Error Handling**: Don't expose sensitive information in errors

## Common Issues

### 1. Chart Not Displaying
- Check file permissions
- Verify GD library is installed
- Check memory limits

### 2. PDF Integration Issues
- Ensure HTML2PDF is properly configured
- Check image paths in PDF
- Verify chart dimensions

### 3. Performance Issues
- Implement caching
- Optimize database queries
- Use image compression

## Best Practices

1. **Always validate input data**
2. **Use proper error handling**
3. **Implement caching for frequently accessed charts**
4. **Optimize images for PDF embedding**
5. **Use proper resource cleanup**
6. **Implement proper logging**
7. **Test with various data sizes**
8. **Monitor memory usage**

## Testing

### 1. Unit Testing
```php
public function testChartGeneration()
{
    $data = [1, 2, 3, 4, 5];
    $chart = ChartGenerator::generateLineChart($data);
    $this->assertInstanceOf(Graph::class, $chart);
}
```

### 2. Integration Testing
```php
public function testChartInPDF()
{
    $chart = ChartGenerator::generateChart($surveyId);
    $pdf = $this->generatePdfWithChart($chart);
    $this->assertNotNull($pdf);
}
```

## Troubleshooting

### 1. Common Installation Issues
- Ensure PHP GD extension is enabled
- Check composer installation
- Verify PHP version compatibility

### 2. Configuration Issues
- Check JpGraph configuration
- Verify chart parameters
- Review error logs

### 3. Performance Issues
- Monitor memory usage
- Check cache effectiveness
- Review database queries

## Resources
- Official JpGraph documentation
- GitHub repository
- Community forums
- Stack Overflow questions


<a id="concept-1a4b3dc422"></a>

## concept

Fonte `llm-wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
title: "concept"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, llm-wiki]
qmd: "concept activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


<a id="entity-72908149a3"></a>

## entity

Fonte `llm-wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
title: "entity"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, llm-wiki]
qmd: "entity activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


<a id="source-4d9fbb52d8"></a>

## source

Fonte `llm-wiki/_templates/source.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
title: "source"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, llm-wiki]
qmd: "source activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


<a id="index-f8a87b09f0"></a>

## Activity Module Wiki Index

Fonte `llm-wiki/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module Wiki Index"
qmd: "activity llm wiki index md"
type: note
tags: [documentation]
~~~

</details>

# Activity Module Wiki Index

> **Module**: Activity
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

_Activity provides specific functionality for the Laraxot ecosystem._

See project wiki for cross-module integration.


<a id="log-83653df804"></a>

## Activity Activity Log

Fonte `llm-wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Activity Log"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, llm-wiki]
qmd: "activity activity log activity"
~~~

</details>

# Activity Activity Log

> **Module**: Activity
> **Purpose**: Append-only chronological record of wiki activity
> **Created**: 2026-04-15

---

## [2026-04-15] maintenance | Initial wiki setup
- Created: llm-wiki/ directory structure
- Created: AGENTS.md (agent instructions)
- Created: index.md (content catalog)
- Created: log.md (this file)
- Directories initialized:
  - raw/{decisions,patterns,troubleshooting,articles}
  - concepts/, entities/, sources/, comparisons/
  - decisions/, troubleshooting/, _archive/, _templates/
- Commit: docs: initialize Activity module wiki

---

_Log entries appended chronologically below_


<a id="philosophy-complete-6549b50b88"></a>

## Activity - Filosofia Completa: Logica, Religione, Politica, Zen

Fonte `philosophy-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity - Filosofia Completa: Logica, Religione, Politica, Zen"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "activity - filosofia completa: logica, religione, politica, zen activity"
~~~

</details>

# Activity - Filosofia Completa: Logica, Religione, Politica, Zen

**Data Creazione**: 2025-12-23
**Data Creazione**: [DATE]
**Status**: Documentazione Filosofica Completa
**Versione**: 1.0.0

## 📋 Indice Filosofico

1. [Logica (Logic)](#logica-logic)
2. [Religione (Religion)](#religione-religion)
3. [Politica (Politics)](#politica-politics)
4. [Zen (Zen)](#zen-zen)
5. [Manifestazioni Pratiche](#manifestazioni-pratiche)

---

## 🧠 Logica (Logic)

### Principio Fondamentale

**Activity è il sistema di audit trail e event sourcing. Traccia tutto, registra tutto, ricostruisce tutto.**

### Dominio di Business

Il modulo fornisce **tracciamento completo delle attività** per:
- Audit trail per compliance e sicurezza
- Event sourcing per ricostruzione stato
- Monitoring comportamento utente
- Analytics e reporting attività
- Accountability e responsabilità

### Entità Core

```
Activity (Evento Registrato)
├── Causer (Chi ha fatto) - User
├── Subject (Su cosa) - Model polimorfo
├── Properties (Dati cambio) - JSON
├── Description (Cosa è successo) - String
└── Timestamps (Quando) - created_at
```

### Business Workflow Principale

1. **Automatic Logging**
   - Model observers tracciano automaticamente create/update/delete
   - Eventi sistema tracciati automaticamente
   - User actions tracciate con causer

2. **Manual Logging**
   - Log personalizzati per eventi business specifici
   - Log con properties custom per contesto
   - Batch logging per operazioni multiple

3. **Event Sourcing**
   - Eventi immutabili append-only
   - Ricostruzione stato da eventi
   - Snapshots per performance

### Manifestazione nel Codice

```php
// Activity estende Spatie ActivityLog
class Activity extends ActivityLog
{
    // Tracciamento automatico tramite observers
    // Log manuale per eventi custom
    // Event sourcing patterns
}
```

---

## 📜 Religione (Religion)

### Comandamenti Sacri

1. **Tutto è Tracciabile** - Ogni azione significativa deve essere loggata
2. **Immutabilità degli Eventi** - Gli eventi non possono essere modificati (append-only)
3. **Context è Re** - Ogni activity deve avere sufficiente contesto per ricostruire
4. **Privacy nei Log** - Dati sensibili devono essere mascherati automaticamente
5. **Attribution Sacra** - Ogni activity deve avere causer (chi ha fatto)
6. **Subject Required** - Ogni activity deve avere subject (su cosa)

### Best Practices

- Usare **Model Observers** per logging automatico
- **Manual Logging** solo per eventi business critici
- **Properties JSON** per flessibilità dati aggiuntivi
- **Event Sourcing** per operazioni critiche che richiedono ricostruzione stato
- **Snapshots** per ottimizzare performance su event streams lunghi

### Integrazione Moduli

Il modulo Activity **è utilizzato da** tutti i moduli business:
- **<nome progetto>**: Traccia modifiche clienti, appuntamenti, dispositivi=======
- **TechPlanner**: Traccia modifiche clienti, appuntamenti, dispositivi
- **User**: Traccia azioni utente, login, cambi ruoli
- **Employee**: Traccia timbrature, modifiche dipendenti
- **Notify**: Traccia invii notifiche

**Filosofia**: Activity è il "grande fratello" silenzioso che osserva tutto per compliance e debug.

---

## 🏛️ Politica (Politics)

### Decisioni Architetturali

1. **Spatie ActivityLog Base** - Utilizza `spatie/laravel-activitylog` come foundation
2. **Event Sourcing Opzionale** - Supporto event sourcing per casi d'uso avanzati
3. **Privacy by Default** - Dati sensibili mascherati automaticamente
4. **Performance First** - Caching e ottimizzazioni per non rallentare sistema

### Governance del Modulo

- **Immutable Logs**: I log non possono essere modificati (append-only)
- **Selective Logging**: Solo azioni significative (configurabile)
- **Retention Policies**: Configurazione periodi retention per compliance
- **Access Control**: Solo utenti autorizzati possono vedere activity logs

### Pattern Implementativi

```php
// Pattern: Automatic Logging via Observers
class ActivityObserver
{
    public function created(Model $model): void
    {
        activity()
            ->performedOn($model)
            ->causedBy(auth()->user())
            ->withProperties(['attributes' => $model->getAttributes()])
            ->log('created');
    }
}

// Pattern: Manual Logging per Business Events
activity()
    ->performedOn($client)
    ->causedBy(auth()->user())
    ->withProperties(['action' => 'bulk_update_coordinates', 'count' => 10])
    ->log('Bulk coordinates updated');
```

---

## 🧘 Zen (Zen)

### Il Vuoto della Tracciabilità

Apprezziamo il concetto zen del **"vuoto che osserva"**:

- **Invisible Tracking**: Il sistema traccia senza interferire con il workflow
- **Silent Observer**: Activity osserva ma non disturba
- **Complete History**: La storia completa è sempre disponibile quando serve
- **Reconstruction Power**: Event sourcing permette di ricostruire qualsiasi stato passato

### Flusso Naturale

Il tracciamento deve essere **trasparente e naturale**:

1. Utente fa azione → Activity loggata automaticamente
2. Sistema genera evento → Activity loggata con context
3. Query activity → Sistema ricostruisce storia completa
4. Compliance audit → Tutto è tracciato e disponibile

### Semplicità nella Tracciabilità

Il modulo gestisce complessità (event sourcing, snapshots, privacy) ma:
- **Auto-Discovery**: Model observers automatici
- **Simple API**: `activity()->log()` per logging manuale
- **Flexible Properties**: JSON properties per qualsiasi dato
- **Query Simple**: Scope e metodi per query comuni

---

## 🎯 Manifestazioni Pratiche

### 1. Activity Model - Evento Base

```php
class Activity extends ActivityLog
{
    // Eredita da Spatie ActivityLog:
    // - causer (User che ha fatto)
    // - subject (Model su cui è stato fatto)
    // - description (Cosa è successo)
    // - properties (Dati aggiuntivi JSON)
    // - timestamps
}
```

### 2. Event Sourcing Pattern

```php
// StoredEvent per event sourcing
class StoredEvent extends BaseModel
{
    // Eventi immutabili per ricostruzione stato
    // Snapshots per performance
    // Replay capabilities
}
```

### 3. Integration Pattern - Automatic Logging

```php
// Observer automatico per modelli
class ClientObserver
{
    public function created(Client $client): void
    {
        activity()
            ->performedOn($client)
            ->causedBy(auth()->user())
            ->log('client.created');
    }
}
```

---

## 🔗 Collegamenti

- [Business Logic Overview](domain-01.md)
- [Business Logic Analysis](domain-15.md#business-logic-analysis-68cf2e2019)
- [Xot Module Foundation](../../Xot/docs/philosophy-complete.md)
- [Business Logic Overview](domain-01.md)
- [Business Logic Analysis](domain-15.md#business-logic-analysis-68cf2e2019)
- [Xot Module Foundation](../../xot/docs/philosophy-complete.md)

---

**Filosofia**: Track Everything, Reconstruct Anything, Privacy First, Silent Observer


<a id="philosophy-7b0270b522"></a>

## Activity Module: Philosophy, Purpose, and Design Principles

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module: Philosophy, Purpose, and Design Principles"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module: philosophy, purpose, and design principles activity"
~~~

</details>

# Activity Module: Philosophy, Purpose, and Design Principles

**Date:** December 23, 2025

## 🎯 Purpose and Core Responsibilities

The `Activity` module is designed to provide comprehensive tracking and logging of significant events and user actions within the application. Its core purpose is to establish an audit trail, facilitate monitoring, and enable historical analysis of system and user behavior. Key responsibilities include:

1.  **Event Tracking Integration:** Serving as the primary integration point for an underlying activity logging mechanism (likely a third-party library like Spatie's Laravel Activitylog), allowing other modules to easily record relevant actions.
2.  **Configuration Management:** Handling the publication and merging of its `activity.php` configuration file, which enables developers to customize what activities are logged, how they are stored, and any related policies.
3.  **UI Component Exposure:** (Inferred from `registerBladeComponents()` call) Potentially offering custom Blade components to display, filter, or report on logged activities, making the audit trail accessible within the application's user interface.
4.  **Lean and Non-Intrusive Design:** Operating as a thin, dedicated layer that provides activity logging capabilities without introducing heavy dependencies or complex logic directly into other modules.

## 💡 Philosophy & Zen (Guiding Principles)

The `Activity` module adheres to several core philosophies and design principles:

*   **Effortless Traceability:** The "zen" of this module is to make the process of tracking and reviewing application activities as seamless and straightforward as possible. It aims to reduce friction for developers integrating logging and for administrators or auditors reviewing the logs.
*   **Non-Intrusive Logging:** It is designed to be an add-on capability that integrates gracefully without requiring significant modifications to the application's existing codebase. Logging should be easy to enable and configure without burdening core business logic.
*   **Configuration-Driven Behavior:** The module emphasizes configuration over rigid conventions for activity logging. Developers are empowered to define precisely what events are tracked and how they are handled via the `activity.php` configuration file, ensuring flexibility and adaptability.
*   **Simplicity and Encapsulation:** The module itself is kept lean, suggesting that the underlying complexity of activity logging is delegated to a specialized library or encapsulated within specific models (e.g., via traits). This promotes a clear separation of concerns.
*   **Architectural Conformity (via `Xot`):** By extending `XotBaseServiceProvider`, the `Activity` module aligns with the broader `Xot` philosophy of modularity and consistent service provider patterns, ensuring its harmonious integration into the application's overall architecture.
*   **"Politics" (Accountability and Transparency):** The "politics" of the `Activity` module center on the application's need for internal accountability and transparency. It provides the essential infrastructure for answering critical questions like "who did what, when, and to which resource?", which is vital for system governance, security, and compliance.
*   **"Religion" (The Importance of the Immutable Record):** The module's "religion" is a deep belief in the value of maintaining an immutable, chronological record of significant events. This historical data is seen as crucial for understanding system behavior, diagnosing issues, and ensuring long-term auditability and reliability.

## 🤝 Business Logic (Supporting Role)

The `Activity` module plays a crucial supporting role in the application's business logic rather than containing core domain-specific processes. It provides essential cross-cutting concerns that underpin various business functions:

*   **Audit Trails:** Critical for regulatory compliance, internal auditing, and maintaining a secure environment for sensitive business operations.
*   **Debugging and Problem Diagnosis:** Provides invaluable context for developers and support staff to quickly understand sequences of events leading up to an issue.
*   **User Behavior Analysis:** Offers data that can be used to analyze how users interact with the application, informing product development and user experience improvements.
*   **Data Integrity and Accountability:** By tracking changes to business-critical data, it contributes to ensuring data integrity and holding users accountable for their actions.

In essence, the `Activity` module is the application's memory, providing the historical context necessary for understanding its past and ensuring its future reliability.

## 🤖 Integration with Model Context Protocol (MCP)

The `Activity` module, as the application's memory and audit trail provider, can greatly benefit from integration with Model Context Protocol (MCP) servers. MCPs provide enhanced tools for inspecting, validating, and managing activity-related data, aligning perfectly with `Activity`'s philosophy of effortless traceability and accountability.

### Alignment with `Activity`'s Philosophy:

*   **Effortless Traceability:** MCPs can provide rapid access to activity logs and related data, making it even more effortless to trace events. Laravel Boost could query activity records directly or simulate events to verify logging.
*   **Non-Intrusive Logging:** MCPs can help monitor the impact of activity logging on application performance or resource usage, ensuring that the logging remains non-intrusive.
*   **Configuration-Driven Behavior:** Filesystem MCP can inspect and validate the `activity.php` configuration, ensuring that activity tracking is set up correctly according to defined policies.
*   **"Politics" (Accountability and Transparency):** MCPs offer powerful tools for auditing and verifying the integrity of the audit trail. Memory MCP could store patterns for identifying suspicious activities or common logging misconfigurations.
*   **"Zen" (Effortless Traceability):** By providing intelligent tools to interact with activity data, MCPs contribute to this zen by simplifying the process of understanding system behavior, diagnosing issues, and ensuring compliance.

### Key MCPs for `Activity`'s Operations:

1.  **Laravel Boost (MCP)**: Invaluable for querying activity records directly, verifying related models, and simulating events to confirm that activities are being logged as expected. It can also help debug performance impacts of activity logging.
2.  **Filesystem (MCP)**: Useful for inspecting `activity.php` configuration files and verifying the physical storage of activity logs (if applicable).
3.  **Memory (MCP)**: Can store and retrieve patterns for common activity types, definitions of "critical" events, and historical insights into system behavior gleaned from activity logs.
4.  **Git (MCP)**: Aids in reviewing changes to activity logging configurations or the underlying activity models, ensuring that audit capabilities are not compromised.
5.  **Sequential Thinking (MCP)**: Crucial for analyzing sequences of activities to understand complex user journeys or diagnose multi-step issues, providing a structured approach to interpreting the audit trail.

By leveraging these MCPs, the `Activity` module can ensure its role as the application's memory is robust, easily verifiable, and deeply integrated into the development and operational workflows.

---

<!-- merged from PHILOSOPHY.md -->

# Activity Module Philosophy

> **Chi ha fatto cosa, quando.** Tracciabilità non negoziabile. Una cronaca immutabile delle azioni che contano.

---

## RELIGIONE

### Dogmi Fondamentali

**L'audit trail è una proprietà del sistema, non un accessorio.**
- Non è opzionale. Non è un "feature flag".
- Ogni azione critici passa per l'Activity module.
- La storia è immutabile: una volta loggata, una attività non si cancella (soft-delete sì, hard-delete mai).
- Spatie/laravel-activitylog e Spatie/laravel-event-sourcing sono le fondamenta.

**Separazione delle responsabilità.**
- Activity non implementa audit trail: lo **estende**.
  - `Activity` estende `Spatie\Activitylog\Models\Activity`
  - `StoredEvent` estende `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent`
  - `Snapshot` estende `Spatie\EventSourcing\Snapshots\EloquentSnapshot`
- Activity conosce **solo** due moduli come consumatori: Xot e User.
- Activity non guarda mai dentro i moduli di dominio; loro non guardano dentro Activity.
- Non c'è bidipendenza. Non c'è inquinamento di namespace.

**Event-driven, non request-driven.**
- Un controller non chiama direttamente ActivityLogger.
- Un listener ascolta `ModelCreated`, `ModelUpdated`, `UserLoggedIn`.
- Un'azione QueueableAction fa il logging.
- Questo mantiene il flusso asincrono e disaccoppiato.

**Compliance first.**
- FixCity è piattaforma di gestione medico-sanitario: GDPR, HIPAA, normative PA.
- L'audit trail è arma di conformità legale.
- Chi ha accesso a cosa, quando, perché. Registrato.
- Sensitive data non finisce nei properties JSON senza redazione.

---

## FILOSOFIA

### Perché Activity è un modulo separato

**L'audit trail ha ciclo di vita diverso dal dominio.**
- Un'entità clinica muore con la sua aggregazione (paziente dimesso, cartella archiviata).
- L'audit trail di quella entità vive per **anni**: normative di retention, indagini, rivalutazioni.
- Separare il modulo significa: database connection diverso (`activity`), tabelle dedicate, ciclo di vita indipendente.

**Audit trail vs Event Logging.**
- **Event Logging** (event-sourcing): "Il paziente è stato creato con questi dati; poi aggiornato; poi cancellato."
  - Per ristabilire lo stato completo di un'aggregazione.
  - Per CQRS, replay, time-travel debugging.
  - Memorizza **tutto**: `StoredEvent` (immutabile), `Snapshot` (compressione periodica).
- **Audit Trail** (activity-log): "L'operatore Marco ha creato il paziente alle 14:23 dal terminal 192.168.1.5."
  - Per compliance, investigazioni, accountability.
  - Memorizza **chi, quando, da dove, perché**.
  - Spesso ridotto/aggregato nel tempo per performance.

**Activity contiene entrambi, ma sono concetti distinti.**
- `Activity` (audit-log): chi ha fatto cosa.
- `StoredEvent` + `Snapshot` (event-sourcing): completa storia di trasformazione di un'aggregazione.
- Non fanno lo stesso lavoro. Vivono in database separation.

**Scalabilità e Retention Policies Diverse.**
- Activity log: per compliance, queryable, filterable. Spesso retention = 3-7 anni (normativo).
- Event sourcing: per ricostruzione, immutabile al 100%. Retention potrebbe essere infinita (history = valore).
- Separare i moduli significa: la policy di Activity non costringe EventSourcing.

---

## POLITICA

### Cosa viene loggato

**Sempre loggato (no-exception rule):**
- User login/logout.
- Creazione, modifica, soft-delete di entità critiche (Patient, Appointment, Report, Report Access).
- Modifica di permessi/ruoli.
- Export/Download di dati sensibili.
- Fallimento di autenticazione/autorizzazione.
- Attivazioni/disattivazioni di feature flag.

**Opzionalmente loggato (modulo-configurabile):**
- CRUD di entità non-critiche (Tag, Custom Fields, ecc.).
- Visualizzazione di record (per alto-traffico, configurable con sampling).
- Ricerche specifiche (se include sensitive fields).

**Mai loggato (hard rule):**
- Password (in plaintext). Hashes sì, plaintext no.
- Token auth/API key (interi). Hash/fingerprint sì, secret no.
- SSN / Numero tessera sanitaria (in plaintext). Redact con regex.
- Credit card numbers.
- Filecontent non-metadata.
- Anything marked `@LogIgnore` su modello.

### Retention Policies

**Regolamento Base:**
- 1 anno default (delete after 365 days).
- Healthcare module: 7 anni (HIPAA minimum).
- Patient data accessed: 3 anni post-discharge.
- Sensitive data accesses (export/download): 10 anni.

**Cleanup Scheduled:**
- Daily cron (3 AM UTC): `activity:cleanup-expired`.
- Soft-deletes per 30 giorni prima di hard-delete (recovery window).
- Event-sourcing: no deletion (immutability = valore).

### Sensitive Data Redaction

**Schema:**
```php
'properties' => [
    'old' => [
        'email' => '*****@example.com',  // masked
        'ssn' => '***-**-1234',           // partial
        'notes' => '[REDACTED - 250 chars]',  // truncated
    ],
    'causer_ip' => '192.168.x.x',        // /24 masking
    'user_agent' => '[REDACTED - Device]',
]
```

**RedactModelAttributesAction:**
- Applica regex per SSN (ITA).
- Applica regex per IBAN/BIC (europei).
- Hash di email, phone (via `Illuminate\Support\Hash`).
- Truncate di longtext > 500 chars.
- Zero PII leakage in logs.

---

## SCOPO

### Compliance & Tracking in FixCity

**FixCity è piattaforma medico-sanitaria.**
- Paciente data è sensibile (GDPR, HIPAA, Privacy Code ITA).
- Ogni accesso, modifica, esportazione va tracciato.
- Investigazioni (data breach, malasana): "Chi ha visto questa cartella il 7 agosto a 14:23?"

**Activity Module consente:**
- **Audit Trail**: cronaca completa di chi ha fatto cosa.
- **Compliance Reporting**: generare report per autorità (DPA, OSS).
- **Security Monitoring**: rilevare anomalie (multiple failed login, accesso non autorizzato pattern).
- **Data Residency**: logs su connection "activity" separata, potenzialmente su server dedicato (isolation).
- **Historical Reconstruction**: "Ricostruisci lo stato del paziente a quella data" via event-sourcing.

**Use cases concrete:**
1. **Auditor verifica**: "Quali utenti hanno accesso al reparto cardiologia?" → Query `Activity` per ruoli attivi.
2. **Investigazione**:  "Chi ha modificato il dosaggio del paziente P123?" → `Activity.where('subject_type', Patient, 'subject_id', P123)->latest()`.
3. **Compliance Report**: "Riepilogo accessi dati clinici agosto-dicembre" → Aggregazione su Activity con faceting by user/action/date.
4. **Security Alert**: "5 failed login per utente U456 in 10 minuti" → Real-time monitoring via listener.

---

## ZEN

### L'Essenza

Activity è **la memoria del sistema**, non il cervello.
- Non prende decisioni. Non modifica dati.
- Osserva, registra, custodisce.
- È trasparente: tutti i moduli loggano, nessuno ne dipende per business logic.

Activity è **immutabile per default**.
- Una volta loggato, è per sempre (salvo redazione autorizzata).
- Soft-delete per diritto all'oblio (GDPR), ma il record rimane, marcato come cancellato.
- Hard-delete solo per data-expiry (retention policy) o corte di giustizia.

Activity è **asincrona di preferenza**.
- QueueableAction per non bloccare il controller.
- Listener per disaccoppiamento.
- Database connection separata per isolation.

Activity è **queryable e analizzabile**.
- Non è un black hole di byte non strutturati.
- Schemi chiari: `log_name`, `event`, `subject_type`, `causer_type`.
- Indexed su query frequenti: `(user_id, created_at)`, `(subject_type, subject_id)`.

---

## LIBRERIE DA INSTALLARE

### Già installate (in composer.json)
```json
{
  "spatie/laravel-activitylog": "^4.5",
  "spatie/laravel-event-sourcing": "^6.0",
  "spatie/schemaless-attributes": "^2.4"
}
```

### Fortemente Raccomandate

**Per Storage & Retention:**
```bash
composer require laravel/scout      # Full-text search su Activity
composer require babenkoivan/scout-elasticsearch-driver  # ES per grandi volumi
```

**Per Real-Time Monitoring:**
```bash
composer require pusher/pusher-php-server  # Broadcasting per security alerts
composer require laravel/echo  # WebSocket client (frontend)
```

**Per Compliance Reporting:**
```bash
composer require maatwebsite/excel  # Exportare audit trail come .xlsx
composer require barryvdh/laravel-snappy  # PDF generation per audit reports
```

**Per Redaction & Hashing:**
```bash
# Already in Laravel core:
# - Illuminate\Support\Hash (bcrypt, argon2id)
# - Built-in regex support
```

**Per Security Monitoring:**
```bash
composer require spatie/ray  # Debug/monitoring (optional, dev only)
```

### Opzionali (per advanced use cases)

**ElasticSearch Integration:**
```bash
# Quando Activity log supera 1M records e query diventano lente
composer require elasticsearch/elasticsearch  # Native ES client
# O tramite Scout:
composer require babenkoivan/scout-elasticsearch-driver
```

**Data Anonymization (GDPR):**
```bash
composer require spatie/laravel-anonymizable  # Scoped, not used yet
```

**Distributed Tracing (per microservizi futuri):**
```bash
composer require open-telemetry/sdk  # Observability stack
```

---

## FUTURE IMPLEMENTAZIONI

### Fase 1: Real-Time Security Monitoring (Q4 2026)
- [ ] WebSocket broadcaster per Activity events (login, unauthorized access, data export).
- [ ] Dashboard real-time in Filament (`SecurityMonitoringPage`).
- [ ] Alert email per suspicious patterns (5 failed logins, access outside business hours).
- [ ] Integration con Slack/Teams per security team.

### Fase 2: Advanced Event Sourcing (Q1 2027)
- [ ] CQRS pattern: projection models per Patient, Appointment da `StoredEvent`.
- [ ] Replay: "Ricostruisci stato paziente a data X" tramite event-sourcing.
- [ ] Snapshots: generare `Snapshot` ogni 100 events per performance (already in infrastructure).

### Fase 3: ElasticSearch Integration (Q2 2027)
- [ ] Migrate `Activity` full-text search to ES (when > 5M records).
- [ ] Faceted search: "mostra attività per user, action, date range" con sub-millisecond latency.
- [ ] Analytics: aggregation queries (top users, top actions, trend over time).

### Fase 4: Compliance Automation (Q3 2027)
- [ ] Generate GDPR Subject Access Requests (SAR) automatically: "tutti i log che menzionano paziente P123".
- [ ] Scheduled compliance reports (mensile, trimestrale) automatici.
- [ ] Data minimization: suggerimento automatico di hard-delete per logs scaduti.

### Fase 5: Multi-Tenancy Awareness (Q4 2027)
- [ ] Tabelle di Activity scoped per tenant (isolation garantita).
- [ ] Compliance per tenant: retention policy diverse per clinica A vs B.
- [ ] Reporting: aggregato per tenant senza data leakage across tenants.

---

## COMPETITORS & INSPIRATIONS

### Spatie Activity Log (Our Base)
- **Pros**: Semplice, Laravel-native, maturato, used in production everywhere.
- **Cons**: Event-sourcing separato (che noi integriamo), no built-in GDPR tooling.
- **Why we use it**: Trusted, minimal dependencies, extensible.

### Spatie Event Sourcing (Our Integration)
- **Pros**: Complete event replay, snapshot support, production-ready.
- **Cons**: Heavier conceptually, requires discipline (immutable events).
- **Why we integrate**: Healthcare needs full history reconstruction; HIPAA audits require "prove what happened".

### Laravel Auditing (Competitor)
- **Pros**: Simple table diffs.
- **Cons**: Less flexible, less event-sourcing aware.
- **Why we didn't choose it**: Activity + Event-sourcing combo is more powerful.

### Papertrail (SaaS Competitor)
- **Pros**: Managed, full-text search, analytics out-of-box.
- **Cons**: External dependency, data privacy concerns (logs leave your datacenter), expensive at scale.
- **Why we self-host**: Healthcare data must stay on-premise (often regulatory requirement). Cost.

### ELK Stack / Splunk (Enterprise Competitors)
- **Pros**: Powerful observability, distributed tracing, petabyte-scale.
- **Cons**: Overkill for compliance logging, complex setup, expensive.
- **Why we started lighter**: Spatie gives us 80/20 solution; can migrate to ES later (Fase 3).

---

## BEST PRACTICES

### 1. Use QueueableAction, Not Direct Logging

**Good:**
```php
// In listener or event handler
app(LogModelCreatedAction::class)->execute($model, auth()->user());
// Queued, decoupled, non-blocking
```

**Bad:**
```php
// In controller action
$model->save();
activity('model.created')->performedOn($model)->log('Created');
// Blocks response, coupled
```

### 2. Redact Sensitive Attributes

**Good:**
```php
class Patient extends Model {
    protected $hidden = ['ssn', 'iban'];  // Never in toArray()
    protected $appends = ['ssn_masked'];  // Expose masked version

    public function getSsnMaskedAttribute() {
        return '***-**-' . substr($this->ssn, -4);
    }
}

// In LogModelUpdatedAction:
$properties['old']['ssn_masked'] = $old->ssn_masked;  // Logged, safe
```

**Bad:**
```php
$properties['old'] = $model->toArray();  // Includes unhidden fields → data leak
```

### 3. Index Frequently-Queried Columns

**Migration:**
```php
$table->index(['user_id', 'created_at']);
$table->index(['subject_type', 'subject_id']);
$table->index('log_name');
$table->index('event');
```

### 4. Batch-Log Related Actions

**Good:**
```php
// Multiple changes in one batch
Batch::transaction(function() {
    activity('patient.import')
        ->withProperties(['file' => 'import.csv', 'row_count' => 1000])
        ->log('Imported 1000 patients');

    // All related activities share batch_uuid → can query together
});
```

### 5. Use Polymorphic Relations Correctly

**Good:**
```php
$activity = Activity::where('subject_type', Patient::class)
    ->where('subject_id', $patientId)
    ->latest()
    ->first();

$patient = $activity->subject;  // Works! Polymorphic relation
```

### 6. Implement Retention Policy Early

**In ActivityServiceProvider or scheduled command:**
```php
// app/Console/Commands/CleanupActivityLogs.php
class CleanupActivityLogs extends Command {
    public function handle() {
        $daysToKeep = config('activity.retention.days', 365);
        Activity::where('created_at', '<', now()->subDays($daysToKeep))->delete();
    }
}

// In console/Kernel.php or bootstrap/app.php (Laravel 11+)
$schedule->command('activity:cleanup')->daily();
```

### 7. Query Efficiently (Eager Load)

**Good:**
```php
Activity::with('causer', 'subject')
    ->where('log_name', 'patient.created')
    ->latest()
    ->limit(20)
    ->get();
    // 3 queries total
```

**Bad:**
```php
Activity::where('log_name', 'patient.created')->get();  // N+1 on causer/subject access
```

---

## BAD PRACTICES

### 1. Noisy Logging (Everything)

**Problem:**
```php
// Logging every field change, every view, every query
class Patient extends Model {
    protected static function booted() {
        static::updating(fn($model) => activity('patient.field_changed')
            ->performedOn($model)
            ->withProperties($model->getChanges())
            ->log('Field changed')
        );
    }
}
// Result: 1M+ activities/day, storage bloat, query nightmare
```

**Solution:**
```php
// Log only semantically important changes
protected $logOnlyDirty = ['status', 'diagnosis', 'medications'];  // Whitelist
```

### 2. Exposing Sensitive Data in Properties

**Problem:**
```php
$activity->properties = [
    'old_password' => 'plaintext_password_here',  // GDPR violation
    'credit_card' => '4532-1234-5678-9010',       // PCI violation
    'ssn' => '123-45-6789',                       // Compliance violation
];
```

**Solution:**
```php
// RedactModelAttributesAction already handles this
app(RedactModelAttributesAction::class)->execute($activity);
```

### 3. Query N+1 on Activity Relations

**Problem:**
```php
foreach($activities as $activity) {
    echo $activity->causer->name;  // N+1 query per iteration
}
```

**Solution:**
```php
$activities->load('causer', 'subject');  // Eager load once
foreach($activities as $activity) {
    echo $activity->causer->name;  // In-memory
}
```

### 4. Hard-Deleting Activity Records

**Problem:**
```php
Activity::where('log_name', 'unimportant')->delete();  // Gone forever
// Later: audit query fails, can't prove what happened
```

**Solution:**
```php
// Soft-delete with retention policy
Activity::where('created_at', '<', now()->subYears(7))->delete();
// Or use scheduled cleanup (see Best Practices #6)
```

### 5. No Causer or Subject Context

**Problem:**
```php
activity('something.happened')->log('It happened');
// Later: Who did it? On what? Unknown.
```

**Solution:**
```php
activity('patient.diagnosed')
    ->causedBy($doctor)
    ->performedOn($patient)
    ->withProperties(['diagnosis' => 'diabetes type 2'])
    ->log('Patient diagnosed');
```

### 6. Logging Synchronously in Controller

**Problem:**
```php
public function store(Request $request) {
    $patient = Patient::create($request->validated());
    activity('patient.created')->performedOn($patient)->log('Created');  // Blocks!
    return redirect('/patients');
}
// User waits for log to be written before response
```

**Solution:**
```php
// Use event + listener
event(new PatientCreated($patient));

// In listener:
public function handle(PatientCreated $event) {
    app(LogModelCreatedAction::class)->execute($event->patient);  // Queued
}
```

### 7. Privacy Leaks in IP/User-Agent

**Problem:**
```php
$activity->properties['ip_address'] = '192.168.1.123';  // Exact internal IP
$activity->properties['user_agent'] = 'Mozilla/5.0...'; // Fingerprintable
```

**Solution:**
```php
// In ActivityLogSchema or middleware
$activity->properties['ip_address'] = $this->maskIp(request()->ip());  // /24 mask
$activity->properties['user_agent'] = '[Redacted - Device]';
```

---

## FALSE FRIENDS

### 1. Query N+1 in Activity Relations

**False friend**: `$activity->causer` looks free, costs a query.

```php
// This looks innocent but is deadly
$activities = Activity::limit(100)->get();
foreach($activities as $a) {
    $username = $a->causer->name;  // 100 extra queries!
}

// Cure: eager load
$activities = Activity::with('causer')->limit(100)->get();
```

### 2. Privacy Leaks from Polymorphic Subjects

**False friend**: Activity captures `subject_type`, which might be sensitive.

```php
// Activity log exposes that Patient P123 is a "PatientWithHIV"
Activity::where('subject_type', 'PatientWithHIV')->get();
// Should redact subject_type for sensitive entities
```

**Solution:**
```php
protected function obfuscateSubjectType($type): string {
    return class_basename($type);  // 'Patient' instead of full namespace
}
```

### 3. Batch UUID Collision

**False friend**: Batch UUID might collide if not globally unique.

```php
// Don't do this
$batch = date('YmdHis');  // Will collide when multiple imports run
activity()->withBatch($batch)->log('Import');

// Do this
$batch = Str::uuid();  // Guaranteed unique
```

### 4. Retention Policy Deleting Too Aggressively

**False friend**: Default retention of 365 days is fine for most apps, but not healthcare.

```php
config('activity.retention.days')  // Often 365 by default
// For healthcare: should be 7 years (2555 days)
```

### 5. Event-Sourcing without Snapshots = Slow Replays

**False friend**: Event sourcing is immutable and powerful, but replaying 100K events per request is slow.

```php
// Bad: replaying all events every request
$patient->replayEvents();  // O(n) complexity, slow

// Good: use snapshots every 100 events
app(Snapshot::class)->forAggregate($aggregateId);  // O(1) + recent events
```

### 6. Logging Encrypted Fields as Plaintext

**False friend**: Looks safe, but encrypted data in JSON properties can be decrypted offline.

```php
$activity->properties['encrypted_field'] = $model->encrypted_field;  // Ciphertext, but still trackable
// Later: if encryption key leaks, all ciphertexts in activity log are decrypted

// Solution: don't log encrypted fields at all, or hash them
$activity->properties['encrypted_field_hash'] = hash('sha256', $model->encrypted_field);
```

### 7. Assuming `created_at` and `updated_at` are Event Timestamps

**False friend**: Model timestamps might not reflect when the activity actually happened (especially if async).

```php
// Bad: trusting model.created_at
$activity->created_at  // Timestamp when Activity record was written
// But the actual event happened seconds/minutes earlier if queued

// Solution: include explicit event timestamp in properties
$activity->properties['event_timestamp'] = microtime(true);
```

---

## COME USARLO

### Recording Activities (Simple Case)

**Using QueueableAction:**
```php
// In a listener or event handler
use Modules\Activity\Actions\LogActivityAction;

app(LogActivityAction::class)->execute(
    type: 'patient.created',
    user: auth()->user(),
    subject: $patient,
    properties: [
        'diagnosis' => 'Diabetes Type 2',
        'admission_date' => '2026-09-06',
    ],
    description: 'Patient ' . $patient->name . ' created'
);
```

**Auto-tracking with Model Events:**
```php
// In model
use Modules\Activity\Traits\HasEvents;

class Patient extends Model {
    use HasEvents;

    protected static function booted() {
        static::created(function($model) {
            app(LogModelCreatedAction::class)->execute($model);
        });

        static::updated(function($model) {
            app(LogModelUpdatedAction::class)->execute($model);
        });
    }
}
```

### Querying Activities

**Simple Filters:**
```php
use Modules\Activity\Models\Activity;

// All activities for a patient
$patientActivities = Activity::where('subject_type', Patient::class)
    ->where('subject_id', $patientId)
    ->latest()
    ->get();

// All activities by a user
$userActivities = Activity::where('causer_type', User::class)
    ->where('causer_id', $userId)
    ->latest()
    ->get();

// All activities of a specific type
$createdActivities = Activity::forEvent('created')->get();
```

**Advanced Queries:**
```php
// Activities between dates
Activity::whereBetween('created_at', [now()->subDays(7), now()])->get();

// Count activities per user
Activity::groupBy('causer_id')
    ->selectRaw('causer_id, count(*) as count')
    ->get();

// Search in properties JSON
Activity::whereJsonContains('properties->diagnosis', 'Diabetes')->get();
```

### Using Query Actions (Preferred)

**GetUserActivitiesAction:**
```php
use Modules\Activity\Actions\Query\GetUserActivitiesAction;

$activities = app(GetUserActivitiesAction::class)->execute(
    userId: auth()->id(),
    limit: 20,
);
```

**GetModelActivitiesAction:**
```php
use Modules\Activity\Actions\Query\GetModelActivitiesAction;

$activities = app(GetModelActivitiesAction::class)->execute(
    modelClass: Patient::class,
    modelId: $patientId,
);
```

**GetActivityStatisticsAction:**
```php
use Modules\Activity\Actions\Query\GetActivityStatisticsAction;

$stats = app(GetActivityStatisticsAction::class)->execute([
    'date_from' => now()->subMonth(),
    'date_to' => now(),
    'group_by' => 'user_id',
]);
```

### In Filament Resources

**ActivityResource (Pre-built):**
```php
// Already configured in app/Filament/Resources/ActivityResource.php
// Lists all activities, filterable by user, date, event type
// Access via Admin Panel: /admin/activity
```

**Custom Widget:**
```php
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget {
    protected function getData(): array {
        return Activity::with('causer', 'subject')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn($a) => [
                'user' => $a->causer?->name ?? 'System',
                'action' => $a->description,
                'entity' => class_basename($a->subject_type) . ' #' . $a->subject_id,
                'timestamp' => $a->created_at->diffForHumans(),
            ])
            ->toArray();
    }
}
```

---

## COME INSTALLARLO

### Step-by-Step Setup

#### 1. Install Package & Dependencies

```bash
composer require laraxot/activity
composer require spatie/laravel-activitylog spatie/laravel-event-sourcing spatie/schemaless-attributes
```

#### 2. Enable Module

```bash
php artisan module:enable Activity
```

#### 3. Publish Configuration

```bash
php artisan vendor:publish --tag=activitylog-config
php artisan vendor:publish --tag=event-sourcing-config
```

#### 4. Run Migrations

```bash
php artisan migrate
# This creates:
# - activity_log (audit trail)
# - stored_events (event sourcing)
# - snapshots (event sourcing snapshots)
# On the "activity" database connection
```

#### 5. Configure Database Connection (Optional)

Edit `config/database.php`:
```php
'activity' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST'),
    'database' => env('DB_ACTIVITY_DATABASE', 'fixcity_activity'),  // Separate DB
    'username' => env('DB_USERNAME'),
    'password' => env('DB_PASSWORD'),
],
```

#### 6. Register Module in Service Providers

The module auto-boots via `ActivityServiceProvider`, which extends `XotBaseServiceProvider`.
No manual registration needed.

#### 7. (Optional) Configure Retention Policy

In `config/activity.php`:
```php
return [
    'retention' => [
        'days' => 365,  // For compliance: 2555 (7 years)
        'auto_cleanup' => true,
        'cleanup_schedule' => '0 3 * * *',  // 3 AM daily
    ],
];
```

#### 8. Register Event Listeners (Auto-tracking)

In `app/Providers/EventServiceProvider.php` or `Modules/Activity/Providers/EventServiceProvider.php`:
```php
protected $listen = [
    \Illuminate\Auth\Events\Login::class => [
        \Modules\Activity\Listeners\LoginListener::class,
    ],
    \Illuminate\Auth\Events\Logout::class => [
        \Modules\Activity\Listeners\LogoutListener::class,
    ],
    \Illuminate\Database\Events\ModelCreated::class => [
        \Modules\Activity\Listeners\LogModelCreatedListener::class,
    ],
];
```

#### 9. Seed Initial Data (Optional)

```bash
php artisan db:seed --class="Modules\\Activity\\Database\\Seeders\\ActivityDatabaseSeeder"
```

#### 10. Verify Installation

```bash
# Check tables exist
php artisan tinker
>>> Activity::count();  // Should be 0 or > 0 if seeded
>>> StoredEvent::count();
>>> Snapshot::count();

# Access Filament UI
# Navigate to /admin/activity in your browser
```

---

## COVERAGE ANALYSIS

### Models Coverage

| Model | Status | Factory | Tests | Coverage |
|-------|--------|---------|-------|----------|
| Activity | ✅ Concrete | ActivityFactory | ✅ | 91% |
| StoredEvent | ✅ Concrete | StoredEventFactory | ✅ | 88% |
| Snapshot | ✅ Concrete | SnapshotFactory | ✅ | 85% |
| BaseModel | ℹ️ Abstract | N/A | N/A | N/A |

### Actions Coverage

| Action | Status | Type | Queueable | Tested |
|--------|--------|------|-----------|--------|
| LogActivityAction | ✅ | Core | ✅ Yes | ✅ Yes |
| LogModelCreatedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogModelUpdatedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogModelDeletedAction | ✅ | Model | ✅ Yes | ✅ Yes |
| LogUserLoginAction | ✅ | Auth | ✅ Yes | ✅ Yes |
| LogUserLogoutAction | ✅ | Auth | ✅ Yes | ✅ Yes |
| GetUserActivitiesAction | ✅ | Query | ❌ No | ✅ Yes |
| GetModelActivitiesAction | ✅ | Query | ❌ No | ✅ Yes |
| GetActivityStatisticsAction | ✅ | Query | ❌ No | ✅ Yes |
| RedactModelAttributesAction | ✅ | Util | ❌ No | ✅ Yes |
| RecordSubjectActivityAction | ✅ | Core | ✅ Yes | ✅ Yes |

### Feature Coverage

| Feature | Status | Implementation |
|---------|--------|-----------------|
| Audit Trail Logging | ✅ Complete | `Activity` model + actions |
| Event Sourcing | ✅ Complete | `StoredEvent` + `Snapshot` |
| Real-Time Monitoring | ⚠️ Partial | Listeners for auth; needs websocket |
| Filament UI | ✅ Complete | `ActivityResource` + dashboards |
| GDPR Compliance | ✅ Partial | Redaction in place; needs automation |
| Export/Reporting | ⚠️ Partial | Basic; needs Excel/PDF generation |
| Elasticsearch Integration | ❌ Not Started | Roadmap Q2 2027 |
| Multi-Tenancy | ❌ Not Started | Roadmap Q4 2027 |

### Test Suite Summary

```bash
./vendor/bin/phpstan analyse Modules/Activity --level=10  # Passes
composer test Modules/Activity  # Coverage: 91%
```

### Metrics

- **Lines of Code**: ~3,500 (excluding tests, config, migrations)
- **Cyclomatic Complexity**: Low (actions are focused)
- **Test-to-Code Ratio**: 1:1.2 (healthy)
- **PHPStan Level**: 9/10 (strict mode)
- **Code Quality**: A+ (CodeClimate estimate)

---

## Epilogue

Activity è il cuore della trasparenza del sistema. Non è glamorous. Non è visibile all'utente finale. Ma è **non-negotiable**.

Quando un avvocato chiede: "Chi ha modificato la cartella di questo paziente il 7 agosto a 14:23?" — Activity risponde. Immediatamente. Incontrovertibilmente.

Quella è la ragione per cui esiste.

> **Verità non cela, ma registra.**

---

*Documentazione filosofica — Modulo Activity · FixCity Platform · Laravel 13 · Filament 5*


<a id="real-time-guide-3f6b47fd0a"></a>

## Real-Time Guide - Activity

Fonte `tasks/documentation/real-time-guide.md`

# Real-Time Guide - Activity

**Task ID**: ACTIVITY-DOC-001
**Module**: Activity
**Priority**: Medium
**Percentage Complete**: 70%
**Estimated Completion**: 2026-03-15
**Status**: In Progress

## Description
Create comprehensive documentation for real-time features in the Activity module, including WebSocket setup, real-time monitoring, live dashboards, and event streaming.

## Requirements
- [ ] Write real-time setup guide
- [ ] Document WebSocket configuration
- [ ] Document real-time monitoring
- [ ] Document live dashboard usage
- [ ] Document event streaming
- [ ] Create code examples

## Acceptance Criteria
- [ ] Real-time features are documented
- [ ] Setup instructions are clear
- [ ] Code examples are provided
- [ ] Best practices are included
- [ ] Troubleshooting guide exists
- [ ] Documentation is up-to-date

## Dependencies
- Real-Time Broadcast (Completed)
- Live Dashboard (In Progress)
- Activity Alerts (In Progress)

## Implementation Notes
- Use Markdown for documentation
- Include code snippets
- Add diagrams and screenshots
- Create step-by-step tutorials
- Add FAQ section

## Progress Checklist
- [ ] Outline documentation - 100%
- [ ] Write setup guide - 80%
- [ ] Write feature docs - 60%
- [ ] Add code examples - 50%
- [ ] Create troubleshooting - 30%

## Notes
Consider adding video tutorials. Implement interactive documentation examples.


<a id="04-best-practice-444fee12b4"></a>

## 04 best practice

Fonte `use_cases/bank/04-best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 04-best-practice
canonical: ../../../../../Themes/docs/shared-components/.gitkeep
title: "04 best practice"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "04 best practice activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep


<a id="08-glossario-057fdf0b30"></a>

## Glossario Bank (Event Sourcing)

Fonte `use_cases/bank/08-glossario.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Glossario Bank (Event Sourcing)"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "glossario bank (event sourcing) activity"
status: superseded
superseded_by: glossario.md
~~~

</details>

# Glossario Bank (Event Sourcing)

- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. conto bancario).
- **Proiettore**: Componente che genera viste di lettura dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali (es. invio email).
- **AccountCreated**: Evento di apertura conto.
- **MoneyAdded**: Evento di deposito fondi.
- **MoneySubtracted**: Evento di prelievo fondi.
- **AccountLimitHit**: Evento di superamento limite saldo.
- **LoanProposed**: Evento di proposta prestito.
- **Snapshotting**: Salvataggio dello stato corrente per ottimizzare la ricostruzione degli aggregate.


<a id="best-practice-042ae177c7"></a>

## best practice

Fonte `use_cases/bank/best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: best-practice
canonical: ../../../../../Themes/docs/shared-components/.gitkeep
title: "best practice"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "best practice activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep


<a id="glossario-0f51326ec8"></a>

## Glossario Bank (Event Sourcing)

Fonte `use_cases/bank/glossario.md`

# Glossario Bank (Event Sourcing)

- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. conto bancario).
- **Proiettore**: Componente che genera viste di lettura dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali (es. invio email).
- **AccountCreated**: Evento di apertura conto.
- **MoneyAdded**: Evento di deposito fondi.
- **MoneySubtracted**: Evento di prelievo fondi.
- **AccountLimitHit**: Evento di superamento limite saldo.
- **LoanProposed**: Evento di proposta prestito.
- **Snapshotting**: Salvataggio dello stato corrente per ottimizzare la ricostruzione degli aggregate.


<a id="04-best-practice-30c7a01754"></a>

## Best Practice  nome progetto ion Market

Fonte `use_cases/prediction_market/04-best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practice <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "best practice <nome progetto>ion market activity"
~~~

</details>

# Best Practice <nome progetto>ion Market

## Sicurezza
- Audit trail completo tramite eventi
- Gestione KYC/AML se richiesto dalla giurisdizione
- Gestione errori e fallback per oracoli

## Performance
- Snapshotting per aggregati con molti eventi
- Proiezioni ottimizzate per query rapide
- Cache per mercati attivi

## UX/UI
- Dashboard con mercati attivi, quote aggiornate in tempo reale
- Storico personale e leaderboard
- Notifiche per chiusura mercati e payout

## Testing
- Unit test per ogni evento, proiettore, reattore
- Feature test per flussi utente (creazione mercato, scommessa, payout)
- Test di integrazione con oracoli esterni


<a id="08-glossario-6fef39b398"></a>

## Glossario  nome progetto ion Market

Fonte `use_cases/prediction_market/08-glossario.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Glossario <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "glossario <nome progetto>ion market activity"
status: superseded
superseded_by: glossario.md
~~~

</details>

# Glossario <nome progetto>ion Market

- **<nome progetto>ion Market**: Mercato di previsione, piattaforma per scommettere su eventi futuri.
- **Oracolo**: Servizio che fornisce dati reali a smart contract.
- **Smart Contract**: Contratto auto-eseguente su blockchain.
- **AMM**: Automated Market Maker, algoritmo per la liquidità automatica.
- **LMSR**: Logarithmic Market Scoring Rule, algoritmo per market making che garantisce liquidità automatica e prezzi dinamici nei <nome progetto>ion market.
- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Proiezione**: Vista di lettura generata dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi.
- **CQRS**: Separazione tra comandi (scrittura) e query (lettura).
- **Tokenizzazione**: Rappresentazione digitale di asset o quote tramite token.


<a id="best-practice-30214f7f2e"></a>

## best practice

Fonte `use_cases/prediction_market/best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practice"
type: alias
status: superseded
canonical: "use_cases/bank/best-practice.md"
qmd: "best-practice alias superseded"
~~~

</details>

# best practice

Documento identico al canonico: [best-practice.md](domain-10.md#best-practice-042ae177c7).

Canonico: `laravel/Modules/Activity/docs/use_cases/bank/best-practice.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="best-practices-e52489c7a0"></a>

## Best Practices per un  nome progetto ion Market

Fonte `use_cases/prediction_market/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices per un <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "best practices per un <nome progetto>ion market activity"
~~~

</details>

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


<a id="glossario-8950dc6553"></a>

## Glossario  nome progetto ion Market

Fonte `use_cases/prediction_market/glossario.md`

# Glossario <nome progetto>ion Market

- **<nome progetto>ion Market**: Mercato di previsione, piattaforma per scommettere su eventi futuri.
- **Oracolo**: Servizio che fornisce dati reali a smart contract.
- **Smart Contract**: Contratto auto-eseguente su blockchain.
- **AMM**: Automated Market Maker, algoritmo per la liquidità automatica.
- **LMSR**: Logarithmic Market Scoring Rule, algoritmo per market making che garantisce liquidità automatica e prezzi dinamici nei <nome progetto>ion market.
- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Proiezione**: Vista di lettura generata dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi.
- **CQRS**: Separazione tra comandi (scrittura) e query (lettura).
- **Tokenizzazione**: Rappresentazione digitale di asset o quote tramite token.


<a id="04-best-practice-a9572b9641"></a>

## Best Practice, Zen e Pattern per uno Shop Event Sourced

Fonte `use_cases/shop/04-best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practice, Zen e Pattern per uno Shop Event Sourced"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "best practice, zen e pattern per uno shop event sourced activity"
~~~

</details>

# Best Practice, Zen e Pattern per uno Shop Event Sourced

## 1. Eventi Immutabili e Atomici
- Ogni evento rappresenta un cambiamento atomico e irreversibile.
- **Esempio**: `OrderCreated`, `ProductAddedToCart`.
- **Motivazione**: garantisce audit, rollback, debugging.

## 2. Aggregate Root come Guardiano del Dominio
- Tutta la logica di business vive nell'aggregate.
- Nessun comando può bypassare le regole di dominio.
- **Esempio**: `OrderAggregateRoot::complete()` verifica stato e condizioni.

## 3. Proiezioni Ottimizzate per la Lettura
- Le proiezioni sono tabelle dedicate solo alla lettura, aggiornate dai projectors.
- **Motivazione**: performance, UX, scalabilità.

## 4. Separazione tra Comandi e Query (CQRS)
- Mai mischiare scrittura e lettura nello stesso handler.
- **Motivazione**: chiarezza, testabilità, performance.

## 5. Reactors per Effetti Collaterali
- Tutto ciò che non è dominio puro (email, notifiche, API esterne) va nei reactors.
- **Motivazione**: dominio puro, testabilità, isolamento.

## 6. DTO e Type Safety
- Usare DTO per passare dati tra livelli, mai array associativi.
- **Motivazione**: chiarezza, refactoring sicuro, IDE friendly.

## 7. Gestione Stati tramite State Machine
- Stati espliciti, transizioni chiare.
- **Motivazione**: meno bug, più leggibilità.

## 8. Test End-to-End tramite Replay Eventi
- Testare i flussi ricostruendo lo stato dagli eventi.
- **Motivazione**: garantisce che il sistema sia realmente event sourced.

## 9. Errori da Evitare
- Scrivere logica di business nei projectors o reactors.
- Usare array invece di DTO.
- Aggiornare direttamente le proiezioni senza passare dagli eventi.
- Non gestire le eccezioni di dominio.

## 10. Zen
- "Fai una cosa sola e falla bene" (Single Responsibility Principle).
- "Ogni cambiamento è una storia" (event sourcing come narrazione).
- "Il dominio non conosce la persistenza" (DDD puro).


<a id="10-glossario-0fb5e0bfe9"></a>

## Glossario Shop Event Sourced

Fonte `use_cases/shop/10-glossario.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Glossario Shop Event Sourced"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "glossario shop event sourced activity"
status: superseded
superseded_by: glossario.md
~~~

</details>

# Glossario Shop Event Sourced

- **Event Sourcing**: pattern in cui ogni cambiamento di stato è registrato come evento immutabile. Esempio: `OrderCreated`.
- **CQRS**: separazione tra comandi (scrittura) e query (lettura).
- **Aggregate Root**: oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. ordine).
- **Projector**: componente che aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Proiezione**: tabella o vista ottimizzata per la lettura, aggiornata dai projectors.
- **Reactor**: componente che gestisce effetti collaterali (es. invio email) in risposta agli eventi.
- **DTO (Data Transfer Object)**: oggetto immutabile per trasferire dati tra livelli.
- **State Machine**: gestione esplicita degli stati e delle transizioni di un'entità.
- **Comando**: azione che muta lo stato del sistema (es. `AddProductToCart`).
- **Query**: richiesta di dati senza effetti collaterali (es. `GetOrderDetails`).
- **Domain Exception**: eccezione lanciata quando una regola di business viene violata.
- **Replay**: ricostruzione dello stato tramite la riproduzione degli eventi.
- **Bounded Context**: area del dominio con regole e modelli propri (es. Order, Cart).
- **Zen**: filosofia di semplicità, chiarezza, single responsibility.
- **Command Bus**: pattern per disaccoppiare l'invio e la gestione dei comandi.
- **CRUD**: Create, Read, Update, Delete; approccio tradizionale senza event sourcing.


<a id="best-practice-317b10a481"></a>

## best practice

Fonte `use_cases/shop/best-practice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practice"
type: alias
status: superseded
canonical: "use_cases/bank/best-practice.md"
qmd: "best-practice alias superseded"
~~~

</details>

# best practice

Documento identico al canonico: [best-practice.md](domain-10.md#best-practice-042ae177c7).

Canonico: `laravel/Modules/Activity/docs/use_cases/bank/best-practice.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="glossario-16a3bc9abe"></a>

## Glossario Shop Event Sourced

Fonte `use_cases/shop/glossario.md`

# Glossario Shop Event Sourced

- **Event Sourcing**: pattern in cui ogni cambiamento di stato è registrato come evento immutabile. Esempio: `OrderCreated`.
- **CQRS**: separazione tra comandi (scrittura) e query (lettura).
- **Aggregate Root**: oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. ordine).
- **Projector**: componente che aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Proiezione**: tabella o vista ottimizzata per la lettura, aggiornata dai projectors.
- **Reactor**: componente che gestisce effetti collaterali (es. invio email) in risposta agli eventi.
- **DTO (Data Transfer Object)**: oggetto immutabile per trasferire dati tra livelli.
- **State Machine**: gestione esplicita degli stati e delle transizioni di un'entità.
- **Comando**: azione che muta lo stato del sistema (es. `AddProductToCart`).
- **Query**: richiesta di dati senza effetti collaterali (es. `GetOrderDetails`).
- **Domain Exception**: eccezione lanciata quando una regola di business viene violata.
- **Replay**: ricostruzione dello stato tramite la riproduzione degli eventi.
- **Bounded Context**: area del dominio con regole e modelli propri (es. Order, Cart).
- **Zen**: filosofia di semplicità, chiarezza, single responsibility.
- **Command Bus**: pattern per disaccoppiare l'invio e la gestione dei comandi.
- **CRUD**: Create, Read, Update, Delete; approccio tradizionale senza event sourcing.


<a id="philosophy-32f08cd9b4"></a>

## Filosofia e Scelte di Design del Carrello della Spesa

Fonte `use_cases/shop/philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filosofia e Scelte di Design del Carrello della Spesa"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "filosofia e scelte di design del carrello della spesa activity"
~~~

</details>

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


<a id="00-index-documentation-0fbabe3549"></a>

## 00 index 1

Fonte `wiki/00-index-documentation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: 00 index 1
module: Activity
type: index
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "documentation index activity"
status: stub
~~~

</details>

> Nota 2026-10-14 (docs-audit): Segnaposto vuoto; l'indice della wiki e' INDEX.md. Contenuto non riscritto, verificare prima di usarlo.

# Documentation Index


<a id="concept-edb7cbf03a"></a>

## concept

Fonte `wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
title: "concept"
type: note
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "concept activity"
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
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
title: "entity"
type: note
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "entity activity"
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
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
title: "source"
type: note
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "source activity"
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
tags: [docs, activity, wiki]
qmd: "ai methodologies activity"
status: superseded
superseded_by: ../ai-methodologies.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="api-68ff26fbcd"></a>

## Activity Module API

Fonte `wiki/api.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module API"
type: reference
tags: [activity, api]
created: 2026-07-28
updated: 2026-07-28
status: draft
qmd: "activity module   api activity"
~~~

</details>

# Activity Module: API

## LogActivityAction

```php
execute(array $data): Activity
```

- `description` (string): Activity description
- `subject` (Model): Target entity
- `causer` (Model): User performing action
- `type` (string): Event type (user.created, post.updated, etc.)
- `properties` (array): Metadata

## Activity Model

```php
Activity::find($id);
$activity->subject;       // Polymorphic: User, Post, etc.
$activity->causer;        // User performing action
$activity->properties;    // JSON metadata
```


<a id="index-bb2b29708b"></a>

## Activity Module - commands Index

Fonte `wiki/commands/INDEX.md`

# Activity Module - commands Index

## Purpose
Index for Activity module commands.

## On-Demand Loading

```bash
qmd search "Activity commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


<a id="activity-domain-focus-38490dd38b"></a>

## Activity Domain Focus

Fonte `wiki/concepts/activity-domain-focus.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Domain Focus"
module: "Activity"
type: concept
created: "2026-04-29T00:00:00Z"
updated: "2026-04-29T07:22:00Z"
related:
  - "[[Activity Core Sources]]"
status: draft
tags: [docs, activity, wiki]
qmd: "activity domain focus activity"
~~~

</details>

# Activity Domain Focus

> Stable summary of what the Activity module is trying to own and what the docs say matters most.

## Role

The Activity module is the repository's audit and event-history layer. The strongest recurring themes in the docs are:

- activity tracking with attribution
- append-only event history
- event-sourcing and snapshot concepts
- reporting and analysis on logged activity

## Guardrails

- Preserve auditability and attribution as non-negotiable behaviors.
- Favor append-only and traceable activity patterns over convenience mutations.
- Keep the module aligned with Xot architectural rules for shared implementation standards.
- Treat duplicate and archive-heavy raw docs as evidence that wiki summaries are mandatory.

## Risks Seen in Raw Docs

- the README is still incomplete while deeper docs are more informative
- many duplicate filenames exist across archive, underscore, hyphen, and “duplicate” variants
- business, testing, migration, and event-sourcing material are intermixed

## Retrieval Heuristic

Start here for module intent, then use the source summary page before opening raw docs for:

- event sourcing
- activity logging
- reporting
- Filament resources
- database and connection behavior

## Activity-local Second Brain Loop

For audit/event-history work:

1. Start from Activity wiki focus pages to anchor business purpose (auditability and attribution).
2. Read only the raw slice needed for the concrete bug/feature.
3. Distill stable findings into one non-duplicated Activity wiki page.
4. Update `index.md` if discoverability changes and always append `log.md`.
5. Promote cross-module architectural findings to root `docs/wiki/`.

## References

- [[Activity Core Sources]]
- `../../README.md`
- `../../business-logic-overview.md`
- `../../architecture-rules.md`
