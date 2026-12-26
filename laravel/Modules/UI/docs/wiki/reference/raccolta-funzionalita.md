---
title: "UI · Funzionalita"
type: reference
qmd: "UI Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Algolia DocSearch](#algolia-docsearch-d3066b2702) · `algolia-docsearch.md`
- [algolia docsearch](#algolia-docsearch-015f8ca3b4) · `algolia_docsearch.md`
- [altro](#altro-8fc9211120) · `altro.md`
- [analysis](#analysis-431b190096) · `analysis.md`
- [best practices](#best-practices-10fe161b5a) · `best_practices.md`
- [README](#readme-6d9504a376) · `blocks/README.md`
- [logo](#logo-b95c3d207a) · `blocks/logo.md`
- [navigation](#navigation-7de0798b0d) · `blocks/navigation.md`
- [user dropdown](#user-dropdown-74d13d5634) · `blocks/user-dropdown.md`
- [blocks system](#blocks-system-5d55128280) · `blocks-system.md`
- [blocks](#blocks-836f850ff4) · `blocks.md`
- [blocks system](#blocks-system-f74bf57a9a) · `blocks_system.md`
- [bottlenecks](#bottlenecks-162feaeb51) · `bottlenecks.md`
- [Changelog](#changelog-3bd14d0781) · `changelog.md`
- [no obvious comments](#no-obvious-comments-7e274a1ecc) · `clean-code/no-obvious-comments.md`
- [wizard schema separation](#wizard-schema-separation-4fb4bba859) · `clean-code/wizard-schema-separation.md`
- [wizard steps](#wizard-steps-fcb12f0194) · `clean-code/wizard-steps.md`
- [cms link](#cms-link-c6270110ba) · `cms-link.md`
- [cms link](#cms-link-d6b9e1b227) · `cms_link.md`
- [UI: cosa manca per completare](#completion-status-0650aa3402) · `completion-status.md`
- [conflicts](#conflicts-28e786b733) · `conflicts.md`
- [conflitti merge risolti](#conflitti-merge-risolti-5ceb89afd9) · `conflitti-merge-risolti.md`
- [convenzioni naming campi](#convenzioni-naming-campi-d3fb5dad2d) · `convenzioni-naming-campi.md`
- [convenzioni naming campi](#convenzioni-naming-campi-48e89af1fc) · `convenzioni_naming_campi.md`
- [Custom 404 Page](#custom-404-page-1ac71ebd26) · `custom-404-page.md`
- [Custom 404 Page](#custom-404-page-a87230b72f) · `custom_404_page.md`
- [Customizing Your Site](#customizing-your-site-4eb0abbdbe) · `customizing-your-site.md`
- [customizing your site](#customizing-your-site-89c1819554) · `customizing_your_site.md`
- [Alias/superseded rimossi](#aliases-removed-0e2821cd70) · `digests/aliases-removed.md`
- [Digest archive](#archive-archive-8237e64f1e) · `digests/archive-archive.md`
- [Digest parcheggio](#archive-parcheggio-2c628b6062) · `digests/archive-parcheggio.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Digest root-md-files](#archive-root-md-files-0f89cbf4ec) · `digests/archive-root-md-files.md`
- [Digest root-txt-files](#archive-root-txt-files-0d913cd58f) · `digests/archive-root-txt-files.md`
- [Documenti condensati](#documenti-condensati-a67bf47cb7) · `digests/documenti-condensati.md`
- [inline date picker usage](#inline-date-picker-usage-8c92e2a4c2) · `examples/inline-date-picker-usage.md`
- [full calendar](#full-calendar-fb1dc10aeb) · `full-calendar.md`
- [Getting Started](#getting-started-f007f6cb65) · `getting-started.md`

<a id="algolia-docsearch-d3066b2702"></a>

## Algolia DocSearch

Fonte `algolia-docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)
### Versione HEAD

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](../../../chart/docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../gdpr/docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../xot/docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../ui/docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../cms/docs/algolia-docsearch.md)

### Versione Incoming

---
---
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)
### Versione HEAD

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](../../../chart/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../gdpr/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../xot/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../ui/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../cms/project_docs/algolia-docsearch.md)

### Versione Incoming

---


<a id="algolia-docsearch-015f8ca3b4"></a>

## algolia docsearch

Fonte `algolia_docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch"
issues: []
discussions: []
module: theme
topic: algolia_docsearch
canonical: ../../../Themes/docs/shared-components/algolia-docsearch_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch_1.md


<a id="altro-8fc9211120"></a>

## altro

Fonte `altro.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "altro"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "altro"
issues: []
discussions: []
status: draft
~~~

</details>

# altro md


<a id="analysis-431b190096"></a>

## analysis

Fonte `analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# UI Module Analysis

## Overview
The UI module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/UI/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### Models
- Must extend BaseModel from the module's namespace
- Follow Laravel Model Array Properties Rules
- PHPStan Level 7 compliance required

### Features
1. Core UI Management
2. Integration with Related Modules
3. Data Processing and Validation

## Dependencies
- Laravel Framework
- Xot Module: Core functionality
- User Module: Authentication and authorization

## Integration Points
- Xot Module: Base functionality and core services
- User Module: User management and permissions
- Activity Module: Action logging
- Media Module: File handling (if applicable)

## Security Considerations
- Access control via policies
- Input validation and sanitization
- CSRF protection
- XSS prevention
- SQL injection prevention

## Performance Considerations
- Database query optimization
- Eager loading relationships
- Caching implementation
- Resource optimization

## Testing Strategy
- Unit tests for models and services
- Feature tests for controllers
- Integration tests with dependent modules
- Security testing
- Performance testing
### Versione HEAD

## Collegamenti tra versioni di analysis.md
* [analysis.md](../../../notify/docs/analysis.md)
* [analysis.md](../../../notify/docs/phpstan/analysis.md)
* [analysis.md](../../../xot/docs/analysis.md)
* [analysis.md](../../../xot/docs/phpstan/analysis.md)
* [analysis.md](../../../user/docs/analysis.md)
* [analysis.md](../../../user/docs/phpstan/analysis.md)
* [analysis.md](../../../ui/docs/analysis.md)
* [analysis.md](../../../ui/docs/phpstan/analysis.md)
* [analysis.md](../../../job/docs/analysis.md)
* [analysis.md](../../../job/docs/phpstan/analysis.md)
* [analysis.md](../../../media/docs/analysis.md)
* [analysis.md](../../../media/docs/phpstan/analysis.md)
* [analysis.md](../../../../themes/one/docs/analysis.md)

### Versione Incoming

---


<a id="best-practices-10fe161b5a"></a>

## best practices

Fonte `best_practices.md`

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
module: theme
topic: best_practices
canonical: ../../../Themes/docs/shared-components/best-practices_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/best-practices_1.md


<a id="readme-6d9504a376"></a>

## README

Fonte `blocks/README.md`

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
status: draft
~~~

</details>

# Block Components

This document provides guidelines and documentation for theme block components used in the frontend architecture.

## Overview

Block components are modular UI elements used to build sections in the frontend. They're typically rendered through JSON configuration data and integrated into the theme's template system.

## Key Concepts

1. **Data Passing**: Block data is passed from JSON configurations to blade templates
2. **Props Definition**: Components must define all expected props using `@props` directive
3. **Modularity**: Each block handles a specific UI concern
4. **Reusability**: Blocks are designed to be reused across different sections

## Common Block Types

| Block Type | Description | Documentation |
|------------|-------------|---------------|
| Logo | Site logo with optional text | [Logo Component](raccolta-funzionalita.md#logo-b95c3d207a) |
| Navigation | Site navigation menu | [Navigation Component](raccolta-funzionalita.md#navigation-7de0798b0d) |
| User Dropdown | User authentication UI | [User Dropdown Component](raccolta-funzionalita.md#user-dropdown-74d13d5634) |

## Related Documentation

- [Section Architecture](../sections/readme.md)
- [Theme Components](../components/readme.md)
- [Data Handling in Blade](raccolta-interfaccia.md#blade-data-handling-b1a457643a)


<a id="logo-b95c3d207a"></a>

## logo

Fonte `blocks/logo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "logo"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "logo"
issues: []
discussions: []
status: draft
~~~

</details>

# Logo Component

This document describes the Logo component used in section headers and its proper implementation.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/logo.blade.php
```

## Props Definition

The Logo component properly demonstrates the correct pattern for handling data passed from section JSON:

```blade
@props([
    'src' => null,
    'alt' => '',
    'width' => null,
    'height' => null,
    'icon' => null,
    'size' => 'h-12 w-auto',
    'url' => null,
    'title' => null,
    'description' => null,
])
```

## Usage in Section JSON

In the section configuration JSON:

```json
{
    "name": {
        "it": "Logo",
        "en": "Logo"
    },
    "type": "logo",
    "data": {
        "view": "pub_theme::components.blocks.logo",
        "src": "patient::images/logo.svg",
        "alt": "{{ config('app.name') }}",
        "width": 150,
        "height": 32
    }
}
```

## How Data is Passed

1. The section JSON contains configuration data for the logo in the `data` property
2. The header section template passes this data to the component via `@include($block->view, $block->data)`
3. The component receives these values as individual variables through its props definition

## Best Practices

1. **Use Dynamic Configuration**: Never hardcode values like alt text or paths
2. **Always Define Props**: Every expected data field must be defined in `@props`
3. **Provide Defaults**: Set reasonable default values to make components resilient
4. **Use Asset Helper**: Use `$_theme->asset($src)` to resolve theme-relative paths

## Common Mistakes to Avoid

1. **Hardcoding Project Names**: Never include specific project names in alt text or elsewhere
2. **Missing Props**: Failing to define props for all expected data fields
3. **Direct Variable Access**: Avoid assuming variables will be available without props

## Related Documentation

- [Block Components Overview](./readme.md)
- [Data Handling in Blade Components](raccolta-interfaccia.md#blade-data-handling-b1a457643a)
- [Section Architecture](../sections/readme.md)


<a id="navigation-7de0798b0d"></a>

## navigation

Fonte `blocks/navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation"
issues: []
discussions: []
status: draft
~~~

</details>

# Navigation Component

This document describes the Navigation component used in section headers and its proper implementation.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/navigation.blade.php
```

## Props Definition

The Navigation component demonstrates the correct pattern for handling data passed from section JSON:

```blade
@props([
    'items' => [],
    'alignment' => 'start',
    'orientation' => 'horizontal'
])
```

## Usage in Section JSON

In the section configuration JSON:

```json
{
    "name": {
        "it": "Menu di Navigazione",
        "en": "Navigation Menu"
    },
    "type": "navigation",
    "data": {
        "view": "pub_theme::components.blocks.navigation",
        "items": [
            {
                "label": "Home",
                "url": "/",
                "type": "link"
            },
            {
                "label": "Servizi",
                "url": "/servizi",
                "type": "link"
            },
            ...
        ],
        "alignment": "start",
        "orientation": "horizontal"
    }
}
```

## How Data is Passed

1. The section JSON contains a list of navigation items in the `data.items` property
2. The header section template passes all data to the component via `@include($block->view, $block->data)`
3. The component receives these values as individual variables through its props definition
4. The component iterates through items and renders appropriate markup based on item type

## Item Types and Structure

The navigation component supports different item types:

1. **Link**: Simple navigation link
   ```json
   {
       "label": "Home",
       "url": "/",
       "type": "link"
   }
   ```

2. **Button**: Call-to-action styled as button
   ```json
   {
       "label": "Register",
       "url": "/register",
       "type": "button"
   }
   ```

3. **Dropdown**: Menu with child items
   ```json
   {
       "label": "Services",
       "type": "dropdown",
       "children": [
           {
               "label": "Service 1",
               "url": "/services/1"
           },
           {
               "label": "Service 2",
               "url": "/services/2"
           }
       ]
   }
   ```

## Best Practices

1. **Iterate Through Items**: Always loop through the provided items array
2. **Type-Based Rendering**: Use conditional logic based on item type
3. **Responsive Design**: Include both desktop and mobile versions
4. **Accessibility**: Ensure proper ARIA attributes and keyboard navigation

## Related Documentation

- [Block Components Overview](./readme.md)
- [Data Handling in Blade Components](raccolta-interfaccia.md#blade-data-handling-b1a457643a)
- [Section Architecture](../sections/readme.md)


<a id="user-dropdown-74d13d5634"></a>

## user dropdown

Fonte `blocks/user-dropdown.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user dropdown"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user dropdown"
issues: []
discussions: []
status: draft
~~~

</details>

# User Dropdown Component

This document describes the User Dropdown component used in the header section and explains proper data handling patterns.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/navigation/user-dropdown.blade.php
```

## Proper Data Handling in Block Components

### The Issue

The current implementation of the user-dropdown component fails to properly handle JSON data passed from the section configuration. While the component correctly defines `@props` for layout attributes like `alignment`, `width`, and `contentClasses`, it does not define props for the custom menu items passed in the JSON config.

In the section JSON configuration:

```json
{
    "menu_items": [
        {
            "label": "Profilo",
            "url": "/profilo",
            "icon": "heroicon-o-user"
        },
        ...
    ]
}
```

This data is passed to the component via `@include($block->view, $block->data)`, but the component does not define a corresponding prop to receive it.

### Correct Implementation

Block components should define **all** expected data properties as props using the `@props` directive:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    // Missing prop - should be added:
    'menu_items' => [],
    'guest_view' => null
])
```

### Root Cause Analysis

The error occurred because:

1. The section header blade iterates through blocks and includes each component passing data:
   ```blade
   @foreach($componentsBlocks as $block)
       @include($block->view, $block->data)
   @endforeach
   ```

2. While the `$block->data` is passed to the component, the component doesn't explicitly define all expected props

3. The component instead relies on access to hardcoded URLs and dynamic auth checking, rather than using the provided configuration data

4. This breaks component modularity and makes it impossible to configure the menu items through the JSON configuration

## Proper Solution

1. Add missing props to the component:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    'menu_items' => [],
    'guest_view' => null
])
```

2. Use the passed menu_items in the component:

```blade
@if($isLoggedIn)
    {{-- Dropdown menu for logged in user --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <!-- Button and avatar code... -->

        <div x-show="open" @click.away="open = false" class="absolute z-10 {{ $width }} {{ $alignmentClasses }} mt-2 rounded-md shadow-lg">
            <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
                @foreach($menu_items as $item)
                    @if(isset($item['type']) && $item['type'] === 'divider')
                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                    @else
                        <a href="{{ $item['url'] }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                            @if(isset($item['icon']))
                                <x-filament::icon :name="$item['icon']" class="mr-2 h-5 w-5 inline" />
                            @endif
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@else
    {{-- Use the provided guest view if available --}}
    @if($guest_view)
        @include($guest_view)
    @else
        {{-- Default login/register links --}}
        <div class="flex items-center space-x-4">
            <!-- Login/register links... -->
        </div>
    @endif
@endif
```

## Related Documentation

- [Block Components Overview](./readme.md)
- [Data Handling in Blade Components](raccolta-interfaccia.md#blade-data-handling-b1a457643a)
- [Section Architecture](../sections/readme.md)


<a id="blocks-system-5d55128280"></a>

## blocks system

Fonte `blocks-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "blocks system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "blocks system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Blocchi

## Introduzione
Il sistema di blocchi di il progetto è un'architettura modulare che permette di costruire pagine e componenti attraverso blocchi riutilizzabili. Ogni blocco è un componente Filament che genera una struttura JSON standardizzata e viene renderizzato attraverso un componente Blade dedicato.

## Architettura

### Struttura Base
```
laravel/Modules/Cms/
├── app/
│   └── Filament/
│       └── Blocks/           # Definizioni Filament dei blocchi
├── Resources/
│   └── views/
│       └── components/
│           └── blocks/       # Componenti Blade per il rendering
└── docs/
    └── blocks/              # Documentazione dei blocchi
```

### Tipi di Blocchi

1. **[NavigationBlock](../laravel/modules/cms/docs/blocks/navigation-block.md)**
   - Gestione menu di navigazione
   - Header e footer
   - Menu multilivello
   - Supporto mobile

2. **ContentBlock**
   - Testo formattato
   - Immagini e media
   - Layout flessibile

3. **FormBlock**
   - Form interattivi
   - Validazione
   - Gestione submit

## Implementazione

### 1. Definizione Blocco
```php
use Filament\Forms\Components\Builder\Block;

class CustomBlock extends Block
{
    public static function getBlockSchema(): array
    {
        return [
            // Schema del blocco
        ];
    }
}
```

### 2. Struttura JSON
```json
{
    "type": "block_type",
    "data": {
        // Dati specifici del blocco
    }
}
```

### 3. Rendering
```php
// In PageContent
public function render()
{
    return view('cms::components.blocks.' . $this->type, [
        'block' => $this->data
    ]);
}
```

## Best Practices

### 1. Struttura
- Un blocco per funzionalità
- Schema JSON consistente
- Documentazione completa
- Test automatizzati

### 2. Performance
- Ottimizzazione cache
- Lazy loading
- Minimizzazione DOM
- Asset management

### 3. Manutenibilità
- Codice pulito
- Dipendenze chiare
- Versionamento
- Backup automatici

## Links
- [Documentazione Blocchi](../laravel/Modules/Cms/docs/blocks/)
- [Gestione Contenuti](content-management.md)
- [Best Practices UI](ui-best-practices.md)

## Note
Questa documentazione è parte del sistema di documentazione di il progetto. Per dettagli specifici sui singoli blocchi, consultare la documentazione dei rispettivi moduli.
# Sistema di Blocchi

## Introduzione
Il sistema di blocchi di il progetto è un'architettura modulare che permette di costruire pagine e componenti attraverso blocchi riutilizzabili. Ogni blocco è un componente Filament che genera una struttura JSON standardizzata e viene renderizzato attraverso un componente Blade dedicato.

## Architettura

### Struttura Base
```
laravel/Modules/Cms/
├── app/
│   └── Filament/
│       └── Blocks/           # Definizioni Filament dei blocchi
├── Resources/
│   └── views/
│       └── components/
│           └── blocks/       # Componenti Blade per il rendering
└── docs/
    └── blocks/              # Documentazione dei blocchi
```

### Tipi di Blocchi

1. **[NavigationBlock](../laravel/modules/cms/project_docs/blocks/navigation-block.md)**
1. **[NavigationBlock](../laravel/modules/cms/project_docs/blocks/navigation-block.md)**
1. **[NavigationBlock](../laravel/modules/cms/project_docs/blocks/navigation-block.md)**
   - Gestione menu di navigazione
   - Header e footer
   - Menu multilivello
   - Supporto mobile

2. **ContentBlock**
   - Testo formattato
   - Immagini e media
   - Layout flessibile

3. **FormBlock**
   - Form interattivi
   - Validazione
   - Gestione submit

## Implementazione

### 1. Definizione Blocco
```php
use Filament\Forms\Components\Builder\Block;

class CustomBlock extends Block
{
    public static function getBlockSchema(): array
    {
        return [
            // Schema del blocco
        ];
    }
}
```

### 2. Struttura JSON
```json
{
    "type": "block_type",
    "data": {
        // Dati specifici del blocco
    }
}
```

### 3. Rendering
```php
// In PageContent
public function render()
{
    return view('cms::components.blocks.' . $this->type, [
        'block' => $this->data
    ]);
}
```

## Best Practices

### 1. Struttura
- Un blocco per funzionalità
- Schema JSON consistente
- Documentazione completa
- Test automatizzati

### 2. Performance
- Ottimizzazione cache
- Lazy loading
- Minimizzazione DOM
- Asset management

### 3. Manutenibilità
- Codice pulito
- Dipendenze chiare
- Versionamento
- Backup automatici

## Links
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Gestione Contenuti](content-management.md)
- [Best Practices UI](ui-best-practices.md)

## Note
Questa documentazione è parte del sistema di documentazione di il progetto. Per dettagli specifici sui singoli blocchi, consultare la documentazione dei rispettivi moduli.


<a id="blocks-836f850ff4"></a>

## blocks

Fonte `blocks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "blocks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "blocks"
issues: []
discussions: []
status: draft
~~~

</details>

https://github.com/whitecube/nova-flexible-content


https://filamentphp.com/plugins/statik-flexible-content-blocks



https://tailblocks.cc/
https://tailwindcomponents.com/
https://flowbite.com/docs/getting-started/introduction/
https://merakiui.com/
https://tailwindui.com/
https://www.tailwindtoolbox.com/
https://tw-elements.com/docs/standard/navigation/navbar/




https://freefrontend.com/tailwind-navbars/

https://preline.co/docs/mega-menu.html


<a id="blocks-system-f74bf57a9a"></a>

## blocks system

Fonte `blocks_system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "blocks system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "blocks system"
issues: []
discussions: []
module: theme
topic: blocks_system
canonical: ../../../Themes/docs/shared-components/blocks-system_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/blocks-system_1.md


<a id="bottlenecks-162feaeb51"></a>

## bottlenecks

Fonte `bottlenecks.md`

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

# Analisi Bottlenecks Modulo UI

## Performance

### Componenti
1. **Rendering**
   - Problema: Lento rendering
   - Soluzione: Lazy loading
   - Impatto: Riduzione latenza 40%

2. **State Management**
   - Problema: Troppi re-render
   - Soluzione: Memoization
   - Impatto: Miglioramento 35%

3. **Event Handling**
   - Problema: Event overhead
   - Soluzione: Event debouncing
   - Impatto: Riduzione CPU 30%

### Asset Management
1. **Bundle Size**
   - Problema: Bundle troppo grande
   - Soluzione: Code splitting
   - Impatto: Riduzione dimensione 45%

2. **Asset Loading**
   - Problema: Caricamento lento
   - Soluzione: Dynamic imports
   - Impatto: Miglioramento 40%

3. **Cache Management**
   - Problema: Cache invalidation
   - Soluzione: Version control
   - Impatto: Riduzione latenza 35%

### Filament Integration
1. **Resource Loading**
   - Problema: Caricamento lento
   - Soluzione: Lazy loading
   - Impatto: Miglioramento 40%

2. **Form Building**
   - Problema: Build form lento
   - Soluzione: Cache schema
   - Impatto: Riduzione tempo 35%

3. **Data Tables**
   - Problema: Rendering lento
   - Soluzione: Virtual scrolling
   - Impatto: Miglioramento 30%

## Memory Usage

### Component State
1. **State Storage**
   - Problema: Troppo stato
   - Soluzione: State cleanup
   - Impatto: Riduzione memoria 40%

2. **State Updates**
   - Problema: Update frequenti
   - Soluzione: Batch updates
   - Impatto: Miglioramento 35%

3. **State Persistence**
   - Problema: Persistenza overhead
   - Soluzione: Selective persistence
   - Impatto: Riduzione storage 30%

### DOM Operations
1. **DOM Updates**
   - Problema: Troppi aggiornamenti
   - Soluzione: Batch updates
   - Impatto: Miglioramento 40%

2. **DOM Queries**
   - Problema: Query frequenti
   - Soluzione: Query caching
   - Impatto: Riduzione CPU 35%

3. **DOM Events**
   - Problema: Event listeners
   - Soluzione: Event delegation
   - Impatto: Miglioramento 30%

## Development

### Build Process
1. **Asset Compilation**
   - Problema: Compilazione lenta
   - Soluzione: Incremental build
   - Impatto: Miglioramento 40%

2. **Code Generation**
   - Problema: Generazione codice
   - Soluzione: Template cache
   - Impatto: Riduzione tempo 35%

3. **Testing**
   - Problema: Test lenti
   - Soluzione: Parallel testing
   - Impatto: Miglioramento 30%

### Debugging
1. **Log Generation**
   - Problema: Log eccessivi
   - Soluzione: Log rotation
   - Impatto: Riduzione spazio 45%

2. **Error Tracking**
   - Problema: Tracking errori
   - Soluzione: Error aggregation
   - Impatto: Miglioramento 40%

3. **Performance Profiling**
   - Problema: Profiling overhead
   - Soluzione: Sampling
   - Impatto: Riduzione CPU 35%

## Riferimenti

### Documentazione
- [Laravel Performance](https://laravel.com/docs/12.x/performance)
- [Laravel Cache](https://laravel.com/docs/12.x/cache)
- [Laravel Queue](https://laravel.com/docs/12.x/queues)

### Collegamenti Interni
- [Roadmap](raccolta-storie-e-requisiti-parte-d.md#roadmap-51abe96bc4)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)
### Versione HEAD

- [Testing](raccolta-verifiche.md#testing-c7f6993de0)

### Versione Incoming

- [Testing](raccolta-verifiche.md#testing-c7f6993de0)
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](raccolta-storie-e-requisiti-parte-d.md#bottlenecks-0674073caf)
* [bottlenecks.md](../../lang/docs/bottlenecks.md)
* [bottlenecks.md](../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../media/docs/bottlenecks.md)
* [bottlenecks.md](../../media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../cms/docs/bottlenecks.md)

---


<a id="changelog-3bd14d0781"></a>

## Changelog

Fonte `changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Changelog"
module: UI
qmd: "changelog"
~~~

</details>

# Changelog

Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release.


<a id="no-obvious-comments-7e274a1ecc"></a>

## no obvious comments

Fonte `clean-code/no-obvious-comments.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "no obvious comments"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no obvious comments"
issues: []
discussions: []
status: draft
~~~

</details>

# REGOLA CRITICA: NO Commenti Ovvi nel Codice

## Principio Fondamentale
**MAI scrivere commenti che descrivono l'ovvio o ripetono quello che il codice già dice chiaramente.**

## Violazioni Identificate nel Modulo UI
Il file `TableLayoutEnum.php` contiene numerosi commenti ovvi che violano i principi Clean Code:

### Anti-Pattern Vietati
```php
// ❌ ERRORE: Commento ovvio sui case enum
/** Standard list layout with traditional table rows */
case LIST = 'list';

/** Grid layout with responsive card-based display */
case GRID = 'grid';

// ❌ ERRORE: Commento che ripete la signature del metodo
/**
 * Get the default layout type.
 *
 * @return self The default layout (LIST)
 */
public static function init(): self
{
    return self::LIST;
}

// ❌ ERRORE: Commento che ripete il nome del metodo
/**
 * Get the human-readable label for this layout.
 *
 * @return string The translated label for the layout
 */
public function getLabel(): string
```

### Pattern Corretti
```php
// ✅ CORRETTO: Nessun commento quando il codice è autoesplicativo
case LIST = 'list';
case GRID = 'grid';

public static function init(): self
{
    return self::LIST;
}

public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

## Principi Clean Code per il Modulo UI
- **Il codice deve essere autoesplicativo**
- **I commenti spiegano il PERCHÉ, mai il COSA**
- **Nomi di enum, metodi e variabili chiari eliminano la necessità di commenti**
- **Un commento ovvio è peggio di nessun commento**

## Esempi di Commenti Utili (Non Ovvi)
```php
// ✅ CORRETTO: Spiega il PERCHÉ di una scelta tecnica
// Utilizziamo match() invece di switch per garantire exhaustiveness checking
return match ($this) {
    self::LIST => __('ui::table-layout.list.label'),
    self::GRID => __('ui::table-layout.grid.label'),
};

// ✅ CORRETTO: Documenta un workaround o una limitazione
// Filament richiede un valore di default per evitare errori di hydration
public static function init(): self
{
    return self::LIST;
}
```

## Filosofia del Modulo UI
- **Filosofia**: "Il codice UI deve essere cristallino come l'interfaccia che rappresenta"
- **Politica**: "Non avrai commenti ridondanti nel tuo codice UI"
- **Religione**: "La chiarezza del codice è sacra quanto l'UX"
- **Zen**: "Silenzio eloquente è meglio di rumore visivo"

## Regola d'Oro per il Modulo UI
**"Se il commento ripete quello che il codice già dice chiaramente, ELIMINALO IMMEDIATAMENTE."**

## Applicazione Immediata
- Rimuovere tutti i commenti ovvi da `TableLayoutEnum.php`
- Auditare tutti gli altri enum e componenti UI
- Mantenere solo commenti che aggiungono valore reale

## Collegamenti
- [../../../docs/clean-code-no-obvious-comments.md](../../../../docs/clean-code-no-obvious-comments.md)
- [wizard-steps.md](raccolta-funzionalita.md#wizard-steps-fcb12f0194)
- [wizard-schema-separation.md](raccolta-funzionalita.md#wizard-schema-separation-4fb4bba859)


<a id="wizard-schema-separation-4fb4bba859"></a>

## wizard schema separation

Fonte `clean-code/wizard-schema-separation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "wizard schema separation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "wizard schema separation"
issues: []
discussions: []
module: theme
topic: wizard-schema-separation
canonical: ../../../../Themes/docs/shared-components/wizard-schema-aration.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/wizard-schema-aration.md


<a id="wizard-steps-fcb12f0194"></a>

## wizard steps

Fonte `clean-code/wizard-steps.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "wizard steps"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "wizard steps"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione degli Step nei Wizard Filament

## Collegamenti Bidirezionali
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Implementazione Corretta](../examples/correct-implementation.md)
- [Form Schema Rules](../form-schema-rules.md)

## Regola: Separazione degli Step

### ❌ NON FARE
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]),
    Forms\Components\Wizard\Step::make('step_two')
        ->schema([
            // ... schema ...
        ]),
]);
```

### ✅ FARE
```php
Forms\Components\Wizard::make([
    self::getStepOne(),
    self::getStepTwo(),
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}

protected static function getStepTwo(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_two')
        ->schema([
            // ... schema ...
        ]);
}
```

## Motivazioni

1. **Separazione delle Responsabilità**:
   - Ogni step è una unità logica indipendente
   - Migliore organizzazione del codice
   - Facilita il testing di ogni step

2. **Riusabilità**:
   - Gli step possono essere riutilizzati in altri wizard
   - Possibilità di estendere o modificare singoli step
   - Condivisione di step tra risorse diverse

3. **Manutenibilità**:
   - Codice più facile da leggere e mantenere
   - Modifiche localizzate a singoli step
   - Riduzione della complessità ciclomatica

4. **Testing**:
   - Test unitari più semplici
   - Possibilità di mockare singoli step
   - Migliore copertura dei test

5. **Estendibilità**:
   - Facile aggiungere nuovi step
   - Possibilità di override in classi figlie
   - Composizione dinamica del wizard

## Best Practices

1. **Naming**:
   - Usare nomi descrittivi per i metodi degli step
   - Prefissare con `get` i metodi degli step
   - Mantenere coerenza nel naming

2. **Organizzazione**:
   - Un metodo per ogni step
   - Raggruppare step correlati
   - Documentare lo scopo di ogni step

3. **Validazione**:
   - Validazione specifica per ogni step
   - Regole di business isolate
   - Gestione errori localizzata

## Esempi di Implementazione

```php
class DoctorResource extends XotBaseResource
{
    protected static function getPersonalInfoStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('personal_info')
            ->label('Informazioni Personali')
            ->schema([
                // ... schema ...
            ]);
    }

    protected static function getContactsStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('contacts')
            ->label('Contatti')
            ->schema([
                // ... schema ...
            ]);
    }

    public static function getFormSchemaWidget(): array
    {
        return [
            'wizard' => Forms\Components\Wizard::make([
                self::getPersonalInfoStep(),
                self::getContactsStep(),
            ]),
        ];
    }
}
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutti i wizard
2. Ogni step deve essere un metodo separato
3. I metodi degli step devono essere `protected static`
4. Mantenere la documentazione di ogni step

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/layout/wizard)
- [Best Practices Forms](../forms/best-practices.md)
- [Clean Code Guidelines](../../../../docs/clean-code.md)


<a id="cms-link-c6270110ba"></a>

## cms link

Fonte `cms-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../cms/docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../cms/docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../cms/docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../cms/docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

I componenti UI definiti in questo modulo vengono utilizzati nel frontend attraverso:

1. **Inclusione nei template Blade** - Componenti riutilizzabili
2. **Integrazione con Filament** - Componenti personalizzati per il backoffice
3. **Blocchi di contenuto** - Componenti utilizzati nei blocchi di contenuto

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [ui-link.md](../../cms/docs/ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la struttura dei componenti UI o aggiungi nuovi componenti utilizzati nel frontend.

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../xot/docs/cms-link.md)
* [cms-link.md](../../../user/docs/cms-link.md)
* [cms-link.md](../../../ui/docs/cms-link.md)
* [cms-link.md](../../../lang/docs/cms-link.md)
# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../cms/project_docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../cms/project_docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../cms/project_docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../cms/project_docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

I componenti UI definiti in questo modulo vengono utilizzati nel frontend attraverso:

1. **Inclusione nei template Blade** - Componenti riutilizzabili
2. **Integrazione con Filament** - Componenti personalizzati per il backoffice
3. **Blocchi di contenuto** - Componenti utilizzati nei blocchi di contenuto

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [ui-link.md](../../cms/project_docs/ui-link.md) nel modulo Cms.
Questo documento è collegato bidirezionalmente con [ui-link.md](../../cms/project_docs/ui-link.md) nel modulo Cms.
Questo documento è collegato bidirezionalmente con [ui-link.md](../../cms/project_docs/ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la struttura dei componenti UI o aggiungi nuovi componenti utilizzati nel frontend.

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../xot/project_docs/cms-link.md)
* [cms-link.md](../../../user/project_docs/cms-link.md)
* [cms-link.md](../../../ui/project_docs/cms-link.md)
* [cms-link.md](../../../lang/project_docs/cms-link.md)


<a id="cms-link-d6b9e1b227"></a>

## cms link

Fonte `cms_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#frontoffice-7cbe5b69bf) - Documentazione completa sul frontend
- [Componenti Blade](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#components-000ec40866) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../Cms/docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-b.md#filament-d8de7d19cd) - Integrazione con Filament
- [Documentazione Frontend](../../Cms/project_docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../Cms/project_docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../Cms/project_docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../Cms/project_docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

I componenti UI definiti in questo modulo vengono utilizzati nel frontend attraverso:

1. **Inclusione nei template Blade** - Componenti riutilizzabili
2. **Integrazione con Filament** - Componenti personalizzati per il backoffice
3. **Blocchi di contenuto** - Componenti utilizzati nei blocchi di contenuto

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [ui-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-f.md#ui-link-b30d0fded1) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la struttura dei componenti UI o aggiungi nuovi componenti utilizzati nel frontend.

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/docs/cms-link.md)
* [cms-link.md](../../../User/docs/cms-link.md)
* [cms-link.md](../../../UI/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Xot/project_docs/cms-link.md)
* [cms-link.md](../../../User/project_docs/cms-link.md)
* [cms-link.md](../../../UI/project_docs/cms-link.md)
* [cms-link.md](../../../Lang/project_docs/cms-link.md)


<a id="completion-status-0650aa3402"></a>

## UI: cosa manca per completare

Fonte `completion-status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: cosa manca per completare"
type: status
module: UI
updated: 2026-10-28
repository: "https://github.com/provtv/base_ptv_fila5_mono"
github_issue: "https://github.com/provtv/base_ptv_fila5_mono/issues"
github_discussion: "https://github.com/provtv/base_ptv_fila5_mono/discussions"
related:
  - ../../Xot/docs/project-completion-status.md
~~~

</details>

# UI: cosa manca per completare

Fotografia misurata il 2026-10-28 (sola lettura). Si rigenera con gli stessi controlli: story nel frontmatter,
PHPStan livello 10, blade troncate, traduzioni, test. Riepilogo di progetto: `Modules/Xot/docs/project-completion-status.md`.

## Indicatori

| Indicatore | Valore |
|---|---|
| File PHP in `app/` | 120 |
| Errori PHPStan livello 10 | 0 |
| Blade (troncate in testa) | 295 (0) |
| File di test (`*Test.php`) | 49 |
| TODO/FIXME nel codice | 2 |
| Traduzioni it / en (solo in it) | 91 / 39 (52) |
| Story/epic BMAD (aperte) | 22 (13) |

## Problemi noti e prossimi passi

Nessun problema bloccante emerso dai controlli del 2026-10-28 oltre agli indicatori sopra e alle story aperte.

Problemi trasversali (valgono per tutto il progetto): vedi `project-completion-status.md` in Xot.

## Story aperte (per stato)

| Stato | Story |
|---|---|
| in_progress | [Fix PHPStan Level 10 Errors in UI Module](docs/bmad/stories/1.4-phpstan-ui-fixes.story.md) |
| in_progress | [Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)](docs/bmad/stories/group-column-type-enum-getlabel-fix.story.md) |
| in-progress | [UI: resolve git conflict markers in the gap closer test](docs/stories/resolve-conflict-markers-ui.story.md) |
| review | [App header: crash per ospiti e UX di accesso](docs/bmad/stories/app-header-guest-ux.story.md) |
| review | [UI: README/contributing marker + md uppercase in root](docs/bmad/stories/root-hygiene-conflict-markers.story.md) |
| ready-for-dev | [UI: baseline BMAD e analisi completa](docs/bmad/stories/module-bmad-audit.story.md) |
| ready-for-dev | [UI: contratto Filament, ritiro del Toast Livewire e copie risorte](docs/stories/ui-filament-contract-and-livewire-retire.story.md) |
| ready-for-dev | [UI Module BMAD Setup](docs/stories/ui-module-bmad-setup.story.md) |
| todo | [Cookiebar visual audit and accessibility compliance](docs/stories/cookiebar-visual-audit.story.md) |
| backlog | [Continuazione domani](docs/bmad/stories/continuazione-domani.story.md) |
| backlog | [Componenti riusabili per card contenuti](docs/stories/inbound-content-cards.story.md) |
| active | [Story: componenti riutilizzabili schema.org](docs/bmad/stories/schema-org-reusable-components.story.md) |
| partial | [Riordino della docs del modulo UI](docs/stories/docs-organization-ui.story.md) |


<a id="conflicts-28e786b733"></a>

## conflicts

Fonte `conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflicts"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflicts"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti - UI

## File modificati

## Decisioni adottate


<a id="conflitti-merge-risolti-5ceb89afd9"></a>

## conflitti merge risolti

Fonte `conflitti-merge-risolti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflitti merge risolti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflitti merge risolti"
issues: []
discussions: []
status: draft
~~~

</details>

# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti ([DATE])

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2. PATHS_AND_ASSETS.md

**Problema:** Conflitto tra la versione HEAD che conteneva un avviso importante sulla posizione corretta dei componenti UI condivisi e una sezione dettagliata sulle regole per i componenti Blade UI, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con l'avviso importante e la sezione sulle regole, poiché forniscono informazioni cruciali per evitare errori comuni nella gestione dei componenti UI.

**Motivazione:** Queste informazioni sono essenziali per garantire la corretta implementazione dell'architettura modulare e prevenire problemi di rendering, override errati e difficoltà di manutenzione.

### 3. README.md

**Problema:** Conflitto nella sezione Best Practices, con la versione HEAD che non conteneva questa sezione e la versione del branch che la includeva con informazioni dettagliate sulla gestione delle rotte, dei controller e dei componenti.

**Soluzione:** Mantenuta la versione del branch con la sezione Best Practices completa, poiché fornisce linee guida importanti per lo sviluppo coerente del modulo.

**Motivazione:** Le best practices documentate sono fondamentali per garantire la coerenza e la qualità del codice, specialmente in un'architettura modulare complessa.

### 4. module.json (Blog e Cms)

**Problema:** Conflitti nelle descrizioni dei moduli, con la versione HEAD che aveva descrizioni vuote e la versione del branch che conteneva descrizioni dettagliate.

**Soluzione:** Mantenute le descrizioni dettagliate della versione del branch, poiché forniscono informazioni utili sullo scopo e le funzionalità dei moduli.

**Motivazione:** Descrizioni chiare e complete nei file di configurazione dei moduli migliorano la documentazione e facilitano la comprensione dell'architettura del sistema.

### 5. composer.json (Comment)

**Problema:** Conflitti nella configurazione dell'autoloading e degli script, con differenze nella struttura e nei namespace.

**Soluzione:** Adottata la configurazione più completa e aggiornata, mantenendo tutti i namespace necessari e correggendo la configurazione degli script.

**Motivazione:** Una configurazione corretta dell'autoloading è essenziale per il funzionamento del modulo e per la corretta integrazione con il resto del sistema.

## Strategia Generale di Risoluzione

La strategia adottata per la risoluzione dei conflitti si è basata sui seguenti principi:

1. **Priorità alla funzionalità:** Mantenere sempre la versione che garantisce il corretto funzionamento del sistema
2. **Completezza della documentazione:** Preservare la documentazione più dettagliata e informativa
3. **Coerenza architetturale:** Assicurare che le soluzioni rispettino l'architettura modulare del sistema
4. **Manutenibilità:** Favorire le versioni che facilitano la manutenzione futura del codice
5. **Integrazione:** Quando possibile, integrare le informazioni di entrambe le versioni per massimizzare il valore

## Decisione Architetturale
Questa documentazione integra le informazioni sui conflitti risolti, fornendo dettagli sui problemi, le soluzioni adottate e le motivazioni, per mantenere la memoria storica delle scelte e facilitare la comprensione dell'evoluzione del sistema.

## Backlink
- [Torna a docs/links.md](../../../../../docs/links.md)
- [Vedi anche: UI/docs/README.md](./readme.md)
- [Vedi anche: Xot/docs/README.md](../../xot/docs/readme.md)
- [Vedi anche: Blog/docs/README.md](../../blog/docs/readme.md)
- [Vedi anche: Cms/docs/README.md](../../cms/docs/readme.md)
- [Vedi anche: Comment/docs/README.md](../../comment/docs/readme.md)
# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti ([DATE])

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2. PATHS_AND_ASSETS.md

**Problema:** Conflitto tra la versione HEAD che conteneva un avviso importante sulla posizione corretta dei componenti UI condivisi e una sezione dettagliata sulle regole per i componenti Blade UI, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con l'avviso importante e la sezione sulle regole, poiché forniscono informazioni cruciali per evitare errori comuni nella gestione dei componenti UI.

**Motivazione:** Queste informazioni sono essenziali per garantire la corretta implementazione dell'architettura modulare e prevenire problemi di rendering, override errati e difficoltà di manutenzione.

### 3. README.md

**Problema:** Conflitto nella sezione Best Practices, con la versione HEAD che non conteneva questa sezione e la versione del branch che la includeva con informazioni dettagliate sulla gestione delle rotte, dei controller e dei componenti.

**Soluzione:** Mantenuta la versione del branch con la sezione Best Practices completa, poiché fornisce linee guida importanti per lo sviluppo coerente del modulo.

**Motivazione:** Le best practices documentate sono fondamentali per garantire la coerenza e la qualità del codice, specialmente in un'architettura modulare complessa.

### 4. module.json (Blog e Cms)

**Problema:** Conflitti nelle descrizioni dei moduli, con la versione HEAD che aveva descrizioni vuote e la versione del branch che conteneva descrizioni dettagliate.

**Soluzione:** Mantenute le descrizioni dettagliate della versione del branch, poiché forniscono informazioni utili sullo scopo e le funzionalità dei moduli.

**Motivazione:** Descrizioni chiare e complete nei file di configurazione dei moduli migliorano la documentazione e facilitano la comprensione dell'architettura del sistema.

### 5. composer.json (Comment)

**Problema:** Conflitti nella configurazione dell'autoloading e degli script, con differenze nella struttura e nei namespace.

**Soluzione:** Adottata la configurazione più completa e aggiornata, mantenendo tutti i namespace necessari e correggendo la configurazione degli script.

**Motivazione:** Una configurazione corretta dell'autoloading è essenziale per il funzionamento del modulo e per la corretta integrazione con il resto del sistema.

## Strategia Generale di Risoluzione

La strategia adottata per la risoluzione dei conflitti si è basata sui seguenti principi:

1. **Priorità alla funzionalità:** Mantenere sempre la versione che garantisce il corretto funzionamento del sistema
2. **Completezza della documentazione:** Preservare la documentazione più dettagliata e informativa
3. **Coerenza architetturale:** Assicurare che le soluzioni rispettino l'architettura modulare del sistema
4. **Manutenibilità:** Favorire le versioni che facilitano la manutenzione futura del codice
5. **Integrazione:** Quando possibile, integrare le informazioni di entrambe le versioni per massimizzare il valore

## Decisione Architetturale
Questa documentazione integra le informazioni sui conflitti risolti, fornendo dettagli sui problemi, le soluzioni adottate e le motivazioni, per mantenere la memoria storica delle scelte e facilitare la comprensione dell'evoluzione del sistema.

## Backlink
- [Torna a docs/links.md](../../../../../docs/links.md)
- [Vedi anche: UI/docs/README.md](./readme.md)
- [Vedi anche: Xot/docs/README.md](../../xot/docs/readme.md)
- [Vedi anche: Blog/docs/README.md](../../blog/docs/readme.md)
- [Vedi anche: Cms/docs/README.md](../../cms/docs/readme.md)
- [Vedi anche: Comment/docs/README.md](../../comment/docs/readme.md)


<a id="convenzioni-naming-campi-d3fb5dad2d"></a>

## convenzioni naming campi

Fonte `convenzioni-naming-campi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "convenzioni naming campi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "convenzioni naming campi"
issues: []
discussions: []
status: draft
~~~

</details>

# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../best-practices.md)
- [Errori Comuni UI](../filament-components-errors.md)
- [Implementazione Corretta](../examples/correct-implementation.md)

## Campi Nome e Cognome

### ❌ NON FARE
```php
TextInput::make('name')  // ❌ Ambiguo: potrebbe essere solo nome o nome completo
TextInput::make('surname')
```

### ✅ FARE - Caso 1: Campi Separati
```php
TextInput::make('first_name')  // ✅ Chiaro: solo nome
TextInput::make('last_name')   // ✅ Chiaro: solo cognome
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../../docs/database/best-practices.md)
- [Convenzioni API](../../../../docs/api/convenzioni.md)
## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](../../../../../docs/convenzioni-naming-campi.md)
# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../best-practices.md)
- [Errori Comuni UI](../filament-components-errors.md)
- [Implementazione Corretta](../examples/correct-implementation.md)

## Campi Nome e Cognome

### ❌ NON FARE
```php
TextInput::make('name')  // ❌ Ambiguo: potrebbe essere solo nome o nome completo
TextInput::make('surname')
```

### ✅ FARE - Caso 1: Campi Separati
```php
TextInput::make('first_name')  // ✅ Chiaro: solo nome
TextInput::make('last_name')   // ✅ Chiaro: solo cognome
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/project_docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../../docs/project/database/best-practices.md)
- [Convenzioni API](../../../../docs/project/api/convenzioni.md)
## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](../../../../../docs/project/convenzioni-naming-campi.md)
- [Documentazione Filament Forms](https://filamentphp.com/project_docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../../docs/project/database/best-practices.md)
- [Convenzioni API](../../../../docs/project/api/convenzioni.md)


<a id="convenzioni-naming-campi-48e89af1fc"></a>

## convenzioni naming campi

Fonte `convenzioni_naming_campi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "convenzioni naming campi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "convenzioni naming campi"
issues: []
discussions: []
status: draft
~~~

</details>

# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)

## Campi Nome e Cognome

### ❌ NON FARE
```php
TextInput::make('name')  // ❌ Ambiguo: potrebbe essere solo nome o nome completo
TextInput::make('surname')
```

### ✅ FARE - Caso 1: Campi Separati
```php
TextInput::make('first_name')  // ✅ Chiaro: solo nome
TextInput::make('last_name')   // ✅ Chiaro: solo cognome
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/text-input)

## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)


<a id="custom-404-page-1ac71ebd26"></a>

## Custom 404 Page

Fonte `custom-404-page.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page"
issues: []
discussions: []
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/docs/custom-404-page/)
### Versione HEAD

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../gdpr/docs/custom-404-page.md)
* [custom-404-page.md](../../../xot/docs/custom-404-page.md)
* [custom-404-page.md](../../../ui/docs/custom-404-page.md)
* [custom-404-page.md](../../../tenant/docs/it/custom-404-page.md)
* [custom-404-page.md](../../../cms/docs/custom-404-page.md)

### Versione Incoming

---
---
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
### Versione HEAD

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../gdpr/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../xot/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../ui/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../tenant/project_docs/it/custom-404-page.md)
* [custom-404-page.md](../../../cms/project_docs/custom-404-page.md)

### Versione Incoming

---


<a id="custom-404-page-a87230b72f"></a>

## Custom 404 Page

Fonte `custom_404_page.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page"
issues: []
discussions: []
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/docs/custom-404-page/)
### Versione HEAD


## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../Gdpr/docs/custom-404-page.md)
* [custom-404-page.md](../../../Xot/docs/custom-404-page.md)
* [custom-404-page.md](../../../UI/docs/custom-404-page.md)
* [custom-404-page.md](../../../Tenant/docs/it/custom-404-page.md)
* [custom-404-page.md](../../../Cms/docs/custom-404-page.md)
* [custom-404-page.md](../../../Gdpr/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Xot/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../UI/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Tenant/project_docs/it/custom-404-page.md)
* [custom-404-page.md](../../../Cms/project_docs/custom-404-page.md)


### Versione Incoming


---


<a id="customizing-your-site-4eb0abbdbe"></a>

## Customizing Your Site

Fonte `customizing-your-site.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site"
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
* [customizing-your-site.md](../../../gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../ui/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../cms/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../gdpr/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../xot/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../ui/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../tenant/docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../cms/docs/customizing-your-site.md)

### Versione Incoming

---
---
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
---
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
* [customizing-your-site.md](../../../gdpr/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../xot/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../ui/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../tenant/docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../cms/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../ui/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../cms/project_docs/customizing-your-site.md)

### Versione Incoming

---


<a id="customizing-your-site-89c1819554"></a>

## customizing your site

Fonte `customizing_your_site.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "customizing your site"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site"
issues: []
discussions: []
module: theme
topic: customizing_your_site
canonical: ../../../Themes/docs/shared-components/customizing-your-site_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/customizing-your-site_1.md


<a id="aliases-removed-0e2821cd70"></a>

## Alias/superseded rimossi

Fonte `digests/aliases-removed.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
~~~

</details>

# Alias/superseded rimossi

Rimossi 4 stub alias/superseded:

- `adr/id-column-mandatory-on-tables.md`
- `adr/optional-cms-delegation-for-block-data.md`
- `llm-wiki/agents.md`
- `wiki/rules/index.md`


<a id="archive-archive-8237e64f1e"></a>

## Digest archive

Fonte `digests/archive-archive.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Digest archive"
type: digest
status: active
qmd: "digest ceiling 100 archive-archive"
~~~

</details>

# Digest archive

Sorgenti fuse da `archive/` (35 file):

- `archive/mcp-integration.md` — Integrazione dei Server MCP con il Modulo UI
- `archive/flags-components-2.md` — Componenti SVG Bandiere nel Modulo UI
- `archive/filament-4x-upgrade-report.md` — Rapporto Aggiornamento Filament 4.x - Modulo UI
- `archive/filament-components-usage-2.md` — Utilizzo dei Componenti Filament
- `archive/filament-blade-components-usage.md` — Utilizzo dei Componenti Blade di Filament
- `archive/struttura-themes-folio-2.md` — Struttura Themes e Folio in SaluteOra
- `archive/bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025
- `archive/mcp-integration-2.md` — Integrazione dei Server MCP con il Modulo UI
- `archive/phpstan-level-10-cleanup.md` — PHPStan Level 10 Cleanup Session - 2025-11-06
- `archive/paths-and-assets.md` — AVVISO IMPORTANTE (2025-05-13)
- `archive/paths-and-assets-2.md` — AVVISO IMPORTANTE (2025-05-13)
- `archive/navigation-components.md` — Componenti di Navigazione
- `archive/architecture-rules-2.md` — Regole Architetturali
- `archive/components-guide-2.md` — Guida ai Componenti UI
- `archive/filament-v4-theme-upgrade.md` — Filament v4 Theme Upgrade Guide - Modulo UI
- `archive/public-resources-management.md` — Gestione delle Risorse Pubbliche
- `archive/components-guide.md` — Guida ai Componenti UI
- `archive/flags-components.md` — Componenti SVG Bandiere nel Modulo UI
- `archive/public-resources-management-2.md` — Gestione delle Risorse Pubbliche
- `archive/phpstan-level-10-compliance.md` — PHPStan Level 10 Compliance - UI Module
- `archive/architecture-rules.md` — Regole Architetturali
- `archive/filament-4x-upgrade.md` — Filament 4.x Upgrade - Modulo UI
- `archive/navigation-components-2.md` — Componenti di Navigazione
- `archive/struttura-themes-folio.md` — Struttura Themes e Folio in Quaeris
- `archive/filament-components-usage.md` — Utilizzo dei Componenti Filament
- `archive/filament-blade-components-usage-2.md` — Utilizzo dei Componenti Blade di Filament
- `archive/strict-types-implementation.md` — Implementazione di strict_types nel Modulo UI
- `archive/filament-dropdown-avatar-usage.md` — Utilizzo dei Componenti Filament Dropdown e Avatar
- `archive/mcp-server-recommended.md` — MCP Server Consigliati per il Modulo UI
- `archive/widget-optimization.md` — Ottimizzazioni Widget - Modulo UI
- `archive/filament-pages-refactoring.md` — Filament Pages Refactoring - UI Module
- `archive/phpstan-corrections-summary.md` — PHPStan Corrections - Modulo UI
- `archive/getting-started.md` — getting-started
- `archive/inline-date-picker.md` — InlineDatePicker Component
- `archive/filament-dropdown-avatar-components.md` — Componenti Dropdown, Avatar e Loading Indicator di Filament


<a id="archive-parcheggio-2c628b6062"></a>

## Digest parcheggio

Fonte `digests/archive-parcheggio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
~~~

</details>

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (1 file):

- `parcheggio/README.md` — File parcheggiati — UI


<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (26 file):

- `raw/index.md` — Raw Sources — UI
- `raw/root-import/custom-firm-fields-1.md` — custom-firm-fields-1
- `raw/root-import/global-search-1.md` — global-search-1
- `raw/root-import/flip-cards-1.md` — flip-cards-1
- `raw/root-import/eav-1.md` — eav-1
- `raw/root-import/media-1.md` — media-1
- `raw/root-import/changelog-1.md` — Changelog
- `raw/root-import/ubuntu-1.md` — ubuntu-1
- `raw/root-import/theme-1.md` — theme-1
- `raw/root-import/chunk-1.md` — chunk-1
- `raw/root-import/filament-1.md` — filament-1
- `raw/root-import/blocks-1.md` — blocks-1
- `raw/root-import/api-1.md` — api-1
- `raw/root-import/qrcode-1.md` — qrcode-1
- `raw/root-import/navbar-1.md` — navbar-1
- `raw/root-import/megamenu-1.md` — megamenu-1
- `raw/root-import/widgets-1.md` — widgets-1
- `raw/root-import/effetcts-1.md` — effetcts-1
- `raw/root-import/carousel-slider-1.md` — carousel-slider-1
- `raw/root-import/custom-theme-1.md` — custom-theme-1
- `raw/root-import/changelog-2.md` — Changelog
- `raw/root-import/page-builder-1.md` — page-builder-1
- `raw/root-import/ratings-1.md` — ratings-1
- `raw/root-import/links-1.md` — links-1
- `raw/root-import/tailwind-themes-1.md` — tailwind-themes-1
- `raw/root-import/ci-1.md` — ci-1


<a id="archive-root-md-files-0f89cbf4ec"></a>

## Digest root-md-files

Fonte `digests/archive-root-md-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-md-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-md-files"
~~~

</details>

# Digest root-md-files

Sorgenti fuse da `root-md-files/` (2 file):

- `root-md-files/changelog.md` — Changelog
- `root-md-files/architecture.md` — $MOD Architecture


<a id="archive-root-txt-files-0d913cd58f"></a>

## Digest root-txt-files

Fonte `digests/archive-root-txt-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-txt-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-txt-files"
~~~

</details>

# Digest root-txt-files

Sorgenti fuse da `root-txt-files/` (30 file):

- `root-txt-files/page-builder.md` — Page builder — risorse esterne
- `root-txt-files/tailwind-themes.md` — Tailwind themes — risorse esterne
- `root-txt-files/theme.md` — Theme — risorse esterne
- `root-txt-files/navbar.md` — Navbar — risorse esterne
- `root-txt-files/media.md` — Media — risorse esterne
- `root-txt-files/global-search-2.md` — Global search — risorse esterne
- `root-txt-files/api.md` — Appendice — contenuto migrato
- `root-txt-files/page-builder-2.md` — Page builder — risorse esterne
- `root-txt-files/custom-theme-2.md` — custom-theme-2
- `root-txt-files/flip-cards-2.md` — Flip cards — risorse esterne
- `root-txt-files/flip-cards.md` — Flip cards — risorse esterne
- `root-txt-files/ratings.md` — Appendice — contenuto migrato
- `root-txt-files/ubuntu.md` — ubuntu
- `root-txt-files/carousel-slider-2.md` — Carousel slider — risorse esterne
- `root-txt-files/global-search.md` — Global search — risorse esterne
- `root-txt-files/widgets.md` — Widgets — risorse esterne
- `root-txt-files/tailwind-themes-2.md` — Tailwind themes — risorse esterne
- `root-txt-files/filament.md` — Filament — risorse esterne
- `root-txt-files/eav.md` — Eav — risorse esterne
- `root-txt-files/qrcode.md` — Qrcode — risorse esterne
- `root-txt-files/effetcts.md` — Effetcts — risorse esterne
- `root-txt-files/custom-firm-fields-2.md` — Custom firm fields — risorse esterne
- `root-txt-files/ci.md` — Appendice — contenuto migrato
- `root-txt-files/chunk.md` — Chunk — risorse esterne
- `root-txt-files/megamenu.md` — Megamenu — risorse esterne
- `root-txt-files/blocks.md` — Blocks — risorse esterne
- `root-txt-files/carousel-slider.md` — Carousel slider — risorse esterne
- `root-txt-files/links.md` — Appendice — contenuto migrato
- `root-txt-files/custom-firm-fields.md` — Custom firm fields — risorse esterne
- `root-txt-files/custom-theme.md` — custom-theme


<a id="documenti-condensati-a67bf47cb7"></a>

## Documenti condensati

Fonte `digests/documenti-condensati.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Documenti condensati"
type: digest
status: active
qmd: "documenti condensati tetto 100 md"
~~~

</details>

# Documenti condensati

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show a8166970f0ba:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Stub — superseded

`adr/id-column-mandatory-on-tables.md` · superseded by ADR-0002 · 2026-11-25

Canonical ADR: 0002-idcolumn-mandatory-on-tables.md.

This unnumbered path is kept only as a pointer. New ADRs must use basename `NNNN-slug.md` (see README).


## UI Module - Architecture Guide (2025)

`architecture-archive-1.md`

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

**Table of Contents**

1. Module Overview
2. Key Components […]

## UI Module - Architecture Guide (2025)

`architecture-archive-2.md`

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

**Table of Contents**

1. Module Overview
2. Key Components […]

## UI quality gate audit 2026-11-05

`audits/quality-gates.md`

Conditional tenant-default tests use PHPUnit's supported skip API and remain
explicit about why the fixture cannot be observed in a tenant-configured run.


## Audit approfondito modulo UI

`bmad/audits/ui-audit.md` · review · 2026-11-16

**Scopo (il perché)**

UI è il **vocabolario visivo condiviso**: la stessa cosa ha lo stesso aspetto e comportamento
in tutti i moduli (colonne, widget, layout tabella, blocchi, icone). Non ha dominio HR e non […]

## Documentation

`bmad/readme-variante-del-modulo.md` · active · 2026-10-06


> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso […]

## FullCalendar Component for Filament

`components/legacy/full-calendar.md`

**Introduction**
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCal […]

## Utilizzo dei Componenti Filament Dropdown e Avatar

`filament-dropdown-avatar-usage-1.md`

**Collegamenti correlati**
- README modulo UI
- Utilizzo Componenti Filament […]

## Errore: Metodo `buttonLabel()` su FileUpload di Filament

`filament-error-fileupload-buttonlabel-1.md`

**Descrizione**
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

**Componenti coinvolti**
- `FileUpload` **(non supporta)** […]

## Errore: Metodo `icon()` su FileUpload di Filament

`filament-error-fileupload-icon-1.md`

**Descrizione**
Il metodo `icon()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. Tentare di utilizzarlo genera un errore fatale.

**Componenti coinvolti**
- `FileUpload` **(non supporta)** […]

## Errore UI: Uso di `prefixIcon` su FileUpload di Filament

`filament-error-fileupload-prefixicon-1.md`

**Descrizione**
Nel codice di un modulo è stato usato il metodo `prefixIcon` sul componente `Filament\Forms\Components\FileUpload`.

```php
FileUpload::make('certification')->prefixIcon('heroicon-o-document-text')
``` […]

## FileUpload Component in Filament

`filament-fileupload-1.md`

**Metodi Disponibili**

**Configurazione Base**
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents') […]
```

## Componenti FileUpload in Filament

`filament-fileupload-components-1.md`

**Errore Comune: prefixIcon**
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i compone […]

## Struttura delle Filament Resources

`filament-resources-structure-1.md`

**Panoramica**
Questo documento descrive la struttura e l'organizzazione delle Filament Resources nel progetto il progetto, con particolare attenzione all'integrazione con il modulo Xot.

**Struttura Base […]**

## Filament VSCode Extension

`filament-vscode-1.md`

**Panoramica**

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

**Caratteristiche**

**1. Snippets**

**Form Components […]**

## Componenti SVG Bandiere nel Modulo UI

`flags-components-1.md`

**Collegamenti correlati**
- Documentazione centrale
- Collegamenti documentazione
- Documentazione UI […]

## Componenti Form

`form-components-1.md`

**Introduzione**

I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.

**Componenti Disponibili**

**InlineDatePicker […]**

## Getting Started

`getting-started-1.md`

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go. […]

## Headroom - Modulo UI

`headroom/README.md` · 2026-08-02

Usare la configurazione Headroom comune del progetto quando si lavora su UI.

**Comandi**

```bash
headroom mcp status
headroom doctor
headroom savings
headroom perf --hours 24
```

**Regole […]**

## IconStateSplitColumn Implementation

`iconstatesplitcolumn-implementation-1.md`

**Overview**

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an […]

## Collegamento alle Traduzioni del Modulo UI

`lang-link-1.md`

Questo modulo utilizza le traduzioni centralizzate nella cartella Lang.

Consulta la documentazione delle traduzioni:
- Introduzione alle Traduzioni […]

## Struttura dei Temi

`layouts-and-themes-1.md`


**Versione HEAD**

**Posizionamento Corretto dei Temi**

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella di […]

## naming conventions 1

`naming-conventions-1.md`


**Collegamenti tra versioni di naming-conventions.md**
* naming-conventions.md
* naming-conventions.md […]

## Regole di Naming nei Moduli

`naming-rules-1.md`

**Regola: No Nomi Specifici dell'Applicazione**

**Motivazione**
I moduli devono essere generici e riutilizzabili. L'uso di nomi specifici dell'applicazione (come "il progetto") nella documentazione dei moduli: […]

## Componenti di Navigazione

`navigation-components-1.md`

**Indice**
- Panoramica
- Componenti Disponibili
- Gestione dell'Autenticazione
- Localizzazione […]

## AVVISO IMPORTANTE (2025-05-13)

`paths-and-assets-1.md`

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di qu […]

## Miglioramenti PHPMD e PHP Insights - Modulo UI - Aggiornamento Finale

`phpmd-improvements.md`

**Riepilogo Correzioni Completate**

**Problemi Critici Risolti**

**1. CyclomaticComplexity Ridotta**

**IconStateColumn::configureIconCallbacks()**: Da 10 → <10
- Estratta logica in metodi separati: […]

## PHPStan Level 10 Compliance Status

`phpstan-compliance-status.md` · 2026-11-17

**Status**: ✅ FULLY COMPLIANT (0 errors)

**Summary**
The UI module is fully compliant with PHPStan Level max. Ultimo round (2026-11-17): 14 errori live `view-string` azzerati; dettaglio in [wiki/troubleshooting/phpstan-f […]

## PHPStan Compliance - UI Module

`phpstan-compliance.md`

**Status: ✅ FULLY COMPLIANT**

**PHPStan Level:** 9 (Maximum)
**Files Analyzed:** 237
**Errors Found:** 0

**Compliance Summary**

The UI module is fully compliant with PHPStan level 10 analysis, demonstrating: […]

## Correzioni PHPStan Completate - Gennaio 2025

`phpstan-corrections-final.md`

**Riepilogo Finale**

✅ **Tutti gli errori PHPStan corretti** - 0 errori in tutti i moduli

**Correzioni Applicate**

**1. GetAllIconsAction.php**

**Problemi risolti**: […]

## phpstan-corrections-gennaio (alias)

`phpstan-corrections-gennaio.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-corrections.md.


## phpstan-corrections-january- (alias)

`phpstan-corrections-january-.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-corrections.md.


## phpstan-corrections-january (alias)

`phpstan-corrections-january.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-corrections.md.


## PHPStan Corrections - UI Module - Gennaio 2026

`phpstan-corrections-renamed.md`

**Status**: ✅ COMPLETATO
**Errori corretti**: Da 4 a 0

**File corretti**

**1. app/Actions/Icon/GetAllIconsAction.php**

**Problema**: Import duplicato di `SplFileInfo` (righe 12 e 13) […]

## PHPStan Corrections - Modulo UI

`phpstan-corrections-summary.md`

**Data:** 17 Agosto 2025
**Risultato:** ✅ **COMPLETATO** - Risolti 147/182 errori (80% miglioramento)

**📊 Risultati**

- **Errori iniziali:** 182
- **Errori risolti:** 147
- **Errori rimanenti:** 35 […]

## PHPStan Corrections - Modulo UI

`phpstan-corrections.md`

**Data:** 17 Agosto 2025
**Risultato:** ✅ **COMPLETATO** - Risolti 147/182 errori (80% miglioramento)

**📊 Risultati**

- **Errori iniziali:** 182
- **Errori risolti:** 147
- **Errori rimanenti:** 35 […]

## Strategia Correzione Errori PHPStan - RadioBadge.php

`phpstan-error-analysis-strategy.md`

**File**: `app/Filament/Forms/Components/RadioBadge.php`
**Errori**: 3

**🔍 Analisi Approfondita Errori**

**Errore #1: PHPDoc Parse Error (Line 24)**

**Messaggio PHPStan**:
```
PHPDoc tag @return has invalid value […]
```

## Analisi Errori PHPStan - Modulo UI

`phpstan-error-analysis.md`

**Modulo**: UI
**Livello PHPStan**: max
**Status**: ✅ Corretto (0 errori)

**📊 Risultati PHPStan**

**Comando eseguito**: `./vendor/bin/phpstan analyse Modules/UI --memory-limit=-1`
**Livello**: max […]

## PHPStan Errori LocationSelector - Analisi e Correzione

`phpstan-errors-locationselector.md`

**Problema Identificato**

Il componente `LocationSelector` presenta errori PHPStan livello 10:

1. **Classe non trovata**: `Modules\Geo\Models\Comune` non esiste […]

## PHPStan Errors Resolution Guide — UI Module

`phpstan-errors-resolution.md`

**Date**: 2026-07-08
**PHPStan Level**: 10
**Status**: 2 errors identified, 1 actionable

**Error Summary**

**1. HasTableLayoutPage Trait — False Positive (Not Actionable)**

**Error**:
``` […]
```

## PHPStan Level 10 Errors Roadmap - UI Module

`phpstan-errors-roadmap.md`

**Modulo**: UI
**Livello PHPStan**: 10
**Status**: 🧘 **IN ANALISI**

---

**📊 Errori Identificati**

**Totale Errori: 3**

1. **`app/Filament/Forms/Components/IconPicker.php`** (Linea 40) […]

## Correzioni PHPStan Livello 7 - Modulo UI

`phpstan-fixes-1.md`

Questo documento traccia gli errori PHPStan di livello 7 identificati nel modulo UI e le relative soluzioni implementate.

**Errori Identificati**

**1. Errori in TableLayoutToggleTableAction.php**

``` […]
```

## phpstan-fixes-gennaio (alias)

`phpstan-fixes-gennaio.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-fixes.md.


## phpstan-fixes-january (alias)

`phpstan-fixes-january.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-fixes.md.


## phpstan-fixes-november (alias)

`phpstan-fixes-november.md` · superseded · 2026-11-24

Contenuto consolidato in ./phpstan-fixes.md.


## PHPStan Fixes Summary - UI and Xot Modules

`phpstan-fixes-summary.md`

**Overview**

This document summarizes the comprehensive PHPStan error fixes applied to the UI and Xot modules to resolve type safety issues and improve code reliability.

**Issues Identified and Resolved […]**

## Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)

`phpstan-fixes.md` · 2025

Questo documento traccia l'audit di qualità e le correzioni basate sulla "PHPStan Code Quality Guide - Laraxot".

**Obiettivi Gennaio 2026**
- **PHPStan Level 10**: Compliance totale (0 errori). […]

## PHPStan Level 10 Cleanup Session - [DATE]

`phpstan-level-10-cleanup.md`

**Executive Summary**

- Session precedente ([DATE]): ✅ zero errori PHPStan Level 10.
- Nuova esecuzione ([DATE]): ⚠️ rilevato 1 parse error in `UI/app/Filament/Blocks/Title.php` (`unexpected EOF`). […]

## PHPStan Level 10 Compliance - UI Module

`phpstan-level-10-compliance.md`

**Ultimo aggiornamento**: [DATE]
**Status**: ✅ Completamente conforme a PHPStan Level 10

**📊 Stato Corrente**
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: [DATE] […]

## PHPStan Level 10 Comprehensive Bugfixes

`phpstan-level10-bugfixes-comprehensive.md`

**Problema Generale**
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot. […]

## Correzione Namespace nel Modulo UI

`phpstan-namespace-correction.md`

**Problema Identificato**
L'analisi PHPStan ha rilevato un errore nel namespace del modulo UI. Il namespace attuale è:
```php
namespace Modules\UI\app\Actions;
```

Mentre dovrebbe essere:
```php […]
```

## PHPStan Level 10 - Pattern Riutilizzabili

`phpstan-patterns.md`

> **Modulo**: UI
> **Scopo**: Pattern pratici per raggiungere PHPStan Level 10 senza compromessi
> **Filosofia**: DRY + KISS - Pattern semplici, riutilizzabili, focalizzati sul PERCHÉ

---

**🎯 Perché Questi Pattern […]**

## PHPStan Property Exists Elimination - UI Module

`phpstan-property-exists-elimination.md`

**Overview**
Documentazione della correzione dell'anti-pattern `property_exists()` nel modulo UI.

**Critical Rule Applied**

**❌ ANTI-PATTERN: property_exists()**
```php […]
```

## Correzione Errori PHPStan - RadioBadge.php

`phpstan-radio-badge-fix-1.md`

**Data Aggiornamento**
2025-01-27

**File Modificato**
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

**Errori PHPStan Risolti**

**1. **PHPDoc tag @return con sintassi non valida** […]**

## Correzione Errori PHPStan - RadioBadge.php

`phpstan-radio-badge-fix.md`

**Data Aggiornamento**
[DATE]

**File Modificato**
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

**Errori PHPStan Risolti**

**1. **PHPDoc tag @return con sintassi non valida** […]**

## PHPStan Roadmap - UI Module

`phpstan-roadmap.md`

> **Date**: [DATE]
> **Status**: ✅ Fully Compliant (Level 10)
> **Errors**: 0

**Current Status**
The **UI** module is fully compliant with PHPStan Level 10. No errors were reported in the latest analysis. […]

## PHPStan Status — UI Module

`phpstan-status.md` · 2026-11-16

**Current Status: PASSED**

- **Level**: max (root `laravel/phpstan.neon`)
- **Errors**: **0**
- **Last Checked**: 2026-11-16 […]

## Gestione delle Risorse Pubbliche

`public-resources-management-1.md`

**Indice**
- Panoramica
- Struttura delle Cartelle
- Tipi di Risorse
- Best Practices
- Esempi di Utilizzo […]

## UI Module - Roadmap, Issues & Optimization

`roadmap/legacy/legacy-roadmap-and-issues.md`

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

**📊 STATO ATTUALE**

**Completezza Funzionale: 95% […]**

## UI Module - Complete Roadmap 2026

`roadmap/legacy/legacy-roadmap.md`

**Generated**: 2026-01-02
**Status**: Component Library & Design System
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

**🎯 **MODULE IDENTITY** […]**

## Migrazione da FileUpload a Spatie Media Library

`spatie-media-library-migration-1.md`

**🌍 Analisi Multidimensionale della Migrazione**

****Filosofia & Spiritualità** […]**

## StudioCardSelector Component - Modulo UI

`studio-card-selector-implementation-1.md`

**🎯 **Panoramica****
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

**🏗️ **Architettura Component** […]**

## Componenti Table

`table-components-1.md`

**Introduzione**
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

**Componenti Disponibili**

**DataTable […]**

## TableLayoutEnum Usage Guide

`table-layout-enum-usage-1.md`

**Nuovo Approccio (Corretto)**

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

**Esempio di uso nelle classi ListRecords: […]**

## Task 001: Implement Design System and Reusable Components

`tasks/001-design-system-components.md`

**Description**
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

**Context […]**

## Task: Cleanup Redundant Files (UI Module)

`tasks/cleanup-redundant-files.md`

**📋 Obiettivo**
Ripulire il modulo UI da file di backup, duplicati e file temporanei che creano rumore e potenziali conflitti.

**🚨 Problemi Identificati**
- File con estensione `.bak`, `.old`, `.disabled`, `.to_geo`. […]

## Task 001: Implement Design System and Reusable Components

`tasks/design-system-components.md` · 2026-07-14

**Description**
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

**Context […]**

## Task: Filament v5 Alignment (UI Module)

`tasks/filament-v5-alignment.md`

**📋 Obiettivo**
Verificare e aggiornare tutti i componenti custom del modulo UI per garantire la piena compatibilità e sfruttare le nuove funzionalità di Filament v5.

**🚨 Azioni Richieste […]**

## Task: Incremento Test Coverage (Pest) - UI

`tasks/increase-test-coverage.md`

**Modulo**: UI
**Fase**: 3 - Testing & Docs
**Priorità**: Alta

**Obiettivo**

Aumentare la copertura test sui componenti UI con Pest: suite di test per ogni componente core.

**Sottotask […]**

## Task: Refactoring Componenti Complessi - UI

`tasks/refactor-complex-components.md`

**Modulo**: UI
**Fase**: 2 - Filament v5 & Refactoring
**Priorità**: Media

**Obiettivo**

Refactoring di componenti che superano 100/200 righe (es. OpeningHoursField): scomporre in sub-componenti rispettando KISS. […]

## Indice task - Modulo UI

`tasks/tasks-index.md`

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`. Dettagli dalla roadmap.

**Fase 1: Qualità e Pulizia**

| Task | File | Priorità | […]

## Task: UI Docs Cleanup

`tasks/ui-cleanup-docs.md`

**📋 Obiettivo**
Riorganizzare la mastodontica cartella docs del modulo UI (280+ file) per renderla utile agli sviluppatori.

**🚨 Problemi Identificati […]**

## Task: UI Filament v5 \\u0026 Tailwind v4 Alignment

`tasks/ui-filament-v5.md`

**📋 Obiettivo**
Aggiornare il pacchetto UI per sfruttare appieno le potenzialità di Filament v5 e la nuova engine di Tailwind CSS v4.

**✅ Checklist […]**

## Plugin VSCode per Filament

`vscode-filament-plugin-1.md`

**Overview**

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

**Installazione**

1. Apri VSCode […]

## UI Module - PHPStan Type Compliance

`wiki/concepts/phpstan-compliance.md` · 2026-06-10

**Status**

✅ **COMPLIANT** — 0 errors in PHPStan level: max

```
Module:   UI
Path:     laravel/Modules/UI/
Status:   GREEN
Errors:   0
Level:    max
Updated:  2026-06-10
```

**Module Structure**

```
UI/ […]
```

## PHPStan Dynamic Array Normalization

`wiki/concepts/phpstan-dynamic-array-normalization.md`

**Scopo**

Quando componenti UI ricevono output dinamico da action risolte via `app()` o da
stato Livewire, PHPStan non puo' assumere che l'array abbia chiavi e valori
compatibili con il contratto del metodo chiamato. […]

## Topic auth-form

`wiki/topics/auth-form.md` · active

Sintesi automatica di 3 documenti (chiave `auth-form`).

**Standard Form di Autenticazione**

_Fonte: `standards/auth-form-standards.md`_

**Principi di Design**

**Layout […]**

## Topic filament-4x

`wiki/topics/filament-4x.md` · active

Sintesi automatica di 4 documenti (chiave `filament-4x`).

**Filament 4.x Upgrade - Modulo UI**

_Fonte: `filament-4x-upgrade-2.md`_

**Data**: 2025-09-30
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.20 […]

## Topic purpose

`wiki/topics/purpose.md` · active

Sintesi automatica di 3 documenti (chiave `purpose`).

**UI — perche' esiste**

_Fonte: `bmad/purpose.md`_

**Lo scopo in una frase**

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso […]

## Topic svg-icons

`wiki/topics/svg-icons.md` · active

Sintesi automatica di 3 documenti (chiave `svg-icons`).

**✅ SVG Icons - Automatic Registration**

_Fonte: `svg-icons-automatic-registration-2.md`_

**Data**: 2026-03-30
**Stato**: ✅ **CORRETTO**

**🎯 Concetto Chiave […]**

## PHPStan Fixes UI

`wiki/troubleshooting/phpstan-fixes.md` · 2026-11-17

**2026-11-17 — Modules/UI → 0 (inventario 198 stale → live 14 → 0)**

Inventario wave: `/tmp/phpstan-wave/UI.tsv` (198, non aggiornato). Misura live prima del fix: **14** errori, tutti `view-string`. […]


<a id="inline-date-picker-usage-8c92e2a4c2"></a>

## inline date picker usage

Fonte `examples/inline-date-picker-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "inline date picker usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "inline date picker usage"
issues: []
discussions: []
status: draft
~~~

</details>

# Esempi di Utilizzo di InlineDatePicker

## Esempio 1: Prenotazione Appuntamenti Medici

```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\<nome progetto>\Models\Appointment;
use Carbon\Carbon;

class AppointmentBookingForm
{
    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('appointment_date')
                ->enabledDates(function () {
                    // Solo giorni feriali dei prossimi 30 giorni
                    $availableDates = [];
                    $start = Carbon::today();
                    $end = Carbon::today()->addDays(30);

                    while ($start <= $end) {
                        if ($start->isWeekday()) {
                            $availableDates[] = $start->format('Y-m-d');
                        }
                        $start->addDay();
                    }

                    return $availableDates;
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                ])
                ->afterStateUpdated(function ($state, Set $set) {
                    // Reset orario quando cambia la data
                    $set('appointment_time', null);

                    // Carica orari disponibili per la data selezionata
                    $this->loadAvailableTimeSlots($state);
                })
                ->required(),
        ];
    }
}
```

## Esempio 2: Selezione Date Evento

```php
<?php

declare(strict_types=1);

namespace Modules\Events\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\Events\Models\Event;

class EventSchedulingForm
{
    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('event_date')
                ->enabledDates(function () {
                    // Date specifiche configurate dall'amministratore
                    return Event::query()
                        ->where('is_available', true)
                        ->where('date', '>=', now())
                        ->pluck('date')
                        ->map(fn($date) => $date->format('Y-m-d'))
                        ->toArray();
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                    'numberOfMonths' => 2, // Mostra due mesi
                ])
                ->afterStateUpdated(function ($state) {
                    // Log della selezione per analytics
                    \Log::info('Event date selected', [
                        'date' => $state,
                        'user' => auth()->id(),
                        'timestamp' => now(),
                    ]);
                })
                ->required(),
        ];
    }
}
```

## Esempio 3: Sistema di Prenotazione con Restrizioni Avanzate

```php
<?php

declare(strict_types=1);

namespace Modules\Bookings\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\Bookings\Services\AvailabilityService;
use Carbon\Carbon;

class AdvancedBookingForm
{
    public function __construct(
        private AvailabilityService $availabilityService
    ) {}

    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('booking_date')
                ->enabledDates(function (Get $get) {
                    $serviceId = $get('service_id');
                    $locationId = $get('location_id');

                    if (!$serviceId || !$locationId) {
                        return [];
                    }

                    // Logica avanzata per date disponibili
                    return $this->availabilityService->getAvailableDates(
                        serviceId: $serviceId,
                        locationId: $locationId,
                    );
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                ])
                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                    if (!$state) return;

                    // Reset campi dipendenti
                    $set('booking_time', null);
                    $set('duration', null);

                    // Calcola durata massima per la data
                    $maxDuration = $this->availabilityService->getMaxDuration(
                        date: $state,
                        serviceId: $get('service_id'),
                        locationId: $get('location_id')
                    );

                    $set('max_duration', $maxDuration);
                })
                ->visible(fn (Get $get) => $get('service_id') && $get('location_id'))
                ->required(),
        ];
    }
}
```

## Esempio 4: Integrazione con Wizard Multi-Step

```php
<?php

declare(strict_types=1);

namespace Modules\Wizards\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Filament\Forms\Components\Wizard;

class MultiStepWizardForm
{
    public function getWizardSchema(): array
    {
        return [
            Wizard::make([
                Wizard\Step::make('service_selection')
                    ->label('Selezione Servizio')
                    ->schema([
                        // ... altri componenti
                    ]),

                Wizard\Step::make('date_selection')
                    ->label('Selezione Data')
                    ->schema([
                        InlineDatePicker::make('appointment_date')
                            ->enabledDates(function (Get $get) {
                                $serviceType = $get('service_type');

                                // Date diverse per tipologia di servizio
                                return match($serviceType) {
                                    'urgent' => $this->getUrgentDates(),
                                    'standard' => $this->getStandardDates(),
                                    'premium' => $this->getPremiumDates(),
                                    default => [],
                                };
                            })
                            ->calendarConfig([
                                'locale' => 'it',
                                'firstDayOfWeek' => 1,
                            ])
                            ->live()
                            ->required(),
                    ]),

                Wizard\Step::make('confirmation')
                    ->label('Conferma')
                    ->schema([
                        // ... conferma dettagli
                    ]),
            ])
        ];
    }

    private function getUrgentDates(): array
    {
        // Solo i prossimi 7 giorni (giorni feriali)
        $dates = [];
        $start = Carbon::today();

        for ($i = 0; $i < 7; $i++) {
            if ($start->isWeekday()) {
                $dates[] = $start->format('Y-m-d');
            }
            $start->addDay();
        }

        return $dates;
    }

    private function getStandardDates(): array
    {
        // Prossime 4 settimane (solo giorni feriali)
        $dates = [];
        $start = Carbon::today();
        $end = Carbon::today()->addWeeks(4);

        while ($start <= $end) {
            if ($start->isWeekday()) {
                $dates[] = $start->format('Y-m-d');
            }
            $start->addDay();
        }

        return $dates;
    }

    private function getPremiumDates(): array
    {
        // Tutti i giorni dei prossimi 3 mesi
        $dates = [];
        $start = Carbon::today();
        $end = Carbon::today()->addMonths(3);

        while ($start <= $end) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        return $dates;
    }
}
```

## Esempio 5: Personalizzazione Avanzata con Stati Speciali

```php
<?php

declare(strict_types=1);

namespace Modules\CustomCalendar\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\CustomCalendar\Models\SpecialDate;

class CustomCalendarForm
{
    public function getAdvancedDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('special_date')
                ->enabledDates(function () {
                    // Date con stati speciali
                        ->where('is_active', true)
                        ->where('date', '>=', now())
                        ->get()
                        ->map(function ($specialDate) {
                            return [
                                'date' => $specialDate->date->format('Y-m-d'),
                                'type' => $specialDate->type,
                                'priority' => $specialDate->priority,
                                'metadata' => $specialDate->metadata,
                            ];
                        })
                        ->pluck('date')
                        ->toArray();
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                    'customClasses' => [
                        'special-holiday' => fn($date) => $this->isHoliday($date),
                        'high-demand' => fn($date) => $this->isHighDemand($date),
                        'premium-only' => fn($date) => $this->isPremiumOnly($date),
                    ],
                ])
                ->afterStateUpdated(function ($state) {
                    // Carica metadati per la data selezionata

                    if ($specialDate) {
                        $this->selectedDateMetadata = $specialDate->metadata;
                        $this->selectedDateType = $specialDate->type;
                    }
                })
                ->required(),
        ];
    }

    private function isHoliday(string $date): bool
    {
            ->where('type', 'holiday')
            ->exists();
    }

    private function isHighDemand(string $date): bool
    {
            ->where('priority', 'high')
            ->exists();
    }

    private function isPremiumOnly(string $date): bool
    {
            ->where('type', 'premium_only')
            ->exists();
    }
}
```

## Esempio 6: Testing del Componente

```php
<?php

declare(strict_types=1);

namespace Tests\Feature\UI\Components;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Carbon\Carbon;

class InlineDatePickerTest extends TestCase
{
    /** @test */
    public function it_renders_with_enabled_dates(): void
    {
        $enabledDates = [
            Carbon::today()->format('Y-m-d'),
            Carbon::tomorrow()->format('Y-m-d'),
        ];

        $component = InlineDatePicker::make('test_date')
            ->enabledDates($enabledDates);

        $this->assertEquals($enabledDates, $component->getEnabledDates());
    }

    /** @test */
    public function it_validates_date_selection(): void
    {
        $enabledDates = [Carbon::today()->format('Y-m-d')];

        Livewire::test(TestFormComponent::class)
            ->assertFormFieldExists('test_date')
            ->fillForm([
                'test_date' => Carbon::yesterday()->format('Y-m-d'), // Data non abilitata
            ])
            ->assertHasFormErrors(['test_date']);
    }

    /** @test */
    public function it_generates_correct_month_grid(): void
    {
        $component = InlineDatePicker::make('test_date');
        $grid = $component->generateMonthGrid(2025, 1);

        $this->assertArrayHasKey('year', $grid);
        $this->assertArrayHasKey('month', $grid);
        $this->assertArrayHasKey('days', $grid);
        $this->assertEquals(2025, $grid['year']);
        $this->assertEquals(1, $grid['month']);
        $this->assertIsArray($grid['days']);
    }
}
```

## Best Practice per l'Utilizzo

### 1. Performance
- Utilizzare closure per date dinamiche solo quando necessario
- Implementare caching per calcoli costosi di disponibilità
- Limitare il numero di date abilitate (max 1000)

### 2. UX/UI
- Fornire feedback visivo per stati speciali
- Implementare loading states per operazioni asincrone
- Utilizzare tooltip per informazioni aggiuntive

### 3. Accessibilità
- Testare con screen reader
- Verificare navigazione da tastiera
- Implementare ARIA labels appropriati

### 4. Testing
- Testare tutti i percorsi di navigazione
- Verificare comportamento con date edge case
- Implementare test di regressione per fix di bug

---
*Ultima modifica: Gennaio 2025*
*Versione: 1.0.0*


<a id="full-calendar-fb1dc10aeb"></a>

## full calendar

Fonte `full-calendar.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "full calendar"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "full calendar"
issues: []
discussions: []
status: draft
~~~

</details>

# FullCalendar (saade/filament-fullcalendar) – Integrazione PTVX

## Introduzione
FullCalendar è il plugin di riferimento per la gestione di calendari interattivi in Filament. Permette la visualizzazione, creazione, modifica e cancellazione di eventi tramite modali e azioni Filament, con supporto multilingua, tema scuro e ampia personalizzazione.

## Requisiti e Installazione
- Laravel >= 10
- Filament >= 3.x
- Composer

Installa il pacchetto:
```bash
composer require saade/filament-fullcalendar
```

Aggiungi il plugin al provider Filament:
```php
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;

$panel->plugin(
    FilamentFullCalendarPlugin::make()
        ->schedulerLicenseKey()
        ->selectable()
        ->editable()
        ->timezone()
        ->locale()
        ->plugins()
        ->config()
);
```

## Creazione Widget
```bash
php artisan make:filament-widget CalendarWidget
```
Estendi la classe:
```php
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class CalendarWidget extends FullCalendarWidget
{
    public function fetchEvents(array $fetchInfo): array
    {
        // Vedi esempi sotto
        return [];
    }
}
```
**Attenzione:** rimuovi la proprietà `protected static string $view` dal widget generato.

## Esempi Pratici
### 1. fetchEvents con array
```php
public function fetchEvents(array $fetchInfo): array
{
    return Event::query()
        ->where('starts_at', '>=', $fetchInfo['start'])
        ->where('ends_at', '<=', $fetchInfo['end'])
        ->get()
        ->map(fn (Event $event) => [
            'title' => $event->name,
            'start' => $event->starts_at,
            'end' => $event->ends_at,
        ])->all();
}
```
### 2. fetchEvents con EventData
```php
use Saade\FilamentFullCalendar\Data\EventData;
public function fetchEvents(array $fetchInfo): array
{
    return Event::query()
        ->where('starts_at', '>=', $fetchInfo['start'])
        ->where('ends_at', '<=', $fetchInfo['end'])
        ->get()
        ->map(fn (Event $event) => EventData::make()
            ->id($event->uuid)
            ->title($event->name)
            ->start($event->starts_at)
            ->end($event->ends_at)
        )->toArray();
}
```
### 3. Configurazione avanzata
```php
public function config(): array
{
    return [
        'firstDay' => 1,
        'headerToolbar' => [
            'left' => 'dayGridWeek,dayGridDay',
            'center' => 'title',
            'right' => 'prev,next today',
        ],
    ];
}
```
### 4. Azioni custom e form
```php
public Model|string|null $model = Event::class;
public function getFormSchema(): array
{
    return [
        Forms\Components\TextInput::make('name'),
        Forms\Components\Grid::make()->schema([
            Forms\Components\DateTimePicker::make('starts_at'),
            Forms\Components\DateTimePicker::make('ends_at'),
        ]),
    ];
}
```
### 5. Hooks JS (es. tooltip)
```php
public function eventDidMount(): string
{
    return <<<JS
        function({ event, el }){
            el.setAttribute("x-tooltip", "tooltip");
            el.setAttribute("x-data", "{ tooltip: '"+event.title+"' }");
        }
    JS;
}
```

## Best Practice
- Usare sempre tipi espliciti e PHPDoc
- Validare i dati in fetchEvents
- Gestire i permessi con le policy Filament
- Documentare ogni personalizzazione
- Aggiornare la doc UI e root ad ogni variazione

## Cosa NON fare (Anti-pattern)
- Non duplicare la logica di fetchEvents in più widget
- Non lasciare azioni senza validazione
- Non usare stringhe hardcoded per label/tooltip
- Non ignorare la gestione degli errori JS

## Template per nuova regola/integrazione
```md
### [Titolo Regola]
- **Ambito**: [UI/root]
- **Motivazione**: [perché è importante]
- **Regola**: [enunciato chiaro]
- **Esempio pratico**:
  ```php
  // Codice di esempio
  ```
- **Anti-pattern**:
  ```php
  // Codice da evitare
  ```
- **Collegamenti**: [link a doc correlate]
```

## Collegamenti e Risorse
- [Documentazione ufficiale](https://filamentphp.com/plugins/saade-fullcalendar)
- [GitHub](https://github.com/saade/filament-fullcalendar)
- [Esempio Laravel Daily](https://laraveldaily.com/post/filament-show-calendar-of-tasks-with-fullcalendar)
- [Modules/UI/docs/full-calendar.md](../modules/ui/docs/full-calendar.md)
- [Regole .mdc](../.cursor/rules/cursor.mdc), [../.windsurf/rules/windsurf.mdc]

## Ultimo aggiornamento
[DATE]

```


<a id="getting-started-f007f6cb65"></a>

## Getting Started

Fonte `getting-started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
title: Getting Started
description: Getting started with Jigsaw's docs starter template is as easy as 1, 2, 3.
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Give your documentation a boost with Jigsaw.',
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
    'navigation' => require_once('navigation.php'),
];
```

> Tip: This configuration file is also where you’ll define any "collections" (for example, a collection of the contributors to your site, or a collection of blog posts). Check out the official [Jigsaw documentation](https://jigsaw.tighten.co/docs/collections/) to learn more.

---

### Adding Content {#getting-started-adding-content}

You can write your content using a [variety of file types](http://jigsaw.tighten.co/docs/content-other-file-types/). By default, this starter template expects your content to be located in the `source/docs` folder. If you change this, be sure to update the URL references in [navigation.php](/docs/navigation.php).

[Read more about navigation.](/docs/navigation)

The first section of each content page contains a YAML header that specifies how it should be rendered. The `title` attribute is used to dynamically generate HTML `title` and OpenGraph tags for each page. The `extends` attribute defines which parent Blade layout this content file will render with (e.g. `_layouts.documentation` will render with `source/_layouts/documentation.blade.php`), and the `section` attribute defines the Blade "section" that expects this content to be placed into it.

```yaml
---
title: Navigation
description: Building a navigation menu for your site
extends: _layouts.documentation
section: content
---
```

[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/docs/content-blade/)

---

### Adding Assets {#getting-started-adding-assets}

Any assets that need to be compiled (such as JavaScript, Less, or Sass files) can be added to the `source/_assets/` directory, and Laravel Mix will process them when running `npm run dev` or `npm run prod`. The processed assets will be stored in `/source/assets/build/` (note there is no underscore on this second `assets` directory).

Then, when Jigsaw builds your site, the entire `/source/assets/` directory containing your built files (and any other directories containing static assets, such as images or fonts, that you choose to store there) will be copied to the destination build folders (`build_local`, on your local machine).

Files that don't require processing (such as images and fonts) can be added directly to `/source/assets/`.

[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/docs/compiling-assets/)

---

## Building Your Site {#getting-started-building-your-site}

Now that you’ve edited your configuration variables and know how to customize your styles and content, let’s build the site.

```bash

# build static files with Jigsaw
./vendor/bin/jigsaw build

# compile assets with Laravel Mix

# options: dev, prod
npm run dev
```

### Versione HEAD

## Collegamenti tra versioni di getting-started.md
* [getting-started.md](../../../gdpr/project_docs/getting-started.md)
* [getting-started.md](../../../xot/project_docs/getting-started.md)
* [getting-started.md](../../../ui/project_docs/getting-started.md)
* [getting-started.md](../../../tenant/project_docs/it/getting-started.md)
* [getting-started.md](../../../cms/project_docs/getting-started.md)
* [getting-started.md](../../../gdpr/docs/getting-started.md)
* [getting-started.md](../../../xot/docs/getting-started.md)
* [getting-started.md](../../../ui/docs/getting-started.md)
* [getting-started.md](../../../tenant/docs/it/getting-started.md)
* [getting-started.md](../../../cms/docs/getting-started.md)

### Versione Incoming

---
---
description: Getting started with Jigsaw's docs starter template is as easy as 1, 2, 3.
extends: _layouts.documentation
section: content
---

# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/project_docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Give your documentation a boost with Jigsaw.',
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
    'navigation' => require_once('navigation.php'),
];
```

> Tip: This configuration file is also where you’ll define any "collections" (for example, a collection of the contributors to your site, or a collection of blog posts). Check out the official [Jigsaw documentation](https://jigsaw.tighten.co/project_docs/collections/) to learn more.

---

### Adding Content {#getting-started-adding-content}

You can write your content using a [variety of file types](http://jigsaw.tighten.co/project_docs/content-other-file-types/). By default, this starter template expects your content to be located in the `source/docs` folder. If you change this, be sure to update the URL references in [navigation.php](/project_docs/navigation.php).

[Read more about navigation.](/project_docs/navigation)

The first section of each content page contains a YAML header that specifies how it should be rendered. The `title` attribute is used to dynamically generate HTML `title` and OpenGraph tags for each page. The `extends` attribute defines which parent Blade layout this content file will render with (e.g. `_layouts.documentation` will render with `source/_layouts/documentation.blade.php`), and the `section` attribute defines the Blade "section" that expects this content to be placed into it.

```yaml
---
title: Navigation
description: Building a navigation menu for your site
extends: _layouts.documentation
section: content
---
```

[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)
[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)
[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)

---

### Adding Assets {#getting-started-adding-assets}

Any assets that need to be compiled (such as JavaScript, Less, or Sass files) can be added to the `source/_assets/` directory, and Laravel Mix will process them when running `npm run dev` or `npm run prod`. The processed assets will be stored in `/source/assets/build/` (note there is no underscore on this second `assets` directory).

Then, when Jigsaw builds your site, the entire `/source/assets/` directory containing your built files (and any other directories containing static assets, such as images or fonts, that you choose to store there) will be copied to the destination build folders (`build_local`, on your local machine).

Files that don't require processing (such as images and fonts) can be added directly to `/source/assets/`.

[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)
[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)
[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)

---

## Building Your Site {#getting-started-building-your-site}

Now that you’ve edited your configuration variables and know how to customize your styles and content, let’s build the site.

```bash
# build static files with Jigsaw
./vendor/bin/jigsaw build

# compile assets with Laravel Mix
# options: dev, prod
npm run dev
```
### Versione HEAD

## Collegamenti tra versioni di getting-started.md
* [getting-started.md](../../../gdpr/project_docs/getting-started.md)
* [getting-started.md](../../../xot/project_docs/getting-started.md)
* [getting-started.md](../../../ui/project_docs/getting-started.md)
* [getting-started.md](../../../tenant/project_docs/it/getting-started.md)
* [getting-started.md](../../../cms/project_docs/getting-started.md)

### Versione Incoming

---
