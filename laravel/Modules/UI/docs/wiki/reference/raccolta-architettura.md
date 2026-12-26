---
title: "UI · Architettura"
type: reference
qmd: "UI Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [structure](#structure-21124eb80b) · `architecture/structure.md`
- [architecture-rules: puntatore](#architecture-rules-0166b43811) · `architecture-rules.md`
- [Regole Architetturali](#architecture-rules-4501b5ba69) · `architecture_rules.md`
- [Architettura Modulo UI](#architecture-9a48ba2471) · `core/architecture.md`
- [enum transclass implementation](#enum-transclass-implementation-b881f41aae) · `enum-transclass-implementation.md`
- [iconstatesplitcolumn actions implementation](#iconstatesplitcolumn-actions-implementation-ba493434f8) · `iconstatesplitcolumn-actions-implementation.md`
- [iconstatesplitcolumn actions implementation](#iconstatesplitcolumn-actions-implementation-85c5f43138) · `iconstatesplitcolumn_actions_implementation.md`
- [models factory seeder analysis](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [spatie media library migration](#spatie-media-library-migration-5d79a0dad0) · `spatie-media-library-migration.md`
- [spatie media library migration](#spatie-media-library-migration-3dd4193799) · `spatie_media_library_migration.md`
- [transclass rule](#transclass-rule-61a52e575b) · `transclass-rule.md`
- [UI Services and Support to Actions mapping](#ui-services-support-to-actions-5d36d4e0f0) · `wiki/concepts/ui-services-support-to-actions.md`
- [UI Architecture Sources](#ui-architecture-sources-04200ad502) · `wiki/sources/ui-architecture-sources.md`

<a id="structure-21124eb80b"></a>

## structure

Fonte `architecture/structure.md`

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

# Modulo UI

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\UI
Modules\\UI\\Database\\Factories
Modules\\UI\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_ui_fila5
Marco Sottana
- **Dipendenze**: owenvoke/blade-fontawesome * repositories type path url ../User type path url ../Tenant type path url ../Xot scripts post-autoload-dump1 @php vendor/bin/testbench package:discover --ansi
- **Totale file PHP**: 330
- **Totale classi/interfacce**: 56

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3e
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/68
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/ae
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
app
app/Actions
app/Actions/Block
app/Actions/Icon
app/Console
app/Console/Commands
app/Datas
app/Enums
app/Filament
app/Filament/Actions
app/Filament/Actions/Header
app/Filament/Actions/Table
app/Filament/Blocks
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Forms/Components/Field
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/Pages
app/Filament/Tables
app/Filament/Tables/Columns
app/Filament/Widgets
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Policies
app/Providers
app/Providers/Filament
app/Services
app/Traits
app/View
app/View/Components
app/View/Components/Page
app/View/Components/Render
app/View/Composers
app/View/View
app/View/View/Components
app_old
config
config_old
database
database/Factories_
database/factories
database/migrations
database/seeders
database_old
docs
docs/actions
docs/components
docs/layouts
docs/phpstan
docs/roadmap
lang
lang/ar
lang/cs
lang/de
lang/en
lang/es
lang/fr
lang/it
lang/nl
lang/pt_BR
lang/pt_PT
lang/ru
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/dist
resources/img
resources/img/flags
resources/img/screenshots
resources/js
resources/svg
resources/svg/flags
resources/views
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/blog
resources/views/components/blocks/blog/archivied
resources/views/components/blocks/cta
resources/views/components/blocks/cta/archivied
resources/views/components/blocks/feature_sections
resources/views/components/blocks/feature_sections/archivied
resources/views/components/blocks/header
resources/views/components/blocks/header/archivied
resources/views/components/blocks/hero
resources/views/components/blocks/images_gallery
resources/views/components/blocks/newsletter
resources/views/components/blocks/newsletter/archivied
resources/views/components/blocks/paragraph
resources/views/components/blocks/pricing
resources/views/components/blocks/pricing/archivied
resources/views/components/blocks/slider
resources/views/components/blocks/stats
resources/views/components/blocks/stats/archived
resources/views/components/blocks/testimonials
resources/views/components/blocks/testimonials/archivied
resources/views/components/blocks/title
resources/views/components/bread-link
resources/views/components/buttons
resources/views/components/headernav
resources/views/components/layouts
resources/views/components/logo
resources/views/components/menu
resources/views/components/navigation
resources/views/components/navigation/back
resources/views/components/navigation/forward
resources/views/components/navigation/navscroll
resources/views/components/navigation/thumbnav
resources/views/components/navigation/toolbar
resources/views/components/navigation/top
resources/views/components/page
resources/views/components/page/with-sidebar
resources/views/components/profile
resources/views/components/render
resources/views/components/render/block
resources/views/components/render/blocks
resources/views/components/std
resources/views/components/svg
resources/views/components/ui
resources/views/components/ui/app
resources/views/components/ui/marketing
resources/views/filament
resources/views/filament/forms
resources/views/filament/forms/components
resources/views/filament/forms/components/field
resources/views/filament/pages
resources/views/filament/table
resources/views/filament/tables
resources/views/filament/tables/columns
resources/views/filament/widgets
resources/views/layouts
resources/views/livewire
resources/views/livewire/dark-mode
resources/views/svg
resources/views/svg/flags
resources/views/svg/illustrations
resources_old
routes
routes_old
tests
tests/Feature
tests/Unit
tests_old
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\UI\\": "app/",
            "Modules\\UI\\Database\\Factories\\": "database/factories/",
            "Modules\\UI\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "owenvoke/blade-fontawesome": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../User"
        },
--
        "post-autoload-dump1": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "dealerdirect/phpcodesniffer-composer-installer": true,
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Actions\GetViewAction;
-       5 Modules\Xot\View\Components\XotBaseComponent;
-       4 Modules\Xot\Actions\Filament\Block\GetViewBlocksOptionsByTypeAction;
-       3 Modules\Xot\Actions\View\GetViewsSiblingsAndSelfAction;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Filament\Widgets\XotBaseWidget;
-       1 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       1 Modules\Xot\Filament\Blocks\XotBaseBlock;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../gdpr/docs/structure.md)
* [structure.md](../../../notify/docs/structure.md)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../user/docs/structure.md)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](../../../lang/docs/structure.md)
* [structure.md](../../../job/docs/structure.md)
* [structure.md](../../../media/docs/structure.md)
* [structure.md](../../../tenant/docs/structure.md)
* [structure.md](../../../activity/docs/structure.md)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../cms/docs/themes/structure.md)
* [structure.md](../../../cms/docs/components/structure.md)


<a id="architecture-rules-0166b43811"></a>

## architecture-rules: puntatore

Fonte `architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
title: "architecture-rules: puntatore"
type: reference
updated: 2026-05-21
status: draft
~~~

</details>

# Policy globale (puntatore)

Contenuto in wiki di progetto: non duplicare nei moduli ([#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [docs/wiki/rules/00-TRIGGER_MAP.md](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="architecture-rules-4501b5ba69"></a>

## Regole Architetturali

Fonte `architecture_rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole Architetturali"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "regole architetturali ui"
~~~

</details>

# Regole Architetturali

## Principi Fondamentali

1. **No Controller Manuali**
   - Non creare controller manualmente
   - Utilizzare Filament per la gestione del backend
   - Utilizzare Folio per la gestione delle pagine

2. **No Route Manuali**
   - Non modificare `web.php`
   - Non aggiungere route manualmente
   - Lasciare che Filament e Folio gestiscano le rotte

3. **No Middleware Personalizzati**
   - Utilizzare i middleware forniti da Filament e Folio
   - Non creare middleware personalizzati per la gestione delle rotte
   - Utilizzare i middleware di localizzazione forniti da Laravel Localization

4. **Risorse Statiche**
   - Le immagini pubbliche devono essere in `/public_html/images`
   - I file SVG dei componenti devono essere in `Modules/UI/resources/svg`
   - Non utilizzare percorsi hardcoded per le risorse statiche
   - Utilizzare sempre gli helper di Laravel per i percorsi delle risorse

5. **Service Provider**
   - I service provider devono essere in `Modules/[ModuleName]/app/Providers`
   - Ereditare da `XotBaseServiceProvider` per i moduli
   - Non duplicare la registrazione dei componenti già registrati
   - Utilizzare i trait e le interfacce fornite dai service provider base

6. **Componenti UI**
   - Utilizzare sempre i componenti Blade di Filament quando disponibili
   - Non creare componenti personalizzati se esiste già un equivalente Filament
   - Seguire le convenzioni di naming e stile di Filament
   - Utilizzare i componenti Filament per:
     - Avatar
     - Badge
     - Breadcrumbs
     - Button
     - Checkbox
     - Dropdown
     - Fieldset
     - Icon button
     - Input
     - Input wrapper
     - Link
     - Loading indicator
     - Modal
     - Pagination
     - Section
     - Select
     - Tabs

## Struttura del Progetto

### Filament
- Tutte le risorse devono essere in `app/Filament/Resources`
- Utilizzare i trait e le interfacce fornite da Filament
- Seguire le convenzioni di naming di Filament
- Utilizzare i componenti Blade di Filament per l'interfaccia utente

### Folio
- Tutte le pagine devono essere in `resources/views/pages`
- Utilizzare i middleware di Folio
- Seguire le convenzioni di routing di Folio

### Localizzazione
- Utilizzare Laravel Localization per la gestione delle traduzioni
- Non implementare soluzioni personalizzate per la localizzazione
- Seguire le best practices di Laravel Localization

### Risorse Statiche
- `/public_html/images` - Immagini pubbliche
- `Modules/UI/resources/svg` - SVG dei componenti
- `Modules/UI/resources/css` - Stili dei componenti
- `Modules/UI/resources/js` - Script dei componenti

### Service Provider
- `Modules/UI/app/Providers` - Service provider del modulo UI
- `Modules/Xot/app/Providers` - Service provider base
- `app/Providers` - Service provider dell'applicazione

## Best Practices

1. **Filament**
   - Utilizzare i form builder di Filament
   - Utilizzare i table builder di Filament
   - Utilizzare i widget di Filament
   - Localizzare le risorse usando Laravel Localization
   - Utilizzare i componenti Blade di Filament per l'interfaccia utente

2. **Folio**
   - Organizzare le pagine per lingua
   - Utilizzare i componenti Blade
   - Localizzare le pagine usando Laravel Localization

3. **Localizzazione**
   - Utilizzare i file di traduzione in `resources/lang`
   - Utilizzare le funzioni helper di Laravel (`__()`, `trans()`)
   - Non hardcodare testi nelle view

4. **Risorse Statiche**
   - Utilizzare `asset()` per le risorse pubbliche
   - Utilizzare `Vite::asset()` per le risorse compilate
   - Utilizzare i componenti SVG registrati per le icone
   - Non hardcodare percorsi delle risorse

5. **Service Provider**
   - Verificare sempre i service provider esistenti prima di crearne di nuovi
   - Utilizzare l'ereditarietà per estendere le funzionalità
   - Non duplicare la registrazione dei componenti
   - Seguire le convenzioni di naming dei moduli

6. **Componenti UI**
   - Preferire i componenti Filament ai componenti personalizzati
   - Seguire le convenzioni di stile di Filament
   - Utilizzare i componenti Filament per la consistenza dell'interfaccia
   - Documentare eventuali personalizzazioni dei componenti Filament

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class ExampleController extends Controller
{
    public function index()
    {
        return view('example');
    }
}

// Non aggiungere route manualmente
Route::get('/example', [ExampleController::class, 'index']);

// Non creare middleware personalizzati
class CustomMiddleware
{
    public function handle($request, Closure $next)
    {
        // ...
    }
}

// Non hardcodare percorsi delle risorse
<img src="/var/www/html/saluteora/laravel/public/images/avatar.png">

// Non duplicare la registrazione dei componenti
Blade::component('ui::components.icon', 'ui.icon');

// Non creare componenti personalizzati se esiste un equivalente Filament
<x-ui.button>Click me</x-ui.button>
```

### ✅ Fare

```php
// Utilizzare Filament per le risorse
class ExampleResource extends Resource
{
    public static function getNavigationLabel(): string
    {
        return __('example.title');
    }
}

// Utilizzare Folio per le pagine
// resources/views/pages/example.blade.php
<x-layout>
    <h1>{{ __('example.title') }}</h1>
</x-layout>

// Utilizzare i middleware di Laravel Localization
Route::middleware(['localize'])->group(function () {
    // Le route verranno gestite da Filament e Folio
});

// Utilizzare gli helper per le risorse
<img src="{{ asset('images/avatar.png') }}">
<x-filament::avatar />

// Ereditare dal service provider base
class UIServiceProvider extends XotBaseServiceProvider
{
    public function boot()
    {
        parent::boot();
        // Aggiungere solo le funzionalità specifiche
    }
}

// Utilizzare i componenti Filament
<x-filament::button>Click me</x-filament::button>
<x-filament::input />
<x-filament::dropdown />
```

## Collegamenti Correlati
- [Documentazione Filament](https://filamentphp.com/docs)
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Guida Componenti](./COMPONENTS_GUIDE.md)
- [Componenti Blade Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Gestione delle Rotte

### Frontoffice (Folio)
- Utilizzare Folio per tutte le rotte del frontoffice
- Le pagine devono essere posizionate in `Themes/One/resources/views/pages/`
- Non creare manualmente rotte in `web.php` o altri file di routing
- Utilizzare la struttura delle cartelle per definire le rotte
- Esempio:
  ```
  /pages/
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── profile/
    │   └── show.blade.php
    └── index.blade.php
  ```

### Backoffice (Filament)
- Utilizzare Filament per tutte le rotte di amministrazione
- Non creare manualmente rotte per le funzionalità di amministrazione
- Utilizzare i Resource e le Page di Filament
- Le rotte vengono generate automaticamente da Filament

### Cosa NON Fare
❌ Non creare manualmente rotte in `web.php`
❌ Non definire rotte personalizzate per funzionalità già gestite da Filament
❌ Non utilizzare controller tradizionali per il frontoffice
❌ Non mescolare approcci diversi per la stessa funzionalità

### Cosa Fare
✅ Utilizzare Folio per il frontoffice
✅ Utilizzare Filament per il backoffice
✅ Seguire la struttura delle cartelle per definire le rotte
✅ Mantenere la separazione tra frontoffice e backoffice

## Layout e Struttura

### Layout Frontoffice
- Utilizzare `x-layouts.main` per le pagine del frontoffice
- Non utilizzare i layout di Filament (`filament::layouts.*`) nel frontoffice
- I layout devono essere in `Themes/One/resources/views/components/layouts/`
- Struttura standard:
  ```
  /layouts/
    ├── main.blade.php      # Layout principale
    ├── app.blade.php       # Layout applicazione
    └── guest.blade.php     # Layout per utenti non autenticati
  ```

### Layout Backoffice
- Utilizzare i layout di Filament per il backoffice
- Non mescolare layout frontoffice e backoffice
- Seguire le convenzioni di Filament per i layout

### Cosa NON Fare
❌ Non utilizzare `filament::layouts.*` nel frontoffice
❌ Non creare layout personalizzati se non necessario
❌ Non mescolare approcci diversi per lo stesso scopo

### Cosa Fare
✅ Utilizzare `x-layouts.main` per il frontoffice
✅ Utilizzare i layout Filament per il backoffice
✅ Mantenere la separazione tra frontoffice e backoffice

## Volt e Folio

### Volt
- Utilizzare la direttiva `@volt` per i componenti Volt in Folio
- Struttura standard per i componenti Volt:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard per le pagine Folio:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Best Practices
- Mantenere la separazione tra logica e presentazione
- Utilizzare state per la gestione dello stato
- Documentare le azioni e gli stati
- Testare i componenti in isolamento

### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Traduzioni

### Struttura
- Utilizzare il namespace `auth.` per le traduzioni relative all'autenticazione
- Organizzare le traduzioni per contesto:
  ```
  auth/
    ├── login/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── remember_me
    │   ├── forgot_password
    │   ├── submit
    │   └── link
    ├── register/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── confirm_password
    │   ├── submit
    │   └── link
    ├── logout/
    │   ├── title
    │   ├── confirm_message
    │   ├── success_title
    │   ├── success_message
    │   ├── error_title
    │   ├── error_message
    │   ├── confirm_button
    │   ├── cancel_button
    │   ├── back_to_home
    │   └── try_again
    └── user_dropdown/
        ├── manage_account
        ├── profile
        ├── settings
        └── logout
  ```

### Best Practices
- Utilizzare chiavi di traduzione semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue supportate

### Cosa NON fare
- ❌ Hardcodare testi nelle view
- ❌ Duplicare chiavi di traduzione
- ❌ Utilizzare chiavi non semantiche
- ❌ Ignorare il supporto multilingua

### Cosa fare
- ✅ Utilizzare il namespace appropriato
- ✅ Seguire la struttura standard
- ✅ Documentare le traduzioni
- ✅ Testare in tutte le lingue

## Gestione dell'Autenticazione

### Componenti
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Best Practices
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati

## Regole di Navigazione

### Gestione degli Stati di Autenticazione

1. **Componenti di Navigazione**:
   - Utilizzare `@auth` e `@else` per gestire gli stati di autenticazione
   - Passare l'utente autenticato ai componenti che lo richiedono
   - Utilizzare le traduzioni per tutti i testi

2. **Struttura**:
   - Desktop: Menu principale e dropdown utente
   - Mobile: Menu responsive con opzioni di autenticazione
   - Mantenere la coerenza tra desktop e mobile

3. **Traduzioni**:
   - Utilizzare le chiavi di traduzione standard:
     - `auth.user_dropdown.*` per il dropdown utente
     - `auth.login.*` per il login
     - `auth.register.*` per la registrazione

4. **Cosa NON Fare**:
   - Non mescolare componenti Filament con componenti front office
   - Non hardcodare testi
   - Non duplicare la logica di autenticazione

5. **Cosa Fare**:
   - Utilizzare i componenti responsive appropriati
   - Mantenere la coerenza con il tema dark/light
   - Gestire correttamente il logout con CSRF


<a id="architecture-9a48ba2471"></a>

## Architettura Modulo UI

Fonte `core/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura Modulo UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, core]
qmd: "architettura modulo ui ui"
~~~

</details>

# Architettura Modulo UI

## 🏗️ Panoramica Architetturale

Il modulo UI è il **modulo base** per tutti i componenti UI, interfacce e design system del sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Componenti Riutilizzabili:** Evitare duplicazione di componenti UI
- **Design System Centralizzato:** Stili e componenti uniformi
- **Template Standardizzati:** Strutture uniformi per tutti i componenti

### **KISS (Keep It Simple, Stupid)**
- **Interfacce Semplici:** Componenti facili da usare e capire
- **API Minimali:** Solo i metodi e proprietà essenziali
- **Struttura Lineare:** Organizzazione logica e prevedibile

## 🏛️ Struttura delle Classi Base

### **BaseComponent**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Illuminate\View\Component;

abstract class BaseComponent extends Component
{
    // Funzionalità comuni per tutti i componenti UI
}
```

### **BaseWidget**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Filament\Widgets\Widget;

abstract class BaseWidget extends Widget
{
    // Funzionalità comuni per tutti i widget
}
```

## 🔄 Flusso di Ereditarietà

```
BaseComponent → Component (UI) → Componente concreto
BaseWidget → Widget (UI) → Widget concreto
```

## 📋 Regole di Implementazione

### **1. Estensione Obbligatoria**
- **MAI** estendere direttamente `Illuminate\View\Component`
- **MAI** estendere direttamente `Filament\Widgets\Widget`
- **SEMPRE** estendere le classi base appropriate del modulo

### **2. Naming Conventions**
- **File:** lowercase con hyphens (`ui-component.md`)
- **Cartelle:** lowercase con hyphens (`filament-widgets/`)
- **Classi:** PascalCase (`UIComponent`)
- **Metodi:** camelCase (`getComponentData`)

### **3. Struttura Standard**
```
app/
├── components/       # Componenti UI
├── widgets/          # Widget Filament
├── views/            # Template Blade
├── assets/           # CSS, JS, immagini
├── lang/             # Traduzioni
└── providers/        # Service provider
```

## 🚫 Anti-pattern da Evitare

### **1. Estensione Diretta**
```php
// MAI fare questo
class Button extends \Illuminate\View\Component
{
    // ...
}
```

### **2. Duplicazione Componenti**
```php
// MAI duplicare componenti già esistenti
class CustomButton extends BaseComponent
{
    // Duplicazione di Button esistente
}
```

### **3. Convenzioni Inconsistenti**
```php
// MAI usare convenzioni diverse
class UIButton extends BaseComponent // ✅ Corretto
class uibutton extends BaseComponent // ❌ Sbagliato
```

## ✅ Best Practices

### **1. Utilizzo Classi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Modules\UI\Components\BaseComponent;

class Button extends BaseComponent
{
    // Implementazione specifica del modulo UI
}
```

### **2. Componenti Riutilizzabili**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Modules\UI\Components\BaseComponent;

class Card extends BaseComponent
{
    public function render()
    {
        return view('ui::components.card');
    }
}
```

### **3. Widget Standardizzati**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\UI\Filament\Widgets\BaseWidget;

class StatsOverview extends BaseWidget
{
    // Implementazione specifica del modulo UI
}
```

## 🔧 Configurazione e Setup

### **1. Service Provider Registration**
```php
// Modules/UI/Providers/UIServiceProvider.php
public function boot(): void
{
    parent::boot();

    // Registrazione componenti UI
    Blade::componentNamespace('Modules\\UI\\Components', 'ui');
}
```

### **2. Configurazione Modulo**
```php
// Modules/UI/config/config.php
return [
    'name' => 'UI Module',
    'version' => '1.0.0',
    // ...
];
```

### **3. Asset Registration**
```php
// Modules/UI/Providers/UIServiceProvider.php
public function boot(): void
{
    parent::boot();

    // Registrazione asset
    $this->publishes([
        __DIR__.'/../resources/assets' => public_path('modules/ui'),
    ], 'ui-assets');
}
```

## 📊 Metriche di Qualità

### **PHPStan Compliance**
- **Livello Minimo:** 9
- **Livello Target:** 10
- **Tipizzazione:** 100% esplicita
- **PHPDoc:** Completo per tutte le classi

### **Code Coverage**
- **Test Unitari:** 100% dei componenti
- **Test di Integrazione:** 100% delle funzionalità
- **Test di Regressione:** Dopo ogni modifica

## 🔗 Collegamenti

- [Best Practices Sistema](../../../docs/core/best-practices.md)
- [Convenzioni Sistema](../../../docs/core/conventions.md)
- [Template Modulo](../../../docs/templates/module-template.md)
- [PHPStan Guide](../development/phpstan-guide.md)

---

**Ultimo aggiornamento:** Gennaio 2025
**Versione:** 2.0 - Consolidata DRY + KISS


<a id="enum-transclass-implementation-b881f41aae"></a>

## enum transclass implementation

Fonte `enum-transclass-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "enum transclass implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "enum transclass implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Implementazione transClass() negli Enum del Modulo UI

## Principio Fondamentale per il Modulo UI
**Tutti gli enum del modulo UI DEVONO utilizzare il metodo `transClass()` per gestire le traduzioni invece di chiamate dirette a `__()` o `trans()`.**

## TableLayoutEnum - Implementazione Corretta

### Pattern CORRETTO
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value.'.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value.'.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value.'.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value.'.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value.'.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value.'.helper_text');
}
```

### Anti-Pattern VIETATO (quello che c'era prima)
```php
// ❌ ERRORE: Match statement con traduzioni hardcoded
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

## File di Traduzione per TableLayoutEnum

### Struttura Richiesta
```php
// Modules/UI/lang/it/table-layout-enum.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Layout a lista tradizionale con righe di tabella',
        'tooltip' => 'Visualizza i dati in formato tabella strutturata',
        'helper_text' => 'Ideale per visualizzare molti dati in modo organizzato',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Layout a griglia responsive con card',
        'tooltip' => 'Visualizza i dati in formato card responsive',
        'helper_text' => 'Ideale per visualizzare pochi dati con focus visivo',
    ],
];
```

## Vantaggi per il Modulo UI

### 1. Consistenza
- Pattern uniforme per tutti gli enum UI
- Gestione centralizzata delle traduzioni
- Facile manutenzione e aggiornamento

### 2. Scalabilità
- Aggiunta automatica di nuove lingue
- Supporto per nuove proprietà senza modificare il codice
- Override semplice delle traduzioni

### 3. Type Safety
- Controllo automatico delle chiavi di traduzione
- Errori chiari se mancano traduzioni
- Intellisense migliorato negli IDE

## Altri Enum del Modulo UI da Convertire

### Audit Necessario
1. Verificare tutti gli enum nel modulo UI
2. Convertire tutti i metodi di traduzione a `transClass()`
3. Creare i file di traduzione appropriati
4. Testare che le traduzioni funzionino

### Pattern da Cercare
```bash
# Cercare enum con metodi di traduzione hardcoded
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
```

## Filosofia del Modulo UI
- **Filosofia**: "L'interfaccia utente deve essere cristallina come le sue traduzioni"
- **Politica**: "Non avrai traduzioni hardcoded negli enum UI"
- **Religione**: "transClass() è la via della salvezza UI"
- **Zen**: "Un enum UI che si traduce è un'interfaccia in pace"

## Implementazione Immediata Richiesta
1. **Correggere** `TableLayoutEnum.php` con il pattern `transClass()`
2. **Creare** il file di traduzione `table-layout-enum.php`
3. **Testare** che le traduzioni funzionino correttamente
4. **Documentare** la correzione

## Regola d'Oro per il Modulo UI
**"Ogni enum del modulo UI DEVE utilizzare transClass() per TUTTE le sue proprietà traducibili."**

## Collegamenti
- [../../../../../docs/enum-transclass-rule.md](../../../../../docs/enum-transclass-rule.md)
- [../filament/no-label-rule.md](../filament/no-label-rule.md)
- [../clean-code/no-obvious-comments.md](../clean-code/no-obvious-comments.md)


<a id="iconstatesplitcolumn-actions-implementation-ba493434f8"></a>

## iconstatesplitcolumn actions implementation

Fonte `iconstatesplitcolumn-actions-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "iconstatesplitcolumn actions implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn actions implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# IconStateSplitColumn Actions Implementation - Soluzione Semplice

## Problem Statement

Il problema era che il `wire:click` non funziona direttamente nelle colonne di Filament perché non sono componenti Livewire. Quando clicchi sull'icona nel `IconStateSplitColumn`, il metodo `prova()` non viene chiamato.

## Soluzione Semplice Implementata

### 1. Template Blade Semplificato
```blade
@php
    $record = $getRecord();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1 p-1">
    <x-filament::icon-button
        icon="heroicon-m-plus"
        wire:click="prova({{ $record->id }})"
        label="Test Azione"
    />
</div>
```

### 2. Metodo nel Componente PHP
```php
/**
 * Metodo per testare le azioni
 */
public function prova($recordId): void
{
    // Logica per testare l'azione
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Come Funziona

### 1. **wire:click Diretto**
- Il `wire:click` viene gestito dal componente Livewire padre
- Passa il `record->id` come parametro
- Chiama direttamente il metodo `prova()` nel componente padre

### 2. **Componente Filament**
- Usa `x-filament::icon-button` che supporta `wire:click`
- Passa automaticamente il record ID
- Gestisce l'evento a livello di componente padre

### 3. **Notifiche**
- Usa il sistema di notifiche di Filament
- Mostra feedback immediato all'utente
- Gestisce errori gracefully

## Vantaggi della Soluzione Semplice

### ✅ **KISS (Keep It Simple, Stupid)**
- **Codice minimo**: Solo poche righe di codice
- **Logica diretta**: wire:click funziona direttamente
- **Nessun JavaScript**: Non serve codice JavaScript personalizzato

### ✅ **DRY (Don't Repeat Yourself)**
- **Riutilizzo componenti**: Usa componenti Filament esistenti
- **Logica centralizzata**: Metodo semplice nel componente
- **Template pulito**: Nessuna logica complessa nel template

### ✅ **Funzionalità**
- **Test immediato**: Clicca e vedi la notifica
- **Debug facile**: Logica semplice da tracciare
- **Estendibile**: Facile aggiungere altre azioni

## Utilizzo

### Nel Template
```blade
<x-filament::icon-button
    icon="heroicon-m-plus"
    wire:click="prova({{ $record->id }})"
    label="Test Azione"
/>
```

### Nel Componente PHP
```php
public function prova($recordId): void
{
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Risultato

Ora quando clicchi sull'icona:
1. ✅ Il `wire:click` funziona correttamente
2. ✅ Il metodo `prova()` viene chiamato
3. ✅ La notifica viene mostrata
4. ✅ Il record ID viene passato correttamente

## Estensione per Altre Azioni

Per aggiungere altre azioni, basta:

### 1. Aggiungere il metodo nel componente PHP
```php
public function transitionState($recordId, $stateClass): void
{
    // Logica per la transizione di stato
    $record = $this->modelClass::find($recordId);
    $record->state->transitionTo($stateClass);

    \Filament\Notifications\Notification::make()
        ->title('Transizione Completata')
        ->success()
        ->send();
}
```

### 2. Aggiungere il pulsante nel template
```blade
<x-filament::icon-button
    icon="heroicon-o-arrow-right"
    wire:click="transitionState({{ $record->id }}, '{{ $stateClass }}')"
    label="Cambia Stato"
/>
```

## Conclusione

La soluzione semplice è la migliore perché:
- **Funziona subito**: Nessuna configurazione complessa
- **Facile da capire**: Logica diretta e chiara
- **Facile da mantenere**: Codice minimo e pulito
- **Seguendo KISS e DRY**: Principi rispettati completamente

---


title: "iconstatesplitcolumn actions implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn actions implementation"
issues: []
discussions: []
**Compatibility**: Filament 3.x, Laravel 10.x
# IconStateSplitColumn Actions Implementation - Soluzione Semplice

## Problem Statement

Il problema era che il `wire:click` non funziona direttamente nelle colonne di Filament perché non sono componenti Livewire. Quando clicchi sull'icona nel `IconStateSplitColumn`, il metodo `prova()` non viene chiamato.

## Soluzione Semplice Implementata

### 1. Template Blade Semplificato
```blade
@php
    $record = $getRecord();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1 p-1">
    <x-filament::icon-button
        icon="heroicon-m-plus"
        wire:click="prova({{ $record->id }})"
        label="Test Azione"
    />
</div>
```

### 2. Metodo nel Componente PHP
```php
/**
 * Metodo per testare le azioni
 */
public function prova($recordId): void
{
    // Logica per testare l'azione
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Come Funziona

### 1. **wire:click Diretto**
- Il `wire:click` viene gestito dal componente Livewire padre
- Passa il `record->id` come parametro
- Chiama direttamente il metodo `prova()` nel componente padre

### 2. **Componente Filament**
- Usa `x-filament::icon-button` che supporta `wire:click`
- Passa automaticamente il record ID
- Gestisce l'evento a livello di componente padre

### 3. **Notifiche**
- Usa il sistema di notifiche di Filament
- Mostra feedback immediato all'utente
- Gestisce errori gracefully

## Vantaggi della Soluzione Semplice

### ✅ **KISS (Keep It Simple, Stupid)**
- **Codice minimo**: Solo poche righe di codice
- **Logica diretta**: wire:click funziona direttamente
- **Nessun JavaScript**: Non serve codice JavaScript personalizzato

### ✅ **DRY (Don't Repeat Yourself)**
- **Riutilizzo componenti**: Usa componenti Filament esistenti
- **Logica centralizzata**: Metodo semplice nel componente
- **Template pulito**: Nessuna logica complessa nel template

### ✅ **Funzionalità**
- **Test immediato**: Clicca e vedi la notifica
- **Debug facile**: Logica semplice da tracciare
- **Estendibile**: Facile aggiungere altre azioni

## Utilizzo

### Nel Template
```blade
<x-filament::icon-button
    icon="heroicon-m-plus"
    wire:click="prova({{ $record->id }})"
    label="Test Azione"
/>
```

### Nel Componente PHP
```php
public function prova($recordId): void
{
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Risultato

Ora quando clicchi sull'icona:
1. ✅ Il `wire:click` funziona correttamente
2. ✅ Il metodo `prova()` viene chiamato
3. ✅ La notifica viene mostrata
4. ✅ Il record ID viene passato correttamente

## Estensione per Altre Azioni

Per aggiungere altre azioni, basta:

### 1. Aggiungere il metodo nel componente PHP
```php
public function transitionState($recordId, $stateClass): void
{
    // Logica per la transizione di stato
    $record = $this->modelClass::find($recordId);
    $record->state->transitionTo($stateClass);

    \Filament\Notifications\Notification::make()
        ->title('Transizione Completata')
        ->success()
        ->send();
}
```

### 2. Aggiungere il pulsante nel template
```blade
<x-filament::icon-button
    icon="heroicon-o-arrow-right"
    wire:click="transitionState({{ $record->id }}, '{{ $stateClass }}')"
    label="Cambia Stato"
/>
```

## Conclusione

La soluzione semplice è la migliore perché:
- **Funziona subito**: Nessuna configurazione complessa
- **Facile da capire**: Logica diretta e chiara
- **Facile da mantenere**: Codice minimo e pulito
- **Seguendo KISS e DRY**: Principi rispettati completamente

---


**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x


<a id="iconstatesplitcolumn-actions-implementation-85c5f43138"></a>

## iconstatesplitcolumn actions implementation

Fonte `iconstatesplitcolumn_actions_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "iconstatesplitcolumn actions implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn actions implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# IconStateSplitColumn Actions Implementation - Soluzione Semplice

## Problem Statement

Il problema era che il `wire:click` non funziona direttamente nelle colonne di Filament perché non sono componenti Livewire. Quando clicchi sull'icona nel `IconStateSplitColumn`, il metodo `prova()` non viene chiamato.

## Soluzione Semplice Implementata

### 1. Template Blade Semplificato
```blade
@php
    $record = $getRecord();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1 p-1">
    <x-filament::icon-button
        icon="heroicon-m-plus"
        wire:click="prova({{ $record->id }})"
        label="Test Azione"
    />
</div>
```

### 2. Metodo nel Componente PHP
```php
/**
 * Metodo per testare le azioni
 */
public function prova($recordId): void
{
    // Logica per testare l'azione
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Come Funziona

### 1. **wire:click Diretto**
- Il `wire:click` viene gestito dal componente Livewire padre
- Passa il `record->id` come parametro
- Chiama direttamente il metodo `prova()` nel componente padre

### 2. **Componente Filament**
- Usa `x-filament::icon-button` che supporta `wire:click`
- Passa automaticamente il record ID
- Gestisce l'evento a livello di componente padre

### 3. **Notifiche**
- Usa il sistema di notifiche di Filament
- Mostra feedback immediato all'utente
- Gestisce errori gracefully

## Vantaggi della Soluzione Semplice

### ✅ **KISS (Keep It Simple, Stupid)**
- **Codice minimo**: Solo poche righe di codice
- **Logica diretta**: wire:click funziona direttamente
- **Nessun JavaScript**: Non serve codice JavaScript personalizzato

### ✅ **DRY (Don't Repeat Yourself)**
- **Riutilizzo componenti**: Usa componenti Filament esistenti
- **Logica centralizzata**: Metodo semplice nel componente
- **Template pulito**: Nessuna logica complessa nel template

### ✅ **Funzionalità**
- **Test immediato**: Clicca e vedi la notifica
- **Debug facile**: Logica semplice da tracciare
- **Estendibile**: Facile aggiungere altre azioni

## Utilizzo

### Nel Template
```blade
<x-filament::icon-button
    icon="heroicon-m-plus"
    wire:click="prova({{ $record->id }})"
    label="Test Azione"
/>
```

### Nel Componente PHP
```php
public function prova($recordId): void
{
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Risultato

Ora quando clicchi sull'icona:
1. ✅ Il `wire:click` funziona correttamente
2. ✅ Il metodo `prova()` viene chiamato
3. ✅ La notifica viene mostrata
4. ✅ Il record ID viene passato correttamente

## Estensione per Altre Azioni

Per aggiungere altre azioni, basta:

### 1. Aggiungere il metodo nel componente PHP
```php
public function transitionState($recordId, $stateClass): void
{
    // Logica per la transizione di stato
    $record = $this->modelClass::find($recordId);
    $record->state->transitionTo($stateClass);

    \Filament\Notifications\Notification::make()
        ->title('Transizione Completata')
        ->success()
        ->send();
}
```

### 2. Aggiungere il pulsante nel template
```blade
<x-filament::icon-button
    icon="heroicon-o-arrow-right"
    wire:click="transitionState({{ $record->id }}, '{{ $stateClass }}')"
    label="Cambia Stato"
/>
```

## Conclusione

La soluzione semplice è la migliore perché:
- **Funziona subito**: Nessuna configurazione complessa
- **Facile da capire**: Logica diretta e chiara
- **Facile da mantenere**: Codice minimo e pulito
- **Seguendo KISS e DRY**: Principi rispettati completamente

---
**Last Updated**: June 2025
**Version**: 2.3
**Compatibility**: Filament 4.x, Laravel 10.x


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## models factory seeder analysis

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models factory seeder analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo UI

## Riepilogo Modelli

### Modelli Presenti
- **Nessun modello** - Il modulo UI contiene solo componenti UI, widget e assets

### Factory Presenti
- **Nessuna factory** - Non necessarie

### Seeder Presenti
- ✅ **UIDatabaseSeeder** - Seeder principale (per setup UI)

## Stato di Completezza

| Modello | Factory | Utilizzo Business Logic |
|---------|---------|------------------------|
| N/A | N/A | N/A |

## Analisi Utilizzo
- **Modulo UI**: Contiene solo componenti, widget, forms e assets
- **Nessun modello**: Corretto per modulo di interfaccia utente
- **Focus**: Componenti riutilizzabili, widget Filament, layout

## Stato Generale: ✅ CORRETTO

Il modulo UI non dovrebbe avere modelli - è dedicato a componenti di interfaccia.

---


<a id="spatie-media-library-migration-5d79a0dad0"></a>

## spatie media library migration

Fonte `spatie-media-library-migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "spatie media library migration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "spatie media library migration"
issues: []
discussions: []
status: draft
~~~

</details>

# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione
# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione
# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione
### **Filosofia & Spiritualità**
- **Evoluzione Paradigmatica**: Passaggio da gestione **atomistica** (FileUpload singoli) a gestione **sistemica** (Media Library ecosystem)
- **Humilitas Technologica**: Riconoscere la superiorità di soluzioni specializzate mature
- **Zen del Non-Agire**: Wu wei - non combattere contro l'ecosistema, fluire con esso

### **Economia & Sostenibilità**
- **ROI Esponenziale**: Riduzione drammatica dei costi di manutenzione
- **Debito Tecnico**: Eliminazione di custom implementations fragili
- **Economia Circolare**: Riuso di componenti testati e ottimizzati
- **Efficienza Energetica**: Codice più performante = minor consumo server

### **Biologia & Chimica del Codice**
- **DNA Superiore**: Architettura genetica più robusta con conversioni automatiche
- **Sistema Immunitario**: Resistenza naturale a bug comuni di file handling
- **Metabolismo**: Processamento più efficiente di upload, conversioni, storage
- **Reazioni Catalitiche**: Conversioni automatiche accelerano workflow

### **Politica & Governance**
- **Democrazia Tecnologica**: Seguire standard di comunità vs autorità interna
- **Transparency**: Comportamenti predicibili e documentati
- **Accountability**: Responsabilità verso utenti finali per soluzioni stabili

---
## 📊 Situazione Attuale (Analisi Completa)

---
## 📊 Situazione Attuale (Analisi Completa)
---
## 📊 Situazione Attuale (Analisi Completa)
### ✅ **Già Migrati a SpatieMediaLibraryFileUpload**
```php
// User Profile
SpatieMediaLibraryFileUpload::make('photo_profile')
// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')
// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie
// CMS Menu
SpatieMediaLibraryFileUpload::make('image')
// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```
### ❌ **Da Migrare (FileUpload Standard)**

// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')
// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie
// CMS Menu
SpatieMediaLibraryFileUpload::make('image')
// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```
### ❌ **Da Migrare (FileUpload Standard)**
// PatientResource (4 documenti)
Forms\Components\FileUpload::make('health_card')
Forms\Components\FileUpload::make('identity_document')
Forms\Components\FileUpload::make('isee_certificate')
Forms\Components\FileUpload::make('pregnancy_certificate')

// DoctorResource
Forms\Components\FileUpload::make('certifications')

// DoctorResource
Forms\Components\FileUpload::make('certifications')
// DoctorResource
Forms\Components\FileUpload::make('certifications')
// DoctorResource
Forms\Components\FileUpload::make('certifications')
// UI Blocks Standard
FileUpload::make('image') // Image block
FileUpload::make('background') // Hero block
FileUpload::make('logo') // InfoBlock, LogoBlock

// Appearance Pages
FileUpload::make('logo') // Logo page
FileUpload::make('background') // Background, Footer, HeaderNav
FileUpload::make('logo_header') // Metatag
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
```

### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
```

### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
abstract class BaseModel extends Model implements HasMedia
{
    use InteractsWithMedia;
    // ... User, Patient, Doctor ereditano automaticamente!
}
// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
    // ... Profili utente pronti!
// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
    // ... Tenant multi-studio pronti!
## 🎯 Strategia di Migrazione
### **Fase 1: Documentazione e Preparazione**
#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:

// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
    // ... Profili utente pronti!
// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
    // ... Tenant multi-studio pronti!
## 🎯 Strategia di Migrazione
### **Fase 1: Documentazione e Preparazione**
#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:
// Patient Documents Collections
'health_card' => 'tessere_sanitarie'
'identity_document' => 'documenti_identita'
'isee_certificate' => 'certificazioni_isee'
'pregnancy_certificate' => 'certificati_gravidanza'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// UI/Appearance Collections
'logos' => 'loghi_sistema'
'backgrounds' => 'sfondi_interfaccia'
'headers' => 'intestazioni'
```

#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
```

#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('documenti_identita')
    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
    $this->addMediaCollection('certificati_gravidanza')
### **Fase 2: Migrazione Componenti UI Base**
#### 2.1 Creazione Componenti Standardizzati
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
    $this->addMediaCollection('certificati_gravidanza')
### **Fase 2: Migrazione Componenti UI Base**
#### 2.1 Creazione Componenti Standardizzati
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
    public static function make(string $name, string $collection): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection($collection)
            ->disk('local')
            ->preserveFilenames()
            ->openable()
            ->downloadable()
            ->previewable()
            ->maxSize(10240) // 10MB
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }

    public static function forHealthCard(): SpatieMediaLibraryFileUpload
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    public static function forCertifications(): SpatieMediaLibraryFileUpload
    {
    {
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    public static function forCertifications(): SpatieMediaLibraryFileUpload
        return static::make('certifications', 'certificazioni_professionali')
            ->multiple()
            ->enableReordering()
            ->maxFiles(10)
            ->acceptedFileTypes(['application/pdf']);
#### 2.2 Helper per Immagini UI
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('logo')
    }
}
```

#### 2.2 Helper per Immagini UI
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('logo')
            ->image()
            ->disk('public')
            ->imagePreviewHeight('100')
            ->maxSize(2048) // 2MB
            ->singleFile();
    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('background')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
### **Fase 3: Implementazione Progressiva**
#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

    }

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

    }

    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('background')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
### **Fase 3: Implementazione Progressiva**
#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()
// PRIMA (FileUpload standard)
'health_card' => Forms\Components\FileUpload::make('health_card')
    ->disk('private')
    ->directory('patient-documents/health-cards')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
    ->maxSize(5120),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
#### 3.2 UI Blocks - Standardizzazione Architettura
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo
// PRIMA
FileUpload::make('image'),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
#### 3.2 UI Blocks - Standardizzazione Architettura
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo
// PRIMA
FileUpload::make('image'),
// DOPO
\Modules\UI\Filament\Components\SpatieImageUpload::make('image', 'content_images')
    ->imagePreviewHeight('250')
    ->conversion('thumbnail'),
### **Fase 4: Migrazione Database e Conversioni**
#### 4.1 Migrazione Dati Esistenti
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();
```

```

### **Fase 4: Migrazione Database e Conversioni**
#### 4.1 Migrazione Dati Esistenti
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();
    foreach($patients as $patient) {
        if($patient->health_card && Storage::exists($patient->health_card)) {
            $patient->addMediaFromUrl(Storage::url($patient->health_card))
                ->toMediaCollection('tessere_sanitarie');
        }
    }
}
```

#### 4.2 Rimozione Campi Database Obsoleti

```php
#### 4.2 Rimozione Campi Database Obsoleti
#### 4.2 Rimozione Campi Database Obsoleti
#### 4.2 Rimozione Campi Database Obsoleti
// Dopo migrazione completa - rimuovere colonne file paths
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn([
        'health_card',
        'identity_document',
        'isee_certificate',
        'pregnancy_certificate',
        'certifications'
    ]);
});
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections
    // Documenti paziente
        ->singleFile()
        ->useDisk('private');
    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
public function registerMediaConversions(Media $media = null): void
```

---

## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
    // Documenti paziente
        ->singleFile()
        ->useDisk('private');
    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
public function registerMediaConversions(Media $media = null): void
    $this->addMediaConversion('thumbnail')
        ->width(300)
        ->height(300)
        ->sharpen(10)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');
    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
### **Accessors per Backward Compatibility**
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
### **Accessors per Backward Compatibility**
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione
/**
 * Accessor per compatibilità con codice esistente.
 * Restituisce URL del primo media nella collection health_card.
 */
public function getHealthCardAttribute(): ?string
    return $this->getFirstMediaUrl('tessere_sanitarie');
 * Accessor per array di certificazioni (dottori).
public function getCertificationsAttribute(): array
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
### **View Components Integration**
{
{
    return $this->getFirstMediaUrl('tessere_sanitarie');
 * Accessor per array di certificazioni (dottori).
public function getCertificationsAttribute(): array
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
### **View Components Integration**
```blade
{{-- resources/views/components/patient-documents.blade.php --}}
<div class="grid grid-cols-2 gap-4">
    @if($patient->hasMedia('tessere_sanitarie'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <img src="{{ $patient->getFirstMediaUrl('tessere_sanitarie', 'thumbnail') }}"
                 alt="Tessera Sanitaria"
                 class="w-full h-32 object-cover rounded">
            <a href="{{ $patient->getFirstMediaUrl('tessere_sanitarie') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
                {{ __('<nome progetto>::common.view_document') }}
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif
    @if($patient->hasMedia('certificazioni_isee'))
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <div class="bg-red-100 h-32 flex items-center justify-center rounded">
                <i class="fas fa-file-pdf text-red-600 text-3xl"></i>
            </div>
            <a href="{{ $patient->getFirstMediaUrl('certificazioni_isee') }}"
               target="_blank"
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
               class="text-blue-600 text-sm">
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
               class="text-blue-600 text-sm">
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
### **Tecnici**
- ✅ **Conversioni Automatiche**: Thumbnail, preview, optimized images
- ✅ **Storage Flessibile**: Multiple disks, cloud storage ready
- ✅ **Meta Data**: Tracking automatico di size, type, nome originale
- ✅ **Security**: Private/public disk management integrato
- ✅ **Performance**: Lazy loading, CDN ready, caching automatico

### **Business Logic**
- ✅ **Audit Trail**: Chi ha caricato cosa e quando
- ✅ **Versioning**: Storia completa delle modifiche documenti
- ✅ **Compliance**: GDPR ready con deletion policies
- ✅ **Multi-tenant**: Isolamento automatico per studio

### **Developer Experience**
- ✅ **Type Safety**: Interface HasMedia garantisce contratti
- ✅ **IDE Support**: Autocompletamento metodi media
- ✅ **Testing**: Mock integrato per unit tests
- ✅ **Documentation**: Spatie docs comprehensive

### **User Experience**
- ✅ **Drag & Drop**: Upload intuitivo
- ✅ **Preview**: Anteprima immediata documenti
- ✅ **Progress**: Indicatori di upload avanzati
- ✅ **Error Handling**: Gestione errori professionale

---

## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**

---

## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**
## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**
// Auto-deletion per privacy compliance
$this->addMediaCollection('documenti_temporanei')
    ->acceptsMimeTypes(['application/pdf'])
    ->useDisk('temp')
    ->deleteIfFileExists(true);
// Retention policies
public function scopeExpiredDocuments($query)
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
### **Access Control**
// Policy-based access
public function downloadDocument(Media $media): Response
    $this->authorize('download', $media);

// Retention policies
public function scopeExpiredDocuments($query)
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
### **Access Control**
// Policy-based access
public function downloadDocument(Media $media): Response
    $this->authorize('download', $media);
    if($media->collection_name === 'tessere_sanitarie') {
        // Log accesso a documento sensibile
        activity()
            ->performedOn($media)
            ->log('downloaded_health_card');
    }

    return response()->download($media->getPath());
## 📋 Checklist Migrazione
    }

    return response()->download($media->getPath());
## 📋 Checklist Migrazione
    return response()->download($media->getPath());
## 📋 Checklist Migrazione
### **Pre-Migrazione**
- [ ] Backup completo database e files
- [ ] Analisi spazio disco necessario (conversioni)
- [ ] Test environment setup
- [ ] Performance baseline measurement

### **Durante Migrazione**
- [ ] Implementazione per feature (non tutto insieme)
- [ ] Test regression dopo ogni batch
- [ ] Monitoring storage usage
- [ ] User communication su downtime

### **Post-Migrazione**
- [ ] Cleanup file obsoleti
- [ ] Performance comparison
- [ ] User training su nuove features
- [ ] Documentation update completa

---

## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**

---

## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**
## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/project_docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [Modulo Generico Models Architecture](../<nome modulo>/docs/models-architecture.md)
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)
### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)
## 📝 Note di Implementazione

---

## 🔗 Collegamenti e Riferimenti

### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)
## 📝 Note di Implementazione
### **Ordine di Priorità**
1. **CRITICO**: PatientResource (documenti sensibili)
2. **ALTO**: DoctorResource (certificazioni professionali)
3. **MEDIO**: UI Blocks (contenuti pubblici)
4. **BASSO**: Appearance pages (configurazioni admin)

### **Rollback Strategy**
- Mantenere FileUpload come fallback per 30 giorni
- Feature flags per switch graduale
- Monitoring errori upload dettagliato
- Rollback automatico su threshold errori

### **Performance Considerations**
- Conversions su queue per files grandi
- CDN configuration per immagini pubbliche
- Database indexing su media collections
- Cleanup automatico temporary uploads
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*

---

*Versione: 1.0*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione

### **Filosofia & Spiritualità**
- **Evoluzione Paradigmatica**: Passaggio da gestione **atomistica** (FileUpload singoli) a gestione **sistemica** (Media Library ecosystem)
- **Humilitas Technologica**: Riconoscere la superiorità di soluzioni specializzate mature
- **Zen del Non-Agire**: Wu wei - non combattere contro l'ecosistema, fluire con esso

### **Economia & Sostenibilità**
- **ROI Esponenziale**: Riduzione drammatica dei costi di manutenzione
- **Debito Tecnico**: Eliminazione di custom implementations fragili
- **Economia Circolare**: Riuso di componenti testati e ottimizzati
- **Efficienza Energetica**: Codice più performante = minor consumo server

### **Biologia & Chimica del Codice**
- **DNA Superiore**: Architettura genetica più robusta con conversioni automatiche
- **Sistema Immunitario**: Resistenza naturale a bug comuni di file handling
- **Metabolismo**: Processamento più efficiente di upload, conversioni, storage
- **Reazioni Catalitiche**: Conversioni automatiche accelerano workflow

### **Politica & Governance**
- **Democrazia Tecnologica**: Seguire standard di comunità vs autorità interna
- **Transparency**: Comportamenti predicibili e documentati
- **Accountability**: Responsabilità verso utenti finali per soluzioni stabili

---

## 📊 Situazione Attuale (Analisi Completa)

### ✅ **Già Migrati a SpatieMediaLibraryFileUpload**
```php
// User Profile
SpatieMediaLibraryFileUpload::make('photo_profile')

// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')

// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie

// CMS Menu
SpatieMediaLibraryFileUpload::make('image')

// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```

### ❌ **Da Migrare (FileUpload Standard)**
```php
// PatientResource (4 documenti)
Forms\Components\FileUpload::make('health_card')
Forms\Components\FileUpload::make('identity_document')
Forms\Components\FileUpload::make('isee_certificate')
Forms\Components\FileUpload::make('pregnancy_certificate')

// DoctorResource
Forms\Components\FileUpload::make('certifications')

// UI Blocks Standard
FileUpload::make('image') // Image block
FileUpload::make('background') // Hero block
FileUpload::make('logo') // InfoBlock, LogoBlock

// Appearance Pages
FileUpload::make('logo') // Logo page
FileUpload::make('background') // Background, Footer, HeaderNav
FileUpload::make('logo_header') // Metatag
```

### 🏗️ **Architettura HasMedia Esistente**

**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!

```php
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
abstract class BaseModel extends Model implements HasMedia
{
    use InteractsWithMedia;
    // ... User, Patient, Doctor ereditano automaticamente!
}

// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
{
    use InteractsWithMedia;
    // ... Profili utente pronti!
}

// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
{
    use InteractsWithMedia;
    // ... Tenant multi-studio pronti!
}
```

---

## 🎯 Strategia di Migrazione

### **Fase 1: Documentazione e Preparazione**

#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:

```php
// Patient Documents Collections
'health_card' => 'tessere_sanitarie'
'identity_document' => 'documenti_identita'
'isee_certificate' => 'certificazioni_isee'
'pregnancy_certificate' => 'certificati_gravidanza'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'

// UI/Appearance Collections
'logos' => 'loghi_sistema'
'backgrounds' => 'sfondi_interfaccia'
'headers' => 'intestazioni'
```

#### 1.2 Configurazione Media Collections

```php
// In ogni modello che usa media
public function registerMediaCollections(): void
{
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();
}
```

### **Fase 2: Migrazione Componenti UI Base**

#### 2.1 Creazione Componenti Standardizzati

```php
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
{
    public static function make(string $name, string $collection): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection($collection)
            ->disk('local')
            ->preserveFilenames()
            ->openable()
            ->downloadable()
            ->previewable()
            ->maxSize(10240) // 10MB
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }

    public static function forHealthCard(): SpatieMediaLibraryFileUpload
    {
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    }

    public static function forCertifications(): SpatieMediaLibraryFileUpload
    {
        return static::make('certifications', 'certificazioni_professionali')
            ->multiple()
            ->enableReordering()
            ->maxFiles(10)
            ->acceptedFileTypes(['application/pdf']);
    }
}
```

#### 2.2 Helper per Immagini UI

```php
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
{
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('logo')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('100')
            ->maxSize(2048) // 2MB
            ->singleFile();
    }

    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('background')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
            ->singleFile();
    }
}
```

### **Fase 3: Implementazione Progressiva**

#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)

```php
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// PRIMA (FileUpload standard)
'health_card' => Forms\Components\FileUpload::make('health_card')
    ->disk('private')
    ->directory('patient-documents/health-cards')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
    ->maxSize(5120),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

#### 3.2 UI Blocks - Standardizzazione Architettura

```php
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo

// PRIMA
FileUpload::make('image'),

// DOPO
\Modules\UI\Filament\Components\SpatieImageUpload::make('image', 'content_images')
    ->imagePreviewHeight('250')
    ->conversion('thumbnail'),
```

### **Fase 4: Migrazione Database e Conversioni**

#### 4.1 Migrazione Dati Esistenti

```php
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
{
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();

    foreach($patients as $patient) {
        if($patient->health_card && Storage::exists($patient->health_card)) {
            $patient->addMediaFromUrl(Storage::url($patient->health_card))
                ->toMediaCollection('tessere_sanitarie');
        }
    }
}
```

#### 4.2 Rimozione Campi Database Obsoleti

```php
// Dopo migrazione completa - rimuovere colonne file paths
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn([
        'health_card',
        'identity_document',
        'isee_certificate',
        'pregnancy_certificate',
        'certifications'
    ]);
});
```

---

## 🔧 Implementazione Tecnica Dettagliata

### **Media Collections Configuration**

```php
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
    // Documenti paziente
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
        ->acceptsMimeTypes(['application/pdf'])
        ->useDisk('private');
}

public function registerMediaConversions(Media $media = null): void
{
    $this->addMediaConversion('thumbnail')
        ->width(300)
        ->height(300)
        ->sharpen(10)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');

    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');
}
```

### **Accessors per Backward Compatibility**

```php
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

/**
 * Accessor per compatibilità con codice esistente.
 * Restituisce URL del primo media nella collection health_card.
 */
public function getHealthCardAttribute(): ?string
{
    return $this->getFirstMediaUrl('tessere_sanitarie');
}

/**
 * Accessor per array di certificazioni (dottori).
 */
public function getCertificationsAttribute(): array
{
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
}
```

### **View Components Integration**

```blade
{{-- resources/views/components/patient-documents.blade.php --}}
<div class="grid grid-cols-2 gap-4">
    @if($patient->hasMedia('tessere_sanitarie'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <img src="{{ $patient->getFirstMediaUrl('tessere_sanitarie', 'thumbnail') }}"
                 alt="Tessera Sanitaria"
                 class="w-full h-32 object-cover rounded">
            <a href="{{ $patient->getFirstMediaUrl('tessere_sanitarie') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <div class="bg-red-100 h-32 flex items-center justify-center rounded">
                <i class="fas fa-file-pdf text-red-600 text-3xl"></i>
            </div>
            <a href="{{ $patient->getFirstMediaUrl('certificazioni_isee') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
</div>
```

---

## 🚀 Vantaggi della Migrazione

### **Tecnici**
- ✅ **Conversioni Automatiche**: Thumbnail, preview, optimized images
- ✅ **Storage Flessibile**: Multiple disks, cloud storage ready
- ✅ **Meta Data**: Tracking automatico di size, type, nome originale
- ✅ **Security**: Private/public disk management integrato
- ✅ **Performance**: Lazy loading, CDN ready, caching automatico

### **Business Logic**
- ✅ **Audit Trail**: Chi ha caricato cosa e quando
- ✅ **Versioning**: Storia completa delle modifiche documenti
- ✅ **Compliance**: GDPR ready con deletion policies
- ✅ **Multi-tenant**: Isolamento automatico per studio

### **Developer Experience**
- ✅ **Type Safety**: Interface HasMedia garantisce contratti
- ✅ **IDE Support**: Autocompletamento metodi media
- ✅ **Testing**: Mock integrato per unit tests
- ✅ **Documentation**: Spatie docs comprehensive

### **User Experience**
- ✅ **Drag & Drop**: Upload intuitivo
- ✅ **Preview**: Anteprima immediata documenti
- ✅ **Progress**: Indicatori di upload avanzati
- ✅ **Error Handling**: Gestione errori professionale

---

## 🛡️ Sicurezza e Privacy

### **GDPR Compliance**
```php
// Auto-deletion per privacy compliance
$this->addMediaCollection('documenti_temporanei')
    ->acceptsMimeTypes(['application/pdf'])
    ->useDisk('temp')
    ->deleteIfFileExists(true);

// Retention policies
public function scopeExpiredDocuments($query)
{
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
}
```

### **Access Control**
```php
// Policy-based access
public function downloadDocument(Media $media): Response
{
    $this->authorize('download', $media);

    if($media->collection_name === 'tessere_sanitarie') {
        // Log accesso a documento sensibile
        activity()
            ->performedOn($media)
            ->log('downloaded_health_card');
    }

    return response()->download($media->getPath());
}
```

---

## 📋 Checklist Migrazione

### **Pre-Migrazione**
- [ ] Backup completo database e files
- [ ] Analisi spazio disco necessario (conversioni)
- [ ] Test environment setup
- [ ] Performance baseline measurement

### **Durante Migrazione**
- [ ] Implementazione per feature (non tutto insieme)
- [ ] Test regression dopo ogni batch
- [ ] Monitoring storage usage
- [ ] User communication su downtime

### **Post-Migrazione**
- [ ] Cleanup file obsoleti
- [ ] Performance comparison
- [ ] User training su nuove features
- [ ] Documentation update completa

---

## 🔗 Collegamenti e Riferimenti

### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/project_docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [Modulo Generico Models Architecture](../<nome modulo>/docs/models-architecture.md)

### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)

---

## 📝 Note di Implementazione

### **Ordine di Priorità**
1. **CRITICO**: PatientResource (documenti sensibili)
2. **ALTO**: DoctorResource (certificazioni professionali)
3. **MEDIO**: UI Blocks (contenuti pubblici)
4. **BASSO**: Appearance pages (configurazioni admin)

### **Rollback Strategy**
- Mantenere FileUpload come fallback per 30 giorni
- Feature flags per switch graduale
- Monitoring errori upload dettagliato
- Rollback automatico su threshold errori

### **Performance Considerations**
- Conversions su queue per files grandi
- CDN configuration per immagini pubbliche
- Database indexing su media collections
- Cleanup automatico temporary uploads

---

*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*


<a id="spatie-media-library-migration-3dd4193799"></a>

## spatie media library migration

Fonte `spatie_media_library_migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "spatie media library migration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "spatie media library migration"
issues: []
discussions: []
status: draft
~~~

</details>

# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione

### **Filosofia & Spiritualità**
- **Evoluzione Paradigmatica**: Passaggio da gestione **atomistica** (FileUpload singoli) a gestione **sistemica** (Media Library ecosystem)
- **Humilitas Technologica**: Riconoscere la superiorità di soluzioni specializzate mature
- **Zen del Non-Agire**: Wu wei - non combattere contro l'ecosistema, fluire con esso

### **Economia & Sostenibilità**
- **ROI Esponenziale**: Riduzione drammatica dei costi di manutenzione
- **Debito Tecnico**: Eliminazione di custom implementations fragili
- **Economia Circolare**: Riuso di componenti testati e ottimizzati
- **Efficienza Energetica**: Codice più performante = minor consumo server

### **Biologia & Chimica del Codice**
- **DNA Superiore**: Architettura genetica più robusta con conversioni automatiche
- **Sistema Immunitario**: Resistenza naturale a bug comuni di file handling
- **Metabolismo**: Processamento più efficiente di upload, conversioni, storage
- **Reazioni Catalitiche**: Conversioni automatiche accelerano workflow

### **Politica & Governance**
- **Democrazia Tecnologica**: Seguire standard di comunità vs autorità interna
- **Transparency**: Comportamenti predicibili e documentati
- **Accountability**: Responsabilità verso utenti finali per soluzioni stabili

---
## 📊 Situazione Attuale (Analisi Completa)

### ✅ **Già Migrati a SpatieMediaLibraryFileUpload**
```php
// User Profile
SpatieMediaLibraryFileUpload::make('photo_profile')

// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')

// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie

// CMS Menu
SpatieMediaLibraryFileUpload::make('image')

// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```

### ❌ **Da Migrare (FileUpload Standard)**
```php
// PatientResource (4 documenti)
Forms\Components\FileUpload::make('health_card')
Forms\Components\FileUpload::make('identity_document')
Forms\Components\FileUpload::make('isee_certificate')
Forms\Components\FileUpload::make('pregnancy_certificate')

// DoctorResource
Forms\Components\FileUpload::make('certifications')

// UI Blocks Standard
FileUpload::make('image') // Image block
FileUpload::make('background') // Hero block
FileUpload::make('logo') // InfoBlock, LogoBlock

// Appearance Pages
FileUpload::make('logo') // Logo page
FileUpload::make('background') // Background, Footer, HeaderNav
FileUpload::make('logo_header') // Metatag
```

### 🏗️ **Architettura HasMedia Esistente**

**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!

```php
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
abstract class BaseModel extends Model implements HasMedia
{
    use InteractsWithMedia;
    // ... User, Patient, Doctor ereditano automaticamente!
}

// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
{
    use InteractsWithMedia;
    // ... Profili utente pronti!
}

// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
{
    use InteractsWithMedia;
    // ... Tenant multi-studio pronti!
}
```

---

## 🎯 Strategia di Migrazione

### **Fase 1: Documentazione e Preparazione**

#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:

```php
// Patient Documents Collections
'health_card' => 'tessere_sanitarie'
'identity_document' => 'documenti_identita'
'isee_certificate' => 'certificazioni_isee'
'pregnancy_certificate' => 'certificati_gravidanza'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'

// UI/Appearance Collections
'logos' => 'loghi_sistema'
'backgrounds' => 'sfondi_interfaccia'
'headers' => 'intestazioni'
```

#### 1.2 Configurazione Media Collections

```php
// In ogni modello che usa media
public function registerMediaCollections(): void
{
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();
}
```

### **Fase 2: Migrazione Componenti UI Base**

#### 2.1 Creazione Componenti Standardizzati

```php
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
{
    public static function make(string $name, string $collection): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection($collection)
            ->disk('local')
            ->preserveFilenames()
            ->openable()
            ->downloadable()
            ->previewable()
            ->maxSize(10240) // 10MB
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }

    public static function forHealthCard(): SpatieMediaLibraryFileUpload
    {
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    }

    public static function forCertifications(): SpatieMediaLibraryFileUpload
    {
        return static::make('certifications', 'certificazioni_professionali')
            ->multiple()
            ->enableReordering()
            ->maxFiles(10)
            ->acceptedFileTypes(['application/pdf']);
    }
}
```

#### 2.2 Helper per Immagini UI

```php
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
{
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('logo')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('100')
            ->maxSize(2048) // 2MB
            ->singleFile();
    }

    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('background')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
            ->singleFile();
    }
}
```

### **Fase 3: Implementazione Progressiva**

#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)

```php
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

// PRIMA (FileUpload standard)
'health_card' => Forms\Components\FileUpload::make('health_card')
    ->disk('private')
    ->directory('patient-documents/health-cards')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
    ->maxSize(5120),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

#### 3.2 UI Blocks - Standardizzazione Architettura

```php
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo

// PRIMA
FileUpload::make('image'),

// DOPO
\Modules\UI\Filament\Components\SpatieImageUpload::make('image', 'content_images')
    ->imagePreviewHeight('250')
    ->conversion('thumbnail'),
```

### **Fase 4: Migrazione Database e Conversioni**

#### 4.1 Migrazione Dati Esistenti

```php
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
{
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();

    foreach($patients as $patient) {
        if($patient->health_card && Storage::exists($patient->health_card)) {
            $patient->addMediaFromUrl(Storage::url($patient->health_card))
                ->toMediaCollection('tessere_sanitarie');
        }
    }
}
```

#### 4.2 Rimozione Campi Database Obsoleti

```php
// Dopo migrazione completa - rimuovere colonne file paths
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn([
        'health_card',
        'identity_document',
        'isee_certificate',
        'pregnancy_certificate',
        'certifications'
    ]);
});
```

---

## 🔧 Implementazione Tecnica Dettagliata

### **Media Collections Configuration**

```php
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
    // Documenti paziente
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
        ->acceptsMimeTypes(['application/pdf'])
        ->useDisk('private');
}

public function registerMediaConversions(Media $media = null): void
{
    $this->addMediaConversion('thumbnail')
        ->width(300)
        ->height(300)
        ->sharpen(10)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');

    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');
}
```

### **Accessors per Backward Compatibility**

```php
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

/**
 * Accessor per compatibilità con codice esistente.
 * Restituisce URL del primo media nella collection health_card.
 */
public function getHealthCardAttribute(): ?string
{
    return $this->getFirstMediaUrl('tessere_sanitarie');
}

/**
 * Accessor per array di certificazioni (dottori).
 */
public function getCertificationsAttribute(): array
{
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
}
```

### **View Components Integration**

```blade
{{-- resources/views/components/patient-documents.blade.php --}}
<div class="grid grid-cols-2 gap-4">
    @if($patient->hasMedia('tessere_sanitarie'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <img src="{{ $patient->getFirstMediaUrl('tessere_sanitarie', 'thumbnail') }}"
                 alt="Tessera Sanitaria"
                 class="w-full h-32 object-cover rounded">
            <a href="{{ $patient->getFirstMediaUrl('tessere_sanitarie') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <div class="bg-red-100 h-32 flex items-center justify-center rounded">
                <i class="fas fa-file-pdf text-red-600 text-3xl"></i>
            </div>
            <a href="{{ $patient->getFirstMediaUrl('certificazioni_isee') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
</div>
```

---

## 🚀 Vantaggi della Migrazione

### **Tecnici**
- ✅ **Conversioni Automatiche**: Thumbnail, preview, optimized images
- ✅ **Storage Flessibile**: Multiple disks, cloud storage ready
- ✅ **Meta Data**: Tracking automatico di size, type, nome originale
- ✅ **Security**: Private/public disk management integrato
- ✅ **Performance**: Lazy loading, CDN ready, caching automatico

### **Business Logic**
- ✅ **Audit Trail**: Chi ha caricato cosa e quando
- ✅ **Versioning**: Storia completa delle modifiche documenti
- ✅ **Compliance**: GDPR ready con deletion policies
- ✅ **Multi-tenant**: Isolamento automatico per studio

### **Developer Experience**
- ✅ **Type Safety**: Interface HasMedia garantisce contratti
- ✅ **IDE Support**: Autocompletamento metodi media
- ✅ **Testing**: Mock integrato per unit tests
- ✅ **Documentation**: Spatie docs comprehensive

### **User Experience**
- ✅ **Drag & Drop**: Upload intuitivo
- ✅ **Preview**: Anteprima immediata documenti
- ✅ **Progress**: Indicatori di upload avanzati
- ✅ **Error Handling**: Gestione errori professionale

---

## 🛡️ Sicurezza e Privacy

### **GDPR Compliance**
```php
// Auto-deletion per privacy compliance
$this->addMediaCollection('documenti_temporanei')
    ->acceptsMimeTypes(['application/pdf'])
    ->useDisk('temp')
    ->deleteIfFileExists(true);

// Retention policies
public function scopeExpiredDocuments($query)
{
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
}
```

### **Access Control**
```php
// Policy-based access
public function downloadDocument(Media $media): Response
{
    $this->authorize('download', $media);

    if($media->collection_name === 'tessere_sanitarie') {
        // Log accesso a documento sensibile
        activity()
            ->performedOn($media)
            ->log('downloaded_health_card');
    }

    return response()->download($media->getPath());
}
```

---

## 📋 Checklist Migrazione

### **Pre-Migrazione**
- [ ] Backup completo database e files
- [ ] Analisi spazio disco necessario (conversioni)
- [ ] Test environment setup
- [ ] Performance baseline measurement

### **Durante Migrazione**
- [ ] Implementazione per feature (non tutto insieme)
- [ ] Test regression dopo ogni batch
- [ ] Monitoring storage usage
- [ ] User communication su downtime

### **Post-Migrazione**
- [ ] Cleanup file obsoleti
- [ ] Performance comparison
- [ ] User training su nuove features
- [ ] Documentation update completa

---

## 🔗 Collegamenti e Riferimenti

### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)
- [Spatie Media Library Official Docs](https://spatie.be/project_docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [Modulo Generico Models Architecture](../<nome modulo>/docs/models-architecture.md)

### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)

---

## 📝 Note di Implementazione

### **Ordine di Priorità**
1. **CRITICO**: PatientResource (documenti sensibili)
2. **ALTO**: DoctorResource (certificazioni professionali)
3. **MEDIO**: UI Blocks (contenuti pubblici)
4. **BASSO**: Appearance pages (configurazioni admin)

### **Rollback Strategy**
- Mantenere FileUpload come fallback per 30 giorni
- Feature flags per switch graduale
- Monitoring errori upload dettagliato
- Rollback automatico su threshold errori

### **Performance Considerations**
- Conversions su queue per files grandi
- CDN configuration per immagini pubbliche
- Database indexing su media collections
- Cleanup automatico temporary uploads

---

*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 4.x*


<a id="transclass-rule-61a52e575b"></a>

## transclass rule

Fonte `transclass-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "transclass rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "transclass rule"
issues: []
discussions: []
status: draft
~~~

</details>

# REGOLA CRITICA: Usa SEMPRE transClass() negli Enum

## Data: [DATE]

## ✅ CORRETTO - Implementazione Enum con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value . '.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value . '.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value . '.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value . '.helper_text');
    }
}
```

## ❌ ERRORE - Non fare mai questo

```php
// ❌ ERRORE - Non usare mai match() per traduzioni
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}

// ❌ ERRORE - Non hardcodare valori
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

## Perché questa Regola è Critica

### 1. Centralizzazione Traduzioni
- Tutte le traduzioni sono nei file `lang/`
- Facile manutenzione e aggiornamento
- Sincronizzazione automatica tra lingue

### 2. Type Safety
- Il `transClass()` gestisce automaticamente le traduzioni
- Controllo automatico delle traduzioni mancanti
- Struttura coerente per tutti gli enum

### 3. Performance
- Cache delle traduzioni ottimizzata
- Nessun overhead di match() per ogni chiamata
- Codice più pulito e manutenibile

### 4. Estensibilità
- Facile aggiungere nuove proprietà
- Struttura scalabile per enum complessi
- Pattern riutilizzabile

## Struttura Traduzioni Obbligatoria

### File: `Modules/UI/lang/it/table-layout.php`
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
    ],
];
```

## Pattern Standard per Enum

### 1. Import TransTrait
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';
}
```

### 2. Metodi Standard
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value . '.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value . '.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value . '.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value . '.helper_text');
}
```

### 3. Struttura Traduzioni
```php
// File: Modules/ModuleName/lang/it/enum_name.php
return [
    'value1' => [
        'label' => 'Etichetta 1',
        'description' => 'Descrizione 1',
        'tooltip' => 'Tooltip 1',
        'helper_text' => 'Helper text 1',
        'color' => 'primary',
        'icon' => 'heroicon-o-icon1',
    ],
    'value2' => [
        'label' => 'Etichetta 2',
        'description' => 'Descrizione 2',
        'tooltip' => 'Tooltip 2',
        'helper_text' => 'Helper text 2',
        'color' => 'secondary',
        'icon' => 'heroicon-o-icon2',
    ],
];
```

## Checklist Pre-Implementazione

Prima di creare un nuovo Enum:

- [ ] Importare `TransTrait`
- [ ] Implementare tutti i metodi standard con `transClass()`
- [ ] Creare file traduzioni in `lang/it/`, `lang/en/`, `lang/de/`
- [ ] Struttura espansa completa per ogni valore
- [ ] Sincronizzazione IT/EN/DE
- [ ] Testare traduzioni in ambiente di sviluppo

## Esempi di Errori Comuni

### ❌ ERRORE - Match per traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}
```

### ❌ ERRORE - Valori hardcoded
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}
```

## Verifica Automatica

### PHPStan Rule (Ideale)
```php
// Regola PHPStan per rilevare match() in enum
// Implementare in phpstan.neon
rules:
    - rule: Never use match() for translations in enums
