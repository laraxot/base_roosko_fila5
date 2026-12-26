---
title: "Topic localizing-dates"
type: digest
status: active
qmd: "digest ceiling 100 localizing-dates"
---

# Topic localizing-dates

Sintesi automatica di 3 documenti (chiave `localizing-dates`).

## Localizzazione di Date e Valute

_Fonte: `localizing-dates-and-currencies.md`_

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

## Divergenza: `localizing_dates_and_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-and-currencies.divergenza.md`_

# Divergenza: `localizing_dates_and_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_and_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_and_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_and_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Divergenza: `localizing_dates_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-currencies.divergenza.md`_

# Divergenza: `localizing_dates_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).
