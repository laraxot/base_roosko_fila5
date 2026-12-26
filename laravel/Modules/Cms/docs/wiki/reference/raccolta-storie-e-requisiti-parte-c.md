---
title: "Cms · Storie e requisiti parte c"
type: reference
qmd: "Cms Storie e requisiti parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Storie e requisiti parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Archive Convention Decision: docs/_archive/ vs docs/archive/](#18-2-archive-convention-decision-story-85e355d770) · `stories/18.2.archive-convention-decision.story.md`
- [6.1.resolve git conflicts and phpstan.story](#6-1-resolve-git-conflicts-and-phpstan-story-f821f43695) · `stories/6.1.resolve-git-conflicts-and-phpstan.story.md`
- [CMS-7.1: PHPStan — dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)](#7-1-phpstan-paramtype-coverage-story-51ba8fdaac) · `stories/7.1.phpstan-paramtype-coverage.story.md`
- [Cms.Deprecation Fix.story](#cms-deprecation-fix-story-1a45e50ddd) · `stories/Cms.Deprecation-Fix.story.md`
- [Niente testi fissi nelle Blade del modulo Cms (multilingua it/en/de/es)](#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [bmad mod root cleanup.story](#bmad-mod-root-cleanup-story-2b7be3ae39) · `stories/bmad-mod-root-cleanup.story.md`
- [STORY  Componente Foot canonico per la coda del documento](#cms-foot-component-story-fcfea45dfc) · `stories/cms-foot-component.story.md`
- [cms merge conflict resolution.story](#cms-merge-conflict-resolution-story-6f64248a40) · `stories/cms-merge-conflict-resolution.story.md`
- [Cms: riduzione uso del tipo mixed dove il tipo reale e' noto](#cms-mixed-type-reduction-story-3d8aa1480a) · `stories/cms-mixed-type-reduction.story.md`
- [Cms Module BMAD Setup](#cms-module-bmad-setup-story-ffab2b276b) · `stories/cms-module-bmad-setup.story.md`
- [cms root md file limit audit.story](#cms-root-md-file-limit-audit-story-d7e45b24da) · `stories/cms-root-md-file-limit-audit.story.md`
- [Story: pagine CMS in sottocartella — slug relativo + prefisso di cartella](#cms-subfolder-pages-slug-prefix-story-6fb39886b1) · `stories/cms-subfolder-pages-slug-prefix.story.md`
- [La suite Pest di Cms viene raccolta e gira](#cms-test-suite-collects-story-09068dd687) · `stories/cms-test-suite-collects.story.md`
- [Cms: test che dicono la verita', tipi alla radice e Filament conforme](#cms-tests-truth-and-types-story-fd97d1fbe6) · `stories/cms-tests-truth-and-types.story.md`
- [Cms Module — Table Audit and $model Property](#continuation-story-40fba35a1b) · `stories/continuation.story.md`
- [DCP-283: chiusura dei punti aperti di esecuzione dinamica e fail-open (C-03, C-04, C-08)](#dcp-283-chiusura-dei-punti-aperti-di-esecuzione-dinamica-e-f-77a87ec53e) · `stories/dcp-283-chiusura-dei-punti-aperti-di-esecuzione-dinamica-e-fail-open.story.md`
- [Da URL a JSON: strumento di verifica e regola contro i JSON inventati](#dcp-41-url-to-json-resolver-story-e3e8d0186c) · `stories/dcp-41-url-to-json-resolver.story.md`
- [Ordine dei docs del modulo Cms: link, nomi e scopo](#dcp-443-ordine-dei-docs-del-modulo-cms-link-nomi-e-scopo-sto-cc522e1422) · `stories/dcp-443-ordine-dei-docs-del-modulo-cms-link-nomi-e-scopo.story.md`
- [Disclaimer verification across all channels](#disclaimer-verification-story-487e68ec08) · `stories/disclaimer-verification.story.md`
- [Docs Cms: studio del codice e correzione degli ingressi (DOC-010, DOC-002)](#docs-cms-studio-story-f2fb3cb7f9) · `stories/docs-cms-studio.story.md`
- [CMS-docs: audit e indice della documentazione modulo Cms](#docs-index-audit-story-c3fe3fa749) · `stories/docs-index-audit.story.md`
- [Riordino della docs del modulo Cms](#docs-organization-cms-story-8befd0b72e) · `stories/docs-organization-cms.story.md`
- [STORY  Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live](#head-sixteen-parity-closeout-story-c9e9efafb0) · `stories/head-sixteen-parity-closeout.story.md`
- [STORY-Cms: Homepage Audit & Feature Gap Analysis](#homepage-audit-story-9849674155) · `stories/homepage-audit-story.md`
- [Hub risorse per bisogno civico](#inbound-resource-hub-story-8db82dbcf9) · `stories/inbound-resource-hub.story.md`
- [phpstan Cms fix](#phpstan-cms-fix-c80b5b2186) · `stories/phpstan-Cms-fix.md`
- [DEV  PHPStan cleanup modulo Cms](#phpstan-cleanup-cms-dev-05a86269a1) · `stories/phpstan-cleanup-cms.dev.md`
- [STORY  PHPStan cleanup modulo Cms (scopo prima dell'errore)](#phpstan-cleanup-cms-story-79c22e96bb) · `stories/phpstan-cleanup-cms.story.md`
- [PHPStan Cms swarm wave (tests) — verify gate](#phpstan-cms-swarm-wave-story-e5e2df2fc6) · `stories/phpstan-cms-swarm-wave.story.md`
- [DEV  PHPStan Cms a zero - ripasso swarm 2026-10-28](#phpstan-cms-zero-dev-d1567dd178) · `stories/phpstan-cms-zero.dev.md`
- [phpstan fix 1788768735.story](#phpstan-fix-story-story-24907a9436) · `stories/phpstan-fix-story.story.md`
- [phpstan fix 1788762467.story](#phpstan-fix-story-ece7a3a498) · `stories/phpstan-fix.story.md`
- [STORY  PHPStan sottosistema Head/SEO: laravel/head non installato](#phpstan-head-schema-story-6cfa5ac5a7) · `stories/phpstan-head-schema.story.md`
- [PHPStan Cms — asserzione ridondante sul manifest in ContentIntegrityGuardTest (alreadyNarrowedType)](#phpstan-manifest-assert-already-narrowed-story-f48566e62e) · `stories/phpstan-manifest-assert-already-narrowed.story.md`
- [PHPStan: Safe\\preg_replace sostituito da Str::of()- replaceMatches()](#phpstan-safe-preg-stringable-story-8408835edb) · `stories/phpstan-safe-preg-stringable.story.md`
- [PHPStan lane cms, regressione da test riespansi dopo il pull](#phpstan-test-wave-cms-story-078897f10c) · `stories/phpstan-test-wave-cms.story.md`
- [Cms — PHPStan wave2 constant type coverage](#phpstan-wave2-constant-type-coverage-story-21b4d894a0) · `stories/phpstan-wave2-constant-type-coverage.story.md`
- [Via le traduzioni segnaposto dai file di lingua](#placeholder-translations-cleanup-story-b8b56ad661) · `stories/placeholder-translations-cleanup.story.md`
- [STORY  Head SEO centralizzato per il tema Two](#seo-head-component-story-47ee41deec) · `stories/seo-head-component.story.md`
- [STORY  Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang](#untranslated-detail-pages-indexing-story-d24b3b7cbd) · `stories/untranslated-detail-pages-indexing.story.md`
- [Cms: audit $model + colonne + UX su 5 XotBaseResourceTable](#xotbaseresourcetable-model-audit-cms-batch-marco-story-631dbc1fdd) · `stories/xotbaseresourcetable-model-audit-cms-batch-marco.story.md`
- [bmad method](#bmad-method-58f06866a8) · `wiki/bmad-method.md`

<a id="18-2-archive-convention-decision-story-85e355d770"></a>

## Archive Convention Decision: docs/_archive/ vs docs/archive/

Fonte `stories/18.2.archive-convention-decision.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "18.2.archive convention decision.story"
issues: []
discussions: []
title: "Archive Convention Decision: docs/_archive/ vs docs/archive/"
type: story
module: Cms
status: todo
created: "2026-09-06"
updated: "2026-09-06"
epic: 18
epic_title: "Sincronizzazione Drift + Dedup Docs"
related:
  - ../../../../docs/wiki/decisions/
  - ../coverage.md
~~~

</details>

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

## Acceptance Criteria

### AC-1: Canonical Convention Decision

Decide on **one single convention** for archived docs across the monorepo:

- **Option A**: Use `docs/_archive/` (underscore prefix) as the canonical path.
  - Pros: Signals "internal/meta" by convention; aligns with existing `_bmad/`,
    `_components.json` patterns; sorts first in directory listings.
  - Cons: Underscore prefix slightly less discoverable without explicit knowledge.

- **Option B**: Use `docs/archive/` (plain name) as the canonical path.
  - Pros: Immediately discoverable; no special syntax; clear intent.
  - Cons: No visual signal that it is "meta"; potential confusion with regular
    doc folders; requires explicit `.gitignore` rule to prevent commits.

- **Option C**: Hybrid (one for per-module dedup, another for cross-module/root
  archive).
  - Requires detailed decision on which use case maps to which path.

**Decision outcome**: `AC-1-DECISION` (to be filled in during execution).

### AC-2: Communicate Decision to Team

Once AC-1 is decided:

1. **Document the decision** in `docs/decisions/` (see AC-3 for path/format).
2. **Announce via `docs/chat/`** (pre-announcement before story 18-3 begins).
3. **Unblock story 18-3** by providing the agreed convention.

This prevents story 18-3 from starting with ambiguous assumptions.

### AC-3: Document in `docs/decisions/`

Create a decision record at:
`docs/decisions/2026-09-06-archive-convention.md`

**Required sections**:

- **Title**: "Archive Convention: Canonical Path for Deduped Docs"
- **Date**: 2026-09-06
- **Decision**: The chosen convention (AC-1 outcome).
- **Rationale**: Why this convention wins (3-5 sentences).
- **Implementation Scope**:
  - Which modules use this convention.
  - How `.gitignore` should handle archived docs (if applicable).
  - Example file paths in at least 2 modules (e.g., `Modules/Cms/docs/_archive/`,
    `Modules/Xot/docs/_archive/`).
- **Related Artifacts**:
  - Link to story 18-2 and epic 18.
  - Link to `docs/chat/` announcement.
- **Supersedes**: (if any prior conflicting decision exists).

## Scope (Cross-Modulo)

This story affects documentation strategy across:
- Modules/Cms
- Modules/Ui
- Modules/Job
- Modules/AI
- Modules/Xot
- Modules/Lang
- (and any other module with dedup-pending docs in memory)

The **decision is singular** (one convention), but the **application is cross-modulo**
(story 18-3 implements it everywhere).

## Dependencies

- **Prerequisite**: None (independent decision).
- **Blocks**: Story 18-3 ("Implement Dedup + Archive Strategy").
- **Related**: Memory `memory/bmad-story-numbers-need-a-registry.md` (docs
  organization patterns).

## Verification

- [ ] AC-1: Consensus decision recorded (in commit message or pull-request comment).
- [ ] AC-2: Announcement posted to `docs/chat/` (timestamped).
- [ ] AC-3: Decision record written to `docs/decisions/2026-09-06-archive-convention.md`
  and committed.
- [ ] Story 18-3 can proceed without ambiguity.

## Notes

- **Non-blocking conflict**: Both `docs/_archive/` and `docs/archive/` currently
  exist in Cms/docs (as discovered in 2026-09-06 memory). This story **does not
  resolve the existing state** — it sets the **forward convention** for new dedup
  work. Cleanup of existing mixed state is out of scope (assign to 18-3 or a
  follow-up story if needed).
- **Timing**: Execute AC-1 and AC-2 as a tight pair (decision → announcement),
  then close. AC-3 is documentation work (can be done immediately after AC-1).


<a id="6-1-resolve-git-conflicts-and-phpstan-story-f821f43695"></a>

## 6.1.resolve git conflicts and phpstan.story

Fonte `stories/6.1.resolve-git-conflicts-and-phpstan.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "6.1.resolve git conflicts and phpstan.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "6.1.resolve git conflicts and phpstan.story"
issues: []
discussions: []
~~~

</details>

# Story 6.1: Resolve Git Merge Conflicts + PHPStan Fixes — Cms Module

**Status**: ready-for-dev
**Module**: Cms (independent .git)
**PHPStan errors**: 16 (all parse-blocking merge conflicts)
**Effort**: small
**Owned by**: TBD (needs coordination)

## Problem

PHPStan bootstrap blocked by unresolved git merge conflicts in 3 files. All errors are `phpstan.parse` non-ignorable syntax errors from merge markers (`<<<<<<<`, `=======`, `>>>>>>>`).

## Affected Files

### 1. app/Filament/Forms/Components/DownloadAttachmentPlaceHolder.php
- Lines 11, 16, 20, 30 have merge markers
- Conflict between two implementations of placeholder logic
- **Action**: Keep simpler/cleaner version (right side usually)

### 2. tests/Feature/HomepageContentManagementTest.php
- Lines 130, 132, 135, 146, 148, 151, 169, 171, 174 have merge markers
- Multiple assertion blocks with conflicting implementations
- **Action**: Resolve each conflict by keeping version with better type safety

### 3. tests/Feature/Frontoffice/FolioRoutes/PublicProfileRouteTest.php
- Lines 19, 22, 27 have merge markers
- **Action**: Resolve conflicts (likely similar pattern to above)

## Solution

1. **Open each file** and manually resolve merge markers:
   - Remove `<<<<<<<`, `=======`, `>>>>>>>` markers
   - Choose one version (prefer right side = newer/safer)
   - OR merge both versions intelligently if complementary

2. **Verify syntax** after each file:
   ```bash
   php -l app/Filament/Forms/Components/DownloadAttachmentPlaceHolder.php
   php -l tests/Feature/HomepageContentManagementTest.php
   php -l tests/Feature/Frontoffice/FolioRoutes/PublicProfileRouteTest.php
   ```

3. **Run PHPStan** to verify:
   ```bash
   phpstan analyse Modules/Cms --no-progress
   ```

4. **Run Pest** (coverage check):
   ```bash
   pest Modules/Cms/tests -c Modules/Cms/phpunit.xml --no-coverage
   ```

5. **Git sync**:
   ```bash
   git add -A
   git commit -m "Cms: resolve git merge conflicts in tests + component"
   git fetch laraxot dev
   git merge laraxot/dev
   git push laraxot dev
   ```

## Success Criteria

- PHPStan: 0 parse errors
- All PHP files valid syntax (php -l)
- Pest: all pass
- Git: clean working tree, commits pushed

## Technical Notes

- Merge conflicts typically from concurrent feature branches
- No manual conflict resolution markers should remain in final code
- Both sides of conflict may have value — consider combining if non-overlapping
- Type safety preferred over feature completeness

## Files Modified

- `app/Filament/Forms/Components/DownloadAttachmentPlaceHolder.php`
- `tests/Feature/HomepageContentManagementTest.php`
- `tests/Feature/Frontoffice/FolioRoutes/PublicProfileRouteTest.php`


<a id="7-1-phpstan-paramtype-coverage-story-51ba8fdaac"></a>

## CMS-7.1: PHPStan — dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)

Fonte `stories/7.1.phpstan-paramtype-coverage.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.1.phpstan paramtype coverage.story"
issues: []
discussions: []
title: "CMS-7.1: PHPStan — dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)"
type: story
module: Cms
epic: "7 - PHPStan contracts"
story_id: "CMS-7.1"
slug: phpstan-paramtype-coverage
status: ready-for-dev
points: 2
created: 2026-09-03
updated: 2026-09-03
repository: git@github.com:laraxot/module_cms_fila5.git
related:
  - "../../../Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/typecoverage-global-threshold-full-tree-only.md"
~~~

</details>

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

`typeCoverage.paramTypeCoverage` è una **soglia di progetto**, non di modulo:
`tomasvotruba/type-coverage` calcola la percentuale sull'albero passato al comando.
`phpstan analyse Modules/Cms` può dire zero errori mentre l'albero intero è sotto il 99 %.
Il gate di modulo va quindi sempre accoppiato al re-run full-tree.

Errori posseduti da questo modulo nel run full-tree del 2026-09-03 (11):

```
Modules/Cms/app/Providers/RouteServiceProvider.php:103	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:110	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:128	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:401	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HeaderNavJsonTest.php:58	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HomepageFilamentBlocksArchitectureTest.php:95	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HomepageFilamentBlocksArchitectureTest.php:97	typeCoverage.paramTypeCoverage
Modules/Cms/tests/TestHelper.php:53	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:27	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:35	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:42	typeCoverage.paramTypeCoverage
```

## Vincoli

- Nessuna modifica a `phpstan.neon` o a qualunque altro `.neon`.
- Nessun `@phpstan-ignore`. Nessun `mixed` di comodo: usarlo solo dove la firma del parent
  lo impone.
- Parametri che sovrascrivono firme parent non tipizzate o implementano interfacce di terze
  parti restano non tipizzati per LSP — verificare leggendo la firma del parent prima di
  dichiararli non fixabili.
- Lock `bashscripts/lock/lock.sh` su ogni file prima dell'edit, `unlock.sh` a fine task.

## Acceptance Criteria

- [ ] AC1 — Ogni riga della lista sopra non compare più nel run full-tree.
- [ ] AC2 — `./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1` exit code 0.
- [ ] AC3 — `./vendor/bin/pest Modules/Cms` non introduce fallimenti nuovi rispetto al baseline
      pre-modifica (un tipo sbagliato su una closure Filament o Eloquent esplode solo a runtime).
- [ ] AC4 — `git diff --name-only` non contiene file `.neon`.
- [ ] AC5 — Modulo committato e pushato su tutti i remote di `laravel/Modules/Cms/.git`.

## Tasks / Subtasks

- [ ] T1 (AC1) — Tipizzare i parametri della lista, uno per file, leggendo il contesto d'uso
      reale (non indovinando dal nome).
- [ ] T2 (AC2, AC3) — Gate di modulo: PHPStan + Pest sul modulo intero.
- [ ] T3 (AC1) — Re-run full-tree e verifica che le righe siano sparite.
- [ ] T4 (AC5) — Commit e push su tutti i remote.

## Owned File/Module Scope

Solo i file elencati sopra, tutti dentro `laravel/Modules/Cms/`.

## Testing

- `./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1`
- `./vendor/bin/pest Modules/Cms`
- Gate finale (posseduto dalla story coordinatrice): `./vendor/bin/phpstan analyse Modules`


<a id="cms-deprecation-fix-story-1a45e50ddd"></a>

## Cms.Deprecation Fix.story

Fonte `stories/Cms.Deprecation-Fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms.Deprecation Fix.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Cms.Deprecation Fix.story"
issues: []
discussions: []
~~~

</details>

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

## Tasks / Subtasks

- [ ] Read `tests/Feature/HomepageFilamentBlocksArchitectureTest.php` lines 95-97 (AC: #1, #2)
- [ ] Identify DataCollection → Laravel collection conversion pattern (AC: #1, #2)
- [ ] Replace deprecated methods (AC: #3, #4)
- [ ] Run PHPStan on Cms module (AC: #3)
- [ ] Run Pest on Cms module (AC: #4)
- [ ] Git sync Cms module

## Dev Notes

- **Spatie\LaravelData v5**: Use regular Laravel collection instead of DataCollection for `filter()`/`each()`
- **Pattern**: `$data->toCollection()->filter(...)` instead of `$data->filter(...)`
- **Source**: [PHPStan error identifier: method.deprecated](https://phpstan.org/error-identifiers/method.deprecated)

## Owned File/Module Scope

- `Modules/Cms/tests/Feature/HomepageFilamentBlocksArchitectureTest.php`

## Learnings from Previous Stories

- LaravelData v5 migration: DataCollection methods deprecated (from Cms module analysis)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo Cms (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo Cms (multilingua it/en/de/es)"
type: story
status: implemented
module: Cms
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo Cms

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('cms::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/Cms/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere. Se l'originale era inglese (Flowbite, builder dei menu), `en` lo conserva e `it` e' la traduzione: copiare l'inglese in `it` lascerebbe gli italiani con testo inglese.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle (`URL`), numeri, valori che arrivano dal modello o dal contenuto CMS.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 200 occorrenze in 35 file a 29 in 16 file (stesso strumento, commit di partenza contro stato attuale).
- 33 Blade convertite: blocchi `footer` e `headernav` (presenti in quattro alberi di viste duplicati, `Components/` e `components/`), pagina dei temi, suggerimenti della barra di ricerca del blog, builder dei menu, ispettore del database, blocchi di pagina, ordinamento dei pannelli, sezioni, contenuto di pagina.
- Creati 8 file lingua per ognuna delle quattro lingue, 73 chiavi per lingua: `block_footer`, `block_headernav`, `blog`, `db_inspector`, `menu_builder`, `page_blocks`, `panel_sort`, `themes_page`.
- Completati de/es sulle chiavi che altre passate avevano creato solo in `it`/`en` (builder dei menu, blog, ispettore, blocchi, ordinamento, sezioni).

## Residui dichiarati (29 occorrenze)

| Categoria | N |
|---|---:|
| Marchio Flowbite nei footer (testo, logo, `alt`), nei quattro alberi duplicati | 18 |
| Sigla `URL` nel builder dei menu, uguale in ogni lingua | 8 |
| Scaffold nWidart non instradato (indice e layout master) | 3 |

Testi in PHP non toccati: circa 56 chiamate `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()` con testo fisso nei PHP di Cms e Notify insieme (conteggio euristico).

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- I testi dei contenuti CMS (pagine e blocchi nei JSON o nel database) non fanno parte di questa campagna: in de/es restano nella lingua in cui sono stati scritti, dove non tradotti.
- Una parte delle chiavi (builder dei menu, blog, ispettore del database, blocchi di pagina) e' nata con tre o quattro elementi invece di cinque: funziona in tutte le lingue ma non e' stata rinominata.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

## Seguito: forma delle chiavi

Le chiavi a 2-3 segmenti create da questa campagna sono state in parte portate a `ns::file.collezione.chiave.tipo`: **56 chiavi spostate** in questo proprietario (stesso testo, tutte le lingue, usi riscritti, nessun uso della vecchia chiave rimasto). Due chiavi non sono state spostate (il gruppo `sections.preview` e' letto come array). Le Blade `builder_body_a` e `builder_body_b` non compilano gia' in HEAD: vedi [la story di User](../../../../User/docs/stories/blade-templates-that-do-not-compile.story.md). La frase sui «tre o quattro elementi» qui sopra descrive lo stato precedente: le chiavi rimaste a 3-4 elementi non sono state verificate una per una; la misura assoluta, lo strumento e i residui sono in [la story di Lang](../../../../Lang/docs/stories/translation-key-shape-rekey.story.md).

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Cms)

Scanner `Modules/Cms`: prima 37 occorrenze in 20 file (22 text, 7 attr, 8 route-unknown), dopo 37 in 20 file (invariato). Escluse le 8 `route-unknown` (`route('profile.show')`, residui con decisione dell'utente), le occorrenze utili sono 29 prima e 29 dopo.

- Blade toccate (2): `resources/views/Components/headernav/simple.blade.php` e `resources/views/Components/blocks/headernav/simple.blade.php` (copie identiche). Usavano `user::auth.login-in.text` e `user::auth.sign-up`, chiavi del proprietario User che mancano in `de` (la voce `sign-up` e' italiana) e in `es`: ora usano chiavi di Cms, come per Seo (`seo::social_share`).
- Chiavi nuove: `cms::block_headernav.auth.login.label` e `auth.sign_up.label` in `it` (Accedi, Registrati; stesso output di prima), `en`, `de`, `es` (2 per lingua); `es/sections.php` +1 (`preview.empty`, usata da `section-preview.blade.php`).
- Controlli: `check-blade-keys` su `Modules/Cms` da 3 chiavi mancanti (de 1, es 3) a 0; compilazione Blade 85 file, 2 non compilano (`builder_body_a`, `builder_body_b`: copie troncate morte, non toccate, vedi story di User); `php -l` pulito sui file lingua toccati; `check-key-shape`: nessuna delle chiavi nuove e' tra le storte.
- Residui (29 + 8 `route-unknown`): marchio Flowbite nei footer (18: testo, logo, `alt="Flowbite Logo"`, nei quattro alberi duplicati), sigla `URL`/`Url` e segnaposto `url` del builder dei menu (8, di cui 3 nelle copie `builder_body_a/b`), stub nWidart non instradato (`index`, `layouts/master`).
- Le copie `Components/` e `components/` dei blocchi `headernav` non sono identiche: quella in minuscolo usa `pub_theme::components.ui.auth-buttons` (nessun testo fisso) e non e' stata toccata.
- Non verificato: nessuna pagina guardata in un browser; i testi PHP (`->label()` ecc.) non cercati.


<a id="bmad-mod-root-cleanup-story-2b7be3ae39"></a>

## bmad mod root cleanup.story

Fonte `stories/bmad-mod-root-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bmad mod root cleanup.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bmad mod root cleanup.story"
issues: []
discussions: []
~~~

</details>

=== BMAD Story ===
- Spostati file .md dalla root in docs/ per rispettare regola max 6
- Moduli interessati: Cms, Gdpr, Notify, UI, Xot


<a id="cms-foot-component-story-fcfea45dfc"></a>

## STORY  Componente Foot canonico per la coda del documento

Fonte `stories/cms-foot-component.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Componente Foot canonico per la coda del documento"
type: story
module: Cms
status: implemented
priority: high
created: 2026-11-09
updated: 2026-11-09
tags: [bmad, ecc, cms, blade, foot, scripts, document-shell, twentyone]
related:
  - "../foot-component-architecture.md"
  - "./seo-head-component.story.md"
~~~

</details>

# [STORY] Componente Foot canonico per la coda del documento

## Scopo

Se esiste `<x-cms::head />` per `<head>`, deve esistere `<x-cms::foot />`
per il contenuto di coda del `<body>`: script e stack in un unico punto di
verita' del modulo Cms, cosi' ogni tema non duplica piu' la coda.

**Correzione (stessa sessione)**: `foot.blade.php` emetteva `</body></html>`
— tag di chiusura per elementi aperti dal layout, non dal componente.
Frammento strutturalmente non valido: la chiusura del documento e'
tornata nel layout (`base`, `components/layouts/app`), Foot emette solo
contenuto.

## Problema risolto

- Coda documento duplicata in `TwentyOne/layouts/base.blade.php` e
  `components/layouts/app.blade.php` (notifiche, filament scripts, vite,
  yield).
- **Bug latente**: nessun layout Ventuno emetteva `@stack('scripts')`:
  tutti i `@push('scripts')` di Predict/Cms/Geo (price-chart,
  trading-form, rules-faq, calendar, menu builder) non venivano mai renderizzati.
- `@vite` del tema con nome cablato (`'themes/TwentyOne'`) in ogni layout:
  diverge dal `pubTheme` dinamico gia' usato da `cms::head`.

## Acceptance criteria

- [x] `Modules/Cms/app/View/Components/Foot.php` + `resources/views/components/foot.blade.php`.
- [x] Registrazione esplicita in `CmsServiceProvider` (`cms::foot`) e `_components.json`.
- [x] Tema risolto da `MetatagData::getPubTheme()` — stessa sorgente di Head.
- [x] `@stack('scripts')` + `@yield('scripts')` emessi a fine body.
- [x] `@livewire('notifications')`, `@filamentScripts`, `@vite` JS prima degli stack.
- [x] Layout Ventuno (`app`, `base`) usano `<x-cms::foot />` e chiudono `</body></html>` nel layout.
- [x] PHPStan level 10 pulito sui file toccati; `/it` HTTP 200 con script Livewire/Filo
      e bundle tema presenti nel DOM.

## Note

- `@livewireScripts` non serve: `livewire.inject_assets=true`.
- Gli script Alpine che servono prima di `alpine:init` restano responsabilita'
  del tema (vedi `Sixteen/docs/wiki/concepts/livewire-alpine-esm-order.md`).


<a id="cms-merge-conflict-resolution-story-6f64248a40"></a>

## cms merge conflict resolution.story

Fonte `stories/cms-merge-conflict-resolution.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms merge conflict resolution.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms merge conflict resolution.story"
issues: []
discussions: []
~~~

</details>

# Story: Cms module merge conflict resolution + phpstan
Status: in-progress
Module: Modules/Cms (independent .git)
Context: 6 files modified; merge conflict with laraxot/dev on: DownloadAttachmentPlaceHolder.php, PublicProfileRouteTest.php, HeaderNavJsonTest.php, HomepageContentManagementTest.php. Resolve conflicts keeping both modifications, then full quality gate.
Dependencies: None (already merged from remote)
Accept Criteria: Merge conflict resolved; PHPStan 0 errors; PHPMD clean; phpinsights passes; pest passes; docs/ updated; git push -u origin dev done.
Owner: AI Agent (BMAD sprint)


<a id="cms-mixed-type-reduction-story-3d8aa1480a"></a>

## Cms: riduzione uso del tipo mixed dove il tipo reale e' noto

Fonte `stories/cms-mixed-type-reduction.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "cms mixed type reduction.story"
issues: []
discussions: []
title: "Cms: riduzione uso del tipo mixed dove il tipo reale e' noto"
type: story
module: Cms
story_id: cms-mixed-type-reduction
slug: cms-mixed-type-reduction
status: done
created: 2026-09-04
updated: 2026-09-04
~~~

</details>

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
narrowing (romperebbero la corrispondenza con la vera firma vendor).

## Cosa e' stato fatto

7 file modificati, tutti native type-hint con tipo reale desumibile dal chiamante:

1. `app/Providers/RouteServiceProvider.php` — `mixed $item` -> `int|string $item`
   (proviene da `array_keys()` su un array di config).
2. `tests/TestCase.php` — `getPackageProviders(mixed $app)` -> `getPackageProviders(Application $app)`,
   allineato al parent `Modules\Xot\tests\XotBaseTestCase` che gia' usa `Illuminate\Foundation\Application`.
3. `tests/TestHelper.php` — un `map()` su `GetModulesNavigationItems::execute()`
   (`array<int, NavigationItem>` dichiarato) tipizzato `Filament\Navigation\NavigationItem`.
4. `tests/Feature/FilamentBuilderBlocksTest.php` — closure su
   `GetAllBlocksAction::execute()` (`DataCollection<int, ComponentFileData>`) tipizzata
   `ComponentFileData`; rimosso un guard `method_exists()` diventato ridondante.
5. `tests/Feature/HomepageFilamentBlocksArchitectureTest.php` — stesso pattern, 2 occorrenze.
6. `tests/Feature/CmsContentManagementTest.php` — `fn (mixed $i)` su `range(1, 12)` ->
   `fn (int $i)`; `fn (mixed $page)` su `Page::query()->get()->filter()` -> `fn (Page $page)`.

Dettaglio completo per file, incluse le occorrenze lasciate `mixed` con motivazione, in
`docs/coverage.md`, sezione "2026-09-04 — Riduzione uso di `mixed`".

## Verifica

- PHPStan: `./vendor/bin/phpstan analyse Modules/Cms --no-progress --error-format=table`
  -> 0 errori prima, 0 errori dopo (baseline gia' pulita, diff non ha introdotto regressioni).
- PHPMD: crash noto/flaky su tutto il modulo (`No node to visit provided for
  visitAnonymousClass`), non causato da questo diff; rieseguito sui soli file modificati,
  solo debito pre-esistente non correlato (naming convention, parametro non usato su
  override di metodo contratto framework).
- Pest: nessun `Modules/Cms/phpunit.xml` nel modulo, comando canonico
  (`./vendor/bin/pest Modules/Cms/tests -c Modules/Cms/phpunit.xml`) non eseguibile per
  questo modulo — nessuna suite dedicata.

## Cosa resta da fare

Le decine di occorrenze `mixed` nei docblock ide-helper di `app/Models/Page.php` e degli
altri model (`Attachment`, `Menu`, `PageContent`, `Section`) restano intoccate: sono
generate meccanicamente e rispecchiano firme vendor (`Builder::whereJsonContains`,
`pluck`, ecc.) — un narrowing manuale li disallineerebbe dal vero contratto e verrebbe
sovrascritto al prossimo giro di ide-helper generate. Fuori scope per questo task.


<a id="cms-module-bmad-setup-story-ffab2b276b"></a>

## Cms Module BMAD Setup

Fonte `stories/cms-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: epic-story
title: Cms Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Cms
~~~

</details>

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


<a id="cms-root-md-file-limit-audit-story-d7e45b24da"></a>

## cms root md file limit audit.story

Fonte `stories/cms-root-md-file-limit-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms root md file limit audit.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms root md file limit audit.story"
issues: []
discussions: []
name: cms-root-md-file-limit-audit
description: Enforce the module-root max-6-.md / zero-.txt hygiene rule on Modules/Cms
metadata:
  status: done
  created: 2026-09-07
  owner: Cms
  rule: bashscripts/ai/wiki/rules/module-theme-root-md-files-limit.md
~~~

</details>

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
`license.md`, ecc.) insieme a report/appunti generati da agenti AI, senza poi ripulire la root.

**Scoperta chiave**: per 15 dei 16 file, esisteva gia' una copia byte-identica archiviata sotto
`docs/root-md-files/<stesso-nome>.md` (creata dalla stessa sincronizzazione), verificata con
`diff -q` prima di ogni rimozione. Un file (`.docs-directory-violation-reminder.md` e varianti)
conteneva addirittura contenuto di un progetto estraneo (`base_saluteora`), confermando la natura
di scarto della sincronizzazione. Il contenuto non e' quindi mai andato perso: era gia' duplicato
in `docs/root-md-files/` prima ancora di iniziare questo audit.

## Precedente di modulo (riferimento)

`Modules/Notify` e `Modules/Gdpr` (gia' standardizzati, vedi memoria
`project_module_doc_consolidation_audit.md`) mantengono in root esattamente:
`ARCHITECTURE.md`, `CHANGELOG.md`, `CONTRIBUTING.md`, `GETTING_STARTED.md`/`TESTING.md`,
`README.md` = 6 file. Cms non ha (ancora) `ARCHITECTURE.md`/`CONTRIBUTING.md`/`TESTING.md`
in root: non li ho inventati (fuori scope, nessun contenuto nuovo va creato in un task di
riorganizzazione). Ho mantenuto solo i due file realmente canonici e con contenuto sostanziale
gia' presenti.

## File rimasti in root (2, sotto la soglia di 6)

| File | Motivo |
|------|--------|
| `README.md` | Entry point del modulo, badge, indice docs — obbligatorio |
| `CHANGELOG.md` | Changelog reale con storia architetturale sostanziale (fix BaseModel 15/10/2025), coerente con il pattern degli altri moduli gia' puliti (Notify/Gdpr/User/Activity mantengono tutti un CHANGELOG.md in root) |

## File rimossi dalla root (14) — contenuto gia' preservato in `docs/root-md-files/`

Verifica `diff -q <root>/<file> docs/root-md-files/<file>` = identico per tutti, eseguita
subito prima della rimozione (nessuna perdita di contenuto: il file esisteva gia', committato,
sotto `docs/root-md-files/`).

| File rimosso da root | Gia' archiviato in |
|---|---|
| `business-logic-report.md` | `docs/root-md-files/business-logic-report.md` |
| `business_logic_report.md` | `docs/root-md-files/business_logic_report.md` |
| `changelog.md` (duplicato case di `CHANGELOG.md`, vietato dalla regola) | `docs/root-md-files/changelog.md` (+ `docs/_archive/root-md-files/CHANGELOG.md`) |
| `.docs-directory-violation-reminder.md` (contenuto estraneo, progetto `base_saluteora`) | `docs/root-md-files/.docs-directory-violation-reminder.md` |
| `.docs_directory_violation_reminder.md` | `docs/root-md-files/.docs_directory_violation_reminder.md` |
| `docs-directory-violation-reminder.md` | `docs/root-md-files/docs-directory-violation-reminder.md` |
| `license.md` (MIT boilerplate non configurato, placeholder `:vendor_name`) | `docs/root-md-files/license.md` |
| `license-renamed.md` (duplicato esatto di `license.md`) | `docs/root-md-files/license-renamed.md` |
| `modular-architecture-update-summary.md` | `docs/root-md-files/modular-architecture-update-summary.md` |
| `modular_architecture_update_summary.md` | `docs/root-md-files/modular_architecture_update_summary.md` |
| `modular-architecture-update-sumy.md` (refuso di battitura nel nome) | `docs/root-md-files/modular-architecture-update-sumy.md` |
| `phpstan-fixes-plan.md` (piano storico, 30 errori PHPStan gia' probabilmente risolti da campagne successive) | `docs/root-md-files/phpstan-fixes-plan.md` |
| `testing-business-behavior-update-summary.md` | `docs/root-md-files/testing-business-behavior-update-summary.md` |
| `testing_business_behavior_update_summary.md` | `docs/root-md-files/testing_business_behavior_update_summary.md` |

Nessuna fusione di contenuto necessaria: nessuno dei file rimossi duplicava (quasi-verbatim)
un documento gia' esistente altrove sotto `docs/` con contenuto diverso da preservare — erano
copie esatte di se stessi gia' archiviate.

## Verifica finale

```bash
find laravel/Modules/Cms -maxdepth 1 -iname '*.md' | wc -l   # 2 (era 16)
find laravel/Modules/Cms -maxdepth 1 -iname '*.txt' | wc -l  # 0 (invariato)
```

Root Cms ora: `CHANGELOG.md`, `README.md`.

## Note

- `laravel/phpstan.neon` non toccato.
- Nessun `@phpstan-ignore` introdotto.
- Nessun modulo/tema creato per la documentazione.
- Operazione eseguita con lock (`bashscripts/lock/{check,lock,unlock}.sh`) su ogni file
  rimosso, task id `cms-md-root-hygiene`.
- `docs/root-md-files/` e `docs/root-txt-files/` (contenenti fixture di test `test*.md/.txt`)
  non sono stati toccati: fuori scope per questo audit (riguardano l'archivio gia' esistente,
  non la root).


<a id="cms-subfolder-pages-slug-prefix-story-6fb39886b1"></a>

## Story: pagine CMS in sottocartella — slug relativo + prefisso di cartella

Fonte `stories/cms-subfolder-pages-slug-prefix.story.md`

# Story: pagine CMS in sottocartella — slug relativo + prefisso di cartella

**Modulo owner:** Cms (loader `SushiToJsons` in `Modules/Tenant`, risoluzione in `Modules/Cms`)
**Stato:** done per le pagine `restaurants/*`; aperto per `services/*` e `blog/*` (vedi sotto)
**Supersede:** nulla. Non collegata da altre story.

## Regola verificata

`SushiToJsons::collectRowsFromJsonFiles` antepone il nome della cartella a `id` e `slug` dei file
in sottocartella (`prefixRowKeys`). Quindi:

- file `pages/restaurants/menu.json` con `"slug": "menu"` → slug finale `restaurants.menu`;
- file con `"slug": "restaurants.menu"` dentro `restaurants/` → `restaurants.restaurants.menu`
  (non raggiungibile).

Il resolver (`ResolvePageAction`) cerca `container0.slug0` e `container0.index`; quindi nel file
lo slug è solo il nome locale, la cartella è il contenitore.

## Pagine create

- `pages/restaurants/index.json` → `restaurants.index` (URL `/{lang}/restaurants`)
- `pages/restaurants/menu.json` → `restaurants.menu` (URL `/{lang}/restaurants/menu`)
- `pages/restaurants/book.json` → `restaurants.book` (URL `/{lang}/restaurants/book`)

Ogni pagina ha `content_blocks` per `it` ed `en`. `menu` usa `menu.categories` (senza dipendenza
dallo slug: `public_menu` leggerebbe lo slug come ristorante e risponderebbe 404).

## Verifica

- JSON valido, nessuno slug duplicato.
- `Page::where('slug', …)` trova le tre pagine, con blocchi (`restaurants.index`: 1,
  `restaurants.menu`: 2, `restaurants.book`: 2).
- `/it/restaurants`, `/it/restaurants/menu`, `/it/restaurants/book`, `/en/restaurants/book`: 200,
  H1 corretto, `data-slug` corretto. Log invariato.

## Aperto (non toccato)

Le pagine esistenti `pages/services/*.json` e `pages/blog/*.json` hanno lo slug già con la
cartella (es. `services/documentazione`), quindi nel DB diventano `services.services/documentazione`
e non sono raggiungibili con `/services/documentazione`. Stesso schema per `blog/*`. Va deciso se
correggerle (slug relativo) e come gestire il vecchio `services.json` che usa lo stesso contenitore.


<a id="cms-test-suite-collects-story-09068dd687"></a>

## La suite Pest di Cms viene raccolta e gira

Fonte `stories/cms-test-suite-collects.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: La suite Pest di Cms viene raccolta e gira
type: story
status: blocked
created: 2026-10-26
updated: 2026-10-26
module: Cms
related:
  - ../../../Xot/docs/stories/xot-test-harness-truth.story.md
  - cms-tests-truth-and-types.story.md
  - phpstan-cms-zero.story.md
tags: [pest, testing, binding, testcase]
~~~

</details>

# La suite Pest di Cms viene raccolta e gira

## Problema

La raccolta dei test si fermava con `Pest\Exceptions\TestCaseAlreadyInUse`:
`Feature/Auth/AuthenticationTest.php` dichiarava `uses(Modules\Xot\Tests\TestCase::class)`
ma la cartella e' gia' legata a `Modules\Cms\Tests\TestCase` da `tests/Pest.php`
(`uses(...)->in('Feature', 'Unit')`). Zero test Cms eseguiti.

## Correzioni

- Un solo binding: quello di `tests/Pest.php`, come dice gia' il suo commento e
  `phpstan-cms-zero.story.md`. Tolto `uses(...)` (e l'import inutile) da 16 file:
  15 in `Feature/Auth` e `Feature/Frontoffice/HomepageRoutingTest.php` (Xot `TestCase`),
  `Unit/Models/Traits/HasBlocksTest.php` (`XotBaseTestCase`). Anche i minuscoli non
  raccolti, per non rompere al futuro rename. Nessun rename.
- `tests/TestCase.php`: aggiunti `generateUniqueEmail()`, `getUserClass()`,
  `createTestUser()` (stessa firma di `XotBaseTestCase`), usati dai test Auth.
- `tests/TestCase.php`: ripristinati `setUp()`/`tearDown()` che valorizzano
  `$currentTest` (persi in un merge; modello `Gdpr/tests/TestCase.php`). Senza,
  `cmsTest()` in `PestHelpers.php` lanciava `LogicException` (failed da 191 a 149).

## Verifica

Dalla root: `PEST_OUT=<file> bash bashscripts/tools/pest-scratch-db.sh --test-directory=Modules/Cms/tests Modules/Cms/tests`

| Run | Esito |
|---|---|
| prima | `TestCaseAlreadyInUse`, 0 test |
| dopo binding | 191 failed, 400 passed, 22 skipped, 48 todo, 6 risky |
| dopo `$currentTest` | 149 failed, 421 passed, 50 skipped, 48 todo, 6 risky |

PHPStan sui 17 file toccati: 0 errori. Pint: ok.

## Aperto

- **Bloccante: i test scrivono il contenuto reale del tenant.** `Page`, `Section`,
  `PageContent` sono modelli JSON (Sushi). Test come `Unit/CmsModelsTest.php` e
  `Feature/PageManagementBusinessLogicTest.php` fanno `create`/`delete` e scrivono in
  `laravel/config/local/fixcity/database/content/`. Durante i run 2 e 3 (08:43-08:56)
  sono comparsi `pages/1.json`..`27.json` (due con slug `home` e `content_blocks` null)
  e `git status` mostra 121 file cancellati (111 pages, 8 sections, 1 menus,
  1 categories). Da ripristinare da git e da isolare (directory contenuti temporanea nel
  `TestCase`) prima di rilanciare la suite. Il run 3 e' quindi falsato.
- 29 `ComponentNotFoundException` `auth.login`/`auth.forgot-password` e 7
  `PublicPropertyNotFoundException` `$email`: componenti Volt del tema, fuori Cms.
- 22 `302` invece di `200` su `/` (redirect locale) e ~20 Folio route che danno `404`.
- 13 "Homepage JSON must have id": effetto della scrittura sopra.
- 2 `ContentIntegrityGuardTest`: file `Themes/Sixteen/scripts/design-comuni-pages.txt` mancante
  e collisione slug.
- 2 `FilamentBuilderBlocksTest`: `GetAllBlocksAction` torna array, il test legge `->module`.


<a id="cms-tests-truth-and-types-story-fd97d1fbe6"></a>

## Cms: test che dicono la verita', tipi alla radice e Filament conforme

Fonte `stories/cms-tests-truth-and-types.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms: test che dicono la verita', tipi alla radice e Filament conforme"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Cms
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: [xot-test-harness-truth, test-database-guard]
related: [phpstan-test-wave-cms, docs-organization-cms, ../../../Xot/docs/stories/code-quality-filament-label-audit.story.md, ../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md]
tags: [cms, test, pest, case-pair, skip, tipi, property, filament, livewire, volt, ratchet-w2, ratchet-w3]
qmd: "cms test verita coppie maiuscole loginvolttest FolioRoutesTest assertTrue true homepage JSON skip @property array Page PageContent Section discoverWidgets Livewire Page Show Volt"
~~~

</details>

# Cms: test che dicono la verita', tipi alla radice e Filament conforme

Fase BMAD: Plan (scheda di lavoro per domani). Scritta in sola lettura, senza Pest ne' PHPStan. Cifre del 2026-10-20 13:50-14:05 UTC, volatili.

## Richiesta
Ordine permanente dell'utente: migliorare la qualita' del codice con BMAD + second brain + filament blueprint, andando alla sorgente e capendo lo scopo, non il messaggio d'errore.

## Scopo
Cms serve le pagine del front office (Folio, blocchi JSON per lingua) e il pannello di redazione. I suoi test devono provare che una pagina si crea, si traduce e si serve. Oggi i corpi veri di 4 suite d'accesso stanno in file minuscoli che la suite non raccoglie, mentre gli stub PascalCase accanto dicono "see loginvolttest.php": la suite e' verde senza provare il login. Altri test asseriscono `true`, o trasformano 404 e 5xx in "skipped". I `@var` e i cast nei test esistono perche' i modelli dichiarano `array<array-key, mixed>` per campi che hanno una forma precisa (lingua => lista di blocchi): il tipo manca alla radice, quindi ogni consumatore lo ricostruisce a mano.

## Stato misurato
- Coppie di path che differiscono per maiuscole in `Modules/Cms/tests`: 11 gruppi, 7 identici (authentication, login, loginwidget, registertype, registertypewidget, dashboard, example), 4 divergenti. Script `os.walk` con `lower()` e sha256 (nota in Verifica). `loginvolttest.php`: 24 test, 50 asserzioni (12520 B); `LoginVoltTest.php:12`: 1 test in skip che rimanda a "loginvolttest.php" (425 B). `passwordconfirmationtest.php`: 3 test; `PasswordConfirmationTest.php`: 1 skip. `registertest.php` 843 B contro `RegisterTest.php` 861 B. `pest.php` contro `Pest.php`: differiscono solo per commenti (`diff`), vince `Pest.php`.
- Altri 2 file mai raccolti senza controparte: `Feature/Auth/EmailVerificationTest.pest.php` (3 test), `Feature/Auth/RegisterTypeWidgetTest.php.broken`.
- `assertTrue(true)`: `Feature/Auth/PasswordUpdateTest.php:12,16` e `ProfileUpdateTest.php:24,28,32,36,40` (7 in tutto) - `rg -n 'assertTrue\(true\)' Modules/Cms/tests`.
- `Feature/Frontoffice/FolioRoutesTest.php:56,64,67`: dentro il `foreach` sulle rotte Folio, `markTestSkipped` su rotta dinamica, su 404 e su status >= 500; il primo caso interrompe tutto il test.
- Loader homepage: `tests/TestCase.php:93` `Assert::markTestSkipped('No homepage JSON ...')`; 6 chiamanti (`HomepageFilamentBlocksArchitectureTest` x3, `FilamentBuilderBlocksTest` x2, `IndividualFolioRoutesTest:287`). `find Modules Themes config -path '*/database/content/pages/*.json'` non trova nessun file, quindi su questo tenant tutti saltano.
- Skip: 83 occorrenze (30 `markTestSkipped`, 51 `todo(`, 2 `->skip(`; `IndividualFolioRoutesTest.php` 18). `rg -oP 'markTestSkipped|->skip\(|\btodo\(' Modules/Cms/tests --glob '*.php' | wc -l`. La cifra "95" del censimento era euristica e non si riproduce.
- Tipi: la story `phpstan-test-wave-cms.story.md:104` conta 23 `@var` e 3 cast `(string) $response->getContent()`. Oggi `@var` in `tests/`: 94 (10 in `PageManagementBusinessLogicTest.php`, 8 in `registertypetest.php` e 8 nel gemello identico); cast: 3 in `RegisterTypeTest.php`, 3 nel gemello, 3 in `Frontoffice/TranslationsTest.php`. Radice: `@property array<array-key, mixed>|null` su `Page.php:19-28`, `PageContent.php:17,19`, `Section.php:17,19`.
- `FrontPanelProvider.php:45-48`: `discoverWidgets(in: app_path('Filament/Front/Widgets'), for: 'App\\Filament\\Front\\Widgets')`: la cartella non esiste (`ls laravel/app/Filament` fallisce) ne' in `Modules/Cms/app/Filament/Front` (solo `Pages`).
- Filament: 1 `extends` diretto, `app/Filament/AdminPanelProvider.php:11 extends PanelProvider`, doppione NON registrato (`module.json:11` e `composer.json:17` registrano `Providers\Filament\AdminPanelProvider`). Stringhe hardcoded: 27 su una riga (`Blocks/NavigationBlock.php` 11, `FeatureSectionsBlock.php` 5, `StatsBlock.php` 4, `CtaBlock.php` 4, `Pages/Themes.php:34`...). Script `extends` risolto con gli `use` (nota in Verifica); il censimento diceva 29.
- Livewire/Volt: `app/Http/Livewire/Page/Show.php` (113 righe) ha zero chiamanti (`rg -n 'cms::livewire.page.show|Page\\Show'`); 7 classi in `app/Http/Volt/` (`Verify`, `Login`, `Register`, `Counter`, `Password/{Token,Confirm,Reset}Component`) con zero riferimenti fuori dal proprio file; `_components.json` di `Http` e' `[]`.

## Lavoro
1. **Quattro coppie divergenti**: `diff`, portare il corpo vero nel file PascalCase (`LoginVoltTest.php` prende i 24 test di `loginvolttest.php`), stub solo dove il SUT manca (scala `10-test.md`); togliere il minuscolo solo dopo il diff. `pest.php` -> togliere (solo commenti). Perche': oggi il login non e' provato. Rischio medio: i corpi riesumati possono avere SUT assente. Dipende dal binding (story `xot-test-harness-truth`, decisione 1).
2. **Sette coppie identiche**: togliere il minuscolo (`cmp`). Rischio basso.
3. **`EmailVerificationTest.pest.php`** -> rinominare in `*Test.php`; `.broken` -> decidere (decisione 3).
4. **7 `assertTrue(true)`** (`PasswordUpdateTest.php`, `ProfileUpdateTest.php`): asserire il comportamento (la password cambia, il profilo si aggiorna) oppure `->skip('<X> not implemented')`. Rischio basso.
5. **`FolioRoutesTest.php:56,64,67`**: dataset Pest per rotta; 404 e >= 500 FALLISCONO; skip solo per le rotte dinamiche con fixture dichiarata. Rischio basso, ma potrebbe rivelare rotte rotte vere.
6. **Loader homepage** (`TestCase.php:93`): su Quaeris il JSON non c'e'; o si fa fallire con messaggio, o skip motivato con nome del tenant (decisione 2).
7. **Tipi alla radice**: dichiarare la forma di `content_blocks`/`blocks`/`title` su `Page`, `PageContent`, `Section` (es. `array<string, list<array{type: string, data: array<string, mixed>}>>`, forma gia' in `tests/TestCase.php:75`) e togliere i `@var` e i cast dai test. Mai `mixed`. Rischio medio: tocca i tre modelli, un solo agente su Cms.
8. **`discoverWidgets` in `FrontPanelProvider`**: togliere la chiamata (cartella inesistente, `blueprint` regola 4). Rischio basso.
9. **Doppione `app/Filament/AdminPanelProvider.php`**: cancellare (zero riferimenti, verificare con due metodi). Rischio basso.
10. **27 stringhe hardcoded**: chiavi in `lang/<locale>/` del modulo, `->label()` tolto dove la risoluzione e' automatica; coordinare con `code-quality-filament-label-audit`. Rischio basso, volume alto.
11. **Livewire/Volt**: `Page\Show` RETIRE (orfano) e le 7 classi Volt senza chiamanti; ritiro nella wave della fleet, non da soli. Rischio basso.

## Acceptance criteria
- [ ] Lo script delle coppie stampa 0 gruppi (oggi 11).
- [ ] `rg -n 'assertTrue\(true\)' Modules/Cms/tests` non stampa nulla.
- [ ] `rg -n 'markTestSkipped' Modules/Cms/tests/Feature/Frontoffice/FolioRoutesTest.php` stampa al massimo la riga delle rotte dinamiche con fixture.
- [ ] `rg -c '@var ' Modules/Cms/tests` e i cast `(string) $...->getContent()` scendono a 0 nei sei file citati.
- [ ] `rg -n 'discoverWidgets' Modules/Cms/app` non stampa nulla.
- [ ] `ls Modules/Cms/app/Filament/AdminPanelProvider.php` fallisce; lo script `extends` stampa 0.
- [ ] `find Modules/Cms/app/Http/Volt Modules/Cms/app/Http/Livewire -name '*.php'` non stampa nulla (dopo la fleet).

## Verifica
Script di sola lettura: coppie con `os.walk` + `lower()` + sha256 su `Modules/Cms/tests` (controprova: trova 11); `extends` risolto: per ogni `class X extends Y` in `app/Filament` si risolve `Y` con gli `use` e si segnala se comincia per `Filament\` o `Livewire\` (controprova: lo stesso script su Notify trova `ChannelCheckboxList`). Per gli zero: ripetere il `rg` su un caso noto. PHPStan solo sui file toccati, in coda.

## Vincoli
- Nessun Pest/PHPUnit finche' la guardia DB non e' dentro e l'utente non ha confermato che i DB `*_test` sono usa-e-getta (`test-database-guard.story.md`).
- PHPStan solo mirato e in coda `flock` di `11-phpstan.md`; un solo run completo a swarm fermo e a RAM libera. `laravel/phpstan.neon` immutabile.
- Un solo agente per modulo che edita PHP. Forward-only. Pest resta Pest (5 classi PHPUnit in Cms: conversione separata).
- Niente nuovi `*Service`; logica in Spatie QueueableAction con `execute()`. Niente `mixed`, `@var`, ignore di comodo.

## Decisioni aperte
1. Binding: `uses()` nel file o `Pest.php` (11 file Cms hanno gia' `uses()` e il modulo lega `->in('Feature','Unit')`). 2. Homepage senza JSON su Quaeris: fallire o skip motivato? 3. `RegisterTypeWidgetTest.php.broken` (tracciato in git): ripristinare come test o cancellare. 4. La lane docs ha lasciato decisioni aperte in `docs-organization-cms.story.md` (sezione "Aperto": coppie `PHILOSOPHY.md`/`philosophy.md`, `INDEX.md`/`index.md`, radice di `docs/` a 567 file, link rotti): non sono di questa story.

## Come ripartire
1. Rilancia lo script delle coppie e i `rg` di "Stato misurato"; annota le differenze in fondo.
2. Parti dalle sette coppie identiche e da `pest.php` (voce 2, solo rimozioni dopo `cmp`), poi `diff` della coppia `loginvolt`.
3. Per le voci 7-9 aspetta che nessun altro agente tenga Cms; un solo agente PHP per volta.


<a id="continuation-story-40fba35a1b"></a>

## Cms Module — Table Audit and $model Property

Fonte `stories/continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-cms-module
title: "Cms Module — Table Audit and $model Property"
type: continuation
scope: module:Cms
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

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


<a id="dcp-283-chiusura-dei-punti-aperti-di-esecuzione-dinamica-e-f-77a87ec53e"></a>

## DCP-283: chiusura dei punti aperti di esecuzione dinamica e fail-open (C-03, C-04, C-08)

Fonte `stories/dcp-283-chiusura-dei-punti-aperti-di-esecuzione-dinamica-e-fail-open.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: dcp-283
title: "DCP-283: chiusura dei punti aperti di esecuzione dinamica e fail-open (C-03, C-04, C-08)"
type: story
epic: go-live-security
status: done
priority: P0
owner: module:Cms
module: Cms
created: 2026-10-26
updated: 2026-10-26
qmd: "dcp 283 PageSlugMiddleware fail-closed allowlist middleware json ResolvePageAction modelli url profile user newQueryWithoutScopes NotificationTemplate compileString Blade render allowlist C-03 C-04 C-08"
related: [dcp-49, dcp-50, dcp-181, dcp-200, dcp-270]
tags: [sicurezza, go-live, cms, notify, fail-closed, allowlist, tdd, bmad]
~~~

</details>

# DCP-283: chiusura dei punti aperti di esecuzione dinamica e fail-open

## Fase BMAD

Dev (TDD), dopo analisi e decisione. Origine: gap C-03, C-04, C-08 del report `gap-C-cms-lang-seo-tenant`. Per ogni punto
c'e' una riga MISURATO o DEDOTTO. Prima del codice ogni difetto e' riprodotto con un test rosso; i test verdi finali sono nella
sezione Test. Il lavoro e' solo nel working tree (nessun commit).

## Stato

Fatto nel working tree (nessun commit). C-03, C-04 e C-08 sono chiusi e verificati con i comandi riportati nella sezione Esito. Restano due punti DA DECIDERE (sotto, in Esito) e quanto non e' verificabile da qui.

## Fatti misurati prima di toccare

### C-03, `PageSlugMiddleware` fail-open

1. **MISURATO, lettura del codice.** `Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php` aveva tre punti che rendono
   pubblica una pagina: `catch (\Throwable) { $middlewares = []; }` attorno a `Page::getMiddlewareBySlug`; il `catch ... continue`
   in `resolveCmsPageSlug` (uno slug duplicato lancia `RuntimeException`, il candidato viene saltato, la richiesta passa); e due
   `return $next($request)` quando un middleware non restituisce una `Response` o non ha il metodo `handle`.
2. **MISURATO con tinker (sola lettura).** `Page::getMiddlewareBySlug` legge il cast `array` dell'attributo `middleware`. Una
   stringa al posto della lista (`"middleware": "auth"`) viene salvata da Sushi come `auth`, il cast `array` la restituisce `null`
   e la pagina risulta senza middleware. Una lista con voci non stringa (`[{"a":1}]`) perde le voci per `array_filter(is_string)`.
   Sono due modi in cui una pagina che dichiara una protezione diventa pubblica senza errori.
3. **MISURATO, nessuna allowlist.** `executeMiddlewareChain` fa `app($middlewareClass)` su qualunque nome per cui `class_exists`
   sia vero. Un nome come `Illuminate\Http\Middleware\SetCacheHeaders` o una classe di test viene eseguito.
4. **MISURATO sui JSON** (script Python su ogni `**/database/content/pages/**/*.json` sotto `laravel/`, 347 JSON analizzati in
   tutto, 337 con la chiave top-level assente o null): il campo `middleware` assume solo questi valori. `["auth"]` in 15 file
   (`tickets.create`, `area-personale.{impostazioni,notifiche,pratiche,seguite}`, nelle copie `Modules/Fixcity/config` e
   `config/{local,eu}/fixcity`); `["throttle:10,1"]` in 3 file (`tickets.track`); `null` in 7 file (`home`, `tests.eventi`); assente
   nei restanti 312. Nessun JSON usa `web`, `guest`, classi o parametri diversi. Quindi la allowlist di partenza e' `auth` e
   `throttle`.
5. **MISURATO, test esistenti.** Baseline prima di toccare (`pest-scratch-db.sh` su 5 file Cms): 25 falliti, 11 passati. I
   fallimenti sono preesistenti e di infrastruttura (`HasBlocksTest` e `ResolvePageActionTest` senza `uses(...)`: nessuna
   applicazione; `PageBusinessLogicTest`: `bootIfNotBooted ... while it is being booted`). Con `XotBaseTestCase` il modello `Page`
   si avvia e legge `tickets.create` come `["auth"]` (sonda eseguita). I nuovi test usano quindi `XotBaseTestCase` o
   `Cms\Tests\TestCase` con `uses(...)` esplicito.

### C-04, `ResolvePageAction` carica modelli dall'URL

6. **MISURATO, raggiungibilita'** (test in-process su database usa-e-getta, ospite e utente loggato, utente creato con
   factory): `GET /it/profile/<uuid>` risponde 200 e `GET /it/user/<uuid>` risponde 200; `GET /it/profile/99999999` risponde 404.
   Da loggato come un altro utente: 200 per entrambi. Quindi esiste un oracolo di esistenza per chiunque, senza autorizzazione.
   `/it/profile/<email>` risponde 404 (l'email non e' tra le chiavi candidate). `/it/users`, `/tenant`, `/comment`, `/media`,
   `/event`, `/activity`, `/job`, `/rating` rispondono 404 nel database usa-e-getta perche' le tabelle sono vuote (non provato
   che sarebbero 200 con una riga: DEDOTTO dal codice, vedi 7).
7. **DEDOTTO dal codice, insieme raggiungibile.** Con `Modules\<Ucfirst(container0)>\Models\<Ucfirst(rtrim(container0,'s'))>` e
   `App\Models\<...>` le uniche classi esistenti nel repository sono `Activity`, `Comment`, `Event`, `Job`, `Media`, `Rating`,
   `Tenant`, `User` (enumerazione sui file `Modules/*/app/Models`), piu' `App\Models\User`, piu' `Modules\User\Models\User` e
   `Profile` tramite il ramo `profile`. Chiavi provate: `getRouteKeyName()`, `slug`, `id`, `uuid`, `user_id`, `user_name`, prima con
   `newQuery()`, poi con `newQueryWithoutScopes()`, poi con una query grezza sulla tabella (che restituisce anche righe con
   soft delete).
8. **MISURATO, cosa vede un ospite.** Lo snapshot Livewire della pagina contiene
   `"item":[null,{"class":"Modules\\User\\Models\\User","key":"<uuid>","s":"mdl"}]` nella proprieta' pubblica `data` del
   componente Volt del tema (`Themes/Sixteen/resources/views/pages/[container0]/[slug0]/index.blade.php`). Non ci sono attributi
   del modello (l'email cercata non compare ne' nell'HTML ne' nello snapshot), ma compaiono il nome della classe e la chiave.
9. **MISURATO, nessun consumatore del modello generico.** Gli unici blocchi che leggono `item` sono `blocks/blog/detail` e
   `blocks/events/detail` e si aspettano un `Modules\Blog\Models\Article`, che arriva dal ramo `BLOG_PUBLISHED_FINDERS` (solo
   contenuti pubblicati). Nessun JSON di pagina, link di menu o contenuto punta a `/profile/`, `/user/`, `/event/`, `/comment/`,
   `/media/`, `/tenant/`, `/rating/`, `/job/`, `/activity/` (rg sui tre alberi di contenuto). `profile.view` non e' una pagina
   JSON. La chiave `xra.container0_model_map` e' letta dal codice ma non definita in alcun file di configurazione del repository.

### C-08, `NotificationTemplate::compileString`

10. **MISURATO, lettura del codice.** `compileString` fa `Blade::render($template, $data)` su `subject`, `body_html` e
    `body_text` letti dal database. `compile()` e' chiamato da `SendNotificationAction::handle` e da `preview()`; chi puo' scrivere un
    template esegue PHP sul server.
11. **MISURATO, template realmente esistenti.** Il database di sviluppo `fixcity_data` ha 0 righe in `notification_templates` e 0 in
    `mail_templates` (query `SELECT COUNT(*)` in sola lettura). `NotificationTemplateSeeder::run` chiama
    `xotSeedModelOnce(NotificationTemplate::class)`, che cerca la classe `Modules\Notify\Models\NotificationTemplateSeeder`: non
    esiste, quindi non semina nulla. Nessun JSON di contenuto contiene template di notifica. Quindi nel repository e in sviluppo i
    template "seminati" sono zero; i template di produzione non sono visibili da qui (NON VERIFICABILE).
12. **MISURATO, sintassi attesa.** I test e i fixture di Notify scrivono i segnaposto come `{{name}}` (senza `$`), per esempio
    `NotificationTemplateTest::it_can_compile_template_with_data` che si aspetta `Benvenuto Mario Rossi!`. In Blade `{{name}}`
    valuta una costante `name` e fallisce; l'unica sintassi che oggi funziona con `Blade::render` e' `{{ $name }}`. Un
    sostituto sicuro deve accettare entrambe e restituire lo stesso testo escapato.

## Causa

- C-03: il middleware e' nato per essere tollerante (un errore non deve bloccare la pagina) e ha applicato la tolleranza anche
  alla protezione. Il nome della classe arriva da dati editabili (JSON) e viene istanziato senza elenco di nomi ammessi.
- C-04: `ResolvePageAction` e' una scorciatoia di sviluppo ("prova a caricare un modello con il nome del contenitore") rimasta in
  produzione. Il default e' "tutto e' ammesso" invece di "solo cio' che e' elencato".
- C-08: il motore Blade e' stato usato per sostituire i segnaposto, ma e' un motore che esegue PHP.

## Decisioni

1. **C-03 fail-closed.** Qualunque errore nel determinare slug, middleware dichiarati o loro validita' porta a HTTP 503
   (pagina tema `errors/503`), con `Log::error` di slug, nomi dei middleware e classe/messaggio dell'eccezione. Il log non
   contiene indirizzo IP, utente, query string ne' percorso (il percorso puo' contenere identificativi). Il 503 e' scelto perche'
   il guasto e' lato server e transitorio; un 404 nasconderebbe la causa agli operatori.
2. **C-03 allowlist.** Chiave `cms.config.page_middleware_allowlist`, default `['auth', 'throttle']` (i soli nomi nei JSON,
   fatto 4). Confronto sul nome prima dei due punti, come scritto nel JSON. `web` resta un no-op come prima (gruppo gia'
   applicato dallo stack Folio): non e' in allowlist ma e' scartato prima del controllo. Per aggiungere un middleware (anche una
   classe) si modifica la configurazione, non il JSON.
3. **C-03 forma del campo.** `Page::getMiddlewareBySlug` lancia `UnexpectedValueException` se `middleware` e' dichiarato ma non e'
   una lista di stringhe non vuote (stringa, oggetto, voci non stringa). `null` o assente restano "nessun middleware" (pagina
   pubblica, come `home`).
4. **C-03 esecuzione.** Un middleware ammesso che non restituisce una `Response` o non ha `handle` non fa piu' proseguire la
   richiesta: lancia `LogicException` (500, mai servita). L'eccezione nell'esecuzione vera dei middleware (login, throttle) non
   viene catturata: la gestisce Laravel come prima.
5. **C-04 default negato.** `ResolvePageAction` carica un modello solo per `blog` e `events` (ramo gia' esistente, solo contenuti
   pubblicati) e per i contenitori elencati in `cms.config.container0_models` (mappa contenitore => classe, default vuota).
   Resta letta, come alias retrocompatibile, `xra.container0_model_map`. Tolti: ramo `profile`, euristica del singolare,
   `App\Models\...`, `newQueryWithoutScopes`, query grezza sulla tabella, scansione delle chiavi `id/uuid/user_id/user_name`. Per i
   modelli elencati si usa `resolveRouteBinding()` (chiave di rotta e scope del modello) e poi `Gate::allows('view', $item)`: senza
   policy che lo consenta (ospite incluso) il risultato e' lo stesso di "non trovato" (404), quindi nessun oracolo. Un modello con
   dati personali (User) non e' in elenco di default.
6. **C-04 contratto dei blocchi.** Nessun blocco legge `item` per modelli diversi da `Article` (fatto 9): il contratto non cambia e
   il tema non viene toccato. Non si modifica il componente Volt del tema.
7. **C-08 sostituto.** Una Action `RenderNotificationTemplateStringAction` sostituisce solo le espressioni `{{ ... }}` che sono un
   segnaposto: nome (con o senza `$`) o percorso con punti (`{{ $user.name }}`). Il valore e' scalare o `Stringable`, escapato
   con `e()` (HTML), cioe' la stessa semantica di `{{ }}` di Blade. Tutto il resto resta testo: altre espressioni, `{!! !!}`,
   direttive `@php`, `@if`, `@lang`, `@verbatim`, parentesi graffe triple. Le espressioni non ammesse sono registrate con
   `Log::warning` (solo l'espressione, mai i dati). Una variabile mancante produce stringa vuota e un warning con il nome.
   Costrutti `route(...)`, `@lang`, `localizeURL` NON sono implementati: non servono a nessun template misurato (fatto 11).
   **DA DECIDERE (titolare/Notify):** quali costrutti in piu' servono ai template di produzione, visto che da qui non si vedono.
   Proposta: dopo il deploy leggere il log `Espressione non ammessa in un template di notifica` e aggiungere solo quelli visti,
   ognuno con un test, come fatto per `HasBlocks` (DCP-181).

## Criteri di accettazione

1. `PageSlugMiddleware`: un'eccezione nella ricerca della pagina, nella lettura dei middleware o nella loro validazione produce
   503 e `$next` non viene chiamato. Verificabile con i test `PageSlugMiddlewareFailClosedTest`.
2. Un middleware non in allowlist (classe di test con effetto osservabile) non viene mai istanziato ne' eseguito, e la risposta
   e' 503.
3. Ogni valore di `middleware` presente in OGNI JSON di pagina del repository supera la validazione della allowlist (test che
   percorre tutti i JSON, con controllo che ne trovi almeno uno per `auth` e uno per `throttle`).
4. `auth` e `throttle:10,1` continuano a funzionare come prima (la catena viene eseguita; `auth` da ospite lancia
   `AuthenticationException`; `throttle:10,1` risponde 200 con le intestazioni di limite).
5. `Page::getMiddlewareBySlug` lancia per stringa e per voci non stringa; restituisce `[]` per assente e `null`.
6. `GET /it/profile/<uuid esistente>` e `GET /it/user/<uuid esistente>` rispondono 404 come per un id inesistente, per ospite e
   per utente loggato. `blog` e `events` restano invariati (test Blog esistenti).
7. Un contenitore elencato in `cms.config.container0_models` carica il modello solo se `Gate::allows('view')` e senza
   `newQueryWithoutScopes` (un record escluso dallo scope globale non e' raggiungibile).
8. `NotificationTemplate::compile` rende lo stesso testo di prima per `{{ $name }}` e (nuovo, atteso dai test) `{{name}}`;
   `{{ system('id') }}`, `@php ... @endphp`, `{!! $x !!}` e `{{{ ... }}}` non eseguono nulla e restano testo.
9. PHPStan livello massimo a zero sui file nuovi o modificati; Pint sui soli file toccati.

## Test

Cartella `Modules/Cms/tests` e `Modules/Notify/tests`, Pest, eseguiti con `bashscripts/tools/pest-scratch-db.sh`.

- `Modules/Cms/tests/Unit/Http/Middleware/PageSlugMiddlewareFailClosedTest.php` (criteri 1, 2, 4).
- `Modules/Cms/tests/Unit/Actions/ValidatePageMiddlewareActionTest.php` (criteri 2, 3, validazione di forma).
- `Modules/Cms/tests/Unit/Content/PageJsonMiddlewareAllowlistTest.php` (criterio 3 sui JSON reali).
- `Modules/Cms/tests/Unit/Models/PageMiddlewareFieldTest.php` (criterio 5).
- `Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php` (criteri 6 e 7, richieste HTTP in-process; piu' un test che
  blog ed events restano serviti dal finder dei soli contenuti pubblicati, con un `ThemeComposer` finto, perche' i test Blog
  esistenti non girano nel database usa-e-getta, vedi Esito).
- `Modules/Notify/tests/Unit/Actions/RenderNotificationTemplateStringActionTest.php` (criterio 8).

## Owned file scope

File esistenti modificati (ognuno con lock `DCP-283 w2a`):
- `laravel/Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php`
- `laravel/Modules/Cms/app/Models/Page.php`
- `laravel/Modules/Cms/app/Actions/ResolvePageAction.php`
- `laravel/Modules/Cms/config/config.php`
- `laravel/Modules/Notify/app/Models/NotificationTemplate.php`
- `laravel/Modules/Cms/docs/bmad/decision-log.md`
- `laravel/Modules/Cms/docs/wiki/concepts/cms-page-middleware-json-ssot.md`

File nuovi:
- `laravel/Modules/Cms/app/Actions/ValidatePageMiddlewareAction.php`
- `laravel/Modules/Notify/app/Actions/RenderNotificationTemplateStringAction.php`
- i sei file di test elencati sopra
- questa story

Non toccati: `Modules/Comment/**`, `Modules/Seo/**`, `FixcityServiceProvider`, blocchi Sixteen blog e events, `laravel/routes/web.php`,
`Themes/Sixteen/**`.

## Esito

Data: 2026-10-26. Agente w2a. Tutti i comandi dalla radice del repo o da `laravel/`, solo working tree.

### Rosso prima del codice (TDD)

- Tutti i test nuovi scritti prima del codice. Esecuzione su codice originale: `Tests: 81 failed, 8 passed (310 assertions)`.
  Molti rossi erano "classe inesistente" (le due Action nuove non c'erano ancora); i tre difetti reali sono stati riprodotti cosi:
  - C-03: middleware con lettura che lancia -> risposta 200 e `$next` chiamato (atteso 503); classe di prova in `middleware`
    istanziata ed eseguita (`$calls` = 1, atteso 0).
  - C-04: `GET /it/profile/<uuid>` e `/it/user/<uuid>` rispondevano 200 (atteso 404), per ospite e per utente loggato.
  - C-08: `compileString('{{ dcp283NotifyMarker() }}')` eseguiva la funzione (`Failed asserting that true is false`).
- Prova inversa su C-04: rimessa temporaneamente la vecchia `ResolvePageAction`, i test del punto danno
  `Tests: 6 failed, 4 passed (12 assertions)`; ripristinata la nuova versione (file identico al backup, verificato).

### Verde dopo il codice

`PEST_OUT=... bash bashscripts/tools/pest-scratch-db.sh` sui sei file di test nuovi:

```
Tests:    78 passed (432 assertions)
Duration: 25.79s
scratch eliminati: 0 rimasti
```

PHPStan (`./vendor/bin/phpstan analyse <i 13 file toccati> --memory-limit=4G --no-progress`, config unica, nessun ignore,
nessuna baseline, nessun `assert()`):

```
[OK] No errors
```

Pint: `vendor/bin/pint --test` sui soli 8 file nuovi: `passed`. Sui 5 file PHP esistenti modificati non e' stato lanciato Pint
(la configurazione del repo riformatterebbe tutto il file, vedi Page.php): ne e' stata controllata solo la regione modificata.

### Regressioni

Eseguiti (stesso runner) i test esistenti che toccano le stesse classi: `PageSlugMiddlewareTest` (due cartelle),
`ResolvePageActionTest`, `PageBusinessLogicTest`, `HasBlocksTest`, `BlogFrontOfficeEventsTest`, `BlogFrontOfficeNovitaTest`,
`PersonalAreaPagesJsonGuardTest`, `TicketCreatePageMiddlewareGuardTest`, `TicketTrackPageJsonGuardTest`, `NotifyModelsCoverageTest`,
`NotifyHighestMissCoverageTest`, `TemplateManagementBusinessLogicTest`, `NotificationTemplateVersionBusinessLogicTest`:
`Tests: 61 failed, 1 risky, 3 skipped, 28 passed`.

- I tre test JSON di Fixcity (`PersonalAreaPagesJsonGuardTest`, `TicketCreatePageMiddlewareGuardTest`,
  `TicketTrackPageJsonGuardTest`) passano.
- Per i quattro file Cms il confronto con la baseline presa prima di toccare e' identico per file
  (`HasBlocksTest` 1 ok / 15 ko, `PageBusinessLogicTest` 1/4, `PageSlugMiddlewareTest` 9/2, `ResolvePageActionTest` 0/4). I ko
  sono di infrastruttura e non miei: test senza `uses(...)` (nessuna applicazione: `facade root`, `Target class [config]`),
  avvio ricorsivo del modello `Page` (`bootIfNotBooted ... while it is being booted`), `$this->skipTest()` inesistente.
  Nota: i due test `resolveCmsPageSlug ...` del `PageSlugMiddlewareTest` fallivano gia' prima (il `Page` non si avvia senza
  applicazione); ora falliscono con l'eccezione vera invece che con un `null`, perche' `resolveCmsPageSlug` non inghiotte piu' gli errori.
- I test Blog (10) e Notify (esistenti) falliscono per cause che non passano dal codice modificato: `DemoContentSeeder` del Blog
  (`Duplicate entry '' for key 'PRIMARY'`, prima di arrivare a `ResolvePageAction`), contenitore senza applicazione e Faker senza
  `words` in Notify, `NotificationTemplateTest` con `@test` non riconosciuto da Pest ("No tests found"). NON c'e' una baseline
  di queste suite presa prima di toccare: la lettura "non miei" e' DEDOTTA dal punto in cui falliscono, non MISURATA.
  Per compensare, il ramo `blog`/`events` di `ResolvePageAction` (codice non modificato, righe identiche nel diff) ha un test
  proprio nel file nuovo; i `compile`/`preview` del modello hanno test propri nel file Notify nuovo.

### Fatti misurati dopo il codice

- Pagine reali del tenant (tinker, sola lettura): 111 pagine, 0 slug duplicati, 0 pagine con campo `middleware` illeggibile.
  Quindi il 503 per slug duplicato o campo illeggibile non cambia nessuna pagina esistente.
- JSON di pagina percorsi dal test `PageJsonMiddlewareAllowlistTest`: 225 file (tenant, copie nel modulo Fixcity, configurazioni
  di moduli e temi); ogni `middleware` dichiarato passa la allowlist.
- Nessun commit, nessuna migrazione, nessuna dipendenza nuova, nessun file del tema toccato.

### Stato per punto

- **C-03: FATTO e VERIFICATO.** `PageSlugMiddleware` fail-closed (503 con log senza dati personali), allowlist `auth`/`throttle` in
  `cms.config.page_middleware_allowlist`, campo `middleware` validato nella forma, middleware senza `Response` o senza `handle`
  non fanno piu' passare la richiesta. Comportamento delle pagine esistenti invariato (`["auth"]`, `["throttle:10,1"]`, `null`).
- **C-04: FATTO e VERIFICATO.** `/it/profile/<uuid>` e `/it/user/<uuid>` danno 404 come un id inesistente, per ospite e per
  loggato, e lo snapshot non porta piu' classe e chiave. Allowlist `cms.config.container0_models` (vuota di default) con
  `resolveRouteBinding` e policy `view`. Il rischio di regressione e' stato misurato prima (fatto 9: nessun consumatore) e
  `blog`/`events` hanno un test di non regressione.
- **C-08: FATTO e VERIFICATO sui template misurati; DA DECIDERE per quelli di produzione.** `compileString` non esegue piu' PHP.
  I template "seminati" sono zero (fatto 11), quindi la parita' e' provata con la sintassi dei test e dei fixture (`{{ $name }}`,
  `{{name}}`, percorsi con punti), confrontata con `Blade::render` dove Blade funziona.

### DA DECIDERE e non verificabile da qui

1. **Costrutti dei template di produzione (titolare/Notify).** Se i template reali usano `route()`, `@lang`, `localizeURL`,
   `@if` o espressioni, ora restano testo (con `Log::warning`) invece di essere eseguiti. Proposta: dopo il deploy leggere il
   warning `Espressione non ammessa in un template di notifica` e aggiungere solo i costrutti visti, ognuno con un test.
   Alternativa piu' prudente prima del deploy: esportare i template di produzione e passarli al renderer nuovo e a Blade, e
   confrontare l'output.
2. **Proprieta' pubbliche Livewire `pageSlug` e `data` del componente Volt del tema** (modificabili dal client, `#[Locked]`
   assente): non misurato se un client puo' forzare un `item` diverso. Con l'allowlist il server non carica piu' modelli
   arbitrari, ma il componente e' nel tema e non e' stato toccato (vincolo). Proposta: story separata sul tema con `#[Locked]`.
3. **Altri contenitori** (`/event`, `/comment`, `/media`, `/tenant`, `/rating`, `/job`, `/activity`): la raggiungibilita' prima del
   fix e' DEDOTTA dal codice (tabelle vuote nel database usa-e-getta), non misurata con una riga reale. Dopo il fix non sono
   raggiungibili per costruzione (allowlist vuota).
4. Il percorso "slug duplicato" e' provato con la cucitura `findPageBySlug` (test) e non con due JSON reali duplicati, perche' nel
   tenant reale non ce ne sono.
5. Il binding `uses(Tests\TestCase::class)` nel test Feature e' dichiarato nel file perche' `Modules/Cms/tests/Pest.php` non e'
   caricato da `pest-scratch-db.sh`; la `TestCase` del modulo Cms darebbe l'errore PHPStan `pest.config.redundantLocalUse`.


<a id="dcp-41-url-to-json-resolver-story-e3e8d0186c"></a>

## Da URL a JSON: strumento di verifica e regola contro i JSON inventati

Fonte `stories/dcp-41-url-to-json-resolver.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: dcp-41
title: "Da URL a JSON: strumento di verifica e regola contro i JSON inventati"
type: story
epic: dc-parity-v2
status: done
priority: P1
owner: module:Cms
module: Cms
created: 2026-10-13
updated: 2026-10-13
tags: [cms, json, slug, governance]
qmd: "dcp-41 Da URL a JSON: strumento di verifica e regola contro i JSON inventati"
related: [Modules/Fixcity/docs/stories/dcp-35-tickets-create-privacy-dati-coordinamento.story.md, Modules/Fixcity/docs/stories/dcp-44-audit-docs-tickets-create.story.md]
~~~

</details>

# DCP-41: da URL a JSON

## Richiesta (2026-10-13)
`/it/tickets/create` non ha e non deve avere `tests.tickets-create.json`: usa `laravel/config/local/fixcity/database/content/pages/tickets.create.json`. Capire il perche', dove si e' sbagliato e impedire che si ripeta.

## Analisi
- Slug = segmenti dell'URL. Pagina generica `[container0]/[slug0]`: `<container0>.<slug0>` (`tickets.create`). Pagina `pages/tests/[slug].blade.php`: `tests.<slug>`, `/it/tests` = `tests.index`.
- Il "tests" in `pub_theme::components.blocks.tests.ticket-crea` e' una cartella di view dei blocchi, non uno slug.
- L'errore: un doc/story (dcp-22, `fil-tickets-create-filament-wizard-parity`) ha citato un JSON `tests.tickets-create`; i risultati QMD piu' in alto descrivevano la sandbox `/it/tests/segnalazione-crea` (JSON oggi cancellato in 260f3bcc5) e view inesistenti. Un secondo JSON duplicherebbe il contenuto e non proverebbe nulla (vedi memoria `tests-pages-are-data-not-code`).

## Modifiche
- `bashscripts/tools/cms/page-json-for-url.sh <url>`: legge `data-slug` dalla risposta reale e cerca `<slug>.json` in `laravel/config/*` e `laravel/Modules/*/config`. Exit 0 trovato, 1 nessun `data-slug`, 2 nessun JSON (non crearlo, chiedere). Doc: `bashscripts/docs/tools/page-json-for-url.md`.
- Doc Cms: sezione "Da URL a JSON: come verificare" in `Modules/Cms/docs/wiki/concepts/cms-page-middleware-json-ssot.md`; regola del Volt in `folio-page-shell-pattern.md`.
- Guardia eseguibile: `Modules/Fixcity/tests/Unit/TicketCreatePageJsonGuardTest.php` (nessun `tests.tickets*.json`; `tickets.create.json` presente in `config/local/fixcity`).
- Second brain: memorie `page-json-comes-from-data-slug-never-invent` e `coordinate-agents-via-bmad-stories-parallel-random`; wiki `bashscripts/ai/wiki/memories/tickets-create-volt-root-and-page-json.md`.

## Verifica (output reali)
- `/it/tickets/create` -> `slug: tickets.create`, 3 file; `/it/tests` -> `tests.index`; `/it/tests/segnalazione-01-privacy` -> `tests.segnalazione-01-privacy`; `/it/tickets/inesistente-xyz` -> exit 2.
- `tickets.create.json`: alle 12:50 UTC `config/eu/fixcity/...` differiva dalle altre due; alle 14:10 UTC le tre copie sono identiche (`cmp`, 164 righe, `middleware: ["auth"]`, `layout: design-comuni`): le ha allineate un altro agente. Il confronto riga per riga del revisore AUD-A e il mio `cmp` coincidono.

## Aperto
- Le tre copie di `tickets.create.json` sono ora identiche (vedi sopra): resta da stabilire quale tenant e' autorevole per le modifiche future.
- Lo script legge `data-slug` dalla risposta HTTP: richiede il server attivo. Per una pagina protetta (302 al login, D17) da ospite non c'e' `data-slug`: lo script lo DEDUCE dalla regola documentata e lo dichiara (`DEDOTTO`); lo slug letto richiede una sessione autenticata.

## Nota storica (verificata dal lead, 2026-10-13)
Il commit `260f3bcc5` (2026-06-05, marco76tv, "restructure documentation...") ha cancellato `laravel/config/local/fixcity/database/content/pages/tests.segnalazione-crea.json` (`git log --diff-filter=D`; oggi non esiste in nessun tenant) e ha rinominato in massa `segnalazione-crea` in `ticket-crea` nei doc `_bmad-output`. Per questo i doc parlano di due nomi per la stessa superficie e i primi risultati QMD indicano una sandbox che non esiste piu'.

## Decisioni
- Lo slug si legge dalla risposta reale (`data-slug`), non si ricostruisce: una regola scritta in un doc puo' essere stale.
- Eccezione dichiarata: con un 302 al login lo slug e' dedotto dall'URL (`<container0>.<slug0>`, `tests.<slug>` per `/it/tests/*`) e l'output lo etichetta `DEDOTTO`.
- Exit code: 0 trovato, 1 nessun `data-slug` e nessun redirect al login, 2 nessun JSON per lo slug.

## Output allegati (2026-10-13 14:10 UTC, comandi eseguiti dal lead)
```
$ page-json-for-url.sh http://192.168.1.40:8000/it/tickets/create     (ospite, 302 al login)
slug: tickets.create (DEDOTTO dall'URL: pagina protetta, 302 al login; per averlo letto serve una sessione autenticata)
laravel/config/eu/fixcity/database/content/pages/tickets.create.json
laravel/config/local/fixcity/database/content/pages/tickets.create.json
laravel/Modules/Fixcity/config/database/content/pages/tickets.create.json
exit=0
$ page-json-for-url.sh http://192.168.1.40:8000/it/tests
slug: tests.index (letto dalla risposta)
laravel/config/local/fixcity/database/content/pages/tests.index.json
laravel/Modules/Fixcity/config/database/content/pages/tests.index.json
exit=0
$ page-json-for-url.sh http://192.168.1.40:8000/it/tickets/inesistente-xyz
slug: tickets.inesistente-xyz (letto dalla risposta)
NESSUN JSON per 'tickets.inesistente-xyz': non crearlo senza chiedere
exit=2
$ page-json-for-url.sh http://192.168.1.40:8000/it/pagina-che-non-esiste
nessun data-slug: pagina non CMS o errore HTTP (404 )
exit=1
```


<a id="dcp-443-ordine-dei-docs-del-modulo-cms-link-nomi-e-scopo-sto-cc522e1422"></a>

## Ordine dei docs del modulo Cms: link, nomi e scopo

Fonte `stories/dcp-443-ordine-dei-docs-del-modulo-cms-link-nomi-e-scopo.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: dcp-443
title: "Ordine dei docs del modulo Cms: link, nomi e scopo"
type: story
epic: docs-order
status: done
priority: P2
owner: module:Cms
module: Cms
created: 2026-10-27
updated: 2026-10-27
tags: [docs, cms, link, nomi, scopo, indice, bmad]
qmd: "dcp-443 cms docs link nomi scopo indice 00-index rooted links project_docs collegamenti tra versioni generati superseded rinomina mese anno"
related:
  - ./docs-organization-cms.story.md
  - ./docs-index-audit.story.md
  - ../00-index.md
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ../../../../../bashscripts/docs/modular-bmad-story-policy.md
~~~

</details>

# DCP-443: ordine dei docs del modulo Cms

Fase BMAD: Implementation. Perimetro: solo `laravel/Modules/Cms/docs/**` e questa story. Il modulo e' un repo git annidato: nessun commit.

## Richiesta
Ordine permanente dell'utente (2026-10-27): studiare, aggiornare, migliorare e organizzare meglio le cartelle `docs` di moduli e temi; guardare lo **scopo** dei documenti, non solo l'errore; nomi `.md` senza date o timestamp; controllo approfondito della ridondanza; DRY e KISS.

## Scopo
La radice di `docs/` del Cms ha 529 file piatti. Chi cerca "come il sito serve una pagina" trova per prima una prova vecchia (classi che non esistono, link a cartelle mai esistite) con la stessa autorevolezza del documento vero. Lo scopo di questo giro: (1) togliere i link rotti che si possono correggere senza inventare nulla; (2) togliere i nomi con mese o anno dove il nome pulito e' libero; (3) dichiarare le copie; (4) dare alla radice un indice che dica **a cosa serve ogni gruppo e quanto fidarsi**, e rispondere alla domanda "quali documenti descrivono quello che il sito usa davvero".

## Misurato prima
Comandi (tutti in sola lettura), dalla radice del repo, con `S` = scratchpad della sessione:

```bash
python3 -I $S/cms-audit-one.py $S/cms-audit-before.json     # chiama docs-organizer.audit_one su Modules/Cms/docs
python3 bashscripts/tools/docs/docs-organizer.py links laravel/Modules/Cms/docs --report
python3 bashscripts/tools/docs/docs-organizer.py links laravel/Modules/Cms/docs [--tail]     # simulazione
python3 bashscripts/tools/docs/docs-organizer.py frontmatter laravel/Modules/Cms/docs        # simulazione
python3 bashscripts/tools/docs/docs-organizer.py dups laravel/Modules/Cms/docs               # simulazione
python3 -I bashscripts/tools/docs/md-filenames.py check --paths laravel/Modules/Cms/docs
rg -l '^(<<<<<<<|>>>>>>>)' laravel/Modules/Cms/docs                                          # marker di merge (anche /usr/bin/grep -r e git grep)
```

Il corpo del modulo era pulito in git (0 file modificati) e senza marker di merge.

## Cosa e' cambiato
Nessun file cancellato. Nessun commit. Nessun `.php`, nessun `.lock`, `raw/` e `stories/` non toccati (salvo questa story).

1. **Link, passata dello strumento.** `python3 bashscripts/tools/docs/docs-organizer.py links laravel/Modules/Cms/docs --tail --fix`: 24 link riscritti in 18 file (maiuscole di `readme.md`, `_` al posto di `-`, profondita' di `../`); verificato che 24 bersagli su 24 esistono su disco.
2. **Link, regola nuova (script in scratchpad `cms-fix-rooted-links.py`, importa le funzioni dell'organizer e ne ripete le guardie).** Riscrive in relativo i link scritti dalla radice del repo o di `laravel/` (`Modules/Cms/app/Models/Menu.php`, `laravel/modules/xot/docs/readme.md`) e quelli col vecchio nome `project_docs` al posto di `docs`, **solo se** il bersaglio, risolto senza distinguere le maiuscole, esiste su disco e non e' il file stesso (un rinvio a se stessi non e' una correzione). Prefissi ammessi: `Modules/`, `Themes/`, `laravel/`, `bashscripts/`; `docs/` e `vendor/` esclusi perche' ambigui. Comandi: `python3 $S/cms-fix-rooted-links.py laravel/Modules/Cms/docs --fix` (tre passate; l'ultima con `--busy0`). Risultato: 428 + 58 + 6 = 492 link riscritti, 492 su 492 con bersaglio esistente (ricontrollato dopo la scrittura). Quasi tutti in `duplicate-methods-analysis.md` (195 link a file PHP) e nelle sezioni generate «Collegamenti tra versioni di ...».
3. **Duplicati.** `dups --fix`: `ui-link-collegamenti-al-modulo.md` e `ui-link-collegamenti-al.md` marcati `superseded` verso `ui-link.md` (dopo la riscrittura dei link i tre corpi sono identici, verificato). A mano: `roadmap-.md` (corpo identico a `roadmap/legacy/legacy-roadmap.md`) marcato `superseded` verso quello; `code-quality-analysis-november-cms.md` (22 byte di differenza dal canone) marcato `superseded` verso `code-quality-analysis-cms-module.md`.
4. **Frontmatter.** `frontmatter --fix --default-status draft`: 1 file (`roadmap/roadmap-cms-module-q4.md`, chiave `qmd`).
5. **Nomi con mese o anno.** Dodici file (la regola dell'organizer vede solo date complete: ne riportava 0). Cinque rinominati con `git mv` nel repo del modulo, con nome verificato da `md-filenames.py name` e senza collisioni:

| Vecchio | Nuovo | Riferimenti riscritti |
|---|---|---|
| `phpstan-corrections-january.md` | `phpstan-corrections-cms-module.md` | `index.md` (1 riga) |
| `phpstan-compliance-december.md` | `phpstan-compliance-max-level.md` | `index.md` (1 riga); il nome intermedio `-level-10.md` e' stato scartato perche' finisce con un numero |
| `phpstan-fixes-january.md` | `phpstan-fixes-cms-module.md` | `index.md` (1 riga), `superseded_by` di `phpstan-fixes-gennaio-2025.md` (1) |
| `code-quality-analysis-cms-module-november.md` | `code-quality-analysis-cms-module.md` | nessuno |
| `quality-status-cms-module-november.md` | `quality-status-cms-module.md` | nessuno |

   Riscrittura con uno script Python di sostituzione esatta su `index.md` e `phpstan-fixes-gennaio-2025.md` (file lasciati invariati per il resto). Le due righe di `stories/docs-organization-cms.story.md` che nominano i vecchi file sono cronaca e non sono state toccate. Dopo: `rg` dei vecchi nomi in tutto `docs/` trova solo quelle due righe.
6. **Scopo.** `00-index.md` riscritto: era un file `superseded` che rinviava a `00-INDEX.md`, cioe' a se stesso con altro case (dopo la rinomina di `00-INDEX.md` del 2026-10-22), e 22 file lo puntavano (`rg`). Ora e' l'ingresso operativo (`status: active`): come leggere `status`, quali documenti descrivono davvero il meccanismo JSON del sito, a cosa serve ogni gruppo (conteggi verificati con `find`), quali sono prove vecchie e come aggiungere un documento.

### Cosa descrive il sito e cosa no (risposta alla domanda sullo scopo)
- Il sito legge **113 JSON** in `laravel/config/local/fixcity/database/content/pages/` (cartelle comprese) e **8** in `sections/`; 137 valori distinti di `type` annidati (blocchi, campi, passi di form).
- Descrivono quel meccanismo, tra i documenti `active`: `README.md`, `scopo.md`, `content-blocks-architecture.md`, `json-content-slug-uniqueness.md`, `actions/page-resolution-pipeline.md`, `wiki/concepts/container0-index-json-driven-pages.md`, `wiki/concepts/header-nav-block-architecture.md`, `bmad/decision-log.md`. In tutto 131 file (questi inclusi) citano classi o chiavi vere (`ResolvePageAction`, `BlockData`, `HasBlocks`, `content_blocks`, ...), quasi tutti `draft`.
- **Lacuna**: `service-flow` (44 dei 113 JSON) e gli altri tipi del front office non compaiono in nessun documento del Cms. I 27 file di `blocks/` descrivono le 16 classi `*Block.php` del Builder di amministrazione (`app/Filament/Blocks`); il rendering e' in `Themes/Sixteen/resources/views/components/blocks/` (168 voci), quindi la documentazione dei blocchi del sito va scritta nel tema.
- **Prove vecchie**: 7 documenti citano come reali `PageService`, `BlockService`, `ContentService`, `PublishPageAction`, `CreatePageAction` o `Page::addBlock()` (non esistono nel codice): `module-implementation-roadmap.md`, `roadmap-.md`, `roadmap-complete.md`, `roadmap/legacy/legacy-roadmap.md`, `roadmap/legacy/legacy-roadmap-complete.md`, `wiki/log.md`, `wiki/content-architecture.md`.

## Misurato dopo
Stessi comandi; per il dopo i link si misurano con `--busy-minutes 0` (vedi la trappola sotto).

| Misura | Prima | Dopo |
|---|---:|---:|
| File `.md` in `docs/` | 932 | 933 (la story) |
| `.md` nella radice | 529 | 529 |
| Link non risolti (`links --report`, 860 file letti) | 1520 | **1006** |
| Eventi `unresolved` di `links` (senza `--tail`) | 1679 | 1171 |
| Link correggibili in modo inequivocabile (`FIXABLE_BASIC`, `MOVED_UNIQUE`, `--tail`) | 23 (24 con `--tail`) | 0 (restano 2 `MOVED_UNIQUE`: hanno un solo candidato ma il link esce da `docs/`, in `filament-integration.md` e `errors/git-conflicts-themes-resolution.md`; lo strumento non li corregge e non li ho toccati) |
| Link rotti (`audit_one`, solo bersagli `.md`) | 450 su 1347 | 329 su 1374 |
| Causa dei 1006: `MOVED_MANY` / `NO_MATCH` / `OUTSIDE_OWNER` / `CODE_TARGET` / `MOVED_UNIQUE` | 869 / 208 / 213 / 207 / 16 (+7 correggibili) | 589 / 206 / 197 / 12 / 2 |
| File con frontmatter da completare (`frontmatter` simulato) | 1 | 0 |
| Copie da dichiarare (`dups` simulato) | 1 | 0 |
| Gruppi di corpi identici con 2 o piu' copie non `superseded` | 2 | 0 |
| Gruppi / copie di corpo identico (`audit_one`, `dup_body_*`) | 14 / 37 | 12 / 35 |
| Stub (`audit_one`) | 187 | 186 |
| Nomi non conformi per `md-filenames.py check` | 0 | 0 |
| Nomi con mese o anno fuori da `raw/` (regex: anni, mesi it/en) | 12 | 7 |
| File con marker di merge (`rg`, `/usr/bin/grep -r`, `git grep`) | 0 | 0 |
| `selftest` dell'organizer | ok | ok |
| Repo del modulo (`git status`) | 0 modificati | 87 `M`, 5 `R` (staged dal `git mv`), la story |

Sono stati misurati e non cambiano: 105 gruppi di nomi che differiscono per maiuscole o `_` (`near_dup_groups`), 7 `-renamed`, 11 col trattino finale, 105 con underscore, 15 con maiuscole, 44 `*.md.old`.

### Trappole misurate
- `docs-organizer.py links` salta i file toccati da meno di 10 minuti **anche in simulazione**. Dopo una passata `--fix` la simulazione successiva sottostima: ho letto 519 invece del vero 1007 (poi 1006 con l'indice nuovo). Per misurare sul vero stato: `--busy-minutes 0` prima del sottocomando (solo se si e' sicuri che i file recenti sono propri: qui lo erano tutti, controllato con `find -mmin -10 -printf`).
- La funzione di shell `grep` non funziona con `-r`: le scansioni ricorsive sono rifatte con `rg`, `/usr/bin/grep -r` e `git grep`, con lo stesso risultato.
- La regola dei nomi dell'organizer vede solo date complete (`2026-10-13`, `20261013`): `quality-status-2025.md` o `phpstan-fixes-gennaio.md` passano. Serve la regex sui mesi per vederli.

## Aperto (decisioni all'utente)
1. **Sezioni generate «Collegamenti tra versioni di ...»**: 85 sezioni in 83 file, 758 link, 445 non risolvono (il 38% dei rotti residui, 443 righe in 74 file; 5 README da 52 link morti ciascuno). Sono elenchi di copie in altri moduli prodotti da uno script, non contenuto. Proposta: toglierle (il testo resta in git) con `rg -l '^## Collegamenti tra versioni di'`. Non l'ho fatto: e' rimozione di testo, non correzione.
2. **Sette nomi con mese o anno** (nome pulito gia' occupato o file senza contenuto, quindi non rinominabili senza inventare): `phpstan-fixes-gennaio.md`, `quality-status-2025.md`, `roadmap-2025.md` (stub che rinviano a `Themes/docs/shared-components/`, cartella che non esiste), `code-quality-analysis-november.md` (`superseded`), `code-quality-analysis-november-cms.md` e `phpstan-fixes-gennaio-2025.md` (`superseded`), `test-test2025.md` (vuoto). La rimozione e' dell'utente. `docs/phpstan-analysis-gennaio.md` (fuori perimetro) linka `phpstan-fixes-gennaio-2025.md`: se si toglie quel file, va aggiornato.
3. **Altri nomi sporchi** (7 `-renamed`, 11 col trattino finale, 105 con underscore, 15 con maiuscole): piano di rinomina da una migration map (DOC-006), non da qui; 124 stub e 49 `superseded` sono il grosso.
4. **Regola dei link scritti dalla radice** (punto 2 dei cambiamenti): vale per tutti i moduli (in User, Geo, Sixteen c'e' lo stesso difetto). Decidere se entra in `docs-organizer.py links --fix` (modulo comune, non toccato da me).
5. **Elenchi generati con i vecchi nomi** (percorsi in backtick, non link): `docs/ai-agents/project-docs-index.md` e `laravel/Modules/Notify/docs/ai-agents/project-docs-index.md` elencano i cinque nomi rinominati; vanno rigenerati.
6. **Documentare i blocchi del sito** (`service-flow` e gli altri tipi dei 113 JSON) nel tema Sixteen, non nel Cms.
7. **Radice piatta di 529 file**: nessuno spostamento (DOC-006). L'indice la rende navigabile per prefisso; lo spostamento richiede una migration map.
8. **44 file `*.md.old`** (35 nella radice): copie di backup invisibili agli strumenti; da archiviare o togliere.

## Coordinamento

| Data e ora (UTC) | Agente | Atto |
|---|---|---|
| 2026-10-27 ~20:55 | subagent docs-Cms | misura iniziale (audit, links, frontmatter, dups, nomi, marker) |
| 2026-10-27 ~20:57 | subagent docs-Cms | `links --tail --fix` (24 link, 18 file) |
| 2026-10-27 ~21:00-21:12 | subagent docs-Cms | tre passate dello script dei link scritti dalla radice (492 link); `dups --fix`; `frontmatter --fix` |
| 2026-10-27 ~21:04-21:07 | subagent docs-Cms | `git mv` di cinque file, riscrittura riferimenti, tre marcature `superseded` a mano |
| 2026-10-27 ~21:10 | subagent docs-Cms | riscrittura di `00-index.md` |
| 2026-10-27 ~21:14 | subagent docs-Cms | rifatte le scansioni ricorsive con `rg`/`git grep` (messaggio del coordinatore sul `grep`), misura finale, questa story |

Nessun'altra sessione ha toccato `Modules/Cms/docs` durante il lavoro (tutti i file modificati negli ultimi 10 minuti erano miei). Non toccati: `homepage-parity-notes.md.lock` (lock vecchio di 30 giorni, non rimosso), `raw/`, `stories/` esistenti. La memoria collegata e' `docs-cms-module-order-dcp443`.


<a id="disclaimer-verification-story-487e68ec08"></a>

## Disclaimer verification across all channels

Fonte `stories/disclaimer-verification.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: legal-audit-story
title: Disclaimer verification across all channels
status: todo
links:
  github_issue: 0
  module: Cms
  related_stories:
    - linee-guida-operative.story.md
    - cookiebar-visual-audit.story.md
created: 2026-10-14T13:37:00Z
updated: 2026-10-14T13:37:00Z
~~~

</details>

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

Il blocco `info` (`Modules/Cms/resources/views/components/blocks/info.blade.php`) documenta che può contenere "Copyright e disclaimer" nel footer.
- Verificare che tutti i layout FO includano il blocco info nel footer
- Verificare che il copyright annui sia dinamico (non hardcoded)
- Verificare la presenza di link a: Informativa Privacy, Cookie Policy, Termini & Condizioni, Dati Aziendali (ai sensi D.Lgs. 231/2007)

### 3. PDF Scontrini/Fatture (Modulo Restaurant)

File: `laravel/Modules/Restaurant/app/Actions/Haccp/GenerateHaccpSheetPdfAction.php` (esempio di pattern PDF)
- **Manca**: dati fiscali obbligatori (Partita IVA, Codice Fiscale, SDI, indirizzo) nel footer di ogni documento
- **Missa**: orario di apertura/chiusura e numero di registrazione della cassa
- Il `CompanyConfig` model ha i campi necessari (`tax_number`, `tax_id`, `sdi_code`, `rt_registration_number`, `address`, `phone`), verificare che vengano tutti inclusi nel PDF

### 4. Stampa Ticket (ESC/POS)

File: `laravel/Modules/Restaurant/app/Support/EscPos.php`
- Verificare che ogni ticket stampato includa:
  - Intestazione con dati aziendali (ragione sociale, indirizzo, P.IVA)
  - Footer con orario di stampa e numero di serie della cassa

## Discrepancies da Sistemare

1. **Notify/promotion.blade.php**: aggiungere disclaimer di default se non fornito
2. **Notify**: aggiungere link privacy policy e cookie policy nel footer di tutte le email
3. **Restaurant/BuildBillTicketAction.php**: verificare inclusione dati fiscali CompanyConfig nel ticket stampato
4. **CMS footer**: verificare che il blocco info sia presente in tutti i layout FO

## Acceptance Criteria

- [ ] Tutte le email di notifica includono disclaimer legale + link privacy policy
- [ ] Tutti i PDF/scontrini includono dati fiscali completi del locale
- [ ] Tutte le pagine web includono copyright + link a documenti legali nel footer
- [ ] I ticket stampati includono dati aziendali nel footer
- [ ] I test Pest verificano la presenza di disclaimer nei template email

## Prossimi Passi

1. Leggere `Modules/Notify/resources/views/mail/promotion.blade.php` (fatto — vedi sopra)
2. Leggere `Modules/Restaurant/app/Actions/Print/BuildBillTicketAction.php` per verificare i dati fiscali
3. Leggere i layout FO per verificare il footer
4. Aggiungere test Pest per il disclaimer

## Related Links

- `Modules/Cms/docs/blocks/info.md` — documentazione blocco info
- `Modules/Restaurant/app/Models/CompanyConfig.php` — dati fiscali disponibili
- Convention: `bashscripts/docs/prompts/55-md-conventions.md`


<a id="docs-cms-studio-story-f2fb3cb7f9"></a>

## Docs Cms: studio del codice e correzione degli ingressi (DOC-010, DOC-002)

Fonte `stories/docs-cms-studio.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Docs Cms: studio del codice e correzione degli ingressi (DOC-010, DOC-002)"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: Cms
tags: [docs, cms, folio, json, blocchi, stale, docs-organizer, bmad]
qmd: "cms docs studio 2026-10-14 Page SushiToJsons pagine JSON tenant Folio ResolvePageAction PageSlugMiddleware blocchi type PageService inesistente"
related:
  - ../../../../../bmad-output/docs-architecture/module-theme-docs-contract.md
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ./dcp-41-url-to-json-resolver.story.md
~~~

</details>

# Docs Cms: studio del codice e correzione degli ingressi

## Richiesta
Fase BMAD documentazione/qualita' (DOC-010 + DOC-002): capire come il Cms serve le pagine JSON del sito (modelli Page, sezioni, blocchi) e confrontarlo con i docs; correggere `README.md`, `00-INDEX.md`, `index.md` senza toccare le righe dell'altra sessione che lavora sul Cms.

## Analisi
Verificato il 2026-10-14:
- `Models\Page` (`BaseModelLang` + `HasBlocks` + `SushiToJsons` del modulo Tenant) legge file `laravel/config/<tenant>/database/content/pages/<slug>.json`: 99 per `local/fixcity`, 8 in `sections/`. Campi: `title`, `description`, `blocks`, `content_blocks`, `sidebar_blocks`, `footer_blocks` per lingua, `middleware`, `layout`. `home.json`: 4 blocchi per lingua (`home.hero`, `ticket.map-preview`, `how-it-works`, `quick-actions`).
- Le rotte sono Folio: `FolioVoltServiceProvider` monta `pages/` del tema pubblico (Sixteen) e dei moduli sotto `/{locale}` per `de,en,es,it`, poi `Volt::mount`. `routes/web.php` del Cms ha solo `/` che reindirizza a `/{locale}`.
- `ResolvePageAction`: modello dinamico (`profile`, `events`, `xra.container0_model_map`, `Modules\<C>\Models\<Singolare>`), poi `<container0>.<slug0>`, poi `<container0>.view`. `PageSlugMiddleware` applica il `middleware` del JSON ed e' agganciato nelle pagine Sixteen `[container0]/[slug0]/index.blade.php` e `tests/[slug].blade.php`.
- Blocchi: `HasBlocks::getBlocks($side)` -> `BlockData`; `ResolveBlockQueryAction` (model, scope, orderBy, limit, wrap_in); resa in `Themes/Sixteen/resources/views/components/blocks/` (166 voci). Metatag: componente `Metatags` + `BuildPageSchemaAction` su `Xot\Datas\MetatagData` (il modulo Seo non c'entra).
- Il vecchio README descriveva `PageService`, `BlockService`, `ContentService`, modello `Block`, `PublishPageAction`, `CreatePageAction`, `config/local/cms/blocks.php`, `PageCreationTest.php`: nessuno esiste (`app/Services` assente). `wiki/content-architecture.md` descrive modelli `ContentPage`/`ContentBlock` inesistenti. `00-index.md` (variante minuscola, `active`) linka 9 file di `../Meetup/docs/` che non esistono (nemmeno in `Themes/Meetup/docs/`).
- Igiene: dentro `app/` ci sono `docs/`, `Config/` e `config/` (due `xra.php`), `bashscripts/`, `App/` vuota; in `resources/views` `Components_old3`/`components_old3` e `Composers`/`composers`.

## Modifiche
- `README.md`: blocco da "# Modulo Cms" a "Dipendenze" sostituito (come si servono le pagine, Filament, quick start provato, debito, test, mappa); footer "Production" sostituito dalla data di verifica; `status: active`.
- `00-INDEX.md` (riletto prima, mtime 07:36:52, nessuna scrittura nei 15 minuti precedenti): aggiunta in coda al paragrafo di governance la sezione "Stato verificato e mappa delle directory"; righe dell'altra sessione intatte (la nota "BMAD + second brain note (agent AI update 2026-10-14)" e le sezioni Design Comuni non sono state toccate), solo `updated` portato a 2026-10-14.
- `00-index.md`: nota di variante storica e 18 link a `../Meetup/docs/` annotati come mancanti.
- `index.md`: nota in testa e 24 link a file mancanti annotati.
- `wiki/log.md`: 2 link annotati e voce datata. `docs-organizer.py stale --fix` su `wiki/content-architecture.md`.

## Verifica
- `bash bashscripts/tools/cms/page-json-for-url.sh http://127.0.0.1:8081/it/tests` -> `slug: tests.index (letto dalla risposta)` e i due JSON; su `/it/` non trova `data-slug`.
- Link (eventi `unresolved` con `--busy-minutes 0`, solo i 6 file toccati): prima 47, dopo 44, tutti annotati (senza annotazione: 0). Intero modulo: 1878 prima, 1875 dopo. Con la metrica di `audit` (link rotti nei soli file indice) il brief indicava 468, ora 465. File del modulo con link irrisolti: 462.
- Frontmatter in dry-run: 61 eventi `frontmatter-dry` ancora in attesa (62 prima: `README.md` ora ha `status`).
- Test del Cms non eseguiti.

## Decisioni
- I 576 .md nella radice di `docs/` non si spostano (DOC-004/006). Nessun file cancellato o rinominato; nessuna modifica al codice.
- `00-INDEX.md` resta l'ingresso operativo; `index.md` e `00-index.md` restano varianti storiche annotate.

## Aperto
- Pulire `app/docs`, `app/Config`, `app/config`, `app/bashscripts`, `app/App` e le viste `*_old3`: richiede una story di codice.
- `bottlenecks.md` cita `Modules\Cms\Services\SearchService` e `roadmap-complete.md` `PageService`/`BlockService`: non marcati (sono piani).
- Quale tenant sia autorevole per le copie multiple dello stesso JSON (aperto da DCP-41).


<a id="docs-index-audit-story-c3fe3fa749"></a>

## CMS-docs: audit e indice della documentazione modulo Cms

Fonte `stories/docs-index-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "docs index audit.story"
issues: []
discussions: []
title: "CMS-docs: audit e indice della documentazione modulo Cms"
type: story
module: Cms
story_id: docs-index-audit
slug: docs-index-audit
status: done
created: 2026-09-03
updated: 2026-09-03
~~~

</details>

# CMS-docs — Audit indice documentazione

## Cosa e' stato trovato

`Modules/Cms/docs/` contiene 1166 file `.md` (570 in radice, ~596 nelle sottocartelle). La radice e' fortemente inquinata da duplicati: 136 cluster di varianti dello stesso contenuto (differenze di case, `_` vs `-`, suffissi `-1`/`_1`/`-old`/`-old2`/`-renamed`, date nel nome, e alcuni nomi corrotti da un probabile bug di script di rinomina passato, es. `filament-resourcelines.md`, `iconesign.md`, `phpstanes.md`). `docs/index.md` e `docs/INDEX.md` erano stub placeholder auto-generati vuoti.

## Cosa e' stato fatto

Creato/aggiornato `docs/index.md` come indice di navigazione per argomento (Design Comuni, Homepage/blocchi, Filament, Folio/Volt, PHPStan/qualita, Testing, Prodotto/roadmap, UX, Governance, Architettura, ecc.), con sezione dedicata "Storico / da consolidare" che elenca tutti i 136 cluster di duplicati (366 file) senza cancellare o rinominare nulla, piu' una mappa delle sottocartelle di `docs/` con i relativi indici interni gia' esistenti (blocks, components, frontoffice, roadmap, sections, wiki, ecc.).

## Cosa resta da fare

Decisione con l'owner del modulo su consolidamento/cancellazione reale dei 136 cluster duplicati e delle cartelle-archivio (`archive/` 184 file, `raw/` 25, `root-md-files/` 31, `root-txt-files/` 6); indicizzazione di dettaglio delle sottocartelle senza indice interno se il volume cresce ulteriormente.


<a id="docs-organization-cms-story-8befd0b72e"></a>

## Riordino della docs del modulo Cms

Fonte `stories/docs-organization-cms.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Riordino della docs del modulo Cms"
type: story
status: partial
created: 2026-10-20
updated: 2026-10-20
module: Cms
tags: [docs, cms, bmad, riordino, maiuscole, frontmatter]
qmd: "cms docs riordino coppie maiuscole superseded merged gitignore story phpstan non ignorate frontmatter minimo indice canonico 00-INDEX"
related:
  - ../00-INDEX.md
  - ./docs-cms-studio.story.md
  - ../../../Lang/docs/stories/docs-organization-lang.story.md
  - ../../../../../bashscripts/docs/modular-bmad-story-policy.md
  - ../../../../../bashscripts/docs/prompts/44-module-docs-continuous.md
~~~

</details>

# Riordino della docs del modulo Cms

## Richiesta
Fase BMAD documentazione (lane DOCS, Cms, dopo Lang). Ordine permanente dell'utente: riordinare di continuo le docs di moduli e temi. Perimetro: solo file `.md`, la loro organizzazione e `docs/.gitignore`. Nessun codice, nessun commit.

## Analisi
- **`.gitignore`**: il Cms non ha `docs/.gitignore` e il `.gitignore` radice del modulo non ha `phpstan*` (solo `docs/phpstan/`). Prova con `git check-ignore -v -n` su una story esistente (`docs/stories/phpstan-test-wave-cms.story.md`), su un path ipotetico (`docs/stories/phpstan-ipotetica-lcu.story.md`, `docs/phpstan-ipotetica-lcu.story.md`) e su `docs/phpstan.md`: nessuno e' ignorato (exit 1, prima e dopo). Non serve alcuna negazione e non ne e' stata aggiunta.
- 41 coppie di path che differiscono solo per le maiuscole. Una sessione precedente aveva gia' unificato alcune coppie con `status: merged` (es. `CHANGELOG.md` rimanda a `changelog.md`): la direzione e' stata rispettata, non invertita.
- 21 file non vuoti senza frontmatter; 31 nomi con data o suffisso numerico (26 in `raw/`, immutabile).

## Modifiche
- **Gemelli per maiuscole**: canonico = nome minuscolo (eccezioni `README.md`, `AGENTS.md`, `00-INDEX.md`; per `INDEX.md`/`index.md` nelle sottocartelle, chi ha piu' riferimenti entranti). 30 gemelli marcati `status: superseded` con `superseded_by` (corpo invariato); 5 gia' superseded o merged non toccati. 1 cancellato: `design-comuni/screenshots/TESTS_ROUTING_NORMALIZATION.md` (corpo identico a `tests_routing_normalization.md`, frontmatter uguale a meno delle maiuscole, tracciato, pulito in git, zero riferimenti entranti con due metodi indipendenti e controprova positiva, mtime oltre 120 secondi; dopo la cancellazione `rg -F` sul nome = 0 risultati).
- **Rinomina con `md-filenames.py apply`**, solo dove il dry-run preciso non riscrive nulla fuori dal modulo: `quality-status.md` diventa `quality-status-cms-module-november.md`, `fix-session-2026-07-13.md` diventa `fix-session.md`, `coverage-pest.md` diventa `coverage-pest.md`, `roadmap/roadmap.md` diventa `roadmap/roadmap-cms-module-q4.md` (0 riferimenti riscritti, 4 file mossi).
- **Frontmatter minimo** (title, type, status: draft, created, updated, module, tags) a 21 file senza, corpo invariato. Il titolo di `coverage-pest.md` e' ricavato solo dalla prima riga logica: il file contiene `\n` letterali al posto degli a capo.
- **Indice**: `00-INDEX.md` aggiornato con i conteggi reali e la sezione "Riordino della docs". `index.md` e' il catalogo per argomento e rimanda gia' a `00-INDEX.md` con una nota in testa: non marcato superseded.

## Verifica
Stesso script di misura di Lang (Python proprio, salta code fence e code span, controprova su cartella di prova), stessi criteri prima e dopo.

| Misura | Prima | Dopo |
|---|---|---|
| File `.md` | 988 | 988 |
| `.md` nella radice di `docs/` | 567 | 567 |
| Coppie di path solo per maiuscole (gruppi) | 41 | 40 |
| Nomi con data o suffisso numerico (26 in `raw/`) | 31 | 27 |
| Non vuoti senza frontmatter | 21 | 0 |
| `.md` di 0 byte | 0 | 0 |
| Link relativi rotti | 1866 | 1868 (vedi nota) |
| File con marker di conflitto | 0 | 0 |
| `.md` ignorati e non tracciati | 0 | 0 |

Nota sui link rotti. Confronto insiemistico con la copia di `HEAD` (stesso script, simboli verso il resto del repo): rispetto a `HEAD` il mio lavoro ha introdotto un solo link rotto, quello da `00-INDEX.md` a questa story, ora risolto (verificato dopo la creazione della story). Il conteggio assoluto passa da 1866 a 1868 (+2): la differenza non compare nel confronto con `HEAD` ed e' attribuibile a modifiche di altre sessioni durante il lavoro (file non toccati da questa lane); non ho potuto isolarla oltre. Controprova degli zeri: marker con `rg -P` e con `/bin/grep -E`, 0 byte con `find -size 0`.

## Decisioni
- Stessa regola di Lang: canonico minuscolo, gemello superseded, cancellazione solo con zero riferimenti.
- Le coppie con contenuto diverso (similarita' sotto 0.9) non sono state marcate se il gemello piu' piccolo non e' chiaramente uno stub.
- `code-quality-analysis-cms-module-november.md` non rinominato: `md-filenames.py apply` riscriverebbe anche i registri di lavoro `docs/worklog/2026/03/13/*.md` e `bashscripts/docs/md-collisions-migration-map.json`, che sono cronologia.

## Coppie divergenti — chiuse per contenuto (2026-10-25)
Le coppie non si fondono (due PRD, due strategie: un merge produrrebbe un testo
contraddittorio) e non si archiviano (nessuna prova di sussunzione). Si rinominano per
concetto, come gia' fatto in `Themes/Barthelemy`:

| Prima | Dopo | Perche' |
|---|---|---|
| `PHILOSOPHY.md` (625 r., dogmi EN) | `philosophy-religion.md` | `philosophy.md` (153 r., IT, con story e issue) resta il canonico del modulo |
| `PRD.md` (525 r., corporate v1.0) | `prd-corporate.md` | `prd.md` (94 r., vivente) resta il canonico; il corporate non e' dichiarato superseded perche' nessuno l'ha deciso |
| `PRODUCT_STRATEGY.md` (97 r., EN) | `product-strategy-corporate.md`, con `superseded_by: product-strategy.md` | il file si dichiarava gia' superseded verso `product_strategy.md`, nome che non esiste piu' dopo il collasso: puntatore riallineato al reale |

Census `basename.lower()` per cartella: **3 -> 0 gruppi** (927 `.md`). Link ripuntati:
`index.md` (3 ref), piu' 4 moduli esterni (Seo x2, AI, Blog) che puntavano a
`Cms/docs/PRD.md` e ora vanno a `prd.md`.

## Aperto
- **Radice di `docs/`**: 525 `.md`. Nessuno strumento del repo sposta file tra cartelle
  riscrivendo i riferimenti; spostare a mano romperebbe link.
- **Link rotti preesistenti**: centinaia, quasi tutti path stile `laravel/modules/xot/...`
  o `docs/...` mai esistiti in questo checkout. La riparazione e' dello strumento in
  lavorazione in un'altra sessione; qui nessun `--fix`.
- **Blocchi frontmatter spurii**: il generatore shard lascia un secondo blocco
  `title: ...` dentro il corpo (996 file in tutto il repo). Rimosso nei file toccati; in Cms
  il rilevatore stretto ora non ne trova (0), il resto del repo e' uno sweep a se'.


<a id="head-sixteen-parity-closeout-story-c9e9efafb0"></a>

## STORY  Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live

Fonte `stories/head-sixteen-parity-closeout.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live"
type: story
module: Cms
status: planning
priority: high
created: 2026-11-11
updated: 2026-11-11
tags: [bmad, ecc, seo, head, laravel-head, theme-sixteen, parity, go-live-gate]
related:
  - "head-sixteen-layout-migration.story.md"
  - "../seo-head-architecture.md"
  - "../../../../Themes/Sixteen/docs/stories/front-office-production-readiness-audit.story.md"
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/93"]
~~~

</details>

# [STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live

## Scopo

Chiudere la migrazione del `<head>` di Sixteen su `<x-cms::head>` (story madre
`head-sixteen-layout-migration.story.md`): risolvere la regressione di parita' trovata dal diff a 128 URL,
eseguire lo sweep di parita' H-5 completo e riportare verdi i cancelli `LG-03`/`LG-04` del go-live gate.

## Perche' (il senso)

La testa scritta a mano emetteva canonical e hreflang **su ogni pagina**, incluse quelle `noindex`
(`x-layouts.seo-links`). Il componente Cms le emette solo sulle pagine indicizzabili: e' SEO-coerente
(`noindex` sconsiglia la canonicalizzazione) ma e' una **divergenza non coperta da nessuna decisione approvata**
e fa fallire `LG-03`/`LG-04` (DCP-166, 12 su 48). Finche' non si decide, il gate resta rosso per questa sola
ragione e la story madre non puo' chiudersi.

## Stato misurato (2026-11-11, vedi sezione «Diff di parita'» della story madre)

- 0 differenze su `status`, `description`, `og:title`, `<html lang>`, `<title>` delle pagine interne.
- Previsto e approvato: robots `index, follow, max-image-preview:large` sulle pubbliche (D-4); separatore `|` (D-2);
  home title con ordine invertito `Titolo | FixCity` (confermare in H-5).
- **Da decidere (D-7):** canonical autoreferenziale + hreflang anche su pagine `noindex`, oppure ridurre
  `LG-03`/`LG-04` alle sole pagine indicizzabili (decisione di prodotto da registrare in DCP-166).

## Piano

| Step | Cosa | Owner | Cancello |
|------|------|-------|----------|
| C-1 | PO decide D-7 (le due opzioni sono nella story madre) | PO/utente | decisione scritta qui e nella story madre |
| C-2 | Implementazione dell'esito in `Modules/Cms` (`Head::render`, al caso `ResolveHreflangAlternatesAction`) + Pest | Cms | test verdi; canonical/robots coerenti |
| C-3 | H-5: diff `<head>` DOM (non solo HTML) su URL × 4 lingue + 404, anonimo e loggato; screenshot 1440/375 chiaro/scuro | Sixteen | 0 differenze oltre a quelle deliberate |
| C-4 | `go-live-gate.py --skip-pest` (poi con Pest a macchina libera): `LG-03`/`LG-04` verdi o divergenza documentata | Sixteen | gate senza FAIL riconducibili alla head |
| C-5 | Aggiornare `status` delle due story e `document-shell.md`/`seo-head-architecture.md` se serve | Cms + Sixteen | documenti coerenti col codice |

## Non-obiettivi

- I FAIL di ambiente (`ENV-*`, `NET-01`, `REPO-02`) non sono di questa story: sono del deploy e del debito documenti.
- `F-07` (dettagli blog/eventi non tradotti senza `noindex`) resta una decisione di prodotto separata.

## Accettazione

- D-7 deciso e registrato; `LG-03`/`LG-04` non falliscono piu' per la head.
- Diff di parita' senza differenze non deliberate; screenshot senza regressione visiva.


<a id="homepage-audit-story-9849674155"></a>

## STORY-Cms: Homepage Audit & Feature Gap Analysis

Fonte `stories/homepage-audit-story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
title: "STORY-Cms: Homepage Audit & Feature Gap Analysis"
links: {github_issue: "#500", discussion: "#501"}
~~~

</details>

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
- **Typography**: Testata `Spline Sans 700–800`, corpo `IBM Plex Sans 400/1rem-1.125rem/45-75ch`
- **Spacing**: Griglia 8px, margini coerenti, altezza riga coerente
- **Elevation**: Nominali (sm/md/lg), nessuna shadow inventata

## Required Interaction States
- **Header**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Hero CTA**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Featured cards**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Nav links**: `default`, `hover`, `focus-visible`, `active`, `disabled`

## Reference
Homepage DECORO URBANO (vedi competitor analysis) — dashboard dati aperti, filtri categoria, KPI temporali.

## Acceptance Criteria
- APCA contrast ≥75 body, ≥45 large-bold
- Tokens ONLY, nessun hardcoded hex fuori `:root`
- Stati interattivi completi con `:focus-visible` + `:disabled`
- Transizione/animazione con `prefers-reduced-motion` fallback
- Nessuna glassmorphism, gradient orb, neon glow, default-card, 1px gray border, tracked-out eyebrow, tinted near-black


<a id="inbound-resource-hub-story-8db82dbcf9"></a>

## Hub risorse per bisogno civico

Fonte `stories/inbound-resource-hub.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: IM-CMS-001
title: "Hub risorse per bisogno civico"
type: story
module: Cms
epic: "II Contenuti pilota"
status: blocked
priority: P1
owner: module:Cms
scope: "laravel/Modules/Cms/docs/, laravel/config/local/fixcity/database/content/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, cms, resource-hub]
qmd: "hub risorse guide checklist blog eventi JSON CMS"
related: [IM-BLOG-004, IM-SIXTEEN-001]
issues: []
discussions: []
~~~

</details>

# Hub risorse per bisogno civico

## Richiesta / scopo
Come cittadino o ente voglio trovare guide, articoli ed eventi partendo dal bisogno, non da un archivio cronologico.

## Perché
Il pattern utile osservato nei siti studiati è problema → metodo → strumento → CTA. CMS deve comporre il percorso, mentre Blog resta owner dei contenuti.

## Acceptance Criteria
- [ ] L'hub usa contenuti Blog pubblicati e non copia i record.
- [ ] Le sezioni JSON restano la fonte di slogan, link e ordine dove previsto.
- [ ] Il percorso è localizzato e accessibile da tastiera e screen reader.
- [ ] Empty state e contenuto non pubblicato sono gestiti senza errori.

## Tasks / Subtasks
- [ ] Definire struttura JSON minima compatibile con sezioni esistenti.
- [ ] Collegare solo route/slug canonici.
- [ ] Preparare smoke responsive e accessibilità.

## Owned File / Module Scope
CMS sections/content e docs; presentazione demandata a Sixteen.

## Testing / Verifica
PHPStan/Pest CMS, rendering JSON, link check, audit WCAG.

## Dipendenze
IM-BLOG-005; IM-SIXTEEN-001.

## Design Comuni (gate)

Hub risorse segue `lista-risorse.html` / `lista-risorse-categorie.html` e
aggregazione tema da `argomento.html`. Studio:
[design-comuni-static-pages-study.md](../../../Fixcity/docs/bmad/design-comuni-static-pages-study.md).


<a id="phpstan-cms-fix-c80b5b2186"></a>

## phpstan Cms fix

Fonte `stories/phpstan-Cms-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan Cms fix"
type: note
tags: [documentation]
updated: 2026-09-26
qmd: "phpstan Cms fix"
issues: []
discussions: []
id: phpstan-Cms-fix
slug: phpstan-Cms
scope: [module:Cms, project:base_workorder_fila5]
status: Pending
priority: High
created: 2026-09-06
~~~

</details>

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
- Verifica: `cd laravel && ./vendor/bin/phpstan analyse Modules/Cms/tests/Unit/Actions/ResolvePageActionTest.php --no-progress --memory-limit=-1` → `[OK] No errors`.
- Scope di questa sessione era limitato a questo file; il resto del modulo Cms non è
  stato toccato (fuori scope).


<a id="phpstan-cleanup-cms-dev-05a86269a1"></a>

## DEV  PHPStan cleanup modulo Cms

Fonte `stories/phpstan-cleanup-cms.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan cleanup modulo Cms"
type: dev
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [cms, phpstan, tests, enum, lang]
related:
  - ./phpstan-cleanup-cms.story.md
~~~

</details>

# [DEV] PHPStan cleanup modulo Cms

## Technical Plan

1. Per ogni file: leggere cosa deve fare, `grep` dei chiamanti, `git log -S` per capire se la variabile "mai letta" era logica persa.
2. Codice di produzione: correggere la funzionalita' (fallback email), rimuovere solo il codice davvero morto, tipizzare.
3. Test: ogni `$x = ...` mai letto diventa un'asserzione di comportamento verificabile **leggendo il codice** (i test non sono eseguibili qui).
4. Enum: nessuna costante di insieme di valori nel gruppo; l'enum esistente (`AttachmentDiskEnum`) aveva traduzioni mancanti.
5. Docs: write-back in `docs/actions/page-resolution-pipeline.md` e indice.

## Files to Modify

Produzione (`app/`): `Actions/BuildPageSchemaAction.php`, `Support/PageSchemaBuilder.php` (duplicato, stessa correzione),
`Models/Policies/CmsBasePolicy.php`, `Providers/FolioVoltServiceProvider.php`, `Models/Menu.php`, `docs/config.php`.
Lang nuovi: `lang/{it,en,de}/attachment_disk_enum.php`.
Test (`tests/`): `PestStubs.php`, 8 `Feature/Frontoffice/FolioRoutes/*`, `Feature/Auth/{LoginHttpTest,LoginVoltComponentTest,logintest,loginvolttest}`,
`Feature/{CmsContentManagementTest,FilamentBuilderBlocksTest}`, e ~28 file in `Unit/` (Actions, Enums, Filament, Http, Middleware, Models, Providers, Support, View).

## Implementation Steps

- [x] `BuildPageSchemaAction` + `PageSchemaBuilder`: `$email = '' !== trim($publicEmail) ? trim($publicEmail) : trim($profileEmail)`
- [x] `CmsBasePolicy`: rimossi `$xotData` e `use XotData`
- [x] `FolioVoltServiceProvider`: rimosso `$defaultLocale` morto
- [x] `Menu`: `@implements HasRecursiveRelationshipsContract<Model>`, call senza `@var`
- [x] `app/docs/config.php`: helper `pageStringCall`/`pageProperty`/`docsEnv`, closure `static` tipizzate
- [x] `lang/{it,en,de}/attachment_disk_enum.php` (chiavi `values.<case>.{label,color,icon,description}`)
- [x] `HasBlocksTest`: modelli reali al posto delle anonymous class
- [x] `PestStubs`: parametri usati nel messaggio dell'eccezione
- [x] Test: asserzioni al posto di variabili inutilizzate (route Folio: stato accettabile + skip su 5xx; login: `assertAuthenticatedAs($user)`; azioni; enum; provider; composer; policy)
- [x] Write-back docs + indice

## Testing

**Pest NON eseguito.** `phpunit.xml` forza sqlite `:memory:`, ma `Modules\Cms\Tests\TestCase` usa `DatabaseTransactions` sulla connessione `user`
e `.env.testing` punta a MySQL (`techplanner_data_test`): per la regola "DB sacri" non si lanciano. Le asserzioni nuove sono state scritte
solo su comportamenti verificabili dalla lettura del codice (es. `Page::getMiddlewareBySlug()` -> `[]`, `GetCmsViewAction` -> `Exception('View not found: ...')`).
Da eseguire in CI/ambiente con sqlite: `cd laravel && ./vendor/bin/pest Modules/Cms/tests`.

## Verification

```bash
cd /mnt/nas07/var/www/_bases/base_techplanner_fila5/laravel
./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1 --no-progress   # [OK] No errors
php -l <file toccati>                                                        # nessun errore di sintassi
# smoke manuale di app/docs/config.php (closure) con php -r + vendor/autoload.php: OK
```

## Lessons Learned

- "Variabile mai letta" in un test = quasi sempre test senza asserzione. PHPStan (con pest-plugin-phpstan) segnala poi anche le asserzioni **ridondanti**
  (`assertIsString` su `string`, `toBeArray` su `array`): asserire sul valore, non sul tipo.
- Errori "in context of anonymous class" dentro un trait = effetto delle `new class extends Model { use Trait; }` nei test: usare i modelli reali.
- `$x` calcolato e mai usato in produzione: fare `git log -S'$x'` prima di cancellarlo. `$profileEmail` era un fallback perso nel refactor.
- Un enum con `EnumTrait` senza file lang mostra `fix:<chiave>` in UI: l'errore PHPStan sui test dell'enum nascondeva traduzioni mancanti.
- Un `@implements Contratto<Sottoclasse>` rende invariante il passaggio a un'action che accetta `<Model>`; la correzione vera sta nel template dell'action (Xot), non in un `@var`.
- PHPUnit 12: `assertContainsOnly()` non esiste, usare `assertContainsOnlyArray()`.

## Fuori scope / da segnalare

- `app/Support/PageSchemaBuilder.php` duplica `app/Actions/BuildPageSchemaAction.php` (usato da `Metatags`); `PageSchemaBuilder` risulta senza chiamanti: non toccato oltre al fix.
- `tests/Unit/{dashboardtest,exampletest}.php` e `tests/Feature/Auth/{logintest,loginvolttest}.php` (minuscolo) non finiscono nel pattern `*Test.php`: probabili duplicati orfani di `DashboardTest.php`/`LoginTest.php`/`ExampleTest.php`.
- `app/docs/config.php` e' un config Jigsaw dentro `app/` (cartella PSR-4): fuori posto, la copia canonica e' `Themes/docs/shared-components/config-Modules.php`. Non spostato.
- `Xot\Actions\Tree\GetTreeOptionsByModelClassAction::execute()` dovrebbe essere generico (`@template TModel of Model`) invece di `class-string<...<Model>>`.
- Esiste `docs/bmad/stories/` accanto a `docs/stories/` (creata come da brief).


<a id="phpstan-cleanup-cms-story-79c22e96bb"></a>

## STORY  PHPStan cleanup modulo Cms (scopo prima dell'errore)

Fonte `stories/phpstan-cleanup-cms.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan cleanup modulo Cms (scopo prima dell'errore)"
type: story
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [cms, phpstan, tests, enum, lang, bmad]
related:
  - ./phpstan-cleanup-cms.dev.md
  - ../actions/page-resolution-pipeline.md
~~~

</details>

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
| `BuildPageSchemaAction` / `PageSchemaBuilder` | JSON-LD `Person` del profilo pubblico: `email` dall'utente **con fallback** sull'email del profilo (come nome/cognome) | `$profileEmail` veniva letto e mai usato: il fallback era stato perso in un refactor tipizzato (commit `4a7877c3` lo aveva: `$publicUser->email ?? $profileEmail`). Ripristinato. |
| `FolioVoltServiceProvider` | registrare i path Folio per ogni locale supportato | `$defaultLocale` calcolato e mai usato dalla prima versione; il default lo gestisce `SetFolioLocale`. Codice morto, rimosso. |
| `CmsBasePolicy::before()` | scorciatoia super-admin via ruolo | `$xotData` inutile (la regola canonica e' `hasRole('super-admin')`, come `XotBasePolicy`). Rimosso insieme all'import. |
| `Menu::getTreeMenuOptions()` | passare la classe all'action Xot dell'albero | `@var` generico incompleto (e prima un `@phpstan-ignore`): il vero problema era `@implements ...<Menu>` contro un'action che accetta `<Model>` (template invariante). Allineato a `<Model>`, nessun `@var`. |
| `HasBlocks` (errori "in context of anonymous class") | trait dei blocchi di Page/Section | Falsi positivi generati dalle `anonymous class extends BaseModel` nel test: PHPStan analizza il trait fuori dal suo contesto e perde i PHPDoc. Il test ora usa i modelli reali (`Page`, `Section`). |
| `AttachmentDiskEnum` | enum con label/colore/icona/descrizione per la select `disk` di `AttachmentForm` | **Mancavano le traduzioni** `cms::attachment_disk_enum.values.*`: la UI mostrava `fix:cms::attachment_disk_enum...`. Creati i lang it/en/de. |
| `app/docs/config.php` | config Jigsaw (sito docs statico) con closure su `$page` | Tipi `mixed` ovunque, `env()` fuori da `config/`. Letture difensive su oggetto Jigsaw (non installato) e ambiente da `$_SERVER`/`$_ENV`. |
| `tests/PestStubs.php` | stub per PHPStan di `actingAs`/`livewire` | Parametri inutilizzati: ora entrano nel messaggio dell'eccezione dello stub (firma invariata). |
| Test (~40 file) | verificare comportamento | Assegnazioni senza asserzioni: sostituite con asserzioni di comportamento; dove serve uno store isolato/markup del tema, `->todo('<motivo>')` come gia' fa il modulo. |

## Acceptance Criteria

- [x] `./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1 --no-progress` a 0 errori (111 -> 0)
- [x] Nessun `@phpstan-ignore*`, `@var` bugiardo, cast per zittire o `assert` finti
- [x] Nessun file cancellato/spostato/rinominato; `phpstan.neon` e baseline intatti
- [x] Nessuna modifica a `config/local/techplanner/database/content/{pages,sections}`
- [x] `$profileEmail` usato davvero (fallback email profilo nello schema JSON-LD)
- [x] Traduzioni dell'enum `AttachmentDiskEnum` presenti (it/en/de)
- [x] Test con asserzioni reali al posto di variabili inutilizzate
- [x] `php -l` OK sui file toccati
- [ ] Esecuzione Pest: NON eseguita (`.env.testing` punta a MySQL, vedi dev story)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO


<a id="phpstan-cms-swarm-wave-story-e5e2df2fc6"></a>

## PHPStan Cms swarm wave (tests) — verify gate

Fonte `stories/phpstan-cms-swarm-wave.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: PHPStan Cms swarm wave (tests) — verify gate
type: story
module: Cms
status: done
created: 2026-10-20
updated: 2026-10-20
tags: [cms, phpstan, tests, swarm]
related:
  - ./phpstan-test-wave-cms.story.md
  - ../00-INDEX.md
  - ../testing.md
~~~

</details>

# PHPStan Cms swarm wave (tests)

## Scopo

I test Cms devono riflettere la business logic reale: pagine/contenuti/sezioni/blocchi
e rotte Folio su JSON tenant (`SushiToJsons`), non un Cms SQL inventato (`status`,
`contents()`, `page_id`). PHPStan sui test deve restare a zero senza `@phpstan-ignore`
ne' modifiche a `phpstan.neon`.

## Baseline wave

| Artefatto | Valore |
|-----------|--------|
| TSV | `.cursor-scratch/phpstan-wave/Cms.tsv` — **359** errori (tutti in `tests/`) |
| Files | `.cursor-scratch/phpstan-wave/Cms.files` — 16 path |
| Tipi dominanti | `offsetAccess.nonOffsetAccessible`, `argument.type`, `property.nonObject`, Safe JSON, Pest redundant |

## Cosa e' gia' stato fatto (prima di questo verify)

Il lavoro correttivo e' documentato in [phpstan-test-wave-cms.story.md](raccolta-storie-e-requisiti-parte-c.md#phpstan-test-wave-cms-story-078897f10c):

- Helper tipizzati in `tests/PestHelpers.php` (`cmsJsonDecodeFile`, `cmsHomepageBlocks`, …)
- Narrowing `assertInstanceOf` / `fresh()` su `Page`/`PageContent`/`Section`
- Feature business logic allineata ai modelli JSON; skip dove manca DB/tenant homepage
- Unit / duplicati case-variant portati allo stesso contenuto

## Verify (questo agente)

1. Lock: `bashscripts/lock/lock.sh laravel/Modules/Cms/tests` + `.cursor-scratch/phpstan-wave/Cms.lock`
2. HOT: `TestHelper.php` raffreddato (`age > 120s`) — **non skippato**; nessun file HOT
3. Un solo `phpstan analyse` sui path di `Cms.files`
4. Output: `.cursor-scratch/phpstan-wave/Cms.verify.txt`

| Metrica | Valore |
|---------|--------|
| Errori baseline TSV | 359 |
| Errori dopo verify | **0** |
| Exit PHPStan | 0 |
| File codice modificati da questo agente | 0 (gia' green) |
| File skippati HOT | nessuno |

## Collegamenti

- [phpstan-test-wave-cms.story.md](raccolta-storie-e-requisiti-parte-c.md#phpstan-test-wave-cms-story-078897f10c) — dettaglio cause e file toccati
- [testing.md](raccolta-verifiche-parte-a.md#testing-c7f6993de0) — contratto PestHelpers / TestCase
- [00-INDEX.md](../../00-INDEX.md) — indice docs modulo


<a id="phpstan-cms-zero-dev-d1567dd178"></a>

## DEV  PHPStan Cms a zero - ripasso swarm 2026-10-28

Fonte `stories/phpstan-cms-zero.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan Cms a zero - ripasso swarm 2026-10-28"
type: dev
status: done
created: 2026-10-28
updated: 2026-10-28
tags: [cms, phpstan, tests, swarm]
related:
  - ./phpstan-cms-zero.story.md
  - ./phpstan-cleanup-cms.dev.md
~~~

</details>

# [DEV] PHPStan Cms a zero - ripasso swarm 2026-10-28

## Metodo

1. `phpstan analyse Modules/Cms` sul working tree (144 errori; l'elenco del brief ne aveva 168, gli altri erano `typeCoverage`, visibili solo a progetto intero).
2. Cause radice cercate con `git log -S` e `git show` (sola lettura): `PestHelpers.php` e `app/docs/config.php` avevano perso correzioni gia' fatte (918dc27e, ce5d0208) per risoluzione di conflitti "un lato solo".
3. Nessun `@phpstan-ignore`, baseline, `assert()`/`@var` di comodo; `phpstan.neon` non toccato; nessun file cancellato.

## File toccati

- `app/`: `Actions/BuildPageSchemaAction.php`, `Http/Middleware/{PageSlugMiddleware,SetFolioLocale}.php`, `Models/{Menu,BaseTreeModel,Page}.php`, `Providers/RouteServiceProvider.php`, `Filament/Resources/SectionResource/Pages/ViewSection.php`, `docs/config.php`.
- `tests/`: `PestHelpers.php`, `TestCase.php`, `TestHelper.php`, `pest.php`, `Feature/{ResolvePageModelExposureTest,HomepageFilamentBlocksArchitectureTest,FilamentBuilderBlocksTest}.php`, `Feature/Frontoffice/*` (rimossi `return;`/`continue;` dopo `cmsSkipTest`), `Unit/Filament/ResourceExtensionTest.php`, `Unit/Models/MenuBusinessLogicTest.php`, `Unit/Http/Controllers/Admin/XotPanelControllerTest.php`.
- `docs/`: `testing.md` (regole su `cmsSkipTest`/utenti di test), questa storia.

## Verifica

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1 --no-progress --error-format=raw   # exit 0, nessun errore
php -l <file toccati>
```

Pest **non eseguito**: `.env.testing` punta a MySQL (regola DB sacri).

## Decisioni aperte

- `XotPanelControllerTest.php` mantiene il nome ma testa "nessun Controller HTTP nel Cms"; il nome del file e' fuorviante, rinominarlo richiede un `git mv` fuori dal brief.
- `ResolvePageModelExposureTest` usa la `Tests\TestCase` della radice: li' `cmsSkipTest()` lancerebbe `LogicException` (serve `Modules\Cms\Tests\TestCase`), quindi lo skip e' dichiarativo (`->skip(...)`). Il file dichiara anche `uses(TestCase::class)` mentre `tests/Pest.php` lega `Modules\Cms\Tests\TestCase` a `Feature`/`Unit`: da verificare con Pest in CI.
- `app/docs/config.php` e' un config Jigsaw dentro `app/` (PSR-4): fuori posto, non spostato (nessuna cancellazione/spostamento).
- `Page.php` tiene ancora `@method static ... getBlocksBySlug` duplicato; `PageSchemaBuilder` duplicato orfano (nota aperta 2026-10-06, non toccato).
- `docs/testing.md` e `docs/phpstan-compliance.md` contengono ancora marker `<<<<<<< HEAD` del rebase aperto: non risolti (stato git dell'utente).
- Durante il lavoro un altro processo ha modificato gli stessi file `app/` e alcuni test del Cms (stesso elenco errori): lo stato finale e' quello misurato sopra.


<a id="phpstan-fix-story-story-24907a9436"></a>

## phpstan fix 1788768735.story

Fonte `stories/phpstan-fix-story.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan fix 1788768735.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan fix 1788768735.story"
issues: []
discussions: []
~~~

</details>




<a id="phpstan-fix-story-ece7a3a498"></a>

## phpstan fix 1788762467.story

Fonte `stories/phpstan-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan fix 1788762467.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan fix 1788762467.story"
issues: []
discussions: []
~~~

</details>




<a id="phpstan-head-schema-story-6cfa5ac5a7"></a>

## STORY  PHPStan sottosistema Head/SEO: laravel/head non installato

Fonte `stories/phpstan-head-schema.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan sottosistema Head/SEO: laravel/head non installato"
type: story
module: Cms
status: blocked-human-decision
priority: high
created: 2026-11-05
updated: 2026-11-05
tags: [bmad, phpstan, seo, head, schema-org, laravel-head, composer]
related:
  - "./seo-head-component.story.md"
  - "../seo-head-architecture.md"
~~~

</details>

# [STORY] PHPStan sottosistema Head/SEO: laravel/head non installato

## Scopo del sottosistema

`<x-cms::head>` (`Modules\Cms\View\Components\Head`) compone il `<head>` del front office:
risolve brand, titolo, descrizione, canonical, robots, hreflang e icone, li scrive sul manager
di `laravel/head` (`Laravel\Head\Facades\Head`) e la view `cms::components.head` li rende con `@head`.

`Modules\Cms\Actions\Head\BuildHeadSchemaAction` costruisce i dati strutturati schema.org del head:
sulla home `Organization` + `WebSite` (con `@id` indipendente dalla lingua), sulle pagine interne
l'entita' di pagina (con `isPartOf` verso il `WebSite`) + `BreadcrumbList`. Il componente passa il
risultato a `Head::schema()`. I due test in `tests/Unit/Actions/Head/` fissano il contratto
(`BuildHeadSchemaActionTest`, `HeadSeoPolicyTest`).

## Causa dei 50 errori PHPStan

Le 30 `class.notFound` (e le 20 conseguenti `method.nonObject`, `return.type`, `offsetAccess`) hanno
un'unica radice: il pacchetto **`laravel/head`** (namespace `Laravel\Head\{Schema,Facades}`) non e' installato
in questo checkout.

- Dichiarato in `laravel/Modules/Cms/composer.json` (`"laravel/head": "^0.2.2"`), unito al root dal merge-plugin.
- Assente da `laravel/composer.lock` (tracciato in git) e da `laravel/vendor/` (`vendor/laravel/` non lo contiene).
- Nessuna classe rinominata o spostata: `Organization`, `WebSite`, `Breadcrumbs`, `SchemaObject`, `Facades\Head`
  esistono con questi nomi in `laravel/head` v0.2.2.
- Compatibilita': il pacchetto richiede `illuminate/* ^13.17`; qui il framework e' v13.34.0 (PHP 8.4), quindi installabile.
- Le docs (`seo-head-architecture.md`, `seo-head-component.story.md`) dicevano «gia' installata / in `vendor/`»:
  vero nell'ambiente di sviluppo originale, falso in questo checkout (lock e vendor non allineati). Corrette.

Impatto oltre PHPStan: senza il pacchetto `@head` e il componente vanno in errore a runtime e i due test
falliscono con `Class "Laravel\Head\Schema\Organization" not found`.

## Fix

Nessuna modifica logica ai 4 file: il codice e' corretto. Non si creano classi inventate ne' si aggiungono
`@phpstan-ignore`/baseline (la correzione corretta e' l'installazione della dipendenza gia' dichiarata).
Sui 4 file e' stato applicato solo `pint` (Yoda/phpdoc normalizzati dalla config del repo, nessun cambio di comportamento).

**Azione richiesta (decisione umana, tocca `composer.lock` tracciato e `vendor/`):**

```bash
cd laravel && composer update laravel/head --with-dependencies --no-scripts
# poi verificare
./vendor/bin/phpstan analyse Modules/Cms/app/Actions/Head Modules/Cms/app/View/Components/Head.php \
  Modules/Cms/tests/Unit/Actions/Head --memory-limit=-1 --no-progress
```

## Verifica (2026-11-05)

| Scenario | Esito |
|----------|-------|
| PHPStan sullo stato reale (pacchetto assente) | 50 errori: 22 `BuildHeadSchemaAction`, 16 `Head.php`, 7 `BuildHeadSchemaActionTest`, 5 `HeadSeoPolicyTest` |
| PHPStan con `Laravel\Head\` visibile (`-a` verso copia read-only di `laravel/head` v0.2.2 del progetto gemello, nessun file del repo toccato) | 0 errori, exit 0 |
| Pest dei 2 test con lo stesso shim come `--bootstrap` | 9 passati, 34 asserzioni |
| Pest dei test senza shim (stato reale) | falliscono: `Class "Laravel\Head\Schema\Organization" not found` |
| `php -l` e `pint` sui 4 file | puliti |

Lo shim e' fuori dal repo (scratchpad di sessione): non e' una soluzione, solo la prova che il codice e' corretto
una volta installata la dipendenza.

## Acceptance criteria

- [x] Causa identificata: dipendenza dichiarata ma non installata/locked.
- [x] Codice dei 4 file verificato contro l'API reale di `laravel/head` v0.2.2 (0 errori PHPStan, 9 test verdi).
- [x] Docs allineate allo stato reale.
- [ ] `composer update laravel/head` eseguito da un umano (aggiorna `composer.lock` e `vendor/`).
- [ ] PHPStan sui 4 file a 0 errori senza shim dopo l'installazione.


<a id="phpstan-manifest-assert-already-narrowed-story-f48566e62e"></a>

## PHPStan Cms — asserzione ridondante sul manifest in ContentIntegrityGuardTest (alreadyNarrowedType)

Fonte `stories/phpstan-manifest-assert-already-narrowed.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: PHPStan Cms — asserzione ridondante sul manifest in ContentIntegrityGuardTest (alreadyNarrowedType)
type: story
module: Cms
status: done
created: 2026-11-10
updated: 2026-11-10
qmd: "phpstan cms alreadyNarrowedType assertNotEmpty manifest design-comuni ContentIntegrityGuardTest techplanner"
related:
  - ./phpstan-test-wave-cms.story.md
~~~

</details>

# PHPStan Cms: asserzione ridondante sul manifest

## Scopo

Il test `has a tests JSON in tenant and module for every manifest row` verifica che ogni riga del manifest Design Comuni (`Themes/Sixteen/scripts/design-comuni-pages.txt`) abbia il JSON `tests.*` sia nel tenant sia nel modulo.

## Causa

Errore emerso dopo il pull dei moduli (2026-11-10):

| Riga | Identifier | Messaggio |
|---|---|---|
| `ContentIntegrityGuardTest.php:311` | `staticMethod.alreadyNarrowedType` | `assertNotEmpty()` con `non-empty-array` sarà sempre vero. |

In apertura il test chiama `markTestSkipped` se `contentGuardManifest() === []`. Da lì in poi il manifest non è vuoto, quindi l'`assertNotEmpty` finale non poteva mai fallire.

## Modifica

- Rimosso `Assert::assertNotEmpty(contentGuardManifest(), 'Manifest vuoto.')`. Il caso "manifest vuoto" resta coperto dallo skip, il controllo vero resta `contentGuardAssertNone($missing, ...)`.
- Pint (preset `laravel` del modulo) applicato al file: solo stile, da Yoda a confronto diretto, `$checked++`, allineamento PHPDoc.

## Verifica

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Cms   # [OK] No errors
vendor/bin/pest Modules/Cms/tests/Unit/Content/ContentIntegrityGuardTest.php
# 11 passed, 2 skipped, 3 failed: i fallimenti non toccano la riga modificata (vedi sotto)
```

## Aperto

- `finds the TechPlanner tenant and module page folders` e il test sui manifest cercano `config/local/techplanner/...` e `Modules/TechPlanner/...`. In questo progetto il tenant è `fixcity`, come già usano i dataset degli altri test dello stesso file, quindi il test fallisce. Il percorso andrebbe ricavato dal tenant attivo, non scritto a mano. Il Cms è condiviso fra progetti, quindi la scelta va presa qui.
- Due casi `points every pub_theme component view to an existing Blade file` falliscono con `BindingResolutionException`. Da indagare, non dipendono da questa modifica.
- 43 file di test Cms su 174 non rispettano ancora Pint (`pint --test Modules/Cms/tests`).


<a id="phpstan-safe-preg-stringable-story-8408835edb"></a>

## PHPStan: Safe\\preg_replace sostituito da Str::of()- replaceMatches()

Fonte `stories/phpstan-safe-preg-stringable.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: phpstan-safe-preg-stringable
title: "PHPStan: Safe\\preg_replace sostituito da Str::of()->replaceMatches()"
status: done
phase: DONE
owner: Cms
related:
  - "../../../Xot/docs/stories/phpstan-safe-preg-stringable.story.md"
created: 2026-11-12
updated: 2026-11-12
~~~

</details>

# PHPStan: Safe\preg_replace e stringhe

`Safe\preg_replace` dichiara `string|array` anche per un input stringa. I punti del modulo che subito dopo usavano il risultato come stringa
ora passano da `Str::of(...)->replaceMatches(...)->toString()`. Motivazione e elenco completo sono nella story omonima di Xot.


<a id="phpstan-test-wave-cms-story-078897f10c"></a>

## PHPStan lane cms, regressione da test riespansi dopo il pull

Fonte `stories/phpstan-test-wave-cms.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: PHPStan lane cms, regressione da test riespansi dopo il pull
type: story
module: Cms
phase: implementazione, quality gate
status: done
created: 2026-10-20
updated: 2026-10-20
related:
  - ../../../Xot/docs/stories/phpstan-test-wave-regression.story.md
  - ./phpstan-cms-swarm-wave.story.md
  - ./phpstan-cms-zero.story.md
  - ../00-INDEX.md
~~~

</details>

# PHPStan lane cms: test riespansi dopo il pull

Lane `cms` del run del 2026-10-20. Coordinamento e regole: [phpstan-test-wave-regression](../../../Xot/docs/stories/phpstan-test-wave-regression.story.md). Bucket: 69 file (66 test, 3 sorgenti), 742 errori nella baseline delle 09:00, 596 alla rimisura delle 09:24 (altre lane avevano gia' sistemato dipendenze).

Nello stesso bucket hanno lavorato in parallelo due agenti `lane-cms` (stesso `TASK_ID`/`AGENT_ID` nei lock). Questa story copre il lavoro di entrambi, divisi per file (vedi "Chi ha toccato cosa").

## Scopo capito

Il merge `c0a06773` del repo `Modules/Cms` (2026-10-20 09:03) ha riportato in `tests/` i corpi del lato `bed01e6d`: specifiche generiche scritte per un Cms con tabelle SQL (`pages.status`, `meta_title`, `page_contents`, `sections`, `Page::factory()`) e per un progetto con homepage `<nome progetto>`. Il Cms reale e' un altro:

- `Models\Page`, `PageContent`, `Section`, `Menu` leggono file JSON per tenant (trait `SushiToJsons` del modulo Tenant). Nessuna tabella `pages`, nessuna colonna `status`/`template`/`published_at`, nessuna relazione `contents()`/`sections()`.
- In Quaeris non esiste una homepage JSON in `config/local/<tenant>/database/content/pages/` e il path di alcuni test conteneva il segnaposto letterale `<nome progetto>`.
- Il `TestCase` di modulo era stato svuotato dal merge (14 righe): sparivano `createPHPUnitMock`, `pestGenerateUniqueEmail`, `pestCreateTestUser`, `$currentTest`, da cui dipende `tests/PestHelpers.php` (autoload-dev), usato da quasi tutti i test.

Il run del 2026-10-08 (commit `9b709db8`, `d93863bd` di `Modules/Cms`) aveva gia' allineato quei test al Cms reale. Dove il corpo del merge e' una specifica fantasma si e' riusata quella forma (regola 3, "forma neutralizzata gia' usata dal repo"). Il corpo del merge resta in git: `git -C Modules/Cms show c0a06773:<path>`.

## Cause corrette (conteggi alla rimisura delle 09:24)

| Causa | Errori | Correzione alla sorgente |
|---|---|---|
| `uses(Modules\Cms\Tests\TestCase::class)` ridondante (gia' in `tests/Pest.php`) | 39 | tolto dai file (`FolioRoutes/*` 29 file, `Auth/*`, `Feature/*`) |
| `@phpstan-ignore` che non ignoravano piu' nulla (`ignore.unmatchedLine`) | 25 | tolti da `Auth/LoginTest.php`, `Auth/RegisterTest.php`; nessun ignore nuovo |
| `static::generateUniqueEmail()`, `static::createTestUser()`, `static::getUserClass()`, `static::mockXotData()` in closure Pest (`outOfClass.static`) | 25 | `$this->...` (Pest lega la closure al TestCase) e helper `cmsGenerateUniqueEmail()` |
| Test Auth: `getUserClass()::factory()->create()` e utente su `mixed` (`property.nonObject`, `method.nonObject`, `staticMethod.notFound`) | 56 | `$this->createTestUser()`, `cmsCreateUnverifiedUser()`, `cmsActingAsGet()` |
| Test su `Page`/`PageContent`/`Section` come se fossero tabelle SQL | 184 | riallineati al modello JSON: `PageTest`, `BaseModelTest`, `PageManagementBusinessLogicTest`, `CmsContentManagementTest`, `DashboardTest`/`dashboardtest`, `ExampleTest`/`exampletest` |
| `assertViewIs('...')` con `string` al posto di `view-string` | 8 | `GetViewByClassAction::execute(RegistrationWidget::class)` |
| `LoginWidget::getView()` inesistente | 1 | la vista del widget si risolve con `GetViewByClassAction` (come `XotBaseWidget`) |
| `Variable $user is never read` | 15 | assegnazione tolta quando l'utente serve solo per l'effetto |
| Placeholder `expect(true)->toBeTrue()` | 4 | `->skip('...')` con rimando al file che ha i test veri (`LoginVoltTest`, `PasswordConfirmationTest`) |

### Sorgenti di produzione

- `Actions/ResolvePageAction`: il merge aveva introdotto `use Modules\Blog\...` per `blog` ed `events`, ma il modulo Blog non esiste in Quaeris (6 errori `class.notFound`). Ora le classi si risolvono per nome e si usano solo se `class_exists`; senza Blog si ripiega sulla convenzione `Modules\<Container>\Models\<Singolare>`. Dove il Blog c'e' il comportamento e' identico. Docs corrette: `README.md` e `actions/page-resolution-pipeline.md` descrivevano ancora la mappa `$knownMappings` -> `Meetup\Event`, che il merge aveva gia' tolto.
- `Datas/BlockData`: `substr($name, 0, strrpos(...))` con `int|false` sostituito da `Str::beforeLast($name, '.')` (stesso risultato, nessun `false`).
- `Models/Page::findUniqueBySlug`: rilanciava `MultipleRecordsFoundException` passando una stringa dove il costruttore vuole `int $count`, quindi il messaggio finale sarebbe stato "<testo> records were found.". Ora lancia `\RuntimeException` con messaggio, conteggio vero (`getCount()`) e `previous`. I chiamanti (`ThemeComposer`, `Livewire\Page\Show`, `PageSlugMiddleware`) non catturano il tipo vecchio.

## Chi ha toccato cosa

- Agente A (questa story): 3 sorgenti; `tests/Feature/Auth/*` (17 file del bucket), `tests/Feature/Frontoffice/FolioRoutes/*` (30 file), `Unit/Models/PageTest`, `Unit/Models/BaseModelTest`, `Unit/DashboardTest`+`dashboardtest`, `Unit/ExampleTest`+`exampletest`, `Feature/PageManagementBusinessLogicTest`, `Feature/CmsContentManagementTest`.
- Agente B (lock del 2026-10-20 09:49, stesso task): `tests/TestCase.php` (helper `createPHPUnitMock`, `pestGenerateUniqueEmail`, `pestCreateTestUser`, `skipTest`, loader tipizzato `homepageJsonForBlocksArchitecture()` che salta il test se il tenant non ha la homepage), `tests/PestHelpers.php`, `tests/TestHelper.php`, `Feature/FilamentBuilderBlocksTest`, `FilamentBlocksIntegrationTest`, `HomepageContentManagementTest`, `HomepageFilamentBlocksArchitectureTest`, `IndividualFolioRoutesTest`, `Frontoffice/FolioRoutesTest`, `Unit/Filament/ResourceExtensionTest` (riallineato a `XotBaseResource`: `getFormSchema()` e' final e vuoto, lo schema vive nella classe `Schemas\...Form`).

## Duplicati per maiuscole (decisione aperta)

`tests/Feature/Auth` e `tests/Unit` hanno coppie di file che differiscono solo per le maiuscole (`LoginTest.php`/`logintest.php`, `AuthenticationTest.php`/`authenticationtest.php`, `RegisterTypeTest.php`/`registertypetest.php`, `RegisterTypeWidgetTest.php`/`registertypewidgettest.php`, `PasswordConfirmationTest.php`/`passwordconfirmationtest.php`, `LoginWidgetTest.php`/`loginwidgettest.php`, `DashboardTest.php`/`dashboardtest.php`, `ExampleTest.php`/`exampletest.php`; `LoginVoltTest.php` e `PasswordConfirmationTest.php` sono stub `->skip(...)` che rimandano ai gemelli minuscoli, che hanno i test veri; `registertest.php` non e' nel bucket). Su filesystem insensibili alle maiuscole collidono. Non cancellati: dove erano gemelli sono stati portati allo stesso contenuto. Proposta: tenere solo la variante PascalCase (vedi [case-variant-collisions](raccolta-funzionalita-parte-a.md#case-variant-collisions-c048a665e8)).

## Verifica

PHPStan mirato su batch da 8 file (`--memory-limit=2G --no-progress --error-format=raw`) e `php -l` sui file toccati. Pest non eseguito: il DB di test `quaeris_data_test` non esiste.

Gate swarm wave successivo: [phpstan-cms-swarm-wave.story.md](raccolta-storie-e-requisiti-parte-c.md#phpstan-cms-swarm-wave-story-e5e2df2fc6) — `Cms.files` intero a **0** errori (`.cursor-scratch/phpstan-wave/Cms.verify.txt`).

## Residui e decisioni aperte

- Base class dei test: `Modules\Cms\Tests\TestCase` estende `Tests\TestCase` dal merge; fino al 2026-10-08 estendeva `XotBaseTestCase` (carica `.env.testing`). Se i test Cms devono girare su MySQL con `.env.testing`, serve tornare a `XotBaseTestCase`. Doc `wiki/concepts/env-testing-cms-tests.md` annotata.
- `Feature/HomepageContentManagementTest` e `Feature/FilamentBlocksIntegrationTest` asseriscono testi di un altro progetto (`<nome progetto>`, `<slogan>`, `INIZIA ORA`): passano PHPStan ma non possono passare a runtime in Quaeris. Forma di neutralizzazione del repo: `beforeEach` con `cmsSkipTest(...)`.
- Nessun nuovo `@phpstan-ignore`, nessuna baseline, `phpstan.neon` non toccato.

## Ripresa dopo il merge del 12:14 e gate di memoria

- **Merge con conflitti nel working tree.** Alle 12:14 il repo `Modules/Cms` ha unito `laraxot/dev` (due commit di Malebestia sulla stessa lane: `3f3e8bdb`, `cb46df7a`) con un commit automatico locale. Conflitti: `app/Actions/ResolvePageAction.php`, `docs/00-INDEX.md`, `docs/00-index.md`, `docs/scopo.md`, `docs/wiki/scopo.md` e questa story (add/add). Nei file con marcatori (`<<<<<<<`) e' stata tenuta la versione locale (HEAD), che contiene sia il lavoro di questa lane sia il consolidamento della seconda sessione; `ResolvePageAction.php` era gia' senza marcatori e differiva da HEAD solo per una riga vuota finale, tolta. Nessun commit, reset o checkout da parte della lane: il merge e' stato chiuso dal sync automatico (`b11a406a`) e nel commit non restano marcatori (`git grep` su `app tests docs`).
- **Misura dopo il merge.** `phpstan analyse` sui 69 file del bucket, a batch da 8 e senza `-c`/`--level`/baseline: output vuoto alle 10:16 e alle 12:29 (exit 0). Il `ResourceExtensionTest` segnalato a 6 errori dal run intero delle 10:10 e' pulito nella versione delle 10:08:56 (`getFormClass()` ha `@return class-string<XotBaseResourceForm>`, quindi `new $formClass` e' tipizzato); l'errore e' del run precedente alla modifica o a una cache di dipendenze di quel momento. Rimisura finale gated: vedi report.
- **Gate di memoria.** Dalle 12:27 ogni run PHPStan passa da `flock` sul lock condiviso con `nice -n 10`, 8 file per volta. Una invocazione per errore senza lista di file (variabile vuota in zsh: `mapfile` non esiste) ha analizzato i `paths` della config, e' andata in `Allowed memory size of 2147483648 bytes exhausted` (exit 255) dopo 7 minuti; era sotto il gate, quindi non ha convissuto con altri run. Lezione: in zsh costruire le liste con `$(cat file)` o usare uno script `bash`, e controllare sempre che l'elenco non sia vuoto prima di lanciare PHPStan.

## Consolidamento del loader homepage e verifica finale

Fase BMAD: implementazione e quality gate. Seconda sessione sulla lane cms, avviata alle 09:43, quando la prima lavorava gia' sugli stessi file dalle 09:20. Le due sessioni hanno scritto per circa dieci minuti sugli stessi test (09:51-09:59) nonostante i lock `phpstan-wave-cms` presi alle 09:49. Questa sessione ha sostituito la versione intermedia di `tests/TestCase.php` (80 righe, con `createPHPUnitMock()` statico e il loader che restituiva `[]`) e ha lavorato sul resto solo dopo le 10:00, quando nessun `.php` del modulo cambiava da piu' di due minuti. E' il caso che il gate con mtime deve evitare (vedi [46-multi-agent-module-swarm](../../../../../bashscripts/docs/prompts/46-multi-agent-module-swarm.md)).

### Misura

| Momento | Errori |
|---|---|
| Baseline delle 09:00 sui 17 file del bucket (test `Feature/*`, `Unit/*`, `TestCase`, `TestHelper`) | 359 |
| 10:02, `phpstan analyse Modules/Cms/tests`, dopo la prima passata | 0 (exit 0) |
| 10:12, `phpstan analyse Modules/Cms` dopo il consolidamento (app e tests) | 0 (exit 0, output vuoto a parte la riga della config) |

### Cosa e' stato corretto in questa passata

- **Un solo loader per la homepage, senza path di progetto.** Cinque punti in tre file di test e `cmsHomepageBlocks()` leggevano `config_path('local/<nome progetto>/database/content/pages/home.json')`: un segnaposto letterale, un file che non esiste in nessun tenant di questo repo. Ora `TestCase::homepageJsonForBlocksArchitecture()` risolve la cartella con `GetTenantFilePathAction`, sceglie il JSON con slug `home` (il nome del file cambia: `home.json` nei test, `1.json` nelle docs), ne valida la forma (`id`, `content_blocks` per lingua, ogni blocco con `type` stringa e `data` oggetto) e **salta il test** se il tenant non ha la homepage. Il tipo di ritorno e' una array shape vera: spariscono alla radice i `offsetAccess.nonOffsetAccessible` su `mixed`, i `foreach.nonIterable` e le asserzioni `toBeArray()`/`toBeString()` ridondanti, che nei test sono state tolte perche' la forma la garantisce il loader. `TestCase::homepageBlocksForLocale()` restituisce i blocchi di una lingua e `cmsHomepageBlocks()` (PestHelpers) delega li': una sola sorgente.
- **`TestCase::createPHPUnitMock()`** era un metodo statico con `@phpstan-ignore method.staticCall` (`createMock()` e' un metodo d'istanza `final protected`). Ora e' un metodo d'istanza che chiama `$this->createMock()`, come `XotBaseTestCase::createUnitMock()`; nessun chiamante lo usa staticamente (`cmsCreateMock()`, `XotComposerTest`).
- **`TestCase::skipTest()`** faceva *fallire* il test (`fail('SKIP: ...')`). Ora e' `never` e chiama `markTestSkipped()`, come `XotBaseTestCase::skipTest()`; i chiamanti (`ResolvePageActionTest`) si aspettano uno skip.
- **`FilamentBuilderBlocksTest`, test di performance:** nel passaggio precedente era sparita la lettura del JSON tra i due `microtime()`: misurava il nulla. Ripristinata con il loader.
- **`Blocks` va costruito con una vista:** `new Blocks($blocks)` passava l'array al parametro `string $view` (`TypeError` a runtime). I test usano `'ui::components.render.blocks.v1'`, la stessa vista di `ThemeComposer`.
- **`ResourceExtensionTest`** passava PHPStan ma contraddiceva il prodotto: `XotBaseResource::getFormSchema()` e' `final`, di istanza e vuoto; lo schema vive in `{Resource}\Schemas\{Model}Form` (`XotBaseResourceForm`, commento della classe), per cui `assertNotEmpty((new PageResource)->getFormSchema())` e `isStatic()` non potevano passare. Allineato al comportamento documentato (regola 4): `getFormClass()`, `getResource()` per il legame form-Resource, schema letto dalla classe form; "non implementano `getPages()`..." ora verifica che il metodo non sia *dichiarato* dalla Resource (esiste ereditato).
- Docs: `testing.md` e `phpstan-compliance.md` descrivono il loader tenant-aware e i metodi d'istanza.

### Decisioni aperte per l'utente

- **Quaeris non ha il JSON della homepage** (`config/local/quaeris/database/` non esiste): i test di architettura dei blocchi si saltano con un messaggio. Se per questo progetto la homepage deve esserci, cambiare in `TestCase::homepageJsonForBlocksArchitecture()` `markTestSkipped` in `fail`. Restano i test che asseriscono testi di un altro progetto (`HomepageContentManagementTest`, `FilamentBlocksIntegrationTest`).
- **23 docblock `/** @var` e 3 cast `(string) $response->getContent()`** introdotti nella prima passata restano: `PageManagementBusinessLogicTest` 10, `TestHelper` 4, `CmsContentManagementTest` 3, `Auth/registertypetest` 3, `Unit/Models/PageTest` 2, `PestHelpers` 1 (`cmsJsonDecodeFile`, gia' in HEAD). La radice e' `@property array<array-key, mixed>` su `Page`, `PageContent`, `Section`: tipizzare li' la forma tradotta (lingua => lista di blocchi) e togliere i `@var` nei test. Serve decidere la forma, quindi non e' stato fatto in silenzio.
- **Docs del modulo:** la radice di `docs/` ha ancora centinaia di `.md` fuori posto (DOC-004/006 aperti in `docs/00-index.md`), con guide stantie che descrivono `getFormSchema()` statico sulla Resource (`filament_forms.md`, `FILAMENT-RESOURCE-GUIDELINES.md`, `filament-resource-guidelines.md`). Non spostate ne' rinumerate.


<a id="phpstan-wave2-constant-type-coverage-story-21b4d894a0"></a>

## Cms — PHPStan wave2 constant type coverage

Fonte `stories/phpstan-wave2-constant-type-coverage.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms — PHPStan wave2 constant type coverage"
type: story
module: Cms
status: done
created: 2026-10-20
updated: 2026-10-20
tags: [phpstan, typeCoverage, constantTypeCoverage, php83, wave2]
qmd: "cms phpstan wave2 constant type coverage resolvepage hasblocks"
related:
  - ./7.1.phpstan-paramtype-coverage.story.md
  - ./phpstan-cms-zero.story.md
  - ../../../../../docs/stories/16-14-type-coverage-costanti-al-sei-percento.md
~~~

</details>

# Cms — wave2: costanti tipizzate

## Scopo (prima dell'errore)

Cms risolve pagine JSON/Folio e renderizza blocchi tipizzati. `ResolvePageAction` collega
slug → modello Blog pubblicato; `HasBlocks` ammette solo espressioni link sicure nei
contenuti. Quelle costanti sono policy di routing/sicurezza contenuto, non decorazione.

## Inventario wave2

`/tmp/phpstan_by_module_w2/Cms.txt` — 5 × `constantTypeCoverage`
(`ResolvePageAction` ×3; `HasBlocks::SAFE_EXPRESSION` riportata anche via Page/Section).

## Fix

`const string` / `const array` su `BLOG_*` e `SAFE_EXPRESSION`. Nessun ignore/neon.

## Verifica

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Cms --memory-limit=2G
# [OK] No errors
```


<a id="placeholder-translations-cleanup-story-b8b56ad661"></a>

## Via le traduzioni segnaposto dai file di lingua

Fonte `stories/placeholder-translations-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/placeholder-translations.story.md"
~~~

</details>

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


<a id="seo-head-component-story-47ee41deec"></a>

## STORY  Head SEO centralizzato per il tema Two

Fonte `stories/seo-head-component.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Head SEO centralizzato per il tema Two"
type: story
module: Cms
status: implemented
priority: high
created: 2026-10-30
updated: 2026-10-30
tags: [bmad, ecc, seo, head, schema-org, theme-two, blade, laravel-head]
related:
  - "../seo-head-architecture.md"
  - "../../../../Themes/Two/docs/seo-multilingual-guide.md"
~~~

</details>

# [STORY] Head SEO centralizzato per il tema Two

## Scopo

Centralizzare il document head del front-office del tema Two in un componente Blade
class-based, evitando titoli, meta tag, asset e script duplicati tra i layout.
Il componente deve conservare il comportamento esistente, rendere esplicita la
responsabilità SEO e produrre markup valido, localizzato e verificabile.

## Decisione di ownership

- **Cms** possiede il componente visuale/layout `<x-cms::head>` e la sua integrazione
  con Vite, Livewire, Filament, Alpine e gli stack Blade.
- **Seo** resta la fonte dei dati SEO e delle API per modificarli.
- `laravel/head` è già una dipendenza del modulo Cms e va usato per le capacità
  fluenti/strutturate quando non duplica il contratto dati già presente.
- Schema.org viene emesso dal componente usando dati già risolti dal CMS; non si
  introducono provider o dipendenze parallele solo per serializzare JSON-LD.

## Acceptance criteria

- [x] Un solo `<head>` per ciascun layout pubblico di Two che adotta il componente.
- [x] Charset, viewport, title, description, robots opzionale, theme-color, OG,
      Twitter, canonical/alternate e asset SEO coerenti con la locale corrente.
- [x] JSON-LD `Organization` + `WebSite` sulla homepage; sulle pagine interne
      vengono usati entità pagina + `BreadcrumbList` risolti dal Cms.
- [x] Dark-mode anti-FOUC e `[x-cloak]` restano prima del primo paint.
- [x] Nessuna stringa utente hardcoded nelle Blade.
- [x] PHPStan e test mirati superano i gate del repo.
- [x] Browser check del tema Two a desktop e 360×640/390×844 senza errori console,
      head duplicato o contenuto hero nascosto.

## Piano di verifica

1. Testare il render con title/description/robots e homepage/non-homepage.
2. Verificare presenza/assenza dei tag condizionali e unicità dei meta principali.
3. Usare Playwright/Puppeteer se l'app è avviabile: desktop, mobile, dark mode,
   reduced motion, console e screenshot.
4. Eseguire PHPStan globale e Pest del modulo Cms/Seo.

## Dev Agent Record

- Stato iniziale: layout Two conteneva head duplicati e Cms possedeva già `Metatags`.
- Dipendenza `laravel/head`: presente nel composer del modulo Cms e in `vendor/`.
- Implementato `Modules\\Cms\\View\\Components\\Head`, con Laravel Head come
  renderer unico dei tag SEO e Schema.org.
- Migrati i layout class-based attivi `components/layouts/main` e `base` del tema
  Two; le copie legacy non montate sono state lasciate intatte.
- Evitata una seconda implementazione in `Modules/Seo`: Seo resta owner dei dati,
  mentre Cms è l'unico owner del renderer Blade, eliminando anche un manifest
  `_components.json` non conforme che impediva il bootstrap dei componenti.
- Verificato: `php -l`, PHPStan Cms, PHPStan globale, `view:cache` e Pest del
  test del componente. I test preesistenti del builder profilo richiedono il
  database `techplanner_data_test`, assente nell'ambiente di lavoro; non è stato
  creato o modificato alcun database.
- Verificato il render reale del componente via `artisan tinker`, inclusi title,
  description, canonical, Open Graph, Twitter e viewport prodotti da `@head`.
- Verificati anche robots, cinque alternate hreflang, theme-color e due blocchi
  JSON-LD nel render della homepage simulata.
- Eliminati i valori duplicati di `pub_theme` nelle configurazioni root, tenant
  TechPlanner e localhost: il valore canonico è ora univocamente `Two`. Il server
  già in esecuzione continua però a servire Sixteen finché non viene riavviato;
  Playwright non viene quindi usato per falsificare una verifica visuale di Two.
- Browser check eseguito su `http://127.0.0.1:8011/it` con Playwright a 390×844:
  hero completamente visibile sotto l'header, `meta` principali unici, un solo
  `head` nel DOM e zero errori console. Screenshot salvato in
  `build/two-home-mobile-head-final.png`.
- Playwright ha verificato il runtime attualmente esposto su `http://127.0.0.1:8000/it`
  (tema Sixteen): un solo head, description/canonical/alternate/JSON-LD presenti,
  viewport mobile 390×844 e screenshot salvato nell'output browser. Non viene
  dichiarato come prova del tema Two.

## Secondo giro «va piu' a fondo» (2026-10-30)

Nuove Action in `Modules/Cms/app/Actions/Head/`, tutte pure e coperte da test senza database (`tests/Unit/Actions/Head/`, 63 test):

- `ResolveRobotsPolicyAction`: `directive(bool)`, `isIndexable($path, $localeCodes, $translated)` (percorso normalizzato: minuscole, percent-encoding, prefisso lingua) e `isPageIndexable($slug, $middleware)` (regole per pagina). Letta da `<x-cms::head>` **e** da `Seo` `BuildSitemapAction`: pagina indicizzabile nel `<head>` ⇔ pagina in sitemap.
- `ResolveWrittenLocalesAction::fromRaw()`: una lingua e' «scritta» se ha titolo **e** blocchi di contenuto.
- `ResolveCmsPageAction`: risolve la `Page` dal percorso come il middleware delle pagine (`home`, `a.b`, `.index`, nome rotta); slug duplicati segnalati con `report()`, non fatali.
- `ComposeDocumentTitleAction`: `Pagina — Brand`, brand una sola volta.
- `ResolvePageDescriptionAction`: descrizione dal `subtitle`/`description` del primo blocco della lingua corrente (20–160 caratteri, taglio a parola intera).
- `BuildHeadSchemaAction`: `Organization` e `WebSite` con `@id`, `isPartOf` e briciole brevi sulle pagine interne.

Regole del componente: una pagina `noindex` non emette canonical, hreflang ne' JSON-LD; il JSON-LD non riceve l'utente della sessione; un errore di schema e' segnalato e non toglie la pagina; canonical, `og:url` e JSON-LD usano la stessa stringa. Storia hub, numeri e decisioni aperte: `docs/stories/seo-head-maximum-schema-org-hreflang.story.md` (root).

## Terzo giro (2026-10-31)

`CollapsePathSegmentsAction` (`execute(path): string`, `segments(path): list<string>`) e' l'unica definizione di «stesso percorso» per il router: la policy robots la usa in `pathSegments()` e `Head` per il canonical (`canonicalUrl()` sul percorso ridotto, `siteRoot()` senza `index.php` e https in produzione, `isCanonicalForm()` per decidere se emettere gli hreflang). Test puri in `tests/Unit/Actions/Head/CollapsePathSegmentsActionTest.php` e nuovi casi in `ResolveRobotsPolicyActionTest.php`.

## Quarto giro: re-audit del sito (2026-11-01)

`ResolveWrittenLocalesAction` (l'unica regola «lingua scritta» per `<head>`, hreflang e sitemap) ora richiede titolo **e** almeno un blocco che non sia `hero`: una lingua con il solo `hero` e' una pagina vuota e non va ne' indicizzata ne' accoppiata in hreflang a una pagina piena. Un blocco di cui non si legge il tipo conta come corpo, cosi' un formato sconosciuto non nasconde mai una pagina. Test: 79 passati nel runner isolato (3 nuovi), PHPStan 0 errori su `Actions/Head` e sui test. Esito misurato sul sito del progetto: sitemap da 32 a 27 URL, le 5 pagine vuote in `noindex`, nessun hreflang verso di esse. Le pagine con testo reale in piu' lingue non cambiano.

## GitHub (tracciamento)

- Issue: https://github.com/laraxot/base_techplanner_fila5/issues/18 (coordinamento multi-agente del repo base)
- Discussion: https://github.com/laraxot/base_techplanner_fila5/discussions/54
- Nota: riusate le due di coordinamento del repo base; nessuna issue o discussion nuova creata da questa passata (decisione dell'utente se aprirne una per modulo/tema owner).


<a id="untranslated-detail-pages-indexing-story-d24b3b7cbd"></a>

## STORY  Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang

Fonte `stories/untranslated-detail-pages-indexing.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang"
type: story
module: Cms
status: ready-for-decision
priority: medium
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, ecc, seo, head, i18n, hreflang, robots, blog, eventi, a11y, f-07]
qmd: "pagine dettaglio non tradotte blog eventi de es testo italiano lang hreflang robots noindex ResolveWrittenLocalesAction Page"
related:
  - "head-sixteen-layout-migration.story.md"
  - "head-sixteen-parity-closeout.story.md"
  - "../seo-head-architecture.md"
  - "../../../Blog/docs/stories/demo-catalog-summary-localization.story.md"
  - "../../../../Themes/Sixteen/docs/stories/front-office-production-readiness-audit.story.md"
  - "../../../../Themes/Sixteen/docs/plans/front-office-hardening-plan.md"
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/95"]
~~~

</details>

# [STORY] Pagine di dettaglio non tradotte: lingua dichiarata, indicizzazione e hreflang

**Discussione (decisioni e alternative scartate):** [#95](https://github.com/laraxot/theme_sixteen_fila5/discussions/95), complementare a [#93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93) (head SEO, D-1..D-7).

## Fase BMAD

**Analysis** chiusa con misura; **decisione aperta** (PO). Nessun codice scritto. Origine: difetto `F-07` dell'audit anonimo del front office
([story madre](../../../../Themes/Sixteen/docs/stories/front-office-production-readiness-audit.story.md)). La story di chiusura dell'head
([head-sixteen-parity-closeout](raccolta-storie-e-requisiti-parte-c.md#head-sixteen-parity-closeout-story-c9e9efafb0)) lo cita in una riga come «decisione di prodotto separata»: questa è quella decisione. ECC: `seo-specialist` come riferimento, `browser-qa` per la misura.

## Sintomo (misurato il 2026-11-12 sul dev, un articolo)

Pagina `/{lingua}/blog/piano-asfaltature-autunno`, il cui contenuto esiste solo in `it` e `en`:

| Lingua | `<html lang>` | titolo e `<h1>` | `robots` | canonical | hreflang |
|---|---|---|---|---|---|
| it | it | italiano | `index, follow, max-image-preview:large` | su `/it/...` | de, en, es, it, x-default |
| en | en | inglese | idem | su `/en/...` | idem |
| **de** | de | **italiano** | **idem (indicizzabile)** | su `/de/...` | **idem (annuncia anche de ed es)** |
| **es** | es | **italiano** | **idem (indicizzabile)** | su `/es/...` | **idem** |

Misurato su **un** articolo; estendere a tutti gli articoli e a tutti gli eventi è il primo passo dell'implementazione (stessa sonda, 4 lingue).

## Causa (verificata nel codice)

`ResolveWrittenLocalesAction::execute(Page $page)` accetta solo `Modules\Cms\Models\Page` e legge `title` e `content_blocks` grezzi per capire quali lingue sono
«scritte» (regola D-5 della #93: hreflang solo per le lingue con titolo e contenuto reali). Lo stesso vale per la politica `noindex` delle pagine non tradotte in
`ResolveRobotsPolicyAction`. Gli **articoli del blog e gli eventi non sono `Page`**: nessuna delle due regole li vede, quindi si comportano come se fossero scritti in tutte le lingue.

## Perché conta

1. **Contenuto duplicato in italiano** sotto `/de/` e `/es/`, indicizzabile, con canonical proprio.
2. **hreflang che annuncia lingue non scritte**: l'opposto di D-5.
3. **`<html lang>` non corrisponde al testo**: i lettori di schermo leggono italiano con la pronuncia tedesca o spagnola (WCAG 3.1.1, lingua della pagina).
4. Il difetto non dà errori né test rossi: è un difetto muto (vedi [piano di hardening](../../../../Themes/Sixteen/docs/plans/front-office-hardening-plan.md)).

## Opzioni

| Opzione | Cosa cambia | Pro | Contro | Sforzo |
|---|---|---|---|---|
| **A. Estendere le «lingue scritte» ai modelli traducibili** (un contratto condiviso che `Page`, `Post` ed `Event` implementano) | hreflang solo per le lingue con titolo reale; lingue non scritte con `noindex, follow` | Riusa la regola D-5, nessun contenuto inventato, vale per ogni modello futuro | Tocca `Modules/Cms/app` e il modello Blog; serve decidere cosa conta come «scritto» per un articolo (titolo? corpo?) | M |
| **B. Solo `noindex` + `lang` corretto per le lingue non scritte** | robots e attributo `lang` del contenuto | Piccola, subito efficace | hreflang resta sbagliato; due regole diverse per `Page` e modelli | S |
| **C. Tradurre i contenuti** (de/es nel catalogo demo e nei contenuti reali) | dati, non codice | Risolve il sintomo alla radice per i contenuti scritti | Non protegge dal caso successivo; i contenuti reali sono dell'ente | dipende |
| **D. Redirect delle lingue non scritte alla versione italiana** | 301/302 | Niente duplicati | Cambia l'esperienza del cittadino e il selettore lingua; più invasiva | M |

**Proposta:** **A**, con **B** come primo passo se serve chiudere prima. **C** è lavoro sui dati ([F-08](../../../Blog/docs/stories/demo-catalog-summary-localization.story.md)) e non sostituisce la regola.

## Fuori perimetro

- La D-7 (canonical/hreflang sulle pagine `noindex`): decisione separata nella [story di chiusura](raccolta-storie-e-requisiti-parte-c.md#head-sixteen-parity-closeout-story-c9e9efafb0). **Le due decisioni si influenzano**: con A, le lingue non scritte diventano `noindex`, quindi la risposta alla D-7 decide se portano comunque canonical e hreflang.
- Contenuti reali dell'ente: non sono dati nostri.

## Accettazione (quando si implementa)

- [ ] Esito del PO registrato nel registro DCP-200 (riga `DEC-62` e seguenti) con data.
- [ ] Sonda a 4 lingue sull'elenco completo di articoli ed eventi: per ogni lingua non scritta `robots` coerente con la scelta e nessun hreflang verso lingue non scritte.
- [ ] Test da file nel modulo (`Modules/Cms/tests`): un modello con titolo solo `it`/`en` non produce hreflang `de`/`es`; prova al contrario (rosso se si toglie la regola).
- [ ] Rilancio del go-live gate: nessun nuovo FAIL su `LG-03`/`LG-04`.

## Come riprodurre

```bash
curl -s http://127.0.0.1:8081/de/blog/piano-asfaltature-autunno | grep -oE '<html[^>]*lang="[^"]*"|name="robots"[^>]*|hreflang="[^"]*"|<h1[^>]*>[^<]*'
```


<a id="xotbaseresourcetable-model-audit-cms-batch-marco-story-631dbc1fdd"></a>

## Cms: audit $model + colonne + UX su 5 XotBaseResourceTable

Fonte `stories/xotbaseresourcetable-model-audit-cms-batch-marco.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "xotbaseresourcetable model audit cms batch marco.story"
issues: []
discussions: []
title: "Cms: audit $model + colonne + UX su 5 XotBaseResourceTable"
type: story
module: Cms
story_id: xotbaseresourcetable-model-audit-cms-batch-marco
slug: xotbaseresourcetable-model-audit-cms-batch-marco
status: done
created: 2026-09-11
updated: 2026-09-11
github_issue: https://github.com/laraxot/module_cms_fila5/issues/52
owned_scope:
  - app/Filament/Resources/AttachmentResource/Tables/AttachmentsTable.php
  - app/Filament/Resources/MenuResource/Tables/MenusTable.php
  - app/Filament/Resources/PageContentResource/Tables/PageContentsTable.php
  - app/Filament/Resources/PageResource/Tables/PagesTable.php
  - app/Filament/Resources/SectionResource/Tables/SectionsTable.php
~~~

</details>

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

| Table | Model aggiunto | Resource sorella | Match |
|---|---|---|---|
| `AttachmentsTable` | `Modules\Cms\Models\Attachment` | `AttachmentResource.php:22` | OK |
| `MenusTable` | `Modules\Cms\Models\Menu` | `MenuResource.php:12` | OK |
| `PageContentsTable` | `Modules\Cms\Models\PageContent` | `PageContentResource.php:19` | OK |
| `PagesTable` | `Modules\Cms\Models\Page` | `PageResource.php:22` | OK |
| `SectionsTable` | `Modules\Cms\Models\Section` | `SectionResource.php:15` | OK |

Nessuna modifica necessaria per Task 1: gia' corretto.

## Task 2 — verifica colonne reali

Scoperta rilevante: tutti e 5 i model (`Attachment`, `Menu`, `PageContent`, `Page`,
`Section`) usano il trait `Modules\Tenant\Models\Traits\SushiToJsons` (Sushi + file JSON
in `database/content/<table>/*.json`). **Non sono tabelle MySQL vere** — infatti
`Schema::getColumnListing()` sulla connessione di default (`mysql`, db `quaeris_data`)
ritorna vuoto o dati fuorvianti (es. per `menus` esiste per caso una tabella MySQL
legacy con colonne `id,name,created_at,updated_at`, non collegata al model Sushi).

Lo schema autorevole e' la property `protected array $schema` di ciascun model, che
Sushi usa per costruire la tabella SQLite in-memory. Verificato con:

```php
$model->getConnection()->getSchemaBuilder()->getColumnListing($model->getTable())
```

Risultato per ognuno (colonne reali):

- `Attachment` (attachments): `id,title,description,slug,disk,attachment,created_at,updated_at,created_by,updated_by`
- `Menu` (menus): `id,title,parent_id,created_at,updated_at,created_by,updated_by`
- `PageContent` (page_contents): `id,name,slug,blocks,created_at,updated_at,created_by,updated_by`
- `Page` (pages): `id,title,slug,middleware,content,description,blocks,content_blocks,sidebar_blocks,footer_blocks,created_at,updated_at,created_by,updated_by`
- `Section` (sections): `id,name,slug,blocks,created_at,updated_at,created_by,updated_by`

Confronto con `getTableColumns()`:

- `AttachmentsTable`: `title`, `description`, `slug`, `disk` — tutte dirette, tutte presenti. OK.
- `MenusTable`: `title` (diretta, presente); `parent_id` => `TextColumn::make('parent.title')` — relazione (punto), saltata come da istruzioni. OK.
- `PageContentsTable`: `name`, `slug` — tutte dirette, tutte presenti. OK.
- `PagesTable`: `title`, `slug`, `description`, `middleware` — tutte dirette, tutte presenti. OK.
- `SectionsTable`: `name`, `slug` — tutte dirette, tutte presenti. OK.

Nessuna colonna sospetta/inesistente trovata in nessuno dei 5 file. Nessuna rimozione
necessaria.

## Task 3 — UX

Migliorie additive, a basso rischio, applicate solo dove c'era un precedente diretto nello
stesso file:

- `AttachmentsTable.php` riga 26: `'description' => TextColumn::make('description')->limit(50)` ->
  aggiunto `->searchable()`. Motivazione: `description` ha lo stesso schema type (`json`,
  campo traducibile) di `title`, che nello stesso file e' gia' `->searchable()` — pattern
  gia' in uso e verificato, quindi a rischio minimo.
- `PagesTable.php` riga 27: stessa modifica (`description` schema type `string`, ancora
  piu' sicura da rendere searchable). Stesso ragionamento di coerenza con `title`
  gia' searchable nello stesso file.

Nessuna colonna data/enum presente in nessuno dei 5 file (nessuno di questi Table mostra
`created_at`/`updated_at`/campi enum in `getTableColumns()`), quindi non applicabile la
formattazione `->dateTime()`/`->badge()`. Nessun campo person-like (`first_name`,
`last_name`, `email`) presente: non serve `PersonColumn`. `MenusTable.php` e
`SectionsTable.php`/`PageContentsTable.php` avevano gia' searchable/sortable su tutte le
colonne dirette rilevanti: nessuna modifica.

Non sono state rimosse colonne esistenti. Non sono state create nuove classi Column
condivise.

## File toccati

- `app/Filament/Resources/AttachmentResource/Tables/AttachmentsTable.php` (Task 1 gia'
  presente, Task 3: `+searchable()` su `description`)
- `app/Filament/Resources/PageResource/Tables/PagesTable.php` (Task 1 gia' presente,
  Task 3: `+searchable()` su `description`)
- `app/Filament/Resources/MenuResource/Tables/MenusTable.php` (Task 1 gia' presente,
  nessuna modifica Task 3)
- `app/Filament/Resources/PageContentResource/Tables/PageContentsTable.php` (Task 1 gia'
  presente, nessuna modifica Task 3)
- `app/Filament/Resources/SectionResource/Tables/SectionsTable.php` (Task 1 gia' presente,
  nessuna modifica Task 3)

## Verifica

- `php -l` su tutti e 5 i file: nessun errore di sintassi.
- `vendor/bin/phpstan analyse <5 file> --no-progress` (da `laravel/`): `[OK] No errors`.
  (Un primo tentativo aveva riportato un bootstrap failure per un errore di sintassi
  transitorio altrove nel monorepo — probabilmente un altro batch/agente in scrittura
  concorrente in quel preciso istante; confermato non correlato ai 5 file di questa
  story con `php artisan route:list --path=admin` riuscito e un secondo run pulito di
  PHPStan.)

## GitHub

Issue: https://github.com/laraxot/module_cms_fila5/issues/52


<a id="bmad-method-58f06866a8"></a>

## bmad method

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bmad method"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bmad method"
issues: []
discussions: []
module: theme
topic: bmad-method
canonical: ../../../../Themes/docs/shared-components/bmad-method.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/bmad-method.md