```

### Code Review Checklist
- [ ] TransTrait importato
- [ ] Tutti i metodi usano `transClass()`
- [ ] Nessun `match()` per traduzioni
- [ ] Traduzioni implementate in tutte le lingue
- [ ] Struttura espansa completa

## Penalità per Violazioni

### Livello 1 - Warning
- Commento nel code review
- Richiesta di correzione

### Livello 2 - Blocco
- Blocco del merge
- Correzione obbligatoria

### Livello 3 - Sanzione
- Documentazione della violazione
- Training obbligatorio

## Collegamenti

- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [TransTrait Documentation](../../xot/docs/trans_trait_usage.md)

## Memoria Permanente

**RICORDA SEMPRE**:
- SEMPRE `TransTrait` negli enum
- SEMPRE `transClass()` per traduzioni
- MAI `match()` per traduzioni
- SEMPRE struttura espansa nelle traduzioni
- SEMPRE sincronizzazione IT/EN/DE

# REGOLA CRITICA: Usa SEMPRE transClass() negli Enum

## Data: [DATE]

## ✅ CORRETTO - Implementazione Enum con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value . '.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value . '.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value . '.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value . '.helper_text');
    }
}
```

## ❌ ERRORE - Non fare mai questo

```php
// ❌ ERRORE - Non usare mai match() per traduzioni
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}

// ❌ ERRORE - Non hardcodare valori
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

## Perché questa Regola è Critica

### 1. Centralizzazione Traduzioni
- Tutte le traduzioni sono nei file `lang/`
- Facile manutenzione e aggiornamento
- Sincronizzazione automatica tra lingue

### 2. Type Safety
- Il `transClass()` gestisce automaticamente le traduzioni
- Controllo automatico delle traduzioni mancanti
- Struttura coerente per tutti gli enum

### 3. Performance
- Cache delle traduzioni ottimizzata
- Nessun overhead di match() per ogni chiamata
- Codice più pulito e manutenibile

### 4. Estensibilità
- Facile aggiungere nuove proprietà
- Struttura scalabile per enum complessi
- Pattern riutilizzabile

## Struttura Traduzioni Obbligatoria

### File: `Modules/UI/lang/it/table-layout.php`
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
    ],
];
```

