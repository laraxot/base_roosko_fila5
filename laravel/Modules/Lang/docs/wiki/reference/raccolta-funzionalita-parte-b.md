---
title: "Lang · Funzionalita parte b"
type: reference
qmd: "Lang Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [laravel 13 upgrade](#laravel-13-upgrade-9bdb8658fb) · `laravel-13-upgrade.md`
- [Guida Completa a Laravel Localization](#laravel-localization-complete-2e9039483e) · `laravel-localization-complete.md`
- [Laravel Localization (mcamara): Consolidated Reference](#laravel-localization-consolidated-946bb13c64) · `laravel-localization-consolidated.md`
- [Integration of Mcamara Laravel Localization with Laravel Folio](#laravel-localization-folio-integration-9652cdcea5) · `laravel-localization-folio-integration.md`
- [Integrazione tra mcamara/laravel-localization e Laravel Folio](#laravel-localization-folio-4b6fdbeb74) · `laravel-localization-folio.md`
- [Implementazione della Localizzazione](#laravel-localization-implementation-94eecb70e6) · `laravel-localization-implementation.md`
- [Integrazione avanzata: mcamara/laravel-localization + Laravel Folio](#laravel-localization-integration-db89d79842) · `laravel-localization-integration.md`
- [Utilizzo di mcamara/laravel-localization](#laravel-localization-usage-d162ef9177) · `laravel-localization-usage.md`
- [Laravel Localization](#laravel-localization-4945cbf47f) · `laravel-localization.md`
- [Laravel Localization](#laravel-localization-8dcd941576) · `laravel_localization.md`
- [Guida Completa a Laravel Localization](#laravel-localization-complete-71417d998e) · `laravel_localization_complete.md`
- [Integrazione tra mcamara/laravel-localization e Laravel Folio](#laravel-localization-folio-053a286810) · `laravel_localization_folio.md`
- [Integration of Mcamara Laravel Localization with Laravel Folio](#laravel-localization-folio-integration-8017322169) · `laravel_localization_folio_integration.md`
- [Implementazione della Localizzazione](#laravel-localization-implementation-2c3292a65d) · `laravel_localization_implementation.md`
- [Integrazione avanzata: mcamara/laravel-localization + Laravel Folio](#laravel-localization-integration-fdc5fff963) · `laravel_localization_integration.md`
- [Utilizzo di mcamara/laravel-localization](#laravel-localization-usage-335820ae36) · `laravel_localization_usage.md`
- [Product Launch Plan: Lang Module v1.0](#launch-plan-022a725e18) · `launch-plan.md`
- [helper text empty when redundant](#helper-text-empty-when-redundant-707f039d4b) · `lessons-learned/helper-text-empty-when-redundant.md`
- [php array one key per line](#php-array-one-key-per-line-26c2bbe30b) · `lessons-learned/php-array-one-key-per-line.md`
- [Gestione delle Traduzioni in Laravel](#links-53870392a0) · `links.md`
- [Links01](#links01-841fe9d174) · `links01.md`
- [Gestione delle Lingue in Laravel](#locale-management-b2bc04fa27) · `locale-management.md`
- [locale management](#locale-management-07e6c8320e) · `locale_management.md`
- [Localizzazione di Date e Valute](#localizing-dates-and-currencies-d9eac4f5f1) · `localizing-dates-and-currencies.md`
- [Localizzazione di Date e Valute](#localizing-dates-currencies-247677eee7) · `localizing-dates-currencies.md`
- [Localizzazione di Date e Valute](#localizing-dates-and-currencies-3c73b2fa53) · `localizing_dates_and_currencies.md`
- [Localizzazione di Date e Valute](#localizing-dates-currencies-e46b707fa3) · `localizing_dates_currencies.md`
- [Localizzazione di Date e Valute](#localizingates-and-currencies-11f0280c9f) · `localizingates-and-currencies.md`
- [Localizzazione di Date e Valute](#localizingates-currencies-1a10b7ca73) · `localizingates-currencies.md`

<a id="laravel-13-upgrade-9bdb8658fb"></a>

## laravel 13 upgrade

Fonte `laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# Upgrade Laravel 13 - Lang 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Lang** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


<a id="laravel-localization-complete-2e9039483e"></a>

## Guida Completa a Laravel Localization

Fonte `laravel-localization-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida Completa a Laravel Localization"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Guida Completa a Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` è una soluzione potente per implementare la localizzazione in applicazioni Laravel. Questa guida, basata sul corso di Laravel Daily, fornisce istruzioni dettagliate per l'installazione, la configurazione e l'uso del pacchetto nel progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Installazione

Per installare il pacchetto, seguire questi passaggi:

1. **Installazione del Pacchetto**:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. **Pubblicazione del File di Configurazione**:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. **Registrazione del Middleware**:
   Modificare il file `app/Http/Kernel.php` per aggiungere i middleware necessari:
   ```php
   protected $routeMiddleware = [
       // ...
       'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
       'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
   ];
   ```

## Configurazione delle Route

Per configurare le route con il prefisso della lingua, modificare il file `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    // altre route...
    require __DIR__ . '/auth.php';
});
```

Questo codice:
- Aggiunge il prefisso della lingua agli URL (es. `/en/` o `/es/`).
- Reindirizza l'utente alla lingua corretta se non la sta utilizzando.
- Tenta di indovinare la lingua dell'utente basandosi sulle impostazioni del browser.

## Abilitazione di Diverse Lingue

Modificare il file `config/laravellocalization.php` per abilitare le lingue desiderate:

```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
],
```

## Aggiunta di un Selettore di Lingua

Aggiungere un selettore di lingua alla navigazione dell'applicazione modificando il file `resources/views/layouts/navigation.blade.php`:

```php
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                :active="$localeCode === app()->getLocale()"
                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ ucfirst($properties['native']) }}
    </x-nav-link>
@endforeach
```

## Correzione della Cache delle Route

Per utilizzare la cache delle route con questo pacchetto, modificare il file `app/Providers/RouteServiceProvider.php`:

```php
class RouteServiceProvider extends ServiceProvider
{
    use \Mcamara\LaravelLocalization\Traits\LoadsTranslatedCachedRoutes;
    // ...
}
```

Utilizzare i seguenti comandi per la cache delle route:
- Invece di `php artisan route:cache`, usare `php artisan route:trans:cache`.
- Invece di `php artisan route:clear`, usare `php artisan route:trans:clear`.

## Visualizzazione di Tutte le Route

Per visualizzare un elenco dettagliato delle route tradotte, utilizzare:
```bash
php artisan route:trans:list {locale}
```

## Funzionalità Estese del Pacchetto

### Mostrare o Nascondere la Lingua Predefinita nell'URL

Modificare `config/laravellocalization.php` per nascondere la lingua predefinita:

```php
'hideDefaultLocaleInURL' => true,
```

### Ignorare Route Specifiche

Per ignorare la localizzazione di alcune route, aggiungerle a `config/laravellocalization.php`:

```php
'urlsIgnored' => [
    '/queue-check',
],
```

### Traduzione delle Route

Per tradurre le route, aggiungere il middleware `localize` al gruppo di route in `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    // route tradotte...
});
```

Creare file di traduzione per le route in `resources/lang/{locale}/routes.php`. Ad esempio:

- Per l'inglese (`resources/lang/en/routes.php`):
  ```php
  return [
      'dashboard' => 'dashboard',
  ];
  ```

- Per l'italiano (`resources/lang/it/routes.php`):
  ```php
  return [
      'dashboard' => 'cruscotto',
  ];
  ```

Modificare le route per utilizzare la traduzione:

```php
Route::get(LaravelLocalization::transRoute('routes.dashboard'), [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
```

## Problemi con le Route Tradotte

Si noti che il metodo POST non funziona con le route tradotte. Utilizzare `LaravelLocalization::localizeUrl($route)` invece di `route()` per i form POST.

## Integrazione con Livewire

Se si utilizza Livewire, potrebbe essere necessario modificare il file `App/Providers/AppServiceProvider.php` per gestire correttamente gli aggiornamenti:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
    // ...
}
```

## Conclusione

Il pacchetto `mcamara/laravel-localization` offre un controllo versatile sulla localizzazione delle route. Combinato con la traduzione di testi statici, rende l'applicazione multilingue facile da gestire e user-friendly. Questa guida fornisce tutte le informazioni necessarie per implementare il pacchetto nel progetto `<nome progetto>`, rispettando le convenzioni di localizzazione degli URL e migliorando l'esperienza utente.

## Risorse

- Repository GitHub: [LaravelDaily/laravel11-localization-course](https://github.com/LaravelDaily/laravel11-localization-course/tree/lesson/packages/mcamara-laravel-localization)
- Documentazione Ufficiale: [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
# Guida Completa a Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` è una soluzione potente per implementare la localizzazione in applicazioni Laravel. Questa guida, basata sul corso di Laravel Daily, fornisce istruzioni dettagliate per l'installazione, la configurazione e l'uso del pacchetto nel progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Installazione

Per installare il pacchetto, seguire questi passaggi:

1. **Installazione del Pacchetto**:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. **Pubblicazione del File di Configurazione**:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. **Registrazione del Middleware**:
   Modificare il file `app/Http/Kernel.php` per aggiungere i middleware necessari:
   ```php
   protected $routeMiddleware = [
       // ...
       'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
       'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
   ];
   ```

## Configurazione delle Route

Per configurare le route con il prefisso della lingua, modificare il file `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    // altre route...
    require __DIR__ . '/auth.php';
});
```

Questo codice:
- Aggiunge il prefisso della lingua agli URL (es. `/en/` o `/es/`).
- Reindirizza l'utente alla lingua corretta se non la sta utilizzando.
- Tenta di indovinare la lingua dell'utente basandosi sulle impostazioni del browser.

## Abilitazione di Diverse Lingue

Modificare il file `config/laravellocalization.php` per abilitare le lingue desiderate:

```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
],
```

## Aggiunta di un Selettore di Lingua

Aggiungere un selettore di lingua alla navigazione dell'applicazione modificando il file `resources/views/layouts/navigation.blade.php`:

```php
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                :active="$localeCode === app()->getLocale()"
                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ ucfirst($properties['native']) }}
    </x-nav-link>
@endforeach
```

## Correzione della Cache delle Route

Per utilizzare la cache delle route con questo pacchetto, modificare il file `app/Providers/RouteServiceProvider.php`:

```php
class RouteServiceProvider extends ServiceProvider
{
    use \Mcamara\LaravelLocalization\Traits\LoadsTranslatedCachedRoutes;
    // ...
}
```

Utilizzare i seguenti comandi per la cache delle route:
- Invece di `php artisan route:cache`, usare `php artisan route:trans:cache`.
- Invece di `php artisan route:clear`, usare `php artisan route:trans:clear`.

## Visualizzazione di Tutte le Route

Per visualizzare un elenco dettagliato delle route tradotte, utilizzare:
```bash
php artisan route:trans:list {locale}
```

## Funzionalità Estese del Pacchetto

### Mostrare o Nascondere la Lingua Predefinita nell'URL

Modificare `config/laravellocalization.php` per nascondere la lingua predefinita:

```php
'hideDefaultLocaleInURL' => true,
```

### Ignorare Route Specifiche

Per ignorare la localizzazione di alcune route, aggiungerle a `config/laravellocalization.php`:

```php
'urlsIgnored' => [
    '/queue-check',
],
```

### Traduzione delle Route

Per tradurre le route, aggiungere il middleware `localize` al gruppo di route in `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    // route tradotte...
});
```

Creare file di traduzione per le route in `resources/lang/{locale}/routes.php`. Ad esempio:

- Per l'inglese (`resources/lang/en/routes.php`):
  ```php
  return [
      'dashboard' => 'dashboard',
  ];
  ```

- Per l'italiano (`resources/lang/it/routes.php`):
  ```php
  return [
      'dashboard' => 'cruscotto',
  ];
  ```

Modificare le route per utilizzare la traduzione:

```php
Route::get(LaravelLocalization::transRoute('routes.dashboard'), [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
```

## Problemi con le Route Tradotte

Si noti che il metodo POST non funziona con le route tradotte. Utilizzare `LaravelLocalization::localizeUrl($route)` invece di `route()` per i form POST.

## Integrazione con Livewire

Se si utilizza Livewire, potrebbe essere necessario modificare il file `App/Providers/AppServiceProvider.php` per gestire correttamente gli aggiornamenti:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
    // ...
}
```

## Conclusione

Il pacchetto `mcamara/laravel-localization` offre un controllo versatile sulla localizzazione delle route. Combinato con la traduzione di testi statici, rende l'applicazione multilingue facile da gestire e user-friendly. Questa guida fornisce tutte le informazioni necessarie per implementare il pacchetto nel progetto `<nome progetto>`, rispettando le convenzioni di localizzazione degli URL e migliorando l'esperienza utente.

## Risorse

- Repository GitHub: [LaravelDaily/laravel11-localization-course](https://github.com/LaravelDaily/laravel11-localization-course/tree/lesson/packages/mcamara-laravel-localization)
- Documentazione Ufficiale: [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)


<a id="laravel-localization-consolidated-946bb13c64"></a>

## Laravel Localization (mcamara): Consolidated Reference

Fonte `laravel-localization-consolidated.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel Localization (mcamara): Consolidated Reference"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Laravel Localization (mcamara): Consolidated Reference

## Overview

`mcamara/laravel-localization` provides i18n URL routing for this project. It handles locale detection, URL prefixing, session/cookie persistence, and translated routes.

## Project Usage

| File | Purpose |
|------|---------|
| `Modules/Lang/app/Http/Livewire/Lang/Switcher.php` | Language switcher component |
| `Modules/Lang/app/Http/Livewire/Lang/Change.php` | Language change handler |
| `Modules/Lang/resources/views/livewire/lang/change.blade.php` | Language selector view |
| `Modules/User/app/Filament/Widgets/RegistrationWidget.php` | Registration with locale |
| `Modules/User/resources/views/filament/widgets/user-dropdown.blade.php` | User dropdown with locale |
| `Modules/User/resources/views/pages/auth/register.blade.php` | Registration page |

## Configuration

Config file: `config/laravellocalization.php`

| Option | Description |
|--------|-------------|
| `supportedLocales` | Array of supported languages |
| `useAcceptLanguageHeader` | Auto-detect from browser |
| `hideDefaultLocaleInURL` | Hide default locale prefix |
| `localesOrder` | Custom sort for language selector |
| `localesMapping` | Rename URL segments |

## Routing

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
], function () {
    // All localized routes here
});
```

## Middleware

| Alias | Purpose |
|-------|---------|
| `localize` | Core localization routing |
| `localeSessionRedirect` | Store/restore locale in session |
| `localeCookieRedirect` | Store/restore locale in cookie |
| `localizationRedirect` | Redirect when default locale is in URL |
| `localeViewPath` | Set view base path per locale |

## Key Helpers

```php
// Localized URL
LaravelLocalization::localizeUrl('/test')

// URL for specific locale
LaravelLocalization::getLocalizedURL('en')

// Clean URL (no locale prefix)
LaravelLocalization::getNonLocalizedURL('/it/chi-siamo')

// Translated route URL
LaravelLocalization::getURLFromRouteNameTranslated('it', 'routes.about')

// All supported locales
LaravelLocalization::getSupportedLocales()

// Current locale
LaravelLocalization::getCurrentLocale()
LaravelLocalization::getCurrentLocaleName()
LaravelLocalization::getCurrentLocaleNative()
LaravelLocalization::getCurrentLocaleDirection()
```

## Language Selector (Blade)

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

## Translated Routes

Define in `lang/{locale}/routes.php`:

```php
// lang/en/routes.php
return [
    'about' => 'about',
];

// lang/it/routes.php
return [
    'about' => 'chi-siamo',
];
```

Usage:
```php
Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
```

## Route Caching

```bash
php artisan route:trans:cache   # Cache translated routes
php artisan route:trans:clear   # Clear cache
php artisan route:trans:list it # List routes for locale
```

## Laraxot Rules

1. **Module `Lang` owns localization**: other modules must not duplicate this logic
2. **Always use redirect middleware**: prevents SEO duplicate content
3. **Never hardcode locale strings**: use `LaravelLocalization::getCurrentLocale()`
4. **Short array syntax `[]`** only in all PHP code
5. **Filament panels** integrate via `XotBasePanelProvider`

## Related Docs

- [Skill: laravel-localization](../../../../.agent/skills/laravel-localization/skill.md)
- [Filament Integration](raccolta-interfaccia.md#filament-integration-565a2b0d77)
- [Philosophy](raccolta-conoscenza.md#philosophy-7b0270b522)


<a id="laravel-localization-folio-integration-9652cdcea5"></a>

## Integration of Mcamara Laravel Localization with Laravel Folio

Fonte `laravel-localization-folio-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integration of Mcamara Laravel Localization with Laravel Folio"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integration of Mcamara Laravel Localization with Laravel Folio

## Overview
In the `<nome progetto>` project, providing a multi-language experience with localized URLs is essential for accessibility and SEO. This document explores the integration between [`mcamara/laravel-localization`](https://github.com/mcamara/laravel-localization) and [`laravel/folio`](https://github.com/laravel/folio), ensuring that our page routing system supports language prefixes and locale-specific content in a healthcare context.
In the `ptvx` project, providing a multi-language experience with localized URLs is essential for accessibility and SEO. This document explores the integration between [`mcamara/laravel-localization`](https://github.com/mcamara/laravel-localization) and [`laravel/folio`](https://github.com/laravel/folio), ensuring that our page routing system supports language prefixes and locale-specific content in a healthcare context.

## Purpose of Integration
- **Localized URLs**: Enable language prefixes in URLs (e.g., `/en/services`, `/it/servizi`) for better user experience and SEO.
- **Dynamic Page Routing**: Use Laravel Folio for managing page routes directly from Blade files while maintaining locale awareness.
- **Seamless Language Switching**: Ensure users can switch languages without breaking page navigation or losing context.

## Analysis of Components

### Mcamara Laravel Localization
This package provides robust tools for:
- Managing localized routes with prefixes.
- Middleware to detect and set the application locale based on URL or user preference.
- Helpers for generating localized URLs and handling language switching.

Key features relevant to Folio integration:
- **Route Translation**: Automatically prepends locale to routes.
- **Locale Detection**: Determines the current locale from URL segments.
- **URL Generation**: Generates URLs with the appropriate locale prefix via the `route()` and `url()` helpers.

### Laravel Folio
Folio is a page-based routing system for Laravel that:
- Maps URLs directly to Blade view files based on their file path.
- Simplifies routing for static or semi-static pages by eliminating the need for explicit route definitions.
- Supports middleware application at the page level.

Challenges with localization:
- Folio's automatic routing does not inherently account for locale prefixes.
- Direct file-to-URL mapping may conflict with dynamic locale segments in URLs.

## Integration Challenges
1. **URL Structure Conflict**: Folio maps URLs directly to file paths (e.g., `/about` to `resources/views/pages/about.blade.php`), but `laravel-localization` prepends a locale (e.g., `/en/about`), potentially causing mismatches.
2. **Locale Detection**: Ensuring Folio pages respect the locale set by `laravel-localization` middleware.
3. **Language Switching**: Maintaining the correct URL structure when users switch languages on Folio-managed pages.
4. **Route Generation**: Adapting Folio's simplicity with `laravel-localization`'s need for localized route names or prefixes.

## Integration Solution

### Step 1: Installation and Setup
Ensure both packages are installed:
```bash
composer require mcamara/laravel-localization
composer require laravel/folio
```
Publish configuration for `laravel-localization`:
```bash
php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```
Set up Folio as per Laravel documentation, typically in a service provider or `routes/web.php`:
```php
use Laravel\Folio\Folio;

Folio::path(resource_path('views/pages'))->middleware([
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
]);
```

### Step 2: Configuration
Configure supported locales in `config/laravellocalization.php`:
```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
],
'useAcceptLanguageHeader' => true,
'hideDefaultLocaleInURL' => false,
```

### Step 3: Middleware Integration
Ensure that Folio routes are processed by `laravel-localization` middleware to handle locale detection and redirection. In a service provider (e.g., `AppServiceProvider`):
```php
public function boot()
{
    Folio::path(resource_path('views/pages'))->middleware([
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
    ]);
}
```
Alternatively, apply middleware globally in `bootstrap/app.php` to cover all routes, including Folio:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class);
})
```

### Step 4: Handling Folio Routes with Locale Prefixes
Folio's direct mapping needs adjustment to account for locale prefixes. Since Folio doesn't natively support dynamic prefixes, we can use a custom approach:

#### Option 1: Custom Folio Middleware
Create a middleware to strip the locale prefix before Folio processes the route:
```php
// app/Http/Middleware/HandleFolioLocalization.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class HandleFolioLocalization
{
    public function handle(Request $request, Closure $next)
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $path = $request->path();
        if (strpos($path, $locale) === 0) {
            $newPath = substr($path, strlen($locale) + 1);
            $request->server->set('REQUEST_URI', '/' . $newPath);
        }
        return $next($request);
    }
}
```
Register this middleware specifically for Folio routes after the `LaravelLocalization` middleware:
```php
Folio::path(resource_path('views/pages'))->middleware([
    \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    \App\Http\Middleware\HandleFolioLocalization::class,
]);
```

#### Option 2: Folder Structure for Localized Pages
Organize Folio pages with locale subfolders (e.g., `resources/views/pages/en/about.blade.php`, `resources/views/pages/it/about.blade.php`) and use a custom Folio resolver or middleware to select the correct folder based on locale. However, this approach may require significant customization of Folio's routing logic and is less recommended due to maintenance overhead.

### Step 5: URL Generation in Blade Files
Ensure that links in Folio-managed Blade files respect localization. Use `laravel-localization`'s helpers:
```php
<!-- resources/views/pages/about.blade.php -->
<a href="{{ LaravelLocalization::getLocalizedURL(null, route('home')) }}">Home</a>
```
Or directly with the route helper:
```php
<a href="{{ route('home', [], false) }}">Home</a>
```
Ensure `routeIs()` helper accounts for locale when checking active routes:
```php
<li class="{{ routeIs('about') ? 'active' : '' }}">
    <a href="{{ route('about', [], false) }}">About</a>
</li>
```

### Step 6: Language Switching for Folio Pages
When implementing a language switcher, ensure it redirects to the localized version of the current Folio page:
```php
// app/Http/Controllers/ChangeLanguageController.php
public function __invoke($locale)
{
    if (!array_key_exists($locale, LaravelLocalization::getSupportedLocales())) {
        return redirect()->back();
    }
    if (Auth::check()) {
        Auth::user()->update(['language' => $locale]);
    }
    session()->put('locale', $locale);
    return redirect(LaravelLocalization::getLocalizedURL($locale, url()->current()));
}
```

## Best Practices for `<nome progetto>`
## Best Practices for `ptvx`
1. **Consistent Locale Prefix**: Always show the locale in URLs (`hideDefaultLocaleInURL = false`) to maintain clarity, especially important in healthcare contexts where users must be certain of the language they're viewing.
2. **Custom Middleware**: Use the `HandleFolioLocalization` middleware approach to handle locale prefixes without altering Folio's core functionality.
3. **Localized Content**: Ensure content within Folio pages is fetched based on `app()->getLocale()` to display language-specific data.
4. **SEO Considerations**: Leverage `laravel-localization`'s ability to generate hreflang tags in Folio pages for better international SEO:
    ```php
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, route('about', [], false)) }}" />
    @endforeach
    ```
5. **Testing**: Test navigation across languages to ensure URLs maintain the correct locale prefix and content matches the selected language.

## Potential Pitfalls and Solutions
- **Pitfall**: Folio pages not recognizing locale prefixes, leading to 404 errors.
  - **Solution**: Ensure the custom middleware correctly adjusts the request path before Folio processes it.
- **Pitfall**: Language switcher redirecting to incorrect URLs for Folio pages.
  - **Solution**: Use `LaravelLocalization::getLocalizedURL()` for accurate redirection.
- **Pitfall**: Performance impact from multiple middleware layers.
  - **Solution**: Optimize middleware execution and cache locale settings where possible.

## Conclusion
Integrating `mcamara/laravel-localization` with `laravel/folio` requires careful handling of URL prefixes and middleware to ensure seamless localized routing. By using a custom middleware to manage locale prefixes and leveraging `laravel-localization`'s helpers for URL generation, `<nome progetto>` can provide a robust multi-language experience for healthcare users while maintaining the simplicity of Folio's page-based routing. This approach ensures accessibility, SEO benefits, and user-friendly navigation across languages.
# Integration of Mcamara Laravel Localization with Laravel Folio

## Overview
In the `<nome progetto>` project, providing a multi-language experience with localized URLs is essential for accessibility and SEO. This document explores the integration between [`mcamara/laravel-localization`](https://github.com/mcamara/laravel-localization) and [`laravel/folio`](https://github.com/laravel/folio), ensuring that our page routing system supports language prefixes and locale-specific content in a healthcare context.

## Purpose of Integration
- **Localized URLs**: Enable language prefixes in URLs (e.g., `/en/services`, `/it/servizi`) for better user experience and SEO.
- **Dynamic Page Routing**: Use Laravel Folio for managing page routes directly from Blade files while maintaining locale awareness.
- **Seamless Language Switching**: Ensure users can switch languages without breaking page navigation or losing context.

## Analysis of Components

### Mcamara Laravel Localization
This package provides robust tools for:
- Managing localized routes with prefixes.
- Middleware to detect and set the application locale based on URL or user preference.
- Helpers for generating localized URLs and handling language switching.

Key features relevant to Folio integration:
- **Route Translation**: Automatically prepends locale to routes.
- **Locale Detection**: Determines the current locale from URL segments.
- **URL Generation**: Generates URLs with the appropriate locale prefix via the `route()` and `url()` helpers.

### Laravel Folio
Folio is a page-based routing system for Laravel that:
- Maps URLs directly to Blade view files based on their file path.
- Simplifies routing for static or semi-static pages by eliminating the need for explicit route definitions.
- Supports middleware application at the page level.

Challenges with localization:
- Folio's automatic routing does not inherently account for locale prefixes.
- Direct file-to-URL mapping may conflict with dynamic locale segments in URLs.

## Integration Challenges
1. **URL Structure Conflict**: Folio maps URLs directly to file paths (e.g., `/about` to `resources/views/pages/about.blade.php`), but `laravel-localization` prepends a locale (e.g., `/en/about`), potentially causing mismatches.
2. **Locale Detection**: Ensuring Folio pages respect the locale set by `laravel-localization` middleware.
3. **Language Switching**: Maintaining the correct URL structure when users switch languages on Folio-managed pages.
4. **Route Generation**: Adapting Folio's simplicity with `laravel-localization`'s need for localized route names or prefixes.

## Integration Solution

### Step 1: Installation and Setup
Ensure both packages are installed:
```bash
composer require mcamara/laravel-localization
composer require laravel/folio
```
Publish configuration for `laravel-localization`:
```bash
php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```
Set up Folio as per Laravel documentation, typically in a service provider or `routes/web.php`:
```php
use Laravel\Folio\Folio;

Folio::path(resource_path('views/pages'))->middleware([
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
]);
```

### Step 2: Configuration
Configure supported locales in `config/laravellocalization.php`:
```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
],
'useAcceptLanguageHeader' => true,
'hideDefaultLocaleInURL' => false,
```

### Step 3: Middleware Integration
Ensure that Folio routes are processed by `laravel-localization` middleware to handle locale detection and redirection. In a service provider (e.g., `AppServiceProvider`):
```php
public function boot()
{
    Folio::path(resource_path('views/pages'))->middleware([
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
    ]);
}
```
Alternatively, apply middleware globally in `bootstrap/app.php` to cover all routes, including Folio:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class);
})
```

### Step 4: Handling Folio Routes with Locale Prefixes
Folio's direct mapping needs adjustment to account for locale prefixes. Since Folio doesn't natively support dynamic prefixes, we can use a custom approach:

#### Option 1: Custom Folio Middleware
Create a middleware to strip the locale prefix before Folio processes the route:
```php
// app/Http/Middleware/HandleFolioLocalization.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class HandleFolioLocalization
{
    public function handle(Request $request, Closure $next)
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $path = $request->path();
        if (strpos($path, $locale) === 0) {
            $newPath = substr($path, strlen($locale) + 1);
            $request->server->set('REQUEST_URI', '/' . $newPath);
        }
        return $next($request);
    }
}
```
Register this middleware specifically for Folio routes after the `LaravelLocalization` middleware:
```php
Folio::path(resource_path('views/pages'))->middleware([
    \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    \App\Http\Middleware\HandleFolioLocalization::class,
]);
```

#### Option 2: Folder Structure for Localized Pages
Organize Folio pages with locale subfolders (e.g., `resources/views/pages/en/about.blade.php`, `resources/views/pages/it/about.blade.php`) and use a custom Folio resolver or middleware to select the correct folder based on locale. However, this approach may require significant customization of Folio's routing logic and is less recommended due to maintenance overhead.

### Step 5: URL Generation in Blade Files
Ensure that links in Folio-managed Blade files respect localization. Use `laravel-localization`'s helpers:
```php
<!-- resources/views/pages/about.blade.php -->
<a href="{{ LaravelLocalization::getLocalizedURL(null, route('home')) }}">Home</a>
```
Or directly with the route helper:
```php
<a href="{{ route('home', [], false) }}">Home</a>
```
Ensure `routeIs()` helper accounts for locale when checking active routes:
```php
<li class="{{ routeIs('about') ? 'active' : '' }}">
    <a href="{{ route('about', [], false) }}">About</a>
</li>
```

### Step 6: Language Switching for Folio Pages
When implementing a language switcher, ensure it redirects to the localized version of the current Folio page:
```php
// app/Http/Controllers/ChangeLanguageController.php
public function __invoke($locale)
{
    if (!array_key_exists($locale, LaravelLocalization::getSupportedLocales())) {
        return redirect()->back();
    }
    if (Auth::check()) {
        Auth::user()->update(['language' => $locale]);
    }
    session()->put('locale', $locale);
    return redirect(LaravelLocalization::getLocalizedURL($locale, url()->current()));
}
```

## Best Practices for `<nome progetto>`
1. **Consistent Locale Prefix**: Always show the locale in URLs (`hideDefaultLocaleInURL = false`) to maintain clarity, especially important in healthcare contexts where users must be certain of the language they're viewing.
2. **Custom Middleware**: Use the `HandleFolioLocalization` middleware approach to handle locale prefixes without altering Folio's core functionality.
3. **Localized Content**: Ensure content within Folio pages is fetched based on `app()->getLocale()` to display language-specific data.
4. **SEO Considerations**: Leverage `laravel-localization`'s ability to generate hreflang tags in Folio pages for better international SEO:
    ```php
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, route('about', [], false)) }}" />
    @endforeach
    ```
5. **Testing**: Test navigation across languages to ensure URLs maintain the correct locale prefix and content matches the selected language.

## Potential Pitfalls and Solutions
- **Pitfall**: Folio pages not recognizing locale prefixes, leading to 404 errors.
  - **Solution**: Ensure the custom middleware correctly adjusts the request path before Folio processes it.
- **Pitfall**: Language switcher redirecting to incorrect URLs for Folio pages.
  - **Solution**: Use `LaravelLocalization::getLocalizedURL()` for accurate redirection.
- **Pitfall**: Performance impact from multiple middleware layers.
  - **Solution**: Optimize middleware execution and cache locale settings where possible.

## Conclusion
Integrating `mcamara/laravel-localization` with `laravel/folio` requires careful handling of URL prefixes and middleware to ensure seamless localized routing. By using a custom middleware to manage locale prefixes and leveraging `laravel-localization`'s helpers for URL generation, `<nome progetto>` can provide a robust multi-language experience for healthcare users while maintaining the simplicity of Folio's page-based routing. This approach ensures accessibility, SEO benefits, and user-friendly navigation across languages.
Integrating `mcamara/laravel-localization` with `laravel/folio` requires careful handling of URL prefixes and middleware to ensure seamless localized routing. By using a custom middleware to manage locale prefixes and leveraging `laravel-localization`'s helpers for URL generation, `ptvx` can provide a robust multi-language experience for healthcare users while maintaining the simplicity of Folio's page-based routing. This approach ensures accessibility, SEO benefits, and user-friendly navigation across languages.


<a id="laravel-localization-folio-4b6fdbeb74"></a>

## Integrazione tra mcamara/laravel-localization e Laravel Folio

Fonte `laravel-localization-folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione tra mcamara/laravel-localization e Laravel Folio"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integrazione tra mcamara/laravel-localization e Laravel Folio

## Obiettivo
Fornire una guida pratica e dettagliata per integrare la localizzazione delle rotte (mcamara/laravel-localization) con il routing file-based di **Laravel Folio**, garantendo URL localizzati, contenuti multilingua e compatibilità con le best practice Laravel.

---

## 1. Cos'è Laravel Folio?
- **Folio** è il sistema di routing file-based introdotto in Laravel 11+, che permette di definire le rotte tramite la struttura delle cartelle e dei file in `resources/views/pages`.
- Ogni file Blade in questa cartella diventa una rotta accessibile via URL.

---

## 2. Sfida dell'integrazione
- **mcamara/laravel-localization** si basa su gruppi di rotte Laravel classici (`Route::group`) per aggiungere il prefisso della lingua e gestire la localizzazione.
- **Folio** genera le rotte in modo automatico, senza passare da `routes/web.php`.
- È necessario assicurarsi che tutte le rotte Folio siano "wrappate" dal middleware di localizzazione e che i path siano localizzati.

---

## 3. Best Practice per l'integrazione

### a) Registrazione delle rotte Folio nel gruppo localizzato
**Soluzione consigliata:**
- Registra Folio **dentro** il gruppo di localizzazione, esattamente come faresti con le rotte classiche.

Esempio in `routes/web.php`:
```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Laravel\Folio\Folio;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localize', 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Folio::route(resource_path('views/pages'));
        // ...altre rotte classiche se necessario
    }
);
```
**Risultato:**
Tutte le pagine Folio saranno accessibili con il prefisso lingua (`/it/about`, `/en/about`, ecc).

---

### b) Traduzione dei path delle pagine Folio
- Di default, i path Folio sono basati sul nome del file (es: `about.blade.php` → `/about`).
- Per avere path localizzati (es: `/it/chi-siamo` invece di `/it/about`), sfrutta la funzionalità di **route translation mapping** di mcamara/laravel-localization.

**Procedura:**
1. Crea i file di mapping in `lang/{locale}/routes.php`:
    ```php
    // lang/it/routes.php
    return [
        'about' => 'chi-siamo',
        'contact' => 'contatti',
    ];
    ```
2. Quando generi link o usi redirect, usa sempre:
    ```php
    route(LaravelLocalization::transRoute('routes.about'))
    ```
3. Se vuoi che anche Folio generi le rotte con path tradotti, valuta di creare symlink o duplicati dei file Blade con nomi localizzati, oppure implementa una logica custom (ad oggi Folio non supporta nativamente il mapping automatico dei path tramite array di traduzioni).

**Nota:**
Se la localizzazione dei path è fondamentale, valuta se usare ancora le rotte classiche per le pagine che richiedono path tradotti, oppure contribuisci/estendi Folio per supportare questa feature.

---

### c) Middleware e sessione
- Il middleware di mcamara/laravel-localization gestisce la lingua tramite sessione, cookie e URL.
- Assicurati che il middleware sia applicato a tutte le rotte Folio (come nell'esempio sopra).
- Se usi componenti Livewire/Volt nelle pagine Folio, la lingua sarà già impostata correttamente.

---

### d) Language Switcher
- Usa sempre gli helper di mcamara per generare i link di cambio lingua:
    ```blade
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
            {{ $properties['native'] }}
        </a>
    @endforeach
    ```
- Inserisci il language switcher in un layout Blade condiviso da tutte le pagine Folio.

---

### e) Caching delle rotte
- Per cache-izzare le rotte localizzate, usa **solo**:
    ```
    php artisan route:trans:cache
    ```
  e **non** il comando standard `route:cache`.
- Segui le istruzioni aggiornate nella [documentazione ufficiale](https://github.com/mcamara/laravel-localization#caching-routes) per Laravel 11+.

---

## 4. FAQ e problemi comuni
- **Perché una pagina Folio non viene localizzata?**
  Verifica che la registrazione di Folio sia dentro il gruppo di localizzazione e che il middleware sia applicato.
- **Come traduco i path delle pagine Folio?**
  Ad oggi serve una soluzione custom (symlink, duplicati, override di Folio) oppure accetta che i path siano in inglese ma i contenuti localizzati.
- **Come gestisco redirect e link?**
  Usa sempre `route(LaravelLocalization::transRoute('routes.nome'))` per generare URL localizzati.
- **Come gestisco i form POST?**
  Usa sempre l'helper `localizeURL` per l'action dei form:
  ```blade
  <form action="{{ LaravelLocalization::localizeURL('/contatti') }}" method="POST">
  ```

---

## 5. Checklist
- [ ] Folio è registrato dentro il gruppo localizzato.
- [ ] Tutti i link e redirect usano helper di localizzazione.
- [ ] I path delle pagine sono localizzati (se necessario) tramite mapping o workaround.
- [ ] Il language switcher è presente in tutti i layout.
- [ ] La cache delle rotte usa solo `route:trans:cache`.

---

## 6. Modifiche consigliate ai file del progetto
- **routes/web.php**:
  Sposta la registrazione di Folio dentro il gruppo localizzato.
- **lang/{locale}/routes.php**:
  Aggiungi mapping per i path delle pagine Folio se vuoi path tradotti.
- **layouts Blade**:
  Inserisci il language switcher in tutti i layout usati da Folio.
- **Documentazione**:
  Aggiorna sempre questa guida ogni volta che cambi la struttura delle pagine o la strategia di localizzazione.

---

## 7. Collegamenti correlati
- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Folio](https://laravel.com/project_docs/12.x/folio)
- [Esempio di mapping rotte](https://github.com/mcamara/laravel-localization#translated-routes)
- [FAQ e problemi comuni](Modules/Lang/project_docs/translations-faq.md)
- [Guida language switcher](Modules/Lang/project_docs/README.md)
- [FAQ e problemi comuni](Modules/Lang/project_docs/translations-faq.md)
- [Guida language switcher](Modules/Lang/project_docs/README.md)
- [FAQ e problemi comuni](Modules/Lang/project_docs/translations-faq.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/project_docs/README.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/project_docs/README.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/project_docs/README.md)

---

**Se vuoi che aggiorni direttamente la documentazione o vuoi esempi pratici di override/mapping path Folio, chiedi pure!**
# Integrazione tra mcamara/laravel-localization e Laravel Folio

## Obiettivo
Fornire una guida pratica e dettagliata per integrare la localizzazione delle rotte (mcamara/laravel-localization) con il routing file-based di **Laravel Folio**, garantendo URL localizzati, contenuti multilingua e compatibilità con le best practice Laravel.

---

## 1. Cos'è Laravel Folio?
- **Folio** è il sistema di routing file-based introdotto in Laravel 11+, che permette di definire le rotte tramite la struttura delle cartelle e dei file in `resources/views/pages`.
- Ogni file Blade in questa cartella diventa una rotta accessibile via URL.

---

## 2. Sfida dell'integrazione
- **mcamara/laravel-localization** si basa su gruppi di rotte Laravel classici (`Route::group`) per aggiungere il prefisso della lingua e gestire la localizzazione.
- **Folio** genera le rotte in modo automatico, senza passare da `routes/web.php`.
- È necessario assicurarsi che tutte le rotte Folio siano "wrappate" dal middleware di localizzazione e che i path siano localizzati.

---

## 3. Best Practice per l'integrazione

### a) Registrazione delle rotte Folio nel gruppo localizzato
**Soluzione consigliata:**
- Registra Folio **dentro** il gruppo di localizzazione, esattamente come faresti con le rotte classiche.

Esempio in `routes/web.php`:
```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Laravel\Folio\Folio;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localize', 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Folio::route(resource_path('views/pages'));
        // ...altre rotte classiche se necessario
    }
);
```
**Risultato:**
Tutte le pagine Folio saranno accessibili con il prefisso lingua (`/it/about`, `/en/about`, ecc).

---

### b) Traduzione dei path delle pagine Folio
- Di default, i path Folio sono basati sul nome del file (es: `about.blade.php` → `/about`).
- Per avere path localizzati (es: `/it/chi-siamo` invece di `/it/about`), sfrutta la funzionalità di **route translation mapping** di mcamara/laravel-localization.

**Procedura:**
1. Crea i file di mapping in `lang/{locale}/routes.php`:
    ```php
    // lang/it/routes.php
    return [
        'about' => 'chi-siamo',
        'contact' => 'contatti',
    ];
    ```
2. Quando generi link o usi redirect, usa sempre:
    ```php
    route(LaravelLocalization::transRoute('routes.about'))
    ```
3. Se vuoi che anche Folio generi le rotte con path tradotti, valuta di creare symlink o duplicati dei file Blade con nomi localizzati, oppure implementa una logica custom (ad oggi Folio non supporta nativamente il mapping automatico dei path tramite array di traduzioni).

**Nota:**
Se la localizzazione dei path è fondamentale, valuta se usare ancora le rotte classiche per le pagine che richiedono path tradotti, oppure contribuisci/estendi Folio per supportare questa feature.

---

### c) Middleware e sessione
- Il middleware di mcamara/laravel-localization gestisce la lingua tramite sessione, cookie e URL.
- Assicurati che il middleware sia applicato a tutte le rotte Folio (come nell'esempio sopra).
- Se usi componenti Livewire/Volt nelle pagine Folio, la lingua sarà già impostata correttamente.

---

### d) Language Switcher
- Usa sempre gli helper di mcamara per generare i link di cambio lingua:
    ```blade
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
            {{ $properties['native'] }}
        </a>
    @endforeach
    ```
- Inserisci il language switcher in un layout Blade condiviso da tutte le pagine Folio.

---

### e) Caching delle rotte
- Per cache-izzare le rotte localizzate, usa **solo**:
    ```
    php artisan route:trans:cache
    ```
  e **non** il comando standard `route:cache`.
- Segui le istruzioni aggiornate nella [documentazione ufficiale](https://github.com/mcamara/laravel-localization#caching-routes) per Laravel 11+.

---

## 4. FAQ e problemi comuni
- **Perché una pagina Folio non viene localizzata?**
  Verifica che la registrazione di Folio sia dentro il gruppo di localizzazione e che il middleware sia applicato.
- **Come traduco i path delle pagine Folio?**
  Ad oggi serve una soluzione custom (symlink, duplicati, override di Folio) oppure accetta che i path siano in inglese ma i contenuti localizzati.
- **Come gestisco redirect e link?**
  Usa sempre `route(LaravelLocalization::transRoute('routes.nome'))` per generare URL localizzati.
- **Come gestisco i form POST?**
  Usa sempre l'helper `localizeURL` per l'action dei form:
  ```blade
  <form action="{{ LaravelLocalization::localizeURL('/contatti') }}" method="POST">
  ```

---

## 5. Checklist
- [ ] Folio è registrato dentro il gruppo localizzato.
- [ ] Tutti i link e redirect usano helper di localizzazione.
- [ ] I path delle pagine sono localizzati (se necessario) tramite mapping o workaround.
- [ ] Il language switcher è presente in tutti i layout.
- [ ] La cache delle rotte usa solo `route:trans:cache`.

---

## 6. Modifiche consigliate ai file del progetto
- **routes/web.php**:
  Sposta la registrazione di Folio dentro il gruppo localizzato.
- **lang/{locale}/routes.php**:
  Aggiungi mapping per i path delle pagine Folio se vuoi path tradotti.
- **layouts Blade**:
  Inserisci il language switcher in tutti i layout usati da Folio.
- **Documentazione**:
  Aggiorna sempre questa guida ogni volta che cambi la struttura delle pagine o la strategia di localizzazione.

---

## 7. Collegamenti correlati
- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Folio](https://laravel.com/docs/12.x/folio)
- [Esempio di mapping rotte](https://github.com/mcamara/laravel-localization#translated-routes)
- [FAQ e problemi comuni](Modules/Lang/docs/translations-faq.md)
- [Guida language switcher](Modules/Lang/docs/README.md)
- [FAQ e problemi comuni](Modules/Lang/docs/translations-faq.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/docs/README.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/docs/README.md)

---

**Se vuoi che aggiorni direttamente la documentazione o vuoi esempi pratici di override/mapping path Folio, chiedi pure!**

---

**Se vuoi che aggiorni direttamente la documentazione o vuoi esempi pratici di override/mapping path Folio, chiedi pure!**
- [FAQ e problemi comuni](Modules/Lang/docs/translations-faq.md)
- [FAQ e problemi comuni](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [Guida language switcher](Modules/Lang/docs/README.md)

---

**Se vuoi che aggiorni direttamente la documentazione o vuoi esempi pratici di override/mapping path Folio, chiedi pure!**


<a id="laravel-localization-implementation-94eecb70e6"></a>

## Implementazione della Localizzazione

Fonte `laravel-localization-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Implementazione della Localizzazione"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Implementazione della Localizzazione

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni Lang](/laravel/Modules/Lang/docs/TRANSLATION_KEYS_RULES.md)
- [Componenti SVG Bandiere](/laravel/Modules/UI/docs/FLAGS_COMPONENTS.md)
- [Implementazione Header](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

 utilizza il pacchetto `mcamara/laravel-localization` per gestire la localizzazione dell'applicazione. Questo documento descrive come implementare correttamente il selettore di lingue e come utilizzare le funzioni del pacchetto.

## Regole Fondamentali

1. **NON creare rotte personalizzate** per la gestione delle lingue (come `language.switch`)
2. **NON creare controller specifici** per la gestione delle lingue
3. Utilizzare **ESCLUSIVAMENTE** le funzioni native del pacchetto `mcamara/laravel-localization`
4. Filament e Folio gestiscono già la localizzazione, non è necessario implementare logiche personalizzate

## Funzioni del Pacchetto `mcamara/laravel-localization`

### Ottenere la Lingua Corrente

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$currentLocale = LaravelLocalization::getCurrentLocale();
```

### Ottenere le Lingue Supportate

```php
$supportedLocales = LaravelLocalization::getSupportedLocales();
```

### Generare URL Localizzati

```php
$url = LaravelLocalization::getLocalizedURL('it'); // URL per la lingua italiana
$url = LaravelLocalization::getLocalizedURL('en'); // URL per la lingua inglese
```

## Implementazione Corretta del Selettore di Lingue

### Componente Blade

```blade
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        class="flex items-center space-x-2 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors duration-200"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-ui-flags.{{ $flagCode }} class="w-6 h-4" />
        <span class="text-sm font-medium text-white">{{ strtoupper($currentLocale) }}</span>
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        x-show="open"
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
    >
        <div class="py-1">
            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                @php
                    $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
                @endphp
                <a
                    href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $localeCode ? 'bg-gray-50' : '' }}"
                >
                    <x-ui-flags.{{ $flagCode }} class="w-6 h-4 mr-2" />
                    <span>{{ $properties['native'] }}</span>
                    @if($currentLocale === $localeCode)
                        <svg class="w-4 h-4 ml-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Rotte Personalizzate

```blade
<!-- ERRATO -->
<a href="{{ route('language.switch', 'it') }}">Italiano</a>

<!-- CORRETTO -->
<a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
```

### 2. Implementazione di Controller per il Cambio Lingua

```php
// ERRATO
Route::get('language/{locale}', 'LanguageController@switch')->name('language.switch');

// CORRETTO
// Non è necessario implementare controller o rotte personalizzate
// Il pacchetto mcamara/laravel-localization gestisce già tutto
```

### 3. Utilizzo di Helper Personalizzati

```php
// ERRATO
function switchLanguage($locale) {
    // Logica personalizzata per il cambio lingua
}

// CORRETTO
// Utilizzare le funzioni native del pacchetto
$url = LaravelLocalization::getLocalizedURL($locale);
```

## Configurazione del Pacchetto

La configurazione del pacchetto `mcamara/laravel-localization` si trova nel file `config/laravellocalization.php`. Le lingue supportate sono definite nell'array `supportedLocales`:

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    // Altre lingue...
],
```

## Middleware

Il pacchetto `mcamara/laravel-localization` fornisce diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRoutes`: Applica il prefisso della lingua alle rotte
2. `LaravelLocalizationRedirectFilter`: Reindirizza alla lingua predefinita se la lingua non è specificata
3. `LaravelLocalizationViewPath`: Imposta il percorso delle viste in base alla lingua

## Conclusione

Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di  di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.
# Implementazione della Localizzazione

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni Lang](/laravel/Modules/Lang/docs/TRANSLATION_KEYS_RULES.md)
- [Componenti SVG Bandiere](/laravel/Modules/UI/docs/FLAGS_COMPONENTS.md)
- [Implementazione Header](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

<nome progetto> utilizza il pacchetto `mcamara/laravel-localization` per gestire la localizzazione dell'applicazione. Questo documento descrive come implementare correttamente il selettore di lingue e come utilizzare le funzioni del pacchetto.

## Regole Fondamentali

1. **NON creare rotte personalizzate** per la gestione delle lingue (come `language.switch`)
2. **NON creare controller specifici** per la gestione delle lingue
3. Utilizzare **ESCLUSIVAMENTE** le funzioni native del pacchetto `mcamara/laravel-localization`
4. Filament e Folio gestiscono già la localizzazione, non è necessario implementare logiche personalizzate

## Funzioni del Pacchetto `mcamara/laravel-localization`

### Ottenere la Lingua Corrente

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$currentLocale = LaravelLocalization::getCurrentLocale();
```

### Ottenere le Lingue Supportate

```php
$supportedLocales = LaravelLocalization::getSupportedLocales();
```

### Generare URL Localizzati

```php
$url = LaravelLocalization::getLocalizedURL('it'); // URL per la lingua italiana
$url = LaravelLocalization::getLocalizedURL('en'); // URL per la lingua inglese
```

## Implementazione Corretta del Selettore di Lingue

### Componente Blade

```blade
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        class="flex items-center space-x-2 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors duration-200"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-ui-flags.{{ $flagCode }} class="w-6 h-4" />
        <span class="text-sm font-medium text-white">{{ strtoupper($currentLocale) }}</span>
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        x-show="open"
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
    >
        <div class="py-1">
            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                @php
                    $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
                @endphp
                <a
                    href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $localeCode ? 'bg-gray-50' : '' }}"
                >
                    <x-ui-flags.{{ $flagCode }} class="w-6 h-4 mr-2" />
                    <span>{{ $properties['native'] }}</span>
                    @if($currentLocale === $localeCode)
                        <svg class="w-4 h-4 ml-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Rotte Personalizzate

```blade
<!-- ERRATO -->
<a href="{{ route('language.switch', 'it') }}">Italiano</a>

<!-- CORRETTO -->
<a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
```

### 2. Implementazione di Controller per il Cambio Lingua

```php
// ERRATO
Route::get('language/{locale}', 'LanguageController@switch')->name('language.switch');

// CORRETTO
// Non è necessario implementare controller o rotte personalizzate
// Il pacchetto mcamara/laravel-localization gestisce già tutto
```

### 3. Utilizzo di Helper Personalizzati

```php
// ERRATO
function switchLanguage($locale) {
    // Logica personalizzata per il cambio lingua
}

// CORRETTO
// Utilizzare le funzioni native del pacchetto
$url = LaravelLocalization::getLocalizedURL($locale);
```

## Configurazione del Pacchetto

La configurazione del pacchetto `mcamara/laravel-localization` si trova nel file `config/laravellocalization.php`. Le lingue supportate sono definite nell'array `supportedLocales`:

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    // Altre lingue...
],
```

## Middleware

Il pacchetto `mcamara/laravel-localization` fornisce diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRoutes`: Applica il prefisso della lingua alle rotte
2. `LaravelLocalizationRedirectFilter`: Reindirizza alla lingua predefinita se la lingua non è specificata
3. `LaravelLocalizationViewPath`: Imposta il percorso delle viste in base alla lingua

## Conclusione

Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <nome progetto> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.
Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <nome progetto> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.
Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <nome progetto> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.
Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <nome progetto> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.
Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <nome progetto> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.


<a id="laravel-localization-integration-db89d79842"></a>

## Integrazione avanzata: mcamara/laravel-localization + Laravel Folio

Fonte `laravel-localization-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione avanzata: mcamara/laravel-localization + Laravel Folio"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integrazione avanzata: mcamara/laravel-localization + Laravel Folio

## 1. Introduzione

Questa guida approfondisce l'integrazione tra [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) e [Laravel Folio](https://github.com/laravel/folio), con focus su:
- Localizzazione delle route Folio (file-based routing)
- Traduzione degli slug e dei parametri dinamici
- Best practice, criticità e raccomandazioni operative

---

## 2. Analisi tecnica e criticità

### 2.1. Come funziona Folio
- Genera route da `resources/views/pages` (ogni file Blade = una route)
- Supporta parametri dinamici (`[slug].blade.php` → `/qualcosa`)

### 2.2. Come funziona mcamara/laravel-localization
- Wrappa le route in un gruppo con prefisso lingua e middleware
- Permette la traduzione degli slug tramite `lang/{locale}/routes.php`
- Offre helper per URL localizzati e parametri tradotti

### 2.3. Punti critici
- Folio **non supporta nativamente** la traduzione degli slug: serve mappatura manuale
- Cache delle route: usare sempre `php artisan route:trans:cache`
- Parametri dinamici: richiedono override custom (vedi sotto)
- Fallback locale: va gestito sia lato Folio che localization

---

## 3. Passaggi operativi dettagliati

### 3.1. Wrappare tutte le route Folio nel gruppo localizzato

```php
use Laravel\Folio\Facades\Folio;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localize', 'localizationRedirect', 'localeViewPath'],
], function () {
    Folio::route('pages');
    // ...altre route
});
```

### 3.2. Traduzione degli slug Folio

#### a) File di traduzione degli slug

- Crea `lang/en/routes.php`, `lang/it/routes.php`, ecc.
- Esempio:
  ```php
  // lang/en/routes.php
  return [ 'about' => 'about', 'contact' => 'contact', ];
  // lang/it/routes.php
  return [ 'about' => 'chi-siamo', 'contact' => 'contatti', ];
  ```

#### b) Mappare le route Folio agli slug tradotti

- Folio non supporta la traduzione automatica degli slug: usa i nomi tradotti nei link e, se serve, crea route custom:
  ```php
  Route::get(LaravelLocalization::transRoute('routes.about'), function () {
      return view('pages.about');
  })->name('about');
  ```

#### c) Nei Blade Folio, usa sempre i metodi di LaravelLocalization

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('about')) }}">
    {{ __('About us') }}
</a>
```

### 3.3. Gestione avanzata dei parametri dinamici (slug, id, ecc.)

- Per tradurre parametri dinamici (es. `/it/articolo/slug-italiano` vs `/en/article/english-slug`):
  - Implementa l'interfaccia `LocalizedUrlRoutable` nel model
  - Override di `getLocalizedRouteKey($locale)` e `resolveRouteBinding($slug)`

**Esempio:**
```php
class Article extends Model implements \Mcamara\LaravelLocalization\Interfaces\LocalizedUrlRoutable
{
    public function getLocalizedRouteKey($locale)
    {
        return $this->getTranslation('slug', $locale);
    }
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where("slug->{$locale}", $value)->firstOrFail();
    }
}
```

- Richiede che il model abbia un campo `slug` multilingua (es. via spatie/laravel-translatable)

### 3.4. Cache delle route

- Usa **sempre** `php artisan route:trans:cache` per la cache delle route localizzate
- Non usare il comando standard `route:cache`

### 3.5. Testing

- Nei test, imposta il locale con:
  ```php
  protected function refreshApplicationWithLocale($locale)
  {
      self::tearDown();
      putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
      self::setUp();
  }
  ```

---

## 4. Best practice e raccomandazioni

- Versiona sempre i file `lang/{locale}/routes.php` e aggiorna la documentazione ad ogni nuova pagina Folio
- Usa sempre i metodi di LaravelLocalization per link e redirect nei Blade
- Testa la localizzazione sia per le route che per i contenuti delle pagine Folio
- Documenta la strategia in `/Modules/Lang/project_docs/laravel-localization-integration.md` e linka dal README
- Per la cache delle route, usa sempre `php artisan route:trans:cache`

---

## 5. Modifiche consigliate ai file del progetto

- Aggiorna `routes/web.php` per wrappare tutte le route Folio nel gruppo localizzato
- Crea/aggiorna i file `lang/{locale}/routes.php` per tutte le lingue supportate
- Nei Blade Folio, sostituisci tutti i link hardcoded con i metodi di LaravelLocalization
- Se usi parametri dinamici multilingua, aggiorna i model per supportare `LocalizedUrlRoutable`
- Documenta la strategia in `/Modules/Lang/project_docs/laravel-localization-integration.md` e linka dal README

---

## 6. Checklist finale

- [ ] Tutte le route Folio sono wrappate dal gruppo localizzato
- [ ] I file `lang/{locale}/routes.php` sono completi e versionati
- [ ] I link nei Blade usano i metodi di LaravelLocalization
- [ ] I parametri dinamici sono gestiti in modo multilingua se necessario
- [ ] La cache delle route usa `route:trans:cache`
- [ ] La documentazione è aggiornata e linkata nei README

---

## 7. Collegamenti utili

- [mcamara/laravel-localization - GitHub](https://github.com/mcamara/laravel-localization)
- [Laravel Folio - Docs](https://laravel.com/project_docs/12.x/folio)
- [Traduzione route con mcamara](https://github.com/mcamara/laravel-localization#translated-routes)
- [Esempio di override parametri dinamici](https://github.com/mcamara/laravel-localization#translatable-route-parameters)
# Integrazione avanzata: mcamara/laravel-localization + Laravel Folio

## 1. Introduzione

Questa guida approfondisce l'integrazione tra [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) e [Laravel Folio](https://github.com/laravel/folio), con focus su:
- Localizzazione delle route Folio (file-based routing)
- Traduzione degli slug e dei parametri dinamici
- Best practice, criticità e raccomandazioni operative

---

## 2. Analisi tecnica e criticità

### 2.1. Come funziona Folio
- Genera route da `resources/views/pages` (ogni file Blade = una route)
- Supporta parametri dinamici (`[slug].blade.php` → `/qualcosa`)

### 2.2. Come funziona mcamara/laravel-localization
- Wrappa le route in un gruppo con prefisso lingua e middleware
- Permette la traduzione degli slug tramite `lang/{locale}/routes.php`
- Offre helper per URL localizzati e parametri tradotti

### 2.3. Punti critici
- Folio **non supporta nativamente** la traduzione degli slug: serve mappatura manuale
- Cache delle route: usare sempre `php artisan route:trans:cache`
- Parametri dinamici: richiedono override custom (vedi sotto)
- Fallback locale: va gestito sia lato Folio che localization

---

## 3. Passaggi operativi dettagliati

### 3.1. Wrappare tutte le route Folio nel gruppo localizzato

```php
use Laravel\Folio\Facades\Folio;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localize', 'localizationRedirect', 'localeViewPath'],
], function () {
    Folio::route('pages');
    // ...altre route
});
```

### 3.2. Traduzione degli slug Folio

#### a) File di traduzione degli slug

- Crea `lang/en/routes.php`, `lang/it/routes.php`, ecc.
- Esempio:
  ```php
  // lang/en/routes.php
  return [ 'about' => 'about', 'contact' => 'contact', ];
  // lang/it/routes.php
  return [ 'about' => 'chi-siamo', 'contact' => 'contatti', ];
  ```

#### b) Mappare le route Folio agli slug tradotti

- Folio non supporta la traduzione automatica degli slug: usa i nomi tradotti nei link e, se serve, crea route custom:
  ```php
  Route::get(LaravelLocalization::transRoute('routes.about'), function () {
      return view('pages.about');
  })->name('about');
  ```

#### c) Nei Blade Folio, usa sempre i metodi di LaravelLocalization

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('about')) }}">
    {{ __('About us') }}
</a>
```

### 3.3. Gestione avanzata dei parametri dinamici (slug, id, ecc.)

- Per tradurre parametri dinamici (es. `/it/articolo/slug-italiano` vs `/en/article/english-slug`):
  - Implementa l'interfaccia `LocalizedUrlRoutable` nel model
  - Override di `getLocalizedRouteKey($locale)` e `resolveRouteBinding($slug)`

**Esempio:**
```php
class Article extends Model implements \Mcamara\LaravelLocalization\Interfaces\LocalizedUrlRoutable
{
    public function getLocalizedRouteKey($locale)
    {
        return $this->getTranslation('slug', $locale);
    }
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where("slug->{$locale}", $value)->firstOrFail();
    }
}
```

- Richiede che il model abbia un campo `slug` multilingua (es. via spatie/laravel-translatable)

### 3.4. Cache delle route

- Usa **sempre** `php artisan route:trans:cache` per la cache delle route localizzate
- Non usare il comando standard `route:cache`

### 3.5. Testing

- Nei test, imposta il locale con:
  ```php
  protected function refreshApplicationWithLocale($locale)
  {
      self::tearDown();
      putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
      self::setUp();
  }
  ```

---

## 4. Best practice e raccomandazioni

- Versiona sempre i file `lang/{locale}/routes.php` e aggiorna la documentazione ad ogni nuova pagina Folio
- Usa sempre i metodi di LaravelLocalization per link e redirect nei Blade
- Testa la localizzazione sia per le route che per i contenuti delle pagine Folio
- Documenta la strategia in `/Modules/Lang/docs/laravel-localization-integration.md` e linka dal README
- Per la cache delle route, usa sempre `php artisan route:trans:cache`

---

## 5. Modifiche consigliate ai file del progetto

- Aggiorna `routes/web.php` per wrappare tutte le route Folio nel gruppo localizzato
- Crea/aggiorna i file `lang/{locale}/routes.php` per tutte le lingue supportate
- Nei Blade Folio, sostituisci tutti i link hardcoded con i metodi di LaravelLocalization
- Se usi parametri dinamici multilingua, aggiorna i model per supportare `LocalizedUrlRoutable`
- Documenta la strategia in `/Modules/Lang/docs/laravel-localization-integration.md` e linka dal README

---

## 6. Checklist finale

- [ ] Tutte le route Folio sono wrappate dal gruppo localizzato
- [ ] I file `lang/{locale}/routes.php` sono completi e versionati
- [ ] I link nei Blade usano i metodi di LaravelLocalization
- [ ] I parametri dinamici sono gestiti in modo multilingua se necessario
- [ ] La cache delle route usa `route:trans:cache`
- [ ] La documentazione è aggiornata e linkata nei README

---

## 7. Collegamenti utili

- [mcamara/laravel-localization - GitHub](https://github.com/mcamara/laravel-localization)
- [Laravel Folio - Docs](https://laravel.com/docs/12.x/folio)
- [Traduzione route con mcamara](https://github.com/mcamara/laravel-localization#translated-routes)
- [Esempio di override parametri dinamici](https://github.com/mcamara/laravel-localization#translatable-route-parameters)


<a id="laravel-localization-usage-d162ef9177"></a>

## Utilizzo di mcamara/laravel-localization

Fonte `laravel-localization-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Utilizzo di mcamara/laravel-localization"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Utilizzo di mcamara/laravel-localization

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come utilizzare correttamente il pacchetto `mcamara/laravel-localization`  per gestire la localizzazione delle URL e l'interfaccia multilingua.

## Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament e Folio gestiscono automaticamente le rotte
   - Non creare file di rotte personalizzati

2. **MAI creare controller personalizzati**
   - Utilizzare le funzionalità di Filament e Folio
   - Evitare di creare controller HTTP tradizionali

3. **Gestione della Localizzazione**
   - Utilizzare SEMPRE il pacchetto mcamara/laravel-localization
   - Seguire la documentazione ufficiale: https://github.com/mcamara/laravel-localization
   - Assicurarsi che tutti gli URL includano il prefisso della lingua

## Configurazione

Il pacchetto `mcamara/laravel-localization` è già configurato . La configurazione si trova in:
- `config/laravellocalization.php`

Le lingue supportate sono definite nella chiave `supportedLocales` di questo file.

## Utilizzo Corretto in Blade

### 1. Ottenere la Lingua Corrente

```php
// CORRETTO - Utilizzare LaravelLocalization::getCurrentLocale()
$currentLocale = LaravelLocalization::getCurrentLocale();

// ERRATO - Non utilizzare app()->getLocale() direttamente
$currentLocale = app()->getLocale();
```

### 2. Ottenere le Lingue Supportate

```php
// CORRETTO - Utilizzare LaravelLocalization::getSupportedLocales()
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    // $properties contiene 'name', 'script', 'native', 'regional'
    <span>{{ $properties['native'] }}</span>
@endforeach

// ERRATO - Non utilizzare array hardcoded
@foreach(['it' => 'Italiano', 'en' => 'English'] as $locale => $label)
    <span>{{ $label }}</span>
@endforeach
```

### 3. Generare URL Localizzati

```php
// CORRETTO - Utilizzare LaravelLocalization::getLocalizedURL()
<a href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>

// ERRATO - Non costruire URL manualmente
<a href="{{ '/en' . substr(request()->getPathInfo(), 3) }}">English</a>
```

### 4. Esempio di Selettore Lingua Completo

```php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        <x-dynamic-component
            :component="'ui-flags.' . ($currentLocale === 'en' ? 'gb' : $currentLocale)"
        />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component
                    :component="'ui-flags.' . ($localeCode === 'en' ? 'gb' : $localeCode)"
                />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade con il prefisso `ui-flags`.

### Utilizzo Corretto

```php
// Per la bandiera italiana
<x-ui-flags.it class="w-6 h-6" />

// Per la bandiera inglese (UK)
<x-ui-flags.gb class="w-6 h-6" />

// Utilizzo dinamico
@php
    $flagCode = $locale === 'en' ? 'gb' : $locale;
@endphp
<x-dynamic-component :component="'ui-flags.' . $flagCode" class="w-6 h-6" />
```

## Middleware e Configurazione

Il pacchetto utilizza diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRedirectFilter` - Reindirizza all'URL localizzato
2. `LaravelLocalizationViewPath` - Imposta il percorso della vista localizzata
3. `LaravelLocalizationRoutes` - Gestisce le rotte localizzate

Questi middleware sono già configurati  e non è necessario modificarli.

## Errori Comuni da Evitare

1. **Utilizzo di route() per rotte localizzate**
   ```php
   // ERRATO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
   ```

2. **Costruzione manuale degli URL localizzati**
   ```php
   // ERRATO
   <a href="{{ '/' . $locale . '/pages/about' }}">About</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL($locale, route('pages.about')) }}">About</a>
   ```

3. **Utilizzo di app()->setLocale() direttamente**
   ```php
   // ERRATO
   @php app()->setLocale('it') @endphp

   // CORRETTO - Lasciare che il middleware gestisca la locale
   // Non modificare manualmente la locale
   ```

## Esempi Pratici

### Esempio 1: Header con Selettore Lingua

```php
// /laravel/Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-dynamic-component :component="'ui-flags.' . $flagCode" />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            @php
                $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
            @endphp
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component :component="'ui-flags.' . $flagCode" />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

### Esempio 2: Configurazione JSON per Header

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "pub_theme::components.blocks.language-selector"
    }
}
```

## Componenti Bandiera

### Implementazione Corretta
```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi
1. **Coerenza**: Usa i componenti nativi di Filament
2. **Tema Scuro**: Supporto automatico
3. **Accessibilità**: Componenti ottimizzati
4. **Manutenibilità**: Codice pulito e standardizzato

## Riferimenti

- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
# Utilizzo di mcamara/laravel-localization

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come utilizzare correttamente il pacchetto `mcamara/laravel-localization`  per gestire la localizzazione delle URL e l'interfaccia multilingua.

## Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament e Folio gestiscono automaticamente le rotte
   - Non creare file di rotte personalizzati

2. **MAI creare controller personalizzati**
   - Utilizzare le funzionalità di Filament e Folio
   - Evitare di creare controller HTTP tradizionali

3. **Gestione della Localizzazione**
   - Utilizzare SEMPRE il pacchetto mcamara/laravel-localization
   - Seguire la documentazione ufficiale: https://github.com/mcamara/laravel-localization
   - Assicurarsi che tutti gli URL includano il prefisso della lingua

## Configurazione

Il pacchetto `mcamara/laravel-localization` è già configurato . La configurazione si trova in:
- `config/laravellocalization.php`

Le lingue supportate sono definite nella chiave `supportedLocales` di questo file.

## Utilizzo Corretto in Blade

### 1. Ottenere la Lingua Corrente

```php
// CORRETTO - Utilizzare LaravelLocalization::getCurrentLocale()
$currentLocale = LaravelLocalization::getCurrentLocale();

// ERRATO - Non utilizzare app()->getLocale() direttamente
$currentLocale = app()->getLocale();
```

### 2. Ottenere le Lingue Supportate

```php
// CORRETTO - Utilizzare LaravelLocalization::getSupportedLocales()
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    // $properties contiene 'name', 'script', 'native', 'regional'
    <span>{{ $properties['native'] }}</span>
@endforeach

// ERRATO - Non utilizzare array hardcoded
@foreach(['it' => 'Italiano', 'en' => 'English'] as $locale => $label)
    <span>{{ $label }}</span>
@endforeach
```

### 3. Generare URL Localizzati

```php
// CORRETTO - Utilizzare LaravelLocalization::getLocalizedURL()
<a href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>

// ERRATO - Non costruire URL manualmente
<a href="{{ '/en' . substr(request()->getPathInfo(), 3) }}">English</a>
```

### 4. Esempio di Selettore Lingua Completo

```php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        <x-dynamic-component
            :component="'ui-flags.' . ($currentLocale === 'en' ? 'gb' : $currentLocale)"
        />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component
                    :component="'ui-flags.' . ($localeCode === 'en' ? 'gb' : $localeCode)"
                />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade con il prefisso `ui-flags`.

### Utilizzo Corretto

```php
// Per la bandiera italiana
<x-ui-flags.it class="w-6 h-6" />

// Per la bandiera inglese (UK)
<x-ui-flags.gb class="w-6 h-6" />

// Utilizzo dinamico
@php
    $flagCode = $locale === 'en' ? 'gb' : $locale;
@endphp
<x-dynamic-component :component="'ui-flags.' . $flagCode" class="w-6 h-6" />
```

## Middleware e Configurazione

Il pacchetto utilizza diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRedirectFilter` - Reindirizza all'URL localizzato
2. `LaravelLocalizationViewPath` - Imposta il percorso della vista localizzata
3. `LaravelLocalizationRoutes` - Gestisce le rotte localizzate

Questi middleware sono già configurati  e non è necessario modificarli.

## Errori Comuni da Evitare

1. **Utilizzo di route() per rotte localizzate**
   ```php
   // ERRATO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
   ```

2. **Costruzione manuale degli URL localizzati**
   ```php
   // ERRATO
   <a href="{{ '/' . $locale . '/pages/about' }}">About</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL($locale, route('pages.about')) }}">About</a>
   ```

3. **Utilizzo di app()->setLocale() direttamente**
   ```php
   // ERRATO
   @php app()->setLocale('it') @endphp

   // CORRETTO - Lasciare che il middleware gestisca la locale
   // Non modificare manualmente la locale
   ```

## Esempi Pratici

### Esempio 1: Header con Selettore Lingua

```php
// /laravel/Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-dynamic-component :component="'ui-flags.' . $flagCode" />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            @php
                $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
            @endphp
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component :component="'ui-flags.' . $flagCode" />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

### Esempio 2: Configurazione JSON per Header

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "pub_theme::components.blocks.language-selector"
    }
}
```

## Componenti Bandiera

### Implementazione Corretta
```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi
1. **Coerenza**: Usa i componenti nativi di Filament
2. **Tema Scuro**: Supporto automatico
3. **Accessibilità**: Componenti ottimizzati
4. **Manutenibilità**: Codice pulito e standardizzato

## Riferimenti

- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)


<a id="laravel-localization-4945cbf47f"></a>

## Laravel Localization

Fonte `laravel-localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel Localization"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` offre un modo semplice per implementare la localizzazione in applicazioni Laravel. Questo documento analizza le funzionalità del pacchetto e suggerisce modifiche utili per il nostro progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Analisi del Progetto `<nome progetto>`

Dopo aver analizzato il progetto, ho notato che la localizzazione degli URL è già implementata seguendo la regola fondamentale di includere il prefisso della lingua come primo segmento del percorso (`/{locale}/{sezione}/{risorsa}`). Tuttavia, ci sono aree che possono essere migliorate:

1. **Middleware per Redirect**: Potremmo implementare `LocaleSessionRedirect` o `LocaleCookieRedirect` per gestire automaticamente il redirect basato sulla lingua dell'utente.
2. **URL Localizzati**: Utilizzare gli helper del pacchetto per generare URL localizzati in modo più efficiente.
3. **Route Tradotte**: Implementare la traduzione dei parametri delle route per una user experience più coerente.
4. **Language Selector**: Creare un selettore di lingua per permettere agli utenti di cambiare lingua facilmente.

## Modifiche Suggerite

- **Configurazione del Pacchetto**: Aggiungere `mcamara/laravel-localization` come dipendenza nel `composer.json` e configurare i file di configurazione per supportare le lingue desiderate (es. italiano e inglese).
- **Registrazione del Middleware**: Registrare i middleware forniti dal pacchetto per gestire i redirect basati sulla lingua.
- **Implementazione di Helper**: Utilizzare gli helper per ottenere informazioni sulla lingua corrente e generare URL localizzati.
- **Creazione di un Selettore di Lingua**: Aggiungere un componente UI per permettere agli utenti di selezionare la lingua preferita.
- **Documentazione**: Aggiornare la documentazione del progetto per includere istruzioni sull'uso del pacchetto e sulle convenzioni di localizzazione.

## Conclusione

L'implementazione di `mcamara/laravel-localization` nel progetto `<nome progetto>` migliorerebbe la gestione della localizzazione, rendendo l'applicazione più accessibile e user-friendly per utenti di diverse lingue. Le modifiche suggerite non richiedono cambiamenti significativi al codice esistente, ma offrono un notevole miglioramento in termini di funzionalità e esperienza utente.
# Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` offre un modo semplice per implementare la localizzazione in applicazioni Laravel. Questo documento analizza le funzionalità del pacchetto e suggerisce modifiche utili per il nostro progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Analisi del Progetto `<nome progetto>`

Dopo aver analizzato il progetto, ho notato che la localizzazione degli URL è già implementata seguendo la regola fondamentale di includere il prefisso della lingua come primo segmento del percorso (`/{locale}/{sezione}/{risorsa}`). Tuttavia, ci sono aree che possono essere migliorate:

1. **Middleware per Redirect**: Potremmo implementare `LocaleSessionRedirect` o `LocaleCookieRedirect` per gestire automaticamente il redirect basato sulla lingua dell'utente.
2. **URL Localizzati**: Utilizzare gli helper del pacchetto per generare URL localizzati in modo più efficiente.
3. **Route Tradotte**: Implementare la traduzione dei parametri delle route per una user experience più coerente.
4. **Language Selector**: Creare un selettore di lingua per permettere agli utenti di cambiare lingua facilmente.

## Modifiche Suggerite

- **Configurazione del Pacchetto**: Aggiungere `mcamara/laravel-localization` come dipendenza nel `composer.json` e configurare i file di configurazione per supportare le lingue desiderate (es. italiano e inglese).
- **Registrazione del Middleware**: Registrare i middleware forniti dal pacchetto per gestire i redirect basati sulla lingua.
- **Implementazione di Helper**: Utilizzare gli helper per ottenere informazioni sulla lingua corrente e generare URL localizzati.
- **Creazione di un Selettore di Lingua**: Aggiungere un componente UI per permettere agli utenti di selezionare la lingua preferita.
- **Documentazione**: Aggiornare la documentazione del progetto per includere istruzioni sull'uso del pacchetto e sulle convenzioni di localizzazione.

## Conclusione

L'implementazione di `mcamara/laravel-localization` nel progetto `<nome progetto>` migliorerebbe la gestione della localizzazione, rendendo l'applicazione più accessibile e user-friendly per utenti di diverse lingue. Le modifiche suggerite non richiedono cambiamenti significativi al codice esistente, ma offrono un notevole miglioramento in termini di funzionalità e esperienza utente.
# Laravel Localization Metadata for Cursor

## Context

This document provides metadata for Cursor about the integration of `mcamara/laravel-localization` into the `<nome progetto>` project.
# Laravel Localization Metadata for Cursor

## Context

This document provides metadata for Cursor about the integration of `mcamara/laravel-localization` into the `<nome progetto>` project.

## Key Points

- **Package**: `mcamara/laravel-localization`
- **Purpose**: Enhance localization capabilities in Laravel applications.
- **Suggested Actions**:
  - Add package to `composer.json`.
  - Configure supported languages.
  - Register middleware for language redirects.
  - Implement language selector UI component.
- **Benefits**: Improved user experience with localized URLs and translated routes.

# Regola: Vietato usare chiavi che terminano con `.navigation` nei file di traduzione

- Usa sempre la struttura array per navigation:
  ```php
  'navigation' => [
      'label' => 'Gestione Pazienti',
      'group' => 'Pazienti',
      'icon' => 'heroicon-o-user-group',
      'color' => 'primary',
  ],
  ```
- Consulta anche:
  - [translation-keys-best-practices.md](../translation-keys-best-practices.md)
  - [translation_keys_rules.md](../translation_keys_rules.md)
  - [filament-translations.md](../filament-translations.md)
  - [docs <nome progetto>](../../../<nome progetto>/docs/translations.md)
## Modifiche Suggerite

- **Configurazione del Pacchetto**: Aggiungere `mcamara/laravel-localization` come dipendenza nel `composer.json` e configurare i file di configurazione per supportare le lingue desiderate (es. italiano e inglese).
- **Registrazione del Middleware**: Registrare i middleware forniti dal pacchetto per gestire i redirect basati sulla lingua.
- **Implementazione di Helper**: Utilizzare gli helper per ottenere informazioni sulla lingua corrente e generare URL localizzati.
- **Creazione di un Selettore di Lingua**: Aggiungere un componente UI per permettere agli utenti di selezionare la lingua preferita.
- **Documentazione**: Aggiornare la documentazione del progetto per includere istruzioni sull'uso del pacchetto e sulle convenzioni di localizzazione.

## Conclusione

L'implementazione di `mcamara/laravel-localization` nel progetto `<nome progetto>` migliorerebbe la gestione della localizzazione, rendendo l'applicazione più accessibile e user-friendly per utenti di diverse lingue. Le modifiche suggerite non richiedono cambiamenti significativi al codice esistente, ma offrono un notevole miglioramento in termini di funzionalità e esperienza utente.
# Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` offre un modo semplice per implementare la localizzazione in applicazioni Laravel. Questo documento analizza le funzionalità del pacchetto e suggerisce modifiche utili per il nostro progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Analisi del Progetto `<nome progetto>`

Dopo aver analizzato il progetto, ho notato che la localizzazione degli URL è già implementata seguendo la regola fondamentale di includere il prefisso della lingua come primo segmento del percorso (`/{locale}/{sezione}/{risorsa}`). Tuttavia, ci sono aree che possono essere migliorate:

1. **Middleware per Redirect**: Potremmo implementare `LocaleSessionRedirect` o `LocaleCookieRedirect` per gestire automaticamente il redirect basato sulla lingua dell'utente.
2. **URL Localizzati**: Utilizzare gli helper del pacchetto per generare URL localizzati in modo più efficiente.
3. **Route Tradotte**: Implementare la traduzione dei parametri delle route per una user experience più coerente.
4. **Language Selector**: Creare un selettore di lingua per permettere agli utenti di cambiare lingua facilmente.

## Modifiche Suggerite

- **Configurazione del Pacchetto**: Aggiungere `mcamara/laravel-localization` come dipendenza nel `composer.json` e configurare i file di configurazione per supportare le lingue desiderate (es. italiano e inglese).
- **Registrazione del Middleware**: Registrare i middleware forniti dal pacchetto per gestire i redirect basati sulla lingua.
- **Implementazione di Helper**: Utilizzare gli helper per ottenere informazioni sulla lingua corrente e generare URL localizzati.
- **Creazione di un Selettore di Lingua**: Aggiungere un componente UI per permettere agli utenti di selezionare la lingua preferita.
- **Documentazione**: Aggiornare la documentazione del progetto per includere istruzioni sull'uso del pacchetto e sulle convenzioni di localizzazione.

## Conclusione

L'implementazione di `mcamara/laravel-localization` nel progetto `<nome progetto>` migliorerebbe la gestione della localizzazione, rendendo l'applicazione più accessibile e user-friendly per utenti di diverse lingue. Le modifiche suggerite non richiedono cambiamenti significativi al codice esistente, ma offrono un notevole miglioramento in termini di funzionalità e esperienza utente.


<a id="laravel-localization-8dcd941576"></a>

## Laravel Localization

Fonte `laravel_localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel Localization"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` offre un modo semplice per implementare la localizzazione in applicazioni Laravel. Questo documento analizza le funzionalità del pacchetto e suggerisce modifiche utili per il nostro progetto `saluteora`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Analisi del Progetto `saluteora`

Dopo aver analizzato il progetto, ho notato che la localizzazione degli URL è già implementata seguendo la regola fondamentale di includere il prefisso della lingua come primo segmento del percorso (`/{locale}/{sezione}/{risorsa}`). Tuttavia, ci sono aree che possono essere migliorate:

1. **Middleware per Redirect**: Potremmo implementare `LocaleSessionRedirect` o `LocaleCookieRedirect` per gestire automaticamente il redirect basato sulla lingua dell'utente.
2. **URL Localizzati**: Utilizzare gli helper del pacchetto per generare URL localizzati in modo più efficiente.
3. **Route Tradotte**: Implementare la traduzione dei parametri delle route per una user experience più coerente.
4. **Language Selector**: Creare un selettore di lingua per permettere agli utenti di cambiare lingua facilmente.

## Modifiche Suggerite

- **Configurazione del Pacchetto**: Aggiungere `mcamara/laravel-localization` come dipendenza nel `composer.json` e configurare i file di configurazione per supportare le lingue desiderate (es. italiano e inglese).
- **Registrazione del Middleware**: Registrare i middleware forniti dal pacchetto per gestire i redirect basati sulla lingua.
- **Implementazione di Helper**: Utilizzare gli helper per ottenere informazioni sulla lingua corrente e generare URL localizzati.
- **Creazione di un Selettore di Lingua**: Aggiungere un componente UI per permettere agli utenti di selezionare la lingua preferita.
- **Documentazione**: Aggiornare la documentazione del progetto per includere istruzioni sull'uso del pacchetto e sulle convenzioni di localizzazione.

## Conclusione

L'implementazione di `mcamara/laravel-localization` nel progetto `saluteora` migliorerebbe la gestione della localizzazione, rendendo l'applicazione più accessibile e user-friendly per utenti di diverse lingue. Le modifiche suggerite non richiedono cambiamenti significativi al codice esistente, ma offrono un notevole miglioramento in termini di funzionalità e esperienza utente.


<a id="laravel-localization-complete-71417d998e"></a>

## Guida Completa a Laravel Localization

Fonte `laravel_localization_complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida Completa a Laravel Localization"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Guida Completa a Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` è una soluzione potente per implementare la localizzazione in applicazioni Laravel. Questa guida, basata sul corso di Laravel Daily, fornisce istruzioni dettagliate per l'installazione, la configurazione e l'uso del pacchetto nel progetto `saluteora`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Installazione

Per installare il pacchetto, seguire questi passaggi:

1. **Installazione del Pacchetto**:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. **Pubblicazione del File di Configurazione**:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. **Registrazione del Middleware**:
   Modificare il file `app/Http/Kernel.php` per aggiungere i middleware necessari:
   ```php
   protected $routeMiddleware = [
       // ...
       'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
       'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
   ];
   ```

## Configurazione delle Route

Per configurare le route con il prefisso della lingua, modificare il file `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    // altre route...
    require __DIR__ . '/auth.php';
});
```

Questo codice:
- Aggiunge il prefisso della lingua agli URL (es. `/en/` o `/es/`).
- Reindirizza l'utente alla lingua corretta se non la sta utilizzando.
- Tenta di indovinare la lingua dell'utente basandosi sulle impostazioni del browser.

## Abilitazione di Diverse Lingue

Modificare il file `config/laravellocalization.php` per abilitare le lingue desiderate:

```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
],
```

## Aggiunta di un Selettore di Lingua

Aggiungere un selettore di lingua alla navigazione dell'applicazione modificando il file `resources/views/layouts/navigation.blade.php`:

```php
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                :active="$localeCode === app()->getLocale()"
                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ ucfirst($properties['native']) }}
    </x-nav-link>
@endforeach
```

## Correzione della Cache delle Route

Per utilizzare la cache delle route con questo pacchetto, modificare il file `app/Providers/RouteServiceProvider.php`:

```php
class RouteServiceProvider extends ServiceProvider
{
    use \Mcamara\LaravelLocalization\Traits\LoadsTranslatedCachedRoutes;
    // ...
}
```

Utilizzare i seguenti comandi per la cache delle route:
- Invece di `php artisan route:cache`, usare `php artisan route:trans:cache`.
- Invece di `php artisan route:clear`, usare `php artisan route:trans:clear`.

## Visualizzazione di Tutte le Route

Per visualizzare un elenco dettagliato delle route tradotte, utilizzare:
```bash
php artisan route:trans:list {locale}
```

## Funzionalità Estese del Pacchetto

### Mostrare o Nascondere la Lingua Predefinita nell'URL

Modificare `config/laravellocalization.php` per nascondere la lingua predefinita:

```php
'hideDefaultLocaleInURL' => true,
```

### Ignorare Route Specifiche

Per ignorare la localizzazione di alcune route, aggiungerle a `config/laravellocalization.php`:

```php
'urlsIgnored' => [
    '/queue-check',
],
```

### Traduzione delle Route

Per tradurre le route, aggiungere il middleware `localize` al gruppo di route in `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    // route tradotte...
});
```

Creare file di traduzione per le route in `resources/lang/{locale}/routes.php`. Ad esempio:

- Per l'inglese (`resources/lang/en/routes.php`):
  ```php
  return [
      'dashboard' => 'dashboard',
  ];
  ```

- Per l'italiano (`resources/lang/it/routes.php`):
  ```php
  return [
      'dashboard' => 'cruscotto',
  ];
  ```

Modificare le route per utilizzare la traduzione:

```php
Route::get(LaravelLocalization::transRoute('routes.dashboard'), [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
```

## Problemi con le Route Tradotte

Si noti che il metodo POST non funziona con le route tradotte. Utilizzare `LaravelLocalization::localizeUrl($route)` invece di `route()` per i form POST.

## Integrazione con Livewire

Se si utilizza Livewire, potrebbe essere necessario modificare il file `App/Providers/AppServiceProvider.php` per gestire correttamente gli aggiornamenti:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
    // ...
}
```

## Conclusione

Il pacchetto `mcamara/laravel-localization` offre un controllo versatile sulla localizzazione delle route. Combinato con la traduzione di testi statici, rende l'applicazione multilingue facile da gestire e user-friendly. Questa guida fornisce tutte le informazioni necessarie per implementare il pacchetto nel progetto `saluteora`, rispettando le convenzioni di localizzazione degli URL e migliorando l'esperienza utente.

## Risorse

- Repository GitHub: [LaravelDaily/laravel11-localization-course](https://github.com/LaravelDaily/laravel11-localization-course/tree/lesson/packages/mcamara-laravel-localization)
- Documentazione Ufficiale: [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)


<a id="laravel-localization-folio-053a286810"></a>

## Integrazione tra mcamara/laravel-localization e Laravel Folio

Fonte `laravel_localization_folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione tra mcamara/laravel-localization e Laravel Folio"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integrazione tra mcamara/laravel-localization e Laravel Folio

