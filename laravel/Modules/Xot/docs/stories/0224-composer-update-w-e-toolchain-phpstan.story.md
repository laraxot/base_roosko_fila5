---
created: 2026-12-11
document_type: story
updated: 2026-12-16
title: "composer update -W ordinato dall'utente e ripristino della toolchain PHPStan (estensioni Larastan/Pest, fatal di mcamara)"
status: review
date: 2026-12-10
module: Xot
decision-makers: [utente]
related:
  - 0223-phpstan-modules-quality-closure.story.md
  - 0220-phpstan-a-zero-dopo-il-composer-update-del-10-12.story.md
  - 0222-contract-suffix-fuori-da-notify-e-guardia-statica.story.md
qmd: "composer update -W laravel framework 13.x-dev mcamara laravel-localization RouteCacheCommand AbstractRouteCollection extension-installer GeneratedConfig stub larastan pest phpstan 14536 errori toolchain"
scope:
  - "laravel/composer.lock e laravel/vendor/ (solo tramite il comando ordinato: composer update -W)"
  - "causa dei 14.536 errori PHPStan: estensioni non caricate, non difetti del codice"
  - "errori PHPStan reali che restano dopo la toolchain sana (insieme alla 0195, per modulo)"
must_not_change:
  - "laravel/phpstan.neon: lo modifica solo l'utente"
  - "i file di perimetro delle story Notify 0114 e Xot 0193"
  - "nessun @phpstan-ignore, nessuna baseline"
---

# composer update -W e toolchain PHPStan

## Context and Problem Statement

`./vendor/bin/phpstan analyse Modules` dava 14.536 errori. L'analisi per causa (vedi 0195, sezione «Evidenza dalla sessione 0194»)
mostra che non sono difetti del codice: `vendor/phpstan/extension-installer/src/GeneratedConfig.php` e' lo stub vuoto, quindi
Larastan, Pest e le altre estensioni non vengono caricate (11.327 errori su 14.536 sono in `tests/`, quasi tutti Pest ed
Eloquent). Lo stub nasce dal fatto che un `composer update` ha portato `laravel/framework` a `13.x-dev`, dove
`RouteCacheCommand::buildRouteCacheFile()` vuole `AbstractRouteCollection`, mentre `mcamara/laravel-localization` 2.4.2 dichiara
`RouteCollection`: fatal in `php artisan package:discover`, quindi l'installer non rigenera `GeneratedConfig`. Anche
`php artisan --version` moriva con lo stesso fatal. L'utente ordina `composer update -W`: come si esegue senza lasciare
l'albero peggio di come si trovava?

## Decision Drivers

- Ordine esplicito dell'utente: `cd laravel && composer update -W`.
- Il lock precedente (con `13.x-dev`) e' copiato nello scratchpad: il rollback e' possibile senza comandi git distruttivi.
- Mai correggere a mano 14.536 «errori» che sono l'assenza di un'estensione.
- Gli altri agenti (Notify 0114, Xot 0193/0195) lavorano sullo stesso `vendor/`: va detto loro che e' cambiato.

## Considered Options

- Eseguire `composer update -W` come ordinato, poi verificare versioni, `GeneratedConfig`, `artisan` e PHPStan a freddo.
- Ripartire dal lock committato (`v13.43.0`) con `composer install`: perde i pacchetti della 0192 (excel 4, Safe 3.5).
- Patchare `mcamara` dentro `vendor/`: modifica non tracciata che sparisce al prossimo install.

## Decision Outcome

Chosen option: "eseguire `composer update -W` come ordinato e verificare l'esito", because e' l'istruzione dell'utente, il lock
precedente e' salvato per il confronto e l'esito si misura subito (versione del framework, `artisan`, `GeneratedConfig`).

### Consequences

