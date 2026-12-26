---
title: "UI · Storie e requisiti parte b"
type: reference
qmd: "UI Storie e requisiti parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Storie e requisiti parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)](#group-column-type-enum-getlabel-fix-story-ae98a0c6d7) · `bmad/stories/group-column-type-enum-getlabel-fix.story.md`
- [UI: baseline BMAD e analisi completa](#module-bmad-audit-story-8ee01854da) · `bmad/stories/module-bmad-audit.story.md`
- [Story: componenti riutilizzabili schema.org](#schema-org-reusable-components-story-fd8a742679) · `bmad/stories/schema-org-reusable-components.story.md`
- [SettingPage di UI con campo reale](#setting-page-campi-reali-story-47a083e70a) · `bmad/stories/setting-page-campi-reali.story.md`
- [SettingPage di UI, pagina impostazioni senza campi](#setting-page-story-cf24d2eade) · `bmad/stories/setting-page.story.md`
- [UI: Allineare le traduzioni italiane di TableLayoutEnum](#story-ui-table-layout-enum-translations-da3676cda3) · `bmad/stories/story-ui-table-layout-enum-translations.md`
- [UI guest header e layout pubblico](#ui-guest-header-ux-layout-pubblico-story-438cf464f5) · `bmad/stories/ui-guest-header-ux-layout-pubblico.story.md`
- [UI guest header e layout pubblico](#ui-guest-header-ux-story-c6d5761e3a) · `bmad/stories/ui-guest-header-ux.story.md`
- [BMAD Brainstorming: UI](#bmad-brainstorming-e796c49dcf) · `bmad-brainstorming.md`
- [UI Module: BMAD Stories & Remaining Work](#bmad-remaining-work-1595bb0913) · `bmad-remaining-work.md`
- [UI: completion backlog](#completion-backlog-ccc3d56ca6) · `completion-backlog.md`
- [bottlenecks](#bottlenecks-0b945821e2) · `development/roadmap/bottlenecks.md`
- [component system](#component-system-3997c8517a) · `development/roadmap/component-system.md`
- [form component](#form-component-d003cd3cf4) · `development/roadmap/form-component.md`
- [form components](#form-components-72d55ab365) · `development/roadmap/form-components.md`
- [theme system](#theme-system-dd8dfef7ab) · `development/roadmap/theme-system.md`
- [roadmap](#roadmap-9733d1b51b) · `development/roadmap.md`

<a id="group-column-type-enum-getlabel-fix-story-ae98a0c6d7"></a>

## Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)

Fonte `bmad/stories/group-column-type-enum-getlabel-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 2.0-group-column-type-enum-getlabel-fix
title: Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-15
updated: 2026-10-15
owner: kilo
tags: [ui, tests, enum, getLabel, phpstan]
qmd: "story: fix UiGroupColumnTypeEnum fixture for UI tests"
~~~

</details>

## Context

The UI tests for GroupColumn rely on a fixture enum `UiGroupColumnTypeEnum` located in `Modules\UI\Tests\Fixtures`. The fixture was missing a proper `getLabel()` method that returns a human-readable label instead of the raw enum value.

## Errors to Fix

- The fixture `UiGroupColumnTypeEnum` defined a case `Dip = 'Dip'` with `getLabel()` returning `$this->value` ('Dip'), but the test expected the label `'Dipendente'`.
- This mismatch caused the test to fail when verifying that the enum label is correctly rendered in the UI.

## Acceptance Criteria

- [ ] Fixture `UiGroupColumnTypeEnum` exists in `laravel/Modules/UI/tests/Fixtures/UiGroupColumnTypeEnum.php`.
- [ ] The enum has a `getLabel()` method that returns `'Dipendente'` for the `Dip` case.
- [ ] All related UI tests pass, including the test that checks the label rendering.
- [ ] PHPStan analysis on the UI module passes with 0 errors.
- [ ] Documentation is updated in `Modules/UI/docs/` (if applicable).

## Implementation Notes

- Updated the fixture enum to map the `Dip` case to the translated label `'Dipendente'`.
- The real enum in `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php` already had a correct `getLabel()` method for its cases (TEXT, NUMBER, BOOLEAN, DATE) and remains unchanged.
- No changes were needed in the production enum; only the test fixture was corrected.

## Definition of Done

- [x] Fixture file `UiGroupColumnTypeEnum.php` exists in `laravel/Modules/UI/tests/Fixtures/` with correct `getLabel()` method.
- [x] The test `Modules/UI/tests/Feature/GroupColumnTest.php` passes.
- [x] PHPStan analysis on `Modules/UI` module passes with 0 errors.
- [x] Story file created in `laravel/Modules/UI/docs/bmad/stories/` with proper metadata.
- [x] All verification steps completed.

## Related Items

- Fixture file: `Modules/UI/tests/Fixtures/UiGroupColumnTypeEnum.php`
- Test file: `laravel/Modules/UI/tests/Feature/GroupColumnTest.php`
- Real enum: `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php`


<a id="module-bmad-audit-story-8ee01854da"></a>

## UI: baseline BMAD e analisi completa

Fonte `bmad/stories/module-bmad-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: UI/module-bmad-audit-20260928
title: "UI: baseline BMAD e analisi completa"
status: ready-for-dev
module: UI
epic: module-governance
priority: P1
created: 2026-09-28
references:
  - ../architecture/module-boundary.md
  - ../brainstorming/module-opportunities.md
  - ../epics/module-roadmap.md
type: story
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "story   ui: baseline bmad ui"
~~~

</details>

# Story: UI: baseline BMAD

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


<a id="schema-org-reusable-components-story-fd8a742679"></a>

## Story: componenti riutilizzabili schema.org

Fonte `bmad/stories/schema-org-reusable-components.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: componenti riutilizzabili schema.org"
type: story
status: active
bmad_status: active
scope: ui-docs
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "story: componenti riutilizzabili schema.org ui"
~~~

</details>

# Story: componenti riutilizzabili schema.org

## Obiettivo

Fornire componenti Filament riutilizzabili per dati strutturati comuni,
senza legare il modulo UI a un dominio specifico.

## Criteri di accettazione

- `PersonSection`, `AddressField` e `OrganizationSection` coprono i dati già presenti.
- `EventSection` espone i principali campi di `schema.org/Event`.
- `PersonColumn`, `AddressColumn`, `OrganizationColumn` ed `EventColumn` sono proiezioni tabellari configurabili.
- Le basi applicative Xot restano l'unico punto di estensione Filament.
- Ogni colonna supporta una lista ridotta di campi tramite `fields()`.
- PHPStan e Pest del modulo UI passano.

## Decisioni

I valori dello stato e della modalità di partecipazione evento usano i
vocabolari schema.org come chiavi persistibili. Location, organizer e
performer restano campi testuali per non imporre relazioni o modelli che il
modulo UI non può conoscere.


<a id="setting-page-campi-reali-story-47a083e70a"></a>

## SettingPage di UI con campo reale

Fonte `bmad/stories/setting-page-campi-reali.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: SettingPage di UI con campo reale
status: done
module: UI
type: story
created: 2026-11-04
related:
  - ../../../../Xot/docs/bmad/stories/setting-page-campi-reali.story.md
  - ./setting-page.story.md
~~~

</details>

# SettingPage di UI con campo reale

## Fase BMAD

Build. Contratto e matrice: story madre in Xot. Supera [setting-page](raccolta-storie-e-requisiti-parte-b.md#setting-page-story-cf24d2eade) ("pagina senza campi").

## Campo esposto

| Campo | Default | Lettore | Decisione |
|-------|---------|---------|-----------|
| `dark_mode_switcher_enabled` | `true` | `app/Filament/Widgets/DarkModeSwitcherWidget.php` `canView()` (e, per questa via, `app/View/Components/DarkModeSwitcher.php`, che chiama `canView()`) | esposto. Era `config('ui.dark_mode_switcher.enabled', true)`; `ui.dark_mode_switcher.enabled` diventa `dark_mode_switcher_enabled` (nessun file tenant definiva la chiave) |

Altro configurabile nel modulo: niente. L'unico altro `config('ui.…')` e' `config('ui.name')` in
`resources/views/index.blade.php` (il nome del modulo, non un'impostazione) e il resto sono `config('app.*')` e
`config('metatag.*')`, che appartengono ad altri moduli. La durata del cookie `dark_mode` (30 giorni) e' scritta nel
widget e non passa da config: non e' un'impostazione esistente, resta fuori.

## Campi di Codex sostituiti

Il working tree conteneva `dark_mode` (default `false`) e `compact_navigation` (default `false`), aggiunti senza lettore:
`grep` su Modules, Themes e resources non trova nessun punto che legga `compact_navigation`, e `dark_mode` e' solo il
nome del cookie del widget, non una chiave di config. Inoltre il default reale del selettore e' `true`, non `false`.
Rimossi entrambi, sostituiti da `dark_mode_switcher_enabled`.

## Lettori cambiati

- `app/Filament/Widgets/DarkModeSwitcherWidget.php`: `canView()` legge `UIConfigData::make()->dark_mode_switcher_enabled`
  (prima `config()`, che con `config:cache` non vedrebbe un valore salvato).

## Test e gate

- `tests/Unit/Datas/UIConfigDataTest.php` (esteso, 8 test, 2 gia' esistenti): default `true`, override del tenant, file
  mancante, `DarkModeSwitcherWidget::canView()` segue il valore salvato, chiavi dello schema uguali alle proprieta' della
  Data, etichette `it` e `en`. Rosso prima (5 su 8), verde dopo.
- `tests/Support/FakeTenantUiConfig.php` (nuovo): seam di test. Il contenitore risolve `GetTenantConfigArrayAction`,
  quindi si sostituisce l'istanza e `UIConfigData::make()` legge un file finto.
- `UiGapCloser100Test` (usa il widget): 13 test verdi.
- PHPStan livello max: 0 errori sui file toccati. Pint: pulito.


<a id="setting-page-story-cf24d2eade"></a>

## SettingPage di UI, pagina impostazioni senza campi

Fonte `bmad/stories/setting-page.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: SettingPage di UI, pagina impostazioni senza campi
qmd: "UI SettingPage configurazione tenant BaseSettingPage Filament"
status: superseded
module: UI (owner)
created: 2026-11-04
related:
  - ../../../Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md
~~~

</details>

# SettingPage di UI

## Fase BMAD

Build. Decisione dell'utente (2026-11-04): la pagina Impostazioni va in tutti i moduli. Storia
di decisione in Xot: `Modules/Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md`.

> Superata da [setting-page-campi-reali](raccolta-storie-e-requisiti-parte-b.md#setting-page-campi-reali-story-47a083e70a): la pagina ora ha un campo con lettore.

## Intento

Il super-admin trova la voce Impostazioni in `UI`, su `/ui/admin/setting`. Il form e' vuoto:
il modulo non ha ancora valori da cambiare senza deploy.

## File

- `app/Datas/UIConfigData.php`: Data di configurazione, senza proprieta', legge `config/{tenant}/ui.php`.
- `app/Filament/Pages/SettingPage.php`: estende `BaseSettingPage`, `getFormSchema()` vuoto.
- `lang/it/setting.php`, `lang/en/setting.php`: navigazione, titolo, azioni.
- `tests/Unit/Datas/UIConfigDataTest.php`: convenzione nome e file tenant.

## Verifica

- Test: vedi il riepilogo di Xot (`setting-page-tutti-i-moduli.story.md`).


<a id="story-ui-table-layout-enum-translations-da3676cda3"></a>

## UI: Allineare le traduzioni italiane di TableLayoutEnum

Fonte `bmad/stories/story-ui-table-layout-enum-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-ui-table-layout-enum-translations
slug: ui-table-layout-enum-translations
title: "UI: Allineare le traduzioni italiane di TableLayoutEnum"
description: "Mantiene le voci enum sotto values, come richiesto da EnumTrait, e impedisce che Filament interpreti la chiave di traduzione come nome SVG."
document_type: story
category: quality
status: in_progress
version: 1.0.0
language: it-IT
project: FixCity Fila5
created_at: '2026-09-27'
updated_at: '2026-09-27'
author: Codex
priority: Must
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/383"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/392"
related:
  - ../../stories/5.8.merge-conflict-markers-cleanup.story.md
  - ../../../../Xot/app/Traits/EnumTrait.php
  - ../../../lang/it/table_layout_enum.php
  - ../../../tests/Unit/Enums/TableLayoutEnumTest.php
type: note
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "problema ui"
~~~

</details>

# Problema

`EnumTrait::getIcon()` e `getLabel()` leggono `values.{case}.{property}`. Il catalogo
italiano aveva invece `list` e `grid` al livello radice. La traduzione restituiva la
chiave `fix:ui::table_layout_enum.values.grid.icon` al posto del nome Heroicon; le
tabelle Filament fallivano con `SvgNotFound` durante il rendering.

## Criteri di accettazione

- [x] Le opzioni italiane `list` e `grid` sono annidate sotto `values`.
- [x] Il test enum verifica label e nomi icona per entrambi i casi in italiano.
- [x] La suite Feature Filament Fixcity passa senza `SvgNotFound` (66 test / 277 asserzioni).
- [ ] PHPStan, Pint e quality gate wiki sono verdi sullo stato finale.

## Implementazione e prova

Corretto `Modules/UI/lang/it/table_layout_enum.php` secondo il contratto di
`EnumTrait` e aggiunta la regressione a `Modules/UI/tests/Unit/Enums/TableLayoutEnumTest.php`.
La suite Feature Filament eseguita con SQLite isolato passa: 66 test / 277 asserzioni.
Il precedente run completo Fixcity aveva errori SVG nelle pagine resource; la verifica
mirata conferma il rendering delle pagine Filament dopo la correzione.

## Rischio residuo

Resta necessario ripetere la suite completa e distinguere i fallimenti non correlati
all'enum. Le chiavi inglesi sono già annidate sotto `values`; la regressione era nel
catalogo italiano.


<a id="ui-guest-header-ux-layout-pubblico-story-438cf464f5"></a>

## UI guest header e layout pubblico

Fonte `bmad/stories/ui-guest-header-ux-layout-pubblico.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI guest header e layout pubblico"
type: story
module: UI
track: ux/guest-auth
status: superseded
superseded_by: ui-guest-header-ux.story.md
~~~

</details>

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


<a id="ui-guest-header-ux-story-c6d5761e3a"></a>

## UI guest header e layout pubblico

Fonte `bmad/stories/ui-guest-header-ux.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI guest header e layout pubblico"
type: story
module: UI
status: done
track: ux/guest-auth
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui guest header ux 2026 10 06.story ui"
~~~

</details>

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


<a id="bmad-brainstorming-e796c49dcf"></a>

## BMAD Brainstorming: UI

Fonte `bmad-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Brainstorming: UI"
type: bmad-brainstorming
status: synthesized
module: UI
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, ui]
qmd: "bmad brainstorming ui perche insight rischi"
related:
  - ./bmad/brainstorming.md
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Domanda guida

Quali primitive UI devono essere shared e quali restano del tema per non creare un mega-design-system morto?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **UI**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** theme author, module developer
- **Cosa:** Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/UI/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `quick-flow` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in UI | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming: come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **UI** e: Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](./bmad-planning.md): eseguire la Wave 1 e aggiornare il decision-log owner.


<a id="bmad-remaining-work-1595bb0913"></a>

## UI Module: BMAD Stories & Remaining Work

Fonte `bmad-remaining-work.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module: BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, ui, module, stories, remaining-work]
related:
  - ../../docs/second-brain/project/bmad-architecture.md
status: draft
qmd: "ui module   bmad stories & remaining work ui"
~~~

</details>

# UI Module: BMAD Stories & Remaining Work

## Module Overview
The UI module provides shared UI components, design patterns, and interface utilities.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Component Library: Verify shared component architecture
3. Design System Integration: Verify design-comuni alignment
4. Module Documentation 📋
5. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files


<a id="completion-backlog-ccc3d56ca6"></a>

## UI: completion backlog

Fonte `completion-backlog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, ui]
qmd: "ui   completion backlog ui"
~~~

</details>

# UI: completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers shared UI primitives, accessibility contracts, design tokens and cross-theme reuse.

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


<a id="bottlenecks-0b945821e2"></a>

## bottlenecks

Fonte `development/roadmap/bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
status: draft
~~~

</details>

# Colli di Bottiglia - Modulo UI

## 1. Performance Componenti [85%]

### Problema
- Re-rendering non necessario dei componenti
- Bundle size eccessivo
- Caricamento lento dei componenti dinamici

### Soluzione Step-by-Step
1. **Ottimizzare Re-rendering [Q2 2024]**
   ```php
   class DynamicComponent extends Component
   {
       #[Computed]
       public function data(): array
       {
           return cache()->remember(
               "component_data_{$this->id}",
               3600,
               fn() => $this->expensiveComputation()
           );
       }
   }
   ```

2. **Code Splitting [Q2 2024]**
   ```js
   // Prima
   import { AllComponents } from './components';

   // Dopo
   const DynamicComponent = () => import('./components/DynamicComponent');
   ```

3. **Lazy Loading [Q2 2024]**
   ```php
   <div wire:init="loadData">
       @if($isLoaded)
           <x-dynamic-content :data="$data" />
       @else
           <x-loading-skeleton />
       @endif
   </div>
   ```

## 2. Accessibilità [60%]

### Problema
- ARIA labels mancanti
- Navigazione da tastiera non ottimale
- Contrasto colori insufficiente

### Soluzione Step-by-Step
1. **ARIA Implementation [Q2 2024]**
   ```php
   class AccessibleButton extends Component
   {
       public function render()
       {
           return view('ui::components.button', [
               'attributes' => $this->attributes->merge([
                   'role' => 'button',
                   'aria-label' => $this->getAccessibleLabel(),
                   'aria-pressed' => $this->isPressed ? 'true' : 'false',
               ])
           ]);
       }
   }
   ```

2. **Keyboard Navigation [Q3 2024]**
   ```js
   document.addEventListener('keydown', (e) => {
       if (e.key === 'Tab') {
           document.body.classList.add('keyboard-navigation');
       }
   });
   ```

3. **Color System [Q3 2024]**
   ```scss
   // _variables.scss
   $color-contrast-ratio: 4.5;

   @function check-contrast($color) {
       @return if(contrast($color, $background) >= $color-contrast-ratio,
           $color,
           adjust-color($color, $lightness: 10%));
   }
   ```

## 3. Bundle Size [65%]

### Problema
- JS/CSS bundle troppo grande
- Dipendenze non ottimizzate
- Assets non compressi

### Soluzione Step-by-Step
1. **Tree Shaking [Q2 2024]**
   ```js
   // webpack.mix.js
   mix.js('resources/js/app.js', 'public/js')
      .vue({ version: 3 })
      .postCss('resources/css/app.css', 'public/css', [
          require('postcss-import'),
          require('tailwindcss'),
      ])
      .webpackConfig({
          optimization: {
              usedExports: true,
              sideEffects: true
          }
      });
   ```

2. **Asset Optimization [Q2 2024]**
   ```php
   // config/ui.php
   return [
       'assets' => [
           'minify' => true,
           'combine' => true,
           'version' => true,
           'cache_time' => 3600
       ]
   ];
   ```

3. **Dynamic Imports [Q3 2024]**
   ```js
   // Prima
   import { Chart } from 'chart.js';

   // Dopo
   const Chart = () => import('chart.js').then(m => m.Chart);
   ```

## 4. Testing Coverage [65%]

### Problema
- Test visivi mancanti
- Test di accessibilità insufficienti
- Test di performance non automatizzati

### Soluzione Step-by-Step
1. **Visual Testing [Q2 2024]**
   ```php
   class ButtonTest extends TestCase
   {
       public function test_button_renders_correctly()
       {
           $this->browse(function (Browser $browser) {
               $browser->visit('/ui-test')
                      ->assertVisible('@primary-button')
                      ->assertScreenshot('@primary-button', 'button-primary');
           });
       }
   }
   ```

2. **Accessibility Testing [Q3 2024]**
   ```php
   class AccessibilityTest extends TestCase
   {
       public function test_component_meets_wcag()
       {
           $this->browse(function (Browser $browser) {
               $browser->visit('/ui-test')
                      ->assertAccessible('@component');
           });
       }
   }
   ```

3. **Performance Testing [Q3 2024]**
   ```php
   class PerformanceTest extends TestCase
   {
       public function test_component_performance()
       {
           $metrics = $this->measurePerformance(function() {
               $component = new DynamicComponent();
               $component->render();
           });

           $this->assertLessThan(100, $metrics['renderTime']);
       }
   }
   ```

## Metriche di Successo

### Performance
- First Paint: <1s
- Time to Interactive: <2s
- Bundle Size: <200KB
- Memory Usage: <10MB

### Accessibilità
- WCAG 2.1 AA Compliance
- Keyboard Navigation: 100%
- Screen Reader Support: 100%

### Testing
- Visual Coverage: >90%
- A11y Coverage: >95%
- Performance Benchmarks: Pass

## Note
- Priorità a performance e accessibilità
- Monitoraggio continuo bundle size
- Automazione test visivi
- Documentazione aggiornata
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../patient/docs/roadmap/bottlenecks.md)


<a id="component-system-3997c8517a"></a>

## component system

Fonte `development/roadmap/component-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "component system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component system"
issues: []
discussions: []
status: draft
~~~

</details>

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
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](docs/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance


<a id="form-component-d003cd3cf4"></a>

## form component

Fonte `development/roadmap/form-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form component"
issues: []
discussions: []
status: draft
~~~

</details>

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
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](docs/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices


<a id="form-components-72d55ab365"></a>

## form components

Fonte `development/roadmap/form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
status: draft
~~~

</details>

# Form Components - 95% Completato

## Descrizione
I componenti form forniscono un'interfaccia standardizzata per la creazione e gestione di form nel sistema.

## Componenti

### Input Components [100%]
- [✓] Text Input
- [✓] Number Input
- [✓] Email Input
- [✓] Password Input
- [✓] Textarea
- [✓] Rich Text Editor

### Select Components [95%]
- [✓] Single Select
- [✓] Multi Select
- [✓] Searchable Select
- [✓] Ajax Select
- [-] Tree Select [90%]

### Date & Time [90%]
- [✓] Date Picker
- [✓] Time Picker
- [✓] DateTime Picker
- [-] Range Picker [80%]

### File Upload [95%]
- [✓] Single File
- [✓] Multi File
- [✓] Image Upload
- [✓] Drag & Drop
- [-] Progress Bar [85%]

## Passi Completati

### 1. Core Components
- [✓] Base Component Class
- [✓] Form Layout System
- [✓] Validation Integration
- [✓] Error Handling

### 2. Styling
- [✓] Base Styles
- [✓] Theme Support
- [✓] Dark Mode
- [✓] Responsive Design

### 3. Interactivity
- [✓] Real-time Validation
- [✓] Dynamic Forms
- [✓] Conditional Logic
- [-] Form Wizard [80%]

### 4. Accessibilità
- [✓] ARIA Labels
- [✓] Keyboard Navigation
- [✓] Screen Reader Support
- [-] High Contrast [85%]

## Prossimi Passi

### Q2 2024
1. Completare Tree Select [90% → 100%]
2. Migliorare Range Picker [80% → 100%]
3. Ottimizzare Progress Bar [85% → 100%]

### Q3 2024
1. Implementare Form Wizard [80% → 100%]
2. Migliorare accessibilità [90% → 100%]
3. Aggiungere nuovi componenti

## Metriche

### Performance
- First Paint: <100ms
- Time to Interactive: <200ms
- Bundle Size: <50KB
- Memory Usage: <2MB

### Qualità
- Test Coverage: 95%
- Accessibility Score: 98%
- Browser Support: 100%
- Documentation: 95%

## Note
- Mantenere compatibilità browser
- Focus su accessibilità
- Ottimizzare performance
- Aggiornare documentazione
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../ui/docs/form-components.md)
* [form-components.md](../../../ui/docs/roadmap/form-components.md)


<a id="theme-system-dd8dfef7ab"></a>

## theme system

Fonte `development/roadmap/theme-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme system"
issues: []
discussions: []
status: draft
~~~

</details>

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
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](docs/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione


<a id="roadmap-9733d1b51b"></a>

## roadmap

Fonte `development/roadmap.md`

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

### Versione HEAD

# Roadmap Modulo UI

## Funzionalità Future

### Componenti Base
1. **Core Components**
   - Component system
   - State management
   - Event system

2. **Layout System**
   - Grid system
   - Responsive design
   - Theme system

3. **Form System**
   - Form builder
   - Validation
   - Error handling

### Filament Integration
1. **Resource Management**
   - CRUD components
   - Bulk operations
   - Search/Filter

2. **Form Builder**
   - Custom fields
   - Validation rules
   - Custom widgets

3. **UI Components**
   - Data tables
   - Charts
   - Maps

### Livewire + Volt
1. **Component System**
   - Real-time updates
   - State management
   - Event handling

2. **Form Handling**
   - Validation
   - Error handling
   - Success feedback

3. **UI Updates**
   - Partial updates
   - Animations
   - Transitions

## Miglioramenti Pianificati

### Performance
1. **Asset Management**
   - JS/CSS minification
   - CDN integration
   - Version control

2. **Component Loading**
   - Lazy loading
   - Code splitting
   - Dynamic imports

3. **State Management**
   - State caching
   - State persistence
   - State sync

### Developer Experience
1. **Development Tools**
   - Component generator
   - Theme builder
   - Style guide

2. **IDE Support**
   - Code completion
   - Type hints
   - Documentation

3. **CLI Tools**
   - Component commands
   - Theme commands
   - Build commands

### Integration
1. **Third Party**
   - UI libraries
   - Icon sets
   - Animation libraries

2. **Module System**
   - Module discovery
   - Dependency management
   - Version control

3. **Deployment**
   - CI/CD integration
   - Environment management
   - Configuration

## Timeline

### Q1 2024
- Component system
- Layout system
- Form system

### Q2 2024
- Resource management
- Form builder
- UI components

### Q3 2024
- Development tools
- IDE support
- CLI tools

### Q4 2024
- Third party integration
- Module system
- Deployment tools

## Contribuire

### Come Contribuire
1. Fork repository
2. Crea branch feature
3. Commit changes
4. Push branch
5. Crea Pull Request

### Standard di Codice
- PSR-12 compliance
- PHPDoc comments
- Unit tests
- Integration tests

### Processo di Review
1. Code review
2. Test automation
3. Documentation
4. Merge approval

## Riferimenti

### Documentazione
- [Laravel Blade](https://laravel.com/docs/12.x/blade)
- [Filament Documentation](https://filamentphp.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)

### Collegamenti Interni
- [Bottlenecks](bottlenecks.md)
- [Best Practices](best-practices.md)
- [Testing](testing.md)

### Versione HEAD

### Versione Incoming

- [Documentazione Componenti](./components.md) - Guida ai componenti UI
- [Guida Theming](./theming.md) - Sistema di temi
- [Best Practices UI](./best-practices.md) - Linee guida per lo sviluppo UI

## Note
- Priorità alta: Performance e Accessibilità
- Focus su riusabilità componenti
- Mantenere coerenza design system

## Collegamenti
- [Documentazione UI](./readme.md)
- [Guida Sviluppo](./development.md)
- [Best Practices](./best-practices.md)
- [Architettura](./architecture.md)

## Collegamenti tra versioni di roadmap.md
* [roadmap.md](bashscripts/docs/roadmap.md)
* [roadmap.md](docs/roadmap.md)
* [roadmap.md](../../../gdpr/docs/roadmap.md)
* [roadmap.md](../../../notify/docs/roadmap.md)
* [roadmap.md](../../../xot/docs/roadmap.md)
* [roadmap.md](../../../dental/docs/roadmap.md)
* [roadmap.md](../../../user/docs/roadmap.md)
* [roadmap.md](../../../ui/docs/roadmap.md)
* [roadmap.md](../../../lang/docs/roadmap.md)
* [roadmap.md](../../../job/docs/roadmap.md)
* [roadmap.md](../../../media/docs/roadmap.md)
* [roadmap.md](../../../tenant/docs/roadmap.md)
* [roadmap.md](../../../activity/docs/roadmap.md)
* [roadmap.md](../../../patient/docs/roadmap.md)
* [roadmap.md](../../../cms/docs/roadmap.md)
* [roadmap.md](../../../../themes/one/docs/roadmap.md)

---
### Versione Incoming

# UI Module Roadmap

## Module Progress Overview
Overall Module Completion: 60%
- Core Features: 75% complete
- High Priority Features: 70% complete
- Medium Priority Features: 50% complete
- Low Priority Features: 30% complete
- Technical Debt: 60% complete

## Technical Metrics Overview

### Code Quality
* Maintainability Index: 85/100
* Cyclomatic Complexity: Avg 2.5
* Technical Debt Ratio: 15%
* PHPStan Level: 5 (target: Level 7)
* Code Duplication: 5%
* Clean Code Score: 85/100
* Type Safety: 80%

### Performance
* Average Response Time: 200ms
* 95th Percentile Response: 400ms
* Database Query Time: 150ms
* Cache Hit Rate: 85%
* Memory Peak Usage: 75MB
* CPU Utilization: 40%

### Security
* OWASP Compliance: 95%
* Security Scan Issues: 0 Critical, 3 Medium
* Authentication Coverage: 100%
* Authorization Coverage: 95%
* Input Validation: 98%
* XSS Protection: 100%

### Testing
* Overall Test Coverage: 75%
* Unit Test Pass Rate: 100%
* Integration Test Pass Rate: 95%
* E2E Test Pass Rate: 90%
* Security Test Coverage: 85%
* Performance Test Coverage: 70%

## Current Sprint Focus
1. PHPStan Level 7 Compliance
   - Fix return type declarations
   - Add missing parameter types
   - Complete property annotations
   - Priority: High

2. Code Quality Improvements
   - Implement missing tests
   - Reduce code duplication
   - Priority: High

3. Documentation
   - Complete API documentation
   - Update integration guides
   - Priority: Medium

## Technical Debt
1. Code Quality
   - Complete PHPStan fixes
   - Improve test coverage
   - Priority: High

2. Documentation
   - API documentation
   - Integration guides
   - Priority: Medium

3. Performance
   - Query optimization
   - Cache implementation
   - Priority: High

# 🗺️ UI Module Roadmap

## 📊 Progress Overview

| Category | Progress |
|----------|----------|
| Core Components | 75% |
| Theming System | 85% |
| Documentation | 60% |
| PHPStan Levels | 55% |
| Test Coverage | 65% |
| Accessibility | 70% |

## 🎯 Tasks & Progress

### Component System Enhancement [75%]
- [x] Base Components [docs/roadmap/components_base.md]
- [x] Form Components [docs/roadmap/form_components.md]
- [ ] Data Display Components [docs/roadmap/data_display.md]
- [ ] Navigation Components [docs/roadmap/navigation.md]
- [x] Layout Components [docs/roadmap/layout.md]

### Theme System [85%]
- [x] Theme Contract [docs/roadmap/theme_contract.md]
- [x] Theme Inheritance [docs/roadmap/theme_inheritance.md]
- [x] CSS Framework Integration [docs/roadmap/css_integration.md]
- [ ] Dynamic Theme Switching [docs/roadmap/theme_switching.md]
- [x] Custom Variables [docs/roadmap/theme_variables.md]

### Accessibility Implementation [70%]
- [x] ARIA Labels [docs/roadmap/aria_labels.md]
- [x] Keyboard Navigation [docs/roadmap/keyboard_nav.md]
- [ ] Screen Reader Support [docs/roadmap/screen_readers.md]
- [ ] Color Contrast [docs/roadmap/color_contrast.md]
- [x] Focus Management [docs/roadmap/focus_management.md]

### Performance Optimization [80%]
- [x] Asset Bundling [docs/roadmap/asset_bundling.md]
- [x] Lazy Loading [docs/roadmap/lazy_loading.md]
- [x] CSS Optimization [docs/roadmap/css_opt.md]
- [ ] JavaScript Optimization [docs/roadmap/js_opt.md]
- [x] Image Optimization [docs/roadmap/image_opt.md]

### Documentation Enhancement [60%]
- [x] Component API [docs/roadmap/component_api.md]
- [x] Theme Guide [docs/roadmap/theme_guide.md]
- [ ] Storybook Integration [docs/roadmap/storybook.md]
- [ ] Visual Regression Tests [docs/roadmap/visual_tests.md]
- [x] Usage Examples [docs/roadmap/examples.md]

### Testing Framework [65%]
- [x] Component Tests [docs/roadmap/component_tests.md]
- [x] Theme Tests [docs/roadmap/theme_tests.md]
- [ ] E2E Tests [docs/roadmap/e2e_tests.md]
- [ ] Accessibility Tests [docs/roadmap/a11y_tests.md]
- [x] Performance Tests [docs/roadmap/perf_tests.md]

### Mobile Responsiveness [90%]
- [x] Breakpoint System [docs/roadmap/breakpoints.md]
- [x] Mobile First Design [docs/roadmap/mobile_first.md]
- [x] Touch Interactions [docs/roadmap/touch.md]
- [ ] PWA Support [docs/roadmap/pwa.md]
- [x] Responsive Images [docs/roadmap/responsive_images.md]

## 🔄 Daily Tasks

### Week 1 - Component System
1. ✅ Audit existing components
2. ✅ Standardize component APIs
3. 🏗️ Implement missing components
4. 📝 Document component usage
5. 🧪 Add component tests

### Week 2 - Accessibility
1. ✅ ARIA implementation
2. ✅ Keyboard navigation
3. 🏗️ Screen reader optimization
4. 📝 Accessibility documentation
5. 🧪 A11y testing suite

[More details in docs/roadmap/weekly/week2.md]

---