## Obiettivo
Fornire una guida pratica e dettagliata per integrare la localizzazione delle rotte (mcamara/laravel-localization) con il routing file-based di **Laravel Folio**, garantendo URL localizzati, contenuti multilingua e compatibilità con le best practice Laravel.

---

## 1. Cos'è Laravel Folio?
- **Folio** è il sistema di routing file-based introdotto in Laravel 11+, che permette di definire le rotte tramite la struttura delle cartelle e dei file in `resources/views/pages`.
- Ogni file Blade in questa cartella diventa una rotta accessibile via URL.

---

## 2. Sfida dell'integrazione
- **mcamara/laravel-localization** si basa su gruppi di rotte Laravel classici (`Route::group`) per aggiungere il prefisso della lingua e gestire la localizzazione.
- **Folio** genera le rotte in modo automatico, senza passare da `routes/web.php`.
- È necessario assicurarsi che tutte le rotte Folio siano "wrappate" dal middleware di localizzazione e che i path siano localizzati.

---

## 3. Best Practice per l'integrazione

### a) Registrazione delle rotte Folio nel gruppo localizzato
**Soluzione consigliata:**
- Registra Folio **dentro** il gruppo di localizzazione, esattamente come faresti con le rotte classiche.

Esempio in `routes/web.php`:
```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Laravel\Folio\Folio;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localize', 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Folio::route(resource_path('views/pages'));
        // ...altre rotte classiche se necessario
    }
);
```
**Risultato:**
Tutte le pagine Folio saranno accessibili con il prefisso lingua (`/it/about`, `/en/about`, ecc).

