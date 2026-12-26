---
created: 2026-12-11
document_type: story
updated: 2026-12-16
title: "PHPStan Modules quality closure e audit delle cause"
status: in-progress
module: Xot
related:
  - 0219-phpstan-a-zero-dopo-il-pull-del-10-12.story.md
  - 0220-phpstan-a-zero-dopo-il-composer-update-del-10-12.story.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../adr/0050-view-per-convenzione-mai-dichiarata.md
qmd: "phpstan modules quality closure swarm bmad second brain pest internalClass generics mixed"
---

# PHPStan Modules quality closure

## Obiettivo

Portare a zero le segnalazioni reali di `cd laravel && ./vendor/bin/phpstan analyse Modules`, mantenendo il significato funzionale del codice e correggendo la causa alla sorgente. Sono vietati ignore, baseline aggiuntive, cast cosmetici, `@var` tattici e `mixed` non motivato.

## Evidenza iniziale

- PHPStan 2.4.0 e Laravel 13.46 sono installati dal lock corrente.
- L’analisi completa ha raggiunto 9.814 file e prodotto 14.536 errori.
- Le famiglie principali sono `method.internalClass` (4.653), `argument.type` (1.768), `method.nonObject` (1.623), `method.notFound` (1.297), `staticMethod.notFound` (1.059), `property.notFound` (953) e `missingType.generics` (923).
- Il report completo è stato raccolto in `/tmp/phpstan-modules-baseline.txt`.

## Piano BMAD a lane disgiunte

| Lane | Ownership | Focus | Gate |
|---|---|---|---|
| A | `Modules/AI` | tipi dominio, LazyCollection, dati e test | PHPStan AI + test AI |
| B | `Modules/Notify` | contratti, modelli, notifiche e test | PHPStan Notify + test Notify |
| C | `Modules/Tenant`, `Modules/User` | Sushi, Eloquent, auth e test | PHPStan lane + test |
| D | `Modules/Activity`, `Modules/Cms` | log, Folio, View e test | PHPStan lane + test |
| E | `Modules/Xot` | basi condivise, Filament, factory e test | PHPStan Xot + test Xot |
| F | `Modules/Geo`, `Job`, `Media`, `Blog`, `Employee`, `Rating`, `UI`, `Lang`, `Comment`, `TechPlanner`, `Gdpr`, `Seo` | correzioni locali residue | PHPStan per modulo + test |

Le lane non modificano file fuori dal proprio ownership. Le dipendenze condivise di Xot si verificano dopo le lane locali; ogni agente deve preservare modifiche preesistenti e non usare comandi Git distruttivi.

## Criteri di accettazione

1. Il comando esatto richiesto termina con exit code 0 e `No errors`.
2. Ogni famiglia corretta ha una spiegazione dello scopo e una verifica comportamentale.
3. I test restano sotto `Modules/<Modulo>/tests` e passano, oppure il blocco ambientale è documentato con evidenza.
4. `composer harness:check`, lint PHP e quality gate sono rieseguiti; i problemi preesistenti sono distinti dai problemi introdotti.
5. ADR/wiki/story aggiornati senza nomi file con date o timestamp e senza duplicare documentazione.
6. Audit finale Ponytail: nessuna astrazione inutile, nessuna ridondanza e nessun rischio non valutato.

## Avvocato del diavolo

- Un risultato PHPStan verde può nascondere test esclusi o dipendenze non riproducibili: confrontare paths, lock e autoload.
- La massa di `Pest\\Mixins` può indicare incompatibilità degli stub PHPStan, non 4.653 bug applicativi: verificare la versione e la causa prima di cambiare centinaia di test.
- Una correzione di firma Eloquent può rompere runtime su un’altra versione Laravel: verificare i contratti vendor installati e quelli dichiarati nei moduli.
- Le modifiche concorrenti devono restare disgiunte; ogni conflitto o errore condiviso torna alla lane Xot/integration.

## Evidenza dalla sessione 0194 (2026-12-10 16:30): i 14.536 non sono 14.536 difetti, e' la toolchain

Stessa misura (14.536, `analyse Modules`), letta per causa prima che parta lo swarm. **Sconsiglio di lanciare le lane A-F finche' non e' sistemato questo**: correggerebbero a mano magie di Eloquent e di Pest che PHPStan non vede solo perche' le estensioni non sono caricate.

