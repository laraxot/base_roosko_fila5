# domain-15

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-b.md`

---
title: "Media · Storie e requisiti parte b"
type: reference
qmd: "Media Storie e requisiti parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Storie e requisiti parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [STORY-162 — Guard sulle directory case-variant e bonifica Media/tests](#0029-2-case-variant-dirs-guard-c1337b597a) · `stories/0029-2-case-variant-dirs-guard.md`
- [STORY-164 — Consolidamento delle coppie case-variant nel modulo Media](#0030-4-media-case-variant-consolidation-ecaf0e7fb3) · `stories/0030-4-media-case-variant-consolidation.md`
- [Install and integrate spatie/laravel-medialibrary](#0031-spatie-medialibrary-story-51cc3b4d4d) · `stories/0031-spatie-medialibrary.story.md`
- [Git LFS: backfill 11 missing image objects](#0032-git-lfs-backfill-story-8b15f30c34) · `stories/0032-git-lfs-backfill.story.md`
- [LFS validation in CI](#0033-lfs-ci-validation-story-81c03c4cb4) · `stories/0033-lfs-ci-validation.story.md`
- [7.1.deprecated gettableactions migration.story](#0034-deprecated-gettableactions-migration-story-332f03bff8) · `stories/0034-deprecated-gettableactions-migration.story.md`
- [Media Module — Table Audit and $model Property](#0035-continuation-story-c856d45c4f) · `stories/0035-continuation.story.md`
- [Media Module — Table Audit and $model Property](#0035-continuation-story-c856d45c4f) · `stories/0036-continuation-11.story.md`
- [Media Module — Table Audit and $model Property](#0035-continuation-story-c856d45c4f) · `stories/0037-continuation.story.md`
- [media docs conflict marker cleanup 2026 09 22.story](#0039-media-docs-conflict-marker-cleanup-story-acb68c8c73) · `stories/0039-media-docs-conflict-marker-cleanup.story.md`
- [media docs conflict marker cleanup 2026 09 22.story](#0040-media-docs-conflict-marker-cleanup-22-story-3934c8bfce) · `stories/0040-media-docs-conflict-marker-cleanup-22.story.md`
- [media docs conflict marker cleanup 2026 09 22.story](#0039-media-docs-conflict-marker-cleanup-story-acb68c8c73) · `stories/0041-media-docs-conflict-marker-cleanup.story.md`
- [Media Module BMAD Setup](#0054-media-module-bmad-setup-story-a3ff7773c8) · `stories/0054-media-module-bmad-setup.story.md`
- [Continuazione BMAD — Domani (Media)](#0060-continuazione-domani-5b04cd39ea) · `stories/0060-continuazione-domani.md`
- [Fix PHPStan Level 10 Errors in Media Module](#0063-phpstan-media-fixes-story-a42b52db2e) · `stories/0063-phpstan-media-fixes.story.md`
- [Continuazione domani](#0064-continuazione-domani-story-af4255bee1) · `stories/0064-continuazione-domani.story.md`
- [Riorganizzazione docs core Media](#0065-docs-reorg-core-story-9f92bfc8ce) · `stories/0065-docs-reorg-core.story.md`
- [Story: Cleanup Media Module](#0066-cleanup-media-22-story-a7204b7086) · `stories/0066-cleanup-media-22.story.md`
- [Story: Cleanup Media Module](#0067-cleanup-media-story-fabc7597e1) · `stories/0067-cleanup-media.story.md`
- [Story: Cleanup Media Module](#0067-cleanup-media-story-fabc7597e1) · `stories/0068-cleanup-media.story.md`
- [Continuazione BMAD — Domani (Media)](#0070-continuazione-domani-a1d639cdf3) · `stories/0070-continuazione-domani.md`
- [STORY-162 — Guard sulle directory case-variant e bonifica Media/tests](#0077-2-case-variant-dirs-guard-9cdd58ec2f) · `stories/0077-2-case-variant-dirs-guard.md`
- [STORY-164 — Consolidamento delle coppie case-variant nel modulo Media](#0078-4-media-case-variant-consolidation-d2a2fdb4cb) · `stories/0078-4-media-case-variant-consolidation.md`
- [Continuazione BMAD — Domani (Media)](#0084-continuazione-domani-cba0f6c4ba) · `stories/0084-continuazione-domani.md`
- [Riorganizzazione docs core Media](#0065-docs-reorg-core-story-9f92bfc8ce) · `stories/0085-docs-reorg-core.story.md`
- [Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist](#01-media-phpstan-fix-story-57be62599d) · `stories/01.Media-phpstan-fix.story.md`
- [Media: risoluzione dei marker di merge committati in e7e667b11](#02-media-merge-conflict-resolution-story-20e5ac98b2) · `stories/02.Media-merge-conflict-resolution.story.md`
- [Clip video non è un widget dashboard](#12-1-media-clip-not-widget-story-2888cf21e0) · `stories/12.1.media-clip-not-widget.story.md`
- [STORY-162: Guard sulle directory case-variant e bonifica Media/tests](#16-2-case-variant-dirs-guard-1377bbb05b) · `stories/16-2-case-variant-dirs-guard.md`
- [STORY-164: Consolidamento delle coppie case-variant nel modulo Media](#16-4-media-case-variant-consolidation-0a66e30fc8) · `stories/16-4-media-case-variant-consolidation.md`
- [Install and integrate spatie/laravel-medialibrary](#16-5-spatie-medialibrary-story-ee4f02c509) · `stories/16.5.spatie-medialibrary.story.md`
- [Git LFS: backfill 11 missing image objects](#5-3-git-lfs-backfill-story-0ba356ec35) · `stories/5.3.git-lfs-backfill.story.md`
- [LFS validation in CI](#5-4-lfs-ci-validation-story-12e1f4a9b5) · `stories/5.4.lfs-ci-validation.story.md`

<a id="0029-2-case-variant-dirs-guard-c1337b597a"></a>

## STORY-162 — Guard sulle directory case-variant e bonifica Media/tests

Fonte `stories/0029-2-case-variant-dirs-guard.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 2 case variant dirs guard"
issues: []
discussions: []
id: story-162-case-variant-dirs-guard
slug: story-162-case-variant-dirs-guard
title: "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests"
description: "Due directory sorelle che differiscono solo per case producono classi omonime nello stesso namespace PSR-4: PHPStan ne analizza una sola e l'altra degrada in silenzio. Aggiungere il guard e consolidare Media/tests/Feature + feature."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, psr4, no-case-variations, media]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/wiki/rules/no-case-variations.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-162 — Guard sulle directory case-variant e bonifica `Media/tests`

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16

## Story

As a **manutentore**,
I want **che due directory sorelle che differiscono solo per case facciano
fallire la build**,
so that **nessuna porzione di codice resti fuori dall'analisi statica senza
che nessuno lo sappia**.

## Perche' non e' una pulizia cosmetica

Su filesystem case-sensitive, `Factories/` e `factories/` sono due directory
reali distinte. Se entrambe contengono classi con lo stesso namespace PSR-4 e
lo stesso nome, autoloader e PHPStan ne risolvono **una sola**. L'altra non
viene mai analizzata.

Prova raccolta il 2026-08-06 in `Modules/Cms/database/`:

- `Factories/` e `factories/` con 8 classi omonime
- 6 coppie su 8 con contenuto **divergente**
- nella copia non analizzata sopravviveva `$faker->boolean(80)` — variabile
  non definita, errore fatale a runtime — con PHPStan a zero errori

Il caso Cms e' stato consolidato durante quella sessione. Ne resta uno:

```
laravel/Modules/Media/tests/Feature
laravel/Modules/Media/tests/feature
```

## Acceptance Criteria

### Parte 1 — il guard

- [ ] Esiste `bashscripts/tools/check-case-variant-dirs.sh`
- [ ] Cerca sotto `laravel/Modules` e `laravel/Themes` le directory sorelle
      (stesso genitore) i cui nomi coincidono a meno del case
- [ ] Esce con codice diverso da zero elencando **ogni** coppia trovata, con
      path completo di entrambe
- [ ] Esclude `vendor`, `node_modules`, `.git`
- [ ] Segue le convenzioni degli altri guard in `bashscripts/tools/`
      (`set -uo pipefail`, `cd` relativo a `BASH_SOURCE`, commento iniziale con
      motivazione e riferimento alla regola canonica)
- [ ] E' invocato dal workflow della Story 16.1

### Parte 2 — la bonifica

- [ ] `Modules/Media/tests/feature` e `Modules/Media/tests/Feature` sono
      consolidate in una sola directory
- [ ] Il consolidamento **confronta file per file prima di unire**: le coppie
      omonime possono essere divergenti, non si assume che una sia copia
      dell'altra
- [ ] `./vendor/bin/phpstan analyse` resta `[OK] No errors`
- [ ] Il numero di file analizzati **non cala oltre i file effettivamente
      rimossi**: il conteggio va annotato prima e dopo

## Il controllo che conta davvero

Il conteggio dei file analizzati e' l'unico segnale che distingue
"analisi pulita" da "analisi muta". Un calo inatteso dopo il consolidamento
significa che si e' rimosso codice ancora referenziato, non che si e' pulito.

```bash
cd laravel && ./vendor/bin/phpstan analyse 2>&1 | grep -E '[0-9]+/[0-9]+'
```

Riferimento: 8037 file al 2026-08-06.

## Direzione del consolidamento

PSR-4 e la convenzione Laravel per le directory dei test vogliono
`tests/Feature` (PascalCase). La directory da eliminare e' quindi la
lowercase — **dopo** aver verificato che ogni suo file sia gia' presente e
identico in `Feature/`, o averlo spostato se manca o diverge.

Nota: `Modules/Media/tests/feature/MediaBusinessLogicTest.php` e' stato
modificato il 2026-08-06 (sostituzione dei cast `(int)` con
`SafeIntCastAction::cast()`). Se `Feature/` contiene un omonimo, e' quasi
certo che sia la versione **vecchia**: il confronto va fatto sul contenuto,
non sulla data.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" --body-file 0029-2-case-variant-dirs-guard.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" -f body="vedi la story"
```


<a id="0030-4-media-case-variant-consolidation-ecaf0e7fb3"></a>

## STORY-164 — Consolidamento delle coppie case-variant nel modulo Media

Fonte `stories/0030-4-media-case-variant-consolidation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 4 media case variant consolidation"
issues: []
discussions: []
id: story-164-media-case-variant-consolidation
slug: story-164-media-case-variant-consolidation
title: "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media"
description: "Tre coppie di directory case-variant in Media producono due test con lo stesso FQCN di cui uno solo viene eseguito, e due generatori di conversione duplicati. Consolidare confrontando il contenuto, non le date."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
blocks: [16.2]
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, psr4, no-case-variations, media, pest]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/stories/0029-2-case-variant-dirs-guard.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-164 — Consolidamento delle coppie case-variant in Media

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16
Blocca: 16.2 (il guard non puo' entrare finche' Media e' rosso)

## Story

As a **sviluppatore che esegue la suite Media**,
I want **una sola directory per ogni nome**,
so that **il test che leggo sia quello che gira davvero**.

## Il danno, misurato

```bash
ls -la laravel/Modules/Media/tests/feature laravel/Modules/Media/tests/Feature
```

| Coppia | Contenuto | Esito |
|--------|-----------|-------|
| `tests/feature` + `tests/Feature` | `MediaBusinessLogicTest.php` — 16504 vs 16510 byte | **divergenti** |
| `tests/filament` + `tests/Filament` | `resources/` vs `Resources/` (a loro volta case-variant) | da ispezionare |
| `app/conversions` + `app/Conversions` | `imagegenerators`/`videogenerators` vs `ImageGenerators`; `PowerPoint.php`, `Webm.php` | **divergenti** |

## Perche' non basta cancellarne una

I due `MediaBusinessLogicTest.php` **non sono lo stesso test in due copie**:

| | `tests/feature/` | `tests/Feature/` |
|---|---|---|
| Framework asserzioni | `expect()` di Pest | `PHPUnit\Framework\Assert` |
| Cast dei valori | `SafeIntCastAction::cast()` | helper locale `mediaIntegerish()` |

Sono **due test diversi con lo stesso nome pienamente qualificato**
(`Modules\Media\Tests\Feature\MediaBusinessLogicTest`). PHPStan li analizza
entrambi e resta verde. L'autoloader ne carica uno solo: l'altro non e' mai
stato eseguito, quindi non c'e' alcuna garanzia che passi.

Scegliere per data e' l'errore da non fare. La copia in `tests/feature/` e'
piu' recente (2026-08-06 21:39) perche' e' stata modificata durante la
sessione di fix PHPStan — non perche' sia la versione buona.

## Acceptance Criteria

- [ ] Per ognuna delle tre coppie resta **una sola** directory, con nome
      PascalCase (`Feature`, `Filament`, `Conversions`) secondo PSR-4 e la
      convenzione Laravel
- [ ] Il contenuto conservato e' scelto **leggendo i due file**, non per data
      ne' per dimensione, e la scelta e' motivata in una riga nel commit
- [ ] Se i due test coprono casi diversi, i casi mancanti sono **portati** nel
      file conservato invece che persi
- [ ] Il test conservato **viene eseguito e passa**:
      `cd laravel && ./vendor/bin/pest --filter=MediaBusinessLogic`
- [ ] `./vendor/bin/phpstan analyse` resta a 0 errori
- [ ] Il conteggio dei file analizzati cala **esattamente** del numero di file
      rimossi, non di piu'
- [ ] `tests/filament/resources` + `tests/Filament/Resources` sono risolte
      anche al livello annidato

## Il controllo che conta

Il test conservato non e' mai stato eseguito nella sua variante non caricata.
Il criterio "PHPStan resta verde" **non e' sufficiente**: PHPStan era verde
anche prima, con entrambe le copie. L'unica prova che il consolidamento non ha
rotto niente e' eseguire Pest.

Vincolo di progetto sui test: mai `RefreshDatabase`, mai `migrate:fresh`,
isolamento con `DatabaseTransactions` sulle repliche MySQL `*_test`. Vedi
`docs/wiki/rules/data-sacred-no-destructive-db.md`.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" --body-file 0030-4-media-case-variant-consolidation.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" -f body="vedi la story"
```


<a id="0031-spatie-medialibrary-story-51cc3b4d4d"></a>

## Install and integrate spatie/laravel-medialibrary

Fonte `stories/0031-spatie-medialibrary.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "16.5.spatie medialibrary.story"
issues: []
discussions: []
slug: spatie-medialibrary-install
epic: 5
story: 16.5
title: Install and integrate spatie/laravel-medialibrary
owner_module: Media
owner_theme: null
status: READY_FOR_DEV
priority: HIGH
created_at: 2026-09-06T00:00:00Z
~~~

</details>

# Story 16.5: Install and integrate spatie/laravel-medialibrary

## GitHub (tracciamento)

| Risorsa | URL | Stato |
|---------|-----|-------|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/56 | OPEN |

## Context

**Problem**: Media modulo manca core dependency `spatie/laravel-medialibrary`.

**Symptoms**:
- No polymorphic media collections support
- No automatic image conversions (WebP, AVIF, thumbnails)
- No CDN integration built-in
- FFmpeg pipeline (pbmedia/laravel-ffmpeg) works standalone, but no unified media abstraction

**Why matters**: Media modulo should be the canonical media layer for Laraxot ecosystem. Without medialibrary, every consuming module reinvents collections/conversions/CDN handling independently.

## Deliverables

### 1. Add spatie/laravel-medialibrary to composer.json
- Package version: `^11.0` (current stable, Filament 5 compatible)
- Installation: `cd laravel && composer require spatie/laravel-medialibrary`
- Commit: "Add spatie/laravel-medialibrary as core Media dependency"

### 2. Create ServiceProvider integration
File: `laravel/Modules/Media/app/Providers/MediaServiceProvider.php`

Requirements:
- Publish medialibrary config: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="config"`
- Register Filament form component for media input (see below)
- Declare medialibrary database migration as publishable
- Document in module's ServiceProvider how consuming modules register media models

### 3. Create Filament media form component
File: `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php`

Usage in consuming modules:
```php
use Modules\Media\Filament\Forms\Components\MediaInput;

MediaInput::make('media')
    ->label('Upload Media')
    ->collection('default')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'video/mp4'])