---

### b) Traduzione dei path delle pagine Folio
- Di default, i path Folio sono basati sul nome del file (es: `about.blade.php` → `/about`).
- Per avere path localizzati (es: `/it/chi-siamo` invece di `/it/about`), sfrutta la funzionalità di **route translation mapping** di mcamara/laravel-localization.

**Procedura:**
1. Crea i file di mapping in `lang/{locale}/routes.php`:
    ```php
    // lang/it/routes.php
    return [
        'about' => 'chi-siamo',
        'contact' => 'contatti',
    ];
    ```
2. Quando generi link o usi redirect, usa sempre:
    ```php
    route(LaravelLocalization::transRoute('routes.about'))
    ```
3. Se vuoi che anche Folio generi le rotte con path tradotti, valuta di creare symlink o duplicati dei file Blade con nomi localizzati, oppure implementa una logica custom (ad oggi Folio non supporta nativamente il mapping automatico dei path tramite array di traduzioni).

**Nota:**
Se la localizzazione dei path è fondamentale, valuta se usare ancora le rotte classiche per le pagine che richiedono path tradotti, oppure contribuisci/estendi Folio per supportare questa feature.

---

### c) Middleware e sessione
- Il middleware di mcamara/laravel-localization gestisce la lingua tramite sessione, cookie e URL.
- Assicurati che il middleware sia applicato a tutte le rotte Folio (come nell'esempio sopra).
- Se usi componenti Livewire/Volt nelle pagine Folio, la lingua sarà già impostata correttamente.

---

### d) Language Switcher
- Usa sempre gli helper di mcamara per generare i link di cambio lingua:
    ```blade
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
            {{ $properties['native'] }}
        </a>
    @endforeach
    ```
- Inserisci il language switcher in un layout Blade condiviso da tutte le pagine Folio.

---

### e) Caching delle rotte
- Per cache-izzare le rotte localizzate, usa **solo**:
    ```
    php artisan route:trans:cache
    ```
  e **non** il comando standard `route:cache`.
- Segui le istruzioni aggiornate nella [documentazione ufficiale](https://github.com/mcamara/laravel-localization#caching-routes) per Laravel 11+.

---

## 4. FAQ e problemi comuni
- **Perché una pagina Folio non viene localizzata?**
  Verifica che la registrazione di Folio sia dentro il gruppo di localizzazione e che il middleware sia applicato.
- **Come traduco i path delle pagine Folio?**
  Ad oggi serve una soluzione custom (symlink, duplicati, override di Folio) oppure accetta che i path siano in inglese ma i contenuti localizzati.
- **Come gestisco redirect e link?**
  Usa sempre `route(LaravelLocalization::transRoute('routes.nome'))` per generare URL localizzati.
- **Come gestisco i form POST?**
  Usa sempre l'helper `localizeURL` per l'action dei form:
  ```blade
  <form action="{{ LaravelLocalization::localizeURL('/contatti') }}" method="POST">
  ```

---

## 5. Checklist
- [ ] Folio è registrato dentro il gruppo localizzato.
- [ ] Tutti i link e redirect usano helper di localizzazione.
- [ ] I path delle pagine sono localizzati (se necessario) tramite mapping o workaround.
- [ ] Il language switcher è presente in tutti i layout.
- [ ] La cache delle rotte usa solo `route:trans:cache`.

---

## 6. Modifiche consigliate ai file del progetto
- **routes/web.php**:
  Sposta la registrazione di Folio dentro il gruppo localizzato.
- **lang/{locale}/routes.php**:
  Aggiungi mapping per i path delle pagine Folio se vuoi path tradotti.
- **layouts Blade**:
  Inserisci il language switcher in tutti i layout usati da Folio.
- **Documentazione**:
  Aggiorna sempre questa guida ogni volta che cambi la struttura delle pagine o la strategia di localizzazione.

---

## 7. Collegamenti correlati
- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Folio](https://laravel.com/docs/12.x/folio)
- [Esempio di mapping rotte](https://github.com/mcamara/laravel-localization#translated-routes)
- [FAQ e problemi comuni](/var/www/html/saluteora/laravel/Modules/Lang/docs/translations-faq.md)
- [Guida language switcher](/var/www/html/saluteora/laravel/Modules/Lang/docs/README.md)

---

**Se vuoi che aggiorni direttamente la documentazione o vuoi esempi pratici di override/mapping path Folio, chiedi pure!**


<a id="laravel-localization-folio-integration-8017322169"></a>

## Integration of Mcamara Laravel Localization with Laravel Folio

Fonte `laravel_localization_folio_integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integration of Mcamara Laravel Localization with Laravel Folio"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integration of Mcamara Laravel Localization with Laravel Folio

## Overview
In the `saluteora` project, providing a multi-language experience with localized URLs is essential for accessibility and SEO. This document explores the integration between [`mcamara/laravel-localization`](https://github.com/mcamara/laravel-localization) and [`laravel/folio`](https://github.com/laravel/folio), ensuring that our page routing system supports language prefixes and locale-specific content in a healthcare context.

## Purpose of Integration
- **Localized URLs**: Enable language prefixes in URLs (e.g., `/en/services`, `/it/servizi`) for better user experience and SEO.
- **Dynamic Page Routing**: Use Laravel Folio for managing page routes directly from Blade files while maintaining locale awareness.
- **Seamless Language Switching**: Ensure users can switch languages without breaking page navigation or losing context.

## Analysis of Components

### Mcamara Laravel Localization
This package provides robust tools for:
- Managing localized routes with prefixes.
- Middleware to detect and set the application locale based on URL or user preference.
- Helpers for generating localized URLs and handling language switching.

Key features relevant to Folio integration:
- **Route Translation**: Automatically prepends locale to routes.
- **Locale Detection**: Determines the current locale from URL segments.
- **URL Generation**: Generates URLs with the appropriate locale prefix via the `route()` and `url()` helpers.

### Laravel Folio
Folio is a page-based routing system for Laravel that:
- Maps URLs directly to Blade view files based on their file path.
- Simplifies routing for static or semi-static pages by eliminating the need for explicit route definitions.
- Supports middleware application at the page level.

Challenges with localization:
- Folio's automatic routing does not inherently account for locale prefixes.
- Direct file-to-URL mapping may conflict with dynamic locale segments in URLs.

## Integration Challenges
1. **URL Structure Conflict**: Folio maps URLs directly to file paths (e.g., `/about` to `resources/views/pages/about.blade.php`), but `laravel-localization` prepends a locale (e.g., `/en/about`), potentially causing mismatches.
2. **Locale Detection**: Ensuring Folio pages respect the locale set by `laravel-localization` middleware.
3. **Language Switching**: Maintaining the correct URL structure when users switch languages on Folio-managed pages.
4. **Route Generation**: Adapting Folio's simplicity with `laravel-localization`'s need for localized route names or prefixes.

## Integration Solution

### Step 1: Installation and Setup
Ensure both packages are installed:
```bash
composer require mcamara/laravel-localization
composer require laravel/folio
```
Publish configuration for `laravel-localization`:
```bash
php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```
Set up Folio as per Laravel documentation, typically in a service provider or `routes/web.php`:
```php
use Laravel\Folio\Folio;

Folio::path(resource_path('views/pages'))->middleware([
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
    '*'.':'.\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
]);
```

### Step 2: Configuration
Configure supported locales in `config/laravellocalization.php`:
```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
],
'useAcceptLanguageHeader' => true,
'hideDefaultLocaleInURL' => false,
```

### Step 3: Middleware Integration
Ensure that Folio routes are processed by `laravel-localization` middleware to handle locale detection and redirection. In a service provider (e.g., `AppServiceProvider`):
```php
public function boot()
{
    Folio::path(resource_path('views/pages'))->middleware([
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class,
    ]);
}
```
Alternatively, apply middleware globally in `bootstrap/app.php` to cover all routes, including Folio:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRedirectFilter::class);
    $middleware->append(\Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationViewPath::class);
})
```

### Step 4: Handling Folio Routes with Locale Prefixes
Folio's direct mapping needs adjustment to account for locale prefixes. Since Folio doesn't natively support dynamic prefixes, we can use a custom approach:

#### Option 1: Custom Folio Middleware
Create a middleware to strip the locale prefix before Folio processes the route:
```php
// app/Http/Middleware/HandleFolioLocalization.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class HandleFolioLocalization
{
    public function handle(Request $request, Closure $next)
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $path = $request->path();
        if (strpos($path, $locale) === 0) {
            $newPath = substr($path, strlen($locale) + 1);
            $request->server->set('REQUEST_URI', '/' . $newPath);
        }
        return $next($request);
    }
}
```
Register this middleware specifically for Folio routes after the `LaravelLocalization` middleware:
```php
Folio::path(resource_path('views/pages'))->middleware([
    \Mcamara\LaravelLocalization\Middlewares\LaravelLocalizationRoutes::class,
    \App\Http\Middleware\HandleFolioLocalization::class,
]);
```

#### Option 2: Folder Structure for Localized Pages
Organize Folio pages with locale subfolders (e.g., `resources/views/pages/en/about.blade.php`, `resources/views/pages/it/about.blade.php`) and use a custom Folio resolver or middleware to select the correct folder based on locale. However, this approach may require significant customization of Folio's routing logic and is less recommended due to maintenance overhead.

### Step 5: URL Generation in Blade Files
Ensure that links in Folio-managed Blade files respect localization. Use `laravel-localization`'s helpers:
```php
<!-- resources/views/pages/about.blade.php -->
<a href="{{ LaravelLocalization::getLocalizedURL(null, route('home')) }}">Home</a>
```
Or directly with the route helper:
```php
<a href="{{ route('home', [], false) }}">Home</a>
```
Ensure `routeIs()` helper accounts for locale when checking active routes:
```php
<li class="{{ routeIs('about') ? 'active' : '' }}">
    <a href="{{ route('about', [], false) }}">About</a>
</li>
```

### Step 6: Language Switching for Folio Pages
When implementing a language switcher, ensure it redirects to the localized version of the current Folio page:
```php
// app/Http/Controllers/ChangeLanguageController.php
public function __invoke($locale)
{
    if (!array_key_exists($locale, LaravelLocalization::getSupportedLocales())) {
        return redirect()->back();
    }
    if (Auth::check()) {
        Auth::user()->update(['language' => $locale]);
    }
    session()->put('locale', $locale);
    return redirect(LaravelLocalization::getLocalizedURL($locale, url()->current()));
}
```

## Best Practices for `saluteora`
1. **Consistent Locale Prefix**: Always show the locale in URLs (`hideDefaultLocaleInURL = false`) to maintain clarity, especially important in healthcare contexts where users must be certain of the language they're viewing.
2. **Custom Middleware**: Use the `HandleFolioLocalization` middleware approach to handle locale prefixes without altering Folio's core functionality.
3. **Localized Content**: Ensure content within Folio pages is fetched based on `app()->getLocale()` to display language-specific data.
4. **SEO Considerations**: Leverage `laravel-localization`'s ability to generate hreflang tags in Folio pages for better international SEO:
    ```php
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, route('about', [], false)) }}" />
    @endforeach
    ```
5. **Testing**: Test navigation across languages to ensure URLs maintain the correct locale prefix and content matches the selected language.

## Potential Pitfalls and Solutions
- **Pitfall**: Folio pages not recognizing locale prefixes, leading to 404 errors.
  - **Solution**: Ensure the custom middleware correctly adjusts the request path before Folio processes it.
- **Pitfall**: Language switcher redirecting to incorrect URLs for Folio pages.
  - **Solution**: Use `LaravelLocalization::getLocalizedURL()` for accurate redirection.
- **Pitfall**: Performance impact from multiple middleware layers.
  - **Solution**: Optimize middleware execution and cache locale settings where possible.

## Conclusion
Integrating `mcamara/laravel-localization` with `laravel/folio` requires careful handling of URL prefixes and middleware to ensure seamless localized routing. By using a custom middleware to manage locale prefixes and leveraging `laravel-localization`'s helpers for URL generation, `saluteora` can provide a robust multi-language experience for healthcare users while maintaining the simplicity of Folio's page-based routing. This approach ensures accessibility, SEO benefits, and user-friendly navigation across languages.


<a id="laravel-localization-implementation-2c3292a65d"></a>

## Implementazione della Localizzazione

Fonte `laravel_localization_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Implementazione della Localizzazione "
module: "Lang"
type: concept
tags: [test]
created: 2026-07-14
updated: 2026-07-14
qmd: "test"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Implementazione della Localizzazione

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni Lang](/laravel/Modules/Lang/docs/TRANSLATION_KEYS_RULES.md)
- [Componenti SVG Bandiere](/laravel/Modules/UI/docs/FLAGS_COMPONENTS.md)
- [Implementazione Header](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

<main module> utilizza il pacchetto `mcamara/laravel-localization` per gestire la localizzazione dell'applicazione. Questo documento descrive come implementare correttamente il selettore di lingue e come utilizzare le funzioni del pacchetto.

## Regole Fondamentali

1. **NON creare rotte personalizzate** per la gestione delle lingue (come `language.switch`)
2. **NON creare controller specifici** per la gestione delle lingue
3. Utilizzare **ESCLUSIVAMENTE** le funzioni native del pacchetto `mcamara/laravel-localization`
4. Filament e Folio gestiscono già la localizzazione, non è necessario implementare logiche personalizzate

## Funzioni del Pacchetto `mcamara/laravel-localization`

### Ottenere la Lingua Corrente

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$currentLocale = LaravelLocalization::getCurrentLocale();
```

### Ottenere le Lingue Supportate

```php
$supportedLocales = LaravelLocalization::getSupportedLocales();
```

### Generare URL Localizzati

```php
$url = LaravelLocalization::getLocalizedURL('it'); // URL per la lingua italiana
$url = LaravelLocalization::getLocalizedURL('en'); // URL per la lingua inglese
```

## Implementazione Corretta del Selettore di Lingue

### Componente Blade

```blade
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        class="flex items-center space-x-2 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors duration-200"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-ui-flags.{{ $flagCode }} class="w-6 h-4" />
        <span class="text-sm font-medium text-white">{{ strtoupper($currentLocale) }}</span>
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        x-show="open"
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
    >
        <div class="py-1">
            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                @php
                    $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
                @endphp
                <a
                    href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $localeCode ? 'bg-gray-50' : '' }}"
                >
                    <x-ui-flags.{{ $flagCode }} class="w-6 h-4 mr-2" />
                    <span>{{ $properties['native'] }}</span>
                    @if($currentLocale === $localeCode)
                        <svg class="w-4 h-4 ml-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Rotte Personalizzate

```blade
<!-- ERRATO -->
<a href="{{ route('language.switch', 'it') }}">Italiano</a>

<!-- CORRETTO -->
<a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
```

### 2. Implementazione di Controller per il Cambio Lingua

```php
// ERRATO
Route::get('language/{locale}', 'LanguageController@switch')->name('language.switch');

// CORRETTO
// Non è necessario implementare controller o rotte personalizzate
// Il pacchetto mcamara/laravel-localization gestisce già tutto
```

### 3. Utilizzo di Helper Personalizzati

```php
// ERRATO
function switchLanguage($locale) {
    // Logica personalizzata per il cambio lingua
}

// CORRETTO
// Utilizzare le funzioni native del pacchetto
$url = LaravelLocalization::getLocalizedURL($locale);
```

## Configurazione del Pacchetto

La configurazione del pacchetto `mcamara/laravel-localization` si trova nel file `config/laravellocalization.php`. Le lingue supportate sono definite nell'array `supportedLocales`:

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    // Altre lingue...
],
```

## Middleware

Il pacchetto `mcamara/laravel-localization` fornisce diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRoutes`: Applica il prefisso della lingua alle rotte
2. `LaravelLocalizationRedirectFilter`: Reindirizza alla lingua predefinita se la lingua non è specificata
3. `LaravelLocalizationViewPath`: Imposta il percorso delle viste in base alla lingua

## Conclusione

Seguendo queste linee guida, è possibile implementare correttamente la localizzazione  utilizzando il pacchetto `mcamara/laravel-localization` senza creare rotte o controller personalizzati. Questo approccio è coerente con la filosofia di <main module> di utilizzare Filament e Folio per gestire la maggior parte delle funzionalità dell'applicazione.


<a id="laravel-localization-integration-fdc5fff963"></a>

## Integrazione avanzata: mcamara/laravel-localization + Laravel Folio

Fonte `laravel_localization_integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione avanzata: mcamara/laravel-localization + Laravel Folio"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Integrazione avanzata: mcamara/laravel-localization + Laravel Folio

## 1. Introduzione

Questa guida approfondisce l'integrazione tra [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) e [Laravel Folio](https://github.com/laravel/folio), con focus su:
- Localizzazione delle route Folio (file-based routing)
- Traduzione degli slug e dei parametri dinamici
- Best practice, criticità e raccomandazioni operative

---

## 2. Analisi tecnica e criticità

### 2.1. Come funziona Folio
- Genera route da `resources/views/pages` (ogni file Blade = una route)
- Supporta parametri dinamici (`[slug].blade.php` → `/qualcosa`)

### 2.2. Come funziona mcamara/laravel-localization
- Wrappa le route in un gruppo con prefisso lingua e middleware
- Permette la traduzione degli slug tramite `lang/{locale}/routes.php`
- Offre helper per URL localizzati e parametri tradotti

### 2.3. Punti critici
- Folio **non supporta nativamente** la traduzione degli slug: serve mappatura manuale
- Cache delle route: usare sempre `php artisan route:trans:cache`
- Parametri dinamici: richiedono override custom (vedi sotto)
- Fallback locale: va gestito sia lato Folio che localization

---

## 3. Passaggi operativi dettagliati

### 3.1. Wrappare tutte le route Folio nel gruppo localizzato

```php
use Laravel\Folio\Facades\Folio;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localize', 'localizationRedirect', 'localeViewPath'],
], function () {
    Folio::route('pages');
    // ...altre route
});
```

### 3.2. Traduzione degli slug Folio

#### a) File di traduzione degli slug

- Crea `lang/en/routes.php`, `lang/it/routes.php`, ecc.
- Esempio:
  ```php
  // lang/en/routes.php
  return [ 'about' => 'about', 'contact' => 'contact', ];
  // lang/it/routes.php
  return [ 'about' => 'chi-siamo', 'contact' => 'contatti', ];
  ```

#### b) Mappare le route Folio agli slug tradotti

- Folio non supporta la traduzione automatica degli slug: usa i nomi tradotti nei link e, se serve, crea route custom:
  ```php
  Route::get(LaravelLocalization::transRoute('routes.about'), function () {
      return view('pages.about');
  })->name('about');
  ```

#### c) Nei Blade Folio, usa sempre i metodi di LaravelLocalization

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('about')) }}">
    {{ __('About us') }}
