---
title: "Cms · Funzionalita parte c"
type: reference
qmd: "Cms Funzionalita parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Funzionalita parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [footer blocks](#footer-blocks-89924717fe) · `footer-blocks.md`
- [footer target implementation](#footer-target-implementation-7c349d6745) · `footer-target-implementation.md`
- [README](#readme-036d95de51) · `frontoffice/README.md`
- [frameworks](#frameworks-6be51c7769) · `frontoffice/frameworks.md`
- [homepage](#homepage-cc97afe755) · `frontoffice/homepage.md`
- [internationalization](#internationalization-7c7bd94406) · `frontoffice/internationalization.md`
- [my custom rule](#my-custom-rule-7092ba7db1) · `frontoffice/my-custom-rule.md`
- [routing](#routing-cf1533e7e9) · `frontoffice/routing.md`
- [ui frameworks](#ui-frameworks-4800233f45) · `frontoffice/ui-frameworks.md`
- [frontoffice flow](#frontoffice-flow-925fd2c3e3) · `frontoffice-flow.md`
- [frontoffice](#frontoffice-7cbe5b69bf) · `frontoffice.md`
- [frontoffice flow](#frontoffice-flow-26fb550a0e) · `frontoffice_flow.md`
- [gestione homepage](#gestione-homepage-b8de97e685) · `gestione-homepage.md`
- [gestione route folio](#gestione-route-folio-4349bcaf65) · `gestione-route-folio.md`
- [gestione homepage](#gestione-homepage-43aadbf7c3) · `gestione_homepage.md`
- [gestione route folio](#gestione-route-folio-874dd98afc) · `gestione_route_folio.md`
- [Getting Started](#getting-started-f007f6cb65) · `getting-started.md`
- [getting started](#getting-started-21db5afce9) · `getting_started.md`
- [gitignore organization strategy](#gitignore-organization-strategy-c95421d45d) · `gitignore-organization-strategy.md`
- [gitignore organization strategy](#gitignore-organization-strategy-c8efa3f854) · `gitignore_organization_strategy.md`
- [homepage contenuti](#homepage-contenuti-8f5775291d) · `homepage-contenuti.md`
- [homepage management 1](#homepage-management-gestione-937e6fe9c5) · `homepage-management-gestione.md`
- [homepage management](#homepage-management-7bb3906a91) · `homepage-management.md`
- [homepage parity notes](#homepage-parity-notes-14d08db236) · `homepage-parity-notes.md`
- [homepage structure](#homepage-structure-556ad5757a) · `homepage-structure.md`
- [homepage struttura corretta](#homepage-struttura-corretta-49c2d8762b) · `homepage-struttura-corretta.md`
- [homepage](#homepage-d16f4b8f21) · `homepage.md`
- [homepage contenuti](#homepage-contenuti-a42f8dfac0) · `homepage_contenuti.md`
- [homepage structure](#homepage-structure-e4f18cc13c) · `homepage_structure.md`
- [homepage struttura corretta](#homepage-struttura-corretta-cd7a33c2cc) · `homepage_struttura_corretta.md`
- [homepagei comuni](#homepagei-comuni-f0e9ecf6e5) · `homepagei-comuni.md`
- [semantic](#semantic-45dbe5d969) · `html/semantic.md`
- [PageSlugMiddleware — middleware dichiarati dalle pagine CMS](#page-slug-middleware-2b65c32c98) · `http/page-slug-middleware.md`
- [iconesign](#iconesign-38bf7ff8d7) · `iconesign.md`
- [Inbound — hub risorse Cms](#inbound-marketing-hub-risorse-d24a4d324d) · `inbound-marketing-hub-risorse.md`
- [Introducendo Cms](#introduction-f90b081e51) · `introduction.md`
- [Introducendo Cms](#introduzione-920b926ecd) · `introduzione.md`
- [Investigation Homepage Audit & Feature Gap Analysis](#homepage-investigation-0d51ddb66d) · `investigation/homepage-investigation.md`
- [trait method implementation](#trait-method-implementation-596212ef46) · `it/trait-method-implementation.md`
- [Contenuti JSON: unicita' dello slug e nome canonico](#json-content-slug-uniqueness-c88e23f91a) · `json-content-slug-uniqueness.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [laravel folio governance](#laravel-folio-governance-9b641a7e69) · `laravel-folio-governance.md`
- [laravel folio operational rules](#laravel-folio-operational-rules-5b8fc4b254) · `laravel-folio-operational-rules.md`
- [laravel localization governance](#laravel-localization-governance-b0e409696c) · `laravel-localization-governance.md`
- [launch](#launch-e7929b0285) · `launch.md`
- [legal pages json rule](#legal-pages-json-rule-cacd3b27ea) · `legal-pages-json-rule.md`
- [leggi ux](#leggi-ux-1a70b4a077) · `leggi-ux.md`

<a id="footer-blocks-89924717fe"></a>

## footer blocks

Fonte `footer-blocks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "footer blocks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "footer blocks"
issues: []
discussions: []
status: draft
~~~

</details>

https://flowbite.com/docs/components/footer/

https://flowbite.com/blocks/marketing/footer/


<a id="footer-target-implementation-7c349d6745"></a>

## footer target implementation

Fonte `footer-target-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "footer target implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "footer target implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Footer Target Implementation - Cms Module

**Stato**: ✅ Completato
**Theme**: Two
**File**: `Themes/Two/resources/views/components/sections/footer/v1.blade.php`

## 📋 Riepilogo

Il footer è stato implementato per corrispondere **esattamente** al sito target `https://lightseagreen-dogfish-560272.hostingersite.com/`.

### Struttura Implementata
- **4 colonne**: Brand, Normative, Servizi, Contatti
- **Barra inferiore**: Copyright + link legali
- **Background**: Navy `#0D3B66`
- **Colori**: White, Gray, Orange, Green

### Dati JSON
Il footer utilizza i dati da `config/local/techplanner/database/content/sections/footer.json`:
- Brand info
- Social links
- Normative items
- Services list
- Contact details
- Legal links

### Multilingua
Supporto completo per italiano, inglese e tedesco.

## 🔗 File Correlati

- Template: `Themes/Two/resources/views/components/sections/footer/v1.blade.php`
- Config: `config/local/techplanner/database/content/sections/footer.json`
- Docs: `Themes/Two/docs/footer-target-complete-analysis.md`

## ✅ Stato

- [x] Struttura 4 colonne
- [x] Brand + Social
- [x] Normative section
- [x] Services section
- [x] Contact section
- [x] Legal bar
- [x] Multilingua
- [x] Responsive
- [x] Accessibile


<a id="readme-036d95de51"></a>

## README

Fonte `frontoffice/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Frontoffice

Questa cartella contiene la documentazione relativa al frontoffice del sito.

## File Contenuti

- `index.md` - Panoramica del frontoffice
- `homepage.md` - Gestione della homepage
- `homepage-content.md` - Contenuti della homepage
- `homepage-errors.md` - Errori comuni della homepage
- `homepage-structure.md` - Struttura della homepage

## Note

Questa documentazione descrive come gestire e personalizzare il frontoffice del sito.
## Collegamenti tra versioni di README.md
- [Indice del modulo](../../README.md)


<a id="frameworks-6be51c7769"></a>

## frameworks

Fonte `frontoffice/frameworks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frameworks"
issues: []
discussions: []
status: draft
~~~

</details>

# Framework Frontend

## Introduzione

Il modulo CMS supporta l'integrazione con i principali framework frontend moderni. Questa sezione descrive come configurare e utilizzare Vue.js, React, Inertia.js e Livewire nel contesto del CMS.

## Vue.js

### Installazione
```bash
npm install vue@next @vitejs/plugin-vue
```

### Configurazione Vite
```javascript
// vite.config.js
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],
});
```

### Esempio di Componente
```vue
<template>
    <div class="cms-content">
        <h1>{{ title }}</h1>
        <div v-html="content"></div>
    </div>
</template>

<script>
export default {
    props: {
        title: String,
        content: String
    }
}
</script>
```

## React

### Installazione
```bash
npm install react react-dom @vitejs/plugin-react
```

### Configurazione Vite
```javascript
// vite.config.js
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.jsx'],
            refresh: true,
        }),
        react(),
    ],
});
```

### Esempio di Componente
```jsx
import React from 'react';

export default function CmsContent({ title, content }) {
    return (
        <div className="cms-content">
            <h1>{title}</h1>
            <div dangerouslySetInnerHTML={{ __html: content }} />
        </div>
    );
}
```

## Inertia.js

### Installazione
```bash
npm install @inertiajs/vue3 @inertiajs/progress
```

### Configurazione
```javascript
// resources/js/app.js
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'

createInertiaApp({
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
})
```

### Esempio di Pagina
```vue
<template>
    <Layout>
        <div class="cms-content">
            <h1>{{ page.title }}</h1>
            <div v-html="page.content"></div>
        </div>
    </Layout>
</template>

<script>
import Layout from '@/Layouts/AppLayout.vue'

export default {
    components: {
        Layout,
    },
    props: {
        page: Object,
    },
}
</script>
```

## Livewire

### Installazione
```bash
composer require livewire/livewire
```

### Configurazione
```php
// config/livewire.php
return [
    'asset_url' => env('APP_URL'),
    'view_path' => resource_path('views'),
    'class_namespace' => 'App\\Livewire',
];
```

### Esempio di Componente
```php
<?php

namespace App\Livewire;

use Livewire\Component;

class CmsContent extends Component
{
    public $title;
    public $content;

    public function mount($title, $content)
    {
        $this->title = $title;
        $this->content = $content;
    }

    public function render()
    {
        return view('livewire.cms-content');
    }
}
```

## Risorse Utili

- [Documentazione Vue](https://vuejs.org/)
- [Documentazione React](https://reactjs.org/)
- [Documentazione Inertia](https://inertiajs.com/)
- [Documentazione Livewire](https://livewire.laravel.com/)

## Best Practices

1. **Performance**
   - Utilizzare il code splitting
   - Implementare il lazy loading
   - Ottimizzare i bundle

2. **Sicurezza**
   - Sanitizzare l'input
   - Implementare CSRF protection
   - Validare i dati

3. **SEO**
   - Utilizzare meta tags dinamici
   - Implementare SSR dove necessario
   - Ottimizzare per i motori di ricerca

## Troubleshooting

### Errori Comuni

1. **Problemi di Routing**
   - Verificare le configurazioni di Laravel
   - Controllare i middleware
   - Aggiornare le dipendenze

2. **Problemi di Hot Reload**
   - Verificare la configurazione Vite
   - Controllare i file di configurazione
   - Riavviare il server di sviluppo

3. **Problemi di Build**
   - Aggiornare le dipendenze
   - Verificare la compatibilità
   - Controllare i log di errore


<a id="homepage-cc97afe755"></a>

## homepage

Fonte `frontoffice/homepage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage"
issues: []
discussions: []
status: draft
~~~

</details>

# Homepage Architecture & Management

## Contratto corrente TwentyOne

La homepage frontoffice del tema TwentyOne deve restare un entrypoint minimale.

Struttura canonica:

- x-layouts.app
- @volt('home')
- x-page side="content" slug="home"

Motivo:

- la route Blade non deve contenere landing hardcoded;
- il tema deve restare agnostico e riusabile;
- il contenuto deve vivere nei blocchi CMS e nei JSON della pagina;
- il backoffice deve poter configurare i blocchi tramite Builder di Filament.

## Flusso di rendering

1. Folio risolve la route della homepage.
2. Il file pages/index.blade.php delega a Volt e x-page.
3. x-page carica i blocchi della pagina con slug home.
4. I blocchi arrivano da content_blocks e possono essere mantenuti come JSON e gestiti da backoffice.
5. Le viste dei blocchi devono usare namespace pubblicati e stabili, ad esempio pub_theme::..., non namespace interni temporanei del tema.

## Builder-first

Per homepage, lista mercati e pagine editoriali la preferenza e:

- JSON come sorgente di composizione;
- blocchi CMS riusabili;
- configurazione Filament Builder;
- tema senza copy di dominio hardcoded nei route file.

## Nota sui namespace view

Per i blocchi widget del tema pubblicato usare pub_theme::filament.widgets.predict-table.

Non usare TwentyOne::filament.widgets.predict-table nei JSON pagina, perche il runtime CMS si aspetta il namespace pubblicato del tema.


<a id="internationalization-7c7bd94406"></a>

## internationalization

Fonte `frontoffice/internationalization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "internationalization"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "internationalization"
issues: []
discussions: []
status: draft
~~~

</details>

# Internazionalizzazione

## Introduzione

Il modulo CMS supporta la gestione multilingua attraverso l'integrazione con il sistema di traduzioni di Laravel e plugin specifici per Vite. Questa sezione descrive come configurare e utilizzare le traduzioni nel contesto del CMS.

## Traduzioni con Vite

### Installazione
```bash
npm install vite-plugin-laravel-translations
```

### Configurazione Vite
```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import translations from 'vite-plugin-laravel-translations';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        translations({
            langDir: 'lang',
            locales: ['it', 'en'],
        }),
    ],
});
```

### Utilizzo nelle Viste
```blade
<div>
    <h1>{{ __('Welcome to our website') }}</h1>
    <p>{{ __('Please select your language') }}</p>
</div>
```

### Utilizzo in JavaScript
```javascript
// resources/js/app.js
import { __ } from 'vite-plugin-laravel-translations';

console.log(__('Welcome to our website'));
```

## Gestione delle Lingue

### Configurazione
```php
// config/app.php
'locale' => 'it',
'fallback_locale' => 'en',
'available_locales' => ['it', 'en'],
```

### Middleware per la Lingua
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('locale')) {
            app()->setLocale(session()->get('locale'));
        }

        return $next($request);
    }
}
```

### Cambio Lingua
```php
// routes/web.php
Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, config('app.available_locales'))) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('locale.switch');
```

## Best Practices

1. **Organizzazione**
   - Raggruppare le traduzioni per modulo
   - Utilizzare chiavi descrittive
   - Mantenere la coerenza

2. **Performance**
   - Implementare il caching
   - Ottimizzare il caricamento
   - Utilizzare CDN

3. **Manutenzione**
   - Documentare le traduzioni
   - Aggiornare regolarmente
   - Verificare la completezza

## Risorse Utili

- [Documentazione Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Vite Plugin Translations](https://github.com/dcodegroup/vite-plugin-laravel-translations)
- [Laravel Localization Guide](https://laravel-news.com/laravel-localization)

## Troubleshooting

### Errori Comuni

1. **Traduzioni Mancanti**
   - Verificare i file di traduzione
   - Controllare le chiavi
   - Aggiornare le traduzioni

2. **Problemi di Cache**
   - Pulire la cache delle traduzioni
   - Riavviare il server
   - Verificare i permessi

3. **Problemi di Performance**
   - Ottimizzare il caricamento
   - Implementare il caching
   - Utilizzare CDN


<a id="my-custom-rule-7092ba7db1"></a>

## my custom rule

Fonte `frontoffice/my-custom-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "my custom rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "my custom rule"
issues: []
discussions: []
description: 
globs: 
alwaysApply: false
status: draft
~~~

</details>




<a id="routing-cf1533e7e9"></a>

## routing

Fonte `frontoffice/routing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "routing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "routing"
issues: []
discussions: []
status: draft
~~~

</details>

# Routing e Pagine nel Modulo CMS

## Indice
1. [Introduzione](#introduzione)
2. [Architettura Folio + Volt + Filament](#architettura-folio--volt--filament)
3. [Struttura delle Pagine](#struttura-delle-pagine)
4. [Integrazione con il CMS](#integrazione-con-il-cms)
5. [Localizzazione](#localizzazione)
6. [Best Practices](#best-practices)
7. [Troubleshooting](#troubleshooting)
8. [Collegamenti Bidirezionali](#collegamenti-bidirezionali)

## Introduzione

Il modulo CMS di il progetto utilizza Laravel Folio per il routing basato su file, Volt per la gestione dello stato e Filament per i form complessi. Questo approccio garantisce una separazione chiara delle responsabilità e una maggiore manutenibilità del codice.

> **IMPORTANTE**: In il progetto, non definire rotte frontend in `routes/web.php`. Utilizzare sempre Laravel Folio per il routing frontend.

## Architettura Folio + Volt + Filament

### Folio: Routing Basato su File

Folio gestisce automaticamente il routing basato sui file nella directory `Themes/{ThemeName}/resources/views/pages`. Ogni file `.blade.php` diventa automaticamente una rotta accessibile.

### Volt: Gestione dello Stato

Volt fornisce un modo semplice per aggiungere interattività alle pagine Folio, gestendo lo stato e la logica dei componenti.

### Filament: Form Complessi

Per i form complessi, il progetto utilizza i widget Filament integrati nelle pagine Folio tramite Livewire.

```php
// In una vista Blade (es. register.blade.php)
@livewire(\Modules\User\Filament\Widgets\RegistrationWidget::class, ['type' => 'patient'])
```

## Struttura delle Pagine

La struttura delle directory per le pagine nel tema è organizzata come segue:

```
Themes/{ThemeName}/resources/views/pages/
├── index.blade.php             # Homepage principale
├── about.blade.php             # Pagina "Chi siamo"
├── pages/                      # Sottocartella per le pagine dinamiche
│   ├── index.blade.php         # Indice delle pagine dinamiche
│   └── [slug].blade.php        # Gestore per le pagine dinamiche dal CMS
├── auth/                       # Pagine di autenticazione
├── profile/                    # Pagine profilo utente
└── ... altre sezioni ...
```

### Nomenclatura dei File

Folio segue convenzioni specifiche per la nomenclatura dei file:

1. **File statici**: `nome-pagina.blade.php` → `/nome-pagina`
2. **Parametri dinamici**: `[parametro].blade.php` → `/{valore-parametro}`
3. **Parametri opzionali**: `[[parametro]].blade.php` → `/` o `/{valore-parametro}`
4. **Index files**: `index.blade.php` → `/` (nella directory corrente)

### Esempio di Pagina Dinamica

```php
<?php
use Modules\Cms\Models\Page;
use Illuminate\View\View;
use function Laravel\Folio\{withTrashed, name, render};

withTrashed();
name('page_slug.view');

render(function (View $view, string $slug) {
    $locale = app()->getLocale();
    $page = Page::firstWhere(['slug' => $slug]);

    return $view->with([
        'page' => $page,
        'locale' => $locale
    ]);
});
?>

<x-layouts.marketing>
    <div class="max-w-[calc(100%-30px)] sm:max-w-[calc(100%-80px)] lg:max-w-[996px] mx-auto pb-12 font-roboto">
        @if($page)
            <div class="py-10">
                <h1 class="text-[2rem] mb-4 font-roboto font-semibold text-neutral-5">
                    {{ $page->title }}
                </h1>
            </div>

            @if(!empty($page->sidebar_blocks))
                <div class="grid grid-cols-1 lg:grid-cols-[21.25rem,1fr] gap-4">
                    <div class="space-y-6">
                        {{ $_theme->showPageSidebarContent($page->slug) }}
                    </div>

                    {{ $_theme->showPageContent($page->slug) }}
                </div>
            @else
                <div>
                    {{ $_theme->showPageContent($page->slug) }}
                </div>
            @endif
        @else
            <!-- Pagina non trovata -->
            <div class="flex flex-col items-center justify-center py-8 space-y-4">
                <!-- Contenuto per errore 404 -->
            </div>
        @endif
    </div>
</x-layouts.marketing>
```

## Integrazione con il CMS

Il modulo CMS si integra con Folio per gestire le pagine dinamiche. I componenti chiave di questa integrazione sono:

### 1. Modello Page

Il modello `Page` dal modulo CMS memorizza i dati delle pagine, inclusi:
- Titolo
- Slug (URL)
- Contenuto (usando blocchi strutturati)
- Informazioni della sidebar
- Traduzioni

### 2. Helper del Tema

Il tema fornisce helper per renderizzare il contenuto delle pagine:

- `$_theme->showPageContent($slug)`: Renderizza i blocchi principali della pagina
- `$_theme->showPageSidebarContent($slug)`: Renderizza i blocchi della sidebar della pagina

## Localizzazione

### Struttura degli URL Localizzati

In il progetto, tutti gli URL devono includere il prefisso della lingua corrente. La struttura corretta è:

```
/{locale}/sezione/pagina
```

Esempi:
- `/it/pages/chi-siamo`
- `/en/pages/about-us`

### Generazione Corretta dei Link

Quando si generano link alle pagine, è fondamentale includere sempre la locale corrente:

```php
// CORRETTO
<a href="{{ url('/' . app()->getLocale() . '/pages/' . $page->slug) }}">{{ $page->title }}</a>

// ERRATO - manca la locale
<a href="{{ url('/pages/' . $page->slug) }}">{{ $page->title }}</a>
```

### Recupero della Locale

La locale corrente può essere recuperata usando:

```php
$locale = app()->getLocale();
```

## Best Practices

### Organizzazione delle Pagine

1. **Modularità**: Creare directory dedicate per gruppi di pagine correlate
2. **Riutilizzo**: Utilizzare componenti Blade per elementi ripetuti
3. **Chiarezza**: Utilizzare nomi di file descrittivi che riflettono il contenuto

### Form Complessi

1. **Widget Filament**: Utilizzare widget Filament per form complessi
2. **Integrazione Livewire**: Integrare i widget nelle pagine Folio tramite Livewire
3. **Separazione delle Responsabilità**: Mantenere la logica di validazione nei widget

### Performance e SEO

1. **Caching**: Implementare il caching per le pagine che cambiano raramente
2. **Eager Loading**: Utilizzare il caricamento anticipato per le relazioni quando appropriato
3. **Meta Tags**: Utilizzare meta tags appropriati per SEO
4. **Sitemap**: Implementare sitemap per migliorare l'indicizzazione

### Sicurezza

1. **Validazione Input**: Validare tutti gli input utente
2. **Sanitizzazione Output**: Sanitizzare l'output per prevenire XSS
3. **CSRF Protection**: Implementare protezione CSRF per tutti i form

## Troubleshooting

### Errori Comuni

1. **Problemi di Routing**
   - Verificare la struttura delle directory
   - Controllare la nomenclatura dei file
   - Assicurarsi che i file siano nella directory corretta

2. **Problemi di Localizzazione**
   - Verificare che gli URL includano il prefisso della lingua
   - Controllare che la locale sia recuperata correttamente
   - Assicurarsi che i link siano generati con la locale corretta

3. **Problemi di Integrazione**
   - Verificare che i widget Filament siano integrati correttamente
   - Controllare che i namespace siano corretti
   - Assicurarsi che le dipendenze siano installate

## Collegamenti Bidirezionali

- [Documentazione Generale sul Routing](../../../xot/docs/routing.md) - Modulo Xot
- [Architettura Folio + Volt + Filament](../../../xot/docs/folio_volt_architecture.md) - Modulo Xot
- [Struttura dei Moduli](../../../xot/docs/module_structure.md) - Modulo Xot
- [Localizzazione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#localization-93a84db23a) - Modulo Lang
- [Collegamenti alla Root](../../../../../docs/routing.md)

## Collegamenti tra versioni di routing.md
* [routing.md](docs/routing.md)
* [routing.md](laravel/modules/cms/docs/frontoffice/routing.md)


<a id="ui-frameworks-4800233f45"></a>

## ui frameworks

Fonte `frontoffice/ui-frameworks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ui frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui frameworks"
issues: []
discussions: []
status: draft
~~~

</details>

# UI Framework

## Introduzione

Il modulo CMS supporta l'integrazione con i principali framework UI moderni. Questa sezione descrive come configurare e utilizzare Tailwind CSS, Flowbite e shadcn/ui nel contesto del CMS.

## Tailwind CSS

### Installazione
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

### Configurazione
```javascript
// tailwind.config.js
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {},
    },
    plugins: [],
}
```

### Integrazione con Vite
```javascript
// vite.config.js
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

## Flowbite

### Installazione
```bash
npm install flowbite
```

### Configurazione
```javascript
// tailwind.config.js
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js"
    ],
    theme: {
        extend: {},
    },
    plugins: [
        require('flowbite/plugin')
    ],
}
```

### Esempio di Utilizzo
```html
<button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
    Default
</button>
```

## shadcn/ui

### Installazione
```bash
npm install @shadcn/ui
```

### Configurazione
```javascript
// tailwind.config.js
const { fontFamily } = require("tailwindcss/defaultTheme")

module.exports = {
    darkMode: ["class"],
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        container: {
            center: true,
            padding: "2rem",
            screens: {
                "2xl": "1400px",
            },
        },
        extend: {
            colors: {
                border: "hsl(var(--border))",
                input: "hsl(var(--input))",
                ring: "hsl(var(--ring))",
                background: "hsl(var(--background))",
                foreground: "hsl(var(--foreground))",
                primary: {
                    DEFAULT: "hsl(var(--primary))",
                    foreground: "hsl(var(--primary-foreground))",
                },
                // ... altri colori
            },
            fontFamily: {
                sans: ["var(--font-sans)", ...fontFamily.sans],
            },
        },
    },
    plugins: [require("tailwindcss-animate")],
}
```

### Esempio di Componente
```vue
<template>
    <button
        class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2"
    >
        <slot />
    </button>
</template>
```

## Best Practices

1. **Performance**
   - Utilizzare PurgeCSS per rimuovere CSS non utilizzato
   - Implementare il code splitting
   - Ottimizzare le immagini

2. **Accessibilità**
   - Utilizzare colori con contrasto sufficiente
   - Implementare focus states
   - Aggiungere ARIA labels

3. **Responsive Design**
   - Utilizzare breakpoint appropriati
   - Testare su diversi dispositivi
   - Implementare mobile-first design

## Risorse Utili

- [Documentazione Tailwind](https://tailwindcss.com/docs)
- [Documentazione Flowbite](https://flowbite.com/docs)
- [Documentazione shadcn/ui](https://ui.shadcn.com/docs)

## Troubleshooting

### Errori Comuni

1. **Problemi di Stile**
   - Verificare la configurazione di Tailwind
   - Controllare l'ordine dei plugin
   - Aggiornare le dipendenze

2. **Problemi di Build**
   - Verificare la configurazione di Vite
   - Controllare i file di configurazione
   - Riavviare il server di sviluppo

3. **Problemi di Performance**
   - Ottimizzare le classi Tailwind
   - Implementare il purging
   - Utilizzare CDN per gli asset


<a id="frontoffice-flow-925fd2c3e3"></a>

## frontoffice flow

Fonte `frontoffice-flow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frontoffice flow"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frontoffice flow"
issues: []
discussions: []
status: draft
~~~

</details>

# Flusso Frontoffice <main module>

## Indice
1. [Introduzione](#introduzione)
2. [Struttura delle Route](#struttura-delle-route)
3. [Layout e Componenti](#layout-e-componenti)
4. [Gestione dei Contenuti](#gestione-dei-contenuti)
5. [Integrazione dei Moduli](#integrazione-dei-moduli)
6. [Best Practices](#best-practices)

## Introduzione

Questo documento descrive il flusso completo del frontoffice di <main module>, dalla gestione delle route alla renderizzazione dei componenti.

## Struttura delle Route

### Gestione delle Lingue
- La route base `/` reindirizza a `/{locale}` (es. `/it`)
- Il locale viene gestito da Laravel Folio
- Il file corrispondente si trova in `/laravel/Themes/One/resources/views/pages/index.blade.php`

### Struttura delle Directory
```
/laravel/Themes/One/resources/views/
├── pages/                # Pagine del frontoffice (Folio)
├── components/           # Componenti Blade
│   ├── blocks/          # Blocchi di contenuto
│   ├── sections/        # Sezioni della pagina
│   └── ui/              # Componenti UI riutilizzabili
├── layouts/             # Layout principali
└── livewire/           # Componenti Livewire
```

## Layout e Componenti

### Layout Principale (main.blade.php)
```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Meta tags e risorse -->
        @filamentStyles
        @vite(['resources/css/app.css', 'resources/js/app.js'],'themes/One')
    </head>
    <body>
        {{ $slot }}
        <livewire:toast />
        @livewire('notifications')
        @filamentScripts
    </body>
</html>
```

### Layout Applicazione (app.blade.php)
```blade
<x-layouts.main>
    <x-ui.marketing.header />
    @if (isset($header))
        <header>
            {{ $header }}
        </header>
    @endif
    <div class="mx-auto mt-5 max-w-7xl">
        {{ $slot }}
    </div>
</x-layouts.main>
```

## Gestione dei Contenuti

### Sezioni e Blocchi
- Le sezioni sono definite in `/laravel/config/local/<directory progetto>/database/content/sections/`
- Ogni sezione ha un file JSON che definisce:
  - ID e nome
  - Blocchi di contenuto
  - Attributi e stili
  - Metadata

### Esempio di Sezione (1.json)
```json
{
    "id": "1",
    "name": {
        "it": "Header Principale",
        "en": "Main Header"
    },
    "blocks": {
        "it": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "pub_theme::components.blocks.logo",
                    "src": "patient::images/logo.svg"
                }
            }
        ]
    }
}
```

## Integrazione dei Moduli

### Modulo User
- Gestisce l'autenticazione e il profilo utente
- Fornisce widget Filament per login/registrazione
- Integra Livewire per componenti dinamici

### Modulo Cms
- Gestisce la struttura delle pagine
- Fornisce i blocchi di contenuto
- Integra Filament per l'amministrazione

## Best Practices

### 1. Gestione delle Route
- Usare Laravel Folio per le pagine statiche
- Definire route API in `routes/api.php`
- Mantenere la coerenza nella struttura URL

### 2. Componenti
- Riutilizzare i componenti UI esistenti
- Seguire le convenzioni di naming
- Documentare i props e gli eventi

### 3. Contenuti
- Usare i file JSON per la configurazione
- Mantenere la struttura modulare
- Supportare la localizzazione

### 4. Performance
- Lazy loading dei componenti
- Caching dei contenuti
- Ottimizzazione delle risorse

## Collegamenti
- [Struttura Route e Viste](raccolta-funzionalita-parte-f.md#struttura-route-e-viste-e3daab1f2c)
- [Layout e Componenti](./struttura-layout-componenti-blade-<nome progetto>.md)
- [Best Practices Filament](./best-practices/filament.md)


<a id="frontoffice-7cbe5b69bf"></a>

## frontoffice

Fonte `frontoffice.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frontoffice"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frontoffice"
issues: []
discussions: []
status: draft
~~~

</details>

# Documentazione Frontoffice

## Introduzione

Questo documento descrive l'architettura e l'implementazione del frontoffice del progetto. Il frontoffice è l'interfaccia pubblica attraverso cui le gestanti possono accedere alle informazioni sul programma di <slogan>, verificare la propria idoneità, prenotare appuntamenti e monitorare il proprio percorso di cura.

## Architettura Generale

Il frontoffice è basato su un'architettura moderna che utilizza:

1. **Laravel Folio**: Per il routing basato su file
2. **Laravel Volt**: Per componenti interattivi con sintassi semplificata
3. **Livewire**: Per componenti interattivi più complessi
4. **Alpine.js**: Per interazioni JavaScript leggere e reattive
5. **Tailwind CSS**: Per lo styling e la creazione di un'interfaccia moderna e accessibile

Questa architettura è stata scelta per garantire:
- Tempi di sviluppo rapidi
- Facilità di manutenzione
- Prestazioni ottimali
- Accessibilità per tutti gli utenti
- Esperienza coerente su tutti i dispositivi

## Sistema di Routing con Laravel Folio

Il routing del frontoffice è gestito principalmente attraverso Laravel Folio, un sistema di routing basato su file che permette di creare pagine senza definire esplicitamente le rotte.

```php
// Modules/Cms/app/Providers/FolioVoltServiceProvider.php
use Laravel\Folio\Folio;

// Il provider CMS monta dinamicamente il tema attivo e le pagine dei moduli.
```

Le caratteristiche principali implementate includono:

- **Routing basato su file**: Le pagine in `resources/views/pages/` diventano automaticamente rotte accessibili
- **Parametri dinamici**: Supporto per parametri nelle URL (es. `appointments/[id].blade.php`)
- **Middleware per localizzazione**: Supporto multilingua integrato
- **Middleware per privacy**: Gestione automatica dei consensi

Esempio di pagina Folio per visualizzare un appuntamento:

```php
// resources/views/pages/appointments/[id].blade.php
<?php

use function Laravel\Folio\{middleware, name};
use Modules\Dental\Models\Appointment;
use Modules\Patient\Models\Patient;

name('appointments.show');
middleware(['auth', 'can:view,appointment']);

$appointment = Appointment::findOrFail($id);
$patient = $appointment->patient;
?>

<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Dettaglio Appuntamento</h1>

        <x-appointment-card :appointment="$appointment" :detailed="true" />

        <!-- Cronologia appuntamenti -->
        <livewire:appointment-history :patient="$patient" :exclude="$appointment->id" />
    </div>
</x-app-layout>
```

## Componenti Interattivi con Volt e Livewire

Il frontoffice utilizza Laravel Volt per componenti semplici e Livewire per componenti più complessi. Questa combinazione permette di sviluppare rapidamente interfacce interattive mantenendo il codice leggibile e manutenibile.

### Esempi di Componenti Volt

```php
// resources/views/pages/components/eligibility-checker.blade.php

<x-volt>
    @prop(['redirectTo' => 'appointment.create'])
    @state(['iseeValue' => '', 'isPregnant' => false, 'errors' => [], 'isEligible' => null])

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Verifica Idoneità</h2>

        <form wire:submit="checkEligibility">
            <div class="mb-4">
                <x-input-label for="iseeValue" value="Valore ISEE" />
                <x-text-input id="iseeValue" wire:model="iseeValue" type="number" class="mt-1 block w-full" required />
                @error('iseeValue') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" wire:model="isPregnant" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ml-2">Sono in stato di gravidanza</span>
                </label>
                @error('isPregnant') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <x-primary-button type="submit">Verifica Idoneità</x-primary-button>
        </form>

        @if ($isEligible === true)
            <div class="mt-4 p-4 bg-green-100 text-green-700 rounded-md">
                <p class="font-medium">Congratulazioni! Sei idonea a partecipare al programma.</p>
                <a href="{{ route($redirectTo) }}" class="mt-2 inline-block text-indigo-600 underline">Prenota un appuntamento</a>
            </div>
        @elseif ($isEligible === false)
            <div class="mt-4 p-4 bg-red-100 text-red-700 rounded-md">
                <p class="font-medium">Ci dispiace, non risulti idonea al programma in base ai criteri indicati.</p>
                <p class="mt-1">Per maggiori informazioni contatta il nostro centro supporto.</p>
            </div>
        @endif
    </div>

    <script>
        function checkEligibility() {
            // Controlla che i valori siano validi
            this.errors = [];

            if (!this.iseeValue) {
                this.errors.push('Il valore ISEE è obbligatorio');
                return;
            }

            if (!this.isPregnant) {
                this.errors.push('Solo le gestanti possono accedere al programma');
                return;
            }

            // Valore ISEE massimo per l'idoneità
            this.isEligible = (this.iseeValue <= 20000 && this.isPregnant);
        }
    </script>
</x-volt>
```

### Componenti Livewire Principali

I componenti Livewire implementati includono:

- **AppointmentBooking**: Workflow completo per prenotazione appuntamenti
- **EligibilityVerification**: Verifica i requisiti di accesso al programma
- **PatientProfile**: Gestione del profilo paziente
- **AppointmentCalendar**: Visualizzazione e gestione appuntamenti
- **OralHealthAssessment**: Questionario di valutazione <slogan>
- **Notifications**: Sistema di notifiche per le pazienti

## Integrazione con il Backend

Il frontoffice si integra con il backend tramite diversi canali:

1. **Connessione diretta ai modelli**: Per operazioni semplici (Volt/Folio)
2. **Livewire**: Per operazioni complesse con validazione e logica sul server
3. **API RESTful**: Per operazioni asincrone avanzate
4. **Eventi real-time**: Per notifiche push in tempo reale

Esempio di integrazione tramite API:

```php
// resources/js/api/appointments.js
import axios from 'axios';

export default {
    getAvailableSlots(date, dentistId = null) {
        return axios.get('/api/appointments/available-slots', {
            params: { date, dentist_id: dentistId }
        });
    },

    bookAppointment(data) {
        return axios.post('/api/appointments', data);
    },

    rescheduleAppointment(id, data) {
        return axios.patch(`/api/appointments/${id}/reschedule`, data);
    },

    cancelAppointment(id, reason) {
        return axios.delete(`/api/appointments/${id}`, {
            data: { cancellation_reason: reason }
        });
    }
};
```

## Caratteristiche Chiave del Frontoffice

### 1. Portale Informativo

Il frontoffice include sezioni informative sulle tematiche di <slogan> durante la gravidanza:

- Importanza dell'igiene orale in gravidanza
- Rischi e problematiche comuni
- Consigli pratici e best practice
- FAQ e glossario

### 2. Verifica Idoneità

Sistema di verifica dei requisiti di accesso al programma (ISEE inferiore a 20.000 euro e stato di gravidanza).

### 3. Gestione Appuntamenti

Funzionalità complete per la gestione degli appuntamenti, inclusi:

- Prenotazione guidata multi-step
- Visualizzazione disponibilità in tempo reale
- Ricalendarizzazione e cancellazione
- Promemoria automatici

### 4. Area Personale

Ogni gestante ha accesso a un'area personale che include:

- Riepilogo dati personali
- Cronologia appuntamenti
- Documenti e referti
- Piano di trattamento
- Notifiche e comunicazioni

### 5. Materiale Educativo

Sezione contenente risorse educative sulla <slogan>:

- Articoli informativi
- Video tutorial
- Infografiche
- Checklist per l'igiene orale quotidiana

## Accessibilità e Compliance

Il frontoffice è stato sviluppato con particolare attenzione a:

- **Accessibilità WCAG 2.1 AA**: Supporto completo per screen reader e navigazione da tastiera
- **Design responsivo**: Ottimizzato per desktop, tablet e dispositivi mobili
- **Compliance GDPR**: Gestione trasparente dei consensi e dei dati personali
- **Multilingua**: Supporto per italiano e le principali lingue straniere

## Testing e Qualità

Il frontoffice è sottoposto a:

- Test automatizzati di UI con Laravel Dusk
- Test unitari per la logica di business
- Test di accessibilità con strumenti automatizzati
- Test manuali con utenti reali

## Override dei Template FrontOffice

La personalizzazione dell'header del FrontOffice si effettua sovrascrivendo la Blade nel tema attivo:
```
<laravel_base>/Themes/<ThemeName>/resources/views/components/sections/header.blade.php
```
I dati dell'header sono caricati da:
```
<laravel_base>/config/local/<project_key>/database/content/sections/1.json
```
Assicurarsi che la directory `database` sia minuscola.

## Estensione del Frontoffice

Per estendere il frontoffice con nuove funzionalità:

1. Aggiungere nuove pagine nella directory `resources/views/pages/`
2. Creare nuovi componenti Volt o Livewire come necessario
3. Integrare con il backend tramite Livewire o APIs
4. Aggiornare la documentazione

## Collegamenti Bidirezionali
- [README](../../README.md) - Documentazione principale del modulo
- [Architettura](raccolta-architettura.md#architecture-177dd4024e) - Architettura generale del frontoffice
- [Gestione Route](raccolta-funzionalita-parte-c.md#gestione-route-folio-4349bcaf65) - Gestione delle route con Folio
- [Volt](raccolta-funzionalita-parte-f.md#volt-web-application-5a220def24) - Sviluppo con Laravel Volt
- [Layout](struttura-layout-componenti-blade-<nome progetto>.md) - Struttura dei layout
- [Homepage](raccolta-funzionalita-parte-c.md#homepage-d16f4b8f21) - Gestione della homepage
- [Componenti](raccolta-interfaccia-parte-a.md#components-000ec40866) - Componenti riutilizzabili
- [Wizard](raccolta-interfaccia-parte-c.md#ux-wizard-registrazione-paziente-411272de64) - Wizard di registrazione

## Vedi Anche
- [Modulo UI](../../../../UI/docs/README.md) - Componenti UI per il frontoffice
- [Modulo Lang](../../../../Lang/docs/README.md) - Gestione traduzioni
- [Modulo User](../../../../User/docs/README.md) - Gestione utenti
- [Modulo Xot](../../../../Xot/docs/README.md) - Classi base e utilities
- [Documentazione Volt](raccolta-funzionalita-parte-f.md#volt-introduction-0fb19f3a80) - Introduzione a Laravel Volt
- [Documentazione Folio](raccolta-funzionalita-parte-b.md#folio-pages-7d0a2357d1) - Gestione delle pagine con Laravel Folio


<a id="frontoffice-flow-26fb550a0e"></a>

## frontoffice flow

Fonte `frontoffice_flow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frontoffice flow"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frontoffice flow"
issues: []
discussions: []
module: theme
topic: frontoffice_flow
canonical: ../../../Themes/docs/shared-components/frontoffice-flow.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/frontoffice-flow.md


<a id="gestione-homepage-b8de97e685"></a>

## gestione homepage

Fonte `gestione-homepage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gestione homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gestione homepage"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione della Homepage in il progetto

Questo documento fornisce una panoramica generale della gestione della homepage in il progetto. Per i dettagli tecnici dell'implementazione, consultare la [documentazione tecnica nel modulo CMS](../laravel/modules/cms/project_docs/homepage.md).

## Panoramica

La homepage di il progetto è il punto di ingresso principale per gli utenti del portale. È progettata per:

1. Fornire informazioni chiare sui servizi offerti
2. Facilitare l'accesso ai servizi per le pazienti vulnerabili in stato di gravidanza
3. Presentare statistiche e informazioni sul progetto

## Struttura dei File

La homepage di il progetto è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   /var/www/html/<directory progetto>/laravel/config/local/<directory progetto>/database/content/pages/1.json
   ```
   Questo file contiene la definizione completa dei contenuti della homepage.

2. **Template Blade**:
   ```
   /laravel/Themes/One/resources/views/pages/index.blade.php
   ```
   Questo file gestisce il rendering dei contenuti.

## Configurazione dei Contenuti

Il file `1.json` contiene la struttura completa della homepage:

```json
{
    "id": "1",
    "title": {
        "it": "il progetto - Promozione della salute orale per le gestanti"
    },
    "slug": "home",
    "content_blocks": {
        "it": [
            // Blocchi di contenuto
        ]
    }
}
```

### Struttura dei Blocchi

Ogni blocco ha una struttura standard:
```json
{
    "type": "tipo_blocco",
    "data": {
        "view": "percorso_componente_blade",
        // Altri dati specifici del blocco
    }
}
```

## Tipi di Blocchi Disponibili

1. **Hero** (`type: "hero"`):
   - Sezione principale con immagine di sfondo
   - Titolo e sottotitolo
   - Call-to-action personalizzabile

2. **Paragraph** (`type: "paragraph"`):
   - Blocchi di testo semplice
   - Supporto per contenuti formattati

3. **Feature Sections** (`type: "feature_sections"`):
   - Sezioni con icone
   - Titoli e descrizioni
   - Layout personalizzabile

4. **Stats** (`type: "stats"`):
   - Visualizzazione di statistiche
   - Numeri e label personalizzabili

5. **CTA** (`type: "cta"`):
   - Call-to-action standalone
   - Pulsanti e link personalizzabili

## Personalizzazione

### Modificare i Contenuti

Per modificare i contenuti della homepage:

1. Aprire il file `1.json`
2. Modificare i blocchi esistenti o aggiungerne di nuovi
3. Rispettare la struttura JSON e i tipi di blocchi supportati

### Aggiungere Nuovi Tipi di Blocchi

Per aggiungere un nuovo tipo di blocco:

1. Creare il componente Blade corrispondente
2. Aggiungere la logica di rendering nel ThemeComposer
3. Aggiungere il nuovo blocco nel file JSON

## Gestione dei Contenuti

I contenuti della homepage sono gestiti attraverso un sistema basato su JSON che permette:
- Aggiornamenti facili e veloci
- Supporto multilingua
- Flessibilità nella struttura

Per i dettagli tecnici sulla gestione dei contenuti, consultare:
- [Documentazione Tecnica CMS](../laravel/modules/cms/project_docs/homepage.md)
- [Gestione dei Blocchi](../laravel/modules/cms/project_docs/content-blocks.md)
- [Sistema dei Temi](../laravel/modules/cms/project_docs/themes.md)

## Collegamenti alla Documentazione

- [Architettura del Frontoffice](./architettura_frontoffice.md)
- [Linee Guida per la Documentazione](./linee-guida-documentazione.md)
- [Standard di Codice](./standard-codice.md)


<a id="gestione-route-folio-4349bcaf65"></a>

## gestione route folio

Fonte `gestione-route-folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gestione route folio"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gestione route folio"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione delle Route con Laravel Folio in il progetto

## Indice
1. [Introduzione](#introduzione)
2. [Named Routes in Laravel Folio](#named-routes-in-laravel-folio)
3. [Vantaggi dell'Uso di Named Routes](#vantaggi-delluso-di-named-routes)
4. [Implementazione in il progetto](#implementazione-in-<nome progetto>)
5. [Esempi Pratici](#esempi-pratici)
6. [Errori Comuni e Best Practices](#errori-comuni-e-best-practices)

## Introduzione

Questo documento descrive come vengono gestite le route in il progetto utilizzando Laravel Folio, con particolare attenzione all'uso delle named routes e alla funzione `route()` per generare URL.

## Named Routes in Laravel Folio

Laravel Folio permette di assegnare nomi alle route direttamente nei file Blade utilizzando la funzione `name()`. Questo è un esempio di come viene definita una named route in un file Folio:

```php
<?php
use function Laravel\Folio\{middleware, name};

middleware(['guest']);
name('register');

// Resto del codice...
?>
```

Questa dichiarazione assegna il nome 'register' alla route corrispondente al file in cui è definita, permettendo di riferirsi ad essa tramite questo nome in qualsiasi parte dell'applicazione.

## Vantaggi dell'Uso di Named Routes

L'utilizzo di named routes (`route('nome')`) invece di URL hardcoded (`/percorso/specifico`) offre numerosi vantaggi:

1. **Indipendenza dalla Struttura URL**: Se il percorso della route cambia, tutti i riferimenti ad essa rimangono validi perché si basano sul nome e non sul percorso.

2. **Gestione Automatica della Localizzazione**: La funzione `route()` gestisce automaticamente il prefisso della lingua corrente, eliminando la necessità di includerlo manualmente.

3. **Gestione dei Parametri**: I parametri possono essere passati in modo strutturato e sicuro.

4. **Manutenibilità**: Il codice è più facile da mantenere e aggiornare, poiché le modifiche alla struttura delle URL richiedono aggiornamenti solo nella definizione della route, non in tutti i punti in cui è referenziata.

5. **Coerenza**: Garantisce che tutti i link all'interno dell'applicazione siano coerenti e aggiornati.

## Implementazione in il progetto

In il progetto, tutte le pagine principali del frontoffice utilizzano named routes definite nei file Folio. Ecco come sono implementate:

1. **Definizione**: Nei file Blade di Folio, le route sono nominate usando `name('nome-route')`.

2. **Utilizzo**: Per generare URL verso queste route, si utilizza la funzione `route('nome-route')` invece di URL hardcoded.

3. **Contenuti Dinamici**: Nei file JSON dei contenuti, i link dovrebbero utilizzare `route('nome-route')` quando si riferiscono a pagine interne dell'applicazione.

## Esempi Pratici

### Esempio 1: Link alla Pagina di Registrazione

**Corretto (usando named route):**
```php
<a href="{{ route('register') }}">Registrati</a>
```

**Errato (URL hardcoded):**
```php
<a href="/register">Registrati</a>
```

### Esempio 2: In File JSON di Contenuto

**Corretto:**
```json
{
    "cta_text": "INIZIA ORA",
    "cta_link": "{{ route('register') }}"
}
```

**Errato:**
```json
{
    "cta_text": "INIZIA ORA",
    "cta_link": "/register"
}
```

## Errori Comuni e Best Practices

### Errori Comuni

1. **URL Hardcoded**: Utilizzare URL hardcoded come `/register` o `/it/auth/register` invece di `route('register')`.

2. **Mancata Gestione della Localizzazione**: Non considerare che la funzione `route()` gestisce automaticamente il prefisso della lingua.

3. **Inconsistenza**: Mescolare l'uso di URL hardcoded e named routes in diverse parti dell'applicazione.

### Best Practices

1. **Usa Sempre Named Routes**: Per tutti i link interni all'applicazione, utilizza sempre `route('nome-route')`.

2. **Documenta i Nomi delle Route**: Mantieni una documentazione aggiornata dei nomi delle route disponibili.

3. **Evita URL Hardcoded**: Non utilizzare mai URL hardcoded per le pagine interne dell'applicazione.

4. **Verifica i Nomi delle Route**: Prima di utilizzare un nome di route, verifica che sia effettivamente definito in un file Folio.

5. **Gestione Parametri**: Quando una route richiede parametri, passali come array associativo: `route('user.profile', ['id' => $userId])`.


<a id="gestione-homepage-43aadbf7c3"></a>

## gestione homepage

Fonte `gestione_homepage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gestione homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gestione homepage"
issues: []
discussions: []
module: theme
topic: gestione_homepage
canonical: ../../../Themes/docs/shared-components/gestione-homepage.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/gestione-homepage.md


<a id="gestione-route-folio-874dd98afc"></a>

## gestione route folio

Fonte `gestione_route_folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gestione route folio"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gestione route folio"
issues: []
discussions: []
module: theme
topic: gestione_route_folio
canonical: ../../../Themes/docs/shared-components/gestione-route-folio.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/gestione-route-folio.md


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

---

### Adding Assets {#getting-started-adding-assets}

Any assets that need to be compiled (such as JavaScript, Less, or Sass files) can be added to the `source/_assets/` directory, and Laravel Mix will process them when running `npm run dev` or `npm run prod`. The processed assets will be stored in `/source/assets/build/` (note there is no underscore on this second `assets` directory).

Then, when Jigsaw builds your site, the entire `/source/assets/` directory containing your built files (and any other directories containing static assets, such as images or fonts, that you choose to store there) will be copied to the destination build folders (`build_local`, on your local machine).

Files that don't require processing (such as images and fonts) can be added directly to `/source/assets/`.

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

## Collegamenti tra versioni di getting-started.md
* [getting-started.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#getting-started-f007f6cb65)
* [getting-started.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#getting-started-f007f6cb65)
* [getting-started.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita.md#getting-started-f007f6cb65)
* [getting-started.md](../../Tenant/docs/it/getting-started.md)
* [getting-started.md](laravel/modules/cms/project_docs/getting-started.md)


<a id="getting-started-21db5afce9"></a>

## getting started

Fonte `getting_started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "getting started"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
module: theme
topic: getting_started
canonical: ../../../Themes/docs/shared-components/getting-started.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/getting-started.md


<a id="gitignore-organization-strategy-c95421d45d"></a>

## gitignore organization strategy

Fonte `gitignore-organization-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gitignore organization strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gitignore organization strategy"
issues: []
discussions: []
status: draft
~~~

</details>

# Strategia di Organizzazione .gitignore Theme One

## Panoramica

Il file `.gitignore` del Theme One è stato riorganizzato seguendo una struttura categorizzata e ordinata per migliorare la leggibilità, la manutenzione e l'efficacia nel controllo delle versioni.

## Struttura Categorizzata

### 1. DEPENDENCIES & PACKAGES
File e directory di dipendenze che devono essere esclusi dal controllo versioni:

```gitignore
# PHP Dependencies
vendor/

# Node.js Dependencies
node_modules/
package-lock.json
```

**Motivazione**: Le dipendenze vengono gestite tramite package manager e non devono essere versionate.

### 2. BUILD & DISTRIBUTION
Output di build e file di distribuzione temporanei:

```gitignore
# Build outputs
dist/
dist-ssr/
*.local
```

**Motivazione**: I file compilati vengono generati automaticamente e non necessitano di versionamento.

### 3. LOGS & DEBUG FILES
File di log e debug generati durante lo sviluppo:

```gitignore
# General logs
logs/
*.log

# Package manager debug logs
npm-debug.log*
yarn-debug.log*
yarn-error.log*
pnpm-debug.log*
lerna-debug.log*
```

**Motivazione**: I log sono specifici dell'ambiente e non devono essere condivisi.

### 4. BACKUP & TEMPORARY FILES
File di backup e temporanei creati durante lo sviluppo:

```gitignore
# Backup files
*.backup.*
*.old
*.old1
*.old2
*.old3

# Temporary files
*.tmp
*.temp
```

**Motivazione**: File temporanei e di backup non devono inquinare il repository.

### 5. DEVELOPMENT TOOLS & CACHE
Cache e file di strumenti di sviluppo:

```gitignore
# PHP CS Fixer
.php-cs-fixer.cache

# Git tools
.git-blame-ignore-revs
.git-rewrite/
```

**Motivazione**: Cache degli strumenti sono specifici dell'ambiente locale.

### 6. OPERATING SYSTEM FILES
File specifici del sistema operativo:

```gitignore
# Windows
*.Zone.Identifier
**/*.Zone.Identifier

# macOS
.DS_Store
.AppleDouble
.LSOverride

# Linux
*~
.nfs*
```

**Motivazione**: File di sistema non devono essere versionati per compatibilità cross-platform.

### 7. IDE & EDITOR FILES
File di configurazione di IDE e editor:

```gitignore
# Visual Studio Code
.vscode/*
!.vscode/extensions.json
!.vscode/settings.json
!.vscode/tasks.json
!.vscode/launch.json

# JetBrains IDEs (IntelliJ, PHPStorm, WebStorm, etc.)
.idea/

# Visual Studio
*.suo
*.ntvs*
*.njsproj
*.sln

# Vim
*.sw?
*.swp
*.swo

# Sublime Text
*.sublime-project
*.sublime-workspace
```

**Motivazione**: Configurazioni IDE sono personali, eccetto alcune configurazioni condivise del team.

### 8. SECURITY & SENSITIVE FILES
File sensibili e di configurazione:

```gitignore
# Environment files (if any theme-specific)
.env.theme
.env.local.theme
```

**Motivazione**: File di configurazione sensibili non devono essere esposti.

### 9. THEME-SPECIFIC IGNORES
Esclusioni specifiche per il tema:

```gitignore
# Compiled assets (if any)
public/build/
public/hot

# Theme cache
cache/
storage/

# Custom theme configurations
config.local.js
config.local.json
```

**Motivazione**: File specifici del tema che non devono essere versionati.

## Miglioramenti Implementati

### ✅ Eliminazione Duplicazioni
**Prima**: File duplicati come:
- `node_modules` (appariva 3 volte)
- `*.log` (appariva 2 volte)
- `.php-cs-fixer.cache` (appariva 3 volte)
- `package-lock.json` (appariva 2 volte)

**Dopo**: Ogni voce appare una sola volta nella categoria appropriata.

### ✅ Categorizzazione Logica
- **7 categorie principali** ben definite
- **Separatori visivi** con linee di commento
- **Ordine logico** dalle dipendenze ai file specifici del tema

### ✅ Completezza Cross-Platform
- **Supporto Windows, macOS, Linux**
- **Supporto multipli IDE** (VSCode, IntelliJ, Vim, Sublime)
- **Supporto multipli package manager** (npm, yarn, pnpm)

### ✅ Best Practices Git
- **Whitelist approach** per VSCode (include solo configurazioni utili)
- **Pattern specifici** invece di esclusioni generiche
- **Commenti esplicativi** per ogni sezione

## Confronto Prima/Dopo

### Prima (Problemi)
- ❌ 49 righe disorganizzate
- ❌ Duplicazioni multiple
- ❌ Nessuna categorizzazione
- ❌ Difficile manutenzione
- ❌ Righe vuote sparse

### Dopo (Miglioramenti)
- ✅ 135 righe ben organizzate
- ✅ Zero duplicazioni
- ✅ 9 categorie logiche
- ✅ Facile manutenzione
- ✅ Struttura pulita e professionale

## Pattern Aggiuntivi Implementati

### File Extensions
```gitignore
*.tmp        # File temporanei
*.temp       # File temporanei alternativi
*.swp        # Vim swap files
*.swo        # Vim swap files backup
```

### Directory Patterns
```gitignore
logs/        # Directory di log
cache/       # Directory cache
storage/     # Directory storage tema
```

### Specific Tools
```gitignore
.php-cs-fixer.cache    # PHP CS Fixer cache
.git-blame-ignore-revs # Git blame ignore
.git-rewrite/          # Git rewrite directory
```

## Manutenzione Futura

### Quando Aggiungere Nuove Esclusioni
1. **Identificare la categoria** appropriata
2. **Verificare non sia già presente** in altra forma
3. **Aggiungere nella sezione corretta** mantenendo l'ordine alfabetico
4. **Aggiungere commento** se necessario per chiarezza

### Categorie Potenziali per Espansioni Future
- **TESTING**: File di test temporanei
- **DOCUMENTATION**: File di documentazione generati
- **DEPLOYMENT**: File di deployment specifici
- **MONITORING**: File di monitoring e analytics

## Best Practices Applicate

### Organizzazione
- **Header chiaro** con nome del tema
- **Separatori visivi** per ogni sezione
- **Commenti descrittivi** per ogni categoria
- **Ordine logico** dalla dipendenze ai file specifici

### Compatibilità
- **Multi-platform** (Windows, macOS, Linux)
- **Multi-editor** (VSCode, IntelliJ, Vim, Sublime)
- **Multi-tool** (npm, yarn, pnpm, composer)

### Sicurezza
- **File sensibili** esplicitamente esclusi
- **Configurazioni locali** protette
- **Cache tools** non esposti

## Benefici della Riorganizzazione

### Per il Team
- **Leggibilità migliorata** del file
- **Comprensione immediata** delle esclusioni
- **Manutenzione semplificata** per future aggiunte
- **Riduzione errori** da duplicazioni

### Per il Progetto
- **Repository più pulito** senza file non necessari
- **Performance migliori** del controllo versioni
- **Compatibilità cross-platform** garantita
- **Sicurezza migliorata** per file sensibili

## Collegamenti
- [Git Documentation](https://git-scm.com/docs/gitignore)
- [Laravel .gitignore Best Practices](https://laravel.com/docs/structure)
- [Theme Development Guidelines](./theme_development_guidelines.md)

*Riorganizzazione completata: gennaio 2025*


<a id="gitignore-organization-strategy-c8efa3f854"></a>

## gitignore organization strategy

Fonte `gitignore_organization_strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "gitignore organization strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gitignore organization strategy"
issues: []
discussions: []
module: theme
topic: gitignore_organization_strategy
canonical: ../../../Themes/docs/shared-components/gitignore-organization-strategy.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/gitignore-organization-strategy.md


<a id="homepage-contenuti-8f5775291d"></a>

## homepage contenuti

Fonte `homepage-contenuti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage contenuti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage contenuti"
issues: []
discussions: []
status: draft
~~~

</details>

# Contenuti Homepage il progetto

## Testo principale della homepage

Il testo seguente deve essere mostrato nella homepage del portale il progetto:

```
Benvenuta su Salute Orale,

il portale che vuole garantire alle pazienti vulnerabili in
stato di gravidanza la possibilità di accedere a servizi
odontoiatrici di prevenzione a titolo completamente
gratuito.

Se sei una donna in stato di gravidanza residente in
Italia o in attesa di permesso di soggiorno, con un
valore ISEE pari a euro 20,000 o inferiore, e vuoi
partecipare a questa iniziativa clicca il pulsante qui
sotto:
```

## Elementi visivi associati

La homepage deve includere:

1. **Logo il progetto** nell'intestazione
2. **Selettore lingua** (IT/EN) nell'intestazione
3. **Pulsante "INIZIA ORA"** sotto il testo principale
4. **Loghi dei partner** nel piè di pagina

## Riferimento visivo

L'implementazione deve seguire il design mostrato nell'immagine di riferimento:
![Riferimento homepage](/var/www/html/<directory progetto>/project_docs/images/2.png)

## Note implementative

- Il testo deve mantenere la formattazione e gli a capo come specificato
- La versione mobile e desktop devono contenere lo stesso testo
- Il testo deve essere localizzato in italiano e inglese
- Il pulsante CTA deve portare alla pagina di registrazione/verifica idoneità

## Aggiornamenti

Se il contenuto della homepage deve essere modificato, è necessario:

1. Aggiornare questo documento
2. Aggiornare il file JSON corrispondente in `/var/www/html/<directory progetto>/laravel/config/local/<directory progetto>/database/content/pages/1.json`
3. Verificare che le modifiche siano correttamente visualizzate in tutte le versioni (mobile, tablet, desktop)


<a id="homepage-management-gestione-937e6fe9c5"></a>

## homepage management 1

Fonte `homepage-management-gestione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione della Homepage

## Indice
- [Struttura dei File](#struttura-dei-file)
- [Configurazione dei Contenuti](#configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#tipi-di-blocchi-disponibili)
- [Personalizzazione](#personalizzazione)

## Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php
   ```

## Configurazione dei Contenuti

Il file `1.json` contiene la definizione completa dei contenuti della homepage:

```json
{
    "id": "1",
    "title": {"it": "Promozione della salute orale per le gestanti"},
    "slug": "home",
    "content_blocks": {"it": [ /* Blocchi di contenuto */ ]}
}
```

## Tipi di Blocchi Disponibili

1. **Hero** (`type: "hero"`):
   - Sezione principale con immagine di sfondo
   - Titolo e sottotitolo
   - Call-to-action personalizzabile

2. **Paragraph** (`type: "paragraph"`):
   - Blocchi di testo semplice
   - Supporto per contenuti formattati

3. **Feature Sections** (`type: "feature_sections"`):
   - Sezioni con icone
   - Titoli e descrizioni
   - Layout personalizzabile

4. **Stats** (`type: "stats"`):
   - Visualizzazione di statistiche
   - Numeri e label personalizzabili

5. **CTA** (`type: "cta"`):
   - Call-to-action standalone
   - Pulsanti e link personalizzabili

## Personalizzazione

### Modificare i Contenuti

Per modificare i contenuti della homepage:

1. Aprire il file `1.json`
2. Modificare i blocchi esistenti o aggiungerne di nuovi
3. Rispettare la struttura JSON e i tipi di blocchi supportati

### Aggiungere Nuovi Tipi di Blocchi

Per aggiungere un nuovo tipo di blocco:

1. Creare il componente Blade corrispondente
2. Aggiungere la logica di rendering nel ThemeComposer o nel componente `Blocks`
3. Aggiungere il nuovo blocco nel file JSON

---
**Documentazione Correlata**

- [Documentazione principale della homepage](../../../../../docs/gestione-homepage.md)


<a id="homepage-management-7bb3906a91"></a>

## homepage management

Fonte `homepage-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione Homepage

## Introduzione

La homepage è la pagina principale del sito e richiede una gestione speciale per garantire prestazioni ottimali e un'esperienza utente eccellente.

## Struttura

### Sezioni Principali
1. **Header**
   - Logo
   - Menu principale
   - CTA primario

2. **Hero**
   - Immagine/Slider
   - Titolo
   - Sottotitolo
   - CTA

3. **Features**
   - Card informative
   - Icone
   - Descrizioni brevi

4. **Content**
   - Blocchi dinamici
   - News/Eventi
   - Testimonial

5. **Footer**
   - Link utili
   - Contatti
   - Social
   - Newsletter

## Gestione

### Contenuti Dinamici
- **Slider**: Gestione immagini
- **News**: Ultime notizie
- **Eventi**: Prossimi eventi
- **Statistiche**: Dati in tempo reale

### Performance
- **Cache**: Aggressiva
- **Lazy Loading**: Immagini
- **Preload**: Risorse critiche
- **CDN**: Distribuzione

## Ottimizzazione

### SEO
- **Meta Tags**: Ottimizzati
- **Schema.org**: Markup
- **Sitemap**: Priorità
- **Canonical**: URL

### Mobile
- **Responsive**: Design
- **Touch**: Interazioni
- **Performance**: Ottimizzata
- **PWA**: Supporto

## Monitoraggio

### Analytics
- **Traffico**: Visite
- **Comportamento**: User flow
- **Conversioni**: Goal
- **Performance**: Core Web Vitals

### Errori
- **Console**: JavaScript
- **Server**: Log
- **404**: Pagine non trovate
- **Performance**: Lags

## Collegamenti
- [Content Management](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Page Management](raccolta-funzionalita-parte-d.md#page-management-58adb0869a)
- [Frontend Architecture](./frontend-architecture.md)
- [Documentazione Core](../xot/docs/documentation.md)


<a id="homepage-parity-notes-14d08db236"></a>

## homepage parity notes

Fonte `homepage-parity-notes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage parity notes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage parity notes"
issues: []
discussions: []
status: draft
~~~

</details>

# Homepage Parity Notes

## Produzione locale `/it` (STORY-054)

- **URL:** `http://127.0.0.1:8000/it` — Folio `slug="home"`.
- **JSON canonico:** [home.json](../../../config/local/fixcity/database/content/pages/home.json) (`slug: home`): elenco pubblico FixCity con mappa e CTA `/it/tickets/create`.
- [1.json](../../../config/local/fixcity/database/content/pages/1.json) è un record demo `cms-models-test`, non la homepage.
- **Sandbox parity:** [tests.homepage.json](../../../config/local/fixcity/database/content/pages/tests.homepage.json) — pagina dimostrativa, non sorgente runtime di `/it`.
- Browser locale (2026-09-27): `/it/` risponde 200 e mostra il titolo `Elenco segnalazioni`; invio CTA guest porta al form login (200). Il completamento della creazione richiede account e non è incluso in questo smoke.

## Sandbox Design Comuni

La route `tests.homepage` continua a essere alimentata dal JSON CMS:
- [tests.homepage.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.homepage.json)

La documentazione visuale e i fix attivi stanno nel tema:
- [homepage-parity-report.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/homepage-parity-report.md)
- [header-search-analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/homepage-parity/header-search-analysis.md)
- [footer-analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/homepage-parity/footer-analysis.md)
- [logo-residual-analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/homepage-parity/logo-residual-analysis.md)

Nota: in questa fase i residui sono quasi tutti nel layer di presentazione del tema, non nella struttura CMS dei blocchi.

## Structural Status

Confronto attuale utile della shell pagina:
- top-level `body` allineato tra riferimento e locale
- figli immediati di `main` allineati nello stesso ordine

Quindi la fase corrente resta coerente con il piano: mantenere la struttura CMS e rifinire i residui nel tema con CSS/JS.

## Tooling e docs correnti

Per i controlli visuali ripetibili il tooling canonico non e piu in `/tmp` ma qui:
- [inspectors.md](/var/www/_bases/base_fixcity_fila5/bashscripts/docs/homepage-visual-parity/inspectors.md)
- [inspect-readmore.mjs](/var/www/_bases/base_fixcity_fila5/bashscripts/inspectors/homepage-visual-parity/inspect-readmore.mjs)

Nota CMS aggiornata:
- i residui attivi della homepage sono quasi tutti nel tema Sixteen
- il confronto del CTA `VAI ALLA PAGINA` e tracciato in [readmore-analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/homepage-parity/readmore-analysis.md)


<a id="homepage-structure-556ad5757a"></a>

## homepage structure

Fonte `homepage-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage structure"
issues: []
discussions: []
status: draft
~~~

</details>

# Struttura della Homepage

## Introduzione

Questo documento descrive la struttura e il funzionamento della homepage nell'applicazione, concentrandosi sull'architettura tecnica che combina Laravel Folio, il sistema di temi e la gestione dei contenuti tramite blocchi.

## Architettura Generale

La homepage è implementata seguendo un'architettura modulare che separa il layout dalla gestione dei contenuti:

1. **Laravel Folio** - Gestisce il routing basato su file
2. **Theme System** - Fornisce il layout e i componenti visivi
3. **CMS Module** - Gestisce i contenuti dinamici attraverso blocchi configurabili
4. **UI Module** - Implementa i componenti visuali riutilizzabili

## File Principali

### Rotta della Homepage

La homepage è gestita dal file:

```
laravel/Themes/One/resources/views/pages/index.blade.php
```

Questo file utilizza Laravel Folio per mappare la rotta principale (`/`) o localizzata (`/{locale}`) alla homepage dell'applicazione.

### Implementazione

```php
<?php
use function Laravel\Folio\{middleware, name};
use Filament\Notifications\Notification;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Actions\Action;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Livewire\Volt\Component;
use Modules\Tenant\Services\TenantService;

/** @var array */
$base_middleware = [];

name('home');
middleware($base_middleware);

new class extends Component {};
?>

<x-layouts.marketing>
    <div>
        {!! $_theme->showPageContent('home') !!}
    </div>
</x-layouts.marketing>
```

Questo file:
1. Utilizza Laravel Folio per definire la rotta con nome 'home'
2. Applica i middleware configurati
3. Utilizza il layout marketing dal tema corrente
4. Chiama il metodo `showPageContent('home')` del ThemeComposer per renderizzare i contenuti dinamici

## Gestione del Contenuto

### ThemeComposer

Il componente chiave per la visualizzazione della homepage è la classe `ThemeComposer`:

```
laravel/Modules/Cms/app/View/Composers/ThemeComposer.php
```

Il metodo `showPageContent` recupera e renderizza i blocchi di contenuto per una specifica pagina:

```php
public function showPageContent(string $slug): Renderable
{
    Assert::isInstanceOf($page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]), Page::class, '['.__LINE__.']['.__FILE__.']');

    $blocks = $page->content_blocks;

    if (! is_array($blocks)) {
        $blocks = [];
    }
    $page = new \Modules\UI\View\Components\Render\Blocks(blocks: $blocks, model: $page);

    return $page->render();
}
```

Questo metodo:
1. Recupera la pagina dal database in base allo slug 'home'
2. Estrae i blocchi di contenuto dalla pagina
3. Utilizza il componente `Modules\UI\View\Components\Render\Blocks` per renderizzare i blocchi
4. Restituisce il contenuto HTML renderizzato

### Modello Page

Il modello `Page` in `Modules\Cms\Models\Page` memorizza la struttura e i contenuti delle pagine, inclusa la homepage:

- `slug` - Identificatore univoco della pagina, 'home' per la homepage
- `title` - Titolo della pagina
- `content_blocks` - Array JSON dei blocchi di contenuto
- `sidebar_blocks` - Array JSON dei blocchi della sidebar (opzionale per la homepage)

## Struttura dei Blocchi di Contenuto

I blocchi di contenuto sono strutturati come oggetti JSON con:

1. `type` - Tipo del blocco (es. 'hero', 'text_block', 'feature_sections', 'stats')
2. `data` - Dati specifici del blocco, incluso:
   - `view` - Path al template Blade per renderizzare il blocco
   - Campi specifici per il tipo di blocco (titolo, contenuto, immagini, ecc.)

Esempio di un blocco di tipo hero:

```json
{
    "type": "hero",
    "data": {
        "view": "ui::components.blocks.hero.v1",
        "title": "Promozione della salute orale per le gestanti",
        "subtitle": "Servizi odontoiatrici gratuiti per donne in gravidanza",
        "image": "/images/hero/dental-care.jpg",
        "cta_text": "Scopri di più",
        "cta_link": "/about"
    }
}
```

## Personalizzazione della Homepage

### Modifica del Layout

Per modificare il layout generale della homepage:

1. Modificare il file `laravel/Themes/One/resources/views/pages/index.blade.php`
2. Personalizzare il layout `<x-layouts.marketing>` o utilizzare un layout alternativo
3. Aggiungere componenti aggiuntivi prima o dopo il contenuto dinamico

### Modifica dei Contenuti

Per modificare i contenuti della homepage:

1. Utilizzare il pannello amministrativo Filament per modificare la pagina con slug 'home'
2. Aggiungere, rimuovere o modificare i blocchi di contenuto
3. Configurare i singoli blocchi in base alle esigenze

Alternativamente, è possibile modificare direttamente il file JSON della pagina (sconsigliato in produzione):

```
/laravel/config/local/database/content/pages/1.json
```

## Collegamento con i Temi

La homepage utilizza il sistema di temi dell'applicazione:

1. Il layout principale è definito in `laravel/Themes/One/resources/views/components/layouts/main.blade.php`
2. Il layout marketing estende il layout principale
3. I componenti UI sono definiti nel modulo UI e richiamati dai blocchi di contenuto

## Considerazioni di Performance

Per ottimizzare le performance della homepage:

1. **Caching**: Implementare il caching per i blocchi di contenuto
2. **Lazy Loading**: Utilizzare il lazy loading per le immagini
3. **Asset Optimization**: Ottimizzare gli asset CSS e JavaScript
4. **Query Optimization**: Ridurre il numero di query al database durante il rendering

## Best Practices

1. **Modularità**: Mantenere una chiara separazione tra layout e contenuto
2. **Riutilizzabilità**: Creare blocchi personalizzabili e riutilizzabili
3. **Localizzazione**: Gestire correttamente le traduzioni dei contenuti
4. **Testing**: Verificare la responsiveness su diversi dispositivi
5. **Manutenibilità**: Documentare le personalizzazioni e i blocchi personalizzati


<a id="homepage-struttura-corretta-49c2d8762b"></a>

## homepage struttura corretta

Fonte `homepage-struttura-corretta.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage struttura corretta"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage struttura corretta"
issues: []
discussions: []
status: draft
~~~

</details>

# Struttura e Contenuto Corretto dell'Homepage di il progetto

## Introduzione

Questo documento descrive in dettaglio la struttura e il contenuto corretto che **deve** essere mostrato nell'homepage del portale il progetto, basato sulle specifiche ufficiali del progetto contenute nel file `/var/www/html/<directory progetto>/project_docs/images/2.md`.

## Contenuto Testuale Ufficiale

### Titolo Principale
"Benvenuta su Salute Orale,"

### Testo Principale
Il testo principale da mostrare è:

"il portale che vuole garantire alle pazienti vulnerabili in stato di gravidanza la possibilità di accedere a servizi odontoiatrici di prevenzione a titolo completamente gratuito."

### Testo Secondario (Requisiti)
"Se sei una donna in stato di gravidanza residente in Italia o in attesa di permesso di soggiorno, con un valore ISEE pari a euro 20,000 o inferiore, e vuoi partecipare a questa iniziativa clicca il pulsante qui sotto:"

### Call-to-Action
Il pulsante deve contenere il testo: "INIZIA ORA"

## Elementi Visivi Richiesti

1. **Intestazione**:
   - Logo "Salute Orale" (con la "O" stilizzata)
   - Selettore lingua (IT/EN)

2. **Sezione Centrale**:
   - Sfondo blu navy
   - Testo in bianco per massimo contrasto
   - Pulsante CTA prominente con bordi arrotondati

3. **Piè di Pagina**:
   - Loghi dei partner del progetto (COI, INMP/NIHMP, Fondazione ANDI)

## Layout Complessivo

Il layout dell'homepage deve essere strutturato in modo chiaro e accessibile:

1. **Versione Mobile**:
   - Organizzazione verticale con elementi impilati
   - Intestazione compatta
   - Testo centrato per facilitare la lettura su schermi piccoli
   - Pulsante CTA grande e facilmente toccabile

2. **Versione Desktop**:
   - Layout più orizzontale che sfrutta lo spazio aggiuntivo
   - Sezione informativa più estesa a sinistra
   - Possibilità di mostrare più contenuti senza scorrimento
   - Loghi dei partner più evidenti nel piè di pagina

## Implementazione nel File JSON

Il contenuto sopra descritto deve essere correttamente implementato nel file `/var/www/html/<directory progetto>/laravel/config/local/<directory progetto>/database/content/pages/1.json` attraverso i blocchi di tipo "hero" e "paragraph", mantenendo la fedeltà assoluta al testo specificato.

## Verifica dell'Implementazione

Per verificare che l'implementazione sia corretta:

1. Confrontare il contenuto del file JSON con il testo specificato in questo documento
2. Visualizzare l'homepage sia in versione mobile che desktop
3. Confermare che tutti gli elementi visivi richiesti siano presenti
4. Verificare che i loghi dei partner siano correttamente visualizzati

## Importanza dell'Accuratezza

È fondamentale che il contenuto mostrato sia esattamente quello specificato nelle linee guida ufficiali del progetto. Eventuali discrepanze potrebbero:

1. Creare confusione nelle utenti
2. Alterare i requisiti di partecipazione
3. Compromettere l'efficacia comunicativa del portale
4. Non rispettare gli accordi con i partner del progetto

Questo documento serve come riferimento definitivo per il contenuto dell'homepage e deve essere consultato prima di qualsiasi modifica all'interfaccia utente del portale il progetto.


<a id="homepage-d16f4b8f21"></a>

## homepage

Fonte `homepage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "homepage"
issues: []
discussions: []
status: draft
~~~

</details>

# Homepage di il progetto

## Indice
- [Introduzione](#introduzione)
- [Struttura e Funzionamento](#struttura-e-funzionamento)
- [Gestione dei Contenuti](#gestione-dei-contenuti)
- [Personalizzazione](#personalizzazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

La homepage di il progetto rappresenta il punto di ingresso principale per gli utenti del portale. È progettata per fornire informazioni chiare e accessibili sui servizi offerti, con particolare attenzione alle pazienti vulnerabili in stato di gravidanza. Questo documento fornisce una panoramica della struttura e del funzionamento della homepage, con collegamenti alla documentazione dettagliata.

## Struttura e Funzionamento

La homepage di il progetto è implementata utilizzando un'architettura modulare che separa la presentazione dai contenuti. Il template principale si trova in:

```
/laravel/Themes/One/resources/views/pages/index.blade.php
```

Questo file utilizza:
- **Laravel Folio** per la gestione del routing
- **Livewire Volt** per i componenti reattivi
- **Layout Marketing** per la struttura generale della pagina
- **ThemeComposer** per il caricamento dei contenuti

Il template è volutamente semplice e delega la visualizzazione dei contenuti al metodo `showPageContent`:

```php
<x-layouts.marketing>
    <div>
        {!! $_theme->showPageContent('home') !!}
    </div>
</x-layouts.marketing>
```

## Gestione dei Contenuti

I contenuti della homepage sono definiti in un file JSON:

```
/laravel/config/local/<nome progetto>/database/content/pages/1.json
```

Questo file contiene una struttura che definisce i blocchi di contenuto della homepage, organizzati per lingua:

```json
{
    "id": "1",
    "title": {
        "it": "il progetto - Promozione della <slogan> per le gestanti"
    },
    "slug": "home",
    "content_blocks": {
        "it": [
            {
                "type": "hero",
                "data": {
                    "view": "ui::components.blocks.hero.simple",
                    "title": "Benvenuta su <slogan>,",
                    "subtitle": "...",
                    "image": "/img/hero-bg.jpg",
                    "cta_text": "INIZIA ORA",
                    "cta_link": "{{ route('register') }}"
                }
            },
            // Altri blocchi di contenuto...
        ]
    }
}
```

I tipi di blocchi disponibili sono:
1. **hero** - Sezione principale con titolo, sottotitolo e call-to-action
2. **paragraph** - Blocco di testo semplice
3. **feature_sections** - Sezioni con caratteristiche e funzionalità
4. **stats** - Sezioni con statistiche
5. **cta** - Call-to-action

## Personalizzazione

Per modificare la homepage di il progetto, ci sono due approcci principali:

### 1. Modificare i Contenuti

Per modificare i contenuti, è sufficiente aggiornare il file JSON:
```
/laravel/config/local/<nome progetto>/database/content/pages/1.json
```

È possibile:
- Modificare testi, immagini e altri dati nei blocchi esistenti
- Aggiungere nuovi blocchi di contenuto
- Riordinare o rimuovere blocchi esistenti

### 2. Modificare il Template

Per modifiche strutturali più profonde:
- Aggiornare il layout marketing
- Modificare i componenti utilizzati dai blocchi
- Creare nuovi tipi di blocchi

## Documentazione Dettagliata

Per una documentazione più approfondita sull'architettura della homepage, consulta:

- [Architettura della Homepage](../laravel/modules/cms/docs/homepage_architecture.md) - Analisi dettagliata del funzionamento della homepage
- [Gestione dei Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b) - Come gestire i contenuti tramite file JSON
- [Frontoffice](raccolta-funzionalita-parte-c.md#frontoffice-7cbe5b69bf) - Panoramica del frontoffice di il progetto

## Riferimenti

- [Architettura del Frontoffice](./architettura_frontoffice.md) - Panoramica dell'architettura del frontoffice
- [Regole per i Collegamenti nella Documentazione](./regole_collegamenti_documentazione.md) - Linee guida per i collegamenti nella documentazione

## Collegamenti Bidirezionali
- [README](../../README.md) - Documentazione principale del modulo
- [Architettura](raccolta-architettura.md#homepage-architecture-50786ca7d0) - Architettura della homepage
- [Gestione](raccolta-funzionalita-parte-c.md#homepage-management-7bb3906a91) - Gestione della homepage
- [Struttura](raccolta-funzionalita-parte-c.md#homepage-structure-556ad5757a) - Struttura dettagliata
- [Contenuti](raccolta-funzionalita-parte-c.md#homepage-contenuti-8f5775291d) - Gestione dei contenuti
- [Errori Comuni](raccolta-diagnostica.md#homepage-errori-comuni-9f7c853ece) - Problemi e soluzioni
- [Frontoffice](raccolta-funzionalita-parte-c.md#frontoffice-7cbe5b69bf) - Integrazione con il frontoffice

## Vedi Anche
- [Modulo UI](../../../../UI/docs/README.md) - Componenti UI per la homepage
- [Modulo Theme](../theme/docs/README.md) - Personalizzazione tema
- [Modulo Lang](../../../../Lang/docs/README.md) - Gestione traduzioni
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-management-3600db2496) - Sistema di gestione contenuti
- [Sezioni](raccolta-funzionalita-parte-f.md#sections-2212cf9680) - Gestione delle sezioni
- [Layout](struttura-layout-componenti-blade-<nome progetto>.md) - Struttura dei layout


<a id="homepage-contenuti-a42f8dfac0"></a>

## homepage contenuti

Fonte `homepage_contenuti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage contenuti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage contenuti"
issues: []
discussions: []
module: theme
topic: homepage_contenuti
canonical: ../../../Themes/docs/shared-components/homepage-contenuti.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/homepage-contenuti.md


<a id="homepage-structure-e4f18cc13c"></a>

## homepage structure

Fonte `homepage_structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage structure"
issues: []
discussions: []
module: theme
topic: homepage_structure
canonical: ../../../Themes/docs/shared-components/homepage-structure.md
status: superseded
superseded_by: homepage-structure-documentation-themes.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/homepage-structure.md


<a id="homepage-struttura-corretta-cd7a33c2cc"></a>

## homepage struttura corretta

Fonte `homepage_struttura_corretta.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage struttura corretta"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage struttura corretta"
issues: []
discussions: []
module: theme
topic: homepage_struttura_corretta
canonical: ../../../Themes/docs/shared-components/homepage-struttura-corretta.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/homepage-struttura-corretta.md


<a id="homepagei-comuni-f0e9ecf6e5"></a>

## homepagei comuni

Fonte `homepagei-comuni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepagei comuni"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepagei comuni"
issues: []
discussions: []
module: theme
topic: homepagei-comuni
canonical: ../../../Themes/docs/shared-components/homepage-errori-comuni.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/homepage-errori-comuni.md


<a id="semantic-45dbe5d969"></a>

## semantic

Fonte `html/semantic.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "semantic"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "semantic"
issues: []
discussions: []
status: draft
~~~

</details>

# Elementi Semantici HTML5

## Introduzione
Gli elementi semantici HTML5 forniscono significato e struttura al contenuto web. Secondo il W3C: "Un web semantico permette la condivisione e il riutilizzo dei dati tra applicazioni, aziende e comunità".

## Elementi Principali

### `<header>`
Contenitore per contenuti introduttivi o navigazione. Include tipicamente:
- Elementi heading (`<h1>` - `<h6>`)
- Logo o icona
- Informazioni sull'autore
- Menu di navigazione principale

```html
<header>
    <h1>Titolo Principale</h1>
    <nav>
        <!-- Menu di navigazione -->
    </nav>
</header>
```

### `<nav>`
Definisce una sezione di navigazione principale. Caratteristiche:
- Contiene link di navigazione primari
- Non tutti i link devono essere in `<nav>`
- Utile per l'accessibilità (screen reader)
- Può essere usato più volte nella pagina

```html
<nav>
    <a href="/home">Home</a>
    <a href="/about">Chi Siamo</a>
    <a href="/contact">Contatti</a>
</nav>
```

### `<main>`
Contenuto principale della pagina:
- Unico per pagina
- Contenuto centrale
- Esclude header, footer, nav e aside
- Importante per l'accessibilità

### `<article>`
Contenuto indipendente e autonomo:
- Post di blog
- Articoli di news
- Commenti
- Widget indipendenti

### `<section>`
Raggruppamento tematico di contenuti:
- Capitoli
- Schede
- Contenuti correlati
- Deve avere un heading

### `<aside>`
Contenuto correlato ma separato:
- Sidebar
- Note a margine
- Pubblicità
- Contenuti secondari
- Informazioni correlate

```html
<aside>
    <h3>Contenuti Correlati</h3>
    <ul>
        <li>Link correlato 1</li>
        <li>Link correlato 2</li>
    </ul>
</aside>
```

### `<footer>`
Piè di pagina del documento o sezione:
- Informazioni sull'autore
- Copyright
- Contatti
- Sitemap
- Link "torna su"
- Documenti correlati

```html
<footer>
    <p>Copyright © 2024</p>
    <nav>
        <a href="/privacy">Privacy</a>
        <a href="/terms">Termini</a>
    </nav>
</footer>
```

### `<figure>` e `<figcaption>`
Contenuto autonomo con didascalia:
- Illustrazioni
- Diagrammi
- Foto
- Listati di codice

```html
<figure>
    <img src="immagine.jpg" alt="Descrizione">
    <figcaption>Didascalia dell'immagine</figcaption>
</figure>
```

## Best Practices

### 1. Struttura Semantica
- Utilizzare tag appropriati per il contenuto
- Mantenere una gerarchia logica
- Favorire l'accessibilità
- Supportare SEO

### 2. Accessibilità
- Utilizzare landmark ARIA quando necessario
- Mantenere una struttura navigabile
- Supportare screen reader
- Fornire alternative testuali

### 3. Compatibilità
- Testare su browser diversi
- Verificare il supporto
- Utilizzare fallback quando necessario
- Mantenere la retrocompatibilità

## Tabella Elementi Semantici

| Elemento | Descrizione |
|----------|-------------|
| `<article>` | Contenuto indipendente e autonomo |
| `<aside>` | Contenuto correlato ma separato |
| `<details>` | Dettagli aggiuntivi espandibili |
| `<figcaption>` | Didascalia per elemento `<figure>` |
| `<figure>` | Contenuto autonomo con didascalia |
| `<footer>` | Piè di pagina del documento o sezione |
| `<header>` | Intestazione del documento o sezione |
| `<main>` | Contenuto principale del documento |
| `<mark>` | Testo evidenziato |
| `<nav>` | Link di navigazione |
| `<section>` | Sezione tematica del documento |
| `<summary>` | Intestazione visibile per `<details>` |
| `<time>` | Data/ora |

## Collegamenti
- [Struttura Layout](raccolta-interfaccia.md#layout-e60c054327)
- [Componenti HTML](raccolta-interfaccia.md#html-9729c6408f)
- [Accessibilità](../accessibility/README.md)

[Fonte: W3Schools](https://www.w3schools.com/html/html5_semantic_elements.asp)


<a id="page-slug-middleware-2b65c32c98"></a>

## PageSlugMiddleware — middleware dichiarati dalle pagine CMS

Fonte `http/page-slug-middleware.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PageSlugMiddleware — middleware dichiarati dalle pagine CMS"
type: reference
module: Cms
status: active
created: 2026-11-12
updated: 2026-11-12
issues: [239]
related:
  - ../cms-theme-template-runtime-reference.md
~~~

</details>

# PageSlugMiddleware

`app/Http/Middleware/PageSlugMiddleware.php` applica alle pagine Folio i middleware dichiarati nel JSON
della pagina CMS (`"middleware": ["auth"]`). Fail-closed: se non riesce a capire la protezione
risponde 503, mai pagina pubblica per errore.

## Quale pagina CMS appartiene a una richiesta

Candidati, nell'ordine (vince il primo che esiste come pagina):

| Rotta Folio | Candidati |
|---|---|
| nome di rotta (es. `tickets.create`) | il nome |
| `/{lingua}/{container0}/{slug0}` | `{container0}.{slug0}` |
| `/{lingua}/{container0}/{slug0}/{container1}` | `{container0}.{container1}` |
| **`/{lingua}/{container0}`** (un solo segmento) | **`{container0}.index`, poi `{container0}`** — stesso ordine della vista `[container0]/index` |
| parametri `slug0`, `slug` | il valore |

## 2026-11-12 — rotte a un segmento (sicurezza)

Mancavano i candidati della riga in grassetto: per `/it/profile` nessuna pagina veniva trovata, i
middleware della pagina `profile` (`auth`) non venivano applicati e le pagine personali si aprivano
anche da ospite (verifica front office di Predict, issue #239). Test:
`tests/Unit/Http/Middleware/PageSlugMiddlewareTest.php` (ricerca delle pagine finta: i test non
dipendono più dalle pagine JSON del tenant attivo).

I test unitari del modulo si lanciano con il loro `Pest.php`:

```bash
php vendor/bin/pest --bootstrap=Modules/Cms/tests/Pest.php Modules/Cms/tests/Unit/Http/Middleware/
```


<a id="iconesign-38bf7ff8d7"></a>

## iconesign

Fonte `iconesign.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "iconesign"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconesign"
issues: []
discussions: []
module: theme
topic: iconesign
canonical: ../../../Themes/docs/shared-components/icon-design.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/icon-design.md


<a id="inbound-marketing-hub-risorse-d24a4d324d"></a>

## Inbound — hub risorse Cms

Fonte `inbound-marketing-hub-risorse.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Inbound — hub risorse Cms"
type: concept
module: Cms
status: decision-input
updated: 2026-10-15
tags: [inbound, cms, risorse, afc, bmad]
qmd: "hub risorse (ownership cms) cms"
~~~

</details>

# Hub risorse (ownership Cms)

## Pattern AFC

Su [AFC risorse](https://www.afcformazione.it/risorse-strumenti-comunicazione-aziendale/)
le risorse sono poche, ordinate per **bisogno** (diagnosi → applicazione →
approfondimento), non per formato file.

## Traduzione FixCity

Pagina Cms `risorse` (o `guide`) con:

1. Checklist cittadino / operatore
2. One-pager adozione Comune
3. Link a blog evergreen e a eventi futuri
4. FAQ privacy/segnalazione

Niente cento PDF. Contenuto in JSON tenant; Sixteen solo vestito.

## Collegamenti

- Dossier: [inbound-marketing](../../Fixcity/docs/bmad/inbound-marketing/README.md)
- Blog: [afc-pattern-adaptation](../../../../Blog/docs/afc-pattern-adaptation.md)
- Sostenibilità contenuto: [project-sustainability-content.md](raccolta-funzionalita-parte-e.md#project-sustainability-content-e9366165b8)

Analisi AFC hub: [afc-formazione-pattern-analysis](../../Fixcity/docs/bmad/inbound-marketing/afc-formazione-pattern-analysis.md).

Catalogo hub ≤6: vedi [piano editoriale §6.4](../../Fixcity/docs/bmad/inbound-marketing/editorial-plan-afc-aferrari.md).


<a id="introduction-f90b081e51"></a>

## Introducendo Cms

Fonte `introduction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "introduction"
issues: []
discussions: []
title: Introducendo Cms
description: Introduzione a Module Cms
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Introducendo Cms {#introducendo-cms}

Il modulo "module_cms" è un pacchetto aggiuntivo per Laravel che fornisce funzionalità per creare e gestire un sistema di gestione dei contenuti (CMS).
## Collegamenti tra versioni di introduction.md
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/getting-familiar-with-event-sourcing/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/validation/introduction.md)
* [introduction.md](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
* [introduction.md](laravel/modules/cms/docs/introduction.md)


<a id="introduzione-920b926ecd"></a>

## Introducendo Cms

Fonte `introduzione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "introduzione"
issues: []
discussions: []
title: Introducendo Cms
description: Introduzione a Module Cms
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Introducendo Cms {#introducendo-cms}

Il modulo "module_Cms" è un pacchetto per Laravel che fornisce funzionalità per la gestione di un Cms all'interno di un'applicazione Laravel. Il modulo include metodi per gestire i post del Cms, le categorie e i tag, nonché per generare la struttura del Cms e le pagine del Cms.

Per utilizzare il modulo, è necessario installarlo tramite Composer con il comando composer require laraxot/module_Cms. Una volta installato, il modulo può essere utilizzato nell'applicazione Laravel tramite il seguente codice:

```php
use Laraxot\ModuleCms\Facades\ModuleCms;
```

Il modulo include diverse funzionalità per la gestione del Cms, come ad esempio il metodo createPost() per creare un nuovo post del Cms, o il metodo *getCategories()* per recuperare tutte le categorie del Cms.

Per utilizzare il modulo, è necessario prima configurare l'applicazione per supportare le funzionalità del Cms. La configurazione può essere eseguita tramite il comando Artisan *php artisan Cms:install*, che creerà le tabelle del database necessarie per gestire i post del Cms, le categorie e i tag, e aggiungerà le route e i controller per la gestione del Cms all'applicazione.

Una volta configurato il modulo, è possibile utilizzarlo per creare e gestire i post del Cms, gestire le categorie e i tag, e generare la struttura del Cms e le pagine del Cms. Per ulteriori informazioni su come utilizzare il modulo e su tutte le sue funzionalità, consultare la documentazione disponibile nel repository su GitHub.

Dipende un po da tutti i Moduli.
## Collegamenti tra versioni di introduzione.md
* [introduzione.md](laravel/modules/chart/docs/introduzione.md)
* [introduzione.md](laravel/modules/cms/docs/introduzione.md)


<a id="homepage-investigation-0d51ddb66d"></a>

## Investigation Homepage Audit & Feature Gap Analysis

Fonte `investigation/homepage-investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Homepage Audit & Feature Gap Analysis"
links: {github_issue: "#500"}
status: draft
updated: 2026-10-08
tags: [docs, cms, investigation]
qmd: "investigation: homepage audit cms"
~~~

</details>

# Investigation: Homepage Audit

## Problem Statement
La homepage attuale (public_html/index.php) è un semplice reindirizzamento a Laravel e non presenta contenuti statici significativi. Il vero contenuto della homepage è gestito dal modulo Cms tramite le pagine Folio.

## Current State
- Il modulo Cms ha già diverse documentazioni sulla homepage (vedi homepage-*.md in docs/)
- Mancano però:
  - Uno story BMAD che definisca il lavoro da fare per l'audit e il miglioramento della homepage
  - Un'analisi delle lacune di funzionalità rispetto ai competitor (Decoro Urbano, SeeClickFix, etc.)
  - Una proposta di design basata sui token DESIGN.md e sulla direzione breve

## Proposed Solution
1. Definire uno story BMAD per l'audit della homepage (già fatto)
2. Eseguire un'analisi delle lacune (investigation) - questo documento
3. Prendere una decisione sui cambiamenti da apportare (decision-log)
4. Implementare i cambiamenti in linea con le regole architetturali (no controller, no service, etc.)

## Evidence
- Documentazione esistente in laravel/Modules/Cms/docs/homepage-*.md
- Analisi dei competitor effettuata nello story
- Regole di progettazione antitraslopo (UX Discipline) e metodo Constraint-First

## Next Steps
- Completare il decision-log
- Implementare i cambiamenti nella homepage del modulo Cms (probabilmente tramite una Folio page e relativo Action)
- Verificare con ux_audit e PHPStan


<a id="trait-method-implementation-596212ef46"></a>

## trait method implementation

Fonte `it/trait-method-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "trait method implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "trait method implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Trait Method Implementation Rules

## Critical: DRY Principle for Trait Methods

**NEVER** duplicate trait methods in individual models! This violates DRY (Don't Repeat Yourself).

### Wrong Pattern (What was done 2026-03-02)
```php
// ❌ WRONG - Duplicating getJsonFile() in 4 models (Attachment, Menu, PageContent, Section)
class Attachment extends BaseModel
{
    use SushiToJsons;

    public function getJsonFile(): string // DUPLICATE!
    {
        // implementation
    }
}

class Menu extends BaseModel
{
    use SushiToJsons;

    public function getJsonFile(): string // DUPLICATE!
    {
        // implementation
    }
}
```

### Correct Pattern
```php
// ✅ CORRECT - Method in trait, inherited by all models
trait SushiToJsons
{
    public function getJsonFile(): string
    {
        $tbl = $this->getTable();
        $id = $this->getKey();

        $stringId = is_string($id) || is_numeric($id) ? (string) $id : 'unknown';
        $stringTbl = is_string($tbl) ? $tbl : 'unknown';

        $filename = 'database/content/'.$stringTbl.'/'.$stringId.'.json';

        return base_path($filename);
    }
}

// Models simply use the trait without duplicating methods
class Attachment extends BaseModel
{
    use SushiToJsons;
    // getJsonFile() inherited from trait - NO duplication
}

class Menu extends BaseModel
{
    use SushiToJsons;
    // getJsonFile() inherited from trait - NO duplication
}
```

### When to Add Methods to Models vs Traits

- **Add to trait**: If the method is called by the trait and needed by all models using it
- **Add to model**: If the method is model-specific or needs different implementation per model
- **Add to interface**: If the method should be available via type hints and contracts

### Why This Is Critical

1. **DRY Violation**: Same code in multiple files
2. **Maintenance Hell**: Bug fix requires updating all models
3. **Type Inconsistency**: Different implementations cause PHPStan errors
4. **Architectural Violation**: Traits are meant for code reuse
5. **Performance**: Extra methods increase memory footprint

### Example from Current Codebase

**Implementazione corretta**: `laravel/Modules/Tenant/app/Models/Traits/SushiToJsons.php` — `getJsonFile()` definito UNA VOLTA nel trait.

**Modelli Cms** (Attachment, Menu, PageContent, Section): usano `SushiToJsons` e **non** ridefiniscono `getJsonFile()`. Ereditano dal trait.

**Override leciti** (path specifico): InformationSchemaTable, Comune, TestSushiModel — hanno path diversi (database_path, module_path) quindi override giustificato.

### Altro esempio: getBlocksBySlug

`getBlocksBySlug(string $slug, ?string $side)` è usato da Page e Section. Sta in `HasBlocks`, non nei modelli. I View Components (Page, Section) chiamano `PageModel::getBlocksBySlug()` / `SectionModel::getBlocksBySlug()` — il metodo è ereditato dal trait.

### Rule di riferimento

- `.cursor/rules/trait-methods-no-duplication.mdc`


<a id="json-content-slug-uniqueness-c88e23f91a"></a>

## Contenuti JSON: unicita' dello slug e nome canonico

Fonte `json-content-slug-uniqueness.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: cms-json-content-slug-uniqueness
title: "Contenuti JSON: unicita' dello slug e nome canonico"
type: guide
status: active
created: 2026-10-13
qmd: "cms json content collision slug duplicato sushi page tests tenant override nome canonico"
updated: 2026-10-20
tags: [docs, cms]
~~~

</details>

# Contenuti JSON: unicita' dello slug e nome canonico

`Modules\Cms\Models\Page` (e `Section`) leggono i contenuti da file JSON tramite Sushi. Lo slug identifica il record.

## Regole

La cartella è il contenitore dell'URL. Il campo `slug` nel file è solo l'ultimo pezzo. `SushiToJsons` (`File::allFiles`, non solo i json in cima) prefissa la cartella: `pages/blog/view.json` con `"slug": "view"` diventa `blog.view`. Due file che dopo il prefisso hanno lo stesso slug danno `CMS content collision` (HTTP 500).

| File | `slug` nel JSON | Slug letto |
|---|---|---|
| `blog/index.json` | `index` | `blog.index` |
| `blog/view.json` | `view` | `blog.view` |
| `services/view.json` | `view` | `services.view` |
| `area-personale/pratiche.json` | `pratiche` | `area-personale.pratiche` |
| `home.json` | `home` | `home` |

`view.json` è la scheda di un record (`/blog/{slug}`, `/events/{slug}`, `/services/{slug}`). Le voci fisse (`pratiche`, `login`, `create`) sono file col nome della voce, non un `view`. Una pagina sola (`home`, `privacy.index`) resta in radice: una cartella per un solo file non aggiunge un contenitore.

Il runtime è `laravel/config/<tenant>/database/content/pages/`. Una copia sotto `Modules/<Modulo>/config/` non è la pagina servita.

Pagine di prova: stanno in `pages/tests/`, lo slug nel file è l'ultimo pezzo (`servizio-dettaglio` → `tests.servizio-dettaglio`). L'indice è `tests.index`.

## Incidenti del 2026-10-13
`homepage.json` + `tests.homepage.json` e `risultati-ricerca.json` + `tests.risultati-ricerca.json` nella stessa cartella: due pagine in 500.
Risolti unificando sul nome canonico. Guardia automatica prevista in `laravel/Themes/Sixteen/docs/bmad/stories/dcp-09-json-content-integrity-guard.story.md`.
Contratto del tema: `laravel/Themes/Sixteen/docs/layout-runtime-contract.md`.

## Sezioni con template alternativo (`tpl`)
`<x-section slug="header" tpl="v1" />` cerca la vista `pub_theme::components.sections.<slug>.<tpl>` (default `v1`; il footer canonico del sito usa `v1`). Una sezione nuova = un file `sections/<slug>.json`
con `blocks.it/en[].data` e un template `sections/<slug>/<tpl>.blade.php` che unisce i `data` dei blocchi come fanno gli altri template. Usato da `layouts/design-comuni` del tema Sixteen (2026-10-13).


<a id="lang-link-321cd99265"></a>

## lang link

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Cms

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/project_docs/module_lang.md)
- [Traduzioni in Filament](../../../../Lang/docs/wiki/reference/raccolta-interfaccia.md#filament-translations-75ae805fd0) - **IMPORTANTE**: Regole per l'uso delle traduzioni nei componenti Filament

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/modules/chart/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/reporting/project_docs/lang-link.md)
* [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](laravel/modules/xot/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/dental/project_docs/lang-link.md)
* [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../Tenant/docs/lang-link.md)
* [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](laravel/modules/patient/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/cms/project_docs/lang-link.md)


<a id="lang-link-26a01fd54d"></a>

## lang link

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
module: theme
topic: lang_link
canonical: ../../../Themes/docs/shared-components/lang-link-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/lang-link-Modules.md


<a id="laravel-folio-governance-9b641a7e69"></a>

## laravel folio governance

Fonte `laravel-folio-governance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel folio governance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel folio governance"
issues: []
discussions: []
status: draft
~~~

</details>

# Laravel Folio Governance

## Contesto

Nel progetto il frontoffice CMS e i temi pubblici usano Laravel Folio come router file-based. Questo significa che la struttura dei file Blade non e' una comodita' estetica: e' la definizione stessa delle route pubbliche.

## Regole operative

- Se una pagina puo' esistere come file Folio, non va duplicata in `routes/web.php`.
- Il provider che monta Folio e' il punto corretto per URI prefix, domain routing e middleware condivisi.
- `index.blade.php` rappresenta il root della directory; usarlo evita slug di comodo o redirect artificiali.
- Le variabili di route vanno espresse tramite filename dinamici (`[slug]`, `[id]`, `[...segments]`).
- Se il dominio lo consente, preferire implicit model binding via filename a resolver personalizzati sparsi.
- Le pagine Blade non devono farsi carico di riparare mount o middleware errati.

## `render()` e `name()`

- `name()` e' utile solo per route che richiedono URL generation stabile.
- `render()` e' appropriato per arricchire la response o passare dati alla view, non per concentrare business logic o ricostruire a mano il contesto di routing.

## Dynamic Theme Paths

Per supportare l'architettura modulare di Laraxot, il mount point di Folio non deve essere hardcoded.
L'unico owner è `Modules\Cms\Providers\FolioVoltServiceProvider` — **non** `App\Providers\FolioServiceProvider`
(istruizione: scomodare `laravel/app/Providers/FolioServiceProvider.php` è sbagliato; basta Cms).
Il path tema si risolve con `XotData::make()->getPubThemeViewPath('pages')`; i moduli abilitati espongono
`resources/views/pages` (+ `pages/api` → `/api`). SSoT: [bmad/folio-volt-sole-owner.md](../../bmad/folio-volt-sole-owner.md).

## Testing

- I test devono colpire la URL Folio finale.
- Le regressioni di locale, middleware o precedence vanno verificate a livello route, non solo a livello view/component.
- Se si usa model binding implicito, coprire almeno un caso di binding corretto e un caso di mancata risoluzione.

## Deployment

- Laravel Folio resta compatibile con `php artisan route:cache`.
- Eventuali eccezioni sul caching di route tradotte appartengono ai package di localizzazione, non a Folio.

## Fonte

- Laravel Folio docs: https://laravel.com/docs/12.x/folio
- Repository: https://github.com/laravel/folio


<a id="laravel-folio-operational-rules-5b8fc4b254"></a>

## laravel folio operational rules

Fonte `laravel-folio-operational-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel folio operational rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel folio operational rules"
issues: []
discussions: []
status: draft
~~~

</details>

# Laravel Folio Operational Rules

## Fonte

Studio basato su:

- documentazione ufficiale Laravel Folio
- repository ufficiale `laravel/folio`

## Regole operative per questo progetto

### 1. Folio-first sul frontoffice

Le pagine frontoffice del CMS e del tema devono essere rappresentate come pagine Folio nei path montati, non come route controller duplicate.

### 2. Parametri dal filename

Usare il naming Folio quando il path lo richiede:

- `[slug]`
- `[id]`
- `[...segments]`

Questo evita parsing manuale inutile dei segmenti.

### 3. Model binding da filename

Se il caso d'uso e' compatibile, Folio puo' risolvere implicit binding direttamente dal filename. Va preferito a wiring manuale disperso.

### 4. Middleware nel posto giusto

- middleware di gruppo: nel mount `Folio::path(...)->middleware(...)`
- middleware specifici: dentro la page con `middleware(...)`

Non usare il Blade page come luogo dove compensare middleware mancanti.

### 5. Named routes con disciplina

`name()` va usato quando una pagina necessita davvero integrazione con `route()`. Non tutte le pagine devono essere nominate per forza.

### 6. Render hook con moderazione

`render()` serve per modellare la response o arricchire la view con dati aggiuntivi. Non deve diventare un contenitore di business logic pesante.

### 7. Route cache

Folio va considerato compatibile con la route cache del framework. Non va escluso dai workflow di deploy.


<a id="laravel-localization-governance-b0e409696c"></a>

## laravel localization governance

Fonte `laravel-localization-governance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel localization governance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel localization governance"
issues: []
discussions: []
status: draft
~~~

</details>

# Laravel Localization Governance

## Contesto

Il progetto usa `mcamara/laravel-localization` come layer applicativo per negotiation lingua, redirect intelligenti e URL localizzate. Questo cambia il contratto di routing del frontoffice: la locale non e' un dettaglio di view, ma parte dell'identita' della route.

## Regole

- Le pagine pubbliche devono avere URL localizzata come URL canonica di rendering.
- Le URL senza prefisso locale esistono per redirect o fallback, non per servire contenuti duplicati con lingua variabile.
- Header, footer, blocchi CMS, CTA e form action devono usare helper `LaravelLocalization` invece di concatenare `"/".app()->getLocale()`.
- Le route localizzate vanno testate con assert semantiche sulla lingua finale del documento.

## Middleware e redirect

- `localeSessionRedirect` va considerato il punto in cui la lingua richiesta viene memorizzata e riapplicata.
- `localizationRedirect` evita duplicazioni quando la locale di default va nascosta nell'URL.
- Se una pagina come `/de` deve rendere la home in tedesco, il sistema deve produrre markup coerente con la locale richiesta e non limitarsi a cambiare solo il path.

## Caching

- Se il progetto usa route localization o translated routes del package, evitare `route:cache` e `optimize` come sostituti indifferenti.
- Il caching corretto e' `php artisan route:trans:cache`.

## Testing

- Un test su pagina localizzata deve verificare almeno uno di questi segnali:
- `<html lang="xx">`
- URL localizzata finale attesa
- contenuti o traduzioni inequivocabilmente appartenenti alla locale
- Per casi che falliscono per bootstrap precoce in ambiente test, usare il bootstrap per-locale del package basato su `LaravelLocalization::ENV_ROUTE_KEY`.

## Fonte

- README ufficiale `mcamara/laravel-localization`: https://github.com/mcamara/laravel-localization


<a id="launch-e7929b0285"></a>

## launch

Fonte `launch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "launch"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "launch"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Launch Plan - Cms Module

## Checklist
- [ ] PHPStan Level 10 passed.
- [ ] Pest Coverage ≥90%.
- [ ] IT/EN Translations complete.
- [ ] XotBase integration verified.


<a id="legal-pages-json-rule-cacd3b27ea"></a>

## legal pages json rule

Fonte `legal-pages-json-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "legal pages json rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "legal pages json rule"
issues: []
discussions: []
status: draft
~~~

</details>

# Legal Pages JSON Rule

## Regola

Le pagine legali principali devono esistere come JSON page nel content repository locale:

- `config/local/laravelpizza/database/content/pages/privacy.json`
- `config/local/laravelpizza/database/content/pages/terms.json`

Con slug corrispondenti:

- `privacy`
- `terms`

## Motivazione

Nel frontoffice Laravel Pizza:

- il footer linka pagine legali;
- i flussi GDPR e i form fanno riferimento a privacy e termini;
- il renderer Folio `pages/[slug].blade.php` si aspetta pagine CMS risolvibili via slug.

Se i JSON mancano:

- `/it/privacy` e `/it/terms` non hanno contenuto valido;
- i link legali diventano rotti o inconsistenti;
- la compliance percepita del sito peggiora.

## Regola di implementazione

1. Prima creare o aggiornare i JSON.
2. Usare blocchi compatibili con il runtime CMS.
3. Verificare almeno:
   - route `GET /it/privacy`
   - route `GET /it/terms`
4. Aggiungere Pest coverage per i due slug quando si tocca questa area.


<a id="leggi-ux-1a70b4a077"></a>

## leggi ux

Fonte `leggi-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "leggi ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "leggi ux"
issues: []
discussions: []
status: draft
~~~

</details>

# Leggi di User Experience (UX)

Questo documento riassume le principali leggi di UX basate sul sito [Laws of UX](https://lawsofux.com/) e spiega come applicarle al progetto il progetto. L'obiettivo è migliorare l'esperienza utente dell'applicazione seguendo principi consolidati di design e psicologia cognitiva.

## Indice
1. [Effetto Estetica-Usabilità](#effetto-estetica-usabilità)
2. [Sovraccarico di Scelta](#sovraccarico-di-scelta)
3. [Chunking](#chunking)
4. [Bias Cognitivo](#bias-cognitivo)
5. [Carico Cognitivo](#carico-cognitivo)
6. [Soglia di Doherty](#soglia-di-doherty)
7. [Legge di Fitts](#legge-di-fitts)
8. [Flusso](#flusso)
9. [Effetto Gradiente di Obiettivo](#effetto-gradiente-di-obiettivo)
10. [Legge di Hick](#legge-di-hick)
11. [Legge di Jakob](#legge-di-jakob)
12. [Legge della Regione Comune](#legge-della-regione-comune)
13. [Legge della Prossimità](#legge-della-prossimità)
14. [Legge di Prägnanz](#legge-di-prägnanz)
15. [Legge della Similarità](#legge-della-similarità)
16. [Legge della Connessione Uniforme](#legge-della-connessione-uniforme)
17. [Modello Mentale](#modello-mentale)
18. [Legge di Miller](#legge-di-miller)
19. [Rasoio di Occam](#rasoio-di-occam)
20. [Paradosso dell'Utente Attivo](#paradosso-dellutente-attivo)
21. [Principio di Pareto](#principio-di-pareto)
22. [Legge di Parkinson](#legge-di-parkinson)
23. [Regola Picco-Fine](#regola-picco-fine)
24. [Legge di Postel](#legge-di-postel)
25. [Attenzione Selettiva](#attenzione-selettiva)
26. [Effetto di Posizione Seriale](#effetto-di-posizione-seriale)
27. [Legge di Tesler](#legge-di-tesler)
28. [Effetto Von Restorff](#effetto-von-restorff)
29. [Memoria di Lavoro](#memoria-di-lavoro)
30. [Effetto Zeigarnik](#effetto-zeigarnik)

## Effetto Estetica-Usabilità

**Principio**: Gli utenti spesso percepiscono un design esteticamente gradevole come più usabile.

**Applicazione in il progetto**:
- Mantenere un design pulito, moderno e professionale
- Utilizzare la palette di colori coerente in tutta l'applicazione
- Prestare attenzione alla tipografia e alla leggibilità
- Garantire che l'estetica non comprometta la funzionalità

**Implementazione pratica**:
- Adottare il sistema di design DaisyUI già implementato
- Utilizzare il font Inter per garantire leggibilità
- Mantenere spazio bianco adeguato tra gli elementi
- Verificare che i contrasti rispettino le linee guida WCAG

## Sovraccarico di Scelta

**Principio**: Gli utenti tendono a sentirsi sopraffatti quando si trovano di fronte a un numero eccessivo di opzioni.

**Applicazione in il progetto**:
- Limitare le opzioni nei menu e nelle form
- Raggruppare le funzionalità correlate
- Mostrare solo le opzioni più rilevanti per il contesto attuale
- Utilizzare le impostazioni predefinite quando possibile

**Implementazione pratica**:
- Nel wizard di registrazione paziente, suddividere i campi in step logici
- Utilizzare menu a tendina per le opzioni fisse (es. province)
- Implementare ricerca e filtri per navigare grandi insiemi di dati
- Nascondere le funzionalità avanzate in sezioni separate

## Chunking

**Principio**: Il processo di suddivisione di informazioni complesse in gruppi più piccoli e gestibili.

**Applicazione in il progetto**:
- Organizzare i moduli di input in sezioni logiche
- Raggruppare informazioni correlate
- Presentare le informazioni complesse in fasi sequenziali
- Utilizzare intestazioni chiare per distinguere le sezioni

**Implementazione pratica**:
- Continuare a utilizzare il pattern wizard per la registrazione dei pazienti
- Organizzare le dashboard in widget tematici
- Raggruppare i campi correlati nelle form (es. dati personali, contatti, ecc.)
- Utilizzare breadcrumb per mostrare la posizione nell'architettura dell'informazione

## Bias Cognitivo

**Principio**: Errori sistematici nel pensiero che influenzano la percezione degli utenti e le loro decisioni.

**Applicazione in il progetto**:
- Essere consapevoli dei pregiudizi cognitivi degli utenti
- Evitare di sovraccaricare con troppe informazioni
- Considerare le aspettative degli utenti basate sulle esperienze precedenti
- Progettare tenendo conto delle euristiche comuni

**Implementazione pratica**:
- Utilizzare pattern di design familiari per gli operatori sanitari
- Fornire feedback immediato sulle azioni dell'utente
- Utilizzare icone e simboli standard del settore medico
- Prevenire errori attraverso la validazione e i suggerimenti

## Carico Cognitivo

**Principio**: La quantità di risorse mentali necessarie per comprendere e interagire con un'interfaccia.

**Applicazione in il progetto**:
- Ridurre il carico cognitivo eliminando elementi non necessari
- Semplificare le interfacce e i flussi di lavoro
- Utilizzare aiuti visivi per facilitare la comprensione
- Creare pattern coerenti in tutta l'applicazione

**Implementazione pratica**:
- Mostrare solo le informazioni necessarie in ogni schermata
- Utilizzare icone significative accanto alle etichette di testo
- Implementare tooltips per spiegare funzionalità complesse
- Mantenere la coerenza nella posizione degli elementi dell'interfaccia

## Soglia di Doherty

**Principio**: La produttività aumenta quando computer e utenti interagiscono a un ritmo che garantisce che nessuno dei due debba attendere l'altro (< 400ms).

**Applicazione in il progetto**:
- Ottimizzare le prestazioni dell'applicazione
- Fornire feedback immediato durante le operazioni
- Implementare caricamenti progressivi
- Utilizzare tecniche di precaricamento

**Implementazione pratica**:
- Ottimizzare le query del database per ridurre i tempi di risposta
- Utilizzare indicatori di caricamento per operazioni > 400ms
- Implementare la validazione dei form in tempo reale con Livewire
- Utilizzare tecniche di caching per dati frequentemente acceduti

## Legge di Fitts

**Principio**: Il tempo necessario per raggiungere un obiettivo è una funzione della distanza e della dimensione dell'obiettivo.

**Applicazione in il progetto**:
- Rendere i pulsanti di azione principali più grandi
- Posizionare le azioni comuni in aree facilmente raggiungibili
- Prestare attenzione alla distanza tra elementi interattivi correlati
- Considerare le aree clickable/tappable su dispositivi mobili

**Implementazione pratica**:
- Posizionare i pulsanti di salvataggio/invio in posizioni coerenti e facilmente raggiungibili
- Aumentare l'area clickable per i pulsanti principali
- Mantenere adeguata spaziatura tra elementi interattivi per evitare click errati
- Applicare il design responsive considerando l'uso su tablet per gli operatori

## Flusso

**Principio**: Lo stato mentale in cui una persona è completamente immersa e concentrata nell'attività che sta svolgendo.

**Applicazione in il progetto**:
- Progettare flussi di lavoro che mantengano l'attenzione dell'utente
- Ridurre al minimo le interruzioni
- Bilanciare sfida e competenza
- Fornire feedback immediato

**Implementazione pratica**:
- Creare wizard e flussi di lavoro che guidino l'utente passo dopo passo
- Minimizzare il numero di pagine per completare un'attività
- Implementare autosave per prevenire la perdita di dati
- Fornire feedback visivi durante l'interazione con l'interfaccia

## Effetto Gradiente di Obiettivo

**Principio**: La tendenza ad avvicinarsi a un obiettivo aumenta con la prossimità all'obiettivo stesso.

**Applicazione in il progetto**:
- Mostrare il progresso verso il completamento di attività
- Suddividere attività complesse in step più piccoli
- Fornire ricompense intermedie
- Visualizzare chiaramente quanto manca alla fine

**Implementazione pratica**:
- Utilizzare barre di avanzamento nei wizard multi-step
- Mostrare il numero di step completati/rimanenti
- Implementare feedback positivo per ogni step completato
- Evidenziare i vantaggi del completamento dell'operazione

## Legge di Hick

**Principio**: Il tempo necessario per prendere una decisione aumenta con il numero e la complessità delle scelte.

**Applicazione in il progetto**:
- Limitare il numero di opzioni presentate contemporaneamente
- Organizzare le opzioni in categorie logiche
- Semplificare le scelte complesse
- Utilizzare valori predefiniti sensati

**Implementazione pratica**:
- Implementare menu a tendina per lunghe liste di opzioni
- Utilizzare panel sidebar categorizzati per la navigazione
- Offrire ricerca e filtri per grandi set di dati
- Suggerire valori predefiniti basati sul contesto

## Legge di Jakob

**Principio**: Gli utenti trascorrono la maggior parte del tempo su altri siti. Preferiscono che il tuo sito funzioni come tutti gli altri siti che già conoscono.

**Applicazione in il progetto**:
- Seguire le convenzioni di design comuni
- Utilizzare pattern di navigazione standard
- Non reinventare interazioni di base
- Adottare elementi UI familiari

**Implementazione pratica**:
- Seguire le convenzioni di Filament per il pannello amministrativo
- Utilizzare iconografia standard per azioni comuni
- Implementare navigation patterns familiari (breadcrumb, tab, menu laterali)
- Mantenere la coerenza con i pattern di form standard

## Legge della Regione Comune

**Principio**: Gli elementi tendono a essere percepiti come gruppi se condividono un'area con un confine chiaramente definito.

**Applicazione in il progetto**:
- Utilizzare bordi e sfondi per raggruppare informazioni correlate
- Separare visivamente diverse sezioni funzionali
- Creare card e container per contenuti distinti
- Utilizzare spacing consistente

**Implementazione pratica**:
- Utilizzare card per raggruppare informazioni correlate nelle dashboard
- Implementare sezioni ben definite nei form complessi
- Separare visivamente diverse funzionalità nella UI
- Mantenere uno spacing gerarchico coerente

## Legge della Prossimità

**Principio**: Gli oggetti vicini tra loro tendono a essere percepiti come un gruppo.

**Applicazione in il progetto**:
- Posizionare elementi correlati vicini tra loro
- Utilizzare spaziatura coerente per indicare relazioni
- Separare gruppi non correlati con spazio maggiore
- Organizzare layout considerando la prossimità

**Implementazione pratica**:
- Raggruppare elementi di form correlati con spaziatura minima
- Posizionare azioni correlate vicine tra loro
- Utilizzare grid layouts con spaziatura gerarchica
- Mantenere etichette vicine ai campi corrispondenti

## Legge di Prägnanz

**Principio**: Le persone percepiranno e interpreteranno immagini ambigue o complesse nella forma più semplice possibile.

**Applicazione in il progetto**:
- Preferire semplicità e chiarezza nel design
- Ridurre la complessità visiva
- Utilizzare forme e pattern riconoscibili
- Evitare ambiguità visive

**Implementazione pratica**:
- Utilizzare icone semplici e chiare
- Mantenere layout puliti e prevedibili
- Evitare decorazioni non funzionali
- Assicurarsi che gli elementi interattivi siano chiaramente riconoscibili

## Legge della Similarità

**Principio**: L'occhio umano tende a percepire elementi simili come un'immagine, forma o gruppo completo.

**Applicazione in il progetto**:
- Utilizzare stili consistenti per elementi con funzioni simili
- Differenziare visivamente categorie diverse di contenuti
- Applicare trattamenti visivi coerenti per elementi correlati
- Utilizzare colori per indicare categorie

**Implementazione pratica**:
- Applicare stili consistenti per pulsanti con funzioni simili
- Utilizzare schema di colori coerente per elementi simili
- Differenziare chiaramente stati diversi (attivo, disabilitato, ecc.)
- Utilizzare tipografia consistente per elementi della stessa importanza

## Legge della Connessione Uniforme

**Principio**: Gli elementi visivamente connessi sono percepiti come più correlati rispetto a elementi senza connessione.

**Applicazione in il progetto**:
- Utilizzare linee o connettori per mostrare relazioni
- Collegare visivamente elementi correlati
- Utilizzare continuità visiva per guidare l'utente
- Implementare pattern di navigazione connessi

**Implementazione pratica**:
- Utilizzare linee nei wizard per connettere gli step
- Implementare breadcrumb che mostrano connessione gerarchica
- Utilizzare linee di divisione per separare sezioni correlate
- Collegare visivamente le etichette ai campi corrispondenti

## Modello Mentale

**Principio**: Un modello compresso basato su ciò che pensiamo di sapere su un sistema e come funziona.

**Applicazione in il progetto**:
- Allineare l'interfaccia con i modelli mentali degli utenti
- Utilizzare metafore familiari
- Fornire feedback che confermi il modello mentale dell'utente
- Considerare il contesto di utilizzo e le aspettative degli utenti

**Implementazione pratica**:
- Utilizzare terminologia familiare per gli operatori sanitari
- Organizzare i dati del paziente in modo simile alle cartelle cliniche fisiche
- Implementare workflow che rispecchiano i processi reali delle cliniche
- Fornire tooltips e aiuti contestuali per guidare gli utenti

## Legge di Miller

**Principio**: La persona media può tenere solo 7 (più o meno 2) elementi nella memoria di lavoro.

**Applicazione in il progetto**:
- Limitare le opzioni presentate contemporaneamente
- Raggruppare le informazioni in chunk significativi
- Evitare di richiedere agli utenti di memorizzare informazioni
- Fornire supporti esterni alla memoria

**Implementazione pratica**:
- Limitare le opzioni di menu principali a 5-9 elementi
- Raggruppare funzionalità correlate in categorie
- Mostrare informazioni contestuali rilevanti durante i task
- Implementare ricerca e filtri per accedere a grandi set di dati

## Rasoio di Occam

**Principio**: Tra ipotesi concorrenti che predicono ugualmente bene, si dovrebbe selezionare quella con minor numero di assunzioni.

**Applicazione in il progetto**:
- Preferire soluzioni semplici a quelle complesse
- Rimuovere funzionalità non essenziali
- Semplificare i flussi di lavoro
- Ridurre al minimo i passaggi richiesti

**Implementazione pratica**:
- Progettare workflow con il minimo di passaggi necessari
- Eliminare opzioni e configurazioni non essenziali
- Preferire design minimalista che si concentra sulla funzionalità
- Automatizzare passaggi quando possibile

## Paradosso dell'Utente Attivo

**Principio**: Gli utenti non leggono mai i manuali ma iniziano immediatamente a utilizzare il software.

**Applicazione in il progetto**:
- Progettare interfacce intuitive che non richiedono istruzioni
- Fornire aiuto contestuale
- Implementare onboarding progressivo
- Rendere le funzionalità facilmente scopribili

**Implementazione pratica**:
- Utilizzare etichette chiare e descrittive
- Fornire tooltips contestuali per funzionalità complesse
- Implementare wizard guidati per processi complessi
- Mostrare suggerimenti in-app per nuove funzionalità

## Principio di Pareto

**Principio**: Il principio di Pareto afferma che, per molti eventi, circa l'80% degli effetti deriva dal 20% delle cause.

**Applicazione in il progetto**:
- Identificare e ottimizzare le funzionalità più utilizzate
- Dare priorità al design delle aree frequentemente visitate
- Rendere facilmente accessibili le azioni comuni
- Investire risorse nelle funzionalità chiave

**Implementazione pratica**:
- Posizionare le funzionalità più utilizzate in posizioni prominenti
- Ottimizzare i flussi di lavoro più comuni
- Implementare scorciatoie per le azioni frequenti
- Raccogliere dati di utilizzo per informare le decisioni di design future

## Legge di Parkinson

**Principio**: Qualsiasi attività si espanderà fino a occupare tutto il tempo disponibile.

**Applicazione in il progetto**:
- Impostare tempi e limiti chiari per le attività
- Progettare per efficienza e completamento rapido
- Fornire feedback sul tempo stimato
- Implementare promemoria e notifiche

**Implementazione pratica**:
- Mostrare il tempo stimato per completare un processo
- Implementare timer per sessioni e attività
- Fornire feedback di avanzamento chiaro
- Utilizzare prompt per incoraggiare il completamento dell'attività

## Regola Picco-Fine

**Principio**: Le persone giudicano un'esperienza principalmente in base a come si sono sentite al suo picco e alla sua fine, piuttosto che alla somma o alla media di ogni momento dell'esperienza.

**Applicazione in il progetto**:
- Prestare particolare attenzione a momenti critici dell'esperienza
- Creare conclusioni positive per i flussi di lavoro
- Mitigare i punti di attrito inevitabili
- Finire ogni sequenza di interazione con feedback positivo

**Implementazione pratica**:
- Mostrare messaggi di successo gratificanti al completamento di attività
- Implementare animazioni piacevoli per confermare azioni completate
- Rendere i momenti di attesa il più confortevoli possibile (feedback, hint, ecc.)
- Concludere i wizard con conferme positive e indicazioni sul prossimo passo

## Legge di Postel

**Principio**: Essere liberali in ciò che si accetta e conservativi in ciò che si invia.

**Applicazione in il progetto**:
- Accettare vari formati di input quando possibile
- Validare i dati in modo flessibile ma output in formato standard
- Fornire feedback costruttivo sugli errori
- Gestire gracefully input imprevisti

**Implementazione pratica**:
- Accettare vari formati di date e numeri come input
- Implementare auto-correzione per campi comuni (es. codice fiscale)
- Fornire messaggi di errore chiari e aiuti per la correzione
- Salvare automaticamente i dati inseriti per prevenire perdite

## Attenzione Selettiva

**Principio**: Il processo di focalizzare l'attenzione solo su un sottoinsieme di stimoli in un ambiente, generalmente quelli correlati ai nostri obiettivi.

**Applicazione in il progetto**:
- Evidenziare le informazioni più importanti
- Ridurre il rumore visivo
- Guidare l'attenzione verso gli elementi chiave
- Considerare il contesto e l'obiettivo dell'utente

**Implementazione pratica**:
- Utilizzare codifica a colori per evidenziare informazioni critiche
- Implementare focus states ben definiti
- Utilizzare animazioni sottili per guidare l'attenzione
- Ridurre elementi non essenziali nelle aree di task critici

## Effetto di Posizione Seriale

**Principio**: Gli utenti tendono a ricordare meglio i primi e gli ultimi elementi di una serie.

**Applicazione in il progetto**:
- Posizionare informazioni critiche all'inizio o alla fine
- Essere consapevoli del posizionamento delle informazioni
- Evidenziare elementi nel mezzo se necessario
- Considerare l'ordine di presentazione

**Implementazione pratica**:
- Posizionare istruzioni importanti all'inizio dei form
- Mettere azioni principali alla fine di una sequenza
- Utilizzare tecniche visive per evidenziare elementi nel mezzo
- Organizzare le liste considerando l'importanza relativa degli item

## Legge di Tesler

**Principio**: La Legge di Tesler, nota anche come Legge della Conservazione della Complessità, afferma che per ogni sistema esiste una certa quantità di complessità che non può essere ridotta.

**Applicazione in il progetto**:
- Determinare dove allocare la complessità inevitabile
- Preferire complessità nel sistema piuttosto che nell'interfaccia
- Bilanciare automazione e controllo utente
- Nascondere complessità non necessaria

**Implementazione pratica**:
- Automatizzare calcoli complessi (es. scadenze ISEE)
- Implementare validazione intelligente (es. codice fiscale)
- Nascondere opzioni avanzate in sezioni collassabili
- Utilizzare valori predefiniti sensati per ridurre le decisioni richieste

## Effetto Von Restorff

**Principio**: L'effetto Von Restorff, noto anche come Effetto di Isolamento, prevede che quando sono presenti più oggetti simili, quello che differisce dal resto ha maggiori probabilità di essere ricordato.

**Applicazione in il progetto**:
- Evidenziare elementi importanti rendendoli visivamente distinti
- Utilizzare contrasto per azioni primarie
- Differenziare chiaramente gli stati e i tipi di contenuto
- Utilizzare l'unicità per guidare l'attenzione

**Implementazione pratica**:
- Utilizzare colori contrastanti per i pulsanti di azione primaria
- Evidenziare alert e messaggi importanti
- Differenziare chiaramente stati attivi/inattivi
- Utilizzare animazioni per elementi che richiedono attenzione immediata

## Memoria di Lavoro

**Principio**: Un sistema cognitivo che temporaneamente mantiene e manipola le informazioni necessarie per completare i compiti.

**Applicazione in il progetto**:
- Ridurre il carico sulla memoria di lavoro dell'utente
- Fornire riferimenti visivi
- Mantenere le informazioni contestuali visibili
- Evitare di richiedere il ricordo di informazioni da schermate precedenti

**Implementazione pratica**:
- Mostrare riepilogo delle informazioni inserite nei passaggi precedenti
- Implementare autocomplete per campi con valori prevedibili
- Fornire indicazioni contestuali durante la compilazione dei form
- Mantenere visibili le informazioni rilevanti per il task attuale

## Effetto Zeigarnik

**Principio**: Le persone ricordano meglio attività non completate o interrotte rispetto a quelle completate.

**Applicazione in il progetto**:
- Utilizzare l'incompletezza come motivatore
- Fornire indicatori di progresso chiari
- Consentire il salvataggio di attività incomplete
- Implementare promemoria per attività lasciate a metà

**Implementazione pratica**:
- Mostrare badge o indicatori per attività incomplete
- Implementare notifiche per documenti in scadenza o form incompleti
- Consentire il salvataggio di bozze per form complessi
- Fornire un elenco di "attività da completare" nelle dashboard

## Applicazione Pratica in il progetto

Per implementare efficacemente queste leggi di UX nel progetto il progetto, seguire queste linee guida:

1. **Audit dell'interfaccia esistente**:
   - Valutare l'interfaccia attuale rispetto a queste leggi
   - Identificare aree di miglioramento
   - Dare priorità agli interventi basati sull'impatto sull'utente

2. **Documentare standard di design**:
   - Creare una style guide che incorpori questi principi
   - Definire pattern di design coerenti
   - Documentare best practices per sviluppatori e designer

3. **Testare con utenti reali**:
   - Condurre test di usabilità per validare le modifiche
   - Raccogliere feedback dagli utenti
   - Iterare il design basandosi sui risultati

4. **Monitorare e migliorare**:
   - Implementare analytics per comprendere l'utilizzo reale
   - Identificare punti di attrito nell'esperienza utente
   - Migliorare continuamente basandosi sui dati

## Riferimenti

- [Laws of UX](https://lawsofux.com/)
- [Don't Make Me Think](https://www.sensible.com/dmmt.html) di Steve Krug
- [The Design of Everyday Things](https://www.nngroup.com/books/design-everyday-things-revised/) di Don Norman
- [Universal Principles of Design](https://www.rockpublishing.com/products/universal-principles-of-design-revised-and-updated) di William Lidwell