- Good, because il lock risolve su versioni rilasciate: `laravel/framework` v13.46.0 (prima `13.x-dev`), `phpstan/phpstan` 2.4.0, `larastan/larastan` v3.16.0, `pestphp/pest` v5.4.0, `filament/filament` v5.12.5, `livewire/livewire` v4.4.12, `mcamara/laravel-localization` v2.4.2.
- Good, because `GeneratedConfig::EXTENSIONS` torna a 9 estensioni (Larastan, Pest, ecc.) e `artisan` parte senza fatal.
- Bad, because `composer.lock`, `vendor/` e gli asset pubblicati da `filament:upgrade` (`public_html`) restano non committati e condivisi tra gli agenti: chi li committa deve saperlo.
- Neutral, because `phpstan.neon` non elenca le estensioni: dipende da `phpstan/extension-installer`. Dopo un `composer install --no-scripts` o uno script post-autoload fallito, `GeneratedConfig` torna uno stub e PHPStan mostra migliaia di errori fantasma (e' successo: 14.536).

### Confirmation

- `composer.lock`: versione di `laravel/framework`, `mcamara/laravel-localization`, `larastan`, `pest`, `phpstan`.
- `php artisan --version` senza fatal; `GeneratedConfig::EXTENSIONS` non vuoto.
- `./vendor/bin/phpstan analyse Modules` a cache pulita: conteggio e famiglie.

## Esito

Chiusa dal lato PHPStan il 2026-12-10, misura a cache pulita (`phpstan clear-result-cache`, poi `analyse Modules`).

| Passo | Errori | Che cosa era |
| --- | --- | --- |
| prima del `composer update -W` | 14.536 | fantasmi: `GeneratedConfig` stub, framework `13.x-dev` incompatibile con `mcamara` |
| dopo l'update | 11 | difetti veri: Geo, Rating (import), TechPlanner (`toArray`), UI |
| dopo l'applicazione dei `@see` da parte di un altro agente | 54 | secondo docblock sopra `Activity` e `Snapshot`: le `@property`/`@method` del primo blocco non venivano piu' lette |
| docblock uniti in uno solo (Activity, Snapshot, JobManager) | 1 | `getRouteMiddleware()` deprecato in `PageSlugMiddleware` (corretto da un altro agente con `getMiddlewareAliases()`) |
| dopo l'ultimo file creato (test di guardia) | 0 | `Safe\glob` richiesto da `theCodingMachineSafe`; corretto |

Radici, non sintomi:

- **Widget con vista ignorata.** `GetViewByClassAction` toglieva il suffisso `Widget` e non provava il nome intero: 10 widget (Employee x6, Geo, TechPlanner, UI x2) cadevano sulla vista generica. Fix nell'azione (candidati col suffisso dopo quelli senza), 3 test nuovi, addendum all'[ADR Xot 0050](../adr/0050-view-per-convenzione-mai-dichiarata.md).
- **Due docblock sopra una classe.** PHPStan legge solo l'ultimo: l'[ADR Xot 0054](../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md) fissa la regola (`@see` dentro il blocco esistente) e `ClassDocblockIsSingleTest` la rende un controllo statico (4 test; rileva `JobManager` com'era in HEAD).
- **Notify ADR 0005** riscritto con le intestazioni MADR inglesi richieste dal gate (era in italiano, datato 2026-12-10).

Verifiche eseguite: PHPStan a freddo 0/0; `GetViewByClassActionTest` 11 passati; test Geo dei widget (`GeoMapWidgetTest` x3, `FilamentComponentsTest`, payload) tutti verdi; `ClassDocblockIsSingleTest` e `NoInterfaceSuffixTest` verdi.

Debito emerso e NON toccato (non e' di questa story):

- `AdrsAreMadrFormatTest` rosso su 4 ADR in HEAD, non scritti qui: AI e Cms `0001-module-scope` (senza sezioni MADR), Geo `0006` (nessuna data, intestazioni italiane), Xot `0049` (datato 2026-12-09, intestazioni italiane). Toccati dalla sincronizzazione delle 11:40.
- `DocsCeilingTest` rosso su 9 aree (Geo docs 151 e .github 104, Lang 119, Media 118, Notify docs 220 e .github 307, TechPlanner .github 204, User 143, Xot 119). Su Xot `docs-ceiling-100.py` non rimuove nulla (119 -> 119): restano 49 ADR, 14 contratti, 25 story in revisione o in corso, tutti protetti. Il tetto li conta: arrivare a 100 vuol dire fondere o spostare ADR e story, e questa e' una decisione dell'utente, non un'operazione automatica.
- 717 riferimenti `@see`/docs rotti da `check-php-docs-refs.py` (Geo 9, Lang 9, Sixteen 5, Cms 3 ...): nessuno tra quelli scritti in questa passata.
- `@see` mancante su 2.716 di 3.547 classi: si riduce toccando le classi, non con un backfill (ADR 0054).
- I 10 widget ora mostrano la vista propria: compilano, ma non e' provato un rendering con dati reali.