</a>
```

### 3.3. Gestione avanzata dei parametri dinamici (slug, id, ecc.)

- Per tradurre parametri dinamici (es. `/it/articolo/slug-italiano` vs `/en/article/english-slug`):
  - Implementa l'interfaccia `LocalizedUrlRoutable` nel model
  - Override di `getLocalizedRouteKey($locale)` e `resolveRouteBinding($slug)`

**Esempio:**
```php
class Article extends Model implements \Mcamara\LaravelLocalization\Interfaces\LocalizedUrlRoutable
{
    public function getLocalizedRouteKey($locale)
    {
        return $this->getTranslation('slug', $locale);
    }
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where("slug->{$locale}", $value)->firstOrFail();
    }
}
```

- Richiede che il model abbia un campo `slug` multilingua (es. via spatie/laravel-translatable)

### 3.4. Cache delle route

- Usa **sempre** `php artisan route:trans:cache` per la cache delle route localizzate
- Non usare il comando standard `route:cache`

### 3.5. Testing

- Nei test, imposta il locale con:
  ```php
  protected function refreshApplicationWithLocale($locale)
  {
      self::tearDown();
      putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
      self::setUp();
  }
  ```

---

## 4. Best practice e raccomandazioni

- Versiona sempre i file `lang/{locale}/routes.php` e aggiorna la documentazione ad ogni nuova pagina Folio
- Usa sempre i metodi di LaravelLocalization per link e redirect nei Blade
- Testa la localizzazione sia per le route che per i contenuti delle pagine Folio
- Documenta la strategia in `/Modules/Lang/docs/laravel-localization-integration.md` e linka dal README
- Per la cache delle route, usa sempre `php artisan route:trans:cache`

---

## 5. Modifiche consigliate ai file del progetto

- Aggiorna `routes/web.php` per wrappare tutte le route Folio nel gruppo localizzato
- Crea/aggiorna i file `lang/{locale}/routes.php` per tutte le lingue supportate
- Nei Blade Folio, sostituisci tutti i link hardcoded con i metodi di LaravelLocalization
- Se usi parametri dinamici multilingua, aggiorna i model per supportare `LocalizedUrlRoutable`
- Documenta la strategia in `/Modules/Lang/docs/laravel-localization-integration.md` e linka dal README

---

## 6. Checklist finale

- [ ] Tutte le route Folio sono wrappate dal gruppo localizzato
- [ ] I file `lang/{locale}/routes.php` sono completi e versionati
- [ ] I link nei Blade usano i metodi di LaravelLocalization
- [ ] I parametri dinamici sono gestiti in modo multilingua se necessario
- [ ] La cache delle route usa `route:trans:cache`
- [ ] La documentazione è aggiornata e linkata nei README

---

## 7. Collegamenti utili

- [mcamara/laravel-localization - GitHub](https://github.com/mcamara/laravel-localization)
- [Laravel Folio - Docs](https://laravel.com/docs/12.x/folio)
- [Traduzione route con mcamara](https://github.com/mcamara/laravel-localization#translated-routes)
- [Esempio di override parametri dinamici](https://github.com/mcamara/laravel-localization#translatable-route-parameters)


<a id="laravel-localization-usage-335820ae36"></a>

## Utilizzo di mcamara/laravel-localization

Fonte `laravel_localization_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Utilizzo di mcamara/laravel-localization "
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Utilizzo di mcamara/laravel-localization

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Best Practices Chiavi di Traduzione](raccolta-funzionalita-parte-f.md#translation-keys-best-practices-6e9e94307a)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come utilizzare correttamente il pacchetto `mcamara/laravel-localization`  per gestire la localizzazione delle URL e l'interfaccia multilingua.

## Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament e Folio gestiscono automaticamente le rotte
   - Non creare file di rotte personalizzati

2. **MAI creare controller personalizzati**
   - Utilizzare le funzionalità di Filament e Folio
   - Evitare di creare controller HTTP tradizionali

3. **Gestione della Localizzazione**
   - Utilizzare SEMPRE il pacchetto mcamara/laravel-localization
   - Seguire la documentazione ufficiale: https://github.com/mcamara/laravel-localization
   - Assicurarsi che tutti gli URL includano il prefisso della lingua

## Configurazione

Il pacchetto `mcamara/laravel-localization` è già configurato . La configurazione si trova in:
- `/var/www/html/<directory progetto>/laravel/config/laravellocalization.php`

Le lingue supportate sono definite nella chiave `supportedLocales` di questo file.

## Utilizzo Corretto in Blade

### 1. Ottenere la Lingua Corrente

```php
// CORRETTO - Utilizzare LaravelLocalization::getCurrentLocale()
$currentLocale = LaravelLocalization::getCurrentLocale();

// ERRATO - Non utilizzare app()->getLocale() direttamente
$currentLocale = app()->getLocale();
```

### 2. Ottenere le Lingue Supportate

```php
// CORRETTO - Utilizzare LaravelLocalization::getSupportedLocales()
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    // $properties contiene 'name', 'script', 'native', 'regional'
    <span>{{ $properties['native'] }}</span>
@endforeach

// ERRATO - Non utilizzare array hardcoded
@foreach(['it' => 'Italiano', 'en' => 'English'] as $locale => $label)
    <span>{{ $label }}</span>
@endforeach
```

### 3. Generare URL Localizzati

```php
// CORRETTO - Utilizzare LaravelLocalization::getLocalizedURL()
<a href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>

// ERRATO - Non costruire URL manualmente
<a href="{{ '/en' . substr(request()->getPathInfo(), 3) }}">English</a>
```

### 4. Esempio di Selettore Lingua Completo

```php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        <x-dynamic-component
            :component="'ui-flags.' . ($currentLocale === 'en' ? 'gb' : $currentLocale)"
        />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component
                    :component="'ui-flags.' . ($localeCode === 'en' ? 'gb' : $localeCode)"
                />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/var/www/html/<directory progetto>/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade con il prefisso `ui-flags`.

### Utilizzo Corretto

```php
// Per la bandiera italiana
<x-ui-flags.it class="w-6 h-6" />

// Per la bandiera inglese (UK)
<x-ui-flags.gb class="w-6 h-6" />

// Utilizzo dinamico
@php
    $flagCode = $locale === 'en' ? 'gb' : $locale;
@endphp
<x-dynamic-component :component="'ui-flags.' . $flagCode" class="w-6 h-6" />
```

## Middleware e Configurazione

Il pacchetto utilizza diversi middleware per gestire la localizzazione:

1. `LaravelLocalizationRedirectFilter` - Reindirizza all'URL localizzato
2. `LaravelLocalizationViewPath` - Imposta il percorso della vista localizzata
3. `LaravelLocalizationRoutes` - Gestisce le rotte localizzate

Questi middleware sono già configurati  e non è necessario modificarli.

## Errori Comuni da Evitare

1. **Utilizzo di route() per rotte localizzate**
   ```php
   // ERRATO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Italiano</a>
   ```

2. **Costruzione manuale degli URL localizzati**
   ```php
   // ERRATO
   <a href="{{ '/' . $locale . '/pages/about' }}">About</a>

   // CORRETTO
   <a href="{{ LaravelLocalization::getLocalizedURL($locale, route('pages.about')) }}">About</a>
   ```

3. **Utilizzo di app()->setLocale() direttamente**
   ```php
   // ERRATO
   @php app()->setLocale('it') @endphp

   // CORRETTO - Lasciare che il middleware gestisca la locale
   // Non modificare manualmente la locale
   ```

## Esempi Pratici

### Esempio 1: Header con Selettore Lingua

```php
// /laravel/Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['currentLocale' => LaravelLocalization::getCurrentLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false">
        @php
            $flagCode = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        <x-dynamic-component :component="'ui-flags.' . $flagCode" />
        <span>{{ LaravelLocalization::getSupportedLocales()[$currentLocale]['native'] }}</span>
    </button>

    <div x-show="open">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            @php
                $flagCode = $localeCode === 'en' ? 'gb' : $localeCode;
            @endphp
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
                <x-dynamic-component :component="'ui-flags.' . $flagCode" />
                <span>{{ $properties['native'] }}</span>
            </a>
        @endforeach
    </div>
</div>
```

### Esempio 2: Configurazione JSON per Header

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "pub_theme::components.blocks.language-selector"
    }
}
```

## Componenti Bandiera

### Implementazione Corretta
```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi
1. **Coerenza**: Usa i componenti nativi di Filament
2. **Tema Scuro**: Supporto automatico
3. **Accessibilità**: Componenti ottimizzati
4. **Manutenibilità**: Codice pulito e standardizzato

## Riferimenti

- [Documentazione ufficiale mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)


<a id="launch-plan-022a725e18"></a>

## Product Launch Plan: Lang Module v1.0

Fonte `launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Product Launch Plan: Lang Module v1.0"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Product Launch Plan: Lang Module v1.0

## 🚀 Launch Overview
- **Launch Date:** March 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Ensure 100% localization of all core modules.
- Deploy the Translation Manager UI.

## 📣 Messaging & Positioning
- **Value Proposition:** Global-ready applications out of the box.
- **Key Pillars:** Automatic Discovery, Dynamic Routing, Centralized Management.

## 📈 Post-Launch Tracking
Monitor for missing translation keys in production logs.


<a id="helper-text-empty-when-redundant-707f039d4b"></a>

## helper text empty when redundant

Fonte `lessons-learned/helper-text-empty-when-redundant.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "helper text empty when redundant"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "helper text empty when redundant"
issues: []
discussions: []
name: helper-text-empty-when-redundant
description: "helper_text va svuotato quando coincide con la chiave dell'array (nome campo non tradotto); label/placeholder/description restano invariati"
metadata:
  type: lesson-learned
  created: 2026-09-15
  github_issues: []
status: draft
~~~

</details>

# `helper_text` vuoto quando coincide con la chiave del campo

## L'errore che si è ripetuto (su scala)

In 410 file `lang/it/*.php` di 18 moduli diversi, questo pattern:

```php
'dal' => [
    'label' => 'dal',
    'placeholder' => 'dal',
    'helper_text' => 'dal',   // ← identico alla chiave 'dal'
    'description' => 'dal',
],
```

2805 occorrenze totali corrette.

## Perché è sbagliato

Root cause: un tool di generazione automatica delle traduzioni duplicava il nome del campo
su tutti e 4 gli attributi come placeholder iniziale, mai sostituito con una traduzione
reale per `helper_text`. Un `helper_text` che ripete solo il nome del campo non aggiunge
nessuna informazione all'utente: è rumore, non aiuto.

**Solo `helper_text` va svuotato**, non gli altri tre attributi: `label`, `placeholder` e
`description` restano visibili e utili come fallback UI anche se non ancora tradotti
(mostrano almeno il nome del campo), mentre `helper_text` è testo di aiuto supplementare -
se non aggiunge nulla oltre al nome, va tolto.

## Come si fa correttamente

```php
'dal' => [
    'label' => 'dal',
    'placeholder' => 'dal',
    'helper_text' => '',      // ← svuotato, nessuna informazione persa
    'description' => 'dal',
],
```

Il confronto è sempre fra `helper_text` e la **chiave dell'array** (`'dal'`), non fra
`helper_text` e gli altri attributi dello stesso blocco.

## Come riconoscerlo in futuro

Per un singolo file:

```bash
php -r '
$a = include "lang/it/esempio.php";
foreach ($a as $key => $v) {
    if (isset($v["helper_text"]) && $v["helper_text"] === (string) $key) {
        echo "$key: helper_text ridondante\n";
    }
}
'
```

Da applicare quando si genera una nuova traduzione o se ne importa una da un tool
automatico: verificare sempre che `helper_text` non sia un mero eco del nome campo.

## Riferimenti

- Memory: `helper-text-empty-when-equals-key.md`
- 18 commit, uno per modulo (Activity, Incentivi, IndennitaCondizioniLavoro,
  IndennitaResponsabilita, Job, Lang, Media, Notify, Pdnd, Performance, Progressioni, Ptv,
  Rating, Sigma, Tenant, UI, User, Xot)


<a id="php-array-one-key-per-line-26c2bbe30b"></a>

## php array one key per line

Fonte `lessons-learned/php-array-one-key-per-line.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "php array one key per line"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "php array one key per line"
issues: []
discussions: []
name: php-array-one-key-per-line
description: "Nei file lang/PHP ogni chiave di array sta su una riga; SavePhpArrayAction non deve usare VarExporter raw"
metadata:
  type: lesson-learned
  created: 2026-09-16
status: draft
~~~

</details>

# Array lang: una chiave per riga

## Errore

File `lang/**/*.php` con nested inline:

```php
'navigation' => ['label' => 'Dipendenti', 'icon' => 'heroicon-o-user'],
```

## Causa

`SaveTransAction` → `SavePhpArrayAction` usava `VarExporter::export()`, che compatta.

## Fix

Exporter custom in `Modules\Xot\Actions\Arr\SavePhpArrayAction`.
Tool: `bashscripts/tools/expand-lang-arrays-one-key-per-line.php`.
Always-on: `.cursor/rules/php-array-one-key-per-line.mdc`.
Story: `Xot/docs/bmad/stories/5.155-php-array-one-key-per-line.story.md`.


<a id="links-53870392a0"></a>

## Gestione delle Traduzioni in Laravel

Fonte `links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gestione delle Traduzioni in Laravel"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Gestione delle Traduzioni in Laravel

## Pacchetti Raccomandati

### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

## Risorse di Apprendimento

### Tutorial e Guide
- [Laravel Localization Course](https://github.com/LaravelDaily/laravel11-localization-course)
  > Corso completo sulla localizzazione in Laravel 11, con esempi pratici e best practices.

### Pacchetti per Route Multilingua
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
  > Gestione avanzata delle route multilingua. Essenziale per progetti che necessitano di URL localizzati.

## Implementazioni di Esempio

### Formattazione Valuta
```php
if(! function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'en_US', $currency = 'USD')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

### Middleware per Impostazione Locale
```php
use Auth;
use Carbon\Carbon;

public function handle(Request $request, Closure $next): Response
{
    if (Auth::check()) {
        app()->setLocale(Auth::user()->language);
        Carbon\Carbon::setLocale(Auth::user()->language);
    } else {
        app()->setLocale(session('locale', 'en'));
        Carbon\Carbon::setLocale(session('locale', 'en'));
    }

    return $next($request);
}
```

### Navigazione Multilingua con Blade
```php
@foreach(config('app.available_locales') as $locale)
    <x-nav-link
        :href="route('change-locale', $locale)"
        :active="app()->getLocale() == $locale">
        {{ strtoupper($locale) }}
    </x-nav-link>
@endforeach
```

## Collegamenti ai Moduli Correlati

### Moduli Core
- [Modulo GDPR](../../../Gdpr/docs/links.md)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../User/docs/links.md)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../Notify/docs/links.md)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../Cms/docs/links.md)
- [Modulo GDPR](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#links-53870392a0)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#links-53870392a0)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#links-53870392a0)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-d.md#links-53870392a0)
  > Gestione dei contenuti multilingua.

### Moduli Tematici
- [Theme One](../../../../Themes/One/docs/links.md)
  > Gestione delle traduzioni specifiche per il tema One.

## Best Practices

### 1. Organizzazione
- Utilizzare file di lingua separati per modulo
- Mantenere una struttura gerarchica chiara
- Documentare le chiavi di traduzione

### 2. Performance
- Implementare il caching delle traduzioni
- Utilizzare lazy loading quando possibile
- Ottimizzare le query al database

### 3. Manutenzione
- Mantenere un registro delle modifiche
- Implementare un sistema di backup
- Aggiornare regolarmente le traduzioni

### 4. Sicurezza
- Validare gli input di traduzione
- Implementare controlli di accesso
- Proteggere i file di traduzione

## Comandi Utili

```bash

# Lista delle route tradotte
php artisan route:trans:list {locale}

# Altri comandi utili per la gestione delle traduzioni
php artisan translations:import    # Importa traduzioni
php artisan translations:export    # Esporta traduzioni
php artisan translations:clean     # Pulisce le traduzioni non utilizzate
```

- [Gestione console commands: filosofia e tecnica](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)
- [Filosofia Xot: zen e automazione](raccolta-conoscenza.md#philosophy-7b0270b522)
https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

## Pacchetti Raccomandati

### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

## Risorse di Apprendimento

### Tutorial e Guide
- [Laravel Localization Course](https://github.com/LaravelDaily/laravel11-localization-course)
  > Corso completo sulla localizzazione in Laravel 11, con esempi pratici e best practices.

### Pacchetti per Route Multilingua
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
  > Gestione avanzata delle route multilingua. Essenziale per progetti che necessitano di URL localizzati.

## Implementazioni di Esempio

### Formattazione Valuta
```php
if(! function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'en_US', $currency = 'USD')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

### Middleware per Impostazione Locale
```php
use Auth;
use Carbon\Carbon;

public function handle(Request $request, Closure $next): Response
{
    if (Auth::check()) {
        app()->setLocale(Auth::user()->language);
        Carbon\Carbon::setLocale(Auth::user()->language);
    } else {
        app()->setLocale(session('locale', 'en'));
        Carbon\Carbon::setLocale(session('locale', 'en'));
    }

    return $next($request);
}
```

### Navigazione Multilingua con Blade
```php
@foreach(config('app.available_locales') as $locale)
    <x-nav-link
        :href="route('change-locale', $locale)"
        :active="app()->getLocale() == $locale">
        {{ strtoupper($locale) }}
    </x-nav-link>
@endforeach
```

## Collegamenti ai Moduli Correlati

### Moduli Core
- [Modulo GDPR](../../../Gdpr/docs/links.md)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../User/docs/links.md)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../Notify/docs/links.md)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../Cms/docs/links.md)
- [Modulo GDPR](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#links-53870392a0)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#links-53870392a0)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#links-53870392a0)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-d.md#links-53870392a0)
  > Gestione dei contenuti multilingua.

### Moduli Tematici
- [Theme One](../../../../Themes/One/docs/links.md)
  > Gestione delle traduzioni specifiche per il tema One.

## Best Practices

### 1. Organizzazione
- Utilizzare file di lingua separati per modulo
- Mantenere una struttura gerarchica chiara
- Documentare le chiavi di traduzione

### 2. Performance
- Implementare il caching delle traduzioni
- Utilizzare lazy loading quando possibile
- Ottimizzare le query al database

### 3. Manutenzione
- Mantenere un registro delle modifiche
- Implementare un sistema di backup
- Aggiornare regolarmente le traduzioni

### 4. Sicurezza
- Validare gli input di traduzione
- Implementare controlli di accesso
- Proteggere i file di traduzione

## Comandi Utili

```bash

# Lista delle route tradotte
php artisan route:trans:list {locale}

# Altri comandi utili per la gestione delle traduzioni
php artisan translations:import    # Importa traduzioni
php artisan translations:export    # Esporta traduzioni
php artisan translations:clean     # Pulisce le traduzioni non utilizzate
```

- [Gestione console commands: filosofia e tecnica](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)
- [Filosofia Xot: zen e automazione](raccolta-conoscenza.md#philosophy-7b0270b522)


<a id="links01-841fe9d174"></a>

## Links01

Fonte `links01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Links01"
module: "Lang"
type: concept
tags: [links01]
created: 2026-07-14
updated: 2026-07-14
qmd: "links01"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

https://github.com/JoggApp/laravel-google-translate

https://github.com/tanmuhittin/laravel-google-translate

//--------------
https://github.com/Stichoza/google-translate-php   1700 stars
https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655#id_token=eyJhbGciOiJSUzI1NiIsImtpZCI6IjZjZTExYWVjZjllYjE0MDI0YTQ0YmJmZDFiY2Y4YjMyYTEyMjg3ZmEiLCJ0eXAiOiJKV1QifQ.eyJpc3MiOiJodHRwczovL2FjY291bnRzLmdvb2dsZS5jb20iLCJhenAiOiIyMTYyOTYwMzU4MzQtazFrNnFlMDYwczJ0cDJhMmphbTRsamRjbXMwMHN0dGcuYXBwcy5nb29nbGV1c2VyY29udGVudC5jb20iLCJhdWQiOiIyMTYyOTYwMzU4MzQtazFrNnFlMDYwczJ0cDJhMmphbTRsamRjbXMwMHN0dGcuYXBwcy5nb29nbGV1c2VyY29udGVudC5jb20iLCJzdWIiOiIxMTU5MDIwMjQzMjQ3MDkwMzIyMDkiLCJlbWFpbCI6Im1hcmNvLnNvdHRhbmFAZ21haWwuY29tIiwiZW1haWxfdmVyaWZpZWQiOnRydWUsIm5iZiI6MTcxMzg2NzM3NCwibmFtZSI6Ik1hcmNvIFNvdHRhbmEiLCJwaWN0dXJlIjoiaHR0cHM6Ly9saDMuZ29vZ2xldXNlcmNvbnRlbnQuY29tL2EvQUNnOG9jSUYxbWNZSmp0S0lfazl5TUlfMFlTVlprMmxlWTdJMlBwV3ljNk1MR0I5N2h2MHA1dzI9czk2LWMiLCJnaXZlbl9uYW1lIjoiTWFyY28iLCJmYW1pbHlfbmFtZSI6IlNvdHRhbmEiLCJpYXQiOjE3MTM4Njc2NzQsImV4cCI6MTcxMzg3MTI3NCwianRpIjoiN2UyMDUwMzRkOGI4M2EyY2UwNTIxMDk4NzNlNGExZGVkY2UzM2ZjNiJ9.BtohJ20fBpglGUpSbml1uMai4RoNtyHeHTDR60vqOzDFpS7uIy_rTNpMo-ksdHvSo60a7MCXuaTRKNA1JLtSLSxvtXBetozC6puVbczuvYqzkWkgkGpdLaQjEz08cFEb0KeZxcv_e9W--HjmTgFZROUA-OSV22rhp5t0w-QaByEcpAXhP-u2wiYVCvCb5-2rXaW8z30c3t9dXmJD51opX6TGTVEfdkkM42Ye5JbYNA3Op1dGZDfEVRHqT_97_0DDqRz480eP8EqfB1k42mzjTHQnC0N0szFfeW7W4IToaHlim8gB_3TfarBWe6LSyBsjUJZ4VD_T4JM8J8L55jZK-A

//----------------

## Extra risorse da _docs

(Nessun nuovo link da aggiungere: i link di _docs/links01.txt sono già presenti in questo file)


<a id="locale-management-b2bc04fa27"></a>

## Gestione delle Lingue in Laravel

Fonte `locale-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gestione delle Lingue in Laravel"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Gestione delle Lingue in Laravel

## Indice
1. [Configurazione Base](#configurazione-base)
2. [Gestione delle Lingue](#gestione-delle-lingue)
3. [Middleware per la Lingua](#middleware-per-la-lingua)
4. [Best Practice](#best-practice)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Risoluzione Problemi](#risoluzione-problemi)

## Configurazione Base

### File di Configurazione Principale

`config/app.php`:
```php
'locale' => 'it',  // Lingua predefinita
'fallback_locale' => 'en',  // Lingua di fallback
'faker_locale' => 'it_IT',  // Impostazioni localizzazione per Faker
```

### File di Configurazione mcamara/laravel-localization

`config/laravellocalization.php`:
```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italiano',
        'script' => 'Latn',
        'native' => 'Italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
],

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Lingue

### Impostare la Lingua Corrente

```php
use Illuminate\Support\Facades\App;

// Imposta la lingua
App::setLocale('it');

// Verifica la lingua corrente
$currentLocale = App::currentLocale();
```

### Ottenere l'Elenco delle Lingue Supportate

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$locales = LaravelLocalization::getSupportedLocales();
$locales = LaravelLocalization::getSupportedLanguagesKeys();
```

## Middleware per la Lingua

### Creazione del Middleware

`app/Http/Middleware/SetLocale.php`:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Verifica la lingua nella sessione
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }


        // 2. Verifica la lingua nell'URL (se usi mcamara/laravel-localization)
        $locale = $request->segment(1);
        if (in_array($locale, config('laravellocalization.supportedLocales'))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }


        // 3. Verifica l'header Accept-Language
        if (!$request->hasHeader('X-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );


            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }


        return $next($request);
    }
}
```

### Registrazione del Middleware

`app/Http/Kernel.php`:
```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \App\Http\Middleware\SetLocale::class,
    ],
];
```

## Best Practice

### 1. Struttura delle Cartelle
```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       ├── patient.php
│       └── doctor.php
└── en/
    └── ...
```

### 2. Convenzioni per le Chiavi
- Usa la notazione puntata per le gerarchie
- Prefissa con il nome del modulo
- Usa snake_case per le chiavi

### 3. Gestione delle Eccezioni
```php
try {
    // Codice che potrebbe generare eccezioni
} catch (\Exception $e) {
    if (App::isLocale('it')) {
        return response()->view('errors.custom', ['message' => 'Si è verificato un errore'], 500);
    }


    return response()->view('errors.custom', ['message' => 'An error occurred'], 500);
}
```

## Implementazione nel Progetto

### 1. Aggiornare il Service Provider

`Modules/Lang/Providers/LangServiceProvider.php`:
```php
public function boot()
{
    parent::boot();

    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));


    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));

    // Altri boot...
}
```

### 2. Creare un Helper per la Lingua

`Modules/Lang/Helpers/locale.php`:
```php
<?php

