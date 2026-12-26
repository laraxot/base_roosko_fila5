---
title: "Cms · Conoscenza"
type: reference
qmd: "Cms Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PHILOSOPHY](#philosophy-0ecf9cd08d) · `PHILOSOPHY.md`
- [namespaces](#namespaces-964aff13bc) · `best-practices/conventions/namespaces.md`
- [path naming](#path-naming-f2d5e243e4) · `best-practices/conventions/path-naming.md`
- [namespace conventions](#namespace-conventions-fd9226d9d2) · `best-practices/namespace-conventions.md`
- [page rendering](#page-rendering-361188c973) · `best-practices/page-rendering.md`
- [best practices](#best-practices-85c42c903f) · `best-practices.md`
- [Decision Log — Cms Homepage Audit](#decision-log-bb8b5a454e) · `decision-log.md`
- [folio volt best practices](#folio-volt-best-practices-c484da2994) · `folio-volt-best-practices.md`
- [glossary](#glossary-69341bc40c) · `glossary.md`
- [guida implementation ux](#guida-implementation-ux-b99034ced8) · `guida-implementation-ux.md`
- [guida implementazione ux](#guida-implementazione-ux-562194b241) · `guida-implementazione-ux.md`
- [guida implementazione ux](#guida-implementazione-ux-562133745e) · `guida_implementazione_ux.md`
- [laravel localization guide](#laravel-localization-guide-b482214d71) · `laravel-localization-guide.md`
- [module guidelines](#module-guidelines-55018405ef) · `module-guidelines.md`
- [module guidelines](#module-guidelines-0cdbe3ac06) · `module_guidelines.md`
- [modules integration reference](#modules-integration-reference-d3e4311202) · `modules-integration-reference.md`
- [Cms philosophy, religion e zen](#philosophy-religion-cbc0b11f52) · `philosophy-religion.md`
- [Cms philosophy](#philosophy-7b0270b522) · `philosophy.md`
- [guidelines](#guidelines-ff5806c39c) · `responsive/guidelines.md`
- [concept](#concept-edb7cbf03a) · `wiki/_templates/concept.md`
- [entity](#entity-922e32c903) · `wiki/_templates/entity.md`
- [source](#source-5f481e8442) · `wiki/_templates/source.md`
- [Memories Index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [README](#readme-33175a5247) · `wiki/readme.md`
- [resource table columns](#resource-table-columns-05dd232eca) · `wiki/resource-table-columns.md`
- [Rules Index](#index-fb08723a83) · `wiki/rules/index.md`
- [schema](#schema-ea76a1bc83) · `wiki/schema.md`
- [Cms — scopo (wiki)](#scopo-48181c2483) · `wiki/scopo.md`
- [Topic footer-ui](#footer-ui-7141051429) · `wiki/topics/footer-ui.md`

<a id="philosophy-0ecf9cd08d"></a>

## PHILOSOPHY

Fonte `PHILOSOPHY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHILOSOPHY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
~~~

</details>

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

### 3. Blocks
- Atomic rendering units with type + data + view mapping
- Each block instance: `{type, data, view, slug?, side?, active?}`
- Data is heterogeneous JSON, validated only at render time
- Views are Blade or Volt components (auto-detection of Livewire reactivity)
- Single responsibility: render one piece of UI given structured input

**Why this matters**: The trinity ensures flexibility without collapse. Pages set structure, Sections enable reuse, Blocks enable composition. Each layer is independent—missing a section doesn't break the page; swapping a block type doesn't require migration.

---

title: "PHILOSOPHY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
## Filosofia: Headless CMS Principles

### Content and Presentation are Divorced

The CMS owns **data structure and semantics**. The Theme owns **layout, CSS, and JavaScript**.

```
┌─────────────────────────────────────────┐
│ CMS (Cms Module)                        │
│ ├─ JSON schema (blocks, fields, zones)  │
│ ├─ Translation layers                   │
│ ├─ Database models (Page, Section)      │
│ └─ Admin UI (Filament)                  │
└──────────────────┬──────────────────────┘
                   │ JSON payload
                   ▼
┌─────────────────────────────────────────┐
│ Theme (e.g., Themes/Sixteen)            │
│ ├─ Blade/Volt components for blocks     │
│ ├─ Tailwind CSS for styling             │
│ ├─ Alpine/Livewire for interactivity    │
│ └─ Responsive grid, typography, UX      │
└─────────────────────────────────────────┘
```

This split means:
- Swap themes without touching content.
- Swap block implementations without migrating data.
- Multiple tenants, one CMS model.

### Block-Based Composition

Every page is an **array of blocks**, not a monolithic template.

Each block is a **form-like data object** describing: *what* it displays and *how* to fetch it.

```json
{
  "type": "hero",
  "data": {
    "heading": "Benvenuti a FixCity",
    "subheading": "Segnalate i problemi, risolvete la città",
    "image": "hero.jpg",
    "cta": { "text": "Inizia", "url": "/report" }
  },
  "view": "pub_theme::components.blocks.hero",
  "active": true
}
```

No Blade hardcoding. No controller logic polluting content. Data in, HTML out.

### Dynamic Query Resolution

Blocks can fetch **live data** at render time via a `query` key:

```json
{
  "type": "recent_events",
  "data": {
    "query": {
      "model": "Modules\\Meetup\\Models\\Event",
      "method": "published",
      "limit": 5
    }
  },
  "view": "pub_theme::components.blocks.event_list"
}
```

The `GetBlockQueryAction` executes the query and merges results into `data`. This keeps content static while binding to live database content. **Static structure, dynamic payload.**

### Translation and Localization

Pages, Sections, and PageContent use **Spatie Translatable** pattern:

- Fields marked `translatable = ['title', 'blocks', ...]` store JSON-per-locale.
- Reads auto-detect active locale via `XotData::primary_lang`.
- Blade rendering: `{{ $page->getTranslation('blocks', 'it') }}` or implicit via `getBlocks()`.
- Admin edits multi-language in a single Filament tab.

**Single source of truth per locale**, no duplication logic.

---

## Politica: Publishing, Drafting, Versioning

### Current State

**No native draft/published distinction exists yet.** All records in the database are treated as live.

- Soft deletes (`deleted_at`) provide removal history.
- `created_by`, `updated_by`, `deleted_by` track audit trail.
- Middleware can gate pages: `middleware: ['auth', 'verified']` stored in JSON.

### Future Road

1. **Draft/Published States**: Add `status` column (draft, published, archived) and filter on render.
2. **Versioning**: Store version snapshots in JSON history or separate `PageVersion` table.
3. **Scheduled Publishing**: Add `published_at` datetime for future releases.
4. **Rollback**: Version history enables revert to prior state.

For now, **assume all database records are live**. Use Filament policies to control who edits.

---

## Scopo: FixCity Content Governance

The Cms module enables **content-driven governance** for the FixCity platform, specifically for civic pages (Design Comuni parity).

**What it solves:**
- Avoid hardcoding 50+ municipal pages in Blade files.
- Allow non-developers to edit page content via Filament without touching code.
- Separate Design Comuni CSS/layout (Theme) from content structure (CMS).
- Route homepage, FAQs, and service pages without static controller code.

**What it doesn't do:**
- Provide a WYSIWYG page builder UI (admin uses structured Filament forms).
- Support media library management (relies on Theme for image paths).
- Handle comments or user-generated content (out of scope).

---

## Zen: The Essence of Content Freedom

**Zen is simplicity married to power.**

The CMS achieves zen through:

1. **Single Source of Truth**: JSON (local dev) or database (production). No dual-sync nightmare.
2. **Composability Without Constraint**: Blocks are just objects. No widget registry, no schema validation at DB layer. Freedom to experiment.
3. **Separation of Concerns**: CMS owns structure; Theme owns beauty. Neither bleeds into the other.
4. **Reversibility**: JSON-stored blocks can be read, modified, or regenerated by migrations or actions without losing intent.
5. **Clarity**: A page is literally just a list of blocks and some metadata. No magic, no hidden nesting.

The zen breaks when:
- Blocks are tightly coupled to views (type string + view reference = fragile).
- Middleware complexity grows without per-block guards.
- Query resolution is misused for business logic instead of data fetching.

---

## Librerie Da Installare

### Already Included

- **Spatie Translatable**: I18n for model fields.
- **Spatie Data**: Type-safe DTOs (`BlockData`, `ResolvePageData`).
- **Spatie QueueableAction**: Long-running operations (not yet used heavily; ready for future import of large datasets).
- **Sushi**: In-memory models from closures (used for virtual `Conf` model).
- **Filament**: Admin panel for Cms resource management.

### Recommended for Future Enhancement

1. **Spatie Ignition / Filament Debugbar**
   - Enhanced debug views in Filament.
   - Helps diagnose block resolution failures.

2. **Laravel Scout + Meilisearch / Algolia**
   - Full-text search across pages and sections.
   - Critical for municipal site search (e.g., finding service pages by keyword).

3. **Spatie Sluggable**
   - Auto-generate slug from title (currently manual).
   - Prevents slug collisions.

4. **Spatie MediaLibrary** (Optional)
   - Attach images/documents to Pages and Blocks.
   - Handles CDN proxying, resizing.
   - More complex than needed for static theme images; worth evaluating.

5. **TinyMCE / Markdown Editor in Filament**
   - Rich-text editing for block data (currently plain JSON input).
   - UX win for content teams.

6. **Laravel Horizon / Telescope**
   - Monitor QueueableAction jobs and block query resolution.
   - Essential in production.

---

## Future Implementazioni

### Multilingual Content (Scheduled)
- Extend `translatable` fields to all block zones.
- Admin UI: separate tab per language with full block builder.
- Runtime: route-based locale detection in Folio middleware.

### Content Scheduling
- Add `published_at` (datetime) to Pages and Sections.
- Filament action: "Schedule Publish".
- Middleware: `whereDate('published_at', '<=', now())` before render.
- Bonus: `expired_at` for archive.

### Block Revision History
- Store JSON snapshots in `page_revisions` table on each save.
- Filament modal: "View Changes" showing before/after diffs.
- Revert capability for accidental deletions.

### CDN Asset Pipeline
- Move block images to CDN (S3, Cloudinary).
- Query parameters in Filament: `?resize=400x300&quality=80`.
- Lazy-load images in Theme with Alpine.

### Permission-Based Block Visibility
- Add `visibility` field: public, authenticated, role-based.
- BlockData honors visibility at render time.
- Filament select: "Show to: Public / Staff / Admins".

### A/B Testing Blocks
- Variant field: `variant_id`, `variant_percentage`.
- HashId-based traffic split in Session/Cookie.
- Metrics: clicks, conversions per variant.

---

## Competitors & Inspirations

### Statamic
- **Philosophy match**: File-based content, field-driven forms.
- **Differs**: Statamic is monolithic; Cms is modular within Laravel.
- **Lesson**: Statamic's tag syntax is powerful; Cms uses Data objects instead.

### Filament
- **Philosophy match**: Admin UI as a first-class concern.
- **Differs**: Filament manages models; Cms is one use case of Filament.
- **Lesson**: Form field composition (repeaters, builders) informs block structure.

### Strapi
- **Philosophy match**: Headless CMS, JSON REST API, multi-tenant.
- **Differs**: Strapi is a standalone service; Cms is embedded in Laravel app.
- **Lesson**: Strapi's permission matrix (field-level, user-role) should inspire future Cms policies.

### Sanity
- **Philosophy match**: Portable text (nested blocks), single schema per type.
- **Lesson**: Schema as code (TS/JSON) beats UI-driven schema definition.

### WordPress with Gutenberg
- **Philosophy match**: Block-based content editing.
- **Differs**: Gutenberg is UI-first; Cms is data-first.
- **Lesson**: Gutenberg's nested blocks (columns > paragraphs) vs. Cms flat array. Evaluate nesting for future.

### Laravel Nova
- **Philosophy match**: Admin UI built on Laravel models.
- **Differs**: Nova resource-centric; Cms is content-centric.
- **Lesson**: Nova's field validation could replace current lenient JSON approach.

**Synthesis**: The Cms module is a **Laravel-native headless CMS** inspired by Statamic's content philosophy and Filament's admin UX, with a flat block model (not Gutenberg's nesting yet) and QueueableAction integration for data fetching.

---

## Best Practices

1. **Name slugs consistently**: Use kebab-case, namespace them (`container.slug`). Example: `comuni.homepage`, `comuni.faq`, `events.detail`.

2. **Store immutable data in blocks**: Prefer `query` over static copies. If an event date changes, fetch live. If branding changes, fetch live.

3. **Keep block data schemas small**: One responsibility per block. A `hero` block should only hold heading, subheading, image, CTA. Not a full page.

4. **Translate at the field level, not the block level**: Let Spatie Translatable handle i18n. Don't store duplicate blocks per language.

5. **Use Volt components for interactive blocks**: If a block needs state (filters, pagination), use Volt. Blade is for static rendering.

6. **Leverage Filament repeaters for block arrays**: Admin creates 10 blocks in one form; Filament serializes to JSON automatically.

7. **Test block resolution with factories**: Write Pest tests for Pages with various block configurations. Catch missing views early.

8. **Profile block queries**: Use `DB::listen()` in tests to ensure block queries don't N+1.

9. **Version your block schema**: If you change a block's data structure, document the migration (future: add to `page_versions`).

10. **Use middleware sparingly**: Guard pages with auth, not individual blocks. Blocks should be theme-agnostic; access control belongs to the Page.

---

## Bad Practices

1. **Storing logic in block data**
   - ❌ `{ "type": "filter", "data": { "query_builder_code": "...PHP..." } }`
   - ✅ `{ "type": "filter", "data": { "query": { "model": "Event", "method": "upcoming" } } }`

2. **Duplicating content across languages in the DB**
   - ❌ Creating separate Page records per language.
   - ✅ Using Spatie Translatable JSON columns (one record, multiple languages).

3. **Hardcoding block types in the controller**
   - ❌ `if ($block['type'] === 'hero') { ... }`
   - ✅ Delegating to `BlockData->view` and Blade/Volt dispatch.

4. **Storing HTML in block data**
   - ❌ `{ "data": { "content": "<p>Escaped HTML...</p>" } }`
   - ✅ `{ "data": { "content": "Plain text or Markdown", "view": "..." } }`

5. **Ignoring N+1 queries in block resolution**
   - ❌ `foreach ($blocks as $block) { $block->query(); }` (10 queries per page).
   - ✅ Batch-load via eager loading or single query with `take()` limits.

6. **Mixing CMS content with theme variables**
   - ❌ Passing `$tailwind_classes` from block data to Blade.
   - ✅ CSS classes in Blade/component context, not data.

7. **Creating "god blocks" that do everything**
   - ❌ A single block type for hero, features, testimonials.
   - ✅ One block type per UI pattern.

8. **Not validating block data in factories**
   - ❌ Creating factory records with invalid `view` references.
   - ✅ Assert view exists in factory and tests.

---

## False Friends: Common Pitfalls

### N+1 Queries in Block Rendering

**Trap**: `foreach ($page->getBlocks() as $block)` and inside loop, `$block->query()` fires separately.

```php
// ❌ N+1 disaster
$page = Page::first();
foreach ($page->getBlocks() as $block) {
    if ($block->data['query']) {
        app(GetBlockQueryAction::class)->execute($block->data['query']);
    }
}
```

**Fix**: Resolve all queries in bulk or cache them.

```php
// ✅ Eagerly resolved during BlockData construction
$blocks = $page->getBlocks(); // All queries resolved in constructor
```

### Nested Blocks Complexity

Current design is **flat arrays** of blocks. Adding nesting (columns > rows > blocks) will require:
- New schema validation.
- Recursive rendering in Blade.
- Filament builder UI becomes complex.

**Don't introduce nesting unless you have a clear use case.** It sounds elegant but compounds admin UX and query resolution.

### Middleware Per-Block

Pages store middleware at the page level; blocks don't have individual guards. Attempting to add per-block middleware:

```php
// ❌ Tempting but complicates resolution
$page->blocks = [
    { "type": "..." },
    { "type": "...", "middleware": ["verified"] } // Blocks can't gate themselves
];
```

**Keep it simple**: If a block should only appear for verified users, gate the page. If you need conditional visibility, use `BlockData->active` flag set by controller logic, not configuration.

### Dynamic Queries as Business Logic

The `query` system is for **data fetching**, not **computation**.

```php
// ❌ Misusing query for business logic
"query": {
    "code": "return Event::where('user_id', auth()->id())->get();"
}

// ✅ Query for simple model lookups
"query": {
    "model": "Event",
    "method": "published",
    "limit": 10
}
```

If you need conditional filtering (user-specific data), resolve it in the controller and pass to the block view, not in block JSON.

### Over-Translating

Spatie Translatable is powerful but don't translate every field:

```php
// ❌ Excessive translatable fields
translatable = [
    'title', 'description', 'blocks', 'sidebar_blocks', 'footer_blocks',
    'metadata', 'seo_title', 'seo_description', 'og_image'
];

// ✅ Translate user-visible content only
translatable = ['title', 'description', 'blocks'];
// Store SEO metadata separately in config or use XotData
```

Large translatable payloads bloat the JSON column. Keep it focused on content.

---

## Come Usarlo: Creating Pages and Blocks

### Step 1: Create a Page via Filament

1. Navigate to **Admin > CMS > Pages**.
2. Click **Create Page**.
3. Fill in:
   - **Title** (translatable): "Richieste di Intervento"
   - **Slug**: `comuni.richieste`
   - **Description**: "Segnalate le problematiche della città"
   - **Middleware** (JSON array): `["auth", "verified"]` (optional)
4. **Content Blocks** (repeater):
   - Add block 1: Type = `hero`, View = `pub_theme::components.blocks.hero`, Data = `{ "heading": "...", "subheading": "..." }`
   - Add block 2: Type = `cta`, View = `pub_theme::components.blocks.cta`, Data = `{ "text": "Inizia", "url": "/report" }`
5. **Sidebar Blocks** (repeater): (optional, same structure)
6. **Footer Blocks** (repeater): (optional, same structure)
7. Click **Save**.

### Step 2: Create a Block Component in Theme

In `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`:

```blade
@props(['block'])

<section class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">
            {{ $block->data['heading'] ?? '' }}
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            {{ $block->data['subheading'] ?? '' }}
        </p>
        @if(isset($block->data['cta']))
            <a href="{{ $block->data['cta']['url'] }}" class="btn btn-primary">
                {{ $block->data['cta']['text'] }}
            </a>
        @endif
    </div>
</section>
```

### Step 3: Render the Page in a Folio Template

In `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`:

```blade
<?php use function Laravel\Folio\{name, middleware};
use Modules\Cms\Actions\GetPageAction;

name('page');
middleware(\Modules\Cms\Http\Middleware\PageSlugMiddleware::class);
?>

<x-layouts.app>
    @php
        $page = app(GetPageAction::class)->execute(request()->route('container'), request()->route('slug'));
        // $page->pageSlug, $page->renderMode, $page->item
    @endphp

    @if ($page->renderMode === 'cms')
        <x-cms::page :slug="$page->pageSlug" />
    @else
        <!-- Handle model rendering -->
    @endif
</x-layouts.app>
```

The `x-cms::page` component iterates blocks and dispatches to their views.

### Step 4: Test Rendering

Visit `/it/comuni/richieste` in the browser. The middleware guards are applied, blocks are resolved, and the theme renders them.

---

## Come Installarlo

### Prerequisites

- Laravel 13+ application with Laraxot module structure.
- Filament 5+ installed.
- Database migrations run.
- Spatie packages already installed (Translatable, Data).

### Installation Steps

1. **Publish module config** (if needed):
   ```bash
   php artisan vendor:publish --tag=cms-config
   ```

2. **Run migrations**:
   ```bash
   php artisan migrate
   ```

3. **Publish Filament resources**:
   ```bash
   php artisan filament:install
   ```

4. **Register Filament resource** (should auto-register via service provider):
   - If not auto-registered, add to your Filament config:
   ```php
   'resources' => [
       Modules\Cms\Filament\Resources\PageResource::class,
       Modules\Cms\Filament\Resources\SectionResource::class,
   ],
   ```

5. **Seed sample data** (optional):
   ```bash
   php artisan db:seed --class=Modules\\Cms\\Database\\Seeders\\CmsSeeder
   ```

6. **Create a theme or use existing**:
   - Ensure block components exist in theme views.
   - Example: `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`.

7. **Set up Folio routes**:
   - Create Folio page template: `Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php`.
   - Use middleware: `PageSlugMiddleware`.

8. **Test**:
   ```bash
   php artisan tinker
   >>> $page = \Modules\Cms\Models\Page::first();
   >>> $page->getBlocks(); // Should return BlockData instances
   ```

### Configuration

- **Multi-tenancy**: If using tenants, seed per-tenant pages in seeder or migrate with `--tenant` flag.
- **Locales**: Configure primary language in `config('xot.primary_lang')` (default: 'it').
- **Asset URLs**: Update block view paths to match your theme structure.

---

## Coverage Analysis

### What's Well-Covered

- **Models**: Page, Section, PageContent, Conf, Menu, Module, Attachment—all defined with factories.
- **Actions**: 10+ actions for resolving pages, blocks, queries, and theme metadata.
- **Traits**: `HasBlocks` (core block interface), `SushiToJsons` (virtual JSON models), `BaseTreeModel` (hierarchical support).
- **Data Classes**: BlockData, ResolvePageData, BlockData, ThemeData—fully typed DTOs.
- **Filament Resources**: Page, Section, PageContent, Menu, Module, Conf—all have admin panels.

### What's Missing or Under-Implemented

1. **Draft/Published States**: No published_at or status enum. All DB records are live.
2. **Versioning**: No `page_revisions` table or rollback capability.
3. **API Endpoints**: No REST API for headless consumption (could use Filament API or Laravel API Resources).
4. **Full-Text Search**: No Scout integration; search across pages would require raw LIKE queries.
5. **Block Validation Schema**: No JSON schema validation; block data is accepted as-is.
6. **Audit Trail UI**: Audit fields (`created_by`, `updated_by`) exist but not exposed in Filament.
7. **Media Library**: No built-in media picker; image URLs stored as strings in block data.
8. **Test Coverage**: Story files mention 0% coverage; needs Pest test suite expansion.

### Recommended Coverage Priorities

1. Write Pest tests for `GetPageAction` with various slug fallback scenarios.
2. Add block resolution tests: missing views, malformed queries.
3. Test translatable field switching (locale detection).
4. Integration test: Folio render end-to-end.
5. Admin tests: Filament form submission, validation, and policy enforcement.

---

## Summary

The Cms module is a **lean, composable content management system** embedded in Laravel. It separates content (JSON data) from presentation (Theme components) and enables non-developers to compose pages from reusable blocks via Filament.

**Strength**: Simplicity. A page is a list of blocks; a block is type + data + view. No magical nesting, no rigid schema.

**Weakness**: Lacks versioning, drafting, and API layer for headless consumption. Future iterations should add these.

**Best suited for**: Municipal websites (Design Comuni), landing pages, and content-driven sites where SEO and multi-language are critical.

**Not suited for**: E-commerce product pages (use catalog models), user-generated content (no comment systems), or real-time collaborative editing (no CRDT or conflict resolution).

---

**Author**: CMS Module Analysis
**Date**: 2026-09-06
**Status**: Production-ready (draft/versioning pending)


<a id="namespaces-964aff13bc"></a>

## namespaces

Fonte `best-practices/conventions/namespaces.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "namespaces"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "namespaces"
issues: []
discussions: []
status: draft
~~~

</details>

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

## Filament Components
Per i componenti Filament, seguire questa struttura:
```
Modules\Cms\Filament\
├── Resources\
│   ├── SectionResource.php
│   └── Pages\
├── Blocks\
│   ├── NavigationBlock.php
│   └── LogoBlock.php
└── Forms\
```

**Nota Importante**:
- Il namespace per i blocchi Filament deve essere `Modules\<NomeModulo>\Filament\Blocks`
- NON utilizzare `Modules\<NomeModulo>\App\Filament\Blocks`
- Questa regola vale anche se i file risiedono fisicamente in `app/Filament/Blocks`

## Traduzioni
- NON utilizzare MAI il metodo `->label()` con stringhe hardcoded
- Utilizzare SEMPRE i file di traduzione nel percorso `Modules/<NomeModulo>/lang/<lingua>/`
- Utilizzare la funzione `__()` o `trans()` per accedere alle traduzioni
- Le traduzioni devono seguire la struttura gerarchica del modulo

### Esempio Corretto
```php
TextInput::make('name')
    ->translateLabel() // Usa la chiave di traduzione basata sul campo
    // oppure
    ->label(__('cms::sections.fields.name'))
```

### Esempio Errato ❌
```php
TextInput::make('name')
    ->label('Nome') // ❌ Stringa hardcoded
```

### Struttura delle Traduzioni
Le traduzioni devono seguire questa struttura:
```php
return [
    'sections' => [
        'fields' => [
            'name' => [
                'label' => 'Nome',
                'tooltip' => 'Inserisci il nome'
            ]
        ]
    ]
];
```

## Best Practices
1. **Namespace**:
   - Seguire sempre la struttura corretta dei namespace
   - Non includere `App` nel namespace anche se i file sono in `app/`
   - Mantenere la coerenza tra la struttura fisica e i namespace

2. **Traduzioni**:
   - Utilizzare sempre i file di traduzione
   - Non hardcodare le stringhe
   - Seguire la struttura gerarchica
   - Aggiungere tooltip e descrizioni dove necessario
   - Utilizzare il prefisso del modulo (es: `cms::`) per le traduzioni
   - Mantenere la coerenza tra le diverse lingue

3. **Documentazione**:
   - Mantenere aggiornata la documentazione
   - Aggiungere esempi chiari
   - Documentare le eccezioni
   - Fornire collegamenti bidirezionali

## Collegamenti
- [Documentazione Filament](../filament/README.md)
- [Struttura Moduli](../modules/structure.md)
- [Convenzioni di Codice](../coding/conventions.md)
- [Regole Traduzioni](../translations.md)

## Collegamenti tra versioni di namespaces.md
* [namespaces.md](docs/conventions/namespaces.md)
* [namespaces.md](laravel/modules/xot/docs/conventions/namespaces.md)
* [namespaces.md](laravel/modules/cms/docs/conventions/namespaces.md)


<a id="path-naming-f2d5e243e4"></a>

## path naming

Fonte `best-practices/conventions/path-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "path naming"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "path naming"
issues: []
discussions: []
status: draft
~~~

</details>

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
✅ /Modules/Cms/config/          (CORRETTO)

❌ /Modules/Cms/Resources/views/components/section.blade.php  (ERRATO)
✅ /Modules/Cms/resources/views/components/section.blade.php  (CORRETTO)
```

### Esempio Specifico: Section Component
- ❌ Il file `section.blade.php` per il componente Section è stato creato in `Modules/Cms/Resources/views/components` (ERRATO)
- ✅ Il percorso corretto è `Modules/Cms/resources/views/components/section.blade.php` (CORRETTO)

Per approfondimenti, vedere [Analisi Gestione Percorsi (Root)](../../../../../../docs/error_analysis/path_management.md)

### Motivazioni
1. **Compatibilità**:
   - Linux è case-sensitive
   - Windows e macOS possono essere case-insensitive
   - Mantenere lowercase garantisce consistenza

2. **Standard Laravel**:
   - Laravel usa lowercase per queste directory
   - PSR-4 autoloading è case-sensitive
   - Convenzioni della community

3. **Prevenzione Errori**:
   - Evita problemi di deployment
   - Facilita il debugging
   - Mantiene consistenza tra ambienti

## Struttura Corretta dei Moduli

### Directory Standard
```
Modules/
└── Cms/
    ├── app/
    │   ├── Http/
    │   ├── Models/
    │   └── Providers/
    ├── resources/
    │   ├── views/
    │   ├── lang/
    │   └── assets/
    ├── routes/
    │   ├── web.php
    │   └── api.php
    ├── config/
    │   └── module.php
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    └── tests/
```

### Percorsi View
```php
// Corretto
return view('cms::components.section');

// Directory corretta
/Modules/Cms/resources/views/components/section.blade.php
```

## Best Practices

### 1. Naming
- Directory standard sempre in lowercase
- Namespace e classi in PascalCase
- File di configurazione in lowercase

### 2. Struttura
- Seguire la struttura Laravel
- Mantenere coerenza tra moduli
- Rispettare PSR-4

### 3. Validazione
- Verificare percorsi in deployment
- Testare su sistemi case-sensitive
- Controllare autoloading

## Sistema di Controllo

### 1. Linting
```php
class PathValidator
{
    public static function validatePaths(): array
    {
        $errors = [];
        $standardDirs = ['resources', 'config', 'routes'];

        foreach ($standardDirs as $dir) {
            if (file_exists(base_path("Modules/*/".ucfirst($dir)))) {
                $errors[] = "Directory {$dir} deve essere lowercase";
            }
        }

        return $errors;
    }
}
```

### 2. CI/CD
```yaml
# .github/workflows/validate-paths.yml
steps:
  - name: Validate Directory Names
    run: php artisan module:validate-paths
```

## Correzione Errori

### Processo
1. Identificare directory errate
2. Creare backup
3. Rinominare correttamente
4. Aggiornare riferimenti

### Comandi
```bash
# Backup
cp -r Resources Resources_backup

# Rinomina
mv Resources resources_temp
mv resources_temp resources

# Verifica
ls -la
```

## Collegamenti
- [Struttura Moduli](../architecture/module-structure.md)
- [Documentazione Root – Naming Conventions](../../../../../docs/regole/naming-convention.md)
- [Documentazione Root – Indice](../../../../../../docs/README.md)


<a id="namespace-conventions-fd9226d9d2"></a>

## namespace conventions

Fonte `best-practices/namespace-conventions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "namespace conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "namespace conventions"
issues: []
discussions: []
status: draft
~~~

</details>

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

❌ **ERRATO**:
```php
namespace Modules\UI\app\Components\Layout;  // Non usare 'app'
namespace App\Modules\UI\Components;         // Non usare 'App'
namespace UI\Components;                     // Non omettere 'Modules'
```

## Struttura dei Moduli

### UI Module
```
Modules/UI/
├── Components/
│   └── Layout/
│       └── Footer.php
├── ViewModels/
│   └── Layout/
│       └── FooterViewModel.php
├── Services/
├── Providers/
└── Resources/
    └── views/
        └── components/
            └── layout/
                └── footer.blade.php
```

### CMS Module
```
Modules/Cms/
├── Components/
├── ViewModels/
├── Services/
└── Resources/
```

## Esempi di Implementazione

### 1. Component Class
```php
namespace Modules\UI\Components\Layout;

class Footer extends Component
{
    // Implementation
}
```

### 2. ViewModel Class
```php
namespace Modules\UI\ViewModels\Layout;

class FooterViewModel
{
    // Implementation
}
```

### 3. Service Class
```php
namespace Modules\UI\Services;

class ThemeService
{
    // Implementation
}
```

## Importazione nei File

### ✅ CORRETTO:
```php
use Modules\UI\Components\Layout\Footer;
use Modules\UI\ViewModels\Layout\FooterViewModel;
use Modules\UI\Services\ThemeService;
```

### ❌ ERRATO:
```php
use Modules\UI\app\Components\Layout\Footer;           // Non usare 'app'
use App\Modules\UI\ViewModels\Layout\FooterViewModel;  // Non usare 'App'
use UI\Services\ThemeService;                         // Non omettere 'Modules'
```

## Configurazione Composer

```json
{
    "autoload": {
        "psr-4": {
            "Modules\\": "Modules/"
        }
    }
}
```

## Note Importanti

1. **Mai includere 'app' nel namespace**
   - Il namespace inizia direttamente con `Modules`
   - Segue le convenzioni PSR-4

2. **Mantenere la Coerenza**
   - Usare PascalCase per i nomi delle classi
   - Usare PascalCase per i nomi delle directory che fanno parte del namespace
   - Mantenere la struttura delle directory allineata con i namespace

3. **Organizzazione dei File**
   - Raggruppare i file correlati in sottodirectory appropriate
   - Mantenere una struttura pulita e logica
   - Seguire il principio di responsabilità singola

## Testing

```php
it('uses correct namespace for components', function () {
    expect(Footer::class)->toBe('Modules\UI\Components\Layout\Footer');
});

it('uses correct namespace for view models', function () {
    expect(FooterViewModel::class)->toBe('Modules\UI\ViewModels\Layout\FooterViewModel');
});
```

## Collegamenti

- [PSR-4 Autoloading Standard](https://www.php-fig.org/psr/psr-4/)
- [Laravel Module Development](https://laravel.com/docs/10.x/packages)
- [Best Practices](/laravel/modules/cms/docs/best-practices/README.md)
- [Architettura Modulare](/laravel/modules/cms/docs/architecture.md)

## Collegamenti tra versioni di namespace-conventions.md
* [namespace-conventions.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184)
* [namespace-conventions.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184)
* [namespace-conventions.md](laravel/modules/cms/docs/best-practices/namespace-conventions.md)


<a id="page-rendering-361188c973"></a>

## page rendering

Fonte `best-practices/page-rendering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page rendering"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page rendering"
issues: []
discussions: []
status: draft
~~~

</details>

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
   - Difficoltà nel tracciare la provenienza e il comportamento del codice
   - Scarsa documentazione IDE

3. **Testing**:
   - Difficoltà nel mockare la variabile globale
   - Complessità nel testare in isolamento

### Approccio Raccomandato
Si consiglia di migrare verso un sistema basato su componenti Blade:

```blade
<x-page slug="home" />
```

#### Implementazione Raccomandata

1. **Definizione del Componente**:
```php
namespace Modules\Cms\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Cms\View\Composers\ThemeComposer;

class Page extends Component
{
    public function __construct(
        public string $slug,
        protected ThemeComposer $theme
    ) {}

    public function render(): View
    {
        $content = $this->theme->showPageContent($this->slug);
        return view('cms::components.page', [
            'content' => $content
        ]);
    }
}
```

2. **Template del Componente**:
```blade
{{-- resources/views/components/page.blade.php --}}
<div>
    {{ $content }}
</div>
```

3. **Registrazione del Componente**:
```php
// Modules/Cms/Providers/CmsServiceProvider.php
public function boot(): void
{
    $this->loadViewComponentsAs('cms', [
        Page::class,
    ]);
}
```

## Vantaggi del Nuovo Approccio

1. **Sicurezza Migliorata**:
   - Escaping automatico dell'HTML
   - Migliore controllo sul contenuto renderizzato
   - Prevenzione automatica XSS

2. **Manutenibilità**:
   - Codice più organizzato e modulare
   - Migliore separazione delle responsabilità
   - Facilità di estensione e modifica

3. **Developer Experience**:
   - Supporto IDE completo
   - Autocompletamento
   - Type-hinting
   - Documentazione inline

4. **Performance**:
   - Caching automatico dei componenti
   - Ottimizzazione del rendering
   - Lazy loading facilitato

5. **Testing**:
   - Facilità di mock dei componenti
   - Test unitari semplificati
   - Migliore copertura del codice

## Piano di Migrazione

1. **Fase 1: Preparazione**
   - Creare il nuovo componente Page
   - Testarlo in ambiente di sviluppo
   - Documentare l'API del componente

2. **Fase 2: Implementazione Graduale**
   - Identificare tutte le occorrenze di `$_theme->showPageContent()`
   - Migrare gradualmente ogni occorrenza al nuovo componente
   - Verificare la compatibilità e il funzionamento

3. **Fase 3: Deprecazione**
   - Marcare `$_theme->showPageContent()` come deprecated
   - Aggiornare la documentazione
   - Pianificare la rimozione completa

## Esempi di Utilizzo

### Prima
```blade
<x-layouts.marketing>
    <div>
        {!! $_theme->showPageContent('home') !!}
    </div>
</x-layouts.marketing>
```

### Dopo
```blade
<x-layouts.marketing>
    <div>
        <x-page slug="home" />
    </div>
</x-layouts.marketing>
```

## Funzionalità Avanzate

Il nuovo componente può essere facilmente esteso per supportare:

1. **Caching**:
```php
public function render(): View
{
    $content = Cache::remember("page_{$this->slug}", 3600, function () {
        return $this->theme->showPageContent($this->slug);
    });

    return view('cms::components.page', compact('content'));
}
```

2. **Lazy Loading**:
```blade
<x-page slug="home" lazy />
```

3. **Personalizzazione del Layout**:
```blade
<x-page
    slug="home"
    :layout="$customLayout"
    :class="$additionalClasses"
/>
```

## File Correlati

- `laravel/Themes/One/resources/views/pages/index.blade.php`
- `laravel/Modules/Cms/View/Composers/ThemeComposer.php`
- `laravel/Modules/Cms/View/Components/Page.php` (nuovo)
- `laravel/Modules/Cms/resources/views/components/page.blade.php` (nuovo)

## Link alla Documentazione Generale

Per una documentazione più dettagliata sul sistema di gestione dei contenuti e dei temi, consultare:
- [Architettura del CMS](/docs/cms/architecture.md)
- [Sistema dei Temi](/docs/themes/overview.md)
- [Gestione dei Contenuti](/docs/content/management.md)

---
title: "page rendering"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page rendering"
issues: []
discussions: []
@see laravel/Themes/One/resources/views/pages/index.blade.php
@see laravel/docs/cms/components.md


<a id="best-practices-85c42c903f"></a>

## best practices

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
status: draft
~~~

</details>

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


<a id="decision-log-bb8b5a454e"></a>

## Decision Log — Cms Homepage Audit

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision-log
title: "Decision Log — Cms Homepage Audit"
links: {github_issue: "#500", discussion: "#501"}
status: draft
updated: 2026-10-08
tags: [docs, cms]
qmd: "decision log   cms homepage audit cms"
~~~

</details>

# Decision Log — Cms Homepage Audit

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `0dbc5d19`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `0dbc5d19` (07/10 06:35), l'ultimo commit prima degli eventi del 07/10 (copia vecchia fusa e re-import).
- **Over**: Tenere le versioni portate dagli eventi, o il commit `a9201218` di Marco dell'08/10 sui 47 file che tocca.
- **Because**: Ogni contenuto sovrascritto e' stato verificato come gia' esistente prima del 07/10 (296 su 296).
  - 296 toccati solo dagli eventi: contenuto da `0dbc5d19`. 3 file che gli eventi avevano tolto tornano: `tests/pest.php` (minuscolo, diverso da `tests/Pest.php` e non caricato da Pest) e i report in `tests/.claude-audit/`, oggi ignorati dal `.gitignore`.
  - 1 aggiunto solo dalle copie vecchie: `app/Filament/FrontPanelProvider.php`, eliminato. Dichiarava la stessa classe di `app/Providers/Filament/FrontPanelProvider.php`, quello usato.
  - 47 toccati da `a9201218` (08/10): contenuto da `0dbc5d19`. Il commit univa la rimozione meccanica di variabili "inutilizzate" (istruzioni unite sulla stessa riga, asserzioni tolte dai test) a riscritture di 18 test gia' presenti in `0dbc5d19` in forma piu' accurata: `AttachmentDiskEnumTest` controlla anche le chiavi grezze `fix:`, `ThemeComposerTest` marca `todo` i test che scriverebbero nello store JSON del tenant, `CmsContentManagementTest` mantiene le asserzioni. Lo stesso lavoro rifatto sulla copia vecchia, come per Notify e User.
  - `BaseTreeModel` e `Menu`: tenuta la versione del commit di stamattina (trait vendor senza `@template`/`@implements` generici). Il merge a tre vie avrebbe rimesso le annotazioni che davano `generics.notGeneric`.
- **Verifica**: `php -l` pulito, nessun marcatore di conflitto; PHPStan su `Modules` senza errori in Cms (spariti anche i 2 errori segnalati prima in `FolioVoltServiceProvider` e `LoginTest`, che con `0dbc5d19` si risolvono). Pest prima/dopo a blocchi, confronto JUnit: nessun peggioramento dovuto al codice. La maggior parte dei test Cms fallisce in entrambi gli stati per il bootstrap del modulo non caricato dalla root; l'unico test che passa a fallire (`HasBlocksTest`) e i test nuovi di `0dbc5d19` falliscono per lo stesso motivo (*A facade root has not been set*, helper non definiti).

### 2026-10-08: BaseTreeModel e Menu: trait vendor (lavoro del 06/10 sera) senza annotazioni generiche
- **Choose**: Tenere `BaseTreeModel` e `Menu` all'ultima versione buona (blob `6b4adee6` e `e2a5c3ef`: trait vendor `HasRecursiveRelationships`, pulizia PHPStan della story `2026-10-06-phpstan-cleanup-cms`), togliendo solo `@template`/`@implements HasRecursiveRelationshipsContract<…>`.
- **Over**: Tornare al trait `TypedHasRecursiveRelationships` della versione del 06/10 del monorepo.
- **Because**: Il passaggio al trait vendor (`9d61081b`) è lavoro nuovo e voluto; il merge del 07/10 l'aveva solo spogliato delle annotazioni. `HasRecursiveRelationshipsContract` non è mai stato generico in nessuna versione, nemmeno nei commit irraggiungibili di Xot: le annotazioni davano `generics.notGeneric`. Il contratto in Xot è stato reso compatibile con il trait vendor (vedi decision-log Xot).
- **Aperti, non toccati**: `FolioVoltServiceProvider` referenzia `App\Http\Middleware\BlockLegacyPublicPages`, assente in questo progetto; `tests/Feature/Auth/LoginTest.php:163` `argument.templateType`. Nessuno dei due è una regressione.

### 2026-10-07: Audit della homepage
- **Choose**: Audit e miglioramento homepage del modulo Cms come priorità, basato sui documenti homepage-*.md esistenti e su competitor analysis.
- **Over**: Creazione di nuovi moduli o refactoring di altri moduli (priorità più bassa).
- **Because**: La homepage è il punto di ingresso del portale; un miglioramento della UI/UX ha impatto immediato sugli utenti.

### 2026-10-07: BMAD docs per homepage
- **Choose**: Creare story, investigation e decision-log nel modulo Cms (docs/stories, docs/investigation, docs/decision-log.md).
- **Over**: Creazione in un modulo separato o in root.
- **Because**: Regole del progetto (AGENTS.md): documenti nel modulo, frontmatter YAML con link GitHub/Discussion, ragionati a mano, non generati da script.

## Open Questions
- Quali KPI mostrare sulla homepage? (volume segnalazioni, MTTR, compliance SLA, distribuzione geografica?)
- Quale stack UI? (DaisyUI / Tailwind con DESIGN.md tokens?)
- Come integrare i dati real-time? (Filament widgets? Action che aggrega dati dal DB?)

## Evidence
- Competitor analysis (vedi docs/stories/0022-homepage-audit-story.md)
- Documentazione esistente (docs/homepage-*.md)
- Regole architettura (no controller, action-based)


<a id="folio-volt-best-practices-c484da2994"></a>

## folio volt best practices

Fonte `folio-volt-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "folio volt best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "folio volt best practices"
issues: []
discussions: []
status: draft
~~~

</details>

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
- Volt components can exist within Folio pages using the `@volt` directive
- Components can also be standalone files in `resources/views/livewire/` or custom mounted directories
- Single-file components combine PHP logic and Blade template

Example of a Volt component in a Folio page:
```blade
<?php
use App\Models\Event;
use function Livewire\Volt\{computed, mount};

$events = computed(fn () => Event::upcoming()->get());
?>

<x-layout>
    @volt('events-list')
        <div class="events-container">
            @foreach($this->events as $event)
                <div class="event-card">
                    <h3>{{ $event->title }}</h3>
                    <p>{{ $event->date }}</p>
                </div>
            @endforeach
        </div>
    @endvolt
</x-layout>
```

### 3. Authentication Patterns
- Apply middleware using the `middleware()` function within page files
- Common authentication routes: `login.blade.php`, `register.blade.php`, `verify.blade.php`
- Use `middleware(['auth', 'verified'])` for protected pages
- Authentication files typically located in `resources/views/pages/auth/`

### 4. Layout and Component Structure
- Create a main layout component (e.g., `resources/views/components/layout.blade.php`)
- Use anonymous Blade components for consistent page structure
- Implement a consistent navigation component that can be included across pages

### 5. Data Handling
- Use `computed()` for data that should be cached until dependencies change
- Use `state()` for reactive properties
- Use `mount()` for initialization logic when component loads
- Sushi package can be used for dummy data in development

### 6. Middleware Application
Middleware can be applied in multiple ways:
- Per page: `middleware(['auth'])` inside the page file
- Per directory: Using Folio path configuration with middleware
- Globally: Through Laravel's HTTP kernel

Example:
```php
<?php
use function Laravel\Folio\middleware;

middleware(['auth', 'verified']);
```

### 7. Naming and Routing Conventions
- Folio automatically creates routes based on file names
- Use `[parameter].blade.php` for route parameters (e.g., `[event].blade.php` → `/events/{event}`)
- Use `[...wildcard].blade.php` for wildcard parameters
- Use `index.blade.php` for default page in a directory (e.g., `events/index.blade.php` → `/events`)

### 8. Component Organization
- Reusable components go in `resources/views/components/`
- Page-specific interactive elements can use inline `@volt` directive
- Complex reusable components can be full Livewire class components

## Best Practices Summary
1. Keep page logic minimal and focused
2. Use computed properties for data that doesn't change frequently
3. Apply appropriate middleware for access control
4. Organize files in a logical directory structure
5. Use consistent layouts across the application
6. Leverage Laravel's built-in authentication features
7. Take advantage of route caching with `php artisan route:cache`
8. Use type hints and return types where possible for better code quality

## References
- Laravel Folio Documentation: https://laravel.com/docs/folio
- Laravel Volt Documentation: https://livewire.laravel.com/docs/volt
- Jason Beggs Laravel News Example: https://github.com/jasonlbeggs/laravel-news-volt-folio-example
- Genesis Starter Kit: https://github.com/thedevdojo/genesis

## Date
2025-11-29


<a id="glossary-69341bc40c"></a>

## glossary

Fonte `glossary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "glossary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "glossary"
issues: []
discussions: []
status: draft
~~~

</details>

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

### Body
Il body rappresenta la sezione centrale della pagina web che contiene i contenuti principali:
- Testo
- Immagini
- Collegamenti
- Altri elementi visualizzati dal browser

### Layout
Il layout definisce la struttura e la veste grafica del sito web, includendo:
- Impaginazione
- Caratteristiche grafiche-estetiche
- Disposizione degli elementi
- Stile visivo complessivo

## Elementi di Navigazione

### Menu
Lista delle pagine web o sezioni del sito che permette:
- Accesso ai contenuti tramite click
- Visualizzazione di sottomenu
- Navigazione tra le diverse sezioni

### Carousel
Pannello orizzontale che contiene elementi multipli che scorrono ciclicamente:
- Visualizzazione simultanea di più elementi
- Rotazione automatica
- Ideale per thumbnail, loghi, anteprime

### Slider
Pannello per la presentazione di immagini scorrevoli:
- Scorrimento automatico
- Forte impatto visivo
- Singola immagine per volta

## Elementi di Design

### Responsive
Tecnica di web design che permette alle pagine di:
- Riadattarsi automaticamente al dispositivo
- Ottimizzare la visualizzazione
- Ridurre lo scorrimento orizzontale
- Adattarsi a diverse risoluzioni

### Template
Modello base che definisce:
- Struttura del sito
- Stile grafico
- Font e colori
- Layout delle sezioni

## Elementi Funzionali

### Widget
Componente grafico dell'interfaccia che:
- Facilita l'interazione utente
- Fornisce funzionalità specifiche
- Si integra nel design complessivo

### Toggle
Elemento interattivo che:
- Funziona come interruttore
- Mostra/nasconde contenuti
- Ottimizza lo spazio della pagina

## Best Practices

### Accessibilità
- Utilizzare contrasto adeguato
- Fornire alternative testuali
- Supportare la navigazione da tastiera
- Seguire le linee guida WCAG

### Performance
- Ottimizzare le risorse
- Implementare lazy loading
- Minimizzare CSS/JS
- Gestire il caching

### SEO
- Ottimizzare per i motori di ricerca
- Strutturare correttamente i contenuti
- Utilizzare meta tag appropriati
- Gestire le performance

## Collegamenti
- [Documentazione Componenti](raccolta-interfaccia.md#readme-84e458b4ef)
- [Guida allo Stile](./style/README.md)
- [Convenzioni Layout](./layout/README.md)

[Fonte: sopralerighe.org](https://www.sopralerighe.org/sito-web-glossario-tecnico/)


<a id="guida-implementation-ux-b99034ced8"></a>

## guida implementation ux

Fonte `guida-implementation-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guida implementation ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guida implementation ux"
issues: []
discussions: []
status: draft
~~~

</details>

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
  - Titoli principali: 24px (1.5rem)
  - Sottotitoli: 18px (1.125rem)
  - Testo corpo: 16px (1rem)
  - Testo secondario: 14px (0.875rem)
  - Etichette piccole: 12px (0.75rem)

**Colori**:
```css
:root {
  /* Colori primari */
  --primary: hsl(220, 70%, 50%);
  --primary-focus: hsl(220, 70%, 40%);
  --primary-content: hsl(220, 70%, 98%);

  /* Colori secondari */
  --secondary: hsl(250, 60%, 50%);
  --secondary-focus: hsl(250, 60%, 40%);
  --secondary-content: hsl(250, 60%, 98%);

  /* Colori neutrali */
  --neutral: hsl(220, 10%, 40%);
  --neutral-focus: hsl(220, 10%, 30%);
  --neutral-content: hsl(220, 10%, 98%);

  /* Colori di stato */
  --success: hsl(150, 80%, 40%);
  --warning: hsl(40, 90%, 50%);
  --error: hsl(0, 90%, 60%);
  --info: hsl(200, 90%, 60%);

  /* Background e testo */
  --base-100: hsl(220, 20%, 98%);
  --base-200: hsl(220, 20%, 95%);
  --base-300: hsl(220, 20%, 90%);
  --base-content: hsl(220, 20%, 20%);
}
```

**Spaziatura**:
- Unità base: 4px
- Padding contenuto: 16px (1rem)
- Margin tra componenti: 16px (1rem)
- Padding interno card: 16px (1rem)
- Gap grid: 16px (1rem)

**Bordi e Ombre**:
- Border radius: 8px (0.5rem)
- Border width: 1px
- Ombra card: `0 2px 4px rgba(0, 0, 0, 0.1)`
- Ombra dialog: `0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08)`

### Feedback Utente

**Tempistiche**:
- Transizioni hover: 150ms
- Animazioni feedback: 200-300ms
- Tempo massimo senza feedback: 400ms (soglia di Doherty)

**Tipi di Feedback**:
- Stato hover: Cambio colore e cursor
- Click: Feedback visivo (ripple effect)
- Loading: Spinner o progress bar
- Successo: Animazione + messaggio
- Errore: Highlight + messaggio
- Form validation: Inline + messaggio

## Implementazione nei Form

### Struttura Base Form

```php
// Campo di testo base
TextInput::make('name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->placeholder('Inserisci il nome')
    ->helperText('Nome del paziente')

// Gruppo di campi correlati
Grid::make(2)
    ->schema([
        TextInput::make('nome')
            ->required(),
        TextInput::make('cognome')
            ->required(),
    ])

// Sezione logica
Section::make('Informazioni Personali')
    ->description('Dati anagrafici del paziente')
    ->schema([
        // campi sezione
    ])
```

### Wizard Form

```php
Wizard::make([
    Step::make('Dati Personali')
        ->icon('heroicon-o-user')
        ->description('Inserisci i dati personali')
        ->schema([
            // campi step
        ]),
    // altri step
])
->nextAction(
    fn (Action $action) => $action->label('Avanti')
)
->previousAction(
    fn (Action $action) => $action->label('Indietro')
)
```

### Validazione Form

```php
TextInput::make('codice_fiscale')
    ->required()
    ->unique(Patient::class, 'fiscal_code')
    ->length(16)
    ->regex('/^[A-Z0-9]+$/')
    ->validationMessages([
        'required' => 'Il codice fiscale è obbligatorio',
        'unique' => 'Questo codice fiscale è già registrato',
        'length' => 'Il codice fiscale deve essere di 16 caratteri',
        'regex' => 'Il codice fiscale può contenere solo lettere maiuscole e numeri',
    ])
```

### Accessibilità Form

```php
TextInput::make('name')
    ->label('Nome')
    ->required()
    ->placeholder('Inserisci il nome')
    ->helperText('Nome del paziente')
    ->aria('describedby', 'name-helper-text')
    ->id('patient-name')
```

## Implementazione nelle Dashboard

### Grid Layout

```php
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <x-dashboard.card title="Pazienti">
        <!-- contenuto card -->
    </x-dashboard.card>

    <x-dashboard.card title="Appuntamenti">
        <!-- contenuto card -->
    </x-dashboard.card>

    <x-dashboard.card title="Dati ISEE">
        <!-- contenuto card -->
    </x-dashboard.card>
</div>
```

### Card Component

```blade
<!-- resources/views/components/dashboard/card.blade.php -->
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow p-4']) }}>
    <div class="mb-4 flex justify-between items-center">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        @if(isset($action))
            <div>{{ $action }}</div>
        @endif
    </div>

    <div>
        {{ $slot }}
    </div>
</div>
```

### Priorità Visiva

Organizzare gli elementi dashboard in ordine di importanza:
1. Avvisi critici (in alto a sinistra)
2. Azioni principali (in alto a destra)
3. KPI e statistiche (prima riga)
4. Attività recenti (seconda riga)
5. Funzionalità secondarie (in basso)

## Implementazione nelle Pagine Dettaglio

### Struttura Base

```blade
<div class="container mx-auto py-6 px-4">
    <!-- Intestazione -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">{{ $patient->full_name }}</h1>
            <p class="text-neutral">Codice Fiscale: {{ $patient->fiscal_code }}</p>
        </div>
        <div class="flex space-x-2">
            <button class="btn btn-primary">Modifica</button>
            <button class="btn btn-outline">Documenti</button>
        </div>
    </div>

    <!-- Contenuto principale -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonna sinistra -->
        <div class="lg:col-span-2">
            <!-- Sezioni principali -->
            <div class="card bg-white shadow rounded-lg mb-6">
                <!-- Contenuto card -->
            </div>

            <!-- Altre sezioni -->
        </div>

        <!-- Colonna destra (sidebar) -->
        <div>
            <!-- Informazioni riassuntive e azioni -->
            <div class="card bg-white shadow rounded-lg sticky top-4">
                <!-- Contenuto sidebar -->
            </div>
        </div>
    </div>
</div>
```

### Tabs Navigation

```blade
<div x-data="{ activeTab: 'info' }">
    <div class="border-b mb-4">
        <nav class="flex -mb-px">
            <button
                @click="activeTab = 'info'"
                :class="{'border-primary text-primary': activeTab === 'info', 'border-transparent': activeTab !== 'info'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Informazioni
            </button>
            <button
                @click="activeTab = 'documents'"
                :class="{'border-primary text-primary': activeTab === 'documents', 'border-transparent': activeTab !== 'documents'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Documenti
            </button>
            <button
                @click="activeTab = 'appointments'"
                :class="{'border-primary text-primary': activeTab === 'appointments', 'border-transparent': activeTab !== 'appointments'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Appuntamenti
            </button>
        </nav>
    </div>

    <div x-show="activeTab === 'info'">
        <!-- Contenuto tab info -->
    </div>
    <div x-show="activeTab === 'documents'" x-cloak>
        <!-- Contenuto tab documenti -->
    </div>
    <div x-show="activeTab === 'appointments'" x-cloak>
        <!-- Contenuto tab appuntamenti -->
    </div>
</div>
```

### Visualizzazione Dati

```blade
<!-- Lista con raggruppamento visivo -->
<ul class="divide-y">
    <li class="py-3">
        <div class="text-sm text-neutral">Email</div>
        <div>{{ $patient->email }}</div>
    </li>
    <li class="py-3">
        <div class="text-sm text-neutral">Telefono</div>
        <div>{{ $patient->phone }}</div>
    </li>
    <li class="py-3">
        <div class="text-sm text-neutral">Indirizzo</div>
        <div>{{ $patient->address }}</div>
    </li>
</ul>
```

## Checklist UX

Utilizzare questa checklist per verificare che ogni interfaccia rispetti i principi UX:

- [ ] **Carico Cognitivo**
  - [ ] Ogni schermata ha uno scopo chiaro
  - [ ] Le informazioni sono raggruppate logicamente
  - [ ] Gli elementi non essenziali sono nascosti/collassati

- [ ] **Feedback Utente**
  - [ ] Ogni azione ha un feedback visivo
  - [ ] Le operazioni lunghe mostrano progress/loading
  - [ ] Gli errori sono chiaramente evidenziati

- [ ] **Usabilità**
  - [ ] Gli elementi interattivi sono facilmente distinguibili
  - [ ] I punti di tatto (touch targets) sono sufficientemente grandi
  - [ ] L'interfaccia ha una gerarchia visiva chiara

- [ ] **Accessibilità**
  - [ ] Contrasto sufficiente testo/sfondo
  - [ ] Elementi non solo identificati dal colore
  - [ ] Focus indicators sono visibili
  - [ ] Markup semantico appropriato

- [ ] **Efficienza**
  - [ ] Azioni comuni facilmente accessibili
  - [ ] Percorsi di navigazione chiari
  - [ ] Scorciatoie per utenti esperti

- [ ] **Coerenza**
  - [ ] Pattern di design consistenti
  - [ ] Terminologia consistente
  - [ ] Layout consistente tra schermate simili

## Librerie e Componenti

### DaisyUI

il progetto utilizza DaisyUI per la maggior parte dei componenti UI. Questi sono alcuni componenti comuni e come usarli secondo i principi UX:

**Buttons**:
```html
<!-- Azione primaria (Legge di Fitts + Effetto Von Restorff) -->
<button class="btn btn-primary">Azione principale</button>

<!-- Azione secondaria -->
<button class="btn btn-outline">Azione secondaria</button>

<!-- Azione distruttiva -->
<button class="btn btn-error">Elimina</button>

<!-- Button with icon (Suggerimento visivo) -->
<button class="btn btn-primary">
    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    Aggiungi
</button>
```

**Forms**:
```html
<!-- Input con label, hint e validazione (Riduce carico cognitivo + feedback) -->
<div class="form-control w-full mb-4">
    <label class="label">
        <span class="label-text">Email</span>
    </label>
    <input type="email" class="input input-bordered w-full" placeholder="email@esempio.com" />
    <label class="label">
        <span class="label-text-alt text-error">Email non valida</span>
        <span class="label-text-alt">Esempio: nome@dominio.it</span>
    </label>
</div>
```

**Alert/Notification**:
```html
<!-- Alert per feedback importante (Effetto Von Restorff) -->
<div class="alert alert-success mb-4">
    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
    <span>Paziente registrato con successo!</span>
</div>
```

**Tabs**:
```html
<!-- Tabs per raggruppare contenuti correlati (Chunking) -->
<div class="tabs mb-4">
    <a class="tab tab-bordered tab-active">Informazioni</a>
    <a class="tab tab-bordered">Documenti</a>
    <a class="tab tab-bordered">Appuntamenti</a>
</div>
```

**Card**:
```html
<!-- Card per raggruppare informazioni correlate (Legge della Regione Comune) -->
<div class="card bg-base-100 shadow-lg">
    <div class="card-body">
        <h2 class="card-title">Informazioni paziente</h2>
        <p>Contenuto della card</p>
        <div class="card-actions justify-end">
            <button class="btn btn-primary">Azione</button>
        </div>
    </div>
</div>
```

### Filament Components

Filament fornisce componenti avanzati per form e tabelle. Ecco come usarli secondo i principi UX:

**Select con ricerca**:
```php
// Riduce il carico cognitivo (Legge di Hick)
Select::make('provincia')
    ->label('Provincia')
    ->options(Province::all()->pluck('name', 'id'))
    ->searchable()
    ->preload()
```

**DatePicker**:
```php
// Format consistente (Legge di Postel)
DatePicker::make('birth_date')
    ->label('Data di nascita')
    ->required()
    ->displayFormat('d/m/Y')
    ->maxDate(now())
```

**Repeater**:
```php
// Chunking per item complessi
Repeater::make('documents')
    ->label('Documenti')
    ->schema([
        // campi documento
    ])
    ->itemLabel(fn (array $state): ?string =>
        $state['title'] ?? null
    )
    ->collapsible()
    ->maxItems(5)
```

## Conclusione

Applicando sistematicamente queste linee guida, il progetto il progetto manterrà una UX coerente, intuitiva ed efficiente. Ricordate che l'obiettivo finale è rendere l'interfaccia il più possibile trasparente, permettendo agli utenti di concentrarsi sul loro lavoro piuttosto che sull'interazione con il sistema.

Per approfondimenti, consultare:
- [Leggi di UX applicate a il progetto](/docs/07-frontend/leggi-ux.md)
- [UX del Wizard di Registrazione](/docs/07-frontend/ux-wizard-registrazione-paziente.md)
- [DaisyUI Documentation](https://daisyui.com/components/)
- [Filament Documentation](https://filamentphp.com/docs/forms)


<a id="guida-implementazione-ux-562194b241"></a>

## guida implementazione ux

Fonte `guida-implementazione-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guida implementazione ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guida implementazione ux"
issues: []
discussions: []
status: draft
~~~

</details>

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
  - Titoli principali: 24px (1.5rem)
  - Sottotitoli: 18px (1.125rem)
  - Testo corpo: 16px (1rem)
  - Testo secondario: 14px (0.875rem)
  - Etichette piccole: 12px (0.75rem)

**Colori**:
```css
:root {
  /* Colori primari */
  --primary: hsl(220, 70%, 50%);
  --primary-focus: hsl(220, 70%, 40%);
  --primary-content: hsl(220, 70%, 98%);

  /* Colori secondari */
  --secondary: hsl(250, 60%, 50%);
  --secondary-focus: hsl(250, 60%, 40%);
  --secondary-content: hsl(250, 60%, 98%);

  /* Colori neutrali */
  --neutral: hsl(220, 10%, 40%);
  --neutral-focus: hsl(220, 10%, 30%);
  --neutral-content: hsl(220, 10%, 98%);

  /* Colori di stato */
  --success: hsl(150, 80%, 40%);
  --warning: hsl(40, 90%, 50%);
  --error: hsl(0, 90%, 60%);
  --info: hsl(200, 90%, 60%);

  /* Background e testo */
  --base-100: hsl(220, 20%, 98%);
  --base-200: hsl(220, 20%, 95%);
  --base-300: hsl(220, 20%, 90%);
  --base-content: hsl(220, 20%, 20%);
}
```

**Spaziatura**:
- Unità base: 4px
- Padding contenuto: 16px (1rem)
- Margin tra componenti: 16px (1rem)
- Padding interno card: 16px (1rem)
- Gap grid: 16px (1rem)

**Bordi e Ombre**:
- Border radius: 8px (0.5rem)
- Border width: 1px
- Ombra card: `0 2px 4px rgba(0, 0, 0, 0.1)`
- Ombra dialog: `0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08)`

### Feedback Utente

**Tempistiche**:
- Transizioni hover: 150ms
- Animazioni feedback: 200-300ms
- Tempo massimo senza feedback: 400ms (soglia di Doherty)

**Tipi di Feedback**:
- Stato hover: Cambio colore e cursor
- Click: Feedback visivo (ripple effect)
- Loading: Spinner o progress bar
- Successo: Animazione + messaggio
- Errore: Highlight + messaggio
- Form validation: Inline + messaggio

## Implementazione nei Form

### Struttura Base Form

```php
// Campo di testo base
TextInput::make('name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->placeholder('Inserisci il nome')
    ->helperText('Nome del paziente')

// Gruppo di campi correlati
Grid::make(2)
    ->schema([
        TextInput::make('nome')
            ->required(),
        TextInput::make('cognome')
            ->required(),
    ])

// Sezione logica
Section::make('Informazioni Personali')
    ->description('Dati anagrafici del paziente')
    ->schema([
        // campi sezione
    ])
```

### Wizard Form

```php
Wizard::make([
    Step::make('Dati Personali')
        ->icon('heroicon-o-user')
        ->description('Inserisci i dati personali')
        ->schema([
            // campi step
        ]),
    // altri step
])
->nextAction(
    fn (Action $action) => $action->label('Avanti')
)
->previousAction(
    fn (Action $action) => $action->label('Indietro')
)
```

### Validazione Form

```php
TextInput::make('codice_fiscale')
    ->required()
    ->unique(Patient::class, 'fiscal_code')
    ->length(16)
    ->regex('/^[A-Z0-9]+$/')
    ->validationMessages([
        'required' => 'Il codice fiscale è obbligatorio',
        'unique' => 'Questo codice fiscale è già registrato',
        'length' => 'Il codice fiscale deve essere di 16 caratteri',
        'regex' => 'Il codice fiscale può contenere solo lettere maiuscole e numeri',
    ])
```

### Accessibilità Form

```php
TextInput::make('name')
    ->label('Nome')
    ->required()
    ->placeholder('Inserisci il nome')
    ->helperText('Nome del paziente')
    ->aria('describedby', 'name-helper-text')
    ->id('patient-name')
```

## Implementazione nelle Dashboard

### Grid Layout

```php
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <x-dashboard.card title="Pazienti">
        <!-- contenuto card -->
    </x-dashboard.card>

    <x-dashboard.card title="Appuntamenti">
        <!-- contenuto card -->
    </x-dashboard.card>

    <x-dashboard.card title="Dati ISEE">
        <!-- contenuto card -->
    </x-dashboard.card>
</div>
```

### Card Component

```blade
<!-- resources/views/components/dashboard/card.blade.php -->
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow p-4']) }}>
    <div class="mb-4 flex justify-between items-center">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        @if(isset($action))
            <div>{{ $action }}</div>
        @endif
    </div>

    <div>
        {{ $slot }}
    </div>
</div>
```

### Priorità Visiva

Organizzare gli elementi dashboard in ordine di importanza:
1. Avvisi critici (in alto a sinistra)
2. Azioni principali (in alto a destra)
3. KPI e statistiche (prima riga)
4. Attività recenti (seconda riga)
5. Funzionalità secondarie (in basso)

## Implementazione nelle Pagine Dettaglio

### Struttura Base

```blade
<div class="container mx-auto py-6 px-4">
    <!-- Intestazione -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">{{ $patient->full_name }}</h1>
            <p class="text-neutral">Codice Fiscale: {{ $patient->fiscal_code }}</p>
        </div>
        <div class="flex space-x-2">
            <button class="btn btn-primary">Modifica</button>
            <button class="btn btn-outline">Documenti</button>
        </div>
    </div>

    <!-- Contenuto principale -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonna sinistra -->
        <div class="lg:col-span-2">
            <!-- Sezioni principali -->
            <div class="card bg-white shadow rounded-lg mb-6">
                <!-- Contenuto card -->
            </div>

            <!-- Altre sezioni -->
        </div>

        <!-- Colonna destra (sidebar) -->
        <div>
            <!-- Informazioni riassuntive e azioni -->
            <div class="card bg-white shadow rounded-lg sticky top-4">
                <!-- Contenuto sidebar -->
            </div>
        </div>
    </div>
</div>
```

### Tabs Navigation

```blade
<div x-data="{ activeTab: 'info' }">
    <div class="border-b mb-4">
        <nav class="flex -mb-px">
            <button
                @click="activeTab = 'info'"
                :class="{'border-primary text-primary': activeTab === 'info', 'border-transparent': activeTab !== 'info'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Informazioni
            </button>
            <button
                @click="activeTab = 'documents'"
                :class="{'border-primary text-primary': activeTab === 'documents', 'border-transparent': activeTab !== 'documents'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Documenti
            </button>
            <button
                @click="activeTab = 'appointments'"
                :class="{'border-primary text-primary': activeTab === 'appointments', 'border-transparent': activeTab !== 'appointments'}"
                class="px-4 py-2 border-b-2 font-medium text-sm">
                Appuntamenti
            </button>
        </nav>
    </div>

    <div x-show="activeTab === 'info'">
        <!-- Contenuto tab info -->
    </div>
    <div x-show="activeTab === 'documents'" x-cloak>
        <!-- Contenuto tab documenti -->
    </div>
    <div x-show="activeTab === 'appointments'" x-cloak>
        <!-- Contenuto tab appuntamenti -->
    </div>
</div>
```

### Visualizzazione Dati

```blade
<!-- Lista con raggruppamento visivo -->
<ul class="divide-y">
    <li class="py-3">
        <div class="text-sm text-neutral">Email</div>
        <div>{{ $patient->email }}</div>
    </li>
    <li class="py-3">
        <div class="text-sm text-neutral">Telefono</div>
        <div>{{ $patient->phone }}</div>
    </li>
    <li class="py-3">
        <div class="text-sm text-neutral">Indirizzo</div>
        <div>{{ $patient->address }}</div>
    </li>
</ul>
```

## Checklist UX

Utilizzare questa checklist per verificare che ogni interfaccia rispetti i principi UX:

- [ ] **Carico Cognitivo**
  - [ ] Ogni schermata ha uno scopo chiaro
  - [ ] Le informazioni sono raggruppate logicamente
  - [ ] Gli elementi non essenziali sono nascosti/collassati

- [ ] **Feedback Utente**
  - [ ] Ogni azione ha un feedback visivo
  - [ ] Le operazioni lunghe mostrano progress/loading
  - [ ] Gli errori sono chiaramente evidenziati

- [ ] **Usabilità**
  - [ ] Gli elementi interattivi sono facilmente distinguibili
  - [ ] I punti di tatto (touch targets) sono sufficientemente grandi
  - [ ] L'interfaccia ha una gerarchia visiva chiara

- [ ] **Accessibilità**
  - [ ] Contrasto sufficiente testo/sfondo
  - [ ] Elementi non solo identificati dal colore
  - [ ] Focus indicators sono visibili
  - [ ] Markup semantico appropriato

- [ ] **Efficienza**
  - [ ] Azioni comuni facilmente accessibili
  - [ ] Percorsi di navigazione chiari
  - [ ] Scorciatoie per utenti esperti

- [ ] **Coerenza**
  - [ ] Pattern di design consistenti
  - [ ] Terminologia consistente
  - [ ] Layout consistente tra schermate simili

## Librerie e Componenti

### DaisyUI

il progetto utilizza DaisyUI per la maggior parte dei componenti UI. Questi sono alcuni componenti comuni e come usarli secondo i principi UX:

**Buttons**:
```html
<!-- Azione primaria (Legge di Fitts + Effetto Von Restorff) -->
<button class="btn btn-primary">Azione principale</button>

<!-- Azione secondaria -->
<button class="btn btn-outline">Azione secondaria</button>

<!-- Azione distruttiva -->
<button class="btn btn-error">Elimina</button>

<!-- Button with icon (Suggerimento visivo) -->
<button class="btn btn-primary">
    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    Aggiungi
</button>
```

**Forms**:
```html
<!-- Input con label, hint e validazione (Riduce carico cognitivo + feedback) -->
<div class="form-control w-full mb-4">
    <label class="label">
        <span class="label-text">Email</span>
    </label>
    <input type="email" class="input input-bordered w-full" placeholder="email@esempio.com" />
    <label class="label">
        <span class="label-text-alt text-error">Email non valida</span>
        <span class="label-text-alt">Esempio: nome@dominio.it</span>
    </label>
</div>
```

**Alert/Notification**:
```html
<!-- Alert per feedback importante (Effetto Von Restorff) -->
<div class="alert alert-success mb-4">
    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
    <span>Paziente registrato con successo!</span>
</div>
```

**Tabs**:
```html
<!-- Tabs per raggruppare contenuti correlati (Chunking) -->
<div class="tabs mb-4">
    <a class="tab tab-bordered tab-active">Informazioni</a>
    <a class="tab tab-bordered">Documenti</a>
    <a class="tab tab-bordered">Appuntamenti</a>
</div>
```

**Card**:
```html
<!-- Card per raggruppare informazioni correlate (Legge della Regione Comune) -->
<div class="card bg-base-100 shadow-lg">
    <div class="card-body">
        <h2 class="card-title">Informazioni paziente</h2>
        <p>Contenuto della card</p>
        <div class="card-actions justify-end">
            <button class="btn btn-primary">Azione</button>
        </div>
    </div>
</div>
```

### Filament Components

Filament fornisce componenti avanzati per form e tabelle. Ecco come usarli secondo i principi UX:

**Select con ricerca**:
```php
// Riduce il carico cognitivo (Legge di Hick)
Select::make('provincia')
    ->label('Provincia')
    ->options(Province::all()->pluck('name', 'id'))
    ->searchable()
    ->preload()
```

**DatePicker**:
```php
// Format consistente (Legge di Postel)
DatePicker::make('birth_date')
    ->label('Data di nascita')
    ->required()
    ->displayFormat('d/m/Y')
    ->maxDate(now())
```

**Repeater**:
```php
// Chunking per item complessi
Repeater::make('documents')
    ->label('Documenti')
    ->schema([
        // campi documento
    ])
    ->itemLabel(fn (array $state): ?string =>
        $state['title'] ?? null
    )
    ->collapsible()
    ->maxItems(5)
```

## Conclusione

Applicando sistematicamente queste linee guida, il progetto il progetto manterrà una UX coerente, intuitiva ed efficiente. Ricordate che l'obiettivo finale è rendere l'interfaccia il più possibile trasparente, permettendo agli utenti di concentrarsi sul loro lavoro piuttosto che sull'interazione con il sistema.

Per approfondimenti, consultare:
- [Leggi di UX applicate a il progetto](/project_docs/07-frontend/leggi-ux.md)
- [UX del Wizard di Registrazione](/project_docs/07-frontend/ux-wizard-registrazione-paziente.md)
- [DaisyUI Documentation](https://daisyui.com/components/)
- [Filament Documentation](https://filamentphp.com/project_docs/forms)


<a id="guida-implementazione-ux-562133745e"></a>

## guida implementazione ux

Fonte `guida_implementazione_ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guida implementazione ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guida implementazione ux"
issues: []
discussions: []
module: theme
topic: guida_implementazione_ux
canonical: ../../../Themes/docs/shared-components/guida-implementazione-ux.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/guida-implementazione-ux.md


<a id="laravel-localization-guide-b482214d71"></a>

## laravel localization guide

Fonte `laravel-localization-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel localization guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel localization guide"
issues: []
discussions: []
status: draft
~~~

</details>

# Laravel Localization — Project Integration Guide

> Based on deep study of [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)

---

## Package Overview

`mcamara/laravel-localization` provides URL-based localization for Laravel. It sets `App::getLocale()` from the URL prefix (e.g., `/de`, `/it`, `/en`) and provides helpers for generating localized URLs.

## Project Configuration

### Config File: `config/laravellocalization.php`

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'de' => ['name' => 'German', 'script' => 'Latn', 'native' => 'Deutsch', 'regional' => 'de_DE'],
    'fr' => ['name' => 'French', 'script' => 'Latn', 'native' => 'français', 'regional' => 'fr_FR'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
    'ru' => ['name' => 'Russian', 'script' => 'Cyrl', 'native' => 'Pусский', 'regional' => 'ru_RU'],
],
'useAcceptLanguageHeader' => true,
'hideDefaultLocaleInURL' => false,
'localesOrder' => ['it', 'en', 'de', 'fr', 'es', 'ru'],
```

### Key Settings
- **`hideDefaultLocaleInURL`**: `false` — ALL locales appear in URL (e.g., `/it/events`)
- **`useAcceptLanguageHeader`**: `true` — detects browser language when no locale in URL
- **`httpMethodsIgnored`**: `['POST', 'PUT', 'PATCH', 'DELETE']` — POST requests are not redirected

### Middleware Registration: `bootstrap/app.php`

All 5 middleware aliases are registered:
- `localize` → `LaravelLocalizationRoutes` (sets locale from URL)
- `localizationRedirect` → `LaravelLocalizationRedirectFilter` (redirects when default locale is in URL)
- `localeSessionRedirect` → `LocaleSessionRedirect` (stores locale in session, redirects)
- `localeCookieRedirect` → `LocaleCookieRedirect` (stores locale in cookie, redirects)
- `localeViewPath` → `LaravelLocalizationViewPath` (sets view base path to locale)

## How Localization Works in This Project

### Folio Integration (Custom)

Since this project uses **Folio** (not traditional `web.php` routes), a custom middleware `SetFolioLocale` bridges the gap:

**File**: `Modules/Cms/app/Http/Middleware/SetFolioLocale.php`

**Priority logic**:
1. If user is logged in and has a saved `lang` → use that
2. If URL first segment is a supported locale → use that
3. Otherwise → use default locale (`it`)

**Applied via**: `Modules/Cms/app/Providers/FolioVoltServiceProvider.php` → registrazione dei path Folio del tema attivo e dei moduli con `SetFolioLocale`.

### URL Structure
```
http://127.0.0.1:8000/it          → Italian homepage
http://127.0.0.1:8000/en          → English homepage
http://127.0.0.1:8000/de          → German homepage
http://127.0.0.1:8000/it/events   → Italian events page
http://127.0.0.1:8000/de/events   → German events page
```

## Key Helpers

| Helper | Purpose | Example |
|---|---|---|
| `LaravelLocalization::localizeUrl('/path')` | Add current locale prefix | `/it/path` |
| `LaravelLocalization::getLocalizedURL('en')` | Get current URL in locale | `http://site/en/events` |
| `LaravelLocalization::getCurrentLocale()` | Get current locale key | `'de'` |
| `LaravelLocalization::getCurrentLocaleName()` | Get locale name | `'German'` |
| `LaravelLocalization::getCurrentLocaleNative()` | Get native name | `'Deutsch'` |
| `LaravelLocalization::getCurrentLocaleDirection()` | Get text direction | `'ltr'` |
| `LaravelLocalization::getSupportedLocales()` | Get all locales | `['it' => [...], ...]` |
| `LaravelLocalization::getLocalesOrder()` | Get ordered locales | Custom order array |
| `LaravelLocalization::getNonLocalizedURL('/it/about')` | Strip locale | `/about` |

## Language Selector Pattern

```blade
<ul>
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <li>
        <a rel="alternate" hreflang="{{ $localeCode }}"
           href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
            {{ $properties['native'] }}
        </a>
    </li>
@endforeach
</ul>
```

## Testing with Localization (Pest)

```php
// Pest.php
use Mcamara\LaravelLocalization\LaravelLocalization;

function refreshApplicationWithLocale(string $locale): void {
    /** @var \Tests\TestCase $test */
    $test = test();
    $test->tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    $test->setUp();
}

pest()->afterEach(function () {
    putenv(LaravelLocalization::ENV_ROUTE_KEY);
});

// Usage in tests:
test('it can visit the German home page', function () {
    refreshApplicationWithLocale('de');
    $response = $this->get('/de');
    $response->assertStatus(200);
});
```

## Common Pitfalls
1. **POST not working**: Localize form action URLs with `LaravelLocalization::localizeUrl()`
2. **404 with route cache**: Use `php artisan route:trans:cache` instead of `route:cache`
3. **Validation messages in wrong locale**: Localize POST URLs
4. **Folio pages**: Require `SetFolioLocale` middleware, not the standard `localize` middleware
5. **Translation files**: Must exist in `lang/{locale}/` for each supported locale

## Translation Files Location

For each supported locale, translation files must exist:
```
lang/it/  → Italian translations
lang/en/  → English translations
lang/de/  → German translations
lang/fr/  → French translations
lang/es/  → Spanish translations
lang/ru/  → Russian translations
```

Also module-specific:
```
Modules/{Module}/lang/{locale}/{resource}.php
```


<a id="module-guidelines-55018405ef"></a>

## module guidelines

Fonte `module-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module guidelines"
issues: []
discussions: []
status: draft
~~~

</details>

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
- Utilizzare la sintassi: `{project_root}/path/to/file`
- Per configurazioni specifiche del progetto, usare: `{config_path}/path/to/config`

### 4. Esempi di Codice
- Gli esempi devono essere generici
- Utilizzare nomi di variabili e classi descrittivi
- Evitare riferimenti a implementazioni specifiche
- Fornire esempi di personalizzazione

### 5. Configurazione
- Documentare le opzioni di configurazione in modo generico
- Utilizzare esempi di configurazione neutri
- Spiegare come personalizzare per progetti specifici
- Mantenere separata la documentazione specifica del progetto

## Esempi

### ❌ Non Corretto
```markdown
Il file di configurazione si trova in:
/laravel/config/<directory progetto>/database/content/pages/1.json
```

### ✅ Corretto
```markdown
Il file di configurazione si trova in:
{config_path}/database/content/pages/default.json
```

### ❌ Non Corretto
```php
$config = Config::get('<nome progetto>.homepage');
```

### ✅ Corretto
```php
$config = Config::get('{project_name}.homepage');
```

## Manutenzione

### Revisione della Documentazione
- Verificare regolarmente l'assenza di riferimenti specifici al progetto
- Aggiornare gli esempi per mantenerli generici
- Assicurarsi che la documentazione rimanga riutilizzabile
- Mantenere aggiornati i placeholder e le variabili

### Gestione dei Collegamenti
- Utilizzare collegamenti relativi
- Evitare URL hardcoded
- Mantenere una struttura di collegamenti coerente
- Documentare le dipendenze tra moduli in modo generico

## Override dei Template FrontOffice
I template del FrontOffice possono essere sovrascritti in un tema personalizzato utilizzando il percorso generico:
```
<laravel_base>/Themes/<ThemeName>/resources/views/components/sections/header.blade.php
```
I dati dell'header (titolo, link, logo, ecc.) sono recuperati da:
```
<laravel_base>/config/local/<project_key>/database/content/sections/1.json
```
**Nota**: la directory `database` deve essere tutto minuscolo.

Modifica il file `header.blade.php` in questa posizione per personalizzare l'header del FrontOffice.

## Collegamenti Bidirezionali
- [README](../../README.md) - Documentazione principale del modulo
- [Architettura](raccolta-architettura.md#architecture-177dd4024e) - Architettura del modulo
- [Struttura](structure.md) - Struttura del modulo
- [Namespace](namespace-moduli-laravel-<nome progetto>.md) - Convenzioni namespace
- [Case Sensitivity](raccolta-funzionalita-parte-a.md#case-sensitivity-percorsi-moduli-0558c5095c) - Gestione case sensitivity
- [Frontoffice](raccolta-funzionalita-parte-c.md#frontoffice-7cbe5b69bf) - Documentazione frontend
- [Componenti](raccolta-interfaccia-parte-a.md#components-000ec40866) - Componenti disponibili

## Vedi Anche
- [Modulo Xot](../xot/project_docs/README.md) - Linee guida generali
- [Modulo UI](../ui/project_docs/README.md) - Componenti di interfaccia
- [Modulo Theme](../theme/project_docs/README.md) - Gestione temi
- [Convenzioni Naming](../../../../docs/project/standards/file_naming_conventions.md) - Standard naming
- [Documentazione Laravel](https://laravel.com/docs) - Documentazione ufficiale
- [Best Practices](https://laravel.com/project_docs/11.x/best-practices) - Best practices Laravel


<a id="module-guidelines-0cdbe3ac06"></a>

## module guidelines

Fonte `module_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module guidelines"
issues: []
discussions: []
module: theme
topic: module_guidelines
canonical: ../../../Themes/docs/shared-components/module-guidelines.md
status: superseded
superseded_by: modulelines.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/module-guidelines.md


<a id="modules-integration-reference-d3e4311202"></a>

## modules integration reference

Fonte `modules-integration-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "modules integration reference"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modules integration reference"
issues: []
discussions: []
status: draft
~~~

</details>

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
├── XotBaseServiceProvider
├── XotData (configuration)
└── Shared utilities

Cms (Content Management)
├── Page system
├── Block system
├── Content resolution
└── Theme integration

Lang (Localization)
├── Translation system
├── LaravelLocalization integration
├── Translation files
└── Multi-language support

Tenant (Multi-tenancy)
├── Tenant isolation
├── Config management
├── Model resolution
└── Module registration

Meetup (Main Module)
├── Event management
├── Registration
├── Business logic
└── Theme-specific features

User (User Management)
├── Authentication
├── User types
├── Profiles
└── Teams

Other Modules
├── Activity (logging)
├── Gdpr (compliance)
├── Geo (geolocation)
├── Media (file management)
├── Notify (notifications)
├── Seo (SEO optimization)
└── UI (shared components)
```

## Module Integration Points

### 1. Xot Module (Core Engine)

**Purpose:** Provides base classes and shared functionality for all modules.

**Key Components:**

#### XotBaseServiceProvider
```php
// Base class for all module service providers
class XotBaseServiceProvider extends ServiceProvider
{
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;

    // Auto-registers module
    // Loads migrations
    // Loads routes
    // Loads views
}
```

#### XotData
```php
// Central configuration data object
class XotData extends Data implements Wireable
{
    public string $main_module = 'Meetup';
    public string $pub_theme = 'Meetup';
    public string $primary_lang = 'it';
    public bool $register_pub_theme = false;
    // ... more config

    // Methods
    public function getUserClass(): string;
    public function getTeamClass(): string;
    public function getProfileClass(): string;
    public function getPubThemeViewPath(string $key): string;
}
```

#### Base Classes
- `XotBaseModel` - Base for all models
- `XotBaseResource` - Base for Filament resources
- `XotBaseWidget` - Base for Filament widgets
- `XotBasePage` - Base for Filament pages

**Integration Pattern:**
All modules extend Xot base classes:
```php
// In any module
class Page extends BaseModelLang  // Lang module extends Xot
{
    // Inherits from XotBaseModel via BaseModelLang
}
```

### 2. Cms Module (Content Management)

**Purpose:** Manages pages, blocks, and content resolution.

**Key Integration Points:**

#### With Xot
```php
// Extends Xot base classes
class CmsServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Cms';
}

class Page extends BaseModelLang  // From Lang module
{
    use HasBlocks;  // Cms trait
    use SushiToJsons;  // Tenant module
}
```

#### With Tenant
```php
// Config storage via TenantService
class FooterData extends Data
{
    public static function make(): self
    {
        $data = TenantService::getConfig('appearance');
        return self::from($data);
    }
}
```

#### With Theme
```php
// Theme registration
public function registerNamespaces(string $theme_type): void
{
    $theme = $xot->{$theme_type};  // 'pub_theme'
    $theme_path = 'Themes/'.$theme;

    // Register view namespace
    view()->addNamespace($theme_type, $theme_path.'/resources/views');

    // Load translations
    $this->loadTranslationsFrom($theme_path.'/lang', $theme_type);
}
```

#### With Lang
```php
// Translation support
class Page extends BaseModelLang
{
    public $translatable = [
        'title',
        'blocks',
        'content_blocks',
    ];
}
```

**Content Resolution Flow:**
```
Request → Folio Route → [slug].blade.php
    ↓
GetPageAction
    ├→ Try dynamic model (Event, etc.)
    ├→ Try CMS page (container.slug)
    └→ Fallback to container.view
    ↓
content-resolver.blade.php
    ├→ Render model view
    ├→ Render CMS blocks
    └→ Show 404
```

### 3. Lang Module (Localization)

**Purpose:** Provides translation infrastructure.

**Key Components:**

#### Translation System
```php
// Base model for translatable models
class BaseModelLang extends BaseModel
{
    use HasTranslations;  // Spatie Translatable

    public $translatable = [];

    public function getTranslation(string $key, string $locale)
    {
        // Returns translated value
    }
}
```

#### LaravelLocalization Integration
```php
// Locale detection
$locale = LaravelLocalization::getCurrentLocale();
$supportedLocales = config('laravellocalization.supportedLocales');
```

#### Translation Files
```
Modules/{Module}/lang/{locale}/{file}.php
Themes/{Theme}/lang/{locale}/{file}.php
```

**Integration Pattern:**
```php
// Model with translations
class Page extends BaseModelLang
{
    public $translatable = ['title', 'blocks'];

    // Usage
    $page->getTranslation('title', 'it');  // Italian
    $page->getTranslation('title', 'en');  // English
}
```

### 4. Tenant Module (Multi-tenancy)

**Purpose:** Provides tenant isolation and config management.

**Key Components:**

#### TenantService
```php
class TenantService
{
    public static function getName(): string;
    public static function config(string $key, $default = null);
    public static function saveConfig(string $name, array $data);
    public static function modelClass(string $name): ?string;
    public static function model(string $name): Model;
    public static function trans(string $key): string;
}
```

#### Config Resolution
```
Request → TenantService::getName()
    ↓
Tenant: laravelpizza
    ↓
Config: config/local/laravelpizza/{config}.php
```

#### SushiToJsons Trait
```php
// JSON file storage instead of database
trait SushiToJsons
{
    protected function getJsonFile(): string
    {
        return database_path('data/' . static::class . '.json');
    }

    protected function loadExistingData(): array
    {
        return json_decode(file_get_contents($this->getJsonFile()), true);
    }
}
```

**Integration Pattern:**
```php
// Config storage
$config = ['appearance' => ['footer' => $data]];
TenantService::saveConfig('appearance', $config);

// Config retrieval
$config = TenantService::getConfig('appearance');
$footer = $config['footer'];
```

### 5. Meetup Module (Main Module)

**Purpose:** Contains business logic for meetup functionality.

**Key Integration Points:**

#### With Cms
```php
// Event model can be resolved dynamically
class GetPageAction
{
    private function loadDynamicModel(string $container0, string $slug0): ?object
    {
        $knownMappings = [
            'events' => 'Modules\\Meetup\\Models\\Event',
        ];

        return $this->queryModel($knownMappings[$container0], $slug0);
    }
}
```

#### With Xot
```php
// Extends base classes
class Event extends BaseModelLang
{
    use SushiToJsons;

    // Inherits XotBaseModel functionality
}
```

#### With Lang
```php
// Translatable fields
class Event extends BaseModelLang
{
    public $translatable = [
        'title',
        'description',
        'location',
    ];
}
```

#### With Theme
```php
// Theme provides views for Event
pub_theme::components.blocks.events.detail
```

### 6. User Module (User Management)

**Purpose:** Authentication and user management.

**Key Integration Points:**

#### With Xot
```php
// User contracts
interface UserContract
{
    public function hasRole(string $role): bool;
    public function hasPermission(string $permission): bool;
}
```

#### With Tenant
```php
// Tenant-aware user types
class User extends BaseModelLang
{
    public function getChildTypes(): array
    {
        return [
            'admin' => Modules\User\Models\Admin::class,
            'organizer' => Modules\User\Models\Organizer::class,
            'attendee' => Modules\User\Models\Attendee::class,
        ];
    }
}
```

#### With Cms
```php
// Page middleware based on user type
'events.edit' => [
    'auth',
    'Modules\\User\\Http\\Middleware\\EnsureUserHasType:organizer'
]
```

## Theme Integration

### Theme Registration Flow

```
1. ThemeServiceProvider registers
   ↓
2. CmsServiceProvider detects pub_theme
   ↓
3. Registers namespaces:
   - pub_theme:: (theme views)
   - cms:: (CMS views)
   - {module}:: (module views)
   ↓
4. Loads translations:
   - Themes/{theme}/lang/
   - Modules/{module}/lang/
   ↓
5. Registers anonymous components
```

### View Resolution Priority

```
1. Theme specific (pub_theme::components.hero)
2. CMS default (cms::components.blocks.hero)
3. Module specific (meetup::components.blocks.hero)
4. Fallback to default
```

### Asset Management

```
Vite Build Process:
1. npm run build (in theme directory)
2. Compiles resources/css/app.css
3. Compiles resources/js/app.js
4. Outputs to public/
5. niente `npm run copy` (dismesso: symlink): `public_html/themes/<Tema>` è un symlink a `laravel/Themes/<Tema>/public` (es. `public_html/themes/Meetup` → `Themes/Meetup/public`)
```

## Common Integration Patterns

### Pattern 1: Extending Base Classes

```php
// ALWAYS extend from module's BaseModel
class Page extends BaseModelLang  // From Lang module
{
    // BaseModelLang extends XotBaseModel
}

// NEVER extend XotBaseModel directly
class Page extends XotBaseModel  // ❌ WRONG
```

### Pattern 2: Using TenantService

```php
// Always use TenantService for tenant-aware operations
$config = TenantService::getConfig('xra');
$tenant = TenantService::getName();
$model = TenantService::model('user');
```

### Pattern 3: Translation Usage

```php
// Use translation functions
__('pub_theme::home.title')
__('meetup::events.list.title')

// Get translated model property
$page->getTranslation('title', 'it')
```

### Pattern 4: Dynamic Model Resolution

```php
// Via GetPageAction
$resolvePageAction = app(GetPageAction::class);
$pageData = $resolvePageAction->execute('events', 'event-slug');

// Via container0_model_map config
'events' => 'Modules\\Meetup\\Models\\Event'
```

### Pattern 5: Block System

```php
// In page JSON
{
  "blocks": [
    {
      "type": "events-list",
      "data": {
        "view": "pub_theme::components.blocks.events.list",
        "query": {
          "model": "Modules\\Meetup\\Models\\Event",
          "scopes": ["published"],
          "limit": 6
        }
      }
    }
  ]
}

// Rendered via BlockData
@include($block->view, $block->data)
```

## Module Dependencies

### Xot
- **Depends on:** Nothing (core module)
- **Used by:** All modules

### Cms
- **Depends on:** Xot, Lang, Tenant
- **Used by:** All modules (for pages/blocks)

### Lang
- **Depends on:** Xot
- **Used by:** All modules (for translations)

### Tenant
- **Depends on:** Xot
- **Used by:** All modules (for config/storage)

### Meetup
- **Depends on:** Xot, Lang, Tenant, Cms
- **Used by:** Theme (for business logic)

### User
- **Depends on:** Xot, Lang, Tenant
- **Used by:** All modules (for auth)

### Other Modules
- **Depends on:** Xot, Lang, Tenant, (Cms if needed)
- **Used by:** As needed

## Service Provider Load Order

```
1. XotServiceProvider (core)
2. TenantServiceProvider (infrastructure)
3. LangServiceProvider (infrastructure)
4. CmsServiceProvider (content)
5. Module ServiceProviders (business logic)
6. ThemeServiceProvider (frontend)
```

## Configuration Flow

```
Request
  ↓
XotData::make()
  ↓
TenantService::getConfig('xra')
  ↓
config/local/{tenant}/xra.php
  ↓
Module configurations
  ↓
Theme registration
```

## Key Files Reference

### Configuration
- `config/local/{tenant}/xra.php` - Main configuration
- `config/local/{tenant}/database.php` - Database connections
- `config/laravellocalization.php` - Localization config

### Module Providers
- `Modules/Xot/app/Providers/XotServiceProvider.php`
- `Modules/Cms/app/Providers/CmsServiceProvider.php`
- `Modules/Cms/app/Providers/FolioVoltServiceProvider.php`
- `Modules/Lang/app/Providers/LangServiceProvider.php`
- `Modules/Tenant/app/Providers/TenantServiceProvider.php`
- `Themes/{theme}/app/Providers/ThemeServiceProvider.php`

### Core Classes
- `Modules/Xot/app/Datas/XotData.php`
- `Modules/Tenant/app/Services/TenantService.php`
- `Modules/Cms/app/Actions/GetPageAction.php`
- `Modules/Cms/app/Datas/BlockData.php`
- `Modules/Lang/app/Models/BaseModelLang.php`
- `Modules/Cms/app/Models/Traits/HasBlocks.php`

### Theme Files
- `Themes/{theme}/vite.config.js`
- `Themes/{theme}/package.json`
- `Themes/{theme}/resources/views/layouts/app.blade.php`
- `Themes/{theme}/resources/views/layouts/main.blade.php`
- `Themes/{theme}/resources/views/components/blocks/content-resolver.blade.php`

## Debugging Integration Issues

### Issue 1: Module Not Loading

**Symptoms:** Module not available, classes not found

**Debug:**
```bash
php artisan module:list
```

**Fix:**
```bash
php artisan module:enable {ModuleName}
```

### Issue 2: Theme Not Registered

**Symptoms:** Views not found, namespace errors

**Debug:**
```php
dump(config('xra.pub_theme'));
dump(XotData::make()->pub_theme);
```

**Fix:**
- Check ThemeServiceProvider is registered
- Check `register_pub_theme` is true in xra.php
- Clear config cache

### Issue 3: Config Not Loading

**Symptoms:** Config returns defaults, not tenant values

**Debug:**
```php
dump(TenantService::getName());
dump(TenantService::getConfig('xra'));
```

**Fix:**
- Verify tenant config file exists
- Check server name matches tenant name
- Clear config cache

### Issue 4: Translations Not Working

**Symptoms:** English text on Italian page

**Debug:**
```php
dump(app()->getLocale());
dump(__('pub_theme::home.title'));
```

**Fix:**
- Verify translation file exists
- Check locale is set correctly
- Clear cache

### Issue 5: Block Query Fails

**Symptoms:** Dynamic query returns empty

**Debug:**
```php
$queryConfig = [
    'model' => 'Modules\\Meetup\\Models\\Event',
    'scopes' => ['published'],
];
$action = app(GetBlockQueryAction::class);
$result = $action->execute($queryConfig);
dump($result);
```

**Fix:**
- Verify model class exists
- Check scope methods exist
- Remove restrictive scopes for testing

## Performance Optimization

### 1. Eager Load Relationships
```php
// In block query
'scopes' => ['withVenue', 'withSpeakers']
```

### 2. Cache Tenant Config
```php
// XotData::make() already caches instance
private static ?self $instance = null;
```

### 3. Cache Block Results
```php
// Cache query results
$cacheKey = 'block:' . $type . ':' . md5(json_encode($data));
$cached = cache($cacheKey);
```

### 4. Optimize View Loading
```php
// Use anonymous components
Blade::anonymousComponentPath($path);
Blade::anonymousComponentNamespace($namespace, $path);
```

## Security Considerations

### 1. Tenant Isolation
- Each tenant has separate config
- Database connections are tenant-specific
- Models are tenant-aware

### 2. Middleware Protection
- Page-specific middleware
- User type checking
- Auth verification

### 3. Input Validation
- Block data validation
- Query parameter sanitization
- View path validation

### 4. Access Control
- User roles and permissions
- Model policies
- Resource policies

## Migration Patterns

### Adding New Module

1. Create module structure
2. Extend Xot base classes
3. Register service provider
4. Add configuration
5. Create models (extending BaseModelLang)
6. Add routes
7. Create tests

### Adding New Theme

1. Create theme directory
2. Create ThemeServiceProvider
3. Configure in xra.php
4. Create layout components
5. Create block components
6. Add translations
7. Test all modules

### Converting Database to JSON

1. Export existing data
2. Create JSON files
3. Add SushiToJsons trait
4. Remove database tables
5. Update models
6. Test functionality

This reference provides a comprehensive understanding of how all modules integrate with each other and with the theme system in the LaravelPizza project.


<a id="philosophy-religion-cbc0b11f52"></a>

## Cms philosophy, religion e zen

Fonte `philosophy-religion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms philosophy, religion e zen"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-10-25
qmd: "cms philosophy religion dogmi pagine sezioni blocchi"
issues: []
discussions: []
status: draft
~~~

</details>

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

### 3. Blocks
- Atomic rendering units with type + data + view mapping
- Each block instance: `{type, data, view, slug?, side?, active?}`
- Data is heterogeneous JSON, validated only at render time
- Views are Blade or Volt components (auto-detection of Livewire reactivity)
- Single responsibility: render one piece of UI given structured input

**Why this matters**: The trinity ensures flexibility without collapse. Pages set structure, Sections enable reuse, Blocks enable composition. Each layer is independent—missing a section doesn't break the page; swapping a block type doesn't require migration.

---
## Filosofia: Headless CMS Principles

### Content and Presentation are Divorced

The CMS owns **data structure and semantics**. The Theme owns **layout, CSS, and JavaScript**.

```
┌─────────────────────────────────────────┐
│ CMS (Cms Module)                        │
│ ├─ JSON schema (blocks, fields, zones)  │
│ ├─ Translation layers                   │
│ ├─ Database models (Page, Section)      │
│ └─ Admin UI (Filament)                  │
└──────────────────┬──────────────────────┘
                   │ JSON payload
                   ▼
┌─────────────────────────────────────────┐
│ Theme (e.g., Themes/Sixteen)            │
│ ├─ Blade/Volt components for blocks     │
│ ├─ Tailwind CSS for styling             │
│ ├─ Alpine/Livewire for interactivity    │
│ └─ Responsive grid, typography, UX      │
└─────────────────────────────────────────┘
```

This split means:
- Swap themes without touching content.
- Swap block implementations without migrating data.
- Multiple tenants, one CMS model.

### Block-Based Composition

Every page is an **array of blocks**, not a monolithic template.

Each block is a **form-like data object** describing: *what* it displays and *how* to fetch it.

```json
{
  "type": "hero",
  "data": {
    "heading": "Benvenuti a FixCity",
    "subheading": "Segnalate i problemi, risolvete la città",
    "image": "hero.jpg",
    "cta": { "text": "Inizia", "url": "/report" }
  },
  "view": "pub_theme::components.blocks.hero",
  "active": true
}
```

No Blade hardcoding. No controller logic polluting content. Data in, HTML out.

### Dynamic Query Resolution

Blocks can fetch **live data** at render time via a `query` key:

```json
{
  "type": "recent_events",
  "data": {
    "query": {
      "model": "Modules\\Meetup\\Models\\Event",
      "method": "published",
      "limit": 5
    }
  },
  "view": "pub_theme::components.blocks.event_list"
}
```

The `ResolveBlockQueryAction` executes the query and merges results into `data`. This keeps content static while binding to live database content. **Static structure, dynamic payload.**

### Translation and Localization

Pages, Sections, and PageContent use **Spatie Translatable** pattern:

- Fields marked `translatable = ['title', 'blocks', ...]` store JSON-per-locale.
- Reads auto-detect active locale via `XotData::primary_lang`.
- Blade rendering: `{{ $page->getTranslation('blocks', 'it') }}` or implicit via `getBlocks()`.
- Admin edits multi-language in a single Filament tab.

**Single source of truth per locale**, no duplication logic.

---

## Politica: Publishing, Drafting, Versioning

### Current State

**No native draft/published distinction exists yet.** All records in the database are treated as live.

- Soft deletes (`deleted_at`) provide removal history.
- `created_by`, `updated_by`, `deleted_by` track audit trail.
- Middleware can gate pages: `middleware: ['auth', 'verified']` stored in JSON.

### Future Road

1. **Draft/Published States**: Add `status` column (draft, published, archived) and filter on render.
2. **Versioning**: Store version snapshots in JSON history or separate `PageVersion` table.
3. **Scheduled Publishing**: Add `published_at` datetime for future releases.
4. **Rollback**: Version history enables revert to prior state.

For now, **assume all database records are live**. Use Filament policies to control who edits.

---

## Scopo: FixCity Content Governance

The Cms module enables **content-driven governance** for the FixCity platform, specifically for civic pages (Design Comuni parity).

**What it solves:**
- Avoid hardcoding 50+ municipal pages in Blade files.
- Allow non-developers to edit page content via Filament without touching code.
- Separate Design Comuni CSS/layout (Theme) from content structure (CMS).
- Route homepage, FAQs, and service pages without static controller code.

**What it doesn't do:**
- Provide a WYSIWYG page builder UI (admin uses structured Filament forms).
- Support media library management (relies on Theme for image paths).
- Handle comments or user-generated content (out of scope).

---

## Zen: The Essence of Content Freedom

**Zen is simplicity married to power.**

The CMS achieves zen through:

1. **Single Source of Truth**: JSON (local dev) or database (production). No dual-sync nightmare.
2. **Composability Without Constraint**: Blocks are just objects. No widget registry, no schema validation at DB layer. Freedom to experiment.
3. **Separation of Concerns**: CMS owns structure; Theme owns beauty. Neither bleeds into the other.
4. **Reversibility**: JSON-stored blocks can be read, modified, or regenerated by migrations or actions without losing intent.
5. **Clarity**: A page is literally just a list of blocks and some metadata. No magic, no hidden nesting.

The zen breaks when:
- Blocks are tightly coupled to views (type string + view reference = fragile).
- Middleware complexity grows without per-block guards.
- Query resolution is misused for business logic instead of data fetching.

---

## Librerie Da Installare

### Already Included

- **Spatie Translatable**: I18n for model fields.
- **Spatie Data**: Type-safe DTOs (`BlockData`, `ResolvePageData`).
- **Spatie QueueableAction**: Long-running operations (not yet used heavily; ready for future import of large datasets).
- **Sushi**: In-memory models from closures (used for virtual `Conf` model).
- **Filament**: Admin panel for Cms resource management.

### Recommended for Future Enhancement

1. **Spatie Ignition / Filament Debugbar**
   - Enhanced debug views in Filament.
   - Helps diagnose block resolution failures.

2. **Laravel Scout + Meilisearch / Algolia**
   - Full-text search across pages and sections.
   - Critical for municipal site search (e.g., finding service pages by keyword).

3. **Spatie Sluggable**
   - Auto-generate slug from title (currently manual).
   - Prevents slug collisions.

4. **Spatie MediaLibrary** (Optional)
   - Attach images/documents to Pages and Blocks.
   - Handles CDN proxying, resizing.
   - More complex than needed for static theme images; worth evaluating.

5. **TinyMCE / Markdown Editor in Filament**
   - Rich-text editing for block data (currently plain JSON input).
   - UX win for content teams.

6. **Laravel Horizon / Telescope**
   - Monitor QueueableAction jobs and block query resolution.
   - Essential in production.

---

## Future Implementazioni

### Multilingual Content (Scheduled)
- Extend `translatable` fields to all block zones.
- Admin UI: separate tab per language with full block builder.
- Runtime: route-based locale detection in Folio middleware.

### Content Scheduling
- Add `published_at` (datetime) to Pages and Sections.
- Filament action: "Schedule Publish".
- Middleware: `whereDate('published_at', '<=', now())` before render.
- Bonus: `expired_at` for archive.

### Block Revision History
- Store JSON snapshots in `page_revisions` table on each save.
- Filament modal: "View Changes" showing before/after diffs.
- Revert capability for accidental deletions.

### CDN Asset Pipeline
- Move block images to CDN (S3, Cloudinary).
- Query parameters in Filament: `?resize=400x300&quality=80`.
- Lazy-load images in Theme with Alpine.

### Permission-Based Block Visibility
- Add `visibility` field: public, authenticated, role-based.
- BlockData honors visibility at render time.
- Filament select: "Show to: Public / Staff / Admins".

### A/B Testing Blocks
- Variant field: `variant_id`, `variant_percentage`.
- HashId-based traffic split in Session/Cookie.
- Metrics: clicks, conversions per variant.

---

## Competitors & Inspirations

### Statamic
- **Philosophy match**: File-based content, field-driven forms.
- **Differs**: Statamic is monolithic; Cms is modular within Laravel.
- **Lesson**: Statamic's tag syntax is powerful; Cms uses Data objects instead.

### Filament
- **Philosophy match**: Admin UI as a first-class concern.
- **Differs**: Filament manages models; Cms is one use case of Filament.
- **Lesson**: Form field composition (repeaters, builders) informs block structure.

### Strapi
- **Philosophy match**: Headless CMS, JSON REST API, multi-tenant.
- **Differs**: Strapi is a standalone service; Cms is embedded in Laravel app.
- **Lesson**: Strapi's permission matrix (field-level, user-role) should inspire future Cms policies.

### Sanity
- **Philosophy match**: Portable text (nested blocks), single schema per type.
- **Lesson**: Schema as code (TS/JSON) beats UI-driven schema definition.

### WordPress with Gutenberg
- **Philosophy match**: Block-based content editing.
- **Differs**: Gutenberg is UI-first; Cms is data-first.
- **Lesson**: Gutenberg's nested blocks (columns > paragraphs) vs. Cms flat array. Evaluate nesting for future.

### Laravel Nova
- **Philosophy match**: Admin UI built on Laravel models.
- **Differs**: Nova resource-centric; Cms is content-centric.
- **Lesson**: Nova's field validation could replace current lenient JSON approach.

**Synthesis**: The Cms module is a **Laravel-native headless CMS** inspired by Statamic's content philosophy and Filament's admin UX, with a flat block model (not Gutenberg's nesting yet) and QueueableAction integration for data fetching.

---

## Best Practices

1. **Name slugs consistently**: Use kebab-case, namespace them (`container.slug`). Example: `comuni.homepage`, `comuni.faq`, `events.detail`.

2. **Store immutable data in blocks**: Prefer `query` over static copies. If an event date changes, fetch live. If branding changes, fetch live.

3. **Keep block data schemas small**: One responsibility per block. A `hero` block should only hold heading, subheading, image, CTA. Not a full page.

4. **Translate at the field level, not the block level**: Let Spatie Translatable handle i18n. Don't store duplicate blocks per language.

5. **Use Volt components for interactive blocks**: If a block needs state (filters, pagination), use Volt. Blade is for static rendering.

6. **Leverage Filament repeaters for block arrays**: Admin creates 10 blocks in one form; Filament serializes to JSON automatically.

7. **Test block resolution with factories**: Write Pest tests for Pages with various block configurations. Catch missing views early.

8. **Profile block queries**: Use `DB::listen()` in tests to ensure block queries don't N+1.

9. **Version your block schema**: If you change a block's data structure, document the migration (future: add to `page_versions`).

10. **Use middleware sparingly**: Guard pages with auth, not individual blocks. Blocks should be theme-agnostic; access control belongs to the Page.

---

## Bad Practices

1. **Storing logic in block data**
   - ❌ `{ "type": "filter", "data": { "query_builder_code": "...PHP..." } }`
   - ✅ `{ "type": "filter", "data": { "query": { "model": "Event", "method": "upcoming" } } }`

2. **Duplicating content across languages in the DB**
   - ❌ Creating separate Page records per language.
   - ✅ Using Spatie Translatable JSON columns (one record, multiple languages).

3. **Hardcoding block types in the controller**
   - ❌ `if ($block['type'] === 'hero') { ... }`
   - ✅ Delegating to `BlockData->view` and Blade/Volt dispatch.

4. **Storing HTML in block data**
   - ❌ `{ "data": { "content": "<p>Escaped HTML...</p>" } }`
   - ✅ `{ "data": { "content": "Plain text or Markdown", "view": "..." } }`

5. **Ignoring N+1 queries in block resolution**
   - ❌ `foreach ($blocks as $block) { $block->query(); }` (10 queries per page).
   - ✅ Batch-load via eager loading or single query with `take()` limits.

6. **Mixing CMS content with theme variables**
   - ❌ Passing `$tailwind_classes` from block data to Blade.
   - ✅ CSS classes in Blade/component context, not data.

7. **Creating "god blocks" that do everything**
   - ❌ A single block type for hero, features, testimonials.
   - ✅ One block type per UI pattern.

8. **Not validating block data in factories**
   - ❌ Creating factory records with invalid `view` references.
   - ✅ Assert view exists in factory and tests.

---

## False Friends: Common Pitfalls

### N+1 Queries in Block Rendering

**Trap**: `foreach ($page->getBlocks() as $block)` and inside loop, `$block->query()` fires separately.

```php
// ❌ N+1 disaster
$page = Page::first();
foreach ($page->getBlocks() as $block) {
    if ($block->data['query']) {
        app(ResolveBlockQueryAction::class)->execute($block->data['query']);
    }
}
```

**Fix**: Resolve all queries in bulk or cache them.

```php
// ✅ Eagerly resolved during BlockData construction
$blocks = $page->getBlocks(); // All queries resolved in constructor
```

### Nested Blocks Complexity

Current design is **flat arrays** of blocks. Adding nesting (columns > rows > blocks) will require:
- New schema validation.
- Recursive rendering in Blade.
- Filament builder UI becomes complex.

**Don't introduce nesting unless you have a clear use case.** It sounds elegant but compounds admin UX and query resolution.

### Middleware Per-Block

Pages store middleware at the page level; blocks don't have individual guards. Attempting to add per-block middleware:

```php
// ❌ Tempting but complicates resolution
$page->blocks = [
    { "type": "..." },
    { "type": "...", "middleware": ["verified"] } // Blocks can't gate themselves
];
```

**Keep it simple**: If a block should only appear for verified users, gate the page. If you need conditional visibility, use `BlockData->active` flag set by controller logic, not configuration.

### Dynamic Queries as Business Logic

The `query` system is for **data fetching**, not **computation**.

```php
// ❌ Misusing query for business logic
"query": {
    "code": "return Event::where('user_id', auth()->id())->get();"
}

// ✅ Query for simple model lookups
"query": {
    "model": "Event",
    "method": "published",
    "limit": 10
}
```

If you need conditional filtering (user-specific data), resolve it in the controller and pass to the block view, not in block JSON.

### Over-Translating

Spatie Translatable is powerful but don't translate every field:

```php
// ❌ Excessive translatable fields
translatable = [
    'title', 'description', 'blocks', 'sidebar_blocks', 'footer_blocks',
    'metadata', 'seo_title', 'seo_description', 'og_image'
];

// ✅ Translate user-visible content only
translatable = ['title', 'description', 'blocks'];
// Store SEO metadata separately in config or use XotData
```

Large translatable payloads bloat the JSON column. Keep it focused on content.

---

## Come Usarlo: Creating Pages and Blocks

### Step 1: Create a Page via Filament

1. Navigate to **Admin > CMS > Pages**.
2. Click **Create Page**.
3. Fill in:
   - **Title** (translatable): "Richieste di Intervento"
   - **Slug**: `comuni.richieste`
   - **Description**: "Segnalate le problematiche della città"
   - **Middleware** (JSON array): `["auth", "verified"]` (optional)
4. **Content Blocks** (repeater):
   - Add block 1: Type = `hero`, View = `pub_theme::components.blocks.hero`, Data = `{ "heading": "...", "subheading": "..." }`
   - Add block 2: Type = `cta`, View = `pub_theme::components.blocks.cta`, Data = `{ "text": "Inizia", "url": "/report" }`
5. **Sidebar Blocks** (repeater): (optional, same structure)
6. **Footer Blocks** (repeater): (optional, same structure)
7. Click **Save**.

### Step 2: Create a Block Component in Theme

In `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`:

```blade
@props(['block'])

<section class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">
            {{ $block->data['heading'] ?? '' }}
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            {{ $block->data['subheading'] ?? '' }}
        </p>
        @if(isset($block->data['cta']))
            <a href="{{ $block->data['cta']['url'] }}" class="btn btn-primary">
                {{ $block->data['cta']['text'] }}
            </a>
        @endif
    </div>
</section>
```

### Step 3: Render the Page in a Folio Template

In `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`:

```blade
<?php use function Laravel\Folio\{name, middleware};
use Modules\Cms\Actions\ResolvePageAction;

name('page');
middleware(\Modules\Cms\Http\Middleware\PageSlugMiddleware::class);
?>

<x-layouts.app>
    @php
        $page = app(ResolvePageAction::class)->execute(request()->route('container'), request()->route('slug'));
        // $page->pageSlug, $page->renderMode, $page->item
    @endphp

    @if ($page->renderMode === 'cms')
        <x-cms::page :slug="$page->pageSlug" />
    @else
        <!-- Handle model rendering -->
    @endif
</x-layouts.app>
```

The `x-cms::page` component iterates blocks and dispatches to their views.

### Step 4: Test Rendering

Visit `/it/comuni/richieste` in the browser. The middleware guards are applied, blocks are resolved, and the theme renders them.

---

## Come Installarlo

### Prerequisites

- Laravel 13+ application with Laraxot module structure.
- Filament 5+ installed.
- Database migrations run.
- Spatie packages already installed (Translatable, Data).

### Installation Steps

1. **Publish module config** (if needed):
   ```bash
   php artisan vendor:publish --tag=cms-config
   ```

2. **Run migrations**:
   ```bash
   php artisan migrate
   ```

3. **Publish Filament resources**:
   ```bash
   php artisan filament:install
   ```

4. **Register Filament resource** (should auto-register via service provider):
   - If not auto-registered, add to your Filament config:
   ```php
   'resources' => [
       Modules\Cms\Filament\Resources\PageResource::class,
       Modules\Cms\Filament\Resources\SectionResource::class,
   ],
   ```

5. **Seed sample data** (optional):
   ```bash
   php artisan db:seed --class=Modules\\Cms\\Database\\Seeders\\CmsSeeder
   ```

6. **Create a theme or use existing**:
   - Ensure block components exist in theme views.
   - Example: `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`.

7. **Set up Folio routes**:
   - Create Folio page template: `Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php`.
   - Use middleware: `PageSlugMiddleware`.

8. **Test**:
   ```bash
   php artisan tinker
   >>> $page = \Modules\Cms\Models\Page::first();
   >>> $page->getBlocks(); // Should return BlockData instances
   ```

### Configuration

- **Multi-tenancy**: If using tenants, seed per-tenant pages in seeder or migrate with `--tenant` flag.
- **Locales**: Configure primary language in `config('xot.primary_lang')` (default: 'it').
- **Asset URLs**: Update block view paths to match your theme structure.

---

## Coverage Analysis

### What's Well-Covered

- **Models**: Page, Section, PageContent, Conf, Menu, Module, Attachment—all defined with factories.
- **Actions**: 10+ actions for resolving pages, blocks, queries, and theme metadata.
- **Traits**: `HasBlocks` (core block interface), `SushiToJsons` (virtual JSON models), `BaseTreeModel` (hierarchical support).
- **Data Classes**: BlockData, ResolvePageData, BlockData, ThemeData—fully typed DTOs.
- **Filament Resources**: Page, Section, PageContent, Menu, Module, Conf—all have admin panels.

### What's Missing or Under-Implemented

1. **Draft/Published States**: No published_at or status enum. All DB records are live.
2. **Versioning**: No `page_revisions` table or rollback capability.
3. **API Endpoints**: No REST API for headless consumption (could use Filament API or Laravel API Resources).
4. **Full-Text Search**: No Scout integration; search across pages would require raw LIKE queries.
5. **Block Validation Schema**: No JSON schema validation; block data is accepted as-is.
6. **Audit Trail UI**: Audit fields (`created_by`, `updated_by`) exist but not exposed in Filament.
7. **Media Library**: No built-in media picker; image URLs stored as strings in block data.
8. **Test Coverage**: Story files mention 0% coverage; needs Pest test suite expansion.

### Recommended Coverage Priorities

1. Write Pest tests for `ResolvePageAction` with various slug fallback scenarios.
2. Add block resolution tests: missing views, malformed queries.
3. Test translatable field switching (locale detection).
4. Integration test: Folio render end-to-end.
5. Admin tests: Filament form submission, validation, and policy enforcement.

---

## Summary

The Cms module is a **lean, composable content management system** embedded in Laravel. It separates content (JSON data) from presentation (Theme components) and enables non-developers to compose pages from reusable blocks via Filament.

**Strength**: Simplicity. A page is a list of blocks; a block is type + data + view. No magical nesting, no rigid schema.

**Weakness**: Lacks versioning, drafting, and API layer for headless consumption. Future iterations should add these.

**Best suited for**: Municipal websites (Design Comuni), landing pages, and content-driven sites where SEO and multi-language are critical.

**Not suited for**: E-commerce product pages (use catalog models), user-generated content (no comment systems), or real-time collaborative editing (no CRDT or conflict resolution).

---

**Author**: CMS Module Analysis
**Date**: 2026-09-06
**Status**: Production-ready (draft/versioning pending)


<a id="philosophy-7b0270b522"></a>

## Cms philosophy

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cms philosophy"
type: documentation
tags: [cms, philosophy, recursive-relationships, content]
module: Cms
created: 2026-06-11
updated: 2026-06-11
qmd: "Cms philosophy menu recursive relationships vendor trait direct Xot contract"
story: STORY-346
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/39"
discussions:
  - "https://github.com/laraxot/module_xot_fila5/discussions/40"
related:
  - ../../Xot/docs/recursive-relationships-vendor-direct.md
status: draft
~~~

</details>

# Modulo Cms - Filosofia, Religione, Politica, Zen

## 🎯 Panoramica

Il modulo Cms è il sistema di gestione dei contenuti per l'architettura Laraxot, responsabile della gestione di pagine, menu, sezioni e blocchi di contenuto. La sua filosofia è incentrata sulla **flessibilità, la modularità e la type safety**, garantendo che i contenuti siano facilmente gestibili, traducibili e renderizzabili in modo coerente.

## 🏛️ Filosofia: Contenuto Strutturato e Modulare

### Principio: Il Contenuto è un Sistema di Blocchi Compositi

La filosofia di Cms si basa sull'idea che il contenuto web debba essere strutturato in blocchi modulari e componibili, piuttosto che in pagine monolitiche. Questo approccio permette la massima flessibilità nella creazione e gestione dei contenuti, facilitando la riusabilità e la manutenzione.

- **Blocchi Compositi**: Ogni contenuto è composto da blocchi (`BlockData`) che possono essere combinati in modo flessibile.
- **Separazione Contenuto/Presentazione**: Il contenuto è separato dalla sua presentazione, permettendo cambiamenti di design senza modificare i dati.
- **Multi-Localizzazione**: Supporto nativo per contenuti multi-lingua attraverso `BaseModelLang` e il trait `HasTranslations`.
- **Sushi Models**: Utilizzo di modelli Sushi (`SushiToJsons`) per configurazioni leggere e performanti.

## 📜 Religione: La Sacra Gerarchia dei Contenuti

### Principio: Ogni Contenuto ha il Suo Posto nella Gerarchia

La "religione" di Cms si manifesta nella rigorosa aderenza a una gerarchia ben definita dei contenuti, dove ogni elemento ha un ruolo preciso e relazioni chiare con gli altri.

- **Gerarchia Pagine**: `Page` è l'entità principale, contenente `content_blocks`, `sidebar_blocks` e `footer_blocks`.
- **Menu Gerarchici**: `Menu` utilizza `HasRecursiveRelationshipsContract` e il trait vendor `HasRecursiveRelationships` per gestire strutture ad albero complesse.
- **Sezioni e Blocchi**: `Section` contiene `blocks`, che a loro volta sono composti da `BlockData`.
- **BaseTreeModel**: Modello astratto per entità gerarchiche, garantendo coerenza nell'implementazione delle relazioni ricorsive.

### Esempio: Struttura Gerarchica di `Menu`

```php
// Modules/Cms/app/Models/Menu.php
namespace Modules\Cms\Models;

use Modules\Xot\Contracts\HasRecursiveRelationshipsContract;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Menu extends BaseModel implements HasRecursiveRelationshipsContract
{
    use HasRecursiveRelationships;

    // Menu può avere parent e children, formando una struttura ad albero
    // Utilizza i metodi del contratto: parent(), children(), ancestors(), descendants()
}
```
Questa implementazione garantisce che i menu seguano una struttura gerarchica rigorosa e type-safe, un pilastro della "religione" di Cms.

## ⚖️ Politica: Type Safety e Compilazione Sicura (PHPStan Livello 10)

### Principio: Ogni Blocco è Type-Safe, Ogni View è Verificata

La "politica" di Cms è l'applicazione rigorosa della type safety, specialmente nella gestione dei blocchi di contenuto e nella compilazione delle view. Ogni blocco deve essere validato e ogni view deve esistere prima del rendering.

- **PHPStan Livello 10**: Tutti i componenti del modulo Cms devono passare l'analisi statica al livello massimo.
- **`BlockData` Type Safety**: La classe `BlockData` garantisce che ogni blocco abbia un `type`, `data` e `view` validi, verificando l'esistenza della view prima dell'istanziazione.
- **`HasBlocks` Trait**: Il trait `HasBlocks` gestisce la compilazione sicura dei blocchi, supportando Blade rendering e traduzioni.
- **`SushiToJsons`**: I modelli Sushi garantiscono che i dati JSON siano sempre validi e type-safe.

### Esempio: `BlockData` e Validazione View

```php
// Modules/Cms/app/Datas/BlockData.php
namespace Modules\Cms\Datas;

use Spatie\LaravelData\Data;
use Webmozart\Assert\Assert;

class BlockData extends Data implements Wireable
{
    public string $type;
    public array $data;
    public string $view;

    public function __construct(string $type, array $data)
    {
        $this->type = $type;
        $this->data = $data;
        Assert::string($view = Arr::get($data, 'view', 'ui::empty'));
        if (! view()->exists($view)) {
            throw new Exception('view not found: '.$view);
        }
        $this->view = $view;
    }
}
```
Questo approccio garantisce che ogni blocco sia sempre valido e che la sua view esista prima del rendering, un aspetto cruciale della "politica" di Cms.

## 🧘 Zen: Semplicità e Auto-Scoperta

### Principio: Il Contenuto si Auto-Organizza

Lo "zen" di Cms si manifesta nella preferenza per l'auto-scoperta e le convenzioni rispetto alla configurazione esplicita. Il modulo mira a rendere la gestione dei contenuti il più intuitiva possibile.

- **Auto-Scoping per Slug**: Le pagine e le sezioni sono identificate automaticamente tramite `slug`, eliminando la necessità di configurazioni complesse.
- **Blade Compilation Automatica**: Il trait `HasBlocks` compila automaticamente le espressioni Blade nei blocchi, senza intervento manuale.
- **Traduzione Automatica**: I modelli `BaseModelLang` gestiscono automaticamente le traduzioni, utilizzando la lingua primaria come fallback.
- **View Components**: I componenti Blade (`Page`, `PageContent`) gestiscono automaticamente il rendering dei blocchi, senza configurazione esplicita.

### Esempio: `PageContent` Component

```php
// Modules/Cms/app/View/Components/PageContent.php
namespace Modules\Cms\View\Components;

use Modules\Cms\Models\Page as PageModel;
use Modules\Cms\Datas\BlockData;

class PageContent extends Component
{
    public function __construct(string $slug)
    {
        $page = PageModel::firstOrCreate(
            ['slug' => $slug],
            ['title' => $slug, 'content_blocks' => []]
        );
        $blocks = $page->content_blocks;
        if (! is_array($blocks)) {
            $primary_lang = XotData::make()->primary_lang;
            $blocks = $page->getTranslation('content_blocks', $primary_lang);
        }
        $this->blocks = BlockData::collect($blocks);
    }
}
```
Questo componente incarna lo zen dell'auto-scoperta, creando automaticamente la pagina se non esiste e gestendo le traduzioni senza configurazione esplicita.

## 📚 Riferimenti Interni

- [Documentazione Master del Progetto](../../../../docs/project-master-analysis.md)
- [Filosofia Completa Laraxot](../../xot/docs/philosophy-complete.md)
- [Regole Critiche di Architettura](../../xot/docs/critical-architecture-rules.md)
- [Relazioni Ricorsive (Contratto)](../../xot/docs/recursive-relationships-contract.md)
- [Documentazione Cms Blocks System](raccolta-funzionalita-parte-a.md#content-blocks-system-402f18952b)
- [Documentazione Cms Architecture](../../architecture)


<a id="guidelines-ff5806c39c"></a>

## guidelines

Fonte `responsive/guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guidelines"
issues: []
discussions: []
status: draft
~~~

</details>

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

#### Griglie Fluide
- **Layout Flessibile**
  - Unità relative (%, vw, vh)
  - Breakpoints standard
  - Contenitori adattivi

#### CSS Responsive
- **Media Queries**
  - Breakpoints device-specific
  - Stili condizionali
  - Ottimizzazione layout

#### HTML Semantico
- **Markup Pulito**
  - Tag appropriati
  - Struttura logica
  - Accessibilità nativa

## Elementi Responsive

### Header Mobile
1. **Logo**
   - Dimensioni ottimizzate
   - Posizionamento centrato
   - Versione compatta

2. **Menu Hamburger**
   - Icona riconoscibile
   - Area tap adeguata
   - Animazione fluida

3. **CTA**
   - Posizionamento strategico
   - Visibilità immediata
   - Touch-friendly

### Navigazione Mobile
1. **Menu Espandibile**
   - Transizioni fluide
   - Gerarchia chiara
   - Spazio ottimizzato

2. **Interazione**
   - Touch target ampi
   - Feedback visivo
   - Gesture support

### Contenuto Mobile
1. **Layout**
   - Colonna singola
   - Spaziatura adeguata
   - Tipografia responsive

2. **Media**
   - Immagini responsive
   - Video adattivi
   - Loading ottimizzato

### Sidebar Mobile
1. **Posizionamento**
   - Sotto il contenuto principale
   - Widget prioritari
   - Layout compatto

2. **Contenuti**
   - Elementi essenziali
   - Performance ottimizzata
   - UX migliorata

### Footer Mobile
1. **Struttura**
   - Informazioni condensate
   - Link principali
   - Form ottimizzati

2. **Usabilità**
   - Touch target ampi
   - Spaziatura adeguata
   - Leggibilità ottimale

## Best Practices

### 1. User Experience
- **Navigazione Intuitiva**
  - Menu semplificato
  - Percorsi chiari
  - Feedback immediato

- **Performance**
  - Caricamento veloce
  - Ottimizzazione risorse
  - Caching efficiente

### 2. Contenuti
- **Prioritizzazione**
  - Contenuti essenziali
  - Gerarchia chiara
  - CTA evidenti

- **Leggibilità**
  - Font size adeguato
  - Contrasto ottimale
  - Spaziatura corretta

### 3. Testing
- **Device Testing**
  - Diversi dispositivi
  - Orientamenti multipli
  - Browser vari

- **Performance Testing**
  - Velocità caricamento
  - Consumo risorse
  - Esperienza utente

## Collegamenti
- [Anatomia Sito Web](raccolta-interfaccia.md#layout-e60c054327)
- [Componenti Responsive](../components/responsive.md)
- [Performance Guidelines](../performance/guidelines.md)

[Fonte: deborasilvestri.it](https://www.deborasilvestri.it/creare-un-sito-web/struttura-di-un-sito-web/)


<a id="concept-edb7cbf03a"></a>

## concept

Fonte `wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "concept"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "concept"
issues: []
discussions: []
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


<a id="entity-922e32c903"></a>

## entity

Fonte `wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "entity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "entity"
issues: []
discussions: []
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


<a id="source-5f481e8442"></a>

## source

Fonte `wiki/_templates/source.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "source"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "source"
issues: []
discussions: []
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


<a id="index-ea9abe25cb"></a>

## Memories Index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "index"
issues: []
discussions: []
title: "Memories Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [memories, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
status: draft
~~~

</details>

# Memories Index

Le Memories progettuali vivono qui, nel wiki del Module **Cms**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Memories wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Memories specifica | `Read ../memories/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Memories e' sempre il wiki locale
- Non embeddare Memories nei prompt di avvio
- Per Memories globali, consulta il [wiki root](../../docs/wiki/memories/index.md)

## Aggiungere una Nuova MEMORIES

1. Crea `../memories/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Memories e' ricorrente
4. Committa: `docs: add memories <nome>`


<a id="readme-33175a5247"></a>

## README

Fonte `wiki/readme.md`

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
~~~

</details>

# LLM Wiki (module)

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

Use qmd to serve or convert these documents (https://github.com/tobi/qmd).
# LLM Wiki

Questa cartella contiene pagine curate per l'uso con LLM (wiki). Mettere qui sintesi, convenzioni e pagine curate.


<a id="resource-table-columns-05dd232eca"></a>

## resource table columns

Fonte `wiki/resource-table-columns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
status: draft
~~~

</details>

# Resource table columns

## BMAD story and evidence

As an administrator I need identifiable records and operational state without oversized technical columns. Acceptance: string-keyed `array<string, Column>`, fields backed by models and migrations (or Sushi schemas), sortable dates, optional technical details.

Page, Section, PageContent and Attachment use Sushi JSON schemas; preserve translatable fields and make slugs searchable. Menu parent relation is declared by recursive relationship trait.

Sources: `app/Models`, `database/migrations`, existing resource `Pages/List*.php` and `Tables/*Table.php`. QMD query attempted before editing: unavailable because better-sqlite3 ABI 127 differs from Node ABI 147; direct source inspection used.


<a id="index-fb08723a83"></a>

## Rules Index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "index"
issues: []
discussions: []
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
~~~

</details>

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **Cms**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`


<a id="schema-ea76a1bc83"></a>

## schema

Fonte `wiki/schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schema"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
status: draft
~~~

</details>

# Cms Module — Wiki Schema

## Struttura wiki

```
docs/
  wiki/
    index.md       ← indice navigabile (obbligatorio)
    log.md         ← log operazioni (obbligatorio)
    schema.md      ← questo file
    concepts/      ← pattern e regole architetturali
    entities/      ← classi, modelli, componenti
    summaries/     ← sommari documenti
```

## Regole ingest

- `docs/` = raw source layer (immutabile, non modificare salvo ingest esplicito)
- `docs/wiki/` = compiled wiki layer (LLM sintetizza e aggiorna qui)
- Nuovi concetti → `concepts/<kebab-case>.md`
- Nuove entità → `entities/<kebab-case>.md`

## Regole naming

- Tutti i file `.md` in kebab-case minuscolo
- Eccezione: `readme.md` (unico file uppercase ammesso)
- Mai date nei nomi file

## QMD collection

```bash
qmd search "cms page" -c mod-cms
```


<a id="scopo-48181c2483"></a>

## Cms — scopo (wiki)

Fonte `wiki/scopo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "cms wiki scopo rimando docs/scopo"
issues: []
discussions: []
title: "Cms — scopo (wiki)"
type: note
status: active
updated: 2026-10-20
tags: [docs, cms, wiki]
~~~

</details>

# Cms — Scopo (wiki)

Canonico: [../scopo.md](raccolta-funzionalita-parte-f.md#scopo-5d013d0bdc).

Breve: contenuti pubblici, pagine Folio, blocchi tipizzati; la resa visuale e' del tema. Story utile: `docs/bmad/stories/` e [../architecture/](../../architecture).


<a id="footer-ui-7141051429"></a>

## Topic footer-ui

Fonte `wiki/topics/footer-ui.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic footer-ui"
type: digest
status: active
qmd: "digest ceiling 100 footer-ui"
~~~

</details>

# Topic footer-ui

Sintesi automatica di 7 documenti (chiave `footer-ui`).

## Footer UI/UX Analysis - [DATE]

_Fonte: `footer-ui-ux-analysis-.md`_

# Footer UI/UX Analysis - [DATE]

## Critical Issues Identified

### Current Footer Problems

1. **Background Color Too Dark**
   - Current: `bg-gradient-to-br from-[#1e3a8a] via-[#2c5282] to-[#1a365d]` (dark blue)
   - Target: Lighter blue background
   - Impact: Poor contrast, difficult to read

2. **Missing Legal Section**
   - Current: Privacy/Terms links in bottom footer only
   - Target: Dedicated section below main footer with Privacy Policy and Terms & Conditions links
   - Impact: Legal links are not prominent enough

3. **Contrast Issues**
   - Text colors: `text-blue-100`, `text-blue-200`, `text-blue-50`
   - On dark background, these may not meet WCAG AA standards (4.5:1)
   - Need to verify contrast ratios

4. **Layout Organization**
   - Current: 4 columns (brand, normative, services, contact)
   - Target: 4 columns but with better spacing and hierarchy
   - Additional sections below: testimonials, certifications, quick actions, legal

## Target Site Footer Characteristics

Based on user feedback:

## footer-ui-ux-analysis

_Fonte: `footer-ui-ux-analysis.md`_

See canonical documentation: ../../../Themes/docs/shared-components/footer-ui-ux-analysis-.md

## Footer UI/UX Correction Summary - [DATE]

_Fonte: `footer-ui-ux-correction-sumy-.md`_

# Footer UI/UX Correction Summary - [DATE]

## 🎯 Obiettivo Completato

Ho corretto tutti i problemi UI/UX del footer identificati dall'utente. Il footer ora ha:

- ✅ **Sfondo blu più chiaro** (prima: blu scuro difficile da leggere)
- ✅ **Testo con contrasto migliorato** (WCAG AA compliant)
- ✅ **4 colonne ben organizzate** con spaziatura aumentata
- ✅ **Sezione legale prominente** con Privacy Policy e Termini e Condizioni
- ✅ **Apparenza professionale** e leggibile

## 📝 Modifiche Applicate

### 1. Sfondo Principale
**Prima**: `from-[#1e3a8a] via-[#2c5282] to-[#1a365d]` (blu scuro)
**Dopo**: `from-[#1e40af] via-[#2563eb] to-[#1d4ed8]` (blu più chiaro)

### 2. Colori Testo Migliorati
- Brand subtitle: `text-blue-100` → `text-cyan-100`
- Descrizioni: `text-blue-50` → `text-gray-200`
- Titoli normative: `text-cyan-400` → `text-cyan-300`
- Testo servizi: `text-blue-100` → `text-gray-200`
- Contatti: `text-blue-100` → `text-gray-200`

### 3. Bordi Più Visibili
- Tutti i bordi aggiornati da `border-white/10` a `border-white/20`
- P.IVA/REA border: `border-blue-300/20` → `border-white/30`

## Footer UI/UX Correction Summary - [DATE]

_Fonte: `footer-ui-ux-correction-sumy.md`_

# Footer UI/UX Correction Summary - [DATE]

## 🎯 Obiettivo Completato

Ho corretto tutti i problemi UI/UX del footer identificati dall'utente. Il footer ora ha:

- ✅ **Sfondo blu più chiaro** (prima: blu scuro difficile da leggere)
- ✅ **Testo con contrasto migliorato** (WCAG AA compliant)
- ✅ **4 colonne ben organizzate** con spaziatura aumentata
- ✅ **Sezione legale prominente** con Privacy Policy e Termini e Condizioni
- ✅ **Apparenza professionale** e leggibile

## 📝 Modifiche Applicate

### 1. Sfondo Principale
**Prima**: `from-[#1e3a8a] via-[#2c5282] to-[#1a365d]` (blu scuro)
**Dopo**: `from-[#1e40af] via-[#2563eb] to-[#1d4ed8]` (blu più chiaro)

### 2. Colori Testo Migliorati
- Brand subtitle: `text-blue-100` → `text-cyan-100`
- Descrizioni: `text-blue-50` → `text-gray-200`
- Titoli normative: `text-cyan-400` → `text-cyan-300`
- Testo servizi: `text-blue-100` → `text-gray-200`
- Contatti: `text-blue-100` → `text-gray-200`

### 3. Bordi Più Visibili
- Tutti i bordi aggiornati da `border-white/10` a `border-white/20`
- P.IVA/REA border: `border-blue-300/20` → `border-white/30`

## Footer UI/UX Fixes Applied - [DATE]

_Fonte: `footer-ui-ux-fixes-applied-.md`_

# Footer UI/UX Fixes Applied - [DATE]

## Summary

Successfully fixed footer UI/UX issues by lightening background colors and improving text contrast for WCAG compliance. All changes have been applied and verified.

## Changes Applied

### 1. Main Footer Background

**Before:**
```php
bg-gradient-to-br from-[#1e3a8a] via-[#2c5282] to-[#1a365d]
```

**After:**
```php
bg-gradient-to-br from-[#1e40af] via-[#2563eb] to-[#1d4ed8]
```

**Impact:**
- Lighter blue background (improved contrast)
- Better readability
- More professional appearance

### 2. Text Colors Improved

**Brand Section:**
- Subtitle: `text-blue-100` → `text-cyan-100`

## footer-ui-ux-fixes-applied

_Fonte: `footer-ui-ux-fixes-applied.md`_

See canonical documentation: ../../../Themes/docs/shared-components/footer-ui-ux-fixes-applied-.md

## Topic footer-ui

_Fonte: `wiki/topics/footer-ui.md`_

# Topic footer-ui

Sintesi automatica di 3 documenti (chiave `footer-ui`).

## Storico unito da `footer-ui-ux-analysis.md`

_Fonte: `footer-ui-ux-analysis.md`_

See canonical documentation: ../../../Themes/docs/shared-components/footer-ui-ux-analysis.md


## Storico unito da `footer-ui-ux-analysis.md`

### Footer UI/UX Analysis - [DATE]

## Critical Issues Identified

### Current Footer Problems

1. **Background Color Too Dark**
   - Current: `bg-gradient-to-br from-[#1e3a8a] via-[#2c5282] to-[#1a365d]` (dark blue)
   - Target: Lighter blue background
   - Impact: Poor contrast, difficult to read

2. **Missing Legal Section**
   - Current: Privacy/Terms links in bottom footer only
   - Target: Dedicated section below main footer with Privacy Policy and Terms & Conditions links
   - Impact: Legal links are not prominent enough
