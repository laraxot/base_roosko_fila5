# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/resource-table-columns.md`

---
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
---

# Colonne delle Resource — verifica 2026-09-10

## Evidenze e decisioni

Consent e Event usano UUID: nessuna formattazione numerica. Consent espone treatment(), subject_id, accepted_at, revoked_at; non esiste subject() né is_accepted. Migrazioni 2024_01_01_000005/000006. Event cifra ip senza accessor di decifratura: non esporre ciphertext come IP. Profile eredita User BaseProfile: usare nomi, email e telefono confermati dalle migrazioni profiles. Treatment documentVersion/documentUrl confermati dalla migrazione 000002.

## Contratto e verifica

Ogni getTableColumns restituisce array<string, Column>. Le colonne primarie supportano lettura e ricerca; metadati tecnici restano selezionabili. Nessun campo aggiunto senza evidenza nel modello e nello schema/produttore Sushi. QMD search tentato prima delle modifiche: indisponibile per incompatibilità ABI better-sqlite3 (127/147); consultati direttamente sorgenti e documentazione.


---

## Fonte: `docs/wiki/rules/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Gdpr Module - rules Index

## Purpose
Index for Gdpr module rules.

## On-Demand Loading

```bash
qmd search "Gdpr rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/scopo.md`

---
qmd: "scopo"
issues: []
discussions: []
title: "Scopo"
type: documentation
tags: [gdpr, module]
created: 2026-10-06
updated: 2026-10-06
---

# Gdpr — Scopo (BMAD)
**Bold**: Conformità GDPR, cookie consent, consensi, log attività, dati personali.
**Minimal**: Actions, Listeners, Filament, Models; docs/bmad include `phpstan-errors-bmad-story.md`; docs/wiki presente.
**Actionable**: Consultare `docs/bmad/phpstan-errors-bmad-story.md` per errori noti; `docs/wiki/` per log ricerca.
**Durable**: Scopo GDPR (consenso + log); errori non corretti, solo documentati.


---

## Fonte: `docs/wiki/topics/cookie-consent.md`

---
title: "Topic cookie-consent"
type: digest
status: active
qmd: "digest ceiling 100 cookie-consent"
---

# Topic cookie-consent

Sintesi automatica di 4 documenti (chiave `cookie-consent`).

## cookie-consent

_Fonte: `_integration/cookie-consent.md`_



## cookie-consent

_Fonte: `cookie-consent.md`_

https://github.com/whitecube/laravel-cookie-consent

https://devpeel.com/how-to-add-gdpr-cookie-consent-in-laravel/#google_vignette

https://codebrisk.com/blog/make-your-laravel-app-compliant-with-the-eu-gdpr-cookie-law

https://github.com/statikbe/laravel-cookie-consent

https://github.com/scify/laravel-cookies-consent

## cookie-consent