use Illuminate\Support\Facades\App;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (! function_exists('get_current_locale')) {
    function get_current_locale()
    {
        return App::getLocale();
    }
}

if (! function_exists('get_locale_name')) {
    function get_locale_name($locale = null, $displayLocale = null)
    {
        return LaravelLocalization::getSupportedLocales()[$locale ?? App::getLocale()]['name'] ?? $locale;
    }
}
```

## Risoluzione Problemi

### 1. Le traduzioni JSON non funzionano con il fallback
**Problema**: Le traduzioni JSON non rispettano il fallback_locale.

**Soluzione**: Usa file PHP per le traduzioni di sistema o implementa un meccanismo personalizzato:

```php
function translate_with_fallback($key, $replace = [], $locale = null)
{
    $translation = __($key, $replace, $locale);

    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }


    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }

    return $translation;
}
```

### 2. La lingua non viene mantenuta tra le richieste
**Problema**: La lingua viene reimpostata alla richiesta successiva.

**Soluzione**: Assicurati di salvare la lingua nella sessione:

```php
// Quando cambi lingua
App::setLocale($newLocale);
Session::put('locale', $newLocale);

// Nel middleware
if (Session::has('locale')) {
    App::setLocale(Session::get('locale'));
}
```

## Comandi Artisan Utili

```bash
# Pubblicare le traduzioni di Laravel
php artisan lang:publish

