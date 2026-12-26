---
title: "UI · Storie e requisiti parte c"
type: reference
qmd: "UI Storie e requisiti parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Storie e requisiti parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Overflow history (ceiling 100)](#overflow-history-551bb2d4b6) · `digests/overflow-history.md`

<a id="overflow-history-551bb2d4b6"></a>

## Overflow history (ceiling 100)

Fonte `digests/overflow-history.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-11-30
updated: 2026-12-16
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
~~~

</details>

# Overflow history (ceiling 100)

Overflow force-cap: 211 file oltre target 100.

### `_integration/archive/flip_cards.md` — flip_cards


See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `algolia-docsearch-1.md` — Algolia DocSearch {#algolia-docsearch}


# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/doc

### `architecture-archive-1.md` — UI Module - Architecture Guide (2025)


# UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

### `architecture-patterns.md` — Architecture Patterns — UI Module


# Architecture Patterns — UI Module

> **Component Library & Design System.** Reusable Blade components, design tokens, and frontend patterns for consistent UI across Laraxot applications.

## Overview

The UI module provides:
- **Blade Components** (5+ core components)
- **Design System** (Bootstrap Italia / Design Comuni integration)
- **Datas/DTOs** (Type-safe configuration objects)
- **Contracts** (Interface definitions for theming)
- **Services** (Component rendering and theming)
- **Livewire Integration** (Dynamic component updates)
- **Icons & Branding** (SVG icons, brand assets)

## Architettura Principale

### 1. Component Architecture

### `architecture-rules-1.md` — Architectural Rules & Guidelines

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

### `architecture-rules_1.md` — architecture-rules_1


See canonical documentation: ../../../Themes/docs/shared-components/architecture-rules-Modules.md

### `architecture.md` — UI Module - Architecture Guide (2025)


# UI Module - Architecture Guide (2025)

> **
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

### `audits/quality-gates.md` — UI quality gate audit


# UI quality gate audit

Conditional tenant-default tests use PHPUnit's supported skip API and remain
explicit about why the fixture cannot be observed in a tenant-configured run.

### `best-practices-1.md` — Best Practices UI


# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze

### `blade-data-handling-1.md` — Data Handling in Blade Components


# Data Handling in Blade Components

This document outlines best practices for data handling in Blade components, particularly in theme blocks used for content sections.

## Core Principles

### 1. Explicit Props Definition

All Blade components should explicitly define their expected properties using the `@props` directive:

```blade
@props([
    'title' => null,
    'description' => null,
    'url' => null,
    'items' => [],
    // Additional props with sensible defaults
])
```

### `blocks-system-1.md` — Sistema di Blocchi


# Sistema di Blocchi

## Introduzione
Il sistema di blocchi di il progetto è un'architettura modulare che permette di costruire pagine e componenti attraverso blocchi riutilizzabili. Ogni blocco è un componente Filament che genera una struttura JSON standardizzata e viene renderizzato attraverso un componente Blade dedicato.

## Architettura

### Struttura Base
```
laravel/Modules/Cms/
├── app/
│   └── Filament/
│       └── Blocks/           # Definizioni Filament dei blocchi
├── Resources/
│   └── views/
│       └── components/
│           └── blocks/       # Componenti Blade per il rendering
└── docs/
    └── blocks/              # Documentazione dei blocchi

### `bmad/audit.md` — Audit BMAD — UI


# Audit BMAD — UI

SSoT dettagliata: [audits/ui-audit.md](./audits/ui-audit.md) · scopo: [purpose.md](documenti-condensati.md)

**In una frase:** UI è il vocabolario visivo condiviso (componenti, widget, colonne, layout tabella): fa sì che la stessa cosa abbia lo stesso aspetto e lo stesso comportamento in tutti i moduli che lo consumano.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 133 |
| Test PHP | 87 |
| Models | 4 |
| Policy (`return true`) | 1 (2) |
| Resource | 0 |
| Widget | 12 |
| Actions | 6 in `app/Actions/*.php` (11 file PHP con `Action` nel percorso) |
| Services | 5 |
| Migration | 3 |

### `bmad/audits/ui-audit.md` — Audit approfondito — UI


# Audit approfondito — UI

## Scopo (il perché)

UI è il **vocabolario visivo condiviso**: la stessa cosa ha lo stesso aspetto e comportamento
in tutti i moduli (colonne, widget, layout tabella, blocchi, icone). Non ha dominio HR e non
ha Resource proprie: è una libreria consumata da Xot, User, Incentivi, Indennita*
([purpose.md](../../wiki/topics/purpose.md)). Il rischio qui è la **deriva**: componenti demo, dati finti e
stringhe letterali che si propagano a tutti i consumatori.

## Metodo

Source-first, 2026-11-16: `find`/`grep` su `app/`, `tests/`, `database/`; lettura di
`Filament/Pages/Dashboard.php`, `Models/Policies/UiBasePolicy.php`, `Filament/Components/Schema/PersonForm.php`,
`Services/*`, 3 test di modello; PHPStan sul solo modulo. Nessuna UI inventata, nessun DB toccato.

## I

### `bmad/brainstorming.md` — UI — Brainstorming

title: "UI - Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
bmad_status: active
qmd: "UI brainstorming duplicazioni trait enum Map fallback dati config decisioni aperte"
module: UI
related:
  - ./brainstorming/module-opportunities.md
  - ./architecture.md
  - ./architecture/module-boundary.md
  - ./epics/epic-1-design-system-components.md
  - ./stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md
---

# UI — Brainstorming
scope: ui-docs
updated: 2026-10-07
---

### `bmad/decision-log.md` — Decision log — UI


# Decision log — UI

## Audit source-first 2026-11-16

Decisioni proposte dall'audit. Formato: ADR breve (stato, impatto, decisione, perché, evidenza).

### ADR-UI-01 — Dashboard UI senza dati finti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** La dashboard del pannello `ui::admin` mostra solo widget reali; `TestWidget`/`TestChartWidget` passano a `tests/Fixtures`.
- **Perché:** Un admin non deve leggere metriche inventate; UI è il vocabolario condiviso, non una vetrina.
- **Evidenza:** [audits/ui-audit.md](./audits/ui-audit.md)

### ADR-UI-02 — Nessun test per modelli inesistenti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice

### `bmad/epics.md` — Epic e story — UI


# Epic e story — UI

Scopo del modulo: vocabolario visivo condiviso (componenti, widget, colonne, layout tabella) consumato da tutti i moduli ([purpose.md](documenti-condensati.md)).

## Epic da audit 2026-11-16

Ogni story nasce da un finding di [audits/ui-audit.md](./audits/ui-audit.md); prima del fix:
lock (`bashscripts/lock/lock.sh`), Pest rosso, PHPStan max, poi `unlock.sh`. Nessun `migrate:fresh`, solo migrate additivo.

### Epic UI-A — Rimuovere demo e dati finti (P1)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `ui-dashboard-real-widgets` | Dashboard con soli widget reali o vuota | nessun valore letterale in `Dashboard.php`; `TestWidget` solo in tests |
| `ui-remove-phantom-model-tests` | Eliminare Asset/Component/ThemeModelTest | 0 `@phpstan-ignore`

### `bmad/livewire-inventory.md` — Inventario UI: Livewire HTTP → Filament widget


# Inventario UI: Livewire HTTP → Filament widget

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Gli altri documenti in `docs/bmad/` che trattano lo stesso argomento vanno letti come satelliti di questo, non come fonti alternative (vedi la sezione "Correzione" più sotto).

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Allineamento fleet **W0 ✓** (2026-10-20): [inventario Xot](../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md) · [fleet story](../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md): panel-first **REUSE*

### `bmad/philosophy.md` — UI Module: Philosophy, Purpose, and Design Principles


# UI Module: Philosophy, Purpose, and Design Principles

**Date:** December 23, 2025

## 🎯 Purpose and Core Responsibilities

The `UI` module is the dedicated component responsible for managing and standardizing the application's User Interface (UI) elements, components, and overall presentation logic. Its core purpose is to provide a consistent, reusable, and efficient foundation for frontend development across all other modules. Given the minimalist nature of its `ServiceProvider`, the module is designed to:

1.  **Modular UI Component Discovery:** Serve as the central mechanism for discovering and registering modular Blade components, Livewire components, and other UI-related assets that can be reused throughout the application. The `getComponentViewPath()` method, leveraging `GetModul

### `stories/0033-schema-org-reusable-components.story.md` — Story: componenti riutilizzabili schema.org

# Story: componenti riutilizzabili schema.org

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

### `stories/0038-phpstan-ui-fixes.story.md` — Story: Fix PHPStan Level 10 Errors in UI Module


# Story: Fix PHPStan Level 10 Errors in UI Module

## Context
UI module has test file errors referencing non-existent Ptv module.

## Errors to Fix

### 1. UI/tests/Feature/GroupColumnTest.php
- Line 336: Access to constant `Dip` on unknown class `Modules\Ptv\Enums\WorkerType`
- Line 343: Class `Modules\Ptv\Enums\WorkerType` not found
- Line 344: Call to method `getLabel()` on unknown class `Modules\Ptv\Enums\WorkerType`

## Acceptance Criteria
- [ ] All PHPStan errors in UI module resolved
- [ ] `phpstan analyse Modules/UI --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/UI/tests Modules/UI/tests`
- [ ] Code style: `pint --test --dirty Modules/UI`
- [ ] Docs updated in `Modules/UI/docs/`

### `stories/0039-cluster3-phpstan-swarm-2.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `stories/0040-cluster3-phpstan-swarm.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `bmad/stories/0020-continuazione-domani.md` — UI — Continuazione Domani


# UI — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22, post cleanup marker root)

- Commit recenti reali: `fdda5618` (rimossi `ARCHITECTURE.md`/`PHILOSOPHY.md`/`TESTING.md` root con marker irrisolti) e `e6bb00a1` (risolti marker in `.github/contributing.md` e `README.md` root, corretto `.gitignore` graphify-out) — verificato: `README.md` root ora **0 marker**.
- Story `docs/stories/0034-root-hygiene-conflict-markers.story.md` (status `review`) copre esattamente questi due commit — lavoro fatto, manca solo il flip a `done`.
- **Il modulo e' scritto in questo momento da un daemon auto-commit concorrente** (commit `.`, autore `marco76tv`/`Marco Xot`): durante *questa stessa sessione* e' arrivato un nuovo commit `c6a14359` (`.`) che ha committato i due file BMAD boilerplat

### `stories/0044-filament-layout-directives.story.md` — Direttive Filament nel layout UI


# Direttive Filament nel layout UI

## Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

## Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza*

### `bmad/stories/0023-git-status-fleet-merge-markers-ui.story.md` — git-status-fleet-merge-markers-ui


# git-status-fleet-merge-markers-ui

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(`<<<<<<<`, `=======`, `>>>>>>>`, varianti diff3 `||||||||`), secondo la strategia canonica
della story Xot/merge-marker-fleet-residue:

- HEAD pulito → `git checkout HEAD -- file`
- HEAD sporco → restore blob dell'ultimo commit pulito in history
- nessuna versione pulita → MANUAL

Tool: `bashscripts/tools/resolve-merge-markers.sh` (detection: marker fuori dai code fence ```` ``` ````).

## Stato iniziale

- Branch: `dev`, up to date con `laraxot/dev`, worktree pulito (0 dirty, 0 unmerged).
- `.gitattributes`: già pulito, nessun marker (nessuna copia template necessaria).
- Lock: `bashscripts/lock/git-status-fleet-UI.lock` (preso dal fleet orchestrator).

## R

### `stories/0037-module-bmad-audit-2.story.md` — Story — UI: baseline BMAD

# Story — UI: baseline BMAD

Come manutentore del modulo UI, voglio una baseline BMAD verificabile, così da poter pianificare lavoro senza confondere ipotesi, WIP e comportamento osservato.

## Acceptance criteria

- [ ] Confermare API pubblica e confini con riferimenti a codice reale.
- [ ] Inventariare i flussi critici e collegarli a test Pest.
- [ ] Misurare PHPStan/Pest nel contesto stabile del modulo.
- [ ] Registrare dipendenze, rischi e decisioni nel modulo.
- [ ] Aggiornare lo stato reale in `docs/sprint-status.yaml`.

## Task

- [ ] Revisione architettura.
- [ ] Brainstorming con stakeholder.
- [ ] Decomposizione epic in story più piccole.
- [ ] Quality gate e second-brain write-back.

### `stories/0041-ui-guest-header-ux.story.md` — Obiettivo funzionale


## Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

## Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

## Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.

### `bugfix/groupcolumn-architectural-violations.md` — Bugfix: GroupColumn Architectural Violations


# Bugfix: GroupColumn Architectural Violations

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

