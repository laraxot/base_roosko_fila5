---
created: 2026-11-30
updated: 2026-12-16
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 690 file oltre target 100.

### `.docs-directory-violation-reminder.md` — CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION


# CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

## VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/base_saluteora/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

## REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/base_saluteora/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

#

### `00-INDEX.md` — Cms Module Documentation


> **Indice canonico del modulo: [index.md](./index.md).** Questo file e' un indice storico tenuto per i link esistenti; i nuovi documenti vanno registrati solo in `index.md` (audit qualita', issue #64).

# Cms Module Documentation

## Overview

Il modulo Cms gestisce contenuti, composizione pagina e rendering CMS-driven dei blocchi. Nel lavoro corrente sulla parity Design Comuni, il Cms governa la struttura della homepage di test, mentre la resa visuale viene rifinita nel tema Sixteen.

## Governance documentale

- [Contratto moduli/temi](../../../../bmad-output/docs-architecture/module-theme-docs-contract.md)
- [Tassonomia](../../../../bmad-output/docs-architecture/taxonomy.md)
- [Ownership](../../../../bmad-output/docs-architecture/ownership.md)

Questo indice è l'ingresso operativo del

### `BEST_PRACTICES.md` — Best Practices – Cms


# Best Practices – Cms

## Principi DRY/KISS
- **DRY**: Centralizza parsing pagine in `CmsService`. Usa cache per output renderizzato.
- **KISS**: Mantieni template semplici; evita logica complessa nelle view.
- **Clean Code**: Segui struttura `Model -> Repository -> Controller`.

## Componenti
- Usa `PageRepository` per query ricorrenti.
- Usa `BlockRenderer` per componenti modulari.

## Test
- Testa endpoint CMS con snapshot testing.
- Copri edge case per permessi pagina (draft vs published).

## Documentazione
- Aggiorna `docs/index.md` con nuovi blocchi disponibili.
- Documenta flusso approvazione contenuti.

### `design_comuni_index.md` — Design Comuni - Cms Module Documentation Index


# Design Comuni - Cms Module Documentation Index

## Panoramica

Documentazione del modulo Cms per il progetto Design Comuni Italia.

- **Modulo**: Cms
- **Responsabilità**: Rendering pagine, content blocks, JSON management
- **Data**: 2026-04-03

## 📚 Documenti Design Comuni

### Pagine Analizzate

| Documento | File | Descrizione |
|-----------|------|-------------|
| **Homepage** | [design-comuni-homepage.md](../design-comuni-homepage.md) | Analisi homepage |
| **FAQ** | [design-comuni-faq.md](../wiki/reference/raccolta-interfaccia-parte-a.md#design-comuni-faq-ebd24d545b) | Pagina domande frequenti |
| **Argomenti** | [design-comuni-argomenti.md](../wiki/reference/raccolta-interfaccia-parte-a.md#design-comuni-argomenti-28937f14a2) | Pagina argomenti |

### `filament-resource-guidelines.md` — Cms Module Filament Resource Guidelines


# Cms Module Filament Resource Guidelines

## Extension Patterns

All Filament resources in the Cms module follow proper Laraxot extension patterns with multilingual support.

### ✅ Correct Patterns

#### For Multilingual Resources (extend LangBaseResource):

```php
use Modules\Cms\Models\Page;
use Modules\Lang\Filament\Resources\LangBaseResource;

class PageResource extends LangBaseResource
{
    protected static ?string $model = Page::class;

    public static function getFormSchema(): array

### `METODI-DUPLICATI-ANALISI.md` — METODI-DUPLICATI-ANALISI


See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md

### `MODULAR_ARCHITECTURE_UPDATE_SUMMARY.md` — Documento unificato


# Documento unificato

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [modular_architecture_update_summary.md](../modular_architecture_update_summary.md).

### `ON-DEMAND-PATTERN.md` — On-Demand Pattern — Module **Cms**


# On-Demand Pattern — Module **Cms**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o 
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

### `PAGE_COMPONENT_ARCHITECTURE.md` — Page Component Architecture - Cms Module


# Page Component Architecture - Cms Module

**Project:** FixCity Fila5
**Date:** 2026-04-01
**Status:** ✅ **Documented**
**Priority:** 🔴 **Critical Architecture**

---

title: "PAGE COMPONENT ARCHITECTURE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PAGE COMPONENT ARCHITECTURE"
issues: []
discussions: []
## 🎯 Scopo


### `PERFORMANCE-OPTIMIZATION.md` — Performance Optimization — Module **Cms**


# Performance Optimization — Module **Cms**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

```diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
```

### 2. Cache Esterna al Repo

```diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `PHILOSOPHY.md` — CMS Module Philosophy


# CMS Module Philosophy

## Religione: Core Dogmas

The Cms module rests on three immutable pillars:

### 1. Pages
- Single-routable content documents with optional middleware guards
- Slug-based identity: `container.slug` or `container.view` fallback
- Multi-zone block composition: `content_blocks`, `sidebar_blocks`, `footer_blocks`
- Translatable fields: title, blocks, description (language switching at query time)
- Primary use: civic/structural pages (homepage, about, contact, FAQ)

### 2. Sections
- Reusable block containers without routing
- Single `blocks` zone (not subdivided into sidebar/footer)
- Slug-referenced from Pages or embedded in inline block data
- Primary use: shared content fragments (hero sections, testimonial grids, CTAs)


### `PRD.md` — Product Requirements Document (PRD) - Cms Module


# Product Requirements Document (PRD) - Cms Module

**Module**: Cms
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

---

title: "PRD"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRD"
issues: []
discussions: []
## Document Control


### `PRODUCT_LAUNCH_PLAN.md` — Cms Module - Product Launch Plan


# Cms Module - Product Launch Plan

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

---

title: "PRODUCT LAUNCH PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT LAUNCH PLAN"
issues: []
discussions: []
## Launch Objectives

1. **Product:** Launch page builder for marketing team

### `PRODUCT_ROADMAP.md` — Cms Module - Product Roadmap


# Cms Module - Product Roadmap

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team  
**Status:** In Development

---

title: "PRODUCT ROADMAP"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT ROADMAP"
issues: []
discussions: []
## Vision Statement


### `PRODUCT_STRATEGY.md` — Cms Module - Product Strategy


# Cms Module - Product Strategy

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

---

title: "PRODUCT STRATEGY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT STRATEGY"
issues: []
discussions: []
## Executive Summary

The CMS module enables business users to manage content independently, reducing developer burden and accelerating content operations.

### `PROJECT-STRUCTURE.md` — Project Structure — Module **Cms**


# Project Structure — Module **Cms**

## Directory Structure

```
./laravel/Modules/Cms/docs/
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
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `QMD-SETUP.md` — QMD Setup per Module **Cms**


# QMD Setup per Module **Cms**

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

### `REDUNDANCY_ANALYSIS.md` — REDUNDANCY_ANALYSIS


See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md

### `script_placement_rules.md` — Script Placement Rules


# Script Placement Rules

## Rule: Standalone Operational Scripts Location

**CRITICAL**: Standalone operational scripts MUST NOT be placed inside `Modules/*/` directories.

### Correct Location
All standalone operational scripts (test data generators, database populators, utility scripts) belong under:

```
bashscripts/{module_name}/
```

### Examples

| Script Type | WRONG Location | CORRECT Location |
|-------------|----------------|------------------|
| Test data generator | `Modules/Cms/generate_test_data.php` | `bashscripts/cms/generate_test_data.php` |
| Database populator | `Modules/Cms/populate_database_comprehensive.php` | `bashscripts/cms/populate_database_comprehensive.php` |

### `SPRINT_PLANNING.md` — Cms Module - Sprint Planning


# Cms Module - Sprint Planning

**Module:** Cms  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

title: "SPRINT PLANNING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "SPRINT PLANNING"
issues: []
discussions: []
## Sprint Goal

Launch core CMS page builder with content creation and publishing capabilities.

### `TESTING_BUSINESS_BEHAVIOR_UPDATE_SUMMARY.md` — Documento unificato


# Documento unificato

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [testing_business_behavior_update_summary.md](../testing_business_behavior_update_summary.md).

### `USER_RESEARCH.md` — Cms Module - User Research


# Cms Module - User Research

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

---

title: "USER RESEARCH"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "USER RESEARCH"
issues: []
discussions: []
## Research Goals

1. Understand content creator workflows

### `_integration/links.md` — links


# links

<!-- Contenuto migrato da _docs/links.txt -->

//---- making documentation

https://github.com/42coders/document-templates

https://phpdox.net/getting-started.html

https://docusaurus.io/docs/installation

https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html

https://github.com/FriendsOfPHP/Sami

https://larecipe.saleem.dev/docs/2.2/installation

https://docs.readthedocs.io/en/stable/tutorial/

### `actions/page-resolution-pipeline.md` — Page Resolution Pipeline — Cms Module


# Page Resolution Pipeline — Cms Module

Questo modulo non usa `web.php` né `Http\Controllers` per servire pagine pubbliche: le rotte
`[container0]/[slug0]` sono Folio pages nel tema attivo. Le Actions qui documentate sono
i pezzi non ovvi della pipeline che trasforma quei due parametri di rotta in contenuto
renderizzato.

## `ResolvePageAction`

`app/Actions/ResolvePageAction.php`

Data la coppia `(container0, slug0)` di una rotta Folio, decide **cosa** renderizzare,
in ordine di priorità:

1. **Modello dinamico**: prova a caricare un Eloquent model associato al `container0`
   (es. `events` → `Modules\Meetup\Models\Event`). La mappa dei container noti è
   hard-coded (`$knownMappings`) più un fallback via `config('xra.container0_model_map')`
   e infine un tentativo per convenzione (`Mo

### `actions/view/get-cms-view-action.md` — GetCmsViewAction Action


# GetCmsViewAction Action

## Obiettivo

L'azione `GetCmsViewAction` è stata introdotta nel modulo Cms per fornire un meccanismo robusto e PHPStan-compliant per la risoluzione dei nomi delle viste. La sua funzione principale è quella di incapsulare la logica di verifica dell'esistenza di una vista e di garantire che il nome della vista restituito sia riconosciuto da PHPStan come un `view-string`. Questo approccio rispetta i principi della metodologia "Super Mucca" centralizzando la logica di risoluzione delle viste e garantendo la type safety.

## Gerarchia di Ereditarietà

L'azione estende `Spatie\QueueableAction\QueueableAction`, seguendo il pattern delle azioni queueable.

## Implementazione

L'azione `GetCmsViewAction` prende un nome di vista come input, verifica la sua esistenza tram

### `advanced/echarts.md` — Echarts {#echarts}


# Echarts {#echarts}

Echarts è una libreria JavaScript open-source per la creazione di grafici e visualizzazioni dei dati. Può essere utilizzata con Laravel, un framework PHP per lo sviluppo di applicazioni web, e Apache, un server web open-source.

Per utilizzare Echarts con Laravel e Apache, dovrai prima installare e configurare Laravel e Apache sul tuo computer. Una volta fatto ciò, puoi seguire i seguenti passaggi:

Installa Echarts utilizzando il gestore dei pacchetti npm:

```console
npm install echarts --save
```

Importa Echarts nel tuo file JavaScript utilizzando il seguente codice:

```javascript
import echarts from 'echarts';
```

Crea un nuovo grafico utilizzando il seguente codice:

### `aggiornamenti.md` — Aggiornamenti {#aggiornamenti}


# Aggiornamenti {#aggiornamenti}

Cms onsiste in un pacchetto PHP.

Quindi per aggiornare basta dare il comando in console:

composer update laraxot/module_cms

Assicurarsi di cancellare la cache delle viste di Laravel dopo l'aggiornamento:

```console
php artisan view:clear
```

Infine, se si sono pubblicati il file di configurazione o i modelli Blade, assicurarsi che le personalizzazioni siano aggiornate con i valori predefiniti.

### Verifica dei pacchetti installati

È possibile utilizzare il comando Artisan incorporato per visualizzare le versioni installate dei pacchetti:

### `agid-compliance.md` — 🏛️ AGID Compliance - CMS Module


# 🏛️ AGID Compliance - CMS Module

**Module**: Cms
**Date**: [DATE]
**Reference**: [design-comuni-pagine-statiche v2.4.0](https://github.com/italia/design-comuni-pagine-statiche)
**Compliance Status**: **80%** ✅

---

title: "agid compliance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "agid compliance"
issues: []
discussions: []
## 📋 Overview


### `ai-methodologies.md` — ai-methodologies


See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md

### `algolia-docsearch_1.md` — Algolia DocSearch {#algolia-docsearch}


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

### `algolia_docsearch.md` — Algolia DocSearch {#algolia-docsearch}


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

### `analisi-metodi-duplicati.md` — Analisi Metodi Duplicati - Modulo Cms


# Analisi Metodi Duplicati - Modulo Cms

## Riferimento Principale

📚 **Documento Completo:** [../../../../docs/analisi-metodi-duplicati.md](../../../../docs/analisi-metodi-duplicati.md)

## Stato del Modulo Cms

### Metodi Duplicati Identificati

| Categoria | Metodo/Proprietà | Duplicazione | Azione Raccomandata |
|-----------|------------------|--------------|---------------------|
| **BaseModel** | Proprietà comuni | 100% | ✅ Rimuovere, usare da Xot |
| **BaseModel** | `casts()` | 90% | ✅ Rimuovere, usare da Xot |
| **ServiceProvider** | Struttura base | 100% | ✅ Mantenere solo specifici |

### BaseModel del Modulo

**File:** `Modules/Cms/app/Models/BaseModel.php`

### `analisi_componenti_blade_laravel.md` — analisi_componenti_blade_laravel


See canonical documentation: ../../../Themes/docs/shared-components/analisi-componenti-blade-laravel.md

### `analysis-componenti-blade-laravel.md` — Analisi Corretta dei Componenti Blade in Laravel


# Analisi Corretta dei Componenti Blade in Laravel

Questo documento definisce le linee guida per l'analisi e l'identificazione corretta dei componenti Blade in Laravel, con particolare attenzione all'ecosistema il progetto.

## Problema Identificato

Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/_bases/<directory progetto>/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'esistenza e del contenuto del file.
Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/<directory progetto>/laravel/Themes/One/resources/views/com

### `analysis-religion-zen.md` — Cms Module: Complete Analysis (Religion, Philosophy, Politics, Zen)


# Cms Module: Complete Analysis (Religion, Philosophy, Politics, Zen)

---

title: "analysis religion zen"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis religion zen"
issues: []
discussions: []
## Analisi del modulo

Il modulo Cms è il cuore del content management del progetto Laraxot. Gestisce pagine, sezioni e blocchi di contenuto con un approccio headless: il CMS si occupa della struttura e dei dati, il tema della presentazione. Utilizza Filament per l'interfaccia admin, Folio per il routing front-end, e Volt per l'interattivita.

**Modelli principali**: Page, Section, PageContent, Block, Attachment, Menu, Conf
**Actions**: BuildPageSchemaAction, ResolveBlockQueryAction, GetViewThemeByViewAction, ResolvePageAction, ecc.
**Dipendenze**: Xot, UI,

### `architectural-zen.md` — Architectural Zen: Content and Workflow


# Architectural Zen: Content and Workflow

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

This document codifies the "crystal clear" architectural rules for the Laravel Pizza project, ensuring a deep understanding of the system's conversion from its original structure to the Laraxot modular architecture.

## 1. Content-Driven Architecture (JSON)

Front-office pages are NOT defined by static HTML or complex controllers. Instead, they are data-driven:

- **Storage**: All content is stored as J

### `architecture/file-placement-rules.md` — File placement rules


# File placement rules

## What belongs inside a Laravel module

A Laravel module directory (e.g. `Modules/Cms/`) must contain only Laravel framework classes and related assets:

| Allowed | Examples |
|---------|---------|
| Models | `app/Models/Page.php` |
| Actions | `app/Actions/SavePageAction.php` |
| Filament resources | `app/Filament/Resources/PageResource.php` |
| Controllers | `app/Http/Controllers/PageController.php` |
| Livewire / Volt components | `app/Http/Livewire/Page/Show.php` |
| Service providers | `app/Providers/CmsServiceProvider.php` |
| Migrations | `database/migrations/` |
| Factories | `database/factories/` |
| Seeders | `database/seeders/` |
| Tests | `tests/Feature/`, `tests/Unit/` |
| Language files | `lang/` |

### `architecture/folder-structure.md` — Struttura delle Cartelle Coinvolte nel CmsServiceProvider


# Struttura delle Cartelle Coinvolte nel CmsServiceProvider

**Obiettivo**: Documentare le directory e i file chiave utilizzati da `CmsServiceProvider` per la gestione della localizzazione e del tema pubblicazione, applicando principi di Clean Code (Single Responsibility, nomi chiari, Feature Folder Pattern).

## 1. Root Configuration
- **.env**: definisce `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE`.
- **config/app.php**: imposta `'locale'`, `'fallback_locale'`, `'faker_locale'` in base a `.env`.
- **config/laravellocalization.php**: elenca `supportedLocales`, `useAcceptLanguageHeader`, `hideDefaultLocaleInURL`, `localesOrder`, ecc.

## 2. Modulo Cms
- **Modules/Cms/app/Providers/CmsServiceProvider.php**:
  - Verifica e sincronizza la lingua predefinita con `supportedLocales`.

### `architecture/frontend.md` — Architettura Frontend


# Architettura Frontend

## Documentazione Dettagliata

- [Struttura Temi](./../themes/structure.md)
- [Gestione Assets](./../themes/assets.md)
- [Riutilizzabilità Temi](../wiki/reference/raccolta-interfaccia-parte-c.md#reusability-cbb395fdf3)

## Struttura Frontend

1. **Componenti**
   - Componenti Blade per il layout
   - Componenti Filament per l'admin
   - Componenti Livewire per l'interattività

2. **Assets**
   - CSS e JavaScript compilati
   - Immagini e media
   - Font e icone

### `architecture/homepage-structure.md` — Struttura della Homepage


# Struttura della Homepage

## Scopo

Questo documento descrive il flusso reale della homepage di test usata per la parity con Design Comuni: ` /it/tests/homepage `.

Non descrive la vecchia homepage di `Themes/One`, ma la pipeline attiva su `Sixteen` + Cms.

## Architettura reale

La homepage di test e' composta da quattro livelli:

1. **Laravel Folio**
   - routing file-based della pagina di test
2. **Theme Sixteen**
   - layout, asset Vite, CSS e JS
3. **Cms module**
   - caricamento pagina e blocchi CMS-driven
4. **JSON locale di contenuto**

### `architecture/structure/layout.md` — Anatomia di un Sito Web


# Anatomia di un Sito Web

## Layout Base

Un sito web moderno è composto da diverse sezioni fondamentali:

### 1. Header
La sezione superiore del sito che definisce l'identità del brand. Include:
- **Logo aziendale**
- **Contatti rapidi**
  - Numero di telefono
  - WhatsApp
  - Email
  - Indirizzo
- **Social media links**
- **Call to action**
  - Form newsletter
  - Download prodotti
  - Altre conversioni

### `audits/quality-gates.md` — Cms quality gate audit


# Cms quality gate audit

Theme discovery must use the safe filesystem API so a failed directory read
cannot be mistaken for an iterable result.

### `backoffice.md` — Documentazione Backoffice il progetto


# Documentazione Backoffice il progetto

## Introduzione

Questo documento descrive l'architettura e l'implementazione del backoffice del progetto il progetto. Il backoffice è l'interfaccia amministrativa utilizzata per gestire pazienti, appuntamenti, trattamenti odontoiatrici, reportistica e tutte le altre funzionalità del sistema, con particolare attenzione alla gestione delle gestanti in condizioni di vulnerabilità socio-economica.

## Architettura Generale

Il backoffice di il progetto è basato esclusivamente su Filament, un framework admin per Laravel che offre un'interfaccia moderna, accessibile e flessibile. L'architettura è modulare, con ogni modulo che fornisce il proprio pannello amministrativo attraverso classi che estendono `XotBasePanelProvider`.

La scelta di Filament come u

### `bashscripts-script-location.md` — Bashscripts Script Location


# Bashscripts Script Location

Gli script eseguibili o di supporto operativo non devono stare dentro `Modules/Cms/`.

Regola pratica:
- file PHP/Bash/Python usati come script manuali o di automazione vanno in `laravel/bashscripts/`
- usare una sottocartella tematica, per esempio `laravel/bashscripts/cms/`
- nei moduli devono restare solo codice applicativo, config, migration, test e documentazione

Caso concreto corretto il 2026-03-12:
- `Modules/Cms/generate_test_data.php` era nel posto sbagliato
- la collocazione corretta e riallineata ai progetti gemelli è `laravel/bashscripts/cms/generate_test_data.php`

Riferimenti:
- [Bashscripts Location Policy](../../Xot/docs/bashscripts-location-policy.md)

### `best-practices/blade-components.md` — Best Practices per Componenti Blade


# Best Practices per Componenti Blade

## Principio Fondamentale: SEMPLICITÀ È ELEGANZA

### Mantra del Componente Blade

> **"Un componente Blade deve fare una cosa sola e farla bene"**

- **Semplicità è eleganza**
- **Consistenza è armonia**
- **Documentazione è compassione**

## Regole Assolute

### 1. KISS (Keep It Simple, Stupid)

I componenti Blade devono essere il più semplici possibile:

```blade

### `best-practices/conventions/namespaces.md` — Convenzioni Namespace


# Convenzioni Namespace

## Struttura Base
Nonostante i file possano trovarsi nella cartella `app/`, il namespace base per tutti i moduli è:
```php
Modules\<NomeModulo>\
```

### Esempio Corretto
File in: `laravel/Modules/Cms/app/Filament/Resources/SectionResource.php`
```php
namespace Modules\Cms\Filament\Resources;
```

### Esempio Errato ❌
```php
namespace Modules\Cms\App\Filament\Resources;
```


### `best-practices/conventions/path-naming.md` — Convenzioni dei Percorsi nei Moduli


# Convenzioni dei Percorsi nei Moduli

## Case Sensitivity nei Percorsi

### Regola Fondamentale
In Laravel e nei moduli, alcune directory DEVONO essere in lowercase:
- `app/`
- `resources/`
- `config/`
- `database/`
- `routes/`
- `tests/`

### Errori Comuni
```
❌ /Modules/Cms/Resources/views/  (ERRATO)
✅ /Modules/Cms/resources/views/  (CORRETTO)

❌ /Modules/Cms/Config/          (ERRATO)

### `best-practices/namespace-conventions.md` — Convenzioni dei Namespace


# Convenzioni dei Namespace

## Struttura Base dei Namespace

La struttura corretta dei namespace nel progetto segue questo pattern:

```php
Modules\{ModuleName}\{Tipo}
```

### Esempi Corretti

✅ **CORRETTO**:
```php
namespace Modules\UI\Components\Layout;
namespace Modules\UI\ViewModels;
namespace Modules\UI\Services;
```


### `best-practices/page-rendering.md` — Best Practices per il Rendering delle Pagine


# Best Practices per il Rendering delle Pagine

## Stato Attuale vs Best Practice

### Approccio Attuale
Attualmente, il rendering delle pagine viene gestito attraverso il ThemeComposer utilizzando la sintassi:

```blade
{!! $_theme->showPageContent('home') !!}
```

Questo approccio presenta diverse problematiche:

1. **Sicurezza**:
   - Utilizza `{!! !!}` per l'output non escaped
   - Rischio di XSS se il contenuto non è propriamente sanitizzato

2. **Manutenibilità**:
   - Dipendenza da una variabile globale `$_theme`

### `best-practices/theme-reusability.md` — Best Practices per la Riusabilità dei Temi


# Best Practices per la Riusabilità dei Temi

## Errori Comuni da Evitare

### 1. Hard-coding dei Nomi delle Applicazioni

❌ **ERRATO**:
```blade
<span class="self-center text-2xl font-semibold">il progetto</span>
```

✅ **CORRETTO**:
```blade
<span class="self-center text-2xl font-semibold">{{ config('app.name') }}</span>
```

### 2. Riferimenti Diretti al Business Logic

❌ **ERRATO**:

### `blade-logic-separation.md` — Blade Logic Separation: Content Resolution


# Blade Logic Separation: Content Resolution

## The Problem

Previously, the `content-resolver` Blade component (`Themes/Meetup/resources/views/components/blocks/content-resolver.blade.php`) contained significant business logic. This included:

*   Direct Eloquent model queries (e.g., `Event::where('slug', $slug0)->first()`, `PageModel::firstWhere('slug', $fullSlug)`).
*   Complex conditional logic to determine content type and appropriate view.
*   Extensive variable assignment and state management within the Blade's `@php` block.

This approach violated the core Laraxot principles of **Separation of Concerns (KISS, SOLID)**, making the component difficult to test, maintain, and scale. Blade templates are strictly for presentation, and should not contain business logic.

## The Solution

### `block-data-flow.md` — Block Data Flow Architecture


# Block Data Flow Architecture

This document describes how data flows from the JSON configuration to the final Blade components in the CMS module.

## Component Hierarchy

1. **`Modules\Cms\View\Components\Section`**: The main entry point. It receives a `slug` (e.g., 'footer').
2. **`Modules\Cms\Models\Section`**: The model representing a page section. It uses the `HasBlocks` trait.
3. **`Modules\Cms\Models\Traits\HasBlocks`**: Provides the `getBlocksBySlug($slug)` method.
4. **`Modules\Cms\Datas\BlockData`**: A DTO (Data Transfer Object) that wraps block information.

## Data Flow

```mermaid
graph TD
    A[JSON Config: footer.json] -->|Loaded by| B[Section Model]
    B -->|HasBlocks Trait| C[getBlocksBySlug]
    C -->|Returns| D[DataCollection<BlockData>]
    D -->|Passed to| E[Section

### `blockdata-implementation.md` — BlockData: Auto-Detection and Rendering


# BlockData: Auto-Detection and Rendering

## Overview

`BlockData` (`Modules/Cms/app/Datas/BlockData.php`) is the central class for CMS block rendering. It resolves view paths, validates existence, and — critically — **auto-detects Volt/Livewire components**.

## Volt Auto-Detection (CRITICAL)

`BlockData::detectLivewire()` reads the first 1024 bytes of the view file. If it contains any of:
- `new class extends Component`
- `Livewire\Volt\Component`
- `volt(`
- `state(`

...then `$block->livewire = true` and `$block->livewireComponentName` is set.

**This means: block views that use `new class extends Component` are automatically promoted to Livewire components.** `page-content.blade.php` then uses `@livewire()` instead of `@include()` to render them.

```php

### `blocks/actions.md` — Actions Block


# Actions Block

Il blocco Actions è utilizzato per creare gruppi di pulsanti o link di azione, con supporto per diversi stili e tipi di pulsanti.

## Struttura

```php
[
    'type' => 'actions',
    'data' => [
        'items' => [           // Array di azioni
            [
                'label' => 'string',  // Testo del pulsante
                'url' => 'string',    // URL di destinazione
                'type' => 'string',   // Tipo di pulsante (primary/secondary/outline/link)
            ],
            // ... altre azioni
        ]
    ]

### `blocks/contact.md` — Contact Block


# Contact Block

Il blocco Contact è utilizzato per visualizzare informazioni di contatto, con supporto per mappa e vari canali di comunicazione. Può essere utilizzato in qualsiasi contesto che richieda la presentazione di dettagli di contatto.

## Struttura

```php
[
    'type' => 'contact',
    'data' => [
        'title' => 'string',       // Titolo della sezione
        'description' => 'string', // Descrizione o testo introduttivo
        'email' => 'string',      // Indirizzo email
        'phone' => 'string',      // Numero di telefono
        'address' => 'string',    // Indirizzo fisico
        'map_url' => 'string'     // URL della mappa (opzionale)
    ]
]
```

### `blocks/cta.md` — CTA Block


# CTA Block

Il blocco CTA (Call-to-Action) è utilizzato per creare sezioni di chiamata all'azione che guidano l'utente verso una specifica azione.

## Struttura

```php
[
    'type' => 'cta',
    'data' => [
        'title' => 'string',        // Titolo della CTA
        'description' => 'string',  // Descrizione della CTA
        'button_text' => 'string',  // Testo del pulsante
        'button_link' => 'string',  // URL di destinazione
    ]
]
```

## Campi

### `blocks/dynamic-data.md` — Dynamic Data Resolution in CMS Blocks


# Dynamic Data Resolution in CMS Blocks

CMS blocks support dynamic data resolution from Eloquent models. This allows templates to display live data from the database instead of relying on static JSON files.

## How it works

The block component (e.g., `pub_theme::components.blocks.events.list`) detects a `query` configuration within its `data` property. When present, it executes the query and transforms the results using the model's `toBlockArray()` method.

### Configuration Structure

To enable dynamic data, add a `query` key to your block data in the page JSON:

```json
{
  "type": "events",
  "data": {
    "view": "pub_theme::components.blocks.events.list",
    "title": "Upcoming Events",
    "description": "Join us for pizza and Laravel discussions",

### `blocks/feature-sections.md` — Feature Sections Block


# Feature Sections Block

Il blocco Feature Sections è utilizzato per presentare le caratteristiche principali di un servizio o prodotto in una griglia di sezioni con icone.

## Struttura

```php
[
    'type' => 'feature_sections',
    'data' => [
        'title' => 'string',      // Titolo della sezione
        'sections' => [           // Array di sezioni
            [
                'title' => 'string',       // Titolo della feature
                'description' => 'string', // Descrizione della feature
                'icon' => 'string',       // Nome dell'icona Heroicon
            ],
            // ... altre sezioni
        ]

### `blocks/footer-links.md` — Footer Links Block


# Footer Links Block

## Type
`footer.links`

## Classe
`Modules\Cms\Filament\Blocks\LinksBlock`

## Descrizione
Gestisce i link di navigazione nel footer. I campi disponibili sono:
- `title`
- `links` (ripetitore con campi `label`, `url`, `icon`)

## Label Translation
Non usare `->label()` nei componenti. Le etichette vengono risolte automaticamente tramite le chiavi di traduzione in `Modules/Cms/lang/{locale}/filament.php`.
I file di traduzione contengono:
```php
// Modules/Cms/lang/it/filament.php
return [

### `blocks/header-block.md` — Header Block


# Header Block

> Contratto corrente Sixteen: il renderer pubblico è `Themes/Sixteen/resources/views/components/sections/header/v1.blade.php`, montato dalla sezione CMS `header`. Il payload è data-driven (`brand`, `navigation`, `items`, `utility_links`, `account`, `social_links`, `cta_*`); se il CMS non fornisce il blocco, Sixteen usa fallback sicuri da `config('comune.*')` e protegge le relazioni nullable. Le URL interne passano da `FrontofficeUrl::fromStoredUrl`/`FrontofficeRoutes`; non creare un secondo layout Design Comuni o link `#`.

La configurazione generica sotto è una guida Blueprint legacy per l'editor e non un renderer runtime alternativo. Verificare il renderer a 375, 768 e 1440 px, il nome accessibile dei controlli e l'esistenza delle destinazioni.

## Panoramica
Il blocco h

### `blocks/hero.md` — Hero Block


# Hero Block

Il blocco Hero è un componente di primo impatto utilizzato tipicamente nella parte superiore delle pagine per catturare l'attenzione dell'utente.

## Struttura

```php
[
    'type' => 'hero',
    'data' => [
        'title' => 'string',         // Titolo principale
        'subtitle' => 'string',      // Sottotitolo o descrizione
        'image' => 'string',         // Percorso dell'immagine di sfondo
        'cta_text' => 'string',      // Testo del pulsante Call-to-Action
        'cta_link' => 'string',      // Link del pulsante
        'background_color' => 'string', // Colore di sfondo (hex)
        'text_color' => 'string',    // Colore del testo (hex)
        'cta_color' => 'string',     // Colore del pulsante (hex)
    ]

### `blocks/index-legacy.md` — Indice della Documentazione - Blocchi CMS

<!-- ponytail: variante legacy con contenuto duplicato/divergente dal canonico index.md, conservata per non perdere link storici. Consolidare manualmente e poi rimuovere. -->

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](../wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](../wiki/reference/raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSO

### `blocks/index_1.md` — Indice della Documentazione - Blocchi CMS


# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](../wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](../wiki/reference/raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./HEADER.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](./footer.md) - B

### `blocks/info.md` — Info Block


# Info Block

Il blocco Info è utilizzato per visualizzare informazioni generali e branding, con supporto per logo, descrizione e copyright. Può essere utilizzato in qualsiasi contesto che richieda la presentazione di informazioni istituzionali.

## Struttura

```php
[
    'type' => 'info',
    'data' => [
        'title' => 'string',       // Titolo della sezione
        'description' => 'string', // Descrizione HTML
        'logo' => 'string',       // Percorso del logo
        'copyright' => 'string'   // Testo copyright
    ]
]
```

## Campi

### `blocks/logo.md` — Logo Block


# Logo Block

Il blocco Logo è utilizzato per gestire il logo del sito, con supporto per il caricamento dell'immagine e la configurazione delle dimensioni.

## Struttura

```php
[
    'type' => 'logo',
    'data' => [
        'src' => 'string',    // Percorso dell'immagine del logo
        'alt' => 'string',    // Testo alternativo per l'accessibilità
        'width' => 'integer', // Larghezza in pixel
        'height' => 'integer', // Altezza del logo in pixel
        'icon' => 'string',   // Nome icona Filament
        'size' => 'string',   // Classi Tailwind per dimensione icona
        'url' => 'string',    // URL di destinazione al click sul logo
        'title' => 'string',  // Titolo opzionale
        'description' => 'string' // Descrizione opzionale

### `blocks/navigation-block.md` — NavigationBlock


# NavigationBlock

## Introduzione
Il NavigationBlock è un componente Filament che permette di gestire la navigazione del sito attraverso l'interfaccia amministrativa. È progettato per essere flessibile, accessibile e completamente personalizzabile.

## Struttura

### Schema del Blocco
```php
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class NavigationBlock
{
    public static function make(string $context = 'form'): Block
    {

### `blocks/newsletter.md` — Newsletter Block


# Newsletter Block

Il blocco Newsletter è utilizzato per creare form di iscrizione alla newsletter, con supporto per messaggi personalizzati e feedback utente. Può essere utilizzato in qualsiasi contesto, dal footer a sezioni dedicate della pagina.

## Struttura

```php
[
    'type' => 'newsletter',
    'data' => [
        'title' => 'string',           // Titolo della sezione
        'description' => 'string',     // Descrizione o testo promozionale
        'button_text' => 'string',     // Testo del pulsante
        'placeholder' => 'string',     // Placeholder del campo email
        'success_message' => 'string', // Messaggio di successo
        'error_message' => 'string'    // Messaggio di errore
    ]
]
```

### `blocks/paragraph.md` — Paragraph Block


# Paragraph Block

Il blocco Paragraph è un componente per la gestione di contenuti testuali formattati con un editor rich-text.

## Struttura

```php
[
    'type' => 'paragraph',
    'data' => [
        'content' => 'string', // Contenuto HTML formattato
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|

### `blocks/quick-links.md` — Quick Links Block


# Quick Links Block

Il blocco Quick Links è utilizzato per creare gruppi di link rapidi, con supporto per target personalizzati. Può essere utilizzato in qualsiasi contesto, come footer, sidebar, o sezioni di navigazione.

## Struttura

```php
[
    'type' => 'quick_links',
    'data' => [
        'title' => 'string',    // Titolo della sezione
        'links' => [            // Array di link
            [
                'label' => 'string', // Testo del link
                'url' => 'string',   // URL di destinazione
                'target' => 'string' // Target del link (_self/_blank)
            ],
            // ... altri link
        ]

### `blocks/rendering.md` — Rendering dei Blocchi di Contenuto


# Rendering dei Blocchi di Contenuto

## Introduzione

Questo documento descrive il sistema di rendering dei blocchi di contenuto utilizzato nel componente `<x-page>`. I blocchi di contenuto sono elementi modulari che compongono le diverse sezioni di una pagina.

## Struttura dei Blocchi

Ogni blocco di contenuto ha la seguente struttura:

```json
{
    "type": "hero",
    "data": {
        "view": "ui::blocks.hero.simple",
        "title": "Titolo del Blocco",
        "subtitle": "Sottotitolo del blocco",
        "image": "/path/to/image.jpg",
        "cta_text": "Testo CTA",

### `blocks/social.md` — Social Block


# Social Block

Il blocco Social è utilizzato per gestire i link ai social media, con supporto per diverse piattaforme social e personalizzazione del titolo. Può essere utilizzato in qualsiasi contesto, dal footer alla sidebar o in una sezione dedicata della pagina.

## Struttura

```php
[
    'type' => 'social',
    'data' => [
        'title' => 'string',        // Titolo della sezione social
        'social_links' => [         // Array di link social
            [
                'platform' => 'string', // Nome della piattaforma
                'url' => 'string'      // URL del profilo social
            ],
            // ... altri social
        ]
    ]

### `blocks/stats.md` — Stats Block


# Stats Block

Il blocco Stats è utilizzato per visualizzare statistiche e metriche chiave in una griglia di numeri con etichette.

## Struttura

```php
[
    'type' => 'stats',
    'data' => [
        'title' => 'string',    // Titolo della sezione
        'stats' => [            // Array di statistiche
            [
                'number' => 'string', // Valore numerico
                'label' => 'string',  // Etichetta descrittiva
            ],
            // ... altre statistiche
        ]
    ]

### `bmad/bmad-dossier.md` — Cms — BMAD dossier

# Cms — BMAD dossier
## Product brief / PRD
Let each municipality manage pages, menus, blocks and localized service/privacy content.
## Architecture / UX / security
Cms owns authoring/publication; Folio themes render data; tenant, role and cache boundaries are enforced.
## Epics and stories
Authoring; preview/publish; locale fallback/cache invalidation. Stories cover missing content and stale cache recovery.
## Gaps / release
Preview permissions, cache invalidation and tenant isolation require candidate evidence. Release requires approved localized content with no raw keys.

### `bmad/livewire-inventory.md` — Inventario: Livewire HTTP → Filament — modulo Cms


# Inventario: Livewire HTTP → Filament — modulo Cms

**Solo documentazione. Nessun PHP toccato in questo audit.**

Questo file è la SSoT del modulo Cms per la campagna di conversione Livewire → Filament widget. Formato e metodo sono ripresi da [Modules/User/docs/bmad/livewire-inventory.md](../../../User/docs/bmad/livewire-inventory.md), adattati al fatto che qui, a differenza di User, non esiste alcun candidato reale.

## Metodo (codice, non assunzione)

```bash
find Modules/Cms/app/Http/Livewire -type f -name '*.php'
grep -rniE "livewire[:.]page\.show|Page\\\\Show|page-show" --include="*.php" --include="*.blade.php" .
grep -rn "@livewire" Modules/Cms --include="*.blade.php"
grep -rln "<livewire:" Modules/Cms --include="*.blade.php"
find Modules/Cms/app/Filament/Widgets -type f
find Modul

### `bmad/status.md` — Cms — Status BMAD


# Cms — Status BMAD
- Docs inventario: docs/ molto ricco (bmad/stories, architecture, components, wiki).
- PHPStan: file `phpstan-baseline.neon` presente; non corretto, stato documentato.
- Wiki scopo: docs/wiki/scopo.md creato.
- Stato: documentato, non risolto.

### `stories/0002-cms-folio-locale-auth-redirect.dev.md` — Development record


# Development record

## Cause

The page metadata middleware authenticates Folio requests after `SetFolioLocale`
has resolved `en`, but Laravel's default guest redirect callback used the named
`login` route. That route generated the default `/it/auth/login` URL.

## Change

`bootstrap/app.php` overrides Laravel's `redirectGuestsTo` callback to build
`/auth/login` through `LaravelLocalization::getLocalizedURL()` using the current
resolved locale. The path fallback keeps that locale if route localization
cannot produce a URL. JSON requests continue through Laravel's 401 path.

## Verification plan / evidence

- Feature regression checks IT and EN route prefixes, app locale, facade locale,
  and redirect destination.

### `bmad/stories/0002-cms-folio-locale-auth-redirect.md` — Story


# Story

Come visitatore, quando apro una pagina Folio protetta in una lingua specifica,
voglio essere mandato alla pagina di accesso nella stessa lingua, così non perdo
il contesto prima di autenticarmi.

## Acceptance criteria

1. Guest su `/it/tickets/create` riceve redirect a `/it/auth/login`.
2. Guest su `/en/tickets/create` riceve redirect a `/en/auth/login`.
3. La locale app e quella di LaravelLocalization corrispondono al prefisso della
   richiesta quando viene generato il redirect.
4. Il comportamento JSON resta non redirect (risposta 401).
5. Nessuna credenziale o configurazione `.env.testing` viene alterata per i test.

## Implementazione

`bootstrap/app.php` configura `redirectGuestsTo` con
`LaravelLocalization::getLocalizedURL()` e la locale già risolta da

### `bmad/stories/0003-multiple-records-cms.story.md` — CMS MultipleRecordsFoundException Fix


# CMS MultipleRecordsFoundException Fix

Root cause: `HasBlocks::getBlocksBySlug()` used `sole()` without catching
`MultipleRecordsFoundException`; 2 DB records matched slug.

Fix: try/catch around `sole()`; throws `RuntimeException` with ids/slugs
listed; `ModelNotFoundException` returns `[]`.

Source: `Modules/Cms/app/Models/Traits/HasBlocks.php:124`

Second Brain: document in docs/bmad/stories/ + log to wiki.

### `bottlenecks.md` — Colli di Bottiglia e Soluzioni - Modulo Cms


# Colli di Bottiglia e Soluzioni - Modulo Cms

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Cms e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Rendering Inefficiente dei Template

### Problema
Il modulo Cms esegue il rendering completo dei template per ogni richiesta, inclusi componenti e sezioni che potrebbero essere cachati.

### Impatto
- Tempi di risposta elevati per pagine complesse
- Utilizzo eccessivo di CPU per il rendering
- Esperienze utente inconsistenti con tempi di caricamento variabili

### Soluzione Passo-Passo

1. **Implementare Fragment Caching**


### `bugfix-applayout-view-path.md` — Bugfix: `AppLayout` puntava a una view inesistente


# Bugfix: `AppLayout` puntava a una view inesistente

## 🐛 Errore

**Data:** 2026-08-31
**Comando:** `./vendor/bin/phpstan analyse Modules` (root, `laravel/phpstan.neon`, invariata)

**File:** `Modules/Cms/app/View/Components/AppLayout.php:21`

```
Parameter #1 $view of function view expects view-string|null, string given.
[identifier=argument.type]
```

### Causa

Due difetti sovrapposti, entrambi fuori dal modulo Cms.

**1. Il tema attivo non esisteva.** `AppLayout` risolve `pub_theme::`, che

### `business-logic-overview.md` — Cms Module - Business Logic Overview


# Cms Module - Business Logic Overview

## Core Business Logic Components

### 1. Content Management System Architecture
The Cms module implements a comprehensive content management system for web applications with multi-language support and dynamic content rendering.

#### Key Models
- **Page**: Core page management with hierarchical structure and SEO optimization
- **Section**: Modular content sections with flexible block-based architecture
- **Menu**: Dynamic navigation system with role-based visibility
- **Conf**: Configuration management for system-wide settings

#### Business Rules
- Pages support hierarchical relationships (parent/child structure)
- Multi-language content with automatic locale detection
- SEO-friendly URLs with slug generation and validation
- Block-based content s

### `business-logic-report.md` — Business Logic Analysis Report - SaluteOra Project


# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.
# Business Logic Analysis Report - <nome progetto> Project

## Executive Summary

The <nome progetto> project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### <nome prog

### `business_logic_report.md` — Business Logic Analysis Report - SaluteOra Project


# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records  
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique ema

### `case-conflicts.md` — Case-Insensitive File Conflicts


# Case-Insensitive File Conflicts

Questa verifica elenca i file del modulo `Cms` che differiscono solo per maiuscole/minuscole all'interno dello stesso percorso. Tutti vanno uniformati scegliendo un'unica versione coerente con gli standard Laraxot.

- `Modules/Cms/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/Cms/.github`: `FUNDING.yml`, `funding.yml`
- `Modules/Cms/.github`: `SECURITY.md`, `SECURITY.md`
- `Modules/Cms/app/Filament/Blocks`: `Block.php.up`, `block.php.up`
- `Modules/Cms/app/Filament/Resources`: `PageResource.fabri`, `pageresource.fabri`
- `Modules/Cms/app/Http/Livewire/Modal/Panel`: `Destroy.need_wire_modal`, `destroy.need_wire_modal`
- `Modules/Cms/docs`: `testing.md`, `testing.md`

**Azione consigliata**: rinominare o rimuovere i duplicati mantenendo la vers

### `case-sensitivity-percorsi-moduli.md` — Case Sensitivity nei Percorsi dei Moduli Laravel in il progetto


# Case Sensitivity nei Percorsi dei Moduli Laravel in il progetto

## Introduzione

Questo documento affronta un problema critico nella struttura dei moduli Laravel in il progetto: la case sensitivity nei percorsi delle cartelle. Un errore comune è utilizzare lettere maiuscole in nomi di cartelle che dovrebbero essere minuscole, causando problemi di compatibilità tra sistemi operativi e confusione nello sviluppo.

## Problema Identificato

In Laravel, e specificamente nella struttura dei moduli di il progetto, i nomi delle cartelle standard seguono convenzioni precise:

| Percorso Corretto | Percorso Errato |
|-------------------|-----------------|
| `/resources` | `/Resources` |
| `/config` | `/Config` |
| `/database` | `/Database` |
| `/routes` | `/Routes` |

L'utilizzo errato di maiusc

### `case-variant-collisions.md` — Collisioni di nome per sola differenza di maiuscole


# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto-2026-08-31.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Cms -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d

### `case_sensitivity_percorsi_moduli.md` — case_sensitivity_percorsi_moduli


See canonical documentation: ../../../Themes/docs/shared-components/case-sensitivity-percorsi-moduli.md

### `chaos-readiness-toolkit.md` — Chaos Readiness Toolkit - CMS


# Chaos Readiness Toolkit - CMS

## Runner

```bash
bashscripts/quality/chaos-readiness-check.sh --tenant=laravelpizza
```

## Focus CMS

1. JSON pages/sections parseable.
2. `data.view` risolvibile su namespace noti (`pub_theme::`, `cms::`, `ui::`).
3. Presenza pagine baseline: `home.json`, `events.json`, `events/view.json`.

## Hardening applicato

- Footer section JSON riparata e normalizzata:
  - `config/local/laravelpizza/database/content/sections/footer.json`
- Fallback contact block view aggiunta:

### `chat-ai-components-1.md` — Componenti Chat AI


# Componenti Chat AI

Questo documento descrive le componenti UI ispirate al template "ChatAI" di [Tailkit](https://tailkit.com/templates#chatai). Non si implementano qui, ma si documentano le componenti proposte e i motivi per cui sono utili.

## Panoramica Tailkit ChatAI

- UI di chat moderna basata su Tailwind CSS
- Versione Laravel 12 con pagine responsive e supporto dark mode
- Componenti: header, lista messaggi, bolle chat, area input, launcher

## Componenti proposti

- **ChatWindowComponent**
  Contenitore principale della chat; gestisce la visibilità, il layout e lo stato di apertura/chiusura.

- **ChatHeaderComponent**
  Sezione superiore con titolo, icona/avatar del bot, pulsanti di minimizzazione e chiusura.

- **ChatMessageListComponent**

### `chat-ai-components.md` — Componenti Chat AI


# Componenti Chat AI

Questo documento descrive le componenti UI ispirate al template "ChatAI" di [Tailkit](https://tailkit.com/templates#chatai). Non si implementano qui, ma si documentano le componenti proposte e i motivi per cui sono utili.

## Panoramica Tailkit ChatAI

- UI di chat moderna basata su Tailwind CSS
- Versione Laravel 12 con pagine responsive e supporto dark mode
- Componenti: header, lista messaggi, bolle chat, area input, launcher

## Componenti proposti

- **ChatWindowComponent**  
  Contenitore principale della chat; gestisce la visibilità, il layout e lo stato di apertura/chiusura.

- **ChatHeaderComponent**  
  Sezione superiore con titolo, icona/avatar del bot, pulsanti di minimizzazione e chiusura.

- **ChatMessageListComponent**  

### `chat_ai_components.md` — chat_ai_components


See canonical documentation: ../../../Themes/docs/shared-components/chat-ai-components.md

### `cleanup-log.md` — Cms Module Cleanup - [DATE]


# Cms Module Cleanup - [DATE]

## Removed Files
The following files were identified as broken standalone scripts (incorrect paths to autoload.php) and were moved/archived to cleaner locations outside the source tree or into bashscripts:

- `Modules/Cms/generate_test_data.php`
- `Modules/Cms/populate_database_comprehensive.php`

## Reason
1. They contained incorrect paths (`require_once __DIR__.'/laravel/vendor/autoload.php'`) which do not exist.
2. They violated the rule regarding loose scripts in the module root.
3. They caused PHPStan errors (level 10) due to mixed types and manual bootstrapping.

### `cleanup_log.md` — Cms Module Cleanup - 2025-12-18


# Cms Module Cleanup - 2025-12-18

## Removed Files
The following files were identified as broken standalone scripts (incorrect paths to autoload.php) and were moved/archived to cleaner locations outside the source tree or into bashscripts:

- `Modules/Cms/generate_test_data.php`
- `Modules/Cms/populate_database_comprehensive.php`

## Reason
1. They contained incorrect paths (`require_once __DIR__.'/laravel/vendor/autoload.php'`) which do not exist.
2. They violated the rule regarding loose scripts in the module root.
3. They caused PHPStan errors (level 10) due to mixed types and manual bootstrapping.

### `cms-driven-pages-system.md` — CMS-Driven Pages System


# CMS-Driven Pages System

## Overview

The CMS-driven pages system allows content management through JSON files stored in `config/local/{tenant}/database/content/pages/`. Each JSON file defines a page with its content blocks.

## JSON Page Structure

```json
{
    "id": "1",
    "title": {
        "it": "Page Title",
        "en": "Page Title"
    },
    "slug": "page-slug",
    "middleware": null,
    "content": null,
    "content_blocks": {

### `cms-subpages-folders.md` — Sotto-pagine CMS: una cartella per contenitore

# Sotto-pagine CMS: una cartella per contenitore

Regola: **una pagina che sta "sotto" un contenitore è un file JSON nella cartella del contenitore**.

```
config/local/<tenant>/database/content/pages/
├── home.json                 slug "home"          -> /{lingua}
├── events.json               slug "events"        -> /{lingua}/events
├── events/
│   ├── view.json             slug "view" -> "events.view"   dettaglio di un evento (/events/{slug-evento})
│   ├── my.json               slug "my"   -> "events.my"     /{lingua}/events/my     (middleware auth)
│   └── past.json             slug "past" -> "events.past"   /{lingua}/events/past
└── profile/
    ├── view.json             slug "view" -> "profile.view"  profilo pubblico (/profile/{id-utente})
    └── edit.json             slug "edit" -

### `cms-theme-template-runtime-architecture.md` — CMS Theme Template Runtime Architecture


# CMS Theme Template Runtime Architecture

## Scope

This document describes the **actual runtime path** used today by LaravelPizza for frontoffice page rendering (Folio + Theme + CMS JSON blocks), based on source inspection.

Reference date: 2026-03-02.

## Runtime Pipeline (Request -> HTML)

1. Request enters Laravel and is matched by **Folio** pages.
2. `Modules\Cms\Providers\FolioVoltServiceProvider` registers Folio paths:
   - `Themes/{xra.pub_theme}/resources/views/pages` (theme pages)
   - `Modules/*/resources/views/pages` (module pages)
   - Per ogni locale supportato: `Folio::path($theme_path)->uri($locale)`
3. Theme Folio page files (Volt) call `<x-layouts.app>` and `<x-page ...>`.
4. `<x-page>` resolves to `Modules\Cms\View\Components\Page`.
5. `Page` component loads blocks usi

### `cms-theme-template-runtime-reference.md` — CMS Theme Template Runtime Reference


# CMS Theme Template Runtime Reference

## Quick Reference

### Configuration Keys

| Key | Type | Description | Example |
|-----|------|-------------|---------|
| `main_module` | string | Primary business logic module | `'Meetup'` |
| `pub_theme` | string | Active frontend theme | `'Meetup'` |
| `register_pub_theme` | bool | Enable theme registration | `true` |

### View Namespaces

| Namespace | Source | Usage |
|-----------|--------|-------|
| `pub_theme` | `Themes/{theme}/resources/views` | Theme components |
| `cms` | `Modules/Cms/resources/views` | CMS components |
| `{module}` | `Modules/{module}/resources/views` | Module components |

### `cms.md` — Documentazione Frontend


# Documentazione Frontend

> **NOTA**: La documentazione frontend è stata spostata nella documentazione del modulo Cms.

Questo file contiene i collegamenti alla documentazione frontend che si trova nel modulo Cms.

## Documenti Frontend

- [Sistema di Blocchi](../laravel/modules/cms/docs/blocks-system.md)
- [Blocchi](../laravel/modules/cms/docs/blocks.md)
- [Componenti Blocchi Contenuto](../wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Componenti](components.md)
- [Gestione Contenuti](content-management.md)
- [Frontoffice](frontoffice.md)
- [Gestione Homepage](../wiki/reference/raccolta-funzionalita-parte-c.md#gestione-homepage-b8de97e685)
- [Contenuti Homepage](../wiki/reference/raccolta-funzionalita-parte-c.md#homepage-contenuti-8f5775291d)
- [Errori Comuni Homepage](../wiki/reference/raccolta-diagnostica.md#homepage-errori-comuni-9f7c853ece)
- [Struttura Homepage](../wiki/reference/raccolta-funzionalita-parte-c.md#homepage-struttura-corretta-49c2d8762b)
- [Homepage](homepage.md)

### `codex-error-fix.md` — codex-error-fix


See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md

### `common-phpstan-errors.md` — Common PHPStan Errors in Cms Module


# Common PHPStan Errors in Cms Module

## Duplicate Import Error

### Problem
File: `Modules/Cms/database/Factories/PageFactory.php`

Error: "Cannot use Webmozart\Assert\Assert as Assert because the name is already in use"

The file contains duplicate imports:
```php
use Webmozart\Assert\Assert;
use Webmozart\Assert\Assert;
use Webmozart\Assert\Assert;
```

### Solution
Remove duplicate imports, keeping only one:
```php

### `component-page-alias-rule.md` — Page Component Alias Rule


# Page Component Alias Rule

## Sintesi

Per il rendering del contenuto pagina usare `<x-page>`.

Non usare `<x-sixteen::page>`.

## Motivo architetturale

- il namespace pubblico stabile e `pub_theme`, non `Sixteen`
- il tema puo cambiare
- l'alias di progetto per il componente pagina e `page`

Quindi la blade deve restare indipendente dal nome del tema attivo.

## Forme corrette

- preferita: `<x-page ... />`

### `component-page-runtime.md` — Page Component Runtime


# Page Component Runtime

## Sintesi

`Page.php` contiene la logica.

`components/page.blade.php` contiene solo il rendering minimo.

## Contratto

### PHP component

[Page.php](../app/View/Components/Page.php) deve:

- comporre lo slug
- caricare i blocchi
- preparare i dati per la view

### Blade

### `componenti-footer.md` — Componente Footer


# Componente Footer

Questo documento fornisce un collegamento alla documentazione dettagliata del componente Footer nel modulo CMS.

## Collegamenti
- [Documentazione Componente Footer](../../laravel/modules/cms/project_docs/components/footer.md)
- [Documentazione Blocco Navigazione](../../laravel/modules/cms/project_docs/blocks/navigation.md)

## Utilizzo nel Progetto
Il componente Footer è utilizzato come elemento di chiusura in tutte le pagine del sito, fornendo navigazione secondaria organizzata in categorie, informazioni di contatto e link ai social media. Per maggiori dettagli sulla sua implementazione e configurazione, consultare la documentazione del modulo CMS. 

### `componenti-header.md` — Componente Header


# Componente Header

Questo documento fornisce un collegamento alla documentazione dettagliata del componente Header nel modulo CMS.

## Collegamenti
- [Documentazione Componente Header](../../laravel/modules/cms/project_docs/components/header.md)
- [Documentazione Blocco Navigazione](../../laravel/modules/cms/project_docs/blocks/navigation.md)

## Utilizzo nel Progetto
Il componente Header è utilizzato come elemento principale di navigazione in tutte le pagine del sito. Per maggiori dettagli sulla sua implementazione e configurazione, consultare la documentazione del modulo CMS. 

### `componenti_blocchi_contenuto.md` — componenti_blocchi_contenuto


See canonical documentation: ../../../Themes/docs/shared-components/componenti-blocchi-contenuto.md

### `componenti_footer.md` — componenti_footer


See canonical documentation: ../../../Themes/docs/shared-components/componenti-footer.md

### `componenti_header.md` — componenti_header


See canonical documentation: ../../../Themes/docs/shared-components/componenti-header.md

### `components/blade-components.md` — Blade Components Best Practices


# Blade Components Best Practices

## Gestione degli Attributi

### Errori Comuni

#### 1. Merge Ricorsivo di Attributi
```blade
❌ ERRATO
<section {{ $attributes->merge($attributes) }}>  {{-- Causa TypeError --}}

✅ CORRETTO
<section {{ $attributes->merge(['class' => 'default-class']) }}>
```

**Problema**: Il merge ricorsivo degli stessi attributi causa un TypeError perché:
- `$attributes` è già un oggetto `ComponentAttributeBag`
- Non si può fare merge di un `ComponentAttributeBag` con se stesso
- Causa un loop infinito di merge

### `components/block-rendering.md` — Rendering dei Blocchi di Contenuto


# Rendering dei Blocchi di Contenuto

## Introduzione

Questo documento descrive il sistema di rendering dei blocchi di contenuto utilizzato nel componente `<x-page>`. I blocchi di contenuto sono elementi modulari che compongono le diverse sezioni di una pagina.

## Struttura dei Blocchi

Ogni blocco di contenuto ha la seguente struttura:

```json
{
    "type": "hero",
    "data": {
        "view": "ui::components.blocks.hero.simple",
        "title": "Titolo del Blocco",
        "subtitle": "Sottotitolo del blocco",
        "image": "/path/to/image.jpg",
        "cta_text": "Testo CTA",

### `components/calendar.md` — Calendar Component


# Calendar Component

## Overview
Il componente Calendar fornisce un'interfaccia per visualizzare e gestire calendari utilizzando FullCalendar.

## Installation
Il componente è parte del modulo Cms e viene registrato automaticamente.

## Usage
```php
<x-pub_theme::components.blocks.calendar
    :events="$events"
    :config="$config"
/>
```

## Properties
- `events`: Array di eventi da visualizzare nel calendario
- `config`: Configurazione aggiuntiva per FullCalendar

### `components/chartjs/base.md` — Base {#base}


# Base {#base}

Crea un grafico in Chartjs

Nome Componente:
```php
x-chartjs.base
```

Parametri:

```php
string $chartid
string $type (base)
array $labels
array $data
string $title
```


### `components/core-elements/button-group.md` — Button Group


# Button Group

I button group sono componenti essenziali per organizzare azioni correlate in modo efficiente. Questo componente, costruito con Tailwind CSS, supporta vari layout, dimensioni e stili, rendendolo perfetto per barre degli strumenti o controlli segmentati.

## Varianti Base

### Button Group Standard
```html
<div class="inline-flex rounded-md shadow-sm" role="group">
  <button type="button" class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700">
    Profilo
  </button>
  <button type="button" class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 f

### `components/core-elements/button.md` — Button


# Button

I pulsanti sono componenti fondamentali per l'interazione dell'utente. Questo componente fornisce diverse varianti e stili per soddisfare varie esigenze di design.

## Utilizzo Base

```blade
<x-filament::button>
    Pulsante Base
</x-filament::button>
```

## Varianti

### Colori
```blade
<!-- Primary -->
<x-filament::button color="primary">
    Primary

### `components/core-elements/icon-button.md` — Icon Button


# Icon Button

I pulsanti con icona sono componenti compatti che utilizzano simboli grafici per comunicare azioni in modo efficace. Sono particolarmente utili quando lo spazio è limitato o quando si vuole mantenere un'interfaccia pulita e minimalista.

## Utilizzo Base

```blade
<x-job::icon-button>
    <x-heroicon-o-home class="w-5 h-5" />
</x-job::icon-button>
```

## Varianti

### Dimensioni
```blade
<!-- Small -->
<x-job::icon-button size="sm">
    <x-heroicon-o-plus class="w-4 h-4" />

### `components/core-elements/rating-bar.md` — Rating Bar


# Rating Bar

Il componente Rating Bar permette agli utenti di assegnare e visualizzare valutazioni attraverso un'interfaccia intuitiva basata su stelle o altri simboli.

## Utilizzo Base

```blade
<x-filament::rating
    wire:model="rating"
    :max="5"
/>
```

## Varianti

### Sola Lettura
```blade
<x-filament::rating
    :value="4"

### `components/core-elements/switch.md` — Switch


# Switch

Il componente Switch è un'alternativa elegante ai checkbox tradizionali, ideale per attivare/disattivare funzionalità o impostazioni.

## Utilizzo Base

```blade
<x-filament::toggle
    wire:model="isActive"
    label="Stato"
/>
```

## Varianti

### Con Etichette On/Off
```blade
<x-filament::toggle
    wire:model="isActive"

### `components/core-elements.md` — Elementi Core UI


# Elementi Core UI

## Introduzione

Gli elementi core sono i componenti fondamentali dell'interfaccia utente del modulo CMS. Questi componenti sono progettati per essere altamente riutilizzabili, accessibili e conformi alle best practice di UI/UX.

## Button

### Utilizzo Base
```php
use Modules\Cms\View\Components\Button;

<x-cms::button>
    Clicca Qui
</x-cms::button>
```

### Varianti
- **Primario**: Azioni principali

### `components/data-display/accordion.md` — Accordion


# Accordion

Il componente Accordion permette di organizzare contenuti in sezioni collassabili, ottimizzando lo spazio e migliorando la leggibilità dell'interfaccia.

## Utilizzo Base

```blade
<x-filament::accordion>
    <x-filament::accordion.item>
        <x-slot name="trigger">
            Sezione 1
        </x-slot>

        Contenuto della sezione 1
    </x-filament::accordion.item>

    <x-filament::accordion.item>
        <x-slot name="trigger">
            Sezione 2

### `components/data-display/alert.md` — Alert


# Alert

Il componente Alert è utilizzato per mostrare messaggi importanti, notifiche o feedback all'utente in modo chiaro e visibile.

## Utilizzo Base

```blade
<x-filament::alert
    type="success"
    icon="heroicon-o-check-circle"
>
    Operazione completata con successo!
</x-filament::alert>
```

## Varianti

### Tipi di Alert
```blade

### `components/data-display/list.md` — List


# List

Il componente List è utilizzato per visualizzare elenchi di elementi in modo strutturato e accessibile.

## Utilizzo Base

```blade
<x-filament::list>
    <x-filament::list.item>
        Primo elemento
    </x-filament::list.item>
    <x-filament::list.item>
        Secondo elemento
    </x-filament::list.item>
</x-filament::list>
```

## Varianti


### `components/data-display/progress-bar.md` — Progress Bar


# Progress Bar

Il componente Progress Bar visualizza l'avanzamento di un'operazione o il progresso verso un obiettivo.

## Utilizzo Base

```blade
<x-filament::progress
    :value="75"
    :max="100"
/>
```

## Varianti

### Colori
```blade
<!-- Success -->
<x-filament::progress

### `components/data-display/table.md` — Table


# Table

Il componente Table fornisce un modo strutturato per visualizzare dati tabulari con funzionalità avanzate di ordinamento, filtro e paginazione.

## Utilizzo Base

```blade
<x-filament::table>
    <x-slot name="header">
        <x-filament::table.row>
            <x-filament::table.header>Nome</x-filament::table.header>
            <x-filament::table.header>Email</x-filament::table.header>
            <x-filament::table.header>Ruolo</x-filament::table.header>
        </x-filament::table.row>
    </x-slot>

    <x-filament::table.row>
        <x-filament::table.cell>Mario Rossi</x-filament::table.cell>
        <x-filament::table.cell>mario@example.com</x-filament::table.cell>

### `components/data-display/timeline.md` — Timeline


# Timeline

Il componente Timeline visualizza una sequenza di eventi in ordine cronologico, ideale per mostrare storico, attività o progressi.

## Utilizzo Base

```blade
<x-filament::timeline>
    <x-filament::timeline.item
        title="Evento 1"
        date="2024-03-15 14:30"
    >
        Descrizione dell'evento 1
    </x-filament::timeline.item>

    <x-filament::timeline.item
        title="Evento 2"
        date="2024-03-14 09:00"
    >

### `components/data-display.md` — Componenti di Visualizzazione Dati


# Componenti di Visualizzazione Dati

## Introduzione

I componenti di visualizzazione dati sono essenziali per presentare informazioni in modo chiaro e organizzato. Questa sezione documenta i componenti disponibili per la visualizzazione dei dati nel modulo CMS.

## Accordion

### Utilizzo Base
```php
<x-cms::accordion>
    <x-cms::accordion.item title="Sezione 1">
        Contenuto della sezione 1
    </x-cms::accordion.item>
    <x-cms::accordion.item title="Sezione 2">
        Contenuto della sezione 2
    </x-cms::accordion.item>
</x-cms::accordion>
```

### `components/david-ui-integration.md` — Integrazione David UI


# Integrazione David UI

## Introduzione

David UI è una libreria di componenti Tailwind CSS che è stata integrata nel modulo CMS di il progetto. Questa documentazione descrive come utilizzare al meglio i componenti David UI all'interno del nostro sistema.

## Setup e Configurazione

### Installazione
```bash
npm install @david-ui/react @david-ui/tailwind
```

### Configurazione Tailwind
```js
// tailwind.config.js
module.exports = {
    content: [
        './resources/**/*.blade.php',

### `components/filament-custom-components.md` — Componenti Custom in Filament V3


# Componenti Custom in Filament V3

## Introduzione

Questa guida spiega come creare e integrare componenti personalizzati all'interno del pannello Filament V3 del modulo CMS, utilizzando Livewire e TailwindCSS.

## Setup Iniziale

### 1. Creazione del Tema Custom
```bash
php artisan make:filament-theme
```

### 2. Configurazione Vite
Aggiungere il percorso del tema in `vite.config.js`:
```js
export default defineConfig({
    plugins: [
        laravel({

### `components/graph.md` — Graph {#graph}


# Graph {#graph}

Scarica via API un grafico in Chartjs in formato Json da un Url e lo visualizza

Nome Componente:
```php
x-graph
```

Parametri:

```php
string $id
string $url
?string $type = 'graph' (solo graph per ora)
```

Esempio:


### `components/header.md` — Componente Header


# Componente Header

## Descrizione
Il componente Header è un elemento fondamentale dell'interfaccia utente che fornisce la navigazione principale del sito. Include il logo, il menu di navigazione e un menu mobile responsive.

## Utilizzo Base
```php
<x-cms::section slug="header" />
```

## Struttura JSON
```json
{
    "name": {
        "it": "Header Principale",
        "en": "Main Header"
    },
    "slug": "header",
    "blocks": {

### `components/html.md` — Componenti HTML


# Componenti HTML

## Introduzione
I componenti HTML del modulo CMS seguono le best practices HTML5 e utilizzano tag semantici per garantire accessibilità e SEO.

## Struttura Base

### Layout Component
```php
<x-cms::layout>
    <x-slot name="header">
        <!-- Header content -->
    </x-slot>

    <main>
        <!-- Main content -->
    </main>

    <x-slot name="footer">

### `components/multi-step-forms.md` — Form Multi-Step nel Modulo CMS


# Form Multi-Step nel Modulo CMS

## Introduzione

Questa guida spiega come implementare form multi-step nel modulo CMS utilizzando Laravel Volt e Folio. I form multi-step sono utili per raccogliere grandi quantità di dati in modo organizzato e user-friendly.

## Setup Iniziale

### 1. Installazione Dipendenze
```bash
composer require livewire/volt laravel/folio
php artisan volt:install
```

### 2. Struttura Database
```php
// Esempio di migrazione per un form multi-step
public function up()
{

### `components/page-context-data-bag.md` — Page Context Data Bag


# Page Context Data Bag

> **SSoT:** [ADR](../../../../../docs/wiki/decisions/cms-x-page-opaque-data-bag.md) · duplicare qui solo esempi operativi.

## Sintesi

`Modules\Cms\View\Components\Page` non deve conoscere una lista chiusa di parametri come `container0` e `slug0`.

Il contesto dinamico della route vive interamente dentro `array $data`.

## Motivazione

- DRY: un solo canale per il contesto, senza duplicazione tra props dedicate e data bag.
- KISS: il componente `Page` carica i blocchi e renderizza; non risolve il significato dei segmenti URL.
- Riutilizzo: domani possono esistere `container1`, `slug1`, `container2`, `slug2` senza cambiare la signature del costruttore.

## Pattern corretto

```blade

### `components/page-implementation.md` — Implementazione del Componente Page


# Implementazione del Componente Page

## Introduzione

Questo documento descrive l'implementazione tecnica del componente `<x-page>`, che è responsabile del rendering dei contenuti delle pagine nel sistema CMS. Il componente è progettato per essere flessibile, modulare e facilmente estensibile.

## Architettura

Il componente `<x-page>` è implementato seguendo il pattern Model-View-Component di Laravel:

1. **Model**: La classe `Page` nel namespace `Modules\Cms\Models` che utilizza `HasTranslations` per il supporto multilingua
2. **View**: Il file Blade `page.blade.php` in `Modules\Cms\resources\views\components`
3. **Component**: La classe `Page` nel namespace `Modules\Cms\View\Components`

## Classe Component

```php
<?php


### `components/page-show.md` — Componente Livewire Page/Show


# Componente Livewire Page/Show

## Descrizione
Il componente `x-page.show` è un componente Livewire che sostituisce la funzione `$_theme->showPageContent()` per visualizzare il contenuto delle pagine. Questo componente fornisce un modo più moderno e flessibile per rendere i contenuti delle pagine, sfruttando la potenza di Livewire.

## Vantaggi
- **Performance migliorate**: Caricamento asincrono dei contenuti
- **Reattività**: Aggiornamenti dinamici della pagina senza necessità di ricaricare
- **Riusabilità**: Componente standardizzato per tutte le pagine
- **Manutenibilità**: Separazione delle responsabilità tra logica e presentazione

## Utilizzo

### Sintassi di base
```blade
<x-page.show slug="home" />
```

### Parametri

### `components/page-side-content.md` — Componente Page con Supporto per Sezioni di Contenuto


# Componente Page con Supporto per Sezioni di Contenuto

## Introduzione

Il componente `<x-page>` con il parametro `side` rappresenta un'evoluzione significativa rispetto al precedente metodo `$_theme->showPageContent()`. Questo componente permette di visualizzare sezioni specifiche del contenuto di una pagina, offrendo maggiore flessibilità e controllo sul rendering.

## Sintassi Base

```blade
<x-page side="content" slug="articles" />
```

## Parametri

| Parametro | Descrizione | Valori Possibili | Default |
|-----------|-------------|------------------|---------|
| `slug` | Identificatore della pagina | Qualsiasi slug valido | (Richiesto) |
| `side` | Sezione di contenuto da visualizzare | `content`, `sidebar`, `header`, `footer` | `content` |
| `lazy` | Caricamento lazy del contenut

### `components/page.md` — Componente Page - Rendering Semplice e Affidabile


# Componente Page - Rendering Semplice e Affidabile

## Introduzione

Il componente `page.blade.php` è un esempio perfetto del principio **KISS (Keep It Simple, Stupid)**. Questo componente si fida completamente della validazione effettuata da `BlockData` e si concentra esclusivamente sul rendering, senza duplicare controlli o aggiungere complessità inutile.

## Filosofia di Design

### Principio Fondamentale: Fiducia nell'Architettura

Il componente Page implementa il principio di **separazione delle responsabilità**:

- **BlockData**: Gestisce validazione, fallback, type safety e garantisce che `$data` sia sempre un array valido
- **Page Component**: Si occupa SOLO del rendering

```blade
{{-- Semplicità è eleganza --}}
@if(!empty($blocks))
    <div class="page-{{ $side }}-content" data

### `components/product-management.md` — Gestione Prodotti con Volt e Folio


# Gestione Prodotti con Volt e Folio

## Introduzione

Questa guida illustra come implementare un sistema di gestione prodotti nel modulo CMS utilizzando Laravel Volt e Folio, con focus su performance e usabilità.

## Struttura Base

### 1. Modello Prodotto
```php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;


### `components/section-component.md` — Section Component


# Section Component

## Panoramica
Il componente `Section` è un componente Blade che permette di renderizzare sezioni riutilizzabili del sito, come header, footer, sidebar, etc.

## Implementazione

### Componente PHP
```php
namespace Modules\Cms\View\Components;

class Section extends Component
{
    public string $slug;
    public string $tpl = 'v1';

    public function __construct(string $slug, ?string $tpl = null)
    {
        $this->slug = $slug;

### `components/section.md` — Componente Section


# Componente Section

## Descrizione
Il componente Section è un elemento strutturale che permette di organizzare il contenuto della pagina in sezioni logiche e riutilizzabili. Ogni sezione può contenere diversi tipi di blocchi di contenuto ed è completamente personalizzabile attraverso attributi e classi.

## Utilizzo Base
```php
<x-cms::section slug="about" />
```

## Struttura JSON
```json
{
    "name": {
        "it": "Sezione About",
        "en": "About Section"
    },
    "slug": "about",
    "blocks": {

### `components/todo-management.md` — Gestione Todo con Volt e Folio


# Gestione Todo con Volt e Folio

## Introduzione

Questa guida illustra come implementare un sistema di gestione Todo nel modulo CMS utilizzando Laravel Volt e Folio, basandosi sull'approccio semplificato e funzionale di Nuno Maduro.

## Struttura Base

### 1. Modello Todo
```php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Todo extends Model
{
    use \Modules\Xot\Models\Traits\HasXotFactory;


### `components/view-components.md` — View Components


# View Components

## Panoramica
I View Components nel modulo Cms forniscono componenti riutilizzabili per la costruzione dell'interfaccia utente. Questi componenti sono progettati per essere modulari, configurabili e facilmente estendibili.

## Tipi di Componenti

### 1. Layout Components
- **AppLayout**: Layout principale dell'applicazione
- **GuestLayout**: Layout per utenti non autenticati

### 2. Section Components
Il componente `Section` gestisce sezioni riutilizzabili del sito:

```php
namespace Modules\Cms\View\Components;

class Section extends Component
{

### `components.md` — Componenti del CMS


# Componenti del CMS

## Introduzione

Il CMS utilizza un sistema di componenti modulare per gestire il rendering delle pagine e dei contenuti. Questa documentazione fornisce una panoramica dei componenti principali e delle best practices per il loro utilizzo.

## Componenti Principali

### Page Component

Il componente Page è uno dei componenti fondamentali del CMS. Per una documentazione dettagliata sulle best practices di implementazione e utilizzo, consultare:

- [Best Practices per il Rendering delle Pagine](../wiki/reference/raccolta-conoscenza.md#page-rendering-361188c973)

#### Utilizzo Base
```blade
<x-page slug="home" />
```


### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Cms` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `configuration.md` — Configurazione


# Configurazione

Questo documento descrive le opzioni di configurazione disponibili per il modulo CMS.

## File di Configurazione

Il file di configurazione principale è `config/cms.php`. Tutte le opzioni possono essere sovrascritte tramite variabili d'ambiente.

## Opzioni Principali

### Cache

```php
'cache' => [
    // Abilita/disabilita la cache
    'enabled' => env('CMS_CACHE_ENABLED', true),

    // Tempo di vita della cache in secondi
    'ttl' => env('CMS_CACHE_TTL', 3600),

### `conflict-resolution.md` — Conflict Resolution — Module Cms


# Conflict Resolution — Module Cms

## Summary
- **Files resolved**: 3
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- app/Actions/ResolvePageAction.php

## Documentation Files
- docs/nestedset-migration-best-practices.md
- docs/web_design_rules.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

### `content-storage.md` — Sistema di Archiviazione dei Contenuti JSON


# Sistema di Archiviazione dei Contenuti JSON

## Introduzione

Il sistema utilizza un innovativo approccio di archiviazione dei contenuti basato su file JSON anziché database tradizionali. Questo documento fornisce una panoramica del sistema e rimanda alla documentazione tecnica più dettagliata.

## Concetti Fondamentali

### Database JSON-based

Invece di utilizzare tabelle in un database relazionale, i contenuti vengono archiviati in file JSON strutturati, organizzati in directory che riflettono la struttura delle tabelle di un database tradizionale.

Vantaggi principali:
- **Versionamento**: I contenuti possono essere versionati con Git
- **Portabilità**: Facilità nel trasferire contenuti tra ambienti
- **Semplicità**: Non richiede configurazione di database complessi
- **Multi-tenant

### `content.md` — Gestione Contenuti


# Gestione Contenuti

## Modelli di Contenuto

### Page

Il modello `Page` rappresenta una pagina del sito con i seguenti attributi:

- `title`: Titolo della pagina
- `slug`: Identificatore unico della pagina (URL-friendly)
- `content_blocks`: Blocchi di contenuto della pagina
- `sidebar_blocks`: Blocchi di contenuto della sidebar

### Menu

Il modello `Menu` rappresenta un menu di navigazione con i seguenti attributi:

- `title`: Titolo del menu
- `items`: Elementi del menu (struttura JSON)

### `content_blocks_architecture.md` — content_blocks_architecture


See canonical documentation: ../../../Themes/docs/shared-components/content-blocks-architecture.md

### `content_blocks_system.md` — Sistema Content Blocks - <main module>


# Sistema Content Blocks - <main module>

## Panoramica

Il sistema Content Blocks di <main module> utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

## Struttura dei Content Blocks

### Schema JSON Base

```json
{
    "id": "unique_id",
    "title": {
        "it": "Titolo in italiano",
        "en": "Title in english"
    },
    "slug": "page-slug",
    "content": null,

### `content_management.md` — content_management


See canonical documentation: ../../../Themes/docs/shared-components/content-management.md

### `content_management_strategy.md` — content_management_strategy


See canonical documentation: ../../../Themes/docs/shared-components/content-management-strategy.md

### `content_storage.md` — content_storage


See canonical documentation: ../../../Themes/docs/shared-components/content-storage.md

### `convenzioni-namespace-filament.md` — Convenzioni Namespace per Filament


# Convenzioni Namespace per Filament

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> **Regola fondamentale:** Il namespace dei componenti Filament è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano fisicamente in `app/Filament`. **Non va mai aggiunto `App` nel namespace.**

## Struttura Corretta dei File

### Posizionamento

I componenti Filament **DEVONO** essere posizionati nelle seguenti directory:

```
Modules/NomeModulo/app/Filament/Resources/  # Risorse Filament
Mod

### `convenzioni_namespace_filament.md` — convenzioni_namespace_filament


See canonical documentation: ../../../Themes/docs/shared-components/convenzioni-namespace-filament.md

### `copilot-redundancy-audit.md` — Copilot audit stub — non usare come SSoT


# Copilot audit stub — non usare come SSoT

Analisi operativa e triage classificato: [`redundancy-report.md`](../wiki/reference/raccolta-funzionalita-parte-e.md#redundancy-report-89e175d77a) (agg. **2026-05-26**, §5 ThemeComposer) + hub cross-modulo [**`audit-profondo-ridondanze-holistic`**](../../Xot/docs/wiki/redundancy/audit-profondo-ridondanze-holistic.md) (modulo **Xot**).

Questo nome file resta come promemoria storico “Copilot CLI”; non duplicare contenuti qui.

### `coverage.md` — Cms Module Test Coverage


# Cms Module Test Coverage

## Overview
This module has comprehensive test coverage with various test types implemented.

## Test Results
- **Tests Passed**: 0
- **Assertions**: 0
- **Test Types**: Unit, Feature, Integration tests

## Coverage Statistics
- **Files**: 0
- **Lines of Code**: 0
- **Classes**: 0
- **Methods**: 0
- **Coverage Rate**: 0%

## Test Categories
- Unit Tests

### `custom-components.md` — Componenti Personalizzati in Filament V3


# Componenti Personalizzati in Filament V3

Questa guida spiega come implementare componenti personalizzati all'interno di un pannello Filament V3 utilizzando Livewire e TailwindCSS.

## Prerequisiti

- Laravel 10+
- Filament V3
- Node.js e NPM
- Installazione base di Filament completata

## Configurazione Iniziale

### 1. Creazione del Theme

Per prima cosa, creare un nuovo tema Filament:

```bash
php artisan make:filament-theme

### `custom_404_page.md` — custom_404_page


See canonical documentation: ../../../Themes/docs/shared-components/custom-404-page.md

### `custom_components.md` — custom_components


See canonical documentation: ../../../Themes/docs/shared-components/custom-components.md

### `customizing_your_site.md` — customizing_your_site


See canonical documentation: ../../../Themes/docs/shared-components/customizing-your-site.md

### `cyclomatic-complexity-report.md` — Cyclomatic Complexity Report - Module: Cms


# Cyclomatic Complexity Report - Module: Cms

**Analyzer:** Super Mucca 🐮

---

title: "cyclomatic complexity report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cyclomatic complexity report"
issues: []
discussions: []
## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 427 |

### `daisyui-componenti-1.md` — DaisyUI: Componenti e Implementazione in il progetto


# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-saluteora)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantiche per 

### `daisyui-componenti.md` — DaisyUI: Componenti e Implementazione in il progetto


# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-<nome progetto>)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantich

### `daisyui-componenti_1.md` — DaisyUI: Componenti e Implementazione in il progetto


# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-<nome progetto>)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantich

### `daisyui-pro-contro-metriche.md` — DaisyUI: pro, contro e percentuali


# DaisyUI: pro, contro e percentuali

Documento di riferimento condiviso per moduli e temi. **SSoT** per valutazioni su [DaisyUI](https://daisyui.com/docs/) nel progetto.

## Pro

| Pro | Perché conta nel progetto |
|-----|---------------------------|
| **Velocità di consegna** | Classi semantiche (`btn`, `card`, `modal`, …) riducono tempo su CRUD-like e blocchi ripetitivi. |
| **Solo CSS** | Nessun runtime JS DaisyUI; si integra con **Alpine** e **Lit** senza lock-in proprietario. |
| **Temi e varianti** | `tailwind.config.js` → tema `light` / estensioni coerenti con Tailwind v4 pipeline del tema Sixteen. |
| **DX** | HTML più leggibile rispetto a lunghe stringhe di utility grezze; utile per blocchi CMS e prototipi. |
| **MCP ufficiale** | Blueprint tramite `npx -y daisyui@latest mcp` (v

### `daisyui_componenti.md` — daisyui_componenti


See canonical documentation: ../../../Themes/docs/shared-components/daisyui-componenti.md

### `data/block-data.md` — Sistema BlockData


# Sistema BlockData

## Introduzione

La classe `Modules\Cms\Datas\BlockData` è il cuore del sistema di rendering agnostico del modulo CMS. Si occupa di validare la view da renderizzare, opzionalmente idratare i dati via query dinamica, e convertire i blocchi JSON in oggetti tipizzati.

## Caratteristiche Principali

- **Validazione Automatica**: Controlla se `view()->exists($view)` durante la costruzione
- **Query Dinamiche (Block hydration)**: se `data.query` è presente, risolve i dati tramite `ResolveBlockQueryAction` e li merge-a nel `data`
- **Rilevamento Volt/Livewire**: determina se la view è un componente Volt (leggendo l'header del file) e normalizza il nome componente
- **Tipizzazione**: Utilizza Spatie Laravel Data per la tipizzazione completa
- **Wireable**: Supporta Livewire 

### `data/blockdata.md` — BlockData - Cuore del Sistema di Gestione Blocchi


# BlockData - Cuore del Sistema di Gestione Blocchi

## Introduzione

La classe `BlockData` è il componente fondamentale del sistema di rendering dei blocchi di contenuto del modulo CMS. Questa classe implementa una strategia di validazione rigorosa con fallback graceful, garantendo robustezza e performance ottimali.

## Architettura e Responsabilità

### Responsabilità Principali

1. **Validazione Rigorosa**: Verifica l'esistenza delle viste nel costruttore
2. **Type Safety**: Garantisce che ogni blocco abbia tipo, dati e vista validi
3. **Array Garantito**: `$data` è SEMPRE un array valido (mai null, mai undefined)
4. **Gestione Fallback**: Implementa fallback automatico con `ui::empty`
5. **Immutabilità**: Una volta creato, l'oggetto è immutabile

### Struttura della Classe

```php

### `database-structure-refactor.md` — Database Structure Refactor — Cms Module


# Database Structure Refactor — Cms Module

**Date**: 2026-07-01  
**Status**: ✅ COMPLETED

---

## Changes Made

### Deleted Folders (Violations)

| Folder | Reason | Date Deleted | Contents |
|--------|--------|--------------|----------|
| `database/Factories/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |
| `database/Migrations/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |
| `database/Seeders/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |

### Canonical Folders (Kept)


### `decision-log.md` — Decision Log — Cms Homepage Audit

# Decision Log — Cms Homepage Audit

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `0dbc5d19`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `0dbc5d19` (07/10 06:35), l'ultimo commit prima degli eventi del 07/10 (copia vecchia fusa e re-import).
- **Over**: Tenere le versioni portate dagli eventi, o il commit `a9201218` di Marco dell'08/10 sui 47 file che tocca.
- **Because**: Ogni contenuto sovrascritto e' stato verificato come gia' esistente prima del 07/10 (296 su 296).
  - 296 toccati solo dagli eventi: contenuto da `0dbc5d19`. 3 file che gli eventi avevano tolto tornano: `tests/pest.php` (minuscolo, diverso da `tests/Pest.php` e non caricato da Pest) e i report in `tests/.claude

### `dependencies.md` — Dependencies (Module Cms)


# Dependencies (Module Cms)

Canonical dependency map:

- [../../../../docs/dependencies.md](../../../../docs/dependencies.md)

Module/theme specific notes:

- (add notes here when a dependency is directly used by this module/theme)

Installed packages index:

- [../../../../docs/packages/index.md](../../../../docs/packages/index.md)

### `dependency-intelligence.md` — Dependency Intelligence - Module Cms


# Dependency Intelligence - Module Cms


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


### `design-comuni/screenshots/tests-routing-normalization.md` — Tests Routing Normalization


# Tests Routing Normalization

Date: 2026-03-30

## Scope

Normalize `Themes/Sixteen/resources/views/pages/tests` so each test page delegates rendering to CMS JSON through `<x-page>` instead of embedding page-specific HTML.

## Findings

- The Design Comuni source set under `Main_files/design-comuni-pagine-statiche/src/pages/sito` contains 38 pages.
- The tenant content set under `config/local/fixcity/database/content/pages/tests.*.json` already covers all 38 Design Comuni slugs.
- Therefore there are currently `0` missing `tests.*.json` slugs for the Design Comuni static corpus.
- The real gap was architectural drift: dedicated Folio pages had reintroduced hardcoded HTML and local data arrays, bypassing the JSON/block pipeline.

## Pages Normalized

The following dedicated pages were red

### `development/roadmap/features/documentation.md` — Documentazione CMS


# Documentazione CMS

## Stato
- **Completamento**: 70%
- **Priorità**: Media
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Struttura Base (100%)
- [x] Organizzazione cartelle docs
- [x] README principale
- [x] Collegamenti tra documenti
- [x] Formattazione markdown

### 2. Guide Principali (100%)
- [x] Guida installazione
- [x] Guida configurazione
- [x] Guida sviluppatori

### `development/roadmap/features/filament-integration.md` — Integrazione Filament CMS


# Integrazione Filament CMS

## Stato
- **Completamento**: 80%
- **Priorità**: Alta
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Risorse Base (100%)
- [x] Resource per contenuti
- [x] Resource per media
- [x] Resource per menu
- [x] Resource per utenti

### 2. Widget Personalizzati (100%)
- [x] Dashboard widgets
- [x] Statistiche contenuti
- [x] Attività recenti

### `development/roadmap/features/frontend-integration.md` — Integrazione Frontend CMS


# Integrazione Frontend CMS

## Stato
- **Completamento**: 75%
- **Priorità**: Alta
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Template Base (100%)
- [x] Layout responsive
- [x] Header e footer dinamici
- [x] Navigazione principale
- [x] Breadcrumbs

### 2. Componenti Riutilizzabili (100%)
- [x] Card contenuti
- [x] Slider/Carousel
- [x] Form di contatto

### `development/roadmap/features/multilingual-support.md` — Supporto Multilingua CMS


# Supporto Multilingua CMS

## Stato
- **Completamento**: 90%
- **Priorità**: Alta
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Struttura Traduzioni (100%)
- [x] File di traduzione per UI
- [x] File di traduzione per contenuti
- [x] Gestione fallback lingue
- [x] Interfaccia traduzione

### 2. Interfaccia Multilingua (100%)
- [x] Switcher lingua
- [x] Routing multilingua
- [x] Middleware locale

### `development/roadmap/performance/optimization.md` — Ottimizzazione Performance CMS


# Ottimizzazione Performance CMS

## Stato
- **Completamento**: 65%
- **Priorità**: Alta
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Caching Base (100%)
- [x] Cache configurazione
- [x] Cache route
- [x] Cache view
- [x] Cache query frequenti

### 2. Ottimizzazione Query (80%)
- [x] Analisi query lente
- [x] Implementazione eager loading
- [x] Ottimizzazione join

### `docs-directory-violation-reminder.md` — CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION


# CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

## VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/<directory progetto>/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

## REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/<directory progetto>/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly 

### `docs-health.md` — Docs Health - Cms


# Docs Health - Cms

## Snapshot

- Scope directory: laravel/Modules/Cms/docs
- Markdown files (top-level in this docs folder): 382
- Has canonical index 00-index.md: yes
- Has README.md: yes

## Confidence Checklist

- [ ] 00-index links only canonical docs (no obsolete duplicates)
- [ ] README and 00-index are coherent and do not diverge
- [ ] New docs use stable names (no dates in filename)
- [ ] Deprecated docs are explicitly marked and linked to canonical replacements
- [ ] Every technical decision has one canonical reference doc

## Canonical Rules


### `dry-kiss-analysis.md` — 🐄 DRY & KISS Analysis - Cms


# 🐄 DRY & KISS Analysis - Cms

**Data:** [DATE] | **Status:** ✅

## 📊 Struttura
Models: 13 | Resources: 5 | Actions: 5 | Docs: 210 🟡

**Ruolo:** 📄 Content Management + Themes

## 🎯 Score
DRY: 7/10 🟢 | KISS: 6/10 🟡 | **Overall: 6.5/10 🟡**

## ✅ PUNTI DI FORZA
- BaseModel refactorato: 70→37 LOC (47%!)
- Theme integration ben strutturata
- Service/Action bilanciati

## ⚠️ MIGLIORAMENTI
1. **210 Docs**: Consolidare (target 150)

### `duplicate-methods-analysis.md` — Analisi Metodi Duplicati - Modulo Cms


# Analisi Metodi Duplicati - Modulo Cms

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Cms** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 3 |
| **Base Class** | 0 |
| **Interface** | 4 |
| **Altro** | 2 |

## Dettaglio Metodi Duplicati


### `errors/404.md` — Pagina 404 Personalizzata


# Pagina 404 Personalizzata

## Documentazione Dettagliata

- [Gestione Errori](./../errors.md)
- [Temi](./../themes/structure.md)

## Implementazione

1. **Struttura**
   - Vista personalizzata
   - Controller dedicato
   - Configurazione routes

2. **Personalizzazione**
   - Layout specifico
   - Messaggi personalizzati
   - Stili dedicati


### `errors/class-loading-issues.md` — Errori di Caricamento Classi


# Errori di Caricamento Classi

## Problema: Riferimenti a Classi Rinominate

### Sintomo
```
include(...PageContentResource.php): Failed to open stream: No such file or directory
```

### Cause Comuni
1. **Service Provider non aggiornato**
   - Registrazione di vecchi nomi di classe
   - Riferimenti hardcoded a classi rinominate
   - Configurazioni non aggiornate

2. **Cache di Composer**
   - Class map non aggiornata
   - Autoloader che cerca vecchi percorsi
   - Cache che mantiene vecchi riferimenti

### `errors/event-detail-no-event-found-data-merge-gap.md` — Event Detail mostra "Nessun evento trovato" - data merge gap


# Event Detail mostra "Nessun evento trovato" - data merge gap

## Sintomo

Su `/it/events/{slug}` il link dal listing apre il dettaglio ma la pagina mostra "Nessun evento trovato".

## Root cause

Nel template CMS page i blocchi erano renderizzati cosi:

`@include($block->view, $block->data)`

In questo modo i dati globali della route (`container0`, `slug0`, `data`) non venivano passati ai blocchi.

Per `events/detail.blade.php` significa:
- `slug0` vuoto
- nessun `item/event` disponibile
- nessuna query `Event::where('slug', ... )`
- fallback UI: "Nessun evento trovato"

### `errors/header-null-data-error.md` — Errore: Attempt to read property "data" on null nel Header


# Errore: Attempt to read property "data" on null nel Header

## Descrizione del Problema

**Errore**: `ErrorException: Attempt to read property "data" on null`
**File**: `Themes/Sixteen/resources/views/components/sections/header.blade.php:142`
**Causa**: Tentativo di accedere alla proprietà `data` su un oggetto `$nav1` null

## Analisi della Causa

Il problema si verifica quando:

1. Il componente `x-section` viene chiamato con slug "header"
2. Non esiste una sezione con slug "header" nel database
3. Il metodo `getBlocksBySlug('header')` restituisce un array vuoto
4. `Arr::first($blocks, fn($item) => $item->slug == 'nav1')` restituisce `null`
5. Il codice tenta di accedere a `$nav1->data['items']` su un oggetto null

## Soluzione Implementata

### `errors/livewire-property-event-not-found.md` — Livewire Property `$event` Not Found (container0.view)


# Livewire Property `$event` Not Found (container0.view)

## Sintomo

Errore su route dinamica `/it/events/{slug}`:

- `Livewire\Exceptions\PropertyNotFoundException`
- `Property [$event] not found on component: [container0.view]`

## Causa

`x-page` renderizza i blocchi CMS con `@include($block->view, $block->data)`.

Se il block file incluso usa stato/metodi Livewire (`$this->event`, `wire:click`, `wire:model`) senza essere montato esplicitamente come componente Livewire, `$this` punta al parent (`container0.view`) e la property non esiste.

## Regola

- Block inclusi via `@include` devono restare **plain Blade**.
- Se serve stato reattivo:

### `errors/pub-theme-view-not-found.md` — Errore: View pub_theme::components.sections.footer not found


# Errore: View pub_theme::components.sections.footer not found

## 🚨 Problema

L'errore `View pub_theme::components.sections.footer not found` si verifica quando il componente `Section` del modulo CMS cerca di renderizzare una view del tema pubblico ma non riesce a trovarla.

## 🔍 Causa

Il problema si verifica nel file `Modules/Cms/app/View/Components/Section.php` alla riga 65, quando il componente cerca di renderizzare la view:

```php
public function render(): ViewContract
{
    $view='pub_theme::components.sections.'.$this->slug;
    if($this->tpl){
        $view.='.'.$this->tpl;
    }
    if(!view()->exists($view)){
        throw new \Exception('View '.$view.' not found'); // ← Errore qui

### `errors/pub_theme-view-not-found.md` — Errore: View pub_theme::components.sections.footer not found


# Errore: View pub_theme::components.sections.footer not found

## 🚨 Problema

L'errore `View pub_theme::components.sections.footer not found` si verifica quando il componente `Section` del modulo CMS cerca di renderizzare una view del tema pubblico ma non riesce a trovarla.

## 🔍 Causa

Il problema si verifica nel file `Modules/Cms/app/View/Components/Section.php` alla riga 65, quando il componente cerca di renderizzare la view:

```php
public function render(): ViewContract
{
    $view='pub_theme::components.sections.'.$this->slug;
    if($this->tpl){
        $view.='.'.$this->tpl;
    }
    if(!view()->exists($view)){
        throw new \Exception('View '.$view.' not found'); // ← Errore qui

### `factory-coverage-report.md` — Factory Coverage Report - CMS Module


# Factory Coverage Report - CMS Module

## 📊 Status Report
**Module:** CMS

## ✅ Factory Coverage Complete

### Models with Factories:
- **Menu** - ✅ `MenuFactory.php` (existing)
- **Module** - ✅ `ModuleFactory.php` (existing)
- **Page** - ✅ `PageFactory.php` (existing)
- **PageContent** - ✅ `PageContentFactory.php` (existing)
- **Section** - ✅ `SectionFactory.php` (existing)
- **Conf** - ✅ `ConfFactory.php` (newly created)

### New Factory Details:

#### ConfFactory
- **Location:** `Modules/Cms/database/factories/ConfFactory.php`

### `filament/class-extension-rules.md` — Filament Class Extension Rules


# Filament Class Extension Rules

## Base Class Extension Rules

### Always Extend XotBase Classes

| Standard Filament Class | XotBase Class to Extend |
|-------------------------|--------------------------|
| `Filament\Resources\Pages\CreateRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord` |
| `Filament\Resources\Pages\EditRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord` |
| `Filament\Resources\Pages\ListRecords` | `Modules\Xot\Filament\Resources\Pages\XotBaseListRecords` |
| `Filament\Resources\Pages\Page` | `Modules\Xot\Filament\Resources\Pages\XotBasePage` |

## Resource Rules

### Do Not Override These Methods in XotBaseResource

Classes extending `XotBaseResource` should NOT implement these methods as they are already provided by the base class:

### `filament/componenti-blade.md` — Componenti Blade di Filament


# Componenti Blade di Filament

## Introduzione

In il progetto, utilizziamo i componenti Blade di Filament PHP come standard per la costruzione dell'interfaccia utente. Questo approccio garantisce:

1. **Consistenza**: I componenti Filament seguono un design system coerente
2. **Manutenibilità**: I componenti sono ben documentati e mantenuti dalla comunità
3. **Accessibilità**: I componenti sono progettati seguendo le best practice di accessibilità
4. **Performance**: I componenti sono ottimizzati per le performance

## Perché preferire i componenti Filament

### Esempio da evitare ❌

```blade
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>

### `filament-5x-compatibility.md` — Compatibilità Filament 5.x - Modulo Cms


# Compatibilità Filament 5.x - Modulo Cms

**Status**: ✅ ATTIVO  
**Versione Filament**: ^5.0 (versione corrente del progetto)  
**Regola**: I nomi dei file .md sono in minuscolo con trattino; un solo file per la compatibilità Filament (5.x).

## Panoramica

Questo progetto usa **Filament 5.x** come framework per l'interfaccia di amministrazione. Tutti i moduli devono essere compatibili con Filament 5.x e seguire i pattern definiti in questa documentazione.

## Requisiti di Sistema

- Laravel 11.28+
- PHP 8.2+
- Livewire v4
- Node.js 18+
- Tailwind CSS v4.1+

## Differenze Principali da Filament 4.x

### `filament-architecture-principles.md` — Applicazione dei Principi di Architettura Filament ai Moduli


# Applicazione dei Principi di Architettura Filament ai Moduli

## Introduzione

Dopo aver studiato il pacchetto `filament-spatie-laravel-database-mail-templates`, possiamo applicare i suoi principi architetturali ad altri moduli del progetto LaravelPizza. Questo documento illustra come estendere questi concetti ai moduli Cms, User e altri.

## Modulo Cms - Sistema di Gestione Contenuti

### Applicazione del Pattern Plugin

Come nel pacchetto studiato, possiamo implementare un'architettura plugin per il modulo Cms:

```php
<?php

namespace Modules\Cms\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;

### `filament-blocks-system.md` — Sistema Filament Blocks - Modulo CMS


# Sistema Filament Blocks - Modulo CMS

## Panoramica
Il modulo CMS implementa un sistema avanzato di gestione contenuti basato su Filament Builder Blocks, che permette la creazione dinamica di pagine web attraverso un'interfaccia amministrativa intuitiva.

## Architettura del Sistema

### 1. PageResource
**File**: `Modules/Cms/app/Filament/Resources/PageResource.php`

**Caratteristiche**:
- Estende `LangBaseResource` per supporto multilingua
- Utilizza `PageContentBuilder` per i blocchi di contenuto
- Gestisce tre sezioni principali: Content, Sidebar, Footer

### 2. PageContentBuilder
**File**: `Modules/Cms/app/Filament/Fields/PageContentBuilder.php`

**Funzionalità**:

### `filament-components_1.md` — Utilizzo dei Componenti Filament in il progetto


# Utilizzo dei Componenti Filament in il progetto
> **Collegamenti correlati**
> - [FILAMENT_COMPONENTS.md tema One](../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

# Utilizzo dei Componenti Filament 

## Regola Fondamentale

In il progetto, **privilegiare sempre i componenti Blade nativi di Filament** rispetto a componenti UI personalizzati.

> ⚠️ **Collegamenti alla documentazione correlata**:
> - [Indice generale dei collegamenti](../../../../docs/collegamenti-documentazione.md)
> - [Documentazione principale](../../../../docs/rules/filament-components.md)
> - [Documentazione nel tema](../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

## Motivazione

1. **Coerenza UI/UX**: I componenti Filament garantiscono uniformità visiva tra l'area pubblica e l'area amministrativa
2. **Manu

### `filament-form-sopra-tabella.md` — Aggiungere un Form Sopra una Tabella in Filament


# Aggiungere un Form Sopra una Tabella in Filament

Questa guida illustra come implementare un form di creazione direttamente sopra una tabella di risorse in Filament, migliorando l'esperienza utente eliminando la necessità di navigare a una pagina separata per creare nuovi record.

## Indice
1. [Panoramica](#panoramica)
2. [Implementazione del Widget](#implementazione-del-widget)
3. [Creazione della Vista Blade](#creazione-della-vista-blade)
4. [Integrazione con la Pagina di Lista](#integrazione-con-la-pagina-di-lista)
5. [Comunicazione tra Componenti](#comunicazione-tra-componenti)
6. [Personalizzazioni Avanzate](#personalizzazioni-avanzate)
7. [Best Practices](#best-practices)

## Panoramica

In Filament, possiamo aggiungere un form di creazione sopra una tabella utilizzando un widget 

### `filament-forms.md` — Utilizzo dei Widget Filament per i Form


# Utilizzo dei Widget Filament per i Form

> **Canon 2026-07-24 (Filament 5):** package `filament/schemas` **v5.7.3** verificato. API = `HasSchemas` + metodo schema/`form(Schema)` + `$this->form->getState()` per submit. Non `Form $form` / `->schema()` negli esempi legacy sotto. FO form = `XotBaseSchemaWidget`; FO infolist = `XotBaseInfolistWidget` (`{{ $this->infolist }}`). Blade wrapper = `<form wire:submit>` (non `x-filament-schemas::form`). Gate: `php artisan view:cache`. SSoT: [schema](../../../../docs/wiki/concepts/filament-v5-schema-in-blade.md) · [form](../../../../docs/wiki/concepts/filament-v5-form-in-blade.md) · [Xot pattern](../Xot/docs/xotbase-schemawidget-pattern.md).

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Form](#architettura-dei-form)
- [Vantaggi dei 

### `filament-integration.md` — Integrazione con Filament V3


# Integrazione con Filament V3

## Componenti Filament nel CMS

### 1. Componenti Base
- Utilizzare `x-filament::button` con `tag="a"` per i link
- Utilizzare `x-filament::button` per i pulsanti
- Utilizzare `x-filament::icon-button` per i pulsanti con icone
- Utilizzare `x-filament::modal` per le finestre modali

### 2. Esempi di Utilizzo

#### Link
```php
<x-filament::button
    :href="$url"
    :target="$target"
    :class="$class"
    tag="a"

### `filament-nesting-opportunities.md` — Filament 5.x Nested Resources - Opportunità di Applicazione


# Filament 5.x Nested Resources - Opportunità di Applicazione

**Data Analisi**: [DATE]  
**Versione Filament**: 5.x  
**Documentazione Upstream**: https://filamentphp.com/docs/5.x/resources/nesting

## Scopo del Documento

Questo documento identifica dove e perché applicare il nesting nativo di Filament 5.x nel modulo Cms per gestire strutture gerarchiche (Menu, Page, Section, Block).

## Panoramica Filament 5.x Nesting

### Cos'è il Nesting

Il nesting in Filament 5.x permette di creare risorse figlie con pagine complete invece di essere gestite solo tramite modal nei relation managers.

**Vantaggi per CMS**:
- **Gerarchia Chiara**: Riflette strutture ad albero (Menu, Page)
- **Navigazione Logica**: URL che seguono la gerarchia contenuti

### `filament-personalizzazioni-avanzate.md` — Personalizzazioni Avanzate di Filament in il progetto


# Personalizzazioni Avanzate di Filament in il progetto

Questa guida illustra le tecniche avanzate per personalizzare Filament all'interno del framework il progetto, con particolare attenzione alle funzionalità che migliorano l'esperienza utente e la manutenibilità del codice.

## Indice
1. [Personalizzazione della Navigazione](#personalizzazione-della-navigazione)
2. [Gestione delle Relazioni](#gestione-delle-relazioni)
3. [Stili Condizionali](#stili-condizionali)
4. [Ottimizzazione del Codice](#ottimizzazione-del-codice)
5. [Breadcrumbs](#breadcrumbs)
6. [Menu Utente](#menu-utente)
7. [Best Practices in il progetto](#best-practices-in-<nome progetto>)

## Personalizzazione della Navigazione

### Gruppi di Navigazione

I gruppi di navigazione consentono di organizzare le risorse in cate

### `filament-plugin-pattern-analysis.md` — Filament Plugin Pattern Analysis - Cms Module


# Filament Plugin Pattern Analysis - Cms Module

**Modulo**: Cms  
**Status**: 📝 **ANALISI COMPLETATA**

---

title: "filament plugin pattern analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament plugin pattern analysis"
issues: []
discussions: []
## 📊 Executive Summary

Analisi del pattern **Filament Plugin** applicato al repository `filament-spatie-laravel-database-mail-templates` e ipotesi di applicazione al modulo Cms.


### `filament-resourcelines.md` — filament-resourcelines


See canonical documentation: ../../../Themes/docs/shared-components/filament-resource-guidelines.md

### `filament-resources/attachment-resource.md` — Attachment Resource


# Attachment Resource

This document outlines the Filament resource implementation for the `Attachment` model in the CMS module.

## Resource Structure

```plaintext
app/Filament/Resources/
├── AttachmentResource/
│   ├── Pages/
│   │   ├── CreateAttachment.php
│   │   ├── EditAttachment.php
│   │   └── ListAttachments.php
│   └── AttachmentResource.php
```

## Features

- **List View**: Displays attachments in a table with columns for title, slug, and file preview

### `filament-resources.md` — Filament Resources nel CMS


# Filament Resources nel CMS

## Struttura Directory
```
laravel/
└── Modules/
    └── Cms/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Namespace Requirements
```php
namespace Modules\Cms\Filament\Resources; // CORRETTO
// namespace Modules\Cms\App\Filament\Resources; // ERRATO
```


### `filament-widget-registrazione.md` — Implementazione del Widget di Registrazione con Filament


# Implementazione del Widget di Registrazione con Filament

## Indice
1. [Introduzione](#introduzione)
2. [Vantaggi dell'Utilizzo di Widget Filament](#vantaggi-dellutilizzo-di-widget-filament)
3. [Struttura del Widget](#struttura-del-widget)
4. [Implementazione](#implementazione)
5. [Integrazione con Folio](#integrazione-con-folio)
6. [Best Practices](#best-practices)
7. [Esempi di Codice](#esempi-di-codice)

## Introduzione

Questo documento descrive come implementare un widget di registrazione utilizzando Filament nel progetto il progetto. L'approccio basato su widget offre numerosi vantaggi in termini di riutilizzabilità, manutenibilità e coerenza con il resto dell'applicazione.

## Vantaggi dell'Utilizzo di Widget Filament

L'utilizzo di widget Filament per la registrazione offre dive

### `filament-widgets-in-blade.md` — Utilizzo dei Widget Filament nelle Viste Blade in il progetto


# Utilizzo dei Widget Filament nelle Viste Blade in il progetto

## Introduzione

Filament permette di utilizzare i suoi potenti widget non solo all'interno del pannello di amministrazione, ma anche in qualsiasi vista Blade dell'applicazione. Questo documento descrive le best practices per l'implementazione di widget Filament nelle viste Blade di il progetto.

## Architettura Corretta

### 1. Struttura dei Widget

I widget Filament devono essere posizionati nella struttura corretta del modulo:

```
/laravel/Modules/NomeModulo/app/Filament/Widgets/MioWidget.php
```

Con il namespace corrispondente:

```php

### `filament.md` — Filament nel Modulo CMS


# Filament nel Modulo CMS

**Versione**: il progetto usa Filament 5.x. Compatibilità e riferimenti: [filament-5x-compatibility.md](../wiki/reference/raccolta-interfaccia-parte-a.md#filament-5x-compatibility-cacb8a85f4).

## Risorse (Resources)

Tutte le risorse Filament nel modulo CMS devono seguire queste convenzioni:

### Requisiti

1. **Estendere XotBaseResource**
   - Tutte le risorse devono estendere `Modules\Xot\Filament\Resources\XotBaseResource`

2. **Struttura Directory**
   - Le risorse devono essere collocate in `app/Filament/Resources`
   - Le pagine delle risorse devono essere in `app/Filament/Resources/{ResourceName}/Pages`

3. **Metodo getFormSchema**
   - Deve restituire un array associativo con chiavi stringa

### `filament_4x_compatibility.md` — Compatibilità Filament 4.x - Modulo Cms


# Compatibilità Filament 4.x - Modulo Cms

**Status**: ✅ COMPLETATO  
**Versione Filament**: 4.0.17  

## 🔧 Correzioni Implementate

### 1. SectionPreview Component
**Problema**: Parametro `$name` non contravariante con classe padre  
**Soluzione**: Utilizzato `parent::make($name)` per delegare alla classe padre

```php
public static function make(string|null $name = null): static
{
    return parent::make($name);
}
```

### 2. Dashboard Page

### `filament_5x_compatibility.md` — Compatibilità Filament 4.x - Modulo Cms


# Compatibilità Filament 4.x - Modulo Cms

**Data**: 2025-01-27  
**Status**: ✅ COMPLETATO  
**Versione Filament**: 4.0.17  

## 🔧 Correzioni Implementate

### 1. SectionPreview Component
**Problema**: Parametro `$name` non contravariante con classe padre  
**Soluzione**: Utilizzato `parent::make($name)` per delegare alla classe padre

```php
public static function make(string|null $name = null): static
{
    return parent::make($name);
}
```


### `filament_blade_components.md` — filament_blade_components


See canonical documentation: ../../../Themes/docs/shared-components/filament-blade-components.md

### `filament_components.md` — filament_components


See canonical documentation: ../../../Themes/docs/shared-components/filament-components.md

### `filament_form_sopra_tabella.md` — filament_form_sopra_tabella


See canonical documentation: ../../../Themes/docs/shared-components/filament-form-sopra-tabella.md

### `filament_forms.md` — Utilizzo dei Widget Filament per i Form


# Utilizzo dei Widget Filament per i Form

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Form](#architettura-dei-form)
- [Vantaggi dei Widget Filament](#vantaggi-dei-widget-filament)
- [Implementazione](#implementazione)
- [Best Practices](#best-practices)
- [Esempi Pratici](#esempi-pratici)
- [Estensione e Personalizzazione](#estensione-e-personalizzazione)

## Introduzione

Questo modulo utilizza esclusivamente i widget Filament per la creazione e gestione dei form. Questa scelta architetturale offre numerosi vantaggi in termini di consistenza, manutenibilità e velocità di sviluppo. Questo documento spiega in dettaglio perché è stata adottata questa strategia e come implementarla correttamente.

## Architettura dei Form

L'architettura dei form nel sistema è basata su Fi

### `filament_integration.md` — filament_integration


See canonical documentation: ../../../Themes/docs/shared-components/filament-integration-Modules.md

### `filament_personalizzazioni_avanzate.md` — filament_personalizzazioni_avanzate


See canonical documentation: ../../../Themes/docs/shared-components/filament-personalizzazioni-avanzate.md

### `filament_resources.md` — filament_resources


See canonical documentation: ../../../Themes/docs/shared-components/filament-resources.md

### `filament_widget_registrazione.md` — filament_widget_registrazione


See canonical documentation: ../../../Themes/docs/shared-components/filament-widget-registrazione.md

### `filament_widgets_in_blade.md` — filament_widgets_in_blade


See canonical documentation: ../../../Themes/docs/shared-components/filament-widgets-in-blade.md

### `file-naming-rules.md` — file-naming-rules


See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md

### `file-structure-cleanup.md` — Cms Module File Structure Cleanup


# Cms Module File Structure Cleanup

## Problem Identified

The Cms module has ambiguous class resolution warnings due to duplicate database file locations.

## Current State

### Duplicate Locations

```
❌ WRONG - Mixed file structure
Modules/Cms/
├── database/                    # ✅ HAS FILES
│   ├── factories/
│   │   ├── PageFactory.php
│   │   ├── ConfFactory.php
│   │   └── ...
│   └── seeders/

### `first-blog-post.md` — This is my _very first_ blog post, and it's a brilliant one!

 
## This is my _very first_ blog post, and it's a brilliant one!

### `first_blog_post.md` — This is my _very first_ blog post, and it's a brilliant one!

 
## This is my _very first_ blog post, and it's a brilliant one!

### `folder-structure.md` — Struttura delle Cartelle Coinvolte nel CmsServiceProvider


# Struttura delle Cartelle Coinvolte nel CmsServiceProvider

**Obiettivo**: Documentare le directory e i file chiave utilizzati da `CmsServiceProvider` per la gestione della localizzazione e del tema pubblicazione, applicando principi di Clean Code (Single Responsibility, nomi chiari, Feature Folder Pattern).

## 1. Root Configuration
- **.env**: definisce `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE`.
- **config/app.php**: imposta `'locale'`, `'fallback_locale'`, `'faker_locale'` in base a `.env`.
- **config/laravellocalization.php**: elenca `supportedLocales`, `useAcceptLanguageHeader`, `hideDefaultLocaleInURL`, `localesOrder`, ecc.

## 2. Modulo Cms
- **Modules/Cms/app/Providers/CmsServiceProvider.php**:
  - Verifica e sincronizza la lingua predefinita con `supportedLocales`.

### `folder_structure.md` — folder_structure


See canonical documentation: ../../../Themes/docs/shared-components/folder-structure.md

### `folio/routing-system.md` — Sistema di Routing con Laravel Folio


# Sistema di Routing con Laravel Folio

## Introduzione

Questo documento descrive l'implementazione del sistema di routing basato su Laravel Folio nel progetto, con particolare attenzione all'integrazione con il sistema di localizzazione.

## Architettura del Sistema

Laravel Folio è un sistema di routing basato su file che permette di definire le rotte direttamente attraverso la struttura delle cartelle e dei file, senza la necessità di definire esplicitamente le rotte in un file `routes.php`.

### Struttura delle Cartelle

```
Themes/
  ├── ThemeName/
      ├── resources/
          ├── views/
              ├── pages/
                  ├── index.blade.php          # Rotta: /

### `folio-localization-architecture.md` — Folio + Laravel Localization Architecture


# Folio + Laravel Localization Architecture

## Overview

LaravelPizza.com uses Laravel Folio for file-based routing and Laravel Localization for multilingual support. Due to incompatibility between Laravel Localization's middleware system and Folio's routing architecture, we use a custom solution.

## Architecture

Questa architettura deve restare coerente con le primitive ufficiali di Laravel Folio:

- mount via `Folio::path(...)->uri(...)`
- middleware assegnati sul mount o nella page
- route parameters espressi dal filename
- named route opzionali via `name()`
- render hook via `render()` solo quando necessario

### Custom Middleware: SetFolioLocale

**Location**: `laravel/Modules/Cms/app/Http/Middleware/SetFolioLocale.php`

### `folio-pages.md` — Struttura delle Pagine con Laravel Folio nel Tema One


# Struttura delle Pagine con Laravel Folio nel Tema One

Questo documento descrive come sono organizzate e gestite le pagine utilizzando Laravel Folio nel tema One del progetto il progetto.

## Indice
1. [Introduzione](#introduzione)
2. [Struttura delle Directory](#struttura-delle-directory)
3. [Nomenclatura dei File](#nomenclatura-dei-file)
4. [Pagine Dinamiche](#pagine-dinamiche)
5. [Integrazione con il CMS](#integrazione-con-il-cms)
6. [Localizzazione](#localizzazione)
7. [Best Practices](#best-practices)
6. [Best Practices](#best-practices)

## Introduzione

Laravel Folio è una libreria di Laravel che permette di creare pagine basate su file, dove ogni file rappresenta un percorso URL specifico. Il tema One utilizza Laravel Folio per gestire le pagine frontend in modo semplice ed effi

### `folio-runtime-governance.md` — Folio Runtime Governance


# Folio Runtime Governance

## Contesto

Nel progetto il frontoffice tema viene servito da `laravel/folio` e il modulo `Cms` partecipa al runtime con middleware come `SetFolioLocale` e `PageSlugMiddleware`.

## Regola

Prima di modificare una pagina pubblica servita da Folio bisogna verificare:

- mount path registrato **solo** in `Modules\Cms\Providers\FolioVoltServiceProvider` (mai `App\Providers\FolioServiceProvider`; SSoT: [bmad/folio-volt-sole-owner.md](./bmad/folio-volt-sole-owner.md));
- middleware mount-level (`SetFolioLocale`);
- middleware inline dichiarati nel file pagina (`middleware(...)`);
- route name dichiarato con `name(...)`;
- dati wildcard e loro uso reale nel render/mount.

## Implicazione

Molti bug apparentemente “di Blade” o “di CMS” in realta' nascono dal runtime 

### `folio-volt-best-practices.md` — Laravel Folio + Volt - Best Practices and Patterns Analysis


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
- Volt components 

### `folio_pages.md` — folio_pages


See canonical documentation: ../../../Themes/docs/shared-components/folio-pages.md

### `folio_routing_system.md` — Sistema di Routing e Localizzazione con Laravel Folio + Volt


# Sistema di Routing e Localizzazione con Laravel Folio + Volt

## Risorse Ufficiali
- [Laravel Folio Documentation](https://laravel.com/docs/12.x/folio)
- [Livewire Volt Documentation](https://livewire.laravel.com/docs/volt)
- [Volt Class-based API](https://laravel-news.com/livewire-volt-class-based-api)

## Collegamenti correlati
- [Indice documentazione CMS](/laravel/modules/cms/project_docs/index.md)
- [Gestione Route Folio](/laravel/modules/cms/project_docs/gestione-route-folio.md)
- [Frontoffice Flow](/laravel/modules/cms/project_docs/frontoffice-flow.md)
- [Volt Folio Structure](/laravel/modules/cms/project_docs/volt_folio_structure.md)
- [Documentazione generale progetto](/project_docs/README.md)

## Panoramica

Il modulo CMS utilizza **Laravel Folio** per gestire le rotte del fro

### `footer-blocks.md` — footer-blocks


https://flowbite.com/docs/components/footer/

https://flowbite.com/blocks/marketing/footer/

### `footer-error-resolution-.md` — Footer Error Resolution - [DATE]


# Footer Error Resolution - [DATE]

## Error Fixed
`htmlspecialchars(): Argument #1 ($string) must be of type string, array given`

## Context
The error occurred when accessing the homepage and other pages that render the footer component.

## Root Cause Analysis

### Data Structure (footer.json)
```json
"normative": {
    "title": "Normative & Certificazioni",
    "items": [
        {"label": "D.Lgs 101/2020", "description": "Attuazione della direttiva 2013/59/Euratom..."},
        {"label": "Esperti Qualificati", "description": "Professionisti iscritti negli elenchi..."},
        {"label": "IEC 62353", "description": "Verifiche periodiche di sicurezza elettrica..."}
    ]

### `footer-error-resolution.md` — Storico unito da `footer-error-resolution.md`


See canonical documentation: ../../../Themes/docs/shared-components/footer-error-resolution.md


## Storico unito da `footer-error-resolution.md`

### Footer Error Resolution - [DATE]

## Error Fixed
`htmlspecialchars(): Argument #1 ($string) must be of type string, array given`

## Context
The error occurred when accessing the homepage and other pages that render the footer component.

## Root Cause Analysis

### Data Structure (footer.json)
```json
"normative": {
    "title": "Normative & Certificazioni",

### `footer-target-implementation.md` — Footer Target Implementation - Cms Module


# Footer Target Implementation - Cms Module

**Stato**: ✅ Completato  
**Theme**: Two  
**File**: `Themes/Two/resources/views/components/sections/footer/v1.blade.php`

## 📋 Riepilogo

Il footer è stato implementato per corrispondere **esattamente** al sito target `https://lightseagreen-dogfish-560272.hostingersite.com/`.

### Struttura Implementata
- **4 colonne**: Brand, Normative, Servizi, Contatti
- **Barra inferiore**: Copyright + link legali
- **Background**: Navy `#0D3B66`
- **Colori**: White, Gray, Orange, Green

### Dati JSON
Il footer utilizza i dati da `config/local/techplanner/database/content/sections/footer.json`:
- Brand info

### `frontend-architecture/original.md` — Frontend e Sistema di Componenti


# Frontend e Sistema di Componenti

## Struttura della Homepage

La homepage del sito è costruita utilizzando un sistema di componenti modulare basato su blocchi. La configurazione della homepage si trova in:

```
/var/www/html/<directory progetto>/laravel/config/local/<directory progetto>/database/content/pages/1.json
.../laravel/config/<nome dominio al contrario>/database/content/pages/1.json
```

## Come Funziona

### Configurazione JSON
- Ogni pagina è definita in un file JSON
- I blocchi sono organizzati in `content_blocks`
- Supporto multilingua con chiavi per ogni lingua

### Rendering

### `frontend-architecture/struttura-homepage.md` — Struttura della Homepage


# Struttura della Homepage

La homepage del sito è costruita utilizzando un sistema di componenti modulare basato su blocchi. La configurazione della homepage si trova in:

```
/var/www/html/<directory progetto>/laravel/config/local/<directory progetto>/database/content/pages/1.json
```

### `frontoffice/architecture.md` — Architettura Frontend


# Architettura Frontend

## Panoramica

L'architettura frontend del modulo CMS è progettata per essere modulare, performante e facilmente personalizzabile. Si basa su componenti riutilizzabili e un sistema di theming flessibile.

## Stack Tecnologico

### Core
- Laravel Volt per componenti dinamici
- Laravel Folio per il routing basato su file
- Filament per l'interfaccia amministrativa
- Laraxot per l'estensione delle funzionalità base

### Frontend
- TailwindCSS per lo styling
- Alpine.js per interazioni lato client
- HTMX per richieste AJAX progressive
- Livewire per componenti dinamici

### `frontoffice/auth-blades.md` — Blade di Autenticazione


# Blade di Autenticazione

## Introduzione

Le blade di autenticazione sono componenti essenziali per la gestione degli utenti nel frontoffice. Questa documentazione descrive la struttura e l'implementazione delle blade di autenticazione nel tema.

## Struttura

```
resources/views/pages/auth/
├── login.blade.php
├── register.blade.php
├── forgot-password.blade.php
├── reset-password.blade.php
└── verify-email.blade.php
```

## Componenti


### `frontoffice/create-theme_1.md` — Creazione di un Tema per il CMS


# Creazione di un Tema per il CMS

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando una combinazione di tecnologie moderne tra cui Tailwind CSS e Vite. Il tema è strutturato come un pacchetto Composer indipendente che può essere facilmente installato e configurato.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+

## Passo 1: Struttura del Tema

Un tema è organizzato come un pacchetto Composer con la seguente struttura:

```

### `frontoffice/filament-auth.md` — Integrazione Filament con Form di Autenticazione


# Integrazione Filament con Form di Autenticazione

## Introduzione

Questa documentazione descrive come implementare correttamente i form di autenticazione utilizzando widget Filament nel frontoffice del CMS. L'approccio prevede l'utilizzo di widget per garantire maggiore flessibilità, performance e integrazione con il layout esistente.

⚠️ **IMPORTANTE**:
1. Non estendere mai direttamente le classi di Filament. Utilizzare sempre le classi base di Xot con prefisso `XotBase`.
2. Non utilizzare mai `->label()` nei form. Le traduzioni vengono gestite automaticamente dal `LangServiceProvider`.

Per una analisi dettagliata delle ragioni di questa scelta architetturale, consultare il documento [Widget vs Page per l'Autenticazione](../wiki/reference/raccolta-interfaccia-parte-b.md#widget-vs-page-auth-ad85e369bb).

## Struttura

```
Modules/
└── User/


### `frontoffice/frameworks.md` — Framework Frontend


# Framework Frontend

## Introduzione

Il modulo CMS supporta l'integrazione con i principali framework frontend moderni. Questa sezione descrive come configurare e utilizzare Vue.js, React, Inertia.js e Livewire nel contesto del CMS.

## Vue.js

### Installazione
```bash
npm install vue@next @vitejs/plugin-vue
```

### Configurazione Vite
```javascript
// vite.config.js
import vue from '@vitejs/plugin-vue';

export default defineConfig({

### `frontoffice/homepage.md` — Homepage Architecture & Management


# Homepage Architecture & Management

## Contratto corrente TwentyOne

La homepage frontoffice del tema TwentyOne deve restare un entrypoint minimale.

Struttura canonica:

- x-layouts.app
- @volt('home')
- x-page side="content" slug="home"

Motivo:

- la route Blade non deve contenere landing hardcoded;
- il tema deve restare agnostico e riusabile;
- il contenuto deve vivere nei blocchi CMS e nei JSON della pagina;
- il backoffice deve poter configurare i blocchi tramite Builder di Filament.


### `frontoffice/internationalization.md` — Internazionalizzazione


# Internazionalizzazione

## Introduzione

Il modulo CMS supporta la gestione multilingua attraverso l'integrazione con il sistema di traduzioni di Laravel e plugin specifici per Vite. Questa sezione descrive come configurare e utilizzare le traduzioni nel contesto del CMS.

## Traduzioni con Vite

### Installazione
```bash
npm install vite-plugin-laravel-translations
```

### Configurazione Vite
```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import translations from 'vite-plugin-laravel-translations';

### `frontoffice/my-custom-rule.md` — my-custom-rule



### `frontoffice/performance.md` — Performance e Ottimizzazione


# Performance e Ottimizzazione

## Introduzione

Il modulo CMS include diverse funzionalità per ottimizzare le performance del frontend. Questa sezione descrive le best practices e le tecniche per migliorare la velocità e l'efficienza del sito.

## Ottimizzazione degli Asset

### Code Splitting
```javascript
// vite.config.js
export default defineConfig({
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor': ['vue', 'react'],
                    'utils': ['./src/utils'],
                }

### `frontoffice/routing.md` — Routing e Pagine nel Modulo CMS


# Routing e Pagine nel Modulo CMS

## Indice
1. [Introduzione](#introduzione)
2. [Architettura Folio + Volt + Filament](#architettura-folio--volt--filament)
3. [Struttura delle Pagine](#struttura-delle-pagine)
4. [Integrazione con il CMS](#integrazione-con-il-cms)
5. [Localizzazione](#localizzazione)
6. [Best Practices](#best-practices)
7. [Troubleshooting](#troubleshooting)
8. [Collegamenti Bidirezionali](#collegamenti-bidirezionali)

## Introduzione

Il modulo CMS di il progetto utilizza Laravel Folio per il routing basato su file, Volt per la gestione dello stato e Filament per i form complessi. Questo approccio garantisce una separazione chiara delle responsabilità e una maggiore manutenibilità del codice.

> **IMPORTANTE**: In il progetto, non definire rotte frontend in `routes/web.p

### `frontoffice/security.md` — Sicurezza Frontend


# Sicurezza Frontend

## Introduzione

Questa sezione descrive le best practices e le tecniche per garantire la sicurezza del frontend del CMS.

## Protezione CSRF

### Configurazione Laravel
```php
// config/csrf.php
return [
    'except' => [
        'stripe/*',
        'http://example.com/foo/bar',
    ],
];
```


### `frontoffice/testing.md` — Testing Frontend


# Testing Frontend

## Introduzione

Questa sezione descrive le strategie e gli strumenti per il testing del frontend del CMS.

## Test Unitari

### Jest con Vue
```javascript
// tests/unit/ExampleComponent.spec.js
import { mount } from '@vue/test-utils'
import ExampleComponent from '@/components/ExampleComponent.vue'

describe('ExampleComponent', () => {
    it('renders correctly', () => {
        const wrapper = mount(ExampleComponent, {
            props: {
                title: 'Test Title'

### `frontoffice/themes.md` — Gestione Temi - Linee Guida e Riflessioni


# Gestione Temi - Linee Guida e Riflessioni

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Introduzione

Questa sezione descrive come gestire, compilare e pubblicare i temi del CMS, con particolare attenzione al tema One.

## Verifica Tema Attivo

### Configurazione Corretta
```php
// config/localhost/xra.php
return [
    'pub_theme' => 'One', // Tema attualmente in uso

### `frontoffice/troubleshooting.md` — Troubleshooting


# Troubleshooting

## Introduzione

Questa sezione descrive i problemi più comuni che possono verificarsi durante lo sviluppo e la manutenzione del frontend del CMS, insieme alle relative soluzioni.

## Errori Comuni

### 1. Vite Manifest Non Trovato

#### Sintomi
- Errore "Vite manifest not found" in produzione
- Asset non caricati correttamente
- Pagine bianche o stili mancanti

#### Soluzioni
1. Verificare la configurazione di Vite
```javascript
// vite.config.js

### `frontoffice/ui-frameworks.md` — UI Framework


# UI Framework

## Introduzione

Il modulo CMS supporta l'integrazione con i principali framework UI moderni. Questa sezione descrive come configurare e utilizzare Tailwind CSS, Flowbite e shadcn/ui nel contesto del CMS.

## Tailwind CSS

### Installazione
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

### Configurazione
```javascript
// tailwind.config.js
module.exports = {
    content: [

### `frontoffice/vite.md` — Asset Bundling con Vite


# Asset Bundling con Vite

## Introduzione

Vite è un moderno strumento di bundling frontend che fornisce un ambiente di sviluppo estremamente veloce e bundle il codice per la produzione. Laravel integra perfettamente Vite attraverso un plugin ufficiale e una direttiva Blade per caricare gli asset sia in sviluppo che in produzione.

## Installazione e Configurazione

### Prerequisiti
- Node.js (16+)
- NPM

### Installazione Base
```bash
npm install --save-dev vite laravel-vite-plugin
```

### Configurazione di Vite
```javascript

### `frontoffice/widget-vs-page-auth.md` — Widget vs Page per l'Autenticazione


# Widget vs Page per l'Autenticazione

## Introduzione

Questo documento analizza le ragioni per cui, nel contesto specifico di il progetto, è preferibile utilizzare un widget Filament invece di una page per i form di autenticazione.

⚠️ **IMPORTANTE**:
1. Tutte le implementazioni devono estendere le classi base di Xot con prefisso `XotBase`, mai direttamente le classi di Filament.
2. Non utilizzare mai `->label()` nei form. Le traduzioni vengono gestite automaticamente dal `LangServiceProvider`.

## Analisi del Contesto

### Caratteristiche del Sistema
- Sistema multi-tenant
- Frontend personalizzato
- Necessità di integrazione fluida con il layout esistente
- Gestione centralizzata delle traduzioni tramite `LangServiceProvider`
- Performance critica per le operazioni di autenticazione
-

### `frontoffice-flow.md` — Flusso Frontoffice <main module>


# Flusso Frontoffice <main module>

## Indice
1. [Introduzione](#introduzione)
2. [Struttura delle Route](#struttura-delle-route)
3. [Layout e Componenti](#layout-e-componenti)
4. [Gestione dei Contenuti](#gestione-dei-contenuti)
5. [Integrazione dei Moduli](#integrazione-dei-moduli)
6. [Best Practices](#best-practices)

## Introduzione

Questo documento descrive il flusso completo del frontoffice di <main module>, dalla gestione delle route alla renderizzazione dei componenti.

## Struttura delle Route

### Gestione delle Lingue
- La route base `/` reindirizza a `/{locale}` (es. `/it`)
- Il locale viene gestito da Laravel Folio

### `frontoffice.md` — Documentazione Frontoffice


# Documentazione Frontoffice

## Introduzione

Questo documento descrive l'architettura e l'implementazione del frontoffice del progetto. Il frontoffice è l'interfaccia pubblica attraverso cui le gestanti possono accedere alle informazioni sul programma di <slogan>, verificare la propria idoneità, prenotare appuntamenti e monitorare il proprio percorso di cura.

## Architettura Generale

Il frontoffice è basato su un'architettura moderna che utilizza:

1. **Laravel Folio**: Per il routing basato su file
2. **Laravel Volt**: Per componenti interattivi con sintassi semplificata
3. **Livewire**: Per componenti interattivi più complessi
4. **Alpine.js**: Per interazioni JavaScript leggere e reattive
5. **Tailwind CSS**: Per lo styling e la creazione di un'interfaccia moderna e accessibile

Qu

### `frontoffice_flow.md` — frontoffice_flow


See canonical documentation: ../../../Themes/docs/shared-components/frontoffice-flow.md

### `gestione-homepage.md` — Gestione della Homepage in il progetto


# Gestione della Homepage in il progetto

Questo documento fornisce una panoramica generale della gestione della homepage in il progetto. Per i dettagli tecnici dell'implementazione, consultare la [documentazione tecnica nel modulo CMS](../laravel/modules/cms/project_docs/homepage.md).

## Panoramica

La homepage di il progetto è il punto di ingresso principale per gli utenti del portale. È progettata per:

1. Fornire informazioni chiare sui servizi offerti
2. Facilitare l'accesso ai servizi per le pazienti vulnerabili in stato di gravidanza
3. Presentare statistiche e informazioni sul progetto

## Struttura dei File

La homepage di il progetto è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   /var/www/html/<directory progetto>/laravel/config/l

### `gestione-route-folio.md` — Gestione delle Route con Laravel Folio in il progetto


# Gestione delle Route con Laravel Folio in il progetto

## Indice
1. [Introduzione](#introduzione)
2. [Named Routes in Laravel Folio](#named-routes-in-laravel-folio)
3. [Vantaggi dell'Uso di Named Routes](#vantaggi-delluso-di-named-routes)
4. [Implementazione in il progetto](#implementazione-in-<nome progetto>)
5. [Esempi Pratici](#esempi-pratici)
6. [Errori Comuni e Best Practices](#errori-comuni-e-best-practices)

## Introduzione

Questo documento descrive come vengono gestite le route in il progetto utilizzando Laravel Folio, con particolare attenzione all'uso delle named routes e alla funzione `route()` per generare URL.

## Named Routes in Laravel Folio

Laravel Folio permette di assegnare nomi alle route direttamente nei file Blade utilizzando la funzione `name()`. Questo è un esem

### `gestione_homepage.md` — gestione_homepage


See canonical documentation: ../../../Themes/docs/shared-components/gestione-homepage.md

### `gestione_route_folio.md` — gestione_route_folio


See canonical documentation: ../../../Themes/docs/shared-components/gestione-route-folio.md

### `getting-started.md` — Getting Started {#getting-started}


# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/project_docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Gi

### `getting_started.md` — getting_started


See canonical documentation: ../../../Themes/docs/shared-components/getting-started.md

### `git-conflict-resolution.md` — Audit collisioni Git committate in bashscripts


# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Cms/docs/wiki/_archive/filament-4x-compatibility.md` | 1 | shorter_tiebreak=1 | `ad4d86c76511` → `81b15ed04b66` |

### `git_conflicts_resolution_impact.md` — Impatto Risoluzione Conflitti Git - Modulo Cms


# Impatto Risoluzione Conflitti Git - Modulo Cms

## Data: 2025-01-06

## Contesto
Il modulo Cms è stato coinvolto indirettamente nella risoluzione di conflitti Git che hanno interessato moduli correlati. Questo documento analizza l'impatto e le implicazioni per il sistema di gestione contenuti.

## Conflitti Risolti (Indiretti)

### 1. Modulo Geo (Correlato)
**Impatto su Cms**:
- ✅ Funzionalità di mappe mantenute
- ✅ Integrazione con indirizzi funzionante
- ✅ Traduzioni coerenti per contenuti geografici

### 2. Tema Two (Correlato)
**Impatto su Cms**:
- ✅ Stati utente funzionanti per moderazione contenuti
- ✅ Badge colorati corretti per stati contenuti

### `gitignore-organization-strategy.md` — Strategia di Organizzazione .gitignore Theme One


# Strategia di Organizzazione .gitignore Theme One

## Panoramica

Il file `.gitignore` del Theme One è stato riorganizzato seguendo una struttura categorizzata e ordinata per migliorare la leggibilità, la manutenzione e l'efficacia nel controllo delle versioni.

## Struttura Categorizzata

### 1. DEPENDENCIES & PACKAGES
File e directory di dipendenze che devono essere esclusi dal controllo versioni:

```gitignore
# PHP Dependencies
vendor/

# Node.js Dependencies
node_modules/
package-lock.json
```

### `gitignore_organization_strategy.md` — gitignore_organization_strategy


See canonical documentation: ../../../Themes/docs/shared-components/gitignore-organization-strategy.md

### `gits-resolution-impact.md` — gits-resolution-impact


See canonical documentation: ../../../Themes/docs/shared-components/git-conflicts-resolution-impact.md

### `glossary.md` — Glossario Tecnico


# Glossario Tecnico

## Elementi Strutturali

### Header
L'header è la sezione iniziale di una pagina web, posizionata sopra il corpo (body). È la prima regione ad essere visualizzata dall'utente e contiene gli elementi distintivi del sito come:
- Logo
- Menu di navigazione
- Elementi grafici
- Motto aziendale

### Footer
Il footer è la sezione finale della pagina web (piè di pagina) posizionata sotto il corpo (body). Contiene tipicamente:
- Dati e informazioni importanti
- Indirizzi e recapiti
- Numero di partita IVA
- Copyright
- Link utili


### `guida-implementation-ux.md` — Guida all'Implementazione UX in il progetto


# Guida all'Implementazione UX in il progetto

Questa guida fornisce indicazioni pratiche su come implementare i principi UX documentati in [Leggi di UX](/docs/07-frontend/leggi-ux.md) nel progetto il progetto. È rivolta agli sviluppatori e ai designer che lavorano sul progetto.

## Indice
1. [Principi Generali](#principi-generali)
2. [Implementazione nei Form](#implementazione-nei-form)
3. [Implementazione nelle Dashboard](#implementazione-nelle-dashboard)
4. [Implementazione nelle Pagine Dettaglio](#implementazione-nelle-pagine-dettaglio)
5. [Checklist UX](#checklist-ux)
6. [Librerie e Componenti](#librerie-e-componenti)

## Principi Generali

### Coerenza Visiva

**Tipografia**:
- Font principale: Inter
- Dimensioni font:

### `guida-implementazione-ux.md` — Guida all'Implementazione UX in il progetto


# Guida all'Implementazione UX in il progetto

Questa guida fornisce indicazioni pratiche su come implementare i principi UX documentati in [Leggi di UX](/project_docs/07-frontend/leggi-ux.md) nel progetto il progetto. È rivolta agli sviluppatori e ai designer che lavorano sul progetto.

## Indice
1. [Principi Generali](#principi-generali)
2. [Implementazione nei Form](#implementazione-nei-form)
3. [Implementazione nelle Dashboard](#implementazione-nelle-dashboard)
4. [Implementazione nelle Pagine Dettaglio](#implementazione-nelle-pagine-dettaglio)
5. [Checklist UX](#checklist-ux)
6. [Librerie e Componenti](#librerie-e-componenti)

## Principi Generali

### Coerenza Visiva

**Tipografia**:
- Font principale: Inter
- Dimensioni font:

### `guida_implementazione_ux.md` — guida_implementazione_ux


See canonical documentation: ../../../Themes/docs/shared-components/guida-implementazione-ux.md

### `homepage-architecture-1.md` — Architettura della Homepage


# Architettura della Homepage

## Indice
- [Introduzione](#introduzione)
- [Struttura del Template](#struttura-del-template)
- [Gestione dei Contenuti](#gestione-dei-contenuti)
- [Flusso di Rendering](#flusso-di-rendering)
- [Componenti Principali](#componenti-principali)
- [Personalizzazione](#personalizzazione)
- [Best Practices](#best-practices)

## Introduzione

La homepage è implementata utilizzando un'architettura modulare che separa la presentazione dai contenuti. Questo documento descrive come il template della homepage (`index.blade.php`) interagisce con il sistema di gestione dei contenuti per visualizzare i blocchi di contenuto definiti nei file JSON.

## Struttura del Template

Il template principale della homepage si trova in:
```

### `homepage-architecture.md` — Architettura della Homepage


# Architettura della Homepage

## Indice
- [Introduzione](#introduzione)
- [Struttura del Template](#struttura-del-template)
- [Gestione dei Contenuti](#gestione-dei-contenuti)
- [Flusso di Rendering](#flusso-di-rendering)
- [Componenti Principali](#componenti-principali)
- [Personalizzazione](#personalizzazione)
- [Best Practices](#best-practices)

## Introduzione

La homepage è implementata utilizzando un'architettura modulare che separa la presentazione dai contenuti. Questo documento descrive come il template della homepage (`index.blade.php`) interagisce con il sistema di gestione dei contenuti per visualizzare i blocchi di contenuto definiti nei file JSON.

## Struttura del Template

Il template principale della homepage si trova in:
```

### `homepage-architecture_1.md` — Architettura della Homepage


# Architettura della Homepage

## Indice
- [Introduzione](#introduzione)
- [Struttura del Template](#struttura-del-template)
- [Gestione dei Contenuti](#gestione-dei-contenuti)
- [Flusso di Rendering](#flusso-di-rendering)
- [Componenti Principali](#componenti-principali)
- [Personalizzazione](#personalizzazione)
- [Best Practices](#best-practices)

## Introduzione

La homepage è implementata utilizzando un'architettura modulare che separa la presentazione dai contenuti. Questo documento descrive come il template della homepage (`index.blade.php`) interagisce con il sistema di gestione dei contenuti per visualizzare i blocchi di contenuto definiti nei file JSON.

## Struttura del Template

Il template principale della homepage si trova in:
```

### `homepage-contenuti.md` — Contenuti Homepage il progetto


# Contenuti Homepage il progetto

## Testo principale della homepage

Il testo seguente deve essere mostrato nella homepage del portale il progetto:

```
Benvenuta su Salute Orale,

il portale che vuole garantire alle pazienti vulnerabili in
stato di gravidanza la possibilità di accedere a servizi
odontoiatrici di prevenzione a titolo completamente
gratuito.

Se sei una donna in stato di gravidanza residente in
Italia o in attesa di permesso di soggiorno, con un
valore ISEE pari a euro 20,000 o inferiore, e vuoi
partecipare a questa iniziativa clicca il pulsante qui
sotto:

### `homepage-errori-comuni.md` — Errori Comuni nell'Interpretazione dei Contenuti dell'Homepage


# Errori Comuni nell'Interpretazione dei Contenuti dell'Homepage

## Introduzione

Questo documento elenca e analizza gli errori più comuni che possono verificarsi nell'interpretazione e nell'implementazione dei contenuti dell'homepage di il progetto. L'obiettivo è prevenire confusioni e garantire che il portale comunichi in modo coerente e accurato con le utenti.

## Errore #1: Confondere le Fonti dei Contenuti

### Problema
Uno degli errori più comuni è cercare le specifiche dei contenuti dell'homepage nei documenti di progetto generali, invece di consultare il file dedicato `/var/www/html/<directory progetto>/project_docs/images/2.md` che contiene le specifiche esatte dell'interfaccia.

### Impatto
- Contenuti incoerenti rispetto al design approvato
- Messaggi non allineati con la comu

### `homepage-management-1.md` — Gestione della Homepage


# Gestione della Homepage

## Indice
- [Struttura dei File](#struttura-dei-file)
- [Configurazione dei Contenuti](#configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#tipi-di-blocchi-disponibili)
- [Personalizzazione](#personalizzazione)

## Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php

### `homepage-management.md` — Gestione Homepage


# Gestione Homepage

## Introduzione

La homepage è la pagina principale del sito e richiede una gestione speciale per garantire prestazioni ottimali e un'esperienza utente eccellente.

## Struttura

### Sezioni Principali
1. **Header**
   - Logo
   - Menu principale
   - CTA primario

2. **Hero**
   - Immagine/Slider
   - Titolo
   - Sottotitolo
   - CTA

### `homepage-management_1.md` — Gestione della Homepage


# Gestione della Homepage

## Indice
- [Struttura dei File](#struttura-dei-file)
- [Configurazione dei Contenuti](#configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#tipi-di-blocchi-disponibili)
- [Personalizzazione](#personalizzazione)

## Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php

### `homepage-parity-notes.md` — Homepage Parity Notes


# Homepage Parity Notes

## Produzione locale `/it` (STORY-054)

- **URL:** `http://127.0.0.1:8000/it` — Folio `slug="home"`.
- **JSON canonico:** [home.json](../../../config/local/fixcity/database/content/pages/home.json) (`slug: home`): elenco pubblico FixCity con mappa e CTA `/it/tickets/create`.
- [1.json](../../../config/local/fixcity/database/content/pages/1.json) è un record demo `cms-models-test`, non la homepage.
- **Sandbox parity:** [tests.homepage.json](../../../config/local/fixcity/database/content/pages/tests.homepage.json) — pagina dimostrativa, non sorgente runtime di `/it`.
- Browser locale (2026-09-27): `/it/` risponde 200 e mostra il titolo `Elenco segnalazioni`; invio CTA guest porta al form login (200). Il completamento della creazione richiede account e non è incluso

### `homepage-structure.md` — Struttura della Homepage


# Struttura della Homepage

## Introduzione

Questo documento descrive la struttura e il funzionamento della homepage nell'applicazione, concentrandosi sull'architettura tecnica che combina Laravel Folio, il sistema di temi e la gestione dei contenuti tramite blocchi.

## Architettura Generale

La homepage è implementata seguendo un'architettura modulare che separa il layout dalla gestione dei contenuti:

1. **Laravel Folio** - Gestisce il routing basato su file
2. **Theme System** - Fornisce il layout e i componenti visivi
3. **CMS Module** - Gestisce i contenuti dinamici attraverso blocchi configurabili
4. **UI Module** - Implementa i componenti visuali riutilizzabili

## File Principali

### Rotta della Homepage


### `homepage-struttura-corretta.md` — Struttura e Contenuto Corretto dell'Homepage di il progetto


# Struttura e Contenuto Corretto dell'Homepage di il progetto

## Introduzione

Questo documento descrive in dettaglio la struttura e il contenuto corretto che **deve** essere mostrato nell'homepage del portale il progetto, basato sulle specifiche ufficiali del progetto contenute nel file `/var/www/html/<directory progetto>/project_docs/images/2.md`.

## Contenuto Testuale Ufficiale

### Titolo Principale
"Benvenuta su Salute Orale,"

### Testo Principale
Il testo principale da mostrare è:

"il portale che vuole garantire alle pazienti vulnerabili in stato di gravidanza la possibilità di accedere a servizi odontoiatrici di prevenzione a titolo completamente gratuito."

### Testo Secondario (Requisiti)
"Se sei una donna in stato di gravidanza residente in Italia o in attesa di permesso di 

### `homepage.md` — Homepage di il progetto


# Homepage di il progetto

## Indice
- [Introduzione](#introduzione)
- [Struttura e Funzionamento](#struttura-e-funzionamento)
- [Gestione dei Contenuti](#gestione-dei-contenuti)
- [Personalizzazione](#personalizzazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

La homepage di il progetto rappresenta il punto di ingresso principale per gli utenti del portale. È progettata per fornire informazioni chiare e accessibili sui servizi offerti, con particolare attenzione alle pazienti vulnerabili in stato di gravidanza. Questo documento fornisce una panoramica della struttura e del funzionamento della homepage, con collegamenti alla documentazione dettagliata.

## Struttura e Funzionamento

La homepage di il progetto è implementata utilizzando un'architettura 

### `homepage_contenuti.md` — homepage_contenuti


See canonical documentation: ../../../Themes/docs/shared-components/homepage-contenuti.md

### `homepage_structure.md` — homepage_structure


See canonical documentation: ../../../Themes/docs/shared-components/homepage-structure.md

### `homepage_struttura_corretta.md` — homepage_struttura_corretta


See canonical documentation: ../../../Themes/docs/shared-components/homepage-struttura-corretta.md

### `homepagei-comuni.md` — homepagei-comuni


See canonical documentation: ../../../Themes/docs/shared-components/homepage-errori-comuni.md

### `html/semantic.md` — Elementi Semantici HTML5


# Elementi Semantici HTML5

## Introduzione
Gli elementi semantici HTML5 forniscono significato e struttura al contenuto web. Secondo il W3C: "Un web semantico permette la condivisione e il riutilizzo dei dati tra applicazioni, aziende e comunità".

## Elementi Principali

### `<header>`
Contenitore per contenuti introduttivi o navigazione. Include tipicamente:
- Elementi heading (`<h1>` - `<h6>`)
- Logo o icona
- Informazioni sull'autore
- Menu di navigazione principale

```html
<header>
    <h1>Titolo Principale</h1>
    <nav>
        <!-- Menu di navigazione -->

### `icon-design.md` — CMS Module - Icon Design


# CMS Module - Icon Design

## Concetto Design
L'icona del modulo CMS rappresenta la gestione dei contenuti attraverso un documento con strumenti di editing.

## Elementi Visivi
- **Documento principale**: Container per i contenuti
- **Header del documento**: Sezione di intestazione
- **Linee di testo**: Rappresentano il contenuto testuale
- **Icona di modifica**: Strumenti per l'editing
- **Indicatori di sezione**: Punti di navigazione

## Animazioni

### slideIn (2s, infinite alternate)
- **Effetto**: Il documento scivola leggermente da sinistra
- **Tecnica**: `translateX` da `-2px` a `0px`
- **Scopo**: Simula il caricamento dinamico del contenuto


### `iconesign.md` — iconesign


See canonical documentation: ../../../Themes/docs/shared-components/icon-design.md

### `implementation-pagina-servizi.md` — Implementazione Pagina Servizi - <main module>


# Implementazione Pagina Servizi - <main module>

*Documentazione completa dell'implementazione della pagina servizi seguendo la filosofia e architettura <main module>*

## 🎯 Obiettivo Raggiunto

È stata completata l'implementazione della pagina servizi (`/it/pages/servizi`) per <main module>, seguendo rigorosamente il processo di analisi approfondita, aggiornamento documentazione e implementazione tecnica stabilito dalle regole del progetto.

## 📊 Vision e Filosofia Implementata

### Missione Sociale
- **Democratizzazione**: Accesso gratuito alla <slogan> per gestanti vulnerabili
- **Umanità**: Oltre la tecnologia, toccare il cuore delle persone
- **Inclusività**: Nessuna discriminazione, massima apertura sociale
- **Competenza Medica**: Expertise certificata e protocolli sicuri

### App

### `implementazione-pagina-servizi.md` — Implementazione Pagina Servizi - <main module>


# Implementazione Pagina Servizi - <main module>

*Documentazione completa dell'implementazione della pagina servizi seguendo la filosofia e architettura <main module>*

## 🎯 Obiettivo Raggiunto

È stata completata l'implementazione della pagina servizi (`/it/pages/servizi`) per <main module>, seguendo rigorosamente il processo di analisi approfondita, aggiornamento documentazione e implementazione tecnica stabilito dalle regole del progetto.

## 📊 Vision e Filosofia Implementata

### Missione Sociale
- **Democratizzazione**: Accesso gratuito alla salute orale per gestanti vulnerabili
- **Umanità**: Oltre la tecnologia, toccare il cuore delle persone
- **Inclusività**: Nessuna discriminazione, massima apertura sociale
- **Competenza Medica**: Expertise certificata e protocolli sicuri

###

### `implementazione_pagina_servizi.md` — implementazione_pagina_servizi


See canonical documentation: ../../../Themes/docs/shared-components/implementazione-pagina-servizi.md

### `introduction.md` — Introducendo Cms {#introducendo-cms}


# Introducendo Cms {#introducendo-cms}

Il modulo "module_cms" è un pacchetto aggiuntivo per Laravel che fornisce funzionalità per creare e gestire un sistema di gestione dei contenuti (CMS).
## Collegamenti tra versioni di introduction.md
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/getting-familiar-with-event-sourcing/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/validation/introduction.md)
* [introduction.md](laravel/modules/lang/docs/introduction.md)
* [introduction.md](laravel/modules/cms/docs/introduction.md)

### `introduzione.md` — Introducendo Cms {#introducendo-cms}


# Introducendo Cms {#introducendo-cms}

Il modulo "module_Cms" è un pacchetto per Laravel che fornisce funzionalità per la gestione di un Cms all'interno di un'applicazione Laravel. Il modulo include metodi per gestire i post del Cms, le categorie e i tag, nonché per generare la struttura del Cms e le pagine del Cms.

Per utilizzare il modulo, è necessario installarlo tramite Composer con il comando composer require laraxot/module_Cms. Una volta installato, il modulo può essere utilizzato nell'applicazione Laravel tramite il seguente codice:

```php
use Laraxot\ModuleCms\Facades\ModuleCms;
```

Il modulo include diverse funzionalità per la gestione del Cms, come ad esempio il metodo createPost() per creare un nuovo post del Cms, o il metodo *getCategories()* per recuperare tutte le catego

### `investigation/homepage-investigation.md` — Investigation: Homepage Audit

# Investigation: Homepage Audit

## Problem Statement
La homepage attuale (public_html/index.php) è un semplice reindirizzamento a Laravel e non presenta contenuti statici significativi. Il vero contenuto della homepage è gestito dal modulo Cms tramite le pagine Folio.

## Current State
- Il modulo Cms ha già diverse documentazioni sulla homepage (vedi homepage-*.md in docs/)
- Mancano però:
  - Uno story BMAD che definisca il lavoro da fare per l'audit e il miglioramento della homepage
  - Un'analisi delle lacune di funzionalità rispetto ai competitor (Decoro Urbano, SeeClickFix, etc.)
  - Una proposta di design basata sui token DESIGN.md e sulla direzione breve

## Proposed Solution
1. Definire uno story BMAD per l'audit della homepage (già fatto)
2. Eseguire un'analisi delle lacune (inv

### `it/trait-method-implementation.md` — Trait Method Implementation Rules


# Trait Method Implementation Rules

## Critical: DRY Principle for Trait Methods

**NEVER** duplicate trait methods in individual models! This violates DRY (Don't Repeat Yourself).

### Wrong Pattern (What was done 2026-03-02)
```php
// ❌ WRONG - Duplicating getJsonFile() in 4 models (Attachment, Menu, PageContent, Section)
class Attachment extends BaseModel
{
    use SushiToJsons;
    
    public function getJsonFile(): string // DUPLICATE!
    {
        // implementation
    }
}


### `json-content-slug-uniqueness.md` — Contenuti JSON: unicita' dello slug e nome canonico


# Contenuti JSON: unicita' dello slug e nome canonico

`Modules\Cms\Models\Page` (e `Section`) leggono i contenuti da file JSON tramite Sushi. Lo slug identifica il record.

## Regole
1. **Una pagina = un file per slug nella stessa cartella.** Due file con lo stesso `slug` nella stessa cartella producono
   `CMS content collision: matched 2 records for slug [...]` (HTTP 500).
2. **Tenant su modulo e' un override voluto**: lo stesso slug in `laravel/config/local/<tenant>/database/content/pages/` e in
   `laravel/Modules/<Modulo>/config/database/content/pages/` non e' un conflitto.
3. **Nome canonico delle pagine di test:** `tests.<slug>.json` con `"slug": "tests.<slug>"`. Mai `homepage.json` con slug `tests.homepage`.
4. Slug vuoto della pagina `/tests`: `tests.index`.

## Incidenti del 20

### `json-content-system-architecture.md` — JSON Content System Architecture - CMS Module


# JSON Content System Architecture - CMS Module

## Data: [DATE]
## Metodologia: Super Mucca - La Litigata Interna
## File: `Modules/Cms/app/View/Components/Section.php` e `config/local/laravelpizza/database/content/`

---

title: "json content system architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "json content system architecture"
issues: []
discussions: []
## 🧠 La Litigata Interna

### Contesto

### `lang-link.md` — Collegamento alle Traduzioni del Modulo Cms


# Collegamento alle Traduzioni del Modulo Cms

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../lang/project_docs/module_lang.md)
- [Traduzioni in Filament](../../lang/project_docs/filament-translations.md) - **IMPORTANTE**: Regole per l'uso delle traduzioni nei componenti Filament

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiav

### `lang_link.md` — lang_link


See canonical documentation: ../../../Themes/docs/shared-components/lang-link-Modules.md

### `laravel-localization-governance.md` — Laravel Localization Governance


# Laravel Localization Governance

## Contesto

Il progetto usa `mcamara/laravel-localization` come layer applicativo per negotiation lingua, redirect intelligenti e URL localizzate. Questo cambia il contratto di routing del frontoffice: la locale non e' un dettaglio di view, ma parte dell'identita' della route.

## Regole

- Le pagine pubbliche devono avere URL localizzata come URL canonica di rendering.
- Le URL senza prefisso locale esistono per redirect o fallback, non per servire contenuti duplicati con lingua variabile.
- Header, footer, blocchi CMS, CTA e form action devono usare helper `LaravelLocalization` invece di concatenare `"/".app()->getLocale()`.
- Le route localizzate vanno testate con assert semantiche sulla lingua finale del documento.

## Middleware e redirect

- `loca

### `laravel-localization-guide.md` — Laravel Localization — Project Integration Guide


# Laravel Localization — Project Integration Guide

> Based on deep study of [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)

---

title: "laravel localization guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel localization guide"
issues: []
discussions: []
## Package Overview

`mcamara/laravel-localization` provides URL-based localization for Laravel. It sets `App::getLocale()` from the URL prefix (e.g., `/de`, `/it`, `/en`) and provides helpers for generating localized URLs.

## Project Configuration

### `launch.md` — Product Launch Plan - Cms Module


# Product Launch Plan - Cms Module

## Checklist
- [ ] PHPStan Level 10 passed.
- [ ] Pest Coverage ≥90%.
- [ ] IT/EN Translations complete.
- [ ] XotBase integration verified.

### `layout-runtime-contract.md` — Layout Runtime Contract


# Layout Runtime Contract

## Sintesi

Le pagine CMS dinamiche non devono contenere elementi strutturali globali.

La divisione corretta e:

- `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`: risolve lo slug e invoca `<x-page />`
- `Themes/Sixteen/resources/views/layouts/app.blade.php`: skiplinks, header, main, footer
- `Themes/Sixteen/resources/views/layouts/main.blade.php`: shell HTML, Vite, Filament, script globali

## Regola operativa

### Nelle page blades

Ammessi:

- Folio

### `legal-pages-json-rule.md` — Legal Pages JSON Rule


# Legal Pages JSON Rule

## Regola

Le pagine legali principali devono esistere come JSON page nel content repository locale:

- `config/local/laravelpizza/database/content/pages/privacy.json`
- `config/local/laravelpizza/database/content/pages/terms.json`

Con slug corrispondenti:

- `privacy`
- `terms`

## Motivazione

Nel frontoffice Laravel Pizza:

- il footer linka pagine legali;

### `leggi-ux.md` — Leggi di User Experience (UX)


# Leggi di User Experience (UX)

Questo documento riassume le principali leggi di UX basate sul sito [Laws of UX](https://lawsofux.com/) e spiega come applicarle al progetto il progetto. L'obiettivo è migliorare l'esperienza utente dell'applicazione seguendo principi consolidati di design e psicologia cognitiva.

## Indice
1. [Effetto Estetica-Usabilità](#effetto-estetica-usabilità)
2. [Sovraccarico di Scelta](#sovraccarico-di-scelta)
3. [Chunking](#chunking)
4. [Bias Cognitivo](#bias-cognitivo)
5. [Carico Cognitivo](#carico-cognitivo)
6. [Soglia di Doherty](#soglia-di-doherty)
7. [Legge di Fitts](#legge-di-fitts)
8. [Flusso](#flusso)
9. [Effetto Gradiente di Obiettivo](#effetto-gradiente-di-obiettivo)
10. [Legge di Hick](#legge-di-hick)
11. [Legge di Jakob](#legge-di-jakob)
12. [Legge de

### `leggi_ux.md` — leggi_ux


See canonical documentation: ../../../Themes/docs/shared-components/leggi-ux.md

### `lessons/flattened-cms-subpages-error-analysis.md` — Analisi di un errore: sotto-pagine CMS "appiattite" (events-my.json)

# Analisi di un errore: sotto-pagine CMS "appiattite" (events-my.json)

Data: 12/11/2026. Autore dell'errore e dell'analisi: Claude. Commit dell'errore: `2edc5fe60` (9/11/2026).
Correzione: commit che introduce `pages/profile/edit.json` e sposta le sotto-pagine in `pages/events/`.

## Cosa è successo

Nel repository c'era `pages/events/my.json` ("I miei eventi"), ma con `"slug": "events-my"` dentro la cartella.
`SushiToJsons` prefissa lo slug con la cartella, quindi la pagina valeva `events.events-my` e `/it/events/my` dava 404.

Invece di correggere lo slug nel file (`"slug": "my"`), ho:

1. spostato il file in `pages/events-my.json` (pagina piatta, URL `/events-my`);
2. aggiunto varianti "con il trattino" in due punti: `PageSlugMiddleware` (`implode('-', $segments)`) e la pagina
   Folio

### `lessons/folio-page-side-effects-locale.md` — Lezione: niente codice con effetti nel blocco PHP delle pagine Folio

# Lezione: niente codice con effetti nel blocco PHP delle pagine Folio

Data: 12/11/2026.

## Sintomo

Il test `Modules/User/tests/Feature/Auth/ResetPasswordMailTemplateTest` ("renders the German mail") falliva: con la
lingua `de`, l'email di reset usciva in italiano e con il link `/it/...`.

## Causa

`Themes/Meetup/resources/views/pages/auth/login.blade.php` e `register.blade.php` avevano, nel blocco PHP iniziale:

```php
$locale = request()->segments()[0] ?? 'it';
LaravelLocalization::setLocale($locale); app()->setLocale($locale);
```

Folio **esegue quel blocco anche solo per leggere `name()` e `middleware()`**, per esempio quando qualcuno chiama
`route('login')` (`InlineMetadataInterceptor`). `SpatieEmail` chiama `route('login')` mentre costruisce ogni email:

### `license-renamed.md` — license-renamed


The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PART

### `link-relativi-regole.md` — Regole per Link Relativi nella Documentazione


# Regole per Link Relativi nella Documentazione

## 🚨 **REGOLA CRITICA LARAXOT**

**TUTTI i link nei file .md DEVONO essere sempre relativi rispetto alla posizione del file.**

### ❌ **VIETATO - Link Assoluti**
```markdown
[Link errato](/var/www/html/_bases/<directory progetto>/docs/file.md)
[Link errato](../../laravel/modules/cms/docs/file.md)
```

### ✅ **CORRETTO - Link Relativi**
```markdown
[Link corretto](./file.md)
[Link corretto](../altro-modulo/docs/file.md)
[Link alla root](../../../../docs/file.md)
```


### `links.md` — Contenuto originale (txt)


//---- making documentation

https://github.com/42coders/document-templates

https://phpdox.net/getting-started.html

https://docusaurus.io/docs/installation

https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html

https://github.com/FriendsOfPHP/Sami

https://larecipe.saleem.dev/docs/2.2/installation


https://docs.readthedocs.io/en/stable/tutorial/

https://www.atlantis-cms.com/docs


### `livewire/page-show.md` — Livewire Page\Show


# Livewire Page\Show

## Scopo
Il componente Livewire `Page\\Show` permette di visualizzare il contenuto di una pagina frontend tramite un tag Blade tipizzato:

```blade
<x-page.show slug="home" />
```

### Vantaggi rispetto a `{!! $_theme->showPageContent('home') !!}`
- Maggiore sicurezza (evita output non controllato)
- Migliore testabilità e riusabilità
- Parametri tipizzati e validati
- Integrabile facilmente in sistemi Livewire/Filament

## Utilizzo

Nel template Blade:
```blade

### `locale-prefix-e2e-rule.md` — Locale Prefix E2E Rule


# Locale Prefix E2E Rule

## Regola

Se una route pubblica usa il prefisso locale (`/it`, `/en`, `/de`), i test non devono limitarsi a verificare che la pagina risponda.

Devono verificare che la locale richiesta sia davvero quella attiva nel rendering.

## Esempio minimo

Per `/de` il test deve pretendere almeno:

- status corretto;
- `<html lang="de">`;
- assenza di dipendenza da `app()->getLocale()` preesistente nel test.

## Anti-pattern

Questo test e' insufficiente:

### `localization/localization-setup.md` — Configurazione della Localizzazione


# Configurazione della Localizzazione

## Pacchetto mcamara/laravel-localization

Il progetto utilizza il pacchetto `mcamara/laravel-localization` per gestire la localizzazione e gli URL multilingua.

## Configurazione corretta

### 1. File .env

Il file `.env` deve contenere la configurazione della locale predefinita:

```env
APP_LOCALE=it
APP_FALLBACK_LOCALE=en
```

### 2. File config/laravellocalization.php


### `localization.md` — Localization Standards (mcamara/laravel-localization)


# Localization Standards (mcamara/laravel-localization)

## Overview
We use `mcamara/laravel-localization` to manage multi-language support. This package provides robust tools for handling localized routes, URL generation, and middleware.

## Best Practices

### 1. Retrieving Supported Locales
**❌ Bad:** Accessing config directly.
```php
$locales = config('laravellocalization.supportedLocales');
```

**✅ Good:** Using the Facade.
```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Get all supported locales details
$locales = LaravelLocalization::getSupportedLocales();

### `localizzazione/gestione-rotte-localizzate.md` — Gestione delle Rotte Localizzate in Laravel Folio


# Gestione delle Rotte Localizzate in Laravel Folio

## Introduzione

Questo documento descrive l'implementazione della localizzazione nelle rotte gestite da Laravel Folio all'interno del progetto. La soluzione implementata consente di accedere alle pagine utilizzando prefissi di lingua (es. `/it`, `/en`) mantenendo la compatibilità con l'architettura esistente.

## Problematica

Il sistema presentava i seguenti problemi nella gestione delle rotte localizzate:

1. **Mancata integrazione tra Folio e localizzazione**: Le rotte generate da Folio non gestivano correttamente i prefissi di lingua
2. **Errori nella rotta `/it`**: La rotta principale con prefisso lingua generava errori a causa di variabili non definite
3. **Inconsistenza nella lingua dell'applicazione**: La lingua dell'applicazio

### `logging-performance.md` — Logging Performance Optimization


# Logging Performance Optimization

## Rule: NEVER USE Log::info()

### Impact
- Slows down requests by 30-50%
- Wastes disk space with useless information
- Makes debugging harder with noise
- Each call blocks execution with disk I/O

### Correct Usage

#### For Errors Only
```php
Log::error('Page render failed', [
    'slug' => $slug,
    'error' => $e->getMessage(),
]);
```

### `manuale-uso-attori.md` — Manuale d'uso per attori

# Manuale d'uso per attori

## Scopo

Cms gestisce pagine, contenuti, sezioni, menu e moduli tramite modelli e risorse Filament, con blocchi e rendering front office. Le policy distinguono il bypass dei ruoli di modulo dai permessi granulari.

## Attori e capacita'

| Attore | Capacita' verificata | Verifica |
|---|---|---|
| Ospite | Puo' raggiungere una pagina front office solo quando la pagina/configurazione non impone middleware di autenticazione; capacita' amministrative N/A verificato. | [PageManagementBusinessLogicTest](../tests/Feature/PageManagementBusinessLogicTest.php#L248-L258); [README](README.md). |
| Utente normale autenticato | Puo' operare sulle risorse solo con il relativo permesso (`page.*`, `page_content.*`, `section.*`, `menu.*`, `module.*`). | [PagePolicy](../app/Mode

### `mcp-configuration.md` — MCP Server Configuration - Cms Module


# MCP Server Configuration - Cms Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
## 📋 Overview

The Cms module's MCP configuration enables AI assistants to interact with:

### `mcp-server-recommended.md` — MCP Server Consigliati per il Modulo Cms


# MCP Server Consigliati per il Modulo Cms

## Scopo del Modulo
Gestione contenuti, pagine, menu e asset digitali del sito.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file e media.
- `fetch`: Per integrazione con API esterne (es. import/export contenuti).
- `memory`: Per caching temporaneo dei contenuti durante l'editing.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}

### `mcp-ui-ux.md` — MCP Servers per UI/UX - Modulo Cms


# MCP Servers per UI/UX - Modulo Cms


## Scopo

Il modulo Cms gestisce il rendering dei temi frontend (pub_theme) e la registrazione delle view/componenti Blade. Questo documento descrive come gli MCP UI/UX si integrano con il flusso Cms.

## Flusso Tema → MCP

1. `CmsServiceProvider` legge `pub_theme` da `XotData` (config tenant `xra.php`)
2. Registra view path, traduzioni e componenti Blade del tema attivo
3. Il tema usa Tailwind CSS v4 + Filament v5 + Vite per il build
4. Gli MCP UI/UX forniscono contesto per generare componenti compatibili

## MCP Rilevanti per il Modulo Cms

| MCP Server | Uso nel contesto Cms |
| --- | --- |
| flowbite | Generare layout, navbar, footer, hero sections per i temi |

### `mcp_server_recommended.md` — mcp_server_recommended


See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended.md

### `merge-conflict-files-list.md` — merge-conflict-files-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md

### `merge-conflict-marker-cleanup.md` — Merge Conflict Marker Cleanup


# Merge Conflict Marker Cleanup

## Perché

I marker di merge committati nei `.php` rompono il bootstrap (ParseError) e
mascherano il gate PHPStan. Nei `.md` avvelenano il second brain.

## Sessione ROOT-17.14 (2026-08-25)

Risolti ~300 file Cms (PHP + docs). Pattern tipici:

- indentazione 3 vs 4 spazi (whitespace-only → PSR-12)
- conflitti **annidati** (marker dentro un lato)
- `$schema` duplicato dopo unwrap incompleto → tenuto `protected array $schema`

Verifica: `php -l` su tutti i `.php` non-blade; `analyse Modules` a zero.

## Sessione docs Cms+Geo 2026-11-23


### `merge-conflicts-list.md` — merge-conflicts-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md

### `metatag-population-strategy-1.md` — Strategia di Popolamento Metatag - SaluteOra


# Strategia di Popolamento Metatag - SaluteOra

## Panoramica

I file metatag in `config/local/saluteora/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.

## Fonti Utilizzate

### Traduzioni Tema Analizzate
- `Themes/One/lang/it/navigation.php` - Contenuti hero e navigazione
- `Themes/One/lang/it/landing.php` - Contenuti landing page
- `Themes/One/lang/en/navigation.php` - Versione inglese
- `Themes/One/lang/en/landing.php` - Versione inglese
- `Themes/One/lang/de/navigation.php` - Versione tedesca

### Contenuti Chiave Estratti

#### Titolo Principale (title)
- **IT**: "SaluteOra - Salute Orale per Gestanti"

### `metatag-population-strategy_1.md` — Strategia di Popolamento Metatag - <nome progetto>


# Strategia di Popolamento Metatag - <nome progetto>

## Panoramica

I file metatag in `config/local/<nome progetto>/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.

## Fonti Utilizzate

### Traduzioni Tema Analizzate
- `Themes/One/lang/it/navigation.php` - Contenuti hero e navigazione
- `Themes/One/lang/it/landing.php` - Contenuti landing page
- `Themes/One/lang/en/navigation.php` - Versione inglese
- `Themes/One/lang/en/landing.php` - Versione inglese  
- `Themes/One/lang/de/navigation.php` - Versione tedesca

### Contenuti Chiave Estratti

#### Titolo Principale (title)
- **IT**: "<nome progetto> - Salute Orale per Gestanti"

### `metatag_population_strategy.md` — metatag_population_strategy


See canonical documentation: ../../../Themes/docs/shared-components/metatag-population-strategy.md

### `metodiuplicati-analisi.md` — metodiuplicati-analisi


See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md

### `migration.md` — Migrazione Struttura Modulo Cms


# Migrazione Struttura Modulo Cms

## Cambiamenti Strutturali

### 1. Consolidamento Directory
- `View/` → `resources/views/`
- `Routes/` → `routes/`
- `Resources/` → `resources/`
- `Models/` → `app/Models/`
- `Presenters/` → `app/Presenters/`
- `Database/` → `database/`
- `Datas/` → `app/Datas/`
- `Actions/` → `app/Actions/`
- `Config/` → `config/`
- `Http/` → `app/Http/`
- `Providers/` → `app/Providers/`
- `Console/` → `app/Console/`
- `Filament/` → `app/Filament/`


### `migrations/01-theme-to-components.md` — Migrazione da ThemeComposer a Componenti Blade


# Migrazione da ThemeComposer a Componenti Blade

## Panoramica

Questo documento descrive il processo di migrazione dal sistema basato su ThemeComposer (`$_theme->showPageContent()`) a un sistema moderno basato su componenti Blade.

## Struttura dei File

```
laravel/Modules/Cms/
├── View/
│   ├── Components/
│   │   └── Page.php           # Nuovo componente Page
│   └── Composers/
│       └── ThemeComposer.php  # Composer esistente
├── resources/
│   └── views/
│       └── components/
│           └── page.blade.php # Template del nuovo componente

### `migrations/02-theme-content-to-page-component.md` — Migrazione da $_theme->showPageContent() a <x-page> Component


# Migrazione da $_theme->showPageContent() a <x-page> Component

## Panoramica

Questa guida documenta il processo di migrazione dal vecchio metodo `$_theme->showPageContent()` e `$_theme->showPageSidebarContent()` al nuovo componente Blade `<x-page>` con supporto per sezioni di contenuto specifiche.

## Motivazione della Migrazione

Il vecchio approccio utilizzando `$_theme->showPageContent()` presentava diverse limitazioni:

1. **Accoppiamento stretto**: Dipendenza diretta dal ThemeComposer
2. **Flessibilità limitata**: Impossibilità di specificare quali parti del contenuto visualizzare
3. **Difficoltà nei test**: Complesso da testare in isolamento
4. **Obsolescenza**: Approccio non allineato con le moderne pratiche di Laravel

Il nuovo componente `<x-page>` risolve questi problemi offr

### `migrations/archive/theme-content-to-page-component.md` — Migrazione da $_theme->showPageContent() a <x-page> Component


# Migrazione da $_theme->showPageContent() a <x-page> Component

## Panoramica

Questa guida documenta il processo di migrazione dal vecchio metodo `$_theme->showPageContent()` e `$_theme->showPageSidebarContent()` al nuovo componente Blade `<x-page>` con supporto per sezioni di contenuto specifiche.

## Motivazione della Migrazione

Il vecchio approccio utilizzando `$_theme->showPageContent()` presentava diverse limitazioni:

1. **Accoppiamento stretto**: Dipendenza diretta dal ThemeComposer
2. **Flessibilità limitata**: Impossibilità di specificare quali parti del contenuto visualizzare
3. **Difficoltà nei test**: Complesso da testare in isolamento
4. **Obsolescenza**: Approccio non allineato con le moderne pratiche di Laravel

Il nuovo componente `<x-page>` risolve questi problemi offr

### `migrations/theme-content-to-page-component.md` — theme-content-to-page-component


See canonical documentation: ../../../../Themes/docs/shared-components/02-theme-content-to-page-component.md

### `migrations/theme-to-components.md` — theme-to-components


See canonical documentation: ../../../../Themes/docs/shared-components/01-theme-to-components.md

### `missing-features-analysis.md` — Analisi Funzionalità Mancanti - Modulo Cms


# Analisi Funzionalità Mancanti - Modulo Cms

**Data Analisi**: [DATE]  
**Versione LimeSurvey Upstream**: 5.4.x+  
**Repository Upstream**: https://github.com/LimeSurvey/LimeSurvey

## Scopo del Modulo

Il modulo **Cms** fornisce:

- Sistema gestione contenuti completo
- Gestione pagine dinamiche
- Sistema blocchi modulari
- Gestione menu e navigazione
- SEO e metatag management
- Supporto multi-lingua
- Integrazione Folio e Volt

**Architettura**: Modulo infrastrutturale per gestione contenuti; utilizzato per frontend pubblico.

### `model-factory-seeder-audit.md` — Model/Factory/Seeder Audit


# Model/Factory/Seeder Audit

Generated: [DATE] 16:28

## Coverage
| Model | Factory | Seeded |
|---|---|---|
| Module | yes | no |
| Section | yes | no |
| HasBlocks | no | no |
| PageContent | yes | no |
| Menu | yes | no |
| Page | yes | no |
| Conf | yes | no |

Seeder: `database/seeders/CmsDatabaseSeeder.php`

## Missing / Actions
- Add exemplar seeding in `CmsDatabaseSeeder` for: Page, Menu, Section, PageContent, Conf, Module.

### `modelli-factory-seeder-analisi-1.md` — Analisi Modelli, Factory e Seeder - Modulo Cms


# Analisi Modelli, Factory e Seeder - Modulo Cms

## Panoramica
Questo documento analizza tutti i modelli del modulo Cms verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core CMS (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Page** | ✅ PageFactory | ✅ CmsDatabaseSeeder | Core - Pagine CMS |
| **PageContent** | ✅ PageContentFactory | ❌ | Core - Contenuti pagine |
| **Section** | ✅ SectionFactory | ❌ | Core - Sezioni pagine |
| **Menu** | ✅ MenuFactory | ❌ | Core - Menu navigazione |

### Modelli Configuration (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |


### `modelli-factory-seeder-analisi.md` — Analisi Modelli, Factory e Seeder - Modulo Cms


# Analisi Modelli, Factory e Seeder - Modulo Cms

## Panoramica
Questo documento analizza tutti i modelli del modulo Cms verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core CMS (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Page** | ✅ PageFactory | ✅ CmsDatabaseSeeder | Core - Pagine CMS |
| **PageContent** | ✅ PageContentFactory | ❌ | Core - Contenuti pagine |
| **Section** | ✅ SectionFactory | ❌ | Core - Sezioni pagine |
| **Menu** | ✅ MenuFactory | ❌ | Core - Menu navigazione |

### Modelli Configuration (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |


### `modelli_factory_seeder_analisi.md` — modelli_factory_seeder_analisi


See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-Modules.md

### `models-factory-seeder-analysis.md` — Analisi Modelli, Factory e Seeder - Modulo CMS


# Analisi Modelli, Factory e Seeder - Modulo CMS

## Riepilogo Modelli

### Modelli Presenti
1. **Conf** - Gestione configurazioni tramite Sushi
2. **Menu** - Gestione menu gerarchici con HasRecursiveRelationships
3. **Module** - Gestione moduli CMS
4. **Page** - Gestione pagine con traduzioni e blocchi
5. **PageContent** - Contenuti delle pagine
6. **Section** - Sezioni del CMS

### Factory Presenti
- ✅ **ConfFactory** - Presente
- ✅ **MenuFactory** - Presente
- ✅ **ModuleFactory** - Presente
- ✅ **PageFactory** - Presente
- ✅ **PageContentFactory** - Presente
- ✅ **SectionFactory** - Presente

### `models-factory-seeder.md` — Analisi Modelli, Factory e Seeder - Modulo CMS


# Analisi Modelli, Factory e Seeder - Modulo CMS

## Riepilogo Modelli

### Modelli Presenti
1. **Conf** - Gestione configurazioni tramite Sushi
2. **Menu** - Gestione menu gerarchici con HasRecursiveRelationships
3. **Module** - Gestione moduli CMS
4. **Page** - Gestione pagine con traduzioni e blocchi
5. **PageContent** - Contenuti delle pagine
6. **Section** - Sezioni del CMS

### Factory Presenti
- ✅ **ConfFactory** - Presente
- ✅ **MenuFactory** - Presente
- ✅ **ModuleFactory** - Presente
- ✅ **PageFactory** - Presente
- ✅ **PageContentFactory** - Presente
- ✅ **SectionFactory** - Presente

### `models-migrations-coverage.md` — Cms — copertura Model ↔ Migration ↔ Seeder ↔ Factory


# Cms — copertura Model ↔ Migration ↔ Seeder ↔ Factory

Regola: ogni modello concreto (esclusi base/abstract) deve avere migration + seeder + factory
**per la propria tabella fisica**. I modelli backed da Sushi (dati in-memory da JSON/config) NON
hanno una tabella persistente e quindi NON richiedono migration.

## Modelli base (esclusi)

- `BaseModel`, `BaseModelLang`, `BaseTreeModel`, `BasePivot`, `BaseMorphPivot` — astratti/di supporto.

## Modelli concreti

| Modello | Backing | Tabella fisica | Migration | Seeder | Factory | Nota |
|---------|---------|----------------|-----------|--------|---------|------|
| `PageContent` | Eloquent (`cms`) | `page_contents` | ✅ `create_page_contents_table` | ✅ | ✅ | tabella reale |
| `Menu` | Eloquent (`cms`) | `menus` | ✅ `create_menus_table` | ✅ |

### `modular_architecture_update_summary.md` — 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari


# 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

## PRINCIPIO FONDAMENTALE CRISTALLIZZATO

**Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>. È <nome progetto> che può dipendere da User, non il contrario!**

Ho aggiornato COMPLETAMENTE il sistema di memoria e documentazione per cristallizzare questa regola architetturale critica.

## 📐 GERARCHIA MODULARE DEFINITA

### Livello 1: Moduli Base
- **Xot** - Framework base
- **User** - Autenticazione base
- **Geo** - Gestione geografica base
- **UI** - Componenti UI base

### Livello 2: Moduli Specifici  
- **<nome progetto>** - Business logic sanitaria
- **Patient** - Gestione pazienti

### `module-analysis-complete.md` — Analisi Completa Modulo Cms - Factory, Seeder e Test


# Analisi Completa Modulo Cms - Factory, Seeder e Test

## 📊 Panoramica Generale

Il modulo Cms è il sistema di gestione contenuti di <main module>, fornendo modelli e funzionalità per la gestione di pagine, menu, sezioni e contenuti dinamici. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.

## 🏗️ Struttura Modelli e Relazioni

### Modelli di Contenuto Principali
1. **Page** - Pagine del sito
2. **PageContent** - Contenuti delle pagine
3. **Section** - Sezioni di contenuto
4. **Menu** - Menu di navigazione
5. **Module** - Moduli CMS
6. **Conf** - Configurazioni CMS

### Modelli Base e Supporto
7. **BaseModel** - Modello base del modulo
8. **BaseModelLang** - Modello base multilingua

### `module-analysis.md` — Cms Module - Comprehensive Analysis


# Cms Module - Comprehensive Analysis

## Module Overview
**Module Name**: Cms  
**Type**: Content Management System Module  
**Status**: ✅ Active  
**Framework**: Laravel 12.x + Filament 4.x + Folio + Volt  
**Content Architecture**: Page-based with block system  
**Language**: Multi-language (IT/EN/DE)  

## Purpose
The Cms module provides a comprehensive content management system:

- Page and content management
- Content block system for flexible layouts
- Menu and navigation management
- Media management for content assets
- Multi-language content support
- Frontend rendering with Folio and Volt

### `module-guidelines.md` — Linee Guida per la Documentazione dei Moduli


# Linee Guida per la Documentazione dei Moduli

## Principi Fondamentali

### 1. Riutilizzabilità
- I moduli devono essere completamente riutilizzabili
- La documentazione NON DEVE contenere riferimenti specifici al progetto (es. "<nome progetto>")
- Utilizzare placeholder o variabili per riferimenti specifici al progetto
- Mantenere una documentazione generica e adattabile

### 2. Struttura della Documentazione
- Ogni modulo deve avere una cartella `docs/`
- I file di documentazione devono essere in formato Markdown
- Utilizzare nomi file descrittivi e in minuscolo
- Mantenere una struttura coerente tra i moduli

### 3. Riferimenti e Percorsi
- Usare percorsi relativi al modulo
- Evitare percorsi assoluti specifici del progetto

### `module-implementation-roadmap.md` — CMS Module - Content Management System


# CMS Module - Content Management System

## Overview

The CMS module provides a comprehensive content management system built on Laravel's architecture, designed to handle multi-language content, dynamic pages, and content lifecycle management with enterprise-grade features.

## Current Implementation Status

### 🔴 **State**: Basic/Placeholder  
**Completion**: 15%  
**Priority**: High  
**Estimated Development Time**: 8-10 weeks

### Existing Structure
```
Modules/Cms/
├── app/
│   ├── Models/
│   │   ├── Content.php          (Basic implementation)

### `module.md` — Cms Module — Doctrine


# Cms Module — Doctrine

## Scope (Scopo)

Cms gestisce i contenuti web dinamici: pagine modulari, blocchi componibili, temi personalizzabili, versioning. Centralizza la gestione di contenuti strutturati con supporto multilingua e composizione di blocchi per costruire pagine senza codice.

## Religion (Religione)

**"Il contenuto è LEGO, le pagine sono costruzioni."** La convinzione non negoziabile è che i contenuti devono essere componibili: blocchi riutilizzabili che si assembrano in pagine complesse senza sviluppo custom. Ogni blocco è un mattoncino, ogni pagina è un progetto.

## Philosophy (Filosofia)

- **Block-based architecture**: pagine composte da blocchi riutilizzabili
- **Sushi pattern**: modelli in memoria veloci per dati statici
- **HasBlocks trait**: gestione contenuti stru

### `modulelines.md` — modulelines


See canonical documentation: ../../../Themes/docs/shared-components/module-guidelines.md

### `modules-integration-reference.md` — Modules Integration Reference


# Modules Integration Reference

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Overview

This document provides a comprehensive reference for how all modules in the LaravelPizza project integrate with each other and with the theme system.

## Core Architecture

### Module Hierarchy

```
Xot (Core Engine)
├── Base classes for all modules

### `multi-step-forms.md` — Form Multi-Step con Laravel Volt e Folio


# Form Multi-Step con Laravel Volt e Folio

Questa guida spiega come implementare form multi-step utilizzando Laravel Volt e Folio, con particolare attenzione alla gestione dei dati e alla user experience.

## Prerequisiti

- Laravel 10+
- Composer
- PHP 8.1 o superiore
- Conoscenza base di Laravel e database relazionali

## Installazione Componenti

### 1. Laravel Folio per il Routing

```bash
composer require laravel/folio
```


### `multi_step_forms.md` — multi_step_forms


See canonical documentation: ../../../Themes/docs/shared-components/multi-step-forms.md

### `my-first-blog-post.md` — Here is a heading 2

 
This is my blog post.
 
## Here is a heading 2
 
- here
 
- is
 
- a
 
- list
 
> Even a blockqute
 
[And a link](https://www.laravel-news.com/)

### `namespace-componenti-blocchi.md` — Gestione dei Namespace nei Componenti a Blocchi


# Gestione dei Namespace nei Componenti a Blocchi

Questo documento spiega come gestire correttamente i namespace nei componenti a blocchi in il progetto, con un focus particolare sulla risoluzione di problemi comuni.

## Namespace pub_theme vs one

In il progetto, il tema pubblico viene referenziato con il namespace `pub_theme::` nei file di configurazione e nei file JSON, indipendentemente dal nome effettivo del tema (che può essere "One" o altro).

### Percorsi corretti per i componenti blocchi

- Il formato corretto è: `pub_theme::components.blocks.tipo_blocco.variante`
- Esempio: `pub_theme::components.blocks.hero.simple`

### Corrispondenza tra Namespace e File Fisici

Il namespace `pub_theme::components.blocks.hero.simple` corrisponde fisicamente al file:
```
/var/www/html/<directo

### `namespace-modules.md` — Struttura dei Namespace nei Moduli Laravel


# Struttura dei Namespace nei Moduli Laravel

Questo documento definisce le linee guida ufficiali per l'utilizzo corretto dei namespace nei moduli Laravel all'interno del framework del progetto.

## Regole Fondamentali

1. **Namespace Base**: Il namespace base per tutti i moduli è `Modules\NomeModulo\` (senza `App\`)
2. **Case Sensitivity**: Rispettare rigorosamente la case sensitivity nei namespace e nei percorsi
3. **Struttura Coerente**: Seguire la struttura standard definita in questo documento per tutti i moduli

## Struttura Corretta dei Namespace

| Tipo di Componente | Namespace Corretto | Namespace Errato |
|-------------------|-------------------|------------------|
| Controllers | `Modules\NomeModulo\Http\Controllers` | ~~`Modules\NomeModulo\App\Http\Controllers`~~ |
| Models |

### `namespace-moduli-laravel-saluteora.md` — Struttura dei Namespace nei Moduli Laravel in il progetto


# Struttura dei Namespace nei Moduli Laravel in il progetto

Questo documento definisce le linee guida ufficiali per l'utilizzo corretto dei namespace nei moduli Laravel all'interno del framework il progetto.

## Regole Fondamentali

1. **Namespace Base**: Il namespace base per tutti i moduli è `Modules\NomeModulo\` (senza `App\`)
2. **Case Sensitivity**: Rispettare rigorosamente la case sensitivity nei namespace e nei percorsi
3. **Struttura Coerente**: Seguire la struttura standard definita in questo documento per tutti i moduli

## Struttura Corretta dei Namespace

| Tipo di Componente | Namespace Corretto | Namespace Errato |
|-------------------|-------------------|------------------|
| Controllers | `Modules\NomeModulo\Http\Controllers` | ~~`Modules\NomeModulo\App\Http\Controllers`~

### `namespace_componenti_blocchi.md` — namespace_componenti_blocchi


See canonical documentation: ../../../Themes/docs/shared-components/namespace-componenti-blocchi.md

### `namespace_modules.md` — namespace_modules


See canonical documentation: ../../../Themes/docs/shared-components/namespace-modules.md

### `namespace_moduli_laravel_saluteora.md` — namespace_moduli_laravel_saluteora


See canonical documentation: ../../../Themes/docs/shared-components/namespace-moduli-laravel-saluteora.md

### `nested-resources.md` — Cms Module - Nested Resource Implementation Guide


# Cms Module - Nested Resource Implementation Guide

## Overview

The Cms module provides content management capabilities including pages, blocks, menus, and media management. Nested resources in this module focus on organizing content hierarchically to reflect the natural relationships between pages, content blocks, and navigation structures.

## Current Relationship Structure

### Page Model Relationships
- `Page` hasMany `Block` (content blocks)
- `Page` belongsTo `Page` (parent page for hierarchical pages)
- `Page` hasMany `Page` (child pages)
- `Page` belongsTo `User` (author)

### Block Model Relationships
- `Block` belongsTo `Page`
- `Block` belongsTo `User` (author)
- `Block` morphTo `Blockable` (can belong to different entities)


### `nestedset-migration-best-practices.md` — NestedSet Migration Best Practices - CMS Module


# NestedSet Migration Best Practices - CMS Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo CMS utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Menu di Navigazione

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\Menu::class;


### `no-ai-tool-scaffold-dirs.md` — Perché queste cartelle non devono esistere qui


# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà 

### `note-codice/docs/codex-error-fix.md` — codex-error-fix


See canonical documentation: ../../../../Themes/docs/shared-components/codex-error-fix.md

### `note-codice/http-requests-links.md` — http-requests-links


https://webdevetc.com/blog/laravel-features-you-may-not-know-about


Use the prepareForValidation() in your Form Requests
If you wish to modify data from a Form Request object before validation, you can use the prepareForValidation() method.

The prepareForValidation() method is called before validation happens, and if your request calls a method such as $this->merge(['some_key'=>'a new value']) then when you later call something like $request->all(), it will contain an item with key 'some_key' and value 'a new value'.

public function prepareForValidation()
{
    $this->merge(
        [
            'name' => $this->get('first_name') . ' ' . $this->get('last_name'),
            'email' => strtolower($this->get('email')),
            'random_position' => rand(0,100),
        ]
    );
}


### `optimization-analysis.md` — Analisi di Ottimizzazione - Modulo Cms


# Analisi di Ottimizzazione - Modulo Cms

## 🎯 Principi Applicati: DRY + KISS + SOLID + ROBUST + Laraxot

### 📊 Stato Attuale
- **Content Management** con pagine e blocchi
- **Volt integration** per componenti reattivi
- **Folio routing** basato su file
- **Media management** integrato

## 🚨 Problemi Identificati

### 1. **Content Architecture**
- **Block system** non modulare
- **Page hierarchy** non ottimizzata
- **SEO optimization** mancante

### 2. **Performance**
- **Content caching** non implementato

### `optimization-recommendations-1.md` — Raccomandazioni di Ottimizzazione - Modulo Cms


# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

### `optimization-recommendations.md` — Raccomandazioni di Ottimizzazione - Modulo Cms


# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

### `optimization-recommendations_1.md` — Raccomandazioni di Ottimizzazione - Modulo Cms


# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

### `optimization_recommendations.md` — optimization_recommendations


See canonical documentation: ../../../Themes/docs/shared-components/optimization-recommendations-Modules.md

### `package-dependency-chaos-map.md` — Package Dependency Chaos Map (Cms)


# Package Dependency Chaos Map (Cms)

## Catalogo completo
- [Composer Packages Full Catalog (2026-03-02)](../../Xot/docs/composer-packages-full-catalog-2026-03-02.md)

## Pacchetti studiati rilevanti
- `laravel/framework`
- `laravel/folio`
- `livewire/volt`
- `calebporzio/sushi`
- `spatie/laravel-data`
- `mcamara/laravel-localization`

## Rischi principali
1. Rendering page/block rotto per regressioni su Folio/Volt.
2. Contratto blocchi JSON alterato nel layer Sushi/Data.
3. Fallback locale incoerente su localizzazione URL/contenuti.

## Test operativo minimo

### `packages/analytics.md` — Analytics


# Analytics

## Pacchetti Utilizzati

### Google Analytics
- [spatie/laravel-analytics](https://github.com/spatie/laravel-analytics)
  - Integrazione Google Analytics
  - Query builder
  - Cache support

## Implementazione

### Analytics
```php
use Spatie\Analytics\Analytics;
use Spatie\Analytics\Period;

class AnalyticsController extends Controller
{

### `packages/performance.md` — Performance


# Performance

## Pacchetti Utilizzati

### Caching
- [spatie/laravel-responsecache](https://github.com/spatie/laravel-responsecache)
  - Caching delle risposte HTTP
  - Gestione cache per utenti
  - Invalido cache automatico

### Ottimizzazione Immagini
- [spatie/laravel-image-optimizer](https://github.com/spatie/laravel-image-optimizer)
  - Ottimizzazione automatica immagini
  - Supporto vari formati
  - Configurazione flessibile

## Implementazione

### Response Cache

### `packages/seo.md` — SEO


# SEO

## Pacchetti Utilizzati

### Sitemap
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap)
  - Generazione automatica sitemap
  - Supporto immagini e video
  - Gestione priorità

### SEO
- [spatie/laravel-seo](https://github.com/spatie/laravel-seo)
  - Gestione meta tags
  - Open Graph tags
  - Twitter Cards

## Implementazione

### Sitemap

### `packages.md` — Pacchetti del Modulo Cms


# Pacchetti del Modulo Cms

## Pacchetti Utilizzati

### Core
- [laraxot/module_xot_fila5](../xot/docs/packages.md) - Modulo base per funzionalità comuni
- [laraxot/module_ui](../ui/docs/packages.md) - Componenti UI e temi
- [laraxot/module_tenant_fila5](../../Tenant/docs/packages.md) - Gestione multi-tenant
- [laraxot/module_user_fila5](../../User/docs/packages.md) - Gestione utenti e permessi
- [laraxot/module_lang_fila5](../../Lang/docs/packages.md) - Gestione lingue e traduzioni

### Development
- [spatie/laravel-package-tools](https://github.com/spatie/laravel-package-tools) - Strumenti per lo sviluppo di pacchetti Laravel
- [laravel/pint](https://github.com/laravel/pint) - Formattatore di codice PHP
- [larastan/larastan](https://github.com/larastan/larastan) - Analisi statica del co

### `page-block-data-resolution.md` — Page Block Data Resolution


# Page Block Data Resolution

## Issue Description
When resolving dynamic data for blocks (e.g., retrieving events based on a query configuration in `events.json`), the data was being correctly resolved in the `BlockData` constructor but was subsequently lost during the collection creation process.

The `BlockData` class extends `Spatie\LaravelData\Data`. When `BlockData::collection($items)` is called, it triggers `Data::collect($items)`. This method re-hydrates the objects, potentially discarding changes made to properties in the constructor if they don't match the input data structure or if the input data overrides them during the re-hydration process.

Additionally, a strict return type of `DataCollection` on `HasBlocks::getBlocks` was causing runtime errors when an array was returned.

### `page-component-context-data.md` — Page component context data


# Page component context data

> **SSoT architettura:** [ADR cms-x-page-opaque-data-bag](../../../../docs/wiki/decisions/cms-x-page-opaque-data-bag.md) · [wiki x-page-data-bag-only](../wiki/concepts/x-page-data-bag-only.md)

The `Page` View Component (`Modules\Cms\View\Components\Page`) renders a CMS-driven page by looking up its blocks from a JSON file and rendering each block with a merged data context.

## Refactored pattern

Before the refactor the component accepted `container0` and `slug0` as separate constructor parameters. This was redundant because callers already passed those values inside the `$data` array.

After the refactor the constructor is:

```php
public function __construct(
    string $side,
    string $slug,
    ?string $type = null,
    array $data = []
)

### `page-component-data-context-scaling.md` — Page Component Data-Context Scaling


# Page Component Data-Context Scaling

## Problema

Il componente `Modules\Cms\View\Components\Page` non deve codificare il contesto routing su coppie fisse (`container0`, `slug0`) perche' il routing dinamico puo' crescere (`container1`, `slug1`, ...).

## Pattern corretto

- Il contesto runtime entra in `<x-page>` attraverso un unico payload `:data="[...]"`.
- `Page` deve inoltrare il payload ai block come context trasparente.
- Il merge block resta: `array_merge($data, $block->data)`.

## Conseguenze architetturali

- `resolveContext()` diventa ridondante.
- Il costruttore di `Page` non deve ricevere props specifiche per singoli segmenti.
- `view_params` deve includere `...$this->data` (senza perdere chiavi canoniche `blocks`, `side`, `slug`, `data`).

## Contratto

### `page-content-management.md` — Gestione Contenuti Pagine


# Gestione Contenuti Pagine

## Panoramica

Questo documento fornisce una panoramica del sistema di gestione dei contenuti delle pagine nel progetto il progetto. Per la documentazione completa, consultare la documentazione del modulo Cms.

## Collegamenti

### Documentazione Completa
- [Documentazione Modulo Cms](../wiki/reference/raccolta-funzionalita-parte-d.md#page-content-management-930ba85d0e)

### Moduli Correlati
- [Documentazione UI](../laravel/modules/ui/project_docs/README.md)
- [Documentazione Lang](../laravel/modules/lang/project_docs/README.md)

## Note
Questa documentazione contiene solo una panoramica generale. Per i dettagli completi, consultare la documentazione del modulo Cms. 

### `page-directory-structure.md` — CMS Page Directory Structure Contract


# CMS Page Directory Structure Contract

## Scopo

Il modulo CMS deve considerare il tema attivo come un runtime generico basato su Folio, non come una collezione di directory semantiche hardcoded.

## Contratto del tema pubblico

Nel tema pubblico attivo la cartella `resources/views/pages` deve esporre solo questi entrypoint canonici:

```text
resources/views/pages/
├── [container0]/
│   └── [slug0]/
├── auth/
└── tests/
```

## Cosa non fare

### `page-management.md` — Gestione delle Pagine


# Gestione delle Pagine

## Introduzione

Il sistema di gestione delle pagine permette di creare, modificare e organizzare le pagine del sito in modo efficiente e flessibile.

## Struttura delle Pagine

### Template
- **Layout**: Struttura base della pagina
- **Componenti**: Elementi riutilizzabili
- **Stili**: CSS personalizzati
- **Script**: JavaScript specifici

### Metadati
- **Titolo**: SEO e navigazione
- **Descrizione**: SEO e preview
- **Keywords**: Ricerca e categorizzazione
- **Robots**: Indicizzazione

### `page-resource.md` — 🔗 Collegamenti


## 🔗 Collegamenti
- [Root – Gestione Contenuti](../../../../docs/project/page-content-management.md)
- [Blocchi di Contenuto](blocks.md)

# PageResource {#page-resource}

PageResource serve a creare una pagina a blocchi dalla sezione "Pagine" di Filament, in modo simile a Fabricator.

PageResource utilizza un field di tipo **Section**,

La **Section** a sua volta recupera i blocchi dalle cartelle `Filament/Blocks` di tutti i moduli,
fornendo così tutti i blocchi disponibili nel form.

Poi c'è la parte del rendering dei blocchi, che parte dalla rotta "index" del tema, creata tramite Folio.

La rotta index richiama tramite il themeComposer il metodo showPageContent con lo slug, che nel caso di index è home.

ShowPageContent renderizza i content_blocks tramite il componente \Modules\UI\View\

### `page-translation-strategy.md` — Page Translation Strategy


# Page Translation Strategy

## Overview

The Cms module uses a JSON-based translation system to manage multi-language content for pages and their associated blocks.

## Translation Architecture

### Database Structure
```php
// Page model fields
$title               // JSON: {"it": "Titolo", "en": "Title"}
$content_blocks      // JSON: {"it": [...], "en": [...]}
$sidebar_blocks      // JSON: {"it": [...], "en": [...]}
$footer_blocks       // JSON: {"it": [...], "en": [...]}
```

### Language Resolution Logic
```php

### `page_component_architecture.md` — Page Component Architecture - Cms Module


# Page Component Architecture - Cms Module

**Project:** FixCity Fila5
**Date:** 2026-04-01
**Status:** ✅ **Documented**
**Priority:** 🔴 **Critical Architecture**

---

## 🎯 Scopo

Questo documento spiega l'architettura del componente `Page` nel modulo Cms e come i temi devono (o non devono) overridearlo.

---

## 📐 Component Architecture

### File Structure


### `page_content_management.md` — page_content_management


See canonical documentation: ../../../Themes/docs/shared-components/page-content-management.md

### `page_management.md` — page_management


See canonical documentation: ../../../Themes/docs/shared-components/page-management.md

### `page_resource.md` — page_resource


See canonical documentation: ../../../Themes/docs/shared-components/page-resource.md

### `pages-content-strategy.md` — Strategia Contenuti Pagine - <main module>


# Strategia Contenuti Pagine - <main module>

## Filosofia dei Contenuti

<main module> segue una filosofia di contenuti modulari e riutilizzabili che riflette la missione sociale del progetto: **garantire l'accesso alla salute orale per le gestanti vulnerabili**.

### Principi Guida

1. **Accessibilità Universale**: Contenuti comprensibili per tutte le fasce sociali
2. **Chiarezza Scientifica**: Informazioni mediche accurate ma accessibili
3. **Inclusività Sociale**: Focus su vulnerabilità e supporto
4. **Esperienza Umana**: Oltre la tecnologia, toccare il cuore delle persone
5. **Trasparenza Istituzionale**: Processo chiaro e requisiti evidenti

## Architettura Contenuti Pagina Servizi

### Vision Strategica
La pagina servizi deve comunicare:
- **Cosa**: Servizi odontoiatrici gratuiti p

### `patient-tests-deletion-reasoning.md` — Patient Routes Tests Deletion - Reasoning


# Patient Routes Tests Deletion - Reasoning

**Date**: [DATE]
**Issue**: PatientCreateRouteTest and PatientRefertoRouteTest failing with 404
**Decision**: DELETE both test files

## The Philosophy

Following user's directive:
> "il sito funziona! percio' se un test dice che manca qualcosa e' il test che sbaglia e deve essere modificato"

**Translation**: "Site works! So if a test says something is missing, the test is wrong and must be modified."

## Evidence Analysis

### 1. Project Domain Mismatch

**LaravelPizza IS:**
- Platform for Laravel developer meetups and tech communities

### `patterns/state-pattern.md` — Pattern State in Laravel


# Pattern State in Laravel

## Introduzione

Questa guida illustra l'implementazione del pattern State nel modulo CMS, con particolare attenzione alla gestione degli stati delle entità e alle transizioni tra stati.

## Implementazione Base

### 1. Trait per la Gestione degli Stati

```php
namespace Modules\Cms\Traits;

trait HasStates
{
    public function state()
    {
        return $this->morphOne(State::class, 'stateable');
    }

### `patterns/state.md` — Pattern State in Laravel


# Pattern State in Laravel

Questa documentazione descrive l'implementazione del pattern State in Laravel, basata sulla serie "Laravel Beyond CRUD" e adattata alle esigenze del progetto il progetto.

## Introduzione

Il pattern State è uno dei modi migliori per aggiungere comportamenti specifici agli stati dei modelli, mantenendo il codice pulito e organizzato. È particolarmente utile quando si ha a che fare con modelli che possono trovarsi in diversi stati e devono comportarsi in modo diverso in base al loro stato corrente.

## Implementazione Base

### 1. Classe State Astratta

```php
<?php

namespace Domain\Invoices\States;

abstract class InvoiceState
{

### `philosophy.md` — Modulo Cms - Filosofia, Religione, Politica, Zen


# Modulo Cms - Filosofia, Religione, Politica, Zen

## 🎯 Panoramica

Il modulo Cms è il sistema di gestione dei contenuti per l'architettura Laraxot, responsabile della gestione di pagine, menu, sezioni e blocchi di contenuto. La sua filosofia è incentrata sulla **flessibilità, la modularità e la type safety**, garantendo che i contenuti siano facilmente gestibili, traducibili e renderizzabili in modo coerente.

## 🏛️ Filosofia: Contenuto Strutturato e Modulare

### Principio: Il Contenuto è un Sistema di Blocchi Compositi

La filosofia di Cms si basa sull'idea che il contenuto web debba essere strutturato in blocchi modulari e componibili, piuttosto che in pagine monolitiche. Questo approccio permette la massima flessibilità nella creazione e gestione dei contenuti, facilitando la riusab

### `phpinsights-report.md` — PHP Insights Report (CMS)


# PHP Insights Report (CMS)

## sintesi esecuzione [DATE]
- Comando: `./vendor/bin/phpinsights analyse Modules/Cms --config-path=phpinsights.php --composer=laravel/composer.lock --no-interaction`
- Score ottenuti: `Code 83.7% · Complexity 97.2% · Architecture 76.5% · Style 84.3%`
- Blocco principale: **Style score < 90%** dovuto a conflitti irrisolti e violazioni PSR / naming.

## finding prioritari
- **File con sintassi non valida** (`[CONFLICT markers]` ancora presenti in molte Blade e test del modulo UI) → PHPStan/Insights non possono raggiungere 100% finché non si sanano i merge conflicts cross-modulo.
- **Setter vietati** (`Welcome::setModel`) e variabili temporanee inutili (`Dashboard::$widgets`, `HasBlocks::$res`).
- **Naming non conforme**: uso esteso di snake_case in proprietà pu

### `phpmd-report.md` — PHPMD Report (CMS)


# PHPMD Report (CMS)

## esecuzione [DATE]
- Comando: `./vendor/bin/phpmd Modules/Cms text Modules/Cms/phpmd.ruleset.xml`
- Risultato: **non concluso** per numero elevato di violazioni + file non parsabili.

## punti critici individuati
- **Nomenclatura**: centinaia di proprietà/variabili in snake_case (`$view_type`, `$module_dir`, `$theme_path`, `$primary_lang`, `$view_params`...). Necessaria una campagna di refactor mirata con aggiornamento docs (`naming-conventions.md`).
- **Test corrotti**: duplicati in minuscolo (`tests/Feature/Auth/*test.php`) eliminati, ma restano file camel case con contenuti duplicati e costrutti non validi (`PasswordUpdateTest.php`, `LoginWidgetTest.php`, `CmsContentManagementTest.php`, `HomepageFilamentBlocksArchitectureTest.php`, `ResourceExtensionTest.php`).


### `phpstan-analysis-cms.md` — PHPStan Analysis - Cms Module


# PHPStan Analysis - Cms Module

## 📊 Status

**PHPStan Level 10**: ✅ **PASSED** - No errors found

**Last Analysis**: [DATE]

## 🎯 Module Overview

- **Module**: Cms
- **Purpose**: Content Management System with pages, menus, sections, and attachments
- **PHPStan Status**: ✅ Fully Compliant (45 errors resolved)

## 📈 Progress History

### Historical Status (from documentation)
- **Initial Errors**: 45
- **Files Modified**: 13

### `phpstan-analysis.md` — PHPStan Analysis - Cms Module


# PHPStan Analysis - Cms Module

**Livello**: MAX (9)
**Errori Totali**: 767

---

title: "phpstan analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan analysis"
issues: []
discussions: []
## 📊 Distribuzione Errori

| Tipo | Quantità | % | Status |
|------|----------|---|--------|

### `phpstan-cluster.md` — PHPStan Cluster - 2026-03-10


# PHPStan Cluster - 2026-03-10

## Stato attuale

Dopo la riattivazione del run globale `./vendor/bin/phpstan analyse Modules`, il modulo `Cms` non e' piu' bloccato da errori sintattici ma da un cluster di contratti fuori sync.

## Root cause principali

### 1. View composer e component API divergenti

- `Modules\Cms\View\Composers\ThemeComposer` istanzia `Modules\UI\View\Components\Render\Blocks` con parametro `tpl`, ma il costruttore reale accetta `view`.
- `HeadernavData` espone `render()`, mentre il composer tenta `view()`.

Decisione applicativa:

- `HeadernavData` deve offrire `view()` come alias compatibile di `render()`, per restare allineato a `FooterData`.
- `ThemeComposer` deve passare `view: 'ui::components.render.blocks.v1'` al componente `Blocks`, non `tpl`.

### 2. Factory 

### `phpstan-errors-roadmap.md` — PHPStan Level 10 Errors Roadmap - Cms Module


# PHPStan Level 10 Errors Roadmap - Cms Module

**Modulo**: Cms  
**Livello PHPStan**: 10  
**Status**: 🧘 **IN ANALISI**

---

title: "phpstan errors roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan errors roadmap"
issues: []
discussions: []
## 📊 Errori Identificati

### Totale Errori: 3

### `phpstan-errors.md` — PHPStan Errors - Cms Module


# PHPStan Errors - Cms Module

**Date**: [DATE]
**PHPStan Level**: 10
**Total Errors in Module**: ~15

## Summary of Errors

| File | Error Count | Severity |
|------|-------------|----------|
| app/Http/View/Composers/XotComposer.php | 1 | Medium |
| app/Http/Volt/VerifyComponent.php | 2 | High |
| app/Models/Conf.php | 1 | Medium |
| app/Models/Traits/HasBlocks.php | 4 | High |
| app/View/Components/Section.php | 2 | High |

---

title: "phpstan errors"

### `phpstan-fix-plan.md` — Cms Module - PHPStan Level 10 Fix Plan


# Cms Module - PHPStan Level 10 Fix Plan

## Analysis Date
2026-03-02

## Error Summary
**Total Errors**: 8 errors across 5 files

## Error Analysis

### 1. Missing BlockData Class (3 errors)

**Files**:
- `app/Models/Page.php:195`
- `app/View/Components/Page.php:40`
- `app/View/Components/Section.php:25`

**Issue**: PHPStan cannot find `Modules\Cms\Models\BlockData` class


### `phpstan-incremental.md` — Analisi Incrementale con PHPStan


# Analisi Incrementale con PHPStan

## Introduzione

L'analisi incrementale con PHPStan è un approccio che permette di migliorare gradualmente la qualità del codice, aumentando il livello di analisi in modo progressivo e correggendo gli errori man mano che vengono rilevati.

## Script di Automazione

È stato creato uno script bash (`scripts/phpstan-incremental.sh`) che automatizza il processo di analisi incrementale. Lo script:

1. Inizia con l'analisi a livello 1 (il più permissivo)
2. Aumenta gradualmente il livello fino a 9 (il più restrittivo)
3. Genera file di baseline per gli errori trovati ad ogni livello
4. Fornisce feedback dettagliato sul progresso

## Utilizzo

```bash
# Rendere lo script eseguibile

### `phpstan-issues.md` — Problemi con PHPStan e Larastan in un progetto modulare


# Problemi con PHPStan e Larastan in un progetto modulare

## Problema dell'integrazione Larastan con struttura modulare

Nel tentativo di utilizzare PHPStan con Larastan in un progetto modulare Laravel, abbiamo riscontrato diversi problemi:

1. **Errore del bootstrap di Larastan**:
   ```
   Error thrown in /vendor/laravel/framework/src/Illuminate/Foundation/Application.php on line 961 while loading bootstrap file /vendor/larastan/larastan/bootstrap.php: Class "\Providers\RouteServiceProvider" not found
   ```

   **Nota importante**: Nel progetto il progetto non estendiamo `Illuminate\Foundation\Support\Providers\RouteServiceProvider`, ma utilizziamo invece `XotBaseRouteServiceProvider`. Questo è uno dei motivi per cui Larastan può incontrare problemi nel riconoscere correttamente le cl

### `phpstan-l10-coverage.md` — PHPStan Level 10 Compliance - Cms Module


# PHPStan Level 10 Compliance - Cms Module

## Session: 2026-09-04

### Summary

Cms module has been verified as PHPStan Level 10 compliant with **0 errors**.

### Details

- **Module**: Cms
- **Status**: COMPLIANT
- **Errors Before**: 2 (redundant instanceof checks)
- **Errors After**: 0
- **Files Fixed**: 2
- **Date Completed**: 2026-09-04

### Files Verified


### `phpstan-quality-gate.md` — phpstan-quality-gate


Quality gate 2026-08-28: PHPStan [OK] (0 errors), Pint fixed, PHPMD OK, Pest 10/16, docs updated, git sync laraxot/dev

### `phpstan-remediation-.md` — PHPStan Remediation Plan – 23 Dic 2025


# PHPStan Remediation Plan – 23 Dic 2025

## Contesto

- `./vendor/bin/phpstan analyse Modules/Cms` produce 109 errori di livello 10 (log in `laravel/phpstan-Modules-Cms.json`).
- Gli errori si concentrano in due aree:
  1. **Script legacy** (`analyze_business_logic.php`, `generate_business_data.php`, `generate_test_data.php`, `populate_database_comprehensive.php`) che istanziano classi attraverso `app()->make()` su input `mixed`.
  2. **View composer** (`resources/views/Composers/ThemeComposer.php`) che passa parametri errati al componente `Modules\UI\View\Components\Render\Blocks`.

## Errori principali e fix pianificati

### 1. Script legacy con mixed e chiamate dinamiche

- **Problema**: gli script costruiscono nomi di modelli/factory partendo da input non validati e chiamano metodi (

### `phpstan-remediation.md` — Storico unito da `phpstan-remediation.md`


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-remediation.md


## Storico unito da `phpstan-remediation.md`

### PHPStan Remediation Plan – 23 Dic 2025

## Contesto

- `./vendor/bin/phpstan analyse Modules/Cms` produce 109 errori di livello 10 (log in `laravel/phpstan-Modules-Cms.json`).
- Gli errori si concentrano in due aree:
  1. **Script legacy** (`analyze_business_logic.php`, `generate_business_data.php`, `generate_test_data.php`, `populate_database_comprehensive.php`) che istanziano classi attraverso `app()->make()` su input `mixed`.
  2. **View composer** (`resources/views/Composers/ThemeComposer.php`) che passa parametri errati al componente `Modules\UI\View\Components\Render\Blocks`.

## Errori principali e fix pianificati

### 1. Script legacy con m

### `phpstan-roadmap.md` — PHPStan Roadmap - Cms Module


# PHPStan Roadmap - Cms Module

> **Created**: [DATE]  
> **Updated**: [DATE]
> **Status**: 🔴 High Priority  
> **Errors**: 23+  
> **Priority**: 8 (Complex Refactoring)

## Error Analysis

### File 1: generate_test_data.php (17 errors)
**Primary Issue**: Massive use of `mixed` types requiring comprehensive refactoring

```php
Lines 31, 109: Cannot call method bootstrap()/make()/create() on mixed
Lines 81, 157: Argument of invalid type mixed supplied for foreach  
Lines 82, 99, 130, 137: Cannot access offset string on mixed
Lines 158, 162, 164, 166: Cannot access array offsets on mixed
Lines 159, 162, 166: Part of encapsed string cannot be cast to string

### `phpstan-scripts-fixes.md` — PHPStan Level 10 - Scripts Utility Fixes


# PHPStan Level 10 - Scripts Utility Fixes

**Modulo**: Cms  
**Livello PHPStan**: 10  
**Status**: 🔄 **IN PROGRESSO** (65.6% completato)

---

title: "phpstan scripts fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan scripts fixes"
issues: []
discussions: []
## 📊 Executive Summary

**Errori iniziali**: 32  

### `phpstan-scripts-roadmap.md` — PHPStan Legacy Scripts Status


# PHPStan Legacy Scripts Status

**Modulo**: Cms  
**Scope**: `../../../bashscripts/cms/generate_test_data.php`, `../populate_database_comprehensive.php`  
**Verifica aggiornata**: 2026-03-12  
**Status**: ✅ `No errors` su entrambi i file

## Stato verificato

La verifica mirata eseguita con:

```bash
cd ./laravel
./vendor/bin/phpstan analyse --no-progress ../bashscripts/cms/generate_test_data.php Modules/Cms/populate_database_comprehensive.php
```

restituisce oggi:

```text

### `phpstan-session.md` — PHPStan Session 2026-03-02 - Correzioni Cms, UI, Tenant, Geo, Blog


# PHPStan Session 2026-03-02 - Correzioni Cms, UI, Tenant, Geo, Blog

## Correzioni implementate

### 1. UI Blocks - Parametro view/tpl
**Problema**: I caller usavano `tpl:` ma il costruttore richiedeva `view:`.
**Soluzione**: Aggiunto supporto per `tpl` come alias deprecato di `view`.

### 2. Cms ThemeComposer - Chiamate Blocks
**Problema**: `tpl:` e parametri non validi.
**Soluzione**: Sostituito `tpl:` con `view:`. Normalizzato `getMenu()` per `array<string, mixed>`.

### 3. Blog ThemeComposer - Blocks
**Problema**: Chiamata senza `view`, variabile riusata erroneamente.
**Soluzione**: Aggiunto `view`, gestione `sidebar_blocks` nullable.

### 4. Tenant SushiToJson
**Soluzione**: Aggiunto `@phpstan-require-implements SushiToJsonContract`.


### `phpstan-standards.md` — PHPStan Level 10 Standards - Cms Module


# PHPStan Level 10 Standards - Cms Module

## Overview

This document defines the PHPDoc and type standards for Cms Module to maintain PHPStan Level 10 compliance.

## Critical Rules

### 1. Model PHPDoc Requirements

All models MUST include comprehensive PHPDoc with:
- `@property` for all database fields
- `@property-read` for relationships
- `@method` for static methods like `getBlocksBySlug()`

```php
/**
 * @property string $id
 * @property array<array-key, mixed>|null $title

### `phpstan-syntax-blockers.md` — PHPStan Syntax Blockers - 2026-03-10


# PHPStan Syntax Blockers - 2026-03-10

## Contesto

Eseguendo `./vendor/bin/phpstan analyse Modules` dal root `laravel/` il risultato non si ferma a type errors: il primo blocco reale e' sintattico.

## Stato Cms osservato

- `database/Migrations/2024_01_01_000000_create_page_contents_table.php`
- `database/seeders/CmsMassSeeder.php`

Entrambi mostravano corruzione sintattica evidente:

- callback chiuse male;
- array `create([)` spezzati;
- uso di variabile `command` non definita al posto di `$this->command`.

## Ripristino applicato


### `phpstan-view-string-resolution.md` — Risoluzione Problemi PHPStan per `view-string`


# Risoluzione Problemi PHPStan per `view-string`

## Contesto

Durante il refactoring di componenti Filament e Blade (`DownloadAttachmentPlaceHolder`, `Section.php`), è emerso un errore persistente da PHPStan (Larastan) relativo al tipo `view-string`:

```
Parameter #1 $view of function view expects view-string|null, string given.
PHPDoc tag @var with type view-string is not subtype of native type non-falsy-string.
```

Questo errore si verifica perché PHPStan, nella sua analisi statica, non riesce a determinare che una stringa passata alla funzione `view()` sia effettivamente un percorso di vista valido (`view-string`), specialmente quando il percorso è costruito dinamicamente o non direttamente hardcoded.

## Problemi Identificati con Tentativi Iniziali

1.  **Cast `(string)` diretto**:

### `phpstan.md` — Configurazione PHPStan per i moduli


# Configurazione PHPStan per i moduli

## Introduzione

Per analizzare il codice nei nostri moduli, utilizziamo PHPStan con l'estensione Larastan. Inoltre, consideriamo l'utilizzo di Safe per gestire meglio gli errori nelle funzioni PHP.

## Configurazione base

Il file `phpstan.neon.dist` dovrebbe essere configurato come segue:

```neon
includes:
    - phpstan-baseline.neon
    - ../../vendor/larastan/larastan/extension.neon

parameters:
    level: 4
    paths:
        - app

### `phpstan_incremental.md` — phpstan_incremental


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-incremental.md

### `phpstanes.md` — phpstanes


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes-Modules.md

### `ponytail-audit-over-engineering.md` — Ponytail audit — Cms (over-engineering)


# Ponytail audit — Cms (over-engineering)

**Ultimo run:** 2026-06-30  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)

### `prd.md` — Cms - Product Requirements Document (PRD)


# Cms - Product Requirements Document (PRD)

> Documento vivente. Modulo Content Management System.

## 1. Purpose & Vision

Il modulo **Cms** gestisce pagine e contenuti dinamici tramite Laravel Folio, Livewire Volt e blocchi JSON. È il cuore del front-office: nessuna pagina pubblica esiste senza passare dal Cms.

**Visione**: Pagine 100% CMS-driven — contenuti in JSON, rendering via blocchi, zero controller tradizionali.

## 2. Problem Statement

Senza Cms:
- Ogni pagina richiederebbe Blade hardcoded e route manuali
- Nessuna separazione tra contenuto e presentazione
- Impossibile gestire pagine da admin senza deploy

## 3. Target Users


### `product-launch-plan.md` — product-launch-plan


See canonical documentation: ../../../Themes/docs/shared-components/PRODUCT_LAUNCH_PLAN-Modules.md

### `product-management.md` — Gestione Prodotti con Laravel Folio e Volt


# Gestione Prodotti con Laravel Folio e Volt

Questa guida spiega come implementare un sistema di gestione prodotti utilizzando Laravel Folio per il routing e Volt per la reattività dei componenti.

## Prerequisiti

- Laravel 10+
- Laravel Folio
- Laravel Volt
- Filament v3
- PHP 8.1+

## Struttura del Database

### Schema Prodotti

```php
public function up()
{

### `product-roadmap.md` — product-roadmap


See canonical documentation: ../../../Themes/docs/shared-components/PRODUCT_ROADMAP-Modules.md

### `product-strategy.md` — Cms - Product Strategy


# Cms - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 74%.

## Missione

Portare **Cms** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: gestione pagine, blocchi e routing CMS-driven.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere

### `product_management.md` — product_management


See canonical documentation: ../../../Themes/docs/shared-components/product-management.md

### `profile-public-route-resolution.md` — Profile Public Route Resolution


# Profile Public Route Resolution

## Problema

In passato la route pubblica `/it/profile/{id}` veniva trattata come se passasse dal catch-all Folio `container0.view`.
Nel tema attuale la route primaria corretta e' invece `profile.view`, dedicata.

Per i profili pubblici non si puo' assumere una lookup per `slug`:

- l'URL usa un identificatore utente (`User::id`) stringa;
- nelle installazioni locali le tabelle `profiles` possono non avere la colonna `uuid`;
- puo' mancare del tutto un record `Profile` pur esistendo l'utente.

## Regola

La route pubblica profilo deve:

1. usare una pagina Folio dedicata `profile.view`;
2. risolvere prima l'utente pubblico tramite `Modules\User\Models\User` usando l'ID presente in URL;

### `prompt-rules-link.md` — Regole per i Prompt


# Regole per i Prompt

Per le regole sui prompt, fare riferimento a [Regole Prompt nel modulo Xot](../../xot/docs/prompt_rules.md)

## Collegamenti tra versioni di PROMPT_RULES_LINK.md
* [PROMPT_RULES_LINK.md](laravel/modules/ui/docs/prompt_rules_link.md)
* [PROMPT_RULES_LINK.md](laravel/modules/lang/docs/prompt_rules_link.md)
* [PROMPT_RULES_LINK.md](laravel/modules/cms/docs/prompt_rules_link.md)

## Collegamenti tra versioni di prompt_rules_link.md
* [prompt_rules_link.md](../../ui/docs/prompt_rules_link.md)
* [prompt_rules_link.md](../../lang/docs/prompt_rules_link.md)

### `prompts/01.md` — 01


# 01

studia a fondo
https://www.berger.team/it/website/kinetisches-webdesign-bewegung-als-zentrales-designelement/
https://www.flaviobiscaldi.it/servizi/siti-web/siti-web-dinamici#:~:text=sito%20web%20dinamico-,Cosa%20sono%20i%20siti%20web%20dinamici,per%20la%20memorizzazione%20di%20dati.
https://www.evoluzioneinformatica.it/2026/02/web-design-immersivo-nel-2026-cose-e-perche-sta-cambiando-il-modo-di-progettare-i-siti/
https://www.visibilia.net/2025/01/a-cosa-servono-le-animazioni-web/
https://www.sparkinweb.com/post/micro-interazioni-sul-sito-quanto-sono-importanti/
https://hotel-webdesign.com/it/il-ruolo-dellanimazione-nel-web-design-5/
https://it.siteground.com/kb/sito-web-statico-vs-dinamico/
https://www.daimonart.it/differenza-tra-sito-statico-e-sito-dinamico/
https://gruppominelli.

### `prompts/02.md` — Prompt 02 — Filament layout obbligatorio


# Prompt 02 — Filament layout obbligatorio

## Contratto (Filament 5.x)

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

1. `resources/views/components/head.blade.php` → **obbligatorio** `@filamentStyles` (prima di `@vite` CSS tema)
2. `resources/views/components/foot.blade.php` → **obbligatorio** `@filamentScripts` (dopo notifications, prima di `@vite` JS)
3. Notifications: solo `@livewire('notifications')` — **mai** dentro `@auth`

SSoT: [filament-layout-styles-scripts.md](../bmad/filament-layout-styles-scripts.md)

## Gate

```bash
cd laravel && ./vendor/bin/pest Modules/Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php
```

### `prompts/debugbar.md` — Debugbar


# Debugbar

studia a fondo 
https://github.com/fruitcake/laravel-debugbar
https://laravelmodules.com/docs/13/getting-started/introduction

come avrai capito il file laravel/composer.json deve essere minimo e fruitcake/laravel-debugbar deve essere installato dentro un modulo, in questo caso dentro il modulo Xot, percio' nel file laravel/Modules/Xot/composer.json

poi cerca di capire come mai non si vede la debugbar dentro l'indirizzo http://127.0.0.1:8000/it/tests/homepage , voglio vedere la debugbar ! trova la soluzione , la documenti, la implementi e controlli 

### `prompts/filament.md` — Filament


# Filament

Regola: il progetto usa Filament 5.x. La documentazione di compatibilità Filament per il modulo Cms è in docs/filament-5x-compatibility.md (un solo file, nome in minuscolo con trattino). Non creare file filament_4x_compatibility.md né duplicati con underscore; per la 5.x usare filament-5x-compatibility.md.

### `prompts/theme.md` — Theme


# Theme

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

per sapere quale tema utilizza questo progetto devi leggere laravel/.env  la variabile APP_URL  vedi un dominio , devi togliere http:// o https:// , togliere anche wwww. e lasciare solo il dominio, poi explodere la stringa da "."  poi invertire l'array e poi unire con "/"  questo e' il nome della configurazione percio' devi andare a leggere base_path('config/<nome>/xra.php');
e qui trovi la variabile pub_theme  e qui c'e' scritto il nom

### `prompts/wcag.md` — Wcag


# Wcag

studia a fondo
https://www.w3.org/WAI/WCAG21/Techniques/html/H44
https://www.w3.org/WAI/WCAG21/Techniques/failures/F78
https://www.w3.org/WAI/WCAG21/Techniques/general/G195
https://www.w3.org/WAI/WCAG21/Techniques/html/H30
https://www.w3.org/WAI/WCAG21/Techniques/css/C8
https://www.w3.org/WAI/WCAG21/Techniques/failures/F78
https://www.w3.org/WAI/WCAG21/Techniques/general/G195
https://www.w3.org/WAI/WCAG21/Techniques/css/C38
https://www.w3.org/WAI/WCAG21/Techniques/general/G18
https://www.w3.org/WAI/WCAG21/Techniques/html/H98
https://www.w3.org/WAI/WCAG21/Techniques/aria/ARIA6
https://www.w3.org/WAI/WCAG21/Techniques/html/H44

poi aggiorna, studia e migliora le cartelle docs dentro i moduli e dentro i temi, poi aggiorna le tue rules, le tue memories e le tue skills 

poi in questo 

### `psr4-autoload-cleanup.md` — PSR-4 Autoload Cleanup (2026-03-09)


# PSR-4 Autoload Cleanup (2026-03-09)

## Context
- Feature test file with invalid syntax triggered Composer parser anomalies and PSR-4 warning during autoload generation.

## Decision
- Normalize test file to valid syntax and keep only essential checks for block discovery/rendering integration.

### `psr4-autoload-remediation.md` — PSR-4 Autoload Remediation (2026-03-09)


# PSR-4 Autoload Remediation (2026-03-09)

## Contesto

Warning autoload PSR-4 su file test Feature/CMS causati da pattern testuali ambigui per il parser di discovery classi.

## Intervento

1. cleanup dei commenti/pattern che possono generare match `class <token>` non intenzionali
2. mantenimento del namespace `Modules\\Cms\\Tests\\Feature`
3. nessun impatto sul comportamento funzionale dei test

## Nota

Intervento di igiene autoload: migliora signal/noise in `composer dump-autoload`.


### `quality-tooling.md` — Code Quality Tooling (CMS Module)


# Code Quality Tooling (CMS Module)

## Goals
- Individuare code smells e mantenerne la correzione senza rompere il runtime.
- Allineare stile e regole a LARAXOT e Filament v4.
- Mantenere PHPStan livello 9 a 0 errori.

## Tools
- PHPMD, Laravel Pint / PHP-CS-Fixer, Psalm (facoltativo), Actionlint.

## Riferimenti
- PHPMD: https://phpmd.org/
- JetBrains integrazioni: PHPMD/CS-Fixer/Pint/Psalm
- Gist best practices: https://gist.github.com/slayerfat/2b3cc4faf94d2863b505
- CodeRabbit: PHPMD/Actionlint

---

title: "quality tooling"

### `quality.md` — quality


See canonical documentation: ../../../Themes/docs/shared-components/quality-status-Modules.md

### `queueable-actions.md` — Queueable Actions — Cms Module Doctrine


# Queueable Actions — Cms Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php


### `readme-en.md` — 📄 Cms — English presentation


# 📄 Cms — English presentation

[![Domain-CMS](https://img.shields.io/badge/Domain-CMS%20Folio-00838F.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields

### `redundancy-audit.md` — Cms redundancy audit 2026-05-21


# Cms redundancy audit 2026-05-21

High-risk findings:
- Duplicate FQCN `Modules\Cms\View\Composers\ThemeComposer` in `app/View/Composers/ThemeComposer.php` and `resources/views/Composers/ThemeComposer.php`.
- Docs/source Blade files are mirrored under `app/docs/source/...` and `docs/source/...`.
- Footer and header components are duplicated between `components/...` and `components/blocks/...`.
- Docs contain case-only duplicates: `index.md`/`index.md`, `PRD.md`/`prd.md`, `metodi_duplicati_analisi.md` variants, and more.

Risk:
- A PHP class under `resources/views` is structurally suspicious and can be included by mistake.
- Mirrored docs/source paths make generated docs hard to trust.
- Footer/header duplicated blocks can drift in UI behavior.

Suggested cleanup order:
1. Move PHP classe

### `redundancy-report.md` — Redundancy Report — Modulo Cms


- Inventario [ridondanze cross-modulo](../wiki/reference/raccolta-funzionalita-parte-e.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report — Modulo Cms

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🟠 BaseTreeModel — Non estende Xot\BaseTreeModel

**File**: `app/Models/BaseTreeModel.php`

Implementa `HasRecursiveRelationships` e `HasRecursiveRelationshipsContract` direttamente, duplicando logica già presente in `Modules\Xot\Models\BaseTreeModel`.

**Azione suggerita**: Estendere `Xot\Models\BaseTreeModel` e aggiungere solo `MenuFactory` e `MediaCollection` specifici di Cms.

### 2. 🟠 BaseModelLang — Duplicato con Lang


### `refactoring/page-content-to-section.md` — Refactoring: Da PageContent a Section


# Refactoring: Da PageContent a Section

## Motivazione
Il modello `PageContent` è stato rinominato in `Section` per riflettere meglio il suo scopo effettivo:

1. **Chiarezza Semantica**:
   - `PageContent` suggeriva contenuto di pagina
   - `Section` riflette meglio l'idea di sezioni riutilizzabili (header, footer, etc.)
   - Evita confusione con il modello `Page`

2. **Allineamento con HTML5**:
   - `<section>` è un elemento HTML5 standard
   - Riflette meglio la semantica web moderna
   - Migliora la comprensione per gli sviluppatori

3. **Separazione delle Responsabilità**:
   - `Page` gestisce le pagine complete
   - `Section` gestisce sezioni riutilizzabili
   - Chiara distinzione tra i due concetti

### `registerisabled-implementation.md` — registerisabled-implementation


See canonical documentation: ../../../Themes/docs/shared-components/register-disabled-implementation.md

### `research.md` — User Research - Cms Module


# User Research - Cms Module

## Insights
- Gli sviluppatori preferiscono pattern consistenti basati su XotBase.
- La mancanza di tipi forti aumenta il tempo di debug del 30%.

### `responsive/guidelines.md` — Linee Guida Responsive Design


# Linee Guida Responsive Design

## Introduzione
Il design responsive è fondamentale per il successo di un sito web moderno, considerando che il 50% del traffico web proviene da dispositivi mobili.

## Principi Fondamentali

### 1. Approccio Mobile First
- **Priorità al Mobile**
  - Design iniziale per schermi piccoli
  - Progressivo miglioramento per desktop
  - Focus su contenuti essenziali

- **SEO Optimization**
  - Google predilige siti mobile-friendly
  - Indicizzazione mobile-first
  - Performance come fattore di ranking

### 2. Struttura Responsive

### `risorse-ui-ux.md` — Risorse per UI/UX e Frontend Development in il progetto


# Risorse per UI/UX e Frontend Development in il progetto

Questo documento raccoglie le migliori risorse per UI/UX design e frontend development che possono essere utilizzate per migliorare l'interfaccia utente e l'esperienza complessiva del progetto il progetto.

## Indice
1. [Refactoring UI](#refactoring-ui)
2. [UXPin e Design Consistency](#uxpin-e-design-consistency)
3. [Awwwards](#awwwards)
4. [CSS-Tricks](#css-tricks)
5. [Smashing Magazine](#smashing-magazine)
6. [Frontend Mentor](#frontend-mentor)
7. [Best Practices per UI/UX](#best-practices-per-uiux)
8. [Tailwind CSS Plus](#tailwind-css-plus)
9. [Applicazione Pratica in il progetto](#applicazione-pratica-in-<nome progetto>)

## Refactoring UI

[Refactoring UI](https://www.refactoringui.com/) è una risorsa creata dagli sviluppator

### `risorse_ui_ux.md` — risorse_ui_ux


See canonical documentation: ../../../Themes/docs/shared-components/risorse-ui-ux.md

### `roadmap/00-INDEX.md` — Cms Module - Roadmap


# Cms Module - Roadmap

> Content Management System: blocks, pagine multi-lingua, Folio/Volt.

## Indice

- [Stato attuale](status.md)
- [Tasks](tasks.md)
- [Visione e fasi](phases.md)

## Dettaglio

- [Current State](../wiki/reference/raccolta-storie-e-requisiti-parte-b.md#01-current-state-811aadb00c)
- [Goals](../wiki/reference/raccolta-storie-e-requisiti-parte-b.md#02-goals-7e5101f2fd)
- [Workstreams](../wiki/reference/raccolta-storie-e-requisiti-parte-b.md#03-workstreams-054ff2df00)
- [Milestones](../wiki/reference/raccolta-storie-e-requisiti-parte-b.md#04-milestones-43de9a6aa3)
- [Risks](../wiki/reference/raccolta-storie-e-requisiti-parte-b.md#05-risks-a3c00940d0)

## Metriche rapide

### `roadmap/00-overview.md` — Roadmap overview (Module Cms)


# Roadmap overview (Module Cms)

## Scope

## Goals

## Non-goals

### `roadmap/01-current-state.md` — Current State - Cms


# Current State - Cms

## Baseline

- Stato attuale documentato nei file `docs/` del Modulo.
- Presenza di roadmap strutturata in sotto-file.
- Necessita verifica periodica di coerenza tra codice e documentazione.

## Immediate checks

1. Coerenza tra regole architetturali e implementazione runtime.
2. Coerenza tra naming, namespace e percorsi view/traduzioni.
3. Copertura test minima per i flussi critici.

### `roadmap/01-now.md` — Now (Module Cms)


# Now (Module Cms)

## Stabilization

## Bugfixes

## Quality gates

### `roadmap/02-goals.md` — Goals - Cms


# Goals - Cms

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

### `roadmap/02-next.md` — Next (Module Cms)


# Next (Module Cms)

## Features

## Refactors

### `roadmap/03-later.md` — Later (Module Cms)


# Later (Module Cms)

## Longer-term ideas

### `roadmap/03-workstreams.md` — Workstreams - Cms


# Workstreams - Cms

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


### `roadmap/04-milestones.md` — Milestones - Cms


# Milestones - Cms

## M1 Documentation Baseline

- `roadmap.md` allineato e `docs/roadmap/` completo.
- Link relativi verificati.

## M2 Operational Readiness

- Checklist incident response disponibile.
- Procedure di recovery validate sui casi principali.

## M3 Regression Safety

- Test minimi sui flussi critici in esecuzione regolare.
- Riduzione regressioni ricorrenti.

### `roadmap/04-risks.md` — Risks and dependencies (Module Cms)


# Risks and dependencies (Module Cms)

## Risks

## Dependencies

### `roadmap/05-risks.md` — Risks - Cms


# Risks - Cms

## Top Risks

1. Drift tra documentazione e comportamento runtime.
2. Regressioni introdotte da fix rapidi non verificati.
3. Dipendenze incrociate non documentate.

## Mitigations

1. Aggiornare docs insieme ai fix di codice.
2. Usare checklist pre-merge e post-fix.
3. Mantenere un set di file canonici per diagnosi rapida.

### `roadmap/chaos-readiness.md` — CMS Chaos Readiness - 2026-03-02


# CMS Chaos Readiness - 2026-03-02

## Scope
- Hardened view resolution and theme composer type-safety.
- Validated `Modules/Cms` with PHPStan after fixes.

## Completed
- Fixed static analysis issues on guest layout and theme composer.
- Verified CMS module passes PHPStan level configuration.

## Next Chaos Steps
- Inject invalid theme names and verify graceful fallback.
- Inject malformed block payloads and verify non-fatal rendering.
- Add regression tests for template/theme resolver edge cases.

### `roadmap/current-state.md` — current-state


See canonical documentation: ../../../../Themes/docs/shared-components/01-current-state-Modules.md

### `roadmap/features/documentation.md` — Documentazione CMS


# Documentazione CMS

## Stato
- **Completamento**: 70%
- **Priorità**: Media
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Struttura Base (100%)
- [x] Organizzazione cartelle docs
- [x] README principale
- [x] Collegamenti tra documenti
- [x] Formattazione markdown

### 2. Guide Principali (100%)
- [x] Guida installazione
- [x] Guida configurazione
- [x] Guida sviluppatori

### `roadmap/goals.md` — goals


See canonical documentation: ../../../../Themes/docs/shared-components/02-goals-Modules.md

### `roadmap/later.md` — later


See canonical documentation: ../../../../Themes/docs/shared-components/03-later.md

### `roadmap/milestones.md` — milestones


See canonical documentation: ../../../../Themes/docs/shared-components/04-milestones-Modules.md

### `roadmap/next.md` — next


See canonical documentation: ../../../../Themes/docs/shared-components/02-next-Modules.md

### `roadmap/now.md` — now


See canonical documentation: ../../../../Themes/docs/shared-components/01-now-Modules.md

### `roadmap/overview.md` — overview


See canonical documentation: ../../../../Themes/docs/shared-components/00-overview.md

### `roadmap/phases.md` — Visione e fasi - Cms Module


# Visione e fasi - Cms Module

## Visione

Gestione contenuti dinamici con sistema blocks, pagine multi-lingua, menu gerarchici e integrazione Folio/Volt.

## Fasi (da definire)

- Consolidamento sistema blocks
- Estensione test Folio/Volt
- Versioning pagine

### `roadmap/risks.md` — risks


See canonical documentation: ../../../../Themes/docs/shared-components/04-risks-Modules.md

### `roadmap/roadmap-q4.md` — CMS Module Roadmap (2025 Q4)


# CMS Module Roadmap (2025 Q4)

## Vision & Scope
- Robust content system (sections/blocks), Filament v4 management, theme-ready outputs.

## Key Outcomes
- 0 PHPStan errors
- Content JSON conventions enforced (see `config/local/.../sections/*.json`)
- Filament resources using Xot patterns

## Milestones
- [ ] Validate content section schemas & docs
- [ ] Align resources to `XotBaseResource` patterns
- [ ] Improve tests for page builder flows

## Acceptance Criteria
- Static analysis clean, docs reflect structure and flows

### `roadmap/status.md` — Stato attuale - Cms Module


# Stato attuale - Cms Module

## Funzionalità

- **Pagine dinamiche** con slug-based routing e content blocks JSON
- **Sistema Blocks** modulare (Paragraph, Navigation, Newsletter, Logo, Social, Links)
- **Menu gerarchici** con `HasRecursiveRelationships`
- **Modelli Sushi** per configurazione e moduli (no database)
- **FolioVoltServiceProvider** per routing file-based multi-lingua
- **DTOs** Wireable per Livewire (BlockData, FooterData, HeadernavData)
- **Integrazione Filament** per admin content management

## Note

- Buona copertura test (91 file)
- 10 suppressioni PHPStan da risolvere
- Sistema blocks funzionante ma estensibile

### `roadmap/tasks.md` — Tasks - Cms Module


# Tasks - Cms Module

| # | Task | Priorità | % |
|---|------|----------|---|
| 1 | Ridurre suppressioni PHPStan (10) | Alta | 0% |
| 2 | Completare sistema blocks | Alta | 60% |
| 3 | Migliorare test Folio/Volt routing | Media | 40% |
| 4 | Consolidare documentazione (315 file) | Media | 20% |
| 5 | Implementare versioning pagine | Bassa | 0% |

### `roadmap/workstreams.md` — workstreams


See canonical documentation: ../../../../Themes/docs/shared-components/03-workstreams.md

### `roadmap--renamed.md` — 🎯 CMS MODULE - ROADMAP 2025


# 🎯 CMS MODULE - ROADMAP 2025

**Modulo**: Cms ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: LOW  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

title: "roadmap renamed"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap renamed"
issues: []
discussions: []
## 🎯 MODULE OVERVIEW

### `roadmap-.md` — Cms Module Roadmap 2026


# Cms Module Roadmap 2026

## 📚 Sacred Philosophy: "Content is King, Structure is Queen"

**Zen Principle**: The Cms module embodies the art of **structured creativity** - where content flows freely within organized architectural patterns. Perfect CMS architecture enables infinite creative expression while maintaining data consistency, performance, and multi-tenant isolation.

## 🎯 Mission Statement

Transform content management from a technical constraint into a **creative superpower**, providing:
- **Structured Flexibility**: Rich block-based content with translation support
- **Multi-Tenant Intelligence**: Perfect content isolation with shared templates
- **Performance Excellence**: Fast content delivery with intelligent caching
- **Developer Joy**: Intuitive APIs for content creation 

### `roadmap-2025.md` — roadmap-2025


See canonical documentation: ../../../Themes/docs/shared-components/roadmap--renamed.md

### `roadmap-and-issues.md` — Cms Module - Roadmap & Optimization


# Cms Module - Roadmap & Optimization

**Modulo**: Cms (Content Management System)
**Data Analisi**: 1 Ottobre 2025
**Status PHPStan**: ✅ 0 errori (Level 9)
**Status Generale**: ✅ ECCELLENTE

---

title: "roadmap and issues"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap and issues"
issues: []
discussions: []
## ✅ COMPLETEZZA: 90%


### `roadmap-complete.md` — 🗺️ ROADMAP COMPLETA - Modulo CMS


# 🗺️ ROADMAP COMPLETA - Modulo CMS

## 📊 Business Logic

### Scopo Principale
Il modulo **CMS** (Content Management System) gestisce tutti i contenuti dinamici della piattaforma FixCity: pagine, sezioni, blocchi, menu e navigazione. È il sistema che permette agli amministratori di creare e gestire i contenuti senza toccare il codice.

### Architettura Content
- **Pagine**: Contenitori principali (/chi-siamo, /servizi, etc.)
- **Sezioni**: Raggruppamenti logici di contenuti
- **Blocchi**: Unità atomiche di contenuto riutilizzabili
- **Storage**: JSON-based per flessibilità e performance

---

title: "roadmap complete"
type: note
tags: [documentation]
created: 2026-09-26

### `roadmap-q1-alternative.md` — roadmap-q1-alternative


See canonical documentation: ../../../Themes/docs/shared-components/roadmap-Modules.md

### `roadmap-q1.md` — Cms Module - Content Management Roadmap


# Cms Module - Content Management Roadmap

**Data**: 2026-01-31
**Status**: 🟡 In Progress (75% Completato)
**Priorità**: Alta
**Obiettivo**: 100% completamento con advanced blocks, SEO e versioning

---

title: "roadmap q1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap q1"
issues: []
discussions: []
## 📊 Stato Attuale


### `routing-frontoffice.md` — Routing Frontoffice (Cms)


# Routing Frontoffice (Cms)

- Tutte le rotte pubbliche (homepage, pagine, login, prediction markets, ecc.) sono gestite tramite Folio e Volt.
- Non inserire MAI rotte frontoffice in routes/web.php.
- Per le regole generali vedere anche ../Xot/docs/routing-best-practices.mdc.

### `rules-index.md` — Rules Index


# Rules Index

This module follows the global Laraxot coding standards.

- [Coding Standards](../../../../docs/laraxot-coding-standards.md)
- [CMS Theme Template Runtime Architecture](../wiki/reference/raccolta-interfaccia.md#cms-theme-template-runtime-architecture-e84eee3177) - Canonical runtime rules and anti-regression guardrails for theme/template/CMS.
- [Template Theme CMS Reference](../wiki/reference/raccolta-interfaccia-parte-c.md#template-theme-cms-reference-2ac81afc57) - Canonical runtime map for troubleshooting.
- [Package Dependency Chaos Map](../wiki/reference/raccolta-funzionalita-parte-d.md#package-dependency-chaos-map-726eb1c339) - Package-level risk map for CMS runtime.
- [Dependency Intelligence](../wiki/reference/raccolta-funzionalita-parte-b.md#dependency-intelligence-535a24e29f) - Vincoli modulo e versioni installate dal lock corrente.
- [Chaos Monkey Recovery Playbook](../wiki/reference/raccolta-funzionalita-parte-a.md#chaos-monkey-recovery-playbook-bf225f879b) - Recovery protocol for template/theme/CMS faults.
- [Composer Packages Study Rules](..

### `rules-testing-no-migrate-fresh.md` — rules-testing-no-migrate-fresh


See canonical documentation: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md

### `safe.md` — Utilizzo di Safe nel Progetto il progetto


# Utilizzo di Safe nel Progetto il progetto

## Introduzione

[Safe](https://github.com/thecodingmachine/safe) è una libreria che fornisce versioni sicure delle funzioni PHP native. Queste funzioni lanciano eccezioni anziché restituire `false` in caso di errore, rendendo il codice più sicuro e più facile da leggere.

## Installazione

Per installare Safe nel progetto, eseguire:

```bash
composer require thecodingmachine/safe
```

## Utilizzo Base

### Prima (senza Safe)

```php

### `script-placement-governance.md` — Script Placement Governance


# Script Placement Governance

## Regola

Gli script standalone di supporto, manutenzione, quality, import/export o generazione dati non devono vivere dentro `laravel/Modules/*`.

Il loro posto corretto e' una sottocartella di `bashscripts/` nel repository root.

## Applicazione al modulo Cms

- `generate_test_data.php` non appartiene al runtime del modulo.
- Il path corretto e' `bashscripts/cms/generate_test_data.php`.
- Le docs del modulo possono documentarne l'uso, ma non devono piu` referenziare `Modules/Cms/generate_test_data.php` come posizione valida.

## Motivo tecnico

- I moduli Laravel devono contenere codice di runtime, test, asset e documentazione di dominio.
- Gli script standalone hanno bootstrap e ciclo di vita operativo diversi.
- Tenerli sotto `bashscripts/` evita dipend

### `script-placement-rules.md` — script-placement-rules


See canonical documentation: ../../../Themes/docs/shared-components/script_placement_rules.md

### `section-management.md` — Gestione Sezioni


# Gestione Sezioni

## Introduzione
Il modello `Section` permette di gestire sezioni riutilizzabili del sito come header, footer, sidebar e altri blocchi di contenuto. Ogni sezione può contenere diversi tipi di blocchi ed è completamente personalizzabile.

## Struttura

### Modello Section
```php
class Section extends BaseModel
{
    use HasTranslations;
    use SushiToJsons;

    public $translatable = [
        'name',
        'blocks'
    ];


### `section_management.md` — section_management


See canonical documentation: ../../../Themes/docs/shared-components/section-management.md

### `sections/footer-section.md` — Footer Section


# Footer Section

## Struttura

### 1. Blade Template
```blade
{{-- Themes/One/resources/views/components/sections/footer.blade.php --}}
<footer {{ $attributes->merge(['class' => 'bg-gray-900 text-white']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @foreach($blocks as $block)
            <x-dynamic-component
                :component="'cms::blocks.' . $block->type"
                :data="$block->data"
            />
        @endforeach
    </div>
</footer>
```


### `sections/header-section.md` — Header Section


# Header Section

## Struttura
L'header è una sezione che contiene vari blocchi di navigazione e contenuto.

## Esempio di Configurazione
```json
{
    "name": "Header Principale",
    "type": "header",
    "blocks": [
        {
            "name": "Logo",
            "type": "logo",
            "data": {
                "view": "pub_theme::components.blocks.logo",
                "src": "patient::images/logo.svg",
                "alt": "{{ config('app.name') }}",
                "width": 150,

### `sections/header.md` — Sezione Header


# Sezione Header

## Panoramica
La sezione header è un componente fondamentale che gestisce la navigazione principale del FrontOffice. Viene renderizzata iterando i blocchi definiti in JSON e includendo le relative Blade:

```blade
@props(['section', 'blocks'])
@php
  $locale = app()->getLocale();
  $componentsBlocks = is_array($blocks) && isset($blocks[$locale]) ? $blocks[$locale] : $blocks;
@endphp

<header {{ $attributes->merge([ ... ]) }}>
  @foreach($componentsBlocks as $block)
    @include($block->view, $block->data)
  @endforeach
</header>
```


### `sections/header_language_avatar_implementation.md` — header_language_avatar_implementation


See canonical documentation: ../../../../Themes/docs/shared-components/header-language-avatar-implementation-Modules.md

### `sections/header_language_selector_with_flags.md` — header_language_selector_with_flags


See canonical documentation: ../../../../Themes/docs/shared-components/header-language-selector-with-flags-Modules.md

### `sections/header_language_user_dropdown.md` — header_language_user_dropdown


See canonical documentation: ../../../../Themes/docs/shared-components/header-language-user-dropdown.md

### `sections/index-legacy.md` — Indice della Documentazione - Sezioni CMS

<!-- ponytail: variante legacy con contenuto duplicato/divergente dal canonico index.md, conservata per non perdere link storici. Consolidare manualmente e poi rimuovere. -->

# Indice della Documentazione - Sezioni CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#sections-2212cf9680)
- [Gestione Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [Implementazione nell'UI](../../../ui/docs/sections/index.md)
- [Implementazione nel Tema One](../../../../themes/one/docs/sections/index.md)

## Panoramica
Le sezioni sono componenti strutturali che compongono le pagine del sito. Ogni sezione può contenere diversi blocchi

### `sections/index_1.md` — Indice della Documentazione - Sezioni CMS


# Indice della Documentazione - Sezioni CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#sections-2212cf9680)
- [Gestione Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../docs/collegamenti-documentazione.md)
- [Implementazione nell'UI](../../../UI/docs/sections/index.md)
- [Implementazione nel Tema One](../../../../Themes/One/docs/sections/index.md)

## Panoramica
Le sezioni sono componenti strutturali che compongono le pagine del sito. Ogni sezione può contenere diversi blocchi e viene definita tramite file JSON di configurazione.

## Sezioni Principali

### Header
- [Header](./header.md) - Documentazione generale dell'header

### `sections.md` — Sezioni


# Sezioni

## Indice
1. [Introduzione](#introduzione)
2. [Struttura delle Sezioni](#struttura-delle-sezioni)
3. [Gestione dei Contenuti](#gestione-dei-contenuti)
4. [Integrazione con i Blocchi](#integrazione-con-i-blocchi)
5. [Best Practices](#best-practices)

## Introduzione

Le sezioni sono i contenitori principali per i blocchi di contenuto . Ogni sezione rappresenta un'area specifica della pagina e può contenere uno o più blocchi.

## Struttura delle Sezioni

### Configurazione JSON
Le sezioni sono definite in file JSON nella directory `/laravel/config/local/<nome progetto>/database/content/sections/`. Ogni sezione ha questa struttura:

```json

### `seo-keting-integration.md` — SEO & Marketing Integration - Module Roadmap


# SEO & Marketing Integration - Module Roadmap

**Date**: February 6, 2026
**Status**: Planning Phase
**Priority**: High

---

title: "seo keting integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "seo keting integration"
issues: []
discussions: []
## Executive Summary

This document outlines how SEO optimization, multilingual support, inbound marketing, and AdSense integration should be distributed across modules following Laraxot architecture principles.

### `serializable-closure-error-resolution-.md` — Serializable Closure Error Resolution - Complete Guide


# Serializable Closure Error Resolution - Complete Guide

> 
> **Error Type**: Laravel Serializable Closure TypeError  
> **Severity**: Critical (blocks page access)  
> **Status**: RESOLVED ✅

## 🚨 Error Description

```
Cannot access offset of type Laravel\SerializableClosure\Serializers\Native in isset or empty
```

### Stack Trace Key Points
- **File**: `vendor/laravel/framework/src/Illuminate/Routing/MiddlewareNameResolver.php:26`
- **Trigger**: Laravel Folio routing with serialized closures
- **Context**: Multi-language page routing (`/it/pages/contacts`)

## 🔍 Root Cause Analysis

### `serializable-closure-error-resolution.md` — serializable-closure-error-resolution


See canonical documentation: ../../../Themes/docs/shared-components/serializable-closure-error-resolution-.md

### `site-replication-report.md` — Site Replication Report: Marco Sottana TechPlanner


# Site Replication Report: Marco Sottana TechPlanner

## Status: COMPLETED

---

title: "site replication report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "site replication report"
issues: []
discussions: []
## Objective

Replicate the target website https://lightseagreen-dogfish-560272.hostingersite.com/ into our local Laravel environment at http://127.0.0.1:8000/it with improvements in SEO, GDPR compliance, and inbound marketing capabilities.

---

### `siti-ispirazioni-web-design.md` — Ispirazioni di Web Design per il progetto


# Ispirazioni di Web Design per il progetto

Questo documento raccoglie analisi e ispirazioni dai migliori esempi di web design che possono guidare lo sviluppo dell'interfaccia utente di il progetto.

## Indice
1. [Introduzione](#introduzione)
2. [Siti Web Ispirazioni](#siti-web-ispirazioni)
3. [Principi di Design da Implementare](#principi-di-design-da-implementare)
4. [Applicazione a il progetto](#applicazione-a-<nome progetto>)
5. [Conclusioni](#conclusioni)

## Introduzione

Un design web efficace è fondamentale per creare un'esperienza utente memorabile. Secondo le statistiche, ogni giorno vengono lanciati circa 180.000 nuovi siti web, rendendo essenziale distinguersi attraverso un design che non sia solo esteticamente piacevole, ma anche funzionale e rappresentativo dell'identità de

### `siti-ispirazioni-webesign.md` — siti-ispirazioni-webesign


See canonical documentation: ../../../Themes/docs/shared-components/siti-ispirazioni-web-design.md

### `siti-referenza-ui-ux.md` — Siti di Riferimento per UI/UX in Ambito Sanitario


# Siti di Riferimento per UI/UX in Ambito Sanitario

Questo documento elenca siti web e applicazioni in ambito sanitario che possono servire come ispirazione per il design UI/UX di il progetto, evidenziando elementi di design particolarmente riusciti.

## Struttura di riferimento per l'analisi

Per ogni sito, vengono valutati i seguenti aspetti:
1. **Navigazione e IA**: struttura delle informazioni e usabilità
2. **Design visivo**: layout, tipografia, colori
3. **Elementi interattivi**: componenti UI e microinterazioni
4. **Responsive design**: adattabilità a diversi dispositivi
5. **Accessibilità**: conformità a standard WCAG

## Portali Sanitari Nazionali

### Fascicolo Sanitario Elettronico 2.0
- **URL**: [FSE 2.0](https://www.fascicolosanitario.gov.it/)
- **Punti di forza**: 
  - Orga

### `siti_referenza_ui_ux.md` — siti_referenza_ui_ux


See canonical documentation: ../../../Themes/docs/shared-components/siti-referenza-ui-ux.md

### `sprint-planning.md` — sprint-planning


See canonical documentation: ../../../Themes/docs/shared-components/SPRINT_PLANNING-Modules.md

### `sprint.md` — Sprint Planning Meeting - Cms Module


# Sprint Planning Meeting - Cms Module

## DoD (Definition of Done)
- [ ] PHPStan Level 10 OK.
- [ ] Pest OK.
- [ ] Pint OK.
- [ ] Docs Updated.

### `standard-ui-components.md` — Standard UI Components in il progetto


# Standard UI Components in il progetto

> **Nota**: Questo documento è una copia sincronizzata di [/docs/implementazione/standard_ui_components.md](../../../../../docs/implementazione/standard_ui_components.md)
>
> Per modifiche, aggiornare il file originale e sincronizzare le modifiche qui.

## Perché utilizzare i componenti Filament

### 1. Coerenza e Manutenibilità
- I componenti Filament sono progettati per essere coerenti in tutto il framework
- Garantiscono un'esperienza utente uniforme
- Facilitano la manutenzione del codice

### 2. Funzionalità Avanzate
- I componenti Filament includono funzionalità predefinite come:
  - Gestione dello stato
  - Validazione
  - Accessibilità
  - Responsive design

### `stories/0007-cms-phpstan-fix.story.md` — BMAD Story - Cms PHPStan Fix


# BMAD Story - Cms PHPStan Fix
Date: Sun Sep  6 04:36:00 PM CEST 2026
Status: TODO - da processare con swarm

### `stories/0008-cms-page-show-not-widget.story.md` — 12.1: Page/Show non è un Filament widget


# 12.1: Page/Show non è un Filament widget

**Story ID:** 12.1
**Epic:** 12 — Livewire → Filament widget, modulo Cms
**Slug:** cms-page-show-not-widget
**Status:** approved (story di verdetto, non di implementazione — nessun codice da scrivere)

> Solo documentazione. **Nessun PHP toccato in questa story.**

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#56](https://github.com/laraxot/module_cms_fila5/issues/56) | issue |
| [#57](https://github.com/laraxot/module_cms_fila5/discussions/57) | discussion |

```bash
gh -R laraxot/module_cms_fila5 issue create --title "12.1 Page/Show non convertire a widget" --body "Canon: laravel/Modules/Cms/docs/bmad/livewire-inventory.md"
```

### `stories/0004-archive-convention-decision.story.md` — Archive Convention Decision (Story 18-2)


# Archive Convention Decision (Story 18-2)

## Context

Epic 18 ("Sincronizzazione Drift + Dedup Docs") requires consolidating and
deduplicating documentation spread across 6+ modules (Ui, Job, AI, Cms, Xot,
Lang, etc.). A critical blocker: **what is the canonical convention for archived
docs?**

Currently, two conventions exist in parallel:

1. **`docs/_archive/`** — underscore-prefixed, signals "meta/internal" by convention
   (used in other contexts: `_bmad/`, `_components.json`, etc.).
2. **`docs/archive/`** — plain name, possibly `.gitignore`d or not depending on
   intent.

**This story blocks story 18-3** ("Implement Dedup + Archive Strategy"), which
needs an agreed convention before proceeding.


### `stories/0009-resolve-git-conflicts-and-phpstan.story.md` — Story 6.1: Resolve Git Merge Conflicts + PHPStan Fixes — Cms Module


# Story 6.1: Resolve Git Merge Conflicts + PHPStan Fixes — Cms Module

**Status**: docs-md-clean (2026-11-23); PHP/test ancora da chiudere se marker residui nel codice  
**Module**: Cms (independent .git)  
**PHPStan errors**: 16 (all parse-blocking merge conflicts) — baseline storica  
**Effort**: small  
**Owned by**: coordinamento multi-agente

## Coordinamento docs 2026-11-23

Sweep `Modules/Cms/docs`: **58** file ripuliti, grep `.md` a **0**. Vedi [0012-cms-merge-conflict-resolution.story.md](../stories/0012-cms-merge-conflict-resolution.story.md).

## Problem

PHPStan bootstrap blocked by unresolved git merge conflicts in 3 files. All errors are `phpstan.parse` non-ignorable syntax errors from merge markers (`<<<<<<<`, `=======`, `>>>>>>>`).

## Affected Files

### 1. app/Filament/Forms/Components/Dow

### `stories/0001-phpstan-paramtype-coverage.story.md` — CMS-7.1 — Param type mancanti nel modulo Cms


# CMS-7.1 — Param type mancanti nel modulo Cms

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (base) | https://github.com/laraxot/base_techplanner_fila5/issues/55 |
| Issue (module_cms_fila5) | https://github.com/laraxot/module_cms_fila5/issues/51 |

## User story

Come **maintainer del modulo Cms**,
voglio **ogni parametro di metodo e closure tipizzato nativamente**,
così che **il gate full-tree `phpstan analyse Modules` torni verde senza toccare i `.neon`**.

## Contesto

Story coordinatrice: `Modules/Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md`.


### `stories/0010-cms-deprecation-fix.story.md` — Cms.Deprecation-Fix: Spatie LaravelData v5 Migration


# Cms.Deprecation-Fix: Spatie LaravelData v5 Migration

**Story ID:** Cms.Deprecation-Fix
**Epic:** Cms — PHPStan Quality
**Slug:** laravel-data-v5-migration
**Status:** backlog

## Story

As a **CI/CD pipeline**,
I want **deprecated DataCollection methods migrated to Laravel collections**,
so that **code is ready for Spatie\LaravelData v5**.

## Acceptance Criteria

1. `filter()` on DataCollection replaced with `filter()` on Laravel collection
2. `each()` on DataCollection replaced with `each()` on Laravel collection
3. PHPStan returns 0 errors on Cms module
4. Tests still pass

### `stories/0011-bmad-mod-root-cleanup.story.md` — bmad-mod-root-cleanup.story


=== BMAD Story ===
- Spostati file .md dalla root in docs/ per rispettare regola max 6
- Moduli interessati: Cms, Gdpr, Notify, UI, Xot

### `stories/0012-cms-merge-conflict-resolution.story.md` — Story: Cms module merge conflict resolution + phpstan


# Story: Cms module merge conflict resolution + phpstan

Status: docs-markers-done (PHP/test conflicts: vedi anche `0009-resolve-git-conflicts-and-phpstan.story.md`)
Module: Modules/Cms (independent .git)
Context: 6 files modified; merge conflict with laraxot/dev on: DownloadAttachmentPlaceHolder.php, PublicProfileRouteTest.php, HeaderNavJsonTest.php, HomepageContentManagementTest.php. Resolve conflicts keeping both modifications, then full quality gate.
Dependencies: None (already merged from remote)
Owner: AI Agent (BMAD sprint)

## Coordinamento 2026-11-23 — docs markers

- Scope: `laravel/Modules/Cms/docs` — zero marker di merge nei `.md`.
- Puliti **58** file con conflitti annidati (`.merge_file_*`); preferenza link lowercase; FO layout invariato: sempre `@filamentStyles` / `@filament

### `stories/0003-cms-mixed-type-reduction.story.md` — Cms — Riduzione uso di `mixed`


# Cms — Riduzione uso di `mixed`

## Contesto

Convenzione di progetto (root `CLAUDE.md`): "cerchiamo di non usare mixed, quando lo
troviamo cerchiamo di sostituirlo con qualcosa di adeguato". Il modulo Cms aveva ~71 file
con `mixed` (native type-hint o docblock). Task best-effort ("dove possibile"), non 100%
di copertura.

## Cosa e' stato trovato

`grep -rnE '\bmixed\b' Modules/Cms --include="*.php"` -> 71 file. Di questi, solo un
sottoinsieme aveva `mixed` come **native type-hint reale** (parametro/return type di
funzione, non dentro un commento `@property`/`@method`); il resto sono docblock
`@property`/`@method static` auto-generati da ide-helper che rispecchiano le firme di
`Illuminate\Database\Eloquent\Builder` o colonne JSON traducibili — fuori scope per
narrowing (romperebbero la 

### `stories/0021-cms-module-bmad-setup.story.md` — Cms Module BMAD Setup


# Cms Module BMAD Setup

## Overview
Initial BMAD documentation setup for the Cms module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/Cms/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on Cms module (currently 22 mixed errors)
- [ ] Pint --dirty passes

## Notes
Module has 2 Controllers that may need refactoring to Filament widgets.
22 `mixed` type errors need resolution.

### `stories/0013-cms-root-md-file-limit-audit.story.md` — Cms root .md file limit audit


# Cms root .md file limit audit

## Fase BMAD

Dev (esecuzione diretta di una regola di igiene gia' definita, nessuna nuova feature).

## Contesto

Regola canonica: `bashscripts/ai/wiki/rules/module-theme-root-md-files-limit.md` — root di
`laravel/Modules/<Nome>/` deve avere **0** `.txt` e **max 6** `.md`. Verificato con
`find laravel/Modules/Cms -maxdepth 1 -iname '*.md' | wc -l` = **16** file (soglia superata di 10),
`.txt` = 0 (gia' conforme).

I 16 file .md in root erano quasi tutti relitti di una precedente sincronizzazione automatica
(commit `a77095a7 cms: sync docs + fix after agent AI work`, 2026-09-06) che aveva importato file
di skeleton del package pubblico `laraxot/module_cms_fila5` (`.github/workflows`, `CHANGELOG.md`,
`license-renamed.md`, ecc.) insieme a report/appunti generati da 

### `stories/0014-continuation.story.md` — Cms Module — Continuation Task

# Cms Module — Continuation Task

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

### `stories/0018-dcp-101-guardie-json-asset-manifest.story.md` — DCP-101: guardie su JSON, asset e manifest


# DCP-101: guardie su JSON, asset e manifest

## Richiesta (2026-10-13)
Gli incidenti del giorno (500 "CMS content collision", PNG a 0 byte dopo `npm run copy`, manifest e JSON non allineati) si trovavano solo guardando la pagina.
Servono test che li facciano emergere nel codice, senza database ne' HTTP. Realizza in parte DCP-09 (guardia JSON) e DCP-08 (asset senza 0 byte).

## Test
File: `laravel/Modules/Cms/tests/Unit/Content/ContentIntegrityGuardTest.php` (Pest, solo filesystem; radice = `dirname(__DIR__, 5)` = `laravel/`).

| Guardia | Incidente che protegge | Cosa lo fa fallire |
|---|---|---|
| (a) nessuno slug duplicato nella stessa cartella `content/pages` (tutti i `config/*/*` e `Modules/*/config`) | `homepage.json` + `tests.homepage.json` (poi `risultati-ricerca`) con lo stesso 

### `stories/0019-dcp-41-url-to-json-resolver.story.md` — DCP-41: da URL a JSON


# DCP-41: da URL a JSON

## Richiesta (2026-10-13)
`/it/tickets/create` non ha e non deve avere `tests.tickets-create.json`: usa `laravel/config/local/fixcity/database/content/pages/tickets.create.json`. Capire il perche', dove si e' sbagliato e impedire che si ripeta.

## Analisi
- Slug = segmenti dell'URL. Pagina generica `[container0]/[slug0]`: `<container0>.<slug0>` (`tickets.create`). Pagina `pages/tests/[slug].blade.php`: `tests.<slug>`, `/it/tests` = `tests.index`.
- Il "tests" in `pub_theme::components.blocks.tests.ticket-crea` e' una cartella di view dei blocchi, non uno slug.
- L'errore: un doc/story (dcp-22, `fil-tickets-create-filament-wizard-parity`) ha citato un JSON `tests.tickets-create`; i risultati QMD piu' in alto descrivevano la sandbox `/it/tests/segnalazione-crea` (J

### `stories/0020-disclaimer-verification.story.md` — Verifica Disclaimer


# Verifica Disclaimer

## Obiettivo

Verificare che tutti i disclaimer legali siano presenti e corretti in tutti i canali del ristorante digitale: pagine web, email di notifica, PDF scontrini/fatture, e stampa ticket.

## Canali da Verificare

### 1. Email (Modulo Notify)

File: `laravel/Modules/Notify/resources/views/mail/promotion.blade.php`

- Linea 54-58: `{{ $disclaimer }}` è inserito se definito, ma **nessun valore di default** è fornito
- Linea 60-64: i termini sono presenti (`notify::mail.promotion.terms`)
- **Manca**: disclaimer standard per comunicazioni commerciali (art. 7 D.Lgs. 196/2009 + art. 13 GDPR)
- **Manca**: link a privacy policy e a informativa sui cookie

### 2. Pagine Web (Modulo Cms)


### `stories/0001-docs-index-audit.story.md` — CMS-docs — Audit indice documentazione


# CMS-docs — Audit indice documentazione

## Cosa e' stato trovato

`Modules/Cms/docs/` contiene 1166 file `.md` (570 in radice, ~596 nelle sottocartelle). La radice e' fortemente inquinata da duplicati: 136 cluster di varianti dello stesso contenuto (differenze di case, `_` vs `-`, suffissi `-1`/`_1`/`-old`/`-old2`/`-renamed`, date nel nome, e alcuni nomi corrotti da un probabile bug di script di rinomina passato, es. `filament-resourcelines.md`, `iconesign.md`, `phpstanes.md`). `docs/index.md` e `docs/index.md` erano stub placeholder auto-generati vuoti.

## Cosa e' stato fatto

Creato/aggiornato `docs/index.md` come indice di navigazione per argomento (Design Comuni, Homepage/blocchi, Filament, Folio/Volt, PHPStan/qualita, Testing, Prodotto/roadmap, UX, Governance, Architettura, ecc.),

### `stories/0025-head-sixteen-parity-closeout.story.md` — [STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live


# [STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live

## Scopo

Chiudere la migrazione del `<head>` di Sixteen su `<x-cms::head>` (story madre
`0024-head-sixteen-layout-migration.story.md`): risolvere la regressione di parita' trovata dal diff a 128 URL,
eseguire lo sweep di parita' H-5 completo e riportare verdi i cancelli `LG-03`/`LG-04` del go-live gate.

## Perche' (il senso)

La testa scritta a mano emetteva canonical e hreflang **su ogni pagina**, incluse quelle `noindex`
(`x-layouts.seo-links`). Il componente Cms le emette solo sulle pagine indicizzabili: e' SEO-coerente
(`noindex` sconsiglia la canonicalizzazione) ma e' una **divergenza non coperta da nessuna decisione approvata**
e fa fallire `LG-03`/`LG-04` (DCP-166, 12 su 48). Finche' non si decide, il gate resta r

### `stories/0022-homepage-audit-story.md` — Homepage Audit Story

# Homepage Audit Story

## User Job + Success State
Come visitatore del sito, voglio una homepage chiara, veloce e moderna che mi mostri subito le informazioni principali, con accesso rapido alle sezioni del portale, per avere un'esperienza utente fluida e trovare rapidamente ciò che cerco.

## Screen Inventory
- **Header**: Logo, menu principale, ricerca
- **Hero section**: Titolo principale, call-to-action primaria
- **Featured content**: Ultimi articoli, segnalazioni attive, KPI in evidenza
- **Sidebar/Secondary**: Link rapidi, categorie
- **Footer**: Navigazione, contatti, link utili

## Token Constraints (from DESIGN.md)
- **Palette**: Accento `forest #1E6B50`, neutri tintati `paper #F6F4EE`, `ink #22302A`
- **Typography**: Testata `Spline Sans 700–800`, corpo `IBM Plex Sans 400/1rem-

### `stories/0005-phpstan-cms-fix.md` — Problema


## Problema
PHPStan errors in Modules/Cms

## Solution
1. Analyze with phpstan
2. Fix pattern errors
3. Verify with phpmd + phpinsights + pest
4. Git sync

## Fix applicato — subagent-ai-gdpr-cms (2026-09-10)

- File: `Modules/Cms/tests/Unit/Actions/ResolvePageActionTest.php` (righe 19 e 23)
- Errore: `ignore.unmatchedIdentifier` (non-ignorable) — due commenti
  `@phpstan-ignore method.notFound` sopra `$this->skipTest(...)` non coprivano più
  nessun errore reale: `skipTest()` è un metodo reale definito in
  `Modules/Xot/tests/XotBaseTestCase.php:130`, quindi l'ignore era diventato stale.
- Fix: rimossi i due commenti `@phpstan-ignore method.notFound` ormai inutili, lasciato
  invariato il codice sottostante (le due chiamate a `skipTest(...)`).
- Verifica: `cd laravel && ./vendor/bin/phps

### `stories/0017-phpstan-cleanup-cms.dev.md` — [DEV] PHPStan cleanup modulo Cms


# [DEV] PHPStan cleanup modulo Cms

## Technical Plan

1. Per ogni file: leggere cosa deve fare, `grep` dei chiamanti, `git log -S` per capire se la variabile "mai letta" era logica persa.
2. Codice di produzione: correggere la funzionalita' (fallback email), rimuovere solo il codice davvero morto, tipizzare.
3. Test: ogni `$x = ...` mai letto diventa un'asserzione di comportamento verificabile **leggendo il codice** (i test non sono eseguibili qui).
4. Enum: nessuna costante di insieme di valori nel gruppo; l'enum esistente (`AttachmentDiskEnum`) aveva traduzioni mancanti.
5. Docs: write-back in `docs/actions/page-resolution-pipeline.md` e indice.

## Files to Modify

Produzione (`app/`): `Actions/BuildPageSchemaAction.php`, `Support/PageSchemaBuilder.php` (duplicato, stessa correzione),

### `stories/0017-phpstan-cleanup-cms.story.md` — [STORY] PHPStan cleanup modulo Cms


# [STORY] PHPStan cleanup modulo Cms

## User Request

> sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti.

Gruppo Cms: 111 errori in 51 file (`laravel/Modules/Cms/**`). Nessun file spostato o cancellato, nessun `phpstan.neon`/baseline toccato.

## Analysis

Il modulo Cms gestisce pagine/sezioni/blocchi (`BlockData`, `HasBlocks`, `x-page`). Gli errori non erano cosmetici:
la maggior parte dei "variabile mai letta" nei test erano test **senza asserzione** (creavano l'oggetto e finivano li').

| Area | Cosa doveva fare | Cosa mancava / era sbagliato |
|------|------------------|-------------------------------|
| `BuildPageSchemaAction` / `PageSchemaBuilder` | JSON-LD `Per

### `stories/0015-phpstan-fix-1788762467.story.md` — phpstan-fix-1788762467.story



### `stories/0016-phpstan-fix-1788768735.story.md` — phpstan-fix-1788768735.story



### `stories/0026-phpstan-safe-preg-stringable.story.md` — PHPStan: Safe\preg_replace e stringhe


# PHPStan: Safe\preg_replace e stringhe

`Safe\preg_replace` dichiara `string|array` anche per un input stringa. I punti del modulo che subito dopo usavano il risultato come stringa
ora passano da `Str::of(...)->replaceMatches(...)->toString()`. Motivazione e elenco completo sono nella story omonima di Xot.

### `stories/0010-placeholder-translations-cleanup.story.md` — Via le traduzioni segnaposto dai file di lingua


# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.

### `stories/0027-untranslated-detail-pages-indexing.story.md` — [STORY] Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang


# [STORY] Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang

**Discussione (decisioni e alternative scartate):** [#95](https://github.com/laraxot/theme_sixteen_fila5/discussions/95), complementare a [#93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93) (head SEO, D-1..D-7).

## Fase BMAD

**Analysis** chiusa con misura; **decisione aperta** (PO). Nessun codice scritto. Origine: difetto `F-07` dell'audit anonimo del front office
([story madre](../../../../Themes/Sixteen/docs/stories/0028-front-office-production-readiness-audit.story.md)). La story di chiusura dell'head
([head-sixteen-parity-closeout](../stories/0025-head-sixteen-parity-closeout.story.md)) lo cita in una riga come «decisione di prodotto separata»: questa è quella decisione. ECC: `seo-specialist` come 

### `stories/0006-xotbaseresourcetable-model-audit-cms-batch-marco.story.md` — Cms — XotBaseResourceTable model audit (batch cms-batch-marco)


# Cms — XotBaseResourceTable model audit (batch cms-batch-marco)

## Contesto

Batch di audit cross-modulo su tutte le classi `abstract class X extends
XotBaseResourceTable`: aggiungere `protected static string $model`, verificare
`getTableColumns()` contro lo schema reale, migliorie UX additive a basso rischio.
Questo modulo (Cms) ha 5 file nello scope.

## Task 1 — `protected static string $model`

All'apertura del batch, i 5 file risultavano gia' modificati (non committati) nel working
tree con la property `protected static string $model = X::class;` aggiunta subito dopo
l'apertura della classe, con `use` corretto in testa al file. Verificato che il valore
coincide con quello autorevole dichiarato nella Resource sorella (`protected static
?string $model = X::class;`):

| Table | Model 

### `strategy.md` — Product Strategy Doc - Cms Module


# Product Strategy Doc - Cms Module

## Strategic Pillars
- **Agnosticismo**: Il modulo non deve dipendere da logiche di business specifiche di altri moduli.
- **Qualità**: Conformità rigorosa a PHPStan Level 10.
- **Riuso**: Ogni azione deve essere atomica e riutilizzabile.

### `struttura-layout-componenti-blade-saluteora.md` — Struttura dei Layout e Componenti Blade in il progetto


# Struttura dei Layout e Componenti Blade in il progetto

Questo documento analizza in dettaglio la struttura dei layout e dei componenti Blade utilizzati in il progetto, con particolare attenzione all'architettura a cascata dei layout e all'integrazione con Filament e Livewire.

## Indice
1. [Architettura dei Layout](#architettura-dei-layout)
2. [Componenti UI](#componenti-ui)
3. [Integrazione Filament](#integrazione-filament)
4. [Integrazione Livewire](#integrazione-livewire)
5. [Best Practices](#best-practices)

## Architettura dei Layout

il progetto utilizza un'architettura a cascata per i layout, con tre livelli principali:

### 1. Layout Base (main.blade.php)

Il layout `main.blade.php` è il layout principale che fornisce la struttura HTML di base:


### `struttura-moduli-laravel.md` — Struttura dei Moduli Laravel in il progetto


# Struttura dei Moduli Laravel in il progetto

## Struttura Corretta dei Moduli

Ogni modulo in il progetto segue una struttura specifica che rispetta le convenzioni di Laravel Modules. È fondamentale comprendere questa struttura per evitare errori di implementazione.

### Struttura Base di un Modulo

```
/laravel/Modules/NomeModulo/
├── app/                           # Directory principale per il codice del modulo
│   ├── Console/                   # Comandi console
│   ├── Contracts/                 # Interfacce
│   ├── Filament/                  # Componenti Filament
│   │   ├── Pages/                 # Pagine Filament
│   │   ├── Resources/             # Risorse Filament
│   │   └── Widgets/               # Widget Filament
│   ├── Http/                      # Controller, Middleware, R

### `struttura-route-e-viste.md` — Struttura delle Route e Viste in il progetto


# Struttura delle Route e Viste in il progetto

## Indice
1. [Introduzione](#introduzione)
2. [Stack Tecnologico](#stack-tecnologico)
3. [Struttura delle Viste](#struttura-delle-viste)
4. [Mappatura tra URL e File](#mappatura-tra-url-e-file)
5. [Esempi Pratici](#esempi-pratici)
6. [Errori Comuni e Soluzioni](#errori-comuni-e-soluzioni)

## Introduzione

Questo documento descrive la struttura delle route e delle viste nel progetto il progetto, con particolare attenzione alla relazione tra URL, route e file di vista. Comprende anche una guida per identificare correttamente i file corrispondenti a specifiche route.

## Stack Tecnologico

il progetto utilizza un mix di tecnologie moderne per il frontend e il backend:

- **Laravel**: Framework PHP di base

### `struttura_layout_componenti_blade_saluteora.md` — struttura_layout_componenti_blade_saluteora


See canonical documentation: ../../../Themes/docs/shared-components/struttura-layout-componenti-blade-saluteora.md

### `struttura_moduli_laravel.md` — struttura_moduli_laravel


See canonical documentation: ../../../Themes/docs/shared-components/struttura-moduli-laravel.md

### `struttura_route_e_viste.md` — struttura_route_e_viste


See canonical documentation: ../../../Themes/docs/shared-components/struttura-route-e-viste.md

### `task-completare-sistema-blocks.md` — Task: Completare Sistema Blocks - Cms


# Task: Completare Sistema Blocks - Cms

**Modulo**: Cms
**Priorita'**: Alta
**Completamento**: 60%

---

title: "task completare sistema blocks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task completare sistema blocks"
issues: []
discussions: []
## Descrizione

Il sistema blocks e' funzionante con 7 tipi (Paragraph, Navigation, Newsletter, Logo, Actions, SocialLinks, Links) ma necessita estensione per coprire tutte le esigenze del tema Meetup.

### `task-consolidare-documentazione.md` — Task: Consolidare Documentazione - Cms


# Task: Consolidare Documentazione - Cms

**Modulo**: Cms
**Priorita'**: Media
**Completamento**: 20%

---

title: "task consolidare documentazione"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task consolidare documentazione"
issues: []
discussions: []
## Descrizione

315 file docs con duplicati e naming violations da consolidare.

### `task-ridurre-phpstan-suppressioni.md` — Task: Ridurre Suppressioni PHPStan Inline - Cms


# Task: Ridurre Suppressioni PHPStan Inline - Cms

**Modulo**: Cms
**Priorita'**: Alta
**Completamento**: 0%

---

title: "task ridurre phpstan suppressioni"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task ridurre phpstan suppressioni"
issues: []
discussions: []
## File Coinvolti

| File | Suppressioni | Tipo |

### `task-test-folio-volt-routing.md` — Task: Test Folio/Volt Routing - Cms


# Task: Test Folio/Volt Routing - Cms

**Modulo**: Cms
**Priorita'**: Media
**Completamento**: 40%

---

title: "task test folio volt routing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task test folio volt routing"
issues: []
discussions: []
## Descrizione

Il FolioVoltServiceProvider gestisce routing multi-lingua con Folio ma mancano test end-to-end per verificare che le pagine vengano servite correttamente.

### `task-versioning-pagine.md` — Task: Implementare Versioning Pagine - Cms


# Task: Implementare Versioning Pagine - Cms

**Modulo**: Cms
**Priorita'**: Bassa
**Completamento**: 0%

---

title: "task versioning pagine"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task versioning pagine"
issues: []
discussions: []
## Descrizione

Le pagine CMS non hanno versioning. Aggiungere revisioni per permettere rollback e audit trail dei contenuti.

### `taste-skill-config.md` — Taste-Skill Config — CMS Homepage

# Taste-Skill Config — CMS Homepage

## Design Read (before anything)
Homepage = landing page / redesign (preserve brand, modernize). Direction: editorial / ledger / exp. material (DESIGN.md tokens `forest #1E6B50` + `paper #F6F4EE`).

## Three Dials (per taste-skill Section 1)
- DESIGN_VARIANCE: 7 (moderate asymmetry, editorial grid)
- MOTION_INTENSITY: 3 (subtle hover/focus, reduced-motion fallback)
- VISUAL_DENSITY: 5 (medium — KPI + featured, not cockpit)

## Anti-Features (banned — per taste-skill v2 / UX discipline)
- NO glassmorphism (`backdrop-filter`)
- NO gradient orbs / purple glow
- NO neon-on-dark
- NO default-card (`rounded-2xl shadow-lg` untouched)
- NO 1px gray border (`border-zinc`/`gray` default)
- NO tracked-out eyebrow (ALL-CAPS meta dots)
- NO tinted near-black (`#0B0B

### `technologies.md` — Tecnologie


# Tecnologie

Questo documento descrive le tecnologie principali utilizzate nel modulo CMS.

## Core

### Laravel 11.x
- Framework PHP moderno e robusto
- Architettura MVC
- Eloquent ORM
- Blade templating
- [Documentazione Laravel](https://laravel.com/docs)

### Filament 3.x
- Pannello amministrativo
- Form builder
- Table builder
- Widget system
- [Documentazione Filament](https://filamentphp.com/docs)

### `temi.md` — Struttura dei Temi in il progetto


# Struttura dei Temi in il progetto

## Panoramica

Nel progetto il progetto, i temi sono componenti di presentazione separati dai moduli funzionali. Questa separazione è fondamentale per mantenere una chiara distinzione tra logica di business e presentazione.

## Posizionamento Corretto

I temi devono essere posizionati nella directory `laravel/Themes/` e **NON** nella directory Modules.

### Struttura Corretta
```
laravel/
├── Modules/           # Componenti funzionali
│   ├── Xot/
│   ├── User/
│   └── ...
└── Themes/            # Componenti di presentazione
    └── One/           # Tema principale

### `template-theme-cms-reference.md` — Template, Theme, CMS - Runtime Reference


# Template, Theme, CMS - Runtime Reference

Consolidated reference for real runtime behavior of the frontoffice rendering system.

## Rendering Pipeline (Request -> HTML)

```text
HTTP GET /it/... 
  -> Laravel app kernel
  -> Folio page in active theme (index, [slug], [container0], [container0]/[slug0])
  -> PageSlugMiddleware
  -> <x-layouts.app>
  -> <x-page side="content" ... />
  -> Page::getBlocksBySlug(slug, side)
  -> SushiToJsons reads tenant JSON pages
  -> HasBlocks::compile() + BlockData
  -> optional ResolveBlockQueryAction (data.query)
  -> @include($block->view, $block->data)
  -> pub_theme::components.blocks.*

### `template-theme-cms-runtime-architecture.md` — Template, Theme, and CMS Runtime Architecture


# Template, Theme, and CMS Runtime Architecture

## Overview

This document describes the complete runtime architecture of the Template, Theme, and CMS systems in the LaravelPizza project. It covers the complete flow from configuration to rendered pages.

## Architecture Components

### 1. Configuration Layer

#### 1.1 XotData Configuration

**Location:** `laravel/config/local/laravelpizza/xra.php`

```php
return [
    'main_module' => 'Meetup',      // Primary business logic module
    'pub_theme' => 'Meetup',         // Active frontend theme
    'register_pub_theme' => true,    // Enable theme registration

### `test-smtp-page.md` — Test SMTP in il progetto


# Test SMTP in il progetto

> Gli screenshot di questa pagina sono stati rimossi, e non vanno rifatti.
> Mostravano il form compilato con la configurazione in uso, password SMTP compresa:
> una cattura finita in tre repository pubblici ha esposto le credenziali di un account
> Mailtrap (base_quaeris_fila5#284). Da quella issue la password non entra più nello
> stato del form, ma una pagina che mostra host, porta e utente di un server di posta
> reale non è comunque qualcosa da pubblicare in un'immagine.

È possibile testare una qualsiasi configurazione SMTP tramite questa pagina di test.

Il sistema rileverà in automatico la configurazione di default — **tranne la password**,
che va digitata ogni volta — ma si potrà benissimo cambiarla in modo da provarne altre.

Inserite le varie imposta

### `test-test2025.md` — Test2025 08 28


# Test2025 08 28

_File vuoto, nessun contenuto._

### `test.md` — Test


# Test

_File vuoto, nessun contenuto._

### `test111.md` — Test111


# Test111

_File vuoto, nessun contenuto._

### `test2.md` — Test2


# Test2

_File vuoto, nessun contenuto._

### `test222.md` — Test222


# Test222

_File vuoto, nessun contenuto._

### `test3.md` — Test3


# Test3

_File vuoto, nessun contenuto._

### `test_smtp_page.md` — test_smtp_page


See canonical documentation: ../../../Themes/docs/shared-components/test-smtp-page.md

### `testing/naming-conventions.md` — Convenzioni di Naming per i Test - Modulo Cms


# Convenzioni di Naming per i Test - Modulo Cms

## Riferimento Principale

Per la documentazione completa delle convenzioni di naming dei test, consultare:
- [../../../../../docs/testing/naming-conventions.md](../../../../../docs/testing/naming-conventions.md)

## Applicazione al Modulo Cms

### Duplicati Eliminati nel Modulo Cms

**Data:** Ottobre 2025
**Duplicati trovati e eliminati:** 12 file (il modulo più interessato!)

**Path:** `Modules/Cms/tests/Feature/Auth/`

```
authenticationtest.php              → mantiene AuthenticationTest.php
emailverificationtest.pest.php      → mantiene EmailVerificationTest.pest.php

### `testing-business-behavior-update-summary-short.md` — 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule


# 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule

## REGOLA SUPREMA IMPLEMENTATA

**IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!**

Ho aggiornato TUTTO il sistema di memoria e documentazione per cristallizzare questa regola fondamentale.

## MANTRA UNIVERSALE IMPLEMENTATO

🔥 **"COMPORTAMENTO BUSINESS, NON IMPLEMENTAZIONE"** 🔥

## AGGIORNAMENTI COMPLETATI

### 🧠 Memoria AI
- ✅ **Memory ID: 6914055** - Aggiornata con la regola suprema
- ✅ Regola impostata come ASSOLUTA e non negoziabile

### 📁 Laravel AI Guidelines

### `testing-business-behavior-update-summary.md` — 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule


# 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule

## REGOLA SUPREMA IMPLEMENTATA

**IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!**

Ho aggiornato TUTTO il sistema di memoria e documentazione per cristallizzare questa regola fondamentale.

## MANTRA UNIVERSALE IMPLEMENTATO

🔥 **"COMPORTAMENTO BUSINESS, NON IMPLEMENTAZIONE"** 🔥

## AGGIORNAMENTI COMPLETATI

### 🧠 Memoria AI
- ✅ **Memory ID: 6914055** - Aggiornata con la regola suprema
- ✅ Regola impostata come ASSOLUTA e non negoziabile

### 📁 Laravel AI Guidelines

### `testing-guidelines.md` — Cms Module - Testing Guidelines


# Cms Module - Testing Guidelines

## Testing Framework Requirements

### Environment Configuration
All tests MUST use `.env.testing` configuration:
```env
APP_ENV=testing
DB_CONNECTION=sqlite
DB_DATABASE=<nome progetto>_data_test
```

### Pest Framework Usage
All tests MUST be written in Pest format. Convert any PHPUnit tests to Pest syntax.

## Business Logic Test Coverage

### 1. Page Model Tests


### `testing-homepage-content-management-fix.md` — Fix: HomepageContentManagementTest - Redirect Behavior


# Fix: HomepageContentManagementTest - Redirect Behavior

**Problema**: Test fallisce con "Expected status code [200] but received 302"
**Principio**: Il sito funziona, quindi il test deve essere corretto per riflettere il comportamento reale

## 🔍 Analisi del Problema

### Errore Originale
```
Expected response status code [200] but received 302.
Failed asserting that 302 is identical to 200.
```

### Causa
- La rotta `/` in `Modules/Cms/routes/web.php` fa un redirect a `/{locale}` (riga 17)
- Il test si aspetta status 200 su `/`, ma riceve 302 (redirect)
- Il sito funziona correttamente con questo comportamento

### Comportamento Reale

### `testing-individual-folio-routes-fix.md` — Fix: IndividualFolioRoutesTest - Path Corrections


# Fix: IndividualFolioRoutesTest - Path Corrections

**Problema**: Test fallisce con path errati per file JSON
**Principio**: Il sito funziona, quindi il test deve essere corretto per riflettere il comportamento reale

## 🔍 Analisi del Problema

### Errore Originale
- Test usa path `config/local/<nome progetto>/database/content/pages/home.json`
- Path reale è `config/local/laravelpizza/database/content/pages/home.json`
- Il placeholder `<nome progetto>` non viene sostituito

### Causa
- Test scritti con placeholder generico invece di path reale
- Il sito funziona con path `config/local/laravelpizza/`

### Comportamento Reale
Il progetto usa:
- Path: `config/local/laravelpizza/database/content/pages/home.json`

### `testing-registration-widget.md` — Testing the RegistrationWidget (Filament / Livewire)


# Testing the RegistrationWidget (Filament / Livewire)

This document explains the **why** and **how** of the dedicated Pest test-suite stored in
`Modules/Cms/tests/Feature/Auth/RegisterTypeWidgetTest.php`.

## Goals

1. Verify that the `RegistrationWidget` mounts correctly for every user type that
   allows self-registration (`canRegister() === true`).
2. Ensure each registration Blade page (`/{locale}/auth/{type}/register`) actually
   embeds the Livewire widget.
3. Keep **Cms** completely independent from the concrete User models of the
   *<main module>* module by always relying on the `XotData` abstraction layer.
4. Avoid destructive database operations – no `RefreshDatabase`, no truncation –
   the test-suite must work with the real **MySQL** dataset configured in
   `.env.testing`.

### `testing-renamed.md` — Cms Module Testing Guide


# Cms Module Testing Guide

## Overview

This module follows the project's [testing guidelines](testing.md) and uses Pest PHP as the testing framework.

## Test Structure

```
tests/
  Feature/    # Feature tests
  Unit/       # Unit tests
  Pest.php    # Module-specific Pest configuration
  TestCase.php # Base test case for the module
```

## Writing Tests

### Authentication Tests

### `testing-rules.md` — testing-rules


See canonical documentation: ../../../Themes/docs/shared-components/testing-rules-Modules.md

### `testing_business_behavior_update_summary.md` — 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule


# 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule

## REGOLA SUPREMA IMPLEMENTATA

**IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!**

Ho aggiornato TUTTO il sistema di memoria e documentazione per cristallizzare questa regola fondamentale.

## MANTRA UNIVERSALE IMPLEMENTATO

🔥 **"COMPORTAMENTO BUSINESS, NON IMPLEMENTAZIONE"** 🔥

## AGGIORNAMENTI COMPLETATI

### 🧠 Memoria AI
- ✅ **Memory ID: 6914055** - Aggiornata con la regola suprema
- ✅ Regola impostata come ASSOLUTA e non negoziabile

### 📁 Laravel AI Guidelines

### `testing_registration_widget.md` — Testing the RegistrationWidget (Filament / Livewire)


# Testing the RegistrationWidget (Filament / Livewire)

This document explains the **why** and **how** of the dedicated Pest test-suite stored in
`Modules/Cms/tests/Feature/Auth/RegisterTypeWidgetTest.php`.

## Goals

1. Verify that the `RegistrationWidget` mounts correctly for every user type that
   allows self-registration (`canRegister() === true`).
2. Ensure each registration Blade page (`/{locale}/auth/{type}/register`) actually
   embeds the Livewire widget.
3. Keep **Cms** completely independent from the concrete User models of the
   *<main module>* module by always relying on the `XotData` abstraction layer.
4. Avoid destructive database operations – no `RefreshDatabase`, no truncation –
   the test-suite must work with the real **MySQL** dataset configured in
   `.env.testing`.

### `tests/architecture-aration-rules.md` — Architecture Separation Rules - Test Strategy


# Architecture Separation Rules - Test Strategy

## 🚨 **REGOLA CRITICA: Separazione Architettuale**

**MAI** mescolare architetture diverse in un singolo test file. Ogni architettura ha la sua responsabilità e il suo pattern di test.

## 📊 **Architetture Separate**

### 1. **Laravel Folio Pages**
- **File Test**: `{PageName}Test.php`
- **Target**: Route e rendering pagina
- **Focus**: UI, middleware, layout, elementi

```php
// ✅ ESEMPIO: LoginTest.php
test('login page can be rendered', function () {
    get('/it/auth/login')
        ->assertStatus(200)
        ->assertSee('logo-v2.png')

### `tests/architecture-separation-rules.md` — architecture-separation-rules


See canonical documentation: ../../../../Themes/docs/shared-components/architecture-aration-rules.md

### `tests/learnings-summary.md` — Learnings Summary - Implementation Test Registrazione ✅ RISOLTO


# Learnings Summary - Implementation Test Registrazione ✅ RISOLTO

## 🎯 Mission Accomplished

Durante l'implementazione dei test per la registrazione con tipo dinamico, abbiamo **completato con successo** due test complessi e **risolto completamente** il problema delle helper functions duplicate:

1. **RegisterTypeTest.php** - Test della pagina Laravel Folio `[type]/register.blade.php` ✅
2. **RegisterTypeWidgetTest.php** - Test del widget Filament `RegistrationWidget` ✅
3. **🔧 Helper Functions Centralization** - Risolto problema funzioni duplicate ✅

## 📊 Results Summary

### **🎉 PROBLEMA FUNZIONI DUPLICATE RISOLTO**

**Prima** (❌ ERRORE):
```bash
Fatal error: Cannot redeclare Modules\Cms\Tests\Feature\Auth\generateUniqueEmail()
(previously declared in LoginTest.php:19) in LoginVoltTest.p

### `tests/learnings-sumy.md` — learnings-sumy


See canonical documentation: ../../../../Themes/docs/shared-components/learnings-summary.md

### `tests/login-test-architecture-fixed.md` — Login Test Architecture - PROBLEMA RISOLTO ✅


# Login Test Architecture - PROBLEMA RISOLTO ✅

## 🎯 Executive Summary

Il **problema architetturale grave** nel LoginTest.php è stato **risolto completamente**. Il modulo Cms ora è neutrale e indipendente da <nome progetto>, seguendo correttamente l'architettura modulare Laraxot.

## ❌ **Problema Originale**

```php
// ❌ ERRATO: Dipendenze dirette al modulo <nome progetto>
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Admin;
use Modules\<nome progetto>\Enums\UserTypeEnum;
```

**Violazione**: Il modulo Cms dipendeva direttamente da <nome progetto>, violando il principio di indipendenza modulare.


### `tests/login-test-implementation.md` — Login Test Implementation - Modulo Cms


# Login Test Implementation - Modulo Cms

## 🎯 Overview

Implementazione completa dei test per la funzionalità di login basata su:
- **Laravel Folio** per la pagina
- **Livewire Volt** per reattività
- **LoginWidget** del modulo User (Filament)
- **STI (Single Table Inheritance)** per i tipi di utente
- **Factory avanzate** del modulo <nome progetto>

## 📋 Test Coverage Completo

### 1. **Login Page Rendering** (3 test)
- ✅ **Rendering Base**: Verifica status 200 e elementi chiave
- ✅ **Elementi UI**: Logo, widget Livewire, link password reset
- ✅ **Middleware Guest**: Redirect utenti autenticati

### 2. **LoginWidget Component** (3 test)

### `tests/login-vs-loginwidget-analysis.md` — Login vs LoginWidget - Analisi Architetturale Approfondita


# Login vs LoginWidget - Analisi Architetturale Approfondita

## 🚨 **ERRORE GRAVE IDENTIFICATO**

Ho commesso un **errore di analisi superficiale** mescolando due architetture completamente diverse in un unico test file.

## 📊 **Architetture Separate**

### 1. **Login Page** (`/it/auth/login`)

**Tecnologia**: Laravel Folio + Livewire Volt
**Location**: `laravel/Themes/One/resources/views/pages/auth/login.blade.php`

```php
<?php
use function Laravel\Folio\{middleware, name};
middleware(['guest']);
name('login');
?>

### `tests/pestphp-best-practices.md` — PestPHP Best Practices - Modulo Cms


# PestPHP Best Practices - Modulo Cms

## 🎯 Overview

Durante l'implementazione dei test per `RegisterTypeTest` e `RegisterTypeWidgetTest`, abbiamo identificato **pattern vincenti** e **anti-pattern critici** per PestPHP nel progetto <nome progetto>.

## ✅ Struttura File Corretta

### **Header Standard**
```php
<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\User\Filament\Widgets\RegistrationWidget;
use Modules\Xot\Datas\XotData;

uses(\Modules\Xot\Tests\TestCase::class);

### `tests/register-type-test-implementation.md` — Register Type Test Implementation - Modulo Cms


# Register Type Test Implementation - Modulo Cms

## 🎯 Overview

Implementazione completa dei test per la funzionalità di registrazione con tipo dinamico basata su:
- **Laravel Folio** per la gestione delle pagine con parametri dinamici `[type]`
- **Livewire Volt** per la reattività del componente
- **RegistrationWidget** del modulo User (Filament)
- **STI (Single Table Inheritance)** per i tipi di utente
- **PestPHP** per una sintassi moderna e leggibile

## 📋 Test Coverage Completo

### 1. **Page Rendering Tests** (4 test)
- ✅ **Rendering Base**: Verifica status 200 per diversi tipi
- ✅ **Elementi UI**: Logo, widget Livewire, intestazioni dinamiche
- ✅ **Middleware Guest**: Redirect utenti autenticati
- ✅ **Route Parametrica**: Validazione parametro `[type]`


### `tests/registration-widget-test-strategy.md` — RegistrationWidget Test Strategy - Modulo Cms ✅ IMPLEMENTATO


# RegistrationWidget Test Strategy - Modulo Cms ✅ IMPLEMENTATO

## 🎯 Overview Strategico

Il `RegistrationWidget` è un componente **critico dell'architettura** che gestisce la registrazione utenti con **tipo dinamico**. Questo documento definisce la strategia completa per testarlo efficacemente nel modulo Cms.

## 🏗️ Architettura del RegistrationWidget

### **Componenti Chiave**
```php
namespace Modules\User\Filament\Widgets;

class RegistrationWidget extends XotBaseWidget
{
    // Type-driven dynamic behavior
    public string $type;           // doctor, patient, admin
    public string $resource;       // Risolto dinamicamente via XotData
    public string $model;          // Modello target per la registrazione
    public array $data = [];       // Form data container

### `tests/widget-test-patterns.md` — Widget Test Patterns - Gold Standard


# Widget Test Patterns - Gold Standard

## 🏆 **Pattern Vincente Confermato**

Dopo test approfonditi, abbiamo stabilito il **Gold Standard** per i test widget Filament in Laraxot <nome progetto>.

## ✅ **RegisterTypeWidgetTest.php - Modello di Riferimento**

**Risultato**: 9/9 test passati (100% successo) in 4.44s senza warning

### 🎯 **Struttura Vincente**

```php
<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\User\Filament\Widgets\RegistrationWidget;

### `tests-pages-block-bridge.md` — Tests Pages Block Bridge


# Tests Pages Block Bridge

## Problema risolto

Le pagine `tests.*` del CMS non erano realmente assenti in termini di slug JSON. Il problema era più sottile:
- gli slug esistevano
- molte `data.view` puntavano però a blocchi non presenti nel tema
- il rendering quindi falliva a runtime

## Causa

Il layer contenuti e il layer tema erano fuori sync.

La regola corretta resta:

`pub_theme::components.blocks.<tipo>.<blade>`

Quando il CMS dichiara una view, il tema deve avere quel file. Se manca, la pagina diventa di fatto non navigabile anche se il JSON esiste.


### `theme-build-process.md` — Processo di Build del Tema in il progetto


# Processo di Build del Tema in il progetto

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

Questo documento fornisce una panoramica del processo di build e pubblicazione del tema principale di il progetto. Per una documentazione più dettagliata, consultare il [documento completo nel modulo CMS](../wiki/reference/raccolta-interfaccia-parte-c.md#theme-build-process-492d34212d).

## Comandi Principali

Il tema principale di il progetto ("One") richiede due step separati per compilare e pubblicare le modifiche:



### `theme-compilation-1.md` — Compilazione e Pubblicazione dei Temi


# Compilazione e Pubblicazione dei Temi

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Temi](#architettura-dei-temi)
- [Processo di Compilazione](#processo-di-compilazione)
- [Processo di Pubblicazione](#processo-di-pubblicazione)
- [Configurazione di Vite](#configurazione-di-vite)
- [Gestione delle Dipendenze](#gestione-delle-dipendenze)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## Introduzione

Questo documento descrive il processo di compilazione e pubblicazione dei temi utilizzati nell'applicazione. I temi sono basati su Vite e Tailwind CSS e richiedono un processo di compilazione specifico per generare i file CSS e JavaScript ottimizzati per la produzione.

## Architettura dei Temi

I temi sono organizzati in directory separate all'int

### `theme-compilation.md` — Compilazione e Pubblicazione dei Temi


# Compilazione e Pubblicazione dei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Temi](#architettura-dei-temi)
- [Processo di Compilazione](#processo-di-compilazione)
- [Processo di Pubblicazione](#processo-di-pubblicazione)
- [Configurazione di Vite](#configurazione-di-vite)
- [Gestione delle Dipendenze](#gestione-delle-dipendenze)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## Introduzione

### `theme-compilation_1.md` — Compilazione e Pubblicazione dei Temi


# Compilazione e Pubblicazione dei Temi

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Temi](#architettura-dei-temi)
- [Processo di Compilazione](#processo-di-compilazione)
- [Processo di Pubblicazione](#processo-di-pubblicazione)
- [Configurazione di Vite](#configurazione-di-vite)
- [Gestione delle Dipendenze](#gestione-delle-dipendenze)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## Introduzione

Questo documento descrive il processo di compilazione e pubblicazione dei temi utilizzati nell'applicazione. I temi sono basati su Vite e Tailwind CSS e richiedono un processo di compilazione specifico per generare i file CSS e JavaScript ottimizzati per la produzione.

## Architettura dei Temi

I temi sono organizzati in directory separate all'int

### `theme-vite-manifest-workflow.md` — Theme Vite Manifest Workflow


# Theme Vite Manifest Workflow

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

Quando una Blade usa:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/<ThemeName>')
```

Laravel non usa `public/build/manifest.json`, ma:

```text
public_html/themes/<ThemeName>/manifest.json
```

### `theme_build_process.md` — theme_build_process


See canonical documentation: ../../../Themes/docs/shared-components/theme-build-process.md

### `themes/assets-troubleshooting.md` — Risoluzione Problemi con Assets dei Temi


# Risoluzione Problemi con Assets dei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> [!NOTE]
> Questo documento è collegato alla documentazione principale in `/docs/VITE_ASSETS_TROUBLESHOOTING.md`

## Errori Comuni

### Manifest Vite non trovato
```
Illuminate\Foundation\ViteException
Unable to locate file in Vite manifest: resources/css/app.css.
```


### `themes/assets.md` — Gestione degli Assets dei Temi


# Gestione degli Assets dei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Documentazione Dettagliata

- [Tema One - Gestione Assets](../../../themes/one/docs/theme-assets.md)
- [Tema One - Processo di Build](../../../themes/one/docs/build-process.md)
- [Tema One - Assets](../../../themes/one/docs/assets.md)

## Punti Critici

1. **Script di Build**
   - Lo script `copy` è FONDAMENTALE per il funzionamento dei temi
   - Non deve mai essere rimosso o modificato senza comprensione com

### `themes/phpstan-assets-analysis.md` — Analisi PHPStan - Gestione Assets dei Temi


# Analisi PHPStan - Gestione Assets dei Temi

> [!NOTE]
> Questo documento è correlato a:
> - [Documentazione PHPStan generale](../phpstan.md)
> - [Troubleshooting Assets](../wiki/reference/raccolta-interfaccia-parte-c.md#assets-troubleshooting-2d83e39da7)

## Classi Analizzate

### PublishThemeAssetsCommand

```php
namespace Modules\Theme\Console\Commands;

class PublishThemeAssetsCommand extends Command
{
    protected $signature = 'theme:publish-assets {theme : Nome del tema}';
    protected $description = 'Pubblica gli assets di un tema specifico';
}

### `themes/reusability.md` — Riutilizzabilità dei Temi


# Riutilizzabilità dei Temi

## Tema One (`laraxot/theme_one_fila5`)

Il tema One è un pacchetto npm riutilizzabile che può essere installato in qualsiasi progetto Laravel + Filament 3.

### Documentazione Dettagliata

- [Tema One - Riutilizzabilità](../../../themes/one/docs/theme-reusability.md)
- [Tema One - Gestione Assets](../../../themes/one/docs/theme-assets.md)

## Linee Guida per la Riutilizzabilità

1. **Indipendenza**
   - I temi devono essere indipendenti dal progetto specifico
   - Non devono contenere logica di business
   - Devono essere configurabili e personalizzabili

2. **Gestione Assets**

### `themes/vite-errors_2.md` — Gestione Errori Vite nei Temi


# Gestione Errori Vite nei Temi

## Perché
I temi sono una componente fondamentale del modulo CMS e la loro corretta compilazione attraverso Vite è essenziale per il funzionamento dell'interfaccia utente. Gli errori di compilazione Vite possono bloccare la visualizzazione del tema e devono essere gestiti in modo sistematico.

## Errore Comune: Manifest non trovato

### Descrizione dell'Errore
```
Illuminate\Foundation\ViteException
Unable to locate file in Vite manifest: resources/css/app.css
```

Questo errore si verifica quando il sistema non trova il manifest Vite necessario per la corretta distribuzione degli asset del tema.

### Impatto
- Blocco del rendering del tema
- Mancata visualizzazione degli stili CSS
- Possibile compromissione dell'esperienza utente

### `themes/vite_errors.md` — vite_errors


See canonical documentation: ../../../../Themes/docs/shared-components/vite-errors.md

### `themes_ui_link.md` — themes_ui_link


See canonical documentation: ../../../Themes/docs/shared-components/themes-ui-link.md

### `todo-application.md` — Applicazione Todo con Laravel Folio e Volt


# Applicazione Todo con Laravel Folio e Volt

Questa guida spiega come implementare un'applicazione Todo utilizzando Laravel Folio per il routing basato su file e Volt per la gestione dello stato e della reattività.

## Prerequisiti

- Laravel 10+
- Laravel Folio
- Laravel Volt
- PHP 8.1+
- SQLite (o altro database supportato)

## Installazione e Setup

### 1. Creazione del Progetto

```bash
laravel new todo-app
cd todo-app

### `todo_application.md` — todo_application


See canonical documentation: ../../../Themes/docs/shared-components/todo-application.md

### `ui/integration-strategy.md` — Strategia di Integrazione UI


# Strategia di Integrazione UI

## Approccio

### 1. Utilizzo di Tailkit
Invece di creare componenti da zero, utilizzeremo Tailkit come base per:
- Componenti UI standard
- Layout predefiniti
- Utilities CSS
- Componenti interattivi

### 2. Sistema di Wrapper
```php
namespace Modules\Cms\View\Components\UI;

class TailkitWrapper extends Component
{
    protected string $component;
    protected array $config;

### `ui/tailkit-components.md` — Tailkit Components Integration


# Tailkit Components Integration

## Analisi Template ChatAI

### 1. Header Components
```blade
{{-- Potenziale implementazione --}}
<x-cms::section slug="main-header">
    <x-slot:navigation>
        {{-- Logo + Navigation Menu --}}
        <x-ui::navigation.menu />
        {{-- Mobile Navigation --}}
        <x-ui::navigation.mobile />
    </x-slot>
</x-cms::section>
```

#### Componenti Necessari
1. **NavigationMenu**

### `ui-link-1.md` — Collegamenti al Modulo UI


# Collegamenti al Modulo UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI.

## Componenti UI nel Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Componenti UI](../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Componenti Filament](../../ui/docs/filament-components.md) - Componenti personalizzati per Filament
- [Componenti Blade](../../ui/docs/blade-components.md) - Componenti Blade riutilizzabili

## Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

### `ui-link.md` — Collegamenti al Modulo UI


# Collegamenti al Modulo UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI.

## Componenti UI nel Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Componenti UI](../../ui/project_docs/README.md) - Panoramica dei componenti UI disponibili
- [Componenti Filament](../../ui/project_docs/filament-components.md) - Componenti personalizzati per Filament
- [Componenti Blade](../../ui/project_docs/blade-components.md) - Componenti Blade riutilizzabili

## Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

### `ui_link.md` — ui_link


See canonical documentation: ../../../Themes/docs/shared-components/ui-link.md

### `upgrade.md` — Aggiornamenti {#aggiornamenti}


# Aggiornamenti {#aggiornamenti}

Cms onsiste in un pacchetto PHP.

Quindi per aggiornare basta dare il comando in console:

composer update laraxot/module_cms

Assicurarsi di cancellare la cache delle viste di Laravel dopo l'aggiornamento:

```console
php artisan view:clear
```

Infine, se si sono pubblicati il file di configurazione o i modelli Blade, assicurarsi che le personalizzazioni siano aggiornate con i valori predefiniti.

### Verifica dei pacchetti installati

È possibile utilizzare il comando Artisan incorporato per visualizzare le versioni installate dei pacchetti:

### `user-link-1.md` — Collegamento al Modulo User


# Collegamento al Modulo User

Questo documento descrive le relazioni e i collegamenti tra il modulo Cms e il modulo User per quanto riguarda i componenti Filament e le convenzioni di namespace.

## Convenzioni di Namespace

Sia il modulo Cms che il modulo User seguono le stesse convenzioni di namespace per i componenti Filament:

- Il namespace corretto è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano in `app/Filament`
- Non va mai aggiunto `App` nel namespace

Per dettagli specifici, consulta:
- [Convenzioni Namespace Filament](../convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../wiki/reference/raccolta-conoscenza.md#namespace-conventions-fd9226d9d2) nel modulo User

## Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms sono uti

### `user-link.md` — Collegamento al Modulo User


# Collegamento al Modulo User

Questo documento descrive le relazioni e i collegamenti tra il modulo Cms e il modulo User per quanto riguarda i componenti Filament e le convenzioni di namespace.

## Convenzioni di Namespace

Sia il modulo Cms che il modulo User seguono le stesse convenzioni di namespace per i componenti Filament:

- Il namespace corretto è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano in `app/Filament`
- Non va mai aggiunto `App` nel namespace

Per dettagli specifici, consulta:
- [Convenzioni Namespace Filament](../convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../wiki/reference/raccolta-conoscenza.md#namespace-conventions-fd9226d9d2) nel modulo User

## Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms 

### `user-research.md` — user-research


See canonical documentation: ../../../Themes/docs/shared-components/USER_RESEARCH-Modules.md

### `user_link.md` — user_link


See canonical documentation: ../../../Themes/docs/shared-components/user-link.md

### `utilizzo-modelli-user-in-saluteora.md` — Utilizzo Corretto dei Modelli User in il progetto


# Utilizzo Corretto dei Modelli User in il progetto

## Introduzione

il progetto utilizza un'architettura modulare con Laravel Modules, dove ogni modulo ha la propria struttura e namespace. Questo documento descrive le best practices per l'utilizzo corretto dei modelli User all'interno dell'applicazione.

## Errori Comuni da Evitare

### Errore #1: Utilizzo di App\Models\User

Un errore comune è utilizzare il modello User predefinito di Laravel:

```php
use App\Models\User; // ERRATO
```

Questo approccio è errato perché il progetto utilizza una struttura modulare dove il modello User è definito all'interno del modulo User.

### Errore #2: Utilizzo Diretto del Modello User del Modulo

### `utilizzo_modelli_user_in_saluteora.md` — utilizzo_modelli_user_in_saluteora


See canonical documentation: ../../../Themes/docs/shared-components/utilizzo-modelli-user-in-saluteora.md

### `ux-wizard-registrazione-paziente.md` — Applicazione delle Leggi UX al Wizard di Registrazione Paziente


# Applicazione delle Leggi UX al Wizard di Registrazione Paziente

Questo documento illustra come le leggi di UX del sito [Laws of UX](https://lawsofux.com/) sono state applicate specificamente al wizard di registrazione paziente nel progetto il progetto.

## Panoramica del Wizard

Il wizard di registrazione paziente è un componente Livewire che guida l'utente attraverso il processo di registrazione di un nuovo paziente nel sistema. Il wizard è stato progettato seguendo i principi di UX per garantire un'esperienza utente ottimale.

## Leggi UX Applicate

### 1. Chunking
La registrazione è stata suddivisa in 4 step logici:
- **Dati Personali**: Raccolta delle informazioni di base (nome, cognome, codice fiscale, ecc.)
- **Indirizzo**: Raccolta delle informazioni di residenza
- **Stato di Sa

### `ux_wizard_registrazione_paziente.md` — ux_wizard_registrazione_paziente


See canonical documentation: ../../../Themes/docs/shared-components/ux-wizard-registrazione-paziente.md

### `validate-links.md` — Sistema di Validazione Link Relativi


# Sistema di Validazione Link Relativi

## 🔍 **Controlli Automatici**

### **Script di Validazione**

```bash
#!/bin/bash
# validate-links.sh - Sistema controllo link relativi

echo "🔍 CONTROLLO LINK ASSOLUTI VIETATI"
echo "=================================="

# Controllo 1: Path assoluti /var/www/html
echo "❌ Cercando path assoluti /var/www/html..."
ABSOLUTE_PATHS=$(grep -r "/var/www/html" Modules/*/docs/ --include="*.md" | wc -l)
if [ $ABSOLUTE_PATHS -gt 0 ]; then
    echo "🚨 ERRORE: Trovati $ABSOLUTE_PATHS link assoluti VIETATI!"
    grep -r "/var/www/html" Modules/*/docs/ --include="*.md"

### `volt-livewire-component-boundaries.md` — Volt And Livewire Component Boundaries


# Volt And Livewire Component Boundaries

## Fonte

Studio basato su:

- repository ufficiale `livewire/volt`
- documentazione ufficiale Livewire 4.x sui components

## Regole operative

### 1. Volt non sostituisce Folio

Folio definisce il path e il file page.

Volt vive bene:

- dentro una page Folio;
- come componente interattivo riusabile;

### `volt_folio_esempio.md` — Esempio Pratico: Laravel Volt con Folio


# Esempio Pratico: Laravel Volt con Folio

Questa documentazione fornisce un esempio pratico di implementazione di Laravel Volt insieme a Laravel Folio, basato sul repository di esempio ufficiale.

## Struttura del Progetto

```
laravel-news-volt-folio-example/
├── app/
├── resources/
│   ├── views/
│   │   └── components/
│   └── pages/
├── routes/
└── tests/
```

## Setup Iniziale


### `volt_folio_structure.md` — volt_folio_structure


See canonical documentation: ../../../Themes/docs/shared-components/volt-folio-structure_1.md

### `volt_introduction.md` — volt_introduction


See canonical documentation: ../../../Themes/docs/shared-components/volt-introduction.md

### `volt_web_application.md` — Sviluppo Applicazioni Web con Laravel Volt


# Sviluppo Applicazioni Web con Laravel Volt

Questa guida spiega come sviluppare applicazioni web moderne utilizzando Laravel Volt, concentrandosi sulla creazione di componenti reattivi e sulla gestione dello stato dell'applicazione.

## Prerequisiti

- Laravel 10+
- Laravel Volt
- Livewire 4+
- PHP 8.1+
- Composer

## Installazione e Setup

### 1. Creazione Progetto Laravel

```bash
laravel new volt-app
cd volt-app

### `web-design-rules.md` — Regole di Web Design UI/UX


# Regole di Web Design UI/UX

## 1. Regole di Hick-Hyman

### Principio
- Il tempo necessario per prendere una decisione aumenta con il numero di scelte disponibili
- Troppe opzioni possono portare all'abbandono del sito

### Applicazione con Tailwind CSS
```html
<!-- Menu principale limitato a 7 elementi -->
<nav class="flex space-x-4">
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Home</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Servizi</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Chi Siamo</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Contatti</a>
</nav>

<!-- Menu a cascata per opzioni secondarie -->

### `web_design_rules.md` — Regole di Web Design UI/UX


# Regole di Web Design UI/UX

## 1. Regole di Hick-Hyman

### Principio
- Il tempo necessario per prendere una decisione aumenta con il numero di scelte disponibili
- Troppe opzioni possono portare all'abbandono del sito

### Applicazione con Tailwind CSS
```html
<!-- Menu principale limitato a 7 elementi -->
<nav class="flex space-x-4">
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Home</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Servizi</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Chi Siamo</a>
    <a href="#" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Contatti</a>
</nav>

<!-- Menu a cascata per opzioni secondarie -->

### `webdesign/responsive-design.md` — Responsive Design: Armonia tra Dispositivi


# Responsive Design: Armonia tra Dispositivi

## Aspetti Tecnici

### 1. Breakpoint e Fluidità
- **Sistema Grid Fluido**
  ```html
  <div class="
    container
    mx-auto
    px-4
    sm:px-6
    lg:px-8
  ">
    <div class="
      grid
      grid-cols-1
      sm:grid-cols-2
      lg:grid-cols-3

### `webdesign/tipografia.md` — Tipografia: L'Arte della Comunicazione Visiva


# Tipografia: L'Arte della Comunicazione Visiva

## Aspetti Tecnici

### 1. Sistema Tipografico
- **Scala Modulare**
  ```css
  :root {
    --type-scale: 1.25;
    --text-base: 1rem;

    --text-xs: calc(var(--text-base) / var(--type-scale));
    --text-sm: var(--text-base);
    --text-md: calc(var(--text-base) * var(--type-scale));
    --text-lg: calc(var(--text-md) * var(--type-scale));
    --text-xl: calc(var(--text-lg) * var(--type-scale));
  }
  ```


### `webdesign/ux-ui-design.md` — UX/UI Design: Un Approccio Olistico


# UX/UI Design: Un Approccio Olistico

## Aspetti Tecnici

### 1. Leggi Fondamentali
- **Legge di Fitts**
  - Formula matematica: MT = a + b log2(D/W + 1)
  - Implementazione pratica:
    ```html
    <!-- Esempio Tailwind -->
    <button class="min-w-[44px] min-h-[44px] p-2 m-1">
      <!-- Contenuto -->
    </button>
    ```
  - **Ottimizzazione per Touch**
    ```html
    <!-- Touch target ottimizzato -->
    <button class="
      min-w-[48px]

### `webdesign.md` — Web Design: Un Approccio Olistico


# Web Design: Un Approccio Olistico

## Introduzione

Il web design moderno è un'arte che combina tecnologia, estetica e psicologia. Questo documento esplora gli aspetti fondamentali del web design attraverso una prospettiva olistica che integra:

- Aspetti tecnici
- Filosofia e spiritualità
- Pratiche sociali
- Etica e sostenibilità

## Indice dei Contenuti

### 1. [UX/UI Design](../wiki/reference/raccolta-interfaccia-parte-c.md#ux-ui-design-c491166341)
- Leggi fondamentali dell'interazione
- Pattern di design
- Aspetti filosofici e spirituali
- Etica del design


### `webesign.md` — webesign


See canonical documentation: ../../../Themes/docs/shared-components/web-design-rules.md

### `webpage-profilepage-rollout.md` — WebPage/ProfilePage Rollout


# WebPage/ProfilePage Rollout

## Obiettivo

Standardizzare lo schema pagina (`schema.org`) a livello globale, non solo a livello entity.

## Regole

- Ogni pagina pubblica deve avere JSON-LD di tipo pagina.
- `WebPage` e' baseline.
- Usare un sottotipo specifico quando il contesto lo consente.
- `ProfilePage` va usato solo per pagine che rappresentano un profilo persona, non per form tecnici.

## Mappa iniziale route -> type

- homepage (`/`, `home`) -> `WebPage`
- lista eventi (`/events`, `container0.index` con `events`) -> `CollectionPage`
- dettaglio evento (`/events/{slug}`, `container0.view` con `events`) -> `ItemPage`
- about -> `AboutPage`

### `webpage-schema-governance.md` — WebPage Schema Governance


# WebPage Schema Governance

## Principio

Per le pagine pubbliche non basta serializzare le entity del dominio. Serve anche il layer pagina:

- `WebPage` come base;
- sottotipo corretto quando il contenuto lo richiede.

## Regola

- non usare sempre `WebPage` generico per comodita';
- scegliere il sottotipo piu' specifico disponibile;
- tenere separati:
  - **page schema**: descrive la pagina e il suo ruolo
  - **entity schema**: descrive l'oggetto principale della pagina

## Mappa iniziale


### `wiki/CONTENT-ARCHITECTURE.md` — Documento unificato


# Documento unificato

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [content-architecture.md](../wiki/content-architecture.md).

### `wiki/_templates/concept.md` — concept


See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md

### `wiki/concepts/claude-audit-static.md` — claude-audit static (Cms)


# claude-audit static (Cms)

## Comando

```bash
bash bashscripts/tools/run-claude-audit-module-static.sh Cms
```

## Fix applicati (80/0)

- Lang `section.php` / `txt.php` → cartelle `lang/{locale}/{name}/*.php` (+ split `fields/` se >500 LOC)
- `ResolvePageAction` — estratti `findViaEloquentQueries` / `findViaRawTable` (nesting)
- `FolioVoltServiceProvider` — `resolveBaseMiddleware()`
- `livewire/menu/builder.blade.php` → partials

## Report

`Modules/Cms/.claude-audit/audit-report.html`

### `wiki/concepts/composer-lessons-learned.md` — Theme Composer Lessons Learned


# Theme Composer Lessons Learned

## Data: 2026-04-23

Lezioni apprese dal fix dei View Composer del modulo CMS.

---

title: "composer lessons learned"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "composer lessons learned"
issues: []
discussions: []
## 1. Blocks Component Constructor — Syntax Error Critico

### Problema

### `wiki/concepts/composer-root-minimal-nwidart.md` — Cms e composer root minimale


# Cms e composer root minimale

## Regola

Dipendenze del dominio **Cms** in `Modules/Cms/composer.json`. Il root `laravel/composer.json` resta skeleton; riferimento FixCity con debito noto — canonico Predict in [composer-root-minimal-nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md).




## Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)

### `wiki/concepts/env-testing-cms-tests.md` — Modulo Cms e `.env.testing`


# Modulo Cms e `.env.testing`

## Bootstrap

`Modules\Cms\tests\TestCase` estende `Modules\Xot\Tests\XotBaseTestCase` → trait `CreatesApplication` carica `laravel/.env.testing` quando `APP_ENV=testing`.

## Contratto

1. `laravel/.env.testing` deve esistere e essere sync da `.env` (`./bashscripts/tools/sync-env-testing.sh`)
2. `phpunit.xml` non sovrascrive `DB_*`
3. Test Feature usano `DatabaseTransactions` — mai `RefreshDatabase`

## Perché per Cms

Le pagine CMS (Sushi/JSON) e i test Folio (`PageSlugMiddleware`, `ResolvePageAction`) girano sullo stesso stack DB del progetto. Parità MySQL evita falsi verdi su SQLite.

## Canon

- Xot: [env-testing-parity-copy-env.md](../../../../Xot/docs/wiki/concepts/env-testing-parity-copy-env.md)

### `wiki/concepts/folio-filesystem-routing-no-web-php.md` — Folio — routing filesystem, mai web.php FO


# Folio — routing filesystem, mai web.php FO

## Religione (una frase)

**Nel front office la rotta è il file Blade in `pages/` — non si aggiunge mai `Route::get()` in `web.php`.**

## Come funziona Folio (Laravel 13.x)

Folio è un **page-based router**: creare una pagina = creare una rotta.

| Azione nel file `pages/` | Effetto |
|--------------------------|---------|
| `greeting.blade.php` | URL `/{locale}/greeting` |
| `notifications/index.blade.php` | URL `/{locale}/notifications` |
| `name('notifications')` | named route → `route('notifications')` |
| `middleware(['auth'])` | middleware sulla pagina |
| `php artisan folio:list` | audit rotte montate |

Riferimento: [Laravel Folio 13.x](https://laravel.com/docs/13.x/folio)

### `wiki/concepts/folio-list-vs-route-list.md` — folio:list vs route:list — audit rotte FO


# folio:list vs route:list — audit rotte FO

## Regola

Per il **front office Folio**, fonte di verità: **`php artisan folio:list`**, non `route:list`.

| Comando | Cosa mostra | Uso Laraxot |
|---------|-------------|-------------|
| `folio:list` | Pagine montate da `Folio::path()` + `name()` | **Audit FO** — menu header, link Blade |
| `route:list` | Rotte Laravel (web, Filament, API, …) | BO / infrastruttura — **non** elenca tutte le named Folio FO |

## Confusione osservata (2026-06-10)

`route:list --name=notifications` può mostrare **solo** rotte Filament Notify (`notify/admin/...`), mentre la pagina FO esiste:

```bash
php artisan folio:list | grep notifications
# GET /it/notifications  notifications  →  Modules/User/.../notifications/index.blade.php


### `wiki/concepts/folio-page-shell-pattern.md` — Folio page shell — `mount()`, `<x-page>`, `@volt` statico


# Folio page shell — `mount()`, `<x-page>`, `@volt` statico

## Scopo

Il file Folio è solo **routing + contesto**. Il CMS risolve blocchi via `<x-page>`; la business logic resta nei moduli (Actions, blocchi JSON).

## Contratto

| Layer | Responsabilità |
|-------|----------------|
| `mount($container0, …)` | Segmenti URL → proprietà + `$data` (data bag) |
| `name('…')` | Named route Folio |
| `@volt('…')` | Stringa **statica** = stesso valore di `name()` (obbligatoria con `extends Component`) |
| `<x-page :slug :data>` | Carica pagina/blocchi CMS |

## Esempio `[container0]/index` (lista — Filament way)

| Folio | `name()` / `@volt()` | `$pageSlug` CMS |
|-------|----------------------|-----------------|

### `wiki/concepts/folio-volt-static-mount-contract.md` — Folio + Volt — `mount()` e `@volt` statico


# Folio + Volt — `mount()` e `@volt` statico

## Scopo (business)

Il modulo Cms non conosce i segmenti URL del tema: riceve solo `:slug` e `:data` da `<x-page>`. Il tema Folio traduce path → stato tipizzato in `mount()`.

## Contratto tema → CMS

```
URL /{locale}/{container0}/{slug0}/{container1}
  → mount(string $container0, string $slug0, string $container1)
  → $pageSlug (slug CMS, es. services.view)
  → $data = ['container0' => …, 'slug0' => …, 'container1' => …]
  → <x-page side="content" :slug="$pageSlug" :data="$data" />
```

## Volt nel tema (non nel modulo)

- `new class extends Component` + `@volt('…')` **statico** = `name('…')`

### `wiki/concepts/header-nav-block-architecture.md` — Header Nav Block Architecture


# Header Nav Block Architecture

**Modulo:** Cms  
**Story:** 8-107  
**Data:** 2026-05-04

---

title: "header nav block architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header nav block architecture"
issues: []
discussions: []
## Visione

Il sito FixCity è un CMS headless basato su **blocchi JSON**. Ogni sezione del sito (`header`, `footer`, `sidebar`, ...) è un record `Section` che aggrega blocchi di contenuto. I blocchi sono dati puri — nessun link hardcoded nel codice Blade.

### `wiki/concepts/header-section-component.md` — Header Section Component Architecture


# Header Section Component Architecture

## Overview

The header is rendered via `<x-section slug="header" />` which resolves to:
- **Component**: `Modules\Cms\View\Components\Section`
- **Blade View**: `Themes\Sixteen\resources\views\components\sections\header\v1.blade.php`
- **Data Source**: `config/local/fixcity/database/content/sections/header.json`

## Section Component Flow

```php
// 1. Blade directive
<x-section slug="header" />

// 2. Section.php __construct()
$this->blocks = SectionModel::getBlocksBySlug($this->slug);

// 3. Section.php render()

### `wiki/concepts/headernavblock-filament-builder.md` — HeaderNavBlock - Filament Builder Documentation


# HeaderNavBlock - Filament Builder Documentation

## Overview

`HeaderNavBlock` is the Filament Builder block that allows administrators to manage header navigation items via the admin panel. It manages the `header.json` file through the `SushiToJsons` trait.

## Architecture

```
Filament Admin Panel
    ↓ (Form submission)
HeaderNavBlock::getBlockSchema()
    ↓ (saves to JSON via SushiToJsons)
laravel/config/local/fixcity/database/content/sections/header.json
    ↓ (read by)
Section.php → v1.blade.php → nav-primary.blade.php
    ↓ (rendered in)
<x-section slug="header" />
```

### `wiki/concepts/no-app-support-queueable-actions.md` — no `app/Support/` — business logic in QueueableAction


# no `app/Support/` — business logic in QueueableAction

## Scopo

Nel modulo Cms **non** esiste più `app/Support/`. La costruzione dello schema JSON-LD pagina è in `BuildPageSchemaAction`.

## Migrazione (2026-07-12)

| Legacy `app/Support/` | Action |
|-----------------------|--------|
| `PageSchemaBuilder` | `BuildPageSchemaAction` (`build()` → `execute()`) |

## Consumer

- `Cms\View\Components\Metatags` → `app(BuildPageSchemaAction::class)->execute(...)`

## Collegamenti

- [queueable-action-trait-mandatory](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)

### `wiki/concepts/no-services-no-support-queueable-actions.md` — Cms — Services/Support vietati: solo Actions


# Cms — Services/Support vietati: solo Actions

## Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto

## Conversione

Vedi [no-app-support-queueable-actions.md](../wiki/concepts/no-app-support-queueable-actions.md) per il mapping legacy → Action.

### `wiki/concepts/ponytail-audit.md` — Ponytail audit — Cms


# Ponytail audit — Cms

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Cms](../wiki/reference/raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.

### `wiki/concepts/second-brain-local-discipline.md` — Contratto wiki locale — stub Cms


# Contratto wiki locale — stub Cms

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Cms** in `docs/wiki/`; contratto generico in Xot.

### `wiki/concepts/tenant-json-is-fo-content.md` — Tenant JSON come contenuto del front office


# Tenant JSON come contenuto del front office

Nel CMS Laraxot il tenant JSON non è configurazione accessoria: è l'input
editoriale di `<x-page>`. Le pagine descrivono blocchi e lingue; le sezioni
descrivono elementi trasversali come header e footer.

La separazione ha uno scopo preciso: Folio possiede il percorso, il CMS legge
i dati, il tema veste i blocchi. Questa architettura evita controller FO,
route manuali e un Blade diverso per ogni pagina.

Perciò il modulo deve considerare `database/content/pages` e `sections` dati
sacri del tenant. Un loader più elegante non compensa mai un contenuto perso.

## Incidente 2026-07-16: cancellazione accidentale

Un commit di uno degli agenti AI concorrenti su questa repo ha cancellato tutti
i 21 file sotto `laravel/config/local/techplanner/databa

### `wiki/concepts/visual-testing-playwright-puppeteer.md` — Visual Testing con Playwright e Puppeteer — Modulo Cms


# Visual Testing con Playwright e Puppeteer — Modulo Cms

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md).

## Collocazione Test

I test Playwright del modulo Cms appartengono a:

```
laravel/Modules/Cms/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |

### `wiki/concepts/x-page-data-bag-only.md` — `<x-page>` — solo `side`, `slug`, `data`


# `<x-page>` — solo `side`, `slug`, `data`

## religione

Il componente **trasporta** blocchi CMS; **non conosce** segmenti Folio né modelli dominio.

Con 1000 container non esistono 1000 prop Blade: esiste **un** data bag.

## pattern

```php
// Volt / Folio mount
$this->data = [
    'container0' => $container0,
    'slug0' => $slug0,
];
```

```blade

### `wiki/content-architecture.md` — CMS Module - Content Architecture


# CMS Module - Content Architecture

## Overview

Sistema di gestione contenuti modulare basato su Pages, Blocks e Templates.
Stato: 🔄 In sviluppo - 50% completato

## Modello Dati

### ContentPage
```php
ContentPage
├── id: bigint
├── slug: string (unique)
├── title: json (traduzioni)
├── content: json (block editor)
├── template: string (blade template)
├── meta: json (seo, og, etc)
├── status: enum(draft,published,archived)

### `wiki/overviews/cms-module.md` — Cms Module — Overview


# Cms Module — Overview

> **Ruolo**: Gestione contenuti frontend con routing Folio, blocchi JSON e supporto multilingua.

## Responsabilità del Modulo

Il modulo Cms è il layer di **content management** del frontend:

- Gestisce `Page` con struttura gerarchica (parent/child) e slug per locale
- Espone le pagine tramite routing Folio (file-based, con prefisso locale)
- Definisce blocchi di contenuto JSON editabili via Filament Builder
- Gestisce `Menu`, `Section`, `Conf` per navigazione e configurazione

## Entità Core

| Modello | Scopo |
|---------|-------|
| `Page` | Pagina con slug, status, content_blocks per locale, meta SEO |
| `Section` | Sezione modulare riutilizzabile |

### `wiki/resource-table-columns.md` — Resource table columns


# Resource table columns

## BMAD story and evidence

As an administrator I need identifiable records and operational state without oversized technical columns. Acceptance: string-keyed `array<string, Column>`, fields backed by models and migrations (or Sushi schemas), sortable dates, optional technical details.

Page, Section, PageContent and Attachment use Sushi JSON schemas; preserve translatable fields and make slugs searchable. Menu parent relation is declared by recursive relationship trait.

Sources: `app/Models`, `database/migrations`, existing resource `Pages/List*.php` and `Tables/*Table.php`. QMD query attempted before editing: unavailable because better-sqlite3 ABI 127 differs from Node ABI 147; direct source inspection used.

### `wiki/topics/algolia-docsearch.md` — Topic algolia-docsearch


# Topic algolia-docsearch

Sintesi automatica di 3 documenti (chiave `algolia-docsearch`).

## Algolia DocSearch {#algolia-docsearch}

_Fonte: `algolia-docsearch-1.md`_

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',

### `wiki/topics/analisi-componenti.md` — Topic analisi-componenti


# Topic analisi-componenti

Sintesi automatica di 3 documenti (chiave `analisi-componenti`).

## Analisi Corretta dei Componenti Blade in Laravel

_Fonte: `analisi-componenti-blade-laravel-1.md`_

# Analisi Corretta dei Componenti Blade in Laravel

Questo documento definisce le linee guida per l'analisi e l'identificazione corretta dei componenti Blade in Laravel, con particolare attenzione all'ecosistema il progetto.

## Problema Identificato

Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/saluteora/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'e

### `wiki/topics/architecture-xotdata.md` — Topic architecture-xotdata


# Topic architecture-xotdata

Sintesi automatica di 4 documenti (chiave `architecture-xotdata`).

## Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita

_Fonte: `architecture-xotdata-pattern-1.md`_

# Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita

## 🚨 **Errore Grave Identificato e Risolto**

### **Problema Architetturale Iniziale**
Durante lo sviluppo del LoginTest è stato commesso un **errore architetturale grave**:

```php
// ❌ ERRORE CRITICO - ACCOPPIAMENTO DIRETTO VIETATO!
use Modules\<main module>\Models\User;


### `wiki/topics/chaos-monkey.md` — Topic chaos-monkey


# Topic chaos-monkey

Sintesi automatica di 3 documenti (chiave `chaos-monkey`).

## Chaos monkey checklist (cms)

_Fonte: `chaos-monkey-checklist.md`_

# Chaos monkey checklist (cms)

## Scopo

Checklist operativa per ripristinare rapidamente il frontoffice quando un “chaos monkey” introduce rotture casuali nel sistema Folio + Theme + CMS JSON blocks.

Questa checklist è basata sul runtime attuale (fail-fast su view mancanti, JSON tenant-driven via Sushi).

## Pipeline minima (source-of-truth)

1. Folio risolve la pagina da `Themes/<pub_theme>/resources/views/pages/*`

### `wiki/topics/code-quality.md` — Topic code-quality


# Topic code-quality

Sintesi automatica di 6 documenti (chiave `code-quality`).

## Code Quality Analysis - CMS Module - November 2025

_Fonte: `code-quality-analysis-.md`_

# Code Quality Analysis - CMS Module - November 2025

## 📊 Risultato Analisi Completa

**Data Analisi:** 24 Novembre 2025
**PHPStan Level:** 10 (Massimo)
**File Analizzati:** 295
**Errori PHPStan:** 6
**PHPMD Issues:** Multiple (naming conventions, static access)
**Rector Improvements:** 27 files ready (with corrupted test files)


### `wiki/topics/componenti-blocchi.md` — Topic componenti-blocchi


# Topic componenti-blocchi

Sintesi automatica di 3 documenti (chiave `componenti-blocchi`).

## Componenti e Blocchi di Contenuto in il progetto

_Fonte: `componenti-blocchi-contenuto-1.md`_

# Componenti e Blocchi di Contenuto in il progetto

## Introduzione

Questo documento descrive i componenti e i blocchi di contenuto disponibili in il progetto per la gestione dei contenuti statici tramite file JSON. È fondamentale utilizzare solo i componenti esistenti e rispettare la struttura corretta per evitare errori di rendering.

## Struttura dei File JSON

I contenuti statici in il progetto sono gestiti tramite file JSON nella directory:
```
/laravel/config/local/saluteora/database/content/

### `wiki/topics/content-blocks.md` — Topic content-blocks


# Topic content-blocks

Sintesi automatica di 7 documenti (chiave `content-blocks`).

## Blocchi di Contenuto

_Fonte: `blocks/content-blocks.md`_

# Blocchi di Contenuto

## Panoramica
I blocchi sono componenti riutilizzabili che permettono di costruire qualsiasi sezione di una pagina in modo modulare. Ogni blocco è progettato per essere indipendente dal contesto in cui viene utilizzato (header, content, footer, sidebar) e completamente personalizzabile.

## Principi di Design

1. **Indipendenza dal Contesto**
   - I blocchi non devono assumere una posizione specifica nella pagina
   - Lo stesso blocco può essere usato in header, content, footer o sidebar
   - La posizione è determinata da dove viene inserito, non dalla sua implementazione

### `wiki/topics/content-json.md` — Topic content-json


# Topic content-json

Sintesi automatica di 3 documenti (chiave `content-json`).

## Mappatura tra Slug e File JSON

_Fonte: `content-json-mapping-1.md`_

# Mappatura tra Slug e File JSON

## Indice
- [Introduzione](#introduzione)
- [Architettura del Sistema](#architettura-del-sistema)
- [Il Trait SushiToJsons](#il-trait-sushitojsons)
- [Flusso di Caricamento dei Contenuti](#flusso-di-caricamento-dei-contenuti)
- [Perché lo Slug "home" è Collegato al File 1.json](#perché-lo-slug-home-è-collegato-al-file-1json)
- [Vantaggi di Questa Architettura](#vantaggi-di-questa-architettura)
- [Personalizzazione e Estensione](#personalizzazione-e-estensione)


### `wiki/topics/content-management.md` — Topic content-management


# Topic content-management

Sintesi automatica di 4 documenti (chiave `content-management`).

## Strategia di Gestione Contenuti per Pagine Istituzionali Sanitarie

_Fonte: `content-management-strategy.md`_

# Strategia di Gestione Contenuti per Pagine Istituzionali Sanitarie

## Filosofia e Approccio Olistico

Seguendo i principi **zen** e **minimalista** di Laraxot, la gestione dei contenuti per le pagine istituzionali deve riflettere:

### 🧘 **Principi Zen del Contenuto**
- **Semplicità**: Informazioni chiare e immediate
- **Trasparenza**: Conformità normativa GDPR per dati sanitari  
- **Accessibilità**: Contenuti comprensibili a tutti gli utenti
- **Fiducia**: Linguaggio professionale e rassicurante

### `wiki/topics/create-theme.md` — Topic create-theme


# Topic create-theme

Sintesi automatica di 7 documenti (chiave `create-theme`).

## create-theme

_Fonte: `create-theme.md`_

{
  "name": "predict/theme-name",
  "description": "Custom theme for prediction market platform",
  "version": "1.0.0",
  "type": "prediction-market-theme"
}

## Creazione di un Tema per il CMS

_Fonte: `frontoffice/create-theme-1.md`_


### `wiki/topics/customizing-your.md` — Topic customizing-your


# Topic customizing-your

Sintesi automatica di 3 documenti (chiave `customizing-your`).

## Customizing Your Site {#customizing}

_Fonte: `customizing-your-site-1.md`_

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss


### `wiki/topics/design-comuni.md` — Topic design-comuni


# Topic design-comuni

Sintesi automatica di 12 documenti (chiave `design-comuni`).

## Design Comuni — accesso-servizio

_Fonte: `design-comuni-accesso-servizio.md`_

# Design Comuni — accesso-servizio

La pagina di test `/it/tests/accesso-servizio` è una pagina CMS, non una view Folio dedicata.

## Contratto di risoluzione

- Route: `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`.
- Slug pubblico: `accesso-servizio`.
- Slug CMS: `tests.accesso-servizio`.
- Fixture: `config/local/fixcity/database/content/pages/tests.accesso-servizio.json`.
- Ogni blocco deve dichiarare una view realmente esistente: `BlockData` fallisce esplicitamente se il namespace non è risolvibile.

### `wiki/topics/filament-4x.md` — Topic filament-4x


# Topic filament-4x

Sintesi automatica di 3 documenti (chiave `filament-4x`).

## Compatibilità Filament 4.x - Modulo Cms

_Fonte: `filament-4x-compatibility.md`_

# Compatibilità Filament 4.x - Modulo Cms

**Status**: ✅ COMPLETATO  
**Versione Filament**: 4.0.17  

## 🔧 Correzioni Implementate

### 1. SectionPreview Component
**Problema**: Parametro `$name` non contravariante con classe padre  
**Soluzione**: Utilizzato `parent::make($name)` per delegare alla classe padre


### `wiki/topics/filament-blade.md` — Topic filament-blade


# Topic filament-blade

Sintesi automatica di 3 documenti (chiave `filament-blade`).

## Filament Blade Components Usage (CMS)

_Fonte: `filament-blade-components-1.md`_

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../themes/one/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzional

### `wiki/topics/filament-components.md` — Topic filament-components


# Topic filament-components

Sintesi automatica di 3 documenti (chiave `filament-components`).

## Best Practices per l'Utilizzo dei Componenti Filament

_Fonte: `best-practices/filament-components.md`_

# Best Practices per l'Utilizzo dei Componenti Filament

## Principio Fondamentale

Utilizziamo Filament come starterkit sia per il backend che per il frontend. È fondamentale mantenere la coerenza utilizzando i componenti Filament invece di creare componenti personalizzati quando possibile.

## Componenti da Utilizzare

### 1. Links e Buttons

❌ **ERRATO**:

### `wiki/topics/folio-routing.md` — Topic folio-routing


# Topic folio-routing

Sintesi automatica di 3 documenti (chiave `folio-routing`).

## Folio routing e locale (mcamara/laravel-localization)

_Fonte: `folio-routing-locale.md`_

# Folio routing e locale (mcamara/laravel-localization)

## Come funziona

- **FolioVoltServiceProvider** (modulo Cms) registra le pagine Folio del tema pubblico e dei moduli con **prefisso lingua**.
- Per ogni lingua in **`config('laravellocalization.supportedLocales')`** (es. `it`, `en`) viene registrato un path Folio con **`->uri($locale)`**.
- Risultato: le pagine sono servite sotto **`/{locale}/...`** (es. `/it/`, `/en/events`, `/it/contact`).

## Middleware

- **LocaleSessionRedirect**: salva il locale in session quando è presente in URL; se manca, redirect con locale (da session o Accept-Language).

### `wiki/topics/git-conflicts.md` — Topic git-conflicts


# Topic git-conflicts

Sintesi automatica di 3 documenti (chiave `git-conflicts`).

## Risoluzione Conflitti Git nei Temi

_Fonte: `errors/git-conflicts-themes-resolution.md`_

# Risoluzione Conflitti Git nei Temi

## Descrizione del Problema

Durante il processo di sviluppo e merge dei branch, si sono verificati conflitti Git in diversi file del tema Sixteen. Questi conflitti si manifestavano con marcatori `=======`, `<<<<<<<`, e `>>>>>>>` che impedivano il corretto funzionamento del tema.

## File Interessati

Sono stati identificati e risolti conflitti nei seguenti file:

1. **`Themes/Sixteen/lang/it/ui.php`** - File di traduzione UI

### `wiki/topics/header-language.md` — Topic header-language


# Topic header-language

Sintesi automatica di 7 documenti (chiave `header-language`).

## Implementazione del Selettore di Lingua con Bandiere SVG

_Fonte: `sections/archive/header-language-selector-with-flags.md`_

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../../README.md)
- [Documentazione User](/laravel/modules/user/project_docs/header_language_selector_with_flags.md)
- [Documentazione Sezioni](./sections_structure.md)
- [Best Practices Chiavi di Traduzione](/laravel/modules/lang/project_docs/translation_keys_best_practices.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica


### `wiki/topics/laravel-folio.md` — Topic laravel-folio


# Topic laravel-folio

Sintesi automatica di 3 documenti (chiave `laravel-folio`).

## Laravel Folio Governance

_Fonte: `laravel-folio-governance.md`_

# Laravel Folio Governance

## Contesto

Nel progetto il frontoffice CMS e i temi pubblici usano Laravel Folio come router file-based. Questo significa che la struttura dei file Blade non e' una comodita' estetica: e' la definizione stessa delle route pubbliche.

## Regole operative

- Se una pagina puo' esistere come file Folio, non va duplicata in `routes/web.php`.
- Il provider che monta Folio e' il punto corretto per URI prefix, domain routing e middleware condivisi.
- `index.blade.php` rappresenta il root della directory; usarlo evita slug di comodo o redirect artificiali.

### `wiki/topics/legacy-roadmap.md` — Topic legacy-roadmap


# Topic legacy-roadmap

Sintesi automatica di 7 documenti (chiave `legacy-roadmap`).

## Roadmap Modulo Cms - 2026-01-30

_Fonte: `roadmap/legacy/legacy-roadmap-2.md`_

# Roadmap Modulo Cms - 2026-01-30

**Modulo**: Cms (Content Management System)
**Scopo**: Gestione contenuti dinamici con sistema blocks, pagine multi-lingua, menu gerarchici e integrazione Folio/Volt.
**Stato Generale**: 75%
**PHPStan Level 10**: 0 errori (10 suppressioni inline in app/)
**File PHP**: 111 in app/
**Test Files**: 91
**Documentazione**: 315 docs

---

### `wiki/topics/livewire-widget.md` — Topic livewire-widget


# Topic livewire-widget

Sintesi automatica di 10 documenti (chiave `livewire-widget`).

## Architecture Cms

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Cms

Show = Livewire pagina. Widget = blocks (calendar). Categorie diverse.

## Brainstorming

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming

Scartato: “tutto Livewire → widget”.

### `wiki/topics/modular-architecture.md` — Topic modular-architecture


# Topic modular-architecture

Sintesi automatica di 3 documenti (chiave `modular-architecture`).

## 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

_Fonte: `modular-architecture-update-summary-short.md`_

# 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

## PRINCIPIO FONDAMENTALE CRISTALLIZZATO

**Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>. È <nome progetto> che può dipendere da User, non il contrario!**

Ho aggiornato COMPLETAMENTE il sistema di memoria e documentazione per cristallizzare questa regola architetturale critica.

## 📐 GERARCHIA MODULARE DEFINITA

### Livello 1: Moduli Base

### `wiki/topics/navigation.md` — Topic navigation


# Topic navigation

Sintesi automatica di 3 documenti (chiave `navigation`).

## NavigationBlock

_Fonte: `blocks/navigation.md`_

# NavigationBlock

## Descrizione
Il NavigationBlock è un blocco Filament che gestisce la creazione e modifica di menu di navigazione all'interno del CMS. Supporta titoli opzionali per organizzare i menu in sezioni.

## Caratteristiche
- Gestione multilingua
- Supporto per menu gerarchici
- Titoli di sezione opzionali
- Configurazione target link
- Gestione stato attivo/inattivo

### `wiki/topics/phpstan-compliance.md` — Topic phpstan-compliance


# Topic phpstan-compliance

Sintesi automatica di 3 documenti (chiave `phpstan-compliance`).

## PHPStan Compliance - Dicembre 2025

_Fonte: `phpstan-compliance-dec.md`_

# PHPStan Compliance - Dicembre 2025

## 🎯 Status: COMPLIANCE COMPLETA

**Data**: 13 Dicembre 2025  
**PHPStan Level**: 10 (MAX)  
**Errori**: 0  

## 📋 File Corretti

### 1. Section.php

### `wiki/topics/phpstan-corrections.md` — Topic phpstan-corrections


# Topic phpstan-corrections

Sintesi automatica di 3 documenti (chiave `phpstan-corrections`).

## PHPStan Corrections - Cms Module - Gennaio 2025

_Fonte: `phpstan-corrections-.md`_

# PHPStan Corrections - Cms Module - Gennaio 2025

**Modulo**: Cms
**Errori Risolti**: 8

---

title: "phpstan corrections "
type: note
tags: [documentation]
created: 2026-09-26

### `wiki/topics/phpstan-fixes.md` — Topic phpstan-fixes


# Topic phpstan-fixes

Sintesi automatica di 8 documenti (chiave `phpstan-fixes`).

## PHPStan Fixes for Cms Module (2025-12-30)

_Fonte: `phpstan-fixes-.md`_

# PHPStan Fixes for Cms Module (2025-12-30)

This document outlines the errors found by PHPStan in the `Cms` module and the plan to resolve them.

## Error Summary: "Cannot use X as Y because the name is already in use"

These errors indicate conflicting `use` statements or duplicated class/trait imports without proper aliasing.

## Affected Files and Specific Errors:

### 1. `app/Http/View/Composers/XotComposer.php` - Line 10

### `wiki/topics/phpstan-level.md` — Topic phpstan-level


# Topic phpstan-level

Sintesi automatica di 3 documenti (chiave `phpstan-level`).

## PHPStan Level 10 Compliance Achieved - 2025-12-12

_Fonte: `phpstan-level-10-achievement.md`_

# PHPStan Level 10 Compliance Achieved - 2025-12-12

## Overview
The Cms module has successfully achieved PHPStan Level 10 compliance, ensuring maximum type safety and code quality.

## Issues Fixed

### 1. DownloadAttachmentPlaceHolder Component
**File**: `app/Filament/Forms/Components/DownloadAttachmentPlaceHolder.php`

**Issues Resolved**:

### `wiki/topics/quality-status.md` — Topic quality-status


# Topic quality-status

Sintesi automatica di 4 documenti (chiave `quality-status`).

## Cms Module - Quality Status (November 2025)

_Fonte: `quality-status-.md`_

# Cms Module - Quality Status (November 2025)

## 🎯 Overview

Modulo completamente compliant con PHPStan livello max (10) dopo correzione PHPDoc per UserContract.

## 📊 Static Analysis Results

### PHPStan Level MAX ✅
```bash
Status: PASSED (dopo correzione)

### `wiki/topics/register-disabled.md` — Topic register-disabled


# Topic register-disabled

Sintesi automatica di 3 documenti (chiave `register-disabled`).

## Implementazione Pagina Register Disabled

_Fonte: `register-disabled-implementation-1.md`_

# Implementazione Pagina Register Disabled

## Panoramica

Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di SaluteOra, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.

## Struttura Implementata

### 1. Configurazione JSON
**File**: `config/local/saluteora/database/content/pages/register_disabled.json`


### `wiki/topics/user-dropdown.md` — Topic user-dropdown


# Topic user-dropdown

Sintesi automatica di 4 documenti (chiave `user-dropdown`).

## Analisi Approfondita del Componente User Dropdown

_Fonte: `blocks/user-dropdown-deep-analysis.md`_

# Analisi Approfondita del Componente User Dropdown

## Problemi Identificati

### 1. Gestione dei Dati
Il componente presentava problemi nella gestione dei dati:
- Struttura JSON non corretta con traduzioni inline
- Menu items hardcodati nel componente
- Mancata gestione delle traduzioni tramite il sistema Laravel

### 2. Struttura del Componente

### `wiki/topics/vite-errors.md` — Topic vite-errors


# Topic vite-errors

Sintesi automatica di 4 documenti (chiave `vite-errors`).

## Gestione Errori Vite nei Temi

_Fonte: `themes/archive/vite-errors.md`_

# Gestione Errori Vite nei Temi

## Perché
I temi sono una componente fondamentale del modulo CMS e la loro corretta compilazione attraverso Vite è essenziale per il funzionamento dell'interfaccia utente. Gli errori di compilazione Vite possono bloccare la visualizzazione del tema e devono essere gestiti in modo sistematico.

## Errore Comune: Manifest non trovato

### Descrizione dell'Errore
```
Illuminate\Foundation\ViteException
Unable to locate file in Vite manifest: resources/css/app.css

### `wiki/topics/volt-folio.md` — Topic volt-folio


# Topic volt-folio

Sintesi automatica di 6 documenti (chiave `volt-folio`).

## Esempio Pratico Laravel Volt e Folio

_Fonte: `components/volt-folio-example.md`_

# Esempio Pratico Laravel Volt e Folio

## Struttura del Progetto

La struttura base del progetto segue l'organizzazione standard di Laravel con alcune personalizzazioni per il modulo CMS:

```plaintext
Modules/Cms/
├── Resources/
│   └── views/
│       ├── components/

### `wiki/topics/volt-introduction.md` — Topic volt-introduction


# Topic volt-introduction

Sintesi automatica di 3 documenti (chiave `volt-introduction`).

## Introduzione a Laravel Volt

_Fonte: `components/volt-introduction.md`_

# Introduzione a Laravel Volt

## Panoramica

Laravel Volt è un'API funzionale elegantemente progettata per Livewire che permette di coesistere la logica PHP e i template Blade nello stesso file. Questa guida illustra i concetti fondamentali di Volt nel contesto del modulo CMS.

## Concetti Base

### Componenti Volt

Un componente Volt base ha questa struttura:

### `wiki/troubleshooting/folio-route-not-found.md` — RouteNotFoundException — Folio FO


# RouteNotFoundException — Folio FO

## Sintomo tipico

`Route [area-personale.notifiche] not defined` in `user-dropdown.blade.php` su `GET /it` (utente autenticato).

## Diagnosi

1. **Nome rotta inventato** — `area-personale.notifiche` non esiste in Folio. Canonico: `notifications` → `/it/notifications`.
2. **Sorgente già fixato ma errore persiste** — vista compilata stale o processo PHP non riavviato.
3. **Confusione web.php** — si cerca la rotta in `routes/web.php`; in FO vive solo in `pages/`.

## Verifica rapida

```bash
cd laravel
grep -n "route(" Themes/Sixteen/resources/views/components/sections/header/partials/user-dropdown.blade.php
# atteso: route('notifications') — NON area-personale.notifiche


### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git Conflict Inventory


# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Cms
- Files with conflict markers: 9

## Files

- docs/phpstan-scripts-roadmap.md
- docs/quality-status-11.md
- docs/quality-status-2025-11.md
- docs/roadmap.md
- docs/roadmap/legacy/legacy-roadmap-3.md
- docs/roadmap/legacy/legacy-roadmap-x.md
- docs/wiki/README.md
- docs/wiki/_archive/filament-4x-compatibility.md
- tests/Feature/FilamentBuilderBlocksTest.php

## Notes

### `workflow-improvements.md` — Workflow Improvements - [DATE]


# Workflow Improvements - [DATE]

**Modulo**: CMS
**Tipo**: Process Improvement
**Status**: ✅ IMPLEMENTATO

## 📋 Summary

Dopo aver lavorato su frontend replication, ho identificato e implementato miglioramenti critici al workflow di sviluppo per prevenire errori futuri e migliorare la qualità del codice.

## 🎯 Problems Identified

### 1. Lack of Component Validation
**Problem**: Pagina about.json definita con 6 blocchi ma componenti non esistevano.

**Impact**: Errori runtime, frustrazione utente, tempo perso in debugging.

### 2. Inconsistent Data Structures
**Problem**: Contact data in footer.json usava `items[]` ma footer aspettava campi diretti.

### `x-page-context-data-rule.md` — X-Page Context Data Rule


# X-Page Context Data Rule

## Regola

Il componente `Modules\Cms\View\Components\Page` non deve avere props dedicate per singole variabili di contesto route-specifiche come `container0` o `slug0`.

Il contesto runtime deve passare attraverso:

- `data`

cioe' un array estendibile che puo' contenere oggi:

- `container0`
- `slug0`

e domani anche:

- `container1`
- `slug1`

### `xot-link.md` — Collegamenti al Modulo Xot


# Collegamenti al Modulo Xot

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo Xot.

## Documentazione Generica nel Modulo Xot

Secondo le regole di organizzazione della documentazione:
- La documentazione generica va nel modulo Xot
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Linee Guida Generali](../../xot/project_docs/documentation-guidelines.md) - Linee guida per la documentazione
- [Convenzioni di Codice](../../xot/project_docs/code-standards.md) - Standard di codice e best practices
- [Struttura dei Moduli](../../xot/project_docs/module-structure.md) - Documentazione sulla struttura dei moduli
- [Regole per i Prompt](../../xot/project_docs/prompt_rules.md) - Regola universale per i prompt

## Convenzioni e Regol

### `xot_link.md` — xot_link


See canonical documentation: ../../../Themes/docs/shared-components/xot-link.md