## Pattern Standard per Enum

### 1. Import TransTrait
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';
}
```

### 2. Metodi Standard
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value . '.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value . '.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value . '.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value . '.helper_text');
}
```

### 3. Struttura Traduzioni
```php
// File: Modules/ModuleName/lang/it/enum_name.php
return [
    'value1' => [
        'label' => 'Etichetta 1',
        'description' => 'Descrizione 1',
        'tooltip' => 'Tooltip 1',
        'helper_text' => 'Helper text 1',
        'color' => 'primary',
        'icon' => 'heroicon-o-icon1',
    ],
    'value2' => [
        'label' => 'Etichetta 2',
        'description' => 'Descrizione 2',
        'tooltip' => 'Tooltip 2',
        'helper_text' => 'Helper text 2',
        'color' => 'secondary',
        'icon' => 'heroicon-o-icon2',
    ],
];
```

## Checklist Pre-Implementazione

Prima di creare un nuovo Enum:

- [ ] Importare `TransTrait`
- [ ] Implementare tutti i metodi standard con `transClass()`
- [ ] Creare file traduzioni in `lang/it/`, `lang/en/`, `lang/de/`
- [ ] Struttura espansa completa per ogni valore
- [ ] Sincronizzazione IT/EN/DE
- [ ] Testare traduzioni in ambiente di sviluppo

