---
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "Geo e Chart dichiarano la cartella del proprio modulo: i comandi di Geo tornano in Artisan"
status: in-progress
date: 2026-12-15
module: Xot
related:
  - ../adr/0048-console-commands-are-autoregistered.md
  - module-route-files-exist-in-all-modules.story.md
  - ../../tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php
  - ../../tests/Unit/Providers/CommandAutoregistrationTest.php
  - ../../../Geo/app/Providers/GeoServiceProvider.php
  - ../../../Chart/app/Providers/ChartServiceProvider.php
qmd: "module_dir module_ns __DIR__ __NAMESPACE__ GeoServiceProvider ChartServiceProvider moduleDir camelCase comandi Geo assenti artisan geo:territory:import geo:territory:unassigned ADR 0048"
---

# Geo e Chart dichiarano la cartella del proprio modulo

## Context and Problem Statement

Il 15/12 sera, dopo l'allineamento dei moduli (laraxot/base_quaeris_fila5#331), `php artisan list` non mostrava
nessun comando di Geo: mancavano `geo:territory:import` (laraxot/module_quaeris_fila5#142) e
`geo:territory:unassigned` (laraxot/module_quaeris_fila5#145), anche se tutti e due sono in
`Geo/app/Console/Commands/_components.json`.

La causa e' il punto 2 dell'ADR 0048: ogni provider che estende `XotBaseServiceProvider` dichiara
`protected string $module_dir = __DIR__;`.

- **Geo** aveva le due proprieta' `$module_dir` e `$module_ns`, ma le ha perse nel sync `64a28f9454` del 06/10.
  Senza di loro la base usa la cartella e il namespace di Xot: cerca i comandi in `Xot/app/Console/Commands` e
  registra il `RouteServiceProvider` e l'`EventServiceProvider` di Xot al posto di quelli di Geo. Geo compensava a
  mano due dei sintomi: registrava il proprio `RouteServiceProvider` e il namespace Blade dei componenti. I comandi
  invece sono rimasti persi.
- **Chart** ha lo stesso difetto in un'altra forma: dichiara `$moduleDir` e `$moduleNs` in camelCase, proprieta' che
  la base non legge, sia nel `ChartServiceProvider` sia nel `RouteServiceProvider` (story
  `module-route-files-exist-in-all-modules`: «per Chart basta rinominare le due proprieta'»).

Le due guardie non l'hanno segnalato. In `ModuleProvidersDeclareTheirNamespaceTest` Geo e' nell'elenco del debito
noto, e il test era gia' rosso su Chart. `CommandAutoregistrationTest` non gira in locale senza
`database/test_data.sqlite`.

Come si riportano Geo e Chart alla regola senza cambiare altro di quello che l'applicazione carica?

## Decision Drivers

- ADR 0048: niente comandi registrati a mano, ogni provider dichiara la propria cartella.
- Il debito noto si chiude un modulo per volta, misurando cosa cambia (commento di `MODULE_NS_KNOWN_DEBT`).
- Non deve cambiare nient'altro che il caricamento (rotte, eventi, migrazioni) senza averlo misurato.
- Agnosticismo: il controllo specifico di Geo sta nei test di Geo, non in Xot.

## Considered Options

- **Registrare a mano i due comandi in `GeoServiceProvider`.** Vietato dall'ADR 0048, punto 1.
- **Dichiarare `$module_dir` e `$module_ns` come fanno gli altri 16 provider, togliendo i rimedi a mano di Geo.**
  Geo esce dal debito noto; Chart rinomina le proprieta' camelCase.
- **Correggere solo Geo e lasciare Chart.** La guardia che si tocca resterebbe rossa.

## Decision Outcome

Chosen option: "dichiarare le proprieta' come gli altri provider, per Geo e per Chart", because e' la regola
scritta, le rotte di Chart sono vuote, e Chart non ha listener ne' comandi: a runtime cambiano solo i due comandi di
Geo.

- `Geo/app/Providers/GeoServiceProvider.php`: aggiunte `$module_dir = __DIR__` e `$module_ns = __NAMESPACE__`.
  Tolti i due rimedi (`$this->app->register(RouteServiceProvider::class)` e `Blade::componentNamespace`) con i loro
  commenti, che sarebbero diventati falsi: con il namespace giusto, `register()` e `registerBladeComponents()` della
  base fanno gia' le due cose.
- `Chart/app/Providers/ChartServiceProvider.php` e `RouteServiceProvider.php`: rinominate `$moduleDir` e `$moduleNs`
  in `$module_dir` e `$module_ns`.
- `Xot/tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php`: Geo esce da `MODULE_NS_KNOWN_DEBT`. Il
  caso specifico di Geo («still registers the Geo routes despite the missing module_ns») passa nei test di Geo.
- `Geo/tests/Unit/Providers/GeoServiceProviderDeclaresItsModuleTest.php`: le proprieta' di default del provider
  puntano a Geo, e i due comandi sono in Artisan.

### Consequences

- Good, because i comandi di Geo tornano in Artisan, e Geo e Chart rispettano l'ADR 0048.
- Good, because il debito noto scende a AI, Comment e Mobile, e la guardia pura torna verde.
- Bad, because Chart carica ora i propri `routes/web.php` e `routes/api.php`, che sono vuoti. Se un giorno si
  riempiono, le rotte saranno attive.
- Neutral, because le migrazioni di Geo e Chart erano gia' caricate da un altro meccanismo: `migrate:status` le
  mostrava anche prima.

### Confirmation

- Rotte, comandi ed eventi misurati prima e dopo: rotte e righe di eventi invariate, e solo i due comandi di Geo in
  piu'.
- Pest: `ModuleProvidersDeclareTheirNamespaceTest` (rosso su Chart, poi rosso su Geo appena tolto dal debito, poi
  verde) e `GeoServiceProviderDeclaresItsModuleTest` (rosso prima della correzione, verde dopo).
- PHPStan, PHPMD e PHPInsights sui file PHP toccati.

## Acceptance Criteria

- [ ] `geo:territory:import` e `geo:territory:unassigned` in `php artisan list`
- [ ] Rotte e righe di eventi invariate
- [ ] Geo fuori da `MODULE_NS_KNOWN_DEBT`, guardia verde
- [ ] Sprint key `xot-0361-provider-cartella-modulo-geo-chart` in `docs/implementation-artifacts/sprint-status.yaml`

## GitHub (tracciamento)

- Issue: DA CREARE in laraxot/base_quaeris_fila5
- Collegate: https://github.com/laraxot/module_quaeris_fila5/issues/142 ,
  https://github.com/laraxot/module_quaeris_fila5/issues/145 ,
  https://github.com/laraxot/base_quaeris_fila5/issues/331

## Esito

In corso.
