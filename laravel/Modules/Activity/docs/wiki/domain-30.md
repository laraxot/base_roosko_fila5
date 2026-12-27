# domain-30

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/topics/introduzione.md`

---
title: "Topic introduzione"
type: digest
status: active
qmd: "digest ceiling 100 introduzione"
---

# Topic introduzione

Sintesi automatica di 3 documenti (chiave `introduzione`).

## Introduzione al Use Case Bank (Event Sourcing)

_Fonte: `use_cases/bank/introduzione.md`_

# Introduzione al Use Case Bank (Event Sourcing)

Questo use case documenta la realizzazione di un sistema bancario ispirato a [larabank-aggregates](https://github.com/spatie/larabank-aggregates) di Spatie, che utilizza i pattern di event sourcing, aggregate root e proiettori per la gestione di conti correnti, transazioni e regole di business bancarie.

## Contesto
L'obiettivo è mostrare come implementare logiche bancarie robuste (limiti di saldo, notifiche, proposte di prestito) tramite eventi immutabili e aggregate che prendono decisioni in base allo storico degli eventi.

## Vantaggi
- Tracciabilità completa delle operazioni
- Facilità di audit e rollback
- Separazione tra logica di business (aggregate) e viste di lettura (proiezioni)
- Estendibilità tramite nuovi eventi e reattori

## Regole di Business Principali
- Un conto non può andare sotto -5000
- Se il limite viene raggiunto 3 volte di seguito, viene proposta un'offerta di prestito

La documentazione seguente dettaglia architettura, flussi, best practice e test per questo scenario.

## Introduzione al <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/introduzione.md`_

# Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion market** è una piattaforma dove gli utenti possono scommettere sull'esito di eventi futuri (politica, sport, economia, ecc.), aggregando la "saggezza della folla" per produrre previsioni statisticamente rilevanti. I <nome progetto>ion market moderni sono spesso decentralizzati (Web3), basati su blockchain e smart contract.

## Vantaggi
- Aggregazione della conoscenza collettiva
- Trasparenza e auditabilità
- Incentivi economici per la veridicità delle previsioni
- Applicazioni in politica, sport, economia, scienza

## Contesto
Questa documentazione descrive come progettare e realizzare un <nome progetto>ion market moderno, ispirato alle migliori piattaforme internazionali, utilizzando Laravel e i pattern di event sourcing.

## Novità: LMSR (Logarithmic Market Scoring Rule)
Il modulo integra ora la regola LMSR per garantire liquidità automatica e prezzi dinamici nei mercati predittivi. Per dettagli matematici e implementativi vedi il file `lmsr.md`.

## Introduzione: Lo Shop Event Sourced Definitivo

_Fonte: `use_cases/shop/introduzione.md`_

# Introduzione: Lo Shop Event Sourced Definitivo

## Visione e Filosofia

Costruire uno shop moderno non significa solo gestire prodotti e ordini, ma progettare un sistema che sia:
- **Auditabile**: ogni azione è tracciata, ogni stato è ricostruibile.
- **Estendibile**: ogni dominio (carrello, ordine, pagamento, inventario) è modulare e isolato.
- **Zen**: il codice è semplice, leggibile, ogni modulo fa una cosa sola e bene.
- **Politica della Trasparenza**: nessun dato viene perso, ogni cambiamento è un evento.
- **Religione della Separazione**: scrittura e lettura sono mondi separati (CQRS), la logica di business è nel dominio, la persistenza è un dettaglio.

## Perché Event Sourcing?
- **Storia completa**: puoi rispondere a "perché questo ordine è stato cancellato?".
- **Rollback e replay**: puoi correggere bug senza perdere dati.
- **Nuove proiezioni**: puoi aggiungere report, dashboard, viste senza cambiare la logica di business.

## Perché CQRS?
- **Performance**: letture ottimizzate, scritture atomiche.
- **Scalabilità**: puoi scalare lettura e scrittura separatamente.
- **Chiarezza**: ogni comando è un'intenzione esplicita, ogni query è una domanda chiara.

## Perché DDD?
- **Ubiquitous Language**: il codice parla il linguaggio del business.
- **Bounded Context**: ogni sottodominio (Order, Cart, Product, Payment) è autonomo.
- **Testabilità**: ogni regola è isolata e testabile.

## Obiettivo di questa documentazione
Questa guida non si limita a confrontare due progett


---

## Fonte: `docs/wiki/topics/lang-link.md`

---
title: "Topic lang-link"
type: digest
status: active
qmd: "digest ceiling 100 lang-link"
---