## Esempi di Errori Comuni

### ❌ ERRORE - Match per traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}
```

### ❌ ERRORE - Valori hardcoded
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}
```

## Verifica Automatica

### PHPStan Rule (Ideale)
```php
// Regola PHPStan per rilevare match() in enum
// Implementare in phpstan.neon
rules:
    - rule: Never use match() for translations in enums
```

### Code Review Checklist
- [ ] TransTrait importato
- [ ] Tutti i metodi usano `transClass()`
- [ ] Nessun `match()` per traduzioni
- [ ] Traduzioni implementate in tutte le lingue
- [ ] Struttura espansa completa

## Penalità per Violazioni

### Livello 1 - Warning
- Commento nel code review
- Richiesta di correzione

### Livello 2 - Blocco
- Blocco del merge
- Correzione obbligatoria

### Livello 3 - Sanzione
- Documentazione della violazione
- Training obbligatorio

## Collegamenti

- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [TransTrait Documentation](../../xot/docs/trans_trait_usage.md)

## Memoria Permanente

**RICORDA SEMPRE**:
- SEMPRE `TransTrait` negli enum
- SEMPRE `transClass()` per traduzioni
- MAI `match()` per traduzioni
- SEMPRE struttura espansa nelle traduzioni
- SEMPRE sincronizzazione IT/EN/DE


