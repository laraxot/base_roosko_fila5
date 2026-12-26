---
title: "Cms · Funzionalita parte e"
type: reference
qmd: "Cms Funzionalita parte e indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Funzionalita parte e

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [prd](#prd-6e41214146) · `prd.md`
- [product launch plan](#product-launch-plan-bcc5aa03ad) · `product-launch-plan.md`
- [product management](#product-management-208452d861) · `product-management.md`
- [Product strategy Cms (corporate v1.0)](#product-strategy-corporate-e591b64836) · `product-strategy-corporate.md`
- [product strategy](#product-strategy-cf7b020e8f) · `product-strategy.md`
- [product launch plan](#product-launch-plan-1eb55b87a8) · `product_launch_plan.md`
- [product management](#product-management-5cffb0ef64) · `product_management.md`
- [product strategy](#product-strategy-dbd180c124) · `product_strategy.md`
- [Project Structure — Module Cms](#project-structure-a57cabbf6c) · `project-structure.md`
- [Sostenibilità — contenuto CMS (pagine e sezioni)](#project-sustainability-content-e9366165b8) · `project-sustainability-content.md`
- [psr4 autoload cleanup](#psr4-autoload-cleanup-78dedbfe63) · `psr4-autoload-cleanup.md`
- [psr4 autoload remediation](#psr4-autoload-remediation-bc807a5057) · `psr4-autoload-remediation.md`
- [README](#readme-a876a52fb6) · `raw/README.md`
- [index](#index-227028dd74) · `raw/index.md`
- [.docs directory violation reminder 1](#docs-directory-violation-reminder-1-256e25eb93) · `raw/root-import/.docs-directory-violation-reminder-1.md`
- [.docs directory violation reminder 2](#docs-directory-violation-reminder-2-1790f60ff8) · `raw/root-import/.docs-directory-violation-reminder-2.md`
- [.docs directory violation reminder 3](#docs-directory-violation-reminder-3-13d15fba88) · `raw/root-import/.docs-directory-violation-reminder-3.md`
- [.docs directory violation reminder](#docs-directory-violation-reminder-38348e4482) · `raw/root-import/.docs-directory-violation-reminder.md`
- [business logic report 1](#business-logic-report-1-ed32049f5f) · `raw/root-import/business-logic-report-1.md`
- [business logic report 2](#business-logic-report-2-304db52498) · `raw/root-import/business-logic-report-2.md`
- [business logic report 3](#business-logic-report-3-b2dfa8ea0c) · `raw/root-import/business-logic-report-3.md`
- [business logic report](#business-logic-report-192afe64df) · `raw/root-import/business-logic-report.md`
- [changelog 1](#changelog-1-9fce69a39e) · `raw/root-import/changelog-1.md`
- [changelog 2](#changelog-2-2472ed603f) · `raw/root-import/changelog-2.md`
- [changelog 3](#changelog-3-7df9ef5f26) · `raw/root-import/changelog-3.md`
- [changelog](#changelog-55ef441086) · `raw/root-import/changelog.md`
- [docs directory violation reminder 1](#docs-directory-violation-reminder-1-2b32e39310) · `raw/root-import/docs-directory-violation-reminder-1.md`
- [docs directory violation reminder](#docs-directory-violation-reminder-8b4027a7eb) · `raw/root-import/docs-directory-violation-reminder.md`
- [license 1](#license-1-dc1ea16bc6) · `raw/root-import/license-1.md`
- [license 2](#license-2-a1bd38fa52) · `raw/root-import/license-2.md`
- [license 3](#license-3-d6436febd0) · `raw/root-import/license-3.md`
- [license renamed 1](#license-renamed-1-724411414e) · `raw/root-import/license-renamed-1.md`
- [license renamed](#license-renamed-f84048f024) · `raw/root-import/license-renamed.md`
- [license](#license-ff9c9ee55a) · `raw/root-import/license.md`
- [readme en](#readme-en-38825943c4) · `readme-en.md`
- [redundancy analysis](#redundancy-analysis-47194aee1d) · `redundancy-analysis.md`
- [redundancy report](#redundancy-report-89e175d77a) · `redundancy-report.md`
- [redundancy analysis](#redundancy-analysis-598fe06d9b) · `redundancy_analysis.md`
- [page content to section](#page-content-to-section-e1f29ec92a) · `refactoring/page-content-to-section.md`
- [register disabled implementation](#register-disabled-implementation-db307d1705) · `register-disabled-implementation.md`
- [register disabled implementation](#register-disabled-implementation-5b4c88d0f7) · `register_disabled_implementation.md`
- [registerisabled implementation](#registerisabled-implementation-47f0e3fc5e) · `registerisabled-implementation.md`
- [research](#research-dbfe57c901) · `research.md`
- [risorse ui ux](#risorse-ui-ux-d1355d35df) · `risorse-ui-ux.md`
- [risorse ui ux](#risorse-ui-ux-91042e59d6) · `risorse_ui_ux.md`
- [docs directory violation reminder](#docs-directory-violation-reminder-2-8be4862f09) · `root-md-files/docs-directory-violation-reminder-2.md`
- [routing frontoffice](#routing-frontoffice-5d1c689dc9) · `routing-frontoffice.md`
- [rules index](#rules-index-f0aca9f681) · `rules-index.md`
- [safe](#safe-5d1df0d7f5) · `safe.md`
- [schema org web pages](#schema-org-web-pages-83e71742ff) · `schema-org-web-pages.md`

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

| User | Ruolo | Bisogni |
|------|-------|---------|
| **Content editor** | Gestisce contenuti | Modificare pagine da Filament |
| **Sviluppatore** | Crea blocchi | Componenti blocchi riutilizzabili |
| **Admin** | Configurazione | PageResource, sezioni, header/footer |

## 4. Scope

### In Scope
- PageResource Filament per gestione pagine
- JSON content blocks (config/local/{tenant}/database/content/)
- Folio catch-all per route pubbliche
- Block components per hero, sezioni, footer
- Integrazione con modulo Lang per localizzazione

### Out of Scope
- E-commerce o carrello
- Blog con commenti
- Versioning avanzato contenuti (audit)

## 5. Functional Requirements (Prioritized)

### P0: Core
- **FR-001**: Pagine pubbliche via JSON + Folio
- **FR-002**: Admin Filament per gestione pagine e contenuti
- **FR-003**: Blocchi contenuto modulari (hero, block, section)
- **FR-004**: Localizzazione contenuti (locale in JSON)

### P1: Enhancement
- **FR-005**: Sezioni globali (header, footer)
- **FR-006**: Metatag e SEO per pagina

## 6. Non-Functional Requirements

- **NFR-001**: PHPStan Level 10
- **NFR-002**: Nessun controller tradizionale per front-office
- **NFR-003**: Contenuti JSON in config/local/{tenant}/

## 7. Technical Architecture

- **Dipendenze**: Xot, Lang, UI, Folio, Volt
- **Storage**: JSON in `config/local/{tenant}/database/content/pages/`
- **Rendering**: Folio + Volt, blocchi in `Themes/{Theme}/resources/views/components/blocks/`

## 8. Risks & Assumptions

- Assunzione: tutti i contenuti pubblici passano da JSON
- Rischio: JSON troppo grandi — valutare migrazione DB per contenuti

## 9. References

- [PRD Progetto](../../../../../../docs/prd.md)
- [Content Blocks System](raccolta-funzionalita-parte-a.md#content-blocks-system-402f18952b)
- [Folio Routing](raccolta-funzionalita-parte-b.md#folio-routing-locale-a0c8bf54af)

## Testing & Coverage

Il modulo $(basename $(dirname $(dirname "$prd"))) segue la **Metodologia "Super Mucca" (Laraxot Zen)**:
- **XotBaseTestCase**: Tutti i test estendono `Modules\Xot\Tests\XotBaseTestCase`.
- **MySQL Only**: Test eseguiti contro MySQL (.env.testing).
- **No RefreshDatabase**: Utilizzo di `DatabaseTransactions`.
- **Obiettivo**: 100% di coverage. Se un test fallisce, va sistemato o eliminato se il sito è funzionale.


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
status: superseded
superseded_by: product_launch_plan.md
~~~

</details>

# Cms Module - Product Launch Plan

**Module:** Cms
**Version:** 1.0.0
**Owner:** Product Team

---
## Launch Objectives

1. **Product:** Launch page builder for marketing team
2. **User:** Enable 10 non-technical content creators
3. **Business:** Reduce developer content requests by 50%
4. **Technical:** Page load <2 seconds

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Requirements gathered from marketing
- [ ] Content types defined
- [ ] UX design approved

### T-6 Weeks
- [ ] Page builder implemented
- [ ] Media integration complete
- [ ] Publishing workflow working

### T-4 Weeks
- [ ] User training materials created
- [ ] Pilot users identified
- [ ] Documentation complete

### T-2 Weeks
- [ ] Pilot training completed
- [ ] Go/No-Go decision
- [ ] Support plan ready

### T-1 Week
- [ ] Production deployment verified
- [ ] Final smoke tests

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable CMS access |
| 10:00 AM | Training session |
| 2:00 PM | First content creation |
| 4:00 PM | Feedback collection |

---

## Post-Launch Activities

### T+1 Week
- [ ] Gather user feedback
- [ ] Address usability issues
- [ ] Plan additional training

### T+4 Weeks
- [ ] Month 1 review
- [ ] Adoption metrics analysis
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Active Users** | 10+ |
| **Pages Created** | 20+ |
| **Developer Requests** | -50% |
| **User Satisfaction** | 4.0/5.0 |

---


<a id="product-management-208452d861"></a>

## product management

Fonte `product-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product management"
issues: []
discussions: []
status: draft
~~~

</details>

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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('stock')->default(0);
        $table->string('sku')->unique();
        $table->boolean('is_active')->default(true);
        $table->jsonb('metadata')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
}
```

### Schema Categorie

```php
public function up()
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->nestedSet();
        $table->timestamps();
    });

    Schema::create('category_product', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}
```

## Modelli

### Product Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'sku',
        'is_active',
        'metadata'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'metadata' => 'array'
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
```

### Category Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class Category extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
```

## Struttura delle Route con Folio

```
resources/
└── views/
    └── pages/
        └── products/
            ├── index.blade.php
            ├── create.blade.php
            ├── [id]/
            │   ├── edit.blade.php
            │   └── show.blade.php
            └── categories/
                ├── index.blade.php
                ├── create.blade.php
                └── [id]/
                    ├── edit.blade.php
                    └── show.blade.php
```

## Componenti Volt

### Lista Prodotti

```php
<?php

use function Livewire\Volt\{state, computed};
use App\Models\Product;

state([
    'search' => '',
    'sortField' => 'name',
    'sortDirection' => 'asc',
    'perPage' => 10
]);

$products = computed(function () {
    return Product::query()
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%")
        )
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate($this->perPage);
});

$sort = function (string $field) {
    if ($field === $this->sortField) {
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
        $this->sortField = $field;
        $this->sortDirection = 'asc';
    }
};
?>

<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Cerca prodotti...">
    </div>

    <table class="min-w-full">
        <thead>
            <tr>
                <th wire:click="sort('name')">Nome</th>
                <th wire:click="sort('price')">Prezzo</th>
                <th wire:click="sort('stock')">Stock</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            @foreach($this->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>€ {{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="/products/{{ $product->id }}/edit">Modifica</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $this->products->links() }}
</div>
```

### Form Creazione/Modifica Prodotto

```php
<?php

use function Livewire\Volt\{state, rules, mount};
use App\Models\Product;

state([
    'product' => [
        'name' => '',
        'description' => '',
        'price' => '',
        'stock' => 0,
        'sku' => '',
        'is_active' => true,
    ],
    'selectedCategories' => []
]);

rules([
    'product.name' => 'required|min:3',
    'product.price' => 'required|numeric|min:0',
    'product.stock' => 'required|integer|min:0',
    'product.sku' => 'required|unique:products,sku',
]);

$mount = function (?Product $product = null) {
    if ($product) {
        $this->product = $product->toArray();
        $this->selectedCategories = $product->categories->pluck('id')->toArray();
    }
};

$save = function () {
    $this->validate();

    $product = Product::updateOrCreate(
        ['id' => $this->product['id'] ?? null],
        $this->product
    );

    $product->categories()->sync($this->selectedCategories);

    session()->flash('message', 'Prodotto salvato con successo.');

    return redirect()->route('products.index');
};
?>

<form wire:submit="save">
    <!-- Form fields -->
</form>
```

## Integrazione con Filament

### ProductResource

```php
<?php

namespace App\Filament\Resources;

use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Resources\Forms\Form;
use Filament\Resources\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Form fields
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Table columns
            ])
            ->filters([
                // Filters
            ])
            ->actions([
                // Actions
            ]);
    }
}
```

## Best Practices

### 1. Organizzazione del Codice

- Separare la logica di business dai componenti
- Utilizzare service classes per operazioni complesse
- Implementare repository pattern per l'accesso ai dati

### 2. Performance

- Implementare lazy loading per le relazioni
- Utilizzare cache per dati frequentemente acceduti
- Ottimizzare le query con eager loading

### 3. Validazione

- Validare input lato server e client
- Implementare regole di validazione personalizzate
- Gestire correttamente gli errori

### 4. SEO

- Generare slug automaticamente
- Implementare meta tags dinamici
- Ottimizzare per i motori di ricerca

## Testing

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Livewire\Volt\Volt;

class ProductTest extends TestCase
{
    /** @test */
    public function it_can_create_a_product()
    {
        $productData = [
            'name' => 'Test Product',
            'price' => 99.99,
            'stock' => 10,
            'sku' => 'TEST-001'
        ];

        Volt::test('products.create-form')
            ->set('product', $productData)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', $productData);
    }
}
```

## Riferimenti

- [Laravel Folio Documentation](https://github.com/laravel/folio)
- [Laravel Volt Documentation](https://livewire.laravel.com/project_docs/volt)
- [Filament Documentation](https://filamentphp.com)

## Collegamenti tra versioni di product-management.md
* [product-management.md](laravel/modules/cms/project_docs/product-management.md)
* [product-management.md](raccolta-interfaccia-parte-a.md#product-management-a4b259c039)


<a id="product-strategy-corporate-e591b64836"></a>

## Product strategy Cms (corporate v1.0)

Fonte `product-strategy-corporate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product strategy Cms (corporate v1.0)"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-10-25
qmd: "cms product strategy corporate executive summary"
issues: []
discussions: []
status: superseded
superseded_by: product-strategy.md
~~~

</details>

# Cms Module - Product Strategy

**Module:** Cms
**Version:** 1.0.0
**Owner:** Product Team

---
## Executive Summary

The CMS module enables business users to manage content independently, reducing developer burden and accelerating content operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **CMS Platforms** | $30B | $3B | $150M |
| **Headless CMS** | $5B | $500M | $25M |
| **Total** | $35B | $3.5B | $175M |

---

## Strategic Pillars

### Pillar 1: Self-Service
Empower non-technical users.

### Pillar 2: Flexibility
Support diverse content needs.

### Pillar 3: Governance
Maintain quality and compliance.

### Pillar 4: Performance
Fast content delivery.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Marketing team adoption
- Support content management

### Phase 2: External (Q3-Q4 2026)
- Customer-facing content
- Partner portals

---

## Financial Projections

| Year | Efficiency Gain | External Revenue | Total |
|------|-----------------|------------------|-------|
| 2026 | $200K | $0 | $200K |
| 2027 | $500K | $100K | $600K |
| 2028 | $1M | $500K | $1.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Low adoption** | Training, intuitive UX |
| **Content quality** | Approval workflows |
| **Performance** | Caching, CDN |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Active Content Creators** | 50+ |
| **Pages Published/Month** | 200+ |
| **Developer Time Saved** | 20 hours/week |
| **User Satisfaction** | 4.5/5.0 |

---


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

- [PRD](raccolta-funzionalita-parte-e.md#prd-6e41214146)
- [Product Roadmap](raccolta-storie-e-requisiti-parte-b.md#product-roadmap-9f2205f37a)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)

## Regola architetturale

- Action-first: niente generic `Services` per la business logic
- Standard operativo: `spatie/laravel-queueable-action`
- Convenzione: Action con metodo `execute()` e dispatch tramite container


<a id="product-launch-plan-1eb55b87a8"></a>

## product launch plan

Fonte `product_launch_plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "product launch plan"
issues: []
discussions: []
~~~

</details>

# Cms Module - Product Launch Plan

**Module:** Cms
**Version:** 1.0.0
**Owner:** Product Team

---

title: "product launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product launch plan"
issues: []
discussions: []
## Launch Objectives

1. **Product:** Launch page builder for marketing team
2. **User:** Enable 10 non-technical content creators
3. **Business:** Reduce developer content requests by 50%
4. **Technical:** Page load <2 seconds

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Requirements gathered from marketing
- [ ] Content types defined
- [ ] UX design approved

### T-6 Weeks
- [ ] Page builder implemented
- [ ] Media integration complete
- [ ] Publishing workflow working

### T-4 Weeks
- [ ] User training materials created
- [ ] Pilot users identified
- [ ] Documentation complete

### T-2 Weeks
- [ ] Pilot training completed
- [ ] Go/No-Go decision
- [ ] Support plan ready

### T-1 Week
- [ ] Production deployment verified
- [ ] Final smoke tests

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable CMS access |
| 10:00 AM | Training session |
| 2:00 PM | First content creation |
| 4:00 PM | Feedback collection |

---

## Post-Launch Activities

### T+1 Week
- [ ] Gather user feedback
- [ ] Address usability issues
- [ ] Plan additional training

### T+4 Weeks
- [ ] Month 1 review
- [ ] Adoption metrics analysis
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Active Users** | 10+ |
| **Pages Created** | 20+ |
| **Developer Requests** | -50% |
| **User Satisfaction** | 4.0/5.0 |

---


<a id="product-management-5cffb0ef64"></a>

## product management

Fonte `product_management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product management"
issues: []
discussions: []
module: theme
topic: product_management
canonical: ../../../Themes/docs/shared-components/product-management.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/product-management.md


<a id="product-strategy-dbd180c124"></a>

## product strategy

Fonte `product_strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: product strategy
type: note
tags:
- documentation
created: 2026-09-26
updated: 2026-11-23
qmd: product strategy
issues: []
discussions: []
status: draft
~~~

</details>

# Cms Module - Product Strategy

**Module:** Cms
**Version:** 1.0.0
**Owner:** Product Team

---

## Executive Summary

The CMS module enables business users to manage content independently, reducing developer burden and accelerating content operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **CMS Platforms** | $30B | $3B | $150M |
| **Headless CMS** | $5B | $500M | $25M |
| **Total** | $35B | $3.5B | $175M |

---

## Strategic Pillars

### Pillar 1: Self-Service
Empower non-technical users.

### Pillar 2: Flexibility
Support diverse content needs.

### Pillar 3: Governance
Maintain quality and compliance.

### Pillar 4: Performance
Fast content delivery.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Marketing team adoption
- Support content management

### Phase 2: External (Q3-Q4 2026)
- Customer-facing content
- Partner portals

---

## Financial Projections

| Year | Efficiency Gain | External Revenue | Total |
|------|-----------------|------------------|-------|
| 2026 | $200K | $0 | $200K |
| 2027 | $500K | $100K | $600K |
| 2028 | $1M | $500K | $1.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Low adoption** | Training, intuitive UX |
| **Content quality** | Approval workflows |
| **Performance** | Caching, CDN |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Active Content Creators** | 50+ |
| **Pages Published/Month** | 200+ |
| **Developer Time Saved** | 20 hours/week |
| **User Satisfaction** | 4.5/5.0 |

---


<a id="project-structure-a57cabbf6c"></a>

## Project Structure — Module Cms

Fonte `project-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "project structure"
issues: []
discussions: []
title: "Project Structure — Module Cms"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
status: draft
~~~

</details>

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
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
```

## File Chiave

| File | Purpose |
|------|---------|
|  | Catalogo di tutto il sapere del modulo |
|  | Storico attività (ingest/query/lint) |
|  | Regole + trigger map locale |
|  | Concetti specifici del modulo |
|  | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
```

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

```mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
```

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](../rules)
- [Global Skills](../skills)
- [Global Commands](../commands)
- [Global Memories](../memories)

## Setup Initiale (per nuovi moduli)

```bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files
cp docs/wiki/rules/index.md docs/wiki/rules/
cp docs/wiki/skills/index.md docs/wiki/skills/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Cms"
```

---
*Pattern: On-Demand | Source: docs/wiki/*


<a id="project-sustainability-content-e9366165b8"></a>

## Sostenibilità — contenuto CMS (pagine e sezioni)

Fonte `project-sustainability-content.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità — contenuto CMS (pagine e sezioni)"
type: concept
module: Cms
status: decision-input
updated: 2026-10-15
tags: [sustainability, cms, content, bmad]
qmd: "contenuto di sostenibilità (ownership cms) cms"
~~~

</details>

# Contenuto di sostenibilità (ownership Cms)

## Perché questo modulo

Cms serve pagine e sezioni JSON per tenant (`SushiToJsons`). Qualsiasi
comunicazione «come sostenere / chi ci sostiene» è **contenuto editoriale**, non
logica Blade.

## Scopo business

Tenere in un solo posto (JSON tenant) la narrazione sostenibile: pagina dedicata
e eventuale blocco partner nel footer — senza inventare URL o copy nel tema.

## Superfici proposte (post-GO)

1. **Pagina** `sostieni` (o `collabora`) in `content/pages/` — modello economico,
   uso fondi, contatti, CTA; niente pagamento live finché governance manca.
2. **Sezione footer** — eventuale `support` / partner (vedi
   [footer-sponsorship tech-spec](../../../../../../bmad-output/footer-sponsorship/tech-spec.md)).
3. **Niente** HTML sponsor inline; solo riferimenti a asset Media.

## Outline pagina `/sostieni` (bozza editoriale)

1. Perché esiste FixCity (missione)
2. Impatto aggregato (da Fixcity KPI)
3. Come si finanzia oggi (B2G / grant / partner — testo onesto)
4. Come un Comune adotta o co-finanzia
5. Come un partner collabora (link policy)
6. Donazioni — solo se beneficiario definito; altrimenti «in preparazione»
7. Contatti e trasparenza

## Confini

- Cms non calcola KPI ticket
- Cms non approva contratti
- Filament Page/Section = editing; policy di pubblicazione resta umana

## Collegamenti

- Dossier: [project-sustainability](../../../../../../bmad-output/project-sustainability/README.md)
- Footer marketing: [footer-sponsorship](../../../../../../bmad-output/footer-sponsorship/README.md)
- Tenant opt-in: [project-sustainability-tenant-governance.md](../../Tenant/docs/project-sustainability-tenant-governance.md)
- Sixteen: [project-sustainability-front-office.md](../../../Themes/Sixteen/docs/project-sustainability-front-office.md)
- README Cms: [README.md](../../README.md)


<a id="psr4-autoload-cleanup-78dedbfe63"></a>

## psr4 autoload cleanup

Fonte `psr4-autoload-cleanup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "psr4 autoload cleanup"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "psr4 autoload cleanup"
issues: []
discussions: []
status: draft
~~~

</details>

# PSR-4 Autoload Cleanup (2026-03-09)

## Context
- Feature test file with invalid syntax triggered Composer parser anomalies and PSR-4 warning during autoload generation.

## Decision
- Normalize test file to valid syntax and keep only essential checks for block discovery/rendering integration.


<a id="psr4-autoload-remediation-bc807a5057"></a>

## psr4 autoload remediation

Fonte `psr4-autoload-remediation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "psr4 autoload remediation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "psr4 autoload remediation"
issues: []
discussions: []
status: draft
~~~

</details>

# PSR-4 Autoload Remediation (2026-03-09)

## Contesto

Warning autoload PSR-4 su file test Feature/CMS causati da pattern testuali ambigui per il parser di discovery classi.

## Intervento

1. cleanup dei commenti/pattern che possono generare match `class <token>` non intenzionali
2. mantenimento del namespace `Modules\\Cms\\Tests\\Feature`
3. nessun impatto sul comportamento funzionale dei test

## Nota

Intervento di igiene autoload: migliora signal/noise in `composer dump-autoload`.


<a id="readme-a876a52fb6"></a>

## README

Fonte `raw/README.md`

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
module: theme
topic: README
canonical: ../../../../Themes/docs/shared-components/README-Modules.md
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md


<a id="index-227028dd74"></a>

## index

Fonte `raw/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
~~~

</details>

# Raw Sources — Cms

Questo layer contiene le fonti grezze: documenti immutabili che l'LLM legge ma non modifica.

## Cosa appartiene al layer raw

Il layer raw per questo modulo/tema è **l'intera cartella `docs/`** (esclusa `docs/wiki/`):

| Cartella / file | Tipo |
|----------------|------|
| `docs/*.md` | Documentazione operativa, regole, guide |
| `docs/stories/` | User stories e specifiche |
| `docs/archived/` | Documenti superati ma consultabili |
| `docs/raw/` | Dump HTML, JSON, asset di analisi (questa cartella) |
| `docs/prompts/` | Prompt e istruzioni agentiche |

## Regola

> **I file raw non vengono riscritti.**
> Se serve una sintesi, va in `docs/wiki/`, non nella fonte.

## Dove va la sintesi

→ `docs/wiki/index.md` — catalogo dei nodi di conoscenza
→ `docs/wiki/log.md` — log append-only degli ingest
→ `docs/wiki/concepts/`, `entities/`, `summaries/` — pagine wiki tematiche

## Schema di riferimento

→ `docs/.schema/wiki_schema.md` (root progetto)
→ `docs/project/llm-wiki-module-adoption.md` (guida per moduli/temi)

---

title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Ultimo aggiornamento: 2026-04-15*


<a id="docs-directory-violation-reminder-1-256e25eb93"></a>

## .docs directory violation reminder 1

Fonte `raw/root-import/.docs-directory-violation-reminder-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder 1"
issues: []
discussions: []
~~~

</details>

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

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="docs-directory-violation-reminder-2-1790f60ff8"></a>

## .docs directory violation reminder 2

Fonte `raw/root-import/.docs-directory-violation-reminder-2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder 2"
issues: []
discussions: []
~~~

</details>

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

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22
Last verified: 2025-08-22


<a id="docs-directory-violation-reminder-3-13d15fba88"></a>

## .docs directory violation reminder 3

Fonte `raw/root-import/.docs-directory-violation-reminder-3.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder 3"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder 3"
issues: []
discussions: []
~~~

</details>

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

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="docs-directory-violation-reminder-38348e4482"></a>

## .docs directory violation reminder

Fonte `raw/root-import/.docs-directory-violation-reminder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ".docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder"
issues: []
discussions: []
~~~

</details>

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

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="business-logic-report-1-ed32049f5f"></a>

## business logic report 1

Fonte `raw/root-import/business-logic-report-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report 1"
issues: []
discussions: []
~~~

</details>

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
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="business-logic-report-2-304db52498"></a>

## business logic report 2

Fonte `raw/root-import/business-logic-report-2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report 2"
issues: []
discussions: []
~~~

</details>

# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.
# Business Logic Analysis Report - <nome progetto> Project

## Executive Summary

The <nome progetto> project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### <nome progetto> Module (Primary Business Logic)
#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records
  - ✅ Studio: 100 records
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\<nome progetto>\Models\User::factory()->count(50)->create();
\Modules\<nome progetto>\Models\Doctor::factory()->count(25)->create();
\Modules\<nome progetto>\Models\Appointment::factory()->count(100)->create();
\Modules\<nome progetto>\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The <nome progetto> project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (<nome progetto>), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.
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
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="business-logic-report-3-b2dfa8ea0c"></a>

## business logic report 3

Fonte `raw/root-import/business-logic-report-3.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report 3"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report 3"
issues: []
discussions: []
~~~

</details>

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
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="business-logic-report-192afe64df"></a>

## business logic report

Fonte `raw/root-import/business-logic-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report"
issues: []
discussions: []
~~~

</details>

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
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="changelog-1-9fce69a39e"></a>

## changelog 1

Fonte `raw/root-import/changelog-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog 1"
issues: []
discussions: []
~~~

</details>

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release


<a id="changelog-2-2472ed603f"></a>

## changelog 2

Fonte `raw/root-import/changelog-2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog 2"
issues: []
discussions: []
~~~

</details>

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release


<a id="changelog-3-7df9ef5f26"></a>

## changelog 3

Fonte `raw/root-import/changelog-3.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog 3"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog 3"
issues: []
discussions: []
~~~

</details>

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release


<a id="changelog-55ef441086"></a>

## changelog

Fonte `raw/root-import/changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog"
issues: []
discussions: []
~~~

</details>

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release


<a id="docs-directory-violation-reminder-1-2b32e39310"></a>

## docs directory violation reminder 1

Fonte `raw/root-import/docs-directory-violation-reminder-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "docs directory violation reminder 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs directory violation reminder 1"
issues: []
discussions: []
~~~

</details>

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
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="docs-directory-violation-reminder-8b4027a7eb"></a>

## docs directory violation reminder

Fonte `raw/root-import/docs-directory-violation-reminder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs directory violation reminder"
issues: []
discussions: []
~~~

</details>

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
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="license-1-dc1ea16bc6"></a>

## license 1

Fonte `raw/root-import/license-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license 1"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="license-2-a1bd38fa52"></a>

## license 2

Fonte `raw/root-import/license-2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license 2"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="license-3-d6436febd0"></a>

## license 3

Fonte `raw/root-import/license-3.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license 3"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license 3"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="license-renamed-1-724411414e"></a>

## license renamed 1

Fonte `raw/root-import/license-renamed-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license renamed 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license renamed 1"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="license-renamed-f84048f024"></a>

## license renamed

Fonte `raw/root-import/license-renamed.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license renamed"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license renamed"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="license-ff9c9ee55a"></a>

## license

Fonte `raw/root-import/license.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "license"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license"
issues: []
discussions: []
~~~

</details>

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
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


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

# 📄 Cms — English presentation

[![Domain-CMS](https://img.shields.io/badge/Domain-CMS%20Folio-00838F.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Pages that breathe Design Comuni.** Folio, CMS blocks, JSON content — frontoffice is first-class.

---

## Why it exists

Manages `/it` page composition without monolithic Blade hardcoding.

## Superpowers

- Laravel Folio + reusable blocks
- JSON-driven content
- Sixteen theme integration
- Filament content management

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Build **civic pages** modularly — one block at a time.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../..) |

---

**Module** `cms` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="redundancy-analysis-47194aee1d"></a>

## redundancy analysis

Fonte `redundancy-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "redundancy analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "redundancy analysis"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
status: stub
canonical: index.md
~~~

</details>

[Riferimento locale](../../index.md)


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

- Inventario [ridondanze cross-modulo](raccolta-funzionalita-parte-e.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report — Modulo Cms

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🟠 BaseTreeModel — Non estende Xot\BaseTreeModel

**File**: `app/Models/BaseTreeModel.php`

Implementa `HasRecursiveRelationships` e `HasRecursiveRelationshipsContract` direttamente, duplicando logica già presente in `Modules\Xot\Models\BaseTreeModel`.

**Azione suggerita**: Estendere `Xot\Models\BaseTreeModel` e aggiungere solo `MenuFactory` e `MediaCollection` specifici di Cms.

### 2. 🟠 BaseModelLang — Duplicato con Lang

| File | Modulo |
|------|--------|
| `app/Models/BaseModelLang.php` | Cms |
| `Modules/Lang/app/Models/BaseModelLang.php` | Lang |

Lang è il modulo canonico per i modelli di traduzione.

**Azione suggerita**: Cms dovrebbe estendere/importare la versione di Lang.

### 3. 🟡 Appearance Cluster — Duplicato con User

| File | Modulo |
|------|--------|
| `app/Filament/Clusters/Appearance.php` | Cms |
| `Modules/User/app/Filament/Clusters/Appearance.php` | User |

Verificare se entrambi i Cluster sono necessari.

### 4. 🟡 EventServiceProvider — Non usa XotBaseEventServiceProvider

**File**: `app/Providers/EventServiceProvider.php`

Estende `BaseEventServiceProvider` (Laravel) invece di `XotBaseEventServiceProvider`.

### 5. 🟠 ThemeComposer — copia storica fuori da PSR-4

Due file dichiarano `namespace Modules\Cms\View\Composers` e `class ThemeComposer`:

| Path | Effetto runtime |
|------|-----------------|
| [`app/View/Composers/ThemeComposer.php`](../../../app/View/Composers/ThemeComposer.php) | Caricato da autoload modulo (`"Modules\\Cms\\": "app/"` in [`composer.json`](../../../composer.json)). |
| `resources/views/Composers/ThemeComposer.php` | **Non incluso nell’autoload**: resta codice quasi gemello soggetto a deriva (“edito qui ma il sito usa l’altro”). |

Implementazioni divergono (es. **`getMenu`**: ciclo chiavi/`(string)` in `app/` vs assegnazione diretta nella copia sotto resources; branching `type/url` più difensivo in `app/`).

**Azione suggerita:** rimuovere o archiviare la copia sotto **`resources/views/Composers/`** dopo verifica grep che nessuno la importi tramite include manuale; finché coesiste tenerla nei triage refactor insieme a issue [#90](https://github.com/laraxot/base_fixcity_fila5/issues/90).

## Riepilogo

| Priorità | Problema | Stato |
|----------|----------|-------|
| 🟠 | BaseTreeModel non conforme | Da risolvere |
| 🟠 | BaseModelLang duplicato con Lang | Da unificare |
| 🟠 | ThemeComposer (copia in `resources/views/`) fuori autoload | Da bonificare / archiviare |
| 🟡 | Appearance Cluster duplicato con User | Da verificare |
| 🟡 | EventServiceProvider inconsistente | Da standardizzare |


<a id="redundancy-analysis-598fe06d9b"></a>

## redundancy analysis

Fonte `redundancy_analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "redundancy analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "redundancy analysis"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/redundancy_analysis.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/redundancy_analysis.md


<a id="page-content-to-section-e1f29ec92a"></a>

## page content to section

Fonte `refactoring/page-content-to-section.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page content to section"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page content to section"
issues: []
discussions: []
status: draft
~~~

</details>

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

## Impatto del Cambio

### Files Rinominati
- `PageContent.php` → `Section.php`
- `PageContentResource.php` → `SectionResource.php`
- `page-content-management.md` → `section-management.md`

### Namespace Aggiornati
```php
namespace Modules\Cms\Models;
namespace Modules\Cms\Filament\Resources;
namespace Modules\Cms\Filament\Resources\SectionResource\Pages;
```

### Struttura Dati Invariata
```php
protected $fillable = [
    'name',
    'slug',
    'blocks'
];
```

## Best Practices Emerse

1. **Naming**:
   - Usare nomi che riflettono il dominio
   - Evitare ambiguità con altri concetti
   - Seguire le convenzioni HTML5

2. **Organizzazione**:
   - Separare chiaramente le responsabilità
   - Mantenere la coerenza nella documentazione
   - Aggiornare tutti i riferimenti

3. **Documentazione**:
   - Documentare le motivazioni dei cambi
   - Mantenere collegamenti bidirezionali
   - Aggiornare esempi e riferimenti

## Collegamenti
- [Gestione Sezioni](raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Root](../../../../../../docs/sections.md)
- [Documentazione Pagine](raccolta-funzionalita-parte-d.md#page-management-58adb0869a)


<a id="register-disabled-implementation-db307d1705"></a>

## register disabled implementation

Fonte `register-disabled-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register disabled implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register disabled implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Implementazione Pagina Register Disabled

## Panoramica

Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di <main module>, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.

## Struttura Implementata

### 1. Configurazione JSON
**File**: `config/local/<directory progetto>/database/content/pages/register_disabled.json`

La pagina è configurata con due blocchi principali:

#### Hero Block
- **Tipo**: `hero`
- **Vista**: `pub_theme::components.blocks.hero.register_disabled`
- **Funzionalità**:
  - Titolo principale con messaggio di sospensione registrazioni
  - Sottotitolo esplicativo
  - Immagine di sfondo con overlay
  - Bottone CTA per tornare alla home
  - Informazioni di contatto opzionali (email e telefono)
  - Icona di avviso prominente

#### Feature Sections Block
- **Tipo**: `feature_sections`
- **Vista**: `pub_theme::components.blocks.feature_sections.register_disabled_info`
- **Sezioni**:
  1. **Perché le registrazioni sono sospese?** - Spiegazione delle possibili cause
  2. **Quando sarà possibile registrarsi nuovamente?** - Informazioni sui tempi
  3. **Hai già un account?** - Link per il login
  4. **Hai bisogno di assistenza?** - Contatti per supporto

### 2. View Blade Create

#### Hero View
**File**: `Themes/One/resources/views/components/blocks/hero/register_disabled.blade.php`

**Caratteristiche**:
- Layout responsive con design moderno
- Icona di avviso centrale con sfondo colorato
- Supporto per immagine di sfondo con overlay
- Sezione informazioni di contatto condizionale
- Link di ritorno alla home
- Personalizzazione completa di colori e stili

**Proprietà supportate**:
- `title` - Titolo principale
- `subtitle` - Sottotitolo descrittivo
- `image` - URL immagine di sfondo
- `cta_text` - Testo bottone principale
- `cta_link` - Link bottone principale
- `background_color` - Colore di sfondo
- `text_color` - Colore del testo
- `cta_color` - Colore del bottone
- `show_contact_info` - Mostra sezione contatti
- `contact_email` - Email di contatto
- `contact_phone` - Telefono di contatto

#### Feature Sections View
**File**: `Themes/One/resources/views/components/blocks/feature_sections/register_disabled_info.blade.php`

**Caratteristiche**:
- Grid responsive (1 colonna su mobile, 2 su desktop)
- Card design con shadow e hover effects
- Supporto icone SVG personalizzate per ogni sezione
- Call-to-action opzionali per sezione
- Sezione informativa aggiuntiva in evidenza

**Proprietà supportate**:
- `title` - Titolo della sezione
- `description` - Descrizione opzionale
- `sections` - Array di sezioni con:
  - `title` - Titolo sezione
  - `description` - Descrizione (supporta HTML)
  - `icon` - Nome icona SVG
  - `cta_text` - Testo link opzionale
  - `cta_link` - URL link opzionale

### 3. Traduzioni

Create traduzioni complete per italiano, inglese e tedesco:

**File**:
- `Themes/One/lang/it/register_disabled.php`
- `Themes/One/lang/en/register_disabled.php`
- `Themes/One/lang/de/register_disabled.php`

**Chiavi tradotte**:
- `contact_info.title` - Titolo sezione contatti
- `back_to_home` - Testo link ritorno home
- `additional_info.title` - Titolo informazioni aggiuntive
- `additional_info.description` - Descrizione informazioni aggiuntive

### 4. Icone Supportate

Il sistema supporta le seguenti icone SVG:
- `information-circle` - Informazioni generali
- `clock` - Tempo/attesa
- `user-circle` - Account utente
- `support` - Assistenza/supporto
- `calendar` - Calendario/appuntamenti
- `check-circle` - Conferma/completato
- `exclamation-triangle` - Avviso/attenzione

## Configurazione Multilingua

La pagina supporta completamente la localizzazione con content_blocks separati per ogni lingua:

```json
{
    "content_blocks": {
        "it": [ /* blocchi in italiano */ ],
        "en": [ /* blocchi in inglese */ ]
    }
}
```

## Personalizzazione

### Colori e Stili
I colori possono essere personalizzati tramite le proprietà del blocco hero:
- `background_color`: Classe Tailwind per lo sfondo
- `text_color`: Classe Tailwind per il testo
- `cta_color`: Classe Tailwind per il bottone

### Contenuti Dinamici
- Tutti i testi possono essere personalizzati tramite il JSON
- Le icone possono essere cambiate modificando il valore `icon` nelle sezioni
- I link possono utilizzare helper Laravel come `{{ route('home') }}`

## Responsive Design

Entrambe le view sono completamente responsive:
- **Mobile**: Layout a colonna singola, testi ridotti
- **Tablet**: Layout intermedio con spacing ottimizzato
- **Desktop**: Layout completo con grid a 2 colonne per le feature sections

## Accessibilità

Le view includono:
- Attributi ARIA appropriati
- Contrasto colori adeguato
- Navigazione keyboard-friendly
- Icone con significato semantico
- Struttura HTML semantica

## Testing e Validazione

Per testare l'implementazione:

1. Verificare che le view esistano nei percorsi corretti
2. Controllare che le traduzioni siano caricate
3. Testare il rendering su diversi dispositivi
4. Validare che i link funzionino correttamente
5. Verificare l'accessibilità con screen reader

## Manutenzione

Per aggiornamenti futuri:
- Modificare il JSON per cambiare contenuti
- Aggiornare le view Blade per modifiche di layout
- Estendere le traduzioni per nuove lingue
- Aggiungere nuove icone nel switch delle feature sections

## Collegamenti

- [Sistema Content Blocks](raccolta-funzionalita-parte-b.md#content-blocks-system-7505df7b83)
- [Architettura Content Blocks](raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
- [Documentazione Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder)

*Implementazione completata: gennaio 2025*


<a id="register-disabled-implementation-5b4c88d0f7"></a>

## register disabled implementation

Fonte `register_disabled_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register disabled implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register disabled implementation"
issues: []
discussions: []
module: theme
topic: register_disabled_implementation
canonical: ../../../Themes/docs/shared-components/register-disabled-implementation.md
status: superseded
superseded_by: registerisabled-implementation.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/register-disabled-implementation.md


<a id="registerisabled-implementation-47f0e3fc5e"></a>

## registerisabled implementation

Fonte `registerisabled-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "registerisabled implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "registerisabled implementation"
issues: []
discussions: []
module: theme
topic: registerisabled-implementation
canonical: ../../../Themes/docs/shared-components/register-disabled-implementation.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/register-disabled-implementation.md


<a id="research-dbfe57c901"></a>

## research

Fonte `research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "research"
issues: []
discussions: []
status: draft
~~~

</details>

# User Research - Cms Module

## Insights
- Gli sviluppatori preferiscono pattern consistenti basati su XotBase.
- La mancanza di tipi forti aumenta il tempo di debug del 30%.


<a id="risorse-ui-ux-d1355d35df"></a>

## risorse ui ux

Fonte `risorse-ui-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "risorse ui ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "risorse ui ux"
issues: []
discussions: []
status: draft
~~~

</details>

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

[Refactoring UI](https://www.refactoringui.com/) è una risorsa creata dagli sviluppatori di Tailwind CSS che offre consigli pratici per migliorare il design delle interfacce utente da una prospettiva di sviluppatore.

### Concetti Chiave

1. **Design con tattiche, non talento**
   - Utilizzare principi concreti anziché affidarsi solo alla creatività
   - Applicare regole pratiche che migliorano immediatamente il design

2. **Gerarchia visiva**
   - Non tutti gli elementi hanno la stessa importanza
   - Utilizzare dimensioni, colori e spaziature per guidare l'attenzione dell'utente

3. **Spaziature e layout**
   - Iniziare con più spazio bianco del necessario e poi ridurlo
   - Stabilire un sistema coerente di spaziature

4. **Sistema di colori**
   - Utilizzare HSL invece di HEX per un controllo più preciso
   - Definire in anticipo una palette completa di sfumature per ogni colore

5. **Profondità e dimensionalità**
   - Utilizzare le ombre per comunicare l'elevazione degli elementi
   - Sovrapporre elementi per creare livelli visivi

### Applicazione in il progetto

- Utilizzo del sistema di colori di DaisyUI integrato con una palette estesa basata sui principi di Refactoring UI
- Implementazione di una gerarchia visiva coerente in tutte le interfacce
- Creazione di un sistema di componenti che rispetta i principi di spaziatura e dimensionalità

## UXPin e Design Consistency

[UXPin](https://www.uxpin.com/) è una piattaforma di design che offre strumenti per creare prototipi interattivi e mantenere la coerenza del design. Le loro guide sulla [Design Consistency](https://www.uxpin.com/studio/blog/guide-design-consistency-best-practices-ui-ux-designers/) sono particolarmente rilevanti.

### Elementi di Consistency Design

1. **Consistency Esterna**
   - Aderenza alle convenzioni del settore medico/sanitario
   - Utilizzo di pattern familiari agli utenti di app sanitarie

2. **Consistency Interna**
   - Utilizzo coerente di elementi di design in tutta l'applicazione
   - Comportamento prevedibile dell'interfaccia

3. **Tipi di Consistency**
   - **Visiva**: Colori, tipografia, icone e stile coerenti
   - **Funzionale**: Comportamenti interattivi coerenti
   - **Interna**: Coerenza all'interno del prodotto
   - **Esterna**: Allineamento con altri prodotti o standard del settore

### Implementazione di Design Consistency in il progetto

1. **Design System**
   - Creazione di una libreria di componenti riutilizzabili
   - Documentazione completa di stili, pattern e linee guida

2. **Processi di Review**
   - Verifiche regolari della coerenza attraverso revisioni del design
   - Test di usabilità focalizzati sulla prevedibilità dell'interfaccia

3. **Framework per la Consistency**
   - Utilizzo di DaisyUI come base per garantire coerenza visiva
   - Estensione con regole specifiche per il progetto

## Awwwards

[Awwwards](https://www.awwwards.com/) è una piattaforma che riconosce e promuove il talento e l'innovazione nelle migliori esperienze web. Sebbene si concentri su design all'avanguardia, offre ispirazione per elementi specifici dell'interfaccia utente.

### Come utilizzare Awwwards per il progetto

1. **Ispirazione mirata**
   - Ricerca di interfacce nel settore sanitario
   - Analisi di soluzioni innovative per problemi di UX specifici

2. **Studio delle tendenze**
   - Micro-interazioni che migliorano l'esperienza utente
   - Tecniche di animazione sottili per feedback visivi

3. **Bilanciamento tra innovazione e usabilità**
   - Adattare le tendenze moderne mantenendo l'usabilità per utenti non tecnici
   - Prioritizzare l'accessibilità rispetto agli effetti visivi complessi

## CSS-Tricks

[CSS-Tricks](https://css-tricks.com/) è una risorsa preziosa per soluzioni pratiche di CSS e design frontend, con articoli dettagliati, tutorial e snippets.

### Risorse Utili di CSS-Tricks per il progetto

1. **Layout e Responsività**
   - Tecniche di flexbox e grid per layout complessi
   - Strategie per interfacce responsive che funzionano su tutti i dispositivi

2. **Accessibilità**
   - Implementazione di ARIA per migliorare l'accessibilità
   - Tecniche di contrasto e leggibilità

3. **Performance**
   - Ottimizzazione del caricamento CSS
   - Tecniche di animazione efficiente

4. **Integrazione con Tailwind e DaisyUI**
   - Estensione delle funzionalità con CSS personalizzato
   - Risoluzione di casi d'uso specifici non coperti dai framework

## Smashing Magazine

[Smashing Magazine](https://www.smashingmagazine.com/guides/ux-design/) offre guide approfondite su UX design, con articoli dettagliati su principi, metodologie e studi di caso.

### Principi UX di Smashing Magazine applicabili a il progetto

1. **User-Centered Design**
   - Concentrarsi sui bisogni degli utenti (personale medico e pazienti)
   - Condurre ricerche utente per informare le decisioni di design

2. **Chiarezza e Semplicità**
   - Ridurre il carico cognitivo nelle interfacce complesse
   - Eliminare elementi non essenziali

3. **Design Responsivo e Inclusivo**
   - Progettare per tutti i dispositivi e capacità degli utenti
   - Considerare le limitazioni degli utenti anziani o con disabilità

4. **Prototyping e Testing**
   - Utilizzare prototipi per validare le idee prima dell'implementazione
   - Testare continuamente con utenti reali

## Frontend Mentor

[Frontend Mentor](https://www.frontendmentor.io/) offre sfide di codifica frontend che permettono di migliorare le competenze di implementazione UI.

### Valore per il progetto

1. **Implementazione Pratica**
   - Esercitazioni su componenti simili a quelli necessari per il progetto
   - Soluzioni ottimizzate per componenti comuni

2. **Comunità e Feedback**
   - Accesso a diverse soluzioni per lo stesso problema di design
   - Confronto di approcci per identificare best practices

3. **Miglioramento Continuo**
   - Formazione continua del team su nuove tecniche
   - Stimolo alla ricerca di soluzioni efficienti

## Best Practices per UI/UX

Combinando le risorse di [Prographers](https://prographers.com/blog/8-ui-ux-best-practices-for-the-successful-performance-of-the-website) e [BairesDev](https://www.bairesdev.com/blog/timeless-ux-design-best-practices/), emergono diverse best practices fondamentali per il successo di il progetto.

### Best Practices Fondamentali

1. **Consistency e Prevedibilità**
   - Interfacce coerenti che riducono il carico cognitivo
   - Comportamenti prevedibili che creano fiducia

2. **Feedback Chiaro**
   - Risposte immediate alle azioni dell'utente
   - Indicatori di stato visibili (caricamento, successo, errore)

3. **Accessibilità**
   - Design inclusivo per utenti con disabilità
   - Conformità agli standard WCAG

4. **Efficienza e Flessibilità**
   - Percorsi ottimizzati per attività frequenti
   - Scorciatoie per utenti esperti

5. **Design Estetico e Minimalista**
   - Eliminazione di elementi non necessari
   - Enfasi sulla funzionalità sopra la decorazione

6. **Mobile-First Design**
   - Progettazione iniziale per dispositivi mobili
   - Adattamento progressivo per schermi più grandi

7. **Personalizzazione**
   - Adattamento dell'interfaccia alle preferenze dell'utente
   - Memorizzazione delle impostazioni più utilizzate

8. **Prevenzione degli Errori**
   - Design che impedisce errori prima che avvengano
   - Messaggi di errore chiari e costruttivi

## Tailwind CSS Plus

[Tailwind CSS Plus](https://tailwindcss.com/plus) offre componenti e template premium che possono accelerare lo sviluppo di il progetto.

### Benefici per il progetto

1. **Componenti Premium**
   - Accesso a componenti di alta qualità specifici per applicazioni web
   - Soluzioni precostituite per casi d'uso comuni

2. **Risparmio di Tempo**
   - Riduzione del tempo di sviluppo per componenti complessi
   - Partenza da basi solide invece che da zero

3. **Integrazione con DaisyUI**
   - Compatibilità con l'ecosistema Tailwind
   - Estensione delle funzionalità di DaisyUI per casi specifici

4. **Accesso a Risorse Educative**
   - Tutorial avanzati sulle tecniche di Tailwind
   - Best practices per design system scalabili

## Applicazione Pratica in il progetto

Ecco come integrare tutte queste risorse in un approccio coerente per il progetto:

### Processo di Design

1. **Audit e Analisi**
   - Valutare l'interfaccia esistente rispetto ai principi di Refactoring UI
   - Identificare problemi di consistency utilizzando i principi di UXPin

2. **Creazione di un Design System**
   - Sviluppare una libreria di componenti basata su DaisyUI
   - Documentare pattern e linee guida per il team

3. **Prototyping e Test**
   - Creare prototipi rapidi per nuove funzionalità
   - Testare con utenti reali prima dell'implementazione

4. **Implementazione**
   - Utilizzare Tailwind CSS e DaisyUI come base
   - Integrare soluzioni da CSS-Tricks per casi specifici

5. **Miglioramento Continuo**
   - Raccogliere feedback dagli utenti
   - Iterare sul design in base ai dati di utilizzo

### Esempio: Miglioramento della Dashboard Medica

```blade
<div class="container mx-auto p-4">
  <!-- Statistiche principali con principi di Refactoring UI -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="stat-card">
      <div class="stat-title">Pazienti Attivi</div>
      <div class="stat-value">{{ $stats->active_patients }}</div>
      <div class="stat-desc">
        <span class="{{ $stats->patients_trend > 0 ? 'text-success' : 'text-error' }}">
          {{ $stats->patients_trend }}% rispetto al mese scorso
        </span>
      </div>
    </div>
    <!-- Altre statistiche -->
  </div>

  <!-- Lista appuntamenti con principi di UXPin -->
  <div class="card bg-base-100 shadow-lg">
    <div class="card-body">
      <div class="flex justify-between items-center mb-4">
        <h2 class="card-title">Appuntamenti Odierni</h2>
        <div class="btn-group">
          <button class="btn btn-sm">Oggi</button>
          <button class="btn btn-sm btn-ghost">Settimana</button>
          <button class="btn btn-sm btn-ghost">Mese</button>
        </div>
      </div>

      <!-- Tabella con principi di CSS-Tricks -->
      <div class="overflow-x-auto">
        <!-- Contenuto tabella -->
      </div>
    </div>
  </div>
</div>
```

### Formazione del Team

Per massimizzare il valore di queste risorse:

1. **Workshop interni**
   - Sessioni di formazione sui principi di Refactoring UI
   - Esercitazioni pratiche da Frontend Mentor

2. **Linee guida documentate**
   - Creazione di un wiki interno con best practices
   - Esempi concreti di implementazione per il progetto

3. **Revisioni regolari**
   - Code review focalizzate su UI/UX
   - Sessioni di feedback con stakeholder e utenti

## Conclusione

L'integrazione di queste diverse risorse permette di creare un'interfaccia utente per il progetto che sia non solo esteticamente piacevole, ma anche altamente usabile, accessibile e performante.

L'approccio combinato sfrutta:
- I principi di design tattico di Refactoring UI
- La consistency e coerenza promossa da UXPin
- L'ispirazione creativa di Awwwards
- Le soluzioni tecniche di CSS-Tricks
- Le metodologie UX di Smashing Magazine
- Le sfide pratiche di Frontend Mentor
- Le best practices consolidate del settore
- L'efficienza di Tailwind CSS e DaisyUI

Il risultato sarà un'interfaccia che soddisfa le esigenze di pazienti e operatori sanitari, contribuendo al successo complessivo della piattaforma il progetto.


<a id="risorse-ui-ux-91042e59d6"></a>

## risorse ui ux

Fonte `risorse_ui_ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "risorse ui ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "risorse ui ux"
issues: []
discussions: []
module: theme
topic: risorse_ui_ux
canonical: ../../../Themes/docs/shared-components/risorse-ui-ux.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/risorse-ui-ux.md


<a id="docs-directory-violation-reminder-2-8be4862f09"></a>

## docs directory violation reminder

Fonte `root-md-files/docs-directory-violation-reminder-2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs directory violation reminder"
issues: []
discussions: []
~~~

</details>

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
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="routing-frontoffice-5d1c689dc9"></a>

## routing frontoffice

Fonte `routing-frontoffice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "routing frontoffice"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "routing frontoffice"
issues: []
discussions: []
status: draft
~~~

</details>

# Routing Frontoffice (Cms)

- Tutte le rotte pubbliche (homepage, pagine, login, prediction markets, ecc.) sono gestite tramite Folio e Volt.
- Non inserire MAI rotte frontoffice in routes/web.php.
- Per le regole generali vedere anche ../Xot/docs/routing-best-practices.mdc.


<a id="rules-index-f0aca9f681"></a>

## rules index

Fonte `rules-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rules index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rules index"
issues: []
discussions: []
status: draft
~~~

</details>

# Rules Index

This module follows the global Laraxot coding standards.

- [Coding Standards](../../../../docs/laraxot-coding-standards.md)
- [CMS Theme Template Runtime Architecture](raccolta-interfaccia.md#cms-theme-template-runtime-architecture-e84eee3177) - Canonical runtime rules and anti-regression guardrails for theme/template/CMS.
- [Template Theme CMS Reference](raccolta-interfaccia-parte-c.md#template-theme-cms-reference-2ac81afc57) - Canonical runtime map for troubleshooting.
- [Package Dependency Chaos Map](raccolta-funzionalita-parte-d.md#package-dependency-chaos-map-726eb1c339) - Package-level risk map for CMS runtime.
- [Dependency Intelligence](raccolta-funzionalita-parte-b.md#dependency-intelligence-535a24e29f) - Vincoli modulo e versioni installate dal lock corrente.
- [Chaos Monkey Recovery Playbook](raccolta-funzionalita-parte-a.md#chaos-monkey-recovery-playbook-bf225f879b) - Recovery protocol for template/theme/CMS faults.
- [Composer Packages Study Rules](../../../../docs/rules/composer-packages-study-rules.md) - Regole operative per dipendenze e drift da composer show.


<a id="safe-5d1df0d7f5"></a>

## safe

Fonte `safe.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "safe"
type: note
tags: [documentation, cms, testing]
created: 2026-09-26
updated: 2026-10-20
qmd: "safe thecodingmachine cms json filesystem test"
issues: []
discussions: []
status: active
related:
  - ./00-index.md
  - ./scopo.md
  - ./content-blocks-architecture.md
~~~

</details>

# Utilizzo di Safe nel modulo Cms

Indice: [00-INDEX.md](../../00-index.md) · scopo: [scopo.md](raccolta-funzionalita-parte-f.md#scopo-5d013d0bdc).

## Perché qui

Cms legge/scrive JSON e path di tenant. `file_get_contents` / `json_decode` nativi tornano `false` e PHPStan li tratta come `string|false`: i test che assumono stringa "funzionano" finché il path è sbagliato. Safe forza l'errore esplicito — allinea runtime e analisi statica allo scopo (contenuto JSON affidabile).

## Introduzione

[Safe](https://github.com/thecodingmachine/safe) fornisce versioni sicure delle funzioni PHP native: lanciano eccezioni anziché restituire `false`.

## Installazione

Per installare Safe nel progetto, eseguire:

```bash
composer require thecodingmachine/safe
```

## Utilizzo Base

### Prima (senza Safe)

```php
$content = file_get_contents('file.txt');
if ($content === false) {
    throw new Exception('Impossibile leggere il file file.txt');
}

$data = json_decode($content, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    throw new Exception('JSON non valido: ' . json_last_error_msg());
}
```

### Dopo (con Safe)

```php
use function Safe\file_get_contents;
use function Safe\json_decode;

$content = file_get_contents('file.txt'); // Lancia un'eccezione se il file non esiste
$data = json_decode($content, true); // Lancia un'eccezione se il JSON non è valido
```

## Integrazione con PHPStan

<!--
GateGuard facts:
1. Supersedes nothing — corrects stale neon.dist advice in this same safe.md.
2. Linked from 00-INDEX.md and scopo.md (related).
3. Edit existing file; not a new doc.
4. User: "devi utilizzare laravel/phpstan.neon e solo io posso modificarlo, non puoi creare altri .neon"
-->

Gate unico del monorepo: solo `laravel/phpstan.neon` (modifica = solo umano; agenti mai `-c` / neon di modulo). Canon: [phpstan-single-neon-config](../../Xot/docs/wiki/memories/phpstan-single-neon-config.md).

Per garantire che tutte le funzioni PHP siano utilizzate in modo sicuro, è possibile installare la regola PHPStan di Safe:

```bash
composer require --dev thecodingmachine/phpstan-safe-rule
```

Se serve includere `phpstan-safe-rule.neon`, **chiedere all'umano** di aggiornare `laravel/phpstan.neon`. Non creare `phpstan.neon.dist` di modulo (legacy/archivio, non gate) e non usare `-c` verso altri `.neon`.

## Migrazione Automatica

Per convertire automaticamente tutte le funzioni PHP nelle loro varianti safe, utilizzare Rector:

```bash
composer require --dev rector/rector
vendor/bin/rector process Modules/Cms/app --config vendor/thecodingmachine/safe/rector-migrate.php
```

## Funzioni Supportate

Safe supporta tutte le funzioni PHP principali che restituiscono `false` in caso di errore, tra cui:

- File system (`file_get_contents`, `file_put_contents`, `mkdir`, ...)
- JSON (`json_decode`, `json_encode`, ...)
- Stringhe (`substr`, `strpos`, ...)
- Array (`array_merge`, `array_search`, ...)
- Date (`date`, `date_create`, ...)
- cURL (`curl_init`, `curl_exec`, ...)
- E molte altre...

## Gestione delle Eccezioni

Tutte le funzioni Safe lanciano eccezioni specifiche per ciascun gruppo di funzioni:

```php
try {
    $content = Safe\file_get_contents('file.txt');
} catch (Safe\Exceptions\FilesystemException $e) {
    // Gestire l'errore specifico del file system
}

try {
    $data = Safe\json_decode($content);
} catch (Safe\Exceptions\JsonException $e) {
    // Gestire l'errore specifico del JSON
}
```

## Performance

L'impatto sulle performance è minimo, circa 700μs per richiesta. Questo è un compromesso accettabile rispetto al miglioramento della sicurezza e della leggibilità del codice.


<a id="schema-org-web-pages-83e71742ff"></a>

## schema org web pages

Fonte `schema-org-web-pages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schema org web pages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schema org web pages"
issues: []
discussions: []
status: draft
~~~

</details>

# schema.org web page types

Reference: https://schema.org/WebPage and subtypes.

## Type hierarchy

```
Thing
  CreativeWork
    WebPage
      AboutPage
      CheckoutPage
      CollectionPage
        MediaGallery
      ContactPage
      FAQPage
      ItemPage
      ProfilePage
      QAPage
      SearchResultsPage
```

## Type definitions and when to use each

### WebPage

The base type for any web page. Use it when no more specific subtype fits.

Key own properties:

| Property | Type | Description |
|---|---|---|
| `breadcrumb` | BreadcrumbList, Text | Navigation hierarchy for the page. |
| `lastReviewed` | Date | Date the content was last reviewed for accuracy. |
| `mainContentOfPage` | WebPageElement | The primary content area of the page. |
| `primaryImageOfPage` | ImageObject | The main image shown on the page. |
| `relatedLink` | URL | Links to related pages. |
| `reviewedBy` | Organization, Person | Who reviewed the content. |
| `significantLink` | URL | High-traffic non-navigation links on the page. |
| `speakable` | SpeakableSpecification, URL | Sections suitable for text-to-speech. |
| `specialty` | Specialty | Domain speciality of the content. |

Key inherited properties from `CreativeWork`:

| Property | Type | Description |
|---|---|---|
| `headline` | Text | The page title. Maps to the HTML `<title>`. |
| `description` | Text | Short description; maps to meta description. |
| `datePublished` | Date, DateTime | Publication date. |
| `dateModified` | Date, DateTime | Last modification date. |
| `author` | Person, Organization | Content author. |
| `publisher` | Person, Organization | Site or brand publishing the content. |
| `image` | ImageObject, URL | Representative image. |
| `keywords` | DefinedTerm, Text, URL | Relevant topics. |
| `inLanguage` | Language, Text | Content language (e.g. `'it'`, `'en'`). |
| `mainEntity` | Thing | The primary subject described by the page. |
| `about` | Thing | The topic the page is about. |

Key inherited properties from `Thing`:

| Property | Type | Description |
|---|---|---|
| `name` | Text | Page name. |
| `url` | URL | Canonical URL of the page. |
| `identifier` | PropertyValue, Text, URL | Unique identifier. |
| `sameAs` | URL | URLs of related pages (other locales, social profiles). |
| `alternateName` | Text | Alternative names. |

### ProfilePage

Use for pages that represent an individual person's or organization's profile.
It has no properties of its own beyond those inherited from `WebPage`. The type
itself signals the semantic purpose to search engines.

Use on: user profile pages, speaker pages, author pages.

Recommended additional markup: set `mainEntity` to the `Person` or `Organization`
described by the page.

### ItemPage

Use for pages devoted to a single item: a product, a hotel, an event, an article.

The type signals to search engines that this page is the canonical detail view for
one discrete entity. Combine it with the `mainEntity` property pointing to the
relevant type (e.g. `Event`, `Article`, `Product`).

Use on: single event detail pages, single article pages.

### CollectionPage

Use for pages that aggregate multiple related items: a list of events, an archive,
a gallery.

Subtype `MediaGallery` is available for collections of media items.

Use on: events listing page, articles archive, search results (but prefer
`SearchResultsPage` for search result pages).

### SearchResultsPage

Use for pages showing search results. Inherits all `WebPage` properties. The
type declaration alone is the signal; there are no additional own properties.

### ContactPage

Use for contact pages. No additional own properties.

### FAQPage

Use for FAQ pages. Combine with `mainEntity` containing `Question`/`Answer` markup
for individual FAQ entries.

### AboutPage

Use for about/company pages.

## Page-to-type mapping for LaravelPizza

| Page slug | JSON file | schema.org type | Notes |
|---|---|---|---|
| `home` | `home.json` | `WebPage` | General landing page. |
| `events` | `events.json` | `CollectionPage` | List of events. |
| `events.view` (event detail) | `events/view.json` | `ItemPage` | Single event. Combine with `Event` as `mainEntity`. |
| `about` | `about.json` | `AboutPage` | Community about page. |
| `contact` | `contact.json` | `ContactPage` | Contact form page. |
| `privacy` | `privacy.json` | `WebPage` | Legal page; no more specific type exists. |
| `terms` | `terms.json` | `WebPage` | Legal page; no more specific type exists. |
| User profile (future) | — | `ProfilePage` | Set `mainEntity` to `Person`. |
| Articles archive (future) | — | `CollectionPage` | |
| Single article (future) | — | `ItemPage` | Combine with `Article` as `mainEntity`. |

## How to add JSON-LD to CMS-driven pages

### Approach

Add a `schema-org` block to the `content_blocks` of each page JSON. The block
renders a `<script type="application/ld+json">` tag in the page head or body.

The block component receives a `schema` object with the structured data. It must
output the JSON-LD script tag and nothing else visible.

### Block structure in the page JSON

```json
{
    "type": "schema-org",
    "slug": "schema-home",
    "data": {
        "view": "pub_theme::components.blocks.schema-org.webpage",
        "schema": {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Laravel Pizza Meetups",
            "description": "The community for Laravel, Filament and Livewire developers.",
            "url": "https://laravelpizza.com/it/",
            "inLanguage": "it",
            "publisher": {
                "@type": "Organization",
                "name": "Laravel Pizza",
                "url": "https://laravelpizza.com"
            }
        }
    }
}
```

### ItemPage example for event detail

```json
{
    "type": "schema-org",
    "slug": "schema-event-detail",
    "data": {
        "view": "pub_theme::components.blocks.schema-org.webpage",
        "schema": {
            "@context": "https://schema.org",
            "@type": "ItemPage",
            "name": "Event Details - Laravel Pizza Meetups",
            "description": "Details for this Laravel Pizza meetup event.",
            "url": "https://laravelpizza.com/it/events/event-slug",
            "inLanguage": "it",
            "mainEntity": {
                "@type": "Event",
                "name": "Laravel Pizza Roma",
                "startDate": "2026-04-15T19:00:00+02:00",
                "location": {
                    "@type": "Place",
                    "name": "Roma, Italia"
                }
            }
        }
    }
}
```

For event detail pages the `mainEntity` values are dynamic. The Blade component
should accept dynamic overrides from the Volt page rather than reading them only
from the JSON.

### CollectionPage example for events list

```json
{
    "type": "schema-org",
    "slug": "schema-events-list",
    "data": {
        "view": "pub_theme::components.blocks.schema-org.webpage",
        "schema": {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "Upcoming Events - Laravel Pizza Meetups",
            "description": "Browse all upcoming Laravel developer meetups.",
            "url": "https://laravelpizza.com/it/events",
            "inLanguage": "it",
            "publisher": {
                "@type": "Organization",
                "name": "Laravel Pizza",
                "url": "https://laravelpizza.com"
            }
        }
    }
}
```

### ProfilePage example

```json
{
    "type": "schema-org",
    "slug": "schema-profile",
    "data": {
        "view": "pub_theme::components.blocks.schema-org.webpage",
        "schema": {
            "@context": "https://schema.org",
            "@type": "ProfilePage",
            "name": "User Profile - Laravel Pizza",
            "url": "https://laravelpizza.com/it/profile/username",
            "inLanguage": "it",
            "mainEntity": {
                "@type": "Person",
                "name": "Mario Rossi",
                "url": "https://laravelpizza.com/it/profile/mario-rossi"
            }
        }
    }
}
```

## Blade component for schema-org block

The component lives at:
`Themes/Meetup/resources/views/components/blocks/schema-org/webpage.blade.php`

Minimal implementation:

```blade
@php
    $output = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $output !!}
</script>
```

The component must be pushed to the `<head>` section. Use Laravel's `@push`
directive if the layout supports a `head` stack:

```blade
@push('head')
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush
```

## URL canonicalization with mcamara/laravel-localization

The `url` field in JSON-LD must always use the localized canonical URL. In Blade:

```blade
@php
    $canonicalUrl = LaravelLocalization::getLocalizedURL(
        LaravelLocalization::getCurrentLocale(),
        null,
        [],
        true
    );
@endphp
```

For pages where the URL is static (home, events list, contact), the value can be
hardcoded in the JSON file per locale. For dynamic pages (event detail, user profile)
the URL must be generated at render time and passed to the block component from the
Volt page.

## hreflang and sameAs

Use the `sameAs` property to cross-reference the same page in other locales:

```json
{
    "@type": "WebPage",
    "url": "https://laravelpizza.com/it/events",
    "inLanguage": "it",
    "sameAs": [
        "https://laravelpizza.com/en/events",
        "https://laravelpizza.com/de/events"
    ]
}
```

This complements the `<link rel="alternate" hreflang="...">` tags in the page head.

## Properties used in this project per page type

### Minimum required for all page types

- `@context`: always `"https://schema.org"`
- `@type`: the appropriate type from the mapping table above
- `name`: page title (matches the JSON `title` field)
- `url`: localized canonical URL
- `inLanguage`: current locale code (e.g. `"it"`, `"en"`)

### Recommended additions

- `description`: a short description of the page
- `publisher`: the `Organization` object for Laravel Pizza
- `datePublished` / `dateModified`: from the JSON `created_at` / `updated_at` fields
- `breadcrumb`: for deep pages (event detail, user profile)
- `primaryImageOfPage`: for pages with a hero image
- `mainEntity`: for `ItemPage` and `ProfilePage`

### Organization object (reuse across all pages)

```json
{
    "@type": "Organization",
    "name": "Laravel Pizza",
    "url": "https://laravelpizza.com",
    "logo": {
        "@type": "ImageObject",
        "url": "https://laravelpizza.com/images/logo.png"
    }
}
```

## What not to include

- Do not include properties without values. Omit rather than set to `null` or `""`.
- Do not include `datePublished` / `dateModified` on static legal pages unless
  the dates are meaningful.
- Do not use `SearchResultsPage` for the events list. That type is for pages
  showing results of a user-initiated search query. Use `CollectionPage` instead.

## References

- https://schema.org/WebPage
- https://schema.org/ProfilePage
- https://schema.org/ItemPage
- https://schema.org/CollectionPage
- https://schema.org/SearchResultsPage
- `laravel/Modules/Cms/docs/content-blocks-system.md`
- `laravel/Modules/Lang/docs/laravel-localization-complete-guide.md`