1. `vendor/phpstan/extension-installer/src/GeneratedConfig.php` e' lo **stub** (`EXTENSIONS = []`, `NOT_INSTALLED = []`): Larastan, Pest, Carbon, safe-rule, deprecation-rules, invade e type-coverage (tutti dichiarati in `extra.phpstan` di `installed.json`) **non sono caricati**. `phpstan.neon` non li include a mano, si affida all'installer.
2. Effetto misurato sul JSON: **11.327 errori su 14.536 sono in `tests/`** e quasi tutti sono Pest (`method.internalClass` 4.653 = `Pest\Mixins\Expectation`, `TestCall` senza `$this`: `method.notFound`/`property.notFound`); `method.nonObject` 1.623 e `staticMethod.notFound` 1.059 (`NotifyTheme::create()`, `StoredEvent::create()`) sono la magia Eloquent che Larastan spiega. Restano 3.209 errori in `app/`, da rimisurare con le estensioni.
3. Perche' lo stub: `composer.lock` e' stato riscritto oggi alle 16:09:53 (non committato; `installed.json` 16:10:02) e porta `laravel/framework` **`13.x-dev`** (ref `854f375118`, 2026-12-10 15:02) invece di `v13.43.0` del lock committato e della 13.46 della story 0192. Nella 13.x-dev `RouteCacheCommand::buildRouteCacheFile(AbstractRouteCollection $routes)` (`vendor/laravel/framework/.../RouteCacheCommand.php:108`); `mcamara/laravel-localization` 2.4.2 dichiara `RouteCollection`: **fatal**. Lo stesso fatal fa fallire `@php artisan package:discover` in `post-autoload-dump`, quindi l'installer non rigenera mai `GeneratedConfig`.
4. Prova: con un config di scratch che include a mano le nove estensioni (file fuori dal repo, `vendor/` intatto) PHPStan non parte: `Child process error (exit code 255): PHP Fatal error: Declaration of Mcamara\LaravelLocalization\Commands\RouteTranslationsCacheCommand::buildRouteCacheFile(...) must be compatible ...`. Anche `php artisan --version` muore con quel fatal: **l'app in questo albero e' ferma**, indipendentemente dai marker di Notify.
5. Non ho eseguito nessun `composer`: cambiare la versione del framework in un `vendor/` che usano tutti gli agenti e' una decisione dell'utente. Rimedio probabile: riportare `laravel/framework` a una release con tag (`v13.46.x`, la stessa della 0192) con `composer update laravel/framework --with-all-dependencies` fuori dal ramo dev (oppure `composer install` dal lock committato, perdendo pero' i pacchetti della 0192), poi `composer dump-autoload` per rigenerare `GeneratedConfig`. Chi ha lanciato l'update delle 16:09 lo sa meglio di me.
6. Dopo il rimedio: rilanciare `analyse Modules` a cache pulita e ricalcolare il piano delle lane sui soli errori reali.

## Aggiornamento 16:50: toolchain ripristinata

L'utente ha ordinato `cd laravel && composer update -W` (story [0196](0224-composer-update-w-e-toolchain-phpstan.story.md)). Esito: `exit=0`, un solo pacchetto cambiato, `laravel/framework` `13.x-dev` -> `v13.46.0`; `php artisan --version` risponde (13.46.0); `phpstan/extension-installer` ha rigenerato `GeneratedConfig` con **9 estensioni** (larastan, pest, pest-plugin-phpstan, carbon, safe-rule, deprecation-rules, invade, composer/pcre, type-coverage). I 14.536 errori della «Evidenza iniziale» sono quindi **da buttare**: andavano misurati con le estensioni. Il piano a lane va ricalcolato sul nuovo conteggio a freddo, riportato nella 0196.

## Esito misurato: `analyse Modules` = 0 (verifica indipendente, 2026-12-10 16:43)

`cd laravel && ./vendor/bin/phpstan analyse Modules` su 9.815 file: **0 errori**. Nella stessa sessione il conteggio e' passato per 12, 54, 1, 3, 0 mentre altri agenti scrivevano negli stessi file: ogni passo e' stato riletto prima di toccare.

Cause radice (poche, non 54 difetti):

1. **Secondo docblock sopra la classe** (`Activity`, `Snapshot`): PHPStan legge solo l'ultimo, le `@property` del primo andavano perse: 50 `property.notFound` e a catena `mixed`. Un docblock solo; guardia `ClassDocblockIsSingleTest` e ADR Xot 0054 (0 classi colpite).
2. **`$view` tolto dalle foglie (ADR 0050, story 0193) con il docblock `@var view-string` rimasto orfano**: Geo (3 errori sul `$columnSpan`) e UI. Via il docblock; la vista la risolve `resolveView()` (il test Geo «exposes expected view» passa senza `$view`).
3. Test Rating con la classe di un altro progetto (`Progressioni`), `toArray($request)` senza tipo nei Transformers TechPlanner, `@method find/get` Notify, layout Cms: chiusi.

Trappole che PHPStan non vede, misurate con Pest:

- **`method_exists()` per zittire `staticMethod.deprecated`** in `PageSlugMiddleware::resolveMiddlewareClass()`: sul mock del contratto `Http\Kernel` e' falso, gli alias non si risolvevano e «resolveMiddlewareClass returns mapped class for alias» era rosso. Chiamata diretta a `getMiddlewareAliases()`; PHPStan resta pulito (provato su una copia di sonda con un metodo-canarino che ha invece segnalato l'errore atteso).
- **PHPStan verde, Pest rosso**: il test Rating non dichiarava `uses(TestCase::class)` e andava in `BindingResolutionException`. Aggiunto; ora passa.

Aperti, preesistenti o altrui, non toccati qui:

- **Chiusi nel passaggio successivo** (Pest verde su 36 test dei file toccati, PHPStan 0 alle 16:49). Erano test rimasti indietro, non codice rotto:
  - `PageSlugMiddlewareTest`, 2 test `resolveCmsPageSlug`: servivano pagine CMS `tickets.*` di un altro progetto. Ora `middlewareWithPages()`, sottoclasse anonima su `findPageBySlug()` (stessa forma di `PageSlugMiddlewareFailClosedTest`).
  - `SetFolioLocaleMiddlewareTest`: descriveva «la lingua salvata batte l'URL», ma il codice dice il contrario («URL Overrides User Preference») e il test fratello verde lo conferma. Corretti il docblock di `SetFolioLocale` e il test, ora in due casi (URL con prefisso, URL senza prefisso).
  - Geo `CoordinatePickerLocationChainTest`: il controllo del contesto sicuro e' passato a `geolocation-strategy.js` (`canUseGeolocation()`) e il test cercava il vecchio codice inline. Ora asserisce il nuovo punto; il comportamento resta coperto dai test Node.
- `AppLayout`/`GuestLayout` Cms: `execute()` serve solo per l'eccezione e il letterale `view-string` e' ripetuto (DRY).
- `Snapshot.php` ha docblock senza senso (`/** > */`, `/** @laravel/Modules/UI/docs/... string */`).