## Problema

**Multiple Violazioni Regole Architetturali Laraxot** nel file `GroupColumn.php` e relativa view.

## 🔴 Violazioni Critiche

### 1. Reference Diretta a Classe Filament

```php
// ❌ PRIMA - Linea 28
return $item instanceof \Filament\Tables\Columns\Column;
```

**Violazione**: MAI referenziare classi Filament direttamente

### `bugfix/iconcolumn-view-path-fix.md` — Bugfix: IconColumn View Path Mismatch


# Bugfix: IconColumn View Path Mismatch

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

## Problema

**View Path Non Corrispondente**:

Il file `IconColumn.php` referenziava una view che non esisteva:

```php
protected string $view = 'ui::filament.tables.columns.icon-column';
// Cercava: icon-column.blade.php
// Esisteva: icon.blade.php
```

**Impatto**: Errore 404 quando la colonna veniva renderizzata.

### `bugfix-icons-missing.md` — bugfix-icons-missing


See canonical documentation: ../../../Themes/docs/shared-components/bugfix-icons-missing.md

### `bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025


# Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025

## Problema Identificato

**Errore**: `Symfony\Component\ErrorHandler\Error\FatalError - Internal Server Error`
**Messaggio**: `Access level to Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction::getCurrentLayout() must be public (as in class Modules\UI\Filament\Actions\Table\HasTableLayout)`

## Causa Radice

La classe `TableLayoutToggleTableAction` aveva due problemi principali:

1. **Import del trait sbagliato**: Stava importando `Modules\UI\Traits\TableLayoutTrait` invece di `Modules\UI\Filament\Actions\Table\TableLayoutTrait`
2. **Classe base errata**: Estendeva `Filament\Actions\Action` invece di `Filament\Tables\Actions\Action`

## Soluzioni Implementate

### 1. Correzione Import Trait

**Prim

### `case-conflicts.md` — Case-Insensitive File Conflicts


# Case-Insensitive File Conflicts

File duplicati rilevati nel modulo `UI`:

- `Modules/UI/.github`: `CONTRIBUTING.md`, `contributing.md`
- `Modules/UI/.github`: `SECURITY.md`, `security-2.md`
- `Modules/UI/docs`: `README.md`, `readme.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

- `Modules/UI/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/UI/.github`: `SECURITY.md`, `SECURITY.md`
- `Modules/UI/docs`: `README.md`, `README.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

Uniformare ciascuna coppia scegliendo un'unica versione (in genere `README.md`, `CONTRIBUTING.md`, ecc.) e rimuovere i duplicati.

### `chart-components-1.md` — Componenti Chart


# Componenti Chart

## Introduzione
I componenti chart forniscono visualizzazioni grafiche dei dati, utilizzando Chart.js come motore di rendering. Supportano vari tipi di grafici e sono altamente personalizzabili.

## Componenti Disponibili

### LineChart
```blade
<x-ui::line-chart
    :title="'Andamento Utenti'"
    :labels="['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu']"
    :datasets="[
        [
            'label' => 'Nuovi Utenti',
            'data' => [65, 59, 80, 81, 56, 55],
            'borderColor' => '#4CAF50',
            'tension' => 0.1
        ]

### `charts/chartjs-datalabels-multiple-labels-complete-guide.md` — Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)


# Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)

**Versione:** 1.0
**Data:** Gennaio 2026
**Target:** Filament 5.x, Laravel 12.x, Modulo UI
**Livello:** Guida "a prova di stupido" - passo dopo passo

> **Riferimento Ufficiale:** [chartjs-plugin-datalabels - Multiple Labels Sample](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)
> **Guida Generale:** [Guida Completa Chart Module](chartjs-datalabels-multiple-labels-complete-guide.md)

---

## 📋 Indice

1. [Introduzione](#introduzione)
2. [Prerequisiti Modulo UI](#prerequisiti-modulo-ui)
3. [Installazione nel Modulo UI](#installazione-nel-modulo-ui)
4. [Configurazione Widget UI](#configurazione-widget-ui)
5. [Esempi Specifici UI](#esempi-specifici-ui)

### `cms-link-1.md` — Collegamenti al Modulo Cms


# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../Cms/docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../Cms/docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../Cms/docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../Cms/docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

### `cms-themes-link.md` — Collegamenti ai Temi nel Modulo Cms


# Collegamenti ai Temi nel Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms per quanto riguarda i temi.

## Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

## Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](../../Cms/docs/theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](../../Cms/docs/theme-build-process.md) - Dettagli sul processo di build
- [Struttura dei Temi](../../Cms/docs/themes/structure.md) - Organizzazione dei file nei temi
- [Frontoffice](../../Cms/docs/fron

### `cms-themes-link_1.md` — cms-themes-link_1


See canonical documentation: ../../../Themes/docs/shared-components/cms-themes-link-1.md

### `components/archive/full-calendar.md` — FullCalendar Component for Filament

# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

```php

### `components/archive/full_calendar.md` — FullCalendar Component for Filament

# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

```php

### `components/legacy/full-calendar.md` — FullCalendar Component for Filament


# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/UI` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `conflict-resolution.md` — Conflict Resolution — Module UI


# Conflict Resolution — Module UI

## Summary
- **Files resolved**: 48
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- app/View/Components/Render/Block.php

## Documentation Files
- docs/algolia-docsearch-2.md
- docs/architecture.md
- ../../Activity/docs/best-practices-3.md
- docs/blade_data_handling.md
- docs/blocks_system.md
- docs/bugfix-table-layout-action.md
- docs/chart_components.md
- docs/cms_link.md

### `conflitti-merge-risolti.md` — Conflitti di Merge Risolti nel Modulo UI


# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti (2025-05-13)

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2

### `consolidation-plan.md` — Piano Consolidamento Documentazione - Modulo UI


# Piano Consolidamento Documentazione - Modulo UI

## Obiettivo

Consolidare la documentazione rimuovendo duplicati e file obsoleti, mantenendo una sola fonte di verità per ogni argomento.

## Regole di Consolidamento

1. **Convenzione naming**: Usare sempre trattini (`-`) invece di underscore (`_`)
2. **Nomi file**: Maiuscole solo per `README.md`, tutto il resto minuscolo
3. **Date nei nomi**: Rimuovere date dai nomi file (spostare in archive se necessario)
4. **Versione da mantenere**: Mantenere sempre la versione più completa e aggiornata

## File Duplicati da Consolidare

### 1. Advanced Form Components
- ❌ `advanced_form_components.md` → Eliminare
- ✅ `advanced-form-components.md` → Mantenere

### `consolidation-script.md` — Script Consolidamento Documentazione UI


# Script Consolidamento Documentazione UI

## File Vuoti da Eliminare

Questi file sono vuoti (0 bytes) e possono essere eliminati:

```bash
cd laravel/Modules/UI/docs

# File vuoti con underscore
rm -f advanced_form_components.md
rm -f blade_data_handling.md
rm -f naming-conventions.md
rm -f phpstan_fixes_2025.md
rm -f phpstan_fixes.md
```

## File Duplicati da Eliminare

### `convenzioni-naming-campi-1.md` — Convenzioni di Naming dei Campi


# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../../Activity/docs/best-practices-3.md)
- [Errori Comuni UI](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Implementazione Corretta](../examples/correct-implementation.md)

## Campi Nome e Cognome

### ❌ NON FARE
```php
TextInput::make('name')  // ❌ Ambiguo: potrebbe essere solo nome o nome completo
TextInput::make('surname')
```

### ✅ FARE - Caso 1: Campi Separati
```php
TextInput::make('first_name')  // ✅ Chiaro: solo nome
TextInput::make('last_name')   // ✅ Chiaro: solo cognome

### `copilot-redundancy-audit.md` — copilot-redundancy-audit


Copilot Redundancy Audit — 2026-05-25

Sintesi
- Componenti UI e snippet CSS/Blade ripetuti tra temi e moduli; duplicazioni possono essere DRYed in pattern library.

Raccomandazioni
- Estrarre componenti riutilizzabili e documentarli nella theme/module shared library.
- Aggiornare "second brain" indicando dove trovare il componente canonico e come usarlo.

Autore: Copilot CLI

### `custom-404-page-1.md` — Custom 404 Page {#custom-404-page}


# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
</div>
@endsection
```

### `customizing-your-site-1.md` — Customizing Your Site {#customizing}

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';

### `design-system-1.md` — Design System


# Design System

## Panoramica
Il design system definisce gli standard visivi e di interazione per garantire coerenza in tutta l'applicazione.

## Componenti Base

### 1. Tipografia
```css
/* Font Family */
--app-font-sans: 'Inter', sans-serif;
--app-font-serif: 'Merriweather', serif;
--app-font-mono: 'JetBrains Mono', monospace;

/* Font Sizes */
--app-text-xs: 0.75rem;
--app-text-sm: 0.875rem;
--app-text-base: 1rem;
--app-text-lg: 1.125rem;

### `development-workflow-rules.md` — Development Workflow Rules - UI Module


# Development Workflow Rules - UI Module

**Date**: [DATE]
**Status**: Active
**Purpose**: Document the mandatory development workflow for UI module

## 🚨 Mandatory Workflow Rules

### Rule 1: Code Quality Check Cycle
**AFTER EVERY FILE MODIFICATION**, you MUST:

1. **PHPStan Analysis**
   ```bash
   ./vendor/bin/phpstan analyse path/to/modified/file.php --level=max
   ```

2. **PHPMD Analysis**
   ```bash
   ./vendor/bin/phpmd path/to/modified/file.php text cleancode,codesize,design,naming,unusedcode

### `disabled-components.md` — Disabled/Stale Components in UI Module


# Disabled/Stale Components in UI Module

**Status**: Documentation of unavailable dependencies
**Date**: 2026-06-18

## Overview

UI module contains several components that depend on modules not installed in this project.
These are documented here for reference and future restoration if those modules are added.

## Disabled Components

### 1. InteractiveMap.php (Livewire Component)

**Location**: `app/Livewire/Components/Map/InteractiveMap.php.old`
**Status**: ❌ Disabled (renamed to .old)
**Reason**: Depends on `Modules\Geo\Services` which is not installed

#### Dependencies

### `dry-kiss-analysis.md` — DRY & KISS Analysis - Modulo UI


# DRY & KISS Analysis - Modulo UI

**Data:** 15 Ottobre 2025
**DRY Score:** 🥇 **99%** - CAMPIONE!
**KISS Score:** 🥇 **98%** - CAMPIONE!

## 🏆 Hall of Fame

### BaseModel PERFETTO
```php
abstract class BaseModel extends XotBaseModel
{
    // COMPLETAMENTE VUOTO!
    // Tutto ereditato da XotBaseModel
}
```

**Righe:** 4 (solo dichiarazione classe)
**DRY Level:** 🥇 **99% - IL MIGLIORE!**

### `duplicate-methods-report.md` — Report: Metodi con nome duplicato nei moduli e nei temi


# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei

### `filament/listrecords.md` — List Records in Filament


# List Records in Filament

## Estensione Corretta

```php
// ❌ ERRATO: Non estendere ListRecords
use Filament\Resources\Pages\ListRecords;

class ListMyRecords extends ListRecords
{
    // ...
}

// ✅ CORRETTO: Estendere XotBaseListRecords
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListMyRecords extends XotBaseListRecords
{
    protected static string $resource = MyResource::class;

### `filament-4x-upgrade-report.md` — Rapporto Aggiornamento Filament 4.x - Modulo UI


# Rapporto Aggiornamento Filament 4.x - Modulo UI

**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

## 🔧 Correzioni Implementate

### 1. Widget FullCalendar Disabilitato
**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x
**Soluzione**: Disabilitazione temporanea del widget

**File disabilitato**:
- `UserCalendarWidget.php` - esteso `FullCalendarWidget` da `saade/filament-fullcalendar`

**Modifiche applicate**:
```php
// PRIMA (errore)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends FullCalendarWidget

### `filament-blade-components-usage-1.md` — Utilizzo dei Componenti Blade di Filament