# Verificare le traduzioni mancanti
php artisan translations:missing it

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Configurazione per i Test

`phpunit.xml`:
```xml
<php>
    <env name="APP_LOCALE" value="it"/>
    <env name="APP_FALLBACK_LOCALE" value="en"/>
</php>
```

Questo documento fornisce una panoramica completa sulla gestione delle lingue in Laravel, con particolare attenzione alle esigenze del progetto <nome progetto>.

# Gestione delle Lingue in Laravel

## Indice
1. [Configurazione Base](#configurazione-base)
2. [Gestione delle Lingue](#gestione-delle-lingue)
3. [Middleware per la Lingua](#middleware-per-la-lingua)
4. [Best Practice](#best-practice)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Risoluzione Problemi](#risoluzione-problemi)

## Configurazione Base

### File di Configurazione Principale

`config/app.php`:
```php
'locale' => 'it',  // Lingua predefinita
'fallback_locale' => 'en',  // Lingua di fallback
'faker_locale' => 'it_IT',  // Impostazioni localizzazione per Faker
```

### File di Configurazione mcamara/laravel-localization

`config/laravellocalization.php`:
```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italiano',
        'script' => 'Latn',
        'native' => 'Italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
],

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Lingue

### Impostare la Lingua Corrente

```php
use Illuminate\Support\Facades\App;

// Imposta la lingua
App::setLocale('it');

// Verifica la lingua corrente
$currentLocale = App::currentLocale();
```

### Ottenere l'Elenco delle Lingue Supportate

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$locales = LaravelLocalization::getSupportedLocales();
$locales = LaravelLocalization::getSupportedLanguagesKeys();
```

## Middleware per la Lingua

### Creazione del Middleware

`app/Http/Middleware/SetLocale.php`:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Verifica la lingua nella sessione
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }

        // 2. Verifica la lingua nell'URL (se usi mcamara/laravel-localization)
        $locale = $request->segment(1);
        if (in_array($locale, config('laravellocalization.supportedLocales'))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        // 3. Verifica l'header Accept-Language
        if (!$request->hasHeader('X-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );

            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }

        return $next($request);
    }
}
```

### Registrazione del Middleware

`app/Http/Kernel.php`:
```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \App\Http\Middleware\SetLocale::class,
    ],
];
```

## Best Practice

### 1. Struttura delle Cartelle
```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       ├── patient.php
│       └── doctor.php
└── en/
    └── ...
```

### 2. Convenzioni per le Chiavi
- Usa la notazione puntata per le gerarchie
- Prefissa con il nome del modulo
- Usa snake_case per le chiavi

### 3. Gestione delle Eccezioni
```php
try {
    // Codice che potrebbe generare eccezioni
} catch (\Exception $e) {
    if (App::isLocale('it')) {
        return response()->view('errors.custom', ['message' => 'Si è verificato un errore'], 500);
    }

    return response()->view('errors.custom', ['message' => 'An error occurred'], 500);
}
```

## Implementazione nel Progetto

### 1. Aggiornare il Service Provider

`Modules/Lang/Providers/LangServiceProvider.php`:
```php
public function boot()
{
    parent::boot();

    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));

    // Altri boot...
}
```

### 2. Creare un Helper per la Lingua

`Modules/Lang/Helpers/locale.php`:
```php
<?php

