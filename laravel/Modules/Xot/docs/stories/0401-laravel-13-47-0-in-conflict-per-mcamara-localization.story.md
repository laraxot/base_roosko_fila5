---
document_type: story
updated: 2026-12-16
title: "Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../../composer.json
  - ../../../tests/Unit/InstalledVendorSatisfiesXotConstraintsTest.php
  - ../../../../Lang/composer.json
  - ./0239-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md
qmd: "laravel 13.47.0 conflict mcamara laravel-localization buildRouteCacheFile AbstractRouteCollection route cache artisan fatal composer go"
---

# Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict

## Context and Problem Statement

Il 15/12, dopo il pull, `composer go` (`composer update -W`) ha portato `laravel/framework` da 13.46.0 a
**13.47.0**, rilasciato lo stesso giorno alle 14:58. La 13.47.0 contiene
[laravel/framework#62857](https://github.com/laravel/framework/pull/62857): il parametro di
`RouteCacheCommand::buildRouteCacheFile()` passa da `RouteCollection` ad `AbstractRouteCollection`.

`mcamara/laravel-localization` 2.4.2 (richiesto da `Modules/Lang/composer.json`, ultima release, agosto 2026)
estende quel comando con `RouteTranslationsCacheCommand` e ridefinisce il metodo col tipo vecchio. PHP rifiuta
la firma: errore fatale appena la classe viene caricata. Di conseguenza:
- muore ogni `php artisan`, compreso `package:discover`, e `composer go` si ferma nel `post-autoload-dump`;
- `php artisan dev` non parte;
- Pest e PHPStan (Larastan) non partono, perché avviano l'applicazione.

La correzione a monte, [laravel/framework#62967](https://github.com/laravel/framework/pull/62967), ripristina il tipo
`RouteCollection`. Il 15/12 era aperta e non ancora unita.

Come si rimette in piedi l'ambiente senza toccare il vendor e senza bloccare gli aggiornamenti futuri di Laravel?

## Decision Drivers

- `composer go` lancia `composer update -W`: una soluzione valida solo per un'esecuzione verrebbe annullata al giro successivo.
- I vincoli dei pacchetti stanno in `Modules/Xot/composer.json` (il merge-plugin li porta nella root, `conflict` compreso).
- Non si modifica il vendor: si perde a ogni installazione.
- Le release successive di Laravel (correzioni e sicurezza) devono continuare ad arrivare da sole.
- La 13.46.0 non ha advisory di sicurezza noti: tutti quelli pubblicati su `laravel/framework` 13.x valgono per `<13.46.0`.

## Considered Options

- `conflict` su `laravel/framework` `13.47.0` in `Modules/Xot/composer.json`.
- Abbassare il vincolo in `require` (`^13.0` → `>=13.0 <13.47` oppure `13.46.*`).
- `composer update laravel/framework --with laravel/framework:13.46.0`, una sola volta.
- Correggere `RouteTranslationsCacheCommand` in vendor, a mano o con `cweagans/composer-patches`.
- Aspettare la release con laravel/framework#62967.

## Decision Outcome

Opzione scelta: "`conflict` su `laravel/framework` `13.47.0`". Esclude solo la versione rotta, sopravvive a
`composer update -W` e lascia passare da sola la prossima release.

- Il vincolo in `require` andrebbe ricordato e riaperto a mano. Nel frattempo bloccherebbe anche le correzioni di sicurezza.
- `--with` vale per un solo comando: il `composer go` successivo riporterebbe la 13.47.0.
- La patch in vendor è fragile e più ampia del problema.
- Aspettare lascia artisan, Pest e PHPStan fermi per un tempo che non decidiamo noi.

### Consequences

- Good, because `composer update -W` risolve la 13.46.0, che è già nella cache di Composer: nessun download.
- Good, because il test di guardia fallisce se il vendor resta, o torna, in una versione esclusa.
- Bad, because il `conflict` va tolto a mano quando non serve più. Condizione: una release di `laravel/framework`
  che contiene laravel/framework#62967, oppure una release di mcamara con la firma nuova. Se esce una 13.47.1 senza
  la correzione, va aggiunta al `conflict` (`13.47.0 || 13.47.1`).
- Neutral, because mcamara resta alla 2.4.2: non c'è una versione più nuova.

### Confirmation

- `composer update laravel/framework --dry-run --no-scripts` (15/12) risponde
  `Downgrading laravel/framework (v13.47.0 => v13.46.0)` e `composer.lock` resta identico (md5). Le righe
  "Removing …" del dry-run sono un artefatto noto del merge-plugin, non operazioni reali.
- Test `Modules/Xot/tests/Unit/InstalledVendorSatisfiesXotConstraintsTest.php`, caso «nessun pacchetto installato
  ricade in una versione esclusa da conflict»: legge `conflict` da questo `composer.json` e controlla il vendor con
  `InstalledVersions::satisfies()`.
- Con la 13.47.0 in vendor Pest non si avvia (lo stesso errore fatale), quindi il rosso è verificato con la stessa
  logica eseguita sul solo autoload: `laravel/framework v13.47.0 in conflict 13.47.0: SI`; controprova: 13.46.0 non ricade nel `conflict`.

## Acceptance Criteria

- [x] `conflict` `laravel/framework: 13.47.0` in `Modules/Xot/composer.json`, visto dal merge-plugin (dry-run).
- [x] Caso di test sul `conflict` aggiunto alla guardia del vendor; Pint verde.
- [x] Dopo `composer go` dell'utente: vendor a 13.46.0 e `package:discover` passa. `php artisan dev` dipende
  ancora da un altro blocco (vedi Esito).
- [x] Guardia verde con Pest; PHPStan 0 sul file di test.
- [x] Sprint key `Xot/laravel-13-47-0-conflict-mcamara-20261215` in `docs/sprint-status.yaml`.

## Esito

15/12, dopo il `composer go` dell'utente: `laravel/framework` v13.46.0 in vendor e `package:discover` passa.
L'errore fatale di mcamara non c'è più.

`composer go` si ferma poco dopo, su `php artisan filament:upgrade` («is not defined»). È un problema diverso, non
legato a questa story: `QuaerisServiceProvider` chiama `Artisan::all()` nel `boot()` (commit Quaeris `393f7b4`),
costruisce Artisan prima che i provider dei pacchetti registrino i comandi e quindi spariscono `filament:*`,
`livewire:*`, `passport:*`, `activitylog:*` e altri. Si segue nella story del modulo Quaeris.

Note:
- Il `composer go` precedente si era fermato prima, sul download di `google/apiclient-services` 0.470.0 (52 MB,
  limite di 300 s di Composer sulla linea lenta). Superato mettendo lo zip in cache a mano; non riguarda il codice.
- Riferimento rotto preesistente, non corretto: il docblock della guardia cita
  `Modules/Xot/docs/stories/filament-5-11-2-filter-form-naming.story.md`, che non esiste più.

Pest: `--test-directory=Modules/Xot/tests` sulla guardia, 65 passed (66 assertions).
PHPStan: file di test, No errors.
Sprint: Xot/laravel-13-47-0-conflict-mcamara-20261215 → review
