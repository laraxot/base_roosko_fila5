---
title: "Cms · Interfaccia parte a"
type: reference
qmd: "Cms Interfaccia parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Interfaccia parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [page show](#page-show-c3f5132294) · `components/page-show.md`
- [page side content](#page-side-content-521a3e1637) · `components/page-side-content.md`
- [page](#page-953406614f) · `components/page.md`
- [product management](#product-management-a4b259c039) · `components/product-management.md`
- [section component](#section-component-9662b1e945) · `components/section-component.md`
- [section](#section-04635cb10c) · `components/section.md`
- [structure](#structure-ea3521961a) · `components/structure.md`
- [todo management](#todo-management-54c925c5ea) · `components/todo-management.md`
- [view components](#view-components-d5f2f77a86) · `components/view-components.md`
- [volt folio example](#volt-folio-example-d338dd6f68) · `components/volt-folio-example.md`
- [volt folio integration](#volt-folio-integration-6c0e029272) · `components/volt-folio-integration.md`
- [volt introduction](#volt-introduction-98f16317fa) · `components/volt-introduction.md`
- [volt web app](#volt-web-app-6ed019f2e6) · `components/volt-web-app.md`
- [components](#components-000ec40866) · `components.md`
- [Cms — mai Filament*, sempre XotBase*](#xotbase-never-extend-filament-3208a4e383) · `concepts/xotbase-never-extend-filament.md`
- [convenzioni namespace filament](#convenzioni-namespace-filament-24fe25af78) · `convenzioni-namespace-filament.md`
- [convenzioni namespace filament](#convenzioni-namespace-filament-2be8e5cbbe) · `convenzioni_namespace_filament.md`
- [create theme](#create-theme-7183f8959b) · `create-theme.md`
- [create theme](#create-theme-fcb628f5ce) · `create_theme.md`
- [custom components](#custom-components-e914f4e01e) · `custom-components.md`
- [custom components](#custom-components-7b04775efd) · `custom_components.md`
- [Customizing Your Site](#customizing-your-site-styles-dc3a2b506d) · `customizing-your-site-styles.md`
- [daisyui componenti](#daisyui-componenti-01143eb5d1) · `daisyui-componenti.md`
- [daisyui componenti](#daisyui-componenti-9f91ac0f2e) · `daisyui_componenti.md`
- [Design Comuni — accesso-servizio](#design-comuni-accesso-servizio-7a51668cb6) · `design-comuni-accesso-servizio.md`
- [design comuni argomenti](#design-comuni-argomenti-28937f14a2) · `design-comuni-argomenti.md`
- [design comuni argomento](#design-comuni-argomento-80c75e579e) · `design-comuni-argomento.md`
- [design comuni batch parity](#design-comuni-batch-parity-4413634b89) · `design-comuni-batch-parity.md`
- [design comuni faq](#design-comuni-faq-ebd24d545b) · `design-comuni-faq.md`
- [design comuni homepage](#design-comuni-homepage-2a31d35a15) · `design-comuni-homepage.md`
- [design comuni index](#design-comuni-index-9313031e37) · `design-comuni-index.md`
- [design comuni page census](#design-comuni-page-census-ac7cd8e22e) · `design-comuni-page-census.md`
- [design comuni risultati ricerca](#design-comuni-risultati-ricerca-23d9c3bfaa) · `design-comuni-risultati-ricerca.md`
- [design comuni segnalazioni elenco](#design-comuni-segnalazioni-elenco-d43ff022c8) · `design-comuni-segnalazioni-elenco.md`
- [design comuni services implementation](#design-comuni-services-implementation-606aed2ece) · `design-comuni-services-implementation.md`
- [design comuni index](#design-comuni-index-226914ba8b) · `design_comuni_index.md`
- [git conflicts themes resolution](#git-conflicts-themes-resolution-e805171ee7) · `errors/git-conflicts-themes-resolution.md`
- [livewire property event not found](#livewire-property-event-not-found-68e9636e29) · `errors/livewire-property-event-not-found.md`
- [pub theme view not found](#pub-theme-view-not-found-daefc9cc00) · `errors/pub-theme-view-not-found.md`
- [pub theme view not found](#pub-theme-view-not-found-47e9412d3a) · `errors/pub_theme-view-not-found.md`
- [class extension rules](#class-extension-rules-e8aa703ecb) · `filament/class-extension-rules.md`
- [componenti blade](#componenti-blade-7a1700729c) · `filament/componenti-blade.md`
- [filament 4x compatibility](#filament-4x-compatibility-535cd21325) · `filament-4x-compatibility.md`
- [filament 5x compatibility](#filament-5x-compatibility-cacb8a85f4) · `filament-5x-compatibility.md`
- [filament architecture principles](#filament-architecture-principles-2d42b7cbcf) · `filament-architecture-principles.md`
- [filament blade components 1](#filament-blade-components-collegamenti-b0f278eff1) · `filament-blade-components-collegamenti.md`
- [filament blade components 1](#filament-blade-components-usage-cms-6a3e40e111) · `filament-blade-components-usage-cms.md`
- [filament blade components](#filament-blade-components-09188d181f) · `filament-blade-components.md`

<a id="page-show-c3f5132294"></a>

## page show

Fonte `components/page-show.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page show"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page show"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente Livewire Page/Show

## Descrizione
Il componente `x-page.show` è un componente Livewire che sostituisce la funzione `$_theme->showPageContent()` per visualizzare il contenuto delle pagine. Questo componente fornisce un modo più moderno e flessibile per rendere i contenuti delle pagine, sfruttando la potenza di Livewire.

## Vantaggi
- **Performance migliorate**: Caricamento asincrono dei contenuti
- **Reattività**: Aggiornamenti dinamici della pagina senza necessità di ricaricare
- **Riusabilità**: Componente standardizzato per tutte le pagine
- **Manutenibilità**: Separazione delle responsabilità tra logica e presentazione

## Utilizzo

### Sintassi di base
```blade
<x-page.show slug="home" />
```

### Parametri
| Parametro | Tipo     | Obbligatorio | Descrizione                               |
|-----------|----------|--------------|-------------------------------------------|
| slug      | string   | Sì           | Lo slug della pagina da visualizzare      |
| theme     | string   | No           | Il tema da utilizzare (opzionale)         |
| cache     | boolean  | No           | Se abilitare la cache (default: true)     |

### Esempio completo
```blade
<x-page.show
    slug="chi-siamo"
    :theme="$currentTheme"
    :cache="false"
/>
```

## Implementazione

### File principali
- **Livewire Component**: `Modules/Cms/app/Http/Livewire/Page/Show.php`
- **View**: `Modules/Cms/resources/views/livewire/page/show.blade.php`

### Componente Blade
Per utilizzare il componente nei file Blade, è necessario registrarlo in `AppServiceProvider` o in un service provider dedicato:

```php
// In un service provider
Blade::component('page.show', \Modules\Cms\Http\Livewire\Page\Show::class);
```

### Conversione dalla versione precedente

#### Vecchio metodo
```blade
{!! $_theme->showPageContent('home') !!}
```

#### Nuovo metodo
```blade
<x-page.show slug="home" />
```

## Integrazione con altri componenti
Il componente Page/Show può essere facilmente integrato con altri componenti Livewire o Blade:

```blade
<div class="container">
    <x-page.show slug="home" />

    <x-page.comments :page-id="$pageId" />
</div>
```

## Debugging
Per visualizzare informazioni di debug sul caricamento della pagina, è possibile passare il parametro `debug`:

```blade
<x-page.show slug="home" :debug="true" />
```

## Collegamenti
- [Documentazione Livewire](https://laravel-livewire.com/docs)
- [Gestione Pagine CMS](/modules/cms/docs/content.md)


<a id="page-side-content-521a3e1637"></a>

## page side content

Fonte `components/page-side-content.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page side content"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page side content"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente Page con Supporto per Sezioni di Contenuto

## Introduzione

Il componente `<x-page>` con il parametro `side` rappresenta un'evoluzione significativa rispetto al precedente metodo `$_theme->showPageContent()`. Questo componente permette di visualizzare sezioni specifiche del contenuto di una pagina, offrendo maggiore flessibilità e controllo sul rendering.

## Sintassi Base

```blade
<x-page side="content" slug="articles" />
```

## Parametri

| Parametro | Descrizione | Valori Possibili | Default |
|-----------|-------------|------------------|---------|
| `slug` | Identificatore della pagina | Qualsiasi slug valido | (Richiesto) |
| `side` | Sezione di contenuto da visualizzare | `content`, `sidebar`, `header`, `footer` | `content` |
| `lazy` | Caricamento lazy del contenuto | `true`, `false` | `false` |
| `debug` | Mostra informazioni di debug | `true`, `false` | `false` |
| `cache` | Abilita la cache del contenuto | `true`, `false` | `true` |

## Sezioni di Contenuto (side)

Il parametro `side` permette di specificare quale sezione del contenuto della pagina visualizzare:

### content

La sezione principale del contenuto della pagina.

```blade
<x-page side="content" slug="articles" />
```

### sidebar

La barra laterale della pagina, tipicamente contenente widget, menu secondari o contenuti correlati.

```blade
<x-page side="sidebar" slug="articles" />
```

### header

L'intestazione specifica della pagina, che può includere titoli, breadcrumb o immagini di copertina.

```blade
<x-page side="header" slug="articles" />
```

### footer

Il piè di pagina specifico della pagina, che può includere informazioni aggiuntive, link correlati o call-to-action.

```blade
<x-page side="footer" slug="articles" />
```

## Esempi di Utilizzo

### Layout Completo con Tutte le Sezioni

```blade
<div class="page-container">
    <header class="page-header">
        <x-page side="header" slug="articles" />
    </header>

    <div class="page-body">
        <main class="page-content">
            <x-page side="content" slug="articles" />
        </main>

        <aside class="page-sidebar">
            <x-page side="sidebar" slug="articles" />
        </aside>
    </div>

    <footer class="page-footer">
        <x-page side="footer" slug="articles" />
    </footer>
</div>
```

### Layout con Sidebar Condizionale

```blade
<div class="page-container">
    <main class="page-content">
        <x-page side="content" slug="articles" />
    </main>

    @if($showSidebar)
        <aside class="page-sidebar">
            <x-page side="sidebar" slug="articles" />
        </aside>
    @endif
</div>
```

### Caricamento Lazy per Contenuti Pesanti

```blade
<div class="page-container">
    <main class="page-content">
        <x-page side="content" slug="articles" />
    </main>

    <aside class="page-sidebar">
        <x-page side="sidebar" slug="articles" lazy />
    </aside>
</div>
```

## Personalizzazione Avanzata

### Template Personalizzati

È possibile specificare un template personalizzato per il rendering del contenuto:

```blade
<x-page side="content" slug="articles" template="custom-template" />
```

### Debug Mode

Per visualizzare informazioni di debug durante lo sviluppo:

```blade
<x-page side="content" slug="articles" :debug="true" />
```

### Disabilitazione della Cache

Per i contenuti che cambiano frequentemente, è possibile disabilitare la cache:

```blade
<x-page side="content" slug="articles" :cache="false" />
```

## Migrazione dal Vecchio Pattern

### Vecchio Pattern

```blade
{{ $_theme->showPageContent('articles') }}
```

### Nuovo Pattern

```blade
<x-page side="content" slug="articles" />
```

Per una guida completa alla migrazione, consultare il documento [Migrazione da $_theme->showPageContent() a <x-page> Component](raccolta-interfaccia-parte-c.md#02-theme-content-to-page-component-1d5cc06784).

## Implementazione Interna

Il componente `<x-page>` utilizza internamente il pattern repository per recuperare i contenuti della pagina dal database o da altre fonti di dati, e il pattern decorator per applicare trasformazioni e formattazioni al contenuto prima del rendering.

## Best Practices

1. **Utilizzare sempre il parametro `side`**: Anche se il valore predefinito è `content`, è consigliabile specificarlo sempre per maggiore chiarezza.
2. **Abilitare il caricamento lazy per contenuti secondari**: Utilizzare il parametro `lazy` per contenuti non critici come sidebar o footer.
3. **Considerare la cache**: Per contenuti che cambiano raramente, mantenere la cache abilitata per migliori prestazioni.
4. **Utilizzare template personalizzati con moderazione**: I template personalizzati dovrebbero essere utilizzati solo quando necessario per evitare duplicazione del codice.

## Risoluzione dei Problemi

### Contenuto Non Visualizzato

Se il contenuto non viene visualizzato:

1. Verificare che lo slug sia corretto e che la pagina esista nel database.
2. Controllare che la sezione specificata (`side`) contenga effettivamente del contenuto.
3. Provare a disabilitare la cache con `:cache="false"` per vedere se il problema è legato alla cache.
4. Abilitare il debug con `:debug="true"` per visualizzare informazioni aggiuntive.

### Prestazioni Scadenti

Se si riscontrano problemi di prestazioni:

1. Utilizzare il caricamento lazy per contenuti non critici.
2. Verificare che la cache sia abilitata per contenuti che cambiano raramente.
3. Considerare l'ottimizzazione del database e delle query utilizzate per recuperare i contenuti.

## Conclusione

Il componente `<x-page>` con il parametro `side` rappresenta un significativo miglioramento rispetto al vecchio metodo `$_theme->showPageContent()`, offrendo maggiore flessibilità, controllo e prestazioni. Si raccomanda di utilizzare questo nuovo approccio in tutti i nuovi sviluppi e di migrare gradualmente il codice esistente.

## Riferimenti

- [Migrazione da $_theme->showPageContent() a <x-page> Component](raccolta-interfaccia-parte-c.md#02-theme-content-to-page-component-1d5cc06784)
- [Componente Page Show](raccolta-interfaccia-parte-a.md#page-show-c3f5132294)
- [Best Practices per il Rendering delle Pagine](raccolta-conoscenza.md#page-rendering-361188c973)


<a id="page-953406614f"></a>

## page

Fonte `components/page.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente Page - Rendering Semplice e Affidabile

## Introduzione

Il componente `page.blade.php` è un esempio perfetto del principio **KISS (Keep It Simple, Stupid)**. Questo componente si fida completamente della validazione effettuata da `BlockData` e si concentra esclusivamente sul rendering, senza duplicare controlli o aggiungere complessità inutile.

## Filosofia di Design

### Principio Fondamentale: Fiducia nell'Architettura

Il componente Page implementa il principio di **separazione delle responsabilità**:

- **BlockData**: Gestisce validazione, fallback, type safety e garantisce che `$data` sia sempre un array valido
- **Page Component**: Si occupa SOLO del rendering

```blade
{{-- Semplicità è eleganza --}}
@if(!empty($blocks))
    <div class="page-{{ $side }}-content" data-slug="{{ $slug }}" data-side="{{ $side }}">
        @foreach($blocks as $block)
            @include($block->view, $block->data)
        @endforeach
    </div>
@endif
```

## Architettura di Validazione

### Perché NON Servono Controlli Aggiuntivi

Questi controlli sono **tutti ridondanti** perché BlockData li gestisce già:

1. ❌ `view()->exists($block->view)` - BlockData costruttore ha già validato
2. ❌ `$block->data ?? []` - BlockData garantisce che `$data` sia sempre array
3. ❌ `(array) $block->data` - BlockData type safety garantisce già il tipo
4. ❌ `isset($block->view)` - BlockData costruttore garantisce la proprietà

### Flusso di Validazione Upstream

```mermaid
graph TD
    A[Array di blocchi] --> B[BlockData::fromArray()]
    B --> C[Per ogni blocco: new BlockData()]
    C --> D[Costruttore valida view]
    C --> E[Costruttore garantisce $data array]
    D --> F{Vista esiste?}
    F -->|Sì| G[Assegna vista]
    F -->|No| H[Eccezione]
    H --> I[fromArray cattura eccezione]
    I --> J[Usa ui::empty come fallback]
    J --> K[Nuovo BlockData con fallback]
    G --> L[BlockData valido]
    K --> L
    E --> L
    L --> M[Componente Page riceve blocchi validati]
    M --> N[Rendering diretto senza controlli]
```

## Implementazione Corretta

### ✅ Codice Attuale (PERFETTO)

```blade
{{-- Page Component --}}
@props([
    'blocks' => [],
    'side' => 'content',
    'slug' => '',
    'page' => null
])

@if(!empty($blocks))
    <div class="page-{{ $side }}-content" data-slug="{{ $slug }}" data-side="{{ $side }}">
        @foreach($blocks as $block)
            @include($block->view, $block->data)
        @endforeach
    </div>
@endif
```

### ❌ Anti-Pattern da Evitare

```blade
{{-- ERRATO: Controlli ridondanti --}}
@if($blockView && view()->exists($blockView))
    @include($blockView, $blockData)
@endif

{{-- ERRATO: Manipolazione dati inutile --}}
@php
    $blockData = (array) ($block->data ?? []);
@endphp
@include($block->view, $blockData)

{{-- ERRATO: Type casting inutile --}}
@include($block->view, (array) $block->data)

{{-- ERRATO: Controllo null inutile --}}
@include($block->view, $block->data ?? [])
```

## Garanzie di BlockData

### Type Safety Garantita

BlockData garantisce che:

- `$block->view` è sempre una stringa valida di una vista esistente
- `$block->data` è sempre un array valido (mai null, mai undefined)
- `$block->type` è sempre una stringa valida

### Nessun Controllo Necessario

```blade
{{-- ✅ CORRETTO: Fiducia totale --}}
@include($block->view, $block->data)

{{-- ❌ ERRATO: Sfiducia nell'architettura --}}
@if(isset($block->view) && view()->exists($block->view) && is_array($block->data))
    @include($block->view, $block->data)
@endif
```

## Parametri del Componente

| Parametro | Tipo    | Descrizione                           | Default    |
|-----------|---------|---------------------------------------|------------|
| `blocks`  | array   | Array di oggetti BlockData validati   | `[]`       |
| `side`    | string  | Sezione di contenuto da visualizzare  | `content`  |
| `slug`    | string  | Identificatore della pagina           | `''`       |
| `page`    | object  | Modello della pagina (opzionale)      | `null`     |

## Esempi di Utilizzo

### Rendering Base

```blade
<x-cms::page
    :blocks="$blocks"
    side="content"
    slug="homepage"
/>
```

### Con Sidebar

```blade
<div class="grid grid-cols-1 lg:grid-cols-[21.25rem,1fr] gap-4">
    <div class="space-y-6">
        <x-cms::page :blocks="$sidebarBlocks" side="sidebar" :slug="$page->slug" />
    </div>

    <x-cms::page :blocks="$contentBlocks" side="content" :slug="$page->slug" />
</div>
```

### In un Controller

```php
class PageController extends Controller
{
    public function show($slug)
    {
        $pageData = $this->getPageData($slug);

        // BlockData gestisce automaticamente la validazione
        $blocks = BlockData::fromArray($pageData['blocks'] ?? []);

        return view('cms::pages.show', [
            'blocks' => $blocks,
            'slug' => $slug
        ]);
    }
}
```

## Best Practices per Componenti Blade

### 1. KISS - Keep It Simple, Stupid

- **Una responsabilità**: Solo rendering
- **Nessun debug**: Mai aggiungere `dd()`, `dump()`, logging
- **Nessuna logica complessa**: Evitare condizioni complesse

### 2. Fiducia nell'Architettura

- **Non duplicare validazioni**: Se BlockData ha validato, fidati
- **Non aggiungere controlli ridondanti**: `view()->exists()` è già stato fatto
- **Non gestire eccezioni**: Sono già state gestite upstream

### 3. Semplicità nel Codice

```blade
{{-- CORRETTO: Semplice e diretto --}}
@include($block->view, $blockData)

{{-- ERRATO: Complesso e ridondante --}}
@if(isset($block->view) && !empty($block->view) && view()->exists($block->view))
    @include($block->view, $blockData ?? [])
@else
    <div class="error">Vista non trovata</div>
@endif
```

## Vantaggi dell'Approccio

### Performance

- **Nessun controllo ridondante**: `view()->exists()` chiamato solo una volta
- **Rendering diretto**: Nessun overhead di validazione
- **Meno codice**: Meno istruzioni da eseguire

### Manutenibilità

- **Separazione delle responsabilità**: Ogni classe ha il suo ruolo
- **Codice pulito**: Facile da leggere e capire
- **Meno bug**: Meno codice = meno possibilità di errore

### Robustezza

- **Validazione centralizzata**: Tutta in BlockData
- **Fallback garantito**: Sempre una vista valida
- **Type safety**: Garantita dal sistema di validazione

## Debugging e Troubleshooting

### Se il Contenuto Non Appare

1. **Verifica i dati**: `$blocks` è popolato correttamente?
2. **Controlla BlockData**: I blocchi sono stati processati da `BlockData::fromArray()`?
3. **Verifica le viste**: Le viste specificate esistono nei moduli?
4. **Controlla ui::empty**: Esiste la vista di fallback?

### Logging Appropriato

```php
// Nel Controller, NON nel componente Blade
if (empty($blocks)) {
    Log::warning('Nessun blocco trovato per la pagina', ['slug' => $slug]);
}

$blocks = BlockData::fromArray($pageData['blocks'] ?? []);
Log::info('Blocchi processati', ['count' => $blocks->count()]);
```

## Mantra del Componente

> **"Un componente Blade deve fare una cosa sola e farla bene"**

- **Semplicità è eleganza**
- **Consistenza è armonia**
- **Documentazione è compassione**

## Collegamenti correlati

- [Architettura CMS](/laravel/modules/cms/docs/architecture.md)
- [Sistema BlockData](/laravel/Modules/Cms/docs/data/block-data.md)
- [Blade Components Rules](/laravel/Modules/Cms/docs/best-practices/blade-components.md)
- [Best Practices](/laravel/Modules/Cms/docs/best-practices/)
- [Blocks Documentation](/laravel/modules/cms/docs/blocks.md)


<a id="product-management-a4b259c039"></a>

## product management

Fonte `components/product-management.md`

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

# Gestione Prodotti con Volt e Folio

## Introduzione

Questa guida illustra come implementare un sistema di gestione prodotti nel modulo CMS utilizzando Laravel Volt e Folio, con focus su performance e usabilità.

## Struttura Base

### 1. Modello Prodotto
```php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
```

### 2. Migrazione
```php
public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('stock')->default(0);
        $table->foreignId('category_id')->constrained();
        $table->boolean('status')->default(true);
        $table->softDeletes();
        $table->timestamps();
    });
}
```

## Implementazione Volt

### 1. Lista Prodotti
```php
<?php

// resources/views/pages/products/index.blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Product;

state([
    'search' => '',
    'sortField' => 'name',
    'sortDirection' => 'asc',
    'perPage' => 10,
]);

$products = computed(function () {
    return Product::query()
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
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

<x-layouts.cms>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-semibold">Prodotti</h1>

            <x-cms::input-field
                wire:model.live="search"
                type="search"
                placeholder="Cerca prodotti..."
            />
        </div>

        <div class="bg-white shadow-sm rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th wire:click="sort('name')" class="cursor-pointer">
                            Nome
                            @if($sortField === 'name')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th wire:click="sort('price')" class="cursor-pointer">
                            Prezzo
                            @if($sortField === 'price')
                                <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th>Stock</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>€ {{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <x-cms::button-link
                                    :href="route('cms.products.edit', $product)"
                                    size="sm"
                                >
                                    Modifica
                                </x-cms::button-link>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-layouts.cms>
```

### 2. Form di Creazione/Modifica
```php
<?php

// resources/views/pages/products/[Product]/edit.blade.php
use function Livewire\Volt\{state, rules, mount};
use Modules\Cms\Models\{Product, Category};

state([
    'product' => null,
    'categories' => [],
    'form' => [
        'name' => '',
        'description' => '',
        'price' => '',
        'stock' => 0,
        'category_id' => '',
        'status' => true,
    ],
]);

rules([
    'form.name' => 'required|min:3',
    'form.price' => 'required|numeric|min:0',
    'form.stock' => 'required|integer|min:0',
    'form.category_id' => 'required|exists:categories,id',
]);

mount(function (?Product $product) {
    $this->categories = Category::all();

    if ($product->exists) {
        $this->product = $product;
        $this->form = $product->only([
            'name',
            'description',
            'price',
            'stock',
            'category_id',
            'status',
        ]);
    }
});

$save = function () {
    $this->validate();

    if ($this->product) {
        $this->product->update($this->form);
    } else {
        Product::create($this->form);
    }

    session()->flash('success', 'Prodotto salvato con successo.');
    return redirect()->route('cms.products.index');
};
?>

<x-layouts.cms>
    <div class="max-w-2xl mx-auto">
        <form wire:submit="save" class="space-y-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h2 class="text-lg font-medium mb-6">
                    {{ $product ? 'Modifica Prodotto' : 'Nuovo Prodotto' }}
                </h2>

                <div class="space-y-4">
                    <x-cms::input-field
                        wire:model="form.name"
                        label="Nome"
                        :error="$errors->first('form.name')"
                    />

                    <x-cms::textarea-field
                        wire:model="form.description"
                        label="Descrizione"
                    />

                    <div class="grid grid-cols-2 gap-4">
                        <x-cms::input-field
                            wire:model="form.price"
                            type="number"
                            step="0.01"
                            label="Prezzo"
                            :error="$errors->first('form.price')"
                        />

                        <x-cms::input-field
                            wire:model="form.stock"
                            type="number"
                            label="Stock"
                            :error="$errors->first('form.stock')"
                        />
                    </div>

                    <x-cms::select-field
                        wire:model="form.category_id"
                        :options="$categories"
                        label="Categoria"
                        :error="$errors->first('form.category_id')"
                    />

                    <x-cms::toggle-field
                        wire:model="form.status"
                        label="Attivo"
                    />
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-cms::button-link
                        href="{{ route('cms.products.index') }}"
                        variant="secondary"
                    >
                        Annulla
                    </x-cms::button-link>

                    <x-cms::button type="submit">
                        Salva
                    </x-cms::button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.cms>
```

## Ottimizzazioni

### 1. Cache dei Prodotti
```php
// Implementazione del caching per la lista prodotti
$products = computed(function () {
    $cacheKey = "products.{$this->search}.{$this->sortField}.{$this->sortDirection}.{$this->perPage}";

    return cache()->remember($cacheKey, now()->addMinutes(5), function () {
        return Product::query()
            ->when($this->search, fn($query) =>
                $query->where('name', 'like', "%{$this->search}%")
            )
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
    });
});
```

### 2. Lazy Loading delle Immagini
```php
// Componente per il caricamento lazy delle immagini prodotto
class ProductImage extends Component
{
    public string $src;
    public string $alt;

    public function render()
    {
        return view('cms::components.product-image', [
            'placeholder' => asset('images/placeholder.png'),
        ]);
    }
}
```

```blade
<div wire:init="loadImage">
    <img
        src="{{ $loaded ? $src : $placeholder }}"
        alt="{{ $alt }}"
        class="w-full h-48 object-cover"
        loading="lazy"
    >
</div>
```

## Validazione e Sicurezza

### 1. Form Request Personalizzata
```php
namespace Modules\Cms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'min:3', Rule::unique('products')->ignore($this->product)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }
}
```

### 2. Policy di Autorizzazione
```php
namespace Modules\Cms\Policies;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view products');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->can('edit products');
    }
}
```

## Testing

### 1. Feature Tests
```php
namespace Tests\Feature\Products;

use Tests\TestCase;
use Modules\Cms\Models\Product;

class ProductManagementTest extends TestCase
{
    /** @test */
    public function it_can_list_products()
    {
        $products = Product::factory()->count(5)->create();

        $this->get(route('cms.products.index'))
            ->assertSuccessful()
            ->assertSee($products->first()->name);
    }

    /** @test */
    public function it_can_create_product()
    {
        $this->post(route('cms.products.store'), [
            'name' => 'Test Product',
            'price' => 99.99,
            'stock' => 10,
            'category_id' => $category->id,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
        ]);
    }
}
```

### 2. Browser Tests
```php
namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ProductTest extends DuskTestCase
{
    /** @test */
    public function it_can_filter_products()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/cms/products')
                   ->type('@search-input', 'Test')
                   ->waitForText('Test Product')
                   ->assertSee('Test Product')
                   ->assertDontSee('Other Product');
        });
    }
}
```

## Best Practices

### 1. Gestione degli Eventi
```php
// Notifica quando lo stock è basso
class LowStockNotification extends Notification
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Stock Basso')
            ->line("Il prodotto {$this->product->name} ha stock basso.");
    }
}

// Nel modello Product
protected static function booted()
{
    static::updated(function ($product) {
        if ($product->stock <= $product->min_stock) {
            Notification::send(
                User::role('manager')->get(),
                new LowStockNotification($product)
            );
        }
    });
}
```

### 2. Query Optimization
```php
// Eager loading delle relazioni
$products = computed(function () {
    return Product::query()
        ->with(['category', 'images'])
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate($this->perPage);
});
```

## Risorse Utili

### Documentation
- [Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Laravel Folio](https://laravel.com/docs/folio)
- [Filament Forms](https://filamentphp.com/docs/forms)

## Collegamenti tra versioni di product-management.md
* [product-management.md](raccolta-funzionalita-parte-e.md#product-management-208452d861)
* [product-management.md](laravel/modules/cms/docs/components/product-management.md)


<a id="section-component-9662b1e945"></a>

## section component

Fonte `components/section-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "section component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "section component"
issues: []
discussions: []
status: draft
~~~

</details>

# Section Component

## Panoramica
Il componente `Section` è un componente Blade che permette di renderizzare sezioni riutilizzabili del sito, come header, footer, sidebar, etc.

## Implementazione

### Componente PHP
```php
namespace Modules\Cms\View\Components;

class Section extends Component
{
    public string $slug;
    public string $tpl = 'v1';

    public function __construct(string $slug, ?string $tpl = null)
    {
        $this->slug = $slug;
        if (is_string($tpl)) {
            $this->tpl = $tpl;
        }
    }

    public function render()
    {
        return view('pub_theme::components.sections.'.$this->slug.'.'.$this->tpl, [
            'blocks' => SectionModel::getBlocksBySlug($this->slug),
        ]);
    }
}
```

## Contratto runtime reale

Con il contratto attuale del componente, questa chiamata:

```blade
<x-section slug="header" />
```

non cerca `components/sections/header.blade.php`, ma:

```text
pub_theme::components.sections.header.v1
```

Quindi ogni tema che usa `<x-section slug="..."/>` deve fornire almeno:

- `resources/views/components/sections/header/v1.blade.php`
- `resources/views/components/sections/footer/v1.blade.php`

oppure deve passare un `tpl` esplicito compatibile.

Questo e' un vincolo importante: se il tema ha solo `header.blade.php` o `footer.blade.php`, la pagina va in `500` con `View [components.sections.<slug>.v1] not found`.

### View di Default
```blade
<section @class([
    'section',
    $section->slug,
    $data['class'] ?? '',
])>
    @foreach($blocks as $block)
        @includeFirst([
            "cms::blocks.{$block['type']}.{$section->slug}",
            "cms::blocks.{$block['type']}.default",
            "cms::blocks.{$block['type']}"
        ], [
            'data' => $block['data'],
            'section' => $section,
            'extraData' => $data
        ])
    @endforeach
</section>
```

## Utilizzo

### Base
```blade
<x-cms::section slug="main-header" />
```

### Con Classe CSS
```blade
<x-cms::section
    slug="main-header"
    :data="['class' => 'bg-primary']"
/>
```

### Con View Personalizzata
```blade
<x-cms::section
    slug="main-header"
    view="themes.custom.header"
    :data="['theme' => 'dark']"
/>
```

## Ricerca dei Template dei Blocchi

Il componente cerca i template dei blocchi nel seguente ordine:
1. `blocks/{type}/{section-slug}.blade.php`
2. `blocks/{type}/default.blade.php`
3. `blocks/{type}.blade.php`

Questo permette:
- Template specifici per sezione
- Template di default per tipo
- Template base come fallback

## Dati Disponibili nelle View

### Variabili Base
- `$section`: Modello Section completo
- `$blocks`: Array dei blocchi tradotti
- `$data`: Dati extra passati al componente

### Nei Template dei Blocchi
- `$data`: Dati specifici del blocco
- `$section`: Riferimento alla sezione
- `$extraData`: Dati extra dal componente

## Best Practices

### 1. Organizzazione Template
- Template specifici in `blocks/{type}/{section-slug}.blade.php`
- Template di default in `blocks/{type}/default.blade.php`
- Template base in `blocks/{type}.blade.php`

### 2. Dati Extra
- Usare `$data` per configurazione blocchi
- Usare `$extraData` per dati di contesto
- Mantenere coerenza nei nomi

### 3. Styling
- Classi base dal componente
- Classi specifiche via `$data['class']`
- Stili specifici per sezione via slug

## Collegamenti
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [Gestione Sezioni](raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Root](raccolta-interfaccia-parte-a.md#components-000ec40866)


<a id="section-04635cb10c"></a>

## section

Fonte `components/section.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "section"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "section"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente Section

## Descrizione
Il componente Section è un elemento strutturale che permette di organizzare il contenuto della pagina in sezioni logiche e riutilizzabili. Ogni sezione può contenere diversi tipi di blocchi di contenuto ed è completamente personalizzabile attraverso attributi e classi.

## Utilizzo Base
```php
<x-cms::section slug="about" />
```

## Struttura JSON
```json
{
    "name": {
        "it": "Sezione About",
        "en": "About Section"
    },
    "slug": "about",
    "blocks": {
        "it": [
            {
                "type": "content",
                "data": {
                    "content": "Contenuto della sezione"
                }
            }
        ],
        "en": [...]
    },
    "attributes": {
        "class": "py-12 bg-white dark:bg-gray-900",
        "id": "about-section"
    }
}
```

## Proprietà
- `slug`: string - Identificatore univoco della sezione
- `section`: ?object - Oggetto sezione con le proprietà della sezione
- `blocks`: array - Array di blocchi da renderizzare nella sezione
- `class`: string - Classi CSS aggiuntive da applicare alla sezione

## Best Practices
1. Utilizzare slug descrittivi e unici per ogni sezione
2. Definire sempre gli attributi class e id per facilitare styling e targeting
3. Mantenere la coerenza dei blocchi tra le diverse lingue
4. Seguire le convenzioni di accessibilità WCAG
5. Organizzare le sezioni in modo logico e semantico

## Collegamenti
- [Documentazione Componenti](raccolta-interfaccia.md#readme-84e458b4ef)
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [Convenzioni Layout](../../../../docs/laravel-conventions.md)


<a id="structure-ea3521961a"></a>

## structure

Fonte `components/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
status: draft
~~~

</details>

# Struttura dei Componenti

## Componenti Base

### Header (`<x-cms::section slug="header" />`)
Il componente header è la sezione superiore del sito che contiene:

1. **Logo**
   - Immagine del brand
   - Link alla home page
   - Dimensioni ottimizzate

2. **Navigazione**
   - Menu principale
   - Link alle sezioni chiave
   - Supporto multilingua

3. **Azioni**
   - Bottoni CTA (Call To Action)
   - Area utente
   - Funzionalità specifiche

### Footer (`<x-cms::section slug="footer" />`)
Il componente footer è la sezione inferiore che include:

1. **Informazioni Aziendali**
   - Nome e logo
   - Descrizione breve
   - Contatti principali

2. **Menu di Navigazione**
   - Link utili
   - Sezioni informative
   - Documenti legali

3. **Social e Contatti**
   - Social media links
   - Newsletter
   - Informazioni di contatto

## Struttura Tecnica

### Layout
```php
<section class="[classe-base] [varianti]">
    <div class="container">
        <div class="content">
            <!-- Blocchi dinamici -->
            @foreach($blocks as $block)
                <x-dynamic-component
                    :component="'cms::blocks.'.$block['type']"
                    :data="$block['data']"
                />
            @endforeach
        </div>
    </div>
</section>
```

### Blocchi
I blocchi sono componenti modulari che:
- Sono riutilizzabili
- Hanno una configurazione propria
- Supportano il multilingua
- Sono gestibili da Filament

## Best Practices

### Accessibilità
1. **Semantica HTML5**
   - Utilizzare tag appropriati
   - Mantenere una struttura logica
   - Fornire alternative testuali

2. **Navigazione**
   - Supporto tastiera
   - Skip links
   - ARIA labels

### Responsive Design
1. **Mobile First**
   - Layout fluido
   - Breakpoints standard
   - Immagini responsive

2. **Performance**
   - Lazy loading
   - Ottimizzazione assets
   - Caching appropriato

### SEO
1. **Struttura**
   - Heading gerarchici
   - Meta informazioni
   - Schema markup

2. **Contenuti**
   - URL semantici
   - Alt text per immagini
   - Breadcrumbs

## Collegamenti
- [Glossario Tecnico](raccolta-conoscenza.md#glossary-69341bc40c)
- [Guida allo Stile](../style/README.md)
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](laravel/modules/xot/docs/base/structure.md)
* [structure.md](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#structure-9779617b16)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](laravel/modules/cms/docs/structure.md)
* [structure.md](raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](laravel/modules/cms/docs/components/structure.md)


<a id="todo-management-54c925c5ea"></a>

## todo management

Fonte `components/todo-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "todo management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "todo management"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione Todo con Volt e Folio

## Introduzione

Questa guida illustra come implementare un sistema di gestione Todo nel modulo CMS utilizzando Laravel Volt e Folio, basandosi sull'approccio semplificato e funzionale di Nuno Maduro.

## Struttura Base

### 1. Modello Todo
```php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Todo extends Model
{
    use \Modules\Xot\Models\Traits\HasXotFactory;

    protected $fillable = [
        'description',
        'completed',
        'user_id',
        'due_date',
        'priority',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'due_date' => 'datetime',
        'priority' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### 2. Migrazione
```php
public function up()
{
    Schema::create('todos', function (Blueprint $table) {
        $table->id();
        $table->string('description');
        $table->boolean('completed')->default(false);
        $table->foreignId('user_id')->constrained();
        $table->dateTime('due_date')->nullable();
        $table->integer('priority')->default(0);
        $table->timestamps();
    });
}
```

## Implementazione Volt

### 1. Lista Todo Base
```php
<?php

// resources/views/pages/todos/index.blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Todo;

state([
    'description' => '',
    'newTodoPriority' => 0,
]);

$todos = computed(function () {
    return Todo::query()
        ->where('user_id', auth()->id())
        ->orderBy('priority', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();
});

$addTodo = function () {
    $this->validate([
        'description' => 'required|min:3',
    ]);

    Todo::create([
        'description' => $this->description,
        'user_id' => auth()->id(),
        'priority' => $this->newTodoPriority,
    ]);

    $this->description = '';
    $this->newTodoPriority = 0;
};

$toggleComplete = function (Todo $todo) {
    $todo->update([
        'completed' => !$todo->completed,
    ]);
};

$deleteTodo = function (Todo $todo) {
    $todo->delete();
};
?>

<x-layouts.cms>
    <div class="max-w-2xl mx-auto py-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium mb-6">I Tuoi Todo</h2>

            <form wire:submit="addTodo" class="space-y-4">
                <div class="flex gap-4">
                    <x-cms::input-field
                        wire:model="description"
                        label="Nuovo Todo"
                        placeholder="Cosa devi fare?"
                        class="flex-1"
                    />

                    <x-cms::select-field
                        wire:model="newTodoPriority"
                        label="Priorità"
                        :options="[
                            0 => 'Bassa',
                            1 => 'Media',
                            2 => 'Alta',
                        ]"
                    />
                </div>

                <div class="flex justify-end">
                    <x-cms::button type="submit">
                        Aggiungi
                    </x-cms::button>
                </div>
            </form>

            <div class="mt-8 space-y-4">
                @foreach($todos as $todo)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-4">
                            <x-cms::checkbox-field
                                wire:model.live="todo.completed"
                                wire:click="toggleComplete({{ $todo->id }})"
                            />

                            <span class="{{ $todo->completed ? 'line-through text-gray-500' : '' }}">
                                {{ $todo->description }}
                            </span>

                            @if($todo->priority > 0)
                                <span class="px-2 py-1 text-xs rounded-full {{ $todo->priority === 2 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ['', 'Media', 'Alta'][$todo->priority] }}
                                </span>
                            @endif
                        </div>

                        <x-cms::button
                            wire:click="deleteTodo({{ $todo->id }})"
                            variant="danger"
                            size="sm"
                        >
                            Elimina
                        </x-cms::button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.cms>
```

### 2. Versione Avanzata con Filtri
```php
<?php

// resources/views/pages/todos/advanced.blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Todo;

state([
    'description' => '',
    'newTodoPriority' => 0,
    'filter' => 'all', // all, pending, completed
    'priorityFilter' => 'all', // all, high, medium, low
]);

$filteredTodos = computed(function () {
    return Todo::query()
        ->where('user_id', auth()->id())
        ->when($this->filter === 'pending', fn($q) => $q->where('completed', false))
        ->when($this->filter === 'completed', fn($q) => $q->where('completed', true))
        ->when($this->priorityFilter === 'high', fn($q) => $q->where('priority', 2))
        ->when($this->priorityFilter === 'medium', fn($q) => $q->where('priority', 1))
        ->when($this->priorityFilter === 'low', fn($q) => $q->where('priority', 0))
        ->orderBy('priority', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();
});

$stats = computed(function () {
    $todos = Todo::where('user_id', auth()->id());

    return [
        'total' => $todos->count(),
        'completed' => $todos->where('completed', true)->count(),
        'pending' => $todos->where('completed', false)->count(),
    ];
});
?>

<x-layouts.cms>
    <div class="max-w-4xl mx-auto py-6">
        <!-- Statistiche -->
        <div class="grid grid-cols-3 gap-6 mb-6">
            <x-cms::stat-card
                label="Totale"
                :value="$stats['total']"
            />
            <x-cms::stat-card
                label="Completati"
                :value="$stats['completed']"
                class="text-green-600"
            />
            <x-cms::stat-card
                label="In Sospeso"
                :value="$stats['pending']"
                class="text-yellow-600"
            />
        </div>

        <!-- Filtri -->
        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
            <div class="flex gap-4">
                <x-cms::select-field
                    wire:model.live="filter"
                    label="Stato"
                    :options="[
                        'all' => 'Tutti',
                        'pending' => 'In Sospeso',
                        'completed' => 'Completati',
                    ]"
                />

                <x-cms::select-field
                    wire:model.live="priorityFilter"
                    label="Priorità"
                    :options="[
                        'all' => 'Tutte',
                        'high' => 'Alta',
                        'medium' => 'Media',
                        'low' => 'Bassa',
                    ]"
                />
            </div>
        </div>

        <!-- Form e Lista Todo -->
        <!-- ... (stesso codice della versione base) ... -->
    </div>
</x-layouts.cms>
```

## Ottimizzazioni

### 1. Cache dei Todo
```php
$filteredTodos = computed(function () {
    $cacheKey = "todos.{$this->filter}.{$this->priorityFilter}.".auth()->id();

    return cache()->remember($cacheKey, now()->addMinutes(5), function () {
        return Todo::query()
            ->where('user_id', auth()->id())
            // ... filtri ...
            ->get();
    });
});
```

### 2. Batch Actions
```php
state(['selected' => []]);

$completeSelected = function () {
    Todo::whereIn('id', $this->selected)
        ->update(['completed' => true]);

    $this->selected = [];
};

$deleteSelected = function () {
    Todo::whereIn('id', $this->selected)->delete();
    $this->selected = [];
};
```

## Testing

### 1. Feature Tests
```php
namespace Tests\Feature\Todos;

use Tests\TestCase;
use Modules\Cms\Models\Todo;
use Livewire\Volt\Volt;

class TodoManagementTest extends TestCase
{
    /** @test */
    public function it_can_create_todo()
    {
        $this->actingAs($user = User::factory()->create());

        Volt::test('todos.index')
            ->set('description', 'Test Todo')
            ->set('newTodoPriority', 1)
            ->call('addTodo');

        $this->assertDatabaseHas('todos', [
            'description' => 'Test Todo',
            'user_id' => $user->id,
            'priority' => 1,
        ]);
    }

    /** @test */
    public function it_can_toggle_todo_status()
    {
        $todo = Todo::factory()->create(['completed' => false]);

        Volt::test('todos.index')
            ->call('toggleComplete', $todo)
            ->assertSet('todos.0.completed', true);
    }
}
```

### 2. Browser Tests
```php
namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class TodoTest extends DuskTestCase
{
    /** @test */
    public function it_can_filter_todos()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($user)
                   ->visit('/cms/todos/advanced')
                   ->select('@filter', 'completed')
                   ->waitForText('Todo Completato')
                   ->assertSee('Todo Completato')
                   ->assertDontSee('Todo In Sospeso');
        });
    }
}
```

## Best Practices

### 1. Validazione
```php
namespace Modules\Cms\Rules;

use Illuminate\Contracts\Validation\Rule;

class TodoPriorityRule implements Rule
{
    public function passes($attribute, $value): bool
    {
        return in_array($value, [0, 1, 2]);
    }

    public function message(): string
    {
        return 'La priorità deve essere bassa (0), media (1) o alta (2).';
    }
}
```

### 2. Eventi e Notifiche
```php
class TodoCreated extends Notification
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nuovo Todo Creato')
            ->line("Hai creato un nuovo todo: {$this->todo->description}")
            ->line("Priorità: {$this->getPriorityText()}")
            ->action('Vedi Todos', route('cms.todos.index'));
    }
}
```

## Risorse Utili

### Documentation
- [Todo App Example by Nuno Maduro](https://nunomaduro.com/todo_application_with_laravel_folio_and_volt)
- [Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Laravel Folio](https://laravel.com/docs/folio)


<a id="view-components-d5f2f77a86"></a>

## view components

Fonte `components/view-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "view components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "view components"
issues: []
discussions: []
status: draft
~~~

</details>

# View Components

## Panoramica
I View Components nel modulo Cms forniscono componenti riutilizzabili per la costruzione dell'interfaccia utente. Questi componenti sono progettati per essere modulari, configurabili e facilmente estendibili.

## Tipi di Componenti

### 1. Layout Components
- **AppLayout**: Layout principale dell'applicazione
- **GuestLayout**: Layout per utenti non autenticati

### 2. Section Components
Il componente `Section` gestisce sezioni riutilizzabili del sito:

```php
namespace Modules\Cms\View\Components;

class Section extends Component
{
    public string $slug;
    public ?string $view = null;
    public array $data = [];

    public function __construct(string $slug, ?string $view = null, array $data = [])
    {
        $this->slug = $slug;
        $this->view = $view;
        $this->data = $data;
    }

    public function render()
    {
        $section = \Modules\Cms\Models\Section::where('slug', $this->slug)->first();

        if (!$section) {
            return '';
        }

        $view = $this->view ?? 'cms::components.section';
        return view($view, [
            'section' => $section,
            'data' => $this->data
        ]);
    }
}
```

### Utilizzo
```blade
<x-cms::section
    slug="main-header"
    :data="['showLogo' => true]"
/>
```

## Struttura delle View

### 1. View di Default
```blade
{{-- resources/views/components/section.blade.php --}}
<section class="section {{ $section->slug }}">
    @foreach($section->getTranslation('blocks', app()->getLocale()) as $block)
        @include("cms::blocks.{$block['type']}", ['data' => $block['data']])
    @endforeach
</section>
```

### 2. View Personalizzate
```blade
{{-- custom-header.blade.php --}}
<x-cms::section
    slug="main-header"
    view="themes.custom.header"
    :data="['theme' => 'dark']"
/>
```

## Best Practices

### 1. Naming
- Nomi descrittivi e semantici
- Prefisso del modulo (cms::)
- Suffissi appropriati

### 2. Struttura
- Componenti atomici
- Configurazione flessibile
- Riutilizzabilità

### 3. View
- Template puliti e leggibili
- Supporto multilingua
- Personalizzazione tramite slot

## Integrazione con Filament

### 1. Resources
- Gestione tramite SectionResource
- Builder per i blocchi
- Preview in tempo reale

### 2. Rendering
- Caching appropriato
- Lazy loading quando necessario
- Ottimizzazione performance

## Collegamenti
- [Gestione Sezioni](raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [Documentazione Root](raccolta-interfaccia-parte-a.md#components-000ec40866)


<a id="volt-folio-example-d338dd6f68"></a>

## volt folio example

Fonte `components/volt-folio-example.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt folio example"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio example"
issues: []
discussions: []
status: draft
~~~

</details>

# Esempio Pratico Laravel Volt e Folio

## Struttura del Progetto

La struttura base del progetto segue l'organizzazione standard di Laravel con alcune personalizzazioni per il modulo CMS:

```plaintext
Modules/Cms/
├── Resources/
│   └── views/
│       ├── components/
│       │   └── volt/
│       └── pages/
│           ├── index.blade.php
│           ├── posts/
│           │   ├── [id].blade.php
│           │   └── create.blade.php
│           └── dashboard.blade.php
├── Models/
│   └── Post.php
└── Tests/
    └── Feature/
        └── PostTest.php
```

## Implementazione

### 1. Pagina Home con Lista Post

```php
<?php

// Resources/views/pages/index.blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Post;

state(['search' => '']);

$posts = computed(function () {
    return Post::query()
        ->when($this->search, fn($query) =>
            $query->where('title', 'like', "%{$this->search}%")
        )
        ->latest()
        ->get();
});
?>

<x-layouts.cms>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Post Recenti</h1>

                <x-cms::input-field
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cerca post..."
                    class="w-64"
                />
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <h2 class="text-xl font-semibold mb-2">
                                {{ $post->title }}
                            </h2>

                            <p class="text-gray-600 mb-4">
                                {{ Str::limit($post->content, 100) }}
                            </p>

                            <x-cms::link-button
                                href="{{ route('cms.posts.show', $post) }}"
                            >
                                Leggi di più
                            </x-cms::link-button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.cms>
```

### 2. Form Creazione Post

```php
<?php

// Resources/views/pages/posts/create.blade.php
use function Livewire\Volt\{state, rules};
use Modules\Cms\Models\Post;

state([
    'title' => '',
    'content' => '',
    'published' => false,
]);

rules([
    'title' => 'required|min:3|max:255',
    'content' => 'required|min:10',
]);

$save = function () {
    $this->validate();

    $post = Post::create([
        'title' => $this->title,
        'content' => $this->content,
        'published' => $this->published,
        'user_id' => auth()->id(),
    ]);

    session()->flash('success', 'Post creato con successo!');

    return redirect()->route('cms.posts.show', $post);
};
?>

<x-layouts.cms>
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-semibold mb-6">Nuovo Post</h1>

                <form wire:submit="save" class="space-y-6">
                    <x-cms::input-field
                        wire:model="title"
                        label="Titolo"
                        :error="$errors->first('title')"
                    />

                    <x-cms::textarea-field
                        wire:model="content"
                        label="Contenuto"
                        rows="6"
                        :error="$errors->first('content')"
                    />

                    <x-cms::checkbox-field
                        wire:model="published"
                        label="Pubblica immediatamente"
                    />

                    <div class="flex justify-end">
                        <x-cms::button type="submit">
                            Salva Post
                        </x-cms::button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.cms>
```

### 3. Visualizzazione Post Singolo

```php
<?php

// Resources/views/pages/posts/[id].blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Post;

state(['post' => fn () => Post::findOrFail($id)]);

$canEdit = computed(function () {
    return auth()->user()->can('update', $this->post);
});

$delete = function () {
    if (! auth()->user()->can('delete', $this->post)) {
        return;
    }

    $this->post->delete();

    session()->flash('success', 'Post eliminato con successo!');

    return redirect()->route('cms.posts.index');
};
?>

<x-layouts.cms>
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <h1 class="text-3xl font-semibold">
                        {{ $post->title }}
                    </h1>

                    @if($canEdit)
                        <div class="flex gap-2">
                            <x-cms::link-button
                                href="{{ route('cms.posts.edit', $post) }}"
                                variant="secondary"
                            >
                                Modifica
                            </x-cms::link-button>

                            <x-cms::button
                                wire:click="delete"
                                wire:confirm="Sei sicuro di voler eliminare questo post?"
                                variant="danger"
                            >
                                Elimina
                            </x-cms::button>
                        </div>
                    @endif
                </div>

                <div class="prose max-w-none">
                    {{ $post->content }}
                </div>

                <div class="mt-6 text-sm text-gray-500">
                    Pubblicato il {{ $post->created_at->format('d/m/Y') }}
                    da {{ $post->user->name }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.cms>
```

## Testing

### Test dei Post

```php
namespace Modules\Cms\Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;
use Modules\Cms\Models\{Post, User};

class PostTest extends TestCase
{
    /** @test */
    public function it_can_display_posts_list()
    {
        $posts = Post::factory()->count(3)->create();

        Volt::test('index')
            ->assertSee($posts[0]->title)
            ->assertSee($posts[1]->title)
            ->assertSee($posts[2]->title);
    }

    /** @test */
    public function it_can_filter_posts()
    {
        $matchingPost = Post::factory()->create(['title' => 'Match This']);
        $nonMatchingPost = Post::factory()->create(['title' => 'Different']);

        Volt::test('index')
            ->set('search', 'Match')
            ->assertSee($matchingPost->title)
            ->assertDontSee($nonMatchingPost->title);
    }

    /** @test */
    public function it_can_create_post()
    {
        $user = User::factory()->create();

        Volt::test('posts.create')
            ->set('title', 'New Post')
            ->set('content', 'Post content here')
            ->set('published', true)
            ->call('save')
            ->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'title' => 'New Post',
            'content' => 'Post content here',
            'published' => true,
            'user_id' => $user->id,
        ]);
    }
}
```

## Ottimizzazioni

### 1. Cache dei Post

```php
$posts = computed(function () {
    $cacheKey = 'posts.list.' . $this->search;

    return cache()->remember($cacheKey, now()->addMinutes(5), function () {
        return Post::query()
            ->when($this->search, fn($query) =>
                $query->where('title', 'like', "%{$this->search}%")
            )
            ->latest()
            ->get();
    });
});
```

### 2. Lazy Loading delle Immagini

```php
<img
    src="{{ $post->thumbnail_url }}"
    loading="lazy"
    class="w-full h-48 object-cover"
    alt="{{ $post->title }}"
/>
```

### 3. Debounce sulla Ricerca

```php
<x-cms::input-field
    wire:model.live.debounce.300ms="search"
    placeholder="Cerca post..."
/>
```

## Best Practices

1. **Organizzazione del Codice**
   - Utilizzare computed properties per query complesse
   - Separare la logica in metodi dedicati
   - Mantenere i componenti piccoli e focalizzati

2. **Performance**
   - Implementare caching dove appropriato
   - Utilizzare lazy loading per immagini e componenti pesanti
   - Ottimizzare le query del database

3. **Testing**
   - Testare tutti i componenti Volt
   - Verificare la funzionalità di filtri e ricerche
   - Testare le autorizzazioni e la sicurezza

## Risorse Utili

- [Esempio Completo su GitHub](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Documentazione Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/folio)


<a id="volt-folio-integration-6c0e029272"></a>

## volt folio integration

Fonte `components/volt-folio-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt folio integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio integration"
issues: []
discussions: []
status: draft
~~~

</details>

# Integrazione Volt e Folio nel Modulo CMS

## Introduzione

Questa guida spiega come integrare Laravel Volt e Folio nel modulo CMS, basandosi sulle best practices e pattern implementativi del progetto Laravel News Volt Folio Example.

## Struttura del Progetto

### 1. Organizzazione dei File
```
Modules/Cms/
  ├─ resources/
  │   └─ views/
  │       ├─ components/    # Componenti Blade riutilizzabili
  │       ├─ layouts/       # Layout base
  │       └─ pages/         # Pagine Folio
  ├─ src/
  │   ├─ Http/
  │   │   └─ Middleware/   # Middleware personalizzati
  │   └─ View/
  │       └─ Components/   # Componenti PHP
  └─ routes/
      └─ web.php           # Route tradizionali (se necessarie)
```

### 2. Configurazione Base
```php
// Modules/Cms/Providers/CmsServiceProvider.php
public function boot()
{
    $this->loadViewsFrom(__DIR__.'/../resources/views', 'cms');

    // Registrazione componenti Volt
    Volt::mount([
        __DIR__.'/../resources/views/pages',
        __DIR__.'/../resources/views/components',
    ]);
}
```

## Componenti Volt

### 1. Componente Base
```php
<?php

// resources/views/components/data-table.blade.php
use function Livewire\Volt\{state, computed};

state([
    'data' => [],
    'sortField' => 'id',
    'sortDirection' => 'asc',
]);

$sort = function ($field) {
    $this->sortDirection = $this->sortField === $field
        ? $this->sortDirection === 'asc' ? 'desc' : 'asc'
        : 'asc';

    $this->sortField = $field;
};

$sortedData = computed(function () {
    return collect($this->data)
        ->sortBy($this->sortField, SORT_REGULAR, $this->sortDirection === 'desc');
});
?>

<div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr>
                @foreach($columns as $column)
                    <th wire:click="sort('{{ $column }}')" class="cursor-pointer">
                        {{ ucfirst($column) }}
                        @if($sortField === $column)
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($sortedData as $item)
                <tr>
                    @foreach($columns as $column)
                        <td>{{ $item[$column] }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
```

### 2. Componente con Form
```php
<?php

// resources/views/components/search-form.blade.php
use function Livewire\Volt\{state, rules};

state([
    'query' => '',
    'results' => [],
]);

rules([
    'query' => 'required|min:3',
]);

$search = function () {
    $this->validate();

    $this->results = Model::search($this->query)->get();
};

$reset = function () {
    $this->query = '';
    $this->results = [];
};
?>

<div>
    <form wire:submit="search" class="space-y-4">
        <x-cms::input-field
            wire:model.live="query"
            label="Cerca"
            :error="$errors->first('query')"
        />

        <x-cms::button type="submit">
            Cerca
        </x-cms::button>

        <x-cms::button
            type="button"
            wire:click="reset"
            variant="secondary"
        >
            Reset
        </x-cms::button>
    </form>

    @if($results)
        <div class="mt-4">
            <!-- Risultati -->
        </div>
    @endif
</div>
```

## Pagine Folio

### 1. Layout Base
```php
// resources/views/layouts/cms.blade.php
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('cms.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <x-cms::navigation />

        <main class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
```

### 2. Pagina con Volt
```php
<?php

// resources/views/pages/dashboard.blade.php
use function Laravel\Folio\{name, middleware};
use function Livewire\Volt\{state, computed};

name('cms.dashboard');
middleware(['web', 'auth']);

state([
    'stats' => [],
]);

$mount = function () {
    $this->stats = [
        'users' => User::count(),
        'posts' => Post::count(),
        'comments' => Comment::count(),
    ];
};

$refreshStats = function () {
    $this->mount();
};

?>

<x-layouts.cms>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-semibold">Dashboard</h1>

            <x-cms::button
                wire:click="refreshStats"
                wire:loading.attr="disabled"
            >
                Aggiorna
            </x-cms::button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($stats as $key => $value)
                <x-cms::stat-card
                    :label="ucfirst($key)"
                    :value="$value"
                />
            @endforeach
        </div>
    </div>
</x-layouts.cms>
```

## Best Practices

### 1. Organizzazione del Codice
- Utilizzare namespace appropriati per i componenti
- Separare la logica di business dai componenti UI
- Mantenere i componenti piccoli e focalizzati
- Utilizzare traits per funzionalità condivise

### 2. Performance
```php
// Esempio di trait per ottimizzazione query
trait WithQueryOptimization
{
    protected function optimizeQuery($query)
    {
        return $query->when($this->search, function ($q) {
            $q->where('name', 'like', "%{$this->search}%");
        })->when($this->filters, function ($q) {
            foreach ($this->filters as $field => $value) {
                $q->where($field, $value);
            }
        });
    }
}
```

### 3. Riutilizzabilità
```php
// Esempio di componente riutilizzabile
class SortableComponent
{
    public $sortField = 'id';
    public $sortDirection = 'asc';

    public function sort($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    protected function applySorting($query)
    {
        return $query->orderBy($this->sortField, $this->sortDirection);
    }
}
```

## Testing

### 1. Test dei Componenti
```php
namespace Tests\Unit\Components;

use Tests\TestCase;
use Livewire\Volt\Volt;

class DataTableTest extends TestCase
{
    /** @test */
    public function it_can_sort_data()
    {
        Volt::test('data-table', ['data' => [
            ['id' => 2, 'name' => 'B'],
            ['id' => 1, 'name' => 'A'],
        ]])
        ->assertSee('A')
        ->assertSee('B')
        ->call('sort', 'name')
        ->assertSeeInOrder(['A', 'B']);
    }
}
```

### 2. Test delle Pagine
```php
namespace Tests\Feature\Pages;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    /** @test */
    public function it_displays_correct_stats()
    {
        $this->actingAs($user = User::factory()->create());

        Post::factory()->count(3)->create();
        Comment::factory()->count(5)->create();

        $this->get(route('cms.dashboard'))
            ->assertSuccessful()
            ->assertSee('3')  // posts count
            ->assertSee('5'); // comments count
    }
}
```

## Troubleshooting

### 1. Problemi Comuni

#### Hydration Errors
```php
// Soluzione: Assicurarsi che i dati siano serializzabili
protected $casts = [
    'data' => 'array',
    'settings' => 'collection',
];
```

#### Prestazioni
```php
// Soluzione: Implementare caching
public function mountDashboard()
{
    $this->stats = cache()->remember('dashboard.stats', now()->addMinutes(5), function () {
        return [
            'users' => User::count(),
            'posts' => Post::count(),
            'comments' => Comment::count(),
        ];
    });
}
```

#### Aggiornamenti UI
```php
// Soluzione: Utilizzare wire:poll per aggiornamenti automatici
<div wire:poll.5s>
    <!-- Contenuto da aggiornare -->
</div>
```

## Risorse Utili

### Documentation
- [Laravel Volt Examples](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Livewire Best Practices](https://livewire.laravel.com/docs/best-practices)
- [Laravel Folio Patterns](https://laravel.com/docs/folio)


<a id="volt-introduction-98f16317fa"></a>

## volt introduction

Fonte `components/volt-introduction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt introduction"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt introduction"
issues: []
discussions: []
status: draft
~~~

</details>

# Introduzione a Laravel Volt

## Panoramica

Laravel Volt è un'API funzionale elegantemente progettata per Livewire che permette di coesistere la logica PHP e i template Blade nello stesso file. Questa guida illustra i concetti fondamentali di Volt nel contesto del modulo CMS.

## Concetti Base

### Componenti Volt

Un componente Volt base ha questa struttura:

```php
<?php

// Resources/views/pages/hello.blade.php
use function Livewire\Volt\{state};

state(['name' => 'Mondo']);

$setName = fn ($value) => $this->name = $value;
?>

<x-layouts.cms>
    <div>
        <h1>Ciao, {{ $name }}!</h1>

        <x-cms::input-field
            wire:model.live="name"
            label="Nome"
        />
    </div>
</x-layouts.cms>
```

### Integrazione con Folio

Volt si integra perfettamente con Laravel Folio per creare pagine interattive. Esempio:

```php
<?php

// Resources/views/pages/counter.blade.php
use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = fn () => $this->count++;
?>

<x-layouts.cms>
    <div>
        <h1>{{ $count }}</h1>

        <x-cms::button wire:click="increment">
            Incrementa
        </x-cms::button>
    </div>
</x-layouts.cms>
```

### Componenti Inline con @volt

È possibile utilizzare componenti Volt direttamente nelle pagine Folio usando la direttiva `@volt`:

```php
// Resources/views/pages/dashboard.blade.php
<x-layouts.cms>
    <div>
        <h1>Dashboard</h1>

        @volt('counter')
            state(['count' => 0]);

            $increment = fn () => $this->count++;

            <>
                <div>
                    <h2>{{ $count }}</h2>
                    <x-cms::button wire:click="increment">
                        Incrementa
                    </x-cms::button>
                </div>
            </>
        @endvolt
    </div>
</x-layouts.cms>
```

## Funzionalità Avanzate

### Proprietà Reactive e Locked

Volt supporta tutte le funzionalità moderne di Livewire:

```php
<?php

use function Livewire\Volt\{state, locked};

// Proprietà reactive
state(['email' => '']);

// Proprietà bloccate (non modificabili dal frontend)
locked(['userId' => auth()->id()]);

$updateEmail = function ($newEmail) {
    $this->email = $newEmail;
};
?>
```

### Testing

I componenti Volt possono essere testati come qualsiasi altro componente Livewire:

```php
namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class CounterTest extends TestCase
{
    /** @test */
    public function it_can_increment_count()
    {
        Volt::test('counter')
            ->assertSet('count', 0)
            ->call('increment')
            ->assertSet('count', 1);
    }
}
```

## Best Practices

### 1. Organizzazione del Codice

- Mantenere i componenti piccoli e focalizzati
- Utilizzare computed properties per logica complessa
- Separare la logica di business in servizi dedicati

```php
use function Livewire\Volt\{state, computed};

state(['items' => []]);

$filteredItems = computed(function () {
    return collect($this->items)
        ->filter(fn ($item) => $item['active'])
        ->values()
        ->all();
});
```

### 2. Riutilizzo dei Componenti

- Creare componenti riutilizzabili con la direttiva `@volt`
- Utilizzare props per la configurazione
- Implementare eventi per la comunicazione

```php
@volt('shared.alert', ['type' => 'success'])
    state(['visible' => true]);

    $hide = fn () => $this->visible = false;

    <>
        @if($visible)
            <div class="alert alert-{{ $type }}">
                {{ $slot }}
                <x-cms::button wire:click="hide">×</x-cms::button>
            </div>
        @endif
    </>
@endvolt
```

### 3. Performance

- Utilizzare lazy loading per componenti pesanti
- Implementare caching dove appropriato
- Ottimizzare le query del database

```php
use function Livewire\Volt\{state, computed};

state(['items' => null]);

// Lazy loading dei dati
$loadItems = function () {
    $this->items = cache()->remember('items', now()->addHour(), function () {
        return Item::query()
            ->with('category')
            ->latest()
            ->get();
    });
};
```

## Integrazione con il Modulo CMS

### 1. Struttura dei Componenti

```plaintext
Resources/
└── views/
    ├── components/
    │   └── volt/
    │       ├── forms/
    │       ├── lists/
    │       └── widgets/
    └── pages/
        └── cms/
```

### 2. Convenzioni di Naming

- Utilizzare PascalCase per i nomi dei componenti
- Suffisso `Form` per i componenti form
- Suffisso `List` per le liste
- Suffisso `Widget` per i widget

### 3. Eventi Custom

```php
use function Livewire\Volt\{state};

state(['data' => []]);

$emit = function ($event) {
    $this->dispatch('cms-event', [
        'type' => $event,
        'timestamp' => now(),
        'data' => $this->data,
    ]);
};
```

## Risorse Utili

- [Documentazione Ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Blog Laravel - Introducing Volt](https://blog.laravel.com/introducing-volt-an-elegantly-crafted-functional-api-for-livewire)
- [Laravel Folio](https://laravel.com/docs/folio)
- [Esempi di Componenti Volt](https://github.com/livewire/volt/tree/main/examples)

## Collegamenti tra versioni di volt-introduction.md
* [volt-introduction.md](raccolta-funzionalita-parte-f.md#volt-introduction-0fb19f3a80)
* [volt-introduction.md](laravel/modules/cms/docs/components/volt-introduction.md)


<a id="volt-web-app-6ed019f2e6"></a>

## volt web app

Fonte `components/volt-web-app.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt web app"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt web app"
issues: []
discussions: []
status: draft
~~~

</details>

# Creazione di Applicazioni Web con Laravel Volt

## Introduzione

Questa guida illustra come implementare applicazioni web nel modulo CMS utilizzando Laravel Volt, con focus sulla semplicità e sulla "magia" di Volt.

## Struttura Base

### 1. Configurazione Iniziale
```php
namespace Modules\Cms\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Volt\Volt;

class VoltServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Volt::mount([
            resource_path('views/pages'),
            module_path('Cms', 'Resources/views/pages'),
        ]);
    }
}
```

### 2. Layout Base
```php
// Resources/views/layouts/app.blade.php
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <!-- Navigazione -->
        </nav>

        <main>
            {{ $slot }}
        </main>
    </div>
    @livewireScripts
</body>
</html>
```

## Implementazione Componenti Volt

### 1. Counter Component
```php
<?php

// Resources/views/pages/counter.blade.php
use function Livewire\Volt\{state, computed};

state(['count' => 0]);

$increment = fn () => $this->count++;
$decrement = fn () => $this->count--;

$isPositive = computed(function () {
    return $this->count > 0;
});
?>

<x-layouts.cms>
    <div class="p-6">
        <div class="max-w-sm mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-4">Counter Magico</h2>

            <div class="text-center">
                <span class="text-4xl {{ $isPositive ? 'text-green-600' : 'text-red-600' }}">
                    {{ $count }}
                </span>
            </div>

            <div class="flex justify-center gap-4 mt-4">
                <x-cms::button wire:click="decrement">
                    -
                </x-cms::button>

                <x-cms::button wire:click="increment">
                    +
                </x-cms::button>
            </div>
        </div>
    </div>
</x-layouts.cms>
```

### 2. Form Dinamico
```php
<?php

// Resources/views/pages/dynamic-form.blade.php
use function Livewire\Volt\{state, rules, computed};

state([
    'formData' => [
        'name' => '',
        'email' => '',
        'message' => '',
    ],
    'submitted' => false,
]);

rules([
    'formData.name' => 'required|min:3',
    'formData.email' => 'required|email',
    'formData.message' => 'required|min:10',
]);

$submitForm = function () {
    $this->validate();

    // Logica di invio
    $this->submitted = true;
    $this->formData = [
        'name' => '',
        'email' => '',
        'message' => '',
    ];
};

$isValid = computed(function () {
    return !empty($this->formData['name']) &&
           !empty($this->formData['email']) &&
           !empty($this->formData['message']);
});
?>

<x-layouts.cms>
    <div class="max-w-2xl mx-auto py-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium mb-6">Form Dinamico</h2>

            @if($submitted)
                <div class="bg-green-50 text-green-800 p-4 rounded-lg mb-6">
                    Form inviato con successo!
                </div>
            @endif

            <form wire:submit="submitForm" class="space-y-4">
                <x-cms::input-field
                    wire:model="formData.name"
                    label="Nome"
                    :error="$errors->first('formData.name')"
                />

                <x-cms::input-field
                    wire:model="formData.email"
                    type="email"
                    label="Email"
                    :error="$errors->first('formData.email')"
                />

                <x-cms::textarea-field
                    wire:model="formData.message"
                    label="Messaggio"
                    :error="$errors->first('formData.message')"
                />

                <div class="flex justify-end">
                    <x-cms::button
                        type="submit"
                        :disabled="!$isValid"
                    >
                        Invia
                    </x-cms::button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.cms>
```

### 3. Lista Dinamica
```php
<?php

// Resources/views/pages/dynamic-list.blade.php
use function Livewire\Volt\{state, computed};

state([
    'items' => [],
    'newItem' => '',
]);

$addItem = function () {
    if (empty($this->newItem)) return;

    $this->items[] = [
        'id' => uniqid(),
        'text' => $this->newItem,
        'completed' => false,
    ];

    $this->newItem = '';
};

$removeItem = function ($id) {
    $this->items = array_filter($this->items, fn($item) => $item['id'] !== $id);
};

$toggleItem = function ($id) {
    $this->items = array_map(function ($item) use ($id) {
        if ($item['id'] === $id) {
            $item['completed'] = !$item['completed'];
        }
        return $item;
    }, $this->items);
};

$completedCount = computed(function () {
    return count(array_filter($this->items, fn($item) => $item['completed']));
});
?>

<x-layouts.cms>
    <div class="max-w-2xl mx-auto py-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium mb-6">Lista Dinamica</h2>

            <div class="flex gap-4 mb-6">
                <x-cms::input-field
                    wire:model="newItem"
                    placeholder="Nuovo elemento..."
                    class="flex-1"
                />

                <x-cms::button wire:click="addItem">
                    Aggiungi
                </x-cms::button>
            </div>

            <div class="space-y-2">
                @foreach($items as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                        <div class="flex items-center gap-3">
                            <x-cms::checkbox-field
                                wire:model.live="item.completed"
                                wire:click="toggleItem('{{ $item['id'] }}')"
                            />

                            <span class="{{ $item['completed'] ? 'line-through text-gray-500' : '' }}">
                                {{ $item['text'] }}
                            </span>
                        </div>

                        <x-cms::button
                            wire:click="removeItem('{{ $item['id'] }}')"
                            variant="danger"
                            size="sm"
                        >
                            Rimuovi
                        </x-cms::button>
                    </div>
                @endforeach
            </div>

            @if($completedCount > 0)
                <div class="mt-4 text-sm text-gray-600">
                    Completati: {{ $completedCount }} di {{ count($items) }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.cms>
```

## Ottimizzazioni

### 1. Debounce e Throttle
```php
// Esempio di debounce su input
<x-cms::input-field
    wire:model.live.debounce.500ms="search"
    label="Cerca"
/>

// Esempio di throttle su azioni frequenti
<x-cms::button
    wire:click.throttle.1s="refreshData"
>
    Aggiorna
</x-cms::button>
```

### 2. Loading States
```php
<div wire:loading wire:target="submitForm">
    <x-cms::spinner />
</div>

<x-cms::button
    wire:loading.attr="disabled"
    wire:target="submitForm"
>
    <span wire:loading.remove>Invia</span>
    <span wire:loading>Invio in corso...</span>
</x-cms::button>
```

## Testing

### 1. Component Tests
```php
namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class DynamicFormTest extends TestCase
{
    /** @test */
    public function it_validates_form_data()
    {
        Volt::test('dynamic-form')
            ->set('formData.name', '')
            ->set('formData.email', 'invalid-email')
            ->call('submitForm')
            ->assertHasErrors(['formData.name', 'formData.email']);
    }

    /** @test */
    public function it_submits_valid_form()
    {
        Volt::test('dynamic-form')
            ->set('formData.name', 'Test User')
            ->set('formData.email', 'test@example.com')
            ->set('formData.message', 'Test message content')
            ->call('submitForm')
            ->assertSet('submitted', true)
            ->assertSet('formData.name', '');
    }
}
```

## Best Practices

### 1. Computed Properties
```php
// Evita calcoli ripetuti usando computed properties
$stats = computed(function () {
    return [
        'total' => count($this->items),
        'completed' => count(array_filter($this->items, fn($item) => $item['completed'])),
        'pending' => count(array_filter($this->items, fn($item) => !$item['completed'])),
    ];
});
```

### 2. Riutilizzo del Codice
```php
// Traits per funzionalità comuni
trait WithSorting
{
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function sort($field)
    {
        if ($field === $this->sortField) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}
```

## Risorse Utili

### Documentation
- [Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Livewire](https://livewire.laravel.com)
- [TailwindCSS](https://tailwindcss.com)


<a id="components-000ec40866"></a>

## components

Fonte `components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti del CMS

## Introduzione

Il CMS utilizza un sistema di componenti modulare per gestire il rendering delle pagine e dei contenuti. Questa documentazione fornisce una panoramica dei componenti principali e delle best practices per il loro utilizzo.

## Componenti Principali

### Page Component

Il componente Page è uno dei componenti fondamentali del CMS. Per una documentazione dettagliata sulle best practices di implementazione e utilizzo, consultare:

- [Best Practices per il Rendering delle Pagine](raccolta-conoscenza.md#page-rendering-361188c973)

#### Utilizzo Base
```blade
<x-page slug="home" />
```

### Altri Componenti Chiave

- Layout Components
- Block Components
- Navigation Components
- Form Components

## Best Practices Generali

1. **Utilizzare Componenti Blade**
   - Preferire i componenti Blade rispetto alle variabili globali
   - Sfruttare il sistema di componenti di Laravel
   - Mantenere una chiara separazione delle responsabilità

2. **Documentazione**
   - Documentare tutti i componenti pubblici
   - Includere esempi di utilizzo
   - Mantenere aggiornati i riferimenti tra i file di documentazione

3. **Testing**
   - Scrivere test per ogni componente
   - Verificare casi d'uso comuni e edge case
   - Mantenere una buona copertura del codice

## Collegamenti Bidirezionali

- [README](../../README.md) - Documentazione principale del modulo
- [DaisyUI Componenti](raccolta-interfaccia-parte-a.md#daisyui-componenti-01143eb5d1) - Componenti basati su DaisyUI
- [Componenti Blocchi](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c) - Componenti per i blocchi di contenuto
- [Componenti Header](raccolta-interfaccia.md#componenti-header-d4ac2e86cf) - Componenti per l'header
- [Componenti Footer](raccolta-interfaccia.md#componenti-footer-b2e7391bf8) - Componenti per il footer
- [Filament Components](raccolta-interfaccia-parte-b.md#filament-components-2eb98a4284) - Componenti Filament
- [Custom Components](raccolta-interfaccia-parte-a.md#custom-components-e914f4e01e) - Creazione di componenti personalizzati

## Vedi Anche
- [Modulo UI](../../../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Namespace Componenti](raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836) - Convenzioni di namespace
- [Standard UI](raccolta-interfaccia-parte-c.md#standard-ui-components-990629f0c9) - Standard per i componenti UI

## Riferimenti ai File di Implementazione

- `laravel/Modules/Cms/View/Components/`
- `laravel/Modules/Cms/resources/views/components/`
- `laravel/Themes/*/resources/views/components/`

---
@see laravel/Modules/Cms/docs/best-practices/page-rendering.md

## Collegamenti tra versioni di components.md
* [components.md](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-b.md#components-000ec40866)
* [components.md](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-g.md#components-6d8fecc224)
* [components.md](laravel/modules/cms/docs/components.md)
* [components.md](laravel/themes/one/docs/components.md)


<a id="xotbase-never-extend-filament-3208a4e383"></a>

## Cms — mai Filament*, sempre XotBase*

Fonte `concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Cms — mai Filament*, sempre XotBase*"
type: concept
module: Cms
tags: [cms, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Cms filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Cms` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="convenzioni-namespace-filament-24fe25af78"></a>

## convenzioni namespace filament

Fonte `convenzioni-namespace-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "convenzioni namespace filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "convenzioni namespace filament"
issues: []
discussions: []
status: draft
~~~

</details>

# Convenzioni Namespace per Filament

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> **Regola fondamentale:** Il namespace dei componenti Filament è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano fisicamente in `app/Filament`. **Non va mai aggiunto `App` nel namespace.**

## Struttura Corretta dei File

### Posizionamento

I componenti Filament **DEVONO** essere posizionati nelle seguenti directory:

```
Modules/NomeModulo/app/Filament/Resources/  # Risorse Filament
Modules/NomeModulo/app/Filament/Pages/      # Pagine Filament
Modules/NomeModulo/app/Filament/Widgets/    # Widget Filament
```

### Namespace

Il namespace corretto è `Modules\NomeModulo\Filament\[Resources|Pages|Widgets]` (senza il segmento `app`):

```php
// ✅ CORRETTO
namespace Modules\User\Filament\Widgets;

// ❌ ERRATO
namespace Modules\User\App\Filament\Widgets;
```

## Traduzioni nei Blocks Filament

- **Non usare mai `->label()` nei componenti Filament**
  - Le etichette sono gestite automaticamente dal LangServiceProvider
  - Utilizzare la struttura espansa per i campi nei file di traduzione
  - Seguire la convenzione di naming per le chiavi di traduzione: `modulo::risorsa.fields.campo.label`

- **Struttura Corretta per getFormSchema()**
  ```php
  public function getFormSchema(): array
  {
      return [
          'title' => Forms\Components\TextInput::make('title'),
          'content' => Forms\Components\RichEditor::make('content'),
      ];
  }
  ```

- Per le regole generali e best practice consulta la doc del modulo [Xot](../../../../Xot/docs/README.md).

## Regole Tailwind CSS con Filament
- **IMPORTANTE:** Con Filament 3.x, usare solo `tailwindcss@3.x` (NO 4.x). Riferimento: [Filament Docs](https://filamentphp.com/project_docs/3.x/notifications/installation#installing-tailwind-css).
- Tutti i temi custom devono rispettare questa versione.

## Regole build/publish temi custom
- Per temi custom (es. Themes/One) la build e pubblicazione asset si fa SOLO dalla cartella del tema:
  ```sh
  npm run build
  # public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente copia (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)
  ```
- Non usare mai `vendor:publish` per asset dei temi custom.
- Vedi anche il [README del tema Two](../../../../../Themes/Two/docs/README.md)

## Preview custom in Filament
- **Per anteprime custom nelle pagine Filament usare sempre `ViewEntry`** (mai `CustomEntry`).
- `CustomEntry` **non esiste** in Filament 3.x.
- La preview va sempre fatta tramite Blade custom e `ViewEntry`:

```php
Section::make('Anteprima')
    ->schema([
        ViewEntry::make('preview')
            ->view('cms::sections.preview', [
                'blocks' => $this->record->content_blocks,
                'section' => $this->record,
            ]),
    ]),
```

- [Doc ufficiale Filament ViewEntry](https://filamentphp.com/project_docs/3.x/infolists/entries/custom)

## Collegamenti Bidirezionali

### Modulo Xot (Core)
- [README.md](../../../../Xot/docs/README.md) - Indice principale della documentazione
- [Struttura dei Moduli](../../xot/project_docs/module_structure.md) - Struttura standard dei moduli
- [Case Sensitivity delle Directory](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#directory-case-sensitivity-16e9a82dff) - Regole per la case sensitivity
- [Regole per i Namespace](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#namespace-rules-c98ec950d8) - Convenzioni per i namespace

### Filament
- [Componenti Filament](raccolta-interfaccia.md#filament-components-9b2116869f) - Struttura e convenzioni dei componenti
- [Widget Filament](../../xot/project_docs/filament/widgets/xot-base-widget.md) - Documentazione su XotBaseWidget
- [Polling nei Widget](../../xot/project_docs/filament/widgets/filament_widgets_polling.md) - Implementazione del polling
- [Risorse Filament](../../xot/project_docs/filament-resources.md) - Struttura delle risorse Filament

### Moduli Correlati
- [Lang - Filament Translations](../../../../Lang/docs/wiki/reference/raccolta-interfaccia.md#filament-translations-75ae805fd0) - Traduzioni in Filament
- [UI - Form Filament Widgets](../../ui/project_docs/form_filament_widgets.md) - Widget per form Filament
- [User - Filament Best Practices](../../user/project_docs/filament_best_practices.md) - Best practices per Filament

### Documentazione Interna
- [README del modulo Cms](../../README.md) - Indice principale del modulo Cms
- [Filament Widget Registrazione](raccolta-interfaccia-parte-b.md#filament-widget-registrazione-fe651c62fb) - Widget di registrazione
- [Filament Widgets in Blade](raccolta-interfaccia-parte-b.md#filament-widgets-in-blade-a5311f3e6e) - Uso dei widget in Blade

---
> **Nota**: Questo documento è linkato anche dal README di Xot per garantire coerenza tra i moduli.


<a id="convenzioni-namespace-filament-2be8e5cbbe"></a>

## convenzioni namespace filament

Fonte `convenzioni_namespace_filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "convenzioni namespace filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "convenzioni namespace filament"
issues: []
discussions: []
module: theme
topic: convenzioni_namespace_filament
canonical: ../../../Themes/docs/shared-components/convenzioni-namespace-filament.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/convenzioni-namespace-filament.md


<a id="create-theme-7183f8959b"></a>

## create theme

Fonte `create-theme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "create theme"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "create theme"
issues: []
discussions: []
status: draft
~~~

</details>

{
  "name": "predict/theme-name",
  "description": "Custom theme for prediction market platform",
  "version": "1.0.0",
  "type": "prediction-market-theme"
}


<a id="create-theme-fcb628f5ce"></a>

## create theme

Fonte `create_theme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "create theme"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "create theme"
issues: []
discussions: []
status: superseded
superseded_by: create-theme.md
~~~

</details>

{
  "name": "predict/theme-name",
  "description": "Custom theme for prediction market platform",
  "version": "1.0.0",
  "type": "prediction-market-theme"
}


<a id="custom-components-e914f4e01e"></a>

## custom components

Fonte `custom-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Personalizzati in Filament V3

Questa guida spiega come implementare componenti personalizzati all'interno di un pannello Filament V3 utilizzando Livewire e TailwindCSS.

## Prerequisiti

- Laravel 10+
- Filament V3
- Node.js e NPM
- Installazione base di Filament completata

## Configurazione Iniziale

### 1. Creazione del Theme

Per prima cosa, creare un nuovo tema Filament:

```bash
php artisan make:filament-theme
```

Questo comando:
- Installa le dipendenze JavaScript necessarie:
  - tailwindcss
  - @tailwindcss/forms
  - @tailwindcss/typography
  - postcss
  - autoprefixer
- Prepara i file di configurazione necessari

### 2. Configurazione Vite

Aggiungere l'entry point del tema nel file `vite.config.js`:

```javascript
export default defineConfig({
    plugins: [
        laravel({
            input: [
                // ... altri entry points
                'resources/css/filament/admin/theme.css',
            ],
        }),
    ],
});
```

### 3. Registrazione del Theme

Nel provider del pannello (`app/Providers/Filament/AdminPanelProvider.php`):

```php
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... altre configurazioni
        ->viteTheme('resources/css/filament/admin/theme.css');
}
```

### 4. Configurazione Tailwind

Aggiungere i percorsi Livewire in `resources/css/filament/admin/tailwind.config.js`:

```javascript
export default {
    content: [
        // ... altri percorsi
        './app/Livewire/**/*.php',
        './resources/views/livewire/**/*.blade.php',
    ],
};
```

## Sviluppo dei Componenti

### 1. Struttura dei File

```
resources/
├── css/
│   └── filament/
│       └── admin/
│           ├── theme.css
│           └── tailwind.config.js
├── views/
│   └── livewire/
│       └── components/
│           └── custom-component.blade.php
app/
└── Livewire/
    └── Components/
        └── CustomComponent.php
```

### 2. Creazione Componente Livewire

```php
<?php

namespace App\Livewire\Components;

use Livewire\Component;

class CustomComponent extends Component
{
    public function render()
    {
        return view('livewire.components.custom-component');
    }
}
```

### 3. View del Componente

```blade
<div>
    {{-- Contenuto del componente con classi Tailwind --}}
    <div class="p-4 bg-white rounded-lg shadow">
        {{ $slot }}
    </div>
</div>
```

## Integrazione con Filament

### 1. Widget Personalizzati

Per creare un widget personalizzato:

```bash
php artisan make:filament-widget CustomWidget
```

### 2. Registrazione Widget

Nel provider del pannello:

```php
use App\Filament\Widgets\CustomWidget;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... altre configurazioni
        ->widgets([
            CustomWidget::class,
        ]);
}
```

## Best Practices

1. **Organizzazione del Codice**
   - Mantenere i componenti in moduli separati
   - Seguire le convenzioni di naming di Laravel/Filament
   - Documentare i componenti personalizzati

2. **Performance**
   - Utilizzare lazy loading quando possibile
   - Ottimizzare le query del database
   - Minimizzare le chiamate AJAX

3. **Stile e Design**
   - Seguire le linee guida di design di Filament
   - Mantenere consistenza con i componenti nativi
   - Utilizzare le variabili CSS di Filament

4. **Accessibilità**
   - Implementare attributi ARIA appropriati
   - Testare con screen reader
   - Supportare la navigazione da tastiera

## Hot Reloading

Per lo sviluppo attivo, utilizzare:

```bash
npm run dev
```

Questo abiliterà:
- Hot module replacement
- Ricompilazione automatica dei file CSS
- Aggiornamento immediato del browser

## Note sulla Sicurezza

1. **Validazione Input**
   - Validare tutti gli input utente
   - Utilizzare i middleware di autenticazione
   - Implementare protezione CSRF

2. **Autorizzazioni**
   - Definire policies chiare
   - Utilizzare gate e middleware
   - Controllare accessi ai componenti

## Troubleshooting

### Problemi Comuni

1. **Stili non Applicati**
   - Verificare la configurazione di Tailwind
   - Controllare i percorsi nel content array
   - Pulire la cache di Vite

2. **Componenti non Registrati**
   - Controllare i namespace
   - Verificare l'autoloading
   - Pulire la cache delle view

### Comandi Utili

```bash
# Pulizia cache
php artisan view:clear
php artisan cache:clear

# Rigenerazione autoload
composer dump-autoload

# Ricompilazione assets
npm run build
```

## Riferimenti

- [Documentazione Filament](https://filamentphp.com)
- [Documentazione Livewire](https://livewire.laravel.com)
- [Documentazione TailwindCSS](https://tailwindcss.com)


<a id="custom-components-7b04775efd"></a>

## custom components

Fonte `custom_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom components"
issues: []
discussions: []
module: theme
topic: custom_components
canonical: ../../../Themes/docs/shared-components/custom-components.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/custom-components.md


<a id="customizing-your-site-styles-dc3a2b506d"></a>

## Customizing Your Site

Fonte `customizing-your-site-styles.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site 1"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading
## h2 Heading
### h3 Heading
#### h4 Heading
##### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>
### Versione HEAD


## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/project_docs/customizing-your-site.md)


### Versione Incoming


---
* [customizing-your-site.md](raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)


<a id="daisyui-componenti-01143eb5d1"></a>

## daisyui componenti

Fonte `daisyui-componenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "daisyui componenti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti"
issues: []
discussions: []
status: draft
~~~

</details>

# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-<nome progetto>)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantiche per componenti UI, permettendo di scrivere HTML più pulito e manutenibile. È un'estensione che non sostituisce Tailwind, ma lo arricchisce con componenti predefiniti mantenendo la flessibilità delle utility classes.

**Caratteristiche principali**:
- 100% CSS puro (nessuna dipendenza JavaScript)
- 61+ componenti pronti all'uso
- Sistema di temi completo
- Compatibile con tutti i framework (React, Vue, Angular, ecc.)
- Riduce significativamente la quantità di classi da scrivere
- Mantiene la flessibilità di Tailwind CSS

## Vantaggi per il progetto

L'utilizzo di DaisyUI nel progetto il progetto comporta numerosi benefici:

1. **Sviluppo più rapido**: Riduzione del tempo necessario per implementare interfacce complesse grazie ai componenti predefiniti.

2. **HTML più pulito**: Riduzione fino all'88% del numero di classi necessarie, con una diminuzione del 79% della dimensione del DOM.

3. **Coerenza nell'interfaccia**: Garantisce uniformità visiva in tutta l'applicazione.

4. **Accessibilità**: I componenti sono progettati tenendo in considerazione le best practices di accessibilità.

5. **Facile manutenzione**: Il codice è più leggibile e facile da mantenere grazie alle classi semantiche.

6. **Rispetto dei principi UX**: I componenti DaisyUI supportano naturalmente molte delle [Leggi di UX](/project_docs/07-frontend/leggi-ux.md) documentate.

## Installazione e Configurazione

### Installazione

```bash
npm i -D daisyui@latest
```

### Configurazione in tailwind.config.js

```js
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('daisyui')
  ],
  daisyui: {
    themes: [
      {
        <nome progetto>: {
          "primary": "#1e40af",
          "secondary": "#6b21a8",
          "accent": "#0ea5e9",
          "neutral": "#374151",
          "base-100": "#f8fafc",
          "info": "#3abff8",
          "success": "#15803d",
          "warning": "#f59e0b",
          "error": "#dc2626",
        },
      },
      "light",
    ],
  },
}
```

## Sistema di Temi

DaisyUI offre un potente sistema di temi che consente di personalizzare l'aspetto dell'applicazione in modo coerente. Per il progetto, abbiamo definito un tema personalizzato che riflette l'identità visiva del progetto.

### Tema il progetto

```js
<nome progetto>: {
  "primary": "#1e40af",     // Blu principale
  "secondary": "#6b21a8",   // Viola secondario
  "accent": "#0ea5e9",      // Azzurro per accenti
  "neutral": "#374151",     // Grigio neutro
  "base-100": "#f8fafc",    // Sfondo chiaro
  "info": "#3abff8",        // Blu informativo
  "success": "#15803d",     // Verde successo
  "warning": "#f59e0b",     // Arancione avviso
  "error": "#dc2626",       // Rosso errore
}
```

### Cambio Tema

Per supportare modalità chiara/scura o temi alternativi, utilizzare l'attributo `data-theme`:

```html
<div data-theme="<nome progetto>">
  <!-- Contenuto con tema il progetto -->
</div>

<div data-theme="light">
  <!-- Contenuto con tema chiaro standard -->
</div>
```

## Componenti Principali

### Azioni

#### Pulsanti

I pulsanti sono uno degli elementi più importanti dell'interfaccia e DaisyUI offre numerose varianti.

```html
<!-- Pulsante base -->
<button class="btn">Pulsante</button>

<!-- Varianti di colore -->
<button class="btn btn-primary">Primario</button>
<button class="btn btn-secondary">Secondario</button>
<button class="btn btn-accent">Accento</button>
<button class="btn btn-info">Info</button>
<button class="btn btn-success">Successo</button>
<button class="btn btn-warning">Avviso</button>
<button class="btn btn-error">Errore</button>

<!-- Varianti di stile -->
<button class="btn btn-outline">Outline</button>
<button class="btn btn-ghost">Ghost</button>
<button class="btn btn-link">Link</button>

<!-- Dimensioni -->
<button class="btn btn-lg">Grande</button>
<button class="btn">Normale</button>
<button class="btn btn-sm">Piccolo</button>
<button class="btn btn-xs">Extra piccolo</button>

<!-- Con icona -->
<button class="btn gap-2">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
  </svg>
  Preferito
</button>
```

#### Modal

Le modal sono utili per mostrare contenuto aggiuntivo senza cambiare pagina.

```html
<!-- Trigger del modal -->
<label for="my-modal" class="btn">Apri Modal</label>

<!-- Modal -->
<input type="checkbox" id="my-modal" class="modal-toggle" />
<div class="modal">
  <div class="modal-box">
    <h3 class="font-bold text-lg">Titolo Modal</h3>
    <p class="py-4">Contenuto del modal</p>
    <div class="modal-action">
      <label for="my-modal" class="btn">Chiudi</label>
    </div>
  </div>
</div>
```

### Visualizzazione Dati

#### Card

Le card sono contenitori versatili per mostrare informazioni in modo organizzato.

```html
<div class="card bg-base-100 shadow-xl">
  <figure><img src="example.jpg" alt="Immagine" /></figure>
  <div class="card-body">
    <h2 class="card-title">Titolo Card</h2>
    <p>Contenuto della card.</p>
    <div class="card-actions justify-end">
      <button class="btn btn-primary">Azione</button>
    </div>
  </div>
</div>
```

#### Table

Tabelle per visualizzare dati strutturati.

```html
<div class="overflow-x-auto">
  <table class="table">
    <thead>
      <tr>
        <th>Nome</th>
        <th>Codice Fiscale</th>
        <th>Età</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Mario Rossi</td>
        <td>RSSMRA80A01H501U</td>
        <td>43</td>
        <td>
          <button class="btn btn-sm">Visualizza</button>
        </td>
      </tr>
      <!-- Altre righe -->
    </tbody>
  </table>
</div>
```

### Navigazione

#### Navbar

Barre di navigazione responsive.

```html
<div class="navbar bg-base-100">
  <div class="navbar-start">
    <div class="dropdown">
      <label tabindex="0" class="btn btn-ghost lg:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
        </svg>
      </label>
      <ul tabindex="0" class="menu menu-compact dropdown-content mt-3 p-2 shadow bg-base-100 rounded-box w-52">
        <li><a>Home</a></li>
        <li><a>Pazienti</a></li>
        <li><a>Appuntamenti</a></li>
      </ul>
    </div>
    <a class="btn btn-ghost normal-case text-xl">il progetto</a>
  </div>
  <div class="navbar-center hidden lg:flex">
    <ul class="menu menu-horizontal p-0">
      <li><a>Home</a></li>
      <li><a>Pazienti</a></li>
      <li><a>Appuntamenti</a></li>
    </ul>
  </div>
  <div class="navbar-end">
    <a class="btn">Login</a>
  </div>
</div>
```

#### Tabs

Tab per organizzare contenuti in una singola vista.

```html
<div class="tabs">
  <a class="tab tab-lifted">Informazioni</a>
  <a class="tab tab-lifted tab-active">Documenti</a>
  <a class="tab tab-lifted">Appuntamenti</a>
</div>

<div class="tab-content">
  <!-- Contenuto del tab attivo -->
</div>
```

### Input Dati

#### Form Control

Controlli form con label e messaggi di errore.

```html
<div class="form-control w-full max-w-xs">
  <label class="label">
    <span class="label-text">Nome</span>
  </label>
  <input type="text" placeholder="Inserisci nome" class="input input-bordered w-full max-w-xs" />
  <label class="label">
    <span class="label-text-alt text-error">Nome non valido</span>
  </label>
</div>
```

#### Select

Menu a discesa per selezione.

```html
<div class="form-control w-full max-w-xs">
  <label class="label">
    <span class="label-text">Provincia</span>
  </label>
  <select class="select select-bordered">
    <option disabled selected>Seleziona una provincia</option>
    <option>Roma</option>
    <option>Milano</option>
    <option>Napoli</option>
    <!-- Altre opzioni -->
  </select>
</div>
```

### Feedback

#### Alert

Notifiche per comunicare stati o messaggi importanti.

```html
<div class="alert alert-info">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current flex-shrink-0 w-6 h-6">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <span>Informazione: I tuoi dati sono stati aggiornati.</span>
  </div>
</div>

<div class="alert alert-success">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>Successo! Il paziente è stato registrato.</span>
  </div>
</div>

<div class="alert alert-error">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>Errore! Si è verificato un problema durante il salvataggio.</span>
  </div>
</div>
```

#### Progress e Loading

Indicatori di caricamento e avanzamento.

```html
<!-- Spinner di caricamento -->
<span class="loading loading-spinner loading-md"></span>

<!-- Barra di progresso -->
<progress class="progress progress-primary w-56" value="70" max="100"></progress>

<!-- Progress indeterminato -->
<progress class="progress w-56"></progress>
```

## Personalizzazione

### Estendere componenti con Tailwind

DaisyUI si integra perfettamente con le utility di Tailwind, permettendo di personalizzare i componenti:

```html
<!-- Bottone con personalizzazioni Tailwind -->
<button class="btn btn-primary rounded-full shadow-lg hover:shadow-xl transition-shadow">
  Bottone personalizzato
</button>

<!-- Card con personalizzazioni -->
<div class="card bg-base-100 hover:bg-base-200 transition-colors shadow-md hover:shadow-lg">
  <div class="card-body">
    <h2 class="card-title text-primary">Titolo personalizzato</h2>
    <p class="text-neutral-600">Contenuto con colore personalizzato.</p>
  </div>
</div>
```

### Creare varianti personalizzate

Per stili ricorrenti, è consigliabile estendere Tailwind con varianti personalizzate:

```js
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      // Estensioni del tema
    },
  },
  plugins: [
    require('daisyui'),
    // Plugin personalizzato per componenti specifici di il progetto
    function({ addComponents }) {
      const components = {
        '.<nome progetto>-card': {
          '@apply card bg-base-100 shadow-md hover:shadow-lg border border-base-300': {},
        },
        '.<nome progetto>-form-field': {
          '@apply form-control w-full mb-4': {},
        },
      }
      addComponents(components)
    },
  ],
}
```

Utilizzo:

```html
<div class="<nome progetto>-card">
  <!-- Contenuto card -->
</div>

<div class="<nome progetto>-form-field">
  <!-- Campo form -->
</div>
```

## Best Practices

### 1. Organizzazione del codice

- Utilizzare componenti Blade per incapsulare componenti UI riutilizzabili
- Mantenere una struttura coerente per i componenti ripetuti
- Applicare principi DRY (Don't Repeat Yourself)

### 2. Performance

- Utilizzare purgeCSS per rimuovere classi CSS non utilizzate
- Minimizzare l'annidamento di componenti quando possibile
- Preferire gli utility di Tailwind per piccole personalizzazioni

### 3. Accessibilità

- Aggiungere attributi ARIA quando necessario
- Assicurarsi che tutti gli input abbiano label associate
- Verificare il contrasto dei colori per garantire leggibilità
- Testare la navigazione da tastiera

### 4. Responsive Design

- Utilizzare le classi di breakpoint di Tailwind (`sm:`, `md:`, `lg:`, ecc.)
- Testare sempre su vari dispositivi e dimensioni dello schermo
- Dare priorità all'approccio mobile-first

### 5. Integrazione con le Leggi UX

- **Effetto Estetica-Usabilità**: Mantenere un design pulito utilizzando i componenti DaisyUI
- **Chunking**: Utilizzare card, tabs e sezioni per raggruppare informazioni correlate
- **Legge di Fitts**: Dimensionare adeguatamente i bottoni utilizzando le varianti di dimensione
- **Legge della Regione Comune**: Utilizzare card e container per raggruppare visivamente elementi correlati
- **Effetto Von Restorff**: Usare varianti di colore per evidenziare elementi importanti

## Esempi di Implementazione

### Dashboard Paziente

```blade
<div class="container mx-auto p-4">
  <h1 class="text-2xl font-bold mb-6">Dashboard Paziente</h1>

  <!-- Informazioni Paziente -->
  <div class="card bg-base-100 shadow-xl mb-6">
    <div class="card-body">
      <h2 class="card-title">{{ $patient->full_name }}</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p><strong>Codice Fiscale:</strong> {{ $patient->fiscal_code }}</p>
          <p><strong>Data di Nascita:</strong> {{ $patient->birth_date->format('d/m/Y') }}</p>
          <p><strong>Età:</strong> {{ $patient->age }} anni</p>
        </div>
        <div>
          <p><strong>Email:</strong> {{ $patient->email }}</p>
          <p><strong>Telefono:</strong> {{ $patient->phone }}</p>
          <p><strong>Indirizzo:</strong> {{ $patient->address }}</p>
        </div>
      </div>
      <div class="card-actions justify-end mt-4">
        <button class="btn btn-primary">Modifica</button>
        <button class="btn btn-ghost">Documenti</button>
      </div>
    </div>
  </div>

  <!-- Tabs -->
  <div class="tabs mb-4">
    <a class="tab tab-bordered tab-active">Appuntamenti</a>
    <a class="tab tab-bordered">Documenti</a>
    <a class="tab tab-bordered">ISEE</a>
  </div>

  <!-- Contenuto Tab -->
  <div class="overflow-x-auto">
    <table class="table w-full">
      <thead>
        <tr>
          <th>Data</th>
          <th>Orario</th>
          <th>Tipologia</th>
          <th>Stato</th>
          <th>Azioni</th>
        </tr>
      </thead>
      <tbody>
        @foreach($appointments as $appointment)
        <tr>
          <td>{{ $appointment->date->format('d/m/Y') }}</td>
          <td>{{ $appointment->time }}</td>
          <td>{{ $appointment->type }}</td>
          <td>
            <div class="badge badge-{{ $appointment->status_color }}">
              {{ $appointment->status }}
            </div>
          </td>
          <td>
            <div class="btn-group">
              <button class="btn btn-sm">Dettagli</button>
              <button class="btn btn-sm btn-outline">Modifica</button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
```

### Form di Registrazione Semplificato

```blade
<div class="container mx-auto p-4 max-w-md">
  <h1 class="text-2xl font-bold mb-6">Registrazione Paziente</h1>

  <form action="{{ route('patients.store') }}" method="POST">
    @csrf

    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Nome</span>
      </label>
      <input type="text" name="name" class="input input-bordered w-full" value="{{ old('name') }}" required />
      @error('name')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>

    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Cognome</span>
      </label>
      <input type="text" name="surname" class="input input-bordered w-full" value="{{ old('surname') }}" required />
      @error('surname')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>

    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Codice Fiscale</span>
      </label>
      <input type="text" name="fiscal_code" class="input input-bordered w-full" value="{{ old('fiscal_code') }}" required />
      @error('fiscal_code')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>

    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Email</span>
      </label>
      <input type="email" name="email" class="input input-bordered w-full" value="{{ old('email') }}" />
      @error('email')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>

    <div class="form-control w-full mb-6">
      <label class="label cursor-pointer">
        <span class="label-text">In gravidanza</span>
        <input type="checkbox" name="is_pregnant" class="toggle toggle-primary" {{ old('is_pregnant') ? 'checked' : '' }} />
      </label>
    </div>

    <div class="form-control">
      <button type="submit" class="btn btn-primary">Registra Paziente</button>
    </div>
  </form>
</div>
```

## Risorse Utili

- [Documentazione ufficiale DaisyUI](https://daisyui.com/)
- [Repository GitHub](https://github.com/saadeghi/daisyui)
- [Documentazione Tailwind CSS](https://tailwindcss.com/docs)
- [Theme Generator DaisyUI](https://daisyui.com/theme-generator/)
- [Filament + DaisyUI Integration](https://filamentphp.com/project_docs/panels/themes)

---

Per ulteriori informazioni sull'implementazione di DaisyUI in il progetto o per segnalare problemi, contattare il team di sviluppo.


<a id="daisyui-componenti-9f91ac0f2e"></a>

## daisyui componenti

Fonte `daisyui_componenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "daisyui componenti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti"
issues: []
discussions: []
module: theme
topic: daisyui_componenti
canonical: ../../../Themes/docs/shared-components/daisyui-componenti.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/daisyui-componenti.md


<a id="design-comuni-accesso-servizio-7a51668cb6"></a>

## Design Comuni — accesso-servizio

Fonte `design-comuni-accesso-servizio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Design Comuni — accesso-servizio"
type: note
status: draft
updated: 2026-10-13
tags: [docs, cms]
qmd: "design comuni   accesso-servizio cms"
~~~

</details>

# Design Comuni — accesso-servizio

La pagina di test `/it/tests/accesso-servizio` è una pagina CMS, non una view Folio dedicata.

## Contratto di risoluzione

- Route: `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`.
- Slug pubblico: `accesso-servizio`.
- Slug CMS: `tests.accesso-servizio`.
- Fixture: `config/local/fixcity/database/content/pages/tests.accesso-servizio.json`.
- Ogni blocco deve dichiarare una view realmente esistente: `BlockData` fallisce esplicitamente se il namespace non è risolvibile.

Il prefisso `tests.` è necessario perché `PageSlugMiddleware` e il componente Folio costruiscono il page slug dal container e dal segmento. Un JSON con solo `accesso-servizio` può produrre una risposta HTTP valida ma senza blocchi.

## Sequenza dei blocchi

`breadcrumb → hero → access-method-card → contacts → search-form → suggestions`.

Il contenuto resta nei dati JSON; le view accettano `data` e rendono soltanto struttura, semantica e comportamento accessibile.

## Verifica CMS

```bash
jq empty config/local/fixcity/database/content/pages/tests.accesso-servizio.json
curl -f http://192.168.1.40:8000/it/tests/accesso-servizio
```

La verifica browser deve inoltre controllare H1, sezioni SPID/CIE, asset SVG, console e overflow sui breakpoint 375, 768 e 1440.


<a id="design-comuni-argomenti-28937f14a2"></a>

## design comuni argomenti

Fonte `design-comuni-argomenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni argomenti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni argomenti"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni Argomenti

## Source Of Truth

La route `http://127.0.0.1:8000/it/tests/argomenti` passa da:

- [laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php)

La composizione CMS resta governata da:

- [laravel/config/local/fixcity/database/content/pages/tests.argomenti.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.argomenti.json)

## Status

`argomenti` e' stata riallineata fino al punto in cui il gate strutturale di `main` risulta `100%` nell'audit coarse.

Questo la rende la prima pagina del batch effettivamente sbloccata per il lavoro visuale CSS/JS.

## CMS Changes Relevant To The Fix

Nel JSON sono stati allineati i blocchi a questa sequenza:

- breadcrumb con wrapper esterno `container#main-container`
- hero `argomenti`
- topics highlight
- topics grid
- feedback `faq-rating`
- contacts `faq`

## Linked Theme Report

- [argomenti-parity-2026-04-02.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/argomenti-parity.md)


<a id="design-comuni-argomento-80c75e579e"></a>

## design comuni argomento

Fonte `design-comuni-argomento.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni argomento"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni argomento"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni Argomento

## Source Of Truth

La route `http://127.0.0.1:8000/it/tests/argomento` passa da:

- [laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php)

Il contenuto CMS e la composizione blocchi arrivano da:

- [laravel/config/local/fixcity/database/content/pages/tests.argomento.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.argomento.json)

## Current Structure From JSON

Blocchi dichiarati:

- `pub_theme::components.blocks.breadcrumb.default`
- `pub_theme::components.blocks.hero.default`
- `pub_theme::components.blocks.cards.grid`
- `pub_theme::components.blocks.links.list`

## Why Parity Is Not Reached

La reference `argomento.html` non e' costruita come semplice `breadcrumb + hero + cards-grid + links-list`.

La reference usa invece una pagina molto piu' articolata con:

- hero wrapper con immagine di sfondo
- card hero sovrapposta
- blocco laterale `gestito da`
- piu' sezioni editoriali sotto la piega

Quindi il mismatch e' prima di tutto di composizione CMS e non di styling.

## Linked Theme Report

- [laravel/Themes/Sixteen/docs/design-comuni/argomento-parity.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/argomento-parity.md)


<a id="design-comuni-batch-parity-4413634b89"></a>

## design comuni batch parity

Fonte `design-comuni-batch-parity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni batch parity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni batch parity"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni Batch Parity

## Scopo

Documento di coordinamento Cms per l'audit batch delle pagine Design Comuni servite da `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php` e dai JSON `config/local/fixcity/database/content/pages/tests.<slug>.json`.

Il report dettagliato vive nel tema, perche' e' il tema il punto dove convergono parity HTML del body, screenshot e successivi fix CSS/JS.

## Report attivo

- [../../../Themes/Sixteen/docs/design-comuni/batch-body-parity.md](../../../Themes/Sixteen/docs/design-comuni/batch-body-parity.md)
- [../../../Themes/Sixteen/docs/design-comuni/batch-body-parity](../../../Themes/Sixteen/docs/design-comuni/batch-body-parity)

## Script correlato

- [../../../bashscripts/design-comuni/batch-body-parity.sh](../../../bashscripts/design-comuni/batch-body-parity.sh)
- [../../../bashscripts/docs/design-comuni-batch-body-parity.md](../../../bashscripts/docs/design-comuni-batch-body-parity.md)

## Regola operativa

- Se una pagina risulta `READY_FOR_CSS_JS`, il lavoro successivo va nel tema Sixteen.
- Se una pagina risulta `HTML_DELTA`, prima va riallineata la struttura o il JSON Cms.
- Se una pagina risulta `LOCAL_500`, la priorita' e' sbloccare il rendering locale prima di parlare di parity visiva.


<a id="design-comuni-faq-ebd24d545b"></a>

## design comuni faq

Fonte `design-comuni-faq.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni faq"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni faq"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni - Domande Frequenti (FAQ)

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Panoramica

Implementazione della pagina FAQ del progetto Design Comuni Italia nel modulo Cms.

- **Pagina**: `/it/tests/domande-frequenti`
- **JSON Content**: `config/local/fixcity/database/content/pages/tests.domande-frequenti.json`
- **Componenti**: Accordion, Hero, Breadcrumb, Search
- **Stato**: ✅ 90% Completato

## Architettura

### Content Blocks

La pagina FAQ utilizza i seguenti content blocks definiti nel JSON:

```json
{
  "content_blocks": {
    "it": [
      { "type": "breadcrumb", "data": {...} },
      { "type": "hero", "data": {...} },
      { "type": "search", "data": {...} },
      { "type": "accordion", "data": {...} },
      { "type": "link-list", "data": {...} }
    ]
  }
}
```

### Rendering Pipeline

```
JSON Content
    ↓
Cms Page Component (Page.php)
    ↓
<x-page side="content" :slug="$pageSlug" :data="$data" />
    ↓
Universal Blocks Renderer
    ↓
<x-blocks.breadcrumb />
<x-blocks.hero />
<x-blocks.search />
<x-blocks.accordion />
<x-blocks.link-list />
```

## Componenti Utilizzati

### 1. Accordion Block

**File Tema**: `Themes/Sixteen/resources/views/components/blocks/accordion/default.blade.php`

**Struttura**:
- Lista piatta di FAQ (no titoli sezione)
- Button con `button-wrapper` e `icon-wrapper`
- Icona toggle SVG per espandere/collassare
- Classi Bootstrap Italia replicate con Tailwind @apply

**JSON Data**:
```json
{
  "type": "accordion",
  "data": {
    "items": [
      {
        "question": "Come posso pagare una multa?",
        "answer": "Lorem Ipsum..."
      }
    ]
  }
}
```

### 2. Hero Block

**File Tema**: `Themes/Sixteen/resources/views/components/blocks/hero/default.blade.php`

**Struttura FAQ**:
- Sfondo bianco (`bg-white`)
- Titolo nero (`text-black`)
- Wrapper `cmp-hero`
- Padding specifico: `pt-0 ps-0 pb-4 pb-lg-60`

### 3. Breadcrumb Block

**File Tema**: `Themes/Sixteen/resources/views/components/blocks/breadcrumb/default.blade.php`

**Struttura**:
- Wrapper `cmp-breadcrumbs` con `role="navigation"`
- Separator `/` tra items
- Layout centrato: `col-12 col-lg-10`

### 4. Search Block

**File Tema**: `Themes/Sixteen/resources/views/components/blocks/search/input.blade.php`

**Struttura**:
- Wrapper `autocomplete-wrapper`
- Input con classe `autocomplete`
- Icona search posizionata assolutamente
- Button in `input-group-append`

## CSS Implementation

**File**: `Themes/Sixteen/resources/css/components/design-comuni.css`

### Componenti FAQ Styles

```css
/* Breadcrumb */
.cmp-breadcrumbs { @apply py-4; }
.cmp-breadcrumbs .separator { @apply mx-2 text-gray-400; }

/* Hero */
.cmp-hero { @apply py-8; }
.cmp-hero h1 { @apply text-black text-4xl lg:text-5xl font-bold; }

/* Search */
.cmp-input-search .autocomplete { @apply flex-1 px-4 py-2 border...; }

/* Accordion */
.cmp-accordion.faq .button-wrapper { @apply flex items-center...; }
.cmp-accordion.faq .icon-wrapper { @apply flex items-center...; }
```

## Build e Deploy

```bash
cd laravel/Themes/Sixteen
npm run build    # Compila CSS/JS
# public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente copia (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)
```

## Testing

### URL Testing
- **Locale**: http://127.0.0.1:8000/it/tests/domande-frequenti
- **Reference**: https://italia.github.io/design-comuni-pagine-statiche/sito/domande-frequenti.html

### Screenshot Analysis
Script automatizzato: `bashscripts/design-comuni/capture-faq-screenshots.js`

Output: `Themes/Sixteen/docs/design-comuni/screenshots/`

## Match Percentage

| Componente | HTML | CSS | JS | Totale |
|-----------|------|-----|----|--------|
| Breadcrumb | 100% | 100% | N/A | ✅ 100% |
| Hero | 100% | 95% | N/A | ✅ 98% |
| Search | 100% | 90% | 0% | ⏳ 65% |
| Accordion | 95% | 90% | 0% | ⏳ 62% |
| **Totale** | **98%** | **94%** | **0%** | **✅ 85%** |

## Documentazione Correlata

### Tema Sixteen
- [Analisi HTML](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_HTML_ANALYSIS.md)
- [Implementazione](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_IMPLEMENTAZIONE.md)
- [Analisi Visiva](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_ANALISI_VISIVA.md)
- [Report Finale](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_REPORT_FINALE.md)
- [Index Design Comuni](../../../Themes/Sixteen/docs/design-comuni/00-index.md)

### Scripts
- [Screenshot Script](../../../bashscripts/design-comuni/capture-faq-screenshots.js)
- [Documentazione Script](../../../bashscripts/docs/DESIGN_COMUNI_SCREENSHOT_SCRIPT.md)

### Moduli Correlati
- [UI Module - Blocks System](../../../../UI/docs/wiki/reference/raccolta-funzionalita.md#blocks-system-5d55128280)
- [UI Module - Design System](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-b.md#design-system-151d98ce1e)

## Prossimi Passi

1. ⏳ Implementare Alpine.js per accordion toggle
2. ⏳ Test responsive (mobile, tablet)
3. ⏳ Test accessibilità WCAG 2.1 AA
4. ⏳ Decisione su header globale

## Note Tecniche

### Alpine.js (Da Implementare)

Attualmente l'accordion utilizza `data-bs-toggle="collapse"` (Bootstrap JS).

**Migrazione pianificata**:
```html
<div x-data="{ expanded: false }">
  <button @click="expanded = !expanded">
    <svg :class="{ 'rotate-180': expanded }"></svg>
  </button>
  <div x-show="expanded" x-collapse>
    Content...
  </div>
</div>
```

### Icone SVG

Sprite SVG disponibile in:
`public_html/themes/Sixteen/design-comuni/assets/bootstrap-italia/dist/svg/sprites.svg`

Icone utilizzate:
- `#it-expand` - Icona toggle accordion
- `#it-search` - Icona search input

---

**Ultimo Aggiornamento**: 2026-04-03
**Stato**: ✅ 90% Completato
**Responsabile**: AI Agent Team

## Verifica corrente 2026-04-03

Verifica rilanciata sui render attuali:
- [Theme parity report](../../../Themes/Sixteen/docs/design-comuni/domande-frequenti-parity.md)
- [Structure diff](../../../Themes/Sixteen/docs/pages/domande-frequenti/STRUCTURE-DIFF.md)

Esito aggiornato:
- il precedente stato `90% completato` non e piu affidabile come baseline operativa
- il confronto automatico corrente misura `57%` di parity strutturale
- il JSON `tests.domande-frequenti.json` e corretto come sorgente contenuti, ma la resa finale del body locale diverge ancora dal riferimento nella shell utile

Implicazione pratica:
- per questa pagina non e ancora corretto parlare di parity ottenibile con soli CSS/JS
- prima serve riallineare struttura e wrapper effettivamente renderizzati dal tema


<a id="design-comuni-homepage-2a31d35a15"></a>

## design comuni homepage

Fonte `design-comuni-homepage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "design comuni homepage"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni Homepage Parity

**Last verified**: 2026-04-03
**Module**: Cms
**Theme**: Sixteen
**Scope**: coordination between Cms-driven page structure and theme-level visual parity work

## Runtime ownership

La homepage di test ` /it/tests/homepage ` e' orchestrata da due livelli distinti:

### Cms / content layer
- `config/local/fixcity/database/content/pages/tests.homepage.json`
- struttura contenuti, blocchi, ordine delle sezioni
- contratto dati per la pagina di test

### Theme / presentation layer
- `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`
- `Themes/Sixteen/resources/css/app.css`
- `Themes/Sixteen/resources/js/app.js`
- resa visuale finale, spacing, tipografia, component rhythm e normalizzazioni runtime

## Current status

- Il confronto del `body` senza script e' oltre la soglia del 90%.
- Le differenze residue piu' importanti sono visive, non di struttura CMS.
- Per questo pass il Cms non e' il punto principale di intervento: il lavoro attivo resta nel tema Sixteen.

## Active references in theme docs

- [../../../Themes/Sixteen/docs/design-comuni/00-index.md](../../../Themes/Sixteen/docs/design-comuni/00-index.md)
- [../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff.md](../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff.md)
- [../../../Themes/Sixteen/docs/design-comuni/work-plan.md](../../../Themes/Sixteen/docs/design-comuni/work-plan.md)
- [../../../Themes/Sixteen/docs/design-comuni/bmad-gsd-status.md](../../../Themes/Sixteen/docs/design-comuni/bmad-gsd-status.md)
- [../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md](../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md)

## Cms-side guidance

- Se la struttura HTML del `body` dovesse scendere sotto la soglia di parity, verificare prima il JSON della pagina di test.
- Se le differenze sono solo visive, non toccare Blade o JSON: lavorare nel tema.
- Ogni modifica alla composizione della homepage deve essere documentata sia qui sia nei docs del tema.

## Related docs

- [00-index.md](../../00-index.md) - Indice del modulo Cms
- [architecture/homepage-structure.md](raccolta-architettura.md#homepage-structure-7686686dd9) - Architettura runtime aggiornata
- [PAGE_COMPONENT_ARCHITECTURE.md](raccolta-interfaccia-parte-c.md#page-component-architecture-85c0501bba) - Architettura generale dei componenti pagina


<a id="design-comuni-index-9313031e37"></a>

## design comuni index

Fonte `design-comuni-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni index"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni - Cms Module Documentation Index

## Panoramica

Documentazione del modulo Cms per il progetto Design Comuni Italia.

- **Modulo**: Cms
- **Responsabilità**: Rendering pagine, content blocks, JSON management
- **Data**: 2026-04-03

## 📚 Documenti Design Comuni

### Pagine Analizzate

| Documento | File | Descrizione |
|-----------|------|-------------|
| **Homepage** | [design-comuni-homepage.md](raccolta-interfaccia-parte-a.md#design-comuni-homepage-2a31d35a15) | Analisi homepage |
| **FAQ** | [design-comuni-faq.md](raccolta-interfaccia-parte-a.md#design-comuni-faq-ebd24d545b) | Pagina domande frequenti |
| **Argomenti** | [design-comuni-argomenti.md](raccolta-interfaccia-parte-a.md#design-comuni-argomenti-28937f14a2) | Pagina argomenti |
| **Argomento** | [design-comuni-argomento.md](raccolta-interfaccia-parte-a.md#design-comuni-argomento-80c75e579e) | Dettaglio argomento |
| **Risultati Ricerca** | [design-comuni-risultati-ricerca.md](raccolta-interfaccia-parte-a.md#design-comuni-risultati-ricerca-23d9c3bfaa) | Pagina risultati ricerca |
| **Segnalazioni Elenco** | [design-comuni-ticket-list.md](./design-comuni-ticket-list.md) | Pagina segnalazioni elenco |
| **Services Implementation** | [design-comuni-services-implementation.md](raccolta-interfaccia-parte-a.md#design-comuni-services-implementation-606aed2ece) | Implementazione servizi |
| **Page Census** | [design-comuni-page-census.md](raccolta-interfaccia-parte-a.md#design-comuni-page-census-ac7cd8e22e) | Censimento pagine |

### Audit e Parity

| Documento | File | Descrizione |
|-----------|------|-------------|
| **Batch Audit** | [design-comuni-batch-audit.md](raccolta-verifiche.md#design-comuni-batch-audit-593d1dcbcf) | Audit batch pagine |
| **Batch Parity** | [design-comuni-batch-parity.md](raccolta-interfaccia-parte-a.md#design-comuni-batch-parity-4413634b89) | Verifica parity |

## 🔗 Link Bidirezionali - Tema Sixteen

### Documenti Tema Sixteen

| Documento | File | Descrizione |
|-----------|------|-------------|
| **All Pages Analysis** | [ALL_PAGES_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/ALL_PAGES_ANALYSIS.md) | Analisi 54 pagine |
| **Progress Report** | [PROGRESS_REPORT.md](../../../Themes/Sixteen/docs/design-comuni/PROGRESS_REPORT.md) | Report progresso |
| **Fail Pages Analysis** | [FAIL_PAGES_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/FAIL_PAGES_ANALYSIS.md) | Analisi pagine fail |
| **Argomenti Analisi** | [ARGOMENTI_ANALISI.md](../../../Themes/Sixteen/docs/design-comuni/ARGOMENTI_ANALISI.md) | Analisi argomenti |
| **Argomenti Report** | [ARGOMENTI_REPORT_AGGIORNATO.md](../../../Themes/Sixteen/docs/design-comuni/ARGOMENTI_REPORT_AGGIORNATO.md) | Report argomenti |
| **Risultati Ricerca** | [RISULTATI_RICERCA_ANALISI.md](../../../Themes/Sixteen/docs/design-comuni/RISULTATI_RICERCA_ANALISI.md) | Analisi ricerca |
| **FAQ HTML Analysis** | [DOMANDE_FREQUENTI_HTML_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_HTML_ANALYSIS.md) | Analisi HTML FAQ |
| **FAQ Implementazione** | [DOMANDE_FREQUENTI_IMPLEMENTAZIONE.md](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_IMPLEMENTAZIONE.md) | Implementazione FAQ |
| **Master Index** | [MASTER_INDEX.md](../../../../docs/design-comuni/MASTER_INDEX.md) | Index globale |

### Screenshots Tema Sixteen

| Directory | Descrizione |
|-----------|-------------|
| [screenshots/](../../../Themes/Sixteen/docs/design-comuni/screenshots) | Screenshots FAQ (150+ files) |
| [screenshots/argomenti/](../../Themes/Sixteen/docs/design-comuni/screenshots/argomenti/) | Screenshots argomenti |
| [screenshots/risultati-ricerca/](../../Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca/) | Screenshots ricerca |
| [screenshots/all-pages/](../../Themes/Sixteen/docs/design-comuni/screenshots/all-pages/) | Screenshots 54 pagine |

## 🔗 Link Bidirezionali - Modulo UI

| Documento | File | Descrizione |
|-----------|------|-------------|
| **FAQ Components** | [design-comuni-faq-components.md](../UI/docs/design-comuni-faq-components.md) | Componenti UI FAQ |

## 🔗 Link Bidirezionali - Scripts

| Script | File | Descrizione |
|--------|------|-------------|
| **Capture All Pages** | [capture-all-pages.js](../../../bashscripts/design-comuni/capture-all-pages.js) | Analisi 54 pagine |
| **Create Missing JSON** | [create-missing-json-simple.js](../../../bashscripts/design-comuni/create-missing-json-simple.js) | Crea JSON |
| **Fix Fail Pages** | [fix-fail-pages-json.js](../../../bashscripts/design-comuni/fix-fail-pages-json.js) | Fix pagine fail |
| **Verify Fixed** | [verify-fixed-pages.js](../../../bashscripts/design-comuni/verify-fixed-pages.js) | Verifica fix |
| **Analyze Fail** | [analyze-fail-pages.js](../../../bashscripts/design-comuni/analyze-fail-pages.js) | Analisi fail |
| **Capture FAQ** | [capture-faq-screenshots.js](../../../bashscripts/design-comuni/capture-faq-screenshots.js) | Screenshots FAQ |
| **Capture Ricerca** | [capture-risultati-ricerca.js](../../../bashscripts/design-comuni/capture-risultati-ricerca.js) | Screenshots ricerca |
| **Capture Argomenti** | [capture-argomenti.js](../../../bashscripts/design-comuni/capture-argomenti.js) | Screenshots argomenti |

## 📊 Stato Globale

| Metrica | Valore |
|---------|--------|
| ✅ OK (≥70%) | 34 (63.0%) |
| ⚠️ Warning (50-69%) | 16 (29.6%) |
| ❌ Fail (<50%) | 4 (7.4%) |
| **Totale** | **54** |

## 🎯 Prossimi Passi

1. Portare 16 Warning a OK (CSS/JS refinements)
2. Fix 4 Fail restanti (struttura specifica)
3. Migliorare 34 OK a 90%+ (testing visivo)

---

**Data**: 2026-04-03
**Stato**: ✅ 63.0% OK
**Modulo**: Cms - Content Management System


<a id="design-comuni-page-census-ac7cd8e22e"></a>

## design comuni page census

Fonte `design-comuni-page-census.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni page census"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni page census"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni Page Census For CMS Blocks

## Purpose
This document translates the official Design Comuni static-page catalog into CMS-oriented implementation work.

Primary source:
- <https://italia.github.io/design-comuni-pagine-statiche/>

## Implementation Rule
For each source page:
- route: `/it/tests/<slug>`
- page JSON: `config/local/fixcity/database/content/pages/tests.<slug>.json`
- renderer: `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`
- content source of truth: `content_blocks.it[]`

## Current Universal Block Families
These block families should be preferred over page-specific templates.

### Structural
- `header.*`
- `footer.*`
- `navigation.*`
- `breadcrumb.*`

### Listing
- `listing.page-header`
- `listing.featured-cards`
- `listing.search-results`
- `listing.pagination`
- `listing.category-grid`
- `listing.mixed-grid`

### Detail
- `detail.page-header`
- `detail.meta`
- `detail.content`
- `detail.related-items`

### Feedback / support
- `feedback.survey`
- `search.support-links`
- `contact.support-grid`

### Flow
- `flow.stepper`
- `flow.form-section`
- `flow.summary`
- `flow.confirmation`

## Full Page Census
- `homepage`
- `domande-frequenti`
- `risultati-ricerca`
- `argomenti`
- `argomento`
- `lista-risorse`
- `lista-categorie`
- `lista-risorse-categorie`
- `mappa-sito`
- `amministrazione`
- `documenti-dati`
- `novita`
- `novita-dettaglio`
- `servizi`
- `servizi-categoria`
- `servizio-dettaglio`
- `eventi`
- `evento-dettaglio`
- `appuntamento-01-ufficio`
- `appuntamento-01-ufficio-luogo`
- `appuntamento-02-data-orario`
- `appuntamento-03-dettagli`
- `appuntamento-04-richiedente`
- `appuntamento-04-richiedente-autenticato`
- `appuntamento-05-riepilogo`
- `appuntamento-06-conferma`
- `assistenza-01-dati`
- `assistenza-02-conferma`
- `segnalazione-dettaglio`
- `segnalazione-01-privacy`
- `segnalazione-02-dati`
- `segnalazione-03-riepilogo`
- `segnalazione-04-conferma`
- `segnalazione-area-personale`
- `ticket-list`

## BMAD-Oriented Next Step
Use each converted page as evidence for refining the reusable taxonomy instead of treating conversion as a one-off page port.

## Cross References
- [Theme Census](../../../Themes/Sixteen/docs/design-comuni-page-census.md)
- [CMS README](../../README.md)
- [Content Blocks System](raccolta-funzionalita-parte-a.md#content-blocks-system-402f18952b)


<a id="design-comuni-risultati-ricerca-23d9c3bfaa"></a>

## design comuni risultati ricerca

Fonte `design-comuni-risultati-ricerca.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni risultati ricerca"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni risultati ricerca"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni - Risultati Ricerca

## Scope

Pagina locale: `http://127.0.0.1:8000/it/tests/risultati-ricerca`
JSON CMS: [tests.risultati-ricerca.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.risultati-ricerca.json)

## Stato corrente verificato

La shell top-level del `body` e coerente con il riferimento, ma dentro `main` restano differenze strutturali rilevanti.

Differenze confermate:
- manca `h1.visually-hidden#search-container`
- il breadcrumb non e ancora incapsulato nel `div#main-container.container` del riferimento
- i blocchi finali `bg-primary`, `bg-grey-card.shadow-contacts` e `it-example-modal` non risultano nella shell locale

## Documentazione canonica nel tema

- [risultati-ricerca-parity-2026-04-03.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/risultati-ricerca-parity.md)
- [analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/analysis.md)
- [reference-risultati-ricerca.png](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/reference-risultati-ricerca.png)
- [local-risultati-ricerca.png](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/local-risultati-ricerca.png)

## Nota operativa

Per `risultati-ricerca` il gate strutturale non e ancora sufficiente per considerare corretto un pass esclusivamente CSS/JS.


<a id="design-comuni-segnalazioni-elenco-d43ff022c8"></a>

## design comuni segnalazioni elenco

Fonte `design-comuni-segnalazioni-elenco.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni segnalazioni elenco"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni segnalazioni elenco"
issues: []
discussions: []
status: draft
~~~

</details>

# Design Comuni - Segnalazioni Elenco

## Panoramica

Analisi e implementazione della pagina elenco segnalazioni del progetto Design Comuni Italia.

- **Reference**: https://italia.github.io/design-comuni-pagine-statiche/sito/ticket-list.html
- **Local**: http://127.0.0.1:8000/it/tests/ticket-list
- **Data**: 2026-04-03

## 📊 Stato

| Metrica | Inizio | Attuale | Miglioramento |
|---------|--------|---------|---------------|
| Match % | 38.4% | **95.7%** | **+57.3%** |

## 🔧 Fix Applicati

### 1. JSON Content Aggiornato
- ✅ Aggiunto blocco `heading` con titolo e subtitle
- ✅ Aggiunto blocco `sidebar-filters` con 9 categorie
- ✅ Aggiunto blocco `tabs-map-list` con mappa, CTA e items
- ✅ Aggiunti campi `description`, `images`, `edit_url` per ogni item
- ✅ Aggiunto blocco `rating` con struttura multi-step

### 2. Blade Templates Creati
- ✅ `heading/default.blade.php` - Titolo pagina con subtitle
- ✅ `filters/sidebar.blade.php` - Filtri laterali per categoria
- ✅ `tabs/map-list.blade.php` - Tabs Mappa/Elenco con cards, modals, rating

### 3. Immagini Copiate
- ✅ `map-placeholder.svg` - Mappa principale
- ✅ `map-pin.svg` - Pin di geolocalizzazione
- ✅ `image-disservizio.png` - Immagini segnalazioni
- ✅ `modal-disservizio-placeholder.png` - Placeholder modale

## 📚 Link Bidirezionali

### Tema Sixteen
- [Analisi HTML](../../../Themes/Sixteen/docs/design-comuni/SEGNALAZIONI_ELENCO_ANALISI.md)
- [Report](../../../Themes/Sixteen/docs/design-comuni/SEGNALAZIONI_ELENCO_REPORT.md)
- [Progress Report](../../../Themes/Sixteen/docs/design-comuni/PROGRESS_REPORT.md)
- [All Pages Analysis](../../../Themes/Sixteen/docs/design-comuni/ALL_PAGES_ANALYSIS.md)

### Master Index
- [docs/design-comuni/MASTER_INDEX.md](../../../../docs/design-comuni/MASTER_INDEX.md)

### Scripts
- [analyze-ticket-list.js](../../../bashscripts/design-comuni/analyze-ticket-list.js)

---

**Data**: 2026-04-03
**Stato**: ⚠️ 52.7% (migliorato da 38.4%)
**Prossimo**: Implementare tabs navigation, map placeholder


<a id="design-comuni-services-implementation-606aed2ece"></a>

## design comuni services implementation

Fonte `design-comuni-services-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni services implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni services implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# 🏛️ Design Comuni - Services Implementation Guide

**Module:** Cms
**Related:** Theme Sixteen, Design Comuni Italia

---

## 📋 Overview

Questa guida descrive come implementare la gestione dei servizi comunali secondo il modello Design Comuni Italia nel modulo Cms di FixCity.

---

## 🎯 Obiettivi

1. **Conformità AGID** - Rispettare standard Design Comuni
2. **Scheda Servizio Completa** - Tutte le sezioni richieste
3. **Accessibilità** - WCAG 2.1 Level AA
4. **Integrazione SPID/CIE** - Autenticazione digitale
5. **Gestione Documentale** - Allegati e link utili

---

## 🗄️ Database Schema

### Services Table Extension

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Informazioni base Design Comuni
            $table->text('target_audience')->nullable()->comment('A chi si rivolge');
            $table->text('how_to')->nullable()->comment('Come fare');
            $table->text('requirements')->nullable()->comment('Cosa serve');

            // Costi
            $table->decimal('cost', 10, 2)->nullable()->comment('Costo del servizio');
            $table->text('cost_description')->nullable()->comment('Descrizione costi');

            // Tempi e scadenze
            $table->text('timing')->nullable()->comment('Tempi e scadenze');
            $table->integer('processing_days')->nullable()->comment('Giorni lavorazione');

            // Accesso online
            $table->boolean('has_online_access')->default(false);
            $table->boolean('spid_required')->default(false);
            $table->boolean('cie_required')->default(false);
            $table->string('online_url')->nullable();

            // Stato e visibilità
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->string('slug')->unique();

            // Indici
            $table->index('status');
            $table->index('published_at');
            $table->fulltext(['title', 'description']);
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'target_audience', 'how_to', 'requirements',
                'cost', 'cost_description', 'timing', 'processing_days',
                'has_online_access', 'spid_required', 'cie_required', 'online_url',
                'status', 'published_at', 'metadata', 'slug'
            ]);
        });
    }
};
```

### Related Tables

```php
<?php

// Service Contacts
Schema::create('service_contacts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('office')->comment('Ufficio di riferimento');
    $table->string('phone', 50)->nullable();
    $table->string('email')->nullable();
    $table->text('address')->nullable();
    $table->json('opening_hours')->nullable();
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});

// Service Documents
Schema::create('service_documents', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('file_path', 500);
    $table->string('file_name');
    $table->string('file_size', 20);
    $table->string('mime_type', 100);
    $table->integer('downloads')->default(0);
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});

// Service Links
Schema::create('service_links', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->string('url', 500);
    $table->text('description')->nullable();
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});

// Service Categories (se non esiste già)
Schema::create('service_categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('icon', 50)->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

---

## 💻 Models Implementation

### Service Model

```php
<?php

declare(strict_types=1);

namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * Service model conforming to Design Comuni Italia standards.
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string|null $target_audience
 * @property string|null $how_to
 * @property string|null $requirements
 * @property float|null $cost
 * @property string|null $cost_description
 * @property string|null $timing
 * @property int|null $processing_days
 * @property bool $has_online_access
 * @property bool $spid_required
 * @property bool $cie_required
 * @property string|null $online_url
 * @property string $status
 * @property \Carbon\Carbon|null $published_at
 */
class Service extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'target_audience',
        'how_to',
        'requirements',
        'cost',
        'cost_description',
        'timing',
        'processing_days',
        'has_online_access',
        'spid_required',
        'cie_required',
        'online_url',
        'status',
        'published_at',
        'metadata',
        'slug',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'processing_days' => 'integer',
        'has_online_access' => 'boolean',
        'spid_required' => 'boolean',
        'cie_required' => 'boolean',
        'published_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Get slug options.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Category relationship.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    /**
     * Contacts relationship.
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(ServiceContact::class)->orderBy('sort_order');
    }

    /**
     * Documents relationship.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ServiceDocument::class)->orderBy('sort_order');
    }

    /**
     * Links relationship.
     */
    public function links(): HasMany
    {
        return $this->hasMany(ServiceLink::class)->orderBy('sort_order');
    }

    /**
     * Scope for published services.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope for services by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Check if service is free.
     */
    public function isFree(): bool
    {
        return $this->cost === null || $this->cost == 0;
    }

    /**
     * Check if service requires authentication.
     */
    public function requiresAuth(): bool
    {
        return $this->spid_required || $this->cie_required;
    }

    /**
     * Get formatted cost.
     */
    public function getFormattedCostAttribute(): string
    {
        if ($this->isFree()) {
            return 'Gratuito';
        }

        return '€ ' . number_format($this->cost, 2, ',', '.');
    }

    /**
     * Get processing time description.
     */
    public function getProcessingTimeAttribute(): string
    {
        if (!$this->processing_days) {
            return 'Non specificato';
        }

        if ($this->processing_days === 1) {
            return '1 giorno lavorativo';
        }

        return $this->processing_days . ' giorni lavorativi';
    }

    /**
     * Get icon based on category.
     */
    public function getIconAttribute(): string
    {
        return $this->category->icon ?? 'it-pa';
    }

    /**
     * Check if service is complete (all required fields filled).
     */
    public function isComplete(): bool
    {
        return !empty($this->title) &&
               !empty($this->description) &&
               !empty($this->target_audience) &&
               !empty($this->how_to) &&
               !empty($this->requirements) &&
               $this->contacts()->exists();
    }

    /**
     * Get completion percentage.
     */
    public function getCompletionPercentage(): int
    {
        $fields = [
            'title',
            'description',
            'target_audience',
            'how_to',
            'requirements',
            'timing',
            'cost_description',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }

        if ($this->contacts()->exists()) {
            $filled++;
        }

        $total = count($fields) + 1; // +1 for contacts

        return (int) (($filled / $total) * 100);
    }
}
```

### ServiceContact Model

```php
<?php

declare(strict_types=1);

namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceContact extends Model
{
    protected $fillable = [
        'service_id',
        'office',
        'phone',
        'email',
        'address',
        'opening_hours',
        'sort_order',
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'sort_order' => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get formatted opening hours.
     */
    public function getFormattedOpeningHoursAttribute(): string
    {
        if (!$this->opening_hours) {
            return 'Non specificato';
        }

        $formatted = [];
        foreach ($this->opening_hours as $day => $hours) {
            if ($hours) {
                $formatted[] = ucfirst($day) . ': ' . $hours;
            }
        }

        return implode('<br>', $formatted);
    }
}
```

---

## 🎨 Filament Resource

```php
<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Modules\Cms\Models\Service;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ServiceResource extends XotBaseResource
{
    protected static ?string $model = Service::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-briefcase';

    protected static string | \UnitEnum | null $navigationGroup = 'Servizi';

    public static function getFormSchema(): array
    {
        return [
            Forms\Components\Tabs::make('Service')
                ->tabs([
                    // Tab 1: Informazioni Base
                    Forms\Components\Tabs\Tab::make('Informazioni Base')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Titolo')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) =>
                                    $set('slug', \Str::slug($state))
                                ),

                            Forms\Components\TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),

                            Forms\Components\Select::make('category_id')
                                ->label('Categoria')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Forms\Components\RichEditor::make('description')
                                ->label('Descrizione')
                                ->required()
                                ->columnSpanFull(),

                            Forms\Components\Select::make('status')
                                ->label('Stato')
                                ->options([
                                    'draft' => 'Bozza',
                                    'published' => 'Pubblicato',
                                    'archived' => 'Archiviato',
                                ])
                                ->default('draft')
                                ->required(),

                            Forms\Components\DateTimePicker::make('published_at')
                                ->label('Data Pubblicazione')
                                ->default(now()),
                        ]),

                    // Tab 2: Dettagli Servizio
                    Forms\Components\Tabs\Tab::make('Dettagli')
                        ->schema([
                            Forms\Components\RichEditor::make('target_audience')
                                ->label('A chi si rivolge')
                                ->hint('Descrivi i destinatari del servizio')
                                ->columnSpanFull(),

                            Forms\Components\RichEditor::make('how_to')
                                ->label('Come fare')
                                ->hint('Spiega la procedura per accedere al servizio')
                                ->columnSpanFull(),

                            Forms\Components\RichEditor::make('requirements')
                                ->label('Cosa serve')
                                ->hint('Elenca documenti e requisiti necessari')
                                ->columnSpanFull(),

                            Forms\Components\RichEditor::make('timing')
                                ->label('Tempi e scadenze')
                                ->hint('Indica i tempi di erogazione e eventuali scadenze')
                                ->columnSpanFull(),

                            Forms\Components\TextInput::make('processing_days')
                                ->label('Giorni lavorativi')
                                ->numeric()
                                ->suffix('giorni'),
                        ]),

                    // Tab 3: Costi
                    Forms\Components\Tabs\Tab::make('Costi')
                        ->schema([
                            Forms\Components\TextInput::make('cost')
                                ->label('Costo')
                                ->numeric()
                                ->prefix('€')
                                ->step(0.01)
                                ->hint('Lascia vuoto se gratuito'),

                            Forms\Components\RichEditor::make('cost_description')
                                ->label('Descrizione costi')
                                ->hint('Dettagli su costi, modalità di pagamento, ecc.')
                                ->columnSpanFull(),
                        ]),

                    // Tab 4: Accesso Online
                    Forms\Components\Tabs\Tab::make('Accesso Online')
                        ->schema([
                            Forms\Components\Toggle::make('has_online_access')
                                ->label('Servizio accessibile online')
                                ->live(),

                            Forms\Components\TextInput::make('online_url')
                                ->label('URL servizio online')
                                ->url()
                                ->visible(fn (Forms\Get $get) => $get('has_online_access')),

                            Forms\Components\Toggle::make('spid_required')
                                ->label('Richiede SPID')
                                ->visible(fn (Forms\Get $get) => $get('has_online_access')),

                            Forms\Components\Toggle::make('cie_required')
                                ->label('Richiede CIE')
                                ->visible(fn (Forms\Get $get) => $get('has_online_access')),
                        ]),

                    // Tab 5: Contatti
                    Forms\Components\Tabs\Tab::make('Contatti')
                        ->schema([
                            Forms\Components\Repeater::make('contacts')
                                ->relationship()
                                ->schema([
                                    Forms\Components\TextInput::make('office')
                                        ->label('Ufficio')
                                        ->required(),

                                    Forms\Components\TextInput::make('phone')
                                        ->label('Telefono')
                                        ->tel(),

                                    Forms\Components\TextInput::make('email')
                                        ->label('Email')
                                        ->email(),

                                    Forms\Components\Textarea::make('address')
                                        ->label('Indirizzo')
                                        ->rows(2),

                                    Forms\Components\KeyValue::make('opening_hours')
                                        ->label('Orari di apertura')
                                        ->keyLabel('Giorno')
                                        ->valueLabel('Orario'),
                                ])
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['office'] ?? null)
                                ->columnSpanFull(),
                        ]),

                    // Tab 6: Documenti e Link
                    Forms\Components\Tabs\Tab::make('Documenti e Link')
                        ->schema([
                            Forms\Components\Repeater::make('documents')
                                ->relationship()
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Titolo')
                                        ->required(),

                                    Forms\Components\FileUpload::make('file_path')
                                        ->label('File')
                                        ->directory('service-documents')
                                        ->acceptedFileTypes(['application/pdf', 'application/msword'])
                                        ->maxSize(10240),

                                    Forms\Components\Textarea::make('description')
                                        ->label('Descrizione')
                                        ->rows(2),
                                ])
                                ->collapsible()
                                ->columnSpanFull(),

                            Forms\Components\Repeater::make('links')
                                ->relationship()
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Titolo')
                                        ->required(),

                                    Forms\Components\TextInput::make('url')
                                        ->label('URL')
                                        ->url()
                                        ->required(),

                                    Forms\Components\Textarea::make('description')
                                        ->label('Descrizione')
                                        ->rows(2),
                                ])
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),
                ]),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('title')
                ->label('Titolo')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('category.name')
                ->label('Categoria')
                ->badge()
                ->sortable(),

            Tables\Columns\IconColumn::make('has_online_access')
                ->label('Online')
                ->boolean(),

            Tables\Columns\TextColumn::make('cost')
                ->label('Costo')
                ->money('EUR')
                ->sortable()
                ->placeholder('Gratuito'),

            Tables\Columns\BadgeColumn::make('status')
                ->label('Stato')
                ->colors([
                    'warning' => 'draft',
                    'success' => 'published',
                    'danger' => 'archived',
                ])
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'draft' => 'Bozza',
                    'published' => 'Pubblicato',
                    'archived' => 'Archiviato',
                }),

            Tables\Columns\TextColumn::make('published_at')
                ->label('Pubblicato')
                ->dateTime()
                ->sortable(),
        ];
    }

    public static function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->label('Visualizza')
                ->icon('heroicon-o-eye')
                ->url(fn (Service $record): string => route('servizi.show', $record))
                ->openUrlInNewTab(),

            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ];
    }

    public static function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),

                Tables\Actions\BulkAction::make('publish')
                    ->label('Pubblica')
                    ->icon('heroicon-o-check-circle')
                    ->action(fn (Collection $records) =>
                        $records->each->update(['status' => 'published', 'published_at' => now()])
                    )
                    ->deselectRecordsAfterCompletion(),

                Tables\Actions\BulkAction::make('archive')
                    ->label('Archivia')
                    ->icon('heroicon-o-archive-box')
                    ->action(fn (Collection $records) =>
                        $records->each->update(['status' => 'archived'])
                    )
                    ->deselectRecordsAfterCompletion(),
            ]),
        ];
    }
}
```

---

## 🧪 Testing

```php
<?php

namespace Modules\Cms\Tests\Feature;

use Tests\TestCase;
use Modules\Cms\Models\Service;
use Modules\Cms\Models\ServiceCategory;

class ServiceTest extends TestCase
{
    /** @test */
    public function it_can_create_a_service()
    {
        $category = ServiceCategory::factory()->create();

        $service = Service::create([
            'title' => 'Carta d\'Identità',
            'description' => 'Rilascio carta d\'identità elettronica',
            'category_id' => $category->id,
            'target_audience' => 'Tutti i cittadini residenti',
            'how_to' => 'Prenota un appuntamento online',
            'requirements' => 'Documento scaduto, foto tessera',
            'cost' => 22.20,
            'status' => 'published',
        ]);

        $this->assertDatabaseHas('services', [
            'title' => 'Carta d\'Identità',
            'cost' => 22.20,
        ]);
    }

    /** @test */
    public function it_generates_slug_automatically()
    {
        $service = Service::factory()->create([
            'title' => 'Servizio di Test',
        ]);

        $this->assertEquals('servizio-di-test', $service->slug);
    }

    /** @test */
    public function it_checks_if_service_is_free()
    {
        $freeService = Service::factory()->create(['cost' => null]);
        $paidService = Service::factory()->create(['cost' => 10.00]);

        $this->assertTrue($freeService->isFree());
        $this->assertFalse($paidService->isFree());
    }

    /** @test */
    public function it_calculates_completion_percentage()
    {
        $service = Service::factory()->create([
            'title' => 'Test',
            'description' => 'Test',
            'target_audience' => 'Test',
            'how_to' => 'Test',
            'requirements' => 'Test',
            'timing' => 'Test',
            'cost_description' => 'Test',
        ]);

        $service->contacts()->create([
            'office' => 'Test Office',
            'phone' => '123456789',
        ]);

        $this->assertEquals(100, $service->getCompletionPercentage());
    }
}
```

---

**📝 Documento preparato da:** Super Mucca 🐮
**📅 Data:** [DATE]


<a id="design-comuni-index-226914ba8b"></a>

## design comuni index

Fonte `design_comuni_index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design comuni index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "design comuni index"
issues: []
discussions: []
~~~

</details>

# Design Comuni - Cms Module Documentation Index

## Panoramica

Documentazione del modulo Cms per il progetto Design Comuni Italia.

- **Modulo**: Cms
- **Responsabilità**: Rendering pagine, content blocks, JSON management
- **Data**: 2026-04-03

## 📚 Documenti Design Comuni

### Pagine Analizzate

| Documento | File | Descrizione |
|-----------|------|-------------|
| **Homepage** | [design-comuni-homepage.md](raccolta-interfaccia-parte-a.md#design-comuni-homepage-2a31d35a15) | Analisi homepage |
| **FAQ** | [design-comuni-faq.md](raccolta-interfaccia-parte-a.md#design-comuni-faq-ebd24d545b) | Pagina domande frequenti |
| **Argomenti** | [design-comuni-argomenti.md](raccolta-interfaccia-parte-a.md#design-comuni-argomenti-28937f14a2) | Pagina argomenti |
| **Argomento** | [design-comuni-argomento.md](raccolta-interfaccia-parte-a.md#design-comuni-argomento-80c75e579e) | Dettaglio argomento |
| **Risultati Ricerca** | [design-comuni-risultati-ricerca.md](raccolta-interfaccia-parte-a.md#design-comuni-risultati-ricerca-23d9c3bfaa) | Pagina risultati ricerca |
| **Segnalazioni Elenco** | [design-comuni-ticket-list.md](./design-comuni-ticket-list.md) | Pagina segnalazioni elenco |
| **Services Implementation** | [design-comuni-services-implementation.md](raccolta-interfaccia-parte-a.md#design-comuni-services-implementation-606aed2ece) | Implementazione servizi |
| **Page Census** | [design-comuni-page-census.md](raccolta-interfaccia-parte-a.md#design-comuni-page-census-ac7cd8e22e) | Censimento pagine |

### Audit e Parity

| Documento | File | Descrizione |
|-----------|------|-------------|
| **Batch Audit** | [design-comuni-batch-audit.md](raccolta-verifiche.md#design-comuni-batch-audit-593d1dcbcf) | Audit batch pagine |
| **Batch Parity** | [design-comuni-batch-parity.md](raccolta-interfaccia-parte-a.md#design-comuni-batch-parity-4413634b89) | Verifica parity |

## 🔗 Link Bidirezionali - Tema Sixteen

### Documenti Tema Sixteen

| Documento | File | Descrizione |
|-----------|------|-------------|
| **All Pages Analysis** | [ALL_PAGES_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/ALL_PAGES_ANALYSIS.md) | Analisi 54 pagine |
| **Progress Report** | [PROGRESS_REPORT.md](../../../Themes/Sixteen/docs/design-comuni/PROGRESS_REPORT.md) | Report progresso |
| **Fail Pages Analysis** | [FAIL_PAGES_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/FAIL_PAGES_ANALYSIS.md) | Analisi pagine fail |
| **Argomenti Analisi** | [ARGOMENTI_ANALISI.md](../../../Themes/Sixteen/docs/design-comuni/ARGOMENTI_ANALISI.md) | Analisi argomenti |
| **Argomenti Report** | [ARGOMENTI_REPORT_AGGIORNATO.md](../../../Themes/Sixteen/docs/design-comuni/ARGOMENTI_REPORT_AGGIORNATO.md) | Report argomenti |
| **Risultati Ricerca** | [RISULTATI_RICERCA_ANALISI.md](../../../Themes/Sixteen/docs/design-comuni/RISULTATI_RICERCA_ANALISI.md) | Analisi ricerca |
| **FAQ HTML Analysis** | [DOMANDE_FREQUENTI_HTML_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_HTML_ANALYSIS.md) | Analisi HTML FAQ |
| **FAQ Implementazione** | [DOMANDE_FREQUENTI_IMPLEMENTAZIONE.md](../../../Themes/Sixteen/docs/design-comuni/DOMANDE_FREQUENTI_IMPLEMENTAZIONE.md) | Implementazione FAQ |
| **Master Index** | [MASTER_INDEX.md](../../../../docs/design-comuni/MASTER_INDEX.md) | Index globale |

### Screenshots Tema Sixteen

| Directory | Descrizione |
|-----------|-------------|
| [screenshots/](../../../Themes/Sixteen/docs/design-comuni/screenshots) | Screenshots FAQ (150+ files) |
| [screenshots/argomenti/](../../Themes/Sixteen/docs/design-comuni/screenshots/argomenti/) | Screenshots argomenti |
| [screenshots/risultati-ricerca/](../../Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca/) | Screenshots ricerca |
| [screenshots/all-pages/](../../Themes/Sixteen/docs/design-comuni/screenshots/all-pages/) | Screenshots 54 pagine |

## 🔗 Link Bidirezionali - Modulo UI

| Documento | File | Descrizione |
|-----------|------|-------------|
| **FAQ Components** | [design-comuni-faq-components.md](../UI/docs/design-comuni-faq-components.md) | Componenti UI FAQ |

## 🔗 Link Bidirezionali - Scripts

| Script | File | Descrizione |
|--------|------|-------------|
| **Capture All Pages** | [capture-all-pages.js](../../../bashscripts/design-comuni/capture-all-pages.js) | Analisi 54 pagine |
| **Create Missing JSON** | [create-missing-json-simple.js](../../../bashscripts/design-comuni/create-missing-json-simple.js) | Crea JSON |
| **Fix Fail Pages** | [fix-fail-pages-json.js](../../../bashscripts/design-comuni/fix-fail-pages-json.js) | Fix pagine fail |
| **Verify Fixed** | [verify-fixed-pages.js](../../../bashscripts/design-comuni/verify-fixed-pages.js) | Verifica fix |
| **Analyze Fail** | [analyze-fail-pages.js](../../../bashscripts/design-comuni/analyze-fail-pages.js) | Analisi fail |
| **Capture FAQ** | [capture-faq-screenshots.js](../../../bashscripts/design-comuni/capture-faq-screenshots.js) | Screenshots FAQ |
| **Capture Ricerca** | [capture-risultati-ricerca.js](../../../bashscripts/design-comuni/capture-risultati-ricerca.js) | Screenshots ricerca |
| **Capture Argomenti** | [capture-argomenti.js](../../../bashscripts/design-comuni/capture-argomenti.js) | Screenshots argomenti |

## 📊 Stato Globale

| Metrica | Valore |
|---------|--------|
| ✅ OK (≥70%) | 34 (63.0%) |
| ⚠️ Warning (50-69%) | 16 (29.6%) |
| ❌ Fail (<50%) | 4 (7.4%) |
| **Totale** | **54** |

## 🎯 Prossimi Passi

1. Portare 16 Warning a OK (CSS/JS refinements)
2. Fix 4 Fail restanti (struttura specifica)
3. Migliorare 34 OK a 90%+ (testing visivo)

---

title: "DESIGN COMUNI INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "DESIGN COMUNI INDEX"
issues: []
discussions: []
**Data**: 2026-04-03
**Stato**: ✅ 63.0% OK
**Modulo**: Cms - Content Management System


<a id="git-conflicts-themes-resolution-e805171ee7"></a>

## git conflicts themes resolution

Fonte `errors/git-conflicts-themes-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflicts themes resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "git conflicts themes resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti Git nei Temi

## Descrizione del Problema

Durante il processo di sviluppo e merge dei branch, si sono verificati conflitti Git in diversi file del tema Sixteen. Questi conflitti si manifestavano con marcatori `=======`, `<<<<<<<`, e `>>>>>>>` che impedivano il corretto funzionamento del tema.

## File Interessati

Sono stati identificati e risolti conflitti nei seguenti file:

1. **`Themes/Sixteen/lang/it/ui.php`** - File di traduzione UI
2. **`Themes/Sixteen/resources/views/filament/widgets/auth/login.blade.php`** - Widget di login
3. **`Themes/Sixteen/resources/views/components/layouts/main.blade.php`** - Layout principale
4. **`Themes/Sixteen/resources/views/components/sections/header.blade.php`** - Componente header
5. **`Themes/Sixteen/resources/views/pages/homepage.blade.php`** - Pagina homepage

## Strategia di Risoluzione

### Principi Applicati

1. **Analisi Manuale**: Ogni conflitto è stato analizzato manualmente per comprendere il contesto
2. **Preservazione Funzionalità**: Mantenute tutte le funzionalità presenti in entrambe le versioni
3. **Coerenza Architetturale**: Rispettata l'architettura modulare del progetto
4. **Qualità del Codice**: Mantenuti standard di qualità e leggibilità

### Metodologia di Risoluzione

Per ogni file con conflitti:

1. **Identificazione**: Localizzazione dei marcatori di conflitto
2. **Analisi**: Comprensione delle differenze tra le versioni
3. **Valutazione**: Determinazione della soluzione migliore
4. **Implementazione**: Applicazione della soluzione scelta
5. **Verifica**: Controllo della correttezza della risoluzione

## Soluzioni Implementate

### 1. File di Traduzione (`ui.php`)

**Problema**: Conflitto tra traduzioni esistenti e nuove traduzioni per controlli UI.

**Soluzione**: Unione delle traduzioni mantenendo entrambe le sezioni:
```php
// PRIMA (conflitto)
'Informazione' => 'Informazione',

'dark_mode_toggle' => 'Cambia modalità scura',
// ... altre traduzioni

// DOPO (risolto)
'Informazione' => 'Informazione',

// Dark mode and UI controls
'dark_mode_toggle' => 'Cambia modalità scura',
'light_mode' => 'Modalità chiara',
'dark_mode' => 'Modalità scura',
// ... altre traduzioni
```

### 2. Widget di Login (`login.blade.php`)

**Problema**: Conflitti multipli nella struttura del widget di autenticazione.

**Soluzioni**:
- Rimossi marcatori di conflitto duplicati
- Mantenuta struttura HTML coerente
- Preservate funzionalità di traduzione
- Aggiunti controlli di sicurezza per proprietà null

### 3. Layout Principale (`main.blade.php`)

**Problema**: Conflitto tra script Vite e script personalizzati per dark mode.

**Soluzione**: Integrazione degli script mantenendo entrambe le funzionalità:
```blade
@filamentScripts
@vite(['resources/js/app.js'], 'themes/Sixteen')

{{-- Dark Mode Toggle Script --}}
<script>
    // Script per gestione dark mode
    document.addEventListener('DOMContentLoaded', function() {
        // ... logica dark mode
    });
</script>
```

### 4. Componente Header (`header.blade.php`)

**Problema**: Conflitti nella struttura del menu di navigazione e gestione dei blocchi CMS.

**Soluzioni**:
- Unificata la struttura del menu
- Mantenuti controlli di sicurezza per oggetti null
- Preservata compatibilità con sistema CMS
- Aggiunto menu di fallback per navigazione

### 5. Pagina Homepage (`homepage.blade.php`)

**Problema**: Conflitti tra componenti button standard e componenti Bootstrap Italia.

**Soluzione**: Standardizzazione sui componenti Bootstrap Italia:
```blade
{{-- PRIMA (conflitto) --}}
<x-button variant="outline-primary" href="/servizi">
    Esplora i servizi
</x-button>

{{-- DOPO (risolto) --}}
<x-bootstrap-italia.button
    variant="outline-primary"
    href="/servizi"
    class="bg-white text-primary-600 hover:bg-primary-50">
    Esplora i servizi
</x-bootstrap-italia.button>
```

## Verifica delle Soluzioni

### Controlli Eseguiti

1. **Sintassi**: Verificata la correttezza sintattica di tutti i file
2. **Funzionalità**: Testate le funzionalità principali del tema
3. **Traduzioni**: Verificata la coerenza delle traduzioni
4. **Layout**: Controllata la corretta visualizzazione delle pagine

### Comandi di Verifica

```bash
# Verifica file con conflitti residui
find . -name "*.php" -o -name "*.blade.php" | xargs grep -l "======="

# Verifica sintassi PHP
php -l file.php

# Verifica sintassi Blade
php artisan view:clear
```

## Impatto delle Soluzioni

### Benefici Ottenuti

1. **Stabilità**: Eliminati tutti i conflitti Git che causavano errori
2. **Coerenza**: Unificata l'architettura dei componenti
3. **Manutenibilità**: Migliorata la leggibilità e struttura del codice
4. **Funzionalità**: Preservate tutte le funzionalità esistenti

### Rischi Mitigati

1. **Errori di Sintassi**: Prevenuti errori di parsing
2. **Perdita di Funzionalità**: Evitata la perdita di caratteristiche
3. **Inconsistenze**: Eliminate discrepanze tra versioni
4. **Problemi di Merge**: Facilitati futuri merge

## Best Practices per Prevenzione

### Durante lo Sviluppo

1. **Branch Strategy**: Utilizzare branch feature brevi e specifici
2. **Merge Frequenti**: Eseguire merge regolari per evitare conflitti complessi
3. **Comunicazione**: Coordinare modifiche ai file condivisi
4. **Testing**: Testare sempre prima del merge

### Durante la Risoluzione

1. **Analisi Completa**: Comprendere sempre il contesto del conflitto
2. **Preservazione**: Mantenere funzionalità di entrambe le versioni quando possibile
3. **Documentazione**: Documentare le decisioni prese
4. **Verifica**: Testare sempre dopo la risoluzione

## Collegamenti Correlati

- [Documentazione Temi](raccolta-funzionalita-parte-f.md#temi-3a6f165c75)
- [Gestione Conflitti Git](../../../../docs/git-conflicts-management.md)
- [Architettura CMS](../../architecture.md)
- [Best Practices Sviluppo](raccolta-conoscenza.md#best-practices-85c42c903f)

## Changelog

- **2025-01-06**: Risoluzione completa di tutti i conflitti Git nel tema Sixteen
- **2025-01-06**: Documentazione delle soluzioni implementate
- **2025-01-06**: Standardizzazione sui componenti Bootstrap Italia

---

*Autore: Sistema di Risoluzione Conflitti Git*


<a id="livewire-property-event-not-found-68e9636e29"></a>

## livewire property event not found

Fonte `errors/livewire-property-event-not-found.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "livewire property event not found"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire property event not found"
issues: []
discussions: []
status: draft
~~~

</details>

# Livewire Property `$event` Not Found (container0.view)

## Sintomo

Errore su route dinamica `/it/events/{slug}`:

- `Livewire\Exceptions\PropertyNotFoundException`
- `Property [$event] not found on component: [container0.view]`

## Causa

`x-page` renderizza i blocchi CMS con `@include($block->view, $block->data)`.

Se il block file incluso usa stato/metodi Livewire (`$this->event`, `wire:click`, `wire:model`) senza essere montato esplicitamente come componente Livewire, `$this` punta al parent (`container0.view`) e la property non esiste.

## Regola

- Block inclusi via `@include` devono restare **plain Blade**.
- Se serve stato reattivo:
  - usare Alpine per UI locale, oppure
  - montare un componente Livewire dedicato con `@livewire(...)`.
- Per i dettagli dinamici (`/it/events/{slug}`), il modello deve essere risolto prima nel route layer tramite `ResolvePageAction` e passato a `x-page` come `item`/`event`.
- **Best Practice Decoupling**: Quando si referenziano modelli correlati (come `creator`, `updater`), usare sempre i Contracts (es. `ProfileContract`) nei PHPDocs per evitare accoppiamento stretto tra i moduli.


<a id="pub-theme-view-not-found-daefc9cc00"></a>

## pub theme view not found

Fonte `errors/pub-theme-view-not-found.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "pub theme view not found"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "pub theme view not found"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: View pub_theme::components.sections.footer not found

## 🚨 Problema

L'errore `View pub_theme::components.sections.footer not found` si verifica quando il componente `Section` del modulo CMS cerca di renderizzare una view del tema pubblico ma non riesce a trovarla.

## 🔍 Causa

Il problema si verifica nel file `Modules/Cms/app/View/Components/Section.php` alla riga 65, quando il componente cerca di renderizzare la view:

```php
public function render(): ViewContract
{
    $view='pub_theme::components.sections.'.$this->slug;
    if($this->tpl){
        $view.='.'.$this->tpl;
    }
    if(!view()->exists($view)){
        throw new \Exception('View '.$view.' not found'); // ← Errore qui
    }
    return view($view);
}
```

### Causa Principale
Il tema Sixteen non era registrato come dipendenza nel `composer.json` principale, causando il mancato caricamento del ServiceProvider del tema e quindi la mancata registrazione del namespace `pub_theme`.

## ✅ Soluzione

### 1. Registrazione Manuale del Tema

Aggiungere nel `AppServiceProvider.php`:

```php
/**
 * Bootstrap any application services.
 */
public function boot(): void
{
    // Registra il tema Sixteen manualmente
    $this->registerThemeSixteen();
}

/**
 * Registra il tema Sixteen manualmente
 */
protected function registerThemeSixteen(): void
{
    // Registra le viste del tema Sixteen con il namespace pub_theme
    $this->app['view']->addNamespace('pub_theme', base_path('Themes/Sixteen/resources/views'));

    // Registra le traduzioni del tema Sixteen
    $this->app['translator']->addNamespace('pub_theme', base_path('Themes/Sixteen/lang'));
}
```

### 2. Verifica della Soluzione

```bash
# Test di verifica
php artisan tinker --execute="echo view()->exists('pub_theme::components.sections.footer') ? 'EXISTS' : 'NOT FOUND';"

# Output atteso: EXISTS
```

## 📚 Architettura

### Componente Section
Il componente `Section` del modulo CMS:
- Cerca di renderizzare views del tema usando il pattern `pub_theme::components.sections.{slug}`
- Verifica l'esistenza della view prima del rendering
- Lancia un'eccezione se la view non esiste

### Namespace pub_theme
- `pub_theme::` è un alias dinamico che punta al tema attualmente attivo
- Configurato in `config/local/techplanner/xra.php` con `'pub_theme' => 'Sixteen'`
- Deve essere registrato dal ServiceProvider del tema

## 🔗 Riferimenti

- [Documentazione Completa](../../../../../docs/pub_theme-view-not-found-error.md)
- [Componente Section](../../../app/View/Components/Section.php)
- [Configurazione Tema](../../../../config/local/techplanner/xra.php)
- [ServiceProvider Tema Sixteen](../../../../../Themes/Sixteen/app/Providers/ThemeServiceProvider.php)

---

# Errore: View pub_theme::components.sections.footer not found

## 🚨 Problema

L'errore `View pub_theme::components.sections.footer not found` si verifica quando il componente `Section` del modulo CMS cerca di renderizzare una view del tema pubblico ma non riesce a trovarla.

## 🔍 Causa

Il problema si verifica nel file `Modules/Cms/app/View/Components/Section.php` alla riga 65, quando il componente cerca di renderizzare la view:

```php
public function render(): ViewContract
{
    $view='pub_theme::components.sections.'.$this->slug;
    if($this->tpl){
        $view.='.'.$this->tpl;
    }
    if(!view()->exists($view)){
        throw new \Exception('View '.$view.' not found'); // ← Errore qui
    }
    return view($view);
}
```

### Causa Principale
Il tema Sixteen non era registrato come dipendenza nel `composer.json` principale, causando il mancato caricamento del ServiceProvider del tema e quindi la mancata registrazione del namespace `pub_theme`.

## ✅ Soluzione

### 1. Registrazione Manuale del Tema

Aggiungere nel `AppServiceProvider.php`:

```php
/**
 * Bootstrap any application services.
 */
public function boot(): void
{
    // Registra il tema Sixteen manualmente
    $this->registerThemeSixteen();
}

/**
 * Registra il tema Sixteen manualmente
 */
protected function registerThemeSixteen(): void
{
    // Registra le viste del tema Sixteen con il namespace pub_theme
    $this->app['view']->addNamespace('pub_theme', base_path('Themes/Sixteen/resources/views'));

    // Registra le traduzioni del tema Sixteen
    $this->app['translator']->addNamespace('pub_theme', base_path('Themes/Sixteen/lang'));
}
```

### 2. Verifica della Soluzione

```bash
# Test di verifica
php artisan tinker --execute="echo view()->exists('pub_theme::components.sections.footer') ? 'EXISTS' : 'NOT FOUND';"

# Output atteso: EXISTS
```

## 📚 Architettura

### Componente Section
Il componente `Section` del modulo CMS:
- Cerca di renderizzare views del tema usando il pattern `pub_theme::components.sections.{slug}`
- Verifica l'esistenza della view prima del rendering
- Lancia un'eccezione se la view non esiste

### Namespace pub_theme
- `pub_theme::` è un alias dinamico che punta al tema attualmente attivo
- Configurato in `config/local/techplanner/xra.php` con `'pub_theme' => 'Sixteen'`
- Deve essere registrato dal ServiceProvider del tema

## 🔗 Riferimenti

- [Documentazione Completa](../../../../../docs/pub_theme-view-not-found-error.md)
- [Componente Section](../../../app/View/Components/Section.php)
- [Configurazione Tema](../../../../config/local/techplanner/xra.php)
- [ServiceProvider Tema Sixteen](../../../../../Themes/Sixteen/app/Providers/ThemeServiceProvider.php)

---


<a id="pub-theme-view-not-found-47e9412d3a"></a>

## pub theme view not found

Fonte `errors/pub_theme-view-not-found.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "pub theme view not found"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "pub theme view not found"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: View pub_theme::components.sections.footer not found

## 🚨 Problema

L'errore `View pub_theme::components.sections.footer not found` si verifica quando il componente `Section` del modulo CMS cerca di renderizzare una view del tema pubblico ma non riesce a trovarla.

## 🔍 Causa

Il problema si verifica nel file `Modules/Cms/app/View/Components/Section.php` alla riga 65, quando il componente cerca di renderizzare la view:

```php
public function render(): ViewContract
{
    $view='pub_theme::components.sections.'.$this->slug;
    if($this->tpl){
        $view.='.'.$this->tpl;
    }
    if(!view()->exists($view)){
        throw new \Exception('View '.$view.' not found'); // ← Errore qui
    }
    return view($view);
}
```

### Causa Principale
Il tema Sixteen non era registrato come dipendenza nel `composer.json` principale, causando il mancato caricamento del ServiceProvider del tema e quindi la mancata registrazione del namespace `pub_theme`.

## ✅ Soluzione

### 1. Registrazione Manuale del Tema

Aggiungere nel `AppServiceProvider.php`:

```php
/**
 * Bootstrap any application services.
 */
public function boot(): void
{
    // Registra il tema Sixteen manualmente
    $this->registerThemeSixteen();
}

/**
 * Registra il tema Sixteen manualmente
 */
protected function registerThemeSixteen(): void
{
    // Registra le viste del tema Sixteen con il namespace pub_theme
    $this->app['view']->addNamespace('pub_theme', base_path('Themes/Sixteen/resources/views'));

    // Registra le traduzioni del tema Sixteen
    $this->app['translator']->addNamespace('pub_theme', base_path('Themes/Sixteen/lang'));
}
```

### 2. Verifica della Soluzione

```bash
# Test di verifica
php artisan tinker --execute="echo view()->exists('pub_theme::components.sections.footer') ? 'EXISTS' : 'NOT FOUND';"

# Output atteso: EXISTS
```

## 📚 Architettura

### Componente Section
Il componente `Section` del modulo CMS:
- Cerca di renderizzare views del tema usando il pattern `pub_theme::components.sections.{slug}`
- Verifica l'esistenza della view prima del rendering
- Lancia un'eccezione se la view non esiste

### Namespace pub_theme
- `pub_theme::` è un alias dinamico che punta al tema attualmente attivo
- Configurato in `config/local/techplanner/xra.php` con `'pub_theme' => 'Sixteen'`
- Deve essere registrato dal ServiceProvider del tema

## 🔗 Riferimenti

- [Documentazione Completa](../../../../docs/pub_theme-view-not-found-error.md)
- [Componente Section](../../../app/View/Components/Section.php)
- [Configurazione Tema](../../../../config/local/techplanner/xra.php)
- [ServiceProvider Tema Sixteen](../../../../../Themes/Sixteen/app/Providers/ThemeServiceProvider.php)

---

*Ultimo aggiornamento: Settembre 2025*


<a id="class-extension-rules-e8aa703ecb"></a>

## class extension rules

Fonte `filament/class-extension-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "class extension rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "class extension rules"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Class Extension Rules

## Base Class Extension Rules

### Always Extend XotBase Classes

| Standard Filament Class | XotBase Class to Extend |
|-------------------------|--------------------------|
| `Filament\Resources\Pages\CreateRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord` |
| `Filament\Resources\Pages\EditRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord` |
| `Filament\Resources\Pages\ListRecords` | `Modules\Xot\Filament\Resources\Pages\XotBaseListRecords` |
| `Filament\Resources\Pages\Page` | `Modules\Xot\Filament\Resources\Pages\XotBasePage` |

## Resource Rules

### Do Not Override These Methods in XotBaseResource

Classes extending `XotBaseResource` should NOT implement these methods as they are already provided by the base class:

- `getTableColumns()`
- `getTableActions()`
- `getTableBulkActions()`

These methods return arrays with string keys by default in the base class.

## Page Rules

### DO NOT Define These Properties in XotBasePage

```php
// ❌ WRONG - These should NOT be defined in XotBasePage children
protected static ?string $navigationIcon;
protected static ?string $title;
protected static ?string $navigationLabel;
```

## Form Component Rules

### Use Section Instead of Card

```php
// ✅ CORRECT
use Filament\Forms\Components\Section;

Section::make('Section Title')
    ->schema([...])

// ❌ DEPRECATED - Do not use
use Filament\Forms\Components\Card;

Card::make()
    ->schema([...])
```

## Example Implementation

✅ **Correct**

```php
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

class CreateProduct extends XotBaseCreateRecord
{
    protected static string $resource = ProductResource::class;
}
```

❌ **Incorrect**

```php
use Filament\Resources\Pages\CreateRecord; // Wrong base class

class CreateProduct extends CreateRecord // Should extend XotBaseCreateRecord
{
    protected static string $resource = ProductResource::class;

    // These should not be defined in XotBasePage children
    protected static ?string $navigationIcon = 'heroicon-o-plus';
    protected static ?string $title = 'Create Product';
}
```

## Validation Rules

1. Always extend XotBase* classes from `Modules\Xot\Filament\Resources\Pages\`
2. Never use direct Filament page classes as parents
3. For forms, always use `Section` instead of the deprecated `Card` component
4. When defining form schemas, always use string keys for array elements
5. Do not override table-related methods in resources unless absolutely necessary
6. Keep form field definitions organized within properly named sections
7. Check for and remove any direct Filament class extensions during code reviews
8. Run static analysis to detect direct Filament class extensions


<a id="componenti-blade-7a1700729c"></a>

## componenti blade

Fonte `filament/componenti-blade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "componenti blade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "componenti blade"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Blade di Filament

## Introduzione

In il progetto, utilizziamo i componenti Blade di Filament PHP come standard per la costruzione dell'interfaccia utente. Questo approccio garantisce:

1. **Consistenza**: I componenti Filament seguono un design system coerente
2. **Manutenibilità**: I componenti sono ben documentati e mantenuti dalla comunità
3. **Accessibilità**: I componenti sono progettati seguendo le best practice di accessibilità
4. **Performance**: I componenti sono ottimizzati per le performance

## Perché preferire i componenti Filament

### Esempio da evitare ❌

```blade
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

Questo approccio presenta diversi problemi:
- Utilizza un componente personalizzato (`x-ui.button`)
- Richiede stili personalizzati
- Non è coerente con il design system di Filament
- Potrebbe non essere accessibile
- Richiede manutenzione aggiuntiva

### Esempio corretto ✅

```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type'=>$type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

Questo approccio offre:
- Componente ufficiale Filament
- Stili predefiniti e coerenti
- Accessibilità garantita
- Documentazione ufficiale
- Supporto della comunità

## Componenti disponibili

I principali componenti Filament che dovremmo utilizzare sono:

1. **Bottoni**
   - `<x-filament::button>`
   - `<x-filament::icon-button>`
   - `<x-filament::link>`

2. **Form**
   - `<x-filament::input>`
   - `<x-filament::select>`
   - `<x-filament::checkbox>`
   - `<x-filament::radio>`

3. **Card e Contenitori**
   - `<x-filament::card>`
   - `<x-filament::section>`
   - `<x-filament::grid>`

4. **Feedback**
   - `<x-filament::alert>`
   - `<x-filament::badge>`
   - `<x-filament::notification>`

## Documentazione ufficiale

Per la documentazione completa dei componenti, consultare:
- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Componenti Blade di Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Best Practices

1. **Sempre preferire i componenti Filament** ai componenti personalizzati
2. **Utilizzare i nomi corretti** dei componenti (es. `x-filament::button` invece di `x-ui.button`)
3. **Seguire la documentazione ufficiale** per le proprietà e gli attributi
4. **Mantenere la consistenza** nell'uso dei componenti in tutto il progetto
5. **Testare l'accessibilità** dei componenti utilizzati

## Esempi pratici

### Bottoni

```blade
<!-- Bottone primario -->
<x-filament::button>
    Salva
</x-filament::button>

<!-- Bottone secondario -->
<x-filament::button color="secondary">
    Annulla
</x-filament::button>

<!-- Bottone come link -->
<x-filament::button
    href="{{ route('dashboard') }}"
    tag="a"
>
    Vai alla Dashboard
</x-filament::button>
```

### Form

```blade
<!-- Input di testo -->
<x-filament::input
    label="Nome"
    name="name"
    required
/>

<!-- Select -->
<x-filament::select
    label="Ruolo"
    name="role"
    :options="['admin' => 'Amministratore', 'user' => 'Utente']"
/>
```

## Migrazione dai componenti personalizzati

Se stai migrando da componenti personalizzati a Filament:

1. Identifica i componenti personalizzati utilizzati
2. Trova l'equivalente Filament nella documentazione
3. Aggiorna il codice mantenendo la stessa funzionalità
4. Verifica che tutto funzioni correttamente
5. Rimuovi i componenti personalizzati non più utilizzati

## Supporto

Per domande o problemi con i componenti Filament:
- Consultare la documentazione ufficiale
- Aprire una issue nel repository del progetto
- Chiedere supporto nel canale Slack del team

## Collegamenti correlati

- [Regole per l'uso dei componenti Filament](../../../../../docs/rules/filament-components.mdc)
- [Documentazione Filament nel CMS](../../../../../docs/filament/componenti-blade.md)
- [Convenzioni namespace Filament](raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- [Personalizzazioni avanzate Filament](raccolta-interfaccia-parte-b.md#filament-personalizzazioni-avanzate-2f808aa507)

## Collegamenti tra versioni di componenti-blade.md
* [componenti-blade.md](docs/filament/componenti-blade.md)
* [componenti-blade.md](laravel/modules/cms/docs/filament/componenti-blade.md)


<a id="filament-4x-compatibility-535cd21325"></a>

## filament 4x compatibility

Fonte `filament-4x-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 4x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 4x compatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Compatibilità Filament 4.x - Modulo Cms

**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

## 🔧 Correzioni Implementate

### 1. SectionPreview Component
**Problema**: Parametro `$name` non contravariante con classe padre
**Soluzione**: Utilizzato `parent::make($name)` per delegare alla classe padre

```php
public static function make(string|null $name = null): static
{
    return parent::make($name);
}
```

### 2. Dashboard Page
**Problemi**:
- Proprietà `$view` non accetta valore di tipo string
- Metodo `getNavigationIcon()` restituisce tipo non compatibile
- PHPDoc del metodo `getColumns()` non corretto

**Soluzioni**:
- Cambiato `protected static string $view` in `protected string $view`
- Aggiunto cast esplicito `(string) $icon->value` per BackedEnum
- Corretto PHPDoc: `@return int|array<string, int|string|null>`

```php
public static function getNavigationIcon(): null|string
{
    $icon = static::$navigationIcon ??
        FilamentIcon::resolve('panels::pages.dashboard.navigation-item') ??
            (Filament::hasTopNavigation() ? 'heroicon-m-home' : 'heroicon-o-home');

    if ($icon instanceof \BackedEnum) {
        return (string) $icon->value;
    }

    return is_string($icon) ? $icon : null;
}
```

## 📋 Modifiche Filament 4.x

### Breaking Changes Applicati
1. **Tipo di ritorno NavigationIcon**: Ora deve essere `string|null` invece di `BackedEnum|string`
2. **Proprietà View**: Non può essere statica per alcuni tipi di view
3. **PHPDoc più rigoroso**: Richiesto per union types complessi

### Compatibilità Mantenuta
- ✅ Tutte le funzionalità esistenti preservate
- ✅ Interfaccia utente invariata
- ✅ Performance mantenute

## 🔗 Collegamenti

- [Rapporto Aggiornamento Filament 4.x](../../../docs/filament_4x_upgrade_report.md)
- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)

*Ultimo aggiornamento: [DATE]*


<a id="filament-5x-compatibility-cacb8a85f4"></a>

## filament 5x compatibility

Fonte `filament-5x-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 5x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 5x compatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Compatibilità Filament 5.x - Modulo Cms

**Status**: ✅ ATTIVO
**Versione Filament**: ^5.0 (versione corrente del progetto)
**Regola**: I nomi dei file .md sono in minuscolo con trattino; un solo file per la compatibilità Filament (5.x).

## Panoramica

Questo progetto usa **Filament 5.x** come framework per l'interfaccia di amministrazione. Tutti i moduli devono essere compatibili con Filament 5.x e seguire i pattern definiti in questa documentazione.

## Requisiti di Sistema

- Laravel 11.28+
- PHP 8.2+
- Livewire v4
- Node.js 18+
- Tailwind CSS v4.1+

## Differenze Principali da Filament 4.x

### Schema System
Filament 5.x usa un sistema dichiarativo Schema:

```php
// Filament 5.x
use Filament\Forms\Components\TextInput;

public static function getFormSchema(): array
{
    return [
        TextInput::make('name'),
    ];
}
```

### Panel Configuration
```php
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->resources([
                UserResource::class,
            ])
            ->widgets([
                StatsOverviewWidget::class,
            ]);
    }
}
```

## Classi XotBase Obbligatorie

Tutti i componenti Filament in questo progetto DEVONO estendere le classi XotBase:

### Resources
```php
// ❌ SBAGLIATO
use Filament\Resources\Resource;
class UserResource extends Resource {}

// ✅ CORRETTO
use Modules\Xot\Filament\Resources\XotBaseResource;
class UserResource extends XotBaseResource {}
```

### Relation Managers
```php
// ❌ SBAGLIATO
use Filament\Resources\RelationManagers\RelationManager;
class PostsRelationManager extends RelationManager {}

// ✅ CORRETTO
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;
class PostsRelationManager extends XotBaseRelationManager {}
```

### Widgets
```php
// ❌ SBAGLIATO
use Filament\Widgets\Widget;
class StatsWidget extends Widget {}

// ✅ CORRETTO
use Modules\Xot\Filament\Widgets\XotBaseWidget;
class StatsWidget extends XotBaseWidget {}
```

## Pattern Comuni

### Form Fields
Tutti i campi form devono usare chiavi di traduzione:

```php
// ❌ SBAGLIATO
TextInput::make('email')->label('Email Address')

// ✅ CORRETTO
TextInput::make('email')->label(__('user.email'))
```

### Table Columns
```php
use Filament\Tables\Columns\TextColumn;

public static function getTableColumns(): array
{
    return [
        TextColumn::make('name'),
    ];
}
```

## Risoluzione Problemi Comuni

### Errore Null Query
Se `getFilteredTableQuery()` restituisce null:

```php
$query = $livewire->getFilteredTableQuery();
if ($query === null) {
    throw new \Exception('Query is null');
}
$rows = $query->get();
```

```php
->widgets([
    StatsOverviewWidget::class,
])
```

## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato.

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

Questo evita errori di `ComponentNotFoundException` nelle architetture modulari.

## Riferimenti

- [Filament 5.x Documentazione Ufficiale](https://filamentphp.com/docs/5.x)
- [Filament 5.x Guida Upgrade](https://filamentphp.com/docs/5.x/panels/upgrade)
- [Classi XotBase](../Xot/docs/filament-xotbase-classes.md)
- [Testing Filament](../Xot/docs/filament-testing.md)


<a id="filament-architecture-principles-2d42b7cbcf"></a>

## filament architecture principles

Fonte `filament-architecture-principles.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament architecture principles"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament architecture principles"
issues: []
discussions: []
status: draft
~~~

</details>

# Applicazione dei Principi di Architettura Filament ai Moduli

## Introduzione

Dopo aver studiato il pacchetto `filament-spatie-laravel-database-mail-templates`, possiamo applicare i suoi principi architetturali ad altri moduli del progetto LaravelPizza. Questo documento illustra come estendere questi concetti ai moduli Cms, User e altri.

## Modulo Cms - Sistema di Gestione Contenuti

### Applicazione del Pattern Plugin

Come nel pacchetto studiato, possiamo implementare un'architettura plugin per il modulo Cms:

```php
<?php

namespace Modules\Cms\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Modules\Cms\Filament\Resources\PageResource;
use Modules\Cms\Filament\Resources\PostResource;
use Modules\Cms\Filament\Resources\MenuResource;

class CmsPlugin implements Plugin
{
    public function getId(): string
    {
        return 'cms';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            PageResource::class,
            PostResource::class,
            MenuResource::class,
            // Altre risorse del CMS
        ]);
    }

    public function boot(Panel $panel): void
    {
        // Logica di inizializzazione specifica del CMS
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
```

### Sistema di Template Contenuti

Basandoci sul sistema di template del pacchetto studiato, possiamo creare un sistema avanzato per i template di contenuto:

```php
<?php

namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ContentTemplate extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'html_template',
        'json_schema',
        'ui_schema',
        'variables',
        'default_content',
    ];

    public array $translatable = [
        'name',
        'description',
        'html_template',
        'default_content',
    ];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
            'json_schema' => 'array',
            'ui_schema' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function pages()
    {
        return $this->hasMany(Page::class, 'template_id');
    }
}
```

### UI Specializzata per il CMS

Come nel pacchetto studiato, possiamo creare componenti UI specializzati:

```php
<?php

namespace Modules\Cms\Filament\Forms\Components;

use Filament\Forms\Components\Field;

class ContentTemplateEditor extends Field
{
    protected string $view = 'cms::filament.components.content-template-editor';

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated(false);
    }

    public static function make(string $name = 'content-template-editor'): static
    {
        return parent::make($name)
            ->view('cms::filament.components.content-template-editor');
    }
}
```

## Modulo User - Sistema di Gestione Utenti

### Plugin per la Gestione Utenti

Applicando il pattern plugin anche al modulo User:

```php
<?php

namespace Modules\User\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\RoleResource;
use Modules\User\Filament\Resources\PermissionResource;

class UserPlugin implements Plugin
{
    public function getId(): string
    {
        return 'user';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            UserResource::class,
            RoleResource::class,
            PermissionResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        // Inizializzazione specifica per la gestione utenti
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
```

### Sistema di Template Utente

Implementazione di template per le comunicazioni con gli utenti:

```php
<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MailTemplates\Models\MailTemplate as SpatieMailTemplate;

class UserMailTemplate extends SpatieMailTemplate
{
    protected $fillable = [
        'mailable',
        'name',
        'slug',
        'subject',
        'html_template',
        'text_template',
        'variables',
    ];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function scopeForUserMailable($query, string $mailableClass)
    {
        return $query->where('mailable', $mailableClass)
                     ->where('type', 'user');
    }
}
```

## Modulo Geo - Sistema di Geolocalizzazione

### Componenti Specializzati per Mappe

Come nel pacchetto studiato, possiamo creare componenti specializzati per la gestione dei dati geografici:

```php
<?php

namespace Modules\Geo\Filament\Forms\Components;

use Filament\Forms\Components\Field;

class LocationPicker extends Field
{
    protected string $view = 'geo::filament.components.location-picker';

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated(false);
    }

    public static function make(string $name = 'location-picker'): static
    {
        return parent::make($name)
            ->view('geo::filament.components.location-picker');
    }
}
```

## Best Practices Generali

### 1. Architettura Modulare

Come osservato nel pacchetto studiato, ogni modulo dovrebbe avere:

- Un plugin principale per la registrazione in Filament
- Risorse organizzate in modo logico
- Componenti UI specializzati
- Servizi dedicati per la logica di business

### 2. Componenti UI Riutilizzabili

I componenti dovrebbero essere progettati per essere riutilizzabili e specializzati per compiti specifici, come nel pacchetto studiato.

### 3. Sistema di Traduzioni

Tutti i moduli dovrebbero sfruttare il sistema di traduzioni integrato, come nel pacchetto studiato.

### 4. Versioning e Storia

Dove appropriato, implementare sistemi di versioning come nel modulo Notify, per mantenere traccia delle modifiche ai contenuti o ai template.

## Conclusione

Applicando i principi architetturali osservati nel pacchetto `filament-spatie-laravel-database-mail-templates`, possiamo creare un'esperienza utente coerente e funzionale in tutti i moduli del progetto LaravelPizza, mantenendo però la specificità e le esigenze di ciascun modulo.


<a id="filament-blade-components-collegamenti-b0f278eff1"></a>

## filament blade components 1

Fonte `filament-blade-components-collegamenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../Themes/One/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

### Esempio consigliato
```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type' => $type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

## Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)


<a id="filament-blade-components-usage-cms-6a3e40e111"></a>

## filament blade components 1

Fonte `filament-blade-components-usage-cms.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../themes/one/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

### Esempio consigliato
```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type' => $type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

## Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)


<a id="filament-blade-components-09188d181f"></a>

## filament blade components

Fonte `filament-blade-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../../docs/project/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../themes/one/project_docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/project_docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

### Esempio consigliato
```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type' => $type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

## Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](laravel/modules/cms/project_docs/filament-blade-components.md)
* [filament-blade-components.md](laravel/themes/one/project_docs/filament-blade-components.md)