use Illuminate\Support\Facades\App;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (! function_exists('get_current_locale')) {
    function get_current_locale()
    {
        return App::getLocale();
    }
}

if (! function_exists('get_locale_name')) {
    function get_locale_name($locale = null, $displayLocale = null)
    {
        return LaravelLocalization::getSupportedLocales()[$locale ?? App::getLocale()]['name'] ?? $locale;
    }
}
```

## Risoluzione Problemi

### 1. Le traduzioni JSON non funzionano con il fallback
**Problema**: Le traduzioni JSON non rispettano il fallback_locale.

**Soluzione**: Usa file PHP per le traduzioni di sistema o implementa un meccanismo personalizzato:

```php
function translate_with_fallback($key, $replace = [], $locale = null)
{
    $translation = __($key, $replace, $locale);

    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }

    return $translation;
}
```

### 2. La lingua non viene mantenuta tra le richieste
**Problema**: La lingua viene reimpostata alla richiesta successiva.

**Soluzione**: Assicurati di salvare la lingua nella sessione:

```php
// Quando cambi lingua
App::setLocale($newLocale);
Session::put('locale', $newLocale);

// Nel middleware
if (Session::has('locale')) {
    App::setLocale(Session::get('locale'));
}
```

## Comandi Artisan Utili

```bash
# Pubblicare le traduzioni di Laravel
php artisan lang:publish

# Verificare le traduzioni mancanti
php artisan translations:missing it

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Configurazione per i Test

`phpunit.xml`:
```xml
<php>
    <env name="APP_LOCALE" value="it"/>
    <env name="APP_FALLBACK_LOCALE" value="en"/>
</php>
```

Questo documento fornisce una panoramica completa sulla gestione delle lingue in Laravel, con particolare attenzione alle esigenze del progetto <nome progetto>.


<a id="locale-management-07e6c8320e"></a>

## locale management

Fonte `locale_management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "locale management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "locale management"
issues: []
discussions: []
module: theme
topic: LOCALE_MANAGEMENT
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: quick_reference.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="localizing-dates-and-currencies-d9eac4f5f1"></a>

## Localizzazione di Date e Valute

Fonte `localizing-dates-and-currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `<nome progetto>`.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Output per diversi locali**:
- Inglese (`en`): Monday, 3 April 2023
- Italiano (`it`): lunedì, 3 aprile 2023
- Spagnolo (`es`): lunes, 3 abril 2023

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon si occupa di tutto, adattandosi alla lingua corrente.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra due date in un formato leggibile dall'utente, utile per mostrare quanto tempo fa è stato creato un elemento (es. un post o un appuntamento).

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
```

**Output per diversi locali**:
- Inglese (`en`): 1 hour 56 minutes 33 seconds after
- Italiano (`it`): 1 ora 56 minuti 33 secondi dopo
- Spagnolo (`es`): 1 hora 56 minutos 33 segundos después

**Vantaggi**: Questo approccio rende i messaggi temporali intuitivi e localizzati automaticamente, migliorando l'esperienza utente.

## Localizzazione di Valute con `NumberFormatter`

La formattazione delle valute varia tra paesi per posizionamento del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze, richiedendo l'estensione `intl` (da abilitare in `php.ini` se non già attiva).

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
echo $formatter->formatCurrency(35578.883, 'EUR');
```

**Output per diversi locali con valuta EUR**:
- Italiano (`it_IT`): 35.578,88 €
- Inglese (`en_US`): €35,578.88
- Spagnolo (`es_ES`): 35.578,88 €

**Output per diversi locali con valuta USD**:
- Italiano (`it_IT`): 35.578,88 USD
- Inglese (`en_US`): $35,578.88
- Spagnolo (`es_ES`): 35.578,88 $US

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo di valuta e i separatori, eliminando la necessità di configurazioni manuali per ogni lingua.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Definizione in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Output** (con locale `it_IT` e valuta `EUR`):
- 35.578,88 €

**Vantaggi**: Un helper centralizzato rende la formattazione delle valute accessibile ovunque, con parametri personalizzabili per locale e valuta.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto di `<nome progetto>`, un'applicazione sanitaria multilingue, la localizzazione di date e valute è essenziale per garantire un'interfaccia utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente, garantendo che date e differenze temporali siano mostrate correttamente in italiano (`it`), inglese (`en`), o altre lingue supportate.
- Implementare `NumberFormatter` per formattare valute, specialmente per costi di trattamenti o pagamenti, rispettando le convenzioni locali (es. simbolo € in Europa).
- Creare un helper per le valute, permettendo un uso flessibile in viste e logiche di business.

