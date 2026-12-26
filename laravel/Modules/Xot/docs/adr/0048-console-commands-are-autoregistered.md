---
updated: 2026-12-16
status: accepted
date: 2026-12-04
decision-makers:
  - architecture
module: Xot
title: "I comandi console si autoregistrano: nessun provider li elenca"
type: decision
qmd: "ADR Xot 0048 console commands autoregistration XotBaseServiceProvider registerCommands GetComponentsAction _components.json cache module_dir this->commands comando non registrato"
related: []
---

# I comandi console si autoregistrano: nessun provider li elenca

## Contesto

`XotBaseServiceProvider::boot()` chiama `registerCommands()`, che scopre i comandi in
`$module_dir/../Console/Commands` con `GetComponentsAction` e li tiene in cache in
`app/Console/Commands/_components.json`, **versionata**. La cache non si ricontrolla: un comando aggiunto senza
rigenerarla non esiste, senza alcun errore.

Il 2026-12-04, in base_trade_fila5:

- `TradeServiceProvider` sovrascriveva `registerCommands()` con 31 comandi scritti a mano, `NotificationServiceProvider`
  ne registrava altri 3;
- `AIServiceProvider` ne elencava 6 e non dichiarava `$module_dir`: valeva la cartella di Xot, quindi leggeva la cache
  di Xot e non i propri comandi;
- `XotServiceProvider` sovrascriveva `registerCommands()` con 7 comandi e lo richiamava anche in `register()`;
- la cache di Xot aveva 10 comandi su 22, quella di AI era `[]` con 7 file; `ai:prospect-audit` e 6 comandi di Xot non
  erano raggiungibili da Artisan.

Gli elenchi a mano erano il rattoppo di una cache vecchia, e intanto la nascondevano.

## Driver della decisione

- Un solo posto che decide quali comandi esistono: la cartella.
- Un comando mancante deve far fallire un test, non sparire in silenzio.
- Xot e' condiviso fra progetti: niente cambi di comportamento a runtime non necessari.

## Opzioni considerate

- **Tenere gli elenchi a mano** — scartata: duplicano la scoperta, e restano indietro quanto la cache.
- **Togliere la cache e scandire a ogni avvio** — scartata per ora: cambia l'avvio di tutti i progetti.
- **Considerare vecchia la cache vuota in `GetComponentsAction`** — scartata: copre solo il caso `[]`.
- **Autoregistrazione, cache versionata aggiornata, due test di guardia** — scelta.

## Decisione

1. Nessun provider di modulo chiama `$this->commands()` o sovrascrive `registerCommands()`.
2. Ogni provider che estende `XotBaseServiceProvider` dichiara `protected string $module_dir = __DIR__;`.
3. Chi aggiunge, rinomina o toglie un comando rigenera la cache del modulo (cancellare
   `app/Console/Commands/_components.json`, poi `php artisan list`) e la committa.

## Conseguenze

- Nessun comando perso (421 prima, tutti presenti); 7 recuperati: `ai:prospect-audit`, `database:backup`,
  `db:search-text`, `filament:optimize-memory`, `xot:add-strict-types`, `xot:analyze-components`,
  `xot:import-mdb-to-mysql`. Nessuno e' schedulato per questo. `filament:optimize-memory` era commentato nel vecchio
  elenco perche' non si lanciava (ridefiniva l'opzione globale `--verbose`): corretto. Esegue `config:cache`.
- Resta aperto: `AIServiceProvider` non dichiara `$module_ns`, quindi `RouteServiceProvider` di AI non si carica.
  Dichiararlo oggi caricherebbe `routes/api.php`, che punta a `Modules\AI\App\Http\Controllers\Api\AIController`,
  classe che non esiste: prima va deciso se quelle rotte servono.

## Conferma

- `Xot/tests/Unit/Providers/CommandAutoregistrationTest.php`: nessun elenco a mano, ogni provider dichiara la cartella.
- `Xot/tests/Unit/Deploy/ConsoleComponentsCacheTest.php`: ogni comando concreto dei moduli attivi e' in Artisan.
