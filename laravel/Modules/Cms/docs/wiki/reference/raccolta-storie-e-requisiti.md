---
title: "Cms · Storie e requisiti"
type: reference
qmd: "Cms Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [README](#readme-5ed3023f34) · `bmad/README.md`
- [Cms — BMAD dossier](#bmad-dossier-155dd63c2b) · `bmad/bmad-dossier.md`
- [BMAD completion pack — Cms](#completion-dc474e88b9) · `bmad/completion.md`
- [Decision log — Cms](#decision-log-844831935a) · `bmad/decision-log.md`
- [Inventario Http/Livewire → Filament widget — Cms](#livewire-inventory-2296922195) · `bmad/livewire-inventory.md`
- [Architecture — Cms](#livewire-widget-architecture-e6c9bc4da1) · `bmad/livewire-widget-architecture.md`
- [Brainstorming — Cms](#livewire-widget-brainstorming-c8b308bfea) · `bmad/livewire-widget-brainstorming.md`
- [Conversione Livewire → widget — Cms](#livewire-widget-conversion-0245a07aa2) · `bmad/livewire-widget-conversion.md`
- [Decision log — Cms](#livewire-widget-decision-log-ffde0d1b90) · `bmad/livewire-widget-decision-log.md`
- [Epics — Cms Livewire](#livewire-widget-epics-84ca95e082) · `bmad/livewire-widget-epics.md`
- [PRD — Cms](#livewire-widget-prd-33d155a459) · `bmad/livewire-widget-prd.md`
- [Product brief — Cms](#livewire-widget-product-brief-c720f95d37) · `bmad/livewire-widget-product-brief.md`
- [Project context — Cms page](#livewire-widget-project-context-17f32edc3e) · `bmad/livewire-widget-project-context.md`
- [Tech spec — Cms](#livewire-widget-tech-spec-ad798516f2) · `bmad/livewire-widget-tech-spec.md`
- [UX — Cms](#livewire-widget-ux-66994ff207) · `bmad/livewire-widget-ux.md`
- [Piano di completamento — Cms](#completion-plan-9f2d1a600b) · `bmad/plans/completion-plan.md`
- [Project context — Cms](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [Status](#status-bce3bf3dd4) · `bmad/status.md`
- [Development record — localized Folio guest redirects](#story-cms-folio-locale-auth-redirect-dev-e6b0c1a0cf) · `bmad/stories/STORY-CMS-FOLIO-LOCALE-AUTH-REDIRECT.dev.md`
- [Folio guests keep the requested locale on authentication redirects](#story-cms-folio-locale-auth-redirect-a3f993e8dd) · `bmad/stories/STORY-CMS-FOLIO-LOCALE-AUTH-REDIRECT.md`
- [CMS Duplicate Slug Error Fix](#multiple-records-cms-story-204624cbc0) · `bmad/stories/multiple-records-cms.story.md`
- [PHPStan swarm bucket grandi — Cms](#phpstan-swarm-bucket-grandi-story-465ff9e2ad) · `bmad/stories/phpstan-swarm-bucket-grandi.story.md`
- [SettingPage di Cms: il tema del sito pubblico](#setting-page-campi-reali-story-47a083e70a) · `bmad/stories/setting-page-campi-reali.story.md`
- [BMAD Brainstorming — Cms](#bmad-brainstorming-e796c49dcf) · `bmad-brainstorming.md`
- [BMAD Planning — Cms](#bmad-planning-225477bf64) · `bmad-planning.md`
- [Cms Module — BMAD Stories & Remaining Work](#bmad-remaining-work-1595bb0913) · `bmad-remaining-work.md`
- [Cms — PHPStan variable.unused BMAD](#bmad-variable-unused-55bc452b57) · `bmad-variable-unused.md`
- [Cms — completion backlog](#completion-backlog-ccc3d56ca6) · `completion-backlog.md`
- [content management](#content-management-108c64fa59) · `development/roadmap/features/content-management.md`
- [documentation](#documentation-f9ab38175a) · `development/roadmap/features/documentation.md`
- [filament integration](#filament-integration-51554b44e7) · `development/roadmap/features/filament-integration.md`
- [frontend integration](#frontend-integration-a7ab4b0e13) · `development/roadmap/features/frontend-integration.md`
- [multilingual support](#multilingual-support-c6e922ed7d) · `development/roadmap/features/multilingual-support.md`
- [optimization](#optimization-3e9a7cf8cc) · `development/roadmap/performance/optimization.md`
- [roadmap](#roadmap-9733d1b51b) · `development/roadmap.md`

<a id="readme-5ed3023f34"></a>

## README

Fonte `bmad/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-10-06
updated: 2026-10-06
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Cms bmad docs

## Kit BMAD owner (canonico)

- [BMAD Planning](raccolta-storie-e-requisiti.md#bmad-planning-225477bf64)
- [BMAD Brainstorming](raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- [Filament blueprint](../../bmad/filament-blueprint.md)
- [Project context](raccolta-storie-e-requisiti.md#project-context-ea3f0ed968)
- [Decision log](raccolta-storie-e-requisiti.md#decision-log-844831935a)

This folder contains BMAD method documentation for the Cms module.

- [Inbound resource hub](raccolta-storie-e-requisiti-parte-c.md#inbound-resource-hub-story-8db82dbcf9)
- [Dossier coordinatore](../../../Fixcity/docs/bmad/inbound-marketing/README.md)

This folder contains BMAD method documentation for the Cms module.

## Contratti attivi

- [FolioVolt sole owner](../../bmad/folio-volt-sole-owner.md) — unico mount Folio; mai `App\Providers\FolioServiceProvider`
- [Filament layout styles/scripts](../../bmad/filament-layout-styles-scripts.md) — `@filamentStyles` in head, `@filamentScripts` in foot (Filament 5.x)
- [Head adoption plan](../../bmad/head-component-adoption-plan.md) — SEO / `<x-cms::head>`


<a id="bmad-dossier-155dd63c2b"></a>

## Cms — BMAD dossier

Fonte `bmad/bmad-dossier.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms — BMAD dossier"
type: bmad-dossier
module: Cms
updated: 2026-10-07
tags: [bmad, cms, folio, content]
qmd: "Cms module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
status: draft
~~~

</details>

# Cms — BMAD dossier
## Product brief / PRD
Let each municipality manage pages, menus, blocks and localized service/privacy content.
## Architecture / UX / security
Cms owns authoring/publication; Folio themes render data; tenant, role and cache boundaries are enforced.
## Epics and stories
Authoring; preview/publish; locale fallback/cache invalidation. Stories cover missing content and stale cache recovery.
## Gaps / release
Preview permissions, cache invalidation and tenant isolation require candidate evidence. Release requires approved localized content with no raw keys.


<a id="completion-dc474e88b9"></a>

## BMAD completion pack — Cms

Fonte `bmad/completion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD completion pack — Cms"
type: note
status: draft
updated: 2026-10-26
tags: [docs, cms, bmad]
qmd: "bmad completion pack   cms cms"
~~~

</details>

# BMAD completion pack — Cms

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: Folio/Volt pages, menus and CMS blocks.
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


<a id="decision-log-844831935a"></a>

## Decision log — Cms

Fonte `bmad/decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision log — Cms"
type: decision-log
module: Cms
status: active
created: 2026-10-16
updated: 2026-10-26
tags: [bmad, decision-log, cms]
qmd: "decision log cms"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./project-context.md
~~~

</details>

# Decision log — Cms

## 2026-10-20 — Gate PHPStan Modules zero; Filament blueprint SSoT UI admin

- **Decisione:** gate `analyse Modules` a zero; `PageResource` / JSON tenant e liste FO si allineano a [filament-blueprint.md](../../bmad/filament-blueprint.md) (XotBase, Lang, niente label hardcoded).
- **Track:** [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab).

## 2026-10-16 — Kit BMAD owner

- **Decisione:** adottare `docs/bmad-planning.md` + `docs/bmad-brainstorming.md` + `docs/bmad/filament-blueprint.md` come SSoT di planning per questo owner.
- **Perche:** rimuovere stub copiati "Ticket Timeline" non pertinenti; allineare second brain e Filament blueprint allo scopo reale.
- **Track:** `bmad-method`

## 2026-10-18 — PHPStan su test Pest senza excludePaths

- **Decisione:** nei `*BusinessLogicTest.php` usare solo `PHPUnit\Framework\Assert`; niente chain `expect()` che triggerano `Internal error` di `pest-plugin-phpstan`.
- **Perche:** un crash dell'estensione blocca `phpstan analyse Modules/Cms` per intero; escludere i test non è accettabile.
- **Doc:** [testing.md](raccolta-verifiche-parte-a.md#testing-c7f6993de0), campagna Notify [phpstan-pest-patterns-modulo-notify.md](../../../Notify/docs/wiki/memories/phpstan-pest-patterns-modulo-notify.md).

## 2026-10-20 — PHPStan swarm e ordine permanente

- **Decisione:** il modulo Cms partecipa al gate unico `analyse Modules` con helper test su `TestCase` static tipizzato (pattern Lang/Cms/User); ogni turn non banale esegue la catena PHPStan → sorgente → docs senza conferma.
- **Perche:** `pest-plugin-phpstan` e test misti PHPUnit/Pest bloccano l'intero albero se non si corregge alla fonte; escludere path non e' accettabile.
- **Track:** [11-phpstan.md](../../../../../bashscripts/docs/prompts/11-phpstan.md), [filament-blueprint](../../bmad/filament-blueprint.md), memoria [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab).

## 2026-10-26 - DCP-283: fail-closed, allowlist e niente esecuzione dinamica (C-03, C-04, C-08)

- **Decisione C-03:** `PageSlugMiddleware` e' fail-closed. Un errore nel trovare la pagina, nel leggere o validare il campo `middleware` risponde 503 (log con slug, nomi e tipo di errore, mai IP/utente/percorso). I middleware ammessi sono solo `cms.config.page_middleware_allowlist` (default `auth`, `throttle`, i soli usati dai JSON). Una classe scritta nel JSON non viene piu' eseguita.
- **Decisione C-04:** `ResolvePageAction` carica un modello solo per `blog`/`events` e per i contenitori in `cms.config.container0_models` (default vuoto), con `resolveRouteBinding()` e `Gate::allows('view')`. Tolti ramo `profile`, euristica del singolare, `newQueryWithoutScopes`, query grezza. `/it/profile/<uuid>` e `/it/user/<uuid>` ora danno 404 (prima 200 anche a un ospite).
- **Decisione C-08:** `NotificationTemplate::compileString` non usa piu' `Blade::render` (eseguiva PHP dal database): `RenderNotificationTemplateStringAction` sostituisce solo segnaposto (`{{ $name }}`, `{{name}}`, `{{ user.address.city }}`), escapati. Il resto resta testo con `Log::warning`.
- **Da decidere (titolare/Notify):** quali costrutti in piu' (`route()`, `@lang`, `localizeURL`) servono ai template di produzione, non visibili da qui (0 template in sviluppo). Proposta: leggere il warning dopo il deploy e aggiungere solo i costrutti visti, ognuno con un test.
- **Perche:** il default "tutto e' ammesso" e la tolleranza applicata alla protezione hanno reso pubbliche pagine protette; il dato editabile (JSON, template) non deve poter scegliere cosa viene eseguito o caricato.
- **Doc:** [story DCP-283](raccolta-storie-e-requisiti-parte-c.md#dcp-283-chiusura-dei-punti-aperti-di-esecuzione-dinamica-e-f-77a87ec53e), [cms-page-middleware-json-ssot](../concepts/cms-page-middleware-json-ssot.md).


<a id="livewire-inventory-2296922195"></a>

## Inventario Http/Livewire → Filament widget — Cms

Fonte `bmad/livewire-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-10-20
qmd: "livewire inventory cms page show keep fo folio xot fleet"
issues: []
discussions: []
title: "Inventario Http/Livewire → Filament widget — Cms"
type: inventory
module: Cms
status: approved
track: campaign
related:
  - ./livewire-widget-conversion.md
  - ./livewire-widget-project-context.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-epics.md
  - ../stories/12.1.cms-page-show-not-widget.story.md
  - ../00-index.md
  - ../scopo.md
  - ../../../User/docs/bmad/livewire-inventory.md
  - ../../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md
~~~

</details>

# Inventario: Livewire HTTP → Filament — modulo Cms

**Solo documentazione. Nessun PHP toccato in questo audit.**

Questo file è la SSoT del modulo Cms per la campagna di conversione Livewire → Filament widget. Formato e metodo sono ripresi da [Modules/User/docs/bmad/livewire-inventory.md](../../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195), adattati al fatto che qui, a differenza di User, non esiste alcun candidato reale.

## Metodo (codice, non assunzione)

```bash
find Modules/Cms/app/Http/Livewire -type f -name '*.php'
grep -rniE "livewire[:.]page\.show|Page\\\\Show|page-show" --include="*.php" --include="*.blade.php" .
grep -rn "@livewire" Modules/Cms --include="*.blade.php"
grep -rln "<livewire:" Modules/Cms --include="*.blade.php"
find Modules/Cms/app/Filament/Widgets -type f
find Modules/Cms/resources/views/pages -maxdepth 1
```

## Classe trovata (1 su tutto il modulo)

### `Modules\Cms\Http\Livewire\Page\Show`

File: `Modules/Cms/app/Http/Livewire/Page/Show.php` (113 righe).

È un componente Livewire classico (`extends \Livewire\Component`, riga 14) che mostra il contenuto di una pagina CMS identificata da slug:

- Proprietà pubbliche `slug`, `cache`, `theme`, `debug`, `pageContent` (righe 16-25).
- `mount()` (righe 27-30) chiama `loadPageContent()`.
- `render()` (righe 32-40) ritorna `view('cms::livewire.page.show', ['pageContent' => ..., 'theme' => ...])`: il nome vista `cms::livewire.page.show` è **l'unico** posto nel repo in cui questa stringa compare come riferimento applicativo (l'altro hit, in `.phpstorm.meta.php`, è autogenerato dall'IDE e non è codice eseguito).
- `rules()` (righe 45-53) impone `slug` obbligatorio.
- `fetchPageContent()` (righe 78-111) risolve la pagina con `Page::findUniqueBySlug($this->slug)` (riga 81) e costruisce un array `title/subtitle/content/meta/blocks/layout` per la vista, con gestione errore che espone file/riga solo se `debug` è vero (righe 101-110).

La vista associata è `Modules/Cms/resources/views/livewire/page/show.blade.php` (64 righe): rende titolo, sottotitolo, corpo HTML e un ciclo su `pageContent['blocks']` che include dinamicamente `cms::components.blocks.{$blockType}` quando la vista esiste (righe 32-59).

Nel codice il componente è quindi ben formato e coerente con l'uso previsto (mostrare una pagina CMS pubblica per slug), ma questo non basta a decidere la categoria: la classificazione BMAD dipende da *chi lo monta*, verificato di seguito.

## Verifica del montaggio: zero hit in tutto il repo

Il grep `grep -rniE "livewire[:.]page\.show|Page\\\\Show|page-show" --include="*.php" --include="*.blade.php" .` (esclusi vendor/node_modules) restituisce **un solo risultato in tutto il monorepo**, ed è l'auto-riferimento del componente stesso a `Show.php:34`. Nessun file lo monta. In dettaglio, per ciascun meccanismo di montaggio possibile in questo stack:

| Meccanismo | Dove si cerca | Esito |
|---|---|---|
| `@livewire('page.show')` (alias) | `grep -rn "@livewire" Modules/Cms --include="*.blade.php"` | Unico hit reale: `Modules/Cms/resources/views/components/blocks/calendar.blade.php:25`, che monta `$widgetClass` (FQCN dinamica tipo `App\Filament\Widgets\PatientCalendarWidget`, vedi nota sotto) — **non** `Page\Show` |
| `<livewire:page.show ... />` (tag) | `grep -rln "<livewire:" Modules/Cms --include="*.blade.php"` | 6 file la usano (`components/blocks/headernav/simple.blade.php`, `components/headernav/simple.blade.php`, `admin/dashboard/item.blade.php`, `admin/index/acts/sort.blade.php`, `admin/index/acts/sort-rows-group.blade.php`, `admin/home/acts/menu_builder.blade.php`), ma per componenti diversi (menu, dashboard, ordinamento) — nessuno referenzia `page.show` o `Page\Show` |
| Render hook nel chrome Filament | Lettura integrale di `Modules/Cms/app/Providers/Filament/AdminPanelProvider.php` (24 righe) e `Modules/Cms/app/Providers/Filament/FrontPanelProvider.php` (67 righe) | `AdminPanelProvider` non registra hook, widget o vista: unico contenuto è `$panel->plugins([...])` (riga 18, Spatie Translatable commentato) e `parent::panel($panel)`. `FrontPanelProvider` registra `pages([Themes::class, EditProfile::class])` e `widgets([])` vuoto (righe 39-52); `discoverPages`/`discoverWidgets` puntano a `app_path('Filament/Front/...')`, cioè l'app root, non al modulo Cms. Nessun riferimento a `Show` in nessuno dei due provider |
| Rotta esplicita (`Route::get(..., Show::class)`) | Lettura integrale di `Modules/Cms/routes/web.php` (18 righe) e `Modules/Cms/routes/api.php` (3 righe) | `web.php` ha una sola rotta reale (righe 14-17): redirect di `/` a `/'.app()->getLocale()`. Il `PageController` è commentato (riga 7) e mai riattivato. `api.php` è vuoto |
| Pagina Folio/Volt a tutto schermo | Lettura di `Modules/Cms/app/Providers/Filament/../../Providers/FolioVoltServiceProvider.php` (righe 140-166) + `find Modules/Cms/resources/views/pages` | `FolioVoltServiceProvider::registerFolioPaths()` registra come rotta Folio la cartella `<module>/resources/views/pages` di ogni modulo attivo, se esiste (controllo `File::exists($path)`, riga 142). Per Cms quella cartella **non esiste** (`ls Modules/Cms/resources/views/` mostra solo `admin, blocks, components, components_old3, composers, filament, index.blade.php, layouts, livewire, sections, tests`, nessuna `pages/`). Cms quindi non contribuisce nessuna rotta Folio/Volt oggi |

Conclusione verificata: `Page\Show` **non è montato da nessuna parte nel codice attuale**. Non è un frammento di chrome `/admin` o `/front`, non è dietro una rotta pubblica, non è incluso da nessuna vista Blade del repo. È un componente scritto e funzionalmente corretto, ma orfano: nessun punto di ingresso lo raggiunge oggi.

### Nota collaterale: `calendar.blade.php` non è un "gemello" di `Show`

`Modules/Cms/resources/views/components/blocks/calendar.blade.php:16-25` monta dinamicamente, via `@livewire($widgetClass)`, una classe risolta da `config('cms.calendar_widget_namespace', 'App\Filament\Widgets')` + suffisso (`PatientCalendarWidget`, `DoctorCalendarWidget`, `AdminCalendarWidget`). È un buon esempio di montaggio per FQCN invece che per alias stringa, citato come riferimento di buona pratica in `livewire-widget-prd.md` (FR-C002), ma la classe puntata vive fuori dal modulo Cms (`App\Filament\Widgets\*`, non `Modules\Cms\...`) e non ha nulla a che fare con `Page\Show`: non va letta come un widget "gemello" già pronto per questo componente.

## Widget Filament esistenti nel modulo Cms: nessuno

`find Modules/Cms/app/Filament/Widgets -type f` non restituisce nulla: la cartella `Widgets` non esiste sotto `Modules/Cms/app/Filament/` (che contiene solo `Blocks, Clusters, Fields, Forms, Front, Infolists, Pages, Resources`). Il punto in cui `XotBasePanelProvider` cerca automaticamente i widget di un modulo è `Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php:134-135` (`discoverWidgets(base_path('Modules/'.$this->module.'/app/Filament/Widgets'), ...)`): per Cms quel path è assente. Non esiste quindi nessun gemello Filament Widget per `Page\Show`, né per nessun altro componente del modulo.

## Classificazione

| Classe | Alias/hook | Gemello widget | Cluster | Nota |
|---|---|---|---|---|
| `Http\Livewire\Page\Show` | nessuno (zero hit repo-wide, vedi tabella sopra) | nessuno (`Filament/Widgets` assente) | **C** | Componente per pagina CMS a slug, pensato per il front-office; oggi non è instradato da nessuna parte. Non è chrome `/admin`, quindi non è candidato **A**. Non esiste un widget gemello da cui ritirarlo, quindi non è **B** |

**Cluster A: zero candidati.** Nessun componente Livewire di Cms è montato oggi nel chrome di un panel Filament.

**Cluster B: zero candidati.** Il modulo non ha alcun Filament Widget esistente, quindi non c'è nulla da cui "ritirare" `Show` per duplicazione.

**Cluster C: 1 componente, escluso.** `Page\Show` è strutturalmente una pagina (title/subtitle/body/blocks, contratto `slug` obbligatorio), non un frammento di chrome: anche se venisse rimesso in uso, il pattern corretto sarebbe una pagina Folio/Volt o una Filament Page a tutto schermo, mai un `XotBaseWidget`. In più, a differenza del caso tipico di Cluster C (pagina instradata ma esclusa perché è "tutto schermo"), qui la ragione dell'esclusione è doppia: (1) per forma non è un widget di chrome, e (2) di fatto oggi non è nemmeno raggiungibile da nessuna rotta o vista — è codice orfano verificato, non solo "fuori scope".

## Superamento del documento precedente

Il documento originale del 2026-08-25 (ora rinominato in `livewire-widget-conversion.md`, vedi quel file) ipotizzava una conversione in `CmsPageWidget` sotto `Cms/Filament/Widgets/Pages/`. Quell'ipotesi è superata dalla verifica di montaggio sopra: convertire `Show` in un `XotBaseWidget` non avrebbe senso, perché non c'è nessun punto del chrome Filament che lo richiami, e la sua forma (pagina intera con titolo/corpo/blocchi) non è quella di un widget. Il canone per questo argomento è questo file.

## Verdetto

Nessuna story di implementazione: zero candidati reali nei Cluster A/B. Resta valida come gate anti-scope-creep la story [12.1](raccolta-storie-e-requisiti-parte-b.md#12-1-cms-page-show-not-widget-story-cab0351646), aggiornata in questo audit con le citazioni file:riga raccolte qui.

**Allineamento fleet (2026-10-20):** in [Xot livewire-to-filament-widgets-inventory](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-inventory-89565a841d) la riga Cms `Page\Show` e' **KEEP FO Folio** (W2). Ingresso modulo: [00-INDEX.md](../../00-index.md) · [scopo.md](raccolta-funzionalita-parte-f.md#scopo-5d013d0bdc).

## Riferimenti correlati (non SSoT, coerenti col verdetto)

Questi file, scritti nella stessa campagna, non vanno duplicati né usati come fonte primaria: puntano tutti qui.

- [livewire-widget-conversion.md](raccolta-storie-e-requisiti.md#livewire-widget-conversion-0245a07aa2) — puntatore al canone
- [livewire-widget-architecture.md](raccolta-storie-e-requisiti.md#livewire-widget-architecture-e6c9bc4da1)
- [livewire-widget-brainstorming.md](raccolta-storie-e-requisiti.md#livewire-widget-brainstorming-c8b308bfea)
- [livewire-widget-decision-log.md](raccolta-storie-e-requisiti.md#livewire-widget-decision-log-ffde0d1b90)
- [livewire-widget-epics.md](raccolta-storie-e-requisiti.md#livewire-widget-epics-84ca95e082)
- [livewire-widget-prd.md](raccolta-storie-e-requisiti.md#livewire-widget-prd-33d155a459)
- [livewire-widget-product-brief.md](raccolta-storie-e-requisiti.md#livewire-widget-product-brief-c720f95d37)
- [livewire-widget-project-context.md](raccolta-storie-e-requisiti.md#livewire-widget-project-context-17f32edc3e)
- [livewire-widget-tech-spec.md](raccolta-storie-e-requisiti.md#livewire-widget-tech-spec-ad798516f2)
- [livewire-widget-ux.md](raccolta-storie-e-requisiti.md#livewire-widget-ux-66994ff207)

## Successo

- [x] Inventario completo del modulo (1 classe trovata, verificata riga per riga)
- [x] Verifica montaggio in tutto il repo, non solo nel modulo (provider, blade, rotte, Folio/Volt)
- [x] Nessun widget nuovo proposto senza prima verificare l'esistenza di un gemello
- [x] Nessuna story di conversione creata (zero candidati reali)


<a id="livewire-widget-architecture-e6c9bc4da1"></a>

## Architecture — Cms

Fonte `bmad/livewire-widget-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget architecture"
issues: []
discussions: []
title: "Architecture — Cms"
type: architecture
module: Cms
related:
  - ./livewire-widget-prd.md
status: draft
~~~

</details>

# Architecture Cms

Show = Livewire pagina. Widget = blocks (calendar). Categorie diverse.


<a id="livewire-widget-brainstorming-c8b308bfea"></a>

## Brainstorming — Cms

Fonte `bmad/livewire-widget-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget brainstorming"
issues: []
discussions: []
title: "Brainstorming — Cms"
type: brainstorming
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# Brainstorming

Scartato: “tutto Livewire → widget”.


<a id="livewire-widget-conversion-0245a07aa2"></a>

## Conversione Livewire → widget — Cms

Fonte `bmad/livewire-widget-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget conversion"
issues: []
discussions: []
title: "Conversione Livewire → widget — Cms"
type: pointer
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# Cms — canone

SSoT: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195). `Page/Show` è pagina FO, **non** widget KPI.


<a id="livewire-widget-decision-log-ffde0d1b90"></a>

## Decision log — Cms

Fonte `bmad/livewire-widget-decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget decision log"
issues: []
discussions: []
title: "Decision log — Cms"
type: decision-log
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# Decision log

## [2026-09-21] Show non è widget

Docs only. Nessuna story di conversione.


<a id="livewire-widget-epics-84ca95e082"></a>

## Epics — Cms Livewire

Fonte `bmad/livewire-widget-epics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget epics"
issues: []
discussions: []
title: "Epics — Cms Livewire"
type: epics
module: Cms
related:
  - ../stories/0008-cms-page-show-not-widget.story.md
~~~

</details>

# Epic 12

Nessuna conversione. Story 12.1 fissa il verdetto (gate anti-scope-creep).


<a id="livewire-widget-prd-33d155a459"></a>

## PRD — Cms

Fonte `bmad/livewire-widget-prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget prd"
issues: []
discussions: []
title: "PRD — Cms"
type: prd
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# PRD Cms

### FR-C001 [MUST] Page/Show non diventa XotBaseWidget.
### FR-C002 [MUST] Blocks calendar restano FQCN widget già usati.


<a id="livewire-widget-product-brief-c720f95d37"></a>

## Product brief — Cms

Fonte `bmad/livewire-widget-product-brief.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget product brief"
issues: []
discussions: []
title: "Product brief — Cms"
type: product-brief
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# Brief

Non forzare Page/Show in widget. Metrica: zero KPI widget “pagina cms” in dashboard.


<a id="livewire-widget-project-context-17f32edc3e"></a>

## Project context — Cms page

Fonte `bmad/livewire-widget-project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget project context"
issues: []
discussions: []
title: "Project context — Cms page"
type: constitution
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# Context Cms

Cms pubblica pagine. Show è il rendering FO, non chrome `/admin`.


<a id="livewire-widget-tech-spec-ad798516f2"></a>

## Tech spec — Cms

Fonte `bmad/livewire-widget-tech-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget tech spec"
issues: []
discussions: []
title: "Tech spec — Cms"
type: tech-spec
module: Cms
related:
  - ./livewire-widget-prd.md
status: draft
~~~

</details>

# Tech spec Cms

Nessun file PHP da toccare in questa campagna widget.


<a id="livewire-widget-ux-66994ff207"></a>

## UX — Cms

Fonte `bmad/livewire-widget-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget ux"
issues: []
discussions: []
title: "UX — Cms"
type: ux-design
module: Cms
related:
  - ./livewire-inventory.md
status: draft
~~~

</details>

# UX

FO page invariata.


<a id="completion-plan-9f2d1a600b"></a>

## Piano di completamento — Cms

Fonte `bmad/plans/completion-plan.md`

# Piano di completamento — Cms

## Scopo
Gestire pagine, blocchi, localizzazione e rendering Folio/Blade come contenuto composabile dell'applicazione.

## Piano BMAD

1. Ricostruire il percorso pagina: risoluzione, schema blocchi, localizzazione, tema e rendering.
2. Consolidare contratti e Actions, mantenendo separata la presentazione dalle decisioni di dominio.
3. Verificare blocchi di navigazione, traduzioni, preview e fallback senza API deprecate.
4. Completare `SettingPage` e `CmsConfigData` come superficie sicura e minima.
5. Chiudere gate PHPStan, PHPMD, PHP Insights, Pest e verifica Folio/tema.

## Criteri di accettazione
Una pagina localizzata risolve lo stesso contenuto nel tema attivo, i blocchi hanno input/output verificabili e le regressioni di routing sono coperte.


<a id="project-context-ea3f0ed968"></a>

## Project context — Cms

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context — Cms"
type: constitution
module: Cms
track: bmad-method
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, cms]
qmd: "project context cms costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione — Cms

Far gestire a ogni comune pagine, menu, blocchi e contenuti di servizio localizzati.

## Utenti

editor CMS, guest, tenant admin

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](raccolta-storie-e-requisiti.md#bmad-planning-225477bf64)
- [bmad-brainstorming.md](raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](../../bmad/filament-blueprint.md)


<a id="status-bce3bf3dd4"></a>

## Status

Fonte `bmad/status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "status"
issues: []
discussions: []
title: "Status"
type: note
status: draft
updated: 2026-10-06
tags: [docs, cms, bmad]
~~~

</details>

# Cms — Status BMAD
- Docs inventario: docs/ molto ricco (stories, architecture, components, wiki).
- PHPStan: file `phpstan-baseline.neon` presente; non corretto, stato documentato.
- Wiki scopo: docs/wiki/scopo.md creato.
- Stato: documentato, non risolto.


<a id="story-cms-folio-locale-auth-redirect-dev-e6b0c1a0cf"></a>

## Development record — localized Folio guest redirects

Fonte `bmad/stories/STORY-CMS-FOLIO-LOCALE-AUTH-REDIRECT.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Development record — localized Folio guest redirects"
type: implementation-record
status: verified
created: 2026-09-27
updated: 2026-09-27
tags: [bmad, folio, auth, locale, verification]
qmd: "localized auth redirects Folio bootstrap redirectGuestsTo implementation and tests"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/383"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/392"
related:
  - ./STORY-CMS-FOLIO-LOCALE-AUTH-REDIRECT.md
~~~

</details>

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
- JSON guest request returns 401 without a browser redirect.
- FixCity full suite, PHPStan Modules, Pint, wiki gate, Blade cache.
- Chromium follows guest wizard entry through the localized login at responsive
  viewports and checks the localized footer without overflow or JS errors.

Run tests with the disposable SQLite schema procedure documented in the FixCity
footer Second Brain handoff; do not replace secrets or edit `.env.testing`.


<a id="story-cms-folio-locale-auth-redirect-a3f993e8dd"></a>

## Folio guests keep the requested locale on authentication redirects

Fonte `bmad/stories/STORY-CMS-FOLIO-LOCALE-AUTH-REDIRECT.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Folio guests keep the requested locale on authentication redirects"
type: story
status: done
module: Cms
created: 2026-09-27
updated: 2026-09-27
tags: [bmad, folio, localization, authentication, fixcity]
qmd: "Folio guest auth redirect preserves requested locale en it login route"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/383"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/392"
related:
  - ../../folio-routing-locale.md
  - ../../locale-prefix-e2e-rule.md
  - ../../../../Fixcity/docs/bmad/gap-analysis.md
~~~

</details>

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
`SetFolioLocale`. Il fallback costruisce il path con la stessa locale, mai con la
route nominata `login` che usa la lingua predefinita. Test di regressione nel
modulo owner FixCity: `tests/Feature/Pages/TicketGuestLocaleRedirectTest.php`.

## Verifica

- Pest: redirect IT/EN e conservazione di `url.intended` + 401 JSON, 3 casi / 15
  asserzioni.
- Suite completa FixCity: 372 test / 1.585 asserzioni.
- Chromium end-to-end: `/it|en/tickets/create` da guest termina sul login
  localizzato; copy/footer e link corretti a 320/768/1440 px, nessun overflow o
  errore JavaScript.

Correzione verificata 2026-10-13 (DCP-35 S4): lo stato attuale di `/it/tickets/create` e `/en/tickets/create` per un ospite è `200` senza redirect (curl): `tickets.create.json` non ha la chiave `middleware` in nessuna delle tre copie. I criteri 1 e 2 valgono solo per pagine protette con `auth`; il test `Modules/Fixcity/tests/Feature/Pages/TicketGuestLocaleRedirectTest.php` (che chiede il redirect su `/{it,en}/tickets/create`) oggi fallisce 3 casi su 3 (`pest` del 2026-10-13: «Expected response status code [401] but received 200» e `assertRedirect` non soddisfatto): è obsoleto o va riallineato alla decisione sull'`auth` di `tickets.create`.

Aggiornamento 2026-10-13 14:05 UTC: la chiave `"middleware": ["auth"]` e' stata ripristinata in `config/local/fixcity/.../tickets.create.json` (D17, DCP-42). Un ospite riceve ora 302 `/it/auth/login` e `/en/auth/login`; `TicketGuestLocaleRedirectTest` passa (6 test, 28 asserzioni con gli altri due file). Le copie `Modules/Fixcity/config` ed `eu` non hanno ancora la chiave.


<a id="multiple-records-cms-story-204624cbc0"></a>

## CMS Duplicate Slug Error Fix

Fonte `bmad/stories/multiple-records-cms.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: CMS Duplicate Slug Error Fix
document_type: story
status: done
date: 2026-10-06
type: story
updated: 2026-10-06
tags: [docs, cms, bmad]
qmd: "cms multiplerecordsfoundexception fix cms"
~~~

</details>

# CMS MultipleRecordsFoundException Fix

Root cause: `HasBlocks::getBlocksBySlug()` used `sole()` without catching
`MultipleRecordsFoundException`; 2 DB records matched slug.

Fix: try/catch around `sole()`; throws `RuntimeException` with ids/slugs
listed; `ModelNotFoundException` returns `[]`.

Source: `Modules/Cms/app/Models/Traits/HasBlocks.php:124`

Second Brain: document in docs/bmad/stories/ + log to wiki.


<a id="phpstan-swarm-bucket-grandi-story-465ff9e2ad"></a>

## PHPStan swarm bucket grandi — Cms

Fonte `bmad/stories/phpstan-swarm-bucket-grandi.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: cms-phpstan-swarm-bucket-grandi
title: PHPStan swarm bucket grandi — Cms
status: done
module: Cms
start_errors: 78
end_errors: 0
updated: 2026-10-20
qmd: "cms phpstan variable.unused alreadyNarrowedType GetStyleClass BlockData swarm"
# Facts GateGuard: (1) Non duplica multiple-records-cms né STORY-CMS-FOLIO-*; è la story lane PHPStan bucket grandi. (2) Link da docs/bmad/decision-log.md e README modulo. (3) Nuova perché lo scope TSV/wave è distinto dalle story Folio/records. (4) User: «Aggiorna/crea UNA story per modulo in docs/bmad/stories/».
type: story
tags: [docs, cms, bmad]
~~~

</details>

# Cms — PHPStan swarm (bucket grandi)

## Scopo del modulo
CMS pagine/blocchi Folio+Volt, Appearance (footer/headernav), Actions di tema/vista, DTO Wireable.

## Inventario TSV (start)
| identifier | count |
|---|---|
| variable.unused | 72 |
| staticMethod.impossibleType | 4 |
| staticMethod.alreadyNarrowedType | 2 |
| **totale** | **78** |

## Famiglie → scopo → causa → fix

1. **variable.unused** — smoke su Action/Page/Policy/Component con assegnazione non letta.
   Fix (file freddi): assert proprietà (`FooterData::$view`, `BlockData` collection count, `toLivewire`), rimozione assert tautologici `::class`.

2. **alreadyNarrowedType** (`GetStyleClassActionTest`) — `assertSame(FQCN, $action::class)` sempre vero; sostituito con `new` / `method_exists('execute')` coerenti con lo scopo del test.

3. **impossibleType** (Volt Password/Verify) — path TSV; alcuni file HOT o già toccati da altre lane: SKIP se mtime &lt; 120s.

## Verifica
Chunk ≤10 file dai path TSV, `flock -w 1800 /tmp/phpstan-gate.lock`, solo `laravel/phpstan.neon`.

## Note
- Mai ignore/baseline.
- HOT skip: ResolvePageDataTest, BaseModelTest (e altri se concurrent).
- Link: [testing](raccolta-verifiche-parte-a.md#testing-c7f6993de0), [bmad-variable-unused](raccolta-storie-e-requisiti.md#bmad-variable-unused-55bc452b57)


<a id="setting-page-campi-reali-story-47a083e70a"></a>

## SettingPage di Cms: il tema del sito pubblico

Fonte `bmad/stories/setting-page-campi-reali.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SettingPage di Cms: il tema del sito pubblico"
status: done
module: Cms
type: story
qmd: "Cms SettingPage tema pub_theme xra ConfigData Select temi installati"
related:
  - ../../../../Xot/docs/bmad/stories/setting-page-campi-reali.story.md
~~~

</details>

# SettingPage di Cms: il tema del sito pubblico

## Fase BMAD

Build, dentro la story madre di Xot [setting-page-campi-reali](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#setting-page-campi-reali-story-47a083e70a).
Richiesta dell'utente (testuale): "nei SettingPage il metodo getFormSchema non puo restituire [] in ogni modulo c'e'
qualcosa da settare.. per esempio nel cms potevi configurare quale tema utilizzare".

## Cosa si configura davvero

| Campo | Default | Chi lo legge | Decisione |
|-------|---------|--------------|-----------|
| `pub_theme` | `''` (nessun default oggi: `XotData::$pub_theme` e' obbligatorio) | `XotData::make()->pub_theme`, usato da `CmsServiceProvider` e dai percorsi di viste e asset di `XotData` | Select dei temi installati |
| `register_pub_theme` | `false` (come `XotData`) | `CmsServiceProvider::register()` e `boot()` | Toggle |

Entrambi vivono nel file `xra` del tenant, quello che `XotData` legge. Un `cms.php` non avrebbe cambiato il tema
effettivo: per questo `CmsConfigData::tenantConfigName()` ritorna `xra` e la pagina ne ripete il valore in
`getConfigName()`. Il merge di `SaveTenantConfigAction` conserva le altre chiavi del file.

## Lasciato fuori

- `adm_theme`: nessuno chiama `registerNamespaces('adm_theme')` e `register_adm_theme` non ha lettori; le due Action che
  costruiscono nomi `adm_theme::` (`GetStyleClassAction`, `GetViewThemeByViewAction`) non hanno chiamanti. Il valore del
  tenant locale (`AdminLTE`) non corrisponde a nessun tema installato: una Select lo avrebbe rifiutato al primo salvataggio.
- `disable_frontend_dynamic_route`: l'unico lettore e' la proprieta' di `XotData`, nessun codice la consulta.
- `page_middleware_allowlist` e `container0_models`: superficie di sicurezza, restano nel config del modulo.

## Perche' una Select e non un campo di testo

Un tema inesistente fa cercare viste in `Themes/<nome>/resources/views` che non c'e'. `ListInstalledThemesAction`
elenca le cartelle di `Themes/` con `resources/views` (esclude `Themes/public`), quindi il form non puo salvare un
nome che rompa il boot.

## Verifica

- Pest `Modules/Cms/tests/Unit/Datas/CmsConfigDataTest.php`: 5 test, 11 asserzioni. RED prima (4 falliti, classi
  mancanti), GREEN dopo. Cartella `tests/Unit/Datas` intera: 52 passati.
- PHPStan livello max sui 4 file toccati: 0 errori. Pint: passed.
- Prova del funzionamento: il test confronta le chiavi dello schema con le proprieta' pubbliche della Data e controlla che
  `Four` sia installato e `public`/`AdminLTE` no.

## Coordinamento

Il batch di Codex del 2026-11-04 (20:31) aveva messo `pub_theme` e `adm_theme` come campi di testo anche nella
SettingPage di Xot. Il tema pubblico ha un solo proprietario, Cms; Xot tiene i flag di `xra` che non sono temi.


<a id="bmad-brainstorming-e796c49dcf"></a>

## BMAD Brainstorming — Cms

Fonte `bmad-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Brainstorming — Cms"
type: bmad-brainstorming
status: synthesized
module: Cms
track: bmad-method
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, cms]
qmd: "bmad brainstorming cms perche insight rischi"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Domanda guida

Come evitare che i blocchi CMS diventino una seconda homepage hardcoded nel tema?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **Cms**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** editor CMS, guest, tenant admin
- **Cosa:** Far gestire a ogni comune pagine, menu, blocchi e contenuti di servizio localizzati.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/Cms/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `bmad-method` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in Cms | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming — come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **Cms** e: Far gestire a ogni comune pagine, menu, blocchi e contenuti di servizio localizzati.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](raccolta-storie-e-requisiti.md#bmad-planning-225477bf64) — eseguire la Wave 1 e aggiornare il decision-log owner.

## Iniziativa Head Sixteen

Per l'adozione del componente Head Cms nel tema Sixteen, il brainstorming multi-tecnica e' nel report owner del tema: [front-office-readiness-brainstorming.md](../../../Themes/Sixteen/docs/bmad/front-office-readiness-brainstorming.md). Le decisioni approvate e la D-7 ancora aperta sono raccolte nella [GitHub discussion #93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93) e nel [piano di adozione Head](../../bmad/head-component-adoption-plan.md).

## Sessione 85: D-7 e pagine non tradotte (2026-11-12)

Evidenze: diff dell'head su 128 URL in [head-sixteen-layout-migration](../../stories/head-sixteen-layout-migration.story.md); misura sul blog in [untranslated-detail-pages-indexing](raccolta-storie-e-requisiti-parte-c.md#untranslated-detail-pages-indexing-story-d24b3b7cbd). Decisioni e alternative scartate: [discussion #95](https://github.com/laraxot/theme_sixteen_fila5/discussions/95). Le due decisioni **si influenzano** e vanno prese insieme.

### Matrice delle opzioni (1 = peggio, 3 = meglio)

| Criterio | D-7 (a) canonical + hreflang anche su `noindex` | D-7 (b) restringere `LG-03`/`LG-04` | F-07 (A) lingue «scritte» ai modelli traducibili | F-07 (B) solo `noindex` + `lang` | F-07 (D) redirect all'italiano |
|---|---|---|---|---|---|
| Parita' con il vecchio head | 3 | 1 | n/a | n/a | n/a |
| Rischio SEO | 2 | 2 | 3 | 2 | 2 |
| Accessibilita' (lingua dichiarata) | n/a | n/a | 3 | 2 | 3 |
| Sforzo | 2 | 3 | 1 | 3 | 1 |
| Reversibilita' | 3 | 3 | 2 | 3 | 1 |
| Effetto sul gate go-live | chiude `LG-03`/`LG-04` | chiude per ridefinizione | nessuno diretto | nessuno diretto | nessuno diretto |

Lettura: D-7 (a) + F-07 (A) e' la coppia coerente (la regola «scritto o no» decide quali pagine sono `noindex`, e la D-7 decide se anche quelle portano canonical e hreflang). D-7 (b) + F-07 (B) e' la coppia veloce, con due regole diverse per `Page` e modelli.

### Reverse brainstorming: come rompere di nuovo la parita'

1. Aggiungere un nuovo modello pubblico (evento, servizio) senza passarlo dal contratto delle lingue «scritte».
2. Cambiare `noindex_paths` nel tenant senza rilanciare lo sweep.
3. Aggiornare `laravel/head` senza un diff su 128 URL.
4. Spostare il controllo `LG-03`/`LG-04` sulle sole pagine indicizzabili e scordare che le pagine `noindex` erano il motivo.

Prevenzione: test da file nel modulo che confronta le lingue «scritte» di ogni modello pubblico, e lo sweep dell'head come strumento versionato ([piano di hardening](../../../Themes/Sixteen/docs/plans/front-office-hardening-plan.md), onda 3).


<a id="bmad-planning-225477bf64"></a>

## BMAD Planning — Cms

Fonte `bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning — Cms"
type: bmad-planning
status: active
module: Cms
track: bmad-method
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, cms]
qmd: "bmad planning cms scopo onde filament"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Far gestire a ogni comune pagine, menu, blocchi e contenuti di servizio localizzati.

## Perché questo owner

- **Utenti:** editor CMS, guest, tenant admin
- **Track BMAD:** `bmad-method`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- authoring Page/Section/Menu
- preview/publish
- locale fallback
- cache invalidation

### Out
- logica Ticket
- theme ownership delle view Folio

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Contratto blocchi header/footer/home | Cms + Sixteen |
| 2 | Preview/publish + cache | Cms |
| 3 | Isolamento tenant evidence | Cms + Tenant |

## Filament blueprint

Resource/widget di competenza:

- PageResource
- SectionResource
- MenuResource

Dettaglio contratto: [filament-blueprint.md](../../bmad/filament-blueprint.md).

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

## Iniziativa: Head Cms per Sixteen

Il Cms possiede il renderer Head e le policy SEO condivise; Sixteen passa contesto semantico e mantiene solo markup e comportamento visuale propri. Il piano specifico e' [head-component-adoption-plan.md](../../bmad/head-component-adoption-plan.md), coordinato con la [readiness Sixteen](../../../Themes/Sixteen/docs/bmad/front-office-production-readiness-plan.md).

- Decisioni PO registrate: D-1…D-6 nella [story Head](../../stories/head-sixteen-layout-migration.story.md) e nella [discussion #93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93).
- D-7 resta aperta: comportamento canonical/hreflang sulle pagine `noindex`; non dichiarare chiusa la parita' finche' il PO non decide.
- Filament Blueprint: nessun Resource Head nuovo; restano validi i contratti Page/Section/Menu.
- Le story esistenti sono in corso e restano la traccia esecutiva: [migrazione](../../stories/head-sixteen-layout-migration.story.md) e [chiusura parita'](raccolta-storie-e-requisiti-parte-c.md#head-sixteen-parity-closeout-story-c9e9efafb0). Nessuna story duplicata.


<a id="bmad-remaining-work-1595bb0913"></a>

## Cms Module — BMAD Stories & Remaining Work

Fonte `bmad-remaining-work.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms Module — BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md", "laravel/Modules/Cms/docs/"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, cms, module, stories, remaining-work]
related:
  - ../../../../docs/second-brain/project/bmad-architecture.md
  - ../../../../docs/second-brain/project/bmad-stories.md
status: draft
qmd: "cms module   bmad stories & remaining work cms"
~~~

</details>

# Cms Module — BMAD Stories & Remaining Work

## Module Overview
The Cms module provides page and block composition, CMS slug routing, and dynamic content rendering for the FixCity platform.

## Module Architecture
- **Core pattern**: QueueableAction, no controllers, no services
- **Key components**: Pages, Blocks, Slugs, Folio integration, Volt components
- **Quality gates**: All must pass PHPStan level 10

## Remaining Work (BMAD Brainstorming)

### Critical / High Priority
1. **PHPStan Zero Verification** — Confirm all CMS contracts pass level 10
2. **Page/Block Composition** — Verify block rendering and CMS JSON structure
3. **Slug Routing** — Ensure Folio + CMS slug resolution works correctly

### Medium Priority
4. **Module Documentation** — Document CMS page/block architecture and Folio integration
5. **Test Coverage** — Add unit and integration tests for CMS rendering
6. **Front-Office Integration** — Verify CMS blocks work with Sixteen theme blocks

### Low Priority / Polish
7. **Performance Optimization** — Review CMS rendering performance
8. **Configuration Documentation** — Document CMS configuration options

## Verification Status
- PHPStan: ✅ Level 10, 0 errors (verified 2026-10-26)
- Module docs: 📋 Partial (needs BMAD architecture, story files, gate files)
- Test coverage: 📋 Needs verification
- BMAD stories: 📋 Needs module-specific story files

## Next Actions
1. Create module-specific story files in `laravel/Modules/Cms/docs/stories/`
2. Verify all contracts pass PHPStan level 10
3. Add integration tests for CMS rendering
4. Create gate files for any open stories


<a id="bmad-variable-unused-55bc452b57"></a>

## Cms — PHPStan variable.unused BMAD

Fonte `bmad-variable-unused.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms — PHPStan variable.unused BMAD"
type: note
status: draft
updated: 2026-10-20
tags: [docs, cms]
qmd: "cms   phpstan variable.unused bmad cms"
~~~

</details>

# Cms — PHPStan variable.unused BMAD

**Module purpose:** CMS blocks/themes, style classes, footer/header config; production = actions/datas, tests = unit actions + datas.

**Why variables dead:** Empty test closures (instantiate-only skeleton) after merge; variables `$action`, `$blockData` assigned but never asserted.

**Fix applied:** Removed dead assignments (`$action =`, `$blockData =`) and kept minimal `new Class;` where instantiation is the test intent.

**Files edited (random order):**
1. `tests/Unit/Actions/GetStyleClassActionTest.php`
********


<a id="completion-backlog-ccc3d56ca6"></a>

## Cms — completion backlog

Fonte `completion-backlog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms — completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, cms]
qmd: "cms   completion backlog cms"
~~~

</details>

# Cms — completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers Folio/Volt pages, menus, themes, CMS JSON blocks and public page resolution.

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


<a id="content-management-108c64fa59"></a>

## content management

Fonte `development/roadmap/features/content-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content management"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione Contenuti CMS

## Stato
- **Completamento**: 85%
- **Priorità**: Alta
- **Ultimo Aggiornamento**: 30 Aprile 2025

## Task da Completare

### 1. Struttura Base Contenuti (100%)
- [x] Modelli di contenuto
- [x] Relazioni tra contenuti
- [x] Versionamento contenuti
- [x] Workflow approvazione

### 2. Editor WYSIWYG (100%)
- [x] Integrazione TinyMCE
- [x] Upload immagini inline
- [x] Formattazione avanzata
- [x] Shortcode personalizzati

### 3. Gestione Media (100%)
- [x] Upload multiplo
- [x] Organizzazione in cartelle
- [x] Ridimensionamento automatico
- [x] Ottimizzazione immagini

### 4. Ottimizzazione SEO (40%)
- [x] Meta tag base
- [ ] Schema.org markup
- [ ] Sitemap XML automatica
- [ ] Analisi contenuti SEO

## Implementazione

### Struttura Contenuti
La struttura dei contenuti è implementata utilizzando il pattern Repository con supporto per il versionamento. Ogni modifica viene tracciata e può essere ripristinata.

```php
// Esempio di implementazione
namespace Modules\Cms\Repositories;

class ContentRepository
{
    public function createVersion(Content $content): ContentVersion
    {
        // Implementazione
    }

    public function restoreVersion(ContentVersion $version): Content
    {
        // Implementazione
    }
}
```

### Editor WYSIWYG
L'editor WYSIWYG è integrato con TinyMCE e supporta:
- Upload di immagini direttamente nell'editor
- Shortcode personalizzati per componenti dinamici
- Formattazione avanzata con controllo di stile

### Gestione Media
Il sistema di gestione media supporta:
- Upload multiplo con drag & drop
- Organizzazione in cartelle e tag
- Ridimensionamento automatico e generazione thumbnail
- Ottimizzazione delle immagini per il web

### Ottimizzazione SEO (in corso)
- I meta tag base sono già implementati
- Schema.org markup è in fase di implementazione
- La generazione automatica della sitemap è pianificata
- L'analisi dei contenuti SEO è pianificata

## Metriche Target
- Tempo di caricamento pagina: < 1s
- Punteggio PageSpeed: > 90
- Punteggio SEO: > 90
- Usabilità editor: > 95% soddisfazione utenti

## Prossimi Passi
1. Implementare Schema.org markup
2. Sviluppare generazione automatica sitemap
3. Integrare analisi contenuti SEO
4. Testare performance con contenuti reali

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Frontend Integration](raccolta-storie-e-requisiti.md#frontend-integration-a7ab4b0e13)
- [Multilingual Support](raccolta-storie-e-requisiti.md#multilingual-support-c6e922ed7d)
- [Performance Optimization](raccolta-storie-e-requisiti.md#optimization-3e9a7cf8cc)

## Collegamenti tra versioni di content-management.md
* [content-management.md](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
* [content-management.md](laravel/modules/cms/docs/roadmap/features/content-management.md)


<a id="documentation-f9ab38175a"></a>

## documentation

Fonte `development/roadmap/features/documentation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "documentation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "documentation"
issues: []
discussions: []
status: draft
~~~

</details>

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
- [x] Guida utenti

### 3. Esempi Completi (40%)
- [x] Esempi base
- [ ] Esempi avanzati
- [ ] Tutorial step-by-step
- [ ] Casi d'uso reali

### 4. Documentazione API (30%)
- [x] Struttura base API
- [ ] Documentazione endpoint
- [ ] Esempi richieste/risposte
- [ ] Swagger/OpenAPI

## Implementazione

### Struttura Base
La documentazione è organizzata seguendo una struttura chiara:
- Cartella `docs` principale con README e guide generali
- Sottocartelle per argomenti specifici
- Collegamenti bidirezionali tra documenti correlati
- Formattazione markdown con esempi di codice

### Guide Principali
Le guide principali coprono tutti gli aspetti fondamentali:
- Guida all'installazione con requisiti e passi dettagliati
- Guida alla configurazione con opzioni e best practices
- Guida per sviluppatori con architettura e API
- Guida per utenti con istruzioni operative

```markdown
# Guida Installazione

## Requisiti
- PHP 8.2+
- Laravel 12.x
- Filament 3.x
- MySQL 8.0+

## Passi
1. Clonare il repository
2. Installare le dipendenze
3. Configurare l'ambiente
4. Eseguire le migrazioni
```

### Esempi Completi (in corso)
Gli esempi base sono già implementati:
- Creazione di un nuovo tipo di contenuto
- Personalizzazione template
- Implementazione widget

Gli esempi avanzati, tutorial e casi d'uso sono in fase di sviluppo.

### Documentazione API (in corso)
La struttura base dell'API è documentata:
- Autenticazione e autorizzazione
- Formato richieste e risposte
- Gestione errori

La documentazione dettagliata degli endpoint, esempi e Swagger/OpenAPI sono in fase di sviluppo.

## Metriche Target
- Copertura funzionalità: 100%
- Aggiornamento: < 1 settimana dal rilascio
- Feedback utenti: > 90% soddisfazione
- Completezza esempi: > 95%

## Prossimi Passi
1. Sviluppare esempi avanzati
2. Creare tutorial step-by-step
3. Documentare tutti gli endpoint API
4. Implementare Swagger/OpenAPI

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Content Management](raccolta-storie-e-requisiti.md#content-management-108c64fa59)
- [Frontend Integration](raccolta-storie-e-requisiti.md#frontend-integration-a7ab4b0e13)
- [Filament Integration](raccolta-storie-e-requisiti.md#filament-integration-51554b44e7)

## Collegamenti tra versioni di documentation.md
* [documentation.md](docs/rules/documentation.md)
* [documentation.md](laravel/modules/xot/docs/documentation.md)
* [documentation.md](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#documentation-9fc6402b60)
* [documentation.md](raccolta-storie-e-requisiti-parte-b.md#documentation-940e9d4321)


<a id="filament-integration-51554b44e7"></a>

## filament integration

Fonte `development/roadmap/features/filament-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament integration"
issues: []
discussions: []
status: draft
~~~

</details>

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
- [x] Preview contenuti

### 3. Form Avanzati (100%)
- [x] Editor WYSIWYG integrato
- [x] Upload media
- [x] Selezione relazioni
- [x] Validazione avanzata

### 4. Ottimizzazione UX Admin (40%)
- [x] Tema personalizzato
- [ ] Filtri avanzati
- [ ] Bulk actions
- [ ] Wizard creazione contenuti

## Implementazione

### Risorse Base
Le risorse Filament sono implementate seguendo le best practices del modulo Xot:
- Resource per contenuti con supporto per versionamento
- Resource per media con preview e metadati
- Resource per menu con drag-and-drop
- Resource per utenti con gestione ruoli e permessi

```php
// Esempio di implementazione Resource
namespace Modules\Cms\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;

class ContentResource extends XotBaseResource
{
    public static function getFormSchema(): array
    {
        return [
            'title' => Forms\Components\TextInput::make('title')
                ->required(),
            'slug' => Forms\Components\TextInput::make('slug')
                ->required(),
            'content' => Forms\Components\RichEditor::make('content')
                ->required(),
        ];
    }
}
```

### Widget Personalizzati
I widget personalizzati sono implementati estendendo XotBaseWidget:
- Dashboard widgets con statistiche in tempo reale
- Widget statistiche contenuti con grafici
- Widget attività recenti con polling automatico
- Widget preview contenuti con rendering in tempo reale

```php
// Esempio di implementazione Widget con polling
namespace Modules\Cms\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Filament\Widgets\Concerns\CanPoll;

class RecentActivitiesWidget extends XotBaseWidget
{
    use CanPoll;

    protected static ?string $pollingInterval = '30s';

    // Implementazione
}
```

### Form Avanzati
I form avanzati sono implementati utilizzando i componenti Filament:
- Editor WYSIWYG integrato con TinyMCE
- Upload media con preview e crop
- Selezione relazioni con ricerca e filtri
- Validazione avanzata con messaggi personalizzati

### Ottimizzazione UX Admin (in corso)
- Tema personalizzato con branding il progetto
- Filtri avanzati in fase di implementazione
- Bulk actions pianificate
- Wizard creazione contenuti pianificato

## Metriche Target
- Tempo medio per creare contenuto: < 2 min
- Tempo medio per modificare contenuto: < 1 min
- Soddisfazione utenti admin: > 90%
- Tempo di caricamento pannello: < 500ms

## Prossimi Passi
1. Implementare filtri avanzati
2. Sviluppare bulk actions
3. Creare wizard per creazione contenuti
4. Testare usabilità con utenti reali

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Content Management](raccolta-storie-e-requisiti.md#content-management-108c64fa59)
- [Frontend Integration](raccolta-storie-e-requisiti.md#frontend-integration-a7ab4b0e13)
- [XotBaseWidget](../../../xot/docs/filament/widgets/xot-base-widget.md)

## Collegamenti tra versioni di filament-integration.md
* [filament-integration.md](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-integration-386ac67919)
* [filament-integration.md](laravel/modules/cms/docs/roadmap/features/filament-integration.md)
* [filament-integration.md](raccolta-interfaccia-parte-b.md#filament-integration-565a2b0d77)


<a id="frontend-integration-a7ab4b0e13"></a>

## frontend integration

Fonte `development/roadmap/features/frontend-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frontend integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frontend integration"
issues: []
discussions: []
status: draft
~~~

</details>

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
- [x] Widget sidebar

### 3. Ottimizzazione Mobile (50%)
- [x] Layout responsive base
- [x] Menu mobile
- [ ] Ottimizzazione immagini per mobile
- [ ] Lazy loading avanzato

### 4. Accessibilità WCAG 2.1 (40%)
- [x] Contrasto colori
- [x] Etichette ARIA base
- [ ] Navigazione da tastiera
- [ ] Test screen reader

## Implementazione

### Template Base
I template base sono implementati utilizzando Folio e Blade, con supporto per:
- Layout responsive con Tailwind CSS
- Header e footer dinamici configurabili dall'admin
- Navigazione principale con supporto multilingua
- Breadcrumbs automatici basati sulla struttura del sito

```php
// Esempio di implementazione con Folio
<x-layout>
    <x-slot name="header">
        @include('cms::partials.header')
    </x-slot>

    <main>
        {{ $slot }}
    </main>

    <x-slot name="footer">
        @include('cms::partials.footer')
    </x-slot>
</x-layout>
```

### Componenti Riutilizzabili
I componenti riutilizzabili sono implementati come Blade Components:
- Card contenuti con supporto per vari layout
- Slider/Carousel con opzioni di configurazione
- Form di contatto con validazione e protezione CSRF
- Widget sidebar configurabili

### Ottimizzazione Mobile (in corso)
- Layout responsive base implementato con Tailwind CSS
- Menu mobile con animazioni e supporto touch
- Ottimizzazione immagini per mobile in fase di implementazione
- Lazy loading avanzato pianificato

### Accessibilità WCAG 2.1 (in corso)
- Contrasto colori conforme a WCAG 2.1 AA
- Etichette ARIA base implementate
- Navigazione da tastiera in fase di implementazione
- Test con screen reader pianificati

## Metriche Target
- Mobile Lighthouse Score: > 90
- Desktop Lighthouse Score: > 95
- Accessibilità Score: > 90
- Performance Score: > 90

## Prossimi Passi
1. Completare ottimizzazione immagini per mobile
2. Implementare lazy loading avanzato
3. Migliorare navigazione da tastiera
4. Eseguire test con screen reader

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Content Management](raccolta-storie-e-requisiti.md#content-management-108c64fa59)
- [Filament Integration](raccolta-storie-e-requisiti.md#filament-integration-51554b44e7)
- [Performance Optimization](raccolta-storie-e-requisiti.md#optimization-3e9a7cf8cc)


<a id="multilingual-support-c6e922ed7d"></a>

## multilingual support

Fonte `development/roadmap/features/multilingual-support.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "multilingual support"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "multilingual support"
issues: []
discussions: []
status: draft
~~~

</details>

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
- [x] Componenti tradotti

### 3. URL Localizzati (100%)
- [x] Prefisso lingua in URL
- [x] Slug localizzati
- [x] Redirect automatici
- [x] Gestione 404 multilingua

### 4. Ottimizzazione SEO Multilingua (60%)
- [x] Tag hreflang
- [x] Canonical URL
- [ ] Sitemap multilingua
- [ ] Schema.org multilingua

## Implementazione

### Struttura Traduzioni
La struttura delle traduzioni segue le best practices Laravel:
- File di traduzione organizzati per modulo e funzionalità
- Supporto per traduzioni nidificate
- Gestione fallback per lingue mancanti
- Interfaccia di traduzione per contenuti dinamici

```php
// Esempio struttura traduzioni
// lang/it/cms.php
return [
    'content' => [
        'title' => 'Titolo',
        'body' => 'Contenuto',
        'save' => 'Salva',
    ],
];

// Utilizzo
{{ __('cms.content.title') }}
```

### Interfaccia Multilingua
L'interfaccia multilingua è implementata con:
- Switcher lingua accessibile da ogni pagina
- Routing multilingua con prefisso lingua
- Middleware locale per impostare la lingua corrente
- Componenti UI tradotti automaticamente

```php
// Esempio middleware locale
namespace Modules\Cms\Http\Middleware;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        $locale = $request->segment(1);

        if (in_array($locale, config('app.available_locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
```

### URL Localizzati
Gli URL localizzati sono implementati seguendo la regola fondamentale di il progetto:
- Tutti gli URL includono il prefisso della lingua come primo segmento
- Gli slug sono localizzati per ogni lingua
- Redirect automatici alla lingua preferita dell'utente
- Gestione 404 con suggerimenti in altre lingue

```php
// Esempio generazione URL localizzati
route('pages.show', ['locale' => app()->getLocale(), 'slug' => $page->getTranslation('slug', app()->getLocale())]);

// Risultato: /it/pages/chi-siamo
```

### Ottimizzazione SEO Multilingua (in corso)
- Tag hreflang implementati per tutte le pagine
- Canonical URL configurati correttamente
- Sitemap multilingua in fase di implementazione
- Schema.org multilingua pianificato

```html
<!-- Esempio tag hreflang -->
<link rel="alternate" hreflang="it" href="https://<nome progetto>.it/it/pages/chi-siamo" />
<link rel="alternate" hreflang="en" href="https://<nome progetto>.it/en/pages/about-us" />
<link rel="canonical" href="https://<nome progetto>.it/it/pages/chi-siamo" />
```

## Metriche Target
- Tempo di cambio lingua: < 200ms
- Copertura traduzioni UI: 100%
- Copertura traduzioni contenuti: > 95%
- Punteggio SEO multilingua: > 90

## Prossimi Passi
1. Implementare sitemap multilingua
2. Sviluppare supporto Schema.org multilingua
3. Ottimizzare cache traduzioni
4. Testare performance con contenuti reali

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Content Management](raccolta-storie-e-requisiti.md#content-management-108c64fa59)
- [Frontend Integration](raccolta-storie-e-requisiti.md#frontend-integration-a7ab4b0e13)
- [Localizzazione URL](../../../Xot/docs/FOLIO_VOLT_ARCHITECTURE.md#localizzazione-degli-url)


<a id="optimization-3e9a7cf8cc"></a>

## optimization

Fonte `development/roadmap/performance/optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "optimization"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization"
issues: []
discussions: []
status: draft
~~~

</details>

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
- [ ] Indici database avanzati

### 3. Lazy Loading Componenti (40%)
- [x] Analisi componenti critici
- [ ] Implementazione lazy loading
- [ ] Caricamento asincrono
- [ ] Prioritizzazione contenuti

### 4. Ottimizzazione Assets (30%)
- [x] Minificazione CSS/JS
- [ ] Ottimizzazione immagini
- [ ] Implementazione CDN
- [ ] HTTP/2 Server Push

## Implementazione

### Caching Base
Il sistema di caching è implementato utilizzando il driver database:

```php
// Configurazione cache
'stores' => [
    'database' => [
        'driver' => 'database',
        'table' => 'cache',
        'connection' => null,
        'lock_connection' => null,
    ],
],

// Esempio utilizzo
Cache::remember('cms.menu.' . app()->getLocale(), 3600, function () {
    return Menu::with('items')->where('active', true)->get();
});
```

Le principali ottimizzazioni includono:
- Cache configurazione con `php artisan config:cache`
- Cache route con `php artisan route:cache`
- Cache view con `php artisan view:cache`
- Cache query frequenti con `remember` e `rememberForever`

### Ottimizzazione Query
Le query sono state ottimizzate con:
- Eager loading per relazioni frequenti
- Ottimizzazione join per ridurre il numero di query
- Utilizzo di query builder invece di Eloquent dove necessario
- Indici database per colonne frequentemente utilizzate

```php
// Prima
$pages = Page::all();
foreach ($pages as $page) {
    $page->author->name; // N+1 query
}

// Dopo
$pages = Page::with('author')->get();
foreach ($pages as $page) {
    $page->author->name; // Nessuna query aggiuntiva
}
```

### Lazy Loading Componenti (in corso)
L'analisi dei componenti critici è stata completata:
- Identificati componenti che possono essere caricati in modo asincrono
- Pianificata implementazione di lazy loading per componenti non critici
- Pianificato caricamento asincrono per dati non immediatamente visibili
- Pianificata prioritizzazione dei contenuti above-the-fold

### Ottimizzazione Assets (in corso)
La minificazione CSS/JS è implementata con:
- Webpack/Vite per bundling e minificazione
- Versioning per cache busting

Le altre ottimizzazioni sono in fase di implementazione:
- Ottimizzazione immagini con compressione e formati moderni (WebP)
- Implementazione CDN per asset statici
- HTTP/2 Server Push per risorse critiche

## Metriche Target
- Tempo di caricamento pagina: < 1s
- Punteggio PageSpeed: > 90
- Numero di query per pagina: < 10
- Dimensione media pagina: < 500KB

## Prossimi Passi
1. Completare ottimizzazione indici database
2. Implementare lazy loading componenti
3. Ottimizzare immagini con WebP e dimensioni responsive
4. Configurare CDN per asset statici

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti.md#roadmap-9733d1b51b)
- [Content Management](raccolta-storie-e-requisiti.md#content-management-108c64fa59)
- [Frontend Integration](raccolta-storie-e-requisiti.md#frontend-integration-a7ab4b0e13)
- [Best Practices Performance](raccolta-conoscenza.md#best-practices-85c42c903f)

## Collegamenti tra versioni di optimization.md
* [optimization.md](laravel/modules/xot/docs/roadmap/performance/optimization.md)
* [optimization.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#optimization-047c9988bc)
* [optimization.md](laravel/modules/cms/docs/roadmap/performance/optimization.md)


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

# Roadmap Modulo CMS

**Versione**: 2025.10
**Status**: ✅ PRODUCTION READY
**Priorità**: MEDIUM
**Allineamento**: Laravel 11.x/12-ready · Filament 4.x compatibile · PHPStan Level 9 ✅

**Quality Score**: 96/100 🏆

## 🎯 Validation Status

### PHPStan Level 9 - ✅ PASS
```
✅ 0 errors found in 101 files
✅ Type safety: 100%
✅ All models validated
✅ All resources validated
✅ All actions validated
```

### Code Quality Metrics
- **PHPStan Level**: 9/9 ✅
- **Type Safety**: 100% ✅
- **Strict Types**: 100% ✅
- **Documentation**: Complete ✅
- **Status**: Production Ready ✅

## ✅ Funzionalità Implementate (Current)

### Core Features - 100% Complete
1. **✅ Page Management System**
   - Page model with slug, title, description
   - Content blocks (content_blocks, sidebar_blocks, footer_blocks)
   - Soft deletes support
   - Audit trail (created_by, updated_by, deleted_by)
   - Factory and seeder support

2. **✅ Section Management**
   - Section model with blocks support
   - Multi-language translations
   - JSON block storage
   - HasBlocks trait for extensibility
   - SushiToJsons trait for data export

3. **✅ Menu System**
   - Menu model and management
   - Menu factory support
   - Navigation structure

4. **✅ Media Management**
   - Attachment model with disk enum
   - File upload handling
   - Disk configuration (AttachmentDiskEnum)
   - Media factory support

5. **✅ Page Content**
   - PageContent model
   - Content versioning capability
   - Factory support

### Filament Admin Panel - 100% Complete
1. **✅ Resources**
   - AttachmentResource - Media management
   - MenuResource - Navigation management
   - PageContentResource - Content editing
   - PageResource - Page CRUD operations
   - SectionResource - Section management

2. **✅ AdminPanelProvider**
   - Fully configured Filament panel
   - Resource registration
   - Permissions integration

### Data Layer - 100% Complete
1. **✅ Data Transfer Objects (DTOs)**
   - BlockData - Block configuration
   - FooterData - Footer structure
   - HeadernavData - Header navigation
   - LinkData - Link management
   - NavbarMenuData - Menu structure
   - ThemeData - Theme configuration

2. **✅ Actions**
   - GetStyleClassAction - Dynamic styling
   - GetViewThemeByViewAction - Theme resolution
   - SaveFooterConfigAction - Footer persistence
   - SaveHeadernavConfigAction - Header persistence

3. **✅ Models**
   - BaseModel - Foundation model
   - BaseModelLang - Multi-language support
   - BaseMorphPivot - Polymorphic relationships
   - BasePivot - Standard pivot tables
   - BaseTreeModel - Hierarchical data
   - Conf - Configuration storage
   - Module - Module management

### Integration - 100% Complete
1. **✅ Service Providers**
   - CmsServiceProvider - Core registration
   - EventServiceProvider - Event handling
   - FolioVoltServiceProvider - File-based routing
   - RouteServiceProvider - Route management

2. **✅ Configuration Files**
   - badge.php - Badge styling
   - button.php - Button configuration
   - fieldset.php - Form fieldsets
   - form.php - Form settings
   - input.php - Input configuration
   - navbar.php - Navigation config
   - panel.php - Admin panel
   - xra.php - Extended configuration

3. **✅ Factory & Testing**
   - MenuFactory
   - ModuleFactory
   - PageContentFactory
   - PageFactory
   - SectionFactory
   - Full test infrastructure

### Performance & Quality - 100% Complete
1. **✅ Code Quality**
   - PHPStan Level 9 compliance
   - Strict types enforced
   - Full PHPDoc coverage
   - PSR-12 code style

2. **✅ Development Tools**
   - PHPStan configuration
   - PHPMD ruleset
   - Rector configuration
   - Pint/PHP-CS-Fixer setup
   - GrumPHP hooks

## Funzionalità Future

### Content Management
1. **Pages**
   - Page builder
   - Template system
   - Version control

2. **Posts**
   - Post editor
   - Categories
   - Tags

3. **Media**
   - Media library
   - Image optimization
   - Video streaming

### Widget Management
1. **Base Widgets**
   - Text widget
   - Image widget
   - Video widget

2. **List Widgets**
   - Post list
   - Category list
   - Tag list

3. **Form Widgets**
   - Contact form
   - Newsletter
   - Search form

### SEO
1. **Meta Tags**
   - Title
   - Description
   - Keywords

2. **Sitemap**
   - XML sitemap
   - HTML sitemap
   - Priority control

3. **Schema Markup**
   - Article schema
   - Product schema
   - Organization schema

## Miglioramenti Pianificati

### Performance
1. **Content Delivery**
   - CDN integration
   - Cache control
   - Asset optimization

2. **Database**
   - Query optimization
   - Index management
   - Cache strategy

3. **Search**
   - Full-text search
   - Faceted search
   - Search analytics

### Developer Experience
1. **API**
   - REST API
   - GraphQL
   - Webhooks

2. **CLI**
   - Content commands
   - Media commands
   - Cache commands

3. **Testing**
   - Unit tests
   - Integration tests
   - E2E tests

### Integration
1. **Third Party**
   - Analytics
   - Social media
   - Marketing tools

2. **Module System**
   - Module discovery
   - Dependency management
   - Version control

3. **Deployment**
   - CI/CD integration
   - Environment management
   - Configuration

## Timeline

### Q1 2025
- Page builder
- Post editor
- Media library

### Q2 2025
- Widget system
- Form builder
- SEO tools

### Q3 2025
- API development
- CLI tools
- Testing framework

### Q4 2025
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
- [Laravel CMS](https://laravel.com/docs/12.x/cms)
- [Filament Documentation](https://filamentphp.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)

### Collegamenti Interni
- [Bottlenecks](raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)
## Note
- Le percentuali sono aggiornate mensilmente
- I dettagli specifici sono disponibili nelle sottocartelle
- Ogni task ha un file di dettaglio nella cartella roadmap

## Collegamenti tra versioni di roadmap.md
- [roadmap.md](bashscripts/docs/roadmap.md)
- [roadmap.md](raccolta-storie-e-requisiti-parte-b.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Gdpr/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Notify/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
- [roadmap.md](laravel/modules/dental/docs/roadmap.md)
- [roadmap.md](../../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-d.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Job/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
- [roadmap.md](../../../../Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
- [roadmap.md](../../../Tenant/docs/roadmap.md)
- [roadmap.md](../../../../Activity/docs/wiki/reference/raccolta-storie-e-requisiti-parte-b.md#roadmap-51abe96bc4)
- [roadmap.md](laravel/modules/patient/docs/roadmap.md)
- [roadmap.md](raccolta-storie-e-requisiti-parte-b.md#roadmap-51abe96bc4)
- [roadmap.md](laravel/themes/one/docs/roadmap.md)