Questo approccio si integra con il sistema di localizzazione esistente (`mcamara/laravel-localization`), che utilizza il prefisso della lingua negli URL, garantendo che il locale corrente (`app()->getLocale()`) sia sempre disponibile per Carbon e `NumberFormatter`.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere o aggiornare il metodo `boot()` per impostare il locale di Carbon:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che le date siano formattate correttamente in base alla lingua corrente dell'utente (es. 'it' o 'en'), rispettando le convenzioni di formattazione di ogni lingua. Questo è particolarmente importante per un'applicazione come `<nome progetto>`, dove date di appuntamenti o trattamenti devono essere chiare per gli utenti. L'uso di `app()->getLocale()` si integra con il sistema di localizzazione esistente basato su `mcamara/laravel-localization`.

2. **Creazione di un Helper per la Formattazione delle Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file per aggiungere la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale() . '_' . strtoupper(app()->getLocale());
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Un helper per formattare le valute centralizza la logica di localizzazione, rendendola accessibile in tutte le viste e i controller. Impostare il locale di default con `app()->getLocale()` (es. 'it_IT') garantisce coerenza con la lingua corrente dell'utente, mentre permettere di specificare un locale o una valuta diversi offre flessibilità (es. per mostrare costi in USD). Questo è utile per `<nome progetto>` in scenari di fatturazione o pagamenti internazionali.

3. **Uso di Carbon e dell'Helper nelle Viste per Appuntamenti o Pagamenti**:
   - File: `Modules/Dental/Resources/views/appointments/index.blade.php`
   - Modifica: Usare Carbon per formattare date e l'helper per le valute:
     ```blade
     <div>
         <p>Data Appuntamento: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
         <p>Tempo trascorso dalla prenotazione: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 3) }}</p>
         <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     </div>
     ```
   - **Ragionamento**: Usare `isoFormat()` di Carbon per mostrare la data in un formato localizzato (es. 'lunedì, 3 aprile 2023' in italiano) e `longRelativeDiffForHumans()` per differenze temporali leggibili (es. '1 ora 30 minuti fa') migliora la comprensione per gli utenti. L'helper `formatCurrency()` formatta il costo secondo le convenzioni locali (es. '35,50 €' in italiano). Questo approccio è coerente con l'obiettivo di usabilità di `<nome progetto>` e si integra con il sistema di localizzazione.

4. **Verifica dell'Estensione `intl` per `NumberFormatter`**:
   - Nota: Assicurarsi che l'estensione `intl` sia abilitata nel file `php.ini` del server. Se non è abilitata, aggiungere o decommentare la linea:
     ```ini
     extension=intl
     ```
   - **Ragionamento**: `NumberFormatter` richiede l'estensione `intl` per funzionare. Senza di essa, la formattazione delle valute fallirà. Verificare questa configurazione nel ambiente di sviluppo e produzione di `<nome progetto>` è essenziale per evitare errori runtime, specialmente per funzionalità di pagamento o fatturazione.
# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `<nome progetto>`.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Output per diversi locali**:
- Inglese (`en`): Monday, 3 April 2023
- Italiano (`it`): lunedì, 3 aprile 2023
- Spagnolo (`es`): lunes, 3 abril 2023

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon si occupa di tutto, adattandosi alla lingua corrente.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra due date in un formato leggibile dall'utente, utile per mostrare quanto tempo fa è stato creato un elemento (es. un post o un appuntamento).

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
```

**Output per diversi locali**:
- Inglese (`en`): 1 hour 56 minutes 33 seconds after
- Italiano (`it`): 1 ora 56 minuti 33 secondi dopo
- Spagnolo (`es`): 1 hora 56 minutos 33 segundos después

**Vantaggi**: Questo approccio rende i messaggi temporali intuitivi e localizzati automaticamente, migliorando l'esperienza utente.

## Localizzazione di Valute con `NumberFormatter`

La formattazione delle valute varia tra paesi per posizionamento del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze, richiedendo l'estensione `intl` (da abilitare in `php.ini` se non già attiva).

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
echo $formatter->formatCurrency(35578.883, 'EUR');
```

**Output per diversi locali con valuta EUR**:
- Italiano (`it_IT`): 35.578,88 €
- Inglese (`en_US`): €35,578.88
- Spagnolo (`es_ES`): 35.578,88 €

**Output per diversi locali con valuta USD**:
- Italiano (`it_IT`): 35.578,88 USD
- Inglese (`en_US`): $35,578.88
- Spagnolo (`es_ES`): 35.578,88 $US

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo di valuta e i separatori, eliminando la necessità di configurazioni manuali per ogni lingua.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Definizione in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Output** (con locale `it_IT` e valuta `EUR`):
- 35.578,88 €

**Vantaggi**: Un helper centralizzato rende la formattazione delle valute accessibile ovunque, con parametri personalizzabili per locale e valuta.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto di `<nome progetto>`, un'applicazione sanitaria multilingue, la localizzazione di date e valute è essenziale per garantire un'interfaccia utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente, garantendo che date e differenze temporali siano mostrate correttamente in italiano (`it`), inglese (`en`), o altre lingue supportate.
- Implementare `NumberFormatter` per formattare valute, specialmente per costi di trattamenti o pagamenti, rispettando le convenzioni locali (es. simbolo € in Europa).
- Creare un helper per le valute, permettendo un uso flessibile in viste e logiche di business.

Questo approccio si integra con il sistema di localizzazione esistente (`mcamara/laravel-localization`), che utilizza il prefisso della lingua negli URL, garantendo che il locale corrente (`app()->getLocale()`) sia sempre disponibile per Carbon e `NumberFormatter`.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere o aggiornare il metodo `boot()` per impostare il locale di Carbon:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che le date siano formattate correttamente in base alla lingua corrente dell'utente (es. 'it' o 'en'), rispettando le convenzioni di formattazione di ogni lingua. Questo è particolarmente importante per un'applicazione come `<nome progetto>`, dove date di appuntamenti o trattamenti devono essere chiare per gli utenti. L'uso di `app()->getLocale()` si integra con il sistema di localizzazione esistente basato su `mcamara/laravel-localization`.

2. **Creazione di un Helper per la Formattazione delle Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file per aggiungere la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale() . '_' . strtoupper(app()->getLocale());
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Un helper per formattare le valute centralizza la logica di localizzazione, rendendola accessibile in tutte le viste e i controller. Impostare il locale di default con `app()->getLocale()` (es. 'it_IT') garantisce coerenza con la lingua corrente dell'utente, mentre permettere di specificare un locale o una valuta diversi offre flessibilità (es. per mostrare costi in USD). Questo è utile per `<nome progetto>` in scenari di fatturazione o pagamenti internazionali.

3. **Uso di Carbon e dell'Helper nelle Viste per Appuntamenti o Pagamenti**:
   - File: `Modules/Dental/Resources/views/appointments/index.blade.php`
   - Modifica: Usare Carbon per formattare date e l'helper per le valute:
     ```blade
     <div>
         <p>Data Appuntamento: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
         <p>Tempo trascorso dalla prenotazione: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 3) }}</p>
         <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     </div>
     ```
   - **Ragionamento**: Usare `isoFormat()` di Carbon per mostrare la data in un formato localizzato (es. 'lunedì, 3 aprile 2023' in italiano) e `longRelativeDiffForHumans()` per differenze temporali leggibili (es. '1 ora 30 minuti fa') migliora la comprensione per gli utenti. L'helper `formatCurrency()` formatta il costo secondo le convenzioni locali (es. '35,50 €' in italiano). Questo approccio è coerente con l'obiettivo di usabilità di `<nome progetto>` e si integra con il sistema di localizzazione.

4. **Verifica dell'Estensione `intl` per `NumberFormatter`**:
   - Nota: Assicurarsi che l'estensione `intl` sia abilitata nel file `php.ini` del server. Se non è abilitata, aggiungere o decommentare la linea:
     ```ini
     extension=intl
     ```
   - **Ragionamento**: `NumberFormatter` richiede l'estensione `intl` per funzionare. Senza di essa, la formattazione delle valute fallirà. Verificare questa configurazione nel ambiente di sviluppo e produzione di `<nome progetto>` è essenziale per evitare errori runtime, specialmente per funzionalità di pagamento o fatturazione.


<a id="localizing-dates-currencies-247677eee7"></a>

## Localizzazione di Date e Valute

Fonte `localizing-dates-currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: localizingates-currencies.md
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

## Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto del progetto `<nome progetto>`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `<nome progetto>`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `<nome progetto>`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `<nome progetto>`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.
# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

## Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto del progetto `<nome progetto>`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `<nome progetto>`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `<nome progetto>`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `<nome progetto>`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.


<a id="localizing-dates-and-currencies-3c73b2fa53"></a>

## Localizzazione di Date e Valute

Fonte `localizing_dates_and_currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `saluteora`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `saluteora`.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Output per diversi locali**:
- Inglese (`en`): Monday, 3 April 2023
- Italiano (`it`): lunedì, 3 aprile 2023
- Spagnolo (`es`): lunes, 3 abril 2023

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon si occupa di tutto, adattandosi alla lingua corrente.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra due date in un formato leggibile dall'utente, utile per mostrare quanto tempo fa è stato creato un elemento (es. un post o un appuntamento).

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
```

**Output per diversi locali**:
- Inglese (`en`): 1 hour 56 minutes 33 seconds after
- Italiano (`it`): 1 ora 56 minuti 33 secondi dopo
- Spagnolo (`es`): 1 hora 56 minutos 33 segundos después

**Vantaggi**: Questo approccio rende i messaggi temporali intuitivi e localizzati automaticamente, migliorando l'esperienza utente.

## Localizzazione di Valute con `NumberFormatter`

La formattazione delle valute varia tra paesi per posizionamento del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze, richiedendo l'estensione `intl` (da abilitare in `php.ini` se non già attiva).

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
echo $formatter->formatCurrency(35578.883, 'EUR');
```

**Output per diversi locali con valuta EUR**:
- Italiano (`it_IT`): 35.578,88 €
- Inglese (`en_US`): €35,578.88
- Spagnolo (`es_ES`): 35.578,88 €

**Output per diversi locali con valuta USD**:
- Italiano (`it_IT`): 35.578,88 USD
- Inglese (`en_US`): $35,578.88
- Spagnolo (`es_ES`): 35.578,88 $US

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo di valuta e i separatori, eliminando la necessità di configurazioni manuali per ogni lingua.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Definizione in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Output** (con locale `it_IT` e valuta `EUR`):
- 35.578,88 €

**Vantaggi**: Un helper centralizzato rende la formattazione delle valute accessibile ovunque, con parametri personalizzabili per locale e valuta.

## Analisi e Ragionamento per il Progetto `saluteora`

Nel contesto di `saluteora`, un'applicazione sanitaria multilingue, la localizzazione di date e valute è essenziale per garantire un'interfaccia utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente, garantendo che date e differenze temporali siano mostrate correttamente in italiano (`it`), inglese (`en`), o altre lingue supportate.
- Implementare `NumberFormatter` per formattare valute, specialmente per costi di trattamenti o pagamenti, rispettando le convenzioni locali (es. simbolo € in Europa).
- Creare un helper per le valute, permettendo un uso flessibile in viste e logiche di business.

Questo approccio si integra con il sistema di localizzazione esistente (`mcamara/laravel-localization`), che utilizza il prefisso della lingua negli URL, garantendo che il locale corrente (`app()->getLocale()`) sia sempre disponibile per Carbon e `NumberFormatter`.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `saluteora`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `/var/www/html/saluteora/laravel/app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere o aggiornare il metodo `boot()` per impostare il locale di Carbon:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che le date siano formattate correttamente in base alla lingua corrente dell'utente (es. 'it' o 'en'), rispettando le convenzioni di formattazione di ogni lingua. Questo è particolarmente importante per un'applicazione come `saluteora`, dove date di appuntamenti o trattamenti devono essere chiare per gli utenti. L'uso di `app()->getLocale()` si integra con il sistema di localizzazione esistente basato su `mcamara/laravel-localization`.

2. **Creazione di un Helper per la Formattazione delle Valute**:
   - File: `/var/www/html/saluteora/laravel/app/helpers.php`
   - Modifica: Creare o aggiornare il file per aggiungere la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale() . '_' . strtoupper(app()->getLocale());
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Un helper per formattare le valute centralizza la logica di localizzazione, rendendola accessibile in tutte le viste e i controller. Impostare il locale di default con `app()->getLocale()` (es. 'it_IT') garantisce coerenza con la lingua corrente dell'utente, mentre permettere di specificare un locale o una valuta diversi offre flessibilità (es. per mostrare costi in USD). Questo è utile per `saluteora` in scenari di fatturazione o pagamenti internazionali.

3. **Uso di Carbon e dell'Helper nelle Viste per Appuntamenti o Pagamenti**:
   - File: `/var/www/html/saluteora/laravel/Modules/Dental/Resources/views/appointments/index.blade.php`
   - Modifica: Usare Carbon per formattare date e l'helper per le valute:
     ```blade
     <div>
         <p>Data Appuntamento: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
         <p>Tempo trascorso dalla prenotazione: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 3) }}</p>
         <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     </div>
     ```
   - **Ragionamento**: Usare `isoFormat()` di Carbon per mostrare la data in un formato localizzato (es. 'lunedì, 3 aprile 2023' in italiano) e `longRelativeDiffForHumans()` per differenze temporali leggibili (es. '1 ora 30 minuti fa') migliora la comprensione per gli utenti. L'helper `formatCurrency()` formatta il costo secondo le convenzioni locali (es. '35,50 €' in italiano). Questo approccio è coerente con l'obiettivo di usabilità di `saluteora` e si integra con il sistema di localizzazione.

4. **Verifica dell'Estensione `intl` per `NumberFormatter`**:
   - Nota: Assicurarsi che l'estensione `intl` sia abilitata nel file `php.ini` del server. Se non è abilitata, aggiungere o decommentare la linea:
     ```ini
     extension=intl
     ```
   - **Ragionamento**: `NumberFormatter` richiede l'estensione `intl` per funzionare. Senza di essa, la formattazione delle valute fallirà. Verificare questa configurazione nel ambiente di sviluppo e produzione di `saluteora` è essenziale per evitare errori runtime, specialmente per funzionalità di pagamento o fatturazione.


<a id="localizing-dates-currencies-e46b707fa3"></a>

## Localizzazione di Date e Valute

Fonte `localizing_dates_currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `saluteora`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

## Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

## Analisi e Ragionamento per il Progetto `saluteora`

Nel contesto del progetto `saluteora`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `saluteora`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `/var/www/html/saluteora/laravel/app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `saluteora`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `/var/www/html/saluteora/laravel/app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `saluteora`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `/var/www/html/saluteora/laravel/Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `saluteora`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.


<a id="localizingates-and-currencies-11f0280c9f"></a>

## Localizzazione di Date e Valute

Fonte `localizingates-and-currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `ptvx`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `ptvx`.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Output per diversi locali**:
- Inglese (`en`): Monday, 3 April 2023
- Italiano (`it`): lunedì, 3 aprile 2023
- Spagnolo (`es`): lunes, 3 abril 2023

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon si occupa di tutto, adattandosi alla lingua corrente.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra due date in un formato leggibile dall'utente, utile per mostrare quanto tempo fa è stato creato un elemento (es. un post o un appuntamento).

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
```

**Output per diversi locali**:
- Inglese (`en`): 1 hour 56 minutes 33 seconds after
- Italiano (`it`): 1 ora 56 minuti 33 secondi dopo
- Spagnolo (`es`): 1 hora 56 minutos 33 segundos después

**Vantaggi**: Questo approccio rende i messaggi temporali intuitivi e localizzati automaticamente, migliorando l'esperienza utente.

## Localizzazione di Valute con `NumberFormatter`

La formattazione delle valute varia tra paesi per posizionamento del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze, richiedendo l'estensione `intl` (da abilitare in `php.ini` se non già attiva).

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
echo $formatter->formatCurrency(35578.883, 'EUR');
```

**Output per diversi locali con valuta EUR**:
- Italiano (`it_IT`): 35.578,88 €
- Inglese (`en_US`): €35,578.88
- Spagnolo (`es_ES`): 35.578,88 €

**Output per diversi locali con valuta USD**:
- Italiano (`it_IT`): 35.578,88 USD
- Inglese (`en_US`): $35,578.88
- Spagnolo (`es_ES`): 35.578,88 $US

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo di valuta e i separatori, eliminando la necessità di configurazioni manuali per ogni lingua.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Definizione in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Output** (con locale `it_IT` e valuta `EUR`):
- 35.578,88 €

**Vantaggi**: Un helper centralizzato rende la formattazione delle valute accessibile ovunque, con parametri personalizzabili per locale e valuta.

## Analisi e Ragionamento per il Progetto `ptvx`

Nel contesto di `ptvx`, un'applicazione sanitaria multilingue, la localizzazione di date e valute è essenziale per garantire un'interfaccia utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente, garantendo che date e differenze temporali siano mostrate correttamente in italiano (`it`), inglese (`en`), o altre lingue supportate.
- Implementare `NumberFormatter` per formattare valute, specialmente per costi di trattamenti o pagamenti, rispettando le convenzioni locali (es. simbolo € in Europa).
- Creare un helper per le valute, permettendo un uso flessibile in viste e logiche di business.

Questo approccio si integra con il sistema di localizzazione esistente (`mcamara/laravel-localization`), che utilizza il prefisso della lingua negli URL, garantendo che il locale corrente (`app()->getLocale()`) sia sempre disponibile per Carbon e `NumberFormatter`.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `ptvx`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `/var/www/html/ptvx/laravel/app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere o aggiornare il metodo `boot()` per impostare il locale di Carbon:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che le date siano formattate correttamente in base alla lingua corrente dell'utente (es. 'it' o 'en'), rispettando le convenzioni di formattazione di ogni lingua. Questo è particolarmente importante per un'applicazione come `ptvx`, dove date di appuntamenti o trattamenti devono essere chiare per gli utenti. L'uso di `app()->getLocale()` si integra con il sistema di localizzazione esistente basato su `mcamara/laravel-localization`.

2. **Creazione di un Helper per la Formattazione delle Valute**:
   - File: `/var/www/html/ptvx/laravel/app/helpers.php`
   - Modifica: Creare o aggiornare il file per aggiungere la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale() . '_' . strtoupper(app()->getLocale());
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Un helper per formattare le valute centralizza la logica di localizzazione, rendendola accessibile in tutte le viste e i controller. Impostare il locale di default con `app()->getLocale()` (es. 'it_IT') garantisce coerenza con la lingua corrente dell'utente, mentre permettere di specificare un locale o una valuta diversi offre flessibilità (es. per mostrare costi in USD). Questo è utile per `ptvx` in scenari di fatturazione o pagamenti internazionali.

3. **Uso di Carbon e dell'Helper nelle Viste per Appuntamenti o Pagamenti**:
   - File: `/var/www/html/ptvx/laravel/Modules/Dental/Resources/views/appointments/index.blade.php`
   - Modifica: Usare Carbon per formattare date e l'helper per le valute:
     ```blade
     <div>
         <p>Data Appuntamento: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
         <p>Tempo trascorso dalla prenotazione: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 3) }}</p>
         <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     </div>
     ```
   - **Ragionamento**: Usare `isoFormat()` di Carbon per mostrare la data in un formato localizzato (es. 'lunedì, 3 aprile 2023' in italiano) e `longRelativeDiffForHumans()` per differenze temporali leggibili (es. '1 ora 30 minuti fa') migliora la comprensione per gli utenti. L'helper `formatCurrency()` formatta il costo secondo le convenzioni locali (es. '35,50 €' in italiano). Questo approccio è coerente con l'obiettivo di usabilità di `ptvx` e si integra con il sistema di localizzazione.

4. **Verifica dell'Estensione `intl` per `NumberFormatter`**:
   - Nota: Assicurarsi che l'estensione `intl` sia abilitata nel file `php.ini` del server. Se non è abilitata, aggiungere o decommentare la linea:
     ```ini
     extension=intl
     ```
   - **Ragionamento**: `NumberFormatter` richiede l'estensione `intl` per funzionare. Senza di essa, la formattazione delle valute fallirà. Verificare questa configurazione nel ambiente di sviluppo e produzione di `ptvx` è essenziale per evitare errori runtime, specialmente per funzionalità di pagamento o fatturazione.


<a id="localizingates-currencies-1a10b7ca73"></a>

## Localizzazione di Date e Valute

Fonte `localizingates-currencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Localizzazione di Date e Valute"
module: "Lang"
type: concept
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

## Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto del progetto `<nome progetto>`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `<nome progetto>`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `<nome progetto>`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `<nome progetto>`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.
# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

## Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

## Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

## Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Nel contesto del progetto `<nome progetto>`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `<nome progetto>`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `<nome progetto>`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `<nome progetto>`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.
