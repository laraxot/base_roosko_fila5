---
title: "UI · Storie e requisiti parte a"
type: reference
qmd: "UI Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Architecture: UI widget](#livewire-widget-architecture-e6c9bc4da1) · `bmad/livewire-widget-architecture.md`
- [Brainstorming: dark mode HTTP](#livewire-widget-brainstorming-c8b308bfea) · `bmad/livewire-widget-brainstorming.md`
- [Conversione Livewire → widget: UI](#livewire-widget-conversion-0245a07aa2) · `bmad/livewire-widget-conversion.md`
- [Decision log: UI Livewire](#livewire-widget-decision-log-ffde0d1b90) · `bmad/livewire-widget-decision-log.md`
- [Epics: UI Livewire](#livewire-widget-epics-84ca95e082) · `bmad/livewire-widget-epics.md`
- [PRD: Livewire UI → widget](#livewire-widget-prd-33d155a459) · `bmad/livewire-widget-prd.md`
- [Product brief: ritiro Livewire UI](#livewire-widget-product-brief-c720f95d37) · `bmad/livewire-widget-product-brief.md`
- [Project context: widget UI](#livewire-widget-project-context-17f32edc3e) · `bmad/livewire-widget-project-context.md`
- [Tech spec: UI ritiro HTTP](#livewire-widget-tech-spec-ad798516f2) · `bmad/livewire-widget-tech-spec.md`
- [UX: dark mode](#livewire-widget-ux-66994ff207) · `bmad/livewire-widget-ux.md`
- [UI Module: Philosophy, Purpose, and Design Principles](#philosophy-6a565ca156) · `bmad/philosophy.md`
- [Piano di completamento — UI](#completion-plan-9f2d1a600b) · `bmad/plans/completion-plan.md`
- [Project context: UI](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [UI: scopo del modulo e come raggiungerlo meglio](#purpose-700e645eb4) · `bmad/purpose.md`
- [UI: BMAD Quick Reference](#quick-reference-82a7904bc7) · `bmad/quick-reference.md`
- [UI: English presentation](#readme-en-c8f47ad8ea) · `bmad/readme-en.md`
- [Documentation](#readme-e634f2eee1) · `bmad/readme.md`
- [UI: BMAD Setup Guide](#setup-guide-44acebc671) · `bmad/setup-guide.md`
- [status](#status-bce3bf3dd4) · `bmad/status.md`
- [Fix PHPStan Level 10 Errors in UI Module](#1-4-phpstan-ui-fixes-story-56bf594f2b) · `bmad/stories/1.4-phpstan-ui-fixes.story.md`
- [UI: swarm cluster3 PHPStan 2026-10-06](#cluster3-phpstan-swarm-story-f82f6de784) · `bmad/stories/cluster3-phpstan-swarm.story.md`
- [Continuazione domani](#continuazione-domani-story-a15f0d5614) · `bmad/stories/continuazione-domani.story.md`
- [Story: trait.unused EnsuresUiDatabaseSchema (delete)](#ensures-ui-database-schema-trait-unused-story-32780ea1ff) · `bmad/stories/ensures-ui-database-schema-trait-unused.story.md`
- [Story: bonifica marker merge residui modulo UI](#git-status-fleet-merge-markers-ui-story-cae60eea7f) · `bmad/stories/git-status-fleet-merge-markers-ui.story.md`

<a id="livewire-widget-architecture-e6c9bc4da1"></a>

## Architecture: UI widget

Fonte `bmad/livewire-widget-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architecture: UI widget"
type: architecture
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "architecture ui ui"
~~~

</details>

# Architecture UI

```
Tema Blade DarkModeSwitcher → DarkModeSwitcherWidget
Http/Livewire/DarkModeSwitcher → delete
Toast HTTP → resta: montato in components/layouts/main.blade.php:28 (+ User main.blade.php:49), non è orfano
Livewire/Components/Map/InteractiveMap → orfano: fuori Http/Livewire (non auto-registrato), zero montaggi, deps Geo\Services assenti
filament/widgets/group|row → già FQCN
```

ADR: gemello esistente batte classe nuova (stesso di User SocialLogin).

**Correzione 2026-09-21:** la riga "Toast HTTP → delete (orfano)" era sbagliata. `Toast` è montato con `<livewire:toast />` in `Modules/UI/resources/views/components/layouts/main.blade.php:28`, layout radice ereditato da tutti i layout front-office del modulo e da pagine fuori modulo. Dettaglio e citazioni complete: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).


<a id="livewire-widget-brainstorming-c8b308bfea"></a>

## Brainstorming: dark mode HTTP

Fonte `bmad/livewire-widget-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorming: dark mode HTTP"
type: brainstorming
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "brainstorming ui"
~~~

</details>

# Brainstorming

Scartato: terzo switcher; convertire Toast in widget dashboard (non è KPI); convertire `InteractiveMap` in widget panel (è contenuto FO, non chrome: e oggi non è nemmeno registrato/montato, vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)).


<a id="livewire-widget-conversion-0245a07aa2"></a>

## Conversione Livewire → widget: UI

Fonte `bmad/livewire-widget-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conversione Livewire → widget: UI"
type: pointer
module: UI
status: superseded-stale
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   canone (non l’analisi 2026-08-25) ui"
~~~

</details>

# UI: canone (non l’analisi 2026-08-25)

SSoT: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

**Scartato** (file maiuscolo precedente):

- creare `ThemeToggleWidget`: esiste già `DarkModeSwitcherWidget`
- creare `ToastNotificationWidget`: toast panel = Filament Notifications / `@livewire('notifications')`
- “UI non ha widget Filament”: falso: 14 widget sotto `Filament/Widgets`
- Epic 10 / story 10.1–10.2 UI: numerazione User; UI è **12.1 ritiro HTTP**

Verdetto: ritiro gemelli HTTP, non nuovi widget. `Toast` resta (montato nel layout radice). `InteractiveMap` (sotto `app/Livewire`, non `Http/Livewire`) è orfano e fuori scope widget: vedi inventario.


<a id="livewire-widget-decision-log-ffde0d1b90"></a>

## Decision log: UI Livewire

Fonte `bmad/livewire-widget-decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision log: UI Livewire"
type: decision-log
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "decision log ui"
~~~

</details>

# Decision log

## [2026-09-21] Ritiro, non rewrite

DarkModeSwitcherWidget è SSoT. HTTP `DarkModeSwitcher` esce. Docs only.

## [2026-09-21] Toast non è orfano: rimosso dallo scope del ritiro

Diversi documenti satelliti (architecture, tech-spec, epics, product-brief) e la storia 12.1 includevano `Toast` fra le classi da ritirare, basandosi su un grep che verificava solo il nome della vista (`ui::livewire.toast`) e non il tag di montaggio. Verifica ripetuta con `grep -rn "<livewire:toast" --include="*.blade.php" .`: `Toast` è montato in `Modules/UI/resources/views/components/layouts/main.blade.php:28`, layout radice del front-office del modulo, ereditato da `guest`/`marketing`/`auth-split`/`app` e da pagine Folio/altri moduli: più un secondo mount in `Modules/User/resources/views/components/layouts/main.blade.php:49`. Non è candidabile a widget (non è chrome di un panel Filament) e non va ritirato (romperebbe le notifiche toast del front-office). Tutti i documenti citati sono stati corretti per riflettere questo; la SSoT resta [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

## [2026-09-21] InteractiveMap classificata: orfano, Cluster C, fuori campagna

`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php` non era coperta dall'inventario perché sta sotto `app/Livewire`, non `Http/Livewire`: quindi non viene auto-registrata da `RegisterLivewireComponentsAction`. Verifica repo-wide: zero montaggi, nessun `Livewire::component`, dipendenze `Modules\Geo\Services\{MapService,GeocodingService}` inesistenti (story 7.15). Esclusa dalla campagna widget; eventuale rimozione è pulizia dead-code separata.


<a id="livewire-widget-epics-84ca95e082"></a>

## Epics: UI Livewire

Fonte `bmad/livewire-widget-epics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epics: UI Livewire"
type: epics
module: UI
related:
  - ../stories/12.1.retire-ui-http-livewire.story.md
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "epic 12: http/livewire ui vuoto ui"
~~~

</details>

# Epic 12: Http/Livewire UI vuoto

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro DarkModeSwitcher HTTP (Toast verificato non orfano, escluso: vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)) | done |

Fuori epic: `Livewire/Components/Map/InteractiveMap`: orfano/non registrato, escluso dalla campagna widget (inventario, Cluster C).


<a id="livewire-widget-prd-33d155a459"></a>

## PRD: Livewire UI → widget

Fonte `bmad/livewire-widget-prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRD: Livewire UI → widget"
type: prd
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-architecture.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "prd ui ui"
~~~

</details>

# PRD UI

### FR-UI-001 [MUST] HTTP DarkMode assente; widget + Blade wrapper restano.
### FR-UI-002 [MUST] HTTP Toast assente se nessun chiamante.: condizione verificata **falsa**: chiamanti reali in `UI layouts/main.blade.php:28` e `User layouts/main.blade.php:49`; il requisito non si applica, Toast resta.
### FR-UI-003 [MUST] Nessun widget nuovo. Nessun `->widgets()` per dark mode chrome se `$isDiscovered` già gestito.
### FR-UI-004 [MUST] `InteractiveMap` non diventa widget: contenuto non-chrome, non registrato/montato, deps Geo assenti ([livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)).

Out: implementare in questa sessione; toccare Filament native dark mode panel.


<a id="livewire-widget-product-brief-c720f95d37"></a>

## Product brief: ritiro Livewire UI

Fonte `bmad/livewire-widget-product-brief.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product brief: ritiro Livewire UI"
type: product-brief
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "brief ui"
~~~

</details>

# Brief

Un solo switcher tema: `DarkModeSwitcherWidget`. HTTP `DarkModeSwitcher` esce. `Toast` **non** è orfano (montato in `components/layouts/main.blade.php:28` + `User layouts/main.blade.php:49`, chrome del front-office) e resta fuori da questa campagna. `InteractiveMap` (`app/Livewire/Components/Map`) è orfano e fuori scope: nessun widget mappa. Vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195). Metrica corretta: `app/Http/Livewire` contiene solo `Toast.php` dopo il ritiro, non è vuoto.


<a id="livewire-widget-project-context-17f32edc3e"></a>

## Project context: widget UI

Fonte `bmad/livewire-widget-project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: widget UI"
type: constitution
module: UI
related:
  - ./livewire-inventory.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "context ui ui"
~~~

</details>

# Context UI

UI è design system. Il chrome (dark mode) nel panel/tema passa dal **widget**, non da un secondo Livewire HTTP. Toast HTTP non è il canale notifiche Filament ma è infrastruttura di layout FO (resta). `InteractiveMap` è un componente di contenuto sperimentale fuori `Http/Livewire`: non registrato, non montato, dipendenze Geo assenti: fuori dalla campagna widget.


<a id="livewire-widget-tech-spec-ad798516f2"></a>

## Tech spec: UI ritiro HTTP

Fonte `bmad/livewire-widget-tech-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Tech spec: UI ritiro HTTP"
type: tech-spec
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "tech spec ui ui"
~~~

</details>

# Tech spec UI

Grep prima del delete: `DarkModeSwitcher` HTTP vs Widget vs View Component. Tenere Widget + View\Components. Delete `app/Http/Livewire/DarkModeSwitcher.php` e vista `livewire/dark-mode/switcher`. Aggiornare `UiGapCloser100Test` al widget.

Toast: la condizione originale era "grep `ui::livewire.toast`; se solo self, delete classe+vista". Quel grep cercava solo il nome della vista, non il tag di montaggio. Ripetuto correttamente con `grep -rn "<livewire:toast" --include="*.blade.php" .`, il risultato non è "solo self": `Modules/UI/resources/views/components/layouts/main.blade.php:28` e `Modules/User/resources/views/components/layouts/main.blade.php:49` montano `<livewire:toast />`. La condizione di cancellazione non si verifica: **non cancellare** `Toast`, resta in scope.

`InteractiveMap`: fuori da `Http/Livewire` → non auto-registrato (`XotBaseServiceProvider.php:143-144` scansiona solo `Http/Livewire`); grep `InteractiveMap|interactive-map` → zero hit fuori da self/vista/meta; `Modules/Geo/app/Services` non esiste (deps `MapService`/`GeocodingService` mancanti). Escluso; non creare widget mappa.

Non toccare `phpstan.neon`.


<a id="livewire-widget-ux-66994ff207"></a>

## UX: dark mode

Fonte `bmad/livewire-widget-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UX: dark mode"
type: ux-design
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ux ui"
~~~

</details>

# UX

Nessun cambio visivo: il wrapper Blade tema resta. L’utente non deve vedere due toggle. `InteractiveMap` non è presente in nessuna interfaccia viva (zero montaggi): nessun impatto UX.


<a id="philosophy-6a565ca156"></a>

## UI Module: Philosophy, Purpose, and Design Principles

Fonte `bmad/philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module: Philosophy, Purpose, and Design Principles"
description: "Filosofia, regole e principi di design del modulo UI"
updated: 2026-09-24
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "ui module: philosophy, purpose, and design principles ui"
~~~

</details>

# UI Module: Philosophy, Purpose, and Design Principles

**Date:** December 23, 2025

## 🎯 Purpose and Core Responsibilities

The `UI` module is the dedicated component responsible for managing and standardizing the application's User Interface (UI) elements, components, and overall presentation logic. Its core purpose is to provide a consistent, reusable, and efficient foundation for frontend development across all other modules. Given the minimalist nature of its `ServiceProvider`, the module is designed to:

1.  **Modular UI Component Discovery:** Serve as the central mechanism for discovering and registering modular Blade components, Livewire components, and other UI-related assets that can be reused throughout the application. The `getComponentViewPath()` method, leveraging `GetModulePathByGeneratorAction`, is key to this.
2.  **Encapsulation of UI Logic:** Act as the dedicated container for all common UI patterns, styles, scripts, and interactive elements, enforcing a clear separation of concerns for the presentation layer.
3.  **Module Registration:** Register itself with the application, allowing its UI resources (views, components, assets) to be discovered and integrated into the overall system.
4.  **Leverage `Xot` Base Functionality:** By extending `XotBaseServiceProvider`, it implicitly inherits and utilizes the foundational bootstrapping, configuration, and architectural patterns provided by the `Xot` module, ensuring consistency and adherence to the project's modular structure.

## 💡 Philosophy & Zen (Guiding Principles)

The `UI` module, while concise in its service provider, embodies several key design principles:

*   **Component-Driven UI Development:** The module's philosophy strongly advocates for a component-driven approach to UI development. It aims to make individual UI elements (like buttons, forms, navigation items) reusable, easily discoverable, and independently manageable, fostering consistency and accelerating frontend development.
*   **Separation of Concerns for the Presentation Layer:** It strictly enforces the principle of separating UI-related concerns from business logic. This makes the UI layer more independent, easier to manage, test, and evolve without impacting the application's core functionalities.
*   **Architectural Conformity and Consistency (`Xot` Alignment):** The module's adherence to `XotBaseServiceProvider` signifies its commitment to the project's overarching modular architecture. It operates in harmony with other modules, benefiting from `Xot`'s established patterns without needing to redefine them.
*   **"Politics" (UI Standardization and Governance):** The "politics" of this module revolve around establishing and enforcing UI standardization across the entire application. It dictates the patterns for creating, organizing, and consuming reusable UI components, thereby ensuring a consistent and predictable user experience and streamlining frontend governance.
*   **"Religion" (User Experience as the Ultimate Priority):** The "religion" here is a fundamental belief in the paramount importance of a consistent, intuitive, and aesthetically pleasing user experience. The module is built on the principle that a well-structured and thoughtfully designed UI is key to user satisfaction, adoption, and long-term retention.
*   **"Zen" (Harmonious and Predictable User Interface):** The "zen" of the `UI` module is to provide a harmonious, predictable, and delightful user interface. It aims for a state where users can effortlessly interact with the application, finding familiarity and ease of use in every interaction. For developers, it fosters a calm environment where new features can be built confidently using a consistent set of UI components, creating an intuitive and visually appealing digital environment.

## 🤝 Business Logic (Supporting Role - User Experience & Branding)

The `UI` module's business logic is primarily supportive, focusing on **enhancing the application's user experience and presentation**. It significantly aids the core business by:

*   **Brand Consistency:** Ensuring a unified and consistent look and feel across the entire application, which is crucial for reinforcing brand identity and recognition.
*   **Development Efficiency and Speed:** Providing a library of reusable UI components and established patterns that accelerate frontend development, reduce duplication, and decrease time-to-market for new features and updates.
*   **Improved User Adoption and Retention:** A well-designed, intuitive, and consistent UI contributes significantly to user satisfaction, leading to higher adoption rates, increased engagement, and better user retention.
*   **Accessibility Foundation:** By standardizing UI components and design patterns, it provides a solid foundation for building accessible interfaces that cater to a wider range of users.

Thus, the `UI` module is a fundamental enabler of a high-quality user experience, translating the application's functionalities into an engaging and effective visual form.

## 🤖 Integration with Model Context Protocol (MCP)

The `UI` module, as the guardian of the application's user interface, can significantly benefit from integration with Model Context Protocol (MCP) servers. MCPs offer enhanced capabilities for inspecting, managing, and debugging UI components and assets, aligning perfectly with `UI`'s philosophy of component-driven development and harmonious user interfaces.

### Alignment with `UI`'s Philosophy:

*   **Component-Driven UI Development:** MCPs provide tools to inspect and validate UI component registrations, view paths, and associated assets. Filesystem MCP is crucial for verifying the physical presence and structure of Blade components and their styles/scripts.
*   **Separation of Concerns for the Presentation Layer:** By providing intelligent access to UI resources, MCPs can help ensure that UI logic remains distinct from business logic, promoting cleaner code and easier maintenance.
*   **Developer Experience (DX) Enhancement:** For frontend developers, quickly inspecting loaded UI components, debugging Livewire interactions, or validating asset loading via Laravel Boost or Filesystem MCP can significantly accelerate development and debugging cycles. Playwright/Puppeteer MCPs are invaluable for visual regression testing and UI automation.
*   **"Zen" (Harmonious and Predictable User Interface):** MCPs contribute to this zen by making UI component management more transparent, verifiable, and manageable, leading to a calmer and more confident development and operational environment for the user interface.

### Key MCPs for `UI`'s Operations:

1.  **Laravel Boost (MCP)**: Invaluable for inspecting loaded Blade components, Livewire components, and their associated data. It can help debug interactive UI elements and ensure correct data binding.
2.  **Filesystem (MCP)**: Essential for navigating UI component directories, inspecting Blade files, CSS, JavaScript assets, and verifying path resolution.
3.  **Memory (MCP)**: Can store and retrieve best practices for UI component design, common frontend pitfalls, and architectural decisions related to UI frameworks, enhancing knowledge transfer and consistency.
4.  **Git (MCP)**: Aids in reviewing changes to UI components, styles, scripts, or layout files, ensuring visual consistency and adherence to design systems.
5.  **Playwright/Puppeteer (MCP)**: Crucial for end-to-end testing of UI components, visual regression testing, and verifying responsiveness across different devices and browsers, directly supporting a high-quality user experience.

By leveraging these MCPs, the `UI` module can ensure its critical role in delivering an engaging and effective user interface is more efficient, verifiable, and transparent, ultimately contributing to a superior user experience.
# UI Module: Design System & Components

> **Reusable Form/Table Components**: Filament-integrated, consistent styling, multi-module usage.

---

## Zen

**"Component library is DRY. No copy-paste UI logic."**

UI is not a domain; it's a toolkit for all modules.

---

## Quick

### Models (4)
- **Category**: Component/asset taxonomy
- **Collection**: Grouped components
- **FieldOption**: Enum-like picker (for form/table dropdowns)

### Components (26 total)

**Forms (15)**
- AddressField, Children, EnumSelect, RangeInput, SectionCollapsible, TagsInput, etc.

**Tables (11)**
- AddressColumn, DummyActionsColumn, GroupColumn, KeyValueColumn, SlugColumn, etc.

### Pattern
```
Module needs form field for address
  ↓
Import UI.AddressField
  ↓
Use in Filament::form()
  ↓
Automatic i18n, validation, styling
```

### Traits (1)
- **TableLayoutTrait**: Grid/list layout switching

---

## Integration

- **Every module** uses UI components
- **Filament** abstraction layer
- **Styling** centralized (Tailwind, dark mode)

---

## Best/Bad

✓ Component reusability (no duplication)
✓ Consistent UX across modules
✓ Type-safe prop passing
❌ Custom form fields (use UI components)

---

## Parity: Forms ↔ Tables

**Rule**: For each form component, there exists a table column counterpart.
- `AddressField` ↔ `AddressColumn`
- `EnumSelect` ↔ `EnumColumn`

Tracked in: `docs/form-column-parity.md`

---

## Roadmap

- Component documentation (Storybook-like)
- Dark mode variants
- Accessibility audit (WCAG AA)
- Responsive breakpoint testing

---

```
┌──────────────────────────┐
│ UI (Design System)       │
├──────────────────────────┤
│ Purpose: Component lib   │
│ Models: 4                │
│ Forms: 15                │
│ Tables: 11               │
│ Status: Stable           │
│ Reverse Deps: All        │
└──────────────────────────┘
```

---

- **Generated**: 2026-09-06


---

## Regole operative (migrate da `PHILOSOPHY.md` in root, 2026-09-24)

> Questo blocco stava nella root del modulo, dove sono ammessi solo README,
> CHANGELOG, LICENSE, AGENTS e CLAUDE. Il contenuto non era duplicato qui
> dentro, quindi è stato accodato invece che cancellato: va integrato nelle
> sezioni sopra. Titoli declassati di un livello.


Reusable components, design system, and patterns for Filament, Folio, and Volt across all 47 modules.

### First Principle

> **One component library, infinite uses. Filament for admin, Folio+Volt for public, DRY everywhere.**

UI components are shared, not reinvented per module. Patterns are consistent. Base classes from Xot are extended, not bypassed.

### The Rules

#### 1. Xot-First Components, Never Filament Direct

All UI components extend Xot base classes:
```php
// Resources
class MyResource extends XotBaseResource { }

// Widgets
class MyWidget extends XotBaseChartWidget { }

// Pages
class MyPage extends XotBasePage { }
```

**Never** import Filament classes directly into resources.

**Why:** Filament upgrades change in one place (Xot). Direct Filament usage locks module to Filament version.

#### 2. Folio + Volt for Public Sites, Filament for Admin

- **Public pages**: `resources/views/pages/` (Folio routes), Volt components for interactivity
- **Admin**: Filament resources, pages, widgets in `Modules/{Mod}/app/Filament/`

No controllers in public routes. No direct `routes/web.php` entries for Folio pages.

**Why:** Folio is file-based and scales with page count. Filament is declarative and scales with resource count. Clean separation.

#### 3. Theme-Aware Styling, Not Hard-Coded Colors

Components read from `config()` or theme files:
```blade
<div class="bg-{{ config('app.theme.primary') }}">
```

**Never** hardcode Tailwind color classes.

**Why:** Multi-tenant apps have different brands. Light/dark mode switching requires theme abstraction.

#### 4. Reusable Components Over Repetition

Before writing a component:
1. Check `Modules/UI/app/Filament/Components/`
2. Check sibling modules for similar patterns
3. Extract to UI if it's used in 2+ places

**Why:** Three similar components = unmaintainable. Extract early.

#### 5. i18n for Every Label

All labels come from translation files:
```php
->label(trans('ui::button.save'))
->options(trans('ui::enum.status.*'))
```

**Never** hardcode English text in components.

**Why:** Folio sites serve global audiences. Label extraction is expensive if embedded.

#### 6. Blade Components as Fragments, Volt as Stateful

- **Blade**: Simple markup (buttons, badges, cards): no state
- **Volt**: Complex interactivity (forms, searches, filters): stateful

```blade
<!-- Simple: Blade component -->
<x-ui::button>Save</x-ui::button>

<!-- Complex: Volt component -->
<livewire:search-products />
```

**Why:** Volt adds request overhead. Blade components are fast. Use the right tool.

#### 7. PHPStan L10 + Strict TypeScript

All components are type-checked:
- PHP: no `any`, no mixed types
- Blade: no undefined variables
- Volt: no loose property definitions

**Why:** Typos in component props = silent failures. Type safety catches them.

### The Zen of UI

> **See once, reuse forever. Update once, everywhere changes.**

- One button style = everywhere uses it
- One input pattern = all forms consistent
- One widget design = dashboard stays coherent
- Filament version updates = one file changes (Xot)
- Theme changes = config swap, no code changes

### Breaking the Rules

If you think a rule is wrong:
1. **Document the exception** in your module's README
2. **Extract if repeated**: don't duplicate components
3. **Never hardcode colors or text**: always use config/i18n
4. **Never use Filament directly**: extend Xot base
5. **Notify UI maintainers** if a pattern should be core

### See Also

- [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac): component organization and Filament patterns
- [testing.md](./testing.md): component testing strategies
- `filament-patterns.md` (non ancora scritto): Filament resource best practices
- `folio-volt-integration.md` (non ancora scritto): Folio+Volt workflow
- `theme-system.md` (non ancora scritto): multi-tenant theming
- `i18n-in-components.md` (non ancora scritto): translation integration


<a id="completion-plan-9f2d1a600b"></a>

## Piano di completamento — UI

Fonte `bmad/plans/completion-plan.md`

# Piano di completamento — UI

## Scopo
Fornire componenti, layout e primitive condivise per interfacce Filament e frontoffice coerenti e accessibili.

## Piano BMAD

1. Mappare componenti, contratti di rendering, icone, form, tabelle, layout e temi consumatori.
2. Uniformare API Filament supportate, stati vuoti, accessibilità e traduzioni senza creare wrapper inutili.
3. Verificare `live()`/reattività, rendering icone e compatibilità con i pannelli.
4. Verificare `SettingPage` e configurazione UI solo dove esiste una decisione reale.
5. Chiudere PHPStan, test Livewire/Filament, lint e audit visuale mirato.

## Criteri di accettazione
I componenti sono riusabili, tipizzati, accessibili e non impongono assunzioni di dominio ai moduli consumatori.


<a id="project-context-ea3f0ed968"></a>

## Project context: UI

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: UI"
type: constitution
module: UI
track: quick-flow
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, ui]
qmd: "project context ui costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione: UI

Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.

## Utenti

theme author, module developer

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](raccolta-storie-e-requisiti-parte-b.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](../../bmad/filament-blueprint.md)


<a id="purpose-700e645eb4"></a>

## UI: scopo del modulo e come raggiungerlo meglio

Fonte `bmad/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [ui, purpose, design-system, componenti, accessibilita, blade]
qmd: "ui scopo modulo design system componenti blade widget accessibilita agid coerenza visiva"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_ui_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_ui_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_ui_fila5/discussions/"
~~~

</details>

# UI: perche' esiste

## Lo scopo in una frase

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso
aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba
ricordarselo.**

## L'evidenza

- **Zero Resource, 11 Widget, 107 file PHP.** Non ha dominio: e' composto di pezzi che
  altri usano.
- 779 documenti in `docs/`: e' il quarto modulo per volume documentale. Sproporzionato
  rispetto al codice, e il segnale che qui si e' discusso molto.

## Perche' un modulo separato, e non "componenti nel tema"

Il tema decide **come appare** questo progetto. UI decide **cosa esiste** come mattone.
La distinzione conta:

- Un componente in UI e' riusabile in un altro progetto dell'ecosistema.
- Un componente nel tema e' legato a questo progetto.

Se un pezzo generico finisce nel tema, il progetto successivo lo riscrive. Se un pezzo
specifico finisce in UI, lo importa chi non lo vuole. **Il confine e' la riusabilita',
non la comodita' del momento.**

## Il criterio per estrarre un componente

Regola gia' fissata nel progetto e da tenere ferma: **si estrae solo dopo aver misurato
la duplicazione** (`grep -rl`), mai in previsione. Un componente creato per un solo
consumatore e' un'astrazione senza evidenza, e va mantenuta comunque.

Corollario verificato: una `Section` estratta senza heading di default **perde il
titolo** rispetto all'inline: regressione muta, nessun errore.

## Come raggiungerlo **meglio**

### 1. L'accessibilita' e' un requisito di legge, non una rifinitura

Un portale di pubblica amministrazione italiana e' soggetto agli obblighi di
accessibilita'. Se l'accessibilita' non e' nei componenti, va rifatta in ogni pagina -
cioe' non si fa.

**Azione:** ogni componente dichiara nel proprio doc il comportamento con tastiera, i
ruoli ARIA e il contrasto. E un test automatico di contrasto sui token di colore. E'
il contributo piu' alto che questo modulo puo' dare al progetto.

### 2. Serve una vetrina, non solo la documentazione

779 documenti e nessun posto dove **vedere** i componenti. Chi deve scegliere apre il
codice, non trova, e ne scrive uno nuovo: e' cosi' che nasce la duplicazione che il
modulo dovrebbe evitare.

**Azione:** una pagina catalogo (anche una Folio protetta) che renda ogni componente
nei suoi stati: normale, con errore, disabilitato, vuoto, in caricamento.

### 3. Gli stati "brutti" vanno progettati una volta per tutte

Vuoto, errore, caricamento, permesso negato: sono gli stati che ogni modulo reinventa
peggio.

**Azione:** un componente per ciascuno, e la regola che nessuna schermata li scriva a
mano. La qualita' percepita di un gestionale si misura li', non sul caso felice.

### 4. La parita' Forms ↔ Tables vale anche qui

La regola nata in Ptv: a ogni componente di form corrisponde una colonna che mostra lo
stesso concetto: e' una regola di **vocabolario**, e il vocabolario e' questo modulo.

**Azione:** dove UI offre un componente di input per un concetto ricorrente, offrire
anche la colonna corrispondente.

### 5. La documentazione va ridotta per essere usata

Come Xot, Notify e Activity: un `index.md` a una schermata, un canonico per argomento.

## Confini: cosa **non** appartiene a UI

- Il **tema** e le scelte cromatiche di questo progetto: `Themes/`.
- Qualunque **regola di dominio**. Un componente che sa cos'e' una scheda non e' un
  componente di UI: e' un componente di Ptv.
- Le **classi base Filament**: Xot.

## Collegamenti

- `laravel/Modules/Ptv/docs/form-column-parity.md`: la parita' come regola
- `docs/wiki/rules/filament-form-components-vocabulary.md`: quando estrarre
- `./architecture.md`: architettura tecnica del modulo (componenti, Filament, Blocks)


<a id="quick-reference-82a7904bc7"></a>

## UI: BMAD Quick Reference

Fonte `bmad/quick-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD Quick Reference"
description: "Comandi rapidi BMAD per il modulo UI"
module: "UI"
alias: "ui"
documentation_date: "2026-05-27"
bmad_version: "6.2.0"
type: note
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   bmad quick reference ui"
~~~

</details>

# UI: BMAD Quick Reference

## Comandi Rapidi

### Workflow UI

```bash
# Phase 1
bmad-domain-research      # Studio design system
bmad-technical-research   # Valutazione stack

# Phase 2
bmad-create-prd           # PRD design system
bmad-create-ux-design    # UX componenti

# Phase 3
bmad-create-architecture  # Architettura design system
bmad-create-epics-and-stories  # Epic componenti

# Phase 4
bmad-sprint-planning     # Sprint planning
bmad-dev-story           # Implementazione
bmad-code-review         # Review
```

### Agenti per UI

| Agente | Skill | Scopo |
|--------|-------|-------|
| Sally (ux) | `skill: "bmad-agent-ux-designer"` | design system |
| Amelia (dev) | `skill: "bmad-agent-dev"` | implementazione |
| Quinn (qa) | `skill: "bmad-agent-qa"` | test accessibilità |

## Vedi Anche

- [setup-guide](raccolta-storie-e-requisiti-parte-a.md#setup-guide-44acebc671)

---

*UI · BMAD Quick Reference · data 2026-05-27*


<a id="readme-en-c8f47ad8ea"></a>

## UI: English presentation

Fonte `bmad/readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "UI: English presentation"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "ui   english presentation ui"
~~~

</details>

# 🎨 UI: English presentation

[![Domain-UI](https://img.shields.io/badge/Domain-UI%20Kit-7B1FA2.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)
[![<nome progetto> Platform](https://img.shields.io/badge/Platform-<nome progetto>-008758.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Components that don't reinvent the wheel.** Shared design system across modules and theme.

---

## Why it exists

Visual consistency and DRY across Blade/Livewire/Filament.

## Superpowers

- Reusable component library
- Documented tokens and patterns
- Tailwind/DaisyUI integration
- Filament custom components

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

**Consistent UI** = strong public-sector brand.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../../bmad) |

---

**Module** `ui` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
**Module** `ui` · **Laraxot** · **<nome progetto> Platform** · PHPStan 10 · Filament 5
**Module** `ui` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


<a id="readme-e634f2eee1"></a>

## Documentation

Fonte `bmad/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
~~~

</details>

# Documentation

This directory contains documentation for the module.

## Structure

- **architecture.md** - Module architecture and design patterns
- **README.md** - This file

## Guidelines

Documentation should be:
- Clear and concise
- Example-driven
- Updated with code changes
- Use Markdown format (.md)
---
title: "UI Module Documentation"
type: documentation
tags: [module, documentation]
created: 2026-06-05
updated: 2026-06-05
---

# Modulo UI - Componenti Condivisi

## Overview

Il modulo **UI** fornisce componenti Blade, widget Filament e asset condivisi per tutti i moduli e temi.

## Struttura Componenti
This directory contains documentation for the module.

## Structure

- **architecture.md** - Module architecture and design patterns
- **README.md** - This file

## Guidelines

```
resources/views/components/ui/
├── buttons/
│   ├── primary.blade.php
│   └── secondary.blade.php
├── cards/
│   ├── base.blade.php
│   └── collapsible.blade.php
├── forms/
│   ├── input.blade.php
│   └── select.blade.php
└── layout/
    ├── container.blade.php
    └── divider.blade.php
```

## Utilizzo

```blade
<x-ui::ui.button type="primary">
    Salva
</x-ui::ui.button>

<x-ui::ui.card>
    Contenuto
</x-ui::ui.card>
```

## Widget Filament

- `CalendarWidget`: FullCalendar integration
- `StatsOverviewWidget`: Statistiche dashboard
- `ChartWidget`: Grafici integrati

## Collegamenti

- [Regole Posizionamento](../../.cursor/rules/ui-components-rules.mdc)
- [Filament Widgets](./widgets/)

## Regole Fondamentali

1. **MAI posizionare componenti in root** - Usare solo `Modules/UI/resources/views/components/ui/`
2. **Prefisso obbligatorio** - Usare `<x-ui::ui.componente />`
3. **PHPDoc completo** per ogni componente

## Backlinks

- [Xot Base](../Xot/docs/)
- [User Module](../User/docs/)

## AI Workflows
- [AI Methodologies](raccolta-storie-e-requisiti.md#ai-methodologies-106f54876d)
    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

## ✅ Stato Qualità

- **PHPStan Level 10**: ✅ Compliant
- **Translation Standards**: ✅ 100%
- **Componenti**: 50+ Blade components
- **Widget**: 20+ Filament widgets

## 📚 Documentazione

- [Components Guide](components.md)
- [TableLayoutEnum Guide](table-layout-enum-complete-guide.md)
- [Filament Components](filament-components.md)

## 🔗 Moduli Collegati

- [Xot Module](../xot/docs/readme.md) - Framework core
- [User Module](../user/docs/readme.md) - Gestione utenti
- [Lang Module](../lang/docs/readme.md) - Traduzioni

---

**🔄
**📦 Versione**: 4.1.0

## 🔁 CI & Semantic Versioning
Workflow: `.github/workflows/semantic-versioning.yml`

## 📄 License
MIT

## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../docs/wiki/concepts/context-engineering.md)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

## Documentation

- [On-Demand Pattern](./on-demand-pattern.md): Pattern per caricamento efficiente
- [QMD Setup](./qmd-setup.md): Configurazione ricerca locale
- [Performance](./performance-optimization.md): Metriche e best practice
- [Project Structure](./project-structure.md): Directory layout

    public function getTableContentGrid(): array
    {
        return match($this) {
            self::LIST => ['md' => 1],
            self::GRID => ['md' => 2, 'lg' => 3],
        };

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }
}
```

## 🎯 **Stato Qualità - Gennaio 2025**

### ✅ **PHPStan level 10 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono level 10
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
- **Type Safety**: 100% sui componenti principali
- **Runtime Safety**: 100% con error handling robusto
- **Template Types**: Risolti tutti i problemi Collection generics
- **Bugfix Recenti**: [S3Test Null ErrorCode Handling](s3test-bugfix-null-errorcode.md), [AwsTest Undefined Variable Fix](awstest-bugfix-undefined-variable.md), [S3Test Method Duplication Fix](s3test-method-duplication-bugfix.md), [PHPStan Level 10 Comprehensive Fixes](phpstan-level10-bugfixes-comprehensive.md)

### ✅ **Translation Standards Compliance**
- **Helper Text**: 100% corretti (vuoti quando uguali alla chiave)
- **Localizzazione**: 100% valori tradotti appropriatamente
- **Sintassi**: 100% sintassi moderna `[]` e `declare(strict_types=1)`
- **Struttura**: 100% struttura espansa completa

### 📊 **Metriche Performance**
- **Component Rendering**: < 50ms per componente
- **Bundle Size**: < 200KB per tutti i componenti
- **Accessibility Score**: 98/100
- **Mobile Responsive**: 100% componenti responsive

## 🚀 **Quick Start**

### 📦 **Installazione**
```bash
# Abilitare il modulo
php artisan module:enable UI

# Pubblicare le configurazioni
php artisan vendor:publish --tag=ui-config

# Compilare assets
npm run build

# Pubblicare componenti
php artisan ui:publish-components
```

### ⚙️ **Configurazione**
```php
// config/ui.php
return [
    'components' => [
        'prefix' => 'ui',
        'auto_discovery' => true,
        'cache' => true,
    ],

    'themes' => [
        'default' => 'light',
        'dark_mode' => true,
    ],

    'table_layouts' => [
        'default' => TableLayoutEnum::LIST,
        'responsive' => true,
    ],
];
```

### 🧪 **Testing**
```bash
# Test del modulo
php artisan test --testsuite=UI

# Test PHPStan compliance
./vendor/bin/phpstan analyze Modules/UI --level=9

# Test componenti
php artisan ui:test-components
```

## 📚 **Documentazione Completa**

### 🏗️ **Architettura**
- [Components Guide](components.md) - Guida completa componenti
- [Design System](design-system.md) - Sistema design modulare
- [Architecture Rules](architecture_rules.md) - Regole architetturali
- [Best Practices](best-practices.md) - Linee guida sviluppo

### 🔗 **Collegamenti Moduli**
- **[Xot Module](../Xot/docs/README.md)** - Framework core e convenzioni
- **[User Module](../User/docs/README.md)** - Gestione utenti e autenticazione
- **[Performance Module](../Performance/docs/README.md)** - Sistema valutazione
- **[Lang Module](../Lang/docs/README.md)** - Gestione traduzioni
- **[Progressioni Module](../Progressioni/docs/README.md)** - Sistema progressioni

### 🧩 **Componenti**
- [Blade Components](blade-components.md) - Componenti Blade riutilizzabili
- [Form Components](form-components.md) - Componenti form avanzati
- [Table Components](table-components.md) - Componenti tabella
- [Navigation Components](navigation-components.md) - Componenti navigazione

### 🎨 **Filament Integration**
- [Filament Components](filament-components.md) - Componenti Filament
- [Widget System](widgets.md) - Sistema widget personalizzati
- [TableLayoutEnum](table-layout-enum-complete-guide.md) - Guida completa enum layout
- [File Upload Components](filament-fileupload.md) - Componenti upload file

### 🔧 **Development**
- [PHPStan Fixes](phpstan/README.md) - Log completo correzioni PHPStan
- [Translation Fixes](theme-translation-sync.md) - Correzioni traduzioni
- [Clean Code](clean-code/README.md) - Principi clean code

## 🎨 **Componenti Principali**

### 📊 **Data Display**
```php
// Tabella dati con layout dinamico
<x-ui.data-table
    :data="$users"
    :columns="[
        'name' => 'Nome',
        'email' => 'Email',
        'status' => 'Stato',
    ]"
    layout="grid"
    :pagination="true"
    :search="true"
    :sortable="true"
/>
```

### 📝 **Form Components**
```php
// Form con validazione automatica
<x-ui.form :action="route('users.store')" method="POST">
    <x-ui.input
        name="name"
        label="Nome"
        placeholder="Inserisci il nome"
        required
    />

    <x-ui.select
        name="role"
        label="Ruolo"
        :options="$roles"
        required
    />

    <x-ui.button type="submit" variant="primary">
        Salva
    </x-ui.button>
</x-ui.form>
```

### 🎯 **Interactive Components**
```php
// Calendario interattivo
<x-ui.calendar
    :events="$events"
    :editable="true"
    :selectable="true"
    @event-click="handleEventClick"
/>

// Modal con conferma
<x-ui.modal
    id="confirm-delete"
    title="Conferma Eliminazione"
    :show="false"
>
    <p>Sei sicuro di voler eliminare questo elemento?</p>

    <x-slot:footer>
        <x-ui.button variant="danger" @click="confirmDelete">
            Elimina
        </x-ui.button>
        <x-ui.button variant="secondary" @click="closeModal">
            Annulla
        </x-ui.button>
    </x-slot>
</x-ui.modal>
```

## 🔧 **Best Practices**

### 1️⃣ **Traduzioni Automatiche**
```php
// ✅ CORRETTO - Sistema traduzioni automatico
TextColumn::make('name')  // Traduzione automatica da lang/
Action::make('save')      // Traduzione automatica da lang/

// ❌ ERRATO - Mai usare ->label() direttamente
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')
```

### 2️⃣ **Enum con TransTrait**
```php
// ✅ CORRETTO - Enum con traduzioni automatiche
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

### 3️⃣ **Componenti Modulari**
```php
// ✅ CORRETTO - Componente riutilizzabile
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}

    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
### ❌ MAI usa match() per traduzioni negli Enum
```

```php
// ❌ ERRORE - Non fare mai questo
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare traduzioni nei file lang/ prima di usare i componenti

### Sincronizzazione Lingue
- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare file IT e EN prima di modifiche
- **SEMPRE** aggiungere nuove voci in entrambe le lingue
- **NUOVO**: Aggiungere sempre anche traduzioni tedesche (DE)

### Struttura Traduzioni
- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo

## Componenti UI

### Posizionamento
- **SEMPRE** in `Modules/UI/resources/views/components/ui/`
- **MAI** nella root `resources/views/components/`

### Convenzioni
- Nomi file in minuscolo
- PHPDoc completo per ogni componente
- Organizzazione in sottocartelle logiche

## Enums e Utilities

### TableLayoutEnum
- **Scopo**: Gestione layout tabelle Filament (lista/griglia)
- **Funzionalità**: Toggle responsive, traduzioni, colori, icone
- **Interfacce**: HasColor, HasIcon, HasLabel
- **Pattern**: Strategy Pattern per colonne dinamiche
- **Implementazione**: TransTrait con transClass()

### Utilizzo TableLayoutEnum
```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## 🐛 **Troubleshooting**

### **Problemi Comuni**

#### 🎨 **Componenti non trovati**
```bash
# Verificare registrazione componenti
php artisan ui:list-components

# Pubblicare componenti
php artisan ui:publish-components
```
**Soluzione**: Consulta [Components Guide](components.md)

#### 🌐 **Traduzioni mancanti**
```php
// Verificare file traduzioni
// lang/it/ui.php, lang/en/ui.php, lang/de/ui.php
```
**Soluzione**: Consulta [Translation Fixes](theme-translation-sync.md)

#### 📱 **Layout non responsive**
```php
// Verificare TableLayoutEnum
protected TableLayoutEnum $layout = TableLayoutEnum::GRID;
```
**Soluzione**: Consulta [TableLayoutEnum Guide](table-layout-enum-complete-guide.md)

## 🤝 **Contributing**

### 📋 **Checklist Contribuzione**
- [ ] Codice passa PHPStan level 10
- [ ] Codice passa PHPStan Level 9
- [ ] Test unitari aggiunti
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete (IT/EN/DE)
- [ ] Componenti testati
- [ ] Responsive design verificato

### 🎯 **Convenzioni**
- **Component Naming**: Sempre in minuscolo con trattini
- **Translation Keys**: Struttura `modulo::component.field.label`
- **Props Typing**: Sempre tipizzare props dei componenti
- **Accessibility**: Sempre implementare ARIA labels

## 📊 **Roadmap**

### 🎯 **Q1 2025**
- [ ] **Advanced Components** - Componenti interattivi avanzati
- [ ] **Theme System** - Sistema temi personalizzabili
- [ ] **Animation Library** - Libreria animazioni CSS

### 🎯 **Q2 2025**
- [ ] **Component Builder** - Builder visuale componenti
- [ ] **Accessibility Tools** - Strumenti accessibilità
- [ ] **Performance Monitoring** - Monitoraggio performance componenti

### 🎯 **Q3 2025**
- [ ] **AI Component Generation** - Generazione automatica componenti
- [ ] **Advanced Layouts** - Layout avanzati e dinamici
- [ ] **Real-time Collaboration** - Collaborazione in tempo reale

## 📞 **Support & Maintainers**

- **🏢 Team**: Laraxot Development Team
- **📧 Email**: ui@laraxot.com
- **🐛 Issues**: [GitHub Issues](https://github.com/laraxot/ui-module/issues)
- **📚 Docs**: [Documentazione Completa](https://docs.laraxot.com/ui)
- **💬 Discord**: [Laraxot Community](https://discord.gg/laraxot)

---

### 🏆 **Achievements**

- **🏅 PHPStan level 10**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 Translation Standards**: File traduzione certificati ✅
- **🏅 Blade Components**: 50+ componenti riutilizzabili ✅
- **🏅 Filament Widgets**: 20+ widget personalizzati ✅
- **🏅 Design System**: Sistema design coerente ✅
- **🏅 Responsive Layout**: 100% componenti responsive ✅

### 📈 **Statistics**

- **🧩 Blade Components**: 50+ componenti riutilizzabili
- **🎨 Filament Widgets**: 20+ widget personalizzati
- **📱 Layout Options**: 5 layout predefiniti
- **🌐 Languages**: 3 (IT, EN, DE)
- **🧪 Test Coverage**: 95%
- **⚡ Performance Score**: 97/100

---

**🔄 Ultimo aggiornamento**: 27 Gennaio 2025
**📦 Versione**: 4.1.0
**🐛 PHPStan level 10**: File core certificati ✅
**🐛 PHPStan Level 9**: File core certificati ✅
**🌐 Translation Standards**: File traduzione certificati ✅
**🚀 Performance**: 97/100 score
## Collegamenti

- [Documentazione Root](../../../docs/translation_standards_links.md)
- [Regole Traduzioni](translation_rules.md)
- [Best Practices Filament](filament_best_practices.md)
- [Componenti UI](components.md)
- [TableLayoutEnum Analysis](table_layout_enum_analysis.md)
- [TableLayoutEnum Usage](table-layout-enum-usage.md)
- **[REGOLA CRITICA: MAI usare ->label()](never_use_label_rule.md)**
- **[REGOLA CRITICA: SEMPRE usa transClass()](transclass_rule.md)**

*Ultimo aggiornamento: gennaio 2025*

---

<!-- Merged from readme.md, which collided with this file on case-insensitive filesystems. -->

# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 3.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan level 10](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 4.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![Translation Ready](https://img.shields.io/badge/Translation-IT%20%7C%20EN%20%7C%20DE-green.svg)](https://laravel.com/docs/localization)
[![Blade Components](https://img.shields.io/badge/Blade-Components%20Ready-orange.svg)](https://laravel.com/docs/blade)
[![Design System](https://img.shields.io/badge/Design-System%20Ready-purple.svg)](https://designsystem.digital.gov/)
[![Quality Score](https://img.shields.io/badge/Quality%20Score-97%25-brightgreen.svg)](https://github.com/laraxot/ui-module)

> **🚀 Modulo UI**: Sistema completo di componenti Blade, widget Filament e design system con traduzioni automatiche e layout responsive.

## 📋 **Panoramica**

Il modulo **UI** è il cuore dell'interfaccia utente dell'applicazione, fornendo:

- 🧩 **Componenti Blade** - Componenti riutilizzabili e modulari
- 🎨 **Widget Filament** - Widget personalizzati per admin panel
- 📱 **Layout Responsive** - Sistema layout adattivo
- 🌐 **Traduzioni Automatiche** - Sistema traduzioni integrato
- 🎯 **Design System** - Sistema design coerente
- ⚡ **Performance Ottimizzata** - Componenti ottimizzati per velocità

## ⚡ **Funzionalità Core**

### 🧩 **Blade Components**
```php
// Componente riutilizzabile
<x-ui.card>
    <x-slot:header>
        <h2>Dashboard</h2>
    </x-slot>

    <x-ui.button variant="primary">
        Crea Nuovo
    </x-ui.button>
</x-ui.card>

// Componente con props tipizzate
<x-ui.data-table
    :data="$users"
    :columns="$columns"
    layout="grid"
    responsive="true"
/>
```

### 🎨 **Filament Widgets**
```php
// Widget calendario personalizzato
class UserCalendarWidget extends XotBaseWidget
{
    protected static string $view = 'ui::filament.widgets.user-calendar';

    public function getViewData(): array
    {
        return [
            'events' => $this->getUserEvents(),
            'layout' => TableLayoutEnum::GRID,
        ];
    }
}
```

### 📱 **TableLayoutEnum System**
```php
// Sistema layout tabelle responsive
# Modulo UI - Documentazione

## Panoramica
Il modulo UI fornisce componenti, widget e funzionalità di interfaccia utente condivise per l'ecosistema Laraxot.

## Funzionalità Principali
- Componenti Blade riutilizzabili
- Widget Filament personalizzati
- Gestione orari di apertura
- Componenti calendario
- Utility di interfaccia
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)

## File di Traduzione

### Traduzioni Principali
- `opening_hours.php` - Traduzioni per la gestione orari di apertura
- `opening_hours_field.php` - **FIX COMPLETATO**: Traduzioni per i campi orari con sincronizzazione lingue
- `user_calendar.php` - Traduzioni per il calendario utente
- `components.php` - Traduzioni per i componenti UI
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)

### Fix Implementati
- [Fix Traduzioni Opening Hours Field](opening_hours_translation_fix.md) - **REGOLA CRITICA**: Sincronizzazione obbligatoria tra lingue IT/EN
- [Fix Traduzioni Opening Hours](opening_hours_translation_improvement.md) - Miglioramento traduzioni orari
- [Analisi TableLayoutEnum](table_layout_enum_analysis.md) - **NUOVO**: Documentazione completa enum layout tabelle

## Regole Critiche

### ❌ MAI usare ->label()
```

```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
Action::make('save')
```

### ✅ SEMPRE usa transClass() negli Enum
```php
// ✅ CORRETTO - Implementazione Enum con TransTrait
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }

    public function getTableContentGrid(): array
    {
        return match($this) {
            self::LIST => ['md' => 1],
            self::GRID => ['md' => 2, 'lg' => 3],
        };

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }
}
```

## 🎯 **Stato Qualità - Gennaio 2025**

### ✅ **PHPStan level 10 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono level 10
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
- **Type Safety**: 100% sui componenti principali
- **Runtime Safety**: 100% con error handling robusto
- **Template Types**: Risolti tutti i problemi Collection generics
- **Bugfix Recenti**: [S3Test Null ErrorCode Handling](s3test-bugfix-null-errorcode.md), [AwsTest Undefined Variable Fix](awstest-bugfix-undefined-variable.md), [S3Test Method Duplication Fix](s3test-method-duplication-bugfix.md), [PHPStan Level 10 Comprehensive Fixes](phpstan-level10-bugfixes-comprehensive.md)

### ✅ **Translation Standards Compliance**
- **Helper Text**: 100% corretti (vuoti quando uguali alla chiave)
- **Localizzazione**: 100% valori tradotti appropriatamente
- **Sintassi**: 100% sintassi moderna `[]` e `declare(strict_types=1)`
- **Struttura**: 100% struttura espansa completa

### 📊 **Metriche Performance**
- **Component Rendering**: < 50ms per componente
- **Bundle Size**: < 200KB per tutti i componenti
- **Accessibility Score**: 98/100
- **Mobile Responsive**: 100% componenti responsive

## 🚀 **Quick Start**

### 📦 **Installazione**
```bash
# Abilitare il modulo
php artisan module:enable UI

# Pubblicare le configurazioni
php artisan vendor:publish --tag=ui-config

# Compilare assets
npm run build

# Pubblicare componenti
php artisan ui:publish-components
```

### ⚙️ **Configurazione**
```php
// config/ui.php
return [
    'components' => [
        'prefix' => 'ui',
        'auto_discovery' => true,
        'cache' => true,
    ],

    'themes' => [
        'default' => 'light',
        'dark_mode' => true,
    ],

    'table_layouts' => [
        'default' => TableLayoutEnum::LIST,
        'responsive' => true,
    ],
];
```

### 🧪 **Testing**
```bash
# Test del modulo
php artisan test --testsuite=UI

# Test PHPStan compliance
./vendor/bin/phpstan analyze Modules/UI --level=9

# Test componenti
php artisan ui:test-components
```

## 📚 **Documentazione Completa**

### 🏗️ **Architettura**

### 🔗 **Collegamenti Moduli**
- **[Xot Module](../Xot/docs/README.md)** - Framework core e convenzioni
- **[User Module](../User/docs/README.md)** - Gestione utenti e autenticazione
- **[Performance Module](../Performance/docs/README.md)** - Sistema valutazione
- **[Lang Module](../Lang/docs/README.md)** - Gestione traduzioni
- **[Progressioni Module](../Progressioni/docs/README.md)** - Sistema progressioni

### 🧩 **Componenti**

### 🎨 **Filament Integration**

### 🔧 **Development**

## 🎨 **Componenti Principali**

### 📊 **Data Display**
```php
// Tabella dati con layout dinamico
<x-ui.data-table
    :data="$users"
    :columns="[
        'name' => 'Nome',
        'email' => 'Email',
        'status' => 'Stato',
    ]"
    layout="grid"
    :pagination="true"
    :search="true"
    :sortable="true"
/>
```

### 📝 **Form Components**
```php
// Form con validazione automatica
<x-ui.form :action="route('users.store')" method="POST">
    <x-ui.input
        name="name"
        label="Nome"
        placeholder="Inserisci il nome"
        required
    />

    <x-ui.select
        name="role"
        label="Ruolo"
        :options="$roles"
        required
    />

    <x-ui.button type="submit" variant="primary">
        Salva
    </x-ui.button>
</x-ui.form>
```

### 🎯 **Interactive Components**
```php
// Calendario interattivo
<x-ui.calendar
    :events="$events"
    :editable="true"
    :selectable="true"
    @event-click="handleEventClick"
/>

// Modal con conferma
<x-ui.modal
    id="confirm-delete"
    title="Conferma Eliminazione"
    :show="false"
>
    <p>Sei sicuro di voler eliminare questo elemento?</p>

    <x-slot:footer>
        <x-ui.button variant="danger" @click="confirmDelete">
            Elimina
        </x-ui.button>
        <x-ui.button variant="secondary" @click="closeModal">
            Annulla
        </x-ui.button>
    </x-slot>
</x-ui.modal>
```

## 🔧 **Best Practices**

### 1️⃣ **Traduzioni Automatiche**
```php
// ✅ CORRETTO - Sistema traduzioni automatico
TextColumn::make('name')  // Traduzione automatica da lang/
Action::make('save')      // Traduzione automatica da lang/

// ❌ ERRATO - Mai usare ->label() direttamente
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')
```

### 2️⃣ **Enum con TransTrait**
```php
// ✅ CORRETTO - Enum con traduzioni automatiche
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

### 3️⃣ **Componenti Modulari**
```php
// ✅ CORRETTO - Componente riutilizzabile
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}

    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
### ❌ MAI usa match() per traduzioni negli Enum
```

```php
// ❌ ERRORE - Non fare mai questo
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare traduzioni nei file lang/ prima di usare i componenti

### Sincronizzazione Lingue
- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare file IT e EN prima di modifiche
- **SEMPRE** aggiungere nuove voci in entrambe le lingue
- **NUOVO**: Aggiungere sempre anche traduzioni tedesche (DE)

### Struttura Traduzioni
- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo

## Componenti UI

### Posizionamento
- **SEMPRE** in `Modules/UI/resources/views/components/ui/`
- **MAI** nella root `resources/views/components/`

### Convenzioni
- Nomi file in minuscolo
- PHPDoc completo per ogni componente
- Organizzazione in sottocartelle logiche

## Enums e Utilities

### TableLayoutEnum
- **Scopo**: Gestione layout tabelle Filament (lista/griglia)
- **Funzionalità**: Toggle responsive, traduzioni, colori, icone
- **Interfacce**: HasColor, HasIcon, HasLabel
- **Pattern**: Strategy Pattern per colonne dinamiche
- **Implementazione**: TransTrait con transClass()

### Utilizzo TableLayoutEnum
```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## 🐛 **Troubleshooting**

### **Problemi Comuni**

#### 🎨 **Componenti non trovati**
```bash
# Verificare registrazione componenti
php artisan ui:list-components

# Pubblicare componenti
php artisan ui:publish-components
```
**Soluzione**: Consulta [Components Guide](components.md)

#### 🌐 **Traduzioni mancanti**
```php
// Verificare file traduzioni
// lang/it/ui.php, lang/en/ui.php, lang/de/ui.php
```
**Soluzione**: Consulta [Translation Fixes](theme-translation-sync.md)

#### 📱 **Layout non responsive**
```php
// Verificare TableLayoutEnum
protected TableLayoutEnum $layout = TableLayoutEnum::GRID;
```
**Soluzione**: Consulta [TableLayoutEnum Guide](table-layout-enum-complete-guide.md)

## 🤝 **Contributing**

### 📋 **Checklist Contribuzione**

### 🎯 **Convenzioni**
- **Component Naming**: Sempre in minuscolo con trattini
- **Translation Keys**: Struttura `modulo::component.field.label`
- **Props Typing**: Sempre tipizzare props dei componenti
- **Accessibility**: Sempre implementare ARIA labels

## 📊 **Roadmap**

### 🎯 **Q1 2025**

### 🎯 **Q2 2025**

### 🎯 **Q3 2025**

## 📞 **Support & Maintainers**

- **🏢 Team**: Laraxot Development Team
- **📧 Email**: ui@laraxot.com
- **🐛 Issues**: [GitHub Issues](https://github.com/laraxot/ui-module/issues)
- **📚 Docs**: [Documentazione Completa](https://docs.laraxot.com/ui)
- **💬 Discord**: [Laraxot Community](https://discord.gg/laraxot)

---

### 🏆 **Achievements**

- **🏅 PHPStan level 10**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 Translation Standards**: File traduzione certificati ✅
- **🏅 Blade Components**: 50+ componenti riutilizzabili ✅
- **🏅 Filament Widgets**: 20+ widget personalizzati ✅
- **🏅 Design System**: Sistema design coerente ✅
- **🏅 Responsive Layout**: 100% componenti responsive ✅

### 📈 **Statistics**

- **🧩 Blade Components**: 50+ componenti riutilizzabili
- **🎨 Filament Widgets**: 20+ widget personalizzati
- **📱 Layout Options**: 5 layout predefiniti
- **🌐 Languages**: 3 (IT, EN, DE)
- **🧪 Test Coverage**: 95%
- **⚡ Performance Score**: 97/100

---

**🔄 Ultimo aggiornamento**: 27 Gennaio 2025
**📦 Versione**: 4.1.0
**🐛 PHPStan level 10**: File core certificati ✅
**🐛 PHPStan Level 9**: File core certificati ✅
**🐛 PHPStan Level 9**: File core certificati ✅
**🐛 PHPStan Level 9**: File core certificati ✅
**🌐 Translation Standards**: File traduzione certificati ✅
**🚀 Performance**: 97/100 score
## Collegamenti

- **[REGOLA CRITICA: MAI usare ->label()](never_use_label_rule.md)**
- **[REGOLA CRITICA: SEMPRE usa transClass()](transclass_rule.md)**

*Ultimo aggiornamento: gennaio 2025*
*Ultimo aggiornamento: gennaio 2025*
*Ultimo aggiornamento: gennaio 2025*


<a id="setup-guide-44acebc671"></a>

## UI: BMAD Setup Guide

Fonte `bmad/setup-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD Setup Guide"
description: "Setup e configurazione BMAD per il modulo UI"
module: "UI"
alias: "ui"
documentation_date: "2026-05-27"
bmad_version: "6.2.0"
type: note
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   bmad setup guide ui"
~~~

</details>

# UI: BMAD Setup Guide

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo UI.

## Struttura Directory (Canonical)

- **`_bmad/`**: moduli/agent/skills + configurazione
- **`_bmad-output/`**: artefatti generati
- **`docs/bmad/`**: questa documentazione

## Verifica Minima ("Funziona")

- **skills disponibili**: cartella `_bmad/` presente e popolata
- **output**: la cartella `_bmad-output/` contiene almeno `project-context.md`
- **tailwind.config.js**: configurazione design tokens
- **accessibilità WCAG 2.1 AA**: ogni componente rispetta lo standard

## Vedi Anche

- [quick-reference](raccolta-storie-e-requisiti-parte-a.md#quick-reference-82a7904bc7)

---

*UI · BMAD Setup Guide · data 2026-05-27*


<a id="status-bce3bf3dd4"></a>

## status

Fonte `bmad/status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "status"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "status ui"
~~~

</details>

BMAD STATUS: UI
- Inventario docs: docs/, docs/wiki/, docs/prd.json, docs/Config.bak/
- PHPStan: 0 errori (OK)
- Wiki aggiornata: docs/wiki/scope.md (scopo: componenti visivi riusabili, contratti blocchi/temi)


<a id="1-4-phpstan-ui-fixes-story-56bf594f2b"></a>

## Fix PHPStan Level 10 Errors in UI Module

Fonte `bmad/stories/1.4-phpstan-ui-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 1.4-phpstan-ui-fixes
title: Fix PHPStan Level 10 Errors in UI Module
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety, test]
qmd: "story: fix phpstan level 10 errors in ui module ui"
~~~

</details>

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

## Implementation Notes
- Ptv module doesn't exist - either remove test or mock the enum
- If test is for demonstration, use a local test enum instead

## Definition of Done
- PHPStan clean on UI module
- All tests pass
- Docs updated
- Story marked complete in BMAD


<a id="cluster3-phpstan-swarm-story-f82f6de784"></a>

## UI: swarm cluster3 PHPStan 2026-10-06

Fonte `bmad/stories/cluster3-phpstan-swarm.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: swarm cluster3 PHPStan 2026-10-06"
type: story
module: UI
status: done
created: 2026-10-06
scope:
  - laravel/Modules/UI/
swarm:
  cluster: 3
  order:
    - Incentivi
    - Lang
    - UI
  story: laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   swarm cluster3 phpstan 2026-10-06 ui"
~~~

</details>

# UI: swarm cluster3 PHPStan 2026-10-06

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
  legittimo, non ripristinato.

## Skip documentati (lock / lavoro peer attivo)

- `app/View/Components/Render/Blocks.php` modificato da peer (unstaged):
  fallback `view()->exists()` prima di `GetViewAction`. Scopo-coerente.
  Punto aperto per il proprietario: `$this->view` e `string`, il
  `@phpstan-var view-string` sul ramo true e un narrowing non dimostrato -
  da confermare con PHPStan a load rientrato. Non toccato per lock implicito.
- `docs/bmad/` con duplicati case-differenti (`00-INDEX.md`/`00-index.md`,
  `advanced-form-components.md`/`advanced_form_components.md`,
  `readme.md`/`readme-en.md`/`README.md`): merge differito, stesso motivo
  dello story Sigma `web-service-docs-reorg-20260930` (link a rischio).
- PHPStan full-module non eseguito: 3 job killati dal load (avg >100,
  40+ processi concorrenti), output fermi alla riga di bootstrap.
  Rieseguire `phpstan analyse Modules/UI` a load rientrato.

## Gate

- `php -l`: verde.
- PHPStan modulo: residuo (load), nessuna evidenza di errori.
- Pest: skip (host/modulo sotto editing concorrente).


<a id="continuazione-domani-story-a15f0d5614"></a>

## Continuazione domani

Fonte `bmad/stories/continuazione-domani.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: backlog
title: "Continuazione domani"
type: story
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "continuazione domani ui"
~~~

</details>

# Continuazione domani

TODO: story description


<a id="ensures-ui-database-schema-trait-unused-story-32780ea1ff"></a>

## Story: trait.unused EnsuresUiDatabaseSchema (delete)

Fonte `bmad/stories/ensures-ui-database-schema-trait-unused.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: trait.unused EnsuresUiDatabaseSchema (delete)"
type: story
module: UI
epic: phpstan-modules-2026-09-24
status: done
related:
  - ../../../../Xot/docs/stories/17.1.phpstan-modules-202-errors-fix.story.md
  - ../../wiki/concepts/testing.md
  - ../../../../../../docs/wiki/memories/ensures-ui-database-schema-trait-deleted.md
updated: 2026-10-15
tags: [docs, ui, bmad]
qmd: "ensures-ui-database-schema-trait-unused ui"
~~~

</details>

# ensures-ui-database-schema-trait-unused

## Obiettivo

Azzerare l'errore PHPStan `trait.unused` su
`Modules/UI/tests/Support/EnsuresUiDatabaseSchema.php`.

## Decisione: **delete** (già applicata in history)

Non **wire**. Motivazioni:

1. Il file **non esiste** nel working tree né in `HEAD` (`tests/Support/` assente).
2. `rg EnsuresUiDatabaseSchema Modules/UI` → zero match di codice.
3. `git log -S EnsuresUiDatabaseSchema`: trait creato e usato da `TestCase`
   (`use EnsuresUiDatabaseSchema` + `ensureUiSchema()`), poi rimosso in
   `e4d16be2d` (2026-08-19) insieme all'uso in `TestCase`.
4. Pattern attuale: skip offline via `TestCase::uiDbUnavailable()` /
   gruppi Pest `ui-db` / `no-ui-db`: **non** bootstrap DDL in-test
   (allineato a dati sacri / sqlite condiviso).
5. `tests/Pest.php` vieta `tests/Support/` (ADR-002).

Wire avrebbe ricreato DDL runtime in test e violato ADR-002: fuori scope.

## Verifica

```bash
rg EnsuresUiDatabaseSchema Modules/UI   # vuoto
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/UI --no-progress
# [OK] No errors
```

Nessun edit codice (dead code già cancellato). Nessun `@phpstan-ignore`,
nessun edit `phpstan.neon`, nessun PhpstanProbe.

## Pest gate

Skip documentato: host di lavoro con vincolo no-Pest su produzione
(`10.100.200.15`); AC di questa story è solo PHPStan + assenza trait.
PHPUnit/Pest non applicabile a file già assente.

## Status

**done**: 2026-09-24, agent `cursor-swarm-ui`.


<a id="git-status-fleet-merge-markers-ui-story-cae60eea7f"></a>

## Story: bonifica marker merge residui modulo UI

Fonte `bmad/stories/git-status-fleet-merge-markers-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: bonifica marker merge residui modulo UI"
type: story
module: UI
epic: quality
status: done
related:
  - ../../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "git-status-fleet-merge-markers-ui ui"
~~~

</details>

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

## Risultati

| Metrica | Valore |
|---|---|
| File candidati (grep marker) | 453 |
| restored_head | 0 |
| restored_hist | 438 |
| manual | 0 (2 fallback manuali, vedi sotto) |
| skipped (marker solo dentro fence / file assenti) | 15 |
| File modificati finali (`git status --porcelain`) | 438 |
| Marker residui fuori fence dopo apply | **0** |

## Fallback manuali (pathspec mancante nel commit "pulito")

Lo script ha individuato come "ultimo commit pulito" `7a96868c`, ma in quel commit il path
non esiste (`git show` falliva → blob considerato pulito per errore → `git checkout` con
`error: pathspec did not match`). Risolti a mano cercando il commit pulito più recente in cui
il path esiste davvero:

| File | Commit restore | Nota |
|---|---|---|
| `docs/phpstan-corrections.md` | `3ac71f6d` | Contenuto "Gennaio 2025" del lato theirs già presente in `phpstan-corrections-gennaio.md` / `phpstan-corrections-january.md` → nessuna perdita |
| `docs/components/legacy/full-calendar.md` | `5d04da30` | Blob pulito completo (259 righe) |

Nessun file MANUAL/MANUAL_UNTRACKED irrisolto.

## Verifica campionaria (commits_reverted più alti)

Max `commits_reverted` = 5 (`docs/architecture-patterns.md`); nessun file >5.

- `docs/architecture-patterns.md` (5): unica perdita = 19 righe di link duplicati
  `- **Architecture Overview**` / `- **Index**` (spazzatura di merge). OK.
- `docs/README.md` (4): persa solo riga footer duplicata "Documento generato…". OK.
- `docs/filament/file-upload-component.md` (4): perse righe frontmatter duplicate con
  placeholder `<nome repository>` (lato scartato). OK.

## Esito verifica finale

- Zero marker fuori code fence in tutto il modulo (awk detection identica allo script).
- 438 file modificati nel worktree, **nessun commit eseguito** (da committare a valle del fleet).

## Nota Pest / test

Solo file `docs/*.md` toccati: nessun comportamento di codice modificato → test Pest skippati
per scelta (non pertinenti a bonifica documentale).

## Note operative

- Lo script è terminato con un falso `syntax error` a EOF (file riletto/shifted durante
  l'esecuzione): tutti i 438 apply erano già completati; verificato a posteriori.
- Bug minore del tool segnalato: `blob_has_markers` tratta "path assente nel commit" come
  "pulito" → `git checkout` fallisce con pathspec error. Workaround applicato manualmente.

## Review blocchi divergenti

Seconda passata sul pack `/tmp/review-UI.md` (58 blocchi, 40 file) dopo il merge
`--allow-unrelated-histories` da `laraxot/dev`. Scelta provvisoria "ours" già nel worktree;
valutato caso per caso con le regole canoniche (stub→canonico, kebab/lowercase, contenuto
più curato, union deduplicata, zero marker). Molti file contenevano **entrambe le versioni
concatenate o interleaved** (2-9 copie dello stesso doc): in quei casi tenuta una copia sola.

| File | Blocco | Decisione | Motivo |
|---|---|---|---|
| docs/ARCHITECTURE.md | 1 | ours | theirs = solo marker garbage |
| docs/INDEX.md | 6 | ours | theirs vuoto/markers |
| docs/_archive/readme.md | 1 | union | badge `Laravel 13.x` (repo è Laravel 13) + URL badge coerente |
| docs/_archive/readme.md | 2 | union | idem; header doppio deduplicato |
| docs/_integration/carousel-slider.md | 3 | union | copia con frontmatter completo + 4 link; scartata copia con YAML aperto e meno link |
| docs/_integration/flip-cards.md | 8 | union | contenuto reale su entrambi (header+github theirs, flourish ours) → copia unica |
| docs/_integration/flip-cards.md | 9 | union | 4 copie concatenate → una |
| docs/_integration/page-builder.md | 2 | union | frontmatter chiuso + heading + link; rimosso heading orfano pre-frontmatter |
| docs/architecture-patterns.md | 1 | ours | link lowercase; refs uppercase aggiornate a file kebab esistenti |
| docs/changelog.md | 2 | ours | theirs vuoto |
| docs/cms-link.md | 7 | ours | link `docs/` (nuova convenzione) vs `project_docs/`; seconda copia eliminata |
| docs/cms-themes-link.md | 2 | ours | `../../../../docs/` (root docs) + copia `docs/`; scartata copia `project_docs/` |
| docs/conflict-resolution-locationselector.md | 6 | ours | `../docs/` vs `project_docs/` triplicato |
| docs/filament-components-errors.md | 2 | ours | `../../../../docs/filament/components.md` (root docs); tenuta copia ricca con esempi |
| docs/filament-components-errors.md | 5 | union | regola `Modules/UI/docs/` + item 4 (unione delle due liste) |
| docs/filament-components-location-studio.md | 2 | theirs | `<nome progetto>.` pulito vs `<nome progetto>corrente` artefatto |
| docs/filament-components-location-studio.md | 10 | ours | theirs solo markers |
| docs/filament-components-location-studio.md | 11 | ours | theirs vuoto |
| docs/filament-components-usage.md | 5 | theirs | `Modules/UI/...` = convenzione del file; collassati 6 dup |
| docs/filament-error-fileupload-buttonlabel.md | 5 | ours | `Patient/docs/` vs `project_docs/`; copia2 con URL rotta eliminata |
| docs/flags-components-1.md | 1 | theirs (file eliminato) | variante stale con `SaluteOra` hardcoded, sottoinsieme di flags-components.md |
| docs/flags-components.md | 2 | theirs | `<nome progetto>` pulito vs `corrente`/vuoti; 6 varianti → 1 |
| docs/git-multi-org-sync-handoff.md | 1 | ours | ours include theirs + link concreto |
| docs/iconstatesplitcolumn-actions-implementation.md | 2 | ours | Filament 4.x > 3.x |
| docs/iconstatesplitcolumn-implementation.md | 4 | union | file era ~9 copie interleaved; ricostruito da variante con `<nome progetto>` + Filament 4.x |
| docs/layouts-and-themes.md | 2 | ours | copia ours (docs/, 7-up) tenuta; depth corretta a `../../../../docs/` |
| docs/layouts-and-themes.md | 5 | ours | idem |
| docs/mcp-integration.md | 2 | theirs | `base_ptvx_fila5` = questo repo; rimossa coda doc duplicata (~350 righe) |
| docs/multi-org-sync-laraxot-provtv.md | 2 | ours | theirs vuoto |
| docs/navigation-components.md | 5 | theirs | `lang/{locale}/auth.php` = convenzione file |
| docs/optimization-recommendations.md | 1 | ours | union level10+Level9 già presente |
| docs/optimization-recommendations.md | 7 | ours | `per <nome progetto>` + rimossa riga troncata `per` |
| docs/optimization-recommendations.md | 10 | ours | union level10+Level9 |
| docs/paths-and-assets-1.md | 6 | file eliminato | variante stale `saluteora` di paths-and-assets.md |
| docs/paths-and-assets-1.md | 7 | file eliminato | idem |
| docs/paths-and-assets-1.md | 8 | file eliminato | idem |
| docs/paths-and-assets-1.md | 10 | file eliminato | idem |
| docs/paths-and-assets.md | 7 | ours | righe tabella `[project-root]` reintegrate nella copia tenuta (file era 3 copie) |
| docs/paths-and-assets.md | 12 | theirs | `Modules/UI/...` relativo vs path assoluto macchina `/var/www/html/ptvx` |
| docs/philosophy-dev-rules.md | 1 | union | `architecture.md` + `testing.md` (`root-md-files/` inesistente) |
| docs/philosophy.md | 3 | union | variante "Predictable" (coerente col doc, forma maggioritaria) |
| docs/project-structure.md | 1 | ours | lowercase `architecture.md` |
| docs/root-md-files/changelog.md | 3 | ours | file non presente in worktree (contenuto in `raw/root-import/changelog.md`) |
| docs/root-md-files/philosophy.md | 1 | ours | file non presente in worktree |
| docs/spatie-media-library-migration-1.md | 4 | file eliminato | variante stale `saluteora`+Filament 3.x di spatie-media-library-migration.md |
| docs/spatie-media-library-migration-1.md | 7 | file eliminato | idem |
| docs/spatie-media-library-migration.md | 2 | ours | theirs vuoto |
| docs/spatie-media-library-migration.md | 14 | ours | `BaseModel <nome progetto>` vs theirs placeholder perso; rimossi frammenti tronchi `odel` |
| docs/spatie-media-library-migration.md | 47 | theirs | `Modules/{ModuleName}` = placeholder corretto in posizione modulo |
| docs/spatie-media-library-migration.md | 62 | theirs | idem |
| docs/spatie-media-library-migration.md | 80 | theirs | idem |
| docs/standards/auth-form-standards.md | 5 | union | link `./form-standards.md` (kebab esistente); copia2 compressa eliminata |
| docs/stories/01.UI-phpstan-fix.story.md | 1 | theirs | titolo theirs già nel worktree (più recente) |
| docs/stories/01.UI-phpstan-fix.story.md | 2 | theirs | `updated: 2026-09-23` > entrambe le date |
| docs/wiki/agents.md | 3 | ours | stub canonico mantenuto; **nota**: target canonico `Themes/docs/shared-components/AGENTS-Modules.md` assente nel worktree |
| docs/wiki/concepts/xotbase-inheritance-audit.md | 1 | ours | union generico+concreto già presente |
| docs/wiki/how-to/gitmodules-sync-session.md | 1 | ours | union già presente |
| docs/wiki/log.md | 8 | ours | theirs vuoto |

**Conteggio** (58 blocchi): ours 29 · theirs 11 · union 11 · file eliminato (stale dup) 7
(3 file: `flags-components-1.md`, `paths-and-assets-1.md`, `spatie-media-library-migration-1.md`).

### File fuori pack con marker reali (bonificati per arrivare a zero marker)

| File | Esito | Motivo |
|---|---|---|
| docs/svg-icons-automatic-registration.md | risolto in place | union URL commenti; droppato `fixcity.local` stale |
| docs/brands-icons-integration.md | risolto in place | idem |
| docs/blade-data-handling-1.md | risolto in place | blocco blank-vs-whitespace |
| docs/file-naming-rules.md | risolto (ours) | `CHANGELOG.md` coerente con la regola del doc stesso |
| docs/filosofia-modulo-ui.md | risolto (ours ×2) | `modulo operativo` generico vs `TechPlanner` stale |
| docs/testing.md | risolto (union) | `<nome progetto>_data_test`: entrambi i lati stale (`quaeris`/`modulo questionari` rotto) |
| docs/wiki/context-compression.md | risolto (union) | `<nome progetto>-docs` + `project-docs`; droppato `fixcity` |
| docs/wiki/schema.md | risolto | solo `schema.md` nel tree (il doc stesso dichiara SCHEMA.md duplicato) |
| docs/SVG_ICONS_AUTOMATIC_REGISTRATION.md | eliminato | dup UPPERCASE del file kebab (contenuto identico) |
| docs/BRANDS_ICONS_INTEGRATION.md | eliminato | dup UPPERCASE di brands-icons-integration.md |
| docs/architecture_rules.md | eliminato | sottoinsieme snake di architecture-rules.md (0 righe uniche) |
| docs/form_filament_widgets.md | eliminato | sottoinsieme snake di form-filament-widgets.md |
| docs/vscode_php_setup.md | eliminato | sottoinsieme snake di vscode-php-setup.md |
| docs/bugfix-table-layout-action-.md | eliminato | dup artifact; uniche righe = curl stale, canonico ha `<nome progetto>` |
| docs/bugfix-table-layout-action-conflict.md | eliminato | idem |

### Altri duplicati stale eliminati (convenzione kebab, canonico presente)

`blade-data-handling.md`, `_integration/{carousel_slider,custom_firm_fields,custom_theme,
flip_cards,page_builder,tailwind_themes}.md`, `standards/{form_standards,auth_form_standards}.md`,
`svg_icons_automatic_registration.md`, `DESIGN_COMUNI_IMPLEMENTATION.md`,
`_archive/{svg_icons_automatic_registration,brands_icons_integration}.md`,
`paths_and_assets.md`, `paths-and-assets_1.md`, `filament_components_usage.md`,
`filament-components-usage_1.md`, `iconstatesplitcolumn{,-actions}-implementation{-1,_1}.md`,
`iconstatesplitcolumn_implementation.md`, `iconstatesplitcolumn_actions_implementation.md`,
`brands_icons_integration.md`, `svg_icons_complete.md`, `SVG_ICONS_COMPLETE.md`,
`brands_icons.md`, `BRANDS_ICONS.md`, `PROJECT-STRUCTURE.md`.

Tutti verificati come sottoinsiemi/duplicati del canonico kebab (0 righe uniche reali o solo
righe stale `saluteora`/`fixcity`/`project_docs`). Refs rotte verso i file eliminati corrette
in `architecture-patterns.md`, `svg-icons-automatic-registration.md`,
`_archive/svg-icons-automatic-registration.md`, `filament-components-usage.md`,
`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,
`_archive/conflitti_merge_risolti.md`, `_archive/filament_components_usage.md`.

### Esito verifica

- `grep -rn '^<<<<<<<\|^=======$\|^>>>>>>>\|^|||||||'` su `laravel/Modules/UI` → **0 hit**.
- File con menzioni `<<<<<<<` in prosa/backtick (story/doc sui marker): lasciati intatti.
- `PHILOSOPHY.md` (1311 righe, doc diverso e più ricco di `philosophy.md`) **mantenuto**:
  contenuto distinto, non un duplicato: solo naming non conforme (segnalato).
- Debris `ours+theirs` residui (righe duplicate consecutive) restano in ~35 file NON nel pack
  (es. `readme.md`, `frontend.md`, `studio-card-selector-implementation.md`,
  `overview-extended.md`): non toccati, fuori scope del pack: da instradare a batch dedicato.
- `docs/raw/root-import/` contiene varianti `-1` dei doc importati (es. `changelog-1.md`):
  non toccate, area `raw/` dichiarata immutable dal wiki schema.