# Utilizzo dei Componenti Blade di Filament

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Utilizzo delle Icone](#utilizzo-delle-icone)
- [Migrazione da Componenti Personalizzati](#migrazione-da-componenti-personalizzati)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament , con particolare attenzione alla sostituzione dei componenti personalizzati con quelli forniti da Filament.

## Componenti Disponibili

Filament fornisce una serie di componenti Blade pronti all'uso che dovrebbero essere utilizzati al posto dei componenti personalizzati quando possibile:

### Componenti UI Principali

### `filament-dropdown-avatar-usage-1.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/Modules/UI/docs/archive/filament-components-usage-2.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo de

### `filament-fileupload-1.md` — FileUpload Component in Filament


# FileUpload Component in Filament

## Metodi Disponibili

### Configurazione Base
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
```

### UI/UX
```php
FileUpload::make('document')
    ->downloadable()
    ->previewable()

### `filament-fileupload-components-1.md` — Componenti FileUpload in Filament


# Componenti FileUpload in Filament

## Errore Comune: prefixIcon
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i componenti FileUpload.

### ❌ Errato
```php
Forms\Components\FileUpload::make('certifications')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->label('Certificazioni');
```

### ✅ Corretto
```php
Forms\Components\FileUpload::make('certifications')
    ->label('Certificazioni')
    ->icon('heroicon-o-document-text') // Usare icon() invece di prefixIcon()
    ->buttonLabel('Carica certificazioni')
    ->disk('public')

### `filament-resources-structure-1.md` — Struttura delle Filament Resources


# Struttura delle Filament Resources

## Panoramica
Questo documento descrive la struttura e l'organizzazione delle Filament Resources nel progetto il progetto, con particolare attenzione all'integrazione con il modulo Xot.

## Struttura Base
Le Filament Resources seguono una struttura gerarchica standardizzata:

```
laravel/
└── Modules/
    ├── Xot/
    │   └── app/
    │       └── Filament/
    │           └── Resources/
    │               └── Pages/
    │                   ├── XotBaseListRecords.php
    │                   ├── XotBaseCreateRecord.php
    │                   └── XotBaseEditRecord.php

### `filament-vscode-1.md` — Filament VSCode Extension


# Filament VSCode Extension

## Panoramica

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

## Caratteristiche

### 1. Snippets

#### Form Components
- `fil-text` → TextInput
- `fil-select` → Select
- `fil-textarea` → Textarea
- `fil-checkbox` → Checkbox
- `fil-toggle` → Toggle
- `fil-date` → DatePicker
- `fil-time` → TimePicker
- `fil-file` → FileUpload

### `filamentropdown-avatar-usage.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)

- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/modules/ui/docs/filament-components-usage-2.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare

### `flags-components-1.md` — Componenti SVG Bandiere nel Modulo UI


# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Modules/Cms/docs/sections/header-language-user-dropdown-3.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/header-language-user-dropdown-3.md)

## Panoramica

Il modulo UI di <nome progetto> include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

#

### `form-components-1.md` — Componenti Form


# Componenti Form

## Introduzione

I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.

## Componenti Disponibili

### InlineDatePicker

Un componente avanzato per la selezione di date che mostra un calendario inline con la possibilità di abilitare/disabilitare date specifiche.

```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->enabledDates(['2025-06-05', '2025-06-21', '2025-06-25'])
    ->calendarConfig([
        'locale' => 'it',

### `form-filament-widgets.md` — Utilizzo dei Widget Filament per i Form in il progetto


# Utilizzo dei Widget Filament per i Form in il progetto

## Indice
- [Introduzione](#introduzione)
- [Perché Filament per i Form](#perché-filament-per-i-form)
- [Vantaggi nell'Ecosistema il progetto](#vantaggi-nellecosistema-<nome progetto>)
- [Esempi di Implementazione](#esempi-di-implementazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

il progetto utilizza esclusivamente i widget Filament per la creazione e gestione dei form in tutta l'applicazione. Questa scelta architetturale non è casuale, ma il risultato di una valutazione attenta dei vantaggi che questo approccio offre in termini di sviluppo, manutenibilità e coerenza dell'interfaccia utente.

## Perché Filament per i Form

La scelta di utilizzare i widget Filament per tutti i form di il proge

### `geo-dependency-violation-interactive-map.md` — Rimosso InteractiveMap — violava regola "UI non importa Geo"


# Rimosso InteractiveMap — violava regola "UI non importa Geo"

## Problema

`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php` importava 5 classi di `Modules\Geo\Actions\{Map,Geocoding}\*` che **non esistevano** (`class.notFound` in PHPStan), e violava comunque la regola architetturale non negoziabile: `Modules/UI` non deve dipendere da `Modules/Geo` (la direzione corretta è Geo → UI).

## Analisi prima di intervenire

- Nessun file nel monorepo referenzia `InteractiveMap` (né tag Livewire, né route/page, né altro componente): `grep -rln "InteractiveMap" Modules` non trova nulla fuori dal componente stesso.
- Le 5 Action Geo richieste (`GetMapMarkersAction`, `GetMapStatsAction`, `ExportMapDataAction`, `GeocodeAddressAction`, `GetGeocodingSuggestionsAction`) non esistono in `Modu

### `getting-started-1.md` — Getting Started {#getting-started}


# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Give your

### `glossary.md` — Glossario di dominio UI

# Glossario di dominio UI

<!-- Le parole del dominio e dove stanno nel codice. Topology di AGENTS.md punta qui.
     Un termine per riga; se glossario e codice non coincidono, vale il codice e si corregge il glossario. -->

| Termine | Significato | Nel codice |
|---|---|---|
| <!-- termine --> | <!-- cosa vuol dire per il business, con unità e stati se servono --> | <!-- classe, colonna, rotta --> |

### `iconstatesplitcolumn-implementation-1.md` — IconStateSplitColumn Implementation


# IconStateSplitColumn Implementation

## Overview

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.

## Key Features

### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large sc

### `id-column-record-anchor.md` — IDColumn: colonna id e ancora della riga


# IDColumn: colonna id e ancora della riga

SSoT decisione: [ADR 0002](adr/0002-idcolumn-mandatory-on-tables.md).
Sigma history: foglie = `getTableColumns()` + `withIdColumn()` (ADR Ptv
[0005](../../Ptv/docs/adr/0005-gettablecolumns-not-domain-prefix.md)) — mai
`getSigmaTableColumns`.

```php
'id' => IDColumn::make('id'),
```

Rendering: self-link `#record-{id}` + `copyable()` sull'id grezzo.

### `inline-date-picker_1.md` — inline-date-picker_1


See canonical documentation: ../../../Themes/docs/shared-components/inline-date-picker-1.md

### `investigation/ui-investigation.md` — Investigation: UI Component System

# Investigation: UI Component System

## Problem Statement
Il modulo UI ha 33 stories ma manca un'investigation che analizzi le feature mancanti e proponga miglioramenti architetturali.

## Current State
- Stories: 33 (phpstan cleanup, component refactoring, Filament integration)
- Architettura: Actions, Filament, Livewire, Components, Forms, Models, Providers, Rules, Services, Traits
- Decision-log: presente (threaded record)

## Feature Missing
1. **Design System Tokens** - Token mapping per tutti i componenti (colori, spacing, radius, elevation)
2. **Component Library** - Documentazione componenti riutilizzabili con API pubblica
3. **Accessibility Audit** - Verifica APCA contrast, stati focus-visible, prefers-reduced-motion
4. **Visual Regression** - Baseline screenshots per componenti

### `lang-link-1.md` — Collegamento alle Traduzioni del Modulo UI


# Collegamento alle Traduzioni del Modulo UI

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link-2.md
* [lang-link-2.md](../../Lang/docs/lang-link-2.md)
* [lang-link-2.md](../../Lang/docs/lang-link-2.md)
*

### `layouts-and-themes-1.md` — Versione HEAD


### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale

### `legacy/architecture-rules.md` — Regole Architetturali


# Regole Architetturali

## Principi Fondamentali

1. **No Controller Manuali**
   - Non creare controller manualmente
   - Utilizzare Filament per la gestione del backend
   - Utilizzare Folio per la gestione delle pagine

2. **No Route Manuali**
   - Non modificare `web.php`
   - Non aggiungere route manualmente
   - Lasciare che Filament e Folio gestiscano le rotte

3. **No Middleware Personalizzati**
   - Utilizzare i middleware forniti da Filament e Folio
   - Non creare middleware personalizzati per la gestione delle rotte
   - Utilizzare i middleware di localizzazione forniti da Laravel Localization

### `legacy/bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025


# Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025

## Problema Identificato

**Errore**: `Symfony\Component\ErrorHandler\Error\FatalError - Internal Server Error`
**Messaggio**: `Access level to Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction::getCurrentLayout() must be public (as in class Modules\UI\Filament\Actions\Table\HasTableLayout)`

## Causa Radice

La classe `TableLayoutToggleTableAction` aveva due problemi principali:

1. **Import del trait sbagliato**: Stava importando `Modules\UI\Traits\TableLayoutTrait` invece di `Modules\UI\Filament\Actions\Table\TableLayoutTrait`
2. **Classe base errata**: Estendeva `Filament\Actions\Action` invece di `Filament\Tables\Actions\Action`

## Soluzioni Implementate

### 1. Correzione Import Trait

**Prim

### `legacy/filament_dropdown_avatar_usage.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/Modules/UI/docs/FILAMENT_COMPONENTS_USAGE.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo dell'Avatar

### `legacy/flags-components.md` — Componenti SVG Bandiere nel Modulo UI


# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di Quaeris include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura d

### `legacy/mcp-integration.md` — Integrazione dei Server MCP con il Modulo UI


# Integrazione dei Server MCP con il Modulo UI

## Panoramica

Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila3_mono.
Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila5_mono.

## Server MCP Consigliati

Per il modulo UI, si consigliano i seguenti server MCP:

### 1. Puppeteer

**Scopo**: Automazione del browser per testing, screenshot e interazioni con l'interfaccia utente.

**Casi d'uso**:
- Generazione automatica di screenshot per documentazione
- Testing aut

### `legacy/paths-and-assets.md` — AVVISO IMPORTANTE (2025-05-13)


# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e

### `manuale-uso-attori.md` — Manuale d'uso per attori — UI

# Manuale d'uso per attori — UI

## Scopo e perimetro

UI fornisce componenti Blade, tema/chrome Filament, tabelle, blocchi, icone,
widget e dati di presentazione. Legge alcuni dati dell'utente autenticato e
preferenze UI, ma non è il modulo che decide identità, ruoli o autorizzazioni.

## Attori e capacità effettive

| Attore | Capacità nel modulo UI |
|---|---|
| Ospite | Può ricevere la resa UI pubblica. `GetUserDataAction` restituisce `null` in assenza di autenticazione; non viene quindi attribuito un profilo UI autenticato. |
| Utente autenticato | La UI può mostrare nome, email, avatar, primo ruolo e permessi restituiti dall'azione dati utente. Può usare le preferenze esposte dal tema, come il cambio modalità scura quando abilitato. |
| Utente in gruppo/ruolo | N/A come capacità di d

### `merge-conflict-markers-committed.md` — Marker di merge committati nel modulo UI


# Marker di merge committati nel modulo UI

> `phpstan analyse Modules` si fermava a **6 errori `phpstan.parse`** senza analizzare
> nulla: `Syntax error, unexpected T_SL`. `T_SL` è l'operatore `<<`, cioè l'inizio di
> `<<<<<<< HEAD`. Nove file del modulo `UI` erano stati committati con i marker di
> conflitto dentro.
## Come si riconosce
Un errore `phpstan.parse` **non è ignorabile** e blocca il resto dell'analisi. Se il
messaggio cita `T_SL` o `unexpected EOF`, cerca i marker prima di qualsiasi altra ipotesi:
```bash
cd laravel && git grep -ln '^<<<<<<< ' -- 'Modules/**/*.php'
```
## I nove file e il criterio applicato
| File | Le due varianti | Criterio |
|---|---|---|
| `Blocks/Navigation.php`, `Blocks/Page.php`, `Blocks/Slider.php` | `getFormSchema` vs `getFormSchemaOld` | **`getForm

### `module-ui.md` — Modulo UI


# Modulo UI

## Informazioni Generali
- **Nome**: `laraxot/module_ui_fila3`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

- **Repository**: https://github.com/laraxot/module_ui_fila3.git

- **Nome**: `laraxot/module_ui_fila5`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

## Service Providers
1. `Modules\UI\Providers\UIServiceProvider`
2. `Modules\UI\Providers\Filament\AdminPanelProvider`

### `multi-org-sync-laraxot-provtv.md` — Sincronizzazione multi-organizzazione (laraxot + provtv)


# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale.

### `naming-conventions-1.md` — Collegamenti tra versioni di naming-conventions.md


## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../Xot/docs/naming-conventions.md)
* [naming-conventions.md](../../Patient/docs/naming-conventions.md)

### `naming-rules-1.md` — Regole di Naming nei Moduli


# Regole di Naming nei Moduli

## Regola: No Nomi Specifici dell'Applicazione

### Motivazione
I moduli devono essere generici e riutilizzabili. L'uso di nomi specifici dell'applicazione (come "il progetto") nella documentazione dei moduli:
1. Riduce la riutilizzabilità del modulo
2. Crea accoppiamento stretto con l'applicazione specifica
3. Rende più difficile il riutilizzo in altri progetti
4. Viola il principio di modularità

### Esempi

❌ **Non Corretto**:
```md
# Design System il progetto
Il design system di il progetto definisce...
```

### `navigation-components-1.md` — Componenti di Navigazione


# Componenti di Navigazione

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Gestione dell'Autenticazione](#gestione-dellautenticazione)
- [Localizzazione](#localizzazione)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti di navigazione , con particolare attenzione alla gestione condizionale dell'autenticazione e alla localizzazione.

## Componenti Disponibili

### Componenti di Navigazione Principali

- `<x-blocks.navigation.user-dropdown>` - Dropdown utente (visualizzato solo per utenti autenticati)
- `<x-blocks.navigation.login-buttons>` - Pulsanti di login/registrazione (visualizzati solo per utenti non autenticati)

### `on-demand-pattern.md` — On-Demand Pattern — Module **UI**


# On-Demand Pattern — Module **UI**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

### `overview-extended.md` — 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia


# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 3.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan level 10](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 4.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](htt

### `paths-and-assets-1.md` — AVVISO IMPORTANTE (2025-05-13)


# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e

### `patterns.md` — UI — Decisioni Architetturali e Patterns


# UI — Decisioni Architetturali e Patterns

> **Scopo**: Raccogliere decisioni architetturali, workflow core, e anti-pattern da evitare nel modulo UI.

## 🎯 Decisioni Architetturali Fondamentali

### 1. Blade Components con Prefisso x-ui::ui.

**Decisione**: Tutti i Blade components devono usare il prefisso `x-ui::ui.` per distinguerli da componenti Filament e package third-party.

**Motivo**:
- Evita collisioni di naming con Filament native components
- Rende evidente l'origine del componente (UI module)
- Facilita namespace organization e discovery

**Implementazione**:

```blade
<!-- ✅ CORRETTO: Prefisso x-ui::ui. -->

### `performance-optimization.md` — Performance Optimization — Module **UI**


# Performance Optimization — Module **UI**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `philosophy-dev-rules.md` — UI Module Philosophy


# UI Module Philosophy

Reusable components, design system, and patterns for Filament, Folio, and Volt across all 47 modules.

## First Principle

> **One component library, infinite uses. Filament for admin, Folio+Volt for public, DRY everywhere.**

UI components are shared, not reinvented per module. Patterns are consistent. Base classes from Xot are extended, not bypassed.

## The Rules

### 1. Xot-First Components, Never Filament Direct

All UI components extend Xot base classes:
```php
// Resources
class MyResource extends XotBaseResource { }

### `phpmd-improvements.md` — Miglioramenti PHPMD e PHP Insights - Modulo UI - Aggiornamento Finale


# Miglioramenti PHPMD e PHP Insights - Modulo UI - Aggiornamento Finale

## Riepilogo Correzioni Completate

### Problemi Critici Risolti

#### 1. CyclomaticComplexity Ridotta

**IconStateColumn::configureIconCallbacks()**: Da 10 → <10
- Estratta logica in metodi separati:
  - `getIconFromState()`
  - `getColorFromState()`
  - `getLabelFromState()`

**GetAllIconsAction::execute()**: Da 10 → <10
- Estratta logica in metodi separati:
  - `extractIconsFromFactory()`
  - `processIconSets()`
  - `extractIconsFromSet()`

### `phpstan-error-analysis-strategy.md` — Strategia Correzione Errori PHPStan - RadioBadge.php


# Strategia Correzione Errori PHPStan - RadioBadge.php

**File**: `app/Filament/Forms/Components/RadioBadge.php`
**Errori**: 3

## 🔍 Analisi Approfondita Errori

### Errore #1: PHPDoc Parse Error (Line 24)

**Messaggio PHPStan**:
```
PHPDoc tag @return has invalid value
(BackedEnum&HasColor&HasIcon|null): Unexpected token "|", expected TOKEN_OTHER at offset 94
```

**Codice Attuale**:
```php
/**
 * Get enum value from string value.

### `phpstan-error-analysis.md` — Analisi Errori PHPStan - Modulo UI


# Analisi Errori PHPStan - Modulo UI

**Modulo**: UI
**Livello PHPStan**: max
**Status**: ✅ Corretto (0 errori)

## 📊 Risultati PHPStan

**Comando eseguito**: `./vendor/bin/phpstan analyse Modules/UI --memory-limit=-1`
**Livello**: max
**File con errori**: `app/Filament/Forms/Components/RadioBadge.php`
**Errori totali**: 0 (dopo correzione)

## 🔍 Errori Risolti

### Errore #1: PHPDoc Parse Error (Line 24) ✅

**Problema**: Sintassi PHPDoc non valida `BackedEnum&HasColor&HasIcon|null`

### `phpstan-fixes_2.md` — phpstan-fixes_2


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes-2.md

### `phpstan-level-10-cleanup.md` — PHPStan Level 10 Cleanup Session - [DATE]


# PHPStan Level 10 Cleanup Session - [DATE]

## Executive Summary

- Session precedente ([DATE]): ✅ zero errori PHPStan Level 10.
- Nuova esecuzione ([DATE]): ⚠️ rilevato 1 parse error in `UI/app/Filament/Blocks/Title.php` (`unexpected EOF`).
- Obiettivo attuale: ripristinare il blocco Title seguendo le specifiche documentate in `./index.md` e `./core/architecture.md`, quindi rilanciare `phpstan`.

**Metriche aggiornate**:
- **Starting errors (nuova run)**: 1 parse error
- **Final errors**: da risolvere
- **Files impattati**: `Blocks/Title.php`
- **Azioni richieste**: ricostruire blocco, aggiungere test snapshot

### Bloccante attuale

- **File**: `UI/app/Filament/Blocks/Title.php`
- **Errore**: `Syntax error, unexpected EOF on line 23`
- **Contesto**: blocco utilizzato nei layout descrit

### `phpstan-level-10-compliance.md` — PHPStan Level 10 Compliance - UI Module


# PHPStan Level 10 Compliance - UI Module

**Ultimo aggiornamento**: [DATE]
**Status**: ✅ Completamente conforme a PHPStan Level 10

## 📊 Stato Corrente
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: [DATE]

## 🔧 Correzioni Applicate

### 1. Instanceof Sempre Vero
**Problema**: Controllo instanceof tra stessa classe sempre vero
- **File corretto**: `app/Filament/Tables/Columns/SelectStateColumn.php`
- **Errore**: `instanceof.alwaysTrue`
- **Soluzione**: Rimosso controllo ridondante

```php

### `phpstan-level10-bugfixes-comprehensive.md` — PHPStan Level 10 Comprehensive Bugfixes


# PHPStan Level 10 Comprehensive Bugfixes

## Problema Generale
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.

## Moduli Interessati e Correzioni

### 🟢 **Media Module** - S3 Actions

### `phpstan-namespace-correction.md` — Correzione Namespace nel Modulo UI


# Correzione Namespace nel Modulo UI

## Problema Identificato
L'analisi PHPStan ha rilevato un errore nel namespace del modulo UI. Il namespace attuale è:
```php
namespace Modules\UI\app\Actions;
```

Mentre dovrebbe essere:
```php
namespace Modules\UI\Actions;
```

## Analisi dell'Errore

### Struttura Corretta dei Namespace
In un'applicazione Laravel modulare, la struttura dei namespace dovrebbe seguire questa convenzione:
```
Modules\{NomeModulo}\{TipoComponente}

### `phpstan-patterns.md` — PHPStan Level 10 - Pattern Riutilizzabili


# PHPStan Level 10 - Pattern Riutilizzabili

> **Modulo**: UI
> **Scopo**: Pattern pratici per raggiungere PHPStan Level 10 senza compromessi
> **Filosofia**: DRY + KISS - Pattern semplici, riutilizzabili, focalizzati sul PERCHÉ

---

## 🎯 Perché Questi Pattern

### Business Logic

**Type Safety = Meno Bug in Production**

Ogni `@phpstan-ignore` è un potenziale bug nascosto. PHPStan Level 10 garantisce che:
- Il codice fa ciò che dichiara di fare
- Gli errori sono catturati a compile-time, non a runtime
- Il refactoring è sicuro e affidabile
- L'IDE fornisce autocompletion accurato

### `phpstan-property-exists-elimination.md` — PHPStan Property Exists Elimination - UI Module


# PHPStan Property Exists Elimination - UI Module

## Overview
Documentazione della correzione dell'anti-pattern `property_exists()` nel modulo UI.

## Critical Rule Applied

### ❌ ANTI-PATTERN: property_exists()
```php
// SBAGLIATO - Non funziona con Eloquent magic properties
if (property_exists($model, 'attribute')) {
    $value = $model->attribute; // $value sarà sempre null/undefined
}
```

### ✅ CORRECT: isset() per Eloquent
```php
// CORRETTO - Rispetta __isset() magic method
if (isset($model->attribute)) {

### `phpstan-radio-badge-fix-1.md` — Correzione Errori PHPStan - RadioBadge.php


# Correzione Errori PHPStan - RadioBadge.php

## Data Aggiornamento
2025-01-27

## File Modificato
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

## Errori PHPStan Risolti

### 1. **PHPDoc tag @return con sintassi non valida**
- **Errore**: `PHPDoc tag @return has invalid value (null|BackedEnum&HasColor): Unexpected token "&"`
- **Causa**: Sintassi non corretta per l'intersezione di tipi in PHPDoc
- **Soluzione**: Corretta la sintassi PHPDoc per includere entrambe le interfacce

### 2. **Metodo senza tipo di ritorno**
- **Errore**: `Method getEnumValue() has no return type specified`
- **Causa**: Metodo `getEnumValue()` mancava del tipo di ritorno
- **Soluzione**: Aggiunto tipo di ritorno `?BackedEnum`

### `phpstan-radio-badge-fix.md` — Correzione Errori PHPStan - RadioBadge.php


# Correzione Errori PHPStan - RadioBadge.php

## Data Aggiornamento
[DATE]

## File Modificato
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

## Errori PHPStan Risolti

### 1. **PHPDoc tag @return con sintassi non valida**
- **Errore**: `PHPDoc tag @return has invalid value (null|BackedEnum&HasColor): Unexpected token "&"`
- **Causa**: Sintassi non corretta per l'intersezione di tipi in PHPDoc
- **Soluzione**: Corretta la sintassi PHPDoc per includere entrambe le interfacce

### 2. **Metodo senza tipo di ritorno**
- **Errore**: `Method getEnumValue() has no return type specified`
- **Causa**: Metodo `getEnumValue()` mancava del tipo di ritorno
- **Soluzione**: Aggiunto tipo di ritorno `?BackedEnum`

### `phpstan-roadmap.md` — PHPStan Roadmap - UI Module


# PHPStan Roadmap - UI Module

> **Date**: [DATE]
> **Status**: ✅ Fully Compliant (Level 10)
> **Errors**: 0

## Current Status
The **UI** module is fully compliant with PHPStan Level 10. No errors were reported in the latest analysis.

## Maintenance Strategy
1.  **Strict Typing**: Ensure all new code uses strict types (`declare(strict_types=1);`).
2.  **Regular Checks**: Run PHPStan before every commit.
3.  **Documentation**: Keep PHPDocs up-to-date for complex types.

## Future Goals
- Maintain 0 errors.
- Periodic review of ignored errors (if any exist in `phpstan.neon`, though none should).

### `phpstan-status.md` — PHPStan Status — UI Module


# PHPStan Status — UI Module

## Current Status: PASSED

- **Level**: max (root `laravel/phpstan.neon`)
- **Errors**: **0**
- **Last Checked**: 2026-11-16
- **Story**: [stories/0026-phpstan-modules-zero.story.md](stories/0026-phpstan-modules-zero.story.md)

## Measure

```bash
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/UI
# [OK] No errors
```

Inventario di partenza swarm: 112 `file_errors` → 0.

## Perché

### `phpstan.md` — phpstan


See canonical documentation: ../../../Themes/docs/shared-components/phpstan.md

### `phpstan_corrections_summary.md` — phpstan_corrections_summary


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-corrections.md

### `phpstan_fixes.md` — Contenuto unito da `phpstan_fixes.md`


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes_1.md

---

## Contenuto unito da `phpstan_fixes.md`

# Correzioni PHPStan - Modulo UI

Questo documento traccia gli errori PHPStan identificati nel modulo UI e le relative soluzioni implementate.

## Errori Risolti - Gennaio 2025

### 1. Property Access Issues - IconStateSplitColumn

**Problema**: Accesso a proprietà su oggetti potenzialmente null.

**Errore PHPStan**:

```text

### `ponytail-audit-over-engineering.md` — Ponytail audit — UI (over-engineering)


# Ponytail audit — UI (over-engineering)

**Ultimo run:** 2026-07-01
**Modulo:** design system, componenti Filament/Blade condivisi.
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Findings

| # | Tag | Cosa | Sostituzione | Path | Stato |
|---|-----|------|--------------|------|-------|
| UI0 | `delete` | Layer Map/Geocoding speculativo (contratto + `N

### `project-structure.md` — Project Structure — Module **UI**


# Project Structure — Module **UI**

## Directory Structure

\`\`\`
./laravel/Modules/UI/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index-2.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `psr4-fix-implementation-plan.md` — 🔧 PSR-4 Fix Implementation Plan - UI Module


# 🔧 PSR-4 Fix Implementation Plan - UI Module

**Modulo**: UI
**Tipo Fix**: Namespace correction (Modules\Notify → Modules\UI)

---

## 📊 Analisi Completa File Affetti

### File UI con Namespace Errato (11 totali)

Tutti in `Modules/UI/app/Filament/Forms/Components/`:

| # | File | Riga | Namespace Attuale (ERRATO) | Namespace Corretto |
|---|------|------|----------------------------|-------------------|
| 1 | `Children.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 2 | `IconPicker.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 3 | `InlineDatePicker.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 4 | `ParentSelect.php` | 10 | `Modul

### `psr4-namespace-violations.md` — 🚨 PSR-4 Namespace Violations - UI Module


# 🚨 PSR-4 Namespace Violations - UI Module

**Data Scoperta**: Dicembre 15, 2025
**Severity**: CRITICA
**Impact**: Autoload fallito, classi non caricabili
**Status**: 🔴 Da risolvere

---

## 📋 Problema Rilevato

Durante `composer dumpautoload -o`, rilevate **11 classi** nel modulo UI con **namespace errato**:

```
Class Modules\Notify\Filament\Forms\Components\ParentSelect
  located in ./Modules/UI/app/Filament/Forms/Components/ParentSelect.php
  does not comply with psr-4 autoloading standard
  (rule: Modules\UI\ => ./Modules/UI/app). Skipping.
```

### `public-resources-management-1.md` — Gestione delle Risorse Pubbliche


# Gestione delle Risorse Pubbliche

## Indice
- [Panoramica](#panoramica)
- [Struttura delle Cartelle](#struttura-delle-cartelle)
- [Tipi di Risorse](#tipi-di-risorse)
- [Best Practices](#best-practices)
- [Esempi di Utilizzo](#esempi-di-utilizzo)

## Panoramica

Questo documento descrive la corretta gestione delle risorse pubbliche (immagini, CSS, JavaScript, ecc.) , con particolare attenzione alla struttura delle cartelle e alle best practices da seguire.

## Struttura delle Cartelle

La struttura corretta per le risorse pubbliche  è la seguente:

```

### `redundancy-audit-.md` — UI redundancy audit 2026-05-21


# UI redundancy audit 2026-05-21

High-risk findings:
- Config files exist in both `Config/` and `config/`, including `config.php`, `laravel-localization.php`, and `laravellocalization.php`.
- Many UI components are byte-identical with `Modules/User`, including `button`, `modal`, `input`, `checkbox`, `badge`, `link`, `nav-link`, `text-link`, `placeholder`, and marketing/layout components.
- Block stats are duplicated under both `archived/` and `superseded/`.
- Docs have case-only duplicates such as `ARCHITECTURE.md` and `architecture.md`, plus duplicate index variants.

- Docs have case-only duplicates such as `architecture.md` and `architecture.md`, plus duplicate index variants.

Risk:
- UI should be the shared owner. Duplicating primitives in User makes fixes diverge.
- `Config/` vs `c

### `redundancy-audit.md` — UI redundancy audit 2026-05-21


# UI redundancy audit 2026-05-21

High-risk findings:
- Config files exist in both `Config/` and `config/`, including `config.php`, `laravel-localization.php`, and `laravellocalization.php`.
- Many UI components are byte-identical with `Modules/User`, including `button`, `modal`, `input`, `checkbox`, `badge`, `link`, `nav-link`, `text-link`, `placeholder`, and marketing/layout components.
- Block stats are duplicated under both `archived/` and `superseded/`.
- Docs have case-only duplicates such as `architecture-2.md` and `architecture.md`, plus duplicate index variants.

- Docs have case-only duplicates such as `architecture.md` and `architecture.md`, plus duplicate index variants.

Risk:
- UI should be the shared owner. Duplicating primitives in User makes fixes diverge.
- `Config/` vs

### `roadmap/2025-q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths_and_assets.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap/archive/component-system.md` — Sistema Componenti UI

# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi

### `roadmap/archive/form-component.md` — Form Component

# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server

### `roadmap/archive/theme-system.md` — Sistema di Theming

# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico

### `roadmap/q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap/roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap-and-issues.md` — UI Module - Roadmap, Issues & Optimization


# UI Module - Roadmap, Issues & Optimization

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

## 📊 STATO ATTUALE

### Completezza Funzionale: 95%

| Area | Completezza | Note |
|------|-------------|------|
| Blade Components | 100% | 50+ componenti |
| Filament Widgets | 100% | Dashboard widgets |
| Form Components | 95% | Custom inputs |
| Layouts | 100% | Multiple layouts |

### `roadmap-miglioramenti.md` — UI — cosa migliorerei se questo modulo fosse mio per un mese


# UI — cosa migliorerei se questo modulo fosse mio per un mese

> I numeri misurati sono in [`docs/cosa-migliorare.md`](cosa-migliorare.md),
> rilevati da un'altra sessione il 2026-09-01: PHPStan 0, PHPMD `app/` **67**,
> Code 91.8, Arch 92.9, 290 casi test. Questo file non rimisura: legge quei
> numeri e ci mette sopra la lente.

107 file in `app/`, due dipendenze runtime (icone: FontAwesome, Heroicons),
`require-dev` completamente vuoto e **nessun `phpstan.neon` proprio**. UI è
il modulo "solo presentazione" per definizione architetturale del progetto
(vedi la memoria "componente nel modulo del suo dominio" — se un componente
UI serve solo un dominio specifico, non appartiene qui). Eppure ha 8
`dd()`/`dddx()` e 4 `@phpstan-ignore` per 107 file: una densità di debito
per-file più alta di

### `roadmap.md` — UI Module - Complete Roadmap 2026


# UI Module - Complete Roadmap 2026

**Generated**: 2026-01-02
**Status**: Component Library & Design System
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

## 🎯 **MODULE IDENTITY**

### **Domain**: Component Library & Design System
### **Purpose**: Unified UI/UX layer for all modules through Filament extensions
### **Philosophy**: "Extend without replacing, reuse without duplicating"

**Core Mission**: Provide a comprehensive, reusable component library that extends Filament v4 capabilities while maintaining consistency, accessibility, and developer happiness across all 17 modules.

---

### `selectstatecolumn-confirmation-modal_1.md` — selectstatecolumn-confirmation-modal_1


See canonical documentation: ../../../Themes/docs/shared-components/selectstatecolumn-confirmation-modal-1.md

### `spatie-media-library-migration-1.md` — Migrazione da FileUpload a Spatie Media Library


# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione

### **Filosofia & Spiritualità**
- **Evoluzione Paradigmatica**: Passaggio da gestione **atomistica** (FileUpload singoli) a gestione **sistemica** (Media Library ecosystem)
- **Humilitas Technologica**: Riconoscere la superiorità di soluzioni specializzate mature
- **Zen del Non-Agire**: Wu wei - non combattere contro l'ecosistema, fluire con esso

### **Economia & Sostenibilità**
- **ROI Esponenziale**: Riduzione drammatica dei costi di manutenzione
- **Debito Tecnico**: Eliminazione di custom implementations fragili
- **Economia Circolare**: Riuso di componenti testati e ottimizzati
- **Efficienza Energetica**: Codice più performante = minor consumo server

### **Biologia & Chimica del C

### `standards/auth-form-standards.md` — Standard Form di Autenticazione


# Standard Form di Autenticazione

## Principi di Design

### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->

### `stories/0022-ui-phpstan-fix.story.md` — Story: UI PHPStan fix


# Story: UI PHPStan fix

## Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

## Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/INDEX.md`

### `stories/0026-ui-merge-conflict-resolution.story.md` — 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev


# 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** [5.8](./0021-merge-conflict-markers-cleanup.story.md), [5.12](./0020-merge-markers-regressione-c89696dc.story.md)

## Problema

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

## Re

### `stories/0029-ui-sync-marker-repair.story.md` — 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`


# 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** [19](./0026-ui-merge-conflict-resolution.story.md), [5.12](./0020-merge-markers-regressione-c89696dc.story.md)

## Obiettivo

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

## Risoluzione per file

| File | Scopo

### `stories/0020-merge-markers-regressione-c89696dc.story.md` — 5.12: Regressione dei marker di conflitto nel modulo UI


# 5.12: Regressione dei marker di conflitto nel modulo UI

**Story ID:** 5.12
**Epic:** 5 — Code Quality & Infrastructure
**Status:** done
**Created:** 2026-08-27
**Precedente:** [5.8 merge-conflict-markers-cleanup](0021-merge-conflict-markers-cleanup.story.md) — stessa causa, chiusa il 18 agosto 2026 e **rientrata**

## Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` misura il codice invece di fermarsi sui `phpstan.parse`, e
`git status` torna a funzionare nel repo del modulo**.

La 5.8 aveva chiuso lo stesso problema il 18 agosto limitandosi a `Modules/**/*.php`.
Il 27 agosto alle 09:12:51 i marker sono rientrati su **316 file**, di cui 292 `.md`,
20 `.php`, 2 `

### `stories/0021-merge-conflict-markers-cleanup.story.md` — 5.8: Rimuovere i marker di conflitto git committati nel modulo UI


# 5.8: Rimuovere i marker di conflitto git committati nel modulo UI

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

## Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

### `stories/0011-audit-qualita.story.md` — Audit qualita' — modulo UI


# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/0014-continuation.story.md` — UI Module — Continuation Task

# UI Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`

### `stories/phpstan-zero-errors-ui.dev.md` — [DEV] PHPStan zero errori — modulo UI


# [DEV] PHPStan zero errori — modulo UI

## Files to Modify

- `tests/Feature/EventColumnTest.php`, `tests/Feature/OrganizationColumnTest.php` — `use Filament\Tables\Columns\Column;` e `static fn (Column $column): string`
- `docs/phpstan-patterns.md` (write-back)

## Implementation Steps

- [x] Tipo letto da `GroupColumn::getFields()` (`@return array<Column>`)
- [x] `php -l` + `phpstan analyse` modulo e full-tree

## Testing

Pest non eseguito (MySQL in `.env.testing`).

## Verification

```bash

### `stories/0027-services-to-actions-ui.story.md` — Services -> Actions nel modulo UI


# Services -> Actions nel modulo UI

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

## Analisi (lo scopo, non il messaggio)

La story di settembre [`ui-services-to-actions`](./0023-ui-services-to-actions.story.md) aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/Compon

### `stories/0025-ui-readme-architecture-conflict-cleanup.story.md` — Risolve conflitti README + consolida docs/architecture case-dupes


# Risolve conflitti README + consolida docs/architecture case-dupes

## Contesto

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `ARCHITECTURE.md`/`TESTING.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`

in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".

### `stories/0024-ui-root-md-file-limit-audit.story.md` — Audit igiene root — limite 6 file .md in Modules/UI


# Audit igiene root — limite 6 file .md in Modules/UI

## Contesto

Regola canon (`bashscripts/docs/prompts/03-quality-gates.md`, sezione "Igiene root modulo/tema"): la root di ogni modulo ha al massimo 6 file `.md` (README + poche pagine canoniche). Verifica del 2026-09-07: `laravel/Modules/UI/` aveva 31 file `.md` in root, 25 in eccesso rispetto alla soglia. `.txt` in root = 0 (già conforme).

## Analisi preliminare

Prima di spostare qualunque file è stato letto integralmente il contenuto dei 31 file di root e confrontato con l'albero `docs/` già esistente (che contiene già centinaia di varianti duplicate documentate e volutamente non toccate da `docs-index-audit.story.md`, status done).

Scoperta chiave: **24 dei 25 file da rimuovere erano già byte-identici** a una copia pre-esistente

### `stories/0023-ui-services-to-actions.story.md` — Convert app/Services to QueueableAction (no-services-rule)


# Convert app/Services to QueueableAction (no-services-rule)

Enforce the repo-wide "no `app/Services/*Service` classes" rule (`bashscripts/ai/wiki/rules/no-services-rule.md`, status RELIGION) inside `Modules/UI`.

## Census

`find Modules/UI/app/Services -name "*.php"` → exactly one active file: `app/Services/UIService.php`.

Also present but explicitly out of scope (not `.php`, dead archives from an earlier, never-fully-executed 2026-07 migration attempt — see `docs/wiki/concepts/ui-services-support-to-actions.md`): `ComponentService.php.bak`, `ThemeService.php.bak`, `UIService.php.bak`, `Map/NullMapService.php.bak`, `Map/NullGeocodingService.php.bak`. Left untouched — not requested by this task, and renaming/deleting `.bak` files is not a call-site-bearing change.

## Classification ta

### `studio-card-selector-implementation-1.md` — StudioCardSelector Component - Modulo UI


# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

### Classe PHP
```php
// Modules/UI/app/Forms/Components/StudioCardSelector.php
<?php

declare(strict_types=1);

namespace Modules\UI\Forms\Components;

use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;

### `table-components-1.md` — Componenti Table


# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"

### `table-layout-enum-usage-1.md` — TableLayoutEnum Usage Guide


# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::LIST;
    }

### `tasks/cleanup-redundant-files.md` — Task: Cleanup Redundant Files (UI Module)


# Task: Cleanup Redundant Files (UI Module)

## 📋 Obiettivo
Ripulire il modulo UI da file di backup, duplicati e file temporanei che creano rumore e potenziali conflitti.

## 🚨 Problemi Identificati
- File con estensione `.bak`, `.old`, `.disabled`, `.to_geo`.
- File che differiscono solo per il case (es. `TimeclockWidget.php` vs `TimeClockWidget.php`).
- Documentazione duplicata o obsoleta in `docs/archived/`.

## ✅ Checklist
- [ ] Identificare tutti i file `.bak`, `.old`, `.disabled`, `.to_geo` nel modulo UI.
- [ ] Verificare se il contenuto di questi file è già presente nelle versioni attive.
- [ ] Rimuovere i file ridondanti.
- [ ] Identificare conflitti di naming case-sensitive tramite script.
- [ ] Risolvere i conflitti mantenendo le versioni conformi a PascalCase.
- [ ] Verificare

### `tasks/design-system-components.md` — Task 001: Implement Design System and Reusable Components


# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components

### `tasks/filament-v5-alignment.md` — Task: Filament v5 Alignment (UI Module)


# Task: Filament v5 Alignment (UI Module)

## 📋 Obiettivo
Verificare e aggiornare tutti i componenti custom del modulo UI per garantire la piena compatibilità e sfruttare le nuove funzionalità di Filament v5.

## 🚨 Azioni Richieste
- Verificare i cambiamenti nelle classi base di Filament (Forms, Tables, Widgets).
- Aggiornare i componenti che usano metodi deprecati o rimossi in v5.
- Sfruttare le nuove API di v5 (es. nuove modalità di rendering, miglioramenti nelle azioni).
- Verificare il sistema di temi e asset con il nuovo sistema di build di v5.

## ✅ Checklist
- [ ] Audit dei 56 componenti Filament vs v5 docs.
    - [ ] Columns
    - [ ] Form Components
    - [ ] Widgets
    - [ ] Actions
- [ ] Aggiornamento di `TableLayoutEnum` per integrazione ottimale con v5.
- [ ] Verifica compat

### `tasks/increase-test-coverage.md` — Task: Incremento Test Coverage (Pest) - UI


# Task: Incremento Test Coverage (Pest) - UI

**Modulo**: UI
**Fase**: 3 - Testing & Docs
**Priorità**: Alta

## Obiettivo

Aumentare la copertura test sui componenti UI con Pest: suite di test per ogni componente core.

## Sottotask

- [ ] Creazione suite test Pest per componenti core (Tables, Forms, Widgets)
- [ ] Test IconStateColumn, GroupColumn, TreeColumn
- [ ] Test form components (InlineDatePicker, RadioBadge, ecc.)
- [ ] Test widget (StatsOverviewWidget, UserCalendarWidget)
- [ ] Obiettivo copertura > 80%
- [ ] Documentazione

### `tasks/refactor-complex-components.md` — Task: Refactoring Componenti Complessi - UI


# Task: Refactoring Componenti Complessi - UI

**Modulo**: UI
**Fase**: 2 - Filament v5 & Refactoring
**Priorità**: Media

## Obiettivo

Refactoring di componenti che superano 100/200 righe (es. OpeningHoursField): scomporre in sub-componenti rispettando KISS.

## Sottotask

- [ ] Refactoring OpeningHoursField in sub-componenti
- [ ] Identificare altri componenti da scomporre
- [ ] Mantenere API pubblica invariata dove possibile
- [ ] Test regressione
- [ ] Documentazione

## Dipendenze

### `tasks/tasks-index.md` — Indice task - Modulo UI


# Indice task - Modulo UI

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`. Dettagli dalla roadmap.

## Fase 1: Qualità e Pulizia

| Task | File | Priorità |
|------|------|----------|
| Pulizia files backup e duplicati | [cleanup-redundant-files.md](cleanup-redundant-files.md) | Alta |

## Fase 2: Filament v5 & Refactoring

| Task | File | Priorità |
|------|------|----------|
| Allineamento Filament v5 | [filament-v5-alignment.md](filament-v5-alignment.md) | Alta |
| Refactoring componenti complessi | [refactor-complex-components.md](refactor-complex-components.md) | Media |

## Fase 3: Testing & Docs

### `tasks/ui-cleanup-docs.md` — Task: UI Docs Cleanup


# Task: UI Docs Cleanup

## 📋 Obiettivo
Riorganizzare la mastodontica cartella docs del modulo UI (280+ file) per renderla utile agli sviluppatori.

## 🚨 Problemi Identificati
- File duplicati con nomi simili (`algolia-docsearch-1.md` vs `algolia-docsearch.md`).
- Guide obsolete per Filament v3 mescolate con v4/v5.
- File di log della ridenominazione e archivi non strutturati.

## ✅ Checklist
- [ ] Rimozione sistematica dei file duplicati (mantenendo la versione più recente).
- [ ] Separazione chiara tra documentazione `Blade` e `Filament`.
- [ ] Consolidamento delle guide sull'architettura dei componenti.
- [ ] Eliminazione di file frammentari come `altro.md` (11 byte) o `chunk.txt`.

## 🔗 Riferimenti
- [Index Documentazione](../00-index.md)

### `tasks/ui-filament-v5.md` — Task: UI Filament v5 \u0026 Tailwind v4 Alignment


# Task: UI Filament v5 \u0026 Tailwind v4 Alignment

## 📋 Obiettivo
Aggiornare il pacchetto UI per sfruttare appieno le potenzialità di Filament v5 e la nuova engine di Tailwind CSS v4.

## ✅ Checklist
- [ ] Verifica compatibilità di tutti i componenti custom `XotBaseColumn` con Filament v5.
- [ ] Migrazione dei file CSS globali alla sintassi Tailwind v4.
- [ ] Refactoring dei componenti che usano `@apply` obsoleti.
- [ ] Implementazione dei nuovi **Theme Clusters** per la gestione separata dei temi Frontend e Admin.

## 🔗 Riferimenti
- Roadmap UI

### `test-conflicts-resolution.md` — Test di Risoluzione Conflitti nel Modulo UI


# Test di Risoluzione Conflitti nel Modulo UI

## Descrizione

Questo documento descrive i test automatici creati per verificare la corretta risoluzione dei conflitti git nei file del modulo UI.

## Test Implementati

### TableLayoutToggleTest

Il test `TableLayoutToggleTest` verifica che il componente `TableLayoutToggleTableAction` sia stato correttamente risolto e funzioni come previsto:

- `test_table_layout_toggle_action_exists()`: Verifica che la classe e l'interfaccia `HasTableLayout` esistano.
- `test_table_layout_toggle_action_make()`: Verifica che il metodo `make()` costruisca correttamente l'istanza.

### AddressFieldTest

Il test `AddressFieldTest` verifica che il componente `AddressField` sia stato correttamente risolto e funzioni come previsto:

### `theme-build.md` — Theme Build & Publish Guide


# Theme Build & Publish Guide

> Gli asset dei temi arrivano in document root con un **symlink**, non con una copia.
> Canonico: [Xot theme-assets-workflow](../../../../Xot/docs/theme-assets-workflow.md).
> `public_path()` = `public_html/` (mai `laravel/public`).

## Installazione dipendenze

Nella cartella del tema (es. `Themes/One`):

```bash
npm install
```

## Build e link

```bash
cd laravel/Themes/<Tema>
npm run build

### `translations-update-archive.md` — Aggiornamento Traduzioni Modulo UI - Gennaio 2026


# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente

### `translations-update.md` — Aggiornamento Traduzioni Modulo UI - Gennaio 2026


# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente

### `troubleshooting.md` — UI — Troubleshooting Guide


# UI — Troubleshooting Guide

> Errori comuni, cause radice, e soluzioni nel modulo UI.

## 📋 Indice Problemi

1. [Blade Components](#blade-components)
2. [Filament Widgets & Forms](#filament-widgets--forms)
3. [TableLayoutEnum](#tablelayoutenum)
4. [Charts & Visualization](#charts--visualization)
5. [Asset & Styling](#asset--styling)
6. [Testing](#testing)

---

## Blade Components

### Errore: "View [x-ui::ui.component-name] not found"

### `vscode-filament-plugin-1.md` — Plugin VSCode per Filament


# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')

### `wiki/concepts/block-rendering-and-optional-services.md` — Block rendering e servizi opzionali


# Block rendering e servizi opzionali

## Scopo

Il modulo **UI** fornisce componenti Blade/Livewire riusabili per pagine marketing e admin. Due filiere distinte:

1. **Block CMS** — composizione pagina da blocchi JSON (Filament Blocks).
2. **Mappa interattiva** — widget Livewire con marker e filtri (opzionale senza modulo Geo).

## Catena di utilizzo — Block

```mermaid
flowchart LR
  A[Filament Blocks in Modules/*/Filament/Blocks] --> B[GetAllBlocksAction]
  B --> C[ComponentFileData collection]
  D[x-render.blocks v1/v2] --> E[x-render.block]
  E --> F[Render\Block]
  F --> G[ResolveLocalizedBlockDataAction]
  G --> H{Modulo Cms presente?}

### `wiki/concepts/code-redundancy-ui.md` — Ridondanza — UI


# Ridondanza — UI

## Scopo

Componenti Filament estesi (`XotBaseField`, layout tabella, icone), enum layout, asset SVG condivisi. UI **non** deve reimplementare `HasXotTable` — solo estendere.

## P1 — trait layout tabella

| Path | Namespace |
|------|-----------|
| `app/Traits/TableLayoutTrait.php` | `Modules\UI\Traits` |
| `app/Filament/Actions/Table/TableLayoutTrait.php` | `Modules\UI\Filament\Actions\Table` |
| `HasTableLayout.php` | trait aggiuntivo |

**Azione:** unificare in un trait canonico; l’altro delega o `@deprecated`.

## P2 — viste blade duplicate

- `stat-with-icon.blade.php` vs `statwithicon.blade.php`

### `wiki/concepts/filament-first-blade-canonical.md` — UI — Filament Blade canonical


# UI — Filament Blade canonical

Il modulo **UI** documenta l’uso dei componenti Blade Filament condivisi tra temi e moduli.

## Regola

Leggere prima [filament-first-rule.md](../../../../../../docs/wiki/rules/filament-first-rule.md) (Rule 019). Il file [filament-components-2.md](../../../../Cms/docs/filament-components-2.md) elenca mapping tag → anti-pattern.

## Filament 5

- Overview: https://filamentphp.com/docs/5.x/components/overview
- Tabs: https://filamentphp.com/docs/5.x/components/tabs

## Non duplicare

I file in `Themes/docs/shared-components/` restano storici CMS; per nuovo lavoro usare questa catena: **wiki root → UI blade → tema Sixteen**.

### `wiki/concepts/phpstan-dynamic-array-normalization.md` — PHPStan Dynamic Array Normalization


# PHPStan Dynamic Array Normalization

## Scopo

Quando componenti UI ricevono output dinamico da action risolte via `app()` o da
stato Livewire, PHPStan non puo' assumere che l'array abbia chiavi e valori
compatibili con il contratto del metodo chiamato.

## Regola

Normalizzare l'array nel codice, elemento per elemento, invece di usare
`@var` inline per sovrascrivere l'inferenza.

## Pattern

- Per `array<int, array<string, mixed>>`, ricostruire ogni item accettando solo
  chiavi stringa.
- Per `array<string, mixed>`, copiare solo le chiavi stringa prima di passare il
  valore a service tipizzati.

### `wiki/concepts/ui-operating-model.md` — UI Operating Model


# UI Operating Model

> Stable summary of what the UI module is for and how to reason about its architecture.

## Role

The UI module is the shared abstraction layer for interface primitives across the repository:

- Blade components
- Filament custom form fields and columns
- dashboard and layout widgets
- block-based content composition
- reusable layout behaviors such as table view switching

## Architectural Guardrails

- Reusable interface primitives belong in `UI`, not scattered across feature modules.
- UI abstractions should centralize shared admin-panel behavior instead of letting modules reimplement common patterns.
- Integration with Filament should still respect Xot architectural rules.

### `wiki/context-compression.md` — Context Compression Setup


# Context Compression Setup

## Panoramica
Il sistema di compressione del contesto ora usa il setup reale del progetto:

- `qmd` per retrieval mirato
- `@ooples/token-optimizer-mcp` per comprimere e cache-izzare output MCP e tool payload ripetitivi

Questo sostituisce la precedente nota speculativa con una configurazione effettivamente installata.

## Configurazione Reale

- config condivisa: `/.mcp.json`
- config compatibilita': `/.claude/mcp_servers.json`
- config Kilo progetto: `/.kilo/kilo.jsonc`
- ignore Kilo progetto: `/.kilocodeignore`
- cache locale: `/.claude/token-optimizer-cache`
- installazione package: `bashscripts/mcp/package.json`

### `wiki/integrazioni-valutate.md` — Integrazioni valutate per il modulo UI


# Integrazioni valutate per il modulo UI

## Che cos'e' questo elenco

Erano **26 file `.txt` da una riga** in `docs/wiki/_integration/`, uno per
argomento, ciascuno contenente solo l'indirizzo di un pacchetto. Separati non
si trovavano e non si leggevano: nessuno apre ventisei file per sapere quali
pacchetti sono stati guardati.

Sono appunti di valutazione, non decisioni: la presenza di un pacchetto qui
**non** significa che sia installato o scelto. Per quello che il progetto usa
davvero vale `composer.json`.


| Argomento | Riferimenti |
|---|---|
| Api | `-------------------------------------------------------------------------------------------------` <br> `Render HTTP JSON Responses for API-based Projects in Laravel` <br> <https://codebrisk.com/blog/render-http-json-responses-for-ap

### `wiki/topics/custom-firm.md` — Topic custom-firm


# Topic custom-firm

Sintesi automatica di 4 documenti (chiave `custom-firm`).

## custom_firm_fields

_Fonte: `_integration/custom-firm-fields.md`_

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

### `wiki/topics/enum-select.md` — Topic enum-select


# Topic enum-select

Sintesi automatica di 5 documenti (chiave `enum-select`).

## enum-select

_Fonte: `prompts/enum-select.md`_

bmad-create-story Agisci come un senior Laravel engineer specializzato in Filament v5 e Livewire v4 e devi progettare e implementare da zero un componente riutilizzabile chiamato EnumSelect nel namespace Modules\UI\Filament\Forms\Components seguendo rigorosamente le best practices ufficiali e producendo codice production-ready ultra DRY, KISS e clean code; prima di scrivere codice devi studiare attentamente e usare come riferimento primario le fonti ufficiali verificate Filament v5 Select docs https://filamentphp.com/docs/5.x/forms/select
 Filament v5 custom fields https://filamentphp.com/docs/5.x/forms/custom-fields
 Filament v5 forms overview https://filamen

### `wiki/topics/filament-4x.md` — Topic filament-4x


# Topic filament-4x

Sintesi automatica di 4 documenti (chiave `filament-4x`).

## Filament 4.x Upgrade - Modulo UI

_Fonte: `filament-4x-upgrade-2.md`_

# Filament 4.x Upgrade - Modulo UI

**Data**: 2025-09-30
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.20

## 🎯 Panoramica

Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.

## 🔧 Modifiche Applicate

### `wiki/topics/filament-components.md` — Topic filament-components


# Topic filament-components

Sintesi automatica di 5 documenti (chiave `filament-components`).

## Componenti Filament UI

_Fonte: `filament-components-1.md`_

# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](./filament-components-errors.md)
- [Best Practices UI](../../Activity/docs/best-practices-3.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](./components/file-upload.md)

### `wiki/topics/filament-error.md` — Topic filament-error


# Topic filament-error

Sintesi automatica di 3 documenti (chiave `filament-error`).

## Errore: Metodo `buttonLabel()` su FileUpload di Filament

_Fonte: `filament-error-fileupload-buttonlabel-1.md`_

# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.

### `wiki/topics/flip-cards.md` — Topic flip-cards


# Topic flip-cards

Sintesi automatica di 3 documenti (chiave `flip-cards`).

## flip_cards

_Fonte: `_integration/flip-cards.md`_

# flip_cards

<!-- Contenuto migrato da _docs/flip_cards.txt -->

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

### `wiki/topics/legacy-roadmap.md` — Topic legacy-roadmap


# Topic legacy-roadmap

Sintesi automatica di 3 documenti (chiave `legacy-roadmap`).

## UI Module - Roadmap, Issues & Optimization

_Fonte: `roadmap/legacy/legacy-roadmap-and-issues.md`_

# UI Module - Roadmap, Issues & Optimization

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

## 📊 STATO ATTUALE

### `wiki/topics/page-builder.md` — Topic page-builder


# Topic page-builder

Sintesi automatica di 3 documenti (chiave `page-builder`).

## page_builder

_Fonte: `_integration/page-builder.md`_

# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891
# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891

### `wiki/topics/phpstan-compliance.md` — Topic phpstan-compliance


# Topic phpstan-compliance

Sintesi automatica di 3 documenti (chiave `phpstan-compliance`).

## PHPStan Level 10 Compliance Status

_Fonte: `phpstan-compliance-status.md`_

# PHPStan Level 10 Compliance Status


**Status**: ✅ FULLY COMPLIANT (0 errors)

## Summary
The UI module is fully compliant with PHPStan Level max. Ultimo round (2026-11-17): 14 errori live `view-string` azzerati; dettaglio in [wiki/troubleshooting/phpstan-fixes.md](wiki/troubleshooting/phpstan-fixes.md).

## Fixed Issues

### 1. Instanceof Always True Error

### `wiki/topics/phpstan-corrections.md` — Topic phpstan-corrections


# Topic phpstan-corrections

Sintesi automatica di 5 documenti (chiave `phpstan-corrections`).

## Correzioni PHPStan Completate - Gennaio 2025

_Fonte: `phpstan-corrections-final.md`_

# Correzioni PHPStan Completate - Gennaio 2025

## Riepilogo Finale

✅ **Tutti gli errori PHPStan corretti** - 0 errori in tutti i moduli

## Correzioni Applicate

### 1. GetAllIconsAction.php

**Problemi risolti**:

### `wiki/topics/phpstan-errors.md` — Topic phpstan-errors


# Topic phpstan-errors

Sintesi automatica di 3 documenti (chiave `phpstan-errors`).

## PHPStan Errori LocationSelector - Analisi e Correzione

_Fonte: `phpstan-errors-locationselector.md`_

# PHPStan Errori LocationSelector - Analisi e Correzione

## Problema Identificato

Il componente `LocationSelector` presenta errori PHPStan livello 10:

1. **Classe non trovata**: `Modules\Geo\Models\Comune` non esiste
2. **Metodi su mixed**: Tutti i metodi chiamati su `Comune` risultano su `mixed` perché la classe non è trovata

## Analisi Business Logic

### `wiki/topics/phpstan-fixes.md` — Topic phpstan-fixes


# Topic phpstan-fixes

Sintesi automatica di 7 documenti (chiave `phpstan-fixes`).

## Correzioni PHPStan Livello 7 - Modulo UI

_Fonte: `phpstan-fixes-1.md`_

# Correzioni PHPStan Livello 7 - Modulo UI

Questo documento traccia gli errori PHPStan di livello 7 identificati nel modulo UI e le relative soluzioni implementate.

## Errori Identificati

### 1. Errori in TableLayoutToggleTableAction.php

```
Metodo toggleLayout() ha il parametro $livewire senza type hint specificato.
Cannot call method dispatch() on class-string|object.

### `wiki/topics/svg-icons.md` — Topic svg-icons


# Topic svg-icons

Sintesi automatica di 3 documenti (chiave `svg-icons`).

## ✅ SVG Icons - Automatic Registration

_Fonte: `svg-icons-automatic-registration.md`_

# ✅ SVG Icons - Automatic Registration

**Data**: 2026-03-30
**Stato**: ✅ **CORRETTO**

## 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Laravel!**

Non serve:
- ❌ Service Provider personalizzati

### `wiki/topics/ui-module.md` — Topic ui-module


# Topic ui-module

Sintesi automatica di 3 documenti (chiave `ui-module`).

## Analisi Qualità - Modulo UI

_Fonte: `quality-analysis/ui-module-quality-report.md`_

# Analisi Qualità - Modulo UI

**Data Analisi**: 2025-01-22
**Analista**: AI Assistant
**Status**: In Progress

## 📊 Risultati Strumenti Qualità

### PHPStan Livello 10 ✅
- **Errori**: **0** ✅
- **Status**: Perfetto

### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git Conflict Inventory


# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/UI
- Files with conflict markers: 2

## Files

- docs/strategy.md
- docs/studio_card_selector_implementation.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.

### `wiki/troubleshooting/module-theme-root-hygiene.md` — Root modulo/tema — igiene


# Root modulo/tema — igiene

## Regola

| Root `Modules/*` e `Themes/*` | Consentito |
|---------------------------------|------------|
| `*.txt` | **0** |
| `*.md` | **max 4**: `README.md`, `CHANGELOG.md`, `LICENSE.md`, `AGENTS.md` |
| Cartelle | solo **lowercase** (`app`, `config`, `docs`, …) |

## Perché

La root è la **superficie tecnica** del package (manifest nwidart, autoload, README). Appunti `.txt` e report `.md` sporcano audit, QMD e push submodule.

## Audit

```bash
# da root monorepo
bash bashscripts/tools/audit-module-root-hygiene.sh

### `wiki/ui/UI-carousel-slider.md` — UI-carousel-slider


https://www.embla-carousel.com/examples/predefined/



https://tw-elements.com/docs/standard/components/carousel/

https://keen-slider.io/examples

https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library

### `wiki/ui/UI-custom-firm-fields.md` — UI-custom-firm-fields


https://github.com/tanthammar/filament-extras


//--- with nested ?
https://github.com/saade/filament-extra


https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

### `wiki/ui/UI-custom-theme.md` — UI-custom-theme


https://blog.jpat.dev/build-custom-components-inside-a-filament-v3-panel-with-livewire-and-tailwindcss


php artisan make:filament-theme admin

add resources/css/filament/admin/theme.css entry to vite.config.js

in app/Providers/Filament/AdminPanelProvider.php
->viteTheme('resources/css/filament/admin/theme.css')

### `wiki/ui/UI-flip-cards.md` — UI-flip-cards


https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect


https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/



https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML

### `wiki/ui/UI-global-search.md` — UI-global-search


https://github.com/spatie/laravel-searchable

### `wiki/ui/UI-page-builder.md` — UI-page-builder


https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891

### `wiki/ui/UI-tailwind-themes.md` — UI-tailwind-themes


https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo

https://merakiui.com/

### `blocks-and-cms.md` — Blocchi e integrazione con Cms


# Blocchi e integrazione con Cms

UI definisce *come si compone* una pagina da blocchi; il contenuto e la localizzazione vivono in Cms (dipendenza
**opzionale**, vedi [ADR 0004](adr/0004-optional-cms-delegation-for-block-data.md) e
[ADR 0005](adr/0005-ui-blocks-use-cms-localization.md)).

## Definizione dei blocchi

`app/Filament/Blocks/` contiene 14 blocchi per il Builder di Filament: `Category`, `Contact`, `Heading`, `Hero`, `Image`,
`ImageSpatie`, `ImagesGallery`, `Navigation`, `Page`, `Paragraph`, `Post`, `Slider`, `Title`, `VideoSpatie`.
Due stili coesistono: classi che estendono `XotBaseBlock` (`Category`, `Contact`, `Navigation`, `Page`, `Post`) e
fabbriche statiche `Nome::make(string $name = '...', string $context = 'form'): Block`. Gli upload dei blocchi:
[media-upload.md](media-

### `stories/0040-cluster3-phpstan-swarm.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `bmad/stories/continuazione-domani.md` — UI — Continuazione Domani


# UI — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22, post cleanup marker root)

- Commit recenti reali: `fdda5618` (rimossi `ARCHITECTURE.md`/`PHILOSOPHY.md`/`TESTING.md` root con marker irrisolti) e `e6bb00a1` (risolti marker in `.github/contributing.md` e `README.md` root, corretto `.gitignore` graphify-out) — verificato: `README.md` root ora **0 marker**.
- Story `docs/stories/0034-root-hygiene-conflict-markers.story.md` (status `review`) copre esattamente questi due commit — lavoro fatto, manca solo il flip a `done`.
- **Il modulo e' scritto in questo momento da un daemon auto-commit concorrente** (commit `.`, autore `marco76tv`/`Marco Xot`): durante *questa stessa sessione* e' arrivato un nuovo commit `c6a14359` (`.`) che ha committato i due file BMAD boilerplat

### `stories/0044-filament-layout-directives.story.md` — Direttive Filament nel layout UI


# Direttive Filament nel layout UI

## Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

## Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza*

### `bmad/stories/git-status-fleet-merge-markers-ui.story.md` — git-status-fleet-merge-markers-ui


# git-status-fleet-merge-markers-ui

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(``legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,


`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,
`_archive/conflitti_merge_risolti.md`, `_archive/filament_components_usage.md`.

### Esito verifica

- `grep -rn '^<<<<<<<\|^=======$\|^>>>>>>>\|^|||||||'` su `laravel/Modules/UI` → **0 hit**.
- File con menzioni `<<<<<<<` in prosa/backtick (story/doc sui marker): lasciati intatti.
- `PHILOSOPHY.md` (1311 righe, doc diverso e più ricco di `philosophy.md`) **mantenuto**:
  contenuto distinto, non un duplicato — solo naming non conforme (segnalato).
- Debris `ours+theirs` residui

### `stories/0041-ui-guest-header-ux.story.md` — Obiettivo funzionale


## Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

## Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

## Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.

### `form-components.md` — Componenti form


# Componenti form

Codice: `app/Filament/Forms/Components/` (21 classi + `Field/QrReader`), view in
`resources/views/filament/forms/components/`. Stessa regola delle colonne: si estende lo specchio `XotBase*`, mai
`Filament\*` ([conventions.md](conventions.md)). Gemelli lista: [table-columns.md](table-columns.md) e
[form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | Note |
|---|---|---|
| `EnumSelect` | `XotBaseSelect` | select di enum PHP backed: `->enum(Class::class)`, `icons()`, `htmlLabels()`, `placeholderWhenNoSelection()`; `native(false)` (Tom Select) |
| `SelectState` | `XotBaseSelect` | opzioni dagli stati del modello (`getStatesFor()`, `getDefaultStateFor()`), per `spatie/laravel-model-states` |
| `YearSelect` | `XotBaseSelect` | anni da `past()`/`futu

### `icons-and-svg.md` — Icone e SVG


# Icone e SVG

## Regola: mai SVG inline nelle Blade

Un SVG ripetuto in una view e' manutenzione moltiplicata e nessun tema. Si crea il file `.svg` e si richiama con il
componente icone:

```blade
<x-filament::icon icon="ui-google" class="w-5 h-5" />
@svg('ui-brands.github', 'w-5 h-5')
```

- sorgenti: `resources/svg/` del modulo che possiede l'icona (UI: **83 SVG** alla radice piu' `brands/` (31),
  `avatars/` (4 SVG), `flags/` (258 bandiere, nome = codice ISO) e `files/`);
- prefisso del set = alias minuscolo del modulo (`ui`); la registrazione e' automatica
  (`XotBaseServiceProvider::registerBladeIcons()` aggiunge `resources/svg` a Blade Icons): niente provider
  personalizzati, niente `FilamentAsset`, niente `Blade::anonymousComponentPath()`;
- sottocartelle: il separatore e' il pun

### `media-upload.md` — Upload file


# Upload file

## Scelta: Spatie Media Library per i file di dominio

Il modulo preferisce `SpatieMediaLibraryFileUpload` (conversioni, collection, dischi, ownership via `HasMedia`) al
`FileUpload` di Filament che salva un path in una colonna. Stato osservato nel codice (2026-11-25):

| Blocco / componente | Upload usato |
|---|---|
| `Blocks\ImageSpatie`, `Blocks\VideoSpatie`, `Blocks\ImagesGallery` | `SpatieMediaLibraryFileUpload` |
| `Blocks\Image`, `Blocks\Hero` (`background`), `Blocks\Post` | `FileUpload` standard (non ancora migrati) |
| `Filament\Components\SpatieDocumentUpload` | helper statico sopra Spatie, vedi sotto |

I modelli base di User (`BaseUser`, `BaseProfile`, `BaseTenant`) usano gia' `InteractsWithMedia`: migrare un campo non richiede di toccare il modello, solo di di

### `phpstan-corrections.md` — PHPStan Corrections - Gennaio 2025


# PHPStan Corrections - Gennaio 2025

## Riepilogo

Correzioni sistematiche degli errori PHPStan livello 10 per migliorare la qualità del codice e la conformità architetturale.

## Correzioni Implementate

### 1. Componenti View - Proprietà Mancanti

#### Problema
I componenti View accedevano a proprietà non dichiarate nel costruttore, causando errori PHPStan `property.notFound`.

#### Soluzione
Aggiunte proprietà pubbliche nel costruttore per tutti i componenti View:

- **`Render/Blocks`**: Già corretto con proprietà `$view`, `$blocks`, `$model`
- **`Render/Block`**: Aggiunta proprietà `$block` nel costruttore
- **`Std`**: Aggiunta proprietà `$tpl` nel costruttore

### `phpstan-fixes.md` — Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)


# Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)

Questo documento traccia l'audit di qualità e le correzioni basate sulla "PHPStan Code Quality Guide - Laraxot".

## Obiettivi Gennaio 2026
- **PHPStan Level 10**: Compliance totale (0 errori).
- **Architectural Rules**: Rimozione metodi UI proibiti (`label`, `placeholder`, `tooltip`, `helperText`).
- **Complexity**: Riduzione complessità ciclomica (< 10).
- **Naming & Styles**: Lowercase filenames e Pint formatting.

---

## 🏗️ Regole Architetturali Applicate

### 1. Rimozione Metodi UI Proibiti
**Regola**: NON usare `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()` direttamente nei componenti.
**Soluzione**: Fare affidamento su `LangServiceProvider` e file di traduzione in `Modules/UI/lang/`.

#### File Identific

### `scope-and-boundaries.md` — Scopo e confini del modulo UI


# Scopo e confini del modulo UI

## Cosa e' UI

Libreria condivisa di componenti di interfaccia: campi form, colonne tabella, widget, blocchi del page builder,
componenti Blade/Livewire, icone SVG, layout. Non conosce il dominio applicativo di nessun altro modulo. Alias `ui`,
namespace `Modules\UI\` -> `app/`, provider `UIServiceProvider` (minimo, solo `getComponentViewPath()`) e
`Filament\AdminPanelProvider`. `module.json` richiede `Xot` e `User`.

Filosofia e regole di sviluppo: [philosophy.md](philosophy.md). Architettura e convenzioni: le decisioni sono in [docs/adr/](adr/) e le regole di sviluppo in [philosophy.md](philosophy.md).

## Direzione delle dipendenze

```
Xot  <-  UI  <-  (Geo, User, Tenant, Activity, Cms, Notify, ... e i temi)
```

`X <- Y` significa "Y dipende da X". Sta

### `stories/01.UI-phpstan-fix.story.md` — Story: UI PHPStan fix


# Story: UI PHPStan fix

## Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

## Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md`

### `stories/audit-qualita.story.md` — Audit qualita' — modulo UI


# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/continuation.story.md` — UI Module — Continuation Task

# UI Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`

### `stories/phpstan-modules-zero-remediation.story.md` — Scopo


## Scopo

Portare a zero gli errori `phpstan analyse Modules` nella fetta UI (con Lang, Media e Notify, stessa lane dello swarm di remediation), correggendo la sorgente e non il messaggio.

## Causa alla sorgente

1. `pest.expectation.redundant` in `tests/Unit/Views/FilamentLayoutDirectivesTest.php`: `Safe\glob()` restituisce `list<string>`, quindi dentro il `foreach` `$layout` e' sempre `string`. L'asserzione `expect($layout)->toBeString()` e la guardia `if (! is_string($layout)) { continue; }` erano codice morto: non potevano mai fallire.
2. `phpstan.path` ("File ... does not exist") su `ResolveLocalizedBlockDataAction.php`: non e' un difetto di tipo. Il file e' stato rinominato da un altro processo in `GetLocalizedBlockDataAction.php` (nel working tree: ` D` per il vecchio nome, `??` p

### `stories/ui-readme-architecture-conflict-cleanup.story.md` — Risolve conflitti README + consolida docs/architecture case-dupes


# Risolve conflitti README + consolida docs/architecture case-dupes

## Contesto

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".") a volte fa merge col remote divergente e COMMITTA
marker di conflitto non risolti; UI era stat

### `table-columns.md` — Colonne tabella


# Colonne tabella

Codice: `app/Filament/Tables/Columns/` (17 classi), view in `resources/views/filament/tables/columns/`
(`group`, `icon`, `icon-state-split`, `tree`, `dummy-actions`). Ogni colonna estende la base speculare
`Modules\Xot\Filament\Tables\Columns\XotBase*` (vedi [conventions.md](conventions.md)). La regola di parita'
con i componenti form e' in [form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | A cosa serve |
|---|---|---|
| `IDColumn` | `XotBaseTextColumn` | PK obbligatoria in ogni tabella ([ADR 0002](adr/0002-idcolumn-mandatory-on-tables.md)): ordinabile, copiabile, la cella emette l'ancora `#record-{id}` |
| `SortableIdColumn` | `XotBaseTextColumn` | `id` "di convenzione": `sortable()->copyable()->toggleable(isToggledHiddenByDefault: true)`;

### `table-layout.md` — Layout tabella: lista / griglia


# Layout tabella: lista / griglia

Il bottone **Cambia layout** e' un controllo solo UX: alterna due presentazioni degli stessi record (lista = confronto
denso di molti campi, griglia = card responsive) senza toccare query o filtri.

## Pezzi (codice)

| File | Ruolo |
|---|---|
| `app/Enums/TableLayoutEnum.php` | `LIST` / `GRID` (`HasColor`, `HasIcon`, `HasLabel`); `init()` = `LIST`; `toggle()`, `isGridLayout()`, `getTableContentGrid()` (griglia `sm=1 md=2 lg=3 xl=4 2xl=5`, `null` per la lista), `getTableColumns($list, $grid)`, `getContainerClasses()`; tooltip e helper tradotti via `transClass` |
| `app/Filament/Actions/Table/TableLayoutToggleTableAction.php` | azione (`XotBaseAction`, nome `table_layout_toggle`): bottone grigio senza etichetta, icona e tooltip dinamici sul layout *di de

### `tasks/001-design-system-components.md` — Task 001: Implement Design System and Reusable Components


# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components

### `widgets.md` — Widget, Livewire e grafici


# Widget, Livewire e grafici

## Widget Filament (`app/Filament/Widgets/`, 12 file)

Tutti estendono basi `XotBase*` (`XotBaseSchemaWidget`, `XotBaseStatsOverviewWidget`, `XotBaseChartWidget`); gli audit
che segnalavano `StatsOverviewWidget`/`TestWidget` come estensioni dirette di Filament sono stati chiusi.

| Widget | Scopo |
|---|---|
| `DarkModeSwitcherWidget` | toggle chiaro/scuro: legge il cookie `dark_mode`, `toggleDarkMode()` lo riscrive (30 giorni) ed emette l'evento `darkModeUpdated`; `canView()` segue `UIConfigData::dark_mode_switcher_enabled` |
| `RedirectWidget` | bottone/link verso `$to` (con `$label`, `$icon`); pensato per i blocchi JSON dei contenuti (`"widget": "Modules\\UI\\Filament\\Widgets\\RedirectWidget"`, `"to": "/admin"`) |
| `UserCalendarWidget` | calendario utent

### `wiki/troubleshooting/phpstan-fixes.md` — PHPStan Fixes - 2026-05-06


# PHPStan Fixes - 2026-05-06

## Issue: Modules\UI\Filament\Forms\Components\IconPicker

PHPStan reported:
- `varTag.variableNotFound`: `Variable $packsOptions in PHPDoc tag @var does not exist`.

## Root Cause
Likely a ghost error or a mismatched file version. Grep didn't find the variable.

## Issue: Modules\UI\Filament\Forms\Components\InlineDatePicker

PHPStan reported:
- `return.type`: `getViewData()` and `generateCalendarData()` return `array` instead of `array<string, mixed>`.

## Root Cause
`array_merge` and `collect()->toArray()` often return `array<mixed, mixed>` or just `array` in PHPStan's view, which violates level 10 strictness when a more specific array type is declared in PHPDoc.

## Fix Strategy