```

Requirements:
- Extend `XotBaseField` (for native Filament integration)
- Support single/multiple file collections
- Support file type restrictions
- Support lazy loading via `spatie/laravel-medialibrary` lazy collection

### 4. Update docs/RECOMMENDED_PACKAGES.md
File: `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md`

Content per package:

**spatie/laravel-medialibrary**
- What: Polymorphic media collections, automatic conversions, CDN abstraction
- Why for Media: Canonical abstraction for all media operations (images, videos, documents)
- Pros: +Conversions (WebP/AVIF), +Polymorphic support, +Lazy loading, +CDN agnostic
- Cons: −New dependency, −Database migration required
- Installation: `composer require spatie/laravel-medialibrary:^11.0`
- Example usage:
  ```php
  // In model
  use Spatie\MediaLibrary\HasMedia;
  use Spatie\MediaLibrary\InteractsWithMedia;

  class Product extends BaseModel implements HasMedia {
      use InteractsWithMedia;
  }

  // Register collection with conversions
  $product->registerMediaCollections();
  $product->registerMediaConversions();

  // Attach media
  $product->addMedia($file)->toMediaCollection('images');

  // Get conversions
  $product->getMedia('images')->first()->getUrl('thumb');
  ```

**pbmedia/laravel-ffmpeg** (already present)
- Keep as-is for FFmpeg operations
- Medialibrary + FFmpeg integration: Chain FFmpeg processing in medialibrary conversions

**intervention/image** (already present)
- Keep as-is for image manipulation
- Medialibrary uses intervention/image internally for thumbnails

## Acceptance Criteria

- [ ] `composer.json` requires `spatie/laravel-medialibrary:^11.0`
- [ ] ServiceProvider published and functional
- [ ] MediaInput Filament component exists + tested
- [ ] docs/RECOMMENDED_PACKAGES.md written with usage examples
- [ ] PHPStan L10: 0 new errors (verify with `vendor/bin/phpstan analyse Modules/Media --memory-limit=-1`)
- [ ] Pest: new MediaInput integration test passes
- [ ] coverage.md updated: "2026-09-06: Medialibrary integration verified"

## Related Files

- `laravel/Modules/Media/composer.json` — add dependency
- `laravel/Modules/Media/app/Providers/MediaServiceProvider.php` — wire integration
- `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php` — new component
- `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md` — usage guide
- `laravel/Modules/Media/docs/philosophy.md` — update Architecture section

## Notes

**Dependency dedup note**: Xot/composer.json already requires `spatie/laravel-medialibrary:^11.0` (dependency chain through Filament). Verify no version conflict after install.

**Database migration**: Run `php artisan migrate` to create medialibrary tables. Migration published via ServiceProvider.

## Blockers

None — straightforward integration, no architectural conflicts.

---

*Story created: 2026-09-06 via bmad create-story workflow*


<a id="0032-git-lfs-backfill-story-8b15f30c34"></a>

## Git LFS: backfill 11 missing image objects

Fonte `stories/0032-git-lfs-backfill.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.3.git lfs backfill.story"
issues: []
discussions: []
id: '5.3'
epic: 5
story: '3'
title: 'Git LFS: backfill 11 missing image objects'
slug: git-lfs-backfill
status: backlog
scope: module:Media
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

---
# 5.3: Git LFS: backfill 11 missing image objects

**Story ID:** 5.3
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** git-lfs-backfill
**Status:** backlog

## Story

As the DevOps owner accountable for image assets not 404ing in PDF exports and the admin UI,
I want every tracked image object audited and, where broken, repaired back to real committed binary content,
so that NFR-OP-002's underlying integrity goal — no missing/unrecoverable image objects — is met using the project's current, actually-enforced no-Git-LFS mechanism instead of a contradicted, no-longer-applicable LFS backfill.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. All image binaries implicated by NFR-OP-002's "11 total tracked" image objects are located and audited: each is confirmed to be real git blob content, not LFS pointer text and not a hybrid pointer+payload blob. [Source: prd.md#NFR-OP-002 — "Backfill: recover/re-upload 4 missing image objects (11 total tracked)"; Source: docs/wiki/rules/no-git-lfs.md — "Blob ibrido: puntatore e contenuto nello stesso file... Non e' ne' un puntatore valido ne' un [valid file]"]
2. Any image found to be a pure LFS pointer (first committed line matching `version https://git-lfs.github.com/spec/v1`) or a hybrid pointer+payload blob is repaired by replacing it with the real binary content — recovered from `.git/lfs/objects/` cache, a historical commit with real content, or re-upload from the original source — and recommitted as a normal git blob. [Source: docs/wiki/rules/no-git-lfs.md — "In un conflitto tra un lato puntatore LFS e un lato con contenuto reale: tenere sempre il contenuto reale, mai il puntatore"; "La riparazione e' riscrivere il file col solo payload e committarlo"]
3. After repair, `bash bashscripts/tools/check-no-git-lfs.sh` exits `0` for the whole monorepo, confirming zero committed LFS pointer text, zero active `filter=lfs` directives, and zero local LFS config/hooks remain anywhere the check scans. [Source: bashscripts/tools/check-no-git-lfs.sh — "Uscita: 0 pulito, 1 tracce di lfs trovate."]
4. A written audit report enumerates each tracked image object named or implied by NFR-OP-002, its repair status (already-clean / repaired / not-found-needs-re-upload), and the recovery method used. [Inference — "backfill" implies an accounted-for list of the specific objects touched, not just a pass/fail signal]
5. No `.gitattributes` file anywhere in the monorepo gains a `filter=lfs`, `diff=lfs`, or `merge=lfs` directive as part of this repair — every affected image remains (or becomes) a normal `binary !filter` git blob per the project's current no-LFS policy. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto... Vietato: aggiungere filter=lfs diff=lfs merge=lfs in un qualsiasi .gitattributes"]

## Tasks / Subtasks

