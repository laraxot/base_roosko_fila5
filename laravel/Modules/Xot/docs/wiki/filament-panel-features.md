---
title: "Funzioni dei pannelli come impostazioni del progetto"
type: reference
module: Xot
created: 2026-12-26
updated: 2026-12-26
qmd: "XotBasePanelProvider FilamentFeaturesData xra filament notifiche database campanella polling unsaved changes alerts spa url exceptions ricerca globale scorciatoia mod+k marchio telefono"
related:
  - ../../app/Providers/Filament/XotBasePanelProvider.php
  - ../../app/Datas/FilamentFeaturesData.php
  - ../../tests/Unit/Filament/PanelFeaturesTest.php
  - ./filament-table-vocabulary.md
issues:
  - "https://github.com/laraxot/base_roosko_fila5/issues/35"
---

# Funzioni dei pannelli come impostazioni del progetto

`XotBasePanelProvider::applyFeatures()` accende in **tutti** i pannelli del progetto le funzioni di Filament scelte nel
file del tenant `config/{tenant}/xra.php`. Ogni default e' il comportamento di prima: un progetto che non scrive nulla
non cambia.

## Perché nel file del tenant e non nei provider dei moduli

I moduli di dominio servono piu' progetti: se ogni `AdminPanelProvider` accendesse SPA o notifiche, la scelta di un
progetto finirebbe negli altri. Nel file del tenant la decide il progetto, una volta, per tutti i suoi pannelli (anche
quelli dei moduli condivisi: User, Notify, Cms...). Un pannello cambia una scelta solo per motivi tecnici suoi,
sovrascrivendo l'hook (`hasDatabaseNotifications()`, `getSpaUrlExceptions()`).

## Chiavi

```php
// config/{tenant}/xra.php
'disable_database_notifications' => false, // campanella in ogni pannello (default true = spenta)
'filament' => [
    'database_notifications_polling' => '30s', // default '60s'; null = niente polling
    'unsaved_changes_alerts' => true,          // default false
    'spa' => true,                             // default false
    'spa_url_exceptions' => [],                // URL (con *) sempre a pagina intera, oltre a quelli dei pannelli
    'global_search' => false,                  // default false; i pannelli con $globalSearch = true la hanno comunque
    'global_search_key_bindings' => ['mod+k'], // valgono solo con la ricerca globale accesa
    'table_filters_layout' => 'dropdown',      // vedi filament-table-vocabulary.md
],
```

## Note per funzione

- **Notifiche nel database:** tabella `notifications` della migrazione di Notify (connessione `user`). Fino al
  2026-12-26 la campanella la montava solo il pannello Notify con un render hook globale e un trigger copiato da
  Filament; ora ogni pannello la dichiara con `->databaseNotifications()` e quel hook e' stato tolto (altrimenti le
  campanelle sarebbero state due).
- **SPA:** le pagine che caricano script propri nel `<head>` o aspettano `load`/`alpine:init` vanno escluse:
  `wire:navigate` non rifa' quegli eventi. Esempio: la pagina operatore di Roosko (scanner e service worker),
  esclusa da `Roosko\Providers\Filament\AdminPanelProvider::getSpaUrlExceptions()`.
- **Ricerca globale:** utile solo se le risorse hanno un titolo ricercabile (`$recordTitleAttribute` o
  `getGloballySearchableAttributes()`); senza, il campo non trova nulla.

## Marchio sul telefono

Filament nasconde logo e nome del pannello sotto 1024 px: la barra mostrava solo menu e avatar. `panel-shell.css`
(registrato da `Xot\Providers\Filament\AdminPanelProvider` come gli altri CSS globali) li rende visibili in ogni
pannello e tiene su una riga la barra delle tabelle sotto 640 px.