# Topic lang-link

Sintesi automatica di 4 documenti (chiave `lang-link`).

## Collegamento alle Traduzioni del Modulo Activity

_Fonte: `lang-link-1.md`_

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](./README.md)
- [Vai a Struttura](./structure.md)
- [Vai a Traduzioni](./translations.md)

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/project_docs/lang-link.md)

## Collegamento alle Traduzioni del Modulo Activity

_Fonte: `lang-link-2.md`_

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](./README.md)
- [Vai a Struttura](./structure.md)
- [Vai a Traduzioni](./translations.md)


Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/project_docs/lang-link.md)

## Collegamento alle Traduzioni del Modulo Activity

_Fonte: `lang-link-duplicate.md`_

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](./README.md)

## Collegamento alle Traduzioni del Modulo Activity

_Fonte: `lang-link.md`_

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../lang/docs/structure.md)
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)
Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](./README.md)


---

## Fonte: `docs/wiki/topics/legacy-roadmap.md`

---
title: "Topic legacy-roadmap"
type: digest
status: active
qmd: "digest ceiling 100 legacy-roadmap"
---

# Topic legacy-roadmap

Sintesi automatica di 4 documenti (chiave `legacy-roadmap`).

## Activity Module - Roadmap & Optimization

_Fonte: `roadmap/legacy/legacy-roadmap-and-issues.md`_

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

## Activity Module - Complete Roadmap 2026

_Fonte: `roadmap/legacy/legacy-roadmap-vision.md`_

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

## 🎯 ACTIVITY MODULE - ROADMAP 2025

_Fonte: `roadmap/legacy/legacy-roadmap-x.md`_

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

## Roadmap Activity

_Fonte: `roadmap/legacy-roadmap.md`_

# Roadmap Activity

Roadmap operativo del module **Activity**, suddiviso in file tematici.

## Indice

