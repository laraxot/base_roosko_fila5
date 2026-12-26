---
title: "UI · Storie e requisiti"
type: reference
qmd: "UI Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [🧩 UI Components - Documentation Index](#00-index-85fc381b2e) · `bmad/00-INDEX.md`
- [UI: indice della documentazione](#00-index-0e6117235f) · `bmad/00-index.md`
- [04 datas](#04-datas-b740e7e804) · `bmad/04-datas.md`
- [UI — Design System E Integrazione BMAD](#readme-5ed3023f34) · `bmad/README.md`
- [Componenti Form Avanzati](#advanced-form-components-3e3e1561be) · `bmad/advanced-form-components.md`
- [Componenti Form Avanzati](#advanced-form-components-e1ddf8f3b3) · `bmad/advanced_form_components.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-376e6c84d5) · `bmad/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-9f93f9596f) · `bmad/agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-5f7d4837fa) · `bmad/agent-edit-discipline.md`
- [ai methodologies](#ai-methodologies-106f54876d) · `bmad/ai-methodologies.md`
- [UI: architettura BMAD](#module-boundary-b02a929320) · `bmad/architecture/module-boundary.md`
- [UI: Architettura BMAD](#architecture-93fb08bfac) · `bmad/architecture.md`
- [UI: BMAD dossier](#bmad-dossier-155dd63c2b) · `bmad/bmad-dossier.md`
- [BMAD Planning: UI](#bmad-planning-355dbd317e) · `bmad/bmad-planning.md`
- [UI: brainstorming BMAD](#module-opportunities-7f8b1a9f86) · `bmad/brainstorming/module-opportunities.md`
- [UI: Brainstorming](#brainstorming-7630b6d385) · `bmad/brainstorming.md`
- [BMAD completion pack: UI](#completion-dc474e88b9) · `bmad/completion.md`
- [coverage](#coverage-7277d07fef) · `bmad/coverage.md`
- [Decision Log - Modulo UI](#decision-log-844831935a) · `bmad/decision-log.md`
- [Epic 1 - Consolidamento primitive Form/Table del modulo UI](#epic-1-design-system-components-de5db45ab3) · `bmad/epics/epic-1-design-system-components.md`
- [UI: epic roadmap BMAD](#module-roadmap-2025dc0a4b) · `bmad/epics/module-roadmap.md`
- [Epics e User Stories - Modulo UI](#epics-b7fd8ae987) · `bmad/epics.md`
- [Inventario UI: Livewire HTTP → Filament widget](#livewire-inventory-2296922195) · `bmad/livewire-inventory.md`

<a id="00-index-85fc381b2e"></a>

## 🧩 UI Components - Documentation Index

Fonte `bmad/00-INDEX.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
~~~

</details>

# 🧩 UI Components - Documentation Index

**Path**: `Modules/UI/docs/`
**Modulo**: @Modules/UI
**Last Updated**: 2026-03-26
**Status**: ✅ IN PROGRESS

---

## 🎯 Scopo

Componenti UI riutilizzabili per tutti i temi e moduli.

**Principi**:
- **Reusable**: Scrivi una volta, usa ovunque
- **Composable**: Componenti piccoli → componibili → potenti
- **Accessible**: WCAG 2.2 AA compliant
- **Themeable**: Personalizzabile dal tema

---

## 📦 Componenti

### Blade Components

| Componente | File | Descrizione | Status |
|------------|------|-------------|--------|
| Testimonials | `testimonials.blade.php` | Componente testimonials riutilizzabile | ✅ TODO |
| Stats Card | `stats-card.blade.php` | Card per statistiche | ⏳ TODO |
| Feature Card | `feature-card.blade.php` | Card per features | ⏳ TODO |
| Pricing Card | `pricing-card.blade.php` | Card per pricing | ⏳ TODO |

---

## 🧩 Testimonials Component

### Usage

```blade
{{-- Basic Usage --}}
<x-ui::testimonials
    :items="$testimonials"
    title="Cosa dicono i nostri utenti"
    subtitle="Migliaia di utenti soddisfatti"
/>

{{-- Advanced Usage --}}
<x-ui::testimonials
    :items="[
        [
            'name' => 'Mario Rossi',
            'role' => 'Trader Professionista',
            'avatar' => 'https://example.com/avatar.jpg',
            'content' => 'Questa piattaforma ha cambiato il mio modo di fare trading.',
            'rating' => 5,
        ],
        // ...
    ]"
    title="Dicono di noi"
    subtitle="Le recensioni dei nostri utenti"
    columns="3"
    autoplay="true"
    autoplay-speed="5000"
/>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `items` | array | `[]` | Array di testimonials |
| `title` | string | `''` | Titolo sezione |
| `subtitle` | string | `''` | Sottotitolo sezione |
| `columns` | string | `'3'` | Colonne (1, 2, 3, 4) |
| `autoplay` | bool | `false` | Autoplay carousel |
| `autoplay-speed` | int | `5000` | Velocità autoplay (ms) |
| `showRating` | bool | `true` | Mostra rating stelle |
| `rounded` | string | `'full'` | Avatar rounded (none, sm, md, lg, full) |

### Item Structure

```php
[
    'name' => 'Mario Rossi',           // Nome utente
    'role' => 'Trader',                // Ruolo (opzionale)
    'avatar' => 'url...',              // URL avatar (opzionale)
    'content' => 'Testimonial...',     // Contenuto
    'rating' => 5,                     // Rating 1-5 (opzionale)
]
```

---

## 🔗 Link Bidirezionali

### Da Questo Indice

| Da | A | Tipo |
|----|---|------|
| Testimonials Component | [Theme Customization](../../Themes/TwentyOne/docs/components/testimonials.md) | Integration |
| Testimonials Component | [Predict Homepage](../../Modules/Predict/docs/02-frontend/00-INDEX.md) | Consumer |

### Verso Questo Indice

| Da | A | Tipo |
|----|---|------|
| [Theme Index](../../Themes/TwentyOne/docs/00-INDEX.md) | UI Components | Dependency |
| [Predict Module Index](../../Modules/Predict/docs/00-INDEX.md) | UI Components | Reference |

---

## 📚 Riferimenti

### Interni
- [Maintainable CSS - Semantics](https://maintainablecss.com/chapters/semantics/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)

### Esterni
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Alpine.js](https://alpinejs.dev/start-here)

---

**Maintained By**: AI Agents Team
**Review Cycle**: Every sprint
**Next Review**: 2026-04-02


<a id="00-index-0e6117235f"></a>

## UI: indice della documentazione

Fonte `bmad/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: indice della documentazione"
description: "Documentazione del modulo UI: componenti di interfaccia condivisi."
module: UI
tags: [ui, documentazione, modulo, laraxot]
status: active
repository: https://github.com/laraxot/module_ui_fila5
related:
  - ./00-index.md
  - ./index.md
  - ../../../../../docs/wiki/audits/docs-redundancy-audit.md
issues: https://github.com/laraxot/module_ui_fila5/issues
discussions: https://github.com/laraxot/module_ui_fila5/discussions
type: index
updated: 2026-10-15
qmd: "**indice documentazione modulo ui** ui"
~~~

</details>

# 📚 **Indice Documentazione Modulo UI**

**Last Update**: 31 Gennaio 2026
**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](raccolta-storie-e-requisiti.md#readme-5ed3023f34) - Design System e overview componenti.
2. [roadmap.md](../_archive/roadmap.md) - Evoluzione 2026: Tailwind v4 e Flux UI integration.
3. [philosophy.md](raccolta-storie-e-requisiti-parte-a.md#philosophy-6a565ca156) - "La Bellezza è Funzionale": filosofia del design in Laraxot.

## 🏗️ **Core Design System**
- 🎨 **[Layouts & Themes](./layouts-and-themes.md)** - Gestione dei temi per tenant e dark mode.
- 📐 **[Architecture Rules](raccolta-storie-e-requisiti.md#architecture-93fb08bfac)** - Regole per la creazione di nuovi componenti UI.
- 🖋️ **[Icon System](./icon-system.md)** - Integrazione di Blade Icons e set personalizzati.

## 🧱 **Componenti & Widget**
- 🧩 **[Blade Components](./blade-components.md)** - Libreria di componenti atomici riutilizzabili.
- ⚡ **[Filament Components](../legacy/filament-components-usage.md)** - Custom columns, fields e widgets per l'Admin Panel.
- 📍 **[Location Selector](./filament-components-location-studio.md)** - Componente avanzato per la selezione geografica.

## 🛠️ **Integrazioni Tecniche**
- 🏗️ **[Tailwind v4 Upgrade](./filament-v4-theme-upgrade.md)** - Guida alla migrazione verso l'ultima versione di Tailwind.
- 🛣️ **[Folio & Volt Themes](./struttura-themes-folio.md)** - Gestione dei temi nelle pagine Folio.
- 🧪 **[Table Layout Enum](./table-layout-enum-complete-guide.md)** - Standardizzazione dei layout tabelle.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](./phpstan-level-10-cleanup.md)** - Report di conformità Level 10.
- 🔬 **[Testing UI](./testing.md)** - Test di regressione visuale e componenti.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](./consolidation-plan.md)** - Strategia per ridurre i 280+ file di documentazione.

## 📦 **Pacchetti Composer**
- [Riferimento composer packages](../../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `owenvoke/blade-fontawesome` - Icone FontAwesome

## 🔗 **Moduli Correlati**
- [Xot](../../../../Xot/docs/README.md) - Base framework per i widget.
- [Cms](../../../../Cms/docs/README.md) - Layout dei contenuti e blocchi.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

---

<!-- Merged from 00-INDEX.md, which collided with this file on case-insensitive filesystems. -->

# 🧩 UI Components - Documentation Index

**Path**: `Modules/UI/docs/`
**Modulo**: @Modules/UI
**Last Updated**: 2026-03-26
**Status**: ✅ IN PROGRESS

---

## 🎯 Scopo

Componenti UI riutilizzabili per tutti i temi e moduli.

**Principi**:
- **Reusable**: Scrivi una volta, usa ovunque
- **Composable**: Componenti piccoli → componibili → potenti
- **Accessible**: WCAG 2.2 AA compliant
- **Themeable**: Personalizzabile dal tema

---

## 📦 Componenti

### Blade Components

| Componente | File | Descrizione | Status |
|------------|------|-------------|--------|
| Testimonials | `testimonials.blade.php` | Componente testimonials riutilizzabile | ✅ TODO |
| Stats Card | `stats-card.blade.php` | Card per statistiche | ⏳ TODO |
| Feature Card | `feature-card.blade.php` | Card per features | ⏳ TODO |
| Pricing Card | `pricing-card.blade.php` | Card per pricing | ⏳ TODO |

---

## 🧩 Testimonials Component

### Usage

```blade
{{-- Basic Usage --}}
<x-ui::testimonials
    :items="$testimonials"
    title="Cosa dicono i nostri utenti"
    subtitle="Migliaia di utenti soddisfatti"
/>

{{-- Advanced Usage --}}
<x-ui::testimonials
    :items="[
        [
            'name' => 'Mario Rossi',
            'role' => 'Trader Professionista',
            'avatar' => 'https://example.com/avatar.jpg',
            'content' => 'Questa piattaforma ha cambiato il mio modo di fare trading.',
            'rating' => 5,
        ],
        // ...
    ]"
    title="Dicono di noi"
    subtitle="Le recensioni dei nostri utenti"
    columns="3"
    autoplay="true"
    autoplay-speed="5000"
/>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `items` | array | `[]` | Array di testimonials |
| `title` | string | `''` | Titolo sezione |
| `subtitle` | string | `''` | Sottotitolo sezione |
| `columns` | string | `'3'` | Colonne (1, 2, 3, 4) |
| `autoplay` | bool | `false` | Autoplay carousel |
| `autoplay-speed` | int | `5000` | Velocità autoplay (ms) |
| `showRating` | bool | `true` | Mostra rating stelle |
| `rounded` | string | `'full'` | Avatar rounded (none, sm, md, lg, full) |

### Item Structure

```php
[
    'name' => 'Mario Rossi',           // Nome utente
    'role' => 'Trader',                // Ruolo (opzionale)
    'avatar' => 'url...',              // URL avatar (opzionale)
    'content' => 'Testimonial...',     // Contenuto
    'rating' => 5,                     // Rating 1-5 (opzionale)
]
```

---

## 🔗 Link Bidirezionali

### Da Questo Indice

| Da | A | Tipo |
|----|---|------|
| Testimonials Component | [Theme Customization](../../Themes/TwentyOne/docs/components/testimonials.md) | Integration |
| Testimonials Component | [Predict Homepage](../../Modules/<nome modulo>/docs/02-frontend/00-index.md) | Consumer |
| Testimonials Component | [forecast Homepage](../../Modules/Domain/docs/02-frontend/00-index.md) | Consumer |

### Verso Questo Indice

| Da | A | Tipo |
|----|---|------|
| [Theme Index](../../../../../Themes/TwentyOne/docs/00-INDEX.md) | UI Components | Dependency |
| [Predict Module Index](../../Modules/<nome modulo>/docs/00-index.md) | UI Components | Reference |
| [forecast Module Index](../../Modules/Domain/docs/00-index.md) | UI Components | Reference |

---

## 📚 Riferimenti

### Interni
- [Maintainable CSS - Semantics](https://maintainablecss.com/chapters/semantics/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)

### Esterni
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Alpine.js](https://alpinejs.dev/start-here)

---

**Maintained By**: AI Agents Team
**Review Cycle**: Every sprint
**Next Review**: 2026-04-02
---
## Contenuto assorbito da `00-INDEX.md`
# 🧩 UI Components - Documentation Index
**Path**: `Modules/UI/docs/`
**Modulo**: @Modules/UI
**Last Updated**: 2026-03-26
**Status**: ✅ IN PROGRESS
## 🎯 Scopo
Componenti UI riutilizzabili per tutti i temi e moduli.
**Principi**:
- **Reusable**: Scrivi una volta, usa ovunque
- **Composable**: Componenti piccoli → componibili → potenti
- **Accessible**: WCAG 2.2 AA compliant
- **Themeable**: Personalizzabile dal tema
## 📦 Componenti
### Blade Components
| Componente | File | Descrizione | Status |
|------------|------|-------------|--------|
| Testimonials | `testimonials.blade.php` | Componente testimonials riutilizzabile | ✅ TODO |
| Stats Card | `stats-card.blade.php` | Card per statistiche | ⏳ TODO |
| Feature Card | `feature-card.blade.php` | Card per features | ⏳ TODO |
| Pricing Card | `pricing-card.blade.php` | Card per pricing | ⏳ TODO |
## 🧩 Testimonials Component
### Usage
```blade
{{-- Basic Usage --}}
<x-ui::testimonials
    :items="$testimonials"
    title="Cosa dicono i nostri utenti"
    subtitle="Migliaia di utenti soddisfatti"
/>
{{-- Advanced Usage --}}
    :items="[
        [
            'name' => 'Mario Rossi',
            'role' => 'Trader Professionista',
            'avatar' => 'https://example.com/avatar.jpg',
            'content' => 'Questa piattaforma ha cambiato il mio modo di fare trading.',
            'rating' => 5,
        ],
        // ...
    ]"
    title="Dicono di noi"
    subtitle="Le recensioni dei nostri utenti"
    columns="3"
    autoplay="true"
    autoplay-speed="5000"
```
### Props
| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `items` | array | `[]` | Array di testimonials |
| `title` | string | `''` | Titolo sezione |
| `subtitle` | string | `''` | Sottotitolo sezione |
| `columns` | string | `'3'` | Colonne (1, 2, 3, 4) |
| `autoplay` | bool | `false` | Autoplay carousel |
| `autoplay-speed` | int | `5000` | Velocità autoplay (ms) |
| `showRating` | bool | `true` | Mostra rating stelle |
| `rounded` | string | `'full'` | Avatar rounded (none, sm, md, lg, full) |
### Item Structure
```php
    'name' => 'Mario Rossi',           // Nome utente
    'role' => 'Trader',                // Ruolo (opzionale)
    'avatar' => 'url...',              // URL avatar (opzionale)
    'content' => 'Testimonial...',     // Contenuto
    'rating' => 5,                     // Rating 1-5 (opzionale)
]
## 🔗 Link Bidirezionali
### Da Questo Indice
| Da | A | Tipo |
|----|---|------|
| Testimonials Component | [Theme Customization](../../Themes/TwentyOne/docs/components/testimonials.md) | Integration |
| Testimonials Component | [Predict Homepage](../../Modules/Predict/docs/02-frontend/00-INDEX.md) | Consumer |
### Verso Questo Indice
| [Theme Index](../../Themes/TwentyOne/docs/00-INDEX.md) | UI Components | Dependency |
| [Predict Module Index](../../Modules/Predict/docs/00-INDEX.md) | UI Components | Reference |
## 📚 Riferimenti
### Interni
- [Maintainable CSS - Semantics](https://maintainablecss.com/chapters/semantics/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)
### Esterni
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Alpine.js](https://alpinejs.dev/start-here)
**Maintained By**: AI Agents Team
**Review Cycle**: Every sprint
**Next Review**: 2026-04-02

```


<a id="04-datas-b740e7e804"></a>

## 04 datas

Fonte `bmad/04-datas.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 datas"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 datas"
issues: []
discussions: []
status: superseded
superseded_by: ../wiki/04-datas.md
~~~

</details>

# Datas in UI Module

All data objects in the UI module use the `Spatie\LaravelData\Data` contract for type safety and serialization.

## Available Data Classes

Located in `UI/app/Datas/`:

- `UserData` - User data representation with permissions and settings
- `SliderData` - Slider component data
- `SliderDataCollection` - Collection of slider items

## Usage Examples

### User Data
```php
use Modules\UI\app\Datas\UserData;

$user = UserData::from([
    'id' => 1,
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'permissions' => ['read', 'write'],
    'settings' => ['theme' => 'dark'],
]);
```

### Slider Data
```php
use Modules\UI\app\Datas\SliderData;

$slider = SliderData::from([
    'title' => 'Featured Products',
    'items' => $items,
]);
```

## Migration Notes

Previously located in `app/Data/` folder, all data classes were migrated to `app/Datas/` following the Laraxot standard:
- All classes extend `Spatie\LaravelData\Data`
- Naming convention: `*Data.php`
- Automatic serialization/deserialization support
- Full PHPStan level max compliance


<a id="readme-5ed3023f34"></a>

## UI — Design System E Integrazione BMAD

Fonte `bmad/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI — Design System E Integrazione BMAD"
type: documentation
tags: [ui, bmad, design-system, filament, componenti, traduzioni]
created: 2026-05-27
updated: 2026-12-03
qmd: "UI Design System E Integrazione BMAD"
issues: [122, 123, 166, 176]
discussions: []
module: UI
alias: ui
bmad_version: "6.2.0"
bmad_track: design-system
bmad_status: active
scope: ui-docs
status: core-foundation
priority: 0
php_version: "^8.1"
license: MIT
dependencies: ["Xot"]
~~~

</details>

# UI — Design System e Integrazione BMAD

[![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com/)
[![Filament 5.x](https://img.shields.io/badge/Filament-5.x-blue.svg)](https://filamentphp.com/)
[![PHPStan max](https://img.shields.io/badge/PHPStan-max-brightgreen.svg)](https://phpstan.org/)
[![Blade Components](https://img.shields.io/badge/Blade-Components%20Ready-orange.svg)](https://laravel.com/docs/blade)
[![Design System](https://img.shields.io/badge/Design-System%20Ready-purple.svg)](https://designsystem.digital.gov/)

> **Modulo UI**: componenti Blade, widget Filament e design system condivisi da
> tutti i moduli e da tutti i temi dell'ecosistema.

## Nota sulla provenienza di questo documento

Questo file nasce dall'unione di `README.md` e `readme.md`, che convivevano in
questa cartella differendo solo per le maiuscole. Due file tracciati che
differiscono solo per il caso **non possono coesistere su macOS e Windows**:
`git clone` ne scrive uno sopra l'altro e lascia l'albero sporco, quindi il
repository non era clonabile
([docs/audits/collisioni-maiuscole-nomi-file.md](../../../../../../docs/audits/collisioni-maiuscole-nomi-file.md)).
Il nome maiuscolo resta perche' `README` e' fra i nomi convenzionali esentati
dalla regola del minuscolo
([docs/rules/convenzione-file-md-rule.md](../../../../../../docs/rules/convenzione-file-md-rule.md)).

Entrambi i file erano il prodotto di merge automatici mal risolti (vedi
[stories/0026-ui-merge-conflict-resolution.story.md](raccolta-storie-e-requisiti-parte-d.md#stories-log-3b3f08630c)
e [stories/0025-ui-readme-architecture-conflict-cleanup.story.md](raccolta-storie-e-requisiti-parte-d.md#stories-log-3b3f08630c)):
sezioni ripetute tre volte, frontmatter YAML finiti nel corpo del testo, recinti
di codice ```` ``` ```` spariti da meta' del documento. Nell'unione le
ripetizioni sono state eliminate una volta sola e **ogni affermazione su come
funziona il codice e' stata verificata contro `laravel/Modules/UI/`**: dove i
due lati si contraddicevano, o dove entrambi dicevano il falso, il testo riporta
oggi il comportamento reale con il riferimento `file:riga`. Le sezioni
"Verificato contro il codice" raccolgono le correzioni piu' rilevanti.

## Scopo

UI e' il sistema di componenti riutilizzabili e il design system per interfacce
utente coerenti. Fornisce i building block visivi che tutti i moduli
condividono: componenti Tailwind, layout, temi, pattern di design per Filament
v5. Garantisce che ogni modulo dell'ecosistema abbia la stessa esperienza visiva
senza dover reinventare la ruota.

In BMAD questo modulo rappresenta l'**esperienza utente** su cui tutti gli altri
moduli fanno affidamento.

Cosa fornisce:

- **Componenti Blade** riutilizzabili e modulari
- **Widget Filament** personalizzati per il pannello admin
- **Layout responsive** adattivo
- **Traduzioni automatiche** tramite il sistema `Lang`/`TransTrait`
- **Design system** coerente
- **Gestione orari di apertura** e componenti calendario
- **`TableLayoutEnum`**: layout lista/griglia per le tabelle Filament

## Religione

- **"Il sistema di componenti e' sacro"**: ogni modulo che estende Xot deve usare i componenti del sistema
- **"Tailwind e' l'unico linguaggio visivo"**: nessun CSS custom fuori da Tailwind, nessun framework CSS alternativo
- **"Filament v5 e' il patto admin"**: tutti i componenti admin devono essere costruiti sopra i pattern Filament
- **"XotBase come fondamento"**: `XotBaseResource`, `XotBasePage`, `XotBaseWidget` e le loro specializzazioni sono i punti di ingresso obbligatori
- **"Design tokens da config"**: `MetatagData` (title, logo, colors) e' la fonte unica di verita' per il branding

## Filosofia

UI crede che **la coerenza visiva sia un diritto dell'utente, non un optional**.
Ogni componente condiviso e' un patto: l'utente che naviga tra moduli diversi
non dovrebbe mai percepire un cambio di paradigma visivo. Il sistema e'
progettato per l'**estensione controllata**: i moduli possono specializzare i
componenti ma non possono rompere il contratto visivo.

Vedi anche philosophy.md, che approfondisce purpose, zen e
business logic del modulo.

## Politica

- **Design system vs custom components**: ogni modulo che crea un componente deve chiedersi "questo e' riutilizzabile in altri moduli?" Se si', va in UI.
- **Tailwind config condivisa**: `tailwind.config.js` e' la configurazione di sistema
- **Filament v5 come standard**: l'admin panel non e' un design pattern, e' il framework di riferimento
- **Responsive by default**: ogni componente deve essere responsive senza configurazione aggiuntiva
- **Accessibility come politica**: WCAG 2.1 AA e' il livello minimo accettabile

## Zen

> **"Semplicita' vince sulla complessita'. Il codice chiaro e' piu' potente di mille righe di commenti."**

Lo Zen di UI e' la **chiarezza visiva**. Ogni componente deve comunicare il suo
scopo senza ambiguita'. Se un utente deve chiedersi "cos'e' questo?", il
componente ha fallito.

## Perche' esiste

L'ecosistema condivide una sola interfaccia admin fra tutti i moduli. Senza un
design system ogni modulo avrebbe creato i propri componenti, portando a
frammentazione visiva e incoerenza. UI esiste per **centralizzare la decisione
visiva** e rendere ogni modulo coerente con il resto.

> **Verificato contro il codice**: i due file originali dichiaravano "40+
> moduli" ed `extended_by: 40`. Il repository ne ha **19** (`laravel/Modules/`:
> AI, Activity, Chart, CloudStorage, Cms, DbForge, Gdpr, Geo, Job, Lang,
> Limesurvey, Media, Notify, Quaeris, Setting, Tenant, UI, User, Xot), quindi 18
> oltre a UI stesso. Il "40+" e' un residuo di un altro progetto della stessa
> famiglia.

## Struttura dei componenti

```
Modules/UI/resources/views/components/
├── ui/                     # componenti del design system
│   ├── button.blade.php
│   ├── card.blade.php
│   ├── input.blade.php
│   ├── modal.blade.php
│   ├── badge.blade.php
│   ├── accordion.blade.php
│   ├── slide-over.blade.php
│   ├── light-dark-switch.blade.php
│   ├── app/
│   └── marketing/
├── std/                    # varianti "standard" (button, card, input, select)
├── buttons/
├── layouts/
├── blocks/
├── filament/
├── menu/  dropdown/  page/  profile/  render/  svg/  logo/  headernav/
├── nav-item.blade.php
├── nav-link.blade.php
└── icon.blade.php
```

### Come si usano i componenti

```blade
{{-- forma idiomatica, usata in tutto il codice --}}
<x-ui.button variant="primary">Salva</x-ui.button>

<x-ui.card>
    <x-slot:header><h2>Dashboard</h2></x-slot>
    <x-ui.button variant="primary">Crea Nuovo</x-ui.button>
</x-ui.card>

{{-- componenti fuori da components/ui/, via namespace del modulo --}}
<x-ui::nav-item :href="$href" />
```

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> maiuscolo imponeva `<x-ui::ui.componente />` come "prefisso obbligatorio", il
> lato minuscolo usava `<x-ui.card>`. Vince il secondo.
> `Modules/Xot/app/Providers/XotBaseServiceProvider.php:127` registra
> `Blade::anonymousComponentPath($componentViewPath)` **senza prefisso**, quindi
> `components/ui/button.blade.php` si raggiunge come `<x-ui.button>`; e' la
> forma usata nel codice (25 occorrenze di `<x-ui.button>`, 25 di
> `<x-ui.nav-link>`, 14 di `<x-ui.input>`).
> `XotBaseServiceProvider.php:100` fa anche `loadViewsFrom($viewPath, 'ui')`, e
> `XotBaseServiceProvider.php:136` registra il namespace di classe
> `Modules\UI\View\Components` come `ui`, quindi `<x-ui::nav-item>` risolve i
> componenti che stanno direttamente sotto `components/`. Entrambe le forme
> funzionano: `<x-ui.*>` e' quella corrente per i componenti del design system.

> **Verificato contro il codice**: i due file originali dedicavano tre sezioni
> ("Data Display", "Form Components", "Interactive Components") a esempi di
> `<x-ui.data-table>`, `<x-ui.form>`, `<x-ui.select>` e `<x-ui.calendar>` con
> props, slot e paginazione. **Nessuno di quei quattro componenti esiste**: sotto
> `components/` non c'e' alcun `data-table.blade.php`, `form.blade.php`,
> `calendar.blade.php`, e `select.blade.php` esiste solo come `std/select.blade.php`
> (quindi `<x-std.select>`, non `<x-ui.select>`). Esistono e si usano come
> documentato `ui/button`, `ui/input`, `ui/card`, `ui/modal`, `ui/badge`. Gli
> esempi inventati sono stati rimossi invece di essere riportati: un esempio che
> non compila e' peggio di nessun esempio. Se `data-table` e `form` servono, sono
> due componenti da scrivere, non da documentare.

### Posizionamento e regole fondamentali

1. **MAI posizionare componenti nella root** `resources/views/components/` dell'applicazione — solo in `Modules/UI/resources/views/components/`, e i componenti del design system in `components/ui/`
2. **Nomi file in minuscolo**
3. **PHPDoc completo** per ogni componente
4. **Organizzazione in sottocartelle logiche**
5. **Props sempre tipizzate**
6. **ARIA label sempre implementate**

Il percorso dei componenti non e' hardcoded: `UIServiceProvider::getComponentViewPath()`
lo ricava da `GetModulePathByGeneratorAction` per rispettare la struttura dei
moduli (`Modules/UI/app/Providers/UIServiceProvider.php:29-32`).

## Widget Filament

I 12 widget di produzione stanno in `Modules/UI/app/Filament/Widgets/`:

| Widget | Base |
|--------|------|
| `UserCalendarWidget` | `XotBaseSchemaWidget` |
| `HeroWidget`, `GroupWidget`, `RowWidget`, `ToastWidget`, `RedirectWidget`, `OverlookWidget`, `DarkModeSwitcherWidget`, `TestWidget` | `XotBaseSchemaWidget` |
| `StatsOverviewWidget`, `StatWithIconWidget` | `XotBaseStatsOverviewWidget` |
| `TestChartWidget` | `XotBaseChartWidget` |

```php
// Widget calendario: la view e' una proprieta' di istanza, non statica
class UserCalendarWidget extends XotBaseSchemaWidget
{
    public string $type;

    /** @var view-string */
    protected string $view;

    public function __construct()
    {
        /** @var view-string $view */
        $view = 'ui::filament.widgets.user-calendar';
        $this->view = $view;

        parent::__construct();
    }
}
```

> **Verificato contro il codice**: entrambi i file mostravano
> `class UserCalendarWidget extends XotBaseWidget` con
> `protected static string $view` e un metodo `getViewData()`. Nessuna delle tre
> cose e' vera oggi. `XotBaseWidget` esiste
> (`Modules/Xot/app/Filament/Widgets/XotBaseWidget.php`) ma nessun widget di UI
> lo estende direttamente; `UserCalendarWidget` estende `XotBaseSchemaWidget`
> (`Modules/UI/app/Filament/Widgets/UserCalendarWidget.php:15`), `$view` e' una
> proprieta' **non statica** assegnata nel costruttore (righe 19-28) e
> `getViewData()` non esiste. Il passaggio a `static` e' impossibile: il valore
> dipende da `$this`.

Il componente calendario integra FullCalendar; `StatsOverviewWidget` espone le
statistiche di dashboard, `TestChartWidget` i grafici.

## Enum e utilities

### TableLayoutEnum

- **Scopo**: gestione del layout delle tabelle Filament (lista/griglia)
- **Funzionalita'**: toggle, configurazione responsive, traduzioni, colori, icone
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Pattern**: selezione esplicita delle colonne per layout. I due file lo
  chiamavano "Strategy Pattern per colonne dinamiche"; il PHPDoc di
  `getTableColumns()` dice perche' la forma attuale e' quella giusta — «replaces
  the old `debug_backtrace` approach with explicit parameter passing for better
  type safety and testability»
  (`Modules/UI/app/Enums/TableLayoutEnum.php:85-94`). Le colonne si passano come
  argomenti, non si indovinano dallo stack di chiamata.
- **Implementazione**: `Modules\Xot\Traits\EnumTrait` (che a sua volta usa `TransTrait`)

```php
// Modules/UI/app/Enums/TableLayoutEnum.php
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;              // Modules\Xot\Traits\EnumTrait

    case LIST = 'list';
    case GRID = 'grid';

    public static function init(): self
    {
        return self::LIST;
    }

    public function toggle(): self
    {
        return match ($this) {
            self::LIST => self::GRID,
            self::GRID => self::LIST,
        };
    }

    /** @return array<string, int>|null null per il layout lista */
    public function getTableContentGrid(): ?array
    {
        return $this->isGridLayout()
            ? ['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]
            : null;
    }

    /**
     * @param  array<Column|ColumnGroup|Component>  $listColumns
     * @param  array<Column|ColumnGroup|Component>  $gridColumns
     * @return array<Column|ColumnGroup|Component>
     */
    public function getTableColumns(array $listColumns, array $gridColumns): array
    {
        return $this->isGridLayout() ? $gridColumns : $listColumns;
    }
}
```

Utilizzo in una pagina Filament:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->layout->getTableColumns($listColumns, $gridColumns))
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

> **Verificato contro il codice (tre affermazioni false in entrambi i file)**:
>
> 1. **Il trait non e' `TransTrait`**. Entrambi i file mostravano
>    `use Modules\Xot\Filament\Traits\TransTrait;`. Il codice usa
>    `Modules\Xot\Traits\EnumTrait`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:13,26`), che include `TransTrait`
>    al suo interno (`Modules/Xot/app/Traits/EnumTrait.php:14`) e fornisce
>    `getLabel()`, `getColor()`, `getIcon()`, `getDescription()` gia' pronti.
>    Per questo l'enum non li ridefinisce: i `getLabel()`/`getColor()` scritti a
>    mano nei due file originali non esistono nel codice.
> 2. **La griglia non e' quella documentata**. I due file dicevano
>    `self::LIST => ['md' => 1]` e `self::GRID => ['md' => 2, 'lg' => 3]`. Il
>    codice restituisce `null` per la lista e
>    `['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]` per la griglia, e
>    il tipo di ritorno e' `?array`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:72-83`). `contentGrid(null)`
>    disattiva la griglia: e' il motivo per cui il tipo e' nullable.
> 3. **La chiave di traduzione non e' `ui::table-layout.*`**. La regola
>    "MAI usa `match()` per le traduzioni" era illustrata con
>    `__('ui::table-layout.list.label')`. La chiave reale la calcola
>    `TransTrait::getKeyTransClass()`
>    (`Modules/Xot/app/Filament/Traits/TransTrait.php:53-69`) dal FQCN: per
>    `Modules\UI\Enums\TableLayoutEnum` diventa `ui::table_layout_enum`, e
>    `EnumTrait::getLabel()` vi aggiunge `values.<case>.label`
>    (`Modules/Xot/app/Traits/EnumTrait.php:16-19`). La traduzione effettiva sta
>    quindi in `lang/{locale}/table_layout_enum.php` sotto `values.list.label`,
>    non in `table-layout.php`.
>
> **Difetto noto, non corretto qui** (questo documento non modifica codice):
> `TableLayoutEnum::getTooltip()` e `getHelperText()` sovrascrivono i metodi di
> `EnumTrait` usando la chiave `$this->value.'.tooltip'`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:36-44`), cioe' **senza** il
> segmento `values.` che il file di lingua usa. Entrambe finiscono nel ramo di
> fallback di `transClass()` (`TransTrait.php:81-93`) e restituiscono
> `fix:ui::table_layout_enum.<case>.tooltip`. Vanno allineate a
> `'values.'.$this->value.'.tooltip'` oppure rimosse, perche' `EnumTrait` le
> fornisce gia' corrette.

## Traduzioni

### Sistema automatico

- `LangServiceProvider` gestisce automaticamente le traduzioni
- Le chiavi vengono generate dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare le traduzioni nei file `lang/` **prima** di usare i componenti

### MAI usare `->label()`

```php
// ERRORE - non fare mai questo
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// CORRETTO - il sistema di traduzioni automatico se ne occupa
TextColumn::make('name')
Action::make('save')
```

### MAI usare `match()` per le traduzioni negli Enum

```php
// ERRORE - la traduzione finisce nel codice
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table_layout_enum.values.list.label'),
        self::GRID => __('ui::table_layout_enum.values.grid.label'),
    };
}

// CORRETTO - usa EnumTrait, che implementa getLabel() via transClass()
use Modules\Xot\Traits\EnumTrait;
```

### Enum con traduzioni automatiche

```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
// getLabel() cerca <modulo>::status_enum.values.active.label
```

### Componenti modulari

```php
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

### Sincronizzazione lingue

- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare IT e EN prima di una modifica
- **SEMPRE** aggiungere le nuove voci in entrambe le lingue
- Aggiungere anche il tedesco (DE)

### Struttura dei file di traduzione

- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo
- `helper_text` vuoto quando sarebbe uguale alla chiave

### File di traduzione principali

| File | Contenuto |
|------|-----------|
| `opening_hours.php` | gestione orari di apertura |
| `opening_hours_field.php` | campi orari, con sincronizzazione fra lingue |
| `user_calendar.php` | calendario utente |
| `components.php` | componenti UI |
| `table_layout_enum.php` | `TableLayoutEnum` — **la chiave letta dall'enum** |
| `table-layout.php` | variante a chiavi piatte, residuo storico |

> **Verificato contro il codice**: i due file elencavano solo `table-layout.php`
> e dichiaravano "Languages: 3 (IT, EN, DE)". `Modules/UI/lang/` contiene **11
> locale** (ar, cs, de, en, es, fr, it, nl, pt_BR, pt_PT, ru) piu' `it.json`.
> `opening_hours.php`, `opening_hours_field.php`, `user_calendar.php`,
> `components.php` e `table-layout.php` esistono in it/en/de;
> `table_layout_enum.php` — l'unico che l'enum legge davvero — esiste in **it ed
> en, ma non in de**: in tedesco le etichette di `TableLayoutEnum` ricadono sul
> fallback. Ridurre la famiglia `table-layout*.php` / `table_layout*.php` a un
> solo file e aggiungere la versione DE sono due interventi aperti.

## Quick start

### Abilitare il modulo

```bash
# dalla cartella laravel/
php artisan module:enable UI

# compilare gli asset
npm run build
```

### Configurazione

La configurazione del modulo e' `Modules/UI/config/config.php`, caricata da
`XotBaseServiceProvider::registerConfig()`, che fa il glob di tutti i `*.php`
sotto `config/` del modulo (`XotBaseServiceProvider.php:181-188`):

```php
// Modules/UI/config/config.php
return [
    'name' => 'UI',
    'description' => 'Modulo per la gestione dell\'interfaccia utente e componenti',
    'icon' => 'ui-icon',
    'navigation' => [
        'enabled' => true,
        'sort' => 90,
    ],
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],
    'providers' => [
        'Modules\\UI\\Providers\\UIServiceProvider',
    ],
];
```

### Test

```bash
cd laravel

# i due argomenti servono entrambi: --test-directory dice a Pest dove fare il
# bootstrap, il percorso limita la raccolta al modulo (vedi laravel/AGENTS.md)
vendor/bin/pest --test-directory=Modules/UI/tests Modules/UI/tests

# analisi statica
vendor/bin/phpstan analyse Modules/UI
```

> **Verificato contro il codice**: il "Quick Start" dei due file era inventato
> per intero e qui e' stato riscritto, non riportato.
> `php artisan vendor:publish --tag=ui-config` non pubblica niente e
> `config/ui.php` non esiste (la config del modulo e' `config/config.php`);
> `php artisan ui:publish-components`, `ui:list-components` e
> `ui:test-components` non esistono — `Modules/UI/app/Console/Commands/`
> contiene solo `_components.json`, nessun comando;
> `php artisan test --testsuite=UI` non esiste, `phpunit.xml:13-15` definisce
> una sola testsuite, `Application`, su `Modules/*/tests`;
> `./vendor/bin/phpstan analyze Modules/UI --level=9` sbaglia due cose — il
> sottocomando e' `analyse` e il livello non va passato, perche' `phpstan.neon:65`
> fissa `level: max`.
>
> Il `config/ui.php` immaginario dichiarava quattro cose che restano desiderata
> utili, non implementate: `components.prefix`, `components.auto_discovery`,
> `components.cache`, `themes.default`/`themes.dark_mode` e
> `table_layouts.default`. Oggi il prefisso dei componenti non e' configurabile
> (lo fissa `anonymousComponentPath`, senza prefisso), il dark mode vive in
> `DarkModeSwitcherWidget` e in `ui/light-dark-switch.blade.php`, e il layout di
> default lo da' `TableLayoutEnum::init()`, che restituisce `LIST`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:31-34`). Se la configurabilita'
> serve, sono feature da aprire come issue.

## Troubleshooting

### Componente non trovato

Controllare che il file stia sotto `Modules/UI/resources/views/components/` e che
il nome sia in minuscolo. Non esiste un comando `artisan` che elenchi i
componenti: la registrazione avviene a runtime in
`XotBaseServiceProvider::registerBladeComponents()` (riga 121), che ignora
silenziosamente un percorso non valido (righe 126-130) — un componente che non
compare e' quasi sempre un percorso sbagliato, non una cache.

```bash
php artisan view:clear
php artisan optimize:clear
```

### Traduzione mancante, oppure a schermo compare `fix:...`

`TransTrait::transClass()` restituisce `fix:<chiave completa>` quando non trova
niente (`TransTrait.php:93`): la stringa `fix:` sullo schermo dice esattamente
quale chiave manca. Controllare `Modules/UI/lang/{locale}/`, ricordando che per
gli Enum la chiave e' `<modulo>::<classe_snake>.values.<case>.<campo>`.

### Layout non responsive

Verificare il valore di `TableLayoutEnum`: `getTableContentGrid()` restituisce
`null` per `LIST`, e `contentGrid(null)` **disattiva** la griglia. Per avere le
colonne responsive serve `TableLayoutEnum::GRID`.

## Integrazione BMAD

### Kit BMAD owner (canonico)

- Indice BMAD del modulo
- Audit
- Epic e story
- Brainstorming
- Decision log
- Philosophy
- Inventario Livewire
- [Story del modulo](../../stories)

### Workflow consigliati

#### Fase 1 — Analysis

```bash
bmad-domain-research      # Studio design system, componenti
bmad-technical-research   # Valutazione Tailwind, Filament v5
```

#### Fase 2 — Planning

```bash
bmad-create-prd           # PRD design system: tokens, componenti, temi
bmad-create-ux-design     # UX per componenti UI
```

#### Fase 3 — Solutioning

```bash
bmad-create-architecture        # Architettura design system
bmad-create-epics-and-stories   # Epic: componenti, temi, tokens
```

#### Fase 4 — Implementation

```bash
bmad-sprint-planning      # Sprint planning
bmad-dev-story            # Implementazione componenti
bmad-code-review          # Review con focus su accessibilita'
```

### Agenti specializzati

| Agente | Ruolo | Quando usarlo |
|--------|-------|---------------|
| Sally | UX Designer | Design system, componenti |
| Amelia | Developer | Implementazione componenti |
| Quinn | QA | Test di accessibilita' |

## Contributing

### Checklist

- [ ] Il codice passa `vendor/bin/phpstan analyse Modules/UI` (`level: max`)
- [ ] Test aggiunti ed eseguiti con Pest sul modulo
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete e sincronizzate (almeno IT/EN/DE)
- [ ] Componenti testati
- [ ] Responsive design verificato
- [ ] ARIA label presenti

### Convenzioni

- **Nomi dei componenti**: sempre minuscoli, separati da trattini
- **Chiavi di traduzione**: `modulo::component.field.label`
- **Props**: sempre tipizzate
- **Accessibility**: ARIA label sempre
- **Nomi dei file `.md`**: minuscoli, senza date; le date stanno nel frontmatter
  ([convenzione-file-md-rule.md](../../../../../../docs/rules/convenzione-file-md-rule.md))

## Stato qualita'

| Voce | Valore | Fonte |
|------|--------|-------|
| PHPStan | `level: max` configurato per tutti i moduli | `laravel/phpstan.neon:65` |
| Laravel | `^13.0` | `Modules/Xot/composer.json` |
| Filament | `^5.11.2` | `Modules/Xot/composer.json` |
| Componenti Blade | 248 file `.blade.php` sotto `components/` | conteggio su disco |
| Widget Filament | 12 in `app/Filament/Widgets/` | conteggio su disco |
| Locale di traduzione | 11 (+ `it.json`) | `Modules/UI/lang/` |
| Moduli nell'ecosistema | 19, di cui 18 oltre a UI | `laravel/Modules/` |
| Licenza | MIT | `Modules/UI/composer.json` |

> **Verificato contro il codice**: la tabella sostituisce i blocchi "Stato
> Qualita' / Achievements / Statistics" dei due file, che erano ripetuti tre
> volte a testa e si contraddicevano fra "PHPStan Level 9" e "PHPStan level 10"
> nella stessa riga. `phpstan.neon:65` fissa `level: max`, quindi entrambe le
> etichette sono superate: il livello e' quello massimo che la versione
> installata di PHPStan offre, e non va riscritto a mano nei documenti.
> "50+ Blade components" e "20+ widget" erano sottostimati il primo (248) e
> sovrastimati il secondo (12). Le metriche non verificabili dei due file —
> "Component Rendering < 50ms", "Bundle Size < 200KB", "Accessibility Score
> 98/100", "Test Coverage 95%", "Performance Score 97/100" — non sono riportate:
> nessuna misura nel repository le sostiene, e nessuno dei due file citava uno
> strumento che le avesse prodotte. Vanno rimesse solo insieme al comando che le
> genera. Anche la licenza era in contraddizione: il frontmatter del lato
> maiuscolo diceva `Proprietary`, il corpo diceva `MIT`; `composer.json` dice
> MIT.

### CI e semantic versioning

Workflow: `.github/workflows/semantic-versioning.yml`.
Il rispetto della convenzione sui nomi e sul frontmatter dei file `.md` e'
verificato da `.github/workflows/guard.yml` sui soli file aggiunti o modificati
dalla pull request.

## Gap analysis

Cosa mancherebbe al design system, dal piu' al meno urgente:

| Gap | Severita' | Suggerimento |
|-----|-----------|--------------|
| Nessun sistema di componenti React/Vue separato | Alta | Creare `UI/Components` come package JS separato con storybook |
| Manca un tema dark/light mode nativo | Alta | Aggiungere un componente `ThemeSwitch` e la configurazione in `MetatagData` |
| Nessuna component library per il frontend pubblico | Alta | Creare `UI/PublicComponents` con componenti Folio/Volt esportabili |
| Mancano design tokens per tipografia e spacing | Media | Definire `DesignTokens` con scala tipografica e spacing system |
| Nessun sistema di componenti iconografici | Media | Aggiungere `IconRegistry` con SVG sprites |
| Manca documentazione visuale dei componenti | Media | Creare `UI/ComponentCatalogue` con esempi interattivi |
| Nessun sistema di responsive preview | Bassa | Aggiungere un tool di preview per dispositivi |
| Mancano componenti per dashboard avanzate | Bassa | Chart widget avanzati (grafici, mappe, heatmap) |
| Nessun a11y testing automatizzato | Bassa | Aggiungere `pa11y` o `axe-core` nella pipeline CI |

### Roadmap

Temi, in ordine di priorita' e senza date — i due file originali li attribuivano
a "Q1/Q2/Q3 2025", trimestri gia' passati alla data di questa unione:

- **Advanced Components** — componenti interattivi avanzati
- **Theme System** — sistema di temi personalizzabili
- **Animation Library** — libreria di animazioni CSS
- **Component Builder** — builder visuale dei componenti
- **Accessibility Tools** — strumenti di accessibilita'
- **Performance Monitoring** — monitoraggio delle performance dei componenti
- **Advanced Layouts** — layout avanzati e dinamici
- **AI Component Generation** — generazione automatica di componenti
- **Real-time Collaboration** — collaborazione in tempo reale

## Collegamenti

### Documentazione del modulo (esiste)

- Indice docs UI · [00-index](../../00-index.md)
- Architettura · Pattern di architettura
- ADR · Contratti delle Action
- Philosophy · Philosophy e regole dev
- On-Demand Pattern · Performance · Project Structure
- Glossario · Pattern · Troubleshooting
- Conflitti di maiuscole nel modulo
- Bugfix: icone mancanti · Bugfix: action di table layout
- Analisi DRY/KISS · Audit di ridondanza
- Manuale d'uso per attori · [Manuali](../../manuals)
- ECC · [LLM wiki](../../llm-wiki) · [Standard](../../standards)
- Report upgrade Filament 4.x · [Changelog](raccolta-funzionalita.md#changelog-3bd14d0781)

### Moduli collegati

- [Xot](../../../../Xot/docs) — framework core e convenzioni
- [User](../../../../User/docs) — gestione utenti e autenticazione
- [Lang](../../../../Lang/docs) — gestione traduzioni
- [Cms](../../../../Cms/docs) — blocchi e contenuti
- [Media](../../../../Media/docs) — asset e upload

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> minuscolo linkava i moduli come `../Xot/docs/README.md`, il lato maiuscolo come
> `../../../Xot/docs/README.md`. Vince il secondo: da
> `Modules/UI/docs/bmad/`, `../../../` risale a `Modules/`. Il lato maiuscolo
> sbagliava comunque `Performance`, `Progressioni` (`../Performance/docs/`) e
> questi due moduli **non esistono** in questo repository — vengono da un altro
> progetto della stessa famiglia e sono stati rimossi dalla lista.

### Regole di progetto

- [Regole operative](../../../../../../docs/rules)
- [Convenzione dei file markdown](../../../../../../docs/rules/convenzione-file-md-rule.md)
- [Collisioni di maiuscole nei nomi dei file](../../../../../../docs/audits/collisioni-maiuscole-nomi-file.md)
- [AGENTS.md](../../../../../AGENTS.md) — stack con le versioni reali e quick start

### Documenti citati dai file originali che non esistono

Conservati qui perche' il riferimento e' informazione — qualcuno aveva in mente
questi documenti — ma **non linkati**, per non alimentare il 61% di link rotti
della documentazione ([#225](https://github.com/laraxot/base_quaeris_fila5/issues/225)).
Da scrivere o da cancellare dalla lista:

`components.md`, `design-system.md`, `best-practices-3.md`, `blade-components.md`,
`form-components.md`, `table-components.md`, `filament-components-2.md`,
`table-layout-enum-complete-guide.md`, `table-layout-enum-usage.md`,
`filament-fileupload.md`, `filament-best-practices-2.md`,
`theme-translation-sync.md`, `translation_rules.md`,
`opening_hours_translation_improvement.md`, `widgets.md`, `phpstan/README.md`,
`clean-code/README.md`, `ai-methodologies.md`, `qmd-setup.md`,
`bmad/quick-reference.md`, `bmad/setup-guide.md`, `bmad/filament-blueprint.md`,
`bmad/project-context.md`, `bmad-planning.md`, `bmad-brainstorming.md`,
`archive/architecture-rules-2.md`, `archive/navigation-components.md`,
`archive/table_layout_enum_analysis.md`, `archive/never_use_label_rule.md`,
`archive/transclass_rule.md`, `archive/opening_hours_translation_fix.md`,
`wiki/_integration/widgets.md`, `s3test-bugfix-null-errorcode.md`,
`awstest-bugfix-undefined-variable.md`, `s3test-method-duplication-bugfix.md`,
`phpstan-level10-bugfixes-comprehensive.md`,
`../../.cursor/rules/ui-components-rules.mdc`.

Stessa sorte per la sezione "Standard Rules & Workflow", che puntava a tre
documenti di metodologia fuori dal modulo, nessuno dei quali esiste:
`docs/wiki/concepts/bmad-method.md`,
`docs/wiki/concepts/llm-wiki-governance.md` e
`bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering`.
E' lo stesso buco che `CLAUDE.md` documenta per `docs/wiki/rules/`: le regole
vere stanno in [docs/rules/](../../../../../../docs/rules), la wiki `concepts/` non
e' mai stata scritta.

I quattro bugfix `s3test*`/`awstest*` riguardano il modulo `CloudStorage`, non
UI: erano arrivati qui con uno dei merge automatici.

## Support e maintainer

- **Team**: Laraxot Development Team
- **Issue**: [GitHub Issues del progetto](https://github.com/laraxot/base_quaeris_fila5/issues)
- **Repository del modulo**: [laraxot/module_ui_fila5](https://github.com/laraxot/module_ui_fila5)
- **Autore**: Marco Sottana — `marco.sottana@gmail.com` (`Modules/UI/composer.json`)

> **Verificato contro il codice**: i due file indicavano `ui@laraxot.com`,
> `https://github.com/laraxot/ui-module/issues`, `https://docs.laraxot.com/ui` e
> un invito Discord. Nessuno dei quattro corrisponde a qualcosa in questo
> repository: `Modules/UI/composer.json` dichiara
> `homepage: https://github.com/laraxot/module_ui_fila5.git` e un solo autore.
> I recapiti non verificabili sono stati rimossi.


<a id="advanced-form-components-3e3e1561be"></a>

## Componenti Form Avanzati

Fonte `bmad/advanced-form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "Componenti Form Avanzati"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "componenti form avanzati ui"
~~~

</details>

# Componenti Form Avanzati

## 📝 Input Avanzati

### Input con Icona
```html
<div class="input-group">
  <span class="input-group-text">
    <i class="fas fa-user"></i>
  </span>
  <input type="text" class="form-control" placeholder="Username">
</div>
```

### Input con Validazione
```html
<div class="form-group">
  <label for="email">Email</label>
  <input
    type="email"
    id="email"
    type="email"
    id="email"
    class="form-control is-invalid"
    aria-describedby="email-error"
  >
  <div id="email-error" class="invalid-feedback">
    Inserisci un indirizzo email valido
  </div>
</div>
```

### Input con Autocompletamento
```html
<div class="form-group">
  <label for="search">Cerca</label>
  <input
    type="text"
    id="search"
    type="text"
    id="search"
    class="form-control"
    list="suggestions"
    autocomplete="off"
  >
  <datalist id="suggestions">
    <option value="Suggerimento 1">
    <option value="Suggerimento 2">
  </datalist>
</div>
```

## 📅 Selezione Data e Ora

### DatePicker
```html
<div class="form-group">
  <label for="date">Data</label>
  <div class="input-group datepicker">
    <input
      type="text"
      id="date"
      type="text"
      id="date"
      class="form-control"
      data-date-format="dd/mm/yyyy"
    >
    <span class="input-group-text">
      <i class="fas fa-calendar"></i>
    </span>
  </div>
</div>
```

### TimePicker
```html
<div class="form-group">
  <label for="time">Ora</label>
  <div class="input-group timepicker">
    <input
      type="text"
      id="time"
      type="text"
      id="time"
      class="form-control"
      data-time-format="HH:mm"
    >
    <span class="input-group-text">
      <i class="fas fa-clock"></i>
    </span>
  </div>
</div>
```

## 📊 Input Numerici

### Range Slider
```html
<div class="form-group">
  <label for="range">Range</label>
  <input
    type="range"
    id="range"
    type="range"
    id="range"
    class="form-range"
    min="0"
    max="100"
    step="1"
  >
  <div class="range-value">50</div>
</div>
```

### Input con Step
```html
<div class="form-group">
  <label for="quantity">Quantità</label>
  <div class="input-group">
    <button class="btn btn-outline-secondary" type="button">-</button>
    <input
      type="number"
      id="quantity"
      type="number"
      id="quantity"
      class="form-control text-center"
      min="0"
      max="100"
      step="1"
      value="1"
    >
    <button class="btn btn-outline-secondary" type="button">+</button>
  </div>
</div>
```

## 📎 Upload File

### Drag & Drop
```html
<div class="upload-area">
  <input type="file" id="file" class="d-none">
  <label for="file" class="upload-label">
    <i class="fas fa-cloud-upload-alt"></i>
    <span>Trascina i file qui o clicca per selezionare</span>
  </label>
  <div class="upload-preview"></div>
</div>
```

### Preview Immagini
```html
<div class="image-upload">
  <input type="file" id="image" accept="image/*" class="d-none">
  <label for="image" class="image-preview">
    <img src="placeholder.jpg" alt="Preview">
    <div class="image-overlay">
      <i class="fas fa-camera"></i>
      <span>Cambia immagine</span>
    </div>
  </label>
</div>
```

## 🎨 Stili e Comportamenti

### Focus States
```scss
.form-control {
  &:focus {
    border-color: $primary;
    box-shadow: 0 0 0 0.2rem rgba($primary, 0.25);
  }

  &.is-invalid {
    border-color: $danger;


  &.is-invalid {
    border-color: $danger;

    &:focus {
      box-shadow: 0 0 0 0.2rem rgba($danger, 0.25);
    }
  }
}
```

### Animazioni
```scss
.input-group {
  transition: all 0.3s ease;
  &:focus-within {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](./base-components.md)
- [Feedback](./feedback-components.md)
- [Accessibilità](./standards/accessibility.md)
- [Performance](./standards/performance.md)
# Componenti Form Avanzati
## 📝 Input Avanzati
### Input con Icona
```html
<div class="input-group">
  <span class="input-group-text">
    <i class="fas fa-user"></i>
  </span>
  <input type="text" class="form-control" placeholder="Username">
</div>
```
### Input con Validazione
<div class="form-group">
  <label for="email">Email</label>
  <input
    type="email"
    id="email"
    class="form-control is-invalid"
    aria-describedby="email-error"
  >
  <div id="email-error" class="invalid-feedback">
    Inserisci un indirizzo email valido
  </div>
### Input con Autocompletamento
  <label for="search">Cerca</label>
    type="text"
    id="search"
    class="form-control"
    list="suggestions"
    autocomplete="off"
  <datalist id="suggestions">
    <option value="Suggerimento 1">
    <option value="Suggerimento 2">
  </datalist>
## 📅 Selezione Data e Ora
### DatePicker
  <label for="date">Data</label>
  <div class="input-group datepicker">
    <input
      type="text"
      id="date"
      class="form-control"
      data-date-format="dd/mm/yyyy"
    >
    <span class="input-group-text">
      <i class="fas fa-calendar"></i>
    </span>
### TimePicker
  <label for="time">Ora</label>
  <div class="input-group timepicker">
      id="time"
      data-time-format="HH:mm"
      <i class="fas fa-clock"></i>
## 📊 Input Numerici
### Range Slider
  <label for="range">Range</label>
    type="range"
    id="range"
    class="form-range"
    min="0"
    max="100"
    step="1"
  <div class="range-value">50</div>
### Input con Step
  <label for="quantity">Quantità</label>
  <div class="input-group">
    <button class="btn btn-outline-secondary" type="button">-</button>
      type="number"
      id="quantity"
      class="form-control text-center"
      min="0"
      max="100"
      step="1"
      value="1"
    <button class="btn btn-outline-secondary" type="button">+</button>
## 📎 Upload File
### Drag & Drop
<div class="upload-area">
  <input type="file" id="file" class="d-none">
  <label for="file" class="upload-label">
    <i class="fas fa-cloud-upload-alt"></i>
    <span>Trascina i file qui o clicca per selezionare</span>
  </label>
  <div class="upload-preview"></div>
### Preview Immagini
<div class="image-upload">
  <input type="file" id="image" accept="image/*" class="d-none">
  <label for="image" class="image-preview">
    <img src="placeholder.jpg" alt="Preview">
    <div class="image-overlay">
      <i class="fas fa-camera"></i>
      <span>Cambia immagine</span>
    </div>
## 🎨 Stili e Comportamenti
### Focus States
```scss
.form-control {
  &:focus {
    border-color: $primary;
    box-shadow: 0 0 0 0.2rem rgba($primary, 0.25);
  }
  &.is-invalid {
    border-color: $danger;
    &:focus {
      box-shadow: 0 0 0 0.2rem rgba($danger, 0.25);
    }
}
### Animazioni
.input-group {
  transition: all 0.3s ease;
  &:focus-within {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
## 🔗 Collegamenti
- [Componenti Base](./base-components.md)
- [Feedback](./feedback-components.md)
- [Accessibilità](./standards/accessibility.md)

```


<a id="advanced-form-components-e1ddf8f3b3"></a>

## Componenti Form Avanzati

Fonte `bmad/advanced_form_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "Componenti Form Avanzati"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "componenti form avanzati ui"
~~~

</details>

# Componenti Form Avanzati

## 📝 Input Avanzati

### Input con Icona
```html
<div class="input-group">
  <span class="input-group-text">
    <i class="fas fa-user"></i>
  </span>
  <input type="text" class="form-control" placeholder="Username">
</div>
```

### Input con Validazione
```html
<div class="form-group">
  <label for="email">Email</label>
  <input
    type="email"
    id="email"
    class="form-control is-invalid"
    aria-describedby="email-error"
  >
  <div id="email-error" class="invalid-feedback">
    Inserisci un indirizzo email valido
  </div>
</div>
```

### Input con Autocompletamento
```html
<div class="form-group">
  <label for="search">Cerca</label>
  <input
    type="text"
    id="search"
    class="form-control"
    list="suggestions"
    autocomplete="off"
  >
  <datalist id="suggestions">
    <option value="Suggerimento 1">
    <option value="Suggerimento 2">
  </datalist>
</div>
```

## 📅 Selezione Data e Ora

### DatePicker
```html
<div class="form-group">
  <label for="date">Data</label>
  <div class="input-group datepicker">
    <input
      type="text"
      id="date"
      class="form-control"
      data-date-format="dd/mm/yyyy"
    >
    <span class="input-group-text">
      <i class="fas fa-calendar"></i>
    </span>
  </div>
</div>
```

### TimePicker
```html
<div class="form-group">
  <label for="time">Ora</label>
  <div class="input-group timepicker">
    <input
      type="text"
      id="time"
      class="form-control"
      data-time-format="HH:mm"
    >
    <span class="input-group-text">
      <i class="fas fa-clock"></i>
    </span>
  </div>
</div>
```

## 📊 Input Numerici

### Range Slider
```html
<div class="form-group">
  <label for="range">Range</label>
  <input
    type="range"
    id="range"
    class="form-range"
    min="0"
    max="100"
    step="1"
  >
  <div class="range-value">50</div>
</div>
```

### Input con Step
```html
<div class="form-group">
  <label for="quantity">Quantità</label>
  <div class="input-group">
    <button class="btn btn-outline-secondary" type="button">-</button>
    <input
      type="number"
      id="quantity"
      class="form-control text-center"
      min="0"
      max="100"
      step="1"
      value="1"
    >
    <button class="btn btn-outline-secondary" type="button">+</button>
  </div>
</div>
```

## 📎 Upload File

### Drag & Drop
```html
<div class="upload-area">
  <input type="file" id="file" class="d-none">
  <label for="file" class="upload-label">
    <i class="fas fa-cloud-upload-alt"></i>
    <span>Trascina i file qui o clicca per selezionare</span>
  </label>
  <div class="upload-preview"></div>
</div>
```

### Preview Immagini
```html
<div class="image-upload">
  <input type="file" id="image" accept="image/*" class="d-none">
  <label for="image" class="image-preview">
    <img src="placeholder.jpg" alt="Preview">
    <div class="image-overlay">
      <i class="fas fa-camera"></i>
      <span>Cambia immagine</span>
    </div>
  </label>
</div>
```

## 🎨 Stili e Comportamenti

### Focus States
```scss
.form-control {
  &:focus {
    border-color: $primary;
    box-shadow: 0 0 0 0.2rem rgba($primary, 0.25);
  }

  &.is-invalid {
    border-color: $danger;

    &:focus {
      box-shadow: 0 0 0 0.2rem rgba($danger, 0.25);
    }
  }
}
```

### Animazioni
```scss
.input-group {
  transition: all 0.3s ease;

  &:focus-within {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](./base-components.md)
- [Feedback](./feedback-components.md)
- [Accessibilità](./standards/accessibility.md)
- [Performance](./standards/performance.md)


<a id="agent-confidence-discipline-376e6c84d5"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `bmad/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/<nome repository>/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza ui"
status: superseded
superseded_by: ../wiki/agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-9f93f9596f"></a>

## Massima confidenza agente

Fonte `bmad/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
status: superseded
superseded_by: ../wiki/agent-confidence-protocol.md
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-5f7d4837fa"></a>

## agent edit discipline

Fonte `bmad/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline.md
title: "agent edit discipline"
type: note
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "agent edit discipline ui"
status: superseded
superseded_by: ../wiki/agent-edit-discipline.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline.md


<a id="ai-methodologies-106f54876d"></a>

## ai methodologies

Fonte `bmad/ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
title: "ai methodologies"
type: note
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ai methodologies ui"
status: superseded
superseded_by: ../wiki/ai-methodologies.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="module-boundary-b02a929320"></a>

## UI: architettura BMAD

Fonte `bmad/architecture/module-boundary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: architettura BMAD"
type: architecture
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI architettura confini componenti PHP Laravel Filament"
tags: [docs, ui, bmad]
~~~

</details>

# UI: architettura

## Scopo osservato

Componenti UI riutilizzabili e design system. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 121 file.
- Test PHP in `tests/`: 77 file.
- Aree applicative: `Enums`, `Forms`, `Http`, `Filament`, `Services`, `Contracts`, `Models`, `Console`, `Data`, `Actions`, `Traits`, `Providers`, `View`, `Rules`, `Datas`, `Livewire`, `Adapters`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di ogni estensione.

## Decisioni da confermare

1. API pubblica e invarianti.
2. Flussi che richiedono transazioni, autorizzazione e audit.
3. Copertura Pest rappresentativa.
4. Integrazioni esterne obbligatorie od opzionali.

## Gate

PHPStan level max con `laravel/phpstan.neon` immutabile, Pint, Pest nello scope e verifica dei marker di merge. Ogni modifica deve avere lock e story BMAD.


<a id="architecture-93fb08bfac"></a>

## UI: Architettura BMAD

Fonte `bmad/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: Architettura BMAD"
type: architecture
tags: [bmad, ui, architecture, design-system]
created: 2026-09-26
updated: 2026-09-28
qmd: "UI architettura mappa reale modelli colonne form azioni provider"
module: UI
related:
  - ./architecture/module-boundary.md
  - ./brainstorming.md
  - ./README.md
  - ./epics/epic-1-design-system-components.md
status: draft
~~~

</details>

# UI: Architettura

> **SUMMARY**: mappa reale del modulo UI: namespace `Modules\UI`, 4 modelli Eloquent senza Resource CRUD, 15 colonne Tabella, 18 campi Form (+1 in `app/Forms`), 14 blocchi, 11 widget Filament, 6 Action, 3 contratti, servizi con fallback `Null*` per Map/Geocoding, 4 provider. Derivata da `find app -type d` e `ls` sui file, non da supposizioni.

## Shard di architettura

- [architecture/module-boundary.md](raccolta-storie-e-requisiti.md#module-boundary-b02a929320): confini, conteggi, decisioni da confermare, gate

## Namespace e composizione

- Root: `Modules\UI`, alias modulo `ui` (`module.json`).
- Provider dichiarati in `module.json`: `Modules\UI\Providers\UIServiceProvider`, `Modules\UI\Providers\Filament\AdminPanelProvider`.
- Inventario: **121 file PHP in `app/`**, **77 file PHP in `tests/`** (18 in `tests/Feature/`).

## Modelli

`app/Models/`: tutti estendono `Modules\Xot\Models\BaseModel` (i docblock dichiarano esplicitamente l'assenza del modulo FormBuilder).

| Modello | Ruolo | Note |
|---------|-------|------|
| `Category.php` | categorie: `parent_id`, `sort_order`, `is_active`, `slug`, `icon` (tabella `categories`) | factory `Modules\UI\Database\Factories\CategoryFactory`; nessun metodo di relazione, la gerarchia è portata dalla colonna `parent_id` |
| `Collection.php` | contenitori con `name`, `type`, `description` | factory `CollectionFactory` |
| `FieldOption.php` | opzioni dei campi selezione | factory `FieldOptionFactory` |
| `Policies/UiBasePolicy.php` | policy base del modulo | provata da `tests/Fixtures/UiBasePolicyBehaviorConcretePolicy.php` |

Relazioni autoreferenziate: il modello non dichiara metodi `children`/`parent`; l'albero è ricostruito lato UI dai campi `app/Filament/Forms/Components/Children.php` e `ParentSelect.php` sulla colonna `parent_id`.

## Risorse Filament

- `app/Filament/Resources/` contiene **solo** `Pages/BaseListRecords.php`: il modulo non dichiara Resource CRUD proprie.
- `app/Filament/Pages/Dashboard.php`, `app/Filament/Clusters/Test.php`.
- Le Resource di dominio vivono nei moduli consumatori; UI fornisce solo le primitive.

## Primitive UI

### Colonne Tabella (`app/Filament/Tables/Columns/`)

`AddressColumn`, `DummyActionsColumn`, `GroupColumn`, `IconColumn`, `IconStateColumn`, `IconStateGroupColumn`, `IconStateSplitColumn`, `IDColumn`, `OpeningHoursColumn`, `OrderColumn`, `PersonColumn`, `SelectStateColumn`, `SortableIdColumn`, `TimestampColumn`, `TreeColumn`.

### Campi Form

- `app/Filament/Forms/Components/`: `AddressField`, `Children`, `EnumSelect`, `IconPicker`, `InlineDatePicker`, `OpeningHoursField`, `OrderColumn`, `ParentSelect`, `PasswordStrengthField`, `PersonSection`, `RadioBadge`, `RadioCollection`, `RadioIcon`, `RadioImage`, `SelectState`, `TreeField`, `YearSelect`, `Field/QrReader`.
- `app/Forms/Components/RadioCardSelector.php`: selettore a card, fuori dal namespace Filament.
- `app/Filament/Components/SpatieDocumentUpload.php`: upload documenti con Spatie.
- Versioni non attive: `LocationSelector.php.old`, `LocationSelector.php.to_geo`.

### Blocchi e View component

- `app/Filament/Blocks/`: `Category`, `Contact`, `Heading`, `Hero`, `Image`, `ImagesGallery`, `ImageSpatie`, `Navigation`, `Page`, `Paragraph`, `Post`, `Slider`, `Title`, `VideoSpatie`.
- Rendering: `app/View/Components/Render/Block.php` e `Render/Blocks.php`.
- Layout: `BreadLink`, `DarkModeSwitcher`, `Logo`, `Navbar`, `Sidebar`, `Std`, `Svg`, `Page/WithSidebar`, `Blocks/Hero/Simple`.

### Widget Filament (`app/Filament/Widgets/`)

`DarkModeSwitcherWidget`, `GroupWidget`, `HeroWidget`, `OverlookWidget`, `RedirectWidget`, `RowWidget`, `StatWithIconWidget`, `StatsOverviewWidget`, `TestChartWidget`, `TestWidget`, `UserCalendarWidget`. Varianti non attive presenti come file disabilitati: `UserCalendarWidget.php.disabled`, `.disabled2`, `.fila3`.

### Azioni di tabella

`app/Filament/Actions/Header/TableLayoutToggleHeaderAction.php`, `app/Filament/Actions/Table/TableLayoutToggleTableAction.php`, con i trait `Table/TableLayoutTrait.php` e `Table/HasTableLayout.php`.

## Action

| File | Responsabilità |
|------|----------------|
| `app/Actions/Block/GetAllBlocksAction.php` | elenco dei blocchi disponibili |
| `app/Actions/Block/ResolveLocalizedBlockDataAction.php` | dati blocco tradotti |
| `app/Actions/Datetime/GetDaysMappingAction.php` | mapping giorni localizzati |
| `app/Actions/Icon/GetAllIconsAction.php` | catalogo icone |
| `app/Actions/GetUserDataAction.php` | dati utente per la UI |
| `app/Actions/Panel/ApplyCalendarToPanelAction.php` | applica il calendario al pannello (`.disabled` = versione parkata) |

## Contratti, enum, dati, regole

- Contratti: `HasTableLayout` (implementato da `TableLayoutTrait`), `MapServiceContract`, `GeocodingServiceContract`.
- Enum: `CornerPositionEnum`, `FieldTypeEnum`, `TableLayout` (enum string con `EnumTrait`), `TableLayoutEnum` (enum Filament con `HasColor`/`HasIcon`/`HasLabel`).
- Dati: `app/Datas/{SliderData,SliderDataCollection,ThemeMetadataData,UserData}.php` e `app/Data/UserData.php`.
- Regole: `app/Rules/OpeningHoursRule.php` (test `tests/Unit/OpeningHoursRuleTest.php`).

## Servizi e dipendenze

- Nessuna classe applicativa in `app/Services`: gli use case vivono in `app/Actions/`.
- Fallback Map/Geocoding: `app/Adapters/Map/NullMapServiceAdapter.php`, `NullGeocodingServiceAdapter.php`. I docblock li descrivono come *"Fallback quando il modulo Geo non è installato"*.
- Dipendenza da Xot: `XotBaseServiceProvider`, `XotBaseRouteServiceProvider`, `XotBasePanelProvider`, `Xot\Models\BaseModel`, `Xot\Traits\EnumTrait`, `GetModulePathByGeneratorAction` (registrazione Blade component).

## Config, traduzioni, database

- `config/config.php`, `config/laravel-localization.php`, `config/laravellocalization.php` (ultimi due con nome duplicato: rischio di divergenza).
- `resources/lang/it` e `resources/lang/en`: `auth.php`, `blocks.php`, `datepicker.php`, `ui.php`.
- `database/factories/`, `database/migrations/`, `database/seeders/`.

## Test

- `tests/Feature/`: 18 file (colonne, campi, componenti, `UIBusinessLogicTest`, `WidgetBusinessLogicTest`, `DarkModeToggleTest`, `Filament/Widgets/StatsOverviewWidgetTest`).
- `tests/Unit/`: widget (`RowWidgetTest`, `StatWithIconWidgetTest`), enum (`TableLayoutEnumTest`, `UIEnumsCoverageTest`), trait (`Traits/HasTableLayoutPageContractTest`), sicurezza (`Security/BladeXssMitigationsTest`), policy (`UiBasePolicyBehaviorTest`).
- Supporto: `tests/Support/EnsuresUiDatabaseSchema.php` (cfr. story `stories/ensures-ui-database-schema-trait-unused.story.md`).

## Tabella file → responsabilità (sintesi)

| File | Responsabilità |
|------|----------------|
| `app/Providers/UIServiceProvider.php` | bootstrap modulo, registrazione Blade component |
| `app/Providers/Filament/AdminPanelProvider.php` | pannello Filament del modulo |
| `app/Contracts/HasTableLayout.php` | contratto layout tabella |
| `app/Enums/TableLayoutEnum.php` | valori layout supportati da Filament |
| `app/Filament/Tables/Columns/*` | rendering colonne riusabili |
| `app/Filament/Forms/Components/*` | campi form riusabili |
| `app/Filament/Blocks/*` | blocchi di contenuto |
| `app/Services/Map/Null*` e `app/Adapters/Map/Null*` | fallback quando Geo non è installato |
| `app/Models/Category.php` | gerarchia categorie tramite colonna `parent_id` (tabella `categories`) |

## Stato qualità e milestone

- PHPStan: da verificare con `./vendor/bin/phpstan analyse Modules/UI` (non eseguito in questa campagna).
- Pest: da eseguire in ambiente non produzione (host `10.100.200.15` escluso).
- Marker di merge e lock: monitorati dalle story `stories/root-hygiene-conflict-markers.story.md` e `stories/git-status-fleet-merge-markers-ui.story.md`.

## Verifica del 2026-10-14

Confronto di questa mappa con `laravel/Modules/UI`; il testo sopra non e' stato riscritto. Dove diverge, vale questa sezione.

| Affermazione sopra | Stato reale |
|---|---|
| `app/Services/UIService.php`, `ComponentService.php`, `ThemeService.php`, `app/Services/Map/Null*` | residui rimossi; gli use case vivono in Actions e restano gli adapter in `app/Adapters/Map/` |
| `resources/lang/it` e `resources/lang/en` | `resources/lang` non esiste; le traduzioni sono in `lang/` con 11 lingue e `it.json` |
| 15 colonne tabella, 11 widget | 17 colonne (all'elenco mancano `EventColumn` e `OrganizationColumn`), 12 widget (manca `ToastWidget`) |
| 121 file PHP in `app/`, 77 in `tests/` | 123 in `app/`, 81 in `tests/` |
| `LocationSelector.php.old` e `.to_geo` in `Forms/Components` | non ci sono; i file parcheggiati sono `ApplyCalendarToPanelAction.php.disabled`, tre varianti di `UserCalendarWidget.php`, `Http/Kernel.php.no`, `Livewire/Components/Map/InteractiveMap.php.old`, `Traits/TableLayoutTrait.php.bak` |
| PHPStan "non eseguito in questa campagna" | `phpstan analyse Modules/UI` exit 0 il 2026-10-14 |
| Pest "da eseguire in ambiente non produzione" | eseguito con sqlite in memoria: 218 passati, 16 falliti, 1 risky, 109 saltati |

Il frontmatter di questo file ha la chiave `title` ripetuta due volte.


<a id="bmad-dossier-155dd63c2b"></a>

## UI: BMAD dossier

Fonte `bmad/bmad-dossier.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD dossier"
type: bmad-dossier
module: UI
updated: 2026-10-07
tags: [bmad, ui, accessibility, components]
qmd: "UI module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
status: draft
~~~

</details>

# UI: BMAD dossier
## Product brief / PRD
Provide one accessible shared UI vocabulary instead of module-specific forks.
## Architecture / UX / security
UI supplies presentation contracts/options; themes compose them and domain modules retain meaning/validation.
## Epics and stories
Component contract; accessibility states; deprecation/duplication cleanup.
## Gaps / release
Complete inventory, keyboard/focus/contrast states and version/deprecation policy need a verified catalog.


<a id="bmad-planning-355dbd317e"></a>

## BMAD Planning: UI

Fonte `bmad/bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning: UI"
type: bmad-planning
status: active
module: UI
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, ui]
qmd: "bmad planning ui scopo onde filament"
related:
  - ./bmad/brainstorming.md
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.

## Perché questo owner

- **Utenti:** theme author, module developer
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- contratti presentazione/options
- enum/layout condivisi
- a11y primitives

### Out
- business validation
- Design Comuni page ownership

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Eliminare duplicazioni layout/trait | UI |
| 2 | Contratto componenti shared | UI + Sixteen |
| 3 | Gate a11y primitives | UI |

## Filament blueprint

Resource/widget di competenza:

- (nessuna Resource Filament in questo owner)

Dettaglio contratto: [filament-blueprint.md](./bmad/filament-blueprint.md).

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


<a id="module-opportunities-7f8b1a9f86"></a>

## UI: brainstorming BMAD

Fonte `bmad/brainstorming/module-opportunities.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: brainstorming BMAD"
type: brainstorming
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI brainstorming rischi opportunità domande aperte"
tags: [docs, ui, bmad]
~~~

</details>

# UI: brainstorming

## Punto di partenza

Componenti UI riutilizzabili e design system. L'inventario corrente misura 121 file applicativi e 77 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.

## Rischi

- Duplicazione tra moduli o tra Form/Table.
- Contratti impliciti nei modelli Eloquent.
- Drift tra documentazione, codice e story status.
- WIP concorrente e marker di merge che falsano i gate.

## Output atteso

Le risposte devono diventare story BMAD con acceptance criteria misurabili, riferimenti a file reali e gate di verifica.


<a id="brainstorming-7630b6d385"></a>

## UI: Brainstorming

Fonte `bmad/brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
updated: 2026-09-28
status: draft
qmd: "ui   brainstorming ui"
~~~

</details>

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

# UI: Brainstorming
scope: ui-docs
updated: 2026-10-07
---

# UI - Brainstorming

> **SUMMARY**: il file radice era uno stub (`TODO: brainstorming notes`). Qui si raccoglie l'indice degli shard e le decisioni realmente ancorate ai file del modulo: cinque duplicazioni rilevate con `ls`/`grep` (trait layout, enum layout, fallback Map, `UserData`, config localization) e i file parcheggiati che vanno decisi esplicitamente.

## Shard

- [brainstorming/module-opportunities.md](raccolta-storie-e-requisiti.md#module-opportunities-7f8b1a9f86): domande ad alto valore, ipotesi e rischi del modulo

## Decisioni da prendere (evidenza sui file)

### D1: Due implementazioni di `TableLayoutTrait`
- [brainstorming/module-opportunities.md](raccolta-storie-e-requisiti.md#module-opportunities-7f8b1a9f86) - domande ad alto valore, ipotesi e rischi del modulo

## Decisioni da prendere (evidenza sui file)

### D1 - Due implementazioni di `TableLayoutTrait`

`app/Traits/TableLayoutTrait.php` e `app/Filament/Actions/Table/TableLayoutTrait.php` espongono entrambe `getTableLayout()`/`setTableLayout()` da sessione, e il contratto `app/Contracts/HasTableLayout.php` è soddisfatto da entrambe. Accanto al primo esiste `app/Traits/TableLayoutTrait.php.bak`.
**Domanda**: quale dei due è il SSoT e l'altro diventa alias? Test di riferimento: `tests/Unit/Traits/HasTableLayoutPageContractTest.php`, `tests/Unit/Enums/TableLayoutEnumTest.php`.

### D2: Due enum per il layout
### D2 - Due enum per il layout

`app/Enums/TableLayout.php` è un enum string con `EnumTrait`; `app/Enums/TableLayoutEnum.php` è un enum Filament che implementa `HasColor`, `HasIcon`, `HasLabel`. Le traduzioni delle label sono tracciate in [stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md](raccolta-storie-e-requisiti-parte-b.md#story-ui-table-layout-enum-translations-da3676cda3).
**Domanda**: conversione in enum `HasLabel` o fusione in un unico enum?

### D3: Fallback Map/Geocoding duplicati
### D3 - Fallback Map/Geocoding duplicati

`app/Services/Map/NullMapService.php` e `app/Adapters/Map/NullMapServiceAdapter.php` implementano entrambi `MapServiceContract` con lo stesso docblock *"Fallback quando il modulo Geo non è installato"*; stesso per `NullGeocodingService` e `NullGeocodingServiceAdapter`. Accanto, `app/Filament/Forms/Components/LocationSelector.php.old` e `.to_geo` restano come varianti congelate.
**Domanda**: `Services/Map` resta o si cancella a favore di `Adapters/Map`?

### D4: `UserData` in due directory
### D4 - `UserData` in due directory

`app/Data/UserData.php` e `app/Datas/UserData.php` coesistono (la maggior parte dei data object è in `app/Datas/`: `SliderData`, `SliderDataCollection`, `ThemeMetadataData`).
**Domanda**: directory canonica `Datas` e `app/Data` va ridotta o rimossa?

### D5: Config localization duplicato

`config/laravel-localization.php` e `config/laravellocalization.php` differiscono solo per il nome del file. Quale dei due viene letto dal provider va verificato prima di scegliere il SSoT.

### D6: Widget congelati
### D5 - Config localization duplicato

`config/laravel-localization.php` e `config/laravellocalization.php` differiscono solo per il nome del file. Quale dei due viene letto dal provider va verificato prima di scegliere il SSoT.

### D6 - Widget congelati

In `app/Filament/Widgets/` coesistono `UserCalendarWidget.php` attivo e le varianti `.disabled`, `.disabled2`, `.fila3`. `TestWidget.php` e `TestChartWidget.php` restano in produzione accanto a `app/Filament/Clusters/Test.php` e `app/Filament/Pages/Dashboard.php`.
**Domanda**: i file `.disabled` sono backlog o spazzatura? Lo storico della conversione Livewire → Filament è in [livewire-widget-decision-log.md](raccolta-storie-e-requisiti-parte-a.md#livewire-widget-decision-log-ffde0d1b90).

## Ipotesi già registrate nel modulo

- Le Action (`app/Actions/`) sono il punto di orchestrazione: `GetAllBlocksAction`, `ResolveLocalizedBlockDataAction`, `GetAllIconsAction`, `GetDaysMappingAction`, `GetUserDataAction`, `Panel/ApplyCalendarToPanelAction`.
- Le Resource Filament sono adattatori: il modulo non ha Resource CRUD proprie, solo `app/Filament/Resources/Pages/BaseListRecords.php`.
- I test esistenti (77 file) sono evidenza parziale: i nomi `UiGapCloser100Test`, `UiRemainingCoverage100Test`, `UiHighestMissCoverageTest` indicano campionamento guidato dal gap, non copertura esaustiva del design system.

## Prossime mosse

1. Risolvere D1–D5 in [epics/epic-1-design-system-components.md](raccolta-storie-e-requisiti.md#epic-1-design-system-components-de5db45ab3).
2. Aggiornare [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) quando una duplicazione viene sciolta.
3. Portare ogni decisione chiusa nelle story in `stories/`.
# Brainstorming - Modulo UI

## Idee iniziali

- [IDEA 1]
- [IDEA 2]
- [IDEA 3]

## Problemi da risolvere

- [PROBLEMA 1]
- [PROBLEMA 2]

## Soluzioni proposte

- [SOLUZIONE 1]
- [SOLUZIONE 2]

## Domande aperte

- [DOMANDA 1]
- [DOMANDA 2]
1. Risolvere D1-D5 in [epics/epic-1-design-system-components.md](raccolta-storie-e-requisiti.md#epic-1-design-system-components-de5db45ab3).
2. Aggiornare [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) quando una duplicazione viene sciolta.
3. Portare ogni decisione chiusa nelle story in `stories/`.


<a id="completion-dc474e88b9"></a>

## BMAD completion pack: UI

Fonte `bmad/completion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD completion pack: UI"
type: note
status: draft
updated: 2026-10-26
tags: [docs, ui, bmad]
qmd: "bmad completion pack   ui ui"
~~~

</details>

# BMAD completion pack: UI

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: shared UI primitives and accessibility.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.


<a id="coverage-7277d07fef"></a>

## coverage

Fonte `bmad/coverage.md`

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

# Code Coverage: UI

**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
endor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69


  Tests:    76 failed, 1 risky, 39 skipped, 42 passed (90 assertions)
  Duration: 33.74s


```


<a id="decision-log-844831935a"></a>

## Decision Log - Modulo UI

Fonte `bmad/decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "Decision Log - Modulo UI"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "decision log - modulo ui ui"
~~~

</details>

# Decision Log - Modulo UI

## Formato

- **Data:** YYYY-MM-DD
- **Decisione:** Breve descrizione della decisione presa
- **Stato:** PROPOSTA, APPROVATA, RIFIUTATA, OBSOLETA
- **Impatto:** Alto/Medio/Basso
- **Alternatives considerate:** Elenco delle alternative valutate
- **Conseguenze:** Implicazioni della decisione

## Registro delle decisioni

### 2026-09-29
**Decisione:** [Esempio: Utilizzare Filament Widget invece di Livewire per i componenti di UI]
**Stato:** APPROVATA
**Impatto:** Alto
**Alternatives considerate:**
- Mantenere Livewire
- Utilizzare componenti Blade tradizionali
**Conseguenze:**
- Migliore integrazione con Filament
- Riduzione della complessità del codice
- Necessità di migrare componenti esistenti

### 2026-09-30
**Decisione:** [Esempio: Adottare la convenzione "una chiave per riga" per gli array PHP]
**Stato:** APPROVATA
**Impatto:** Medio
**Alternatives considerate:**
- Array inline
- Array multi-linea senza convenzione fissa
**Conseguenze:**
- Migliore leggibilità e gestione dei conflitti in git
- Necessità di refactor esistente


<a id="epic-1-design-system-components-de5db45ab3"></a>

## Epic 1 - Consolidamento primitive Form/Table del modulo UI

Fonte `bmad/epics/epic-1-design-system-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epic 1 - Consolidamento primitive Form/Table del modulo UI"
type: epic
tags: [bmad, ui, epic, design-system, form, table]
created: 2026-09-28
updated: 2026-10-07
qmd: "UI epic consolidamento componenti form table layout trait enum duplicazioni"
module: UI
status: proposed
related:
  - ./module-roadmap.md
  - ../architecture.md
  - ../brainstorming.md
  - ../../../Xot/docs/bmad-method.md
~~~

</details>

# Epic 1: Consolidamento primitive Form/Table
  - ../../../../Xot/docs/bmad-method.md
---

# Epic 1 - Consolidamento primitive Form/Table

> **SUMMARY**: epic che porta le primitive del design system UI a una sola sorgente per layout tabella, enum layout, fallback Map/Geocoding e data object, e allinea la copertura Pest. Scope limitato a `app/Traits`, `app/Filament/Actions/Table`, `app/Enums`, `app/Services/Map`, `app/Adapters/Map`, `app/Data`, `app/Datas`, `config/`.

## Numero e nome

Epic 1: "UI primitives: un SSoT per layout, enum, fallback e data".

## Perché ora

Le duplicazioni rilevate in [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) sono tutte all'interno del modulo e hanno effetti osservabili: due trait con gli stessi metodi, due enum con scopi diversi, due fallback Map identici, due `UserData`, due config localization. Ogni consumatore deve indovin quale sia quella giusta.

## Scope

### Schema.org semantic primitives

UI now provides `OrganizationSection` and `OrganizationColumn` as a paired
Form/Table primitive for the common `schema.org/Organization` properties.
The pair follows the existing `PersonSection`/`PersonColumn` convention:
custom fields remain supported and no domain model is introduced.

`EventSection` and `EventColumn` extend the same minimal Form/Table pattern to
the common `schema.org/Event` fields. Event location, organizer and performer
are intentionally scalar fields: UI does not impose domain relationships.

**In scope**

- `app/Traits/TableLayoutTrait.php` (e `.bak`), `app/Filament/Actions/Table/TableLayoutTrait.php`, `app/Filament/Actions/Table/HasTableLayout.php`, `app/Contracts/HasTableLayout.php`.
- `app/Enums/TableLayout.php`, `app/Enums/TableLayoutEnum.php` e relative chiavi di traduzione in `resources/lang/{it,en}`.
Epic 1 - "UI primitives: un SSoT per layout, enum, fallback e data".

## Perché ora

Le duplicazioni rilevate in [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) sono tutte all'interno del modulo e hanno effetti osservabili: due trait con gli stessi metodi, due enum con scopi diversi, due fallback Map identici, due `UserData`, due config localization. Ogni consumatore deve indovinare quale sia quella giusta.

## Scope

### Primitive semantiche schema.org (stato attuale)

Il modulo UI fornisce `OrganizationSection` e `OrganizationColumn` come coppia Form/Table per le proprietà comuni di `schema.org/Organization`. La coppia segue la convenzione esistente di `PersonSection`/`PersonColumn`: i campi personalizzati restano supportati e non viene introdotto alcun modello di dominio.

`EventSection` e `EventColumn` estendono lo stesso schema minimo Form/Table ai campi comuni di `schema.org/Event`. Luogo, organizzatore ed esecutore dell'evento sono volutamente campi scalari: UI non impone relazioni di dominio.

File (verificati il 2026-10-07): `app/Filament/Forms/Components/{Person,Organization,Event}Section.php` e `app/Filament/Tables/Columns/{Person,Organization,Event}Column.php`. Queste primitive sono già consolidate e fuori dal perimetro di deduplicazione sotto, ma sono il riferimento per la Parità Form/Table (AC 6).

**In scope**

- `app/Traits/TableLayoutTrait.php` (e `.bak`), `app/Filament/Actions/Table/TableLayoutTrait.php`, `app/Filament/Actions/Table/HasTableLayout.php`, `app/Contracts/HasTableLayout.php`.
- `app/Enums/TableLayout.php`, `app/Enums/TableLayoutEnum.php` e relative chiavi di traduzione in `lang/{it,en}`.
- `app/Services/Map/Null*` e `app/Adapters/Map/Null*Adapter`, `app/Contracts/MapServiceContract.php`, `app/Contracts/GeocodingServiceContract.php`.
- `app/Data/UserData.php` e `app/Datas/UserData.php`.
- `config/laravel-localization.php`, `config/laravellocalization.php`.
- Test in `tests/Unit/Traits`, `tests/Unit/Enums`, `tests/Unit/UiFilamentSchemaCoverageTest.php`, `tests/Feature/OrderColumnTest.php`.

**Fuori scope**

- Blocchi Blade (`app/Filament/Blocks/`) e View component: nessuna duplicazione rilevata.
- Widget Filament attivi: la conversione Livewire è già tracciata nei documenti `livewire-widget-*.md`.
- Moduli consumatori: nessuna modifica fuori `Modules/UI`.

## Acceptance Criteria

1. **Un solo trait di layout**: `HasTableLayout::getTableLayout()`/`setTableLayout()` è implementato da un unico file; il file `.bak` non è più nel sorgente attivo e il secondo trait è alias o rimosso, senza cambi di comportamento.
2. **Un solo enum per il layout**: i consumer di `TableLayout` e `TableLayoutEnum` sono elencati con `grep` e migrati all'unico enum rimasto; le label passano da `resources/lang/{it,en}` senza stringhe hardcoded.
3. **Un solo fallback Map/Geocoding**: `Services/Map` o `Adapters/Map` è dichiarato SSoT; l'altra coppia è rimossa e i binding del provider puntano all'unico set.
4. **Un solo `UserData`**: `app/Data` o `app/Datas` è la directory canonica; il riferimento duplicato è rimosso e i test `tests/Unit/Datas/UIDatasCoverageTest.php` restano verdi.
5. **Un solo config localization**: il file effettivamente letto dal provider è identificato con `grep` su `UIServiceProvider.php`; l'altro è rimosso o documentato come alias.
6. **Parità Form/Table**: ogni colonna in `app/Filament/Tables/Columns/` che ha un campo Form gemello mantiene comportamento coerente: coperto da test Pest, non da ispezione manuale.
7. **Qualità**: `./vendor/bin/pint` pulito e `./vendor/bin/pest --filter` sui test toccati verde in ambiente non produzione (host `10.100.200.15` escluso).
8. **Documentazione allineata**: [../architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) e [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) aggiornati con la scelta presa per D1–D5, e AC chiuse riportate in `docs/sprint-status.yaml`.
2. **Un solo enum per il layout**: i consumer di `TableLayout` e `TableLayoutEnum` sono elencati con `grep` e migrati all'unico enum rimasto; le label passano da `lang/{it,en}` senza stringhe hardcoded.
3. **Un solo fallback Map/Geocoding**: `Services/Map` o `Adapters/Map` è dichiarato SSoT; l'altra coppia è rimossa e i binding del provider puntano all'unico set.
4. **Un solo `UserData`**: `app/Data` o `app/Datas` è la directory canonica; il riferimento duplicato è rimosso e i test `tests/Unit/Datas/UIDatasCoverageTest.php` restano verdi.
5. **Un solo config localization**: il file effettivamente letto dal provider è identificato con `grep` su `UIServiceProvider.php`; l'altro è rimosso o documentato come alias.
6. **Parità Form/Table**: ogni colonna in `app/Filament/Tables/Columns/` che ha un campo Form gemello mantiene comportamento coerente - coperto da test Pest, non da ispezione manuale.
7. **Qualità**: `./vendor/bin/pint` pulito e `./vendor/bin/pest --filter` sui test toccati verde in ambiente non produzione (host `10.100.200.15` escluso).
8. **Documentazione allineata**: [../architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) e [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) aggiornati con la scelta presa per D1-D5, e AC chiuse riportate in `docs/sprint-status.yaml` del repository radice (il modulo UI non ne ha uno proprio).

## Rischi

- Rimuovere un trait può rompere classi che lo `use` fuori dal modulo: mitigazione = `grep` completo prima della rimozione.
- Le label degli enum hanno consumatori in altri moduli: mitigazione = stessa scansione.
- File `.old`, `.disabled*`, `.bak` possono essere l'unico riferimento a una variante attesa da un test.

## Tracciabilità

- Epica di roadmap: [module-roadmap.md](raccolta-storie-e-requisiti.md#module-roadmap-2025dc0a4b), sezione "Epic A: Contratto e architettura" e "Epic B: Qualità verificabile".
- Metodo: [bmad-method.md](../../../Xot/docs/bmad-method.md).
- Epica di roadmap: [module-roadmap.md](raccolta-storie-e-requisiti.md#module-roadmap-2025dc0a4b), sezione "Epic A - Contratto e architettura" e "Epic B - Qualità verificabile".
- Metodo: [bmad-method.md](../../../../Xot/docs/bmad-method.md).
- Stato di avanzamento: da riportare nelle story in `../stories/` (non create in questa campagna).


<a id="module-roadmap-2025dc0a4b"></a>

## UI: epic roadmap BMAD

Fonte `bmad/epics/module-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: epic roadmap BMAD"
type: epic
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI epic roadmap qualità architettura test documentazione"
tags: [docs, ui, bmad]
~~~

</details>

# UI: epic roadmap

## Epic A: Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B: Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C: UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D: Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done

- acceptance criteria verificabili;
- lock rispettati;
- PHPStan/Pest/gate applicabili eseguiti;
- documentazione del modulo aggiornata;
- esito reale riportato in `docs/sprint-status.yaml`.


<a id="epics-b7fd8ae987"></a>

## Epics e User Stories - Modulo UI

Fonte `bmad/epics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "Epics e User Stories - Modulo UI"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "epics e user stories - modulo ui ui"
~~~

</details>

# Epics e User Stories - Modulo UI

## Epics

### Epic 1: [Nome Epic]
**Descrizione:** [Descrizione epic]
**Storia utente associate:**
- US-1: [Descrizione storia]
- US-2: [Descrizione storia]

### Epic 2: [Nome Epic]
**Descrizione:** [Descrizione epic]
**Storia utente associate:**
- US-3: [Descrizione storia]
- US-4: [Descrizione storia]

## User Stories dettagliate

### US-1: [Titolo storia]
**Come** [tipo di utente]
**Voglio** [azione da eseguire]
**Per** [beneficio ottenuto]

**Criteri di accettazione:**
- [ ] Criterio 1
- [ ] Criterio 2
- [ ] Criterio 3

**Task:**
- [ ] Task 1
- [ ] Task 2

### US-2: [Titolo storia]
**Come** [tipo di utente]
**Voglio** [azione da eseguire]
**Per** [beneficio ottenuto]

**Criteri di accettazione:**
- [ ] Criterio 1
- [ ] Criterio 2
- [ ] Criterio 3

**Task:**
- [ ] Task 1
- [ ] Task 2


<a id="livewire-inventory-2296922195"></a>

## Inventario UI: Livewire HTTP → Filament widget

Fonte `bmad/livewire-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Inventario UI: Livewire HTTP → Filament widget"
type: inventory
module: UI
status: implemented
related:
  - ./livewire-widget-prd.md
  - ./livewire-widget-architecture.md
  - ./livewire-widget-tech-spec.md
  - ./livewire-widget-epics.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-product-brief.md
  - ./livewire-widget-conversion.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
  - ../../../User/docs/bmad/livewire-inventory.md
  - ../stories/12.1.retire-ui-http-livewire.story.md
  - ../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md
  - ../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md
updated: 2026-10-20
tags: [docs, ui, bmad]
qmd: "inventario ui: livewire http → filament widget ui"
~~~

</details>

# Inventario UI: Livewire HTTP → Filament widget

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Allineamento fleet **W0 ✓** (2026-10-20): [inventario Xot](../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md) · [fleet story](../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md): panel-first **REUSE**, niente HTTP orfani per il chrome tema. Gli altri documenti in `docs/bmad/` che trattano lo stesso argomento vanno letti come satelliti di questo, non come fonti alternative (vedi la sezione "Correzione" più sotto).

## Metodo

Dopo il ritiro 12.1, `app/Http/Livewire` contiene solo `Toast.php`; esiste però anche una classe Livewire **fuori** dal percorso `Http/`, sotto `app/Livewire/Components/Map/`:

```bash
find laravel/Modules/UI/app/Http/Livewire -name '*.php'
# Modules/UI/app/Http/Livewire/Toast.php
find laravel/Modules/UI/app/Livewire -name '*.php'
# Modules/UI/app/Livewire/Components/Map/InteractiveMap.php (+ .old)
grep -rn "InteractiveMap\|interactive-map" --include="*.php" --include="*.blade.php" .
```

Per ciascuna sono stati verificati, sul codice e non a memoria: il contenuto integrale della classe, il montaggio (alias `@livewire('...')`, tag `<livewire:.../>` o `Livewire::component()`), l'eventuale hook nel panel provider Filament del modulo, e l'esistenza di un gemello sotto `app/Filament/Widgets`.

```bash
cat laravel/Modules/UI/app/Providers/Filament/AdminPanelProvider.php
grep -rn "registerRenderHook\|RenderHook" laravel/Modules/UI/app
grep -rn "<livewire:toast\|<livewire:dark-mode\|@livewire('toast'\|@livewire('dark-mode" laravel --include="*.blade.php"
grep -rln "DarkModeSwitcherWidget" laravel --include="*.php" --include="*.blade.php"
```

Risultato: `Modules/UI/app/Providers/Filament/AdminPanelProvider.php` (righe 12-41) non registra nessun `registerRenderHook`; si limita a `return parent::panel($panel);` alla riga 19, col resto del metodo commentato. Il modulo UI **non ha alcun hook di chrome Filament attivo**: questo esclude a priori il Cluster A (nessuna classe montata via render hook nel panel provider).

## Le classi

### `Http\Livewire\Toast` (`Modules/UI/app/Http/Livewire/Toast.php`, 25 righe, letta per intero)

Componente minimo: nessuna property, nessun metodo di business, `render()` (righe 16-24) ritorna `view('ui::livewire.toast')` senza parametri utili. La sua vista dedicata è `Modules/UI/resources/views/livewire/toast.blade.php` (50 byte).

Il montaggio reale non è un hook di panel, ma un tag Blade diretto: `Modules/UI/resources/views/components/layouts/main.blade.php:28` contiene `<livewire:toast />`, dentro il `<body>` del layout HTML di base del modulo. Questo layout è la radice di tutta la catena dei layout front‑office di UI: `Modules/UI/resources/views/components/layouts/guest.blade.php:6`, `marketing.blade.php:6`, `auth-split.blade.php:6` e `app.blade.php:6` avvolgono tutti `<x-layouts.main>`, che Laravel risolve proprio su `Modules/UI/resources/views/components/layouts/main.blade.php`. La stessa risoluzione è condivisa fuori modulo: le pagine Folio di `Themes/Zero/resources/views/pages/home.blade.php:1` e `auth/login.blade.php:1`, e le pagine auth del modulo User (`Modules/User/resources/views/pages/auth/verify.blade.php:35`, `password/reset.blade.php:38`, `password/[token].blade.php:55`, `password/confirm.blade.php:29`) aprono tutte con `<x-layouts.main>`.

Secondo punto di montaggio verificato: `Modules/User/resources/views/components/layouts/main.blade.php:49` ha anch'esso `<livewire:toast />` (accanto a `@livewire('notifications')`, riga 50): l'alias `toast` risolve su `Modules\UI\Http\Livewire\Toast`, unica classe con quel nome registrata in tutto il repo (`Modules/UI/app/Http/Livewire/_components.json`).

In altre parole: `Toast` non è affatto orfano. È il contenitore delle notifiche toast lato front‑office, montato una volta sola nel layout HTML radice e quindi presente, per costruzione, su ogni pagina pubblica che usa i layout del modulo UI. Non è un caso isolato dimenticato: è infrastruttura di layout.

Il meccanismo che rende disponibile il tag `<livewire:toast />` senza una registrazione manuale per-modulo è `Modules/Xot/app/Actions/Livewire/RegisterLivewireComponentsAction.php:20` (`Livewire::component($comp->name, $comp->ns)`), che scopre e registra automaticamente ogni classe sotto `Http/Livewire` di ciascun modulo. La cache `_components.json` dopo 12.1 contiene solo `toast`.

### `Http\Livewire\DarkModeSwitcher`: **ritirato** (story 12.1)

Classe e vista rimosse: `app/Http/Livewire/DarkModeSwitcher.php` e `resources/views/livewire/dark-mode/switcher.blade.php`. La cache `app/Http/Livewire/_components.json` elenca solo `toast`. Il namespace originale era `Modules\Ui\Http\Livewire` (i minuscola): grep repo-wide su quel FQCN deve restare a zero.

**Il gemello esiste già ed è funzionalmente equivalente**, non va scritto da zero:

- `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php` (namespace `Modules\UI\Filament\Widgets`, riga 5) estende `XotBaseSchemaWidget` (riga 12). Riproduce la stessa logica: `mount()` righe 20-23 legge lo stesso cookie `dark_mode`; `toggleDarkMode()` righe 25-34 la stessa inversione più `Cookie::queue()` (riga 30) e lo stesso evento `darkModeUpdated` (riga 33); `canView()` righe 49-52 la rende disattivabile via `config('ui.dark_mode_switcher.enabled', true)`: chiave che oggi non è definita in nessun file sotto `Modules/UI/config/`, quindi il widget è sempre visibile per default finché nessuno aggiunge quella config.
- `Modules/UI/app/View/Components/DarkModeSwitcher.php` (letta per intero) è un componente Blade che avvolge esplicitamente il widget: il docblock alla riga 14 lo dichiara ("Wrappa il DarkModeSwitcherWidget per l'uso nei temi tramite sintassi Blade"), il costruttore istanzia `new DarkModeSwitcherWidget()` (righe 28-29, con una duplicazione dell'istanziazione che è probabilmente un refuso ma non tocca la classificazione), e `render()` (righe 35-46) verifica `DarkModeSwitcherWidget::canView()` (riga 38) prima di restituire la vista condivisa `ui::filament.widgets.dark-mode-switcher` (riga 45).

**Nessuno dei due gemelli è oggi effettivamente montato**: nessun `<livewire:dark-mode` nel repo, `DarkModeSwitcherWidget::class` non compare in nessun `getWidgets()`/`getHeaderWidgets()`, nessun `<x-dark-mode-switcher` nei template. Il test `UiGapCloser100Test` ora istanzia `DarkModeSwitcherWidget` (`mount`/`toggleDarkMode`/`render`); `Toast` resta invariato. Collegare il widget a un punto di montaggio reale resta fuori da 12.1.

### `Livewire\Components\Map\InteractiveMap` (`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php`, 380 righe, letta per intero)

Terza classe Livewire del modulo, ma **fuori da `Http/Livewire`**: namespace `Modules\UI\Livewire\Components\Map` (riga 5), `final class` (riga 20). È un componente di contenuto completo: mappa interattiva con marker, filtri, ricerca indirizzi, export csv/geojson/kml: non chrome.

Verifica di registrazione e montaggio, tutti i canali a zero:

- **Non auto-registrata**: `RegisterLivewireComponentsAction` scansiona solo `$module_dir/../Http/Livewire` (`Modules/Xot/app/Providers/XotBaseServiceProvider.php:143-144` → `RegisterLivewireComponentsAction.php:17`). `app/Livewire/` non è coperto e non ha un proprio `_components.json`.
- **Nessuna registrazione manuale**: zero `Livewire::component(...)` attivi in tutto il repo fuori dall'action di discovery.
- **Zero chiamanti**: `grep -rn "InteractiveMap\|interactive-map" --include="*.php" --include="*.blade.php" .` trova solo la classe stessa, la sua vista e l'artefatto IDE `.phpstorm.meta.php`. Nessun `<livewire:...>`, `@livewire(...)`, rotta o pagina Folio la raggiunge.
- **Vista esistente**: `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php` (454 righe): a differenza di Media `Clip`, qui la vista c'è; manca il montaggio, non la vista.
- **Dipendenze assenti**: importa `Modules\Geo\Services\GeocodingService` e `MapService` (righe 9-10, usati a righe 140, 169, 201, 249), ma `Modules/Geo/app` non ha alcuna directory `Services`: ogni `app(MapService::class)` è marcato `@phpstan-ignore-next-line class.notFound`. Se montata, `loadMarkers()` (righe 134-152) cadrebbe nel `catch` a runtime. La violazione di confine Geo è già documentata in `../stories/7.15-interactivemap-geo-boundary-violation.story.md`.
- **Artefatto `.old`**: `InteractiveMap.php.old` (382 righe, diverso dal `.php`) convive nella stessa cartella: ulteriore segno di codice sperimentale non consolidato.

È quindi un componente **non registrato e non montato**: orfano puro, stesso caso di Media `Clip`: con la complicazione ulteriore delle dipendenze mancanti.

## Classificazione

### Cluster A: montato via render hook nel chrome Filament

Nessuna classe. `Modules/UI/app/Providers/Filament/AdminPanelProvider.php` non registra alcun `registerRenderHook` (vedi Metodo, sopra); non c'è quindi nessun candidato reale a un nuovo `XotBaseWidget` per aggancio a un hook di panel.

### Cluster B: gemello Filament già esistente, si ritira solo l'HTTP orfano

| Classe | Gemello | Evidenza |
|---|---|---|
| `Http\Livewire\DarkModeSwitcher` | `Filament\Widgets\DarkModeSwitcherWidget` + `View\Components\DarkModeSwitcher` | **Ritirato** (12.1): PHP + vista HTTP cancellati; gemelli Filament/Blade invariati; test puntato al widget |

La storia collegata è `12.1.retire-ui-http-livewire.story.md` (implementata): HTTP ritirato, test sul widget, gemelli non toccati.

### Cluster C: componente strutturale, non candidato widget

| Classe | Perché è esclusa | Evidenza |
|---|---|---|
| `Http\Livewire\Toast` (`Modules/UI/app/Http/Livewire/Toast.php`) | Non è chrome di un panel Filament: è montata con `<livewire:toast />` dentro il layout HTML di base del front‑office (`Modules/UI/resources/views/components/layouts/main.blade.php:28`), ereditato da tutti i layout e da pagine Folio/altri moduli, e nel layout `main` del modulo User (`Modules/User/resources/views/components/layouts/main.blade.php:49`). Nessun panel provider la registra come hook, nessun widget la sostituisce | `main.blade.php:28`; catena `guest.blade.php:6`, `marketing.blade.php:6`, `auth-split.blade.php:6`, `app.blade.php:6`; `Themes/Zero/.../home.blade.php:1`, `.../auth/login.blade.php:1`; `Modules/User/resources/views/pages/auth/*.blade.php`; `Modules/User/.../layouts/main.blade.php:49` |
| `Livewire\Components\Map\InteractiveMap` (`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php`) | Componente di contenuto (mappa full-feature con filtri/export/geocoding), non chrome di panel: e in più **non registrato** (fuori da `Http/Livewire`, nessun `Livewire::component`) e **non montato** (zero hit repo-wide). Dipendenze `Modules\Geo\Services\*` assenti: cadrebbe a runtime. Orfano puro, stesso caso di Media `Clip` | `XotBaseServiceProvider.php:143-144`; `RegisterLivewireComponentsAction.php:17`; grep `InteractiveMap` → solo self+vista+meta; `Modules/Geo/app` senza `Services/`; story 7.15 |

Ritirare `Toast` in questa campagna sarebbe un errore: toglierebbe il contenitore delle notifiche a tutte le pagine pubbliche che passano dai layout di UI. Non è nemmeno un candidato a `XotBaseWidget`, perché i widget Filament vivono dentro un panel, mentre questo componente serve il front‑office indipendentemente da Filament. Nessuna azione richiesta oltre a questa nota.

## Correzione rispetto ai documenti precedenti del modulo

Prima di scrivere, questo file (nella sua versione precedente) e diversi satelliti nella stessa cartella affermavano che `Toast` fosse orfano o "senza chiamanti", proponendo di cancellarlo insieme a `DarkModeSwitcher`. Il grep usato in quei documenti (`grep 'ui::livewire.toast'` in `livewire-widget-tech-spec.md`) verificava solo il nome della vista, non il tag di montaggio `<livewire:toast` nei layout: per questo l'uso reale in `main.blade.php:28` era sfuggito. Sono stati corretti in questa sessione, riportando il riferimento a questo file come SSoT invece di ripetere l'affermazione errata:

- `livewire-widget-architecture.md`: la riga `Toast HTTP → delete (orfano)` era falsa; corretta.
- `livewire-widget-tech-spec.md`: la condizione "se solo self, delete" non si verifica: esiste un chiamante reale; corretta.
- `livewire-widget-epics.md`: la riga dell'epic 12.1 citava "Toast orfano"; corretta.
- `livewire-widget-product-brief.md`: "Toast orfano escono" e la metrica "`app/Http/Livewire` vuoto" erano sbagliate (il file resta, la directory non sarà vuota); corretta.
- `livewire-widget-decision-log.md`: aggiunta una voce che registra la correzione con data.
- `../stories/12.1.retire-ui-http-livewire.story.md`: titolo e Acceptance Criteria includevano il ritiro di `Toast`; corretti per limitare lo scope a `DarkModeSwitcher`.

`livewire-widget-conversion.md` (rinominato da `LIVEWIRE-WIDGET-CONVERSION.md` da una sessione concorrente su questo stesso modulo) era già marcato `status: superseded-stale` con puntatore a questo file: non necessita ulteriori modifiche, ma la sua diagnosi di fondo (niente `ThemeToggleWidget`/`ToastNotificationWidget` nuovi, perché un gemello Filament di `DarkModeSwitcher` esiste già) resta corretta e concorde con quanto verificato qui.

`livewire-widget-prd.md` (FR-UI-002: "HTTP Toast assente se nessun chiamante") non necessita correzioni: è formulato come condizione, e la condizione ("nessun chiamante") qui risulta verificata come falsa, quindi il requisito semplicemente non si applica: non prescrive comunque il ritiro.

## Riepilogo

- 1 classe Livewire HTTP rimasta: `Toast` (Cluster C, chrome front-office, non ritirare: montata in `UI main.blade.php:28` e `User main.blade.php:49`).
- 1 classe Livewire fuori da `Http/` non registrata né montata: `InteractiveMap` (Cluster C / orfano puro; dipendenze `Geo\Services\*` assenti; esclusa, eventuale rimozione in story di pulizia separata).
- Cluster A: 0. Cluster B: `DarkModeSwitcher` HTTP **ritirato** (12.1); gemello `DarkModeSwitcherWidget` invariato.
- `UI/resources/views/filament/widgets/{group,row,test-widget}` montano già FQCN via `$widget['class']`: corretti, non toccare.