- [ ] Enumerate the tracked image objects referenced by NFR-OP-002 (search Media module and other module image paths for pointer-signature or unexpectedly small/large binaries) (AC: #1, #4)
- [ ] For each candidate, inspect the first committed line for the LFS pointer signature, and check for the hybrid pointer+payload pattern (committed size = payload + pointer header) described in `no-git-lfs.md` (AC: #1)
- [ ] Repair each broken file found: source real content from `.git/lfs/objects/<oid[0:2]>/<oid[2:2]>/<oid>`, a historical commit with real content, or re-upload; recommit as a plain blob (AC: #2)
- [ ] Run `bash bashscripts/tools/check-no-git-lfs.sh` and confirm exit code `0` (AC: #3)
- [ ] Write the audit report listing every object, its status, and its recovery method (AC: #4)
- [ ] Confirm `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns nothing new introduced by this story (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST — Git LFS Validation / Backfill: recover/re-upload 4 missing image objects (11 total tracked) / CI gate: `git lfs ls-files` verifies all pointers have remote objects / Quota: 2TB LFS quota (current 1TB insufficient for 5-year growth) / Recovery: document LFS restore procedure; test quarterly." [Source: prd.md#NFR-OP-002]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002" — "Decision: ...Add... CI validation for Git LFS pointers..." [Source: architecture.md#adr-010]
- **CONFLICT CALLOUT (read before implementing):** `NFR-OP-002` and `ADR-010` describe an active Git-LFS-based strategy — tracking images in LFS, backfilling missing LFS objects, and gating CI on `git lfs ls-files`. The project's current, dated-later, actually-enforced policy is the **opposite**: "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi." Rationale recorded in the same doc: "Gli asset del progetto sono piccoli (~10 MB totali): LFS non porta beneficio," and LFS "ha prodotto ripetutamente pointer orfani" causing broken images/SVGs and rejected pushes (`GH008: unknown Git LFS objects`) in the multi-org (`laraxot`/`provtv`) workflow. [Source: docs/wiki/rules/no-git-lfs.md] This story satisfies NFR-OP-002's underlying business intent — no missing/broken image objects — via the currently-enforced mechanism (real git blobs, `binary !filter`), not by re-introducing Git LFS. Treat `no-git-lfs.md` as authoritative over `NFR-OP-002`'s literal LFS-specific wording for *how* integrity is achieved; NFR-OP-002 still governs *what* must be true (no missing image objects).
- **PRD figure precision note:** the PRD's own NFR-OP-002 text says "recover/re-upload **4** missing image objects (**11** total tracked)" — the epics.md story title's "backfill 11 missing image objects" overstates the missing count; only 4 of the 11 tracked objects are stated as missing. AC #1 and #4 therefore scope the *audit* to all 11 tracked objects but expect repair action on however many are actually found broken (up to 4 per the PRD figure, though the live count may differ by the time this story runs). [Source: prd.md#NFR-OP-002 — "recover/re-upload 4 missing image objects (11 total tracked)"]
- **Recovery mechanics (verbatim):** "Se entrambi i lati sono puntatori, recuperare dall'oggetto in cache locale: `oid=$(sed -n 's|^oid sha256:||p' path/to/file.svg | head -1); cp \".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid\" path/to/file.svg`." Hybrid-blob detection: "il blob committato pesa esattamente il payload piu' l'intestazione (2861 contro 2732 byte)... La riparazione e' riscrivere il file col solo payload." [Source: docs/wiki/rules/no-git-lfs.md]
- **Verification tool already exists:** `bashscripts/tools/check-no-git-lfs.sh` — "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." This story does not need to write a new checker; it repairs data and confirms the existing one still passes. [Source: bashscripts/tools/check-no-git-lfs.sh]
- [Inference] The exact filenames/paths of the 11 tracked image objects are not named in any source document (PRD, architecture, or Media module docs — a targeted search of `laravel/Modules/Media/docs/module.md` found no enumeration). Task #1 (enumeration) is therefore a discovery step, not a lookup, and the Owned File/Module Scope below cannot name the specific image paths in advance.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** this is a one-time data-repair/audit operation, not application logic — verification is via the existing shell checker (`check-no-git-lfs.sh`) plus manual/scripted content inspection (pointer-signature grep, byte-size hybrid check), not new Pest unit tests. A lightweight regression assertion (shell or Pest) confirming zero pointer-signature matches remain is reasonable to leave behind, but is not the primary verification mechanism.
- **Fixtures:** none beyond the repository's own git history and the `.git/lfs/objects/` cache (if not yet purged) as a recovery source.
- **Scenarios to prove each AC:**
  - AC #1: run a pointer-signature grep (`git grep -l "version https://git-lfs.github.com/spec" HEAD`) across all module/theme image paths; confirm the enumerated 11 objects are all accounted for as clean or flagged.
  - AC #2: for each repaired file, confirm its post-repair `sha256sum` matches a known-good source (cache object OID, or a historical commit's real-content blob).
  - AC #3: run `bash bashscripts/tools/check-no-git-lfs.sh`; confirm exit code `0` and "OK: nessuna traccia di git-lfs nel progetto." output.
  - AC #4: confirm the audit report lists all 11 objects with a status and recovery method for each.
  - AC #5: `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns empty (only the prototype's forbidding comment line may mention the string, and that's excluded by the grep).
- **Edge cases:** an image whose real content cannot be recovered from any source (LFS cache already purged, no clean historical commit, original source unavailable) — must be flagged "not-found-needs-re-upload" in the report rather than silently left broken; an image clean in the current working tree but still broken in an older reachable commit/tag (repair should not stop at HEAD if other refs matter); a file that is byte-identical to a pointer's expected hybrid size by coincidence but is actually a legitimately small real image (avoid false-positive "repair" of a genuinely clean file).

## Dependency Maps

- Blocked by: none.
- Blocks: none hard — story 5.4 (LFS validation in CI) adds a CI gate that is more meaningful once this story's repair work has landed, but 5.4's gate itself does not require 5.3 to be complete first (the gate would simply also catch any objects 5.3 has not yet fixed).
- External: `.git/lfs/objects/` local cache (if still present on the machine that performs the repair) and/or access to the original image sources for any object that cannot be recovered from git history.

## Owned File/Module Scope

- `laravel/Modules/Media/docs/git-lfs-image-backfill-audit.md` — new audit report file
- The specific image binary files found broken (paths to be determined by the Task #1 enumeration — cannot be named in advance since no source document lists the 11 tracked objects by path) — content-only repairs (recommit real binary), no filename/location changes. [Inference — exact file list is a discovery output, not a pre-known scope]
- Explicitly excluded: any `.gitattributes` file (this story repairs content, not tracking rules — see AC #5), `.github/workflows/**` (owned by 5.4), `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).

## Learnings from Previous Stories

(none — no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="0033-lfs-ci-validation-story-81c03c4cb4"></a>

## LFS validation in CI

Fonte `stories/0033-lfs-ci-validation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.4.lfs ci validation.story"
issues: []
discussions: []
id: '5.4'
epic: 5
story: '4'
title: LFS validation in CI
slug: lfs-ci-validation
status: backlog
scope: module:Media
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

---
# 5.4: LFS validation in CI

**Story ID:** 5.4
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** lfs-ci-validation
**Status:** backlog

## Story

As the tech lead accountable for the project's no-Git-LFS policy actually holding on `dev`,
I want a dedicated CI job that runs the existing `check-no-git-lfs.sh` verification on every push and pull request,
so that a reintroduced LFS pointer, hybrid blob, or `filter=lfs` directive is caught and blocked before merge instead of relying on manual review.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A new workflow file `.github/workflows/no-git-lfs.yml` runs `bash bashscripts/tools/check-no-git-lfs.sh` on every push and pull request targeting `dev`. [Source: bashscripts/tools/check-no-git-lfs.sh — existing, working checker; Source: docs/wiki/rules/no-git-lfs.md — describes this check as the project's LFS-absence verification mechanism]
2. The workflow job fails (the GitHub Actions job goes red, no trailing `|| true`) when the script detects any of its four violation classes: an active `filter=lfs`/`diff=lfs`/`merge=lfs` directive in any `.gitattributes`, a committed file starting with the LFS pointer signature, a local `filter.lfs.*` git config section, or an LFS-related git hook. [Source: bashscripts/tools/check-no-git-lfs.sh]
3. This story does not modify `.github/workflows/ci.yml` or `.github/workflows/quality.yml` — it creates only the new, separate `no-git-lfs.yml` file. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md — Owned Scope: "SHARED boundary with 5.4: 5.6 owns `ci.yml`; 5.4 owns a new, separate `.github/workflows/no-git-lfs.yml` file"]
4. The required-status-check name for this new job (e.g. `no-git-lfs`) is documented in this story's Dev Notes handoff for whoever configures branch protection on `dev`. [Inference — same pattern as 5.6 AC #3, since a CI job only blocks merge once branch protection names it as required]
5. The workflow itself never installs, configures, or invokes Git LFS (no `git lfs install`, no `actions/checkout` with `lfs: true`) — it only validates LFS's continued absence. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto"]

## Tasks / Subtasks

- [ ] Create `.github/workflows/no-git-lfs.yml` with a checkout step and a run step invoking `bash bashscripts/tools/check-no-git-lfs.sh`, triggered on `push` and `pull_request` to `dev` (AC: #1)
- [ ] Confirm the run step has no trailing `|| true` so the script's exit code propagates to the job result (AC: #2)
- [ ] Confirm no lines in `.github/workflows/ci.yml` or `.github/workflows/quality.yml` are touched by this story's diff (AC: #3)
- [ ] Document the required-status-check name (`no-git-lfs`) in this story's Dev Notes handoff (AC: #4)
- [ ] Review the new workflow YAML and confirm it contains no `git lfs install` step and no `lfs: true` checkout option (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST — Git LFS Validation ... CI gate: `git lfs ls-files` verifies all pointers have remote objects." [Source: prd.md#NFR-OP-002]
- **CONFLICT CALLOUT (read before implementing) — same conflict already flagged in story 5.3:** the PRD's literal CI-gate wording (`git lfs ls-files`) presumes Git LFS is actively used and its CLI is installed in the CI runner. The project's current, actually-enforced policy is the opposite: Git LFS is forbidden monorepo-wide. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi."] Running `git lfs ls-files` in CI would require installing the LFS CLI, which itself would contradict the no-LFS policy and risk reintroducing the "pointer orfani" failure mode the policy exists to prevent. This story therefore implements NFR-OP-002's CI-gate *intent* — catch broken/missing LFS-related artifacts before merge — using the project's actual enforcement mechanism (`check-no-git-lfs.sh`), not the PRD's literal `git lfs ls-files` command.
- **Existing script being wired in (verbatim description):** "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." Four checks: no active `filter=lfs` in any `.gitattributes` (excluding rule-doc comment lines), no committed file whose first line is the LFS pointer signature `version https://git-lfs.github.com/spec/v1`, no local `filter.lfs.*` git config section in any nested repo, no LFS-related hooks (`pre-push`, `post-checkout`, `post-commit`, `post-merge`) installed. [Source: bashscripts/tools/check-no-git-lfs.sh]
- **Wiki doc's CI claim was aspirational, not real, prior to this story:** `docs/wiki/rules/no-git-lfs.md` describes this verification as something that also runs in CI, implying a workflow of this kind should exist. A repo-wide glob of `.github/workflows/*.yml` (28 files) prior to this story confirmed no `no-git-lfs.yml` file existed — the doc's description was ahead of the actual repository state. This story is what makes the doc's own description true. [Source: docs/wiki/rules/no-git-lfs.md; Inference from absence confirmed via a full `.github/workflows/*.yml` glob]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002" — "Decision: ...Add... CI validation for Git LFS pointers..." — same ADR cited by story 5.3; this story is the CI-side half of that decision, 5.3 is the data-repair half. [Source: architecture.md#adr-010]
- **Shared-boundary confirmation:** story 5.6 (`ci.yml`) has already reserved `no-git-lfs.yml` as a distinct file this story owns, avoiding a merge conflict between the two CI-facing stories. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md]
- [Inference] This story does not need to install the Git LFS CLI on the CI runner, since `check-no-git-lfs.sh` only inspects committed file content, `.gitattributes`, local git config, and hooks — none of which require the `git-lfs` binary to be present.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** CI workflow verification — this is a YAML/workflow change, not application code; verification is via observed GitHub Actions run outcomes, consistent with how 5.6 verifies its own workflow edits.
- **Fixtures:** none new — the script under test already exists and is exercised directly.
- **Scenarios to prove each AC:**
  - AC #1: push a branch that only adds `.github/workflows/no-git-lfs.yml`; confirm the job runs automatically on that push and on a subsequent pull request.
  - AC #2: on a throwaway scratch branch, commit a file whose first line is the literal LFS pointer signature text in a path outside any real module (e.g. a temp fixture file removed before merge); confirm the job fails; remove it and confirm the job passes.
  - AC #3: `git diff --stat` against `dev` for the story's branch shows only `.github/workflows/no-git-lfs.yml` added — `ci.yml` and `quality.yml` are byte-identical to before.
  - AC #4: confirm the Dev Notes/handoff text naming `no-git-lfs` as the required check is present and legible for whoever configures branch protection.
  - AC #5: manual review of the new YAML confirms no `git lfs install` or `lfs: true` checkout option appears anywhere in the file.
- **Edge cases:** a legitimate documentation file (like `no-git-lfs.md` itself) that mentions `filter=lfs` in prose as a *forbidden example* rather than an active directive — the underlying script already excludes rule-doc comment lines from its `.gitattributes` check, so this workflow should not need extra handling, but the dev agent should confirm that exclusion still holds when run inside the CI runner's checkout (not just locally); a fork-based pull request where checkout behavior or permissions differ from a same-repo push; the workflow running against a fresh, shallow CI clone rather than a full local working tree with `.git/lfs/objects/` cache — the script's checks (pointer signature, `.gitattributes`, git config, hooks) are all content/config checks that work identically on a shallow clone, so this should not be a blocker, but is worth a first-run sanity check.

## Dependency Maps

- Blocked by: none — `check-no-git-lfs.sh` already exists and works standalone; this story only wires it into a new CI workflow.
- Blocks: none within Epic 5.
- Complements (non-blocking): story 5.3 (image-asset integrity audit and repair) — this gate benefits from 5.3 landing first, since the repository will already be clean by the time the gate is enforced, but this story does not strictly require 5.3 to land first; if violations still exist when this gate is added, the job will simply fail until 5.3's repairs land.
- External: GitHub Actions (existing), repository branch-protection settings (may require GitHub admin access outside the dev agent's tooling, same caveat as 5.6 AC #3).

## Owned File/Module Scope

- `.github/workflows/no-git-lfs.yml` — new file only.
- No edits to `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).
- Explicitly excluded: `.github/workflows/ci.yml` and `.github/workflows/quality.yml` (owned by 5.6, out of scope per the SHARED-boundary note), any `laravel/Modules/**` application code, any `.gitattributes` file.

## Learnings from Previous Stories

(none — no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="0034-deprecated-gettableactions-migration-story-332f03bff8"></a>

## 7.1.deprecated gettableactions migration.story

Fonte `stories/0034-deprecated-gettableactions-migration.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "7.1.deprecated gettableactions migration.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "7.1.deprecated gettableactions migration.story"
issues: []
discussions: []
~~~

</details>

# Story 7.1: Migrate Deprecated getTableActions() → table() — Media Module

**Status**: awaiting-analysis
**Module**: Media
**Pattern**: Filament v4→v5 API migration
**Errors known**: 2 (getTableActions() deprecated)
**Effort**: small
**Owned by**: TBD

## Problem

Filament v5 deprecated `getTableActions()` method. Replaced with new `table()` pattern or schema-based approach.

**Known occurrences**: 2 in Media module (exact files TBD)

## Workflow

1. **Locate all occurrences**:
   ```bash
   grep -rn "getTableActions" Modules/Media --include="*.php"
   ```

2. **For each occurrence**:
   - Read context (which class, what it returns)
   - Understand what the old API did
   - Convert to v5 equivalent (likely schema-based)
   - Verify type hints

3. **Filament v5 reference**:
   - Check Filament 5 docs for table actions pattern
   - May need to move logic from getTableActions → table() method
   - Or use new `->actions([...])` API

4. **Fix**:
   - Replace deprecated calls
   - Update imports if needed
   - Ensure compatibility

5. **Verify**:
   ```bash
   phpstan analyse Modules/Media --no-progress
   pest Modules/Media/tests -c Modules/Media/phpunit.xml --no-coverage
   ```

6. **Git sync**

## Success Criteria

- PHPStan: 0 errors (post-Cms unblock)
- No getTableActions() references remain
- Pest: all pass
- Git: clean

## Notes

- Filament migration is ongoing in repo (seen in Employee module)
- Pattern may be similar across modules
- Consider extracting common pattern for reuse


<a id="0035-continuation-story-c856d45c4f"></a>

## Media Module — Table Audit and $model Property

Fonte `stories/0035-continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-media-module
title: "Media Module — Table Audit and $model Property"
type: continuation
scope: module:Media
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# Media Module — Continuation Task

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


<a id="0039-media-docs-conflict-marker-cleanup-story-acb68c8c73"></a>

## media docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0039-media-docs-conflict-marker-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "media docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "media docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

# Story: Media — pulizia marker di conflitto residui in docs/

## Status
Done.

## Contesto
Task ricorrente su 3 repo indipendenti nello stesso monorepo (Activity, Media,
Lang): verificare `docs/` per marker di merge Git irrisolti e verificare la
coerenza dell'indice. Causa radice gia' diagnosticata per l'intera fleet in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md` (repo
principale): il daemon locale di auto-commit ("Marco Xot", msg ".") a volte
fa merge con un remote divergente e committa marker non risolti.

## Trovato
47 file sotto `docs/` con marker `<<<<<<< HEAD` / `=======` / `>>>>>>> `
committati (struttura piatta, un blocco per conflitto, nessun annidamento —
verificato con conteggio bilanciato `<<<`/`===`/`>>>` per file).

## Azione
Classificazione automatica per blocco (head/dev vuoto o sottoinsieme →
risoluzione automatica; contenuto divergente → giudizio manuale):
- 34 blocchi risolti automaticamente (un lato vuoto o sottoinsieme dell'altro).
- 13 blocchi divergenti risolti a mano, criteri principali: tenuto il lato
  con informazione reale quando l'altro era stub/generico; unite le sezioni
  quando entrambe portavano contenuto nuovo (es. `00-index.md`: sia "Ultimo
  Aggiornamento" sia "Dependency Intelligence"); preferita la denominazione
  generica "laraxot" ai nomi di progetti ospiti (FixCity, SaluteOra)
  hardcoded — Media e' un modulo condiviso fra piu' progetti (`git remote
  -v`: remote `laraxot` e `provtv`); normalizzati alcuni link a target
  minuscoli coerenti con le altre occorrenze nello stesso file, verificando
  via `find` l'esistenza reale del file target prima di scegliere.

`docs/README.md`, `docs/index.md`, `docs/purpose.md` verificati coerenti ed
esistenti, nessuna modifica necessaria oltre alla risoluzione del conflitto
in README.md/index.md stessi.

## Verifica
```bash
cd laravel/Modules/Media
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `61140006a7697a142cfa7f92834553ca544dfda3`.


<a id="0040-media-docs-conflict-marker-cleanup-22-story-3934c8bfce"></a>

## media docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0040-media-docs-conflict-marker-cleanup-22.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "media docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "media docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

# Story: Media — pulizia marker di conflitto residui in docs/

## Status
Done.

## Contesto
Task ricorrente su 3 repo indipendenti nello stesso monorepo (Activity, Media,
Lang): verificare `docs/` per marker di merge Git irrisolti e verificare la
coerenza dell'indice. Causa radice gia' diagnosticata per l'intera fleet in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md` (repo
principale): il daemon locale di auto-commit ("Marco Xot", msg ".") a volte
fa merge con un remote divergente e committa marker non risolti.

## Trovato
47 file sotto `docs/` con marker `<<<<<<< HEAD` / `=======` / `>>>>>>> `
committati (struttura piatta, un blocco per conflitto, nessun annidamento —
verificato con conteggio bilanciato `<<<`/`===`/`>>>` per file).

## Azione
Classificazione automatica per blocco (head/dev vuoto o sottoinsieme →
risoluzione automatica; contenuto divergente → giudizio manuale):
- 34 blocchi risolti automaticamente (un lato vuoto o sottoinsieme dell'altro).
- 13 blocchi divergenti risolti a mano, criteri principali: tenuto il lato
  con informazione reale quando l'altro era stub/generico; unite le sezioni
  quando entrambe portavano contenuto nuovo (es. `00-INDEX.md`: sia "Ultimo
  Aggiornamento" sia "Dependency Intelligence"); preferita la denominazione
  generica "laraxot" ai nomi di progetti ospiti (FixCity, SaluteOra)
  hardcoded — Media e' un modulo condiviso fra piu' progetti (`git remote
  -v`: remote `laraxot` e `provtv`); normalizzati alcuni link a target
  minuscoli coerenti con le altre occorrenze nello stesso file, verificando
  via `find` l'esistenza reale del file target prima di scegliere.

`docs/README.md`, `docs/index.md`, `docs/purpose.md` verificati coerenti ed
esistenti, nessuna modifica necessaria oltre alla risoluzione del conflitto
in README.md/index.md stessi.

## Verifica
```bash
cd laravel/Modules/Media
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `61140006a7697a142cfa7f92834553ca544dfda3`.


<a id="0054-media-module-bmad-setup-story-a3ff7773c8"></a>

## Media Module BMAD Setup

Fonte `stories/0054-media-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
type: epic-story
title: Media Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Media
~~~

</details>

# Media Module BMAD Setup

## Overview
Initial BMAD documentation setup for the Media module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/Media/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on Media module
- [ ] Pint --dirty passes

## Notes
Module has 2 Controllers and 4 Service directories that may need refactoring.


<a id="0060-continuazione-domani-5b04cd39ea"></a>

## Continuazione BMAD — Domani (Media)

Fonte `stories/0060-continuazione-domani.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
~~~

</details>

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/stories/0020-readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/bmad/stories/0020-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **0020-readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


<a id="0063-phpstan-media-fixes-story-a42b52db2e"></a>

## Fix PHPStan Level 10 Errors in Media Module

Fonte `stories/0063-phpstan-media-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 1.3-phpstan-media-fixes
title: Fix PHPStan Level 10 Errors in Media Module
module: Media
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety]
~~~

</details>

# Story: Fix PHPStan Level 10 Errors in Media Module

## Context
Media module has controller type errors.

## Errors to Fix

### 1. Media/app/Http/Controllers/ConvertController.php
- Line 17: Parameter `$view` of function `view()` expects `view-string|null`, `string` given

## Acceptance Criteria
- [ ] All PHPStan errors in Media module resolved
- [ ] `phpstan analyse Modules/Media --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/Media/tests Modules/Media/tests`
- [ ] Code style: `pint --test --dirty Modules/Media`
- [ ] Docs updated in `Modules/Media/docs/`

## Implementation Notes
- Add proper type hint or cast for view parameter
- Use `view-string` type or explicit cast

## Definition of Done
- PHPStan clean on Media module
- All tests pass
- Docs updated
- Story marked complete in BMAD


<a id="0064-continuazione-domani-story-af4255bee1"></a>

## Continuazione domani

Fonte `stories/0064-continuazione-domani.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Continuazione domani"
document_type: story
updated: 2026-12-16
status: backlog
~~~

</details>

# Continuazione domani

TODO: story description


<a id="0065-docs-reorg-core-story-9f92bfc8ce"></a>

## Riorganizzazione docs core Media

Fonte `stories/0065-docs-reorg-core.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
title: "Riorganizzazione docs core Media"
type: story
tags: [docs, bmad, media, reorganization]
qmd: "riorganizzazione docs core Media"
~~~

</details>

# Story — riorganizzazione docs core: Media

- **ID:** `2026-10-09-docs-reorg-core-media`
- **Status:** done
- **Scope:** sola documentazione del modulo Media.

## Acceptance criteria

- [x] Esiste l'indice canonico docs/bmad/index.md.
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../../bmad/architecture), [`brainstorming`](../../bmad/brainstorming), [`epics`](../../bmad/epics), [`stories`](../../stories), [`docs/wiki`](..).

Legacy: [`docs/_integration`](../../_integration), [`docs/wiki/_archive`](../../wiki/_archive/), [`docs/wiki/superseded`](../superseded), [`docs/raw`](../../raw), [`docs/roadmap`](../../roadmap), [`docs/chat`](../../chat/).

## Esito

Le varianti di indice e README non sono state fuse automaticamente: la precedenza semantica non è determinabile senza confronto editoriale.


<a id="0066-cleanup-media-22-story-a7204b7086"></a>

## Story: Cleanup Media Module

Fonte `stories/0066-cleanup-media-22.story.md`

# Story: Cleanup Media Module

## BMAD Method Applied
- **Scale**: Feature/module (Media)
- **Impact**: Media module, assets pipeline, Image, Video, Audio handling
- **Quality Gates**: PHPStan, Pint, Media-specific quality checks

## Tasks
1. **Understand** — Review Media module structure, assets pipeline, image/video handling
2. **Plan** — Identify and fix duplicate assets, missing metadata, optimize pipeline
3. **Implement** — Clean up unused assets, fix metadata, optimize caching
4. **Verify** — Run `phpstan analyse Modules/Media`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Media/docs/architecture.md
- Media/docs/INDEX.md
- Media/Assets pipeline configuration


<a id="0067-cleanup-media-story-fabc7597e1"></a>

## Story: Cleanup Media Module

Fonte `stories/0067-cleanup-media.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
title: "Story: Cleanup Media Module"
qmd: "media bmad stories cleanup media story md"
type: note
tags: [documentation]
~~~

</details>

# Story: Cleanup Media Module

## BMAD Method Applied
- **Scale**: Feature/module (Media)
- **Impact**: Media module, assets pipeline, Image, Video, Audio handling
- **Quality Gates**: PHPStan, Pint, Media-specific quality checks

## Tasks
1. **Understand** — Review Media module structure, assets pipeline, image/video handling
2. **Plan** — Identify and fix duplicate assets, missing metadata, optimize pipeline
3. **Implement** — Clean up unused assets, fix metadata, optimize caching
4. **Verify** — Run `phpstan analyse Modules/Media`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Media/docs/architecture.md
- Media/docs/INDEX.md
- Media/Assets pipeline configuration


<a id="0070-continuazione-domani-a1d639cdf3"></a>

## Continuazione BMAD — Domani (Media)

Fonte `stories/0070-continuazione-domani.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
~~~

</details>

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/stories/0020-readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/stories/0070-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


<a id="0077-2-case-variant-dirs-guard-9cdd58ec2f"></a>

## STORY-162 — Guard sulle directory case-variant e bonifica Media/tests

Fonte `stories/0077-2-case-variant-dirs-guard.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 2 case variant dirs guard"
issues: []
discussions: []
id: story-162-case-variant-dirs-guard
slug: story-162-case-variant-dirs-guard
title: "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests"
description: "Due directory sorelle che differiscono solo per case producono classi omonime nello stesso namespace PSR-4: PHPStan ne analizza una sola e l'altra degrada in silenzio. Aggiungere il guard e consolidare Media/tests/Feature + feature."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, psr4, no-case-variations, media]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/wiki/rules/no-case-variations.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-162 — Guard sulle directory case-variant e bonifica `Media/tests`

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16

## Story

As a **manutentore**,
I want **che due directory sorelle che differiscono solo per case facciano
fallire la build**,
so that **nessuna porzione di codice resti fuori dall'analisi statica senza
che nessuno lo sappia**.

## Perche' non e' una pulizia cosmetica

Su filesystem case-sensitive, `Factories/` e `factories/` sono due directory
reali distinte. Se entrambe contengono classi con lo stesso namespace PSR-4 e
lo stesso nome, autoloader e PHPStan ne risolvono **una sola**. L'altra non
viene mai analizzata.

Prova raccolta il 2026-08-06 in `Modules/Cms/database/`:

- `Factories/` e `factories/` con 8 classi omonime
- 6 coppie su 8 con contenuto **divergente**
- nella copia non analizzata sopravviveva `$faker->boolean(80)` — variabile
  non definita, errore fatale a runtime — con PHPStan a zero errori

Il caso Cms e' stato consolidato durante quella sessione. Ne resta uno:

```
laravel/Modules/Media/tests/Feature
laravel/Modules/Media/tests/feature
```

## Acceptance Criteria

### Parte 1 — il guard

- [ ] Esiste `bashscripts/tools/check-case-variant-dirs.sh`
- [ ] Cerca sotto `laravel/Modules` e `laravel/Themes` le directory sorelle
      (stesso genitore) i cui nomi coincidono a meno del case
- [ ] Esce con codice diverso da zero elencando **ogni** coppia trovata, con
      path completo di entrambe
- [ ] Esclude `vendor`, `node_modules`, `.git`
- [ ] Segue le convenzioni degli altri guard in `bashscripts/tools/`
      (`set -uo pipefail`, `cd` relativo a `BASH_SOURCE`, commento iniziale con
      motivazione e riferimento alla regola canonica)
- [ ] E' invocato dal workflow della Story 16.1

### Parte 2 — la bonifica

- [ ] `Modules/Media/tests/feature` e `Modules/Media/tests/Feature` sono
      consolidate in una sola directory
- [ ] Il consolidamento **confronta file per file prima di unire**: le coppie
      omonime possono essere divergenti, non si assume che una sia copia
      dell'altra
- [ ] `./vendor/bin/phpstan analyse` resta `[OK] No errors`
- [ ] Il numero di file analizzati **non cala oltre i file effettivamente
      rimossi**: il conteggio va annotato prima e dopo

## Il controllo che conta davvero

Il conteggio dei file analizzati e' l'unico segnale che distingue
"analisi pulita" da "analisi muta". Un calo inatteso dopo il consolidamento
significa che si e' rimosso codice ancora referenziato, non che si e' pulito.

```bash
cd laravel && ./vendor/bin/phpstan analyse 2>&1 | grep -E '[0-9]+/[0-9]+'
```

Riferimento: 8037 file al 2026-08-06.

## Direzione del consolidamento

PSR-4 e la convenzione Laravel per le directory dei test vogliono
`tests/Feature` (PascalCase). La directory da eliminare e' quindi la
lowercase — **dopo** aver verificato che ogni suo file sia gia' presente e
identico in `Feature/`, o averlo spostato se manca o diverge.

Nota: `Modules/Media/tests/feature/MediaBusinessLogicTest.php` e' stato
modificato il 2026-08-06 (sostituzione dei cast `(int)` con
`SafeIntCastAction::cast()`). Se `Feature/` contiene un omonimo, e' quasi
certo che sia la versione **vecchia**: il confronto va fatto sul contenuto,
non sulla data.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" --body-file 16-2-case-variant-dirs-guard.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" -f body="vedi la story"
```


<a id="0078-4-media-case-variant-consolidation-d2a2fdb4cb"></a>

## STORY-164 — Consolidamento delle coppie case-variant nel modulo Media

Fonte `stories/0078-4-media-case-variant-consolidation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 4 media case variant consolidation"
issues: []
discussions: []
id: story-164-media-case-variant-consolidation
slug: story-164-media-case-variant-consolidation
title: "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media"
description: "Tre coppie di directory case-variant in Media producono due test con lo stesso FQCN di cui uno solo viene eseguito, e due generatori di conversione duplicati. Consolidare confrontando il contenuto, non le date."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
blocks: [16.2]
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, psr4, no-case-variations, media, pest]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/stories/16-2-case-variant-dirs-guard.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-164 — Consolidamento delle coppie case-variant in Media

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16
Blocca: 16.2 (il guard non puo' entrare finche' Media e' rosso)

## Story

As a **sviluppatore che esegue la suite Media**,
I want **una sola directory per ogni nome**,
so that **il test che leggo sia quello che gira davvero**.

## Il danno, misurato

```bash
ls -la laravel/Modules/Media/tests/feature laravel/Modules/Media/tests/Feature
```

| Coppia | Contenuto | Esito |
|--------|-----------|-------|
| `tests/feature` + `tests/Feature` | `MediaBusinessLogicTest.php` — 16504 vs 16510 byte | **divergenti** |
| `tests/filament` + `tests/Filament` | `resources/` vs `Resources/` (a loro volta case-variant) | da ispezionare |
| `app/conversions` + `app/Conversions` | `imagegenerators`/`videogenerators` vs `ImageGenerators`; `PowerPoint.php`, `Webm.php` | **divergenti** |

## Perche' non basta cancellarne una

I due `MediaBusinessLogicTest.php` **non sono lo stesso test in due copie**:

| | `tests/feature/` | `tests/Feature/` |
|---|---|---|
| Framework asserzioni | `expect()` di Pest | `PHPUnit\Framework\Assert` |
| Cast dei valori | `SafeIntCastAction::cast()` | helper locale `mediaIntegerish()` |

Sono **due test diversi con lo stesso nome pienamente qualificato**
(`Modules\Media\Tests\Feature\MediaBusinessLogicTest`). PHPStan li analizza
entrambi e resta verde. L'autoloader ne carica uno solo: l'altro non e' mai
stato eseguito, quindi non c'e' alcuna garanzia che passi.

Scegliere per data e' l'errore da non fare. La copia in `tests/feature/` e'
piu' recente (2026-08-06 21:39) perche' e' stata modificata durante la
sessione di fix PHPStan — non perche' sia la versione buona.

## Acceptance Criteria

- [ ] Per ognuna delle tre coppie resta **una sola** directory, con nome
      PascalCase (`Feature`, `Filament`, `Conversions`) secondo PSR-4 e la
      convenzione Laravel
- [ ] Il contenuto conservato e' scelto **leggendo i due file**, non per data
      ne' per dimensione, e la scelta e' motivata in una riga nel commit
- [ ] Se i due test coprono casi diversi, i casi mancanti sono **portati** nel
      file conservato invece che persi
- [ ] Il test conservato **viene eseguito e passa**:
      `cd laravel && ./vendor/bin/pest --filter=MediaBusinessLogic`
- [ ] `./vendor/bin/phpstan analyse` resta a 0 errori
- [ ] Il conteggio dei file analizzati cala **esattamente** del numero di file
      rimossi, non di piu'
- [ ] `tests/filament/resources` + `tests/Filament/Resources` sono risolte
      anche al livello annidato

## Il controllo che conta

Il test conservato non e' mai stato eseguito nella sua variante non caricata.
Il criterio "PHPStan resta verde" **non e' sufficiente**: PHPStan era verde
anche prima, con entrambe le copie. L'unica prova che il consolidamento non ha
rotto niente e' eseguire Pest.

Vincolo di progetto sui test: mai `RefreshDatabase`, mai `migrate:fresh`,
isolamento con `DatabaseTransactions` sulle repliche MySQL `*_test`. Vedi
`docs/wiki/rules/data-sacred-no-destructive-db.md`.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" --body-file 16-4-media-case-variant-consolidation.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" -f body="vedi la story"
```


<a id="0084-continuazione-domani-cba0f6c4ba"></a>

## Continuazione BMAD — Domani (Media)

Fonte `stories/0084-continuazione-domani.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./readme-changelog-conflict-markers.story.md
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
~~~

</details>

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/bmad/stories/readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/stories/0084-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


<a id="01-media-phpstan-fix-story-57be62599d"></a>

## Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist

Fonte `stories/01.Media-phpstan-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
qmd: "01.Media phpstan fix.story"
issues: []
discussions: []
id: 01.Media-phpstan-fix
slug: media-phpstan-fix
title: "Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist"
description: "Elimina gli 8 errori method.staticCall residui in Modules/Media chiamando come istanza i metodi getFormSchema()/getInfolistSchema() delle classi Schemas/*Form e Schemas/*Infolist, invece che staticamente sulla classe."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-09-06
updated: 2026-09-07
tags: [bmad, story, phpstan, quality-gate, media, method-static-call]
related:
  - ./phpstan-media-fix.md
  - ./media-quality-gate.story.md
  - ../coverage.md
  - ../../../../docs/chat/2026-09-07-claim-media-phpstan-swarm.md
~~~

</details>

# Media PHPStan zero: method.staticCall

## Fase BMAD: Build + Measure

## Contesto

Precedenti sessioni (2026-09-04, 2026-09-06) avevano gia' portato
`phpstan analyse Modules/Media` a 0 errori sistemando cast e generics.
Una scansione full-tree del 2026-09-07 ~19:08 ha rilevato una regressione:
8 nuovi errori `method.staticCall`, introdotti quando le classi
`Schemas/{Model}Form` e `Schemas/{Model}Infolist` sono state convertite da
metodi statici a metodi d'istanza (pattern comune a molti moduli in questo
refactor epocale: `XotBaseResourceForm::getFormSchema()` e
`XotBaseResourceInfolist::getInfolistSchema()` sono astratti **non statici**,
si risolvono via `app(static::class)` in `configure()`), senza aggiornare i
chiamanti che restavano `ClassName::getFormSchema()`.

## Causa radice

`Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm::getFormSchema()`
e' `abstract public function getFormSchema(): array` (istanza, non
static). Stesso per `XotBaseResourceInfolist::getInfolistSchema()`.
Quattro punti nel modulo Media chiamavano ancora questi metodi in stile
statico (`MediaConvertForm::getFormSchema()` ecc.), un residuo della vecchia
API prima della migrazione a `Schemas/` dedicate.

## Errori trovati (8, error-format=json, phpstan.neon invariato)

| File | Riga | Chiamata errata |
|---|---|---|
| `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` | 46 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/Filament/MediaConvertSchemasTest.php` | 31, 46, 58 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/MediaFilamentAndActionsTest.php` | 27, 39, 44 | `MediaForm::getFormSchema()`, `TemporaryUploadForm::getFormSchema()`, `HasMediaForm::getFormSchema()` |
| `tests/Unit/MediaHighestMissCoverageTest.php` | 223 | `MediaInfolist::getInfolistSchema()` |

## Soluzione applicata

Sostituita ogni chiamata statica con la risoluzione via container,
convenzione gia' in uso in `Modules/Geo`, `Modules/Activity`, `Modules/Notify`,
`Modules/Tenant`:

```php
// prima
$schema = MediaConvertForm::getFormSchema();

// dopo
$schema = app(MediaConvertForm::class)->getFormSchema();
```

Nessuna alternativa scartata: e' l'unico pattern coerente col resto del
repo, non introduce un nuovo metodo statico sulla classe base (che
romperebbe il contratto `abstract public function` di
`XotBaseResourceForm`/`XotBaseResourceInfolist` e la firma richiesta da
`HasXotForm::form()`).

## File toccati (4)

1. `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php`: fix produzione (Action `convert` dentro l'infolist)
2. `tests/Unit/Filament/MediaConvertSchemasTest.php`: 3 occorrenze
3. `tests/Unit/MediaFilamentAndActionsTest.php`: 3 occorrenze
4. `tests/Unit/MediaHighestMissCoverageTest.php`: 1 occorrenza

## Verifica

- `phpstan analyse Modules/Media --no-progress --memory-limit=-1`: 8 → 0 errori, `phpstan.neon` invariato, nessuna soppressione.
- Pest sui 3 file di test toccati (`MediaConvertSchemasTest`, `MediaFilamentAndActionsTest`, `MediaHighestMissCoverageTest`): 23/24 verdi. L'unico fallimento (`GenerateTemporaryUploadPathAction costruisce path distinti per purpose`) e' preesistente e indipendente da questa story: `Assert::string($media->getKey())` in `app/Actions/GenerateTemporaryUploadPathAction.php:28` fallisce perche' la chiave primaria di `Media` e' un intero, non una stringa. File non toccato da questa story, nessuna riga modificata. Segnalato come follow-up (vedi sotto), non risolto qui per restare nello scope dichiarato (8 errori `method.staticCall`).
- Copertura statement su `MediaInfolist.php` nella suite mirata: 44/50 (88%), invariata dal fix (la riga toccata resta eseguita, cambia solo la modalita' di chiamata, non il branch coperto).
- PHPInsights (config ephemerale in `/tmp` che rimuove solo `ForbiddenSecurityIssues`, che fallisce sempre se scoped a un singolo modulo per mancanza di `composer.lock` nell'ancestor comune: nessuna modifica a `config/insights.php` condiviso): Code 91.1, Complexity 92.7, Architecture 93.8, Style 89.0: tutti ≥ 80, invariati da questa story (nessuno dei 4 file toccati introduce nuove violazioni di stile rilevanti).
- PHPMD (`./tools/phpmd.sh Modules/Media phpmd.xml`... ndr uso del ruleset radice, l'argomento `../docs/phpmd.ruleset.xml` suggerito dal runbook generico non esiste in questo repo): centinaia di finding preesistenti su file NON toccati da questa story (naming camelCase, ExitExpression, ecc.), tracciati da `media-services-to-actions.story.md` e `media-mixed-type-reduction.story.md`. Fuori scope qui.

## Follow-up aperti (non risolti in questa story)

- `GenerateTemporaryUploadPathAction::getBasePath()` assume `Media::getKey()`
  stringa; il modello ha chiave intera. Da story dedicata.
- WIP non committato preesistente in `Modules/Media` (rimozione file `.bak`,
  pulizia Resource legacy `getFormSchema()`/pagine, conflitti di merge in
  `docs/`) trovato gia' presente nel working tree all'apertura di questa
  story, non generato da questa sessione: lasciato intatto, non incluso nel
  commit di questa story (si committano solo i file elencati sopra).

## Definition of Done

- [x] `phpstan analyse Modules/Media` → 0 errori, `phpstan.neon` invariato
- [ ] PHPMD → 0 violazioni (debito preesistente, fuori scope, tracciato altrove)
- [x] PHPInsights → soglie rispettate (tutte ≥ 80)
- [x] Pest → nessuna regressione sui file toccati (1 failure preesistente non correlata, documentata)
- [x] Nessuna soppressione aggiunta, nessun pacchetto nuovo
- [x] `docs/` e second brain aggiornati
- [x] `git status` pulito sui file di questa story, push completato
- [x] Story BMAD chiusa con esito


<a id="02-media-merge-conflict-resolution-story-20e5ac98b2"></a>

## Media: risoluzione dei marker di merge committati in e7e667b11

Fonte `stories/02.Media-merge-conflict-resolution.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
qmd: "02.Media merge conflict resolution.story"
issues: []
discussions: []
id: 02.Media-merge-conflict-resolution
slug: media-merge-conflict-resolution
title: "Media: risoluzione dei marker di merge committati in e7e667b11"
description: "Il commit e7e667b11 ha portato in Modules/Media il merge HEAD vs laraxot/dev con marker non risolti. 92 file PHP risolti per scopo (86 theirs, 6 merged), 6 file docs risolti in un documento coerente, PHPStan Modules/Media a zero errori."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-10-07
updated: 2026-10-07
tags: [bmad, story, merge-conflict, phpstan, quality-gate, media, docs]
related:
  - ./01.Media-phpstan-fix.story.md
  - ./phpstan-zero-errors-media.story.md
  - ./phpstan-zero-errors-media.dev.md
  - ./16-4-media-case-variant-consolidation.md
  - ./media-services-to-actions.story.md
  - ./media-docs-conflict-marker-cleanup.story.md
~~~

</details>

# Media: risoluzione dei marker di merge committati in e7e667b11

## Fase BMAD: Docs/Review (fase D), dopo Build + Measure (batch 05, 06, 07)

## Problema

Il commit `e7e667b11` ha portato nel repo un merge `HEAD` vs `laraxot/dev` con i
marker `<<<<<<<` / `=======` / `>>>>>>>` non risolti. In `Modules/Media` erano
coinvolti 92 file PHP (app, lang, migrazioni, test) e 6 file `.md` in `docs/` e
nella root del modulo. Con i marker, PHPStan e Pest non potevano nemmeno
caricare i file.

Causa radice gia' diagnosticata per la fleet in
[media-docs-conflict-marker-cleanup-2026-09-22](domain-16.md#media-docs-conflict-marker-cleanup-story-35b6c6b1b3):
il daemon locale di auto-commit fa merge con un remote divergente e committa i
marker. Questa story e' la ricorrenza del 2026-10-06.

## Regola di risoluzione

- Il lato `HEAD` e' la baseline PHPStan a zero errori; il lato upstream
  (`laraxot/dev`, "theirs") e' stato adottato solo dove i simboli che usa esistono
  davvero nel codice (`GetFilesystemAdapterAction`, `Lang::string()`,
  `Modules\Xot\Contracts\UserContract`, `MediaExporterResolver`, ...).
- Ogni file e' stato valutato per scopo (campo `purpose` dei report batch), non per
  hunk alla cieca. Nei file in conflitto il lato `ours` era la versione
  pre-cleanup (errori `constantTypeCoverage`, `assign.overwritten`,
  `variable.unused` gia' risolti in theirs): nessun file ha tenuto `ours` intero.
- Dove theirs introduceva una regressione, e' stato fuso a mano (6 file).
- Nei file lang i placeholder (`Missing Label`, nome-chiave grezzo) sono stati
  sostituiti dalla traduzione reale nella lingua della cartella.

## Conteggi

| Batch | File | Report |
|---|---|---|
| 05 | 31 | `results/batch_05.json` |
| 06 | 31 | `results/batch_06.json` |
| 07 | 30 | `results/batch_07.json` |
| **Totale** | **92** | **86 theirs, 6 merged, 0 ours** |

Nota: al momento della lettura dei batch il working tree non conteneva piu' marker
(file gia' uguali a theirs o ibridi con righe duplicate); ogni file e' stato
rivalutato contro ours e theirs invece di fidarsi dello stato corrente.

## Scopo dei file per area

| Area | File | Scopo |
|---|---|---|
| `app/Actions` (Diagnostic, Image, Stream, Subtitle, Video) | 8 | Actions queueable: sonda permessi S3, merge immagini (GD), streaming video con HTTP Range, sottotitoli XML in testo piano, conversioni video FFmpeg (`ConvertVideo*Action`) |
| `app/Console`, `app/Enums` | 2 | `media:convert-video` (mp4 in WebM); `AttachmentTypeEnum` (image, video, document, manual) |
| `app/Filament` (Actions, Clusters, Infolists, RelationManagers, Resources, Tables) | 21 | Risorse Media, MediaConvert, TemporaryUpload, HasMedia; pagine diagnostiche `S3Test` e `AwsTest`; colonne icona allegato; `VideoEntry`. Le list page sono sottili: tabelle in `Resources/<R>/Tables`, schemi in `Schemas/` |
| `app/Http` | 3 | `BaseController` del modulo, `ConvertController` (vista `media::convert`), request per upload diretto S3 |
| `app/Models` | 4 | `Media` (Spatie, connessione `media`), `MediaConvert`, `TemporaryUpload`, `MediaBasePolicy` |
| `app/Services` | 2 | `SubtitleService` e `VideoStream` (streaming con Range) |
| `database/migrations` | 4 | Migrazioni `temporary_uploads` e `medias`: solo stile (`strict_types`, `new class extends`) |
| `lang` (de, en, it) | 13 | Navigazione, label e azioni: placeholder sostituiti con traduzioni reali |
| `tests` | 35 | Pest su model, policy, azioni, Filament, diagnostica; in gran parte solo stile (`new X` senza parentesi, convenzione Pint del repo) |

## Decisioni notevoli

1. **`ConvertVideoCommand`**: theirs. Una sola transcodifica (ours salvava due volte e
   duplicava `new WebM`); URL del file via `GetFilesystemAdapterAction`.
2. **`S3Test` / `TestBucketPermissionsAction`**: theirs. La pagina delega a
   `TestBucketPermissionsAction` (via ~60 righe duplicate e l'`assign.overwritten`).
   Coerente con la story [phpstan-zero-errors-media](./phpstan-zero-errors-media.story.md).
3. **`AwsTest`**: theirs. Il test file-operations confronta il contenuto scaricato con
   quello caricato.
4. **`UserContract` (merged in `MediaBusinessLogicTest`; stesso contratto in `StreamVideoAction`)**:
   theirs importava `Modules\User\Contracts\UserContract`, un alias che nessun model
   implementa, quindi `instanceof` sempre falso nel test. Si usa il contratto SSoT
   `Modules\Xot\Contracts\UserContract`. In `Media.php` l'import `UserContract` inutilizzato e' stato rimosso.
5. **`Media.php` (merged)**: docblock e import di theirs, ma costruzione esplicita di
   `MediaCollection<int, Media>` (robusta con Larastan).
6. **`MediaTable.php` (merged)**: theirs, ma `is_string` al posto di `Assert::string`:
   `mime_type` e' nullable e `Assert` avrebbe lanciato sul filtro.
7. **`VideoStream.php`, `StreamVideoAction.php` (merged)**: theirs piu' rimozione
   dell'import `Storage` rimasto inutilizzato; accesso ai dischi tipizzato con
   `GetFilesystemAdapterAction`.
8. **`ConvertController.php` (merged)**: base theirs (estende `BaseController` del
   modulo), formattazione ripulita; nessuna route lo usa.
9. **`Lang::string()`** al posto di `__()`/`trans()` nelle pagine e request del modulo
   (garantisce `string` per PHPStan max).
10. **Docs (6 file)**: `README.md` (root modulo), `docs/README.md`, `docs/bmad/coverage.md`,
    `docs/bmad/quick-reference.md`, `docs/bmad/brainstorming.md`, `docs/bmad/setup-guide.md`.
    Per ogni file un solo documento coerente con le informazioni uniche di entrambi i
    lati; fatti rivalutati sul codice (migrazioni 6 e non 3 o 13, provider da
    `composer.json`, `composer clear`/`fix-storage` non esistenti rimossi, link rotti
    corretti, template vuoto di brainstorming scartato).

## Verifica

- Marker residui nel modulo: `grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Media` ->
  nessun file (esclusi vendor e node_modules).
- `php -l` su `app/`, `tests/`, `lang/`, `database/` (file non vuoti): nessun errore di sintassi.
- `./vendor/bin/phpstan analyse Modules/Media`: `[OK] No errors` (exit 0, eseguito il
  2026-10-07). Per l'intero albero `analyse Modules` exit 0, `[OK] No errors`.

## Followups aperti

Verificati nel codice corrente il 2026-10-07 (i report batch sono stati scritti mentre
altri file cambiavano). Ordinati per priorita'.

### Alta

1. **`ConvertVideoAction::execute()` salva due volte** (verificato): prima
   `toDisk()/inFormat()/save()` e poi una seconda catena con un `X264` senza
   `setKiloBitrate`, che sovrascrive il file. Applicare la stessa semplificazione "una
   sola transcodifica" di `ConvertVideoCommand`, tenendo il bitrate 1000.
   File: `app/Actions/Video/ConvertVideoAction.php`.
2. **Chiavi lang `media::attachments.types.*` e `media::attachments.type_notes.*`
   senza file** (verificato): `AttachmentTypeEnum` le legge, ma non esiste nessun
   `lang/*/attachments.php`, quindi label e note ricadono sul nome-chiave grezzo.
   Esiste `lang/it/attachment_type_enum.php` (chiavi `values.*`), usato da `EnumTrait`:
   decidere se allineare l'enum a quel file o creare `attachments.php`.

### Media

3. **`SubtitleService` duplicato** (verificato con `diff`: identici salvo namespace):
   `app/Services/SubtitleService.php` e `app/Actions/Stream/SubtitleService.php`. La
   prima viola la regola no-services. Consolidare in un'unica Action e aggiornare
   `tests/Unit/MediaHighestMissCoverageTest.php` (referenzia la classe). Vedi
   [media-services-to-actions](domain-16.md#media-services-to-actions-story-6803417b89).
4. **`MediasTable` accanto a `MediaTable`** (verificato):
   `app/Filament/Resources/MediaResource/Tables/MediasTable.php` non e' referenziata
   dall'app (`getTableClass` risolve `MediaTable` perche' `Str::plural('Media')` e'
   `Media`), ma e' importata da `tests/Unit/MediaFilamentAndActionsTest.php`. Rimuovere
   o unire con `MediaTable` aggiornando il test.
5. **Directory case-variant residue** (verificato, aggiorna la story
   [16-4](domain-15.md#16-4-media-case-variant-consolidation-0a66e30fc8)): nel working tree `tests/unit` e
   `tests/feature` (minuscolo) risultano rimosse (cancellazioni non ancora committate),
   restano `tests/filament` vs `tests/Filament` (con `MediaConvertResourceTest.php` vs
   `mediaconvertresourcetest.php` in entrambe) e `app/conversions` vs `app/Conversions`.
6. **File spuri tracciati** (nuovo, verificato): `app/Filament/Clusters/极est/Pages/AwsTest.php`
   (0 byte, nome directory corrotto) e residui `app/Services/*.bak`,
   `app/Support/TemporaryUploadPathGenerator.php.bak`,
   `app/Actions/Image/SvgExistsAction.to_xot`.

### Bassa

7. **Lang con placeholder** (verificato):
   - `lang/{it,en,de}/temporary_upload.php` e `media_convert.php`: `navigation.icon`
     contiene l'etichetta testuale invece di un nome icona (`SvgExistsAction` ripiega su
     `heroicon-o-question-mark-circle`).
   - `lang/en/temporary_upload.php` e `lang/de/temporary_upload.php`: `label` =
     `Missing Label`, `plural_label` = `Missing Plural label`.
   - `lang/it/temporary_upload.php`: `label` = `Temporary Upload`, `plural_label` =
     `Temporary Upload (Plurale)`.
8. **Import inutilizzati preesistenti** (verificato, non bloccanti):
   `Filament\Schemas\Schema` in `app/Filament/Clusters/Test/Pages/S3Test.php`;
   `Illuminate\Database\Eloquent\Factories\Factory` in `app/Models/Media.php`.
9. **Sonde inline in `S3Test`** (parzialmente verificato): `test_s3_permissions` delega a
   `TestBucketPermissionsAction`; per le altre sonde non e' stato verificato se restano
   inline (notato in
   [phpstan-zero-errors-media](./phpstan-zero-errors-media.story.md)).
10. **`docs/README.md` vs `docs/readme.md`** (nuovo): coppia case-variant nei docs;
    `readme.md` e' un bridge legacy sottoinsieme di `README.md`.

### Chiusi (non piu' veri)

- Commento `// Media Pest/PHPUnit claude-audit documentation ratio.` ripetuto in
  `MediaBusinessLogicTest`: 0 occorrenze.
- Verifica Larastan su `Media::findWithTemporaryUploadInCurrentSession` e
  `TemporaryUpload::findByMediaUuid/moveMedia`: PHPStan `Modules/Media` a zero errori,
  nessun fallback su `ours` necessario.
- `ConvertController` su `BaseController`: informativo, nessuna azione.

## Definition of Done

- [x] Marker di merge risolti in 92 file PHP e 6 file docs
- [x] `php -l` senza errori
- [x] `phpstan analyse Modules/Media`: 0 errori
- [x] Followups verificati nel codice, non copiati dai report
- [x] Indice docs aggiornato (`docs/index.md`, `docs/00-INDEX.md`)
- [ ] Pest sul modulo (non eseguito in questa story: regola "dati sacri", host di test dedicato)

## Ricorrenza 2026-10-28
Il daemon ha rifatto il merge con `laraxot/dev` (`af9cc1b0`, `b6d05570`): stavolta senza marker ma con `use`, 2 classi `Datas`, 3 fixture e i lang cancellati.
Esito e decisioni aperte: [phpstan-zero-errors-media.story.md](./phpstan-zero-errors-media.story.md).


<a id="12-1-media-clip-not-widget-story-2888cf21e0"></a>

## Clip video non è un widget dashboard

Fonte `stories/12.1.media-clip-not-widget.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.media clip not widget.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "12.1"
title: "Clip video non è un widget dashboard"
slug: media-clip-not-widget
status: done
scope: module:Media
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues/59
  discussions: https://github.com/laraxot/module_media_fila5/discussions/60
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../bmad/livewire-widget-conversion.md
~~~

</details>

# 12.1 Verdetto Clip

**Nessun PHP. Solo documentazione.**

Story di verdetto/lock di scope, non di implementazione: chiude la valutazione "Clip → widget Filament" della campagna Livewire-to-widget per il modulo Media con esito negativo, e fissa l'inventario come riferimento canonico per non farla riaprire senza nuova evidenza.

## Contesto

Il modulo Media ha una sola classe sotto `app/Http/Livewire`: `Modules/Media/app/Http/Livewire/Card/Video/Clip.php`. Espone `editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un media tramite un modale generico (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:58-85`). Una prima nota BMAD (`Modules/Media/docs/bmad/livewire-widget-conversion.md`, 2026-08-25, ora marcata superseded) proponeva di convertirlo in un `MediaVideoWidget` senza aver verificato se fosse effettivamente montato da qualche parte.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#59](https://github.com/laraxot/module_media_fila5/issues/59) | issue |
| [#60](https://github.com/laraxot/module_media_fila5/discussions/60) | discussion |

```bash
gh -R laraxot/module_media_fila5 issue create --title "12.1 Clip non convertire a widget dashboard" --body "Canon: laravel/Modules/Media/docs/stories/12.1.media-clip-not-widget.story.md"
```

## Acceptance Criteria

1. Nessun `ClipWidget` (o `MediaVideoWidget`) KPI/dashboard viene creato per `Clip`. [Source: `Modules/Media/app/Filament` non contiene una directory `Widgets` autonoma; l'unico widget del modulo, `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:18-29`, è legato a `MediaResource` per lo stato di conversione FFMpeg e non ha relazione con `Clip`]
2. `Modules/Media/docs/bmad/livewire-inventory.md` resta la fonte canonica sull'inventario Livewire→widget del modulo Media e documenta la verifica di montaggio (zero hook Filament, zero `@livewire`, zero rotta, zero vista di supporto). [Source: `Modules/Media/docs/bmad/livewire-inventory.md`, sezione "Verifica di montaggio"]
3. `Modules/Media/app/Providers/Filament/AdminPanelProvider.php` non guadagna nuovi `renderHook` per `Clip` in questa campagna. [Source: `Modules/Media/app/Providers/Filament/AdminPanelProvider.php:1-20`, oggi senza alcun hook]
4. [x] `Clip.php` cancellato (era dead code puro, come stabilito sopra): nessun caller residuo verificato con grep ripetuto su `Modules` e `Themes` (classname, tag `<livewire:card.video.clip>`, `@livewire('card.video.clip')`).
5. [x] `Modules/Media/app/Http/Livewire/_components.json` svuotato a `[]` (era `[{"name":"card.video.clip",...}]`), stessa convenzione già adottata da Lang/Job in questa campagna.
6. [x] Directory `Card/Video/` e `Card/` rimosse (vuote dopo la cancellazione).


## Dev Agent Record

### Agent Model Used

claude-quaeris-task-agent (Claude Sonnet 5)

### Completion Notes List

- 2026-09-21: eseguita la pulizia che questa story (Dev Notes originali) aveva esplicitamente rimandato: cancellato `Clip.php`, svuotato `_components.json`, rimosse le directory vuote `Card/Video/` e `Card/`. Riverifica pre-cancellazione ripetuta (grep classname/tag/alias, `find` su Filament/views/tests): stesso esito negativo già documentato nell'inventario.
- 2026-09-21: durante l'operazione rilevata una race multi-agente (il file è ricomparso identico pochi secondi dopo la prima cancellazione; `ps aux` mostrava sessioni concorrenti Claude/Codex/opencode/Devin attive sulla stessa working tree). Operazione ripetuta sotto lock (`bashscripts/lock/lock.sh`) e verificata stabile. Successivamente chiarito via `git log`/`git show`: una sessione concorrente aveva già committato la stessa identica cancellazione nel commit `29e8e9784` ("fix(media): retire dead Card/Video/Clip Livewire component", 2026-09-21 16:21:10, insieme a Geo e Lang), che cita questa story senza averla aggiornata. `git status` sui file Livewire risultava già pulito: nessun secondo commit di codice necessario, solo chiusura della documentazione lasciata indietro.
- 2026-09-21 QA (da `laravel/`): `./vendor/bin/phpstan analyse Modules/Media/app --level=10` → `[OK] No errors` (123 file, exit 0). `XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media --coverage` → 282 passed, 9 failed, 3 risky, 4 skipped (1085 assertion, 161.80s); i 9 fallimenti sono in `MediaTest.php`/`MediaModelTest.php` (conteggi factory, cast `user_id`, `order_column`), preesistenti e indipendenti da Clip/Livewire. PHPMD (`tools/phpmd.sh`) senza finding su `Http/Livewire` (ormai vuota di classi). `phpinsights` assente dal repo → skip, come da istruzione. `./vendor/bin/pint --dirty` eseguito: essendo relativo a tutto il git-dirty del repo (non solo ai file di questa sessione), ha riformattato file in altri moduli già dirty per lavoro concorrente (Gdpr, CloudStorage, Geo, Setting, AI, Chart, Quaeris, Job, User, DbForge, Lang): non committati da questa sessione per non interferire con sessioni altrui.

### File List

- `laravel/Modules/Media/app/Http/Livewire/Card/Video/Clip.php` (deleted: già in HEAD via commit `29e8e9784`, non prodotto da questa sessione)
- `laravel/Modules/Media/app/Http/Livewire/_components.json` (updated to `[]`: già in HEAD via commit `29e8e9784`)
- `laravel/Modules/Media/docs/bmad/livewire-inventory.md` (updated: gitignored, non committato)
- `laravel/Modules/Media/docs/stories/12.1.media-clip-not-widget.story.md` (questo file, updated)
- `laravel/Modules/Media/docs/wiki/log.md` (updated)

## Dev Notes

- Verifica di montaggio ripetuta indipendentemente in questa sessione (grep su `@livewire(`, `Livewire::component`, alias `card.video.clip`, rotte in `Modules/Media/routes/web.php` e `routes/api.php`, viste in `Modules/Media/resources/views`): esito negativo su tutti i canali. Dettaglio completo in `Modules/Media/docs/bmad/livewire-inventory.md`.
- `Clip::render()` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:42-53`) risolve la vista tramite `GetViewAction::execute('edit')`; non esiste nessuna directory `card/video/clip` sotto `Modules/Media/resources/views` né sotto i temi del repository. Se il componente venisse montato oggi, il render fallirebbe per vista mancante: ulteriore indizio che è codice orfano, non un componente FO attivo.
- Non rientra in modo pulito nella definizione stretta di "Cluster C" (pagina instradata o componente strutturale vivo) usata come riferimento nel modulo User: è più precisamente un componente senza alcun punto di montaggio verificabile ("orfano puro"). Ai fini di questa campagna il trattamento è identico: nessuna conversione a widget.
- ~~Una eventuale story di **pulizia** (rimozione del file `Clip.php` come dead code) è fuori scope per questa campagna...~~ **Superato il 21/09/2026**: la pulizia è stata comunque eseguita (AC 4-6 sopra), come follow-up operativo dell'inventario che già la raccomandava. Nessuna nuova story aperta: tracciata qui per non moltiplicare gli artefatti.

## Testing

Nessun test applicabile: la story non introduce, modifica o rimuove codice. La verifica è documentale (lettura integrale del file, grep repo-wide, controllo panel provider e rotte), riportata per esteso in `Modules/Media/docs/bmad/livewire-inventory.md`.

## Owned File / Module Scope

- Modulo owner: `Media`.
- File toccati da questa story: solo documentazione in `Modules/Media/docs/bmad/` e `Modules/Media/docs/stories/`.
- Nessun file applicativo (`app/**`) modificato **da questa story/commit**: la cancellazione di `Clip.php` e lo svuotamento di `_components.json` risultavano già in HEAD (commit `29e8e9784`, sessione concorrente) al momento della chiusura: vedi Dev Agent Record.


<a id="16-2-case-variant-dirs-guard-1377bbb05b"></a>

## STORY-162: Guard sulle directory case-variant e bonifica Media/tests

Fonte `stories/16-2-case-variant-dirs-guard.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 2 case variant dirs guard"
issues: []
discussions: []
id: story-162-case-variant-dirs-guard
slug: story-162-case-variant-dirs-guard
title: "STORY-162: Guard sulle directory case-variant e bonifica Media/tests"
description: "Due directory sorelle che differiscono solo per case producono classi omonime nello stesso namespace PSR-4: PHPStan ne analizza una sola e l'altra degrada in silenzio. Aggiungere il guard e consolidare Media/tests/Feature + feature."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan: da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, psr4, no-case-variations, media]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/wiki/rules/no-case-variations.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-162: Guard sulle directory case-variant e bonifica `Media/tests`

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16

## Story

As a **manutentore**,
I want **che due directory sorelle che differiscono solo per case facciano
fallire la build**,
so that **nessuna porzione di codice resti fuori dall'analisi statica senza
che nessuno lo sappia**.

## Perche' non e' una pulizia cosmetica

Su filesystem case-sensitive, `Factories/` e `factories/` sono due directory
reali distinte. Se entrambe contengono classi con lo stesso namespace PSR-4 e
lo stesso nome, autoloader e PHPStan ne risolvono **una sola**. L'altra non
viene mai analizzata.

Prova raccolta il 2026-08-06 in `Modules/Cms/database/`:

- `Factories/` e `factories/` con 8 classi omonime
- 6 coppie su 8 con contenuto **divergente**
- nella copia non analizzata sopravviveva `$faker->boolean(80)`: variabile
  non definita, errore fatale a runtime: con PHPStan a zero errori

Il caso Cms e' stato consolidato durante quella sessione. Ne resta uno:

```
laravel/Modules/Media/tests/Feature
laravel/Modules/Media/tests/feature
```

## Acceptance Criteria

### Parte 1: il guard

- [ ] Esiste `bashscripts/tools/check-case-variant-dirs.sh`
- [ ] Cerca sotto `laravel/Modules` e `laravel/Themes` le directory sorelle
      (stesso genitore) i cui nomi coincidono a meno del case
- [ ] Esce con codice diverso da zero elencando **ogni** coppia trovata, con
      path completo di entrambe
- [ ] Esclude `vendor`, `node_modules`, `.git`
- [ ] Segue le convenzioni degli altri guard in `bashscripts/tools/`
      (`set -uo pipefail`, `cd` relativo a `BASH_SOURCE`, commento iniziale con
      motivazione e riferimento alla regola canonica)
- [ ] E' invocato dal workflow della Story 16.1

### Parte 2: la bonifica

- [ ] `Modules/Media/tests/feature` e `Modules/Media/tests/Feature` sono
      consolidate in una sola directory
- [ ] Il consolidamento **confronta file per file prima di unire**: le coppie
      omonime possono essere divergenti, non si assume che una sia copia
      dell'altra
- [ ] `./vendor/bin/phpstan analyse` resta `[OK] No errors`
- [ ] Il numero di file analizzati **non cala oltre i file effettivamente
      rimossi**: il conteggio va annotato prima e dopo

## Il controllo che conta davvero

Il conteggio dei file analizzati e' l'unico segnale che distingue
"analisi pulita" da "analisi muta". Un calo inatteso dopo il consolidamento
significa che si e' rimosso codice ancora referenziato, non che si e' pulito.

```bash
cd laravel && ./vendor/bin/phpstan analyse 2>&1 | grep -E '[0-9]+/[0-9]+'
```

Riferimento: 8037 file al 2026-08-06.

## Direzione del consolidamento

PSR-4 e la convenzione Laravel per le directory dei test vogliono
`tests/Feature` (PascalCase). La directory da eliminare e' quindi la
lowercase: **dopo** aver verificato che ogni suo file sia gia' presente e
identico in `Feature/`, o averlo spostato se manca o diverge.

Nota: `Modules/Media/tests/feature/MediaBusinessLogicTest.php` e' stato
modificato il 2026-08-06 (sostituzione dei cast `(int)` con
`SafeIntCastAction::cast()`). Se `Feature/` contiene un omonimo, e' quasi
certo che sia la versione **vecchia**: il confronto va fatto sul contenuto,
non sulla data.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-162: Guard sulle directory case-variant e bonifica Media/tests" --body-file 16-2-case-variant-dirs-guard.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-162: Guard sulle directory case-variant e bonifica Media/tests" -f body="vedi la story"
```


<a id="16-4-media-case-variant-consolidation-0a66e30fc8"></a>

## STORY-164: Consolidamento delle coppie case-variant nel modulo Media

Fonte `stories/16-4-media-case-variant-consolidation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 4 media case variant consolidation"
issues: []
discussions: []
id: story-164-media-case-variant-consolidation
slug: story-164-media-case-variant-consolidation
title: "STORY-164: Consolidamento delle coppie case-variant nel modulo Media"
description: "Tre coppie di directory case-variant in Media producono due test con lo stesso FQCN di cui uno solo viene eseguito, e due generatori di conversione duplicati. Consolidare confrontando il contenuto, non le date."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: 16
epic_title: "PHPStan: da stato pulito a gate durevole"
blocks: [16.2]
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, psr4, no-case-variations, media, pest]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/stories/16-2-case-variant-dirs-guard.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
~~~

</details>

# STORY-164: Consolidamento delle coppie case-variant in Media

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16
Blocca: 16.2 (il guard non puo' entrare finche' Media e' rosso)

## Story

As a **sviluppatore che esegue la suite Media**,
I want **una sola directory per ogni nome**,
so that **il test che leggo sia quello che gira davvero**.

## Il danno, misurato

```bash
ls -la laravel/Modules/Media/tests/feature laravel/Modules/Media/tests/Feature
```

| Coppia | Contenuto | Esito |
|--------|-----------|-------|
| `tests/feature` + `tests/Feature` | `MediaBusinessLogicTest.php`: 16504 vs 16510 byte | **divergenti** |
| `tests/filament` + `tests/Filament` | `resources/` vs `Resources/` (a loro volta case-variant) | da ispezionare |
| `app/conversions` + `app/Conversions` | `imagegenerators`/`videogenerators` vs `ImageGenerators`; `PowerPoint.php`, `Webm.php` | **divergenti** |

## Perche' non basta cancellarne una

I due `MediaBusinessLogicTest.php` **non sono lo stesso test in due copie**:

| | `tests/feature/` | `tests/Feature/` |
|---|---|---|
| Framework asserzioni | `expect()` di Pest | `PHPUnit\Framework\Assert` |
| Cast dei valori | `SafeIntCastAction::cast()` | helper locale `mediaIntegerish()` |

Sono **due test diversi con lo stesso nome pienamente qualificato**
(`Modules\Media\Tests\Feature\MediaBusinessLogicTest`). PHPStan li analizza
entrambi e resta verde. L'autoloader ne carica uno solo: l'altro non e' mai
stato eseguito, quindi non c'e' alcuna garanzia che passi.

Scegliere per data e' l'errore da non fare. La copia in `tests/feature/` e'
piu' recente (2026-08-06 21:39) perche' e' stata modificata durante la
sessione di fix PHPStan: non perche' sia la versione buona.

## Acceptance Criteria

- [ ] Per ognuna delle tre coppie resta **una sola** directory, con nome
      PascalCase (`Feature`, `Filament`, `Conversions`) secondo PSR-4 e la
      convenzione Laravel
- [ ] Il contenuto conservato e' scelto **leggendo i due file**, non per data
      ne' per dimensione, e la scelta e' motivata in una riga nel commit
- [ ] Se i due test coprono casi diversi, i casi mancanti sono **portati** nel
      file conservato invece che persi
- [ ] Il test conservato **viene eseguito e passa**:
      `cd laravel && ./vendor/bin/pest --filter=MediaBusinessLogic`
- [ ] `./vendor/bin/phpstan analyse` resta a 0 errori
- [ ] Il conteggio dei file analizzati cala **esattamente** del numero di file
      rimossi, non di piu'
- [ ] `tests/filament/resources` + `tests/Filament/Resources` sono risolte
      anche al livello annidato

## Il controllo che conta

Il test conservato non e' mai stato eseguito nella sua variante non caricata.
Il criterio "PHPStan resta verde" **non e' sufficiente**: PHPStan era verde
anche prima, con entrambe le copie. L'unica prova che il consolidamento non ha
rotto niente e' eseguire Pest.

Vincolo di progetto sui test: mai `RefreshDatabase`, mai `migrate:fresh`,
isolamento con `DatabaseTransactions` sulle repliche MySQL `*_test`. Vedi
`docs/wiki/rules/data-sacred-no-destructive-db.md`.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-164: Consolidamento delle coppie case-variant nel modulo Media" --body-file 16-4-media-case-variant-consolidation.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-164: Consolidamento delle coppie case-variant nel modulo Media" -f body="vedi la story"
```


<a id="16-5-spatie-medialibrary-story-ee4f02c509"></a>

## Install and integrate spatie/laravel-medialibrary

Fonte `stories/16.5.spatie-medialibrary.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "16.5.spatie medialibrary.story"
issues: []
discussions: []
slug: spatie-medialibrary-install
epic: 5
story: 16.5
title: Install and integrate spatie/laravel-medialibrary
owner_module: Media
owner_theme: null
status: READY_FOR_DEV
priority: HIGH
created_at: 2026-09-06T00:00:00Z
~~~

</details>

# Story 16.5: Install and integrate spatie/laravel-medialibrary

## GitHub (tracciamento)

| Risorsa | URL | Stato |
|---------|-----|-------|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/56 | OPEN |

## Context

**Problem**: Media modulo manca core dependency `spatie/laravel-medialibrary`.

**Symptoms**:
- No polymorphic media collections support
- No automatic image conversions (WebP, AVIF, thumbnails)
- No CDN integration built-in
- FFmpeg pipeline (pbmedia/laravel-ffmpeg) works standalone, but no unified media abstraction

**Why matters**: Media modulo should be the canonical media layer for Laraxot ecosystem. Without medialibrary, every consuming module reinvents collections/conversions/CDN handling independently.

## Deliverables

### 1. Add spatie/laravel-medialibrary to composer.json
- Package version: `^11.0` (current stable, Filament 5 compatible)
- Installation: `cd laravel && composer require spatie/laravel-medialibrary`
- Commit: "Add spatie/laravel-medialibrary as core Media dependency"

### 2. Create ServiceProvider integration
File: `laravel/Modules/Media/app/Providers/MediaServiceProvider.php`

Requirements:
- Publish medialibrary config: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="config"`
- Register Filament form component for media input (see below)
- Declare medialibrary database migration as publishable
- Document in module's ServiceProvider how consuming modules register media models

### 3. Create Filament media form component
File: `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php`

Usage in consuming modules:
```php
use Modules\Media\Filament\Forms\Components\MediaInput;

MediaInput::make('media')
    ->label('Upload Media')
    ->collection('default')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'video/mp4'])
```

Requirements:
- Extend `XotBaseField` (for native Filament integration)
- Support single/multiple file collections
- Support file type restrictions
- Support lazy loading via `spatie/laravel-medialibrary` lazy collection

### 4. Update docs/RECOMMENDED_PACKAGES.md
File: `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md`

Content per package:

**spatie/laravel-medialibrary**
- What: Polymorphic media collections, automatic conversions, CDN abstraction
- Why for Media: Canonical abstraction for all media operations (images, videos, documents)
- Pros: +Conversions (WebP/AVIF), +Polymorphic support, +Lazy loading, +CDN agnostic
- Cons: −New dependency, −Database migration required
- Installation: `composer require spatie/laravel-medialibrary:^11.0`
- Example usage:
  ```php
  // In model
  use Spatie\MediaLibrary\HasMedia;
  use Spatie\MediaLibrary\InteractsWithMedia;

  class Product extends BaseModel implements HasMedia {
      use InteractsWithMedia;
  }

  // Register collection with conversions
  $product->registerMediaCollections();
  $product->registerMediaConversions();

  // Attach media
  $product->addMedia($file)->toMediaCollection('images');

  // Get conversions
  $product->getMedia('images')->first()->getUrl('thumb');
  ```

**pbmedia/laravel-ffmpeg** (already present)
- Keep as-is for FFmpeg operations
- Medialibrary + FFmpeg integration: Chain FFmpeg processing in medialibrary conversions

**intervention/image** (already present)
- Keep as-is for image manipulation
- Medialibrary uses intervention/image internally for thumbnails

## Acceptance Criteria

- [ ] `composer.json` requires `spatie/laravel-medialibrary:^11.0`
- [ ] ServiceProvider published and functional
- [ ] MediaInput Filament component exists + tested
- [ ] docs/RECOMMENDED_PACKAGES.md written with usage examples
- [ ] PHPStan L10: 0 new errors (verify with `vendor/bin/phpstan analyse Modules/Media --memory-limit=-1`)
- [ ] Pest: new MediaInput integration test passes
- [ ] coverage.md updated: "2026-09-06: Medialibrary integration verified"

## Related Files

- `laravel/Modules/Media/composer.json`: add dependency
- `laravel/Modules/Media/app/Providers/MediaServiceProvider.php`: wire integration
- `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php`: new component
- `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md`: usage guide
- `laravel/Modules/Media/docs/philosophy.md`: update Architecture section

## Notes

**Dependency dedup note**: Xot/composer.json already requires `spatie/laravel-medialibrary:^11.0` (dependency chain through Filament). Verify no version conflict after install.

**Database migration**: Run `php artisan migrate` to create medialibrary tables. Migration published via ServiceProvider.

## Blockers

None: straightforward integration, no architectural conflicts.

---

*Story created: 2026-09-06 via bmad create-story workflow*


<a id="5-3-git-lfs-backfill-story-0ba356ec35"></a>

## Git LFS: backfill 11 missing image objects

Fonte `stories/5.3.git-lfs-backfill.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.3.git lfs backfill.story"
issues: []
discussions: []
id: '5.3'
epic: 5
story: '3'
title: 'Git LFS: backfill 11 missing image objects'
slug: git-lfs-backfill
status: backlog
scope: module:Media
epic_title: 5: Code Quality & Infrastructure
~~~

</details>

---
# 5.3: Git LFS: backfill 11 missing image objects

**Story ID:** 5.3
**Epic:** 5: Code Quality & Infrastructure
**Slug:** git-lfs-backfill
**Status:** backlog

## Story

As the DevOps owner accountable for image assets not 404ing in PDF exports and the admin UI,
I want every tracked image object audited and, where broken, repaired back to real committed binary content,
so that NFR-OP-002's underlying integrity goal: no missing/unrecoverable image objects: is met using the project's current, actually-enforced no-Git-LFS mechanism instead of a contradicted, no-longer-applicable LFS backfill.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. All image binaries implicated by NFR-OP-002's "11 total tracked" image objects are located and audited: each is confirmed to be real git blob content, not LFS pointer text and not a hybrid pointer+payload blob. [Source: prd.md#NFR-OP-002: "Backfill: recover/re-upload 4 missing image objects (11 total tracked)"; Source: docs/wiki/rules/no-git-lfs.md: "Blob ibrido: puntatore e contenuto nello stesso file... Non e' ne' un puntatore valido ne' un [valid file]"]
2. Any image found to be a pure LFS pointer (first committed line matching `version https://git-lfs.github.com/spec/v1`) or a hybrid pointer+payload blob is repaired by replacing it with the real binary content: recovered from `.git/lfs/objects/` cache, a historical commit with real content, or re-upload from the original source: and recommitted as a normal git blob. [Source: docs/wiki/rules/no-git-lfs.md: "In un conflitto tra un lato puntatore LFS e un lato con contenuto reale: tenere sempre il contenuto reale, mai il puntatore"; "La riparazione e' riscrivere il file col solo payload e committarlo"]
3. After repair, `bash bashscripts/tools/check-no-git-lfs.sh` exits `0` for the whole monorepo, confirming zero committed LFS pointer text, zero active `filter=lfs` directives, and zero local LFS config/hooks remain anywhere the check scans. [Source: bashscripts/tools/check-no-git-lfs.sh: "Uscita: 0 pulito, 1 tracce di lfs trovate."]
4. A written audit report enumerates each tracked image object named or implied by NFR-OP-002, its repair status (already-clean / repaired / not-found-needs-re-upload), and the recovery method used. [Inference: "backfill" implies an accounted-for list of the specific objects touched, not just a pass/fail signal]
5. No `.gitattributes` file anywhere in the monorepo gains a `filter=lfs`, `diff=lfs`, or `merge=lfs` directive as part of this repair: every affected image remains (or becomes) a normal `binary !filter` git blob per the project's current no-LFS policy. [Source: docs/wiki/rules/no-git-lfs.md: "Git LFS non si usa in questo progetto... Vietato: aggiungere filter=lfs diff=lfs merge=lfs in un qualsiasi .gitattributes"]

## Tasks / Subtasks

- [ ] Enumerate the tracked image objects referenced by NFR-OP-002 (search Media module and other module image paths for pointer-signature or unexpectedly small/large binaries) (AC: #1, #4)
- [ ] For each candidate, inspect the first committed line for the LFS pointer signature, and check for the hybrid pointer+payload pattern (committed size = payload + pointer header) described in `no-git-lfs.md` (AC: #1)
- [ ] Repair each broken file found: source real content from `.git/lfs/objects/<oid[0:2]>/<oid[2:2]>/<oid>`, a historical commit with real content, or re-upload; recommit as a plain blob (AC: #2)
- [ ] Run `bash bashscripts/tools/check-no-git-lfs.sh` and confirm exit code `0` (AC: #3)
- [ ] Write the audit report listing every object, its status, and its recovery method (AC: #4)
- [ ] Confirm `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns nothing new introduced by this story (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST: Git LFS Validation / Backfill: recover/re-upload 4 missing image objects (11 total tracked) / CI gate: `git lfs ls-files` verifies all pointers have remote objects / Quota: 2TB LFS quota (current 1TB insufficient for 5-year growth) / Recovery: document LFS restore procedure; test quarterly." [Source: prd.md#NFR-OP-002]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002": "Decision: ...Add... CI validation for Git LFS pointers..." [Source: architecture.md#adr-010]
- **CONFLICT CALLOUT (read before implementing):** `NFR-OP-002` and `ADR-010` describe an active Git-LFS-based strategy: tracking images in LFS, backfilling missing LFS objects, and gating CI on `git lfs ls-files`. The project's current, dated-later, actually-enforced policy is the **opposite**: "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi." Rationale recorded in the same doc: "Gli asset del progetto sono piccoli (~10 MB totali): LFS non porta beneficio," and LFS "ha prodotto ripetutamente pointer orfani" causing broken images/SVGs and rejected pushes (`GH008: unknown Git LFS objects`) in the multi-org (`laraxot`/`provtv`) workflow. [Source: docs/wiki/rules/no-git-lfs.md] This story satisfies NFR-OP-002's underlying business intent: no missing/broken image objects: via the currently-enforced mechanism (real git blobs, `binary !filter`), not by re-introducing Git LFS. Treat `no-git-lfs.md` as authoritative over `NFR-OP-002`'s literal LFS-specific wording for *how* integrity is achieved; NFR-OP-002 still governs *what* must be true (no missing image objects).
- **PRD figure precision note:** the PRD's own NFR-OP-002 text says "recover/re-upload **4** missing image objects (**11** total tracked)": the epics.md story title's "backfill 11 missing image objects" overstates the missing count; only 4 of the 11 tracked objects are stated as missing. AC #1 and #4 therefore scope the *audit* to all 11 tracked objects but expect repair action on however many are actually found broken (up to 4 per the PRD figure, though the live count may differ by the time this story runs). [Source: prd.md#NFR-OP-002: "recover/re-upload 4 missing image objects (11 total tracked)"]
- **Recovery mechanics (verbatim):** "Se entrambi i lati sono puntatori, recuperare dall'oggetto in cache locale: `oid=$(sed -n 's|^oid sha256:||p' path/to/file.svg | head -1); cp \".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid\" path/to/file.svg`." Hybrid-blob detection: "il blob committato pesa esattamente il payload piu' l'intestazione (2861 contro 2732 byte)... La riparazione e' riscrivere il file col solo payload." [Source: docs/wiki/rules/no-git-lfs.md]
- **Verification tool already exists:** `bashscripts/tools/check-no-git-lfs.sh`: "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." This story does not need to write a new checker; it repairs data and confirms the existing one still passes. [Source: bashscripts/tools/check-no-git-lfs.sh]
- [Inference] The exact filenames/paths of the 11 tracked image objects are not named in any source document (PRD, architecture, or Media module docs: a targeted search of `laravel/Modules/Media/docs/module.md` found no enumeration). Task #1 (enumeration) is therefore a discovery step, not a lookup, and the Owned File/Module Scope below cannot name the specific image paths in advance.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** this is a one-time data-repair/audit operation, not application logic: verification is via the existing shell checker (`check-no-git-lfs.sh`) plus manual/scripted content inspection (pointer-signature grep, byte-size hybrid check), not new Pest unit tests. A lightweight regression assertion (shell or Pest) confirming zero pointer-signature matches remain is reasonable to leave behind, but is not the primary verification mechanism.
- **Fixtures:** none beyond the repository's own git history and the `.git/lfs/objects/` cache (if not yet purged) as a recovery source.
- **Scenarios to prove each AC:**
  - AC #1: run a pointer-signature grep (`git grep -l "version https://git-lfs.github.com/spec" HEAD`) across all module/theme image paths; confirm the enumerated 11 objects are all accounted for as clean or flagged.
  - AC #2: for each repaired file, confirm its post-repair `sha256sum` matches a known-good source (cache object OID, or a historical commit's real-content blob).
  - AC #3: run `bash bashscripts/tools/check-no-git-lfs.sh`; confirm exit code `0` and "OK: nessuna traccia di git-lfs nel progetto." output.
  - AC #4: confirm the audit report lists all 11 objects with a status and recovery method for each.
  - AC #5: `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns empty (only the prototype's forbidding comment line may mention the string, and that's excluded by the grep).
- **Edge cases:** an image whose real content cannot be recovered from any source (LFS cache already purged, no clean historical commit, original source unavailable): must be flagged "not-found-needs-re-upload" in the report rather than silently left broken; an image clean in the current working tree but still broken in an older reachable commit/tag (repair should not stop at HEAD if other refs matter); a file that is byte-identical to a pointer's expected hybrid size by coincidence but is actually a legitimately small real image (avoid false-positive "repair" of a genuinely clean file).

## Dependency Maps

- Blocked by: none.
- Blocks: none hard: story 5.4 (LFS validation in CI) adds a CI gate that is more meaningful once this story's repair work has landed, but 5.4's gate itself does not require 5.3 to be complete first (the gate would simply also catch any objects 5.3 has not yet fixed).
- External: `.git/lfs/objects/` local cache (if still present on the machine that performs the repair) and/or access to the original image sources for any object that cannot be recovered from git history.

## Owned File/Module Scope

- `laravel/Modules/Media/docs/git-lfs-image-backfill-audit.md`: new audit report file
- The specific image binary files found broken (paths to be determined by the Task #1 enumeration: cannot be named in advance since no source document lists the 11 tracked objects by path): content-only repairs (recommit real binary), no filename/location changes. [Inference: exact file list is a discovery output, not a pre-known scope]
- Explicitly excluded: any `.gitattributes` file (this story repairs content, not tracking rules: see AC #5), `.github/workflows/**` (owned by 5.4), `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).

## Learnings from Previous Stories

(none: no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty: to be completed by the external dev tool)_


<a id="5-4-lfs-ci-validation-story-12e1f4a9b5"></a>

## LFS validation in CI

Fonte `stories/5.4.lfs-ci-validation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.4.lfs ci validation.story"
issues: []
discussions: []
id: '5.4'
epic: 5
story: '4'
title: LFS validation in CI
slug: lfs-ci-validation
status: backlog
scope: module:Media
epic_title: 5: Code Quality & Infrastructure
~~~

</details>

---
# 5.4: LFS validation in CI

**Story ID:** 5.4
**Epic:** 5: Code Quality & Infrastructure
**Slug:** lfs-ci-validation
**Status:** backlog

## Story

As the tech lead accountable for the project's no-Git-LFS policy actually holding on `dev`,
I want a dedicated CI job that runs the existing `check-no-git-lfs.sh` verification on every push and pull request,
so that a reintroduced LFS pointer, hybrid blob, or `filter=lfs` directive is caught and blocked before merge instead of relying on manual review.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A new workflow file `.github/workflows/no-git-lfs.yml` runs `bash bashscripts/tools/check-no-git-lfs.sh` on every push and pull request targeting `dev`. [Source: bashscripts/tools/check-no-git-lfs.sh: existing, working checker; Source: docs/wiki/rules/no-git-lfs.md: describes this check as the project's LFS-absence verification mechanism]
2. The workflow job fails (the GitHub Actions job goes red, no trailing `|| true`) when the script detects any of its four violation classes: an active `filter=lfs`/`diff=lfs`/`merge=lfs` directive in any `.gitattributes`, a committed file starting with the LFS pointer signature, a local `filter.lfs.*` git config section, or an LFS-related git hook. [Source: bashscripts/tools/check-no-git-lfs.sh]
3. This story does not modify `.github/workflows/ci.yml` or `.github/workflows/quality.yml`: it creates only the new, separate `no-git-lfs.yml` file. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md: Owned Scope: "SHARED boundary with 5.4: 5.6 owns `ci.yml`; 5.4 owns a new, separate `.github/workflows/no-git-lfs.yml` file"]
4. The required-status-check name for this new job (e.g. `no-git-lfs`) is documented in this story's Dev Notes handoff for whoever configures branch protection on `dev`. [Inference: same pattern as 5.6 AC #3, since a CI job only blocks merge once branch protection names it as required]
5. The workflow itself never installs, configures, or invokes Git LFS (no `git lfs install`, no `actions/checkout` with `lfs: true`): it only validates LFS's continued absence. [Source: docs/wiki/rules/no-git-lfs.md: "Git LFS non si usa in questo progetto"]

## Tasks / Subtasks

- [ ] Create `.github/workflows/no-git-lfs.yml` with a checkout step and a run step invoking `bash bashscripts/tools/check-no-git-lfs.sh`, triggered on `push` and `pull_request` to `dev` (AC: #1)
- [ ] Confirm the run step has no trailing `|| true` so the script's exit code propagates to the job result (AC: #2)
- [ ] Confirm no lines in `.github/workflows/ci.yml` or `.github/workflows/quality.yml` are touched by this story's diff (AC: #3)
- [ ] Document the required-status-check name (`no-git-lfs`) in this story's Dev Notes handoff (AC: #4)
- [ ] Review the new workflow YAML and confirm it contains no `git lfs install` step and no `lfs: true` checkout option (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST: Git LFS Validation ... CI gate: `git lfs ls-files` verifies all pointers have remote objects." [Source: prd.md#NFR-OP-002]
- **CONFLICT CALLOUT (read before implementing): same conflict already flagged in story 5.3:** the PRD's literal CI-gate wording (`git lfs ls-files`) presumes Git LFS is actively used and its CLI is installed in the CI runner. The project's current, actually-enforced policy is the opposite: Git LFS is forbidden monorepo-wide. [Source: docs/wiki/rules/no-git-lfs.md: "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi."] Running `git lfs ls-files` in CI would require installing the LFS CLI, which itself would contradict the no-LFS policy and risk reintroducing the "pointer orfani" failure mode the policy exists to prevent. This story therefore implements NFR-OP-002's CI-gate *intent*: catch broken/missing LFS-related artifacts before merge: using the project's actual enforcement mechanism (`check-no-git-lfs.sh`), not the PRD's literal `git lfs ls-files` command.
- **Existing script being wired in (verbatim description):** "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." Four checks: no active `filter=lfs` in any `.gitattributes` (excluding rule-doc comment lines), no committed file whose first line is the LFS pointer signature `version https://git-lfs.github.com/spec/v1`, no local `filter.lfs.*` git config section in any nested repo, no LFS-related hooks (`pre-push`, `post-checkout`, `post-commit`, `post-merge`) installed. [Source: bashscripts/tools/check-no-git-lfs.sh]
- **Wiki doc's CI claim was aspirational, not real, prior to this story:** `docs/wiki/rules/no-git-lfs.md` describes this verification as something that also runs in CI, implying a workflow of this kind should exist. A repo-wide glob of `.github/workflows/*.yml` (28 files) prior to this story confirmed no `no-git-lfs.yml` file existed: the doc's description was ahead of the actual repository state. This story is what makes the doc's own description true. [Source: docs/wiki/rules/no-git-lfs.md; Inference from absence confirmed via a full `.github/workflows/*.yml` glob]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002": "Decision: ...Add... CI validation for Git LFS pointers...": same ADR cited by story 5.3; this story is the CI-side half of that decision, 5.3 is the data-repair half. [Source: architecture.md#adr-010]
- **Shared-boundary confirmation:** story 5.6 (`ci.yml`) has already reserved `no-git-lfs.yml` as a distinct file this story owns, avoiding a merge conflict between the two CI-facing stories. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md]
- [Inference] This story does not need to install the Git LFS CLI on the CI runner, since `check-no-git-lfs.sh` only inspects committed file content, `.gitattributes`, local git config, and hooks: none of which require the `git-lfs` binary to be present.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** CI workflow verification: this is a YAML/workflow change, not application code; verification is via observed GitHub Actions run outcomes, consistent with how 5.6 verifies its own workflow edits.
- **Fixtures:** none new: the script under test already exists and is exercised directly.
- **Scenarios to prove each AC:**
  - AC #1: push a branch that only adds `.github/workflows/no-git-lfs.yml`; confirm the job runs automatically on that push and on a subsequent pull request.
  - AC #2: on a throwaway scratch branch, commit a file whose first line is the literal LFS pointer signature text in a path outside any real module (e.g. a temp fixture file removed before merge); confirm the job fails; remove it and confirm the job passes.
  - AC #3: `git diff --stat` against `dev` for the story's branch shows only `.github/workflows/no-git-lfs.yml` added: `ci.yml` and `quality.yml` are byte-identical to before.
  - AC #4: confirm the Dev Notes/handoff text naming `no-git-lfs` as the required check is present and legible for whoever configures branch protection.
  - AC #5: manual review of the new YAML confirms no `git lfs install` or `lfs: true` checkout option appears anywhere in the file.
- **Edge cases:** a legitimate documentation file (like `no-git-lfs.md` itself) that mentions `filter=lfs` in prose as a *forbidden example* rather than an active directive: the underlying script already excludes rule-doc comment lines from its `.gitattributes` check, so this workflow should not need extra handling, but the dev agent should confirm that exclusion still holds when run inside the CI runner's checkout (not just locally); a fork-based pull request where checkout behavior or permissions differ from a same-repo push; the workflow running against a fresh, shallow CI clone rather than a full local working tree with `.git/lfs/objects/` cache: the script's checks (pointer signature, `.gitattributes`, git config, hooks) are all content/config checks that work identically on a shallow clone, so this should not be a blocker, but is worth a first-run sanity check.

## Dependency Maps

- Blocked by: none: `check-no-git-lfs.sh` already exists and works standalone; this story only wires it into a new CI workflow.
- Blocks: none within Epic 5.
- Complements (non-blocking): story 5.3 (image-asset integrity audit and repair): this gate benefits from 5.3 landing first, since the repository will already be clean by the time the gate is enforced, but this story does not strictly require 5.3 to land first; if violations still exist when this gate is added, the job will simply fail until 5.3's repairs land.
- External: GitHub Actions (existing), repository branch-protection settings (may require GitHub admin access outside the dev agent's tooling, same caveat as 5.6 AC #3).

## Owned File/Module Scope

- `.github/workflows/no-git-lfs.yml`: new file only.
- No edits to `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).
- Explicitly excluded: `.github/workflows/ci.yml` and `.github/workflows/quality.yml` (owned by 5.6, out of scope per the SHARED-boundary note), any `laravel/Modules/**` application code, any `.gitattributes` file.

## Learnings from Previous Stories

(none: no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty: to be completed by the external dev tool)_