_Fonte: `packages/cookie-consent.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

## Implementazione Cookie Consent

_Fonte: `roadmap/cookie-consent.md`_

# Implementazione Cookie Consent

## Stato
- **Completamento**: 90%
- **Priorità**: Alta
- **Difficoltà**: Media

## Descrizione
Implementazione del sistema di gestione del consenso ai cookie conforme al GDPR, con supporto per:
- Categorizzazione cookie
- Gestione preferenze
- Log consensi
- Banner personalizzabile

## Architettura
```php
class CookieConsentController extends Controller
{
    public function show()
    {
        return view('gdpr::cookie-consent', [
            'categories' => CookieCategory::all(),
            'preferences' => auth()->user()?->cookiePreferences
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [


---

## Fonte: `docs/wiki/topics/dry-kiss.md`

---
title: "Topic dry-kiss"
type: digest
status: active
qmd: "digest ceiling 100 dry-kiss"
---

# Topic dry-kiss

Sintesi automatica di 3 documenti (chiave `dry-kiss`).

## DRY & KISS Analysis - Modulo Gdpr

_Fonte: `analysis/dry-kiss-analysis.md`_

# DRY & KISS Analysis - Modulo Gdpr

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 94%  
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel
```php
abstract class BaseModel extends \Modules\Xot\Models\XotBaseModel
{
    protected $connection = 'user';  // Condivide DB con User
    
    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}
```

**Righe:** 13  
**DRY Level:** ✅ 94%  
**Nota:** Usa connection 'user' (condiviso)

## 🎯 Raccomandazioni
- ✅ Connection 'user': Corretto (dati GDPR con utenti)
- ⏸️ verified_at: Valutare se necessario

## 🐄✨ DRY & KISS Analysis - Modulo Gdpr

_Fonte: `dry-kiss-analysis-conflict.md`_

# 🐄✨ DRY & KISS Analysis - Modulo Gdpr

**Data Analisi:** [DATE]
**Status:** ✅ REFACTORING COMPLETATO (Parziale)

---

title: "dry kiss analysis conflict"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis conflict"
issues: []
discussions: []
## 📊 Struttura Modulo

| Categoria | Quantità | Note |
|-----------|----------|------|
| **Models** | 13 | Base models refactorati |
| **Resources** | 4 | - |
| **Docs** | 78+ | In aggiornamento |

---

## 🎯 VALUTAZIONE COMPLESSIVA

| Principio | Score | Stato |
|-----------|-------|-------|

## DRY & KISS Analysis - Modulo Gdpr

_Fonte: `dry-kiss-analysis.md`_

# DRY & KISS Analysis - Modulo Gdpr

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 94%  
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel
```php
abstract class BaseModel extends \Modules\Xot\Models\XotBaseModel
{
    protected $connection = 'user';  // Condivide DB con User
    
    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}
```

**Righe:** 13  
**DRY Level:** ✅ 94%  
**Nota:** Usa connection 'user' (condiviso)

## 🎯 Raccomandazioni
- ✅ Connection 'user': Corretto (dati GDPR con utenti)
- ⏸️ verified_at: Valutare se necessario


---

## Fonte: `docs/wiki/topics/register-page.md`

---
title: "Topic register-page"
type: digest
status: active
qmd: "digest ceiling 100 register-page"
---

# Topic register-page

Sintesi automatica di 8 documenti (chiave `register-page`).

## Register Page Animations System

_Fonte: `register-page-animations.md`_

# Register Page Animations System

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](domain-01.md). Storia: [stories/0021-register-copy-project-agnostic.story.md](product-stories-01.md).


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

## Register Page Color System

_Fonte: `register-page-color-system.md`_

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

## Register Page Design Research 2026

_Fonte: `register-page-design-research.md`_

# Register Page Design Research 2026

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](domain-01.md). Storia: [stories/0021-register-copy-project-agnostic.story.md](product-stories-01.md).


This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive research from top design resources.

## Sources Studied

1. **Dribbble** - 345+ register page designs from world's best designers
2. **LandingFolio** - Signup inspiration gallery
3. **JustinMind** - 40+ inspiring signup form examples
4. **MockPlus** - 50 latest login page examples
5. **UserPilot** - Anatomy of signup UI (14 best examples)
6. **Colorlib** - Registration form patterns
7. **JavaScript.PlainEnglish** - 13 beautiful login pages
8. **UXPin** - Best signup page examples

## Core Design Principles

### 1. Minimalism & Focus
**Pattern**: Less is more - limit fields to essentials only
- **Best Practice**: 3-4 fields maximum (name, email, password)
- **Conversion Impact**: +50% conversion rate reduction from 4 to 3 fields
- **Examples**: Monday, Asana, Gmail, ChatGPT

### 2. Visual Hierarchy
**Pattern**: Clear organization of information with visual cues
- **Section Headers**: Use icons + bold text for section 

## Register Page Enhancements: Super Clickbait Strategy

_Fonte: `register-page-enhancements.md`_

# Register Page Enhancements: Super Clickbait Strategy

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](domain-01.md). Storia: [stories/0021-register-copy-project-agnostic.story.md](product-stories-01.md).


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
        *   `email.helper_text`: "We'll 

## Register Page Layout System

_Fonte: `register-page-layout-system.md`_

# Register Page Layout System

## Overview
Layout system for the registration page optimized for mobile-first experience and accessibility.

## Design Principles

### Mobile-First Approach
- **Primary viewport**: Mobile (320px - 768px)
- **Breakpoints**:
  - Mobile: 320px - 768px
  - Tablet: 768px - 1024px
  - Desktop: 1024px+

### Container Sizing
```css
/* Mobile */
max-w-3xl (768px)
padding: py-4, px-3

/* Tablet */
max-w-4xl (896px)
padding: py-6, px-4

/* Desktop */
max-w-5xl (1152px)
padding: py-8, px-4
```

## Register Page SEO

_Fonte: `register-page-seo.md`_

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

## Register Page Typography System

_Fonte: `register-page-typography.md`_

# Register Page Typography System

## Overview
Typography system for the registration page optimized for readability, accessibility, and mobile-first experience.

## Font Family

### Primary Font
```css
/* Inter - Modern sans-serif */
font-family: 'Inter', system-ui, -apple-system, sans-serif;

/* Fallback stack */
system-ui → -apple-system → BlinkMacSystemFont → 'Segoe UI' → Roboto → sans-serif
```

### Font Loading
```html
<!-- Preload Inter font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
```

### Font Weights
```css
--font-weight-normal: 400;
--font-weight-medium: 500;
--font-weight-semibold: 600;

## Register Page WCAG Compliance

_Fonte: `register-page-wcag.md`_

# Register Page WCAG Compliance

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](domain-01.md). Storia: [stories/0021-register-copy-project-agnostic.story.md](product-stories-01.md).


## Overview
WCAG 2.1 compliance for the registration page ensuring accessibility for all users.

## WCAG 2.1 Principles

### POUR Principles
- **Perceivable**: Information must be presentable in ways users can perceive
- **Operable**: Interface components must be operable
- **Understandable**: Information and operation must be understandable
- **Robust**: Content must be robust enough to be interpreted by assistive technologies

## Perceivable

### 1.1 Text Alternatives (Level A)

#### Images
```html
<!-- Decorative images -->
<img src="decoration.svg" alt="" aria-hidden="true">

<!-- Informative images -->
<img src="pizza-icon.svg" alt="{{ __('gdpr::register.a11y.pizza_icon') }}">

<!-- Complex images -->


---

## Fonte: `docs/wiki/topics/roadmap.md`

---
title: "Topic roadmap"
type: digest
status: active
qmd: "digest ceiling 100 roadmap"
---

# Topic roadmap

Sintesi automatica di 3 documenti (chiave `roadmap`).

## roadmap

_Fonte: `development/roadmap.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

## roadmap

_Fonte: `roadmap/roadmap.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/2025-q4-roadmap-Modules.md

## Product Roadmap - Gdpr Module

_Fonte: `roadmap.md`_

# Product Roadmap - Gdpr Module

## 🎯 Vision & Strategy
Develop the Gdpr Module as a high-performance, specialized component of the Laraxot ecosystem.

## 🗓️ Timeline
### Q1 2026: Foundation
- Standardize Gdpr Module Documentation - *Status: Shipped*
- PHPStan Level 10 Audit - *Status: In Progress*


---

## Fonte: `docs/wiki/topics/schema.md`

---
title: "Topic schema"
type: digest
status: active
qmd: "digest ceiling 100 schema"
---

# Topic schema

Sintesi automatica di 3 documenti (chiave `schema`).

## Gdpr Module Schema

_Fonte: `schema.md`_

# Gdpr Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Gdpr
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Gdpr/`
- **Docs:** `laravel/Modules/Gdpr/docs/`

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

## Wiki Schema - Gdpr

_Fonte: `wiki/SCHEMA.md`_

# Wiki Schema - Gdpr

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`

## Gdpr Module — Wiki Schema

_Fonte: `wiki/schema.md`_

# Gdpr Module — Wiki Schema

## Struttura wiki

```
docs/
  wiki/
    index.md       ← indice navigabile (obbligatorio)
    log.md         ← log operazioni (obbligatorio)
    schema.md      ← questo file
    concepts/      ← pattern e regole architetturali
    entities/      ← consent, treatment, profile
```

## Regole ingest

- `docs/` = raw source layer (immutabile)
- `docs/wiki/` = compiled wiki layer (LLM aggiorna)
- Nuovi concetti → `concepts/<kebab-case>.md`

## QMD collection

```bash
qmd search "gdpr consent" -c mod-gdpr
```
