---
title: "UI · Funzionalita parte a"
type: reference
qmd: "UI Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Getting Started](#getting-started-21db5afce9) · `getting_started.md`
- [icon state column business logic](#icon-state-column-business-logic-63d7e45d10) · `icon-state-column-business-logic.md`
- [Sistema Icone UI](#icon-system-96edeff2c4) · `icon-system.md`
- [icons](#icons-00996f9a4a) · `icons.md`
- [iconstatesplitcolumn implementation](#iconstatesplitcolumn-implementation-90e8ceff80) · `iconstatesplitcolumn-implementation.md`
- [iconstatesplitcolumn implementation](#iconstatesplitcolumn-implementation-bce9631b90) · `iconstatesplitcolumn_implementation.md`
- [IDColumn: colonna id e ancora della riga](#id-column-record-anchor-b814caa75b) · `id-column-record-anchor.md`
- [inline date picker](#inline-date-picker-ef74432ece) · `inline-date-picker.md`
- [InlineDatePicker Component](#inline-date-picker-e8f203bd9b) · `inline_date_picker.md`
- [Investigation UI Component System](#ui-investigation-0c602bdd16) · `investigation/ui-investigation.md`
- [italian language corrections](#italian-language-corrections-fb9b27f8d1) · `italian-language-corrections.md`
- [italian language corrections](#italian-language-corrections-4e15811aa8) · `italian_language_corrections.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [links](#links-53870392a0) · `links.md`
- [localization](#localization-737a3cc793) · `localization.md`
- [modularity optimizations](#modularity-optimizations-a2e9582f55) · `modularity-optimizations.md`
- [module analysis complete](#module-analysis-complete-2cc1702eeb) · `module-analysis-complete.md`
- [module ui](#module-ui-b6bde9919a) · `module-ui.md`
- [naming conventions](#naming-conventions-1ba644c058) · `naming-conventions.md`

<a id="getting-started-21db5afce9"></a>

## Getting Started

Fonte `getting_started.md`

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
* [getting-started.md](../../../Gdpr/docs/getting-started.md)
* [getting-started.md](../../../Xot/docs/getting-started.md)
* [getting-started.md](../../../UI/docs/getting-started.md)
* [getting-started.md](../../../Tenant/docs/it/getting-started.md)
* [getting-started.md](../../../Cms/docs/getting-started.md)
* [getting-started.md](../../../Gdpr/project_docs/getting-started.md)
* [getting-started.md](../../../Xot/project_docs/getting-started.md)
* [getting-started.md](../../../UI/project_docs/getting-started.md)
* [getting-started.md](../../../Tenant/project_docs/it/getting-started.md)
* [getting-started.md](../../../Cms/project_docs/getting-started.md)


### Versione Incoming


---


<a id="icon-state-column-business-logic-63d7e45d10"></a>

## icon state column business logic

Fonte `icon-state-column-business-logic.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "icon state column business logic"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "icon state column business logic"
issues: []
discussions: []
status: draft
~~~

</details>

# IconStateColumn business logic

 ## Obiettivo

 Garantire che la colonna `IconStateColumn`:

 - usi callback sicuri per icona/colore
 - configuri l'azione di cambio stato durante `setUp()`
 - usi traduzioni (niente stringhe hardcoded e niente `->label()`/`->tooltip()` manuali)

 ## Comportamento

 - **Render**: icon + color provengono dallo state object (`StateContract`).
 - **Cambio stato**: azione `change-state` con `form()` (schema Filament Forms) e transizione tramite Spatie Model States.
 - **Opzioni transizione**:
   - se lo stato è nullo, usa stati di default (se supportati dal record)
   - se lo stato esiste, propone solo stati transitionable (con fallback)
 - **Messaggio**: può essere richiesto in base alla classe dello stato di destinazione.
 - **Notifica**: usa `Notification::make()` con label tradotta `pub_theme::*_states.*.label`.

 ## Riferimenti

 - codice: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
 - regola: [never-use-label-rule.md](raccolta-funzionalita-parte-b.md#never-use-label-rule-c0570936bc)

**Business Logic:**
- Esegue la transizione utilizzando Spatie Model States
- Include messaggio opzionale nella transizione
- Notifica l'utente del successo dell'operazione
- Gestione errori implicita tramite Spatie

## Architettura e Pattern

### Design Patterns Utilizzati
1. **State Pattern**: Gestione degli stati tramite Spatie Model States
2. **Strategy Pattern**: Diversi comportamenti per diversi tipi di stato
3. **Observer Pattern**: Notifiche automatiche sui cambiamenti di stato
4. **Template Method**: Struttura fissa con variazioni per tipo di modello

### Integrazione con Filament
- Estende `IconColumn` mantenendo compatibilità
- Utilizza il sistema di azioni di Filament
- Integra form validation nativo
- Supporta notifiche toast

## Casi d'Uso Tipici

### 1. **Gestione Stati Utenti**
- Attivo/Inattivo/Sospeso
- Approvazione registrazioni
- Processo di onboarding

### 2. **Workflow Documenti**
- Bozza → In Revisione → Approvato → Pubblicato
- Con messaggi di motivazione per rifiuti

### 3. **Stati Ordini E-commerce**
- Nuovo → Confermato → In Preparazione → Spedito → Consegnato
- Gestione cancellazioni e resi

### 4. **Moderazione Contenuti**
- In Attesa → Approvato → Rifiutato
- Messaggi obbligatori per moderazione

## Configurazione Required

### 1. **Modello con Spatie States**
```php
class User extends Model implements HasStatesContract
{
    use HasStates;

    protected $casts = [
        'state' => UserState::class,
    ];
}
```

### 2. **File di Traduzione**
```php
// lang/it/user_states.php
return [
    'active' => ['label' => 'Attivo'],
    'inactive' => ['label' => 'Inattivo'],
    // ...
];
```

### 3. **Uso nella Tabella**
```php
IconStateColumn::make('state')
    ->sortable();
```

## Vantaggi Business

1. **UX Migliorata**: Cambio stato diretto dalla tabella
2. **Controllo Flussi**: Solo transizioni valide mostrate
3. **Audit Trail**: Messaggi opzionali per storico
4. **Multilingue**: Supporto completo traduzioni
5. **Consistenza**: Pattern uniforme per tutti i modelli
6. **Sicurezza**: Validazione transizioni lato server

## Limitazioni

1. **Dipendenza Spatie**: Richiede Spatie Model States
2. **Convention over Configuration**: Pattern traduzioni fisso
3. **Single State**: Gestisce un solo campo stato per volta
4. **Performance**: Query aggiuntive per ogni riga

## Conclusioni

Questa implementazione fornisce una soluzione robusta e user-friendly per la gestione degli stati dei modelli in contesti amministrativi, con particolare attenzione all'esperienza utente e alla sicurezza delle transizioni.


<a id="icon-system-96edeff2c4"></a>

## Sistema Icone UI

Fonte `icon-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sistema Icone UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "sistema icone ui ui"
~~~

</details>

# 🎨 Sistema Icone UI

## Panoramica

Il modulo UI fornisce un sistema completo di icone SVG personalizzate integrate con Blade Icons e Filament. Tutte le icone sono registrate automaticamente e disponibili in tutta l'applicazione.

## 🚀 Caratteristiche

- **Registrazione Automatica**: Le icone SVG vengono registrate automaticamente
- **Prefisso Unificato**: Tutte le icone usano il prefisso `ui-`
- **Integrazione Filament**: Compatibile con tutti i componenti Filament
- **Blade Icons**: Utilizza il sistema Blade Icons di Laravel
- **Type Safety**: Supporto completo per PHPStan

## 📁 Struttura File

```
Modules/UI/resources/svg/
├── login.svg          # Icona login
├── archive-box.svg    # Icona archivio
├── article.svg        # Icona articolo
├── bathroom.svg       # Icona bagno
├── brain.svg          # Icona cervello
├── building-office.svg # Icona ufficio
├── categories.svg     # Icona categorie
├── chatgpt.svg        # Icona ChatGPT
├── clean.svg          # Icona pulizia
├── document-report.svg # Icona report
├── globe-alt.svg      # Icona globo
├── google.svg         # Icona Google
├── hello.svg          # Icona saluto
├── history.svg        # Icona cronologia
├── hourglass.svg      # Icona clessidra
├── light-bulb.svg     # Icona lampadina
├── loading.svg        # Icona caricamento
├── logo.svg           # Logo applicazione
├── marker-add.svg     # Icona aggiungi marker
├── marker-plus.svg    # Icona plus marker
├── pages.svg          # Icona pagine
├── pause.svg          # Icona pausa
├── play.svg           # Icona play
├── repair.svg         # Icona riparazione
├── shield-check.svg   # Icona scudo
├── sparkles.svg       # Icona scintille
├── status.svg         # Icona stato
├── superman.svg       # Icona superman
├── tags.svg           # Icona tag
├── telegram.svg       # Icona Telegram
├── trash.svg          # Icona cestino
├── ui-icon.svg        # Icona UI
├── widgets.svg        # Icona widget
├── wrench.svg         # Icona chiave inglese
├── cancel.svg         # Icona annulla
├── save.svg           # Icona salva
├── logout.svg         # Icona logout
├── showPassword.svg   # Icona mostra password
├── user-main.svg      # Icona utenti principali
├── user-team.svg      # Icona team utenti
└── user-user-tenant.svg # Icona tenant utenti
```

## 🔧 Configurazione

### Registrazione Automatica

Le icone vengono registrate automaticamente nel `UIServiceProvider`:

```php
public function registerBladeIcons(): void
{
    $this->callAfterResolving(BladeIconsFactory::class, function (BladeIconsFactory $factory) {
        $assetsPath = app(GetModulePathByGeneratorAction::class)->execute($this->name, 'assets');
        $svgPath = $assetsPath.'/../svg';
        $factory->add($this->nameLower, ['path' => $svgPath, 'prefix' => $this->nameLower]);
    });
}
```

### Prefisso Icone

- **Prefisso**: `ui`
- **Formato**: `ui-{nome-icona}`
- **Esempio**: `login.svg` → `ui-login`

## 📖 Utilizzo

### In Blade Templates

```blade
{{-- Utilizzo base --}}
@svg('ui-login')
@svg('ui-authenticate')

{{-- Con classi CSS --}}
@svg('ui-login', 'w-6 h-6 text-blue-500')
@svg('ui-authenticate', 'w-6 h-6 text-green-500')

{{-- Con attributi personalizzati --}}
@svg('ui-login', ['class' => 'w-6 h-6', 'id' => 'login-icon', 'data-tooltip' => 'Login'])
@svg('ui-authenticate', ['class' => 'w-6 h-6', 'id' => 'auth-icon', 'data-tooltip' => 'Authenticate'])
```

### Nei Componenti Filament

#### Form Components
```php
Forms\Components\TextInput::make('email')
    ->prefixIcon('ui-login')
    ->suffixIcon('ui-google')

Forms\Components\TextInput::make('verification_code')
    ->prefixIcon('ui-authenticate')
    ->label('Verification Code')

Forms\Components\Select::make('category')
    ->options($categories)
    ->prefixIcon('ui-categories')
```

#### Table Columns
```php
Tables\Columns\TextColumn::make('name')
    ->icon('ui-user')
    ->sortable()

Tables\Columns\IconColumn::make('status')
    ->icon('ui-status')
    ->boolean()
```

#### Actions
```php
Actions\Action::make('login')
    ->icon('ui-login')
    ->url('/login')

Actions\Action::make('authenticate')
    ->icon('ui-authenticate')
    ->url('/authenticate')

Actions\Action::make('delete')
    ->icon('ui-trash')
    ->color('danger')
    ->requiresConfirmation()
```

#### Menu Items
```php
MenuItem::make()
    ->label('Dashboard')
    ->icon('ui-dashboard')
    ->url('/dashboard')

MenuItem::make()
    ->label('Settings')
    ->icon('ui-settings')
    ->url('/settings')
```

### Nei Widget Filament

```php
class StatsWidget extends Widget
{
    protected static string $view = 'ui::widgets.stats';

    public function getViewData(): array
    {
        return [
            'icon' => 'ui-chart',
            'title' => 'Statistics',
            'value' => $this->getStats(),
        ];
    }
}
```

## 🎨 Personalizzazione

### Aggiungere Nuove Icone

1. **Crea il file SVG** in `Modules/UI/resources/svg/`
2. **Usa un nome descrittivo** (es. `user-profile.svg`)
3. **L'icona sarà disponibile** come `ui-user-profile`

### Esempio di Icona SVG

```svg
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
</svg>
```

### Best Practices per le Icone

1. **Dimensioni**: Usa `viewBox="0 0 24 24"` per consistenza
2. **Stile**: Usa `stroke="currentColor"` per ereditare il colore
3. **Classi**: Aggiungi `class="w-6 h-6"` per dimensioni base
4. **Nomi**: Usa nomi descrittivi e kebab-case
5. **Ottimizzazione**: Rimuovi attributi non necessari

## 🔍 Debugging

### Verificare Icone Registrate

```bash
# Lista tutte le icone registrate
php artisan tinker
>>> app('blade-icons')->getRegisteredSets()
```

### Testare Icone

```blade
{{-- Test icona in Blade --}}
@svg('ui-login')

{{-- Test con fallback --}}
@svg('ui-login', 'w-6 h-6', 'fallback-icon')
```

### Icone Disponibili

#### Icone Base
- `ui-create` - Icona per creare nuovi elementi
- `ui-edit` - Icona per modificare elementi
- `ui-delete` - Icona per eliminare elementi
- `ui-save` - Icona per salvare modifiche
- `ui-cancel` - Icona per annullare operazioni
- `ui-login` - Icona per il login
- `ui-authenticate` - Icona per l'autenticazione

#### Icone di Navigazione
- `ui-profile` - Icona per il profilo utente
- `ui-logout` - Icona per il logout
- `ui-register` - Icona per la registrazione

#### Icone di Tabella
- `ui-reorder` - Icona per riordinare elementi
- `ui-reorderRecords` - Icona per riordinare record
- `ui-openColumnManager` - Icona per aprire il gestore colonne
- `ui-applyTableColumnManager` - Icona per applicare modifiche colonne
- `ui-resetFilters` - Icona per resettare i filtri
- `ui-applyFilters` - Icona per applicare i filtri
- `ui-openFilters` - Icona per aprire i filtri

#### Icone di Esportazione
- `ui-exportPdf` - Icona per esportare PDF
- `ui-alert` - Icona per avvisi
- `ui-email` - Icona per email

#### Icone Geo
- `ui-geo-location` - Icona per posizioni geografiche
- `ui-geo-map` - Icona per mappe
- `ui-geo-place` - Icona per luoghi
- `ui-geo-menu` - Icona per menu geografici

#### Icone Sistema
- `ui-dashboard` - Icona per la dashboard
- `ui-settings` - Icona per le impostazioni
- `ui-associate` - Icona per associare elementi
- `ui-moveUp` - Icona per spostare in alto

## 📚 Esempi Avanzati

### Icone Condizionali

```blade
@svg($user->isActive ? 'ui-check' : 'ui-x', 'w-4 h-4')
```

### Icone Dinamiche

```php
$iconMap = [
    'admin' => 'ui-shield',
    'user' => 'ui-user',
    'guest' => 'ui-login',
];

$icon = $iconMap[$user->role] ?? 'ui-question';
```

### Icone con Stati

```blade
@svg('ui-status', [
    'class' => 'w-6 h-6',
    'data-status' => $status,
    'data-tooltip' => $statusText
])
```

## 🚀 Performance

### Caching

Le icone vengono cachate automaticamente da Blade Icons. Per forzare il refresh:

```bash
php artisan view:clear
php artisan config:clear
```

### Ottimizzazione

- Le icone SVG sono ottimizzate per il web
- Utilizzano il sistema di cache di Laravel
- Caricamento lazy quando possibile

## 🔗 Integrazione

### Con Altri Moduli

```php
// In altri moduli, usa le icone UI
@svg('ui-login')

// O in PHP
$icon = 'ui-login';
```

### Con Filament

Tutte le icone sono compatibili con Filament 4.x e versioni successive.

## 📝 Changelog

### v1.1.0 - 2025-01-27
- **🔧 Icone Aggiuntive**: Aggiunte icone mancanti (cancel, save, logout, showPassword, user-main, user-team, user-user-tenant)
- **🐛 Bug Fix**: Risolto errore "SvgNotFound" per icona "cancel"
- **📝 Traduzioni**: Aggiornati file di traduzione per utilizzare prefisso "ui-" corretto

### v1.0.0 - 2025-01-27
- **🎨 Sistema Icone**: Implementato sistema completo di icone SVG
- **🔧 Registrazione Automatica**: Icone registrate automaticamente
- **📚 Documentazione**: Documentazione completa del sistema
- **🎯 Integrazione Filament**: Compatibilità completa con Filament 4.x


<a id="icons-00996f9a4a"></a>

## icons

Fonte `icons.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "icons"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "icons"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Icone

## Utilizzo
Il modulo UI utilizza un sistema di icone standardizzato basato su:
- Heroicons per icone di sistema
- Font Awesome per icone aggiuntive
- Custom SVG per icone specifiche

## Implementazione
### Versione Dettagliata
1. **Heroicons**
   - Utilizzare i componenti Blade
   - Supporto per stili solid/outline
   - Dimensioni standard definite

2. **Font Awesome**
   - Classe CSS fa-*
   - Supporto per stili regular/solid/brands
   - Dimensioni configurabili

3. **Custom SVG**
   - Salvare in resources/icons/
   - Utilizzare il componente x-icon
   - Supporto per colori e dimensioni

### Versione Alternativa
(vedi marker git, integrare eventuali dettagli tecnici aggiuntivi dalle versioni branch)

## Action GetAllIconsAction
- Scopo: carica dinamicamente tutte le icone disponibili per un determinato contesto UI (es. form, table).
- Parametri:
  - `string $context`: contesto di utilizzo delle icone.
- Ritorna: `array<string, array<string, mixed>>` una mappa di set di icone che include prefisso, nome e lista di icone.
- Utilizzo: invocata da componenti Livewire o controller per popolare dropdown o palette di icone.

[Classe GetAllIconsAction](/laravel/Modules/UI/app/Actions/Icon/GetAllIconsAction.php)

## Best Practices
- Mantenere consistenza nell'uso delle icone
- Preferire Heroicons per UI di sistema
- Usare Font Awesome per icone social/brand
- Custom SVG solo per icone specifiche del progetto

## Decisione Architetturale
Questa documentazione integra entrambe le versioni emerse dal conflitto per fornire sia una panoramica rapida sia una guida dettagliata, facilitando la consultazione a diversi livelli di approfondimento.

## Backlink
- [Torna a docs/links.md](../../../../../docs/links.md)
- [Vedi anche: UI/docs/components.md](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Vedi anche: Xot/docs/README.md](../../xot/docs/readme.md)

## Esempi
```blade
<x-heroicon-o-user class="w-6 h-6" />
<i class="fa fa-user"></i>
<x-icon name="custom-logo" class="w-8 h-8" />
```

## Collegamenti
- [Componenti UI](laravel/modules/ui/docs/components.md)
- [Documentazione Filament](laravel/modules/ui/docs/filament/readme.md)
- [Convenzioni di Naming](laravel/modules/ui/docs/naming-conventions.md)


<a id="iconstatesplitcolumn-implementation-90e8ceff80"></a>

## iconstatesplitcolumn implementation

Fonte `iconstatesplitcolumn-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "iconstatesplitcolumn implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# IconStateSplitColumn Implementation

## Overview
The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.
## Key Features
# IconStateSplitColumn Implementation

## Overview
The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.
## Key Features
### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large screens**: 5 columns for enhanced layout
- **Extra large screens**: 6 columns for maximum utilization

### 🎨 **Enhanced UX/UI**
- **Hover Effects**: Smooth scale animation and color transitions
- **Visual Feedback**: Clear indication of interactive elements
- **Consistent Styling**: State-specific colors and icons throughout
- **Accessibility**: Full keyboard navigation and screen reader support

### 🔧 **Technical Features**
- **Error Handling**: Comprehensive error catching and user-friendly notifications
- **Modal Integration**: Enhanced modal dialogs with state-specific styling
- **Performance**: Optimized rendering and efficient state calculations
- **Clean Code**: Proper PHPDoc, consistent formatting, and maintainable structure
## Implementation
### Basic Usage
```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

## Implementation
### Basic Usage
```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;

use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;

// In your Filament resource table configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),
```

### Advanced Configuration
// Custom configuration

### Advanced Configuration
// Custom configuration
### Advanced Configuration
// Custom configuration
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni Stato')
    ->extraAttributes([
        'class' => 'custom-state-grid gap-2 p-2',
    ]),
```

## Architecture
### Class Structure
```

## Architecture
### Class Structure
## Architecture
### Class Structure
class IconStateSplitColumn extends Column
{
    protected string $view = 'ui::filament.tables.columns.icon-state-split';
    protected string $stateClass = '';
    protected string $modelClass = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Stati');
    }
    public function stateClass(string $stateClass, string $modelClass): static
        // Configure states and model
    public function getRecordStates(): array
        // Return array of available states
    public function canTransitionTo($recordId, $stateClass): bool
        // Check if transition is possible
}
### State Integration
The component integrates with Spatie's Laravel State package:

    public function stateClass(string $stateClass, string $modelClass): static
        // Configure states and model
    public function getRecordStates(): array
        // Return array of available states
    public function canTransitionTo($recordId, $stateClass): bool
        // Check if transition is possible
}
### State Integration
The component integrates with Spatie's Laravel State package:
1. **State Mapping**: Uses `getStateMapping()` to retrieve available states
2. **State Validation**: Checks current state for transition possibilities
3. **Error Handling**: Comprehensive error catching with logging
4. **Performance**: Efficient state calculations with proper caching

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design
## Visual Design
### Grid Layout
- **Responsive Breakpoints**: Automatically adjusts column count based on screen size
- **Gap Management**: Consistent spacing between icons (gap-1)
- **Padding**: Minimal padding (p-1) for compact appearance

### Icon Design
- **Size**: 32px (2rem) for optimal touch targets
- **Shape**: Circular buttons with rounded-full class
- **Colors**: State-specific colors with hover effects
- **Transitions**: Smooth scale and color transitions

### Interactive Elements
- **Hover Effects**: Scale up to 110% on hover
- **Focus States**: Ring focus indicators for accessibility
- **Tooltips**: Enhanced tooltips with arrow indicators
- **Disabled States**: Reduced opacity for unavailable actions

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure
## Template Structure
### Blade Template Features
- **Responsive Grid**: CSS Grid with responsive breakpoints
- **State Validation**: Checks for record existence and state transitions
- **Icon Rendering**: Uses Filament's icon component
- **Action Integration**: Wire:click for modal dispatching
- **Accessibility**: Proper ARIA labels and keyboard navigation

### CSS Classes
```css
.state-icon-button {
    min-width: 2rem;
    min-height: 2rem;
    transition: all 0.2s ease;
}

.state-icon-button:hover {
    transform: scale(1.1);
## Best Practices
}

.state-icon-button:hover {
    transform: scale(1.1);
## Best Practices
.state-icon-button:hover {
    transform: scale(1.1);
## Best Practices
### DRY (Don't Repeat Yourself)
- **Reusable State Logic**: Centralized state transition validation
- **Consistent Styling**: Shared CSS classes and design patterns
- **Template Reuse**: Single template handles all state types

### KISS (Keep It Simple, Stupid)
- **Simple API**: Single method `stateClass()` for configuration
- **Clear Logic**: Straightforward state validation and rendering
- **Minimal Dependencies**: Only depends on Filament core components

### UI/UX Focus
- **Touch-Friendly**: 32px minimum touch targets
- **Visual Feedback**: Clear hover and focus states
- **Progressive Enhancement**: Works without JavaScript
- **Accessibility**: Full keyboard and screen reader support

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling
## Error Handling
### Graceful Degradation
- **Missing States**: Handles empty state mappings gracefully
- **Invalid Records**: Validates record existence before processing
- **State Errors**: Catches and displays user-friendly error messages

### User Feedback
- **Success Notifications**: Confirms successful state transitions
- **Error Notifications**: Displays detailed error information
- **Loading States**: Visual feedback during transitions

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations
## Performance Considerations
### Efficient Rendering
- **Lazy Loading**: Only renders visible state transitions
- **Caching**: State mappings are cached appropriately
- **Minimal DOM**: Compact HTML structure
### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks
## Accessibility Features

### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks
## Accessibility Features
### Keyboard Navigation
- **Tab Order**: Logical tab sequence through state buttons
- **Focus Indicators**: Clear visual focus indicators
- **Keyboard Actions**: Enter/Space key support for activation

### Screen Reader Support
- **ARIA Labels**: Proper labeling for screen readers
- **Role Attributes**: Correct semantic roles
- **State Announcements**: Dynamic state change announcements

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization
## Mobile Optimization
### Touch Interface
- **Touch Targets**: 32px minimum for reliable touch interaction
- **Gesture Support**: Swipe and tap gesture recognition
- **Viewport Adaptation**: Responsive design for all screen sizes

### Performance
- **Reduced Animations**: Optimized animations for mobile devices
- **Efficient Rendering**: Minimal reflows and repaints
- **Battery Optimization**: Efficient event handling
## Integration Examples
### Appointment Management
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->label('Azioni'),
### Patient Records

## Integration Examples
### Appointment Management
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->label('Azioni'),
### Patient Records
// In PatientResource
'status_actions' => IconStateSplitColumn::make()
    ->stateClass(PatientState::class, Patient::class)
    ->label('Stato Paziente'),
```

## Troubleshooting
### Common Issues
```

## Troubleshooting
### Common Issues
## Troubleshooting
### Common Issues
1. **Icons Not Showing**
   - Check state class configuration
   - Verify state mapping exists
   - Ensure proper error handling

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
   - Ensure proper error handling

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
3. **Styling Issues**
   - Check CSS class conflicts
   - Verify responsive breakpoints
   - Test on different screen sizes

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips
### Debug Tips
1. **Enable Debug Mode**: Check browser console for errors
2. **State Inspection**: Verify state instances are created correctly
3. **Modal Testing**: Test modal forms independently
4. **Accessibility Testing**: Use screen reader and keyboard navigation

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)
## Recent Fixes (June 2025)
### Critical Bug Fixes
1. **State Initialization Error**: Fixed issue with `$field` property not being initialized
   - **Problem**: Creating State instance with model class instead of model instance
   - **Solution**: Use current state from record instead of creating new instance
   - **Impact**: Prevents "Typed property must not be accessed before initialization" error

2. **Action Integration**: Fixed wire:click not working in table columns
   - **Problem**: wire:click doesn't work in Filament table columns
   - **Solution**: Implemented custom JavaScript event system with Livewire integration
   - **Impact**: Enables proper action handling for state transitions

3. **Error Handling**: Added comprehensive error handling with logging
   - **Problem**: Unhandled exceptions causing application crashes
   - **Solution**: Try-catch blocks with proper error handling
   - **Impact**: Graceful degradation and better debugging

4. **Template Simplification**: Streamlined Blade template for better performance
   - **Problem**: Complex template logic causing rendering issues
   - **Solution**: Simplified template with proper error handling
   - **Impact**: Faster rendering and better reliability

### Action System Implementation
#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:

### Action System Implementation
#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:
### Action System Implementation
#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:
#### Solution Architecture
```javascript
// Custom event dispatch
onclick="window.dispatchEvent(new CustomEvent('state-transition', {
    detail: {
        recordId: {{ $record->id }},
        stateClass: '{{ $state['class']::class }}',
        action: 'prova'
    }
}))"
// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;
    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
});

// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;
    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
});
#### Key Features
1. **Custom Event System**: Uses JavaScript CustomEvent for action dispatching
2. **Livewire Integration**: Connects to parent Livewire component for server communication
3. **Error Handling**: Graceful fallback for missing Livewire context
4. **State Validation**: Checks transition possibility before showing actions

#### Usage Example
// In your Filament resource

#### Usage Example
// In your Filament resource
#### Usage Example
// In your Filament resource
// The component automatically handles:
// - State validation
// - Action dispatching
// - Error handling
// - UI feedback
```

```

```

```

```

```

### Code Quality Improvements
1. **DRY Principle**: Removed duplicate code and centralized logic
2. **KISS Principle**: Simplified API and reduced complexity
3. **Error Handling**: Added proper error handling without logging
4. **Type Safety**: Improved type checking and validation
5. **Action System**: Implemented proper action handling for table columns
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x

---

title: "iconstatesplitcolumn implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn implementation"
issues: []
discussions: []
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x

---

**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
---

**Compatibility**: Filament 3.x, Laravel 10.x
# IconStateSplitColumn Implementation

## Overview

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.

## Key Features

### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large screens**: 5 columns for enhanced layout
- **Extra large screens**: 6 columns for maximum utilization

### 🎨 **Enhanced UX/UI**
- **Hover Effects**: Smooth scale animation and color transitions
- **Visual Feedback**: Clear indication of interactive elements
- **Consistent Styling**: State-specific colors and icons throughout
- **Accessibility**: Full keyboard navigation and screen reader support

### 🔧 **Technical Features**
- **Error Handling**: Comprehensive error catching and user-friendly notifications
- **Modal Integration**: Enhanced modal dialogs with state-specific styling
- **Performance**: Optimized rendering and efficient state calculations
- **Clean Code**: Proper PHPDoc, consistent formatting, and maintainable structure

## Implementation

### Basic Usage

```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

// In your Filament resource table configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),
```

### Advanced Configuration

```php
// Custom configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni Stato')
    ->extraAttributes([
        'class' => 'custom-state-grid gap-2 p-2',
    ]),
```

## Architecture

### Class Structure

```php
class IconStateSplitColumn extends Column
{
    protected string $view = 'ui::filament.tables.columns.icon-state-split';
    protected string $stateClass = '';
    protected string $modelClass = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Stati');
    }

    public function stateClass(string $stateClass, string $modelClass): static
    {
        // Configure states and model
    }

    public function getRecordStates(): array
    {
        // Return array of available states
    }

    public function canTransitionTo($recordId, $stateClass): bool
    {
        // Check if transition is possible
    }
}
```

### State Integration

The component integrates with Spatie's Laravel State package:

1. **State Mapping**: Uses `getStateMapping()` to retrieve available states
2. **State Validation**: Checks current state for transition possibilities
3. **Error Handling**: Comprehensive error catching with logging
4. **Performance**: Efficient state calculations with proper caching

## Visual Design

### Grid Layout
- **Responsive Breakpoints**: Automatically adjusts column count based on screen size
- **Gap Management**: Consistent spacing between icons (gap-1)
- **Padding**: Minimal padding (p-1) for compact appearance

### Icon Design
- **Size**: 32px (2rem) for optimal touch targets
- **Shape**: Circular buttons with rounded-full class
- **Colors**: State-specific colors with hover effects
- **Transitions**: Smooth scale and color transitions

### Interactive Elements
- **Hover Effects**: Scale up to 110% on hover
- **Focus States**: Ring focus indicators for accessibility
- **Tooltips**: Enhanced tooltips with arrow indicators
- **Disabled States**: Reduced opacity for unavailable actions

## Template Structure

### Blade Template Features
- **Responsive Grid**: CSS Grid with responsive breakpoints
- **State Validation**: Checks for record existence and state transitions
- **Icon Rendering**: Uses Filament's icon component
- **Action Integration**: Wire:click for modal dispatching
- **Accessibility**: Proper ARIA labels and keyboard navigation

### CSS Classes
```css
.state-icon-button {
    min-width: 2rem;
    min-height: 2rem;
    transition: all 0.2s ease;
}

.state-icon-button:hover {
    transform: scale(1.1);
}
```

## Best Practices

### DRY (Don't Repeat Yourself)
- **Reusable State Logic**: Centralized state transition validation
- **Consistent Styling**: Shared CSS classes and design patterns
- **Template Reuse**: Single template handles all state types

### KISS (Keep It Simple, Stupid)
- **Simple API**: Single method `stateClass()` for configuration
- **Clear Logic**: Straightforward state validation and rendering
- **Minimal Dependencies**: Only depends on Filament core components

### UI/UX Focus
- **Touch-Friendly**: 32px minimum touch targets
- **Visual Feedback**: Clear hover and focus states
- **Progressive Enhancement**: Works without JavaScript
- **Accessibility**: Full keyboard and screen reader support

## Error Handling

### Graceful Degradation
- **Missing States**: Handles empty state mappings gracefully
- **Invalid Records**: Validates record existence before processing
- **State Errors**: Catches and displays user-friendly error messages

### User Feedback
- **Success Notifications**: Confirms successful state transitions
- **Error Notifications**: Displays detailed error information
- **Loading States**: Visual feedback during transitions

## Performance Considerations

### Efficient Rendering
- **Lazy Loading**: Only renders visible state transitions
- **Caching**: State mappings are cached appropriately
- **Minimal DOM**: Compact HTML structure

### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks

## Accessibility Features

### Keyboard Navigation
- **Tab Order**: Logical tab sequence through state buttons
- **Focus Indicators**: Clear visual focus indicators
- **Keyboard Actions**: Enter/Space key support for activation

### Screen Reader Support
- **ARIA Labels**: Proper labeling for screen readers
- **Role Attributes**: Correct semantic roles
- **State Announcements**: Dynamic state change announcements

## Mobile Optimization

### Touch Interface
- **Touch Targets**: 32px minimum for reliable touch interaction
- **Gesture Support**: Swipe and tap gesture recognition
- **Viewport Adaptation**: Responsive design for all screen sizes

### Performance
- **Reduced Animations**: Optimized animations for mobile devices
- **Efficient Rendering**: Minimal reflows and repaints
- **Battery Optimization**: Efficient event handling

## Integration Examples

### Appointment Management
```php
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni'),
```

### Patient Records
```php
// In PatientResource
'status_actions' => IconStateSplitColumn::make()
    ->stateClass(PatientState::class, Patient::class)
    ->label('Stato Paziente'),
```

## Troubleshooting

### Common Issues

1. **Icons Not Showing**
   - Check state class configuration
   - Verify state mapping exists
   - Ensure proper error handling

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
   - Ensure proper error handling

3. **Styling Issues**
   - Check CSS class conflicts
   - Verify responsive breakpoints
   - Test on different screen sizes

### Debug Tips

1. **Enable Debug Mode**: Check browser console for errors
2. **State Inspection**: Verify state instances are created correctly
3. **Modal Testing**: Test modal forms independently
4. **Accessibility Testing**: Use screen reader and keyboard navigation

## Recent Fixes (June 2025)

### Critical Bug Fixes
1. **State Initialization Error**: Fixed issue with `$field` property not being initialized
   - **Problem**: Creating State instance with model class instead of model instance
   - **Solution**: Use current state from record instead of creating new instance
   - **Impact**: Prevents "Typed property must not be accessed before initialization" error

2. **Action Integration**: Fixed wire:click not working in table columns
   - **Problem**: wire:click doesn't work in Filament table columns
   - **Solution**: Implemented custom JavaScript event system with Livewire integration
   - **Impact**: Enables proper action handling for state transitions

3. **Error Handling**: Added comprehensive error handling with logging
   - **Problem**: Unhandled exceptions causing application crashes
   - **Solution**: Try-catch blocks with proper error handling
   - **Impact**: Graceful degradation and better debugging

4. **Template Simplification**: Streamlined Blade template for better performance
   - **Problem**: Complex template logic causing rendering issues
   - **Solution**: Simplified template with proper error handling
   - **Impact**: Faster rendering and better reliability

### Action System Implementation

#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:

#### Solution Architecture
```javascript
// Custom event dispatch
onclick="window.dispatchEvent(new CustomEvent('state-transition', {
    detail: {
        recordId: {{ $record->id }},
        stateClass: '{{ $state['class']::class }}',
        action: 'prova'
    }
}))"

// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;

    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
    }
});
```

#### Key Features
1. **Custom Event System**: Uses JavaScript CustomEvent for action dispatching
2. **Livewire Integration**: Connects to parent Livewire component for server communication
3. **Error Handling**: Graceful fallback for missing Livewire context
4. **State Validation**: Checks transition possibility before showing actions

#### Usage Example
```php
// In your Filament resource
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),

// The component automatically handles:
// - State validation
// - Action dispatching
// - Error handling
// - UI feedback
```

### Code Quality Improvements
1. **DRY Principle**: Removed duplicate code and centralized logic
2. **KISS Principle**: Simplified API and reduced complexity
3. **Error Handling**: Added proper error handling without logging
4. **Type Safety**: Improved type checking and validation
5. **Action System**: Implemented proper action handling for table columns

---


**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x


<a id="iconstatesplitcolumn-implementation-bce9631b90"></a>

## iconstatesplitcolumn implementation

Fonte `iconstatesplitcolumn_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "iconstatesplitcolumn implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "iconstatesplitcolumn implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# IconStateSplitColumn Implementation

## Overview

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.

## Key Features

### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large screens**: 5 columns for enhanced layout
- **Extra large screens**: 6 columns for maximum utilization

### 🎨 **Enhanced UX/UI**
- **Hover Effects**: Smooth scale animation and color transitions
- **Visual Feedback**: Clear indication of interactive elements
- **Consistent Styling**: State-specific colors and icons throughout
- **Accessibility**: Full keyboard navigation and screen reader support

### 🔧 **Technical Features**
- **Error Handling**: Comprehensive error catching and user-friendly notifications
- **Modal Integration**: Enhanced modal dialogs with state-specific styling
- **Performance**: Optimized rendering and efficient state calculations
- **Clean Code**: Proper PHPDoc, consistent formatting, and maintainable structure

## Implementation

### Basic Usage

```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

// In your Filament resource table configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),
```

### Advanced Configuration

```php
// Custom configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni Stato')
    ->extraAttributes([
        'class' => 'custom-state-grid gap-2 p-2',
    ]),
```

## Architecture

### Class Structure

```php
class IconStateSplitColumn extends Column
{
    protected string $view = 'ui::filament.tables.columns.icon-state-split';
    protected string $stateClass = '';
    protected string $modelClass = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Stati');
    }

    public function stateClass(string $stateClass, string $modelClass): static
    {
        // Configure states and model
    }

    public function getRecordStates(): array
    {
        // Return array of available states
    }

    public function canTransitionTo($recordId, $stateClass): bool
    {
        // Check if transition is possible
    }
}
```

### State Integration

The component integrates with Spatie's Laravel State package:

1. **State Mapping**: Uses `getStateMapping()` to retrieve available states
2. **State Validation**: Checks current state for transition possibilities
3. **Error Handling**: Comprehensive error catching with logging
4. **Performance**: Efficient state calculations with proper caching

## Visual Design

### Grid Layout
- **Responsive Breakpoints**: Automatically adjusts column count based on screen size
- **Gap Management**: Consistent spacing between icons (gap-1)
- **Padding**: Minimal padding (p-1) for compact appearance

### Icon Design
- **Size**: 32px (2rem) for optimal touch targets
- **Shape**: Circular buttons with rounded-full class
- **Colors**: State-specific colors with hover effects
- **Transitions**: Smooth scale and color transitions

### Interactive Elements
- **Hover Effects**: Scale up to 110% on hover
- **Focus States**: Ring focus indicators for accessibility
- **Tooltips**: Enhanced tooltips with arrow indicators
- **Disabled States**: Reduced opacity for unavailable actions

## Template Structure

### Blade Template Features
- **Responsive Grid**: CSS Grid with responsive breakpoints
- **State Validation**: Checks for record existence and state transitions
- **Icon Rendering**: Uses Filament's icon component
- **Action Integration**: Wire:click for modal dispatching
- **Accessibility**: Proper ARIA labels and keyboard navigation

### CSS Classes
```css
.state-icon-button {
    min-width: 2rem;
    min-height: 2rem;
    transition: all 0.2s ease;
}

.state-icon-button:hover {
    transform: scale(1.1);
}
```

## Best Practices

### DRY (Don't Repeat Yourself)
- **Reusable State Logic**: Centralized state transition validation
- **Consistent Styling**: Shared CSS classes and design patterns
- **Template Reuse**: Single template handles all state types

### KISS (Keep It Simple, Stupid)
- **Simple API**: Single method `stateClass()` for configuration
- **Clear Logic**: Straightforward state validation and rendering
- **Minimal Dependencies**: Only depends on Filament core components

### UI/UX Focus
- **Touch-Friendly**: 32px minimum touch targets
- **Visual Feedback**: Clear hover and focus states
- **Progressive Enhancement**: Works without JavaScript
- **Accessibility**: Full keyboard and screen reader support

## Error Handling

### Graceful Degradation
- **Missing States**: Handles empty state mappings gracefully
- **Invalid Records**: Validates record existence before processing
- **State Errors**: Catches and displays user-friendly error messages

### User Feedback
- **Success Notifications**: Confirms successful state transitions
- **Error Notifications**: Displays detailed error information
- **Loading States**: Visual feedback during transitions

## Performance Considerations

### Efficient Rendering
- **Lazy Loading**: Only renders visible state transitions
- **Caching**: State mappings are cached appropriately
- **Minimal DOM**: Compact HTML structure

### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks

## Accessibility Features

### Keyboard Navigation
- **Tab Order**: Logical tab sequence through state buttons
- **Focus Indicators**: Clear visual focus indicators
- **Keyboard Actions**: Enter/Space key support for activation

### Screen Reader Support
- **ARIA Labels**: Proper labeling for screen readers
- **Role Attributes**: Correct semantic roles
- **State Announcements**: Dynamic state change announcements

## Mobile Optimization

### Touch Interface
- **Touch Targets**: 32px minimum for reliable touch interaction
- **Gesture Support**: Swipe and tap gesture recognition
- **Viewport Adaptation**: Responsive design for all screen sizes

### Performance
- **Reduced Animations**: Optimized animations for mobile devices
- **Efficient Rendering**: Minimal reflows and repaints
- **Battery Optimization**: Efficient event handling

## Integration Examples

### Appointment Management
```php
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni'),
```

### Patient Records
```php
// In PatientResource
'status_actions' => IconStateSplitColumn::make()
    ->stateClass(PatientState::class, Patient::class)
    ->label('Stato Paziente'),
```

## Troubleshooting

### Common Issues

1. **Icons Not Showing**
   - Check state class configuration
   - Verify state mapping exists
   - Ensure proper error handling

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
   - Ensure proper error handling

3. **Styling Issues**
   - Check CSS class conflicts
   - Verify responsive breakpoints
   - Test on different screen sizes

### Debug Tips

1. **Enable Debug Mode**: Check browser console for errors
2. **State Inspection**: Verify state instances are created correctly
3. **Modal Testing**: Test modal forms independently
4. **Accessibility Testing**: Use screen reader and keyboard navigation

## Recent Fixes (June 2025)

### Critical Bug Fixes
1. **State Initialization Error**: Fixed issue with `$field` property not being initialized
   - **Problem**: Creating State instance with model class instead of model instance
   - **Solution**: Use current state from record instead of creating new instance
   - **Impact**: Prevents "Typed property must not be accessed before initialization" error

2. **Action Integration**: Fixed wire:click not working in table columns
   - **Problem**: wire:click doesn't work in Filament table columns
   - **Solution**: Implemented custom JavaScript event system with Livewire integration
   - **Impact**: Enables proper action handling for state transitions

3. **Error Handling**: Added comprehensive error handling with logging
   - **Problem**: Unhandled exceptions causing application crashes
   - **Solution**: Try-catch blocks with proper error handling
   - **Impact**: Graceful degradation and better debugging

4. **Template Simplification**: Streamlined Blade template for better performance
   - **Problem**: Complex template logic causing rendering issues
   - **Solution**: Simplified template with proper error handling
   - **Impact**: Faster rendering and better reliability

### Action System Implementation

#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:

#### Solution Architecture
```javascript
// Custom event dispatch
onclick="window.dispatchEvent(new CustomEvent('state-transition', {
    detail: {
        recordId: {{ $record->id }},
        stateClass: '{{ $state['class']::class }}',
        action: 'prova'
    }
}))"

// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;

    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
    }
});
```

#### Key Features
1. **Custom Event System**: Uses JavaScript CustomEvent for action dispatching
2. **Livewire Integration**: Connects to parent Livewire component for server communication
3. **Error Handling**: Graceful fallback for missing Livewire context
4. **State Validation**: Checks transition possibility before showing actions

#### Usage Example
```php
// In your Filament resource
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),

// The component automatically handles:
// - State validation
// - Action dispatching
// - Error handling
// - UI feedback
```

### Code Quality Improvements
1. **DRY Principle**: Removed duplicate code and centralized logic
2. **KISS Principle**: Simplified API and reduced complexity
3. **Error Handling**: Added proper error handling without logging
4. **Type Safety**: Improved type checking and validation
5. **Action System**: Implemented proper action handling for table columns

---

**Last Updated**: June 2025
**Version**: 2.1
**Compatibility**: Filament 4.x, Laravel 10.x


<a id="id-column-record-anchor-b814caa75b"></a>

## IDColumn: colonna id e ancora della riga

Fonte `id-column-record-anchor.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "IDColumn: colonna id e ancora della riga"
qmd: "ui id column record anchor self-link copyable mandatory getTableColumns"
type: note
tags: [documentation]
~~~

</details>

# IDColumn: colonna id e ancora della riga

SSoT decisione: [ADR 0002](../../adr/0002-idcolumn-mandatory-on-tables.md).
Sigma history: foglie = `getTableColumns()` + `withIdColumn()` (ADR Ptv
[0005](../../Ptv/docs/adr/0005-gettablecolumns-not-domain-prefix.md)) — mai
`getSigmaTableColumns`.

```php
'id' => IDColumn::make('id'),
```

Rendering: self-link `#record-{id}` + `copyable()` sull'id grezzo.


<a id="inline-date-picker-ef74432ece"></a>

## inline date picker

Fonte `inline-date-picker.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "inline date picker"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "inline date picker"
issues: []
discussions: []
status: draft
~~~

</details>

# InlineDatePicker Component

A customizable inline date picker component for Filament forms with month navigation and enabled/disabled date support.

## Features

- **Month Navigation**: Navigate between months with previous/next buttons
- **Enabled/Disabled Dates**: Specify which dates are selectable
- **Localization**: Built-in support for multiple languages
- **Keyboard Navigation**: Full keyboard accessibility
- **Customizable Styling**: Easily customize the appearance
- **Week Numbers**: Optional week number display
- **First Day of Week**: Configure which day starts the week

## Installation

This component is part of the UI module and is available out of the box.

## Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select Appointment Date')
    ->enabledDates(fn () => [
        now()->addDay()->format('Y-m-d'),
        now()->addDays(2)->format('Y-m-d'),
        now()->addDays(3)->format('Y-m-d'),
    ])
    ->default(now()->addDay()->format('Y-m-d'))
    ->required();
```

## Available Methods

### enabledDates(array|Closure $dates)

Specify which dates should be selectable. Other dates will be disabled.

```php
->enabledDates(['[DATE]', '[DATE]', '[DATE]'])

// Or using a closure
->enabledDates(fn () => \App\Models\Appointment::pluck('date')->toArray())
```

### highlightColor(string $color)

Set the highlight color for the selected date.

```php
->highlightColor('bg-blue-600')
```

### firstDayOfWeek(string $day)

Set the first day of the week. Can be 'sunday' or 'monday' (default).

```php
->firstDayOfWeek('sunday')
```

### showWeekNumbers(bool $show = true)

Show or hide week numbers.

```php
->showWeekNumbers()
```

## Styling

The component uses Tailwind CSS classes for styling. You can customize the appearance by overriding the following CSS classes in your application's stylesheet:

```css
/* Container */
.inline-date-picker {
    @apply bg-white rounded-lg shadow p-4 w-full max-w-md;
}

/* Navigation */
.inline-date-picker-nav {
    @apply flex items-center justify-between mb-4;
}

/* Navigation buttons */
.inline-date-picker-nav-button {
    @apply p-1 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
}

/* Month/Year display */
.inline-date-picker-month {
    @apply text-lg font-semibold text-gray-900;
}

/* Weekday headers */
.inline-date-picker-weekdays {
    @apply grid grid-cols-7 gap-1 text-xs text-center text-gray-500;
}

/* Calendar grid */
.inline-date-picker-grid {
    @apply grid grid-cols-7 gap-1 mt-1 text-sm;
}

/* Day button */
.inline-date-picker-day {
    @apply relative p-2 text-center rounded-full transition-colors;
}

/* Today indicator */
.inline-date-picker-today {
    @apply absolute bottom-0 left-1/2 w-1 h-1 transform -translate-x-1/2 rounded-full bg-blue-600;
}
```

## Localization

The component includes English and Italian translations out of the box. To add support for additional languages, create a new translation file in `resources/lang/{locale}/datepicker.php` following the same structure as the existing files.

## Events

The component emits the following Livewire events:

- `inline-date-picker-updated` - When the displayed month changes

## Accessibility

The component includes the following accessibility features:

- ARIA labels for all interactive elements
- Keyboard navigation
- High contrast mode support
- Screen reader announcements

## Examples

### Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->required();
```

### With Enabled Dates

```php
use Carbon\Carbon;
use Modules\UI\Filament\Components\InlineDatePicker;

$enabledDates = collect()
    ->range(1, 10)
    ->map(fn ($day) => Carbon::now()->addDays($day)->format('Y-m-d'))
    ->toArray();

InlineDatePicker::make('appointment_date')
    ->label('Select an available date')
    ->enabledDates($enabledDates)
    ->required();
```

### Custom Styling

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->highlightColor('bg-purple-600')
    ->firstDayOfWeek('sunday')
    ->showWeekNumbers();
```

## Testing

When writing tests for forms that use the InlineDatePicker, you can interact with it using Livewire test helpers:

```php
// Select a date
Livewire::test(YourForm::class)
    ->set('appointment_date', '[DATE]')
    ->assertSet('appointment_date', '[DATE]');

// Test validation
Livewire::test(YourForm::class)
    ->call('submit')
    ->assertHasErrors(['appointment_date' => 'required']);
```

## Troubleshooting

### Dates not being selected

Make sure the date format matches the expected format (Y-m-d). The component expects dates in 'YYYY-MM-DD' format.

### Navigation not working

Check that you're not overriding the component's JavaScript with custom code. The navigation is handled by Alpine.js and Livewire.

### Styling issues

If the component doesn't look right, make sure you have the required Tailwind CSS utilities included in your build. The component uses standard Tailwind classes for styling.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## ♻️ Manutenzione

- Rafforzata la tipizzazione delle settimane generate (`array<int, array<int, array<string, mixed>>>`).
- Annotazioni esplicite sui container `$weeks` e `$week` per coerenza PHPStan L10.
- Chiusure di dehydratazione rese statiche con gestione esplicita del parametro inutilizzato.
- Verifiche qualità: PHPStan L10 ✅, PHPMD ✅, PHPInsights ✅ (avvisi legacy su proprietà pubbliche già tracciati).
# InlineDatePicker Component

A customizable inline date picker component for Filament forms with month navigation and enabled/disabled date support.

## Features

- **Month Navigation**: Navigate between months with previous/next buttons
- **Enabled/Disabled Dates**: Specify which dates are selectable
- **Localization**: Built-in support for multiple languages
- **Keyboard Navigation**: Full keyboard accessibility
- **Customizable Styling**: Easily customize the appearance
- **Week Numbers**: Optional week number display
- **First Day of Week**: Configure which day starts the week

## Installation

This component is part of the UI module and is available out of the box.

## Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select Appointment Date')
    ->enabledDates(fn () => [
        now()->addDay()->format('Y-m-d'),
        now()->addDays(2)->format('Y-m-d'),
        now()->addDays(3)->format('Y-m-d'),
    ])
    ->default(now()->addDay()->format('Y-m-d'))
    ->required();
```

## Available Methods

### enabledDates(array|Closure $dates)

Specify which dates should be selectable. Other dates will be disabled.

```php
->enabledDates(['[DATE]', '[DATE]', '[DATE]'])

// Or using a closure
->enabledDates(fn () => \App\Models\Appointment::pluck('date')->toArray())
```

### highlightColor(string $color)

Set the highlight color for the selected date.

```php
->highlightColor('bg-blue-600')
```

### firstDayOfWeek(string $day)

Set the first day of the week. Can be 'sunday' or 'monday' (default).

```php
->firstDayOfWeek('sunday')
```

### showWeekNumbers(bool $show = true)

Show or hide week numbers.

```php
->showWeekNumbers()
```

## Styling

The component uses Tailwind CSS classes for styling. You can customize the appearance by overriding the following CSS classes in your application's stylesheet:

```css
/* Container */
.inline-date-picker {
    @apply bg-white rounded-lg shadow p-4 w-full max-w-md;
}

/* Navigation */
.inline-date-picker-nav {
    @apply flex items-center justify-between mb-4;
}

/* Navigation buttons */
.inline-date-picker-nav-button {
    @apply p-1 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
}

/* Month/Year display */
.inline-date-picker-month {
    @apply text-lg font-semibold text-gray-900;
}

/* Weekday headers */
.inline-date-picker-weekdays {
    @apply grid grid-cols-7 gap-1 text-xs text-center text-gray-500;
}

/* Calendar grid */
.inline-date-picker-grid {
    @apply grid grid-cols-7 gap-1 mt-1 text-sm;
}

/* Day button */
.inline-date-picker-day {
    @apply relative p-2 text-center rounded-full transition-colors;
}

/* Today indicator */
.inline-date-picker-today {
    @apply absolute bottom-0 left-1/2 w-1 h-1 transform -translate-x-1/2 rounded-full bg-blue-600;
}
```

## Localization

The component includes English and Italian translations out of the box. To add support for additional languages, create a new translation file in `resources/lang/{locale}/datepicker.php` following the same structure as the existing files.

## Events

The component emits the following Livewire events:

- `inline-date-picker-updated` - When the displayed month changes

## Accessibility

The component includes the following accessibility features:

- ARIA labels for all interactive elements
- Keyboard navigation
- High contrast mode support
- Screen reader announcements

## Examples

### Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->required();
```

### With Enabled Dates

```php
use Carbon\Carbon;
use Modules\UI\Filament\Components\InlineDatePicker;

$enabledDates = collect()
    ->range(1, 10)
    ->map(fn ($day) => Carbon::now()->addDays($day)->format('Y-m-d'))
    ->toArray();

InlineDatePicker::make('appointment_date')
    ->label('Select an available date')
    ->enabledDates($enabledDates)
    ->required();
```

### Custom Styling

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->highlightColor('bg-purple-600')
    ->firstDayOfWeek('sunday')
    ->showWeekNumbers();
```

## Testing

When writing tests for forms that use the InlineDatePicker, you can interact with it using Livewire test helpers:

```php
// Select a date
Livewire::test(YourForm::class)
    ->set('appointment_date', '[DATE]')
    ->assertSet('appointment_date', '[DATE]');

// Test validation
Livewire::test(YourForm::class)
    ->call('submit')
    ->assertHasErrors(['appointment_date' => 'required']);
```

## Troubleshooting

### Dates not being selected

Make sure the date format matches the expected format (Y-m-d). The component expects dates in 'YYYY-MM-DD' format.

### Navigation not working

Check that you're not overriding the component's JavaScript with custom code. The navigation is handled by Alpine.js and Livewire.

### Styling issues

If the component doesn't look right, make sure you have the required Tailwind CSS utilities included in your build. The component uses standard Tailwind classes for styling.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.


<a id="inline-date-picker-e8f203bd9b"></a>

## InlineDatePicker Component

Fonte `inline_date_picker.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "InlineDatePicker Component"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "inlinedatepicker component ui"
~~~

</details>

# InlineDatePicker Component

A customizable inline date picker component for Filament forms with month navigation and enabled/disabled date support.

## Features

- **Month Navigation**: Navigate between months with previous/next buttons
- **Enabled/Disabled Dates**: Specify which dates are selectable
- **Localization**: Built-in support for multiple languages
- **Keyboard Navigation**: Full keyboard accessibility
- **Customizable Styling**: Easily customize the appearance
- **Week Numbers**: Optional week number display
- **First Day of Week**: Configure which day starts the week

## Installation

This component is part of the UI module and is available out of the box.

## Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select Appointment Date')
    ->enabledDates(fn () => [
        now()->addDay()->format('Y-m-d'),
        now()->addDays(2)->format('Y-m-d'),
        now()->addDays(3)->format('Y-m-d'),
    ])
    ->default(now()->addDay()->format('Y-m-d'))
    ->required();
```

## Available Methods

### enabledDates(array|Closure $dates)

Specify which dates should be selectable. Other dates will be disabled.

```php
->enabledDates(['2023-06-15', '2023-06-20', '2023-06-25'])

// Or using a closure
->enabledDates(fn () => \App\Models\Appointment::pluck('date')->toArray())
```

### highlightColor(string $color)

Set the highlight color for the selected date.

```php
->highlightColor('bg-blue-600')
```

### firstDayOfWeek(string $day)

Set the first day of the week. Can be 'sunday' or 'monday' (default).

```php
->firstDayOfWeek('sunday')
```

### showWeekNumbers(bool $show = true)

Show or hide week numbers.

```php
->showWeekNumbers()
```

## Styling

The component uses Tailwind CSS classes for styling. You can customize the appearance by overriding the following CSS classes in your application's stylesheet:

```css
/* Container */
.inline-date-picker {
    @apply bg-white rounded-lg shadow p-4 w-full max-w-md;
}

/* Navigation */
.inline-date-picker-nav {
    @apply flex items-center justify-between mb-4;
}

/* Navigation buttons */
.inline-date-picker-nav-button {
    @apply p-1 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
}

/* Month/Year display */
.inline-date-picker-month {
    @apply text-lg font-semibold text-gray-900;
}

/* Weekday headers */
.inline-date-picker-weekdays {
    @apply grid grid-cols-7 gap-1 text-xs text-center text-gray-500;
}

/* Calendar grid */
.inline-date-picker-grid {
    @apply grid grid-cols-7 gap-1 mt-1 text-sm;
}

/* Day button */
.inline-date-picker-day {
    @apply relative p-2 text-center rounded-full transition-colors;
}

/* Today indicator */
.inline-date-picker-today {
    @apply absolute bottom-0 left-1/2 w-1 h-1 transform -translate-x-1/2 rounded-full bg-blue-600;
}
```

## Localization

The component includes English and Italian translations out of the box. To add support for additional languages, create a new translation file in `resources/lang/{locale}/datepicker.php` following the same structure as the existing files.

## Events

The component emits the following Livewire events:

- `inline-date-picker-updated` - When the displayed month changes

## Accessibility

The component includes the following accessibility features:

- ARIA labels for all interactive elements
- Keyboard navigation
- High contrast mode support
- Screen reader announcements

## Examples

### Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->required();
```

### With Enabled Dates

```php
use Carbon\Carbon;
use Modules\UI\Filament\Components\InlineDatePicker;

$enabledDates = collect()
    ->range(1, 10)
    ->map(fn ($day) => Carbon::now()->addDays($day)->format('Y-m-d'))
    ->toArray();

InlineDatePicker::make('appointment_date')
    ->label('Select an available date')
    ->enabledDates($enabledDates)
    ->required();
```

### Custom Styling

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->highlightColor('bg-purple-600')
    ->firstDayOfWeek('sunday')
    ->showWeekNumbers();
```

## Testing

When writing tests for forms that use the InlineDatePicker, you can interact with it using Livewire test helpers:

```php
// Select a date
Livewire::test(YourForm::class)
    ->set('appointment_date', '2023-06-15')
    ->assertSet('appointment_date', '2023-06-15');

// Test validation
Livewire::test(YourForm::class)
    ->call('submit')
    ->assertHasErrors(['appointment_date' => 'required']);
```

## Troubleshooting

### Dates not being selected

Make sure the date format matches the expected format (Y-m-d). The component expects dates in 'YYYY-MM-DD' format.

### Navigation not working

Check that you're not overriding the component's JavaScript with custom code. The navigation is handled by Alpine.js and Livewire.

### Styling issues

If the component doesn't look right, make sure you have the required Tailwind CSS utilities included in your build. The component uses standard Tailwind classes for styling.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.


<a id="ui-investigation-0c602bdd16"></a>

## Investigation UI Component System

Fonte `investigation/ui-investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation UI Component System"
links: {github_issue: "#XXX"}
updated: 2026-10-08
tags: [docs, ui, investigation]
qmd: "investigation: ui component system ui"
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): numeri e proposte superati: dice 33 stories (stories/ ne ha 7, bmad/stories 13) e propone di rimuovere il layer Services, che non esiste piu' (app/Services assente, spostato in Actions il 2026-10-08); nei test del modulo non c'e' alcun controllo APCA ne' di prefers-reduced-motion (solo `DarkModeToggleTest` ha un test sul contrasto in dark mode). Contenuto non riscritto, verificare prima di usarlo.

# Investigation: UI Component System

## Problem Statement
Il modulo UI ha 33 stories ma manca un'investigation che analizzi le feature mancanti e proponga miglioramenti architetturali.

## Current State
- Stories: 33 (phpstan cleanup, component refactoring, Filament integration)
- Architettura: Actions, Filament, Livewire, Components, Forms, Models, Providers, Rules, Services, Traits
- Decision-log: presente (threaded record)

## Feature Missing
1. **Design System Tokens** - Token mapping per tutti i componenti (colori, spacing, radius, elevation)
2. **Component Library** - Documentazione componenti riutilizzabili con API pubblica
3. **Accessibility Audit** - Verifica APCA contrast, stati focus-visible, prefers-reduced-motion
4. **Visual Regression** - Baseline screenshots per componenti critici

## Proposed Solution
- Mappare tutti i componenti esistenti ai token DESIGN.md
- Creare story per Design System (tokens + component API)
- Aggiungere ux_audit gate nei CI per ogni PR UI
- Rimuovere Services layer (spostare in Actions)

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold per tutti i componenti
- [ ] Tokens ONLY - nessun hardcoded hex fuori `:root`
- [ ] Stati interattivi completi (`focus-visible`, `:disabled`)
- [ ] Prefers-reduced-motion fallback per animazioni
- [ ] Zero slop tells (glassmorphism, gradient orbs, neon glow, default-card, 1px gray border)

## Next Steps
1. Completare decision-log con scelte su Design System
2. Creare story per Design System tokens + componenti
3. Eseguire ux_audit su CSS attuale
4. Refactor Services → Actions per compliance architetturale


<a id="italian-language-corrections-fb9b27f8d1"></a>

## italian language corrections

Fonte `italian-language-corrections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "italian language corrections"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "italian language corrections"
issues: []
discussions: []
status: draft
~~~

</details>

# Correzioni Lingua Italiana - Opening Hours

## Problema Identificato

Le traduzioni italiane nel file `opening_hours.php` contenevano errori grammaticali e espressioni poco naturali che compromettevano la qualità dell'interfaccia utente.

## Correzioni Applicate

### 1. **Terminologia "Mattina" → "Mattino"**

#### ❌ Prima (Scorretto)
```php
'morning' => 'Mattina',
'headers' => ['morning' => 'Mattina'],
'periods' => ['morning' => 'Mattina'],
'labels' => ['morning' => 'Mattina'],
```

#### ✅ Dopo (Corretto)
```php
'morning' => 'Mattino',
'headers' => ['morning' => 'Mattino'],
'periods' => ['morning' => 'Mattino'],
'labels' => ['morning' => 'Mattino'],
```

**Motivazione**: In italiano corretto si dice "il mattino" e non "la mattina" quando si riferisce a un periodo temporale specifico.

### 2. **Aggiunta Articoli Determinativi**

#### ❌ Prima (Innaturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura :session per :day deve essere precedente a quello di chiusura.',
```

#### ✅ Dopo (Naturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura del :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura del :session per :day deve essere precedente a quello di chiusura.',
```

**Motivazione**: L'aggiunta dell'articolo determinativo "del" rende le frasi più naturali e scorrevoli in italiano.

### 3. **Correzione Errore di Battitura**

#### ❌ Prima (Errore)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Alle"',
```

#### ✅ Dopo (Corretto)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Dalle"',
```

**Motivazione**: Errore di copia-incolla che rendeva il messaggio privo di senso.

### 4. **Miglioramento Frasi Complesse**

#### ❌ Prima (Artificioso)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
```

#### ✅ Dopo (Naturale)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura del mattino deve essere precedente all\'apertura del pomeriggio.',
```

**Motivazione**: Aggiunta degli articoli e uso di termini più naturali.

### 5. **Consistenza Terminologica**

#### Placeholder Migliorati
```php
// Prima
'morning_hours' => 'Orario mattutino',
'afternoon_hours' => 'Orario pomeridiano',

// Dopo
'morning_hours' => 'Orari del mattino',
'afternoon_hours' => 'Orari del pomeriggio',
```

## Principi di Correzione Applicati

### 1. **Naturalezza**
- Uso di espressioni che un italiano nativo utilizzerebbe spontaneamente
- Evitare traduzioni letterali dall'inglese
- Preferire costruzioni sintattiche italiane

### 2. **Consistenza**
- Stesso termine usato in tutto il file ("mattino" vs "mattina")
- Struttura delle frasi coerente
- Terminologia uniforme

### 3. **Chiarezza**
- Messaggi di errore chiari e comprensibili
- Istruzioni precise per l'utente
- Terminologia appropriata per il contesto medico

### 4. **Professionalità**
- Linguaggio formale ma accessibile
- Terminologia tecnica appropriata
- Tono professionale per ambiente sanitario

## Impatto delle Correzioni

### User Experience
- **Messaggi più chiari** per gli utenti italiani
- **Comprensione immediata** degli errori di validazione
- **Interfaccia più professionale** per ambiente medico

### Qualità del Software
- **Localizzazione di qualità** per mercato italiano
- **Coerenza terminologica** in tutta l'applicazione
- **Standard professionali** per software sanitario

### Manutenibilità
- **Traduzioni corrette** facilitano future modifiche
- **Struttura chiara** per traduttori
- **Esempio di qualità** per altre sezioni

## Best Practices per Traduzioni Italiane

### Grammatica
1. **Articoli determinativi**: Sempre usare quando appropriato
2. **Concordanze**: Rispettare genere e numero
3. **Preposizioni**: Usare quelle corrette ("del", "per", "a")

### Terminologia
1. **Consistenza**: Stesso termine per stesso concetto
2. **Naturalezza**: Preferire espressioni italiane native
3. **Contesto**: Adattare al dominio (medico/sanitario)

### Stile
1. **Formalità**: Linguaggio professionale ma accessibile
2. **Chiarezza**: Messaggi diretti e comprensibili
3. **Completezza**: Informazioni sufficienti per l'utente

## Controllo Qualità

### Verifica Linguistica
- ✅ Grammatica italiana corretta
- ✅ Sintassi naturale e scorrevole
- ✅ Terminologia appropriata
- ✅ Consistenza terminologica

### Verifica Tecnica
- ✅ Parametri `:day` e `:session` corretti
- ✅ Struttura gerarchica mantenuta
- ✅ Compatibilità con TransTrait
- ✅ Nessuna stringa hardcoded

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [Validation Files Multilingua](raccolta-funzionalita-parte-c.md#validation-files-multilingua-74e41b7c8f)
- [Linee Guida Localizzazione](./localization_guidelines.md)

*Correzioni completate: gennaio 2025*
# Correzioni Lingua Italiana - Opening Hours

## Problema Identificato

Le traduzioni italiane nel file `opening_hours.php` contenevano errori grammaticali e espressioni poco naturali che compromettevano la qualità dell'interfaccia utente.

## Correzioni Applicate

### 1. **Terminologia "Mattina" → "Mattino"**

#### ❌ Prima (Scorretto)
```php
'morning' => 'Mattina',
'headers' => ['morning' => 'Mattina'],
'periods' => ['morning' => 'Mattina'],
'labels' => ['morning' => 'Mattina'],
```

#### ✅ Dopo (Corretto)
```php
'morning' => 'Mattino',
'headers' => ['morning' => 'Mattino'],
'periods' => ['morning' => 'Mattino'],
'labels' => ['morning' => 'Mattino'],
```

**Motivazione**: In italiano corretto si dice "il mattino" e non "la mattina" quando si riferisce a un periodo temporale specifico.

### 2. **Aggiunta Articoli Determinativi**

#### ❌ Prima (Innaturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura :session per :day deve essere precedente a quello di chiusura.',
```

#### ✅ Dopo (Naturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura del :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura del :session per :day deve essere precedente a quello di chiusura.',
```

**Motivazione**: L'aggiunta dell'articolo determinativo "del" rende le frasi più naturali e scorrevoli in italiano.

### 3. **Correzione Errore di Battitura**

#### ❌ Prima (Errore)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Alle"',
```

#### ✅ Dopo (Corretto)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Dalle"',
```

**Motivazione**: Errore di copia-incolla che rendeva il messaggio privo di senso.

### 4. **Miglioramento Frasi Complesse**

#### ❌ Prima (Artificioso)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
```

#### ✅ Dopo (Naturale)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura del mattino deve essere precedente all\'apertura del pomeriggio.',
```

**Motivazione**: Aggiunta degli articoli e uso di termini più naturali.

### 5. **Consistenza Terminologica**

#### Placeholder Migliorati
```php
// Prima
'morning_hours' => 'Orario mattutino',
'afternoon_hours' => 'Orario pomeridiano',

// Dopo
'morning_hours' => 'Orari del mattino',
'afternoon_hours' => 'Orari del pomeriggio',
```

## Principi di Correzione Applicati

### 1. **Naturalezza**
- Uso di espressioni che un italiano nativo utilizzerebbe spontaneamente
- Evitare traduzioni letterali dall'inglese
- Preferire costruzioni sintattiche italiane

### 2. **Consistenza**
- Stesso termine usato in tutto il file ("mattino" vs "mattina")
- Struttura delle frasi coerente
- Terminologia uniforme

### 3. **Chiarezza**
- Messaggi di errore chiari e comprensibili
- Istruzioni precise per l'utente
- Terminologia appropriata per il contesto medico

### 4. **Professionalità**
- Linguaggio formale ma accessibile
- Terminologia tecnica appropriata
- Tono professionale per ambiente sanitario

## Impatto delle Correzioni

### User Experience
- **Messaggi più chiari** per gli utenti italiani
- **Comprensione immediata** degli errori di validazione
- **Interfaccia più professionale** per ambiente medico

### Qualità del Software
- **Localizzazione di qualità** per mercato italiano
- **Coerenza terminologica** in tutta l'applicazione
- **Standard professionali** per software sanitario

### Manutenibilità
- **Traduzioni corrette** facilitano future modifiche
- **Struttura chiara** per traduttori
- **Esempio di qualità** per altre sezioni

## Best Practices per Traduzioni Italiane

### Grammatica
1. **Articoli determinativi**: Sempre usare quando appropriato
2. **Concordanze**: Rispettare genere e numero
3. **Preposizioni**: Usare quelle corrette ("del", "per", "a")

### Terminologia
1. **Consistenza**: Stesso termine per stesso concetto
2. **Naturalezza**: Preferire espressioni italiane native
3. **Contesto**: Adattare al dominio (medico/sanitario)

### Stile
1. **Formalità**: Linguaggio professionale ma accessibile
2. **Chiarezza**: Messaggi diretti e comprensibili
3. **Completezza**: Informazioni sufficienti per l'utente

## Controllo Qualità

### Verifica Linguistica
- ✅ Grammatica italiana corretta
- ✅ Sintassi naturale e scorrevole
- ✅ Terminologia appropriata
- ✅ Consistenza terminologica

### Verifica Tecnica
- ✅ Parametri `:day` e `:session` corretti
- ✅ Struttura gerarchica mantenuta
- ✅ Compatibilità con TransTrait
- ✅ Nessuna stringa hardcoded

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [Validation Files Multilingua](raccolta-funzionalita-parte-c.md#validation-files-multilingua-74e41b7c8f)
- [Linee Guida Localizzazione](./localization_guidelines.md)

*Correzioni completate: gennaio 2025*


<a id="italian-language-corrections-4e15811aa8"></a>

## italian language corrections

Fonte `italian_language_corrections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "italian language corrections"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "italian language corrections"
issues: []
discussions: []
status: draft
~~~

</details>

# Correzioni Lingua Italiana - Opening Hours

## Problema Identificato

Le traduzioni italiane nel file `opening_hours.php` contenevano errori grammaticali e espressioni poco naturali che compromettevano la qualità dell'interfaccia utente.

## Correzioni Applicate

### 1. **Terminologia "Mattina" → "Mattino"**

#### ❌ Prima (Scorretto)
```php
'morning' => 'Mattina',
'headers' => ['morning' => 'Mattina'],
'periods' => ['morning' => 'Mattina'],
'labels' => ['morning' => 'Mattina'],
```

#### ✅ Dopo (Corretto)
```php
'morning' => 'Mattino',
'headers' => ['morning' => 'Mattino'],
'periods' => ['morning' => 'Mattino'],
'labels' => ['morning' => 'Mattino'],
```

**Motivazione**: In italiano corretto si dice "il mattino" e non "la mattina" quando si riferisce a un periodo temporale specifico.

### 2. **Aggiunta Articoli Determinativi**

#### ❌ Prima (Innaturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura :session per :day deve essere precedente a quello di chiusura.',
```

#### ✅ Dopo (Naturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura del :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura del :session per :day deve essere precedente a quello di chiusura.',
```

**Motivazione**: L'aggiunta dell'articolo determinativo "del" rende le frasi più naturali e scorrevoli in italiano.

### 3. **Correzione Errore di Battitura**

#### ❌ Prima (Errore)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Alle"',
```

#### ✅ Dopo (Corretto)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Dalle"',
```

**Motivazione**: Errore di copia-incolla che rendeva il messaggio privo di senso.

### 4. **Miglioramento Frasi Complesse**

#### ❌ Prima (Artificioso)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
```

#### ✅ Dopo (Naturale)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura del mattino deve essere precedente all\'apertura del pomeriggio.',
```

**Motivazione**: Aggiunta degli articoli e uso di termini più naturali.

### 5. **Consistenza Terminologica**

#### Placeholder Migliorati
```php
// Prima
'morning_hours' => 'Orario mattutino',
'afternoon_hours' => 'Orario pomeridiano',

// Dopo
'morning_hours' => 'Orari del mattino',
'afternoon_hours' => 'Orari del pomeriggio',
```

## Principi di Correzione Applicati

### 1. **Naturalezza**
- Uso di espressioni che un italiano nativo utilizzerebbe spontaneamente
- Evitare traduzioni letterali dall'inglese
- Preferire costruzioni sintattiche italiane

### 2. **Consistenza**
- Stesso termine usato in tutto il file ("mattino" vs "mattina")
- Struttura delle frasi coerente
- Terminologia uniforme

### 3. **Chiarezza**
- Messaggi di errore chiari e comprensibili
- Istruzioni precise per l'utente
- Terminologia appropriata per il contesto medico

### 4. **Professionalità**
- Linguaggio formale ma accessibile
- Terminologia tecnica appropriata
- Tono professionale per ambiente sanitario

## Impatto delle Correzioni

### User Experience
- **Messaggi più chiari** per gli utenti italiani
- **Comprensione immediata** degli errori di validazione
- **Interfaccia più professionale** per ambiente medico

### Qualità del Software
- **Localizzazione di qualità** per mercato italiano
- **Coerenza terminologica** in tutta l'applicazione
- **Standard professionali** per software sanitario

### Manutenibilità
- **Traduzioni corrette** facilitano future modifiche
- **Struttura chiara** per traduttori
- **Esempio di qualità** per altre sezioni

## Best Practices per Traduzioni Italiane

### Grammatica
1. **Articoli determinativi**: Sempre usare quando appropriato
2. **Concordanze**: Rispettare genere e numero
3. **Preposizioni**: Usare quelle corrette ("del", "per", "a")

### Terminologia
1. **Consistenza**: Stesso termine per stesso concetto
2. **Naturalezza**: Preferire espressioni italiane native
3. **Contesto**: Adattare al dominio (medico/sanitario)

### Stile
1. **Formalità**: Linguaggio professionale ma accessibile
2. **Chiarezza**: Messaggi diretti e comprensibili
3. **Completezza**: Informazioni sufficienti per l'utente

## Controllo Qualità

### Verifica Linguistica
- ✅ Grammatica italiana corretta
- ✅ Sintassi naturale e scorrevole
- ✅ Terminologia appropriata
- ✅ Consistenza terminologica

### Verifica Tecnica
- ✅ Parametri `:day` e `:session` corretti
- ✅ Struttura gerarchica mantenuta
- ✅ Compatibilità con TransTrait
- ✅ Nessuna stringa hardcoded

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [Validation Files Multilingua](raccolta-funzionalita-parte-c.md#validation-files-multilingua-74e41b7c8f)
- [Linee Guida Localizzazione](./localization_guidelines.md)

*Correzioni completate: gennaio 2025*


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

# Collegamento alle Traduzioni del Modulo UI

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../chart/docs/lang-link.md)
* [lang-link.md](../../../reporting/docs/lang-link.md)
* [lang-link.md](../../../gdpr/docs/lang-link.md)
* [lang-link.md](../../../notify/docs/lang-link.md)
* [lang-link.md](../../../xot/docs/lang-link.md)
* [lang-link.md](../../../dental/docs/lang-link.md)
* [lang-link.md](../../../user/docs/lang-link.md)
* [lang-link.md](../../../ui/docs/lang-link.md)
* [lang-link.md](../../../job/docs/lang-link.md)
* [lang-link.md](../../../media/docs/lang-link.md)
* [lang-link.md](../../../tenant/docs/lang-link.md)
* [lang-link.md](../../../activity/docs/lang-link.md)
* [lang-link.md](../../../patient/docs/lang-link.md)
* [lang-link.md](../../../cms/docs/lang-link.md)
# Collegamento alle Traduzioni del Modulo UI

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../lang/project_docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../chart/project_docs/lang-link.md)
* [lang-link.md](../../../reporting/project_docs/lang-link.md)
* [lang-link.md](../../../gdpr/project_docs/lang-link.md)
* [lang-link.md](../../../notify/project_docs/lang-link.md)
* [lang-link.md](../../../xot/project_docs/lang-link.md)
* [lang-link.md](../../../dental/project_docs/lang-link.md)
* [lang-link.md](../../../user/project_docs/lang-link.md)
* [lang-link.md](../../../ui/project_docs/lang-link.md)
* [lang-link.md](../../../job/project_docs/lang-link.md)
* [lang-link.md](../../../media/project_docs/lang-link.md)
* [lang-link.md](../../../tenant/project_docs/lang-link.md)
* [lang-link.md](../../../activity/project_docs/lang-link.md)
* [lang-link.md](../../../patient/project_docs/lang-link.md)
* [lang-link.md](../../../cms/project_docs/lang-link.md)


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
canonical: ../../../Themes/docs/shared-components/lang-link_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/lang-link_1.md


<a id="links-53870392a0"></a>

## links

Fonte `links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
status: draft
~~~

</details>

---------------------------------------------------------------------------------------------------
Laravel URL Redirects with Optional Protected Url Passwords
https://codebrisk.com/blog/laravel-url-redirects-with-optional-protected-url-passwords
composer require yorcreative/laravel-urlshortener
---------------------------------------------------------------------------------------------------


<a id="localization-737a3cc793"></a>

## localization

Fonte `localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "localization"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "localization"
issues: []
discussions: []
status: draft
~~~

</details>

# Localizzazione UI

## Integrazione con Laravel Localization

Il modulo UI utilizza il pacchetto [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) per gestire la localizzazione dell'applicazione, integrato con Filament e Folio.

### Architettura

Il progetto utilizza:
- **Filament** per la gestione del backend e delle risorse
- **Folio** per la gestione delle pagine e delle rotte
- **Laravel Localization** per la gestione delle traduzioni

### Configurazione

La configurazione si trova in `Modules/UI/config/laravellocalization.php` e include:

1. **Lingue Supportate**
   - Italiano (it)
   - Inglese (en)

2. **Rilevamento Lingua**
   - Browser
   - Header Accept-Language
   - Sessione
   - Cookie
   - Query String
   - Route

3. **Selezione Lingua**
   - URL con prefisso lingua
   - Header Accept-Language
   - Sessione
   - Cookie
   - Query String
   - Route

4. **Redirect Lingua**
   - Redirect alla lingua predefinita
   - Redirect se la lingua non è supportata
   - Redirect se la lingua non è nelle lingue supportate

### Utilizzo

#### Nelle View (Folio)

```blade
{{-- Ottieni la lingua corrente --}}
{{ LaravelLocalization::getCurrentLocale() }}

{{-- Ottieni l'URL localizzato --}}
{{ LaravelLocalization::getLocalizedURL('en', 'about') }}

{{-- Ottieni le lingue supportate --}}
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

#### Nelle Risorse Filament

```php
use Filament\Resources\Resource;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ExampleResource extends Resource
{
    public static function getNavigationLabel(): string
    {
        return LaravelLocalization::getCurrentLocale() === 'it' ? 'Esempio' : 'Example';
    }
}
```

### Best Practices

1. **Architettura**
   - Utilizzare Filament per la gestione del backend
   - Utilizzare Folio per la gestione delle pagine
   - Non creare controller o rotte manualmente
   - Non modificare `web.php`

2. **URL**
   - Utilizzare sempre `LaravelLocalization::getLocalizedURL()` per generare URL localizzati
   - Non hardcodare i prefissi delle lingue negli URL

3. **View**
   - Utilizzare le traduzioni di Laravel (`__()`, `trans()`)
   - Non hardcodare testi nelle view
   - Utilizzare i componenti Blade per la riusabilità

4. **Filament**
   - Localizzare le etichette delle risorse
   - Localizzare i campi dei form
   - Localizzare i messaggi di validazione

5. **Folio**
   - Organizzare le pagine per lingua
   - Utilizzare i middleware di localizzazione
   - Gestire i redirect con `LaravelLocalization::getLocalizedURL()`

### Struttura Directory

```
Modules/UI/
├── app/
│   ├── Filament/
│   │   └── Resources/        # Risorse Filament localizzate
│   └── Providers/           # Service Provider
├── config/
│   └── laravellocalization.php
├── resources/
│   ├── lang/               # File di traduzione
│   │   ├── it/
│   │   └── en/
│   └── views/
│       └── components/     # Componenti Blade
└── docs/
    └── LOCALIZATION.md     # Documentazione
```

### Collegamenti Correlati
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Filament](https://filamentphp.com/docs)
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Best Practices UI](./ui_best_practices.md)
- [Guida Componenti](raccolta-interfaccia-parte-b.md#components-guide-b4084be4db)


<a id="modularity-optimizations-a2e9582f55"></a>

## modularity optimizations

Fonte `modularity-optimizations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "modularity optimizations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modularity optimizations"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo UI - Ottimizzazioni per Modularità

## Problemi Identificati

Durante l'audit del modulo `UI`, sono state identificate **violazioni critiche dei principi di modularità** che impediscono la riutilizzabilità del modulo in progetti diversi.

## Violazioni Critiche Trovate

### 1. Dipendenze Dirette su Moduli Specifici
```php
// ❌ ERRORE CRITICO - Dipendenze hardcoded
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\States\User\UserState;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\States\User\UserState;
```

**File contaminati:**
- `app/Filament/Tables/Columns/SelectStateColumn.php`
- `app/Filament/Tables/Columns/IconStateGroupColumn.php`
- `app/Filament/Tables/Columns/IconStateColumn.php`
- `app/Filament/Forms/Components/SelectState.php`

### 2. Riferimenti a Traduzioni Specifiche
```php
// ❌ ERRORE CRITICO - Traduzioni hardcoded
__('<nome progetto>::widgets.find_doctor_and_appointment.messages.studio_selected_title')
__('<nome progetto>::widgets.find_doctor_and_appointment.studio_list.title')
__('<nome progetto>::widgets.find_doctor_and_appointment.messages.studio_selected_title')
__('<nome progetto>::widgets.find_doctor_and_appointment.studio_list.title')
__('<nome progetto>::widgets.find_doctor_and_appointment.messages.studio_selected_title')
__('<nome progetto>::widgets.find_doctor_and_appointment.studio_list.title')
__('<nome progetto>::widgets.find_doctor_and_appointment.messages.studio_selected_title')
__('<nome progetto>::widgets.find_doctor_and_appointment.studio_list.title')
```

**File contaminati:**
- `resources/views/ui/studio-selector.blade.php`

## Impatto delle Violazioni

### Architetturale
1. **Lock-in al Progetto**: Il modulo UI non può essere utilizzato in altri progetti
2. **Dipendenze Cicliche**: Creazione di dipendenze tra moduli generici e specifici
3. **Violazione Principi**: Contraddizione con l'architettura modulare Laraxot

### Operativo
1. **Impossibilità di Riuso**: Modulo non trasportabile
2. **Manutenzione Complessa**: Modifiche richieste per ogni progetto
3. **Testing Difficile**: Test dipendenti da moduli esterni

## Soluzioni Proposte

### 1. Interfacce e Contratti
```php
// ✅ CORRETTO - Interfacce generiche
interface UserModelInterface
{
    public function getState(): UserStateInterface;
    public function getStateValue(): string;
}

interface UserStateInterface
{
    public function getLabel(): string;
    public function getColor(): string;
    public function getIcon(): string;
}
```

### 2. Service Provider di Configurazione
```php
// ✅ CORRETTO - Configurazione dinamica
class UIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserModelInterface::class, function ($app) {
            $userClass = config('ui.models.user', \App\Models\User::class);
            return new $userClass();
        });

        $this->app->bind(UserStateInterface::class, function ($app) {
            $stateClass = config('ui.states.user', \App\States\User\UserState::class);
            return new $stateClass();
        });
    }
}
```

### 3. Configurazione Centralizzata
```php
// config/ui.php
return [
    'models' => [
        'user' => env('UI_USER_MODEL', \App\Models\User::class),
        'patient' => env('UI_PATIENT_MODEL', \App\Models\Patient::class),
    ],
    'states' => [
        'user' => env('UI_USER_STATE', \App\States\User\UserState::class),
        'patient' => env('UI_PATIENT_STATE', \App\States\Patient\PatientState::class),
    ],
    'translations' => [
        'namespace' => env('UI_TRANSLATION_NAMESPACE', 'ui'),
        'fallback' => env('UI_TRANSLATION_FALLBACK', 'ui'),
    ],
];
```

### 4. Componenti Generici
```php
// ✅ CORRETTO - Componente generico
class SelectState extends Component
{
    public function mount(string $modelClass = null, string $stateClass = null)
    {
        $this->modelClass = $modelClass ?? config('ui.models.user');
        $this->stateClass = $stateClass ?? config('ui.states.user');
    }

    public function getStates(): Collection
    {
        $stateClass = $this->stateClass;
        return $stateClass::all();
    }
}
```

## Piano di Ottimizzazione

### Fase 1: Interfacce e Contratti (ALTA PRIORITÀ)
- [ ] Creazione `UserModelInterface`
- [ ] Creazione `UserStateInterface`
- [ ] Creazione `PatientModelInterface`
- [ ] Creazione `PatientStateInterface`

### Fase 2: Service Provider (ALTA PRIORITÀ)
- [ ] Creazione `UIServiceProvider`
- [ ] Binding dinamici per modelli e stati
- [ ] Configurazione centralizzata

### Fase 3: Refactoring Componenti (MEDIA PRIORITÀ)
- [ ] `SelectStateColumn.php`
- [ ] `IconStateGroupColumn.php`
- [ ] `IconStateColumn.php`
- [ ] `SelectState.php`

### Fase 4: Refactoring View (MEDIA PRIORITÀ)
- [ ] `studio-selector.blade.php`
- [ ] Traduzioni generiche
- [ ] Configurazione dinamica

### Fase 5: Testing e Validazione (BASSA PRIORITÀ)
- [ ] Test di modularità
- [ ] Validazione configurazione
- [ ] Documentazione aggiornata

## Benefici delle Ottimizzazioni

### Architetturali
1. **Modularità Vera**: Modulo UI completamente indipendente
2. **Separazione Responsabilità**: UI gestisce solo la presentazione
3. **Inversione Dipendenze**: Dipendenze verso interfacce, non implementazioni

### Operativi
1. **Riutilizzabilità**: Funziona in qualsiasi progetto Laraxot
2. **Configurabilità**: Personalizzabile tramite configurazione
3. **Manutenibilità**: Modifiche centralizzate e standardizzate

### Business
1. **Scalabilità**: Facile aggiunta di nuovi progetti
2. **Riuso**: Modulo vendibile/condivisibile
3. **Competitività**: Architettura modulare avanzata

## Configurazione per Progetti

### Variabili d'Ambiente
```env
# Configurazione Modelli UI
UI_USER_MODEL=Modules\<nome modulo>\Models\User
UI_PATIENT_MODEL=Modules\<nome modulo>\Models\Patient

# Configurazione Stati UI
UI_USER_STATE=Modules\<nome modulo>\States\User\UserState
UI_PATIENT_STATE=Modules\<nome modulo>\States\Patient\PatientState

# Configurazione Traduzioni UI
UI_TRANSLATION_NAMESPACE=<nome progetto>
UI_TRANSLATION_FALLBACK=ui
```

### Override per Progetti Specifici
Ogni progetto può personalizzare i modelli, stati e traduzioni tramite variabili d'ambiente.

## Test di Conformità

### Comando di Verifica
```bash
# Verifica dipendenze hardcoded
grep -r "Modules\\" laravel/Modules/UI/ --include="*.php"
grep -r "<nome progetto>::" laravel/Modules/UI/ --include="*.php"
grep -r "Modules\\<nome progetto>" laravel/Modules/UI/ --include="*.php"
grep -r "<nome progetto>::" laravel/Modules/UI/ --include="*.php"
```

### Risultato Atteso
Dopo l'ottimizzazione completa, i comandi devono restituire **0 occorrenze**.

## Documentazione Correlata

- [Root Docs: Modularity Hardcoded Names](../../../../docs/modularity-hardcoded-names.md)
- [Regole Cursor: Modularity Rules](../../../.cursor/rules/modularity-hardcoded-names.mdc)
- [UI Architecture Overview](./architecture-overview.md)
- [UI Best Practices](./best-practices/readme.md)

## Note di Implementazione

### Principi Guida
1. **Dependency Inversion**: Dipendere da astrazioni, non da concrezioni
2. **Interface Segregation**: Interfacce piccole e specifiche
3. **Configuration over Convention**: Configurazione esplicita e flessibile
4. **Separation of Concerns**: UI gestisce solo la presentazione

### Approccio
- **Incremental**: Ottimizzare un componente alla volta
- **Interface-First**: Creare interfacce prima di implementare
- **Configuration-Driven**: Tutto configurabile tramite configurazione
- **Testing-Validated**: Verificare modularità con test specifici

---
**Queste ottimizzazioni sono CRITICHE per mantenere l'architettura modulare del sistema. Ogni violazione deve essere corretta immediatamente.**


<a id="module-analysis-complete-2cc1702eeb"></a>

## module analysis complete

Fonte `module-analysis-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module analysis complete"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module analysis complete"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Completa Modulo UI - Factory, Seeder e Test

## 📊 Panoramica Generale

Il modulo UI è il sistema di componenti e interfacce utente condivisi di , fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.
Il modulo UI è il sistema di componenti e interfacce utente condivisi di <nome progetto>, fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.
Il modulo UI è il sistema di componenti e interfacce utente condivisi di , fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.
Il modulo UI è il sistema di componenti e interfacce utente condivisi di <nome progetto>, fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.
Il modulo UI è il sistema di componenti e interfacce utente condivisi di , fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.
Il modulo UI è il sistema di componenti e interfacce utente condivisi di <nome progetto>, fornendo widget, componenti Filament, form e layout riutilizzabili per tutti gli altri moduli. Questo documento fornisce un'analisi completa dello stato attuale di factory, seeder e test, con focus sulla business logic.

## 🏗️ Struttura Modelli e Componenti

### Widget Filament
1. **RowWidget** - Widget per layout a righe
2. **StatWithIconWidget** - Widget statistiche con icone
3. **OverlookWidget** - Widget per panoramica generale
4. **HeroWidget** - Widget hero principale
5. **TestChartWidget** - Widget per test grafici
6. **StatsOverviewWidget** - Widget panoramica statistiche
7. **TestWidget** - Widget di test base
8. **GroupWidget** - Widget per raggruppamento
9. **RedirectWidget** - Widget per reindirizzamenti
10. **UserCalendarWidget** - Widget calendario utente

### Componenti Filament
- **Forms** - Componenti form riutilizzabili
- **Tables** - Componenti tabella riutilizzabili
- **Actions** - Azioni Filament condivise
- **Pages** - Pagine Filament base
- **Blocks** - Blocchi di contenuto
- **Clusters** - Raggruppamenti logici

### Componenti Blade
- **UI Components** - Componenti Blade condivisi
- **Layout Components** - Componenti layout
- **Form Components** - Componenti form
- **Navigation Components** - Componenti navigazione

## 📈 Stato Attuale

### ✅ Factory
- **Presenti**: 0/0 modelli (modulo UI non ha modelli database)
- **Copertura**: N/A (modulo UI è puramente frontend)

### ✅ Seeder
- **Presenti**: 0/0 seeder (modulo UI non ha modelli database)
- **Copertura**: N/A (modulo UI è puramente frontend)

### ❌ Test
- **Presenti**: Test base per componenti specifici
- **Mancanti**: Test per business logic di tutti i widget e componenti

## 🔍 Analisi Business Logic

### 1. **Widget System - Gestione Widget Filament**
- **Responsabilità**: Fornire widget riutilizzabili per dashboard
- **Business Logic**:
  - Gestione stato widget
  - Gestione configurazione widget
  - Gestione dati widget
  - Gestione interazioni widget

### 2. **Component System - Gestione Componenti Filament**
- **Responsabilità**: Fornire componenti riutilizzabili per form e tabelle
- **Business Logic**:
  - Gestione stato componenti
  - Gestione validazione componenti
  - Gestione relazioni componenti
  - Gestione eventi componenti

### 3. **Form System - Gestione Form Filament**
- **Responsabilità**: Fornire form riutilizzabili e validazione
- **Business Logic**:
  - Gestione validazione form
  - Gestione stato form
  - Gestione submit form
  - Gestione errori form

### 4. **Table System - Gestione Tabelle Filament**
- **Responsabilità**: Fornire tabelle riutilizzabili con funzionalità avanzate
- **Business Logic**:
  - Gestione ordinamento tabelle
  - Gestione filtri tabelle
  - Gestione paginazione tabelle
  - Gestione azioni tabelle

### 5. **Layout System - Gestione Layout e Template**
- **Responsabilità**: Fornire layout e template riutilizzabili
- **Business Logic**:
  - Gestione struttura layout
  - Gestione responsive design
  - Gestione temi e stili
  - Gestione navigazione

## 🧪 Test Mancanti per Business Logic

### 1. **Widget Tests**
```php
// Test per gestione stato widget
// Test per configurazione widget
// Test per dati widget
// Test per interazioni widget
```

### 2. **Component Tests**
```php
// Test per gestione stato componenti
// Test per validazione componenti
// Test per relazioni componenti
// Test per eventi componenti
```

### 3. **Form Tests**
```php
// Test per validazione form
// Test per gestione stato form
// Test per submit form
// Test per gestione errori form
```

### 4. **Table Tests**
```php
// Test per ordinamento tabelle
// Test per filtri tabelle
// Test per paginazione tabelle
// Test per azioni tabelle
```

### 5. **Layout Tests**
```php
// Test per struttura layout
// Test per responsive design
// Test per temi e stili
// Test per navigazione
```

## 📋 Piano di Implementazione

### Fase 1: Test Widget Core (Priorità Alta)
1. **RowWidget Tests**: Test layout e comportamento
2. **StatWithIconWidget Tests**: Test statistiche e icone
3. **OverlookWidget Tests**: Test panoramica generale
4. **HeroWidget Tests**: Test widget hero

### Fase 2: Test Widget Avanzati (Priorità Media)
1. **TestChartWidget Tests**: Test grafici e dati
2. **StatsOverviewWidget Tests**: Test panoramica statistiche
3. **GroupWidget Tests**: Test raggruppamento
4. **RedirectWidget Tests**: Test reindirizzamenti

### Fase 3: Test Componenti (Priorità Bassa)
1. **Form Component Tests**: Test componenti form
2. **Table Component Tests**: Test componenti tabella
3. **Action Component Tests**: Test azioni componenti
4. **Layout Component Tests**: Test componenti layout

## 🎯 Obiettivi di Qualità

### Coverage Target
- **Widget**: 100% per tutti i widget
- **Componenti**: 90%+ per business logic critica
- **Form**: 90%+ per validazione e stato
- **Tabelle**: 90%+ per funzionalità avanzate

### Standard di Qualità
- Tutti i test devono passare PHPStan livello 9+
- Widget devono funzionare correttamente in tutti i contesti
- Componenti devono essere riutilizzabili e manutenibili
- Layout devono essere responsive e accessibili

## 🔧 Azioni Richieste

### Immediate (Settimana 1)
- [ ] Implementare test RowWidget
- [ ] Implementare test StatWithIconWidget
- [ ] Implementare test OverlookWidget
- [ ] Implementare test HeroWidget

### Breve Termine (Settimana 2-3)
- [ ] Implementare test TestChartWidget
- [ ] Implementare test StatsOverviewWidget
- [ ] Implementare test GroupWidget
- [ ] Implementare test RedirectWidget

### Medio Termine (Settimana 4-6)
- [ ] Implementare test UserCalendarWidget
- [ ] Implementare test componenti form
- [ ] Implementare test componenti tabella
- [ ] Implementare test layout

## 📚 Documentazione

### File da Aggiornare
- [ ] README.md - Aggiungere sezione testing
- [ ] CHANGELOG.md - Aggiornare con test
- [ ] widget-documentation.md - Documentare widget

### Nuovi File da Creare
- [ ] testing-widgets.md - Guida test widget
- [ ] testing-components.md - Guida test componenti
- [ ] test-coverage-report.md - Report coverage test

## 🔍 Monitoraggio e Controlli

### Controlli Settimanali
- Eseguire test suite completa
- Verificare progresso implementazione
- Aggiornare documentazione
- Identificare e risolvere blocchi

### Controlli Mensili
- Verificare coverage report completo
- Aggiornare piano implementazione
- Identificare aree di miglioramento
- Pianificare iterazioni successive

## 📊 Metriche di Successo

### Tecniche
- Riduzione errori runtime
- Miglioramento stabilità test
- Accelerazione sviluppo
- Riduzione debito tecnico

### Business
- Miglioramento qualità codice
- Riduzione bug in produzione
- Accelerazione deployment
- Miglioramento manutenibilità

---
**Ultimo aggiornamento**: Dicembre 2024
**Versione**: 1.0
**Stato**: In Progress
**Responsabile**: Team Sviluppo
**Responsabile**: Team Sviluppo <nome progetto>
**Responsabile**: Team Sviluppo
**Responsabile**: Team Sviluppo <nome progetto>
**Responsabile**: Team Sviluppo
**Responsabile**: Team Sviluppo <nome progetto>
**Prossima Revisione**: Gennaio 2025


<a id="module-ui-b6bde9919a"></a>

## module ui

Fonte `module-ui.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module ui"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module ui"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo UI

## Informazioni Generali
- **Nome**: `laraxot/module_ui_fila5`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

## Service Providers
1. `Modules\UI\Providers\UIServiceProvider`
2. `Modules\UI\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers
└── Services/       # Servizi UI
```

## Dipendenze
### Pacchetti Required
- `owenvoke/blade-fontawesome`

### Moduli Required
- User
- Tenant
- Xot

## Database
### Factories
Namespace: `Modules\UI\Database\Factories`

### Seeders
Namespace: `Modules\UI\Database\Seeders`

## Testing
Comandi disponibili:
```bash
composer test           # Esegue i test
composer test-coverage  # Genera report di copertura
composer analyse       # Analisi statica del codice
composer format        # Formatta il codice
```

## Funzionalità
- Componenti UI riutilizzabili
- Integrazione Font Awesome
- Temi personalizzabili
- Layout responsivi
- Form components
- Navigazione
- Modali e dialoghi
- Notifiche UI
- Tabelle interattive

## Configurazione
### Font Awesome
- Configurazione in `config/blade-fontawesome.php`
- Supporto per diverse versioni di FA

### Componenti
- Registrazione in `app/Providers/UIServiceProvider.php`
- Configurazione view in `resources/views/components`

## Best Practices
1. Seguire le convenzioni di naming Laravel
2. Documentare tutte le classi e i metodi pubblici
3. Mantenere la copertura dei test
4. Utilizzare il type hinting
5. Seguire i principi SOLID
6. Implementare design responsivo
7. Ottimizzare assets
8. Mantenere consistenza UI

## Troubleshooting
### Problemi Comuni
1. **Errori di Compilazione Assets**
   - Verificare dipendenze npm
   - Controllare configurazione webpack/vite
   - Verificare permessi directory

2. **Problemi di Font Awesome**
   - Verificare registrazione provider
   - Controllare sintassi icone
   - Verificare caricamento CSS

3. **Errori di Layout**
   - Controllare responsive breakpoints
   - Verificare conflitti CSS
   - Debug con strumenti browser

## Componenti Disponibili
### Icons
- Integrazione Font Awesome
- Supporto per icone custom
- Helper per icone comuni

### Navigation
- Menu responsive
- Breadcrumbs
- Tabs
- Sidebar

### Forms
- Input fields
- Select
- Checkbox/Radio
- Date pickers
- File upload

## Changelog
Le modifiche vengono tracciate nel repository GitHub.
# Modulo UI

## Informazioni Generali
- **Nome**: `laraxot/module_ui_fila5`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

## Service Providers
1. `Modules\UI\Providers\UIServiceProvider`
2. `Modules\UI\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers
└── Services/       # Servizi UI
```

## Dipendenze
### Pacchetti Required
- `owenvoke/blade-fontawesome`

### Moduli Required
- User
- Tenant
- Xot

## Database
### Factories
Namespace: `Modules\UI\Database\Factories`

### Seeders
Namespace: `Modules\UI\Database\Seeders`

## Testing
Comandi disponibili:
```bash
composer test           # Esegue i test
composer test-coverage  # Genera report di copertura
composer analyse       # Analisi statica del codice
composer format        # Formatta il codice
```

## Funzionalità
- Componenti UI riutilizzabili
- Integrazione Font Awesome
- Temi personalizzabili
- Layout responsivi
- Form components
- Navigazione
- Modali e dialoghi
- Notifiche UI
- Tabelle interattive

## Configurazione
### Font Awesome
- Configurazione in `config/blade-fontawesome.php`
- Supporto per diverse versioni di FA

### Componenti
- Registrazione in `app/Providers/UIServiceProvider.php`
- Configurazione view in `resources/views/components`

## Best Practices
1. Seguire le convenzioni di naming Laravel
2. Documentare tutte le classi e i metodi pubblici
3. Mantenere la copertura dei test
4. Utilizzare il type hinting
5. Seguire i principi SOLID
6. Implementare design responsivo
7. Ottimizzare assets
8. Mantenere consistenza UI

## Troubleshooting
### Problemi Comuni
1. **Errori di Compilazione Assets**
   - Verificare dipendenze npm
   - Controllare configurazione webpack/vite
   - Verificare permessi directory

2. **Problemi di Font Awesome**
   - Verificare registrazione provider
   - Controllare sintassi icone
   - Verificare caricamento CSS

3. **Errori di Layout**
   - Controllare responsive breakpoints
   - Verificare conflitti CSS
   - Debug con strumenti browser

## Componenti Disponibili
### Icons
- Integrazione Font Awesome
- Supporto per icone custom
- Helper per icone comuni

### Navigation
- Menu responsive
- Breadcrumbs
- Tabs
- Sidebar

### Forms
- Input fields
- Select
- Checkbox/Radio
- Date pickers
- File upload

## Changelog
Le modifiche vengono tracciate nel repository GitHub.


<a id="naming-conventions-1ba644c058"></a>

## naming conventions

Fonte `naming-conventions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "naming conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "naming conventions"
issues: []
discussions: []
status: draft
~~~

</details>

## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../xot/docs/naming-conventions.md)
* [naming-conventions.md](../../patient/docs/naming-conventions.md)
## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../../docs/project/naming-conventions.md)
* [naming-conventions.md](../../xot/project_docs/naming-conventions.md)
* [naming-conventions.md](../../patient/project_docs/naming-conventions.md)