<a id="ui-services-support-to-actions-5d36d4e0f0"></a>

## UI Services and Support to Actions mapping

Fonte `wiki/concepts/ui-services-support-to-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Services and Support to Actions mapping"
type: concept
module: UI
tags: [ui, actions, adapters, queueable-action, migration]
created: 2026-07-13
updated: 2026-11-23
qmd: "UI module services support converted to actions adapters queueable action"
issues: []
discussions: []
related:
  - ../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
  - ../../Xot/docs/wiki/concepts/no-app-support-queueable-actions.md
~~~

</details>

# UI Services/Support → Actions/Adapters mapping

## Boy scout 2026-11-23

I cinque `app/Services/*.php` sono riapparsi da merge: ridotti a stub `@deprecated`
SUPERSEDED (no-delete senza auth). Zero caller, zero binding. Canonici invariati:
`Xot\Actions\File\AssetAction`, `Adapters/Map/Null*ServiceAdapter`.

## Riepilogo conversione

Logica migrata ad Actions/Adapters; i file `app/Services/` possono restare stub SUPERSEDED.

Revisione 2026-07-13 (reconciliation pass): gli stub `ComponentAction`, `ThemeAction` e
`UIAction` creati dalla prima migrazione sono stati **eliminati**, non mantenuti. Motivo:
i `Service` legacy corrispondenti (`ComponentService`, `ThemeService`) erano già classi
vuote senza alcun metodo, quindi non c'era logica da preservare; `UIService::asset()` era
un semplice passthrough verso `Modules\Xot\Actions\File\AssetAction::execute()` senza
alcun valore aggiunto e senza chiamanti in produzione. Mantenere questi wrapper avrebbe
violato sia YAGNI sia la regola "un solo `execute()` pubblico, nessun metodo statico
accessorio" (violata da `UIAction`, che aveva sia `asset()` statico sia un `execute(): void {}`
vuoto solo per conformarsi al trait).

Nota bene: `GetThemeAction`, `SetThemeAction`, `IsThemeAction`, `GetThemePathAction`
vivono nel modulo **Xot** (`Modules/Xot/app/Actions/Theme/`), non in UI. Non sono
correlati al vecchio `Modules\UI\Services\ThemeService` (che era già vuoto): sostituiscono
invece `Modules\Xot\Services\ThemeService` (archiviato). Nessuna duplicazione tra i due.

## Mapping

| Legacy path | Nuovo path | Tipo | Note |
|-------------|-----------|------|------|
| `Services/ComponentService.php` | *(eliminato)* | — | classe vuota, nessun caller, nessuna Action creata |
| `Services/ThemeService.php` | *(eliminato)* | — | classe vuota, nessun caller, nessuna Action creata |
| `Services/UIService.php` | *(eliminato)* | — | `asset()` era solo passthrough di `Xot\Actions\File\AssetAction`; nessun caller in produzione, chiamare direttamente `app(AssetAction::class)->execute($path)` se serve |
| `Services/Map/NullMapService.php` | `Adapters/Map/NullMapServiceAdapter.php` | Adapter | implementa `MapServiceContract` |
| `Services/Map/NullGeocodingService.php` | `Adapters/Map/NullGeocodingServiceAdapter.php` | Adapter | implementa `GeocodingServiceContract` |

## Chiamanti aggiornati

Nessun chiamante PHP in `Modules/*` o `Themes/*` da aggiornare: i Service non avevano
consumer in codice produzione, e i loro stub Action (rimossi in questa revisione)
non avevano a loro volta consumer.

## File eliminati

- `app/Services/` (directory intera, prima migrazione)
- `app/Support/` (non presente nel modulo UI)
- `app/Actions/ComponentAction.php`, `app/Actions/ThemeAction.php`, `app/Actions/UIAction.php`
  (stub introdotti dalla prima migrazione, eliminati in questa revisione perché privi di
  logica non duplicata altrove e privi di chiamanti)

## Controlli

- Nessun marker di conflitto git nei file toccati.
- Phpstan, Phpmd, Phpinsights e Pest eseguiti su `Modules/UI`.


<a id="ui-architecture-sources-04200ad502"></a>

## UI Architecture Sources

Fonte `wiki/sources/ui-architecture-sources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Architecture Sources"
module: "UI"
type: source
created: "2026-04-29T00:00:00Z"
updated: "2026-04-29T00:00:00Z"
related:
status: draft
tags: [docs, ui, wiki]
qmd: "ui architecture sources ui"
~~~

</details>

# UI Architecture Sources

> Source summary for the highest-signal UI documents.

## Source Cluster

- `README.md`
- `architecture-1.md`
- `product-strategy-documentation-themes.md`
- `architecture/structure.md`

## Main Signals

- UI is the central shared component and Filament customization layer.
- The module is expected to standardize developer experience and interface consistency.
- Product direction emphasizes accessibility, performance, and broad adoption across features.

## Main Risks

- raw docs contain visible merge residue and formatting damage
- raw file naming is heavily duplicated
- architecture and product material are mixed with local bugfix and archive notes

## Recommended Use

Start here before touching shared components, widgets, blocks, or theme-facing UI abstractions.

## References

- [[UI Operating Model]]