- [00-index](roadmap/00-index.md)
- [01-current-state](roadmap/01-current-state.md)
- [02-goals](roadmap/02-goals.md)
- [03-workstreams](roadmap/03-workstreams.md)
- [04-milestones](roadmap/04-milestones.md)
- [05-risks](domain-19.md#05-risks-a3c00940d0)

## Regola

Aggiornare prima i file in `docs/roadmap/`, poi questo indice se cambia la struttura.


---

## Fonte: `docs/wiki/topics/list-log.md`

---
title: "Topic list-log"
type: digest
status: active
qmd: "digest ceiling 100 list-log"
---

# Topic list-log

Sintesi automatica di 3 documenti (chiave `list-log`).

## ListLogActivitiesAction - Documentazione Completa

_Fonte: `actions/list-log-activities-action.md`_

# ListLogActivitiesAction - Documentazione Completa

## Panoramica

`ListLogActivitiesAction` è un'Action Filament completa per visualizzare lo storico delle attività di un record direttamente da una tabella. Fornisce un'interfaccia user-friendly per accedere rapidamente alle informazioni di audit trail.

## Business Logic

L'Action implementa la logica per:

### 1. Visualizzazione Attività Recenti
- Mostra le ultime 5 attività in un modal elegante
- Visualizzazione avatar e nome dell'utente che ha effettuato le modifiche
- Orario formattato delle modifiche
- Indicatore visivo per modifiche vs altre operazioni

### 2. Auto-Discovery Intelligente
- Trova automaticamente la Resource Filament per il modello
- Identifica la pagina delle attività appropriata
- Gestisce casi edge con fallback alla pagina base

### 3. Navigazione Fluida
- Transizione seamless dal modal alla pagina completa
- Mantiene il contesto del record selezionato
- Preserva filtri e ordinamento

## Implementazione Tecnica

### Estensione della Classe Base

## ListLogFilesAction

_Fonte: `contracts/list-log-files-action.md`_

# ListLogFilesAction

Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.

## Input

- `?string $baseDirectory = null`: cartella da esplorare; `null` usa `storage/logs`.
- `int $limit = 1000`: numero massimo di file; il valore effettivo è `max(1, $limit)`.

## Output

- `list<LogFileData>`: `path` relativo con `/`, `name`, `directory`, `size`, `modifiedAt`; ordinati per `modifiedAt` decrescente, poi per `path`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-LOGLIST-INV-1` | Solo file il cui nome corrisponde a `*.log`; file nascosti (dot) ignorati. | `ListLogFilesActionTest.php` (titolo non letto: copertura da verificare) |
| `ACT-LOGLIST-INV-2` | Un file il cui percorso reale (link risolti) non inizia con la cartella base è scartato. | `ListLogFilesActionTest.php` (copertura da verificare) |
| `ACT-LOGLIST-INV-3` | Se la cartella base non esiste, l'Action restituisce `[]` senza eccezione. | `ListLogFilesActionTest.php` (copertura da verificare) |
| `ACT-LOGLIST-INV-4` | Sono restituiti al massimo `limit` file, i più recenti. | Test: nessuno |

## Effetti collaterali

- Lettura ricorsiva del filesystem. Nessuna scrittura.

## Errori

- Nessuno verso il chiamante: `InvalidLogFileException` diventa `[]`.

## ListLogActivities UI/UX Improvements - 2025-12-04

_Fonte: `list-log-activities-improvements.md`_

# ListLogActivities UI/UX Improvements - 2025-12-04

## Data Intervento: 2025-12-04
# ListLogActivities UI/UX Improvements - [DATE]

## Data Intervento: [DATE]

## Obiettivo

Migliorare la pagina `ListLogActivities` seguendo i principi DRY + KISS e la filosofia Laraxot, con particolare attenzione alla "description" come richiesto.

## Miglioramenti Implementate

### 1. Header Contestuale Informativo

**Prima:** Header assente o minimale
**Dopo:** Header completo con contesto del record e statistiche

```php
@php
    $record = $this->record;
    $recordTitle = method_exists($record, 'getRecordTitle') ? $record->getRecordTitle() : (method_exists($record, 'getName') ? $record->getName() : class_basename($record));
@endphp

<div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border-l-4 border-blue-200 dark:border-blue-800">
    <div class="flex items-center gap-3">
        <x-heroicon-o-information-circle class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" />
        <div>
            <h3 class="text-sm font-medium text-blue-900 dark:text-blue-100">


---

## Fonte: `docs/wiki/topics/livewire-widget.md`

---
title: "Topic livewire-widget"
type: digest
status: active
qmd: "digest ceiling 100 livewire-widget"
---

# Topic livewire-widget

Sintesi automatica di 9 documenti (chiave `livewire-widget`).

## Architecture Activity

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Activity

Nessun flusso HTTP → widget: zero classi `Http\Livewire`, zero `Filament/Widgets` nel modulo. Verdetto verificato: [livewire-inventory.md](product-stories-01.md).

## Brainstorming Activity

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming Activity

Scartato: inventare HTTP o widget “per completezza”. Tenuto: inventory come gate. Verdetto zero candidati: [livewire-inventory.md](product-stories-01.md).

## Decision log Activity

_Fonte: `bmad/livewire-widget-decision-log.md`_

# Decision log Activity

## [2026-09-21] Nessun candidato conversione

Docs only. Inventario chiuso. Http/Livewire solo `.gitkeep` + `_components.json` vuoto. Audit log ≠ widget KPI. Zero conversione. Canone: [livewire-inventory.md](product-stories-01.md).

## Epics Activity

_Fonte: `bmad/livewire-widget-epics.md`_

# Epics Activity

Nessun epic di conversione. L’inventory è il gate: [livewire-inventory.md](product-stories-01.md). Story User 9–10 e foglia 12.x vivono nei moduli con HTTP reale.

## PRD Activity

_Fonte: `bmad/livewire-widget-prd.md`_

# PRD Activity

### FR-Z001 [MUST] Non creare classi `Http\Livewire` nuove.
### FR-Z002 [MUST] Non inventare widget KPI per “avere un widget”.
### FR-Z003 [MUST] Se nasce chrome panel: FQCN, `XotBaseWidget`, `$isDiscovered = false`.

Verdetto zero candidati: [livewire-inventory.md](product-stories-01.md).

## Brief Activity

_Fonte: `bmad/livewire-widget-product-brief.md`_

# Brief Activity

Nessuna UI HTTP da portare nel panel. Http/Livewire solo `.gitkeep` + `_components.json` vuoto. Audit log ≠ widget KPI. Zero conversione: [livewire-inventory.md](product-stories-01.md).

## Context Activity

_Fonte: `bmad/livewire-widget-project-context.md`_

# Context Activity

Costituzione piattaforma: [Xot](domain-21.md#livewire-widget-project-context-17f32edc3e). Activity non riscrive i vincoli: estendere `XotBaseWidget`, mai `Filament\Widgets\Widget` diretto; chrome con `$isDiscovered = false` + FQCN; FO/legal ≠ widget forzato. Zero candidati verificati: [livewire-inventory.md](product-stories-01.md).

## Tech spec Activity

_Fonte: `bmad/livewire-widget-tech-spec.md`_

# Tech spec Activity

Gate: `find app/Http/Livewire -name '*.php'` = 0 (esclusi `.gitkeep` / `_components.json`) e `find app/Filament -iname '*widget*'` = 0. Nessun PHP ora. Canone: [livewire-inventory.md](product-stories-01.md).

## UX Activity

_Fonte: `bmad/livewire-widget-ux.md`_

# UX Activity

Nessuna superficie chrome da migrare. Non cambiare layout panel. Verdetto: [livewire-inventory.md](product-stories-01.md).


---

## Fonte: `docs/wiki/topics/log-model.md`

---
title: "Topic log-model"
type: digest
status: active
qmd: "digest ceiling 100 log-model"
---

# Topic log-model

Sintesi automatica di 3 documenti (chiave `log-model`).

## LogModelCreatedAction

_Fonte: `contracts/log-model-created-action.md`_

# LogModelCreatedAction

Registra l'evento `created` di un modello Eloquent con i suoi attributi.

## Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'created'`, `description = '<Basename> created'`, `properties = ['attributes' => getAttributes()]`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MCREATE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MCREATE-INV-2` | Il tipo è `created`; l'utente è considerato solo se è un `Model`. | `CoverageHundredActionsTest.php` (~riga 177, `event = 'created'`) |
| `ACT-MCREATE-INV-3` | Gli attributi sono salvati così come sono in `getAttributes()`, senza redazione. | Test: nessuno |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

## LogModelDeletedAction

_Fonte: `contracts/log-model-deleted-action.md`_

# LogModelDeletedAction

Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.

## Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'deleted'`, `description = '<Basename> deleted'`, `properties = ['attributes' => getAttributes()]`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MDELETE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MDELETE-INV-2` | Il tipo è `deleted`; l'utente è considerato solo se è un `Model`. | `ActivityActionsUnitTest.php`, `CoverageHundredActionsTest.php` (percorso, non verificato nel dettaglio) |
| `ACT-MDELETE-INV-3` | Gli attributi sono salvati senza redazione. | Test: nessuno |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

## LogModelUpdatedAction

_Fonte: `contracts/log-model-updated-action.md`_

# LogModelUpdatedAction

Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati.

## Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'updated'`, `description = '<Basename> updated'`, `properties = ['old' => getOriginal(), 'new' => getAttributes(), 'changes' => getChanges()]`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MUPDATE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MUPDATE-INV-2` | Il tipo è `updated`; `properties` ha le chiavi `old`, `new`, `changes`. | Test: nessuno sulle chiavi |
| `ACT-MUPDATE-INV-3` | `changes` è quello che il modello espone al momento della chiamata: l'Action è valida se chiamata dopo il `save()`. | Test: nessuno |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa


---

## Fonte: `docs/wiki/topics/login-test.md`

---
title: "Topic login-test"
type: digest
status: active
qmd: "digest ceiling 100 login-test"
---

# Topic login-test

Sintesi automatica di 6 documenti (chiave `login-test`).

## Login Test Implementation Summary - <nome progetto> Project

_Fonte: `login-test-implementation-summary-1.md`_

# Login Test Implementation Summary - <nome progetto> Project

## 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <nome progetto>.

## 📈 Risultati Raggiunti

### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <nome progetto>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

## 🏗️ Componenti Implementati

### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

## Login Test Implementation Summary - SaluteOra Project

_Fonte: `login-test-implementation-summary-2.md`_

# Login Test Implementation Summary - SaluteOra Project

## 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto SaluteOra.

## 📈 Risultati Raggiunti

### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti  
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo SaluteOra
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

## 🏗️ Componenti Implementati

### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

## Login Test Implementation Summary - <main module> Project

_Fonte: `login-test-implementation-summary.md`_

# Login Test Implementation Summary - <main module> Project

## 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <main module>.

## 📈 Risultati Raggiunti

### ✅ **Test Suite Statistics**
- **31 test cases** implementati

## Login Test Implementation Summary - <nome progetto> Project

_Fonte: `login-test-implementation-sumy-1.md`_

# Login Test Implementation Summary - <nome progetto> Project

## 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <nome progetto>.

## 📈 Risultati Raggiunti

### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <nome progetto>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

## 🏗️ Componenti Implementati

### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

## Login Test Implementation Summary - <main module> Project

_Fonte: `login-test-implementation-sumy.md`_

# Login Test Implementation Summary - <main module> Project

## 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <main module>.

## 📈 Risultati Raggiunti

### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti  
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <main module>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

## 🏗️ Componenti Implementati

### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware

## login-test-implementation

_Fonte: `login-test-implementation.md`_

See canonical documentation: ../../../Themes/docs/shared-components/login-test-implementation-sumy.md


---

## Fonte: `docs/wiki/topics/purpose.md`

---
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
---

# Topic purpose

Sintesi automatica di 3 documenti (chiave `purpose`).

## Activity — perche' esiste

_Fonte: `bmad/purpose.md`_

# Activity — perche' esiste

## Lo scopo in una frase

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che
in una pubblica amministrazione non e' curiosita', e' un obbligo.**

## L'evidenza

Il modulo tiene insieme **due meccanismi diversi**, ed e' importante non confonderli:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (Spatie) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (Spatie) | "come si e' arrivati a questo stato" |

Solo 66 file PHP ma **694 documenti** in `docs/`: e' un modulo piccolo di codice e
grande di conseguenze.

## Perche' i due meccanismi non vanno fusi

- L'**activity log** e' una traccia *accanto* al dato: il dato vive per conto suo, il
  log lo osserva. Perderlo e' grave ma non distrugge lo stato.
- L'**event sourcing** e' il dato: lo stato *e'* la somma degli eventi, e lo snapshot e'
  solo un'ottimizzazione. Perdere gli eventi significa perdere tutto.

Trattarli allo stesso modo — per esempio applicando una politica di cancellazione
uniforme — e' l'errore da evitare. **Uno si puo' potare, l'altro no.**

## Activity: scopo del modulo

_Fonte: `purpose.md`_

# Activity: scopo del modulo

## Lo scopo in una frase **Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che in una pubblica amministrazione non e' curiosita', e' un obbligo.**

## Confini

Verificare sul codice: dipendenze verso Xot/User/Ptv/Sigma secondo la regola
«i verticali dipendono da base e framework, la base non dipende dai verticali».

## Riferimenti

- [Audit BMAD](./bmad/audit.md)
- [Piano di miglioramento](product-stories-01.md)
- [ECC](domain-03.md)

## Activity — perche' esiste

_Fonte: `wiki/purpose.md`_

# Activity — perche' esiste

## Lo scopo in una frase

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che
in una pubblica amministrazione non e' curiosita', e' un obbligo.**

## L'evidenza

Il modulo tiene insieme **due meccanismi diversi**, ed e' importante non confonderli:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (Spatie) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (Spatie) | "come si e' arrivati a questo stato" |

Solo 66 file PHP ma **694 documenti** in `docs/`: e' un modulo piccolo di codice e
grande di conseguenze.

## Perche' i due meccanismi non vanno fusi

- L'**activity log** e' una traccia *accanto* al dato: il dato vive per conto suo, il
  log lo osserva. Perderlo e' grave ma non distrugge lo stato.
- L'**event sourcing** e' il dato: lo stato *e'* la somma degli eventi, e lo snapshot e'
  solo un'ottimizzazione. Perdere gli eventi significa perdere tutto.

Trattarli allo stesso modo — per esempio applicando una politica di cancellazione
uniforme — e' l'errore da evitare. **Uno si puo' potare, l'altro no.**


---

## Fonte: `docs/wiki/topics/readme-update.md`

---
title: "Topic readme-update"
type: digest
status: active
qmd: "digest ceiling 100 readme-update"
---

# Topic readme-update

Sintesi automatica di 4 documenti (chiave `readme-update`).

## Aggiornamento README Activity - Sezione Testing

_Fonte: `readme-update-2.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...
    
    // ✅ Cleanup manuale

## Aggiornamento README Activity - Sezione Testing

_Fonte: `readme-update.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);

    // ... test logic ...

## Aggiornamento README Activity - Sezione Testing

_Fonte: `wiki/readme-update-2.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...

## Aggiornamento README Activity - Sezione Testing

_Fonte: `wiki/readme-update.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...


---

## Fonte: `docs/wiki/topics/test.md`

---
title: "Topic test"
type: digest
status: active
qmd: "digest ceiling 100 test"
---

# Topic test

Sintesi automatica di 4 documenti (chiave `test`).

## test

_Fonte: `test.md`_



## Testing Bank (Event Sourcing)

_Fonte: `use_cases/bank/test.md`_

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

## Testing <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/test.md`_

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

## Testing di uno Shop Event Sourced

_Fonte: `use_cases/shop/test.md`_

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
