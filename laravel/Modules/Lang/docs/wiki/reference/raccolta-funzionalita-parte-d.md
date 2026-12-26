---
title: "Lang · Funzionalita parte d"
type: reference
qmd: "Lang Funzionalita parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Funzionalita parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel](#plural-date-localization-13c4032cbe) · `plural_date_localization.md`
- [Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel](#pluralate-localization-215f24c788) · `pluralate-localization.md`
- [Plurale/Singolare e Localizzazione Date/Valute](#pluralization-and-localization-94bbf40d27) · `pluralization-and-localization.md`
- [Plurale/Singolare e Localizzazione Date/Valute](#pluralization-and-localization-34f029d918) · `pluralization_and_localization.md`
- [Product Requirements Document (PRD) - Lang Module](#prd-6e41214146) · `prd.md`
- [Lang Module - Product Launch Plan](#product-launch-plan-bcc5aa03ad) · `product-launch-plan.md`
- [Product Requirements Document (PRD)](#product-requirements-5109dfdff4) · `product-requirements.md`
- [Lang Module - Product Strategy](#product-strategy-cf7b020e8f) · `product-strategy.md`
- [Lang Module - Product Launch Plan](#product-launch-plan-1eb55b87a8) · `product_launch_plan.md`
- [Lang Module - Product Strategy](#product-strategy-dbd180c124) · `product_strategy.md`
- [Lacune di completamento: Lang](#project-completion-gaps-864d728f9e) · `project-completion-gaps.md`
- [Project Structure: Module Lang](#project-structure-a57cabbf6c) · `project-structure.md`
- [Publish.Yml](#publish-yml-04e968cfcd) · `publish.yml.md`
- [Lang: scopo del modulo e come raggiungerlo meglio](#purpose-8379d77865) · `purpose.md`
- [README](#readme-a876a52fb6) · `raw/README.md`
- [Raw Sources: Lang](#index-227028dd74) · `raw/index.md`
- [Changelog](#changelog-55ef441086) · `raw/root-import/changelog.md`
- [🌐 Lang: English presentation](#readme-en-38825943c4) · `readme-en.md`
- [Documentation](#readme-5a831ea67c) · `readme.md`
- [REDUNDANCY ANALYSIS](#redundancy-analysis-47194aee1d) · `redundancy-analysis.md`
- [Redundancy Report: Modulo Lang](#redundancy-report-89e175d77a) · `redundancy-report.md`
- [REDUNDANCY ANALYSIS](#redundancy-analysis-598fe06d9b) · `redundancy_analysis.md`
- [Release e README marketing: Lang](#release-marketing-standard-742b16730d) · `release-marketing-standard.md`
- [Rinvex Countries Usage in Lang Module](#rinvex-countries-usage-a2e1cf4401) · `rinvex-countries-usage.md`
- [Rinvex Countries Usage in Lang Module](#rinvex-countries-usage-fefae08b12) · `rinvex_countries_usage.md`
- [Rules Index](#rules-index-f0aca9f681) · `rules-index.md`
- [Module Schema](#schema-f52e28bb16) · `schema.md`
- [Lang: scopo, confini e come servirlo meglio](#scopo-5d013d0bdc) · `scopo.md`
- [second brain: puntatore modulo](#second-brain-b687e71ed3) · `second-brain.md`
- [Traduzione di Testi Statici in Laravel](#static-text-translation-da1b028e4c) · `static-text-translation.md`
- [Traduzione di Testi Statici in Laravel](#static-text-translation-7185290027) · `static_text_translation.md`
- [Product Strategy: Lang Module](#strategy-1c10ef2578) · `strategy.md`
- [Modulo Lang](#structure-762facfb81) · `structure.md`
- [Struttura corretta per i file di traduzione nel modulo Lang](#struttura-traduzioni-be63010634) · `struttura-traduzioni.md`
- [Struttura corretta per i file di traduzione nel modulo Lang](#struttura-translations-bf25475110) · `struttura-translations.md`
- [Struttura corretta per i file di traduzione nel modulo Lang](#struttura-traduzioni-f944f066e3) · `struttura_traduzioni.md`
- [Sostenibilità e inbound marketing: Lang](#sustainability-and-funding-df458da2ac) · `sustainability-and-funding.md`
- [Correzioni Errori Sintassi File Traduzione - Gennaio 2025](#syntaxs-corrections-144afc964e) · `syntaxs-corrections.md`
- [Task: Consolidare Documentazione - Lang](#task-consolidare-documentazione-1646e9da81) · `task-consolidare-documentazione.md`
- [Technical Specification - Lang Module](#tech-spec-f13ef1e743) · `tech-spec.md`
- [Technical Specification - Lang Module](#tech-spec-6be6537cc5) · `tech_spec.md`
- [Template Traduzione](#translation-template-43182f5768) · `templates/translation-template.md`
- [Traduzioni con '.navigation' - Audit Completo 2025](#traduzioni-navigation-43af44ea45) · `traduzioni-navigation-.md`
- [Traduzioni con '.navigation' - Audit Completo 2025](#traduzioni-navigation-2025-7a540a310b) · `traduzioni-navigation-2025.md`
- [Traduzioni con '.navigation' - Audit Completo 2025](#traduzioni-navigation-8d14808a8f) · `traduzioni-navigation.md`
- [Traduzioni nel Progetto](#traduzioni-f874990db6) · `traduzioni.md`
- [Traduzioni con '.navigation' - Audit Completo 2025](#traduzioni-navigation-407ee8a26b) · `traduzioni_navigation.md`

<a id="plural-date-localization-13c4032cbe"></a>

## Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel

Fonte `plural_date_localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel"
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

# Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel

## Indice
1. [Introduzione](#introduzione)
2. [Gestione delle Forme Plurali](#gestione-delle-forme-plurali)
   - [Utilizzo di trans_choice()](#utilizzo-di-trans_choice)
   - [Sintassi per i Plurali](#sintassi-per-i-plurali)
   - [Esempi Pratici](#esempi-pratici)
3. [Localizzazione di Date e Orari](#localizzazione-di-date-e-orari)
   - [Configurazione di Carbon](#configurazione-di-carbon)
   - [Formattazione delle Date](#formattazione-delle-date)
   - [Differenze tra Date](#differenze-tra-date)
4. [Localizzazione di Valute e Numeri](#localizzazione-di-valute-e-numeri)
   - [Utilizzo di NumberFormatter](#utilizzo-di-numberformatter)
   - [Helper Personalizzati](#helper-personalizzati)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Best Practice](#best-practice)
7. [Risoluzione Problemi](#risoluzione-problemi)

## Introduzione

La gestione corretta delle forme plurali e la localizzazione di date e valute sono aspetti fondamentali per un'applicazione multilingua. Questo documento fornisce una guida completa per implementare queste funzionalità in Laravel.

## Gestione delle Forme Plurali

### Utilizzo di trans_choice()

Laravel fornisce la funzione `trans_choice()` per gestire le forme plurali in modo elegante:

```php
// Esempio base
echo trans_choice('messages.notifications', $count, ['count' => $count]);
```

### Sintassi per i Plurali

Nei file di traduzione, è possibile definire le diverse forme utilizzando la seguente sintassi:

```php
// In lang/it/messages.php
return [
    'notifications' => '{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche',
];

// Oppure in JSON (lang/it.json)
{
    "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche": "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche"
}
```

### Esempi Pratici

#### Esempio 1: Messaggi di Notifica

```php
// In un controller
$unreadCount = auth()->user()->unreadNotifications()->count();
$message = trans_choice('messages.notifications', $unreadCount, ['count' => $unreadCount]);
```

#### Esempio 2: Prodotti nel Carrello

```php
// In una vista
{{ trans_choice('cart.items', $cart->count(), ['count' => $cart->count()]) }}

// In lang/it/cart.php
return [
    'items' => '{0} Il carrello è vuoto|{1} 1 articolo nel carrello|[2,*] :count articoli nel carrello',
];
```

## Localizzazione di Date e Orari

### Configurazione di Carbon

Carbon è la libreria utilizzata da Laravel per la gestione delle date. Per impostare la localizzazione corretta:

```php
// In AppServiceProvider.php
use Carbon\Carbon;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Opzionale: imposta la localizzazione per le date in italiano
    setlocale(LC_TIME, 'it_IT.UTF-8');
}
```

### Formattazione delle Date

```php
// Formattazione di base
$date = now()->isoFormat('dddd D MMMM YYYY');
// Output: "lunedì 3 aprile 2023"

// Formattazione personalizzata
$formatted = $date->translatedFormat('j F Y');
// Output: "3 aprile 2023"
```

### Differenze tra Date

```php
// Differenza in formato leggibile
$postDate = Carbon::parse('2023-01-15');
$diff = $postDate->diffForHumans();
// Output: "2 mesi fa"

// Differenza dettagliata
$diff = $postDate->longRelativeDiffForHumans(now(), 3);
// Output: "2 mesi, 3 settimane e 4 giorni fa"
```

## Localizzazione di Valute e Numeri

### Utilizzo di NumberFormatter

PHP fornisce la classe NumberFormatter per la formattazione di valute e numeri in base alla localizzazione:

```php
// Creazione di un formattatore per la valuta
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
$formatted = $formatter->formatCurrency(1234.56, 'EUR');
// Output: "1.234,56 €"

// Formattazione di numeri
$formatter = new NumberFormatter('it_IT', NumberFormatter::DECIMAL);
$formatted = $formatter->format(1234.5);
// Output: "1.234,5"
```

### Helper Personalizzati

Per semplificare l'utilizzo, possiamo creare degli helper personalizzati:

```php
// In app/helpers.php
if (!function_exists('format_currency')) {
    function format_currency($amount, $currency = 'EUR', $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($amount, $currency);
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);

        return $formatter->format($number);
    }
}
```

## Implementazione nel Progetto

### 1. Creazione dei File di Traduzione

Crea i file di traduzione per le forme plurali in tutte le lingue supportate:

```
lang/
├── it/
│   ├── messages.php
│   └── cart.php
└── en/
    ├── messages.php
    └── cart.php
```

### 2. Aggiornamento del Service Provider

Aggiorna `AppServiceProvider` per configurare correttamente Carbon e NumberFormatter:

```php
// In AppServiceProvider.php
use Carbon\Carbon;
use NumberFormatter;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Imposta la localizzazione per le date
    setlocale(LC_TIME, config('app.locale') . '.UTF-8');

    // Condivide le lingue disponibili con tutte le viste
    view()->composer('*', function ($view) {
        $view->with('availableLocales', config('laravellocalization.supportedLocales'));
    });
}
```

### 3. Creazione di un Middleware per la Lingua

Crea un middleware per gestire la lingua dell'utente:

```php
// In app/Http/Middleware/SetLocale.php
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
        if (in_array($locale, array_keys(config('laravellocalization.supportedLocales')))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        // 3. Verifica l'header Accept-Language
        if (!Session::has('locale') && $request->hasHeader('Accept-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );

            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }

        // Imposta la localizzazione per Carbon
        setlocale(LC_TIME, App::currentLocale() . '.UTF-8');
        \Carbon\Carbon::setLocale(App::currentLocale());

        return $next($request);
    }
}
```

### 4. Creazione di un Helper per i Plurali

Aggiungi un helper personalizzato per semplificare la gestione dei plurali:

```php
// In app/helpers.php
if (!function_exists('trans_choice_with_count')) {
    function trans_choice_with_count($key, $count, $replace = [], $locale = null)
    {
        $replace['count'] = $count;

        return trans_choice($key, $count, $replace, $locale);
    }
}
```

## Best Practice

1. **Consistenza**
   - Utilizza sempre le funzioni di traduzione per i testi che verranno visualizzati all'utente
   - Mantieni uno stile coerente per le chiavi di traduzione

2. **Performance**
   - Cache le traduzioni in produzione con `php artisan config:cache`
   - Utilizza la cache di Laravel per le traduzioni dinamiche

3. **Manutenibilità**
   - Raggruppa le traduzioni in file logici (es: `auth.php`, `validation.php`)
   - Documenta le chiavi di traduzione complesse con commenti

4. **Accessibilità**
   - Assicurati che le date e i numeri siano formattati correttamente per la lingua dell'utente
   - Utilizza le funzioni di formattazione integrate per garantire la correttezza

## Risoluzione Problemi

### Le traduzioni non vengono caricate
- Verifica che i file di traduzione siano nella cartella corretta
- Assicurati che la chiave di traduzione sia corretta
- Esegui `php artisan config:clear` e `php artisan cache:clear`

### Le date non vengono formattate correttamente
- Verifica che l'estensione `intl` di PHP sia installata e abilitata
- Controlla che la localizzazione sia impostata correttamente in `config/app.php`
- Assicurati che i pacchetti di localizzazione siano installati sul server

### I plurali non funzionano come previsto
- Controlla la sintassi della stringa di traduzione
- Verifica che il conteggio passato a `trans_choice()` sia un numero
- Assicurati che tutte le forme necessarie siano definite nella stringa di traduzione

### Problemi con le valute
- Verifica che il codice valuta sia valido (es: 'EUR', 'USD')
- Controlla che la localizzazione supporti la valuta specificata
- Assicurati che il server abbia i dati di localizzazione installati


<a id="pluralate-localization-215f24c788"></a>

## Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel

Fonte `pluralate-localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel"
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

# Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel

## Indice
1. [Introduzione](#introduzione)
2. [Gestione delle Forme Plurali](#gestione-delle-forme-plurali)
   - [Utilizzo di trans_choice()](#utilizzo-di-trans_choice)
   - [Sintassi per i Plurali](#sintassi-per-i-plurali)
   - [Esempi Pratici](#esempi-pratici)
3. [Localizzazione di Date e Orari](#localizzazione-di-date-e-orari)
   - [Configurazione di Carbon](#configurazione-di-carbon)
   - [Formattazione delle Date](#formattazione-delle-date)
   - [Differenze tra Date](#differenze-tra-date)
4. [Localizzazione di Valute e Numeri](#localizzazione-di-valute-e-numeri)
   - [Utilizzo di NumberFormatter](#utilizzo-di-numberformatter)
   - [Helper Personalizzati](#helper-personalizzati)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Best Practice](#best-practice)
7. [Risoluzione Problemi](#risoluzione-problemi)

## Introduzione

La gestione corretta delle forme plurali e la localizzazione di date e valute sono aspetti fondamentali per un'applicazione multilingua. Questo documento fornisce una guida completa per implementare queste funzionalità in Laravel.

## Gestione delle Forme Plurali

### Utilizzo di trans_choice()

Laravel fornisce la funzione `trans_choice()` per gestire le forme plurali in modo elegante:

```php
// Esempio base
echo trans_choice('messages.notifications', $count, ['count' => $count]);
```

### Sintassi per i Plurali

Nei file di traduzione, è possibile definire le diverse forme utilizzando la seguente sintassi:

```php
// In lang/it/messages.php
return [
    'notifications' => '{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche',
];

// Oppure in JSON (lang/it.json)
{
    "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche": "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche"
}
```

### Esempi Pratici

#### Esempio 1: Messaggi di Notifica

```php
// In un controller
$unreadCount = auth()->user()->unreadNotifications()->count();
$message = trans_choice('messages.notifications', $unreadCount, ['count' => $unreadCount]);
```

#### Esempio 2: Prodotti nel Carrello

```php
// In una vista
{{ trans_choice('cart.items', $cart->count(), ['count' => $cart->count()]) }}

// In lang/it/cart.php
return [
    'items' => '{0} Il carrello è vuoto|{1} 1 articolo nel carrello|[2,*] :count articoli nel carrello',
];
```

## Localizzazione di Date e Orari

### Configurazione di Carbon

Carbon è la libreria utilizzata da Laravel per la gestione delle date. Per impostare la localizzazione corretta:

```php
// In AppServiceProvider.php
use Carbon\Carbon;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Opzionale: imposta la localizzazione per le date in italiano
    setlocale(LC_TIME, 'it_IT.UTF-8');
}
```

### Formattazione delle Date

```php
// Formattazione di base
$date = now()->isoFormat('dddd D MMMM YYYY');
// Output: "lunedì 3 aprile 2023"

// Formattazione personalizzata
$formatted = $date->translatedFormat('j F Y');
// Output: "3 aprile 2023"
```

### Differenze tra Date

```php
// Differenza in formato leggibile
$postDate = Carbon::parse('[DATE]');
$diff = $postDate->diffForHumans();
// Output: "2 mesi fa"

// Differenza dettagliata
$diff = $postDate->longRelativeDiffForHumans(now(), 3);
// Output: "2 mesi, 3 settimane e 4 giorni fa"
```

## Localizzazione di Valute e Numeri

### Utilizzo di NumberFormatter

PHP fornisce la classe NumberFormatter per la formattazione di valute e numeri in base alla localizzazione:

```php
// Creazione di un formattatore per la valuta
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
$formatted = $formatter->formatCurrency(1234.56, 'EUR');
// Output: "1.234,56 €"

// Formattazione di numeri
$formatter = new NumberFormatter('it_IT', NumberFormatter::DECIMAL);
$formatted = $formatter->format(1234.5);
// Output: "1.234,5"
```

### Helper Personalizzati

Per semplificare l'utilizzo, possiamo creare degli helper personalizzati:

```php
// In app/helpers.php
if (!function_exists('format_currency')) {
    function format_currency($amount, $currency = 'EUR', $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($amount, $currency);
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);

        return $formatter->format($number);
    }
}
```

## Implementazione nel Progetto

### 1. Creazione dei File di Traduzione

Crea i file di traduzione per le forme plurali in tutte le lingue supportate:

```
lang/
├── it/
│   ├── messages.php
│   └── cart.php
└── en/
    ├── messages.php
    └── cart.php
```

### 2. Aggiornamento del Service Provider

Aggiorna `AppServiceProvider` per configurare correttamente Carbon e NumberFormatter:

```php
// In AppServiceProvider.php
use Carbon\Carbon;
use NumberFormatter;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Imposta la localizzazione per le date
    setlocale(LC_TIME, config('app.locale') . '.UTF-8');

    // Condivide le lingue disponibili con tutte le viste
    view()->composer('*', function ($view) {
        $view->with('availableLocales', config('laravellocalization.supportedLocales'));
    });
}
```

### 3. Creazione di un Middleware per la Lingua

Crea un middleware per gestire la lingua dell'utente:

```php
// In app/Http/Middleware/SetLocale.php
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
        if (in_array($locale, array_keys(config('laravellocalization.supportedLocales')))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        // 3. Verifica l'header Accept-Language
        if (!Session::has('locale') && $request->hasHeader('Accept-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );

            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }

        // Imposta la localizzazione per Carbon
        setlocale(LC_TIME, App::currentLocale() . '.UTF-8');
        \Carbon\Carbon::setLocale(App::currentLocale());

        return $next($request);
    }
}
```

### 4. Creazione di un Helper per i Plurali

Aggiungi un helper personalizzato per semplificare la gestione dei plurali:

```php
// In app/helpers.php
if (!function_exists('trans_choice_with_count')) {
    function trans_choice_with_count($key, $count, $replace = [], $locale = null)
    {
        $replace['count'] = $count;

        return trans_choice($key, $count, $replace, $locale);
    }
}
```

## Best Practice

1. **Consistenza**
   - Utilizza sempre le funzioni di traduzione per i testi che verranno visualizzati all'utente
   - Mantieni uno stile coerente per le chiavi di traduzione

2. **Performance**
   - Cache le traduzioni in produzione con `php artisan config:cache`
   - Utilizza la cache di Laravel per le traduzioni dinamiche

3. **Manutenibilità**
   - Raggruppa le traduzioni in file logici (es: `auth.php`, `validation.php`)
   - Documenta le chiavi di traduzione complesse con commenti

4. **Accessibilità**
   - Assicurati che le date e i numeri siano formattati correttamente per la lingua dell'utente
   - Utilizza le funzioni di formattazione integrate per garantire la correttezza

## Risoluzione Problemi

### Le traduzioni non vengono caricate
- Verifica che i file di traduzione siano nella cartella corretta
- Assicurati che la chiave di traduzione sia corretta
- Esegui `php artisan config:clear` e `php artisan cache:clear`

### Le date non vengono formattate correttamente
- Verifica che l'estensione `intl` di PHP sia installata e abilitata
- Controlla che la localizzazione sia impostata correttamente in `config/app.php`
- Assicurati che i pacchetti di localizzazione siano installati sul server

### I plurali non funzionano come previsto
- Controlla la sintassi della stringa di traduzione
- Verifica che il conteggio passato a `trans_choice()` sia un numero
- Assicurati che tutte le forme necessarie siano definite nella stringa di traduzione

### Problemi con le valute
- Verifica che il codice valuta sia valido (es: 'EUR', 'USD')
- Controlla che la localizzazione supporti la valuta specificata
- Assicurati che il server abbia i dati di localizzazione installati
# Gestione di Forme Plurali e Localizzazione di Date/Valute in Laravel

## Indice
1. [Introduzione](#introduzione)
2. [Gestione delle Forme Plurali](#gestione-delle-forme-plurali)
   - [Utilizzo di trans_choice()](#utilizzo-di-trans_choice)
   - [Sintassi per i Plurali](#sintassi-per-i-plurali)
   - [Esempi Pratici](#esempi-pratici)
3. [Localizzazione di Date e Orari](#localizzazione-di-date-e-orari)
   - [Configurazione di Carbon](#configurazione-di-carbon)
   - [Formattazione delle Date](#formattazione-delle-date)
   - [Differenze tra Date](#differenze-tra-date)
4. [Localizzazione di Valute e Numeri](#localizzazione-di-valute-e-numeri)
   - [Utilizzo di NumberFormatter](#utilizzo-di-numberformatter)
   - [Helper Personalizzati](#helper-personalizzati)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Best Practice](#best-practice)
7. [Risoluzione Problemi](#risoluzione-problemi)

## Introduzione

La gestione corretta delle forme plurali e la localizzazione di date e valute sono aspetti fondamentali per un'applicazione multilingua. Questo documento fornisce una guida completa per implementare queste funzionalità in Laravel.

## Gestione delle Forme Plurali

### Utilizzo di trans_choice()

Laravel fornisce la funzione `trans_choice()` per gestire le forme plurali in modo elegante:

```php
// Esempio base
echo trans_choice('messages.notifications', $count, ['count' => $count]);
```

### Sintassi per i Plurali

Nei file di traduzione, è possibile definire le diverse forme utilizzando la seguente sintassi:

```php
// In lang/it/messages.php
return [
    'notifications' => '{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche',
];

// Oppure in JSON (lang/it.json)
{
    "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche": "{0} Non ci sono notifiche|{1} Hai una notifica|[2,*] Hai :count notifiche"
}
```

### Esempi Pratici

#### Esempio 1: Messaggi di Notifica

```php
// In un controller
$unreadCount = auth()->user()->unreadNotifications()->count();
$message = trans_choice('messages.notifications', $unreadCount, ['count' => $unreadCount]);
```

#### Esempio 2: Prodotti nel Carrello

```php
// In una vista
{{ trans_choice('cart.items', $cart->count(), ['count' => $cart->count()]) }}

// In lang/it/cart.php
return [
    'items' => '{0} Il carrello è vuoto|{1} 1 articolo nel carrello|[2,*] :count articoli nel carrello',
];
```

## Localizzazione di Date e Orari

### Configurazione di Carbon

Carbon è la libreria utilizzata da Laravel per la gestione delle date. Per impostare la localizzazione corretta:

```php
// In AppServiceProvider.php
use Carbon\Carbon;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Opzionale: imposta la localizzazione per le date in italiano
    setlocale(LC_TIME, 'it_IT.UTF-8');
}
```

### Formattazione delle Date

```php
// Formattazione di base
$date = now()->isoFormat('dddd D MMMM YYYY');
// Output: "lunedì 3 aprile 2023"

// Formattazione personalizzata
$formatted = $date->translatedFormat('j F Y');
// Output: "3 aprile 2023"
```

### Differenze tra Date

```php
// Differenza in formato leggibile
$postDate = Carbon::parse('[DATE]');
$diff = $postDate->diffForHumans();
// Output: "2 mesi fa"

// Differenza dettagliata
$diff = $postDate->longRelativeDiffForHumans(now(), 3);
// Output: "2 mesi, 3 settimane e 4 giorni fa"
```

## Localizzazione di Valute e Numeri

### Utilizzo di NumberFormatter

PHP fornisce la classe NumberFormatter per la formattazione di valute e numeri in base alla localizzazione:

```php
// Creazione di un formattatore per la valuta
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
$formatted = $formatter->formatCurrency(1234.56, 'EUR');
// Output: "1.234,56 €"

// Formattazione di numeri
$formatter = new NumberFormatter('it_IT', NumberFormatter::DECIMAL);
$formatted = $formatter->format(1234.5);
// Output: "1.234,5"
```

### Helper Personalizzati

Per semplificare l'utilizzo, possiamo creare degli helper personalizzati:

```php
// In app/helpers.php
if (!function_exists('format_currency')) {
    function format_currency($amount, $currency = 'EUR', $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($amount, $currency);
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $formatter = new NumberFormatter($locale, NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);

        return $formatter->format($number);
    }
}
```

## Implementazione nel Progetto

### 1. Creazione dei File di Traduzione

Crea i file di traduzione per le forme plurali in tutte le lingue supportate:

```
lang/
├── it/
│   ├── messages.php
│   └── cart.php
└── en/
    ├── messages.php
    └── cart.php
```

### 2. Aggiornamento del Service Provider

Aggiorna `AppServiceProvider` per configurare correttamente Carbon e NumberFormatter:

```php
// In AppServiceProvider.php
use Carbon\Carbon;
use NumberFormatter;

public function boot()
{
    // Imposta la localizzazione di Carbon
    Carbon::setLocale(config('app.locale'));

    // Imposta la localizzazione per le date
    setlocale(LC_TIME, config('app.locale') . '.UTF-8');

    // Condivide le lingue disponibili con tutte le viste
    view()->composer('*', function ($view) {
        $view->with('availableLocales', config('laravellocalization.supportedLocales'));
    });
}
```

### 3. Creazione di un Middleware per la Lingua

Crea un middleware per gestire la lingua dell'utente:

```php
// In app/Http/Middleware/SetLocale.php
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
        if (in_array($locale, array_keys(config('laravellocalization.supportedLocales')))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        // 3. Verifica l'header Accept-Language
        if (!Session::has('locale') && $request->hasHeader('Accept-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );

            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }

        // Imposta la localizzazione per Carbon
        setlocale(LC_TIME, App::currentLocale() . '.UTF-8');
        \Carbon\Carbon::setLocale(App::currentLocale());

        return $next($request);
    }
}
```

### 4. Creazione di un Helper per i Plurali

Aggiungi un helper personalizzato per semplificare la gestione dei plurali:

```php
// In app/helpers.php
if (!function_exists('trans_choice_with_count')) {
    function trans_choice_with_count($key, $count, $replace = [], $locale = null)
    {
        $replace['count'] = $count;

        return trans_choice($key, $count, $replace, $locale);
    }
}
```

## Best Practice

1. **Consistenza**
   - Utilizza sempre le funzioni di traduzione per i testi che verranno visualizzati all'utente
   - Mantieni uno stile coerente per le chiavi di traduzione

2. **Performance**
   - Cache le traduzioni in produzione con `php artisan config:cache`
   - Utilizza la cache di Laravel per le traduzioni dinamiche

3. **Manutenibilità**
   - Raggruppa le traduzioni in file logici (es: `auth.php`, `validation.php`)
   - Documenta le chiavi di traduzione complesse con commenti

4. **Accessibilità**
   - Assicurati che le date e i numeri siano formattati correttamente per la lingua dell'utente
   - Utilizza le funzioni di formattazione integrate per garantire la correttezza

## Risoluzione Problemi

### Le traduzioni non vengono caricate
- Verifica che i file di traduzione siano nella cartella corretta
- Assicurati che la chiave di traduzione sia corretta
- Esegui `php artisan config:clear` e `php artisan cache:clear`

### Le date non vengono formattate correttamente
- Verifica che l'estensione `intl` di PHP sia installata e abilitata
- Controlla che la localizzazione sia impostata correttamente in `config/app.php`
- Assicurati che i pacchetti di localizzazione siano installati sul server

### I plurali non funzionano come previsto
- Controlla la sintassi della stringa di traduzione
- Verifica che il conteggio passato a `trans_choice()` sia un numero
- Assicurati che tutte le forme necessarie siano definite nella stringa di traduzione

### Problemi con le valute
- Verifica che il codice valuta sia valido (es: 'EUR', 'USD')
- Controlla che la localizzazione supporti la valuta specificata
- Assicurati che il server abbia i dati di localizzazione installati


<a id="pluralization-and-localization-94bbf40d27"></a>

## Plurale/Singolare e Localizzazione Date/Valute

Fonte `pluralization-and-localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Plurale/Singolare e Localizzazione Date/Valute"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/project_docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/project_docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- translations-faq.md
- TRANSLATION_KEYS_BEST_PRACTICES.md
- translations-storage.md
- translation-process.md
- [README.md](../../README.md)
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- translations-faq.md
- TRANSLATION_KEYS_BEST_PRACTICES.md
- translations-storage.md
- translation-process.md
- [README.md](../../README.md)
- [README.md](../../README.md)
- [README.md](../../README.md)
- [README.md](../../README.md)
- [README.md](../../README.md)


<a id="pluralization-and-localization-34f029d918"></a>

## Plurale/Singolare e Localizzazione Date/Valute

Fonte `pluralization_and_localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Plurale/Singolare e Localizzazione Date/Valute"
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

# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `/var/www/html/saluteora/laravel/lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `/var/www/html/saluteora/laravel/lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](raccolta-funzionalita-parte-g.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](raccolta-funzionalita-parte-f.md#translation-keys-best-practices-6e9e94307a)
- [translations-storage.md](raccolta-funzionalita-parte-g.md#translations-storage-65615e04d8)
- [translation-process.md](raccolta-funzionalita-parte-f.md#translation-process-8d261ba3fa)
- [README.md](../../README.md)


<a id="prd-6e41214146"></a>

## Product Requirements Document (PRD) - Lang Module

Fonte `prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "prd"
issues: []
discussions: []
title: "Product Requirements Document (PRD) - Lang Module"
module: "Lang"
type: concept
tags: [PRD, lang]
created: 2026-08-04
updated: 2026-08-04
status: draft
~~~

</details>

# Product Requirements Document (PRD) - Lang Module

**Module**: Lang
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

---

## Document Control

| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0 | 2026-08-04 | Product Team | Initial draft |

---

## 1. Executive Summary

### 1.1 Problem Statement
Translation and localization management module Without a dedicated module, this functionality requires manual processes and inconsistent data handling.

### 1.2 Proposed Solution
The Lang module provides a structured framework for managing lang operations within the Laraxot ecosystem, integrated with Xot base models and Filament admin interface.

### 1.3 Business Value Proposition
- **Primary Value**: Automated, consistent lang operations
- **Secondary Value**: Integration with dependent modules for holistic workflow
- **Strategic Alignment**: Platform standardization, compliance, operational efficiency

### 1.4 Success Metrics (High-Level)
| Metric | Current | Target | Timeline |
|--------|---------|--------|----------|
| Processing Time | Manual | <5 min | Q3 2026 |
| Data Accuracy | Variable | >99% | Q3 2026 |
| Audit Trail | Partial | 100% | Q3 2026 |

---

## 2. Goals & Objectives

### 2.1 Primary Goals (SMART)
1. **Specific**: Build Lang functionality with proper data models and UI
2. **Measurable**: 100% of core operations automated and tested
3. **Achievable**: Leverage existing Xot, User, Activity modules
4. **Relevant**: Critical for lang workflow
5. **Time-bound**: MVP by Q3 2026

### 2.2 Secondary Goals
- PDF/export capabilities
- Integration with dependent modules
- Dashboard and analytics

### 2.3 Non-Goals
- External system integration (unless specified)
- Real-time dashboards (future phase)

### 2.4 Key Results (OKRs)
| Objective | Key Result | Target | Status |
|-----------|------------|--------|--------|
| Automation | Core operations | 100% | Pending |
| Reporting | Export capabilities | Available | Pending |
| Audit | Trail coverage | 100% | Pending |

---

## 3. Target Users

### 3.1 User Personas

#### Persona 1: Administrator
| Attribute | Details |
|-----------|---------|
| Role | Admin |
| Goals | Configure and manage lang |
| Pain Points | Manual processes, no audit trail |
| Technical Level | Intermediate |
| Usage Frequency | Daily |

**User Story**:
> As an Administrator, I want to manage lang operations, so that I can ensure consistent and auditable processes.

#### Persona 2: End User
| Attribute | Details |
|-----------|---------|
| Role | End User |
| Goals | Use lang features in daily workflow |
| Pain Points | Complex manual steps |
| Technical Level | Basic |
| Usage Frequency | Weekly |

**User Story**:
> As an End User, I want to access lang features easily, so that I can complete my tasks efficiently.

### 3.2 Use Cases
| ID | Use Case | Actor | Trigger | Outcome |
|----|----------|-------|---------|---------|
| UC-001 | CRUD operations | Admin | Create/Update | Record managed |
| UC-002 | Bulk operations | Admin | Batch import | Records processed |
| UC-003 | Export data | Admin | Report request | File exported |
| UC-004 | View audit log | Auditor | Compliance check | Audit trail shown |

### 3.3 Pain Points Addressed
| Pain Point | Severity | How Solved |
|------------|----------|------------|
| Manual processing | High | Automated operations |
| No audit trail | High | Activity module integration |
| Inconsistent data | Medium | Standardized models |

---

## 4. Functional Requirements

### 4.1 Requirements Matrix

| ID | Requirement | Description | Priority | Acceptance Criteria |
|----|-------------|-------------|----------|---------------------|
| FR-001 | CRUD Operations | Create, read, update, delete records | P0 | Full CRUD via Filament |
| FR-002 | Bulk Import | Import records from CSV/JSON | P0 | Import with validation |
| FR-003 | Export | Export data to PDF/CSV | P1 | Download available |
| FR-004 | Audit Trail | Log all changes | P1 | Activity log entries |
| FR-005 | Filtering | Search and filter records | P1 | Filters on table |
| FR-006 | Integration | Connect to dependent modules | P2 | Data sync working |

### 4.2 Priority Definitions
- **P0 (Critical)**: CRUD operations, bulk import
- **P1 (High)**: Export, audit trail, filtering
- **P2 (Medium)**: Integration with dependent modules

---

## 5. Non-Functional Requirements

### 5.1 Performance Requirements
| Metric | Requirement | Measurement |
|--------|-------------|-------------|
| CRUD Operations | <100ms per operation | Response time |
| Bulk Import | <1 min for 1000 records | Batch processing |
| Export | <5 seconds for report generation | PDF/CSV generation |

### 5.2 Security Requirements
- [x] Authentication for all access
- [x] Authorization via Filament policies
- [x] Audit logging for all changes
- [x] Data isolation via tenant scoping

### 5.3 Scalability Requirements
- Support 10,000+ records
- Database indexing on key fields
- Queue-based bulk operations

---

## 6. User Experience

### 6.1 User Flows


### 6.3 Design Principles
- Consistent with Laraxot patterns
- Simple CRUD interface
- Bulk operations support
- Clear feedback on actions

---

## 7. Technical Considerations

### 7.1 Architecture Overview
```
┌─────────────────────────────────────────────┐
│              Lang Module                     │
│  ┌──────────────┐  ┌──────────────┐         │
│  │ Models       │  │ Actions      │         │
│  └──────────────┘  └──────────────┘         │
│  ┌──────────────┐  ┌──────────────┐         │
│  │ Filament     │  │ Exports      │         │
│  │ Resources    │  │              │         │
│  └──────────────┘  └──────────────┘         │
└─────────────────────────────────────────────┘
       │              │
       ▼              ▼
┌─────────────┐ ┌─────────────┐
│   Xot       │ │   Activity  │
│   Module    │ │   Module    │
└─────────────┘ └─────────────┘
```

### 7.2 Dependencies
| Dependency | Type | Version | Criticality |
|------------|------|---------|-------------|
| Laravel | Framework | 12.x | Critical |
| Filament | UI Framework | 5.x | High |
| Xot Module | Internal | 1.x | Critical |
| Activity Module | Internal | 1.x | High |

### 7.3 Technical Constraints
- PHP 8.3+ required
- Laravel 13+ required
- Filament v5 for UI
- MySQL 8.0+

---

## 8. Release Criteria
- 100% PHPStan Level 10 compliance
- Pest test coverage >90%
- All CRUD operations functional
- Integration with Xot base verified
- Documentation complete (this PRD, ARCHITECTURE, TECH_SPEC)

---

## 9. Timeline & Milestones

| Milestone | Date | Status |
|-----------|------|--------|
| Requirements Complete | 2026-08-04 | Complete |
| Design Complete | 2026-08-15 | Pending |
| Development Start | 2026-08-16 | Pending |
| MVP (P0) | 2026-09-15 | Pending |
| Full Release | 2026-10-15 | Pending |

---

## 10. Open Questions

| ID | Question | Owner | Due Date | Status |
|----|----------|-------|----------|--------|
| Q-001 | What are the specific business rules for Lang? | Product | 2026-08-10 | Open |
| Q-002 | Should reports be customizable per tenant? | Design | 2026-08-12 | Open |

---

## Appendix

### Glossary
| Term | Definition |
|------|------------|
| Lang | Translation and localization management module |
| Module | Self-contained Laravel module following Laraxot conventions |

### Related Documents
- [Architecture](raccolta-architettura.md#architecture-8f6366fd8e)
- [Technical Specification](raccolta-funzionalita.md#tech-spec-6947e27ed2)
- [User Stories](raccolta-storie-e-requisiti.md#lang-epics-and-stories-9a55499378)


<a id="product-launch-plan-bcc5aa03ad"></a>

## Lang Module - Product Launch Plan

Fonte `product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Module - Product Launch Plan"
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

# Lang Module - Product Launch Plan

**Module:** Lang
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy multi-language support
2. **Coverage:** Support 2 languages (EN, ES)
3. **User:** Auto-detect and switch language
4. **Quality:** 90%+ translation accuracy

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Language requirements defined
- [ ] Translation system selected
- [ ] Initial translations commissioned

### T-6 Weeks
- [ ] i18n infrastructure implemented
- [ ] Language detection working
- [ ] Translation files structured

### T-4 Weeks
- [ ] Translations completed
- [ ] Quality review done
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Fallback tested
- [ ] Support prepared

### T-1 Week
- [ ] Production deployment verified
- [ ] All languages tested

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable multi-language |
| 10:00 AM | Verify detection |
| 2:00 PM | Test all languages |
| 4:00 PM | Review metrics |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review language usage
- [ ] Check for missing translations
- [ ] Gather user feedback

### T+4 Weeks
- [ ] Month 1 analysis
- [ ] Quality assessment
- [ ] Next language planning

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Languages Live** | 2+ |
| **Detection Accuracy** | 95%+ |
| **Missing Translations** | <50 |
| **User Satisfaction** | 4.0/5.0 |

---

*Last Updated: March 12, 2026*


<a id="product-requirements-5109dfdff4"></a>

## Product Requirements Document (PRD)

Fonte `product-requirements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Product Requirements Document (PRD)"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Product Requirements Document (PRD)

## Metadata

| Campo | Valore |
|-------|--------|
| **Version** | 1.0.0 |
| **Status** | Approved |
| **
| **Owner** | Core Team |
| **Module** | Lang |
| **Repository** | laraxot/module_lang_fila5 |

---

## 1. Panoramica del Prodotto

### Descrizione Breve
Il modulo Lang gestisce **internazionalizzazione (i18n)** e **localizzazione (l10n)** per l'ecosistema Laraxot. Fornisce traduzioni database-driven, gestione lingue e localizzazione URL.

### Visione
Supportare applicazioni completamente multi-lingua con:
- Traduzioni gestibili da admin
- URL localizzate
- Contenuti dinamici traducibili
- RTL support

### Target Users
- **Admin**: Gestione traduzioni
- **Editor**: Tradurre contenuti
- **Utente**: Navigazione nella propria lingua

---

## 2. Problema

### Problema Risolto
- File JSON non editabili da admin
- URL non localizzate
- Contenuti dinamici non traducibili
- Mancanza fallback lingua

### Pain Points
- Traduttori non tecnici
- Aggiornamento costoso
- Inconsistenza traduzioni
- SEO multilingua

---

## 3. Soluzione Proposta

### Funzionalità Core

#### 3.1 Gestione Lingue
- [x] CRUD lingue
- [x] ISO codes
- [x] Direction (LTR/RTL)
- [x] Locale fallback
- [x] Active status

#### 3.2 Traduzioni Database
- [x] Translation model
- [x] Group/key structure
- [x] Import/Export JSON
- [x] Auto-sync
- [x] Translation UI

#### 3.3 URL Localization
- [x] Localized routes
- [x] Middleware locale
- [x] SEO hreflang
- [x] Canonical URLs

#### 3.4 Contenuti Traducibili
- [x] Spatie Translatable integration
- [x] Model translations
- [x] Slug localization
- [x] Media localization

### Flusso

```
Request /it/prodotti
    ↓
LocaleMiddleware setta app()->setLocale('it')
    ↓
View usa trans('product.title')
    ↓
DB lookup: group=product, key=title, locale=it
    ↓
Fallback se non trovato: group=product, key=title, locale=en
    ↓
Response
```

---

## 4. Scope

### In Scope
- [x] CRUD lingue
- [x] Database translations
- [x] URL localization
- [x] RTL support
- [x] SEO

### Out of Scope
- [ ] Machine translation
- [ ] Translation memory

---

## 5. Metriche

| KPI | Target |
|-----|--------|
| Translation Lookup | <10ms |
| Coverage Report | 100% |
| Missing Keys | <1% |

---

## 6. Dipendenze

### Esterne
| Pacchetto | Scopo |
|-----------|-------|
| mcamara/laravel-localization | URL localization |
| lara-zeus/spatie-translatable | Model translations |
| rinvex/countries | Country data |

### Interne
Xot, Tenant, Media

---

## 7. Appendici

### Glossario
| Termine | Definizione |
|---------|-------------|
| i18n | Internazionalizzazione |
| l10n | Localizzazione |
| Locale | Identificatore lingua (it, en) |
| RTL | Right-to-Left (arabo, ebraico) |
| Fallback | Lingua default se manca traduzione |


<a id="product-strategy-cf7b020e8f"></a>

## Lang Module - Product Strategy

Fonte `product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Module - Product Strategy"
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

# Lang Module - Product Strategy

**Module:** Lang
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Executive Summary

The Lang module enables global accessibility through comprehensive internationalization, allowing the platform to serve users in their preferred language.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Localization Services** | $50B | $5B | $250M |
| **Translation Tech** | $10B | $1B | $50M |
| **Total** | $60B | $6B | $300M |

---

## Strategic Pillars

### Pillar 1: Coverage
Support all major world languages.

### Pillar 2: Quality
Ensure accurate, natural translations.

### Pillar 3: Efficiency
Streamline translation workflows.

### Pillar 4: Intelligence
Leverage AI for scale.

---

## Go-to-Market Strategy

### Phase 1: Foundation (Q1 2026)
- Core i18n system
- Key language support

### Phase 2: Expansion (Q2-Q3 2026)
- More languages
- Management tools

### Phase 3: Intelligence (Q4 2026)
- AI assistance
- Community features

---

## Financial Projections

| Year | Market Expansion | Efficiency Gain | Total |
|------|------------------|-----------------|-------|
| 2026 | $500K | $100K | $600K |
| 2027 | $2M | $300K | $2.3M |
| 2028 | $5M | $500K | $5.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Poor translations** | Professional review, QA |
| **Missing content** | Coverage tracking, alerts |
| **Maintenance burden** | Automation, workflows |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Languages** | 20+ |
| **Coverage** | 100% |
| **Quality Score** | 95%+ |
| **User Satisfaction** | 4.5/5.0 |

---

*Last Updated: March 12, 2026*


<a id="product-launch-plan-1eb55b87a8"></a>

## Lang Module - Product Launch Plan

Fonte `product_launch_plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang Module - Product Launch Plan"
type: alias
status: superseded
canonical: "PRODUCT_LAUNCH_PLAN.md"
qmd: "product_launch_plan alias superseded"
~~~

</details>

# Lang Module - Product Launch Plan

Documento identico al canonico: [PRODUCT_LAUNCH_PLAN.md](raccolta-funzionalita.md#product-launch-plan-6cdedae209).

Canonico: `laravel/Modules/Lang/docs/PRODUCT_LAUNCH_PLAN.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="product-strategy-dbd180c124"></a>

## Lang Module - Product Strategy

Fonte `product_strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang Module - Product Strategy"
type: alias
status: superseded
canonical: "PRODUCT_STRATEGY.md"
qmd: "product_strategy alias superseded"
~~~

</details>

# Lang Module - Product Strategy

Documento identico al canonico: [PRODUCT_STRATEGY.md](raccolta-funzionalita.md#product-strategy-a97632f58f).

Canonico: `laravel/Modules/Lang/docs/PRODUCT_STRATEGY.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="project-completion-gaps-864d728f9e"></a>

## Lacune di completamento: Lang

Fonte `project-completion-gaps.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lacune di completamento: Lang"
type: audit
status: open
created: 2026-10-28
updated: 2026-10-28
tags: [project-readiness, documentation, module]
qmd: "Lang module lacune completamento progetto backlog documentazione qualità gate test integrazione"
related:
  - "../../Xot/docs/project-completion-readiness.md"
~~~

</details>

# Lacune di completamento: Lang

## Esito

Questo censimento documentale non certifica il completamento funzionale del module.
Il completamento resta **non dimostrato** finché non sono chiusi e verificati i criteri
sotto elencati e le story aperte del modulo/tema in `docs/sprint-status.yaml`.

## Evidenza documentale rilevata

- Markdown sotto `docs/`: **1003**.
- Story BMAD trovate (`*.story.md`): **37**; il conteggio non implica che siano
  concluse né che coprano tutti i requisiti.
- Frontmatter iniziale presente: **1002/1003**.
- README/purpose mancanti: Nessun README/purpose mancante nella verifica.
- Controllo frontmatter: 1 Markdown senza frontmatter rilevato con controllo apertura file (`---` iniziale); correggere e validare il frontmatter.

## Lavoro necessario per poter chiudere

1. Riconciliare i requisiti del module con le story BMAD: nessun requisito senza AC,
   owner, dipendenze e stato verificabile.
2. Chiudere le story non concluse nel relativo sprint status; non dedurre `done` dal
   solo fatto che il codice o una story esistano.
3. Verificare le boundary del modulo/tema con i consumatori, permessi, tenant, dati e
   contratti di integrazione applicabili; registrare le prove nella story owner.
4. Eseguire i gate applicabili (Pest, PHPStan per modulo e controlli di qualità) e
   riportare comando, esito e limiti ambientali. Nessuna verifica funzionale è stata
   eseguita da questo censimento documentale.
5. Aggiornare i documenti e gli indici QMD dopo ogni chiusura; i nomi `.md` restano
   kebab-case stabili, senza date o timestamp.

## Criterio di chiusura

Story e acceptance criteria pertinenti chiusi; regressioni assenti nei gate applicabili;
integrazioni reali documentate; documentazione e QMD aggiornati. Questo file va aggiornato
solo con evidenze nuove, non con supposizioni.

## Story BMAD non concluse nel corpus owner

Lettura read-only delle 37 story locali (`*.story.md`): 23 hanno uno stato diverso da done/completed/superseded/invalid o non hanno stato esplicito. I conteggi descrivono il frontmatter delle story, non sostituiscono `docs/sprint-status.yaml`.

| Stato | Numero |
|---|---:|
| `in-progress` | 2 |
| `in_progress` | 1 |
| `open` | 1 |
| `ready-for-dev` | 6 |
| `review` | 2 |
| `draft` | 1 |
| `backlog` | 3 |
| `analysis-complete-partial-fix` | 1 |
| `completed` | 1 |
| `done` | 12 |
| `partial` | 1 |
| `superseded` | 1 |
| `unspecified` | 5 |

### Esempi prioritari da riconciliare

- `in-progress`: [`7.1.phpstan-translation-contracts.story.md`](../../stories/7.1.phpstan-translation-contracts.story.md)
- `in-progress`: [`8.10.phpstan-cluster2-lang-pdnd-ui.story.md`](../../stories/8.10.phpstan-cluster2-lang-pdnd-ui.story.md)
- `in_progress`: [`lang-phpstan-l10.story.md`](raccolta-storie-e-requisiti.md#lang-phpstan-l10-story-7a333e7f6d)
- `open`: [`lang-docs-graphify-tracked.story.md`](raccolta-storie-e-requisiti-parte-a.md#lang-docs-graphify-tracked-story-8a035f10ec)
- `ready-for-dev`: [`12.1.retire-lang-http-switchers.story.md`](raccolta-storie-e-requisiti-parte-a.md#12-1-retire-lang-http-switchers-story-73ab6bc634)
- `ready-for-dev`: [`7.3.phpstan-paramtype-coverage.story.md`](raccolta-storie-e-requisiti-parte-a.md#7-3-phpstan-paramtype-coverage-story-edc565047f)
- `ready-for-dev`: [`lang-autolabelaction-hardening.story.md`](raccolta-storie-e-requisiti-parte-a.md#lang-autolabelaction-hardening-story-643580556c)
- `ready-for-dev`: [`lang-translation-loading-fix.story.md`](raccolta-storie-e-requisiti-parte-a.md#lang-translation-loading-fix-story-c48751c5ee)

Prima di lavorare su questi elementi, verificare lo stato canonico nello sprint status, claim/lock e dipendenze. Una story senza `status` non va considerata automaticamente completata.


<a id="project-structure-a57cabbf6c"></a>

## Project Structure: Module Lang

Fonte `project-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "project structure"
issues: []
discussions: []
title: "Project Structure: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
status: draft
~~~

</details>

# Project Structure: Module **Lang**

## Directory Structure

\`\`\`
./laravel/Modules/Lang/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE: Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── ARCHITECTURE.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `ON-DEMAND-PATTERN.md` | **Leggi prima**: pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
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
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](../../docs/wiki/rules/)
- [Global Skills](../../docs/wiki/skills/)
- [Global Commands](../../docs/wiki/commands/)
- [Global Memories](../../docs/wiki/memories/)
- [Global Rules](../rules)
- [Global Skills](wiki/skills)
- [Global Commands](../commands)
- [Global Memories](../memories)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Lang"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


<a id="publish-yml-04e968cfcd"></a>

## Publish.Yml

Fonte `publish.yml.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Publish.Yml"
module: "Lang"
type: concept
tags: [publish.yml]
created: 2026-07-14
updated: 2026-07-14
qmd: "publish.yml"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

name: Publish

on:
  push:
    branches:
      - master

permissions:
  contents: write

jobs:
  build:

    runs-on: ubuntu-latest

    steps:
    - name: Checkout
      uses: actions/checkout@master

    - name: Validate composer.json and composer.lock
      run: composer validate

    - name: Composer
      run: composer install --no-progress --no-suggest

    - name: Node
      run: npm install

    - name: Production
      run: npm run prod

    - name: CNAME
      run: echo "privacyfed.github.io/doc_extrafield" > ./build_production/CNAME

    - name: gh-pages
      uses: JamesIves/github-pages-deploy-action@v4.4.2
      with:
        branch: gh-pages
        folder: build_production


<a id="purpose-8379d77865"></a>

## Lang: scopo del modulo e come raggiungerlo meglio

Fonte `purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [lang, purpose, traduzioni, label, filament, chiavi]
qmd: "lang scopo modulo traduzioni label placeholder helper text filament chiavi mancanti fallback"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_lang_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_lang_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_lang_fila5/discussions/"
~~~

</details>

# Lang: perche' esiste

Documento breve. Analisi completa (confini, switcher, scrittura chiavi): [scopo.md](raccolta-funzionalita-parte-d.md#scopo-5d013d0bdc).
Indice: [00-INDEX.md](../../00-index.md).

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

## L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP: e **704 documenti** in `docs/`.

Quel rapporto (62 file di codice, 704 di documentazione) e' il segnale piu' onesto del
modulo: il problema che risolve e' fatto di regole e convenzioni molto piu' che di
codice.

## La regola che genera tutto il resto

In questo progetto e' **vietato** usare `->label()`, `->placeholder()` e
`->helperText()` nelle classi Filament. Il testo si risolve per convenzione dalla
chiave del campo nel file di lingua del modulo.

Non e' pedanteria. Tre conseguenze concrete:

1. Un'etichetta scritta inline e' invisibile a chi cura le traduzioni.
2. La stessa cosa finisce chiamata in due modi in due schermate.
3. Nessuno puo' rivedere i testi senza toccare il codice: e in una PA i testi li
   rivede chi non programma.

E' anche il motivo per cui gli array di `getFormSchema()` sono **associativi**: la
chiave e' il ponte verso la traduzione. Rinominarla o passare a `array_values()` rompe
l'etichetta senza rompere il codice.

## Come raggiungerlo **meglio**

### 1. Una chiave mancante deve fallire in sviluppo e ripiegare in produzione

Oggi una chiave assente si manifesta come la chiave stessa stampata a video
(`ptv.scheda.fields.dal`). E' brutto ma non blocca: quindi arriva in produzione.

**Azione:** in ambiente di sviluppo e nei test, chiave mancante = eccezione. In
produzione, fallback leggibile. Il momento giusto per accorgersene e' quando si scrive
il campo.

### 2. Serve un comando che elenchi le chiavi mancanti e quelle orfane

**Azione:** `php artisan lang:audit {modulo}` che confronti le chiavi usate nel codice
con quelle definite, in entrambe le direzioni. Le orfane sono debito; le mancanti sono
bug visibili all'utente.

### 3. La struttura dei file di lingua e' una convenzione: va verificata

Il progetto ha una struttura attesa (per modulo, per risorsa, con `fields`, `actions`,
`navigation`). Se un modulo devia, le etichette non si risolvono e nessuno capisce
perche'.

**Azione:** un test che validi la forma dei file `lang/` di ogni modulo. E' la stessa
famiglia di guardie di `xot:check-accessor-twins`.

### 4. Italiano prima di tutto, ma le chiavi in inglese

Le chiavi e i nomi di file restano in inglese: e' la regola di naming del progetto -
mentre i valori sono in italiano, che e' la lingua dell'amministrazione. Confondere i
due piani produce chiavi come `scheda.campi.data_inizio`, che nessun modulo condiviso
puo' riusare.

### 5. 704 documenti per 62 file di codice

Come Xot, Notify, Activity e UI: `index.md` a una schermata, un canonico per argomento.
Questo modulo, che esiste per rendere le parole gestibili, e' quello che ne ha di piu'
fuori controllo.

## Confini: cosa **non** appartiene a Lang

- I **testi delle comunicazioni** verso i cittadini: Notify (sono template con dati,
  non etichette di interfaccia).
- La **localizzazione di numeri e date** nella logica: dominio.
- Le **classi base Filament**: Xot.

## Collegamenti

- `docs/wiki/rules/no-filament-labels.md`: il divieto e il perche'
- `docs/wiki/rules/filament-table-columns-array-keys.md`: chiavi associative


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
~~~

</details>

# Raw LLM Wiki Sources

Append-only staging area for source material that must be preserved before it is summarized into the local wiki.

Rules:
- keep raw captures close to the original source;
- prefer Markdown when possible;
- do not rewrite raw material to make it look cleaner;
- promote stable knowledge into `../wiki/`.


<a id="index-227028dd74"></a>

## Raw Sources: Lang

Fonte `raw/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Raw Sources: Lang"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
~~~

</details>

# Raw Sources: Lang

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

→ `docs/wiki/index.md`: catalogo dei nodi di conoscenza
→ `docs/wiki/log.md`: log append-only degli ingest
→ `docs/wiki/concepts/`, `entities/`, `summaries/`: pagine wiki tematiche

## Schema di riferimento

→ `docs/.schema/wiki-schema.md` (root progetto)
→ `docs/project/llm-wiki-module-adoption.md` (guida per moduli/temi)

---

*Ultimo aggiornamento: 2026-04-15*


<a id="changelog-55ef441086"></a>

## Changelog

Fonte `raw/root-import/changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Changelog"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
~~~

</details>

# Changelog

All notable changes to `:package_name` will be documented in this file.

## 1.0.0 - 202X-XX-XX

- initial release


<a id="readme-en-38825943c4"></a>

## 🌐 Lang: English presentation

Fonte `readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "🌐 Lang: English presentation"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# 🌐 Lang: English presentation

[![Domain-i18n](https://img.shields.io/badge/Domain-i18n-5E35B1.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Italian in UI, English in code.** Structured keys, no hardcoded `->label()`: i18n that scales across 20 modules.

---

## Why it exists

Centralizes translations and Filament/Livewire label conventions.

## Superpowers

- Cross-module LangServiceProvider
- Expanded label/placeholder/tooltip structure
- Multi-locale support
- Key sync and quality checks

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Details matter: **every string in the right place**.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../..) |

---

**Module** `lang` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


<a id="readme-5a831ea67c"></a>

## Documentation

Fonte `readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang readme md"
bmad: true
module: Lang
~~~

</details>

# Documentation

This directory contains documentation for the module.

## Structure

- **architecture.md** - Module architecture and design patterns
- **README.md** - This file

## Guidelines

- Gestione file traduzioni Laravel (.php e .json)
- Editor Filament per traduzioni multi-lingua
- Sincronizzazione traduzioni tra lingue
- Helper per traduzioni dinamiche
- Support per traduzioni modulo-specifiche
- Caching traduzioni per performance

## Funzionalità Principali

- **Translation File Management**: Leggi/scrivi file traduzioni PHP e JSON
- **Translation Editor**: Filament UI per edit traduzioni in real-time
- **Language Sync**: Sincronizza chiavi nuove tra lingue
- **Dynamic Translations**: Runtime translation lookup e fallback
- **Module Translations**: Traduzioni specifiche per ogni modulo
- **Translation Publishing**: Publish traduzioni da moduli a Laravel lang/
- **Translator Adapter**: Wrapper attorno translator di Laravel

## Struttura del Modulo

```
Modules/Lang/
├── app/
│   ├── Actions/
│   │   ├── ReadTranslationFileAction.php
│   │   ├── WriteTranslationFileAction.php
│   │   ├── SyncTranslationsAction.php
│   │   ├── PublishTranslationAction.php
│   │   ├── TranslatorAction.php
│   │   └── GetAllTranslationAction.php
│   ├── Services/
│   │   └── TranslationService.php
│   ├── Adapters/
│   │   └── TranslatorAdapter.php
│   ├── Datas/
│   │   ├── TranslationData.php
│   │   └── LangData.php
│   ├── Casts/
│   │   └── LangField.php
│   ├── Filament/
│   │   └── Resources/
│   │       ├── TranslationFileResource.php
│   │       └── Pages/
│   └── Models/
│       └── BaseModelLang.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── lang/
│   │   ├── en/
│   │   ├── it/
│   │   └── ...
│   └── views/
├── tests/
├── docs/
│   └── README.md
├── module.json
└── composer.json
```

## Componenti Principali

| Classe | Scopo | Tipo |
|--------|-------|------|
| `ReadTranslationFileAction` | Leggi file traduzioni | Action |
| `WriteTranslationFileAction` | Scrivi file traduzioni | Action |
| `SyncTranslationsAction` | Sincronizza tra lingue | Action |
| `PublishTranslationAction` | Publish traduzioni | Action |
| `TranslatorAction` | Translation lookup | Action |
| `TranslationService` | Logica traduzioni | Service |
| `TranslatorAdapter` | Wrapper translator Laravel | Adapter |

## Trait Disponibili

| Trait | Scopo | Utilizzo |
|-------|-------|----------|
| `Modules\Lang\Traits\HasTranslator` | Helper translation lookup | Qualsiasi class |

**Utilizzo**:
```php
use Modules\Lang\Traits\HasTranslator;

class User extends Model
{
    use HasTranslator;

    public function greetingMessage(): string
    {
        return $this->trans('user.greeting', ['name' => $this->name]);
    }
}
```

## Utilizzo Comune

### Scenario 1: Leggere Traduzioni da File

```php
use Modules\Lang\Actions\ReadTranslationFileAction;

$translations = ReadTranslationFileAction::execute([
    'file' => 'user',
    'language' => 'en',
    'module' => 'User', // opzionale
]);

// Result: array associativo chiavi => traduzioni
echo $translations['welcome']; // "Welcome to the app"
```

### Scenario 2: Scrivere Traduzioni

```php
use Modules\Lang\Actions\WriteTranslationFileAction;

WriteTranslationFileAction::execute([
    'file' => 'user',
    'language' => 'it',
    'content' => [
        'welcome' => 'Benvenuto nell\'app',
        'goodbye' => 'Arrivederci',
    ],
    'module' => 'User', // opzionale
]);
```

### Scenario 3: Sincronizzare Traduzioni

```php
use Modules\Lang\Actions\SyncTranslationsAction;

SyncTranslationsAction::execute([
    'file' => 'user',
    'source_language' => 'en',
    'target_languages' => ['it', 'de', 'fr'],
    'missing_keys_only' => true, // solo chiavi nuove
]);
```

### Scenario 4: Usare Translator Helper

```php
use Modules\Lang\Actions\TranslatorAction;

$message = TranslatorAction::execute([
    'key' => 'user.welcome',
    'params' => ['name' => 'Mario'],
    'language' => 'it',
    'default' => 'Welcome :name', // fallback
]);

// Result: "Benvenuto Mario" (se esiste traduzione it)
//         "Welcome Mario" (fallback a English)
```

### Scenario 5: Form Input Traduzioni

```php
use Modules\Lang\Filament\Resources\TranslationFileResource;

// Filament resource automatico per edit traduzioni
// UI: dropdown per lingua + form editor per valori
```

## Configuration

### Language Configuration

Configurare lingue in `laravel/config/local/lang/config.php`:

```php
return [
    'default_language' => 'en',

    'supported_languages' => [
        'en' => 'English',
        'it' => 'Italiano',
        'de' => 'Deutsch',
        'fr' => 'Français',
    ],

    'paths' => [
        'resources' => resource_path('lang'),
        'modules' => base_path('Modules/*/resources/lang'),
    ],

    'cache_translations' => true,
    'cache_ttl' => 3600, // 1 hour
];
```

### Translation File Structure

File traduzioni PHP (standard Laravel):

```php
// resources/lang/en/user.php
return [
    'welcome' => 'Welcome :name',
    'goodbye' => 'Goodbye',
    'role' => [
        'admin' => 'Administrator',
        'user' => 'Regular User',
    ],
];
```

File traduzioni JSON:

```json
{
    "Welcome": "Welcome",
    "Hello {name}": "Hello {name}",
    "user.profile": "User Profile"
}
```

## Filament Translation Editor

### Translation File Resource

Filament resource per edit traduzioni in UI:

```php
TranslationFileResource::class
// Features:
// - List traduzioni files
// - Edit traduzioni per lingua
// - Sincronizzazione missing keys
// - Preview in context
// - Bulk export/import
```

### Usage

```bash
# Accedere Filament admin
/admin/translations

# Edit file traduzioni
# - Seleziona lingua
# - Modifica stringhe
# - Save (auto-write file)
```

## Helper Functions

### trans() Helper Extended

```php
// Standard Laravel
$text = trans('user.welcome', ['name' => 'Mario']);

// With fallback language
$text = trans('user.greeting', ['lang' => 'it'], 'Hello');

// Check translation exists
if (trans_has('user.welcome')) { ... }
```

### Module Translations

```php
// Traduzioni specifiche modulo
$text = trans('User::messages.welcome');

// Load modulo namespace
trans()->addJsonPath(module_path('User/resources/lang'));
```

## Testing

```bash
# Run Lang module tests
./vendor/bin/pest Modules/Lang/tests

# Run translation tests
./vendor/bin/pest Modules/Lang/tests/Feature/TranslationSyncTest.php

# With coverage
./vendor/bin/pest Modules/Lang/tests --coverage
```

## Quality Standards

- **PHPStan**: Level 10 (zero baseline)
- **Test Coverage**: Minimum 80%
- **Code Style**: PSR-12 via Pint

Run locally:
```bash
php -d memory_limit=-1 ./vendor/bin/phpstan analyse --level=max Modules/Lang
./vendor/bin/pest Modules/Lang/tests --coverage
./vendor/bin/pint Modules/Lang
```

## Design Principles

### Single Source of Truth

- Translations stored in single canonical location
- Sync from source (English) to other languages
- Version control translation files

### Lazy Loading

- Cache translations in production
- Reload on-demand for admin changes
- Clear cache on translation publish

### Module Isolation

- Each module has its own translation files
- Lang module publishes to Laravel lang/
- No duplication across modules

## Dipendenze / Moduli Correlati

- [Xot - Framework Base](../../../../Xot/docs/README.md) — Always dependency
- [User - Authentication](../../../../User/docs/README.md) — For user-facing strings
- [Cms - Content](../../../../Cms/docs/README.md) — For content translations
- [Notify - Notifications](../../../../Notify/docs/README.md) — For email translations

## Documenti Correlati

- [PHPStan Configuration](../../../../../phpstan.neon)

## Regole Critiche

1. **Always extend Xot base classes** — Never extend Laravel/Filament directly
2. **Use namespace `Modules\Lang`** — Never `app\Lang`
3. **Strict typing** — `declare(strict_types=1);` in all files
4. **One source of truth** — Store translations centrally, not scattered
5. **Cache translations** — Use Laravel cache for performance
6. **Publish before deploy** — Publish translations to resources/lang/
7. **No Log statements** — Let Laravel handle exceptions

## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../../../bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

---

**Status**: ✅ Production
**Last Updated**: 2026-07-14
**Requirements**: PHP 8.3+, Laravel 13
**PHPStan Level**: 10 (Compliant)


<a id="redundancy-analysis-47194aee1d"></a>

## REDUNDANCY ANALYSIS

Fonte `redundancy-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "REDUNDANCY ANALYSIS"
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

Redundancy analysis available: docs/analysis/redundancies/summary.md


<a id="redundancy-report-89e175d77a"></a>

## Redundancy Report: Modulo Lang

Fonte `redundancy-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Redundancy Report: Modulo Lang"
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

- Inventario [ridondanze cross-modulo](raccolta-funzionalita-parte-d.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report: Modulo Lang

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🟠 BaseMorphPivot NON estende XotBaseMorphPivot

**File**: `app/Models/BaseMorphPivot.php`

```php
// ATTUALE (NON conforme)
abstract class BaseMorphPivot extends MorphPivot
{
    use Updater;
}

// CORRETTO
abstract class BaseMorphPivot extends XotBaseMorphPivot {}
```

### 2. 🟠 BaseModelLang: Duplicato con Cms

| File | Modulo |
|------|--------|
| `app/Models/BaseModelLang.php` | Lang |
| `Modules/Cms/app/Models/BaseModelLang.php` | Cms |

Verificare quale è la versione canonica. Lang, essendo il modulo di traduzione, dovrebbe essere l'owner.

### 3. 🟡 AutoLabelAction: Versione canonica (Lang è owner)

**File**: `app/Actions/Filament/AutoLabelAction.php`

Questa è la versione completa con SVG, traduzioni, HtmlString. Esiste una copia ridotta in `Modules/Xot/app/Actions/Filament/AutoLabelAction.php` che dovrebbe essere eliminata.

**Nota**: Lang è il modulo canonico per `AutoLabelAction` perché gestisce traduzioni.

### 4. 🟡 EventServiceProvider: Non usa XotBaseEventServiceProvider

**File**: `app/Providers/EventServiceProvider.php`

Estende `BaseEventServiceProvider` (Laravel) invece di `XotBaseEventServiceProvider`.

## Riepilogo

| Priorità | Problema | Stato |
|----------|----------|-------|
| 🟠 | BaseMorphPivot non conforme | Da risolvere |
| 🟠 | BaseModelLang duplicato con Cms | Da verificare |
| 🟡 | AutoLabelAction è la versione canonica | OK: Xot va pulito |
| 🟡 | EventServiceProvider inconsistente | Da standardizzare |


<a id="redundancy-analysis-598fe06d9b"></a>

## REDUNDANCY ANALYSIS

Fonte `redundancy_analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "REDUNDANCY ANALYSIS"
type: alias
status: superseded
canonical: "REDUNDANCY_ANALYSIS.md"
qmd: "redundancy_analysis alias superseded"
~~~

</details>

# REDUNDANCY ANALYSIS

Documento identico al canonico: [REDUNDANCY_ANALYSIS.md](raccolta-funzionalita.md#redundancy-analysis-2c2f4dd79f).

Canonico: `laravel/Modules/Lang/docs/REDUNDANCY_ANALYSIS.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="release-marketing-standard-742b16730d"></a>

## Release e README marketing: Lang

Fonte `release-marketing-standard.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "release marketing standard"
issues: []
discussions: []
title: "Release e README marketing: Lang"
type: reference
status: approved
tags: [release, semantic-versioning, changelog, readme, marketing]
created: "2026-05-26"
updated: "2026-05-26"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/153"
~~~

</details>

# Release e README marketing: Lang

## Scopo

Ogni modulo/tema deve essere pubblicabile, comprensibile e desiderabile: workflow release, changelog automatico e README vetrina.

## File canonici locali

- `../README.md`
- `../.github/workflows/semantic-release.yml`
- `../.releaserc.json`
- `../changelog.md`

## Confidenza

La configurazione usa semantic-release con Conventional Commits, changelog, GitHub release e commit automatico del changelog.


<a id="rinvex-countries-usage-a2e1cf4401"></a>

## Rinvex Countries Usage in Lang Module

Fonte `rinvex-countries-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rinvex Countries Usage in Lang Module"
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

# Rinvex Countries Usage in Lang Module

## Overview

The Lang module utilizes the [Rinvex Countries](https://github.com/rinvex/countries) package to provide comprehensive country data including names, ISO codes, flags, currencies, and geographical information. This package provides data for all 250+ countries worldwide.

## Installation

The package is installed via Composer:

```bash
composer require rinvex/countries
```

## Basic Usage

### Getting Single Country

```php
// Get single country by ISO alpha-2 code
$italy = country('it');

// Get country name
echo $italy->getName(); // "Italy"

// Get native name
echo $italy->getNativeName(); // "Italia"

// Get official name
echo $italy->getOfficialName(); // "Italian Republic"

// Get ISO codes
echo $italy->getIsoAlpha2(); // "IT"
echo $italy->getIsoAlpha3(); // "ITA"
echo $italy->getIsoNumeric(); // "380"
```

### Getting All Countries

```php
// Get all countries (short-listed for performance)
$countries = countries();

// Get countries with filtering
$oceaniaCountries = \Rinvex\Country\CountryLoader::where('geo.continent', ['OC' => 'Oceania']);
```

## Usage in NationalFlagSelect Component

The `NationalFlagSelect` component in `Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:

```php
protected function getCountryOptions(): array
{
    // Get all countries using the countries() helper
    $countries = countries();

    // Sort countries by name
    $countries = Arr::sort($countries, function($c) {
        return $c['name'];
    });

    // Map countries to select options with flags
    $options = Arr::mapWithKeys($countries, function($c) {
        $code = $c['iso_3166_1_alpha2'];
        $label = $c['name'];
        $flag_name = strtolower($code);

        // Get localized country name from translation files
        $label = __('lang::countries.' . $flag_name);

        // Generate flag image HTML
        $flag_src = app(AssetAction::class)->execute('lang::svg/flag/' . $flag_name . '.svg');
        $flag = '<img src="' . $flag_src . '" class="h-4 w-6 mr-2" inline-block />';

        $html = '<span class="flex items-center gap-2">' . $flag . $label . '</span>';
        return [$code => "{$html}"];
    });

    return $options;
}
```

## Available Country Data

### Basic Information

- `getName()` - Common name in English
- `getOfficialName()` - Official name in English
- `getNativeName()` - Native name
- `getDemonym()` - Name of residents (e.g., "Italian")
- `getCapital()` - Capital city

### ISO Codes

- `getIsoAlpha2()` - 2-letter ISO code (e.g., "IT")
- `getIsoAlpha3()` - 3-letter ISO code (e.g., "ITA")
- `getIsoNumeric()` - Numeric ISO code (e.g., "380")

### Geographic Data

- `getContinent()` - Continent name
- `getRegion()` - Geographic region
- `getSubregion()` - Geographic sub-region
- `getLatitude()` - Latitude coordinates
- `getLongitude()` - Longitude coordinates
- `getArea()` - Land area in km²
- `getBorders()` - Array of bordering countries
- `isLandlocked()` - Boolean landlocked status

### Languages and Currencies

- `getLanguages()` - Array of official languages
- `getCurrency()` - Primary currency object
- `getCurrencies()` - All currencies used

### Communication

- `getCallingCode()` - International calling code
- `getCallingCodes()` - All calling codes
- `getTld()` - Top-level domain (e.g., ".it")
- `getTlds()` - All top-level domains

### Visual Elements

- `getFlag()` - SVG flag data
- `getEmoji()` - Flag emoji (e.g., "🇮🇹")

### Translations

- `getTranslations()` - Names in multiple languages
- `getTranslation($language)` - Name in specific language

## Integration with Translation Files

The Lang module maintains synchronized translation files for country names and nationalities:

- `Modules/Lang/lang/it/countries.php` - Italian country names
- `Modules/Lang/lang/en/countries.php` - English country names
- `Modules/Lang/lang/de/countries.php` - German country names
- `Modules/Lang/lang/it/nationalities.php` - Italian nationalities
- `Modules/Lang/lang/en/nationalities.php` - English nationalities
- `Modules/Lang/lang/de/nationalities.php` - German nationalities

These files are kept in sync with the Rinvex Countries data to ensure all country codes have corresponding translations.

## Data Structure Example

Each country object contains comprehensive data:

```php
$italy = country('it');

// Returns structured data like:
[
    'name' => [
        'common' => 'Italy',
        'official' => 'Italian Republic',
        'native' => ['ita' => ['common' => 'Italia', 'official' => 'Repubblica Italiana']]
    ],
    'demonym' => 'Italian',
    'capital' => 'Rome',
    'iso_3166_1_alpha2' => 'IT',
    'iso_3166_1_alpha3' => 'ITA',
    'iso_3166_1_numeric' => '380',
    'currency' => ['EUR' => [...]],
    'tld' => ['.it'],
    'languages' => ['ita' => 'Italian'],
    'geo' => [
        'continent' => ['EU' => 'Europe'],
        'area' => 301336,
        'borders' => ['AUT', 'FRA', 'SMR', 'SVN', 'CHE', 'VAT'],
        // ... more geo data
    ],
    'dialling' => [
        'calling_code' => ['39'],
        // ... more dialling data
    ],
    'extra' => [
        'emoji' => '🇮🇹',
        // ... more extra data
    ]
]
```

## Performance Considerations

- When retrieving all countries with `countries()`, you get a short-listed result set for better performance
- When retrieving a single country with `country('code')`, you get the full country details
- Consider caching country data for frequently accessed information
- Use filtering with `CountryLoader::where()` for specific subsets

## Best Practices

1. **Use ISO codes consistently** - Always use lowercase 2-letter ISO codes for consistency
2. **Leverage translations** - Use the translation files instead of hardcoding country names
3. **Cache when appropriate** - Cache country data for better performance in high-traffic scenarios
4. **Validate input** - Always validate country codes before using them
5. **Handle missing data** - Some countries may have incomplete data for certain fields

## Error Handling

```php
try {
    $country = country('invalid');
} catch (\Exception $e) {
    // Handle invalid country code
    $country = null;
}

// Check if country exists
if ($country) {
    echo $country->getName();
} else {
    echo 'Country not found';
}
```

## Related Documentation

- [Translation File Management](raccolta-funzionalita-parte-e.md#translation-file-management-46c01bb943)
- [Filament Components](raccolta-interfaccia.md#filament-d8de7d19cd)
- [Localization System](raccolta-funzionalita-parte-b.md#laravel-localization-4945cbf47f)
- [Static Text Translation](raccolta-funzionalita-parte-d.md#static-text-translation-da1b028e4c)

## External Resources

- [Rinvex Countries GitHub Repository](https://github.com/rinvex/countries)
- [ISO 3166 Country Codes](https://en.wikipedia.org/wiki/ISO_3166-1)
- [Country Data Sources](https://github.com/rinvex/countries#data-sources)
# Rinvex Countries Usage in Lang Module

## Overview

The Lang module utilizes the [Rinvex Countries](https://github.com/rinvex/countries) package to provide comprehensive country data including names, ISO codes, flags, currencies, and geographical information. This package provides data for all 250+ countries worldwide.

## Installation

The package is installed via Composer:

```bash
composer require rinvex/countries
```

## Basic Usage

### Getting Single Country

```php
// Get single country by ISO alpha-2 code
$italy = country('it');

// Get country name
echo $italy->getName(); // "Italy"

// Get native name
echo $italy->getNativeName(); // "Italia"

// Get official name
echo $italy->getOfficialName(); // "Italian Republic"

// Get ISO codes
echo $italy->getIsoAlpha2(); // "IT"
echo $italy->getIsoAlpha3(); // "ITA"
echo $italy->getIsoNumeric(); // "380"
```

### Getting All Countries

```php
// Get all countries (short-listed for performance)
$countries = countries();

// Get countries with filtering
$oceaniaCountries = \Rinvex\Country\CountryLoader::where('geo.continent', ['OC' => 'Oceania']);
```

## Usage in NationalFlagSelect Component

The `NationalFlagSelect` component in `Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:

```php
protected function getCountryOptions(): array
{
    // Get all countries using the countries() helper
    $countries = countries();

    // Sort countries by name
    $countries = Arr::sort($countries, function($c) {
        return $c['name'];
    });

    // Map countries to select options with flags
    $options = Arr::mapWithKeys($countries, function($c) {
        $code = $c['iso_3166_1_alpha2'];
        $label = $c['name'];
        $flag_name = strtolower($code);

        // Get localized country name from translation files
        $label = __('lang::countries.' . $flag_name);

        // Generate flag image HTML
        $flag_src = app(AssetAction::class)->execute('lang::svg/flag/' . $flag_name . '.svg');
        $flag = '<img src="' . $flag_src . '" class="h-4 w-6 mr-2" inline-block />';

        $html = '<span class="flex items-center gap-2">' . $flag . $label . '</span>';
        return [$code => "{$html}"];
    });

    return $options;
}
```

## Available Country Data

### Basic Information

- `getName()` - Common name in English
- `getOfficialName()` - Official name in English
- `getNativeName()` - Native name
- `getDemonym()` - Name of residents (e.g., "Italian")
- `getCapital()` - Capital city

### ISO Codes

- `getIsoAlpha2()` - 2-letter ISO code (e.g., "IT")
- `getIsoAlpha3()` - 3-letter ISO code (e.g., "ITA")
- `getIsoNumeric()` - Numeric ISO code (e.g., "380")

### Geographic Data

- `getContinent()` - Continent name
- `getRegion()` - Geographic region
- `getSubregion()` - Geographic sub-region
- `getLatitude()` - Latitude coordinates
- `getLongitude()` - Longitude coordinates
- `getArea()` - Land area in km²
- `getBorders()` - Array of bordering countries
- `isLandlocked()` - Boolean landlocked status

### Languages and Currencies

- `getLanguages()` - Array of official languages
- `getCurrency()` - Primary currency object
- `getCurrencies()` - All currencies used

### Communication

- `getCallingCode()` - International calling code
- `getCallingCodes()` - All calling codes
- `getTld()` - Top-level domain (e.g., ".it")
- `getTlds()` - All top-level domains

### Visual Elements

- `getFlag()` - SVG flag data
- `getEmoji()` - Flag emoji (e.g., "🇮🇹")

### Translations

- `getTranslations()` - Names in multiple languages
- `getTranslation($language)` - Name in specific language

## Integration with Translation Files

The Lang module maintains synchronized translation files for country names and nationalities:

- `Modules/Lang/lang/it/countries.php` - Italian country names
- `Modules/Lang/lang/en/countries.php` - English country names
- `Modules/Lang/lang/de/countries.php` - German country names
- `Modules/Lang/lang/it/nationalities.php` - Italian nationalities
- `Modules/Lang/lang/en/nationalities.php` - English nationalities
- `Modules/Lang/lang/de/nationalities.php` - German nationalities

These files are kept in sync with the Rinvex Countries data to ensure all country codes have corresponding translations.

## Data Structure Example

Each country object contains comprehensive data:

```php
$italy = country('it');

// Returns structured data like:
[
    'name' => [
        'common' => 'Italy',
        'official' => 'Italian Republic',
        'native' => ['ita' => ['common' => 'Italia', 'official' => 'Repubblica Italiana']]
    ],
    'demonym' => 'Italian',
    'capital' => 'Rome',
    'iso_3166_1_alpha2' => 'IT',
    'iso_3166_1_alpha3' => 'ITA',
    'iso_3166_1_numeric' => '380',
    'currency' => ['EUR' => [...]],
    'tld' => ['.it'],
    'languages' => ['ita' => 'Italian'],
    'geo' => [
        'continent' => ['EU' => 'Europe'],
        'area' => 301336,
        'borders' => ['AUT', 'FRA', 'SMR', 'SVN', 'CHE', 'VAT'],
        // ... more geo data
    ],
    'dialling' => [
        'calling_code' => ['39'],
        // ... more dialling data
    ],
    'extra' => [
        'emoji' => '🇮🇹',
        // ... more extra data
    ]
]
```

## Performance Considerations

- When retrieving all countries with `countries()`, you get a short-listed result set for better performance
- When retrieving a single country with `country('code')`, you get the full country details
- Consider caching country data for frequently accessed information
- Use filtering with `CountryLoader::where()` for specific subsets

## Best Practices

1. **Use ISO codes consistently** - Always use lowercase 2-letter ISO codes for consistency
2. **Leverage translations** - Use the translation files instead of hardcoding country names
3. **Cache when appropriate** - Cache country data for better performance in high-traffic scenarios
4. **Validate input** - Always validate country codes before using them
5. **Handle missing data** - Some countries may have incomplete data for certain fields

## Error Handling

```php
try {
    $country = country('invalid');
} catch (\Exception $e) {
    // Handle invalid country code
    $country = null;
}

// Check if country exists
if ($country) {
    echo $country->getName();
} else {
    echo 'Country not found';
}
```

## Related Documentation

- [Translation File Management](raccolta-funzionalita-parte-e.md#translation-file-management-46c01bb943)
- [Filament Components](raccolta-interfaccia.md#filament-d8de7d19cd)
- [Localization System](raccolta-funzionalita-parte-b.md#laravel-localization-4945cbf47f)
- [Static Text Translation](raccolta-funzionalita-parte-d.md#static-text-translation-da1b028e4c)

## External Resources

- [Rinvex Countries GitHub Repository](https://github.com/rinvex/countries)
- [ISO 3166 Country Codes](https://en.wikipedia.org/wiki/ISO_3166-1)
- [Country Data Sources](https://github.com/rinvex/countries#data-sources)


<a id="rinvex-countries-usage-fefae08b12"></a>

## Rinvex Countries Usage in Lang Module

Fonte `rinvex_countries_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rinvex Countries Usage in Lang Module"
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

# Rinvex Countries Usage in Lang Module

## Overview

The Lang module utilizes the [Rinvex Countries](https://github.com/rinvex/countries) package to provide comprehensive country data including names, ISO codes, flags, currencies, and geographical information. This package provides data for all 250+ countries worldwide.

## Installation

The package is installed via Composer:

```bash
composer require rinvex/countries
```

## Basic Usage

### Getting Single Country

```php
// Get single country by ISO alpha-2 code
$italy = country('it');

// Get country name
echo $italy->getName(); // "Italy"

// Get native name
echo $italy->getNativeName(); // "Italia"

// Get official name
echo $italy->getOfficialName(); // "Italian Republic"

// Get ISO codes
echo $italy->getIsoAlpha2(); // "IT"
echo $italy->getIsoAlpha3(); // "ITA"
echo $italy->getIsoNumeric(); // "380"
```

### Getting All Countries

```php
// Get all countries (short-listed for performance)
$countries = countries();

// Get countries with filtering
$oceaniaCountries = \Rinvex\Country\CountryLoader::where('geo.continent', ['OC' => 'Oceania']);
```

## Usage in NationalFlagSelect Component

The `NationalFlagSelect` component in `/var/www/html/_bases/base_saluteora/laravel/Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:

```php
protected function getCountryOptions(): array
{
    // Get all countries using the countries() helper
    $countries = countries();

    // Sort countries by name
    $countries = Arr::sort($countries, function($c) {
        return $c['name'];
    });

    // Map countries to select options with flags
    $options = Arr::mapWithKeys($countries, function($c) {
        $code = $c['iso_3166_1_alpha2'];
        $label = $c['name'];
        $flag_name = strtolower($code);

        // Get localized country name from translation files
        $label = __('lang::countries.' . $flag_name);

        // Generate flag image HTML
        $flag_src = app(AssetAction::class)->execute('lang::svg/flag/' . $flag_name . '.svg');
        $flag = '<img src="' . $flag_src . '" class="h-4 w-6 mr-2" inline-block />';

        $html = '<span class="flex items-center gap-2">' . $flag . $label . '</span>';
        return [$code => "{$html}"];
    });

    return $options;
}
```

## Available Country Data

### Basic Information

- `getName()` - Common name in English
- `getOfficialName()` - Official name in English
- `getNativeName()` - Native name
- `getDemonym()` - Name of residents (e.g., "Italian")
- `getCapital()` - Capital city

### ISO Codes

- `getIsoAlpha2()` - 2-letter ISO code (e.g., "IT")
- `getIsoAlpha3()` - 3-letter ISO code (e.g., "ITA")
- `getIsoNumeric()` - Numeric ISO code (e.g., "380")

### Geographic Data

- `getContinent()` - Continent name
- `getRegion()` - Geographic region
- `getSubregion()` - Geographic sub-region
- `getLatitude()` - Latitude coordinates
- `getLongitude()` - Longitude coordinates
- `getArea()` - Land area in km²
- `getBorders()` - Array of bordering countries
- `isLandlocked()` - Boolean landlocked status

### Languages and Currencies

- `getLanguages()` - Array of official languages
- `getCurrency()` - Primary currency object
- `getCurrencies()` - All currencies used

### Communication

- `getCallingCode()` - International calling code
- `getCallingCodes()` - All calling codes
- `getTld()` - Top-level domain (e.g., ".it")
- `getTlds()` - All top-level domains

### Visual Elements

- `getFlag()` - SVG flag data
- `getEmoji()` - Flag emoji (e.g., "🇮🇹")

### Translations

- `getTranslations()` - Names in multiple languages
- `getTranslation($language)` - Name in specific language

## Integration with Translation Files

The Lang module maintains synchronized translation files for country names and nationalities:

- `Modules/Lang/lang/it/countries.php` - Italian country names
- `Modules/Lang/lang/en/countries.php` - English country names
- `Modules/Lang/lang/de/countries.php` - German country names
- `Modules/Lang/lang/it/nationalities.php` - Italian nationalities
- `Modules/Lang/lang/en/nationalities.php` - English nationalities
- `Modules/Lang/lang/de/nationalities.php` - German nationalities

These files are kept in sync with the Rinvex Countries data to ensure all country codes have corresponding translations.

## Data Structure Example

Each country object contains comprehensive data:

```php
$italy = country('it');

// Returns structured data like:
[
    'name' => [
        'common' => 'Italy',
        'official' => 'Italian Republic',
        'native' => ['ita' => ['common' => 'Italia', 'official' => 'Repubblica Italiana']]
    ],
    'demonym' => 'Italian',
    'capital' => 'Rome',
    'iso_3166_1_alpha2' => 'IT',
    'iso_3166_1_alpha3' => 'ITA',
    'iso_3166_1_numeric' => '380',
    'currency' => ['EUR' => [...]],
    'tld' => ['.it'],
    'languages' => ['ita' => 'Italian'],
    'geo' => [
        'continent' => ['EU' => 'Europe'],
        'area' => 301336,
        'borders' => ['AUT', 'FRA', 'SMR', 'SVN', 'CHE', 'VAT'],
        // ... more geo data
    ],
    'dialling' => [
        'calling_code' => ['39'],
        // ... more dialling data
    ],
    'extra' => [
        'emoji' => '🇮🇹',
        // ... more extra data
    ]
]
```

## Performance Considerations

- When retrieving all countries with `countries()`, you get a short-listed result set for better performance
- When retrieving a single country with `country('code')`, you get the full country details
- Consider caching country data for frequently accessed information
- Use filtering with `CountryLoader::where()` for specific subsets

## Best Practices

1. **Use ISO codes consistently** - Always use lowercase 2-letter ISO codes for consistency
2. **Leverage translations** - Use the translation files instead of hardcoding country names
3. **Cache when appropriate** - Cache country data for better performance in high-traffic scenarios
4. **Validate input** - Always validate country codes before using them
5. **Handle missing data** - Some countries may have incomplete data for certain fields

## Error Handling

```php
try {
    $country = country('invalid');
} catch (\Exception $e) {
    // Handle invalid country code
    $country = null;
}

// Check if country exists
if ($country) {
    echo $country->getName();
} else {
    echo 'Country not found';
}
```

## Related Documentation

- [Translation File Management](raccolta-funzionalita-parte-e.md#translation-file-management-46c01bb943)
- [Filament Components](raccolta-interfaccia.md#filament-d8de7d19cd)
- [Localization System](raccolta-funzionalita-parte-b.md#laravel-localization-4945cbf47f)
- [Static Text Translation](raccolta-funzionalita-parte-d.md#static-text-translation-da1b028e4c)

## External Resources

- [Rinvex Countries GitHub Repository](https://github.com/rinvex/countries)
- [ISO 3166 Country Codes](https://en.wikipedia.org/wiki/ISO_3166-1)
- [Country Data Sources](https://github.com/rinvex/countries#data-sources)


<a id="rules-index-f0aca9f681"></a>

## Rules Index

Fonte `rules-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rules Index"
module: "Lang"
type: rule
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Rules Index

This module follows the global Laraxot coding standards.

- [Coding Standards](../../../../docs/laraxot-coding-standards.md)
- [Chaos Monkey Translation Fallbacks](raccolta-funzionalita.md#chaos-monkey-translation-fallbacks-0215337ba3)
- [Package Dependency Chaos Map](raccolta-funzionalita-parte-c.md#package-dependency-chaos-map-726eb1c339)


<a id="schema-f52e28bb16"></a>

## Module Schema

Fonte `schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
title: "Module Schema"
module: "Lang"
created: "2026-04-15T08:28:44Z"
status: draft
~~~

</details>

# Lang Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Lang
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Lang/`
- **Docs:** `laravel/Modules/Lang/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable: AI reads but never modifies or deletes
- ✅ Drop liberally: articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules
- ✅ AI-owned: synthesizes raw documents into structured knowledge
- ✅ Every page MUST have YAML frontmatter
- ✅ Link related pages via `related:` in frontmatter
- ✅ Update `index.md` and `log.md` after each operation

### YAML Frontmatter Standard

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison
sources:
  - ../raw/articles/filename.md
related:
  - concepts/related-concept.md
  - entities/related-entity.md
created: 2026-04-15T10:00:00Z
updated: 2026-04-15T14:30:00Z
confidence: high|medium|low
---
```

## Workflows

### Ingest Workflow

1. Human drops file in `raw/`
2. AI reads raw file
3. AI creates/updates wiki pages in `concepts/`, `entities/`, `sources/`
4. AI updates `index.md` with new entries
5. AI appends to `log.md` with timestamp
6. AI commits changes

### Query Workflow

1. AI reads `wiki/index.md` to find relevant pages
2. AI reads linked `wiki/concepts/` and `wiki/entities/` files
3. AI synthesizes answer with file citations
4. If high-value insight, AI suggests filing as `wiki/comparisons/new-page.md`

### Lint Workflow

1. AI scans all wiki pages for broken links
2. AI flags pages with no `related:` links (orphans)
3. AI detects contradictions across pages
4. AI suggests missing concepts based on uningested `raw/` files
5. AI updates `log.md` with lint results

---

**Maintained By:** All AI agents working on Lang
**Last Updated:** 2026-04-15T08:28:44Z


<a id="scopo-5d013d0bdc"></a>

## Lang: scopo, confini e come servirlo meglio

Fonte `scopo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang: scopo, confini e come servirlo meglio"
type: concept
module: Lang
status: active
created: 2026-09-02
updated: 2026-10-20
tags: [scopo, confini, servizio-trasversale, traduzioni, i18n, autolabel, locale-switcher, dipendenze]
qmd: "scopo lang traduzioni autolabel savetransaction locale switcher scrittura file lang confini dipendenze"
related:
  - ./00-index.md
  - ./README.md
  - ./advanced-language-switching.md
  - ./stories/phpstan-test-wave-lang.story.md
  - ./stories/phpstan-lang-zero.story.md
  - ./stories/12.1.retire-lang-http-switchers.story.md
~~~

</details>

# Lang: scopo, confini e come servirlo meglio

Ingresso docs: [00-INDEX.md](../../00-index.md) · panoramica: [README.md](../../README.md).
## Lo scopo, dedotto dal codice

Lang è il modulo più piccolo dei tre servizi trasversali: 62 file PHP, 4.545 righe in
`app/`: e ha l'effetto più esteso di tutti: governa **2.920 file `lang/*.php`**
distribuiti su tutti i moduli e i temi del repo
(`find Modules Themes -path '*/lang/*' -name '*.php' | wc -l`). Quarantasette righe di
codice per ogni file di traduzione che tiene in piedi.

Il meccanismo che gli dà quel potere sta in un solo metodo:
`LangServiceProvider::registerFilamentLabel()`. Al boot registra otto `configureUsing()`
sui tipi base di Filament: `Field`, `Select`, `Entry`, `Section`, `BaseFilter`,
`Column`, `Step`, `Action`: e per ognuno chiama `AutoLabelAction`, che deriva la chiave
di traduzione dal nome del componente e dal modulo chiamante
(`grep -oP '^\s+\K\w+(?=::configureUsing)' app/Providers/LangServiceProvider.php | sort -u`).
È per questo che nel resto
del progetto si scrive `TextInput::make('email')` senza `->label()`: la label arriva da
qui, sempre, per ogni componente di ogni form di ogni modulo.

Il secondo lato dello stesso meccanismo è ciò che rende Lang diverso da una libreria di
lettura: **quando la chiave manca, Lang la scrive**. `AutoLabelAction` chiama
`SaveTransAction`, che apre il file `lang/{locale}/{gruppo}.php` del modulo, ci inserisce
la chiave mancante e lo risalva. Un modulo di traduzione che scrive sui sorgenti
tracciati da git non è un dettaglio implementativo: è la caratteristica che definisce il
suo scopo e il suo rischio.

| Fatto | Dove si verifica | Cosa significa |
|---|---|---|
| 8 `configureUsing()` sui tipi base Filament | `app/Providers/LangServiceProvider.php:48-142` | l'autolabel non è opzionale: è attivo su ogni componente del progetto |
| `SaveTransAction` scrive `lang/*.php` | `app/Actions/SaveTransAction.php:70` | le traduzioni mancanti si materializzano da sole nei sorgenti |
| 3 migrazioni, 4 modelli, `TranslationFile` è `Sushi` | `app/Models/TranslationFile.php:47` | il DB non è la fonte di verità: i file `.php` lo sono |
| 14 Action su 14 usano `QueueableAction` | `grep -rl QueueableAction app/Actions` | nessun oggetto di dominio, solo verbi |

Da qui la formulazione in una riga:

> **Lang è la convenzione che rende inutile scrivere `->label()`: deriva la chiave di
> traduzione dal componente e dal modulo, la risolve dai file `lang/` e: quando manca -
> la scrive lui. La fonte di verità sono i file PHP versionati, non il database.**

### Secondo mestiere: cambiare lingua senza toccare il dominio

Il FO non deve conoscere i file `lang/`: deve solo **cambiare locale e URL**.
Contratto vivo: `Filament\Widgets\LanguageSwitcherWidget` (`$isDiscovered = false`),
lingue da `LaravelLocalization::getSupportedLocales()`, redirect 303 via
`getLocalizedURL()`. Dettaglio: [advanced-language-switching.md](raccolta-funzionalita.md#advanced-language-switching-f6478e9892).

`Http\Livewire\Switcher` / `Change` sono ritirati (story
[12.1](raccolta-storie-e-requisiti-parte-a.md#12-1-retire-lang-http-switchers-story-73ab6bc634), fleet **W0 ✓**):
un solo switcher evita duplicare stato HTTP/Livewire e rompere i test che assumono
l'assenza di quei file. Inventario fleet:
[Xot](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-inventory-89565a841d) ·
[fleet story](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-fleet-story-777239ec79).
Dettaglio modulo: [bmad/livewire-inventory.md](../../bmad/livewire-inventory.md).

I consumatori espliciti sono pochi perché il consumo vero è implicito, via
`configureUsing()`. Misurati il 2026-09-02 con
`grep -rl 'Modules\\Lang\\' Modules/<Modulo>` (esclusi `docs/`, `vendor/`,
`node_modules/`): Xot (8 file), Notify (4), Performance (4), IndennitaResponsabilita (2),
UI (1), Incentivi (1). Il simbolo più importato è `SaveTransAction` (10 occorrenze),
seguito da `TransCollectionAction` (2) e dalle classi base Filament `LangBase*` che
`Notify` usa per `MailTemplateResource`.

Le dipendenze uscenti sono minime e corrette: Xot in 42 file, e nient'altro tranne una
violazione (sotto).

## I confini, e dove oggi sono rotti

### La scrittura sui file `lang/` è protetta da una guardia in cui nessuno crede

`SaveTransAction::execute()` (righe 25-33) apre così:

```php
if (app()->runningUnitTests()) {
    $allow = filter_var(
        config('lang.persist_trans_in_tests', $_ENV['LANG_PERSIST_TRANS_IN_TESTS'] ?? false),
        FILTER_VALIDATE_BOOLEAN,
    );
    if (! $allow) {
        return;
    }
}
```

Il commento sopra dichiara il motivo: *"In Pest/PHPUnit AutoLabel (Filament
configureUsing) chiama SaveTrans su chiavi mancanti: senza guard i file
Modules/\*/lang/\*.php vengono corrotti a metà suite."*

La guardia ha due punti deboli, entrambi verificabili:

1. **La chiave di config non esiste.** `config/lang.php` dichiara `default_locale`,
   `cache`, `validation`, `auto_translate`, `filament`, `structure`, `debug`,
   `performance`, `security`, `business`, `laraxot`: **non** `persist_trans_in_tests`.
   La `config()` cade sempre sul default, quindi il comportamento dipende interamente da
   `$_ENV`, cioè da una variabile che i `TestCase` impostano a mano con `putenv()`.
2. **`runningUnitTests()` non è una proprietà del processo, è una lettura di
   `config('app.env')`.** Se la config è in cache con un `env` diverso da `testing`, la
   guardia non scatta e la scrittura procede: sotto Pest come in produzione.

La prova che il progetto non si fida di quella guardia è nel codice: **quattro moduli
diversi ridefiniscono a mano lo stesso stub no-op**, ognuno con il proprio nome, per
disinnescare `SaveTransAction` prima del boot dei test.

```bash
grep -rn 'extends SaveTransAction' Modules --include='*.php'
```

| File | Classe |
|---|---|
| `Modules/Lang/tests/TestCase.php:25` | `SaveTransActionNoOpStub` |
| `Modules/Performance/tests/TestCase.php:17` | `PerformanceSaveTransActionNoOpStub` |
| `Modules/Incentivi/tests/TestCase.php:21` | `IncentiviSaveTransActionNoOpStub` |
| `Modules/IndennitaResponsabilita/tests/TestCase.php:21` | `IrSaveTransActionNoOpStub` |

Quattro copie della stessa riga vuota. Una guardia che funziona non ha bisogno di essere
ricostruita da ogni modulo che la usa; quattro workaround identici sono una misura del
fatto che non funziona abbastanza.

I chiamanti in produzione sono 9, e nessuno di essi è dentro un test:
`Ptv\Filament\Resources\BaseSchedaResource:181`, `Xot\Filament\Traits\TransFuncTrait:121`,
`Xot\Filament\Traits\NavigationLabelTrait:61`, `Xot\Actions\Filament\AutoLabelAction:84`,
tre resource di `Performance`, `Lang\Filament\...\EditTranslationFile:120` e
`Lang\Actions\Filament\AutoLabelAction:77`.

### Una scrittura di traduzione svuota tutta la cache dell'applicazione

`WriteTranslationFileAction::clearTranslationCache()` chiama `app('cache')->flush()`.
Non invalida le chiavi di traduzione: **svuota l'intero store di cache**. Ogni salvataggio
di un file `lang/` azzera sessioni cachate, query cachate, permessi cachati e qualunque
altra cosa il progetto tenga in cache. Il metodo poi tenta anche il `flush()` mirato sul
`translation.loader`, che è la cosa giusta: ma arriva dopo, quando il danno è già fatto.

### Il TranslatorAdapter è morto in produzione e vivo solo nei test

`app/Adapters/TranslatorAdapter.php` estende il `Translator` di Laravel per intercettare
le chiavi mancanti. Esistono **due** modi per registrarlo:

- `LangServiceProvider::registerTranslator()` (riga 144), che però **non è chiamato**:
  in `boot()`, riga 43, la chiamata è commentata: `// $this->registerTranslator();`
- `Providers\Traits\TranslatorTrait::registerTranslator()`, una seconda implementazione
  dello stesso override, composta da nessun provider reale.

L'unica classe che compone `TranslatorTrait` è
`app/Providers/TranslatorTraitPhpstanProbe.php`, il cui docblock lo dichiara senza giri
di parole: *"Probe host so PHPStan analyses TranslatorTrait in app context."* È una
classe di produzione che esiste solo per far vedere del codice all'analizzatore statico.

Gli unici chiamanti di `registerTranslator()` sono in
`tests/Unit/LangHundredPercentCoverageTest.php` (righe 888 e 903). Lo stesso vale per
Il precedente `app/Services/TranslatorService.php` è assente; eventuali riferimenti in documenti o test
test. Il nome del file di test che li tiene in vita -
`LangHundredPercentCoverageTest`: dice cosa è successo: la ricerca del 100% di
copertura ha coperto codice morto invece di cancellarlo, e adesso quel codice ha dei
test, quindi sembra vivo.

### `AutoLabelAction` esiste due volte, e la copia in Xot non è usata da nessuno

| File | Righe | Chiamanti |
|---|---:|---|
| `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` | 159 | `LangServiceProvider` (8 `configureUsing()`) |
| `Modules/Xot/app/Actions/Filament/AutoLabelAction.php` | 118 | **nessuno**: solo un `@see` in `XotBaseWizardWidget:52` |

La copia in Xot è marcata `-WIP` nel docblock di testa, importa
`Modules\Lang\Actions\SaveTransAction` e non viene istanziata da nessuna parte. Oltre a
essere morta, crea una dipendenza `Xot -> Lang` che la piattaforma base non dovrebbe
avere.

### `Lang` conosce `Ptv` in tre righe di PHPDoc

```bash
grep -rn 'Modules\\Ptv\\' Modules/Lang/app
```

```
app/Models/LanguageLine.php:33: * @property-read \Modules\Ptv\Models\Profile|null $creator
app/Models/LanguageLine.php:34: * @property-read \Modules\Ptv\Models\Profile|null $deleter
app/Models/LanguageLine.php:35: * @property-read \Modules\Ptv\Models\Profile|null $updater
```

Un servizio trasversale che tipizza sul profilo di un modulo foglia rende il modulo
foglia non sostituibile. È lo stesso identico difetto già misurato in Sigma (271
occorrenze) e la correzione è la stessa: `Modules\Xot\Contracts\ProfileContract`. Qui
costa tre righe.

### `app/Services/` non esiste

La directory è assente. Non va ricreata: la logica applicativa resta nelle Action e negli adapter
con responsabilità esplicita.

### La documentazione è 32 volte il codice

| Misura | `app/` | `docs/` | Rapporto |
|---|---:|---:|---:|
| File | 62 `.php` | 704 `.md` | 11 : 1 |
| Righe | 4.545 | 145.101 | **32 : 1** |

**443 dei 704 file stanno piatti nella root di `docs/`**, e ci sono 20 gruppi di file
`.md` byte-identici. Meno grave di Notify in valore assoluto, identico come sintomo.

## Come servire meglio lo scopo

### 1. Spostare la guardia dal runtime alla registrazione

File: `app/Actions/SaveTransAction.php`, `config/lang.php`,
`Modules/{Lang,Performance,Incentivi,IndennitaResponsabilita}/tests/TestCase.php`.

Due passi, nell'ordine. Primo: dichiarare davvero `'persist_trans_in_tests' => false` in
`config/lang.php`, così la chiave letta esiste. Secondo: quello che chiude il problema -
smettere di chiedere a runtime "sono in un test?" e decidere **al binding**: il
`TestCase` base di Xot registra l'implementazione no-op nel container una volta sola, e
i quattro stub duplicati nei moduli spariscono. Una guardia che sta nel container non
può essere aggirata da una config in cache, perché non legge nessuna config.

```bash
cd laravel
grep -rn 'extends SaveTransAction' Modules --include='*.php' | wc -l   # 4 -> 1 (solo in Xot)
grep -n 'persist_trans_in_tests' Modules/Lang/config/lang.php          # deve trovare la chiave
```

### 2. Non svuotare la cache dell'applicazione per una traduzione

File: `app/Actions/WriteTranslationFileAction.php`, metodo `clearTranslationCache()`.
Togliere `app('cache')->flush()` e tenere solo il `flush()` sul `translation.loader`, già
presente due righe sotto. Se serve invalidare una cache applicativa, si usa un tag o un
prefisso (`config('lang.cache.prefix')` esiste già e vale `lang_translations`), non la
bomba.

```bash
cd laravel
grep -n "cache')->flush()" Modules/Lang/app/Actions/WriteTranslationFileAction.php  # obiettivo: 0
```

### 3. Decidere se il TranslatorAdapter serve, e agire di conseguenza

File: `app/Providers/LangServiceProvider.php:43`, `app/Providers/Traits/TranslatorTrait.php`,
`app/Providers/TranslatorTraitPhpstanProbe.php`, `app/Services/TranslatorService.php`,
`app/Adapters/TranslatorAdapter.php`.

Due esiti possibili, nessun terzo. Se l'intercettazione delle chiavi mancanti serve, si
decommenta la riga 43, si cancella `TranslatorTrait` (duplicato) e con esso il probe
PHPStan che esiste solo per ospitarlo. Se non serve, si cancellano `TranslatorAdapter`,
`TranslatorTrait`, il probe, `TranslatorService` e i test che li tengono in vita. Lo
stato attuale: codice morto con copertura al 100%: è l'unico esito da non conservare.

```bash
cd laravel
grep -rn 'TranslatorService\|TranslatorTraitPhpstanProbe' Modules/*/app | wc -l   # obiettivo: 0
find Modules/Lang/app/Services -type f ! -name '.gitkeep' | wc -l                 # obiettivo: 0
```

### 4. Un solo `AutoLabelAction`

File: `Modules/Xot/app/Actions/Filament/AutoLabelAction.php` (da cancellare),
`Modules/Xot/app/Filament/Widgets/XotBaseWizardWidget.php:52` (il `@see` da ripuntare
sulla versione di Lang).

L'autolabel è di Lang: è Lang che conosce i file `lang/`, le convenzioni di chiave e i
locale. Una copia in Xot fa dipendere la piattaforma base dal servizio di traduzione,
che è la direzione sbagliata.

```bash
cd laravel
find Modules -name 'AutoLabelAction.php' -not -path '*/docs/*' | wc -l   # 2 -> 1
grep -rl 'Modules\\Lang\\' Modules/Xot/app | wc -l                       # deve calare
```

### 5. Tipizzare `LanguageLine` sul contratto

File: `app/Models/LanguageLine.php`, righe 33-35. Sostituire
`\Modules\Ptv\Models\Profile` con `\Modules\Xot\Contracts\ProfileContract`.

```bash
cd laravel
grep -rl 'Modules\\Ptv\\' Modules/Lang/app | wc -l   # obiettivo: 0
./vendor/bin/phpstan analyse Modules/Lang            # deve restare a 0 errori
```

## Gate PHPStan (contratti i18n)

Lang e' piccolo in `app/` ma tocca migliaia di file `lang/*.php` e il boot Filament
(`LangServiceProvider`, `SaveTransAction`, lettura file, switcher). Il gate
`./vendor/bin/phpstan analyse Modules/Lang` (e il full-tree `Modules`) a **zero errori**
non e' un badge: e' la garanzia che i tipi di quel percorso: inclusi i bootstrap dei
test: coincidono con i chiamanti reali.

Nei test, gli helper condivisi stanno in `tests/Pest.php`; `makeLangServiceProvider`
ha SSoT su `TestCase::makeLangServiceProvider()`. Ridefinirli dentro un file test
namespaced fa sparire la function agli occhi di PHPStan (`function.notFound`) e
propaga `mixed` su action e provider. Evidenza e misure: [stories/phpstan-lang-zero.story.md](./stories/phpstan-lang-zero.story.md).

## Cosa NON è compito di Lang

- **Non** traduce. Non c'è nessun motore di traduzione automatica nel codice: la sezione
  `auto_translate` di `config/lang.php` ha `'enabled' => false`, `'api_key' => null` e
  nessun consumatore. Lang sincronizza chiavi fra locale (`SyncTranslationsAction`), non
  ne inventa il contenuto.
- **Non** è la fonte di verità delle traduzioni. Lo sono i file `lang/*.php` versionati.
  `TranslationFile` è un modello `Sushi`: legge i file, non li possiede: e
  `LanguageLine` è un complemento, non un sostituto.
- **Non** conosce i moduli foglia. Non deve sapere cos'è una scheda, una progressione o
  un profilo Ptv: il profilo si tipizza su `Xot\Contracts\ProfileContract`.
- **Non** decide *cosa* si chiama un campo. Decide *dove* cercare quel nome. Il testo
  italiano sta nei file `lang/` del modulo proprietario, ed è il modulo proprietario a
  risponderne.
- **Non** ha una tabella `mylog`: non è un modulo di dominio, non ha un flusso da
  tracciare.

## Verifica

```bash
cd laravel

# scopo: la superficie governata
find Modules Themes -path '*/lang/*' -name '*.php' | wc -l               # 2920
find Modules/Lang/app -name '*.php' | wc -l                              # 62
grep -oP '^\s+\K\w+(?=::configureUsing)' \
  Modules/Lang/app/Providers/LangServiceProvider.php | sort -u          # 8 tipi Filament

# confini: la guardia sulla scrittura dei lang/*.php
grep -rn 'extends SaveTransAction' Modules --include='*.php' | wc -l     # 4 stub duplicati -> 1
grep -n 'persist_trans_in_tests' Modules/Lang/config/lang.php            # oggi: nessun risultato

# confini: cache flush globale
grep -n "cache')->flush()" Modules/Lang/app/Actions/WriteTranslationFileAction.php

# confini: codice morto tenuto in vita dai test
grep -n 'registerTranslator' Modules/Lang/app/Providers/LangServiceProvider.php   # riga 43 commentata
grep -rn 'TranslatorService' Modules/*/app | wc -l                       # obiettivo: 0
find Modules/Lang/app/Services -type f ! -name '.gitkeep' | wc -l        # obiettivo: 0

# confini: duplicazione e direzione delle dipendenze
find Modules -name 'AutoLabelAction.php' -not -path '*/docs/*' | wc -l   # 2 -> 1
grep -rl 'Modules\\Ptv\\' Modules/Lang/app | wc -l                       # 1 -> 0

# proporzione documentazione/codice
find Modules/Lang/app  -name '*.php' -print0 | xargs -0 cat | wc -l      # 4545
find Modules/Lang/docs -name '*.md'  -print0 | xargs -0 cat | wc -l      # 145101

./vendor/bin/phpstan analyse Modules/Lang                                # deve restare a 0 errori
```

## Collegamenti

- [README.md](../../../README.md): badge e stato misurato del modulo
- [no-services-rule](../../../../bashscripts/ai/wiki/rules/no-services-rule.md): perché `app/Services` non deve esistere
- [sigma-ptv-dependency-direction](../../../../docs/wiki/rules/sigma-ptv-dependency-direction.md): la direzione delle dipendenze e il `ProfileContract`
- [data-sacred-no-destructive-db](../../../../docs/wiki/memories/data-sacred-no-destructive-db.md): i file `lang/` tracciati sono dati, non artefatti
- [Sigma/docs/scopo.md](../../Sigma/docs/scopo.md): il modello di questo documento
- [00-INDEX.md](../../00-index.md): ingresso operativo docs
- [README.md](../../README.md): badge e stato misurato del modulo
- [purpose.md](raccolta-funzionalita-parte-d.md#purpose-8379d77865): versione breve (stesso scopo)
- [advanced-language-switching.md](raccolta-funzionalita.md#advanced-language-switching-f6478e9892): locale switcher FO
- [stories/phpstan-test-wave-lang.story.md](./stories/phpstan-test-wave-lang.story.md): ondata qualità test (scopo prima dell'errore)
- [stories/phpstan-lang-zero.story.md](./stories/phpstan-lang-zero.story.md): chiusura gate Lang (203 → 0) e harness test
- [no-services-rule](../../../../bashscripts/ai/wiki/rules/no-services-rule.md): perché `app/Services` non deve esistere
- [sigma-ptv-dependency-direction](../../../../docs/wiki/rules/sigma-ptv-dependency-direction.md): la direzione delle dipendenze e il `ProfileContract`
- [data-sacred-no-destructive-db](../../../../docs/wiki/memories/data-sacred-no-destructive-db.md): i file `lang/` tracciati sono dati, non artefatti
- [Cms: page resolution](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#page-resolution-pipeline-553d1953e7): URL localizzati nei blocchi CMS


<a id="second-brain-b687e71ed3"></a>

## second brain: puntatore modulo

Fonte `second-brain.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: second brain: puntatore modulo
type: reference
qmd: second brain modulo wiki locale laravel
updated: 2026-05-21
status: draft
~~~

</details>

# Second brain (modulo)

Stub **puntatore**: disciplina e link esterni curati stanno nella wiki di progetto.

| Strato | Dove in questo package |
|--------|-------------------------|
| Input / note grezze | questa cartella `docs/` (escluso `docs/wiki/`) |
| Wiki compilata | `docs/wiki/` del modulo |
| Regole globali | wiki root del monorepo |

## Link operativi (relativi al repo)

- Modello: [../../../../docs/wiki/concepts/second-brain-operating-model.md](../../../../docs/wiki/concepts/second-brain-operating-model.md)
- Guida wiki modulo: [../../../../docs/wiki/how-to/module-wiki-documentation.md](../../../../docs/wiki/how-to/module-wiki-documentation.md)
- Benchmark lettura esterna (Karpathy, Obsidian, PARA, …): [../../../../docs/wiki/sources/second-brain-external-benchmarks.md](../../../../docs/wiki/sources/second-brain-external-benchmarks.md)
- **Filament (stack attuale): v5**: non v4. Policy: [../../../../docs/wiki/memories/filament-version-policy.md](../../../../docs/wiki/memories/filament-version-policy.md) · Xot: [../../Xot/docs/filament-5-laraxot-rules.md](../../Xot/docs/filament-5-laraxot-rules.md)
- **PHPStan modulo:** 0 errori (2026-05-21): [phpstan-fixes.md](phpstan-fixes.md)


<a id="static-text-translation-da1b028e4c"></a>

## Traduzione di Testi Statici in Laravel

Fonte `static-text-translation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzione di Testi Statici in Laravel"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `lang/it/auth.php`:
La traduzione corrispondente sarebbe in `lang/it/auth.php`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it/auth.php`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it/auth.php`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it/auth.php`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it/auth.php`:
La traduzione corrispondente sarebbe in `lang/it/auth.php`:
La traduzione corrispondente sarebbe in `lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...
    ],
    // ...
];
```

**Nota sulla Cartella `lang`**:
In Laravel 10 e versioni successive, la cartella `lang` non è inclusa di default. Per aggiungerla, eseguire:
```bash
php artisan lang:publish
```

**Vantaggi dei File PHP**:
- Chiavi nidificate a più livelli.
- Separazione delle traduzioni per funzionalità (es. `auth.php`, `validation.php`).
- Possibilità di avere chiavi identiche in file diversi con traduzioni diverse.
- Supporto per commenti nel codice.

**Svantaggi dei File PHP**:
- Necessità di definire tutte le stringhe immediatamente per evitare di mostrare chiavi non tradotte agli utenti.
- Difficoltà per traduttori non tecnici a causa della struttura dei file.
- Rischio di creare confusione con molti file e cartelle.

### File JSON

I file JSON contengono un elenco unico di traduzioni per ogni lingua, con chiavi leggibili dall'uomo.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('Nome')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `lang/it.json`:
La traduzione corrispondente sarebbe in `lang/it.json`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it.json`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it.json`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it.json`:
La traduzione corrispondente sarebbe in `/var/www/html/<nome progetto>/laravel/lang/it.json`:
La traduzione corrispondente sarebbe in `lang/it.json`:
La traduzione corrispondente sarebbe in `lang/it.json`:
```json
{
    "Nome": "Il Tuo Nome"
}
```

**Vantaggi dei File JSON**:
- Possibilità di scrivere frasi complete come chiavi, che vengono mostrate se non tradotte.
- Facilità di consegna a traduttori non tecnici.
- Coerenza delle traduzioni per chiavi identiche in diverse viste.

**Svantaggi dei File JSON**:
- Impossibilità di avere chiavi nidificate, tutto è in un unico file.
- Mancanza di contesto per traduzioni ambigue.
- File di traduzione molto grandi in progetti complessi.
- Impossibilità di aggiungere commenti nei file JSON.

## Problemi nel Mescolare File PHP e JSON

Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `/var/www/html/<nome progetto>/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `/var/www/html/<nome progetto>/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `/var/www/html/<nome progetto>/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `/var/www/html/<nome progetto>/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `/var/www/html/<nome progetto>/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `/var/www/html/<nome progetto>/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `/var/www/html/<nome progetto>/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `/var/www/html/<nome progetto>/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.
Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.

## `trans()` vs `__()`: Quale Usare?

- `__()` è una funzione helper che chiama internamente `trans()`.
- `__()` restituisce `null` se non viene passato alcun valore, mentre `trans()` restituisce l'istanza del traduttore, permettendo di concatenare metodi come `trans()->getLocale()`.
- **Raccomandazione**: Usare `__()` per stringhe di traduzione e `trans()` per operazioni più complesse come ottenere la lingua corrente.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Considerando la struttura del progetto `<nome progetto>` e le regole di localizzazione esistenti, propongo di adottare principalmente l'approccio con file PHP per le seguenti ragioni:
1. **Organizzazione**: I file PHP permettono di separare le traduzioni per modulo (es. `auth.php`, `patient.php`), coerente con la struttura modulare del progetto.
2. **Contesto**: Le chiavi nidificate offrono maggiore chiarezza e contesto, utili in un'applicazione complessa come `<nome progetto>`.
3. **Commenti**: La possibilità di commentare i file PHP è vantaggiosa per documentare traduzioni complesse o ambigue.

Tuttavia, per testi più lunghi o frasi complete che non richiedono contesto specifico, potremmo utilizzare file JSON per semplificare il lavoro dei traduttori non tecnici.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare il sistema di traduzione nel progetto `<nome progetto>`:

1. **Creazione della Cartella `lang` (se non presente)**:
   - Eseguire il comando:
     ```bash
     php artisan lang:publish
     ```
   - Questo creerà la cartella `lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).

2. **Struttura dei File di Traduzione PHP**:
   - Creare file di traduzione per ogni modulo in `lang/it/` e `lang/en/`.
   - Esempio per il modulo di autenticazione in `lang/it/auth.php`:
   - Questo creerà la cartella `/var/www/html/<nome progetto>/laravel/lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).

2. **Struttura dei File di Traduzione PHP**:
   - Creare file di traduzione per ogni modulo in `/var/www/html/<nome progetto>/laravel/lang/it/` e `/var/www/html/<nome progetto>/laravel/lang/en/`.
   - Esempio per il modulo di autenticazione in `/var/www/html/<nome progetto>/laravel/lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             'confirm_password' => 'Conferma Password',
             'already_registered' => 'Già registrato?',
             'register' => 'Registrati',
         ],
         'login' => [
             'email' => 'Email',
             'password' => 'Password',
             'remember_me' => 'Ricordami',
             'forgot_password' => 'Password dimenticata?',
             'login' => 'Accedi',
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
         'password_incorrect' => 'La password fornita non è corretta.',
         'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
     ];
     ```
   - Creare file simili per altri moduli come `patient.php`, `dental.php`, ecc.

3. **File JSON per Testi Lunghi**:
   - Creare file JSON per testi lunghi o frasi complete in `lang/it.json` e `lang/en.json`.
   - Esempio per `lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `lang/it.json` e `lang/en.json`.
   - Esempio per `lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `/var/www/html/<nome progetto>/laravel/lang/it.json` e `/var/www/html/<nome progetto>/laravel/lang/en.json`.
   - Esempio per `/var/www/html/<nome progetto>/laravel/lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `/var/www/html/<nome progetto>/laravel/lang/it.json` e `/var/www/html/<nome progetto>/laravel/lang/en.json`.
   - Esempio per `/var/www/html/<nome progetto>/laravel/lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `/var/www/html/<nome progetto>/laravel/lang/it.json` e `/var/www/html/<nome progetto>/laravel/lang/en.json`.
   - Esempio per `/var/www/html/<nome progetto>/laravel/lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `/var/www/html/<nome progetto>/laravel/lang/it.json` e `/var/www/html/<nome progetto>/laravel/lang/en.json`.
   - Esempio per `/var/www/html/<nome progetto>/laravel/lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `lang/it.json` e `lang/en.json`.
   - Esempio per `lang/it.json`:
   - Creare file JSON per testi lunghi o frasi complete in `lang/it.json` e `lang/en.json`.
   - Esempio per `lang/it.json`:
     ```json
     {
         "Benvenuto nel sistema di gestione sanitaria": "Benvenuto nel sistema di gestione sanitaria",
         "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password.": "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password."
     }
     ```

4. **Modifica dei File Blade per Utilizzare le Traduzioni**:
   - Modificare i file Blade per utilizzare la funzione `__()` con chiavi appropriate.
   - Esempio per `resources/views/auth/login.blade.php`:
   - Esempio per `resources/views/auth/login.blade.php`:
   - Esempio per `/var/www/html/<nome progetto>/laravel/resources/views/auth/login.blade.php`:
   - Esempio per `/var/www/html/<nome progetto>/laravel/resources/views/auth/login.blade.php`:
   - Esempio per `/var/www/html/<nome progetto>/laravel/resources/views/auth/login.blade.php`:
   - Esempio per `/var/www/html/<nome progetto>/laravel/resources/views/auth/login.blade.php`:
   - Esempio per `resources/views/auth/login.blade.php`:
   - Esempio per `resources/views/auth/login.blade.php`:
     ```php
     <!-- Email -->
     <div>
         <x-input-label for="email" :value="__('auth.login.email')" />
         <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
         <x-input-error :messages="$errors->get('email')" class="mt-2" />
     </div>

     <!-- Password -->
     <div class="mt-4">
         <x-input-label for="password" :value="__('auth.login.password')" />
         <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
         <x-input-error :messages="$errors->get('password')" class="mt-2" />
     </div>

     <!-- Ricordami -->
     <div class="block mt-4">
         <label for="remember_me" class="flex items-center">
             <x-checkbox id="remember_me" name="remember" />
             <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('auth.login.remember_me') }}</span>
         </label>
     </div>

     <div class="flex items-center justify-end mt-4">
         @if (Route::has('password.request'))
             <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-indigo-600" href="{{ route('password.request') }}">
                 {{ __('auth.login.forgot_password') }}
             </a>
         @endif

         <x-primary-button class="ms-4">
             {{ __('auth.login.login') }}
         </x-primary-button>
     </div>
     ```
   - Applicare modifiche simili a tutti i file Blade rilevanti nel progetto.

5. **Integrazione con `mcamara/laravel-localization`**:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `Modules/Lang/project_docs/laravel-localization-complete.md`.
   - Modificare il file `routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `Modules/Lang/project_docs/laravel-localization-complete.md`.
   - Modificare il file `routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `/var/www/html/<nome progetto>/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `/var/www/html/<nome progetto>/laravel/routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `/var/www/html/<nome progetto>/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `/var/www/html/<nome progetto>/laravel/routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `/var/www/html/<nome progetto>/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `/var/www/html/<nome progetto>/laravel/routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `/var/www/html/<nome progetto>/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `/var/www/html/<nome progetto>/laravel/routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `Modules/Lang/project_docs/laravel-localization-complete.md`.
   - Modificare il file `routes/web.php` per aggiungere il prefisso della lingua:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `Modules/Lang/project_docs/laravel-localization-complete.md`.
   - Modificare il file `routes/web.php` per aggiungere il prefisso della lingua:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
     });
     ```

6. **Creazione di un Selettore di Lingua**:
   - Modificare il file `resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
   - Modificare il file `/var/www/html/<nome progetto>/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
   - Modificare il file `/var/www/html/<nome progetto>/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
   - Modificare il file `/var/www/html/<nome progetto>/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
     ```php
     @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
         <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                     :active="$localeCode === app()->getLocale()"
                     href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
             {{ ucfirst($properties['native']) }}
         </x-nav-link>
     @endforeach
     ```

## Gestione Plurale/Singolare nelle Traduzioni

### Uso di `trans_choice()` e `@choice`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### Sintassi delle Regole Plurali
- `{0}`: caso zero
- `{1}`: caso singolare
- `[2,*]`: da 2 in poi
- Usa `:count` per il numero

### Plurale in JSON
- Supportato ma meno leggibile:
  ```json
  {
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
  }
  ```
- In Blade:
  ```blade
  {{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
  ```
- **Raccomandazione**: Preferire i file PHP per le stringhe plurali.

### Modifiche Proposte
- Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
- Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- Evitare l'uso del JSON per le stringhe plurali.

## Processo Dev → Traduttore: Istruzioni e Modifiche Proposte

1. **Preparazione**: Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
2. **Istruzioni per i Traduttori**:
   - Nei file PHP: traduci solo il testo a destra di `=>`, non cambiare chiavi o struttura.
   - Nei file JSON: traduci solo il valore, non la chiave.
   - Non aggiungere, rimuovere o spostare chiavi.
   - Se serve un apostrofo (`'`), anteporre `\`.
3. **Reintegrazione**: Sostituisci i file tradotti nella lingua target e verifica la sintassi.
4. **Modifiche Proposte**:
   - Nei Blade, sostituire tutte le stringhe hardcoded con chiavi strutturate.
   - Nei file PHP, uniformare la struttura e aggiungere commenti per i traduttori.
   - Versionare i file di traduzione separatamente.

## Conclusione

Implementare un sistema di traduzione per testi statici nel progetto `<nome progetto>` migliorerà l'accessibilità e l'esperienza utente per utenti di diverse lingue. L'approccio con file PHP è raccomandato per la maggior parte delle traduzioni a causa della sua flessibilità e organizzazione, mentre i file JSON possono essere utilizzati per testi più lunghi o frasi complete. Le modifiche proposte ai file Blade, ai file di traduzione e alle route garantiranno che il sistema di localizzazione sia robusto e conforme alle regole del progetto, come l'uso del prefisso della lingua negli URL.

## Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)
# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...
    ],
    // ...
];
```

**Nota sulla Cartella `lang`**:
In Laravel 10 e versioni successive, la cartella `lang` non è inclusa di default. Per aggiungerla, eseguire:
```bash
php artisan lang:publish
```

**Vantaggi dei File PHP**:
- Chiavi nidificate a più livelli.
- Separazione delle traduzioni per funzionalità (es. `auth.php`, `validation.php`).
- Possibilità di avere chiavi identiche in file diversi con traduzioni diverse.
- Supporto per commenti nel codice.

**Svantaggi dei File PHP**:
- Necessità di definire tutte le stringhe immediatamente per evitare di mostrare chiavi non tradotte agli utenti.
- Difficoltà per traduttori non tecnici a causa della struttura dei file.
- Rischio di creare confusione con molti file e cartelle.

### File JSON

I file JSON contengono un elenco unico di traduzioni per ogni lingua, con chiavi leggibili dall'uomo.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('Nome')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `lang/it.json`:
```json
{
    "Nome": "Il Tuo Nome"
}
```

**Vantaggi dei File JSON**:
- Possibilità di scrivere frasi complete come chiavi, che vengono mostrate se non tradotte.
- Facilità di consegna a traduttori non tecnici.
- Coerenza delle traduzioni per chiavi identiche in diverse viste.

**Svantaggi dei File JSON**:
- Impossibilità di avere chiavi nidificate, tutto è in un unico file.
- Mancanza di contesto per traduzioni ambigue.
- File di traduzione molto grandi in progetti complessi.
- Impossibilità di aggiungere commenti nei file JSON.

## Problemi nel Mescolare File PHP e JSON

Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.

## `trans()` vs `__()`: Quale Usare?

- `__()` è una funzione helper che chiama internamente `trans()`.
- `__()` restituisce `null` se non viene passato alcun valore, mentre `trans()` restituisce l'istanza del traduttore, permettendo di concatenare metodi come `trans()->getLocale()`.
- **Raccomandazione**: Usare `__()` per stringhe di traduzione e `trans()` per operazioni più complesse come ottenere la lingua corrente.

## Analisi e Ragionamento per il Progetto `<nome progetto>`

Considerando la struttura del progetto `<nome progetto>` e le regole di localizzazione esistenti, propongo di adottare principalmente l'approccio con file PHP per le seguenti ragioni:
1. **Organizzazione**: I file PHP permettono di separare le traduzioni per modulo (es. `auth.php`, `patient.php`), coerente con la struttura modulare del progetto.
2. **Contesto**: Le chiavi nidificate offrono maggiore chiarezza e contesto, utili in un'applicazione complessa come `<nome progetto>`.
3. **Commenti**: La possibilità di commentare i file PHP è vantaggiosa per documentare traduzioni complesse o ambigue.

Tuttavia, per testi più lunghi o frasi complete che non richiedono contesto specifico, potremmo utilizzare file JSON per semplificare il lavoro dei traduttori non tecnici.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare il sistema di traduzione nel progetto `<nome progetto>`:

1. **Creazione della Cartella `lang` (se non presente)**:
   - Eseguire il comando:
     ```bash
     php artisan lang:publish
     ```
   - Questo creerà la cartella `lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).

2. **Struttura dei File di Traduzione PHP**:
   - Creare file di traduzione per ogni modulo in `lang/it/` e `lang/en/`.
   - Esempio per il modulo di autenticazione in `lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             'confirm_password' => 'Conferma Password',
             'already_registered' => 'Già registrato?',
             'register' => 'Registrati',
         ],
         'login' => [
             'email' => 'Email',
             'password' => 'Password',
             'remember_me' => 'Ricordami',
             'forgot_password' => 'Password dimenticata?',
             'login' => 'Accedi',
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
         'password_incorrect' => 'La password fornita non è corretta.',
         'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
     ];
     ```
   - Creare file simili per altri moduli come `patient.php`, `dental.php`, ecc.

3. **File JSON per Testi Lunghi**:
   - Creare file JSON per testi lunghi o frasi complete in `lang/it.json` e `lang/en.json`.
   - Esempio per `lang/it.json`:
     ```json
     {
         "Benvenuto nel sistema di gestione sanitaria": "Benvenuto nel sistema di gestione sanitaria",
         "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password.": "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password."
     }
     ```

4. **Modifica dei File Blade per Utilizzare le Traduzioni**:
   - Modificare i file Blade per utilizzare la funzione `__()` con chiavi appropriate.
   - Esempio per `resources/views/auth/login.blade.php`:
     ```php
     <!-- Email -->
     <div>
         <x-input-label for="email" :value="__('auth.login.email')" />
         <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
         <x-input-error :messages="$errors->get('email')" class="mt-2" />
     </div>

     <!-- Password -->
     <div class="mt-4">
         <x-input-label for="password" :value="__('auth.login.password')" />
         <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
         <x-input-error :messages="$errors->get('password')" class="mt-2" />
     </div>

     <!-- Ricordami -->
     <div class="block mt-4">
         <label for="remember_me" class="flex items-center">
             <x-checkbox id="remember_me" name="remember" />
             <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('auth.login.remember_me') }}</span>
         </label>
     </div>

     <div class="flex items-center justify-end mt-4">
         @if (Route::has('password.request'))
             <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-indigo-600" href="{{ route('password.request') }}">
                 {{ __('auth.login.forgot_password') }}
             </a>
         @endif

         <x-primary-button class="ms-4">
             {{ __('auth.login.login') }}
         </x-primary-button>
     </div>
     ```
   - Applicare modifiche simili a tutti i file Blade rilevanti nel progetto.

5. **Integrazione con `mcamara/laravel-localization`**:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `routes/web.php` per aggiungere il prefisso della lingua:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
     });
     ```

6. **Creazione di un Selettore di Lingua**:
   - Modificare il file `resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
     ```php
     @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
         <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                     :active="$localeCode === app()->getLocale()"
                     href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
             {{ ucfirst($properties['native']) }}
         </x-nav-link>
     @endforeach
     ```

## Gestione Plurale/Singolare nelle Traduzioni

### Uso di `trans_choice()` e `@choice`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### Sintassi delle Regole Plurali
- `{0}`: caso zero
- `{1}`: caso singolare
- `[2,*]`: da 2 in poi
- Usa `:count` per il numero

### Plurale in JSON
- Supportato ma meno leggibile:
  ```json
  {
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
  }
  ```
- In Blade:
  ```blade
  {{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
  ```
- **Raccomandazione**: Preferire i file PHP per le stringhe plurali.

### Modifiche Proposte
- Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
- Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- Evitare l'uso del JSON per le stringhe plurali.

## Processo Dev → Traduttore: Istruzioni e Modifiche Proposte

1. **Preparazione**: Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
2. **Istruzioni per i Traduttori**:
   - Nei file PHP: traduci solo il testo a destra di `=>`, non cambiare chiavi o struttura.
   - Nei file JSON: traduci solo il valore, non la chiave.
   - Non aggiungere, rimuovere o spostare chiavi.
   - Se serve un apostrofo (`'`), anteporre `\`.
3. **Reintegrazione**: Sostituisci i file tradotti nella lingua target e verifica la sintassi.
4. **Modifiche Proposte**:
   - Nei Blade, sostituire tutte le stringhe hardcoded con chiavi strutturate.
   - Nei file PHP, uniformare la struttura e aggiungere commenti per i traduttori.
   - Versionare i file di traduzione separatamente.

## Conclusione

Implementare un sistema di traduzione per testi statici nel progetto `<nome progetto>` migliorerà l'accessibilità e l'esperienza utente per utenti di diverse lingue. L'approccio con file PHP è raccomandato per la maggior parte delle traduzioni a causa della sua flessibilità e organizzazione, mentre i file JSON possono essere utilizzati per testi più lunghi o frasi complete. Le modifiche proposte ai file Blade, ai file di traduzione e alle route garantiranno che il sistema di localizzazione sia robusto e conforme alle regole del progetto, come l'uso del prefisso della lingua negli URL.

## Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)
- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)


<a id="static-text-translation-7185290027"></a>

## Traduzione di Testi Statici in Laravel

Fonte `static_text_translation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzione di Testi Statici in Laravel"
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

# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `saluteora`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `/var/www/html/saluteora/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `/var/www/html/saluteora/laravel/lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...
    ],
    // ...
];
```

**Nota sulla Cartella `lang`**:
In Laravel 10 e versioni successive, la cartella `lang` non è inclusa di default. Per aggiungerla, eseguire:
```bash
php artisan lang:publish
```

**Vantaggi dei File PHP**:
- Chiavi nidificate a più livelli.
- Separazione delle traduzioni per funzionalità (es. `auth.php`, `validation.php`).
- Possibilità di avere chiavi identiche in file diversi con traduzioni diverse.
- Supporto per commenti nel codice.

**Svantaggi dei File PHP**:
- Necessità di definire tutte le stringhe immediatamente per evitare di mostrare chiavi non tradotte agli utenti.
- Difficoltà per traduttori non tecnici a causa della struttura dei file.
- Rischio di creare confusione con molti file e cartelle.

### File JSON

I file JSON contengono un elenco unico di traduzioni per ogni lingua, con chiavi leggibili dall'uomo.

**Esempio**:
In un file Blade come `/var/www/html/saluteora/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('Nome')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `/var/www/html/saluteora/laravel/lang/it.json`:
```json
{
    "Nome": "Il Tuo Nome"
}
```

**Vantaggi dei File JSON**:
- Possibilità di scrivere frasi complete come chiavi, che vengono mostrate se non tradotte.
- Facilità di consegna a traduttori non tecnici.
- Coerenza delle traduzioni per chiavi identiche in diverse viste.

**Svantaggi dei File JSON**:
- Impossibilità di avere chiavi nidificate, tutto è in un unico file.
- Mancanza di contesto per traduzioni ambigue.
- File di traduzione molto grandi in progetti complessi.
- Impossibilità di aggiungere commenti nei file JSON.

## Problemi nel Mescolare File PHP e JSON

Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `/var/www/html/saluteora/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `/var/www/html/saluteora/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.

## `trans()` vs `__()`: Quale Usare?

- `__()` è una funzione helper che chiama internamente `trans()`.
- `__()` restituisce `null` se non viene passato alcun valore, mentre `trans()` restituisce l'istanza del traduttore, permettendo di concatenare metodi come `trans()->getLocale()`.
- **Raccomandazione**: Usare `__()` per stringhe di traduzione e `trans()` per operazioni più complesse come ottenere la lingua corrente.

## Analisi e Ragionamento per il Progetto `saluteora`

Considerando la struttura del progetto `saluteora` e le regole di localizzazione esistenti, propongo di adottare principalmente l'approccio con file PHP per le seguenti ragioni:
1. **Organizzazione**: I file PHP permettono di separare le traduzioni per modulo (es. `auth.php`, `patient.php`), coerente con la struttura modulare del progetto.
2. **Contesto**: Le chiavi nidificate offrono maggiore chiarezza e contesto, utili in un'applicazione complessa come `saluteora`.
3. **Commenti**: La possibilità di commentare i file PHP è vantaggiosa per documentare traduzioni complesse o ambigue.

Tuttavia, per testi più lunghi o frasi complete che non richiedono contesto specifico, potremmo utilizzare file JSON per semplificare il lavoro dei traduttori non tecnici.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare il sistema di traduzione nel progetto `saluteora`:

1. **Creazione della Cartella `lang` (se non presente)**:
   - Eseguire il comando:
     ```bash
     php artisan lang:publish
     ```
   - Questo creerà la cartella `/var/www/html/saluteora/laravel/lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).

2. **Struttura dei File di Traduzione PHP**:
   - Creare file di traduzione per ogni modulo in `/var/www/html/saluteora/laravel/lang/it/` e `/var/www/html/saluteora/laravel/lang/en/`.
   - Esempio per il modulo di autenticazione in `/var/www/html/saluteora/laravel/lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             'confirm_password' => 'Conferma Password',
             'already_registered' => 'Già registrato?',
             'register' => 'Registrati',
         ],
         'login' => [
             'email' => 'Email',
             'password' => 'Password',
             'remember_me' => 'Ricordami',
             'forgot_password' => 'Password dimenticata?',
             'login' => 'Accedi',
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
         'password_incorrect' => 'La password fornita non è corretta.',
         'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
     ];
     ```
   - Creare file simili per altri moduli come `patient.php`, `dental.php`, ecc.

3. **File JSON per Testi Lunghi**:
   - Creare file JSON per testi lunghi o frasi complete in `/var/www/html/saluteora/laravel/lang/it.json` e `/var/www/html/saluteora/laravel/lang/en.json`.
   - Esempio per `/var/www/html/saluteora/laravel/lang/it.json`:
     ```json
     {
         "Benvenuto nel sistema di gestione sanitaria": "Benvenuto nel sistema di gestione sanitaria",
         "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password.": "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password."
     }
     ```

4. **Modifica dei File Blade per Utilizzare le Traduzioni**:
   - Modificare i file Blade per utilizzare la funzione `__()` con chiavi appropriate.
   - Esempio per `/var/www/html/saluteora/laravel/resources/views/auth/login.blade.php`:
     ```php
     <!-- Email -->
     <div>
         <x-input-label for="email" :value="__('auth.login.email')" />
         <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
         <x-input-error :messages="$errors->get('email')" class="mt-2" />
     </div>

     <!-- Password -->
     <div class="mt-4">
         <x-input-label for="password" :value="__('auth.login.password')" />
         <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
         <x-input-error :messages="$errors->get('password')" class="mt-2" />
     </div>

     <!-- Ricordami -->
     <div class="block mt-4">
         <label for="remember_me" class="flex items-center">
             <x-checkbox id="remember_me" name="remember" />
             <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('auth.login.remember_me') }}</span>
         </label>
     </div>

     <div class="flex items-center justify-end mt-4">
         @if (Route::has('password.request'))
             <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-indigo-600" href="{{ route('password.request') }}">
                 {{ __('auth.login.forgot_password') }}
             </a>
         @endif

         <x-primary-button class="ms-4">
             {{ __('auth.login.login') }}
         </x-primary-button>
     </div>
     ```
   - Applicare modifiche simili a tutti i file Blade rilevanti nel progetto.

5. **Integrazione con `mcamara/laravel-localization`**:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `/var/www/html/saluteora/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `/var/www/html/saluteora/laravel/routes/web.php` per aggiungere il prefisso della lingua:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
     });
     ```

6. **Creazione di un Selettore di Lingua**:
   - Modificare il file `/var/www/html/saluteora/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
     ```php
     @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
         <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                     :active="$localeCode === app()->getLocale()"
                     href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
             {{ ucfirst($properties['native']) }}
         </x-nav-link>
     @endforeach
     ```

## Gestione Plurale/Singolare nelle Traduzioni

### Uso di `trans_choice()` e `@choice`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### Sintassi delle Regole Plurali
- `{0}`: caso zero
- `{1}`: caso singolare
- `[2,*]`: da 2 in poi
- Usa `:count` per il numero

### Plurale in JSON
- Supportato ma meno leggibile:
  ```json
  {
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
  }
  ```
- In Blade:
  ```blade
  {{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
  ```
- **Raccomandazione**: Preferire i file PHP per le stringhe plurali.

### Modifiche Proposte
- Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
- Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- Evitare l'uso del JSON per le stringhe plurali.

## Processo Dev → Traduttore: Istruzioni e Modifiche Proposte

1. **Preparazione**: Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
2. **Istruzioni per i Traduttori**:
   - Nei file PHP: traduci solo il testo a destra di `=>`, non cambiare chiavi o struttura.
   - Nei file JSON: traduci solo il valore, non la chiave.
   - Non aggiungere, rimuovere o spostare chiavi.
   - Se serve un apostrofo (`'`), anteporre `\`.
3. **Reintegrazione**: Sostituisci i file tradotti nella lingua target e verifica la sintassi.
4. **Modifiche Proposte**:
   - Nei Blade, sostituire tutte le stringhe hardcoded con chiavi strutturate.
   - Nei file PHP, uniformare la struttura e aggiungere commenti per i traduttori.
   - Versionare i file di traduzione separatamente.

## Conclusione

Implementare un sistema di traduzione per testi statici nel progetto `saluteora` migliorerà l'accessibilità e l'esperienza utente per utenti di diverse lingue. L'approccio con file PHP è raccomandato per la maggior parte delle traduzioni a causa della sua flessibilità e organizzazione, mentre i file JSON possono essere utilizzati per testi più lunghi o frasi complete. Le modifiche proposte ai file Blade, ai file di traduzione e alle route garantiranno che il sistema di localizzazione sia robusto e conforme alle regole del progetto, come l'uso del prefisso della lingua negli URL.

## Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)


<a id="strategy-1c10ef2578"></a>

## Product Strategy: Lang Module

Fonte `strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Product Strategy: Lang Module"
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

# Product Strategy: Lang Module

## 🌍 Market Context
Public Administration tools must be accessible and localized to the highest standard.

## 💎 Unique Value Proposition
"Lang" doesn't just store translations; it provides the intelligent infrastructure to discover them across the entire modular filesystem.

## 🏛️ Strategic Pillars
1. **Agnostic Localization:** Language logic is completely separated from domain logic.
2. **Developer Experience:** Zero-config translation discovery.
3. **Strict Consistency:** Enforced English/Italian parity.

## 🗺️ Strategic Roadmap (1-2 Years)
Integration with external Translation Management Systems (TMS) like Crowdin or Lokalise.


<a id="structure-762facfb81"></a>

## Modulo Lang

Fonte `structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Modulo Lang"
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

# Modulo Lang

Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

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
.git/objects/06
.git/objects/08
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
.git/objects/20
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
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3b
.git/objects/3c
.git/objects/3d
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
.git/objects/53
.git/objects/56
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
.git/objects/64
.git/objects/65
.git/objects/67
.git/objects/68
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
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
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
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
.git/objects/ab
.git/objects/ac
.git/objects/ad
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
.git/objects/c1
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
.git/objects/e8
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
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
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
Database_old
Database_old/Migrations
Lang_old
Lang_old/.github
Lang_old/.github/ISSUE_TEMPLATE
Lang_old/.github/workflows
Lang_old/.vscode
Lang_old/View
Lang_old/View/Components
Lang_old/_docs
Lang_old/app
Lang_old/app/Actions
Lang_old/app/Actions/Filament
Lang_old/app/Casts
Lang_old/app/Console
Lang_old/app/Console/Commands
Lang_old/app/Datas
Lang_old/app/Filament
Lang_old/app/Filament/Forms
Lang_old/app/Filament/Forms/Components
Lang_old/app/Filament/Pages
Lang_old/app/Http
Lang_old/app/Http/Controllers
Lang_old/app/Http/Livewire
Lang_old/app/Http/Livewire/Lang
Lang_old/app/Http/Middleware
Lang_old/app/Http/Requests
Lang_old/app/Models
Lang_old/app/Models/Contracts
Lang_old/app/Models/Traits
Lang_old/app/Models/Traits/Extras
Lang_old/app/Models/Traits/Mutators
Lang_old/app/Models/Traits/Relationships
Lang_old/app/Models/Traits/Scopes
Lang_old/app/Providers
Lang_old/app/Providers/Filament
Lang_old/app/Providers/Traits
Lang_old/app/Services
Lang_old/app/View
Lang_old/app/View/Components
Lang_old/app/View/Composers
Lang_old/bashscripts
Lang_old/config
Lang_old/database
Lang_old/database/factories
Lang_old/database/migrations
Lang_old/database/seeders
Lang_old/docs
Lang_old/project_docs/.github
Lang_old/project_docs/.github/workflows
Lang_old/project_docs/performance
Lang_old/lang
Lang_old/lang/it
Lang_old/lang/lang
Lang_old/lang/lang/it
Lang_old/resources
Lang_old/resources/assets
Lang_old/resources/assets/js
Lang_old/resources/assets/sass
Lang_old/resources/css
Lang_old/resources/img
Lang_old/resources/js
Lang_old/resources/lang
Lang_old/resources/lang/it
Lang_old/resources/svg
Lang_old/resources/svg/flag
Lang_old/resources/views
Lang_old/resources/views/admin
Lang_old/resources/views/admin/dashboard
Lang_old/resources/views/components
Lang_old/resources/views/filament
Lang_old/resources/views/filament/pages
Lang_old/resources/views/layouts
Lang_old/resources/views/livewire
Lang_old/resources/views/livewire/lang
Lang_old/resources_old
Lang_old/routes
Lang_old/tests
Lang_old/tests/Feature
Lang_old/tests/Unit
View
View/Components
_docs
app
app/Actions
app/Actions/Filament
app/Casts
app/Console
app/Console/Commands
app/Datas
app/Filament
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Livewire/Lang
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Contracts
app/Models/Traits
app/Models/Traits/Extras
app/Models/Traits/Mutators
app/Models/Traits/Relationships
app/Models/Traits/Scopes
app/Providers
app/Providers/Filament
app/Providers/Traits
app/Services
app/View
app/View/Components
app/View/Composers
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/.github
docs/.github/workflows
docs/conflicts
docs/packages
docs/performance
docs/phpstan
lang
lang/it
lang/lang
lang/lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/img
resources/js
resources/lang
resources/lang/it
resources/svg
resources/svg/flag
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/layouts
resources/views/livewire
resources/views/livewire/lang
resources_old
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Lang\\": "app/",
            "Modules\\Lang\\Database\\Factories\\": "database/factories/",
            "Modules\\Lang\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "scripts": {
        "post-autoload-dump": [],
        "post-update-cmd": [],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "phpstan/extension-installer": true,
            "pestphp/pest-plugin": true
        }
    },
    "extra": {
        "laravel": {
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Traits\Updater;
-       4 Modules\Xot\Actions\Factory\GetFactoryAction;
-       4 Modules\Xot\Actions\Array\SaveArrayAction;
-       2 Modules\Xot\Services\BladeService;
-       2 Modules\Xot\Providers\XotBaseServiceProvider;
-       2 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       2 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       2 Modules\Xot\Actions\GetViewAction;
-       2 Modules\Xot\Actions\GetTransKeyAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/project_docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/project_docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/project_docs/structure.md)
* [structure.md](../../../Gdpr/project_docs/structure.md)
* [structure.md](../../../Notify/project_docs/structure.md)
* [structure.md](../../../Xot/project_docs/structure.md)
* [structure.md](../../../Xot/project_docs/base/structure.md)
* [structure.md](../../../Xot/project_docs/config/structure.md)
* [structure.md](../../../User/project_docs/structure.md)
* [structure.md](../../../UI/project_docs/structure.md)
* [structure.md](../../../Lang/project_docs/structure.md)
* [structure.md](../../../Job/project_docs/structure.md)
* [structure.md](../../../Media/project_docs/structure.md)
* [structure.md](../../../Tenant/project_docs/structure.md)
* [structure.md](../../../Activity/project_docs/structure.md)
* [structure.md](../../../Cms/project_docs/structure.md)
* [structure.md](../../../Cms/project_docs/themes/structure.md)
* [structure.md](../../../Cms/project_docs/components/structure.md)

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](raccolta-conoscenza.md#philosophy-7b0270b522)
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](raccolta-conoscenza.md#philosophy-7b0270b522)
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](raccolta-conoscenza.md#philosophy-7b0270b522)


<a id="struttura-traduzioni-be63010634"></a>

## Struttura corretta per i file di traduzione nel modulo Lang

Fonte `struttura-traduzioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Struttura corretta per i file di traduzione nel modulo Lang"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Struttura corretta per i file di traduzione nel modulo Lang

## Percorsi standard per i file di traduzione

I file di traduzione nel modulo Lang devono seguire una struttura precisa dei percorsi per evitare duplicazioni e conflitti:

```
/Modules/Lang/lang/{locale}/{file}.php
```

### Percorsi corretti
- ✅ `/Modules/Lang/lang/it/lang_service.php`
- ✅ `/Modules/Lang/lang/en/lang_service.php`

### Percorsi errati da evitare
- ❌ `/Modules/Lang/lang/lang/it/lang_service.php` (doppia cartella `lang`)
- ❌ `/Modules/Lang/resources/lang/it/lang_service.php` (percorso obsoleto)

## Anti-pattern comuni da evitare

1. **Duplicazione di file di traduzione**
   ```
   /Modules/Lang/lang/it/lang_service.php
   /Modules/Lang/lang/lang/it/lang_service.php  # Duplicato con percorso errato
   ```
   Questo causa conflitti durante il caricamento delle traduzioni e può portare a errori di sintassi difficili da tracciare.

2. **Incongruenze di struttura tra file di traduzione**
   ```php
   // File 1: Sintassi breve
   return [
       'key' => 'value',
   ];

   // File 2: Sintassi vecchia
   return array(
       'key' => 'value',
   );
   ```
   Utilizzare sempre la stessa sintassi in tutti i file di traduzione per garantire coerenza.

3. **Cartelle di traduzione duplicate**
   ```
   /Modules/Lang/lang/it/
   /Modules/Lang/resources/lang/it/  # Evitare questa duplicazione
   ```
   Mantenere una sola posizione per le traduzioni di ciascuna lingua.

## Regole di manutenzione

1. **Correggere percorsi duplicati**
   - Identificare file duplicati attraverso script di scansione
   - Rimuovere le copie superflue mantenendo solo quelle nel percorso standard
   - Documentare ogni rimozione per tracciabilità

2. **Unificare file di traduzione frammentati**
   - Se esistono più file parziali per lo stesso contesto, unificarli
   - Seguire la struttura gerarchica standard (navigation, fields, actions, ecc.)

3. **Ripulire la cache dopo modifiche**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

## Verifiche periodiche

1. Eseguire controlli sintattici regolari:
   ```bash
   find Modules/Lang/lang -name "*.php" -exec php -l {} \;
   ```

2. Verificare l'assenza di percorsi duplicati:
   ```bash
   find Modules/Lang -path "*/lang/lang/*" -type f
   ```

## Collegamenti alla documentazione correlata

- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)
# Struttura corretta per i file di traduzione nel modulo Lang

## Percorsi standard per i file di traduzione

I file di traduzione nel modulo Lang devono seguire una struttura precisa dei percorsi per evitare duplicazioni e conflitti:

```
/Modules/Lang/lang/{locale}/{file}.php
```

### Percorsi corretti
- ✅ `/Modules/Lang/lang/it/lang_service.php`
- ✅ `/Modules/Lang/lang/en/lang_service.php`

### Percorsi errati da evitare
- ❌ `/Modules/Lang/lang/lang/it/lang_service.php` (doppia cartella `lang`)
- ❌ `/Modules/Lang/resources/lang/it/lang_service.php` (percorso obsoleto)

## Anti-pattern comuni da evitare

1. **Duplicazione di file di traduzione**
   ```
   /Modules/Lang/lang/it/lang_service.php
   /Modules/Lang/lang/lang/it/lang_service.php  # Duplicato con percorso errato
   ```
   Questo causa conflitti durante il caricamento delle traduzioni e può portare a errori di sintassi difficili da tracciare.

2. **Incongruenze di struttura tra file di traduzione**
   ```php
   // File 1: Sintassi breve
   return [
       'key' => 'value',
   ];

   // File 2: Sintassi vecchia
   return array(
       'key' => 'value',
   );
   ```
   Utilizzare sempre la stessa sintassi in tutti i file di traduzione per garantire coerenza.

3. **Cartelle di traduzione duplicate**
   ```
   /Modules/Lang/lang/it/
   /Modules/Lang/resources/lang/it/  # Evitare questa duplicazione
   ```
   Mantenere una sola posizione per le traduzioni di ciascuna lingua.

## Regole di manutenzione

1. **Correggere percorsi duplicati**
   - Identificare file duplicati attraverso script di scansione
   - Rimuovere le copie superflue mantenendo solo quelle nel percorso standard
   - Documentare ogni rimozione per tracciabilità

2. **Unificare file di traduzione frammentati**
   - Se esistono più file parziali per lo stesso contesto, unificarli
   - Seguire la struttura gerarchica standard (navigation, fields, actions, ecc.)

3. **Ripulire la cache dopo modifiche**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

## Verifiche periodiche

1. Eseguire controlli sintattici regolari:
   ```bash
   find Modules/Lang/lang -name "*.php" -exec php -l {} \;
   ```

2. Verificare l'assenza di percorsi duplicati:
   ```bash
   find Modules/Lang -path "*/lang/lang/*" -type f
   ```

## Collegamenti alla documentazione correlata

- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)

*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*


<a id="struttura-translations-bf25475110"></a>

## Struttura corretta per i file di traduzione nel modulo Lang

Fonte `struttura-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Struttura corretta per i file di traduzione nel modulo Lang"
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

# Struttura corretta per i file di traduzione nel modulo Lang

## Percorsi standard per i file di traduzione

I file di traduzione nel modulo Lang devono seguire una struttura precisa dei percorsi per evitare duplicazioni e conflitti:

```
/Modules/Lang/lang/{locale}/{file}.php
```

### Percorsi corretti
- ✅ `/Modules/Lang/lang/it/lang_service.php`
- ✅ `/Modules/Lang/lang/en/lang_service.php`

### Percorsi errati da evitare
- ❌ `/Modules/Lang/lang/lang/it/lang_service.php` (doppia cartella `lang`)
- ❌ `/Modules/Lang/resources/lang/it/lang_service.php` (percorso obsoleto)

## Anti-pattern comuni da evitare

1. **Duplicazione di file di traduzione**
   ```
   /Modules/Lang/lang/it/lang_service.php
   /Modules/Lang/lang/lang/it/lang_service.php  # Duplicato con percorso errato
   ```
   Questo causa conflitti durante il caricamento delle traduzioni e può portare a errori di sintassi difficili da tracciare.

2. **Incongruenze di struttura tra file di traduzione**
   ```php
   // File 1: Sintassi breve
   return [
       'key' => 'value',
   ];

   // File 2: Sintassi vecchia
   return array(
       'key' => 'value',
   );
   ```
   Utilizzare sempre la stessa sintassi in tutti i file di traduzione per garantire coerenza.

3. **Cartelle di traduzione duplicate**
   ```
   /Modules/Lang/lang/it/
   /Modules/Lang/resources/lang/it/  # Evitare questa duplicazione
   ```
   Mantenere una sola posizione per le traduzioni di ciascuna lingua.

## Regole di manutenzione

1. **Correggere percorsi duplicati**
   - Identificare file duplicati attraverso script di scansione
   - Rimuovere le copie superflue mantenendo solo quelle nel percorso standard
   - Documentare ogni rimozione per tracciabilità

2. **Unificare file di traduzione frammentati**
   - Se esistono più file parziali per lo stesso contesto, unificarli
   - Seguire la struttura gerarchica standard (navigation, fields, actions, ecc.)

3. **Ripulire la cache dopo modifiche**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

## Verifiche periodiche

1. Eseguire controlli sintattici regolari:
   ```bash
   find Modules/Lang/lang -name "*.php" -exec php -l {} \;
   ```

2. Verificare l'assenza di percorsi duplicati:
   ```bash
   find Modules/Lang -path "*/lang/lang/*" -type f
   ```

## Collegamenti alla documentazione correlata

- [Regole generali per i file di traduzione](/laravel/modules/xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/modules/lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)

- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)

- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)

*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*
*Ultimo aggiornamento: 3 Giugno 2025*


<a id="struttura-traduzioni-f944f066e3"></a>

## Struttura corretta per i file di traduzione nel modulo Lang

Fonte `struttura_traduzioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Struttura corretta per i file di traduzione nel modulo Lang"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Struttura corretta per i file di traduzione nel modulo Lang

## Percorsi standard per i file di traduzione

I file di traduzione nel modulo Lang devono seguire una struttura precisa dei percorsi per evitare duplicazioni e conflitti:

```
/Modules/Lang/lang/{locale}/{file}.php
```

### Percorsi corretti
- ✅ `/Modules/Lang/lang/it/lang_service.php`
- ✅ `/Modules/Lang/lang/en/lang_service.php`

### Percorsi errati da evitare
- ❌ `/Modules/Lang/lang/lang/it/lang_service.php` (doppia cartella `lang`)
- ❌ `/Modules/Lang/resources/lang/it/lang_service.php` (percorso obsoleto)

## Anti-pattern comuni da evitare

1. **Duplicazione di file di traduzione**
   ```
   /Modules/Lang/lang/it/lang_service.php
   /Modules/Lang/lang/lang/it/lang_service.php  # Duplicato con percorso errato
   ```
   Questo causa conflitti durante il caricamento delle traduzioni e può portare a errori di sintassi difficili da tracciare.

2. **Incongruenze di struttura tra file di traduzione**
   ```php
   // File 1: Sintassi breve
   return [
       'key' => 'value',
   ];

   // File 2: Sintassi vecchia
   return array(
       'key' => 'value',
   );
   ```
   Utilizzare sempre la stessa sintassi in tutti i file di traduzione per garantire coerenza.

3. **Cartelle di traduzione duplicate**
   ```
   /Modules/Lang/lang/it/
   /Modules/Lang/resources/lang/it/  # Evitare questa duplicazione
   ```
   Mantenere una sola posizione per le traduzioni di ciascuna lingua.

## Regole di manutenzione

1. **Correggere percorsi duplicati**
   - Identificare file duplicati attraverso script di scansione
   - Rimuovere le copie superflue mantenendo solo quelle nel percorso standard
   - Documentare ogni rimozione per tracciabilità

2. **Unificare file di traduzione frammentati**
   - Se esistono più file parziali per lo stesso contesto, unificarli
   - Seguire la struttura gerarchica standard (navigation, fields, actions, ecc.)

3. **Ripulire la cache dopo modifiche**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

## Verifiche periodiche

1. Eseguire controlli sintattici regolari:
   ```bash
   find Modules/Lang/lang -name "*.php" -exec php -l {} \;
   ```

2. Verificare l'assenza di percorsi duplicati:
   ```bash
   find Modules/Lang -path "*/lang/lang/*" -type f
   ```

## Collegamenti alla documentazione correlata

- [Regole generali per i file di traduzione](/laravel/Modules/Xot/docs/translation_rules.md)
- [Errori comuni nei file di traduzione](/laravel/Modules/Lang/docs/errori_comuni_traduzione.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)

*Ultimo aggiornamento: 3 Giugno 2025*


<a id="sustainability-and-funding-df458da2ac"></a>

## Sostenibilità e inbound marketing: Lang

Fonte `sustainability-and-funding.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità e inbound marketing: Lang"
type: bmad-pointer
status: decision-input
updated: 2026-10-15
tags: [docs, lang]
qmd: "riferimento bmad lang"
~~~

</details>

# Riferimento BMAD

Modulo Lang: ogni copy di sostenibilità, blog o evento dovrà essere localizzato e comprensibile.

Mappa modelli: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md). Dominio: [Fixcity sustainability](../../Fixcity/docs/sustainability-and-funding.md).

Il dossier canonico, con ricerca, alternative, rischi, requisiti e gate di readiness, è in [bmad-output/footer-sponsorship](../../../../bmad-output/footer-sponsorship/README.md). La valutazione inbound marketing è in [inbound-marketing.md](../../../../bmad-output/footer-sponsorship/inbound-marketing.md).

Questa pagina evita duplicazioni: descrive il solo confine del componente e non autorizza modifiche al runtime, al JSON del footer, a Filament o ai flussi di pagamento.

## Regola di mantenimento

Quando cambiano modello economico, contenuti, policy partner, privacy o accessibilità, aggiornare prima il dossier BMAD e la memoria Second Brain, poi questo puntatore. Finché il gate non è `GO`, il lavoro resta documentale.

## Dossier sostenibilità (SSoT)

- [project-sustainability](../../../../bmad-output/project-sustainability/README.md)
- Ponte: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)


<a id="syntaxs-corrections-144afc964e"></a>

## Correzioni Errori Sintassi File Traduzione - Gennaio 2025

Fonte `syntaxs-corrections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: fixes-syntaxs.md
~~~

</details>

# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)


<a id="task-consolidare-documentazione-1646e9da81"></a>

## Task: Consolidare Documentazione - Lang

Fonte `task-consolidare-documentazione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Task: Consolidare Documentazione - Lang"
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

# Task: Consolidare Documentazione - Lang

**Modulo**: Lang
**Priorita'**: Bassa
**Completamento**: 20%

---

## Criteri di Completamento

- [ ] Rimossi duplicati da 273 docs
- [ ] Naming conventions rispettate
- [ ] README.md aggiornato


<a id="tech-spec-f13ef1e743"></a>

## Technical Specification - Lang Module

Fonte `tech-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "tech spec"
issues: []
discussions: []
title: "Technical Specification - Lang Module"
type: technical_spec
tags: [tech spec, lang, implementation]
created: 2026-08-04
updated: 2026-08-04
status: draft
~~~

</details>

# Technical Specification - Lang Module

## Overview
Detailed technical implementation for the Lang module, covering models, actions, Filament resources, and integration touchpoints.

## Models

### Core Models
### `BaseModelLang`$
### `LanguageLine`$
### `Translation`$

Each model extends `XotBaseModel` and follows Laraxot conventions:
- UUID primary key
- Timestamps (created_at, updated_at)
- Soft deletes where applicable
- Cast attributes for JSON fields

## Actions

### Core Actions
### `SyncTranslationsAction`$
### `ValidateTranslationsAction`$

Each action follows the Laraxot action pattern:
- Invokable class in `app/Actions/`
- Type-hinted dependencies
- Returns result object or collection
- Uses database transactions for write operations

## Filament Resources

### LangResource
- **Schema**: Form with relevant fields (name, description, status)
- **Table**: Columns for key attributes, filters by status/type
- **Relation Managers**: As needed per module

## API Endpoints
| Method | URI | Description | Auth |
|--------|-----|-------------|------|
| GET | `/api/lang` | List records | Sanctum |
| POST | `/api/lang` | Create record | Sanctum |
| GET | `/api/lang/{id}` | Show record | Sanctum |
| PUT | `/api/lang/{id}` | Update record | Sanctum |
| DELETE | `/api/lang/{id}` | Delete record | Sanctum |

## Testing Strategy (Laraxot Standard)
- **Framework**: Pest PHP v4
- **Isolation**: DatabaseTransactions
- **Database**: MySQL `_test` suffixed
- **Coverage Target**: 90%+
- **Test Files**:
  - `tests/Feature/Http/Controllers/langControllerTest.php`
  - `tests/Unit/Actions/CalculateLangActionTest.php`
  - `tests/Unit/Models/LangModelTest.php`

## Quality Gates
1. PHPStan Level 10: 0 errors
2. Pint: PSR-12 compliant
3. Pest: 90%+ coverage
4. PHPMD: 0 violations


<a id="tech-spec-6be6537cc5"></a>

## Technical Specification - Lang Module

Fonte `tech_spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "tech spec"
issues: []
discussions: []
title: "Technical Specification - Lang Module"
type: technical_spec
tags: [tech spec, lang, implementation]
created: 2026-08-04
updated: 2026-08-04
status: superseded
superseded_by: tech-spec.md
~~~

</details>

# Technical Specification - Lang Module

## Overview
Detailed technical implementation for the Lang module, covering models, actions, Filament resources, and integration touchpoints.

## Models

### Core Models
### `BaseModelLang`$
### `LanguageLine`$
### `Translation`$

Each model extends `XotBaseModel` and follows Laraxot conventions:
- UUID primary key
- Timestamps (created_at, updated_at)
- Soft deletes where applicable
- Cast attributes for JSON fields

## Actions

### Core Actions
### `SyncTranslationsAction`$
### `ValidateTranslationsAction`$

Each action follows the Laraxot action pattern:
- Invokable class in `app/Actions/`
- Type-hinted dependencies
- Returns result object or collection
- Uses database transactions for write operations

## Filament Resources

### LangResource
- **Schema**: Form with relevant fields (name, description, status)
- **Table**: Columns for key attributes, filters by status/type
- **Relation Managers**: As needed per module

## API Endpoints
| Method | URI | Description | Auth |
|--------|-----|-------------|------|
| GET | `/api/lang` | List records | Sanctum |
| POST | `/api/lang` | Create record | Sanctum |
| GET | `/api/lang/{id}` | Show record | Sanctum |
| PUT | `/api/lang/{id}` | Update record | Sanctum |
| DELETE | `/api/lang/{id}` | Delete record | Sanctum |

## Testing Strategy (Laraxot Standard)
- **Framework**: Pest PHP v4
- **Isolation**: DatabaseTransactions
- **Database**: MySQL `_test` suffixed
- **Coverage Target**: 90%+
- **Test Files**:
  - `tests/Feature/Http/Controllers/langControllerTest.php`
  - `tests/Unit/Actions/CalculateLangActionTest.php`
  - `tests/Unit/Models/LangModelTest.php`

## Quality Gates
1. PHPStan Level 10: 0 errors
2. Pint: PSR-12 compliant
3. Pest: 90%+ coverage
4. PHPMD: 0 violations


<a id="translation-template-43182f5768"></a>

## Template Traduzione

Fonte `templates/translation-template.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Template Traduzione"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Template Traduzione

## Metadati
```yaml
---
title: "Titolo della Pagina"
module: "Nome Modulo"
category: "Categoria"
language: "it|en"
version: "1.0.0"
last_updated: "YYYY-MM-DD"
---
```

## Struttura
1. **Introduzione**
   - Descrizione generale
   - Scopo del documento
   - Prerequisiti

2. **Contenuto Principale**
   - Sezioni organizzate
   - Esempi di codice
   - Note importanti

3. **Riferimenti**
   - Link correlati
   - Documentazione ufficiale
   - Risorse esterne

## Best Practices
- Usare un linguaggio chiaro e conciso
- Mantenere la coerenza terminologica
- Includere esempi pratici
- Aggiornare regolarmente

## Note per i Traduttori
- Tradurre il significato, non le parole
- Mantenere la formattazione Markdown
- Verificare i link e i riferimenti
- Controllare la coerenza con altre traduzioni


<a id="traduzioni-navigation-43af44ea45"></a>

## Traduzioni con '.navigation' - Audit Completo 2025

Fonte `traduzioni-navigation-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzioni con '.navigation' - Audit Completo 2025"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: traduzioni-navigation.md
~~~

</details>

# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*
# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*


<a id="traduzioni-navigation-2025-7a540a310b"></a>

## Traduzioni con '.navigation' - Audit Completo 2025

Fonte `traduzioni-navigation-2025.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Traduzioni con '.navigation' - Audit Completo 2025"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-20
module: Lang
tags: [docs, lang]
qmd: "traduzioni con '.navigation' - audit completo 2025 lang"
~~~

</details>

# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli
- ✅ **Aggiornamento 2025-11-19**: rimossi gli ultimi riferimenti letterali a `.navigation` nei moduli `Performance`, `Pdnd`, `Ptv`, `IndennitaCondizioniLavoro`, `Rating` e `Setting` con label e gruppi localizzati

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

## Aggiornamento 19 Novembre 2025

- `performance::organizzativa_cat_coeff.navigation.label` → `Coefficienti categoria`
- `pdnd::servizio_accertamento_generalita.navigation.*` → valori localizzati e icone heroicon
- `pdnd::curl_proxy*` e `pdnd::consultazione_anagrafica` → gruppo comune **PDND**
- `ptv::stabi_dirigente.navigation.*` e `ptv::criteri_option.navigation.*` → etichette comprensibili per i referenti HR
- `indennitacondizionilavoro::condizioni_lavoro_adm.navigation.label` → `Condizioni di lavoro`
- `rating::rating_morph.navigation.icon` → icona `heroicon-o-star`
- `setting::database_connection.navigation.label` → `Connessioni database`

*Ultimo aggiornamento: 19 Novembre 2025*


<a id="traduzioni-navigation-8d14808a8f"></a>

## Traduzioni con '.navigation' - Audit Completo 2025

Fonte `traduzioni-navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzioni con '.navigation' - Audit Completo 2025"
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

# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*
# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*


<a id="traduzioni-f874990db6"></a>

## Traduzioni nel Progetto

Fonte `traduzioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzioni nel Progetto"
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

# Traduzioni nel Progetto

## Regole Fondamentali

### Regola #1: MAI utilizzare ->label() o metodi simili

❌ **NON FARE MAI**:
```php
TextInput::make('nome')
    ->label('Nome Utente')
    ->placeholder('Inserisci il nome')
    ->helperText('Il nome completo dell\'utente');
```

✅ **FARE SEMPRE**:
```php
TextInput::make('nome')  // Le traduzioni vengono gestite automaticamente dal LangServiceProvider
```

**Motivazione**:
Il metodo `->label()` e simili non devono mai essere utilizzati direttamente nei componenti Filament. Le etichette vengono gestite automaticamente dal `LangServiceProvider` che intercetta la creazione dei componenti e applica le traduzioni dai file di lingua.

## Struttura delle Traduzioni

### File di Traduzione
```php
// resources/lang/it/module-name.php
return [
    'fields' => [
        'nome' => [
            'label' => 'Nome Utente',
            'placeholder' => 'Inserisci il nome',
            'helper_text' => 'Il nome completo dell\'utente',
            'tooltip' => 'Inserisci il nome come appare sul documento',
            'validation' => [
                'required' => 'Il nome è obbligatorio',
                'min' => 'Il nome deve contenere almeno :min caratteri',
            ],
        ],
    ],
    'sections' => [
        'personal_info' => [
            'title' => 'Informazioni Personali',
            'description' => 'Inserisci i tuoi dati personali',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Salva',
            'tooltip' => 'Salva le modifiche',
            'confirmation' => 'Sei sicuro di voler salvare?',
        ],
    ],
];
```

## Gestione Automatica delle Traduzioni

Il `LangServiceProvider` gestisce automaticamente:
- Label dei campi
- Placeholder
- Helper text
- Tooltip
- Messaggi di validazione
- Titoli delle sezioni
- Descrizioni
- Messaggi di conferma

## Best Practices

1. **Organizzazione**
   - Un file di traduzione per modulo
   - Struttura gerarchica chiara
   - Separazione per tipo (fields, sections, actions)
   - Mantenere coerenza tra le lingue

2. **Naming**
   - Usare snake_case per le chiavi
   - Nomi descrittivi e significativi
   - Mantenere coerenza in tutto il progetto
   - Evitare abbreviazioni

3. **Validazione**
   - Includere tutti i messaggi di validazione
   - Usare i placeholder per i valori dinamici
   - Messaggi chiari e concisi
   - Feedback utile all'utente

4. **Manutenzione**
   - Aggiornare regolarmente le traduzioni
   - Verificare la completezza
   - Mantenere la documentazione aggiornata
   - Seguire le convenzioni stabilite

## Checklist di Verifica

Prima di committare:
1. [ ] Verificare di non aver usato ->label() o metodi simili
2. [ ] Controllare che tutte le stringhe siano nei file di traduzione
3. [ ] Verificare la coerenza delle traduzioni tra le lingue
4. [ ] Testare la visualizzazione in tutte le lingue supportate

## Note Importanti

1. **Sicurezza**
   - Non includere dati sensibili nelle traduzioni
   - Sanitizzare i valori dinamici
   - Evitare XSS attraverso le traduzioni

2. **Performance**
   - Caricare solo le traduzioni necessarie
   - Utilizzare il caching delle traduzioni
   - Ottimizzare la struttura dei file

3. **Internazionalizzazione**
   - Supportare tutte le lingue necessarie
   - Gestire correttamente i plurali
   - Considerare le differenze culturali
   - Mantenere la stessa struttura per tutte le lingue

## Documentazione Correlata

- [Filament Translations](/.cursor/rules/filament-translations.rule)
- [Laravel Localization](https://laravel.com/docs/10.x/localization)
- [Best Practices](/.cursor/rules/translations.rule)


<a id="traduzioni-navigation-407ee8a26b"></a>

## Traduzioni con '.navigation' - Audit Completo 2025

Fonte `traduzioni_navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Traduzioni con '.navigation' - Audit Completo 2025"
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

# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto README.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](../errori_comuni_traduzione.md)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*
