---
title: "UI · Interfaccia parte g"
type: reference
qmd: "UI Interfaccia parte g indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte g

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [theme widget translations](#theme-widget-translations-2d535b7690) · `theme-widget-translations.md`
- [README](#readme-fa4c481899) · `themes/README.md`
- [asset management](#asset-management-02df058549) · `themes/asset-management.md`
- [compilation](#compilation-2b85195895) · `themes/compilation.md`
- [components](#components-6d8fecc224) · `themes/components.md`
- [optimizations](#optimizations-1f4452daa0) · `themes/optimizations.md`
- [ui table layout enum](#ui-table-layout-enum-894e176edd) · `ui-table-layout-enum.md`
- [vscode filament extension](#vscode-filament-extension-0bdaf94e17) · `vscode-filament-extension.md`
- [vscode filament plugin](#vscode-filament-plugin-08da23b1a0) · `vscode-filament-plugin.md`
- [vscode filament extension](#vscode-filament-extension-0a399e38b1) · `vscode_filament_extension.md`
- [vscode filament plugin](#vscode-filament-plugin-26ca47461d) · `vscode_filament_plugin.md`
- [Ottimizzazioni Widget - Modulo UI](#widget-optimization-fd62187f94) · `widget_optimization.md`
- [widgets](#widgets-dfeec5104e) · `widgets.md`
- [custom theme](#custom-theme-17cd09ca4d) · `wiki/_integration/custom_theme.md`
- [tailwind themes](#tailwind-themes-16f115f6fc) · `wiki/_integration/tailwind_themes.md`
- [widgets](#widgets-5710badf32) · `wiki/_integration/widgets.md`
- [UI — Filament Blade canonical (modulo UI)](#filament-first-blade-canonical-4b80b281bb) · `wiki/concepts/filament-first-blade-canonical.md`
- [Module Filament Component Autoload Rule](#module-filament-component-autoload-rule-8ba25a418d) · `wiki/concepts/module-filament-component-autoload-rule.md`
- [XotBaseField – No `$view` Property Rule](#xotbasefield-no-view-rule-d06bfbf1ad) · `wiki/concepts/xotbasefield-no-view-rule.md`
- [Wiki Overview](#overview-a7c4ded483) · `wiki/overview.md`
- [Standard Form di Autenticazione](#auth-form-standards-a3461447d5) · `wiki/standards/auth-form-standards.md`
- [auth form standards](#auth-form-standards-ff9957df70) · `wiki/standards/auth_form_standards.md`
- [Standard Form nei Temi](#form-standards-666d1ba0e7) · `wiki/standards/form-standards.md`
- [form standards](#form-standards-40f241c51e) · `wiki/standards/form_standards.md`

<a id="theme-widget-translations-2d535b7690"></a>

## theme widget translations

Fonte `theme-widget-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme widget translations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme widget translations"
issues: []
discussions: []
status: draft
~~~

</details>

# Regole per Traduzioni Widget nel Tema

## Panoramica

Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.

## Struttura File di Traduzione

### File widgets.php
Ogni tema deve contenere un file `widgets.php` in ogni cartella di lingua:

```
laravel/Themes/One/lang/
├── it/
│   └── widgets.php
├── en/
│   └── widgets.php
└── de/
    └── widgets.php
```

### Struttura Standard
```php
<?php

declare(strict_types=1);

return [
    'doctor' => [
        'profile' => [
            'title' => 'I miei dati',
        ],
        'appointments' => [
            'title' => 'I miei appuntamenti',
            'empty' => [
                'title' => 'Nessun appuntamento',
                'description' => 'Non hai appuntamenti programmati',
            ],
        ],
    ],
    'patient' => [
        'profile' => [
            'title' => 'Il mio profilo',
        ],
    ],
];
```

## Namespace del Tema

### Utilizzo Corretto
Le traduzioni del tema utilizzano il namespace `pub_theme::`:

```blade
{{-- ✅ CORRETTO --}}
<h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
<p>{{ __('pub_theme::widgets.doctor.appointments.empty.description') }}</p>
```

### Namespace Alternativi
- `pub_theme::` - Per traduzioni del tema attivo
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `ui::` - Per traduzioni del modulo UI

## Caso Studio: Profilo Dottore

### Problema Identificato
Il file `/laravel/Themes/One/resources/views/filament/widgets/doctor/profile.blade.php` conteneva testo hardcoded:

```blade
{{-- ❌ ERRATO --}}
<h2>I miei dati</h2>
```

### Soluzione Implementata
1. **Creazione file di traduzione**: `laravel/Themes/One/lang/{locale}/widgets.php`
2. **Struttura gerarchica**: `doctor.profile.title`
3. **Sostituzione hardcoded**: `{{ __('pub_theme::widgets.doctor.profile.title') }}`

### Risultato
- **Italiano**: "I miei dati"
- **Inglese**: "My Data"
- **Tedesco**: "Meine Daten"

## Best Practices

### 1. Struttura Gerarchica
Organizza le traduzioni in gruppi logici:
```php
'doctor' => [
    'profile' => [...],
    'appointments' => [...],
    'calendar' => [...],
],
'patient' => [
    'profile' => [...],
    'bookings' => [...],
],
```

### 2. Naming Convention
- Usa nomi descrittivi e in minuscolo
- Mantieni coerenza tra moduli
- Evita abbreviazioni ambigue

### 3. Gestione Stati Vuoti
Sempre includere traduzioni per stati vuoti:
```php
'empty' => [
    'title' => 'Nessun elemento',
    'description' => 'Non ci sono elementi da visualizzare',
],
```

### 4. Pluralizzazione
Usa `trans_choice` per pluralizzazione:
```blade
{{ trans_choice('pub_theme::widgets.appointments.count', $count, ['count' => $count]) }}
```

## Regole di Qualità

### 1. No Testo Hardcoded
```blade
{{-- ❌ MAI fare questo --}}
<h2>I miei dati</h2>
<button>Salva</button>

{{-- ✅ SEMPRE fare questo --}}
<h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
<button>{{ __('pub_theme::widgets.actions.save') }}</button>
```

### 2. Struttura Completa
Ogni widget deve avere traduzioni complete:
```php
'widget_name' => [
    'title' => 'Titolo del widget',
    'description' => 'Descrizione del widget',
    'actions' => [
        'save' => 'Salva',
        'cancel' => 'Annulla',
    ],
    'messages' => [
        'success' => 'Operazione completata',
        'error' => 'Si è verificato un errore',
    ],
],
```

### 3. Coerenza Linguistica
- Mantieni lo stesso tono in tutte le lingue
- Usa terminologia coerente
- Rispetta le convenzioni culturali

## Sincronizzazione

### Script Automatico
Lo script `ThemeTranslationSynchronizer` gestisce automaticamente:
- Creazione file mancanti
- Sincronizzazione chiavi
- Mantenimento traduzioni esistenti

### Comando Manuale
```bash
cd var/www/html/_bases/base_<nome progetto>
cd var/www/html/_bases/base_<nome progetto>
cd var/www/html/_bases/base_<nome progetto>
php bashscripts/translations/sync_theme_translations.php
```

## Testing

### Verifica Traduzioni
1. Controlla che tutte le chiavi siano presenti
2. Verifica la sintassi dei file PHP
3. Testa le traduzioni nell'interfaccia

### Controllo Qualità
```bash

# Verifica sintassi PHP
php -l laravel/Themes/One/lang/it/widgets.php

# Controlla chiavi mancanti
grep -r "pub_theme::widgets" laravel/Themes/One/resources/views/
```

## Documentazione

### Aggiornamento Docs
Ogni modifica alle traduzioni widget deve essere documentata:
1. Aggiorna questo documento
2. Aggiorna `theme-translation-sync.md`
3. Crea collegamenti bidirezionali

### Esempi di Utilizzo
Includi sempre esempi pratici:
```blade
{{-- Esempio di widget con traduzioni complete --}}
<div class="widget">
    <h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
    <p>{{ __('pub_theme::widgets.doctor.profile.description') }}</p>

    @if($items->isEmpty())
        <div class="empty-state">
            <h3>{{ __('pub_theme::widgets.doctor.profile.empty.title') }}</h3>
            <p>{{ __('pub_theme::widgets.doctor.profile.empty.description') }}</p>
        </div>
    @endif
</div>
```

## Collegamenti

- [Sincronizzazione Temi](raccolta-interfaccia-parte-f.md#theme-translation-sync-e0e53e62ba)
- [Standard Traduzioni](translation-standards.md)
- [Best Practice Traduzioni](translation-best-practices.md)

---


<a id="readme-fa4c481899"></a>

## README

Fonte `themes/README.md`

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

# Temi

Questa cartella contiene la documentazione relativa ai temi e allo styling.

## File Contenuti

- `compilation.md` - Compilazione dei temi
- `customization.md` - Personalizzazione dei temi
- `components.md` - Componenti dei temi
- `variables.md` - Variabili e configurazione

## Note

Questa documentazione descrive come gestire e personalizzare i temi del progetto.
## Collegamenti tra versioni di README.md
* [README.md](bashscripts/docs/readme.md)
* [README.md](bashscripts/docs/it/readme.md)
* [README.md](docs/laravel-app/phpstan/readme.md)
* [README.md](docs/laravel-app/readme.md)
* [README.md](docs/moduli/struttura/readme.md)
* [README.md](docs/moduli/readme.md)
* [README.md](docs/moduli/manutenzione/readme.md)
* [README.md](docs/moduli/core/readme.md)
* [README.md](docs/moduli/installati/readme.md)
* [README.md](docs/moduli/comandi/readme.md)
* [README.md](docs/phpstan/readme.md)
* [README.md](docs/readme.md)
* [README.md](docs/module-links/readme.md)
* [README.md](docs/troubleshooting/git-conflicts/readme.md)
* [README.md](docs/tecnico/laraxot/readme.md)
* [README.md](docs/modules/readme.md)
* [README.md](docs/conventions/readme.md)
* [README.md](docs/amministrazione/backup/readme.md)
* [README.md](docs/amministrazione/monitoraggio/readme.md)
* [README.md](docs/amministrazione/deployment/readme.md)
* [README.md](docs/translations/readme.md)
* [README.md](docs/roadmap/readme.md)
* [README.md](docs/ide/cursor/readme.md)
* [README.md](docs/implementazione/api/readme.md)
* [README.md](docs/implementazione/testing/readme.md)
* [README.md](docs/implementazione/pazienti/readme.md)
* [README.md](docs/implementazione/ui/readme.md)
* [README.md](docs/implementazione/dental/readme.md)
* [README.md](docs/implementazione/core/readme.md)
* [README.md](docs/implementazione/reporting/readme.md)
* [README.md](docs/implementazione/isee/readme.md)
* [README.md](docs/it/readme.md)
* [README.md](laravel/vendor/mockery/mockery/docs/readme.md)
* [README.md](../../../chart/docs/readme.md)
* [README.md](../../../reporting/docs/readme.md)
* [README.md](../../../gdpr/docs/phpstan/readme.md)
* [README.md](../../../gdpr/docs/readme.md)
* [README.md](../../../notify/docs/phpstan/readme.md)
* [README.md](../../../notify/docs/readme.md)
* [README.md](../../../xot/docs/filament/readme.md)
* [README.md](../../../xot/docs/phpstan/readme.md)
* [README.md](../../../xot/docs/exceptions/readme.md)
* [README.md](../../../xot/docs/readme.md)
* [README.md](../../../xot/docs/standards/readme.md)
* [README.md](../../../xot/docs/conventions/readme.md)
* [README.md](../../../xot/docs/development/readme.md)
* [README.md](../../../dental/docs/readme.md)
* [README.md](../../../user/docs/phpstan/readme.md)
* [README.md](../../../user/docs/readme.md)
* [README.md](../../../user/docs/readme.md)
* [README.md](../../../ui/docs/phpstan/readme.md)
* [README.md](../../../ui/docs/readme.md)
* [README.md](../../../ui/docs/standards/readme.md)
* [README.md](../../../ui/docs/themes/readme.md)
* [README.md](../../../ui/docs/components/readme.md)
* [README.md](../../../lang/docs/phpstan/readme.md)
* [README.md](../../../lang/docs/readme.md)
* [README.md](../../../job/docs/phpstan/readme.md)
* [README.md](../../../job/docs/readme.md)
* [README.md](../../../media/docs/phpstan/readme.md)
* [README.md](../../../media/docs/readme.md)
* [README.md](../../../tenant/docs/phpstan/readme.md)
* [README.md](../../../tenant/docs/readme.md)
* [README.md](../../../activity/docs/phpstan/readme.md)
* [README.md](../../../activity/docs/readme.md)
* [README.md](../../../patient/docs/readme.md)
* [README.md](../../../patient/docs/standards/readme.md)
* [README.md](../../../patient/docs/value-objects/readme.md)
* [README.md](../../../cms/docs/blocks/readme.md)
* [README.md](../../../cms/docs/readme.md)
* [README.md](../../../cms/docs/standards/readme.md)
* [README.md](../../../cms/docs/content/readme.md)
* [README.md](../../../cms/docs/frontoffice/readme.md)
* [README.md](../../../cms/docs/components/readme.md)
* [README.md](../../../../themes/two/docs/readme.md)
* [README.md](../../../../themes/one/docs/readme.md)


<a id="asset-management-02df058549"></a>

## asset management

Fonte `themes/asset-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "asset management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "asset management"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione degli Asset

## Struttura delle Directory

```
public_html/
└── assets/
    └── [module_name]/
        └── [asset_type]/
            └── [files]

bashscripts/
└── verify_assets.sh    # Script di verifica asset
```

## Permessi e Proprietari

1. **Proprietario**: www-data
2. **Gruppo**: www-data
3. **Permessi**: 775 per le directory, 664 per i file

## Best Practices

1. **Verifica dei Permessi**:
   ```bash
   sudo chown -R www-data:www-data /path/to/public_html
   sudo chmod -R 775 /path/to/public_html
   ```

2. **Controlli Preventivi**:
   - Verificare l'esistenza della directory di destinazione
   - Controllare i permessi prima della copia
   - Implementare try-catch per gestire gli errori
   - Utilizzare lo script di verifica in `bashscripts/verify_assets.sh`

3. **Gestione degli Errori**:
   ```php
   try {
       // Operazione di copia
   } catch (\Exception $e) {
       // Log dell'errore
       // Notifica all'amministratore
       // Fallback a asset di default
   }
   ```

## Automazione

Gli script di automazione si trovano nella directory `bashscripts/`:
1. `verify_assets.sh` - Verifica e corregge la struttura degli asset
2. Altri script di gestione asset

## Monitoraggio

- Implementare un sistema di logging per gli errori di asset
- Creare alert per problemi di permessi
- Monitorare lo spazio disponibile
- Verificare periodicamente l'integrità degli asset
- Utilizzare lo script di verifica prima di ogni deploy
# Gestione degli Asset

## Struttura delle Directory

```
public_html/
└── assets/
    └── [module_name]/
        └── [asset_type]/
            └── [files]

bashscripts/
└── verify_assets.sh    # Script di verifica asset
```

## Permessi e Proprietari

1. **Proprietario**: www-data
2. **Gruppo**: www-data
3. **Permessi**: 775 per le directory, 664 per i file

## Best Practices

1. **Verifica dei Permessi**:
   ```bash
   sudo chown -R www-data:www-data /path/to/public_html
   sudo chmod -R 775 /path/to/public_html
   ```

2. **Controlli Preventivi**:
   - Verificare l'esistenza della directory di destinazione
   - Controllare i permessi prima della copia
   - Implementare try-catch per gestire gli errori
   - Utilizzare lo script di verifica in `bashscripts/verify_assets.sh`

3. **Gestione degli Errori**:
   ```php
   try {
       // Operazione di copia
   } catch (\Exception $e) {
       // Log dell'errore
       // Notifica all'amministratore
       // Fallback a asset di default
   }
   ```

## Automazione

Gli script di automazione si trovano nella directory `bashscripts/`:
1. `verify_assets.sh` - Verifica e corregge la struttura degli asset
2. Altri script di gestione asset

## Monitoraggio

- Implementare un sistema di logging per gli errori di asset
- Creare alert per problemi di permessi
- Monitorare lo spazio disponibile
- Verificare periodicamente l'integrità degli asset
- Utilizzare lo script di verifica prima di ogni deploy


<a id="compilation-2b85195895"></a>

## compilation

Fonte `themes/compilation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "compilation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "compilation"
issues: []
discussions: []
module: theme
topic: compilation
canonical: ../../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep


<a id="components-6d8fecc224"></a>

## components

Fonte `themes/components.md`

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

# Componenti del Tema

## Logo

Il componente logo è uno degli elementi più importanti dell'interfaccia utente. Deve essere utilizzato in modo coerente in tutta l'applicazione.

### Utilizzo

```blade
<x-blocks.logo
    src="/path/to/logo.svg"
    alt="Nome Azienda"
    size="h-12 w-auto"  // Dimensione predefinita
/>
```

### Proprietà

- `src`: Percorso dell'immagine del logo
- `alt`: Testo alternativo per accessibilità
- `size`: Dimensioni del logo (default: h-12 w-auto)
- `url`: Link di destinazione (opzionale)
- `title`: Titolo da mostrare accanto al logo (opzionale)
- `description`: Descrizione da mostrare accanto al logo (opzionale)

### Best Practices

1. **Dimensioni**:
   - Header principale: h-12 w-auto
   - Footer: h-8 w-auto
   - Mobile: h-10 w-auto

2. **Accessibilità**:
   - Fornire sempre un testo alternativo significativo
   - Assicurarsi che il contrasto sia sufficiente
   - Mantenere una dimensione minima di 24x24px

3. **Consistenza**:
   - Utilizzare lo stesso logo in tutta l'applicazione
   - Mantenere proporzioni coerenti
   - Evitare distorsioni dell'immagine

4. **Responsive**:
   - Il logo deve essere scalabile
   - Utilizzare `w-auto` per mantenere le proporzioni
   - Testare su diverse dimensioni di schermo

### Esempi

```blade
{{-- Logo nell'header --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    size="h-12 w-auto"
/>

{{-- Logo nel footer --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    size="h-8 w-auto"
/>

{{-- Logo con titolo --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    title="il progetto"
    description="La tua salute al primo posto"
/>
```

## Collegamenti tra versioni di components.md
* [components.md](../../../ui/docs/components.md)
* [components.md](../../../ui/docs/themes/components.md)
* [components.md](../../../cms/docs/components.md)
* [components.md](../../../../themes/one/docs/components.md)


<a id="optimizations-1f4452daa0"></a>

## optimizations

Fonte `themes/optimizations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "optimizations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimizations"
issues: []
discussions: []
status: draft
~~~

</details>

# Themes - Ottimizzazioni e Correzioni

## 🎯 Overview
Documentazione delle ottimizzazioni, correzioni e miglioramenti per il sistema di temi del progetto Laravel - gestione styling, performance frontend e user experience.

## 📋 Stato Attuale

### ✅ Punti di Forza del Theme System
- **Theme "One"**: Tema base configurato con Tailwind CSS
- **Flowbite Integration**: Componenti UI pre-costruiti
- **Responsive Design**: Layout adattivo mobile-first
- **Typography**: Font Inter personalizzabile
- **Color System**: Schema colori primary ben definito
- **Plugin Ecosystem**: Forms e Typography Tailwind inclusi

### ⚠️ Aree da Migliorare
- **Single Theme Limitation**: Solo tema "One" disponibile
- **Performance CSS**: Bundle CSS non ottimizzato
- **Customization**: Opzioni personalizzazione limitate
- **Dark Mode**: Supporto modalità scura non implementato
- **Component Library**: Libreria componenti non sistematizzata
- **Asset Optimization**: Minification e compression non configurati

## 🚀 Ottimizzazioni Tecniche

### 1. Multi-Theme Architecture

#### Theme Configuration System
```php
// ✅ config/themes.php
return [
    'default' => env('APP_THEME', 'one'),

    'available' => [
        'one' => [
            'name' => 'Default Theme',
            'description' => 'Clean and modern default theme',
            'version' => '1.0.0',
            'author' => '<nome progetto> Team',
            'supports' => ['dark_mode', 'rtl', 'responsive'],
            'config_file' => 'themes/one/tailwind.config.js',
            'css_entry' => 'themes/one/app.css',
            'js_entry' => 'themes/one/app.js',
        ],
        'two' => [
            'name' => 'Healthcare Theme',
            'description' => 'Specialized theme for healthcare applications',
            'version' => '1.0.0',
            'author' => '<nome progetto> Team',
            'supports' => ['dark_mode', 'accessibility', 'medical_icons'],
            'config_file' => 'themes/two/tailwind.config.js',
            'css_entry' => 'themes/two/app.css',
            'js_entry' => 'themes/two/app.js',
        ],
        'admin' => [
            'name' => 'Admin Dashboard Theme',
            'description' => 'Professional admin interface theme',
            'version' => '1.0.0',
            'supports' => ['dark_mode', 'data_visualization', 'charts'],
            'config_file' => 'themes/admin/tailwind.config.js',
            'css_entry' => 'themes/admin/app.css',
            'js_entry' => 'themes/admin/app.js',
        ],
    ],

    'features' => [
        'theme_switching' => env('THEME_SWITCHING_ENABLED', true),
        'user_preferences' => env('USER_THEME_PREFERENCES', true),
        'auto_dark_mode' => env('AUTO_DARK_MODE', true),
        'rtl_support' => env('RTL_SUPPORT', false),
    ],

    'performance' => [
        'css_purge' => env('CSS_PURGE_ENABLED', true),
        'asset_versioning' => env('ASSET_VERSIONING', true),
        'critical_css' => env('CRITICAL_CSS_ENABLED', true),
        'css_minification' => env('CSS_MINIFICATION', true),
    ],
];
```

#### Theme Manager Service
```php
// ✅ ThemeManager per gestione temi dinamica
class ThemeManager
{
    private string $currentTheme;
    private array $themeConfig;

    public function __construct()
    {
        $this->currentTheme = $this->resolveCurrentTheme();
        $this->themeConfig = config("themes.available.{$this->currentTheme}");
    }

    public function setTheme(string $theme): void
    {
        if (!$this->isThemeAvailable($theme)) {
            throw new ThemeNotFoundException("Theme '{$theme}' not found");
        }

        $this->currentTheme = $theme;
        $this->themeConfig = config("themes.available.{$theme}");

        // Update user preference if logged in
        if (auth()->check()) {
            auth()->user()->update(['preferred_theme' => $theme]);
        }

        // Store in session for guests
        session(['theme' => $theme]);

        // Clear compiled assets cache
        $this->clearThemeCache();
    }

    public function getCurrentTheme(): array
    {
        return array_merge($this->themeConfig, ['key' => $this->currentTheme]);
    }

    public function getAssetPath(string $asset): string
    {
        $themePath = "themes/{$this->currentTheme}";
        return mix("{$themePath}/{$asset}", "public/build");
    }

    public function getCSSPath(): string
    {
        return $this->getAssetPath($this->themeConfig['css_entry'] ?? 'app.css');
    }

    public function getJSPath(): string
    {
        return $this->getAssetPath($this->themeConfig['js_entry'] ?? 'app.js');
    }

    public function supportsFeature(string $feature): bool
    {
        return in_array($feature, $this->themeConfig['supports'] ?? []);
    }

    private function resolveCurrentTheme(): string
    {
        // Priority: User preference > Session > Config default
        if (auth()->check() && auth()->user()->preferred_theme) {
            return auth()->user()->preferred_theme;
        }

        if (session('theme')) {
            return session('theme');
        }

        return config('themes.default', 'one');
    }

    private function clearThemeCache(): void
    {
        Artisan::call('view:clear');
        Cache::tags(['theme', $this->currentTheme])->flush();
    }
}
```

### 2. Advanced Tailwind Configuration

#### Enhanced Tailwind Config per Theme "One"
```javascript
// ✅ Modules/UI/resources/views/themes/one/tailwind.config.js
const colors = require('tailwindcss/colors');

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./Modules/**/resources/views/**/*.blade.php",
    "./node_modules/flowbite/**/*.js"
  ],
  darkMode: 'class', // Enable dark mode
  theme: {
    extend: {
      colors: {
        // Healthcare-focused color palette
        primary: {
          50: '#f0f9ff',
          100: '#e0f2fe',
          200: '#bae6fd',
          300: '#7dd3fc',
          400: '#38bdf8',
          500: '#0ea5e9', // Main brand color
          600: '#0284c7',
          700: '#0369a1',
          800: '#075985',
          900: '#0c4a6e',
          950: '#082f49',
        },
        secondary: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
          950: '#020617',
        },
        success: colors.emerald,
        warning: colors.amber,
        error: colors.red,
        info: colors.blue,
        // Medical specific colors
        medical: {
          emergency: '#dc2626',
          urgent: '#ea580c',
          routine: '#059669',
          completed: '#6366f1',
        }
      },
      fontFamily: {
        sans: ['Inter var', 'Inter', 'system-ui', 'sans-serif'],
        mono: ['JetBrains Mono', 'Menlo', 'Monaco', 'monospace'],
      },
      fontSize: {
        'xs': ['0.75rem', { lineHeight: '1rem' }],
        'sm': ['0.875rem', { lineHeight: '1.25rem' }],
        'base': ['1rem', { lineHeight: '1.5rem' }],
        'lg': ['1.125rem', { lineHeight: '1.75rem' }],
        'xl': ['1.25rem', { lineHeight: '1.75rem' }],
        '2xl': ['1.5rem', { lineHeight: '2rem' }],
        '3xl': ['1.875rem', { lineHeight: '2.25rem' }],
        '4xl': ['2.25rem', { lineHeight: '2.5rem' }],
      },
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
        '128': '32rem',
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-in': 'slideIn 0.3s ease-out',
        'pulse-subtle': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideIn: {
          '0%': { transform: 'translateX(-100%)' },
          '100%': { transform: 'translateX(0)' },
        },
      },
      boxShadow: {
        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
        'medical': '0 4px 6px -1px rgba(59, 130, 246, 0.1), 0 2px 4px -1px rgba(59, 130, 246, 0.06)',
      },
    },
  },
  plugins: [
    require('flowbite/plugin'),
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/container-queries'),
    // Custom plugins
    plugin(function({ addUtilities }) {
      addUtilities({
        '.scrollbar-hide': {
          '-ms-overflow-style': 'none',
          'scrollbar-width': 'none',
          '&::-webkit-scrollbar': {
            display: 'none'
          }
        },
        '.glass': {
          'backdrop-filter': 'blur(16px) saturate(180%)',
          'background-color': 'rgba(255, 255, 255, 0.75)',
          'border': '1px solid rgba(255, 255, 255, 0.125)',
        }
      })
    })
  ],
}
```

### 3. Performance Optimizations

#### Vite Configuration ottimizzata
```javascript
// ✅ vite.config.js - Ottimizzato per themes
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Theme-specific entries
                'resources/themes/one/css/app.css',
                'resources/themes/one/js/app.js',
                'resources/themes/two/css/app.css',
                'resources/themes/two/js/app.js',
                'resources/themes/admin/css/app.css',
                'resources/themes/admin/js/app.js',
                // Common assets
                'resources/css/common.css',
                'resources/js/common.js',
            ],
            refresh: [
                'resources/views/**',
                'Modules/**/resources/views/**',
                'resources/themes/**',
            ],
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    // Split vendor libraries
                    vendor: ['alpinejs', 'flowbite'],
                    // Theme-specific chunks
                    'theme-one': ['./resources/themes/one/js/app.js'],
                    'theme-two': ['./resources/themes/two/js/app.js'],
                }
            }
        },
        cssCodeSplit: true,
        minify: 'esbuild',
        target: 'es2018',
    },
    css: {
        devSourcemap: true,
    },
    server: {
        hmr: {
            host: 'localhost',
        },
    },
});
```

#### Critical CSS Generation
```php
// ✅ Artisan command per critical CSS
class GenerateCriticalCSSCommand extends Command
{
    protected $signature = 'theme:critical-css {theme?}';
    protected $description = 'Generate critical CSS for themes';

    public function handle(): void
    {
        $theme = $this->argument('theme') ?? config('themes.default');

        if (!$this->isValidTheme($theme)) {
            $this->error("Theme '{$theme}' not found");
            return;
        }

        $this->info("Generating critical CSS for theme: {$theme}");

        $criticalCSS = $this->generateCriticalCSS($theme);

        $outputPath = public_path("build/themes/{$theme}/critical.css");
        file_put_contents($outputPath, $criticalCSS);

        $this->info("Critical CSS generated: {$outputPath}");
        $this->info("Size: " . number_format(filesize($outputPath) / 1024, 2) . " KB");
    }

    private function generateCriticalCSS(string $theme): string
    {
        // Use tools like critical or puppeteer to extract above-the-fold CSS
        return Process::run([
            'npx', 'critical',
            '--base', public_path(),
            '--src', "themes/{$theme}/index.html",
            '--css', public_path("build/themes/{$theme}/app.css"),
            '--width', '1300',
            '--height', '900',
            '--minify'
        ])->output();
    }
}
```

### 4. Dark Mode Implementation

#### Enhanced Dark Mode Support
```php
// ✅ DarkMode service
class DarkModeService
{
    public function __construct(private ThemeManager $themeManager) {}

    public function toggle(): void
    {
        $currentMode = $this->getCurrentMode();
        $newMode = $currentMode === 'dark' ? 'light' : 'dark';

        $this->setMode($newMode);
    }

    public function setMode(string $mode): void
    {
        if (!in_array($mode, ['light', 'dark', 'auto'])) {
            throw new InvalidArgumentException("Invalid mode: {$mode}");
        }

        if (auth()->check()) {
            auth()->user()->update(['dark_mode_preference' => $mode]);
        }

        session(['dark_mode' => $mode]);

        // Emit event for real-time updates
        broadcast(new ThemeChangedEvent(auth()->id(), $mode));
    }

    public function getCurrentMode(): string
    {
        // User preference > Session > System preference > Default
        if (auth()->check() && auth()->user()->dark_mode_preference) {
            return auth()->user()->dark_mode_preference;
        }

        if (session('dark_mode')) {
            return session('dark_mode');
        }

        return 'light';
    }

    public function shouldUseDarkMode(): bool
    {
        $mode = $this->getCurrentMode();

        return match($mode) {
            'dark' => true,
            'light' => false,
            'auto' => $this->isSystemDarkMode(),
            default => false
        };
    }

    private function isSystemDarkMode(): bool
    {
        // Use user agent hints or time-based logic
        $hour = now()->hour;
        return $hour < 7 || $hour > 19; // Dark between 7 PM and 7 AM
    }
}
```

### 5. Component Library Enhancement

#### Theme-Aware Component System
```php
// ✅ ThemeComponent base class
abstract class ThemeComponent extends Component
{
    use WithThemeSupport;

    protected string $componentName = '';
    protected array $themeVariants = [];

    public function render(): View
    {
        $theme = app(ThemeManager::class)->getCurrentTheme();

        // Try theme-specific view first
        $themeView = "themes.{$theme['key']}.components.{$this->componentName}";

        if (view()->exists($themeView)) {
            return view($themeView, $this->getViewData());
        }

        // Fallback to default component view
        return view("components.{$this->componentName}", $this->getViewData());
    }

    protected function getViewData(): array
    {
        return array_merge([
            'theme' => app(ThemeManager::class)->getCurrentTheme(),
            'darkMode' => app(DarkModeService::class)->shouldUseDarkMode(),
            'variant' => $this->resolveVariant(),
        ], $this->data());
    }

    protected function resolveVariant(): string
    {
        $theme = app(ThemeManager::class)->getCurrentTheme();
        return $this->themeVariants[$theme['key']] ?? 'default';
    }

    abstract protected function data(): array;
}
```

## 🔧 Correzioni e Miglioramenti Specifici

### 1. Asset Management Enhancement
```php
// ✅ Enhanced asset management
class AssetManager
{
    public function __construct(
        private ThemeManager $themeManager,
        private CacheManager $cache
    ) {}

    public function getOptimizedAssets(): array
    {
        return $this->cache->remember('theme_assets', 3600, function() {
            return $this->buildAssetManifest();
        });
    }

    private function buildAssetManifest(): array
    {
        $theme = $this->themeManager->getCurrentTheme();

        return [
            'css' => [
                'critical' => $this->getCriticalCSS($theme['key']),
                'main' => $this->getMainCSS($theme['key']),
                'async' => $this->getAsyncCSS($theme['key']),
            ],
            'js' => [
                'preload' => $this->getPreloadJS($theme['key']),
                'main' => $this->getMainJS($theme['key']),
                'defer' => $this->getDeferJS($theme['key']),
            ],
            'fonts' => $this->getFontPreloads($theme['key']),
            'icons' => $this->getIconSprite($theme['key']),
        ];
    }

    private function getCriticalCSS(string $theme): string
    {
        return mix("themes/{$theme}/critical.css");
    }
}
```

### 2. Accessibility Improvements
```css
/* ✅ Enhanced accessibility CSS */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* Focus management */
.focus-visible:focus-visible {
    @apply ring-2 ring-primary-500 ring-offset-2 ring-offset-white;
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .btn {
        @apply border-2 border-current;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
```

### 3. Performance Monitoring
```php
// ✅ Theme performance monitoring
class ThemePerformanceMonitor
{
    public function measureLoadTime(string $theme): array
    {
        $start = microtime(true);

        // Simulate theme loading
        app(ThemeManager::class)->setTheme($theme);

        $loadTime = (microtime(true) - $start) * 1000;

        return [
            'theme' => $theme,
            'load_time_ms' => round($loadTime, 2),
            'css_size_kb' => $this->getCSSSize($theme),
            'js_size_kb' => $this->getJSSize($theme),
            'total_requests' => $this->getRequestCount($theme),
            'performance_score' => $this->calculatePerformanceScore($theme)
        ];
    }

    private function calculatePerformanceScore(string $theme): int
    {
        // Scoring based on size, load time, etc.
        $cssSize = $this->getCSSSize($theme);
        $jsSize = $this->getJSSize($theme);

        $score = 100;

        // Penalize large assets
        if ($cssSize > 100) $score -= 10; // > 100KB CSS
        if ($jsSize > 200) $score -= 15;   // > 200KB JS

        return max(0, $score);
    }
}
```

## 📊 Nuovi Temi da Implementare

### 1. Healthcare Theme (Two)
```javascript
// ✅ themes/two/tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    // Medical green palette
                    500: '#10b981', // Emerald
                },
                medical: {
                    emergency: '#ef4444',
                    warning: '#f59e0b',
                    success: '#10b981',
                    info: '#3b82f6',
                }
            },
            fontFamily: {
                sans: ['Source Sans Pro', 'sans-serif'], // More medical/professional
            }
        }
    }
}
```

### 2. Admin Dashboard Theme
```javascript
// ✅ themes/admin/tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    // Professional blue-gray palette
                    500: '#6366f1', // Indigo
                },
                admin: {
                    sidebar: '#1f2937',
                    nav: '#374151',
                    content: '#f9fafb',
                }
            }
        }
    }
}
```

## 🎯 Metriche di Successo per Temi

### Performance Targets
- **CSS Bundle Size**: < 100KB dopo purge
- **JS Bundle Size**: < 200KB after minification
- **First Paint**: < 1.2 secondi
- **Largest Contentful Paint**: < 2.5 secondi
- **Cumulative Layout Shift**: < 0.1
- **Performance Score**: > 90/100

### User Experience Targets
- **Theme Switch Time**: < 300ms
- **Dark Mode Toggle**: < 200ms
- **Accessibility Score**: > 95/100
- **Mobile Lighthouse Score**: > 85/100
- **Cross-browser Compatibility**: 99%

### Development Efficiency
- **Theme Creation Time**: < 4 ore per nuovo tema
- **Component Reusability**: > 80%
- **CSS Maintainability**: Organized in modules
- **Documentation Coverage**: > 90%

---
*Documentazione aggiornata: $(date +%Y-%m-%d)*


<a id="ui-table-layout-enum-894e176edd"></a>

## ui table layout enum

Fonte `ui-table-layout-enum.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ui table layout enum"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui table layout enum"
issues: []
discussions: []
status: draft
~~~

</details>

# TableLayoutEnum - Sistema di Layout per Tabelle Filament

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che fornisce un sistema standardizzato per gestire i layout delle tabelle in Filament. Permette agli utenti di alternare tra visualizzazioni a lista e a griglia, migliorando l'esperienza utente e la flessibilità dell'interfaccia.

## Posizione e Implementazione

### File Principale
- **Posizione**: `laravel/Modules/UI/app/Enums/TableLayoutEnum.php`
- **Namespace**: `Modules\UI\Enums`
- **Tipo**: Enum con interfacce Filament

### Caratteristiche Tecniche
- **Strict Types**: `declare(strict_types=1);`
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Layout**: LIST (lista) e GRID (griglia)
- **Responsive**: Configurazione automatica per diversi dispositivi

## Funzionalità Principali

### 1. Gestione Layout
- **LIST**: Visualizzazione tradizionale a tabella con righe e colonne
- **GRID**: Visualizzazione a griglia con carte responsive
- **Toggle**: Alternanza automatica tra i due layout

### 2. Responsive Design
```php
// Configurazione responsive per GRID layout
[
    'sm' => 1,   // Mobile: 1 colonna
    'md' => 2,   // Tablet: 2 colonne
    'lg' => 3,   // Desktop piccolo: 3 colonne
    'xl' => 4,   // Desktop medio: 4 colonne
    '2xl' => 5,  // Desktop grande: 5 colonne
]
```

### 3. Traduzioni
- **File**: `laravel/Modules/UI/lang/it/table-layout.php`
- **Struttura**: Label, description, tooltip per ogni layout
- **Supporto**: Italiano, Inglese, Tedesco

## Utilizzo nelle Classi Filament

### Pattern Standard
```php
use Modules\UI\Enums\TableLayoutEnum;

class YourResourceListRecords extends XotBaseListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->actions([
                Tables\Actions\Action::make('toggleLayout')
                    ->icon($this->layout->getIcon())
                    ->action(function () {
                        $this->layout = $this->layout->toggle();
                    }),
            ]);
    }

    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }
}
```

## Metodi Principali

### `getLabel()`
Restituisce l'etichetta tradotta per l'interfaccia utente.

### `getColor()`
Assegna colori specifici per ogni layout (primary per LIST, secondary per GRID).

### `getIcon()`
Fornisce icone Heroicon per i controlli (list-bullet per LIST, squares-2x2 per GRID).

### `toggle()`
Alterna tra i due layout disponibili.

### `getTableContentGrid()`
Restituisce la configurazione responsive per il layout GRID.

### `getTableColumns()`
Seleziona le colonne appropriate in base al layout corrente.

## Best Practices

### 1. Definizione Colonne
- **List Columns**: Usare colonne standard per dati strutturati
- **Grid Columns**: Usare `Layout\Stack` per contenuti complessi
- **Separazione**: Mantenere logica separata per ogni layout

### 2. Performance
- **Lazy Loading**: Caricare colonne solo quando necessario
- **Caching**: Memorizzare il layout preferito dell'utente
- **Optimization**: Minimizzare il numero di colonne per il grid

### 3. Accessibilità
- **ARIA Labels**: Fornire etichette appropriate per screen reader
- **Keyboard Navigation**: Supportare navigazione da tastiera
- **Focus Management**: Gestire correttamente il focus

## Regole Critiche

### 1. Estensione Classi
- **SEMPRE** estendere `XotBaseListRecords` invece di `ListRecords`
- **MAI** estendere direttamente classi Filament

### 2. Traduzioni
- **SEMPRE** usare file di traduzione invece di `->label()`
- **SEMPRE** struttura espansa per tutti i campi
- **SEMPRE** sincronizzare tra lingue IT/EN/DE

### 3. Type Safety
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** tipi espliciti per metodi e proprietà
- **SEMPRE** PHPDoc completo

## Troubleshooting

### Problemi Comuni

1. **Layout non cambia**:
   - Verificare che il metodo `toggle()` sia chiamato
   - Controllare che il componente sia reattivo

2. **Colonne non si aggiornano**:
   - Verificare che `getTableColumns()` riceva i parametri corretti
   - Controllare che le colonne siano definite per entrambi i layout

3. **Responsive non funziona**:
   - Verificare che `getTableContentGrid()` restituisca la configurazione corretta
   - Controllare che il CSS sia caricato

## Collegamenti

- [Documentazione Completa TableLayoutEnum](../../laravel/modules/ui/docs/table-layout-enum-complete-guide.md)
- [Modulo UI](../../laravel/modules/ui/docs/readme.md)
- [Enum Standards](enum_standards.md)
- [Filament Best Practices](filament-widget-best-practices.md)

## Ultimo Aggiornamento
[DATE] - Documentazione TableLayoutEnum nella root docs


<a id="vscode-filament-extension-0bdaf94e17"></a>

## vscode filament extension

Fonte `vscode-filament-extension.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode filament extension"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode filament extension"
issues: []
discussions: []
status: draft
~~~

</details>

# VSCode Filament Extension (doonfrs.vscode-filament)

## Cos'è
Estensione per Visual Studio Code che fornisce **syntax highlighting** e **autocompletamento intelligente** per i componenti UI di Laravel Filament nei file Blade.

---
## Funzionalità principali
- **Autocompletamento dei componenti**: suggerisce tutti i componenti Filament disponibili (UI, Action, Form, Table) mentre si scrive nei file Blade.
- **Autocompletamento degli attributi**: mostra gli attributi disponibili per ciascun componente.
- **Autocompletamento dei valori**: suggerisce valori validi per determinati attributi (es. varianti, size, color).
- **Icon System Autocompletion**: suggerisce i nomi delle icone Filament quando si usano attributi relativi alle icone.
- **Syntax Highlighting**: evidenzia la sintassi Blade specifica dei componenti Filament.

---

## Componenti supportati
- **UI Components**
- **Action Components**
- **Form Components**
- **Table Components**

---

## Esempi d'uso
```blade
<x-filament::button label="Salva" color="primary" />
<x-filament::icon name="heroicon-o-user" />
```

Durante la digitazione di `<x-filament::`, l'estensione suggerisce i componenti e completa automaticamente attributi e valori.

---

## Installazione
- **Marketplace**: Cerca "Filament" su [VS Code Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament) e installa l'estensione.
- **Terminale**:
  ```sh
  code --install-extension doonfrs.vscode-filament
  ```

---

## Analisi e Consigli di Configurazione

L'estensione **doonfrs.vscode-filament** migliora notevolmente lo sviluppo Filament in VSCode offrendo:

- Autocompletamento intelligente di **componenti**, **attributi** e **valori** direttamente in Blade e PHP.
- Suggerimenti per **icon** e **varianti**, evitando errori di metodo non supportato.
- Evidenziazione della sintassi specifica Filament.

**Raccomandazioni di configurazione**:

```jsonc
// .vscode/settings.json
{
  "doonfrs.vscode-filament.enable": true,
  "doonfrs.vscode-filament.fileExtensions": [".blade.php", ".php"],
  "doonfrs.vscode-filament.searchPaths": [
    "app/Filament/Resources",
    "Modules/*/app/Filament/Resources",
    "resources/views",
    "Modules/*/resources/views"
  ]
}
```

- Aggiungere i percorsi dei moduli personalizzati per includere risorse e componenti custom.
- Verificare la compatibilità con le versioni di Filament e aggiornare l’estensione regolarmente.
- Utilizzare l'autocomplete per evitare l’uso di metodi non esistenti (es. `->prefixIcon()` su FileUpload).

**Vantaggi**:

- Riduzione di errori di battitura e di API incompatibili.
- Maggiore velocità nello sviluppo di UI Filament.
- Allineamento con le convenzioni di progetto (naming, namespace, metodi supportati).

**Limiti**:

- Può non riconoscere plugin Filament personalizzati non registrati.
- Richiede una buona configurazione di `searchPaths` per progetti modulati.

---

## Best Practice
- Consigliata per chi sviluppa UI Blade con Filament: velocizza la scrittura, riduce errori di sintassi e omissioni di attributi.
- Utile per scoprire rapidamente le opzioni disponibili di ogni componente.
- Favorisce la standardizzazione dei componenti UI nei progetti Laravel.

---

## Limitazioni e note
- L'autocompletamento è disponibile solo nei file Blade (`.blade.php`).
- Alcuni componenti personalizzati potrebbero non essere riconosciuti se non seguono la convenzione Filament.
- Verifica sempre la documentazione ufficiale Filament per API avanzate.

---

## Link utili
- [Estensione su VSCode Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament)
- [Repository GitHub](https://github.com/doonfrs/vscode-filament)
- [Documentazione Filament](https://filamentphp.com/docs)

---

## Aggiornamenti
Per segnalare bug o suggerire miglioramenti, usa la [pagina GitHub dell'estensione](https://github.com/doonfrs/vscode-filament).
# VSCode Filament Extension (doonfrs.vscode-filament)

## Cos'è
Estensione per Visual Studio Code che fornisce **syntax highlighting** e **autocompletamento intelligente** per i componenti UI di Laravel Filament nei file Blade.

---

## Funzionalità principali
- **Autocompletamento dei componenti**: suggerisce tutti i componenti Filament disponibili (UI, Action, Form, Table) mentre si scrive nei file Blade.
- **Autocompletamento degli attributi**: mostra gli attributi disponibili per ciascun componente.
- **Autocompletamento dei valori**: suggerisce valori validi per determinati attributi (es. varianti, size, color).
- **Icon System Autocompletion**: suggerisce i nomi delle icone Filament quando si usano attributi relativi alle icone.
- **Syntax Highlighting**: evidenzia la sintassi Blade specifica dei componenti Filament.

---

## Componenti supportati
- **UI Components**
- **Action Components**
- **Form Components**
- **Table Components**

---

## Esempi d'uso
```blade
<x-filament::button label="Salva" color="primary" />
<x-filament::icon name="heroicon-o-user" />
```

Durante la digitazione di `<x-filament::`, l'estensione suggerisce i componenti e completa automaticamente attributi e valori.

---

## Installazione
- **Marketplace**: Cerca "Filament" su [VS Code Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament) e installa l'estensione.
- **Terminale**:
  ```sh
  code --install-extension doonfrs.vscode-filament
  ```

---

## Analisi e Consigli di Configurazione

L'estensione **doonfrs.vscode-filament** migliora notevolmente lo sviluppo Filament in VSCode offrendo:

- Autocompletamento intelligente di **componenti**, **attributi** e **valori** direttamente in Blade e PHP.
- Suggerimenti per **icon** e **varianti**, evitando errori di metodo non supportato.
- Evidenziazione della sintassi specifica Filament.

**Raccomandazioni di configurazione**:

```jsonc
// .vscode/settings.json
{
  "doonfrs.vscode-filament.enable": true,
  "doonfrs.vscode-filament.fileExtensions": [".blade.php", ".php"],
  "doonfrs.vscode-filament.searchPaths": [
    "app/Filament/Resources",
    "Modules/*/app/Filament/Resources",
    "resources/views",
    "Modules/*/resources/views"
  ]
}
```

- Aggiungere i percorsi dei moduli personalizzati per includere risorse e componenti custom.
- Verificare la compatibilità con le versioni di Filament e aggiornare l’estensione regolarmente.
- Utilizzare l'autocomplete per evitare l’uso di metodi non esistenti (es. `->prefixIcon()` su FileUpload).

**Vantaggi**:

- Riduzione di errori di battitura e di API incompatibili.
- Maggiore velocità nello sviluppo di UI Filament.
- Allineamento con le convenzioni di progetto (naming, namespace, metodi supportati).

**Limiti**:

- Può non riconoscere plugin Filament personalizzati non registrati.
- Richiede una buona configurazione di `searchPaths` per progetti modulati.

---

## Best Practice
- Consigliata per chi sviluppa UI Blade con Filament: velocizza la scrittura, riduce errori di sintassi e omissioni di attributi.
- Utile per scoprire rapidamente le opzioni disponibili di ogni componente.
- Favorisce la standardizzazione dei componenti UI nei progetti Laravel.

---

## Limitazioni e note
- L'autocompletamento è disponibile solo nei file Blade (`.blade.php`).
- Alcuni componenti personalizzati potrebbero non essere riconosciuti se non seguono la convenzione Filament.
- Verifica sempre la documentazione ufficiale Filament per API avanzate.

---

## Link utili
- [Estensione su VSCode Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament)
- [Repository GitHub](https://github.com/doonfrs/vscode-filament)
- [Documentazione Filament](https://filamentphp.com/docs)

---

## Aggiornamenti
Per segnalare bug o suggerire miglioramenti, usa la [pagina GitHub dell'estensione](https://github.com/doonfrs/vscode-filament).


<a id="vscode-filament-plugin-08da23b1a0"></a>

## vscode filament plugin

Fonte `vscode-filament-plugin.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode filament plugin"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode filament plugin"
issues: []
discussions: []
status: draft
~~~

</details>

# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')
    ->required()
    ->maxLength(255)

// Digita 'fil-select' e premi Tab
Select::make('status')
    ->options([
        'draft' => 'Draft',
        'published' => 'Published'
    ])
    ->required()

// Digita 'fil-date' e premi Tab
DatePicker::make('published_at')
    ->format('Y-m-d')
    ->required()
```

### 2. Snippet per Table Columns
```php
// Digita 'fil-col-text' e premi Tab
TextColumn::make('title')
    ->searchable()
    ->sortable()

// Digita 'fil-col-bool' e premi Tab
IconColumn::make('is_published')
    ->boolean()
    ->sortable()
```

### 3. Snippet per Actions
```php
// Digita 'fil-action' e premi Tab
Action::make('approve')
    ->label('Approve')
    ->requiresConfirmation()
    ->action(fn () => $this->approve())

// Digita 'fil-bulk' e premi Tab
BulkAction::make('delete')
    ->label('Delete Selected')
    ->requiresConfirmation()
    ->action(fn (Collection $records) => $records->each->delete())
```

## Best Practices

### 1. Organizzazione Form
```php
// Raggruppa campi correlati
Section::make('Personal Information')
    ->schema([
        $this->getPersonalInfoFields(),    // ✅ Metodo separato
        $this->getContactFields(),         // ✅ Metodo separato
    ])

// Invece di
Section::make('Personal Information')      // ❌ Troppi campi inline
    ->schema([
        TextInput::make('name'),
        TextInput::make('email'),
        TextInput::make('phone'),
        // ... altri 10 campi
    ])
```

### 2. Validazione
```php
// Usa i metodi di validazione suggeriti
TextInput::make('email')
    ->email()                // ✅ Validazione specifica
    ->required()
    ->unique(ignoreRecord: true)

// Invece di
TextInput::make('email')    // ❌ Validazione generica
    ->rules(['email', 'required', 'unique:users,email'])
```

### 3. Relazioni
```php
// Usa i metodi relationship suggeriti
Select::make('category_id')
    ->relationship('category', 'name')  // ✅ Metodo relationship
    ->searchable()
    ->preload()

// Invece di
Select::make('category_id')            // ❌ Query manuale
    ->options(Category::pluck('name', 'id'))
```

## Scorciatoie da Tastiera

| Scorciatoia | Descrizione |
|-------------|-------------|
| `fil-text→` | TextInput component |
| `fil-select→` | Select component |
| `fil-date→` | DatePicker component |
| `fil-col→` | Table Column |
| `fil-action→` | Action |
| `fil-bulk→` | Bulk Action |
| `fil-section→` | Form Section |
| `fil-grid→` | Grid Layout |
| `fil-card→` | Card Layout |

## Validazione in Tempo Reale

Il plugin fornisce:
- Evidenziazione errori sintassi
- Suggerimenti metodi disponibili
- Validazione tipi di dati
- Controllo namespace

## Integrazione con il Nostro Workflow

### 1. Convenzioni di Naming
```php
// Il plugin suggerisce i nostri prefissi standard
TextInput::make('full_name')    // ✅ Naming convention corretta
    ->required()

TextInput::make('nome')         // ❌ Non segue convenzioni
    ->required()
```

### 2. Struttura Form
```php
// Organizzazione suggerita per i nostri form
Forms\Components\Wizard::make([
    $this->getPersonalInfoStep(),     // ✅ Metodi separati per step
    $this->getContactsStep(),
])
->skippable(false)
```

### 3. Traduzioni
```php
// Supporto per il nostro sistema di traduzioni
TextInput::make('full_name')
    // Il plugin suggerisce l'uso di trans()
    ->placeholder(trans("$prefix.fields.full_name.placeholder"))
```

## Configurazione Raccomandata

```json
// .vscode/settings.json
{
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top"
}
```

## Troubleshooting

### Problemi Comuni

1. **Snippet non funzionano**
   - Verifica che il file sia riconosciuto come PHP
   - Controlla che i suggerimenti snippet siano abilitati
   - Riavvia VSCode

2. **Validazione non funziona**
   - Verifica che intelephense sia installato
   - Controlla che il workspace sia trusted
   - Aggiorna il plugin

3. **Autocompletamento lento**
   - Riduci la dimensione del workspace
   - Aumenta la memoria disponibile per VSCode
   - Disabilita temporaneamente altre estensioni

## Collegamenti
- [Form Components](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Naming Conventions](raccolta-funzionalita-parte-a.md#naming-conventions-1ba644c058)
- [Translation System](../../lang/docs/translation-system.md)

## Vedi Anche
- [VSCode PHP Setup](raccolta-strumenti.md#vscode-php-setup-ae5ebe2ec6)
- [Development Tools](development-tools.md)
- [Filament Documentation](https://filamentphp.com/docs)
# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')
    ->required()
    ->maxLength(255)

// Digita 'fil-select' e premi Tab
Select::make('status')
    ->options([
        'draft' => 'Draft',
        'published' => 'Published'
    ])
    ->required()

// Digita 'fil-date' e premi Tab
DatePicker::make('published_at')
    ->format('Y-m-d')
    ->required()
```

### 2. Snippet per Table Columns
```php
// Digita 'fil-col-text' e premi Tab
TextColumn::make('title')
    ->searchable()
    ->sortable()

// Digita 'fil-col-bool' e premi Tab
IconColumn::make('is_published')
    ->boolean()
    ->sortable()
```

### 3. Snippet per Actions
```php
// Digita 'fil-action' e premi Tab
Action::make('approve')
    ->label('Approve')
    ->requiresConfirmation()
    ->action(fn () => $this->approve())

// Digita 'fil-bulk' e premi Tab
BulkAction::make('delete')
    ->label('Delete Selected')
    ->requiresConfirmation()
    ->action(fn (Collection $records) => $records->each->delete())
```

## Best Practices

### 1. Organizzazione Form
```php
// Raggruppa campi correlati
Section::make('Personal Information')
    ->schema([
        $this->getPersonalInfoFields(),    // ✅ Metodo separato
        $this->getContactFields(),         // ✅ Metodo separato
    ])

// Invece di
Section::make('Personal Information')      // ❌ Troppi campi inline
    ->schema([
        TextInput::make('name'),
        TextInput::make('email'),
        TextInput::make('phone'),
        // ... altri 10 campi
    ])
```

### 2. Validazione
```php
// Usa i metodi di validazione suggeriti
TextInput::make('email')
    ->email()                // ✅ Validazione specifica
    ->required()
    ->unique(ignoreRecord: true)

// Invece di
TextInput::make('email')    // ❌ Validazione generica
    ->rules(['email', 'required', 'unique:users,email'])
```

### 3. Relazioni
```php
// Usa i metodi relationship suggeriti
Select::make('category_id')
    ->relationship('category', 'name')  // ✅ Metodo relationship
    ->searchable()
    ->preload()

// Invece di
Select::make('category_id')            // ❌ Query manuale
    ->options(Category::pluck('name', 'id'))
```

## Scorciatoie da Tastiera

| Scorciatoia | Descrizione |
|-------------|-------------|
| `fil-text→` | TextInput component |
| `fil-select→` | Select component |
| `fil-date→` | DatePicker component |
| `fil-col→` | Table Column |
| `fil-action→` | Action |
| `fil-bulk→` | Bulk Action |
| `fil-section→` | Form Section |
| `fil-grid→` | Grid Layout |
| `fil-card→` | Card Layout |

## Validazione in Tempo Reale

Il plugin fornisce:
- Evidenziazione errori sintassi
- Suggerimenti metodi disponibili
- Validazione tipi di dati
- Controllo namespace

## Integrazione con il Nostro Workflow

### 1. Convenzioni di Naming
```php
// Il plugin suggerisce i nostri prefissi standard
TextInput::make('full_name')    // ✅ Naming convention corretta
    ->required()

TextInput::make('nome')         // ❌ Non segue convenzioni
    ->required()
```

### 2. Struttura Form
```php
// Organizzazione suggerita per i nostri form
Forms\Components\Wizard::make([
    $this->getPersonalInfoStep(),     // ✅ Metodi separati per step
    $this->getContactsStep(),
])
->skippable(false)
```

### 3. Traduzioni
```php
// Supporto per il nostro sistema di traduzioni
TextInput::make('full_name')
    // Il plugin suggerisce l'uso di trans()
    ->placeholder(trans("$prefix.fields.full_name.placeholder"))
```

## Configurazione Raccomandata

```json
// .vscode/settings.json
{
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top"
}
```

## Troubleshooting

### Problemi Comuni

1. **Snippet non funzionano**
   - Verifica che il file sia riconosciuto come PHP
   - Controlla che i suggerimenti snippet siano abilitati
   - Riavvia VSCode

2. **Validazione non funziona**
   - Verifica che intelephense sia installato
   - Controlla che il workspace sia trusted
   - Aggiorna il plugin

3. **Autocompletamento lento**
   - Riduci la dimensione del workspace
   - Aumenta la memoria disponibile per VSCode
   - Disabilita temporaneamente altre estensioni

## Collegamenti
- [Form Components](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Naming Conventions](raccolta-funzionalita-parte-a.md#naming-conventions-1ba644c058)
- [Translation System](../../lang/project_docs/translation-system.md)
- [Translation System](../../lang/project_docs/translation-system.md)
- [Translation System](../../lang/project_docs/translation-system.md)

## Vedi Anche
- [VSCode PHP Setup](raccolta-strumenti.md#vscode-php-setup-ae5ebe2ec6)
- [Development Tools](development-tools.md)
- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)


<a id="vscode-filament-extension-0a399e38b1"></a>

## vscode filament extension

Fonte `vscode_filament_extension.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode filament extension"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode filament extension"
issues: []
discussions: []
status: draft
~~~

</details>

# VSCode Filament Extension (doonfrs.vscode-filament)

## Cos'è
Estensione per Visual Studio Code che fornisce **syntax highlighting** e **autocompletamento intelligente** per i componenti UI di Laravel Filament nei file Blade.

---
## Funzionalità principali
- **Autocompletamento dei componenti**: suggerisce tutti i componenti Filament disponibili (UI, Action, Form, Table) mentre si scrive nei file Blade.
- **Autocompletamento degli attributi**: mostra gli attributi disponibili per ciascun componente.
- **Autocompletamento dei valori**: suggerisce valori validi per determinati attributi (es. varianti, size, color).
- **Icon System Autocompletion**: suggerisce i nomi delle icone Filament quando si usano attributi relativi alle icone.
- **Syntax Highlighting**: evidenzia la sintassi Blade specifica dei componenti Filament.

---

## Componenti supportati
- **UI Components**
- **Action Components**
- **Form Components**
- **Table Components**

---

## Esempi d'uso
```blade
<x-filament::button label="Salva" color="primary" />
<x-filament::icon name="heroicon-o-user" />
```

Durante la digitazione di `<x-filament::`, l'estensione suggerisce i componenti e completa automaticamente attributi e valori.

---

## Installazione
- **Marketplace**: Cerca "Filament" su [VS Code Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament) e installa l'estensione.
- **Terminale**:
  ```sh
  code --install-extension doonfrs.vscode-filament
  ```

---

## Analisi e Consigli di Configurazione

L'estensione **doonfrs.vscode-filament** migliora notevolmente lo sviluppo Filament in VSCode offrendo:

- Autocompletamento intelligente di **componenti**, **attributi** e **valori** direttamente in Blade e PHP.
- Suggerimenti per **icon** e **varianti**, evitando errori di metodo non supportato.
- Evidenziazione della sintassi specifica Filament.

**Raccomandazioni di configurazione**:

```jsonc
// .vscode/settings.json
{
  "doonfrs.vscode-filament.enable": true,
  "doonfrs.vscode-filament.fileExtensions": [".blade.php", ".php"],
  "doonfrs.vscode-filament.searchPaths": [
    "app/Filament/Resources",
    "Modules/*/app/Filament/Resources",
    "resources/views",
    "Modules/*/resources/views"
  ]
}
```

- Aggiungere i percorsi dei moduli personalizzati per includere risorse e componenti custom.
- Verificare la compatibilità con le versioni di Filament e aggiornare l’estensione regolarmente.
- Utilizzare l'autocomplete per evitare l’uso di metodi non esistenti (es. `->prefixIcon()` su FileUpload).

**Vantaggi**:

- Riduzione di errori di battitura e di API incompatibili.
- Maggiore velocità nello sviluppo di UI Filament.
- Allineamento con le convenzioni di progetto (naming, namespace, metodi supportati).

**Limiti**:

- Può non riconoscere plugin Filament personalizzati non registrati.
- Richiede una buona configurazione di `searchPaths` per progetti modulati.

---

## Best Practice
- Consigliata per chi sviluppa UI Blade con Filament: velocizza la scrittura, riduce errori di sintassi e omissioni di attributi.
- Utile per scoprire rapidamente le opzioni disponibili di ogni componente.
- Favorisce la standardizzazione dei componenti UI nei progetti Laravel.

---

## Limitazioni e note
- L'autocompletamento è disponibile solo nei file Blade (`.blade.php`).
- Alcuni componenti personalizzati potrebbero non essere riconosciuti se non seguono la convenzione Filament.
- Verifica sempre la documentazione ufficiale Filament per API avanzate.

---

## Link utili
- [Estensione su VSCode Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament)
- [Repository GitHub](https://github.com/doonfrs/vscode-filament)
- [Documentazione Filament](https://filamentphp.com/docs)

---

## Aggiornamenti
Per segnalare bug o suggerire miglioramenti, usa la [pagina GitHub dell'estensione](https://github.com/doonfrs/vscode-filament).


<a id="vscode-filament-plugin-26ca47461d"></a>

## vscode filament plugin

Fonte `vscode_filament_plugin.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode filament plugin"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode filament plugin"
issues: []
discussions: []
status: draft
~~~

</details>

# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')
    ->required()
    ->maxLength(255)

// Digita 'fil-select' e premi Tab
Select::make('status')
    ->options([
        'draft' => 'Draft',
        'published' => 'Published'
    ])
    ->required()

// Digita 'fil-date' e premi Tab
DatePicker::make('published_at')
    ->format('Y-m-d')
    ->required()
```

### 2. Snippet per Table Columns
```php
// Digita 'fil-col-text' e premi Tab
TextColumn::make('title')
    ->searchable()
    ->sortable()

// Digita 'fil-col-bool' e premi Tab
IconColumn::make('is_published')
    ->boolean()
    ->sortable()
```

### 3. Snippet per Actions
```php
// Digita 'fil-action' e premi Tab
Action::make('approve')
    ->label('Approve')
    ->requiresConfirmation()
    ->action(fn () => $this->approve())

// Digita 'fil-bulk' e premi Tab
BulkAction::make('delete')
    ->label('Delete Selected')
    ->requiresConfirmation()
    ->action(fn (Collection $records) => $records->each->delete())
```

## Best Practices

### 1. Organizzazione Form
```php
// Raggruppa campi correlati
Section::make('Personal Information')
    ->schema([
        $this->getPersonalInfoFields(),    // ✅ Metodo separato
        $this->getContactFields(),         // ✅ Metodo separato
    ])

// Invece di
Section::make('Personal Information')      // ❌ Troppi campi inline
    ->schema([
        TextInput::make('name'),
        TextInput::make('email'),
        TextInput::make('phone'),
        // ... altri 10 campi
    ])
```

### 2. Validazione
```php
// Usa i metodi di validazione suggeriti
TextInput::make('email')
    ->email()                // ✅ Validazione specifica
    ->required()
    ->unique(ignoreRecord: true)

// Invece di
TextInput::make('email')    // ❌ Validazione generica
    ->rules(['email', 'required', 'unique:users,email'])
```

### 3. Relazioni
```php
// Usa i metodi relationship suggeriti
Select::make('category_id')
    ->relationship('category', 'name')  // ✅ Metodo relationship
    ->searchable()
    ->preload()

// Invece di
Select::make('category_id')            // ❌ Query manuale
    ->options(Category::pluck('name', 'id'))
```

## Scorciatoie da Tastiera

| Scorciatoia | Descrizione |
|-------------|-------------|
| `fil-text→` | TextInput component |
| `fil-select→` | Select component |
| `fil-date→` | DatePicker component |
| `fil-col→` | Table Column |
| `fil-action→` | Action |
| `fil-bulk→` | Bulk Action |
| `fil-section→` | Form Section |
| `fil-grid→` | Grid Layout |
| `fil-card→` | Card Layout |

## Validazione in Tempo Reale

Il plugin fornisce:
- Evidenziazione errori sintassi
- Suggerimenti metodi disponibili
- Validazione tipi di dati
- Controllo namespace

## Integrazione con il Nostro Workflow

### 1. Convenzioni di Naming
```php
// Il plugin suggerisce i nostri prefissi standard
TextInput::make('full_name')    // ✅ Naming convention corretta
    ->required()

TextInput::make('nome')         // ❌ Non segue convenzioni
    ->required()
```

### 2. Struttura Form
```php
// Organizzazione suggerita per i nostri form
Forms\Components\Wizard::make([
    $this->getPersonalInfoStep(),     // ✅ Metodi separati per step
    $this->getContactsStep(),
])
->skippable(false)
```

### 3. Traduzioni
```php
// Supporto per il nostro sistema di traduzioni
TextInput::make('full_name')
    // Il plugin suggerisce l'uso di trans()
    ->placeholder(trans("$prefix.fields.full_name.placeholder"))
```

## Configurazione Raccomandata

```json
// .vscode/settings.json
{
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top"
}
```

## Troubleshooting

### Problemi Comuni

1. **Snippet non funzionano**
   - Verifica che il file sia riconosciuto come PHP
   - Controlla che i suggerimenti snippet siano abilitati
   - Riavvia VSCode

2. **Validazione non funziona**
   - Verifica che intelephense sia installato
   - Controlla che il workspace sia trusted
   - Aggiorna il plugin

3. **Autocompletamento lento**
   - Riduci la dimensione del workspace
   - Aumenta la memoria disponibile per VSCode
   - Disabilita temporaneamente altre estensioni

## Collegamenti
- [Form Components](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Naming Conventions](raccolta-funzionalita-parte-a.md#naming-conventions-1ba644c058)
- [Translation System](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-f.md#translation-system-6bb113d2e4)

## Vedi Anche
- [VSCode PHP Setup](raccolta-strumenti.md#vscode-php-setup-ae5ebe2ec6)
- [Development Tools](development-tools.md)


<a id="widget-optimization-fd62187f94"></a>

## Ottimizzazioni Widget - Modulo UI

Fonte `widget_optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ottimizzazioni Widget - Modulo UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "ottimizzazioni widget - modulo ui ui"
~~~

</details>

# Ottimizzazioni Widget - Modulo UI

## Panoramica
Il modulo UI contiene diversi widget che possono essere ottimizzati seguendo i principi DRY + KISS. Questo documento identifica le opportunità specifiche e propone soluzioni concrete.

## 🚨 Widget Non Standardizzati Identificati

### 1. StatsOverviewWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\StatsOverviewWidget as BaseWidget` invece di usare XotBase.

**Codice Attuale**:
```php
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unique views', '192.1k'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
```

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

class StatsOverviewWidget extends XotBaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unique views', '192.1k'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
```

### 2. TestWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/TestWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\Widget as BaseWidget` invece di usare XotBase.

**Codice Attuale**:
```php
use Filament\Widgets\Widget as BaseWidget;

class TestWidget extends BaseWidget
{
    public array $widgets = [];
    protected static string $view = 'ui::filament.widgets.test-widget';
}
```

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class TestWidget extends XotBaseWidget
{
    public array $widgets = [];
    protected static string $view = 'ui::filament.widgets.test-widget';
}
```

### 3. HeroWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/HeroWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\Widget as BaseWidget` invece di usare XotBase.

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class HeroWidget extends XotBaseWidget
{
    // Implementazione esistente
}
```

## 🔧 Widget Base Standardizzati da Creare

### 1. UIBaseStatsWidget

**Scopo**: Widget base per tutte le statistiche UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

abstract class UIBaseStatsWidget extends XotBaseStatsOverviewWidget
{
    protected static ?int $sort = 0;
    protected static ?string $pollingInterval = null;
    protected static ?bool $isLazyLoaded = true;

    // Configurazioni comuni per tutti i widget di statistiche UI
    protected static function getDefaultStats(): array
    {
        return [
            // Statistiche di default
        ];
    }

    // Metodi helper comuni
    protected function formatNumber(int|float $number): string
    {
        return number_format($number);
    }

    protected function formatPercentage(int|float $percentage): string
    {
        return number_format($percentage, 1) . '%';
    }
}
```

### 2. UIBaseTestWidget

**Scopo**: Widget base per tutti i widget di test UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseWidget;

abstract class UIBaseTestWidget extends XotBaseWidget
{
    protected static string $view = 'ui::filament.widgets.base-test';
    protected static ?bool $isLazyLoaded = true;
    protected static ?string $pollingInterval = null;

    // Configurazioni comuni per tutti i widget di test UI
    public array $widgets = [];

    // Metodi helper comuni
    protected function getTestData(): array
    {
        return [
            'timestamp' => now()->toISOString(),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
        ];
    }
}
```

### 3. UIBaseChartWidget

**Scopo**: Widget base per tutti i grafici UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

abstract class UIBaseChartWidget extends XotBaseChartWidget
{
    protected static ?string $heading = null;
    protected static ?string $description = null;
    protected static ?string $pollingInterval = null;

    // Configurazioni comuni per tutti i grafici UI
    protected function getDefaultChartOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
            ],
        ];
    }

    // Metodi helper comuni
    protected function formatChartData(array $data): array
    {
        // Formattazione comune per i dati dei grafici
        return $data;
    }
}
```

## 📊 Impatto delle Ottimizzazioni

### File da Modificare
- **StatsOverviewWidget**: Migrazione a XotBaseStatsOverviewWidget
- **TestWidget**: Migrazione a XotBaseWidget
- **HeroWidget**: Migrazione a XotBaseWidget
- **Altri widget**: Migrazione ai widget base appropriati

### Benefici
- **Standardizzazione**: Tutti i widget seguono lo stesso pattern
- **Manutenzione**: Logica comune centralizzata
- **Consistenza**: Comportamento uniforme tra widget
- **Estensibilità**: Facile aggiungere nuovi widget

## 🚀 Piano di Implementazione

### Fase 1: Creazione Widget Base (Giorno 1-2)
1. Creare `UIBaseStatsWidget`
2. Creare `UIBaseTestWidget`
3. Creare `UIBaseChartWidget`
4. Testare widget base

### Fase 2: Migrazione Widget Esistenti (Giorno 3-4)
1. Migrare `StatsOverviewWidget`
2. Migrare `TestWidget`
3. Migrare `HeroWidget`
4. Testare funzionalità

### Fase 3: Aggiornamento Documentazione (Giorno 5)
1. Aggiornare documentazione widget
2. Creare esempi di utilizzo
3. Aggiornare linee guida sviluppo

## 📝 Esempi di Utilizzo

### Widget di Statistiche Standard
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

class UserStatsWidget extends UIBaseStatsWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->color('success'),
            Stat::make('Active Users', User::where('active', true)->count())
                ->description('Currently active')
                ->color('info'),
            Stat::make('New Users', User::whereDate('created_at', today())->count())
                ->description('Today\'s registrations')
                ->color('warning'),
        ];
    }
}
```

### Widget di Test Standard
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

class SystemTestWidget extends UIBaseTestWidget
{
    protected static string $view = 'ui::filament.widgets.system-test';

    public function getViewData(): array
    {
        return array_merge(
            parent::getTestData(),
            [
                'system_info' => $this->getSystemInfo(),
                'database_status' => $this->getDatabaseStatus(),
            ]
        );
    }

    private function getSystemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'memory_usage' => memory_get_usage(true),
        ];
    }

    private function getDatabaseStatus(): array
    {
        try {
            \DB::connection()->getPdo();
            return ['status' => 'connected', 'error' => null];
        } catch (\Exception $e) {
            return ['status' => 'disconnected', 'error' => $e->getMessage()];
        }
    }
}
```

## ⚠️ Considerazioni Importanti

### Compatibilità
- **Retrocompatibilità**: I widget esistenti continueranno a funzionare
- **Breaking Changes**: Nessun breaking change per gli utilizzatori
- **Migrazione Graduale**: Possibilità di migrare un widget alla volta

### Performance
- **Lazy Loading**: Tutti i widget base supportano lazy loading
- **Polling**: Configurazione flessibile per aggiornamenti automatici
- **Caching**: Supporto per caching integrato

### Testing
- **Unit Tests**: Test per tutti i widget base
- **Integration Tests**: Test per l'integrazione con Filament
- **Regression Tests**: Test per verificare funzionalità esistenti

## 🔗 Collegamenti Correlati

- [XotBase Patterns](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#optimization-opportunities-17e0d1c850)
- [UI Components](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Development Guidelines](development-guidelines.md)
- [Testing Strategy](testing-strategy.md)

---

*Ultimo aggiornamento: Giugno 2025*
*Autore: Analisi Automatica del Progetto*


<a id="widgets-dfeec5104e"></a>

## widgets

Fonte `widgets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "widgets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "widgets"
issues: []
discussions: []
status: draft
~~~

</details>

https://ahmedash.dev/blog/laravel-core-bits/volt-live-users-stats/


<a id="custom-theme-17cd09ca4d"></a>

## custom theme

Fonte `wiki/_integration/custom_theme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom theme"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom theme"
issues: []
discussions: []
status: draft
~~~

</details>

# custom_theme

<!-- Contenuto migrato da _docs/custom_theme.txt -->

https://blog.jpat.dev/build-custom-components-inside-a-filament-v3-panel-with-livewire-and-tailwindcss


php artisan make:filament-theme admin

add resources/css/filament/admin/theme.css entry to vite.config.js

in app/Providers/Filament/AdminPanelProvider.php
->viteTheme('resources/css/filament/admin/theme.css')


<a id="tailwind-themes-16f115f6fc"></a>

## tailwind themes

Fonte `wiki/_integration/tailwind_themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "tailwind themes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "tailwind themes"
issues: []
discussions: []
status: draft
~~~

</details>

# tailwind_themes

<!-- Contenuto migrato da _docs/tailwind_themes.txt -->

https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo

https://merakiui.com/


<a id="widgets-5710badf32"></a>

## widgets

Fonte `wiki/_integration/widgets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "widgets"
type: concept
tags: [widgets]
created: 2026-07-14
updated: 2026-07-14
qmd: "widgets widgets"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider-1.md"
  - "./carousel-slider.md"
  - "./chunk.md"
  - "./ci.md"
  - "./custom-firm-fields-1.md"
  - "./custom-firm-fields.md"
status: draft
~~~

</details>

# widgets

<!-- Contenuto migrato da _docs/widgets.txt -->

https://ahmedash.dev/blog/laravel-core-bits/volt-live-users-stats/


<a id="filament-first-blade-canonical-4b80b281bb"></a>

## UI — Filament Blade canonical (modulo UI)

Fonte `wiki/concepts/filament-first-blade-canonical.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui wiki concepts filament first blade canonical md"
title: "UI — Filament Blade canonical (modulo UI)"
type: concept
status: active
created: 2026-05-28
tags: [filament, ui, blade]
related:
  - ../../../../../../docs/wiki/rules/filament-first-rule.md
  - ../../../../Cms/docs/filament-components-2.md
~~~

</details>

# UI — Filament Blade canonical

Il modulo **UI** documenta l’uso dei componenti Blade Filament condivisi tra temi e moduli.

## Regola

Leggere prima [filament-first-rule.md](../../../../../../docs/wiki/rules/filament-first-rule.md) (Rule 019). Il file [filament-components-2.md](../../../../Cms/docs/filament-components-2.md) elenca mapping tag → anti-pattern.

## Filament 5

- Overview: https://filamentphp.com/docs/5.x/components/overview
- Tabs: https://filamentphp.com/docs/5.x/components/tabs

## Non duplicare

I file in `Themes/docs/shared-components/` restano storici CMS; per nuovo lavoro usare questa catena: **wiki root → UI blade → tema Sixteen**.


<a id="module-filament-component-autoload-rule-8ba25a418d"></a>

## Module Filament Component Autoload Rule

Fonte `wiki/concepts/module-filament-component-autoload-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Module Filament Component Autoload Rule"
type: rule
tags: [module, filament, component, autoload]
created: 2026-07-14
updated: 2026-07-14
qmd: "module-filament-component-autoload-rule module filament component autoload rule"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./auth-register-focus-loss-overlay.md"
  - "./block-rendering-and-optional-services.md"
  - "./claude-audit-static.md"
  - "./code-redundancy-ui.md"
  - "./context-overflow-prevention.md"
  - "./enum-select-best-practices.md"
  - "./enum-select-component.md"
  - "./enum-select-contract-and-false-friends.md"
status: draft
~~~

</details>

# Module Filament Component Autoload Rule

## Regola

Nei moduli Laraxot i componenti PHP autoloadabili devono stare sotto `app/`. Per i componenti Filament del modulo UI il path corretto e':

`Modules/UI/app/Filament/Forms/Components/...`

Non usare path paralleli fuori da `app/` per classi namespaced `Modules\UI\...`.

## Perche'

L'errore recente su `EnumSelect` non era un problema del widget Fixcity ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.
L'errore recente su `EnumSelect` non era un problema del widget <nome progetto> ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.
L'errore recente su `EnumSelect` non era un problema del widget progetto corrente ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.

## Best Practices

- creare classi PHP del modulo solo sotto `app/` salvo convenzioni esplicite diverse
- verificare sempre namespace e PSR-4 insieme al path fisico
- dopo aggiunta/spostamento classe, fare un controllo rapido sulla route che la usa
- tenere i componenti Filament riusabili nel modulo owner, non duplicati in tema o modulo consumer

## Bad Practices

- mettere una classe namespaced `Modules\UI\...` in `Modules/UI/Filament/...`
- avere due copie della stessa classe in path diversi
- correggere il codice consumer quando il problema reale e' l'autoload
- introdurre workaround nel widget per compensare una classe non trovata

## False Friends

- `php -l` sul file non garantisce che Composer lo autoloaddi
- una classe "esiste nel repo" non significa che Laravel la possa risolvere
- il fatal su un widget consumer non implica che il bug sia nel consumer
- `optimize:clear` non basta se il file sta nel namespace/path sbagliato

## Check rapido

1. namespace coerente con il path sotto `app/`
2. file unico, nessun duplicato shadow
3. route reale che istanzia il componente
4. solo dopo, eventuale clear cache


<a id="xotbasefield-no-view-rule-d06bfbf1ad"></a>

## XotBaseField – No `$view` Property Rule

Fonte `wiki/concepts/xotbasefield-no-view-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
name: xotbasefield-no-view-rule
description: XotBaseField subclasses must not declare a protected $view property; view is computed dynamically.
type: concept
related:
  - "./auth-register-focus-loss-overlay.md"
  - "./block-rendering-and-optional-services.md"
  - "./claude-audit-static.md"
  - "./code-redundancy-ui.md"
  - "./context-overflow-prevention.md"
  - "./enum-select-best-practices.md"
  - "./enum-select-component.md"
  - "./enum-select-contract-and-false-friends.md"
title: "XotBaseField – No `$view` Property Rule"
status: draft
updated: 2026-10-07
tags: [docs, ui, wiki]
qmd: "xotbasefield   no `$view` property rule ui"
~~~

</details>

# XotBaseField – No `$view` Property Rule

## Summary
Classes extending `Modules\Xot\Filament\Forms\Components\XotBaseField` **must not** define a `protected string $view` property. The view path is resolved automatically by the base class based on the component name, ensuring consistent naming and avoiding duplication.

## Why
- **Single source of truth**: view resolution logic lives in `XotBaseField`; overriding it creates divergence.
- **Maintainability**: reduces boilerplate and prevents mismatches when component names change.
- **Convention**: aligns with the project‑wide rule that view paths are calculated, not hard‑coded.

## Affected Files (current violations)
- `laravel/Modules/UI/app/Filament/Forms/Components/AddressField.php` – line 24 declares `$view = 'filament-schemas::components.grid'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/OpeningHoursField.php` – line 22 declares `$view = 'ui::filament.forms.components.opening-hours-field'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/RadioCollection.php` – line 13 declares `$view = 'ui::filament.forms.components.radio-collection'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/Field/QrReader.php` – line 11 declares `$view = 'ui::filament.forms.components.field.qr-reader'`.

## Recommended Action
1. **Remove** the `$view` property from each listed class.
2. **Rely** on the inherited view resolution (the component name will map to a blade view under the module’s `resources/views` folder).
3. **Add** a unit test ensuring that `getView()` returns the expected path without a custom property.

## Documentation
- Add this rule to each module’s `docs/wiki/concepts/` folder.
- Update the module‑level `docs/wiki/index.md` to include a link to this rule.

---


<a id="overview-a7c4ded483"></a>

## Wiki Overview

Fonte `wiki/overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Wiki Overview"
module: "UI"
type: overview
created: "2026-04-15T08:28:51Z"
updated: "2026-04-15T08:28:51Z"
related:
  - "./agents.md"
  - "./bmad-method.md"
  - "./context-compression.md"
  - "./index.md"
  - "./log.md"
status: draft
tags: [docs, ui, wiki]
qmd: "ui wiki overview ui"
~~~

</details>

# UI Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern
> **Created:** 2026-04-15T08:28:51Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the UI module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest
**Maintained By:** All AI agents working on UI


<a id="auth-form-standards-a3461447d5"></a>

## Standard Form di Autenticazione

Fonte `wiki/standards/auth-form-standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard Form di Autenticazione"
type: rule
tags: [auth, form, standards]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-form-standards standard form di autenticazione"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./accessibility.md"
  - "./auth-form-standards-1.md"
  - "./form-standards-1.md"
  - "./form-standards.md"
  - "./performance.md"
  - "./ui-standards.md"
status: draft
~~~

</details>

# Standard Form di Autenticazione

## Principi di Design

### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->
    </div>
  </div>
</div>
```

### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button

  <!-- Altri campi -->

  <div>
    <button

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

## Responsive Design

### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

## Elementi Visivi

### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;
  @screen sm {
    @apply shadow-md;
  }
}
```

### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

## Accessibilità

### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

## Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

## Collegamenti
- [Form Standards](raccolta-interfaccia-parte-g.md#form-standards-666d1ba0e7)
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)


<a id="auth-form-standards-ff9957df70"></a>

## auth form standards

Fonte `wiki/standards/auth_form_standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "auth form standards"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "auth form standards"
issues: []
discussions: []
status: draft
~~~

</details>

# Standard Form di Autenticazione

## Principi di Design

### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->
    </div>
  </div>
</div>
```

### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

## Responsive Design

### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

## Elementi Visivi

### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;

  @screen sm {
    @apply shadow-md;
  }
}
```

### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

## Accessibilità

### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

## Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

## Collegamenti
- [Form Standards](raccolta-interfaccia-parte-g.md#form-standards-40f241c51e)
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)


<a id="form-standards-666d1ba0e7"></a>

## Standard Form nei Temi

Fonte `wiki/standards/form-standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard Form nei Temi"
type: rule
tags: [form, standards]
created: 2026-07-14
updated: 2026-07-14
qmd: "form-standards standard form nei temi"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./accessibility.md"
  - "./auth-form-standards-1.md"
  - "./auth-form-standards.md"
  - "./form-standards-1.md"
  - "./performance.md"
  - "./ui-standards.md"
status: draft
~~~

</details>

# Standard Form nei Temi

## Principi Generali

### Layout e Allineamento
- I form devono essere centrati nella pagina con margini appropriati
- Utilizzare una larghezza massima per garantire leggibilità
- Mantenere una spaziatura consistente tra gli elementi

```html
<div class="container mx-auto max-w-4xl px-4 py-8">
  <form class="w-full space-y-6">
    <!-- Contenuto del form -->
  </form>
</div>
```

### Grid System
- Utilizzare il grid system di Tailwind per layout responsivi
- Su mobile: colonna singola
- Su tablet e desktop: layout a due colonne dove appropriato

```html
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="col-span-1">
    <!-- Campo 1 -->
  </div>
  <div class="col-span-1">
    <!-- Campo 2 -->
  </div>
</div>
```

### Spaziatura
```scss
// Margini e padding consistenti
.form-container {
  @apply p-6 md:p-8;
}

.form-group {
  @apply mb-4 md:mb-6;
}

.form-section {
  @apply mb-8 md:mb-12;
}
```

## Componenti Form

### Input Text
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Nome
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Select
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Ruolo
  </label>
  <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500">
    <option>Seleziona...</option>
  </select>
</div>
```

### Checkbox e Radio
```html
<div class="form-group">
  <div class="flex items-center">
    <input
      type="checkbox"
      class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
    >
    <label class="ml-2 text-sm text-gray-700">
      Accetto i termini
    </label>
  </div>
</div>
```

## Responsive Design

### Mobile First
```scss
// Base styles (mobile)
.form-container {
  width: 100%;
  padding: 1rem;
}

// Tablet (md)
@screen md {
  .form-container {
    padding: 2rem;
    max-width: 768px;
    margin: 0 auto;
  }
}

// Desktop (lg)
@screen lg {
  .form-container {
    max-width: 1024px;
  }
}
```

### Breakpoints
```scss
// Tailwind breakpoints
screens: {
  'sm': '640px',
  'md': '768px',
  'lg': '1024px',
  'xl': '1280px',
  '2xl': '1536px',
}
```

## Validazione e Feedback

### Errori
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    class="w-full px-4 py-2 border border-red-300 rounded-md focus:ring-2 focus:ring-red-500"
    aria-invalid="true"
    aria-describedby="email-error"
  >
  <p id="email-error" class="mt-2 text-sm text-red-600">
    Inserisci un indirizzo email valido
  </p>
</div>
```

### Successo
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Username
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-green-300 rounded-md focus:ring-2 focus:ring-green-500"
    aria-invalid="false"
  >
  <p class="mt-2 text-sm text-green-600">
    Username disponibile
  </p>
</div>
```

## Accessibilità

### ARIA Labels
```html
<div class="form-group">
  <label id="email-label" class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Focus States
```scss
// Focus visibile e consistente
.form-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-transparent;
}

// Focus visibile per keyboard navigation
.form-input:focus-visible {
  @apply ring-2 ring-primary-500 ring-offset-2;
}
```

## Performance

### Loading States
```html
<button
  type="submit"
  class="btn btn-primary"
  disabled
>
  <span class="spinner" aria-hidden="true"></span>
  <span>Caricamento...</span>
</button>
```

### Lazy Loading
```javascript
// Lazy load form validation library
const loadValidator = () => import('./validator.js');

form.addEventListener('submit', async (e) => {
  const validator = await loadValidator();
  // Validate form
});
```

## Best Practices

1. **Centratura e Allineamento**
   - Tutti i form devono essere centrati nella pagina
   - Utilizzare container con larghezza massima
   - Mantenere margini consistenti

2. **Responsive Design**
   - Layout a colonna singola su mobile
   - Grid system per schermi più grandi
   - Breakpoint standard di Tailwind

3. **Spaziatura**
   - Margini verticali consistenti tra gruppi di campi
   - Padding interno consistente per i container
   - Gap appropriato nel grid system

4. **Validazione**
   - Feedback visivo immediato
   - Messaggi di errore chiari
   - Stati di successo appropriati

5. **Accessibilità**
   - ARIA labels per tutti i campi
   - Focus states visibili
   - Messaggi di errore associati ai campi

6. **Performance**
   - Lazy loading di script pesanti
   - Stati di loading appropriati
   - Ottimizzazione delle risorse

## Collegamenti
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)
- [Performance](./performance.md)
# Standard Form nei Temi
## Principi Generali
### Layout e Allineamento
- I form devono essere centrati nella pagina con margini appropriati
- Utilizzare una larghezza massima per garantire leggibilità
- Mantenere una spaziatura consistente tra gli elementi
```html
<div class="container mx-auto max-w-4xl px-4 py-8">
  <form class="w-full space-y-6">
    <!-- Contenuto del form -->
  </form>
</div>
```
### Grid System
- Utilizzare il grid system di Tailwind per layout responsivi
- Su mobile: colonna singola
- Su tablet e desktop: layout a due colonne dove appropriato
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="col-span-1">
    <!-- Campo 1 -->
  </div>
    <!-- Campo 2 -->
### Spaziatura
```scss
// Margini e padding consistenti
.form-container {
  @apply p-6 md:p-8;
}
.form-group {
  @apply mb-4 md:mb-6;
.form-section {
  @apply mb-8 md:mb-12;
## Componenti Form
### Input Text
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Nome
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
### Select
    Ruolo
  <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500">
    <option>Seleziona...</option>
  </select>
### Checkbox e Radio
  <div class="flex items-center">
    <input
      type="checkbox"
      class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
    >
    <label class="ml-2 text-sm text-gray-700">
      Accetto i termini
    </label>
## Responsive Design
### Mobile First
// Base styles (mobile)
  width: 100%;
  padding: 1rem;
// Tablet (md)
@screen md {
  .form-container {
    padding: 2rem;
    max-width: 768px;
    margin: 0 auto;
  }
// Desktop (lg)
@screen lg {
    max-width: 1024px;
### Breakpoints
// Tailwind breakpoints
screens: {
  'sm': '640px',
  'md': '768px',
  'lg': '1024px',
  'xl': '1280px',
  '2xl': '1536px',
## Validazione e Feedback
### Errori
    Email
    type="email"
    class="w-full px-4 py-2 border border-red-300 rounded-md focus:ring-2 focus:ring-red-500"
    aria-invalid="true"
    aria-describedby="email-error"
  <p id="email-error" class="mt-2 text-sm text-red-600">
    Inserisci un indirizzo email valido
  </p>
### Successo
    Username
    class="w-full px-4 py-2 border border-green-300 rounded-md focus:ring-2 focus:ring-green-500"
    aria-invalid="false"
  <p class="mt-2 text-sm text-green-600">
    Username disponibile
## Accessibilità
### ARIA Labels
  <label id="email-label" class="block text-sm font-medium text-gray-700 mb-2">
    aria-labelledby="email-label"
    aria-required="true"
### Focus States
// Focus visibile e consistente
.form-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-transparent;
// Focus visibile per keyboard navigation
.form-input:focus-visible {
  @apply ring-2 ring-primary-500 ring-offset-2;
## Performance
### Loading States
<button
  type="submit"
  class="btn btn-primary"
  disabled
>
  <span class="spinner" aria-hidden="true"></span>
  <span>Caricamento...</span>
</button>
### Lazy Loading
```javascript
// Lazy load form validation library
const loadValidator = () => import('./validator.js');
form.addEventListener('submit', async (e) => {
  const validator = await loadValidator();
  // Validate form
});
## Best Practices
1. **Centratura e Allineamento**
   - Tutti i form devono essere centrati nella pagina
   - Utilizzare container con larghezza massima
   - Mantenere margini consistenti
2. **Responsive Design**
   - Layout a colonna singola su mobile
   - Grid system per schermi più grandi
   - Breakpoint standard di Tailwind
3. **Spaziatura**
   - Margini verticali consistenti tra gruppi di campi
   - Padding interno consistente per i container
   - Gap appropriato nel grid system
4. **Validazione**
   - Feedback visivo immediato
   - Messaggi di errore chiari
   - Stati di successo appropriati
5. **Accessibilità**
   - ARIA labels per tutti i campi
   - Focus states visibili
   - Messaggi di errore associati ai campi
6. **Performance**
   - Lazy loading di script pesanti
   - Stati di loading appropriati
   - Ottimizzazione delle risorse
## Collegamenti
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)

```


<a id="form-standards-40f241c51e"></a>

## form standards

Fonte `wiki/standards/form_standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form standards"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form standards"
issues: []
discussions: []
status: draft
~~~

</details>

# Standard Form nei Temi

## Principi Generali

### Layout e Allineamento
- I form devono essere centrati nella pagina con margini appropriati
- Utilizzare una larghezza massima per garantire leggibilità
- Mantenere una spaziatura consistente tra gli elementi

```html
<div class="container mx-auto max-w-4xl px-4 py-8">
  <form class="w-full space-y-6">
    <!-- Contenuto del form -->
  </form>
</div>
```

### Grid System
- Utilizzare il grid system di Tailwind per layout responsivi
- Su mobile: colonna singola
- Su tablet e desktop: layout a due colonne dove appropriato

```html
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="col-span-1">
    <!-- Campo 1 -->
  </div>
  <div class="col-span-1">
    <!-- Campo 2 -->
  </div>
</div>
```

### Spaziatura
```scss
// Margini e padding consistenti
.form-container {
  @apply p-6 md:p-8;
}

.form-group {
  @apply mb-4 md:mb-6;
}

.form-section {
  @apply mb-8 md:mb-12;
}
```

## Componenti Form

### Input Text
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Nome
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Select
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Ruolo
  </label>
  <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500">
    <option>Seleziona...</option>
  </select>
</div>
```

### Checkbox e Radio
```html
<div class="form-group">
  <div class="flex items-center">
    <input
      type="checkbox"
      class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
    >
    <label class="ml-2 text-sm text-gray-700">
      Accetto i termini
    </label>
  </div>
</div>
```

## Responsive Design

### Mobile First
```scss
// Base styles (mobile)
.form-container {
  width: 100%;
  padding: 1rem;
}

// Tablet (md)
@screen md {
  .form-container {
    padding: 2rem;
    max-width: 768px;
    margin: 0 auto;
  }
}

// Desktop (lg)
@screen lg {
  .form-container {
    max-width: 1024px;
  }
}
```

### Breakpoints
```scss
// Tailwind breakpoints
screens: {
  'sm': '640px',
  'md': '768px',
  'lg': '1024px',
  'xl': '1280px',
  '2xl': '1536px',
}
```

## Validazione e Feedback

### Errori
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    class="w-full px-4 py-2 border border-red-300 rounded-md focus:ring-2 focus:ring-red-500"
    aria-invalid="true"
    aria-describedby="email-error"
  >
  <p id="email-error" class="mt-2 text-sm text-red-600">
    Inserisci un indirizzo email valido
  </p>
</div>
```

### Successo
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Username
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-green-300 rounded-md focus:ring-2 focus:ring-green-500"
    aria-invalid="false"
  >
  <p class="mt-2 text-sm text-green-600">
    Username disponibile
  </p>
</div>
```

## Accessibilità

### ARIA Labels
```html
<div class="form-group">
  <label id="email-label" class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Focus States
```scss
// Focus visibile e consistente
.form-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-transparent;
}

// Focus visibile per keyboard navigation
.form-input:focus-visible {
  @apply ring-2 ring-primary-500 ring-offset-2;
}
```

## Performance

### Loading States
```html
<button
  type="submit"
  class="btn btn-primary"
  disabled
>
  <span class="spinner" aria-hidden="true"></span>
  <span>Caricamento...</span>
</button>
```

### Lazy Loading
```javascript
// Lazy load form validation library
const loadValidator = () => import('./validator.js');

form.addEventListener('submit', async (e) => {
  const validator = await loadValidator();
  // Validate form
});
```

## Best Practices

1. **Centratura e Allineamento**
   - Tutti i form devono essere centrati nella pagina
   - Utilizzare container con larghezza massima
   - Mantenere margini consistenti

2. **Responsive Design**
   - Layout a colonna singola su mobile
   - Grid system per schermi più grandi
   - Breakpoint standard di Tailwind

3. **Spaziatura**
   - Margini verticali consistenti tra gruppi di campi
   - Padding interno consistente per i container
   - Gap appropriato nel grid system

4. **Validazione**
   - Feedback visivo immediato
   - Messaggi di errore chiari
   - Stati di successo appropriati

5. **Accessibilità**
   - ARIA labels per tutti i campi
   - Focus states visibili
   - Messaggi di errore associati ai campi

6. **Performance**
   - Lazy loading di script pesanti
   - Stati di loading appropriati
   - Ottimizzazione delle risorse

## Collegamenti
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)
- [Performance](./performance.md)
