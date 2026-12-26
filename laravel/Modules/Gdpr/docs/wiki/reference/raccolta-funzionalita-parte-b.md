---
title: "Gdpr · Funzionalita parte b"
type: reference
qmd: "Gdpr Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [duplicate methods report](#duplicate-methods-report-df117a1fe3) · `duplicate_methods_report.md`
- [faq](#faq-08c93eef77) · `faq.md`
- [file naming rules](#file-naming-rules-775b95674a) · `file-naming-rules.md`
- [getting started](#getting-started-f007f6cb65) · `getting-started.md`
- [getting started](#getting-started-21db5afce9) · `getting_started.md`
- [google analytics](#google-analytics-c21d128884) · `google-analytics.md`
- [google analytics](#google-analytics-e6bb37f736) · `google_analytics.md`
- [README](#readme-9d3d56c4ff) · `html2pdf/README.md`
- [GDPR Consent Implementation Guide](#implementation-9f74c1a0c7) · `implementation.md`
- [integration](#integration-12f4702b8c) · `integration.md`
- [Investigation Data Subject Requests Automation](#investigation-0eabc71487) · `investigation/investigation.md`
- [lang link 1](#lang-link-collegamento-alle-a3cb25c53c) · `lang-link-collegamento-alle.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [laravel 13 upgrade](#laravel-13-upgrade-9bdb8658fb) · `laravel-13-upgrade.md`
- [launch plan](#launch-plan-022a725e18) · `launch-plan.md`
- [links](#links-53870392a0) · `links.md`
- [merge conflict files list](#merge-conflict-files-list-28bba57276) · `merge-conflict-files-list.md`
- [conflicts](#conflicts-eafa6de20a) · `merge-conflicts/conflicts.md`
- [conflitti merge risolti](#conflitti-merge-risolti-03b362534b) · `merge-conflicts/conflitti-merge-risolti.md`
- [merge conflicts list](#merge-conflicts-list-f2fe391da4) · `merge-conflicts-list.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-aba23186d4) · `metodi-duplicati-analisi.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-e3cac28e62) · `metodi_duplicati_analisi.md`
- [metodiuplicati analisi](#metodiuplicati-analisi-4b754ac0c5) · `metodiuplicati-analisi.md`
- [Gdpr Module Analysis](#module-analysis-987766f69c) · `module-analysis.md`
- [navigation](#navigation-5486d0e353) · `navigation.md`
- [Note di codice — Gdpr](#readme-b1b399617f) · `note-codice/README.md`
- [optimization analysis](#optimization-analysis-ef2845b0e8) · `optimization-analysis.md`
- [ottimizzazioni correzioni](#ottimizzazioni-correzioni-7ef73e62af) · `ottimizzazioni-correzioni.md`
- [packages](#packages-e143b3a947) · `packages.md`
- [prd](#prd-6e41214146) · `prd.md`
- [product launch plan](#product-launch-plan-bcc5aa03ad) · `product-launch-plan.md`
- [product requirements](#product-requirements-5109dfdff4) · `product-requirements.md`
- [product strategy](#product-strategy-cf7b020e8f) · `product-strategy.md`
- [provider fix](#provider-fix-b9964a82ea) · `provider-fix.md`
- [readme en](#readme-en-38825943c4) · `readme-en.md`
- [redundancy report](#redundancy-report-89e175d77a) · `redundancy-report.md`
- [register page animations](#register-page-animations-cfd6eaee67) · `register-page-animations.md`
- [register page color system](#register-page-color-system-4c0a58b206) · `register-page-color-system.md`
- [register page enhancements](#register-page-enhancements-2662396ce0) · `register-page-enhancements.md`
- [register page seo](#register-page-seo-86c5c91ad5) · `register-page-seo.md`

<a id="duplicate-methods-report-df117a1fe3"></a>

## duplicate methods report

Fonte `duplicate_methods_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods report"
issues: []
discussions: []
status: superseded
superseded_by: analysis/duplicate-methods-report.md
~~~

</details>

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
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="faq-08c93eef77"></a>

## faq

Fonte `faq.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "faq"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "faq"
issues: []
discussions: []
module: theme
topic: faq
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="file-naming-rules-775b95674a"></a>

## file naming rules

Fonte `file-naming-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file naming rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file naming rules"
issues: []
discussions: []
module: theme
topic: file-naming-rules
canonical: ../../../Themes/docs/shared-components/file-naming-rules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md


<a id="getting-started-f007f6cb65"></a>

## getting started

Fonte `getting-started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "getting started"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Module - Getting Started

This module handles GDPR compliance and data protection features.


<a id="getting-started-21db5afce9"></a>

## getting started

Fonte `getting_started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "getting started"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
module: theme
topic: getting_started
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="google-analytics-c21d128884"></a>

## google analytics

Fonte `google-analytics.md`

https://plausible.io/
https://plausible.io/


<a id="google-analytics-e6bb37f736"></a>

## google analytics

Fonte `google_analytics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "google analytics"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "google analytics"
issues: []
discussions: []
status: draft
~~~

</details>

# Google Analytics

---
module: theme
topic: google_analytics
canonical: ../../../Themes/docs/shared-components/google-analytics.md
---

See canonical documentation: ../../../Themes/docs/shared-components/google-analytics.md


<a id="readme-9d3d56c4ff"></a>

## README

Fonte `html2pdf/README.md`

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
status: draft
~~~

</details>

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---
## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

## 🚀 Installazione e Configurazione

### Composer Installation
```bash
composer require spipu/html2pdf
```

### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

## 🏗️ Architettura nel Progetto

### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


<a id="implementation-9f74c1a0c7"></a>

## GDPR Consent Implementation Guide

Fonte `implementation.md`

# GDPR Consent Implementation Guide

## Overview
This guide outlines the implementation of GDPR consent management in the application, following the project's architectural patterns and requirements.

## Prerequisites

- Laravel 10.x
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 13+

## Installation

### 1. Install the Package

```bash
composer require maize-tech/laravel-legal-consent
```

### 2. Publish Assets

```bash
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="migrations"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="config"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="views"
```

### 3. Run Migrations

```bash
php artisan migrate
```

## Configuration

### 1. Update `config/legal-consent.php`

```php
return [
    'models' => [
        'user' => \Modules\User\Models\User::class,
    ],
    'tables' => [
        'users' => 'users',
    ],
];
```

### 2. Update User Model

```php
use Maize\LegalConsent\CanConsent;

class User extends Authenticatable
{
    use CanConsent;
    // ...
}
```

## Usage

### 1. Middleware

Add the middleware to web routes:

```php
Route::middleware(['web', 'legal.consent'])->group(function () {
    // Protected routes
});
```

### 2. Blade Components

Use the provided Blade components:

```blade
<x-legal-consent-banner />
```

## Customization

### 1. Translations

Publish and modify language files:

```bash
php artisan vendor:publish --tag=lang --force
```

### 2. Views

Customize views in `resources/views/vendor/legal-consent/`

## Testing

Run the test suite:

```bash
composer test
```

## Documentation

For more details, refer to the [official documentation](https://github.com/maize-tech/laravel-legal-consent).
---
module: theme
topic: implementation
canonical: ../../../Themes/docs/shared-components/implementation-guide-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/implementation-guide-1.md


<a id="integration-12f4702b8c"></a>

## integration

Fonte `integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "integration"
issues: []
discussions: []
module: theme
topic: integration
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="investigation-0eabc71487"></a>

## Investigation Data Subject Requests Automation

Fonte `investigation/investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Data Subject Requests Automation"
links: {github_issue: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, gdpr, investigation]
qmd: "investigation: data subject requests automation gdpr"
~~~

</details>

# Investigation: Data Subject Requests Automation

## Problem Statement
Analisi delle feature mancanti nel modulo Gdpr.

## Current State
- Documentazione esistente: 11 stories
- Architettura: Actions,Console,Datas,Enums,Filament,Http,Listeners,Models,Providers,View,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold
- [ ] Tokens ONLY, nessun hardcoded hex
- [ ] Stati interattivi completi
- [ ] Prefers-reduced-motion fallback

## Next Steps
1. Completare decision-log
2. Implementare le feature
3. Eseguire audit ux_audit + PHPStan


<a id="lang-link-collegamento-alle-a3cb25c53c"></a>

## lang link 1

Fonte `lang-link-collegamento-alle.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Gdpr

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)


<a id="lang-link-321cd99265"></a>

## lang link

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
module: theme
topic: lang-link
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="lang-link-26a01fd54d"></a>

## lang link

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
module: theme
topic: lang_link
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="laravel-13-upgrade-9bdb8658fb"></a>

## laravel 13 upgrade

Fonte `laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# Upgrade Laravel 13 - Gdpr 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Gdpr** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


<a id="launch-plan-022a725e18"></a>

## launch plan

Fonte `launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Launch Plan: Gdpr Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Gdpr Module.


<a id="links-53870392a0"></a>

## links

Fonte `links.md`

https://github.com/maize-tech/laravel-legal-consent
https://github.com/foothing/laravel-gdpr-consent
https://github.com/maize-tech/laravel-legal-consent
https://github.com/foothing/laravel-gdpr-consent


<a id="merge-conflict-files-list-28bba57276"></a>

## merge conflict files list

Fonte `merge-conflict-files-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflict files list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflict files list"
issues: []
discussions: []
module: theme
topic: merge-conflict-files-list
canonical: ../../../Themes/docs/shared-components/merge-conflict-files-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md


<a id="conflicts-eafa6de20a"></a>

## conflicts

Fonte `merge-conflicts/conflicts.md`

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
status: superseded
superseded_by: ../conflicts.md
~~~

</details>

# Risoluzione Conflitti - Gdpr

## File modificati

## Decisioni adottate


<a id="conflitti-merge-risolti-03b362534b"></a>

## conflitti merge risolti

Fonte `merge-conflicts/conflitti-merge-risolti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflitti merge risolti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflitti merge risolti"
issues: []
discussions: []
status: superseded
superseded_by: ../conflitti-merge-risolti.md
~~~

</details>

# Risoluzione Conflitti di Merge in Modulo GDPR

## Problema

Durante lo sviluppo del modulo GDPR, sono stati identificati diversi file con conflitti di merge non risolti. Questi conflitti erano indicati dalla presenza di marcatori  nel codice sorgente. I conflitti non risolti impedivano la corretta esecuzione del codice e causavano errori durante l'analisi statica con PHPStan.

I file principali con conflitti erano:
- `Modules/Gdpr/app/Models/Treatment.php`
- `Modules/Gdpr/app/Models/Profile.php`

## Analisi

L'analisi dei file ha rivelato molteplici conflitti di merge non risolti, principalmente riguardanti:

1. Annotazioni PHPDoc dei modelli
2. Definizione delle proprietà
3. Documentazione delle relazioni

### Tipologie di Conflitti Riscontrati

#### 1. Conflitti nelle Annotazioni PHPDoc

In `Treatment.php`, c'erano conflitti nelle annotazioni PHPDoc delle proprietà:

```php
 * @property string $id
 * @property int                             $active
 * @property int                             $required
 * @property string $name
 * @property string $description
 * @property string|null                     $documentVersion
 * @property string|null                     $documentUrl
 * @property int                             $weight
```

#### 2. Conflitti nelle Definizioni di Proprietà

In `Profile.php`, c'erano conflitti nelle definizioni delle proprietà e dei metodi:

```php
 * @property int                                                                                                           $id
 * @property string|null                                                                                                   $type
 * @property string|null                                                                                                   $first_name
 * @property string|null                                                                                                   $last_name
 * @property string|null                                                                                                   $full_name
 * @property string|null                                                                                                   $email
```

## Soluzione Implementata

Per risolvere i conflitti, è stato necessario:

1. Analizzare attentamente entrambe le versioni del codice
2. Mantenere la versione più completa e aggiornata delle dichiarazioni
3. Preservare le annotazioni PHPDoc più dettagliate
4. Rimuovere tutti i marcatori di conflitto

La soluzione ha privilegiato:
- Mantenere la documentazione più completa e aggiornata
- Eliminare duplicazioni di proprietà
- Mantenere la coerenza con il resto del codice
- Garantire la compatibilità con PHPStan a livello massimo

### Esempi di Correzioni Implementate

#### 1. Correzione delle Annotazioni PHPDoc in Treatment.php

```php
 * @property string $id
 * @property int                             $active
 * @property int                             $required
 * @property string $name
 * @property string $description
 * @property string|null                     $documentVersion
 * @property string|null                     $documentUrl
 * @property int                             $weight
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null                     $updated_by
 * @property string|null                     $created_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
```

#### 2. Correzione delle Definizioni di Proprietà in Profile.php

```php
 * @property int                                                                                                           $id
 * @property string|null                                                                                                   $type
 * @property string|null                                                                                                   $first_name
 * @property string|null                                                                                                   $last_name
 * @property string|null                                                                                                   $full_name
 * @property string|null                                                                                                   $email
```

## Test e Verifica

Per verificare la correttezza della soluzione, sono stati creati test Pest che verificano:

1. L'assenza di marcatori di conflitto nei file corretti
2. L'istanziazione corretta delle classi
3. L'accesso alle proprietà delle classi


<a id="merge-conflicts-list-f2fe391da4"></a>

## merge conflicts list

Fonte `merge-conflicts-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts list"
issues: []
discussions: []
module: theme
topic: merge-conflicts-list
canonical: ../../../Themes/docs/shared-components/merge-conflicts-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md


<a id="metodi-duplicati-analisi-aba23186d4"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi-duplicati-analisi
canonical: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md
status: superseded
superseded_by: metodiuplicati-analisi.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md


<a id="metodi-duplicati-analisi-e3cac28e62"></a>

## metodi duplicati analisi

Fonte `metodi_duplicati_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi_duplicati_analisi
canonical: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md


<a id="metodiuplicati-analisi-4b754ac0c5"></a>

## metodiuplicati analisi

Fonte `metodiuplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodiuplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodiuplicati analisi"
issues: []
discussions: []
module: theme
topic: metodiuplicati-analisi
canonical: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md


<a id="module-analysis-987766f69c"></a>

## Gdpr Module Analysis

Fonte `module-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: Gdpr Module Analysis
type: concept
tags: [gdpr, privacy, personal-data, consent]
created: 2026-09-05
updated: 2026-09-05
qmd: "gdpr module-analysis scopo religione filosofia politica zen"
module: Gdpr
related:
  - ./README.md
  - ../../User/docs/README.md
  - ../../Activity/docs/README.md
status: draft
~~~

</details>

# Gdpr Module Analysis

## Scopo
Conformità GDPR completa con gestione consensi, privacy policy, diritti utente (accesso, rettifica, cancellazione, portabilità) e data breach notification.

## Religione
- **Consent granular**: ogni finalità di trattamento richiede consenso separato
- **Proof of consent**: ogni consenso è logged con timestamp, IP, versione policy
- **Right to erasure**: cancellazione dati che rimuove PII senza violare obblighi legali
- **Data portability**: export in formato machine-readable (JSON/CSV)
- **Privacy by design**: i dati personali sono marcati e tracciati
- **Retention policies**: cancellazione automatica dopo retention period

## Filosofia
- **Il consenso non è un checkbox**: è un contratto tra titolare e interessato
- **Minimizzazione dati**: solo i dati necessari, per il tempo necessario
- **Trasparenza radicale**: l'utente sa esattamente cosa facciamo con i suoi dati
- **Diritto al oblio praticabile**: non è solo cancellare, è gestire cascata riferimenti

## Politica
- Ogni consenso ha: utente, finalità, versione policy, timestamp, IP, user agent, revocabile
- Le richieste diritti hanno workflow: ricezione → validation → elaborazione → chiusura
- I dati cancellati sono replaced con hash irreversibile per audit trail
- Le cookie policy sono separate dalla privacy policy
- Il DPO (se nominato) riceve notifica di tutte le richieste
- I data breach sono notificati al Garante entro 72 ore se a rischio

## Perché
Perché il GDPR non è un'opzione - è obbligatorio e le sanzioni sono severe. Il modulo rende la compliance sistematica, non spot-check.

## Zen
Il consenso dato, il consenso revocato, il dato cancellato - tutto tracciato, nulla dimenticato.

## Cosa manca
- Privacy Impact Assessment (PIA/DPIA) integrato
- Registro trattamenti automatico
- DPO dashboard
- Cookie banner avanzato con granularità
- International data transfers (SCCs)
- Pseudonimizzazione automatica per dati analytics

## Cosa aggiungerei
- AI-based data classification (identifica automaticamente PII)
- Consent management platform (CMP) certificata
- Automated DPA requests handling
- Real-time consent audit per auditor
- Cookie-less analytics integration
- Blockchain per immutable consent records

## Divisione o Unione
- **Mantieni separato**: GDPR è compliance, non business logic
- **Potenziale integrazione**: dovrebbe avere hooks in ogni modulo che tratta dati personali
- **Conflitto**: con Activity (audit trail), con User (gestione consensi), con Compliance (norme regolatorie)


<a id="navigation-5486d0e353"></a>

## navigation

Fonte `navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation"
issues: []
discussions: []
module: theme
topic: navigation
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="readme-b1b399617f"></a>

## Note di codice — Gdpr

Fonte `note-codice/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Note di codice — Gdpr"
document_type: index
category: documentation
module: Gdpr
status: active
updated_at: '2026-11-12'
~~~

</details>

# Note di codice

Appunti che stavano dentro `app/`, spostati qui il 2026-11-12
([module_quaeris_fila5#64](https://github.com/laraxot/module_quaeris_fila5/issues/64)).

## Perche' si sono spostati

In `app/` sta solo codice che gira. Questi file erano note utili — in gran
parte raccolte di link di riferimento messe accanto alla classe che
riguardavano — ma in un posto dove nessuno le cerca: chi guarda nei `docs/`
non le trovava, e chi legge `app/` le trovava senza cercarle.

Il nome di ogni file dice da quale cartella di `app/` viene, cosi' il legame
col codice non si perde: `console-commands-links.md` stava in
`../links-2.md`.

## Non sono stati cancellati

Perche' non erano spazzatura. Dentro ci sono link a documentazione e ad
articoli che qualcuno ha raccolto lavorando su quelle classi. Tre file senza
contenuto — due vuoti e un indice auto-generato di una cartella vuota — sono
stati cancellati; questi no.

## Se aggiungi una nota nuova

Va qui, non accanto alla classe. Se serve che chi legge il codice la trovi,
basta un `@see` nel docblock.

## Aggiunta del 2026-12-01

Altri file spostati qui da `app/` ([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
quando il job `guard` ha girato per la prima volta e ne ha contati 49 in sette moduli.
Quelli che erano coppie maiuscolo/minuscolo identiche sono stati ridotti a uno; i gemelli
divergenti portano il suffisso `.variante-minuscola` e **sono mutilati** — vanno letti per
intero prima di fidarsene.


<a id="optimization-analysis-ef2845b0e8"></a>

## optimization analysis

Fonte `optimization-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "optimization analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization analysis"
issues: []
discussions: []
module: theme
topic: optimization-analysis
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="ottimizzazioni-correzioni-7ef73e62af"></a>

## ottimizzazioni correzioni

Fonte `ottimizzazioni-correzioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ottimizzazioni correzioni"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ottimizzazioni correzioni"
issues: []
discussions: []
module: theme
topic: ottimizzazioni-correzioni
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="packages-e143b3a947"></a>

## packages

Fonte `packages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "packages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "packages"
issues: []
discussions: []
module: theme
topic: packages
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="prd-6e41214146"></a>

## prd

Fonte `prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "prd"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "prd"
issues: []
discussions: []
status: draft
~~~

</details>

# PRD: Gdpr Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Gdpr needs a dedicated, type-safe Module to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.


<a id="product-launch-plan-bcc5aa03ad"></a>

## product launch plan

Fonte `product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 66%.

## Obiettivo del lancio

Rilasciare **Gdpr** in modo controllato, misurabile e coerente con il suo ruolo: consensi, privacy e conformita' normativa.

## Audience interna

- owner di modulo o tema
- admin/operatori
- sviluppatori che dipendono dal componente

## Criteri di readiness

- PRD e roadmap aggiornati
- test critici verdi
- smoke test del runtime completato
- gap P0 documentati o chiusi

## Piano di rilascio

### Fase 1 - Internal readiness
- confermare scope
- verificare quality gates
- aggiornare docs e issue

### Fase 2 - Controlled rollout
- abilitare il componente nel flusso reale
- monitorare errori, regressioni e feedback

### Fase 3 - Post-launch review
- confrontare outcome e target
- spostare i gap residui nel backlog

## Metriche di lancio

| Metrica | Target |
|--------|--------|
| Regressioni P0 | 0 |
| Issue bloccanti dopo rilascio | < 5% delle issue aperte |
| Documentazione di supporto aggiornata | 100% |

## Rischi

- lancio di superfici non ancora supportate dal backend
- documentazione non aderente al codice reale
- dipendenze inter-modulo sottostimate

## Collegamenti

- [PRD](raccolta-funzionalita-parte-b.md#prd-6e41214146)
- [User Research](raccolta-funzionalita-parte-c.md#user-research-5e269cacf7)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="product-requirements-5109dfdff4"></a>

## product requirements

Fonte `product-requirements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product requirements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product requirements"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Requirements Document (PRD)

## Metadata

| Campo | Valore |
|-------|--------|
| **Version** | 1.0.0 |
| **Status** | Approved |
| **
| **Owner** | Legal/Compliance Team |
| **Module** | Gdpr |
| **Repository** | laraxot/module_gdpr_fila5 |

---
## 1. Panoramica del Prodotto

### Descrizione Breve
Il modulo GDPR garantisce **conformità al Regolamento Europeo 2016/679 (GDPR)** per l'ecosistema Laraxot. Gestisce consenso cookie, privacy, data export e data deletion.

### Visione
Essere conformi a GDPR out-of-the-box con:
- Cookie consent automatico
- Gestione preferenze utente
- Data portability
- Right to erasure

### Target Users
- **Legal/Compliance**: Verifica conformità
- **Utente**: Gestione propri dati
- **Admin**: Dashboard GDPR

---

## 2. Problema

### Problema Risolto
- Banner cookie non conforme
- Difficoltà nel data export
- Richieste deletion manuali
- Lack of consent tracking
- Missing audit trail

### Pain Points
- Compliance audit
- User data requests
- Cookie management
- Privacy policy updates

---

## 3. Soluzione Proposta

### Funzionalità Core

#### 3.1 Cookie Consent
- [x] GDPR-compliant banner
- [x] Granular consent categories
- [x] Consent logging
- [x] Consent updates
- [x] Banner customization

#### 3.2 Privacy Management
- [x] Privacy policy pages
- [x] Cookie policy
- [x] Data processing agreement
- [x] Version history
- [x] Acceptance tracking

#### 3.3 Data Subject Rights
- [x] Data export (JSON/CSV)
- [x] Data deletion
- [x] Data portability
- [x] Access requests
- [x] Processing history

#### 3.4 Consent Audit
- [x] Full consent history
- [x] Export for audits
- [x] Retention policies
- [x] Anonymization

### Flusso: Cookie Consent

```
1. Utente visita sito
2. Banner mostro con categorie
3. Utente sceglie categorie
4. Sistema salva consenso
5. Script categorie approvate caricati
6. Audit log creato
```

### Flusso: Data Export

```
1. Utente richiede export
2. Sistema verifica identità
3. Query tutti i dati utente
4. Genera JSON/CSV
5. Downloadlink email
6. Log richiesta
```

---

## 4. Scope

### In Scope
- [x] Cookie consent banner
- [x] Privacy management
- [x] Data export
- [x] Data deletion
- [x] Consent audit

### Out of Scope
- [ ] DPO management
- [ ] Incident reporting

---

## 5. Metriche

| KPI | Target |
|-----|--------|
| Consent Rate | >90% |
| Export Time | <24h |
| Deletion Time | <30gg |

---

## 6. Dipendenze

### Esterne
| Pacchetto | Scopo |
|-----------|-------|
| statikbe/laravel-cookie-consent | Cookie banner |

### Interne
Xot, User, Activity, Tenant

---

## 7. Appendici

### Categorie Cookie
| Categoria | Descrizione |
|-----------|--------------|
| Necessary | Essenziali per il sito |
| Analytics | Google Analytics etc |
| Marketing | Tracking, ads |
| Preferences | Preference settings |

### GDPR Rights
| Diritto | Articolo |
|----------|----------|
| Access | Art. 15 |
| Rectification | Art. 16 |
| Erasure | Art. 17 |
| Restriction | Art. 18 |
| Portability | Art. 20 |
| Objection | Art. 21 |

### Glossario
| Termine | Definizione |
|---------|-------------|
| DPO | Data Protection Officer |
| Data Subject | Persona fisica |
| Controller | Titolare del trattamento |
| Processor | Responsabile del trattamento |


<a id="product-strategy-cf7b020e8f"></a>

## product strategy

Fonte `product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product strategy"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 66%.

## Missione

Portare **Gdpr** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: consensi, privacy e conformita' normativa.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere
- truth over demo: nessuna feature solo apparente
- docs come interscambio tra agenti AI

## Scelte strategiche

- concentrare gli investimenti sui gap P0 e P1
- misurare il progresso con percentuali e quality gates
- collegare ogni evoluzione a issue, discussion e test

## Cosa non fare

- aggiungere feature cosmetiche prima del core
- introdurre stack o dipendenze senza ownership chiara
- lasciare zone grigie tra codice reale e documento di prodotto

## Metriche strategiche

| Area | Target |
|------|--------|
| Chiarezza di scope | 100% |
| Aderenza docs-codice | > 90% |
| Gap P0 aperti | < 10% |

## Collegamenti

- [PRD](raccolta-funzionalita-parte-b.md#prd-6e41214146)
- [Product Roadmap](raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)

## Regola architetturale

- Action-first: niente generic `Services` per la business logic
- Standard operativo: `spatie/laravel-queueable-action`
- Convenzione: Action con metodo `execute()` e dispatch tramite container


<a id="provider-fix-b9964a82ea"></a>

## provider fix

Fonte `provider-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "provider fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "provider fix"
issues: []
discussions: []
status: draft
~~~

</details>

# GdprServiceProvider fix - 2026-03-02

## Problem

Running `php laravel/artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist` caused a PHP fatal error:

```
Cannot use function Safe\realpath as realpath because the name is already in use
in GdprServiceProvider.php on line 12
```

## Root cause

`GdprServiceProvider.php` had a duplicate `use` statement for `Safe\realpath`:

```php
// Before (broken)
use function Safe\realpath;
use function Safe\realpath;  // duplicate line
```

The PHP engine interpreted the second `use function Safe\realpath as realpath` as trying to alias `realpath` to itself, but since `realpath` is already a built-in PHP function in the global namespace, it threw a fatal error.

## Fix applied

Removed both `use function Safe\realpath` lines entirely. The `realpath()` call in the `boot()` method works correctly with the native PHP function, which is already available without any import:

```php
// After (fixed)
$cookieConsentLangPath = realpath(__DIR__.'/../../lang/cookie-consent');
```

The `thecodingmachine/safe` package wraps PHP functions to throw exceptions instead of returning `false`. For this use case, the native `realpath()` is sufficient since the result is immediately checked with `if ($cookieConsentLangPath && is_dir(...))`.

## Impact

This error blocked `composer dump-autoload` from completing successfully via its `package:discover` post-dump hook. All `php artisan` commands that needed to bootstrap Laravel were also blocked.

## Prevention

- Never duplicate `use` statements in the same file
- If using `Safe\realpath`, import it exactly once: `use function Safe\realpath;`
- Run `php artisan config:clear` periodically to catch bootstrap errors early

## Files modified

- `app/Providers/GdprServiceProvider.php` - removed duplicate `use function Safe\realpath;` lines


<a id="readme-en-38825943c4"></a>

## readme en

Fonte `readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "readme en"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "readme en"
issues: []
discussions: []
status: draft
~~~

</details>

# 🔒 Gdpr — English presentation

[![Domain-GDPR](https://img.shields.io/badge/Domain-GDPR%20Compliance-37474F.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Privacy is not a checkbox.** Consent, user rights, policies — compliance that survives a PA audit.

---
## Why it exists

Mandatory for digital public services and citizen trust.

## Superpowers

- Consent and revocation management
- Privacy policy and documentation
- User/Activity integration
- Filament operator UI

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Protect data **for real** — in code and process.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../..) |

---

**Module** `gdpr` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="redundancy-report-89e175d77a"></a>

## redundancy report

Fonte `redundancy-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "redundancy report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "redundancy report"
issues: []
discussions: []
status: draft
~~~

</details>

- Inventario [ridondanze cross-modulo](raccolta-funzionalita-parte-b.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report — Modulo Gdpr

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🔴 ConsentResource — Duplicato completo (Cluster vs Standalone)

L'intera struttura ConsentResource esiste in **due copie**:

| Componente | Cluster (`Clusters/Profile/Resources/`) | Standalone (`Resources/`) |
|------------|----------------------------------------|--------------------------|
| ConsentResource.php | ✅ | ✅ duplicato |
| Pages/CreateConsent.php | ✅ | ✅ duplicato |
| Pages/EditConsent.php | ✅ | ✅ duplicato |
| Pages/ListConsents.php | ✅ | ✅ duplicato |
| Schemas/ConsentForm.php | ✅ (usa Section) | ✅ (usa Select/relationship) |
| Schemas/ConsentInfolist.php | ✅ | ✅ duplicato |
| Tables/ConsentsTable.php | ✅ | ✅ duplicato |

**Nota**: `ConsentForm.php` differisce tra le due versioni:
- **Cluster**: usa `Section::make([...])` con layout semplice
- **Standalone**: usa `Select::make('treatment_id')->relationship(...)` con logica più completa

**Azione suggerita**: Mantenere la versione standalone (più completa) ed eliminare il duplicato nel Cluster, oppure unificare in un singolo ConsentForm condiviso.

### 2. 🔴 ProfileResource — Duplicato completo (Cluster vs Standalone)

| Componente | Cluster (`Clusters/Profile/Resources/`) | Standalone (`Resources/`) |
|------------|----------------------------------------|--------------------------|
| ProfileResource.php | ✅ | ✅ duplicato |
| Pages/CreateProfile.php | ✅ | ✅ duplicato |
| Pages/EditProfile.php | ✅ | ✅ duplicato |
| Pages/ListProfiles.php | ✅ | ✅ duplicato |
| Schemas/ProfileForm.php | ✅ | ✅ duplicato |
| Schemas/ProfileInfolist.php | ✅ | ✅ duplicato |
| Tables/ProfilesTable.php | ✅ | ✅ duplicato |

Inoltre, `ProfileResource` esiste anche in:
- `Modules/Blog/app/Filament/Resources/ProfileResource.php`
- `Modules/User/app/Filament/Resources/ProfileResource.php`

**Azione suggerita**: Il modello Profile è di proprietà del modulo User. La versione canonica del ProfileResource dovrebbe vivere in User. Gdpr può referenziare tramite navigation/cluster senza duplicare.

### 3. 🟡 EventServiceProvider — Conforme (usa XotBaseEventServiceProvider)

Nessuna azione richiesta.

## Impatto Quantitativo

La duplicazione Cluster vs Standalone genera circa **14 file PHP duplicati** solo per Consent e Profile. Sommando le copie cross-modulo del ProfileResource, si arriva a ~28 file ridondanti.

## Riepilogo

| Priorità | Problema | File interessati |
|----------|----------|-----------------|
| 🔴 | ConsentResource duplicato (Cluster vs Standalone) | ~7 file |
| 🔴 | ProfileResource duplicato (Cluster vs Standalone + cross-modulo) | ~7+14 file |
| 🟢 | EventServiceProvider conforme | 0 |


<a id="register-page-animations-cfd6eaee67"></a>

## register page animations

Fonte `register-page-animations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page animations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page animations"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Animations System

## Overview
Animation system for the registration page optimized for performance, accessibility, and reduced motion support.

## Animation Principles

### Core Principles
1. **Purposeful**: Every animation serves a clear purpose
2. **Subtle**: Animations are gentle and don't distract
3. **Performant**: Use GPU-accelerated properties only
4. **Accessible**: Support reduced motion preferences
5. **Short**: Duration 200-500ms for optimal perception

### GPU-Accelerated Properties
```css
/* ✅ Safe to animate (GPU-accelerated) */
transform: translate3d(x, y, z);
transform: scale(x, y);
transform: rotate(deg);
opacity: 0.5;

/* ❌ Avoid animating (triggers reflow) */
width, height, top, left, right, bottom, margin, padding
```

## Animation Durations

### Duration Scale
```css
--duration-instant: 100ms;      /* Instant feedback */
--duration-fast: 200ms;         /* Quick transitions */
--duration-base: 300ms;         /* Standard transitions */
--duration-slow: 500ms;         /* Slow transitions */
--duration-slower: 700ms;       /* Very slow transitions */
```

### Use Cases
- **Button hover**: 200ms (fast)
- **Form focus**: 200ms (fast)
- **Page load**: 500ms (slow)
- **Background elements**: 2000ms (ambient)
- **Loading states**: 1000ms (loop)

## Animation Easings

### Easing Functions
```css
/* Linear (no easing) */
easing-linear: cubic-bezier(0, 0, 1, 1);

/* Ease (natural) */
easing-ease: cubic-bezier(0.4, 0, 0.2, 1);

/* Ease In (accelerating) */
easing-ease-in: cubic-bezier(0.4, 0, 1, 1);

/* Ease Out (decelerating) */
easing-ease-out: cubic-bezier(0, 0, 0.2, 1);

/* Ease In Out (accelerating then decelerating) */
easing-ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
```

### Tailwind Easing
```css
/* Default easings */
duration-75
duration-100
duration-200
duration-300
duration-500
duration-700
duration-1000

/* Default easings */
ease-linear
ease-in
ease-out
ease-in-out
```

## Page Load Animations

### Fade In Sequence
```css
/* Staggered fade in */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fadeInUp 0.5s ease-out forwards;
}
```

### Stagger Delays
```css
/* Stagger children */
.children-stagger > *:nth-child(1) { animation-delay: 0ms; }
.children-stagger > *:nth-child(2) { animation-delay: 100ms; }
.children-stagger > *:nth-child(3) { animation-delay: 200ms; }
.children-stagger > *:nth-child(4) { animation-delay: 300ms; }
```

## Background Animations

### Floating Pizza Emojis
```css
/* Gentle float animation */
@keyframes floatPizza {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(5deg);
  }
}

.animate-float-pizza {
  animation: floatPizza 6s ease-in-out infinite;
}

/* Different durations for variety */
.animate-float-pizza-1 { animation-duration: 6s; }
.animate-float-pizza-2 { animation-duration: 8s; }
.animate-float-pizza-3 { animation-duration: 7s; }
.animate-float-pizza-4 { animation-duration: 9s; }
```

### Animated Gradient Blobs
```css
/* Pulsing blob */
@keyframes pulseBlob {
  0%, 100% {
    transform: scale(1);
    opacity: 0.3;
  }
  50% {
    transform: scale(1.2);
    opacity: 0.2;
  }
}

.animate-pulse-blob {
  animation: pulseBlob 4s ease-in-out infinite;
}

/* Moving blob */
@keyframes moveBlob {
  0% {
    transform: translate(0, 0) rotate(0deg);
  }
  33% {
    transform: translate(30px, -30px) rotate(120deg);
  }
  66% {
    transform: translate(-20px, 20px) rotate(240deg);
  }
  100% {
    transform: translate(0, 0) rotate(360deg);
  }
}

.animate-move-blob {
  animation: moveBlob 10s linear infinite;
}
```

### Geometric Shapes
```css
/* Rotating square */
@keyframes rotateSquare {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-rotate-square {
  animation: rotateSquare 20s linear infinite;
}

/* Floating triangle */
@keyframes floatTriangle {
  0%, 100% {
    transform: translateY(0) translateX(0);
  }
  25% {
    transform: translateY(-15px) translateX(10px);
  }
  75% {
    transform: translateY(10px) translateX(-10px);
  }
}

.animate-float-triangle {
  animation: floatTriangle 8s ease-in-out infinite;
}
```

## Interactive Animations

### Button Hover
```css
/* Hover scale effect */
@keyframes buttonHover {
  from {
    transform: scale(1);
  }
  to {
    transform: scale(1.02);
  }
}

.hover\:scale-102:hover {
  transform: scale(1.02);
  transition: transform 200ms ease-out;
}
```

### Input Focus
```css
/* Focus ring animation */
@keyframes focusRing {
  0% {
    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
  }
  100% {
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
  }
}

.input-focus-ring:focus-visible {
  animation: focusRing 200ms ease-out forwards;
}
```

### Card Hover
```css
/* Card lift effect */
.card-lift {
  transition: transform 200ms ease-out, box-shadow 200ms ease-out;
}

.card-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}
```

## Form Animations

### Error Shake
```css
/* Shake animation for errors */
@keyframes shake {
  0%, 100% {
    transform: translateX(0);
  }
  10%, 30%, 50%, 70%, 90% {
    transform: translateX(-5px);
  }
  20%, 40%, 60%, 80% {
    transform: translateX(5px);
  }
}

.animate-shake {
  animation: shake 500ms ease-in-out;
}
```

### Success Checkmark
```css
/* Success checkmark animation */
@keyframes checkmark {
  0% {
    stroke-dashoffset: 100;
  }
  100% {
    stroke-dashoffset: 0;
  }
}

.animate-checkmark {
  stroke-dasharray: 100;
  animation: checkmark 500ms ease-out forwards;
}
```

### Loading Spinner
```css
/* Simple spinner */
@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
```

## Transitions

### Transition Shortcuts
```css
/* Common transitions */
.transition-all { transition: all 200ms ease-out; }
.transition-transform { transition: transform 200ms ease-out; }
.transition-opacity { transition: opacity 200ms ease-out; }
.transition-colors { transition: colors 200ms ease-out; }
.transition-shadow { transition: box-shadow 200ms ease-out; }
```

### Custom Transitions
```css
/* Smooth hover */
.smooth-hover {
  transition: transform 200ms ease-out, opacity 200ms ease-out;
}

/* Slow fade */
.slow-fade {
  transition: opacity 500ms ease-out;
}

/* Quick scale */
.quick-scale {
  transition: transform 150ms ease-out;
}
```

## Reduced Motion Support

### Media Query
```css
@media (prefers-reduced-motion: reduce) {
  /* Disable all animations */
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
```

### Reduced Motion Classes
```css
/* Force reduced motion */
@media (prefers-reduced-motion: reduce) {
  .no-reduced-motion {
    animation: none !important;
    transition: none !important;
  }
}

/* Enable reduced motion */
@media (prefers-reduced-motion: no-preference) {
  .with-motion {
    animation: fadeInUp 0.5s ease-out;
  }
}
```

## Animation Performance

### Performance Tips
1. **Use transform and opacity only**
2. **Avoid layout thrashing**
3. **Use will-change sparingly**
4. **Batch DOM reads and writes**
5. **Use CSS animations over JavaScript**

### Performance Monitoring
```javascript
// Measure animation performance
const start = performance.now();

// Start animation

const end = performance.now();
console.log(`Animation took ${end - start}ms`);

// Check for dropped frames
const frame = requestAnimationFrame(() => {
  console.log('Frame rendered');
});
```

### Animation Optimization
```css
/* Hint to browser about animated properties */
.animated-element {
  will-change: transform, opacity;
}

/* Remove hint after animation */
.animated-element.finished {
  will-change: auto;
}
```

## Animation Best Practices

### Dos
- ✅ Use GPU-accelerated properties (transform, opacity)
- ✅ Keep animations short (200-500ms)
- ✅ Use appropriate easing functions
- ✅ Support reduced motion preferences
- ✅ Test animations on low-end devices
- ✅ Use CSS animations instead of JavaScript
- ✅ Provide visual feedback for interactions

### Don'ts
- ❌ Don't animate layout properties (width, height, margin)
- ❌ Don't use long animations (> 500ms for UI)
- ❌ Don't animate too many elements simultaneously
- ❌ Don't use animations without purpose
- ❌ Don't ignore reduced motion preferences
- ❌ Don't cause layout thrashing
- ❌ Don't overuse animations (can be distracting)

## Animation Testing Checklist

- [ ] Animations are smooth (60fps)
- [ ] Animations serve a clear purpose
- [ ] Reduced motion is supported
- [ ] Animations are not distracting
- [ ] Animations have appropriate duration
- [ ] Animations use appropriate easing
- [ ] Animations work on low-end devices
- [ ] Animations don't cause layout shifts
- [ ] Animations are accessible to screen readers
- [ ] Animations don't cause motion sickness

## References
- [Web Animations API](https://developer.mozilla.org/en-US/docs/Web/API/Web_Animations_API)
- [CSS Animations](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Animations)
- [Reduced Motion](https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion)
- [Animation Performance](https://web.dev/animations-guide/)


<a id="register-page-color-system-4c0a58b206"></a>

## register page color system

Fonte `register-page-color-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page color system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page color system"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Color System

## Overview
Color palette for the registration page following <nome progetto> brand guidelines with WCAG AA compliance.

## Brand Colors

### Primary Colors
```css
/* Primary Red */
--color-red-500: #ef4444;
--color-red-600: #dc2626;
--color-red-700: #b91c1c;

/* Primary Orange */
--color-orange-500: #f97316;
--color-orange-600: #ea580c;
--color-orange-700: #c2410c;

/* Primary Cyan */
--color-cyan-500: #06b6d4;
--color-cyan-600: #0891b2;
--color-cyan-700: #0e7490;
```

### Background Colors
```css
/* Dark Slate Background */
--color-slate-900: #0f172a;
--color-slate-800: #1e293b;
--color-slate-700: #334155;
--color-slate-600: #475569;

/* Red Gradient Background */
bg-gradient-to-br from-slate-900 via-slate-800 to-red-900

/* Dark Mode */
dark:from-slate-950 dark:via-slate-900 dark:to-red-950
```

## Text Colors

### Hierarchy
```css
/* Primary Text */
--text-white: #ffffff;
--text-slate-100: #f1f5f9;
--text-slate-200: #e2e8f0;

/* Secondary Text */
--text-slate-300: #cbd5e1;
--text-slate-400: #94a3b8;
--text-slate-500: #64748b;

/* Muted Text */
--text-slate-600: #475569;
--text-slate-700: #334155;
```

### Accent Text Colors
```css
/* Success */
--text-green-300: #86efac;
--text-green-400: #4ade80;

/* Warning */
--text-orange-300: #fdba74;
--text-orange-400: #fb923c;

/* Error */
--text-red-300: #fca5a5;
--text-red-400: #f87171;
```

## Semantic Colors

### Status Colors
```css
/* Success State */
--color-green-500: #22c55e;
--color-green-600: #16a34a;
--color-green-500/20: rgba(34, 197, 94, 0.2);

/* Warning State */
--color-orange-500: #f97316;
--color-orange-600: #ea580c;
--color-orange-500/20: rgba(249, 115, 22, 0.2);

/* Error State */
--color-red-500: #ef4444;
--color-red-600: #dc2626;
--color-red-500/20: rgba(239, 68, 68, 0.2);
```

### Border Colors
```css
/* Default Border */
--border-slate-700: #334155;
--border-slate-600: #475569;

/* Active Border */
--border-red-500: #ef4444;
--border-red-500/30: rgba(239, 68, 68, 0.3);

/* Focus Border */
--focus-red-500: #ef4444;
--focus-red-500/50: rgba(239, 68, 68, 0.5);
```

## Color Contrast (WCAG AA)

### Background/Text Pairs
| Background | Text | Contrast Ratio | WCAG Level |
|-----------|------|---------------|------------|
| bg-slate-900 | text-white | 12.6:1 | AAA |
| bg-slate-800 | text-slate-300 | 7.2:1 | AAA |
| bg-slate-700 | text-slate-200 | 5.7:1 | AA |
| bg-slate-600 | text-slate-100 | 4.5:1 | AA |
| bg-red-500 | text-white | 3.9:1 | AA |

### Interactive States
```css
/* Button Default */
bg-red-600 → text-white (3.9:1 AA)

/* Button Hover */
bg-red-500 → text-white (4.5:1 AA)

/* Button Disabled */
bg-red-600/50 → text-white (7.8:1 AAA)

/* Button Focus */
bg-red-600 + outline-3px → text-white (3.9:1 AA + focus indicator)
```

## Gradient System

### Background Gradients
```css
/* Primary Gradient */
.bg-gradient-to-br.from-slate-900.via-slate-800.to-red-900

/* Button Gradient */
.from-red-600.to-red-700

/* Badge Gradients */
.from-red-400.to-orange-500
.from-blue-400.to-indigo-500
.from-green-400.to-teal-500
.from-purple-400.to-pink-500
```

### Text Gradients
```css
/* Brand Gradient */
.text-gradient-to-r.from-red-400.to-orange-500

/* Hero Title Gradient */
.text-transparent.bg-clip-text.bg-gradient-to-r.from-red-500.to-orange-500
```

## Opacity System

### Background Opacities
```css
--opacity-10: rgba(0, 0, 0, 0.1);
--opacity-20: rgba(0, 0, 0, 0.2);
--opacity-30: rgba(0, 0, 0, 0.3);
--opacity-40: rgba(0, 0, 0, 0.4);
--opacity-50: rgba(0, 0, 0, 0.5);
--opacity-60: rgba(0, 0, 0, 0.6);
--opacity-70: rgba(0, 0, 0, 0.7);
--opacity-80: rgba(0, 0, 0, 0.8);
--opacity-90: rgba(0, 0, 0, 0.9);
```

### Opacity Use Cases
```css
/* Background Overlays */
bg-slate-800/90  /* Form background */
bg-slate-800/60  /* Trust badges */
bg-slate-800/50  /* Benefits cards */

/* Decorative Elements */
bg-red-500/20  /* Badge background */
bg-red-500/10  /* Blob background */
bg-red-500/5   /* Subtle decoration */
```

## Dark Mode Support

### Color Mapping
```css
/* Light Mode (not used in register page) */
--bg-primary: #ffffff;
--text-primary: #1e293b;

/* Dark Mode (default for register) */
--bg-primary: #0f172a;
--text-primary: #ffffff;
```

### Dark Mode Transitions
```css
/* Smooth theme transitions */
transition: background-color 0.3s ease, color 0.3s ease;

/* Reduced motion preference */
@media (prefers-reduced-motion: reduce) {
  * {
    transition: none !important;
  }
}
```

## Color Variables (CSS Custom Properties)

### Root Variables
```css
:root {
  /* Brand Colors */
  --color-red-500: #ef4444;
  --color-orange-500: #f97316;
  --color-cyan-500: #06b6d4;

  /* Backgrounds */
  --color-slate-900: #0f172a;
  --color-slate-800: #1e293b;
  --color-slate-700: #334155;

  /* Text Colors */
  --text-white: #ffffff;
  --text-slate-300: #cbd5e1;
  --text-slate-400: #94a3b8;
  --text-slate-500: #64748b;

  /* Semantic Colors */
  --color-green-500: #22c55e;
  --color-blue-500: #3b82f6;
  --color-purple-500: #a855f7;
}
```

### Tailwind Configuration
```javascript
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      colors: {
        slate: {
          900: '#0f172a',
          800: '#1e293b',
          700: '#334155',
          600: '#475569',
        },
        red: {
          500: '#ef4444',
          600: '#dc2626',
          700: '#b91c1c',
        },
      },
    },
  },
}
```

## Color Usage Guidelines

### Dos
- ✅ Use color to establish visual hierarchy
- ✅ Use semantic colors for feedback (success, warning, error)
- ✅ Maintain WCAG AA contrast ratios (4.5:1 minimum)
- ✅ Use color to group related elements
- ✅ Use gradients for emphasis and branding
- ✅ Support dark mode consistently

### Don'ts
- ❌ Don't use color as the only indicator of meaning
- ❌ Don't use color combinations below WCAG AA
- ❌ Don't use too many colors (limit to 3-4 main colors)
- ❌ Don't use pure black (#000000) or pure white (#ffffff)
- ❌ Don't use color alone to convey information
- ❌ Don't use color combinations that vibrate

## Color Testing Checklist

- [ ] Color contrast meets WCAG AA (4.5:1 minimum)
- [ ] Colors work in both light and dark modes
- [ ] Color combinations don't vibrate
- [ ] Colors work for colorblind users
- [ ] Colors convey meaning beyond aesthetics
- [ ] Focus states are clearly visible
- [ ] Error states use appropriate colors
- [ ] Success states use appropriate colors
- [ ] Loading states use appropriate colors
- [ ] Disabled states are clearly distinguishable

## References
- [WCAG 2.1 Color Contrast](https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum)
- [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)
- [Tailwind Color Palette](https://tailwindcss.com/docs/customizing-colors)
- [<nome progetto> Brand Guidelines](../../../themes/meetup/docs/color-palette.md)


<a id="register-page-enhancements-2662396ce0"></a>

## register page enhancements

Fonte `register-page-enhancements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page enhancements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page enhancements"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Enhancements: Super Clickbait Strategy

This document outlines the enhancements made to the registration page to improve user experience, increase conversion rates, and apply "super clickbait" strategies.

## Objective

The primary goal was to make the registration process more engaging, reassuring, and visually appealing, leveraging psychological triggers to encourage sign-ups.

## Implemented Changes

### 1. `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget.php` Modifications

The `getFormSchema()` method within the `RegisterWidget` was updated to incorporate more engaging microcopy and robust password validation.

*   **Placeholders and Helper Texts:**
    *   Each `TextInput` component (`first_name`, `last_name`, `email`, `password`, `password_confirmation`) now includes `placeholder()` and `helperText()` methods.
    *   These texts are designed to be inviting, benefit-oriented, and guide the user through the input process.
    *   **Examples:**
        *   `first_name.helper_text`: "We'll use this to personalize your experience."
        *   `email.helper_text`: "We'll send you exclusive updates and offers."
        *   `password.helper_text`: "Must be at least 12 characters, including numbers and symbols for ultimate security."

*   **Password Validation:**
    *   The `->rule(PasswordData::make()->getPasswordRule())` was uncommented and activated for the `password` field, ensuring strong password requirements are enforced and communicated clearly to the user.

### 2. Translation File (`Modules/Gdpr/lang/en/register.php`) Updates

New translation keys were added and existing ones were updated to support the microcopy changes and overall "clickbait" messaging.

*   **Updated Register Section:**
    *   `register.title`: Changed to "Unlock Your Pizza Passion: Register Now! 🚀" to be more enticing.
    *   `register.subtitle`: Enhanced to highlight instant access and exclusive benefits.
    *   `register.submit`: Changed to "Claim Your Free Account Now!" for a stronger call to action.
    *   `register.submitting`: Updated to "Igniting your pizza journey..." for a more dynamic feel.

*   **New Field-Specific Translations:**
    *   `fields.first_name.placeholder`, `fields.first_name.helper_text`
    *   `fields.last_name.placeholder`, `fields.last_name.helper_text`
    *   `fields.email.placeholder`, `fields.email.helper_text`
    *   `fields.password.placeholder`, `fields.password.helper_text`
    *   `fields.password_confirmation.placeholder`, `fields.password_confirmation.helper_text`

### 3. `Themes/Meetup/resources/views/pages/auth/register.blade.php` Modifications

The main registration Blade view was enhanced to incorporate social proof.

*   **Social Proof Element:**
    *   A new `div` was added below the subtitle, containing the message: "Trusted by thousands of developers and pizza enthusiasts worldwide!" This builds trust and encourages new users by showing the existing community.

## "Clickbait" Strategies Applied

*   **Benefit-Oriented Language:** Emphasis on "Unlock Your Pizza Passion," "instant access," "exclusive meetups," and "Claim Your Free Account Now!"
*   **Urgency/Exclusivity:** Use of emojis and words like "now" and "exclusive" to create a sense of urgency and special access.
*   **Social Proof:** Highlighting the existing user base to build trust and credibility.
*   **Clear Guidance:** Engaging helper texts and placeholders reduce user friction and clearly communicate expectations.

## Future Considerations

*   A/B testing of different CTA texts and social proof messages.
*   Further visual enhancements within the Blade file (e.g., illustrations, animations).
*   Integration of early email capture in multi-step forms if the registration process becomes more complex.


<a id="register-page-seo-86c5c91ad5"></a>

## register page seo

Fonte `register-page-seo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page seo"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page seo"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page SEO

## Overview
SEO optimization for the registration page focusing on semantic HTML, meta tags, performance, and user engagement.

## Meta Tags

### Essential Meta Tags
```html
<!-- Page Title -->
<title>{{ __('gdpr::register.meta.title') }} - <nome progetto></title>

<!-- Page Description -->
<meta name="description" content="{{ __('gdpr::register.meta.description') }}">

<!-- Viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">

<!-- Character Set -->
<meta charset="UTF-8">

<!-- X-UA-Compatible -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<!-- Canonical URL -->
<link rel="canonical" href="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">

<!-- Alternate Languages -->
<link rel="alternate" hreflang="it" href="https://<nome progetto>.com/it/auth/register">
<link rel="alternate" hreflang="en" href="https://<nome progetto>.com/en/auth/register">
<link rel="alternate" hreflang="de" href="https://<nome progetto>.com/de/auth/register">
<link rel="alternate" hreflang="es" href="https://<nome progetto>.com/es/auth/register">
<link rel="alternate" hreflang="fr" href="https://<nome progetto>.com/fr/auth/register">
<link rel="alternate" hreflang="ru" href="https://<nome progetto>.com/ru/auth/register">
<link rel="alternate" hreflang="x-default" href="https://<nome progetto>.com/it/auth/register">
```

### Open Graph Tags
```html
<!-- Open Graph -->
<meta property="og:title" content="{{ __('gdpr::register.meta.title') }}">
<meta property="og:description" content="{{ __('gdpr::register.meta.description') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">
<meta property="og:image" content="https://<nome progetto>.com/images/og-register.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
```

### Twitter Card Tags
```html
<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ __('gdpr::register.meta.title') }}">
<meta name="twitter:description" content="{{ __('gdpr::register.meta.description') }}">
<meta name="twitter:image" content="https://<nome progetto>.com/images/og-register.jpg">
<meta name="twitter:url" content="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">
```

### Additional Meta Tags
```html
<!-- Robots -->
<meta name="robots" content="index, follow">

<!-- Googlebot -->
<meta name="googlebot" content="index, follow">

<!-- Language -->
<meta name="language" content="{{ app()->getLocale() }}">

<!-- Author -->
<meta name="author" content="<nome progetto>">

<!-- Keywords -->
<meta name="keywords" content="{{ __('gdpr::register.meta.keywords') }}">

<!-- Theme Color -->
<meta name="theme-color" content="#0f172a">

<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

<!-- Favicon -->
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/png" href="/favicon.ico">

<!-- MS Tile Color -->
<meta name="msapplication-TileColor" content="#0f172a">
```

## Semantic HTML

### Document Structure
```html
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
  <!-- Meta tags -->
</head>
<body>
  <!-- Skip navigation -->
  <a href="#main-content" class="sr-only focus:not-sr-only">
    {{ __('gdpr::register.a11y.skip_content') }}
  </a>

  <!-- Main content -->
  <main id="main-content" role="main">
    <!-- Registration page content -->
  </main>

  <!-- Footer (if needed) -->
  <footer role="contentinfo">
    <!-- Footer content -->
  </footer>
</body>
</html>
```

### Heading Hierarchy
```html
<main>
  <!-- H1: Page title (appears once) -->
  <h1>{{ __('gdpr::register.title') }}</h1>

  <!-- H2: Section headings -->
  <section aria-labelledby="form-heading">
    <h2 id="form-heading">{{ __('gdpr::register.sections.registration_form') }}</h2>
    <!-- Form content -->
  </section>

  <section aria-labelledby="benefits-heading">
    <h2 id="benefits-heading">{{ __('gdpr::register.sections.benefits') }}</h2>
    <!-- Benefits content -->
  </section>
</main>
```

### Semantic Elements
```html
<!-- Article: Self-contained content -->
<article class="benefit-card">
  <h3>{{ __('gdpr::register.benefits.community.title') }}</h3>
  <p>{{ __('gdpr::register.benefits.community.cta') }}</p>
</article>

<!-- Section: Thematic grouping -->
<section aria-labelledby="user-info-heading">
  <h2 id="user-info-heading">{{ __('gdpr::register.sections.user_info') }}</h2>
  <!-- User info fields -->
</section>

<!-- Nav: Navigation links -->
<nav aria-label="{{ __('gdpr::register.a11y.language_nav') }}">
  <!-- Language switcher -->
</nav>
```

### ARIA Landmarks
```html
<!-- Banner: Site header -->
<header role="banner">
  <!-- Header content -->
</header>

<!-- Main: Main content -->
<main role="main" id="main-content">
  <!-- Registration form -->
</main>

<!-- Contentinfo: Footer information -->
<footer role="contentinfo">
  <!-- Footer content -->
</footer>

<!-- Navigation: Navigation links -->
<nav role="navigation" aria-label="{{ __('gdpr::register.a11y.language_nav') }}">
  <!-- Language switcher -->
</nav>
```

## Structured Data

### Organization Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<nome progetto>",
  "url": "https://<nome progetto>.com",
  "logo": "https://<nome progetto>.com/logo.svg",
  "description": "{{ __('gdpr::register.meta.description') }}",
  "sameAs": [
    "https://twitter.com/<nome progetto>",
    "https://github.com/laraxot/<nome progetto>.com",
    "https://linkedin.com/company/<nome progetto>"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "customer service",
    "email": "info@<nome progetto>.com"
  }
}
</script>
```

### WebPage Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ __('gdpr::register.meta.title') }}",
  "description": "{{ __('gdpr::register.meta.description') }}",
  "url": "{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}",
  "inLanguage": "{{ app()->getLocale() }}",
  "datePublished": "[DATE]",
  "dateModified": "[DATE]",
  "isPartOf": {
    "@type": "WebSite",
    "name": "<nome progetto>",
    "url": "https://<nome progetto>.com"
  }
}
</script>
```

### Breadcrumb Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "{{ __('gdpr::register.breadcrumb.home') }}",
      "item": "https://<nome progetto>.com"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ __('gdpr::register.breadcrumb.register') }}",
      "item": "{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}"
    }
  ]
}
</script>
```

## Performance Optimization

### Core Web Vitals Targets
- **LCP (Largest Contentful Paint)**: < 2.5s
- **FID (First Input Delay)**: < 100ms
- **CLS (Cumulative Layout Shift)**: < 0.1

### Optimization Strategies
```html
<!-- Preload critical resources -->
<link rel="preload" href="/fonts/inter.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/css/app.css" as="style">
<link rel="preload" href="/js/app.js" as="script">

<!-- Defer non-critical resources -->
<script defer src="/js/analytics.js"></script>

<!-- Lazy load images -->
<img src="placeholder.jpg" data-src="actual.jpg" loading="lazy" alt="">

<!-- Inline critical CSS -->
<style>
  /* Critical CSS for above-the-fold content */
</style>
```

### Image Optimization
```html
<!-- Responsive images with srcset -->
<img
  srcset="
    image-320.jpg 320w,
    image-640.jpg 640w,
    image-1024.jpg 1024w,
    image-1920.jpg 1920w
  "
  sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
  src="image-1024.jpg"
  alt="{{ __('gdpr::register.image.alt') }}"
  loading="lazy"
  width="1920"
  height="1080"
>

<!-- WebP format with fallback -->
<picture>
  <source srcset="image.webp" type="image/webp">
  <source srcset="image.jpg" type="image/jpeg">
  <img src="image.jpg" alt="{{ __('gdpr::register.image.alt') }}">
</picture>
```

## URL Structure

### Clean URLs
```
✅ Good: https://<nome progetto>.com/it/auth/register
❌ Bad: https://<nome progetto>.com/it/auth/register?step=1
```

### URL Parameters
- Avoid unnecessary URL parameters
- Use canonical URLs to prevent duplicate content
- Implement proper redirects for URL changes

### HTTPS
- Always use HTTPS for security and SEO
- Implement HSTS headers
- Use SSL certificates from trusted providers

## Content Optimization

### Keyword Placement
```html
<!-- Include keywords naturally in -->
- Page title (H1)
- Meta description
- First paragraph
- Subheadings (H2, H3)
- Image alt text
- URL slug
```

### Content Length
- **Minimum**: 300 words
- **Optimal**: 500-1000 words
- **Maximum**: 2000 words (long-form content)

### Content Quality
- Unique and original content
- Accurate and up-to-date information
- Clear and concise language
- Proper grammar and spelling
- Relevant to user intent

## Internal Linking

### Link Structure
```html
<!-- Internal links to relevant pages -->
<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/events') }}">
  {{ __('gdpr::register.link.events') }}
</a>

<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/about') }}">
  {{ __('gdpr::register.link.about') }}
</a>

<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/contact') }}">
  {{ __('gdpr::register.link.contact') }}
</a>
```

### Link Best Practices
- Use descriptive anchor text
- Limit links per page (100 max)
- No broken links
- Relevant to page content
- Open external links in new tab

## Mobile SEO

### Mobile-First Design
- Responsive design for all devices
- Touch-friendly interface (44x44px minimum)
- Fast loading on mobile networks
- No intrusive interstitials
- Readable text without zooming

### Mobile-Specific Meta Tags
```html
<!-- Viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Mobile-specific CSS -->
<link rel="stylesheet" href="/css/mobile.css" media="screen and (max-width: 768px)">

<!-- Accelerated Mobile Pages (AMP) - optional -->
<link rel="amphtml" href="https://<nome progetto>.com/it/auth/register/amp">
```

## SEO Testing Checklist

- [ ] Meta tags are present and correct
- [ ] Title tags are unique and descriptive
- [ ] Meta descriptions are compelling
- [ ] H1 tags are present and unique
- [ ] Heading hierarchy is correct
- [ ] Images have alt text
- [ ] URLs are clean and descriptive
- [ ] Internal links are relevant
- [ ] Page loads quickly (< 3s)
- [ ] Page is mobile-friendly
- [ ] Structured data is present
- [ ] Canonical URLs are set
- [ ] Sitemap is updated
- [ ] Robots.txt is configured
- [ ] HTTPS is implemented
- [ ] Core Web Vitals are good

## SEO Tools

### Google Tools
- [Google Search Console](https://search.google.com/search-console)
- [Google Analytics](https://analytics.google.com)
- [Google PageSpeed Insights](https://pagespeed.web.dev)
- [Google Structured Data Testing Tool](https://search.google.com/structured-data/testing-tool)

### Third-Party Tools
- [Screaming Frog SEO Spider](https://www.screamingfrog.com/seo-spider/)
- [Ahrefs](https://ahrefs.com)
- [SEMrush](https://www.semrush.com)
- [Moz](https://moz.com)

## References
- [Google SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)
- [Schema.org](https://schema.org)
- [Open Graph Protocol](https://ogp.me)
- [Twitter Cards](https://developer.twitter.com/en/docs/twitter-for-websites/cards/overview/abouts-cards)
- [Core Web Vitals](https://web.dev/vitals/)
